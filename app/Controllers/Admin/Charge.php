<?php

namespace App\Controllers\Admin;
class Charge extends MasterController
{
    public function index($count = 0)
    {
        if (! $this->hasMasterPermission()) {
            return $this->masterRedirect("admin/login/dashboard");
        }

        $selected_status = $this->masterPost('status');
        $selected_name   = $this->masterPost('name');

        if (!empty($this->masterPost('apply'))) {
            session()->set('apply', 'apply');
            session()->set('filter_charge_status', $selected_status);
            session()->set('filter_charge_name', $selected_name);
        }

        $filter_status = session()->get('filter_charge_status');
        $filter_name   = session()->get('filter_charge_name');

        $condition = "1=1";

        if (in_array($filter_status, ['Active', 'Inactive'], true)) {
            $condition .= " AND status = " . ($filter_status === 'Active' ? 1 : 0);
        }

        if (!empty($filter_name)) {
            $condition .= " AND name LIKE " . $this->db->escape('%' . (string) $filter_name . '%');
        }

        $config = array();
        $config["base_url"] = site_url("admin/charge/index");
        $config["total_rows"] = $this->supportmodel->getRows('charge', $condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;
        $this->masterPagination($config);
        $page = ($this->masterSegment(4)) ? $this->masterSegment(4) : 0;

        $data["count"] = $count;
        $data["links"] = $this->masterLinks();
        $data['code'] = $this->supportmodel->show_limit('charge', $config["per_page"],$page,'DESC',$condition);

        $data['key'] = $this->supportmodel->distinct_rows('charge', 'id', 'ASC');

        $data['selected_status'] = $filter_status;
        $data['selected_name']  = $filter_name;

        $this->masterView('admin/header', ['page_title' => 'Charge']);
        $this->masterView('admin/charge', $data);
        return $this->masterView('admin/footer');
    }


    public function add(){
        if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header');
        $this->masterView('admin/add_charge_new');
        return $this->masterView('admin/footer');
    }


    public function insert_charge(){
        $post = $this->masterFields(['name', 'rate_type', 'status', 'is_gst_applicable', 'is_fsc_applicable_sales',
            'is_fsc_applicable_purchase', 'apply_on_order_creation']);
        unset($post['submit']);
        foreach (['is_gst_applicable', 'is_fsc_applicable_sales', 'is_fsc_applicable_purchase', 'apply_on_order_creation'] as $field) {
            $post[$field] = isset($post[$field]) ? 1 : 0;
        }
        $chargeId = $this->supportmodel->insert('charge', $post);
        if($chargeId){
            $this->activitylogger->log('Charge Master', 'INSERT', $chargeId, null, $post);
            session()->setFlashdata('error','Successfully Added.');
            session()->setFlashdata('error_class','alert-success');
            return $this->masterRedirect('admin/charge/');
        }
        else {
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/charge/add');
        }
    }

      public function edit_charge($id){
       if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header');
        $data['charge'] = $this->supportmodel->find('charge',$id);
        $this->masterView('admin/edit_charge_new', $data);
        return $this->masterView('admin/footer');
    }
    
    public function update_charge($id){
        $post = $this->masterPost();
        unset($post['submit']);
        $oldData = $this->supportmodel->find('charge', $id);
        if (! $oldData) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $data['apply_on_order_creation'] = isset($post['apply_on_order_creation']) ? 1 : 0;
        $update = $this->supportmodel->update('charge',$data, $id);

        if($update){
            $this->activitylogger->log('Charge Master', 'UPDATE', $id, $oldData, $data);

            session()->setFlashdata('error','Successfully Updated.');
            session()->setFlashdata('error_class','alert-success');

            return $this->masterRedirect('admin/charge/');
        }
        else{

            session()->setFlashdata('error','Failed To Update.');
            session()->setFlashdata('error_class','alert-danger');

            return $this->masterRedirect('admin/charge/edit_charge/'.$id);
        }
    }

    public function delete_charge(){
        $id = (int)$this->masterPost('id');
        $oldData = $this->supportmodel->find('charge', $id);
        $deleted = $this->supportmodel->delete('charge', $id);
        if ($deleted) {
            $this->activitylogger->log('Charge Master', 'DELETE', $id, $oldData, null);
        }
        session()->setFlashdata('error','Successfully Delete.');
        session()->setFlashdata('error_class','alert-success');
        return $this->masterRedirect('admin/charge/');
    }

    public function import()
    {
        if ($this->masterPost('importSubmit')) {


            if (! $this->masterCsvUpload()) {
                session()->setFlashdata('error', 'No file uploaded.');
                session()->setFlashdata('error_class', 'alert-danger');
                return $this->masterRedirect('admin/charge');
            }

            $filePath = $this->masterCsvUpload()->getTempName();

            $raw = file_get_contents($filePath);
            $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
            file_put_contents($filePath, $raw);

            // Read CSV
            $csv = array_map('str_getcsv', file($filePath));

            if (empty($csv) || count($csv) < 2) {
                session()->setFlashdata('error', 'CSV file is empty.');
                session()->setFlashdata('error_class', 'alert-danger');
                return $this->masterRedirect('admin/charge');
            }

            $header = array_map('trim', $csv[0]);
            $csvData = [];

            for ($i = 1; $i < count($csv); $i++) {
                if (count($csv[$i]) == count($header)) {
                    $csvData[] = array_combine($header, $csv[$i]);
                }
            }

            $insertCount = $updateCount = $rowCount = 0;

            foreach ($csvData as $row) {

                $rowCount++;

                $status = ($row['Status'] == 'Active') ? 1 : 0;

               
                $memData = [
                    'name'                          => $row['name'],
                    'is_gst_applicable'             => ($row['is_gst_applicable'] == 'TRUE') ? 1 : 0,
                    'is_fsc_applicable_sales'       => ($row['is_fsc_applicable_sales'] == 'TRUE') ? 1 : 0,
                    'is_fsc_applicable_purchase'    => ($row['is_fsc_applicable_purchase'] == 'TRUE') ? 1 : 0,
                    'apply_on_order_creation'       => ($row['apply_on_order_creation'] == 'TRUE') ? 1 : 0,
                    'status'                        => $status
                ];
                                

                // Check if charge exists
                $condition = ['name' => $row['name']];
                $prev = $this->supportmodel->getRows('charge', $condition);

                if ($prev > 0) {
                    // Update
                    $oldData = $this->supportmodel->search('charge', $condition);
                    $update = $this->supportmodel->update_condition('charge', $memData, $condition);
                    if ($update) {
                        $updateCount++;
                        $this->activitylogger->log('Charge Master', 'UPDATE WHILE IMPORT', $oldData->id, $oldData, $memData);
                    }
                } else {
                    // Insert
                    $insert = $this->supportmodel->insert('charge', $memData);
                    if ($insert) {
                        $insertCount++;
                        $this->activitylogger->log('Charge Master', 'INSERT WHILE IMPORT', $insert, null, $memData);
                    }
                }
            }

            // Final Imported Summary
            $msg  = "<b>Charge Import Summary:</b><br>";
            $msg .= "Total Rows: $rowCount<br>";
            $msg .= "Inserted: $insertCount<br>";
            $msg .= "Updated: $updateCount<br>";

            session()->setFlashdata('error', $msg);
            session()->setFlashdata('error_class', 'alert-success');

            return $this->masterRedirect('admin/charge');
        }

        return $this->masterRedirect('admin/charge');
    }

    public function export_sample_charge(){

        $file_path = FCPATH . 'assets/sample-import-charge.csv';
        if (file_exists($file_path)) {
            return $this->masterDownload($file_path, NULL);
        } else {
            session()->setFlashdata('error', 'Some thing went wrong. Please try again.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/charge');
        }
    }




    public function export_all()
    {
        $data = $this->supportmodel->show('charge', $order = 'DESC');

        $filename = 'Charge_' . date('Ymd_His') . '.csv';

        $output = fopen('php://temp', 'w+');

        // CSV Header Row
        fputcsv($output, [
            '#',
            'name',
            'is_gst_applicable',
            'is_fsc_applicable_sales',
            'is_fsc_applicable_purchase',
            'apply_on_order_creation',
            'rate',
            'status'
        ]);

        $i = 1;
        foreach ($data as $row) {
            if($row->rate_type == 1){
                $rate = 'Fixed';
            }else if($row->rate_type == 2){
                $rate = 'Rate per Kg';
            }else if($row->rate_type == 3){
                $rate = 'Rate per half Kg';
            }else{
                $rate = '';
            }

            fputcsv($output, [
                $i++,
                $row->name ?? '',
                ($row->is_gst_applicable == 1 ? 'Yes' : 'No'),
                ($row->is_fsc_applicable_sales == 1 ? 'Yes' : 'No'),
                ($row->is_fsc_applicable_purchase == 1 ? 'Yes' : 'No'),
                 ($row->apply_on_order_creation == 1 ? 'Yes' : 'No'),
                $rate ?? '',
                ($row->status == 1 ? 'Active' : 'Inactive')
            ]);
        }

        return $this->masterCsvResponse($output, $filename);
    }
}
