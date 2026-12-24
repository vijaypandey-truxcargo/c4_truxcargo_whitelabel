<?php  
     include("Apic.php");   
    use Restserver\Libraries\REST_Controller;
class B2cwarehouse extends Apic{
    function __construct() {
        parent::__construct();  
         $this->load->model('admin/supportmodel');  
    }
    public function index_post(){  
       $inputJSON = file_get_contents('php://input');
       $response = json_decode( $inputJSON );
       if(!empty($response->key) && !empty($response->pincode) && !empty($response->city) && !empty($response->state)  && !empty($response->address) && !empty($response->name)&& !empty($response->phone) && !empty($response->email) && !empty($response->warehouse)){   
        $key = $response->key;
        $post['pincode'] = $response->pincode;
        $post['city'] = $response->city;
        $post['state']= $response->state;
        $post['address']= $response->address;
        $post['name']= $response->name;
        $post['phone']= $response->phone;
        $email= $response->email;
        $post['nickname']= $response->warehouse;
         
        $access = $this->supportmodel->search('token_key',array('key'=>$key));
        if(!empty($access)){
          $level = $access->level;
          $post['login_id']= $access->login_id;
          $data = array('phone'=> $post['phone'],
                     'city'=> $post['city'],
                     'name'=> $post['nickname'],
                     'pin'=> $post['pincode'],
                     'address'=> $post['address'],
                     'country'=> 'India',
                      'email'=> $email,
                      'registered_name'=> $post['nickname'],
                     'return_address'=> $post['address'],
                     'return_pin'=> $post['pincode'],
                     'return_city'=> $post['city'],
                     'return_state'=> $post['state'],
                     'return_country'=> 'India');    
           if($level==0){                 
            $this->response(['status' => TRUE,'message' => 'Successfully Add Warehouse.','data' => $data], REST_Controller::HTTP_OK); 
           }
           else {
           $apiurl = 'https://track.delhivery.com/api/backend/clientwarehouse/create/';
           $condition = "api!='' and partner like '%Delhivery%'";
           $key = $this->supportmodel->select_rows('partner','api','ASC',$condition); 
           $data_json = json_encode($data);
           
           foreach ($key as $key){
                $k = $key->api;
                $accesstoken1 ='Token '.$k; 
                $output = $this->curlpost($apiurl,$accesstoken1,$data_json);
            } 
            if((array_key_exists("success",$output) && $output['success']==true) || $b2b['success']){
                $num =  $this->supportmodel->getRows('pickup',array('login_id'=>$access->login_id,'nickname'=>$post['nickname'])); 
                if($num==0){ $this->supportmodel->insert('pickup',$post); } 
                $this->response(['status' => TRUE,'message' => 'Successfully Add Warehouse.','data' => $output], REST_Controller::HTTP_OK); 
            }
            else{ 
                $msg= $output['error'][0];
                $this->response(['status' => FALSE,'message' => $msg], REST_Controller::HTTP_OK);
            }
        } 
        }
        else { $this->response(['status' => FALSE,'message' => "Provide key is not valid."], REST_Controller::HTTP_OK);}
      }
       else {  $this->response(['status' => FALSE,'message' => "Provide complete Warehouse info to add."], REST_Controller::HTTP_OK);}
    }    
  }