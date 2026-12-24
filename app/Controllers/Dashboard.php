<?php include("Secure.php");
class Dashboard extends Secure{
    function __construct() {
        parent::__construct();  
            $this->accesstoken= $this->wconfig->kyc;
    }
    public function index(){   
        if(!empty($this->session->userdata('new'))){ $ss='22'; }
        else{
            $this->session->unset_userdata('new');
            $this->session->set_userdata('new','new'); 
            $date = date('Y-m-d', strtotime($this->user->date));
            $due= (strtotime(date('Y-m-d'))-strtotime($date))/60/60/24; 
            $num = $this->supportmodel->getRows('buy_plan',array('login_id'=>$this->session->userdata('login_id'),'status'=>'Active'));
            if($this->wallet<0){$ss='wallet';} else if($due<5){$ss='new';}else if(empty ($this->user->gst)){$ss='gst3';}  else if($num=0){$ss='plan';}  else {$ss='ddddd';}     
        } 
        
       
        $this->upper('Dashboard'); 
        $this->job_process();
        if($this->user->status==0 ){ return redirect('dashboard/profile');}
        
        $data['ss'] = $ss;
        $data['customer']= function($id){
           $p = $this->supportmodel->find_col('address','name,city,state',$id);
           return $p->name.'<br> '.$p->city.','.$p->state;
        };
        $data['point'] = function($id){
           $k = $this->supportmodel->find_col('pickup','address,city',$id);
           return $k->address.', '.$k->city; 
        };
            $data['zone']= function($id){
             return 0;
        };
        // $data['zone']= function($id){
        //      $p = $this->supportmodel->find_col('address','state',$id);
        //       $zone1 = $this->supportmodel->search_col('sales_pincode','sale_zone',array('state'=>$p->state));
        //      if($zone1){ return $zone1->sale_zone;} else { return $id; }
        // };
        $data['divisor'] = function($panel){
           return $this->divisor($panel,$this->session->userdata('login_id'));
        };
        $data['orders'] = $this->supportmodel->show_limit_col('order_waybills','id,lrnum,customer_id,date,awb_status',4,0,'DESC',array('login_id'=>$this->session->userdata('login_id'),'status'=>'Complete','awb_status!='=>'Not Picked'));
        $data['b2corders'] = $this->supportmodel->show_limit_col('b2c_waybills','id,waybill,name,city,state,status,date',4,0,'DESC',array('login_id'=>$this->session->userdata('login_id'),'status!='=>'Not Picked'));
        
        $data['pickup'] = $this->supportmodel->select_rows('pickup_request','pickup_id,package_count,pickup_location,pickup_point','DESC',array('login_id'=>$this->session->userdata('login_id'),'pickup_date'=>date('Y-m-d')));
        
        $m=date('m');
        $order_date1 = date('Y').'-'.$m.'-01';  $order_date2 = date('Y').'-'.$m.'-31'; 
        $con= "login_id='".$this->session->userdata('login_id')."' and awb_status!='Not Picked' and date between  '".$order_date1."' and '".$order_date2."' and status='Complete'"; 
        $data['package'] = $this->supportmodel->select_rows('order_waybills','id,cweight,panel,weight,customer_id','DESC',$con);
      
        $data['b2b'] = function($con){
           $condition = "login_id='".$this->session->userdata('login_id')."' and awb_status!='Not Picked' and status='Complete' and ".$con;
           return $this->supportmodel->getRows('order_waybills',$condition);
        };
        $data['b2c'] = function($con){
           $condition = "login_id='".$this->session->userdata('login_id')."' and status!='Not Picked' and ".$con;
           return $this->supportmodel->getRows('b2c_waybills',$condition);
        };        
        
        $data['not_picked'] = $this->supportmodel->getRows('order_waybills',array('login_id'=> $this->session->userdata('login_id'),'awb_status'=>'Not Picked')) + $this->supportmodel->getRows('b2c_waybills',array('login_id'=> $this->session->userdata('login_id'),'status'=>'Not Picked'));
       
        $ldate = date('Y-m-d', strtotime('previous Thursday')); 
        $data['last_remittance'] =0;
        $l1 = $this->supportmodel->search_col('remittance','amount',array('login_id'=>$this->session->userdata('login_id'),'due_date'=>$ldate));
        if($l1){$data['last_remittance']= $l1->amount;}
        
        $start = date('Y-m-d',strtotime("-30 days")); $end = date('Y-m-d',strtotime("-1 days"));
        $start_date = date('d-m-Y',strtotime($start));     $end_date = date('d-m-Y',strtotime($end)); 
        $con3= "login_id=".$this->session->userdata('login_id')." and status='Delivered' and payment_mode='COD' and topay!='Yes' and STR_TO_DATE(statusDate, '%d-%m-%Y') between  STR_TO_DATE('".$start_date."', '%d-%m-%Y') and STR_TO_DATE('".$end_date."', '%d-%m-%Y')";  
        $b2c = $this->supportmodel->select_rows('b2c_waybills','waybill,profit,cod_amount,ftopay','Asc',$con3);
        $upcod=0;
        foreach ($b2c as $b2c){ 
           $dnum=   $this->supportmodel->getRows('remittance',"waybill like '%".$b2c->waybill."%'"); 
           if($dnum==0){ $upcod = $upcod +$b2c->cod_amount;  } 
        }
        $condition1= "login_id=".$this->session->userdata('login_id')." and awb_status='Delivered' and d_mode='CoD' and topay!='Yes' and STR_TO_DATE(statusDate, '%d-%m-%Y') between  STR_TO_DATE('".$start_date."', '%d-%m-%Y') and STR_TO_DATE('".$end_date."', '%d-%m-%Y')";  
        $b2b = $this->supportmodel->select_rows('order_waybills','lrnum,profit,amount,ftopay','Asc',$condition1);
        foreach ($b2b as $b2b){ 
           $dnum1 =   $this->supportmodel->getRows('remittance',"waybill like '%".$b2b->lrnum."%'"); 
           if($dnum1==0){ $upcod = $upcod +$b2b->amount; } 
        }
        $data['partner']= function($panel){
            $m=date('m'); 
            $order_date1 = date('Y').'-'.$m.'-01';  $order_date2 = date('Y').'-'.$m.'-31'; 
            $con= "login_id='".$this->session->userdata('login_id')."' and date between  '".$order_date1."' and '".$order_date2."' and status='Complete' and awb_status!='Not Picked'"; 
            if($panel=='delhivery'){ $con.=" and panel IN ('Delhivery Lite','Delhivery Cargo','Delhivery Dense')";}
            else { $con.=" and panel like '%".$panel."%'";}
            return $this->supportmodel->invoice('order_waybills','cweight',$con);
        };
        $data['ship']= function($panel){
            $m=date('m'); 
            $order_date1 = date('Y').'-'.$m.'-01';  $order_date2 = date('Y').'-'.$m.'-31'; 
            $con= "login_id='".$this->session->userdata('login_id')."' and status!='Not Picked' and date between  '".$order_date1."' and '".$order_date2."' and ship_with IN (".$panel.")"; 
            return $this->supportmodel->invoice('b2c_waybills','charged_weight',$con);
        };
        $data['revenue']= function($table,$col,$con){
              $condition = "login_id='".$this->session->userdata('login_id')."' and ".$con;
            return $this->supportmodel->invoice($table,$col,$condition);
        };
         $data['ndr']= function($con){
            $condition = "login_id='".$this->session->userdata('login_id')."' and ".$con;
           return $this->supportmodel->getRows('ndr',$condition);
        };
        $data['upcod'] = $upcod;  
         $data['pplan']= function($plan){
          return  $this->supportmodel->search_col('plan','monthly',array('title'=>$plan))->monthly;
        };
        
        
        $this->load->view('dashboard', $data);   
        $this->load->view('footer');  
    }
          
