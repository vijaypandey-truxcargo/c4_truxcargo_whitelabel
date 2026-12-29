<?php

namespace App\Controllers\Admin;

use App\Libraries\AppointmentCsv;
use App\Libraries\DelhiveryAppointment;
use Config\Database;
use RuntimeException;
use Throwable;

class DeliveryAppointment extends B2BShipmentBooking
{
    protected function hasMasterPermission(): bool
    {
        return in_array('B2B Order',session()->get('admin_permission')??[],true);
    }

    public function index($count=0)
    {
        $filters=session()->get('delivery_appointment_filters')??[];
        if ($count==='all') $filters=[];
        if (strtolower($this->request->getMethod())==='post'&&$this->masterPost('apply')) {
            $filters=[];
            foreach (['login_id','status','lrn','date','date1','date2'] as $field) {
                $value=$this->masterPost($field);
                if (is_string($value)) $filters[$field]=trim($value);
            }
        }
        session()->set('delivery_appointment_filters',$filters);
        $builder=Database::connect()->table('appointment');
        if (!empty($filters['login_id'])&&ctype_digit($filters['login_id'])) $builder->where('login_id',(int)$filters['login_id']);
        if (in_array($filters['status']??'',['Open','Applied'],true)) $builder->where('status',$filters['status']);
        if (!empty($filters['lrn'])) $builder->where('lrnum',$filters['lrn']);
        $range=match($filters['date']??''){
            'Today'=>[date('Y-m-d'),date('Y-m-d')],
            'Yesterday'=>[date('Y-m-d',strtotime('-1 day')),date('Y-m-d',strtotime('-1 day'))],
            '7 Days'=>[date('Y-m-d',strtotime('-6 days')),date('Y-m-d')],
            '30 Days'=>[date('Y-m-d',strtotime('-29 days')),date('Y-m-d')],
            'This Month'=>[date('Y-m-01'),date('Y-m-t')],
            'Last Month'=>[date('Y-m-01',strtotime('first day of last month')),date('Y-m-t',strtotime('first day of last month'))],
            'Custom Range'=>[$filters['date1']??'', $filters['date2']??''],
            default=>[],
        };
        if (count($range)===2&&preg_match('/^\d{4}-\d{2}-\d{2}$/D',$range[0])&&preg_match('/^\d{4}-\d{2}-\d{2}$/D',$range[1])&&strtotime($range[0])&&strtotime($range[1])) {
            $builder->where('date >=',$range[0])->where('date <',date('Y-m-d',strtotime($range[1].' +1 day')));
        }
        $offset=is_numeric($count)&&strtolower($this->request->getMethod())!=='post'?max(0,(int)$count):0;
        $total=$builder->countAllResults(false);
        $this->masterPagination(['base_url'=>site_url('admin/info/appointment'),'total_rows'=>$total,'per_page'=>10,'uri_segment'=>4]);
        $customers=$this->supportmodel->select_rows('registration','id,first,last,username,phone','ASC');
        $map=array_column($customers,null,'id');
        $data=[
            'filters'=>$filters,'count'=>$offset,'links'=>$this->masterLinks(),'key'=>$builder->orderBy('id','DESC')->limit(10,$offset)->get()->getResult(),'reg'=>$customers,
            'user'=>static function($id)use($map){
                $r=$map[$id]??null;
                return $r?'<b>'.esc($r->username).'</b><br>'.esc($r->first.' '.$r->last).'<br>('.esc($r->phone).')':'NA';
            },
        ];
        $this->masterView('admin/header',['page_title'=>'Delivery Appointment']);
        $this->masterView('admin/appointment',$data);
        return $this->masterView('admin/footer');
    }

