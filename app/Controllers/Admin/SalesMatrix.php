<?php
namespace App\Controllers\Admin;
class SalesMatrix extends MasterController
{
    protected function hasMasterPermission(): bool
    {
        $permissions = session()->get('admin_permission') ?? [];
        $view = in_array(service('router')->methodName(),['index','zone_list','export_sample_matrix'],true);
        return in_array('View Matrix',$permissions,true) && ($view || in_array('Add Matrix',$permissions,true));
    }

    public function index($count=0){
        if(!in_array("View Matrix", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}

        if ($this->masterPost('reset')) {
            session()->remove(['login_id', 'matrix_customer_search', 'matrix_service_search']);
            return $this->masterRedirect('admin/matrix/index');
        }

        if (!empty($this->masterPost('apply'))) {
            $customer_search = trim((string) $this->masterPost('customer_search'));
            $service_search = trim((string) $this->masterPost('service_search'));
            session()->set('matrix_customer_search', $customer_search);
            session()->set('matrix_service_search', $service_search);
            session()->remove('login_id');
        } else {
            $customer_search = (string) session()->get('matrix_customer_search');
            $service_search = (string) session()->get('matrix_service_search');
        }

        $condition = '1=1';
        if ($customer_search !== '') {
            $customers = $this->db->select('id')->group_start()
                ->like('code', $customer_search)
                ->or_like('username', $customer_search)
                ->or_like('first', $customer_search)
                ->or_like('last', $customer_search)
                ->group_end()->get('registration')->getResult();
            $customer_ids = array_map(function ($customer) { return (int) $customer->id; }, $customers);
            $condition .= empty($customer_ids) ? ' AND 1=0' : ' AND login_id IN (' . implode(',', $customer_ids) . ')';
        }
        if ($service_search !== '') {
            $service_like = $this->db->escape('%'.$this->db->escape_like_str($service_search).'%');
            $condition .= " AND panel LIKE " . $service_like . " ESCAPE '!'";
        }

        $config = array();
        $config["base_url"] = site_url('admin/matrix/index');
        $config["total_rows"] = $this->supportmodel->getRows('matrix',$condition);
        $config["per_page"] = 22;
        $config["uri_segment"] = 4;
        $this->masterPagination($config);
        $page = ($this->masterSegment(4))? $this->masterSegment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->masterLinks();
        $data['code'] = $this->supportmodel->show_limit('matrix',$config["per_page"], $page,'ASC',$condition);
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','first,last,username,code',$id);
           if (!$regis) {
               return 'Customer Not Found';
           }
           $username = htmlspecialchars($regis->username, ENT_QUOTES, 'UTF-8');
           $customerCode = !empty($regis->code) ? ' - '.htmlspecialchars($regis->code, ENT_QUOTES, 'UTF-8') : '';
           $customerName = htmlspecialchars(trim($regis->first.' '.$regis->last), ENT_QUOTES, 'UTF-8');
           return '<b>'.$username.$customerCode.'</b><br>'.$customerName;
       };
       $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
       $data['selected_customer_search'] = $customer_search;
       $data['selected_service_search'] = $service_search;
      $this->masterView('admin/header',['page_title'=>'Matrix Price']);
      $this->masterView('admin/view_matrix', $data);
      return $this->masterView('admin/footer');
    }

