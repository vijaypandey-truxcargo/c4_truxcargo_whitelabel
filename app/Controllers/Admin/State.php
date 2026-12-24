<?php include 'Secure.php';
class State extends Secure{
    function __construct() {  parent::__construct(); }

    public function index($count=0){
          if(!in_array("Add Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $condition='1=1';
        $config = array();
        $config["base_url"] = base_url() . "admin/state/index";
        $config["total_rows"] = $this->supportmodel->getRows('state',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0; 
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('state',$config["per_page"], $page,'Desc',$condition);

        $data['key'] = $this->supportmodel->distinct_rows('state','id','ASC');

        $this->load->view('admin/header',['page_title'=>'State']);
        $this->load->view('admin/master/state', $data);
        $this->load->view('admin/footer');
    }

    public function add_state(){
        if(!in_array("Add Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $this->load->view('admin/master/add_state');
        $this->load->view('admin/footer');
    }

    public function insert_state(){

        $user = $this->session->userdata('admin_user');
        $updated_by = $user->id;
        $date = date('Y-m-d H:i:s');

        $post = $this->input->post();
        unset($post['submit']);

        $data = [
            'states'       => $post['name'],
            'state_code'   => $post['state_code'],
            'status'     => $post['status']
        ];

        $stateId = $this->supportmodel->insert('state', $data);

        if ($stateId) {
            $this->activitylogger->log('State', 'INSERT', $stateId, null, $data);
            $this->session->set_flashdata('error','Successfully Added.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/state');
        } else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/state/add_state');
        }

    } 

    public function edit_state($id){ 
        if(!in_array("Add Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $data = $this->supportmodel->find('state',$id);
        $this->load->view('admin/master/edit_state', compact('data'));
        $this->load->view('admin/footer');
    }

    public function update_state($id){
         $post= $this->input->post();
         $oldData = $this->supportmodel->find('state', $id);
         $user = $this->session->userdata('admin_user');
         $updated_by = $user->id;
         unset($post['submit']);
         unset($post['Update']);
            $data = [
            'states'       => $post['name'],
            'state_code'   => $post['state_code'],
            'status'     => $post['status']
        ];
         if($this->supportmodel->update('state',$data,$id)){
             $this->activitylogger->log('State', 'UPDATE', $id, $oldData, $data);
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/state');
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/state/edit_state/{$id}");
        }
    }

        public function delete_state(){
            $id = (int)$this->input->post('id');
            $oldData = $this->supportmodel->find('state', $id);
            $deleted = $this->supportmodel->delete('state', $id);
            if ($deleted) {
                $this->activitylogger->log('State', 'DELETE', $id, $oldData, null);
            }
            $this->session->set_flashdata('error','Successfully Delete.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/state');
        }


    public function export_ticket_state()
    {
        $data = $this->supportmodel->show('state',$order='DESC');
        $filename = 'State_list_' . date('Ymd_His') . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        fputcsv($output, ['#','State Name','State Code','Status']);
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
                    $row->states ?? '',
                    $row->state_code ?? '',
                    $row->status == 1 ? 'Active' : 'Inactive'
                ]);
        }

        fclose($output);
        exit;
    }

    public function export_sample_state(){
          $this->load->helper('download');
        $file_path = FCPATH . 'assets/sample-import-state.csv';
        if (file_exists($file_path)) {
            force_download($file_path, NULL);
        } else {
            $this->session->set_flashdata('error', 'Some thing went wrong. Please try again.');
            $this->session->set_flashdata('error_class','alert-danger');
            redirect('admin/kycType');
        }
    }

    public function import_state(){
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

                                'states' => $row['State Name'],
                                'state_code' => $row['State Code'],
                                'status'=> $status
                            );
                             $condition = array('states' => $row['State Name']);
                             $prevCount = $this->supportmodel->getRows('state',$condition);
                             if($prevCount > 0){
                                  $oldData = $this->supportmodel->search('state', $condition);
                                  $update = $this->supportmodel->update_condition('state',$memData, $condition);
                                  if($update){
                                      $updateCount++;
                                      $this->activitylogger->log('State', 'UPDATE WHILE IMPORT', $oldData->id, $oldData, $memData);
                                  }
                            }else{
                                 $insert = $this->supportmodel->insert('state',$memData);
                                 if($insert){
                                     $insertCount++;
                                     $this->activitylogger->log('State', 'INSERT WHILE IMPORT', $insert, null, $memData);
                                 }
                            } 
                        } 
                        $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $successMsg = 'State imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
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
        redirect('admin/state');
    }
}
