<?php include 'Secure.php';
class Activity extends Secure{
    function __construct() {
        parent::__construct();
    }      
    //---------------- LR Transfer --------------------//    
     public function transfer() {
        if(!in_array("B2B Activity", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'LR Transfer']);
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
        $this->load->view('admin/lr_transfer',$data);
        $this->load->view('admin/footer');
    }
    public function lr_transfer() {
       $lrnum = $this->input->post('lrnum');
       $pickup_point = $post['pickup'] = $this->input->post('pickup_point');
       $post['login_id'] = $this->input->post('login_id');
       $condition ="lrnum='".$lrnum."'";
       $num=  $this->supportmodel->getRows('b2b_billing',"lr like '%".$lrnum."%'");
       $order = $this->supportmodel->search_col('order_waybills','awb_status,waybills,customer_id,n_value,cweight,insurance,handling,d_mode,topay,ftopay,job_id,profit,green,abc',$condition);
       if(!empty($order) && $num==0){
              $this->supportmodel->delete_condition('wallet'," reason like '%".$lrnum."%'");
              $user = $this->supportmodel->find_col('registration','panel,matrix,gstpre,gstpercentage,wallet',$post['login_id']);
              $waybill = explode(',',$order->waybills)[0];
               
               if(substr($waybill, 0,6)=='190711'){$post['panel'] = 'TRUXCARGODENSE B2B'; }
               else if(substr($waybill, 0,4)=='2323'){$post['panel'] = 'Delhivery Lite';}
               else if(substr($waybill, 0,2)=='19'){$post['panel'] = $user->panel;}
               else {$post['panel'] = $user->panel;  }
                if($post['panel']!='wrong'){
                  $customer =  $this->supportmodel->find_col('address','state,city,pincode',$order->customer_id); 
                  $pickway =$this->supportmodel->find_col('pickup','state,city,pincode',$pickup_point); 
                  $state1 =  $pickway->state;
                  $city1 =  $pickway->city;
                  $state2 =  $customer->state;
                  $city2 =  $customer->city;
                  $pincode2 =  $customer->pincode;
                  $pincode1 =  $pickway->pincode;
                 $result = $this->b2bmatrix($post['panel']);
                 $matrix = $result['matrix'];
                 $pname = $result['pname'];
                  $pp = $result['pp'];   
                  $suffix= $this->suffix($post['login_id']);
                  if(!empty($suffix)){$b2bpanel= $post['panel']." ".$suffix;}
                  else {$b2bpanel= $post['panel'];}
                  $info = $this->divisor($b2bpanel, $post['login_id']); 
                  $oda_charge = explode(',',$info->oda);
                  $invoice_value=0;
                  $n_val = explode(',',$order->n_value);
                  for($i=0;$i<sizeof($n_val);$i++){
                      $invoice_value = (float)$n_val[$i] + $invoice_value;
                  }
                  $zon = $this->b2b_zone($state1, $state2,$city1,$city2,$post['panel'],$matrix,$pp,$pincode1,$pincode2,$post['login_id']);     
                  $zone1= $zon['zone1']; $zone2= $zon['zone2'];  
             
                  if(!empty($zone1) && !empty($zone2)){ 
                      $price = $this->price($zone1, $zone2,$b2bpanel,$zon['table'],$post['login_id']);          
                      $charge = $price*$order->cweight ;
                      $fuel = $charge*$info->fsc/100;
                      $fm_charge = explode(',',$info->fm); 
                      if($order->insurance=='Yes'){
                          $ins_charge = explode(',',$info->insurance); 
                          $rov = $invoice_value*$ins_charge[0]/100;
                          if(sizeof($ins_charge)>1 && !empty($ins_charge[1]) && $ins_charge[1]>$rov){$rov=$ins_charge[1];}                
                      }
                      else { 
                          $rov_charge = explode(',',$info->rov);
                          $rov = $invoice_value*$rov_charge[0]/100;
                          if(sizeof($rov_charge)>1 && !empty($rov_charge[1]) && $rov_charge[1]>$rov){$rov=$rov_charge[1];}
                      }
                      $oda= $this->b2boda($pincode2,'Delhivery', $order->cweight,$oda_charge,'',$pname);
                      
                      if(sizeof($fm_charge)>0 && !empty($fm_charge[0])){ 
                            $fm = $order->cweight*$fm_charge[0];
                        if(sizeof($fm_charge)>1 && !empty($fm_charge[1]) && $fm_charge[1]>$fm){$fm=$fm_charge[1];}
                       }
                      else { $fm=0; }
                      
                      $subtotal = $charge + $fuel + $rov + $oda + $info->docket + $fm + $order->green + $order->abc + $order->handling;
                      $post['rate'] = $price;
                      $post['freight'] = round($charge,2);
                      $post['fsc'] = $fuel;
                      $post['rov'] = $rov;
                      $post['oda'] = $oda;
                      $post['fm'] = $fm;
                      $post['docket'] = $info->docket;
                      if($order->d_mode!='Prepaid'){                           
                        $topay=$info->topay;
                        $total1 = $subtotal + $topay;
                      }
                      else { $total1=$subtotal; $topay=0;}
              
                      $min = $this->mincost($b2bpanel, $post['login_id']);
                      if($total1<$min){$total1=$min;}
                      if($user->gstpre=='No'){ $post['gst']=0;}
                      else {  $gst = $total1*$user->gstpercentage/100;  $post['gst']= round($gst,2);}
                      $total = $total1 +  $post['gst'];              
                      if($order->topay=='Yes'){$post['amount'] = round($total,2);}
                      else if($order->ftopay=='Yes'){ $post['amount'] = round($total,2) + $order->profit;}
                           
                      $post['cod'] = $topay;
                      $post['total'] = $post['lastpay'] = round($total);
                      $post['instruction'] = 'Transfer By: '.$this->session->userdata('admin_user')->userName;
                      $insert= $this->supportmodel->update_condition('order_waybills',$post,array('lrnum'=>$lrnum));
                      $this->supportmodel->update_condition('address',array('login_id'=>$post['login_id']),array('id'=>$order->customer_id));
                      if($insert){
                        if($user->wallet=='Prepaid' && $order->topay!='Yes' && $order->ftopay!='Yes'){
                             $wdata['login_id'] =$post['login_id'];
                             $wdata['amount'] = '-'.$total; 
                             $wdata['reason'] = "Debit For Order Creation LR No : ".$lrnum;
                             $wdata['status'] = 'Confirm';
                             $wdata['order_id'] = $order->job_id;
                             $wdata['add_by'] = $this->session->userdata('admin_user')->userName;
                             $wdata['date'] = date('Y-m-d H:i:s');
                             $this->supportmodel->insert('wallet',$wdata); 
                        }
                        $this->session->set_flashdata('error','Successfully Updated.');
                        $this->session->set_flashdata('error_class','alert-success');
                        
                      }
                      else{
                        $this->session->set_flashdata('error','Failed To Add Order! Try Later');
                        $this->session->set_flashdata('error_class','alert-danger');  
                      }                     
                  }
                  else {
                       $this->session->set_flashdata('error','Wrong Pricing Updated On it');
                       $this->session->set_flashdata('error_class','alert-danger'); 
                  }
               }
               else {
                   $this->session->set_flashdata('error','Wrong Information Updated On it');
                   $this->session->set_flashdata('error_class','alert-danger'); 
               }   
         }
        else{
            $this->session->set_flashdata('error','This Lr is RTO/DELIVERED. You can not change the panel');
            $this->session->set_flashdata('error_class','alert-danger');            
        }  
          return redirect('admin/activity/transfer'); 
    }
     //---------------- Fix Weight --------------------//    
     public function fix() {
        if(!in_array("B2B Activity", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'Fix Weight']);
         $this->load->view('admin/fix_weight');
        $this->load->view('admin/footer');
    }
    public function fix_weight() {
        $lrnum = $this->input->post('lrnum');  
        $weight1 =  $post['weight'] = $this->input->post('weight');
        $post['count'] = implode(',',$this->input->post('count'));
        $post['length'] = implode(',',$this->input->post('length'));
        $post['height'] = implode(',',$this->input->post('height')); 
        $post['width'] = implode(',',$this->input->post('width'));
         $condition ="lrnum='".$lrnum."'";
        $order = $this->supportmodel->search('order_waybills',$condition);
        
          if((!empty($order) && $order->awb_status!='Deliverd' && $order->awb_status!='RTO') || ($this->session->userdata('admin_user')->userName=='kavita' && !empty($order))){
              $this->supportmodel->delete_condition('wallet'," reason like '%".$lrnum."%'");
              $this->supportmodel->delete_condition('weight_recon',array('awb'=>$lrnum));
              $user = $this->supportmodel->find_col('registration','gstpercentage,gstpre,wallet',$order->login_id);
              $address = $this->supportmodel->find_col('address','pincode',$order->customer_id);
              $pincode2= $address->pincode;
               $suffix= $this->suffix_date($order->login_id,$order->date);
               if(!empty($suffix)){$b2bpanel= $order->panel." ".$suffix;}
               else {$b2bpanel= $order->panel;}
              
               $result = $this->b2bmatrix($order->panel);
               $pname = $result['pname'];
              $info = $this->divisor($b2bpanel,$order->login_id); 
            
              $oda_charge = explode(',',$info->oda);
              $hand_charge = explode(',',$info->handling); 
              $fm_charge = explode(',',$info->fm); 
              $abc_charge = explode(',',$info->abc); 
              $weight2=0; $handling= $qty =0 ;
              for($i=0;$i<sizeof($this->input->post('width'));$i++){
                  $w = (float)$this->input->post('width')[$i]*(float)$this->input->post('length')[$i] * (float)$this->input->post('height')[$i]/$info->divisor;
                  $weight2 = (float)$this->input->post('count')[$i]*$w + $weight2;
                  $qty = $qty+(float)$this->input->post('count')[$i];
                  if($order->panel=='Gati' || $order->panel=='Ekart B2B'){$hand_charge2=$hand_charge[2];}
                  else {$hand_charge2=0;}
                  $handling =  $handling + $this->handling($w,$pname,(float)$this->input->post('count')[$i],$hand_charge[0],$hand_charge[1],$hand_charge2);
              }
              if($weight1>$weight2){$weight3 = $weight1;} else {$weight3 = $weight2;}
              if($weight3>$info->weight){$weight = ceil($weight3);} else {$weight = $info->weight;}  
              if($handling==0 || $qty==1){
                   $w= $weight/$qty; 
                   if($pname=='Gati' || $pname=='Ekart B2B'){$hand_charge2=$hand_charge[2];}
                   else {$hand_charge2=0;}
                   $handling1 = $this->handling($w,$pname,$qty,$hand_charge[0],$hand_charge[1],$hand_charge2);
                    if($handling1>$handling){$handling=$handling1;}
                }
              
              $charge = $order->rate*$weight ;
              $fuel = $charge*$info->fsc/100;
              $oda= $this->b2boda($pincode2,'Delhivery', $order->cweight,$oda_charge,'',$pname);
              if(!empty($order->fm) && sizeof($fm_charge)>0 && !empty($fm_charge[0])){ 
                   $fm = $weight*$fm_charge[0];
                   if(sizeof($fm_charge)>1 && !empty($fm_charge[1]) && $fm_charge[1]>$fm){$fm=$fm_charge[1];}
              }
              else { $fm=0; }
              if(!empty($order->abc) && sizeof($abc_charge)>0 && !empty($abc_charge[0])){ 
                   $abc = $weight*$abc_charge[0];
                   if(sizeof($abc_charge)>1 && !empty($abc_charge[1]) && $abc_charge[1]>$abc){$abc=$abc_charge[1];}
              }
              else { $abc=0; }
              
              if(empty($order->cod)){$cod=0;}else{$cod=$order->cod;}
              if(empty($order->rov)){$rov=0;}else{$rov=$order->rov;}
              if(empty($order->green)){$green=0;}else{$green=$order->green;}
              if(empty($order->discount)){$discount=0;}else{$discount=$order->discount;}
              if(empty($order->lm)){$lm=0;}else{$lm=$order->lm;}
              $subtotal = $charge + $fuel + $rov + $oda + $info->docket + $handling  + $fm + $abc + $green + $cod- $discount+$lm;
              $post['freight'] = round($charge,2);
              $post['fsc'] = $fuel;
              $post['cweight'] = $weight;
              $post['oda'] = $oda;
              $post['handling'] = $handling;
              $post['fm'] = $fm;
              $post['abc'] = $green;
              $min = $this->mincost($b2bpanel, $order->login_id);
              if($subtotal<$min){$total=$min;}else {$total=$subtotal;}
              if($user->gstpre=='No'){ $post['gst']=0;}
              else {  $gst = $total*$user->gstpercentage/100;  $post['gst']= round($gst,2);}
              $total = $total + $post['gst'];   
              if($order->topay=='Yes'){$post['amount'] = round($total,2);}
              else if($order->ftopay=='Yes'){ $post['amount'] = round($total,2) + $order->profit;}
              $post['total'] = $post['lastpay'] = round($total);
              $post['instruction'] = 'Fix Weight By :'.$this->session->userdata('admin_user')->userName;
              $insert= $this->supportmodel->update_condition('order_waybills',$post,array('lrnum'=>$lrnum));
              if($insert){
                 if($user->wallet=='Prepaid' && $order->topay!='Yes' && $order->ftopay!='Yes'){
                    $wdata['login_id'] =$order->login_id;
                    $wdata['amount'] = '-'.$total; 
                    $wdata['reason'] = "Debit For Order Creation LR No : ".$lrnum;
                    $wdata['status'] = 'Confirm';
                    $wdata['order_id'] = $order->job_id;
                    $wdata['add_by'] = $this->session->userdata('admin_user')->userName;
                    $wdata['date'] = date('Y-m-d H:i:s');
                    $this->supportmodel->insert('wallet',$wdata); 
                  }
                  $this->session->set_flashdata('error','Successfully Updated.');
                  $this->session->set_flashdata('error_class','alert-success');
               }
               else{
                 $this->session->set_flashdata('error','Failed To Add Order! Try Later');
                 $this->session->set_flashdata('error_class','alert-danger');  
               }                     
         }
        else{
            $this->session->set_flashdata('error','This Lr is RTO/DELIVERED. You can not change the panel');
            $this->session->set_flashdata('error_class','alert-danger');            
        }  
          return redirect('admin/activity/fix'); 
    }
     ///////---------- PUR Penalty-----------------
    public function penalty() {
        $this->load->view('admin/header',['page_title'=>'PUR Penalty']);
        $this->load->view('admin/pur_penalty');
        $this->load->view('admin/footer');
    }
    public function import_penalty(){
     $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
               while(($row = fgetcsv($handle, 1000, ",")) !== false){
                   if($rowCount<>0 && !empty($row)){
                       $username = $row[0];
                       $post['reason'] = $row[1];
                       $post['transaction'] = $row[2];
                       $post['date'] = date('Y-m-d H:i:s');  
                       $post['status'] = 'Confirm';
                       $user = $this->supportmodel->search_col('registration','id',array('username'=>$username));                      
                       if($user){
                           $post['login_id']= $user->id;
                           $post['amount']= '-50'; 
                           $post['add_by']=  $this->session->userdata('admin_user')->userName;  
                           $this->supportmodel->insert('wallet',$post);
                            $insertCount++;                                              
                        }
                        $notAddCount = ($rowCount - $insertCount);                       
                        $successMsg = 'Imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Not Inserted ('.$notAddCount.')';
                        $this->session->set_flashdata('error', $successMsg);
                        $this->session->set_flashdata('error_class','alert-success');
                    }
                    else{
                       $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                       $this->session->set_flashdata('error_class','alert-danger');
                    }
		   $rowCount = $rowCount + 1;
		 }                        
              }
              else{
                   $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                   $this->session->set_flashdata('error_class','alert-danger');
                }
        }
        else{
             $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
             $this->session->set_flashdata('error_class','alert-danger');
        }         
      return redirect('admin/activity/penalty/');
    }
}