<?php include 'Secure.php';
class Wallet extends Secure{
    function __construct() { parent::__construct(); }
    
    public function index($count=0){
        if(!in_array("View Wallet", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $filter='';          
        if($count==='all'){ $count=0; $this->session->unset_userdata('apply');}  
        if($count==='Recharge' || $count==='Deduction'){ $filter=$count; $count=0; $this->session->set_userdata('apply',$filter);} 
        $this->load->view('admin/header',['page_title'=>'Recharge History']);
         
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
            if($this->session->userdata('apply')=='apply' || !empty($this->input->post('apply'))){$this->session->set_userdata('apply','apply');}
            else{
                 $date = 'Today'; 
                 $this->session->set_userdata('date',$date); 
                 $type=$this->session->userdata('apply'); 
                 $this->session->set_userdata('type',$type);
                 $this->session->unset_userdata('login_id');
            }
            $condition = "status='Confirm'";
             //-----login --------///
            if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
            else { $login_id= $this->session->userdata('login_id');} 
            if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
             
             ///-------- type ---------///
             if(!empty($this->input->post('type'))){$type = $this->input->post('type'); $this->session->set_userdata('type',$type);}
             else { $type = $this->session->userdata('type');} 
             if(!empty($type) && $type!='All'){
                  if($type=='Deduction'){$condition.= " and amount<0";}
                  else if($type=='Recharge'){ $condition.= " and reason like '%Wallet Recharge%'";}
                  else if($type=='COD'){ $condition.= " and reason like '%COD%'";}
                  else if($type=='ICICI'){ $condition.= " and (add_by='ICICI' or order_id='ICICI')";}
                  else if($type=='Paytm'){ $condition.= " and LENGTH(transaction)>34 and reason like '%Wallet Recharge%'";}
                  else if($type=='Razorpay'){$condition.= " and transaction like '%pay_%'";}
                  else {$condition.= " and reason not like '%Wallet Recharge%' and amount>0"; }
             }
             ///------------- awb/lr no-----------///
             if(!empty($this->input->post('lrn'))){$lrn = $this->input->post('lrn'); $condition.= " and reason like '%".$lrn."%'";   }
            ///-------------transaction no-----------///
             if(!empty($this->input->post('transaction'))){$transaction = $this->input->post('transaction'); $condition.= " and transaction like '%".$transaction."%'";   }
            
             //------- Date -------//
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
                        
                     }  $date2 = date('Y-m-d',strtotime("+1 days".$order_date2));  
                     $condition.= " and date between  '".$order_date1."' and '".$date2."'";   
                } else { $condition.= $this->condition($date,'date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }
          }         
         else {
            $date1 = date('Y-m-d'); 
            $this->session->set_userdata('date','Today');
            $condition= "date like '%".$date1."%'"; 
            $this->session->unset_userdata('type');
            $this->session->unset_userdata('login_id');
            $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
         }
        $config = array();
        $config["base_url"] = base_url() . "admin/wallet/index";
        $config["total_rows"] = $this->supportmodel->getRows('wallet',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('wallet',$config["per_page"], $page, 'DESC',$condition);
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
       
        $data['detail'] = function($id){
              $show = $this->supportmodel->find_col('registration','company,username',$id); 
             if($show){return $show->company.'<br><b>'.$show->username.'</b>';  } else { return 'NA';}             
        };
        $data['condition'] = $condition; 
        $data['grand'] = $this->supportmodel->wallet($condition); 
        $this->load->view('admin/wallet', $data);
        $this->load->view('admin/footer');
    }
    
    public function credit_wallet(){    
        if(!in_array("Add Wallet", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $data = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $this->load->view('admin/add_wallet',['data'=>$data]);
        $this->load->view('admin/footer');
    }
    
    public function insert_wallet(){
        $post['login_id'] = $this->input->post('login_id');
        $type = $this->input->post('type');
        $post['status'] = $this->input->post('status'); 
        $post['transaction'] = $this->input->post('transaction'); 
        $post['order_id'] = $this->input->post('order_id'); 
        $price = $this->input->post('amount');
        
        if($type =='Credit'){ $post['amount'] = $price;} 
        else{$post['amount'] = '-'.$price;}
        
        $post['reason'] = $this->input->post('reason');
        $post['add_by'] = $this->session->userdata('admin_user')->userName; 
        $post['date'] = date('Y-m-d H:i:s'); 
         
        if($this->supportmodel->insert('wallet',$post)){ 
            $this->session->set_flashdata('error','Successfully Added.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/wallet/');  
        }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/wallet/credit_wallet');            
        }
    }    
    
    public function status(){
        $id = $this->input->post('id');
        $data = $this->supportmodel->find('wallet',$id); 
        $se = '<option value="Confirm">Confirm</option> <option value="Cancelled">Cancelled</option> ';             
        echo '<div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong id="show1"> Update </strong></h4>
            </div>';
        echo '<form autocomplete="off"  action="'. base_url().'admin/wallet/save" name = "myForm"  method="post"> <div class="modal-body"> 
                 <input type="hidden" name="'.$this->security->get_csrf_token_name().'" value="'.$this->security->get_csrf_hash().'" />
                 <div class="row">                                        
                        <div class="col-md-12"> 
                          <input type="hidden" name="id" id="id" value="'.$data->id.'">                         
                            <label class=" mt-20">Amount</label>
                            <input class="form-control form-white" name="amount" value="'.$data->amount.'" required="required">
                            
                            <label class=" mt-20">Particulars</label>
                            <input class="form-control form-white" name="reason" value="'.$data->reason.'" required="required">
                            
                            <label class=" mt-20">Transaction</label>
                            <input class="form-control form-white" name="transaction" value="'.$data->transaction.'">
                            
                            <label class=" mt-20">Status</label>
                            <select class="form-control form-white" name="status" id="status" required="required">'.$se.'</select>
                            <span class="alert-danger mt-20" id="error"></span>
                        </div>
                    </div>                
            </div>';
        echo ' <div class="modal-footer">
                <input type="submit" id="submit" value="Submit" class="btn btn-primary">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>               
            </div></form>';        
    }
    
    public function save(){
        $id = $this->input->post('id');
        $post['status'] = $this->input->post('status');
        $post['amount'] = $this->input->post('amount');
        $post['reason'] = $this->input->post('reason');
        $post['transaction'] = $this->input->post('transaction');
        $post['add_by'] =  $this->session->userdata('admin_user')->userName;
        $this->supportmodel->update('wallet',$post,$id);
        $this->session->set_flashdata('error','Successfully Updated.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/wallet/');  
    }
    
    public function delete(){
        $this->supportmodel->delete('wallet',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/wallet/');  
    }
    
    public function all_delete() {
        $id = $this->input->post('id');
        foreach ($id as $id){ $this->supportmodel->delete('wallet',$id); }
        echo 'Successfully Deleted. <br> <button type="button" class="btn btn-warning mt-1" onclick="location.reload()">Done</button>';
    }
        
    public function import_wallet() {        
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                    $username = $row[0];
                    $user= $this->supportmodel->search_col('registration','id',array('username'=>$username)); 
                    $post['login_id'] = $user->id;
                    $post['status'] = "Confirm"; 
                    $post['transaction'] = $row[2]; 
                    $post['order_id'] = ''; 
                    $post['amount']= $row[3]; 
                    $post['reason'] = $row[1];
                    $post['add_by'] =   $this->session->userdata('admin_user')->userName;
                    $post['date'] = date('Y-m-d H:i:s');
                    
                   $wal= $this->supportmodel->insert('wallet',$post);  
                    if($wal){ $insertCount = $insertCount + 1; } 
                    $successMsg = 'File imported successfully. Updated Rows ('.$insertCount.') and  Total Rows ('.$rowCount.')';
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
         return redirect('admin/remittance/remittance_update');
    }
    
    public function report(){
         $condition= $this->input->post('con');
          echo '<table class="table table-bordered" id="report">
              <tr>
                  <th>#</th>
                  <th>Party Name</th>
                  <th>User Id</th>
                  <th>Date</th>
                  <th>Particulars</th>
                  <th>Transaction ID</th>
                  <th>Type</th>
                  <th>Amount</th>
                  <th>Add By</th>
              </tr>'; 
        $key  =   $this->supportmodel->show_condition('wallet','DESC',$condition); 
        $j=0; 
      foreach ($key as $key){ $j++;
        $p = $this->supportmodel->find_col('registration','company,username',$key->login_id);
        if($key->amount>0){$type = 'Credit';}else { $type = 'Debit';}
        
         echo '<tr> <td>'.$j.'</td>
                    <td>'.str_replace(',',' ',$p->company).'</b></td>
                    <td>'.$p->username.'</b></td>     
                    <td>'.date('d M Y h:i', strtotime($key->date)).'</td>
                     <td>'.str_replace(',',' ',$key->reason).'</td>
                    <td>'.str_replace(',',' ',$key->transaction).'</td> 
                    <td>'.$type.'</td> 
                    <td>'.round(str_replace('-', '',trim($key->amount)),2).'</td>
                    <td>'.$key->add_by.'</td> 
                 </tr>  ';
        }
         echo '</table>';
         $this->csv('wallet-report');
         exit();
   } 
   
   ///------------- b2b charges -------------//
    public function b2b_charges(){    
        if(!in_array("Add Wallet", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $this->load->view('admin/b2b_charges');
        $this->load->view('admin/footer');
    }
    public function insert_charge(){
        $lrnum = $this->input->post('lrnum');
        $order = $this->supportmodel->search('order_waybills',array('lrnum'=>$lrnum));
        $num=  $this->supportmodel->getRows('b2b_billing',"lr like '%".$lrnum."%' and live='1'"); 
                  
        if($order && $num==0){
            $user = $this->supportmodel->find_col('registration','wallet,gstpercentage',$order->login_id);
            $charge = $this->input->post('charge');
            $price = $this->input->post('amount');
            $charge_amt = round(($price*100/(100+$user->gstpercentage)),2);
            if($charge=='LM'){ 
                $post['amount'] = '-'.$price;
                $reason='Debit For LM Charges On LR No : '.$lrnum;
                $ord['lm'] = $lm =$charge_amt;
                $discount = $order->discount;
            }
            else{ 
                $post['amount'] = $price;
                $reason='Discount On LR No : '.$lrnum;
                $ord['discount']= $discount = $charge_amt;
                $lm = $order->lm;
            }
            if($user->wallet=='Prepaid'){
              $post['login_id'] = $order->login_id;
              $post['status'] = 'Confirm'; 
              $post['transaction'] = $lrnum; 
              $post['order_id'] = $charge; 
              $post['reason'] = $reason;
              $post['add_by'] =  $this->session->userdata('admin_user')->userName;
              $post['date'] = date('Y-m-d H:i:s');
              $this->supportmodel->insert('wallet',$post);
            }
              $suffix= $this->suffix_date($order->login_id,$order->date);
              if(!empty($suffix)){$b2bpanel= $order->panel." ".$suffix;}
              else {$b2bpanel= $order->panel;}
            
            if(empty($order->freight)){$freight=0;}else{$freight=$order->freight;}
            if(empty($order->fsc)){$fsc=0;}else{$fsc=$order->fsc;}
            if(empty($order->cod)){$cod=0;}else{$cod=$order->cod;}
            if(empty($order->rov)){$rov=0;}else{$rov=$order->rov;}
            if(empty($order->oda)){$oda=0;}else{$oda=$order->oda;}
            if(empty($order->green)){$green=0;}else{$green=$order->green;}
            if(empty($order->handling)){$handling=0;}else{$handling=$order->handling;}
            if(empty($order->fm)){$fm=0;}else{$fm=$order->fm;}
            if(empty($order->abc)){$abc=0;} else{$abc=$order->abc; } 
            
            $total2 = $freight + $fsc + $rov + $oda + $order->docket + $handling + $cod + $green + $fm + $abc + $lm - $discount;
            $min = $this->mincost($b2bpanel, $order->login_id);
            if($total2<$min){$total2=$min;}
            if(!empty($order->gst) || $order->gst>0){ $gst = $total2*$user->gstpercentage/100;}
            else {$gst=0;}
            $total1 = $total2 +  $gst;
            $total = round($total1);
            $ord['gst'] = round($gst,2);
            $ord['total']=   $ord['lastpay'] = $total;
            $this->supportmodel->update('order_waybills',$ord,$order->id);            
            
            $this->session->set_flashdata('error','Successfully Added.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/wallet/');            
        }
        else{
            $this->session->set_flashdata('error','Wrong Lr No/Invoice had been generated.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/wallet/b2b_charges');
        }
    }
    
    public function fm_charge() {        
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
             $rowCount= $insert=0; 
            if(is_uploaded_file($_FILES['file']['tmp_name'])){
                $file = $_FILES['file']['tmp_name'];
                $handle = fopen($file, "r");  
                $key['data'] = [];
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                    $lr = $row[0];
                    $order = $this->supportmodel->search_col('order_waybills','awb_status,login_id,panel,rate,fsc,freight,rov,oda,cod,handling,fm,abc,green,docket,lm,discount,lastpay,lrnum,topay,ftopay,instruction,gst,id,date',array('lrnum'=>$lr));
                    $user = $this->supportmodel->find_col('registration','gstpercentage,gstpre,wallet',$order->login_id); 
                    $num=  $this->supportmodel->getRows('b2b_billing',"lr like '%".$lr."%' and live='1'"); 
                    if($order && $num==0){
                        $fm=$order->fm;
                        $price= $fm +$fm*$user->gstpercentage/100;
                                      
                        $ord['fm']= 0;
                        if($user->wallet=='Prepaid'){
                            $post['login_id'] = $order->login_id;
                            $post['amount'] = $price;  
                            $post['status'] = 'Confirm'; 
                            $post['transaction'] = $lr; 
                            $post['order_id'] = 'FM';
                            $post['reason'] = 'Refund FM Charges of LR No : '.$lr;   
                            $post['add_by'] =  $this->session->userdata('admin_user')->userName; 
                            $post['date'] = date('Y-m-d H:i:s'); 
                            $this->supportmodel->insert('wallet',$post); 
                        }    
                            $suffix= $this->suffix_date($order->login_id,$order->date);
                            if(!empty($suffix)){$b2bpanel= $order->panel." ".$suffix;}
                            else {$b2bpanel= $order->panel;}
                            
                            if(empty($order->freight)){$freight=0;}else{$freight=$order->freight;}
                            if(empty($order->fsc)){$fsc=0;}else{$fsc=$order->fsc;}
                            if(empty($order->cod)){$cod=0;}else{$cod=$order->cod;}
                            if(empty($order->rov)){$rov=0;}else{$rov=$order->rov;}
                            if(empty($order->oda)){$oda=0;}else{$oda=$order->oda;}
                            if(empty($order->green)){$green=0;}else{$green=$order->green;}
                            if(empty($order->handling)){$handling=0;}else{$handling=$order->handling;}
                            if(empty($order->lm)){$lm=0;}else{$lm=$order->lm;}
                            if(empty($order->abc)){$abc=0;} else{$abc=$order->abc; } 
                            if(empty($order->discount)){$discount=0;} else{$discount=$order->discount; } 
                            
                            $total2 = $freight + $fsc + $rov + $oda + $order->docket + $handling + $cod + $green + $abc + $lm - $discount;
                            $min = $this->mincost($b2bpanel, $order->login_id);
                            if($total2<$min){$total2=$min;}
                            if(!empty($order->gst) || $order->gst>0){ $gst = $total2*$user->gstpercentage/100;}
                            else {$gst=0;}
                            
                            $total1 = $total2 +  $gst;
                            $total = round($total1);
                            $ord['gst'] = round($gst,2);
                            $ord['total']=   $ord['lastpay'] = $total;
                            $this->supportmodel->update('order_waybills',$ord,$order->id); 
                            $insert++;
                    }                 
                    $successMsg = 'Waybills imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insert.')';
                        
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
         return redirect('admin/wallet/b2b_charges');
    }    
}