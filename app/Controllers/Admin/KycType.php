<?php

namespace App\Controllers\Admin;
class KycType extends MasterController
{
    public function index($count=0){
       
          if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
        $condition='1=1';
        $config = array();
        $config["base_url"] = site_url("admin/kycType");
        $config["total_rows"] = $this->supportmodel->getRows('kyc_type',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->masterPagination($config);
        $page = ($this->masterSegment(4))? $this->masterSegment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->masterLinks();
        $data['code'] = $this->supportmodel->show_limit('kyc_type',$config["per_page"], $page,'Desc',$condition);

        $data['key'] = $this->supportmodel->distinct_rows('kyc_type','id','ASC');

        $this->masterView('admin/header',['page_title'=>'Kyc Type']);
        $this->masterView('admin/master/kyc_type', $data);
        return $this->masterView('admin/footer');
    }

    public function add_kyc(){
        if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header');
        $this->masterView('admin/master/add_kyc');
        return $this->masterView('admin/footer');
    }
 
    public function insert_kyc(){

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

        $kycId = $this->supportmodel->insert('kyc_type', $data);

        if ($kycId) {
            $this->activitylogger->log('KYC Type', 'INSERT', $kycId, null, $data);
            session()->setFlashdata('error','Successfully Added.');
            session()->setFlashdata('error_class','alert-success');
            return $this->masterRedirect('admin/kycType');
        } else {
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/kycType/add_kyc');
        } 

    }
 
    public function edit_kyc($id){
        if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header');
        $data = $this->supportmodel->find('kyc_type',$id);
        $this->masterView('admin/master/edit_kyc', compact('data'));
         return $this->masterView('admin/footer');
    }

    public function update_kyc($id){
         $post= $this->masterPost();
         $oldData = $this->supportmodel->find('kyc_type', $id);
         $user = session()->get('admin_user');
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
             session()->setFlashdata('error','Successfully Updated.');
             session()->setFlashdata('error_class','alert-success');
            return $this->masterRedirect('admin/kycType');
         }
        else {
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect("admin/kycType/edit_kyc/{$id}");
        }
    }

        public function delete_kyc(){
            $id = (int)$this->masterPost('id');
            $oldData = $this->supportmodel->find('kyc_type', $id);
            $deleted = $this->supportmodel->delete('kyc_type', $id);
            if ($deleted) {
                $this->activitylogger->log('KYC Type', 'DELETE', $id, $oldData, null);
            }
            session()->setFlashdata('error','Successfully Delete.');
            session()->setFlashdata('error_class','alert-success');
            return $this->masterRedirect('admin/kycType');
        }


    public function export_ticket_kyc()
    {
        $data = $this->supportmodel->show('kyc_type',$order='DESC');
        $filename = 'Kyc_list_' . date('Ymd_His') . '.csv';

        $output = fopen('php://temp', 'w+');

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

        return $this->masterCsvResponse($output, $filename);
    }

    public function export_sample_kyc(){

        $file_path = FCPATH . 'assets/sample-import-kyc.csv';
        if (file_exists($file_path)) {
            return $this->masterDownload($file_path, NULL);
        } else {
            session()->setFlashdata('error', 'Some thing went wrong. Please try again.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/kycType');
        }
    }

    public function import_kyc(){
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

                                'name' => $row['Kyc Name'],
                                'status'=> $status,
                                'created_at' => $date
                            );
                             $condition = array('name' => $row['Kyc Name']);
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
        return $this->masterRedirect('admin/kycType');
    }
}
