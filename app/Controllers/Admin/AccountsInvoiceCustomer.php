<?php
namespace App\Controllers\Admin;
class AccountsInvoiceCustomer extends AccountsReportsBase
{
    protected function hasMasterPermission(): bool { return in_array("Add Billing",session()->get("admin_permission")??[],true); }
    private $invoice_create_error = '';
    private $billed_lr_lookup = NULL;



    public function customer_single(){
        if(!in_array("Add Billing", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}

        $data = $this->page_data('single');
        $data['filters'] = $this->single_filters();
        $data['orders'] = array();
        $data['selected_customer'] = '';

        if(strtoupper($this->request->getMethod()) === 'POST'){
            $data['orders'] = $this->single_orders($data['filters']);
            if(!empty($data['filters']['login_id'])){
                $data['selected_customer'] = $this->supportmodel->find_col(
                    'registration',
                    'id,code,first,last,username,company,gst,state,address,pincode,gstpercentage,wallet',
                    $data['filters']['login_id']
                );
            }
        }

        $this->masterView('admin/header', array('page_title'=>'Customer Single Invoice'));
        $this->masterView('admin/invoice/customer_single', $data);
        return $this->masterView('admin/footer');
    }

    public function customer_multiple(){
        if(!in_array("Add Billing", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}

        $data = $this->page_data('multiple');
        $data['filters'] = $this->filters();
        $data['customers_summary'] = array();
        $data['customers_total'] = 0;
        $data['customers_page'] = 1;
        $data['customers_per_page'] = 25;
        $data['customers_pages'] = 0;

        if(!empty($this->masterPost('search'))){
            $all_customers = $this->multiple_customers($data['filters']);
            $data['customers_total'] = count($all_customers);
            $data['customers_pages'] = (int)ceil(
                $data['customers_total'] / $data['customers_per_page']
            );
            $requested_page = max(1, (int)$this->masterPost('result_page'));
            if($data['customers_pages'] > 0){
                $requested_page = min($requested_page, $data['customers_pages']);
            }
            $data['customers_page'] = $requested_page;
            $offset = ($requested_page - 1) * $data['customers_per_page'];
            $data['customers_summary'] = array_slice(
                $all_customers,
                $offset,
                $data['customers_per_page'],
                TRUE
            );
        }

        $this->masterView('admin/header', array('page_title'=>'Customer Multiple Invoice'));
        $this->masterView('admin/invoice/customer_multiple', $data);
        return $this->masterView('admin/footer');
    }

    public function create_single(){
        if(!in_array("Add Billing", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}

        $ids = $this->masterPost('order_id');
        $manual_lr = $this->masterPost('manual_lr');
        if((empty($ids) || !is_array($ids)) && (empty($manual_lr) || !is_array($manual_lr))){
            $this->flash('Please select at least one AWB.', 'alert-danger');
            return $this->masterRedirect('admin/invoice_customer/customer_single');
        }

        $orders = $this->orders_by_ids(is_array($ids) ? $ids : array());
        $manual_orders = $this->orders_by_lr(is_array($manual_lr) ? $manual_lr : array(), $this->masterPost('login_id'));
        $orders = array_merge($orders, $manual_orders);
        if(empty($orders)){
            $this->flash('Selected AWB data was not found.', 'alert-danger');
            return $this->masterRedirect('admin/invoice_customer/customer_single');
        }

        $login_id = $orders[0]->login_id;
        foreach($orders as $order){
            if($order->login_id != $login_id){
                $this->flash('Single customer invoice can contain AWBs of one customer only.', 'alert-danger');
                return $this->masterRedirect('admin/invoice_customer/customer_single');
            }
        }

        $id = $this->create_invoice_from_orders($orders, 0);
        if($id){
            $this->flash('Invoice created successfully.', 'alert-success');
            return $this->masterRedirect("admin/invoice_customer/invoice_pdf/{$id}?autosave=1");
        }

        $message = $this->invoice_create_error !== ''
            ? $this->invoice_create_error
            : 'Unable to create invoice.';
        $this->flash($message, 'alert-danger');
        return $this->masterRedirect('admin/invoice_customer/customer_single');
    }

    public function invoice_pdf($id){
        if(!in_array("Add Billing", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}

        $invoice = $this->supportmodel->find('b2b_billing', (int)$id);
        if(empty($invoice)){
            $this->flash('Invoice was not found.', 'alert-danger');
            return $this->masterRedirect('admin/invoice_customer/customer_single');
        }

        $customer = $this->supportmodel->find_col(
            'registration',
            'id,code,first,last,company,address,city,state,pincode,gst',
            $invoice->login_id
        );
        if(empty($customer)){
            $this->flash('Invoice customer was not found.', 'alert-danger');
            return $this->masterRedirect('admin/invoice_customer/customer_single');
        }

        $lr_numbers = array_filter(array_map('trim', explode(',', $invoice->lr)));
        $orders = array();
        if(!empty($lr_numbers)){
            $this->db->select(
                'id,lrnum,order_id,date,pickup,customer_id,description,qty,cweight,'
                .'freight,fsc,gst,lastpay,awb_status,d_mode,panel'
            );
            $this->db->where_in('lrnum', $lr_numbers);
            $this->db->order_by('date', 'ASC');
            $orders = $this->db->get('order_waybills')->getResult();
        }

        $freight = 0;
        $fuel = 0;
        $tax = 0;
        foreach($orders as $order){
            $pickup = !empty($order->pickup)
                ? $this->supportmodel->find_col('pickup', 'city,state,pincode', $order->pickup)
                : NULL;
            $consignee = !empty($order->customer_id)
                ? $this->supportmodel->find_col('address', 'name,city,state,pincode', $order->customer_id)
                : NULL;

            $order->origin = !empty($pickup->city)
                ? $pickup->city
                : (!empty($pickup->pincode) ? $pickup->pincode : '');
            $order->destination = !empty($consignee->city)
                ? $consignee->city
                : (!empty($consignee->pincode) ? $consignee->pincode : (string)$order->customer_id);
            $order->invoice_amount = $this->order_amount($order);
            $freight += (float)$order->freight;
            $fuel += (float)$order->fsc;
            $tax += (float)$order->gst;
        }

        $grand_total = (float)$invoice->amount;
        $other = max(0, $grand_total - $freight - $fuel - $tax);
        $same_state = !empty($customer->state)
            && !empty($this->wconfig->state)
            && strtolower(trim($customer->state)) === strtolower(trim($this->wconfig->state));

        $data = array(
            'invoice' => $invoice,
            'customer' => $customer,
            'orders' => $orders,
            'company' => $this->wconfig,
            'invoice_number' => $invoice->title.$invoice->invoice_no,
            'freight_total' => round($freight, 2),
            'fuel_total' => round($fuel, 2),
            'taxable_total' => round($grand_total - $tax, 2),
            'other_total' => round($other, 2),
            'igst_total' => $same_state ? 0 : round($tax, 2),
            'cgst_total' => $same_state ? round($tax / 2, 2) : 0,
            'sgst_total' => $same_state ? round($tax / 2, 2) : 0,
            'grand_total' => round($grand_total, 2)
        );
        $data['auto_save'] = $this->request->getGet('autosave') == '1';
        return $this->response->setBody(view('admin/invoice/invoice_pdf',$data));
    }

    public function save_invoice_pdf(){
        if(!in_array("Add Billing", $GLOBALS['permission'])){
            return $this->response->setStatusCode(403)->setHeader('X-CSRF-Token',csrf_hash())->setJSON(array('success'=>false, 'message'=>'Permission denied.'));
        }

        $id = (int)$this->masterPost('invoice_id');
        $pdf_data = (string)$this->masterPost('pdf_data');
        $invoice = $this->supportmodel->find('b2b_billing', $id);
        if(empty($invoice) || $pdf_data === ''){
            return $this->response->setStatusCode(400)->setHeader('X-CSRF-Token',csrf_hash())->setJSON(array('success'=>false, 'message'=>'Invoice PDF data is missing.'));
        }

        if(strpos($pdf_data, 'base64,') !== false){
            $pdf_data = substr($pdf_data, strpos($pdf_data, 'base64,') + 7);
        }
        $pdf_binary = base64_decode($pdf_data, TRUE);
        if($pdf_binary === FALSE || substr($pdf_binary, 0, 4) !== '%PDF'){
            return $this->response->setStatusCode(400)->setHeader('X-CSRF-Token',csrf_hash())->setJSON(array('success'=>false, 'message'=>'Invalid PDF data.'));
        }

        $directory = FCPATH.'uploads'.DIRECTORY_SEPARATOR.'invoices';
        if(!is_dir($directory) && !mkdir($directory, 0775, TRUE)){
            return $this->response->setStatusCode(500)->setHeader('X-CSRF-Token',csrf_hash())->setJSON(array('success'=>false, 'message'=>'Invoice PDF directory could not be created.'));
        }

        $invoice_name = preg_replace(
            '/[^A-Za-z0-9_-]/',
            '_',
            $invoice->title.$invoice->invoice_no
        );
        $filename = $invoice_name.'_'.$invoice->id.'.pdf';
        $absolute_path = $directory.DIRECTORY_SEPARATOR.$filename;
        if(file_put_contents($absolute_path, $pdf_binary, LOCK_EX) === FALSE){
            return $this->response->setStatusCode(500)->setHeader('X-CSRF-Token',csrf_hash())->setJSON(array('success'=>false, 'message'=>'Invoice PDF could not be saved.'));
        }

        $relative_path = 'uploads/invoices/'.$filename;
        if (!$this->supportmodel->update('b2b_billing', array('pdf_file'=>$relative_path), $id)) {
            return $this->response->setStatusCode(500)->setHeader('X-CSRF-Token',csrf_hash())->setJSON(['success'=>false,'message'=>'Invoice PDF was generated but its record could not be updated.']);
        }

        return $this->response->setHeader('X-CSRF-Token',csrf_hash())->setJSON(array(
                'success'=>true,
                'path'=>$relative_path,
                'url'=>base_url($relative_path)
            ));
    }

    public function create_multiple(){
        if(!in_array("Add Billing", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}

        $customers = $this->masterPost('customer_id');
        $orders_by_customer = $this->masterPost('orders');
        if(empty($customers) || !is_array($customers) || empty($orders_by_customer) || !is_array($orders_by_customer)){
            $this->flash('Please select at least one customer.', 'alert-danger');
            return $this->masterRedirect('admin/invoice_customer/customer_multiple');
        }

        $created = array();
        $errors = array();
        $multiple_invoice_title = $this->multiple_invoice_title();
        $next_multiple_invoice_no = (int)round(microtime(TRUE) * 1000);
        foreach($customers as $customer_id){
            if(empty($orders_by_customer[$customer_id])){ continue; }

            $ids = explode(',', $orders_by_customer[$customer_id]);
            $orders = $this->orders_by_ids($ids);
            if(empty($orders)){ continue; }

            $customer_invoice_no = $next_multiple_invoice_no++;
            $created_id = $this->create_invoice_from_orders(
                $orders,
                0,
                $customer_invoice_no,
                $multiple_invoice_title
            );
            if($created_id){
                $created[] = $created_id;
            } else if($this->invoice_create_error !== ''){
                $errors[] = 'Customer ID '.$customer_id.': '.$this->invoice_create_error;
            }
        }

        if(sizeof($created) == 1){
            $this->flash('Invoice created successfully.', 'alert-success');
            return $this->masterRedirect("admin/invoice_customer/invoice_pdf/{$created[0]}?autosave=1");
        }
        else if(sizeof($created) > 1){
            $this->flash(sizeof($created).' invoices created successfully.', 'alert-success');
            return $this->masterRedirect(
                'admin/invoice_customer/generate_multiple_pdfs?ids='.implode(',', $created)
            );
        }

        $message = !empty($errors) ? implode(' ', $errors) : 'No invoice was created.';
        $this->flash($message, 'alert-danger');
        return $this->masterRedirect('admin/invoice_customer/customer_multiple');
    }

    public function generate_multiple_pdfs(){
        if(!in_array("Add Billing", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}

        $ids = array();
        foreach(explode(',', (string)$this->request->getGet('ids')) as $id){
            $id = (int)$id;
            if($id > 0 && !in_array($id, $ids)){ $ids[] = $id; }
        }
        if(empty($ids)){ return $this->masterRedirect('admin/invoice/b2b'); }

        $this->masterView('admin/header', array('page_title'=>'Generating Invoice PDFs'));
        $this->masterView('admin/invoice/generate_multiple_pdfs', array('invoice_ids'=>$ids));
        return $this->masterView('admin/footer');
    }

    private function page_data($active){
        return array(
            'active_tab' => $active, 'wconfig'=>$this->wconfig,
            'customers' => $this->supportmodel->select_rows(
                'registration',
                'id,code,first,last,username,company,gst,state,address,pincode,gstpercentage,wallet',
                'ASC'
            ),
            'companies' => $this->supportmodel->select_rows(
                'company',
                'id,code,name',
                'ASC',
                array('status'=>1)
            ),
            'services' => $this->supportmodel->select_rows('service', 'id,name,code', 'ASC'),
            'vendors' => $this->supportmodel->select_rows('vendor', 'id,name,code', 'ASC'),
            'invoice_title' => $this->invoice_title(),
            'next_invoice_no' => $this->next_invoice_no(),
            'billing_company' => trim($this->wconfig->company.' - '.$this->wconfig->inv),
            'bank_label' => $this->bank_label(),
            'today' => date('Y-m-d')
        );
    }

    private function filters(){
        return array(
            'login_id' => trim((string)$this->masterPost('login_id')),
            'company_id' => trim((string)$this->masterPost('company_id')),
            'customer_type' => trim((string)$this->masterPost('customer_type')),
            'invoice_range' => trim((string)$this->masterPost('invoice_range')),
            'from_date' => $this->date_value('from_date'),
            'till_date' => $this->date_value('till_date'),
            'invoice_date' => $this->date_value('invoice_date', date('Y-m-d')),
            'due_date' => $this->date_value('due_date', date('Y-m-d')),
            'invoice_no' => trim((string)$this->masterPost('invoice_no')),
            'currency' => 'INR',
            'service_id' => trim((string)$this->masterPost('service_id')),
            'vendor_id' => trim((string)$this->masterPost('vendor_id')),
            'product' => trim((string)$this->masterPost('product')),
            'note' => trim((string)$this->masterPost('note'))
        );
    }

    private function single_filters(){
        return array(
            'login_id' => trim((string)$this->masterPost('login_id')),
            'from_date' => $this->date_value('from_date'),
            'till_date' => $this->date_value('till_date'),
            'invoice_date' => $this->date_value('invoice_date', date('Y-m-d')),
            'service_id' => trim((string)$this->masterPost('service_id')),
            'vendor_id' => trim((string)$this->masterPost('vendor_id'))
        );
    }

    private function single_orders($filters){
        if(empty($filters['login_id']) || empty($filters['from_date']) || empty($filters['till_date'])){
            return array();
        }

        $condition = $this->order_condition($filters);
        $condition .= " and login_id='".\Config\Database::connect()->escapeString($filters['login_id'])."'";

        return $this->unbilled_orders($condition);
    }

    private function multiple_customers($filters){
        if(empty($filters['company_id']) || empty($filters['from_date']) || empty($filters['till_date'])){
            return array();
        }

        $customers = $this->supportmodel->select_rows(
            'registration',
            'id,code,first,last,username,company,gst,state,address,pincode,gstpercentage,wallet',
            'ASC',
            array('company'=>$filters['company_id'])
        );

        $summary = array();
        $customer_ids = array();
        foreach($customers as $customer){
            if(!empty($filters['customer_type']) && $filters['customer_type'] != 'All'
                && $customer->wallet != $filters['customer_type']){
                continue;
            }

            $customer_ids[] = (int)$customer->id;
            $summary[$customer->id] = array(
                'customer' => $customer,
                'order_ids' => array(),
                'awb_count' => 0,
                'weight' => 0,
                'freight' => 0,
                'zero_awb' => 0,
                'cgst' => 0,
                'sgst' => 0,
                'igst' => 0,
                'grand_total' => 0
            );
        }

        if(empty($customer_ids)){ return $summary; }

        $condition = $this->order_condition($filters);
        $condition .= ' and login_id IN ('.implode(',', $customer_ids).')';
        $orders = $this->unbilled_orders($condition);

        foreach($orders as $order){
            $login_id = $order->login_id;
            if(empty($summary[$login_id])){ continue; }

            $tax = (float)$order->gst;
            $state = !empty($summary[$login_id]['customer']->state) ? trim($summary[$login_id]['customer']->state) : '';
            $company_state = !empty($this->wconfig->state) ? trim($this->wconfig->state) : '';
            if($state !== '' && strcasecmp($state, $company_state) === 0){
                $summary[$login_id]['cgst'] += $tax / 2;
                $summary[$login_id]['sgst'] += $tax / 2;
            } else {
                $summary[$login_id]['igst'] += $tax;
            }

            $summary[$login_id]['order_ids'][] = $order->id;
            $summary[$login_id]['awb_count']++;
            $summary[$login_id]['weight'] += (float)$order->cweight;
            $summary[$login_id]['freight'] += (float)$order->freight;
            if((float)$order->freight <= 0){ $summary[$login_id]['zero_awb']++; }
            $summary[$login_id]['grand_total'] += $this->order_amount($order);
        }

        foreach($summary as $login_id => $customer_summary){
            if($customer_summary['awb_count'] < 1){
                unset($summary[$login_id]);
            }
        }

        return $summary;
    }

    private function order_condition($filters){
        $from = \Config\Database::connect()->escapeString($filters['from_date']);
        $till = \Config\Database::connect()->escapeString($filters['till_date']);
        $condition = "status='Complete'"
            ." and awb_status!='Not Picked'"
            ." and DATE(date) between '".$from."' and '".$till."'";

        if(!empty($filters['service_id'])){
            $condition .= " and service_id='".\Config\Database::connect()->escapeString($filters['service_id'])."'";
        }

        if(!empty($filters['vendor_id'])){
            $vendor = $this->supportmodel->find_col('vendor', 'name', $filters['vendor_id']);
            if($vendor && !empty($vendor->name)){
                $condition .= " and panel='".\Config\Database::connect()->escapeString($vendor->name)."'";
            }
        }

        if(!empty($filters['product'])){
            $condition .= " and description like '%".$this->db->escape_like_str($filters['product'])."%'";
        }

        return $condition;
    }

    private function unbilled_orders($condition){
        $orders = $this->supportmodel->select_rows(
            'order_waybills',
            'id,login_id,lrnum,waybills,order_id,date,customer_id,panel,service_id,description,qty,cweight,freight,fsc,gst,lastpay,awb_status,d_mode,topay,ftopay,amount',
            'ASC',
            $condition
        );

        $list = array();
        foreach($orders as $order){
            if(empty($order->lrnum)){ continue; }
            if($this->already_billed($order->lrnum)){ continue; }
            $order->invoice_amount = $this->order_amount($order);
            $list[] = $order;
        }

        return $list;
    }

    private function orders_by_ids($ids){
        $clean = array();
        foreach($ids as $id){
            $id = (int)$id;
            if($id > 0){ $clean[] = $id; }
        }

        if(empty($clean)){ return array(); }

        $this->db->select('id,login_id,lrnum,waybills,order_id,date,customer_id,panel,service_id,description,qty,cweight,freight,fsc,gst,lastpay,awb_status,d_mode,topay,ftopay,amount');
        $this->db->where_in('id', $clean);
        $this->db->order_by('id', 'ASC');
        $orders = $this->db->get('order_waybills')->getResult();

        $list = array();
        foreach($orders as $order){
            if(!$this->already_billed($order->lrnum)){
                $order->invoice_amount = $this->order_amount($order);
                $list[] = $order;
            }
        }

        return $list;
    }

    private function orders_by_lr($lrs, $login_id = ''){
        $clean = array();
        foreach($lrs as $lr){
            $lr = trim($lr);
            if($lr !== ''){ $clean[] = $lr; }
        }

        if(empty($clean)){ return array(); }

        $this->db->select('id,login_id,lrnum,waybills,order_id,date,customer_id,panel,service_id,description,qty,cweight,freight,fsc,gst,lastpay,awb_status,d_mode,topay,ftopay,amount');
        $this->db->where_in('lrnum', $clean);
        if(!empty($login_id)){ $this->db->where('login_id', $login_id); }
        $this->db->order_by('id', 'ASC');
        $orders = $this->db->get('order_waybills')->getResult();

        $list = array();
        foreach($orders as $order){
            if(!$this->already_billed($order->lrnum)){
                $order->invoice_amount = $this->order_amount($order);
                $list[] = $order;
            }
        }

        return $list;
    }

    private function create_invoice_from_orders(
        $orders,
        $invoice_offset,
        $invoice_number_override = NULL,
        $invoice_title_override = NULL
    ){
        $this->invoice_create_error = '';
        if(empty($orders)){
            $this->invoice_create_error = 'No AWB was available for invoice creation.';
            return 0;
        }

        $login_id = $orders[0]->login_id;
        $customer = $this->supportmodel->find_col(
            'registration',
            'company,address,state,pincode,gst,gstpercentage,wallet',
            $login_id
        );

        if(empty($customer)){
            $this->invoice_create_error = 'Customer data was not found.';
            return 0;
        }

        $lr = array();
        $amount = 0;
        $paid = 0;

        foreach($orders as $order){
            if($order->login_id != $login_id){ continue; }
            if($this->already_billed($order->lrnum)){ continue; }

            $lr[] = $order->lrnum;
            $amount += $this->order_amount($order);
            $wallet_condition = "login_id='".\Config\Database::connect()->escapeString($login_id)."' and amount<0 and reason like '%".$this->db->escape_like_str($order->lrnum)."%'";
            $wallet_paid = str_replace('-', '', $this->supportmodel->wallet($wallet_condition));
            if(empty($wallet_paid)){ $wallet_paid = 0; }
            $paid += round($wallet_paid, 2);
        }

        if(empty($lr)){
            $this->invoice_create_error = 'Selected AWB is already billed.';
            return 0;
        }
        if($amount <= 0){
            $this->invoice_create_error = 'Invoice amount must be greater than zero.';
            return 0;
        }

        $manual_invoice_no = $invoice_number_override !== NULL
            ? trim($invoice_number_override)
            : trim((string)$this->masterPost('invoice_no'));
        if($manual_invoice_no === ''){
            $this->invoice_create_error = 'Invoice number is required.';
            return 0;
        }
        // Invoice number is intentionally free-form. Save exactly what the
        // user entered; only presence and duplicate validations are applied.
        $invoice_no = $manual_invoice_no;

        $title = $invoice_title_override !== NULL
            ? trim($invoice_title_override)
            : trim((string)$this->masterPost('title'));
        if(empty($title)){ $title = $this->invoice_title(); }

        if($this->supportmodel->getRows('b2b_billing', array('invoice_no'=>$invoice_no, 'title'=>$title)) > 0){
            $this->invoice_create_error = 'Invoice number '.$title.$invoice_no.' already exists.';
            return 0;
        }

        $unpaid = round($amount, 2) - round($paid, 2);

        $post = array();
        $post['login_id'] = $login_id;
        $post['lr'] = implode(',', $lr);
        $post['invoice_no'] = $invoice_no;
        $post['title'] = $title;
        $post['start_date'] = $this->date_value('from_date', date('Y-m-d'));
        $post['end_date'] = $this->date_value('invoice_date', date('Y-m-d'));
        $post['due_date'] = $this->date_value('due_date', date('Y-m-d'));
        $post['amount'] = round($amount, 2);
        $post['paid'] = round($paid, 2);
        $post['unpaid'] = round($unpaid, 2);
        $post['status'] = ($unpaid <= 0) ? 'Paid' : 'Unpaid';
        $post['company'] = $customer->company;
        $post['address1'] = trim($customer->address.', '.$customer->state.'- '.$customer->pincode);
        $post['state'] = $customer->state;
        $post['gst'] = $customer->gst;
        $post['note'] = trim((string)$this->masterPost('note'));
        // Newly generated customer invoices are published immediately so
        // they are visible in the client panel at billing/b2b/all.
        $post['live'] = '1';
        $post['add_by'] = session()->get('admin_user')->userName;

        $id = $this->supportmodel->insert('b2b_billing', $post);
        if(!$id){
            $db_error = \Config\Database::connect()->error();
            log_message('error', 'Invoice creation failed: '.json_encode($db_error));
            $this->invoice_create_error = 'Database could not save the invoice. Please check the application log.';
            return 0;
        }

        $post['id'] = $id;
        $this->save_invoice_activity('INSERT', NULL, $post);
        if(is_array($this->billed_lr_lookup)){
            foreach($lr as $billed_lr){
                $this->billed_lr_lookup[trim($billed_lr)] = TRUE;
            }
        }

        return $id;
    }

    private function save_invoice_activity($action, $old_data = NULL, $new_data = NULL){
        $admin_user = session()->get('admin_user');
        $activity_data = array(
            'user_id' => session()->get('admin_login_id'),
            'user_name' => !empty($admin_user->userName) ? $admin_user->userName : '',
            'module_name' => 'B2B Invoice',
            'action_type' => $action,
            'old_data' => $old_data === NULL ? NULL : json_encode((array)$old_data),
            'new_data' => $new_data === NULL ? NULL : json_encode((array)$new_data),
            'ip_address' => $this->request->getIPAddress(),
            'created_at' => date('Y-m-d H:i:s')
        );
       $this->supportmodel->save_activity_log($activity_data);
    }

    private function already_billed($lr){
        $lookup = $this->billed_lr_lookup();
        return isset($lookup[trim((string)$lr)]);
    } 

    private function billed_lr_lookup(){
        if(is_array($this->billed_lr_lookup)){
            return $this->billed_lr_lookup;
        }

        $this->billed_lr_lookup = array();
        $rows = $this->db->select('lr')->from('b2b_billing')->where("lr!=''", NULL, FALSE)->get()->getResult();
        foreach($rows as $row){
            foreach(explode(',', (string)$row->lr) as $lr){
                $lr = trim($lr);
                if($lr !== ''){ $this->billed_lr_lookup[$lr] = TRUE; }
            }
        }
        return $this->billed_lr_lookup;
    }

    private function order_amount($order){
        $total = (float)$order->lastpay;
        if($order->awb_status == 'RTO'){
            $total = 2 * $total;
            if($order->panel == 'Rivigo'){ $total += 150; }
        }
        return round($total, 2);
    }

    private function date_value($field, $default = ''){
        $value = trim((string)$this->masterPost($field));
        if($value === ''){ return $default; }

        $value = str_replace('/', '-', $value);
        $time = strtotime($value);
        if($time === false){ return $default; }

        return date('Y-m-d', $time);
    } 

    private function invoice_title(){
        if(date('m') > 3){
            return $this->wconfig->inv.'/'.date('Y').'-'.substr((date('Y') + 1), 2, 3).'/';
        }

        return $this->wconfig->inv.'/'.(date('Y') - 1).'-'.substr(date('Y'), 2, 3).'/';
    } 

    private function next_invoice_no(){
        $row = $this->db
            ->select('MAX(CAST(invoice_no AS UNSIGNED)) AS invoice_no', FALSE)
            ->get('b2b_billing')
            ->getRow();
        if($row && is_numeric($row->invoice_no)){ return (int)$row->invoice_no + 1; }
        return 1;
    }

    private function multiple_invoice_title(){
        $start_year = (int)date('Y');
        if((int)date('m') <= 3){ $start_year--; }

        return 'PAF-D/' 
            .substr((string)$start_year, -2)
            .'-'
            .substr((string)($start_year + 1), -2)
            .'/';
    }

    private function bank_label(){
        $account = !empty($this->wconfig->bank) ? $this->wconfig->bank : '';
        if(empty($account)){ return 'Bank Details'; }
        return 'A/C ('.$account.')';
    }

    private function flash($message, $class){
        session()->setFlashdata('error', $message);
        session()->setFlashdata('error_class', $class);
    }
}
