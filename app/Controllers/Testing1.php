<?php   

//   include("Apic.php");   
    use Restserver\Libraries\REST_Controller;
include 'Common.php';
class Testing1 extends Common{
    function __construct() {
        parent::__construct();  
    }
    

    public function ndr_exception()
    {
        $condition = "panel like '%Bluedart%' and status='Complete' and ticketing_exception = 0";
    
        $data = $this->supportmodel->select_rows_limit( 'order_waybills', 'id,login_id,lrnum,waybills,panel,d_mode,ticketing_exception,edd', 'asc', 500, $condition );

    
        if (!empty($data)) {
    
            foreach ($data as $order) {
    
                $customer = $this->supportmodel->find( 'registration', $order->login_id );
    
                $customer_name = '';
    
                if (!empty($customer)) {
    
                    $customer_name =  $customer->first;
                }
    
                $api = $this->supportmodel->search_col( 'b2b-partner', 'username,password,jwt', ['title' => $order->panel] );
    
                $url = 'https://api.bluedart.com/servlet/RoutingServlet?handler=tnt&action=custawbquery&loginid=BOM93254&awb=awb&numbers='.$order->lrnum.'&format=json&lickey=urguig2prhposn0tnpqnjjeroortgvn9&verno=1&scan=1';
    
                $htoken = "JWTToken: ".$api->jwt;
    
                $fetch = $this->curl_get($url,'',$htoken);
    
                if (!empty($fetch) && array_key_exists("Shipment",$fetch['ShipmentData'])) {
    
                    $shipment = $fetch['ShipmentData']['Shipment'][0];
    
                    if (!empty($shipment['Scans'])) {
    
                        foreach ($shipment['Scans'] as $scan) {
    
                            if (empty($scan['ScanDetail'])) {
                                continue;
                            }
    
                            $scanDetail = $scan['ScanDetail'];
    
                            $scanCode = trim($scanDetail['ScanCode']);
    
                            $exception = $this->supportmodel->search( 'exception_master', [ 'status_code' => $scanCode, 'is_ndr' => 1 ] );
    
                            if (!empty($exception)) {
    
                                $checkNdr = $this->supportmodel->search(
                                    'tracking_exception_report',
                                    [
                                        'awb_no' => $order->lrnum,
                                        'event_code' => $scanCode
                                    ]
                                );
    
                                if (empty($checkNdr)) {
                                    $insertData = [
                                        'awb_no' => $order->lrnum,
                                        'login_id' => $order->login_id,
                                        'customer_name' => $customer_name,
                                        'vendor_name' => $order->panel,
                                        'event_code' => $scanCode,
                                        'entry_type'=>'NDR',
                                        'event_desc' => $exception->desc,
                                        'event_datetime' => date('d/m/Y h:i A',strtotime($scanDetail['ScanDate'].' '.$scanDetail['ScanTime'])),
                                        'expected_date' => $order->edd,
                                        'delivery_date' => '',
                                        // 'tracking_head' => $scanDetail['Scan'],
                                        'created_date' => date('d/m/Y h:i A')
                                    ];
                                    
                                    // echo '<pre>';
                                    // print_r($insertData);
                                    // die();
    
                                   $this->supportmodel->insert('tracking_exception_report',$insertData);
    
                                    if ($exception->create_ticket == 1) {

                                        $checkTicket = $this->supportmodel->search( 'ticket', [ 'login_id'=>$order->login_id, 'detail'=>$order->lrnum, 'subject'=>$exception->desc ] );

                                        if (empty($checkTicket)) {
    
                                            $ticketData = [
                                                'login_id'=>$order->login_id,
                                                'tno'=>rand(100000,999999),
                                                'category'=>$exception->ticket_department,
                                                'sub'=>$exception->ticket_priority,
                                                'subject'=>$exception->desc,
                                                 'detail'=>'LRNum - '.$order->lrnum,
                                                'status'=>'Open',
                                                'date'=>date('Y-m-d H:i:s')
                                            ];
    
                                            $this->supportmodel->insert('ticket',$ticketData);
                                        }
                                    }
                                    
                                    $updateData = ['ticketing_exception' => 1];
    
                                    $this->supportmodel->update_condition( 'order_waybills', $updateData, ['id' => $order->id] );
                                    
                                }
                                
                                
                            }
                        }
                    }
                }
            }
        }
        
        $this->ndr_exception_critical_log();
    
    }
    
