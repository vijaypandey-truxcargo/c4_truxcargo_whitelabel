<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH.'controllers/api/customer/Customer_api.php';

use Restserver\Libraries\REST_Controller;

class Auth extends Customer_api
{
    public function __construct()
    {
        parent::__construct();
    }

    public function login_post()
    {
        $request = $this->request_data();
        $username = isset($request['username']) ? trim($request['username']) : '';
        $password = isset($request['password']) ? (string)$request['password'] : '';

        if($username==='' || $password===''){
            $this->response([
                'status' => false,
                'message' => 'Username and password are required.'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        $customer = $this->db
            ->where('username',$username)
            ->where('status !=',2)
            ->get('registration')
            ->row();

        if(empty($customer) || !hash_equals((string)$customer->password,$password)){
            $this->response([
                'status' => false,
                'message' => 'Invalid username or password.'
            ], REST_Controller::HTTP_UNAUTHORIZED);
            return;
        }

        try {
            $access_token = bin2hex(random_bytes(32));
        } catch(Exception $exception) {
            log_message('error','Customer API token generation failed: '.$exception->getMessage());
            $this->response([
                'status' => false,
                'message' => 'Unable to create access token.'
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
            return;
        }

        $this->db->where('id',$customer->id)->update('registration',[
            'token' => hash('sha256',$access_token)
        ]);

        if(!$this->db->affected_rows()){
            $this->response([
                'status' => false,
                'message' => 'Unable to save access token.'
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
            return;
        }

        $this->db->insert('user_login_activity',[
            'user_id' => $customer->id,
            'name' => trim($customer->first.' '.$customer->last),
            'login_as' => 'Customer API',
            'login_time' => date('Y-m-d H:i:s'),
            'ip_address' => $this->input->ip_address(),
            'user_agent' => $this->input->user_agent(),
            'session_id' => '',
            'status' => 'LOGIN'
        ]);

        $this->response([
            'status' => true,
            'message' => 'Login successful.',
            'data' => [
                'access_token' => $access_token,
                'token_type' => 'Bearer',
                'customer' => $this->customer_response($customer)
            ]
        ], REST_Controller::HTTP_OK);
    }

    public function forgot_password_post()
    {
        $request = $this->request_data();
        $username = isset($request['username']) ? trim($request['username']) : '';
        if($username===''){
            $this->response([
                'status' => false,
                'message' => 'Username or registered phone number is required.'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        $customer = $this->db
            ->select('id,username,first,phone,status')
            ->group_start()
                ->where('username',$username)
                ->or_where('phone',$username)
            ->group_end()
            ->where('status !=',2)
            ->get('registration')
            ->row();

        // Do not disclose whether an account exists.
        if(empty($customer)){
            $this->response([
                'status' => true,
                'message' => 'If the account exists, an OTP has been sent to its registered phone number.'
            ], REST_Controller::HTTP_OK);
            return;
        }

        $previous = $this->db->where('user_id',$customer->id)->get('customer_password_reset')->row();
        if(!empty($previous) && strtotime($previous->created_at)>time()-60){
            $this->response([
                'status' => false,
                'message' => 'Please wait 60 seconds before requesting another OTP.'
            ], REST_Controller::HTTP_TOO_MANY_REQUESTS);
            return;
        }

        $otp = (string)random_int(100000,999999);
        $reset = [
            'user_id' => $customer->id,
            'otp_hash' => password_hash($otp,PASSWORD_DEFAULT),
            'attempts' => 0,
            'expires_at' => date('Y-m-d H:i:s',time()+600),
            'created_at' => date('Y-m-d H:i:s')
        ];

        if(empty($previous)){
            $this->db->insert('customer_password_reset',$reset);
        } else {
            $this->db->where('user_id',$customer->id)->update('customer_password_reset',$reset);
        }

        $this->send_password_otp($customer->phone,$otp);
        $response = [
            'status' => true,
            'message' => 'If the account exists, an OTP has been sent to its registered phone number.',
            'data' => [
                'username' => $customer->username,
                'phone' => $this->masked_phone($customer->phone),
                'expires_in' => 600
            ]
        ];
        if(defined('ENVIRONMENT') && ENVIRONMENT!=='production'){
            $response['data']['debug_otp'] = $otp;
        }
        $this->response($response,REST_Controller::HTTP_OK);
    }

    public function reset_password_post()
    {
        $request = $this->request_data();
        $username = isset($request['username']) ? trim($request['username']) : '';
        $otp = isset($request['otp']) ? trim((string)$request['otp']) : '';
        $new_password = isset($request['new_password']) ? (string)$request['new_password'] : '';

        if($username==='' || !preg_match('/^[0-9]{6}$/',$otp) || strlen($new_password)<6 || strlen($new_password)>32){
            $this->response([
                'status' => false,
                'message' => 'Username, valid 6-digit OTP and new password (6-32 characters) are required.'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        $customer = $this->db
            ->select('id')
            ->group_start()
                ->where('username',$username)
                ->or_where('phone',$username)
            ->group_end()
            ->where('status !=',2)
            ->get('registration')
            ->row();
        if(empty($customer)){
            $this->invalid_otp_response();
            return;
        }

        $reset = $this->db->where('user_id',$customer->id)->get('customer_password_reset')->row();
        if(empty($reset) || (int)$reset->attempts>=5 || strtotime($reset->expires_at)<time()){
            $this->invalid_otp_response();
            return;
        }

        if(!password_verify($otp,$reset->otp_hash)){
            $this->db->where('user_id',$customer->id)->set('attempts','attempts+1',false)->update('customer_password_reset');
            $this->invalid_otp_response();
            return;
        }

        $this->db->trans_start();
        // Registration currently uses legacy plain-text passwords; keep web
        // login compatibility until that schema/authentication is migrated.
        $this->db->where('id',$customer->id)->update('registration',[
            'password' => $new_password,
            'token' => '',
            'login_token' => '',
            'is_login' => 0
        ]);
        $this->db->where('user_id',$customer->id)->delete('customer_password_reset');
        $this->db->trans_complete();

        if(!$this->db->trans_status()){
            $this->response([
                'status' => false,
                'message' => 'Unable to reset password.'
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
            return;
        }

        $this->response([
            'status' => true,
            'message' => 'Password reset successfully. Please login with the new password.'
        ], REST_Controller::HTTP_OK);
    }

    public function profile_get()
    {
        $customer = $this->require_customer();
        if(!$customer){ return; }

        $this->response([
            'status' => true,
            'message' => 'Customer profile fetched successfully.',
            'data' => ['customer' => $this->customer_response($customer)]
        ], REST_Controller::HTTP_OK);
    }

    public function logout_post()
    {
        $customer = $this->require_customer();
        if(!$customer){ return; }

        $this->db->where('id',$customer->id)->update('registration',['token'=>'']);
        $this->response([
            'status' => true,
            'message' => 'Logout successful.'
        ], REST_Controller::HTTP_OK);
    }

    private function customer_response($customer)
    {
        return [
            'id' => (int)$customer->id,
            'username' => $customer->username,
            'first_name' => $customer->first,
            'last_name' => $customer->last,
            'email' => $customer->email,
            'phone' => $customer->phone,
            'company' => $customer->company,
            'wallet_type' => $customer->wallet,
            'b2c_wallet_type' => $customer->b2c_wallet,
            'logo' => !empty($customer->logo) ? base_url('uploads/profile/'.$customer->logo) : null
        ];
    }

    private function invalid_otp_response()
    {
        $this->response([
            'status' => false,
            'message' => 'Invalid or expired OTP.'
        ], REST_Controller::HTTP_BAD_REQUEST);
    }

    private function masked_phone($phone)
    {
        $phone = (string)$phone;
        return strlen($phone)>4 ? str_repeat('*',strlen($phone)-4).substr($phone,-4) : $phone;
    }

    private function send_password_otp($phone,$otp)
    {
        $config = $this->supportmodel->find_col('config','company,sms_header,sms_key',1);
        if(empty($config) || empty($config->sms_key) || empty($phone)){ return false; }

        $company = !empty($config->company) ? $config->company : 'Truxcargo';
        $message = 'Welcome to '.$company.'. Your verification code is '.$otp;
        $url = 'http://sms.hitechsms.com/app/smsapi/index.php?'.http_build_query([
            'key' => $config->sms_key,
            'campaign' => 0,
            'routeid' => 33,
            'type' => 'text',
            'contacts' => $phone,
            'senderid' => $config->sms_header,
            'msg' => $message,
            'template_id' => '1207168777427633100'
        ]);
        $curl = curl_init($url);
        curl_setopt($curl,CURLOPT_RETURNTRANSFER,true);
        curl_setopt($curl,CURLOPT_CONNECTTIMEOUT,5);
        curl_setopt($curl,CURLOPT_TIMEOUT,10);
        $result = curl_exec($curl);
        curl_close($curl);
        return $result!==false;
    }
}
