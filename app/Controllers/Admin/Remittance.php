<?php include 'Secure.php';
class Remittance extends Secure{
    function __construct() { parent::__construct();}
    
    public function index($count=0){ 
        if(!in_array("View Remittance", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if($count==='all'){$count=0; $this->session->unset_userdata('apply');} 
        $this->load->view('admin/header',['page_title'=>'COD Remittance']);
        $config = array();
        $config["base_url"] = base_url()."admin/remittance/index";      
      
      if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
             $this->session->set_userdata('apply','apply');
             $condition = "status='Processed'";             
             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
            if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
            
            //-----waybill --------///
             if(!empty($this->input->post('waybill'))){$waybill = $this->input->post('waybill'); $this->session->set_userdata('waybill',$waybill);}
             else { $waybill= $this->session->userdata('waybill');} 
            if(!empty($waybill)){$condition.= " and waybill like '%".$waybill."%'";}
            
            //-----early cod --------///
            if(!empty($this->input->post('early'))){$early = $this->input->post('early'); $this->session->set_userdata('early',$early);}
            else { $early = $this->session->userdata('early');} 
            if($early=='Early COD'){$condition.= " and charges>0";}
            else if($early=='Weekly'){$condition.= " and charges=0";}
             
             //------- Date -------//
             if(!empty($this->input->post('date'))){  $date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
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
                     $date1 = date('Y-m-d',strtotime("-1 days".$order_date1));   
                     $date2 = date('Y-m-d',strtotime("+1 days".$order_date2));   
                     $condition.= " and due_date between  '".$date1."' and '".$date2."'";   
                } else { $condition.= $this->condition_rem($date,'due_date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }
          }
         else {
            $date1 = date('Y-m-d');  $date2 = date('Y-m-d',strtotime("-7 days"));
            $this->session->set_userdata('date','7 Days'); 
            $condition= "status='Processed' and due_date between  '".$date2."' and '".$date1."'"; 
            $this->session->unset_userdata('login_id');
            $this->session->unset_userdata('waybill');
            $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
         }   
         
         $config["total_rows"] = $this->supportmodel->getRows('remittance',$condition);
         $config["per_page"] = 10;
         $config["uri_segment"] = 4;  
         $this->pagination->initialize($config);        
         $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
         $data["count"] = $count;
         $data["links"] = $this->pagination->create_links();
         $data['arr'] = $this->supportmodel->show_limit_col('remittance','login_id,amount,id,prefix,due_date,rnumber,status,transaction,user,udate,charges',$config["per_page"], $page,'DESC',$condition);   
 
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,first,last',$id);
           if(!empty($regis)){ $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last;}
           else {$created_by = $id;}
           return  $created_by;
       };
        $data['condition'] = $condition;
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $data['amount'] = $this->supportmodel->invoice('remittance','amount',$condition);
        $data['charges'] = $this->supportmodel->invoice('remittance','charges',$condition);
        $this->load->view('admin/cod_remittance',$data);
        $this->load->view('admin/footer');
    }
    
    public function switch() {
        if($this->input->post('status')=='Processed'){return redirect('admin/remittance');}
        else if($this->input->post('status')=='Upcoming'){return redirect('admin/remittance/upcoming_cod');}
        else{ return redirect('admin/remittance/cod_processing');}
    }
     
    public function cod_processing($count=0){ 
        if(!in_array("View Remittance", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if($count==='all'){$count=0; $this->session->unset_userdata('apply');} 
        $this->load->view('admin/header',['page_title'=>'COD Remittance']);
        
      if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
             $this->session->set_userdata('apply','apply');
             $condition = "status='Processing'";             
             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
            if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
             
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
                     }    
                     $date1 = date('Y-m-d',strtotime("-1 days".$order_date1)); 
                     $date2 = date('Y-m-d',strtotime("+1 days".$order_date2));   
                     $condition.= " and due_date between  '".$date1."' and '".$date2."'";   
                }else { $condition.= $this->condition_rem($date,'due_date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }
          }
         else {
            $date1 = date('Y-m-d');  $date2 = date('Y-m-d',strtotime("-7 days"));
            $this->session->set_userdata('date','7 Days'); 
            $condition= "status='Processing' and due_date between  '".$date2."' and '".$date1."'";  
           $this->session->unset_userdata('login_id');
           $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
         }   
          
        $data['arr'] = $this->supportmodel->select_rows('remittance','login_id,amount,id,prefix,due_date,rnumber,status','DESC',$condition);
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,first,last',$id);
           if(!empty($regis)){ $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last;}
           else {$created_by = $id;}
           return  $created_by;
       };
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $this->load->view('admin/cod_processing',$data);
        $this->load->view('admin/footer');
    }
    
    public function upcoming_cod($count=0){ 
        if(!in_array("View Remittance", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if($count==='all'){$count=0; $this->session->unset_userdata('apply');} 
        $this->load->view('admin/header',['page_title'=>'COD Remittance']);
        $start = date('Y-m-d',strtotime("-180 days")); $end = date('Y-m-d'); 
        $start_date = date('d-m-Y',strtotime($start));     $end_date = date('d-m-Y',strtotime($end)); 
        $key['order'] = [];
        $condition= "status='Delivered' and payment_mode='COD' and topay!='Yes' and ftopay!='Yes' and STR_TO_DATE(statusDate, '%d-%m-%Y') between  STR_TO_DATE('".$start_date."', '%d-%m-%Y') and STR_TO_DATE('".$end_date."', '%d-%m-%Y')";  
        $condition1= "awb_status='Delivered' and d_mode='CoD' and topay!='Yes' and ftopay!='Yes' and STR_TO_DATE(statusDate, '%d-%m-%Y') between  STR_TO_DATE('".$start_date."', '%d-%m-%Y') and STR_TO_DATE('".$end_date."', '%d-%m-%Y')"; 
      
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
             $this->session->set_userdata('apply','apply');
              //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
            if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'"; $condition1.= " and login_id='".$login_id."'";}
           }
         else {$this->session->unset_userdata('login_id'); }   
         
         $key['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,first,last',$id);
           if(!empty($regis)){ $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last;}
           else {$created_by = $id;}
           return  $created_by;
         };
         $b2c = $this->supportmodel->select_rows('b2c_waybills','waybill,date,id,statusDate,login_id,cod_amount','Asc',$condition);
         foreach ($b2c as $b2c){ 
          $dnum=   $this->supportmodel->getRows('remittance',"waybill like '%".$b2c->waybill."%'"); 
          $cnum=   $this->supportmodel->getRows('cheque',"waybill like '%".$b2c->waybill."%'"); 
          if($dnum==0 && $cnum==0){
            $item = array("date" => date('d M, Y',strtotime($b2c->date)), "waybill" => $b2c->waybill, "id" => $b2c->id, "ddate" => date('d M, Y',strtotime($b2c->statusDate)),"login_id" => $b2c->login_id, "amount" => $b2c->cod_amount);
            array_push($key['order'], $item); 
          } 
         }
         $b2b = $this->supportmodel->select_rows('order_waybills','id,lrnum,date,amount,statusDate,login_id','Asc',$condition1);
         foreach ($b2b as $b2b){ 
          $dnum1 =   $this->supportmodel->getRows('remittance',"waybill like '%".$b2b->lrnum."%'"); 
          $cnum1 =   $this->supportmodel->getRows('cheque',"waybill like '%".$b2b->lrnum."%'"); 
          if($dnum1==0 && $cnum1==0){
            $item = array("date" => date('d M, Y',strtotime($b2b->date)), "waybill" => $b2b->lrnum, "id" => $b2b->id, "ddate" =>  date('d M, Y',strtotime($b2b->statusDate)),"login_id" => $b2b->login_id, "amount" => $b2b->amount);
            array_push($key['order'], $item); 
          } 
         }
        $key['data'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $this->load->view('admin/upcoming_cod',$key);
        $this->load->view('admin/footer');
    }
 
    public function info($id){        
       $this->load->view('admin/header',['page_title'=>'COD Remittance']); 
        $key['remittance'] = $this->supportmodel->find('remittance',$id);
        $login_id= $key['remittance']->login_id;
        $waybill= explode(',',$key['remittance']->waybill);
        $key['order'] = [];
              foreach ($waybill as $b2c){
               $condition= "login_id=".$login_id." and status='Delivered' and payment_mode='COD' and topay!='Yes' and ftopay!='Yes' and waybill= '".$b2c."'";  
               $order = $this->supportmodel->search_col('b2c_waybills','waybill,id,status,cod_amount,statusDate',$condition);
               
                $condition1= "login_id=".$login_id." and awb_status='Delivered' and d_mode='CoD' and topay!='Yes' and ftopay!='Yes' and lrnum='".$b2c."'";  
                $order1 = $this->supportmodel->search_col('order_waybills','lrnum,id,awb_status,amount,statusDate',$condition1);
               
               
               if(!empty($order)){
                  $item = array(
			          "waybill" => $order->waybill,
 	            		"id"      => $order->id,
                         "status"  => $order->status,
                        "amount"  => $order->cod_amount,
                          "date"    => date('d-M-Y',strtotime($order->statusDate))
 		          );
               }
               else if(!empty($order1)){  
                    $item = array(
                        "waybill"    => $order1->lrnum,
 		                 "id"    => $order1->id,
                        "status"    => $order1->awb_status,
                        "amount"    => $order1->amount,
                         "date"    => date('d-M-Y',strtotime($order1->statusDate))
 		           );
                
               } 
                else{
                  $item = array(
			          "waybill" => $b2c,
 	            		"id"      => '',
                         "status"  => '',
                        "amount"  => '',
                        "date"  => ''
 		       );
               }
                array_push($key['order'], $item);  

              } 
           
            
            $key['update'] = function($amount,$id){ $this->supportmodel->update('remittance',array('amount'=>$amount),$id);};
        
         $this->load->view('admin/remittance_info',$key);     
        $this->load->view('admin/footer');  
    }
    
   public function report(){
        $id = $this->input->post('id');
        $key['remittance'] = $this->supportmodel->find('remittance',$id);
        $waybill= explode(',',$key['remittance']->waybill);
        $login_id= $key['remittance']->login_id;
         
        $key['order'] = [];
            foreach ($waybill as $b2c){
               $condition= "login_id=".$login_id." and status='Delivered' and payment_mode='COD' and topay!='Yes' and ftopay!='Yes' and waybill= '".$b2c."'";  
               $order = $this->supportmodel->search_col('b2c_waybills','waybill,order_id,status,products_desc,cod_amount,city,pin',$condition);
               if(!empty($order)){
                $item = array(
			          "waybill"    => $order->waybill,
 			           "order_id"    => $order->order_id,
                        "status"    => $order->status,
                        "description"    => $order->products_desc,
                        "amount"    => $order->cod_amount,
                        "city"    => $order->city,
                        "pin"    => $order->pin
 		         );
               array_push($key['order'], $item);  
              } }
            
            foreach ($waybill as $waybill){
                 $condition= "login_id=".$login_id." and awb_status='Delivered' and d_mode='CoD' and topay!='Yes' and ftopay!='Yes' and lrnum='".$waybill."'";  
                 $order1 = $this->supportmodel->search_col('order_waybills','lrnum,order_id,awb_status,description,customer_id,amount',$condition);
                 if(!empty($order1)){
                 $address = $this->supportmodel->find_col('address','city,pincode',$order1->customer_id);
               $item = array(
			            "waybill"    => $order1->lrnum,
 			           "order_id"    => $order1->order_id,
                        "status"    => $order1->awb_status,
                         "description"    => $order1->description,
                        "amount"    => $order1->amount,
                        "city"    => $address->city,
                        "pin"    => $address->pincode
 		         );
               array_push($key['order'], $item);  
            }}
        
          echo '<table class="table table-bordered" id="report"> <tr>
                     <th>Description</th>
                    <th>Payment Mode</th>
                    <th>Pincode</th>
                    <th>City</th>
                    <th>Status</th>
                    <th>COD Amount</th>
                    <th>LR/Waybill</th>
                    <th>Order Id</th></tr>';
         foreach ($key['order'] as $order){
         echo '<tr>
                    <td>'.$order['description'].'</td>
                    <td>COD</td>
                    <td>'.$order['pin'].'</td>
                    <td>'.$order['city'].'</td>
                    <td>'.$order['status'].'</td>
                    <td>'.$order['amount'].'</td>
                    <td>'.$order['waybill'].'</td> 
                    <td>'.$order['order_id'].'</td>
                </tr>  ';
        }
         echo '</table>'; 
         $this->csv($key['remittance']->prefix.$key['remittance']->rnumber);        
   } 
   
   public function update(){
        $id = $this->input->post('id');
        $data = $this->supportmodel->find_col('remittance','id,rnumber,status,prefix,transaction',$id); 
         echo '<div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong id="show1"> Update  '.$data->prefix.$data->rnumber.'</strong></h4>
            </div>';
        echo ' <div class="modal-body"> 
                   <input type="hidden" name="'.$this->security->get_csrf_token_name().'" value="'.$this->security->get_csrf_hash().'" /> 
                   <div class="row">                                         
                        <div class="col-md-12"> 
                        <label style="width: 100%;color: #3f51b5;font-size: 16px;">Current status is : '.$data->status.'</label>
                        <input type="hidden" name="id" id="id" value="'.$data->id.'">
                         
                       <label class=" mt-20">Transaction Id</label>
                          <input type="text" class="form-control" name="transaction" id="transaction" value="'.$data->transaction.'">
                          <span class="red" id="rror2"></span>
                    </div>
                    </div>                
            </div>';
        echo ' <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                 <input type="submit" id="submit" value="Submit" class="btn btn-primary">
            </div>';
        
    }
    public function save(){
       $post['transaction'] = $this->input->post('transaction'); 
       if(!empty($post['transaction'] )){  $post['status'] = 'Processed';}
       $post['user'] =  $this->session->userdata('admin_user')->userName; 
       $post['udate'] = date('Y-m-d H:i A');
       $id = $this->input->post('id');
       echo $this->supportmodel->update('remittance',$post,$id);        
    }    
    
    public function import_csv(){
     $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
               $data = $this->supportmodel->search_col('remittance','due_date,start_date',array('status'=>'Processing'));   
               if($data){ $post['start_date'] = $data->start_date; $post['due_date'] = $data->due_date;  }
               else {
                 $start = $post['start_date'] = date('Y-m-d', strtotime('previous Friday')); 
                 if(date('D')=='Fri'){ $post['due_date']= date('Y-m-d', strtotime('previous Thursday')); }
                 else if(date('D')=='Thu'){ $post['due_date']= date('Y-m-d'); }
                 else { $post['due_date']= date('Y-m-d', strtotime('next Thursday')); }
               }
               
               while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                    $waybill = $row[0]; 
                    $num = $this->supportmodel->getRows('remittance',"waybill like '%".$waybill."%'");
                    $num1 = $this->supportmodel->getRows('b2c_waybills',array('waybill'=>$waybill,'payment_mode'=>'COD','topay'=>'','ftopay'=>''));
                    $num2 = $this->supportmodel->getRows('cheque',"waybill like '%".$waybill."%'"); 
                    if($num==0 && $num1==1 && $num2==0){
                        $order = $this->supportmodel->search_col('b2c_waybills','login_id,cod_amount',array('waybill'=>$waybill,'payment_mode'=>'COD','topay'=>'','ftopay'=>''));
                        $rcount = $this->supportmodel->getRows('remittance',array('login_id'=>$order->login_id,'start_date'=>$post['start_date'],'due_date'=>$post['due_date']));
                     //    echo $waybill.' - '.$order->login_id.'<br>';
                       if($rcount==0){ 
                          $data1 = $this->supportmodel->search_col('remittance','rnumber');  
                          $post['login_id'] = $order->login_id;
                          $post['status'] = 'Processing';
                          $post['prefix'] = 'TR';
                          $post['rnumber'] = $data1->rnumber+1;
                          $post['amount'] = $order->cod_amount;
                          $post['waybill'] = $waybill;
                          $this->supportmodel->insert('remittance',$post);
                          $insertCount++;
                       }
                      else{
                          $rdata = $this->supportmodel->search_col('remittance','amount,waybill,id',array('login_id'=>$order->login_id,'start_date'=>$post['start_date'],'due_date'=>$post['due_date']));
                          $rid = $rdata->id;
                          $upost['amount'] = $rdata->amount + $order->cod_amount;
                          $upost['waybill'] = $rdata->waybill.','.$waybill;
                           $this->supportmodel->update('remittance',$upost,$rid);
                      $updateCount++;
                      }
                    }
                    $notAddCount = ($rowCount - $insertCount - $updateCount);                       
                    $successMsg = 'Waybill imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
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
       return redirect('admin/remittance/');
    }
    public function import_b2b(){
     $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
               $data = $this->supportmodel->search_col('remittance','due_date,start_date',array('status'=>'Processing'));   
               if($data){ $post['start_date'] = $data->start_date; $post['due_date'] = $data->due_date;  }
               else {
                 $start = $post['start_date'] = date('Y-m-d', strtotime('previous Friday')); 
                 if(date('D')=='Fri'){ $post['due_date']= date('Y-m-d', strtotime('previous Thursday')); }
                 else if(date('D')=='Thu'){ $post['due_date']= date('Y-m-d'); }
                 else { $post['due_date']= date('Y-m-d', strtotime('next Thursday')); }
               }
               while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                   // $waybill = $row[0];
                    $lrnum = $row[0];
                    $condition = "lrnum='".$lrnum."' and d_mode='CoD' and topay='' and ftopay='' and awb_status='Delivered'";
                    $num1 = $this->supportmodel->getRows('order_waybills',$condition);
                    $order = $this->supportmodel->search_col('order_waybills','lrnum,login_id,amount',$condition);
                    $num = $this->supportmodel->getRows('remittance',"waybill like '%".$lrnum."%'");
                    $num2 = $this->supportmodel->getRows('cheque',"waybill like '%".$lrnum."%'"); 
                    if($num==0 && $num1==1 && $num2==0){
                        $rcount = $this->supportmodel->getRows('remittance',array('login_id'=>$order->login_id,'start_date'=>$post['start_date'],'due_date'=>$post['due_date']));
                     //    echo $waybill.' - '.$order->login_id.'<br>';
                       if($rcount==0){ 
                          $data1 = $this->supportmodel->search_col('remittance','rnumber');  
                          $post['login_id'] = $order->login_id;
                          $post['status'] = 'Processing';
                          $post['prefix'] = 'TR';
                          $post['rnumber'] = $data1->rnumber+1;
                          $post['amount'] = $order->amount;
                          $post['waybill'] = $order->lrnum;
                          $this->supportmodel->insert('remittance',$post);
                          $insertCount++;
                       }
                      else{
                          $rdata = $this->supportmodel->search_col('remittance','amount,waybill,id',array('login_id'=>$order->login_id,'start_date'=>$post['start_date'],'due_date'=>$post['due_date']));
                          $rid = $rdata->id;
                          $upost['amount'] = $rdata->amount + $order->amount;
                          $upost['waybill'] = $rdata->waybill.','.$order->lrnum;
                          $this->supportmodel->update('remittance',$upost,$rid);
                      $updateCount++;
                      }
                    }
                    $notAddCount = ($rowCount - $insertCount - $updateCount);                       
                    $successMsg = 'Waybill imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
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
       return redirect('admin/remittance/');
    }
     
    ///---------  Franchise Remittance --------
    
    public function franchise($count=0){    
        if(!in_array("View Remittance", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if($count==='all'){$count=0; $this->session->unset_userdata('apply');} 
        $this->load->view('admin/header',['page_title'=>'Franchise Remittance']);
        $config = array();
        $config["base_url"] = base_url()."admin/remittance/franchise";      
      
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
            $this->session->set_userdata('apply','apply');
            $condition = "status='Processed'";             
             //-----login --------///
            if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
            else { $login_id= $this->session->userdata('login_id');} 
            if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
            
            //-----waybill --------///
             if(!empty($this->input->post('waybill'))){$waybill = $this->input->post('waybill'); $this->session->set_userdata('waybill',$waybill);}
             else { $waybill= $this->session->userdata('waybill');} 
            if(!empty($waybill)){$condition.= " and waybill like '%".$waybill."%'";}
            
             //-----early cod --------///
            if(!empty($this->input->post('early'))){$early = $this->input->post('early'); $this->session->set_userdata('early',$early);}
            else { $early = $this->session->userdata('early');} 
            if($early=='Early COD'){$condition.= " and charges>0";}
            else if($early=='Weekly'){$condition.= " and charges=0";}
            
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
                    }     
                    $date1 = date('Y-m-d',strtotime("-1 days".$order_date1)); 
                    $date2 = date('Y-m-d',strtotime("+1 days".$order_date2));   
                    $condition.= " and due_date between  '".$date1."' and '".$date2."'";   
                }else { $condition.= $this->condition_rem($date,'due_date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
            }
        }
        else {
             $date1 = date('Y-m-d');  $date2 = date('Y-m-d',strtotime("-7 days"));
            $this->session->set_userdata('date','7 Days'); 
            $condition= "status='Processed' and due_date between  '".$date2."' and '".$date1."'";  
            $this->session->unset_userdata('login_id');
             $this->session->unset_userdata('waybill');
            $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
        }
        
         $config["total_rows"] = $this->supportmodel->getRows('remittance_franchise',$condition);
         $config["per_page"] = 10;
         $config["uri_segment"] = 4;  
         $this->pagination->initialize($config);        
         $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
         $data["count"] = $count;
         $data["links"] = $this->pagination->create_links();
         $data['arr'] = $this->supportmodel->show_limit_col('remittance_franchise','login_id,amount,id,prefix,due_date,rnumber,status,transaction,user,udate,charges',$config["per_page"], $page,'DESC',$condition);   
         
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,first,last',$id);
           if(!empty($regis)){ $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last;}
           else {$created_by = $id;}
           return  $created_by;
       };
       $data['condition'] = $condition;
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
          $data['amount'] = $this->supportmodel->invoice('remittance_franchise','amount',$condition);
        $data['charges'] = $this->supportmodel->invoice('remittance_franchise','charges',$condition);
        $this->load->view('admin/franchise_remittance',$data);
        $this->load->view('admin/footer');
    } 
    
     public function switch1() {
        if($this->input->post('status')=='Processed'){return redirect('admin/remittance/franchise');}
        else if($this->input->post('status')=='Upcoming'){return redirect('admin/remittance/upcoming_franchise');}
        else{ return redirect('admin/remittance/franchise_processing');}
    }
    
    public function franchise_processing($count=0){ 
          if(!in_array("View Remittance", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if($count==='all'){$count=0; $this->session->unset_userdata('apply');} 
        $this->load->view('admin/header',['page_title'=>'Franchise Remittance']);
        
      if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
             $this->session->set_userdata('apply','apply');
             $condition = "status='Processing'";             
             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
            if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
             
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
                     }     
                     $date1 = date('Y-m-d',strtotime("-1 days".$order_date1)); 
                     $date2 = date('Y-m-d',strtotime("+1 days".$order_date2));   
                     $condition.= " and due_date between  '".$date1."' and '".$date2."'";   
                }else { $condition.= $this->condition_rem($date,'due_date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }
          }
         else {
              $date1 = date('Y-m-d');  $date2 = date('Y-m-d',strtotime("-7 days"));
            $this->session->set_userdata('date','7 Days'); 
            $condition= "status='Processing' and due_date between  '".$date2."' and '".$date1."'";  
           $this->session->unset_userdata('login_id');
          $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
         }   
         $data['arr'] = $this->supportmodel->select_rows('remittance_franchise','login_id,amount,id,prefix,due_date,rnumber,status','DESC',$condition);   

        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,first,last',$id);
           if(!empty($regis)){ $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last;}
           else {$created_by = $id;}
           return  $created_by;
       };
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $this->load->view('admin/franchise_processing',$data);
        $this->load->view('admin/footer');
    }
    public function upcoming_franchise(){ 
        if(!in_array("View Remittance", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         $this->load->view('admin/header',['page_title'=>'COD Remittance']);
        $start = date('Y-m-d',strtotime("-180 days")); $end = date('Y-m-d'); 
        $start_date = date('d-m-Y',strtotime($start));     $end_date = date('d-m-Y',strtotime($end)); 
        $key['order'] = [];
        $condition= "status='Delivered' and payment_mode='COD' and ftopay='Yes' and STR_TO_DATE(statusDate, '%d-%m-%Y') between  STR_TO_DATE('".$start_date."', '%d-%m-%Y') and STR_TO_DATE('".$end_date."', '%d-%m-%Y')";  
        $condition1= "awb_status='Delivered' and d_mode='CoD'  and ftopay='Yes' and STR_TO_DATE(statusDate, '%d-%m-%Y') between  STR_TO_DATE('".$start_date."', '%d-%m-%Y') and STR_TO_DATE('".$end_date."', '%d-%m-%Y')"; 
      
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
             $this->session->set_userdata('apply','apply');
              //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
            if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'"; $condition1.= " and login_id='".$login_id."'";}
           }
         else {$this->session->unset_userdata('login_id'); }   
         
         $key['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,first,last',$id);
           if(!empty($regis)){ $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last;}
           else {$created_by = $id;}
           return  $created_by;
         };
         
         $b2c = $this->supportmodel->select_rows('b2c_waybills','waybill,date,profit,id,statusDate,login_id','Asc',$condition);
         foreach ($b2c as $b2c){ 
          $dnum=   $this->supportmodel->getRows('remittance_franchise',"waybill like '%".$b2c->waybill."%'"); 
          $cnum = $this->supportmodel->getRows('cheque',"waybill like '%".$b2c->waybill."%'"); 
          if($dnum==0 && $cnum==0){
            $item = array("date" => date('d M, Y',strtotime($b2c->date)), "waybill" => $b2c->waybill, "id" => $b2c->id, "ddate" => date('d M, Y',strtotime($b2c->statusDate)),"login_id" => $b2c->login_id, "amount" => $b2c->profit);
            array_push($key['order'], $item); 
          } 
         }
         $b2b = $this->supportmodel->select_rows('order_waybills','lrnum,date,profit,id,statusDate,login_id','Asc',$condition1);
         foreach ($b2b as $b2b){ 
          $dnum1 =   $this->supportmodel->getRows('remittance_franchise',"waybill like '%".$b2b->lrnum."%'");
          $cnum1 =   $this->supportmodel->getRows('cheque',"waybill like '%".$b2b->lrnum."%'");
          if($dnum1==0 && $cnum1==0){
            $item = array("date" => date('d M, Y',strtotime($b2b->date)), "waybill" => $b2b->lrnum, "id" => $b2b->id, "ddate" => date('d M, Y',strtotime($b2b->statusDate)),"login_id" => $b2b->login_id, "amount" => $b2b->profit);
            array_push($key['order'], $item); 
          } 
         }
        $key['data'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $this->load->view('admin/upcoming_franchise',$key);
        $this->load->view('admin/footer');
    }
    
    public function fshow($id){        
        $this->load->view('admin/header',['page_title'=>'Franchise Remittance']); 
        $key['remittance'] = $this->supportmodel->find('remittance_franchise',$id);
        $login_id= $key['remittance']->login_id;
        $waybill= explode(',',$key['remittance']->waybill);
        
        $key['order'] = [];         
        foreach ($waybill as $b2c){
             $condition= "login_id=".$login_id." and status='Delivered' and payment_mode='COD' and ftopay='Yes' and waybill='".$b2c."'";  
             $order = $this->supportmodel->search_col('b2c_waybills','waybill,id,status,profit',$condition);
             
             $condition1 = "login_id=".$login_id." and awb_status='Delivered' and d_mode='CoD' and  ftopay='Yes' and lrnum='".$b2c."'";  
             $order1 = $this->supportmodel->search_col('order_waybills','lrnum,id,awb_status,profit',$condition1);
             
              if(!empty($order)){ 
                  $item = array("waybill" => $order->waybill, "id" => $order->id, "status" => $order->status, "amount" => $order->profit);
              } 
              else if(!empty($order1)){ 
                  $item = array("waybill"=> $order1->lrnum,  "id" => $order1->id, "status" => $order1->awb_status,"amount"=> $order1->profit);
              }
              else {   $item = array(
			          "waybill" => $b2c,
 	            		"id"      => '',
                         "status"  => '',
                        "amount"  => '');
              }
               array_push($key['order'], $item);
        }
        
        $this->load->view('admin/remittance_info_franchise',$key);     
        $this->load->view('admin/footer');  
    }
    
   public function report_franchise(){
        $id = $this->input->post('id');
        $key['remittance'] = $this->supportmodel->find('remittance_franchise',$id);
        $login_id= $key['remittance']->login_id;
        $waybill= explode(',',$key['remittance']->waybill);
        
        $key['order'] = [];
        foreach ($waybill as $b2c){
              $condition= "login_id=".$login_id." and status='Delivered' and payment_mode='COD' and ftopay='Yes' and waybill='".$b2c."'";  
              $order = $this->supportmodel->search_col('b2c_waybills','waybill,order_id,status,products_desc,profit,city,pin',$condition);
              if(!empty($order)){  $item = array(
			"waybill"    => $order->waybill,
 			"order_id"    => $order->order_id,
                        "status"    => $order->status,
                        "description"    => $order->products_desc,
                        "amount"    => $order->profit,
                        "city"    => $order->city,
                        "pin"    => $order->pin
 		);
               array_push($key['order'], $item);  
             } }
         foreach ($waybill as $waybill){
              $condition1= "login_id=".$login_id." and awb_status='Delivered' and d_mode='CoD' and ftopay='Yes' and lrnum='".$waybill."'";  
              $order = $this->supportmodel->search_col('order_waybills','lrnum,order_id,awb_status,description,profit,customer_id',$condition1);
              $address = $this->supportmodel->find_col('address','city,pincode',$order->customer_id);
             if(!empty($order)){    $item = array(
			"waybill"    => $order->lrnum,
 			"order_id"    => $order->order_id,
                        "status"    => $order->awb_status,
                        "description"    => $order->description,
                        "amount"    => $order->profit,
                        "city"    => $address->city,
                        "pin"    => $address->pincode
  		);
               array_push($key['order'], $item);  
            }}
        
         echo '<table class="table table-bordered" id="report"> <tr>
                     <th>LR/Waybill NO.</th>
                      <th>Order Id</th>
                    <th>Description</th>
                    <th>Payment Mode</th>
                    <th>Pincode</th>
                    <th>City</th>
                    <th>Status</th>
                    <th>Profit Amount</th>
                    </tr>'; 
        
        foreach ($key['order'] as $order){
         echo '<tr>
                    <td>'.$order['waybill'].'</td> 
                    <td>'.$order['order_id'].'</td>
                    <td>'.$order['description'].'</td>
                    <td>Franchise ToPay</td>
                    <td>'.$order['pin'].'</td>
                    <td>'.$order['city'].'</td>
                    <td>'.$order['status'].'</td>
                    <td>'.$order['amount'].'</td>
                    
                </tr>  ';
        }
         echo '</table>';
        $this->csv();       
   } 
   
    public function update_franchise(){
        $id = $this->input->post('id');
        $data = $this->supportmodel->find_col('remittance_franchise','prefix,rnumber,id,status,transaction,',$id); 
        echo '<div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong id="show1"> Update  '.$data->prefix.$data->rnumber.'</strong></h4>
            </div>';
        echo '<div class="modal-body"> 
               <input type="hidden" name="'.$this->security->get_csrf_token_name().'" value="'.$this->security->get_csrf_hash().'" />    
            <div class="row">                                        
                        <div class="col-md-12"> 
                        <label style="width: 100%;color: #3f51b5;font-size: 16px;">Current status is : '.$data->status.'</label>
                        <input type="hidden" name="id" id="id" value="'.$data->id.'">
                         
                       <label class=" mt-20">Transaction Id</label>
                          <input type="text" class="form-control" name="transaction" id="transaction" value="'.$data->transaction.'">
                          </div>
                    </div>                
            </div>';
        echo ' <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                 <input type="submit" id="submit" value="Submit" class="btn btn-primary">
            </div>';
    }
    
    public function save_franchise(){
       $post['transaction'] = $this->input->post('transaction');
       if(!empty($post['transaction'] )){  $post['status'] = 'Processed';}
       $post['user'] =  $this->session->userdata('admin_user')->userName;
       $post['udate'] = date('Y-m-d h:i A');
       $id = $this->input->post('id');
       echo $this->supportmodel->update('remittance_franchise',$post,$id);         
    }

    public function import_franchise(){
     $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
               $data = $this->supportmodel->search_col('remittance_franchise','due_date,start_date',array('status'=>'Processing'));   
               if($data){ $post['start_date'] = $data->start_date; $post['due_date'] = $data->due_date;  }
               else {
                  $start = $post['start_date'] = date('Y-m-d', strtotime('previous Friday')); 
                  if(date('D')=='Fri'){ $post['due_date']= date('Y-m-d', strtotime('previous Thursday')); }
                  else if(date('D')=='Thu'){ $post['due_date']= date('Y-m-d'); }
                  else { $post['due_date']= date('Y-m-d', strtotime('next Thursday')); } 
               }      
               while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                    $waybill = $row[0];
                    $num = $this->supportmodel->getRows('remittance_franchise',"waybill like '%".$waybill."%'");
                    $num1 = $this->supportmodel->getRows('b2c_waybills',array('waybill'=>$waybill,'payment_mode'=>'COD','ftopay'=>'Yes'));
                    $num2 = $this->supportmodel->getRows('cheque',"waybill like '%".$waybill."%'");
                    
                    if($num==0 && $num1==1 && $num2==0){
                        $order = $this->supportmodel->search('b2c_waybills',array('waybill'=>$waybill,'payment_mode'=>'COD','ftopay'=>'Yes'));
                        $rcount = $this->supportmodel->getRows('remittance_franchise',array('login_id'=>$order->login_id,'start_date'=>$post['start_date'],'due_date'=>$post['due_date']));
                      //   echo $waybill.' - '.$order->login_id.'<br>';
                       if($rcount==0){ 
                          $data1 = $this->supportmodel->search_col('remittance_franchise','rnumber');  
                          $post['login_id'] = $order->login_id;
                          $post['status'] = 'Processing';
                          $post['prefix'] = 'TFR';
                          $post['rnumber'] = $data1->rnumber+1;
                          $post['amount'] = $order->profit;
                          $post['waybill'] = $waybill;
                          $this->supportmodel->insert('remittance_franchise',$post);
                          $insertCount++;
                       }
                      else{
                          $rdata = $this->supportmodel->search('remittance_franchise',array('login_id'=>$order->login_id,'start_date'=>$post['start_date'],'due_date'=>$post['due_date']));
                          $rid = $rdata->id;
                          $upost['amount'] = $rdata->amount + $order->profit;
                          $upost['waybill'] = $rdata->waybill.','.$waybill;
                           $this->supportmodel->update('remittance_franchise',$upost,$rid);
                           $updateCount++;
                      }
                    }
                    $notAddCount = ($rowCount - $insertCount - $updateCount);                       
                    $successMsg = 'Waybill imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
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
       return redirect('admin/remittance/franchise');
    }
    
    public function b2b_franchise(){
     $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
               $data = $this->supportmodel->search_col('remittance_franchise','due_date,start_date',array('status'=>'Processing'));   
               if($data){ $post['start_date'] = $data->start_date; $post['due_date'] = $data->due_date;  }
               else {
                  $start = $post['start_date'] = date('Y-m-d', strtotime('previous Friday')); 
                  if(date('D')=='Fri'){ $post['due_date']= date('Y-m-d', strtotime('previous Thursday')); }
                  else if(date('D')=='Thu'){ $post['due_date']= date('Y-m-d'); }
                  else { $post['due_date']= date('Y-m-d', strtotime('next Thursday')); } 
               }
               while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                    $lrnum = $row[0];
                    $condition = "lrnum like'%".$lrnum."%' and d_mode='CoD' and ftopay='Yes' and awb_status='Delivered'";
                    $num1 = $this->supportmodel->getRows('order_waybills',$condition);
                    $order = $this->supportmodel->search_col('order_waybills','login_id,profit,lrnum',$condition);
                    $num = $this->supportmodel->getRows('remittance_franchise',"waybill like '%".$lrnum."%'");
                    $num2 = $this->supportmodel->getRows('cheque',"waybill like '%".$lrnum."%'");
                    
                    if($num==0 && $num1==1 && $num2==0){
                         $rcount = $this->supportmodel->getRows('remittance_franchise',array('login_id'=>$order->login_id,'start_date'=>$post['start_date'],'due_date'=>$post['due_date']));
                     //    echo $order->lrnum.' - '.$order->login_id.'<br>';
                       if($rcount==0){ 
                          $data1 = $this->supportmodel->search_col('remittance_franchise','rnumber');  
                          $post['login_id'] = $order->login_id;
                          $post['status'] = 'Processing';
                          $post['prefix'] = 'TFR';
                          $post['rnumber'] = $data1->rnumber+1;
                          $post['amount'] = $order->profit;
                          $post['waybill'] = $order->lrnum;
                          $this->supportmodel->insert('remittance_franchise',$post);
                          $insertCount++;
                       }
                      else{
                          $rdata = $this->supportmodel->search_col('remittance_franchise','amount,waybill,id',array('login_id'=>$order->login_id,'start_date'=>$post['start_date'],'due_date'=>$post['due_date']));
                          $rid = $rdata->id;
                          $upost['amount'] = $rdata->amount + $order->profit;
                          $upost['waybill'] = $rdata->waybill.','.$order->lrnum;
                           $this->supportmodel->update('remittance_franchise',$upost,$rid);
                           $updateCount++;
                      }
                    }
                    $notAddCount = ($rowCount - $insertCount - $updateCount);                       
                    $successMsg = 'Waybill imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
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
       return redirect('admin/remittance/franchise');
    }
     
    /*----------------- Cheque Remittance ------------*/
    
    public function cheque($count=0){ 
        if(!in_array("View Remittance", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if($count==='all'){$count=0; $this->session->unset_userdata('apply');} 
        $this->load->view('admin/header',['page_title'=>'Cheque Remittance']);
        $config = array();
        $config["base_url"] = base_url()."admin/remittance/cheque";      
      
        if(!empty($this->input->post('waybill'))){
            $waybill = $this->input->post('waybill'); $condition= "waybill like '%".$waybill."%'";
        }
        else {$condition = "1=1"; }   
         
        $config["total_rows"] = $this->supportmodel->getRows('cheque',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;  
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['arr'] = $this->supportmodel->show_limit('cheque',$config["per_page"], $page,'DESC',$condition);   
 
        $data['user'] = function($lrnum){
           $b2b = $this->supportmodel->getRows('order_waybills',array('lrnum'=>$lrnum));
           if(!empty($b2b)){$order = $this->supportmodel->search_col('order_waybills','login_id',array('lrnum'=>$lrnum));}
           else {$order = $this->supportmodel->search_col('b2c_waybills','login_id',array('waybill'=>$lrnum));}
           if(!empty($order)) {
              $regis = $this->supportmodel->find_col('registration','username,first,last',$order->login_id);
              if(!empty($regis)){ $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last;}
              else {$created_by = $order->login_id;}
           } else { $created_by='NA'; }      
           return  $created_by;
       };
        $this->load->view('admin/cheque_remittance',$data);
        $this->load->view('admin/footer');
    }
    
    public function import_cheque(){
     $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                     $waybill = $row[0];
                     $num = $this->supportmodel->getRows('remittance',"waybill like '%".$waybill."%'");
                     $num1 = $this->supportmodel->getRows('remittance_franchise',"waybill like '%".$waybill."%'");
                      
                    if($num==0 && $num1==0){
                           $this->supportmodel->insert('cheque',array('waybill'=>$waybill));
                          $insertCount++;
                     }
                    $notAddCount = ($rowCount - $insertCount);                       
                    $successMsg = 'Waybill imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Not Inserted ('.$notAddCount.')';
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
       return redirect('admin/remittance/cheque');
    }
    public function add_cheque(){
        $waybill = $this->input->post('waybill');
        $num = $this->supportmodel->getRows('remittance',"waybill like '%".$waybill."%'");
        $num1 = $this->supportmodel->getRows('remittance_franchise',"waybill like '%".$waybill."%'");
        if($num==0 && $num1==0){
            $this->supportmodel->insert('cheque',array('waybill'=>$waybill)); 
            $successMsg = 'Waybill Added successfully.';
            $class = 'alert-success';
        }
        else { $successMsg = 'Failed To Added .';  $class = 'alert-danger';  }
        
        $this->session->set_flashdata('error', $successMsg);
        $this->session->set_flashdata('error_class',$class);
                  
        return redirect('admin/remittance/cheque');
    }
    
    public function delete_cheque(){
        $this->supportmodel->delete('cheque',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
       return redirect('admin/remittance/cheque'); 
    } 
    
    public function profit_check(){
       $this->load->view('admin/header',['page_title'=>'Check Franchise Topay Profit']);
       $this->load->view('admin/profit_check');
       $this->load->view('admin/footer');
    } 
    public function import_profit() {        
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
               $key['order'] = [];
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                    $lr = $row[0];
                    $order = $this->supportmodel->search_col('order_waybills','amount,login_id,lastpay,lrnum,profit,id',array('lrnum'=>$lr));
                    if($order){
                     $cod = $order->amount;
                     $total = $order->lastpay; 
                     $con  = "login_id='".$order->login_id."' and reason like '%".$order->lrnum."'";
                     $sum = str_replace('-','',$this->supportmodel->wallet($con));  
                     if(empty($sum)){$sum=0;}
                     $profit = $cod+$sum-$total;
                     if(round($profit)!=$order->profit && $order->profit>round($profit)){
                          array_push($key['order'], array("lr" => $lr,'profit'=>round($profit)));   
                          $this->supportmodel->update('order_waybills',array('profit'=>round($profit)),$order->id);
                         $insertCount++;
                     }
                      else{$updateCount++;}
                    } 
                    $notAddCount = ($rowCount - $insertCount - $updateCount);                       
                    $successMsg = 'File imported successfully. Total Rows ('.$rowCount.') | Non Listed ('.$insertCount.') | Listed ('.$updateCount.')';
                    $this->session->set_flashdata('error', $successMsg);
                    $this->session->set_flashdata('error_class','alert-success');
                  }
                  else{
                     $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                     $this->session->set_flashdata('error_class','alert-danger');
                  }
		        $rowCount = $rowCount + 1;
		  } 
                 $this->load->view('admin/header',['page_title'=>'Check Profit']);
                     $this->load->view('admin/profit_check',$key);
                     $this->load->view('admin/footer');
           }
           else{
              $this->session->set_flashdata('error', 'Error on file upload, please try again.');
              $this->session->set_flashdata('error_class','alert-danger');
               return redirect('admin/remittance/profit_check');
           }
        }
        else{
           $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
           $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/remittance/profit_check');
        }         
    }
    
    public function update_amount(){
        $id = $this->input->post('id'); 
        $amount = $this->input->post('amount'); 
        $table = $this->input->post('table');
        $this->supportmodel->update($table,array('amount'=>$amount),$id);
        if($table=='remittance'){ return redirect("admin/remittance/info/{$id}");}
        else { return redirect("admin/remittance/fshow/{$id}");}        
    }
    public function remit_report(){
       if(!empty($this->input->post('condition'))){ $condition= $this->input->post('condition');}
       else {$condition='1=1';}   
       $table = $this->input->post('table');
       echo '<table class="table table-bordered" id="report">
               <tr>
                  <th>UserId  </th>
                  <th>Company Name  </th> 
                  <th>Remittance No.</th>
                  <th>Settlement Date</th>                 
                  <th>Estimated Amount</th>  
                  <th>Charge Amount</th>  
                  <th>Payable Amount</th>  
                  <th>Transaction Id</th> 
                  <th>Bank Name</th> 
                  <th>Holder Name</th> 
                  <th>Account No</th>  
                  <th>Ifsc</th> 
                  <th>Wallet Balance</th> 
               </tr>'; 
        $key  =   $this->supportmodel->select_rows($table,'login_id,due_date,prefix,rnumber,amount,transaction,charges','DESC',$condition); 
        $j=0; 
        foreach ($key as $key){ $j++;
          $p = $this->supportmodel->find_col('registration','username,company',$key->login_id);
          $bank = $this->supportmodel->search('bank',array('login_id'=>$key->login_id));
          if($bank){
              $name=$bank->holder_name;
              $bname=$bank->bname;
              $acc= $bank->account;
              $ifsc=$bank->ifsc;              
          }else {$name=$bname=$acc=$ifsc='';}
          $wallet = $this->supportmodel->invoice('wallet','amount',array('login_id'=>$key->login_id));
           echo '<tr> 
                    <td>'.$p->username.'</td>
                    <td>'.$p->company.'</td>
                    <td>'.$key->prefix.$key->rnumber.'</b></td>
                    <td>'.date('d-m-Y', strtotime("1 days $key->due_date")).'</b></td>
                    <td>'.round($key->amount,2).'</td> 
                    <td>'.round($key->charges,2).'</td> 
                    <td>'.round($key->amount-$key->charges,2).'</td> 
                    <td>'.$key->transaction.'</td> 
                    <td>'.$bname.'</td> 
                    <td>'.$name.'</td> 
                    <td>"Acc/ '.$acc.'"</td> 
                    <td>'.$ifsc.'</td>  
                    <td>'.round($wallet,2).'</td>  
                 </tr>  ';
        }
         echo '</table>';
       $this->csv($table);       
    } 
     
      /////-------------------- remittance update -----------------///
     public function remittance_update(){
       $this->load->view('admin/header',['page_title'=>'Remittance & Wallet Update']);
       $this->load->view('admin/remittance_update');
       $this->load->view('admin/footer');
    }
    
    public function save_remit() {        
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                    $tr = $row[0];
                    $post['transaction'] = $row[1];
                    $post['status'] = 'Processed';
                    $post['user'] =  $this->session->userdata('admin_user')->userName;
                    $post['udate'] = date('Y-m-d h:i A');
                    $prefix=substr($tr,0,3);
                    if($prefix=='TFR'){ $rnumber = str_replace('TFR','',$tr); $table='remittance_franchise'; $prefix='TFR';}
                    else { $rnumber = str_replace('TR','',$tr); $table='remittance'; $prefix='TR';}
                    $remit = $this->supportmodel->search_col($table,'id',array('rnumber'=>$rnumber,'prefix'=>$prefix));
                    
                    if($remit){
                         $this->supportmodel->update($table,$post,$remit->id);
                          $insertCount = $insertCount + 1;
                    } 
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
   
   
     /////-------------------- cod calc -----------------///
     public function cod_calc(){
       $this->load->view('admin/header',['page_title'=>'COD CALC For B2B']);
       $this->load->view('admin/cod_calc');
       $this->load->view('admin/footer');
    } 
    public function update_cod() {        
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
               $key['order'] = [];
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                     $lr = $row[0];
                    $order = $this->supportmodel->search_col('order_waybills','login_id,amount,lastpay,ftopay,lrnum,profit,id,discount',array('lrnum'=>$lr,'d_mode'=>'CoD'));
                    if($order){
                      if($order->ftopay=='Yes'){$table='remittance_franchise';}else{$table='remittance';}  
                       $condition  = "login_id='".$order->login_id."' and waybill like '%".$order->lrnum."%'";
                       $count =  $this->supportmodel->getRows($table,$condition);
                       if($count==0){
                         $cod = round($order->amount);
                         $total = round($order->lastpay); 
                         $post['amount']=$row[1];
                         $profit=0;
                        if($order->ftopay=='Yes'){
                          $con  = "login_id='".$order->login_id."' and reason like '%".$order->lrnum."%'";
                          $sum = str_replace('-','',$this->supportmodel->wallet($con));  
                        
                          $con1  = "login_id='".$order->login_id."' and lr like '%".$order->lrnum."%'"; 
                          $num =  $this->supportmodel->getRows('b2b_billing',$con1);
                          if(empty($sum) || $num>0){$sum=0;}
                          $discount = $order->discount + $order->discount*.18;
                        
                          $all = $post['amount']  - $total - $discount;
                          if($all<0 || $order->ftopay!='Yes'){$all=0;}
                          $profit = $post['profit' ]= round($all);
                        }
                        if(!empty($order->profit)){ $oprofit=$order->profit;}else {$oprofit=0;}
                        if($order->ftopay!='Yes'){$post['profit']=0;}
                        if($cod!=$row[1] || round($oprofit)!=$profit){
                          array_push($key['order'], array("lr" => $lr,'cod_old'=>$cod,'cod_new'=>$row[1],'profit_old'=>$order->profit,'profit_new'=>$profit));   
                          $post['instruction']= 'COD: '.$cod.' & profit :'.$order->profit;
                          $this->supportmodel->update('order_waybills',$post,$order->id);
                       }                    
                      }
                    } 
                    $successMsg = 'File imported successfully. Total Rows ('.$rowCount.')';
                    $this->session->set_flashdata('error', $successMsg);
                    $this->session->set_flashdata('error_class','alert-success');
                  }
                  else{
                     $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                     $this->session->set_flashdata('error_class','alert-danger');
                  }
		        $rowCount = $rowCount + 1;
		  } 
                 $this->load->view('admin/header',['page_title'=>'COD CALC']);
                     $this->load->view('admin/cod_calc',$key);
                     $this->load->view('admin/footer');
           }
           else{
              $this->session->set_flashdata('error', 'Error on file upload, please try again.');
              $this->session->set_flashdata('error_class','alert-danger');
               return redirect('admin/remittance/cod_calc');
           }
        }
        else{
           $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
           $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/remittance/cod_calc');
        }         
    }    
    public function remittance_notification($table){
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
         $date= $this->supportmodel->search_col($table,'due_date',array('status'=>'Processed'))->due_date; 
        $data = $this->supportmodel->select_rows($table,'*','ASC',array('due_date'=>$date,'status'=>'Processed')); 
        foreach ($data as $data){ 
           $user = $this->supportmodel->find_col('registration','first,last,email,username',$data->login_id); 
            if($data->amount>0){
                $code=$data->prefix.$data->rnumber;
                $subject = 'COD Remittance | '.$user->username.' | '.date('d-M-Y');
                $htmlContent = '<p>Dear '.$user->first.',</p>';
                $htmlContent .= '<p>We are pleased to inform you that your recent COD remittance has been released with remittance number '.$data->prefix.$data->rnumber.'. </p>
                <p>Here are the details of the remittance:</p><p>Client Name: '.$user->username.'<br>Remittance Number: '.$data->prefix.$data->rnumber.'<br>Remittance Date: '.date('d-M-Y', strtotime("+1 days $data->due_date")).'<br>
                Remittance Amount: '.$data->amount.'<br>Tax + GST Amount: '.$data->charges.'<br>Payable Amount: '.($data->amount-$data->charges).'<br>Transaction ID: '.$data->transaction.'</p>
                <p>PFB the link for remittance report :<a href="'.base_url("inv/remittance/{$code}").'">'.base_url("inv/remittance/{$code}").'</a></p>';
                $htmlContent .= '<p>If you have any questions or need further assistance regarding your COD, please do not hesitate to reach out to our customer support team at '.$this->wconfig->email.' or  +91 '.$this->wconfig->emailphone.'.</p><br><p> Warm Regards,<br> '.$this->wconfig->company.' TEAM</p>';

                $this->email->to($user->email);
                $this->email->from($this->wconfig->email,$this->wconfig->company);
                $this->email->subject($subject);
                $this->email->message($htmlContent); 
                if($this->email->send()){echo $msg1 = 'Successfully  Send notification !'; }   
            }
        }
        $this->session->set_flashdata('error', 'Successfully Send Mail');
        $this->session->set_flashdata('error_class','alert-success');
         return redirect('admin/remittance/remittance_update');
    }
    public function cod_request($count=0){ 
        if(!in_array("View Remittance", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if($count==='all'){$count=0; $this->session->unset_userdata('apply');} 
        $this->load->view('admin/header',['page_title'=>'Early COD Request']);
        $config = array();
        $config["base_url"] = base_url()."admin/remittance/cod_request";      
        $condition="1=1";
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
             $this->session->set_userdata('apply','apply');
             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
            if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
        }
        
         $config["total_rows"] = $this->supportmodel->getRows('cod_request',$condition);
         $config["per_page"] = 10;
         $config["uri_segment"] = 4;  
         $this->pagination->initialize($config);        
         $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
         $data["count"] = $count;
         $data["links"] = $this->pagination->create_links();
         $data['key'] = $this->supportmodel->show_limit('cod_request',$config["per_page"], $page,'DESC',$condition);   
 
        $data['user'] = function($id){
           return $this->supportmodel->find_col('registration','username,first,last,cod_plan',$id);           
       };
        $data['res'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $this->load->view('admin/cod_request',$data);
        $this->load->view('admin/footer');
    }
   
    public function cod_status(){ 
        $id = $this->input->post('id');
        $data = $this->supportmodel->find('cod_request',$id); 
        echo '<div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong id="show1"> Early COD Request</strong></h4>
            </div>';
        echo ' <div class="modal-body"> 
                   <input type="hidden" name="'.$this->security->get_csrf_token_name().'" value="'.$this->security->get_csrf_hash().'" /> 
                   <div class="row">                                        
                        <div class="col-md-12">  
                        <label style="width: 100%;color: #3f51b5;font-size: 16px;">Requested Plan : '.$data->plan.'</label>
                            </div>
                        <div class="col-md-12"> 
                         <input type="hidden" name="id"value="'. $data->id.'">
                         <label class=" mt-20">Status</label>
                          <select class="form-control" name="status">
                           <option value="Accept">Accept</option>
                           <option value="Reject">Reject</option>                        
                          </select>
                        </div> 
                        <div class="col-md-12"> 
                        <label class=" mt-20">Remark( In Case of Reject*)</label>
                        <input type="text" class="form-control" name="remark">                           
                    </div>
                    </div>                
            </div>';
        echo ' <div class="modal-footer">
                 <input type="submit" id="submit" value="Update" class="btn btn-primary">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>                
            </div>';   
    }
   
    public function update_request(){ 
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        $remark = $this->input->post('remark');
        $data = $this->supportmodel->find('cod_request',$id); 
        $user = $this->supportmodel->find_col('registration','first,last,email,phone,username',$data->login_id);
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
        if($status=='Accept'){
            $this->supportmodel->update('registration',array('cod_plan'=>$data->plan),$data->login_id); 
            $subject = 'Your Early COD Request has been Accepted';
                $htmlContent = '<!doctype html>
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
    <head>
      
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Accepted</title>        
    <style type="text/css">
		p{
			margin:10px 0;
			padding:0;
		}
		table{
			border-collapse:collapse;
		}
		h1,h2,h3,h4,h5,h6{
			display:block;
			margin:0;
			padding:0;
		}
		img,a img{
			border:0;
			height:auto;
			outline:none;
			text-decoration:none;
		}
		body,#bodyTable,#bodyCell{
			height:100%;
			margin:0;
			padding:0;
			width:100%;
		}
		.mcnPreviewText{
			display:none !important;
		}
		#outlook a{
			padding:0;
		}
		img{
			-ms-interpolation-mode:bicubic;
		}
		table{
			mso-table-lspace:0pt;
			mso-table-rspace:0pt;
		}
		.ReadMsgBody{
			width:100%;
		}
		.ExternalClass{
			width:100%;
		}
		p,a,li,td,blockquote{
			mso-line-height-rule:exactly;
		}
		a[href^=tel],a[href^=sms]{
			color:inherit;
			cursor:default;
			text-decoration:none;
		}
		p,a,li,td,body,table,blockquote{
			-ms-text-size-adjust:100%;
			-webkit-text-size-adjust:100%;
		}
		.ExternalClass,.ExternalClass p,.ExternalClass td,.ExternalClass div,.ExternalClass span,.ExternalClass font{
			line-height:100%;
		}
		a[x-apple-data-detectors]{
			color:inherit !important;
			text-decoration:none !important;
			font-size:inherit !important;
			font-family:inherit !important;
			font-weight:inherit !important;
			line-height:inherit !important;
		}
		.templateContainer{
			max-width:600px !important;
		}
		a.mcnButton{
			display:block;
		}
		.mcnImage,.mcnRetinaImage{
			vertical-align:bottom;
		}
		.mcnTextContent{
			word-break:break-word;
		}
		.mcnTextContent img{
			height:auto !important;
		}
		.mcnDividerBlock{
			table-layout:fixed !important;
		}h1{
			color:#222222;
			font-family:Helvetica;
			font-size:40px;
			font-style:normal;
			font-weight:bold;
			line-height:150%;
			letter-spacing:normal;
			text-align:center;
		}h2{
			color:#222222;
			font-family:Helvetica;
			font-size:34px;
			font-style:normal;
			font-weight:bold;
			line-height:150%;
			letter-spacing:normal;
			text-align:left;
		}h3{
			color:#444444;
			font-family:Helvetica;
			font-size:22px;
			font-style:normal;
			font-weight:bold;
			line-height:150%;
			letter-spacing:normal;
			text-align:left;
		}h4{
			color:#949494;
			font-family:Georgia;
			font-size:20px;
			font-style:italic;
			font-weight:normal;
			line-height:125%;
			letter-spacing:normal;
			text-align:left;
		}#templateHeader{
			background-color:#F7F7F7;
			background-image:none;
			background-repeat:no-repeat;
			background-position:center;
			background-size:cover;
			border-top:0;
			border-bottom:0;
			padding-top:5px;
			padding-bottom:5px;
		}.headerContainer{
			background-color:transparent;
			background-image:none;
			background-repeat:no-repeat;
			background-position:center;
			background-size:cover;
			border-top:0;
			border-bottom:0;
			padding-top:0;
			padding-bottom:0;
		}.headerContainer .mcnTextContent,.headerContainer .mcnTextContent p{
			color:#757575;
			font-family:Helvetica;
			font-size:16px;
			line-height:150%;
			text-align:left;
		}.headerContainer .mcnTextContent a,.headerContainer .mcnTextContent p a{
			color:#007C89;
			font-weight:normal;
			text-decoration:underline;
		}#templateBody{
			background-color:#FFFFFF;
			background-image:none;
			background-repeat:no-repeat;
			background-position:center;
			background-size:cover;
			border-top:0;
			border-bottom:0;
			padding-top:36px;
			padding-bottom:45px;
		}.bodyContainer{
			background-color:transparent;
			background-image:none;
			background-repeat:no-repeat;
			background-position:center;
			background-size:cover;
			border-top:0;
			border-bottom:0;
			padding-top:0;
			padding-bottom:0;
		}.bodyContainer .mcnTextContent,.bodyContainer .mcnTextContent p{
			color:#757575;
			font-family:Helvetica;
			font-size:16px;
			line-height:150%;
			text-align:left;
		}.bodyContainer .mcnTextContent a,.bodyContainer .mcnTextContent p a{
			color:#007C89;
			font-weight:normal;
			text-decoration:underline;
		}#templateFooter{
			background-color:#333333;
			background-image:none;
			background-repeat:no-repeat;
			background-position:center;
			background-size:cover;
			border-top:0;
			border-bottom:0;
			padding-top:45px;
			padding-bottom:63px;
		}.footerContainer{
			background-color:transparent;
			background-image:none;
			background-repeat:no-repeat;
			background-position:center;
			background-size:cover;
			border-top:0;
			border-bottom:0;
			padding-top:0;
			padding-bottom:0;
		}.footerContainer .mcnTextContent,.footerContainer .mcnTextContent p{
			color:#FFFFFF;
			font-family:Helvetica;
			font-size:12px;
			line-height:150%;
			text-align:center;
		}.footerContainer .mcnTextContent a,.footerContainer .mcnTextContent p a{
			color:#FFFFFF;
			font-weight:normal;
			text-decoration:underline;
		}
	@media only screen and (min-width:768px){
		.templateContainer{
			width:600px !important;
		}

}	@media only screen and (max-width: 480px){
		body,table,td,p,a,li,blockquote{
			-webkit-text-size-adjust:none !important;
		}

}	@media only screen and (max-width: 480px){
		body{
			width:100% !important;
			min-width:100% !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnRetinaImage{
			max-width:100% !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnImage{
			width:100% !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnCartContainer,.mcnCaptionTopContent,.mcnRecContentContainer,.mcnCaptionBottomContent,.mcnTextContentContainer,.mcnBoxedTextContentContainer,.mcnImageGroupContentContainer,.mcnCaptionLeftTextContentContainer,.mcnCaptionRightTextContentContainer,.mcnCaptionLeftImageContentContainer,.mcnCaptionRightImageContentContainer,.mcnImageCardLeftTextContentContainer,.mcnImageCardRightTextContentContainer,.mcnImageCardLeftImageContentContainer,.mcnImageCardRightImageContentContainer{
			max-width:100% !important;
			width:100% !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnBoxedTextContentContainer{
			min-width:100% !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnImageGroupContent{
			padding:9px !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnCaptionLeftContentOuter .mcnTextContent,.mcnCaptionRightContentOuter .mcnTextContent{
			padding-top:9px !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnImageCardTopImageContent,.mcnCaptionBottomContent:last-child .mcnCaptionBottomImageContent,.mcnCaptionBlockInner .mcnCaptionTopContent:last-child .mcnTextContent{
			padding-top:18px !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnImageCardBottomImageContent{
			padding-bottom:9px !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnImageGroupBlockInner{
			padding-top:0 !important;
			padding-bottom:0 !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnImageGroupBlockOuter{
			padding-top:9px !important;
			padding-bottom:9px !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnTextContent,.mcnBoxedTextContentColumn{
			padding-right:18px !important;
			padding-left:18px !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnImageCardLeftImageContent,.mcnImageCardRightImageContent{
			padding-right:18px !important;
			padding-bottom:0 !important;
			padding-left:18px !important;
		}

}	@media only screen and (max-width: 480px){
		.mcpreview-image-uploader{
			display:none !important;
			width:100% !important;
		}

}	@media only screen and (max-width: 480px){
	h1{
			font-size:30px !important;
			line-height:125% !important;
		}

}	@media only screen and (max-width: 480px){
	h2{
			font-size:26px !important;
			line-height:125% !important;
		}

}	@media only screen and (max-width: 480px){
	
		h3{
			font-size:20px !important;
			line-height:150% !important;
		}

}	@media only screen and (max-width: 480px){
	
		h4{
			font-size:18px !important;
			line-height:150% !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnBoxedTextContentContainer .mcnTextContent,.mcnBoxedTextContentContainer .mcnTextContent p{
			font-size:14px !important;
			line-height:150% !important;
		}

}	@media only screen and (max-width: 480px){	
		.headerContainer .mcnTextContent,.headerContainer .mcnTextContent p{
			font-size:16px !important;
			line-height:150% !important;
		}

}	@media only screen and (max-width: 480px){
	
		.bodyContainer .mcnTextContent,.bodyContainer .mcnTextContent p{
			font-size:16px !important;
			line-height:150% !important;
		}

}	@media only screen and (max-width: 480px){
	
		.footerContainer .mcnTextContent,.footerContainer .mcnTextContent p{
			font-size:14px !important;
			line-height:150% !important;
		}

} </style></head>
    <body>     
        <center>
            <table align="center" border="0" cellpadding="0" cellspacing="0" height="100%" width="100%" id="bodyTable">
                <tr>
                    <td align="center" valign="top" id="bodyCell">
                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                            <tr>
                                <td align="center" valign="top" id="templateHeader" data-template-container>
                                <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" class="templateContainer">
                                        <tr>
                                            <td valign="top" class="headerContainer"><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnImageBlock" style="min-width:100%;">
    <tbody class="mcnImageBlockOuter">
            <tr>
                <td valign="top" style="padding:9px" class="mcnImageBlockInner">
                    <table align="left" width="100%" border="0" cellpadding="0" cellspacing="0" class="mcnImageContentContainer" style="min-width:100%;">
                        <tbody><tr>
                       <td class="mcnImageContent" valign="top" style="padding-right: 9px; padding-left: 9px; padding-top: 0; padding-bottom: 0; text-align:center;">
                                        <img align="center" alt="" src="https://mcusercontent.com/2b23553d574f696e4010c4e0d/images/4aa2c778-4629-7ee8-e723-895c00cd686d.png" width="564" style="max-width: 1118px; padding-bottom: 0px; vertical-align: bottom; display: inline !important; border-radius: 9%;" class="mcnImage">
                            </td>
                        </tr>
                    </tbody></table>
                </td>
            </tr>
    </tbody>
</table></td>
                                        </tr>
                                    </table>                                 
                                </td>
                            </tr>
                            <tr>
                                <td align="center" valign="top" id="templateBody" data-template-container>
                                    <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" class="templateContainer">
                                        <tr>
                                            <td valign="top" class="bodyContainer"><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnTextBlock" style="min-width:100%;">
    <tbody class="mcnTextBlockOuter">
        <tr>
            <td valign="top" class="mcnTextBlockInner" style="padding-top:9px;">
              	 <table align="left" border="0" cellpadding="0" cellspacing="0" style="max-width:100%; min-width:100%;" width="100%" class="mcnTextContentContainer">
                    <tbody><tr>                        
                        <td valign="top" class="mcnTextContent" style="padding-top:0; padding-right:18px; padding-bottom:9px; padding-left:18px;"                       
                            <p><strong>Dear '.$user->first.'</strong>,</p>
<p>We are pleased to inform you that your recent Early COD request has been <strong>accepted </strong>by our accounts department. Thank you for choosing our Early COD service for your convenience.</p>
<p>Here are the details of the delivery options available to you, along with the corresponding transaction charges:</p>
<p>1. <strong style="color:#675afe">Delivered + 1 Day:</strong> Your COD amount will be delivered to you within <strong>1 day</strong> from the date of delivery, and a minimal transaction charge of <strong>1.5% of the COD amount</strong> will apply.</p>

<p>2. <strong style="color:#675afe">Delivered + 2 Days</strong>: Your COD amount &nbsp;will be delivered to you within <strong>2 days</strong> from the date of delivery, and a minimal transaction charge of <strong>1% of the COD amount</strong> will apply.</p>

<p>3. <strong style="color:#675afe">Delivered + 3 Days:</strong> Your COD amount will be delivered to you within <strong>3 days</strong> from the date of shipment, and a minimal transaction charge of <strong>0.75% of the COD amount</strong> will apply.</p>

<p>4. <strong style="color:#675afe">On Friday:</strong> Your COD amount will be <strong>delivered on a Friday</strong>, there will be no transaction charge <strong>(0%) on the COD amount</strong>.</p>
<p><em>Your COD will be delivered on your requested day and charge respectively.</em></p>
<p>If you have any questions or need further assistance regarding your COD, please do not hesitate to reach out to our customer support team at <strong>'.$this->wconfig->email.'</strong> or &nbsp;<strong>+91 '.$this->wconfig->phone.'</strong>.</p>

<p>Regards,</p>
<p>Team '.$this->wconfig->company.'</p>

                        </td>
                    </tr>
                </tbody></table>
            </td>
        </tr>
    </tbody>
</table><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnButtonBlock" style="min-width:100%;">
    <tbody class="mcnButtonBlockOuter">
        <tr>
            <td style="padding-top:0; padding-right:18px; padding-bottom:18px; padding-left:18px;" valign="top" align="center" class="mcnButtonBlockInner">
                <table border="0" cellpadding="0" cellspacing="0" class="mcnButtonContentContainer" style="border-collapse: separate !important;border-radius: 12px;background-color: #675AFE;">
                    <tbody>
                        <tr>
                            <td align="center" valign="middle" class="mcnButtonContent" style="font-family: Helvetica; font-size: 18px; padding: 18px;">
                                <a class="mcnButton " title="Contact Us" href="'.$this->wconfig->website.'" target="_blank" style="font-weight: bold;letter-spacing: -0.5px;line-height: 100%;text-align: center;text-decoration: none;color: #FFFFFF;">Contact Us</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </tbody>
</table><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnDividerBlock" style="min-width:100%;">
    <tbody class="mcnDividerBlockOuter">
        <tr>
            <td class="mcnDividerBlockInner" style="min-width:100%; padding:18px;">
                <table class="mcnDividerContent" border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width:100%;">
                    <tbody><tr>
                        <td>
                            <span></span>
                        </td>
                    </tr>
                </tbody></table>
            </td>
        </tr>
    </tbody>
</table></td>   </tr>
                                    </table>                                    
                                </td>
                            </tr>
                            <tr>
                                <td align="center" valign="top" id="templateFooter" data-template-container>
                                   <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" class="templateContainer">
                                        <tr>
                                            <td valign="top" class="footerContainer">
                                            <table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnDividerBlock" style="min-width:100%;">
    <tbody class="mcnDividerBlockOuter">
        <tr>
            <td class="mcnDividerBlockInner" style="min-width:100%; padding:18px;">
                <table class="mcnDividerContent" border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%;border-top: 2px solid #505050;">
                    <tbody><tr>
                        <td>
                            <span></span>
                        </td>
                    </tr>
                </tbody></table>

            </td>
        </tr>
    </tbody>
</table><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnTextBlock" style="min-width:100%;">
    <tbody class="mcnTextBlockOuter">
        <tr>
            <td valign="top" class="mcnTextBlockInner" style="padding-top:9px;">
           
                <table align="left" border="0" cellpadding="0" cellspacing="0" style="max-width:100%; min-width:100%;" width="100%" class="mcnTextContentContainer">
                    <tbody><tr>
                        
                        <td valign="top" class="mcnTextContent" style="padding-top:0; padding-right:18px; padding-bottom:9px; padding-left:18px;">
                        
                            <em>Copyright © '.date('Y').', '.$this->wconfig->company.', All rights reserved.</em><br>
<br>
<strong>Our mailing address is:</strong><br>
'.$this->wconfig->email.'<br>
                        </td>
                    </tr>
                </tbody></table>
				
            </td>
        </tr>
    </tbody>
</table></td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </center>
		</body>
</html>';               
        }
        else {
            $subject = 'Your Early COD Request has been Rejected';
            $htmlContent='<!doctype html>
            <html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
         <head>       
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Rejected</title>        
        <style type="text/css">
		p{
			margin:10px 0;
			padding:0;
		}
		table{
			border-collapse:collapse;
		}
		h1,h2,h3,h4,h5,h6{
			display:block;
			margin:0;
			padding:0;
		}
		img,a img{
			border:0;
			height:auto;
			outline:none;
			text-decoration:none;
		}
		body,#bodyTable,#bodyCell{
			height:100%;
			margin:0;
			padding:0;
			width:100%;
		}
		.mcnPreviewText{
			display:none !important;
		}
		#outlook a{
			padding:0;
		}
		img{
			-ms-interpolation-mode:bicubic;
		}
		table{
			mso-table-lspace:0pt;
			mso-table-rspace:0pt;
		}
		.ReadMsgBody{
			width:100%;
		}
		.ExternalClass{
			width:100%;
		}
		p,a,li,td,blockquote{
			mso-line-height-rule:exactly;
		}
		a[href^=tel],a[href^=sms]{
			color:inherit;
			cursor:default;
			text-decoration:none;
		}
		p,a,li,td,body,table,blockquote{
			-ms-text-size-adjust:100%;
			-webkit-text-size-adjust:100%;
		}
		.ExternalClass,.ExternalClass p,.ExternalClass td,.ExternalClass div,.ExternalClass span,.ExternalClass font{
			line-height:100%;
		}
		a[x-apple-data-detectors]{
			color:inherit !important;
			text-decoration:none !important;
			font-size:inherit !important;
			font-family:inherit !important;
			font-weight:inherit !important;
			line-height:inherit !important;
		}
		.templateContainer{
			max-width:600px !important;
		}
		a.mcnButton{
			display:block;
		}
		.mcnImage,.mcnRetinaImage{
			vertical-align:bottom;
		}
		.mcnTextContent{
			word-break:break-word;
		}
		.mcnTextContent img{
			height:auto !important;
		}
		.mcnDividerBlock{
			table-layout:fixed !important;
		}
	       h1{
			color:#222222;
			font-family:Helvetica;
			font-size:40px;
			font-style:normal;
			font-weight:bold;
			line-height:150%;
			letter-spacing:normal;
			text-align:center;
		}h2{
			color:#222222;
			font-family:Helvetica;
			font-size:34px;
			font-style:normal;
			font-weight:bold;
			line-height:150%;
			letter-spacing:normal;
			text-align:left;
		}h3{
			color:#444444;
			font-family:Helvetica;
			font-size:22px;
			font-style:normal;
			font-weight:bold;
			line-height:150%;
			letter-spacing:normal;
			text-align:left;
		}h4{
			color:#949494;
			font-family:Georgia;
			font-size:20px;
			font-style:italic;
			font-weight:normal;
			line-height:125%;
			letter-spacing:normal;
			text-align:left;
		}#templateHeader{
			background-color:#F7F7F7;
			background-image:none;
			background-repeat:no-repeat;
			background-position:center;
			background-size:cover;
			border-top:0;
			border-bottom:0;
			padding-top:5px;
			padding-bottom:5px;
		}.headerContainer{
			background-color:transparent;
			background-image:none;
			background-repeat:no-repeat;
			background-position:center;
			background-size:cover;
			border-top:0;
			border-bottom:0;
			padding-top:0;
			padding-bottom:0;
		}.headerContainer .mcnTextContent,.headerContainer .mcnTextContent p{
			color:#757575;
			font-family:Helvetica;
			font-size:16px;
			line-height:150%;
			text-align:left;
		}.headerContainer .mcnTextContent a,.headerContainer .mcnTextContent p a{
			color:#007C89;
			font-weight:normal;
			text-decoration:underline;
		}	#templateBody{
			background-color:#FFFFFF;
			background-image:none;
			background-repeat:no-repeat;
			background-position:center;
			background-size:cover;
			border-top:0;
			border-bottom:0;
			padding-top:36px;
			padding-bottom:45px;
		}.bodyContainer{
			background-color:transparent;
			background-image:none;
			background-repeat:no-repeat;
			background-position:center;
			background-size:cover;
			border-top:0;
			border-bottom:0;
			padding-top:0;
			padding-bottom:0;
		}.bodyContainer .mcnTextContent,.bodyContainer .mcnTextContent p{
			color:#757575;
			font-family:Helvetica;
			font-size:16px;
			line-height:150%;
			text-align:left;
		}.bodyContainer .mcnTextContent a,.bodyContainer .mcnTextContent p a{
			color:#007C89;
			font-weight:normal;
			text-decoration:underline;
		}#templateFooter{
			background-color:#333333;
			background-image:none;
			background-repeat:no-repeat;
			background-position:center;
			background-size:cover;
			border-top:0;
			border-bottom:0;
			padding-top:45px;
			padding-bottom:63px;
		}.footerContainer{
			background-color:transparent;
			background-image:none;
			background-repeat:no-repeat;
			background-position:center;
			background-size:cover;
			border-top:0;
			border-bottom:0;
			padding-top:0;
			padding-bottom:0;
		}.footerContainer .mcnTextContent,.footerContainer .mcnTextContent p{
			color:#FFFFFF;
			font-family:Helvetica;
			font-size:12px;
			line-height:150%;
			text-align:center;
		}.footerContainer .mcnTextContent a,.footerContainer .mcnTextContent p a{
			color:#FFFFFF;
			font-weight:normal;
			text-decoration:underline;
		}
	@media only screen and (min-width:768px){
		.templateContainer{
			width:600px !important;
		}

}	@media only screen and (max-width: 480px){
		body,table,td,p,a,li,blockquote{
			-webkit-text-size-adjust:none !important;
		}

}	@media only screen and (max-width: 480px){
		body{
			width:100% !important;
			min-width:100% !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnRetinaImage{
			max-width:100% !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnImage{
			width:100% !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnCartContainer,.mcnCaptionTopContent,.mcnRecContentContainer,.mcnCaptionBottomContent,.mcnTextContentContainer,.mcnBoxedTextContentContainer,.mcnImageGroupContentContainer,.mcnCaptionLeftTextContentContainer,.mcnCaptionRightTextContentContainer,.mcnCaptionLeftImageContentContainer,.mcnCaptionRightImageContentContainer,.mcnImageCardLeftTextContentContainer,.mcnImageCardRightTextContentContainer,.mcnImageCardLeftImageContentContainer,.mcnImageCardRightImageContentContainer{
			max-width:100% !important;
			width:100% !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnBoxedTextContentContainer{
			min-width:100% !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnImageGroupContent{
			padding:9px !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnCaptionLeftContentOuter .mcnTextContent,.mcnCaptionRightContentOuter .mcnTextContent{
			padding-top:9px !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnImageCardTopImageContent,.mcnCaptionBottomContent:last-child .mcnCaptionBottomImageContent,.mcnCaptionBlockInner .mcnCaptionTopContent:last-child .mcnTextContent{
			padding-top:18px !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnImageCardBottomImageContent{
			padding-bottom:9px !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnImageGroupBlockInner{
			padding-top:0 !important;
			padding-bottom:0 !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnImageGroupBlockOuter{
			padding-top:9px !important;
			padding-bottom:9px !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnTextContent,.mcnBoxedTextContentColumn{
			padding-right:18px !important;
			padding-left:18px !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnImageCardLeftImageContent,.mcnImageCardRightImageContent{
			padding-right:18px !important;
			padding-bottom:0 !important;
			padding-left:18px !important;
		}

}	@media only screen and (max-width: 480px){
		.mcpreview-image-uploader{
			display:none !important;
			width:100% !important;
		}

}	@media only screen and (max-width: 480px){
	h1{
			font-size:30px !important;
			line-height:125% !important;
		}

}	@media only screen and (max-width: 480px){
		h2{
			font-size:26px !important;
			line-height:125% !important;
		}

}	@media only screen and (max-width: 480px){
		h3{
			font-size:20px !important;
			line-height:150% !important;
		}

}	@media only screen and (max-width: 480px){
		h4{
			font-size:18px !important;
			line-height:150% !important;
		}

}	@media only screen and (max-width: 480px){
		.mcnBoxedTextContentContainer .mcnTextContent,.mcnBoxedTextContentContainer .mcnTextContent p{
			font-size:14px !important;
			line-height:150% !important;
		}

}	@media only screen and (max-width: 480px){
		.headerContainer .mcnTextContent,.headerContainer .mcnTextContent p{
			font-size:16px !important;
			line-height:150% !important;
		}

}	@media only screen and (max-width: 480px){
		.bodyContainer .mcnTextContent,.bodyContainer .mcnTextContent p{
			font-size:16px !important;
			line-height:150% !important;
		}

}	@media only screen and (max-width: 480px){
		.footerContainer .mcnTextContent,.footerContainer .mcnTextContent p{
			font-size:14px !important;
			line-height:150% !important;
		}

} </style></head>
    <body>
        <center>
            <table align="center" border="0" cellpadding="0" cellspacing="0" height="100%" width="100%" id="bodyTable">
                <tr>
                    <td align="center" valign="top" id="bodyCell">
                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                            <tr>
                                <td align="center" valign="top" id="templateHeader" data-template-container>
                                    <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" class="templateContainer">
                                        <tr>
                                            <td valign="top" class="headerContainer"><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnImageBlock" style="min-width:100%;">
    <tbody class="mcnImageBlockOuter">
            <tr>
                <td valign="top" style="padding:9px" class="mcnImageBlockInner">
                    <table align="left" width="100%" border="0" cellpadding="0" cellspacing="0" class="mcnImageContentContainer" style="min-width:100%;">
                        <tbody><tr>
                        <td class="mcnImageContent" valign="top" style="padding-right: 9px; padding-left: 9px; padding-top: 0; padding-bottom: 0; text-align:center;">
                                        <img align="center" alt="" src="https://mcusercontent.com/2b23553d574f696e4010c4e0d/images/3dca882c-c53b-b289-586b-1e888cd3a583.png" width="564" style="max-width: 1118px; padding-bottom: 0px; vertical-align: bottom; display: inline !important; border-radius: 9%;" class="mcnImage">
                            </td>
                        </tr>
                    </tbody></table>
                </td>
            </tr>
    </tbody>
</table></td>                           </tr>
                                    </table>                                
                                </td>
                            </tr>
                            <tr>
                                <td align="center" valign="top" id="templateBody" data-template-container>
                                    <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" class="templateContainer">
                                        <tr>
                                            <td valign="top" class="bodyContainer"><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnTextBlock" style="min-width:100%;">
    <tbody class="mcnTextBlockOuter">
        <tr>
            <td valign="top" class="mcnTextBlockInner" style="padding-top:9px;">
              <table align="left" border="0" cellpadding="0" cellspacing="0" style="max-width:100%; min-width:100%;" width="100%" class="mcnTextContentContainer">
                    <tbody><tr>                        
                        <td valign="top" class="mcnTextContent" style="padding-top:0; padding-right:18px; padding-bottom:9px; padding-left:18px;">
                         <p>Dear '.$user->first.',</p>
<p>We trust this message finds you well. We regret to inform you that after careful consideration, our accounts department has had to reject your recent Early COD Request. We understand your interest in using our COD service, and we apologize for any inconvenience this may cause.</p>

<p>The decision to decline your Early COD request was made due to the following reasons:</p>

<p><b>'.$remark.'</b></p>
<p>We sincerely apologize for any inconvenience this may have caused. We value your patronage and are committed to providing you with the best possible service.</p>

<p>If you have any questions regarding the rejection of your COD request or if there are any specific concerns you would like to address, please feel free to reach out to our customer support team at <strong>'.$this->wconfig->email.'</strong> or &nbsp;<strong>+91 '.$this->wconfig->phone.'</strong>.</p>
<p>Regards,</p>
<p>Team '.$this->wconfig->company.'</p>
                        </td>
                    </tr>
                </tbody></table>			
            </td>
        </tr>
    </tbody>
</table><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnButtonBlock" style="min-width:100%;">
    <tbody class="mcnButtonBlockOuter">
        <tr>
            <td style="padding-top:0; padding-right:18px; padding-bottom:18px; padding-left:18px;" valign="top" align="center" class="mcnButtonBlockInner">
                <table border="0" cellpadding="0" cellspacing="0" class="mcnButtonContentContainer" style="border-collapse: separate !important;border-radius: 12px;background-color: #675AFE;">
                    <tbody>
                        <tr>
                            <td align="center" valign="middle" class="mcnButtonContent" style="font-family: Helvetica; font-size: 18px; padding: 18px;">
                                <a class="mcnButton " title="Contact Us" href="'.$this->wconfig->website.' target="_blank" style="font-weight: bold;letter-spacing: -0.5px;line-height: 100%;text-align: center;text-decoration: none;color: #FFFFFF;">Contact Us</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </tbody>
</table><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnDividerBlock" style="min-width:100%;">
    <tbody class="mcnDividerBlockOuter">
        <tr>
            <td class="mcnDividerBlockInner" style="min-width:100%; padding:18px;">
                <table class="mcnDividerContent" border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width:100%;">
                    <tbody><tr>
                        <td>
                            <span></span>
                        </td>
                    </tr>
                </tbody></table>
            </td>
        </tr>
    </tbody>
</table></td>                           </tr>
                                    </table>
                                       </td>
                            </tr>
                            <tr>
                                <td align="center" valign="top" id="templateFooter" data-template-container>
                                    <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" class="templateContainer">
                                        <tr>
                        <td valign="top" class="footerContainer">
                        <table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnDividerBlock" style="min-width:100%;">
    <tbody class="mcnDividerBlockOuter">
        <tr>
            <td class="mcnDividerBlockInner" style="min-width:100%; padding:18px;">
                <table class="mcnDividerContent" border="0" cellpadding="0" cellspacing="0" width="100%" style="min-width: 100%;border-top: 2px solid #505050;">
                    <tbody><tr>
                        <td>
                            <span></span>
                        </td>
                    </tr>
                </tbody></table>      </td>
        </tr>
    </tbody>
</table><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnTextBlock" style="min-width:100%;">
    <tbody class="mcnTextBlockOuter">
        <tr>
            <td valign="top" class="mcnTextBlockInner" style="padding-top:9px;">
             
                <table align="left" border="0" cellpadding="0" cellspacing="0" style="max-width:100%; min-width:100%;" width="100%" class="mcnTextContentContainer">
                    <tbody><tr>
                        
                        <td valign="top" class="mcnTextContent" style="padding-top:0; padding-right:18px; padding-bottom:9px; padding-left:18px;">
                        
                            <em>Copyright © '.date('Y').', '.$this->wconfig->comapny.', All rights reserved.</em><br>
<br>
<strong>Our mailing address is:</strong><br>'.$this->wconfig->email.'<br>
                        </td>
                    </tr>
                </tbody></table>
				
            </td>
        </tr>
    </tbody>
</table></td>
                                        </tr>
                                    </table>
                                  
                                </td>
                            </tr>
                        </table>
                                           </td>
                </tr>
            </table>
        </center></body>
</html>
';
        }
        $this->email->to($user->email);
        $this->email->from($this->wconfig->email,$this->wconfig->company);
        $this->email->subject($subject);
        $this->email->message($htmlContent); 
        echo $msg = 'Successfully '.$status.'ed Request !';
        $this->supportmodel->delete('cod_request',$id); 
    }
    
    public function cod_lrs(){ 
        if(!in_array("View Remittance", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'Early COD Lrs']);
        $date2= date('d-m-Y', strtotime('-1 days'));
        $date1 = date('d-m-Y', strtotime('-4 days'));
        $condition = "kyc='1' and cod_plan!='Weekly'";
        $data = $this->supportmodel->select_rows('registration','id,','asc' ,$condition);  
        $key['order'] = [];
        foreach ($data as $data){
            $login_id= $data->id; 
            $condition2 = "login_id=".$login_id." and awb_status='Delivered' and d_mode='CoD' and topay!='Yes'  and  STR_TO_DATE(statusDate, '%d-%m-%Y') between  STR_TO_DATE('".$date1."', '%d-%m-%Y') and STR_TO_DATE('".$date2."', '%d-%m-%Y')"; 
            $b2b = $this->supportmodel->select_rows('order_waybills','lrnum,amount,statusDate,ftopay,date,login_id','ASC',$condition2); 
            foreach($b2b as $b2b){
                if($b2b->ftopay=='Yes'){$table='remittance_franchise'; $mode='franchise';}else {$table='remittance'; $mode='COD';}
                $num1 = $this->supportmodel->getRows($table,"waybill like '%".$b2b->lrnum."%'");
                if($num1==0){ 
                    $item = array("date" => date('d M, Y',strtotime($b2b->date)), "waybill" => $b2b->lrnum, "ddate" => date('d M, Y',strtotime($b2b->statusDate)),"login_id" => $b2b->login_id, "mode" => $mode);
                    array_push($key['order'], $item); 
                }
            }
        }
         $key['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,first,last',$id);
           if(!empty($regis)){ $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last;}
           else {$created_by = $id;}
           return  $created_by;
        };        
        $this->load->view('admin/cod_lrs',$key);
        $this->load->view('admin/footer');
    }
    
     /////-------------------- cod Reconcilliation -----------------///
    
    public function reconciliation($count=0){ 
        if($count==='all'){$count=0; $this->session->unset_userdata('apply');} 
        $this->load->view('admin/header',['page_title'=>'COD Reconciliation For B2B']);
        $config = array();
        $config["base_url"] = base_url()."admin/remittance/reconciliation";      
        $condition = "1=1";   
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
            $this->session->set_userdata('apply','apply');            
            //-----status --------///
             if(!empty($this->input->post('status'))){$status = $this->input->post('status'); $this->session->set_userdata('status',$status);}
             else { $status= $this->session->userdata('status');} 
            if(!empty($status) && $status!='All'){$condition.= " and status='".$status."'";}
            
            //-----lr --------///
             if(!empty($this->input->post('waybill'))){$waybill = $this->input->post('waybill'); $condition.= " and lr like '%".$waybill."%'";}
        }
        else {
            $this->session->unset_userdata('status');
            $this->session->unset_userdata('waybill');
        }   
         
        $config["total_rows"] = $this->supportmodel->getRows('cod',$condition);
        $config["per_page"] = 20;
        $config["uri_segment"] = 4;  
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['arr'] = $this->supportmodel->show_limit_col('cod','*',$config["per_page"], $page,'DESC',$condition);   
         $data['condition'] = $condition;
        $data['info']= function($lr){
            return  $this->supportmodel->search_col('order_waybills','panel,amount,topay,ftopay,profit',array('lrnum'=>$lr));
        };
        $this->load->view('admin/cod_reconciliation',$data);
        $this->load->view('admin/footer');
    }
    
    public function remitted_cod() {        
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $rowCount =0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                    $lr = $row[0];
                    $order = $this->supportmodel->search_col('order_waybills','login_id,topay',array('lrnum'=>$lr));
                    if($order){
                       $condition  = "login_id='".$order->login_id."' and waybill like '%".$lr."%'";
                       $count1 =  $this->supportmodel->getRows('remittance_franchise',$condition);
                       $count2 =  $this->supportmodel->getRows('remittance',$condition);
                      
                         $num =  $this->supportmodel->getRows('cod',array('lr'=>$lr));  
                         if($num){
                            $res =  $this->supportmodel->search_col('cod','status',array('lr'=>$lr));
                            if($res->status=='Received'){
                                if($order->topay=='Yes'){$this->supportmodel->update_condition('cod',array('status'=>'Both'),array('lr'=>$lr)); }
                                else { $this->supportmodel->delete_condition('cod',array('lr'=>$lr)); }
                            }
                         }
                         else{
                            if($count1==0 && $count2==0){ $this->supportmodel->insert('cod',array('lr'=>$lr,'status'=>'Remitted','date'=>date('Y-m-d')));}
                         }
                    } 
                    $successMsg = 'File imported successfully. Total Rows ('.$rowCount.')';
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
        return redirect('admin/remittance/reconciliation');
    }  
    
    public function received_cod() {        
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $rowCount =0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                    $lr = $row[0];
                    $order = $this->supportmodel->search_col('order_waybills','login_id,topay',array('lrnum'=>$lr));
                    if($order){
                       $condition  = "login_id='".$order->login_id."' and waybill like '%".$lr."%'";
                       $count1 =  $this->supportmodel->getRows('remittance_franchise',$condition);
                       $count2 =  $this->supportmodel->getRows('remittance',$condition);
                       
                         $num =  $this->supportmodel->getRows('cod',array('lr'=>$lr));  
                         if($num){
                            $res =  $this->supportmodel->search_col('cod','status',array('lr'=>$lr));
                            if($res->status=='Remitted'){
                               if($order->topay=='Yes'){$this->supportmodel->update_condition('cod',array('status'=>'Both'),array('lr'=>$lr)); }
                                else {  $this->supportmodel->delete_condition('cod',array('lr'=>$lr)); }
                            }
                         }
                         else{
                            if($count1==0 && $count2==0){ 
                               $this->supportmodel->insert('cod',array('lr'=>$lr,'status'=>'Received','date'=>date('Y-m-d')));
                            }
                         }                                         
                      
                    } 
                    $successMsg = 'File imported successfully. Total Rows ('.$rowCount.')';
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
        return redirect('admin/remittance/reconciliation');
    } 
    
    public function recon_report(){
        $condition = $this->input->post('condition');
         $cod = $this->supportmodel->show_condition('cod','ASC',$condition);
         echo '<table class="table table-bordered" id="report"> <tr>
                      <th> LR No</th> 
                          <th> Mode</th> 
                          <th>COD Amount</th>  
                          <th>Payable</th>
                          <th>Panel</th>
                          <th>Status</th>
                          <th>Date</th>
                    </tr>'; 
        
        foreach ($cod as $cod){
             $order = $this->supportmodel->search_col('order_waybills','panel,amount,topay,ftopay,profit',array('lrnum'=>$cod->lr));
             if($order->topay=='Yes'){$mode = 'Topay'; $pay=0;}
             else if($order->ftopay=='Yes'){ $mode ='Franchise Topay'; $pay=$order->profit;}
             else {$mode ='COD'; $pay=$order->amount;}
         echo '<tr>
                    <td>'.$cod->lr.'</td> 
                    <td>'.$mode.'</td>
                    <td>'.$order->amount.'</td>
                    <td>'.$pay.'</td>    
                    <td>'.$order->panel.'</td>
                    <td>'.$cod->status.'</td>
                    <td>'.$cod->date.'</td>
                </tr>  ';
        }
         echo '</table>';
        $this->csv();       
   } 
}