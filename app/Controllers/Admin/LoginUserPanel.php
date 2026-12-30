<?php

namespace App\Controllers\Admin;

use Config\Database;

class LoginUserPanel extends MasterController
{
    protected function hasMasterPermission(): bool
    {
        $permissions=session()->get('admin_permission') ?? [];
        return in_array('View Access Control',$permissions,true) && in_array('Login User Panel',$permissions,true);
    }

    private function customers()
    {
        $builder=Database::connect()->table('registration r')->select('r.id,r.code,r.first,r.last,r.username,r.status');
        $permissions=session()->get('admin_permission') ?? [];
        if (in_array('Sales Mapping',$permissions,true) && !in_array('Sales Head',$permissions,true)) {
            $builder->join('sales_client sc','sc.login_id=r.id','inner')
                ->where('sc.userid',(int)session()->get('admin_login_id'))->distinct();
        }
        return $builder;
    }

    public function index()
    {
        $this->masterView('admin/header',['page_title'=>'Login User Panel']);
        $this->masterView('admin/login_as',['customers'=>$this->customers()->orderBy('r.id','ASC')->get()->getResult()]);
        return $this->masterView('admin/footer');
    }

    public function login()
    {
        $id=$this->masterPost('login_id');
        $customer=is_string($id) && ctype_digit($id) && (int)$id>0
            ? $this->customers()->where('r.id',(int)$id)->get()->getRow() : null;
        if (!$customer) {
            session()->setFlashdata(['error'=>'Select a customer you have permission to access.','error_class'=>'alert-danger']);
            return $this->masterRedirect('admin/control/login_as');
        }
        // An admin session identifies this customer independently of the customer's own login token.
        $session=session();
        $session->regenerate(true);
        $session->remove(['customer_login_token','login_activity_id','new','lrn']);
        $session->set([
            'login_id'=>(int)$customer->id,
            'customer_id'=>(int)$customer->id,
            'customer_user'=>$customer,
            'business'=>'B2B',
            'login_as_admin'=>1,
            'login_as_admin_id'=>(int)$session->get('admin_login_id'),
        ]);
        $this->activitylogger->log('Login User Panel','LOGIN AS',(int)$customer->id,null,[
            'customer_id'=>(int)$customer->id,
            'customer_code'=>$customer->code,
            'customer_name'=>trim($customer->first.' '.$customer->last),
            'customer_username'=>$customer->username,
            'event_timezone'=>date_default_timezone_get(),
        ]);
        return $this->masterRedirect('dashboard');
    }

    public function end()
    {
        session()->remove(['login_id','customer_id','customer_user','business','login_as_admin','login_as_admin_id','customer_login_token','login_activity_id','new','lrn']);
        return $this->masterRedirect('admin/control/login_as');
    }
    public function dashboard()
    {
        $session=session();
        $id=(int)$session->get('login_id');
        if (!$session->get('login_as_admin') || (int)$session->get('login_as_admin_id') !== (int)$session->get('admin_login_id') || $id<1
            || !$this->customers()->where('r.id',$id)->countAllResults()) {
            return $this->masterRedirect('admin/control/login_as');
        }
        $html=(new \App\Libraries\CustomerDashboard())->render($id);
        if ($html==='') return $this->masterRedirect('admin/control/login_as');
        return $this->response->setHeader('Cache-Control','no-store, private')->setBody($html);
    }
}