    public function profile(){
        $this->upper('Profile');      
        $data = $this->supportmodel->search('automis',array('login_id'=>$this->session->userdata('login_id')));  
        $state = $this->supportmodel->distinct_rows('state_code','state' , 'Asc');
        $this->load->view('profile', compact('data','state'));  
        $this->load->view('footer');  
    }
    
    public function create_password(){
        $this->upper('Create Password');
        $this->load->view('create_password');  
        $this->load->view('footer');    
    }
    
    public function create_update(){
        $pass = $this->input->post('cpass');
        $password = $this->input->post('password');
         if($pass==$password){
            $this->supportmodel->update('registration',array('password'=>$password,'gpass'=>1), $this->session->userdata('login_id'));
            echo 1;
        }
        else { echo 0; }       
    }
    
    public function change_password(){
        $this->upper('Change Password');
        $this->load->view('change-password');  
        $this->load->view('footer');    
    }
    
    public function password_update(){
        if($this->form_validation->run('user_pass')){
            $username = $this->input->post('username');
            $pass = $this->input->post('pass');
            $password = $this->input->post('password');
            $pass1 = $this->usermodel->password($username);
            if($pass==$pass1){
                $this->usermodel->update_password($password, $this->session->userdata('login_id'));
                $this->session->set_flashdata('error','Successfully Update Password');
                 $this->session->set_flashdata('error_class','alert-success');
                 return redirect('dashboard/change_password');
            }
            else { 
                 $this->session->set_flashdata('error','Current Password is not match');
                 $this->session->set_flashdata('error_class','alert-danger');
                 $this->change_password(); 
            }
        }
        else{  $this->change_password(); }
    }
    
