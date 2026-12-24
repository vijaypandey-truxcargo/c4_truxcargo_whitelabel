<?php include 'Secure.php';
class Hierarchy extends Secure{
    function __construct() {
        parent::__construct();
    } 
    public function index(){  
        $data['member'] = function($parent){
            return $this->supportmodel->select_rows('hierarchy','child,type','ASC',array('parent'=>$parent));
        };        
        $data['hier']= $this->supportmodel->show_condition('hierarchy','ASC');
        $cc = $this->supportmodel->search('hierarchy',array('type'=>'CEO'));
        if($cc){$child=$cc->child;}else{$child='';}
        $data['ceo']= $child;
        $this->load->view('admin/header',['page_title'=>'Team Hierarchy']);
        $this->load->view('admin/team_hierarchy', $data);
        $this->load->view('admin/footer');
    }
    
    public function add() {
        $this->load->view('admin/header',['page_title'=>'Add Hierarchy']);
        $data['cnum'] = function($child){
            return $this->supportmodel->getRows('hierarchy',array('child'=>$child));
        };
        $data['user'] = $this->supportmodel->select_rows('users','userName','ASC');
        $this->load->view('admin/add_hierarchy',$data);
        $this->load->view('admin/footer');
    }
    public function insert(){
        $post = $this->input->post();
        unset($post['submit']); 
        $num = $this->supportmodel->getRows('hierarchy',array('child'=>$post['child']));
        
        if($num==0){ 
            $this->supportmodel->insert('hierarchy',$post);
            $this->session->set_flashdata('error','Successfully Added.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/hierarchy/');  
        }
        else {
            $this->session->set_flashdata('error','Already Exist User.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/hierarchy/add');            
        }
    }
    public function edit($id){ 
        $this->load->view('admin/header',['page_title'=>'Edit Hierarchy']);
        $data['data'] = $this->supportmodel->find('hierarchy',$id);
        $data['cnum'] = function($child){
            return $this->supportmodel->getRows('hierarchy',array('child'=>$child));
        };
        $data['user'] = $this->supportmodel->select_rows('users','userName','ASC'); 
        $this->load->view('admin/edit_hierarchy', $data);
        $this->load->view('admin/footer');
    }
    public function update($id){
        $post = $this->input->post();
        unset($post['submit']);
        if($this->supportmodel->update('hierarchy',$post,$id)){ 
            $this->session->set_flashdata('error','Successfully Updated.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/hierarchy/');  
        }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/hierarchy/edit/{$id}");            
        }
    }
    
    public function delete(){
        $this->supportmodel->delete('hierarchy',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/hierarchy/');  
    }
}