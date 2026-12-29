<?php

namespace App\Controllers\Admin;

class VendorSalesPincode extends MasterController
{
    protected function hasMasterPermission(): bool
    {
        $permissions = session()->get('admin_permission') ?? [];
        $method = service('router')->methodName();
        $write = preg_match('/^(import_|delete_|update_)/',$method);
        return in_array('View Pincode',$permissions,true) && (!$write || in_array('Add Pincode',$permissions,true));
    }

    private function salesRow(array $row, array $serviceMap, array $customerCodeMap, array $customerIdMap, array &$notFoundService): ?array
    {
        $keys = array_keys($row);
        $cleanRow = [];

        foreach ($keys as $key) {
            $newKey = preg_replace('/^\xEF\xBB\xBF/', '', $key); // BOM remove
            $cleanRow[strtoupper(trim($newKey))] = $row[$key];
        }



        $pincode = isset($cleanRow['PINCODE']) ? trim($cleanRow['PINCODE']) : '';
        $state   = isset($cleanRow['STATE']) ? trim(strtoupper($cleanRow['STATE'])) : '';
        $oda     = isset($cleanRow['ODA']) && strtoupper(trim($cleanRow['ODA'])) == 'ODA' ? 1 : 0;
        $zone    = isset($cleanRow['SALE_ZONE']) ? trim($cleanRow['SALE_ZONE']) : '';
        $service_code = isset($cleanRow['SERVICE_CODE']) ? strtoupper(trim($cleanRow['SERVICE_CODE'])) : '';
        $oda_km  = isset($cleanRow['ODA_KM'])
            ? trim($cleanRow['ODA_KM'])
            : (isset($cleanRow['ODA KM']) ? trim($cleanRow['ODA KM']) : '');
        $odaCustomerFields = [];
        $invalidOdaCustomerCodes = false;
        foreach ([
            'oda_allowed_customers' => ['ODA_ALLOWED_CUS_CODE', 'ODA_ALLOWED', 'ODA_ALLOWED_CUSTOMERS'],
            'oda_blocked_customers' => ['ODA_BLOCKED_CUS_CODE', 'ODA_BLOCKED_CUSA_CODE', 'ODA_BLOCKED', 'ODA_BLOCKED_CUSTOMERS']
        ] as $dbColumn => $csvColumns) {
            $rawCustomerCodes = '';
            foreach ($csvColumns as $csvColumn) {
                if (isset($cleanRow[$csvColumn])) {
                    $rawCustomerCodes = trim($cleanRow[$csvColumn]);
                    break;
                }
            }
            if ($rawCustomerCodes === '') continue; // Empty CSV cell leaves existing settings unchanged.

            // Accept comma-separated customer codes; keep old JSON-array imports compatible.
            if (substr($rawCustomerCodes, 0, 1) === '[') {
                $decodedCodes = json_decode($rawCustomerCodes);
                if (!is_array($decodedCodes)) {
                    $invalidOdaCustomerCodes = true;
                    break;
                }
                $customerCodes = $decodedCodes;
            } else {
                $customerCodes = explode(',', $rawCustomerCodes);
            }

            $customerIds = [];
            foreach ($customerCodes as $customerCode) {
                $customerCode = trim((string) $customerCode);
                if ($customerCode === '') {
                    $invalidOdaCustomerCodes = true;
                    break 2;
                }

                $normalizedCode = strtoupper($customerCode);
                if (isset($customerCodeMap[$normalizedCode])) {
                    $customerIds[] = $customerCodeMap[$normalizedCode];
                } elseif (isset($customerIdMap[$customerCode])) {
                    // Preserve compatibility with previously shared JSON ID arrays.
                    $customerIds[] = $customerIdMap[$customerCode];
                } else {
                    $invalidOdaCustomerCodes = true;
                    break 2;
                }
            }
            $odaCustomerFields[$dbColumn] = json_encode(array_values(array_unique($customerIds)));
        }

        if ($invalidOdaCustomerCodes) {
            return null;
        }

        if (!preg_match('/^[0-9]{6}$/D', $pincode) || empty($service_code) || !isset($cleanRow['STATE'], $cleanRow['ODA'], $cleanRow['SALE_ZONE'])) {
            return null;
        }

        // Service not found
        if (!isset($serviceMap[$service_code])) {
            $notFoundService[] = $service_code;
            return null;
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
        $data = array_merge($data, $odaCustomerFields);
        if (isset($data['oda_allowed_customers'],$data['oda_blocked_customers'])) {
            $data['oda_allowed_customers'] = json_encode(array_values(array_diff(json_decode($data['oda_allowed_customers'],true),json_decode($data['oda_blocked_customers'],true))));
        }

        return $data;

    }

    private function vendorRow(string $type, array $row): ?array
    {
        $row = array_change_key_case($row, CASE_UPPER);
        $fields = match ($type) {
            'critical_log' => ['pincode'=>'PINCODE','state_code'=>'STATE CODE','service_type'=>'SERVICE TYPE','controlling_city_name'=>'CONTROLLING CITY NAME','purchase_zone'=>'PURCHASE ZONE'],
            'bluedart_surface' => ['pincode'=>'PINCODE','area'=>'AREA','area_desc'=>'AREADESC','branch'=>'BRANCH','state'=>'STATE','state_code'=>'STATE_CODE','purchase_zone'=>'PURCHASE_ZONE','sfc_service'=>'SFC_SERVICE','code'=>'SFC_SERV_LOC_INB','code1'=>'SFC_SERV_LOC_OUTB','sfc_tat'=>'SFC_TAT','eld_sfc'=>'EDL_SFC','sfc_eld_dist'=>'SFC_EDL_DIST'],
            'bluedart_air' => ['pincode'=>'CPINCODE','area'=>'CAREA','area_desc'=>'CAREADESC','branch'=>'CBRANCH','state'=>'CSTATE','purchase_zone'=>'PURCHASE ZONE','apeserv'=>'CAPESERV','code'=>['CODE','APEX_SERV_LOC_INB'],'code1'=>['CODE1','APEX_SERV_LOC_OUTB'],'tclserv'=>'CTCLSERV','aptdD12'=>'CAPTDD12','apex_tat'=>'APEX TAT','edl_apex'=>'EDL_APEX','apex_edl_dist'=>['APEXEDLDIST','EDL_APEX_DIST']],
            'bluedart_dp' => ['pincode'=>'PINCODE','area'=>'AREA','area_desc'=>'AREA DESCRIPTION','location'=>'LOCATION','loc_desc'=>'LOC DESCRIPTION','branch'=>'BRANCH','state'=>'STATE','state_code'=>'STATE CODE','purchase_zone'=>'PURCHASE ZONE','edl_dp'=>'EDL_DP','dp_service'=>'DP SERVICE','code'=>'CODE','code1'=>'CODE1','tat'=>'TAT'],
            'delhivery_pincode' => ['pincode'=>'PINCODE','origin'=>'ORIGIN','delivery'=>'DELIVERY','city'=>'CITY','code'=>'CODE','state'=>'STATE','green'=>'GREEN','zone'=>'ZONE'],
            'xpressbees_pincode' => ['pincode'=>'PINCODE','state'=>'STATE','oda'=>'ODA','sale_zone'=>'SALE_ZONE'],
        };
        $data = [];
        foreach ($fields as $field=>$headers) {
            foreach ((array)$headers as $header) {
                if (array_key_exists($header,$row)) {
                    $data[$field] = trim((string)$row[$header]);
                    break;
                }
            }
            if (!array_key_exists($field,$data)) return null;
        }
        if (!preg_match('/^[0-9]{6}$/D',$data['pincode'])) return null;
        if ($type === 'bluedart_surface') {
            $data['eld_sfc'] = in_array(strtoupper($data['eld_sfc']),['EDL','1'],true) ? 1 : 0;
        }
        if ($type === 'bluedart_air' && array_key_exists('SALE ZONE',$row)) {
            $data['sale_zone'] = trim((string)$row['SALE ZONE']);
        }
        if ($type === 'xpressbees_pincode') {
            $data['oda'] = strtoupper($data['oda']) === 'ODA' ? 1 : 0;
            if (array_key_exists('ODA_KM',$row)) $data['oda_km'] = trim((string)$row['ODA_KM']);
        }
        return $data;
    }

    private function updatePincodeWithLog($module, $table, array $data, array $condition)
    {
        $oldData = $this->supportmodel->search($table, $condition);
        $updated = $this->supportmodel->update_condition($table, $data, $condition);
        if ($updated && $oldData) {
            $this->activitylogger->log($module, 'UPDATE WHILE IMPORT', $oldData->id, $oldData, $data);
        }
        return $updated;
    }

    private function insertPincodeWithLog($module, $table, array $data)
    {
        $id = $this->supportmodel->insert($table, $data);
        if ($id) {
            $this->activitylogger->log($module, 'INSERT WHILE IMPORT', $id, null, $data);
        }
        return $id;
    }

    private function deletePincodeWithLog($module, $table, $id)
    {
        $id = (int)$id;
        $oldData = $this->supportmodel->find($table, $id);
        $deleted = $this->supportmodel->delete($table, $id);
        if ($deleted) {
            $this->activitylogger->log($module, 'DELETE', $id, $oldData, null);
        }
        return $deleted;
    }
    public function criticalLog($count=0){
        if(!in_array("View Pincode", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $search = trim((string)($this->request->getGet('pincode') ?? $this->masterPost('pincode') ?? '')); $condition = $search !== '' ? ['pincode'=>$search] : [];
        $config = array();
        $config["base_url"] = site_url('admin/pincode/criticalLog');
        $config["total_rows"] = $this->supportmodel->getRows('criticalog_pins',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4; $config["query"] = $search !== '' ? ['pincode'=>$search] : [];

        $this->masterPagination($config);
        $page = ($this->masterSegment(4))? $this->masterSegment(4) : 0;
        $data["count"] = $count; $data["search"] = $search;
        $data["links"] = $this->masterLinks();
        $data['code'] = $this->supportmodel->show_limit('criticalog_pins',$config["per_page"], $page,'ASC',$condition);
        $this->masterView('admin/header',['page_title'=>'Criticallog Pincodes']);
        $this->masterView('admin/criticallog_pincode', $data);
        return $this->masterView('admin/footer');
    }

    public function import_critical_log(){
        $memData = array();
        if($this->masterPost('importSubmit')){
             $file = $this->masterCsvUpload(); if ($file) {
                $insertCount = $updateCount = $rowCount = $notAddCount = 0;
                 if($file->isValid()){
                     $this->masterLibrary('CSVReader');
                     $csvData = $this->csvreader->parse_csv($file->getTempName());
                     if(!empty($csvData)){
                        foreach($csvData as $row){ $rowCount++;
                            $memData = $this->vendorRow('critical_log',$row);
                            if ($memData === null) continue;
                             $condition = array('pincode' => $memData['pincode']);
                             $prevCount = $this->supportmodel->getRows('criticalog_pins',$condition);
                             if($prevCount > 0){
                                  $update = $this->updatePincodeWithLog('Critical Log Pincode', 'criticalog_pins', $memData, $condition);
                                  if($update){  $updateCount++; }
                            }else{
                                 $insert = $this->insertPincodeWithLog('Critical Log Pincode', 'criticalog_pins', $memData);
                                 if($insert){ $insertCount++;}
                            }
                        }
                        $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $successMsg = 'Pincodes imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
                         session()->setFlashdata('error', $successMsg);
                         session()->setFlashdata('error_class', ($insertCount + $updateCount) > 0 ? 'alert-success' : 'alert-danger');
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
        return $this->masterRedirect('admin/pincode/criticalLog');
    }

     public function delete_critical_log(){
        $this->deletePincodeWithLog('Critical Log Pincode', 'criticalog_pins', $this->masterPost('id'));
        session()->setFlashdata('error','Successfully Delete.');
        session()->setFlashdata('error_class','alert-success');
        return $this->masterRedirect('admin/pincode/criticalLog');
    }

    ///---------------Bluedart Surface Pincode ---------------///
    public function bluedart_surface($count=0){
        if(!in_array("View Pincode", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $search = trim((string)($this->request->getGet('pincode') ?? $this->masterPost('pincode') ?? '')); $condition = $search !== '' ? ['pincode'=>$search] : [];
        $config = array();
        $config["base_url"] = site_url('admin/pincode/bluedart_surface');
        $config["total_rows"] = $this->supportmodel->getRows('bluedart_surface',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4; $config["query"] = $search !== '' ? ['pincode'=>$search] : [];

        $this->masterPagination($config);
        $page = ($this->masterSegment(4))? $this->masterSegment(4) : 0;
        $data["count"] = $count; $data["search"] = $search;
        $data["links"] = $this->masterLinks();
        $data['code'] = $this->supportmodel->show_limit('bluedart_surface',$config["per_page"], $page,'ASC',$condition);
        $this->masterView('admin/header',['page_title'=>'Bluedart Surface Pincodes']);
        $this->masterView('admin/bluedart_surface', $data);
        return $this->masterView('admin/footer');
    }


    public function import_bluedart_surface()
    {
        if($this->masterPost('importSubmit')){
            $file = $this->masterCsvUpload(); if ($file) {
                $insertCount = $updateCount = $rowCount = $notAddCount = 0;
                if($file->isValid()){
                    $this->masterLibrary('CSVReader');
                    $csvData = $this->csvreader->parse_csv($file->getTempName());
                    if(!empty($csvData)){
                        foreach($csvData as $row){ $rowCount++;
                            $memData = $this->vendorRow('bluedart_surface',$row);
                            if ($memData === null) continue;


                            $condition = array('pincode' => $memData['pincode']);

                            $prevCount = $this->supportmodel->getRows('bluedart_surface', $condition);

                            if($prevCount > 0){
                                $update = $this->updatePincodeWithLog('BlueDart Surface Pincode', 'bluedart_surface', $memData, $condition);
                                if($update){ $updateCount++; }
                            } else {
                                // Insert
                                $insert = $this->insertPincodeWithLog('BlueDart Surface Pincode', 'bluedart_surface', $memData);
                                if($insert){ $insertCount++; }
                            }
                        }

                        $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $msg = 'Bluedart Surface imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';

                        session()->setFlashdata('error', $msg);
                        session()->setFlashdata('error_class', ($insertCount + $updateCount) > 0 ? 'alert-success' : 'alert-danger');
                    }

                } else {
                    session()->setFlashdata('error', 'Error uploading file. Please try again.');
                    session()->setFlashdata('error_class','alert-danger');
                }

            } else {
                session()->setFlashdata('error', 'Invalid file type, please upload CSV only.');
                session()->setFlashdata('error_class','alert-danger');
            }
        }

        return $this->masterRedirect('admin/pincode/bluedart_surface');
    }

   public function delete_bluedart_surface(){
        $this->deletePincodeWithLog('BlueDart Surface Pincode', 'bluedart_surface', $this->masterPost('id'));
        session()->setFlashdata('error','Successfully Delete.');
        session()->setFlashdata('error_class','alert-success');
        return $this->masterRedirect('admin/pincode/bluedart_surface');
    }

    ///---------------Bluedart Air Pincode ---------------///
    public function bluedart_air($count=0){
        if(!in_array("View Pincode", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $search = trim((string)($this->request->getGet('pincode') ?? $this->masterPost('pincode') ?? '')); $condition = $search !== '' ? ['pincode'=>$search] : [];
        $config = array();
        $config["base_url"] = site_url('admin/pincode/bluedart_air');
        $config["total_rows"] = $this->supportmodel->getRows('bluedart_air',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4; $config["query"] = $search !== '' ? ['pincode'=>$search] : [];

        $this->masterPagination($config);
        $page = ($this->masterSegment(4))? $this->masterSegment(4) : 0;
        $data["count"] = $count; $data["search"] = $search;
        $data["links"] = $this->masterLinks();
        $data['code'] = $this->supportmodel->show_limit('bluedart_air',$config["per_page"], $page,'ASC',$condition);
        $this->masterView('admin/header',['page_title'=>'Bluedart Air Pincodes']);
        $this->masterView('admin/bluedart_air', $data);
        return $this->masterView('admin/footer');
    }

    public function import_bluedart_air()
    {
        if ($this->masterPost('importSubmit')) {

            $file = $this->masterCsvUpload(); if ($file) {

                $insertCount = $updateCount = $rowCount = $notAddCount = 0;

                if ($file->isValid()) {

                    $this->masterLibrary('CSVReader');
                    $csvData = $this->csvreader->parse_csv($file->getTempName());

                    if (!empty($csvData)) {

                        foreach ($csvData as $row) {
                            $rowCount++;
                            $memData = $this->vendorRow('bluedart_air',$row);
                            if ($memData === null) continue;

                            $condition = array('pincode' => $memData['pincode']); 
                            $prevCount = $this->supportmodel->getRows('bluedart_air', $condition);

                            if ($prevCount > 0) {
                                $update = $this->updatePincodeWithLog('BlueDart Air Pincode', 'bluedart_air', $memData, $condition);
                                if ($update) { $updateCount++; }
                            } else {
                                $insert = $this->insertPincodeWithLog('BlueDart Air Pincode', 'bluedart_air', $memData);
                                if ($insert) { $insertCount++; }
                            }
                        }

                        $notAddCount = ($rowCount - ($insertCount + $updateCount));

                        $msg = 'Bluedart Air imported successfully.
                        Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';

                        session()->setFlashdata('error', $msg);
                        session()->setFlashdata('error_class', ($insertCount + $updateCount) > 0 ? 'alert-success' : 'alert-danger');
                    }

                } else {
                    session()->setFlashdata('error', 'Error uploading file. Please try again.');
                    session()->setFlashdata('error_class','alert-danger');
                }

            } else {
                session()->setFlashdata('error', 'Invalid file type, please upload CSV only.');
                session()->setFlashdata('error_class','alert-danger');
            }
        }

        return $this->masterRedirect('admin/pincode/bluedart_air');
    }

    public function delete_bluedart_air(){
        $this->deletePincodeWithLog('BlueDart Air Pincode', 'bluedart_air', $this->masterPost('id'));
        session()->setFlashdata('error','Successfully Delete.');
        session()->setFlashdata('error_class','alert-success');
        return $this->masterRedirect('admin/pincode/bluedart_air');
    }

    ///---------------Bluedart DP Pincode ---------------///

    public function bluedart_dp($count=0){
        if(!in_array("View Pincode", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $search = trim((string)($this->request->getGet('pincode') ?? $this->masterPost('pincode') ?? '')); $condition = $search !== '' ? ['pincode'=>$search] : [];
        $config = array();
        $config["base_url"] = site_url('admin/pincode/bluedart_dp');
        $config["total_rows"] = $this->supportmodel->getRows('bluedart_dp',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4; $config["query"] = $search !== '' ? ['pincode'=>$search] : [];

        $this->masterPagination($config);
        $page = ($this->masterSegment(4))? $this->masterSegment(4) : 0;
        $data["count"] = $count; $data["search"] = $search;
        $data["links"] = $this->masterLinks();
        $data['code'] = $this->supportmodel->show_limit('bluedart_dp',$config["per_page"], $page,'ASC',$condition);
        $this->masterView('admin/header',['page_title'=>'Bluedart DP Pincodes']);
        $this->masterView('admin/bluedart_dp', $data);
        return $this->masterView('admin/footer');
    }

     public function delete_bluedart_dp(){
        $this->deletePincodeWithLog('BlueDart DP Pincode', 'bluedart_dp', $this->masterPost('id'));
        session()->setFlashdata('error','Successfully Delete.');
        session()->setFlashdata('error_class','alert-success');
        return $this->masterRedirect('admin/pincode/bluedart_dp');
    }

    public function import_bluedart_dp()
    {
        if ($this->masterPost('importSubmit')) {

            $file = $this->masterCsvUpload(); if ($file) {

                $insertCount = $updateCount = $rowCount = $notAddCount = 0;

                if ($file->isValid()) {

                    $this->masterLibrary('CSVReader');
                    $csvData = $this->csvreader->parse_csv($file->getTempName());

                    if (!empty($csvData)) {

                        foreach ($csvData as $row) {
                            $rowCount++;
                            $memData = $this->vendorRow('bluedart_dp',$row);
                            if ($memData === null) continue;

                            $condition = array('pincode' => $memData['pincode']);
                            $prevCount = $this->supportmodel->getRows('bluedart_dp', $condition);

                            if ($prevCount > 0) {
                                $update = $this->updatePincodeWithLog('BlueDart DP Pincode', 'bluedart_dp', $memData, $condition);
                                if ($update) { $updateCount++; }
                            } else {
                                $insert = $this->insertPincodeWithLog('BlueDart DP Pincode', 'bluedart_dp', $memData);
                                if ($insert) { $insertCount++; }
                            }
                        }

                        $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $msg = 'Bluedart DP imported successfully.
                        Total Rows (' . $rowCount . ')
                        | Inserted (' . $insertCount . ')
                        | Updated (' . $updateCount . ')
                        | Not Inserted (' . $notAddCount . ')';

                        session()->setFlashdata('error', $msg);
                        session()->setFlashdata('error_class', ($insertCount + $updateCount) > 0 ? 'alert-success' : 'alert-danger');
                    }

                } else {
                    session()->setFlashdata('error', 'Error uploading file. Please try again.');
                    session()->setFlashdata('error_class', 'alert-danger');
                }

            } else {
                session()->setFlashdata('error', 'Invalid file type, please upload CSV only.');
                session()->setFlashdata('error_class', 'alert-danger');
            }
        }

        return $this->masterRedirect('admin/pincode/bluedart_dp');
    }

    ///---------------Delhivery_pincode Pincode ---------------///

    public function delhivery_pincode($count=0){
        if(!in_array("View Pincode", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $search = trim((string)($this->request->getGet('pincode') ?? $this->masterPost('pincode') ?? '')); $condition = $search !== '' ? ['pincode'=>$search] : [];
        $config = array();
        $config["base_url"] = site_url('admin/pincode/delhivery_pincode');
        $config["total_rows"] = $this->supportmodel->getRows('delhivery_pincode',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4; $config["query"] = $search !== '' ? ['pincode'=>$search] : [];

        $this->masterPagination($config);
        $page = ($this->masterSegment(4))? $this->masterSegment(4) : 0;
        $data["count"] = $count; $data["search"] = $search;
        $data["links"] = $this->masterLinks();
        $data['code'] = $this->supportmodel->show_limit('delhivery_pincode',$config["per_page"], $page,'ASC',$condition);
        $this->masterView('admin/header',['page_title'=>'Delhivery Pincodes']);
        $this->masterView('admin/delhivery_pincode', $data);
        return $this->masterView('admin/footer');
    }

    public function delete_delhivery_pincode(){
        $this->deletePincodeWithLog('Delhivery Pincode', 'delhivery_pincode', $this->masterPost('id'));
        session()->setFlashdata('error','Successfully Delete.');
        session()->setFlashdata('error_class','alert-success');
        return $this->masterRedirect('admin/pincode/delhivery_pincode');
    }

    public function import_delhivery_pincode()
    {
        ini_set('max_execution_time', 300);
        if ($this->masterPost('importSubmit')) {

            $file = $this->masterCsvUpload(); if ($file) {

                $insertCount = $updateCount = $rowCount = $notAddCount = 0;

                if ($file->isValid()) {

                    $this->masterLibrary('CSVReader');
                    $csvData = $this->csvreader->parse_csv($file->getTempName());

                    if (!empty($csvData)) {

                        foreach ($csvData as $row) {
                            $rowCount++;
                            $memData = $this->vendorRow('delhivery_pincode',$row);
                            if ($memData === null) continue;

                            // Check if pincode exists
                            $condition = array('pincode' => $memData['pincode']);
                            $prevCount = $this->supportmodel->getRows('delhivery_pincode', $condition);

                            if ($prevCount > 0) {
                                $update = $this->updatePincodeWithLog('Delhivery Pincode', 'delhivery_pincode', $memData, $condition);
                                if ($update) { $updateCount++; }
                            } else {
                                $insert = $this->insertPincodeWithLog('Delhivery Pincode', 'delhivery_pincode', $memData);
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

                        session()->setFlashdata('error', $msg);
                        session()->setFlashdata('error_class', ($insertCount + $updateCount) > 0 ? 'alert-success' : 'alert-danger');
                    }

                } else {
                    session()->setFlashdata('error', 'Error uploading file. Please try again.');
                    session()->setFlashdata('error_class', 'alert-danger');
                }

            } else {
                session()->setFlashdata('error', 'Invalid file type. Upload CSV Only.');
                session()->setFlashdata('error_class', 'alert-danger');
            }
        }

        return $this->masterRedirect('admin/pincode/delhivery_pincode');
    }


    public function sales_pincode($count=0){
        if(!in_array("View Pincode", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $search = trim((string)($this->request->getGet('pincode') ?? $this->masterPost('pincode') ?? '')); $condition = $search !== '' ? ['pincode'=>$search] : [];
        $config = array();
        $config["base_url"] = site_url('admin/pincode/sales_pincode');
        $config["total_rows"] = $this->supportmodel->getRows('sales_pincode',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4; $config["query"] = $search !== '' ? ['pincode'=>$search] : [];

        $this->masterPagination($config);
        $page = ($this->masterSegment(4))? $this->masterSegment(4) : 0;
        $data["count"] = $count; $data["search"] = $search;
        $data["links"] = $this->masterLinks();
        $data['code'] = $this->supportmodel->show_limit('sales_pincode',$config["per_page"], $page,'ASC',$condition);
        $data['service'] = $this->supportmodel->show('service');
        $data['customer_list'] = $this->supportmodel->select_rows(
            'registration',
            'id,userName,code,first',
            'DESC',
            ['status' => 1]
        );
        $this->masterView('admin/header',['page_title'=>'Sales Pincodes']);
        $this->masterView('admin/sales_pincode', $data);
        return $this->masterView('admin/footer');
    }

    public function update_sales_pincode_oda()
    {
        if (!in_array('Add Pincode', $GLOBALS['permission'])) {
            return $this->masterRedirect('admin/login/dashboard');
        }

        $id = (int) $this->masterPost('id');
        $oldData = $this->supportmodel->find('sales_pincode', $id);
        if (!$id || !$oldData) {
            session()->setFlashdata('error', 'Sales pincode record was not found.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect('admin/pincode/sales_pincode');
        }

        $normalizeIds = function ($values) {
            if (!is_array($values)) return [];
            $ids = array_values(array_unique(array_filter(array_map('intval', $values), function ($value) {
                return $value > 0;
            })));
            return $ids;
        };

        $allowedIds = $normalizeIds($this->masterPost('oda_allowed_customers'));
        $blockedIds = $normalizeIds($this->masterPost('oda_blocked_customers'));
        $requestedIds = array_unique(array_merge($allowedIds, $blockedIds));
        $validIds = [];
        if (!empty($requestedIds)) {
            $validCustomers = $this->db->select('id')->where_in('id', $requestedIds)
                ->get('registration')->getResultArray();
            $validIds = array_map('intval', array_column($validCustomers, 'id'));
        }
        $allowedIds = array_values(array_intersect($allowedIds, $validIds));
        $blockedIds = array_values(array_intersect($blockedIds, $validIds));

        // A customer cannot be both explicitly allowed and blocked for the same pincode.
        $allowedIds = array_values(array_diff($allowedIds, $blockedIds));
        $admin = session()->get('admin_user');
        $data = [
            'oda_allowed_customers' => json_encode($allowedIds),
            'oda_blocked_customers' => json_encode($blockedIds),
            'updated_by' => is_object($admin) ? ($admin->userName ?? (string) ($admin->id ?? '')) : '',
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $updated = $this->db->where('id', $id)->update('sales_pincode', $data);
        if ($updated) {
            $this->activitylogger->log('Sales Pincode', 'UPDATE ODA CUSTOMERS', $id, $oldData, $data);
            session()->setFlashdata('error', 'ODA customer settings updated successfully.');
            session()->setFlashdata('error_class', 'alert-success');
        } else {
            session()->setFlashdata('error', 'Could not update ODA customer settings.');
            session()->setFlashdata('error_class', 'alert-danger');
        }

        return $this->masterRedirect('admin/pincode/sales_pincode');
    }
    
    private function sales_pincode_import_progress_path($token)
    {
        if (!preg_match('/^[a-f0-9]{32}$/', (string) $token)) return false;
        $directory = WRITEPATH . 'cache/sales_pincode_import_progress/';
        if (!is_dir($directory)) @mkdir($directory, 0750, true);
        return $directory . (int)session()->get('admin_login_id') . '_' . $token . '.json';
    }

    private function write_sales_pincode_import_progress($token, array $progress)
    {
        $path = $this->sales_pincode_import_progress_path($token);
        if ($path) file_put_contents($path, json_encode($progress), LOCK_EX);
    }

    public function sales_pincode_import_progress($token = '')
    {
        $path = $this->sales_pincode_import_progress_path($token);
        $progress = $path && is_file($path) ? json_decode(file_get_contents($path), true) : null;
        return $this->response->setJSON($progress ?: ['status' => 'waiting']);
    }

    public function import_sales_pincode()
    {
        set_time_limit(0);
        $progressToken = (string) $this->masterPost('progress_token');
        if (!preg_match('/^[a-f0-9]{32}$/', $progressToken)) $progressToken = '';

        // The asynchronous Sales Pincode form sends its own marker, while the
        // uploaded file is also a reliable indicator for normal multipart POSTs.
        if ($this->masterPost('importSubmit') || $this->request->getFile('file')) {

            $file = $this->masterCsvUpload(); if ($file) {

                $insertCount = $updateCount = $rowCount = $notAddCount = 0;
                $notFoundService = [];

                if ($file->isValid()) {

                    $this->masterLibrary('CSVReader');
                    $csvData = $this->csvreader->parse_csv($file->getTempName());

                    if (!empty($csvData)) {

                        // Service Mapping
                        $services = $this->db->get('service')->getResultArray();
                        $serviceMap = [];
                        foreach ($services as $s) {
                            $serviceMap[strtoupper(trim($s['code']))] = $s['id'];
                        }

                        // Customer code -> registration ID mapping for ODA CSV columns.
                        $customerRows = $this->db->select('id,code')->get('registration')->getResultArray();
                        $customerCodeMap = [];
                        $customerIdMap = [];
                        foreach ($customerRows as $customerRow) {
                            $customerIdMap[(string) $customerRow['id']] = (int) $customerRow['id'];
                            $customerCode = strtoupper(trim((string) $customerRow['code']));
                            if ($customerCode !== '') $customerCodeMap[$customerCode] = (int) $customerRow['id'];
                        }

                        // Existing Data Mapping
                        $existing = $this->db->get('sales_pincode')->getResultArray();
                        $existMap = [];
                        foreach ($existing as $row) {
                            $key = $row['pincode'] . '_' . $row['service_id'];
                            $existMap[$key] = $row['id'];
                        }

                        $progressTotal = count($csvData);
                        $progressProcessed = 0;
                        if ($progressToken !== '') {
                            $this->write_sales_pincode_import_progress($progressToken, [
                                'status' => 'processing', 'total' => $progressTotal, 'processed' => 0, 'percent' => 0
                            ]);
                            // Let the browser poll progress while this request processes the CSV.
                            if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
                        }

                        foreach ($csvData as $row) {
                            try {

                            $rowCount++;
                            $data = $this->salesRow($row,$serviceMap,$customerCodeMap,$customerIdMap,$notFoundService);
                            if ($data === null) { $notAddCount++; continue; }
                            $key = $data['pincode'].'_'.$data['service_id'];

                            if (isset($existMap[$key]) && is_numeric($existMap[$key])) {

                                $oldData = $this->supportmodel->find('sales_pincode', $existMap[$key]);

                                $update = $this->db
                                    ->where('id', $existMap[$key])
                                    ->update('sales_pincode', $data);

                                if ($update) {
                                    $updateCount++;
                                    $this->activitylogger->log('Sales Pincode', 'UPDATE WHILE IMPORT', $existMap[$key], $oldData, $data);
                                }

                            } else {
                                $insertId = $this->insertPincodeWithLog('Sales Pincode', 'sales_pincode', $data);
                                if ($insertId) {
                                    $insertCount++;
                                    $existMap[$key] = $insertId;
                                }
                            }
                            } finally {
                                $progressProcessed++;
                                if ($progressToken !== '' && ($progressProcessed % 25 === 0 || $progressProcessed === $progressTotal)) {
                                    $this->write_sales_pincode_import_progress($progressToken, [
                                        'status' => 'processing',
                                        'total' => $progressTotal,
                                        'processed' => $progressProcessed,
                                        'percent' => $progressTotal > 0 ? (int) floor(($progressProcessed / $progressTotal) * 100) : 100
                                    ]);
                                }
                            }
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

                        if ($progressToken !== '') {
                            $this->write_sales_pincode_import_progress($progressToken, [
                                'status' => 'complete', 'total' => $progressTotal, 'processed' => $progressProcessed,
                                'percent' => 100, 'message' => strip_tags($msg)
                            ]);
                            if (session_status() === PHP_SESSION_NONE) session()->start();
                        }

                        session()->setFlashdata('error', $msg);
                        session()->setFlashdata('error_class', ($insertCount + $updateCount) > 0 ? 'alert-success' : 'alert-danger');

                    } else {
                        session()->setFlashdata('error', 'CSV file is empty.');
                        session()->setFlashdata('error_class', 'alert-danger');
                    }

                } else {
                    session()->setFlashdata('error', 'Error uploading file. Please try again.');
                    session()->setFlashdata('error_class', 'alert-danger');
                }

            } else {
                session()->setFlashdata('error', 'Invalid file type. Upload CSV Only.');
                session()->setFlashdata('error_class', 'alert-danger');
            }
        }

        return $this->masterRedirect('admin/pincode/sales_pincode');
    }

    public function delete_sales_pincode(){
        $this->deletePincodeWithLog('Sales Pincode', 'sales_pincode', $this->masterPost('id'));
        session()->setFlashdata('error','Successfully Delete.');
        session()->setFlashdata('error_class','alert-success');
        return $this->masterRedirect('admin/pincode/sales_pincode');
    }
     public function xpressbees_pincode($count=0){
        if(!in_array("View Pincode", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $search = trim((string)($this->request->getGet('pincode') ?? $this->masterPost('pincode') ?? '')); $condition = $search !== '' ? ['pincode'=>$search] : [];
        $config = array();
        $config["base_url"] = site_url('admin/pincode/xpressbees_pincode');
        $config["total_rows"] = $this->supportmodel->getRows('xpressbees_pincode',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4; $config["query"] = $search !== '' ? ['pincode'=>$search] : [];

        $this->masterPagination($config);
        $page = ($this->masterSegment(4))? $this->masterSegment(4) : 0;
        $data["count"] = $count; $data["search"] = $search;
        $data["links"] = $this->masterLinks();
        $data['code'] = $this->supportmodel->show_limit('xpressbees_pincode',$config["per_page"], $page,'ASC',$condition);
        $this->masterView('admin/header',['page_title'=>'Xpressbees Pincodes']);
        $this->masterView('admin/xpressbees_pincode', $data);
        return $this->masterView('admin/footer');
    }

    public function import_xpressbees_pincode()
    {

        if ($this->masterPost('importSubmit')) {

            $file = $this->masterCsvUpload(); if ($file) {

                $insertCount = $updateCount = $rowCount = $notAddCount = 0;

                if ($file->isValid()) {

                    $this->masterLibrary('CSVReader');
                    $csvData = $this->csvreader->parse_csv($file->getTempName());

                    if (!empty($csvData)) {

                        foreach ($csvData as $row) {
                            $rowCount++;
                            $memData = $this->vendorRow('xpressbees_pincode',$row);
                            if ($memData === null) continue;

                            // Check existing pincode
                            $condition = array('pincode' => $memData['pincode']);
                            $prevCount = $this->supportmodel->getRows('xpressbees_pincode', $condition);

                            if ($prevCount > 0) {
                                $update = $this->updatePincodeWithLog('XpressBees Pincode', 'xpressbees_pincode', $memData, $condition);
                                if ($update) {
                                    $updateCount++;
                                }
                            } else {
                                $insert = $this->insertPincodeWithLog('XpressBees Pincode', 'xpressbees_pincode', $memData);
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

                        session()->setFlashdata('error', $msg);
                        session()->setFlashdata('error_class', ($insertCount + $updateCount) > 0 ? 'alert-success' : 'alert-danger');

                    }

                } else {
                    session()->setFlashdata('error', 'Error uploading file. Please try again.');
                    session()->setFlashdata('error_class', 'alert-danger');
                }

            } else {
                session()->setFlashdata('error', 'Invalid file type. Upload CSV Only.');
                session()->setFlashdata('error_class', 'alert-danger');
            }
        }

        return $this->masterRedirect('admin/pincode/xpressbees_pincode');
    }

    public function delete_xpressbees_pincode(){
        $this->deletePincodeWithLog('XpressBees Pincode', 'xpressbees_pincode', $this->masterPost('id'));
        session()->setFlashdata('error','Successfully Delete.');
        session()->setFlashdata('error_class','alert-success');
        return $this->masterRedirect('admin/pincode/xpressbees_pincode');
    }


    public function export_critical_log()
    {
        $data = $this->supportmodel->show('criticalog_pins',$order='DESC');
        $filename = 'Criticallog_' . date('Ymd_His') . '.csv';

        $output = fopen('php://temp', 'r+');

        fputcsv($output, ['#','Pincode','State Code','Service Type','Controlling City Name','Sale Zone','Purchase Zone']);
        $i = 1;
        foreach ($data as $row) {
                fputcsv($output, [
                $i++,
                    $row->pincode ?? '',
                    $row->state_code ?? '',
                    $row->service_type ?? '',
                    $row->controlling_city_name  ?? '',
                    $row->sale_zone ?? '',
                    $row->purchase_zone ?? ''
                ]);
        }

        return $this->masterCsvResponse($output,$filename);
    }

    public function export_bluedart_surface()
    {
        $data = $this->supportmodel->show('bluedart_surface',$order='DESC');
        $filename = 'BluedartSurface_' . date('Ymd_His') . '.csv';

        $output = fopen('php://temp', 'r+');

        fputcsv($output, ['#','Pincode','Area','Area Description','Branch','State','State Code','Purchase Zone','SFC Service','SFC_SERV_LOC_INB','SFC_SERV_LOC_OUTB','SFC TAT']);
        $i = 1;
        foreach ($data as $row) {
                fputcsv($output, [
                $i++,
                    $row->pincode ?? '',
                    $row->area ?? '',
                    $row->area_desc ?? '',
                    $row->branch  ?? '',
                    $row->state ?? '',
                    $row->state_code ?? '',
                    $row->purchase_zone ?? '',
                    $row->sfc_service ?? '',
                    $row->code ?? '',
                    $row->code1 ?? '',
                    $row->sfc_tat ?? ''
                ]);
        }

        return $this->masterCsvResponse($output,$filename);
    }

    public function export_bluedart_air()
    {
        $data = $this->supportmodel->show('bluedart_air',$order='DESC');
        $filename = 'BluedarAir_' . date('Ymd_His') . '.csv';

        $output = fopen('php://temp', 'r+');

        fputcsv($output, ['#','Pincode','Area','Area Description','Branch','State','Purchase Zone','CODE','CODE1','APEX TAT','EDL_APEX']);
        $i = 1;
        foreach ($data as $row) {
                fputcsv($output, [
                $i++,
                $row->pincode ?? '',
                $row->area ?? '',
                $row->area_desc ?? '',
                $row->branch  ?? '',
                $row->state ?? '',
                $row->purchase_zone ?? '',
                $row->code ?? '',
                $row->code1 ?? '',
                $row->apex_tat ?? '',
                $row->edl_apex ?? '',
            ]);
        }

        return $this->masterCsvResponse($output,$filename);
    }

    public function export_bluedart_dp()
    {
        $data = $this->supportmodel->show('bluedart_dp',$order='DESC');
        $filename = 'BluedarDP_' . date('Ymd_His') . '.csv';
        $output = fopen('php://temp', 'r+');
        fputcsv($output, ['#','Pincode','Area','Area Description','Location', 'Location Description', 'Branch', 'State', 'Purchase Zone', 'EDL_DP', 'DP SERVICE','CODE','CODE1','TAT']);
        $i = 1;
        foreach ($data as $row) {
                fputcsv($output, [
                $i++,
                    $row->pincode ?? '',
                    $row->area ?? '',
                    $row->area_desc ?? '',
                    $row->location  ?? '',
                    $row->loc_desc ?? '',
                    $row->branch ?? '',
                    $row->state ?? '',
                    $row->purchase_zone ?? '',
                    $row->edl_dp ?? '',
                    $row->dp_service ?? '',
                    $row->code ?? '',
                    $row->code1 ?? '',
                    $row->tat ?? ''
                ]);
        }
        return $this->masterCsvResponse($output,$filename);
    }


    public function export_delhivery_pincode()
    {
        $data = $this->supportmodel->show('delhivery_pincode',$order='DESC');
        $filename = 'BluedarDelhivery_' . date('Ymd_His') . '.csv';
        $output = fopen('php://temp', 'r+');
        fputcsv($output, ['#','Pincode','Origin','Delivery','CITY', 'Code', 'Branch', 'State', 'Green', 'Zone']);
        $i = 1;
        foreach ($data as $row) {
                fputcsv($output, [
                $i++,
                    $row->pincode ?? '',
                    $row->origin ?? '',
                    $row->delivery ?? '',
                    $row->city  ?? '',
                    $row->code ?? '',
                    $row->branch ?? '',
                    $row->state ?? '',
                    $row->green ?? '',
                    $row->zone ?? ''
                ]);
        }
        return $this->masterCsvResponse($output,$filename);
    }

    public function export_sales_pincode()
    {
        $data = $this->supportmodel->show('sales_pincode', $order = 'DESC');
        $services = $this->db->select('id,code')->get('service')->getResultArray();
        $serviceMap = [];
        foreach ($services as $service) $serviceMap[(string) $service['id']] = $service['code'];

        $customers = $this->db->select('id,code')->get('registration')->getResultArray();
        $customerCodeMap = [];
        foreach ($customers as $customer) $customerCodeMap[(string) $customer['id']] = $customer['code'];

        $customerCodes = function ($json) use ($customerCodeMap) {
            $ids = json_decode((string) $json, true);
            if (!is_array($ids)) return '';
            $codes = [];
            foreach ($ids as $id) {
                $id = (string) $id;
                if (isset($customerCodeMap[$id]) && trim((string) $customerCodeMap[$id]) !== '') {
                    $codes[] = trim((string) $customerCodeMap[$id]);
                }
            }
            return implode(',', array_unique($codes));
        };

        $filename = 'SalesPincode_' . date('Ymd_His') . '.csv';
        $output = fopen('php://temp', 'r+');
        fputcsv($output, ['PINCODE', 'STATE', 'ODA', 'SALE_ZONE', 'SERVICE_CODE', 'ODA KM', 'ODA_ALLOWED_CUS_CODE', 'ODA_BLOCKED_CUS_CODE']);
        foreach ($data as $row) {
            $odaValue = in_array(strtoupper(trim((string) ($row->oda ?? ''))), ['1', 'Y', 'YES', 'ODA'], true) ? 'ODA' : 'REGULAR';
            fputcsv($output, [
                $row->pincode ?? '',
                $row->state ?? '',
                $odaValue,
                $row->sale_zone ?? '',
                $serviceMap[(string) ($row->service_id ?? '')] ?? '',
                $row->oda_distance ?? '',
                $customerCodes($row->oda_allowed_customers ?? ''),
                $customerCodes($row->oda_blocked_customers ?? '')
            ]);
        }
        return $this->masterCsvResponse($output,$filename);
    }

    public function export_xpressbees_pincode()
    {
        $data = $this->supportmodel->show('xpressbees_pincode', $order = 'DESC');

        $filename = 'Xpressbees_Pincode_' . date('Ymd_His') . '.csv';

        $output = fopen('php://temp', 'r+');

        // CSV Header
        fputcsv($output, [ '#', 'PINCODE', 'STATE', 'ODA', 'SALE_ZONE', 'ODA_KM' ]);

        $i = 1;
        foreach ($data as $row) {

            fputcsv($output, [
                $i++,
                $row->pincode ?? '',
                $row->state ?? '',
                ($row->oda == 1 ? 'ODA' : 'NON ODA'), // readable format
                $row->sale_zone ?? '',
                $row->oda_km ?? ''
            ]);
        }

        return $this->masterCsvResponse($output,$filename);
    }

}