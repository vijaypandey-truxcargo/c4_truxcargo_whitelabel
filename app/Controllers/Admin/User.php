<?php include 'Secure.php';
class User extends Secure{
    function __construct() {  parent::__construct();}
     
    public function index($count=0){   
         if(!in_array("View Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $config = array();
        $config["base_url"] = base_url() . "admin/user/index";
        $config["total_rows"] = $this->supportmodel->getRows('users',array('userName!='=>'kavita'));
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
         $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('users',$config["per_page"], $page,'ASC',array('userName!='=>'kavita'));
      
      $this->load->view('admin/header',['page_title'=>'All Users']);
      $this->load->view('admin/view_user', $data);
      $this->load->view('admin/footer');
    }
    
    public function add(){   
         if(!in_array("Add Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
      $this->load->view('admin/header');
      $this->load->view('admin/add_user');
      $this->load->view('admin/footer');
    }
    public function insert(){
         $post= $this->input->post();
         unset($post['submit']);
          if($this->supportmodel->insert('users',$post)){ 
             $this->session->set_flashdata('error','Successfully Added.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/user/');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/user/add');            
         }
       
    }
    public function delete(){
        $this->supportmodel->delete('users',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/user/');  
    }
     public function edit($id){ 
          if(!in_array("Add Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
          $this->load->view('admin/header');
        $data = $this->supportmodel->find('users',$id);
        $this->load->view('admin/edit_user', compact('data'));
         $this->load->view('admin/footer');
    }
    
    public function update($id){
         $post= $this->input->post();
         unset($post['submit']);
         if($this->supportmodel->update('users',$post,$id)){ 
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/user/');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/user/edit/{$id}");            
        }
    }       
}