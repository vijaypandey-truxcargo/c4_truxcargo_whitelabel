<?php include 'Secure.php';

class RateModifier extends Secure {

    function __construct() {
        parent::__construct();
    }
 
    public function index($count = 0) 
    { 
        $selected_charge  = trim((string) $this->input->post('charge_name'));
        $selected_billing = $this->input->post('billing_type');
        $selected_status  = $this->input->post('status');
        $selected_service = trim((string) $this->input->post('service_name'));
        $selected_customer = trim((string) $this->input->post('customer_name'));

        if ($this->input->post('reset')) {
            $this->session->unset_userdata([
                'apply_rm', 'filter_rm_charge', 'filter_rm_billing', 'filter_rm_status',
                'filter_rm_service', 'filter_rm_customer'
            ]);
            return redirect('admin/RateModifier/index');
        }

        if (!empty($this->input->post('apply'))) {
            $this->session->set_userdata('apply_rm', 'apply_rm');
            $this->session->set_userdata('filter_rm_charge', $selected_charge);
            $this->session->set_userdata('filter_rm_billing', $selected_billing);
            $this->session->set_userdata('filter_rm_status', $selected_status);
            $this->session->set_userdata('filter_rm_service', $selected_service);
            $this->session->set_userdata('filter_rm_customer', $selected_customer);
        }

        $filter_charge  = $this->session->userdata('filter_rm_charge');
        $filter_billing = $this->session->userdata('filter_rm_billing');
        $filter_status  = $this->session->userdata('filter_rm_status');
        $filter_service = $this->session->userdata('filter_rm_service');
        $filter_customer = $this->session->userdata('filter_rm_customer');
        $condition = "1=1";

        if (!empty($filter_charge)) {
            $charge_name = $this->db->escape_like_str($filter_charge);
            $condition .= " AND rate_modifier.charge_id IN (SELECT id FROM charge WHERE name LIKE '%" . $charge_name . "%')";
        }

        if (!empty($filter_billing) && $filter_billing != "All") {
            $condition .= " AND rate_modifier.billing_type = '" . $filter_billing . "'";
        }

        if ($filter_status !== "" && $filter_status !== null && $filter_status != "All") {
            $condition .= " AND rate_modifier.status = '" . $filter_status . "'";
        }
        if (!empty($filter_service)) {
            $service_rows = $this->db->select('id')->like('name', $filter_service)->get('service')->result();
            $service_ids = array_map(function ($row) { return (int) $row->id; }, $service_rows);
            if (empty($service_ids)) {
                $condition .= " AND 1=0";
            } else {
                $service_checks = array_map(function ($id) { return "FIND_IN_SET('" . $id . "', rate_modifier.service_id)"; }, $service_ids);
                $condition .= " AND (" . implode(' OR ', $service_checks) . ")";
            }
        }
        // if (!empty($filter_customer)) {
        //     $customer_rows = $this->db->select('id')->group_start()->like('userName', $filter_customer)->or_like('code', $filter_customer)->group_end()->get('registration')->result();
        //     $customer_ids = array_map(function ($row) { return (int) $row->id; }, $customer_rows);
        //     if (empty($customer_ids)) {
        //         $condition .= " AND 1=0";
        //     } else {
        //         $customer_checks = array_map(function ($id) { return "FIND_IN_SET('" . $id . "', rate_modifier.customer_id)"; }, $customer_ids);
        //         $condition .= " AND ((" . implode(' OR ', $customer_checks) . ") OR rate_modifier.customer_id = '' OR rate_modifier.customer_id IS NULL)";
        //     }
        // }
          if (!empty($filter_customer)) {
            $customer_like = '%' . $filter_customer . '%';
            $customer_rows = $this->db->query(
                "SELECT id FROM registration
                 WHERE userName LIKE ?
                    OR code LIKE ?
                    OR first LIKE ?
                    OR last LIKE ?
                    OR CONCAT_WS(' ', first, last) LIKE ?",
                array_fill(0, 5, $customer_like)
            )->result();
            $customer_ids = array_map(function ($row) { return (int) $row->id; }, $customer_rows);
            if (empty($customer_ids)) {
                $condition .= " AND 1=0";
            } else {
                $customer_checks = array_map(function ($id) { return "FIND_IN_SET('" . $id . "', rate_modifier.customer_id)"; }, $customer_ids);
                $condition .= " AND ((" . implode(' OR ', $customer_checks) . ") OR rate_modifier.customer_id = '' OR rate_modifier.customer_id IS NULL)";
            }
        }

        // Pagination
        $config["base_url"] = base_url("admin/RateModifier/index");
        $config["total_rows"] = $this->supportmodel->getRows('rate_modifier', $condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;

        $data["count"]  = $count;
        $data["links"]  = $this->pagination->create_links();

        // IMPORTANT FIX
        $data['code'] = $this->supportmodel->getRateModifiers($config["per_page"], $page, $condition);

        // Charge List
        $data['charge_list'] = $this->supportmodel->show('charge');
        $charge_map = [];
        foreach ($data['charge_list'] as $c) {
            $charge_map[$c->id] = $c->name;
        }
        $data['charge_map'] = $charge_map;

        $data['service_list'] = $this->supportmodel->show('service');
        $data['customer_list'] = $this->supportmodel->select_rows(
            'registration',
            'id,userName,code',
            'DESC',
            ['status' => 1]
        );

        $service_map = [];
        foreach ($data['service_list'] as $s) {
            $service_map[$s->id] = $s->name;   // column name check kar lena
        }

        $data['service_map'] = $service_map;

        $data['selected_charge']  = $filter_charge;
        $data['selected_billing'] = $filter_billing;
        $data['selected_status']  = $filter_status;
        $data['selected_service'] = $filter_service;
        $data['selected_customer'] = $filter_customer;


        $this->load->view('admin/header', ['page_title' => 'Rate Modifier']);
        $this->load->view('admin/rate_modifier', $data);
        $this->load->view('admin/footer');
    }


    public function add()
    {
        if (!in_array("Add Access Control", $GLOBALS['permission'])) {
            return redirect("admin/login/dashboard");
        }

        $data = [
            'charge_master' => $this->supportmodel->select_rows( 'charge', 'id,name', 'ASC', ['status' => 1] ),
            'customers' => $this->supportmodel->select_rows( 'registration', 'id,userName,code', 'DESC', ['status' => 1] ),
            'services' => $this->supportmodel->select_rows( 'service', 'id,name', 'ASC', ['status' => 1] ),
            'vendors' => $this->supportmodel->select_rows( 'vendor', 'id,name', 'ASC', ['status' => 1] )
        ];
       
        $this->load->view('admin/header');
        $this->load->view('admin/add_rate_modifier', $data);
        $this->load->view('admin/footer');
    }


    public function insert()
    {
        $numberFields = [
            'fixed_amount', 'min_amount', 'percentage_on_freight',
            'percentage_on_shipment_value', 'min_chargeable_weight',
            'max_chargeable_weight', 'min_actual_weight', 'max_actual_weight',
            'min_volume_weight', 'max_volume_weight', 'min_per_box_actual_weight',
            'max_per_box_actual_weight'
        ];

        foreach ($numberFields as $field) {
            $this->form_validation->set_rules(
                $field,
                ucwords(str_replace('_', ' ', $field)),
                'numeric',
                ['numeric' => 'The %s must be a valid number.']
            );
        }

        $this->form_validation->set_rules('rate_mode', 'Rate Mode', 'integer');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/rateModifier/add');
        }

        $post = $this->input->post();
        unset($post['submit']);

        /* ---------- CUSTOMER ---------- */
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

        /* ---------- SERVICE ---------- */
        if (!empty($post['service_id'])) {
            if (in_array('all', $post['service_id'])) {
                $service_ids = array_column(
                    $this->supportmodel->select_rows('service', 'id'),
                    'id'
                );
            } else {
                $service_ids = $post['service_id'];
            }
        } else {
            $service_ids = [];
        }

        /* ---------- VENDOR ---------- */
        if (!empty($post['vendor_id'])) {
            if (in_array('all', $post['vendor_id'])) {
                $vendor_ids = array_column(
                    $this->supportmodel->select_rows('vendor', 'id'),
                    'id'
                );
            } else {
                $vendor_ids = $post['vendor_id'];
            }
        } else {
            $vendor_ids = [];
        }
 
        // Save as comma separated
        $post['customer_id'] = implode(',', $customer_ids);
        $post['service_id']  = implode(',', $service_ids);
        $post['vendor_id']   = implode(',', $vendor_ids);
        //echo '<pre>'; print_r($post); die();
        if ($this->supportmodel->insert('rate_modifier', $post)) {
            $activityData = [
                'user_id' => $this->session->userdata('user_id'),
                'user_name' => $this->session->userdata('admin_user')->userName, 
                'module_name' => 'Rate Modifier',
                'action_type' => 'INSERT',
                'old_data' => null,
                'new_data' => json_encode($post),
                'ip_address' => $this->input->ip_address(),
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $this->supportmodel->save_activity_log($activityData);
             
            $this->session->set_flashdata('error','Successfully Added.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/rateModifier/');
        } else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/rateModifier/add');
        }
    }
    
