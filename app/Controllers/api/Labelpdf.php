<?php  
require APPPATH . '/libraries/REST_Controller.php';
   use Restserver\Libraries\REST_Controller;
class Labelpdf extends REST_Controller{
    function __construct() {
        parent::__construct();  
         $this->load->model('admin/supportmodel');  
         $this->load->model('usermodel');   
         
    }
     public function label_post(){  
        $inputJSON = file_get_contents('php://input');
         $response = json_decode($inputJSON );
         $array = (array) $response;
        //  print_r($array);
          $keys = array_keys($array);
            $array[$keys[0]];
      $this->supportmodel->insert('label',array('lrnum'=>'33','pic'=>$array[$keys[0]]));
          
    }
    
     
  }