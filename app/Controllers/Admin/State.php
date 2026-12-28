<?php

namespace App\Controllers\Admin;
class State extends MasterController
{
    public function index($count=0){
          if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
        $condition='1=1';
        $config = array();
        $config["base_url"] = site_url("admin/state/index");
        $config["total_rows"] = $this->supportmodel->getRows('state',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->masterPagination($config);
        $page = ($this->masterSegment(4))? $this->masterSegment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->masterLinks();
        $data['code'] = $this->supportmodel->show_limit('state',$config["per_page"], $page,'Desc',$condition);

        $data['key'] = $this->supportmodel->distinct_rows('state','id','ASC');

        $this->masterView('admin/header',['page_title'=>'State']);
        $this->masterView('admin/master/state', $data);
        return $this->masterView('admin/footer');
    }

    public function add_state(){
        if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header');
        $this->masterView('admin/master/add_state');
        return $this->masterView('admin/footer');
    }

    public function insert_state(){

        $user = session()->get('admin_user');
        $updated_by = $user->id;
        $date = date('Y-m-d H:i:s');

        $post = $this->masterPost();
        unset($post['submit']);

        $data = [
            'states'       => $post['name'],
            'state_code'   => $post['state_code'],
            'status'     => $post['status']
        ];

        $stateId = $this->supportmodel->insert('state', $data);

        if ($stateId) {
            $this->activitylogger->log('State', 'INSERT', $stateId, null, $data);
            session()->setFlashdata('error','Successfully Added.');
            session()->setFlashdata('error_class','alert-success');
            return $this->masterRedirect('admin/state');
        } else {
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/state/add_state');
        }

    } 

    public function edit_state($id){ 
        if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header');
        $data = $this->supportmodel->find('state',$id);
        $this->masterView('admin/master/edit_state', compact('data'));
        return $this->masterView('admin/footer');
    }

    public function update_state($id){
         $post= $this->masterPost();
         $oldData = $this->supportmodel->find('state', $id);
         $user = session()->get('admin_user');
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
             session()->setFlashdata('error','Successfully Updated.');
             session()->setFlashdata('error_class','alert-success');
            return $this->masterRedirect('admin/state');
         }
        else {
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect("admin/state/edit_state/{$id}");
        }
    }

        public function delete_state(){
            $id = (int)$this->masterPost('id');
            $oldData = $this->supportmodel->find('state', $id);
            $deleted = $this->supportmodel->delete('state', $id);
            if ($deleted) {
                $this->activitylogger->log('State', 'DELETE', $id, $oldData, null);
            }
            session()->setFlashdata('error','Successfully Delete.');
            session()->setFlashdata('error_class','alert-success');
            return $this->masterRedirect('admin/state');
        }


    public function export_ticket_state()
    {
        $data = $this->supportmodel->show('state',$order='DESC');
        $filename = 'State_list_' . date('Ymd_His') . '.csv';

        $output = fopen('php://temp', 'w+');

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

        return $this->masterCsvResponse($output, $filename);
    }

    public function export_sample_state(){

        $file_path = FCPATH . 'assets/sample-import-state.csv';
        if (file_exists($file_path)) {
            return $this->masterDownload($file_path, NULL);
        } else {
            session()->setFlashdata('error', 'Some thing went wrong. Please try again.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/state');
        }
    }

    public function import_state(){
        $memData = array();
        if($this->masterPost('importSubmit')){
             $this->form_validation->setRule('file', 'CSV file', 'uploaded[file]|ext_in[file,csv]');
             if($this->form_validation->run($this->masterPost()) == true){
                $insertCount = $updateCount = $rowCount = $notAddCount = 0;
                 if($this->masterCsvUpload() !== null){
                     $this->masterLibrary('CSVReader');
                     $csvData = $this->csvreader->parse_csv($this->masterCsvUpload()->getTempName());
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
                         session()->setFlashdata('error', $successMsg);
                         session()->setFlashdata('error_class','alert-success');
                    }
                }else{
                    session()->setFlashdata('error', 'Error on file upload, please try again.');
                    session()->setFlashdata('error_class','alert-danger');
                }
            }else{
                session()->setFlashdata('error', 'Invalid file, please select only CSV file.');
                session()->setFlashdata('error_class','alert-danger');
            }

        }
        return $this->masterRedirect('admin/state');
    }
}
