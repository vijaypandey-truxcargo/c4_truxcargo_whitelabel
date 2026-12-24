<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'controllers/admin/Secure.php';

class Weight_correction extends Secure
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index($count = 0)
    {
        // Temporarily disabled: Weight Correction permission check.
        // if (!$this->hasWeightCorrectionPermission()) {
        //     return redirect('admin/login/dashboard');
        // }

        $awb = trim((string) $this->input->get('awb', TRUE));
        $applySearch = function () use ($awb) {
            $this->db->where('ow.awb_status', 'Manifested');
            if ($awb !== '') {
                $this->db->like('ow.lrnum', $awb);
            }
        };
        $this->db->from('order_waybills AS ow');
        $applySearch();
        $total = $this->db->count_all_results();

        $config = [];
        $config['base_url'] = site_url('admin/weight_correction/index');
        $config['total_rows'] = $total;
        $config['per_page'] = 20;
        $config['uri_segment'] = 4;
        $config['reuse_query_string'] = TRUE;
        $this->pagination->initialize($config);

        $page = is_numeric($count) ? max(0, (int) $count) : 0;
        $this->db->select('ow.id, ow.lrnum AS lr_no, ow.qty AS total_pkgs, ow.count AS qty,
            COALESCE(NULLIF(TRIM(ow.length), ""), wc.ndiml) AS ndiml,
            COALESCE(NULLIF(TRIM(ow.width), ""), wc.ndimb) AS ndimb,
            COALESCE(NULLIF(TRIM(ow.height), ""), wc.ndimh) AS ndimh,
            COALESCE(NULLIF(TRIM(ow.origin_pincode), ""), NULLIF(TRIM(wc.oripin), ""), p.pincode) AS oripin,
            a.pincode AS topin, ow.n_value AS inv_val', FALSE);
        $this->db->from('order_waybills AS ow');
        $this->db->join('address AS a', 'a.id = ow.customer_id', 'left');
        $this->db->join('pickup AS p', 'p.id = ow.pickup', 'left');
        $this->db->join('weight_correction AS wc', 'wc.id = (SELECT MAX(wc_latest.id) FROM weight_correction AS wc_latest WHERE wc_latest.lr_no = ow.lrnum)', 'left', FALSE);
        $applySearch();
        $rows = $this->db->order_by('ow.id', 'DESC')->limit($config['per_page'], $page)->get()->result();
        $this->load->view('admin/header', ['page_title' => 'Weight Correction']);
        $this->load->view('admin/weight_correction', [
            'rows' => $rows,
            'awb' => $awb,
            'count' => $count,
            'total' => $config['total_rows'],
            'links' => $this->pagination->create_links()
        ]);
        $this->load->view('admin/footer');
    }

    public function export_sample()
    {
        // Temporarily disabled: Weight Correction permission check.
        // if (!$this->hasWeightCorrectionPermission()) {
        //     return redirect('admin/login/dashboard');
        // }

        $this->load->helper('download');
        $filePath = FCPATH . 'assets/sample-weight-sheet.csv';

        if (!file_exists($filePath)) {
            $this->session->set_flashdata('error', 'Sample weight sheet not found.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/weight_correction');
        }

        force_download($filePath, NULL);
    }

    public function export_all()
    {
        // Temporarily disabled: Weight Correction permission check.
        // if (!$this->hasWeightCorrectionPermission()) {
        //     return redirect('admin/login/dashboard');
        // }

        $rows = $this->supportmodel->show('weight_correction', 'DESC');
        $filename = 'Weight_Correction_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['LR No', 'Total PKGS', 'Qty', 'NDIML', 'NDIMB', 'NDIMH', 'ORIPIN', 'TOPIN', 'INV VAL']);

        foreach ($rows as $row) {
            fputcsv($output, [
                $row->lr_no,
                $row->total_pkgs,
                $row->qty,
                $row->ndiml,
                $row->ndimb,
                $row->ndimh,
                $row->oripin,
                $row->topin,
                $row->inv_val
            ]);
        }

        fclose($output);
        exit;
    }

    public function import()
    {
        // Temporarily disabled: Weight Correction permission check.
        // if (!$this->hasWeightCorrectionPermission()) {
        //     return redirect('admin/login/dashboard');
        // }

        if (strtolower($this->input->method()) !== 'post' || !$this->input->post('importSubmit')) {
            return redirect('admin/weight_correction');
        }

        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            return $this->importResponse('No CSV file uploaded.', 'alert-danger');
        }

        $extension = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
        if ($extension !== 'csv') {
            return $this->importResponse('Only CSV files are allowed.', 'alert-danger');
        }

        $handle = fopen($_FILES['file']['tmp_name'], 'r');
        if (!$handle) {
            return $this->importResponse('Unable to read uploaded CSV file.', 'alert-danger');
        }

        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            return $this->importResponse('CSV file is empty.', 'alert-danger');
        }

        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
        $header = array_map('trim', $header);
        $required = ['LR No', 'Total PKGS', 'Qty', 'NDIML', 'NDIMB', 'NDIMH'];
        $optional = ['ORIPIN', 'TOPIN', 'INV VAL'];
        $allowed = array_merge($required, $optional);
        if (array_slice($header, 0, count($required)) !== $required
            || array_diff($header, $allowed)
            || count($header) !== count(array_unique($header))) {
            fclose($handle);
            return $this->importResponse('Invalid CSV format. Please use the downloaded sample file.', 'alert-danger');
        }
        $expected = $header;

        $total = $inserted = $updated = $orderUpdated = $failed = 0;
        $errors = [];
        $csvRowNumber = 1;
        $exportRows = [array_merge($expected, ['Import Status', 'Error Message'])];
        $addResult = function ($values, $status, $message) use (&$exportRows, $expected) {
            $originalValues = array_slice(array_pad($values, count($expected), ''), 0, count($expected));
            $exportRows[] = array_merge($originalValues, [$status, $message]);
        };

        while (($values = fgetcsv($handle)) !== FALSE) {
            $csvRowNumber++;
            if ($values === [NULL] || count(array_filter($values, 'strlen')) === 0) {
                continue;
            }

            $total++;
            if (count($values) !== count($expected)) {
                $failed++;
                $errorMessage = 'Column count is invalid';
                $errors[] = 'Row ' . $csvRowNumber . ': ' . $errorMessage;
                $addResult($values, 'Failed', 'Row ' . $csvRowNumber . ': ' . $errorMessage);
                continue;
            }

            $row = array_combine($expected, $values);
            $data = [
                'lr_no' => trim($row['LR No']),
                'total_pkgs' => (int) trim($row['Total PKGS']),
                'qty' => trim($row['Qty']),
                'ndiml' => trim($row['NDIML']),
                'ndimb' => trim($row['NDIMB']),
                'ndimh' => trim($row['NDIMH']),
                'oripin' => $this->optionalValue($row['ORIPIN'] ?? NULL),
                'topin' => $this->optionalValue($row['TOPIN'] ?? NULL),
                'inv_val' => $this->optionalValue($row['INV VAL'] ?? NULL)
            ];
            $validationError = $this->validateRow($data);
            if ($validationError !== '') {
                $failed++;
                $errors[] = 'Row ' . $csvRowNumber . ': ' . $validationError;
                $addResult($values, 'Failed', 'Row ' . $csvRowNumber . ': ' . $validationError);
                continue;
            }

            $order = $this->supportmodel->search_col(
                'order_waybills',
                '*',
                ['lrnum' => $data['lr_no']]
            );
            if (!$order) {
                $failed++;
                $errorMessage = 'LR No not found in order_waybills';
                $errors[] = 'Row ' . $csvRowNumber . ': ' . $errorMessage;
                $addResult($values, 'Failed', 'Row ' . $csvRowNumber . ': ' . $errorMessage);
                continue;
            }

            if ($order->awb_status !== 'Manifested') {
                $failed++;
                $errorMessage = 'Weight correction is allowed only for Manifested orders.';
                $errors[] = 'Row ' . $csvRowNumber . ': ' . $errorMessage;
                $addResult($values, 'Failed', 'Row ' . $csvRowNumber . ': ' . $errorMessage);
                continue;
            }

            // Weight correction always belongs to the customer who booked
            // the matched AWB. Without this mapping the table defaulted to 0.
            $data['login_id'] = (int) $order->login_id;

            $chargeData = $this->calculateCorrectedCharges($order, $data);
            $this->db->trans_begin();
            $result = $this->saveCorrection($order, $data, $chargeData, 'CSV Import');
            if (!$result || !$this->db->trans_status()) {
                $this->db->trans_rollback();
                $failed++;
                $errors[] = 'Row ' . $csvRowNumber . ': Correction could not be saved.';
                $addResult($values, 'Failed', end($errors));
                continue;
            }
            $this->db->trans_commit();
            $orderUpdated++;
            if ($result === 'updated') {
                $updated++;
            } else {
                $inserted++;
            }
            $successMessage = 'Order and weight correction saved successfully.';
            $addResult($values, 'Success', 'Row ' . $csvRowNumber . ': ' . $successMessage);
        }
        fclose($handle);

        $message = "Weight correction import done. Total ($total) | Inserted ($inserted) | Updated ($updated) | Orders Updated ($orderUpdated) | Failed ($failed)";
        if ($errors) {
            $message .= '<br><b>Errors:</b> ' . html_escape(implode(' | ', array_slice($errors, 0, 10)));
        }

        $this->session->set_flashdata('error', $message);
        $this->session->set_flashdata('error_class', $failed > 0 ? 'alert-warning' : 'alert-success');
        return $this->downloadImportResult($exportRows);
    }

    public function edit($id = 0)
    {
        $saving = $this->input->post('action') === 'save';
        if ($saving) $this->db->trans_begin();
        $order = $this->db->query(
            'SELECT * FROM order_waybills WHERE id = ? AND awb_status = ?' . ($saving ? ' FOR UPDATE' : ''),
            [(int) $id, 'Manifested']
        )->row();
        if (!$order) {
            if ($saving) $this->db->trans_rollback();
            show_404();
            return;
        }

        $destination = $this->supportmodel->find('address', $order->customer_id);
        $pickup = $this->supportmodel->find('pickup', $order->pickup);
        $customer = $this->supportmodel->find_col('registration', 'code, first, last', $order->login_id);
        $service = $this->supportmodel->find_col('service', 'name, mode', $order->service_id);
        $vendor = $this->supportmodel->find_col('vendor', 'name', $order->vendor_id);
        $previous = $this->db->where('lr_no', $order->lrnum)->order_by('id', 'DESC')
            ->limit(1)->get('weight_correction')->row();
        $data = [
            'lr_no' => $order->lrnum, 'total_pkgs' => (int) $order->qty,
            'qty' => $order->count, 'ndiml' => $order->length ?: ($previous->ndiml ?? ''),
            'ndimb' => $order->width ?: ($previous->ndimb ?? ''),
            'ndimh' => $order->height ?: ($previous->ndimh ?? ''),
            'oripin' => $order->origin_pincode ?: ($previous->oripin ?? $pickup->pincode ?? ''),
            'topin' => $destination->pincode ?? null,
            'inv_val' => $order->n_value, 'login_id' => $order->login_id
        ];
        $charges = json_decode((string) $order->rate_modifier_charges, true);
        $charges = is_array($charges) ? $charges : [];
        $preview = null;
        $revision = hash('sha256', serialize($order));
        $error = '';
        $chargeOptions = $this->db->where('status', 1)->order_by('name')->get('charge')->result();
        $chargeInputs = [];
        $extraInputs = [];
        $listed = [];
        $listedNames = [];
        foreach ($charges as $key => $charge) {
            if (!is_array($charge)) {
                $charge = ['charge_name' => (string) $key, 'amount' => (float) $charge];
            }
            $listed[(int) ($charge['charge_id'] ?? 0)] = true;
            $listedNames[strtoupper(trim($charge['charge_name'] ?? $charge['name'] ?? ''))] = true;
            $chargeInputs[$key] = [
                'apply' => empty($charge['disabled']),
                'amount' => $charge['previous_amount'] ?? $charge['amount'] ?? 0
            ];
            $charges[$key] = $charge;
        }
        $chargeOptions = array_filter($chargeOptions, static function ($charge) use ($listed, $listedNames) {
            return !isset($listed[$charge->id]) && !isset($listedNames[strtoupper(trim($charge->name))]);
        });
        $available = array_column($chargeOptions, null, 'id');
        if ($this->input->method() === 'post') {
            foreach (['total_pkgs', 'qty', 'ndiml', 'ndimb', 'ndimh', 'oripin', 'inv_val'] as $field) {
                $data[$field] = trim((string) $this->input->post($field));
            }
            $data['total_pkgs'] = (int) $data['total_pkgs'];
            $data['oripin'] = $this->optionalValue($data['oripin']);
            $data['inv_val'] = $this->optionalValue($data['inv_val']);
            $correction = $data;
            if ($data['inv_val'] === (string) $order->n_value && strpos((string) $data['inv_val'], ',') !== false) {
                // Keep the existing per-invoice values when only weight is corrected.
                $correction['inv_val'] = null;
            }
            $error = $this->validateRow($correction);
            $updatedCharges = $charges;
            $deltas = [];
            foreach ($charges as $key => $charge) {
                $posted = $this->input->post('saved_charge')[$key] ?? [];
                $apply = !empty($posted['apply']);
                $amount = is_scalar($posted['amount'] ?? null) ? trim((string) $posted['amount']) : '';
                $chargeInputs[$key] = ['apply' => $apply, 'amount' => $amount];
                if ($apply && !preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $amount)) {
                    $error = 'Enter a valid amount for each checked charge.';
                    continue;
                }
                $newAmount = $apply ? (float) $amount : 0.0;
                if (!$apply && empty($charge['disabled'])) $updatedCharges[$key]['previous_amount'] = (float) ($charge['amount'] ?? 0);
                if ($apply) unset($updatedCharges[$key]['previous_amount']);
                $updatedCharges[$key]['disabled'] = !$apply;
                $updatedCharges[$key]['amount'] = $newAmount;
                $deltas[] = array_merge($charge, ['amount' => $newAmount - (float) ($charge['amount'] ?? 0)]);
            }
            $extraInputs = (array) $this->input->post('extra_charge');
            foreach ($extraInputs as $extra) {
                $chargeId = (int) ($extra['id'] ?? 0);
                $amount = is_scalar($extra['amount'] ?? null) ? trim((string) $extra['amount']) : '';
                if (!$chargeId && $amount === '') continue;
                if (!isset($available[$chargeId]) || !preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $amount) || (float) $amount <= 0) {
                    $error = 'Select a different available charge for each additional row and enter a positive amount.';
                    continue;
                }
                $charge = $available[$chargeId];
                unset($available[$chargeId]);
                $entry = [
                    'charge_id' => $chargeId, 'charge_name' => $charge->name,
                    'amount' => (float) $amount, 'source' => 'weight_correction',
                    'is_fsc_applicable_sales' => (int) $charge->is_fsc_applicable_sales,
                    'is_gst_applicable' => (int) $charge->is_gst_applicable
                ];
                $updatedCharges[] = $entry;
                $deltas[] = $entry;
            }
            if ($error === '') {
                $preview = $this->calculateCorrectedCharges($order, $correction, $deltas);
                if ($updatedCharges) $preview['rate_modifier_charges'] = json_encode($updatedCharges);
                if ($saving && $revision === $this->input->post('order_revision')) {
                    if ($this->saveCorrection($order, $correction, $preview, 'Manual Edit') && $this->db->trans_status()) {
                        $this->db->trans_commit();
                        $this->session->set_flashdata('weight_correction_saved', 'Weight correction updated.');
                        return redirect('admin/weight_correction/edit/' . (int) $order->id);
                    }
                    $error = 'Correction could not be saved.';
                } elseif ($saving) {
                    $error = 'This order changed since you opened it. Review the revised amounts before updating.';
                }
            }
        }
        if ($saving) $this->db->trans_rollback();

        $this->load->view('admin/header', ['page_title' => 'Edit Weight Correction']);
        $this->load->view('admin/edit_weight_correction', compact(
            'order', 'data', 'charges', 'preview', 'revision', 'error', 'chargeOptions', 'chargeInputs', 'extraInputs',
            'customer', 'pickup', 'destination', 'service', 'vendor'
        ));
        $this->load->view('admin/footer');
    }

    private function saveCorrection($order, array $data, array $charges, $source)
    {
        $orderData = [
            'qty' => $data['total_pkgs'], 'count' => $data['qty'], 'length' => $data['ndiml'],
            'width' => $data['ndimb'], 'height' => $data['ndimh']
        ];
        foreach (['cweight', 'freight', 'handling', 'rov', 'fsc', 'gst', 'total', 'lastpay'] as $field) {
            $orderData[$field] = $charges[$field];
        }
        $orderData += $charges['charge_columns'] ?? [];
        if ($data['inv_val'] !== null) $orderData['n_value'] = $data['inv_val'];
        if ($data['oripin'] !== null) $orderData['origin_pincode'] = $data['oripin'];
        if (isset($charges['rate_modifier_charges'])) $orderData['rate_modifier_charges'] = $charges['rate_modifier_charges'];
        if (!$this->supportmodel->update('order_waybills', $orderData, $order->id)) return false;

        $walletUser = $this->supportmodel->search_col('registration', 'wallet', ['id' => $order->login_id]);
        $difference = $charges['wallet_difference'];
        $walletAdjustment = 0;
        if ($walletUser && $walletUser->wallet === 'Prepaid'
            && in_array(strtoupper((string) $order->d_mode), ['PREPAID', 'COD'], true)
            && abs($difference) >= 0.01) {
            if (!$this->supportmodel->insert('wallet', [
                'login_id' => $order->login_id, 'amount' => -$difference,
                'reason' => ($difference > 0 ? 'Debit' : 'Refund') . ' For Weight Correction of LR No : ' . $data['lr_no'],
                'status' => 'Confirm', 'order_id' => $order->job_id,
                'add_by' => $this->session->userdata('admin_user')->userName,
                'date' => date('Y-m-d H:i:s')
            ])) return false;
            $walletAdjustment = -$difference;
        }
        $existing = $this->db->select('id')->where('lr_no', $data['lr_no'])
            ->order_by('id', 'DESC')->limit(1)->get('weight_correction')->row();
        $saved = $existing
            ? $this->supportmodel->update('weight_correction', $data, $existing->id)
            : $this->supportmodel->insert('weight_correction', $data);
        if (!$saved) return false;

        $this->load->library('ActivityLogger');
        $before = array_intersect_key((array) $order, $orderData);
        $after = $orderData + [
            'lr_no' => $data['lr_no'], 'source' => $source,
            'payable_difference' => $difference, 'wallet_adjustment' => $walletAdjustment
        ];
        if (!$this->activitylogger->log('Weight Correction', 'UPDATE', $order->id, $before, $after)) return false;
        return $existing ? 'updated' : 'inserted';
    }

    private function hasWeightCorrectionPermission()
    {
        return isset($GLOBALS['permission'])
            && in_array('Weight Correction', $GLOBALS['permission'], TRUE);
    }

    private function calculateCorrectedCharges($order, $data, array $chargeDeltas = [])
    {
        $handling = $this->calculateHandlingCharge($order, $data);
        $risk = $data['inv_val'] !== NULL
            ? $this->calculateRiskCharge($order, $data['inv_val'])
            : [
                'amount' => (float) $order->rov,
                'fsc_applicable' => FALSE,
                'gst_applicable' => FALSE
            ];
        $chargeDelta = $chargeFuelDelta = $chargeGstDelta = 0;
        $chargeColumns = [];
        foreach ($chargeDeltas as $entry) {
            $name = strtoupper(trim($entry['charge_name'] ?? $entry['name'] ?? ''));
            $amount = (float) $entry['amount'];
            $chargeDelta += $amount;
            if (!empty($entry['is_fsc_applicable_sales'])) $chargeFuelDelta += $amount;
            if (!empty($entry['is_gst_applicable'])) $chargeGstDelta += $amount;
            if (strpos($name, 'HANDLING') !== false) {
                $handling = ['amount' => (float) $order->handling, 'fsc_applicable' => false, 'gst_applicable' => false];
                $field = 'handling';
            } elseif (strpos($name, 'FOV') === 0) {
                $risk = ['amount' => (float) $order->rov, 'fsc_applicable' => false, 'gst_applicable' => false];
                $field = 'rov';
            } else {
                $field = ['AWB FEE (DOCKET CHARGE)' => 'docket', 'GREEN TAX' => 'green', 'ODA' => 'oda'][$name] ?? null;
            }
            if ($field !== null) $chargeColumns[$field] = ($chargeColumns[$field] ?? (float) $order->$field) + $amount;
        }

        $counts = array_map('floatval', explode(',', $data['qty']));
        $lengths = array_map('floatval', explode(',', $data['ndiml']));
        $widths = array_map('floatval', explode(',', $data['ndimb']));
        $heights = array_map('floatval', explode(',', $data['ndimh']));
        $serviceCharge = $this->customerServiceGet((int) $order->service_id, (int) $order->login_id);
        $divisor = ($serviceCharge && (float) $serviceCharge->divisor > 0)
            ? (float) $serviceCharge->divisor
            : 5000;

        $volumetricWeight = 0;
        foreach ($counts as $index => $qty) {
            $volumetricWeight +=
                ($lengths[$index] * $widths[$index] * $heights[$index] * $qty) / $divisor;
        }

        $baseWeight = max((float) $order->weight, $volumetricWeight);
        $minimumWeight = $serviceCharge ? (float) $serviceCharge->min_weight : 0;
        $chargedWeight = round(
            ($minimumWeight > 0 && $baseWeight < $minimumWeight)
                ? $minimumWeight
                : $baseWeight,
            2
        );
        $freight = round($chargedWeight * (float) $order->rate, 2);

        $freightDelta = $freight - (float) $order->freight;
        $handlingDelta = $handling['amount'] - (float) $order->handling;
        $riskDelta = $risk['amount'] - (float) $order->rov;

        $fscDeltaBase = $freightDelta;
        if ($handling['fsc_applicable']) {
            $fscDeltaBase += $handlingDelta;
        }
        if ($risk['fsc_applicable']) {
            $fscDeltaBase += $riskDelta;
        }
        $fscDeltaBase += $chargeFuelDelta;
        $fuelPercent = $serviceCharge ? (float) $serviceCharge->fuel_percent : 0;
        $fscDelta = round($fscDeltaBase * $fuelPercent / 100, 2);
        $fsc = round(max(0, (float) $order->fsc + $fscDelta), 2);

        $gstDeltaBase = $freightDelta + $fscDelta;
        if ($handling['gst_applicable']) {
            $gstDeltaBase += $handlingDelta;
        }
        if ($risk['gst_applicable']) {
            $gstDeltaBase += $riskDelta;
        }
        $gstDeltaBase += $chargeGstDelta;

        $user = $this->supportmodel->search_col(
            'registration',
            'gstpre,gstpercentage',
            ['id' => $order->login_id]
        );
        $gstPercent = ($user && $user->gstpre !== 'No')
            ? (float) $user->gstpercentage
            : 0;
        $gstDelta = round($gstDeltaBase * $gstPercent / 100, 2);
        $gst = round(max(0, (float) $order->gst + $gstDelta), 2);

        $oldLastpay = (float) $order->lastpay;
        if ($oldLastpay == 0) {
            $oldLastpay = (float) $order->total;
        }
        $totalDelta = $freightDelta + $handlingDelta + $riskDelta + ($fsc - (float) $order->fsc)
            + ($gst - (float) $order->gst) + $chargeDelta;
        $newLastpay = round(max(0, $oldLastpay + $totalDelta), 2);

        return [
            'cweight' => $chargedWeight,
            'freight' => $freight,
            'handling' => max(0, $chargeColumns['handling'] ?? $handling['amount']),
            'rov' => max(0, $chargeColumns['rov'] ?? $risk['amount']),
            'charge_columns' => array_map(static function ($amount) {
                return max(0, $amount);
            }, array_diff_key($chargeColumns, ['handling' => true, 'rov' => true])),
            'fsc' => $fsc,
            'gst' => $gst,
            'total' => $newLastpay,
            'lastpay' => $newLastpay,
            'charge_difference' => round($chargeDelta, 2),
            'wallet_difference' => round($newLastpay - $oldLastpay, 2)
        ];
    }

    /**
     * Uses the same HANDLING rate-modifier checks used by save_upload_order().
     */
    private function calculateHandlingCharge($order, $data)
    {
        $serviceId = (int) $order->service_id;
        $loginId = (int) $order->login_id;
        if ($serviceId < 1 || $loginId < 1) {
            return [
                'amount' => (float) $order->handling,
                'fsc_applicable' => FALSE,
                'gst_applicable' => FALSE
            ];
        }

        $counts = array_map('floatval', explode(',', $data['qty']));
        $lengths = array_map('floatval', explode(',', $data['ndiml']));
        $widths = array_map('floatval', explode(',', $data['ndimb']));
        $heights = array_map('floatval', explode(',', $data['ndimh']));
        $totalQty = array_sum($counts);
        $totalWeight = (float) $order->weight;
        $weightSlabs = array_map('floatval', explode(',', (string) $order->weight_slab));

        $serviceCharge = $this->customerServiceGet($serviceId, $loginId);
        $divisor = ($serviceCharge && (float) $serviceCharge->divisor > 0)
            ? (float) $serviceCharge->divisor
            : 5000;

        $actualWeights = [];
        $volumetricWeights = [];
        foreach ($counts as $index => $qty) {
            $slabWeight = isset($weightSlabs[$index]) ? $weightSlabs[$index] : 0;
            $actualWeights[$index] = $slabWeight > 0
                ? $slabWeight
                : ($totalQty > 0 ? ($totalWeight * $qty / $totalQty) : 0);
            $volumetricWeights[$index] =
                (($lengths[$index] * $widths[$index] * $heights[$index] * $qty) / $divisor);
        }

        $handlingApplied = false;
        $handlingCharge = 0;
        $handlingModifierFound = FALSE;
        $fscApplicable = FALSE;
        $gstApplicable = FALSE;
        $modifiers = $this->getRateModifierByServiceCustomer($serviceId, $loginId);

        foreach ($modifiers as $modifier) {
            if ($handlingApplied || stripos($modifier->charge_name, 'HANDLING') === FALSE) {
                continue;
            }
            $handlingModifierFound = TRUE;
            $fscApplicable = (int) $modifier->is_fsc_applicable_sales === 1;
            $gstApplicable = (int) $modifier->is_gst_applicable === 1;
            if ((int) $modifier->status !== 1 || (int) $modifier->apply_on_order_creation !== 1) {
                continue;
            }

            $charge = 0;
            $applyHandling = false;
            foreach ($counts as $index => $qty) {
                if ($qty <= 0) {
                    continue;
                }

                $actual = $actualWeights[$index];
                $volumetric = $volumetricWeights[$index];
                if ($actual <= 0 && $volumetric <= 0) {
                    continue;
                }

                $perBoxWeight = max($actual / $qty, $volumetric / $qty);
                $maxDimension = max($widths[$index], $lengths[$index], $heights[$index]);
                $matched = FALSE;

                if (!((float) $modifier->min_per_box_actual_weight == 0
                    && (float) $modifier->max_per_box_actual_weight == 0)) {
                    $matched = $perBoxWeight >= (float) $modifier->min_per_box_actual_weight
                        && $perBoxWeight <= (float) $modifier->max_per_box_actual_weight;
                }
                if (!$matched && !((float) $modifier->min_volume_weight == 0
                    && (float) $modifier->max_volume_weight == 0)) {
                    $matched = $perBoxWeight >= (float) $modifier->min_volume_weight
                        && $perBoxWeight <= (float) $modifier->max_volume_weight;
                }
                if (!$matched && !((float) $modifier->min_dimension == 0
                    && (float) $modifier->max_dimension == 0)) {
                    $matched = $maxDimension >= (float) $modifier->min_dimension
                        && $maxDimension <= (float) $modifier->max_dimension;
                }
                if (!$matched) {
                    continue;
                }

                $applyHandling = TRUE;
                $useWeight = $perBoxWeight * $qty;
                switch ((int) $modifier->rate_mod) {
                    case 1:
                        $charge = (float) $modifier->fixed_amount * $qty;
                        break;
                    case 2:
                        $charge = $useWeight * (float) $modifier->fixed_amount;
                        break;
                    case 3:
                        $charge = ceil($useWeight * 2) * (float) $modifier->fixed_amount;
                        break;
                    case 6:
                        $charge = (float) $modifier->fixed_amount;
                        break;
                    default:
                        $charge = (float) $modifier->fixed_amount * $qty;
                }
            }

            if (!$applyHandling) {
                continue;
            }
            if ((float) $modifier->min_amount > 0 && $charge < (float) $modifier->min_amount) {
                $charge = (float) $modifier->min_amount;
            }
            $charge = round($charge, 2);
            if ($charge > 0) {
                $handlingApplied = TRUE;
                $handlingCharge += $charge;
            }
        }

        return [
            'amount' => $handlingModifierFound
                ? round($handlingCharge, 2)
                : (float) $order->handling,
            'fsc_applicable' => $fscApplicable,
            'gst_applicable' => $gstApplicable
        ];
    }

    private function calculateRiskCharge($order, $invoiceValue)
    {
        $result = [
            'amount' => (float) $order->rov,
            'fsc_applicable' => FALSE,
            'gst_applicable' => FALSE
        ];
        if ((int) $order->service_id < 1 || (int) $order->login_id < 1) {
            return $result;
        }

        $insurance = strtoupper(trim((string) $order->insurance));
        $requiredCharge = $insurance === 'YES'
            ? 'FOV - CARRIERS RISK'
            : 'FOV - OWNERS RISK';

        foreach ($this->getRateModifierByServiceCustomer($order->service_id, $order->login_id) as $modifier) {
            if (strtoupper(trim($modifier->charge_name)) !== $requiredCharge) {
                continue;
            }

            if ((float) $modifier->percentage_on_freight > 0) {
                $charge = (float) $invoiceValue * (float) $modifier->percentage_on_freight / 100;
                $charge = max($charge, (float) $modifier->min_amount);
            } else {
                $charge = (float) $modifier->min_amount;
            }

            $result = [
                'amount' => round(max(0, $charge), 2),
                'fsc_applicable' => (int) $modifier->is_fsc_applicable_sales === 1,
                'gst_applicable' => (int) $modifier->is_gst_applicable === 1
            ];
            break;
        }

        return $result;
    }

    private function validateRow($data)
    {
        if ($data['lr_no'] === '' || strlen($data['lr_no']) > 50) {
            return 'Valid LR No is required.';
        }
        if ($data['total_pkgs'] < 1) {
            return 'Total PKGS must be greater than zero.';
        }
        foreach (['qty', 'ndiml', 'ndimb', 'ndimh'] as $field) {
            if (!preg_match('/^\d+(?:\.\d+)?(?:,\d+(?:\.\d+)?)*$/', $data[$field])) {
                return strtoupper($field) . ' must contain comma-separated numeric values.';
            }
        }
        $counts = [
            count(explode(',', $data['qty'])),
            count(explode(',', $data['ndiml'])),
            count(explode(',', $data['ndimb'])),
            count(explode(',', $data['ndimh']))
        ];
        if (count(array_unique($counts)) !== 1) {
            return 'QTY and all dimension fields must have the same number of values.';
        }
        if (array_sum(array_map('intval', explode(',', $data['qty']))) !== $data['total_pkgs']) {
            return 'Total PKGS must be equal to the sum of QTY values.';
        }
        if ($data['oripin'] !== NULL && !preg_match('/^\d{6}$/', $data['oripin'])) {
            return 'ORIPIN must be 6 digits when provided.';
        }
        if ($data['topin'] !== NULL && !preg_match('/^\d{6}$/', $data['topin'])) {
            return 'TOPIN must be 6 digits when provided.';
        }
        if ($data['inv_val'] !== NULL
            && (!is_numeric($data['inv_val']) || (float) $data['inv_val'] < 0)) {
            return 'INV VAL must be a valid non-negative amount when provided.';
        }
        return '';
    }

    private function optionalValue($value)
    {
        $value = trim((string) $value);
        return $value === '' ? NULL : $value;
    }
 
    private function importResponse($message, $class)
    {
        $this->session->set_flashdata('error', $message);
        $this->session->set_flashdata('error_class', $class);
        return redirect('admin/weight_correction');
    } 

    private function downloadImportResult($exportRows)
    {
        $filename = 'Weight_Correction_Import_Result_' . date('Ymd_His') . '.csv';
        $folder = FCPATH . 'uploads/weight_correction_report/';

        if (!is_dir($folder) && !mkdir($folder, 0777, TRUE)) {
            return $this->importResponse('Unable to create import report folder.', 'alert-danger');
        }

        $output = fopen($folder . $filename, 'w');
        if (!$output) {
            return $this->importResponse('Unable to create import result file.', 'alert-danger');
        }

        foreach ($exportRows as $exportRow) {
            fputcsv($output, $exportRow);
        }
        fclose($output);

        $fileUrl = base_url('uploads/weight_correction_report/' . $filename);
        $redirectUrl = base_url('admin/weight_correction');
        echo '<script>
            window.location.href = ' . json_encode($fileUrl) . ';
            setTimeout(function () {
                window.location.href = ' . json_encode($redirectUrl) . ';
            }, 2000);
        </script>';
        exit;
    }
}
