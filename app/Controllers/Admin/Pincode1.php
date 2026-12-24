<?php include 'Secure.php';
class Pincode extends Secure{
    function __construct() {  
        parent::__construct();
        set_time_limit(0);
        ini_set('memory_limit', '512M');
    }
    ///------------- dtdc Pincode ------------------------///
    public function dtdc($count=0){
         if(!in_array("View Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if(!empty($this->input->post('pincode'))){ $condition = array('pincode'=> $this->input->post('pincode'));}
         else {$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/pincode/dtdc";
        $config["total_rows"] = $this->supportmodel->getRows('dtdc_pins',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
         $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('dtdc_pins',$config["per_page"], $page,'ASC',$condition);

        $this->load->view('admin/header',['page_title'=>'DTDC Pincode']);
        $this->load->view('admin/dtdc_pins', $data);
        $this->load->view('admin/footer');
    }

    public function import_dtdc(){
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
                                'oda' => $row['ODA'],
                                'zone' => $row['Zone'],
                                'km' => $row['KM'],
                                'tat' => $row['TAT']
                            );
                             $condition = array('pincode' => $row['Pincode']);
                             $prevCount = $this->supportmodel->getRows('dtdc_pins',$condition);
                             if($prevCount > 0){
                                      $update = $this->supportmodel->update_condition('dtdc_pins',$memData, $condition);
                                  if($update){  $updateCount++; }
                            }else{
                                 $insert = $this->supportmodel->insert('dtdc_pins',$memData);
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
        redirect('admin/pincode/dtdc');
    }
    public function import_dtdc_b2c(){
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
                             $condition = array('pincode' => $row['Pincode']);
                             $prevCount = $this->supportmodel->getRows('dtdc_pins',$condition);
                             if($prevCount > 0){
                                  $memData = array('pincode' => $row['Pincode'],'fm' => $row['FM'],'lm' => $row['LM'] );
                                      $update = $this->supportmodel->update_condition('dtdc_pins',$memData, $condition);
                                  if($update){  $updateCount++; }
                            }else{
                                $memData = array(
                                'pincode' => $row['Pincode'],
                                'city' => $row['City'],
                                'state' => $row['State'],
                                'fm' => $row['FM'],
                                'lm' => $row['LM']
                            );
                                 $insert = $this->supportmodel->insert('dtdc_pins',$memData);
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
        redirect('admin/pincode/dtdc');
    }

    public function delete_dtdc(){
        $this->supportmodel->delete('dtdc_pins',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/pincode/dtdc');
    }

     ///------------- Ekart10 Pincode ------------------------///
    public function ekart10($count=0){
         if(!in_array("View Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if(!empty($this->input->post('pincode'))){ $condition = array('pincode'=> $this->input->post('pincode'));}
         else {$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/pincode/ekart10";
        $config["total_rows"] = $this->supportmodel->getRows('ekart10',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
         $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('ekart10',$config["per_page"], $page,'ASC',$condition);

        $this->load->view('admin/header',['page_title'=>'Ekart 10kg B2c Pincodes']);
        $this->load->view('admin/ekart10', $data);
        $this->load->view('admin/footer');
    }

    public function import_ekart10(){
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
                                'fm' => $row['FM'],
                                'lm' => $row['LM'],
                                'oda' => $row['ODA']
                            );
                             $condition = array('pincode' => $row['Pincode']);
                             $prevCount = $this->supportmodel->getRows('ekart10',$condition);
                             if($prevCount > 0){
                                  $update = $this->supportmodel->update_condition('ekart10',$memData, $condition);
                                  if($update){  $updateCount++; }
                            }else{
                                 $insert = $this->supportmodel->insert('ekart10',$memData);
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
        redirect('admin/pincode/ekart10');
    }
    public function delete_ekart10(){
        $this->supportmodel->delete('ekart10',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/pincode/ekart10');
    }

    ///------------- ekartb2c Pincode ------------------------///
    public function ekartb2c($count=0){
         if(!in_array("View Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if(!empty($this->input->post('pincode'))){ $condition = array('pincode'=> $this->input->post('pincode'));}
         else {$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/pincode/ekartb2c";
        $config["total_rows"] = $this->supportmodel->getRows('ekartb2c',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
         $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('ekartb2c',$config["per_page"], $page,'ASC',$condition);

        $this->load->view('admin/header',['page_title'=>'Ekart B2C Pincode']);
        $this->load->view('admin/ekartb2c', $data);
        $this->load->view('admin/footer');
    }

    public function import_ekartb2c(){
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
                                'pickup' => $row['FM'],
                                'delivery' => $row['LM']
                            );
                             $condition = array('pincode' => $row['Pincode']);
                             $prevCount = $this->supportmodel->getRows('ekartb2c',$condition);
                             if($prevCount > 0){
                                      $update = $this->supportmodel->update_condition('ekartb2c',$memData, $condition);
                                  if($update){  $updateCount++; }
                            }else{
                                 $insert = $this->supportmodel->insert('ekartb2c',$memData);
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
        redirect('admin/pincode/ekartb2c');
    }

    public function delete_ekartb2c(){
        $this->supportmodel->delete('ekartb2c',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/pincode/ekartb2c');
    }

     ///------------- Vxpress Pincode ------------------------///
    public function vxpress($count=0){
         if(!in_array("View Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if(!empty($this->input->post('pincode'))){ $condition = array('pincode'=> $this->input->post('pincode'));}
         else {$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/pincode/vxpress";
        $config["total_rows"] = $this->supportmodel->getRows('vxpress_pins',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
         $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('vxpress_pins',$config["per_page"], $page,'ASC',$condition);

        $this->load->view('admin/header',['page_title'=>'Vxpress Pincodes']);
        $this->load->view('admin/vxpress_pincode', $data);
        $this->load->view('admin/footer');
    }

    public function import_vxpress(){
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
                                'oda' => $row['ODA']
                            );
                             $condition = array('pincode' => $row['Pincode']);
                             $prevCount = $this->supportmodel->getRows('vxpress_pins',$condition);
                             if($prevCount > 0){
                                  $update = $this->supportmodel->update_condition('vxpress_pins',$memData, $condition);
                                  if($update){  $updateCount++; }
                            }else{
                                 $insert = $this->supportmodel->insert('vxpress_pins',$memData);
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
        redirect('admin/pincode/vxpress');
    }

    public function delete_vxpress(){
        $this->supportmodel->delete('vxpress_pins',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/pincode/vxpress');
    }
     ///------------- Ecom Pincode ------------------------///
    public function ecom($count=0){
         if(!in_array("View Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if(!empty($this->input->post('pincode'))){ $condition = array('pincode'=> $this->input->post('pincode'));}
         else {$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/pincode/ecom";
        $config["total_rows"] = $this->supportmodel->getRows('ecom',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
         $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('ecom',$config["per_page"], $page,'ASC',$condition);

        $this->load->view('admin/header',['page_title'=>'Ecom Pincodes']);
        $this->load->view('admin/ecom_pincode', $data);
        $this->load->view('admin/footer');
    }

    public function import_ecom(){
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
                                'city' => $row['City']
                            );
                             $condition = array('pincode' => $row['Pincode']);
                             $prevCount = $this->supportmodel->getRows('ecom',$condition);
                             if($prevCount > 0){
                                  $update = $this->supportmodel->update_condition('ecom',$memData, $condition);
                                  if($update){  $updateCount++; }
                            }else{
                                 $insert = $this->supportmodel->insert('ecom',$memData);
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
        redirect('admin/pincode/ecom');
    }

    public function delete_ecom(){
        $this->supportmodel->delete('ecom',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/pincode/ecom');
    }

       ///------------- BlueDart Pincode ------------------------///
    public function bluedart($count=0){
         if(!in_array("View Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if(!empty($this->input->post('pincode'))){ $condition = array('pincode'=> $this->input->post('pincode'));}
         else {$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/pincode/bluedart";
        $config["total_rows"] = $this->supportmodel->getRows('bluedart_pins',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
         $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('bluedart_pins',$config["per_page"], $page,'ASC',$condition);

        $this->load->view('admin/header',['page_title'=>'Bluedart Pincodes']);
        $this->load->view('admin/bluedart_pincode', $data);
        $this->load->view('admin/footer');
    }

    public function import_bluedart(){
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
                                'oda_air' => $row['ODA'],
                                'code' => $row['Code'],
                                'code1' => $row['Code1'],
                                'distance_air' => $row['Distance'],
                                'air' => 'Yes'
                            );
                             $condition = array('pincode' => $row['Pincode']);
                             $prevCount = $this->supportmodel->getRows('bluedart_pins',$condition);
                             if($prevCount > 0){
                                  $update = $this->supportmodel->update_condition('bluedart_pins',$memData, $condition);
                                  if($update){  $updateCount++; }
                            }else{
                                 $insert = $this->supportmodel->insert('bluedart_pins',$memData);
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
        redirect('admin/pincode/bluedart');
    }

   public function surface_bluedart(){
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
                                'oda_sfc' => $row['ODA'],
                                'code' => $row['Code'],
                                'code1' => $row['Code1'],
                                'distance_sfc' => $row['Distance'],
                                'sfc' => 'Yes'
                            );
                             $condition = array('pincode' => $row['Pincode']);
                             $prevCount = $this->supportmodel->getRows('bluedart_pins',$condition);
                             if($prevCount > 0){
                                  $update = $this->supportmodel->update_condition('bluedart_pins',$memData, $condition);
                                  if($update){  $updateCount++; }
                            }else{
                                 $insert = $this->supportmodel->insert('bluedart_pins',$memData);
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
        redirect('admin/pincode/bluedart');
    }

    public function delete_bluedart(){
        $this->supportmodel->delete('bluedart_pins',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/pincode/bluedart');
    }
    public function bluedart_series($count=0){
        $condition='1=1';
        $config = array();
        $config["base_url"] = base_url() . "admin/pincode/bluedart_series";
        $config["total_rows"] = $this->supportmodel->getRows('bluedart_series',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
         $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('bluedart_series',$config["per_page"], $page,'ASC',$condition);

        $this->load->view('admin/header',['page_title'=>'Bluedart Series']);
        $this->load->view('admin/bluedart_series', $data);
        $this->load->view('admin/footer');
    }

    public function import_series(){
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
                                'dkt' => $row['LR'],
                                'mode' => $row['Mode']
                            );
                             $condition = array('dkt' => $row['LR']);
                             $prevCount = $this->supportmodel->getRows('bluedart_series',$condition);
                             if($prevCount > 0){
                                  $update = $this->supportmodel->update_condition('bluedart_series',$memData, $condition);
                                  if($update){  $updateCount++; }
                            }else{
                                 $insert = $this->supportmodel->insert('bluedart_series',$memData);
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
        redirect('admin/pincode/bluedart_series');
    }
    public function delete_series(){
        $this->supportmodel->delete('bluedart_series',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/pincode/bluedart_series');
    }

       ///------------- BlueDart B2C Pincode ------------------------///
    public function bluedart_b2c($count=0){
         if(!in_array("View Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if(!empty($this->input->post('pincode'))){ $condition = array('pincode'=> $this->input->post('pincode'));}
         else {$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/pincode/bluedart_b2c";
        $config["total_rows"] = $this->supportmodel->getRows('bluedart_b2c',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
         $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('bluedart_b2c',$config["per_page"], $page,'ASC',$condition);

        $this->load->view('admin/header',['page_title'=>'Bluedart B2C Pincodes']);
        $this->load->view('admin/bluedart_b2c', $data);
        $this->load->view('admin/footer');
    }

    public function import_bluedart_b2c(){
        $memData = array();
        if($this->input->post('importSubmit')){
            $type= $this->input->post('type');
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
                                $type => 'Yes'
                            );
                             $condition = array('pincode' => $row['Pincode']);
                             $prevCount = $this->supportmodel->getRows('bluedart_b2c',$condition);
                             if($prevCount > 0){
                                  $update = $this->supportmodel->update_condition('bluedart_b2c',$memData, $condition);
                                  if($update){  $updateCount++; }
                            }else{
                                 $insert = $this->supportmodel->insert('bluedart_b2c',$memData);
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
        redirect('admin/pincode/bluedart_b2c');
    }
     public function delete_bluedart_b2c(){
        $this->supportmodel->delete('bluedart_pins',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/pincode/bluedart');
    }

      ///------------- Xpressbees B2C Pincode ------------------------///
    public function xpress($count=0){
         if(!in_array("View Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if(!empty($this->input->post('pincode'))){ $condition = array('pincode'=> $this->input->post('pincode'));}
         else {$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/pincode/xpress";
        $config["total_rows"] = $this->supportmodel->getRows('xpress_pin',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
         $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('xpress_pin',$config["per_page"], $page,'ASC',$condition);

        $this->load->view('admin/header',['page_title'=>'Xpressbees B2C Pincodes']);
        $this->load->view('admin/xpress_pins', $data);
        $this->load->view('admin/footer');
    }

    public function import_xpress(){
        $memData = array();
        if($this->input->post('importSubmit')){
            $type= $this->input->post('type');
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
                                $type => 'Yes'
                            );
                             $condition = array('pincode' => $row['Pincode']);
                             $prevCount = $this->supportmodel->getRows('xpress_pin',$condition);
                             if($prevCount > 0){
                                  $update = $this->supportmodel->update_condition('xpress_pin',$memData, $condition);
                                  if($update){  $updateCount++; }
                            }else{
                                 $insert = $this->supportmodel->insert('xpress_pin',$memData);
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
        redirect('admin/pincode/xpress');
    }
     public function delete_xpress(){
        $this->supportmodel->delete('xpress_pin',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/pincode/xpress');
    }

    ///---------------Citicalog Pincode ---------------///

    public function criticalLog($count=0){
        if(!in_array("View Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if(!empty($this->input->post('pincode'))){ $condition = array('pincode'=> $this->input->post('pincode'));}
        else {$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/pincode/criticalLog";
        $config["total_rows"] = $this->supportmodel->getRows('criticalog_pins',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('criticalog_pins',$config["per_page"], $page,'ASC',$condition);
        $this->load->view('admin/header',['page_title'=>'Criticallog Pincodes']);
        $this->load->view('admin/criticallog_pincode', $data);
        $this->load->view('admin/footer');
    }

    public function import_critical_log(){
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
                                'state_code' => $row['State Code'],
                                'service_type' => $row['Service Type'],
                                'controlling_city_name' => $row['Controlling City Name'],
                                'purchase_zone' => $row['Purchase Zone']
                            );
                             $condition = array('pincode' => $row['Pincode']);
                             $prevCount = $this->supportmodel->getRows('criticalog_pins',$condition);
                             if($prevCount > 0){
                                  $update = $this->supportmodel->update_condition('criticalog_pins',$memData, $condition);
                                  if($update){  $updateCount++; }
                            }else{
                                 $insert = $this->supportmodel->insert('criticalog_pins',$memData);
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
        redirect('admin/pincode/criticalLog');
    }

     public function delete_critical_log(){
        $this->supportmodel->delete('criticalog_pins',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/pincode/criticalLog');
    }

    ///---------------Bluedart Surface Pincode ---------------///
    public function bluedart_surface($count=0){
        if(!in_array("View Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if(!empty($this->input->post('pincode'))){ $condition = array('pincode'=> $this->input->post('pincode'));}
        else {$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/pincode/bluedart_surface";
        $config["total_rows"] = $this->supportmodel->getRows('bluedart_surface',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('bluedart_surface',$config["per_page"], $page,'ASC',$condition);
        $this->load->view('admin/header',['page_title'=>'Bluedart Surface Pincodes']);
        $this->load->view('admin/bluedart_surface', $data);
        $this->load->view('admin/footer');
    }


    public function import_bluedart_surface()
    {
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
                                'pincode'              => $row['PINCODE'] ?? '',
                                'area'                 => $row['AREA'] ?? '',
                                'area_desc'            => $row['AREADESC'] ?? '',
                                'branch'               => $row['BRANCH'] ?? '',
                                'state'                => $row['STATE'] ?? '',
                                'state_code'           => $row['STATE_CODE'] ?? '',
                                'purchase_zone'        => $row['PURCHASE_ZONE'] ?? '',
                                'sfc_service'          => $row['SFC_SERVICE'] ?? '',
                                'sfc_serv_loc_inb'     => $row['SFC_SERV_LOC_INB'] ?? '',
                                'sfc_serv_loc_outb'    => $row['SFC_SERV_LOC_OUTB'] ?? '',
                                'sfc_tat'              => $row['SFC_TAT'] ?? '',
                                'eld_sfc'              => (!empty($row['EDL_SFC']) && strtoupper(trim($row['EDL_SFC'])) == 'EDL') ? 1 : 0,
                                'sfc_eld_dist'         => $row['SFC_EDL_DIST'] ?? ''
                            );


                            $condition = array('pincode' => $row['PINCODE']);

                            $prevCount = $this->supportmodel->getRows('bluedart_surface', $condition);

                            if($prevCount > 0){
                                $update = $this->supportmodel->update_condition('bluedart_surface', $memData, $condition);
                                if($update){ $updateCount++; }
                            } else {
                                // Insert
                                $insert = $this->supportmodel->insert('bluedart_surface', $memData);
                                if($insert){ $insertCount++; }
                            }
                        }

                        $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $msg = 'Bluedart Surface imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';

                        $this->session->set_flashdata('error', $msg);
                        $this->session->set_flashdata('error_class','alert-success');
                    }

                } else {
                    $this->session->set_flashdata('error', 'Error uploading file. Please try again.');
                    $this->session->set_flashdata('error_class','alert-danger');
                }

            } else {
                $this->session->set_flashdata('error', 'Invalid file type, please upload CSV only.');
                $this->session->set_flashdata('error_class','alert-danger');
            }
        }

        redirect('admin/pincode/bluedart_surface');
    }

   public function delete_bluedart_surface(){
        $this->supportmodel->delete('bluedart_surface',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/pincode/bluedart_surface');
    }

    ///---------------Bluedart Air Pincode ---------------///
    public function bluedart_air($count=0){
        if(!in_array("View Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if(!empty($this->input->post('pincode'))){ $condition = array('pincode'=> $this->input->post('pincode'));}
        else {$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/pincode/bluedart_air";
        $config["total_rows"] = $this->supportmodel->getRows('bluedart_air',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('bluedart_air',$config["per_page"], $page,'ASC',$condition);
        $this->load->view('admin/header',['page_title'=>'Bluedart Air Pincodes']);
        $this->load->view('admin/bluedart_air', $data);
        $this->load->view('admin/footer');
    }

    public function import_bluedart_air()
    {
        if ($this->input->post('importSubmit')) {

            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');

            if ($this->form_validation->run() == true) {

                $insertCount = $updateCount = $rowCount = $notAddCount = 0;

                if (is_uploaded_file($_FILES['file']['tmp_name'])) {

                    $this->load->library('CSVReader');
                    $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);

                    if (!empty($csvData)) {

                        foreach ($csvData as $row) {
                            $rowCount++;

                            $memData = array(
                                'pincode'            => $row['CPINCODE'],
                                'area'               => $row['CAREA'],
                                'area_desc'         => $row['CAREADESC'],
                                'branch'             => $row['CBRANCH'],
                                'state'              => $row['CSTATE'],
                                'purchase_zone'      => $row['PURCHASE ZONE'],
                                'sale_zone'          => $row['SALE ZONE'],
                                'apeserv'            => $row['CAPESERV'],
                                'code'               => $row['code'],
                                'code1'              => $row['code1'],
                                'tclserv'            => $row['CTCLSERV'],
                                'aptdD12'            => $row['CAPTDD12'],
                                'apex_tat'           => $row['APEX TAT'],
                                'edl_apex'           => $row['EDL_APEX'],
                                'apex_edl_dist'        => $row['APEXEDLDIST'],
                               
                            );

                            $condition = array('pincode' => $row['CPINCODE']);
                            $prevCount = $this->supportmodel->getRows('bluedart_air', $condition);

                            if ($prevCount > 0) {
                                $update = $this->supportmodel->update_condition('bluedart_air', $memData, $condition);
                                if ($update) { $updateCount++; }
                            } else {
                                $insert = $this->supportmodel->insert('bluedart_air', $memData);
                                if ($insert) { $insertCount++; }
                            }
                        }

                        $notAddCount = ($rowCount - ($insertCount + $updateCount));

                        $msg = 'Bluedart Air imported successfully.
                        Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';

                        $this->session->set_flashdata('error', $msg);
                        $this->session->set_flashdata('error_class','alert-success');
                    }

                } else {
                    $this->session->set_flashdata('error', 'Error uploading file. Please try again.');
                    $this->session->set_flashdata('error_class','alert-danger');
                }

            } else {
                $this->session->set_flashdata('error', 'Invalid file type, please upload CSV only.');
                $this->session->set_flashdata('error_class','alert-danger');
            }
        }

        redirect('admin/pincode/bluedart_air');
    }

    public function delete_bluedart_air(){
        $this->supportmodel->delete('bluedart_air',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/pincode/bluedart_air');
    }

    ///---------------Bluedart DP Pincode ---------------///

    public function bluedart_dp($count=0){
        if(!in_array("View Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if(!empty($this->input->post('pincode'))){ $condition = array('pincode'=> $this->input->post('pincode'));}
        else {$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/pincode/bluedart_dp";
        $config["total_rows"] = $this->supportmodel->getRows('bluedart_dp',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('bluedart_dp',$config["per_page"], $page,'ASC',$condition);
        $this->load->view('admin/header',['page_title'=>'Bluedart DP Pincodes']);
        $this->load->view('admin/bluedart_dp', $data);
        $this->load->view('admin/footer');
    }

     public function delete_bluedart_dp(){
        $this->supportmodel->delete('bluedart_dp',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/pincode/bluedart_dp');
    }

    public function import_bluedart_dp()
    {
        if ($this->input->post('importSubmit')) {

            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');

            if ($this->form_validation->run() == true) {

                $insertCount = $updateCount = $rowCount = $notAddCount = 0;

                if (is_uploaded_file($_FILES['file']['tmp_name'])) {

                    $this->load->library('CSVReader');
                    $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);

                    if (!empty($csvData)) {

                        foreach ($csvData as $row) {
                            $rowCount++;

                            $memData = array(
                                'pincode'            => $row['PINCODE'],
                                'area'               => $row['AREA'],
                                'area_desc'          => $row['AREA DESCRIPTION'],
                                'location'           => $row['LOCATION'],
                                'loc_desc'           => $row['LOC DESCRIPTION'],
                                'branch'             => $row['BRANCH'],
                                'state'              => $row['STATE'],
                                'state_code'         => $row['STATE CODE'],
                                'purchase_zone'      => $row['PURCHASE ZONE'],
                                'edl_dp'             => $row['EDL_DP'],
                                'dp_service'         => $row['DP SERVICE'],
                                'code'               => $row['CODE'],
                                'code1'              => $row['CODE1'],
                                'tat'                => $row['TAT'],
                            );

                            $condition = array('pincode' => $row['PINCODE']);
                            $prevCount = $this->supportmodel->getRows('bluedart_dp', $condition);

                            if ($prevCount > 0) {
                                $update = $this->supportmodel->update_condition('bluedart_dp', $memData, $condition);
                                if ($update) { $updateCount++; }
                            } else {
                                $insert = $this->supportmodel->insert('bluedart_dp', $memData);
                                if ($insert) { $insertCount++; }
                            }
                        }

                        $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $msg = 'Bluedart DP imported successfully.
                        Total Rows (' . $rowCount . ')
                        | Inserted (' . $insertCount . ')
                        | Updated (' . $updateCount . ')
                        | Not Inserted (' . $notAddCount . ')';

                        $this->session->set_flashdata('error', $msg);
                        $this->session->set_flashdata('error_class', 'alert-success');
                    }

                } else {
                    $this->session->set_flashdata('error', 'Error uploading file. Please try again.');
                    $this->session->set_flashdata('error_class', 'alert-danger');
                }

            } else {
                $this->session->set_flashdata('error', 'Invalid file type, please upload CSV only.');
                $this->session->set_flashdata('error_class', 'alert-danger');
            }
        }

        redirect('admin/pincode/bluedart_dp');
    }

    ///---------------Delhivery_pincode Pincode ---------------///

    public function delhivery_pincode($count=0){
        if(!in_array("View Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if(!empty($this->input->post('pincode'))){ $condition = array('pincode'=> $this->input->post('pincode'));}
        else {$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/pincode/delhivery_pincode";
        $config["total_rows"] = $this->supportmodel->getRows('delhivery_pincode',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('delhivery_pincode',$config["per_page"], $page,'ASC',$condition);
        $this->load->view('admin/header',['page_title'=>'Delhivery Pincodes']);
        $this->load->view('admin/delhivery_pincode', $data);
        $this->load->view('admin/footer');
    }

    public function delete_delhivery_pincode(){
        $this->supportmodel->delete('delhivery_pincode',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/pincode/delhivery_pincode');
    }

    public function import_delhivery_pincode()
    {
        ini_set('max_execution_time', 300);
        if ($this->input->post('importSubmit')) {

            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');

            if ($this->form_validation->run() == true) {

                $insertCount = $updateCount = $rowCount = $notAddCount = 0;

                if (is_uploaded_file($_FILES['file']['tmp_name'])) {

                    $this->load->library('CSVReader');
                    $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);

                    if (!empty($csvData)) {

                        foreach ($csvData as $row) {
                            $rowCount++;

                            $memData = array(
                                'pincode'   => $row['PINCODE'],
                                'origin'    => $row['ORIGIN'],
                                'delivery'  => $row['DELIVERY'],
                                'city'      => $row['CITY'],
                                'code'      => $row['CODE'],
                                'state'     => $row['STATE'],
                                'green'     => $row['GREEN'],
                                'zone'      => $row['ZONE'],
                            );

                            // Check if pincode exists
                            $condition = array('pincode' => $row['PINCODE']);
                            $prevCount = $this->supportmodel->getRows('delhivery_pincode', $condition);

                            if ($prevCount > 0) {
                                $update = $this->supportmodel->update_condition('delhivery_pincode', $memData, $condition);
                                if ($update) { $updateCount++; }
                            } else {
                                $insert = $this->supportmodel->insert('delhivery_pincode', $memData);
                                if ($insert) { $insertCount++; }
                            }
                        }

                        // Summary
                        $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $msg = 'Delhivery Pincode Imported Successfully.
                        Total Rows (' . $rowCount . ')
                        | Inserted (' . $insertCount . ')
                        | Updated (' . $updateCount . ')
                        | Not Inserted (' . $notAddCount . ')';

                        $this->session->set_flashdata('error', $msg);
                        $this->session->set_flashdata('error_class', 'alert-success');
                    }

                } else {
                    $this->session->set_flashdata('error', 'Error uploading file. Please try again.');
                    $this->session->set_flashdata('error_class', 'alert-danger');
                }

            } else {
                $this->session->set_flashdata('error', 'Invalid file type. Upload CSV Only.');
                $this->session->set_flashdata('error_class', 'alert-danger');
            }
        }

        redirect('admin/pincode/delhivery_pincode');
    }


    public function sales_pincode($count=0){
        if(!in_array("View Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if(!empty($this->input->post('pincode'))){ $condition = array('pincode'=> $this->input->post('pincode'));}
        else {$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/pincode/sales_pincode";
        $config["total_rows"] = $this->supportmodel->getRows('sales_pincode',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('sales_pincode',$config["per_page"], $page,'ASC',$condition);
        $data['service'] = $this->supportmodel->show('service');
        $this->load->view('admin/header',['page_title'=>'Sales Pincodes']);
        $this->load->view('admin/sales_pincode', $data);
        $this->load->view('admin/footer');
    }
    
    public function import_sales_pincode()
    {
        if ($this->input->post('importSubmit')) {

            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');

            if ($this->form_validation->run() == true) {

                $insertCount = $updateCount = $rowCount = $notAddCount = 0;
                $notFoundService = [];

                if (is_uploaded_file($_FILES['file']['tmp_name'])) {

                    $this->load->library('CSVReader');
                    $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);

                    if (!empty($csvData)) {

                        // Service Mapping
                        $services = $this->db->get('service')->result_array();
                        $serviceMap = [];
                        foreach ($services as $s) {
                            $serviceMap[strtoupper(trim($s['code']))] = $s['id'];
                        }

                        // Existing Data Mapping
                        $existing = $this->db->get('sales_pincode')->result_array();
                        $existMap = [];
                        foreach ($existing as $row) {
                            $key = $row['pincode'] . '_' . $row['service_id'];
                            $existMap[$key] = $row['id'];
                        }

                        $insertData = [];

                        foreach ($csvData as $row) {

                            $keys = array_keys($row);
                            $cleanRow = [];

                            foreach ($keys as $key) {
                                $newKey = preg_replace('/^\xEF\xBB\xBF/', '', $key); // BOM remove
                                $cleanRow[$newKey] = $row[$key];
                            }

                            $rowCount++;

                            $pincode = isset($cleanRow['PINCODE']) ? trim($cleanRow['PINCODE']) : '';
                            $state   = isset($cleanRow['STATE']) ? trim(strtoupper($cleanRow['STATE'])) : '';
                            $oda     = isset($cleanRow['ODA']) && strtoupper(trim($cleanRow['ODA'])) == 'ODA' ? 1 : 0;
                            $zone    = isset($cleanRow['SALE_ZONE']) ? trim($cleanRow['SALE_ZONE']) : '';
                            $service_code = isset($cleanRow['SERVICE_CODE']) ? strtoupper(trim($cleanRow['SERVICE_CODE'])) : '';
                            $oda_km  = isset($cleanRow['ODA_KM']) ? trim($cleanRow['ODA_KM']) : '';

                            if (empty($pincode) || empty($service_code)) {
                                $notAddCount++;
                                continue;
                            }

                            // Service not found
                            if (!isset($serviceMap[$service_code])) {
                                $notFoundService[] = $service_code;
                                $notAddCount++;
                                continue;
                            }

                            $service_id = $serviceMap[$service_code];

                            $data = [
                                'pincode'       => $pincode,
                                'state'         => $state,
                                'oda'           => $oda,
                                'oda_distance'  => $oda_km,
                                'sale_zone'     => $zone,
                                'service_id'    => $service_id
                            ];

                            $key = $pincode . '_' . $service_id;

                            if (isset($existMap[$key]) && is_numeric($existMap[$key])) {

                                $update = $this->db
                                    ->where('id', $existMap[$key])
                                    ->update('sales_pincode', $data);

                                if ($update) {
                                    $updateCount++;
                                }

                            } else {
                                $insertData[] = $data;
                                $insertCount++;

                                $existMap[$key] = true;
                            }
                        }

                        if (!empty($insertData)) {
                            $this->db->insert_batch('sales_pincode', $insertData);
                        }

                    
                        $notAddCount = $rowCount - ($insertCount + $updateCount);

                  
                        $msg = 'Sales Pincode Imported Successfully.
                            Total Rows (' . $rowCount . ')
                            | Inserted (' . $insertCount . ')
                            | Updated (' . $updateCount . ')
                            | Not Inserted (' . $notAddCount . ')';

                        if (!empty($notFoundService)) {
                            $msg .= '<br> Service Not Found: ' . implode(', ', array_unique($notFoundService));
                        }

                        $this->session->set_flashdata('error', $msg);
                        $this->session->set_flashdata('error_class', 'alert-success');

                    } else {
                        $this->session->set_flashdata('error', 'CSV file is empty.');
                        $this->session->set_flashdata('error_class', 'alert-danger');
                    }

                } else {
                    $this->session->set_flashdata('error', 'Error uploading file. Please try again.');
                    $this->session->set_flashdata('error_class', 'alert-danger');
                }

            } else {
                $this->session->set_flashdata('error', 'Invalid file type. Upload CSV Only.');
                $this->session->set_flashdata('error_class', 'alert-danger');
            }
        }

        redirect('admin/pincode/sales_pincode');
    }

    public function delete_sales_pincode(){
        $this->supportmodel->delete('sales_pincode',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/pincode/sales_pincode');
    }
     public function xpressbees_pincode($count=0){
        if(!in_array("View Pincode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if(!empty($this->input->post('pincode'))){ $condition = array('pincode'=> $this->input->post('pincode'));}
        else {$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/pincode/xpressbees_pincode";
        $config["total_rows"] = $this->supportmodel->getRows('xpressbees_pincode',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('xpressbees_pincode',$config["per_page"], $page,'ASC',$condition);
        $this->load->view('admin/header',['page_title'=>'Xpressbees Pincodes']);
        $this->load->view('admin/xpressbees_pincode', $data);
        $this->load->view('admin/footer');
    }

    public function import_xpressbees_pincode()
    {

        if ($this->input->post('importSubmit')) {

            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');

            if ($this->form_validation->run() == true) {

                $insertCount = $updateCount = $rowCount = $notAddCount = 0;

                if (is_uploaded_file($_FILES['file']['tmp_name'])) {

                    $this->load->library('CSVReader');
                    $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);

                    if (!empty($csvData)) {

                        foreach ($csvData as $row) {
                            $rowCount++;
                            $oda = 0;
                            if (!isset($row['PINCODE']) || trim($row['PINCODE']) == '') {
                                continue;
                            }
                            if (isset($row['ODA']) && strtoupper(trim($row['ODA'])) == 'ODA') {
                                $oda = 1;
                            }
                           
                            $memData = array(
                                'pincode'   => $row['PINCODE'],
                                'state'     => $row['STATE'],
                                'oda'       => $oda,     
                                'sale_zone' => $row['SALE_ZONE'],
                                'oda_km'    => $row['ODA_KM'] ?? ''
                            );

                            // Check existing pincode
                            $condition = array('pincode' => $row['PINCODE']);
                            $prevCount = $this->supportmodel->getRows('xpressbees_pincode', $condition);

                            if ($prevCount > 0) {
                                $update = $this->supportmodel->update_condition('xpressbees_pincode', $memData, $condition);
                                if ($update) {
                                    $updateCount++;
                                }
                            } else {
                                $insert = $this->supportmodel->insert('xpressbees_pincode', $memData);
                                if ($insert) {
                                    $insertCount++;
                                }
                            }
                        }

                        // Summary
                        $notAddCount = ($rowCount - ($insertCount + $updateCount));

                        $msg = 'Xpressbees Pincode Imported Successfully.
                        Total Rows (' . $rowCount . ')
                        | Inserted (' . $insertCount . ')
                        | Updated (' . $updateCount . ')
                        | Not Inserted (' . $notAddCount . ')';

                        $this->session->set_flashdata('error', $msg);
                        $this->session->set_flashdata('error_class', 'alert-success');

                    }

                } else {
                    $this->session->set_flashdata('error', 'Error uploading file. Please try again.');
                    $this->session->set_flashdata('error_class', 'alert-danger');
                }

            } else {
                $this->session->set_flashdata('error', 'Invalid file type. Upload CSV Only.');
                $this->session->set_flashdata('error_class', 'alert-danger');
            }
        }

        redirect('admin/pincode/xpressbees_pincode');
    }

    public function delete_xpressbees_pincode(){
        $this->supportmodel->delete('xpressbees_pincode',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/pincode/xpressbees_pincode');
    }

}