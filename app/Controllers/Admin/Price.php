<?php include 'Secure.php';
class Price extends Secure{
    function __construct() {
        parent::__construct();
        $this->load->model('admin/supportmodel');
        $this->load->helper('file');
    }
     
    public function index($count=0){  
         if(!in_array("View Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $config = array();
        $config["base_url"] = base_url() . "admin/price/index";
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
             $this->session->set_userdata('apply','apply');
             $condition='1=1';
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
          }
          else { $condition='1=1';}
        $config["total_rows"] = $this->supportmodel->getRows('price',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
         $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('price',$config["per_page"], $page,'ASC',$condition);
        $data['user'] = function($id){
           $regis = $this->supportmodel->select_rows('registration','first,last,username','ASC',array('id'=> $id))[0];
         return  $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last; 
       };
      $this->load->view('admin/header',['page_title'=>'Price List']);
      $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
      $this->load->view('admin/view_price', $data);
      $this->load->view('admin/footer');
    }
    
    public function add(){ 
         if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
      $this->load->view('admin/header');
      $data['panel'] = $this->supportmodel->show_condition('b2b-partner','ASC');
      $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
      $this->load->view('admin/add_price',$data);
      $this->load->view('admin/footer');
    }
    public function insert(){
        $post = $this->input->post();
         unset($post['submit']); 
         if($this->supportmodel->insert('price',$post)){ 
             $this->session->set_flashdata('error','Successfully Added.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/price/');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/price/add');            
        }
    }
    public function delete(){
        $this->supportmodel->delete('price',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/price/');  
    }
     public function edit($id){ 
          if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
          $this->load->view('admin/header');
        $data['data'] = $this->supportmodel->find('price',$id);
          $data['panel'] = $this->supportmodel->show_condition('b2b-partner','ASC');
      $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $this->load->view('admin/edit_price', $data);
         $this->load->view('admin/footer');
    }
    
    public function update($id){
        $post = $this->input->post();
         unset($post['submit']);
         if($this->supportmodel->update('price',$post,$id)){ 
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/price/');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/price/edit/{$id}");            
        }
    }
      
     public function import(){ 
         if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
      $this->load->view('admin/header');
      $data['panel'] = $this->supportmodel->show_condition('b2b-partner','ASC');
      $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
      $this->load->view('admin/import_matrix5',$data);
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
                        foreach($csvData as $row){ 
                        if(!empty($row['Zone'])){$rowCount++; 
                            $data = array(
                                'panel' => $this->input->post('panel'),
                                'login_id' => $this->input->post('login_id'),
                                'zone' => $row['Zone'],
                                'North' => $row['North'],
                                'West' => $row['West'],
                                'South' => $row['South'],
                                'East' => $row['East'],
                                'NorthEast' => $row['North East']
                             );
                           $condition = array('panel' => $data['panel'],'zone'=>$row['Zone'],'login_id'=>$data['login_id']);
                           $prevCount = $this->supportmodel->getRows('price',$condition);
                             if($prevCount > 0){  
                                $update = $this->supportmodel->update_condition('price',$data, $condition);
                                if($update){  $updateCount++; }
                             }
                             else{
                                 $insert = $this->supportmodel->insert('price',$data);
                                 if($insert){ $insertCount++;}
                            }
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
        redirect('admin/price/');
    }  
    
    /////---------- bluedart ---------------------//
    public function bluedart($count=0){  
         if(!in_array("View Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $config = array();
        $config["base_url"] = base_url() . "admin/price/bluedart";
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
             $this->session->set_userdata('apply','apply');
             $condition='1=1';
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
        }
        else { $condition='1=1';}
        $config["total_rows"] = $this->supportmodel->getRows('bluedart_zone_price',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
         $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('bluedart_zone_price',$config["per_page"], $page,'ASC',$condition);
        $data['user'] = function($id){
            $regis = $this->supportmodel->select_rows('registration','first,last,username','ASC',array('id'=> $id))[0];
            return  $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last; 
        };
        $this->load->view('admin/header',['page_title'=>'Bluedart Price List']);
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
        $data['vendors'] = array_column($this->bluedartAccounts(false), null, 'id');
        $this->load->view('admin/bluedart_price', $data);
        $this->load->view('admin/footer');
    }

    private function bluedartAccounts($activeOnly = true)
    {
        $this->db->select('id,name,code')->like('name','Bluedart');
        if ($activeOnly) $this->db->where('status',1);
        return $this->db->order_by('name')->get('vendor')->result();
    }

    public function bluedart_import(){
        if (!in_array('Add Matrix', $GLOBALS['permission'])) return redirect('admin/login/dashboard');
        $data['vendors'] = $this->bluedartAccounts();
        $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
        $this->load->view('admin/header');
        $this->load->view('admin/import_bluedart_price',$data);
        $this->load->view('admin/footer');
    }

    // public function import_save(){
    //     $data = array();
    //     if($this->input->post('importSubmit')){
    //         $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
    //         if($this->form_validation->run() == true){
    //            $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
    //            if(is_uploaded_file($_FILES['file']['tmp_name'])){
    //                  $this->load->library('CSVReader');
    //                  $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);
    //                  if(!empty($csvData)){
    //                     foreach($csvData as $row){ 
    //                     if(!empty($row['Zone'])){$rowCount++; 
    //                         $data = array(
    //                             'panel' => $this->input->post('panel'),
    //                             'login_id' => $this->input->post('login_id'),
    //                             'zone' => $row['Zone'],
    //                             'N' => $row['N'],
    //                             'W' => $row['W'],
    //                             'S' => $row['S'],
    //                             'E' => $row['E'],
    //                             'C' => $row['C'],
    //                             'JK' => $row['JK'],
    //                             'NE' => $row['NE']
    //                          );
    //                        $condition = array('panel' => $data['panel'],'zone'=>$row['Zone'],'login_id'=>$data['login_id']);
    //                        $prevCount = $this->supportmodel->getRows('bluedart_price',$condition);
    //                          if($prevCount > 0){  
    //                             $update = $this->supportmodel->update_condition('bluedart_price',$data, $condition);
    //                             if($update){  $updateCount++; }
    //                          }
    //                          else{
    //                              $insert = $this->supportmodel->insert('bluedart_price',$data);
    //                              if($insert){ $insertCount++;}
    //                         }
    //                     }
    //                     }
    //                      // Status message with imported data count
    //                     $notAddCount = ($rowCount - ($insertCount + $updateCount));
    //                     $successMsg = 'Matrix imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
    //                      $this->session->set_flashdata('error', $successMsg);
    //                      $this->session->set_flashdata('error_class','alert-success');
    //                 }
    //             }else{
    //                 $this->session->set_flashdata('error', 'Error on file upload, please try again.');
    //                  $this->session->set_flashdata('error_class','alert-danger');
    //             }
    //         }else{
    //             $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
    //              $this->session->set_flashdata('error_class','alert-danger');
    //         }
    //     }
    //     redirect('admin/price/bluedart');
    // }  


    public function import_save()
    {
        if (!in_array('Add Matrix', $GLOBALS['permission'])) return redirect('admin/login/dashboard');
        $vendorId = (int)$this->input->post('vendor_id');
        $panels = ['SURFACE'=>'Bluedart Surface', 'DP'=>'Bluedart DP', 'APEX'=>'Bluedart Air'];
        $mode = $this->input->post('mode');
        $panel = is_string($mode) ? ($panels[$mode] ?? null) : null;
        $login = $this->input->post('login_id');
        if (!in_array($vendorId, array_map('intval', array_column($this->bluedartAccounts(), 'id')), true)
            || $panel === null
            || ($login !== '' && (!ctype_digit((string)$login) || !$this->db->where('id',$login)->count_all_results('registration')))) {
            $this->session->set_flashdata('error','Select a valid Blue Dart account, mode and customer.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/price/bluedart_import');
        }

        if ($this->input->post('importSubmit')) {

            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');

            if ($this->form_validation->run() == true) {

                $insertCount = 0;
                $updateCount = 0;
                $rowCount    = 0;
                $notAddCount = 0;

                if (is_uploaded_file($_FILES['file']['tmp_name'])) {

                    $this->load->library('CSVReader');
                    $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);

                    if (!empty($csvData)) {

                        foreach ($csvData as $row) {

                            if (!empty($row['Zone'])) {

                                $rowCount++;

                                $columns = ['C2','E2','N2','O2','S2','W2','JK','ES','NE','NT','ST','WS'];
                                $zone = strtoupper(trim($row['Zone']));
                                if (!in_array($zone, $columns, true)) continue;
                                $data = ['vendor_id'=>$vendorId, 'panel'=>$panel, 'login_id'=>$login === '' ? null : (int)$login, 'zone'=>$zone];
                                foreach ($columns as $column) {
                                    $value = trim($row[$column] ?? '');
                                    if (!preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $value)) continue 2;
                                    $data[$column] = $value;
                                }
                                $updates = array_map(static function ($col) { return $col.'=VALUES('.$col.')'; }, $columns);
                                $sql = $this->db->insert_string('bluedart_zone_price',$data)
                                    .' ON DUPLICATE KEY UPDATE '.implode(', ', $updates);
                                if ($this->db->query($sql)) {
                                    if ($this->db->affected_rows() === 1) $insertCount++;
                                    else $updateCount++;
                                }
                            }
                        }

                        $notAddCount = ($rowCount - ($insertCount + $updateCount));

                        $successMsg = 'Matrix imported successfully. 
                            Total Rows (' . $rowCount . ') | 
                            Inserted (' . $insertCount . ') | 
                            Updated (' . $updateCount . ') | 
                            Not Inserted (' . $notAddCount . ')';

                        $this->session->set_flashdata('error', $successMsg);
                        $this->session->set_flashdata('error_class', 'alert-success');
                    }

                } else {

                    $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                    $this->session->set_flashdata('error_class', 'alert-danger');
                }

            } else {

                $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
                $this->session->set_flashdata('error_class', 'alert-danger');
            }
        }

        redirect('admin/price/bluedart');
    }

    public function bluedart_edit($id = null){
        if (!in_array('Add Matrix', $GLOBALS['permission'])) return redirect('admin/login/dashboard');
        if (!ctype_digit((string)$id)) return show_404();
        $row = $this->db->get_where('bluedart_zone_price', ['id'=>(int)$id])->row();
        if (!$row) return show_404();
        $zones = ['C2','E2','N2','O2','S2','W2','JK','ES','NE','NT','ST','WS'];
        $values = [];
        $error = '';
        $submitted = $this->input->method() === 'post';
        foreach ($zones as $zone) {
            $value = $submitted ? $this->input->post($zone) : $row->$zone;
            $values[$zone] = is_scalar($value) ? trim((string)$value) : '';
            if ($submitted && !preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $values[$zone])) {
                $error = 'Enter a non-negative rate with up to two decimal places for every zone.';
            }
        }
        if ($submitted && $error === '') {
            if ($this->db->where('id', $row->id)->update('bluedart_zone_price', $values)) {
                $this->session->set_flashdata('error', 'Blue Dart zone rates updated.');
                $this->session->set_flashdata('error_class', 'alert-success');
                return redirect('admin/price/bluedart');
            }
            $error = 'Unable to save the zone rates.';
        }
        $vendor = $row->vendor_id ? $this->db->select('name')->get_where('vendor',['id'=>$row->vendor_id])->row() : null;
        $this->load->view('admin/header', ['page_title'=>'Edit Blue Dart Price']);
        $this->load->view('admin/edit_bluedart_price', compact('row','vendor','values','error'));
        $this->load->view('admin/footer');
    }

    public function bluedart_delete(){
        $this->supportmodel->delete('bluedart_zone_price',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/price/bluedart');  
    }

    public function criticalLog($count=0){
       if(!in_array("View Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $config = array();
        $config["base_url"] = base_url() . "admin/price/criticalLog";
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
             $this->session->set_userdata('apply','apply');
             $condition='1=1';
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
          }
        else { $condition='1=1';}
        $config["total_rows"] = $this->supportmodel->getRows('critical_log_price',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('critical_log_price',$config["per_page"], $page,'ASC',$condition);
        $data['user'] = function($id){
           $regis = $this->supportmodel->select_rows('registration','first,last,username','ASC',array('id'=> $id))[0];
         return  $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last; 
       };
      $this->load->view('admin/header',['page_title'=>'Critical Log Price List']);
      $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
      $this->load->view('admin/critical_log_price', $data);  
      $this->load->view('admin/footer');
    }

      public function critical_log_import(){ 
      $this->load->view('admin/header');
      $data['panel'] = $this->supportmodel->show_condition('b2b-partner','ASC',"title like '%critical_log%'");
      $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
      $this->load->view('admin/import_critical_log_price',$data);
      $this->load->view('admin/footer');
    }

    public function import_critical_log_save(){
        $data = array();
        if($this->input->post('importSubmitCriticalLog')){
            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
            if($this->form_validation->run() == true){
               $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
               if(is_uploaded_file($_FILES['file']['tmp_name'])){
                     $this->load->library('CSVReader');
                     $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);
                     if(!empty($csvData)){
                        foreach($csvData as $row){ 
                        if(!empty($row['Zone'])){$rowCount++; 
                            $data = array(
                                'panel' => $this->input->post('panel'),
                                'login_id' => $this->input->post('login_id'),
                                'zone' => $row['Zone'],
                                'S1' => $row['S1'],
                                'S2' => $row['S2'],
                                'W1' => $row['W1'],
                                'W2' => $row['W2'],
                                'N1' => $row['N1'],
                                'N2' => $row['N2'],
                                'E1' => $row['E1'],
                                'E2' => $row['E2'],
                                'NE1' => $row['NE1']
                             );
                           $condition = array('panel' => $data['panel'],'zone'=>$row['Zone'],'login_id'=>$data['login_id']);
                           $prevCount = $this->supportmodel->getRows('critical_log_price',$condition);
                             if($prevCount > 0){  
                                $update = $this->supportmodel->update_condition('critical_log_price',$data, $condition);
                                if($update){  $updateCount++; }
                             }
                             else{
                                 $insert = $this->supportmodel->insert('critical_log_price',$data);
                                 if($insert){ $insertCount++;}
                            }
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
        redirect('admin/price/criticalLog');
    }

    
    public function critical_log_delete(){
        $this->supportmodel->delete('critical_log_price',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/price/criticalLog');  
    }

    public function delhivery($count=0){
       if(!in_array("View Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $config = array();
        $config["base_url"] = base_url() . "admin/price/delhivery";
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
             $this->session->set_userdata('apply','apply');
             $condition='1=1';
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
          }
        else { $condition='1=1';}
        $config["total_rows"] = $this->supportmodel->getRows('delhivery_price',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('delhivery_price',$config["per_page"], $page,'ASC',$condition);
        $data['user'] = function($id){
           $regis = $this->supportmodel->select_rows('registration','first,last,username','ASC',array('id'=> $id))[0];
         return  $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last; 
       };
      $this->load->view('admin/header',['page_title'=>'Delhivery Price List']);
      $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
      $this->load->view('admin/delhivery_price', $data);  
      $this->load->view('admin/footer');
    }


    public function delhivery_price_delete(){
        $this->supportmodel->delete('delhivery_price',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/price/delhivery');  
    }



    public function export_sample_delhivery(){
            
        $this->load->helper('download');
        $file_path = FCPATH . 'assets/sample-delhivery-price.csv';
        if (file_exists($file_path)) {
            force_download($file_path, NULL);
        } else {
            $this->session->set_flashdata('error', 'Some thing went wrong. Please try again.');
            $this->session->set_flashdata('error_class','alert-danger');
            redirect('admin/company');
        }
    }

    public function import_delhivery_price()
    {

        $data = array();

        if($this->input->post('importSubmit')){

            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');

            if($this->form_validation->run() == true){

                $insertCount = $updateCount = $rowCount = $notAddCount = 0;

                if(is_uploaded_file($_FILES['file']['tmp_name'])){

                    $this->load->library('CSVReader');
                    $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);

                    if(!empty($csvData)){

                        foreach($csvData as $row){

                            if(!empty($row['Zone'])){

                                $rowCount++;

                                $data = array(

                                    'zone' => $row['Zone'],

                                    'N1' => $row['N1'],
                                    'N2' => $row['N2'],

                                    'E2' => $row['E2'],
                                    'NE2' => $row['NE2'],

                                    'W1' => $row['W1'],
                                    'W2' => $row['W2'],

                                    'S1' => $row['S1'],
                                    'S2' => $row['S2'],

                                    'C2' => $row['C2'],

                                    'panel' => $row['Panel'],
                                    'login_id' => $row['UserID']
                                );

                                $condition = array(
                                    'zone' => $row['Zone'],
                                    'panel' => $row['Panel'],
                                    'login_id' => $row['UserID']
                                );

                                $prevCount = $this->supportmodel->getRows('delhivery_price',$condition);

                                if($prevCount > 0){

                                    $update = $this->supportmodel->update_condition('delhivery_price',$data,$condition);

                                    if($update){
                                        $updateCount++;
                                    }

                                }else{

                                    $insert = $this->supportmodel->insert('delhivery_price',$data);

                                    if($insert){
                                        $insertCount++;
                                    }

                                }

                            }

                        }

                        $notAddCount = ($rowCount - ($insertCount + $updateCount));

                        $successMsg = 'Matrix imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';

                        $this->session->set_flashdata('error',$successMsg);
                        $this->session->set_flashdata('error_class','alert-success');

                    }

                }else{

                    $this->session->set_flashdata('error','Error on file upload, please try again.');
                    $this->session->set_flashdata('error_class','alert-danger');

                }

            }else{

                $this->session->set_flashdata('error','Invalid file, please select only CSV file.');
                $this->session->set_flashdata('error_class','alert-danger');

            }

        }

        redirect('admin/price/delhivery');

    }
    
    public function xpressbees($count = 0)
    {
        if (!in_array("View Matrix", $GLOBALS['permission'])) {
            return redirect("admin/login/dashboard");
        }

        $config = array();
        $config["base_url"] = base_url() . "admin/price/xpressbees";

        if (!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))) {

            $this->session->set_userdata('apply', 'apply');
            $condition = '1=1';

            if (!empty($this->input->post('login_id'))) {
                $login_id = $this->input->post('login_id');
                $this->session->set_userdata('login_id', $login_id);
            } else {
                $login_id = $this->session->userdata('login_id');
            }

            if (!empty($login_id) && $login_id != 'All') {
                $condition .= " and login_id='" . $login_id . "'";
            }

        } else {
            $condition = '1=1';
        }

        $config["total_rows"] = $this->supportmodel->getRows('xpressbees_price', $condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;

        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();

        $data['code'] = $this->supportmodel->show_limit( 'xpressbees_price', $config["per_page"], $page, 'ASC', $condition );

        $data['user'] = function ($id) {
            $regis = $this->supportmodel
                ->select_rows('registration', 'first,last,username', 'ASC', array('id' => $id))[0];
            return '<b>' . $regis->username . '</b><br>' . $regis->first . ' ' . $regis->last;
        };

        $this->load->view('admin/header', ['page_title' => 'Xpressbees Price List']);

        $data['key'] = $this->supportmodel->select_rows(
            'registration',
            'id,first,last,username',
            'ASC'
        );

        $this->load->view('admin/xpressbees_price', $data);
        $this->load->view('admin/footer');
    }

    public function export_sample_xpressbees(){
        $this->load->helper('download');
        $file_path = FCPATH . 'assets/sample-xpressbees-price.csv';
        if (file_exists($file_path)) {
            force_download($file_path, NULL);
        } else {
            $this->session->set_flashdata('error', 'Some thing went wrong. Please try again.');
            $this->session->set_flashdata('error_class','alert-danger');
            redirect('admin/xpressbees');
        }
    }

    public function import_xpressbees_price()
    {
        $data = array();

        if($this->input->post('importSubmit')){

            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');

            if($this->form_validation->run() == true){

                $insertCount = $updateCount = $rowCount = $notAddCount = 0;

                if(is_uploaded_file($_FILES['file']['tmp_name'])){

                    $this->load->library('CSVReader');
                    $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);

                    if(!empty($csvData)){

                        foreach($csvData as $row){

                            if(!empty($row['Zone'])){

                                $rowCount++;

                                $data = array(

                                    'zone' => $row['Zone'],
                                    'W1' => $row['W1'],
                                    'W2' => $row['W2'],
                                    'C1' => $row['C1'],
                                    'C2' => $row['C2'],
                                    'S1' => $row['S1'],
                                    'S2' => $row['S2'],
                                    'S3' => $row['S3'],
                                    'N1' => $row['N1'],
                                    'N2' => $row['N2'],
                                    'N3' => $row['N3'],
                                    'N4' => $row['N4'],
                                    'E1' => $row['E1'],
                                    'E2' => $row['E2'],
                                    'NE1' => $row['NE1'],
                                    'NE2' => $row['NE2'],

                                    'panel' => 'Xpressbees',
                                    'login_id' => !empty($row['UserID']) ? $row['UserID'] : NULL
                                );

                                $condition = array(
                                    'zone' => $row['Zone'],
                                    'panel' => 'Xpressbees',
                                    'login_id' => !empty($row['UserID']) ? $row['UserID'] : NULL
                                );

                                $prevCount = $this->supportmodel->getRows('xpressbees_price',$condition);

                                if($prevCount > 0){

                                    $update = $this->supportmodel->update_condition('xpressbees_price',$data,$condition);

                                    if($update){
                                        $updateCount++;
                                    }

                                }else{

                                    $insert = $this->supportmodel->insert('xpressbees_price',$data);

                                    if($insert){
                                        $insertCount++;
                                    }

                                }

                            }

                        }

                        $notAddCount = ($rowCount - ($insertCount + $updateCount));

                        $successMsg = 'Xpressbees Matrix imported successfully. 
                        Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';

                        $this->session->set_flashdata('error',$successMsg);
                        $this->session->set_flashdata('error_class','alert-success');

                    }

                }else{

                    $this->session->set_flashdata('error','Error on file upload, please try again.');
                    $this->session->set_flashdata('error_class','alert-danger');

                }

            }else{

                $this->session->set_flashdata('error','Invalid file, please select only CSV file.');
                $this->session->set_flashdata('error_class','alert-danger');

            }

        }

        redirect('admin/price/xpressbees');
    }

      public function xpressbees_price_delete(){
        $this->supportmodel->delete('xpressbees_price',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/price/xpressbees_price');  
    }

    public function export_xpressbees_price()
    {
        $data = $this->supportmodel->show('xpressbees_price', $order = 'DESC');

        $filename = 'Xpressbees_Price_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        fputcsv($output, [ '#', 'Zone', 'W1','W2','C1','C2','S1','S2','S3', 'N1','N2','N3','N4', 'E1','E2', 'NE1','NE2', 'Panel', 'UserID' ]);

        $i = 1;

        foreach ($data as $row) {

            fputcsv($output, [
                $i++,
                $row->zone ?? '',

                $row->W1 ?? '',
                $row->W2 ?? '',
                $row->C1 ?? '',
                $row->C2 ?? '',
                $row->S1 ?? '',
                $row->S2 ?? '',
                $row->S3 ?? '',
                $row->N1 ?? '',
                $row->N2 ?? '',
                $row->N3 ?? '',
                $row->N4 ?? '',
                $row->E1 ?? '',
                $row->E2 ?? '',
                $row->NE1 ?? '',
                $row->NE2 ?? '',

                $row->panel ?? 'Xpressbees',
                $row->login_id ?? ''
            ]);
        }

        fclose($output);
        exit;
    }


}
