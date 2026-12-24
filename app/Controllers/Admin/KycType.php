<?php include 'Secure.php'; 
class KycType extends Secure{
    function __construct() {  parent::__construct(); }

    public function index($count=0){
       
          if(!in_array("Add Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $condition='1=1';
        $config = array();
        $config["base_url"] = base_url() . "admin/kycType";
        $config["total_rows"] = $this->supportmodel->getRows('kyc_type',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('kyc_type',$config["per_page"], $page,'Desc',$condition);

        $data['key'] = $this->supportmodel->distinct_rows('kyc_type','id','ASC');

        $this->load->view('admin/header',['page_title'=>'Kyc Type']);
        $this->load->view('admin/master/kyc_type', $data);
        $this->load->view('admin/footer');
    }

    public function add_kyc(){
        if(!in_array("Add Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $this->load->view('admin/master/add_kyc');
        $this->load->view('admin/footer');
    }
 
    public function insert_kyc(){

        $user = $this->session->userdata('admin_user');
        $updated_by = $user->id;
        $date = date('Y-m-d H:i:s');

        $post = $this->input->post();
        unset($post['submit']);

        $data = [
            'name'       => $post['name'],
            'status'     => $post['status'],
            'created_at' => $date
        ];

        $kycId = $this->supportmodel->insert('kyc_type', $data);

        if ($kycId) {
            $this->activitylogger->log('KYC Type', 'INSERT', $kycId, null, $data);
            $this->session->set_flashdata('error','Successfully Added.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/kycType');
        } else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/kycType/add_kyc');
        } 

    }
 
    public function edit_kyc($id){
        if(!in_array("Add Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $data = $this->supportmodel->find('kyc_type',$id);
        $this->load->view('admin/master/edit_kyc', compact('data'));
         $this->load->view('admin/footer');
    }

    public function update_kyc($id){
         $post= $this->input->post();
         $oldData = $this->supportmodel->find('kyc_type', $id);
         $user = $this->session->userdata('admin_user');
         $updated_by = $user->id;
         unset($post['submit']);
         unset($post['Update']);
            $data = [
            'name'       => $post['name'],
            'status'     => $post['status'],
            'updated_by' => $updated_by,
        ];
         if($this->supportmodel->update('kyc_type',$data,$id)){
             $this->activitylogger->log('KYC Type', 'UPDATE', $id, $oldData, $data);
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/kycType');
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/kycType/edit_kyc/{$id}");
        }
    }

        public function delete_kyc(){
            $id = (int)$this->input->post('id');
            $oldData = $this->supportmodel->find('kyc_type', $id);
            $deleted = $this->supportmodel->delete('kyc_type', $id);
            if ($deleted) {
                $this->activitylogger->log('KYC Type', 'DELETE', $id, $oldData, null);
            }
            $this->session->set_flashdata('error','Successfully Delete.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/kycType');
        }


    public function export_ticket_kyc()
    {
        $data = $this->supportmodel->show('kyc_type',$order='DESC');
        $filename = 'Kyc_list_' . date('Ymd_His') . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        fputcsv($output, ['#','Kyc Name','Created At','Status']);
        $i = 1;
        foreach ($data as $row) {
            $comments = $row->comment ?? '';
            $fixed = preg_replace('/}\s*{/', '},{', trim($comments));
            $decoded = json_decode($fixed);
            $firstComment = '';
            if (is_array($decoded) && isset($decoded[0]->comment)) {
                $firstComment = $decoded[0]->comment;
            }
                fputcsv($output, [
                   $i++,
                    $row->name ?? '',
                    $row->created_at ?? '',
                    $row->status == 1 ? 'Active' : 'Inactive'
                ]);
        }

        fclose($output);
        exit;
    }

    public function export_sample_kyc(){
          $this->load->helper('download');
        $file_path = FCPATH . 'assets/sample-import-kyc.csv';
        if (file_exists($file_path)) {
            force_download($file_path, NULL);
        } else {
            $this->session->set_flashdata('error', 'Some thing went wrong. Please try again.');
            $this->session->set_flashdata('error_class','alert-danger');
            redirect('admin/kycType');
        }
    }

    public function import_kyc(){
        $memData = array();
        if($this->input->post('importSubmit')){
             $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
             if($this->form_validation->run() == true){
                $insertCount = $updateCount = $rowCount = $notAddCount = 0;
                 if(is_uploaded_file($_FILES['file']['tmp_name'])){
                     $this->load->library('CSVReader');
                     $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);
                     if(!empty($csvData)){
                         $date = date('Y-m-d H:i:s');
                        foreach($csvData as $row){ $rowCount++;
                            $status =  $row['Status'] == 'Active' ? 1 : 0;
                            $memData = array(

                                'name' => $row['Kyc Name'],
                                'status'=> $status,
                                'created_at' => $date
                            );
                             $condition = array('name' => $row['Name']);
                             $prevCount = $this->supportmodel->getRows('kyc_type',$condition);
                             if($prevCount > 0){
                                  $oldData = $this->supportmodel->search('kyc_type', $condition);
                                  $update = $this->supportmodel->update_condition('kyc_type',$memData, $condition);
                                  if($update){
                                      $updateCount++;
                                      $this->activitylogger->log('KYC Type', 'UPDATE WHILE IMPORT', $oldData->id, $oldData, $memData);
                                  }
                            }else{
                                 $insert = $this->supportmodel->insert('kyc_type',$memData);
                                 if($insert){
                                     $insertCount++;
                                     $this->activitylogger->log('KYC Type', 'INSERT WHILE IMPORT', $insert, null, $memData);
                                 }
                            }
                        }
                        $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $successMsg = 'Kyc imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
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
        redirect('admin/kycType');
    }
}
