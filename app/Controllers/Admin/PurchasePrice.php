<?php
namespace App\Controllers\Admin;
class PurchasePrice extends MasterController
{
    protected function hasMasterPermission(): bool
    {
        $permissions = session()->get('admin_permission') ?? [];
        $method = service('router')->methodName();
        $view = in_array($method,['bluedart','criticalLog','delhivery','xpressbees','export_sample_delhivery','export_sample_xpressbees','export_delhivery_price','export_xpressbees_price'],true);
        return in_array('View Matrix',$permissions,true) && ($view || in_array('Add Matrix',$permissions,true));
    }

    public function bluedart($count=0){  
         if(!in_array("View Matrix", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $config = array();
        $config["base_url"] = site_url('admin/price/bluedart');
        $login_id = $this->masterPost('login_id') ?? session()->get('purchase_price_customer'); if ($this->masterPost('apply')) session()->set('purchase_price_customer',$login_id); $condition = ctype_digit((string)$login_id) ? ['login_id'=>(int)$login_id] : [];
        $config["total_rows"] = $this->supportmodel->getRows('bluedart_zone_price',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->masterPagination($config);        
        $page = ($this->masterSegment(4))? $this->masterSegment(4) : 0;	
         $data["count"] = $count;
        $data["links"] = $this->masterLinks();
        $data['code'] = $this->supportmodel->show_limit('bluedart_zone_price',$config["per_page"], $page,'ASC',$condition);
        $data['user'] = function($id){ $regis = $this->supportmodel->find_col('registration','first,last,username',$id); return $regis ? '<b>'.esc($regis->username).'</b><br>'.esc($regis->first.' '.$regis->last) : 'All'; };
        $this->masterView('admin/header',['page_title'=>'Bluedart Price List']);
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
        $data['vendors'] = array_column($this->bluedartAccounts(false), null, 'id');
        $this->masterView('admin/bluedart_price', $data);
        return $this->masterView('admin/footer');
    }

    private function bluedartAccounts($activeOnly = true)
    {
        $this->db->select('id,name,code')->like('name','Bluedart');
        if ($activeOnly) $this->db->where('status',1);
        return $this->db->order_by('name')->get('vendor')->getResult();
    }

    public function bluedart_import(){
        if (!in_array('Add Matrix', $GLOBALS['permission'])) return $this->masterRedirect('admin/login/dashboard');
        $data['vendors'] = $this->bluedartAccounts();
        $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
        $this->masterView('admin/header',['page_title'=>'Purchase Price']);
        $this->masterView('admin/import_bluedart_price',$data);
        return $this->masterView('admin/footer');
    }

    public function import_save()
    {
        if (!in_array('Add Matrix', $GLOBALS['permission'])) return $this->masterRedirect('admin/login/dashboard');
        $vendorId = (int)$this->masterPost('vendor_id');
        $panels = ['SURFACE'=>'Bluedart Surface', 'DP'=>'Bluedart DP', 'APEX'=>'Bluedart Air'];
        $mode = $this->masterPost('mode');
        $panel = is_string($mode) ? ($panels[$mode] ?? null) : null;
        $login = $this->masterPost('login_id');
        if (!in_array($vendorId, array_map('intval', array_column($this->bluedartAccounts(), 'id')), true)
            || $panel === null
            || ($login !== '' && (!ctype_digit((string)$login) || !$this->db->where('id',$login)->count_all_results('registration')))) {
            session()->setFlashdata('error','Select a valid Blue Dart account, mode and customer.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/price/bluedart_import');
        }

        if ($this->masterPost('importSubmit')) {

            $file = $this->masterCsvUpload(); if ($file) {

                $insertCount = 0;
                $updateCount = 0;
                $rowCount    = 0;
                $notAddCount = 0;

                if ($file->isValid()) {

                    $this->masterLibrary('CSVReader');
                    $csvData = $this->csvreader->parse_csv($file->getTempName());

                    if (!empty($csvData)) {

                        foreach ($csvData as $row) {

                            if (!empty($row['Zone'])) {

                                $rowCount++;

                                $columns = ['C2','E2','N2','O2','S2','W2','JK','ES','NE','NT','ST','WS'];
                                $zone = strtoupper(trim($row['Zone']));
                                if (!in_array($zone, $columns, true)) continue;
                                $data = ['vendor_id'=>$vendorId, 'panel'=>$panel, 'login_id'=>$login === '' ? null : (int)$login, 'zone'=>$zone];
                                foreach ($columns as $column) {
                                    $value = trim($row[$column] ?? '');
                                    if (!preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $value)) continue 2;
                                    $data[$column] = $value;
                                }
                                $updates = array_map(static function ($col) { return $col.'=VALUES('.$col.')'; }, $columns);
                                $sql = \Config\Database::connect()->table('bluedart_zone_price')->set($data)->getCompiledInsert()
                                    .' ON DUPLICATE KEY UPDATE '.implode(', ', $updates);
                                if ($this->db->query($sql)) {
                                    if ($this->db->affected_rows() === 1) $insertCount++;
                                    else $updateCount++;
                                }
                            }
                        }

                        $notAddCount = ($rowCount - ($insertCount + $updateCount));

                        $successMsg = 'Matrix imported successfully. 
                            Total Rows (' . $rowCount . ') | 
                            Inserted (' . $insertCount . ') | 
                            Updated (' . $updateCount . ') | 
                            Not Inserted (' . $notAddCount . ')';

                        session()->setFlashdata('error', $successMsg);
                        session()->setFlashdata('error_class', 'alert-success');
                    }

                } else {

                    session()->setFlashdata('error', 'Error on file upload, please try again.');
                    session()->setFlashdata('error_class', 'alert-danger');
                }

            } else {

                session()->setFlashdata('error', 'Invalid file, please select only CSV file.');
                session()->setFlashdata('error_class', 'alert-danger');
            }
        }

        return $this->masterRedirect('admin/price/bluedart');
    }

    public function bluedart_edit($id = null){
        if (!in_array('Add Matrix', $GLOBALS['permission'])) return $this->masterRedirect('admin/login/dashboard');
        if (!ctype_digit((string)$id)) return $this->response->setStatusCode(404)->setBody('Rate not found.');
        $row = $this->db->get_where('bluedart_zone_price', ['id'=>(int)$id])->getRow();
        if (!$row) return $this->response->setStatusCode(404)->setBody('Rate not found.');
        $zones = ['C2','E2','N2','O2','S2','W2','JK','ES','NE','NT','ST','WS'];
        $values = [];
        $error = '';
        $submitted = strtolower($this->request->getMethod()) === 'post';
        foreach ($zones as $zone) {
            $value = $submitted ? $this->masterPost($zone) : $row->$zone;
            $values[$zone] = is_scalar($value) ? trim((string)$value) : '';
            if ($submitted && !preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $values[$zone])) {
                $error = 'Enter a non-negative rate with up to two decimal places for every zone.';
            }
        }
        if ($submitted && $error === '') {
            if ($this->db->where('id', $row->id)->update('bluedart_zone_price', $values)) {
                session()->setFlashdata('error', 'Blue Dart zone rates updated.');
                session()->setFlashdata('error_class', 'alert-success');
                return $this->masterRedirect('admin/price/bluedart');
            }
            $error = 'Unable to save the zone rates.';
        }
        $vendor = $row->vendor_id ? $this->db->select('name')->get_where('vendor',['id'=>$row->vendor_id])->getRow() : null;
        $this->masterView('admin/header', ['page_title'=>'Edit Blue Dart Price']);
        $this->masterView('admin/edit_bluedart_price', compact('row','vendor','values','error'));
        return $this->masterView('admin/footer');
    }

    public function bluedart_delete(){
        $this->supportmodel->delete('bluedart_zone_price',$this->masterPost('id')); 
        session()->setFlashdata('error','Successfully Delete.');
        session()->setFlashdata('error_class','alert-success');
        return $this->masterRedirect('admin/price/bluedart');  
    }

    public function criticalLog($count=0){
       if(!in_array("View Matrix", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $config = array();
        $config["base_url"] = site_url('admin/price/criticalLog');
        $login_id = $this->masterPost('login_id') ?? session()->get('purchase_price_customer'); if ($this->masterPost('apply')) session()->set('purchase_price_customer',$login_id); $condition = ctype_digit((string)$login_id) ? ['login_id'=>(int)$login_id] : [];
        $config["total_rows"] = $this->supportmodel->getRows('critical_log_price',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->masterPagination($config);        
        $page = ($this->masterSegment(4))? $this->masterSegment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->masterLinks();
        $data['code'] = $this->supportmodel->show_limit('critical_log_price',$config["per_page"], $page,'ASC',$condition);
        $data['user'] = function($id){ $regis = $this->supportmodel->find_col('registration','first,last,username',$id); return $regis ? '<b>'.esc($regis->username).'</b><br>'.esc($regis->first.' '.$regis->last) : 'All'; };
      $this->masterView('admin/header',['page_title'=>'Critical Log Price List']);
      $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
      $this->masterView('admin/critical_log_price', $data);  
      return $this->masterView('admin/footer');
    }

      public function critical_log_import(){ 
      $this->masterView('admin/header',['page_title'=>'Purchase Price']);
      $data['panel'] = $this->supportmodel->show_condition('b2b-partner','ASC',"title like '%critical_log%'");
      $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
      $this->masterView('admin/import_critical_log_price',$data);
      return $this->masterView('admin/footer');
    }

    public function import_critical_log_save(){
        $data = array();
        if($this->masterPost('importSubmitCriticalLog')){
            $file = $this->masterCsvUpload(); if ($file) {
               $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
               if($file->isValid()){
                     $this->masterLibrary('CSVReader');
                     $csvData = $this->csvreader->parse_csv($file->getTempName());
                     if(!empty($csvData)){
                        foreach($csvData as $row){ 
                        if(!empty($row['Zone'])){$rowCount++; 
                            $data = array(
                                'panel' => $this->masterPost('panel'),
                                'login_id' => $this->masterPost('login_id'),
                                'zone' => $row['Zone'],
                                'S1' => $row['S1'],
                                'S2' => $row['S2'],
                                'W1' => $row['W1'],
                                'W2' => $row['W2'],
                                'N1' => $row['N1'],
                                'N2' => $row['N2'],
                                'E1' => $row['E1'],
                                'E2' => $row['E2'],
                                'NE1' => $row['NE1']
                             );
                           $condition = array('panel' => $data['panel'],'zone'=>$row['Zone'],'login_id'=>$data['login_id']);
                           $prevCount = $this->supportmodel->getRows('critical_log_price',$condition);
                             if($prevCount > 0){  
                                $update = $this->supportmodel->update_condition('critical_log_price',$data, $condition);
                                if($update){  $updateCount++; }
                             }
                             else{
                                 $insert = $this->supportmodel->insert('critical_log_price',$data);
                                 if($insert){ $insertCount++;}
                            }
                        }
                        }
                         // Status message with imported data count
                        $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $successMsg = 'Matrix imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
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
        return $this->masterRedirect('admin/price/criticalLog');
    }

    
    public function critical_log_delete(){
        $this->supportmodel->delete('critical_log_price',$this->masterPost('id')); 
        session()->setFlashdata('error','Successfully Delete.');
        session()->setFlashdata('error_class','alert-success');
        return $this->masterRedirect('admin/price/criticalLog');  
    }

    public function delhivery($count=0){
       if(!in_array("View Matrix", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $config = array();
        $config["base_url"] = site_url('admin/price/delhivery');
        $login_id = $this->masterPost('login_id') ?? session()->get('purchase_price_customer'); if ($this->masterPost('apply')) session()->set('purchase_price_customer',$login_id); $condition = ctype_digit((string)$login_id) ? ['login_id'=>(int)$login_id] : [];
        $config["total_rows"] = $this->supportmodel->getRows('delhivery_price',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->masterPagination($config);        
        $page = ($this->masterSegment(4))? $this->masterSegment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->masterLinks();
        $data['code'] = $this->supportmodel->show_limit('delhivery_price',$config["per_page"], $page,'ASC',$condition);
        $data['user'] = function($id){ $regis = $this->supportmodel->find_col('registration','first,last,username',$id); return $regis ? '<b>'.esc($regis->username).'</b><br>'.esc($regis->first.' '.$regis->last) : 'All'; };
      $this->masterView('admin/header',['page_title'=>'Delhivery Price List']);
      $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
      $this->masterView('admin/delhivery_price', $data);  
      return $this->masterView('admin/footer');
    }


    public function delhivery_price_delete(){
        $this->supportmodel->delete('delhivery_price',$this->masterPost('id')); 
        session()->setFlashdata('error','Successfully Delete.');
        session()->setFlashdata('error_class','alert-success');
        return $this->masterRedirect('admin/price/delhivery');  
    }



    public function export_sample_delhivery(){
            
        
        $file_path = ROOTPATH . 'assets/sample-delhivery-price.csv';
        if (file_exists($file_path)) {
            return $this->masterDownload($file_path);
        } else {
            session()->setFlashdata('error', 'Some thing went wrong. Please try again.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/price/delhivery');
        }
    }

    public function import_delhivery_price()
    {

        $data = array();

        if($this->masterPost('importSubmit')){

            $file = $this->masterCsvUpload(); if ($file) {

                $insertCount = $updateCount = $rowCount = $notAddCount = 0;

                if($file->isValid()){

                    $this->masterLibrary('CSVReader');
                    $csvData = $this->csvreader->parse_csv($file->getTempName());

                    if(!empty($csvData)){

                        foreach($csvData as $row){

                            if(!empty($row['Zone'])){

                                $rowCount++;

                                $data = array(

                                    'zone' => $row['Zone'],

                                    'N1' => $row['N1'],
                                    'N2' => $row['N2'],

                                    'E2' => $row['E2'],
                                    'NE2' => $row['NE2'],

                                    'W1' => $row['W1'],
                                    'W2' => $row['W2'],

                                    'S1' => $row['S1'],
                                    'S2' => $row['S2'],

                                    'C2' => $row['C2'],

                                    'panel' => $row['Panel'],
                                    'login_id' => $row['UserID']
                                );

                                $condition = array(
                                    'zone' => $row['Zone'],
                                    'panel' => $row['Panel'],
                                    'login_id' => $row['UserID']
                                );

                                $prevCount = $this->supportmodel->getRows('delhivery_price',$condition);

                                if($prevCount > 0){

                                    $update = $this->supportmodel->update_condition('delhivery_price',$data,$condition);

                                    if($update){
                                        $updateCount++;
                                    }

                                }else{

                                    $insert = $this->supportmodel->insert('delhivery_price',$data);

                                    if($insert){
                                        $insertCount++;
                                    }

                                }

                            }

                        }

                        $notAddCount = ($rowCount - ($insertCount + $updateCount));

                        $successMsg = 'Matrix imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';

                        session()->setFlashdata('error',$successMsg);
                        session()->setFlashdata('error_class','alert-success');

                    }

                }else{

                    session()->setFlashdata('error','Error on file upload, please try again.');
                    session()->setFlashdata('error_class','alert-danger');

                }

            }else{

                session()->setFlashdata('error','Invalid file, please select only CSV file.');
                session()->setFlashdata('error_class','alert-danger');

            }

        }

        return $this->masterRedirect('admin/price/delhivery');

    }
    
    public function xpressbees($count = 0)
    {
        if (!in_array("View Matrix", $GLOBALS['permission'])) {
            return $this->masterRedirect("admin/login/dashboard");
        }

        $config = array();
        $config["base_url"] = site_url('admin/price/xpressbees');

        $login_id = $this->masterPost('login_id') ?? session()->get('purchase_price_customer'); if ($this->masterPost('apply')) session()->set('purchase_price_customer',$login_id); $condition = ctype_digit((string)$login_id) ? ['login_id'=>(int)$login_id] : [];

        $config["total_rows"] = $this->supportmodel->getRows('xpressbees_price', $condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->masterPagination($config);

        $page = ($this->masterSegment(4)) ? $this->masterSegment(4) : 0;

        $data["count"] = $count;
        $data["links"] = $this->masterLinks();

        $data['code'] = $this->supportmodel->show_limit( 'xpressbees_price', $config["per_page"], $page, 'ASC', $condition );

        $data['user'] = function($id){ $regis = $this->supportmodel->find_col('registration','first,last,username',$id); return $regis ? '<b>'.esc($regis->username).'</b><br>'.esc($regis->first.' '.$regis->last) : 'All'; };

        $this->masterView('admin/header', ['page_title' => 'Xpressbees Price List']);

        $data['key'] = $this->supportmodel->select_rows(
            'registration',
            'id,first,last,username',
            'ASC'
        );

        $this->masterView('admin/xpressbees_price', $data);
        return $this->masterView('admin/footer');
    }

    public function export_sample_xpressbees(){
        
        $file_path = ROOTPATH . 'assets/sample-xpressbees-price.csv';
        if (file_exists($file_path)) {
            return $this->masterDownload($file_path);
        } else {
            session()->setFlashdata('error', 'Some thing went wrong. Please try again.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/price/xpressbees');
        }
    }

    public function import_xpressbees_price()
    {
        $data = array();

        if($this->masterPost('importSubmit')){

            $file = $this->masterCsvUpload(); if ($file) {

                $insertCount = $updateCount = $rowCount = $notAddCount = 0;

                if($file->isValid()){

                    $this->masterLibrary('CSVReader');
                    $csvData = $this->csvreader->parse_csv($file->getTempName());

                    if(!empty($csvData)){

                        foreach($csvData as $row){

                            if(!empty($row['Zone'])){

                                $rowCount++;

                                $data = array(

                                    'zone' => $row['Zone'],
                                    'W1' => $row['W1'],
                                    'W2' => $row['W2'],
                                    'C1' => $row['C1'],
                                    'C2' => $row['C2'],
                                    'S1' => $row['S1'],
                                    'S2' => $row['S2'],
                                    'S3' => $row['S3'],
                                    'N1' => $row['N1'],
                                    'N2' => $row['N2'],
                                    'N3' => $row['N3'],
                                    'N4' => $row['N4'],
                                    'E1' => $row['E1'],
                                    'E2' => $row['E2'],
                                    'NE1' => $row['NE1'],
                                    'NE2' => $row['NE2'],

                                    'panel' => 'Xpressbees',
                                    'login_id' => !empty($row['UserID']) ? $row['UserID'] : NULL
                                );

                                $condition = array(
                                    'zone' => $row['Zone'],
                                    'panel' => 'Xpressbees',
                                    'login_id' => !empty($row['UserID']) ? $row['UserID'] : NULL
                                );

                                $prevCount = $this->supportmodel->getRows('xpressbees_price',$condition);

                                if($prevCount > 0){

                                    $update = $this->supportmodel->update_condition('xpressbees_price',$data,$condition);

                                    if($update){
                                        $updateCount++;
                                    }

                                }else{

                                    $insert = $this->supportmodel->insert('xpressbees_price',$data);

                                    if($insert){
                                        $insertCount++;
                                    }

                                }

                            }

                        }

                        $notAddCount = ($rowCount - ($insertCount + $updateCount));

                        $successMsg = 'Xpressbees Matrix imported successfully. 
                        Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';

                        session()->setFlashdata('error',$successMsg);
                        session()->setFlashdata('error_class','alert-success');

                    }

                }else{

                    session()->setFlashdata('error','Error on file upload, please try again.');
                    session()->setFlashdata('error_class','alert-danger');

                }

            }else{

                session()->setFlashdata('error','Invalid file, please select only CSV file.');
                session()->setFlashdata('error_class','alert-danger');

            }

        }

        return $this->masterRedirect('admin/price/xpressbees');
    }

      public function xpressbees_price_delete(){
        $this->supportmodel->delete('xpressbees_price',$this->masterPost('id')); 
        session()->setFlashdata('error','Successfully Delete.');
        session()->setFlashdata('error_class','alert-success');
        return $this->masterRedirect('admin/price/xpressbees');  
    }

    public function export_xpressbees_price()
    {
        $data = $this->supportmodel->show('xpressbees_price', $order = 'DESC');

        $filename = 'Xpressbees_Price_' . date('Ymd_His') . '.csv';

        $output = fopen('php://temp', 'r+');

        fputcsv($output, [ '#', 'Zone', 'W1','W2','C1','C2','S1','S2','S3', 'N1','N2','N3','N4', 'E1','E2', 'NE1','NE2', 'Panel', 'UserID' ]);

        $i = 1;

        foreach ($data as $row) {

            fputcsv($output, [
                $i++,
                $row->zone ?? '',

                $row->W1 ?? '',
                $row->W2 ?? '',
                $row->C1 ?? '',
                $row->C2 ?? '',
                $row->S1 ?? '',
                $row->S2 ?? '',
                $row->S3 ?? '',
                $row->N1 ?? '',
                $row->N2 ?? '',
                $row->N3 ?? '',
                $row->N4 ?? '',
                $row->E1 ?? '',
                $row->E2 ?? '',
                $row->NE1 ?? '',
                $row->NE2 ?? '',

                $row->panel ?? 'Xpressbees',
                $row->login_id ?? ''
            ]);
        }

        return $this->masterCsvResponse($output,$filename);
    }



    public function export_delhivery_price()
    {
        $stream = fopen('php://temp','r+');
        $columns = ['N1','N2','E2','NE2','W1','W2','S1','S2','C2'];
        fputcsv($stream,array_merge(['Zone'],$columns,['Panel','UserID']));
        foreach ($this->supportmodel->show('delhivery_price','DESC') as $row) {
            $rates = [];
            foreach ($columns as $column) $rates[] = $row->$column ?? '';
            fputcsv($stream,array_merge([$row->zone],$rates,[$row->panel,$row->login_id]));
        }
        return $this->masterCsvResponse($stream,'Delhivery_Price_'.date('Ymd_His').'.csv');
    }
}