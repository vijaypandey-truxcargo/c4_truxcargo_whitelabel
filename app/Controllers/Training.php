<?php include("Secure.php");
class Training extends Secure{
    function __construct() {
        parent::__construct(); 
    }
    public function index(){   
        if($this->user->status==0){ return redirect('dashboard/');} 
        $this->upper('Book A Slot For Training');  
        $key['data'] = $this->supportmodel->show_condition('training','DESC',array('login_id'=>$this->session->userdata('login_id')));
        $this->load->view('training',$key);     
        $this->load->view('footer');        
    } 
         
    public function book() { 
        $post['login_id'] = $this->session->userdata('login_id');     
        $post['date'] = $this->input->post('date');
        $post['time'] = $this->input->post('time');    
        $post['note'] = $this->input->post('note');
        $post['status'] = 'Processing';   
        $this->supportmodel->insert('training',$post); 
        $msg= '<h6 class="text-center mb-3" style="color:green">Successfully Booked Slot</h6>'; 
          $img = '<img src="'.base_url('assets/images/tick-green.jpg').'">';
        $button = '<a href="'.base_url("training/").'" class="btn btn-primary">OK</a>'; 
        echo '<div class="modal-content">
                <div class="modal-header"><h4 class="modal-title"><strong> </strong></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></div>             
                <div class="modal-body">
                 <div class="row">
                    <div class="col-lg-12"> <div class="form-group">'.$img.$msg.'</div></div>                       
                 </div>    
                </div>
                <div class="modal-footer">'.$button.'</div>            
             </div>'; 
    }
     
}