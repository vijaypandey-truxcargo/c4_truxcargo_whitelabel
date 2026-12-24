<?php
include 'Secure.php';
class TrackingExceptionReport extends Secure{
    function __construct() {
        parent::__construct();
    }
    
    public function index($count = 0)
    {
        $this->load->view('admin/header',['page_title'=>'Tracking Exception Report']);
 
         $awb = $this->input->post('awb');
        $event_code = $this->input->post('event_code');
        $event_desc = $this->input->post('event_desc');
        $date = $this->input->post('date');

        $user_id = $this->session->userdata('user_id');
        $role    = $this->session->userdata('admin_user')->role;
      
        if (!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))) {
    
            $this->session->set_userdata('apply', 'apply');

            $this->session->set_userdata('filter_awb',$awb);
            $this->session->set_userdata('filter_event_code',$event_code);
            $this->session->set_userdata('filter_event_desc',$event_desc);
            $this->session->set_userdata('filter_date',$date); 

            if ($date == 'Custom Range') {

                $this->session->set_userdata('date1',$this->input->post('date1'));
                $this->session->set_userdata('date2',$this->input->post('date2'));
            }
        }

         $filter_awb = $this->session->userdata('filter_awb');
    
        $filter_event_code = $this->session->userdata('filter_event_code');
        $filter_event_desc = $this->session->userdata('filter_event_desc');
        $filter_date = $this->session->userdata('filter_date');
        $date1 = $this->session->userdata('date1');
        $date2 = $this->session->userdata('date2');

        $condition = "entry_type='NDR'";
        
        // $condition .= " AND NOT EXISTS (
        //     SELECT 1 FROM order_waybills AS delivered_order
        //     WHERE delivered_order.lrnum = tracking_exception_report.awb_no
        //       AND delivered_order.awb_status = 'Delivered'
        // )";
         $condition .= " AND NOT EXISTS (
            SELECT 1 FROM order_waybills AS delivered_order
            WHERE delivered_order.lrnum = CONVERT(tracking_exception_report.awb_no USING utf8) COLLATE utf8_general_ci
              AND delivered_order.login_id = tracking_exception_report.login_id
              AND delivered_order.awb_status = 'Delivered'
        )";

        /*
        |--------------------------------------------------------------------------
        | SUPERADMIN (1) & ADMIN (2)
        |--------------------------------------------------------------------------
        */
        if($role != 1 && $role != 2)
        {
            $customer_ids = array();

            $customers = $this->supportmodel->search_all(
                'registration',
                array('cs_person' => $user_id)
            );

          
            if(!empty($customers))
            {
                foreach($customers as $row)
                {
                    $customer_ids[] = $row->id;
                }
            }

            if(!empty($customer_ids))
            {
                $condition .= " AND login_id IN (".implode(',',$customer_ids).")";
            }
            else
            {
                // Agar koi customer assign nahi hai
                $condition .= " AND 1=0";
            }
        }

        if (!empty($filter_awb)) {
            $condition .= " AND awb_no LIKE '%".$filter_awb."%'";
        }

        if (!empty($filter_event_code)) {
            $condition .= " AND event_code LIKE '%".$filter_event_code."%'";
        }

        if (!empty($filter_event_desc)) {
            $condition .= " AND event_desc LIKE '%".$filter_event_desc."%'";
        }

        if (!empty($filter_date) && $filter_date != 'All') {

            if ($filter_date == 'Custom Range') {

                if (!empty($date1) && !empty($date2)) {
                    $condition .= " AND DATE(created_date) BETWEEN '".$date1."' AND '".$date2."'";
                }

            } else {

                $condition .= $this->condition($filter_date,'created_date');
            }
        }

        $config = array();

        $config["base_url"] = base_url("admin/TrackingExceptionReport/index");
        
        $config["total_rows"] = count(
            $this->supportmodel->show_condition(
                'tracking_exception_report',
                'DESC',
                $condition
            )
        ); 

        $config["per_page"] = 20;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;

        $data['res'] = $this->db->where($condition)
            ->order_by("COALESCE(STR_TO_DATE(event_datetime, '%d/%m/%Y %h:%i %p'), STR_TO_DATE(created_date, '%Y-%m-%d %H:%i:%s'))", 'ASC', false)
            ->order_by('id', 'ASC')
            ->limit($config['per_page'], (int) $page)
            ->get('tracking_exception_report')->result();

        $this->load->model('Ndr_comment_model', 'ndr_comments');
        $data['unread_counts'] = $this->ndr_comments->unread_counts($data['res'], $user_id);


        $data["links"] = $this->pagination->create_links();

        $data['filter_awb'] = $filter_awb;
        $data['filter_event_code'] = $filter_event_code;
        $data['filter_event_desc'] = $filter_event_desc;
        $data['filter_date'] = $filter_date;
        $data['date1'] = $date1;
        $data['date2'] = $date2;

        $this->load->view('admin/tracking_exception_report',$data);

        $this->load->view('admin/footer');
    }

     public function cs_overview()
    {
        $admin = $this->session->userdata('admin_user');
        if (!$admin) return redirect('admin/login');
        $this->load->model('Ndr_cs_model', 'ndr_cs');
        $restricted = in_array((int)$admin->role, [1,2], true) ? null : (int)$this->session->userdata('user_id');
        $data['summary'] = $this->ndr_cs->summary($restricted);
        $data['selected_cs'] = null;
        if ($this->input->get('cs') !== null) {
            $csId = (int)$this->input->get('cs');
            if ($restricted !== null && $csId !== $restricted) {
                show_error('You cannot access this CS assignment.', 403);
                return;
            }
            foreach ($data['summary'] as $row) if ((int)$row->cs_id === $csId) $data['selected_cs'] = $row;
            if (!$data['selected_cs']) {
                show_404();
                return;
            }
            $state = (string)$this->input->get('state');
            $data['selected_state'] = in_array($state, ['Open','Pending','Closed'], true) ? $state : 'All';
            $offset = max(0,(int)$this->input->get('offset'));
            $data['filters'] = [];
            foreach (['customer','service','lr'] as $field) {
                $value = $this->input->get($field);
                $data['filters'][$field] = is_string($value) ? trim($value) : '';
            }
            $list = $this->ndr_cs->lr_list($csId, $data['selected_state'], $offset, 20, $data['filters']);
            $data['res'] = $list['rows'];
            $data['total'] = $list['total'];
            $data['offset'] = $offset;
            $this->load->model('Ndr_comment_model', 'ndr_comments');
            $data['unread_counts'] = $this->ndr_comments->unread_counts($data['res'], $this->session->userdata('user_id'));
        }
        $this->load->view('admin/header', ['page_title'=>'CS NDR Overview']);
        $this->load->view('admin/ndr_cs_overview', $data);
        $this->load->view('admin/footer');
    }

    public function export()
    {
        $admin = $this->session->userdata('admin_user');
        if (!$this->session->userdata('user_id') || !$admin) {
            return redirect('admin/login');
        }

        // Export the complete NDR history, including delivered shipments.
        $this->db->where('entry_type', 'NDR');
        if (!in_array((int) $admin->role, [1, 2], true)) {
            $customers = $this->supportmodel->search_all('registration', [
                'cs_person' => $this->session->userdata('user_id')
            ]);
            $customerIds = array_map(function ($customer) {
                return (int) $customer->id;
            }, $customers ?: []);
            if ($customerIds) {
                $this->db->where_in('login_id', $customerIds);
            } else {
                $this->db->where('1=0', null, false);
            }
        }
        $rows = $this->db
            ->order_by("COALESCE(STR_TO_DATE(event_datetime, '%d/%m/%Y %h:%i %p'), STR_TO_DATE(created_date, '%Y-%m-%d %H:%i:%s'))", 'ASC', false)
            ->order_by('id', 'ASC')
            ->get('tracking_exception_report')->result();

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="all-ndr-'.date('Y-m-d').'.csv"');
        $stream = fopen('php://output', 'w');
        fwrite($stream, "\xEF\xBB\xBF");
        fputcsv($stream, ['AWB', 'Customer', 'Vendor', 'Event Code', 'Event Description', 'Event Date', 'Expected Date', 'Delivery Date', 'Comments', 'Status', 'Created Date']);
        $fields = ['awb_no', 'customer_name', 'vendor_name', 'event_code', 'event_desc', 'event_datetime', 'expected_date', 'delivery_date', 'comments', 'status', 'created_date'];
        foreach ($rows as $row) {
            $values = [];
            foreach ($fields as $field) {
                $value = (string) ($row->$field ?? '');
                // Prevent spreadsheet formulas in exported customer-entered text.
                if (preg_match('/^[\s]*[=+@-]/u', $value)) $value = "'".$value;
                $values[] = $value;
            }
            fputcsv($stream, $values);
        }
        fclose($stream);
    }

    public function download_document($id = 0, $file = '')
    {
        $admin = $this->session->userdata('admin_user');
        if (!$admin || !$this->session->userdata('user_id')) return redirect('admin/login');
        $record = $this->supportmodel->find('tracking_exception_report', (int)$id);
        if (!$record || !preg_match('/^[a-f0-9]{32}\.(pdf|png|jpg|jpeg|bmp)$/D', $file)) {
            show_404();
            return;
        }
        if (!in_array((int)$admin->role, [1, 2], true)) {
            $customer = $this->supportmodel->find('registration', $record->login_id);
            if (!$customer || (string)$customer->cs_person !== (string)$this->session->userdata('user_id')) {
                show_error('You cannot access this document.', 403);
                return;
            }
        }
        foreach (json_decode($record->comments ?? '', true) ?: [] as $comment) {
            $attachment = $comment['attachment'] ?? [];
            if (($attachment['file'] ?? '') === $file && is_file(APPPATH.'cache/ndr_documents/'.$file)) {
                $this->load->helper('download');
                return force_download($attachment['name'], file_get_contents(APPPATH.'cache/ndr_documents/'.$file));
            }
        }
        show_404();
    }

    public function view_awb()
    {

        $lrn = $this->input->post('awb');

        $base_url = rtrim(base_url(), '/');
        $track_url = $base_url . "/api/truxapi/tracking/" . trim($lrn);

        $ch = curl_init($track_url);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
        curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);

        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);

        $track_history = [];
        if (!empty($data['data']['scaninfo'])) {
            $track_history = $data['data']['scaninfo'];
        }
        
        echo '<div class="modal-header">
                <h4 class="modal-title">Tracking History - '.$lrn.'</h4>
            </div>';

        echo '<div class="modal-body">';
        echo '<table class="table table-bordered">';
        echo '<thead>
                <tr>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Location</th>
                    <th>Remark</th>
                </tr>
            </thead>';
        echo '<tbody>';

        if (!empty($track_history)) {
            foreach ($track_history as $track) {
                echo '<tr>
                        <td>'.($track['date'] ?? '').'</td>
                        <td>'.($track['status'] ?? '').'</td>
                        <td>'.($track['location'] ?? '').'</td>
                        <td>'.($track['remark'] ?? '').'</td>
                    </tr>';
            }
        } else {
            echo '<tr>
                    <td colspan="4" class="text-center">No History Found</td>
                </tr>';
        }

        echo '</tbody>';
        echo '</table>';
        echo '</div>';
    }
    
    public function send_mail()
    {
        $login_id = $this->input->post('login_id');

        if (empty($login_id)) {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => false, 'message' => 'Login ID is required.']));
            return;
        }

        // User Details
        $user = $this->supportmodel->search('registration', ['id' => $login_id]);

        if (empty($user)) {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => false, 'message' => 'User not found.']));
            return;
        }

        // Testing
        $email = $user->email;
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => false, 'message' => 'Customer email is missing or invalid.']));
            return;
        }
        // $email = "vijay.pandey@truxcargo.com"; 

        $this->load->helper('email_configuration');

        $message = '
            <html>
            <body style="font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#333;">

                <p>Dear Customer,</p>

                <p>
                    Your shipment or shipments booked with us has an exception.
                    We request you to please refer to the exception remarks and
                    provide us with the details requested.
                </p>

                <p>
                    Please reach out to your Customer Service representative for
                    further help and support so that our Customer Service team can
                    assist you in coordinating this delivery.
                </p>

                <br>

                <p>
                    Regards,<br>
                    <strong>PRAKASH AIR FREIGHT INDIA PVT LTD</strong>
                </p>

            </body>
            </html>
        ';

        $sent = send_configured_email($email, 'Shipment Exception Notification', $message);

        if ($sent) {
              $this->activitylogger->log(
                'Tracking Exception Report',
                'SEND MAIL',
                $login_id,
                null,
                array(
                    'customer_id' => $login_id,
                    'customer_name' => isset($user->name) ? $user->name : '',
                    'email' => $email,
                    'subject' => 'Shipment Exception Notification'
                )
            ); 

            $this->output->set_content_type('application/json')->set_output(json_encode([
                'status' => true, 'message' => 'Mail accepted by server. Please check the customer inbox and spam folder.'
            ]));

        } else {
 
            log_message('error', 'Shipment exception email failed for customer ID '.(int) $login_id.'.');
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'status' => false, 'message' => 'Mail sending failed. Please check the application logs and email configuration.'
            ]));
        }
    }


}