    public function view_ajax($id)
    {
        $row = $this->supportmodel->find('rate_modifier', $id);
        $charge = $this->supportmodel->find('charge', $row->charge_id);
        $rate_mod_list = [
            1 => "Rate Per PCS",
            2 => "Rate Per KG",
            3 => "Rate Per Half KG",
            4 => "Rate Min Per Box Weight",
            5 => "Rate Per Unit Type",
            6 => "Rate Per Total AWB",
            7 => "Rate Per Total Bags",
            8 => "Rate Monthly Total Bags"
        ];

        //$rate_mode = $rate_mod_list[$row->rate_mod] ?? "N/A";

        $min_pcs  = ($row->min_dimension_per_pcs == 1) ? "True" : "False";
        $max_pcs  = ($row->max_dimension_per_pcs == 1) ? "True" : "False";
        $status   = ($row->status == 1) ? "Active" : "Inactive";
        $rate_mode_pcs     = ($row->rate_mod == 1) ? "True" : "False";
        $rate_mode_kg      = ($row->rate_mod == 2) ? "True" : "False";
        $rate_mode_hlf_kg  = ($row->rate_mod == 3) ? "True" : "False";

        $customer_names = [];
        //public function select_rows($table,$col , $order , $condition = array()){
        if (!empty($row->customer_id)) {
            $ids = explode(',', $row->customer_id);
            $customers = $this->supportmodel->select_rows_where('registration', 'id,userName,code', 'ASC', ['status' => 1], '', $ids);
           
            foreach ($customers as $c) {
                $customer_names[] = !empty($c->code)
                    ? strtoupper($c->code.' - '.$c->userName)
                    : strtoupper($c->userName);
            }
        }

        $service_names = [];
        if (!empty($row->service_id)) {
            $ids = explode(',', $row->service_id);
            $services = $this->supportmodel->select_rows_where('service', 'id,name', 'ASC', ['status' => 1], '', $ids);
            foreach ($services as $s) {
                $service_names[] = strtoupper($s->name);
            }
        }

        $vendor_names = [];
        if (!empty($row->vendor_id)) {
            $ids = explode(',', $row->vendor_id);
            $vendors = $this->supportmodel->select_rows('vendor', 'id,name', 'ASC', ['status' => 1], '', $ids);
            foreach ($vendors as $v) {
                $vendor_names[] = strtoupper($v->name);
            }
        }

        
        function moreList($items, $limit = 3, $key = 'cust')
        {
            if (empty($items)) return 'N/A';

            $visible = array_slice($items, 0, $limit);
            $hidden  = array_slice($items, $limit);

            $html  = implode(', ', $visible);

            if (!empty($hidden)) {
                $html .= "
                <span id='{$key}-more' style='display:none'>, ".implode(', ', $hidden)."</span>
                <a href='javascript:void(0)'
                onclick=\"toggleMore('{$key}')\"
                id='{$key}-btn'
                style='margin-left:6px;color:#0d6efd;font-weight:500'>
                + More
                </a>";
            }

            return $html;
        }

        $customer_html = moreList($customer_names, 3, 'customer');
        $service_html  = moreList($service_names, 3, 'service');
        $vendor_html   = moreList($vendor_names, 3, 'vendor');

        $status  = ($row->status == 1) ? 'Active' : 'Inactive';

        $min_pcs = ($row->min_dimension_per_pcs == 1) ? 'True' : 'False';
        $max_pcs = ($row->max_dimension_per_pcs == 1) ? 'True' : 'False';
        $is_origin_oda = ($row->is_origin_oda == 1) ? 'True' : 'False';
        $is_destination_oda = ($row->is_destination_oda == 1) ? 'True' : 'False';
       
        echo "
            <table class='table table-bordered table-striped'>
                <tr><th>Charge</th><td>{$charge->name}</td></tr>
                <tr><th>Billing Type</th><td>{$row->billing_type}</td></tr>
                <tr><th>Fixed Amount</th><td>{$row->fixed_amount}</td></tr>
                <tr><th>Min Amount</th><td>{$row->min_amount}</td></tr>
                <tr><th>Percentage On Freight</th><td>{$row->percentage_on_freight}</td></tr>
                <tr><th>Percentage On Shipment Value</th><td>{$row->percentage_on_shipment_value}</td></tr>

                <tr><th>Min Chargeable Weight</th><td>{$row->min_chargeable_weight}</td></tr>
                <tr><th>Max Chargeable Weight</th><td>{$row->max_chargeable_weight}</td></tr>
                <tr><th>Min Actual Weight</th><td>{$row->min_actual_weight}</td></tr>
                <tr><th>Max Actual Weight</th><td>{$row->max_actual_weight}</td></tr>
                <tr><th>Min Volume Weight</th><td>{$row->min_volume_weight}</td></tr>
                <tr><th>Max Volume Weight</th><td>{$row->max_volume_weight}</td></tr>
                <tr><th>Min No. of Boxes</th><td>{$row->min_no_of_boxes}</td></tr>
                <tr><th>Max No. of Boxes</th><td>{$row->max_no_of_boxes}</td></tr>
                <tr><th>Min Dimension</th><td>{$row->min_dimension}</td></tr>
                <tr><th>Max Dimension</th><td>{$row->max_dimension}</td></tr>
                <tr><th>IS Origin ODA</th><td>{$is_origin_oda}</td></tr>
                <tr><th>IS Destination ODA</th><td>{$is_destination_oda}</td></tr>
             
                <tr><th>Min Per Box Actual Weight</th><td>{$row->min_per_box_actual_weight}</td></tr>
                <tr><th>Max Per Box Actual Weight</th><td>{$row->max_per_box_actual_weight}</td></tr>
                <tr><th>Min Dimension Per Pcs</th><td>{$min_pcs}</td></tr>
                <tr><th>Max Dimension Per Pcs</th><td>{$max_pcs}</td></tr>
                <tr><th>Rate PER PCS</th><td>{$rate_mode_pcs}</td></tr>
                <tr><th>Rate Per Kg</th><td>{$rate_mode_kg}</td></tr>
                <tr><th>Rate Per Half Kg</th><td>{$rate_mode_hlf_kg}</td></tr>

                <tr><th>Effective From</th><td>{$row->effective_from}</td></tr>
                <tr><th>Effective To</th><td>{$row->effective_to}</td></tr>

                <tr><th>Customers</th><td>{$customer_html}</td></tr>
                <tr><th>Services</th><td>{$service_html}</td></tr>
                <tr><th>Vendors</th><td>{$vendor_html}</td></tr>

                <tr><th>Min Dimension Per PCS</th><td>{$min_pcs}</td></tr>
                <tr><th>Max Dimension Per PCS</th><td>{$max_pcs}</td></tr>

                <tr><th>Status</th><td>{$status}</td></tr>
                <tr><th>Created Date</th><td>{$row->created_date}</td></tr>
            </table>

            <script>
                function toggleMore(key){
                    var more = document.getElementById(key+'-more');
                    var btn  = document.getElementById(key+'-btn');

                    if(more.style.display === 'none'){
                        more.style.display = 'inline';
                        btn.innerHTML = 'Show Less';
                    }else{
                        more.style.display = 'none';
                        btn.innerHTML = '+ More';
                    }
                }
            </script>";
    }