    public function ndr_exception_critical_log()
    {

        $condition = "panel like '%Critical Log%' and status='Complete' and ticketing_exception = 0";
    
        $data = $this->supportmodel->select_rows_limit( 'order_waybills', 'id,login_id,lrnum,waybills,panel,d_mode,ticketing_exception,edd', 'asc', 500, $condition );
    
        if (!empty($data)) {
    
            foreach ($data as $order) {
    
                $customer = $this->supportmodel->find('registration', $order->login_id);
                $customer_name = !empty($customer) ? $customer->first : '';
    
                $api = $this->supportmodel->search_col( 'b2b-partner', 'apikey', ['title' => $order->panel] );
    
                $auth   = $api->apikey;
                $docket = $order->lrnum;
    
                // ================= API CALL =================
                $curl = curl_init();
    
                curl_setopt_array($curl, array(
                    CURLOPT_URL => 'https://www.ecritica.co/eFreightLive/api/tracking.php',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_TIMEOUT => 30,
                    CURLOPT_CUSTOMREQUEST => 'GET',
                    CURLOPT_POSTFIELDS => json_encode([
                        "Auth" => $auth,
                        "DocketNo" => $docket
                    ]),
                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/json'
                    ),
                ));
    
                $response = curl_exec($curl);
    
                if (curl_errno($curl)) {
                    echo 'Curl Error: ' . curl_error($curl);
                    continue;
                }
    
                curl_close($curl);
    
                $fetch = json_decode($response, true);
    
                // ================= RESPONSE HANDLE =================
    
                if (empty($fetch) || $fetch['code'] != 1) {
                    continue; // invalid docket skip
                }
    
                $details = $fetch['data']['docketDetails'];
    
                if (empty($details['traversal'])) {
                    continue;
                }
    
                foreach ($details['traversal'] as $scan) {
    
                    $scanCode = $scan['CodeNumber']; 
                    $remark   = isset($scan['Remark']) ? $scan['Remark'] : $scan['Code'];
    
                    // ================= EXCEPTION MATCH =================
                    $exception = $this->supportmodel->search(
                        'exception_master',
                        [
                            'status_code' => $scanCode,
                            'is_ndr' => 1
                        ]
                    );
    
                    if (!empty($exception)) {
    
                        // ================= DUPLICATE CHECK =================
                        $checkNdr = $this->supportmodel->search(
                            'tracking_exception_report',
                            [
                                'awb_no' => $order->lrnum,
                                'event_code' => $scanCode
                            ]
                        );
    
                        if (empty($checkNdr)) {
    
                            $insertData = [
                                'awb_no' => $order->lrnum,
                                'login_id' => $order->login_id,
                                'customer_name' => $customer_name,
                                'vendor_name' => $order->panel,
                                'event_code' => $scanCode,
                                'event_desc' => $remark,
                                'entry_type'=>'NDR',
                                'event_datetime' => date('d/m/Y h:i A', strtotime($scan['EventDate'])),
                                'expected_date' => $order->edd,
                                'delivery_date' => $details['DeliveredDate'] ?? '',
                                'created_date' => date('d/m/Y h:i A')
                            ];
    
                            $this->supportmodel->insert('tracking_exception_report', $insertData);
                            
                            if ($exception->create_ticket == 1) {

                                $checkTicket = $this->supportmodel->search( 'ticket', [ 'login_id'=>$order->login_id, 'detail'=>$order->lrnum, 'subject'=>$exception->desc ] );

                                if (empty($checkTicket)) {

                                    $ticketData = [
                                        'login_id'=>$order->login_id,
                                        'tno'=>rand(100000,999999),
                                        'category'=>$exception->ticket_department,
                                        'sub'=>$exception->ticket_priority,
                                        'subject'=>$exception->desc,
                                        'detail'=>'LRNum - '.$order->lrnum,
                                        'status'=>'Open',
                                        'date'=>date('Y-m-d H:i:s')
                                    ];

                                    $this->supportmodel->insert('ticket',$ticketData);
                                }
                            }

                            $this->supportmodel->update_condition( 'order_waybills', ['ticketing_exception' => 1], ['id' => $order->id] );
                        }
                    }
                }
            }
        }
    }
    
//     public function mail_send_request_test()
//     {
//     $this->load->library('email');

    
//     $config = array(
//         'protocol' => 'smtp',
//         'smtp_host' => 'smtp.gmail.com',
//         'smtp_port' => 587,
//         'smtp_user' => 'delcs@pafex.in',
//         'smtp_pass' => 'xdiylkqrmztvkcwv',
//         'smtp_secure'=>'false',
//         // 'smtp_crypto' => 'tls',
//         'smtp_timeout' => 30,
//         'mailtype' => 'html',
//         'charset' => 'utf-8',
//         'wordwrap' => TRUE,
//         'newline' => "\r\n",
//         'crlf' => "\r\n",
//         'validate' => TRUE
//     );

//     $this->email->initialize($config);

//     //$this->email->clear(TRUE);

//     $message = '
//         <h3>Pickup Request Test Mail</h3>

//         <p>Hello Team,</p>

//         <p>
//             This is a test email from Mypafex SMTP server.
//         </p>

//         <table border="1" cellpadding="8" cellspacing="0" width="100%" style="border-collapse:collapse;font-family:Arial;font-size:13px;">
//             <tr>
//                 <td><strong>Customer</strong></td>
//                 <td>Test Customer</td>
//             </tr>

