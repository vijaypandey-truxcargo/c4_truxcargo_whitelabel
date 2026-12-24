<?php include 'Secure.php';
class Weight extends Secure{
    function __construct() {  parent::__construct();}
    
    public function index($count=0){
         if(!in_array("View Weight", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if($count==='all'){$this->session->unset_userdata('apply');$count=0;} 
         $this->load->view('admin/header',['page_title'=>'Weight Reconciliation']);          
         if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
             $this->session->set_userdata('apply','apply');
             $condition = "1=1";
             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and weight_recon.login_id='".$login_id."'";} 
             
              //-----panel --------///
             if(!empty($this->input->post('panel'))){$panel = $this->input->post('panel'); $this->session->set_userdata('panel',$panel);}
             else { $panel = $this->session->userdata('panel');} 
             if(!empty($panel) && $panel!='All'){$condition.= " and order_waybills.panel='".$panel."'";} 
            
             ///--------- lr no------------//
             if(!empty($this->input->post('lrn'))){  $lrn = $this->input->post('lrn'); $this->session->set_userdata('lrn',$lrn);}
             else { $lrn = $this->session->userdata('lrn');}
             if(!empty($lrn)){ 
                $ee= explode(' ',$lrn);
                $lrnum='';
                foreach ($ee as $ee){
                  if(empty($lrnum)){ $lrnum= "'".$ee."'";}
                  else { $lrnum= $lrnum.",'".$ee."'";} 
                }
                $condition.= " and weight_recon.awb in (".$lrnum.")";
              }
              else {$this->session->unset_userdata('lrn');}
            
             //--------- Date----------//
             if(!empty($this->input->post('date'))){ $date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
             else {$date = $this->session->userdata('date');}
           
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
                     $date2 = date('Y-m-d',strtotime("+1 days".$order_date2));                     
                     $condition.= " and weight_recon.date between  '".$order_date1."' and '".$date2."'";   
                } else { $condition.= $this->condition($date,'weight_recon.date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             } 
         }  
       else { 
              $order_date1 = date('Y-m-d',strtotime("+1 days"));           
              $order_date2 = date('Y-m-d',strtotime("-7 days"));
              $this->session->set_userdata('date','7 Days');
              $condition= "date between  '".$order_date2."' and '".$order_date1."'";
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('lrn');
              $this->session->unset_userdata('panel'); 
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
       }
        
        $config = array();
        $config["base_url"] = base_url() . "admin/weight/index";
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        if(!empty($panel) && $panel!='All'){
            $config["total_rows"] = $this->supportmodel->getRows_inner('weight_recon','order_waybills','weight_recon.id','weight_recon.awb=order_waybills.lrnum',$condition);
            $data['code'] = $this->supportmodel->show_limit_inner('weight_recon','order_waybills','weight_recon.id,weight_recon.awb,weight_recon.login_id,weight_recon.transaction,weight_recon.charged_weight,weight_recon.weight,weight_recon.pre_amt,weight_recon.amount,weight_recon.wallet,weight_recon.date',$config["per_page"], $page, 'weight_recon.id','DESC','weight_recon.awb=order_waybills.lrnum',$condition);
        }
        else { 
            $config["total_rows"] = $this->supportmodel->getRows('weight_recon',$condition);
            $data['code'] = $this->supportmodel->show_limit('weight_recon',$config["per_page"], $page, 'DESC',$condition);
        }
        $this->pagination->initialize($config);   	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
         
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
        $data['panel'] = $this->supportmodel->select_rows('b2b-partner','title','ASC'); 
       
        $data['detail'] = function($id){
             $show = $this->supportmodel->find_col('registration','first,last,username',$id); 
             return $show->first.' '.$show->last.'<br><b>'.$show->username.'</b>';             
        };
        $data['order'] = function($awb,$wallet){ 
            return $this->order_info($awb, $wallet);
        };
         $data['condition'] = $condition;
        $this->load->view('admin/weight_reconciliation', $data);
        $this->load->view('admin/footer');
    }
    
    public function raised($count=0){
         if(!in_array("View Weight", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if($count==='all' || $count==0){$this->session->unset_userdata('apply');$count=0;} 
         $this->load->view('admin/header',['page_title'=>'Disputes Raised']);          
         if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
             $this->session->set_userdata('apply','apply');
               
             //-----status --------///
             if(!empty($this->input->post('status'))){$status = $this->input->post('status'); $this->session->set_userdata('status',$status);}
             else { $status= $this->session->userdata('status');} 
             if(!empty($status) && $status!='All'){$condition= "   weight_recon.status ='".$status."'";} 
             else { $condition = " weight_recon.status IN ('Open','Pending')";}

             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and weight_recon.login_id='".$login_id."'";} 
             
              //-----panel --------///
             if(!empty($this->input->post('panel'))){$panel = $this->input->post('panel'); $this->session->set_userdata('panel',$panel);}
             else { $panel = $this->session->userdata('panel');} 
             if(!empty($panel) && $panel!='All'){$condition.= " and order_waybills.panel='".$panel."'";} 
            
             ///--------- lr no------------//
             if(!empty($this->input->post('lrn'))){  $lrn = $this->input->post('lrn'); $this->session->set_userdata('lrn',$lrn);}
             else { $lrn = $this->session->userdata('lrn');}
             if(!empty(trim($lrn))){ 
                $ee= explode(' ',$lrn);
                $lrnum='';
                foreach ($ee as $ee){
                  if(empty($lrnum)){ $lrnum= "'".$ee."'";}
                  else { $lrnum= $lrnum.",'".$ee."'";} 
                }
                $condition.= " and  weight_recon.awb in (".$lrnum.")";
              }
              else {$this->session->unset_userdata('lrn');}
            
             //--------- Date----------//
             if(!empty($this->input->post('date'))){ $date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
             else {$date = $this->session->userdata('date');}           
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
                     $date2 = date('Y-m-d',strtotime("+1 days".$order_date2));   
                     $condition.= " and  weight_recon.date between  '".$order_date1."' and '".$date2."'";   
                }else { $condition.= $this->condition($date,' weight_recon.date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             } 
         }  
         else { 
              $order_date1 = date('Y-m-d',strtotime("+1 days"));           
              $order_date2 = date('Y-m-d',strtotime("-7 days"));
              $this->session->set_userdata('date','7 Days');
              $condition= "status IN ('Open','Pending') and date between  '".$order_date2."' and '".$order_date1."'";
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('status');
              $this->session->unset_userdata('lrn');
              $this->session->unset_userdata('panel');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
         }        
         $config = array();
         $config["base_url"] = base_url() . "admin/weight/raised";
         $config["per_page"] = 10;
         $config["uri_segment"] = 4;
         $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        
         if(!empty($panel) && $panel!='All'){
            $config["total_rows"] = $this->supportmodel->getRows_inner('weight_recon','order_waybills','weight_recon.id','weight_recon.awb=order_waybills.lrnum',$condition);
            $data['code'] = $this->supportmodel->show_limit_inner('weight_recon','order_waybills','weight_recon.id,weight_recon.awb,weight_recon.login_id,weight_recon.transaction,weight_recon.charged_weight,weight_recon.weight,weight_recon.pre_amt,weight_recon.amount,weight_recon.wallet,weight_recon.date',$config["per_page"], $page, 'weight_recon.id','DESC','weight_recon.awb=order_waybills.lrnum',$condition);
         }
         else { 
            $config["total_rows"] = $this->supportmodel->getRows('weight_recon',$condition);
            $data['code'] = $this->supportmodel->show_limit('weight_recon',$config["per_page"], $page, 'DESC',$condition);
         }
         $this->pagination->initialize($config);        
         $data["count"] = $count;
         $data["links"] = $this->pagination->create_links();
         
         $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
         $data['detail'] = function($id){
             $show = $this->supportmodel->find_col('registration','first,last,username',$id); 
             return $show->first.' '.$show->last.'<br><b>'.$show->username.'</b>';             
         };
         $data['order'] = function($awb,$wallet){ 
            return $this->order_info($awb, $wallet);
         };
         $data['panel'] = $this->supportmodel->select_rows('b2b-partner','title','ASC'); 
         $data['condition'] = $condition;
         $this->load->view('admin/disputes_raised', $data);
         $this->load->view('admin/footer');
    }
    
    public function settled($count=0){
         if(!in_array("View Weight", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if($count==='all' || $count==0){$this->session->unset_userdata('apply');$count=0;} 
         $this->load->view('admin/header',['page_title'=>'Disputes Setteled']);          
         if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
             $this->session->set_userdata('apply','apply');
             $condition = "weight_recon.status='Close'";
             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and weight_recon.login_id='".$login_id."'";} 
             
              //-----add by --------///
             if(!empty($this->input->post('add_by'))){$add_by = $this->input->post('add_by'); $this->session->set_userdata('add_by',$add_by);}
             else { $add_by= $this->session->userdata('add_by');} 
             if(!empty($add_by) && $add_by!='All'){$condition.= " and weight_recon.add_by='".$add_by."'";} 
             
              //-----panel --------///
             if(!empty($this->input->post('panel'))){$panel = $this->input->post('panel'); $this->session->set_userdata('panel',$panel);}
             else { $panel = $this->session->userdata('panel');} 
             if(!empty($panel) && $panel!='All'){$condition.= " and order_waybills.panel='".$panel."'";} 
            
              ///--------- lr no------------//
             if(!empty($this->input->post('lrn'))){  $lrn = $this->input->post('lrn'); $this->session->set_userdata('lrn',$lrn);}
             else { $lrn = $this->session->userdata('lrn');}
             if(!empty(trim($lrn))){ 
                $ee= explode(' ',$lrn);
                $lrnum='';
                foreach ($ee as $ee){
                  if(empty($lrnum)){ $lrnum= "'".$ee."'";}
                  else { $lrnum= $lrnum.",'".$ee."'";} 
                }
                $condition.= " and weight_recon.awb in (".$lrnum.")";
              }
              else {$this->session->unset_userdata('lrn');}
            
             //--------- Date----------//
             if(!empty($this->input->post('date'))){ $date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
             else {$date = $this->session->userdata('date');}           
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
                     $date2 = date('Y-m-d',strtotime("+1 days".$order_date2));   
                     $condition.= " and weight_recon.udate between  '".$order_date1."' and '".$date2."'";   
                } else { $condition.= $this->condition($date,'weight_recon.udate');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             } 
        }  
        else { 
              $order_date1 = date('Y-m-d',strtotime("+1 days"));           
              $order_date2 = date('Y-m-d',strtotime("-7 days"));
              $this->session->set_userdata('date','7 Days');
              $condition= "status='Close' and udate between  '".$order_date2."' and '".$order_date1."'";
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('lrn');
              $this->session->unset_userdata('panel');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
       }
        
        $config = array();
        $config["base_url"] = base_url() . "admin/weight/settled";
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;
          $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        if(!empty($panel) && $panel!='All'){
            $config["total_rows"] = $this->supportmodel->getRows_inner('weight_recon','order_waybills','weight_recon.id','weight_recon.awb=order_waybills.lrnum',$condition);
            $data['code'] = $this->supportmodel->show_limit_inner('weight_recon','order_waybills','weight_recon.id,weight_recon.awb,weight_recon.login_id,weight_recon.transaction,weight_recon.charged_weight,weight_recon.weight,weight_recon.pre_amt,weight_recon.amount,weight_recon.wallet,weight_recon.date,weight_recon.udate,,weight_recon.add_by',$config["per_page"], $page, 'weight_recon.id','DESC','weight_recon.awb=order_waybills.lrnum',$condition);
        }
        else { 
            $config["total_rows"] = $this->supportmodel->getRows('weight_recon',$condition);
            $data['code'] = $this->supportmodel->show_limit('weight_recon',$config["per_page"], $page, 'DESC',$condition);
        }
        $this->pagination->initialize($config);    
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
       
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
        $data['detail'] = function($id){
             $show = $this->supportmodel->find_col('registration','first,last,username',$id); 
             return $show->first.' '.$show->last.'<br><b>'.$show->username.'</b>';             
        };
        $data['order'] = function($awb,$wallet){ 
            return $this->order_info($awb, $wallet);
        };
        $data['panel'] = $this->supportmodel->select_rows('b2b-partner','title','ASC'); 
        $data['condition'] = $condition;
        $this->load->view('admin/disputes_settled', $data);
        $this->load->view('admin/footer');
    }
    
    public function import_daily(){
     $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
               while(($row = fgetcsv($handle, 1000, ",")) !== false){
                   if($rowCount<>0 && !empty($row)){
                       $post['awb'] = $row[0];
                       $post['charged_weight'] = str_replace(',','',$row[1]);
                       $post['date'] = date('Y-m-d H:i:s');                     
                       $conn= "lrnum='".$post['awb']."' and awb_status!='Not Picked'";
                       $num = $this->supportmodel->getRows('order_waybills',$conn);
                       $num1 = $this->supportmodel->getRows('weight_recon',array('awb'=>$post['awb']));
                       $num2 = $this->supportmodel->getRows('b2b_billing',"lr like '%".$post['awb']."%'");
                       $order = $this->supportmodel->search('order_waybills',array('lrnum'=>$post['awb']));                      
                       if($num==1 && $num1==0){
                           $user = $this->supportmodel->find_col('registration','matrix,gstpercentage,gstpre,wallet',$order->login_id); 
                           $suffix= $this->suffix_date($order->login_id,$order->date);
                           
                           if(!empty($suffix)){$b2bpanel= $order->panel." ".$suffix;}
                           else {$b2bpanel= $order->panel;}
                           $info = $this->divisor($b2bpanel,$order->login_id);
                           if($info){$div = $info->divisor;} else {$div=4500;}
                           
                           $weight = $order->cweight;
                           if(round($post['charged_weight'],2)>round($weight,2)){
                              $price= $order->rate;
                              if($price>0){
                               $charge = $price*$post['charged_weight']; 
                               $fuel = $charge*$info->fsc/100;
                               if(empty($order->cod)){$cod=0;}else{$cod=$order->cod;}
                               if(empty($order->rov)){$rov=0;}else{$rov=$order->rov;}
                               if(empty($order->oda)){$oda=0;}else{$oda=$order->oda;}
                               if(empty($order->green)){$green=0;}else{$green=$order->green;}
                               if(empty($order->handling)){$handling=0;}else{$handling=$order->handling;}
                               if(empty($order->lm)){$lm=0;}else {$lm=$order->lm;}
                               if(empty($order->discount)){$discount=0;}else {$discount=$order->discount;}
                               if(empty($order->fm)){$fm=0;}
                               else{
                                   $fm_charge = explode(',',$info->fm); 
                                   if(sizeof($fm_charge)>0 && !empty($fm_charge[0])){
                                       $fm = $post['charged_weight']*$fm_charge[0];
                                       if(sizeof($fm_charge)>1 && !empty($fm_charge[1]) && $fm_charge[1]>$fm){$fm=$fm_charge[1];}
                                   }
                                   else { $fm=$order->fm; }   
                               }
                               if(empty($order->abc)){$abc=0;}
                               else{
                                   $abc_charge = explode(',',$info->abc); 
                                   if(sizeof($abc_charge)>0 && !empty($fm_charge[0])){
                                       $abc = $post['charged_weight']*$abc_charge[0];
                                       if(sizeof($abc_charge)>1 && !empty($abc_charge[1]) && $abc_charge[1]>$abc){$abc=$abc_charge[1];}
                                    }
                                    else { $abc=$order->abc; }  
                               }
         
                               $total2 = $charge + $fuel + $rov + $oda + $order->docket + $handling + $cod + $green + $fm + $abc + $lm - $discount;
                               
                               $min = $this->mincost($b2bpanel, $order->login_id);
                               if($total2<$min){$total2=$min;}
                               
                               if(!empty($order->gst) || $order->gst>0){ $gst = $total2*$user->gstpercentage/100;} else {$gst=0;}
                               $total1 = $total2 +  $gst;
                               $total = round($total1);
                               
                               $wallet = $this->supportmodel->wallet("reason like '%".$post['awb']."%'");
                               if(empty($wallet)){$wallet=0;}
                               if($wallet<0){ $wallet = str_replace('-', '', $wallet); }       
                              
                               if($order->topay=='Yes' || $order->ftopay=='Yes'){ $debit =  $total - round($wallet)- $order->total; }
                               else { $debit =  $total - round($wallet); }
                               if(round($debit)>0){
                               ///-----------------------weight recon-----------------------////
                                $post['amount'] = $total;
                                $post['login_id'] = $order->login_id;
                                $post['wallet'] = $user->wallet;
                                $post['weight'] = $weight;
                                $post['pre_amt'] = $order->total;
                                $post['topay'] = $order->topay;
                                $post['ftopay'] = $order->ftopay;
                                $this->supportmodel->insert('weight_recon',$post); 
                                
                                if($num2>0){
                                  $bill = $this->supportmodel->search('b2b_billing',"lr like '%".$post['awb']."%'"); 
                                  if(date('m')>3){$title = "DN/".date('Y')."-".substr((date('Y')+1),2,3)."/";} 
                                  else {  $title = "DN/".(date('Y')-1)."-".substr((date('Y')),2,3)."/";}
                                  $de = $this->supportmodel->search_col('debit_note','debit_no'); 
                                  $num3 = $this->supportmodel->getRows('debit_note',array('title'=>$title,'debit_no'=>1)); 
                                  if($num3==0){$debit_no=1;}
                                  else{ $debit_no = $de->debit_no+1; } 
                                  if($user->wallet=='Prepaid'){$unpaid=0;$status='Paid';}
                                  else{$unpaid=$debit;$status='Unaid';}
                                  
                                  $post1['login_id'] = $order->login_id;
                                  $post1['invoice_no'] = $bill->id;
                                  $post1['debit_no'] = $debit_no;
                                  $post1['title'] = $title;
                                  $post1['particular'] = "Weight Settlement For LR No :".$post['awb'];
                                  $post1['amount'] = $debit;
                                  $post1['unpaid'] = $unpaid;
                                  $post1['status'] = $status;
                                  $post1['date'] = date('Y-m-d');
                                  $post1['slab'] = 'B2B';
                                  $this->supportmodel->insert('debit_note',$post1); 
                                  
                                  $this->supportmodel->update('order_waybills',array('cweight'=>$post['charged_weight']),$order->id);
                                }
                                else{                                    
                                     if($user->wallet=='Postpaid'){
                                      $ord['rate'] = $price;
                                      $ord['cweight'] = $post['charged_weight'];
                                      $ord['freight'] = $charge;
                                      $ord['fsc'] = $fuel;
                                      $ord['total'] = $total;
                                      $ord['lastpay'] = $total;
                                      $ord['gst'] = $gst;
                                      $this->supportmodel->update('order_waybills',$ord,$order->id);
                                    }
                                }
                                if($user->wallet=='Prepaid'){
                                     ////--------wallet deduction----////
                                     $wal['login_id']= $order->login_id;
                                     $wal['amount']= '-'.$debit;
                                     $wal['reason'] =  'Debit For Weight Reconciliation of LR No : '.$post['awb'];
                                     $wal['date']= date('Y-m-d H:i:s');
                                     $wal['status']= 'Confirm';
                                     $wal['transaction'] = $post['awb'];
                                     $wal['add_by']= 'Auto';  
                                     $this->supportmodel->insert('wallet',$wal);
                                }
                                $insertCount++;
                             } 
                             }
                            }
                        }                        
                        $notAddCount = ($rowCount - $insertCount-$updateCount);                       
                        $successMsg = 'LR imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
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
      return redirect('admin/weight/');
    }
     ///-------------reopen_dispute ---------------///
    public function reopen_dispute(){
       $this->load->view('admin/header',['page_title'=>'Find Reopen Dispute LRs']);
       $this->load->view('admin/reopen_dispute');
       $this->load->view('admin/footer');
    } 
    public function import_dispute() {        
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
             $rowCount= 0; 
            if(is_uploaded_file($_FILES['file']['tmp_name'])){
                $file = $_FILES['file']['tmp_name'];
                $handle = fopen($file, "r");  
                $key['data'] = [];
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                    $lr = trim($row[0]);
                    $wt = $row[1];
                    $num = $this->supportmodel->getRows('weight_recon',array('awb'=>$lr));
                    if($num){
                        $res = $this->supportmodel->search('weight_recon',array('awb'=>$lr));
                        $weight = $res->charged_weight;   
                      if($wt!=$weight){
                        $order = $this->supportmodel->search_col('order_waybills','panel,login_id',array('lrnum'=>$lr));
                        $user = $this->supportmodel->find_col('registration','username',$order->login_id);
                        $api = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$order->panel)); 
                        $token = 'Bearer '.$api->jwt;
                        $apiurl ='https://ltl-clients-api.delhivery.com/lrn/freight-breakup?lrns='.$lr; 
                        $output = $this->curl_get($apiurl, $token);
                         if(array_key_exists("data",$output)){$amt= $output['data'][$lr]['total']; }else{$amt='';}
                        array_push($key['data'], array('user'=>$user->username,'lr' => $lr,'new_wt'=>$wt,'old_wt'=>$weight,'old_total'=>$res->amount,'delhivery'=>$amt,'status'=>$res->status));   
                      }
                    }                 
                    $successMsg = 'File imported successfully.';
                    $this->session->set_flashdata('error', $successMsg);
                    $this->session->set_flashdata('error_class','alert-success');
                  }
                  else{
                     $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                     $this->session->set_flashdata('error_class','alert-danger');
                  }
                  $rowCount = $rowCount + 1;
	     	} 
                $this->load->view('admin/header',['page_title'=>'Find Reopen Dispute LRs']);
                $this->load->view('admin/reopen_dispute',$key);
                $this->load->view('admin/footer');
            }
            else{
               $this->session->set_flashdata('error', 'Error on file upload, please try again.');
               $this->session->set_flashdata('error_class','alert-danger');
               return redirect('admin/weight/reopen_dispute');
            }
        }
        else{
           $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
           $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/weight/reopen_dispute');
        }         
     }
     
    public function second_weight(){
     $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
               while(($row = fgetcsv($handle, 1000, ",")) !== false){
                   if($rowCount<>0 && !empty($row)){
                       $post['awb'] = trim($row[0]);
                       $post['charged_weight'] = str_replace(',','',$row[1]);
                       $post['date'] = date('Y-m-d H:i:s');                     
                       $conn= "lrnum='".$post['awb']."'";
                       $num = $this->supportmodel->getRows('order_waybills',$conn);
                       $num1 = $this->supportmodel->getRows('weight_recon',array('awb'=>$post['awb']));
                       $order = $this->supportmodel->search_col('order_waybills','login_id,panel,rate,cod,rov,oda,handling,docket,topay,ftopay,total,gst',array('lrnum'=>$post['awb']));                      
                       if($num==1 && $num1>0){
                           $recon = $this->supportmodel->search('weight_recon',array('awb'=>$post['awb'])); 
                           $user = $this->supportmodel->find_col('registration','matrix,gstpercentage,gstpre,wallet',$order->login_id); 
                           $suffix= $this->suffix_date($order->login_id,$order->date);
                            if(!empty($suffix)){$b2bpanel= $order->panel." ".$suffix;}
                            else {$b2bpanel= $order->panel;}
                            $info = $this->divisor($b2bpanel,$order->login_id);
                            if($info){$div = $info->divisor;} else {$div=4500;}
                           
                           $weight = $recon->charged_weight; 
                           if(round($post['charged_weight'],2)>round($weight,2)){
                              $price= $order->rate;
                              if($price>0){
                               $charge = $price*$post['charged_weight'];
                               $fuel = $charge*$info->fsc/100;
                               if(empty($order->cod)){$cod=0;}else{$cod=$order->cod;}
                               if(empty($order->rov)){$rov=0;}else{$rov=$order->rov;}
                               if(empty($order->oda)){$oda=0;}else{$oda=$order->oda;}
                               if(empty($order->green)){$green=0;}else{$green=$order->green;}
                               if(empty($order->handling)){$handling=0;}else{$handling=$order->handling;}
                               if(empty($order->lm)){$lm=0;}else {$lm=$order->lm;}
                               if(empty($order->discount)){$discount=0;}else {$discount=$order->discount;}
                               if(empty($order->fm)){$fm=0;}
                               else{
                                   $fm_charge = explode(',',$info->fm); 
                                   if(sizeof($fm_charge)>0 && !empty($fm_charge[0])){
                                       $fm = $post['charged_weight']*$fm_charge[0];
                                       if(sizeof($fm_charge)>1 && !empty($fm_charge[1]) && $fm_charge[1]>$fm){$fm=$fm_charge[1];}
                                   }
                                   else { $fm=$order->fm; }   
                               }
                               if(empty($order->abc)){$abc=0;}
                               else{
                                   $abc_charge = explode(',',$info->abc); 
                                   if(sizeof($abc_charge)>0 && !empty($fm_charge[0])){
                                       $abc = $post['charged_weight']*$abc_charge[0];
                                       if(sizeof($abc_charge)>1 && !empty($abc_charge[1]) && $abc_charge[1]>$abc){$abc=$abc_charge[1];}
                                    }
                                    else { $abc=$order->abc; }  
                               }
                               $total2 = $charge + $fuel + $rov + $oda + $order->docket + $handling + $cod + $fm + $abc + $green + $lm - $discount;
                               
                                $min = $this->mincost($b2bpanel, $order->login_id);
                                 if($total2<$min){$total2=$min;}
                               
                                if(!empty($order->gst) || $order->gst>0){  $gst = $total2*$user->gstpercentage/100;} else {$gst=0;}
                               $total1 = $total2 +  $gst;
                               $total = round($total1);
                               $wallet = $this->supportmodel->wallet("reason like '%".$post['awb']."%'");
                               if($wallet<0){ $wallet = str_replace('-', '', $wallet); }
       
                               if($order->topay=='Yes' || $order->ftopay=='Yes'){ $debit =  $total - round($wallet) - $order->total;  }
                               else { $debit =  $total - round($wallet); } 
                               
                               if($debit>1){
                               ///-----------------------weight recon-----------------------////
                                $post['amount'] = $total;
                                $post['login_id'] = $order->login_id;
                                $post['wallet'] = $user->wallet;
                                $post['weight'] = $weight;
                                $post['pre_amt'] = $recon->amount;
                                $post['topay'] = $order->topay;
                                $post['ftopay'] = $order->ftopay; 
                                $this->supportmodel->insert('weight_recon',$post);  
                              
                               if($user->wallet=='Prepaid' && round($debit)>0){
                                ////--------wallet deduction----////
                                  $wal['login_id']= $order->login_id;
                                  $wal['amount']= '-'.$debit; 
                                  $wal['reason']=  'Debit For Weight Reconciliation of LR No : '.$post['awb'];
                                  $wal['date']= date('Y-m-d H:i:s');
                                  $wal['status']= 'Confirm';
                                  $wal['transaction'] = $post['awb'];
                                  $wal['add_by']= 'Auto';  
                                  $this->supportmodel->insert('wallet',$wal);
                               }
                               else{
                                   $ord['rate'] = $price;
                                   $ord['cweight'] = $post['charged_weight'];
                                   $ord['freight'] = $charge;
                                   $ord['fsc'] = $fuel;
                                   $ord['fm'] = $fm;
                                   $ord['abc'] = $abc;
                                   $ord['total'] = $ord['lastpay'] = $total;
                                   $ord['gst'] = $gst;
                                  $this->supportmodel->update('order_waybills',$ord,$order->id);
                                }
                               // echo '<br>'.$post['awb'].'<br>wt: '.$post['charged_weight'].' - '.$weight.' -'.$total.' -'.round($order->total).' <hr>';
                                 $insertCount++;
                             } 
                             else{
                                 ///-----------------------weight recon-----------------------////
                                if($recon->charged_weight!= $post['charged_weight']){
                                  $post['amount'] = $total;
                                  $post['login_id'] = $order->login_id;
                                  $post['wallet'] = $user->wallet;
                                  $post['weight'] = $weight;
                                  $post['pre_amt'] = $wallet;
                                  $post['topay'] = $order->topay;
                                  $post['ftopay'] = $order->ftopay;
                                  $this->supportmodel->insert('weight_recon',$post);  
                                }
                               if($user->wallet=='Prepaid'){
                                ////--------wallet deduction----////
                                  $wal['login_id']= $order->login_id;
                                  $wal['amount']= str_replace('-', '',$debit); 
                                  $wal['reason']=  'Refund For Weight Reconciliation of LR No : '.$post['awb'];
                                  $wal['date']= date('Y-m-d H:i:s');
                                  $wal['status']= 'Confirm';
                                  $wal['transaction'] = $post['awb'];
                                  $wal['add_by']= 'Auto';  
                                  $this->supportmodel->insert('wallet',$wal);
                               }
                               else{
                                   $ord['rate'] = $price;
                                   $ord['cweight'] = $post['charged_weight'];
                                   $ord['freight'] = $charge;
                                   $ord['fsc'] = $fuel;
                                   $ord['total'] = $ord['lastpay'] = $total;
                                   $ord['gst'] = $gst;
                                  $this->supportmodel->update('order_waybills',$ord,$order->id);
                                }
                               // echo '<br>'.$post['awb'].'<br>wt: '.$post['charged_weight'].' - '.$weight.' -'.$total.' -'.round($order->total).' <hr>';
                                 $updateCount++; 
                             }
                             }
                             }                     
                        }
                        $notAddCount = ($rowCount - $insertCount-$updateCount);                       
                        $successMsg = 'LR imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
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
      return redirect('admin/weight/reopen_dispute');
    } 
    
     ///-----------  B2c Weight recon----------////
     public function b2c_settlement(){
       $this->load->view('admin/header',['page_title'=>'B2C Weight Reconciliation']);
       $this->load->view('admin/b2c_dispute');
       $this->load->view('admin/footer');
    } 
    public function import_b2c(){
       $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
                $file = $_FILES['file']['tmp_name'];
		      $handle = fopen($file, "r");  
 	        while(($row = fgetcsv($handle, 1000, ",")) !== false){
		    if($rowCount<>0 && !empty($row)){
                       $post['awb'] = $row[0];
                       $post['transaction'] = $row[0];
                       $post['charged_weight'] = $weight = $row[1];
                       $post['date'] = date('Y-m-d H:i:s');
                       $num = $this->supportmodel->getRows('b2c_waybills',"waybill='".$post['awb']."' and status!='Not Picked'");
                       $num1 = $this->supportmodel->getRows('weight_recon',array('awb'=>$post['awb']));
                       $num2 = $this->supportmodel->search('b2c_billing',"awb like '%".$post['awb']."%'"); 
                       if($num==1 && $num1==0){
                           $info = $this->supportmodel->search_col('b2c_waybills','total,charged_weight,login_id,id,ship_with,zone,payment_mode,cod_amount',array('waybill'=>$post['awb'])); 
                           $user = $this->supportmodel->find_col('registration','gstpercentage,gstpre,b2c_wallet',$info->login_id);
                           $zone=$info->zone;
                           $partner = $this->supportmodel->find('partner',$info->ship_with);
                           $kg = $partner->kg; 
                           $area = $this->supportmodel->search('zone',array('partner_id'=>$info->ship_with,'login_id'=>'','zone'=>$zone));
                           $area1 = $this->supportmodel->search('zone',array('partner_id'=>$info->ship_with,'login_id'=>$info->login_id,'zone'=>$zone));
                           
                           if($area1){$upto =$area1->upto; $additional=$area1->additional;}
                           else{$upto =$area->upto;$additional=$area->additional;}
                           $skg=$kg*1000;
                           if($kg>0.5){$weight_kg = ceil($weight/1000);}
                           else{ $weight_kg =  (ceil($weight/$skg)*$skg)/1000;}
                           
                           if($weight_kg<$kg){$weight_net=$kg;} else{$weight_net=$weight_kg;} 
                           $gm = ceil(($weight-500)/500);                
                           if($kg>0.5){$freight = $upto + ($weight_net -$kg)*$additional ;} 
                           else if($kg<0.5){
                               $gm = ceil(($weight-$skg)/$skg);
                               $freight = $upto + $gm*$additional;  
                           }  
                           else{
                             if($partner->id==10){                  
                               if($weight<=3000){ $freight = $upto + $gm*$additional ;}
                               else{ $freight = $upto + 5*$additional + ceil($weight/1000 - 3)*$additional ;} 
                             }
                             else if(strpos($partner->partner, 'Ecom')!==false){
                              if($weight<=4000){ $freight = $upto + $gm*$additional ;}
                              else{ $freight = $upto + 7*$additional + ceil($weight/1000 - 4)*$area->dto ;} 
                             }                    
                             else if($weight>500){ $freight = $upto + $gm*$additional;}
                             else {  $freight = $upto ;} 
                           }
                           $b2cfuel = $this->supportmodel->search('b2cfuel',array('login_id'=>$info->login_id,'partner'=>explode(' ',$partner->partner)[0]));
                           if(!empty($b2cfuel) && $partner->id!='13'){$fuel = $freight*$b2cfuel->per/100;}           
                           else{ $fuel = $freight*$partner->fuel/100;}
            
                            $total_freight = $freight + $fuel;
                            if($info->payment_mode!='Prepaid'){ 
                              $cod = $info->cod_amount*$partner->percentage/100;
                              if($cod>$partner->charge){$cod_charge=$cod;}else{$cod_charge=$partner->charge;}
                            } else {$cod_charge=0;}
             
                           $subtotal = $total_freight + $cod_charge;
                           if($user->gstpre=='No'){$gst=0;} else {$gst = $subtotal*$user->gstpercentage/100;}
                           $total = $subtotal + $gst;
                         
                           if($total>$info->total){
                              if(round($post['charged_weight'],2)>round($info->charged_weight,2)){
                                  $post['amount'] = $total;
                                  $post['login_id'] = $info->login_id;
                                  $post['weight'] = $info->charged_weight;
                                  $post['pre_amt'] = $info->total;
                                  $this->supportmodel->insert('weight_recon',$post);
                                  $debit =  $total- $info->total;
                                  
                                  if($num2>0 && $debit>0){
                                    $bill = $this->supportmodel->search('b2c_billing',"awb like '%".$post['awb']."%'"); 
                                    if(date('m')>3){$title = "DN/".date('Y')."-".substr((date('Y')+1),2,3)."/";} 
                                    else {  $title = "DN/".(date('Y')-1)."-".substr((date('Y')),2,3)."/";}
                                    $de = $this->supportmodel->search_col('debit_note','debit_no'); 
                                    $num3 = $this->supportmodel->getRows('debit_note',array('title'=>$title,'debit_no'=>1)); 
                                    if($num3==0){$debit_no=1;}
                                    else{ $debit_no = $de->debit_no+1; } 
                                    if($user->b2c_wallet=='Prepaid'){$unpaid=0;$status='Paid';}
                                    else{$unpaid=$debit;$status='Unaid';}
                                  
                                    $post1['login_id'] = $info->login_id;
                                    $post1['invoice_no'] = $bill->id;
                                    $post1['debit_no'] = $debit_no;
                                    $post1['title'] = $title;
                                    $post1['particular'] = "Weight Settlement For AWB No :".$post['awb'];
                                    $post1['amount'] = $debit;
                                    $post1['unpaid'] = $unpaid;
                                    $post1['status'] = $status;
                                    $post1['date'] = date('Y-m-d');
                                    $this->supportmodel->insert('debit_note',$post1); 
                                    $this->supportmodel->update('b2c_waybills',array('charged_weight'=>$row[1]),$info->id);
                                  }
                                  else{
                                    $this->supportmodel->update('b2c_waybills',array('charged_weight'=>$row[1],'lastpay'=>$total,'total'=>$total),$info->id);
                                  }
                                  
                                  ////--------wallet deduction----////
                                  if($user->b2c_wallet=='Prepaid' && round($debit)>0){                                 
                                    $wal['login_id']= $info->login_id;
                                    $wal['amount']= '-'.$debit;
                                    $wal['reason']=  'Debit For Weight Reconciliation of AWB No : '.$post['awb'];
                                    $wal['date']= date('Y-m-d H:i:s');
                                    $wal['status']= 'Confirm';
                                    $wal['transaction'] = $row[0];
                                    $wal['add_by']= 'Auto';  
                                    $this->supportmodel->insert('wallet',$wal);
                                  }                                
                                  $insertCount++;
                              }                                                          
                           }                         
                        }
                         $notAddCount = ($rowCount - $insertCount-$updateCount);                       
                         $successMsg = 'Waybills imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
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
        redirect('admin/weight/b2c_settlement');
    }
   
    public function import_b2cdispute() {        
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
             $rowCount= 0; 
            if(is_uploaded_file($_FILES['file']['tmp_name'])){
                $file = $_FILES['file']['tmp_name'];
                $handle = fopen($file, "r");  
                $key['data'] = [];
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                    $awb = $row[0];
                    $weight = $row[1];
                    $order = $this->supportmodel->search_col('b2c_waybills','status,cod_amount,profit,login_id,topay,ftopay,id,ship_with,zone,payment_mode,lastpay',array('waybill'=>$awb));
                    if($order){
                      $user = $this->supportmodel->find_col('registration','b2c_wallet,username,gstpercentage,gstpre',$order->login_id); 
                      $zone=$order->zone;
                      $partner = $this->supportmodel->find('partner',$order->ship_with);
                      $kg = $partner->kg; 
                      $area = $this->supportmodel->search('zone',array('partner_id'=>$order->ship_with,'login_id'=>'','zone'=>$zone));
                      $area1 = $this->supportmodel->search('zone',array('partner_id'=>$order->ship_with,'login_id'=>$order->login_id,'zone'=>$zone));
                           
                      if($area1){$upto =$area1->upto; $additional=$area1->additional;}
                      else{$upto =$area->upto;$additional=$area->additional;}
                            $skg=$kg*1000;
                      if($kg>0.5){$weight_kg = ceil($weight/1000);}
                      else { $weight_kg =  (ceil($weight/$skg)*$skg)/1000; }
                           
                      if($weight_kg<$kg){$weight_net=$kg;} else{$weight_net=$weight_kg;} 
                      $gm = ceil(($weight-500)/500);                
                      if($kg>0.5){$freight = $upto + ($weight_net -$kg)*$additional ;} 
                      else if($kg<0.5){
                         $gm = ceil(($weight-$skg)/$skg);
                         $freight = $upto + $gm*$additional;                    
                       } 
                      else{
                         if($partner->id==10){                  
                           if($weight<=3000){ $freight = $upto + $gm*$additional ;}
                           else{ $freight = $upto + 5*$additional + ceil($weight/1000 - 3)*$additional ;} 
                         }
                         else if(strpos($partner->partner, 'Ecom')!==false){
                           if($weight<=4000){ $freight = $upto + $gm*$additional ;}
                           else{ $freight = $upto + 7*$additional + ceil($weight/1000 - 4)*$area->dto ;} 
                         }                    
                         else if($weight>500){ $freight = $upto + $gm*$additional;}
                         else {  $freight = $upto ;} 
                       }
                       $b2cfuel = $this->supportmodel->search('b2cfuel',array('login_id'=>$order->login_id,'partner'=>explode(' ',$partner->partner)[0]));
                       if(!empty($b2cfuel) && $partner->id!='13'){$fuel = $freight*$b2cfuel->per/100;}           
                       else{ $fuel = $freight*$partner->fuel/100;}
            
                       $total_freight = $freight + $fuel;
                       if($order->payment_mode!='Prepaid'){ 
                          $cod = $order->cod_amount*$partner->percentage/100;
                          if($cod>$partner->charge){$cod_charge=$cod;}else{$cod_charge=$partner->charge;}
                       } else {$cod_charge=0;}
             
                       $subtotal = $total_freight + $cod_charge;
                       if($user->gstpre=='No'){$gst=0;} else {$gst = $subtotal*$user->gstpercentage/100;}
                       $total = $subtotal + $gst;                     
                      
                        ///--------  bill check--------/////
                      $num=  $this->supportmodel->getRows('b2c_billing',"awb like '%".$awb."%'");                    
                      $wallet = $this->supportmodel->wallet("reason like '%".$awb."%'");
                      if(empty($wallet)){$wallet=0;}
                      if($wallet<0){ $wallet = str_replace('-', '', $wallet); }
                     
                      if($order->topay=='Yes' || $order->ftopay=='Yes'){$wallet = $wallet + $order->lastpay;}
                      if($order->status=='RTO'){$total = 2*$total;}
                      
                      $debit= round($wallet-$total);
                      
                      $disput_amt = $this->supportmodel->wallet("reason like '%Debit For Weight Reconciliation of AWB No : ".$awb."%'");
                      
                      $damt = str_replace('-', '', $disput_amt);
                      if($num==0){
                          $ord['charged_weight'] = $weight; 
                          $ord['total'] = $ord['lastpay'] = round($total,2);
                          $this->supportmodel->update('b2c_waybills',$ord,$order->id);
                          
                          if($debit>0){ $wal['reason']=  'Refund For Weight Dispute Settlement of AWB No : '.$awb;
                               if($debit>$damt){ $debit=$damt;}
                          } 
                          else {$wal['reason']=  'Debit For Weight Dispute of AWB No : '.$awb;}    
                         
                          $d = str_replace('-','',$debit); 
                          $num = $this->supportmodel->getRows('wallet',"login_id='".$order->login_id."' and reason like '%Debit For Weight Reconciliation of AWB No : ".$awb."%'");
        
                          if($user->b2c_wallet=='Prepaid' && $wallet>0 && $d>0){ 
                              $wal['login_id']= $order->login_id;
                              $wal['amount']= $debit;
                              $wal['date']= date('Y-m-d H:i:s');
                              $wal['status']= 'Confirm';
                              $wal['transaction'] = $awb;
                              $wal['add_by']= $this->session->userdata('admin_user')->userName; 
                              
                              $this->supportmodel->insert('wallet',$wal);
                          }
                           array_push($key['data'], array('user'=>$user->username,'awb' => $awb,'amt'=>$debit,'msg'=>'Weight Dispute Settle'));                         
                      }
                      else {
                         $ord['charged_weight'] = $weight; 
                         $this->supportmodel->update('b2c_waybills',$ord,$order->id);
                         $invoice =  $this->supportmodel->search_col('b2c_billing','id,login_id,unpaid,paid,status,title,invoice_no',"awb like '%".$awb."%'");        
                         $wal['login_id']= $order->login_id;
                         $wal['amount']= $debit;
                         $wal['date']= date('Y-m-d H:i:s');
                         $wal['status']= 'Confirm';
                         $wal['transaction'] = $awb;
                         $wal['add_by']= $this->session->userdata('admin_user')->userName; 
                         if($debit>0){
                           $tinv='';
                           if($user->b2c_wallet=='Prepaid'){
                               ////--------wallet CN----////
                               $wal['reason']=  'Refund For CN of AWB No : '.$awb;                               
                               $tinv=  $this->supportmodel->insert('wallet',$wal);
                            }
                            if(date('m')>3){ $prefix = "CN/".date('Y')."-".substr((date('Y')+1),2,3)."/";}
                            else {  $prefix = "CN/".(date('Y')-1)."-".substr((date('Y')),2,3)."/";}
                            $b2b = $this->supportmodel->search_col('b2b_memo_billing','cno',array('method'=>'Credit Note','prefix!='=>''));
                            $b2c = $this->supportmodel->search_col('b2c_memo_billing','cno',array('method'=>'Credit Note','prefix!='=>''));
                            if($b2b->cno>$b2c->cno){$cno=$b2b->cno;}else {$cno=$b2c->cno;}
                            $cn = $cno +1;
                            
                            if($user->b2c_wallet=='Postpaid' && $invoice->status!='Paid'){
                               $post['paid'] = $invoice->paid + $debit;
                               $post['unpaid'] = round($invoice->unpaid) - round($debit);
                               if($post['unpaid']==0){$post['status']='Paid';}
                               $this->supportmodel->update('b2c_billing',$post,$invoice->id);    
                            }
                            $memo['invoice_no'] = $invoice->id;
                            $memo['date'] = date('Y-m-d');
                            $memo['amount'] = round($debit);
                            $memo['method'] = 'Credit Note';
                            $memo['notes'] =  'Weight Settlement For AWB No :'.$awb;
                            $memo['cno'] = $cn;
                            $memo['prefix'] = $prefix;
                            $memo['tinv'] = $tinv;
                            $this->supportmodel->insert('b2c_memo_billing',$memo);  
                            array_push($key['data'], array('user'=>$user->username,'awb' => $awb,'amt'=>$debit,'msg'=>'CN Created'));  
                         }  
                         else {
                            if($debit!=0){
                            if(date('m')>3){$title = "DN/".date('Y')."-".substr((date('Y')+1),2,3)."/";} 
                            else {  $title = "DN/".(date('Y')-1)."-".substr((date('Y')),2,3)."/";}
                            $de = $this->supportmodel->search_col('debit_note','debit_no'); 
                            $num3 = $this->supportmodel->getRows('debit_note',array('title'=>$title,'debit_no'=>1)); 
                            if($num3==0){$debit_no=1;}
                            else{ $debit_no = $de->debit_no+1; } 
                            
                            if($user->b2c_wallet=='Prepaid'){$unpaid=0;$status='Paid';}
                            else{$unpaid=$debit;$status='Unaid';}
                            
                            $post1['login_id'] = $order->login_id;
                            $post1['invoice_no'] = $invoice->id;
                            $post1['debit_no'] = $debit_no;
                            $post1['title'] = $title;
                            $post1['particular'] = "Weight Settlement For AWB No :".$awb;
                            $post1['amount'] = str_replace('-', '', $debit);
                            $post1['unpaid'] = $unpaid;
                            $post1['status'] = $status;
                            $post1['date'] = date('Y-m-d');
                            $this->supportmodel->insert('debit_note',$post1); 
                            if($user->b2c_wallet=='Prepaid'){
                                ////--------wallet CN----////
                                $wal['reason']=  'Debit For Debit Note of AWB No : '.$awb;
                                $tinv=  $this->supportmodel->insert('wallet',$wal);
                            }
                            array_push($key['data'], array('user'=>$user->username,'awb' => $awb,'amt'=>$debit,'msg'=>'DN Created')); 
                            }
                         }
                      }
                      ///--------  weight recon--------/////
                      $num1 = $this->supportmodel->getRows('weight_recon',array('awb'=>$awb));
                      if($num1){
                        $data = $this->supportmodel->search('weight_recon',array('awb'=>$awb)); 
                        $post['charged_weight'] =$weight;
                        $post['amount'] = $total;
                        $post['reply'] = 'Settle';
                        $post['status'] = 'Close';
                        $post['previous'] = $data->previous.'(Amt : '.$data->amount.' Weight : '.$data->charged_weight.')';
                        $post['add_by']= $this->session->userdata('admin_user')->userName;
                        $this->supportmodel->update('weight_recon',$post,$data->id);
                      } 
                      $successMsg = 'File imported successfully.';
                      $this->session->set_flashdata('error', $successMsg);
                      $this->session->set_flashdata('error_class','alert-success');
                    }                    
                  }
                  else{
                     $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                     $this->session->set_flashdata('error_class','alert-danger');
                  }
                  $rowCount = $rowCount + 1;
	     	} 
                $this->load->view('admin/header',['page_title'=>'B2C Dispute Settlement']);
                $this->load->view('admin/b2c_dispute',$key);
                $this->load->view('admin/footer');
            }
            else{
               $this->session->set_flashdata('error', 'Error on file upload, please try again.');
               $this->session->set_flashdata('error_class','alert-danger');
               return redirect('admin/weight/b2c_settlement');
            }
        }
        else{
           $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
           $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/weight/b2c_settlement');
        }         
     }
     
    public function delete(){
        $this->supportmodel->delete('weight_recon',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/weight/');  
    }
    
    public function reply($id){
        $this->load->view('admin/header'); 
        $key['data'] = $this->supportmodel->find('weight_recon',$id);
        $key['reply'] = $this->supportmodel->show_condition('wreply','ASC',array('ticket_id'=> $id));
        $key['status'] = function($lr){
            $order = $this->supportmodel->search_col('order_waybills','awb_status',array('lrnum'=> $lr));
            if($order){
                $st = $order->awb_status; 
                $num=  $this->supportmodel->getRows('b2b_billing',"lr like '%".$lr."%' and live='1'");
                $cn=  $this->supportmodel->getRows('b2b_memo_billing',"notes like '%".$lr."%' and method='Credit Note'");
                $cnpro=  $this->supportmodel->getRows('cn_pro',"lr='".$lr."'");
                if($cn==0 || $cnpro==0){
                    $cnpro = $cn=$this->supportmodel->getRows('debit_note',"particular like '%".$lr."%'");
                }
            }
            else {
                $order = $this->supportmodel->search_col('b2c_waybills','status',array('waybill'=> $lr)); 
                $st = $order->status;
                $num=  1;
                $cn=1;
                $cnpro=1;
            }
            return array('st'=>$st,'num'=>$num,'cn'=>$cn,'cnpro'=>$cnpro);
        };
        $key['user'] = function($id){
            $show = $this->supportmodel->find_col('registration','username',$id); 
            return '<b>'.$show->username.'</b>';             
        };
        $this->load->view('admin/weight_reply',$key);      
        $this->load->view('admin/footer');      
    } 
    
    public function reopen(){
        $post['reply'] = '';
        $id = $this->input->post('id');        
        $this->supportmodel->update('weight_recon',$post,$id);
        redirect("admin/weight/reply/{$id}");
    }
    
    public function submit_reply(){
        $post['ticket_id'] = $this->input->post('ticket_id'); 
        $post['user'] = $this->input->post('user'); 
        if(!empty($this->input->post('reply'))){  $post['answer'] = $this->input->post('reply'); }
        else { $post['answer'] = $this->input->post('answer'); }
        $post['date'] = date('Y-m-d H:i:s');
        $config =['upload_path' => './uploads/weight', 'max_size'=>'100', 'allowed_types' => 'jpg|jpeg|png'];
        $this->load->library('upload',$config);
        $upload1='';
        if(!empty($_FILES["image"]["name"])) {
             if($this->upload->do_upload('image')){ $data = $this->upload->data();  $post['image']=$data["file_name"]; }
              else {  $upload1= $this->upload->display_errors();}
        }
        if(!empty($post['answer']) && empty($upload1)){
            $show = $this->supportmodel->find('weight_recon',$post['ticket_id']);
            $u = $this->supportmodel->find_col('registration','first,email',$show->login_id);
            $this->supportmodel->insert('wreply',$post); 
            $this->load->library('email'); 
            $config = array(
                'protocol'  => 'ssmtp',
                'smtp_host' => 'ssl://ssmtp.googlemail.com',
                'smtp_port' => 465,
                'smtp_user' => $this->wconfig->email,
                'smtp_pass' => $this->wconfig->password,
                'mailtype'  => 'html',
                'charset'   => 'utf-8',
                'starttls'  => true,
                'newline'   => "\r\n"
            );
            $this->email->initialize($config);
            $this->email->set_mailtype("html");
            $subject = 'Weight Dispute Against LR NO :'.$show->awb;
            $htmlContent = '<p>Dear '.$u->first.',</p>';
            $htmlContent .= '<p>As you raised a weight dispute against LR No :'.$show->awb.' and your issue is '.$show->detail.'</p>';
            $htmlContent .= '<p><b>Team Reply : </b>'.$post['answer'].'</p>';
            $htmlContent .= '<p><b>Disput Status : </b> In Progress</p>';
            $htmlContent .= '<p>Our Team working on it and we will resolved it soon and update you time to time</p>';
            $htmlContent .= '<br><p>Thank You,<br> Warm Regards,<br> '.$this->wconfig->company.' TEAM</p>';

             $this->email->to($u->email);
             $this->email->from($this->wconfig->email,$this->wconfig->company);
             $this->email->subject($subject);
             $this->email->message($htmlContent); 
             if($this->email->send()){echo 'Successfully Submit Reply and mail too !'; }
            else {echo 'Successfully Submit Reply !'; }
         }
        else { echo $upload1;}
    }
    
    public function reply_status(){
        if(!in_array("Add Weight", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $id = $this->input->post('id');
        $data = $this->supportmodel->find('weight_recon',$id); 
        if($data->status=='Open'){ $se = '<option value="Open">Open</option>  
                                <option value="Pending">Pending</option>  
                                <option value="Close">Close</option>  ';}
                   else {$se = '<option value="Pending">Pending</option>  
                                <option value="Close">Close</option>  ';}             
        echo '<div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong id="show1"> LR Number : #'.$data->awb.'</strong></h4>
            </div>';
        echo ' <div class="modal-body"> 
                   <div class="row">                                        
                        <div class="col-md-12">                          
                         <label class=" mt-20">Status</label>
                          <select class="form-control form-white" name="status" id="status" required="required">'.$se.'
                            </select>
                            <span class="alert-danger mt-20" id="error"></span>
                        </div>
                    </div>                
            </div>';
        echo ' <div class="modal-footer">
            <input type="button" onclick="submit('.$data->id.')" value="Submit" class="btn btn-primary">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>                 
            </div>';        
    }
    
    public function submit_status(){
       $post['status'] = $this->input->post('status');
       $post['add_by']= $this->session->userdata('admin_user')->userName;  
       $id = $this->input->post('id');        
       $this->supportmodel->update('weight_recon',$post,$id);
       if($post['status']=='Close'){
            $data = $this->supportmodel->find('weight_recon',$id); 
            $weight = $data->charged_weight;
            $num=  $this->supportmodel->getRows('b2b_billing',"lr like '%".$data->awb."%' and live='1'"); 
            $b2c = $this->supportmodel->getRows('b2c_waybills',array('waybill'=>$data->awb));
             
            if($num==0 && $b2c==0){
              $order = $this->supportmodel->search_col('order_waybills','awb_status,login_id,panel,rate,fsc,freight,rov,oda,cod,handling,fm,abc,green,docket,lastpay,lrnum,topay,ftopay,instruction,gst,id,date',array('lrnum'=>$data->awb));
              $user = $this->supportmodel->find_col('registration','gstpercentage,gstpre',$order->login_id); 
           
              $price= $order->rate;  
              $charge = $price*$weight;
              $fsc = $order->fsc*100/$order->freight;
              $fuel = $charge*$fsc/100;
         
              if(empty($order->rov)){$rov=0;}else{$rov=$order->rov;}
              if(empty($order->oda)){$oda=0;}else{$oda=$order->oda;}
              if(empty($order->cod)){$cod=0;}else{$cod=$order->cod;}
              if(empty($order->handling)){$handling=0;}else{$handling=$order->handling;}
              if(empty($order->fm)){$fm=0;}else{$fm=$order->fm;}
              if(empty($order->abc)){$abc=0;}else{$abc=$order->abc;}
              if(empty($order->green)){$green=0;}else{$green=$order->green;}
              if(empty($order->lm)){$lm=0;}else {$lm=$order->lm;}
              if(empty($order->discount)){$discount=0;}else {$discount=$order->discount;}           
              
              $subtotal = $charge + $fuel + $rov + $oda + $order->docket + $handling + $cod + $fm + $abc + $green + $lm - $discount;
                 
              $suffix= $this->suffix_date($order->login_id,$order->date);
              if(!empty($suffix)){$b2bpanel= $order->panel." ".$suffix;}
              else {$b2bpanel= $order->panel;}
              $min = $this->mincost($b2bpanel, $order->login_id);
              if($subtotal<$min){$subtotal=$min;}
        
              if($order->gst>0 || !empty($order->gst)){ $gst = $subtotal*$user->gstpercentage/100;} else {$gst=0;}
              $total = $subtotal +  $gst;
              $ord['cweight'] = $weight;
              $ord['freight'] = $charge;
              $ord['fsc'] = $fuel;
              $ord['total'] = $ord['lastpay'] = round($total);
              $ord['gst'] = $gst;
              $ord['instruction'] = $order->instruction.' Settle By'.$this->session->userdata('admin_user')->userName;
              $this->supportmodel->update('order_waybills',$ord,$order->id);   
            }
       }
       echo 'Successfully Updated.';
    }
    
    public function settlement(){
        $id = $this->input->post('id');
        $weight = $this->input->post('weight');
        $data = $this->supportmodel->find('weight_recon',$id); 
        $post['charged_weight'] =$weight;
        $order = $this->supportmodel->search_col('order_waybills','awb_status,login_id,panel,rate,fsc,freight,rov,oda,cod,handling,fm,abc,green,date,docket,lastpay,lrnum,topay,ftopay,instruction,gst,id',array('lrnum'=>$data->awb));
        $num=  $this->supportmodel->getRows('b2b_billing',"lr like '%".$data->awb."%' and live='1'");
        if($num==0){
         $user = $this->supportmodel->find_col('registration','gstpercentage,gstpre,wallet,first,last,email',$order->login_id); 
         $suffix= $this->suffix_date($order->login_id,$order->date);
         if(!empty($suffix)){$b2bpanel= $order->panel." ".$suffix;}
         else {$b2bpanel= $order->panel;}
         
         $price= $order->rate;  
         $charge = $price*$post['charged_weight'];
         $info = $this->divisor($b2bpanel, $order->login_id); 
         $fsc = $order->fsc*100/$order->freight;
         $fuel = $charge*$fsc/100;
         
         if(empty($order->rov)){$rov=0;}else{$rov=$order->rov;}
         if(empty($order->oda)){$oda=0;}else{$oda=$order->oda;}
         if(empty($order->cod)){$cod=0;}else{$cod=$order->cod;}
         if(empty($order->green)){$green=0;}else{$green=$order->green;}
         if(empty($order->handling)){$handling=0;}else{$handling=$order->handling;}
         if(empty($order->lm)){$lm=0;}else {$lm=$order->lm;}
         if(empty($order->discount)){$discount=0;}else {$discount=$order->discount;}
         if(empty($order->fm)){$fm=0;}
         else{
             $fm_charge = explode(',',$info->fm); 
             if(sizeof($fm_charge)>0 && !empty($fm_charge[0])){
                 $fm = $weight*$fm_charge[0];
                 if(sizeof($fm_charge)>1 && !empty($fm_charge[1]) && $fm_charge[1]>$fm){$fm=$fm_charge[1];}
             }
             else { $fm=$order->fm; }             
         }
         if(empty($order->abc)){$abc=0;}
         else{
             $abc_charge = explode(',',$info->abc); 
             if(sizeof($abc_charge)>0 && !empty($fm_charge[0])){
                 $abc = $weight*$abc_charge[0];
                 if(sizeof($abc_charge)>1 && !empty($abc_charge[1]) && $abc_charge[1]>$abc){$abc=$abc_charge[1];}
             }
             else { $abc=$order->abc; }             
         }
         $subtotal = $charge + $fuel + $rov + $oda + $order->docket + $handling + $cod + $green + $fm + $abc + $lm - $discount;
         
         $min = $this->mincost($b2bpanel, $order->login_id);
         if($subtotal<$min){$subtotal=$min;}
        
         if($order->gst>0 || !empty($order->gst)){ $gst = $subtotal*$user->gstpercentage/100;} else {$gst=0;}
         $total1 = $subtotal +  $gst;
         $total = round($total1); 
         if($order->awb_status=='RTO'){ $total=2*$total;}
        
         $wallet = $this->supportmodel->wallet("reason like '%".$order->lrnum."%'");
         if($wallet<0){ $wallet = str_replace('-', '', $wallet); }
        
         if(($order->topay=='Yes' || $order->ftopay=='Yes') && $order->awb_status!='RTO'){$wallet = $wallet + $order->lastpay;}
         if($order->awb_status=='RTO'){$total = 2*$total;}
         $debit= round($wallet-$total);
         
         $disput_amt = $this->supportmodel->wallet("reason like '%Debit For Weight Reconciliation of LR No : ".$order->lrnum."%'");
         $damt = str_replace('-', '', $disput_amt);
         if($debit>$damt){ $debit=$damt;}
         if($debit>0){ $wal['reason']=  'Refund For Weight Dispute Settlement of LR No : '.$data->awb;}
         else {$wal['reason']=  'Debit For Weight Dispute Settlement of LR No : '.$data->awb;}       
        
         ///-----------------------weight recon-----------------------////
         $post['amount'] = $total;
         $post['reply'] = 'Settle';
         $post['previous'] = $data->previous.'(Amt : '.$data->amount.' Weight : '.$data->charged_weight.')';
         $post['add_by']= $this->session->userdata('admin_user')->userName;
         $this->supportmodel->update('weight_recon',$post,$id);
         $d = str_replace('-','',$debit);
         $num = $this->supportmodel->getRows('wallet',"login_id='".$order->login_id."' and reason like '%Debit For Weight Reconciliation of LR No : ".$data->awb."%'");
        
         if($user->wallet=='Prepaid' && $wallet>0 && $d>0 && $num>0){
            ////--------wallet deduction----////
            $wal['login_id']= $order->login_id;
            $wal['amount']= $debit;
            $wal['date']= date('Y-m-d H:i:s');
            $wal['status']= 'Confirm';
            $wal['transaction'] = $data->awb;
            $wal['add_by']= $this->session->userdata('admin_user')->userName;  
           $this->supportmodel->insert('wallet',$wal);
         }
       
         $ord['rate'] = $price;
         $ord['cweight'] = $post['charged_weight'];
         $ord['freight'] = $charge;
         $ord['fsc'] = $fuel;
         $ord['total'] = $ord['lastpay'] = $total;
         $ord['gst'] = $gst;
         $ord['instruction'] = $order->instruction.' Settle By'.$this->session->userdata('admin_user')->userName;
         $this->supportmodel->update('order_waybills',$ord,$order->id);
         $this->load->library('email'); 
            $config = array(
                'protocol'  => 'ssmtp',
                'smtp_host' => 'ssl://ssmtp.googlemail.com',
                'smtp_port' => 465,
                'smtp_user' => $this->wconfig->email,
                'smtp_pass' => $this->wconfig->password,
                'mailtype'  => 'html',
                'charset'   => 'utf-8',
                'starttls'  => true,
                'newline'   => "\r\n"
            );
            $this->email->initialize($config);
            $this->email->set_mailtype("html");
            $subject = 'Weight Dispute Settlement For LR NO :'.$data->awb;
            $htmlContent = '<p>Dear '.$user->first.',</p>';
            $htmlContent .= '<p>As you raised a weight dispute against LR No :'.$data->awb.' and your issue is '.$data->detail.'</p>';
            $htmlContent .= '<p><b>We settled this case with new charged weight : </b>'.$weight.'</p>';
            $htmlContent .= '<p><b>Disput Status : </b> Closed</p><p>Please feel free to contact us @ +91-'.$this->wconfig->phone.'</p><br><p>Thank You,<br> Warm Regards,<br> '.$this->wconfig->company.' TEAM</p>';

            $this->email->to($user->email);
            $this->email->from($this->wconfig->email,$this->wconfig->company);
            $this->email->subject($subject);
            $this->email->message($htmlContent); 
            if($this->email->send()){$msg = 'Successfully  Updated Settlement and mail too !'; }
            else {$msg = 'Successfully Updated Settlement !'; }
        
           $this->session->set_flashdata('error', $msg);
           $this->session->set_flashdata('error_class','alert-success');
        }
        else {
            $this->session->set_flashdata('error', "Cant Settle This LR");
           $this->session->set_flashdata('error_class','alert-danger');
        }
      return redirect("admin/weight/reply/{$id}");
    }
        
       ///-------------Delhivery Charges ---------------///
    public function delhivery_charges(){
        $this->load->view('admin/header',['page_title'=>'Delhivery Charges']);
        $this->load->view('admin/delhivery_charges');
        $this->load->view('admin/footer');
    } 
    public function delhivery_calc(){
         $lr = $this->input->post('lr'); 
        $order = $this->supportmodel->search_col('order_waybills','panel,login_id',array('lrnum'=>$lr));  
        $api = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$order->panel)); 
        $token = 'Bearer '.$api->jwt;
        $apiurl ='https://ltl-clients-api.delhivery.com/lrn/freight-breakup?lrns='.$lr; 
        $output = $this->curl_get($apiurl, $token);  
        if(array_key_exists("data",$output)){ $key['fetch']=$output['data'];  $key['lr']=$lr;}else { $key['fetch']='error';}
         
        $this->load->view('admin/header',['page_title'=>'Delhivery Charges']);
        $this->load->view('admin/delhivery_charges',$key);
        $this->load->view('admin/footer');
    } 
   
    
    
     
     public function b2c_correct1() {        
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
             $rowCount= 0; 
            if(is_uploaded_file($_FILES['file']['tmp_name'])){
                $file = $_FILES['file']['tmp_name'];
                $handle = fopen($file, "r");  
                $key['data'] = [];
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                    $awb = $row[0];
                 //   $weight = $row[1];
                    $order = $this->supportmodel->search_col('b2c_waybills','status,cod_amount,profit,login_id,topay,ftopay,id,ship_with,zone,payment_mode,lastpay',array('waybill'=>$awb));
                    if($order){
                      $user = $this->supportmodel->find_col('registration','b2c_wallet,username,gstpercentage,gstpre',$order->login_id); 
                        if($user->b2c_wallet=='Prepaid'){
                      ///--------  weight recon--------/////
                      $num1 = $this->supportmodel->getRows('weight_recon',array('awb'=>$awb));
                      if($num1){
                         $this->supportmodel->delete_condition('wallet',"reason like '%Debit For Weight Dispute of AWB No : ".$awb."%'");
                                
                      } }
                      $successMsg = 'File imported successfully.';
                      $this->session->set_flashdata('error', $successMsg);
                      $this->session->set_flashdata('error_class','alert-success');
                    }                    
                  }
                  else{
                     $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                     $this->session->set_flashdata('error_class','alert-danger');
                  }
                  $rowCount = $rowCount + 1;
	     	} 
                $this->load->view('admin/header',['page_title'=>'Dispute AWB']);
                $this->load->view('admin/b2c_dispute',$key);
                $this->load->view('admin/footer');
            }
            else{
               $this->session->set_flashdata('error', 'Error on file upload, please try again.');
               $this->session->set_flashdata('error_class','alert-danger');
               return redirect('admin/weight/b2c_settlement');
            }
        }
        else{
           $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
           $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/weight/b2c_settlement');
        }          
     } 
    
    public function report(){
        $condition = $this->input->post('con');
        $key = $this->supportmodel->show_condition('weight_recon','DESC',$condition);        
        echo '<table class="table table-bordered" id="report">
                <tr>
                    <th width="10%">Date</th>
                    <th>User Id</th>
                    <th>User Name</th>
                    <th>AWB/LR Number</th> 
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Order Id</th>
                     <th>Payment Mode</th>
                    <th> Order Total</th>
                    <th> Shipping Details</th>
                    <th>Initial Weight</th>
                    <th> Dimensions </th>
                     <th>Dead Weight</th>
                    <th>Vol. Weight  </th>
                    <th>Initial Amt  </th>
                    <th> Charged  Weight</th>
                    <th> Charged  Amt</th>
                    <th>Shipment Status</th> 
                     <th>Previous Info</th> 
                    <th>Ticket Status</th> 
                    <th>Updated Date</th> 
                    <th>Updated By</th> 
                 </tr>'; 
        $i=0; 
        foreach ($key as $key){$i++; 
        $p = $this->supportmodel->find_col('registration','username,first,last',$key->login_id);
        $info = $this->order_info($key->awb,$key->wallet);
        $count = explode(',',$info['count']);
        $length = explode(',',$info['length']); $width = explode(',',$info['width']); $height = explode(',',$info['height']);
        $vol=$qty=0; $dimension='';
       // echo $key->awb.' ';
        for($j=0;$j<sizeof($count);$j++){
           if(!empty($count[$j])){
             $qty = $qty + $count[$j];
             $dimension.=$count[$j].':'.$length[$j].'x'.$width[$j].'x'.$height[$j].'-'; 
             $vol= $vol + $count[$j]*$length[$j]*$width[$j]*$height[$j]/$info['divisor']; 
          }
        }  
        echo '<tr> 
                    <td>'.date('d-m-Y',strtotime($key->date)).'</td>
                    <td>'.$p->username.'</b></td> 
                    <td>'.$p->first.' '.$p->last.'</b></td> 
                    <td>'.$key->awb.'</td>
                    <td>'.str_replace(',',' ',$info['name']).'</td>
                    <td>'.$qty.'</td> 
                    <td>'.str_replace(',',' ',$info['order_id']).'</td>
                    <td>'.$info['mode'].'</td> 
                     <td> Rs. '.round($info['order_total'],2).'</td>     
                    <td>'.$info['panel'].'</td>
                    <td>'.round($key->weight,2).' '.$info['unit'].'</td> 
                    <td>'.$dimension.' cm</td>    
                    <td>'.round($vol,2).' '.$info['unit'].'</td> 
                    <td>'.$info['weight'].'</td> 
                     <td>'.$key->pre_amt.'</td>
                    <td>'.round($key->charged_weight,2).' '.$info['unit'].'</td>
                    <td>'.round($key->amount,2).'</td>
                    <td>'.$info['status'].'</td>
                    <td>'.$key->previous.'</td>
                    <td>'.$key->status.'</td>
                    <td>'.date('d-m-Y',strtotime($key->udate)).'</td> 
                    <td>'.$key->add_by.'</td>
                </tr>  ';
        }
        echo '</table>';         
        $this->csv();       
   }    
   
    public function order_info($awb,$wallet){
        if(empty($wallet)){ 
            $res=$this->supportmodel->search_col('b2c_waybills','id,products_desc,quantity,payment_mode,ship_with,status,total_amount,count,width,height,length,order_id,topay,ftopay,date,weight',array('waybill'=>$awb));
            $s= $this->supportmodel->search_col('partner','partner,divisor',array('id'=>$res->ship_with));
            $result['panel']= $s->partner;  $result['part']='orderb2c'; $result['unit']='gms';
            $result['name']=$res->products_desc;     
            $result['qty']=$res->quantity; 
            $result['order_total']=$res->total_amount; $result['status']=$res->status;
            $result['divisor']= $s->divisor/1000;
            $mode = $res->payment_mode;
        }
        else {
            $res=$this->supportmodel->search_col('order_waybills','id,panel,n_value,description,qty,awb_status,login_id,d_mode,count,width,height,length,order_id,topay,ftopay,date,weight',array('lrnum'=>$awb)); 
            $result['panel']=$res->panel; $result['part']='order';$result['unit']='kg';
            $result['name']=$res->description; 
             $result['qty']=$res->qty; 
            $n_value = explode(',',$res->n_value);
            $total=0;
            foreach ($n_value as $n_value){$total=$total+$n_value;}
            $result['order_total'] = $total; $result['status']=$res->awb_status;            
            $info = $this->divisor($res->panel,$res->login_id);
            if($info){$divisor = $info->divisor;}else{$divisor=4500;}
            $result['divisor']= $divisor;
            $mode = $res->d_mode;    
        }
        $result['count']=$res->count; $result['width']=$res->width;$result['height']=$res->height; $result['length']=$res->length; 
        $result['id']=$res->id; 
        $result['weight']=$res->weight; 
        $result['date']=$res->date;$result['order_id']=$res->order_id;
        if($res->topay=='Yes'){$result['mode']='To-Pay';}
        else if($res->ftopay=='Yes'){$result['mode']='Franchise ToPay';}
        else if($mode=='CoD'){$result['mode']='COD';}
        else {$result['mode']=$mode;}
        return $result;
    }
    
    public function topay_cases() {
        $this->load->view('admin/header',['page_title'=>'Topay Cases']);
        $this->load->view('admin/topay_cases');
        $this->load->view('admin/footer');
    }
    
    public function topay_weight(){
        $lrnum = $this->input->post('lrnum');
        $mode = $this->input->post('d_mode');
        $order = $this->supportmodel->search_col('order_waybills','awb_status,d_mode,id,login_id,panel,rate,fsc,freight,rov,oda,cod,handling,docket,lastpay,lrnum,topay,ftopay,instruction,gst',array('lrnum'=>$lrnum));
     
        $num=  $this->supportmodel->getRows('b2b_billing',"lr like '%".$lrnum."%'");
        if((!empty($order) && $num==0)){
            $user = $this->supportmodel->find_col('registration','gstpre,gstpercentage,wallet',$order->login_id);
            $disput_amt = $this->supportmodel->wallet("reason like '%Debit For Weight Reconciliation of LR No : ".$order->lrnum."%'");
            $wallet = $this->supportmodel->wallet("reason like '%LR No : ".$order->lrnum."%'");
            $damt = str_replace('-', '', $disput_amt); 
            $info = $this->divisor($order->panel,$order->login_id);  
            $topay = $info->topay;
            
            if($order->d_mode=='Prepaid'){
                if(empty($order->gst) || $order->gst==0){ $minus=$topay;}
                else { $minus = $topay +  $topay*$user->gstpercentage/100; }
                $damt= $damt - $minus;
            }
            if($user->wallet=='Prepaid'){
                if($mode=='Franchise-ToPay' || $mode=='To-Pay'){
                    $con = "login_id ='".$order->login_id."' and reason like '%Debit For Order Creation LR No : ".$lrnum."%'";
                    $con1 = "login_id ='".$order->login_id."' and reason like '%Debit For Payment Mode Change LR No : ".$lrnum."%'";
                    $this->supportmodel->delete_condition('wallet',$con);
                    $this->supportmodel->delete_condition('wallet',$con1);
                }
                if($damt>0 && $wallet!=0){
                  ////--------wallet----////
                   $wal['login_id']= $order->login_id;
                   $wal['reason']=  'Refund For Amount settle in Topay of LR No : '.$lrnum;
                   $wal['amount']= $damt;
                   $wal['date']= date('Y-m-d H:i:s');
                   $wal['status']= 'Confirm';
                   $wal['transaction'] = $lrnum;
                   $wal['add_by']= $this->session->userdata('admin_user')->userName;  
                   $this->supportmodel->insert('wallet',$wal);     
                }
            }
            if($mode=='To-Pay'){             
                $ord['profit']= $post['ftopay']='';
                $ord['topay']='Yes';
            }
             else if($mode=='Franchise-ToPay'){
                $ord['profit']= $this->input->post('profit');
                $ord['ftopay']='Yes';
                $ord['topay']='';
              }
            else{ $ord['profit']= $ord['ftopay']=$ord['topay']='';}
            
            $recon = $this->supportmodel->search_col('weight_recon','charged_weight',array('awb'=>$lrnum));
            $weight = $ord['cweight'] = $recon->charged_weight;            
            $freight = $ord['freight'] = $order->rate*$weight;
            $fsc = $ord['fsc'] = $freight*$info->fsc/100;   
            if(empty($order->rov)){$rov=0;}else {$rov = $order->rov;}
            if(empty($order->oda)){$oda=0;}else {$oda = $order->oda;}
            if(empty($order->docket)){$docket=0;}else {$docket=$order->docket;}
            if(empty($order->handling)){$handling=0;}else {$handling = $order->handling;}
            if(empty($order->lm)){$lm=0;}else {$lm=$order->lm;}
            if(empty($order->discount)){$discount=0;}else {$discount=$order->discount;}
            if(empty($order->fm)){$fm=0;}else {$fm = $order->fm;}
            if(empty($order->abc)){$abc=0;}else {$abc = $order->abc;}
            if(empty($order->green)){$green=0;}else {$green = $order->green;}
                           
            $total = $freight + $fsc + $rov + $oda + $docket + $handling + $topay + $fm + $abc + $green + $lm - $discount;            
           
            $min=$this->mincost($order->panel,$order->login_id);
            if($total<$min){$total=$min;}
            if(empty($order->gst) || $order->gst==0){ $ord['gst']=0;}
            else { $gst = $total*$user->gstpercentage/100;  $ord['gst'] = round($gst,2);}
            $grand = $total + $ord['gst'];
         
            if($order->ftopay=='Yes'){$old='Franchise-ToPay';}
            else if($order->topay=='Yes'){$old='ToPay';}
            else {$old=$order->d_mode;}
            
            $ord['lastpay']= $ord['total'] = round($grand,2);
            $ord['cod']=$topay;
            $ord['d_mode']='CoD';
            $ord['amount']= $this->input->post('amount');
            $ord['instruction'] = $order->instruction.' '.$old.' To '.$mode.'add weight recon amt by '.$this->session->userdata('admin_user')->userName.'-'.date('d-m-Y');
            $this->supportmodel->update('order_waybills',$ord,$order->id);
            
            $num1 = $this->supportmodel->getRows('weight_recon',array('awb'=>$lrnum));
            if($num1){
                $this->supportmodel->update_condition('weight_recon',array('status'=>'Close'),array('awb'=>$lrnum));
            }
            
            $this->session->set_flashdata('error','Successfully Update');
            $this->session->set_flashdata('error_class','alert-success');
        }
        else {
            $this->session->set_flashdata('error','Wrong LR/ Invoice had been created.');
            $this->session->set_flashdata('error_class','alert-danger');
        }
          return redirect("admin/weight/topay_cases");
    }
    
    public function topay_weight_b2c(){
        $awb = $this->input->post('awb');
        $mode = $this->input->post('d_mode');
        $order = $this->supportmodel->search_col('b2c_waybills','status,payment_mode,id,login_id,ship_with,total,topay,ftopay,instruction',array('waybill'=>$awb));
        $num1 = $this->supportmodel->getRows('weight_recon',array('awb'=>$awb));
        $num=  $this->supportmodel->getRows('b2c_billing',"awb like '%".$awb."%'");
        if((!empty($order) && $num==0 && $num1>0)){
            $user = $this->supportmodel->find_col('registration','gstpre,gstpercentage,wallet',$order->login_id);
            $disput_amt = $this->supportmodel->wallet("reason like '%Debit For Weight Reconciliation of AWB No : ".$awb."%'");
            $wallet = $this->supportmodel->wallet("reason like '%AWB No : ".$awb."%'");
            $damt = str_replace('-', '', $disput_amt);
            $info = $this->supportmodel->find_col('partner','charge,percentage',$order->ship_with); 
            $topay = $info->charge;
            
            if($order->payment_mode=='Prepaid'){
               $minus = $topay +  $topay*$user->gstpercentage/100; 
                $damt= $damt - $minus;
            }
            if($user->wallet=='Prepaid'){
                if($mode=='Franchise-ToPay' || $mode=='To-Pay'){
                    $con = "login_id ='".$order->login_id."' and reason like '%Debit For Order Creation AWB No : ".$awb."%'";
                    $this->supportmodel->delete_condition('wallet',$con);
                 }
                if($damt>0 && $wallet!=0){
                  ////--------wallet----////
                   $wal['login_id']= $order->login_id;
                   $wal['reason']=  'Refund For Amount settle in Topay of AWB No : '.$awb;
                   $wal['amount']= $damt;
                   $wal['date']= date('Y-m-d H:i:s');
                   $wal['status']= 'Confirm';
                   $wal['transaction'] = $awb;
                   $wal['add_by']= $this->session->userdata('admin_user')->userName;  
                   $this->supportmodel->insert('wallet',$wal);     
                }
            }
            if($mode=='To-Pay'){             
                $ord['profit']= $post['ftopay']='';
                $ord['topay']='Yes';
            }
             else if($mode=='Franchise-ToPay'){
                $ord['profit']= $this->input->post('profit');
                $ord['ftopay']='Yes';
                $ord['topay']='';
              }
            else{ $ord['profit']= $ord['ftopay']=$ord['topay']='';}
            
            $recon = $this->supportmodel->search_col('weight_recon','charged_weight,amount',array('awb'=>$awb));
            $ord['charged_weight'] = $recon->charged_weight;            
            $grand = $recon->amount;  
         
            if($order->ftopay=='Yes'){$old='Franchise-ToPay';}
            else if($order->topay=='Yes'){$old='ToPay';}
            else {$old=$order->payment_mode;}
            
            $ord['lastpay']= $ord['total'] = round($grand,2); 
            $ord['payment_mode']='COD';
            $ord['cod_amount']= $this->input->post('amount');
            $ord['instruction'] = $order->instruction.' '.$old.' To '.$mode.'add weight recon amt by '.$this->session->userdata('admin_user')->userName.'-'.date('d-m-Y');
            $this->supportmodel->update('b2c_waybills',$ord,$order->id);
            $this->supportmodel->update_condition('weight_recon',array('status'=>'Close'),array('awb'=>$awb));
            
            $this->session->set_flashdata('error','Successfully Update');
            $this->session->set_flashdata('error_class','alert-success');
        }
        else {
            $this->session->set_flashdata('error','Wrong LR/ Invoice had been created.');
            $this->session->set_flashdata('error_class','alert-danger');
        }
          return redirect("admin/weight/topay_cases");
    }
    public function mode_change($count=0){
        $this->load->view('admin/header',['page_title'=>'MOP Affected']);
        $config = array();
        if($count==='all'){$count=0; $this->session->unset_userdata('apply');}
        $config["base_url"] = base_url()."admin/weight/mode_change";
        $condition='1=1';
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
            $this->session->set_userdata('apply','apply');
            
             ///--------  type ---------///
            if(!empty($this->input->post('plan'))){ $cod_plan = $this->input->post('plan'); $this->session->set_userdata('plan',$cod_plan);}
            else { $cod_plan = $this->session->userdata('plan');}          
            if(!empty($cod_plan) && $cod_plan!='All'){
              $condition.= " and type like '%".$cod_plan."%' ";
            }
            ///--------- lr no------------//
             if(!empty($this->input->post('lrn'))){  $lrn = $this->input->post('lrn'); $this->session->set_userdata('lrn',$lrn);}
             else { $lrn = $this->session->userdata('lrn');}
             if(!empty($lrn)){ 
                $condition.= " and lr like '%".$lrn."%' )";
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
                    if(!empty($this->input->post('date1'))){  $condition.= " and date between  '".$order_date1."' and '".$order_date2."'";   }
                }
                else { $condition.= $this->condition($date,'date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }  
        }
        else {
            $this->session->unset_userdata('date');
            $this->session->unset_userdata('plan');
            $this->session->unset_userdata('lrn');
        }
       $data['condition']= $condition;
        $config["total_rows"] = $this->supportmodel->getRows('mode_change',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('mode_change',$config["per_page"], $page,'ASC',$condition);      
       
        $this->load->view('admin/mode_change', $data);
        $this->load->view('admin/footer');
    }
}