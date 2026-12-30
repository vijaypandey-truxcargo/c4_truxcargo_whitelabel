<?php

namespace App\Controllers;

use App\Filters\AdminAuth;
use App\Libraries\CustomerDashboard;
use Config\Database;

class CustomerLogin extends BaseController
{
    protected $helpers=['url','form','html'];

    public function index()
    {
        if (session()->get('login_id') && (session()->get('customer_login_token') || session()->get('login_as_admin'))) {
            return redirect()->to(site_url('dashboard'))->withCookies();
        }
        $data=['page_title'=>'Client Panel','body'=>'bg-dark','data'=>Database::connect()->table('config')->select('logo')->where('id',1)->get()->getRow()];
        return $this->response->setHeader('Cache-Control','no-store, private')->setBody(view('head',$data).view('login',$data).view('footer1',$data));
    }

    public function insert()
    {
        $username=$this->request->getPost('username');$password=$this->request->getPost('password');
        if (!is_string($username)||!is_string($password)||trim($username)===''||$password==='') return $this->failure('Enter username and password.');
        $db=Database::connect();
        $user=$db->table('registration')->where('username',trim($username))->where('status !=',2)->get()->getRow();
        if (!$user) return $this->failure('Invalid Username/Password');
        $stored=(string)$user->password;
        $valid=password_get_info($stored)['algo']!==null?password_verify($password,$stored):hash_equals($stored,$password);
        if (!$valid) return $this->failure('Invalid Username/Password');
        $continue=$this->request->getPost('continue_login')==='1';
        $last=strtotime((string)$user->last_activity);
        if ((int)$user->is_login===1 && $last!==false && time()-$last<=1800 && !$continue) {
            session()->setFlashdata('login_warning','Your account is currently open on another device. Continue logging in here? The previous session will be signed out automatically.');
            return redirect()->to(site_url('login'))->withCookies();
        }
        $token=bin2hex(random_bytes(32));
        $db->transBegin();
        try {
            $db->table('registration')->where('id',$user->id)->update(['is_login'=>1,'login_token'=>$token,'last_activity'=>date('Y-m-d H:i:s')]);
            $db->table('user_login_activity')->where(['user_id'=>$user->id,'login_as'=>'Customer','status'=>'LOGIN'])->update(['logout_time'=>date('Y-m-d H:i:s'),'status'=>'LOGOUT']);
            $session=session();$session->regenerate(true);
            $db->table('user_login_activity')->insert(['user_id'=>$user->id,'name'=>$user->first.' '.$user->last,'login_as'=>'Customer','login_time'=>date('Y-m-d H:i:s'),'ip_address'=>$this->request->getIPAddress(),'user_agent'=>(string)$this->request->getUserAgent(),'session_id'=>session_id(),'status'=>'LOGIN']);
            $activityId=$db->insertID();
            if (!$db->transStatus()||!$db->transCommit()) throw new \RuntimeException('Login update failed.');
            unset($user->password,$user->login_token);
            $session->remove(['login_as_admin','login_as_admin_id','new','lrn']);
            $session->set(['customer_id'=>(int)$user->id,'login_id'=>(int)$user->id,'customer_login_token'=>$token,'customer_user'=>$user,'business'=>'B2B','login_activity_id'=>$activityId]);
        }catch(\Throwable $error){
            $db->transRollback();$db->resetTransStatus();log_message('error','Customer login could not be completed.');
            return $this->failure('Unable to login. Please try again.');
        }
        return redirect()->to(site_url('dashboard'))->withCookies();
    }

    public function dashboard()
    {
        $session=session();$id=(int)$session->get('login_id');$db=Database::connect();
        if ($session->get('login_as_admin')) {
            $denied=(new AdminAuth())->before($this->request);
            if ($denied) return $denied;
            $permission=$session->get('admin_permission')??[];
            if ($id<1||(int)$session->get('login_as_admin_id')!==(int)$session->get('admin_login_id')||!in_array('View Access Control',$permission,true)||!in_array('Login User Panel',$permission,true)) return redirect()->to(site_url('admin/control/login_as'));
            if (in_array('Sales Mapping',$permission,true)&&!in_array('Sales Head',$permission,true)&&!$db->table('sales_client')->where(['login_id'=>$id,'userid'=>(int)$session->get('admin_login_id')])->countAllResults()) return redirect()->to(site_url('admin/control/login_as'));
        } else {
            $token=$session->get('customer_login_token');
            $user=$id>0?$db->table('registration')->select('id,status,is_login,login_token,last_activity')->where('id',$id)->get()->getRow():null;
            if (!$user||!is_string($token)||$token===''||(int)$user->status===2||(int)$user->is_login!==1||!hash_equals((string)$user->login_token,$token)) {
                $this->clearSession();return $this->failure('Please login to continue.');
            }
            $db->table('registration')->where(['id'=>$id,'login_token'=>$token])->update(['last_activity'=>date('Y-m-d H:i:s')]);
        }
        $dashboard=new CustomerDashboard();
        $dashboard->refreshPendingShipments($id);
        $html=$dashboard->render($id);
        if ($html==='') {$this->clearSession();return $this->failure('Customer account unavailable.');}
        return $this->response->setHeader('Cache-Control','no-store, private')->setBody($html);
    }

    public function logout()
    {
        $session=session();$db=Database::connect();$id=(int)$session->get('login_id');$token=$session->get('customer_login_token');
        if (!$session->get('login_as_admin')&&$id>0&&is_string($token)&&$token!==''){
            $db->table('registration')->where(['id'=>$id,'login_token'=>$token])->update(['is_login'=>0,'login_token'=>'']);
            if ($session->get('login_activity_id')) $db->table('user_login_activity')->where(['id'=>$session->get('login_activity_id'),'user_id'=>$id,'login_as'=>'Customer'])->update(['logout_time'=>date('Y-m-d H:i:s'),'status'=>'LOGOUT']);
        }
        $this->clearSession();
        return redirect()->to(site_url('login'))->withCookies();
    }

    private function clearSession(): void
    {
        session()->remove(['login_id','customer_id','customer_user','customer_login_token','business','login_activity_id','login_as_admin','login_as_admin_id','new','lrn']);
    }

    private function failure(string $error)
    {
        return redirect()->to(site_url('login'))->with('error',$error)->with('error_class','alert-danger')->withCookies();
    }
}