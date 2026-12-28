<?php

namespace App\Controllers\Admin;
class Master extends MasterController
{
    public function hub_masters($count = 0)
    {
        if (! $this->hasMasterPermission()) {
            return $this->masterRedirect("admin/login/dashboard");
        }

        // FILTER
        $selected_code   = $this->masterPost('code');
        $selected_status = $this->masterPost('status');

        if (!empty($this->masterPost('apply'))) {
            session()->set('filter_hub_code', $selected_code);
            session()->set('filter_hub_status', $selected_status);
        }

        $filter_code   = session()->get('filter_hub_code');
        $filter_status = session()->get('filter_hub_status');

        $condition = "1=1";

        if (!empty($filter_code) && $filter_code != "All") {
            $condition .= " AND code = " . $this->db->escape((string) $filter_code);
        }

        if ($filter_status !== "" && $filter_status !== null && $filter_status != "All") {
            $condition .= " AND status = " . $this->db->escape((string) $filter_status);
        }

        // PAGINATION
        $config["base_url"] = site_url("admin/master/hub_masters");
        $config["total_rows"] = $this->supportmodel->getRows('hub', $condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->masterPagination($config);

        $page = ($this->masterSegment(4)) ? $this->masterSegment(4) : 0;

        $data["count"] = $page;
        $data["links"] = $this->masterLinks();

        $data['code'] = $this->supportmodel->show_limit(
            'hub',
            $config["per_page"],
            $page,
            'DESC',
            $condition
        );

        $data['hub_list'] = $this->supportmodel->show('hub');

        $data['selected_code']   = $filter_code;
        $data['selected_status'] = $filter_status;

        $this->masterView('admin/header', ['page_title' => 'Hub Master']);
        $this->masterView('admin/master/hub', $data);
        return $this->masterView('admin/footer');
    }


    public function add_hub(){

    if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
        $data = $this->supportmodel->show('hub',$order='ASC');
      $companies =   $this->supportmodel->show_condition('company','ASC',array('status'=> 1));

      $this->masterView('admin/header');
      $this->masterView('admin/master/add_hub',compact('data','companies'));
      return $this->masterView('admin/footer');
    }

    public function insert_hub(){

        $user = session()->get('admin_user');
        $updated_by = $user->id;
        $date = date('Y-m-d H:i:s');

        $post = $this->masterPost();
        unset($post['submit']);

        $data = [
            'code'       => $post['code'],
            'name'       => $post['name'],
            'type'       => $post['type'],
            'email_id'   => $post['email_id'],
            'company'    => $post['company'],
            'phone'      => $post['phone'],
            'address'    => $post['address'],
            'status'     => $post['status'],
            'created_at' => $date,
            'updated_by' => $updated_by,
        ];

        if ($this->supportmodel->insert('hub', $data)) {
        
        // ACTIVITY LOG DATA
        
            $activityData = [
                'user_id' => session()->get('admin_login_id'),
                'user_name' => session()->get('admin_user')->userName,
                'module_name' => 'Hub',
                'action_type' => 'INSERT', 
                'old_data' => null,
                'new_data' => json_encode($data),
                'ip_address' => $this->request->getIPAddress(),
                'created_at' => date('Y-m-d H:i:s')
            ];
    
            // SAVE ACTIVITY LOG
            $this->supportmodel->save_activity_log($activityData);
        
            session()->setFlashdata('error','Successfully Added.');
            session()->setFlashdata('error_class','alert-success');
            return $this->masterRedirect('admin/master/hub_masters');
        } else {
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/master/add_hub');
        }

    }

    public function edit_hub($id){
        if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header');
        $condition = "hub.id=$id";
        $data = $this->supportmodel->inner_join('hub','company','company.id as company_id,company.name as company_name,hub.id,hub.code,hub.code,hub.type,hub.name,hub.phone,hub.email_id,hub.address,hub.status','hub.company=company.id',$condition);
        $data = $data[0];
        $companies =   $this->supportmodel->show_condition('company','ASC',array('status'=> 1));
        $this->masterView('admin/master/edit_hub', compact('data','companies'));
        return $this->masterView('admin/footer');
    }

    public function update_hub($id){
         $post= $this->masterPost();
         $user = session()->get('admin_user');
         $updated_by = $user->id;
         $oldData = $this->supportmodel->find('hub', $id);
         unset($post['submit']);
         unset($post['Update']);
            $data = [
            'code'       => $post['code'],
            'name'       => $post['name'],
            'type'       => $post['type'],
            'email_id'   => $post['email_id'],
            'company'    => $post['company'],
            'phone'      => $post['phone'],
            'address'    => $post['address'],
            'status'     => $post['status'],
            'updated_by' => $updated_by,
        ];
         if($this->supportmodel->update('hub',$data,$id)){
                 $logOldData = (array) $oldData;
                $logNewData = $data;
                $activityData = [
    
                'user_id' => session()->get('admin_login_id'),
                'user_name' => session()->get('admin_user')->userName,
                'module_name' => 'Hub',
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
            return $this->masterRedirect('admin/master/hub_masters');
         }
        else {
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect("admin/master/edit_hub/{$id}");
        }
    }

     public function delete_hub()
    {

            $id = $this->masterPost('id');
            $oldData = $this->supportmodel->find('hub', $id);

              if ($this->supportmodel->delete('hub', $id)) {

            // CONVERT OBJECT TO ARRAY
            $logOldData = (array) $oldData;

            // ACTIVITY LOG DATA
            $activityData = [

            'user_id' => session()->get('admin_login_id'),
            'user_name' => session()->get('admin_user')->userName,
            'module_name' => 'Hub',
            'action_type' => 'DELETE',
            'old_data' => json_encode($logOldData),
            'new_data' => null,
            'ip_address' => $this->request->getIPAddress(),
            'created_at' => date('Y-m-d H:i:s')
        ];

        // SAVE ACTIVITY LOG
        $this->supportmodel->save_activity_log($activityData);

        // SUCCESS MESSAGE
        session()->setFlashdata('error','Successfully Delete.');

        session()->setFlashdata('error_class','alert-success');

    } else {

        // FAILED MESSAGE
        session()->setFlashdata('error','Failed To Delete.');

        session()->setFlashdata('error_class','alert-danger');
    }

        return $this->masterRedirect('admin/master/hub_masters');
    }


    public function export_ticket_hub()
    {
        $data = $this->supportmodel->show('hub',$order='DESC');
        $filename = 'Hub_Master_' . date('Ymd_His') . '.csv';

        $output = fopen('php://temp', 'w+');

        fputcsv($output, ['#','Code','Type','Name','Phone','Email id','Company','Addeess','Created At','Status']);
        $i = 1;
        foreach ($data as $row) {
              $company = $this->supportmodel->search('company', ['id' => $row->company]);
                $company = is_array($company) ? $company[0] : $company;
                $company_code = $company->code ?? $company->code ?? null;
                fputcsv($output, [
                   $i++,
                    $row->code ?? '',
                    $row->type ?? '',
                    $row->name ?? '',
                    $row->phone ?? '',
                    $row->email_id ?? '',
                    $company_code ?? '',
                    $row->address ?? '',
                    $row->created_at ?? '',
                    $row->status == 1 ? 'Active' : 'Inactive'
                ]);
        }

        return $this->masterCsvResponse($output, $filename);
    }

    public function import_hub()
    {
        if ($this->masterPost('importSubmit')) {
    
            if (! $this->masterCsvUpload()) {
                session()->setFlashdata('error', 'No file uploaded.');
                session()->setFlashdata('error_class', 'alert-danger');
                return $this->masterRedirect('admin/master/hub_masters');
            }
    
            $filePath = $this->masterCsvUpload()->getTempName();
            $raw = file_get_contents($filePath);
            $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
            file_put_contents($filePath, $raw);
    
            $csv = array_map('str_getcsv', file($filePath));
    
            if (empty($csv) || count($csv) < 2) {
                session()->setFlashdata('error', 'CSV file is empty.');
                session()->setFlashdata('error_class', 'alert-danger');
                return $this->masterRedirect('admin/master/hub_masters');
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
            $companyNotFound = 0;
            $inactiveCompanyCount = 0;
    
            $missingCompanies = [];
            $inactiveCompanies = [];
    
            foreach ($csvData as $row) {
    
                $rowCount++;
    
                if (empty(trim($row['Code']))) {
                    continue;
                }
                
                $status = (trim($row['Status']) === 'Active') ? 1 : 0;
    
                $company = $this->supportmodel->search('company', ['code' => trim($row['Company Code'])]);
                
                if (empty($company)) {
                    $companyNotFound++;
                    $missingCompanies[] = $row['Company Code'];
                    continue;
                }
    
                $company = is_array($company) ? $company[0] : $company;
    
                if ($company->status == 0) {
                    $inactiveCompanyCount++;
                    $inactiveCompanies[] = $row['Company Code'];
                    continue;
                }
    
                $company_id = $company->id ?? $company->company_id ?? null;

                $memData = [
                    'code'       => trim($row['Code']),
                    'name'       => trim($row['Name']),
                    'type'       => trim($row['Type']),
                    'email_id'   => $row['Email'] ?? '',
                    'company'    => $company_id,
                    'address'    => $row['Address'] ?? '',
                    'phone'      => $row['Phone'] ?? '',
                    'status'     => $status,
                    'created_at' => date('Y-m-d H:i:s')
                ];
    
                $condition = ['code' => trim($row['Code'])];
                $prevCount = $this->supportmodel->getRows('hub', $condition);
                $prevHub = $this->db->where($condition)->get('hub')->getRowArray();
    
                if ($prevCount > 0) {
                    if ($this->supportmodel->update_condition('hub', $memData, $condition)) {
                        $updateCount++;
                        
                        $activityData = [

                        'user_id' => session()->get('admin_login_id'),

                        'user_name' => session()->get('admin_user')->userName,

                        'module_name' => 'UPDATE WHILE IMPORT HUB',

                        'action_type' => 'UPDATE',

                        'old_data' => json_encode(
                            $prevHub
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
                    if ($this->supportmodel->insert('hub', $memData)) {
                        $insertCount++;
                        $activityData = [

                        'user_id' => session()->get('admin_login_id'),
                        'user_name' => session()->get('admin_user')->userName,
                        'module_name' => 'Hub',
                        'action_type' => 'INSERT',
                        'old_data' => null,
                        'new_data' => json_encode(
                            $memData
                        ),
                        'ip_address' => $this->request->getIPAddress(),
                        'created_at' => date('Y-m-d H:i:s')
                    ];

                       $this->supportmodel->save_activity_log($activityData);
                    
                    }
                }
            } 
    
            $notAddCount = $rowCount - ($insertCount + $updateCount + $companyNotFound + $inactiveCompanyCount);
    
            $msg  = "Hub import done. Total ($rowCount) | Inserted ($insertCount) | Updated ($updateCount)";
            $msg .= " | Not Inserted ($notAddCount)";
            $msg .= " | Company Not Found ($companyNotFound)";
            $msg .= " | Inactive Companies ($inactiveCompanyCount)";
    
            if (!empty($missingCompanies)) {
                $msg .= "<br><b>Missing Companies:</b> " . implode(', ', array_unique($missingCompanies));
            }
    
            if (!empty($inactiveCompanies)) {
                $msg .= "<br><b>Inactive Companies:</b> " . implode(', ', array_unique($inactiveCompanies));
            }
    
            session()->setFlashdata('error', $msg);
            session()->setFlashdata('error_class', 'alert-success');
    
            return $this->masterRedirect('admin/master/hub_masters');
        }
    
        return $this->masterRedirect('admin/master/hub_masters');
    }

   public function export_sample_hub(){

        $file_path = FCPATH . 'assets/sample-import-hub.csv';
        if (file_exists($file_path)) {
            return $this->masterDownload($file_path, NULL);
        } else {
            session()->setFlashdata('error', 'Some thing went wrong. Please try again.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/master/hub_masters');
        }
    }


}