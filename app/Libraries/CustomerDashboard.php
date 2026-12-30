<?php
namespace App\Libraries;

use Config\Database;

class CustomerDashboard
{
    public function render(int $id): string
    {
        $db=Database::connect();
        $user=$db->table('registration')->where('id',$id)->get()->getRow();
        if (!$user) return '';
        $model=new \App\Models\MasterSupportModel();
        $start=date('Y-m-01');
        $end=date('Y-m-t');
        $b2b="login_id=$id AND status='Complete' AND awb_status != 'Not Picked'";
        $b2c="login_id=$id AND status != 'Not Picked'";
        $monthly=" AND date BETWEEN '".$start."' AND '".$end." 23:59:59'";
        $wallet=$model->wallet(['login_id'=>$id,'status !='=>'Cancelled']);
        $plan=$model->search_col('buy_plan','plan',['login_id'=>$id,'status'=>'Active'])->plan??'';
        $notice='dashboard';
        if (!session()->get('new')) {
            session()->set('new','new');
            $joined=strtotime((string)$user->date);
            if ($wallet<0 && $user->wallet==='Prepaid') $notice='wallet';
            elseif ($joined!==false && time()-$joined<5*86400) $notice='new';
            elseif (empty($user->gst)) $notice='gst';
            elseif ($plan==='') $notice='plan';
        }
        $data=[
            'page_title'=>'Dashboard','user'=>$user,'wallet'=>$wallet,
            'wconfig'=>$model->find('config',1),'bank'=>$model->getRows('bank',['login_id'=>$id]),
            'plan'=>$plan,
            'current_url'=>base_url('dashboard'),'ss'=>$notice,'body'=>'',
            'customer'=>function($addressId) use($model,$id) {
                $address=$model->search_col('address','name,city,state',['id'=>$addressId,'login_id'=>$id]);
                return $address ? esc($address->name).'<br>'.esc($address->city.', '.$address->state) : '';
            },
            'point'=>function($pickupId) use($model,$id) {
                $pickup=$model->search_col('pickup','address,city',['id'=>$pickupId,'login_id'=>$id]);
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
        return $html;
    }

    public function refreshPendingShipments(int $id): void
    {
        $db=Database::connect();
        $pending=$db->table('order_waybills')->select('id,job_id,panel')
            ->where(['login_id'=>$id,'status'=>'Processing'])
            ->where('job_id !=','')->like('panel','Delhivery')
            ->orderBy('id','ASC')->limit(3)->get()->getResult();
        foreach ($pending as $order) {
            $partner=$db->table('b2b-partner')->select('jwt')->where('title',$order->panel)->get()->getRow();
            if (empty($partner->jwt)) continue;
            try {
                $result=service('curlrequest')->get('https://ltl-clients-api.delhivery.com/manifest',[
                    'query'=>['job_id'=>$order->job_id],
                    'headers'=>['Authorization'=>'Bearer '.$partner->jwt,'Accept'=>'application/json'],
                    'timeout'=>5,'connect_timeout'=>3
                ]);
                $payload=json_decode($result->getBody(),true);
                $shipment=$payload['data']??[];
                if (empty($payload['success'])||($shipment['status']??'')!=='Complete'||empty($shipment['lrnum'])||!is_array($shipment['waybills']??null)) continue;
                $db->transBegin();
                try {
                    $ok=$db->table('order_waybills')->where(['id'=>$order->id,'login_id'=>$id,'status'=>'Processing','job_id'=>$order->job_id])
                        ->update(['lrnum'=>$shipment['lrnum'],'status'=>'Complete','waybills'=>implode(',',$shipment['waybills'])]);
                    if ($ok&&$db->affectedRows()>0) $db->table('wallet')->where(['login_id'=>$id,'order_id'=>$order->job_id])
                        ->update(['reason'=>'Debit For Order Creation LR No : '.$shipment['lrnum']]);
                    if (!$db->transStatus()||!$db->transCommit()) throw new \RuntimeException('Pending shipment update failed.');
                }catch(\Throwable $error){$db->transRollback();$db->resetTransStatus();throw $error;}
            }catch(\Throwable $error){log_message('warning','Pending Delhivery shipment check failed for order '.(int)$order->id);}
        }
    }
}
