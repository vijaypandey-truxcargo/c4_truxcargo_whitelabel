<?php  
require_once(APPPATH."controllers/api/Apic.php");

class Common1 extends Apic{
     function __construct() {
        parent::__construct();  
    }
    public function job_status($job_id,$token){
        $apiurl='https://btob.api.delhivery.com/v3/manifest?job_id='.trim($job_id);
        $accesstoken ='Bearer '.$token; 
        $output = $this->curl_get($apiurl, $accesstoken); 
        $arr1["data"] = array();  
         if(empty($output['message']) && array_key_exists("status",$output)  && $output['status']['type']=='Complete' && $output['status']['success']){    
            $arr = $output['status']['value']['waybills']; 
            foreach($arr as $arr){ array_push($arr1["data"], $arr['ident']); }
            $waybills= implode(',',$arr1["data"]);
            $lrnum= $output['status']['value']['lrnum'];
            $status= $output['status']['type'];
        }
        else if(array_key_exists("status",$output) && $output['status']['type']=='Complete' && $output['status']['value']=='DataError'){$status =''; $waybills=''; $lrnum = 'R';}
        else if(array_key_exists("status",$output) && $output['status']['type']=='Complete' && $output['status']['value']=='RemoteError'){$status =''; $waybills=''; $lrnum = 'R';}
        else if(array_key_exists("message",$output) && $output['message']=='Manifestation details not found'){$status =''; $waybills=''; $lrnum = 'R';}
        else {$status = $lrnum = $waybills=''; } 
        $res = array('status'=>$status,'lrnum'=>$lrnum,'waybills'=>$waybills);
        return $res;
    }  
    
    public function token_key($panel) {
        $token_key = $this->supportmodel->search_col('b2b-partner','apikey',array('title'=>$panel));
        return $token_key->apikey; 
    }
    
