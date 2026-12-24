<?php include 'Secure.php';
class Support extends Secure{
    function __construct() {
        parent::__construct();       
    }
    public function customer_support(){    
        $this->upper('Customer Support');
        $key['category']= $this->supportmodel->show('category','ASC');
        $key['open'] = $this->supportmodel->show_condition('ticket','DESC',array('status'=>'Open','login_id'=> $this->session->userdata('login_id')));
        $key['pending'] = $this->supportmodel->show_condition('ticket','DESC',array('status'=>'Pending','login_id'=> $this->session->userdata('login_id')));
        $key['closed'] = $this->supportmodel->show_condition('ticket','DESC',array('status'=>'Closed','login_id'=> $this->session->userdata('login_id')));
        $this->load->view('ticket',$key); 
        $this->load->view('footer');  
    }
    
    public function sub_category(){
        $category = $this->input->post('category');
        $condition = array('category' => $category);
        $data = $this->supportmodel->select_rows('subcategory','title','ASC',$condition);     
        echo '<option value="">Select Issue Sub Category</option>';
        foreach ($data as $key){ echo '<option value="'.$key->title.'">'.$key->title.'</option>'; }
        echo '<option value="Other">Other</option>';
    }
    
    public function submit(){
        $post['category'] = $this->input->post('category'); 
        $post['sub'] = $this->input->post('sub'); 
        $post['subject'] = $this->input->post('subject'); 
        $con = "subject like '%".$post['subject']."%'";
        $num = $this->supportmodel->getRows('ticket',$con);
       
        if($num==0){       
           $post['detail'] = $this->input->post('detail'); 
           $post['login_id'] = $this->session->userdata('login_id'); 
           $post['tno'] = rand(100000, 999999); 
           $post['date'] = date('Y-m-d H:i:s');
           $post['status'] = 'Open'; 
           $config =['upload_path' => './uploads/support', 'max_size'=>'100', 'allowed_types' => 'jpg|jpeg|png'];
           $this->load->library('upload',$config);
           $upload1='';
           if(!empty($_FILES["image"]["name"])){             
              if($this->upload->do_upload('image')){
                  $data = $this->upload->data();
                  $post['image']=$data["file_name"];                   
              }
              else {  $upload1= $this->upload->display_errors();}
           }
           if(empty($upload1)){ 
             $this->supportmodel->insert('ticket',$post);
              $msg = 'Successfully Submit Request !'; $color='green';
              $img = '<img src="'.base_url('assets/images/tick-green.jpg').'">';
           }
           else {$msg = $upload1;  $color='red';$img = '<img src="'.base_url('assets/images/cross.png').'">'; }
       }
       else{ 
           $msg = 'LR Cancel  Request is already generated.';  $color='red';$img = '<img src="'.base_url('assets/images/cross.png').'">';           
       }
       
         $msg1= $img.'<h6 class="text-center mb-3" style="color:'.$color.'">'.$msg.'</h6>';  
        $button = '<a href="'.base_url("support/customer_support").'" class="btn btn-primary">OK</a>'; 
        echo '<div class="modal-content">
                <div class="modal-header"><h4 class="modal-title"><strong> </strong></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></div>             
                <div class="modal-body">
                 <div class="row">
                    <div class="col-lg-12"> <div class="form-group">'.$msg1.'</div></div>                       
                 </div>    
                </div>
                <div class="modal-footer">'.$button.'</div>            
             </div>';      
    }
    
    public function reply($id){
        $this->upper('Customer Support');
        $key['data'] = $this->supportmodel->search('ticket',array('id'=> $id));
        $key['reply'] = $this->supportmodel->show_condition('reply','ASC',array('ticket_id'=> $id));
        $this->load->view('ticket_reply',$key); 
        $this->load->view('footer'); 
    }
    
    public function submit_reply(){
        $post['ticket_id'] = $id = $this->input->post('ticket_id'); 
        $post['user'] = $this->input->post('user'); 
        $post['answer'] = $this->input->post('answer');
        $post['date'] = date('Y-m-d H:i:s');
        $config =['upload_path' => './uploads/support', 'max_size'=>'100', 'allowed_types' => 'jpg|jpeg|png'];
        $this->load->library('upload',$config);
        $upload1='';
        if(!empty($_FILES["image"]["name"])) {  
            if($this->upload->do_upload('image')){ $data = $this->upload->data(); $post['image']=$data["file_name"];}
            else {  $upload1= $this->upload->display_errors();}
        }
        if(!empty($post['answer']) && empty($upload1)){
           $this->supportmodel->insert('reply',$post);
           $this->supportmodel->update('ticket',array('status'=>'Open'),$post['ticket_id']);
            $msg = 'Successfully Submit Reply !'; $color='green';
            $img = '<img src="'.base_url('assets/images/tick-green.jpg').'">';
        }
        else { if(empty($upload1)){ $upload1= 'Please Enter Reply !';} 
           $msg = $upload1;  $color='red';$img = '<img src="'.base_url('assets/images/cross.png').'">';
        }     
        
        $msg1= $img.'<h6 class="text-center mb-3" style="color:'.$color.'">'.$msg.'</h6>';  
        $button = '<a href="'.base_url("support/reply/{$id}").'" class="btn btn-primary">OK</a>'; 
        echo '<div class="modal-content">
                <div class="modal-header"><h4 class="modal-title"><strong> </strong></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></div>             
                <div class="modal-body">
                 <div class="row">
                    <div class="col-lg-12"> <div class="form-group">'.$msg1.'</div></div>                       
                 </div>    
                </div>
                <div class="modal-footer">'.$button.'</div>            
             </div>';
    }
    
    public function submit_rating(){
        $id = $this->input->post('ticket_id'); 
        $post['rating'] = $this->input->post('rating');        
        if(!empty($post['rating'])){ 
            $this->supportmodel->update('ticket',$post,$id); 
             $msg = 'Successfully Submit Rating !'; $color='green';
            $img = '<img src="'.base_url('assets/images/tick-green.jpg').'">';}
        else { 
        $msg = 'Please Enter Rating !';  $color='red';$img = '<img src="'.base_url('assets/images/cross.png').'">';
        }   
        
        $msg1= $img.'<h6 class="text-center mb-3" style="color:'.$color.'">'.$msg.'</h6>';  
        $button = '<a href="'.base_url("support/reply/{$id}").'" class="btn btn-primary">OK</a>'; 
        echo '<div class="modal-content">
                <div class="modal-header"><h4 class="modal-title"><strong> </strong></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></div>             
                <div class="modal-body">
                 <div class="row">
                    <div class="col-lg-12"> <div class="form-group">'.$msg1.'</div></div>                       
                 </div>    
                </div>
                <div class="modal-footer">'.$button.'</div>            
             </div>';
    }
}