<?php

namespace App\Controllers\Admin;
class Mode extends MasterController
{
    public function index($count=0){
          if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
        $condition='1=1';
        $config = array();
        $config["base_url"] = site_url("admin/mode/index");
        $config["total_rows"] = $this->supportmodel->getRows('mode',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->masterPagination($config);
        $page = ($this->masterSegment(4))? $this->masterSegment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->masterLinks();
        $data['code'] = $this->supportmodel->show_limit('mode',$config["per_page"], $page,'Desc',$condition);

        $data['key'] = $this->supportmodel->distinct_rows('mode','id','ASC');

        $this->masterView('admin/header',['page_title'=>'mode']);
        $this->masterView('admin/master/mode', $data);
        return $this->masterView('admin/footer');
    }

    public function add_mode(){
        if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header');
        $this->masterView('admin/master/add_mode');
        return $this->masterView('admin/footer');
    }

    public function insert_mode(){

        $user = session()->get('admin_user');
        $updated_by = $user->id;
        $date = date('Y-m-d H:i:s');

        $post = $this->masterPost();
        unset($post['submit']);

        $data = [
            'name'       => $post['name'],
            'status'     => $post['status'],
            'created_at' => $date
        ];

        if ($this->supportmodel->insert('mode', $data)) {
            $activityData = [
                'user_id' => session()->get('admin_login_id'),
                'user_name' => session()->get('admin_user')->userName,
                'module_name' => 'Mode',
                'action_type' => 'INSERT',
                'old_data' => null,
                'new_data' => json_encode($post),
                'ip_address' => $this->request->getIPAddress(),
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $this->supportmodel->save_activity_log($activityData);
             
            session()->setFlashdata('error','Successfully Added.');
            session()->setFlashdata('error_class','alert-success');
            return $this->masterRedirect('admin/mode');
        } else {
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/mode/add_mode');
        }

    }

    public function edit_mode($id){
        if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header');
        $data = $this->supportmodel->find('mode',$id);
        $this->masterView('admin/master/edit_mode', compact('data'));
         return $this->masterView('admin/footer');
    }

    public function update_mode($id){
         $post= $this->masterPost();
         $user = session()->get('admin_user');
         $oldData = $this->supportmodel->find('mode', $id);
         $updated_by = $user->id;
         unset($post['submit']);
         unset($post['Update']);
            $data = [
            'name'       => $post['name'],
            'status'     => $post['status'],
            'updated_by' => $updated_by,
        ];
         if($this->supportmodel->update('mode',$data,$id)){
            
            $logOldData = (array) $oldData;
            $logNewData = $post;
            $activityData = [

            'user_id' => session()->get('admin_login_id'),
            'user_name' => session()->get('admin_user')->userName,
            'module_name' => 'Mode',
            'action_type' => 'UPDATE',
            'old_data' => json_encode($logOldData),
            'new_data' => json_encode($logNewData),
            'ip_address' => $this->request->getIPAddress(),
            'created_at' => date('Y-m-d H:i:s')
        ];
     
            // SAVE ACTIVITY LOG
             $this->supportmodel->save_activity_log($activityData);
             session()->setFlashdata('error','Successfully Updated.');
             session()->setFlashdata('error_class','alert-success');
            return $this->masterRedirect('admin/mode');
         }
        else {
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect("admin/mode/edit_mode/{$id}");
        }
    }  

        public function delete_mode(){  
            $id = $this->masterPost('id');
            $oldData = $this->supportmodel->find('mode', $id);
            
            if ($this->supportmodel->delete('mode', $id)) {
                $logOldData = (array) $oldData;
                $activityData = [
                    'user_id' => session()->get('admin_login_id'),
                    'user_name' => session()->get('admin_user')->userName,
                    'module_name' => 'Mode',
                    'action_type' => 'DELETE',
                    'old_data' => json_encode($logOldData),
                    'new_data' => null,
                    'ip_address' => $this->request->getIPAddress(),
                    'created_at' => date('Y-m-d H:i:s')
                ];

                $this->supportmodel->save_activity_log($activityData);
                session()->setFlashdata('error','Successfully Delete.');
                session()->setFlashdata('error_class','alert-success');
            

            }else{

                session()->setFlashdata('error','Failed To Delete.');
                session()->setFlashdata('error_class','alert-danger');
            
            }
             return $this->masterRedirect('admin/mode');
        }


    public function export_ticket_mode()
    {
        $data = $this->supportmodel->show('mode',$order='DESC');
        $filename = 'mode_list_' . date('Ymd_His') . '.csv';

        $output = fopen('php://temp', 'w+');

        fputcsv($output, ['#','Name','Created At','Status']);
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

        return $this->masterCsvResponse($output, $filename);
    }

    public function export_sample_mode(){

        $file_path = FCPATH . 'assets/sample-import-mode.csv';
        if (file_exists($file_path)) {
            return $this->masterDownload($file_path, NULL);
        } else {
            session()->setFlashdata('error', 'Some thing went wrong. Please try again.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/mode');
        }
    }

    public function import_mode(){
        $memData = array();
        if($this->masterPost('importSubmit')){
             $this->form_validation->setRule('file', 'CSV file', 'uploaded[file]|ext_in[file,csv]');
             if($this->form_validation->run($this->masterPost()) == true){
                $insertCount = $updateCount = $rowCount = $notAddCount = 0;
                 if($this->masterCsvUpload() !== null){
                     $this->masterLibrary('CSVReader');
                     $csvData = $this->csvreader->parse_csv($this->masterCsvUpload()->getTempName());
                    // / print_r($csvData); die();
                     if(!empty($csvData)){
                         $date = date('Y-m-d H:i:s');
                        foreach($csvData as $row){ $rowCount++;
                            $status =  $row['Status'] == 'Active' ? 1 : 0;
                            $memData = array(

                                'name' => $row['Name'],
                                'status'=> $status,
                                'created_at' => $date
                            );
                             $condition = array('name' => $row['Name']);
                             $prevCount = $this->supportmodel->getRows('mode',$condition);
                             if($prevCount > 0){
                                  $update = $this->supportmodel->update_condition('mode',$memData, $condition);
                                  if($update){  $updateCount++; }
                            }else{
                                 $insert = $this->supportmodel->insert('mode',$memData);
                                 if($insert){ $insertCount++;}
                            }
                        }
                        $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $successMsg = 'mode imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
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
        return $this->masterRedirect('admin/mode');
    }
}