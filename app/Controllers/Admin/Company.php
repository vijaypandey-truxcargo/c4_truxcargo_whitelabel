<?php

namespace App\Controllers\Admin;
class Company extends MasterController
{
    public function index($count=0){
          if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
        $condition='1=1';
        $config = array();
        $config["base_url"] = site_url("admin/company/index");
        $config["total_rows"] = $this->supportmodel->getRows('company',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->masterPagination($config);
        $page = ($this->masterSegment(4))? $this->masterSegment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->masterLinks();
        $data['code'] = $this->supportmodel->show_limit('company',$config["per_page"], $page,'Desc',$condition);

        $data['key'] = $this->supportmodel->distinct_rows('company','id','ASC');

        $this->masterView('admin/header',['page_title'=>'Company']);
        $this->masterView('admin/master/company', $data);
        return $this->masterView('admin/footer');
    }

    public function add_company(){

    if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
      $this->masterView('admin/header');
      $this->masterView('admin/master/add_company');
      return $this->masterView('admin/footer');
    }

    public function insert_company(){

        $user = session()->get('admin_user');
        $updated_by = $user->id;
        $date = date('Y-m-d H:i:s');

        $post = $this->masterPost();
        unset($post['submit']);

        $data = [
            'code'       => $post['code'],
            'name'       => $post['name'],
            'website'    => $post['website'],
            'email'      => $post['email'],
            'phone'      => $post['phone'],
            'state'      => $post['state'],
            'pincode'    => $post['pincode'],
            'pan_number' => $post['pan_number'],
            'cin_number' => $post['cin_number'],
            'gst_number' => $post['gst_number'],
            'sac_code'   => $post['sac_code'],
            'city'       => $post['city'],
            'status'     => $post['status'],
            'address'    => $post['address'],
            'created_at' => $date,
            'updated_by' => $updated_by,
        ];

        if ($this->supportmodel->insert('company', $data)) {
            
            $activityData = [

                'user_id' => session()->get('admin_login_id'),

                'user_name' => session()->get('admin_user')->userName,

                'module_name' => 'Company',

                'action_type' => 'INSERT',

                'old_data' => null,

                'new_data' => json_encode($data),

                'ip_address' => $this->request->getIPAddress(),

                'created_at' => date('Y-m-d H:i:s')
            ];

            // $this->supportmodel->insert('activity_logs',$activityData);
            $this->supportmodel->save_activity_log($activityData);
            
            session()->setFlashdata('error','Successfully Added.');
            session()->setFlashdata('error_class','alert-success');
            return $this->masterRedirect('admin/company');
        } else {
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/company/add_company');
        }

    }

    public function edit_company($id){
        if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header');
        $data = $this->supportmodel->find('company',$id);
        $this->masterView('admin/master/edit_company', compact('data'));
        return $this->masterView('admin/footer');
    }

    public function update_company($id){
         $post= $this->masterPost();
         $user = session()->get('admin_user');
         $updated_by = $user->id;
         $old_company = $this->supportmodel->find('company',$id);
         
         unset($post['submit']);
         unset($post['Update']);
            $data = [
            'code'       => $post['code'],
            'name'       => $post['name'],
            'website'    => $post['website'],
            'email'      => $post['email'],
            'phone'      => $post['phone'],
            'state'      => $post['state'],
            'pincode'    => $post['pincode'],
            'pan_number' => $post['pan_number'],
            'cin_number' => $post['cin_number'],
            'gst_number' => $post['gst_number'],
            'sac_code'   => $post['sac_code'],
            'city'       => $post['city'],
            'status'     => $post['status'],
            'address'    => $post['address'],
            'updated_by' => $updated_by,
        ];
         if($this->supportmodel->update('company',$data,$id)){
            
            $logOldData = (array) $old_company;

            // NEW DATA
            $logNewData = $data;

            // ACTIVITY LOG DATA
            $activityData = [

                'user_id' => session()->get('admin_login_id'),

                'user_name' => $user->userName,

                'module_name' => 'Company',

                'action_type' => 'UPDATE',

                'old_data' => json_encode($logOldData),

                'new_data' => json_encode($logNewData),

                'ip_address' => $this->request->getIPAddress(),

                'created_at' => date('Y-m-d H:i:s')
            ];
            
            //  $this->supportmodel->insert('activity_logs',$activityData);
             $this->supportmodel->save_activity_log($activityData);
             session()->setFlashdata('error','Successfully Updated.');
             session()->setFlashdata('error_class','alert-success');
            return $this->masterRedirect('admin/company');
         }
        else {
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect("admin/company/edit_company/{$id}");
        }
    }

    public function delete_company()
    {
        $id = $this->masterPost('id');

        $user = session()->get('admin_user');

        $oldData = $this->supportmodel->find('company', $id);

        if ($this->supportmodel->delete('company', $id)) {

            $logOldData = (array) $oldData;

            $activityData = [

                'user_id' => session()->get('admin_login_id'),

                'user_name' => $user->userName,

                'module_name' => 'Company',

                'action_type' => 'DELETE',

                'old_data' => json_encode($logOldData),

                'new_data' => null,

                'ip_address' => $this->request->getIPAddress(),

                'created_at' => date('Y-m-d H:i:s')
            ];

            // SAVE ACTIVITY LOG
            // $this->supportmodel->insert('activity_logs',$activityData);
            $this->supportmodel->save_activity_log($activityData);

            // SUCCESS MESSAGE
            session()->setFlashdata( 'error', 'Successfully Delete.' );
            session()->setFlashdata('error_class','alert-success');

        } else {
            session()->setFlashdata( 'error', 'Failed To Delete.' );
            session()->setFlashdata('error_class','alert-danger');
        }

        return $this->masterRedirect('admin/company');
    }


    public function export_ticket_company()
    {
        $data = $this->supportmodel->show('company',$order='DESC');
        $filename = 'Company_' . date('Ymd_His') . '.csv';

        $output = fopen('php://temp', 'w+');

        fputcsv($output, ['#','Code','Name','Phone','Email','Addeess','Website','City','State','Pincode','Pan Number','Cin Number','Gst Number','SAC Code','Created At','Status']);
        $i = 1;
        foreach ($data as $row) {
                fputcsv($output, [
                   $i++,
                    $row->code ?? '',
                    $row->name ?? '',
                    $row->phone ?? '',
                    $row->email ?? '',
                    $row->address ?? '',
                    $row->website ?? '',
                    $row->city ?? '',
                    $row->state ?? '',
                    $row->pincode ?? '',
                    $row->pan_number ?? '',
                    $row->cin_number ?? '',
                    $row->gst_number ?? '',
                    $row->sac_code ?? '',
                    $row->created_at ?? '',
                    $row->status == 1 ? 'Active' : 'Inactive'
                ]);
        }

        return $this->masterCsvResponse($output, $filename);
    }

    public function export_sample_company(){

        $file_path = FCPATH . 'assets/sample-import-company.csv';
        if (file_exists($file_path)) {
            return $this->masterDownload($file_path, NULL);
        } else {
            session()->setFlashdata('error', 'Some thing went wrong. Please try again.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/company');
        }
    }
    public function import_company()
    {
        if ($this->masterPost('importSubmit')) {
    
            if (! $this->masterCsvUpload()) {
                session()->setFlashdata('error', 'No file uploaded.');
                session()->setFlashdata('error_class', 'alert-danger');
                return $this->masterRedirect('admin/company');
            }
    
            $filePath = $this->masterCsvUpload()->getTempName();
            $raw = file_get_contents($filePath);
            $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
            file_put_contents($filePath, $raw);
    
            
            $csv = array_map('str_getcsv', file($filePath));
    
            if (empty($csv) || count($csv) < 2) {
                session()->setFlashdata('error', 'CSV file is empty.');
                session()->setFlashdata('error_class', 'alert-danger');
                return $this->masterRedirect('admin/company');
            }
    
            $header = array_map('trim', $csv[0]);
            $csvData = [];
    
            for ($i = 1; $i < count($csv); $i++) {
                if (count($csv[$i]) == count($header)) {
                    $csvData[] = array_combine($header, $csv[$i]);
                }
            }
    
            $insertCount = 0;
            $updateCount = 0;
            $rowCount = 0;
            $missingCode = 0;
    
            $missingCodesList = [];
    
            foreach ($csvData as $row) {
    
                $rowCount++;
    
                if (empty(trim($row['Code']))) {
                    $missingCode++;
                    $missingCodesList[] = $row['Name'] ?? 'Unknown';
                    continue;
                }
    
                $status = (trim($row['Status']) === 'Active') ? 1 : 0;
    
                $memData = [
                    'code'       => trim($row['Code']),
                    'name'       => trim($row['Name']),
                    'website'    => $row['Website'] ?? $row['website'] ?? '',
                    'email'      => $row['Email'] ?? '',
                    'phone'      => $row['Phone'] ?? '',
                    'city'       => $row['City'] ?? '',
                    'state'      => $row['State'] ?? $row['state'] ?? '',
                    'address'    => $row['Address'] ?? $row['Addeess'] ?? '',
                    'pincode'    => $row['Pincode'] ?? '',
                    'pan_number' => $row['Pan Number'] ?? '',
                    'cin_number' => $row['Cin Number'] ?? '',
                    'gst_number' => $row['Gst Number'] ?? '',
                    'sac_code'   => $row['SAC Code'] ?? '',
                    'status'     => $status,
                    'created_at' => date('Y-m-d H:i:s')
                ];
    
                $condition = ['code' => trim($row['Code'])];
                $prevCount = $this->supportmodel->getRows('company', $condition);
                $condition = [
                    'code' => trim($row['Code'])
                ];
    
                $prevCompany = $this->db ->where($condition) ->get('company') ->getRowArray();
    
                if ($prevCount > 0) {
                    if ($this->supportmodel->update_condition('company', $memData, $condition)) {
                        $updateCount++;
                         $activityData = [
    
                            'user_id' => session()->get('admin_login_id'),
    
                            'user_name' => session()->get('admin_user')->userName,
    
                            'module_name' => 'Company',
    
                            'action_type' => 'UPDATE WHILE IMPORT',
    
                            'old_data' => json_encode(
                                $prevCompany
                            ),
    
                            'new_data' => json_encode(
                                $memData
                            ),
    
                            'ip_address' => $this->request->getIPAddress(),
    
                            'created_at' => date(
                                'Y-m-d H:i:s'
                            )
                        ];
                        
                       $this->supportmodel->save_activity_log($activityData);
                    }
                } else {
                    if ($this->supportmodel->insert('company', $memData)) {
                        $insertCount++;
                        
                        $activityData = [
    
                            'user_id' => session()->get('admin_login_id'),
    
                            'user_name' => session()->get('admin_user')->userName,
    
                            'module_name' => 'Company',
    
                            'action_type' => 'INSERT WHILE IMPORT',
    
                            'old_data' => null,
    
                            'new_data' => json_encode(
                                $memData
                            ),
    
                            'ip_address' => $this->request->getIPAddress(),
    
                            'created_at' => date(
                                'Y-m-d H:i:s'
                            )
                        ];
    
                        $this->supportmodel->insert('activity_logs',$activityData);
                    }
                }
            }
    
            $msg  = "Company import done. Total ($rowCount) | Inserted ($insertCount) | Updated ($updateCount)";
            $msg .= " | Missing Code ($missingCode)";
    
            if (!empty($missingCodesList)) {
                $msg .= "<br><b>Missing Code For:</b> " . implode(', ', array_unique($missingCodesList));
            }
    
            session()->setFlashdata('error', $msg);
            session()->setFlashdata('error_class', 'alert-success');
    
            return $this->masterRedirect('admin/company');
        }
    
        return $this->masterRedirect('admin/company');
    }

    
}