    public function delete()
    {
        $id = $this->input->post('id');
        $oldData = $this->supportmodel->find('rate_modifier', $id);
        $this->supportmodel->delete('rate_modifier', $id);
        $this->activitylogger->log('Rate Modifier', 'DELETE', $id, $oldData, null);
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/rateModifier/');
    }
    
    public function edit($id)
    {
        $data['row'] = $this->supportmodel->find('rate_modifier', $id);

        $data['charge_master'] = $this->supportmodel->select_rows('charge', 'id,name', 'ASC', ['status' => 1]);

        $data['customers'] = $this->supportmodel->select_rows('registration', 'id,userName,code', 'DESC', ['status' => 1]);

        $data['services'] = $this->supportmodel->select_rows('service', 'id,name', 'ASC', ['status' => 1]);

        $data['vendors'] = $this->supportmodel->select_rows('vendor', 'id,name', 'ASC', ['status' => 1]);
        $data['rates'] = [
            1 => 'RATE PER PCS',
            2 => 'RATE PER KG',
            3 => 'RATE PER HALF KG',
            4 => 'RATE MIN PER BOX WEIGHT',
            5 => 'RATE PER UNIT TYPE',
            6 => 'RATE PER TOTAL AWB',
            7 => 'RATE PER TOTAL BAGS',
            8 => 'RATE MONTHLY TOTAL BAGS'
        ];

        $this->load->view('admin/header', ['page_title' => 'Edit Rate Modifier']);
        $this->load->view('admin/rate_modifier_edit', $data);
        $this->load->view('admin/footer');
    }

