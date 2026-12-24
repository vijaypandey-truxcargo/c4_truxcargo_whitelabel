<?php include 'Secure.php';
class Oxygen extends Secure{
    function __construct() {parent::__construct(); }
     
    public function index($count=0){  
        if(!in_array("View Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
           $condition='1=1';
           if(!empty($this->input->post('login_id')) && $this->input->post('login_id')!='All'){ 
              $login_id = $this->input->post('login_id'); $condition= "login_id='".$login_id."'";
          }
        $config = array();
        $config["base_url"] = base_url() . "admin/Oxygen/index";
        
        $config["total_rows"] = $this->supportmodel->getRows('oxy',$condition);
        $config["per_page"] = 20;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('oxy',$config["per_page"], $page,'ASC',$condition);
        $data['user'] = function($id){
           $regis = $this->supportmodel->select_rows('registration','first,last,username','ASC',array('id'=> $id))[0];
          return  $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last; 
       };
       $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
       $this->load->view('admin/header',['page_title'=>'Oxygen Price']);
       $this->load->view('admin/view_oxy', $data);
       $this->load->view('admin/footer');
    }
    
    public function import(){ 
        if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'Oxygen Price List']);
        $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $this->load->view('admin/import_oxy',$data);
        $this->load->view('admin/footer');
    }
     public function import_matrix(){
        $data = array();
        if($this->input->post('importSubmit')){
            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
            echo $this->form_validation->run();
            if($this->form_validation->run() == true){ 
               $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
               if(is_uploaded_file($_FILES['file']['tmp_name'])){
                     $this->load->library('CSVReader');
                     $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);
                     if(!empty($csvData)){
                        foreach($csvData as $row){ $rowCount++;
                            $data = array(
                                'login_id' => $this->input->post('login_id'),
                                'zone' => $row['Zone'],
                                'N1' => $row['N1'],
                                'N2' => $row['N2'],                              
                                'W' => $row['W'],
                                'S' => $row['S'],
                                'C' => $row['C']
                            );
                           $condition = array('zone'=>$row['Zone'],'login_id'=>$data['login_id']);
                           $prevCount = $this->supportmodel->getRows('oxy',$condition);
                             if($prevCount > 0){  
                                $update = $this->supportmodel->update_condition('oxy',$data, $condition);
                                if($update){  $updateCount++; }
                             }
                             else{
                                 $insert = $this->supportmodel->insert('oxy',$data);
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
        redirect('admin/oxygen/import');
    }
   
    public function edit($id){ 
        if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $data['data'] = $this->supportmodel->find('oxy',$id);
        $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $this->load->view('admin/edit_oxy', $data);
        $this->load->view('admin/footer');
    }
    
    public function update($id){
        $post = $this->input->post();
         unset($post['submit']);
         if($this->supportmodel->update('oxy',$post,$id)){ 
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/oxygen/');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/oxygen/edit/{$id}");            
        }
    }
     public function delete(){
        $this->supportmodel->delete('oxy',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/oxygen/');  
    }
    //--------------- Oxygen Zone -----------------//
    
    public function zone($count=0){  
         if(!in_array("View Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if(!empty($this->input->post('state'))){
             $s=$this->input->post('state');
             $condition="city like '%".$s."%' or state like '%".$s."%'";
         }
         else {$condition= '1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/oxygen/zone";
        $config["total_rows"] = $this->supportmodel->getRows('oxy_zone',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('oxy_zone',$config["per_page"], $page,'ASC',$condition);
        $this->load->view('admin/header',['page_title'=>'Oxygen Zone']);
        $this->load->view('admin/view_ozone', $data);
        $this->load->view('admin/footer');
    }   
    public function add_zone(){ 
         if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
      $this->load->view('admin/header');     
      $this->load->view('admin/add_ozone');
      $this->load->view('admin/footer');
    }
    public function insert_zone(){
        $post = $this->input->post();
         unset($post['submit']); 
         if($this->supportmodel->insert('oxy_zone',$post)){ 
             $this->session->set_flashdata('error','Successfully Added.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/oxygen/zone');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/oxygen/add_zone');            
        }
    }
      
    public function delete_zone(){
        $this->supportmodel->delete('oxy_zone',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/oxygen/zone');  
    }    
}