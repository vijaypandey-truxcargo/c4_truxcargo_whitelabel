<?php  
   include("Apic.php"); 
  require_once(APPPATH."controllers/Common1.php");
   use Restserver\Libraries\REST_Controller;
   class Easyecom extends Common1{
     function __construct() {
        parent::__construct(); 
     } 
    
    public function authenticate_post() {
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );
        if(!empty($response->username) && !empty($response->password)  && !empty($response->token)  && !empty($response->eeApiToken)) {
           $username = $response->username;
           $password = $response->password;
           $location= explode(',',$response->eeApiToken)[2];
           
           $res = $this->supportmodel->getRows('registration',array('username'=>$username,'password'=>$password)); 
           $key = $this->supportmodel->getRows('token_key',array('key'=>$response->token,'level'=>1)); 
            $nickname = str_replace(array( '{', '}' ), '', $location);
           
           if($res && $key){
               $data = $this->supportmodel->search_col('registration','id',array('username'=>$username,'password'=>$password)); 
               $pick = $this->supportmodel->getRows('pickup',array('nickname'=>trim($nickname),'login_id'=>$data->id,'status'=>'On')); 
               if($pick){$this->response(['code' => 200,'message' => 'Successful'], REST_Controller::HTTP_OK);}
               else { $this->response(['status' => FALSE,'data' => 'Wrong Location Key'], REST_Controller::HTTP_OK);  }
           }
           else if($res==0){  $this->response(['status' => FALSE,'message' => "Wrong Username/password"], REST_Controller::HTTP_OK);}
           else if($key==0){  $this->response(['status' => FALSE,'message' => "Invalid Token"], REST_Controller::HTTP_OK);}
        }
        else {  
           if(empty($response->username)){$field='Username';}
           else if(empty($response->password)){$field='Password';}
           else if(empty($response->token)){$field='Token';}
           else if(empty($response->eeApiToken)){$field='eeApiToken';}
           $this->response(['status' => FALSE,'message' => $field." is Mandatory."], REST_Controller::HTTP_OK);
        }
    }
    
    public function cancelShipment_post() {
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );
        if(!empty($response->credentials) && !empty($response->credentials->username) && !empty($response->credentials->password)  && !empty($response->credentials->token)  && !empty($response->credentials->eeApiToken) && !empty($response->awb_details)) {
           $username = $response->credentials->username;
           $password = $response->credentials->password;
           
           $res = $this->supportmodel->getRows('registration',array('username'=>$username,'password'=>$password)); 
           $key = $this->supportmodel->getRows('token_key',array('key'=>$response->credentials->token,'level'=>1)); 
           
           if($res && $key){
                if(!empty($response->awb_details->awb)){
                    $tracking_no =$response->awb_details->awb;
                    $create_url='';
                    $b2c = $this->supportmodel->getRows('b2c_waybills',array('waybill'=>$tracking_no));
                    if($b2c){  $create_url= base_url('api/ship/b2c_cancel');}
                    else{
                         $b2b = $this->supportmodel->getRows('order_waybills',array('lrnum'=>$tracking_no));
                         if($b2b){$create_url= base_url('api/ship/b2b_cancel');}
                         else{ $this->response(['status' => FALSE,'message' => "Invalid AWB No."], REST_Controller::HTTP_OK);}
                    }
                    if(!empty($create_url)){
                      $data = array('tracking_id'=> $tracking_no);
                      $data_json = json_encode($data);
                      $output = $this->curlpost($create_url,'',$data_json);  
                      if($output['status']){$this->response(['code' => 200,'message' => 'Successful'], REST_Controller::HTTP_OK);}
                      else{$this->response(['status' => FALSE,'message' => $output['message']], REST_Controller::HTTP_OK);}
                    }
                }
                else { $this->response(['status' => FALSE,'message' => 'Missing AWB'], REST_Controller::HTTP_OK);  }
                           

           }
           else if($res==0){ $this->response(['status' => FALSE,'message' => "Wrong Username/password"], REST_Controller::HTTP_OK);}
           else if($key==0){ $this->response(['status' => FALSE,'message' => "Invalid Token"], REST_Controller::HTTP_OK);}
        }
        else {  
           if(empty($response->credentials->username)){$field='Username';}
           else if(empty($response->credentials->password)){$field='Password';}
           else if(empty($response->credentials->token)){$field='Token';}
           else if(empty($response->credentials->eeApiToken)){$field='eeApiToken';}
           else if(empty($response->awb_details)){$field='awb_details';}
           $this->response(['status' => FALSE,'message' => $field." is Mandatory."], REST_Controller::HTTP_OK);
        }
    }
    
    public function createShipment_post() {
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );
        if(!empty($response->credentials) && !empty($response->credentials->username) && !empty($response->credentials->password)  && !empty($response->credentials->token)  && !empty($response->credentials->eeApiToken) && !empty($response->order_data)) {
           $username = $response->credentials->username;
           $password = $response->credentials->password;
           
           $res = $this->supportmodel->getRows('registration',array('username'=>$username,'password'=>$password)); 
           $key = $this->supportmodel->getRows('token_key',array('key'=>$response->credentials->token,'level'=>1)); 
           
           if($res && $key){
               $array = json_decode(json_encode($response->order_data), true);
               $user = $this->supportmodel->search_col('registration','id,email,gstpre,gst,capping,b2c_wallet,company',array('username'=>$username,'password'=>$password));
                $pickup_data = array('address'=>$response->order_data->pickup_address,'state'=>$response->order_data->pickup_state,'city'=>$response->order_data->pickup_city,'pincode'=>$response->order_data->pickup_pin_code,'login_id'=>$user->id,'status'=>'On');
                $pickup = $this->supportmodel->search_col('pickup','nickname',$pickup_data);
                if($pickup){
                    if($response->order_data->payment_mode_id==2){$mode='COD';$cod=$response->order_data->collectable_amount;}else{$mode='Prepaid';$cod=0;}
                
                   if($response->order_data->order_type=='B2B'){
                      $url = base_url('api/order/creation');
                      $param=array(
                       'key'=>$response->credentials->token,
                       'warehouse'=>$pickup->nickname,
                       'mode'=>$mode,
                       'amount'=>$cod,
                       'profit'=>0,
                       'description'=>$response->order_data->order_items[0]->productName,
                       'weight'=>"".round($array['Package Weight']/1000,2),
                       'order_id'=>strval($response->order_data->order_id),
                       'tracking_id'=>'',
                       'qty'=>$response->order_data->order_quantity,
                       'count'=>array($response->order_data->order_quantity),
                       'length'=>array($array['Package Length']),
                       'width'=>array($array['Package Width']),
                       'height'=>array($array['Package Height']),
                       'ewaybill' => array(""),
                       'n_value'=>array($response->order_data->total_amount),
                       'inv'=>array(strval($response->order_data->invoice_id)),
                       'seller_gst_tin'=>$response->order_data->seller_gst,
                       'consignee_gst_tin'=>$response->order_data->buyer_gst,
                       'insurance'=>'No',
                       'store_code'=>'', 
                       'company'=>'',
                       'name'=>$response->order_data->customer_name,
                       'phone'=>$response->order_data->contact_num,
                       'address'=>$response->order_data->address_line_1." ".$response->order_data->address_line_2,
                       'pincode'=>$response->order_data->pin_code,
                       'city'=>$response->order_data->city,
                       'state'=>$response->order_data->state
                      );
                       $data_json = json_encode($param);
                       $output = $this->curlpost($url,'',$data_json);
                        if($output['status']){
                            $job_id=$output['data']['job_id'];
                            $create_url=  base_url('api/order/process');
                            $adata = array('job_id'=> $job_id,'key'=>$response->credentials->token);
                            $data_json1 = json_encode($adata);
                            
                            for($i=0;$i<20;$i++){
                                 $output1 = $this->curlpost($create_url,'',$data_json1); 
                                  if($output1['status']){break;}
                            }
                            $order = $this->supportmodel->search_col('order_waybills','lrnum,panel',array('job_id'=>$job_id));
                            $this->response(['code' => 200,'message' => 'Successful','tracking_number'=>$order->lrnum,'courier_name'=>$order->panel,'label_url'=> base_url("easyecom/label/{$order->lrnum}")], REST_Controller::HTTP_OK);
                      }
                      else{$this->response(['status' => FALSE,'message' => $output['message']], REST_Controller::HTTP_OK);}
                       
                   }
                   else {
                       $product='';$count=[];
                       foreach($response->order_data->order_items as $items){
                           if(empty($product)){$product = $items->productName;}else{$product.= ','.$items->productName;}
                            array_push($count, $items->item_quantity); 
                       }
                       $etoken=explode(',',$response->credentials->eeApiToken);
                      $param=array(
                       'key'=>$response->credentials->token,
                       'warehouse'=>$pickup->nickname,
                       'mode'=>$mode,
                       'cod_amount'=>$cod,
                       'profit'=>0,
                       'description'=>$product,
                       'sku'=>$count,
                       'weight'=>"".round($array['Package Weight']/1000,2),
                       'order_id'=>$response->order_data->reference_code,
                       'tracking_id'=>'',
                       'qty'=>1,
                       'count'=>array('1'),
                       'length'=>array($array['Package Length']),
                       'width'=>array($array['Package Width']),
                       'height'=>array($array['Package Height']),
                       'ewbn' => '',
                       'total_amount'=>$response->order_data->total_amount,
                       'hsn_code'=>$response->order_data->order_items[0]->model_no,
                       'insurance'=>'No',
                       'name'=>$response->order_data->customer_name,
                       'email'=>$response->order_data->email,
                       'phone'=>$response->order_data->contact_num,
                       'address'=>$response->order_data->address_line_1." ".$response->order_data->address_line_2,
                       'pin'=>$response->order_data->pin_code,
                       'city'=>$response->order_data->city,
                       'state'=>$response->order_data->state,
                       'seller_name'=>$response->order_data->billing_name,
                       'seller_inv'=>$response->order_data->invoice_id,
                       'seller_add'=>$response->order_data->billing_address_1." ".$response->order_data->billing_city,
                       'seller_tin'=>$response->order_data->seller_gst,
                       'partner'=>'',
                       'location_key'=>$etoken[2]
                      );
                      $url=  base_url('api/orderb2c/creation');
                       $data_json = json_encode($param); 
                      $output = $this->curlpost($url,'',$data_json); 
                      if($output['status']){
                           $nn = $this->supportmodel->getRows('easyecom_token',array('email'=>$etoken[0],'password'=>$etoken[1],'location_key'=>$etoken[2])); 
                           if($nn==0){ $this->supportmodel->insert('easyecom_token',array('email'=>$etoken[0],'password'=>$etoken[1],'location_key'=>$etoken[2])); }
                          $this->response(['code' => 200,'message' => 'Successful','tracking_number'=>$output['data']['waybill'],'courier_name'=>$output['data']['shipping_partner'],'label_url'=>base_url("easyecom/label/{$output['data']['waybill']}")], REST_Controller::HTTP_OK);
                      }
                      else{$this->response(['status' => FALSE,'message' => $output['message']], REST_Controller::HTTP_OK);}
                      
                   }
                }
                else{ $this->response(['status' => FALSE,'message' => "Wrong Pickup Location Details"], REST_Controller::HTTP_OK);}
           }
           else if($res==0){ $this->response(['status' => FALSE,'message' => "Wrong Username/password"], REST_Controller::HTTP_OK);}
           else if($key==0){ $this->response(['status' => FALSE,'message' => "Invalid Token"], REST_Controller::HTTP_OK);}
        }
        else {  
           if(empty($response->credentials->username)){$field='Username';}
           else if(empty($response->credentials->password)){$field='Password';}
           else if(empty($response->credentials->token)){$field='Token';}
           else if(empty($response->credentials->eeApiToken)){$field='eeApiToken';}
           else if(empty($response->order_data)){$field='order_data';}
           $this->response(['status' => FALSE,'message' => $field." is Mandatory."], REST_Controller::HTTP_OK);
        }
    }
    
     public function tracking_post() {
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );
        if(!empty($response->awb)) {
            $res = $this->supportmodel->search_col('b2c_waybills','location_key,status',array('waybill'=>$response->awb)); 
            $data = $this->supportmodel->search('easyecom_token',array('location_key'=>$res->location_key)); 

            $create_url= base_url("api/truxapi/tracking/{$response->awb}");
             $output = $this->curlget($create_url,'');  
             if($output['status']){
                $status= $output['data']['status'];
                $scan = $output['data']['scaninfo'];
                 $rt= $output['data']['scaninfo'][0]['status'];
                $ScanDetail = []; 
                
                $aa='';
                if($response->awb=='4988311226676'){$aa='4988311228986';}
                else if($response->awb=='4988311226805'){$aa='4988311224974';}
                if(!empty($aa)){
                     $url= base_url("api/truxapi/tracking/{$aa}");
                     $out = $this->curlget($url,'');  
                     $scan = $out['data']['scaninfo'];
                      $status= $out['data']['status'];
                      $rt= $out['data']['scaninfo'][0]['status'];
                }
                $i=0;
                foreach($scan as $scan){$i++;
                      $item = array("status" =>$scan['status'],'time'=>$scan['date'],"location"=> $scan['location']);
                       array_push($ScanDetail, $item);
                }
                
                $turl='https://api.easyecom.io/access/token';
                $tdata = array('email'=> trim($data->email),'password'=> trim($data->password),'location_key'=> trim($data->location_key));
                $tjson = json_encode($tdata);
                $tout = $this->curlpost($turl,'',$tjson); 
                if(array_key_exists("data",$tout)){
                    $jwt=$tout['data']['token']['jwt_token']; 
                    
                    if($status=='Manifested'){$ship_id=18;}
                    else if($status=='In Transit' && $i>2 && $i<5){$ship_id=19;}
                    else if($status=='In Transit' || $status=='Picked'){$ship_id=2;}
                    else if($status=='Dispatched'){$ship_id=20;}
                    else if($status=='Pending'){$ship_id=16;}
                    else if($status=='Delivered'){$ship_id=3;}
                    else if($status=='RTO' && $rt=='In Transit'){$ship_id=17;}
                    else if($status=='RTO'){$ship_id=9;}
                    else {$ship_id=18;}
                  //  echo $rt.$ship_id.$status;
                    $uurl='https://api.easyecom.io/Carrier/V2/updateTrackingStatus';
                    $api_key='5aa2a3131b3eddcb6709fc5271f8b249e9d79032';
                    $accesstoken = 'Bearer '.$jwt;
                    $htoken = "x-api-key: ".$api_key;
                    
                    $udata = array('current_shipment_status_id'=> $ship_id,'awb'=> trim($response->awb),'delivery_date'=> $output['data']['deliveredDate'],'history_scans'=>$ScanDetail);
                    $ujson = json_encode($udata);
                    $uout = $this->curlpost($uurl,$accesstoken,$ujson,$htoken);
                     $this->response(['code' => 200,'message' => 'Successful','data'=>$uout['message']], REST_Controller::HTTP_OK);
                }
                 else{$this->response(['status' => FALSE,'message' => 'wrong token'], REST_Controller::HTTP_OK);}
                
              
             }
             else{$this->response(['status' => FALSE,'message' => $output['message']], REST_Controller::HTTP_OK);}
        }
        else {  
           if(empty($response->awb)){$field='Tracking No';}
           $this->response(['status' => FALSE,'message' => $field." is Mandatory."], REST_Controller::HTTP_OK);
        }
    }
    
   
 }