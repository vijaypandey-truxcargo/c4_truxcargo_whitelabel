<?php
class Signup extends CI_Controller{
    function __construct() {
        parent::__construct();
        $this->load->model('usermodel');      
    }

    public function index(){           
        return redirect('register/'); 
    }
}