    public function token_b2c($ship) {
        $token_key = $this->supportmodel->find_col('partner','api',$ship);
        return $token_key->api; 
    }  
    public function b2bmatrix($panel) {
        if($panel=='Rivigo'){$matrix=12; $pname=$pp='Rivigo';}
        else if($panel=='Gati'){$matrix=11; $pname=$pp='Gati';}
        else if($panel=='Oxyzen'){$matrix=4; $pname=$pp='Oxyzen';}
        else if($panel=='DTDC B2B'){$matrix=16; $pname=$pp='DTDC B2B';}
        else if($panel=='Smartr'){$matrix=12; $pname=$pp='Smartr';}
         else if($panel=='Vxpress'){$matrix=18; $pname=$pp='Vxpress';}
        else if($panel=='Ekart B2B'){$matrix=5; $pname=$pp='Ekart B2B';}
        else if($panel=='Bluedart Surface' || $panel=='Bluedart Air'){$matrix=5; $pname= $panel; $pp='Bluedart';}
        else {
            $pp='Delhivery';
            if($panel=='Delhivery Dense'){$matrix=16; $pname='Delhivery Dense';}
            else if($panel=='Delhivery Cargo') {$matrix=16; $pname ='Delhivery Cargo';}
            else if($panel=='Delhivery Lite') {$matrix=16; $pname ='Delhivery Lite';}
        } 
        return array('matrix'=>$matrix,'pname'=>$pname,'pp'=>$pp);
    }
    public function b2bservice($pincode1,$pincode2,$pp,$res,$state2,$pname,$bihar) {
        if($this->supportmodel->getRows('pincodes',array('pincode'=>$pincode2))>0 && $pp=='Delhivery'){
            $show = $this->supportmodel->search('pincodes',array('pincode'=>$pincode2)); 
            if($pname=='Delhivery Dense'){ $service=$show->status10;}
            else if($pname=='Delhivery Cargo') { $service=$show->status8;}
            else if($pname=='Delhivery Lite') { $service=$show->status6;}
            else { $service=$show->status;}           
            if($state2=='Bihar' && $bihar=='No'){$service='No'; }
        }
        else if($pp=='Smartr'){ if($this->supportmodel->getRows('smartr_pin',array('pincode'=>$pincode1))>0 && $this->supportmodel->getRows('smartr_pin',array('pincode'=>$pincode2))>0){$service='Yes'; }else{$service='No'; } }
        else if($pp=='Vxpress'){ if($this->supportmodel->getRows('vxpress_pins',array('pincode'=>$pincode1))>0 && $this->supportmodel->getRows('vxpress_pins',array('pincode'=>$pincode2))>0){$service='Yes'; }else{$service='No'; } }
        else if($pp=='DTDC B2B' && $this->supportmodel->getRows('dtdc_pins',array('pincode'=>$pincode2,'zone!='=>''))>0 && $this->supportmodel->getRows('dtdc_pins',array('pincode'=>$pincode1,'zone!='=>''))>0){$service='Yes';}
        else if($pp=='Ekart B2B' && $this->supportmodel->getRows('ekart',array('pincode'=>$pincode2))>0){$service='Yes';}
        else if($pp=='Rivigo' && $this->supportmodel->getRows('rivigopin',array('pincode'=>$pincode2,'delivery'=>'Yes'))>0 && $this->supportmodel->getRows('rivigopin',array('pincode'=>$pincode1,'pickup'=>'Yes'))>0){$service='Yes';}
        else if($pp=='Oxyzen' && $this->supportmodel->getRows('oxygen',array('pincode'=>$pincode2))>0){$service='Yes';}
        else if($pp=='Gati' && empty($res['errmsg']) && !empty($res)){$service='Yes';}
        else if($pp=='Bluedart' && $this->supportmodel->getRows('bluedart_pins',array('pincode'=>$pincode2))>0 && $this->supportmodel->getRows('bluedart_pins',array('pincode'=>$pincode1,'fm'=>'Yes'))>0){ $service='Yes';}
        else{$service='No';}
        return $service;
    }
    public function divisor($panel,$login) {
        $num = $this->supportmodel->getRows('matrix_charge',array('login_id'=> $login,'panel'=>$panel));
        if($num>0){$condition = "login_id='".$login."' and panel='".$panel."'";}
        else{$condition = "panel='".$panel."' and login_id=''";}
        return $this->supportmodel->search('matrix_charge',$condition);
    } 
    public function b2b_zone($state1, $state2,$city1,$city2,$panel,$matrix,$partner,$pincode1,$pincode2,$login) {
        $zone1=$zone='';
        if($matrix==5){      
          $cz1= "city='".$state1."' and partner like '%".$partner."%'";
          $cz2= "city='".$state2."' and partner like '%".$partner."%'";
          $z1 = $this->supportmodel->search_col('zonearea','zone',$cz1);
          $z2 = $this->supportmodel->search_col('zonearea','zone',$cz2);
          if(!empty($z1)){$zone1 = $z1->zone;}else{$zone1='';}
          if(!empty($z2)){ $zone2 = str_replace(' ','',$z2->zone); } else{$zone2='';}  
          $table='price';
        }             
        else{
           if($panel=='Rivigo'){ $table_zone='rivigo_zone';  $table='rivigo'; }
           else if($panel=='Gati'){ $table_zone='gati_zone';  $table='gati'; }
           else if($panel=='Oxyzen'){ $table_zone='oxy_zone';  $table='oxy'; }
           else if($panel=='DTDC B2B'){ $table_zone='dtdc_pins';  $table='dtdc_price'; }
           else if($panel=='Vxpress'){ $table_zone='vxpress_zone';  $table='vxpress'; }
           else if($panel=='Delhivery Lite' && $login==3566){ $table_zone='matrix_zone';  $table='matrix'; }
           else if($panel=='Delhivery Lite'){ $table_zone='zone_nine';  $table='air_price'; }
           else if($panel=='Smartr'){ $table_zone='smartr_zone';  $table='air_price'; }
           else if($matrix==16 && $panel!='DTDC B2B'){ $table_zone='air_zone';  $table='air_price'; }
           else{  $table_zone='matrix_zone';  $table='matrix';} 
           
           if($panel!='DTDC B2B'){
             $data1 = $this->supportmodel->search_col($table_zone,'zone',array('city'=>$city1,'state'=>$state1));
             if($data1){$zone1 = $data1->zone;} 
             else {
                $data1 = $this->supportmodel->search($table_zone,array('state'=>$state1,'city'=>'')); 
                if($data1){$zone1 = $data1->zone;}
                else{$data1 = $this->supportmodel->search($table_zone,array('state'=>$state1)); if($data1){$zone1 = $data1->zone;}}
             }
         
             $data2 = $this->supportmodel->search_col($table_zone,'zone',array('city'=>$city2,'state'=>$state2));
             if($data2){$zone2 = $data2->zone;}
             else {
                $data2 = $this->supportmodel->search($table_zone,array('state'=>$state2,'city'=>''));
                 if($data2){$zone2 = $data2->zone;}
                 else {$data2 = $this->supportmodel->search($table_zone,array('state'=>$state2)); if($data2){$zone2 = $data2->zone;}else{$zone2=''; echo $panel;}}
             } 
           }
           else {
              $data1 = $this->supportmodel->search_col($table_zone,'zone',array('pincode'=>$pincode1)); 
              $zone1 = $data1->zone;
              $data2 = $this->supportmodel->search_col($table_zone,'zone',array('pincode'=>$pincode2)); 
              $zone2 = $data2->zone;             
           }          
       } 
       return array('zone1'=>$zone1,'zone2'=>$zone2,'table'=>$table);
    }
     public function price($zone1, $zone2,$panel,$table,$login) {
        $num = $this->supportmodel->getRows($table,array('login_id'=> $login,'panel'=>$panel,'zone'=>$zone1));
           if($num>0){$price = $this->supportmodel->search($table,array('zone'=>$zone1,'panel'=>$panel,'login_id'=>$login))->$zone2;}
           else{$price = $this->supportmodel->search($table,array('zone'=>$zone1,'panel'=>$panel,'login_id'=>''))->$zone2;}
         return $price;
    } 
    
