<?php include 'Secure.php';
class ExceptionMaster extends Secure{
    function __construct() {  parent::__construct(); }

    public function index($count = 0)
    {
        if (!in_array("Add Access Control", $GLOBALS['permission'])) {
            return redirect("admin/login/dashboard");
        }

        $selected_status_code = $this->input->post('status_code');
        $selected_desc        = $this->input->post('desc');
        $selected_is_ndr      = $this->input->post('is_ndr');

        if (!empty($this->input->post('apply'))) {

            $this->session->set_userdata('filter_status_code', $selected_status_code); 
            $this->session->set_userdata('filter_desc', $selected_desc);
            $this->session->set_userdata('filter_is_ndr', $selected_is_ndr);
        }

        $filter_status_code = $this->session->userdata('filter_status_code');
        $filter_desc        = $this->session->userdata('filter_desc');
        $filter_is_ndr      = $this->session->userdata('filter_is_ndr');

        $condition = "1=1";

        if (!empty($filter_status_code)) {
            $status_code_search = $this->db->escape_like_str($filter_status_code);
            $condition .= " AND (status_code LIKE '%".$status_code_search."%' ESCAPE '!'
                            OR code_type LIKE '%".$status_code_search."%' ESCAPE '!')";
        }

        if (!empty($filter_desc)) {
            $condition .= " AND `desc` LIKE '%".$filter_desc."%'";
        }

        if ($filter_is_ndr != '') {
            $condition .= " AND is_ndr = '".$filter_is_ndr."'";
        }

        $config = array();
        $config["base_url"] = base_url("admin/exceptionMaster/index");
        $config["total_rows"] = $this->supportmodel->getRows('exception_master', $condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;

        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();

        $data['code'] = $this->supportmodel->show_limit( 'exception_master', $config["per_page"], $page, 'DESC', $condition );

        $data['selected_status_code'] = $filter_status_code;
        $data['selected_desc'] = $filter_desc;
        $data['selected_is_ndr'] = $filter_is_ndr;

        $this->load->view('admin/header', ['page_title' => 'Exception Master']);
        $this->load->view('admin/exception_master', $data);
        $this->load->view('admin/footer');
    }  

    public function reset_filter()
    {
        $this->session->unset_userdata([
            'filter_status_code',
            'filter_desc',
            'filter_is_ndr'
        ]);

        return redirect('admin/exceptionMaster/index');
    }

    public function add()
    {
        if (!in_array("Add Access Control", $GLOBALS['permission'])) {
            return redirect("admin/login/dashboard");
        }

        $this->load->view('admin/header', [
            'page_title' => 'Add Exception Master'
        ]);

        $this->load->view('admin/add_exception_master');

        $this->load->view('admin/footer');
    }


    public function insert()
    {
        $post = $this->input->post();

        unset($post['submit']);

        $record = $this->supportmodel->search('exception_master',array('status_code'=>$post['status_code'])); 

        if ($record) {

            $this->session->set_flashdata( 'error', 'Already inserted status code.' );

            $this->session->set_flashdata('error_class','alert-danger');

            return redirect('admin/exceptionMaster/add');
        }

        // CHECKBOX VALUES
        $post['is_ndr'] = isset($post['is_ndr']) ? 1 : 0;

        $post['create_ticket'] = isset($post['create_ticket']) ? 1 : 0;

        // DROPDOWN VALUES
        $post['ticket_department'] = $this->input->post('ticket_department');

        $post['ticket_priority'] = $this->input->post('ticket_priority');

        // STATUS
        $post['status'] = $this->input->post('status');

        // DATE & USER
        $post['created_at'] =  date('Y-m-d H:i:s');

        //$post['updated_by'] = $this->session->userdata('login_id');

        $exceptionId = $this->supportmodel->insert('exception_master', $post);

        if ($exceptionId) {

            $this->activitylogger->log('Exception Master', 'INSERT', $exceptionId, null, $post);

           $this->session->set_flashdata( 'error', 'Successfully Added.' );

            $this->session->set_flashdata('error_class','alert-success');

            return redirect('admin/exceptionMaster/');
        }

        else {

            $this->session->set_flashdata( 'error', 'Failed To Add.' );

            $this->session->set_flashdata('error_class','alert-danger');

            return redirect('admin/exceptionMaster/add');
        }
    }

    public function edit($id)
    {
        if (!in_array("Add Access Control", $GLOBALS['permission'])) {
            return redirect("admin/login/dashboard");
        }

        $this->load->view('admin/header', [
            'page_title' => 'Edit Exception Master'
        ]);

        $data['exception'] = $this->supportmodel->find('exception_master', $id);

        $this->load->view('admin/edit_exception_master',$data);

        $this->load->view('admin/footer');
    }
    
    public function update($id)
    {
        $post = $this->input->post();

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

        $post['updated_by'] = $this->session->userdata('admin_user')->id;  
      
        // UPDATE
        $oldData = $this->supportmodel->find('exception_master', $id);
        $update = $this->supportmodel->update( 'exception_master', $post, $id );

        if ($update) {

            $this->activitylogger->log('Exception Master', 'UPDATE', $id, $oldData, $post);

             $this->session->set_flashdata( 'error', 'Successfully Updated.' );

            $this->session->set_flashdata('error_class','alert-success');

            return redirect('admin/exceptionMaster/');
        }
        else {

            $this->session->set_flashdata( 'error', 'Failed To Update.' );

            $this->session->set_flashdata('error_class','alert-danger');

            return redirect( 'admin/exceptionMaster/edit/'.$id );
        }
    }

    public function delete()
    {
        $id = (int)$this->input->post('id');
        $oldData = $this->supportmodel->find('exception_master', $id);
        $deleted = $this->supportmodel->delete('exception_master', $id);

        if ($deleted) {
            $this->activitylogger->log('Exception Master', 'DELETE', $id, $oldData, null);
        }

        $this->session->set_flashdata('error','Successfully Deleted.');

        $this->session->set_flashdata('error_class','alert-success');

        return redirect('admin/exceptionMaster/');
    }

     public function import()
    {
        if ($this->input->post('importSubmit')) {

            if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0) {

                $this->session->set_flashdata('error', 'No file uploaded.');
                $this->session->set_flashdata('error_class', 'alert-danger');

                return redirect('admin/exceptionMaster');
            }

            $filePath = $_FILES['file']['tmp_name'];

            $raw = file_get_contents($filePath);

            $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);

            file_put_contents($filePath, $raw);

            $csv = array_map('str_getcsv', file($filePath));

            if (empty($csv) || count($csv) < 2) {

                $this->session->set_flashdata('error', 'CSV file is empty.');
                $this->session->set_flashdata('error_class', 'alert-danger');

                return redirect('admin/exceptionMaster');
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
                    //'updated_by' => $this->session->userdata('login_id')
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

            $this->session->set_flashdata('error', $msg);
            $this->session->set_flashdata('error_class', 'alert-success');

            return redirect('admin/exceptionMaster');
        }

        return redirect('admin/exceptionMaster');
    } 
 
    public function export_sample_exception_master()
    {
        $this->load->helper('download');

        $file_path =
            FCPATH . 'assets/sample-import-exception-master.csv';

        if (file_exists($file_path)) {

            force_download($file_path, NULL);

        } else {

            $this->session->set_flashdata(
                'error',
                'Some thing went wrong. Please try again.'
            );

            $this->session->set_flashdata(
                'error_class',
                'alert-danger'
            );

            return redirect('admin/exceptionMaster');
        }
    }

} 
 