    public function edit_profile(){
        $this->upper('Edit Profile');
        $state = $this->supportmodel->distinct_rows('state_code','state' , 'Asc');
        $this->load->view('edit-profile',compact('state'));  
        $this->load->view('footer');  
    }
    
    public function profile_update(){
        $post= $this->input->post();
        unset($post['submit']); unset($post['tick']);
        unset($post['otp']);
        $upload1=$upload2='';         
        if(!empty($_FILES["image"]["name"])) {        
            $config =['upload_path' => './uploads/profile', 'max_size'=>'100', 'allowed_types' => 'jpg|jpeg|png'];
            $this->load->library('upload', $config);  
            if($this->upload->do_upload('image')){ $data = $this->upload->data();  $post['image']=$data["file_name"];    }
            else {  $upload1.= 'In ID Proof'.$this->upload->display_errors();}
        } 
        if(!empty($_FILES["logo"]["name"])) {
             $config1 =['upload_path' => './uploads/logo', 'max_size'=>'100', 'allowed_types' => 'jpg|jpeg|png'];           
            $this->load->library('upload', $config1);  
             $this->upload->initialize($config1);
            if($this->upload->do_upload('logo')){ $data = $this->upload->data(); $post['logo']=$data["file_name"];}
            else {$upload2.= 'In ID Logo'.$this->upload->display_errors();}
        }       
        
        if(empty($upload1) && empty($upload2)){
          $this->usermodel->profile_update($post); 
         
          $this->session->set_flashdata('error','Successfully Updated');         
          $this->session->set_flashdata('error_class','alert-success');
          return redirect('dashboard/profile');
        }
        else{
          $this->session->set_flashdata('error',$upload1.$upload2);         
          $this->session->set_flashdata('error_class','alert-danger');
          return redirect('dashboard/edit_profile');
        }       
    }
    
