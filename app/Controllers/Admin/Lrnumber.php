<?php include 'Secure.php';
class Lrnumber extends Secure{
    function __construct() { parent::__construct(); }
     
    public function index($count=0){  
        if(!in_array("View LR Number", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if(!empty($this->input->post('lr'))){ $condition = array('lr'=> $this->input->post('lr'));}
         else {$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/lrnumber/index";
        $config["total_rows"] = $this->supportmodel->getRows('lrnumber',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('lrnumber',$config["per_page"], $page,'ASC',$condition);
      
      $this->load->view('admin/header',['page_title'=>'LR Number']);
      $this->load->view('admin/view_lr', $data);
      $this->load->view('admin/footer');
    }
    
    public function add(){   
      if(!in_array("Add LR Number", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
      $this->load->view('admin/header');
      $this->load->view('admin/add_lr');
      $this->load->view('admin/footer');
    }
    public function insert(){  
        $start = $this->input->post('start');
        $end = $this->input->post('end');
        $post['status'] = 1;
        $post['add_by'] = $this->session->userdata('admin_user')->userName;
        $k=0;
        for($i=$start;$i<=$end;$i++){$k++;
            if($k<101){
            $post['lr']=$i;
            $insert = $this->supportmodel->insert('lrnumber',$post);
            }
            else { break;}
        }
        if($insert){ 
             $this->session->set_flashdata('error','Successfully Added.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/lrnumber/');  
        }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/lrnumber/add');            
         }
       
    }
    public function delete(){
        $this->supportmodel->delete('lrnumber',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/lrnumber/');  
    }
     public function edit($id){ 
         if(!in_array("Add LR Number", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
          $this->load->view('admin/header');
        $data = $this->supportmodel->find('lrnumber',$id);
        $this->load->view('admin/edit_lr', compact('data'));
         $this->load->view('admin/footer');
    }
    
    public function update($id){
         $post['lr'] = $this->input->post('lr');
         if($this->supportmodel->update('lrnumber',$post,$id)){ 
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/lrnumber/');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/lrnumber/edit/{$id}");            
        }
    } 
    public function oxygen($count=0){  
        if(!in_array("View LR Number", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if(!empty($this->input->post('lr'))){ $condition = array('lr'=> $this->input->post('lr'));}
         else {$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/lrnumber/oxygen";
        $config["total_rows"] = $this->supportmodel->getRows('oxylr',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('oxylr',$config["per_page"], $page,'ASC',$condition);
      
      $this->load->view('admin/header',['page_title'=>'Oxygen LR Number']);
      $this->load->view('admin/oxygen_lr', $data);
      $this->load->view('admin/footer');
    }
     public function delete_oxygen(){
        $this->supportmodel->delete('oxylr',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/lrnumber/oxygen');  
    }
    
    public function import_multi(){
        $memData = array();
        if($this->input->post('importSubmit')){
            $table= $this->input->post('table');
            $page= $this->input->post('page');
           
            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
             if($this->form_validation->run() == true){
                $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
                 if(is_uploaded_file($_FILES['file']['tmp_name'])){
                     $this->load->library('CSVReader');
                     $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);
                     if(!empty($csvData)){
                        foreach($csvData as $row){ $rowCount++;
                         if($table=='truxwaybill'){  $memData = array('waybill' => $row['Waybill']);}
                         else{   $memData = array('lr' => $row['LR']);}
                             $prevCount = $this->supportmodel->getRows($table,$memData);
                             if($prevCount > 0){ $updateCount++; }                                  
                            else{
                                 $insert = $this->supportmodel->insert($table,$memData);
                                 if($insert){ $insertCount++;}
                            }
                        }
                        $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $successMsg = 'Series imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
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
        redirect("admin/lrnumber/{$page}");
    }
    
    public function dtdc($count=0){  
        if(!in_array("View LR Number", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if(!empty($this->input->post('lr'))){ $condition = array('lr'=> $this->input->post('lr'));}
         else {$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/lrnumber/dtdc";
        $config["total_rows"] = $this->supportmodel->getRows('dtdclr',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('dtdclr',$config["per_page"], $page,'ASC',$condition);
      
      $this->load->view('admin/header',['page_title'=>'DTDC LR Number']);
      $this->load->view('admin/dtdc_lr', $data);
      $this->load->view('admin/footer');
    }
     public function delete_dtdc(){
        $this->supportmodel->delete('dtdclr',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/lrnumber/dtdc');  
    }
    public function gati_lr($count=0){  
        if(!in_array("View LR Number", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if(!empty($this->input->post('lr'))){ $condition = array('lr'=> $this->input->post('lr'));}
         else {$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/lrnumber/gati_lr";
        $config["total_rows"] = $this->supportmodel->getRows('truxlr',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('truxlr',$config["per_page"], $page,'ASC',$condition);
      
      $this->load->view('admin/header',['page_title'=>'Gati LR Number']);
      $this->load->view('admin/gati_lr', $data);
      $this->load->view('admin/footer');
    }
     public function delete_gatilr(){
        $this->supportmodel->delete('truxlr',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/lrnumber/gati_lr');  
    }
     public function gati_waybill($count=0){  
        if(!in_array("View LR Number", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if(!empty($this->input->post('lr'))){ $condition = array('waybill'=> $this->input->post('lr'));}
         else {$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/lrnumber/gati_waybill";
        $config["total_rows"] = $this->supportmodel->getRows('truxwaybill',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('truxwaybill',$config["per_page"], $page,'ASC',$condition);
      
      $this->load->view('admin/header',['page_title'=>'Gati Waybill Number']);
      $this->load->view('admin/gati_waybill', $data);
      $this->load->view('admin/footer');
    }
     public function delete_gatiwaybill(){
        $this->supportmodel->delete('truxwaybill',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/lrnumber/gati_waybill');  
    }
}