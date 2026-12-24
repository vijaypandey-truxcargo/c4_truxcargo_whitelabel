<?php include 'Secure.php';
class ExceptionNdr extends Secure{
    function __construct() {
        parent::__construct();       
    }
   public function index($count=0)
    {
        $this->upper('NDR & Exceptions');

        if($count==='all'){
            $count = 0;

            $this->session->unset_userdata('filter_awb');
            $this->session->unset_userdata('filter_event_code');
            $this->session->unset_userdata('filter_event_desc');
            $this->session->unset_userdata('filter_date');
            $this->session->unset_userdata('date1');
            $this->session->unset_userdata('date2');
        }

        $condition= "login_id='".$this->session->userdata('login_id')."'";

        if(!empty($this->input->post('awb'))){
            $filter_awb = $this->input->post('awb');
            $this->session->set_userdata('filter_awb',$filter_awb);
        }else{
            $filter_awb = $this->session->userdata('filter_awb');
        }

        if(!empty($filter_awb)){
            $condition .= " AND awb_no LIKE '%".$filter_awb."%'";
        }


        if(!empty($this->input->post('event_code'))){
            $filter_event_code = $this->input->post('event_code');
            $this->session->set_userdata('filter_event_code',$filter_event_code);
        }else{
            $filter_event_code = $this->session->userdata('filter_event_code');
        }

        if(!empty($filter_event_code)){
            $condition .= " AND event_code LIKE '%".$filter_event_code."%'";
        }

        if(!empty($this->input->post('event_desc'))){
            $filter_event_desc = $this->input->post('event_desc');
            $this->session->set_userdata('filter_event_desc',$filter_event_desc);
        }else{
            $filter_event_desc = $this->session->userdata('filter_event_desc');
        }

        if(!empty($filter_event_desc)){
            $condition .= " AND event_desc LIKE '%".$filter_event_desc."%'";
        }

        /*
        |--------------------------------------------------------------------------
        | DATE FILTER
        |--------------------------------------------------------------------------
        */

        if(!empty($this->input->post('date'))){
            $filter_date = $this->input->post('date');
            $this->session->set_userdata('filter_date',$filter_date);
        }else{
            $filter_date = $this->session->userdata('filter_date');
        }

        $date1 = $this->session->userdata('date1');
        $date2 = $this->session->userdata('date2');

        if($filter_date!='All' && !empty($filter_date)){

            if($filter_date=='Custom Range'){

                if(!empty($this->input->post('date1'))){
                    $date1 = $this->input->post('date1');
                    $this->session->set_userdata('date1',$date1);
                }

                if(!empty($this->input->post('date2'))){
                    $date2 = $this->input->post('date2');
                    $this->session->set_userdata('date2',$date2);
                }

                if(!empty($date1) && !empty($date2)){
                    $condition .= " AND DATE(created_date) BETWEEN '".$date1."' AND '".$date2."'";
                }

            }else{
                $condition .= $this->condition($filter_date,'created_date');
            }
        }

        $config = array();

        $total = count(
            $this->supportmodel->show_condition(
                'tracking_exception_report',
                'DESC',
                $condition
            )
        );

        $per = 10;

        $config["base_url"] = base_url()."ExceptionNdr/index";

        $config["total_rows"] = $total;

        $config["per_page"] = $per;

        $config["uri_segment"] = 3;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

        $key["count"] = $count;

        $key["links"] = $this->pagination->create_links();

        $key['res'] = $this->supportmodel->show_limit( 'tracking_exception_report', $config["per_page"], $page, 'DESC', $condition );
        $this->load->model('Ndr_comment_model', 'ndr_comments');
        $key['unread_counts'] = $this->ndr_comments->unread_counts($key['res'], $this->session->userdata('login_id'), true);

        $key['filter_awb'] = $filter_awb;
        $key['filter_event_code'] = $filter_event_code;
        $key['filter_event_desc'] = $filter_event_desc;
        $key['filter_date'] = $filter_date;
        $key['date1'] = $date1;
        $key['date2'] = $date2;

        $this->load->view('exception_ndr',$key);

        $this->load->view('footer');
    }

