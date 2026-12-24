<?php include("Secure.php");
class Kyc extends Secure{
    function __construct() {
        parent::__construct();   
        $this->accesstoken= $this->wconfig->kyc;
    }
     
    public function index(){
        $this->upper('KYC');
        $this->load->view('kyc');  
        $this->load->view('footer');  
    }
    public function aadhar_check() {
        $aadhar = $this->input->post('aadhar');        
        echo $this->supportmodel->getRows('registration',array('aadhar'=>$aadhar));        
    }
    
    public function aadhar() {
        $aadhar = $this->input->post('aadhar'); 
        $num =$this->supportmodel->getRows('registration',array('aadhar'=>$aadhar));
        if($num==0){
            $url ='https://kyc-api.surepass.io/api/v1/aadhaar-v2/generate-otp';
            $data = array('id_number' => $aadhar );
            $data_json= json_encode($data);
            $output= $this->curl_post($url,$this->accesstoken,$data_json);
            if($output['success']){
                $client_id = $output['data']['client_id'];
                $this->session->set_userdata('client_id',$client_id);
                echo 1;
            }
            else { echo 2;}
        }
        else { echo 0; }        
    }
    
    public function aadhar_otp() { 
        $aadhar = $this->input->post('aadhar'); 
        $otp = $this->input->post('otp'); 
        $client_id = $this->session->userdata('client_id');
         
        $url ='https://kyc-api.surepass.io/api/v1/aadhaar-v2/submit-otp';
        $data = array('client_id' => $client_id,'otp' =>$otp);
        $data_json= json_encode($data);
        $output= $this->curl_post($url,$this->accesstoken,$data_json);
        if($output['success']){
           $this->session->unset_userdata('client_id'); 
            $full_name = explode(' ',$output['data']['full_name']);
           
           $post['aadhar'] =$aadhar;
           $post['first'] = $full_name[0];
           $post['last'] = str_replace($full_name[0],'',$output['data']['full_name']);
           $post['state'] = $output['data']['address']['state'];
           $post['city'] = $output['data']['address']['dist'];
           $post['address'] = $output['data']['address']['loc'];
           $post['pincode'] = $output['data']['zip'];
           $this->supportmodel->update('registration',$post,$this->session->userdata('login_id'));
           $name = '<div class="col-lg-12">
                 <table class="table">
                   <tr><td> <b>Name :</b></td> <td>'.$output['data']['full_name'].'</td></tr>
                   <tr><td><b>Address :</</b></td>'.$post['address'].'<br>'.$post['city'].' '.$post['state'].' <td></td></tr>
                 </table>
               </div>';
           $res = array('num' => 1,'name' => $name);
           echo json_encode($res);
        }
        else { $res = array('num' => 0); echo json_encode($res);}
    }
    
    public function gst() {
        $gst = $this->input->post('gst'); 
        $num =$this->supportmodel->getRows('registration',array('gst'=>$gst));
        if($num==0){
           $url ='https://kyc-api.surepass.io/api/v1/corporate/gstin';
           $data = array('id_number' => $gst,'filing_status_get'=>true);
           $data_json= json_encode($data);
           $output= $this->curl_post($url,$this->accesstoken,$data_json);
            if($output['success']){
              if($output['data']['gstin_status']=='Active'){
                $ss = explode(',',$output['data']['state_jurisdiction']);
                $aa = explode(',',$output['data']['address']);
                $size = sizeof($aa);
                 $post['gst'] =$gst;
                 $post['company'] = $output['data']['business_name'];
                 $post['state'] = trim(explode('-',$ss[0])[1]); 
               if(strpos(trim(explode('-',$ss[1])[1]), 'Zone')===false){   $post['city'] = trim(explode('-',$ss[1])[1]); }
                 $post['address'] = $output['data']['address'];
                 $post['pincode'] = trim($aa[$size-1]);
                 $post['kyc']=1;
                 $code= $output['data']['nature_of_core_business_activity_code'];
                 if($code=='SPO'){
                     $post['type']='Transporter';
                     //$post['dtdc']='No';
                 }
                 else {
                     $post['type']='Customer';
                    // $post['dtdc']='Yes';
                 }
                 $this->supportmodel->update('registration',$post,$this->session->userdata('login_id'));
                 
                  $reg = $this->supportmodel->search_col('registration','id',array('username'=>$this->user->code));
                 if(!empty($this->user->code) &&  $reg){
                    $data = [
                     'login_id' => $this->user->id,
                     'transaction' => 'Referal Code : '.$this->user->code,
                     'order_id' => '',
                     'amount' => 100,
                     'reason' => 'Refer and Earn',
                     'status' => 'Confirm',
                     'add_by' => 'Self',
                     'date' =>date('Y-m-d H:i:s')
                    ];
                    $this->supportmodel->insert('wallet', $data);  
                    
                     $data1 = [
                      'login_id' => $reg->id,
                      'transaction' => 'Reffered by: '.$this->user->username,
                      'order_id' => '',
                      'amount' => 100,
                      'reason' => 'Refer and Earn',
                      'status' => 'Confirm',
                      'add_by' => 'Self',
                      'date' =>date('Y-m-d H:i:s')
                   ];
                   $this->supportmodel->insert('wallet', $data1);
                 }
                echo 1;
              }
              else { echo 3 ;}
            }
            else { echo 2;}
        }
        else { echo 0; }        
    }

    public function pan() {
        $pan = $this->input->post('pan'); 
        $num =$this->supportmodel->getRows('registration',array('pan'=>$pan));
        if($num==0){
           $url ='https://kyc-api.surepass.io/api/v1/pan/pan';
           $data = array('id_number' => $pan);
           $data_json= json_encode($data);
           $output= $this->curl_post($url,$this->accesstoken,$data_json);
            if($output['success']){                
                 $post['pan'] =$pan;                
                 $post['kyc']=1;
                 $this->supportmodel->update('registration',$post,$this->session->userdata('login_id'));
                  $reg = $this->supportmodel->search_col('registration','id',array('username'=>$this->user->code));
                 if(!empty($this->user->code) && !empty($this->user->earn) && $reg){
                    $data = [
                     'login_id' => $this->user->id,
                     'transaction' => 'Referal Code : '.$this->user->code,
                     'order_id' => '',
                     'amount' => 100,
                     'reason' => 'Refer and Earn',
                     'status' => 'Confirm',
                     'add_by' => 'Self',
                     'date' =>date('Y-m-d H:i:s')
                    ];
                    $this->supportmodel->insert('wallet', $data);  
                
                     $data1 = [
                      'login_id' => $reg->id,
                      'transaction' => 'Reffered by: '.$this->user->username,
                      'order_id' => '',
                      'amount' => 100,
                      'reason' => 'Refer and Earn',
                      'status' => 'Confirm',
                      'add_by' => 'Self',
                      'date' =>date('Y-m-d H:i:s')
                   ];
                   $this->supportmodel->insert('wallet', $data1);
                 }
                echo 1;
            }
            else { echo 2;}
        }
        else { echo 0; }        
    }
 }