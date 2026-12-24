<?php
class Login extends CI_Controller{
    function __construct() {
        parent::__construct();
        $this->load->model('usermodel');
        $this->load->model('admin/supportmodel');
        require_once APPPATH.'third_party/src/Google_Client.php';
	require_once APPPATH.'third_party/src/contrib/Google_Oauth2Service.php';   
    }
    
    public function b2b($login_id){
        $this->session->set_userdata('login_id',$login_id);    
        $this->session->unset_userdata('new');
        return redirect('dashboard');  
    }

    public function registration_link($token = '')
    {
        $this->output->set_header('Cache-Control: no-store, private');
        $this->output->set_header('Referrer-Policy: no-referrer');
        $this->load->library('registration_login');
        $user = $this->registration_login->consume($token);
        if (!$user) {
            $this->session->set_flashdata('error', 'This login link has expired or has already been used. Please log in with your username and password.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('login');
        }
        $sessionToken = bin2hex(random_bytes(32));
        $data = ['is_login' => 1, 'login_token' => $sessionToken, 'last_activity' => date('Y-m-d H:i:s')];
        if (!$this->supportmodel->update('registration', $data, $user->id)) {
            return redirect('login');
        }
        $this->session->sess_regenerate(true);
        $this->session->unset_userdata(['login_as_admin', 'new']);
        $this->session->set_userdata([
            'customer_id' => $user->id,
            'login_id' => $user->id,
            'customer_login_token' => $sessionToken,
            'customer_user' => $user,
            'business' => 'B2B',
        ]);
        $this->db->insert('user_login_activity', [
            'user_id' => $user->id, 'name' => $user->first.' '.$user->last,
            'login_as' => 'Customer', 'login_time' => date('Y-m-d H:i:s'),
            'ip_address' => $this->input->ip_address(), 'user_agent' => $this->input->user_agent(),
            'session_id' => session_id(), 'status' => 'LOGIN',
        ]);
        $this->session->set_userdata('login_activity_id', $this->db->insert_id());
        return redirect('dashboard');
    }

    public function index(){
        $page_title ='Client Panel';
        if($this->session->userdata('login_id')){ return redirect('dashboard'); }
        $this->load->view('head', ['page_title'=>$page_title,'body'=> 'bg-dark']);
        $data['data'] = $this->supportmodel->find_col('config','logo',1);  
        $this->load->view('login',$data);   
        $this->load->view('footer1');   
    }
   
    public function insert(){
        if($this->form_validation->run('login_rules')){
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            $login_id = $this->usermodel->login_valid($username,$password);
            $continue_login = $this->input->post('continue_login');     
            if($login_id){
                $check = $this->supportmodel->search('registration',array('id'=>$login_id));
                
                $this->db->insert('user_login_activity', [
                    'user_id'    => $login_id,
                    'name'       => $check->first .' '.$check->last,
                    'login_as'   => 'Customer',
                    'login_time' => date('Y-m-d H:i:s'),
                    'ip_address' => $this->input->ip_address(),
                    'user_agent' => $this->input->user_agent(),
                    'session_id' => session_id(),
                    'status'     => 'LOGIN'
                ]);

                $this->session->set_userdata('login_activity_id', $this->db->insert_id());

                if (!empty($check->last_activity)) {

                    $minutes = (time() - strtotime($check->last_activity)) / 60;

                    // 30 min inactive = auto expire
                    if ($minutes > 30) {

                        $data['is_login'] = 0;
                        $data['login_token'] = '';

                        $this->supportmodel->update('registration', $data, $login_id);

                        $check->is_login = 0;
                    }
                }
                if ($check->is_login == 1 && empty($continue_login)) {
                    $this->session->set_flashdata(
                        'login_warning',
                        'Your account is currently open on another device. Continue logging in here? The previous session will be signed out automatically.'
                    );

                   return redirect('login');
                }

                $token = md5(uniqid());

                $data = [];
                $data['is_login'] = 1;
                $data['login_token'] = $token;
                $data['last_activity'] = date('Y-m-d H:i:s');
                $this->supportmodel->update('registration', $data, $login_id);
                
                $this->session->set_userdata('customer_id',$login_id);
                $this->session->set_userdata('customer_login_token', $token);
                $this->session->set_userdata('customer_user', $check);

                $this->session->set_userdata('login_id',$login_id);    
                $this->session->unset_userdata('new');        
                return redirect('dashboard'); 
            }
             else {
                  $this->session->set_flashdata('error','Invalid Username/Password');
                  $this->session->set_flashdata('error_class','alert-danger');
                return redirect('login');
               }
         }
         else{   $this->index();  }
    }
   
    public function forgot(){
        $this->session->unset_userdata('otp'); 
        $page_title ='Forgot Password';
        if($this->session->userdata('login_id')){ return redirect('dashboard'); }
        $this->load->view('head', ['page_title'=>$page_title,'body'=> 'bg-dark']);
        $data['data'] = $this->supportmodel->find_col('config','logo',1);  
        $this->load->view('forgot',$data);   
        $this->load->view('footer1');   
    }
    public function otp_forgot(){
        $username= $this->input->post('username');
        $data = $this->supportmodel->search_col('registration','phone',"username='".$username."' or phone='".$username."'");
        if($data){
          $phone = $data->phone;
          $otp =  mt_rand(100000, 999999);
          $wconfig = $this->supportmodel->find_col('config','sms_header,sms_key',1);  
       
          if(!empty($wconfig->sms_key)){     
            $api_key = $wconfig->sms_key;
            $from = $wconfig->sms_header;
            $text = 'Welcome to pafex. Your verification code is '.$otp;
            $sms_text = urlencode($text);
            $api_url = "http://sms.hitechsms.com/app/smsapi/index.php?key=".$api_key."&campaign=0&routeid=33&type=text&contacts=".$phone."&senderid=".$from."&msg=".$sms_text."&template_id=1207168777427633100";
            $response = file_get_contents( $api_url);
          } 
            $this->session->set_userdata('otp',$otp);           
            echo $otp;
        }
        else { echo 0;}   
    }
    public function password_send(){
        $username= $this->input->post('username');
        $data = $this->supportmodel->search_col('registration','phone,username,password,first,last,email',"username='".$username."' or phone='".$username."'");
        
        if($data){             
            $this->session->unset_userdata('otp'); 
            $password = $data->password;
            $username = $data->username;
            
            ///----------sms --------------///             
            $wconfig = $this->supportmodel->find_col('config','sms_header,sms_key,whatsapp',1);  
       
            if(!empty($wconfig->sms_key)){     
             $api_key = $wconfig->sms_key;
              $from = $wconfig->sms_header;
              $text = 'Greetings from Pafex.  Username for your account: '.$username.' and password: '.$password.'. https://mypafex.in/'; 
              $sms_text = urlencode($text);
              $api_url = "http://sms.hitechsms.com/app/smsapi/index.php?key=".$api_key."&campaign=0&routeid=33&type=text&contacts=".$contacts."&senderid=".$from."&msg=".$sms_text."&template_id=1207168777461754708";
              $response = file_get_contents($api_url);
            }
            if(!empty($wconfig->whatsapp)){  
            ////---------------whats notification----------------//              
              $params = array('phone'=> '+91'.$data->phone,'username'=> $username,'name'=> $data->first);
              $data_json = json_encode($params); 
              $wurl = $wconfig->whatsapp;
              $output = $this->curl_post($wurl, '', $data_json);
            }  
              echo 1;
           } 
        else { echo 0;  }
   }
    public function logout(){
        $id = $this->session->userdata('login_id');

        $activityId = $this->session->userdata('login_activity_id');

        if ($activityId) {
            $this->db->where('id', $activityId);
            $this->db->update('user_login_activity', [
                'logout_time' => date('Y-m-d H:i:s'),
                'status'      => 'LOGOUT'
            ]);
        }
     
        if (!empty($id)) {

            $data = [];

            $data['is_login'] = 0;
            $data['login_token'] = '';

            $this->supportmodel->update('registration', $data, $id);
        }
        $this->session->unset_userdata('login_id');
        return redirect('login');
    }        
  
    public function user_authentication() {
         $wconfig = $this->supportmodel->find_col('config','oauth2_client_secret,oauth2_client_id,oauth2_redirect_uri',1);  
        $clientId = $wconfig->oauth2_client_id; //Google client ID
        $clientSecret = $wconfig->oauth2_client_secret; //Google client secret
     	$redirectURL = $wconfig->oauth2_redirect_uri;
	 	//Call Google API
		$gClient = new Google_Client();
		$gClient->setApplicationName('Login');
		$gClient->setClientId($clientId);
		$gClient->setClientSecret($clientSecret);
		$gClient->setRedirectUri($redirectURL);
		$google_oauthV2 = new Google_Oauth2Service($gClient);
		
		if(isset($_GET['code'])){
			$gClient->authenticate($_GET['code']);
			$_SESSION['token'] = $gClient->getAccessToken();
			header('Location: ' . filter_var($redirectURL, FILTER_SANITIZE_URL));
		}

		if(isset($_SESSION['token'])) { $gClient->setAccessToken($_SESSION['token']);}
		
		if($gClient->getAccessToken()) {
            $userProfile = $google_oauthV2->userinfo->get();
		    $email = $userProfile['email']; 
            $login_id = $this->usermodel->checkUser($email);
            if($login_id){ 
               $this->supportmodel->update('registration',array('oauth_provider'=>'google','oauth_uid'=>$userProfile['id']),$login_id);
               $this->session->set_userdata('login_id',$login_id);    
               return redirect('dashboard/'); 
            }
            else { 
               $this->session->set_flashdata('error','Email Id is not register with us');
               $this->session->set_flashdata('error_class','alert-danger');
               return redirect('login/'); 
            }
		} 
		else {  
            $url = $gClient->createAuthUrl();
		    header("Location: $url");
            exit;
        }
    }
    
    ///--------------- login with otp -------------///
     public function with_otp(){
         $page_title ='Client Panel';
         if($this->session->userdata('login_id')){ return redirect('dashboard'); }
         $this->load->view('head', ['page_title'=>$page_title,'body'=> 'bg-dark']);
          $data['data'] = $this->supportmodel->find_col('config','logo',1);  
         $this->load->view('login_with_otp',$data);   
         $this->load->view('footer1');   
    }
    public function login_otp(){
        $phone = $this->input->post('phone');
        $data = $this->supportmodel->search_col('registration','id',"phone='".$phone."'");
        if($data){             
            $this->session->unset_userdata('otp'); 
            $this->session->set_userdata('login_id',$data->id);    
            $this->session->unset_userdata('new');
            return redirect('dashboard'); 
            echo 1;
        }
        else {
            $this->session->set_flashdata('error','Invalid Mobile No');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('login');
            echo 0;
        }
    }
}
