<?php
include 'Secure.php';

class TicketingNdr extends Secure{

    function __construct() {
        parent::__construct();
    } 

       public function index($count = 0)
    {
        if ($count === 'all') {
            $count = 0;
            $this->session->unset_userdata('apply');
        }
    
        $this->load->view('admin/header', ['page_title' => 'All Ticketing']);
    
        $config = [];
        $config["base_url"] = base_url("admin/TicketingNdr/index");
    
        // $condition = "ter.entry_type = 'EDD'";
        $condition = "ter.entry_type = 'EDD' and ow.awb_status != 'Delivered'";
    
        if (!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))) {
    
            $this->session->set_userdata('apply', 'apply');
    
            $login_id = $this->input->post('login_id') ?? $this->session->userdata('login_id');
    
            if (!empty($login_id) && $login_id != 'All') {
    
                $this->session->set_userdata('login_id', $login_id);
    
                $condition .= " AND ow.login_id = '".$login_id."'";
    
            } else {
    
                $this->session->unset_userdata('login_id');
            }
    
            $lrn = $this->input->post('lrn') ?? $this->session->userdata('lrn');
    
            if (!empty($lrn)) {
    
                $this->session->set_userdata('lrn', $lrn);
    
                $lrnums = preg_split('/\s+/', trim($lrn));
    
                $lr_list = implode("','", array_map('trim', $lrnums));
    
                $condition .= " AND ter.awb_no IN ('".$lr_list."')";
    
            } else {
    
                $this->session->unset_userdata('lrn');
            }
    
            $status = $this->input->post('status') ?? $this->session->userdata('status');
    
            if (!empty($status) && $status != 'All') {
    
                $this->session->set_userdata('status', $status);
    
                $condition .= " AND ter.status = '".$status."'";
    
            } else {
    
                $this->session->unset_userdata('status');
            }
    
            $date = $this->input->post('date') ?? $this->session->userdata('date');
    
            if (!empty($date)) {
    
                $this->session->set_userdata('date', $date);
    
                if ($date == 'Custom Range') {
    
                    $date1 = $this->input->post('date1') ?? $this->session->userdata('date1');
    
                    $date2 = $this->input->post('date2') ?? $this->session->userdata('date2');
    
                    $this->session->set_userdata([
                        'date1' => $date1,
                        'date2' => $date2
                    ]);
    
                    $condition .= " AND DATE(ter.created_date) BETWEEN '".$date1."' AND '".$date2."'";
    
                } else {
    
                    $condition .= $this->condition($date, 'ter.created_date');
    
                    $this->session->unset_userdata(['date1', 'date2']);
                }
            }
    
        } else {
    
            $this->session->unset_userdata([
                'lrn',
                'status',
                'login_id',
                'date',
                'date1',
                'date2'
            ]);
        }
    
        $config["total_rows"] = $this->supportmodel->getRows_inner(
            'tracking_exception_report AS ter',
            'order_waybills AS ow',
            'ter.id',
            'ter.awb_no = ow.lrnum',
            $condition
        );
    
        $config["per_page"] = 10;
    
        $config["uri_segment"] = 4;
    
        $this->pagination->initialize($config);
    
        $page = is_numeric($count) ? max(0, (int) $count) : 0;
    
        $data["count"] = $count;
    
        $data["links"] = $this->pagination->create_links();
    
        $data['res'] = $this->supportmodel->show_limit_inner( 'tracking_exception_report AS ter', 'order_waybills AS ow', 'ter.*, ow.panel, ow.d_mode as mode, ow.awb_status', $config["per_page"], $page, 'ter.id', 'DESC', 'ter.awb_no = ow.lrnum', $condition );
        
        $data['user'] = function ($id) {
    
            $regis = $this->supportmodel->find_col(
                'registration',
                'first,last,code',
                $id
            );
    
            return $regis
            ? html_escape($regis->first.' '.$regis->last).'<br><b>'.html_escape($regis->code).'</b>'
            : 'NA';
        };
    
        $data['key'] = $this->supportmodel->select_rows(
            'registration',
            'id,first,last,code',
            'ASC'
        );
    
        $this->load->view('admin/ticketing_ndr', $data);
    
        $this->load->view('admin/footer');
    } 
    
    
     public function reply()
    {
        $id = $this->input->post('id');

        $data = $this->supportmodel->find('tracking_exception_report',$id);

        if (!$data) {

            echo '<div class="modal-body text-center text-danger">
                    <strong>No record found!</strong>
                  </div>';

            return;
        }

        $currentStatus = in_array($data->status, ['Open', 'Pending', 'Close'], true) ? $data->status : 'Open';
        $recordDelay = $data->delay_reason ?? '';
        $selectedDelay = in_array($recordDelay, ['Consignor', 'Vendor', 'Consignee', 'Any approval'], true) ? $recordDelay : '';

        echo '
        <div class="modal-header">

            <button type="button" class="close" data-dismiss="modal">
                &times;
            </button>

            <h4 class="modal-title">
                <strong>
                    Tracking Number : '.html_escape($data->awb_no).'
                </strong>
            </h4>

        </div>

        <div class="modal-body">

            <div class="row">

                <div class="col-md-12">

                    <label>Status</label>

                    <select class="form-control" name="status" id="status">

                        <option value="Open"'.($currentStatus === 'Open' ? ' selected' : '').'>Open</option>

                        <option value="Pending"'.($currentStatus === 'Pending' ? ' selected' : '').'>Pending</option>

                        <option value="Close"'.($currentStatus === 'Close' ? ' selected' : '').'>Close</option>

                    </select>

                </div>

                <div class="col-md-12 mt-20" id="delay-wrapper" style="display:'.($currentStatus === 'Close' ? 'none' : 'block').';">
                    <label>Delay</label>
                    <select class="form-control" name="delay" id="delay">
                        <option value="">Select Delay</option>
                        <option value="Consignor"'.($selectedDelay === 'Consignor' ? ' selected' : '').'>Consignor</option>
                        <option value="Vendor"'.($selectedDelay === 'Vendor' ? ' selected' : '').'>Vendor</option>
                        <option value="Consignee"'.($selectedDelay === 'Consignee' ? ' selected' : '').'>Consignee</option>
                        <option value="Any approval"'.($selectedDelay === 'Any approval' ? ' selected' : '').'>Any approval</option>
                    </select>
                </div>

                <div class="col-md-12 mt-20">

                    <label>Comment</label>

                    <textarea class="form-control" id="comment"></textarea>

                </div>

            </div>

        </div>

        <div class="modal-footer">

            <input type="button"
                   onclick="submitComment('.(int)$id.')"
                   value="Submit"
                   class="btn btn-primary">

            <button type="button"
                    class="btn btn-danger"
                    data-dismiss="modal">
                    Close
            </button>

        </div>';
        echo "<script>
            $('#delay-wrapper').closest('.modal-content').find('#status').off('change.ndrDelay').on('change.ndrDelay', function(){
                $('#delay-wrapper').toggle(this.value !== 'Close');
            });
        </script>";
    }

    public function submit()
    { 
        $user = $this->session->userdata('admin_user');

        $id = $this->input->post('id');

        $record = $this->supportmodel->find(
            'tracking_exception_report',
            $id
        );

        if (empty($record)) {
            echo 'Record not found.';
            return;
        }

        if (!$this->db->field_exists('delay_reason', 'tracking_exception_report')) {
            $this->output->set_status_header(500);
            echo 'Database column "delay_reason" is missing. Please check the tracking_exception_report table.';
            return;
        }

        $old_comments = [];

        if (!empty($record->comments)) {

            $old_comments = json_decode($record->comments,true);

            if (!is_array($old_comments)) {
                $old_comments = [];
            }
        }

        $status = trim((string)$this->input->post('status'));
        $allowedStatuses = ['Open', 'Pending', 'Close'];
        if (!in_array($status, $allowedStatuses, true)) {
            $status = 'Open';
        }

        $delay = trim((string)$this->input->post('delay'));
        $allowedDelays = ['Consignor', 'Vendor', 'Consignee', 'Any approval'];
        if ($status === 'Close' || !in_array($delay, $allowedDelays, true)) {
            $delay = '';
        }

        $new_entry = [
            'time'=>date('Y-m-d H:i:s'),
            'updated_by'=>$user->userName,
             'author_type'=>'support',
            'comment'=>$this->input->post('comment')
        ];

        array_unshift($old_comments,$new_entry);

        $final_json = json_encode($old_comments);

        $update = [
            'comments'=>$final_json,
            'updated_by'=>$user->userName,
            'status'=>$status,
            'delay_reason'=>$delay
        ];

        $res = $this->supportmodel->update(
            'tracking_exception_report',
            $update,
            $id
        );

        if($res){

            $previousComment = '';
            if (!empty($old_comments[1]['comment'])) {
                $previousComment = $old_comments[1]['comment'];
            }

            $this->activitylogger->log(
                'Tracking Exception Report',
                'ADD COMMENT',
                $id,
                array(
                    'status' => isset($record->status) ? $record->status : '',
                    'comment' => $previousComment,
                    'delay_reason' => isset($record->delay_reason) ? $record->delay_reason : ''
                ),
                array(
                    'status' => $update['status'],
                    'comment' => $new_entry['comment'],
                    'delay_reason' => $update['delay_reason']
                )
            );

            echo 'Successfully Updated.';

        } else {

            echo 'something went wrong.';
        }
    }

    public function view_comment()
    {
        $id = $this->input->post('id');

        $data = $this->supportmodel->find(
            'tracking_exception_report',
            $id
        );

        if (!$data) {

            echo '<div class="modal-body text-center text-danger">
                    <strong>No record found!</strong>
                  </div>';

            return;
        }
        
        $admin = $this->session->userdata('admin_user');
        $customer = $this->supportmodel->find('registration', $data->login_id);
        if (!$admin || (!in_array((int)$admin->role, [1, 2], true)
            && (!$customer || (string)$customer->cs_person !== (string)$this->session->userdata('user_id')))) {
            show_error('You cannot access these comments.', 403);
            return;
        }
        $this->load->model('Ndr_comment_model', 'ndr_comments');
        $this->ndr_comments->mark_read($data, $customer, $this->session->userdata('user_id'));
        $comments = json_decode($data->comments);

        echo '
        <div class="modal-header"
             style="background:#f8f9fa;border-bottom:1px solid #ddd;">

            <button type="button"
                    class="close"
                    data-dismiss="modal"
                    style="color:red;font-size:28px;">
                    ×
            </button>

            <h4 class="modal-title">
                Tracking : <strong>'.$data->awb_no.'</strong>
            </h4>

        </div>

        <div class="modal-body"
             style="max-height:400px;overflow-y:auto;">';

        if (!empty($comments)) {

            echo '
            <table class="table table-hover table-striped">

                <thead>

                    <tr>
                        <th>#</th>
                        <th>Updated By</th>
                        <th>Time</th>
                        <th>Comment</th>
                    </tr>

                </thead>

                <tbody>';

            $i = 1;

            foreach ($comments as $c) {

                if (!empty($c->comment)) {

                    echo '
                    <tr>

                        <td>'.$i++.'</td>

                        <td>'.$c->updated_by.'</td>

                        <td>'.date('d M Y h:i A',strtotime($c->time)).'</td>

                       
                        <td>'.$c->comment.
                            (!empty($c->attachment->file) ? '<br><a href="'.html_escape(base_url('admin/TrackingExceptionReport/download_document/'.(int)$data->id.'/'.rawurlencode($c->attachment->file))).'">Download '.html_escape($c->attachment->name ?? 'document').'</a>' : '').'</td>


                    </tr>';
                }
            }

            echo '
                </tbody>

            </table>';

        } else {

            echo '<p>No comments available.</p>';
        }

        echo '
        </div>

        <div class="modal-footer">

            <button type="button"
                    class="btn btn-danger"
                    data-dismiss="modal">
                    Close
            </button>

        </div>';
    }

    public function export_ticket_ndr()
    {
        $condition = "entry_type='EDD'";

        $data = $this->supportmodel->show_condition(
            'tracking_exception_report',
            'DESC',
            $condition
        );

        $filename = 'edd_report_'.date('Ymd_His').'.csv';

        header('Content-Type: text/csv');

        header(
            'Content-Disposition: attachment; filename="'.$filename.'"'
        );

        $output = fopen('php://output','w');

        fputcsv($output,[
            'AWB',
            'Customer Name',
            'Vendor',
            'Event Code',
            'Event Desc',
            'Expected Date',
            'Delivery Date',
            'Created Date',
            'Status'
        ]);

        foreach ($data as $row) {

            fputcsv($output,[
                $row->awb_no,
                $row->customer_name,
                $row->vendor_name,
                $row->event_code,
                $row->event_desc,
                $row->expected_date,
                $row->delivery_date,
                $row->created_date,
                $row->status
            ]);
        }

        fclose($output);

        exit;
    }
    
    public function send_ticket_mail()
    {
        $id = $this->input->post('id');

        $data = $this->supportmodel->find(
            'tracking_exception_report',
            $id
        ); 

        if (!$data) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status' => false,
                    'message' => 'No record found.' 
                ])); 
            return;
        } 

        $cus_details = $this->supportmodel->find_col(
            'registration',
            'email,company,first,last',
            $data->login_id
        );

        if (empty($cus_details) || empty($cus_details->email)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status' => false,
                    'message' => 'Customer email not found.'
                ]));
            return;
        } 

        $awb_no = htmlspecialchars((string)($data->awb_no ?? ''), ENT_QUOTES, 'UTF-8');
        $reason = htmlspecialchars((string)($data->event_desc ?? 'N/A'), ENT_QUOTES, 'UTF-8');
        $this->load->helper('email_configuration');

        $message = "
        <p>Dear Customer,</p>
        
        <p>
            Your shipment was undelivered due to the following reason:
           <strong>{$reason}</strong>,
            resulting in a delivery delay.
        </p>
        
        <p>
            (as discussed, REFUSED TO ACCED, CONSIGNEE NOT AVAILABLE, NO SUCH CONSIGNEE,
            ADDRESS INCORRECT &amp; OFF /RES CLOSED) if any other reason needs to be
            captured pls advice.
        </p>
        
        <p>Please provide an alternate address and contact number for the delivery at the earliest.</p>
        
        <p><strong>Delayed Delivery Notification</strong></p>
        
        <br>
        
        <p>
            Regards,<br>
            <strong>PRAKASH AIR FREIGHT INDIA PVT LTD</strong><br>
        </p>
        ";

        $sent = send_configured_email(
            $cus_details->email,
            'Delayed Delivery Notification - '.(string) ($data->awb_no ?? ''),
            $message
        );

        if ($sent) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status' => true,
                    'message' => 'Mail sent successfully.'
                ]));
            return;
        }

        log_message('error', 'Delayed delivery notification email failed for tracking exception ID '.(int) $id.'.');

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status' => false,
                'message' => 'Mail could not be sent.'
            ]));
    }

}