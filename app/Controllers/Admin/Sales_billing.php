<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/admin/Secure.php';

class Sales_billing extends Secure
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $config = [];
        $config['base_url'] = base_url('admin/sales_billing/index');
        $config['total_rows'] = $this->supportmodel->getRows('order_waybills');
        $config['per_page'] = 20;
        $config['uri_segment'] = 4;
        $this->pagination->initialize($config);

        $page = (int) $this->uri->segment(4);
        $orders = $this->supportmodel->show_limit(
            'order_waybills',
            $config['per_page'],
            $page,
            'DESC'
        );

        foreach ($orders as $order) {
            $order->customer = $this->supportmodel->find_col(
                'registration',
                'company,username,first,last',
                $order->login_id
            );
            $order->service = !empty($order->service_id)
                ? $this->supportmodel->find_col('service', 'name', $order->service_id)
                : NULL;
            $order->pickup_detail = !empty($order->pickup)
                ? $this->supportmodel->find_col('pickup', 'nickname,city,state', $order->pickup)
                : NULL;
            $order->consignee_detail = !empty($order->customer_id)
                ? $this->supportmodel->find_col('address', 'name,city,state', $order->customer_id)
                : NULL;
        }

        $this->load->view('admin/header', ['page_title' => 'Sales Billing']);
        $this->load->view('admin/sales_billing', [
            'orders' => $orders,
            'count' => $page,
            'links' => $this->pagination->create_links()
        ]);
        $this->load->view('admin/footer');
    }

    public function edit($id = NULL)
    {
        $id = (int) $id;
        if ($id <= 0) {
            $this->session->set_flashdata('error', 'Invalid Sales Billing record.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/sales_billing');
        }

        $order = $this->supportmodel->find('order_waybills', $id);
        if (empty($order)) {
            $this->session->set_flashdata('error', 'Sales Billing record not found.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/sales_billing');
        }

        $order->customer = $this->supportmodel->find_col(
            'registration',
            'company,username,first,last',
            $order->login_id
        );
        $order->service = !empty($order->service_id)
            ? $this->supportmodel->find_col('service', 'name', $order->service_id)
            : NULL;
        $order->pickup_detail = !empty($order->pickup)
            ? $this->supportmodel->find_col('pickup', 'nickname,city,state,pincode', $order->pickup)
            : NULL;
        $order->consignee_detail = !empty($order->customer_id)
            ? $this->supportmodel->find_col('address', 'name,city,state,pincode', $order->customer_id)
            : NULL;

        $this->ensureExtraChargeTable();
        $services = $this->supportmodel->select_rows('service', 'id,name', 'ASC');
        $chargeMaster = $this->supportmodel->select_rows('charge', 'id,name', 'ASC', ['status' => 1]);
        $extraCharges = $this->getExtraCharges($id);
        $this->applyRateModifierCharges($order);

        $this->load->view('admin/header', ['page_title' => 'Edit Sales Billing']);
        $this->load->view('admin/edit_sales_billing', [
            'order' => $order,
            'services' => $services,
            'charge_master' => $chargeMaster,
            'extra_charges' => $extraCharges
        ]);
        $this->load->view('admin/footer');
    }

    public function update($id = NULL)
    {
        $id = (int) $id;
        $order = $id > 0 ? $this->supportmodel->find('order_waybills', $id) : NULL;
        if (empty($order)) {
            $this->session->set_flashdata('error', 'Sales Billing record not found.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/sales_billing');
        }

        // Shipment details are read-only on this screen.
        $post = [
            'inv' => $this->input->post('inv', TRUE),
            'rate' => $this->cleanAmount('rate', $order->rate),
            'cweight' => $this->cleanAmount('cweight', $order->cweight),
            'freight' => $this->cleanAmount('freight', $order->freight),
            'fsc' => $this->cleanAmount('fsc', $order->fsc),
            'rov' => $this->cleanAmount('rov', $order->rov),
            'docket' => $this->cleanAmount('docket', $order->docket),
            'cod' => $this->cleanAmount('cod', $order->cod),
            'oda' => $this->cleanAmount('oda', $order->oda),
            'handling' => $this->cleanAmount('handling', $order->handling),
            'fm' => $this->cleanAmount('fm', $order->fm),
            'abc' => $this->cleanAmount('abc', $order->abc),
            'green' => $this->cleanAmount('green', $order->green),
            'lm' => $this->cleanAmount('lm', $order->lm),
            'discount' => $this->cleanAmount('discount', $order->discount),
            'gst' => $this->cleanAmount('gst', $order->gst),
            'lastpay' => $this->cleanAmount('lastpay', $order->lastpay),
            'total' => $this->cleanAmount('total', $order->total),
            'amount' => $this->cleanAmount('amount', $order->amount),
            'profit' => $this->cleanAmount('profit', $order->profit)
        ];

        if ($this->supportmodel->update('order_waybills', $post, $id)) {
            $this->saveExtraCharges($id);
            $this->session->set_flashdata('error', 'Sales Billing successfully updated.');
            $this->session->set_flashdata('error_class', 'alert-success');
            return redirect('admin/sales_billing');
        }

        $this->session->set_flashdata('error', 'Failed to update Sales Billing.');
        $this->session->set_flashdata('error_class', 'alert-danger');
        return redirect("admin/sales_billing/edit/{$id}");
    }

    private function cleanAmount($field, $default = 0)
    {
        $value = $this->input->post($field, TRUE);
        if ($value === NULL) {
            return $default;
        }

        if ($value === '') {
            return 0;
        }

        return str_replace(',', '', $value);
    }

    private function cleanRawAmount($value)
    {
        if ($value === NULL || $value === '') {
            return 0;
        }

        return str_replace(',', '', $value);
    }

    private function applyRateModifierCharges($order)
    {
        if (empty($order->rate_modifier_charges)) {
            return;
        }

        $charges = json_decode($order->rate_modifier_charges, TRUE);
        if (!is_array($charges)) {
            return;
        }

        $fieldTotals = [];
        foreach ($charges as $key => $charge) {
            $chargeName = is_string($key) ? $key : '';
            $amount = 0;

            if (is_array($charge)) {
                $chargeName = !empty($charge['charge_name'])
                    ? $charge['charge_name']
                    : (!empty($charge['name']) ? $charge['name'] : $chargeName);
                $amount = isset($charge['amount']) ? $charge['amount'] : 0;
            } else {
                $amount = $charge;
            }

            $field = $this->rateModifierChargeField($chargeName);
            if ($field === '') {
                continue;
            }

            if (!isset($fieldTotals[$field])) {
                $fieldTotals[$field] = 0;
            }
            $fieldTotals[$field] += (float) str_replace(',', '', $amount);
        }

        foreach ($fieldTotals as $field => $amount) {
            $current = isset($order->$field) ? (float) str_replace(',', '', $order->$field) : 0;
            if ($current == 0 && $amount > 0) {
                $order->$field = round($amount, 2);
            }
        }
    }

    private function rateModifierChargeField($chargeName)
    {
        $name = strtoupper(trim($chargeName));

        if (strpos($name, 'AWB FEE') !== FALSE || strpos($name, 'DOCKET') !== FALSE) {
            return 'docket';
        }

        if ($name === 'COD' || strpos($name, 'COD ') !== FALSE || strpos($name, 'COD CHARGE') !== FALSE) {
            return 'cod';
        }

        if ($name === 'ODA' || strpos($name, 'REMOTE AREA') !== FALSE) {
            return 'oda';
        }

        if (strpos($name, 'FOV') !== FALSE) {
            return 'rov';
        }

        if (strpos($name, 'GREEN') !== FALSE) {
            return 'green';
        }

        if (strpos($name, 'HANDLING') !== FALSE) {
            return 'handling';
        }

        if (strpos($name, 'APPOINTMENT') !== FALSE) {
            return 'abc';
        }

        return '';
    }

    private function ensureExtraChargeTable()
    {
        if ($this->db->table_exists('sales_billing_extra_charges')) {
            return;
        }

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `sales_billing_extra_charges` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `order_waybill_id` int(11) NOT NULL,
                `charge_id` int(11) DEFAULT NULL,
                `charge_name` varchar(100) NOT NULL,
                `amount` varchar(20) NOT NULL DEFAULT '0',
                `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `updated_at` datetime DEFAULT NULL,
                PRIMARY KEY (`id`),
                KEY `order_waybill_id` (`order_waybill_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8
        ");
    }

    private function getExtraCharges($orderId)
    {
        $this->ensureExtraChargeTable();

        return $this->db
            ->where('order_waybill_id', (int) $orderId)
            ->order_by('id', 'ASC')
            ->get('sales_billing_extra_charges')
            ->result();
    }

    private function saveExtraCharges($orderId)
    {
        $this->ensureExtraChargeTable();

        $chargeIds = $this->input->post('extra_charge_id', TRUE);
        $chargeNames = $this->input->post('extra_charge_name', TRUE);
        $amounts = $this->input->post('extra_charge_amount', TRUE);

        $this->db
            ->where('order_waybill_id', (int) $orderId)
            ->delete('sales_billing_extra_charges');

        if (empty($chargeNames) || !is_array($chargeNames)) {
            return;
        }

        foreach ($chargeNames as $index => $chargeName) {
            $chargeName = trim($chargeName);
            if ($chargeName === '') {
                continue;
            }

            $this->db->insert('sales_billing_extra_charges', [
                'order_waybill_id' => (int) $orderId,
                'charge_id' => isset($chargeIds[$index]) && $chargeIds[$index] !== '' ? (int) $chargeIds[$index] : NULL,
                'charge_name' => $chargeName,
                'amount' => $this->cleanRawAmount(isset($amounts[$index]) ? $amounts[$index] : 0),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
    }
}
