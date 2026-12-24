<?php include("Apic.php");   
    use Restserver\Libraries\REST_Controller;
    
    class Warehouse extends Apic{
    function __construct() {
        parent::__construct();  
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
            $post['nickname']= $response->warehouse;
            $access = $this->supportmodel->search('token_key',array('key'=>$key));
            if(!empty($access)){
                $level = $access->level;
                $post['login_id']= $access->login_id;
                $apiurl = 'https://track.delhivery.com/api/backend/clientwarehouse/create/';
                $data = array(
                     'phone'=> $post['phone'],
                     'city'=> $post['city'],
                     'name'=> $post['nickname'],
                     'pin'=> $post['pincode'],
                     'address'=> $post['address'],
                     'country'=> 'India',
                     'email'=> $response->email,
                     'registered_name'=> $post['nickname'],
                     'return_address'=> $post['address'],
                     'return_pin'=> $post['pincode'],
                     'return_city'=> $post['city'],
                     'return_state'=> $post['state'],
                     'return_country'=> 'India'); 
                if($level==0){
                    $this->response(['status' => TRUE,'message' => 'Successfully Added Warehouse.','data' => $data], REST_Controller::HTTP_OK); 
                }
                else {                          
                    $data_json = json_encode($data);                
                    $cond = "title IN ('Delhivery Dense','Delhivery Cargo','Delhivery Lite')";
                    $api = $this->supportmodel->select_rows('b2b-partner','jwt','ASC',$cond);    
               
                    foreach ($api as $api){
                        $token = $api->jwt;
                        $accesstoken = 'Bearer '.$token;  
                        $output = $this->curlpost($apiurl,$accesstoken,$data_json);
                    }
                      $condition = "api!='' and partner like '%DELHIVERY%'";
                      $key = $this->supportmodel->select_rows('partner','api','ASC',$condition); 
                      foreach ($key as $key){
                          $accesstoken ='Token '.$key->api;  
                          $output = $this->curlpost($apiurl,$accesstoken,$data_json);
                      }
                    if($output['success']==true){
                        $num =  $this->supportmodel->getRows('pickup',array('login_id'=>$access->login_id,'nickname'=>$post['nickname'])); 
                        if($num==0){ $this->supportmodel->insert('pickup',$post); } 
                        $this->response(['status' => TRUE,'message' => 'Successfully Added Warehouse.','data' => $output], REST_Controller::HTTP_OK); 
                    }
                    else{   $this->response(['status' => FALSE,'message' => 'Failed To Add Warehouse.','data' => $output], REST_Controller::HTTP_OK); }
                }
            }
            else { $this->response(['status' => FALSE,'message' =>"Provide key is not valid."], REST_Controller::HTTP_OK);}
        }
        else {
                if(empty($response->key)){$field='API Key';}
                else if(empty($response->warehouse)){$field='Pickup Point Name';}
                else if(empty($response->name)){$field='Name';}
                else if(empty($response->phone)){$field='Contact No';}
                else if(empty($response->email)){$field='Email Id';}
                else if(empty($response->pincode)){$field='Pincode';}
                else if(empty($response->city)){$field='City';}
                else if(empty($response->state)){$field='State';}
                else if(empty($response->address)){$field='Address';}
                $this->response(['status' => FALSE,'message' => $field." is Mandatory."], REST_Controller::HTTP_OK);
        }
    }
    
    public function point_post(){  
        $inputJSON = file_get_contents('php://input');
        $response = json_decode($inputJSON);
        if(!empty($response->key)){   $key = $response->key;
           $access = $this->supportmodel->search('token_key',array('key'=>$key));
           if(!empty($access)){
               $data["info"] = [];
               if($access->level==0){
                 $item = array(
                     "warehouse"    => 'pickup point',
                     "name" => 'Nitin',
                    "phone"  => '9876543211',
                    "address" => 'pickup address',
                    "pincode"   => '110033',
                    "city"  => 'Delhi',
                    "state"    => 'Delhi'
		          );            
                 array_push($data["info"], $item);   
                 $this->response(['status' => TRUE,'data' => $data], REST_Controller::HTTP_OK); 
              }
              else { 
                 $condition = "login_id='". $access->login_id."' and status='On' and gati is NUll";
                 $order = $this->supportmodel->show_condition('pickup','DESC',$condition); 
                 foreach ($order as $view){
                    $item = array(
                        "warehouse"    => $view->nickname,
                        "name" => $view->name,
                    "phone"  => $view->phone,
                    "address" => $view->address,
                    "pincode"   => $view->pincode,
                    "city"  => $view->city,
                    "state"    => $view->state
		           );            
                    array_push($data["info"], $item);  
                }
                $this->response(['status' => TRUE,'data' => $data], REST_Controller::HTTP_OK);  
              }
           }
           else { $this->response(['status' => FALSE,'message' => "Provide key is not valid."], REST_Controller::HTTP_OK);}
        }
        else {  $this->response(['status' => FALSE,'message' => "API Key is mandatory."], REST_Controller::HTTP_OK);}
    }    
  }