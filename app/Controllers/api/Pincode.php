<?php  
require APPPATH . '/libraries/REST_Controller.php';
   use Restserver\Libraries\REST_Controller;
class Pincode extends REST_Controller{
    function __construct() {
        parent::__construct();  
         $this->load->model('admin/supportmodel');  
     }
    public function index_get($pincode){  
        if(!empty($pincode)){
         $pin = $this->supportmodel->search('pincodes',array('pincode'=>$pincode));
         if(!empty($pin)){
           if($pin->oda=='ODA'){$oda='True';}else{$oda='False';}
           $data = array(
                "pincode"    => $pin->pincode,
                "city"    => $pin->city,
                "center"    => $pin->state,
                "serviceability"    => $pin->status,
                "oda"    => $oda
           );
            $this->response(['status' => TRUE,'data' => $data], REST_Controller::HTTP_OK);  
         }        
         else {  $this->response(['status' => FALSE,'message' =>"This Pincode is not serviceable"], REST_Controller::HTTP_BAD_REQUEST);}
        }
         else {  $this->response(['status' => FALSE,'message' =>"Provide valid pincode."], REST_Controller::HTTP_BAD_REQUEST);}
    }
    
   }