    public function mincost($panel,$login) {
        $mincharge = $this->supportmodel->search_col('mincharge','amount',array('login_id'=>$login,'panel'=>$panel));
        if(!empty($mincharge)){$min= $mincharge->amount;}
        else{
            $mincharge = $this->supportmodel->search_col('mincharge','amount',array('login_id'=>'','panel'=>$panel));
            if(!empty($mincharge)){$min= $mincharge->amount;}
            else {$min= 400;}
        }
        return $min;
    }
    
    public function handling($w,$pp,$qty,$hand_charge,$hand_charge1,$hand_charge2) {
        $rs=$handling=0;
        if($w>=100 && strpos($pp, 'Delhivery')!==false){
            if($w>=100 && $pp=='Delhivery Cargo'){
                if($w*$qty*$hand_charge>=$hand_charge1){ $rs=$hand_charge; $handling =  $qty*$w*$rs;}
                else{ $handling =  $hand_charge1;}
            }
            else if($w>=250 && $pp!='Delhivery Cargo'){
                if($w*$qty*$hand_charge>=$hand_charge1){ $rs=$hand_charge; $handling =  $qty*$w*$rs;}
                else{ $handling =  $hand_charge1;}
            }
        }
        else if($pp=='Gati' || $pp=='Ekart B2B'){
            if($w>=32 && $w<=70){ $rs= $hand_charge;} 
            else if($w>=71 && $w<=200){ $rs= $hand_charge1;}
            else if($w>=201){ $rs= $hand_charge2;}
            $handling =  $qty*$rs;
        }
        else if($pp=='DTDC B2B'){ 
            if($w>=70 && $w<=100){ $rs= $hand_charge;} 
            else if($w>100){ $rs= $hand_charge1;}
            $handling = $qty*$rs;
        }
        else if($pp=='Vxpress'){ 
            if($w>=200 && $w<=500){  if($w*$qty*2>=1000){ $handling =  $qty*$w*2;} else{$handling=1000;}} 
            else if($w>500){ if($w*$qty*5>=3000){ $handling =  $qty*$w*5;} else{$handling=3000;}}
        }
        else if($pp=='Smartr'){ 
            if($w>=70 && $w<=200){ $rs= $hand_charge;} 
            else if($w>200){ $rs= $hand_charge1;}
            $handling =  $qty*$rs;
        }
        return $handling;
    } 
    
