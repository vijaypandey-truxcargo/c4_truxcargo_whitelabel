<?php  
include("Apic.php"); 
  require_once(APPPATH."controllers/Common1.php");
   use Restserver\Libraries\REST_Controller;
class Orderb2c extends Common1{
    function __construct() {
        parent::__construct();  
         $this->load->model('admin/supportmodel');  
         $this->load->model('usermodel');   
     }
     public function index_post(){  
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );
        if(!empty($response->key)){  
            $key = $response->key;
            $access = $this->supportmodel->search('token_key',array('key'=>$key));
           if(!empty($access)){
               $data["shipment"] = [];
               if($access->level==0){
                 $item = array(
			            "waybill"    => '4856210021685',
 			            "order_id"    => '1234',
                        "customer"    => 'John, Delhi, 110034',
                        "warehouse"    => 'Warehouse Name',
                        "status"    => 'Manifested',
                        "payment_mode"    => 'Prepaid',
                        "quantity"    => '1',
                        "cod_amount"    => '0',
                        "date"    => '2021-03-03 11:53:11'
		         );   
                 $item1 = array(
			          "waybill"    => '4856210021686',
 			          "order_id"    => '1234',
                         "customer"    => 'John, Delhi, 110034',
                        "warehouse"    => 'Warehouse Name',
                        "status"    => 'Manifested',
                        "payment_mode"    => 'Prepaid',
                        "quantity"    => '1',
                        "cod_amount"    => '0',
                        "date"    => '2021-03-03 11:53:11'
		         );   
                  array_push($data["shipment"], $item);   
                  array_push($data["shipment"], $item1);   
                  $this->response(['status' => TRUE,'data' => $data], REST_Controller::HTTP_OK); 
              }
              else { 
                 $condition = array('login_id'=> $access->login_id);
                 $order = $this->supportmodel->select_rows('b2c_waybills','pickup,topay,ftopay,payment_mode,waybill,order_id,name,address,pin,status,quantity,cod_amount,date','DESC',$condition); 
                 foreach ($order as $view){  
                    $pickup = $this->supportmodel->find_col('pickup','nickname',trim($view->pickup));   
                    $warehouse = $pickup->nickname;
                    if($view->topay=='Yes'){$mode='To-Pay';}else if($view->ftopay=='Yes'){$mode='Franchise-ToPay';} else {$mode=$view->payment_mode;}
                    $item = array(
			            "waybill"    => $view->waybill,
 			            "order_id"    => $view->order_id,
                        "customer"    => $view->name.', '.$view->address.','.$view->pin,
                        "warehouse"    => $warehouse,
                        "status"    => $view->status,
                        "payment_mode"    => $mode,
                        "box"    => $view->quantity,
                        "cod_amount"    => $view->cod_amount,
                        "date"    => $view->date
		            );            
                    array_push($data["shipment"], $item);  
                }
                $this->response(['status' => TRUE,'data' => $data], REST_Controller::HTTP_OK);  
              }
           }
           else { $this->response(['status' => FALSE,'message' => "Provide key is not valid."], REST_Controller::HTTP_OK);}
        }
        else {  $this->response(['status' => FALSE,'message' => "Provide complete information."], REST_Controller::HTTP_OK);}
    }
    
    public function creation_post() {
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );
        if(!empty($response->key) && !empty($response->warehouse) && !empty($response->mode) && !empty($response->description) && !empty($response->weight) && !empty($response->order_id) && !empty($response->qty) && is_array($response->length) && is_array($response->width) && is_array($response->height) && !empty($response->total_amount) && !empty($response->hsn_code) && !empty($response->insurance) && !empty($response->name) && !empty($response->phone) && !empty($response->address) && !empty($response->pin) && !empty($response->city) && !empty($response->state)  && !empty($response->seller_name) && !empty($response->seller_inv)){  
            $key = $response->key;
            $access = $this->supportmodel->search('token_key',array('key'=>$key));
           if(!empty($access)){
                $user = $this->supportmodel->find_col('registration','email,gstpre,gst,capping,b2c_wallet,company',$access->login_id);
                $level = $access->level;
                $post['login_id']= $access->login_id;
                $nickname = $response->warehouse;
                $pickup = $this->supportmodel->search('pickup',array('nickname'=>$nickname,'login_id'=>$access->login_id));
                if($pickup){
                  $post['channel'] = $access->channel;   
                  $post['pickup'] = $pickup->id;                 
                  $post['products_desc'] = $response->description;
                  $post['weight'] = $response->weight*1000; 
                  $weight1 =  $response->weight; 
                  $post['order_id'] = $response->order_id;
                  if(!empty($response->tracking_id)){ $post['tracking_id'] = $response->tracking_id;} else { $post['tracking_id'] = '';}
                  if(!empty($response->sku)){ $post['sku'] = implode(',',$response->sku);} 
                  if(!empty($response->location_key)){ $post['location_key'] = $response->location_key;} 
                  $post['quantity'] =$qty= $response->qty;
                  $post['count'] = implode(',',$response->count);
                  $post['length'] = implode(',',$response->length);
                  $post['height'] = implode(',',$response->height); 
                  $post['width'] = implode(',',$response->width);
                  if(!empty($response->ewbn)){ $post['ewbn'] = $response->ewbn;}else { $post['ewbn'] ='';}
                  $post['total_amount'] = $invoice_value = $response->total_amount;
                  $post['hsn_code'] = $response->hsn_code;
                  $post['seller_name'] = $response->seller_name;
                  if(!empty($response->seller_add)){  $post['seller_add'] = $response->seller_add;  }else {$post['seller_add'] = $pickup->city;;}
                  if(!empty($response->seller_tin)){ $post['seller_tin'] = $response->seller_tin;}else {$post['seller_tin'] ='';}
                  $post['seller_inv'] = $response->seller_inv;
                  $post['insurance'] = $response->insurance;
                  $post['cod_amount'] = $dcamt =  $response->cod_amount;
                  if(!empty($response->profit)){ $post['profit'] = $response->profit;} else{ $post['profit'] = '';}
                  $post['pin'] = $pincode2= $response->pin;
                  $post['state'] = $response->state;
                  $post['city'] = $response->city;
                  $post['address'] = $response->address;
                  $post['name'] = $response->name;
                  $post['phone'] = $response->phone;
                  if(!empty($response->email)){ $post['email'] = $response->email;}else {$post['email'] ='';}

                  $mode = $response->mode;
                  $post['date'] = date('Y-m-d H:i:s');
                  $post['status']='Manifested';
                  $pincode1 = $pickup->pincode;
                  
                  if(!empty($response->partner)){ $ship_partner = $response->partner;} else{ $ship_partner = '';}
                
                  if($level==0){
                     $post['waybill']= rand(1000000000,9999999999);
                     $msg= 'Successfully Added Order';
                     $this->response(['status' => TRUE,'message' => $msg,'data' => $post,'pickup'=>''], REST_Controller::HTTP_OK); 
                  }
                  else{
                     $output = array('message'=>'','err'=>'');
                     $wallet = $this->usermodel->wallet($access->login_id);
                     
                     $bweight = $weight1*1000;
                     $sweight=$eweight=$kweight=0;
                     for($i=0;$i<sizeof($response->width);$i++){
                       $w = (float)$response->width[$i]*(float)$response->length[$i] * (float)$response->height[$i];
                       $sweight = (float)$response->count[$i]*$w/4 + $sweight;        
                       $eweight = (float)$response->count[$i]*$w/5 + $eweight;  
                       $kweight = (float)$response->count[$i]*$w/4.5 + $kweight;  
                     }
                    
                    $zone =   $zone  = $this->surface_zone('1000',$pickup->pincode,$response->pin);
                    $ship_with='';
                    $active=0;
                    if(!empty($ship_partner)){  
                        $partner = $this->supportmodel->search('partner',array('partner'=>$ship_partner));
                        if($partner){
                            $ship_with = $partner->id;
                            $active = $this->b2c_active($ship_partner,$pincode1,$pincode2,$mode,$invoice_value,$dcamt);    
                        }
                    }
                    else {
                        $active = $this->b2c_active('Delhivery',$pincode1,$pincode2,$mode,$invoice_value,$dcamt);    
                        if($post['quantity']==1){
                            if(!empty($active)){
                               if($weight1<2.5 || $weight1<=0.5){$ship_with=10;}
                               else if($weight1>=2.5 && $weight1<7){$ship_with=12;}
                               else if($weight1>=7 && $weight1<15){$ship_with=15;}
                               else {$ship_with=16;}
                            }
                        }   
                        else if($post['quantity']<5){
                          $active = $this->b2c_active('Ekart 10Kg',$pincode1,$pincode2,$mode,$invoice_value,$dcamt);    
                         if($active){$ship_with=37;}
                        } 
                    }

                    if(!empty($zone) && !empty($ship_with) && $active){
                        $post['ship_with']=$ship_with;
                        $partner = $this->supportmodel->find('partner',$ship_with);
                        $kg = $partner->kg;  
                        if($partner->divisor==5000){ $ww = $eweight;  }
                        else if($partner->divisor==4500){ $ww = $kweight; }
                        else { $ww=$sweight;}
               
                        if($bweight>$ww){$weight = $bweight;} else {$weight = $ww;}    
                    
                        $area = $this->supportmodel->search('zone',array('partner_id'=>$partner->id,'zone'=>$zone,'login_id'=>''));
                        $area1 = $this->supportmodel->search('zone',array('partner_id'=>$partner->id,'login_id'=>$access->login_id,'zone'=>$zone));
                        if($area1){$upto =$area1->upto; $additional=$area1->additional;}
                        else{$upto =$area->upto;$additional=$area->additional;}

                        
                        if($kg>0.5){$weight_kg = ceil($weight/1000);}
                         else {$skg=$kg*1000; $weight_kg =  (ceil($weight/$skg)*$skg)/1000;  }
                        
                        if($weight_kg<$kg){$weight_net=$kg; }
                        else{$weight_net= $weight_kg; }
                        
                        $weight=$weight_net*1000;
                        $gm = ceil(($weight-500)/500);
              
                        if($kg>0.5){$freight = $upto + ($weight_net -$kg)*$additional;}  
                        else if($kg<0.5){$skg=$kg*1000;
                            $gm = ceil(($weight-$skg)/$skg);
                            $freight = $upto + $gm*$additional; 
                        }  
                        else{
                         if($partner->id==10){                
                           if($weight<=3000){ $freight = $upto + $gm*$additional;}
                           else{ $freight = $upto + 5*$additional + ceil($weight/1000 - 3)*$additional;} 
                         }   
                         else if(strpos($partner->partner, 'Ecom')!==false){ 
                           if($weight<=4000){ $freight = $upto + $gm*$additional ;}
                           else{ $freight = $upto + 7*$additional + ceil($weight/1000 - 4)*$area->dto ;} 
                         } 
                         else if($weight>500){    $freight = $upto + $gm*$additional;}
                         else {   $freight = $upto ;} 
                        }    
                        if($post['insurance']=='Yes'){$insurance=$post['total_amount']/100;} else{$insurance=0;}
                      
                        $b2cfuel = $this->supportmodel->search('b2cfuel',array('login_id'=>$access->login_id,'partner'=>explode(' ',$partner->partner)[0]));
                        if(!empty($b2cfuel)){$fuel = $freight*$b2cfuel->per/100;}           
                        else{  $fuel = $freight*$partner->fuel/100;}
                        $total_freight = $freight + $fuel;
                           
                        if($mode=='To-Pay'){$cod_amount= $total_freight;}
                        else if($mode=='Franchise-ToPay'){$cod_amount= $total_freight+$post['profit'];}
                        else {$cod_amount=$post['cod_amount'];}
                           
                        if($mode!='Prepaid'){ 
                           $cod = $cod_amount*$partner->percentage/100;
                           if($cod>$partner->charge){$cod_charge=$cod;}else{$cod_charge=$partner->charge;}
                        } else {$cod_charge=0;}
                        
                        $oda=$handling=0;
                        if($partner->partner=='Ekart 10Kg'){ 
                            $num = $this->supportmodel->getRows('ekart10',array('pincode'=>$pincode2,'oda'=>'Yes'));
                            if($num){ if($weight_net*2>500){$oda=$weight_net*2;}else{$oda=500;}}
                            if($weight_net>32){ 
                                if($weight_net<=90){$handling=25;}
                                else if($weight_net>90 && $weight_net<=200){$handling=250;}
                                else if($weight_net>200){$handling=2500;}       
                                }
                        } 
                        $rto = $total_freight + $handling;  
                        $subtotal = $total_freight + $cod_charge + $handling + $oda + $insurance;
                        
                        if($user->gstpre=='No'){$gst=0;} else {$gst = $subtotal*18/100;}
                        $total = $subtotal + $gst;
                            
                        $post['rto'] =  round($rto);
                        $post['zone'] = $zone;
                        $post['freight'] = round($total_freight);
                        $post['total'] = $post['lastpay'] =  round($total);
                        $post['charged_weight']= $weight;
                        $post['order_pk']= 'API';
                        
                        $width = $response->width; 
                        $length =$response->length;
                        $height = $response->height;
                        $count = $response->count;

                        if($mode=='To-Pay'){ $post['payment_mode']='COD'; $post['topay']='Yes'; $post['ftopay']=''; $post['cod_amount']= round($total);}
                        else if($mode=='Franchise-ToPay'){ $post['payment_mode']='COD'; $post['ftopay']='Yes'; $post['topay']=''; $post['cod_amount']= round($total) + $post['profit']; }
                        else {$post['payment_mode']=$mode; $post['topay']=''; $post['ftopay']='';}
                        
                        $post['waybill']='';
                        $debit=$post['total']; 
                        $wal_bal = round($wallet-$debit);
                        if($user->capping>0){$wal_bal= $wal_bal+$user->capping; } 
                        if(round($wal_bal,2)<0 && $mode!='Franchise-ToPay' && $mode!='To-Pay' && $user->b2c_wallet=='Prepaid'){  
                             $this->response(['status' => FALSE,'message' => "Insufficient Balance"], REST_Controller::HTTP_OK);
                        }
                        else{ 
                          if(strpos($partner->partner, 'Ekart')!==false){
                              $service_code=$partner->business;
                              $tlen = strlen($post['address']);
                              if($tlen>200){$address1= substr($post['address'],0,200);$address2= substr($post['address'],200,255);}
                              else {$address1= $post['address'];$address2='';} 
                             
                              $flen = strlen($pickup->address);
                              if($flen>220){$paddress1= substr($pickup->address,0,200);$paddress2= substr($pickup->address,200,255);}
                               else{$paddress1= $pickup->address;$paddress2= '';}
                  
                              if(!empty($post['seller_tin'])){$sgst=$post['seller_tin']; $scompany=$post['seller_name'];}
                              else {$sgst = $user->gst; $scompany = $user->company;}
                              
                              if($mode=='Prepaid'){ $emode= 'P';$cod_amt=0;}
                              else {$emode= 'C'; $cod_amt=$post['cod_amount'];}
                              $ecode=$partner->client;
                              
                              $b2c= $this->supportmodel->search_col('b2c_waybills','waybill',"waybill like '%".$ecode."%'");
                              if($b2c){$id = substr($b2c->waybill,4,10) +1;}
                              else { $id= 3 ;}
                              
                              $awb= $ecode.'N'.sprintf("%010d", $id);
                              $sm= $this->supportmodel->search_col('b2c_waybills','tracking_id',"tracking_id like '%".$ecode."%'");
                              if($sm){$mps = substr($sm->tracking_id,4,10);}
                              else { $mps= 6 ;}    
                              
                              $dimensions= array();  
                               if($qty>1){$cat='ext_mps';} else {$cat='ext_sps';}
                              for($i=0;$i<sizeof($width);$i++){
                                for($j=0;$j<$count[$i];$j++){
                                    $mps= $mps+1;
                                    $w= round(($length[$i]*$width[$i]*$height[$i]/5000),2);
                                    $post['tracking_id']=$ecode.$emode.sprintf("%010d", $mps);
                                    $item=   array(
                                      'tracking_id'=> $ecode.$emode.sprintf("%010d", $mps),
                                      'shipment_items'=>array(array(
                                      'product_id'=> $post['products_desc'],
                                      'product_title'=> $post['products_desc'],
                                      'category'=> $cat, 
                                      'handling_attributes'=>array(
                                        array('name'=>'isFragile','value'=>false),
                                        array('name'=>'isDangerous','value'=>false),
                                      )) ),
                                     'shipment_dimensions'=>array ('length' => array('value'=>(float)($length[$i])),'breadth' => array('value'=>(float)($width[$i])), 'height' => array('value'=>(float)($height[$i])),'weight' => array('value'=>(float)($w)))
                                     );
                                    array_push($dimensions, $item);
                                }
                              } 
                              $tax = round(($post['total_amount']*.18),2);
                              if($pickup->state==$post['state']){ $igt=0;$cgt=$sgt=$tax/2;}
                              else{$igt=$tax; $cgt=$sgt=0;}
                    
                              $apiurl = 'https://api.ekartlogistics.com/shipments/large/create';
                             $params = array(
                            'services'=>array(array(
                          'service_code'=>$service_code,
                          'service_details'=>array(array(
                            'service_leg'=>'FORWARD',
                            'service_data'=>array(
                              'vendor_name'=>'Ekart',
                              'amount_to_collect'=> $cod_amt,
                              'delivery_type'=> 'LARGE',
                              'source'=>array(
                                'address'=>array(
                                  'first_name'=> $pickup->name,
                                  'address_line1'=> $paddress1,
                                  'address_line2'=> $paddress2,
                                  'pincode'=> $pickup->pincode,
                                  'city'=> $pickup->city,
                                  'state'=> $pickup->state,
                                  'primary_contact_number'=> $pickup->phone,
                                  'email_id'=> $user->email
                                )
                              ),
                              'destination'=>array(
                                'address'=>array(
                                 'first_name'=> $post['name'],
                                 'address_line1'=> $address1,
                                 'address_line2'=> $address2,
                                 'pincode'=> $post['pin'],
                                 'city'=> $post['city'],
                                 'state'=> $post['state'],
                                 'primary_contact_number'=> $post['phone'],
                                 'email_id'=> $post['email']
                                )
                              ),
                            ),
                            'global_shipment'=>array(
                               'client_reference_id'=> $awb,
                               'tracking_id'=> $awb, 
                               'shipment_value'=>$post['total_amount'],
                                'cost'=>array(
                                    'total_tax_value'=>$tax,
                                    'total_sale_value'=>$post['total_amount'],
                                    'tax_breakup'=>array(
                                      'cgst'=>$cgt,
                                      'sgst'=>$sgt,
                                      'igst'=>$igt
                                    )
                                ),
                                'attributes'=>array(
                                    array('name'=>'order_id','value'=>$post['order_id']),
                                    array('name'=>'invoice_id','value'=>$post['seller_inv']),
                                    array('name'=>'eway_bill_number','value'=>$post['ewbn'])
                                ),
                                'hsn'=> $post['hsn_code'],
                                'total_weight' => floatval($post['weight']/1000),
                                'seller_details'=> array(
                                    'seller_reg_name'=> $scompany,
                                    'gstin_id'=> $sgst
                                ),
                            ),  
                            'shipments'=>$dimensions
                              )) ))  );
                             $data_json = json_encode($params);    
                            $ekart = $this->supportmodel->search_col('xprestoken','token',array('title'=>$partner->client));
                            $token = $ekart->token;
                            $htoken = "HTTP_X_MERCHANT_CODE: ".$ecode;
                            $output = $this->curlpost($apiurl, $token,$data_json,$htoken); 
                            if(!array_key_exists("response",$output) || $output['response'][0]['status']!='REQUEST_RECEIVED'){ 
                                if(empty($output)){$ome='Failed';}
                                else if(!array_key_exists("response",$output)){$ome='Failed';}
                                else{$ome=$output['response'][0]['message'][0];}
                                $msg= $ome;
                            } 
                            else {
                                $post['waybill'] = $awb;
                                $post['img_link'] = 'Ekart'; 
                               $msg= 'Successfully Added Order'; 
                               } 
                          }
                          else if(strpos($partner->partner, 'Amazon')!==false){
                            $tlen = strlen($post['address']);
                            if($tlen>120){$shipto =array('name'=>$post['name'],'addressLine1'=> substr($post['address'],0,59),'addressLine2'=> substr($post['address'],59,59),'addressLine3'=> substr($post['address'],118),'postalCode'=>$post['pin'],'city'=>$post['city'],'stateOrRegion'=>$post['state'],'countryCode'=>'IN','email'=>$post['email'],'phoneNumber'=>$post['phone']);}
                            else if($tlen>60){$shipto =array('name'=>$post['name'],'addressLine1'=> substr($post['address'],0,59),'addressLine2'=> substr($post['address'],59),'postalCode'=>$post['pin'],'city'=>$post['city'],'stateOrRegion'=>$post['state'],'countryCode'=>'IN','email'=>$post['email'],'phoneNumber'=>$post['phone']);}
                            else {$shipto =array('name'=>$post['name'],'addressLine1'=>$post['address'],'postalCode'=>$post['pin'],'city'=>$post['city'],'stateOrRegion'=>$post['state'],'countryCode'=>'IN','email'=>$post['email'],'phoneNumber'=>$post['phone']);} 
                   
                            $flen = strlen($pickup->address);
                            if($flen>120){ $shipfrom=array('name'=>$pickup->name,'addressLine1'=>substr($pickup->address,0,59),'addressLine2'=>substr($pickup->address,59,59),'addressLine3'=>substr($pickup->address,118),'postalCode'=>$pickup->pincode,'city'=>$pickup->city,'stateOrRegion'=>$pickup->state,'countryCode'=>'IN','email'=>$user->email,'phoneNumber'=>$pickup->phone);}
                            else if($flen>60){  $shipfrom=array('name'=>$pickup->name,'addressLine1'=>substr($pickup->address,0,59),'addressLine2'=>substr($pickup->address,59),'postalCode'=>$pickup->pincode,'city'=>$pickup->city,'stateOrRegion'=>$pickup->state,'countryCode'=>'IN','email'=>$user->email,'phoneNumber'=>$pickup->phone); }
                            else{$shipfrom=array('name'=>$pickup->name,'addressLine1'=>$pickup->address,'postalCode'=>$pickup->pincode,'city'=>$pickup->city,'stateOrRegion'=>$pickup->state,'countryCode'=>'IN','email'=>$user->email,'phoneNumber'=>$pickup->phone);}
                   
                            if(!empty($post['seller_tin'])){$sgst=$post['seller_tin'];}
                            else {$sgst = $user->gst;}
                   
                            $packages  = array(array(
                              'dimensions'=>array('length' => floatval($post['length']/2.54),'width' => floatval($post['width']/2.54), 'height' => floatval($post['height']/2.54),'unit'=>'INCH'),
                              'weight'=>array('unit' => 'KILOGRAM','value' => floatval($post['weight']/1000)),
                              'items'=>array(array('quantity' => floatval($post['quantity']),'weight' => array('unit' => 'KILOGRAM','value' => floatval($post['weight']/1000)))),
                              'insuredValue'=>array('unit' => 'INR','value' => floatval($post['total_amount'])),
                              'packageClientReferenceId'=>$post['order_id'],
                            ));
                            if($mode=='Prepaid'){
                               $params = array(
                                'shipTo' => $shipto,
                                'shipFrom' => $shipfrom,
                               'packages' => $packages, 
                                'taxDetails' => array(array('taxType'=>'GST','taxRegistrationNumber'=>$sgst)),
                                'channelDetails' => array('channelType'=>'EXTERNAL'));
                            }
                            else {
                               $params = array(
                                'shipTo' => $shipto,
                                'shipFrom' => $shipfrom,
                                'packages' => $packages, 
                                'valueAddedServices'=>array('collectOnDelivery'=>array('amount'=>array('value'=>round($post['cod_amount']),'unit'=>'INR'))),    
                                'taxDetails' => array(array('taxType'=>'GST','taxRegistrationNumber'=>$sgst)),
                                'channelDetails' => array('channelType'=>'EXTERNAL'));
                            }
                            $data_json = json_encode($params);  
                            $apiurl = '/shipping/v2/shipments/rates';
                            $output = $this->amazonpost($apiurl, $data_json,'POST'); 
                
                            if(!array_key_exists("errors",$output) && $output['payload']['requestToken'] && array_key_exists("payload",$output)){
                                $size = sizeof($output['payload']['rates']);
                                if($size>0){    
                                  $rateid = $output['payload']['rates'][$size-1]['rateId'];
                                  $carrierid = $output['payload']['rates'][$size-1]['carrierId'];
                                  $tokenid = $output['payload']['requestToken'];
                                  $apiurl1 = '/shipping/v2/shipments';
                                  $para = array(
                                      'requestToken' => $tokenid,
                                      'rateId' => $rateid,
                                      'requestedDocumentSpecification'=>array(
                                        'format'=>'PNG',
                                        'size'=>array('width'=>4,'length'=>6,'unit'=>'INCH'),
                                        'dpi' => 300,
                                        'pageLayout'=> 'DEFAULT',
                                        'needFileJoining'=> false,  
                                        'requestedDocumentTypes' => array('LABEL')
                                       ),
                                 );
                                 if($mode!='Prepaid'){
                                     $para = array(
                                      'requestToken' => $tokenid,
                                      'rateId' => $rateid,
                                      'requestedDocumentSpecification'=>array(
                                          'format'=>'PNG',
                                          'size'=>array('width'=>4,'length'=>6,'unit'=>'INCH'),
                                          'dpi' => 300,
                                          'pageLayout'=> 'DEFAULT',
                                          'needFileJoining'=> false,  
                                          'requestedDocumentTypes' => array('LABEL')
                                       ),
                                       'requestedValueAddedServices'=>array(array('id'=>'CollectOnDelivery'))
                                     );
                                 }
                                $json = json_encode($para);  
                                $result = $this->amazonpost($apiurl1, $json,'POST'); 
                                if(array_key_exists("payload",$result) && $result['payload']['shipmentId']){                        
                                  $post['waybill'] = $result['payload']['packageDocumentDetails'][0]['trackingId'];
                                  $post['order_pk'] = $carrierid; 
                                  $post['img_link'] = $result['payload']['packageDocumentDetails'][0]['packageClientReferenceId']; 
                                  $post['tracking_id'] = $result['payload']['shipmentId']; 
                                 if(empty($msg) && !empty($post['waybill'])){ $msg= 'Successfully Added Order'; }
                              }
                              else {$msg = 'Invalid input'; }
                                
                           }
                                else {  $msg = 'No coverage found for requested shipping service';}
                            }
                            else {  $msg = $output['errors'][0]['details']; }
                          }
                          else if(strpos($partner->partner, 'Xpressbees')!==false){  
                              $apiurl = 'https://shipment.xpressbees.com/api/shipments2';
                              $xpress = $this->supportmodel->search('xprestoken',array('title'=>$partner->username));
                              $token = 'Token '.$xpress->token;
                              $courier_id = $partner->api;
                              if($post['payment_mode']=='Prepaid'){$cod_amt=0;}else {$cod_amt=$post['cod_amount'];}
                              $params = array(
                                  'order_number' => $post['order_id'],
                                  'payment_type' => strtolower($post['payment_mode']), 
                                  'order_amount' => floatval($post['total_amount']),
                                  'package_weight' => $post['weight'],
                                  'package_length' => $post['length'],  
                                  'package_breadth' => $post['width'],
                                  'package_height' => $post['height'],
                                  'request_auto_pickup' => 'yes',
                                  'consignee' => array('name'=>$post['name'],'address'=>$post['address'],'city'=>$post['city'],'state'=>$post['state'],'pincode'=>$post['pin'],'phone'=>$post['phone']),
                                  'pickup' => array('warehouse_name'=>$pickup->nickname,'name'=>$pickup->name,'address'=>$pickup->address,'city'=>$pickup->city,'state'=>$pickup->state,'pincode'=>$pickup->pincode,'phone'=>$pickup->phone),
                                  'order_items' => array(array('name'=>$post['products_desc'],'qty'=>$post['quantity'],'price'=>$post['total_amount'])), 
                                  'courier_id' => $courier_id,
                                  'collectable_amount' => floatval($cod_amt)
                               );
                               $data_json = json_encode($params);  
                               $output = $this->curlpost($apiurl, $token, $data_json);
               
                              if( array_key_exists("status",$output) && $output['status']){
                                 $post['waybill'] = $output['data']['awb_number']; 
                                 $post['order_pk'] = $output['data']['shipment_id']; 
                                 $post['img_link'] = $output['data']['label'];   
                                $msg= 'Successfully Added Order';
                              }
                              else { $msg = $output['message'];}
                          }
                          else if(strpos($partner->partner, 'Ecom')!==false){  
                             if($post['payment_mode']=='Prepaid'){$ptype = 'PPD';}else {$ptype = 'COD';}  
                             $data =array('username' => $partner->username,'password' => $partner->password,'count' => '1','type'=>$ptype);
                             $url = 'https://api.ecomexpress.in/apiv2/fetch_awb/'; 
                             $put = $this->ecompost($url,$data);
                             if(!empty($put) && $put['success']){
                                 $awb = $put['awb'][0];                  
                                 $tlen = strlen($post['address']);
                                 if($tlen>200){$shipto1=substr($post['address'],0,200); $shipto2= substr($post['address'],200,200);}
                                 else {$shipto1 = $post['address']; $shipto2='';} 
                   
                                 $flen = strlen($pickup->address);
                                 if($flen>200){$shipfrom1=substr($pickup->address,0,200); $shipfrom2= substr($pickup->address,200,200);}
                                 else {$shipfrom1 = $pickup->address; $shipfrom2='';} 
                   
                                $vol =0;
                                for($i=0;$i<sizeof($width);$i++){
                                    $w = (float)$width[$i]*(float)$length[$i] * (float)$height[$i]/5000;
                                    $vol = (float)$count[$i]*$w + $vol;  
                                }
                                if(!empty($post['seller_tin'])){$sgst=$post['seller_tin'];}
                                else {$sgst = $user->gst;}
                                $params =array(array(
                                 'AWB_NUMBER'=>"$awb",
                        'ORDER_NUMBER' =>$post['order_id'],
                        'PRODUCT'=>$ptype,
                        'CONSIGNEE'=> $post['name'],
                        'CONSIGNEE_ADDRESS1'=> $shipto1,
                        'CONSIGNEE_ADDRESS2'=> $shipto2,
                        'CONSIGNEE_ADDRESS3'=> $post['city'],
                        'DESTINATION_CITY'=> $post['city'],
                        'PINCODE'=> $post['pin'],
                        'STATE'=> $post['state'],
                        'MOBILE' => $post['phone'],
                        'TELEPHONE' => $post['phone'],
                        'ITEM_DESCRIPTION'=>$post['products_desc'],
                        'PIECES'=>$qty,
                        'COLLECTABLE_VALUE' =>$post['cod_amount'],
                        'DECLARED_VALUE'=>$post['total_amount'],
                        'ACTUAL_WEIGHT' =>floatval($post['weight']/1000),
                        'VOLUMETRIC_WEIGHT' =>floatval($vol),
                        'LENGTH' => $post['length'],
                        'BREADTH' => $post['width'],
                        'HEIGHT' => $post['height'],
                        'PICKUP_NAME'=>$pickup->name,
                        'PICKUP_ADDRESS_LINE1'=>$shipfrom1,
                        'PICKUP_ADDRESS_LINE2'=>$shipfrom2,
                        'PICKUP_PINCODE'=>$pickup->pincode,
                        'PICKUP_PHONE'=>$pickup->phone,
                        'PICKUP_MOBILE'=>$pickup->phone,
                        'RETURN_NAME'=>$pickup->name,
                        'RETURN_ADDRESS_LINE1'=> $shipfrom1,
                        'RETURN_ADDRESS_LINE2'=> $shipfrom2,
                        'RETURN_PINCODE'=>$pickup->pincode,
                        'RETURN_PHONE'=>$pickup->phone,
                        'RETURN_MOBILE'=>$pickup->phone,                         
                        'DG_SHIPMENT'=> false,
                        'ADDITIONAL_INFORMATION'=>array(
                            'SELLER_GSTIN'=> $sgst,
                            'INVOICE_DATE' => date('d-m-Y'),
                            'INVOICE_NUMBER' =>$post['seller_inv'],
                            'GST_HSN' => $post['hsn_code'],
                            'GST_ERN' => $post['ewbn'],
                            'ESSENTIALPRODUCT' =>'Y',
                            'OTP_REQUIRED_FOR_DELIVERY'=>'Y'
                        )));  
                                $data_json = json_encode($params);
                                $data1 =array('username' => $partner->username,'password' => $partner->password,'json_input' => $data_json);
                                $url1 = 'https://api.ecomexpress.in/apiv2/manifest_awb/'; 
                                $output = $this->ecompost($url1,$data1);  
                                if(array_key_exists("success",$output['shipments'][0]) && $output['shipments'][0]['success']){
                                    $post['waybill'] = $output['shipments'][0]['awb']; 
                                   $msg= 'Successfully Added Order';
                                }
                                else {           
                                  if(array_key_exists("reason",$output['shipments'][0])){$er=$output['shipments'][0]['reason'];}else{$er='Failed from Ecom Side. Try later';}
                                  $msg = $er;
                                }
                                }
                             else{ $msg = 'Technical issue from ECOM Side.';  }    
                          }
                          else if(strpos($partner->partner, 'Shree Maruti')!==false){ 
                            if($post['payment_mode']=='Prepaid'){ $paymentType = 'ONLINE'; $paymentStatus='PAID'; $amt = $post['total_amount']; }
                            else {$paymentType = 'COD';  $paymentStatus='PENDING'; $amt = $post['cod_amount'];}
               
                           $dimensions= array();               
                          for($i=0;$i<sizeof($width);$i++){
                            $dval = round(($post['total_amount']/$count[$i]),2);
                            $item2 =   array ('name'=>$post['products_desc'],'price'=>floatval($post['total_amount']), 'weight' => (float)$post['weight'],'quantity'=>floatval($count[$i]),'sku'=>$post['hsn_code'],'unitPrice' => (float)$dval);
                            array_push($dimensions, $item2);
                          }
                          $apiurl = 'https://apis.delcaper.com/fulfillment/public/seller/order/ecomm/push-order';
                          $xpress = $this->supportmodel->search('xprestoken',array('title'=>$partner->username));
                          $accesstoken = 'Bearer '.$xpress->token;
                          $params =array(
                    'orderId'=>$post['order_id'],
                    'orderSubtype'=> 'FORWARD',
                    'orderCreatedAt' => date('Y-m-d\TH:i:s'),
                    'currency'=> 'INR',
                    'amount' => floatval($amt),
                    'weight' =>floatval($post['weight']),
                    'lineItems'=>$dimensions,
                    'paymentType'=> $paymentType,
                    'paymentStatus' => $paymentStatus,
                    'shippingAddress'=>array(
                        'name'=>$post['name'],
                        'phone'=>$post['phone'],
                        'address1'=>$post['address'],
                        'address2'=>$post['city'],
                        'city'=>$post['city'],
                        'state'=>$post['state'],
                        'country'=>'India',
                        'zip'=>$post['pin']                            
                    ),
                    'billingAddress'=>array(
                        'name'=>$post['name'],
                        'phone'=>$post['phone'],
                        'address1'=>$post['address'],
                        'address2'=>$post['city'],
                        'city'=>$post['city'],
                        'state'=>$post['state'],
                        'country'=>'India',
                        'zip'=>$post['pin']                            
                    ),
                    'pickupAddress' =>array(
                        'name'=>$pickup->name,
                        'phone'=>$pickup->phone,
                        'address1'=>$pickup->address,
                        'address2'=>$pickup->city,
                        'city'=>$pickup->city,
                        'state'=>$pickup->state,
                        'country'=>'India',
                        'zip'=>$pickup->pincode                            
                    ),
                     'returnAddress' =>array(
                        'name'=>$pickup->name,
                        'phone'=>$pickup->phone,
                        'address1'=>$pickup->address,
                        'address2'=>'',
                        'city'=>$pickup->city,
                        'state'=>$pickup->state,
                        'country'=>'India',
                        'zip'=>$pickup->pincode                            
                    ),
                    'deliveryPromise'=>'SURFACE',
                    'length' => floatval($length[0]),
                    'width' => floatval($width[0]),
                    'height' => floatval($height[0])
                ); 
                           $data_json = json_encode($params);  
                          $output = $this->curlpost($apiurl, $accesstoken, $data_json,'');
              
                   if(array_key_exists("status",$output) && $output['status']==200){
                     $post['waybill'] = $output['data']['awbNumber']; 
                     $post['tracking_id'] = $output['data']['cAwbNumber']; 
                     $post['img_link'] = 'Maruti';  
                  
                    $url='https://apis.delcaper.com/fulfillment/public/seller/order/create-manifest';
                    $param =array('awbNumber'=>array($output['data']['awbNumber']),'cAwbNumber'=>array($output['data']['cAwbNumber']),);
                    $datajs = json_encode($param);  
                    $output1 = $this->curlpost($url, $accesstoken, $datajs,'');
                    $msg= 'Successfully Added Order'; 
                 }               
                 else {  
                   if(is_array($output['message'])){ $tt ='';foreach($output['message'] as $ou){ $tt.=', '.$ou;} }
                   else {$tt=$output['message'];}       
                  $msg = $tt;
                 }
                }
                          else if(strpos($partner->partner, 'DTDC')!==false){ 
                              if($post['payment_mode']=='Prepaid'){$cash = '';}else {$cash = 'cash';}
                              $dimensions= array();
                              $dval = round(($post['total_amount']/$qty),2);
                              for($i=0;$i<sizeof($width);$i++){ 
                                $ww = round(($width[$i]*$length[$i]*$height[$i]/$partner->divisor),2);
                                 for($j=0;$j<$count[$i];$j++){
                                   $item2 =   array ('description'=>$post['products_desc'],'declared_value'=>$dval,'length' => (float)$length[$i],'width' => (float)$width[$i], 'height' => (float)$height[$i], 'weight' => (float)$ww,);
                                  array_push($dimensions, $item2);
                                 }
                               } 
                               $tlen = strlen($post['address']);
                               if($tlen>60){$shipto1=substr($post['address'],0,60); $shipto2= substr($post['address'],60,100);}
                               else {$shipto1 = $post['address']; $shipto2='';} 
                               $flen = strlen($pickup->address);
                               if($flen>100){$shipfrom1=substr($pickup->address,0,100); $shipfrom2= substr($pickup->address,100,200);}
                               else {$shipfrom1 = $pickup->address; $shipfrom2='';} 
                               
                               $apiurl = 'https://dtdcapi.shipsy.io/api/customer/integration/consignment/softdata';
                                $token = 'api-key: '.$partner->api;   
                                $code= $partner->username;
                     $params =array(
                       'consignments'=>array(array(
                        'customer_code'=>$code,
                        'reference_number' =>'',
                        'service_type_id'=>$partner->client,
                        'load_type'=> 'NON-DOCUMENT',
                        'consignment_type' => 'Forward',
                        'description'=>$post['products_desc'],
                        'dimension_unit'=>'cm',
                        'length' => $length[0],
                        'width' => $width[0],
                        'height' => $height[0],
                        'weight_unit'=>'kg',
                        'weight' =>floatval($post['weight']/1000),
                        'declared_value'=>$post['total_amount'],
                        'cod_collection_mode' => $cash,
                        'cod_amount' =>$post['cod_amount'],
                        'commodity_id' =>$post['products_desc'],
                        'invoice_number'=>$post['seller_inv'],
                        'invoice_date' => date('d M Y'),
                        'eway_bill' =>$post['ewbn'],
                        'num_pieces'=>$qty,
                        'customer_reference_number'=>$post['order_id'],
                        'origin_details' =>array(
                            'name'=>$pickup->name,
                            'phone'=>$pickup->phone,
                            'address_line_1'=>$shipfrom1,
                            'address_line_2'=>$shipfrom2,
                            'pincode'=>$pickup->pincode,
                            'city'=>$pickup->city,
                            'state'=>$pickup->state
                        ),
                        'return_details' =>array(
                            'name'=>$pickup->name,
                            'phone'=>$pickup->phone,
                            'address_line_1'=>$shipfrom1,
                            'address_line_2'=>$shipfrom2,
                            'pincode'=>$pickup->pincode,
                            'city'=>$pickup->city,
                            'state'=>$pickup->state
                        ),
                        'destination_details'=>array(
                            'name'=>$post['name'],
                            'phone'=>$post['phone'],
                            'address_line_1'=>$shipto1,
                            'address_line_2'=>$shipto2,
                            'pincode'=>$post['pin'],
                            'city'=>$post['city'],
                            'state'=>$post['state']
                        ),
                        'pieces_detail'=>$dimensions
                     ))); 
                     $data_json = json_encode($params);  
                     $output = $this->curlpost($apiurl, '', $data_json,$token);
                     if(array_key_exists("status",$output) && array_key_exists("data",$output) && !empty($output['data']) &&   $output['status']=='OK' && $output['data'][0]['success']){
                        $post['waybill'] = $output['data'][0]['reference_number']; 
                        $post['order_pk'] = $output['data'][0]['pieces'][0]['reference_number']; 
                        $post['img_link'] = 'DTDC';  
                        foreach ($output['data'][0]['pieces'] as $piece){
                           if(empty($post['tracking_id'])){$post['tracking_id']= $piece['reference_number'];}
                           else{$post['tracking_id'].=','.$piece['reference_number'];}
                        } 
                        $msg= 'Successfully Added Order'; 
                     } 
                     else if(empty($output['data'])){$msg = 'Wrong input';}
                     else { 
                         if(!empty($output['data'][0]['reason'])){$t=$output['data'][0]['reason'].'- '.$output['data'][0]['message'];} else {$t=$output['error']['message'];}            
                         $msg = $t;
                     }
                }
                          else{
                                $apiurl = 'https://track.delhivery.com/api/cmu/create.json';
                                $token = 'Token '.$partner->api;
                                 //// order creation 
                                $ashipment = array();
                                $ashipment['return_name'] = $partner->client;
                                $ashipment['return_pin'] = $pickup->pincode;
                                $ashipment['return_add'] = $pickup->address;
                                $ashipment['return_city'] = $pickup->city;
                                $ashipment['return_phone'] = $pickup->phone;
                                $ashipment['return_state'] = $pickup->state;
                                $ashipment['return_country'] = 'India';    
                                $ashipment['phone'] = $post['phone']; 
                                $ashipment['order'] = $post['order_id'];  
                                $ashipment['products_desc'] = $post['products_desc'];
                                $ashipment['cod_amount'] = $post['cod_amount'];
                                $ashipment['name'] = $post['name'];
                                $ashipment['country'] = 'India';  
                                $ashipment['weight'] = $post['weight']*1000;
                                $ashipment['seller_inv_date'] = date('Y-m-d');  
                                $ashipment['order_date'] = $post['date']; 
                                $ashipment['payment_mode'] = $post['payment_mode'];
                                $ashipment['total_amount'] = $post['total_amount'];  
                                $ashipment['seller_add'] = $post['seller_add']; 
                                $ashipment['ewbn'] = $post['ewbn'];  
                                $ashipment['add'] = $post['address']; 
                                $ashipment['seller_name'] = $post['seller_name'];
                                $ashipment['seller_inv'] = $post['seller_inv'];
                                $ashipment['seller_gst_tin'] = $post['seller_tin'];
                                $ashipment['pin'] = $post['pin'];
                                $ashipment['state'] = $post['state'];
                                $ashipment['quantity'] = $post['quantity'];
                                $ashipment['city'] = $post['city'];
                                $ashipment['waybill'] = '';
                                $ashipment['client'] = $partner->client;
                                $shipments = array($ashipment);
                                //------------ Add Pickup Location   ----------------//     
	                            $pickupLocation = array();
                                $pickupLocation['add'] = $pickup->address; 
                                $pickupLocation['city'] = $pickup->city;
                                $pickupLocation['country'] = 'India';
                                $pickupLocation['name'] = trim($pickup->nickname);
                                $pickupLocation['phone'] = $pickup->phone;
                                $pickupLocation['pin'] = $pickup->pincode;
                                $package_data['pickup_location'] = $pickupLocation;
                                $package_data['shipments'] = $shipments;	
                                $params['format'] = 'json';
                                $params['data'] = $package_data;
                                $data_json = 'format=json&data='.json_encode($package_data); 
                        
                                $output['success']=0;$post['waybill'] =''; $act=0;
                                $output = $this->curlpost($apiurl,$token,$data_json); 
                                if($output['success'] && array_key_exists("success",$output)){
                                   $post['waybill'] = $output['packages'][0]['waybill'];  
                                   $msg= 'Successfully Added Order';
                                    ///---------------Auto pickup---------///
                                    $rpickup['panel'] = $post['ship_with']; 
                                    if(date('Hi')>1400){  $rpickup['pickup_date'] = date('Y-m-d', strtotime('+1 days'));  $rpickup['pickup_time'] = '10:00:00';}
                                    else{ $rpickup['pickup_date'] = date('Y-m-d'); $rpickup['pickup_time'] = date('H:i:s', strtotime('+1 hour')); }
                                    
                                    $num = $this->supportmodel->getRows('pickup_request',array('panel'=>$rpickup['panel'],'pickup_date'=>$rpickup['pickup_date'],'login_id'=>$access->login_id));
                                    $pickout=[];
                                    if($num==0){
                                        $rpickup['pickup_point'] = $post['pickup']; 
                                        $rpickup['package_count'] = $post['quantity'];  
                                        $rpickup['login_id'] = $access->login_id;
                                        $rpickup['date'] = date('Y-m-d H:i:s');
                                        $rpickup['pickup_location'] = trim($pickup->nickname);
                                        $create_url= 'https://track.delhivery.com/fm/request/new/';
                                        $data = array('pickup_time'=> $rpickup['pickup_time'],'pickup_date'=> $rpickup['pickup_date'],'pickup_location'=>$rpickup['pickup_location'],'expected_package_count'=> $rpickup['package_count']);  
                                        $json = json_encode($data);
                                        $show =  $this->curlpost($create_url,$token,$json);
                                        if(isset($show['pr_exist'])!=1){   
                                            $rpickup['pickup_id'] = $show['pickup_id'];
                                            $rpickup['incoming_center_name'] = $show['incoming_center_name'];
                                            $rpickup['pickup_date'] = $show['pickup_date'];
                                            $rpickup['pickup_time'] = $show['pickup_time'];
                                            $this->supportmodel->insert('pickup_request',$rpickup); 
                                            $pickout = $rpickup;
                                       }   
                                    }
                                }
                                else{
                                    if(sizeof($output['packages'])>0){$e =$output['packages'][0]['remarks'][0];}else{$e='';}
                                    $msg = $output['rmk'].$e;                                    
                                }
                            } 
                           
                           if(!empty($post['waybill'])){
                                $out['waybill']= $post['waybill']; 
                                $out['shipping_charge']= round($total); 
                                $out['shipping_partner']= $partner->partner; 
                                $this->supportmodel->insert('b2c_waybills',$post);
                                if($post['topay']!='Yes' && $post['ftopay']!='Yes'){
                                    $wdata['login_id'] =$access->login_id;
                                    $wdata['amount'] = '-'.$post['total']; 
                                    $wdata['reason'] = "Debit For Order Creation AWB No : ".$post['waybill'];
                                    $wdata['status'] = 'Confirm';
                                    $wdata['order_id'] = $post['order_id'];
                                    $wdata['add_by'] = 'API';
                                    $wdata['date'] = date('Y-m-d H:i:s');
                                    $this->supportmodel->insert('wallet',$wdata);
                                }
                                $this->response(['status' => TRUE,'message' => $msg,'data' => $out], REST_Controller::HTTP_OK); 
                            }
                            else{ 
                                  $this->response(['status' => FALSE,'message' => $msg,'data' => $output], REST_Controller::HTTP_OK);
                            }
                        }
                       }
                    else { $this->response(['status' => FALSE,'message' => "Pincode is not serviceable Try Again Later"], REST_Controller::HTTP_OK);}
                 }
               
                }
                else { $this->response(['status' => FALSE,'message' => "Warehouse is not match"], REST_Controller::HTTP_OK);}
                 
            } 
            else { $this->response(['status' => FALSE,'message' => "Provide key is not valid."], REST_Controller::HTTP_OK);}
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
             else if(empty($response->total_amount)){$field='Total Amount';} 
             else if(empty($response->hsn_code)){$field='HSN Code';}
             else if(empty($response->insurance)){$field='Insurance';}
             else if(empty($response->name)){$field='Consignee Name';}
             else if(empty($response->phone)){$field='Consignee Phone No';}
             else if(empty($response->address)){$field='Consignee Address';}
             else if(empty($response->pin)){$field='Consignee Pincode';}
             else if(empty($response->city)){$field='Consignee City';}
             else if(empty($response->state)){$field='Consignee State';}
             else if(empty($response->seller_name)){$field='Seller Name';}
             else if(empty($response->seller_inv)){$field='Seller Invoice No';}
            $this->response(['status' => FALSE,'message' => $field." is Mandatory."], REST_Controller::HTTP_OK);
        }
    }
    
    public function tracking_post(){  
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );
        if(!empty($response->key) && !empty($response->waybill)){   
            $key = $response->key;
            $waybill = $order_no=$response->waybill;
            $access = $this->supportmodel->search('token_key',array('key'=>$key));
            if(!empty($access)){
               if($access->level==0){ $order = $this->supportmodel->search('b2c_waybills',array('ship_with'=>10));}
               else{ $order = $this->supportmodel->search('b2c_waybills',array('waybill'=>$waybill,'login_id'=>$access->login_id)); }
               if(!empty($order)){
                    $ship = [];$ScanDetail = []; 
                    $output= $this->curlget(base_url("api/truxapi/tracking/{trim($waybill)}"), '');
                    if(!empty($output) && $output['status']){
                        $ship["tracking_no"] = $order_no;
                        $ship["boxCount"] = $output['data']['boxCount'];
                        $ship["masterNo"] = $output['data']['masterNo'];
                        $ship["status"] = $output['data']['status'];
                        $ship["deliveredDate"] = $output['data']['deliveredDate'];
                        $ship["promisedDate"] = $output['data']['promisedDate'];
                        $ship["master_waybill"] = $output['data']['masterNo'];
                        $ship["orderId"] = $output['data']['orderId'];
                        $ship["mode"] = $output['data']['mode'];
                        $ship["manifestDate"] = $output['data']['manifestDate'];
                        $ship["pickupDate"] = $output['data']['pickupDate'];
                        $ship["scaninfo"] = $output['data']['scaninfo'];
                        $ship["consignee"] = $output['data']['consignee'];
                        $this->response(['status' => TRUE,'data' => $ship], REST_Controller::HTTP_OK); 
                    }
                    else { $this->response(['status' => FALSE,'message' => "Wrong AWB no."], REST_Controller::HTTP_OK); }
               }
               else { $this->response(['status' => FALSE,'message' => "Wrong AWB no."], REST_Controller::HTTP_OK);}
           }
           else { $this->response(['status' => FALSE,'message' => "Provide key is not valid."], REST_Controller::HTTP_OK);}
        }
        else {  $this->response(['status' => FALSE,'message' => "Provide complete details for tracking."], REST_Controller::HTTP_OK);}
    }
    
    public function cancel_post(){  
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );
        if(!empty($response->key) && !empty($response->waybill)){   
            $key = $response->key;
            $waybill = $response->waybill;
            $access = $this->supportmodel->search('token_key',array('key'=>$key));
            if(!empty($access)){
              if($access->level==0){ 
                  $msg = 'Package '.$waybill.' has been cancelled';
                  $this->response(['status' => TRUE,'message' => $msg], REST_Controller::HTTP_OK); 
              }
              else{
                $order = $this->supportmodel->search_col('b2c_waybills','ship_with,topay,ftopay,total',array('waybill'=>$waybill,'login_id'=>$access->login_id,'status'=>'Manifested')); 
                if(!empty($order)){
                    $url =base_url("api/ship/b2c_cancel");
                    $data = array('tracking_id'=> $waybill); 
                    $data_json = json_encode($data);
                    $output = $this->curlpost($url,'',$data_json);  
                    if(!empty($output) && $output['status']){
                        $this->response(['status' => TRUE,'message' => $output['message']], REST_Controller::HTTP_OK);
                    } 
                    else {
                        $msg = 'Package '.$waybill.' has not been cancelled, Please Try Again.';
                        $this->response(['status' => FALSE,'message' => $msg], REST_Controller::HTTP_OK);
                    }
                }             
                else { $this->response(['status' => FALSE,'message' => "Wrong AWB no./Check Status of Shipment"], REST_Controller::HTTP_OK);}
              }
            }
           else { $this->response(['status' => FALSE,'message' => "Provide key is not valid."], REST_Controller::HTTP_OK);}
        }
        else {  $this->response(['status' => FALSE,'message' => "Provide complete details for tracking."], REST_Controller::HTTP_OK);}
    }
    
    public function sliplabel_post(){  
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );
        if(!empty($response->key) && !empty($response->waybill)){   
            $key = $response->key;
            $waybill = $response->waybill;
            $access = $this->supportmodel->search('token_key',array('key'=>$key));
            if(!empty($access)){
              if($access->level==0){ $order = $this->supportmodel->search_col('b2c_waybills','ship_with,waybill',array('ship_with'=>10));}
               else{ $order = $this->supportmodel->search_col('b2c_waybills','ship_with,waybill',array('waybill'=>$waybill,'login_id'=>$access->login_id)); }
                if(!empty($order)){
                  $partner = $this->supportmodel->find_col('partner','api',$order->ship_with);      
                  $token = $partner->api;
                  $url1 = 'https://track.delhivery.com/api/p/packing_slip?wbns='.$order->waybill; 
                  $accesstoken= 'Token '.$token;
                  $show = $this->curlget($url1,$accesstoken);  
                 $this->response(['status' => TRUE,'data' => $show], REST_Controller::HTTP_OK);             
                }             
                else { $this->response(['status' => FALSE,'message' => "Wrong AWB no."], REST_Controller::HTTP_OK);}
              
            }
           else { $this->response(['status' => FALSE,'message' => "Provide key is not valid."], REST_Controller::HTTP_OK);}
        }
        else {  $this->response(['status' => FALSE,'message' => "Provide complete details for tracking."], REST_Controller::HTTP_OK);}
    }

    public function label_post(){  
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );
        if(!empty($response->key) && !empty($response->waybill)){  
            $key = $response->key;
            $waybill = $response->waybill;
            $access = $this->supportmodel->search('token_key',array('key'=>$key));
            if(!empty($access)){
              if($access->level==0){ $order = $this->supportmodel->search_col('b2c_waybills','ship_with,waybill',array('ship_with'=>10));}
              else{ $order = $this->supportmodel->search_col('b2c_waybills','ship_with,waybill',array('waybill'=>$waybill,'login_id'=>$access->login_id)); }
              if(!empty($order)){ 
                  $partner = $this->supportmodel->find_col('partner','api',$order->ship_with);  
                  $user = $this->supportmodel->find_col('registration','logo',$access->login_id);  
                  $token = $partner->api;
                  $url1 = 'https://track.delhivery.com/api/p/packing_slip?wbns='.$order->waybill; 
                  $accesstoken= 'Token '.$token;
                  $show = $this->curlget($url1,$accesstoken);  
                  if($show['packages_found']!=0){ 
                     if($show['packages'][0]['mot']=='S'){$mode='Surface';}else {$mode='Express';}
                     if($show['packages'][0]['pt']=='COD'){$cod='Rs. '.$show['packages'][0]['cod'].'';} else {$cod='';}
                     $barcode= imagecreatefrompng($show['packages'][0]['barcode']);
                     $size=strlen($show['packages'][0]['address']);
                     $address =$show['packages'][0]['address'];
                     if($size>75){$add= substr($address, 0,25); $add1= substr($address, 25,25); $add2= substr($address,50,25);$add3= substr($address,75,25); }
                     else if($size>50){$add= substr($address, 0,25); $add1= substr($address, 25,25); $add2= substr($address,50,25);$add3= ''; }
                     else {$add= substr($address, 0,25); $add1= substr($address, 25,25); $add2= $add3= ''; }
                    
                    $size2 = strlen($show['packages'][0]['radd']);
                    $radd = $show['packages'][0]['radd'];
                    if($size>80){$ad= substr($radd, 0,40); $ad1= substr($radd, 40,40); $ad2= substr($radd,80,40); }
                    else if($size>40){$ad= substr($radd, 0,40); $ad1= substr($radd, 40,40); $ad2= ''; }
                    else {$ad= substr($radd, 0,40); $ad1= $ad2= '';}
                    
                    $size1 = strlen($show['packages'][0]['destination']);
                    if($size1>25){$d1= substr($show['packages'][0]['destination'], 0,25); $d2= substr($show['packages'][0]['destination'], 25,25);  }
                    else {$d1= substr($show['packages'][0]['destination'], 0,25); $d2= ''; }
                     
                     $data = [];  $i=1;
                     $logo1 = imagecreatefrompng(base_url('assets/images/logo_label.png'));
                     
                     if(empty($user->logo)){ $logo='';} else{
                        $ulogo = explode('.',$user->logo);
                        if($ulogo[1]=='png'){$logo =imagecreatefrompng(base_url('uploads/logo/'.$user->logo)); }
                        else {$logo =''; }
                     }
                     $img = imagecreate(370, 410);
                     $textbgcolor = imagecolorallocate($img, 255, 255, 255);
                     $textcolor = imagecolorallocate($img, 0, 0, 0);
                     $bordercolors = imagecolorallocate($img, 0, 0, 0);
                     
                      $x = $y = 0; $w = imagesx($img) - 1; $h = imagesy($img) - 1;
                      imageline($img, $x,$y,$x,$y+$h,$bordercolors);
                      imageline($img, $x,$y,$x+$w,$y,$bordercolors);
                      imageline($img, $x+$w,$y,$x+$w,$y+$h,$bordercolors);
                      imageline($img, $x,$y+$h,$x+$w,$y+$h,$bordercolors);
                      if(!empty($logo)){ imagecopymerge($img, $logo, 9, 9, 0, 0, 125, 32, 100);}
                      else{imagestring($img, 9, 9, 0, '', $textcolor);}
                      imageline($img, 185,41,185,0,$bordercolors);
                      imagecopymerge($img, $logo1, 210, 9, 0, 0, 125, 32, 100);
                      imageline($img, 0,42,370,42,$bordercolors);
                      imagecopymerge($img, $barcode, 60, 50, 0, 0, 230, 40, 100);
                      imagestring($img, 12, 120, 90, $waybill, $textcolor);
                      imagestring($img, 5, 12, 105, $show['packages'][0]['pin'], $textcolor);
                      imagestring($img, 5, 290, 105, $show['packages'][0]['sort_code'], $textcolor);
                      imageline($img, 0,123,370,123,$bordercolors);
                      imagestring($img, 5, 12, 128, 'Shipping Address', $textcolor); 
                      imagestring($img, 4, 12, 143, $show['packages'][0]['name'], $textcolor); 
                      imagestring($img, 4, 12, 158, $add, $textcolor); 
                      imagestring($img, 4, 12, 171, $add1, $textcolor); 
                      imagestring($img, 4, 12, 185, $add2, $textcolor); 
                      imagestring($img, 4, 12, 201, $add3, $textcolor); 
                      imagestring($img, 4, 12, 215, $d1, $textcolor); 
                      imagestring($img, 4, 12, 229, $d2, $textcolor); 
                      imagestring($img, 3, 12, 245, 'PIN : '.$show['packages'][0]['pin'], $textcolor); 
                      imagestring($img, 5, 292, 140, $show['packages'][0]['pt'], $textcolor);
                      imagestring($img, 5, 272, 161, $cod, $textcolor);
                      imagestring($img, 5, 272, 191, $mode, $textcolor);
                      imageline($img, 235,124,235,260,$bordercolors);
                      imageline($img, 0,260,370,260,$bordercolors); 
                      
                      imagestring($img, 5, 12, 263, 'Product', $textcolor);
                      imagestring($img, 5, 160, 263, 'Price', $textcolor);
                      imagestring($img, 5, 280, 263, 'Total', $textcolor);
                      
                      imageline($img, 123,260,123,305,$bordercolors);
                      imageline($img, 246,260,246,305,$bordercolors);
                      imageline($img, 0,283,370,283,$bordercolors); 
                      
                      imagestring($img, 4, 12, 286, $show['packages'][0]['prd'], $textcolor);
                      imagestring($img, 4, 160, 286, $show['packages'][0]['rs'], $textcolor);
                      imagestring($img, 4, 280, 286, $show['packages'][0]['rs'], $textcolor);
                      
                      imageline($img, 0,305,370,305,$bordercolors);
                      imagestring($img, 5, 12, 310, 'Return Address', $textcolor); 
                      imagestring($img, 4, 12, 326, $ad, $textcolor); 
                      imagestring($img, 4, 12, 342, $ad1, $textcolor); 
                      imagestring($img, 4, 12, 360, $ad2, $textcolor);
                      imagestring($img, 4, 12, 380, $show['packages'][0]['rpin'], $textcolor);
                     ob_start();
                     imagepng($img);
                     $item = "data:image/png;base64,".base64_encode(ob_get_clean());
                  //   echo '<img src="'.$item.'">';       
                    
                     $this->response(['status' => TRUE,'label' => $item], REST_Controller::HTTP_OK); 
                  }
                  else {
                      $this->response(['status' => FALSE,'message' =>"Not Available"], REST_Controller::HTTP_OK); 
                  }
               }             
               else { $this->response(['status' => FALSE,'message' =>"Wrong AWB no."], REST_Controller::HTTP_OK);}
           }
           else { $this->response(['status' => FALSE,'message' =>"Provide key is not valid."], REST_Controller::HTTP_OK);}
        }
        else {  $this->response(['status' => FALSE,'message' =>"Provide complete data."], REST_Controller::HTTP_OK);}
    }

    public function packagingslip_post(){  
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );
        if(!empty($response->key) && !empty($response->waybill)){  
            $key = $response->key;
            $waybill = $response->waybill;
            $access = $this->supportmodel->search('token_key',array('key'=>$key));
            if(!empty($access)){
              if($access->level==0){ $order = $this->supportmodel->search_col('b2c_waybills','ship_with,waybill',array('ship_with'=>10));}
              else{ $order = $this->supportmodel->search_col('b2c_waybills','ship_with,waybill',array('waybill'=>$waybill,'login_id'=>$access->login_id)); }
              if(!empty($order)){ 
                   $url =base_url('api/ship/b2cslip');
                    $data = array('tracking_id'=> $waybill); 
                    $data_json = json_encode($data);
                    $output = $this->curlpost($url,'',$data_json); 
                  //  print_r($output);
                    if(!empty($output) && $output['status']){
                        if($output['data']['type']=='image' || $output['data']['type']=='pdf'){
                          $label = $output['data']['data'];
                          $type = $output['data']['type'];
                        }
                        else {
                             $type = 'image';
                            $mode= $output['data']['mode'];
                            $cod = $output['data']['cod'];
                           if(!empty($output['data']['barcode'])){ $barcode= imagecreatefrompng($output['data']['barcode']);}
                           else{  $barcode= imagecreatefrompng(base_url('barcode.php').'?text='.$waybill);}
                            $size=strlen($output['data']['address']);
                            $address =$output['data']['address'];
                            if($size>75){$add= substr($address, 0,25); $add1= substr($address, 25,25); $add2= substr($address,50,25);$add3= substr($address,75,25); }
                            else if($size>50){$add= substr($address, 0,25); $add1= substr($address, 25,25); $add2= substr($address,50,25);$add3= ''; }
                            else {$add= substr($address, 0,25); $add1= substr($address, 25,25); $add2= $add3= ''; }
                    
                            $size2 = strlen($output['data']['return_add']);
                            $radd = $output['data']['return_add'];
                            if($size>80){$ad= substr($radd, 0,40); $ad1= substr($radd, 40,40); $ad2= substr($radd,80,40); }
                            else if($size>40){$ad= substr($radd, 0,40); $ad1= substr($radd, 40,40); $ad2= ''; }
                            else {$ad= substr($radd, 0,40); $ad1= $ad2= '';}
                    
                            $size1 = strlen($output['data']['address']);
                            if($size1>25){$d1= substr($output['data']['address'], 0,25); $d2= substr($output['data']['address'], 25,25);  }
                            else {$d1= substr($output['data']['address'], 0,25); $d2= ''; }
                     
                            $data = [];  $i=1;
                            $logo1 = imagecreatefrompng(base_url('assets/images/logo_label.png'));
                     
                            if(empty($output['data']['logo'])){ $logo='';}
                            else{
                              $ulogo = explode('.',$output['data']['logo']);
                              if($ulogo[1]=='png'){$logo =imagecreatefrompng($output['data']['logo']); }
                              else {$logo =''; }
                            }
                     $img = imagecreate(370, 410);
                     $textbgcolor = imagecolorallocate($img, 255, 255, 255);
                     $textcolor = imagecolorallocate($img, 0, 0, 0);
                     $bordercolors = imagecolorallocate($img, 0, 0, 0);
                     
                      $x = $y = 0; $w = imagesx($img) - 1; $h = imagesy($img) - 1;
                      imageline($img, $x,$y,$x,$y+$h,$bordercolors);
                      imageline($img, $x,$y,$x+$w,$y,$bordercolors);
                      imageline($img, $x+$w,$y,$x+$w,$y+$h,$bordercolors);
                      imageline($img, $x,$y+$h,$x+$w,$y+$h,$bordercolors);
                      if(!empty($logo)){ imagecopymerge($img, $logo, 9, 9, 0, 0, 125, 32, 100);}
                      else{imagestring($img, 9, 9, 0, '', $textcolor);}
                      imageline($img, 185,41,185,0,$bordercolors);
                      imagecopymerge($img, $logo1, 210, 9, 0, 0, 125, 32, 100);
                      imageline($img, 0,42,370,42,$bordercolors);
                      imagecopymerge($img, $barcode, 60, 50, 0, 0, 230, 40, 100);
                      imagestring($img, 12, 120, 90, $waybill, $textcolor);
                      imagestring($img, 5, 12, 105, $output['data']['pincode'], $textcolor);
                      imagestring($img, 5, 290, 105, $output['data']['order_id'], $textcolor);
                      imageline($img, 0,123,370,123,$bordercolors);
                      imagestring($img, 5, 12, 128, 'Shipping Address', $textcolor); 
                      imagestring($img, 4, 12, 143, $output['data']['consignee_name'], $textcolor); 
                      imagestring($img, 4, 12, 158, $add, $textcolor); 
                      imagestring($img, 4, 12, 171, $add1, $textcolor); 
                      imagestring($img, 4, 12, 185, $add2, $textcolor); 
                      imagestring($img, 4, 12, 201, $add3, $textcolor); 
                      imagestring($img, 4, 12, 215, $d1, $textcolor); 
                      imagestring($img, 4, 12, 229, $d2, $textcolor); 
                      imagestring($img, 3, 12, 245, 'PIN : '.$output['data']['pincode'], $textcolor); 
                      imagestring($img, 5, 292, 140, $output['data']['payment_mode'], $textcolor);
                      imagestring($img, 5, 272, 161, $cod, $textcolor);
                      imagestring($img, 5, 272, 191, $mode, $textcolor);
                      imageline($img, 235,124,235,260,$bordercolors);
                      imageline($img, 0,260,370,260,$bordercolors); 
                      
                      imagestring($img, 5, 12, 263, 'Product', $textcolor);
                      imagestring($img, 5, 160, 263, 'Price', $textcolor);
                      imagestring($img, 5, 280, 263, 'Total', $textcolor);
                      
                      imageline($img, 123,260,123,305,$bordercolors);
                      imageline($img, 246,260,246,305,$bordercolors);
                      imageline($img, 0,283,370,283,$bordercolors); 
                      
                      imagestring($img, 4, 12, 286, $output['data']['product'], $textcolor);
                      imagestring($img, 4, 160, 286, $output['data']['total_amount'], $textcolor);
                      imagestring($img, 4, 280, 286,$output['data']['total_amount'], $textcolor);
                      
                      imageline($img, 0,305,370,305,$bordercolors);
                      imagestring($img, 5, 12, 310, 'Return Address', $textcolor); 
                      imagestring($img, 4, 12, 326, $ad, $textcolor); 
                      imagestring($img, 4, 12, 342, $ad1, $textcolor); 
                      imagestring($img, 4, 12, 360, $ad2, $textcolor);
                      imagestring($img, 4, 12, 380, $output['data']['return_pin'], $textcolor);
                     ob_start();
                     imagepng($img);
                       $label  = "data:image/png;base64,".base64_encode(ob_get_clean());
                  
                    }
                       $this->response(['status' => TRUE,'label' => $label,'type' => $type], REST_Controller::HTTP_OK); 
                    }
                    else { $this->response(['status' => FALSE,'message' =>"Not Available"], REST_Controller::HTTP_OK); }
                 
               }             
               else { $this->response(['status' => FALSE,'message' =>"Wrong AWB no."], REST_Controller::HTTP_OK);}
           }
           else { $this->response(['status' => FALSE,'message' =>"Provide key is not valid."], REST_Controller::HTTP_OK);}
        }
        else {  $this->response(['status' => FALSE,'message' =>"Provide complete data."], REST_Controller::HTTP_OK);}
    }
    
    public function shippingcharge_post() {
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );
         if(!empty($response->key) && !empty($response->origin) && !empty($response->destination) && !empty($response->mode) && !empty($response->weight) && !empty($response->count) && !empty($response->width) && !empty($response->height) && !empty($response->length) && !empty($response->total_amount) && $response->cod_amount>=0 &&  !empty($response->insurance)){
            $key = $response->key;
            $access = $this->supportmodel->search('token_key',array('key'=>$key));
           if(!empty($access)){
               $user = $this->supportmodel->find_col('registration','gstpre',$access->login_id);             
                $weight1 = $response->weight;                  
                $total_amount = $invoice_value= $response->total_amount;                
                $insurance = $response->insurance;
                $cod_amount = $response->cod_amount;
                $profit = $response->profit;
                $pincode1 = $response->origin;
                $pincode2 = $response->destination;                
                $mode = $response->mode;
                $ship_with='';
                if(!empty($response->partner)){ $ship_partner = $response->partner;} else{ $ship_partner = '';}
                
                $bweight = $weight1*1000;
                $sweight=$eweight=$kweight=$qty=0;
                for($i=0;$i<sizeof($response->width);$i++){
                    $w = (float)$response->width[$i]*(float)$response->length[$i] * (float)$response->height[$i];
                    $sweight = (float)$response->count[$i]*$w/4 + $sweight;        
                    $eweight = (float)$response->count[$i]*$w/5 + $eweight;  
                    $kweight = (float)$response->count[$i]*$w/4.5 + $kweight;  
                    $qty = (float)$response->count[$i] + $qty;      
                }
                 $zone =   $zone  = $this->surface_zone('1000',$pincode1,$pincode2);
                    $ship_with='';
                    $active=0;
                    if(!empty($ship_partner)){  
                        $partner = $this->supportmodel->search('partner',array('partner'=>$ship_partner));
                        if($partner){
                            $ship_with = $partner->id;
                            $active = $this->b2c_active($ship_partner,$pincode1,$pincode2,$mode,$invoice_value,$cod_amount);    
                        }
                    }
                    else {
                        $active = $this->b2c_active('Delhivery',$pincode1,$pincode2,$mode,$invoice_value,$cod_amount);    
                        if($qty==1){
                            if(!empty($active)){
                               if($weight1<2.5 || $weight1<=0.5){$ship_with=10;}
                               else if($weight1>=2.5 && $weight1<7){$ship_with=12;}
                               else if($weight1>=7 && $weight1<15){$ship_with=15;}
                               else {$ship_with=16;}
                            }
                        }   
                        else if($qty<5){
                          $active = $this->b2c_active('Ekart 10Kg',$pincode1,$pincode2,$mode,$invoice_value,$cod_amount);    
                         if($active){$ship_with=37;}
                        } 
                    }

                    if(!empty($zone) && !empty($ship_with) && $active){
                        $post['ship_with']=$ship_with;
                        $partner = $this->supportmodel->find('partner',$ship_with);
                        $kg = $partner->kg;  
                        if($partner->divisor==5000){ $ww = $eweight;  }
                        else if($partner->divisor==4500){ $ww = $kweight; }
                        else { $ww=$sweight;}
               
                        if($bweight>$ww){$weight = $bweight;} else {$weight = $ww;}    
                    
                        $area = $this->supportmodel->search('zone',array('partner_id'=>$partner->id,'zone'=>$zone,'login_id'=>''));
                        $area1 = $this->supportmodel->search('zone',array('partner_id'=>$partner->id,'login_id'=>$access->login_id,'zone'=>$zone));
                        if($area1){$upto =$area1->upto; $additional=$area1->additional;}
                        else{$upto =$area->upto;$additional=$area->additional;}
                        if($kg>0.5){$weight_kg = ceil($weight/1000);}
                        else if($kg<0.5){ $weight_kg =  (ceil($weight/250)*250)/1000;}
                        else { $weight_kg =  (ceil($weight/500)*500)/1000;  }
                        
                        if($weight_kg<$kg){$weight_net=$kg; }
                        else{$weight_net= $weight_kg; }
                        
                        $weight=$weight_net*1000;
                        $gm = ceil(($weight-500)/500);
              
                        if($kg>0.5){$freight = $upto + ($weight_net -$kg)*$additional;}  
                        else if($kg<0.5){
                            $gm = ceil(($weight-250)/250);
                            $freight = $upto + $gm*$additional; 
                        }  
                        else{
                         if($partner->id==10){                
                           if($weight<=3000){ $freight = $upto + $gm*$additional;}
                           else{ $freight = $upto + 5*$additional + ceil($weight/1000 - 3)*$additional;} 
                         }   
                         else if(strpos($partner->partner, 'Ecom')!==false){ 
                           if($weight<=4000){ $freight = $upto + $gm*$additional ;}
                           else{ $freight = $upto + 7*$additional + ceil($weight/1000 - 4)*$area->dto ;} 
                         } 
                         else if($weight>500){    $freight = $upto + $gm*$additional;}
                         else {   $freight = $upto ;} 
                        }    
                        if($insurance=='Yes'){$insurance=$total_amount/100;} else{$insurance=0;}
                      
                        $b2cfuel = $this->supportmodel->search('b2cfuel',array('login_id'=>$access->login_id,'partner'=>explode(' ',$partner->partner)[0]));
                        if(!empty($b2cfuel)){$fuel = $freight*$b2cfuel->per/100;}           
                        else{  $fuel = $freight*$partner->fuel/100;}
                        $total_freight = $freight + $fuel;
                           
                        if($mode=='To-Pay'){$cod_amount= $total_freight;}
                        else if($mode=='Franchise-ToPay'){$cod_amount= $total_freight+$profit;}
                        else {$cod_amount=$cod_amount;}
                           
                        if($mode!='Prepaid'){ 
                           $cod = $cod_amount*$partner->percentage/100;
                           if($cod>$partner->charge){$cod_charge=$cod;}else{$cod_charge=$partner->charge;}
                        } else {$cod_charge=0;}
                        
                        $oda=$handling=0;
                        if($partner->partner=='Ekart 10Kg'){ 
                            $num = $this->supportmodel->getRows('ekart10',array('pincode'=>$pincode2,'oda'=>'Yes'));
                            if($num){ if($weight_net*2>500){$oda=$weight_net*2;}else{$oda=500;}}
                            if($weight_net>32){ 
                                if($weight_net<=90){$handling=25;}
                                else if($weight_net>90 && $weight_net<=200){$handling=250;}
                                else if($weight_net>200){$handling=2500;}       
                                }
                        } 
                        $rto = $total_freight + $handling;  
                        $subtotal = $total_freight + $cod_charge + $handling + $oda + $insurance;
                        
                        if($user->gstpre=='No'){$gst=0;} else {$gst = $subtotal*18/100;}
                        $total = $subtotal + $gst;
                        $grand = "".round($total,2); 
                        $data = array('partner'=>$partner->partner,'grand'=>$grand,'gst'=>"".round($gst,2),'cod_charge'=>$cod_charge,'fuel'=>"".round($fuel,2),'freight'=>$freight,'zone'=>$zone);
                        $this->response(['status' => TRUE,'message' => 'Success','shipping_charge' => $grand,'charge'=>$data], REST_Controller::HTTP_OK); 
                       }
                    else { $this->response(['status' => FALSE,'message' => "Pincode is not serviceable Try Again Later"], REST_Controller::HTTP_OK);}
            } 
            else { $this->response(['status' => FALSE,'message' => "Provide key is not valid."], REST_Controller::HTTP_OK);}
        }
        else {  $this->response(['status' => FALSE,'message' => "Provide complete info for shipping charges."], REST_Controller::HTTP_OK);}
    }

    public function serviceability_get($pincode){  
        $partner =$this->supportmodel->search_col('partner','api',"partner like '%Delhivery%'");
         $key =$partner->api;  
         $url = 'https://track.delhivery.com/c/api/pin-codes/json/?token='.$key.'&filter_codes='.$pincode;
         $res = file_get_contents($url);
         $characters = json_decode($res); 
         $this->response(['status' => TRUE,'data' => $characters], REST_Controller::HTTP_OK); 
    }
  }