    private function customerServiceGet($serviceId,$loginId)
    {
        return $this->supportmodel->customerServiceGet($serviceId,$loginId);
    }
        public function appointment_status()
        {
            if(!in_array('B2B Order', $GLOBALS['permission'] ?? [])){ return $this->response->setStatusCode(403)->setBody('Access denied.'); }
            $id = $this->masterPost('id');
            $data = $this->supportmodel->find_col('appointment','id,status,remark',$id); 
            if(empty($data)){ return $this->response->setStatusCode(404)->setBody('Appointment not found.'); }
            $appointment = $this->supportmodel->find_col('appointment','login_id,lrnum',$id);
            $shipment = $this->supportmodel->search_col('order_waybills','panel',array('lrnum'=>$appointment->lrnum,'login_id'=>$appointment->login_id));
            $is_delhivery = $shipment && in_array($shipment->panel, array('Delhivery Lite','Delhivery Cargo','Delhivery Dense'), true);
            echo '<div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title"><strong id="show1">Add Remark</strong></h4>
                </div>';
            echo ' <div class="modal-body"> 
                       <input type="hidden" name="'.csrf_token().'" value="'.csrf_hash().'" /> 
                       <div class="row">                                        
                            <div class="col-md-12">  <label style="width: 100%;color: #3f51b5;font-size: 16px;">Current status is : '.$data->status.'</label></div>
                            <div class="col-md-12"> 
                             <input type="hidden" name="id" id="id" value="'.$data->id.'">
                             <label class=" mt-20">Status</label>
                              <select class="form-control" name="status">
                               <option value="Open"'; if($data->status=='Open'){ echo 'selected="selected"';} echo '>Open</option>
                               <option value="Applied"'; if($data->status=='Applied'){ echo 'selected="selected"';} echo '>Applied</option>  
                              </select>
                            </div>                        
                            <div class="col-md-12"> 
                            <label class=" mt-20">Remark</label>
                            <input type="text"  class="form-control" name="remark" value="'.esc($data->remark).'">
                        </div>
                        ';
            if($is_delhivery){
                echo '<div class="col-md-12"><label class="mt-20">PO Expiry Date</label><input type="date" class="form-control" name="po_expiry_date"><p>Required when applying a Delhivery appointment. Must be on or after the appointment date.</p></div>';
            }
            echo '    </div>
                </div>';
            echo ' <div class="modal-footer">
                     <input type="submit" id="submit" value="Submit" class="btn btn-primary">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>                
                </div>';        
        } 
    
    public function appointment_update()
    { 
        if(!in_array('B2B Order', $GLOBALS['permission'] ?? [])){ return $this->appointment_result(false,'Access denied.'); }
        if(strtolower($this->request->getMethod()) !== 'post'){ return $this->appointment_result(false,'Use the appointment update form.'); }
        $post['status'] = $this->masterPost('status');
        $id = (int)$this->masterPost('id');
        if($id<1 || !in_array($post['status'], array('Open','Applied'),true)){ return $this->appointment_result(false,'Invalid appointment or status.'); }
        $post['remark'] = $this->masterPost('remark');
        $result = $this->apply_appointment($id, $post['status'], $post['remark'], $this->masterPost('po_expiry_date'));
        return $this->appointment_result($result['success'], $result['message']);
    }
    