    public function b2boda($pincode2,$pp,$weight,$oda_charge,$res,$pname) {
        if($this->supportmodel->getRows('pincodes',array('pincode'=>$pincode2))>0 && $pp=='Delhivery'){
            $show = $this->supportmodel->search('pincodes',array('pincode'=>$pincode2)); 
            if($pname=='Delhivery Dense'){ $status=$show->oda10;}
            else if($pname=='Delhivery Cargo') { $status=$show->oda8;}
            else if($pname=='Delhivery Lite') { $status=$show->oda6;}
            else { $status=$show->oda;}   
            if($status=='ODA'){
                if($oda_charge[0]*$weight>$oda_charge[1]){$oda=$oda_charge[0]*$weight;}
                else{ $oda=$oda_charge[1];}  
            }
            else {$oda=0;}
        }
        else if($this->supportmodel->getRows('oxygen',array('pincode'=>$pincode2,'oda'=>'ODA'))>0 && $pp=='Oxyzen'){
            if($oda_charge[0]*$weight>$oda_charge[1]){$oda=$oda_charge[0]*$weight;}
            else{ $oda=$oda_charge[1];}
        }
        else if($pp=='Vxpress'){
            $arr =[$pincode2,$res];
            $oda=0;
            foreach($arr as $arr){
             if($this->supportmodel->getRows('vxpress_pins',array('pincode'=>$arr,'oda!='=>'No'))>0){
                $ss= $this->supportmodel->search('vxpress_pins',array('pincode'=>$arr));
                if($ss->oda=='ODA A'){ $a=800; $c=3000;}
                else if($ss->oda=='ODA B'){ $a=1000; $c=3500;}
                else if($ss->oda=='ODA C'){ $a=1500; $c=4000;}
                else if($ss->oda=='ODA D'){ $a=2000; $c=4500;}
                $p = $weight*2;
                if($p>$a){$od=$p;}else{$od=$a;}
                if($od>$c){$oda1=$c;}else{$oda1=$od;}
                $oda= $oda + $oda1;
             }
            }
            
        }
        else if($this->supportmodel->getRows('ekart',array('pincode'=>$pincode2,'oda'=>'Yes'))>0 && $pp=='Ekart B2B'){
            if($oda_charge[0]*$weight>$oda_charge[1]){$oda=$oda_charge[0]*$weight;}
            else{ $oda=$oda_charge[1];}
        }
        else if($pp=='Rivigo'){
            if($oda_charge[0]*$weight>$oda_charge[1]){$oda=$oda_charge[0]*$weight;}
            else{ $oda=$oda_charge[1];}                          
        }
        else if($this->supportmodel->getRows('dtdc_pins',array('pincode'=>$pincode2,'oda'=>'Yes'))>0 && $pp=='DTDC B2B'){
            $distance = $this->supportmodel->search_col('dtdc_pins','km',array('pincode'=>$pincode2,'oda'=>'Yes'))->km; 
            $oda = $this->dtdcOda($distance, $weight);                        
        }
        else if($pp=='Gati'){
            $gati = explode(',',implode(',',$res['serviceDtls'][0]));  
            $distance = $gati[4];
            $oda = $this->gatiOda($distance, $weight);
        }
        else{$oda =0; }
        return $oda;
    }
    
    public function gatiOda($distance,$weight){
        $oda=0;
        if($distance>25 && $distance<=100){
            if($weight<=50){ $oda=650;}
            else if($weight>=51 && $weight<=100){$oda=750; }
            else if($weight>=101 && $weight<=250){$oda=1000;}
            else if($weight>=251 && $weight<=500){$oda=1150;}
            else if($weight>=501 && $weight<=1000){$oda=1500;}
            else if($weight>=1001 && $weight<=2000){$oda=1750;}
        }
        else if($distance>=101 && $distance<=150){
            if($weight<=50){ $oda=1000;}
            else if($weight>=51 && $weight<=100){$oda=1250; }
            else if($weight>=101 && $weight<=250){$oda=1500;}
            else if($weight>=251 && $weight<=500){$oda=1750;}
            else if($weight>=501 && $weight<=1000){$oda=2000;}
            else if($weight>=1001 && $weight<=2000){$oda=2500;}
        }
        else if($distance>=151 && $distance<=200){
            if($weight<=50){ $oda=1250;}
            else if($weight>=51 && $weight<=100){$oda=1500; }
            else if($weight>=101 && $weight<=250){$oda=1750;}
            else if($weight>=251 && $weight<=500){$oda=2000;}
            else if($weight>=501 && $weight<=1000){$oda=2250;}
            else if($weight>=1001 && $weight<=2000){$oda=3000;}
        }
        else if($distance>=201 && $distance<=300){
            if($weight<=50){ $oda=1500;}
            else if($weight>=51 && $weight<=100){$oda=1750; }
            else if($weight>=101 && $weight<=250){$oda=2000;}
            else if($weight>=251 && $weight<=500){$oda=2500;}
            else if($weight>=501 && $weight<=1000){$oda=3000;}
            else if($weight>=1001 && $weight<=2000){$oda=3600;}
        }
        else if($distance>300 || $weight>2000){$oda=8000;}
        return $oda;        
    }
    public function dtdcOda($distance,$weight){
        $oda=0;
        if($distance<=75){
            if($weight<=100){ $oda=500;}
            else if($weight>=101 && $weight<=250){$oda=800;}
            else if($weight>=251 && $weight<=500){$oda=1000;}
            else if($weight>=501 && $weight<=1000){$oda=1200;}
            else if($weight>1000){$oda=3*$weight;}
        }
        else if($distance>=76 && $distance<=150){
            if($weight<=100){ $oda=800;}
            else if($weight>=101 && $weight<=250){$oda=1000;}
            else if($weight>=251 && $weight<=500){$oda=1500;}
            else if($weight>=501 && $weight<=1000){$oda=1700;}
            else if($weight>100){$oda=5*$weight;}
        }
        else if($distance>=151 && $distance<=300){
            if($weight<=100){ $oda=1000;}
            else if($weight>=101 && $weight<=250){$oda=1200;}
            else if($weight>=251 && $weight<=500){$oda=2000;}
            else if($weight>=501 && $weight<=1000){$oda=2000;}
            else if($weight>1000){$oda=7*$weight;}
        }       
        else{$oda=7*$weight;}
        return $oda;        
    }
    
