<?php  
require APPPATH . '/libraries/REST_Controller.php';
   use Restserver\Libraries\REST_Controller;
class Eod extends REST_Controller{
    function __construct() {
        parent::__construct();  
    }
    public function index_post(){  
        $inputJSON = file_get_contents('php://input');
        $response = json_decode( $inputJSON );
        if(!empty($response->wbn) && !empty($response->orderId) && !empty($response->doc)){   
          $post['wbn'] = $response->wbn;
          $post['orderId'] = $response->orderId;
          $post['doc'] = $response->doc;
          $num = $this->supportmodel->getRows('eod',array('wbn'=>$post['wbn']));
          if($num==0){$this->supportmodel->insert('eod',$post);}
          else{$this->supportmodel->update_condition('eod',$post,array('wbn'=>$post['wbn']));}
        
           $this->response(['status' => TRUE,'message' => " Updated Successfully"], REST_Controller::HTTP_OK);
        }
        else{
            if(empty($response->wbn)){$field='wbn';}
            else if(empty($response->orderId)){$field='orderId';}
            else if(empty($response->doc)){$field='doc';}
            $this->response(['status' => FALSE,'message' => $field." is Mandatory."], REST_Controller::HTTP_OK);
        }
    }
}