    public function bank(){
        $this->upper('Bank Info');  
        $bank = $this->supportmodel->find_col(
            'registration',
            'bank_account_number,bank_ifsc_code',
            $this->session->userdata('login_id')
        );
        $this->load->view('bank', compact('bank'));  
        $this->load->view('footer');  
    }
    public function agreement(){
        $this->upper('Agreement Document');
        $table='matrix';
        $condition ="login_id='".$this->session->userdata('login_id')."' and panel!='Spoton'"; 
        $num = $this->supportmodel->getRows($table,$condition);
        if($num>0){$condition = $condition;}else {$condition ="panel='".$this->user->panel."' and login_id=''";}
        $data['b2b'] = $this->supportmodel->show_condition($table,'ASC',$condition);
       
        $num1 = $this->supportmodel->getRows('matrix_charge',array('login_id'=> $this->session->userdata('login_id'),'partner'=>'Delhivery'));
        if($num1>0){$condition1 ="login_id='".$this->session->userdata('login_id')."'  and partner='Delhivery'";}else {$condition1 ="panel='".$this->user->panel."' and login_id=''";}
        $data['charge'] = $this->supportmodel->search('matrix_charge',$condition1);
        $this->load->view('agreement',$data);  
        $this->load->view('footer');  
    }
    public function add_bank(){
        $this->upper('Bank Info');  
        $this->load->view('add_bank');  
        $this->load->view('footer');  
    }
    public function bank_verify() {
        $acc = $this->input->post('account');   
        $ifsc = $this->input->post('ifsc');   
         if(!empty($acc) && !empty($ifsc)){
            $url ='https://kyc-api.surepass.io/api/v1/bank-verification/';
            $data = array('id_number' => $acc,'ifsc'=>$ifsc,'ifsc_details'=>true );
            $data_json= json_encode($data);
            $output= $this->curl_post($url,$this->accesstoken,$data_json);
          //  print_r($output);
            if($output['success']){
              $a = array('bank'=>$output['data']['ifsc_details']['bank_name'],'holder'=>$output['data']['full_name']);
                echo json_encode($a);
            }
            else { echo 2;}
        }
        else { echo 3;}
    }
    public function bank_update(){
        $post= $this->input->post();
        $post['login_id']= $this->session->userdata('login_id'); 
        unset($post['submit']);
        $config =['upload_path' => './uploads/bank', 'max_size'=>'100', 'allowed_types' => 'jpg|jpeg|png'];
        $this->load->library('upload',$config);
        $upload1='';
        if(!empty($_FILES["cheque"]["name"])) {             
            $this->load->library('upload', $config);  
            if($this->upload->do_upload('cheque')){ $data = $this->upload->data();  $post['cheque']=$data["file_name"]; }
             else {  $upload1= $this->upload->display_errors();}
        } 
        if(empty($upload1)){
          $this->supportmodel->insert('bank',$post); 
          $this->session->set_flashdata('error','Successfully Added');         
          $this->session->set_flashdata('error_class','alert-success'); 
          return redirect('dashboard/bank');
        }
        else {
          $this->session->set_flashdata('error',$upload1);         
          $this->session->set_flashdata('error_class','alert-danger'); 
           $this->upper('Bank Info');  
        $this->load->view('add_bank');  
        $this->load->view('footer');  
        }
    }
    
    public function update_pin(){
        if($this->form_validation->run('cod_pin')){
            $pin = $this->input->post('pin');
            $cpin = $this->input->post('cpin'); 
            if($this->session->userdata('otp')!=$this->input->post('otp')){
                $this->session->set_flashdata('error','Invalid OTP');
                 $this->session->set_flashdata('error_class','alert-danger');
                 $this->setting(); 
            }            
            else if($pin==$cpin){
                $this->session->unset_userdata('otp');
                $this->supportmodel->update('registration',array('cpin'=>$cpin), $this->session->userdata('login_id'));
                $this->session->set_flashdata('error','Successfully Generate Pin');
                $this->session->set_flashdata('error_class','alert-success');
                return redirect('dashboard/setting');
            }
            else { 
                 $this->session->set_flashdata('error','Confirm Pin is not match');
                 $this->session->set_flashdata('error_class','alert-danger');
                 $this->setting(); 
            }
        }
        else{  $this->setting(); }
    }
     public function otp() {
        $contacts  = $this->user->phone;
        $otp =  mt_rand(100000, 999999);
         if(!empty($this->wconfig->sms_key)){ 
          $api_key = $this->wconfig->sms_key;
          $from = $this->wconfig->sms_header;
          $text = 'Welcome to '.$this->wconfig->company.'.  Your verification code is '.$otp;
          $sms_text = urlencode($text);
          $api_url = "http://sms.hitechsms.com/app/smsapi/index.php?key=".$api_key."&campaign=0&routeid=33&type=text&contacts=".$contacts."&senderid=".$from."&msg=".$sms_text."&template_id=1207168777427633100";
          $response = file_get_contents( $api_url);
          $this->session->set_userdata('otp',$otp);
         }
          echo $otp;              
    }
    
