<?php

namespace App\Controllers\Admin;
class ExceptionMaster extends MasterController
{
    public function index($count = 0)
    {
        if (! $this->hasMasterPermission()) {
            return $this->masterRedirect("admin/login/dashboard");
        }

        $selected_status_code = $this->masterPost('status_code');
        $selected_desc        = $this->masterPost('desc');
        $selected_is_ndr      = $this->masterPost('is_ndr');

        if (!empty($this->masterPost('apply'))) {

            session()->set('filter_exception_status_code', $selected_status_code);
            session()->set('filter_exception_desc', $selected_desc);
            session()->set('filter_exception_is_ndr', $selected_is_ndr);
        }

        $filter_status_code = session()->get('filter_exception_status_code');
        $filter_desc        = session()->get('filter_exception_desc');
        $filter_is_ndr      = session()->get('filter_exception_is_ndr');

        $condition = "1=1";

        if (!empty($filter_status_code)) {
            $status_code_search = $this->db->escape_like_str($filter_status_code);
            $condition .= " AND (status_code LIKE '%".$status_code_search."%' ESCAPE '!'
                            OR code_type LIKE '%".$status_code_search."%' ESCAPE '!')";
        }

        if (!empty($filter_desc)) {
            $condition .= " AND `desc` LIKE " . $this->db->escape('%' . (string) $filter_desc . '%');
        }

        if ($filter_is_ndr != '') {
            $condition .= " AND is_ndr = " . $this->db->escape((string) $filter_is_ndr);
        }

        $config = array();
        $config["base_url"] = site_url("admin/exceptionMaster/index");
        $config["total_rows"] = $this->supportmodel->getRows('exception_master', $condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->masterPagination($config);

        $page = ($this->masterSegment(4)) ? $this->masterSegment(4) : 0;

        $data["count"] = $count;
        $data["links"] = $this->masterLinks();

        $data['code'] = $this->supportmodel->show_limit( 'exception_master', $config["per_page"], $page, 'DESC', $condition );

        $data['selected_status_code'] = $filter_status_code;
        $data['selected_desc'] = $filter_desc;
        $data['selected_is_ndr'] = $filter_is_ndr;

        $this->masterView('admin/header', ['page_title' => 'Exception Master']);
        $this->masterView('admin/exception_master', $data);
        return $this->masterView('admin/footer');
    }  

    public function reset_filter()
    {
        session()->remove([
            'filter_exception_status_code',
            'filter_exception_desc',
            'filter_exception_is_ndr'
        ]);

        return $this->masterRedirect('admin/exceptionMaster/index');
    }

    public function add()
    {
        if (! $this->hasMasterPermission()) {
            return $this->masterRedirect("admin/login/dashboard");
        }

        $this->masterView('admin/header', [
            'page_title' => 'Add Exception Master'
        ]);

        $this->masterView('admin/add_exception_master');

        return $this->masterView('admin/footer');
    }


    public function insert()
    {
        $post = $this->masterFields(['status_code','status_type','code_type','desc','is_ndr','create_ticket','ticket_department','ticket_priority','status']);

        unset($post['submit']);

        $record = $this->supportmodel->search('exception_master',array('status_code'=>$post['status_code'])); 

        if ($record) {

            session()->setFlashdata( 'error', 'Already inserted status code.' );

            session()->setFlashdata('error_class','alert-danger');

            return $this->masterRedirect('admin/exceptionMaster/add');
        }

        // CHECKBOX VALUES
        $post['is_ndr'] = isset($post['is_ndr']) ? 1 : 0;

        $post['create_ticket'] = isset($post['create_ticket']) ? 1 : 0;

        // DROPDOWN VALUES
        $post['ticket_department'] = $this->masterPost('ticket_department');

        $post['ticket_priority'] = $this->masterPost('ticket_priority');

        // STATUS
        $post['status'] = $this->masterPost('status');

        // DATE & USER
        $post['created_at'] =  date('Y-m-d H:i:s');

        //$post['updated_by'] = session()->get('login_id');

        $exceptionId = $this->supportmodel->insert('exception_master', $post);

        if ($exceptionId) {

            $this->activitylogger->log('Exception Master', 'INSERT', $exceptionId, null, $post);

           session()->setFlashdata( 'error', 'Successfully Added.' );

            session()->setFlashdata('error_class','alert-success');

            return $this->masterRedirect('admin/exceptionMaster/');
        }

        else {

            session()->setFlashdata( 'error', 'Failed To Add.' );

            session()->setFlashdata('error_class','alert-danger');

            return $this->masterRedirect('admin/exceptionMaster/add');
        }
    }