    public function export_exception()
    {
        $data = $this->supportmodel->show('tracking_exception_report', $order = 'DESC');

        $filename = 'Ndr&Exception_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv');

        header(
            'Content-Disposition: attachment; filename="' .
            $filename .
            '"'
        );

        $output = fopen('php://output', 'w');

        fputcsv($output, [
            '#',
            'AWB Number',
            'Customer Name',
            'vendor Name',
            'Event Code',
            'Event Description',
            'Entry Type',
            'Event Datetime',
            'Expected Date',
            'Comment',
            'Created AT'
        ]);

        $i = 1;

        foreach ($data as $row) {

            fputcsv($output, [

                $i++,

                $row->awb_no ?? '',

                $row->customer_name ?? '',
                $row->vendor_name    ?? '',
                $row->event_code ?? '',
                $row->event_desc ?? '',
                $row->entry_type ?? '',
                $row->event_datetime ?? '',
                $row->expected_date ?? '',
                $row->comments ?? '',

                $row->created_date ?? ''

            ]);
        }

        fclose($output);

        exit;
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

    public function view_comment()
    {
        $record = $this->supportmodel->find('tracking_exception_report', (int)$this->input->post('id'));
        if (!$record || (string)$record->login_id !== (string)$this->session->userdata('login_id')) {
            echo '<div class="modal-body">Request not found.</div>';
            return;
        }
        $customer = $this->supportmodel->find('registration', $record->login_id);
        $cs = !empty($customer->cs_person) ? $this->supportmodel->find('users', $customer->cs_person) : null;
        $this->load->model('Ndr_comment_model', 'ndr_comments');
        $this->ndr_comments->mark_read($record, $customer, $this->session->userdata('login_id'), true);
        $this->load->view('ndr_comment_details', [
            'record'=>$record, 'customer'=>$customer, 'cs'=>$cs,
            'comments'=>json_decode($record->comments ?? '', true) ?: []
        ]);
    }

    public function add_comment()
    {
        $id = (int)$this->input->post('id');
        $record = $this->supportmodel->find('tracking_exception_report', $id);
        $response = ['success'=>false];
        try {
            if (!$record || (string)$record->login_id !== (string)$this->session->userdata('login_id')) {
                throw new RuntimeException('Request not found.');
            }
            $text = trim((string)$this->input->post('comment'));
            $file = $_FILES['invoice_file'] ?? [];
            $hasFile = $file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
            if (($text === '' && !$hasFile) || strlen($text) > 10000) throw new RuntimeException('Add a message or document. Maximum message length is 10000 bytes.');
            $customer = $this->supportmodel->find('registration', $record->login_id);
            $entry = ['time'=>date('Y-m-d H:i:s'), 'updated_by'=>$customer->first ?? '', 'author_type'=>'customer', 'action'=>'CS_COMMENT', 'comment'=>html_escape($text ?: 'Document attached.')];
            if ($hasFile) $entry['attachment'] = $this->save_ndr_document($file);
            $comments = json_decode($record->comments ?? '', true);
            $comments = is_array($comments) ? $comments : [];
            array_unshift($comments, $entry);
            if (!$this->supportmodel->update('tracking_exception_report', ['comments'=>json_encode($comments), 'updated_by'=>$entry['updated_by'], 'status'=>'Open'], $id)) {
                throw new RuntimeException('Unable to save your comment. Please try again.');
            }
            $this->notify_ndr_cs($record, 'CS_COMMENT', $entry['time']);
            $response = ['success'=>true, 'message'=>'Your comment has been submitted to your assigned CS person.'];
        } catch (RuntimeException $e) {
            $response['message'] = $e->getMessage();
        }
        $response['csrf_hash'] = $this->security->get_csrf_hash();
        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }

