<?php  
   include("Apic.php"); 
  require_once(APPPATH."controllers/Common1.php");
   use Restserver\Libraries\REST_Controller;
    class Ship extends Common1{
        function __construct() {           
            parent::__construct();
        }
        
        public function b2cslip_post(){  
            $inputJSON = file_get_contents('php://input');
            $response = json_decode( $inputJSON );
            if(!empty($response->tracking_id)){  
                $awb = $response->tracking_id;
                $order = $this->supportmodel->search_col('b2c_waybills','pickup,tracking_id,img_link,ship_with,login_id,waybill,order_id,sku,weight,length,height,width,mps,name,city,address,pin,phone,state,cod_amount',array('waybill'=>$awb));
                $partner = $this->supportmodel->find_col('partner','partner,api,mode,image,client,username,password',$order->ship_with);
                $b2c_label = $this->supportmodel->search('b2c_label',array('login_id'=>$order->login_id));
                $data['pimg'] = base_url('uploads/').$partner->image;
                $token = $partner->api; 
                 $data['data']='';
                
                if(strpos($partner->partner, 'Amazon')!==false  && empty($response->size)){
                    $apiurl = '/shipping/v2/shipments/'.trim($order->tracking_id).'/documents';
                    $t='packageClientReferenceId='.trim($order->img_link).'';
                    $fetch = $this->amazonpost($apiurl,'','GET',$t); 
                    if(empty($fetch)){ $fetch=array();}
                    if(array_key_exists("payload",$fetch)){
                        $data['type']='image';
                        $data['data']=$fetch['payload']['packageDocumentDetail']['packageDocuments'][0]['contents'];
                    }
                } 
                else if(strpos($partner->client, 'Intargos')!==false && empty($response->size)){
                    $data['type']='pdf';
                    $url = 'https://app.intargos.com/api/ShippingLabel';
                    $htoken = "signature: ".$partner->api;
                    $params = array('waybill'=>$awb);
                    $data_json = json_encode($params);  
                    $output = $this->curlpost($url, '', $data_json,$htoken);   
                   if(array_key_exists("LabelPDFURL",$output) && $output['status']=='success'){
                        $data['data']=$output['LabelPDFURL'];
                    }
                } 
                else if(strpos($partner->partner, 'India Post')!==false && empty($response->size)){
                    $data['type']='pdf';
                    $pickway = $this->supportmodel->find_col('pickup','name,address,pincode,city,phone',$order->pickup); 
                    $flen = strlen($pickway->address);
                    if($flen>200){ $addressLine1=substr($pickway->address,0,99); $addressLine2=substr($pickway->address,100,199);$addressLine3=substr($pickway->address,199);}
                    else if($flen>100){ $addressLine1=substr($pickway->address,0,99); $addressLine2=substr($pickway->address,100,199);$addressLine3=null; }
                    else{$addressLine1=$pickway->address; $addressLine2=$addressLine3=null;}
                    
                    $tlen = strlen($order->address);
                    if($tlen>200){ $address1=substr($order->address,0,99); $address2=substr($order->address,100,199);$address3=substr($order->address,199);}
                    else if($tlen>100){ $address1=substr($order->address,0,99); $address2=substr($order->address,100,199);$address3=null; }
                    else{$address1=$order->address; $address2=$address3=null;}
                
                     $url='https://api.cept.gov.in/Label/api/values/GetLabel';
                     $data1 = array(
                         "ArticleNumber"=>$awb,
                         "service"=> "SP", 
                         "SenderName"=> $pickway->name,
                         "SenderAddressLine1"=> $addressLine1,
                         "SenderAddressLine2"=> $addressLine2,
                         "SenderAddressLine3"=> $addressLine3,
                         "SenderCity"=> $pickway->city,
                         "SenderPincode"=> $pickway->pincode,  
                         "SenderMobile"=> $pickway->phone,  
                         "NameOfReceipient"=> $order->name,
                         "ReceipientAddressLine1"=> $address1,
                         "ReceipientAddressLine2"=> $address2,
                         "ReceipientAddressLine3"=>$address3,
                         "ReceipcientCity"=> $order->city,
                         "ReceipientMobile"=> $order->phone,
                         "ReceipientCountry"=> "India",
                         "ReceipientPincode"=> $order->pin,
                         "ReceipientState"=> $order->state,
                         "weight"=>$order->weight,
                         "length"=>$order->length,
                         "breadth"=>$order->width,
                         "height"=>$order->height,
                         "CustomerID"=> "0000059104",
                         "InsuredValue"=>0.0,
                         "CodValue" =>$order->cod_amount,
                         "VPPValue" => 800.0);
                          $data_json = json_encode($data1);              
                       $output = $this->curl_post($url, '',$data_json);  
                        $array = json_decode(($output), true);
                     if(array_key_exists("URL",$array[0])){ $data['data']=$array[0]['URL']; }
                } 
                else if(strpos($partner->partner, 'DTDC')!==false && empty($response->size)){
                    $apiurl = 'https://dtdcapi.shipsy.io/api/customer/integration/consignment/label/multipiece';
                    $params = array('reference_number'=>$awb);
                    $data_json = json_encode($params);  
                    $apitoken = 'api-key: '.$token;  
                    $output = $this->curlpost($apiurl, '', $data_json,$apitoken);
                    if(array_key_exists("status",$output) && $output['status']=='OK'){
                        $data['type']='pdf';
                        $la =[];
                        foreach ($output['data'] as $data1){
                            array_push($la, $data1['label']);   
                        }
                        $data['data']=$la;
                    }
                }  
                else if(strpos($partner->partner, 'Shree Maruti')!==false && empty($response->size)){
                    $data['type']='pdf';
                   $xpress = $this->supportmodel->search('xprestoken',array('title'=>$partner->username));
                   $accesstoken = 'Bearer '.$xpress->token;
                   $apiurl = 'https://apis.delcaper.com/fulfillment/public/seller/order/download/label-invoice?awbNumber='.$awb.'&cAwbNumber='.$order->tracking_id;
                   $output = $this->curlget($apiurl, $accesstoken,'');
                   if(array_key_exists("status",$output) && $output['status']==200){
                        $data['data'] = $output['data'][0]['shippingLabelUrl'];
                   }
                } 
                else if(!empty($response->size) || strpos($partner->partner, 'Xpressbees')!==false || strpos($partner->partner, 'Ecom')!==false || strpos($partner->partner, 'Ekart')!==false || strpos($partner->partner, 'Shadowfax')!==false){
                   $order = $this->supportmodel->search_col('b2c_waybills','pickup,cod_amount,payment_mode,pin,order_id,name,city,address,phone,state,seller_name,seller_add,seller_inv,hsn_code,total_amount,products_desc,login_id,waybill,tracking_id,quantity,seller_tin,count,sku,mps',array('waybill'=>$awb));
    	           $user = $this->supportmodel->find_col('registration','logo',$order->login_id);
    	           $pickup = $this->supportmodel->find_col('pickup','address,pincode,state,phone',$order->pickup); 
    	           $data['type']='content';
    	           if(empty($user->logo)){ $data['logo']='';}else{$data['logo']=base_url().'uploads/logo/'.$user->logo;}
    	           $data['mode']= $partner->mode; 
    	           if($order->payment_mode=='COD'){$data['cod']=$order->cod_amount;} else {$data['cod']='';}
    	           if(empty($b2c_label) || $b2c_label->logo=='Yes' || empty($b2c_label->logo)){ $data['brand_logo'] = base_url().'assets/images/logo.png';}else{$data['brand_logo'] ='';}
                   $data['pincode']= $order->pin;
                   $data['order_id']= $order->order_id;
                   if(empty($b2c_label) || $b2c_label->cname=='Yes'){ $data['consignee_name']=$order->name;}else{$data['consignee_name']='';}
                   if(empty($b2c_label) || $b2c_label->caddress=='Yes'){
                     $data['address']=$order->address;  $data['city']=$order->city;    $data['state']=$order->state;  
                   } 
                   else{ $data['address']=  $data['city']= $data['city']=''; }
                   if(empty($b2c_label) || $b2c_label->product=='Yes'){  $data['total_amount'] = $order->total_amount;}else{$data['total_amount']='';}
                   $data['payment_mode'] = $order->payment_mode;
                    if(empty($b2c_label) || $b2c_label->seller=='Yes'){$data['seller_name']=$order->seller_name; $data['seller_address']=$order->seller_add;  }
                    else {$data['seller_name'] = $data['seller_address']=''; }
                    $data['product'] = $order->products_desc;
                    $data['hsn_code'] = $order->hsn_code;
                    $data['sku'] = $order->sku;
                     $data['count'] = $order->count;
                   
                    $data['invoice_no'] = $order->seller_inv;
                    if(empty($b2c_label) || $b2c_label->return_add=='Yes'){ $data['return_add']= $pickup->address.', '.$pickup->state.' - ' .$pickup->pincode; 
                        $data['return_pin']=$pickup->pincode; 
                    }
                    else {$data['return_add'] =$data['return_pin']= '';}
                    $data['barcode'] = $data['barcode1']='';
                    $data['consignee_phone'] = $order->phone;
                    $data['pickup_phone'] = $pickup->phone;
                    $data['gstin'] = $order->seller_tin;
                    $data['mps'] = $order->mps;

                    if($partner->partner== 'Ekart 10Kg'){
                        if(!empty($order->tracking_id)){
                            $waybill = $order->tracking_id;
                            $size = $order->quantity;
                            $awb=substr($order->tracking_id,0,4);
                            $no = str_replace($awb,'', $waybill)-$size;
                        }
                        else {
                            $waybill = $order->waybill;
                            $size = 1;
                            $awb=substr($order->waybill,0,4);
                            $no = str_replace($awb,'', $waybill)-$size;
                            
                        }
                        $data['waybill']=[];
                        $data['box_count']=$size;
                        for($i=1;$i<=$size;$i++){ 
                          $no++;
                          $abs=$awb.sprintf("%010d", $no);
                          array_push($data['waybill'], $abs); 
                        }
                    }
                }
                else {
                    $user = $this->supportmodel->find_col('registration','logo',$order->login_id);
                    $url1 = 'https://track.delhivery.com/api/p/packing_slip?wbns='.$awb;
                    $accesstoken= 'Token '.$token;   
                    $show = $this->curlget($url1,$accesstoken); 
                    if($show['packages_found']!=0){ 
                        $data['type']='content';
                        $data['mode']= $partner->mode; 
                        if(empty($user->logo)){ $data['logo']='';}else{$data['logo']=base_url().'uploads/logo/'.$user->logo;}
                        if($show['packages'][0]['pt']=='COD'){$data['cod']=$show['packages'][0]['cod'];} else {$data['cod']='';}
                        if(empty($b2c_label) || $b2c_label->logo=='Yes' || empty($b2c_label->logo)){ $data['brand_logo'] = base_url().'assets/images/logo.png';}
                        else{$data['brand_logo'] ='';}
                        $data['barcode'] = $show['packages'][0]['barcode']; 
                        $data['pincode']= $show['packages'][0]['pin'];
                        $data['order_id']= $show['packages'][0]['sort_code'];
                        $data['order_id1']= $order->order_id;
                        $data['sku']= $order->sku;
                        $data['dimensions']= $order->length.'*'.$order->width.'*'.$order->height;
                        $data['weight']= $order->weight;
                        if(empty($b2c_label) || $b2c_label->cname=='Yes'){ $data['consignee_name'] = $show['packages'][0]['name'];}else{$data['consignee_name']='';}
                        if(empty($b2c_label) || $b2c_label->caddress=='Yes'){
                           $data['address']= $show['packages'][0]['address'];  $data['city']=$show['packages'][0]['destination']; 
                        } 
                        else{ $data['address']=  $data['city']= ''; }
                         if(empty($b2c_label) || $b2c_label->product=='Yes'){  $data['total_amount'] = $show['packages'][0]['rs'];}else{$data['total_amount']='';}
                        
                        if(empty($b2c_label) || $b2c_label->seller=='Yes'){$data['seller_name']=$show['packages'][0]['snm']; $data['seller_address']=$show['packages'][0]['sadd'];  }
                        else {$data['seller_name'] = $data['seller_address']=''; }
                        $data['payment_mode'] = $show['packages'][0]['pt'];
                        $data['product'] = $show['packages'][0]['prd'];
                        $data['hsn_code'] = $show['packages'][0]['hsn_code'];
                        $data['invoice_no'] = $show['packages'][0]['si'];
                        $data['barcode1']= $show['packages'][0]['oid_barcode'];
                        if(empty($b2c_label) || $b2c_label->return_add=='Yes'){
                            $data['return_add']= $show['packages'][0]['radd'].' - ' .$show['packages'][0]['rpin'];
                            $data['return_pin'] =$show['packages'][0]['rpin'];}
                        else {$data['return_add'] = $data['return_pin'] = '';}
                         $data['mps'] = $order->mps;
                    }
                }
                $this->response(['status' => TRUE,'data' => $data], REST_Controller::HTTP_OK);
            }
            else {
                $this->response(['status' => FALSE,'message' => "Tracking ID is Mandatory."], REST_Controller::HTTP_OK);
            }
        }
        
        public function b2bslip_post(){  
            $inputJSON = file_get_contents('php://input');
            $response = json_decode( $inputJSON );
            if(!empty($response->tracking_id) && !empty($response->size)){  
                $size = $response->size;
                $lrnum = $response->tracking_id;
                $order = $this->supportmodel->search_col('order_waybills','panel,login_id,qty,lrnum,waybills,customer_id,pickup,description,count,order_id,add_by',array('lrnum'=>$lrnum));
                $panel=$order->panel;
                $data['qty'] = $order->qty;
                $data['order_id'] = $order->order_id;
                $data['description'] = $order->description;
                $data['lr'] = $order->lrnum;
                $api = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$order->panel)); 
                $token = $api->jwt;
                $accesstoken = 'Bearer '.$token;
                if($panel=='Smartr'){
                    $data['type']='pdf';
                    $url='https://api.smartr.in/api/v1/shippingLabel/?awbs='.$lrnum;
                    $output = $this->curlget($url, $accesstoken, '');  
                    if(array_key_exists("data",$output)){   $data['output']=$output['data'][0]['packageStickerURL'];}
                }
                else if($panel=='Gati'){
                    $data['type']='content';  
                    $data['order'] = $order = $this->supportmodel->search_col('order_waybills','customer_id,pickup,order_id,waybills,lrnum,d_mode',array('lrnum'=>$lrnum));
                    $data['consignee'] = $this->supportmodel->find('address',$data['order']->customer_id); 
                    $data['pickup'] = $this->supportmodel->find_col('pickup','pincode',$data['order']->pickup); 
                    $data['ou_from'] = $this->gati_ou($data['pickup']->pincode);
                    $data['ou_to'] = $this->gati_ou($data['consignee']->pincode);
                    $data['waybill']  = explode(',',$data['order']->waybills); 
                }
                else if($panel=='Oxyzen' || $panel=='Ekart B2B'  || $panel=='DTDC B2B' || strpos($panel, 'Bluedart')!==false){
                     $data['type']='';
                     $data['output']= $panel."'s team will paste sticker by themself" ;
                }
                else {
                    $this->supportmodel->update('registration',array('label'=>$size), $order->login_id);
                  if($size=='a4' || $size=='sm' || $size=='md'|| $size=='std'){
                    $data['type']='image';
                    $url='https://btob.api.delhivery.com/v2/get-label-urls/'.$size.'/'.$lrnum.'?document=true';
                    $response = $this->curlget($url, $accesstoken);  
                    if(array_key_exists("message",$response) || array_key_exists("Message",$response)){  $data['output']=$response;}
                    else { $data['output']=$response['data'];}
                  }
                  else {
                    $data['type']='content';  
                    $data['consignee'] = $this->supportmodel->find_col('address','name,address,city,state,pincode,phone',$order->customer_id); 
                    $url='https://btob.api.delhivery.com/v2/get-label-urls/a4/'.$lrnum.'?document=true';      
                    $response = $this->curlget($url, $accesstoken); 
                    $data['waybill']=array();
                    if(!array_key_exists("message",$response)){ 
                       $img=$response['data'];
                       foreach($img as $img){
                         $a = explode('?',explode('a4/',$img)[1])[0];
                         array_push($data['waybill'], $a); 
                       }
                    } 
                  }    
                }
                $this->response(['status' => TRUE,'data' => $data], REST_Controller::HTTP_OK);
            }
            else {
                if(empty($response->tracking_id)){$field='Tracking ID';}
                else if(empty($response->size)){$field='Size';}
                $this->response(['status' => FALSE,'message' => $field." is Mandatory."], REST_Controller::HTTP_OK);
            }
        }
       
        public function gati_ou($pin){
           $ace = $this->supportmodel->search_col('b2b-partner','apikey',array('title'=>'Gati'));
           $url = $this->gatiurl.'GKEPincodeserviceablity.jsp?reqid='.$ace->apikey.'&pincode='.$pin;        
           $res = $this->curl_post($url, '','');  
           return $res['serviceDtls'][0]['ou'];
        }
        
        protected static function dtdc_cancel_confirmed($result, $lr) {
            if (!is_array($result) || ($result['status'] ?? '') !== 'OK') return false;
            $rows = $result['successConsignments'] ?? [];
            if (!is_array($rows) || count($rows) !== 1) return false;
            $row = reset($rows);
            if (!is_array($row) || ($row['success'] ?? false) !== true) return false;
            foreach (['AWBNo','awbNo','reference_number','awb'] as $field) {
                if (isset($row[$field]) && (string)$row[$field] !== (string)$lr) return false;
            }
            return true;
        }
        
         public function b2b_cancel_post(){
            $inputJSON = file_get_contents('php://input');
            $response = json_decode( $inputJSON );
            if(!empty($response->tracking_id)){  
                $lrnum = $response->tracking_id;
                $order = $this->supportmodel->search_col('order_waybills','awb_status,topay,ftopay,lastpay,panel,login_id',array('lrnum'=>$lrnum));
                if (!$order) {
                    $this->response(['status'=>FALSE,'message'=>'Order not found.'], REST_Controller::HTTP_OK);
                    return;
                }
                $panel=$order->panel;
                $isDtdc = stripos($panel, 'DTDC') !== false;
                if ($isDtdc && $order->awb_status !== 'Manifested') {
                    $this->response(['status'=>FALSE,'message'=>'Only manifested DTDC orders can be cancelled here.'], REST_Controller::HTTP_OK);
                    return;
                }
                
                if($isDtdc || $panel=='Smartr' || $panel=='DP World' || strpos($panel, 'Delhivery')!==false || strpos($panel, 'Bluedart')!==false){
                    $cstatus='';
                    if ($isDtdc) {
                        $this->config->load('dtdc');
                        $settings = $this->config->item('dtdc');
                        $api = $this->supportmodel->search_col('b2b-partner','apikey',['title'=>$panel]);
                        $cstatus = false;
                        $dtdcCancelError = 'DTDC cancellation is not configured for this account/environment.';
                        if ($api && !empty($api->apikey) && ($settings['environment'] !== 'production' || (!empty($settings['customer_code']) && $settings['customer_code'] !== 'GL018' && strpos($settings['cancel_url'], 'https://pxapi.dtdc.in/') === 0))) {
                            $curl = curl_init($settings['cancel_url']);
                            curl_setopt_array($curl, [CURLOPT_POST=>true, CURLOPT_POSTFIELDS=>json_encode(['AWBNo'=>[(string)$lrnum], 'customerCode'=>$settings['customer_code']]), CURLOPT_HTTPHEADER=>['Content-Type: application/json','api-key: '.$api->apikey], CURLOPT_RETURNTRANSFER=>true, CURLOPT_CONNECTTIMEOUT=>10, CURLOPT_TIMEOUT=>40, CURLOPT_SSL_VERIFYPEER=>true, CURLOPT_SSL_VERIFYHOST=>2]);
                            $raw = curl_exec($curl);
                            $http = curl_getinfo($curl, CURLINFO_HTTP_CODE);
                            curl_close($curl);
                            $output = json_decode((string)$raw, true);
                            $cstatus = $raw !== false && $http >= 200 && $http < 300 && self::dtdc_cancel_confirmed($output, $lrnum);
                            $dtdcCancelError = 'DTDC cancellation was not confirmed. Check with DTDC before retrying.';
                            if (!$cstatus && is_array($output)) {
                                $failure = $output['failures'][0] ?? [];
                                $reason = $failure['message'] ?? $output['message'] ?? '';
                                if (is_string($reason) && $reason !== '') {
                                    $dtdcCancelError = 'DTDC: '.$reason;
                                    if (!empty($failure['reason']) && is_string($failure['reason'])) $dtdcCancelError .= ' ('.$failure['reason'].')';
                                }
                            }
                        }
                    }
                    else if($panel=='Smartr'){
                      $url='https://api.smartr.in/api/v1/cancellation/';
                      $show = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>'Smartr'));
                      $accesstoken = 'Bearer '.$show->jwt;
                      $data = array(array('waybillNumber'=>$lrnum,'WaybillStatus'=> 'Cancelled','cancelledRemarks'=>'Cancel by Seller')); 
                      $data_json = json_encode($data);   
                      $output = $this->curlpost($url,$accesstoken, $data_json); 
                      if($output[0]['success']==true){$cstatus=true;}
                      else{$cstatus=false;}
                    }
                    else if($panel=='DP World'){
                        $url='https://expresstms.dpworld.com/integration/consignments/cancel.json';
                        $show = $this->supportmodel->search_col('b2b-partner','apikey',array('title'=>'DP World'));
                        $accesstoken = 'X-ShipX-API-Key: '.$show->apikey;
                        $data = array('lr'=>array('service_provider_company_code'=> 'DELEX','number'=>$lrnum,'reason_for_canceling'=>'Duplicate Entry','reason_for_canceling_additional_text'=>'Duplicate Entry'));            
                        $data_json = json_encode($data);       
                        $output = $this->curlpost($url,'', $data_json,$accesstoken); 
                        if(array_key_exists("consignment",$output)){ $cstatus=true;}
                        else{$cstatus=false;}
                    }
                     else if(strpos($panel, 'Bluedart')!==false){
                         $api = $this->supportmodel->search_col('b2b-partner','apikey,username,jwt',array('title'=>$panel));  
                         $params= array(
                             'Request'=>array('AWBNo'=>$lrnum),
                             'Profile'=>array('LoginID'=>$api->username,'LicenceKey'=>$api->apikey,'Api_type'=>'S')
                        );
                        $data_json = json_encode($params); 
                        $url= 'https://apigateway.bluedart.com/in/transportation/waybill/v1/CancelWaybill';
           
                        $htoken = "JWTToken: ".$api->jwt;
                        $output = $this->curlpost($url, '', $data_json,$htoken);
                        if(array_key_exists("CancelWaybillResult",$output) && $output['CancelWaybillResult']['Status'][0]['StatusCode']=='Valid'){ $cstatus=true;}
                        else if(array_key_exists("error-response",$output) && $output['error-response'][0]['Status'][0]['StatusInformation']=='Waybill Number has been already cancelled.'){ $cstatus=true;}
                        else{$cstatus=false;}
                    }
                    else{
                        $url='https://ltl-clients-api.delhivery.com/lrn/cancel/'.$lrnum;
                        $api = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$panel)); 
                        $token = $api->jwt;
                        $accesstoken = 'Bearer '.$token;
                       
                        $curl = curl_init();
                        curl_setopt_array($curl, [
	                  CURLOPT_URL => $url,
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_ENCODING => "",
                            CURLOPT_MAXREDIRS => 10,
                            CURLOPT_TIMEOUT => 30,
                            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                            CURLOPT_CUSTOMREQUEST => "DELETE",
                            CURLOPT_HTTPHEADER => ["Authorization: ".$accesstoken],]);
                        $response = curl_exec($curl);
                        $err = curl_error($curl);
                        curl_close($curl);
                        if ($err) {$cstatus=false;} 
                        else {	
                            $output =json_decode( preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $response), true );
                             if(array_key_exists("success",$output) && $output['success']){ $cstatus=true;}
                              else{$cstatus=false;}                            
                        }                        
                    }
                     
                     if($cstatus==true){
                        if($order->awb_status=='Manifested'){ 
                            $user = $this->supportmodel->find_col('registration','wallet',$order->login_id);
                            $post['reason'] = 'Refund For Order Cancellation LR No : '.$lrnum;
                            $num = $this->supportmodel->getRows('wallet',array('reason'=>$post['reason']));
                            if($num==0 && $order->topay!='Yes' && $order->ftopay!='Yes' && $user->wallet=='Prepaid'){
                                $post['login_id'] = $order->login_id;
                                $post['date']= date('Y-m-d H:i:s');
                                $post['amount'] = $order->lastpay;
                                $post['status']= 'Confirm';
                                $post['add_by']= 'Self';
                                $this->supportmodel->insert('wallet',$post);
                            }
                            $this->supportmodel->update_condition('order_waybills', ['awb_status'=>'Not Picked',], ['lrnum'=>$lrnum]);
                        }
                        $msg = 'Package '.$lrnum.' has been cancelled.';
                    }
                    else { $msg = $isDtdc ? $dtdcCancelError : 'Package '.$lrnum.' has not been cancelled, Please Try Again.';}
                }
                else {
                    $post['category'] = 'Operation Related'; 
                    $post['sub'] = 'Cancel Order Request'; 
                    $post['subject'] = 'Cancel LR No : '.$lrnum;
                    $con = "subject like '%".$post['subject']."%'";
                    $num = $this->supportmodel->getRows('ticket',$con);
                    if($num==0){       
                        $post['detail'] = 'CANCELLED'; 
                        $post['login_id'] = $order->login_id; 
                        $post['tno'] = rand(100000, 999999); 
                        $post['date'] = date('Y-m-d H:i:s');
                        $post['status'] = 'Open'; 
                        $this->supportmodel->insert('ticket',$post);
                        $msg = 'Successfully Submit Request !';
                        
                    }
                    else{  $msg = 'LR Cancel  Request is already generated.';}
                }
                $this->response(['status' => $isDtdc ? (bool)$cstatus : TRUE,'message' => $msg], REST_Controller::HTTP_OK);
            }
            else {
                $this->response(['status' => FALSE,'message' => "Tracking ID is Mandatory."], REST_Controller::HTTP_OK);
            }
        }
        
        public function b2c_cancel_post(){  
            $inputJSON = file_get_contents('php://input');
            $response = json_decode( $inputJSON );
            if(!empty($response->tracking_id)){  
                $waybill = $response->tracking_id;
                $order = $this->supportmodel->search_col('b2c_waybills','login_id,tracking_id,ftopay,topay,status,total,ship_with,order_id',array('waybill'=>$waybill));
                $user = $this->supportmodel->find_col('registration','b2c_wallet',$order->login_id);
                $partner = $this->supportmodel->find_col('partner','partner,api,client,id,username,password',$order->ship_with);
                $token = $partner->api; 
                if(strpos($partner->partner, 'Amazon')!==false){ 
                    $apiurl = '/shipping/v2/shipments/'.$order->tracking_id.'/cancel';
                    $output = $this->amazonpost($apiurl,'','PUT',''); 
                    $size = sizeof($output['payload']);
                    if(array_key_exists("payload",$output) && $size==0){$status=true;}
                    else {$status=false;}
                } 
                else if(strpos($partner->partner, 'Shadowfax')!==false){ 
                     $url = 'https://dale.shadowfax.in/api/v3/clients/orders/cancel/';
                     $token = 'Token '.$partner->api;
                     $data = array('request_id'=> $waybill,'cancel_remarks'=>'Request cancelled by customer');   
                     $data_json = json_encode($data);
                     $output = $this->curlpost($url, $token, $data_json);   
                    if($output['responseCode']=='200'){$status=true;} else {$status=false;}
                } 
                else if(strpos($partner->client, 'Intargos')!==false ){
                   $url = 'https://app.intargos.com/api/CancelOrder';
                    $htoken = "signature: ".$partner->api;
                    $params = array('waybill'=>$waybill,'reason'=>"Order Cancelled by user");
                    $data_json = json_encode($params);  
                    $output = $this->curlpost($url, '', $data_json,$htoken);   
                    $status=$output['status'];
                }
                else if(strpos($partner->partner, 'Ekart')!==false ){
                    $url= 'https://api.ekartlogistics.com/v2/shipments/rvp/cancel';  
                   $ecode = $partner->client;
                    $ekart = $this->supportmodel->search_col('xprestoken','token',array('title'=>$ecode));
                    $token = $ekart->token;
                    $htoken = "HTTP_X_MERCHANT_CODE: ".$ecode;
                    $params = array('request_id' => trim($waybill),'request_details'=>array(array('tracking_id'=>$waybill,'reason'=>'Seller Cacnel The Shipment.')));
                    $data_json = json_encode($params);
                    $fetch = $this->curlput($url, $token,$data_json,$htoken); 
                    if($fetch['response'][0]['status']=='REQUEST_RECEIVED'){$status=true;}
                    else {$status=false;}
                }
                else if(strpos($partner->partner, 'Xpressbees')!==false ){
                  if($partner->client=='Postpaid'){
                    $create_url ="https://clientshipupdatesapi.xbees.in/forwardcancellation";
                    $data = array('ShippingID'=> $waybill,'CancellationReason'=>'Order cancel from seller end');  
                    $data_json = json_encode($data);
                    $xpress = $this->supportmodel->search('xprestoken',array('title'=>$partner->username));
                    $token = 'token: '.$xpress->token;
                    $output = $this->curlpost($create_url,'',$data_json,$token); 
                    if($output['ReturnCode']==100){$status=true;}
                     else {$status=false;}
                  }
                  else{  
                    $create_url= 'https://shipment.xpressbees.com/api/shipments2/cancel';
                    $data = array('awb'=> $waybill);  
                    $data_json = json_encode($data);
                    $xpress = $this->supportmodel->search('xprestoken',array('title'=>$partner->username));
                    $token = 'Token '.$xpress->token;
                    $output = $this->curlpost($create_url,$token,$data_json); 
                    $status=$output['status'];
                  }
                  
                }
                else if(strpos($partner->partner, 'DTDC')!==false ){
                    $create_url= 'http://dtdcapi.shipsy.io/api/customer/integration/consignment/cancel';
                    $data = array('AWBNo'=> array($waybill),'customerCode'=>$partner->username);     
                    $data_json = json_encode($data);
                    $token = 'api-key: '.$partner->api;
                    $output = $this->curlpost($create_url,'',$data_json,$token);    
                    if(array_key_exists("status",$output) && array_key_exists("successConsignments",$output) && $output['status']=='OK' && sizeof($output['successConsignments'])>0 && $output['successConsignments'][0]['success']){$status=true;}
                    else {$status=false;}
                }
                else if(strpos($partner->partner, 'Ecom')!==false ){  
                    $data =array('username' =>$partner->client,'password' => $partner->api,'awbs' => $waybill);
                    $url = 'https://api.ecomexpress.in/apiv2/cancel_awb/';
                    $output = $this->ecompost($url,$data); 
                    if($output[0]['success']){$status=true;} else {$status=false;} 
                }
                else if(strpos($partner->partner, 'Borzo')!==false ){
                     $wconfig = $this->supportmodel->find_col('config','borzo',1); 
                    $apiurl = 'https://robot-in.borzodelivery.com/api/business/1.6/cancel-order';
                    $htoken = "X-DV-Auth-Token: ".$wconfig->borzo; 
                    $data = array('order_id'=> $waybill);            
                    $data_json = json_encode($data);
                    $output = $this->curlpost($apiurl,'',$data_json,$htoken); 
                    if($output['is_successful']){$status=true;} else {$status=false;}
                } 
                else if(strpos($partner->partner, 'Shadowfax')!==false ){  
                    $create_url= $this->shadowurl.'v3/clients/orders/cancel/?format=json';
                    $data = array('request_id'=> $waybill,'cancel_remarks'=>'Request cancelled by customer');  
                    $data_json = json_encode($data);
                    $token = 'Token '.$partner->api;
                    $output = $this->curlpost($create_url,$token,$data_json); 
                    if($output['responseCode']=='200'){$status=true;} else {$status=false;}
                }
                else if(strpos($partner->partner, 'Shree Maruti')!==false){ 
                    $xpress = $this->supportmodel->search('xprestoken',array('title'=>$partner->username));
                    $accesstoken = 'Bearer '.$xpress->token;
                    $apiurl = 'https://apis.delcaper.com/fulfillment/public/seller/order/cancel-order';
                    $data = array('orderId'=> $order->order_id,'cancelReason'=>' Canceled by seller');            
                    $data_json = json_encode($data);
                    $output = $this->curlput($apiurl,$accesstoken,$data_json); 
                    if(array_key_exists("status",$output) && $output['status']==200){$status=true;}
                    else {$status=false;}
                } 
                else {
                    $create_url= 'https://track.delhivery.com/api/p/edit';
                    $accesstoken ='Token '.$token; 
                    $data = array('waybill'=> $waybill, 'cancellation'=> 'true');  
                    $data_json = json_encode($data);
                    $output = $this->curlpost($create_url,$accesstoken,$data_json);
                    $status=$output['status'];
                }  
                if($status==true){
                    if($order->status=='Manifested'  && $order->ftopay!='Yes' && $order->topay!='Yes'){ 
                        $post['login_id'] = $order->login_id;
                        $post['reason'] = 'Refund For Order cancellation AWB NO : '.$waybill;
                        $post['date']= date('Y-m-d H:i:s');
                        $post['amount'] = $order->total;
                        $post['status']= 'Confirm';
                        $post['add_by']= 'Self';
                        $num = $this->supportmodel->getRows('wallet',array('reason'=>$post['reason']));
                        if($num==0 && $user->b2c_wallet=='Prepaid'){   $this->supportmodel->insert('wallet',$post); }
                    }
                    
                    $this->supportmodel->update_condition('b2c_waybills', ['status'=>'Not Picked'], ['waybill'=>$waybill]);
                    $msg = 'Package '.$waybill.' has been cancelled.';
                     $this->response(['status' => TRUE,'message' => $msg], REST_Controller::HTTP_OK);
                }
                else {$msg = 'Package '.$waybill.' has not been cancelled, Please Try Again.,';  $this->response(['status' => FALSE,'message' => $msg,'data'=>$output], REST_Controller::HTTP_OK);}
               
            }
            else {
                $this->response(['status' => FALSE,'message' => "Tracking ID is Mandatory."], REST_Controller::HTTP_OK);
            }
        }
    }