    public function edit($id)
    {
        if (! $this->hasMasterPermission()) {
            return $this->masterRedirect("admin/login/dashboard");
        }

        $this->masterView('admin/header', [
            'page_title' => 'Edit Exception Master'
        ]);

        $data['exception'] = $this->supportmodel->find('exception_master', $id);

        $this->masterView('admin/edit_exception_master',$data);

        return $this->masterView('admin/footer');
    }
    
    public function update($id)
    {
        $post = $this->masterFields(['status_code','status_type','code_type','desc','is_ndr','create_ticket','ticket_department','ticket_priority','status']);

        unset($post['submit']);

        // STATUS CODE READONLY
        unset($post['status_code']);

        // CHECKBOX VALUES
        $post['is_ndr'] = isset($post['is_ndr']) ? 1 : 0;

        $post['create_ticket'] =  isset($post['create_ticket']) ? 1 : 0;

        // IF CREATE TICKET UNCHECKED
        if ($post['create_ticket'] == 0) {

            $post['ticket_department'] = '';

            $post['ticket_priority'] = '';
        }

        // UPDATED INFO
        $post['updated_at'] = date('Y-m-d H:i:s');

        $post['updated_by'] = session()->get('admin_user')->id;
      
        // UPDATE
        $oldData = $this->supportmodel->find('exception_master', $id);
        $update = $this->supportmodel->update( 'exception_master', $post, $id );

        if ($update) {

            $this->activitylogger->log('Exception Master', 'UPDATE', $id, $oldData, $post);

             session()->setFlashdata( 'error', 'Successfully Updated.' );

            session()->setFlashdata('error_class','alert-success');

            return $this->masterRedirect('admin/exceptionMaster/');
        }
        else {

            session()->setFlashdata( 'error', 'Failed To Update.' );

            session()->setFlashdata('error_class','alert-danger');

            return $this->masterRedirect( 'admin/exceptionMaster/edit/'.$id );
        }
    }

    public function delete()
    {
        $id = (int)$this->masterPost('id');
        $oldData = $this->supportmodel->find('exception_master', $id);
        $deleted = $this->supportmodel->delete('exception_master', $id);

        if ($deleted) {
            $this->activitylogger->log('Exception Master', 'DELETE', $id, $oldData, null);
        }

        session()->setFlashdata('error','Successfully Deleted.');

        session()->setFlashdata('error_class','alert-success');

        return $this->masterRedirect('admin/exceptionMaster/');
    }

