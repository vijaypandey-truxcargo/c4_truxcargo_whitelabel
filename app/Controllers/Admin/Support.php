<?php include 'Secure.php';
class Support extends Secure{
    function __construct() {  parent::__construct(); }     
    ///------------- Delhivery Pincode ------------------------///
    public function pincodes($count=0){  
         if(!in_array("View Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if(!empty($this->input->post('pincode'))){ $condition = array('pincode'=> $this->input->post('pincode'));}
         else {$condition='1=1';}          
        $config = array();
        $config["base_url"] = base_url() . "admin/support/pincodes";
        $config["total_rows"] = $this->supportmodel->getRows('pincodes',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
         $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('pincodes',$config["per_page"], $page,'ASC',$condition);
      
        $this->load->view('admin/header',['page_title'=>'Couriers Pincode']);
        $this->load->view('admin/view_pincode', $data);
        $this->load->view('admin/footer');
    }  
    
    public function add_pincode(){   
        if(!in_array("Add Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $this->load->view('admin/add_pincode');
        $this->load->view('admin/footer');
    }
    public function insert_pincode(){
        $post = $this->input->post();
        unset($post['submit']); 
        if($this->supportmodel->insert('pincodes',$post)){ 
             $this->session->set_flashdata('error','Successfully Added.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/support/pincodes');  
        }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/support/add_pincode');            
        }
    }
    
    public function delete_pincode(){
        $this->supportmodel->delete('pincodes',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/support/pincodes');  
    }
     public function edit_pincode($id){ 
          if(!in_array("Add Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
          $this->load->view('admin/header');
        $data = $this->supportmodel->find('pincodes',$id);
        $this->load->view('admin/edit_pincode', compact('data'));
         $this->load->view('admin/footer');
    }
    
    public function update_pincode($id){
        $post = $this->input->post();
         unset($post['submit']);
         if($this->supportmodel->update('pincodes',$post,$id)){ 
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/support/pincodes');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/support/edit_pincode/{$id}");            
        }
    }
    public function import_delivery(){   
        if(!in_array("Add Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $this->load->view('admin/import_delivery');
        $this->load->view('admin/footer');
    }
    public function import_oda(){
         $panel= $this->input->post('panel'); 
        if($panel==10){$update = $this->supportmodel->update_condition('pincodes',array('status10'=>''));}
        else if($panel==8){$update = $this->supportmodel->update_condition('pincodes',array('status8'=>''));}
        else if($panel==6){$update = $this->supportmodel->update_condition('pincodes',array('status6'=>''));}
        else {$update = $this->supportmodel->update_condition('pincodes',array('status'=>''));}
        $memData = array();
        if($this->input->post('importSubmit')){
            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
            if($this->form_validation->run() == true){
             $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
                 if(is_uploaded_file($_FILES['file']['tmp_name'])){
                     $this->load->library('CSVReader');
                     $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);
                     if(!empty($csvData)){
                        foreach($csvData as $row){ $rowCount++;
                        if($panel==10){
                            $memData = array(
                                'pincode' => $row['Pincode'],
                                'oda10' => $row['ODA'],
                                'center' => $row['Center'],
                                'status10' => 'Yes',
                                'city' => $row['City']
                            );                            
                        }
                        else if($panel==8){
                            $memData = array(
                                'pincode' => $row['Pincode'],
                                'oda8' => $row['ODA'],
                                'center' => $row['Center'],
                                'status8' => 'Yes',
                                'city' => $row['City']
                            );
                        }
                        else if($panel==6){
                            $memData = array(
                                'pincode' => $row['Pincode'],
                                'oda6' => $row['ODA'],
                               'center' => $row['Center'],
                                'status6' => 'Yes',
                                'city' => $row['City']
                            );
                        }
                       
                        $condition = array('pincode' => $row['Pincode']);
                             $prevCount = $this->supportmodel->getRows('pincodes',$condition);
                             if($prevCount > 0){  
                                $update = $this->supportmodel->update_condition('pincodes',$memData, $condition);
                                if($update){  $updateCount++; }
                            }else{
                                 $insert = $this->supportmodel->insert('pincodes',$memData);
                                 if($insert){ $insertCount++;}
                            }
                        }
                         // Status message with imported data count
                        $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $successMsg = 'Pincodes imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
                         $this->session->set_flashdata('error', $successMsg);
                         $this->session->set_flashdata('error_class','alert-success');
                    }
                }else{
                    $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                     $this->session->set_flashdata('error_class','alert-danger');
                }
            }else{
                $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
                 $this->session->set_flashdata('error_class','alert-danger');
            }
        }
        redirect('admin/support/import_delivery');
    }
    public function import_city(){
        $memData = array();
        if($this->input->post('importSubmit')){
            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
            if($this->form_validation->run() == true){
             $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
                 if(is_uploaded_file($_FILES['file']['tmp_name'])){
                     $this->load->library('CSVReader');
                     $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);
                     if(!empty($csvData)){
                        foreach($csvData as $row){ $rowCount++;
                            $memData = array(
                                'pincode' => $row['Pincode'],
                                'state' => $row['State'],
                                'city' => $row['City']
                            );  
                            $condition = array('pincode' => $row['Pincode']);
                             $prevCount = $this->supportmodel->getRows('pincodes',$condition);
                             if($prevCount > 0){  
                                $update = $this->supportmodel->update_condition('pincodes',$memData, $condition);
                                if($update){  $updateCount++; }
                            }
                        }
                         // Status message with imported data count
                        $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $successMsg = 'Pincodes imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
                        $this->session->set_flashdata('error', $successMsg);
                        $this->session->set_flashdata('error_class','alert-success');
                    }
                }else{
                    $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                    $this->session->set_flashdata('error_class','alert-danger');
                }
            }else{
                $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
                $this->session->set_flashdata('error_class','alert-danger');
            }
        }
        redirect('admin/support/import_delivery');
    }
     
    ///---------------- Terms ----------------------/////
    public function terms(){    
         if(!in_array("View Additional Section", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
      $data = $this->supportmodel->show('terms');
      $this->load->view('admin/header');
      $this->load->view('admin/view_terms', compact('data'));
      $this->load->view('admin/footer');
    }
    
     public function add_terms(){ 
         if(!in_array("Add Additional Section", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
      $this->load->view('admin/header');
      $this->load->view('admin/add_terms');
      $this->load->view('admin/footer');
    }
    public function insert_terms(){
        $post = $this->input->post();
         unset($post['submit']);
         if($this->supportmodel->insert('terms',$post)){ 
             $this->session->set_flashdata('error','Successfully Added.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/support/terms');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/support/add_terms');            
        }
    }
    
     public function delete_terms(){
        $this->supportmodel->delete('terms',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/support/terms');  
    }
     public function edit_terms($id){ 
         if(!in_array("Add Additional Section", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}         
          $this->load->view('admin/header');
        $data = $this->supportmodel->find('terms',$id);
        $this->load->view('admin/edit_terms', compact('data'));
         $this->load->view('admin/footer');
    }
    
    public function update_terms($id){
        $post = $this->input->post();
         unset($post['submit']);
         if($this->supportmodel->update('terms',$post,$id)){ 
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/support/terms');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/support/edit_terms/{$id}");            
        }
    }
    
    /////------------------- Support Category --------------------////
    public function category($count=0){   
          if(!in_array("View Support", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $config = array();
        $config["base_url"] = base_url() . "admin/support/category";
        $config["total_rows"] = $this->supportmodel->getRows('category');
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
         $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['key'] = $this->supportmodel->show_limit('category',$config["per_page"], $page,'ASC');
      
      $this->load->view('admin/header');
      $this->load->view('admin/view_category', $data);
      $this->load->view('admin/footer');
    }
    
     public function add_category(){    
          if(!in_array("Add Support", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
      $this->load->view('admin/header');
      $this->load->view('admin/add_category');
      $this->load->view('admin/footer');
    }
    public function insert_category(){
        $post = $this->input->post();
         unset($post['submit']);
         if($this->supportmodel->insert('category',$post)){ 
             $this->session->set_flashdata('error','Successfully Added.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/support/category');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/support/add_category');            
        }
    }
    
     public function delete_category(){
        $cat = $this->supportmodel->find('category',$this->input->post('id'))->title;
        $this->supportmodel->delete_condition('subcategory',array('category'=>$cat)); 
        $this->supportmodel->delete('category',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/support/category');  
    }
     public function edit_category($id){ 
        if(!in_array("Add Support", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $data = $this->supportmodel->find('category',$id);
        $this->load->view('admin/edit_category', compact('data'));
        $this->load->view('admin/footer');
    }
    
    public function update_category($id){
        $post = $this->input->post();
        unset($post['submit']);
        if($this->supportmodel->update('category',$post,$id)){ 
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/support/category');  
        }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/support/edit_category/{$id}");            
        }
    }
    
    ///-------------------- Sub Category ----------------------
    public function sub_category($count=0){   
        if(!in_array("View Support", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $config = array();
        $config["base_url"] = base_url() . "admin/support/sub_category";
        $config["total_rows"] = $this->supportmodel->getRows('subcategory');
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['key'] = $this->supportmodel->show_limit('subcategory',$config["per_page"], $page,'ASC');
      
        $this->load->view('admin/header');
        $this->load->view('admin/view_sub_category', $data);
        $this->load->view('admin/footer');
    }
    
    public function add_sub_category(){    
        if(!in_array("Add Support", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $data = $this->supportmodel->show('category','ASC');
        $this->load->view('admin/add_sub_category',['data'=>$data]);
        $this->load->view('admin/footer');
    }
    
    public function insert_sub_category(){
        $post = $this->input->post();
        unset($post['submit']);
        if($this->supportmodel->insert('subcategory',$post)){ 
             $this->session->set_flashdata('error','Successfully Added.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/support/sub_category');  
        }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/support/add_sub_category');            
        }
    }
    
    public function delete_sub_category(){
        $this->supportmodel->delete('subcategory',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/support/sub_category');  
    }
    
    public function edit_sub_category($id){ 
          if(!in_array("Add Support", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
          $this->load->view('admin/header');
        $key['data'] = $this->supportmodel->find('subcategory',$id);
        $key['cat'] = $this->supportmodel->show('category','ASC');
         $this->load->view('admin/edit_sub_category', $key);
         $this->load->view('admin/footer');
    }
    
    public function update_sub_category($id){
        $post = $this->input->post();
         unset($post['submit']);
         if($this->supportmodel->update('subcategory',$post,$id)){ 
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/support/sub_category');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/support/edit_sub_category/{$id}");            
        }
    }
    
    ////----------------------------- Ticket ----------------------------///  
    public function ticket($count=0){  
        if(!in_array("View Support", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if(!empty($this->input->post('search'))){$tno = $this->input->post('search'); $condition=array('status'=>'Open','tno'=>$tno);} else{$condition= array('status'=>'Open');}
        $config = array();
        $config["base_url"] = base_url() . "admin/support/ticket";
        $config["total_rows"] = $this->supportmodel->getRows('ticket',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['open'] = $this->supportmodel->show_limit('ticket',$config["per_page"], $page,'DESC',$condition);
        $data['getName']=function($id){
           $data =$this->supportmodel->find('registration',$id);           
           return $data->first.$data->last.'<br><b>'.$data->username.'</b>';
        };
        $this->load->view('admin/header',['page_title'=>'Support Ticket']);
        $this->load->view('admin/all_ticket', $data);
        $this->load->view('admin/footer');
    } 
    
    public function cancel($count=0){  
        if(!in_array("View Support", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if(!empty($this->input->post('search'))){$tno = $this->input->post('search'); $condition=array('status'=>'Open','tno'=>$tno);}
        else{$condition= "status!='Closed' and (subject like '%Cancel%' or detail like '%Cancel%')";}
        $config = array();
        $config["base_url"] = base_url() . "admin/support/cancel";
        $config["total_rows"] = $this->supportmodel->getRows('ticket',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['open'] = $this->supportmodel->show_limit('ticket',$config["per_page"], $page,'DESC',$condition);
        $data['getName']=function($id){
           $data =$this->supportmodel->find_col('registration','first,last,username',$id);           
           return $data->first.$data->last.'<br><b>'.$data->username.'</b>';
        };
        $this->load->view('admin/header',['page_title'=>'Support Ticket']);
        $this->load->view('admin/ticket_cancel', $data);
        $this->load->view('admin/footer');
    } 
    
    public function pending($count=0){  
        if(!in_array("View Support", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if(!empty($this->input->post('search'))){$tno = $this->input->post('search'); $condition=array('status'=>'Pending','tno'=>$tno);} else{$condition= array('status'=>'Pending');}

        $config = array();
        $config["base_url"] = base_url() . "admin/support/pending";
        $config["total_rows"] = $this->supportmodel->getRows('ticket',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['pending'] = $this->supportmodel->show_limit('ticket',$config["per_page"], $page,'DESC',$condition);
        $data['getName']=function($id){
           $data =$this->supportmodel->find_col('registration','first,last,username',$id);           
           return $data->first.$data->last.'<br><b>'.$data->username.'</b>';
        };
        $this->load->view('admin/header',['page_title'=>'Support Ticket']);
        $this->load->view('admin/ticket_pending', $data);
        $this->load->view('admin/footer');
    } 
    
    public function closed($count=0){  
        if(!in_array("View Support", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if(!empty($this->input->post('search'))){$tno = $this->input->post('search'); $condition=array('status'=>'Closed','tno'=>$tno);} else{$condition= array('status'=>'Closed');}
 
        $config = array();
        $config["base_url"] = base_url() . "admin/support/closed";
        $config["total_rows"] = $this->supportmodel->getRows('ticket',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['closed'] = $this->supportmodel->show_limit('ticket',$config["per_page"], $page,'DESC',$condition);
        $data['getName']=function($id){
           $data =$this->supportmodel->find_col('registration','first,last,username',$id);           
           return $data->first.$data->last.'<br><b>'.$data->username.'</b>';
        };
        $this->load->view('admin/header',['page_title'=>'Support Ticket']);
        $this->load->view('admin/ticket_closed', $data);
        $this->load->view('admin/footer');
    } 
    
    public function reply(){
        if(!in_array("Add Support", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $id = $this->input->post('id');
        $condition = array('id' => $id);
        $data = $this->supportmodel->search('ticket',$condition); 
        if($data->status=='Open'){ $se = '<option value="Open">Open</option>  
                                <option value="Pending">Pending</option>  
                                <option value="Closed">Closed</option>  ';}
                   else {$se = '<option value="Pending">Pending</option>  
                                <option value="Closed">Closed</option>  ';}             
        echo '<div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong id="show1"> Request ID : #'.$data->tno.'</strong></h4>
            </div>';
        echo ' <div class="modal-body"> 
                   <div class="row">                                        
                        <div class="col-md-12">                          
                         <label class=" mt-20">Status</label>
                          <select class="form-control form-white" name="status" id="status" required="required">'.$se.'
                            </select>
                            <span class="alert-danger mt-20" id="error"></span>
                        </div>
                    </div>                
            </div>';
        echo ' <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                 <input type="button" onclick="submit('.$data->id.')" value="Submit" class="btn btn-primary">
            </div>';
        
    }
    
    public function submit(){
       $post['status'] = $this->input->post('status');
       $id = $this->input->post('id');        
       $this->supportmodel->update('ticket',$post,$id);
       echo 'Successfully Updated.';
    }
    
    public function reopen(){
        $post['status'] = 'Open';
        $id = $this->input->post('id');
        $this->supportmodel->update('ticket',$post,$id);
        $this->session->set_flashdata('error','Successfully Updated.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/support/closed'); 
    }
    
    public function submit_reply(){
        $post['ticket_id'] = $this->input->post('ticket_id'); 
        $post['user'] = $this->input->post('user'); 
        $post['answer'] = $this->input->post('answer');
        $post['date'] = date('Y-m-d H:i:s');
        $config =['upload_path' => './uploads/support', 'max_size'=>'100', 'allowed_types' => 'jpg|jpeg|png|gif|docx|pdf|csv|xlsx'];
        $this->load->library('upload',$config);
        $upload1='';
        if(!empty($_FILES["image"]["name"])) {
            if($this->upload->do_upload('image')){ $data = $this->upload->data();  $post['image']=$data["file_name"]; }
            else {  $upload1= $this->upload->display_errors();}
        } 
        if(!empty($post['answer'])  && empty($upload1)){ $this->supportmodel->insert('reply',$post); echo 'Successfully Submit Reply !';  }
        else {  if(empty($upload1)){ $upload1= 'Please Enter Reply !';} echo $upload1;}      
    }
    
    public function reply_ticket($id){
        if(!in_array("View Support", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header'); 
        $key['data'] = $this->supportmodel->search('ticket',array('id'=> $id));
        $key['reply'] = $this->supportmodel->show_condition('reply','ASC',array('ticket_id'=> $id));
        $key['getName']=function($id){
           $data =$this->supportmodel->find_col('registration','username',$id);           
           return '<b>'.$data->username.'</b>';
        };
        $this->load->view('admin/ticket_reply',$key);      
        $this->load->view('admin/footer');      
    }   
    
    public function markall() {
        $id = $this->input->post('id');
        $post['status'] = $this->input->post('status');
        foreach ($id as $id){$this->supportmodel->update('ticket',$post,$id); }
        echo 'Successfully Updated.';
    }

    public function pincode_check(){
        $pincode = $this->input->post('pincode');
        $condition = array('pincode' => $pincode);
        echo $num = $this->supportmodel->getRows('pincodes',$condition);
    }
          
     ////---------------------- Rivigo Pincode ----------------///
    public function pincodes_rivigo($count=0){  
        if(!in_array("View Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if(!empty($this->input->post('pincode'))){ $condition = array('pincode'=> $this->input->post('pincode'));}
        else {$condition='1=1';}          
        $config = array();
        $config["base_url"] = base_url() . "admin/support/pincodes_rivigo";
        $config["total_rows"] = $this->supportmodel->getRows('rivigopin',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
         $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('rivigopin',$config["per_page"], $page,'ASC',$condition);
      
        $this->load->view('admin/header',['page_title'=>'Rivigo Pincode']);
        $this->load->view('admin/view_fedexpin', $data);
        $this->load->view('admin/footer');
    } 
    
    public function add_rivigopin(){   
        if(!in_array("Add Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'Add Rivigo Pincode']);
        $this->load->view('admin/add_fedexpin');
        $this->load->view('admin/footer');
    }
    
    public function insert_rivigopin(){
        $post = $this->input->post();
        unset($post['submit']); 
        if($this->supportmodel->insert('rivigopin',$post)){ 
             $this->session->set_flashdata('error','Successfully Added.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/support/pincodes_rivigo');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/support/add_rivigopin');            
        }
    }
    
    public function delete_rivigopin(){
        $this->supportmodel->delete('rivigopin',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/support/pincodes_rivigo');  
    }
    public function edit_rivigopin($id){ 
        if(!in_array("Add Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'Edit Rivigo Pincode']);
        $data = $this->supportmodel->find('rivigopin',$id);
        $this->load->view('admin/edit_fedexpin', compact('data'));
        $this->load->view('admin/footer');
    }
    
    public function update_rivigopin($id){
        $post = $this->input->post();
        unset($post['submit']);
       if($this->supportmodel->update('rivigopin',$post,$id)){ 
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/support/pincodes_rivigo');  
        }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/support/edit_rivigopin/{$id}");            
        }
    }
     
    public function import_rivigopin(){
         $memData = array();
         if($this->input->post('importSubmit')){
            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
             if($this->form_validation->run() == true){
              $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
                 if(is_uploaded_file($_FILES['file']['tmp_name'])){
                     $this->load->library('CSVReader');
                     $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);
                     if(!empty($csvData)){
                        foreach($csvData as $row){ $rowCount++;
                            $memData = array(
                                'pincode' => $row['Pincode'],
                                 'pickup' => $row['Pickup'],
                                 'delivery' => $row['Delivery']
                            );
                              $condition = array('pincode' => $row['Pincode']);
                             $prevCount = $this->supportmodel->getRows('rivigopin',$condition);
                             if($prevCount > 0){  
                                  $update = $this->supportmodel->update_condition('rivigopin',$memData, $condition);
                                   if($update){  $updateCount++; }
                             }else{
                                 $insert = $this->supportmodel->insert('rivigopin',$memData);
                                 if($insert){ $insertCount++;}
                            }
                        }
                         // Status message with imported data count
                        $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $successMsg = 'Pincodes imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
                         $this->session->set_flashdata('error', $successMsg);
                         $this->session->set_flashdata('error_class','alert-success');
                    }
                }else{
                    $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                     $this->session->set_flashdata('error_class','alert-danger');
                }
            }else{
                $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
                 $this->session->set_flashdata('error_class','alert-danger');
            }
        }
        redirect('admin/support/pincodes_rivigo');
    }
    
    
     ////---------------------- Oxygen Pincode ----------------///
    public function oxygen($count=0){  
        if(!in_array("View Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if(!empty($this->input->post('pincode'))){ $condition = array('pincode'=> $this->input->post('pincode'));}
        else {$condition='1=1';}          
        $config = array();
        $config["base_url"] = base_url() . "admin/support/oxygen";
        $config["total_rows"] = $this->supportmodel->getRows('oxygen',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('oxygen',$config["per_page"], $page,'ASC',$condition);
      
        $this->load->view('admin/header',['page_title'=>'Oxygen Pincodes']);
        $this->load->view('admin/view_oxygen', $data);
        $this->load->view('admin/footer');
    }     
    
    public function import_oxygen(){
        $memData = array();
        if($this->input->post('importSubmit')){
            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
             if($this->form_validation->run() == true){
              $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
                 if(is_uploaded_file($_FILES['file']['tmp_name'])){
                     $this->load->library('CSVReader');
                     $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);
                     if(!empty($csvData)){
                        foreach($csvData as $row){ $rowCount++;
                            $memData = array(
                                'pincode' => $row['Pincode'],
                                 'state' => $row['State'],
                                 'zone' => $row['Zone'],
                                 'oda' => $row['ODA']
                            );
                              $condition = array('pincode' => $row['Pincode']);
                             $prevCount = $this->supportmodel->getRows('oxygen',$condition);
                             if($prevCount > 0){  
                                  $update = $this->supportmodel->update_condition('oxygen',$memData, $condition);
                                   if($update){  $updateCount++; }
                             }else{
                                 $insert = $this->supportmodel->insert('oxygen',$memData);
                                 if($insert){ $insertCount++;}
                            }
                        }
                         // Status message with imported data count
                        $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $successMsg = 'Pincodes imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
                         $this->session->set_flashdata('error', $successMsg);
                         $this->session->set_flashdata('error_class','alert-success');
                    }
                }else{
                    $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                     $this->session->set_flashdata('error_class','alert-danger');
                }
            }else{
                $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
                 $this->session->set_flashdata('error_class','alert-danger');
            }
        }
        redirect('admin/support/oxygen');
    }
    public function delete_oxygen(){
        $this->supportmodel->delete('oxygen',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/support/oxygen');  
    } 
    
     ////---------------------- Oxygen Pincode ----------------///
    public function ekart($count=0){  
        if(!in_array("View Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if(!empty($this->input->post('pincode'))){ $condition = array('pincode'=> $this->input->post('pincode'));}
        else {$condition='1=1';}          
        $config = array();
        $config["base_url"] = base_url() . "admin/support/ekart";
        $config["total_rows"] = $this->supportmodel->getRows('ekart',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('ekart',$config["per_page"], $page,'ASC',$condition);
      
        $this->load->view('admin/header',['page_title'=>'Ekart Pincodes']);
        $this->load->view('admin/view_ekart', $data);
        $this->load->view('admin/footer');
    }     
    
    public function import_ekart(){
        $memData = array();
        if($this->input->post('importSubmit')){
            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
             if($this->form_validation->run() == true){
              $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
                 if(is_uploaded_file($_FILES['file']['tmp_name'])){
                     $this->load->library('CSVReader');
                     $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);
                     if(!empty($csvData)){
                        foreach($csvData as $row){ $rowCount++;
                            $memData = array(
                                'pincode' => $row['Pincode'],
                                 'state' => $row['State'],
                                 'city' => $row['City'],
                                 'oda' => $row['ODA']
                            );
                              $condition = array('pincode' => $row['Pincode']);
                             $prevCount = $this->supportmodel->getRows('ekart',$condition);
                             if($prevCount > 0){  
                                  $update = $this->supportmodel->update_condition('ekart',$memData, $condition);
                                   if($update){  $updateCount++; }
                             }else{
                                 $insert = $this->supportmodel->insert('ekart',$memData);
                                 if($insert){ $insertCount++;}
                            }
                        }
                         // Status message with imported data count
                        $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $successMsg = 'Pincodes imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
                         $this->session->set_flashdata('error', $successMsg);
                         $this->session->set_flashdata('error_class','alert-success');
                    }
                }else{
                    $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                     $this->session->set_flashdata('error_class','alert-danger');
                }
            }else{
                $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
                 $this->session->set_flashdata('error_class','alert-danger');
            }
        }
        redirect('admin/support/ekart');
    }
    public function delete_ekart(){
        $this->supportmodel->delete('ekart',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/support/ekart');  
    } 
     
    ////---------------------- amazon Pincode ----------------///
    public function amazon_pins($count=0){  
        if(!in_array("View Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if(!empty($this->input->post('pincode'))){ $condition = array('pincode'=> $this->input->post('pincode'));}
        else {$condition='1=1';}          
        $config = array();
        $config["base_url"] = base_url() . "admin/support/amazon_pins";
        $config["total_rows"] = $this->supportmodel->getRows('amazon',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('amazon',$config["per_page"], $page,'ASC',$condition);
      
        $this->load->view('admin/header',['page_title'=>'Amazon Pincodes']);
        $this->load->view('admin/amazon', $data);
        $this->load->view('admin/footer');
    }
    public function import_amazon(){
         $memData = array();
         if($this->input->post('importSubmit')){
            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
             if($this->form_validation->run() == true){
              $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
                 if(is_uploaded_file($_FILES['file']['tmp_name'])){
                     $this->load->library('CSVReader');
                     $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);
                     if(!empty($csvData)){
                        foreach($csvData as $row){ $rowCount++;
                            $memData = array(
                                 'pincode' => $row['Pincode'],
                                 'city' => $row['City'],
                                 'state' => $row['State'],
                                  'center' => strtoupper($row['Center'])
                            );
                              $condition = array('pincode' => $row['Pincode']);
                             $prevCount = $this->supportmodel->getRows('amazon',$condition);
                             if($prevCount > 0){  
                                  $update = $this->supportmodel->update_condition('amazon',$memData, $condition);
                                   if($update){  $updateCount++; }
                             }else{
                                 $insert = $this->supportmodel->insert('amazon',$memData);
                                 if($insert){ $insertCount++;}
                            }
                        }
                        $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $successMsg = 'Pincodes imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
                        $this->session->set_flashdata('error', $successMsg);
                        $this->session->set_flashdata('error_class','alert-success');
                    }
                }else{
                    $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                     $this->session->set_flashdata('error_class','alert-danger');
                }
            }else{
                $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
                 $this->session->set_flashdata('error_class','alert-danger');
            }
        }
        redirect('admin/support/amazon_pins');
    }
    
    public function delete_amazon(){
        $this->supportmodel->delete('amazon',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/support/amazon_pins');  
    }  
    
    ////--------------------- Pincode Report -------------------///
    
   public function report(){
        $table = $this->input->post('table'); 
          $key  =   $this->supportmodel->show($table,'ASC'); 
        if($table=='pincodes'){
           echo '<table class="table table-bordered" id="report"> <tr>
                  <th>Pincode</th>
                    <th>City </th>
                    <th>State</th>
                    <th>Dispatched Center</th>
                    <th>ODA (Delhivery Economy)</th>
                    <th>Serviceablity (Delhivery Economy)</th>
                    <th>ODA (Delhivery Cargo)</th>
                    <th>Serviceablity (Delhivery Cargo)</th>
                    <th>ODA (Delhivery Lite)</th>
                    <th>Serviceablity (Delhivery Lite)</th>  </tr>'; 
           foreach ($key as $key){  
            echo '<tr>  
                    <td>'.$key->pincode.'</td>
                    <td>'.str_replace(',',' ',$key->city).'</td>
                    <td>'.str_replace(',',' ',$key->state).'</td>
                    <td>'.str_replace(',',' ',$key->center).'</td>
                    <td>'.$key->oda10.'</td>
                    <td>'.$key->status10.'</td>  
                    <td>'.$key->oda8.'</td>
                    <td>'.$key->status8.'</td>  
                    <td>'.$key->oda6.'</td>
                    <td>'.$key->status6.'</td>    
                </tr>  ';
           }
        }
        else if($table=='oxygen'){
           echo '<table class="table table-bordered" id="report"> <tr>
                  <th>Pincode</th>
                    <th>Zone </th>
                    <th>State</th>
                    <th>ODA</th> </tr>'; 
           foreach ($key as $key){  
            echo '<tr>  
                    <td>'.$key->pincode.'</td>
                    <td>'.str_replace(',',' ',$key->zone).'</td>
                    <td>'.str_replace(',',' ',$key->state).'</td>>
                    <td>'.$key->oda.'</td>    
                </tr>  ';
           }
        }
        else if($table=='ekart'){
           echo '<table class="table table-bordered" id="report"> <tr>
                  <th>Pincode</th>
                    <th>City </th>
                    <th>State</th>
                    <th>ODA</th> </tr>'; 
           foreach ($key as $key){  
            echo '<tr>  
                    <td>'.$key->pincode.'</td>
                    <td>'.str_replace(',',' ',$key->city).'</td>
                    <td>'.str_replace(',',' ',$key->state).'</td>>
                    <td>'.$key->oda.'</td>    
                </tr>  ';
           }
        }
        else {
            echo '<table class="table table-bordered" id="report"> <tr>
                   <th>Pincode</th>
                  <th> Pickup</th>
                  <th> Delhivery</th></tr>'; 
              foreach ($key as $key){  
              echo '<tr>
                    <td>'.$key->pincode.'</b></td>
                    <td>'.$key->pickup.'</td>
                    <td>'.$key->delhivery.'</td>  
                </tr>  ';
             }
        }
         echo '</table>';
         $this->csv();
   } 
}