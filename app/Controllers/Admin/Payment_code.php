<?php include 'Secure.php';
class Payment_code extends Secure{
    function __construct() {parent::__construct(); }
     
    public function index($count=0){   
        if(!in_array("View Payment Code", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $config = array();
        $config["base_url"] = base_url() . "admin/payment_code/index";
        $config["total_rows"] = $this->supportmodel->getRows('payment_code');
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
         $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('payment_code',$config["per_page"], $page,'DESC');
      
      $this->load->view('admin/header',['page_title'=>'Payment Code']);
      $this->load->view('admin/view_code', $data);
      $this->load->view('admin/footer');
    }
    
    public function add(){    
        if(!in_array("Add Payment Code", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
      $this->load->view('admin/header');
      $this->load->view('admin/add_code');
      $this->load->view('admin/footer');
    }
    public function insert(){
        if($this->form_validation->run('code_rules')){
        $post['code'] = $this->input->post('code');
        $post['date'] = date('Y-m-d h:i:s');
        $post['status'] = 1;
          if($this->supportmodel->insert('payment_code',$post)){ 
             $this->session->set_flashdata('error','Successfully Added.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/payment_code/');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/payment_code/add');            
         }
      }
      else{  $this->add();}
    }
    public function delete(){
        $this->supportmodel->delete('payment_code',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/payment_code/');  
    }
     public function edit($id){ 
         if(!in_array("Add Payment Code", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
          $this->load->view('admin/header');
        $data = $this->supportmodel->find('payment_code',$id);
        $this->load->view('admin/edit_code', compact('data'));
         $this->load->view('admin/footer');
    }
    
    public function update($id){
         $post['code'] = $this->input->post('code');
         if($this->supportmodel->update('payment_code',$post,$id)){ 
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/payment_code/');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/payment_code/edit/{$id}");            
        }
    } 
    public function enquiry($count=0){   
        if(!in_array("Enquiry", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $config = array();
        $config["base_url"] = base_url() . "admin/payment_code/enquiry";
        $config["total_rows"] = $this->supportmodel->getRows_db1('contact');
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit_db1('contact',$config["per_page"], $page,'DESC');
      
        $this->load->view('admin/header',['page_title'=>'Website Enquiry']);
        $this->load->view('admin/website_enquiry', $data);
        $this->load->view('admin/footer');
    }
    
    public function delete_enquiry(){
        $this->supportmodel->delete_db('contact',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/payment_code/enquiry');  
    }
}