<?php include 'Secure.php';
class Info extends Secure{ 
    function __construct() { parent::__construct();}
     
     
    ///--------------------- Training ------------------------// 
    public function training($count=0){ 
        if(in_array("Update Training", $GLOBALS['permission'])) { $condition='1=1';} 
        else { $condition= "emp='".$this->session->userdata('admin_user')->userName."'";}
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
           $this->session->set_userdata('apply','apply'); 
            //-----login --------///
             if(!empty($this->input->post('emp'))){$login_id = $this->input->post('emp'); $this->session->set_userdata('emp',$login_id);}
             else { $login_id= $this->session->userdata('emp');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and emp='".$login_id."'";}
             
            //-----status --------///
             if(!empty($this->input->post('status'))){$status = $this->input->post('status'); $this->session->set_userdata('status',$status);}
             else { $status= $this->session->userdata('status');} 
             if(!empty($status) && $status!='All'){$condition.= " and status='".$status."'";} 
            
        }  
        $config = array();
        $config["base_url"] = base_url() . "admin/info/training";        
        $config["total_rows"] = $this->supportmodel->getRows('training',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['key'] = $this->supportmodel->show_limit('training',$config["per_page"], $page,'Desc',$condition);
        $data['user'] = function($id){
           $regis = $this->supportmodel->find('registration', $id);
           return  $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last.'<br>('.$regis->phone.')'; 
        };  
        $data['team'] = $this->supportmodel->show_condition('users','ASC',"userName!='Admin'");
        $this->load->view('admin/header',['page_title'=>'Training Slot']);
        $this->load->view('admin/training', $data);
        $this->load->view('admin/footer');
    }
    public function update(){
        $id = $this->input->post('id');
        $data = $this->supportmodel->find('training',$id); 
        $team = $this->supportmodel->show_condition('users','ASC',"userName!='Admin'");
         echo '<div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong id="show1"> Update Status</strong></h4>
            </div>';
        echo ' <div class="modal-body"> 
                   <input type="hidden" name="'.$this->security->get_csrf_token_name().'" value="'.$this->security->get_csrf_hash().'" /> 
                   <div class="row">                                        
                        <div class="col-md-12">  <label style="width: 100%;color: #3f51b5;font-size: 16px;">Current status is : '.$data->status.'</label></div>
                        <div class="col-md-6"> 
                         <input type="hidden" name="id" id="id" value="'.$data->id.'">
                         <label class=" mt-20">Status</label>
                          <select class="form-control" name="status">
                           <option value="Open"'; if($data->status=='Open'){ echo 'selected="selected"';} echo '>Open</option>
                           <option value="Processing"'; if($data->status=='Processing'){ echo 'selected="selected"';} echo '>Processing</option>                        
                          </select>
                        </div>
                        <div class="col-md-6">
                        <label class=" mt-20">Team</label>
                          <select class="form-control" name="emp" id="emp">';
                          foreach ($team as $team){
                              echo '<option value="'.$team->userName.'"'; if($data->emp==$team->userName){ echo 'selected="selected"';} echo '>'.$team->userName.'</option>';
                          }
                         echo '</select>
                          <span class="red" id="rror2"></span>  </div>
                        <div class="col-md-12"> 
                        <label class=" mt-20">Message To Client</label>
                        <input type="text" class="form-control" name="msg" value="'.$data->msg.'">                           
                    </div>
                    </div>                
            </div>';
        echo ' <div class="modal-footer">
                 <input type="submit" id="submit" value="Submit" class="btn btn-primary">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>                
            </div>';        
    }
    public function save(){
        $post['status'] = $this->input->post('status');
        $id = $this->input->post('id');
        if(!empty($this->input->post('remark'))){
             $post['remark'] = $this->input->post('remark');
        }
        else{
           $post['emp'] = $this->input->post('emp');      
           $post['msg'] = $this->input->post('msg');
           $post['add_by'] = $this->session->userdata('admin_user')->userName;  
        }
        echo $this->supportmodel->update('training',$post,$id);        
    }
    public function reply(){
        $id = $this->input->post('id');
        $data = $this->supportmodel->find('training',$id); 
        echo '<div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong id="show1">Add Remark</strong></h4>
            </div>';
        echo ' <div class="modal-body"> 
                   <input type="hidden" name="'.$this->security->get_csrf_token_name().'" value="'.$this->security->get_csrf_hash().'" /> 
                   <div class="row">                                        
                        <div class="col-md-12">  <label style="width: 100%;color: #3f51b5;font-size: 16px;">Current status is : '.$data->status.'</label></div>
                        <div class="col-md-12"> 
                         <input type="hidden" name="id" id="id" value="'.$data->id.'">
                         <label class=" mt-20">Status</label>
                          <select class="form-control" name="status">
                           <option value="Processing"'; if($data->status=='Processing'){ echo 'selected="selected"';} echo '>Processing</option>
                           <option value="Completed"'; if($data->status=='Completed'){ echo 'selected="selected"';} echo '>Completed</option>  
                          </select>
                        </div>                        
                        <div class="col-md-12"> 
                        <label class=" mt-20">Remark</label>
                        <input type="text"  class="form-control" name="remark" value="'.$data->remark.'">                           
                    </div>
                    
                    </div>                
            </div>';
        echo ' <div class="modal-footer">
                 <input type="submit" id="submit" value="Submit" class="btn btn-primary">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>                
            </div>';        
    } 
    ///---------------Appointment--------------///
    public function appointment($count=0){ 
        if(!in_array("B2B Order", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $condition='1=1';
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
           $this->session->set_userdata('apply','apply'); 
            //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
             
            //-----status --------///
             if(!empty($this->input->post('status'))){$status = $this->input->post('status'); $this->session->set_userdata('status',$status);}
             else { $status= $this->session->userdata('status');} 
             if(!empty($status) && $status!='All'){$condition.= " and status='".$status."'";} 
            ///--------- lr no------------//
             if(!empty($this->input->post('lrn'))){  $lrn = $this->input->post('lrn'); $this->session->set_userdata('lrn',$lrn);}
             else { $lrn = $this->session->userdata('lrn');}
             if(!empty($lrn)){ 
                $condition.= " and lrnum='".$lrn."'";
              }
              else {$this->session->unset_userdata('lrn');}
              //--------- Date----------//
             if(!empty($this->input->post('date'))){$date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
             else { $date = $this->session->userdata('date');  }
            
             if(!empty($date)){    
                if($date=='Custom Range'){  
                     if(!empty($this->input->post('date1'))){
                         $order_date1 = $this->input->post('date1');  
                         $order_date2 = $this->input->post('date2');
                         $this->session->set_userdata('date1',$order_date1);
                         $this->session->set_userdata('date2',$order_date2);
                         }
                     else {
                         $order_date1 = $this->session->userdata('date1');             
                         $order_date2 = $this->session->userdata('date2');                         
                     }           
                     $condition.= " and date between  '".$order_date1."' and '".$order_date2."'";   
                }else { $condition.= $this->condition($date,'date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }  
            
        }  
        $config = array();
        $config["base_url"] = base_url() . "admin/info/appointment";        
        $config["total_rows"] = $this->supportmodel->getRows('appointment',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['key'] = $this->supportmodel->show_limit('appointment',$config["per_page"], $page,'Desc',$condition);
        $data['user'] = function($id){
           $regis = $this->supportmodel->find('registration', $id);
           return  $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last.'<br>('.$regis->phone.')'; 
        }; 
         $data['reg'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $this->load->view('admin/header',['page_title'=>'Delivery Appointment']);
        $this->load->view('admin/appointment', $data);
        $this->load->view('admin/footer');
    }
    // public function appointment_status(){
    //     $id = $this->input->post('id');
    //     $data = $this->supportmodel->find_col('appointment','id,status,remark',$id); 
    //     echo '<div class="modal-header">
    //             <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
    //             <h4 class="modal-title"><strong id="show1">Add Remark</strong></h4>
    //         </div>';
    //     echo ' <div class="modal-body"> 
    //               <input type="hidden" name="'.$this->security->get_csrf_token_name().'" value="'.$this->security->get_csrf_hash().'" /> 
    //               <div class="row">                                        
    //                     <div class="col-md-12">  <label style="width: 100%;color: #3f51b5;font-size: 16px;">Current status is : '.$data->status.'</label></div>
    //                     <div class="col-md-12"> 
    //                      <input type="hidden" name="id" id="id" value="'.$data->id.'">
    //                      <label class=" mt-20">Status</label>
    //                       <select class="form-control" name="status">
    //                       <option value="Open"'; if($data->status=='Open'){ echo 'selected="selected"';} echo '>Open</option>
    //                       <option value="Applied"'; if($data->status=='Applied'){ echo 'selected="selected"';} echo '>Applied</option>  
    //                       </select>
    //                     </div>                        
    //                     <div class="col-md-12"> 
    //                     <label class=" mt-20">Remark</label>
    //                     <input type="text"  class="form-control" name="remark" value="'.$data->remark.'">                           
    //                 </div>
                    
    //                 </div>                
    //         </div>';
    //     echo ' <div class="modal-footer">
    //              <input type="submit" id="submit" value="Submit" class="btn btn-primary">
    //             <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>                
    //         </div>';        
    // } 
    
        public function appointment_status()
        {
            if(!in_array('B2B Order', $GLOBALS['permission'] ?? [])){ show_error('Access denied.',403); return; }
            $id = $this->input->post('id');
            $data = $this->supportmodel->find_col('appointment','id,status,remark',$id); 
            if(empty($data)){ show_error('Appointment not found.',404); return; }
            $appointment = $this->supportmodel->find_col('appointment','login_id,lrnum',$id);
            $shipment = $this->supportmodel->search_col('order_waybills','panel',array('lrnum'=>$appointment->lrnum,'login_id'=>$appointment->login_id));
            $is_delhivery = $shipment && in_array($shipment->panel, array('Delhivery Lite','Delhivery Cargo','Delhivery Dense'), true);
            echo '<div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title"><strong id="show1">Add Remark</strong></h4>
                </div>';
            echo ' <div class="modal-body"> 
                       <input type="hidden" name="'.$this->security->get_csrf_token_name().'" value="'.$this->security->get_csrf_hash().'" /> 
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
                            <input type="text"  class="form-control" name="remark" value="'.html_escape($data->remark).'">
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
    
    // public function appointment_update(){
    //     $post['status'] = $this->input->post('status');
    //     $id = $this->input->post('id');
    //     $post['remark'] = $this->input->post('remark');
    //     $post['add_by'] = $this->session->userdata('admin_user')->userName;
    //     if($post['status']=='Applied'){
    //         $data = $this->supportmodel->find_col('appointment','login_id,lrnum',$id); 
    //         $user = $this->supportmodel->find_col('registration','gstpre,gstpercentage,wallet',$data->login_id);
    //         $order = $this->supportmodel->search_col('order_waybills','lrnum,login_id,panel,cweight,date,freight,fsc,rov,cod,oda,handling,fm,green,docket,gst,lastpay',array('lrnum'=>$data->lrnum));
    //         $suffix= $this->suffix_date($order->login_id,$order->date);
    //         if(!empty($suffix)){$b2bpanel= $order->panel." ".$suffix;}
    //         else {$b2bpanel= $order->panel;}
    //         $info = $this->divisor($b2bpanel,$data->login_id); 
    //         $abc_charge = explode(',',$info->abc); 
    //         $weight = $order->cweight;
    //         if(sizeof($abc_charge)>0 && !empty($abc_charge[0])){
    //               $abc = $weight*$abc_charge[0];
    //               if(sizeof($abc_charge)>1 && !empty($abc_charge[1]) && $abc_charge[1]>$abc){$abc=$abc_charge[1];}
    //         }
    //         else { $abc=0; }
           
    //         if(empty($order->freight)){$freight=0;} else{$freight = $order->freight;}
    //         if(empty($order->fsc)){$fsc=0;}else {$fsc = $order->fsc;}
    //         if(empty($order->rov)){$rov=0;}else {$rov = $order->rov;}
    //         if(empty($order->cod)){$cod=0;}else {$cod = $order->cod;}
    //         if(empty($order->oda)){$oda=0;}else {$oda = $order->oda;}
    //         if(empty($order->fm)){$fm=0;}else {$fm = $order->fm;}
    //         if(empty($order->green)){$green=0;}else {$green = $order->green;}
    //         if(empty($order->docket)){$docket=0;}else {$docket=$order->docket;}
    //         if(empty($order->handling)){$handling=0;}else {$handling = $order->handling;}
                           
    //         $total = $freight + $fsc + $rov + $oda + $cod + $docket + $fm + $abc + $green + $handling;
            
    //         $min=$this->mincost($b2bpanel, $data->login_id);
    //         if($total<$min){$total=$min;}
    //         if(empty($order->gst) || $data->gst==0){ $post['gst']=0;}
    //         else { $gst = $total*$user->gstpercentage/100;  $post['gst'] = round($gst,2);}
    //         $grand = $total + $post['gst'];
    //         $post['abc']=$abc;
    //         $post['total']= $post['lastpay']= round($grand,2);
            
    //         if($user->wallet=='Prepaid'){
    //             $debit = $post['total']- $order->lastpay;  
    //             if($debit>0 && $debit!=0){
    //                 $new['login_id']= $data->login_id;
    //                 $new['status'] = 'Confirm';
    //                 $new['transaction'] = $order->lrnum;
    //                 $new['amount'] = '-'.$debit;
    //                 $new['reason'] = "Debit For Appointment Change LR No : ".$order->lrnum;
    //                 $new['add_by'] =  $this->session->userdata('admin_user')->userName;
    //                 $new['date'] = date('Y-m-d H:i:s');
    //                 $this->supportmodel->insert('wallet',$new);    
    //         }
    //     }
    //     $this->supportmodel->update_condition('order_waybills',$post,array('lrnum'=>$data->lrnum)); 
    //     }
    //     echo $this->supportmodel->update('appointment',$post,$id);        
    // } 
    
    
    public function appointment_update()
    { 
        if(!in_array('B2B Order', $GLOBALS['permission'] ?? [])){ return $this->appointment_result(false,'Access denied.'); }
        if($this->input->method() !== 'post'){ return $this->appointment_result(false,'Use the appointment update form.'); }
        $post['status'] = $this->input->post('status');
        $id = (int)$this->input->post('id');
        if($id<1 || !in_array($post['status'], array('Open','Applied'),true)){ return $this->appointment_result(false,'Invalid appointment or status.'); }
        $post['remark'] = $this->input->post('remark');
        $result = $this->apply_appointment($id, $post['status'], $post['remark'], $this->input->post('po_expiry_date'));
        return $this->appointment_result($result['success'], $result['message']);
    }
    
     protected function apply_appointment($id, $status, $remark, $expiry, $expected_lr = null, $csv = null){
        $post = array('status'=>$status,'remark'=>$remark);
        $post['add_by'] = $this->session->userdata('admin_user')->userName; 
        $carrier_confirmed = false;
        $this->db->trans_begin();
        try {
        // Serialize repeated submissions before contacting the carrier or charging.
        if($csv !== null){
            $shipment = $this->db->query('SELECT * FROM order_waybills WHERE lrnum = ? FOR UPDATE',array($expected_lr))->row();
            if(!$shipment || !in_array($shipment->panel,array('Delhivery Lite','Delhivery Cargo','Delhivery Dense'),true)){ throw new RuntimeException('A Delhivery shipment with this LR was not found.'); }
            $data = $this->db->query('SELECT * FROM appointment WHERE lrnum = ? AND login_id = ? ORDER BY id DESC LIMIT 1 FOR UPDATE',array($expected_lr,$shipment->login_id))->row();
            if($data && $data->status === 'Applied'){ throw new RuntimeException('This appointment has already been applied.'); }
            $id = $data ? (int)$data->id : 0;
            $details=array('lrnum'=>$expected_lr,'login_id'=>$shipment->login_id,'date'=>$csv['date'],'start'=>$csv['start_time'],'end'=>$csv['end_time'],'aid'=>$csv['appointment_id'],'po'=>$csv['po_number'],'asn'=>$csv['asn']);
            $data=(object)array_merge($details,array('status'=>'Open'));
            $post=array_merge($post,$details);
        } else {
            $data = $this->db->query('SELECT * FROM appointment WHERE id = ? FOR UPDATE', array($id))->row();
        }
        if(empty($data)){ throw new RuntimeException('Appointment not found.'); }
        if($expected_lr !== null && (string)$data->lrnum !== $expected_lr){ throw new RuntimeException('CSV LR number does not match the saved appointment.'); }
        if($data->status === 'Applied'){ throw new RuntimeException('This appointment has already been applied.'); }
        if($post['status']=='Applied'){
            $user = $this->supportmodel->find_col('registration','gstpre,gstpercentage,wallet',$data->login_id);
            $order = $this->db->query('SELECT * FROM order_waybills WHERE lrnum = ? AND login_id = ? FOR UPDATE', array($data->lrnum,$data->login_id))->row();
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
                $this->load->library('Delhivery_appointment');
                $this->config->load('delhivery_appointment');
                $api = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$order->panel));
                $payload = $this->delhivery_appointment->payload($data, $expiry);
                $this->delhivery_appointment->book($payload, $api->jwt ?? '', $this->config->item('delhivery_appointment'));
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
                    $new['add_by'] =  $this->session->userdata('admin_user')->userName;
                    $new['date'] = date('Y-m-d H:i:s');
                    $this->supportmodel->insert('wallet',$new);    
            }
        }
        // Never copy appointment status/remark into the shipment tracking status.
        $this->supportmodel->update_condition('order_waybills',$order_update,array('lrnum'=>$data->lrnum));
        }
        $updated = $id ? $this->supportmodel->update('appointment',$post,$id) : $this->supportmodel->insert('appointment',$post);
        if(!$updated || !$this->db->trans_status()){ throw new RuntimeException('Appointment changes could not be saved.'); }
        $this->db->trans_commit();
        return array('success'=>true,'message'=>'Appointment successfully applied or updated.');
        } catch (Exception $exception) {
            $this->db->trans_rollback();
            $message = $carrier_confirmed
                ? 'Delhivery accepted the appointment, but local changes could not be saved. Contact support before retrying.'
                : $exception->getMessage();
            log_message('error','Admin appointment '.$id.' update failed: '.$message);
            return array('success'=>false,'message'=>$message);
        }
    }
    
    public function appointment_csv_sample(){
        if(!in_array('B2B Order', $GLOBALS['permission'] ?? [])){ show_error('Access denied.',403); return; }
        $stream = fopen('php://temp','r+');
        fputcsv($stream, array('lrn','date','start_time','end_time','appointment_id','po_number','asn','po_expiry_date','remark'));
        fputcsv($stream, array('220192589',date('Y-m-d',strtotime('+1 day')),'12:00 PM','03:00 PM','','2273410057461','',date('Y-m-d',strtotime('+7 days')),'Replace this sample with your shipment'));
        rewind($stream); $csv = stream_get_contents($stream); fclose($stream);
        return $this->output->set_content_type('text/csv')->set_header('Content-Disposition: attachment; filename="delhivery_appointments_sample.csv"')->set_output($csv);
    }

    public function appointment_csv_preview(){
        if(!in_array('B2B Order', $GLOBALS['permission'] ?? []) || $this->input->method() !== 'post'){ return $this->appointment_result(false,'Access denied.'); }
        try {
            $this->load->library('Appointment_csv');
            $rows = $this->appointment_csv->read($_FILES['appointment_csv'] ?? array());
            return $this->output->set_content_type('application/json')->set_output(json_encode(array('success'=>true,'rows'=>$rows)));
        } catch(Exception $exception){ return $this->appointment_result(false,$exception->getMessage()); }
    }

    public function appointment_csv_apply(){
        if(!in_array('B2B Order', $GLOBALS['permission'] ?? []) || $this->input->method() !== 'post'){ return $this->appointment_result(false,'Access denied.'); }
        if($this->input->post('request_id') === null){
            try {
                $this->load->library('Appointment_csv');
                $row=$this->appointment_csv->normalize($this->input->post());
                $result=$this->apply_appointment(0,'Applied',$row['remark'],$row['po_expiry_date'],$row['lrn'],$row);
                return $this->appointment_result($result['success'],$result['message']);
            } catch(Exception $exception){ return $this->appointment_result(false,$exception->getMessage()); }
        }
        $id = (string)$this->input->post('request_id');
        $lr = (string)$this->input->post('lrn');
        if(!ctype_digit($id) || (int)$id<1 || !preg_match('/^[0-9]+$/D',$lr)){ return $this->appointment_result(false,'Invalid request ID or LR number.'); }
        $result = $this->apply_appointment((int)$id, 'Applied', (string)$this->input->post('remark'), $this->input->post('po_expiry_date'), $lr);
        return $this->appointment_result($result['success'],$result['message']);
    }

    protected function appointment_result($success, $message){
        return $this->output->set_content_type('application/json')->set_output(json_encode(array('success'=>$success,'message'=>$message)));
    }
    
}