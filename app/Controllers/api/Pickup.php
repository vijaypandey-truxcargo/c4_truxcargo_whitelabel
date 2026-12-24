<?php  
    include("Apic.php");   
    use Restserver\Libraries\REST_Controller;
    
    class Pickup extends Apic{
        function __construct() {           
            parent::__construct(); 

        }
        public function point_post(){  
            $inputJSON = file_get_contents('php://input');
            $response = json_decode( $inputJSON );
            if(!empty($response->userid) && !empty($response->pincode) && !empty($response->city) && !empty($response->state)  && !empty($response->address) && !empty($response->name)&& !empty($response->phone) && !empty($response->email) && !empty($response->point_name)){   
               $post = [
                 'login_id' => $response->userid,
                 'nickname' => $response->point_name,
                 'name' => $response->name,
                 'phone' => $response->phone,
                 'address' => $response->address,
                 'pincode' => $response->pincode,
                 'city' => $response->city,
                 'state' => $response->state,
               ];
               
               $apiurl = 'https://track.delhivery.com/api/backend/clientwarehouse/create/';
               $data = array(
                     'phone'=> $post['phone'],
                     'city'=> $post['city'],
                     'name'=> $post['nickname'],
                     'pin'=> $post['pincode'],
                     'address'=> $post['address'],
                     'country'=> 'India',
                     'email'=> $response->email,
                     'registered_name'=> $post['nickname'],
                     'return_address'=> $post['address'],
                     'return_pin'=> $post['pincode'],
                     'return_city'=> $post['city'],
                     'return_state'=> $post['state'],
                     'return_country'=> 'India'); 
                     
                $data_json = json_encode($data);
                
                $cond = "title IN ('Delhivery','Delhivery Cargo','Delhivery Lite')";
                $api = $this->supportmodel->select_rows('b2b-partner','jwt','ASC',$cond);    
               
                foreach ($api as $api){
                    $token = $api->jwt;
                    $accesstoken = 'Bearer '.$token;
                    $b2b = $this->curlpost($apiurl,$accesstoken,$data_json);
                }
                
                ///--------------B2C--------------------//
        
                
                $condition = "api!='' and partner like '%Delhivery%'";
                $key = $this->supportmodel->select_rows('partner','api','ASC',$condition); 
                
                foreach ($key as $key){
                    $k = $key->api;
                    $accesstoken1 ='Token '.$k; 
                    $output = $this->curlpost($apiurl,$accesstoken1,$data_json);
                } 
                
                if((array_key_exists("success",$output) && $output['success']==true) || $b2b['success']){
                   $id = $this->supportmodel->insert('pickup', $post);  
                   if($id){ $this->response(['status' => TRUE,'message' => 'Successfully Added Pickup Point'], REST_Controller::HTTP_OK); }
                   else { $this->response(['status' => FALSE,'message' => 'Failed'], REST_Controller::HTTP_OK); }
                }
                else{ 
                    $msg= $output['error'][0];
                     $this->response(['status' => FALSE,'message' => $msg], REST_Controller::HTTP_OK);
                }
            }
            else {
                if(empty($response->userid)){$field='UserID';}
                else if(empty($response->point_name)){$field='Pickup Point Name';}
                else if(empty($response->name)){$field='Name';}
                else if(empty($response->phone)){$field='Contact No';}
                else if(empty($response->email)){$field='Email Id';}
                else if(empty($response->pincode)){$field='Pincode';}
                else if(empty($response->city)){$field='City';}
                else if(empty($response->state)){$field='State';}
                else if(empty($response->address)){$field='Address';}
                $this->response(['status' => FALSE,'message' => $field." is Mandatory."], REST_Controller::HTTP_OK);
            }
        }
        
        public function list_post(){  
            $inputJSON = file_get_contents('php://input');
            $response = json_decode( $inputJSON );
            if(!empty($response->userid) && !empty($response->page)){  
                $page = ($response->page-1)*10;
                $con = "login_id='".$response->userid."' and status!='Delete'";
                 if(!empty($response->search)){$con.= " and (nickname like '%".$response->search."%' || pincode like '%".$response->search."%') ";}
                $data["total_rows"] = $this->supportmodel->getRows('pickup',$con);
                $data['data'] = $this->supportmodel->show_limit('pickup',10, $page,'DESC',$con);
                $this->response(['status' => TRUE,'data' => $data], REST_Controller::HTTP_OK);
            }
            else {
                if(empty($response->userid)){$field='UserID';}
                else if(empty($response->page)){$field='Page';}
                $this->response(['status' => FALSE,'message' => $field." is Mandatory."], REST_Controller::HTTP_OK);
            }
        }
        
        public function details_get($id){  
            if(!empty($id)){  
                $data = $this->supportmodel->find('pickup',$id);
                $this->response(['status' => TRUE,'data' => $data], REST_Controller::HTTP_OK);
            }
            else {
                $this->response(['status' => FALSE,'message' => "ID is Mandatory."], REST_Controller::HTTP_OK);
            }
        }
        public function onoff_post(){  
            $inputJSON = file_get_contents('php://input');
            $response = json_decode( $inputJSON );
            if(!empty($response->id) && !empty($response->status)){  
                $this->supportmodel->update('pickup',array('status'=>$response->status),$response->id);
                $this->response(['status' => TRUE,'data' => "Successfully Updated."], REST_Controller::HTTP_OK);
            }
            else {
                if(empty($response->id)){$field='ID';}
                else if(empty($response->status)){$field='Status';}
                $this->response(['status' => FALSE,'message' => $field." is Mandatory."], REST_Controller::HTTP_OK);
            }
        }
        
        public function delete_post(){  
            $inputJSON = file_get_contents('php://input');
            $response = json_decode( $inputJSON );
            if(!empty($response->id)){  
                $this->supportmodel->update('pickup',array('status'=>'Delete'),$response->id);
                $this->response(['status' => TRUE,'data' => "Successfully Deleted."], REST_Controller::HTTP_OK);
            }
            else {
                if(empty($response->id)){$field='ID';}
                $this->response(['status' => FALSE,'message' => $field." is Mandatory."], REST_Controller::HTTP_OK);
            }
        }
        
        public function warehouse_post(){  
            $inputJSON = file_get_contents('php://input');
            $response = json_decode( $inputJSON );
            if(!empty($response->userid)){  
                $data =  $this->supportmodel->select_rows('pickup','id,nickname,address,pincode','ASC',array('login_id'=> $response->userid,'status'=>'On'));
                $this->response(['status' => TRUE,'data' => $data], REST_Controller::HTTP_OK);
            }
            else {
                if(empty($response->userid)){$field='User ID';}
                $this->response(['status' => FALSE,'message' => $field." is Mandatory."], REST_Controller::HTTP_OK);
            }
        }
        public function partner_post(){  
            $inputJSON = file_get_contents('php://input');
            $response = json_decode( $inputJSON );
            if(!empty($response->userid)){  
                $user = $this->supportmodel->find_col('registration','panel,panel_count',$response->userid);
                $key = $this->supportmodel->select_rows('partner','id,partner','ASC'," partner like '%Delhivery%'  and api!=''");
                $data=array();
              
                if($user->panel_count==1){ 
                    if($user->panel=='Delhivery Dense'){$name='Delhivery Dense';}else{$name = $user->panel;}
                    array_push($data,array('panel'=>$user->panel,'name'=>$name));
                    if($user->panel!='Delhivery Lite'){ array_push($data,array('panel'=>'Delhivery Lite','name'=>'Delhivery Lite')); }
                }
                else if($user->panel_count==2){
                    array_push($data,array('panel'=>'Delhivery Cargo','name'=>'Delhivery Cargo'));
                    array_push($data,array('panel'=>'Delhivery Lite','name'=>'Delhivery Lite')); 
                }
                else if($user->panel_count==3){ 
                     array_push($data,array('panel'=>'Delhivery Lite','name'=>'Delhivery Lite')); 
                     array_push($data,array('panel'=>'Delhivery Dense','name'=>'Delhivery Dense'));
                     array_push($data,array('panel'=>'Delhivery Economy','name'=>'Delhivery Economy'));
                     array_push($data,array('panel'=>'Delhivery Cargo','name'=>'Delhivery Cargo'));
                } 
                else if($user->panel_count==4){
                    array_push($data,array('panel'=>'Delhivery Lite','name'=>'Delhivery Lite')); 
                    array_push($data,array('panel'=>'Delhivery Dense','name'=>'Delhivery Dense'));
                }
                else if($user->panel_count==5){
                    array_push($data,array('panel'=>'Delhivery Cargo','name'=>'Delhivery Cargo')); 
                    array_push($data,array('panel'=>'Delhivery Dense','name'=>'Delhivery Dense'));
                } 
                
                foreach($key as $key){
                     array_push($data,array('panel'=>$key->id,'name'=>$key->partner));
                }
               
                $this->response(['status' => TRUE,'data' => $data], REST_Controller::HTTP_OK);
            }
            else {
                if(empty($response->userid)){$field='User ID';}
                $this->response(['status' => FALSE,'message' => $field." is Mandatory."], REST_Controller::HTTP_OK);
            }
        }
        public function slot_get(){  
            $data=array();
            array_push($data,array('value'=>'13:00','title'=>'01:00 pm - 03:00 pm'));
            array_push($data,array('value'=>'16:00','title'=>'03:00 pm - 06:00 pm'));
            $this->response(['status' => TRUE,'data' => $data], REST_Controller::HTTP_OK);
        }
        
        public function request_post(){ 
               
                $inputJSON = file_get_contents('php://input');
                $response = json_decode($inputJSON);
            
                if(!empty($response->userid) && !empty($response->pickup_point) && !empty($response->panel) && !empty($response->package_count) && !empty($response->pickup_date) && !empty($response->service) && !empty($response->pickup_time) && isset($response->weight) && is_numeric($response->weight) && (float)$response->weight > 0){
                    
                    
                    $skip_panels = ['critical log', 'xpressbees'];

                    $panel = strtolower(trim($response->panel));

                    if(in_array($panel, $skip_panels)){
                        $this->response([
                            'status' => FALSE,
                            'message' => 'No need to generate pickup request for this panel'
                        ], REST_Controller::HTTP_OK);
                        exit;
                    }

                    $adminSignature = hash_hmac(
                        'sha256',
                        $response->userid.'|'.$response->service,
                        (string) config_item('encryption_key')
                    );
                    $isAdminPickup = (($response->vendor_source ?? '') === 'admin_service')
                        && !empty($response->vendor_signature)
                        && hash_equals($adminSignature, (string) $response->vendor_signature);

                    $autoPickupSignature = hash_hmac(
                        'sha256',
                        'order_creation|'.$response->userid.'|'.$response->service.'|'.$response->panel.'|'.$response->pickup_point,
                        (string) config_item('encryption_key')
                    );
                    $isAutoPickup = (($response->vendor_source ?? '') === 'order_creation')
                        && !empty($response->vendor_signature)
                        && hash_equals($autoPickupSignature, (string) $response->vendor_signature)
                        && (strpos($panel, 'bluedart') !== false || strpos($panel, 'delhivery') !== false);

                    // Automatic booking pickups use the shipment vendor directly.
                    // Admin pickup uses any vendor assigned to the service. The client
                    // pickup form uses its configured pickup_request_vendor_id when set.
                    if (!is_numeric($response->panel) && !$isAutoPickup) {
                        $serviceId = (int) $response->service;
                        $customerId = (int) $response->userid;
                        $serviceRow = $this->supportmodel->search_col('service', 'id,vendor', ['id' => $serviceId]);
                        $charge = null;
                        if ($serviceRow && !$isAdminPickup) {
                            $this->db->from('customer_service_charge');
                            $this->db->where('service_id', $serviceId);
                            $this->db->where('status', 1);
                            $this->db->where("FIND_IN_SET(".$customerId.", customer_id) !=", 0);
                            $this->db->order_by('id', 'DESC');
                            $charge = $this->db->get()->row();
                        }

                        $allowedVendorIds = [];
                        if ($isAdminPickup) {
                            if (!empty($serviceRow->vendor)) {
                                $allowedVendorIds = array_filter(array_map('intval', explode(',', $serviceRow->vendor)));
                            }
                        } elseif (!empty($charge->pickup_request_vendor_id) && !empty($serviceRow->vendor)) {
                            $configuredPickupVendorId = (int) $charge->pickup_request_vendor_id;
                            $serviceVendorIds = array_filter(array_map('intval', explode(',', $serviceRow->vendor)));
                            if (in_array($configuredPickupVendorId, $serviceVendorIds, true)) {
                                $allowedVendorIds[] = $configuredPickupVendorId;
                            }
                        }
                        $allowedVendorNames = [];
                        if (!empty($allowedVendorIds)) {
                            $this->db->select('name');
                            $this->db->from('vendor');
                            $this->db->where_in('id', $allowedVendorIds);
                            $allowedVendorNames = $this->db->get()->result();
                        }
                        $isAllowed = false;
                        foreach ($allowedVendorNames as $allowedVendor) {
                            if (strcasecmp(trim($allowedVendor->name), trim($response->panel)) === 0) {
                                $isAllowed = true;
                                break;
                            }
                        }
                        if (!$isAllowed) {
                            $this->response([
                                'status' => FALSE,
                                'message' => 'Select the configured Pickup Request Vendor for this service.'
                            ], REST_Controller::HTTP_OK);
                            exit;
                        }
                    }
              
                    $post = [
                        'login_id' => $response->userid,
                        'pickup_point' => $response->pickup_point,
                        'panel' => $response->panel,
                        'package_count' => $response->package_count,
                        'pickup_date' => $response->pickup_date, 
                        'pickup_time' => $response->pickup_time,
                        'date' => date('Y-m-d H:i:s'),
                    ];
                    if ($this->db->field_exists('weight', 'pickup_request')) {
                        $post['weight'] = (float) $response->weight;
                    }
                      //echo '<pre>';print_r($post); die();
                    $panel = strtolower(trim($post['panel']));
              
                    $point = $response->pickup_point;
                    $dateime = date('YmdHi');
                    $picktime = date('Ymd', strtotime($post['pickup_date'])) . date('Hi', strtotime($post['pickup_time']));
            
                    $b2c = $this->supportmodel->getRows('b2c_waybills',[
                        'login_id'=> $response->userid,
                        'status'=>'Manifested',
                        'ship_with'=>$post['panel']
                    ]);
            
                    if(is_numeric($post['panel']) && $b2c==0){
                        $this->response(['status'=>FALSE,'message'=>'First Manifest order to generate pickup request.'], REST_Controller::HTTP_OK);
                    }
                    else if($picktime > $dateime){
            
                        $pickupData = $this->supportmodel->search_col('pickup','*',['id'=>$point]);
            
                        if(empty($pickupData)){
                            $this->response([
                                'status'=>FALSE,
                                'message'=>'Invalid Pickup Point'
                            ], REST_Controller::HTTP_OK);
                            exit;
                        }
            
                        $post['pickup_location'] = $pickupData->nickname;
            
                        if(is_numeric($post['panel'])){
                            
                            $data = [
                                'pickup_time'=> $post['pickup_time'],
                                'pickup_date'=> $post['pickup_date'],
                                'pickup_location'=> trim($post['pickup_location']),
                                'expected_package_count'=> $post['package_count']
                            ];
            
                            $create_url = 'https://track.delhivery.com/fm/request/new/';
                            $key = $this->supportmodel->find_col('partner','api',$post['panel'])->api;
                            $accesstoken = 'Token '.$key;
            
                            $output = $this->curlpost($create_url, $accesstoken, json_encode($data));
                        }
                        // else if(in_array($panel, ['bluedart air','bluedart surface'])){
                           else if(strpos(strtolower($post['panel']), 'bluedart') !== false){
            
                            $ProductCode = ($panel == 'bluedart surface') ? 'E' : 'A';
                            
                            if($ProductCode == 'E'){
                                $chk_panel = 'Bluedart Surface';
                            }else{
                                $chk_panel = 'Bluedart Air';
                            }
                            
                            $jwtRow = $this->supportmodel->search_col('b2b-partner','*',['title'=>$chk_panel]);
            
                            if(empty($jwtRow)){
                                $this->response([
                                    'status'=>FALSE,
                                    'message'=>'BlueDart config missing'
                                ], REST_Controller::HTTP_OK);
                                exit;
                            }
            
                            $jwt = $jwtRow->jwt;
                            $api = $jwtRow;
            
                            $payload = [
                                "request" => [
                                    "AWBNo" => [""],
                                    "AreaCode" => "BOM",
                                    "CISDDN" => false,
                                    "ContactPersonName" => $pickupData->name,
                                    "CustomerAddress1" => $pickupData->address,
                                    "CustomerCode" => "438185",
                                    "CustomerName" => $pickupData->name,
                                    "CustomerPincode" => $pickupData->pincode,
                                    "CustomerTelephoneNumber" => $pickupData->phone,
                                    "DoxNDox" => "N",
                                    "EmailID" => "",
                                    "IsForcePickup" => false,
                                    "IsReversePickup" => false,
                                    "MobileTelNo" => $pickupData->phone,
                                    "NumberofPieces" => $post['package_count'],
                                    "OfficeCloseTime" => "1800",
                                    "PackType" => "",
                                    "ProductCode" => $ProductCode,
                                    "ReferenceNo" => $pickupData->nickname,
                                    "Remarks" => "",
                                    "RouteCode" => "",
                                    "ShipmentPickupDate" => "/Date(" . (strtotime($post['pickup_date']) * 1000) . ")/",
                                    "ShipmentPickupTime" => date('Hi', strtotime($post['pickup_time'])),
                                    "SubProducts" => ["E-Tailing"],
                                    "VolumeWeight" => 0.5,
                                    "WeightofShipment" => 0.5,
                                    "isToPayShipper" => true
                                ],
                                "profile" => [
                                    "Api_type" => "S",
                                    "LicenceKey" => $api->apikey,
                                    "LoginID" => $api->username
                                ]
                            ];
                            
            
                            $ch = curl_init("https://apigateway.bluedart.com/in/transportation/pickup/v1/RegisterPickup");
            
                            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                            curl_setopt($ch, CURLOPT_POST, true);
                            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            
                            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                                "Content-Type: application/json",
                                "accept: application/json",
                                "JWTToken: ".$jwt
                            ]);
            
                            $responseCurl = curl_exec($ch);
            
                            if(curl_errno($ch)){
                                $this->response([
                                    'status' => FALSE,
                                    'message' => 'Curl Error: '.curl_error($ch)
                                ], REST_Controller::HTTP_OK);
                                exit;
                            }
            
                            $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                            curl_close($ch);
            
                            $bd_response = json_decode($responseCurl, true);
            
                            if($httpcode != 200){

                                $errorCode = $bd_response['error-response'][0]['StatusInformation'] ?? 'Something went wrong';
                            
                                if($errorCode == 'InvalidAreaScNotInRegion'){
                                    $errorCode = 'Pickup location is not serviceable for selected BlueDart service.';
                                }
                            
                                $this->response([
                                    'status' => FALSE,
                                    'message' => $errorCode
                                ], REST_Controller::HTTP_OK);
                                exit;
                            }
            
                            if(
                                isset($bd_response['RegisterPickupResult']['IsError']) &&
                                $bd_response['RegisterPickupResult']['IsError'] == false &&
                                $bd_response['RegisterPickupResult']['Status'][0]['StatusCode'] == 'InsertSuccess'
                            ){
                                //  log_message('error', 'BlueDart pickup success response: '.(string) $responseCurl);
                                $output = [
                                    'pickup_id' => $bd_response['RegisterPickupResult']['TokenNumber'],
                                    'data' => ['message' => 'Pickup Created (BlueDart)']
                                ];
                            } else {
                                $output = [
                                    'data' => [
                                        'message' => $bd_response['RegisterPickupResult']['Status'][0]['StatusInformation'] ?? 'BlueDart Error'
                                    ]
                                ];
                            }
                        }
                        else {
            
                            $data = [
                                'start_time'=> $post['pickup_time'].":00",
                                'pickup_date'=> $post['pickup_date'],
                                'client_warehouse'=> trim($post['pickup_location']),
                                'expected_package_count'=> $post['package_count']
                            ];
            
                            $key = $this->supportmodel->search_col('b2b-partner','jwt',['title'=>$post['panel']])->jwt;
                            $create_url = 'https://ltl-clients-api.delhivery.com/pickup_requests/';
                            $accesstoken = 'Bearer '.$key;
            
                            $output1 = $this->curlpost($create_url, $accesstoken, json_encode($data));
            
                            if($output1['success']){
                                $output = $output1['data'];
                            } else {
                                $output['data']['message'] = $output1['error']['message'];
                            }
                        }
            
                        if(array_key_exists("pickup_id",$output)){
                            $post['pickup_id'] = $output['pickup_id'];
                            $post['incoming_center_name'] = $output['incoming_center_name'] ?? '';
                            $post['service_id'] = $response->service;
            
                            $this->supportmodel->insert('pickup_request',$post);
                            // $this->send_pickup_mail($response->userid,$response->pickup_point,$response->panel,$response->package_count,$response->pickup_date,$response->pickup_time,$response->service, $post['pickup_id']);
                             if (!$this->send_pickup_mail($response->userid,$response->pickup_point,$response->panel,$response->package_count,$response->pickup_date,$response->pickup_time,$response->service, $post['pickup_id'], $response->weight ?? null)) {
                                log_message('error', 'Pickup notification email failed for pickup '.$post['pickup_id']);
                            }
            
                            $this->response([
                                'status'=>TRUE,
                                'message'=>'Successfully Add Pickup Request'
                            ], REST_Controller::HTTP_OK); 
                        }
                        else {
                            $msg = $output['data']['message'] ?? 'Failed, Try Later!';
                            $this->response(['status'=>FALSE,'message'=>$msg], REST_Controller::HTTP_OK);
                        }
                    }
                    else {
                        $this->response(['status'=>FALSE,'message'=>'Pickup time should be higher than current time'], REST_Controller::HTTP_OK);
                    }
                }
                else {
                     $field = '';
                    if(empty($response->userid)) $field='UserID';
                    else if(empty($response->pickup_point)) $field='Pickup Point Name';
                    else if(empty($response->panel)) $field='Panel';
                    else if(empty($response->package_count)) $field='Package_count';
                    else if(!isset($response->weight) || !is_numeric($response->weight) || (float)$response->weight <= 0) $field='Valid Weight';
                    else if(empty($response->pickup_date)) $field='Pickup_date';
                    else if(empty($response->pickup_time)) $field='Pickup_time';
            
                    $this->response(['status'=>FALSE,'message'=>$field." is Mandatory."], REST_Controller::HTTP_OK);
                }
            }
            