//             <tr>
//                 <td><strong>Pickup Date</strong></td>
//                 <td>' . date('d/m/Y') . '</td>
//             </tr>

//             <tr>
//                 <td><strong>Pickup Time</strong></td>
//                 <td>' . date('h:i A') . '</td>
//             </tr>

//             <tr>
//                 <td><strong>Status</strong></td>
//                 <td>SMTP Testing</td>
//             </tr>
//         </table>

//         <br>

//         <p>
//             Regards,<br>
//             PRAKASH AIR FREIGHT INDIA PVT LTD
//         </p>
//     ';

//     $this->email->from('delcs@pafex.in', 'PAFEX');

//     $this->email->to('vp.vijaypandey123@gmail.com');

//     $this->email->subject('SMTP Test Mail - Mypafex');

//     $this->email->message($message);

//     if ($this->email->send()) {

//         echo '<h3 style="color:green;">Mail Sent Successfully</h3>';

//     } else {

//         echo '<h3 style="color:red;">Mail Sending Failed</h3>';

//         echo '<pre>';
//         print_r($this->email->print_debugger());
//         echo '</pre>';
//     }
// }


    public function mail_send_request_test()
    {
        $this->load->helper('email_configuration');

    
        $message = '
            <h3>Pickup Request Test Mail</h3>
    
            <p>Hello Team,</p>
    
            <p>
                This is a test email from PAFEX Google Workspace SMTP server.
            </p>
    
            <table border="1"
                   cellpadding="8"
                   cellspacing="0"
                   width="100%"
                   style="border-collapse:collapse;font-family:Arial;font-size:13px;">
    
                <tr>
                    <td><strong>Customer</strong></td>
                    <td>Test Customer</td>
                </tr>
    
                <tr>
                    <td><strong>Pickup Date</strong></td>
                    <td>' . date('d/m/Y') . '</td>
                </tr>
    
                <tr>
                    <td><strong>Pickup Time</strong></td>
                    <td>' . date('h:i A') . '</td>
                </tr>
    
                <tr>
                    <td><strong>Status</strong></td>
                    <td>SMTP Testing</td>
                </tr>
    
            </table>
    
            <br>
    
            <p>
                Regards,<br>
                PRAKASH AIR FREIGHT INDIA PVT LTD
            </p>
        ';
    
      $result = send_configured_email('vp.vijaypandey123@gmail.com', 'SMTP Test Mail - PAFEX', $message);

        if ($result) {
    
            echo '<h3 style="color:green;">SMTP Server Accepted Mail</h3>';
    
        } else {
    
            echo '<h3 style="color:red;">Mail Sending Failed</h3>';
    
            echo '<pre>';
    
            echo htmlspecialchars(
                isset($this->email) ? $this->email->print_debugger(['headers']) : 'Please check the central mail settings.',
                ENT_QUOTES,
                'UTF-8'
            );
    
            echo '</pre>';
        }
    }
    
    public function mail_send_request_test_new()
    {
        $this->load->library('email');

        
        $config = array(
            'protocol' => 'mail',
            'mailtype' => 'html',
            'charset' => 'utf-8',
            'wordwrap' => TRUE,
            'newline' => "\r\n",
            'crlf' => "\r\n",
            'validate' => TRUE
        );

        $this->email->initialize($config);

        $this->email->clear(TRUE);

        $message = '
            <h3>Pickup Request Test Mail</h3>

            <p>Hello Team,</p>

            <p>
                This is a test email from Mypafex using the server local mail service.
            </p>

            <table border="1" cellpadding="8" cellspacing="0" width="100%" style="border-collapse:collapse;font-family:Arial;font-size:13px;">
                <tr>
                    <td><strong>Customer</strong></td>
                    <td>Test Customer</td>
                </tr>

                <tr>
                    <td><strong>Pickup Date</strong></td>
                    <td>' . date('d/m/Y') . '</td>
                </tr>

                <tr>
                    <td><strong>Pickup Time</strong></td>
                    <td>' . date('h:i A') . '</td>
                </tr>

                <tr>
                    <td><strong>Status</strong></td>
                    <td>PHP mail() Testing</td>
                </tr>
            </table>

            <br>

            <p>
                Regards,<br>
                PRAKASH AIR FREIGHT INDIA PVT LTD
            </p>
        ';

        $this->email->from('info@pafex.in', 'PAFEX');

        $this->email->to('vijay.pandey@truxcargo.com');

        $this->email->subject('PHP Mail Test - Mypafex');

        $this->email->message($message);

        if ($this->email->send()) {

            echo '<h3 style="color:green;">Mail accepted by server. Check the recipient inbox and spam folder to confirm delivery.</h3>';

        } else {

            echo '<h3 style="color:red;">Mail Sending Failed</h3>';

            echo '<pre>';
            print_r($this->email->print_debugger());
            echo '</pre>';
        }
    }
    
}    
    