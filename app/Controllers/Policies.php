<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH.'controllers/Common.php';

class Policies extends Common
{
    public function terms()
    {
        $this->renderPolicy('Terms and Conditions', 'Terms & Conditions');
    }

    public function privacy()
    {
        $this->renderPolicy('Privacy Policy', 'Privacy Policy');
    }

    private function renderPolicy($category, $title)
    {
        $rows = $this->db->where('category', $category)->order_by('id', 'ASC')->get('terms')->result();
        $loginId = $this->session->userdata('login_id');
        $this->load->model('usermodel');
        $this->user = $loginId ? $this->usermodel->profile($loginId) : null;
        $this->load->view('head', ['page_title'=>$title, 'body'=>'']);
        if ($this->user) {
            $this->wconfig = $this->supportmodel->find('config', 1);
            $this->current_url = trim(str_replace('index.php/', '', current_url()));
            $plan = $this->supportmodel->search_col('buy_plan', 'plan', ['login_id'=>$loginId, 'status'=>'Active']);
            $this->plan = $plan ? $plan->plan : '';
            $this->load->view('menu', ['user'=>$this->user]);
            $this->load->view('header', [
                'user'=>$this->user,
                'wallet'=>$this->usermodel->wallet($loginId) ?: 0,
                'bank'=>$this->supportmodel->getRows('bank', ['login_id'=>$loginId])
            ]);
        }
        $this->load->view('terms', ['data'=>$rows, 'policy_title'=>$title]);
        $this->load->view($this->user ? 'footer' : 'footer1');
    }
}