    public function setting(){
        $this->upper('Label Setting');
        $this->load->view('label_setting');  
        $this->load->view('footer');    
    }
     public function update_setting(){
        $this->supportmodel->update('registration',array('label'=>$this->input->post('label')), $this->session->userdata('login_id'));
        $this->session->set_flashdata('error','Successfully Update Setting');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('dashboard/setting');
    }
    
    public function logout(){ 
        $id = $this->session->userdata('login_id');
        
        $activityId = $this->session->userdata('login_activity_id');

        if ($activityId) {
            $this->db->where('id', $activityId);
            $this->db->update('user_login_activity', [
                'logout_time' => date('Y-m-d H:i:s'),
                'status'      => 'LOGOUT'
            ]);
        }
 
        if (!empty($id)) {

            $data = [];

            $data['is_login'] = 0;
            $data['login_token'] = '';

            $this->supportmodel->update('registration', $data, $id);
        }

        $this->session->unset_userdata('login_id');
        return redirect('login');
    }  
     
    public function mis_email(){
        $post['email']= $this->input->post('email');
         $this->supportmodel->update_condition('automis',$post,array('login_id'=>$this->session->userdata('login_id'))); 
        $this->session->set_flashdata('error','Successfully Updated');         
        $this->session->set_flashdata('error_class','alert-success'); 
        return redirect('dashboard/profile');
    }
        
