<?php
    include("Apic.php");
    use Restserver\Libraries\REST_Controller;

    class Truxapi extends Apic{
        function __construct() {
            parent::__construct();
        }
        
        protected static function criticalog_tracking(array $details, $previous = 'Manifested')
        {
            $events = $details['traversal'] ?? [];
            if (!is_array($events)) $events = [];
            if (!empty($details['last_event']['Code']) && !empty($details['last_event']['EventDate'])) $events[] = $details['last_event'];
            $timestamp = function ($date) { return strtotime(str_replace('/', '-', trim((string)$date))) ?: 0; };
            usort($events, function ($a, $b) use ($timestamp) {
                return $timestamp($a['EventDate'] ?? '') <=> $timestamp($b['EventDate'] ?? '');
            });
            $status = $previous ?: 'Manifested';
            $delivered = '';
            $scans = [];
            foreach ($events as $event) {
                $text = trim((string)($event['Code'] ?? ''));
                $normal = strtolower(preg_replace('/\s+/', ' ', $text));
                $scans[] = ['status'=>$text, 'location'=>$event['Location'] ?? '', 'remark'=>$event['Remarks'] ?? $event['Remark'] ?? '', 'date'=>$event['EventDate'] ?? '', 'scan_code'=>$event['CodeNumber'] ?? ''];
                // Subsequent return-leg movement/document scans must not reset RTO.
                if ($status === 'RTO') continue;
                // CodeNumber alone can be an exception code; require the delivery event description.
                if (in_array($normal, ['consignment delivered sucessfully', 'consignment delivered successfully', 'shipment delivered successfully', 'delivered'], true)) {
                    $status = 'Delivered';
                    $date = $timestamp($event['EventDate'] ?? '');
                    if ($date) $delivered = date('Y-m-d', $date);
                } 
                if ($status === 'Delivered') continue;
                if (in_array($normal, ['short form consignment entered', 'shipment booking', 'out for pickup', 'consignment entered into system', '9008'], true)) {
                    if ($normal !== '9008') $status = 'Manifested';
                } elseif (strpos($normal, 'out for delivery') !== false) {
                    $status = 'Dispatched';
                } elseif (strpos($normal, 'pickup cancelled') !== false || strpos($normal, 'pickup canceled') !== false) {
                    $status = 'Not Picked';
                } elseif (strpos($normal, 'rto') !== false || strpos($normal, 'return to origin') !== false) {
                    $status = 'RTO';
                } elseif (strpos($normal, 'delay') !== false || strpos($normal, 'connectivity not available') !== false) {
                    $status = 'Pending';
                } elseif (strpos($normal, 'picked up') !== false || strpos($normal, 'pickedup') !== false || strpos($normal, 'linehaul') !== false || strpos($normal, 'in transit') !== false) {
                    $status = 'In Transit';
                }
                // Sender/receiver copy and run-sheet closure are documentary events, not status changes.
            }
            if ($status === 'Delivered' && !$delivered && $timestamp($details['DeliveredDate'] ?? '')) $delivered = date('Y-m-d', $timestamp($details['DeliveredDate']));
            return ['status'=>$status, 'delivered'=>$delivered, 'scans'=>array_reverse($scans)];
        }
        
         protected static function dtdc_date($date, $time = '0000') {
            $date = trim((string)$date);
            $time = str_replace(':', '', trim((string)$time));
            if (!preg_match('/^[0-9]{8}$/D', $date)) return '';
            if ($time === '') $time = '0000';
            if (!preg_match('/^[0-9]{4}([0-9]{2})?$/D', $time)) return '';
            $value = $date.substr($time, 0, 4);
            $parsed = DateTime::createFromFormat('!dmYHi', $value);
            return $parsed && $parsed->format('dmYHi') === $value ? $parsed->format('Y-m-d H:i:s') : '';
        }

        protected static function dtdc_scan_status($code) {
            $groups = [
                'Manifested'=>'PCSC PCAW BKD SPL PCRA DRAW DRSC',
                'In Transit'=>'PCUP IPMF OPMF ORMF IBMD OBMD IBMN OBMN IMBM OMBM IRBO ORBO CDIN CDOUT ARAP CSCL DRCOM INSCAN RADCDIN RELHLD',
                'Pending'=>'PCAN LNRC CHLD HLDUP IRMF NONDLV STOPDLV REVOKESTOPDLV PREPERD SUI DRREC HELDUP',
                'Not Picked'=>'PCNO DRCAN',
                'Dispatched'=>'OUTDLV',
                'Delivered'=>'DLV',
                'RTO'=>'IRTO RTO RTOOPMF RTOIPMF RTOIRMF RTOOBMD RTOIBMD RTOOBMN RTOIBMN RTOOMBM RTOIMBM RTOORBO RTOIRBO RTOCDOUT RTOCDIN RTOINSCAN RTOOUTDLV RETURND RTORETURND RTONONDLV RTODLV SETRTO RTOW RTOORMF RTORADCDIN RTOBKD'
            ];
            foreach ($groups as $status=>$codes) if (in_array(strtoupper(trim($code)), explode(' ', $codes), true)) return $status;
            return null;
        }

        protected static function dtdc_tracking_data(array $data, $lr, $previousStatus) {
            $header = $data['trackHeader'] ?? [];
            if (($data['statusFlag'] ?? false) !== true || strtoupper($data['status'] ?? '') !== 'SUCCESS'
                || (string)($header['strShipmentNo'] ?? '') !== (string)$lr) {
                throw new RuntimeException('DTDC tracking is not available for this LR yet.');
            }
            $scans = []; $pickup = '';
            foreach (($data['trackDetails'] ?? []) as $scan) {
                $date = self::dtdc_date($scan['strActionDate'] ?? '', $scan['strActionTime'] ?? '0000');
                if (!$date) continue;
                $code = strtoupper($scan['strCode'] ?? '');
                if ($code === 'PCUP' && (!$pickup || $date < $pickup)) $pickup = $date;
                $action = trim($scan['strAction'] ?? '');
                $remark = trim($scan['sTrRemarks'] ?? $scan['strRemarks'] ?? '');
                $scans[] = ['status'=>$action, 'location'=>$scan['strOrigin'] ?? '', 'date'=>$date,
                    'scan_code'=>$code, 'scan_type'=>$code, 'remark'=>$action.($remark !== '' ? ' - '.$remark : '')];
            }
            usort($scans, function($a,$b) { return strcmp($b['date'],$a['date']); });
            $status = $previousStatus;
            $current = strtoupper(trim($header['strStatus'] ?? ''));
            $code = $scans[0]['scan_code'] ?? '';
            if ($current === 'DELIVERED') $status = 'Delivered';
            elseif ($current === 'RTO' || $current === 'CONSIGNMENT HAS RETURNED') $status = 'RTO';
            elseif (in_array($current, ['OUT FOR DELIVERY','DELIVERY PROCESS IN PROGRESS'], true)) $status = 'Dispatched';
            elseif (in_array($current, ['ATTEMPTED','HELDUP','NOT DELIVERED'], true)) $status = 'Pending';
            elseif (in_array($current, ['NOT PICKED','PICKUP CANCELLED'], true)) $status = 'Not Picked';
            elseif (in_array($current, ['BOOKED','PICKUP AWAITED','PICKUP SCHEDULED','PICKUP REASSIGNED'], true)) $status = 'Manifested';
            elseif (in_array($current, ['IN TRANSIT','INTRANSIT','DISPATCHED','RECEIVED','PICKED UP','CONSIGNMENT RELEASED'], true)) $status = 'In Transit';
            else {
                $status = self::dtdc_scan_status($code) ?? $previousStatus;
            }
            // A current return scan must not be mistaken for forward delivery/OFD.
            $headerDate = self::dtdc_date($header['strStatusTransOn'] ?? '', $header['strStatusTransTime'] ?? '0000');
            if (self::dtdc_scan_status($code) === 'RTO' && (!$headerDate || $scans[0]['date'] >= $headerDate)) $status = 'RTO';
            // Do not undo a confirmed delivery with an older/incomplete carrier response.
            if ($previousStatus === 'Delivered' && $status !== 'Delivered') throw new RuntimeException('DTDC returned an older tracking status.');
            $statusDate = self::dtdc_date($header['strStatusTransOn'] ?? '', $header['strStatusTransTime'] ?? '0000');
            if (!$scans && $statusDate) $scans[] = ['status'=>$header['strStatus'] ?? '', 'location'=>$status === 'Delivered' ? ($header['strDestination'] ?? '') : '', 'date'=>$statusDate, 'scan_code'=>'', 'scan_type'=>'', 'remark'=>$header['strRemarks'] ?? $header['strStatus'] ?? ''];
            if (!$scans) throw new RuntimeException('DTDC returned no valid tracking dates.');
            $delivered = $status === 'Delivered' ? $statusDate : '';
            if (!$delivered && $status === 'Delivered') foreach ($scans as $scan) { if ($scan['scan_code'] === 'DLV') { $delivered = $scan['date']; break; } }
            $edd = self::dtdc_date($header['strRevExpectedDeliveryDate'] ?? '');
            if (!$edd) $edd = self::dtdc_date($header['strExpectedDeliveryDate'] ?? '');
            return ['status'=>$status,'scans'=>$scans,'pickup'=>$pickup ? date('d-m-Y',strtotime($pickup)) : '', 'delivered'=>$delivered ? substr($delivered,0,10) : '', 'edd'=>$edd ? date('M d, Y',strtotime($edd)) : ''];
        }

        protected function dtdc_tracking($order) {
            $this->config->load('dtdc');
            $settings = $this->config->item('dtdc');
            $api = $this->supportmodel->search_col('b2b-partner', 'jwt', ['title'=>$order->panel]);
            $token = getenv('DTDC_TRACKING_TOKEN') ?: ($api->jwt ?? '');
            if (!$token) throw new RuntimeException('DTDC tracking token is not configured.');
            $ch = curl_init($settings['tracking_url']);
            curl_setopt_array($ch, [CURLOPT_POST=>true, CURLOPT_POSTFIELDS=>json_encode(['trkType'=>'cnno','strcnno'=>(string)$order->lrnum,'addtnlDtl'=>'Y']), CURLOPT_HTTPHEADER=>['Content-Type: application/json','X-Access-Token: '.$token], CURLOPT_RETURNTRANSFER=>true, CURLOPT_CONNECTTIMEOUT=>10, CURLOPT_TIMEOUT=>40, CURLOPT_SSL_VERIFYPEER=>true, CURLOPT_SSL_VERIFYHOST=>2]);
            $raw = curl_exec($ch); $http = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
            $data = json_decode((string)$raw, true);
            if ($raw === false || $http !== 200 || !is_array($data)) throw new RuntimeException('DTDC tracking request failed. Please try again later.');
            return self::dtdc_tracking_data($data, $order->lrnum, $order->awb_status);
        }
        
        
        protected function bluedart_tracking($panel, $awb) {
            $api = $this->supportmodel->search_col(
                'b2b-partner', 'username,tracking_api_key,jwt', ['title' => $panel]
            );
            if (!$api || empty($api->username) || empty($api->tracking_api_key) || empty($api->jwt)) {
                return [];
            }

            $query = http_build_query([
                'handler' => 'tnt', 'action' => 'custawbquery', 'loginid' => $api->username,
                'awb' => 'awb', 'numbers' => $awb, 'format' => 'json',
                'lickey' => $api->tracking_api_key, 'verno' => 1, 'scan' => 1
            ], '', '&', PHP_QUERY_RFC3986);
            $ch = curl_init('https://apigateway.bluedart.com/in/transportation/tracking/v1?' . $query);
            curl_setopt_array($ch, [
                CURLOPT_HTTPGET => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => ['Accept: application/json', 'JWTToken: ' . $api->jwt],
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2
            ]);
            $raw = curl_exec($ch);
            $httpStatus = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if (!is_string($raw) || $raw === '' || $httpStatus < 200 || $httpStatus >= 300) return [];
            $decoded = json_decode($raw, true);
            return is_array($decoded) ? $decoded : [];
        }
        
        
        public function pincode_get($pincode){
          
            if(!empty($pincode)){
                $directory_arr = [];
                $center=$city='';
                $detail = $this->supportmodel->select_rows('b2b-partner','title,jwt','ASC',"title like '%Delhivery%'");
                $url ='https://ltl-clients-api.delhivery.com/pincode-service/'.$pincode.'?weight=10';
                foreach($detail as $detail){
                    $accesstoken = 'Bearer '.$detail->jwt;
                    $output = $this->curlget($url, $accesstoken, '');
                    if(array_key_exists("success",$output) && $output['success']){
                       $city= $output['data']['pincode_serviceability_data'][0]['city'];
                       $center= $output['data']['pincode_serviceability_data'][0]['center'];
                       if($output['data']['pincode_serviceability_data'][0]['oda']){ $oda = 'Yes';}  else { $oda = 'No';}
                       $item = array("image" => base_url('assets/images/Logo_1.png'),"title" => explode(' ',$detail->title)[1], "center" => $center,"status" => 'Yes',"oda" => $oda);
	                   array_push($directory_arr, $item);
                    }
                }
                

                ///------ gati --------//
                  $gg = $this->supportmodel->search_col('b2b-partner','apikey',"title like '%Gati%'");
                  if($gg){
                $url = 'https://justi.gati.com/webservices/GKEPincodeserviceablity.jsp?reqid='.$gg->apikey.'&pincode='.$pincode;
                $res  = $this->curlpost($url,'','');
                 if(empty($res['errmsg']) && !empty($res)){
                     $gati = explode(',',implode(',',$res['serviceDtls'][0]));
                      $distance = $gati[4];
                      if($distance>25){$od='Yes';}else{$od='No';}
                   $item = array("image" =>base_url('assets/images/gati.png'),"title" => '', "center" => $res['serviceDtls'][0]['location'],"status" => 'Yes',"oda" => $od);
	                array_push($directory_arr, $item);
                 }}


                ///------ vxpress --------//
                 $vxpress = $this->supportmodel->search_col('vxpress_pins','city,oda',array('pincode' => $pincode));
                if($vxpress){
                     if($vxpress->oda=='No'){$od='No';}else{$od='Yes';}
                    $item = array("image" => base_url('assets/images/vxpress.png'),"title" => '', "center" => $vxpress->city,"status" => 'Yes',"oda" => $od);
	                array_push($directory_arr, $item);
                 }
                 ///------ bluedart --------//
                $blue = $this->supportmodel->search('bluedart_pins',array('pincode' => $pincode));
                if($blue){
                    if($blue->sfc=='Yes'){
                        $item = array("image" => base_url('assets/images//Bluedart.png'),"title" => 'Surface', "center" => $blue->state,"status" => 'Yes',"oda" => $blue->oda_sfc);
	                array_push($directory_arr, $item);
                    }
                    if($blue->air=='Yes'){
                        $item = array("image" => base_url('assets/images//Bluedart.png'),"title" => 'Air', "center" => $blue->state,"status" => 'Yes',"oda" => $blue->oda_air);
	                array_push($directory_arr, $item);
                    }
                 }

                 $blue1 = $this->supportmodel->search('bluedart_b2c',array('pincode' => $pincode,'lm'=>'Yes'));
                if($blue1){
                    $item = array("image" => base_url('assets/images/Bluedart.png'),"title" => 'B2C', "center" => $city,"status" => 'Yes',"oda" => 'No');
	                array_push($directory_arr, $item);
                 }
                 ///------ dtdc --------//
                 $res= $this->supportmodel->search_col('dtdc_pins','oda,city,lm',array('pincode' => $pincode));
                 if(!empty($res)){  if($res->oda=='Yes'){ $oda = 'Yes';}  else { $oda = 'No';}
                  if(!empty($res->zone)){
                   $item = array("image" => base_url('assets/images/DTDC.png'),"title" => 'B2B', "center" => $res->city,"status" => 'Yes',"oda" => $oda);
	                array_push($directory_arr, $item);
	               } if($res->lm=='Yes'){
	                    $item = array("image" => base_url('assets/images/DTDC.png'),"title" => 'B2C', "center" => $res->city,"status" => 'Yes',"oda" => 'No');
	                    array_push($directory_arr, $item);
	                }
                 }
                 ///------ ekart --------//
                 $ekart = $this->supportmodel->search_col('ekart','city,oda',array('pincode' => $pincode));
                 if(!empty($ekart)){
                    if($ekart->oda=='Yes'){ $oda = 'Yes';}  else { $oda = 'No';}
                    $item = array("image" => base_url('assets/images/ekart.png'),"title" => 'B2B', "center" => $ekart->city,"status" => 'Yes',"oda" => $oda);
	                array_push($directory_arr, $item);
                 }
                  $ekart = $this->supportmodel->search_col('ekart10','city,oda',array('pincode' => $pincode,'lm'=>'Yes'));
                 if(!empty($ekart)){
                    if($ekart->oda=='Yes'){ $oda = 'Yes';}  else { $oda = 'No';}
                    $item = array("image" => base_url('assets/images/ekart.png'),"title" => '10Kg', "center" => $ekart->city,"status" => 'Yes',"oda" => $oda);
	                array_push($directory_arr, $item);
                 }
                 ///------ rivigo --------//
                 $rivigo = $this->supportmodel->search_col('rivigopin','delivery',array('pincode' => $pincode));
                 if(!empty($rivigo) && $rivigo->delivery=='Yes'){
                    $item = array("image" => base_url('assets/images/rivigo.png'),"title" => '', "center" => $center,"status" => 'Yes',"oda" => 'No');
	                array_push($directory_arr, $item);
                 }
                 ///------ oxygen --------//
                 $oxygen = $this->supportmodel->search_col('oxygen','state,oda',array('pincode' => $pincode));
                   if(!empty($oxygen)){ if($oxygen->oda=='ODA'){ $oda = 'Yes';}  else { $oda = 'No';}
                      $item = array("image" => base_url('assets/images/Oxygen.png'),"title" => '', "center" => $oxygen->state,"status" => 'Yes',"oda" => $oda);
	                  array_push($directory_arr, $item);
                  }
                  ///------ delhivery b2c --------//
                   $del = $this->supportmodel->search_col('partner','api',"partner like '%Delhivery%'");
                     if(!empty($del)){
                   $url = 'https://track.delhivery.com/c/api/pin-codes/json/?token='.$del->api.'&filter_codes='.$pincode;
                   $res = file_get_contents($url);
                   $characters = json_decode($res);
                   if(!empty($characters->delivery_codes)){ $b2c = $characters->delivery_codes[0]->postal_code;
                      $item = array("image" => base_url('assets/images/Logo_1.png'),"title" => 'B2C', "center" => $b2c->inc,"status" => 'Yes',"oda" => 'No');
	                  array_push($directory_arr, $item);
                   }}
                   ///------ ekart --------//
                   $ekart1 = $this->supportmodel->search_col('ekartb2c','delivery',array('pincode' => $pincode));
                   if(!empty($ekart1) && $ekart1->delivery=='Yes'){
                        $item = array("image" => base_url('assets/images/ekart.png'),"title" => '', "center" => $center,"status" => 'Yes',"oda" => 'No');
	                    array_push($directory_arr, $item);
                   }
                   ///------ xpress --------//
                    $xpress = $this->supportmodel->search_col('xpress_pin','lm,city',array('pincode' => $pincode));
                   if(!empty($xpress) && $xpress->lm=='Yes'){
                         $item = array("image" => base_url('assets/images/Xpressbees.jpg'),"title" => '', "center" => $xpress->city,"status" => 'Yes',"oda" => 'No');
	                    array_push($directory_arr, $item);
                   }
                   ///------ amazon --------//
                     $amazon = $this->supportmodel->search_col('amazon','city',array('pincode' => $pincode));
                    if(!empty($amazon)){
                         $item = array("image" => base_url('assets/images/amazon.png'),"title" => '', "center" => $amazon->city,"status" => 'Yes',"oda" => 'No');
	                    array_push($directory_arr, $item);
                    }
                    ///------ ecom --------//
                     $ecom = $this->supportmodel->search_col('ecom','city',array('pincode' => $pincode));
                    if(!empty($ecom)){
                         $item = array("image" => base_url('assets/images/Ecom.png'),"title" => '', "center" => $ecom->city,"status" => 'Yes',"oda" => 'No');
	                    array_push($directory_arr, $item);
                    }

                    ///------ shree maruti --------//
                     $adel = $this->supportmodel->search_col('partner','api',"partner like '%Shree Maruti%'");
                    if(!empty($adel)){
                    $data =array('fromPincode' =>(int)$pincode,'toPincode' => (int)$pincode,'isCodOrder' =>true,'deliveryMode'=>'SURFACE');
                    $url = 'https://apis.delcaper.com/fulfillment/public/seller/order/check-ecomm-order-serviceability';
                    $data_json = json_encode($data);
                    $output = $this->curlpost($url, '', $data_json);
                    if($output['status']==200 && $output['data']['serviceability']){
                         $item = array("image" => base_url('assets/images/shree_maruti.png'),"title" => '', "center" => $city,"status" => 'Yes',"oda" => 'No');
	                    array_push($directory_arr, $item);
                    }
                    }
                     ///------ shadowfax --------//
                    $adel = $this->supportmodel->search_col('partner','api',"partner like '%Shadowfax%'");
                    if(!empty($adel)){
                    $url = 'https://dale.shadowfax.in/api/v1/clients/serviceability/?service=customer_delivery&pincodes='.$pincode;
                    $htoken = 'Authorization: Token '.$adel->api;
                    $output = $this->curlget($url,$htoken,'');
                    if(sizeof($output)>0){
                         $item = array("image" => base_url('assets/images/shadowfax.png'),"title" => '', "center" => $city,"status" => 'Yes',"oda" => 'No');
	                    array_push($directory_arr, $item);
                    }
                    }
                  $this->response(['status' => TRUE,'message' => 'Success','data'=>$directory_arr], REST_Controller::HTTP_OK);
            }
            else { $this->response(['status' => FALSE,'message' =>"Provide pincode."], REST_Controller::HTTP_BAD_REQUEST);}
        }

        public function tracking_get($order_no,$login=''){
        
            if(!empty($order_no)){
               $ScanDetail = [];
               $size = strlen($order_no);
               $con='';
               if(!empty($login)){$con = " and login_id='".$login."'";}
               $b2b = $this->supportmodel->search_col('order_waybills','pickupDate,panel,delivered,order_id,date,lrnum,lastpay,insurance,awb_status,topay,ftopay,d_mode,profit,customer_id,statusDate,waybills,amount,cweight,qty,total,login_id,inv,ewaybill',"(lrnum='".$order_no."' or waybills like '%".$order_no."%')".$con);
               if(!empty($b2b) && $size>7){$order=$b2b; $panel='b2b';}
               else {  $order = $this->supportmodel->search_col('b2c_waybills','id,order_pk,login_id,order_id,date,img_link,pickupDate,insurance,profit,lastpay,total,topay,ftopay,payment_mode,address,name,pin,city,state,phone,waybill,quantity,charged_weight,ship_with,statusDate,cod_amount,status',"(waybill='".$order_no."' or tracking_id='".$order_no."' or mps like '%".$order_no."%')".$con); $panel='b2c';}
               if(!empty($order) && $size>5){
                   $embargo = $this->supportmodel->find_col('registration','embargo',$order->login_id)->embargo;
                    $lastpay= $order->lastpay;
                   if(!empty($order->profit)){ $profit= $order->profit;} else {$profit=0;}
                    $insurance= $order->insurance;
                     $label='';
                     $pickupDate=$order->pickupDate;
                   $ship = [];
                    if($panel=='b2b'){
                        $slab='B2B';
                        $ppanel=$order->panel;
                      if($order->panel=='Delhivery Dense'){ $title= 'Dense';}else if($order->panel=='Delhivery Cargo'){$title= 'Cargo';}else if($order->panel=='Delhivery Lite'){$title= 'Lite';}else { $title= 'B2B';}
                      $inv = sizeof(explode(',', $order->inv));
                      if(!empty($order->ewaybill)){ $ewaybill= sizeof(explode(',', $order->ewaybill));} else{ $ewaybill= 0;}
                      $status = $order->awb_status;
                      if($order->topay=='Yes'){$mode='To-Pay';}
                      else if($order->ftopay=='Yes'){$mode='Franchise ToPay';}
                      else if($order->d_mode=='Prepaid'){$mode='Prepaid';}
                      else{$mode='COD';}
                      $custumer = $this->supportmodel->find('address',$order->customer_id);
                      $name = $custumer->name;
                      $address = $custumer->address;
                      $city = $custumer->city;
                      $state = $custumer->state; 
                      $pincode = $custumer->pincode;
                      $phone = $custumer->phone;
                      $master= explode(',',$order->waybills)[0];
                      if($status=='Delivered' || $status=='RTO'){   $delivered = date('M d, Y',strtotime($order->statusDate));}else{$delivered='';}
                      $lr= $order->lrnum;
                    if($order->d_mode=='Prepaid'){$cod_amt=0;} else {  $cod_amt= $order->amount; }
                      $box = $order->qty;
                      $weight = $order->cweight;
                      $recon = $this->supportmodel->search_col('weight_recon','charged_weight',array('awb'=>$order->lrnum));
                      if($recon){$weight = $recon->charged_weight;}
                      $now = date("Y-m-d H:i:s");
                      $promised =date("M d, Y H:i A", strtotime("+75 hours $now")); 
                        if (stripos($order->panel, 'DTDC') !== false) {
                            $img = base_url('assets/images/DTDC.png');
                            try {
                                $tracking = $this->dtdc_tracking($order);
                                $status = $tracking['status'];
                                $ScanDetail = $tracking['scans'];
                                if ($tracking['pickup']) $pickupDate = $tracking['pickup'];
                                if ($tracking['delivered']) $delivered = $tracking['delivered'];
                                if ($tracking['edd']) $promised = $tracking['edd'];
                            } catch (RuntimeException $e) {
                                $this->response(['status'=>FALSE, 'message'=>$e->getMessage()], REST_Controller::HTTP_OK);
                                return;
                            }
                        }else if(strpos($order->panel, 'Bluedart')!==false){
                            $img = 'https://truxcargo.com/assets/img/Bluedart.png';
                            $fetch = $this->bluedart_tracking($order->panel, $order->lrnum);

                            if(!empty($fetch) && array_key_exists("Shipment",$fetch['ShipmentData'])){
                               $output = $fetch['ShipmentData']['Shipment'][0];
                              if(!empty($output) && array_key_exists("Scans",$output)){
                                 
                                  $st1=$output['StatusType'];
                                  if(sizeof($output['Scans'])>0){
                                      if(array_key_exists("ScanDetail",$output['Scans'][0])){
                                         $st=$output['Scans'][0]['ScanDetail']['Scan'];
                                         $st1=$output['Scans'][0]['ScanDetail']['ScanType'];
                                      }
                                      else {$st=$output['Scans'][0]['Scan']; $st1=$output['Scans'][0]['ScanType'];}
                                  } else {$st='';}
                       
                                 if($st1!='NF' && !empty($st)){
                                if(strpos($st, 'SHIPMENT DELIVERED')!==false || $st1=='DL'){$status ='Delivered';   if(empty($order->delivered)){$delivered =date('Y-m-d',strtotime($output['StatusDate']));}}
                                else if(strpos($st, 'OUT FOR DELIVERY')!==false){$status ='Dispatched';}
                                else if((strpos($st, 'SHIPPER INSTRUCTED TO RTO THE SHIPMENT')!==false || strpos($st, 'PICKUP RE-SCHEDULED')!==false || strpos($st, 'PICKUP CANCELLED')!==false ||  strpos($st, 'PICKUP CLOSED')!==false || strpos($st, 'CANCEELED')!==false || strpos($st, 'P/U UNSUCCESSFUL,')!==false || strpos($st, 'DUPLICATE TOKEN CLOSED')!==false  || strpos($st, 'P/U CANCELLED')!==false || strpos($st, 'PINCODE NOT SERVICEABLE')!==false || strpos($st, 'PICKUP HANDLED BY ANOTHER COURIER')!==false || strpos($st, 'FORWARD SHIPMENT DELAYED')!==false || strpos($st, 'CANCELLED')!==false ) && $st1=='PU'){$status ='Not Picked';}
                                else if((strpos($st, 'SHIPPER INSTRUCTED TO RTO THE SHIPMENT')!==false || strpos($st, 'RETURN TO SHIPPER')!==false || strpos($st, 'DELIVERED BACK TO SHIPPER')!==false ) && $st1=='RT'){$status ='Not Picked';}
                                else if(strpos($st, 'DELAY')!==false){$status ='Pending';}
                                else if((strpos($st, 'SHIPMENT RETURNED BACK TO SHIPPER')!==false )){$status ='Not Picked';}
                                else if(strpos($st, 'booked')!==false || strpos($st, 'PICKUP HAS BEEN REGISTERED')!==false || strpos($st, 'PICKUP EMPLOYEE IS OUT TO P/U SHIPMENT')!==false || strpos($st, 'AUTO PICKUP REGISTERED')!==false){$status ='Manifested';}
                                else if(strpos($st, 'RTO')!==false || $st1=='RD' || $st1=='RT'){$status ='RTO';}
                                else {$status ='In Transit'; }
                                
                               
                          //  echo $status;
                                if(array_key_exists("ExpectedDelivery",$output)){ $promised = date('M d, Y',strtotime($output['ExpectedDelivery'])); }
                                else { $now = date("Y-m-d H:i:s");   $promised = date("M d, Y h:i A", strtotime("+75 hours $now"));}
                           
                                if(array_key_exists("PickUpDate",$output)){ $pickupDate = date('d-m-Y',strtotime($output['PickUpDate']));}
                          
                                foreach ($output['Scans'] as $key){
                                    if(array_key_exists("ScanDetail",$key)){$key1=$key['ScanDetail'];}else{$key1=$key;}
                                  $item = array(
		            	          "status" => $key1['ScanType'],
			                      "location"  => $key1['ScannedLocation'],
                                  "date"  => date('d-m-Y',strtotime($key1['ScanDate'])),
                                  "scan_code" => $key1['ScanCode'],
                                  "scan_type" => $key1['ScanGroupType'],
			                      "remark"  => $key1['Scan']);
 	                               array_push($ScanDetail, $item);	 
                                } 
                              }
                              } 
                            }
                      } 
                      else if($order->panel=='Critical Log'){
                        
                         $img = base_url('assets/images/criticalog.png');
                        $output = $this->curlpost('https://www.ecritica.co/eFreightLive/api/tracking.php', '', json_encode([
                            'Auth'=>'OTM4MzgzNjMwMzIz', 'DocketNo'=>$order_no
                        ]), '');
                        $details = $output['data']['docketDetails'] ?? [];
                        if (($output['data']['Message'] ?? '') === 'Success' && is_array($details)) {
                            $tracking = self::criticalog_tracking($details, $order->awb_status);
                            $status = $tracking['status'];
                            $ScanDetail = $tracking['scans'];
                            if ($tracking['delivered'] !== '') $delivered = $tracking['delivered'];
                            if (!empty($details['PickupDate']) && strtotime($details['PickupDate'])) $pickupDate = date('d-m-Y', strtotime($details['PickupDate']));
                            if (!empty($details['RevisedDueDate']) && $details['RevisedDueDate'] !== '0000-00-00' && strtotime($details['RevisedDueDate'])) $promised = date('M d, Y', strtotime($details['RevisedDueDate']));
                        }
                      }else if($order->panel=='Xpressbees'){
                          
                        $api =$this->supportmodel->search_col('b2b-partner','apikey',array('title'=>$order->panel));
                      
                        $img = base_url('assets/images/Xpressbees.jpg');
                        $url= 'https://xbclientapi.xbees.in/TrackingService.svc/CargoShipmentTracking';
                        //$api = 'mHgxmrVS12540ezCEoA0kw';
                        $params = array("AWBNumber" => $order_no, "Type" => 'Parent');
                        $data_json = json_encode($params);
                        
                        $output = $this->curlpost( $url, '', $data_json, 'XBKey: '.$api->apikey );
                       
                        $ScanDetail = [];

                        if( $output['CargoManifestDetails']['ReturnCode'] == 100 && !empty($output['CargoManifestDetails']['ParentShipmentDetails'][0]) ){
                    
                            $parent = $output['CargoManifestDetails']['ParentShipmentDetails'][0];
                            $statusDetails = $parent['StatusDetails'];
                    
                            $directory_arr = [];
                    
                            for($i=0; $i<count($statusDetails); $i++){
                    
                                $st = $statusDetails[$i];
                    
                                $directory_arr[] = [
                                    "status" => $st['StatusCode'],
                                    "info"   => $parent['CurrentLocation'],
                                    "remark" => $st['MPSDetails'][0]['Remark'] ?? '',
                                    "date"   => $parent['UpdatedDate']
                                ];
                            }
                                
                            // reverse order
                            $size = sizeof($directory_arr) - 1;
                    
                            for ($i = $size; $i >= 0; $i--) {
                    
                                $ScanDetail[] = [
                                    "status"   => $directory_arr[$i]['status'],
                                    "location" => $directory_arr[$i]['info'],
                                    "remark"   => $directory_arr[$i]['remark'],
                                    "date"     => $directory_arr[$i]['date']
                                ];
                            }
                    
                            $latest = $directory_arr[$size]['status'];
                            $statusCode = strtoupper(trim($latest));
                            
                            if($statusCode == 'INSCANPENDING'){
                                $status = 'Manifested';
                            }
                            else if($statusCode == 'DLVD'){ 
                                $status = 'Delivered';
                                $post['delivered'] = date('d-m-Y', strtotime($directory_arr[$size]['date']));
                            }
                            else if($statusCode == 'OFD'){
                                $status = 'Dispatched';
                            }
                            else if($statusCode == 'IT' || $statusCode == 'STD'){
                                $status = 'In Transit';
                            }
                            else if($statusCode == 'UD' || $statusCode == 'UAD'){
                                $status = 'Undelivered';
                            }
                            else if($statusCode == 'RTO'){
                                $status = 'RTO';
                                $rto_status = 'RTO_INTRANSIT';
                            }
                            else if($statusCode == 'RTD'){
                                $status = 'RTO';
                                $rto_status = 'RTO_Delivered';
                            }
                            else if($statusCode == 'LOST'){
                                $status = 'LOST';
                            }
                            else{
                                $status = 'Pending';
                            }
                        }
                        
                      }
                      else{
                         $img = base_url('assets/images/delhivery.png');
                         $key = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$order->panel));
                         $url = 'https://ltl-clients-api.delhivery.com/lrn/track?lrnum='.trim($order->lrnum);
                          $accesstoken = 'Bearer '.$key->jwt;
                         $fetch = $this->curlget($url,$accesstoken);
                  
                         if(!empty($fetch) && array_key_exists("success",$fetch) && $fetch['success']){

                           if(array_key_exists("estimated_date",$fetch['data']['wbns'][0]) && !empty($fetch['data']['wbns'][0]['estimated_date'])){ $promised = date('M d, Y',strtotime($fetch['data']['wbns'][0]['estimated_date'])); }
                           else { $now = date("Y-m-d H:i:s");   $promised = date("M d, Y h:i A", strtotime("+75 hours $now"));}

                           if(array_key_exists("pickup_date",$fetch['data']['wbns'][0])){
                               $pickupDate = date('d-m-Y',strtotime($fetch['data']['wbns'][0]['pickup_date']));
                           }
                           $status = $fetch['data']['wbns'][0]['status'];
                            $remark = $fetch['data']['wbns'][0]['scan_remark'];


                           if($status=='RETURN_OFD' || $status=='RECEIVED_AT_RETURN_CENTER' || $status=='RETURNED_INTRANSIT'){
                               $status='RTO';
                               $rto_status='RTO_INTRANSIT';
                           }
                           else if($status=='RETURN_DELIVERED'){$rto_status='RTO_Delivered';
                               $status='RTO';
                               $rto_status='RTO_Delivered';
                           }
                           else if($status=='NOT_PICKED' || $remark=='Seller cancelled the order'){$status='Not Picked';}
                           else if($status=='LOST'){$status='LOST';}
                           else if($status=='DELIVERED'){$status='Delivered';}
                           else if($status=='OFD'){$status='Dispatched';}
                           else if($status=='MANIFESTED'){$status='Manifested';}
                           else if($status=='UNDEL_REATTEMPT'){$status='Pending';}
                           else {$status='In Transit';}

                           $directory_arr = [];
                           foreach ($fetch['data']['wbns'] as $key){
                                $item = array(
		            	          "status" => $key['status'],
			                      "info"  => $key['location'],
                                  "date"  => date('M d, Y h:i A',strtotime($key['scan_timestamp'])),
			                      "remark"  => $key['scan_remark']);
	                        array_push($directory_arr, $item);
                           }
                           $size = sizeof($directory_arr)-1;
                           for($i=$size;$i>=0;$i--) {
                                $item = array("status" => $directory_arr[$i]['status'],"location"=> $directory_arr[$i]['info'],"remark" => $directory_arr[$i]['remark'],"date" => $directory_arr[$i]['date'] );
	                        array_push($ScanDetail, $item);
                           }
                         }
                      }
                    }
                    else{
                        $slab='B2C';
                        $inv=$ewaybill = '';
                       if($order->topay=='Yes'){$mode='To-Pay';}
                       else if($order->ftopay=='Yes'){$mode='Franchise ToPay';}
                       else if($order->payment_mode=='Prepaid'){$mode='Prepaid';}
                       else{$mode='COD';}
                       if(empty($lastpay)){  $lastpay= $order->total;}
                       $name = $order->name;
                       $address = $order->address;
                       $city = $order->city;
                       $state = $order->state;
                       $pincode = $order->pin;
                       $phone = $order->phone;
                       $master='';
                       $lr= $order->waybill;
                       $box = $order->quantity;
                       $weight = $order->charged_weight/1000;
                       $recon = $this->supportmodel->search_col('weight_recon','charged_weight',array('awb'=>$order->waybill));
                      if($recon){$weight = $recon->charged_weight/1000;}
                      if($order->payment_mode=='Prepaid'){$cod_amt=0;} else{ $cod_amt= $order->cod_amount;}
                       $partner = $this->supportmodel->find_col('partner','partner,api,client,id,username,password',$order->ship_with);
                       $key = $partner->api;
                       $ppanel= $partner->partner;

                       $status= $order->status;
                       $pickupDate= $order->pickupDate;
                       $ss= explode(' ',$partner->partner);
                       if(sizeof($ss)>1 && $partner->partner!='Shree Maruti'){ $title = $ss[1];}else{$title='';}

                       if($status=='Delivered' || $status=='RTO'){  $delivered = date('M d, Y',strtotime($order->statusDate));}else{$delivered='';}
                       $now = date("Y-m-d H:i:s");   $promised =date("M d, Y h:i A", strtotime("+45 hours $now"));

                       if(strpos($partner->client, 'Intargos')!==false){
                           if(strpos($partner->partner, 'Bluedart')!==false){ $img = base_url('assets/images/Bluedart.png');}
                           else if(strpos($partner->partner, 'Xpressbees')!==false){ $img = base_url('assets/images/Xpressbees.jpg');}
                           else if(strpos($partner->partner, 'Delivery')!==false){ $img = base_url('assets/images/delhivery.png');}
                           else if(strpos($partner->partner, 'Ecom')!==false){ $img = base_url('assets/images/Ecom.png');}
                           else if(strpos($partner->partner, 'DTDC')!==false){  $img = base_url('assets/images/DTDC.png');}

                            $url = 'https://app.intargos.com/api/ShipmentTracking';
                          //  $htoken = "signature: ".$partner->api;
                              $htoken = "signature: ".$key;
                              $params = array('waybill'=>$order_no);
                              $data_json = json_encode($params);
                              $characters = $this->curlpost($url, '', $data_json,$htoken);
                            if(array_key_exists("trackingdata",$characters) && $characters['status']){
                                $size = sizeof($characters['trackingdata']);
                                $st=$st1='';
                                if($size==1){$st = $characters['trackingdata'][$size-1]['Status'];}
                                else if($size>1){$st = $characters['trackingdata'][$size-1]['Status'];}
                                if($size>2){ $st1 = $characters['trackingdata'][$size-2]['Status'];}

                                if($st=='Ready for Pickup' || $st=='Manifested' || $st=='Pickup Pending'){$status ='Manifested';}
                                else if($st=='Cancelled' || $st=='NOT_PICKED_UP' || $st=='Not Picked'){$status ='Not Picked';}
                                else if($st=='Dispatched' || $st=='Out For Delivery'){$status ='Dispatched';}
                                else if($st=='Pending'){$status ='Pending';}
                                else if($st=='Delivered' || $st1=='Delivered'){$status ='Delivered';}
                                else if($st=='Lost/Missed'){$status ='LOST';}
                                else if($st=='RTO' || $st=='RTS'){$status ='RTO'; }
                                else{$status ='In Transit';}

                                $directory_arr = [];
                                foreach ($characters['trackingdata'] as $track){
                                    if($track['Status']=='Picked' || ($track['Status']=='In Transit') && $track['Remark']=='Booked - ' || $track['Remark']=='Pickup Done'){ $pickupDate=date('d-m-Y',strtotime($track['DateandTime']));}
                                    $item = array("status" => $track['Status'],"location" => $track['Location'],"remark" => $track['Remark'],"date" => date('d-m-Y h:i:s a',strtotime($track['DateandTime'])));
	                                array_push($directory_arr, $item);
                                }
                                for($i=$size-1;$i>=0;$i--) {
                                   $item = array("status" => $directory_arr[$i]['status'],"location"=> $directory_arr[$i]['location'],"remark" => $directory_arr[$i]['remark'],"date" => $directory_arr[$i]['date'] );
	                               array_push($ScanDetail, $item);
                                }
                              }
                       }
                       else if(strpos($partner->partner, 'Xpressbees')!==false){
                          $img = base_url('assets/images/Xpressbees.jpg');
                          if($partner->client=='Prepaid'){
                           $url = 'https://shipment.xpressbees.com/api/shipments2/track/'.$order_no;
                           $xpress = $this->supportmodel->search_col('xprestoken','token',array('title'=>$partner->username));
                           $token = 'Token '.$xpress->token;
                           $characters = $this->curlget($url, $token);
                           $label= $order->img_link;

                           if(array_key_exists("status",$characters) && $characters['status']){
                              if(sizeof($characters['data']['history'])>0){
                                $remark = $characters['data']['history'][0]['message'];
                                $st = $characters['data']['history'][0]['status_code'];

                                if($characters['data']['status']=='cancelled' || $remark=='Pickup cancelled'  || $remark=='Pickup Not Done'  || $remark=='Shop Closed'){$status ='Not Picked';}
                                else if($st=='IT' || $st=='N/A' || $st=='RAD'){$status ='In Transit';}
                                else if($st=='OFD'){$status ='Dispatched';}
                                else if($st=='EX'){$status ='Pending';}
                                else if($st=='DL'){$status ='Delivered';}
                                else if($st=='RT' || $st=='RT-IT' || $st=='RT-DL'){$status ='RTO'; }
                                else{$status ='Manifested';}

                                foreach ($characters['data']['history'] as $track){
                                 if(array_key_exists("status_code",$track)){
                                   if($track['message']=='Pick up done' || $track['message']=='Pickup Done'){ $pickupDate=date('d-m-Y',strtotime($track['event_time']));}
                                    $item = array("status" => $track['status_code'],"location"=> $track['location'],"remark" => $track['message'],"date" => $track['event_time']);
	                            array_push($ScanDetail, $item);
                                 }
                                }}
                            }
                          }
                          else{
                            $url = 'https://apishipmenttracking.xbees.in/GetShipmentAuditLog';
                            $xpress = $this->supportmodel->search_col('xprestoken','token',array('title'=>$partner->username));
                            $token = 'token: '.$xpress->token;
                            $token1 = 'versionnumber: v1';
                            $params = array('AWBNumber'=>$order_no);
                            $data_json = json_encode($params);
                            $characters = $this->curlpost1($url, '', $data_json,$token,$token1);
                          // print_r($characters);
                           if($characters['ReturnCode']==100){
                              if(sizeof($characters['ShipmentLogDetails'])>0){
                                $remark = $characters['ShipmentLogDetails'][0]['Description'];
                                $st = $characters['ShipmentLogDetails'][0]['ShipmentStatus'];
                                if($st=='RTON' || $st=='PND'){$status ='Not Picked';}
                                else if($st=='DRC' || $st=='OFP'){$status ='Manifested';}
                                else if($st=='OFD'){$status ='Dispatched';}
                                else if($st=='LOST'){$status ='LOST';}
                                else if($st=='UD'){$status ='Pending';}
                                else if($st=='DLVD'){$status ='Delivered';}
                                else if($st=='RTO' || $st=='RTD' || $st=='RT-DL'){$status ='RTO'; }
                                else{$status ='In Transit';}

                                foreach ($characters['ShipmentLogDetails'] as $track){
                                   if($track['ShipmentStatus']=='PUD' || $track['ShipmentStatus']=='PKD'){ $pickupDate=date('d-m-Y',strtotime($track['ShipmentStatusDateTime']));}
                                   $item = array("status" => $track['Description'],"location"=> $track['HubLocation'],"remark" => $track['Process'],"date" => $track['ShipmentStatusDateTime']);
	                               array_push($ScanDetail, $item);
                                }
                              }
                            }
                          }
                       }
                       else if(strpos($partner->partner, 'Shree Maruti')!==false){
                          $img = base_url('assets/images/shree_maruti.png');
                           $url = 'https://apis.delcaper.com/fulfillment/public/seller/order/order-tracking/'.$order_no;
                           $xpress = $this->supportmodel->search_col('xprestoken','token',array('title'=>$partner->username));
                           $accesstoken = 'Bearer '.$xpress->token;
                           $characters = $this->curlget($url, $accesstoken,'');
                          // print_r($characters);
                            if(array_key_exists("success",$characters) && $characters['success'] && $characters['status']==200){
                                if(array_key_exists("orderStateInfo",$characters['data'])){$log='orderStateInfo';}else{$log='orderStateLogs';}
                                $size = sizeof($characters['data'][$log]);
                                $remark = $characters['data'][$log][$size-1]['state'];
                                $remark1 = $characters['data'][$log][$size-2]['state'];
                                $st = $characters['data']['orderStatus'];

                                if($st=='NEW' || $st=='Pickup cancelled' || $st=='IN_PROCESS' || $st=='READY_FOR_DISPATCH' || $st=='OUT_FOR_PICKUP'){$status ='Manifested';}
                                else if($st=='CANCELED' || $st=='NOT_PICKED_UP'){$status ='Not Picked';}
                                else if($st=='DELIVERED' || $remark1=='DELIVERED' || $remark=='DELIVERED'){$status ='Delivered';}
                                else if($st=='OUT_FOR_DELIVERY'){$status ='Dispatched';}
                                else if($st=='ON_HOLD' || $st=='UNDELIVERED'){$status ='Pending';}
                                else if($st=='RTO' || $st=='RTO_DELIVERED' || $st=='RTO_IN_TRANSIT' || $st=='RTO_OUT_FOR_DELIVERY'){$status ='RTO'; }
                                else{$status ='In Transit';}

                                $directory_arr = [];
                                foreach ($characters['data'][$log] as $track){
                                 if(array_key_exists("shipperOrderId",$track)){
                                    if($track['state']=='PICKED_UP' || $track['state']=='IN_PROCESS'){ $pickupDate=date('d-m-Y',strtotime($track['createdAt']));}
                                    $item = array("status" => $track['state'],"date" => date('d-m-Y h:i:s a',strtotime($track['createdAt'])));
	                                array_push($directory_arr, $item);
                                  }
                                }
                                for($i=$size-1;$i>=0;$i--) {
                                   $item = array("status" => $directory_arr[$i]['status'],"location"=> '',"remark" => '',"date" => $directory_arr[$i]['date'] );
	                               array_push($ScanDetail, $item);
                                }
                              }
                       }
                       else if(strpos($partner->partner, 'Borzo')!==false){
                          $img = base_url('assets/images/borzo.svg');
                           $wconfig = $this->supportmodel->find_col('config','borzo',1);
                          $url = 'https://robot-in.borzodelivery.com/api/business/1.6/orders?order_id='.$order_no;
                          $htoken = "X-DV-Auth-Token: ".$wconfig->borzo;
                          $fetch = $this->curlget($url, '',$htoken);
                         // print_r($fetch);
                          if($fetch['is_successful']){
                              $st=$fetch['orders'][0]['status'];
                              if($st=='completed'){
                                  $status='Delivered';
                                  $post['remark'] = 'Completed';
                                  $post['statusLocation'] = $order->city;
                                  $post['statusDate'] = date('d-m-Y H:i',strtotime($fetch['orders'][0]['finish_datetime']));
                              }
                              else if($st=='canceled'){ $status='Not Picked';}
                              else if($st=='new'){ $status='Manifested';}
                              else {$status='In Transit';}
                          }
                          $directory_arr = [];
                          foreach ($fetch['orders'][0]['points'] as $key){
                             $item = array("info"    => substr($key['address'],0,30));
	                         array_push($directory_arr, $item);
                           }
                          $size = sizeof($directory_arr)-1;
                         for($i=$size;$i>=0;$i--) {
                          if($i==0){$stt='Manifested'; $date=$fetch['orders'][0]['created_datetime'];}
                          else {$stt=$status;  $date=$fetch['orders'][0]['finish_datetime'];  $pickupDate=date('d-m-Y',strtotime($date));}

                           $item = array("status" =>$stt,"location"=> $directory_arr[$i]['info'],"remark" => '',"date" => $date );
                          array_push($ScanDetail, $item);
                        }
                        $apiurl = 'https://robot-in.borzodelivery.com/api/business/1.6/labels?type=pdf&order_id[]='.$order_no;
                        $output = $this->curlget($apiurl,'',$htoken);
                        if($output['is_successful']){
                            $label = $output['labels'][0]['content_base64'];
                        }

                       }
                       else if(strpos($partner->partner, 'India Post')!==false){
                          $img = base_url('assets/images/indiapost.jpg');
                       }
                       else if(strpos($partner->partner, 'Amazon')!==false){
                           $img =  base_url('assets/images/amazon.png');
                           $apiurl = '/shipping/v2/tracking';
                           $t='carrierId='.$order->order_pk.'&trackingId='.trim($order_no);
                           $characters = $this->amazonpost($apiurl,'','GET',$t);
                        //  print_r($characters);
                           if(!empty($characters['payload'])){
                                $size = sizeof($characters['payload']['eventHistory']);
                                $st = $characters['payload']['summary']['status'];
                                if($size>3){$st1=$characters['payload']['eventHistory'][$size-2]['eventCode'];}else {$st1='';}
                                if($status=='RTO' && $st!='Delivered'){$st='Rejected';}

                                if($st=='ReadyForReceive' || $st=='PreTransit'){$status ='Manifested';}
                                else if($st=='PickupDone'){$status ='In Transit';}
                                else if($st=='PickupCancelled'){$status ='Not Picked';}
                                else if($st=='Lost' || $st=='Destroyed'){$status ='LOST';}
                                else if($st=='OutForDelivery'){$status ='Dispatched';}
                                else if($st=='Delivered' || $st1=='Delivered'){$status ='Delivered';}
                                else if($st=='Rejected' || $st=='Undeliverable'){$status ='RTO'; }
                                else{$status ='In Transit' ;}

                               $directory_arr = [];
                             if(array_key_exists('eventHistory',$characters['payload'])){
                               foreach ($characters['payload']['eventHistory'] as $key){
                                  if(empty($key['location'])){$city = $remark=''; }
                                  else {$city = $key['location']['city']; $remark =$key['location']['stateOrRegion'];}
                                    $item = array(
			                        "status" => $key['eventCode'],
			                        "info"   => $city,
			                        "date"   => date('M d, Y h:i A',strtotime($key['eventTime'])),
			                        "remark" => $remark);
	                              array_push($directory_arr, $item);
                               }
                               $size = sizeof($directory_arr)-1;
                               for($i=$size;$i>=0;$i--){
                                   if($directory_arr[$i]['status']=='PickupDone'){ $pickupDate=date('d-m-Y',strtotime($directory_arr[$i]['date']));}
                                    $item = array("status" => $directory_arr[$i]['status'],"location"=> $directory_arr[$i]['info'],"remark" => $directory_arr[$i]['remark'],"date" => $directory_arr[$i]['date'] );
	                           array_push($ScanDetail, $item);
                               }
                             }
                           }
                       }
                       else if(strpos($partner->partner, 'DTDC')!==false){
                            $tok= $partner->username;

                           $img = base_url('assets/images/DTDC.png');
                           $apiurl = 'https://blktracksvc.dtdc.com/dtdc-api/rest/JSONCnTrk/getTrackDetails';
                           $token = 'x-access-token: '.$tok;
                           $params = array('trkType'=>'cnno','strcnno'=>$order_no,'addtnlDtl'=>'Y');
                           $data_json = json_encode($params);
                           $characters = $this->curlpost($apiurl, '', $data_json,$token);

                           if($characters['statusCode']==200 && $characters['status']=='SUCCESS'){
                              if(array_key_exists('trackDetails',$characters)){
                                 $size = sizeof($characters['trackDetails']);
                                 $remark =$characters['trackDetails'][$size-1]['strAction'];
                                 $code = $characters['trackDetails'][$size-1]['strCode'];
                                // echo $code;
                                if($size>2){ $code1 = $characters['trackDetails'][$size-2]['strCode'];} else{$code1='';}
                                 $st = $characters['trackHeader']['strStatus'];
                                 if($remark=='Pickup Scheduled' || $remark=='Pickup Awaited' || $remark=='Softdata Upload' || $remark=='Pickup Reassigned' || $code=='BKD'){ $status='Manifested';}
                                 else if($code=='DLV'){ $status ='Delivered'; }
                                 else if($code1=='DLV' && $st=='In Transit'){ $status ='Delivered'; }
                                 else if($code1=='DLV'){ $status ='Delivered'; }
                                 else if($st=='Pickup Cancelled' || $st=='Archived'  || $remark =='Not Picked' || $code=='STOPDLV' || $code=='PCNO' || $characters['trackDetails'][$size-2]['strAction']=='Not Picked'){$status ='Not Picked';}
                                 else if($code!='RTOW' && (strpos($st, 'RTO')!==false || $code=='RTODLV')){ $status ='RTO'; }
                                 else if($st=='DRS Prepared' || $st=='Reached At Destination' || $st=='In Transit' ||  $st=='Picked Up' ){$status ='In Transit';}
                                 else if($st=='Out For Delivery' || $code=='OUTDLV' || $code=='PREPERD' ){$status ='Dispatched';}
                                 else if($st=='Delivered' || $st=='OTP Based Delivered' || $remark=='OTP Based Delivered'){ $status ='Delivered'; }
                                 else if($st=='Not Delivered'){$status ='Pending';}
                                 else if($code=='RTOW' && $code1=='DLV'){$status ='Delivered';}

                                 $directory_arr = []; $pickupDate='';
                                 foreach ($characters['trackDetails'] as $key){
                                     $dd= substr($key['strActionDate'],0,2).'-'.substr($key['strActionDate'],2,2).'-'.substr($key['strActionDate'],4,4).' '.substr($key['strActionTime'],0,2).':'.substr($key['strActionTime'],2,2);
                                    $item = array(
			                    "status" => $key['strAction'],
			                    "info"   => $key['strOrigin'],
			                    "date"   => $dd,
			                    "remark" => $key['sTrRemarks']);
	                            array_push($directory_arr, $item);

	                              if($key['strAction']=='Picked Up'){ $pickupDate=date('d-m-Y',strtotime($dd));}
                                     else if(empty($pickupDate) && $key['strAction']=='In Transit'){$pickupDate=date('d-m-Y',strtotime($dd));}
                                  }
                                  $size = sizeof($directory_arr)-1;

                                  for($i=$size;$i>=0;$i--) {

                                        $item = array("status" => $directory_arr[$i]['status'],"location"=> $directory_arr[$i]['info'],"remark" => $directory_arr[$i]['remark'],"date" => $directory_arr[$i]['date'] );
	                                array_push($ScanDetail, $item);
                                  }

                              }
                           }
                       }
                       else if(strpos($partner->partner, 'Ecom')!==false){
                           $img = base_url('assets/images/Ecom.png');
                           $curl = curl_init();
                           curl_setopt_array($curl, array(
                               CURLOPT_URL => 'https://plapi.ecomexpress.in/track_me/api/mawbd/?username='.$partner->username.'&password='.$partner->password.'&awb='.$order_no,
                               CURLOPT_RETURNTRANSFER => true,
                               CURLOPT_ENCODING => '',
                               CURLOPT_MAXREDIRS => 10,
                               CURLOPT_TIMEOUT => 0,
                               CURLOPT_FOLLOWLOCATION => true,
                               CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                               CURLOPT_CUSTOMREQUEST => 'GET',
                               CURLOPT_HTTPHEADER => array('x-webhook-version: 2.0'),
                           ));
                           $response = curl_exec($curl);
                           curl_close($curl);

                           $fileContent = str_replace(array("\n", "\r", "\t"), '', $response);
                           $fileContents = trim(str_replace('"', "'", $fileContent));
                           $simpleXml = simplexml_load_string($fileContents);
                           $json = json_encode($simpleXml);
                           $fetch =json_decode(preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $json), true );
                            if(is_array($fetch) && array_key_exists("object",$fetch)){
                                $size = sizeof($fetch['object']['field'][36]['object']);

                                if($size>2){  $st = $fetch['object']['field'][36]['object'][0]['field'][1];}
                                else if(array_key_exists("0",$fetch['object']['field'][36]['object'])){  $st = $fetch['object']['field'][36]['object'][0]['field'][1]; }
                                else { $st = $fetch['object']['field'][36]['object']['field'][1];}

                                if($st=='Soft data uploaded' || $st=='Pickup assigned' || $st=='Pickup failed' || $st=='Out for pickup'){$status ='Manifested';}
                                else if($st=='Field pickup done'){$status ='In Transit'; $pickupDate = date('d-m-Y');}
                                else if($st=='Pickup cancelled by shipper' || $st=='Pickup cancelled by ecom' || $st=='RTO lock' ){  $status ='Not Picked';}
                                else if(($st>='33301'&& $st<='33307') || $st=='333'){$status ='LOST';}
                                else if($st=='Out for delivery'){$status ='Dispatched';}
                                else if($st=='Delivered'){$status ='Delivered';}
                                else if($st=='Returned'){$status ='RTO';}
                                else{$status ='In Transit' ;}
                                 if($size>1){
                                     foreach ($fetch['object']['field'][36]['object'] as $key){
                                       if(array_key_exists('field',$key)){
                                          if(!is_array($key['field'][8])){ $loc = $key['field'][8]; }else{$loc='';}
                                          if(!is_array($key['field'][7])){ $rem = $key['field'][7]; }else {$rem='';}
                                          if(is_array($key['field'][1])){$ss='';}else{$ss=$key['field'][1];}
                                          $item = array("status" => $ss,"location"=> $loc,"remark" => $rem,"date" => $key['field'][0]);

                                          if($key['field'][1]=='Field pickup done' || $key['field'][1]=='Origin facility inscan'){
                                              $d= explode(',',$key['field'][0]);
                                              $pickupDate=date('d-m',strtotime($d[0])).'-'.trim($d[1]);
                                          }
                                          else if(empty($pickupDate) && $status!='Manifested' && $status!='Not Picked' && ($key['field'][1]=='Field pickup done' || $key['field'][1]=='Origin facility inscan')){
                                              $d= explode(',',$key['field'][0]);
                                              $pickupDate=date('d-m',strtotime($d[0])).'-'.trim($d[1]);}
	                                          array_push($ScanDetail, $item);
                                       }
                                     }
                                 }
                            }
                       }
                       else if(strpos($partner->partner, 'Ekart')!==false){
                          $img = base_url('assets/images/ekart.png');
                          $url = 'https://api.ekartlogistics.com/v2/shipments/track/';
                          if($partner->partner=='Ekart 5Kg'){$ecode='TRC'; $eid=12;}

                          $ekart = $this->supportmodel->search_col('xprestoken','token',array('title'=>$partner->client));
                          $token = $ekart->token;
                          $htoken = "HTTP_X_MERCHANT_CODE: ".$ecode;
                          $params = array('tracking_ids' => array(trim($order_no)));
                          $data_json = json_encode($params);
                          $fetch = $this->curlpost($url, $token,$data_json,$htoken);
                 ///  print_r($fetch);
                          if(array_key_exists($order->waybill,$fetch) && $fetch[$order->waybill]!='Not Found'){
                             if($ecode=='TRL'){$row= $fetch[$order->waybill]['shipments'][0]['history']; }
                             else{ $row=$fetch[$order->waybill]['history'];}
                            if(sizeof($row)>0){
                             $st = $row[0]['status']; $st1=$st2='';
                             if(sizeof($row)>2){$st1 = $row[1]['status'];} if(sizeof($row)>3){$st2 = $row[2]['status'];}

                             if(sizeof($row)>1){ $st1=$row[1]['status'];}else {$st1=$st;}
                             if(($st=='shipment_created' || $st=='pickup_scheduled'  || $st=='out_for_pickup' || $st=='pickup_reattempt') &&  $st1!='pickup_cancelled' ){ $status ='Manifested';}
                             else if($st=='pickup_complete'){$status ='In Transit';}
                             else if($st=='pickup_reattempt' || $st=='pickup_out_for_pickup'){$status ='Manifested';}
                             else if($st=='pickup_cancelled' || $st1=='pickup_cancelled' || ($st=='out_for_pickup' && $status=='Not Picked')  || ($st=='pickup_scheduled' && $order->status=='Not Picked') || ($st=='shipment_rto_confirmed' && $st1=='pickup_out_for_pickup')  || ($st=='shipment_rto_confirmed' && $st2=='pickup_out_for_pickup')){$status ='Not Picked';}
                             else if($st=='out_for_delivery'){$status ='Dispatched';}
                             else if($st=='delivered' || $st=='shipment_delivered'){$status ='Delivered';}
                             else if($st=='undelivered_due_to_customer_unavailability' || $st=='undelivered_due_to_rejection_by_customer' || $st=='unsuccessful_delivery_attempt_due_to_address_issues'){$status ='Pending';}
                             else if($st=='rto' || $st=='rto_completed' || $st=='shipment_rto_completed' || $st=='rto_in_transit' || $st=='rto_received' || $st=='shipment_rto_confirmed'){$status ='RTO';}
                             else if($st=='lost'){$status ='LOST';}
                             else{$status ='In Transit' ;}

                             foreach ($row as $key){
                                if(array_key_exists("description",$key)){ $d=$key['description'];}
                                else if(array_key_exists("hubType",$key)){ $d=$key['hubType'];}
                                else{$d = '';}

                                if(array_key_exists("city",$key)){ $city=$key['city'];}
                                else {$city='';}

                                if(array_key_exists("event_date",$key)){ $date =date('d-m-Y h:i A', strtotime($key['event_date']));}
                                else {$date='';}

                                if($key['status']=='pickup_complete' || $key['status']=='shipment_pickup_complete'){ $pickupDate=date('d-m-Y',strtotime($key['event_date']));}
                                 $item = array("status" => $key['status'],"location"=> $city,"remark" => $d,"date" => $date);
	                        array_push($ScanDetail, $item);
                             }
                          }}
                      }
                       else if(strpos($partner->partner, 'Shadowfax')!==false){
                          $img = base_url('assets/images/shadowfax.png');
                          $url = 'https://dale.shadowfax.in/api/v4/clients/orders/'.trim($order_no).'/track/?format=json';
                          $token = 'Token '.$partner->api;
                          $token = 'Token '.$partner->apoi;
                          $fetch = $this->curlget($url, $token,'');
                 ///  print_r($fetch);
                         if($fetch['message']=='Success'){
                            $size = sizeof($fetch['tracking_details']);

                            if($size)  {
                                $st = $fetch['tracking_details'][$size-1]['status_id'];
                                if($st=='new'){$status ='Manifested';}
                                else if($st=='picked'){$status ='In Transit';$post['pickupDate'] = date('d-m-Y',strtotime($fetch['tracking_details'][$size-1]['created']));}
                                else if($st=='cancelled_by_customer' || $st=='cancelled_by_seller'){$status ='Not Picked';}
                                else if($st=='ofd'){$status ='Out For Delivery';}
                                else if($st=='delivered'){$status ='Delivered';}
                                else if($st=='rto' || $st=='rts' || $st=='rts_d'){$status ='RTO';}
                                else if($st=='lost'){$status ='LOST';}
                                else{$status ='In Transit' ;}

                                $directory_arr = [];
                                foreach ($fetch['tracking_details'] as $key){
                                    $item = array(
                                        "status" => $key['status'],
			                            "info"  => $key['location'],
			                            "date"  => date('M d, Y h:i A',strtotime($key['created'])),
			                            "remark"  => $key['remarks']);
	                                 array_push($directory_arr, $item);
                                }
                               $size = sizeof($directory_arr)-1;
                               for($i=$size;$i>=0;$i--) {
                                 $item = array("status" => $directory_arr[$i]['status'],"location"=> $directory_arr[$i]['info'],"remark" => $directory_arr[$i]['remark'],"date" => $directory_arr[$i]['date'] );
	                             array_push($ScanDetail, $item);
                               }
                            }
                          }
                      }
                      else {
                         $img = base_url('assets/images/delhivery.png');
                         $url = 'https://track.delhivery.com/api/v1/packages/json/?waybill='.trim($order_no).'&verbose=2&token='.$key;
                         $characters = $this->curlget($url,'');
                         if(!empty($characters) && array_key_exists("ShipmentData",$characters)){
                           $status = $characters['ShipmentData'][0]['Shipment']['Status']['Status'];
                           $remark = $characters['ShipmentData'][0]['Shipment']['Status']['Instructions'];

                           if($characters['ShipmentData'][0]['Shipment']['Status']['StatusType']=='RT'){$status='RTO';}
                           else if($remark=='Seller cancelled the order'){$status='Not Picked';}

                           if(array_key_exists("ExpectedDeliveryDate",$characters['ShipmentData'][0]['Shipment']) && !empty($characters['ShipmentData'][0]['Shipment']['ExpectedDeliveryDate'])){ $promised = date('M d, Y',strtotime($characters['ShipmentData'][0]['Shipment']['ExpectedDeliveryDate'])); }
                           else { $now = date("Y-m-d H:i:s");   $promised = date("M d, Y h:i A", strtotime("+75 hours $now"));}
                           $pickupDate = date('d-m-Y',strtotime($characters['ShipmentData'][0]['Shipment']['PickUpDate']));
                           $directory_arr = [];
                           foreach ($characters['ShipmentData'][0]['Shipment']['Scans'] as $key){
                             $item = array(
		            	      "status" => $key['ScanDetail']['Scan'],
			                  "type" => $key['ScanDetail']['ScanType'],
			                  "info"  => $key['ScanDetail']['ScannedLocation'],
                              "date"  => date('M d, Y h:i A',strtotime($key['ScanDetail']['ScanDateTime'])),
			                  "remark"  => $key['ScanDetail']['Instructions']);
	                          array_push($directory_arr, $item);
                           }
                           $size = sizeof($directory_arr)-1;
                           for($i=$size;$i>=0;$i--) {
                                $item = array("status" => $directory_arr[$i]['status'],"location"=> $directory_arr[$i]['info'],"remark" => $directory_arr[$i]['remark'].' ('.$directory_arr[$i]['type'].')',"date" => $directory_arr[$i]['date'] );
	                            array_push($ScanDetail, $item);
                           }
                         }
                      }
                    }
                    if($embargo && $status!='Delivered'){
                     if(sizeof($ScanDetail)>0){   $item = array("status" => 'Pending',"location"=> $ScanDetail[0]['location'],"remark" => 'Finance Embargo',"date" => $ScanDetail[0]['date'] );}
                     else{  $item = array("status" => 'Pending',"location"=> '',"remark" => 'Finance Embargo',"date" => date('d M, Y') );}
	                   $ScanDetail= array_merge(array($item),$ScanDetail);
                    }
                    if($status=='Manifested' || $status=='Not Picked'){$pickupDate='';}

                    $ship["slab"] = $slab;
                    $ship["panel"] = $ppanel;
                    $ship["tracking_no"] = $lr;
                    $ship["image"] = $img;
                    $ship["title"] = $title;
                    $ship["inv"] = $inv;
                    $ship["ewaybill"] = $ewaybill;
                    $ship["boxCount"] = $box;
                    $ship["masterNo"] = $master;
                    $ship["status"] = $status;
                    $ship["deliveredDate"] = $delivered;
                    $ship["promisedDate"] = $promised;
                    $ship["label"] = $label;
                    $ship["orderId"] = explode(',',$order->order_id)[0];
                    $ship["mode"] = $mode;
                    $ship["weight"] = "".round($weight,2);
                    $ship["cod_amt"] = "".round($cod_amt,2);
                    $ship["profit"] = "".round($profit,2);
                    $ship["freight"] = "".round($lastpay,2);
                    $ship["insurance"] =$insurance;
                    $ship["manifestDate"] = $order->date;
                    $ship["pickupDate"] = $pickupDate;
                    $ship["scaninfo"] = $ScanDetail;
                    $ship["consignee"] = array(
                     "name" => $name,
                     "address" => $address,
                     "city" => $city,
                     "state" => $state,
                     "pincode" => $pincode,
                     "phone" => $phone
                     );
                     $this->response(['status' => TRUE,'data' => $ship], REST_Controller::HTTP_OK);
               }
               else { $this->response(['status' => FALSE,'message' =>"Wrong Tracking No"], REST_Controller::HTTP_BAD_REQUEST);}
            }
            else { $this->response(['status' => FALSE,'message' =>"Provide tracking no to track."], REST_Controller::HTTP_BAD_REQUEST);}
    }
    
    
    public function check_tracking_get($order_no,$login=''){
       
           
            if(!empty($order_no)){
               $ScanDetail = [];
               $size = strlen($order_no);
               $con='';
               if(!empty($login)){$con = " and login_id='".$login."'";}
               $b2b = $this->supportmodel->search_col('order_waybills','pickupDate,panel,delivered,order_id,date,lrnum,lastpay,insurance,awb_status,topay,ftopay,d_mode,profit,customer_id,statusDate,waybills,amount,cweight,qty,total,login_id,inv,ewaybill',"(lrnum='".$order_no."' or waybills like '%".$order_no."%')".$con);
               if(!empty($b2b) && $size>7){$order=$b2b; $panel='b2b';}
               else {  $order = $this->supportmodel->search_col('b2c_waybills','id,order_pk,login_id,order_id,date,img_link,pickupDate,insurance,profit,lastpay,total,topay,ftopay,payment_mode,address,name,pin,city,state,phone,waybill,quantity,charged_weight,ship_with,statusDate,cod_amount,status',"(waybill='".$order_no."' or tracking_id='".$order_no."' or mps like '%".$order_no."%')".$con); $panel='b2c';}
               if(!empty($order) && $size>5){
                   $embargo = $this->supportmodel->find_col('registration','embargo',$order->login_id)->embargo;
                    $lastpay= $order->lastpay;
                   if(!empty($order->profit)){ $profit= $order->profit;} else {$profit=0;}
                    $insurance= $order->insurance;
                     $label='';
                     $pickupDate=$order->pickupDate;
                   $ship = [];
                    if($panel=='b2b'){
                        $slab='B2B';
                        $ppanel=$order->panel;
                      if($order->panel=='Delhivery Dense'){ $title= 'Dense';}else if($order->panel=='Delhivery Cargo'){$title= 'Cargo';}else if($order->panel=='Delhivery Lite'){$title= 'Lite';}else { $title= 'B2B';}
                      $inv = sizeof(explode(',', $order->inv));
                      if(!empty($order->ewaybill)){ $ewaybill= sizeof(explode(',', $order->ewaybill));} else{ $ewaybill= 0;}
                      $status = $order->awb_status;
                      if($order->topay=='Yes'){$mode='To-Pay';}
                      else if($order->ftopay=='Yes'){$mode='Franchise ToPay';}
                      else if($order->d_mode=='Prepaid'){$mode='Prepaid';}
                      else{$mode='COD';}
                      $custumer = $this->supportmodel->find('address',$order->customer_id);
                      $name = $custumer->name;
                      $address = $custumer->address;
                      $city = $custumer->city;
                      $state = $custumer->state;
                      $pincode = $custumer->pincode;
                      $phone = $custumer->phone;
                      $master= explode(',',$order->waybills)[0];
                      if($status=='Delivered' || $status=='RTO'){   $delivered = date('M d, Y',strtotime($order->statusDate));}else{$delivered='';}
                      $lr= $order->lrnum;
                      if($order->d_mode=='Prepaid'){$cod_amt=0;} else {  $cod_amt= $order->amount; }
                      $box = $order->qty;
                      $weight = $order->cweight;
                      $recon = $this->supportmodel->search_col('weight_recon','charged_weight',array('awb'=>$order->lrnum));
                      if($recon){$weight = $recon->charged_weight;}
                      $now = date("Y-m-d H:i:s");
                      $promised =date("M d, Y H:i A", strtotime("+75 hours $now"));
                 
                        if(strpos($order->panel, 'Bluedart')!==false){
                           
                            $fetch = $this->bluedart_tracking($order->panel, $order->lrnum);
                              echo '<pre>';
                               print_r($fetch);
                               die();

                            if(!empty($fetch) && array_key_exists("Shipment",$fetch['ShipmentData'])){
                               $output = $fetch['ShipmentData']['Shipment'][0];
                               
                               echo '<pre>';
                               print_r($output);
                               die();
                              
                              if(!empty($output) && array_key_exists("Scans",$output)){
                                 
                                  $st1=$output['StatusType'];
                                  if(sizeof($output['Scans'])>0){
                                      if(array_key_exists("ScanDetail",$output['Scans'][0])){
                                         $st=$output['Scans'][0]['ScanDetail']['Scan'];
                                         $st1=$output['Scans'][0]['ScanDetail']['ScanType'];
                                      }
                                      else {$st=$output['Scans'][0]['Scan']; $st1=$output['Scans'][0]['ScanType'];}
                                  } else {$st='';}
                       
                                if($st1!='NF' && !empty($st)){
                                if(strpos($st, 'SHIPMENT DELIVERED')!==false || $st1=='DL'){$status ='Delivered';   if(empty($order->delivered)){$delivered =date('Y-m-d',strtotime($output['StatusDate']));}}
                                else if(strpos($st, 'OUT FOR DELIVERY')!==false){$status ='Dispatched';}
                                else if((strpos($st, 'SHIPPER INSTRUCTED TO RTO THE SHIPMENT')!==false || strpos($st, 'PICKUP RE-SCHEDULED')!==false || strpos($st, 'PICKUP CANCELLED')!==false ||  strpos($st, 'PICKUP CLOSED')!==false || strpos($st, 'CANCEELED')!==false || strpos($st, 'P/U UNSUCCESSFUL,')!==false || strpos($st, 'DUPLICATE TOKEN CLOSED')!==false  || strpos($st, 'P/U CANCELLED')!==false || strpos($st, 'PINCODE NOT SERVICEABLE')!==false || strpos($st, 'PICKUP HANDLED BY ANOTHER COURIER')!==false || strpos($st, 'FORWARD SHIPMENT DELAYED')!==false || strpos($st, 'CANCELLED')!==false ) && $st1=='PU'){$status ='Not Picked';}
                                else if((strpos($st, 'SHIPPER INSTRUCTED TO RTO THE SHIPMENT')!==false || strpos($st, 'RETURN TO SHIPPER')!==false || strpos($st, 'DELIVERED BACK TO SHIPPER')!==false ) && $st1=='RT'){$status ='Not Picked';}
                                else if(strpos($st, 'DELAY')!==false){$status ='Pending';}
                                else if((strpos($st, 'SHIPMENT RETURNED BACK TO SHIPPER')!==false )){$status ='Not Picked';}
                                else if(strpos($st, 'booked')!==false || strpos($st, 'PICKUP HAS BEEN REGISTERED')!==false || strpos($st, 'PICKUP EMPLOYEE IS OUT TO P/U SHIPMENT')!==false || strpos($st, 'AUTO PICKUP REGISTERED')!==false){$status ='Manifested';}
                                else if(strpos($st, 'RTO')!==false || $st1=='RD' || $st1=='RT'){$status ='RTO';}
                                else {$status ='In Transit'; }
                                
                                if(array_key_exists("ExpectedDelivery",$output)){ $promised = date('M d, Y',strtotime($output['ExpectedDelivery'])); }
                                else { $now = date("Y-m-d H:i:s");   $promised = date("M d, Y h:i A", strtotime("+75 hours $now"));}
                           
                                if(array_key_exists("PickUpDate",$output)){ $pickupDate = date('d-m-Y',strtotime($output['PickUpDate']));}
                          
                                foreach ($output['Scans'] as $key){
                                    if(array_key_exists("ScanDetail",$key)){$key1=$key['ScanDetail'];}else{$key1=$key;}
                                  $item = array(
		            	          "status" => $key1['ScanType'],
			                      "location"  => $key1['ScannedLocation'],
                                  "date"  => date('d-m-Y',strtotime($key1['ScanDate'])), 
                                  "scan_code" => $key1['ScanCode'],
                                  "scan_type" => $key1['ScanGroupType'],    
			                      "remark"  => $key1['Scan']);
 	                               array_push($ScanDetail, $item);	
                                } 
                              }
                              }
                            }
                      } 
                      else if($order->panel=='Critical Log'){
                            $img = base_url('assets/images/criticalog.png');
                            $url= 'https://www.ecritica.co/eFreightLive/api/tracking.php';
                            $api = 'OTM4MzgzNjMwMzIz';
                        
                            $params = array(
                                "Auth" => $api,
                                "DocketNo" => $order_no
                            );
                        
                            $data_json = json_encode($params);
                            $output = $this->curlpost($url, '', $data_json, '');
                        
                            $count_status = sizeof($output['data']['docketDetails']['traversal']);
                            $docketDetails = $output['data']['docketDetails'];
                        
                            if($output['data']['Message'] == "Success" && $count_status > 0){
                        
                                $directory_arr = [];
                        
                                if(!empty($docketDetails['PickupDate'])){
                                    $pickupDate = date('d-m-Y', strtotime($docketDetails['PickupDate']));
                                }
                        
                                if(!empty($docketDetails['RevisedDueDate']) && $docketDetails['RevisedDueDate'] != '0000-00-00'){
                                    $promised = date('M d, Y', strtotime($docketDetails['RevisedDueDate']));
                                }else{
                                    $promised = date("M d, Y h:i A", strtotime("+75 hours"));
                                }
                        
                                foreach($docketDetails['traversal'] as $traversal){
                        
                                    $directory_arr[] = array(
                                        "status"    => $traversal['Code'],
                                        "info"      => $traversal['Location'],
                                        "remark"    => '',
                                        "date"      => $traversal['EventDate'],
                                        "scan_code" => $traversal['CodeNumber']
                                    );
                                }
                        
                                // Tracking History Latest First
                                $size = sizeof($directory_arr) - 1;
                        
                                for($i = $size; $i >= 0; $i--){
                        
                                    $ScanDetail[] = array(
                                        "status"    => $directory_arr[$i]['status'],
                                        "location"  => $directory_arr[$i]['info'],
                                        "remark"    => '',
                                        "date"      => $directory_arr[$i]['date'],
                                        "scan_code" => $directory_arr[$i]['scan_code']
                                    );
                                }
                        
                                // Default Status
                                $status = 'In Transit';
                        
                                foreach($directory_arr as $row){
                        
                                    // Delivered
                                    if($row['scan_code'] == '10'){
                        
                                        $status = 'Delivered';
                        
                                        if(date('Y-m-d', strtotime($row['date'])) != '1970-01-01'){
                                            $delivered = date('Y-m-d', strtotime($row['date']));
                                        }
                        
                                        break;
                                    }
                        
                                    // OFD
                                    if($row['scan_code'] == '15'){
                                        $status = 'Dispatched';
                                    }
                        
                                    // Manifested
                                    if(
                                        $row['status'] == 'Short Form Consignment Entered' ||
                                        $row['status'] == 'Shipment Booking' ||
                                        $row['status'] == 'Out For Pickup' ||
                                        $row['status'] == 'Consignment Entered into system'
                                    ){
                                        $status = 'Manifested';
                                    }
                        
                                    // Delay
                                    if(
                                        stripos($row['status'],'delay') !== false ||
                                        stripos($row['status'],'Connectivity not available') !== false
                                    ){
                                        $status = 'Pending';
                                    }
                        
                                    // Pickup Cancel
                                    if($row['remark'] == 'Pickup Cancelled on Arrival'){
                                        $status = 'Not Picked';
                                    }
                        
                                    // RTO
                                    if(stripos($row['status'],'RTO') !== false){
                                        $status = 'RTO';
                                    }
                                }
                        
                                // API Last Event Mapping
                                if(!empty($docketDetails['last_event'])){
                        
                                    $last_code = $docketDetails['last_event']['CodeNumber'];
                        
                                    if($last_code == '10' || $last_code == '14' || $last_code == '17'){
                                        $status = 'Delivered';
                        
                                        if(!empty($docketDetails['DeliveredDate'])){
                                            $delivered = date(
                                                'Y-m-d',
                                                strtotime($docketDetails['DeliveredDate'])
                                            );
                                        }
                                    }
                                }
                            }

                        // $img = base_url('assets/images/criticalog.png');
                        // $url= 'https://www.ecritica.co/eFreightLive/api/tracking.php';
                        // $api = 'OTM4MzgzNjMwMzIz';
                        // $params = array("Auth" => $api, "DocketNo" => $order_no);
                        // $data_json = json_encode($params);
                        // $output = $this->curlpost($url, '', $data_json, '');
       
                        // $count_status = sizeof($output['data']['docketDetails']['traversal']);
                        // $docketDetails =  $output['data']['docketDetails'];
                        
                        // if($output['data']['Message'] == "Success" && $count_status > 0){
                        //   $directory_arr = [];
                        //     for($i=0 ; $i<$count_status; $i++){
                        //         if(!empty($output['data']['docketDetails']['PickupDate'])){
                        //             $pickupDate = date('d-m-Y', strtotime($output['data']['docketDetails']['PickupDate']));
                        //             $remark  = $output['data']['docketDetails']['Booking_Status']['Remark'];
                        //         }
                        //         if (!empty($docketDetails['RevisedDueDate']) && $docketDetails['RevisedDueDate'] != '0000-00-00') {
                        //             $promised = date('M d, Y', strtotime($docketDetails['RevisedDueDate']));
                        //         }else{
                        //             $promised = date("M d, Y h:i A", strtotime("+75 hours"));
                        //         }
                                
                        //       $traversal = $output['data']['docketDetails']['traversal'][$i];
                        //         $item = array(
                        //           "status"  => $traversal['Code'],
                        //           "info"    => $traversal['Location'],
                        //           "remark"  => $traversal['Remark'] ?? '',
                        //           "date"    => $traversal['EventDate'],
                        //           'scan_code' => $traversal['CodeNumber']
                        //       );
                        //       array_push($directory_arr, $item);
                        //     }
                           
                           
                        //       $size =   sizeof($directory_arr) - 1;
                        //       for ($i = $size; $i >= 0; $i--) {
                        //       $item = array(
                        //           "status"   => $directory_arr[$i]['status'],
                        //           "location" => $directory_arr[$i]['info'],
                        //           "remark"   => '',
                        //           "date"     => $directory_arr[$i]['date'],
                        //           'scan_code' => $directory_arr[$i]['scan_code']
                        //       );
                        //       array_push($ScanDetail, $item);
                        //     }
                        //     $status = $directory_arr[$size]['status'];
                           
                            
                        //     if ($directory_arr[$size]['status'] == 'Consignment Delivered Sucessfully' && ($directory_arr[$size]['CodeNumber'] == '10')) {
                              
                        //         if (date('d-m-Y', strtotime($directory_arr[$size]['date'])) != '01-01-1970') {
                        //             $post['delivered'] = date('d-m-Y', strtotime($directory_arr[$size]['date']));
                        //         }
                        //     }elseif ($directory_arr[$size]['remark'] ==  'Pickup Cancelled on Arrival'){
                        //         $status = 'Not Picked';
                        //     }
                        //     elseif ($directory_arr[$size]['status'] == 'Out For Delivery') {
                        //         $status = 'Dispatched';
                        //     } elseif (strpos($directory_arr[$size]['status'], 'delay') !== false) {
                        //         $status = 'Pending';
                        //     } elseif ($directory_arr[$size]['status'] == 'Short Form Consignment Entered' || $directory_arr[$size]['status'] == 'Shipment Booking' || $directory_arr[$size]['status'] == 'Out For Pickup') {
                        //         $status = 'Manifested';
                        //   } elseif (strpos($directory_arr[$size]['status'], 'RTO') !== false) {
                        //         $status = 'RTO';
                        //     }
                           
                        // }

                      }else if($order->panel=='Xpressbees'){
                          $api =$this->supportmodel->search_col('b2b-partner','apikey',array('title'=>$order->panel));
                      
                        $img = base_url('assets/images/Xpressbees.jpg');
                        $url= 'https://xbclientapi.xbees.in/TrackingService.svc/CargoShipmentTracking';
                        //$api = 'mHgxmrVS12540ezCEoA0kw';
                        $params = array("AWBNumber" => $order_no, "Type" => 'Parent');
                        $data_json = json_encode($params);
                        
                        $output = $this->curlpost( $url, '', $data_json, 'XBKey: '.$api->apikey );
                        // echo '<pre>';
                        // print_r($output);
                        // die();
                       
                        $ScanDetail = [];


                       if( $output['CargoManifestDetails']['ReturnCode'] == 100 && !empty($output['CargoManifestDetails']['ParentShipmentDetails'][0]) ){
                    
                            $parent = $output['CargoManifestDetails']['ParentShipmentDetails'][0];
                            $statusDetails = $parent['StatusDetails'];
                            
                            // echo '<pre>';
                            // print_r($statusDetails);
                            // die();
                    
                            $directory_arr = [];
                    
                            for($i=0; $i<count($statusDetails); $i++){
                    
                                $st = $statusDetails[$i];
                    
                                $directory_arr[] = [
                                    "status" => $st['StatusCode'],
                                    "info"   => $parent['CurrentLocation'],
                                    "remark" => $st['MPSDetails'][0]['Remark'] ?? '',
                                    "date"   => $parent['UpdatedDate']
                                ];
                            }
                                
                            // reverse order
                            $size = sizeof($directory_arr) - 1;
                    
                            for ($i = $size; $i >= 0; $i--) {
                    
                                $ScanDetail[] = [
                                    "status"   => $directory_arr[$i]['status'],
                                    "location" => $directory_arr[$i]['info'],
                                    "remark"   => $directory_arr[$i]['remark'],
                                    "date"     => $directory_arr[$i]['date']
                                ];
                            }
                    
                            $latest = $directory_arr[$size]['status'];
                            $statusCode = strtoupper(trim($latest));
                          
                            
                            // echo $statusCode; die();
                            
                            if($statusCode == 'INSCANPENDING'){
                                $status = 'Manifested';
                            }
                            else if($statusCode == 'DLVD'){ 
                                $status = 'Delivered';
                                $post['delivered'] = date('d-m-Y', strtotime($directory_arr[$size]['date']));
                            }
                            else if($statusCode == 'OFD'){
                                $status = 'Dispatched';
                            }
                            else if($statusCode == 'IT' || $statusCode == 'STD'){
                                $status = 'In Transit';
                            }
                            else if($statusCode == 'UD' || $statusCode == 'UAD'){
                                $status = 'Undelivered';
                            }
                            else if($statusCode == 'RTO'){
                                $status = 'RTO';
                                $rto_status = 'RTO_INTRANSIT';
                            }
                            else if($statusCode == 'RTD'){
                                $status = 'RTO';
                                $rto_status = 'RTO_Delivered';
                            }
                            else if($statusCode == 'LOST'){
                                $status = 'LOST';
                            }
                            else{
                                $status = 'Pending';
                            }
                        }
                         
                      }
                      else{
                         $img = base_url('assets/images/delhivery.png');
                         $key = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$order->panel));
                         $url = 'https://ltl-clients-api.delhivery.com/lrn/track?lrnum='.trim($order->lrnum);
                          $accesstoken = 'Bearer '.$key->jwt;
                         $fetch = $this->curlget($url,$accesstoken);
                  
                         if(!empty($fetch) && array_key_exists("success",$fetch) && $fetch['success']){

                           if(array_key_exists("estimated_date",$fetch['data']['wbns'][0]) && !empty($fetch['data']['wbns'][0]['estimated_date'])){ $promised = date('M d, Y',strtotime($fetch['data']['wbns'][0]['estimated_date'])); }
                           else { $now = date("Y-m-d H:i:s");   $promised = date("M d, Y h:i A", strtotime("+75 hours $now"));}

                           if(array_key_exists("pickup_date",$fetch['data']['wbns'][0])){
                               $pickupDate = date('d-m-Y',strtotime($fetch['data']['wbns'][0]['pickup_date']));
                           }
                           $status = $fetch['data']['wbns'][0]['status'];
                            $remark = $fetch['data']['wbns'][0]['scan_remark'];
                           

                           if($status=='RETURN_OFD' || $status=='RECEIVED_AT_RETURN_CENTER' || $status=='RETURNED_INTRANSIT'){
                               $status='RTO';
                               $rto_status='RTO_INTRANSIT';
                           }
                           else if($status=='RETURN_DELIVERED'){$rto_status='RTO_Delivered';
                               $status='RTO';
                               $rto_status='RTO_Delivered';
                           }
                           else if($status=='NOT_PICKED' || $remark=='Seller cancelled the order'){$status='Not Picked';}
                           else if($status=='LOST'){$status='LOST';}
                           else if($status=='DELIVERED'){$status='Delivered';}
                           else if($status=='OFD'){$status='Dispatched';}
                           else if($status=='MANIFESTED'){$status='Manifested';}
                           else if($status=='UNDEL_REATTEMPT'){$status='Pending';}
                           else {$status='In Transit';}

                           $directory_arr = [];
                           foreach ($fetch['data']['wbns'] as $key){
                                $item = array(
		            	          "status" => $key['status'],
			                      "info"  => $key['location'],
                                  "date"  => date('M d, Y h:i A',strtotime($key['scan_timestamp'])),
			                      "remark"  => $key['scan_remark']);
	                        array_push($directory_arr, $item);
                           }
                           $size = sizeof($directory_arr)-1;
                           for($i=$size;$i>=0;$i--) {
                                $item = array("status" => $directory_arr[$i]['status'],"location"=> $directory_arr[$i]['info'],"remark" => $directory_arr[$i]['remark'],"date" => $directory_arr[$i]['date'] );
	                        array_push($ScanDetail, $item);
                           }
                         }
                      }
                    }
                    if($embargo && $status!='Delivered'){
                     if(sizeof($ScanDetail)>0){   $item = array("status" => 'Pending',"location"=> $ScanDetail[0]['location'],"remark" => 'Finance Embargo',"date" => $ScanDetail[0]['date'] );}
                     else{  $item = array("status" => 'Pending',"location"=> '',"remark" => 'Finance Embargo',"date" => date('d M, Y') );}
	                   $ScanDetail= array_merge(array($item),$ScanDetail);
                    }
                    if($status=='Manifested' || $status=='Not Picked'){$pickupDate='';}
                    
                    echo $status; die();

                    $ship["slab"] = $slab;
                    $ship["panel"] = $ppanel;
                    $ship["tracking_no"] = $lr;
                    $ship["image"] = $img;
                    $ship["title"] = $title;
                    $ship["inv"] = $inv;
                    $ship["ewaybill"] = $ewaybill;
                    $ship["boxCount"] = $box;
                    $ship["masterNo"] = $master;
                    $ship["status"] = $status;
                    $ship["deliveredDate"] = $delivered;
                    $ship["promisedDate"] = $promised;
                    $ship["label"] = $label;
                    $ship["orderId"] = explode(',',$order->order_id)[0];
                    $ship["mode"] = $mode;
                    $ship["weight"] = "".round($weight,2);
                    $ship["cod_amt"] = "".round($cod_amt,2);
                    $ship["profit"] = "".round($profit,2);
                    $ship["freight"] = "".round($lastpay,2);
                    $ship["insurance"] =$insurance;
                    $ship["manifestDate"] = $order->date;
                    $ship["pickupDate"] = $pickupDate;
                    $ship["scaninfo"] = $ScanDetail;
                    $ship["consignee"] = array(
                     "name" => $name,
                     "address" => $address,
                     "city" => $city,
                     "state" => $state,
                     "pincode" => $pincode,
                     "phone" => $phone
                     );
                     $this->response(['status' => TRUE,'data' => $ship], REST_Controller::HTTP_OK);
               }
               else { $this->response(['status' => FALSE,'message' =>"Wrong Tracking No"], REST_Controller::HTTP_BAD_REQUEST);}
            }
            else { $this->response(['status' => FALSE,'message' =>"Provide tracking no to track."], REST_Controller::HTTP_BAD_REQUEST);}
        }
    
    
    public function search_get($pincode)
    {
          if (empty($pincode)) {
              return $this->response( ['status' => FALSE, 'message' => 'Provide pincode.'], REST_Controller::HTTP_BAD_REQUEST );
          }

          if ($this->supportmodel->getRows('sales_pincode', ['pincode' => $pincode]) <= 0) {
             return $this->response( ['status' => FALSE, 'message' => 'Pincode not serviceable.'], REST_Controller::HTTP_BAD_REQUEST );
          }

          $service_list = $this->supportmodel->get_service_with_vendor();
          

          if (empty($service_list)) {
             return $this->response( ['status' => FALSE, 'message' => 'No services available.'], REST_Controller::HTTP_BAD_REQUEST );
          }
          $pincodeData = $this->supportmodel->find_by_pincode('sales_pincode', $pincode);
         
          $directory_arr = [];
          $added = [];

          foreach ($service_list as $ser) {

              $key = $ser->id;
              if (isset($added[$key])) {
                  continue;
              }

              if ($ser->vendor_name === 'Delhivery' && $ser->mode === 'ROAD') {

                  $partners = $this->db ->select('jwt') ->like('title', 'Delhivery') ->get('`b2b-partner`') ->result();

                  foreach ($partners as $partner) {

                      $url = 'https://ltl-clients-api.delhivery.com/pincode-service/' . $pincode . '?weight=10';
                      $output = $this->curlget($url, 'Bearer ' . $partner->jwt, '');

                      if (!empty($output['success'])) {

                          $data = $output['data']['pincode_serviceability_data'][0];

                          $directory_arr[] = [
                              // 'image'  => base_url('assets/images/Logo_1.png'),
                              'title'  => $ser->name,
                              'center' => $data['center'] ?? '',
                              'status' => 'Yes',
                              'oda'    => ($pincodeData->edl == 'Y') ? 'Yes' : 'No'
                          ];

                          $added[$key] = true;
                          break;
                      }
                  }
              }

              if ($ser->vendor_name === 'Bluedart' && $ser->mode === 'AIR') {

                  $blue = $this->supportmodel->search('bluedart_pins', ['pincode' => $pincode]);

                  if ($blue) {

                      if ($blue->air === 'Yes') {
                          $directory_arr[] = [
                              //'image'  => base_url('assets/images/Bluedart.png'),
                              'title'  => $ser->name,
                              'center' => $blue->state,
                              'status' => 'Yes',
                              'oda'    => ($pincodeData->edl == 'Y') ? 'Yes' : 'No'
                          ];
                      } elseif ($blue->sfc === 'Yes') {
                          $directory_arr[] = [
                              //'image'  => base_url('assets/images/Bluedart.png'),
                              'title'  => $ser->name,
                              'center' => $blue->state,
                              'status' => 'Yes',
                              'oda'    => ($pincodeData->edl == 'Y') ? 'Yes' : 'No'
                          ];
                      }

                      $added[$key] = true;
                  }
              }
          }

          return $this->response( ['status' => TRUE, 'message' => 'Success', 'data' => $directory_arr], REST_Controller::HTTP_OK );
      }
    }