    public function suffix($login) {
        $suffix='';
        $buy= $this->supportmodel->search_col('buy_plan','plan',array('login_id'=>$login,'status'=>'Active'));
        if($buy){
            $suffix=$buy->plan;
        }
        $reg= $this->supportmodel->find_col('registration','plan',$login);
        if(!empty($reg->plan)){ $suffix= $reg->plan; }
        return trim($suffix);
    } 
    public function suffix_date($login,$date) {
        $suffix='';
        $date1=date('Y-m-d',strtotime($date));
        $buy= $this->supportmodel->search_col('buy_plan','plan,date,edate',"login_id='".$login."' and '".$date1."' BETWEEN date and edate");
        if($buy){ $suffix= $buy->plan;}
        
        $reg= $this->supportmodel->find_col('registration','plan',$login);
        if(!empty($reg->plan)){ $suffix= $reg->plan; }
        
        return $suffix;
    } 
    
    public function surface_zone($weight,$pincode1,$pincode2){
        $reg= $this->supportmodel->search_col('partner','api',"partner like '%Delhivery%'");
        $apiurl='https://track.delhivery.com/api/kinko/v1/invoice/charges/.json?ss=Delivered&md=S&cgm='.$weight.'&o_pin='.$pincode1.'&d_pin='.$pincode2;
        $accesstoken ='Token '.$reg->api; 
        $output = $this->curl_get($apiurl, $accesstoken);     
        if(isset($output[0]['zone'])){$zone=$output[0]['zone']; } else {$zone ='';}
        return $zone;  
    }
    public function b2c_con($weight1,$dtdc) {  
        $bcondition = ' and partner NOT LIKE "%Ekart 10Kg%" ';
        if($weight1<1){$bcondition.=' and kg between 0.1 and 1';}
        else if($weight1>.4 && $weight1<4){$bcondition.=' and kg between 0.5 and 2';}
        else if($weight1>3 && $weight1<=6){$bcondition.=' and kg between 1 and 5';}
        else if($weight1>6 && $weight1<=20 ){$bcondition.=' and kg between 5 and 20';} 
        else if($weight1>20 ){$bcondition.=' and kg between 24 and 60';} 
        
        if($dtdc=='Yes' && $weight1<40){$bcondition.= ' or (partner LIKE "%DTDC%" and api!="")';}
        else { $bcondition.= ' and partner NOT LIKE "%DTDC%"';}     
        return $bcondition;
    }
    