   public function update($id)
    {
        $this->load->library('form_validation');

        // ================= VALIDATION =================
                    
        $numberFields = [
            'fixed_amount','min_amount'
        ];

        foreach ($numberFields as $field) {
            $this->form_validation->set_rules(
                $field,
                ucwords(str_replace('_', ' ', $field)),
                'numeric'
            );
        }

        $this->form_validation->set_rules('rate_mod', 'Rate Mode', 'integer');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            $this->session->set_flashdata('error_class', 'alert-danger');
            redirect('admin/RateModifier/edit/'.$id);
        }

        $min_dimension_per_pcs = $this->input->post('min_dimension_per_pcs') ? 1 : 0;
        $max_dimension_per_pcs = $this->input->post('max_dimension_per_pcs') ? 1 : 0;
        
        $post = $this->input->post();
        $oldData = $this->supportmodel->find('rate_modifier', $id);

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
      
        if (!empty($post['service_id'])) {
            if (in_array('all', $post['service_id'])) {
                $service_ids = array_column(
                    $this->supportmodel->select_rows('service', 'id'),
                    'id'
                );
            } else {
                $service_ids = $post['service_id'];
            }
        } else {
            $service_ids = [];
        }

        if (!empty($post['vendor_id'])) {
            if (in_array('all', $post['vendor_id'])) {
                $vendor_ids = array_column(
                    $this->supportmodel->select_rows('vendor', 'id'),
                    'id'
                );
            } else {
                $vendor_ids = $post['vendor_id'];
            }
        } else {
            $vendor_ids = [];
        }
      
