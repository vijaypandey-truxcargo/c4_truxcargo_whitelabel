<?php
class Login extends CI_Controller{
    function __construct() {
        parent::__construct();
        $this->load->model('admin/loginmodel');  
        $this->load->model('admin/supportmodel');  
        }
    public function index(){
     $this->output->set_header('Cache-Control: no-store, private, max-age=0');
     if($this->session->userdata('user_id')){ return redirect('admin/dashboard'); }   
         $data['logo'] = $this->supportmodel->find_col('config','logo',1)->logo;  
        $this->load->view('admin/login',$data);   
    }
    
    public function admin_login()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            return redirect('admin/login');
        }
        if ($this->form_validation->run('admin_login')) {

            $username = $this->input->post('username');
            $password = $this->input->post('password');
            $continue_login = $this->input->post('continue_login'); // add this

            $login_id = $this->loginmodel->login_valid($username, $password);

            if ($login_id) {

                $user = $this->loginmodel->profile($login_id);
                if (!empty($user->last_activity)) {

                    $minutes = (time() - strtotime($user->last_activity)) / 60;
 
                    // 30 min inactive = auto expire
                    if ($minutes > 30) {

                        $data['is_login'] = 0;
                        $data['login_token'] = ''; 

                        $this->supportmodel->update('users', $data, $login_id);

                        $user->is_login = 0;
                    }
                }

                // already logged in
                if ($user->is_login == 1 && empty($continue_login)) {

                    $this->session->set_flashdata(
                        'login_warning',
                        'Your account is currently open on another device. Continue logging in here? The previous session will be signed out automatically.'
                    );

                    return redirect('admin/login');
                }

                // continue or normal login
                $token = md5(uniqid());

                $data = [];
                $data['is_login'] = 1;
                $data['login_token'] = $token;
                $data['last_activity'] = date('Y-m-d H:i:s');

                $this->supportmodel->update('users', $data, $login_id);

                $this->session->set_userdata('user_id', $login_id);
                $this->session->set_userdata('admin_login_token', $token);
                $this->session->set_userdata('admin_user', $user);
                
                $this->db->insert('user_login_activity', [
                    'user_id'    => $login_id,
                    'name'       => $user->userName,
                    'login_as'   => 'Admin',
                    'login_time' => date('Y-m-d H:i:s'),
                    'ip_address' => $this->input->ip_address(),
                    'user_agent' => $this->input->user_agent(),
                    'session_id' => session_id(),
                    'status'     => 'LOGIN'
                ]);
                $this->session->set_userdata('login_activity_id', $this->db->insert_id());

                return redirect('admin/dashboard');

            } else {

                $this->session->set_flashdata(
                    'login_faild',
                    'Invalid Username/Password'
                );

                return redirect('admin/login');
            }

        } else {

            $data['logo'] =
                $this->supportmodel->find_col('config','logo',1)->logo;

            $this->load->view('admin/login', $data);
        }
    }
    
    public function dashboard(){
        return redirect('admin/dashboard'); 
    }
    
    public function logout()
    {
        $id = $this->session->userdata('user_id');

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

            $this->supportmodel->update('users', $data, $id);
        }
 
        $this->session->sess_destroy();

        return redirect('admin/login');
    }  
    
    // public function logout(){
    //     $this->session->unset_userdata('user_id');
    //     $this->session->unset_userdata('user');
    //     $this->session->unset_userdata('permission');
    //     return redirect('admin/login');
    // }   
 }