    public function b2c_active($partner,$pincode1,$pincode2,$mode,$invoice_value,$cod_amount) {
        $active=1;
        if(strpos($partner, 'Amazon')!==false){
            $anum = $this->supportmodel->getRows('amazon',array('pincode'=>$pincode2));
            if($anum==0 || $invoice_value>50000 || $cod_amount>30000){$active=0;}
        }            
        else if(strpos($partner, 'Xpressbees')!==false){
            $res = $this->supportmodel->getRows('xpress_pin',array('pincode'=>$pincode1,'fm'=>'Yes'));
            $res1 = $this->supportmodel->getRows('xpress_pin',array('pincode'=>$pincode2,'lm'=>'Yes'));
            if($res && $res1){$active=1;} else {$active=0;}
        } 
        else if(strpos($partner, 'Ekart')!==false){
            if($partner=='Ekart 10Kg'){
                $res = $this->supportmodel->getRows('ekart10',array('pincode'=>$pincode1,'fm'=>'Yes'));
                $res1 = $this->supportmodel->getRows('ekart10',array('pincode'=>$pincode2,'lm'=>'Yes'));           
            }
            else {
              $res = $this->supportmodel->getRows('ekartb2c',array('pincode'=>$pincode1,'pickup'=>'Yes'));
              $res1 = $this->supportmodel->getRows('ekartb2c',array('pincode'=>$pincode2,'delivery'=>'Yes'));
            }
            if($res && $res1){$active=1;} else {$active=0;}
        }
         else if(strpos($partner, 'Bluedart')!==false){          
              $res = $this->supportmodel->getRows('bluedart_b2c',array('pincode'=>$pincode1,'fm'=>'Yes'));
              $res1 = $this->supportmodel->getRows('bluedart_b2c',array('pincode'=>$pincode2,'lm'=>'Yes'));
            
            if($res && $res1){$active=1;} else {$active=0;}
        }
        else if(strpos($partner, 'DTDC')!==false){
              $res = $this->supportmodel->getRows('dtdc_pins',array('pincode'=>$pincode1,'fm'=>'Yes'));
              $res1 = $this->supportmodel->getRows('dtdc_pins',array('pincode'=>$pincode2,'lm'=>'Yes'));
            if($res && $res1){$active=1;} else {$active=0;}   
        }
        else if(strpos($partner, 'Ecom')!==false){
              $ecom = $this->supportmodel->search_col('ecom','city',array('pincode' => $pincode2));
              if(!empty($ecom)){ $active=1;} else {$active=0;}
        }
        else if(strpos($partner, 'Shree Maruti')!==false){
            $url = 'https://apis.delcaper.com/fulfillment/public/seller/order/check-ecomm-order-serviceability'; 
            $data =array('fromPincode' =>(int)$pincode2,'toPincode' => (int)$pincode2,'isCodOrder' =>true,'deliveryMode'=>'SURFACE');
            $data_json = json_encode($data);  
            $output = $this->curl_post($url, '', $data_json);   
            if($output['status']==200 && $output['data']['serviceability']){$active=1;}
            else {$active=0;}
        }
        else if(strpos($partner, 'Shadowfax')!==false){
            $reg= $this->supportmodel->search_col('partner','api',"partner like '%Shadowfax%'");
            $url = 'https://dale.shadowfax.in/api/v1/clients/serviceability/?service=customer_delivery&pincodes='.$pincode2; 
            $htoken = 'Authorization: Token '.$reg->api; 
            $output = $this->curl_get($url, $htoken,'');   
            if(sizeof($output)>0){ $active=1;}
            else {$active=0;}
        }
        else if(strpos($partner, 'India Post')!==false){
            $url = 'https://api.cept.gov.in/CommonFacilityMaster/api/values/Fetch_Facility';
            $data = array('Input_Pincode'=>$pincode2);
            $data_json = json_encode($data);  
            $output = $this->curl_post($url, '',$data_json); 
            $array = json_decode(($output), true);
            if($array[0]['Validation Status']=='Valid Pincode'){$active=1;}else {$active=0;}
        }
        else {
            $reg= $this->supportmodel->search_col('partner','api',"partner like '%Delhivery%'");
             $key = $reg->api;  
             $url = 'https://track.delhivery.com/c/api/pin-codes/json/?token='.$key.'&filter_codes='.$pincode2;
             $res = file_get_contents($url);
             $characters = json_decode($res); 
            if(!empty($characters->delivery_codes)){$active=1;}
            else {$active=0;}
        }
         return $active;
    } 
    public function discrepancy($condition='') {
        if(empty($condition)){ 
            $order_date2 = date('Y-m-d',strtotime("+1 days")); $order_date1 = date('Y-m-d',strtotime("-30 days")); 
            $condition= "login_id= '".$this->session->userdata('login_id')."'  and date between  '".$order_date1."' and '".$order_date2."'"; 
        }       
        $res = $this->supportmodel->select_rows('weight_recon','charged_weight,weight,awb,wallet,previous','Desc',$condition);
        $total = $acc=$accept=0;
        foreach ($res as $res){
          if(empty($res->wallet)){ $w = $res->charged_weight/1000 -$res->weight/1000; }
          else{
              $num = $this->supportmodel->getRows('b2b_billing',"lr like '%".$res->awb."%'");
              $num1 = $this->supportmodel->getRows('b2b_invoice',"lr like '%".$res->awb."%'");
              $order = $this->supportmodel->search_col('order_waybills','cweight',"lrnum ='".$res->awb."'");  
              if($num>0 || $num1>0){ $acc = $res->charged_weight - $order->cweight;} 
              if(!empty($res->previous)){
                  $pp= explode('Weight :',$res->previous);
                  $p = $pp[1];
                  if(!empty($p)){
                      if(sizeof($pp)==2){$pre= str_replace(')','',$p); }
                      else { $pre = explode(')',$p)[0];}
                     if(is_numeric($pre)){
                      $w = trim($pre)- $res->weight;                      
                     $acc = $pre - $res->charged_weight;
                     } else { echo $p;}
                  }
                  else {  $w = $res->charged_weight -$res->weight;  }
              }
              else {  $w = $res->charged_weight -$res->weight;   }
              $accept = $accept +$acc;
          }
          $total = $total + $w;
        }
        $show['total']= round($total,2);
        $show['acc']= round($accept,2);
        $show['reject']= round(($total-$accept),2);
        return $show;
    }
     public function order_info($awb,$wallet){
        if(empty($wallet)){ 
                $res=$this->supportmodel->search_col('b2c_waybills','ship_with,products_desc,quantity,id,date,order_id,status,payment_mode,topay,ftopay,count,width,height,length,total_amount',array('waybill'=>$awb));
                $s= $this->supportmodel->search_col('partner','divisor,partner',array('id'=>$res->ship_with));
                $result['panel']= $s->partner;  $result['part']='orderb2c'; $result['unit']='gms';
                $result['name']=$res->products_desc;$result['qty']=$res->quantity;
                $result['id']=$res->id; $result['date']=$res->date;$result['order_id']=$res->order_id;
                $result['order_total']=$res->total_amount; $result['status']=$res->status;
                $result['divisor']=$s->divisor/1000;  
                 $mode = $res->payment_mode;
            }
            else {
                $res=$this->supportmodel->search_col('order_waybills','panel,description,qty,id,date,order_id,awb_status,d_mode,topay,ftopay,count,width,height,length,n_value',array('lrnum'=>$awb)); 
                if($res){
                $result['panel']=$res->panel; $result['part']='order';$result['unit']='kg';
                $result['name']=$res->description;$result['qty']=$res->qty;
                $result['id']=$res->id; $result['date']=$res->date;$result['order_id']=$res->order_id;
                $n_value = explode(',',$res->n_value);
                $total=0;
                foreach ($n_value as $n_value){$total=$total+$n_value;}
                $result['order_total'] = $total; $result['status']=$res->awb_status;
                $div = $this->divisor($res->panel,$this->session->userdata('login_id'));
                $divisor =  $div->divisor;
                $result['divisor']= $divisor;  
                $mode = $res->d_mode;  }
            }
            $result['count']=$res->count; $result['width']=$res->width;$result['height']=$res->height; $result['length']=$res->length; 
            $result['id']=$res->id; 
            $result['date']=$res->date;$result['order_id']=$res->order_id;
            if($res->topay=='Yes'){$result['mode']='To-Pay';}
            else if($res->ftopay=='Yes'){$result['mode']='Franchise ToPay';}
            else if($mode=='CoD'){$result['mode']='COD';}
            else {$result['mode']=$mode;}
            return $result;
    }
    
