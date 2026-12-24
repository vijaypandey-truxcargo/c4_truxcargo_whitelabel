<?php include 'Secure.php';
class CustomerServiceCharge extends Secure{
    function __construct() {  parent::__construct(); }

    public function index($count = 0)
    {
        if (!in_array("Add Access Control", $GLOBALS['permission'])) {
            return redirect("admin/login/dashboard");
        }
        $selected_status = $this->input->post('status');
        $selected_customer   = trim((string) $this->input->post('customer_name'));
        $selected_service   = trim((string) $this->input->post('service_name'));
        $selected_vendor   = trim((string) $this->input->post('vendor_name'));

        if ($this->input->post('reset')) {
            $this->session->unset_userdata(['apply', 'filter_status', 'filter_customer', 'filter_service', 'filter_vendor']);
            return redirect('admin/CustomerServiceCharge/index');
        }

        if (!empty($this->input->post('apply'))) {
            $this->session->set_userdata('apply', 'apply');
            $this->session->set_userdata('filter_status', $selected_status);
            $this->session->set_userdata('filter_customer', $selected_customer);
            $this->session->set_userdata('filter_service', $selected_service);
            $this->session->set_userdata('filter_vendor', $selected_vendor);        
        }

        $filter_status = $this->session->userdata('filter_status');
        $filter_customer   = $this->session->userdata('filter_customer');
        $filter_service   = $this->session->userdata('filter_service');        
        $filter_vendor   = $this->session->userdata('filter_vendor');        

        $condition = "1=1";

        if (!empty($filter_customer)) {
            $customer_rows = $this->db->select('id')->group_start()
                ->like('first', $filter_customer)->or_like('last', $filter_customer)
                ->or_like('code', $filter_customer)->or_like('userName', $filter_customer)
                ->group_end()->get('registration')->result();
            $ids = array_map(function ($row) { return (int) $row->id; }, $customer_rows);
            $condition .= empty($ids) ? " AND 1=0" : " AND (" . implode(' OR ', array_map(function ($id) { return "FIND_IN_SET('" . $id . "', customer_service_charge.customer_id)"; }, $ids)) . ")";
        }

        if (!empty($filter_service)) {
            $service_rows = $this->db->select('id')->like('name', $filter_service)->get('service')->result();
            $ids = array_map(function ($row) { return (int) $row->id; }, $service_rows);
            $condition .= empty($ids) ? " AND 1=0" : " AND customer_service_charge.service_id IN (" . implode(',', $ids) . ")";
        }

        if (!empty($filter_vendor)) {
            $vendor_rows = $this->db->select('id')->like('name', $filter_vendor)->get('vendor')->result();
            $ids = array_map(function ($row) { return (int) $row->id; }, $vendor_rows);
            $condition .= empty($ids) ? " AND 1=0" : " AND customer_service_charge.vendor_id IN (" . implode(',', $ids) . ")";
        }

        if (in_array((string) $filter_status, ['0', '1'], true)) {
            $condition .= " AND customer_service_charge.status = " . (int) $filter_status;
        }

        $config = array();
        $config["base_url"] = base_url("admin/CustomerServiceCharge/index");
        $config["total_rows"] = $this->supportmodel->getRows('customer_service_charge', $condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;

        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->getCustomerServiceCharge($config["per_page"], $page, $condition);

        $data['key'] = $this->supportmodel->distinct_rows('customer_service_charge', 'id', 'ASC');

        $data['selected_status'] = $filter_status;
        $data['selected_customer']  = $filter_customer;
        $data['selected_service']  = $filter_service;
        $data['selected_vendor']  = $filter_vendor;

        $data['customers'] = $this->db->get('registration')->result();
        $data['services'] = $this->db->get('service')->result();
        $data['vendors'] = $this->db->get('vendor')->result();
        $this->load->view('admin/header', ['page_title' => 'Customer Service Charge']);
        $this->load->view('admin/customer_service_charge', $data);
        $this->load->view('admin/footer');
    }


    public function add(){
        if(!in_array("Add Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
            $data['customers'] = $this->db->get('registration')->result();
            $data['services'] = $this->db->get_where('service', ['status' => 1])->result();
            $this->load->view('admin/header');
            $this->load->view('admin/add_customer_service_charge', $data);
            $this->load->view('admin/footer');
    }

    public function vendors_by_service()
    {
        if (!in_array("Add Access Control", $GLOBALS['permission'])) {
            show_error('Access denied.', 403);
            return;
        }

        $serviceId = (int) $this->input->post('service_id');
        echo '<option value="">Select Vendor</option>';
        foreach ($this->getServiceVendors($serviceId) as $vendor) {
            echo '<option value="' . (int) $vendor->id . '">' . html_escape($vendor->name) . '</option>';
        }
    }

    private function getServiceVendors($serviceId)
    {
        $service = $this->db->select('vendor')
            ->where(['id' => (int) $serviceId, 'status' => 1])
            ->get('service')->row();
        if (!$service || trim((string) $service->vendor) === '') {
            return [];
        }

        $vendorIds = array_values(array_unique(array_filter(array_map('intval', explode(',', $service->vendor)))));
        if (empty($vendorIds)) {
            return [];
        }

        return $this->db->select('id, name')
            ->where('status', 1)
            ->where_in('id', $vendorIds)
            ->order_by('name', 'ASC')
            ->get('vendor')->result();
    }

    private function isVendorAssignedToService($serviceId, $vendorId)
    {
        $serviceExists = $this->db->where(['id' => (int) $serviceId, 'status' => 1])->count_all_results('service');
        if (!$serviceExists) {
            return false;
        }
        if ((int) $vendorId === 0) {
            return true;
        }
        foreach ($this->getServiceVendors($serviceId) as $vendor) {
            if ((int) $vendor->id === (int) $vendorId) {
                return true;
            }
        }
        return false;
    }

    private function validFuelPercent($value)
    {
        return is_string($value) && preg_match('/^[0-9]{1,5}(?:[.][0-9]{1,2})?$/D', $value);
    }

    public function insert()
    {
        $post = $this->input->post(['customer_id', 'service_id', 'vendor_id', 'status']);
        $post['fuel_percent'] = $this->input->post('fuel_percent') ?? '0';
        if (!$this->validFuelPercent($post['fuel_percent'])) {
            $this->session->set_flashdata('error', 'Enter a fuel surcharge from 0 to 99999.99 with up to two decimal places.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/CustomerServiceCharge/add');
        }

        if (empty($post['service_id'])
            || !$this->isVendorAssignedToService($post['service_id'], $post['vendor_id'] ?? 0)) {
            $this->session->set_flashdata('error', 'Select an active service and a valid vendor if applicable.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/CustomerServiceCharge/add');
        }
    
        // Check customer selected
        if (!empty($post['customer_id'])) {
    
            // Handle Select All
            if (in_array('all', $post['customer_id'])) {
    
                $customer_ids = array_column(
                    $this->supportmodel->select_rows('registration', 'id'),
                    'id'
                );
    
            } else {
                $customer_ids = $post['customer_id'];
            }
    
        } else {
            $customer_ids = [];
        }
    
        $customer_ids = array_unique(array_filter(array_map('trim', $customer_ids), 'strlen'));
        $post['customer_id'] = implode(',', $customer_ids);

        // Serialize Add requests for the same service before checking group membership.
        $this->db->trans_start();
        $this->db->query('SELECT id FROM service WHERE id = ? FOR UPDATE', [$post['service_id']]);
        $this->db->select('customer_id')->where('service_id', $post['service_id']);
        if (!$customer_ids) {
            $this->db->where('vendor_id', $post['vendor_id']);
        }
        $assignments = $this->db->get('customer_service_charge')->result();
        foreach ($assignments as $assignment) {
            $assigned = array_map('trim', explode(',', (string) $assignment->customer_id));
            if (array_intersect($customer_ids, $assigned) || (!$customer_ids && $assigned === [''])) {
                $this->db->trans_complete();
                $message = $customer_ids
                    ? 'Service already assigned to one or more selected customers.'
                    : 'Duplicate record found.';
                $this->session->set_flashdata('error', $message);
                $this->session->set_flashdata('error_class', 'alert-warning');
                return redirect('admin/CustomerServiceCharge/add');
            }
        }

        $inserted = $this->supportmodel->insert('customer_service_charge', $post);
        $committed = $this->db->trans_complete();
        if ($inserted && $committed) {
            $activityData = [
                'user_id' => $this->session->userdata('user_id'),
                'user_name' => $this->session->userdata('admin_user')->userName,
                'module_name' => 'Customer Service Charge',
                'action_type' => 'INSERT',
                'old_data' => null,
                'new_data' => json_encode($post),
                'ip_address' => $this->input->ip_address(),
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->supportmodel->save_activity_log($activityData);

            $this->session->set_flashdata('error', "Record added successfully.");
            $this->session->set_flashdata('error_class', 'alert-success');

        } else {

            $this->session->set_flashdata('error', "Failed to add record.");
            $this->session->set_flashdata('error_class', 'alert-danger');
        }

        return redirect('admin/CustomerServiceCharge/');
    }



    public function edit($id){ 
       if(!in_array("Add Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $data['customer_charge'] = $this->supportmodel->find('customer_service_charge', $id);
        if (empty($data['customer_charge'])) {
            return redirect('admin/CustomerServiceCharge');
        }
        $data['customers'] = $this->supportmodel->show('registration');
        $data['services'] = $this->db->get_where('service', ['status' => 1])->result();
        $data['vendors'] = $this->getServiceVendors($data['customer_charge']->service_id);
        
        $this->load->view('admin/edit_customer_service_charge', $data);
        $this->load->view('admin/footer');
    }

    public function update($id)
    {
        $post = $this->input->post();
        $oldData = $this->supportmodel->find('customer_service_charge', $id);
        $user = $this->session->userdata('admin_user');
    
        unset($post['submit']);
        unset($post['Update']);

        if (isset($post['fuel_percent']) && !$this->validFuelPercent($post['fuel_percent'])) {
            $this->session->set_flashdata('error', 'Enter a fuel surcharge from 0 to 99999.99 with up to two decimal places.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect("admin/CustomerServiceCharge/edit/{$id}");
        }

        if (empty($post['service'])
            || !$this->isVendorAssignedToService($post['service'], $post['vendor'] ?? 0)) {
            $this->session->set_flashdata('error', 'Select an active service and a valid vendor if applicable.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect("admin/CustomerServiceCharge/edit/{$id}");
        }
    
        if (!empty($post['customer_id'])) {
    
            if (in_array('all', $post['customer_id'])) {
    
                $customer_ids = array_column(
                    $this->supportmodel->select_rows('registration', 'id'),
                    'id'
                );
    
            } else {
                $customer_ids = $post['customer_id'];
            }
    
        } else {
            $customer_ids = [];
        }
    
        sort($customer_ids);
        $customer_ids = implode(',', $customer_ids);
    
      
        $this->db->where('service_id', $post['service']);
        $this->db->where('customer_id', $customer_ids);
        $this->db->where('vendor_id', $post['vendor']);
        $this->db->where('id !=', $id);
    
        $duplicate = $this->db->get('customer_service_charge')->row();
    
        if ($duplicate) {
            $this->session->set_flashdata('error','Duplicate record already exists.');
            $this->session->set_flashdata('error_class','alert-warning');
            return redirect("admin/CustomerServiceCharge/edit/{$id}");
        }
    

        $data = [
            'customer_id'  => $customer_ids,
            'service_id'   => $post['service'],
            'vendor_id'    => $post['vendor'],
            'status'       => $post['status'],
            'updated_at'   => date('Y-m-d H:i:s')
        ];
    
        if (isset($post['fuel_percent'])) {
            $data['fuel_percent'] = $post['fuel_percent'];
        }

        if ($this->supportmodel->update('customer_service_charge', $data, $id)) {
            $this->activitylogger->log('Customer Service Charge', 'UPDATE', $id, $oldData, $data);
            $this->session->set_flashdata('error','Successfully Updated.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/CustomerServiceCharge');
    
        } else {
    
            $this->session->set_flashdata('error','Failed To Update.'); 
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/CustomerServiceCharge/edit/{$id}");
        }
    }
 

    public function delete()
    {
        $id = $this->input->post('id');
        $oldData = $this->supportmodel->find('customer_service_charge', $id);
        
        if ($this->supportmodel->delete('customer_service_charge', $id)) {
            $logOldData = (array) $oldData;
            $activityData = [
                'user_id' => $this->session->userdata('user_id'), 
                'user_name' => $this->session->userdata('admin_user')->userName,
                'module_name' => 'Customer Service Charge',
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
        return redirect('admin/CustomerServiceCharge/');
    }
    
    public function import()
    {
        if ($this->input->post('importSubmit')) {
    
            if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0) {
                $this->session->set_flashdata('error', 'No file uploaded.');
                $this->session->set_flashdata('error_class', 'alert-danger');
                return redirect('admin/CustomerServiceCharge');
            }
    
            $filePath = $_FILES['file']['tmp_name'];
    
            // Remove BOM
            $raw = file_get_contents($filePath);
            $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
            file_put_contents($filePath, $raw);
    
            $csv = array_map('str_getcsv', file($filePath));
    
            if (empty($csv) || count($csv) < 2) {
                $this->session->set_flashdata('error', 'CSV file is empty.');
                $this->session->set_flashdata('error_class', 'alert-danger');
                return redirect('admin/CustomerServiceCharge');
            }
    
            $header = array_map('trim', $csv[0]);
    
            $insertCount = 0;
            $updateCount = 0;
            $errorCount  = 0;
            $rowCount    = 0;
    
            $invalidRows = []; // store error details
    
            for ($i = 1; $i < count($csv); $i++) {
    
                if (count($csv[$i]) != count($header)) continue;
    
                $row = array_combine($header, array_map('trim', $csv[$i]));
                $rowCount++;
    
                $customerIdsString = '';
    
                // CUSTOMER CODE CHECK
                if (!empty($row['CUSTOMER_CODE'])) {
    
                    // remove spaces
                    $customerCodeClean = preg_replace('/\s+/', '', $row['CUSTOMER_CODE']);
                    $customerCodes = explode(',', $customerCodeClean);
    
                    $customerIds = [];
    
                    foreach ($customerCodes as $code) {
    
                        if ($code == '') continue;
    
                        $customer = $this->db
                            ->where('code', $code)
                            ->get('registration')
                            ->row();
    
                        if ($customer) {
                            $customerIds[] = $customer->id;
                        }
                    }
    
                    if (empty($customerIds)) {
                        $errorCount++;
                        $invalidRows[] = "Row ".($i+1)." → Invalid Customer Code: ".$row['CUSTOMER_CODE'];
                        continue;
                    }
    
                    sort($customerIds);
                    $customerIdsString = implode(',', $customerIds);
                }
    
                // SERVICE CHECK
                $service = $this->db
                    ->where('code', $row['SERVICE_CODE'])
                    ->get('service')
                    ->row();
    
                if (!$service) {
                    $errorCount++;
                    $invalidRows[] = "Row ".($i+1)." → Invalid Service Code: ".$row['SERVICE_CODE'];
                    continue;
                }
    
                // VENDOR CHECK
                $vendor = null;
                if (!empty($row['VENDOR_CODE'])) {
                    $vendor = $this->db
                        ->where('code', $row['VENDOR_CODE'])
                        ->get('vendor')
                        ->row();
                }

                if (!empty($row['VENDOR_CODE']) && (!$vendor || !$this->isVendorAssignedToService($service->id, $vendor->id))) {
                    $errorCount++;
                    $invalidRows[] = "Row ".($i+1)." â†’ Vendor is not assigned to service: ".$row['VENDOR_CODE'];
                    continue;
                }

    
                $status = (strtolower($row['STATUS']) == 'active') ? 1 : 0;
    
                $data = [
                    'customer_id'  => $customerIdsString,
                    'service_id'   => $service->id,
                    'vendor_id'    => $vendor ? $vendor->id : null,
                    'status'       => $status
                ];
    
                $fuelPercent = $row['FUEL_PERCENT'] ?? $row['FUEL_SURCHARGE_PERCENT'] ?? '';
                if ($fuelPercent !== '') {
                    if (!$this->validFuelPercent($fuelPercent)) {
                        $errorCount++;
                        $invalidRows[] = 'Row ' . ($i + 1) . ' - Invalid fuel surcharge percentage.';
                        continue;
                    }
                    $data['fuel_percent'] = $fuelPercent;
                }

                $condition = [
                    'customer_id' => $customerIdsString,
                    'service_id'  => $service->id
                ];
    
                $exists = $this->supportmodel
                    ->getRows('customer_service_charge', $condition);
    
                if ($exists > 0) {
    
                    if ($this->supportmodel
                        ->update_condition('customer_service_charge', $data, $condition)) {
                        $updateCount++;
                    }
    
                } else {
    
                    if ($this->supportmodel
                        ->insert('customer_service_charge', $data)) {
                        $insertCount++;
                    }
                }
            }
    
            $msg  = "<b>Customer Service Charge Import Summary:</b><br>";
            $msg .= "Total Rows: $rowCount<br>";
            $msg .= "Inserted: $insertCount<br>";
            $msg .= "Updated: $updateCount<br>";
            $msg .= "Skipped (Invalid Rows): $errorCount<br>";
    
            if (!empty($invalidRows)) {
                $msg .= "<br><b>Invalid Rows:</b><br>";
                $msg .= implode("<br>", $invalidRows);
            }
    
            $this->session->set_flashdata('error', $msg);
            $this->session->set_flashdata('error_class', 'alert-success');
    
            return redirect('admin/CustomerServiceCharge');
        }
    
        return redirect('admin/CustomerServiceCharge');
    }

    public function export_sample(){
        $this->load->helper('download');
        $file_path = FCPATH . 'assets/sample-customer-service-charge.csv';
        if (file_exists($file_path)) {
            force_download($file_path, NULL);
        } else {
            $this->session->set_flashdata('error', 'Some thing went wrong. Please try again.');
            $this->session->set_flashdata('error_class','alert-danger');
            redirect('admin/CustomerServiceCharge');
        }
    }

    public function export_all()
    {
        $filename = "customer_service_charge_" . date('Y-m-d') . ".csv";

        header("Content-Type: text/csv");
        header("Content-Disposition: attachment; filename=\"$filename\"");

        $output = fopen("php://output", "w");

        // CSV Header
        fputcsv($output, [
            'SNO',
            'CUSTOMER_NAME',
            'SERVICE_NAME',
            'VENDOR_NAME',
            'STATUS',
            'FUEL_PERCENT'
        ]);

        // Fetch main data
        $this->db->select('csc.*,
                        s.name as service_name,
                        v.name as vendor_name');
        $this->db->from('customer_service_charge csc');
        $this->db->join('service s', 's.id = csc.service_id', 'left');
        $this->db->join('vendor v', 'v.id = csc.vendor_id', 'left');

        $query = $this->db->get()->result();

        $i = 1;
        foreach ($query as $row) {
            $customerNames = [];

            if (!empty($row->customer_id)) {

                $ids = explode(',', $row->customer_id);

                foreach ($ids as $cid) {

                    $cust = $this->db
                        ->select('first,last')
                        ->where('id', trim($cid))
                        ->get('registration')
                        ->row();

                    if ($cust) {
                        $customerNames[] = $cust->first . ' ' . $cust->last;
                    }
                }
            }

            $customerNameString = implode(', ', $customerNames);

            $status = ($row->status == 1) ? 'Active' : 'Inactive';

            fputcsv($output, [
                $i++,
                $customerNameString,
                $row->service_name,
                $row->vendor_name,
                $status,
                $row->fuel_percent
            ]);
        }

        fclose($output);
        exit;
    }


}
