<?php  
 include("Apic.php"); 
  require_once(APPPATH."controllers/Common1.php");
   use Restserver\Libraries\REST_Controller;
   class Order extends Common1{
    function __construct() {
        parent::__construct();  
         $this->load->model('admin/supportmodel');  
         $this->load->model('usermodel');   
     }
    public function index_post(){  
        $inputJSON = file_get_contents('php://input');
        $response = json_decode($inputJSON);
        if(!empty($response->key)){   $key = $response->key;
           $access = $this->supportmodel->search('token_key',array('key'=>$key));
           if(!empty($access)){
               $data["shipment"] = [];
              if($access->level==0){
                 $item = array(
		            	"lrnum"    => 'LR NO',
 			            "order_id" => 'Order Reference ID',
                        "master_waybill"  => 'Master AWB',
                        "customer" => 'Customer Information',
                        "pickup_point"    => 'Pickup Location',
                        "status"   => 'Tracking Status',
                        "invoice"  => 'Invoice No',
                        "box"    => 'Box Count',
                        "manifested_at"    => 'Manifested Point',
                        "date"    => 'Manifested Date'
		         );            
                 array_push($data["shipment"], $item);   
                 $this->response(['status' => TRUE,'data' => $data], REST_Controller::HTTP_OK); 
              }
              else { 
                 $condition = array('login_id'=> $access->login_id,'status'=>'Complete');
                 $order = $this->supportmodel->select_rows('order_waybills','qty,customer_id,pickup,waybills,lrnum,order_id,inv,awb_status,date','DESC',$condition); 
                 foreach ($order as $view){    
                    $qty=  explode(',',$view->qty);
                    $box=0;foreach ($qty as $qty){$box= $box + $qty;} 
                    
                    $customer = $this->supportmodel->find_col('address','name,address,pincode',$view->customer_id);
                    $pickup = $this->supportmodel->find_col('pickup','nickname',$view->pickup); 
                    $item = array(
			            "lrnum"    => $view->lrnum,
 			            "order_id"    => $view->order_id,
                        "master_waybill"    => explode(',',$view->waybills)[0],
                        "customer"    => $customer->name.', '.$customer->address.','.$customer->pincode,
                        "pickup_point"    => $pickup->nickname,
                        "status"    => $view->awb_status,
                        "invoice"    => explode(',',$view->inv)[0],
                        "box"    => $box,
                        "manifested_at"   => $view->manifested,
                        "date"    => $view->date
		            );            
                    array_push($data["shipment"], $item);  
                }
                $this->response(['status' => TRUE,'data' => $data], REST_Controller::HTTP_OK);  
              }
           }
           else { $this->response(['status' => FALSE,'message' => "Provide key is not valid."], REST_Controller::HTTP_BAD_REQUEST);}
        }
        else {  $this->response(['status' => FALSE,'message' => "Provide complete information."], REST_Controller::HTTP_BAD_REQUEST);}
    }
    
    public function creation_post() {
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );
        if(!empty($response->key) && !empty($response->warehouse) && !empty($response->description) && !empty($response->weight) && !empty($response->order_id) && !empty($response->qty) && sizeof($response->length)>0 && is_numeric($response->length[0]) && sizeof($response->width)>0 && sizeof($response->height)>0 && !empty($response->insurance) && !empty($response->mode) && !empty($response->name) && !empty($response->phone) && !empty($response->address) && !empty($response->pincode) && !empty($response->city) && !empty($response->state) && sizeof($response->n_value)>0 && is_numeric($response->n_value[0])){
          $key = $response->key;
          $access = $this->supportmodel->search('token_key',array('key'=>$key));
          if(!empty($access)){
            $user = $this->supportmodel->find_col('registration','id,panel,matrix,gstpre,bihar,gstpercentage,wallet',$access->login_id);
            $level = $access->level;
            
            if($level==0){
                $out['status']='Complete';
                $out['lrnum']=$out['job_id']=mt_rand(10000000, 99999999);
                $out['waybills'] = mt_rand(100000, 999999).', '.mt_rand(100000, 999999);
                $this->response(['status' => TRUE,'message' => 'Successfully Added Order','data' => $out], REST_Controller::HTTP_OK);
            }
            else{ 
                $post['login_id']= $access->login_id;
                $nickname = $response->warehouse;
                $pickup = $this->supportmodel->search('pickup',array('nickname'=>$nickname,'login_id'=>$access->login_id));
              if($pickup){    
                $login_id = $access->login_id;
                $suffix=$this->suffix($login_id);
                $post['pickup'] = $pickup->id;
                $post['description'] = $response->description;
                $weight1 =  $post['weight'] = $response->weight; 
                $post['order_id'] = $response->order_id;
                $post['qty'] = $response->qty;
                $post['count'] = implode(',',$response->count);
                $post['length'] = implode(',',$response->length);
                $post['height'] = implode(',',$response->height); 
                $post['width'] = implode(',',$response->width);
                $post['ewaybill'] = implode(',',$response->ewaybill);
                $post['n_value'] = implode(',',$response->n_value);
                $post['inv'] = implode(',',$response->inv);
                if(!empty($response->seller_gst_tin)){ $post['seller_gst_tin'] = $response->seller_gst_tin;}else{$post['seller_gst_tin'] ='';}
                if(!empty($response->consignee_gst_tin)){ $post['consignee_gst_tin'] = $response->consignee_gst_tin;} else { $post['consignee_gst_tin'] ='';}                
                $post['insurance'] = $response->insurance;
                if($post['insurance']=='Yes'){$rov_insurance= true;}else{$rov_insurance=false;}
                $post['amount'] = $dcamt = $response->amount;
                $mode = $response->mode;
                $post['date'] = date('Y-m-d H:i:s');
                $post['instruction']='API';
                $post['awb_status']='Manifested';
                $post['add_by']='API';
                if(isset($response->lr) && !empty($response->lr)){
                   $ident = $response->lr;
                }
                else {$ident ='';}
                
                if($mode=='To-Pay'){ $post['d_mode']='CoD'; $post['topay']='Yes'; $post['ftopay']='';}
                else if($mode=='Franchise-ToPay'){ $post['d_mode']='CoD'; $post['ftopay']='Yes'; $post['topay']='';}
                else {$post['d_mode']=$mode; $post['topay']=''; $post['ftopay']='';}
               //----------------Address --------------//
                $post1['login_id']= $access->login_id;
               if(!empty($response->company)){ $post1['company'] = $response->company;}else{$post1['company'] ='';}
                $post1['name'] = $response->name;
                $post1['phone'] = $response->phone;
                $post1['address'] = $response->address;
                $post1['pincode'] = $response->pincode;
                $post1['city'] = $response->city;
                $post1['state'] = $response->state;
                $num = $this->supportmodel->getRows('address',$post1);
                if($num==0){ $customer_id= $this->supportmodel->insert('address',$post1); }
                else { $customer_id = $this->supportmodel->search('address',$post1)->id;}               
                
                $post['customer_id'] = $customer_id;
                $pincode1 =  $pickup->pincode;
                $state1 =  $pickup->state;
                $city1 =  $pickup->city;
                $state2 =  $response->state;
                $city2 =  $response->city;
                $pincode2 =  $response->pincode;
                
                if(!empty($suffix)){$b2bpanel= $user->panel." ".$suffix;}
                else {$b2bpanel= $user->panel;}  
                
                $result = $this->b2bmatrix($user->panel);
                $matrix = $result['matrix'];
                $pname = $result['pname'];
                $pp = $result['pp']; 
                $bihar = $user->bihar;
                 $gstpre=$user->gstpre; $percentage=$user->gstpercentage; 
                $service = $this->b2bservice($pincode1,$pincode2, $pp,'',$state2,$pname,$bihar); 
                $post['panel'] = $user->panel;
                 
                $pnum = $this->supportmodel->getRows('pickup',array('login_id'=> $user->id,'nickname'=>$nickname,'status'=>'On'));
                if($service=='Yes' && $pnum>0){ 
                    $zon = $this->b2b_zone($state1, $state2,$city1,$city2,$user->panel,$matrix,$pp,$pincode1,$pincode2,$login_id); 
                    $zone1= $zon['zone1']; $zone2= $zon['zone2']; 
                    if(!empty($zone1) && !empty($zone2)){ $price = $this->price($zone1, $zone2,$b2bpanel,$zon['table'],$login_id); }
                    else {$price=0;}
                }
                else {$price=0;}
                
                if($service=='Yes' && $pnum>0 && !empty($price) && $price>1){ 
                   $info = $this->divisor($b2bpanel,$login_id);
                   $oda_charge = explode(',',$info->oda);
                   $rov_charge = explode(',',$info->rov);               
                   $hand_charge = explode(',',$info->handling);
                   $abc_charge = explode(',',$info->abc);  
                   $fm_charge = explode(',',$info->fm); 
                  
                  $handling=$weight2=$quantity=0; $dimensions= array();$hand_charge2=0;
                  for($i=0;$i<sizeof($response->width);$i++){
                    $w = (float)$response->width[$i]*(float)$response->length[$i] * (float)$response->height[$i]/$info->divisor;
                    $weight2 = (float)$response->count[$i]*$w + $weight2;
                    $quantity = $quantity +(float)$response->count[$i];
                    $handling =  $handling + $this->handling($w,$pname,(float)$response->count[$i],$hand_charge[0],$hand_charge[1],$hand_charge2);
                    $item2 =   array ('width' => (float)$response->width[$i],'length' => (float)$response->length[$i], 'height' => (float)$response->height[$i], 'count' => (float)$response->count[$i],);
                    array_push($dimensions, $item2);
                  }
                  $invoice_value=0;  $invoice= array();
                  for($i=0;$i<sizeof($response->n_value);$i++){ 
                    $invoice_value = (float)$response->n_value[$i] + $invoice_value;
                    $item =   array ('ident' => $response->inv[$i], 'n_value' => (float)$response->n_value[$i], 'ewaybill' => $response->ewaybill[$i],);
                    array_push($invoice, $item);
                  }
                  $suborders= array(); 
                  $item1 =   array ('ident' => $response->order_id,'count' => (float)$response->qty, 'description' => $response->description,);
                  array_push($suborders, $item1);
                 
                  if($weight1>$weight2){$weight3 = $weight1;} else {$weight3 = $weight2;}
                  if($weight3>$info->weight){$weight = ceil($weight3);} else {$weight = $info->weight;}
                 
                  if($handling==0  || $quantity==1){
                    $w= $weight/$quantity; 
                    $handling1 = $this->handling($w,$pname,$quantity,$hand_charge[0],$hand_charge[1],$hand_charge2);
                    if($handling1>$handling){$handling=$handling1;}
                  }
                  
                  $charge = $price*$weight; 
                  $fuel = $charge*$info->fsc/100;                  
                  if($response->insurance=='Yes'){
                      $ins_charge = explode(',',$info->insurance); 
                      $rov = $invoice_value*$ins_charge[0]/100;
                     if(sizeof($ins_charge)>1 && !empty($ins_charge[1]) && $ins_charge[1]>$rov){$rov=$ins_charge[1];} 
                  }
                  else {
                      $rov_charge = explode(',',$info->rov);
                      $rov = $invoice_value*$rov_charge[0]/100;
                      if(sizeof($rov_charge)>1 && !empty($rov_charge[1]) && $rov_charge[1]>$rov){$rov=$rov_charge[1];} 
                  }
                  if(sizeof($fm_charge)>0 && !empty($fm_charge[0])){ 
                      $fm = $weight*$fm_charge[0];
                      if(sizeof($fm_charge)>1 && !empty($fm_charge[1]) && $fm_charge[1]>$fm){$fm=$fm_charge[1];}
                  }
                  else { $fm=0; }
                            
                  $abc=0; 
                  
                  $oda= $this->b2boda($pincode2,$pp, $weight,$oda_charge,'',$pname);
                  $subtotal = $charge + $fuel + $rov + $oda + $info->docket + $handling + $fm + $abc; 
                 
                  if($mode!='Prepaid'){ 
                    if(empty($response->amount)){ $cod= $subtotal+$subtotal*$percentage/100; if($mode=='Franchise-ToPay'){$cod = $cod + $response->profit;} }
                    else { $cod=$response->amount;}  
                    
                    $v = $cod*0.2/100; 
                    $cp = $info->topay;
                    if($v>$cp){$topay = $v;}else {$topay=$cp;}
                    $cc = $response->amount;                       
                  }
                  else { $topay=0; $cc=0;}
                  $total1 = $subtotal + $topay;
            
                  $min = $this->mincost($b2bpanel,$login_id); 
                  
                  if($total1<$min){$total1=$min;}
                 
                  if($user->gstpre=='No'){ $gst=0;} else {  $gst = $total1*$percentage/100;}
                  $total = $total1 +  $gst; 
                 
                  $post['insurance'] = $response->insurance;
                  $post['fsc'] = $fuel;
                  $post['handling'] = $handling;
                  $post['lastpay']=$post['total'] = round($total,2);
                  $post['cweight'] = $weight;
                  $post['gst'] = $gst;
                  $post['cod'] = $topay;
                  $post['oda'] = $oda;
                  $post['docket'] = $info->docket;
                  $post['fm'] = $fm;
                  $post['abc'] = $abc;
                  $post['freight'] = $charge;
                  $post['rate'] = $price;
                  $post['rov'] = $rov;
                  $post['profit'] = $response->profit;
                 
                  if($post['topay']=='Yes'){$cc= $total;}
                  else if($post['ftopay']=='Yes'){$cc= $total + $post['profit'];}
                  
                  $post['amount']=$cc;
                  if($mode!='Prepaid' && $cc>50000){$seen=0;} 
                  else {$seen=1;}
                  
                  if($seen){ 
                    $wallet = $this->usermodel->wallet($access->login_id);    
                    $msg='';
                    $token = $this->supportmodel->search_col('b2b-partner','jwt',array("title"=>$user->panel))->jwt; 
                    $pickup_location=trim($pickup->nickname); 
                    $p = array (
                         'ident' => $ident,   
                         'pickup_location' => $pickup_location,
                         'dropoff_location' => array ('refnum' => '','consignee' => $response->name,'address' => $response->address,'city' => $response->city,'region' => $response->state,'zip' => $response->pincode, 'phone' => $response->phone,'email' => '',),
                         'd_mode' => $post['d_mode'],
                         'amount' => (float)round($post['amount']),
                         'rov_insurance'=>$rov_insurance,
                         'invoices' => $invoice,  
                         'weight' => (float)$weight*1000,
                         'suborders' => $suborders,
                         'dimensions' => $dimensions,
                         'seller_gst_tin' => $response->seller_gst_tin,
                         'consignee_gst_tin' => $response->consignee_gst_tin,); 
                         $data_json = json_encode($p);  
                        
                  
                    if($user->wallet=='Prepaid' && $post['topay']!='Yes' && $post['ftopay']!='Yes'){   
                        if($wallet>=$post['total']){  
                           $output = $this->order_creation($token, $data_json);
                        } 
                        else { $msg= 'Insufficient Balance';  }
                    } 
                    else {$output = $this->order_creation($token, $data_json);}
 
                    if(array_key_exists("job_id",$output)){
                        $job_id= $output['job_id'];  
                        $out['status'] = $post['status'] = 'Processing';  
                        $put = $this->job_status($job_id,$token);
                     
                        if($put['status']=='Complete'){
                            $out['waybills'] =  $post['waybills']  = $put['waybills'];
                            $out['lrnum'] =   $post['lrnum'] = $put['lrnum'];
                            $out['status'] = $post['status'] = $put['status'];
                        }
                        else {
                          $post['lrnum'] = rand();
                          $out['lrnum'] = $out['waybills'] = $post['waybills'] = ''; 
                        }
                        $post['job_id'] =  $out['job_id'] = $job_id;  
                        
                        $this->supportmodel->insert('order_waybills',$post);
                        if(empty($msg)){ $msg= 'Successfully Added Order';}
                         
                        if($user->wallet=='Prepaid' && $post['topay']!='Yes' && $post['ftopay']!='Yes' && !empty($post['job_id'])){                  
                            $wdata['login_id'] = $access->login_id;
                            $wdata['amount'] = '-'.$post['total']; 
                            $wdata['reason'] = "Debit For Order Creation LR No : ".$post['lrnum'];
                            $wdata['status'] = 'Confirm';
                            $wdata['order_id'] = $post['job_id'];
                            $wdata['add_by'] = 'Self';
                            $wdata['date'] = date('Y-m-d H:i:s');
                            $this->supportmodel->insert('wallet',$wdata); 
                        }
                        $this->response(['status' => TRUE,'message' => $msg,'data' => $out], REST_Controller::HTTP_OK);   
                    }
                    else{
                       $msg = $msg.$output['message'];  
                       $this->response(['status' => FALSE,'message' => $msg], REST_Controller::HTTP_BAD_REQUEST);
                    } 
                 }
                 else { $this->response(['status' => FALSE,'message' =>"Failed To add order check payment mode"], REST_Controller::HTTP_BAD_REQUEST);}
              } 
              else { $this->response(['status' => FALSE,'message' =>"Please Check the input parameters "], REST_Controller::HTTP_BAD_REQUEST);}
             }
                else { $this->response(['status' => FALSE,'message' => 'Pickup warehouse is not exist',], REST_Controller::HTTP_BAD_REQUEST); }
                  
              }
          }  
          else { $this->response(['status' => FALSE,'message' =>"Provide key is not valid."], REST_Controller::HTTP_BAD_REQUEST);}
        }
        else {  
             if(empty($response->key)){$field='Key';}
             else if(empty($response->warehouse)){$field='Warehouse';}
             else if(empty($response->mode)){$field='Payment Mode';}
             else if(empty($response->description)){$field='Product Description';}
             else if(empty($response->weight)){$field='Weight';}
             else if(empty($response->order_id)){$field='Order Id';}
             else if(empty($response->qty)){$field='qty';}
             else if(sizeof($response->length)==0){$field='Length';}
             else if(sizeof($response->width)==0){$field='Width';}
             else if(sizeof($response->height)==0){$field='Height';}
              else if(sizeof($response->n_value)==0){$field='Invoice Value';}
             else if(empty($response->insurance)){$field='Insurance';}
             else if(empty($response->name)){$field='Consignee Name';}
             else if(empty($response->phone)){$field='Consignee Phone No';}
             else if(empty($response->address)){$field='Consignee Address';}
             else if(empty($response->pincode)){$field='Consignee Pincode';}
             else if(empty($response->city)){$field='Consignee City';}
             else if(empty($response->state)){$field='Consignee State';}
            $this->response(['status' => FALSE,'message' => $field." is Mandatory."], REST_Controller::HTTP_BAD_REQUEST);
        }
    }

    public function process_post(){  
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );
        
        if(!empty($response->key) && !empty($response->job_id)){  
            $key = $response->key;
            $job_id = $response->job_id;
            $access = $this->supportmodel->search('token_key',array('key'=>$key));
            if(!empty($access)){
               if($access->level==0){ 
                   $data['status'] = 'Complete';
                   $data['lrnum'] = rand(10000000,99999999);
                   $data['waybills'] = rand(1000000000,9999999999).','.rand(1000000000,9999999999);;
                   $this->response(['status' => TRUE,'data' => $data], REST_Controller::HTTP_OK);    
               }
               else{ 
                   $order = $this->supportmodel->search_col('order_waybills','id,panel',array('job_id'=>$job_id,'login_id'=>$access->login_id));
                   if(!empty($order)){
                        $api = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$order->panel)); 
                        $token = $api->jwt;
                        $apiurl='https://btob.api.delhivery.com/v3/manifest?job_id='.trim($job_id);
                        $accesstoken =  'Bearer '.$token;
                        $output = $this->curlget($apiurl, $accesstoken);
                        $arr1["data"] = array();
                        if($output['status']['type']=='Complete' && $output['status']['success']){   
                            $arr = $output['status']['value']['waybills']; 
                            foreach($arr as $arr){ array_push($arr1["data"], $arr['ident']); }
                            $waybills= implode(',',$arr1["data"]);
                            $lrnum= $output['status']['value']['lrnum'];
                            $status= $output['status']['type'];
                            
                             $post['lrnum'] = $lrnum;
                             $post['status'] = $status;
                             $post['waybills'] = $waybills; 
                             $this->supportmodel->update('order_waybills',$post, $order->id);
                             
                             $reason ='Debit For Order Creation LR No : '.$post['lrnum'];
                             $this->supportmodel->update_condition('wallet',array('reason'=>$reason), array('order_id'=>$job_id));
                             
                              $this->response(['status' => TRUE,'data' => $post], REST_Controller::HTTP_OK);  
                        }
                        else {$this->response(['status' => FALSE,'message' =>"LR is still in process"], REST_Controller::HTTP_BAD_REQUEST);} 
                   }
                   else { $this->response(['status' => FALSE,'message' =>"Wrong Job id."], REST_Controller::HTTP_BAD_REQUEST);}
                } 
               
            }
            else { $this->response(['status' => FALSE,'message' =>"Provide key is not valid."], REST_Controller::HTTP_BAD_REQUEST);}
        }
        else {  $this->response(['status' => FALSE,'message' =>"Provide complete info for fetch lrnum detail"], REST_Controller::HTTP_BAD_REQUEST);}
    }
    
    public function tracking_post(){  
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );
        
        if(!empty($response->key) && !empty($response->lrnum)){  
           $key = $response->key;
           $lrnum = $response->lrnum;
           $access = $this->supportmodel->search('token_key',array('key'=>$key));
           if(!empty($access)){
                $data["shipment"] = [];
                if($access->level==0){ 
                  $data = [
                    "shipment" => array(
                      "lrnum" =>  "200924077",
                      "master_waybill" =>  "2545012003468",
                      "order_id" =>  "order1",
                      "OrderType" =>  "Prepaid",
                      "codAmt" =>  "0",
                      "manifestDate" =>  "2021-04-08 13:04:52",
                      "pickupDate" =>  "19-04-2021",
                      "status" =>  "In Transit",
                      "remark" =>  "Connected To JAIPUR LARGE",
                      "statusDate" =>  "21-04-2021",
                      "deliveredDate" =>  null,
                      "scaninfo" => array(
                            ["status" =>  "In Transit", "location" =>  "JAIPUR LARGE","remark" =>  "Connected To JAIPUR LARGE","date"=>  "Sep 07, 2021 11:51 AM"],
                            ["status" =>  "Picked", "location"=>  "Delhi","remark"=>  "Shipment Picked Up","date"=>  "Sep 08, 2021 11:51 AM" ]
                       ),  
                      "Consignee" =>  array( "Name" =>  "John","Telephone" =>  "9876543212", "Address" =>  "GD ITL Tower", "City" =>  "Sonipat", "State" =>  "Haryana", "Pincode" =>  "131039"),
                      "Pickup" =>  array("Warehouse" =>  "Truxkavi", "Name" =>  "Joseph", "Address" =>  "tarni street","City" =>  "Delhi", "State" =>  "Delhi", "Pincode"=>  "110085")
                    )
                  ];
                   $this->response(['status' => TRUE,'data' => $data], REST_Controller::HTTP_OK); 
                }
                else{ 
                  $order = $this->supportmodel->search_col('order_waybills','panel,waybills,topay,ftopay,d_mode,pickup,customer_id,lrnum,order_id,amount,date,pickupDate,awb_status,statusDate,delivered,statusLocation,remark',array('lrnum'=>$lrnum,'login_id'=>$access->login_id,'status'=>'Complete')); 
                  if(!empty($order)){
                   $ScanDetail = [];   
                     $waybill = explode(',',$order->waybills)[0];
                     $token = $this->supportmodel->search_col('b2b-partner','apikey',array("title"=>$order->panel))->apikey; 
                     $url = 'https://track.delhivery.com/api/v1/packages/json/?waybill='.$waybill.'&verbose=2&token='.$token;  
                     $fetch = $this->curlget($url, ''); 
                     foreach ($fetch['ShipmentData'][0]['Shipment']['Scans'] as $key){
                         $item = array("status"    => $key['ScanDetail']['Scan'],"location"=> $key['ScanDetail']['ScannedLocation'],"remark"    => $key['ScanDetail']['Instructions'],"date" => date('M d, Y h:i A',strtotime($key['ScanDetail']['ScanDateTime'])) );
	                 array_push($ScanDetail, $item);	
                     }
                   if($order->topay=='Yes'){$mode='To-Pay';} else if($order->ftopay=='Yes'){$mode='Franchise ToPay';} else if($order->d_mode=='Prepaid'){$mode='Prepaid';}else{$mode='COD';}
                     $custumer = $this->supportmodel->find('address',$order->customer_id);
                     $pickup = $this->supportmodel->find('pickup',$order->pickup);
                     $data["shipment"]["lrnum"] = $order->lrnum;
                     $data["shipment"]["master_waybill"] = explode(',',$order->waybills)[0];
                     $data["shipment"]["order_id"] = explode(',',$order->order_id)[0];
                     $data["shipment"]["OrderType"] = $mode;
                     $data["shipment"]["codAmt"] = $order->amount;
                     $data["shipment"]["manifestDate"] = $order->date;
                     $data["shipment"]["pickupDate"] = $order->pickupDate;
                     $data["shipment"]["status"] = $order->awb_status;
                     $data["shipment"]["remark"] = $order->remark;
                     $data["shipment"]["statusDate"] = $order->statusDate;
                     $data["shipment"]["statusLocation"] = $order->statusLocation;
                    $data["shipment"]["deliveredDate"] = $order->delivered;
                     $data["shipment"]["scaninfo"] = $ScanDetail;
                     $data["shipment"]["Consignee"] = array(
                     "Name" => $custumer->name,
                     "Telephone"  => $custumer->phone,
                     "Address" => $custumer->address,
                     "City" => $custumer->city,
                     "State" => $custumer->state,
                     "Pincode" => $custumer->pincode
                     );
                     $data["shipment"]["Pickup"] = array(
                     "Warehouse" => $pickup->nickname,
                     "Name" => $pickup->name,
                     "Address" => $pickup->address,
                     "City" => $pickup->city,
                     "State" => $pickup->state,
                     "Pincode" => $pickup->pincode
                     );
                     $this->response(['status' => TRUE,'data' => $data], REST_Controller::HTTP_OK); 
                 }
                 else { $this->response(['status' => FALSE,'message' =>"Wrong LR No."], REST_Controller::HTTP_BAD_REQUEST);}
                }  
           }
           else { $this->response(['status' => FALSE,'message' =>"Provide key is not valid."], REST_Controller::HTTP_BAD_REQUEST);}
        }
        else { $this->response(['status' => FALSE,'message' =>"Provide complete tracking info to track."], REST_Controller::HTTP_BAD_REQUEST);}
    }    
    
    public function cancel_post(){  
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );        
        if(!empty($response->key) && !empty($response->lrnum)){  
            $key = $response->key;
            $lrnum = $response->lrnum;
            $access = $this->supportmodel->search('token_key',array('key'=>$key));
            if(!empty($access)){
                $msg = 'shipment '.$lrnum.' will be cancel soon';
               if($access->level==0){                   
                  $this->response(['status' => TRUE,'message' => $msg], REST_Controller::HTTP_OK);     
               }
               else{
                   $order = $this->supportmodel->search_col('order_waybills','id',array('lrnum'=>$lrnum,'awb_status'=>'Manifested','login_id'=>$access->login_id));
                   if(!empty($order)){
                       $post['category'] = 'Operation Related'; 
                       $post['sub'] = 'Cancel Order Request'; 
                       $post['subject'] = 'Cancel LR No : '.$lrnum; 
                       $post['detail'] = 'Cancel This LR '; 
                       $post['login_id'] = $access->login_id; 
                       $post['tno'] = rand(100000, 999999); 
                       $post['date'] = date('Y-m-d h:i:s');
                       $post['status'] = 'Open'; 
                       $this->supportmodel->insert('ticket',$post);
                       $this->response(['status' => TRUE,'message' => $msg], REST_Controller::HTTP_OK);    
                   }
                   else { $this->response(['status' => FALSE,'message' =>"Wrong Lrnum no./check status of lr"], REST_Controller::HTTP_BAD_REQUEST);}
               }                
            }
            else { $this->response(['status' => FALSE,'message' =>"Provide key is not valid."], REST_Controller::HTTP_BAD_REQUEST);}
        }
        else {  $this->response(['status' => FALSE,'message' =>"Provide complete info for cancel lrnum"], REST_Controller::HTTP_BAD_REQUEST);}
    }
    
    public function label_post(){  
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );        
        if(!empty($response->key) && !empty($response->lrnum)){  
            if(!empty($response->size)){$size1=$response->size;}else{$size1='a4';}
            $key = $response->key;
            $lrnum = $response->lrnum;
            $access = $this->supportmodel->search('token_key',array('key'=>$key));
            if(!empty($access)){
               if($access->level==0){ 
                   $path = base_url('assets/images/not_available.png');
                    $type = pathinfo($path, PATHINFO_EXTENSION);
                    $data = file_get_contents($path);
                    $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                    $this->response(['status' => TRUE,'data' => $base64], REST_Controller::HTTP_OK);
               }
               else{
                   $order = $this->supportmodel->search_col('order_waybills','panel',array('lrnum'=>$lrnum,'login_id'=>$access->login_id,'status'=>'Complete'));
                   if(!empty($order)){
                     $panel = $order->panel;                     
                         $api = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$panel)); 
                         $token = $api->jwt;
                         $accesstoken = 'Bearer '.$token; 
                         $url='https://btob.api.delhivery.com/v2/get-label-urls/'.$size1.'/'.$lrnum.'?document=true';      
                         $response = $this->curlget($url, $accesstoken);    
                        if(array_key_exists("message",$response)){  $output=[];}
                        else {$output = $response['data'];}
                         $data = [];
                          foreach($output as $output){ 
                          $item =  file_get_contents($output);
                          array_push($data, $item); 
                         }
                         
                        if(!empty($data)){ $this->response(['status' => TRUE,'data' => $data], REST_Controller::HTTP_OK); }
                        else {$this->response(['status' => FALSE,'message' =>"Server Down! Try Later"], REST_Controller::HTTP_OK);}
                      
                   } 
                   else { $this->response(['status' => FALSE,'message' =>"Wrong lr no."], REST_Controller::HTTP_OK);}
              } 
            }
            else { $this->response(['status' => FALSE,'message' =>"Provide key is not valid."], REST_Controller::HTTP_OK);}
        }
        else {  $this->response(['status' => FALSE,'message' =>"Provide complete info for shipping Label"], REST_Controller::HTTP_OK);}
    }
    
    public function pod_post(){  
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );        
        if(!empty($response->key) && !empty($response->lrnum)){  
            $key = $response->key;
            $lrnum = $response->lrnum;
            $access = $this->supportmodel->search('token_key',array('key'=>$key));
            if(!empty($access)){
               if($access->level==0){ 
                    $path = base_url('assets/images/not_available.png');
                    $type = pathinfo($path, PATHINFO_EXTENSION);
                    $data = file_get_contents($path);
                    $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                    $this->response(['status' => TRUE,'data' => $base64], REST_Controller::HTTP_OK);
               }
               else{
                   $order = $this->supportmodel->search_col('order_waybills','panel',array('lrnum'=>$lrnum,'login_id'=>$access->login_id,'status'=>'Complete'));
                   if(!empty($order)){
                     $panel = $order->panel;
                         $api = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$panel)); 
                         $token = $api->jwt;
                         $accesstoken = 'Bearer '.$token; 
                         $url='https://btob.api.delhivery.com/v2/pod/'.$lrnum;     
                         $output = $this->curlget($url, $accesstoken); 
                         if(sizeof($output)>0 && !array_key_exists("message",$output) &&  !array_key_exists("error",$output)){
                             $path = $output[0];
                             $type = pathinfo($path, PATHINFO_EXTENSION);
                             $data = file_get_contents($path);
                             $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data); 
                            $this->response(['status' => TRUE,'data' => $base64], REST_Controller::HTTP_OK); 
                         }
                         else{$this->response(['status' => TRUE,'message' => $output], REST_Controller::HTTP_OK); }                         
                   } 
                   else { $this->response(['status' => FALSE,'message' =>"Wrong lr no."], REST_Controller::HTTP_BAD_REQUEST);}
              } 
            }
            else { $this->response(['status' => FALSE,'message' =>"Provide key is not valid."], REST_Controller::HTTP_BAD_REQUEST);}
        }
        else {  $this->response(['status' => FALSE,'message' =>"Provide complete info for shipping Label"], REST_Controller::HTTP_BAD_REQUEST);}
    }
    
    public function pickup_post(){
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );
        
        if(!empty($response->key) && !empty($response->warehouse) && !empty($response->package_count) && !empty($response->pickup_date) && !empty($response->pickup_time)){ 
            $key = $response->key;
            $point =  $post['pickup_location'] = $response->warehouse; 
            $post['package_count'] = $response->package_count; 
            $post['pickup_date'] = $response->pickup_date; 
            $post['pickup_time'] = $response->pickup_time;  
            $post['date'] = date('Y-m-d H:i:s');
            $dateime =date('YmdHi');
            $picktime = date('Ymd', strtotime($post['pickup_date'])).date('Hi', strtotime($post['pickup_time']));
            $access = $this->supportmodel->search('token_key',array('key'=>$key));
            if(!empty($access)){
              $post['login_id'] = $access->login_id;
              $user = $this->supportmodel->find_col('registration','panel',$access->login_id);
              if($picktime>$dateime){ 
                 if($access->level==0){
                    $data1 = array('pickup_time'=> $post['pickup_time'],'pickup_date'=> $post['pickup_date'], 'pickup_location'=> trim($post['pickup_location']),'expected_package_count'=> $post['package_count'],'pickup_id'=>'2456764','incoming_center_name'=>'Kolkata_Sonarpur_DC');  
                    $this->response(['status' => TRUE,'message' => 'Successfully Add Pickup Request','data' => $data1], REST_Controller::HTTP_OK); 
                 }
                 else {
                    $pickway = $this->supportmodel->search('pickup',array('nickname'=> $point,'login_id'=>$access->login_id));
                  if($pickway){ 
                    $create_url= 'https://track.delhivery.com/fm/request/new/'; 
                    $post['pickup_point'] = $pickway->id;  
                    $data = array('pickup_time'=> $post['pickup_time'],'pickup_date'=> $post['pickup_date'], 'pickup_location'=> trim($post['pickup_location']),'expected_package_count'=> $post['package_count']);  
                    $key = $this->supportmodel->search_col('b2b-partner','apikey',array("title"=>$user->panel))->apikey; 
                    $accesstoken ='Token '.$key;                       
                    $data_json = json_encode($data);
                    $output = $this->curlpost($create_url, $accesstoken, $data_json); 
                    if(!empty($output['pickup_id']) && !empty($output['success']) ){  
                       $post['pickup_id'] = $output['pickup_id'];
                       $post['incoming_center_name'] = $output['incoming_center_name'];
                       $post['pickup_date'] = $output['pickup_date'];
                       $post['pickup_time'] = $output['pickup_time'];
                       $this->supportmodel->insert('pickup_request',$post);  
                       $this->response(['status' => TRUE,'message' => 'Successfully Add Pickup Request','data' => $output], REST_Controller::HTTP_OK); 
                    }
                    else if(array_key_exists("pr_exist",$output)){
                         $num=  $this->supportmodel->getRows('pickup_request',array('pickup_id'=>$output['pickup_id'])); 
                         if($num==0){
                             $post['pickup_id'] = $output['pickup_id'];  
                             $post['incoming_center_name'] = '';
                             $this->supportmodel->insert('pickup_request',$post); 
                             $this->response(['status' => FALSE,'message' => 'Successfully Add Pickup Request','data' => $output], REST_Controller::HTTP_OK); 
                         }
                         else{  $this->response(['status' => FALSE,'message' => $output['data']['message'],'data' => $output], REST_Controller::HTTP_BAD_REQUEST);  } 
                        
                    }
                    else{  $this->response(['status' => FALSE,'message' => 'Failed','data' => $output], REST_Controller::HTTP_BAD_REQUEST);  }
                  } 
                  else { $this->response(['status' => FALSE,'message' => 'Pickup warehouse is not exist','data' => $output], REST_Controller::HTTP_BAD_REQUEST); }
                 }
              }
              else { $this->response(['status' => FALSE,'message' =>"Pickup time should be higher than current time"], REST_Controller::HTTP_BAD_REQUEST); }
           }
           else { $this->response(['status' => FALSE,'message' =>"Provide key is not valid."], REST_Controller::HTTP_BAD_REQUEST);}
        }
        else {  $this->response(['status' => FALSE,'message' =>"Provide complete  info to add pickup request."], REST_Controller::HTTP_BAD_REQUEST);}
    }

    public function divisor($panel,$login) {  
         $num = $this->supportmodel->getRows('matrix_charge',array('login_id'=> $login,'panel'=>$panel));
        if($num>0){$condition = "login_id='".$login."' and panel='".$panel."'";}
        else{$condition = "panel='".$panel."' and login_id=''";}
        return $this->supportmodel->search('matrix_charge',$condition);
    } 
    
    public function order_creation($token,$data_json) {
        $apiurl='https://btob.api.delhivery.com/v3/manifest';
        $accesstoken = 'Bearer '.$token;
        return   $output = $this->curlpost($apiurl, $accesstoken, $data_json);
    } 
    
    public function job_status($job_id,$token){
        $apiurl='https://btob.api.delhivery.com/v3/manifest?job_id='.trim($job_id);
        $accesstoken ='Bearer '.$token; 
        $output = $this->curlget($apiurl, $accesstoken);   
        $arr1["data"] = array();
        if($output['status']['type']=='Complete'){
           $arr = $output['status']['value']['waybills']; 
           foreach($arr as $arr){ array_push($arr1["data"], $arr['ident']); }
            $waybills= implode(',',$arr1["data"]);
            $lrnum= $output['status']['value']['lrnum'];
            $status= $output['status']['type'];
        }
        else {$status = $lrnum = $waybills=''; } 
        $res = array('status'=>$status,'lrnum'=>$lrnum,'waybills'=>$waybills);
        return $res;
      }

    public function entry_post(){  
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );
        
        if(!empty($response->key) && !empty($response->lrnum)){  
           $key = $response->key;
           $lrnum = $response->lrnum;
           $access = $this->supportmodel->search('token_key',array('key'=>$key));
           if(!empty($access)){
                  $order = $this->supportmodel->search('order_waybills',array('lrnum'=>$lrnum,'status'=>'Complete')); 
                  if(!empty($order)){
                      $address = $this->supportmodel->find('address',$order->customer_id); 
                     $this->response(['status' => TRUE,'data' => $order,'address'=>$address], REST_Controller::HTTP_OK); 
                 }
                 else { $this->response(['status' => FALSE,'message' =>"Wrong LR No."], REST_Controller::HTTP_BAD_REQUEST);}
            }
           else { $this->response(['status' => FALSE,'message' =>"Provide key is not valid."], REST_Controller::HTTP_BAD_REQUEST);}
        }
        else { $this->response(['status' => FALSE,'message' =>"Provide complete tracking info to track."], REST_Controller::HTTP_BAD_REQUEST);}
    }
    
     public function calculator_post() {
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );
        if(!empty($response->key) && !empty($response->origin) && !empty($response->destination) && !empty($response->weight) && !empty($response->mode) && !empty($response->invoice_value) && !empty($response->qty) && sizeof($response->length)>0 && sizeof($response->width)>0 && sizeof($response->height)>0 ){
            $key = $response->key;
            $access = $this->supportmodel->search('token_key',array('key'=>$key));
            if(!empty($access)){
             $pincode1 = $response->origin;
             $pincode2 = $response->destination;
             $weight1  = $response->weight;
             $mode  = $response->mode;
             if(!empty($response->profit)){ $profit = $response->profit;} else{$profit  = 0;}
             if(!empty($response->cod_amount)){ $cod_amount = $response->cod_amount;} else{$cod_amount = $response->invoice_value;  }
             if(!empty($response->insurance)){ $insurance_type = $response->insurance;} else{$insurance_type = 'No';  }
             $abc_type = 'No';  $fm_type = 'No';  
             $invoice_value  = $response->invoice_value;  
             $login_id = $access->login_id;
          
             $cs1 = $this->getState($pincode1);        
             $city1 = $cs1['city'];
             $state1 = $cs1['state'];
         
             $cs2 =  $this->getState($pincode2);
             $city2 = $cs2['city'];
             $state2 = $cs2['state']; 
           
             $qty=0;
             for($i=0;$i<sizeof($response->width);$i++){ $qty = (float)$response->qty[$i] + $qty; }
            
             $data = [];   
             if(!empty($state1) && !empty($state2)){
                 $user= $this->supportmodel->find_col('registration','gstpre,gstpercentage,bihar,delhivery,xpress,dtdc,panel_count,panel,fedex',$login_id);
                 $suffix=$this->suffix($login_id);
                 $gstpre=$user->gstpre; $percentage=$user->gstpercentage; 
                 $bihar = $user->bihar; $delhivery= $user->delhivery;
                 $dtdc= $user->dtdc; $xpress= $user->xpress;
                 
                 if($user->panel_count==1){$ct= "'".$user->panel."'";}
                 else if($user->panel_count==2){$ct = "'".$user->panel."','Delhivery Cargo'";}
                 else if($user->panel_count==4){$ct = "'".$user->panel."','Delhivery Dense'";}
                 else if($user->panel_count==5){$ct = "'Delhivery Cargo','Delhivery Dense'";}
                 else {$ct = "'".$user->panel."','Delhivery Dense','Delhivery Cargo'";}
          
                 $cc= "title IN (".$ct.",'Delhivery Lite')";
                    
                   $b2bpartner = $this->supportmodel->select_rows('b2b-partner','title,id,apikey','ASC',$cc); 
                   foreach ($b2bpartner as $b2bpartner){ 
                      if(!empty($suffix)){$b2bpanel= $b2bpartner->title." ".$suffix;}
                      else {$b2bpanel= $b2bpartner->title;}  
                      $res='';
                      $result = $this->b2bmatrix($b2bpartner->title);
                      $matrix = $result['matrix'];
                      $pname = $result['pname'];
                      $pp = $result['pp']; 
                     
                      $info = $this->divisor($b2bpanel,$login_id);
                      $oda_charge = explode(',',$info->oda);
                      $rov_charge = explode(',',$info->rov);               
                      $hand_charge = explode(',',$info->handling);
                      $abc_charge = explode(',',$info->abc);  
                      $fm_charge = explode(',',$info->fm);  
                      
                      $service = $this->b2bservice($pincode1,$pincode2, $pp,$res,$state2,$pname,$bihar);  
                      if($service=='Yes'){ 
                         $weight2=$handling=0;
                         for($i=0;$i<sizeof($response->width);$i++){
                             $w = (float)$response->width[$i]*(float)$response->length[$i] * (float)$response->height[$i]/$info->divisor;
                             $weight2 = (float)$response->qty[$i]*$w + $weight2;  
                             $hand_charge2=0;
                             $handling =  $handling + $this->handling($w,$pname,(float)$response->qty[$i],$hand_charge[0],$hand_charge[1],$hand_charge2);
                         }
                         $zon = $this->b2b_zone($state1, $state2,$city1,$city2,$b2bpartner->title,$matrix,$pp,$pincode1,$pincode2,$login_id); 
                         $zone1= $zon['zone1']; $zone2= $zon['zone2']; 
            
                        if(!empty($zone1) && !empty($zone2)){ 
                           $price = $this->price($zone1, $zone2,$b2bpanel,$zon['table'],$login_id);          
             
                           if($weight1>$weight2){$weight3 = $weight1;} else {$weight3 = $weight2;}
                           if($weight3>$info->weight){$weight = ceil($weight3);} else {$weight = $info->weight;}
                           
                           if($handling==0 || $qty==1){
                               $w= $weight/$qty; 
                               $hand_charge2=0;
                               $handling1 = $this->handling($w,$pname,$qty,$hand_charge[0],$hand_charge[1],$hand_charge2);
                              if($handling1>$handling){$handling=$handling1;}
                            }
                            
                            $charge = $price*$weight; $kmsg='kg';   
                            $fuel = $charge*$info->fsc/100;    
                            if($insurance_type=='Yes'){
                                $ins_charge = explode(',',$info->insurance); 
                                $rov = $invoice_value*$ins_charge[0]/100;
                                if(sizeof($ins_charge)>1 && !empty($ins_charge[1]) && $ins_charge[1]>$rov){$rov=$ins_charge[1];}
                            }
                            else {
                                $rov = $invoice_value*$rov_charge[0]/100;
                                if(sizeof($rov_charge)>1 && !empty($rov_charge[1]) && $rov_charge[1]>$rov){$rov=$rov_charge[1];}
                            }
                            if($fm_type=='No' && sizeof($fm_charge)>0 && !empty($fm_charge[0])){ 
                                $fm = $weight*$fm_charge[0];
                                if(sizeof($fm_charge)>1 && !empty($fm_charge[1]) && $fm_charge[1]>$fm){$fm=$fm_charge[1];}
                            }
                            else { $fm=0; }
                            
                            if($abc_type=='Yes' && sizeof($abc_charge)>0 && !empty($abc_charge[0])){
                                $abc = $weight*$abc_charge[0];
                                if(sizeof($abc_charge)>1 && !empty($abc_charge[1]) && $abc_charge[1]>$abc){$abc=$abc_charge[1];}
                            }
                            else { $abc=0; }
                            
                            $green=0;
                            $oda= $this->b2boda($pincode2,$pp, $weight,$oda_charge,$res,$pname);
                            $total = $charge + $fuel + $rov + $oda + $info->docket + $handling + $green + $fm + $abc;
                     
                            if($mode!='Prepaid'){
                                $topay = $info->topay;
                                if(empty($cod_amount)){ $cod= $total+$total*$percentage/100; if($mode=='Franchise-ToPay'){$cod = $cod + $profit;} }
                                else { $cod=$cod_amount;}
                                $per=0.2; 
                                
                                $tp= $cod*$per/100;
                                if($tp>$topay){$topay=$tp;} 
                                $total = $total + $topay;
                            }else{$topay=$cod_amount=0;}
                            $min = $this->mincost($b2bpanel,$login_id); 
                            
                            if($total<$min){$total=$min;}
                            if($gstpre=='No'){$gst=0;} else{$gst = $total*$percentage/100;} 
                            $grand=  $total + $gst;
                            
                            if($mode=='COD'){$cod1= $cod_amount;}
                            else if($mode=='To-Pay'){$cod1= $grand;}
                            else if($mode=='Franchise-ToPay'){$cod1= $grand+$profit;}
                            else {$cod1=$cod_amount;}
                
                            if($cod1>100000){$seen=0;}
                            else {$seen=1;}
                            if($seen){
                                $item = array(
                                    "panel" => $b2bpartner->title,
                                    "total" => "".round($grand,2),
                                    "charged_weight" => $weight,
                                    "vol_weight" => "".round($weight2,2),
                                    "min_amt"  => $min.'+ GST',
                                    "rate" => "".round($price,2),
                                    "weight_charge" => "".round($charge,2),
                                    "unit"  => $kmsg,
                                    "docket" => $info->docket,
                                    "fuel"  => "".round($fuel,2),
                                    "rov" => "".round($rov,2),
                                    "oda"    => "".round($oda,2),
                                    "fm"    => "".round($fm,2),
                                    "green"    => "".round($green,2),
                                    "abc"    => "".round($abc,2),
                                    "cod_charge"    => "".round($topay,2),
                                    "handling"    => "".round($handling,2),
                                    "gst"    => "".round($gst,2), 
                                );
                                array_push($data, $item);  
                            }
                        }
                     }
                  }
               $this->response(['status' => TRUE,'data' => $data], REST_Controller::HTTP_OK);
           }
           else { $this->response(['status' => FALSE,'message' => "Please check the origin/destination pincode."], REST_Controller::HTTP_OK);}
         }
          else { $this->response(['status' => FALSE,'message' => "Provide key is not valid."], REST_Controller::HTTP_OK);}
        }
        else {  
           if(empty($response->key)){$field='API Key';}
           else if(empty($response->mode)){$field='Payment Mode';}
           else if(empty($response->origin)){$field='Origin Pincode';}
           else if(empty($response->weight)){$field='Weight';}
           else if(empty($response->qty)){$field='qty';}
           else if(sizeof($response->length)==0){$field='Length';}
           else if(sizeof($response->width)==0){$field='Width';}
           else if(sizeof($response->height)==0){$field='Height';}
           else if(empty($response->destination)){$field='Destination';}
           else if(empty($response->invoice_value)){$field='Invoice Value';}
           $this->response(['status' => FALSE,'message' => $field." is Mandatory."], REST_Controller::HTTP_OK);
        }
    }    
 }