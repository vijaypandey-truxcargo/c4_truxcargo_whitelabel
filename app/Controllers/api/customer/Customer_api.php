<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH.'controllers/api/Apic.php';

use Restserver\Libraries\REST_Controller;

/**
 * Shared authentication base for customer APIs.
 *
 * Customer API tokens are stored as SHA-256 hashes in registration.token so
 * the raw bearer token is never persisted in the database.
 */
class Customer_api extends Apic
{
    protected $api_customer;

    public function __construct()
    {
        parent::__construct();
        $this->api_customer = null;
    }

    protected function require_customer()
    {
        $token = $this->bearer_token();
        if(empty($token)){
            $this->response([
                'status' => false,
                'message' => 'Authorization bearer token is required.'
            ], REST_Controller::HTTP_UNAUTHORIZED);
            return false;
        }

        $token_hash = hash('sha256',$token);
        $customer = $this->db
            ->select('id,username,first,last,email,phone,company,status,wallet,b2c_wallet,logo')
            ->where('token',$token_hash)
            ->where('status !=',2)
            ->get('registration')
            ->row();

        if(empty($customer)){
            $this->response([
                'status' => false,
                'message' => 'Invalid or expired access token.'
            ], REST_Controller::HTTP_UNAUTHORIZED);
            return false;
        }

        $this->api_customer = $customer;
        return $customer;
    }

    protected function bearer_token()
    {
        $header = $this->input->get_request_header('Authorization',true);
        if(empty($header) && function_exists('getallheaders')){
            $headers = getallheaders();
            $header = isset($headers['Authorization']) ? $headers['Authorization'] : '';
        }

        if(!empty($header) && preg_match('/^Bearer\s+(\S+)$/i',trim($header),$matches)){
            return $matches[1];
        }
        return '';
    }

    protected function request_data()
    {
        $data = $this->post();
        if(!empty($data)){ return $data; }

        $json = json_decode($this->input->raw_input_stream,true);
        return is_array($json) ? $json : [];
    }
}