     public function import()
    {
        if ($this->masterPost('importSubmit')) {

            if (! $this->masterCsvUpload()) {

                session()->setFlashdata('error', 'No file uploaded.');
                session()->setFlashdata('error_class', 'alert-danger');

                return $this->masterRedirect('admin/exceptionMaster');
            }

            $filePath = $this->masterCsvUpload()->getTempName();

            $raw = file_get_contents($filePath);

            $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);

            file_put_contents($filePath, $raw);

            $csv = array_map('str_getcsv', file($filePath));

            if (empty($csv) || count($csv) < 2) {

                session()->setFlashdata('error', 'CSV file is empty.');
                session()->setFlashdata('error_class', 'alert-danger');

                return $this->masterRedirect('admin/exceptionMaster');
            }

            $header = array_map('trim', $csv[0]);

            $csvData = [];

            for ($i = 1; $i < count($csv); $i++) {

                if (count($csv[$i]) == count($header)) {

                    $csvData[] = array_combine($header, $csv[$i]);
                }
            }

            $insertCount = 0;
            $skipCount = 0;
            $rowCount = 0;
            $skipMsg = [];

            foreach ($csvData as $row) {

                $rowCount++;

                $status = ($row['Status'] == 'Active') ? 1 : 0;

                $is_ndr = (strcasecmp(trim((string)($row['Add In NDR'] ?? '')), 'yes') === 0) ? 1 : 0;

                $create_ticket = (strcasecmp(trim((string)($row['Create Ticket'] ?? '')), 'yes') === 0) ? 1 : 0;

                $status_code = trim((string)($row['Status Code'] ?? ''));
                $status_type = trim((string)($row['Status Type'] ?? ''));

                $memData = [
                    'status_code' => $status_code,
                    'status_type' => $status_type,
                    'code_type' => trim($row['Code Type']),
                    'desc' => trim($row['Description']),
                    'is_ndr' => $is_ndr,
                    'create_ticket' => $create_ticket,
                    'ticket_department' => trim($row['Ticket Department']),
                    'ticket_priority' => trim($row['Ticket Priority']),
                    'status' => $status,
                    'created_at' => date('Y-m-d H:i:s'),
                    //'updated_at' => date('Y-m-d H:i:s'),
                    //'updated_by' => session()->get('login_id')
                ];

                $condition = [
                    'status_code' => $status_code,
                    'status_type' => $status_type
                ];

                $prev = $this->supportmodel->getRows('exception_master', $condition);

                if ($prev > 0) {

                    $skipCount++;

                    $skipMsg[] = $status_code . ' - ' . $status_type . ' already inserted';

                } else {

                    $insert = $this->supportmodel->insert('exception_master', $memData);

                    if ($insert) {

                        $insertCount++;
                        $this->activitylogger->log('Exception Master', 'INSERT WHILE IMPORT', $insert, null, $memData);
                    }
                }
            }

            $msg  = "<b>Exception Master Import Summary:</b><br>";
            $msg .= "Total Rows: $rowCount<br>";
            $msg .= "Inserted: $insertCount<br>";
            $msg .= "Skipped: $skipCount<br>";

            if (!empty($skipMsg)) {

                $msg .= "<br><b>Skipped Status Codes:</b><br>";
                $msg .= implode('<br>', $skipMsg);
            }

            session()->setFlashdata('error', $msg);
            session()->setFlashdata('error_class', 'alert-success');

            return $this->masterRedirect('admin/exceptionMaster');
        }

        return $this->masterRedirect('admin/exceptionMaster');
    } 
 
    public function export_sample_exception_master()
    {


        $file_path =
            FCPATH . 'assets/sample-import-exception-master.csv';

        if (file_exists($file_path)) {

            return $this->masterDownload($file_path, NULL);

        } else {

            session()->setFlashdata(
                'error',
                'Some thing went wrong. Please try again.'
            );

            session()->setFlashdata(
                'error_class',
                'alert-danger'
            );

            return $this->masterRedirect('admin/exceptionMaster');
        }
    }


    public function export_all()
    {
        $data = $this->supportmodel->show('exception_master', $order = 'DESC');

        $filename = 'ExceptionMaster_' . date('Ymd_His') . '.csv';

        $output = fopen('php://temp', 'w+');

        fputcsv($output, [
            '#',
            'Status Code',
            'Description',
            'Add In NDR',
            'Create Ticket',
            'Ticket Department',
            'Ticket Priority',
            'Status',
            'Created At'
        ]);

        $i = 1;

        foreach ($data as $row) {

            fputcsv($output, [

                $i++,

                $row->status_code ?? '',

                $row->desc ?? '',

                ($row->is_ndr == 1) ? 'Yes' : 'No',

                ($row->create_ticket == 1) ? 'Yes' : 'No',

                $row->ticket_department ?? '',

                $row->ticket_priority ?? '',

                ($row->status == 1) ? 'Active' : 'Inactive',

                $row->created_at ?? ''

            ]);
        }

        return $this->masterCsvResponse($output, $filename);
    }
} 
 