        $data = [
            'charge_id'                       => $this->input->post('charge_id'),
            // 'billing_type'                 => $this->input->post('billing_type'),
            'fixed_amount'                    => $this->input->post('fixed_amount'),
            'min_amount'                      => $this->input->post('min_amount'),
            // 'percentage_on_freight'        => $this->input->post('percentage_on_freight'),
            // 'percentage_on_shipment_value' => $this->input->post('percentage_on_shipment_value'),

            // 'min_chargeable_weight'        => $this->input->post('min_chargeable_weight'),
            // 'max_chargeable_weight'        => $this->input->post('max_chargeable_weight'),

            // 'min_actual_weight'            => $this->input->post('min_actual_weight'),
            // 'max_actual_weight'            => $this->input->post('max_actual_weight'),

            // 'min_volume_weight'            => $this->input->post('min_volume_weight'),
            // 'max_volume_weight'            => $this->input->post('max_volume_weight'),

            // 'min_no_of_boxes'              => $this->input->post('min_no_of_boxes'),
            // 'max_no_of_boxes'              => $this->input->post('max_no_of_boxes'),

            // 'min_dimension'                => $this->input->post('min_dimension'),
            // 'max_dimension'                => $this->input->post('max_dimension'),

            // 'min_per_box_actual_weight'    => $this->input->post('min_per_box_actual_weight'),
            // 'max_per_box_actual_weight'    => $this->input->post('max_per_box_actual_weight'),

            'rate_mod'                        => $this->input->post('rate_mod'),
            //'apply_on_order_creation'         => $this->input->post('apply_on_order_creation'),

            'customer_id'                     => implode(',', $customer_ids), 
            'service_id'                      => implode(',', $service_ids),
            // 'vendor_id'                    => implode(',', $vendor_ids),

            // 'status'                       => $this->input->post('status'),

            // 'effective_from'               => $this->input->post('effective_from'),
            // 'effective_to'                 => $this->input->post('effective_to'),

            // 'min_dimension_per_pcs'        => $min_dimension_per_pcs,
            // 'max_dimension_per_pcs'        => $max_dimension_per_pcs,

            'updated_date'                 => date('Y-m-d H:i:s')
        ];

