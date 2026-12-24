<?php  
   include("Apic.php"); 
  require_once(APPPATH."controllers/Common1.php");
   use Restserver\Libraries\REST_Controller;
   class shopify extends Common1{
     function __construct() {
        parent::__construct(); 
     } 
    
    public function store_post() {
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );
        if(!empty($response->store_id) && !empty($response->token) && !empty($response->domain) && !empty($response->store_name) && !empty($response->email) && !empty($response->primary_domain)) {
           $num = $this->supportmodel->getRows('shopify',array('store_id'=>$response->store_id)); 
           
           if($num==0){
                $this->supportmodel->insert('shopify',array('store_id'=>$response->store_id,'token'=>$response->token,'domain'=>$response->domain,
               'store_name'=>$response->store_name,'email'=>$response->email,'primary_domain'=>$response->primary_domain)); 
               $this->response(['status' => TRUE,'message' => 'Successful Added'], REST_Controller::HTTP_OK);
           }
           else{ $this->response(['status' => FALSE,'message' => "Already exists StoreId"], REST_Controller::HTTP_OK);}
        }
        else {  
           if(empty($response->store_id)){$field='Store Id';}
           else if(empty($response->domain)){$field='Domain';}
           else if(empty($response->token)){$field='Token';}
           else if(empty($response->store_name)){$field='Store Name';}
           else if(empty($response->email)){$field='Email';}
           else if(empty($response->primary_domain)){$field='Primary Domain';}
           $this->response(['status' => FALSE,'message' => $field." is Mandatory."], REST_Controller::HTTP_OK);
        }
    }
 }