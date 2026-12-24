<?php include 'Secure.php';
class Zone extends Secure{
    function __construct() { parent::__construct();}
     
    public function index($count=0){  
         if(!in_array("View Additional Section", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if(!empty($this->input->post('city'))){ $condition=array('city'=>$this->input->post('city'));} else {$condition= '1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/zone/index";
        $config["total_rows"] = $this->supportmodel->getRows('zonearea',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
         $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('zonearea',$config["per_page"], $page,'ASC',$condition);
      
      $this->load->view('admin/header',['page_title'=>'Zone List']);
      $this->load->view('admin/view_zone', $data);
      $this->load->view('admin/footer');
    }
    
    public function add(){     
        if(!in_array("Add Additional Section", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
      $this->load->view('admin/header');
      $this->load->view('admin/add_zone');
      $this->load->view('admin/footer');
    }
    public function insert(){
        $post = $this->input->post();
         unset($post['submit']); 
         if($this->supportmodel->insert('zonearea',$post)){ 
             $this->session->set_flashdata('error','Successfully Added.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/zone/');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/zone/add');            
        }
    }
    public function delete(){
        $this->supportmodel->delete('zonearea',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/zone/');  
    }
     public function edit($id){ 
         if(!in_array("Add Additional Section", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
          $this->load->view('admin/header');
        $data = $this->supportmodel->find('zonearea',$id);
        $this->load->view('admin/edit_zone', compact('data'));
         $this->load->view('admin/footer');
    }
    
    public function update($id){
        $post = $this->input->post();
         unset($post['submit']);
         if($this->supportmodel->update('zonearea',$post,$id)){ 
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/zone/');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/zone/edit/{$id}");            
        }
    }        
}