    public function add(){
      if(!in_array("Add Matrix", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
      $this->masterView('admin/header',['page_title'=>'Sales Price']);
      //$data['panel'] = $this->supportmodel->select_rows('b2b-partner','title','ASC');
      $data['panel'] = $this->supportmodel->select_rows('service','name','ASC');
      $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
      $this->masterView('admin/add_matrix',$data);
      return $this->masterView('admin/footer');
    }
    public function insert(){
        $post = $this->masterFields(['panel','login_id','zone','N1','N2','N3','N4','C1','C2','W1','W2','S1','S2','S3','E1','E2','NE1','NE2']); if (($post['login_id'] ?? '') === '') $post['login_id'] = null;
         unset($post['submit']);
         if($this->supportmodel->insert('matrix',$post)){
            $activityData = [
                'user_id' => session()->get('user_id'),
                'user_name' => session()->get('admin_user')->userName,
                'module_name' => 'Matrix',
                'action_type' => 'INSERT',
                'old_data' => null,
                'new_data' => json_encode($post),
                'ip_address' => $this->request->getIPAddress(),
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->supportmodel->save_activity_log($activityData);
            
             session()->setFlashdata('error','Successfully Added.');
             session()->setFlashdata('error_class','alert-success');
             return $this->masterRedirect('admin/matrix/');
         }
        else {
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/matrix/add');
        }
    }
    public function import(){
        if(!in_array("Add Matrix", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header',['page_title'=>'Sales Price']);
        //$data['panel'] = $this->supportmodel->select_rows('b2b-partner','title','ASC');
        $data['panel'] = $this->supportmodel->select_rows('service','name,mode','ASC');
        $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
        $this->masterView('admin/import_matrix',$data);
        return $this->masterView('admin/footer');
    }

    public function export_sample_matrix(){
        
        $file_path = ROOTPATH . 'assets/sample-import-matrix.csv';
        if (file_exists($file_path)) {
            return $this->masterDownload($file_path);
        } else {
            session()->setFlashdata('error', 'Some thing went wrong. Please try again.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/matrix/import');
        }
    }

    public function import_matrix()
    {
        if (!$this->masterPost('importSubmit')) {
            return $this->masterRedirect('admin/matrix/import');
        }

        $file = $this->masterCsvUpload(); if (!$file) {
            session()->setFlashdata('error', 'Invalid file, please select a valid CSV file.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect('admin/matrix/import');
        }

        $handle = fopen($file->getTempName(), 'r');
        if ($handle === false) {
            session()->setFlashdata('error', 'Unable to read uploaded CSV file.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect('admin/matrix/import');
        }

        $rateColumns = ['N1', 'N2', 'N3', 'N4', 'C1', 'C2', 'W1', 'W2', 'S1', 'S2', 'S3', 'E1', 'E2', 'NE1', 'NE2'];
        $customerMap = [];
        $customers = $this->db->select('id,username,code')->get('registration')->getResult();
        foreach ($customers as $customer) {
            $customerMap[(string)$customer->id] = $customer->id;
            if (!empty($customer->username)) {
                $customerMap[strtoupper(trim($customer->username))] = $customer->id;
            }
            if (!empty($customer->code)) {
                $customerMap[strtoupper(trim($customer->code))] = $customer->id;
            }
        }

        $serviceMap = [];
        $services = $this->db->select('id,name,code')->get('service')->getResult();
        foreach ($services as $service) {
            if (!empty($service->code)) {
                $serviceMap[strtoupper(trim($service->code))] = $service;
            }
        }

        $reportRows = [];
        $insertCount = $updateCount = $skipCount = 0;
        $seenMatrixKeys = [];
        $csvRowNumber = 0;
        $currentCustomerCode = '';
        $currentServiceCode = '';
        $matrixHeaderMap = null;
        $headerError = 'Zone header not found for this block';

        while (($csvRow = fgetcsv($handle)) !== false) {
            $csvRowNumber++;
            if (count(array_filter($csvRow, function ($value) { return trim((string)$value) !== ''; })) === 0) {
                continue;
            }

            $csvRow[0] = preg_replace('/^\xEF\xBB\xBF/', '', isset($csvRow[0]) ? $csvRow[0] : '');
            $firstCell = strtolower(trim($csvRow[0]));

            if ($firstCell === 'customer code' || $firstCell === 'customer_code') {
                $currentCustomerCode = isset($csvRow[1]) ? trim($csvRow[1]) : '';
                $currentServiceCode = '';
                $matrixHeaderMap = null;
                $headerError = 'Zone header not found for this block';
                continue;
            }

            if ($firstCell === 'service' || $firstCell === 'service code' || $firstCell === 'service_code') {
                $currentServiceCode = isset($csvRow[1]) ? trim($csvRow[1]) : '';
                $matrixHeaderMap = null;
                $headerError = 'Zone header not found for this block';
                continue;
            }

            if ($firstCell === 'zone') {
                $matrixHeaderMap = [];
                foreach ($csvRow as $index => $header) {
                    $matrixHeaderMap[strtoupper(trim($header))] = $index;
                }
                $missingRateColumns = [];
                foreach ($rateColumns as $rateColumn) {
                    if (!array_key_exists($rateColumn, $matrixHeaderMap)) {
                        $missingRateColumns[] = $rateColumn;
                    }
                }
                if (!empty($missingRateColumns)) {
                    $headerError = 'Missing rate columns: '.implode(', ', $missingRateColumns);
                    $matrixHeaderMap = null;
                } else {
                    $headerError = '';
                }
                continue;
            }

            $value = function ($column) use ($csvRow, $matrixHeaderMap) {
                if ($matrixHeaderMap === null || !isset($matrixHeaderMap[$column])) {
                    return '';
                }
                $index = $matrixHeaderMap[$column];
                return isset($csvRow[$index]) ? trim($csvRow[$index]) : '';
            };

            $customerCode = $currentCustomerCode;
            $serviceCode = $currentServiceCode;
            $zone = $matrixHeaderMap !== null ? $value('ZONE') : trim($csvRow[0]);
            $result = 'SKIPPED';
            $reason = '';

            $customerKey = strtoupper($customerCode);
            $allCustomers = strtolower($customerCode) === 'all';
            $serviceKey = strtoupper($serviceCode);
            $hasRateValue = false;
            if ($matrixHeaderMap !== null) {
                foreach ($rateColumns as $rateColumn) {
                    if ($value($rateColumn) !== '') {
                        $hasRateValue = true;
                        break;
                    }
                }
            }

            if ($matrixHeaderMap === null) {
                $reason = $headerError;
            } elseif (!$hasRateValue) {
                $reason = 'No matrix rate values found in row';
            } elseif (!$allCustomers && !isset($customerMap[$customerKey])) {
                $reason = $customerCode === '' ? 'Customer Code is blank' : 'Customer Code not found';
            } elseif ($serviceCode === '' || !isset($serviceMap[$serviceKey])) {
                $reason = $serviceCode === '' ? 'Service Code is blank' : 'Service Code not found';
            } elseif ($zone === '') {
                $reason = 'Zone is blank';
            } else {
                $service = $serviceMap[$serviceKey];
                $loginId = $allCustomers ? null : $customerMap[$customerKey];
                $panelName = strtoupper(trim($service->name));
                $matrixKey = $loginId.'|'.$service->id.'|'.strtoupper(trim($zone));

                if (isset($seenMatrixKeys[$matrixKey])) {
                    $reason = 'Duplicate customer, service and zone row in CSV';
                } else {
                    $seenMatrixKeys[$matrixKey] = true;
                    $data = [
                        'panel' => $panelName,
                        'login_id' => $loginId,
                        'zone' => $zone
                    ];

                    foreach ($rateColumns as $rateColumn) {
                        $rateValue = $value($rateColumn);
                        $data[$rateColumn] = $rateValue !== '' ? $rateValue : null;
                    }

                    $condition = [
                        'panel' => $data['panel'],
                        'login_id' => $data['login_id'],
                        'zone' => $data['zone']
                    ];

                    if ($this->supportmodel->getRows('matrix', $condition) > 0) {
                        if ($this->supportmodel->update_condition('matrix', $data, $condition)) {
                            $result = 'UPDATED';
                            $reason = 'Existing matrix row updated';
                            $updateCount++;
                        } else {
                            $reason = 'Database update failed';
                        }
                    } else {
                        if ($this->supportmodel->insert('matrix', $data)) {
                            $result = 'INSERTED';
                            $reason = 'New matrix row inserted';
                            $insertCount++;
                        } else {
                            $reason = 'Database insert failed';
                        }
                    }
                }
            }

            if ($result === 'SKIPPED') {
                $skipCount++;
            }

            $reportRow = [$csvRowNumber, $customerCode, $serviceCode, $zone];
            foreach ($rateColumns as $rateColumn) {
                $reportRow[] = $value($rateColumn);
            }
            $reportRow[] = $result;
            $reportRow[] = $reason;
            $reportRows[] = $reportRow;
        }
        fclose($handle);

        return $this->download_matrix_import_report(
            $reportRows,
            $rateColumns,
            $insertCount,
            $updateCount,
            $skipCount
        );
    }

    private function download_matrix_import_report($reportRows, $rateColumns, $insertCount, $updateCount, $skipCount)
    {
        if (!class_exists('ZipArchive')) {
            session()->setFlashdata('error', 'Excel export is unavailable because PHP Zip extension is not enabled.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect('admin/matrix/import');
        }

        $rows = [];
        $rows[] = array_merge(['CSV Row', 'customer_code', 'service_code', 'Zone'], $rateColumns, ['Result', 'Reason']);
        foreach ($reportRows as $reportRow) {
            $rows[] = $reportRow;
        }
        $rows[] = [];
        $rows[] = ['SUMMARY', 'Inserted: '.$insertCount, 'Updated: '.$updateCount, 'Skipped: '.$skipCount];

        $sheetRows = '';
        foreach ($rows as $rowIndex => $row) {
            $excelRow = $rowIndex + 1;
            $styleId = ($rowIndex === 0 || $rowIndex === count($rows) - 1) ? 1 : 0;
            $cells = '';
            foreach ($row as $columnIndex => $cellValue) {
                $cellReference = $this->matrix_excel_column($columnIndex + 1).$excelRow;
                $escapedValue = htmlspecialchars((string)$cellValue, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $cells .= '<c r="'.$cellReference.'" t="inlineStr" s="'.$styleId.'"><is><t xml:space="preserve">'.$escapedValue.'</t></is></c>';
            }
            $sheetRows .= '<row r="'.$excelRow.'">'.$cells.'</row>';
        }

        $lastColumn = $this->matrix_excel_column(count($rows[0]));
        $lastDataRow = max(1, count($reportRows) + 1);
        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<cols><col min="1" max="1" width="10" customWidth="1"/><col min="2" max="4" width="18" customWidth="1"/><col min="5" max="19" width="11" customWidth="1"/><col min="20" max="20" width="14" customWidth="1"/><col min="21" max="21" width="38" customWidth="1"/></cols>'
            .'<sheetData>'.$sheetRows.'</sheetData>'
            .'<autoFilter ref="A1:'.$lastColumn.$lastDataRow.'"/>'
            .'</worksheet>';

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'</Types>';

        $rootRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets><sheet name="Import Result" sheetId="1" r:id="rId1"/></sheets>'
            .'</workbook>';

        $workbookRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font></fonts>'
            .'<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF4472C4"/><bgColor indexed="64"/></patternFill></fill></fills>'
            .'<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="2"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/></cellXfs>'
            .'</styleSheet>';

        $temporaryFile = tempnam(sys_get_temp_dir(), 'matrix_report_');
        $zip = new \ZipArchive();
        if ($temporaryFile === false || $zip->open($temporaryFile, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            session()->setFlashdata('error', 'Unable to create Excel report.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect('admin/matrix/import');
        }

        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rootRels);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRels);
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        $reportContent = file_get_contents($temporaryFile);
        unlink($temporaryFile);
        $summaryMessage = 'Matrix import completed. Inserted: '.$insertCount
            .' | Updated: '.$updateCount
            .' | Skipped: '.$skipCount
            .'. Excel report downloaded.';
        $this->response->setHeader('X-Matrix-Import-Message',rawurlencode($summaryMessage));
        $this->response->setHeader('X-Matrix-Import-Class', $skipCount > 0 ? 'warning' : 'success');
        
        return $this->response->download('matrix-import-result-'.date('Ymd-His').'.xlsx', $reportContent)->setHeader('X-Matrix-Import-Message',rawurlencode($summaryMessage))->setHeader('X-Matrix-Import-Class',$skipCount > 0 ? 'warning' : 'success')->setHeader('X-CSRF-Token',csrf_hash());
    }

    private function matrix_excel_column($columnNumber)
    {
        $columnName = '';
        while ($columnNumber > 0) {
            $columnNumber--;
            $columnName = chr(65 + ($columnNumber % 26)).$columnName;
            $columnNumber = (int)floor($columnNumber / 26);
        }
        return $columnName;
    }



    public function edit($id){
        if(!in_array("Add Matrix", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header',['page_title'=>'Sales Price']);
        $data['data'] = $this->supportmodel->find('matrix',$id); if (!$data['data']) return $this->response->setStatusCode(404)->setBody('Matrix not found.');
        //$data['panel'] = $this->supportmodel->select_rows('b2b-partner','title','ASC');
        $data['panel'] =$this->supportmodel->select_rows('service','name','ASC');
        $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
        $this->masterView('admin/edit_matrix', $data);
        return $this->masterView('admin/footer');
    }

   public function update($id){
        $post = $this->masterFields(['panel','login_id','zone','N1','N2','N3','N4','C1','C2','W1','W2','S1','S2','S3','E1','E2','NE1','NE2']); if (($post['login_id'] ?? '') === '') $post['login_id'] = null;
        $oldData = $this->supportmodel->find('matrix', $id);
         unset($post['submit']);
         if($this->supportmodel->update('matrix',$post,$id)){
            $this->activitylogger->log('Matrix', 'UPDATE', $id, $oldData, $post);
             session()->setFlashdata('error','Successfully Updated.');
             session()->setFlashdata('error_class','alert-success');
             return $this->masterRedirect('admin/matrix/');
         }
        else { 
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect("admin/matrix/edit/{$id}");
        }
    } 
    
    public function delete(){
            $id = $this->masterPost('id');
            $oldData = $this->supportmodel->find('matrix', $id);
            
            if ($this->supportmodel->delete('matrix', $id)) {
                $logOldData = (array) $oldData;
                $activityData = [
                    'user_id' => session()->get('user_id'),
                    'user_name' => session()->get('admin_user')->userName,
                    'module_name' => 'Matrix',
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
           return $this->masterRedirect('admin/matrix/');
    }

    public function zone_list($count = 0)
    {
        if(!in_array("View Matrix", $GLOBALS['permission'])){
            return $this->masterRedirect("admin/login/dashboard");
        }

        if(!empty($this->masterPost('login_id'))){
            $login_id = $this->masterPost('login_id');
            session()->set('login_id', $login_id);
        } else {
            $login_id = session()->get('login_id');
        }

        $config = array();
        $config["base_url"] = site_url('admin/matrix/zone_list');
        $config["total_rows"] = $this->supportmodel->getRows('zone_list'); 
      
        $config["per_page"] = 22;
        $config["uri_segment"] = 4;

        $this->masterPagination($config);

        $page = max(0,(int)$count);

        $data["count"] = $count;
        $data["links"] = $this->masterLinks();

        $data['code'] = $this->supportmodel->show_limit('zone_list', $config["per_page"], $page, 'ASC');

        $this->masterView('admin/header', ['page_title' => 'Zone List']);
        $this->masterView('admin/zone_list', $data);
        return $this->masterView('admin/footer');
    }

}