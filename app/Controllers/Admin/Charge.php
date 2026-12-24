<?php include 'Secure.php';
class Charge extends Secure{
    function __construct() {  parent::__construct(); }

    public function index($count = 0)
    {
        if (!in_array("Add Access Control", $GLOBALS['permission'])) {
            return redirect("admin/login/dashboard");
        }

        $selected_status = $this->input->post('status');
        $selected_name   = $this->input->post('name');

        if (!empty($this->input->post('apply'))) {
            $this->session->set_userdata('apply', 'apply');
            $this->session->set_userdata('filter_status', $selected_status);
            $this->session->set_userdata('filter_name', $selected_name);
        }

        $filter_status = $this->session->userdata('filter_status');
        $filter_name   = $this->session->userdata('filter_name');

        $condition = "1=1";

        if (!empty($filter_status) && $filter_status != "All") {
            $condition .= " AND status = '" . $filter_status . "'";
        }

        if (!empty($filter_name)) {
            $condition .= " AND name LIKE '%" . $filter_name . "%'";
        }

        $config = array();
        $config["base_url"] = base_url("admin/charge/index");
        $config["total_rows"] = $this->supportmodel->getRows('charge', $condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;

        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('charge', $config["per_page"],$page,'DESC',$condition);

        $data['key'] = $this->supportmodel->distinct_rows('charge', 'id', 'ASC');

        $data['selected_status'] = $filter_status;
        $data['selected_name']  = $filter_name;

        $this->load->view('admin/header', ['page_title' => 'Charge']);
        $this->load->view('admin/charge', $data);
        $this->load->view('admin/footer');
    }


    public function add(){
        if(!in_array("Add Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $this->load->view('admin/add_charge_new');
        $this->load->view('admin/footer');
    }


    public function insert_charge(){
        $post = $this->input->post();
        unset($post['submit']);
        $chargeId = $this->supportmodel->insert('charge', $post);
        if($chargeId){
            $this->activitylogger->log('Charge Master', 'INSERT', $chargeId, null, $post);
            $this->session->set_flashdata('error','Successfully Added.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/charge/');
        }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/charge/add');
        }
    }

      public function edit_charge($id){
       if(!in_array("Add Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $data['charge'] = $this->supportmodel->find('charge',$id);
        $this->load->view('admin/edit_charge_new', $data);
        $this->load->view('admin/footer');
    }
    
    public function update_charge($id){
        $post = $this->input->post();
        unset($post['submit']);
        $id = $this->input->post('id');
        $oldData = $this->supportmodel->find('charge', $id);
        $data['apply_on_order_creation'] = isset($post['apply_on_order_creation']) ? 1 : 0;
        $update = $this->supportmodel->update('charge',$data, $id);

        if($update){
            $this->activitylogger->log('Charge Master', 'UPDATE', $id, $oldData, $data);

            $this->session->set_flashdata('error','Successfully Updated.');
            $this->session->set_flashdata('error_class','alert-success');

            return redirect('admin/charge/');
        }
        else{

            $this->session->set_flashdata('error','Failed To Update.');
            $this->session->set_flashdata('error_class','alert-danger');

            return redirect('admin/charge/edit/'.$id);
        }
    }

    public function delete_charge(){
        $id = (int)$this->input->post('id');
        $oldData = $this->supportmodel->find('charge', $id);
        $deleted = $this->supportmodel->delete('charge', $id);
        if ($deleted) {
            $this->activitylogger->log('Charge Master', 'DELETE', $id, $oldData, null);
        }
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/charge/');
    }

    public function import()
    {
        if ($this->input->post('importSubmit')) {


            if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0) {
                $this->session->set_flashdata('error', 'No file uploaded.');
                $this->session->set_flashdata('error_class', 'alert-danger');
                redirect('admin/charge');
            }

            $filePath = $_FILES['file']['tmp_name'];

            $raw = file_get_contents($filePath);
            $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
            file_put_contents($filePath, $raw);

            // Read CSV
            $csv = array_map('str_getcsv', file($filePath));

            if (empty($csv) || count($csv) < 2) {
                $this->session->set_flashdata('error', 'CSV file is empty.');
                $this->session->set_flashdata('error_class', 'alert-danger');
                redirect('admin/charge');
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

            $this->session->set_flashdata('error', $msg);
            $this->session->set_flashdata('error_class', 'alert-success');

            redirect('admin/charge');
        }

        redirect('admin/charge');
    }

    public function export_sample_charge(){
        $this->load->helper('download');
        $file_path = FCPATH . 'assets/sample-import-charge.csv';
        if (file_exists($file_path)) {
            force_download($file_path, NULL);
        } else {
            $this->session->set_flashdata('error', 'Some thing went wrong. Please try again.');
            $this->session->set_flashdata('error_class','alert-danger');
            redirect('admin/charge');
        }
    }



}
