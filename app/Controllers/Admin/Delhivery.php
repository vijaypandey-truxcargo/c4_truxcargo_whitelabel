<?php include 'Secure.php';
class Delhivery extends Secure{
    function __construct() {  parent::__construct();}
   
    public function index(){
       $this->load->view('admin/header',['page_title'=>'Delhivery Billing Checking']);
       $this->load->view('admin/delhivery_billing');
       $this->load->view('admin/footer');
    } 
    public function import() {        
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
             $rowCount= 0; 
            if(is_uploaded_file($_FILES['file']['tmp_name'])){
                $file = $_FILES['file']['tmp_name'];
                $handle = fopen($file, "r");  
                $key['data'] = [];
                $panel= $this->input->post('panel');
                $login_id=1;
                if($panel=='Truxcargo B2B'){$matrix=24;}else {$matrix=16;}
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                    $lr = $row[0];
                    $order = $this->supportmodel->search_col('order_waybills','panel,login_id,pickup,customer_id',array('lrnum'=>$lr));
                    if($order){
                        $pickup = $this->supportmodel->find_col('pickup','city,state',$order->pickup);
                        $city1= $pickup->city;
                        $state1= $pickup->state;
                        
                        $address = $this->supportmodel->find_col('address','city,state',$order->customer_id);
                        $city2= $address->city;
                        $state2= $address->state;
                        
                        $arr = $this->delhivery_price($state1, $state2,$city1,$city2,$panel,$matrix,$login_id);  
                        $price = $arr['price']; 
                        $zone1 = $arr['zone1'];
                        $zone2 = $arr['zone2'];
                        array_push($key['data'], array('lr'=>$lr,'rate'=>$price,'zone1'=>$zone1,'zone2'=>$zone2,'pickup'=>$city1.', '.$state1,'destination'=>$city2.', '.$state2));                         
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
                $this->load->view('admin/header',['page_title'=>'Delhivery Billing Checking']);
                $this->load->view('admin/delhivery_billing',$key);
                $this->load->view('admin/footer');
            }
            else{
               $this->session->set_flashdata('error', 'Error on file upload, please try again.');
               $this->session->set_flashdata('error_class','alert-danger');
               return redirect('admin/delhivery/');
            }
        }
        else{
            $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/delhivery/');
        }         
    }
    
    public function import_b2c() {        
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
             $rowCount= 0; 
            if(is_uploaded_file($_FILES['file']['tmp_name'])){
                $file = $_FILES['file']['tmp_name'];
                $handle = fopen($file, "r");  
                $key['b2c'] = [];
                $login_id=1;
                $successMsg='';
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                    $awb = $row[0];
                    $weight1 = trim($row[1]);
                    $mode = $row[2];
                    $zone = $row[3];
                    $order = $this->supportmodel->search_col('b2c_waybills','ship_with,cod_amount',array('waybill'=>$awb));
                    if($order && $weight1>0){
                        $partner = $this->supportmodel->find_col('partner','id,kg,partner',$order->ship_with);
                        $area = $this->supportmodel->search('zone',array('partner_id'=>$order->ship_with,'login_id'=>'14','zone'=>$zone));
                      if($area){    
                        $upto =$area->upto; $additional=$area->additional;
                        $kg = $partner->kg; 
                        
                        if($kg>0.5){$weight_kg = ceil($weight1/1000);}
                        else {  $skg=$kg*1000; $weight_kg =  (ceil($weight1/$skg)*$skg)/1000;  }
                        
                        if($weight_kg<$kg){$weight_net=$kg;} else{$weight_net=$weight_kg;}           
                         $weight =$weight_net*1000;
                        $gm = ceil(($weight-500)/500);
                        
                        if($kg>0.5){$freight = $upto + ($weight_net -$kg)*$additional ;}   
                        else if($kg<0.5){ 
                             $skg=$kg*1000;
                             $gm = ceil(($weight-$skg)/$skg);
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
                        if($partner->id=='13'){$fuel = $freight*10/100;} 
                        else{ $fuel = 0;}
                        
                        if($mode=='Prepaid'){$cod_charge=0;} 
                        else {
                            if($partner->id==10 || $partner->id==13){ $cd=30;}  else{$cd=32;}
                            $cod = $order->cod_amount*1.5/100;
                            if($cod>$cd){$cod_charge=$cod;}else{$cod_charge=$cd;}
                        } 
                        
                        $subtotal = $freight + $fuel + $cod_charge;
                        $gst = $subtotal*18/100;
                        $total = $subtotal + $gst;                        
                        array_push($key['b2c'], array('awb'=>$awb,'freight'=>$freight,'fsc'=>$fuel,'cod'=>$cod_charge,'gst'=>round($gst,2),'total'=>round($total,2),'weight_net'=>$weight_net));                         
                    } 
                    else {
                        $successMsg.= $awb. ' Not find Pricing';
                    }
                        
                    }               
                    if(empty($successMsg)){$successMsg = 'File imported successfully.';}
                    $this->session->set_flashdata('error', $successMsg);
                    $this->session->set_flashdata('error_class','alert-success');
                  }
                  else{
                     $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                     $this->session->set_flashdata('error_class','alert-danger');
                  }
                  $rowCount = $rowCount + 1;
	     	} 
                $this->load->view('admin/header',['page_title'=>'Delhivery Billing Checking']);
                $this->load->view('admin/delhivery_billing',$key);
                $this->load->view('admin/footer');
            }
            else{
               $this->session->set_flashdata('error', 'Error on file upload, please try again.');
               $this->session->set_flashdata('error_class','alert-danger');
               return redirect('admin/delhivery/');
            }
        }
        else{
            $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/delhivery/');
        }         
    }
    public function check_bill(){
       $this->load->view('admin/header',['page_title'=>'Check Invoice Against LR']);
       $this->load->view('admin/check_bill');
       $this->load->view('admin/footer');
    }
    public function import_bill() {        
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
             $rowCount= 0; 
            if(is_uploaded_file($_FILES['file']['tmp_name'])){
                $file = $_FILES['file']['tmp_name'];
                $handle = fopen($file, "r");  
                $key['data'] = [];
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                    $lr = $row[0];
                    $bill = $this->supportmodel->search_col('b2b_billing','invoice_no,title,login_id,company,note',"lr like '%".$lr."%'");
                    if($bill){
                      $table='order_waybills';
                      if($bill->note=='Third Party'){$type='Third Party';}else { $type='B2B';}
                    }
                    else {
                        $bill = $this->supportmodel->search_col('b2c_billing','invoice_no,title,login_id,company',"awb like '%".$lr."%'");
                        $table='b2c_waybills';
                        $type='B2C';
                    }
                    if($bill){
                       $order = $this->supportmodel->search_col($table,'lastpay',array('lrnum'=>$lr));                    
                       if($order){$amt= round($order->lastpay);}
                       else {$amt='';}
                       $inv = $bill->title.$bill->invoice_no;
                       $party= $bill->company;
                       array_push($key['data'], array('lr'=>$lr,'inv'=>$inv,'party'=>$party,'amt'=>$amt));                         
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
                $this->load->view('admin/header',['page_title'=>'Delhivery Billing Checking']);
                $this->load->view('admin/delhivery_billing',$key);
                $this->load->view('admin/footer');
            }
            else{
               $this->session->set_flashdata('error', 'Error on file upload, please try again.');
               $this->session->set_flashdata('error_class','alert-danger');
               return redirect('admin/delhivery/');
            }
        }
        else{
            $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/delhivery/');
        }         
    }
}