    public function download_document($id = 0, $file = '')
    {
        $record = $this->supportmodel->find('tracking_exception_report', (int)$id);
        if (!$record || (string)$record->login_id !== (string)$this->session->userdata('login_id')
            || !preg_match('/^[a-f0-9]{32}\.(pdf|png|jpg|jpeg|bmp)$/D', $file)) {
            show_404();
            return;
        }
        foreach (json_decode($record->comments ?? '', true) ?: [] as $comment) {
            $attachment = $comment['attachment'] ?? [];
            $path = APPPATH.'cache/ndr_documents/'.$file;
            if (($attachment['file'] ?? '') === $file && is_file($path)) {
                $this->load->helper('download');
                return force_download($attachment['name'], file_get_contents($path));
            }
        }
        show_404();
    }

    public function reply()
    {
        $id = $this->input->post('id');
        $data = $this->supportmodel->find('tracking_exception_report',$id); 
        if (!$data || (string)$data->login_id !== (string)$this->session->userdata('login_id')) {
            echo 'NDR record not found.';
            return;
        }
        $num = $this->supportmodel->getRows('order_waybills',array('lrnum'=>$data->awb_no)); 
        $se='';
        if($num){
            $order = $this->supportmodel->search_col('order_waybills','panel',array('lrnum'=>$data->awb_no));
            if(strpos($order->panel, 'Bluedart')!==false){
                  $se = '<option value="AM">Mobile Change</option><option value="LM">Landmark Change</option><option value="BD_PDF">Update Paperwork by PDF</option>';
            }
            elseif (stripos($order->panel, 'Delhivery') !== false) {
                $se = '<option value="DEL_PHONE">Mobile Change</option><option value="DEL_ADDRESS">Address Change</option><option value="DEL_PDF">Update Paperwork by PDF</option>';
            }
            
        }
        if(empty($se)){
            $se = '<option value="CS_PHONE">Mobile Change</option><option value="CS_ADDRESS">Address Change</option><option value="CS_PDF">Update Paperwork by PDF</option>';
        }       
        echo '<div class="modal-header">
                <h4 class="modal-title" id="exampleModalCenterTitle"><b>Tracking ID : #'.$data->awb_no.'</b></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>               
            </div>';
        echo ' <div class="modal-body"> 
                   <div class="row rate_form">                                        
                        <div class="col-md-12">                         
                          <select class="form-select form-control" name="status" id="status" required="required">'.$se.'
                            </select>
                        </div>                       
                        <div class="col-md-12" id="t1" style="display:none"> 
                          <label class=" mt-4" id="c1" style="display:none">Add Comment</label>
                          <label class=" mt-4"  id="p1" style="display:none">Consignee Contact No</label>
                          <input type="text" class="form-control form-white" id="comment" name="comment">  
                          <span id="error" class="red"></span>
                        </div>  
                        <div class="col-md-12" id="paperwork-fields" style="display:none">
                            <label class="mt-4" for="invoice_file">Invoice Document (PDF, PNG, JPG, JPEG, BMP)</label>
                            <input type="file" class="form-control" id="invoice_file" name="invoice_file" accept=".pdf,.png,.jpg,.jpeg,.bmp">
                            <small id="paperwork-help">Maximum 20 MB.</small>
                            <span id="paperwork-error" class="red"></span>
                        </div>
                    </div>                
            </div>';
        echo ' <div class="modal-footer mt-2">                
                 <input type="button" class="btn btn-success btn-green-gradient lh-lg w-100" onclick="submit('.$data->id.')" value="Submit" >
            </div>';
        echo "<script>
            $(document).ready(function(){
                $('#status').change(function(e){
                e.preventDefault();
                var status = $('#status').val();
                document.getElementById('error').innerHTML= '';
                $('#paperwork-fields').toggle(status=='DEL_PDF' || status=='BD_PDF' || status=='CS_PDF');
                $('#paperwork-help').text(status!='DEL_PDF' ? 'Maximum 20 MB. Document will be emailed to your assigned CS for review.' : 'Maximum 20 MB. Existing order invoice details will be used.');
                $('#paperwork-error').text('');
                if(status=='DEL_PDF' || status=='BD_PDF' || status=='CS_PDF' || status=='Return' || status=='RTO' || status=='DT'  || status=='ED'){
                    $('#t1').css('display', 'none'); 
                }
                else if(status=='Reattempt' || status=='AM' || status=='DEL_PHONE' || status=='CS_PHONE')
                {
                    $('#t1').css('display', 'block');
                    $('#c1').css('display', 'none');
                    $('#p1').css('display', 'block'); 
                    if(status=='AM' || status=='DEL_PHONE' || status=='CS_PHONE'){
                        document.getElementById('p1').innerHTML= 'Mobile No.'; 
                    }
                }
                else { 
                    $('#t1').css('display', 'block'); 
                    $('#p1').css('display', 'none');
                    $('#c1').css('display', 'block'); 
                    if(status=='LM'){
                        document.getElementById('c1').innerHTML= 'LandMark'; 
                    } else if(status=='DEL_ADDRESS' || status=='CS_ADDRESS') {
                        document.getElementById('c1').innerHTML= 'New Consignee Address (same pincode)';
                    } else {
                        document.getElementById('c1').innerHTML= 'Add Comment';
                    }
                }
              }).trigger('change');
            });
           </script>  ";        
    }