public function send_pickup_mail($user_id,$pickup_point,$panel,$package_count,$pickup_date,$pickup_time,$service_id,$pickup_id,$weight = null)
{
    $this->load->helper('email_configuration');
    $pickway = $this->supportmodel->find_col('pickup', 'name,address,pincode,city,state,phone', $pickup_point);
    // Customer Details
    $cus_details = $this->supportmodel->find_col('registration', 'email,company', $user_id);
     // service Details
     $ser_details = $this->supportmodel->find_col('service', 'name,mode', $service_id);
    if (!$pickway || !$cus_details || !$ser_details || empty($cus_details->email)) {
        log_message('error', 'Pickup notification: pickup, customer, service or recipient details are missing.');
        return false;
    }
    // Company Name
    $company_name = 'NA';
    if (!empty($cus_details->company) && ctype_digit((string) $cus_details->company)) {
        $company = $this->supportmodel->find_col(
            'company',
            'name',
            $cus_details->company
        );
        if (!empty($company)) {
            $company_name = $company->name;
        }
    }
    if ($company_name === 'NA' && !empty($cus_details->company)) {
        $company_name = (string) $cus_details->company;
    }

    // Email Table Message
    $message = '
        <p>
            Dear Sir/Madam,
        </p>
        <p>
            Kindly arrange a Pick up for the below details urgently.
            Please make sure the pickups are done as per the confirmed scheduled date,
            also request you to share the AWB details for the same.
        </p>
        <p>
            In case of any query, you may please write back to us or alternatively can
            contact our customer support team.
        </p>
        <br>
        <p>Pick-up Token# '.html_escape((string) $pickup_id).'</p><table align="right" border="1" cellspacing="0" cellpadding="2" width="405" style="width:405px; max-width:100%; border-collapse:collapse; font-family:Arial; font-size:10px;">
            <tr>
                <td colspan="4" style="background:#f2f2f2;">
                    PICK UP REQUEST:-
                </td>
            </tr>
            <tr>
                <td colspan="2">CONSIGNOR</td>
                <td colspan="2">CONSIGNEE</td>
            </tr>
            <tr>
                <td>PERSON NAME</td>
                <td>'.html_escape((string) $pickway->name).'</td>
                <td>PERSON NAME</td>
                <td></td>
            </tr>
            <tr>
                <td>COMPANY NAME</td>
                <td>'.html_escape((string) $company_name).'</td>
                <td>COMPANY NAME</td>
                <td></td>
            </tr>
            <tr>
                <td>ADDRESS 1</td>
                <td>'.html_escape((string) $pickway->address).'</td>
                <td>ADDRESS 1</td>
                <td></td>
            </tr><tr><td>ADDRESS 2</td><td></td><td>ADDRESS 2</td><td></td></tr><tr><td>ADDRESS 3</td><td></td><td>ADDRESS 3</td><td></td></tr>
            <tr>
                <td>ZIP / PIN CODE</td>
                <td>'.html_escape((string) $pickway->pincode).'</td>
                <td>ZIP / PIN CODE</td>
                <td></td>
            </tr>
            <tr>
                <td>CITY</td>
                <td>'.html_escape((string) $pickway->city).'</td>
                <td>CITY</td>
                <td></td>
            </tr>
            <tr>
                <td>STATE</td>
                <td>'.html_escape((string) $pickway->state).'</td>
                <td>STATE</td>
                <td></td>
            </tr><tr><td>COUNTRY</td><td></td><td>COUNTRY</td><td></td></tr>
            <tr>
                <td>PHONE NUMBER</td>
                <td>'.html_escape((string) $pickway->phone).'</td>
                <td>PHONE NUMBER</td>
                <td></td>
            </tr>
            <tr>
                <td>EMAIL ADDRESS</td>
                <td>'.html_escape((string) $cus_details->email).'</td>
                <td>EMAIL ADDRESS</td>
                <td></td>
            </tr>
            <tr>
                <td>PICK UP DATE</td>
                <td>'.date('d/m/Y', strtotime($pickup_date)).'</td>
                <td>BOOKING NUMBER</td>
                <td></td>
            </tr>
            <tr>
                <td>NO OF BOXES</td>
                <td>'.html_escape((string) $package_count).'</td>
                <td>SERVICE TYPE</td>
                <td>'.html_escape((string) $ser_details->name).'</td>
            </tr>
            <tr>
                <td>MODE</td>
                <td>'.html_escape((string) $ser_details->mode).'</td>
                <td>REFERENCE #</td>
                <td>'.html_escape((string) $pickup_id).'</td>
            </tr><tr><td>COMODITY</td><td></td><td>SPECIAL INSTRUCTION</td><td></td></tr>
            <tr>
                <td>PICK UP TIME</td>
                <td>'.date('h:i A', strtotime($pickup_time)).'</td>
                <td>E WAY BILL NUMBER</td>
                <td></td>
            </tr>
        <tr><td>WEIGHT</td><td>'.($weight !== null ? html_escape((string) $weight).' KG' : '').'</td><td>PROJECT NAME</td><td></td></tr>
        <tr><td colspan="4">SPECIAL HANDLING:-</td></tr>
        </table>
        <div style="clear:both;"></div>
        <p style="padding-top:28px; font-family:Arial; font-size:10px;">Note: Please ensure the shipment is picked up by the scheduled pick up date &amp; time along with the Shipment invoice and Eway bill documents.</p>
                            ';
    return send_configured_email($cus_details->email, 'Pickup Request Mail', $message);
}

 

            
          
            
            //   public function test_get(){
            //     //   public function send_pickup_mail($user_id,$pickup_point,$panel,$package_count,$pickup_date,$pickup_time,$service_id,$pickup_id)
            //     $this->send_pickup_mail(562,32,'Bluedart Surface','2026-05-20','13:00',1,1,'tstname');
            // }
        
        // public function request_post(){ 
        //      $inputJSON = file_get_contents('php://input');
        //     $response = json_decode( $inputJSON );
         
        //     if(!empty($response->userid) && !empty($response->pickup_point) && !empty($response->panel) && !empty($response->package_count)  && !empty($response->pickup_date) && !empty($response->service) && !empty($response->pickup_time)){
                
        //         if(strtolower(trim($response->panel)) == 'critical log'){
        //             $this->response([
        //                 'status' => FALSE,
        //                 'message' => 'No need to generate pickup request for Critical Log'
        //             ], REST_Controller::HTTP_OK);
        //             exit;
        //         }
                
        //       $post = [
        //          'login_id' => $response->userid,
        //          'pickup_point' => $response->pickup_point,
        //          'panel' => $response->panel,
        //          'package_count' => $response->package_count,
        //          'pickup_date' => $response->pickup_date,
        //          'pickup_time' => $response->pickup_time,
        //          'date' =>date('Y-m-d H:i:s'),
        //       ];
        //       $point=  $response->pickup_point;
        //       $dateime =date('YmdHi');
        //       $picktime = date('Ymd', strtotime($post['pickup_date'])).date('Hi', strtotime($post['pickup_time']));        
        //       $b2c = $this->supportmodel->getRows('b2c_waybills',array('login_id'=> $response->userid,'status'=>'Manifested','ship_with'=>$post['panel']));
               
        //       if(is_numeric($post['panel']) && $b2c==0){
        //           $this->response(['status' => FALSE,'message' => 'First Manifest order to generate pickup request.'], REST_Controller::HTTP_OK);
        //       }
        //       else if($picktime>$dateime && !empty($post['panel']) && !empty($post['pickup_point'])){
        //             $pickway = $this->supportmodel->find_col('pickup','nickname',$point);
        //             $post['pickup_location'] = $pickway->nickname; 
                    
                  
        //           if(is_numeric($post['panel'])){
        //                 $data = array('pickup_time'=> $post['pickup_time'],'pickup_date'=> $post['pickup_date'], 'pickup_location'=> trim($post['pickup_location']),'expected_package_count'=> $post['package_count']);  
        //                 $create_url= 'https://track.delhivery.com/fm/request/new/';
        //                 $key = $this->supportmodel->find_col('partner','api',$post['panel'])->api;
        //                 $accesstoken ='Token '.$key;  
        //                 $data_json = json_encode($data);
        //                 $output = $this->curlpost($create_url, $accesstoken, $data_json); 
        //             }
        //             else {
        //               $data = array('start_time'=> $post['pickup_time'].":00",'pickup_date'=> $post['pickup_date'], 'client_warehouse'=> trim($post['pickup_location']),'expected_package_count'=> $post['package_count']);  
        //               $key = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$post['panel']))->jwt; 
        //               $create_url='https://ltl-clients-api.delhivery.com/pickup_requests/';
        //               $accesstoken = 'Bearer '.$key;
        //               $data_json = json_encode($data);
        //               $output1 = $this->curlpost($create_url, $accesstoken, $data_json);    
               
        //               if($output1['success']){$output= $output1['data'];}
        //               else { $output['data']['message']=$output1['error']['message'];  }
                       
        //           }
                   
        //           if(array_key_exists("pr_exist",$output) && $output['pr_exist']==1){ 
        //               $num=  $this->supportmodel->getRows('pickup_request',array('pickup_id'=>$output['pickup_id'])); 
        //               if($num==0){
        //                   $post['pickup_id'] = $output['pickup_id'];  
        //                   $post['incoming_center_name'] = '';
        //                   $post['service_id'] =  $response->service;
        //                   $this->supportmodel->insert('pickup_request',$post); 
        //                   $this->response(['status' => TRUE,'message' => 'Successfully Add Pickup Request.<br> NOTED* - '.$output['data']['message']], REST_Controller::HTTP_OK);
        //               }
        //               else { $this->response(['status' => FALSE,'message' => $output['data']['message']], REST_Controller::HTTP_OK); }
        //           }
        //             else if(array_key_exists("pickup_id",$output)){ 
        //               $post['pickup_id'] = $output['pickup_id'];
        //               $post['incoming_center_name'] = $output['incoming_center_name'];
        //               $post['pickup_date'] = $output['pickup_date'];
        //               $post['pickup_time'] = $output['pickup_time'];
        //               $post['service_id'] =  $response->service;
        //               $this->supportmodel->insert('pickup_request',$post);  
        //               $this->response(['status' => TRUE,'message' => 'Successfully Add Pickup Request'], REST_Controller::HTTP_OK);
        //           }
        //           else{   
        //               if(array_key_exists("data",$output)){ $msg=$output['data']['message']; } else { $msg='Failed, Try Later!';}
        //               $this->response(['status' => FALSE,'message' => $msg], REST_Controller::HTTP_OK); 
        //           } 
        //       }
        //       else { $this->response(['status' => FALSE,'message' => 'Pickup time should be higher than current time'], REST_Controller::HTTP_OK);   }
        //     }
        //     else {
        //         if(empty($response->userid)){$field='UserID';}
        //         else if(empty($response->pickup_point)){$field='Pickup Point Name';}
        //         else if(empty($response->panel)){$field='Panel';}
        //         else if(empty($response->package_count)){$field='Package_count';}
        //         else if(empty($response->pickup_date)){$field='Pickup_date';}
        //         else if(empty($response->pickup_time)){$field='Pickup_time';}
        //         $this->response(['status' => FALSE,'message' => $field." is Mandatory."], REST_Controller::HTTP_OK);
        //     }
        // }
        
        public function pickup_list_post(){  
            $inputJSON = file_get_contents('php://input');
            $response = json_decode( $inputJSON );
            if(!empty($response->userid) && !empty($response->page)){  
                $page = ($response->page-1)*10;
                $con = "login_id='".$response->userid."'";
                 if(!empty($response->pickup_id)){$con.= " and pickup_id like '%".$response->pickup_id."%'";}
                 if(!empty($response->date)){$con.= " and pickup_date = '".$response->date."'";}
                 $data["total_rows"] = $this->supportmodel->getRows('pickup_request',$con);
                
                $res = $this->supportmodel->show_limit('pickup_request',10, $page,'DESC',$con);
                $data['data']=array();
                foreach($res as $res){ 
                    // $address = $this->supportmodel->find_col('pickup','address,city',$res->pickup_point);  
                         $address = $this->supportmodel->find_col('pickup','address,city,pincode',$res->pickup_point);
                    $center = $res->incoming_center_name;
                    if (stripos((string) $res->panel, 'bluedart') !== false) {
                        $center = '';
                        $service = !empty($res->service_id)
                            ? $this->supportmodel->find_col('service', 'mode', $res->service_id)
                            : null;
                        $mode = $service ? strtoupper(trim((string) $service->mode)) : '';
                        $pincodeTable = $mode === 'ROAD' ? 'bluedart_surface' : ($mode === 'AIR' ? 'bluedart_air' : null);
                        if ($pincodeTable && !empty($address->pincode)) {
                            $pincodeRow = $this->supportmodel->search_col($pincodeTable, 'code', ['pincode' => $address->pincode]);
                            $center = $pincodeRow ? $pincodeRow->code : '';
                        }
                    }
                    if(is_numeric($res->panel)){
                        $p = $this->supportmodel->find_col('partner','partner',$res->panel);  $partner = $p->partner; 
                    }
                    else if(!empty($res->panel)){$partner = str_replace('Pafex','Delhivery',$res->panel);}
                   $item =array(
                         'pickup_id'=>$res->pickup_id,
                         'date'=> date('d M, Y h:i A', strtotime($res->date)),
                         'location'=> $res->pickup_location,
                         'address'=> $address->address.', '.$address->city,
                         'pickup_date'=> date('d M, Y', strtotime($res->pickup_date)),
                         'pickup_time'=> date('h:i A',strtotime($res->pickup_time)),
                         'package_count'=> $res->package_count,
                        'center'=> $center,
                         'partner' =>$partner
                     );
                     array_push($data['data'],$item);
                }
                $this->response(['status' => TRUE,'data' => $data], REST_Controller::HTTP_OK);
            }
            else {
                if(empty($response->userid)){$field='UserID';}
                else if(empty($response->page)){$field='Page';}
                $this->response(['status' => FALSE,'message' => $field." is Mandatory."], REST_Controller::HTTP_OK);
            }
        }
        
    public function mail_send_request_test_get()
    {
    $this->load->library('email');

    
     $this->config->load('pickup_email');
     $config = $this->config->item('pickup_email');
    $this->email->initialize($config);

    //$this->email->clear(TRUE);

    $message = '
        <h3>Pickup Request Test Mail</h3>

        <p>Hello Team,</p>

        <p>
            This is a test email from Mypafex SMTP server.
        </p>

        <table border="1" cellpadding="8" cellspacing="0" width="100%" style="border-collapse:collapse;font-family:Arial;font-size:13px;">
            <tr>
                <td><strong>Customer</strong></td>
                <td>Test Customer</td>
            </tr>

            <tr>
                <td><strong>Pickup Date</strong></td>
                <td>' . date('d/m/Y') . '</td>
            </tr>

            <tr>
                <td><strong>Pickup Time</strong></td>
                <td>' . date('h:i A') . '</td>
            </tr>

            <tr>
                <td><strong>Status</strong></td>
                <td>SMTP Testing</td>
            </tr>
        </table>

        <br>

        <p>
            Regards,<br>
            PRAKASH AIR FREIGHT INDIA PVT LTD
        </p>
    ';

    $this->email->from($this->config->item('pickup_email_from'), $this->config->item('pickup_email_from_name'));

    $this->email->to('vijay.pandey@truxcargo.com');

    $this->email->subject('SMTP Test Mail - Mypafex');

    $this->email->message($message);

    if ($this->email->send()) {

        echo '<h3 style="color:green;">Mail Sent Successfully</h3>';

    } else {

        echo '<h3 style="color:red;">Mail Sending Failed</h3>';

        echo '<pre>';
        print_r($this->email->print_debugger());
        echo '</pre>';
    }
}
    
        
       
    }
