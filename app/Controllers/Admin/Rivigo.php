<?php include 'Secure.php';
class Rivigo extends Secure{
    function __construct() {parent::__construct();  }     
    public function index($count=0){  
        if(!in_array("View Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if(!empty($this->input->post('login_id')) && $this->input->post('login_id')!='All'){  
          $login_id = $this->input->post('login_id'); $condition= "login_id='".$login_id."'";
        }
        else if($this->input->post('login_id')=='All'){$condition= " login_id=''";}
        else{$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/rivigo/index";        
        $config["total_rows"] = $this->supportmodel->getRows('rivigo',$condition);
        $config["per_page"] = 12;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('rivigo',$config["per_page"], $page,'ASC',$condition);
        $data['user'] = function($id){
           $regis = $this->supportmodel->select_rows('registration','first,last,username','ASC',array('id'=> $id))[0];
          return  $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last; 
       };
       $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
       $this->load->view('admin/header',['page_title'=>'Rivigo Price']);
       $this->load->view('admin/view_rivigo', $data);
       $this->load->view('admin/footer');
    }
     
    public function import(){ 
      if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
      $this->load->view('admin/header');
      $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
      $data['panel'] = $this->supportmodel->show_condition('b2b-partner','ASC','title like "%Rivigo%"');
      $this->load->view('admin/import_rivigo',$data);
      $this->load->view('admin/footer');
    }
     public function import_matrix(){
        $data = array();
        if($this->input->post('importSubmit')){
            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
            if($this->form_validation->run() == true){
               $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
               if(is_uploaded_file($_FILES['file']['tmp_name'])){
                     $this->load->library('CSVReader');
                     $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);
                     if(!empty($csvData)){
                        foreach($csvData as $row){ $rowCount++;
                            $data = array(
                                'login_id' => $this->input->post('login_id'),
                                'panel' => $this->input->post('panel'),
                                'zone' => $row['Zone'],
                                'N1' => $row['N1'],
                                'N2' => $row['N2'],
                                'N3' => $row['N3'],                               
                                'W1' => $row['W1'],
                                'W2' => $row['W2'],
                                'W3' => $row['W3'],
                                'S1' => $row['S1'],
                                'S2' => $row['S2'],                                
                                'NE1' => $row['NE1'],
                                'NE2' => $row['NE2'],
                                'C' => $row['C'],
                                'E' => $row['E']
                            );
                           $condition = array('zone'=>$row['Zone'],'login_id'=>$data['login_id'],'panel' => $this->input->post('panel'));
                           $prevCount = $this->supportmodel->getRows('rivigo',$condition);
                             if($prevCount > 0){  
                                $update = $this->supportmodel->update_condition('rivigo',$data, $condition);
                                if($update){  $updateCount++; }
                             }
                             else{
                                 $insert = $this->supportmodel->insert('rivigo',$data);
                                 if($insert){ $insertCount++;}
                            }
                        }
                         // Status message with imported data count
                        $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $successMsg = 'Matrix imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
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
        redirect('admin/rivigo/');
    }
   
    public function edit($id){ 
        if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $data['data'] = $this->supportmodel->find('rivigo',$id);
        $data['panel'] = $this->supportmodel->show_condition('b2b-partner','ASC','title like "%Rivigo%"');
        $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $this->load->view('admin/edit_rivigo', $data);
        $this->load->view('admin/footer');
    }
    
    public function update($id){
        $post = $this->input->post();
         unset($post['submit']);
         if($this->supportmodel->update('rivigo',$post,$id)){ 
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/rivigo/');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/rivigo/edit/{$id}");            
        }
    }
     public function delete(){
        $this->supportmodel->delete('rivigo',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/rivigo/');  
    }
    
    //--------------- Zone -----------------//
    
    public function zone($count=0){  
        if(!in_array("View Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if(!empty($this->input->post('state'))){
             $s=$this->input->post('state');
             $condition="state like '%".$s."%'";
        }
        else {$condition= '1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/rivigo/zone";
        $config["total_rows"] = $this->supportmodel->getRows('rivigo_zone',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('rivigo_zone',$config["per_page"], $page,'ASC',$condition);
        $this->load->view('admin/header',['page_title'=>'Rivigo Zone']);
        $this->load->view('admin/view_rzone', $data);
        $this->load->view('admin/footer');
    }   
    public function add_zone(){ 
         if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
      $this->load->view('admin/header');     
      $this->load->view('admin/add_rzone');
      $this->load->view('admin/footer');
    }
    public function insert_zone(){
        $post = $this->input->post();
         unset($post['submit']); 
         if($this->supportmodel->insert('rivigo_zone',$post)){ 
             $this->session->set_flashdata('error','Successfully Added.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/rivigo/zone');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/rivigo/add_zone');            
        }
    }
    
    public function delete_zone(){
        $this->supportmodel->delete('rivigo_zone',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/rivigo/zone');  
    }     
}