    public function report_b2b(){
         if(!empty($this->input->post('condition'))){$condition=$this->input->post('condition');}
        else { $condition= "login_id='".$this->session->userdata('login_id')."'"; }
        echo '<table class="table table-bordered" id="report">
                <tr><th>LRN</th>
                    <th>Master Waybill</th>
                    <th>Product</th>
                    <th>Order Id</th>
                    <th>No of Boxes</th>
                    <th>Actual Weight</th>
                    <th>Dimension Weight</th>
                    <th>Charged Weight</th>
                    <th>Dimension(cms)</th>
                    <th>Courier Partner</th>
                    <th>Manifest Date</th>
                    <th>Pickup Date</th>
                    <th>Expected Date</th>
                    <th>Invoice Number</th>
                    <th>Invoice Value</th>
                    <th>Ewaybill</th>  
                    <th>Insurance</th>  
                    <th>Client Location/warehouse</th>
                    <th>Pickup Address</th>
                    <th>Pickup City</th>
                    <th>Pickup Pincode</th>
                    <th>Consignee Name</th>
                    <th>Consignee Phone</th> 
                    <th>Consignee Address</th>
                    <th>Destination City</th>
                    <th>Destination Pincode</th>
                    <th>Last Scan Location</th>
                    <th>Last Scan Date</th>
                    <th>Current Status</th>
                    <th>Remarks</th>
                    <th>Delivered Date</th>
                    <th>Payment Type</th>
                    <th>Collectable COD</th>
                    <th>Profit Amount</th>
                    <th>Charged Amount</th>
                </tr>'; 
        $key  =   $this->supportmodel->show_condition('order_waybills','DESC',$condition); 
        $j=0; 
        foreach ($key as $key){ $j++;
          $pick = $this->supportmodel->find('pickup',$key->pickup);
          $customer = $this->supportmodel->find('address',$key->customer_id);
         
          $count = explode(',',$key->count);
          $width = explode(',',$key->width);
          $height = explode(',',$key->height);
          $length = explode(',',$key->length);
          $qty=$dweight=0; $dimension='';
          
          $info = $this->divisor($key->panel,$this->session->userdata('login_id'));
          if($info){$divisor = $info->divisor;}else {$divisor=4500;}
       
          for($i=0;$i<sizeof($length);$i++){
            $qty = $qty + $count[$i];
            $dweight = $dweight + $count[$i]*$length[$i]*$width[$i]*$height[$i]/$divisor;
            $dimension.= $count[$i].':'.$length[$i].'x'.$width[$i].'x'.$height[$i].'-'; 
        }
        if(!empty($key->pickupDate)){$date =$date1 = $key->pickupDate;} else {$date=''; $date1=$key->date;}
        
        if($customer->city==$pick->city){ $edate= date("d-m-Y", strtotime("+1 days $date1"));}
        else if($customer->state==$pick->state){ $edate= date("d-m-Y", strtotime("+3 days $date1"));}
        else{ $edate= date("d-m-Y", strtotime("+7 days $date1"));}
                // foreach ($n_value as $n_value){  $invoice_value = $invoice_value + $n_value;   }
        $n_values = explode(',', $key->n_value); 
        $invoice_value = 0;
         foreach ($n_values as $value) { $value = trim($value); if (is_numeric($value)) { $invoice_value += (float)$value; } }
        
        if($key->awb_status=='Delivered'){ $ddate= $key->statusDate;}  else {$ddate='';}
        
        if($key->topay=='Yes'){ $mode= 'To-Pay';}
        else if($key->ftopay=='Yes'){$mode= 'Franchise-ToPay';} 
        else { $mode= $key->d_mode; }
        
        $panel = $key->panel;
        if(!empty($key->amount)){$cod=$key->amount;}else {$cod=0;}
        if(!empty($key->profit)){$profit=$key->profit;}else {$profit=0;}
        echo '<tr> 
                    <td>'.$key->lrnum.'</td>
                    <td>'.explode(',',$key->waybills)[0].'</td>     
                    <td>'.str_replace(',',' ',$key->description).'</td>
                    <td>'.explode(',',$key->order_id)[0].'</td>   
                    <td>'.$qty.'</td>    
                    <td>'.round($key->weight,2).'</td> 
                    <td>'.round($dweight,2).'</td>      
                    <td>'.round($key->cweight,2).'</td>  
                    <td>'.$dimension.'</td>
                    <td>'.$panel.'</td>
                    <td>'.date('d-m-Y',strtotime($key->date)).'</td> 
                    <td>'.$date.'</td> 
                    <td>'.$edate.'</td>
                    <td>'.explode(',',$key->inv)[0].'</td> 
                    <td>'.round($invoice_value,2).'</td>
                    <td>'.str_replace(',',' ',$key->ewaybill).'</td>  
                    <td>'.$key->insurance.'</td> 
                    <td>'.str_replace(',',' ',$pick->nickname).'</td>
                    <td>'.str_replace(',',' ',$pick->address).'</td>
                    <td>'.str_replace(',', ' ',$pick->city).'</td>
                    <td>'.str_replace(',', ' ',$pick->pincode).'</td>    
                    <td>'.str_replace(',',' ',$customer->name).'</td>
                    <td>'.str_replace(',',' ',$customer->phone).'</td>
                    <td>'.str_replace('"',' ',str_replace(',',' ',$customer->address)).'</td>
                    <td>'.str_replace(',',' ',$customer->city).'</td>    
                    <td>'.$customer->pincode.'</td> 
                    <td>'.str_replace(',',' ',$key->statusLocation).'</td> 
                    <td>'.$key->statusDate.'</td> 
                    <td>'.$key->awb_status.'</td> 
                    <td>'.str_replace(',',' ',$key->remark).'</td> 
                    <td>'.$ddate.'</td>
                    <td>'.$mode.'</td>    
                    <td>'.round($cod,2).'</td>      
                    <td>'.round($profit,2).'</td>    
                    <td>'.round($key->lastpay,2).'</td>                     
                </tr>  ';
        }
         echo '</table>';        
       $this->csv('lrs');       
   } 
   public function report_b2c(){
       if(!empty($this->input->post('condition'))){$condition=$this->input->post('condition');}
       else { $condition= "login_id='".$this->session->userdata('login_id')."'"; }
        echo '<table class="table table-bordered" id="report">
                <tr>
                    <th>AWB NO</th>
                    <th>Order Id</th>
                    <th>No of Boxes</th>
                    <th>Actual Weight (gms)</th>
                    <th>Dimension Weight(gms)</th>
                    <th>Charged Weight (gms)</th>
                    <th>Dimension(cms)</th>
                    <th>Product Description</th>
                    <th>Shipping Partner</th>
                    <th>Manifest Date</th>
                    <th>Pickup Date</th>
                    <th>Expected Date</th>
                    <th>Client Location/warehouse</th>
                    <th>Pickup Address</th>
                    <th>Pickup City</th>
                    <th>Pickup Pincode</th>
                    <th>Consignee Name</th>
                    <th>Consignee Phone</th>
                    <th>Destination City</th>
                    <th>Destination Pincode</th>
                    <th>Last Scan Location</th>
                    <th>Last Scan Date</th>
                    <th>Current Status</th>
                    <th>Remarks</th>
                    <th>Payment Type</th>
                    <th>Collectable COD</th>
                    <th>Profit Amount</th>
                    <th>Zone</th>
                    <th>Charged Amount</th>
                </tr>'; 
        $key = $this->supportmodel->show_condition('b2c_waybills','DESC',$condition); 
        $j=0; 
        foreach ($key as $key){ $j++;
          $pick = $this->supportmodel->find('pickup',$key->pickup);
          $ship = $this->supportmodel->find('partner',$key->ship_with);        
          $count = explode(',',$key->count);
          $width = explode(',',$key->width);
          $height = explode(',',$key->height);
          $length = explode(',',$key->length);
          $qty=$dweight=0; $dimension='';
          $divisor = $ship->divisor/1000;
          for($i=0;$i<sizeof($length);$i++){
              if(!empty($count[$i])){
            $qty = $qty + $count[$i];
            $dweight = $dweight + $count[$i]*$length[$i]*$width[$i]*$height[$i]/$divisor;
            $dimension.= $count[$i].':'.$length[$i].'x'.$width[$i].'x'.$height[$i].'-'; 
              }}
          $zone = $this->supportmodel->search('zone',array('partner_id'=>$key->ship_with,'zone'=>$key->zone,'login_id'=>''))->day;
         
          $days = $zone*24 +24;
          if(!empty($key->pickupDate)){$now=$now1=$key->pickupDate;} else {$now=''; $now1=$key->date;}
          $edate= date("d-M-Y", strtotime("+$days hours $now1"));  
        
          if($key->topay=='Yes'){ $mode= 'To-Pay';}
          else if($key->ftopay=='Yes'){$mode= 'Franchise-ToPay';} 
          else { $mode= $key->payment_mode; }
           if(!empty($key->cod_amount)){$cod=$key->cod_amount;}else {$cod=0;}
        if(!empty($key->profit)){$profit=$key->profit;}else {$profit=0;}
          echo '<tr><td>'.$key->waybill.'</td>
                    <td>'.$key->order_id.'</td>   
                    <td>'.$key->quantity.'</td> 
                    <td>'.round($key->weight,2).'</td> 
                    <td>'.round($dweight,2).'</td>      
                    <td>'.round($key->charged_weight,2).'</td>  
                    <td>'.$dimension.'</td>
                    <td>'.str_replace(',',' ',$key->products_desc).'</td>
                    <td>'.$ship->partner.'</td>    
                    <td>'.date('d-m-Y',strtotime($key->date)).'</td> 
                    <td>'.$now.'</td> 
                    <td>'.$edate.'</td>
                    <td>'.str_replace(',', ' ',$pick->nickname).'</td> 
                    <td>'.str_replace(',', ' ',$pick->address).'</td>
                    <td>'.str_replace(',', ' ',$pick->city).'</td>
                    <td>'.str_replace(',', ' ',$pick->pincode).'</td>
                    <td>'.str_replace(',',' ',$key->name).'</td> 
                    <td>'.$key->phone.'</td> 
                    <td>'.$key->city.'</td> 
                    <td>'.$key->pin.'</td>  
                    <td>'.str_replace(',', ' ',$key->statusLocation).'</td>    
                    <td>'.$key->statusDate.'</td> 
                    <td>'.$key->status.'</td> 
                    <td>'.$key->remark.'</td> 
                     <td>'.$mode.'</td>    
                    <td>'.round($cod,2).'</td>      
                    <td>'.round($profit,2).'</td>    
                    <td>'.$key->zone.'</td> 
                    <td>'.round($key->total,2).'</td>     
                </tr>  ';
        }
        echo '</table>';         
       $this->csv('awbs');       
   } 
} 
