<?php

namespace App\Controllers\Admin;

class RateModifier extends MasterController {

    protected $master = false;
    protected $modifierRoute = 'admin/RateModifier';

    protected $assignmentSource;

    protected function modifierRow($id)
    {
        $row = $this->supportmodel->find('rate_modifier', $id);
        if (!$row || (int) $row->status === 2 || ($this->master && $this->_normalize_id_list($row->customer_id) !== '')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return $row;
    }

    function __construct() {
        parent::__construct();
        $this->masterVars([
            'modifierRoute' => $this->modifierRoute,
            'master' => $this->master,
            'canDeleteModifier' => $this->canDeleteModifier(),
            'modifierTitle' => $this->master ? 'Rate Modifier Master' : 'Rate Modifier'
        ]);
    }
 
    public function index($count = 0) 
    { 
        $filterPrefix = $this->master ? 'filter_rm_master_' : 'filter_rm_';
        $selected_charge  = trim((string) $this->masterPost('charge_name'));
        $selected_billing = $this->masterPost('billing_type');
        $selected_status  = $this->masterPost('status');
        $selected_service = trim((string) $this->masterPost('service_name'));
        $selected_customer = trim(preg_replace('/\s+/', ' ', (string) $this->masterPost('customer_name')));

        if ($this->masterPost('reset')) {
            session()->remove([
                'apply_rm', $filterPrefix . 'charge', $filterPrefix . 'billing', $filterPrefix . 'status',
                $filterPrefix . 'service', $filterPrefix . 'customer'
            ]);
            return $this->masterRedirect($this->modifierRoute . '/index');
        }

        if (!empty($this->masterPost('apply'))) {
            session()->set('apply_rm', 'apply_rm');
            session()->set($filterPrefix . 'charge', $selected_charge);
            session()->set($filterPrefix . 'billing', $selected_billing);
            session()->set($filterPrefix . 'status', $selected_status);
            session()->set($filterPrefix . 'service', $selected_service);
            session()->set($filterPrefix . 'customer', $selected_customer);
        }

        $filter_charge  = session()->get($filterPrefix . 'charge');
        $filter_billing = session()->get($filterPrefix . 'billing');
        $filter_status  = session()->get($filterPrefix . 'status');
        $filter_service = session()->get($filterPrefix . 'service');
        $filter_customer = session()->get($filterPrefix . 'customer');
        $condition = $this->master
            ? "COALESCE(rate_modifier.customer_id, '') REGEXP '^[0,[:space:]]*$'"
            : "rate_modifier.customer_id REGEXP '(^|,)[[:space:]]*0*[1-9][0-9]*[[:space:]]*(,|$)'";

        $condition .= " AND COALESCE(rate_modifier.status, 0) <> 2";

        if (!empty($filter_charge)) {
            $charge_name = $this->db->escape_like_str($filter_charge);
            $condition .= " AND rate_modifier.charge_id IN (SELECT id FROM charge WHERE name LIKE '%" . $charge_name . "%')";
        }

        if ($this->master && !empty($filter_billing) && $filter_billing != "All") {
            $condition .= " AND rate_modifier.billing_type = " . $this->db->escape($filter_billing);
        }

        if ($filter_status !== "" && $filter_status !== null && $filter_status != "All") {
            $condition .= " AND rate_modifier.status = " . $this->db->escape($filter_status);
        }
        if (!empty($filter_service)) {
            $service_rows = $this->db->select('id')->like('name', $filter_service)->get('service')->getResult();
            $service_ids = array_map(function ($row) { return (int) $row->id; }, $service_rows);
            if (empty($service_ids)) {
                $condition .= " AND 1=0";
            } else {
                $service_checks = array_map(function ($id) { return "FIND_IN_SET('" . $id . "', rate_modifier.service_id)"; }, $service_ids);
                $condition .= " AND (" . implode(' OR ', $service_checks) . ")";
            }
        }
        if (!$this->master && !empty($filter_customer)) {
            $customer_like = '%' . $filter_customer . '%';
            $customer_rows = $this->db->query(
                "SELECT id FROM registration
                 WHERE userName LIKE ?
                    OR code LIKE ?
                    OR first LIKE ?
                    OR last LIKE ?
                    OR CONCAT_WS(' ', first, last) LIKE ?",
                array_fill(0, 5, $customer_like)
            )->getResult();
            $customer_ids = array_map(function ($row) { return (int) $row->id; }, $customer_rows);
            if (empty($customer_ids)) {
                $condition .= " AND 1=0";
            } else {
                $customer_checks = array_map(function ($id) { return "FIND_IN_SET('" . $id . "', rate_modifier.customer_id)"; }, $customer_ids);
                $condition .= " AND (" . implode(' OR ', $customer_checks) . ")";
            }
        }

        // Pagination
        $config["base_url"] = site_url($this->modifierRoute . '/index');
        $config["total_rows"] = $this->supportmodel->getRows('rate_modifier', $condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->masterPagination($config);

        $page = ($this->masterSegment(4)) ? $this->masterSegment(4) : 0;

        $data["count"]  = $count;
        $data["links"]  = $this->masterLinks();

        // IMPORTANT FIX
        $data['code'] = $this->supportmodel->getRateModifiers($config["per_page"], $page, $condition);
        $customerIds = [];
        foreach ($data['code'] ?: [] as $row) {
            foreach (explode(',', $this->_normalize_id_list($row->customer_id)) as $id) {
                if ($id !== '') $customerIds[$id] = $id;
            }
        }
        $data['customer_map'] = [];
        if ($customerIds) {
            $customers = $this->db->select('id, username, code, first, last')
                ->where_in('id', array_values($customerIds))->get('registration')->getResult();
            foreach ($customers as $customer) {
                $data['customer_map'][$customer->id] = [
                    'code' => $customer->code,
                    'username' => $customer->username,
                    'first' => $customer->first,
                    'last' => $customer->last,
                ];
            }
        }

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


        $this->masterView('admin/header', ['page_title' => $this->master ? 'Rate Modifier Master' : 'Customer Rate Modifier']);
        $this->masterView('admin/rate_modifier', $data);
        return $this->masterView('admin/footer');
    }


    public function add()
    {
        if (! $this->hasMasterPermission()) {
            return $this->masterRedirect("admin/login/dashboard");
        }

        $data = [
            'charge_master' => $this->supportmodel->select_rows( 'charge', 'id,name', 'ASC', ['status' => 1] ),
            'customers' => $this->supportmodel->select_rows( 'registration', 'id,userName,code', 'DESC', ['status' => 1] ),
            'services' => $this->supportmodel->select_rows( 'service', 'id,name', 'ASC', ['status' => 1] ),
            'vendors' => $this->supportmodel->select_rows( 'vendor', 'id,name', 'ASC', ['status' => 1] )
        ];
       
        $this->masterView('admin/header');
        $data['source'] = $this->assignmentSource;
        $this->masterView('admin/add_rate_modifier', $data);
        return $this->masterView('admin/footer');
    }


    public function insert()
    {
        return $this->saveFullForm();
    }

    private function saveFullForm($editing = null)
    {
        $numberFields = [
            'fixed_amount', 'min_amount', 'percentage_on_freight',
            'percentage_on_shipment_value', 'min_chargeable_weight',
            'max_chargeable_weight', 'min_actual_weight', 'max_actual_weight',
            'min_volume_weight', 'max_volume_weight', 'min_no_of_boxes',
            'max_no_of_boxes', 'min_per_box_actual_weight',
            'max_per_box_actual_weight', 'min_dimension', 'max_dimension'
        ];

        foreach ($numberFields as $field) {
            $this->form_validation->setRule(
                $field,
                ucwords(str_replace('_', ' ', $field)),
                'permit_empty|numeric',
                ['numeric' => 'The %s must be a valid number.']
            );
        }

        $this->form_validation->setRule('is_fuel_surcharge_applicable', 'Fuel Surcharge Applicable', 'required|in_list[0,1]');
        $this->form_validation->setRule(
            'rate_mod',
            'Rate Per',
            'required|integer|in_list[1,2,3,4,5,6,7,8]'
        );

        $this->form_validation->setRule(
            'charge_id',
            'Charge',
            'required|integer'
        );
        $this->form_validation->setRule(
            'billing_type',
            'Billing Type',
            'required'
        );
        $this->form_validation->setRule(
            'status',
            'Status',
            'required|in_list[0,1]'
        );

        $post = $this->masterPost();
        $formRoute = $this->modifierRoute . ($editing ? '/edit/' . $editing->id : '/add');
        if ($this->assignmentSource) {
            $post['charge_id'] = $this->assignmentSource->charge_id;
            $formRoute = $this->modifierRoute . '/assign/' . $this->assignmentSource->id;
        } elseif ($this->master) {
            $post['customer_id'] = [];
        }
        if ($this->form_validation->run($this->masterPost()) === FALSE) {
            session()->setFlashdata('error', implode(' ', $this->form_validation->getErrors()));
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect($formRoute);
        }

        unset($post['submit']);

        $errors = [];
        $chargeId = (int) ($post['charge_id'] ?? 0);
        $charge = $this->db
            ->where('id', $chargeId)
            ->where('status', 1)
            ->get('charge')
            ->getRow();
        if (!$charge) {
            $errors[] = 'Please select a valid active charge.';
        }

        $billingType = strtoupper(trim((string) ($post['billing_type'] ?? '')));
        if (!in_array($billingType, ['SALE', 'PURCHASE', 'BOTH'], true)) {
            $errors[] = 'Billing Type is invalid. Allowed values: SALE, PURCHASE, or BOTH.';
        }

        $effectiveFrom = $this->_normalize_manual_date($post['effective_from'] ?? '');
        $effectiveTo = $this->_normalize_manual_date($post['effective_to'] ?? '');
        if ($effectiveFrom === null) {
            $errors[] = 'Effective From is invalid. Please select a valid date.';
        }
        if (trim((string) ($post['effective_to'] ?? '')) !== '' && $effectiveTo === null) {
            $errors[] = 'Effective To is invalid. Please select a valid date.';
        }
        if ($effectiveFrom !== null && $effectiveTo !== null && $effectiveTo < $effectiveFrom) {
            $errors[] = 'Effective To cannot be earlier than Effective From.';
        }

        $rangeFields = [
            'min_chargeable_weight' => 'max_chargeable_weight',
            'min_actual_weight' => 'max_actual_weight',
            'min_volume_weight' => 'max_volume_weight',
            'min_no_of_boxes' => 'max_no_of_boxes',
            'min_per_box_actual_weight' => 'max_per_box_actual_weight',
            'min_dimension' => 'max_dimension'
        ];
        foreach ($rangeFields as $minField => $maxField) {
            $minValue = trim((string) ($post[$minField] ?? ''));
            $maxValue = trim((string) ($post[$maxField] ?? ''));
            if ($minValue !== '' && $maxValue !== ''
                && is_numeric($minValue) && is_numeric($maxValue)
                && (float) $minValue > (float) $maxValue) {
                $errors[] = ucwords(str_replace('_', ' ', $minField))
                    . ' cannot be greater than '
                    . ucwords(str_replace('_', ' ', $maxField)) . '.';
            }
        }

        $customer_ids = $editing ? [] : $this->_resolve_manual_ids(
            'registration',
            $post['customer_id'] ?? []
        );
        $service_ids = $this->_resolve_manual_ids(
            'service',
            $post['service_id'] ?? []
        );
        $vendor_ids = $this->_resolve_manual_ids(
            'vendor',
            $post['vendor_id'] ?? []
        );
        if ($customer_ids === false) {
            $errors[] = 'One or more selected customers are invalid or inactive.';
        } elseif ($this->assignmentSource && !$customer_ids) {
            $errors[] = 'Select at least one customer.';
        }
        if ($service_ids === false) {
            $errors[] = 'One or more selected services are invalid or inactive.';
        }
        if ($vendor_ids === false) {
            $errors[] = 'One or more selected vendors are invalid or inactive.';
        }

        if (!empty($errors)) {
            session()->setFlashdata('error', implode('<br>', $errors));
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect($formRoute);
        }

        $data = [
            'charge_id' => $chargeId,
            'billing_type' => $billingType,
            'fixed_amount' => $this->_manual_number_value($post, 'fixed_amount'),
            'min_amount' => $this->_manual_number_value($post, 'min_amount'),
            'percentage_on_freight' => $this->_manual_number_value($post, 'percentage_on_freight'),
            'percentage_on_shipment_value' => $this->_manual_number_value($post, 'percentage_on_shipment_value'),
            'min_chargeable_weight' => $this->_manual_number_value($post, 'min_chargeable_weight'),
            'max_chargeable_weight' => $this->_manual_number_value($post, 'max_chargeable_weight'),
            'min_actual_weight' => $this->_manual_number_value($post, 'min_actual_weight'),
            'max_actual_weight' => $this->_manual_number_value($post, 'max_actual_weight'),
            'min_volume_weight' => $this->_manual_number_value($post, 'min_volume_weight'),
            'max_volume_weight' => $this->_manual_number_value($post, 'max_volume_weight'),
            'min_no_of_boxes' => $this->_manual_number_value($post, 'min_no_of_boxes'),
            'max_no_of_boxes' => $this->_manual_number_value($post, 'max_no_of_boxes'),
            'min_per_box_actual_weight' => $this->_manual_number_value($post, 'min_per_box_actual_weight'),
            'max_per_box_actual_weight' => $this->_manual_number_value($post, 'max_per_box_actual_weight'),
            'min_dimension' => $this->_manual_number_value($post, 'min_dimension'),
            'max_dimension' => $this->_manual_number_value($post, 'max_dimension'),
            'min_dimension_per_pcs' => !empty($post['min_dimension_per_pcs']) ? 1 : 0,
            'max_dimension_per_pcs' => !empty($post['max_dimension_per_pcs']) ? 1 : 0,
            'is_fuel_surcharge_applicable' => (int) $post['is_fuel_surcharge_applicable'],
            'is_origin_oda' => !empty($post['is_origin_oda']) ? 1 : 0,
            'is_destination_oda' => !empty($post['is_destination_oda']) ? 1 : 0,
            'rate_mod' => (int) $post['rate_mod'],
            'customer_id' => implode(',', $customer_ids),
            'service_id' => implode(',', $service_ids),
            'vendor_id' => implode(',', $vendor_ids),
            'status' => (int) $post['status'],
            'effective_from' => $effectiveFrom,
            'effective_to' => $effectiveTo,
            'created_date' => date('Y-m-d H:i:s')
        ];

        if ($editing) {
            $this->db->trans_begin();
            $this->db->query('SELECT id FROM charge WHERE id = ? FOR UPDATE', [$chargeId]);
            $current = $this->db->query('SELECT * FROM rate_modifier WHERE id = ? AND COALESCE(status,0) <> 2 FOR UPDATE', [$editing->id])->getRow();
            $existing = $this->master ? $this->_find_import_modifier($chargeId, '') : null;
            if (!$current || ($this->_normalize_id_list($current->customer_id) === '') !== $this->master || ($existing && $existing->id != $editing->id)) {
                $this->db->trans_rollback();
                session()->setFlashdata('error', $this->master ? 'The master record is unavailable or the selected charge already has a master rate.' : 'The assigned rate is no longer available.');
                session()->setFlashdata('error_class', 'alert-danger');
                return $this->masterRedirect($formRoute);
            }
            unset($data['created_date'], $data['customer_id']);
            $data['updated_date'] = date('Y-m-d H:i:s');
            $this->supportmodel->update('rate_modifier', $data, $editing->id);
            if (!$this->master && $current->charge_id != $chargeId) {
                $rows = $this->db->query(
                    'SELECT id, customer_id FROM rate_modifier WHERE charge_id = ? AND COALESCE(status,0) <> 2 ORDER BY id FOR UPDATE',
                    [$chargeId]
                )->getResult();
                $this->moveCustomerAssignments($rows, explode(',', $this->_normalize_id_list($current->customer_id)), $editing->id);
            }
            $this->activitylogger->log('Rate Modifier', 'UPDATE', $editing->id, $current, $data);
            $saved = $this->db->trans_complete();
            session()->setFlashdata('error', $saved ? 'Rate Modifier updated.' : 'Update failed.');
            session()->setFlashdata('error_class', $saved ? 'alert-success' : 'alert-danger');
            return $this->masterRedirect($saved ? $this->modifierRoute : $formRoute);
        }

        if ($this->assignmentSource) {
            $this->db->trans_start();
            $rows = $this->db->query(
                'SELECT id, customer_id FROM rate_modifier WHERE charge_id = ? AND COALESCE(status,0) <> 2 ORDER BY id FOR UPDATE',
                [$chargeId]
            )->getResult();
            $validSource = false;
            foreach ($rows as $row) {
                if ($row->id == $this->assignmentSource->id && $this->_normalize_id_list($row->customer_id) === '') {
                    $validSource = true;
                    break;
                }
            }
            if ($validSource && $this->db->insert('rate_modifier', $data)) {
                $newId = $this->db->insert_id();
                $this->moveCustomerAssignments($rows, $customer_ids, $newId);
                $this->activitylogger->log('Rate Modifier', 'INSERT', $newId, null, $data);
            }
            $saved = $this->db->trans_complete() && $validSource;
            session()->setFlashdata('error', $saved ? 'Rate modifier assigned to selected customers.' : 'Assignment could not be saved.');
            session()->setFlashdata('error_class', $saved ? 'alert-success' : 'alert-danger');
            return $this->masterRedirect($this->modifierRoute);
        }

        // Use the same charge/customer matching as CSV import. This updates
        // an existing default row when customer_id is blank instead of
        // creating another duplicate row for the same charge.
        $customerIdList = $this->_normalize_id_list($data['customer_id']);
        $existingModifier = $this->_find_import_modifier($chargeId, $customerIdList);

        if ($existingModifier) {
            $oldData = $this->supportmodel->find('rate_modifier', $existingModifier->id);
            $updateData = $data;
            unset($updateData['created_date']);
            $updateData['updated_date'] = date('Y-m-d H:i:s');
            $updated = $this->supportmodel->update(
                'rate_modifier',
                $updateData,
                $existingModifier->id
            );
            if ($updated) {
                $this->_remove_duplicate_customer_codes(
                    $chargeId,
                    $customerIdList,
                    $existingModifier->id
                );
                if ($customerIdList === '') {
                    $this->_remove_duplicate_blank_customer_modifiers(
                        $chargeId,
                        $existingModifier->id
                    );
                }
                $this->activitylogger->log(
                    'Rate Modifier',
                    'UPDATE',
                    $existingModifier->id,
                    $oldData,
                    $updateData
                );
                session()->setFlashdata('error', 'Rate Modifier updated successfully.');
                session()->setFlashdata('error_class', 'alert-success');
            } else {
                session()->setFlashdata('error', 'Failed to update Rate Modifier.');
                session()->setFlashdata('error_class', 'alert-danger');
            }
            return $this->masterRedirect($this->modifierRoute . '/');
        }

        if ($this->supportmodel->insert('rate_modifier', $data)) {
            $activityData = [
                'user_id' => session()->get('admin_login_id'),
                'user_name' => session()->get('admin_user')->userName,
                'module_name' => 'Rate Modifier',
                'action_type' => 'INSERT',
                'old_data' => null,
                'new_data' => json_encode($post),
                'ip_address' => $this->request->getIPAddress(),
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $this->supportmodel->save_activity_log($activityData);
             
            session()->setFlashdata('error','Successfully Added.');
            session()->setFlashdata('error_class','alert-success');
            return $this->masterRedirect($this->modifierRoute . '/');
        } else {
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect($this->modifierRoute . '/add');
        }
    }
    
    private function moveCustomerAssignments($rows, $customer_ids, $keepId)
    {
        foreach ($rows as $row) {
            if ($row->id == $keepId) {
                continue;
            }
            $previous = explode(',', $this->_normalize_id_list($row->customer_id));
            $remaining = array_diff($previous, $customer_ids);
            if (count($remaining) === count($previous)) {
                continue;
            }
            if ($remaining) {
                $this->supportmodel->update('rate_modifier', ['customer_id' => implode(',', $remaining)], $row->id);
            } else {
                $this->supportmodel->update('rate_modifier', ['status' => 2], $row->id);
            }
        }
    }

    public function view_ajax($id)
    {
        $row = $this->modifierRow($id);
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

        $customer_html = $this->master
            ? '<strong class="master-customer-scope">All Customers</strong>'
            : moreList($customer_names, 3, 'customer');
        $service_html  = moreList($service_names, 3, 'service');
        $vendor_html   = moreList($vendor_names, 3, 'vendor');

        $status  = ($row->status == 1) ? 'Active' : 'Inactive';

        $min_pcs = ($row->min_dimension_per_pcs == 1) ? 'True' : 'False';
        $max_pcs = ($row->max_dimension_per_pcs == 1) ? 'True' : 'False';
        $is_origin_oda = ($row->is_origin_oda == 1) ? 'True' : 'False';
        $fuelApplicable = $row->is_fuel_surcharge_applicable ? 'Yes' : 'No';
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
                <tr><th scope='row'>Fuel Surcharge (FSC) Applicable</th><td>{$fuelApplicable}</td></tr>
             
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

    private function canDeleteModifier()
    {
        return (int) (session()->get('admin_user')->role ?? 0) === 1
            && in_array('Delete Rate Modifier', $GLOBALS['permission'], true);
    }

    public function delete()
    {
        if (!$this->canDeleteModifier()) {
            return $this->response->setStatusCode(403)->setBody('Access denied');
        }
        if (strtolower($this->request->getMethod()) !== 'post') {
            return $this->response->setStatusCode(405)->setBody('POST required');
        }
        $id = $this->masterPost('id');
        $oldData = $this->modifierRow($id);
        if (!$this->supportmodel->update('rate_modifier', ['status' => 2], $id)) {
            session()->setFlashdata('error', 'Unable to delete the rate modifier.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect($this->modifierRoute);
        }
        $this->activitylogger->log('Rate Modifier', 'DELETE', $id, $oldData, ['status' => 2]);
        session()->setFlashdata('error','Rate modifier deleted.');
        session()->setFlashdata('error_class','alert-success');
        return $this->masterRedirect($this->modifierRoute . '/');
    }
    
    public function edit($id)
    {
        $data['row'] = $this->modifierRow($id);

        $data['charge_master'] = $this->supportmodel->select_rows('charge', 'id,name', 'ASC', ['status' => 1]);

        $data['customers'] = $this->supportmodel->select_rows('registration', 'id,userName,code', 'DESC', ['status' => 1]);

        $data['services'] = $this->supportmodel->select_rows('service', 'id,name', 'ASC', ['status' => 1]);

        $data['vendors'] = $this->supportmodel->select_rows('vendor', 'id,name', 'ASC', ['status' => 1]);
        $data['source'] = $data['row'];
        $data['editing'] = true;
        $this->masterView('admin/header', ['page_title' => 'Edit Rate Modifier']);
        $this->masterView('admin/add_rate_modifier', $data);
        return $this->masterView('admin/footer');
    }

    public function update($id)
    {
        $this->masterLibrary('form_validation');

        return $this->saveFullForm($this->modifierRow($id));
    }

    public function import()
    {
        if (!$this->masterPost('importSubmit')) {
            return $this->masterRedirect($this->modifierRoute);
        }

        /* ================= FILE CHECK ================= */

        if (! $this->masterCsvUpload()) {
            session()->setFlashdata('error', 'Please choose a CSV file before clicking Import.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect($this->modifierRoute);
        }

        $filePath = $this->masterCsvUpload()->getTempName();

        /* ================= REMOVE BOM ================= */

        $raw = file_get_contents($filePath);
        $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
        file_put_contents($filePath, $raw);

        /* ================= READ CSV ================= */

        $csv = array_map('str_getcsv', file($filePath));

        if (empty($csv) || count($csv) < 2) {
            session()->setFlashdata('error', 'The CSV file is empty or has no data rows. Please download a fresh sample file.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect($this->modifierRoute);
        }

        /* ================= NORMALIZE HEADER ================= */

        $header = array_map(function ($h) {
            $h = trim($h);
            $h = str_replace('"', '', $h);
            $h = preg_replace('/\s+/', '_', $h);
            return strtolower($h);
        }, $csv[0]);

        // Export All contains a serial-number column. It is not part of the
        // rate modifier data and must not shift the remaining CSV fields.
        if (isset($header[0]) && $header[0] === '#') {
            array_shift($header);
            for ($i = 1; $i < count($csv); $i++) {
                array_shift($csv[$i]);
            }
        }

        // Do not treat a previous import-result report as rate modifier data.
        // Remove all old result columns before validating/importing again.
        $resultColumnIndexes = [];
        foreach ($header as $index => $field) {
            if (in_array($field, ['import_status', 'error_message'], true)) {
                $resultColumnIndexes[] = $index;
            }
        }
        if (!empty($resultColumnIndexes)) {
            foreach ($csv as $rowIndex => $csvRow) {
                foreach (array_reverse($resultColumnIndexes) as $columnIndex) {
                    unset($csv[$rowIndex][$columnIndex]);
                }
                $csv[$rowIndex] = array_values($csv[$rowIndex]);
            }
            foreach (array_reverse($resultColumnIndexes) as $columnIndex) {
                unset($header[$columnIndex]);
            }
            $header = array_values($header);
        }

        $requiredHeaders = [
            'charge_name', 'billing_type', 'effective_from', 'rate_mode', 'status'
        ];
        $missingHeaders = array_diff($requiredHeaders, $header);
        if (!empty($missingHeaders)) {
            $missingHeaderLabels = array_map([$this, '_import_field_label'], $missingHeaders);
            session()->setFlashdata(
                'error',
                'CSV format is incorrect. Missing column(s): ' . implode(', ', $missingHeaderLabels)
                . '. Please use the latest downloaded sample file.'
            );
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect($this->modifierRoute);
        }

        $csvData = [];
        $reportRows = [array_merge($header, ['Import Status', 'Error Message'])];
        $skippedReportRows = [];
        $errors = [];

        $addReportRow = function ($row, $status, $message) use (&$reportRows, &$skippedReportRows, $header) {
            $values = [];
            foreach ($header as $field) {
                $values[] = is_array($row) ? ($row[$field] ?? '') : '';
            }
            $reportRow = array_merge($values, [$status, $message]);
            if (strtolower((string) $status) === 'skipped') {
                $skippedReportRows[] = $reportRow;
            } else {
                $reportRows[] = $reportRow;
            }
        };

        for ($i = 1; $i < count($csv); $i++) {
            $rowNo = $i + 1;
            if (count($csv[$i]) == count($header)) {
                $csvData[] = [
                    'row_no' => $rowNo,
                    'values' => array_combine($header, array_map('trim', $csv[$i]))
                ];
            } else {
                $values = array_slice(
                    array_pad(array_map('trim', $csv[$i]), count($header), ''),
                    0,
                    count($header)
                );
                $message = "Row {$rowNo}: This row has an incorrect number of columns. Please do not add or remove columns in the CSV file.";
                $errors[] = $message;
                $reportRows[] = array_merge($values, ['Failed', $message]);
            }
        }

        // When the same customer is present in multiple rows of the same
        // charge, keep it in the last row and remove only that code from the
        // earlier row. The earlier row's price and other customers remain.
        if (!$this->master) {
            $csvData = $this->_deduplicate_import_customer_codes($csvData);
        }
        // A blank customer code is the charge-level/default row. Keep only
        // the last such row for each charge in the import report.
        $csvData = $this->_deduplicate_import_blank_customer_rows($csvData);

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
            'min_volume_weight','max_volume_weight','min_no_of_boxes',
            'max_no_of_boxes','min_per_box_actual_weight',
            'max_per_box_actual_weight','min_dimension','max_dimension'
        ];

        $rowCount = 0;
        $insertCount = 0;
        $updateCount = 0;
        $removedDuplicateCount = 0;
        $removedBlankModifierCount = 0;

        $recordError = function ($row, $rowNo, $message) use (&$errors, $addReportRow) {
            $fullMessage = "Row {$rowNo}: {$message}";
            $errors[] = $fullMessage;
            $addReportRow($row, 'Failed', $fullMessage);
        };

        foreach ($csvData as $csvRow) {
            $rowNo = $csvRow['row_no'];
            $row = $csvRow['values'];

            if ($this->master && trim((string) ($row['customer_code'] ?? '')) !== '') {
                $recordError($row, $rowNo, 'Leave Customer Code blank for Rate Modifier Master.');
                continue;
            }
            if (!empty($row['_duplicate_blank_customer_row'])) {
                // The latest blank-customer row is the one that is imported;
                // do not emit the older duplicate into the result CSV.
                continue;
            }

            $hasImportValue = false;
            foreach ($row as $field => $fieldValue) {
                if ($field !== 'charge_name' && trim((string) $fieldValue) !== '') {
                    $hasImportValue = true;
                    break;
                }
            }

            // A charge name without any configured value is only a template
            // row and must not create a rate_modifier record.
            if (!$hasImportValue) {
                if (trim((string) ($row['charge_name'] ?? '')) !== '') {
                    $addReportRow($row, 'Skipped', 'No rate modifier data was provided, so this row was skipped.');
                }
                continue;
            }

            $rowCount++;

            $value = function ($field) use ($row) {
                $value = trim((string) ($row[$field] ?? ''));

                // Excel-text dates are exported with a leading apostrophe.
                // Remove it before validating/importing the date.
                if (in_array($field, ['effective_from', 'effective_to'], true)
                    && substr($value, 0, 1) === "'") {
                    $value = substr($value, 1);
                }

                if (in_array($field, ['effective_from', 'effective_to'], true)
                    && $value !== '') {
                    $normalizedDate = $this->_normalize_import_date($value);
                    if ($normalizedDate !== null) {
                        $value = $normalizedDate;
                    }
                }

                return $value;
            };

            $requiredFields = ['charge_name', 'billing_type', 'effective_from'];
            $missingFields = [];
            foreach ($requiredFields as $requiredField) {
                if ($value($requiredField) === '') {
                    $missingFields[] = $this->_import_field_label($requiredField);
                }
            }
            if (!empty($missingFields)) {
                $recordError(
                    $row,
                    $rowNo,
                    'Required value missing for: ' . implode(', ', $missingFields) . '.'
                );
                continue;
            }

            $chargeName = $value('charge_name');
            $charge = $this->db->where('name', $chargeName)
                            ->get('charge')
                            ->getRow();

            if (!$charge) {
                $recordError($row, $rowNo, "Charge name '{$chargeName}' was not found. Please select a valid active charge name.");
                continue;
            }

            $billingType = strtoupper($value('billing_type'));
            if (!in_array($billingType, ['SALE', 'PURCHASE', 'BOTH'], true)) {
                $recordError($row, $rowNo, "Billing Type '{$value('billing_type')}' is invalid. Allowed values: SALE, PURCHASE, or BOTH.");
                continue;
            }

            $rateModeText = strtoupper($value('rate_mode'));
            if ($rateModeText === '') {
                $recordError($row, $rowNo, 'Rate Mode is blank. Please select a valid rate mode.');
                continue;
            }
            if (!isset($rateModeMap[$rateModeText])) {
                $recordError(
                    $row,
                    $rowNo,
                    "Rate Mode '{$value('rate_mode')}' is invalid. Allowed values: "
                    . implode(', ', array_keys($rateModeMap)) . '.'
                );
                continue;
            }

            foreach ($numericFields as $field) {
                if ($value($field) !== '' && !is_numeric($value($field))) {
                    $recordError(
                        $row,
                        $rowNo,
                        $this->_import_field_label($field) . " has invalid value '{$value($field)}'. Please enter a number."
                    );
                    continue 2;
                }
            }

            $rangeFields = [
                'min_chargeable_weight' => 'max_chargeable_weight',
                'min_actual_weight' => 'max_actual_weight',
                'min_volume_weight' => 'max_volume_weight',
                'min_no_of_boxes' => 'max_no_of_boxes',
                'min_per_box_actual_weight' => 'max_per_box_actual_weight',
                'min_dimension' => 'max_dimension'
            ];
            foreach ($rangeFields as $minField => $maxField) {
                if ($value($minField) !== '' && $value($maxField) !== ''
                    && (float) $value($minField) > (float) $value($maxField)) {
                    $recordError(
                        $row,
                        $rowNo,
                        $this->_import_field_label($minField) . ' cannot be greater than '
                        . $this->_import_field_label($maxField) . '.'
                    );
                    continue 2;
                }
            }

            $statusText = strtoupper($value('status'));
            if (!in_array($statusText, ['ACTIVE', 'INACTIVE', '1', '0'], true)) {
                $recordError($row, $rowNo, "Status '{$value('status')}' is invalid. Allowed values: ACTIVE or INACTIVE.");
                continue;
            }
            $status = in_array($statusText, ['ACTIVE', '1'], true) ? 1 : 0;

            $effectiveFrom = $value('effective_from');
            $effectiveTo = $value('effective_to');
            if (!$this->_valid_date_dmy($effectiveFrom)) {
                $recordError($row, $rowNo, "Effective From '{$effectiveFrom}' is invalid. Use DD-MM-YYYY format, for example 16-12-2025.");
                continue;
            }

            if ($effectiveTo !== '' && !$this->_valid_date_dmy($effectiveTo)) {
                $recordError($row, $rowNo, "Effective To '{$effectiveTo}' is invalid. Use DD-MM-YYYY format, for example 31-12-2025.");
                continue;
            }

            if ($effectiveTo !== '' && $this->_convert_dmy_to_ymd($effectiveTo)
                < $this->_convert_dmy_to_ymd($effectiveFrom)) {
                $recordError($row, $rowNo, 'Effective To cannot be earlier than Effective From.');
                continue;
            }

            $booleanFields = [
                'min_dimension_per_pcs', 'max_dimension_per_pcs',
                'is_origin_oda', 'is_destination_oda', 'is_fuel_surcharge_applicable'
            ];
            $booleanValues = [];
            $booleanInputProvided = [];
            foreach ($booleanFields as $field) {
                if ($value($field) === '') {
                    $booleanValues[$field] = 0;
                    $booleanInputProvided[$field] = false;
                    continue;
                }

                $boolean = $this->_parse_import_boolean($value($field));
                if ($boolean === null) {
                    $recordError(
                        $row,
                        $rowNo,
                        $this->_import_field_label($field) . " has invalid value '{$value($field)}'. Use TRUE or FALSE."
                    );
                    continue 2;
                }
                $booleanValues[$field] = $boolean;
                $booleanInputProvided[$field] = true;
            }

            $customer_ids = $this->getIdsByCodes('registration', 'code', $value('customer_code'));
            $service_ids  = $this->getIdsByCodes('service', 'code', $value('service_code'));
            $vendor_ids   = $this->getIdsByCodes('vendor', 'code', $value('vendor_code'));
            
            if ($customer_ids === false) {
                $invalidCustomerCodes = $this->_get_invalid_codes(
                    'registration',
                    'code',
                    $value('customer_code')
                );
                $invalidCustomerText = !empty($invalidCustomerCodes)
                    ? implode(', ', $invalidCustomerCodes)
                    : $value('customer_code');
                $recordError($row, $rowNo, "Customer Code '{$invalidCustomerText}' was not found. Please check the customer code.");
                continue;
            }

            if ($service_ids === false) {
                $invalidServiceCodes = $this->_get_invalid_codes(
                    'service',
                    'code',
                    $value('service_code')
                );
                $invalidServiceText = !empty($invalidServiceCodes)
                    ? implode(', ', $invalidServiceCodes)
                    : $value('service_code');
                $recordError($row, $rowNo, "Service Code '{$invalidServiceText}' was not found. Please check the service code.");
                continue;
            }

            if ($vendor_ids === false) {
                $invalidVendorCodes = $this->_get_invalid_codes(
                    'vendor',
                    'code',
                    $value('vendor_code')
                );
                $invalidVendorText = !empty($invalidVendorCodes)
                    ? implode(', ', $invalidVendorCodes)
                    : $value('vendor_code');
                $recordError($row, $rowNo, "Vendor Code '{$invalidVendorText}' was not found. Please check the vendor code.");
                continue;
            }

            $customer_ids = $this->_normalize_id_list($customer_ids);
            $service_ids = $this->_normalize_id_list($service_ids);
            $vendor_ids = $this->_normalize_id_list($vendor_ids);


            $insertData = [
                'charge_id' => $charge->id,
                'billing_type' => $billingType,
                'fixed_amount' => $value('fixed_amount') !== '' ? $value('fixed_amount') : 0,
                'min_amount' => $value('min_amount') !== '' ? $value('min_amount') : 0,
                'percentage_on_freight' => $value('percentage_on_freight') !== '' ? $value('percentage_on_freight') : 0,
                'percentage_on_shipment_value' => $value('percentage_on_shipment_value') !== '' ? $value('percentage_on_shipment_value') : 0,
                'min_chargeable_weight' => $value('min_chargeable_weight') !== '' ? $value('min_chargeable_weight') : 0,
                'max_chargeable_weight' => $value('max_chargeable_weight') !== '' ? $value('max_chargeable_weight') : 0,
                'min_actual_weight' => $value('min_actual_weight') !== '' ? $value('min_actual_weight') : 0,
                'max_actual_weight' => $value('max_actual_weight') !== '' ? $value('max_actual_weight') : 0,
                'min_volume_weight' => $value('min_volume_weight') !== '' ? $value('min_volume_weight') : 0,
                'max_volume_weight' => $value('max_volume_weight') !== '' ? $value('max_volume_weight') : 0,
                'min_no_of_boxes' => $value('min_no_of_boxes') !== '' ? $value('min_no_of_boxes') : 0,
                'max_no_of_boxes' => $value('max_no_of_boxes') !== '' ? $value('max_no_of_boxes') : 0,
                'min_per_box_actual_weight' => $value('min_per_box_actual_weight') !== '' ? $value('min_per_box_actual_weight') : 0,
                'max_per_box_actual_weight' => $value('max_per_box_actual_weight') !== '' ? $value('max_per_box_actual_weight') : 0,
                'min_dimension' => $value('min_dimension') !== '' ? $value('min_dimension') : 0,
                'max_dimension' => $value('max_dimension') !== '' ? $value('max_dimension') : 0,
                'min_dimension_per_pcs' => $booleanValues['min_dimension_per_pcs'],
                'max_dimension_per_pcs' => $booleanValues['max_dimension_per_pcs'],
                'is_fuel_surcharge_applicable' => $booleanValues['is_fuel_surcharge_applicable'],
                'is_origin_oda' => $booleanValues['is_origin_oda'],
                'is_destination_oda' => $booleanValues['is_destination_oda'],
                'rate_mod' => $rateModeMap[$rateModeText],
                'customer_id' => $customer_ids,
                'service_id' => $service_ids,
                'vendor_id' => $vendor_ids,
                //'apply_on_order_creation' => (!empty($row['apply_on_oc']) && strtoupper($row['apply_on_oc']) == "TRUE") ? 1 : 0,
                'status' => $status,
                'effective_from' => $this->_convert_dmy_to_ymd($effectiveFrom),
                'effective_to' => $effectiveTo !== ''
                    ? $this->_convert_dmy_to_ymd($effectiveTo)
                    : null,
                'created_date' => date('Y-m-d H:i:s')
            ];

            // For an existing charge, update only values supplied in the CSV.
            // Blank optional cells must not reset previously saved values.
            $updateData = [
                'billing_type' => $billingType,
                'rate_mod' => $rateModeMap[$rateModeText],
                'status' => $status,
                'effective_from' => $this->_convert_dmy_to_ymd($effectiveFrom)
            ];

            $optionalFields = [
                'fixed_amount', 'min_amount', 'percentage_on_freight',
                'percentage_on_shipment_value', 'min_chargeable_weight',
                'max_chargeable_weight', 'min_actual_weight', 'max_actual_weight',
                'min_volume_weight', 'max_volume_weight', 'min_no_of_boxes',
                'max_no_of_boxes', 'min_per_box_actual_weight',
                'max_per_box_actual_weight', 'min_dimension', 'max_dimension'
            ];
            foreach ($optionalFields as $field) {
                if ($value($field) !== '') {
                    $updateData[$field] = $value($field);
                }
            }

            if ($effectiveTo !== '') {
                $updateData['effective_to'] = $this->_convert_dmy_to_ymd($effectiveTo);
            }

            if ($value('customer_code') !== '' || !empty($row['_customer_code_changed_by_dedup'])) {
                $updateData['customer_id'] = $customer_ids;
            }
            if ($value('service_code') !== '') {
                $updateData['service_id'] = $service_ids;
            }
            if ($value('vendor_code') !== '') {
                $updateData['vendor_id'] = $vendor_ids;
            }

            foreach ($booleanFields as $field) {
                if ($booleanInputProvided[$field]) {
                    $updateData[$field] = $booleanValues[$field];
                }
            }

            // Match an existing modifier when the charge has the same or an
            // overlapping customer code. Different customer groups can remain
            // separate rows with their own prices.
            $existingModifier = $this->_find_import_modifier($charge->id, $customer_ids);

            if ($existingModifier) {
                if ($this->supportmodel->update('rate_modifier', $updateData, $existingModifier->id)) {
                    $savedModifier = $this->supportmodel->find(
                        'rate_modifier',
                        $existingModifier->id
                    );
                    $removedDuplicates = $this->_remove_duplicate_customer_codes(
                        $charge->id,
                        $customer_ids,
                        $existingModifier->id
                    );
                    $removedBlankModifiers = $customer_ids === ''
                        ? $this->_remove_duplicate_blank_customer_modifiers(
                            $charge->id,
                            $existingModifier->id
                        )
                        : 0;
                    $removedDuplicateCount += $removedDuplicates;
                    $removedBlankModifierCount += $removedBlankModifiers;
                    $updateCount++;
                    $updateMessage = 'Existing record was updated successfully.';
                    if ($removedDuplicates > 0) {
                        $updateMessage .= " {$removedDuplicates} duplicate customer code(s) removed from older row(s).";
                    }
                    if ($removedBlankModifiers > 0) {
                        $updateMessage .= " {$removedBlankModifiers} duplicate blank-customer row(s) removed.";
                    }
                    $addReportRow(
                        $this->_build_import_report_values($row, $savedModifier, $header),
                        'Updated',
                        $updateMessage
                    );
                } else {
                    $recordError($row, $rowNo, 'Could not update the existing rate modifier record. Please try again.');
                }
            } else {
                $insertedModifierId = $this->supportmodel->insert('rate_modifier', $insertData);
                if ($insertedModifierId) {
                    $savedModifier = $this->supportmodel->find(
                        'rate_modifier',
                        $insertedModifierId
                    );
                    $removedDuplicates = $this->_remove_duplicate_customer_codes(
                        $charge->id,
                        $customer_ids,
                        $insertedModifierId
                    );
                    $removedBlankModifiers = $customer_ids === ''
                        ? $this->_remove_duplicate_blank_customer_modifiers(
                            $charge->id,
                            $insertedModifierId
                        )
                        : 0;
                    $removedDuplicateCount += $removedDuplicates;
                    $removedBlankModifierCount += $removedBlankModifiers;
                    $insertCount++;
                    $insertMessage = 'Rate modifier imported successfully.';
                    if ($removedDuplicates > 0) {
                        $insertMessage .= " {$removedDuplicates} duplicate customer code(s) removed from older row(s).";
                    }
                    if ($removedBlankModifiers > 0) {
                        $insertMessage .= " {$removedBlankModifiers} duplicate blank-customer row(s) removed.";
                    }
                    $addReportRow(
                        $this->_build_import_report_values($row, $savedModifier, $header),
                        'Success',
                        $insertMessage
                    );
                } else {
                    $recordError($row, $rowNo, 'Could not save this rate modifier. Please check the row and try again.');
                }
            }
        }

        $filename = ($this->master ? 'RateModifierMaster' : 'RateModifier') . '_Import_Result_' . date('Ymd_His') . '.csv';
        $folder = FCPATH . 'uploads/rate_modifier_report/';

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $filepath = $folder . $filename;
        $output = fopen($filepath, 'w');
        foreach (array_merge($reportRows, $skippedReportRows) as $reportRow) {
            fputcsv($output, $reportRow);
        }
        fclose($output);

        $fileurl = site_url($this->modifierRoute . '/download_import_report/' . $filename);

        if (!empty($errors)) {
            $duplicateMessage = $removedDuplicateCount > 0
                ? "<b>Duplicate customer codes removed from older rows:</b> {$removedDuplicateCount}<br>"
                : '';
            if ($removedBlankModifierCount > 0) {
                $duplicateMessage .= "<b>Duplicate blank-customer rows removed:</b> {$removedBlankModifierCount}<br>";
            }
            session()->setFlashdata(
                'error',
                "<b>Imported:</b> {$insertCount}<br><b>Updated:</b> {$updateCount}<br>"
                . $duplicateMessage . "<b>Errors:</b><br>" . implode('<br>', $errors)
            );
            session()->setFlashdata('error_class', 'alert-danger');
        } else {
            $duplicateMessage = $removedDuplicateCount > 0
                ? ", {$removedDuplicateCount} duplicate customer code(s) removed from older rows"
                : '';
            if ($removedBlankModifierCount > 0) {
                $duplicateMessage .= ", {$removedBlankModifierCount} duplicate blank-customer row(s) removed";
            }
            session()->setFlashdata(
                'error',
                "CSV Imported Successfully ({$insertCount} new, {$updateCount} updated rows{$duplicateMessage})"
            );
            session()->setFlashdata('error_class', 'alert-success');
        }

        echo "
        <script>
            window.location.href = '" . $fileurl . "';
            setTimeout(function() {
                window.location.href = '" . site_url($this->modifierRoute) . "';
            }, 2000);
        </script>
        ";

        return;
    }

    public function download_import_report($filename = '')
    {
        $filename = basename((string) $filename);
        if (!preg_match('/^' . ($this->master ? 'RateModifierMaster' : 'RateModifier') . '_Import_Result_[0-9]{8}_[0-9]{6}\.csv$/', $filename)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $filepath = FCPATH . 'uploads/rate_modifier_report/' . $filename;
        if (!is_file($filepath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }


        return $this->masterDownload($filepath, null);
    }

    private function _manual_number_value($post, $field)
    {
        $value = trim((string) ($post[$field] ?? ''));
        return $value === '' ? 0 : $value;
    }

    private function _normalize_manual_date($date)
    {
        $date = trim((string) $date);
        if ($date === '') {
            return null;
        }

        if (substr($date, 0, 1) === "'") {
            $date = substr($date, 1);
        }

        foreach (['Y-m-d', 'd-m-Y', 'd/m/Y', 'd.m.Y'] as $format) {
            $parsedDate = \DateTime::createFromFormat('!' . $format, $date);
            $dateErrors = \DateTime::getLastErrors();
            $hasDateErrors = is_array($dateErrors)
                && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0);

            if ($parsedDate && !$hasDateErrors && $parsedDate->format($format) === $date) {
                return $parsedDate->format('Y-m-d');
            }
        }

        return null;
    }

    private function _resolve_manual_ids($table, $values)
    {
        if (!is_array($values)) {
            $values = $values === '' || $values === null ? [] : [$values];
        }

        $values = array_values(array_filter(
            array_map('trim', $values),
            function ($value) {
                return $value !== '';
            }
        ));

        if (in_array('all', array_map('strtolower', $values), true)) {
            $rows = $this->db
                ->select('id')
                ->where('status', 1)
                ->get($table)
                ->getResultArray();
            return array_map('intval', array_column($rows, 'id'));
        }

        $ids = [];
        foreach ($values as $value) {
            if (!ctype_digit((string) $value) || (int) $value <= 0) {
                return false;
            }
            $ids[] = (int) $value;
        }

        $ids = array_values(array_unique($ids));
        if (empty($ids)) {
            return [];
        }

        $rows = $this->db
            ->select('id')
            ->where('status', 1)
            ->where_in('id', $ids)
            ->get($table)
            ->getResultArray();
        $foundIds = array_map('intval', array_column($rows, 'id'));

        if (count($foundIds) !== count($ids)) {
            return false;
        }

        sort($foundIds, SORT_NUMERIC);
        return $foundIds;
    }

    private function _normalize_id_list($ids)
    {
        if ($ids === false || $ids === null || trim((string) $ids) === '') {
            return '';
        }

        $idList = array_values(array_unique(array_filter(
            array_map('intval', explode(',', (string) $ids)),
            function ($id) {
                return $id > 0;
            }
        )));
        sort($idList, SORT_NUMERIC);

        return implode(',', $idList);
    }

    private function _build_import_report_values($sourceRow, $modifier, $header)
    {
        if (!$modifier) {
            return $sourceRow;
        }

        $rateModeMap = [
            1 => 'RATE PER PCS',
            2 => 'RATE PER KG',
            3 => 'RATE PER HALF KG',
            4 => 'RATE MIN PER BOX WEIGHT',
            5 => 'RATE PER UNIT TYPE',
            6 => 'RATE PER TOTAL AWB',
            7 => 'RATE PER TOTAL BAGS',
            8 => 'RATE MONTHLY TOTAL BAGS'
        ];

        $savedValues = [
            'billing_type' => $modifier->billing_type ?? '',
            'fixed_amount' => $modifier->fixed_amount ?? '',
            'min_amount' => $modifier->min_amount ?? '',
            'percentage_on_freight' => $modifier->percentage_on_freight ?? '',
            'percentage_on_shipment_value' => $modifier->percentage_on_shipment_value ?? '',
            'min_chargeable_weight' => $modifier->min_chargeable_weight ?? '',
            'max_chargeable_weight' => $modifier->max_chargeable_weight ?? '',
            'min_actual_weight' => $modifier->min_actual_weight ?? '',
            'max_actual_weight' => $modifier->max_actual_weight ?? '',
            'min_volume_weight' => $modifier->min_volume_weight ?? '',
            'max_volume_weight' => $modifier->max_volume_weight ?? '',
            'min_no_of_boxes' => $modifier->min_no_of_boxes ?? '',
            'max_no_of_boxes' => $modifier->max_no_of_boxes ?? '',
            'min_per_box_actual_weight' => $modifier->min_per_box_actual_weight ?? '',
            'max_per_box_actual_weight' => $modifier->max_per_box_actual_weight ?? '',
            'min_dimension' => $modifier->min_dimension ?? '',
            'max_dimension' => $modifier->max_dimension ?? '',
            'min_dimension_per_pcs' => ((int) ($modifier->min_dimension_per_pcs ?? 0) === 1) ? 'TRUE' : 'FALSE',
            'max_dimension_per_pcs' => ((int) ($modifier->max_dimension_per_pcs ?? 0) === 1) ? 'TRUE' : 'FALSE',
            'is_fuel_surcharge_applicable' => !empty($modifier->is_fuel_surcharge_applicable) ? 'Yes' : 'No',
            'is_origin_oda' => ((int) ($modifier->is_origin_oda ?? 0) === 1) ? 'TRUE' : 'FALSE',
            'is_destination_oda' => ((int) ($modifier->is_destination_oda ?? 0) === 1) ? 'TRUE' : 'FALSE',
            'effective_from' => $this->_format_export_date($modifier->effective_from ?? ''),
            'effective_to' => $this->_format_export_date($modifier->effective_to ?? ''),
            'rate_mode' => $rateModeMap[(int) ($modifier->rate_mod ?? 0)] ?? '',
            'customer_code' => $this->_getCodesByIds('registration', $modifier->customer_id ?? '', 'code'),
            'service_code' => $this->_getCodesByIds('service', $modifier->service_id ?? '', 'code'),
            'vendor_code' => $this->_getCodesByIds('vendor', $modifier->vendor_id ?? '', 'code'),
            'status' => ((int) ($modifier->status ?? 0) === 1) ? 'ACTIVE' : 'INACTIVE'
        ];

        $reportRow = [];
        foreach ($header as $field) {
            $reportRow[$field] = array_key_exists($field, $savedValues)
                ? $savedValues[$field]
                : ($sourceRow[$field] ?? '');
        }

        return $reportRow;
    }

    private function _find_import_modifier($chargeId, $customerIds)
    {
        $customerIds = $this->_normalize_id_list($customerIds);

        $modifiers = $this->db
            ->where('COALESCE(status,0) <> 2', null, false)
            ->where('charge_id', $chargeId)
            ->order_by('id', 'ASC')
            ->get('rate_modifier')
            ->getResult();

        // A blank customer code is a valid global/default modifier. Match it
        // explicitly before checking customer-specific rows. This keeps a
        // price change on an existing blank-customer row as an UPDATE rather
        // than creating another row for the same charge.
        if ($customerIds === '') {
            $blankModifier = $this->db
                ->where('COALESCE(status,0) <> 2', null, false)
            ->where('charge_id', $chargeId)
                ->group_start()
                    ->where('customer_id', '')
                    ->or_where('customer_id IS NULL', null, false)
                    ->or_where('customer_id', '0')
                ->group_end()
                ->order_by('id', 'ASC')
                ->get('rate_modifier')
                ->getRow();

            if ($blankModifier) {
                return $blankModifier;
            }

            // Also handle legacy rows stored as comma-separated zero values
            // (for example "0,0").
            foreach ($modifiers as $modifier) {
                if ($this->_normalize_id_list($modifier->customer_id ?? '') === '') {
                    return $modifier;
                }
            }

            return null;
        }

        $customerSet = array_flip(explode(',', $customerIds));

        // Prefer an exact customer group match.
        foreach ($modifiers as $modifier) {
            $modifierCustomerIds = $this->_normalize_id_list($modifier->customer_id ?? '');
            if ($modifierCustomerIds === $customerIds) {
                return $modifier;
            }
        }

        // If one customer was moved between rows, use the first row that
        // contains that customer and update it instead of inserting another.
        foreach ($modifiers as $modifier) {
            $modifierCustomerIds = $this->_normalize_id_list($modifier->customer_id ?? '');
            $modifierSet = $modifierCustomerIds === ''
                ? []
                : array_flip(explode(',', $modifierCustomerIds));

            if (!empty(array_intersect_key($customerSet, $modifierSet))) {
                return $modifier;
            }
        }

        return null;
    }

    private function _remove_duplicate_customer_codes($chargeId, $customerIds, $keepId)
    {
        $customerIds = $this->_normalize_id_list($customerIds);
        if ($customerIds === '') {
            return 0;
        }

        $customerSet = array_flip(explode(',', $customerIds));
        $removedCount = 0;

        $modifiers = $this->db
            ->where('COALESCE(status,0) <> 2', null, false)
            ->where('charge_id', $chargeId)
            ->where('id !=', $keepId)
            ->get('rate_modifier')
            ->getResult();

        foreach ($modifiers as $modifier) {
            $modifierCustomerIds = $this->_normalize_id_list($modifier->customer_id ?? '');
            if ($modifierCustomerIds === '') {
                continue;
            }

            $modifierSet = array_flip(explode(',', $modifierCustomerIds));
            $duplicateIds = array_keys(array_intersect_key($customerSet, $modifierSet));
            if (empty($duplicateIds)) {
                continue;
            }

            $remainingIds = array_values(array_diff(
                explode(',', $modifierCustomerIds),
                $duplicateIds
            ));
            $remainingIds = $this->_normalize_id_list(implode(',', $remainingIds));

            if ($this->supportmodel->update(
                'rate_modifier',
                ['customer_id' => $remainingIds],
                $modifier->id
            )) {
                $removedCount += count($duplicateIds);
            }
        }

        return $removedCount;
    }

    private function _remove_duplicate_blank_customer_modifiers($chargeId, $keepId)
    {
        $removedCount = 0;
        $modifiers = $this->db
            ->where('COALESCE(status,0) <> 2', null, false)
            ->where('charge_id', $chargeId)
            ->where('id !=', $keepId)
            ->get('rate_modifier')
            ->getResult();

        foreach ($modifiers as $modifier) {
            if ($this->_normalize_id_list($modifier->customer_id ?? '') !== '') {
                continue;
            }

            if ($this->supportmodel->update('rate_modifier', ['status' => 2], $modifier->id)) {
                $removedCount++;
            }
        }

        return $removedCount;
    }

    private function _deduplicate_import_customer_codes($csvData)
    {
        $customerOwners = [];

        foreach ($csvData as $rowIndex => &$csvRow) {
            $row = &$csvRow['values'];
            $chargeKey = strtoupper(trim((string) ($row['charge_name'] ?? '')));
            if ($chargeKey === '' || !isset($row['customer_code'])) {
                unset($row);
                continue;
            }

            $codes = array_values(array_unique(array_filter(
                array_map('trim', explode(',', (string) $row['customer_code'])),
                function ($code) {
                    return $code !== '';
                }
            )));

            $remainingCodes = [];
            foreach ($codes as $code) {
                $customerKey = $chargeKey . '|' . strtoupper($code);
                if (isset($customerOwners[$customerKey])) {
                    $previousRowIndex = $customerOwners[$customerKey];
                    $previousRow = &$csvData[$previousRowIndex]['values'];
                    $previousCodes = array_values(array_filter(
                        array_map('trim', explode(',', (string) ($previousRow['customer_code'] ?? ''))),
                        function ($previousCode) use ($code) {
                            return strtoupper($previousCode) !== strtoupper($code)
                                && $previousCode !== '';
                        }
                    ));
                    $previousRow['customer_code'] = implode(',', $previousCodes);
                    $previousRow['_customer_code_changed_by_dedup'] = true;
                    unset($previousRow);
                }

                $customerOwners[$customerKey] = $rowIndex;
                $remainingCodes[] = $code;
            }

            $row['customer_code'] = implode(',', $remainingCodes);
            unset($row);
        }
        unset($csvRow);

        return $csvData;
    }

    private function _deduplicate_import_blank_customer_rows($csvData)
    {
        $blankCustomerOwners = [];

        foreach ($csvData as $rowIndex => &$csvRow) {
            $row = &$csvRow['values'];
            $chargeKey = strtoupper(trim((string) ($row['charge_name'] ?? '')));
            $customerCode = trim((string) ($row['customer_code'] ?? ''));

            if ($chargeKey === '' || !array_key_exists('customer_code', $row) || $customerCode !== '') {
                unset($row);
                continue;
            }

            if (isset($blankCustomerOwners[$chargeKey])) {
                $previousRowIndex = $blankCustomerOwners[$chargeKey];
                $csvData[$previousRowIndex]['values']['_duplicate_blank_customer_row'] = true;
            }

            // Keep the last blank-customer row for this charge so the latest
            // fixed/min amount is used for the single default record.
            $blankCustomerOwners[$chargeKey] = $rowIndex;
            unset($row);
        }
        unset($csvRow);

        return $csvData;
    }

    private function _get_invalid_codes($table, $codeField, $codes)
    {
        $codeList = array_values(array_unique(array_filter(
            array_map('trim', explode(',', (string) $codes)),
            function ($code) {
                return $code !== '';
            }
        )));

        if (empty($codeList)) {
            return [];
        }

        $rows = $this->db
            ->select($codeField)
            ->where_in($codeField, $codeList)
            ->get($table)
            ->getResultArray();

        $foundCodes = [];
        foreach ($rows as $row) {
            $foundCodes[strtoupper(trim((string) ($row[$codeField] ?? '')))] = true;
        }

        return array_values(array_filter($codeList, function ($code) use ($foundCodes) {
            return !isset($foundCodes[strtoupper($code)]);
        }));
    }

    private function _normalize_import_date($date)
    {
        $date = trim((string) $date);
        if ($date === '') {
            return '';
        }

        foreach (['d-m-Y', 'd/m/Y', 'd.m.Y', 'd-m-y', 'd/m/y', 'd.m.y'] as $format) {
            $parsedDate = \DateTime::createFromFormat($format, $date);
            $dateErrors = \DateTime::getLastErrors();
            $hasDateErrors = is_array($dateErrors)
                && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0);

            if ($parsedDate && !$hasDateErrors && $parsedDate->format($format) === $date) {
                return $parsedDate->format('d-m-Y');
            }
        }

        // Excel may export a date as its serial number.
        if (ctype_digit($date) && strlen($date) >= 5) {
            $serial = (int) $date;
            if ($serial > 0) {
                $parsedDate = (new \DateTime('1899-12-30'))->modify("+{$serial} days");
                return $parsedDate->format('d-m-Y');
            }
        }

        return null;
    }

    private function _import_field_label($field)
    {
        $labels = [
            'charge_name' => 'Charge Name',
            'billing_type' => 'Billing Type',
            'fixed_amount' => 'Fixed Amount',
            'min_amount' => 'Minimum Amount',
            'percentage_on_freight' => 'Percentage on Freight',
            'percentage_on_shipment_value' => 'Percentage on Shipment Value',
            'min_chargeable_weight' => 'Minimum Chargeable Weight',
            'max_chargeable_weight' => 'Maximum Chargeable Weight',
            'min_actual_weight' => 'Minimum Actual Weight',
            'max_actual_weight' => 'Maximum Actual Weight',
            'min_volume_weight' => 'Minimum Volume Weight',
            'max_volume_weight' => 'Maximum Volume Weight',
            'min_no_of_boxes' => 'Minimum Number of Boxes',
            'max_no_of_boxes' => 'Maximum Number of Boxes',
            'min_per_box_actual_weight' => 'Minimum Per-Box Actual Weight',
            'max_per_box_actual_weight' => 'Maximum Per-Box Actual Weight',
            'min_dimension' => 'Minimum Dimension',
            'max_dimension' => 'Maximum Dimension',
            'min_dimension_per_pcs' => 'Minimum Dimension Per Piece',
            'max_dimension_per_pcs' => 'Maximum Dimension Per Piece',
            'is_fuel_surcharge_applicable' => 'Is Fuel Surcharge Applicable',
            'is_origin_oda' => 'Origin ODA',
            'is_destination_oda' => 'Destination ODA',
            'effective_from' => 'Effective From',
            'effective_to' => 'Effective To',
            'rate_mode' => 'Rate Mode',
            'customer_code' => 'Customer Code',
            'service_code' => 'Service Code',
            'vendor_code' => 'Vendor Code',
            'status' => 'Status'
        ];

        return $labels[$field] ?? ucwords(str_replace('_', ' ', $field));
    }


    private function _valid_date_dmy($date)
    {
        $d = \DateTime::createFromFormat('d-m-Y', $date);
        return $d && $d->format('d-m-Y') === $date;
    }

    private function _convert_dmy_to_ymd($date)
    {
        return \DateTime::createFromFormat('d-m-Y', $date)->format('Y-m-d');
    }

    private function _format_export_date($date)
    {
        $date = trim((string) $date);
        if ($date === '' || substr($date, 0, 10) === '0000-00-00') {
            return '';
        }

        $datePart = substr($date, 0, 10);
        $parsedDate = \DateTime::createFromFormat('Y-m-d', $datePart);
        if ($parsedDate && $parsedDate->format('Y-m-d') === $datePart) {
            return "'" . $parsedDate->format('d-m-Y');
        }

        $parsedDate = \DateTime::createFromFormat('d-m-Y', $datePart);
        return ($parsedDate && $parsedDate->format('d-m-Y') === $datePart)
            ? "'" . $parsedDate->format('d-m-Y')
            : '';
    }

    private function _parse_import_boolean($value)
    {
        $value = strtoupper(trim((string) $value));

        if ($value === '' || in_array($value, ['FALSE', '0', 'NO'], true)) {
            return 0;
        }

        if (in_array($value, ['TRUE', '1', 'YES'], true)) {
            return 1;
        }

        return null;
    }

    public function export_sample_rate(){

        $file_path = FCPATH . 'assets/sample-rate-modifier.csv';
        if (!file_exists($file_path)) {
            session()->setFlashdata('error', 'Some thing went wrong. Please try again.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect($this->modifierRoute);
        }

        $template_handle = fopen($file_path, 'rb');
        $headers = $template_handle ? fgetcsv($template_handle) : false;
        if ($template_handle) {
            fclose($template_handle);
        }

        if (!$headers) {
            session()->setFlashdata('error', 'Some thing went wrong. Please try again.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect($this->modifierRoute);
        }

        // Include every active charge. Only a matching rate_modifier row
        // supplies values; otherwise the data columns remain blank.
        $charge_rows = $this->db
            ->select('c.name AS charge_name, rm.*')
            ->from('charge c')
            ->join('rate_modifier rm', 'rm.charge_id = c.id AND COALESCE(rm.status,0) <> 2' . ($this->master ? " AND COALESCE(rm.customer_id, '') REGEXP '^[0,[:space:]]*$'" : ''), 'left', false)
            ->where('c.status', 1)
            // Keep charges without modifier data (or without a name) at the end.
            ->order_by(
                "CASE WHEN TRIM(COALESCE(c.name, '')) = '' OR rm.id IS NULL THEN 1 ELSE 0 END",
                'ASC',
                false
            )
            ->order_by('c.id', 'ASC')
            ->order_by('rm.id', 'ASC')
            ->get()
            ->getResult();

        $output = fopen('php://temp', 'r+');
        fputcsv($output, $headers);

        $rateModeMap = [
            1 => 'RATE PER PCS',
            2 => 'RATE PER KG',
            3 => 'RATE PER HALF KG',
            4 => 'RATE MIN PER BOX WEIGHT',
            5 => 'RATE PER UNIT TYPE',
            6 => 'RATE PER TOTAL AWB',
            7 => 'RATE PER TOTAL BAGS',
            8 => 'RATE MONTHLY TOTAL BAGS'
        ];

        foreach ($charge_rows as $row) {
            $hasModifier = !empty($row->id);
            $modifierValue = function ($field) use ($row, $hasModifier) {
                return $hasModifier ? ($row->{$field} ?? '') : '';
            };

            fputcsv($output, [
                $row->charge_name ?? '',
                $modifierValue('billing_type'),
                $modifierValue('fixed_amount'),
                $modifierValue('min_amount'),
                $modifierValue('percentage_on_freight'),
                $modifierValue('percentage_on_shipment_value'),
                $modifierValue('min_chargeable_weight'),
                $modifierValue('max_chargeable_weight'),
                $modifierValue('min_actual_weight'),
                $modifierValue('max_actual_weight'),
                $modifierValue('min_volume_weight'),
                $modifierValue('max_volume_weight'),
                $modifierValue('min_no_of_boxes'),
                $modifierValue('max_no_of_boxes'),
                $modifierValue('min_per_box_actual_weight'),
                $modifierValue('max_per_box_actual_weight'),
                $modifierValue('min_dimension'),
                $modifierValue('max_dimension'),
                $hasModifier ? (((int) $row->min_dimension_per_pcs === 1) ? 'TRUE' : 'FALSE') : '',
                $hasModifier ? (((int) $row->max_dimension_per_pcs === 1) ? 'TRUE' : 'FALSE') : '',
                $hasModifier ? (((int) $row->is_origin_oda === 1) ? 'TRUE' : 'FALSE') : '',
                $hasModifier ? (((int) $row->is_destination_oda === 1) ? 'TRUE' : 'FALSE') : '',
                $hasModifier ? ($row->is_fuel_surcharge_applicable ? 'Yes' : 'No') : '',
                $this->_format_export_date($modifierValue('effective_from')),
                $this->_format_export_date($modifierValue('effective_to')),
                $hasModifier ? ($rateModeMap[(int) $row->rate_mod] ?? '') : '',
                $hasModifier ? $this->_getCodesByIds('registration', $row->customer_id, 'code') : '',
                $hasModifier ? $this->_getCodesByIds('service', $row->service_id, 'code') : '',
                $hasModifier ? $this->_getCodesByIds('vendor', $row->vendor_id, 'code') : '',
                $hasModifier ? (((int) $row->status === 1) ? 'ACTIVE' : 'INACTIVE') : ''
            ]);
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $this->masterDownload('sample-rate-modifier.csv', $csv);
    }

    private function getIdsByCodes($table, $codeField, $codes)
    { 
        if (empty($codes)) {
            return '';
        }
        $codeArr = array_values(array_filter(array_map('trim', explode(',', $codes)), function ($code) {
            return $code !== '';
        }));
        if (empty($codeArr)) {
            return '';
        }

        $rows = $this->db ->select('id') ->where_in($codeField, $codeArr) ->get($table) ->getResult();
        if (count($rows) !== count(array_unique($codeArr))) {
            return false;
        }
        return implode(',', array_column($rows, 'id'));
    }

    private function _getCodesByIds($table, $ids, $codeField)
    {
        if (empty($ids)) {
            return '';
        }

        $idList = array_values(array_filter(array_map('trim', explode(',', $ids))));
        if (empty($idList)) {
            return '';
        }

        $rows = $this->db
            ->select($codeField)
            ->where_in('id', $idList)
            ->get($table)
            ->getResultArray();

        return implode(',', array_column($rows, $codeField));
    }


    public function export_all()
    {
        if ($this->master) {
            if (! $this->hasMasterPermission()) {
                return $this->response->setStatusCode(403)->setBody('Access denied');
            }
            $this->db->where("COALESCE(rm.customer_id, '') REGEXP '^[0,[:space:]]*$'", null, false);
        }
        if (! $this->master) {
            $this->db->where("rm.customer_id REGEXP '(^|,)[[:space:]]*0*[1-9][0-9]*[[:space:]]*(,|$)'", null, false);
        }
        $this->db->select('rm.*,c.name AS charge_name');
        $this->db->from('rate_modifier rm');
        $this->db->where('COALESCE(rm.status,0) <> 2', null, false);
        $this->db->join('charge c', 'c.id = rm.charge_id', 'left');
        $this->db->order_by('rm.id', 'DESC');

        $data = $this->db->get()->getResult();

        $filename = 'RateModifier_' . date('Ymd_His') . '.csv';

        $output = fopen('php://temp', 'w+');

        /* ================= CSV HEADER ================= */

        fputcsv($output, [
            '#',
            'charge_name',
            'billing_type',
            'fixed_amount',
            'min_amount',
            'percentage_on_freight',
            'percentage_on_shipment_value',
            'min_chargeable_weight',
            'max_chargeable_weight',
            'min_actual_weight',
            'max_actual_weight',
            'min_volume_weight',
            'max_volume_weight',
            'min_no_of_boxes',
            'max_no_of_boxes',
            'min_per_box_actual_weight',
            'max_per_box_actual_weight',
            'min_dimension',
            'max_dimension',
            'is_origin_oda',
            'is_destination_oda',
            'is_fuel_surcharge_applicable',
            'min_dimension_per_pcs',
            'max_dimension_per_pcs',
            'customer_code',
            'service_code',
            'vendor_code',
            'effective_from',
            'effective_to',
            'rate_mode',
            'status'
        ]);

        /* ================= RATE MODE MAP ================= */

        $rateModeMap = [
            1 => 'RATE PER PCS',
            2 => 'RATE PER KG',
            3 => 'RATE PER HALF KG',
            4 => 'RATE MIN PER BOX WEIGHT',
            5 => 'RATE PER UNIT TYPE',
            6 => 'RATE PER TOTAL AWB',
            7 => 'RATE PER TOTAL BAGS',
            8 => 'RATE MONTHLY TOTAL BAGS'
        ];

        /* ================= DATA ROWS ================= */

        $i = 1;
        foreach ($data as $row) {
            if($row->effective_to == '0000-00-00' || $row->effective_to == ''){
                $row->effective_to = '';
            }
            $customer_codes = '';
            if (!empty($row->customer_id)) {
                $customers = $this->db ->select('code') ->where_in('id', explode(',', $row->customer_id))->get('registration')->getResultArray();
                $customer_codes = implode(',', array_column($customers, 'code'));
            }
            $service_codes = '';
            if (!empty($row->service_id)) {
                $services = $this->db ->select('code') ->where_in('id', explode(',', $row->service_id))->get('service')->getResultArray();
                $service_codes = implode(',', array_column($services, 'code'));
            }
            $vendor_codes = '';
            if (!empty($row->vendor_id)) {
                $vendors = $this->db ->select('code') ->where_in('id', explode(',', $row->vendor_id))->get('vendor')->getResultArray();
                $vendor_codes = implode(',', array_column($vendors, 'code'));
            }
            fputcsv($output, [
                $i++,
                $row->charge_name ?? '',
                $row->billing_type ?? '',
                $row->fixed_amount ?? '',
                $row->min_amount ?? '',
                $row->percentage_on_freight ?? '',
                $row->percentage_on_shipment_value ?? '',
                $row->min_chargeable_weight ?? '',
                $row->max_chargeable_weight ?? '',
                $row->min_actual_weight ?? '',
                $row->max_actual_weight ?? '',
                $row->min_volume_weight ?? '',
                $row->max_volume_weight ?? '',
                $row->min_no_of_boxes ?? '',
                $row->max_no_of_boxes ?? '',
                $row->min_per_box_actual_weight ?? '',
                $row->max_per_box_actual_weight ?? '',
                $row->min_dimension ?? '',
                $row->max_dimension ?? '',
                ($row->is_origin_oda == 1) ? "TRUE" : "FALSE",
                ($row->is_destination_oda == 1) ? "TRUE" : "FALSE",
                $row->is_fuel_surcharge_applicable ? "Yes" : "No",
                ($row->min_dimension_per_pcs  == 1)  ? "TRUE" : "FALSE",
                ($row->max_dimension_per_pcs  == 1)  ? "TRUE" : "FALSE",
                $customer_codes,
                $service_codes,
                $vendor_codes,
                !empty($row->effective_from)
                    ? "'" . date('d-m-Y', strtotime($row->effective_from))
                    : '',
                !empty($row->effective_to)
                    ? "'" . date('d-m-Y', strtotime($row->effective_to))
                    : '',
                $rateModeMap[$row->rate_mod] ?? '',
                ($row->status == 1 ? 'Active' : 'Inactive')
            ]);
        }

        return $this->masterCsvResponse($output, $filename);
    }
}