     protected function apply_appointment($id, $status, $remark, $expiry, $expected_lr = null, $csv = null){
        $post = array('status'=>$status,'remark'=>$remark);
        $post['add_by'] = session()->get('admin_user')->userName; 
        $carrier_confirmed = false;
        Database::connect()->transBegin();
        try {
        // Serialize repeated submissions before contacting the carrier or charging.
        if($csv !== null){
            $shipment = $this->db->query('SELECT * FROM order_waybills WHERE lrnum = ? FOR UPDATE',array($expected_lr))->getRow();
            if(!$shipment || !in_array($shipment->panel,array('Delhivery Lite','Delhivery Cargo','Delhivery Dense'),true)){ throw new RuntimeException('A Delhivery shipment with this LR was not found.'); }
            $data = $this->db->query('SELECT * FROM appointment WHERE lrnum = ? AND login_id = ? ORDER BY id DESC LIMIT 1 FOR UPDATE',array($expected_lr,$shipment->login_id))->getRow();
            if($data && $data->status === 'Applied'){ throw new RuntimeException('This appointment has already been applied.'); }
            $id = $data ? (int)$data->id : 0;
            $details=array('lrnum'=>$expected_lr,'login_id'=>$shipment->login_id,'date'=>$csv['date'],'start'=>$csv['start_time'],'end'=>$csv['end_time'],'aid'=>$csv['appointment_id'],'po'=>$csv['po_number'],'asn'=>$csv['asn']);
            $data=(object)array_merge($details,array('status'=>'Open'));
            $post=array_merge($post,$details);
        } else {
            $data = $this->db->query('SELECT * FROM appointment WHERE id = ? FOR UPDATE', array($id))->getRow();
        }
        if(empty($data)){ throw new RuntimeException('Appointment not found.'); }
        if($expected_lr !== null && (string)$data->lrnum !== $expected_lr){ throw new RuntimeException('CSV LR number does not match the saved appointment.'); }
        if($data->status === 'Applied'){ throw new RuntimeException('This appointment has already been applied.'); }
        if($post['status']=='Applied'){
            $user = $this->supportmodel->find_col('registration','gstpre,gstpercentage,wallet',$data->login_id);
            $order = $this->db->query('SELECT * FROM order_waybills WHERE lrnum = ? AND login_id = ? FOR UPDATE', array($data->lrnum,$data->login_id))->getRow();
            if(empty($user) || empty($order) || empty($order->service_id)){ throw new RuntimeException('Customer shipment or service not found.'); }
            if($expected_lr !== null && !in_array($order->panel, array('Delhivery Lite','Delhivery Cargo','Delhivery Dense'),true)){ throw new RuntimeException('CSV bulk apply supports Delhivery appointments only.'); }

            // Use the same charge/rate_modifier source used during order creation.
            $modifiers = $this->getRateModifierByServiceCustomer($order->service_id, $data->login_id);
            $abc = 0;
            $appointment_gst_applicable = false;
            $appointment_fsc_applicable = false;
            foreach($modifiers as $modifier){
                if(strtoupper(trim($modifier->charge_name))!='APPOINTMENT DELIVERY'){ continue; }

                switch((int)$modifier->rate_mod){
                    case 1: $charge = (float)$modifier->fixed_amount * (float)$order->qty; break;
                    case 2: $charge = (float)$modifier->fixed_amount * (float)$order->cweight; break;
                    case 3: $charge = ceil((float)$order->cweight * 2) * (float)$modifier->fixed_amount; break;
                    case 6: $charge = (float)$modifier->fixed_amount; break;
                    default: $charge = (float)$modifier->fixed_amount;
                }
                if((float)$modifier->min_amount > 0 && $charge < (float)$modifier->min_amount){
                    $charge = (float)$modifier->min_amount;
                }
                $abc += round($charge,2);
                $appointment_gst_applicable = $appointment_gst_applicable || (int)$modifier->is_gst_applicable===1;
                $appointment_fsc_applicable = $appointment_fsc_applicable || (int)$modifier->is_fsc_applicable_sales===1;
            }
            if($abc<=0){ throw new RuntimeException('Appointment delivery charges are not configured for this service.'); }

            // Other order charges are already stored; add only the appointment delta.
            $old_abc = (float)$order->abc;
            $appointment_delta = max(0,round($abc-$old_abc,2));
            $final_abc = max($old_abc,$abc);
            $fsc_delta = 0;
            if($appointment_delta>0 && $appointment_fsc_applicable){
                $customer_service = $this->customerServiceGet($order->service_id, $data->login_id);
                $fuel_percent = !empty($customer_service) ? (float)$customer_service->fuel_percent : 0;
                $fsc_delta = round($appointment_delta*$fuel_percent/100,2);
            }
            $gst_delta = 0;
            if($appointment_delta>0 && $appointment_gst_applicable){
                $gst_percent = !empty($user->gstpercentage) ? (float)$user->gstpercentage : 18;
                $gst_delta = round(($appointment_delta+$fsc_delta)*$gst_percent/100,2);
            }

            $order_update = array(
                'abc'     => round($final_abc,2),
                'fsc'     => round((float)$order->fsc+$fsc_delta,2),
                'gst'     => round((float)$order->gst+$gst_delta,2),
                'total'   => round((float)$order->total+$appointment_delta+$fsc_delta+$gst_delta,2),
                'lastpay' => round((float)$order->lastpay+$appointment_delta+$fsc_delta+$gst_delta,2)
            );
            if(in_array($order->panel, array('Delhivery Lite','Delhivery Cargo','Delhivery Dense'), true)){
                $carrier=new DelhiveryAppointment();

                $api = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$order->panel));
                $payload = $carrier->payload($data, $expiry);
                $carrier->book($payload, $api->jwt ?? '',(array)config(\Config\DelhiveryAppointment::class));
                $carrier_confirmed = true;
            }
            
            if($user->wallet=='Prepaid'){
                $debit = round($appointment_delta+$fsc_delta+$gst_delta,2);
                if($debit>0 && $debit!=0){
                    $new['login_id']= $data->login_id;
                    $new['status'] = 'Confirm';
                    $new['transaction'] = $order->lrnum;
                    $new['amount'] = '-'.$debit;
                    $new['reason'] = "Debit For Appointment Change LR No : ".$order->lrnum;
                    $new['add_by'] =  session()->get('admin_user')->userName;
                    $new['date'] = date('Y-m-d H:i:s');
                    if (!$this->supportmodel->insert('wallet',$new)) throw new RuntimeException('Wallet adjustment could not be saved.');    
            }
        }
        // Never copy appointment status/remark into the shipment tracking status.
        if (!$this->supportmodel->update('order_waybills',$order_update,$order->id)) throw new RuntimeException('Shipment charges could not be saved.');
        }
        $updated = $id ? $this->supportmodel->update('appointment',$post,$id) : $this->supportmodel->insert('appointment',$post);
        if(!$updated || !Database::connect()->transStatus()){ throw new RuntimeException('Appointment changes could not be saved.'); }
        if (!Database::connect()->transCommit()) throw new RuntimeException('Appointment changes could not be saved.');
        return array('success'=>true,'message'=>'Appointment successfully applied or updated.');
        } catch (Throwable $exception) {
            Database::connect()->transRollback();
            Database::connect()->resetTransStatus();
            $message = $carrier_confirmed
                ? 'Delhivery accepted the appointment, but local changes could not be saved. Contact support before retrying.'
                : $exception->getMessage();
            log_message('error','Admin appointment '.$id.' update failed: '.$message);
            return array('success'=>false,'message'=>$message);
        }
    }
    
    public function appointment_csv_sample(){
        if(!in_array('B2B Order', $GLOBALS['permission'] ?? [])){ return $this->response->setStatusCode(403)->setBody('Access denied.'); }
        $stream = fopen('php://temp','r+');
        fputcsv($stream, array('lrn','date','start_time','end_time','appointment_id','po_number','asn','po_expiry_date','remark'));
        fputcsv($stream, array('220192589',date('Y-m-d',strtotime('+1 day')),'12:00 PM','03:00 PM','','2273410057461','',date('Y-m-d',strtotime('+7 days')),'Replace this sample with your shipment'));
        return $this->masterCsvResponse($stream,'delhivery_appointments_sample.csv');
    }

    public function appointment_csv_preview(){
        if(!in_array('B2B Order', $GLOBALS['permission'] ?? []) || strtolower($this->request->getMethod()) !== 'post'){ return $this->appointment_result(false,'Access denied.'); }
        try {
            
            $rows = (new AppointmentCsv())->read($this->request->getFile('appointment_csv'));
            return $this->response->setJSON(['success'=>true,'rows'=>$rows]);
        } catch(Throwable $exception){ return $this->appointment_result(false,$exception->getMessage()); }
    }

    public function appointment_csv_apply(){
        if(!in_array('B2B Order', $GLOBALS['permission'] ?? []) || strtolower($this->request->getMethod()) !== 'post'){ return $this->appointment_result(false,'Access denied.'); }
        if($this->masterPost('request_id') === null){
            try {
                
                $row=(new AppointmentCsv())->normalize($this->masterPost());
                $result=$this->apply_appointment(0,'Applied',$row['remark'],$row['po_expiry_date'],$row['lrn'],$row);
                return $this->appointment_result($result['success'],$result['message']);
            } catch(Throwable $exception){ return $this->appointment_result(false,$exception->getMessage()); }
        }
        $id = (string)$this->masterPost('request_id');
        $lr = (string)$this->masterPost('lrn');
        if(!ctype_digit($id) || (int)$id<1 || !preg_match('/^[0-9]+$/D',$lr)){ return $this->appointment_result(false,'Invalid request ID or LR number.'); }
        $result = $this->apply_appointment((int)$id, 'Applied', (string)$this->masterPost('remark'), $this->masterPost('po_expiry_date'), $lr);
        return $this->appointment_result($result['success'],$result['message']);
    }

    protected function appointment_result($success, $message){
        return $this->response->setJSON(['success'=>$success,'message'=>$message]);
    }
    

}