    public function submit()
    {
        $id = (int)$this->input->post('id');
        $status = (string)$this->input->post('status');
        $value = trim((string)$this->input->post('comment'));
        $data = $this->supportmodel->find('tracking_exception_report', $id);
        if (!$data || (string)$data->login_id !== (string)$this->session->userdata('login_id')) {
            echo 'NDR record not found.';
            return;
        }
        $order = $this->supportmodel->search('order_waybills', ['lrnum'=>$data->awb_no, 'login_id'=>$data->login_id]);
        $panel = $order->panel ?? $data->vendor_name ?? '';
        $isDelhivery = stripos($panel, 'Delhivery') !== false;
        $isBluedart = stripos($panel, 'Bluedart') !== false;
        $actions = $isDelhivery
            ? ['DEL_PHONE'=>'Mobile Change', 'DEL_ADDRESS'=>'Address Change', 'DEL_PDF'=>'Update Paperwork by PDF']
            : ($isBluedart ? ['AM'=>'Mobile Change', 'LM'=>'Landmark Change', 'BD_PDF'=>'Update Paperwork by PDF']
                : ['CS_PHONE'=>'Mobile Change', 'CS_ADDRESS'=>'Address Change', 'CS_PDF'=>'Update Paperwork by PDF']);
        $isPdf = in_array($status, ['DEL_PDF', 'BD_PDF', 'CS_PDF'], true);
        $validRequest = false;
        $courierError = '';

        try {
            if (!isset($actions[$status])) throw new RuntimeException('Select a valid action for this courier.');
            if (in_array($status, ['AM', 'DEL_PHONE', 'CS_PHONE'], true) && !preg_match('/^[6-9][0-9]{9}$/D', $value)) {
                throw new RuntimeException('Enter a valid 10-digit mobile number.');
            }
            if (in_array($status, ['LM', 'DEL_ADDRESS', 'CS_ADDRESS'], true) && ($value === '' || strlen($value) > 2000)) {
                throw new RuntimeException('Enter a valid address/landmark (maximum 2000 bytes).');
            }
            if ($isPdf) $this->validate_ndr_pdf($_FILES['invoice_file'] ?? []);

            if ($isDelhivery) {
                if (!$order || $data->entry_type !== 'NDR') throw new RuntimeException('Delhivery NDR shipment not found.');
                if (in_array($order->awb_status, ['Delivered', 'RTO'], true)) throw new RuntimeException('Shipment status does not allow this update.');
                $api = $this->supportmodel->search_col('b2b-partner', 'jwt', ['title'=>$panel]);
                if (empty($api->jwt)) throw new RuntimeException('Delhivery account token is missing.');
                $fields = $isPdf ? $this->delhivery_paperwork_fields($order, $_FILES['invoice_file'])
                    : [$status === 'DEL_PHONE' ? 'consignee_phone' : 'consignee_address' => $value];
                $validRequest = true;
                $this->delhivery_update_consignee($data->awb_no, $api->jwt, $fields);
            } elseif ($isBluedart && !$isPdf) {
                if (!$order) throw new RuntimeException('Bluedart shipment not found.');
                $api = $this->supportmodel->search_col('b2b-partner', 'apikey,username,jwt', ['title'=>$panel]);
                if (empty($api->apikey) || empty($api->username) || empty($api->jwt)) throw new RuntimeException('Bluedart account credentials are missing.');
                $params = [
                    'altreq'=>[
                        'AWBNo'=>$data->awb_no, 'AltInstRequestType'=>$status,
                        'PreferDate'=>'/Date('.(time()*1000).')/',
                        $status === 'AM' ? 'MobileNo' : 'LandMark' => $value
                    ],
                    'Profile'=>['LoginID'=>$api->username, 'LicenceKey'=>$api->apikey, 'Api_type'=>'S']
                ];
                $validRequest = true;
                $output = $this->curl_post('https://apigateway.bluedart.com/in/transportation/cust-instruction-update/v1/CustALTInstructionUpdate', '', json_encode($params), 'JWTToken: '.$api->jwt);
                $result = is_array($output) ? ($output['CustALTInstructionUpdateResult'] ?? $output) : [];
                if (!array_key_exists('IsError', $result) || !in_array($result['IsError'], [false, 0, 'false'], true)) {
                    throw new RuntimeException('Bluedart did not confirm the update. Verify the shipment before retrying.');
                }
            }
        } catch (RuntimeException $e) {
            if (!$validRequest) {
                echo '<span class="text-danger">'.html_escape($e->getMessage()).'</span>';
                return;
            }
            $courierError = $e->getMessage();
        }

        $customer = $this->supportmodel->find('registration', $data->login_id);
        $name = $customer->first ?? '';
        $comments = json_decode($data->comments ?? '', true);
        $comments = is_array($comments) ? $comments : [];
        $time = date('Y-m-d H:i:s');
        $updateValue = $isPdf ? basename(str_replace('\\', '/', $_FILES['invoice_file']['name'])) : $value;
        $updateSummary = $actions[$status].': '.$updateValue;
        $note = html_escape($updateSummary);
        $note .= $courierError !== '' ? ' (Courier update not confirmed: '.html_escape($courierError).')'
            : ($isDelhivery ? ' (Delhivery accepted the request).' : ($isPdf || !$isBluedart ? ' (Assigned CS review only; not uploaded to courier).' : ' (Bluedart accepted the request).'));
        $entry = ['time'=>$time, 'updated_by'=>$name, 'author_type'=>'customer', 'comment'=>$note, 'action'=>$status];
        if ($isPdf) {
            try {
                $entry['attachment'] = $this->save_ndr_document($_FILES['invoice_file']);
            } catch (RuntimeException $e) {
                echo html_escape($e->getMessage()).' If a courier update was sent, verify it before retrying.';
                return;
            }
        }
        array_unshift($comments, $entry);
        if (!$this->supportmodel->update('tracking_exception_report', ['comments'=>json_encode($comments), 'updated_by'=>$name, 'status'=>'Open'], $id)) {
            echo 'Unable to save the action history. If a courier update was sent, verify it before retrying.';
            return;
        }
        $this->notify_ndr_cs($data, $status, $time, $courierError);
        echo '<img src="'.base_url('assets/images/tick-green.jpg').'"><br>Your request has been submitted for review by your assigned CS person.';
    }

