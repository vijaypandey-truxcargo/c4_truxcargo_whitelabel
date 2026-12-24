<?php include 'Secure.php';
class Vxpress extends Secure{
    function __construct() { parent::__construct(); }
     
    public function index($count=0){  
        if(!in_array("View Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
           if(!empty($this->input->post('login_id')) && $this->input->post('login_id')!='All'){  
             $login_id = $this->input->post('login_id'); $condition= "login_id='".$login_id."'";
        }
        else if($this->input->post('login_id')=='All'){$condition= " login_id=''";}
        else{$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/vxpress/index";        
        $config["total_rows"] = $this->supportmodel->getRows('vxpress',$condition);
        $config["per_page"] = 11;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('vxpress',$config["per_page"], $page,'ASC',$condition);
        $data['user'] = function($id){
           $regis = $this->supportmodel->select_rows('registration','first,last,username','ASC',array('id'=> $id))[0];
          return  $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last; 
       };
       $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
      $this->load->view('admin/header',['page_title'=>'vxpress Price']);
      $this->load->view('admin/view_vxpress', $data);
      $this->load->view('admin/footer');
    }
     
    public function import(){ 
      if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
      $this->load->view('admin/header');
      $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
      $data['panel'] = $this->supportmodel->show_condition('b2b-partner','ASC','title like "%Vxpress%"');
      $this->load->view('admin/import_vxpress',$data);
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
                                'G1' => $row['G1'],
                                'G2' => $row['G2'],
                                'M1' => $row['M1'],
                                'M2' => $row['M2'],
                                'G3' => $row['G3'],
                                'C1' => $row['C1'],
                                'C2' => $row['C2'],
                                'S1' => $row['S1'],
                                'S2' => $row['S2'],   
                                'S3' => $row['S3'], 
                                'E1' => $row['E1'],
                                'E2' => $row['E2'],   
                                'NE1' => $row['NE1'],
                                'NE2' => $row['NE2'],
                                'NE3' => $row['NE3']                                
                            );
                           $condition = array('zone'=>$row['Zone'],'login_id'=>$data['login_id'],'panel'=>$this->input->post('panel'));
                           $prevCount = $this->supportmodel->getRows('vxpress',$condition); 
                             if($prevCount > 0){  
                                $update = $this->supportmodel->update_condition('vxpress',$data, $condition);
                                if($update){  $updateCount++; }
                             }
                             else{
                                 $insert = $this->supportmodel->insert('vxpress',$data);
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
        redirect('admin/vxpress/');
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
        $config["base_url"] = base_url() . "admin/vxpress/zone";
        $config["total_rows"] = $this->supportmodel->getRows('vxpress_zone',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('vxpress_zone',$config["per_page"], $page,'ASC',$condition);
        $this->load->view('admin/header',['page_title'=>'vxpress Zone']);
        $this->load->view('admin/view_vzone', $data);
        $this->load->view('admin/footer');
    }   
    public function add_zone(){ 
        if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');     
        $this->load->view('admin/add_vzone');
        $this->load->view('admin/footer');
    }
    public function insert_zone(){
        $post = $this->input->post();
         unset($post['submit']); 
         if($this->supportmodel->insert('vxpress_zone',$post)){ 
             $this->session->set_flashdata('error','Successfully Added.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/vxpress/zone');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/vxpress/add_zone');            
        }
    }
    
    public function delete_zone(){
        $this->supportmodel->delete('vxpress_zone',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/vxpress/zone');  
    }     
}