    public function curl_post($url,$accesstoken,$data_json,$htoken='',$htoken1='') {
        $header = array();
        $header[] = 'Content-type: application/json';
        $header[] = 'Accept: application/json';
        if(!empty($accesstoken)){ $header[] = 'Authorization:'.$accesstoken; }
        if(!empty($htoken)){ $header[] = $htoken; }  
        if(!empty($htoken1)){ $header[] = $htoken1; }  
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS,$data_json);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response  = curl_exec($ch);
        return  json_decode( preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $response), true );         
    }
    
    
    public function curl_put($url,$accesstoken,$data_json,$htoken='') {
        $header = array();
        $header[] = 'Content-type: application/json';
        $header[] = 'Accept: application/json';
        if(!empty($accesstoken)){ $header[] = 'Authorization:'.$accesstoken; }
        if(!empty($htoken)){ $header[] = $htoken; }  
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'PUT',
            CURLOPT_POSTFIELDS =>$data_json,
            CURLOPT_HTTPHEADER => $header,));
           $response = curl_exec($curl);           
        return  json_decode( preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $response), true );         
    }
   
    public function curl_get($url,$accesstoken,$htoken='') {
        $header = array();
        $header[] = 'Content-type: application/json';
        $header[] = 'Accept: application/json';
        if(!empty($accesstoken)){ $header[] = 'Authorization: '.$accesstoken; }
        if(!empty($htoken)){ $header[] = $htoken; }  
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_POST, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response  = curl_exec($ch);
        $output = json_decode( preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $response), true );  
        return $output; 
    }
    
     public function ecom_post($url,$data_json) {
        $header = array();
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_POST, 1); 
        curl_setopt($ch, CURLOPT_POSTFIELDS,$data_json);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response  = curl_exec($ch);
        return  json_decode( preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $response), true );         
    }

    public function rivigo_post($url,$data_json) {
        $rivigo =$this->supportmodel->search_col('b2b-partner','jwt,apikey',array('title'=>'Rivigo'));   
        $header = array();
        $header[] = 'Content-type: application/json';
        $header[] = 'Accept: application/json';
        $header[] = 'Authorization: Bearer'.$rivigo->jwt; 
        $header[] = 'appUuid: '.$rivigo->apikey; 
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS,$data_json);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response  = curl_exec($ch);
        return  json_decode( preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $response), true );         
    }
    public function amazon_post($uri,$data,$method,$t='') {
         $reg= $this->supportmodel->search_col('partner','api,client',"partner like '%Amazon%'");
        $host = "sellingpartnerapi-eu.amazon.com";
        if(empty($t)){$requestUrl ='https://'.$host.$uri; }
        else {$requestUrl ='https://'.$host.$uri.'?'.$t; }
        $aws =$this->supportmodel->search('xprestoken',array('title'=>'Amazon'));       
        $accessKey          = $reg->client;
        $secretKey          = $reg->api;
        $region             = "eu-west-1";
        $service            = "execute-api";
        $terminationString  = 'aws4_request';
        $algorithm      = 'AWS4-HMAC-SHA256';
        $phpAlgorithm       = 'sha256';
        $canonicalURI       = $uri;
        $canonicalQueryString   = $t;
        $signedHeaders      = 'content-type;host;x-amz-date';
        $currentDateTime = new DateTime('UTC');
        $reqDate = $currentDateTime->format('Ymd');
        $reqDateTime = $currentDateTime->format('Ymd\THis\Z');
        $httpRequestMethod=$method;
         
	// Create signing key
	$kSecret = $secretKey;
	$kDate = hash_hmac($phpAlgorithm, $reqDate, 'AWS4' . $kSecret, true);
	$kRegion = hash_hmac($phpAlgorithm, $region, $kDate, true);
	$kService = hash_hmac($phpAlgorithm, $service, $kRegion, true);
	$kSigning = hash_hmac($phpAlgorithm, $terminationString, $kService, true);

	// Create canonical headers
	$canonicalHeaders = array();
	$canonicalHeaders[] = 'content-type:application/json';
	$canonicalHeaders[] = 'host:' . $host;
	$canonicalHeaders[] = 'x-amz-date:' . $reqDateTime;
	$canonicalHeadersStr = implode("\n", $canonicalHeaders);

	// Create request payload
	$requestHasedPayload =  hash($phpAlgorithm, $data);

	// Create canonical request
	$canonicalRequest = array();
	$canonicalRequest[] = $httpRequestMethod;
	$canonicalRequest[] = $canonicalURI;
	$canonicalRequest[] = $canonicalQueryString;
	$canonicalRequest[] = $canonicalHeadersStr . "\n";
	$canonicalRequest[] = $signedHeaders;
	$canonicalRequest[] = $requestHasedPayload;
	$requestCanonicalRequest = implode("\n", $canonicalRequest);
	$requestHasedCanonicalRequest = hash($phpAlgorithm, utf8_encode($requestCanonicalRequest));
        
	// Create scope
	$credentialScope = array();
	$credentialScope[] = $reqDate;
	$credentialScope[] = $region;
	$credentialScope[] = $service;
	$credentialScope[] = $terminationString;
	$credentialScopeStr = implode('/', $credentialScope);

	// Create string to signing
	$stringToSign = array();
	$stringToSign[] = $algorithm;
	$stringToSign[] = $reqDateTime;
	$stringToSign[] = $credentialScopeStr;
	$stringToSign[] = $requestHasedCanonicalRequest;
	$stringToSignStr = implode("\n", $stringToSign);
        
	// Create signature
	$signature = hash_hmac($phpAlgorithm, $stringToSignStr, $kSigning);

	// Create authorization header
	$authorizationHeader = array();
	$authorizationHeader[] = 'Credential=' . $accessKey . '/' . $credentialScopeStr;
	$authorizationHeader[] = 'SignedHeaders=' . $signedHeaders;
	$authorizationHeader[] = 'Signature=' . ($signature);
	$authorizationHeaderStr = $algorithm . ' ' . implode(', ', $authorizationHeader);
 
        // Request headers
        $headers = array();
        $headers[] = 'authorization:'.$authorizationHeaderStr;
        if(!empty($data)){  $headers[] = 'content-length:'.strlen($data);}
        $headers[] = 'content-type: application/json';
        $headers[] = 'x-amz-date: ' . $reqDateTime;
        $headers[] = 'host: ' . $host;
        $headers[] = 'x-amz-access-token: '.$aws->token;
       // print_r($headers);   
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL,$requestUrl);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        if(empty($data) && !empty($t)){
            curl_setopt($ch, CURLOPT_POST, 0);
        }
        else if(empty($data) && empty($t)){
            curl_setopt($ch,CURLOPT_CUSTOMREQUEST, 'PUT');
        }
        else{
         curl_setopt($ch, CURLOPT_POST, 1);
         curl_setopt($ch, CURLOPT_POSTFIELDS,$data);
        } 
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);       
        $response  = curl_exec($ch);       
        return  json_decode( preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $response), true );         
    }
}