    protected function save_ndr_document(array $file)
    {
        $document = $this->validate_ndr_pdf($file);
        $directory = APPPATH.'cache/ndr_documents/';
        if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
            throw new RuntimeException('Unable to create document storage.');
        }
        if (file_put_contents($directory.'.htaccess', "Require all denied\nDeny from all\n") === false) {
            throw new RuntimeException('Unable to protect document storage.');
        }
        $stored = bin2hex(random_bytes(16)).'.'.pathinfo($document['name'], PATHINFO_EXTENSION);
        if (!copy($file['tmp_name'], $directory.$stored)) {
            throw new RuntimeException('Unable to save the uploaded document.');
        }
        return ['file'=>$stored, 'name'=>basename(str_replace('\\', '/', $file['name'])), 'mime'=>$document['mime']];
    }

    protected function notify_ndr_cs($record, $action, $time, $courierError = '')
    {
        try {
            $customer = $this->supportmodel->find('registration', $record->login_id);
            $cs = $customer && !empty($customer->cs_person)
                ? $this->supportmodel->find('users', (int)$customer->cs_person) : null;
            if (!$cs || !filter_var($cs->userEmail, FILTER_VALIDATE_EMAIL)) {
                log_message('error', 'NDR CS notification: missing assigned CS/email for customer '.(int)$record->login_id);
                return false;
            }
            $labels = [
                'AM' => 'Mobile Change', 'LM' => 'Landmark Change',
                'DEL_PHONE' => 'Mobile Change', 'DEL_ADDRESS' => 'Address Change',
                'DEL_PDF' => 'Update Paperwork by PDF', 'BD_PDF' => 'Update Paperwork by PDF', 'RTO' => 'RTO',
                'CS_PHONE' => 'Mobile Change', 'CS_ADDRESS' => 'Address Change', 'CS_PDF' => 'Update Paperwork by PDF', 'CS_COMMENT'=>'New Comment',
                'DT' => 'Reattempt Delivery', 'ED' => 'Escalation Delivery'
            ];
            $label = $labels[$action] ?? $action;
            $customerName = trim(($customer->first ?? '').' '.($customer->last ?? ''));
            $details = in_array($action, ['BD_PDF', 'CS_PDF'], true) ? 'Invoice document attached for CS review. This document has not been uploaded to the courier.' : ($action === 'DEL_PDF'
                ? 'Invoice document attached; an API submission was attempted using the existing order invoice details. See courier result below.'
                : trim((string)$this->input->post('comment')));
            $message = '<p>Hello '.html_escape($cs->userName).',</p><p>Your assigned customer submitted an NDR update.</p><table border="1" cellpadding="8" cellspacing="0">';
            $apiAction = in_array($action, ['AM', 'LM', 'DEL_PHONE', 'DEL_ADDRESS', 'DEL_PDF'], true);
            $courierResult = $courierError !== '' ? 'API update not confirmed. CS action required: '.$courierError
                : ($apiAction ? 'Courier API confirmed/accepted the update request.' : 'CS review only. No courier API update was made.');
            $message .= '<tr><th>Courier Result</th><td>'.html_escape($courierResult).'</td></tr>';
            foreach ([
                'Customer' => $customerName, 'Customer Code' => $customer->code ?? '',
                'AWB / LRN' => $record->awb_no, 'Courier' => $record->vendor_name ?? '',
                'Action' => $label, 'Details' => $details, 'Updated At' => $time
            ] as $name => $value) {
                $message .= '<tr><th>'.html_escape($name).'</th><td>'.nl2br(html_escape((string)$value)).'</td></tr>';
            }
            if (in_array($action, ['BD_PDF', 'DEL_PDF', 'CS_PDF'], true) || ($action === 'CS_COMMENT' && !empty($_FILES['invoice_file']) && ($_FILES['invoice_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE)) {
                $message .= '<tr><th>Document</th><td>'.html_escape(basename(str_replace('\\', '/', $_FILES['invoice_file']['name'] ?? 'invoice document'))).'</td></tr>';
            }
            $message .= '</table><p><a href="'.html_escape(base_url('admin/dashboard/summary').'?lrn='.rawurlencode((string)$record->awb_no)).'">View shipment summary</a></p>';
            $this->load->helper('email_configuration');
            $mailOptions = [];
            if (in_array($action, ['BD_PDF', 'DEL_PDF', 'CS_PDF'], true) || ($action === 'CS_COMMENT' && !empty($_FILES['invoice_file']) && ($_FILES['invoice_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE)) {
                $file = $_FILES['invoice_file'] ?? [];
                $document = $this->validate_ndr_pdf($file);
                $mailOptions['attachments'][] = [
                    'path' => $file['tmp_name'], 'name' => $document['name'], 'mime' => $document['mime']
                ];
            }
            if (!send_configured_email($cs->userEmail, 'NDR Update - '.$record->awb_no.' - '.$label, $message, $mailOptions)) {
                log_message('error', 'NDR CS notification failed for exception '.(int)$record->id);
                return false;
            }
            return true;
        } catch (\Throwable $e) {
            log_message('error', 'NDR CS notification could not be completed for exception '.(int)$record->id);
            return false;
        }
    }

    protected function validate_ndr_pdf(array $file)
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK
            || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException('Please upload a valid invoice document. Check the server upload limit if upload failed.');
        }
        $size = filesize($file['tmp_name']);
        $extension = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
        $types = ['pdf'=>['application/pdf'], 'png'=>['image/png'], 'jpg'=>['image/jpeg'], 'jpeg'=>['image/jpeg'], 'bmp'=>['image/bmp', 'image/x-ms-bmp', 'image/x-bmp']];
        if ($size < 1 || $size > 20 * 1024 * 1024 || !isset($types[$extension])) {
            throw new RuntimeException('Only PDF, PNG, JPG, JPEG and BMP files up to 20 MB are allowed.');
        }
        if (class_exists('finfo')) {
            $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        } elseif ($extension === 'pdf') {
            $stream = fopen($file['tmp_name'], 'rb');
            if (!$stream) throw new RuntimeException('Unable to read uploaded document.');
            $header = fread($stream, 8);
            fseek($stream, max(0, $size - 2048));
            $tail = stream_get_contents($stream);
            fclose($stream);
            $mime = preg_match('/^%PDF-[12]\.[0-9]/', $header) && strpos($tail, '%%EOF') !== false ? 'application/pdf' : '';
        } else {
            // getimagesize works without fileinfo or GD and inspects the file contents.
            $image = @getimagesize($file['tmp_name']);
            $mime = $image['mime'] ?? '';
        }
        if (!in_array($mime, $types[$extension], true)) {
            throw new RuntimeException('Only PDF, PNG, JPG, JPEG and BMP files up to 20 MB are allowed.');
        }
        return ['mime'=>$mime, 'name'=>'invoice.'.$extension];
    }

    protected function delhivery_paperwork_fields($order, array $file)
    {
        $document = $this->validate_ndr_pdf($file);
        $numbers = array_map('trim', explode(',', (string)$order->inv));
        $amounts = array_map('trim', explode(',', (string)$order->n_value));
        $ewaybills = array_map('trim', explode(',', (string)$order->ewaybill));
        if (count($numbers) !== count($amounts)) throw new RuntimeException('Order invoice details are incomplete. Correct them before uploading paperwork.');
        $invoices = [];
        foreach ($numbers as $index => $number) {
            if ($number === '' || !is_numeric($amounts[$index]) || (float)$amounts[$index] <= 0) {
                throw new RuntimeException('Order invoice number/amount is missing or invalid. Correct it before uploading paperwork.');
            }
            $invoice = ['inv_number' => $number, 'inv_amount' => (float)$amounts[$index]];
            if (!empty($ewaybills[$index])) $invoice['ewaybill'] = $ewaybills[$index];
            $invoices[] = $invoice;
        }
        return [
            'invoices' => json_encode($invoices),
            'invoice_files_meta' => json_encode([['invoices' => $numbers]]),
            'invoice_file' => new \CURLFile($file['tmp_name'], $document['mime'], $document['name'])
        ];
    }

    protected function delhivery_update_consignee($lrn, $token, array $fields)
    {
        $ch = curl_init('https://ltl-clients-api.delhivery.com/lrn/update/'.rawurlencode((string)$lrn));
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'PUT',
            CURLOPT_POSTFIELDS => $fields,
            CURLOPT_HTTPHEADER => ['Accept: application/json', 'Authorization: Bearer '.$token],
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2
        ]);
        $body = curl_exec($ch);
        $http = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($body === false) throw new RuntimeException('Delhivery response could not be received. Verify the shipment before retrying.');
        $result = json_decode($body, true);
        if ($http < 200 || $http >= 300 || !is_array($result)
            || !empty($result['error']) || !empty($result['errors'])
            || (isset($result['success']) && in_array($result['success'], [false, 0, 'false'], true))
            || (isset($result['status']) && in_array($result['status'], [false, 'error', 'failed', 'failure'], true))) {
            throw new RuntimeException('Delhivery did not confirm the update (HTTP '.$http.'). Check shipment status and account token.');
        }
        return $result;
    }
}


