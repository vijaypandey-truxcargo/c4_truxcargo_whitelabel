<?php include 'Secure.php';
class Matrix extends Secure{
    function __construct() {
        parent::__construct();} 

    public function index($count=0){
        if(!in_array("View Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}

        if ($this->input->post('reset')) {
            $this->session->unset_userdata(['login_id', 'matrix_customer_search', 'matrix_service_search']);
            return redirect('admin/matrix/index');
        }

        if (!empty($this->input->post('apply'))) {
            $customer_search = trim((string) $this->input->post('customer_search'));
            $service_search = trim((string) $this->input->post('service_search'));
            $this->session->set_userdata('matrix_customer_search', $customer_search);
            $this->session->set_userdata('matrix_service_search', $service_search);
            $this->session->unset_userdata('login_id');
        } else {
            $customer_search = (string) $this->session->userdata('matrix_customer_search');
            $service_search = (string) $this->session->userdata('matrix_service_search');
        }

        $condition = '1=1';
        if ($customer_search !== '') {
            $customers = $this->db->select('id')->group_start()
                ->like('code', $customer_search)
                ->or_like('username', $customer_search)
                ->or_like('first', $customer_search)
                ->or_like('last', $customer_search)
                ->group_end()->get('registration')->result();
            $customer_ids = array_map(function ($customer) { return (int) $customer->id; }, $customers);
            $condition .= empty($customer_ids) ? ' AND 1=0' : ' AND login_id IN (' . implode(',', $customer_ids) . ')';
        }
        if ($service_search !== '') {
            $service_like = $this->db->escape_like_str($service_search);
            $condition .= " AND panel LIKE '%" . $service_like . "%'";
        }

        $config = array();
        $config["base_url"] = base_url() . "admin/matrix/index";
        $config["total_rows"] = $this->supportmodel->getRows('matrix',$condition);
        $config["per_page"] = 22;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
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
      $this->load->view('admin/header',['page_title'=>'Matrix Price']);
      $this->load->view('admin/view_matrix', $data);
      $this->load->view('admin/footer');
    }

    public function add(){
      if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
      $this->load->view('admin/header');
      //$data['panel'] = $this->supportmodel->select_rows('b2b-partner','title','ASC');
      $data['panel'] = $this->supportmodel->select_rows('service','name','ASC');
      $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
      $this->load->view('admin/add_matrix',$data);
      $this->load->view('admin/footer');
    }
    public function insert(){
        $post = $this->input->post();
         unset($post['submit']);
         if($this->supportmodel->insert('matrix',$post)){
            $activityData = [
                'user_id' => $this->session->userdata('user_id'),
                'user_name' => $this->session->userdata('admin_user')->userName,
                'module_name' => 'Matrix',
                'action_type' => 'INSERT',
                'old_data' => null,
                'new_data' => json_encode($post),
                'ip_address' => $this->input->ip_address(),
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->supportmodel->save_activity_log($activityData);
            
             $this->session->set_flashdata('error','Successfully Added.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/matrix/');
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/matrix/add');
        }
    }
    public function import(){
        if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        //$data['panel'] = $this->supportmodel->select_rows('b2b-partner','title','ASC');
        $data['panel'] = $this->supportmodel->select_rows('service','name,mode','ASC');
        $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
        $this->load->view('admin/import_matrix',$data);
        $this->load->view('admin/footer');
    }

    public function export_sample_matrix(){
        $this->load->helper('download');
        $file_path = FCPATH . 'assets/sample-import-matrix.csv';
        if (file_exists($file_path)) {
            force_download($file_path, NULL);
        } else {
            $this->session->set_flashdata('error', 'Some thing went wrong. Please try again.');
            $this->session->set_flashdata('error_class','alert-danger');
            redirect('admin/matrix/import');
        }
    }

    public function import_matrix_old()
    {
        if($this->input->post('importSubmit')){

            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');

            if($this->form_validation->run() == true){

                $insertCount = $updateCount = $rowCount = $notAddCount = 0;

                if(is_uploaded_file($_FILES['file']['tmp_name'])){

                    $this->load->library('CSVReader');
                    $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);

                    if(!empty($csvData)){
                        foreach($csvData as $row){
                            $rowCount++;

                            // Match database table columns
                            $data = array(
                                'panel'    => strtoupper($this->input->post('panel')),
                                'login_id' => !empty($this->input->post('login_id')) ? $this->input->post('login_id') : NULL,

                                'zone'      => $row['Zone'],
                                'N1'        => $row['N1'],
                                'N2'        => $row['N2'],
                                'N3'        => $row['N3'],
                                'N4'        => $row['N4'],

                                'C1'        => isset($row['C1']) ? $row['C1'] : NULL,
                                'C2'        => isset($row['C2']) ? $row['C2'] : NULL,

                                'W1'        => $row['W1'],
                                'W2'        => $row['W2'],

                                'S1'        => $row['S1'],
                                'S2'        => $row['S2'],
                                'S3'        => $row['S3'],

                                'E1'        => $row['E1'],
                                'E2'        => $row['E2'],

                                'NE1'       => isset($row['NE1']) ? $row['NE1'] : NULL,
                                'NE2'       => isset($row['NE2']) ? $row['NE2'] : NULL
                            );

                            if($data['login_id'] === NULL){
                                $condition = "panel='".$data['panel']."' 
                                              AND login_id IS NULL 
                                              AND zone='".$data['zone']."'";
                            }else{
                                $condition = "panel='".$data['panel']."' 
                                              AND login_id='".$data['login_id']."' 
                                              AND zone='".$data['zone']."'";
                            }

                            // Check row exists
                            $prevCount = $this->supportmodel->getRows('matrix', $condition);

                            if($prevCount > 0){
                                // Update row
                                $update = $this->supportmodel->update_condition('matrix', $data, $condition);
                                if($update){ $updateCount++; }
                            } else {
                                // Insert new row
                                $insert = $this->supportmodel->insert('matrix', $data);
                                if($insert){ $insertCount++; }
                            }
                        }

                        // Summary message
                        $notAddCount = $rowCount - ($insertCount + $updateCount);

                        $msg = "Matrix imported successfully. Total Rows ($rowCount) | Inserted ($insertCount) | Updated ($updateCount) | Not Inserted ($notAddCount)";
                        $this->session->set_flashdata('error', $msg);
                        $this->session->set_flashdata('error_class','alert-success');
                    }

                } else {
                    $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                    $this->session->set_flashdata('error_class','alert-danger');
                    redirect('admin/matrix/import');
                }

            } else {
                $this->session->set_flashdata('error', 'Invalid file, please select a valid CSV file.');
                $this->session->set_flashdata('error_class','alert-danger');
                 redirect('admin/matrix/import');
            }
        }

        redirect('admin/matrix/');
    }
    
    public function import_matrix()
    {
        if (!$this->input->post('importSubmit')) {
            return redirect('admin/matrix/import');
        }

        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if ($this->form_validation->run() !== true || empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name'])) {
            $this->session->set_flashdata('error', 'Invalid file, please select a valid CSV file.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/matrix/import');
        }

        $handle = fopen($_FILES['file']['tmp_name'], 'r');
        if ($handle === false) {
            $this->session->set_flashdata('error', 'Unable to read uploaded CSV file.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/matrix/import');
        }

        $rateColumns = ['N1', 'N2', 'N3', 'N4', 'C1', 'C2', 'W1', 'W2', 'S1', 'S2', 'S3', 'E1', 'E2', 'NE1', 'NE2'];
        $customerMap = [];
        $customers = $this->db->select('id,username,code')->get('registration')->result();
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
        $services = $this->db->select('id,name,code')->get('service')->result();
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
            $this->session->set_flashdata('error', 'Excel export is unavailable because PHP Zip extension is not enabled.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/matrix/import');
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
        $zip = new ZipArchive();
        if ($temporaryFile === false || $zip->open($temporaryFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            $this->session->set_flashdata('error', 'Unable to create Excel report.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/matrix/import');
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
        header('X-Matrix-Import-Message: '.rawurlencode($summaryMessage));
        header('X-Matrix-Import-Class: '.($skipCount > 0 ? 'warning' : 'success'));
        $this->load->helper('download');
        return force_download('matrix-import-result-'.date('Ymd-His').'.xlsx', $reportContent);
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
        if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $data['data'] = $this->supportmodel->find('matrix',$id);
        //$data['panel'] = $this->supportmodel->select_rows('b2b-partner','title','ASC');
        $data['panel'] =$this->supportmodel->select_rows('service','name','ASC');
        $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
        $this->load->view('admin/edit_matrix', $data);
        $this->load->view('admin/footer');
    }

   public function update($id){
        $post = $this->input->post();
        $oldData = $this->supportmodel->find('matrix', $id);
         unset($post['submit']);
         if($this->supportmodel->update('matrix',$post,$id)){
            $this->activitylogger->log('Matrix', 'UPDATE', $id, $oldData, $post);
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/matrix/');
         }
        else { 
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/matrix/edit/{$id}");
        }
    } 
    
    public function delete(){
            $id = $this->input->post('id');
            $oldData = $this->supportmodel->find('matrix', $id);
            
            if ($this->supportmodel->delete('matrix', $id)) {
                $logOldData = (array) $oldData;
                $activityData = [
                    'user_id' => $this->session->userdata('user_id'),
                    'user_name' => $this->session->userdata('admin_user')->userName,
                    'module_name' => 'Matrix',
                    'action_type' => 'DELETE',
                    'old_data' => json_encode($logOldData),
                    'new_data' => null,
                    'ip_address' => $this->input->ip_address(),
                    'created_at' => date('Y-m-d H:i:s')
                ];

               $this->supportmodel->save_activity_log($activityData);
                $this->session->set_flashdata('error','Successfully Delete.');
                $this->session->set_flashdata('error_class','alert-success');
 
            }else{

                $this->session->set_flashdata('error','Failed To Delete.');
                $this->session->set_flashdata('error_class','alert-danger');
            
            }
           return redirect('admin/matrix/');
    }

    //--------------- Matrix Charges -----------------//

    public function charge($count=0){
        if(!in_array("View Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}

        if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
        else { $login_id= $this->session->userdata('login_id');}

        if(!empty($login_id) && $login_id!='All'){$condition= " login_id='".$login_id."'";}
        else if($login_id=='All'){$condition= " login_id=''";}
        else{$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/matrix/charge";
        $config["total_rows"] = $this->supportmodel->getRows('matrix_charge',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('matrix_charge',$config["per_page"], $page,'ASC',$condition);
        $data['user'] = function($id){
           $regis1 = $this->supportmodel->find_col('registration','first,last,username',$id);
          if($regis1) { $regis =$regis1; return  $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last; }
       };
      $this->load->view('admin/header',['page_title'=>'B2B Charges']);
      $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
      $this->load->view('admin/view_charge', $data);
      $this->load->view('admin/footer');
    }
    public function add_charge(){
         if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
      $this->load->view('admin/header');
       $data['panel'] = $this->supportmodel->select_rows('b2b-partner','title','ASC');
      $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
      $this->load->view('admin/add_charge',$data);
      $this->load->view('admin/footer');
    }
    public function insert_charge(){
        $post = $this->input->post();
        if($post['panel']=='TruxCargo'){$post['partner']='TruxCargo';}
         unset($post['submit']);
         $post['add_by'] =  $this->session->userdata('admin_user')->userName;
         if($this->supportmodel->insert('matrix_charge',$post)){
             $this->session->set_flashdata('error','Successfully Added.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/matrix/charge');
         } 
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/matrix/add_charge');
        }
    }
    public function edit_charge($id){
        if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header'); 
        $data['data'] = $this->supportmodel->find('matrix_charge',$id);
         $data['panel'] = $this->supportmodel->select_rows('b2b-partner','title','ASC');
        $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
        $this->load->view('admin/edit_charge', $data);
        $this->load->view('admin/footer');
    }
    public function update_charge($id){
        $post = $this->input->post();
         unset($post['submit']);
         $post['add_by'] =  $this->session->userdata('admin_user')->userName;
         if($this->supportmodel->update('matrix_charge',$post,$id)){
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/matrix/charge');
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/matrix/edit_charge/{$id}");
        }
    }
    public function delete_charge(){
        $this->supportmodel->delete('matrix_charge',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/matrix/charge');
    }
    public function auto_charge() {
        $panel = $this->input->post('panel');
         $key = $this->supportmodel->search('matrix_charge',array('panel'=> $panel,'login_id'=>''));
         $arr = array('weight'=>$key->weight,'topay'=>$key->topay,'oda'=>$key->oda,'oda1'=>$key->oda1,'rov'=>$key->rov,'docket'=>$key->docket,'fsc'=>$key->fsc,'handling'=>$key->handling,'divisor'=>$key->divisor,'insurance'=>$key->insurance
         ,'abc'=>$key->abc,'fm'=>$key->fm);
         echo json_encode($arr);

    }
    //--------------- Matrix Zone -----------------//

    public function zone($count=0){
         if(!in_array("View Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if(!empty($this->input->post('state'))){
             $s=$this->input->post('state');
             $condition="city like '%".$s."%' or state like '%".$s."%'";
         }
         else {$condition= '1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/matrix/zone";
        $config["total_rows"] = $this->supportmodel->getRows('matrix_zone',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('matrix_zone',$config["per_page"], $page,'ASC',$condition);
       $this->load->view('admin/header',['page_title'=>'Matrix Zone']);
       $this->load->view('admin/view_mzone', $data);
       $this->load->view('admin/footer');
    }
    public function add_zone(){
         if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
      $this->load->view('admin/header');
      $this->load->view('admin/add_mzone');
      $this->load->view('admin/footer');
    }
    public function insert_zone(){
        $post = $this->input->post();
         unset($post['submit']);
         if($this->supportmodel->insert('matrix_zone',$post)){
             $this->session->set_flashdata('error','Successfully Added.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/matrix/zone');
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/matrix/add_zone');
        }
    }
    public function edit_zone($id){
        if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $data['data'] = $this->supportmodel->find('matrix_zone',$id);
         $this->load->view('admin/edit_mzone', $data);
        $this->load->view('admin/footer');
    }
    public function update_zone($id){
        $post = $this->input->post();
         unset($post['submit']);
         if($this->supportmodel->update('matrix_zone',$post,$id)){
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/matrix/zone');
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/matrix/edit_zone/{$id}");
        }
    }
    public function delete_zone(){
        $this->supportmodel->delete('matrix_zone',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/matrix/zone');
    }
    public function import_zone(){
        $data = array();
        if($this->input->post('importSubmit')){
            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
            if($this->form_validation->run() == true){
               $insertCount = $updateCount = $rowCount = $notAddCount = 0;
               if(is_uploaded_file($_FILES['file']['tmp_name'])){
                     $this->load->library('CSVReader');
                     $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);
                     if(!empty($csvData)){
                        foreach($csvData as $row){  if(!empty($row['Zone'])){$rowCount++;
                            $data = array(
                                  'zone' => $row['Zone'],
                                'city' => $row['City'],
                                'state' => $row['State']
                            );
                           $condition = array('city' => $row['City'],'state'=>$row['State']);
                           $prevCount = $this->supportmodel->getRows('matrix_zone',$condition);
                             if($prevCount > 0){
                                $update = $this->supportmodel->update_condition('matrix_zone',$data, $condition);
                                if($update){  $updateCount++; }
                             }
                             else{
                                 $insert = $this->supportmodel->insert('matrix_zone',$data);
                                 if($insert){ $insertCount++;}
                            }
                        }
                         $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $successMsg = 'Zone imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
                         $this->session->set_flashdata('error', $successMsg);
                         $this->session->set_flashdata('error_class','alert-success');
                     }}
                }else{
                    $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                     $this->session->set_flashdata('error_class','alert-danger');
                }
            }else{
                $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
                 $this->session->set_flashdata('error_class','alert-danger');
            }
        }
        redirect('admin/matrix/zone');
    }

    //--------------- Minimum Charges -----------------//

    public function mini($count=0){
        if(!in_array("View Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $condition='1=1';
        if(!empty($this->input->post('login_id')) && $this->input->post('login_id')!='All'){
            $login_id = $this->input->post('login_id'); $condition= "login_id='".$login_id."'";
        }
        else if($this->input->post('login_id')=='All'){
            $login_id = $this->input->post('login_id'); $condition= "login_id=''";
        }
        $config = array();
        $config["base_url"] = base_url() . "admin/matrix/mini";
        $config["total_rows"] = $this->supportmodel->getRows('mincharge',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('mincharge',$config["per_page"], $page,'ASC',$condition);
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','first,last,username',$id);
          return  $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last;
       };
      $this->load->view('admin/header',['page_title'=>'Minimum Charges']);
      $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
      $this->load->view('admin/view_minimum', $data);
      $this->load->view('admin/footer');
    }
    public function add_minimum(){
        if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
         $data['panel'] = $this->supportmodel->select_rows('b2b-partner','title','ASC');
        $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
        $this->load->view('admin/add_minimum',$data);
        $this->load->view('admin/footer');
    }
    public function insert_minimum(){
        $post = $this->input->post();
        unset($post['submit']);
        if($this->supportmodel->insert('mincharge',$post)){
            $this->session->set_flashdata('error','Successfully Added.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/matrix/mini');
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/matrix/add_minimum');
        }
    }
    public function edit_minimum($id){
        if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $data['data'] = $this->supportmodel->find('mincharge',$id);
        $data['panel'] = $this->supportmodel->select_rows('b2b-partner','title','ASC');
        $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
        $this->load->view('admin/edit_minimum', $data);
        $this->load->view('admin/footer');
    }
    public function update_minimum($id){
        $post = $this->input->post();
        unset($post['submit']);
        if($this->supportmodel->update('mincharge',$post,$id)){
            $this->session->set_flashdata('error','Successfully Updated.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/matrix/mini');
        }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/matrix/edit_minimum/{$id}");
        }
    }
    public function delete_minimum(){
        $this->supportmodel->delete('mincharge',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/matrix/mini');
    }

  //--------------- B2C Fuel Charges -----------------//

    public function b2cfuel($count=0){
        if(!in_array("View Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $condition='1=1';
        if(!empty($this->input->post('login_id')) && $this->input->post('login_id')!='All'){
            $login_id = $this->input->post('login_id'); $condition= "login_id='".$login_id."'";
        }
        $config = array();
        $config["base_url"] = base_url() . "admin/matrix/b2cfuel";
        $config["total_rows"] = $this->supportmodel->getRows('b2cfuel',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('b2cfuel',$config["per_page"], $page,'ASC',$condition);
        $data['user'] = function($id){
           $regis1 = $this->supportmodel->find_col('registration','first,last,username',$id);
           if($regis1){ $regis =$regis1;   $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last;}
           else { $created_by = 'TRUXACARGO'.$id;}
           return $created_by;
       };
      $this->load->view('admin/header',['page_title'=>'B2C Fuel Charges']);
      $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
      $this->load->view('admin/b2cfuel', $data);
      $this->load->view('admin/footer');
    }
     public function delete_b2cfuel(){
        $this->supportmodel->delete('b2cfuel',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/matrix/b2cfuel');
    }
     public function add_b2cfuel(){
        if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
         $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
        $this->load->view('admin/add_b2cfuel',$data);
        $this->load->view('admin/footer');
    }
    public function insert_b2cfuel(){
        $post = $this->input->post();
        unset($post['submit']);
        if($this->supportmodel->insert('b2cfuel',$post)){
            $this->session->set_flashdata('error','Successfully Added.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/matrix/b2cfuel');
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/matrix/add_b2cfuel');
        }
    }
     //--------------- Air Zone -----------------//

    public function air_zone($count=0){
         if(!in_array("View Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if(!empty($this->input->post('state'))){
             $s=$this->input->post('state');
             $condition="city like '%".$s."%' or state like '%".$s."%'";
         }
         else {$condition= '1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/matrix/air_zone";
        $config["total_rows"] = $this->supportmodel->getRows('air_zone',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('air_zone',$config["per_page"], $page,'ASC',$condition);
       $this->load->view('admin/header',['page_title'=>'Air Zone']);
       $this->load->view('admin/view_azone', $data);
       $this->load->view('admin/footer');
    }
    public function add_azone(){
        if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $this->load->view('admin/add_azone');
        $this->load->view('admin/footer');
    }
    public function insert_azone(){
        $post = $this->input->post();
         unset($post['submit']);
         if($this->supportmodel->insert('air_zone',$post)){
             $this->session->set_flashdata('error','Successfully Added.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/matrix/air_zone');
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/matrix/add_azone');
        }
    }
    public function edit_azone($id){
        if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $data['data'] = $this->supportmodel->find('air_zone',$id);
        $this->load->view('admin/edit_azone', $data);
        $this->load->view('admin/footer');
    }
    public function update_azone($id){
        $post = $this->input->post();
         unset($post['submit']);
         if($this->supportmodel->update('air_zone',$post,$id)){
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/matrix/air_zone');
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/matrix/edit_azone/{$id}");
        }
    }
    public function delete_azone(){
        $this->supportmodel->delete('air_zone',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/matrix/air_zone');
    }

   ///////////---------- Air Price ------------/////////////

    public function air_price($count=0){
        if(!in_array("View Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}

         if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
        else { $login_id= $this->session->userdata('login_id');}

        if(!empty($login_id) && $login_id!='All'){$condition= " login_id='".$login_id."'";}
        else if($login_id=='All'){$condition= " login_id=''";}
        else{$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/matrix/air_price";
        $config["total_rows"] = $this->supportmodel->getRows('air_price',$condition);
        $config["per_page"] = 16;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('air_price',$config["per_page"], $page,'ASC',$condition);
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','first,last,username',$id);
          return  $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last;
       };
       $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
      $this->load->view('admin/header',['page_title'=>'16 Matrix Price']);
      $this->load->view('admin/air_price', $data);
      $this->load->view('admin/footer');
    }
     public function air_import(){
        if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        //  $data['panel'] = $this->supportmodel->select_rows('b2b-partner','title','ASC');
        $data['panel'] = $this->supportmodel->select_rows('service','name,mode','ASC');
        $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
        $this->load->view('admin/air_import',$data);
        $this->load->view('admin/footer');
    }
    public function import_airprice(){
        $data = array();
        if($this->input->post('importSubmit')){
            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
            if($this->form_validation->run() == true){
               $insertCount = $updateCount = $rowCount = $notAddCount = 0;
               if(is_uploaded_file($_FILES['file']['tmp_name'])){
                     $this->load->library('CSVReader');
                     $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);
                     if(!empty($csvData)){
                        foreach($csvData as $row){ $rowCount++;
                        if(!empty($row['Zone'])){
                            $data = array(
                                'panel' => $this->input->post('panel'),
                                'login_id' => $this->input->post('login_id'),
                                'zone' => $row['Zone'],
                                'N1' => $row['N1'],
                                'N2' => $row['N2'],
                                'N3' => $row['N3'],
                                'N4' => $row['N4'],
                                'C1' => $row['C1'],
                                'C2' => $row['C2'],
                                'W1' => $row['W1'],
                                'W2' => $row['W2'],
                                'S1' => $row['S1'],
                                'S2' => $row['S2'],
                                'S3' => $row['S3'],
                                'E1' => $row['E1'],
                                'E2' => $row['E2'],
                                'NE1' => $row['NE1'],
                                'NE2' => $row['NE2']
                            );
                           $condition = array('panel' => $data['panel'],'zone'=>$row['Zone'],'login_id'=>$data['login_id']);
                           $prevCount = $this->supportmodel->getRows('air_price',$condition);
                             if($prevCount > 0){
                                $update = $this->supportmodel->update_condition('air_price',$data, $condition);
                                if($update){  $updateCount++; }
                             }
                             else{
                                 $insert = $this->supportmodel->insert('air_price',$data);
                                 if($insert){ $insertCount++;}
                            }
                        }}
                         // Status message with imported data count
                        $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $successMsg = 'Matrix imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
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
        redirect('admin/matrix/air_price');
    }

    public function zone_nine($count=0){
         if(!in_array("View Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if(!empty($this->input->post('state'))){
             $s=$this->input->post('state');
             $condition="city like '%".$s."%' or state like '%".$s."%'";
         }
         else {$condition= '1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/matrix/zone_nine";
        $config["total_rows"] = $this->supportmodel->getRows('zone_nine',$condition);
        $config["per_page"] = 20;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('zone_nine',$config["per_page"], $page,'ASC',$condition);
       $this->load->view('admin/header',['page_title'=>'9 Matrix Zone']);
       $this->load->view('admin/zone_nine', $data);
       $this->load->view('admin/footer');
    }
     public function add_ninezone(){
        if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $this->load->view('admin/add_ninezone');
        $this->load->view('admin/footer');
    }
    public function insert_ninezone(){
        $post = $this->input->post();
         unset($post['submit']);
         if($this->supportmodel->insert('zone_nine',$post)){
             $this->session->set_flashdata('error','Successfully Added.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/matrix/zone_nine');
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/matrix/add_ninezone');
        }
    }
    public function delete_ninezone(){
        $this->supportmodel->delete('zone_nine',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/matrix/zone_nine');
    }


    ///////////---------- dtdc Price ------------/////////////

    public function dtdc_price($count=0){
        if(!in_array("View Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
        else { $login_id= $this->session->userdata('login_id');}

        if(!empty($login_id) && $login_id!='All'){$condition= " login_id='".$login_id."'";}
        else if($login_id=='All'){$condition= " login_id=''";}
        else{$condition='1=1';}
        $config = array();
        $config["base_url"] = base_url() . "admin/matrix/dtdc_price";
        $config["total_rows"] = $this->supportmodel->getRows('dtdc_price',$condition);
        $config["per_page"] = 16;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('dtdc_price',$config["per_page"], $page,'ASC',$condition);
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','first,last,username',$id);
          return  $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last;
       };
       $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
      $this->load->view('admin/header',['page_title'=>'DTDC Price']);
      $this->load->view('admin/dtdc_price', $data);
      $this->load->view('admin/footer');
    }
     public function dtdc_import(){
        if(!in_array("Add Matrix", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
         $data['panel'] = $this->supportmodel->select_rows('b2b-partner','title','ASC',"title like '%DTDC%'");
        $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
        $this->load->view('admin/dtdc_import',$data);
        $this->load->view('admin/footer');
    }
    public function import_dtdcprice(){
        $data = array();
        if($this->input->post('importSubmit')){
            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
            if($this->form_validation->run() == true){
               $insertCount = $updateCount = $rowCount = $notAddCount = 0;
               if(is_uploaded_file($_FILES['file']['tmp_name'])){
                     $this->load->library('CSVReader');
                     $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);
                     if(!empty($csvData)){
                        foreach($csvData as $row){ $rowCount++;
                            $data = array(
                                'panel' => $this->input->post('panel'),
                                'login_id' => $this->input->post('login_id'),
                                 'zone' => $row['Zone'],
                                'N1' => $row['N1'],
                                'N2' => $row['N2'],
                                'N3' => $row['N3'],
                                'C1' => $row['C1'],
                                'C2' => $row['C2'],
                                'W1' => $row['W1'],
                                'W2' => $row['W2'],
                                'S1' => $row['S1'],
                                'S2' => $row['S2'],
                                'S3' => $row['S3'],
                                'E1' => $row['E1'],
                                'E2' => $row['E2'],
                                'E3' => $row['E3']
                            );
                           $condition = array('panel' => $data['panel'],'zone'=>$row['Zone'],'login_id'=>$data['login_id']);
                           $prevCount = $this->supportmodel->getRows('dtdc_price',$condition);
                             if($prevCount > 0){
                                $update = $this->supportmodel->update_condition('dtdc_price',$data, $condition);
                                if($update){  $updateCount++; }
                             }
                             else{
                                 $insert = $this->supportmodel->insert('dtdc_price',$data);
                                 if($insert){ $insertCount++;}
                            }
                        }
                         $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $successMsg = 'Matrix imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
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
        redirect('admin/matrix/dtdc_price');
    }
    ///------------- India Post ------------------------///
    public function india_post_series($count=0){
        $condition='1=1';
        $config = array();
        $config["base_url"] = base_url() . "admin/matrix/india_post_series";
        $config["total_rows"] = $this->supportmodel->getRows('india_post_series',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
         $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('india_post_series',$config["per_page"], $page,'ASC',$condition);

        $this->load->view('admin/header',['page_title'=>'India Post Series']);
        $this->load->view('admin/india_post_series', $data);
        $this->load->view('admin/footer');
    }

    public function import_india_post_series(){
        $memData = array();
        if($this->input->post('importSubmit')){
            $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
             if($this->form_validation->run() == true){
           $insertCount = $updateCount = $rowCount = $notAddCount = 0;
                 if(is_uploaded_file($_FILES['file']['tmp_name'])){
                     $this->load->library('CSVReader');
                     $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);
                     if(!empty($csvData)){
                        foreach($csvData as $row){
                            if(!empty($row['Tracking'])){
                            $rowCount++;
                            $memData = array(
                                'track' => str_replace('*','',$row['Tracking']),
                                'type' => $row['Type']
                            );
                             $condition = array('track' => $row['Tracking']);
                             $prevCount = $this->supportmodel->getRows('india_post_series',$condition);
                             if($prevCount > 0){
                                  $update = $this->supportmodel->update_condition('india_post_series',$memData, $condition);
                                  if($update){  $updateCount++; }
                            }else{
                                 $insert = $this->supportmodel->insert('india_post_series',$memData);
                                 if($insert){ $insertCount++;}
                            }
                            }
                        }
                        $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $successMsg = 'Series imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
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
        redirect('admin/matrix/india_post_series');
    }

    public function delete_india_post_series(){
        $this->supportmodel->delete('india_post_series',$this->input->post('id'));
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/matrix/india_post_series');
    }

    public function zone_list($count = 0)
    {
        if(!in_array("View Matrix", $GLOBALS['permission'])){
            return redirect("admin/login/dashboard");
        }

        if(!empty($this->input->post('login_id'))){
            $login_id = $this->input->post('login_id');
            $this->session->set_userdata('login_id', $login_id);
        } else {
            $login_id = $this->session->userdata('login_id');
        }

        $config = array();
        $config["base_url"] = base_url() . "admin/zone_list";
        $config["total_rows"] = $this->supportmodel->getRows('zone_list'); 
      
        $config["per_page"] = 22;
        $config["uri_segment"] = 3;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();

        $data['code'] = $this->supportmodel->show_limit('zone_list', $config["per_page"], $page, 'ASC');

        $this->load->view('admin/header', ['page_title' => 'Zone List']);
        $this->load->view('admin/zone_list', $data);
        $this->load->view('admin/footer');
    }

}
