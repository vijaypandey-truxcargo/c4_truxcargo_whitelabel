<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class CustomerAuth implements FilterInterface
{
    public function before(RequestInterface $request,$arguments=null)
    {
        $session=session();$id=(int)$session->get('login_id');$db=Database::connect();
        if ($session->get('login_as_admin')){
            $denied=(new AdminAuth())->before($request);
            if ($denied) return $denied;
            $permission=$session->get('admin_permission')??[];
            if ($id>0&&(int)$session->get('login_as_admin_id')===(int)$session->get('admin_login_id')&&in_array('View Access Control',$permission,true)&&in_array('Login User Panel',$permission,true)){
                if (!in_array('Sales Mapping',$permission,true)||in_array('Sales Head',$permission,true)||$db->table('sales_client')->where(['login_id'=>$id,'userid'=>(int)$session->get('admin_login_id')])->countAllResults()) return null;
            }
            return redirect()->to(site_url('admin/control/login_as'));
        }
        $token=$session->get('customer_login_token');
        $user=$id>0?$db->table('registration')->select('status,is_login,login_token,last_activity')->where('id',$id)->get()->getRow():null;
        if (!$user||!is_string($token)||$token===''||(int)$user->status===2||(int)$user->is_login!==1||!hash_equals((string)$user->login_token,$token)){
            $session->remove(['login_id','customer_id','customer_user','customer_login_token','business','login_activity_id','new']);
            return redirect()->to(site_url('login'))->with('error','Please login to continue.')->withCookies();
        }
        if (time()-strtotime((string)$user->last_activity)>=60) $db->table('registration')->where(['id'=>$id,'login_token'=>$token])->update(['last_activity'=>date('Y-m-d H:i:s')]);
        return null;
    }
    public function after(RequestInterface $request,ResponseInterface $response,$arguments=null){}
}