<?php

namespace App\Controllers\Admin;
class Vendor extends MasterController
{
    public function index($count = 0)
    {
        if (! $this->hasMasterPermission()) {
            return $this->masterRedirect("admin/login/dashboard");
        }

        // FILTER VALUES
        $selected_name   = $this->masterPost('name');
        $selected_code   = $this->masterPost('code');
        $selected_status = $this->masterPost('status');

        if (!empty($this->masterPost('apply'))) {
            session()->set('filter_vendor_name', $selected_name);
            session()->set('filter_vendor_code', $selected_code);
            session()->set('filter_vendor_status', $selected_status);
        }

        $filter_name   = session()->get('filter_vendor_name');
        $filter_code   = session()->get('filter_vendor_code');
        $filter_status = session()->get('filter_vendor_status');

        $condition = "1=1";

        if (!empty($filter_name) && $filter_name != "All") {
            $condition .= " AND name = " . $this->db->escape((string) $filter_name);
        }

        if (!empty($filter_code) && $filter_code != "All") {
            $condition .= " AND code = " . $this->db->escape((string) $filter_code);
        }

        if ($filter_status !== "" && $filter_status !== null && $filter_status != "All") {
            $condition .= " AND status = " . $this->db->escape((string) $filter_status);
        }

        // PAGINATION
        $config["base_url"] = site_url("admin/vendor/index");
        $config["total_rows"] = $this->supportmodel->getRows('vendor', $condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->masterPagination($config);

        $page = ($this->masterSegment(4)) ? $this->masterSegment(4) : 0;

        $data["count"] = $page;
        $data["links"] = $this->masterLinks();

        $data['code'] = $this->supportmodel->show_limit(
            'vendor',
            $config["per_page"],
            $page,
            'DESC',
            $condition
        );

        // dropdown lists
        $data['vendor_list'] = $this->supportmodel->show('vendor');

        // selected values 
        $data['selected_name']   = $filter_name;
        $data['selected_code']   = $filter_code;
        $data['selected_status'] = $filter_status;

        $this->masterView('admin/header', ['page_title' => 'Vendor']);
        $this->masterView('admin/master/vendor', $data);
        return $this->masterView('admin/footer');
    }

    public function add_vendor(){
        if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
        $companies =   $this->supportmodel->show_condition('company','ASC',array('status'=> 1));
        $hub =   $this->supportmodel->show_condition('hub','ASC',array('status'=> 1));
        $this->masterView('admin/header',  ['page_title' => 'Add Vendor']);
        $this->masterView('admin/master/add_vendor',compact('companies','hub'));
        return $this->masterView('admin/footer');
    }

    public function insert_vendor(){
        $post = $this->masterFields(['name','code','email','phone','address','air_divisor','sfc_divisor','vendor_type','destination_hub','company','status','air_service','surface_min_weight','surface_min_freight','dp_min_weight','dp_min_freight','apex_min_weight','apex_min_freight']);
        
        if (!$this->normalizeVendorMinimums($post)) {
            session()->setFlashdata('error', 'Enter at least one of Minimum Weight or Min Freight. Values must be non-negative numbers.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect('admin/vendor/add_vendor');
        }
        if (!$this->normalizeAirService($post)) {
            return $this->masterRedirect('admin/vendor/add_vendor');
        }
        unset($post['max_weight'], $post['mode'], $post['min_weight'], $post['min_freight']);
        $post['mode'] = '0';
        $post['min_weight'] = 0;
        $post['max_weight'] = 0;
        $air_divisor = $this->masterPost('air_divisor');
        $sfc_divisor = $this->masterPost('sfc_divisor');

       if (
            ($air_divisor !== '' && !preg_match('/^\d{4}$/', $air_divisor)) ||
            ($sfc_divisor !== '' && !preg_match('/^\d{4}$/', $sfc_divisor))
        )
        { 
            session()->setFlashdata('error', 'Divisor must be exactly 4 digits.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect('admin/vendor/add_vendor');
        }
        
       
        unset($post['submit']);

        if ($this->supportmodel->insert('vendor', $post)) {
             
            $activityData = [
                'user_id' => session()->get('admin_login_id'),
                'user_name' => session()->get('admin_user')->userName,
                'module_name' => 'Vendor',
                'action_type' => 'INSERT',
                'old_data' => null,
                'new_data' => json_encode($post),
                'ip_address' => $this->request->getIPAddress(),
                'created_at' => date('Y-m-d H:i:s')
            ];
    
            $this->supportmodel->save_activity_log($activityData);
            session()->setFlashdata('error','Successfully Added.');
            session()->setFlashdata('error_class','alert-success');
            return $this->masterRedirect('admin/vendor');
        }else{
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/vendor/add_vendor');
        }

    }

    public function edit_vendor($id){
        if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header');
        $vendor = $this->supportmodel->find('vendor',$id);
        $companies =   $this->supportmodel->show_condition('company','ASC',array('status'=> 1));
        $hub =   $this->supportmodel->show_condition('hub','ASC',array('status'=> 1));
        $this->masterView('admin/master/edit_vendor', compact('vendor','companies','hub'));
        return $this->masterView('admin/footer');
    }

    public function update_vendor($id){

        $post= $this->masterFields(['name','code','email','phone','address','air_divisor','sfc_divisor','vendor_type','destination_hub','company','status','air_service','surface_min_weight','surface_min_freight','dp_min_weight','dp_min_freight','apex_min_weight','apex_min_freight']);
        $oldData = $this->supportmodel->find('vendor', $id);
        if (!$this->normalizeVendorMinimums($post)) {
            session()->setFlashdata('error', 'Enter at least one of Minimum Weight or Min Freight. Values must be non-negative numbers.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect('admin/vendor/edit_vendor/'.(int) $id);
        }
        if (!$this->normalizeAirService($post)) {
            return $this->masterRedirect('admin/vendor/edit_vendor/'.(int)$id);
        }
        unset($post['max_weight'], $post['mode'], $post['min_weight'], $post['min_freight']);
        $air_divisor = $this->masterPost('air_divisor');
        $sfc_divisor = $this->masterPost('sfc_divisor');

        if (
            ($air_divisor !== '' && !preg_match('/^\d{4}$/', $air_divisor)) ||
            ($sfc_divisor !== '' && !preg_match('/^\d{4}$/', $sfc_divisor))
        )
        {
            session()->setFlashdata('error', 'Divisor must be exactly 4 digits.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect("admin/vendor/edit_vendor/{$id}");
        }

         unset($post['submit']);
         unset($post['Update']);
         if($this->supportmodel->update('vendor',$post,$id)){

            $logOldData = (array) $oldData;
                $logNewData = $post;
                $activityData = [
    
                'user_id' => session()->get('admin_login_id'),
                'user_name' => session()->get('admin_user')->userName,
                'module_name' => 'Vendor',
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
            return $this->masterRedirect('admin/vendor');
         }
        else {
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect("admin/vendor/edit_vendor/{$id}");
        }
    }

    public function delete_vendor(){
        $id = $this->masterPost('id');
        $oldData = $this->supportmodel->find('vendor', $id);
        if ($this->supportmodel->delete('vendor', $id)) {
            $logOldData = (array) $oldData;
            $activityData = [

                'user_id' => session()->get('admin_login_id'),
                'user_name' => session()->get('admin_user')->userName,
                'module_name' => 'Vendor',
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
            return $this->masterRedirect('admin/vendor');
        
    }


    public function export_all()
    {
        $vendors = $this->supportmodel->show('vendor', 'DESC');

        $filename = 'vendor_' . date('Ymd_His') . '.csv';

        $output = fopen('php://temp', 'w+');

        // CSV Header (Correct Fields)
        fputcsv($output, [
            '#',
            'Vendor Name',
            'Vendor Code',
            'Email',
            'Phone',
            'Address',
            'Vendor Type',
            'Company Name',
            'Company Code',
            'Destination Hub',
            'Hub Code',
            'AIR-Divisor',
            'SFC-Divisor',
            'Surface Minimum Weight',
            'Surface Min Freight',
            'DP Minimum Weight',
            'DP Min Freight',
            'APEX Minimum Weight',
            'APEX Min Freight',
            'Status',
            'Created At'
        ]);

        $i = 1;

        foreach ($vendors as $row) {

            // Fetch Company Name
            $company = $this->supportmodel->search('company', ['id' => $row->company]);
            $company = is_array($company) ? ($company[0] ?? null) : $company;
            $company_name = $company->name ?? '';

            // Fetch Hub Name
            $hub = $this->supportmodel->search('hub', ['id' => $row->destination_hub]);
            $hub = is_array($hub) ? ($hub[0] ?? null) : $hub;
            $hub_name = $hub->name ?? '';

            fputcsv($output, [
                $i++,
                $row->name ?? '',
                $row->code ?? '',
                $row->email ?? '',
                $row->phone ?? '',
                $row->address ?? '',
                $row->vendor_type ?? '',
                $company_name,
                $company->code ?? '',
                $hub_name,
                $hub->code ?? '',
                $row->air_divisor ?? '',
                $row->sfc_divisor ?? '',
                $row->surface_min_weight ?? '',
                $row->surface_min_freight ?? '',
                $row->dp_min_weight ?? '',
                $row->dp_min_freight ?? '',
                $row->apex_min_weight ?? '',
                $row->apex_min_freight ?? '',
                $row->status == 1 ? 'Active' : 'Inactive',
                $row->created_at ?? ''
            ]);
        }

        return $this->masterCsvResponse($output, $filename);
    }


    public function export_sample_vendor(){

        $file_path = FCPATH . 'assets/sample-import-vendor.csv';
        if (file_exists($file_path)) {
            return $this->masterDownload($file_path, NULL);
        } else {
            session()->setFlashdata('error', 'Some thing went wrong. Please try again.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/vendor');
        }
    }

    public function import_vendor()
    {
        if ($this->masterPost('importSubmit')) {

            if (! $this->masterCsvUpload()) {
                session()->setFlashdata('error', 'No file uploaded.');
                session()->setFlashdata('error_class', 'alert-danger');
                return $this->masterRedirect('admin/vendor');
            }

            $filePath = $this->masterCsvUpload()->getTempName();

            $raw = file_get_contents($filePath);
            $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
            file_put_contents($filePath, $raw);

            $csv = array_map('str_getcsv', file($filePath));

            if (empty($csv) || count($csv) < 2) {
                session()->setFlashdata('error', 'CSV file is empty.');
                session()->setFlashdata('error_class', 'alert-danger');
                return $this->masterRedirect('admin/vendor');
            }

            $header = array_map('trim', $csv[0]);
            $serviceColumns = ["Surface Minimum Weight","Surface Min Freight","DP Minimum Weight","DP Min Freight","APEX Minimum Weight","APEX Min Freight"];
            $usesServiceColumns = (bool) array_intersect($serviceColumns, $header);
            if ($usesServiceColumns && array_diff($serviceColumns, $header)) {
                session()->setFlashdata('error', 'Missing service minimum columns. Please use the vendor sample CSV.');
                session()->setFlashdata('error_class', 'alert-danger');
                return $this->masterRedirect('admin/vendor');
            }
            $csvData = [];

            for ($i = 1; $i < count($csv); $i++) {
                if (count($csv[$i]) == count($header)) {
                    $csvData[] = array_combine($header, $csv[$i]);
                }
            }

            $insertCount = $updateCount = $rowCount = $invalidDivisorCount = 0;
            $companyNotFoundCount = $hubNotFoundCount = 0;

            $missingCompanies = [];
            $missingHubs = [];
            $invalidDivisors = [];
            $invalidModeCount = 0;
            $invalidMinimumCount = 0;

            foreach ($csvData as $row) {

                $rowCount++;

                $divisor = '';

                $airDivisor = trim($row['AIR-Divisor']);
                $sfcDivisor = trim($row['SFC-Divisor']);

                if (
                    ($airDivisor !== '' && !preg_match('/^\d{4}$/', $airDivisor)) ||
                    ($sfcDivisor !== '' && !preg_match('/^\d{4}$/', $sfcDivisor))
                ) {
                    $invalidDivisorCount++;
                    $invalidDivisors[] = $row['Vendor Code'];
                    continue;
                }

                $modeName = strtoupper(trim((string) ($row['Mode'] ?? '')));
                $vendorMode = in_array($modeName, ['AIR', '1'], TRUE) ? 1 : (in_array($modeName, ['SURFACE', '2'], TRUE) ? 2 : 0);
                $airService = $vendorMode === 1 ? strtoupper(trim((string) ($row['Air Service'] ?? ''))) : NULL;
                if (!$usesServiceColumns && (!$vendorMode || ($vendorMode === 1 && !in_array($airService, ['APEX', 'DP'], TRUE)))) {
                    $invalidModeCount++;
                    continue;
                }
                $status = ($row['Status'] == 'Active') ? 1 : 0;

                $company = $this->supportmodel->search('company',['code' => trim($row['Company Code'])] );

                if (empty($company)) {
                    $companyNotFoundCount++;
                    $missingCompanies[] = $row['Company Code'];
                    continue;
                }

                $company = is_array($company) ? $company[0] : $company;
                $company_id = $company->id;

                $hub = $this->supportmodel->search('hub', ['code' => trim($row['Hub Code'])]);

                if (empty($hub)) {
                    $hubNotFoundCount++;
                    $missingHubs[] = $row['Hub Code'];
                    continue;
                }

                $hub = is_array($hub) ? $hub[0] : $hub;
                $hub_id = $hub->id;

                $memData = [
                    'name'            => $row['Vendor Name'],
                    'code'            => $row['Vendor Code'],
                    'email'           => $row['Email'],
                    'phone'           => $row['Phone'],
                    'address'         => $row['Address'],
                    'vendor_type'     => $row['Vendor Type'],
                    'destination_hub' => $hub_id,
                    'company'         => $company_id,
                    'air_divisor'         => $airDivisor,
                    'sfc_divisor'         => $sfcDivisor,
                    'status'          => $status
                ];

                if ($usesServiceColumns) {
                    foreach ($serviceColumns as $column) {
                        $field = strtolower(str_replace(['Minimum', ' '], ['Min', '_'], $column));
                        $memData[$field] = $row[$column];
                    }
                } else {
                    $prefix = $vendorMode === 2 ? 'surface' : strtolower($airService);
                    $memData[$prefix . '_min_weight'] = $row['Minimum Weight'] ?? $row['Min-Weight'] ?? '';
                    $memData[$prefix . '_min_freight'] = $row['Min Freight'] ?? $row['Freight'] ?? '';
                }
                if (!$this->normalizeVendorMinimums($memData)) {
                    $invalidMinimumCount++;
                    continue;
                }

                // Check vendor exists
                $condition = ['code' => $row['Vendor Code']];
                $prev = $this->supportmodel->getRows('vendor', $condition);
                $prevVendor = $this->db->where($condition)->get('vendor')->getRowArray();

                if ($prev > 0) {

                    if ($this->supportmodel->update_condition('vendor', $memData, $condition)) {
                        $updateCount++;

                        $activityData = [
                            'user_id'     => session()->get('admin_login_id'),
                            'user_name'   => session()->get('admin_user')->userName,
                            'module_name' => 'UPDATE WHILE IMPORT VENDOR',
                            'action_type' => 'UPDATE',
                            'old_data'    => json_encode($prevVendor),
                            'new_data'    => json_encode($memData),
                            'ip_address'  => $this->request->getIPAddress(),
                            'created_at'  => date('Y-m-d H:i:s')
                        ];

                        $this->supportmodel->save_activity_log($activityData);
                    }

                } else {

                    $memData['max_weight'] = 0;
                    $memData += ['mode' => '0', 'min_weight' => 0, 'max_weight' => 0];
                    if ($this->supportmodel->insert('vendor', $memData)) {
                        $insertCount++;

                        $activityData = [
                            'user_id'     => session()->get('admin_login_id'),
                            'module_name' => 'INSERT WHILE IMPORT VENDOR',
                            'action_type' => 'INSERT',
                            'old_data'    => null,
                            'new_data'    => json_encode($memData),
                            'ip_address'  => $this->request->getIPAddress(),
                            'created_at'  => date('Y-m-d H:i:s')
                        ];

                        $this->supportmodel->save_activity_log($activityData); 
                    }
                }
            }

            $msg  = "<b>Vendor Import Summary:</b><br>";
            $msg .= "Total Rows: $rowCount<br>";
            $msg .= "Inserted: $insertCount<br>";
            $msg .= "Updated: $updateCount<br>";
            $msg .= "Invalid Divisor ($invalidDivisorCount)<br>";
            $msg .= "Missing/invalid Minimum Weight or Min Freight: $invalidMinimumCount<br>";
            $msg .= "Invalid Mode/Air Service: $invalidModeCount (Air requires APEX or DP)<br>";
            $msg .= "Company Not Found: $companyNotFoundCount<br>";
            $msg .= "Hub Not Found: $hubNotFoundCount<br>";
            if (!empty($invalidDivisors)) {
                $msg .= "<br><b>Invalid Divisor (Must be 4 digits) – Service Codes:</b> " . implode(', ', $invalidDivisors);
            }
            if (!empty($missingCompanies)) {
                $msg .= "<b>Missing Companies:</b> " . implode(', ', $missingCompanies) . "<br>";
            }
            if (!empty($missingHubs)) {
                $msg .= "<b>Missing Hubs:</b> " . implode(', ', $missingHubs) . "<br>";
            }

            session()->setFlashdata('error', $msg);
            session()->setFlashdata('error_class', 'alert-success');

            return $this->masterRedirect('admin/vendor');
        }

        return $this->masterRedirect('admin/vendor');
    }


    private function normalizeAirService(array &$post)
    {
        if (!array_key_exists('air_service', $post)) return true;
        if (!in_array($post['air_service'], ['', 'DP', 'APEX'], true)) {
            session()->setFlashdata('error', 'Select a valid Blue Dart air service.');
            session()->setFlashdata('error_class', 'alert-danger');
            return false;
        }
        if ($post['air_service'] === '') $post['air_service'] = null;
        return true;
    }

    private function normalizeVendorMinimums(array &$post)
    {
        $hasMinimum = false;
        foreach (['surface', 'dp', 'apex'] as $service) {
            foreach (['min_weight' => 8, 'min_freight' => 9] as $suffix => $digits) {
                $field = $service . '_' . $suffix;
                if (!array_key_exists($field, $post)) continue;
                if (!is_scalar($post[$field])) return false;
                $value = trim((string) $post[$field]);
                if ($value !== '' && !preg_match('/^\d{1,' . $digits . '}(?:\.\d{1,2})?$/D', $value)) return false;
                $post[$field] = $value === '' ? null : $value;
                if ($value !== '') $hasMinimum = true;
            }
        }
        return $hasMinimum;
    }
}
