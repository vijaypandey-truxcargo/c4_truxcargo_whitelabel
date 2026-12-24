<?php
include 'Secure.php';
class TrackingExceptionReport extends Secure{
    function __construct() {
        parent::__construct();
    }
    
    public function index($count = 0)
    {
        $this->load->view('admin/header', ['page_title' => 'Tracking Exception Report']);

        // POST values
        $awb         = $this->input->post('awb');
        $event_code  = $this->input->post('event_code');
        $event_desc  = $this->input->post('event_desc');
        $date        = $this->input->post('date');

        // APPLY FILTER
        if (!empty($this->input->post('apply'))) {
            $this->session->set_userdata('apply', 'apply');

            $this->session->set_userdata('filter_awb', $awb);
            $this->session->set_userdata('filter_event_code', $event_code);
            $this->session->set_userdata('filter_event_desc', $event_desc);
            $this->session->set_userdata('filter_date', $date);

            if ($date == 'Custom Range') {
                $this->session->set_userdata('date1', $this->input->post('date1'));
                $this->session->set_userdata('date2', $this->input->post('date2'));
            }
        }

        // GET FROM SESSION
        $filter_awb        = $this->session->userdata('filter_awb');
        $filter_event_code = $this->session->userdata('filter_event_code');
        $filter_event_desc = $this->session->userdata('filter_event_desc');
        $filter_date       = $this->session->userdata('filter_date');
        $date1             = $this->session->userdata('date1');
        $date2             = $this->session->userdata('date2');

        $condition = "1=1";

        // AWB
        if (!empty($filter_awb)) {
            $condition .= " AND awb_no LIKE '%$filter_awb%'";
        }

        // EVENT CODE
        if (!empty($filter_event_code)) {
            $condition .= " AND event_code LIKE '%$filter_event_code%'";
        }

        // EVENT DESC
        if (!empty($filter_event_desc)) {
            $condition .= " AND event_desc LIKE '%$filter_event_desc%'";
        }

        // DATE FILTER
        if (!empty($filter_date) && $filter_date != 'All') {

            if ($filter_date == 'Custom Range') {

                if (!empty($date1) && !empty($date2)) {
                    $condition .= " AND event_datetime LIKE '%$date1%'";
                }

            } else {
                $condition .= $this->condition($filter_date, 'event_datetime');
            }
        }
        // $data = $this->supportmodel->show('tracking_exception_report'); 
        // echo '<pre>';
        // print_r($data); die();
        // PAGINATION
        $config = array();
        $config["base_url"] = base_url("admin/TrackingExceptionReport/index");
        $config["total_rows"] = count($this->supportmodel->show('tracking_exception_report')); 
        $config["per_page"] = 20;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;

        $data['res'] = $this->supportmodel->show_limit(
            'tracking_exception_report',
            $config["per_page"],
            $page,
            'DESC',
            $condition
        );

        $data["links"] = $this->pagination->create_links();

        $data['filter_awb'] = $filter_awb;
        $data['filter_event_code'] = $filter_event_code;
        $data['filter_event_desc'] = $filter_event_desc;
        $data['filter_date'] = $filter_date;
        $data['date1'] = $date1;
        $data['date2'] = $date2;

        $this->load->view('admin/tracking_exception_report', $data);
        $this->load->view('admin/footer');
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

}