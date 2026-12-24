<?php  
require APPPATH . '/libraries/REST_Controller.php';
   use Restserver\Libraries\REST_Controller;
   class Apic extends REST_Controller{
    function __construct() {
        header('Access-Control-Allow-Origin: *');
        header("Access-Control-Allow-Methods:  GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method,Access-Control-Request-Headers, Authorization");
        header('Content-Type: application/json');
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method == "OPTIONS") {
            header('Access-Control-Allow-Origin: *');
            header("Access-Control-Allow-Headers: *");
            header("HTTP/1.1 200 OK");
            die();
        }
        
        parent::__construct();  
        $this->load->model('admin/supportmodel');  
        $this->load->model('usermodel');  
        $this->shadowurl = 'https://dale.shadowfax.in/api/';
        $this->gatiurl = 'https://justi.gati.com/webservices/';     
        $this->wconfig = $this->supportmodel->find('config',1); 
    }
     public function state_get($zip=0) {
         if(!empty($zip)){ 
             $params= $this->getState($zip);
              $this->response(['status' => TRUE,'data'=>$params], REST_Controller::HTTP_OK);
         }
         else { $this->response(['status' => FALSE,'message' =>"Pincode is Mandatory."], REST_Controller::HTTP_OK);}
     }
    
    public function getState($zip) {
       $res =$this->supportmodel->search_col('pincodes','city,state',array('pincode'=>$zip));
       $state_code= $state=$city='';
       if($res) { $state_code= $state= $res->state; $city = $res->city;}
       else {
        $url = "https://maps.googleapis.com/maps/api/geocode/json?address=".$zip."&sensor=true&key=".$this->wconfig->gmap;
        $address_info = file_get_contents($url);
        $json = json_decode($address_info);      
        if(count($json->results) > 0) { 
         $arrComponents = $json->results[0]->address_components;
         foreach($arrComponents as $index=>$component) {
           $type = $component->types[0];             
           if($city == "" && $type=="locality") { $city = trim($component->long_name);   }
           if($state == "" && $type=="administrative_area_level_1") { $state = trim($component->long_name); $state_code =trim($component->short_name);}
           if($zip=='121003'){$state='Haryana'; $city='Faridabad';}
           else if($zip=='362001'){$state='Gujarat'; $city='Junagadh';}
           else if($zip=='160029'){$state='Chandigarh'; $city='Chandigarh';}
           else if($zip=='141011'){$state='Punjab'; $city='Ludhiana';}
           else if($zip=='600115'){$state='Tamil Nadu'; $city='Kanchipuram';}
           else if($zip=='600029'){$state='Tamil Nadu'; $city='Chennai';}
           else if($zip=='600031'){$state='Tamil Nadu'; $city='Chennai';}
           else if($zip=='396195' || $zip=='396105'){ $state='Gujarat'; $city='Vapi';}
           else if ($zip=='440028' || $zip=='440029') { $state='Maharashtra'; $city='Nagpur';}
           if($state!= "" && $city!="") { break;}
         }
        }
        if (strlen($city) != strlen(utf8_decode($city)) || strlen($state) != strlen(utf8_decode($state))) { $state='';}
          if(empty($state) || substr($zip,0,2)=='70' || substr($zip,0,2)=='39'){
            if($this->supportmodel->getRows('state_code',array('code'=>$zip))){ 
                $state =$this->supportmodel->search_col('state_code','state',array('code'=>$zip))->state;
            }
            else if($this->supportmodel->getRows('state_code',array('code'=>substr($zip,0,2)))){
                $state =$this->supportmodel->search_col('state_code','state',array('code'=>substr($zip,0,2)))->state;
            }
            else if($this->supportmodel->getRows('state_code',array('code'=>substr($zip,0,3)))){ 
                $state =$this->supportmodel->search_col('state_code','state',array('code'=>substr($zip,0,3)))->state;
            }            
        } 
       }
       return array('city'=>$city,'state'=>$state,'state_code'=>$state_code);
    }
    
   
    public function surface_zone($weight,$pincode1,$pincode2){
         $reg= $this->supportmodel->search_col('partner','api',"partner like '%Delhivery%'");
       $apiurl='https://track.delhivery.com/api/kinko/v1/invoice/charges/.json?ss=Delivered&md=S&cgm='.$weight.'&o_pin='.$pincode1.'&d_pin='.$pincode2;
       $accesstoken ='Token '.$reg->api; 
       $output = $this->curlget($apiurl, $accesstoken);     
       if(isset($output[0]['zone'])){$zone=$output[0]['zone']; } else {$zone ='';}
        return $zone;  
    }
   
    public function curlget($url,$accesstoken,$htoken='') {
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
    
        public function rivigopost($url,$data_json) {
           $rivigo =$this->supportmodel->search_col('b2b-partner','jwt',array('title'=>'Rivigo'));   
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
        
        public function curlpost($url,$accesstoken,$data_json,$htoken='',$htoken1='') {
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
        public function curlpost1($url,$accesstoken,$data_json,$htoken='',$htoken1='') {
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
  
       
        public function amazonpost($uri,$data,$method,$t='') {
            $reg= $this->supportmodel->search_col('partner','api,client',"partner like '%Amazon%'");
            $aws =$this->supportmodel->search('xprestoken',array('title'=>'Amazon')); 
            $host = "sellingpartnerapi-eu.amazon.com";
            if(empty($t)){$requestUrl ='https://'.$host.$uri; }
            else {$requestUrl ='https://'.$host.$uri.'?'.$t; }
             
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
           if(empty($data) && !empty($t)){ curl_setopt($ch, CURLOPT_POST, 0);}
           else if(empty($data) && empty($t)){ curl_setopt($ch,CURLOPT_CUSTOMREQUEST, 'PUT');}
           else{ curl_setopt($ch, CURLOPT_POST, 1); curl_setopt($ch, CURLOPT_POSTFIELDS,$data);} 
           curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);       
           $response  = curl_exec($ch);       
           return  json_decode( preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $response), true );         
        }
    
        public function ecompost($url,$data_json) {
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
        public function curlput($url,$accesstoken,$data_json,$htoken='') {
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
  }