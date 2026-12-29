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
        $db=Database::connect();
        $user=$db->table('registration')->where('id',$id)->get()->getRow();
        if (!$user) return $this->masterRedirect('admin/control/login_as');
        $model=$this->supportmodel;
        $start=date('Y-m-01');
        $end=date('Y-m-t');
        $b2b="login_id=$id AND status='Complete' AND awb_status != 'Not Picked'";
        $b2c="login_id=$id AND status != 'Not Picked'";
        $monthly=" AND date BETWEEN '".$start."' AND '".$end." 23:59:59'";
        $wallet=$model->wallet(['login_id'=>$id,'status !='=>'Cancelled']);
        $data=[
            'page_title'=>'Dashboard','user'=>$user,'wallet'=>$wallet,
            'wconfig'=>$model->find('config',1),'bank'=>$model->getRows('bank',['login_id'=>$id]),
            'plan'=>$model->search_col('buy_plan','plan',['login_id'=>$id,'status'=>'Active'])->plan ?? '',
            'current_url'=>base_url('dashboard'),'ss'=>'dashboard',
            'customer'=>function($addressId) use($model,$id) {
                $address=$model->find_col('address','name,city,state',$addressId);
                return $address ? esc($address->name).'<br>'.esc($address->city.', '.$address->state) : '';
            },
            'point'=>function($pickupId) use($model) {
                $pickup=$model->find_col('pickup','address,city',$pickupId);
                return $pickup ? esc($pickup->address.', '.$pickup->city) : '';
            },
            'orders'=>$model->show_limit_col('order_waybills','id,lrnum,customer_id,date,awb_status',4,0,'DESC',$b2b),
            'b2corders'=>$model->show_limit_col('b2c_waybills','id,waybill,name,city,state,status,date',4,0,'DESC',$b2c),
            'pickup'=>$model->select_rows('pickup_request','pickup_id,package_count,pickup_location,pickup_point','DESC',['login_id'=>$id,'pickup_date'=>date('Y-m-d')]),
            'package'=>$model->select_rows('order_waybills','id,cweight,panel,weight,customer_id','DESC',$b2b.$monthly),
            'b2b'=>static fn($condition)=>$model->getRows('order_waybills',(str_contains($condition,"='Not Picked'")?"login_id=$id AND status='Complete'":$b2b)." AND (".$condition.")"),
            'b2c'=>static fn($condition)=>$model->getRows('b2c_waybills',(str_contains($condition,"='Not Picked'")?"login_id=$id":$b2c)." AND (".$condition.")"),
            'not_picked'=>$model->getRows('order_waybills',['login_id'=>$id,'awb_status'=>'Not Picked'])+$model->getRows('b2c_waybills',['login_id'=>$id,'status'=>'Not Picked']),
            'last_remittance'=>$model->search_col('remittance','amount',['login_id'=>$id,'due_date'=>date('Y-m-d',strtotime('previous Thursday'))])->amount ?? 0,
            'partner'=>static function($panel) use($model,$db,$b2b,$monthly){
                $filter=$panel==='delhivery' ? "panel IN ('Delhivery Lite','Delhivery Cargo','Delhivery Dense')" : 'panel LIKE '.$db->escape('%'.$panel.'%');
                return $model->invoice('order_waybills','cweight',$b2b.$monthly.' AND '.$filter);
            },
            'ship'=>static fn($panel)=>$model->invoice('b2c_waybills','charged_weight',$b2c.$monthly.' AND ship_with IN ('.$panel.')'),
            'revenue'=>static fn($table,$col,$condition)=>$model->invoice($table,$col,"login_id=$id AND (".$condition.")"),
            'ndr'=>static fn($condition)=>$model->getRows('ndr',"login_id=$id AND (".$condition.")"),
            'pplan'=>static fn($plan)=>$model->search_col('plan','monthly',['title'=>$plan])->monthly ?? 0,
        ];
        // Upcoming COD amount, scoped to the selected customer.
        $upcoming=0;
        $from=date('Y-m-d',strtotime('-30 days'));
        $to=date('Y-m-d',strtotime('-1 day'));
        foreach ([
            ['b2c_waybills','waybill','cod_amount','status','payment_mode'],
            ['order_waybills','lrnum','amount','awb_status','d_mode'],
        ] as [$table,$number,$amount,$status,$mode]) {
            $rows=$db->table($table)->select("$number,$amount")->where('login_id',$id)->where($status,'Delivered')
                ->where($mode,$mode==='d_mode'?'CoD':'COD')->where('topay !=','Yes')
                ->where("STR_TO_DATE(statusDate, '%d-%m-%Y') BETWEEN ".$db->escape($from).' AND '.$db->escape($to),null,false)->get()->getResult();
            foreach ($rows as $row) {
                if (!$db->table('remittance')->where('login_id',$id)->like('waybill',$row->$number)->countAllResults()) {
                    $upcoming+=(float)$row->$amount;
                }
            }
        }
        $data['upcod']=$upcoming;
        $html=view('head',$data).view('menu',$data).view('header',$data)
            .view('dashboard',$data).view('footer',$data);
        return $this->response->setHeader('Cache-Control','no-store, private')->setBody($html);
    }
}