        // Update record
        $update = $this->supportmodel->update('rate_modifier',$data, $id);

        if ($update) {
            $this->activitylogger->log('Rate Modifier', 'UPDATE', $id, $oldData, $data);
            $logOldData = (array) $oldData;
            $logNewData = $data;  
            $activityData = [  
                'user_id' => $this->session->userdata('user_id'),
                'user_name' => $this->session->userdata('admin_user')->userName,
                'module_name' => 'Rate Modifier',
                'action_type' => 'UPDATE',
                'old_data' => json_encode($logOldData),
                'new_data' => json_encode($logNewData),
                'ip_address' => $this->input->ip_address(),
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->session->set_flashdata('error', 'Rate Modifier updated successfully');
            $this->session->set_flashdata('error_class', 'alert-success');
        } else {
            $this->session->set_flashdata('error', 'Failed to update Rate Modifier');
            $this->session->set_flashdata('error_class', 'alert-danger');
        }

        redirect('admin/RateModifier');
    }

    public function import()
    {
        if (!$this->input->post('importSubmit')) {
            redirect('admin/RateModifier');
        }

        /* ================= FILE CHECK ================= */

        if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0) {
            $this->session->set_flashdata('error', 'No file uploaded.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            redirect('admin/RateModifier');
        }

        $filePath = $_FILES['file']['tmp_name'];

        /* ================= REMOVE BOM ================= */

        $raw = file_get_contents($filePath);
        $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
        file_put_contents($filePath, $raw);

        /* ================= READ CSV ================= */

        $csv = array_map('str_getcsv', file($filePath));

        if (empty($csv) || count($csv) < 2) {
            $this->session->set_flashdata('error', 'CSV file is empty.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            redirect('admin/RateModifier');
        }

        /* ================= NORMALIZE HEADER ================= */

        $header = array_map(function ($h) {
            $h = trim($h);
            $h = str_replace('"', '', $h);
            $h = preg_replace('/\s+/', '_', $h);
            return strtolower($h);
        }, $csv[0]);

        $csvData = [];

        for ($i = 1; $i < count($csv); $i++) {
            if (count($csv[$i]) == count($header)) {
                $csvData[] = array_combine($header, array_map('trim', $csv[$i]));
            }
        }

        /* ================= MAPS ================= */

        $rateModeMap = [
            'RATE PER PCS'            => 1,
            'RATE PER KG'             => 2,
            'RATE PER HALF KG'        => 3,
            'RATE MIN PER BOX WEIGHT' => 4,
            'RATE PER UNIT TYPE'      => 5,
            'RATE PER TOTAL AWB'      => 6,
            'RATE PER TOTAL BAGS'     => 7,
            'RATE MONTHLY TOTAL BAGS' => 8
        ];

        $numericFields = [
            'fixed_amount','min_amount','percentage_on_freight',
            'percentage_on_shipment_value','min_chargeable_weight',
            'max_chargeable_weight','min_actual_weight','max_actual_weight',
            'min_per_box_actual_weight','max_per_box_actual_weight'
        ];

        $rowCount = 0;
        $insertCount = 0;
        $errors = [];

        $hasValue = function ($val) {
            return isset($val) && trim($val) !== '';
        };

        foreach ($csvData as $index => $row) {

            if (!array_filter($row)) {
                continue;
            }

            $rowNo = $index + 2;
            $rowCount++;

            if (
                !$hasValue($row['charge_name']) ||
                !$hasValue($row['billing_type']) ||
                !$hasValue($row['effective_from'])
            ) {
                $errors[] = "Row {$rowNo}: Required fields missing";
                continue;
            }
            $charge = $this->db->where('name', $row['charge_name'])
                            ->get('charge')
                            ->row();

            if (!$charge) {
                $errors[] = "Row {$rowNo}: Charge '{$row['charge_name']}' not found";
                continue;
            }

            $rateModeText = strtoupper(trim($row['rate_mode']));
            if (!isset($rateModeMap[$rateModeText])) {
                $errors[] = "Row {$rowNo}: Invalid Rate Mode '{$row['rate_mode']}'";
                continue;
            }

            foreach ($numericFields as $field) {
                if ($row[$field] !== '' && !is_numeric($row[$field])) {
                    $errors[] = "Row {$rowNo}: {$field} must be numeric";
                    continue 2;
                }
            }                                                                                                                       
            $status = (strtoupper(trim($row['status'])) === 'ACTIVE') ? 1 : 0;

            if (!$this->_valid_date_dmy($row['effective_from'])) {
                $errors[] = "Row {$rowNo}: Effective From must be DD-MM-YYYY";
                continue;
            }

            if (!empty($row['effective_to']) && !$this->_valid_date_dmy($row['effective_to'])) {
                $errors[] = "Row {$rowNo}: Effective To must be DD-MM-YYYY";
                continue;
            }

            $customer_ids = $this->getIdsByCodes('registration', 'code', $row['customer_code'] ?? '');
            $service_ids  = $this->getIdsByCodes('service', 'code', $row['service_code'] ?? '');
            $vendor_ids   = $this->getIdsByCodes('vendor', 'code', $row['vendor_code'] ?? '');
            
            if (!empty($row['customer_code']) && empty($customer_ids)) {
                $errors[] = "Row {$rowNo}: Invalid Customer Code";
                continue;
            }

            if (!empty($row['service_code']) && empty($service_ids)) {
                $errors[] = "Row {$rowNo}: Invalid Service Code";
                continue;
            }

            if (!empty($row['vendor_code']) && empty($vendor_ids)) {
                $errors[] = "Row {$rowNo}: Invalid Vendor Code";
                continue;
            }


            $insertData = [
                'charge_id' => $charge->id,
                'billing_type' => $row['billing_type'],
                'fixed_amount' => $row['fixed_amount'] ?: 0,
                'min_amount' => $row['min_amount'] ?: 0,
                'percentage_on_freight' => $row['percentage_on_freight'] ?: 0,
                'percentage_on_shipment_value' => $row['percentage_on_shipment_value'] ?: 0,
                'min_chargeable_weight' => $row['min_chargeable_weight'] ?: 0,
                'max_chargeable_weight' => $row['max_chargeable_weight'] ?: 0,
                'min_actual_weight' => $row['min_actual_weight'] ?: 0,
                'max_actual_weight' => $row['max_actual_weight'] ?: 0,
                'min_per_box_actual_weight' => $row['min_per_box_actual_weight'] ?: 0,
                'max_per_box_actual_weight' => $row['max_per_box_actual_weight'] ?: 0,
                'min_dimension_per_pcs' => ($row['min_dimension_per_pcs'] == "TRUE") ? 1 : 0,
                'max_dimension_per_pcs' => ($row['max_dimension_per_pcs'] == "TRUE") ? 1 : 0,
                'is_origin_oda' => ($row['is_origin_oda'] == "TRUE") ? 1 : 0,
                'is_destination_oda' => ($row['is_destination_oda'] == "TRUE") ? 1 : 0, 
                'rate_mod' => $rateModeMap[$rateModeText],
                'customer_id' => $customer_ids,
                'service_id' => $service_ids,
                'vendor_id' => $vendor_ids,
                //'apply_on_order_creation' => (!empty($row['apply_on_oc']) && strtoupper($row['apply_on_oc']) == "TRUE") ? 1 : 0,
                'status' => $status,
                'effective_from' => $this->_convert_dmy_to_ymd($row['effective_from']),
                'effective_to' => !empty($row['effective_to'])
                    ? $this->_convert_dmy_to_ymd($row['effective_to'])
                    : null,
                'created_date' => date('Y-m-d H:i:s')
            ];

            if ($this->supportmodel->insert('rate_modifier', $insertData)) {
                $insertCount++;
            }
        }

        if (!empty($errors)) {
            $this->session->set_flashdata(
                'error',
                "<b>Imported:</b> {$insertCount}<br><b>Errors:</b><br>" . implode('<br>', $errors)
            );
            $this->session->set_flashdata('error_class', 'alert-danger');
        } else {
            $this->session->set_flashdata(
                'error',
                "CSV Imported Successfully ({$insertCount} rows)"
            );
            $this->session->set_flashdata('error_class', 'alert-success');
        }

        redirect('admin/RateModifier');
    }


    private function _valid_date_dmy($date)
    {
        $d = DateTime::createFromFormat('d-m-Y', $date);
        return $d && $d->format('d-m-Y') === $date;
    }

    private function _convert_dmy_to_ymd($date)
    {
        return DateTime::createFromFormat('d-m-Y', $date)->format('Y-m-d');
    }

    public function export_sample_rate(){
        $this->load->helper('download');
        $file_path = FCPATH . 'assets/sample-rate-modifier.csv';
        if (file_exists($file_path)) {
            force_download($file_path, NULL);
        } else {
            $this->session->set_flashdata('error', 'Some thing went wrong. Please try again.');
            $this->session->set_flashdata('error_class','alert-danger');
            redirect('admin/charge');
        }
    }

    private function getIdsByCodes($table, $codeField, $codes)
    { 
        if (empty($codes)) {
            return '';
        }
        $codeArr = array_map('trim', explode(',', $codes));
        $rows = $this->db ->select('id') ->where_in($codeField, $codeArr) ->get($table) ->result();
        if (empty($rows)) {
            return '';
        }
        return implode(',', array_column($rows, 'id'));
    }

}
