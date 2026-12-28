<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SupportModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\Exceptions\HTTPException;
use Config\Database;

class Dashboard extends BaseController
{
    protected $db;
    protected $supportModel;

    public function __construct()
    {
        helper(['url', 'form']);
        $this->db = Database::connect();
        $this->supportModel = new SupportModel();
    }

    public function index(){
        $posted_month = $this->request->getPost('month');
        $posted_year = $this->request->getPost('year');

        $current_year = (int)date('Y');
        $valid_month = is_string($posted_month) && ctype_digit($posted_month) && (int)$posted_month >= 1 && (int)$posted_month <= 12;
        $year_was_selected = $posted_year !== null && $posted_year !== '';
        $valid_year = !$year_was_selected || (is_string($posted_year) && preg_match('/^\d{4}$/', $posted_year) && (int)$posted_year >= ($current_year - 10) && (int)$posted_year <= $current_year);
        $single_month_filter_active = $valid_month && $valid_year;
        $year_filter_active = !$valid_month && $valid_year && $year_was_selected;
        $period_filter_active = $single_month_filter_active || $year_filter_active;
        $selected_month = $valid_month ? (int)$posted_month : '';
        $selected_year = $year_was_selected && $valid_year ? (int)$posted_year : $current_year;

        $posted_customer_id = $this->request->getPost('customer_id');
        if(is_numeric($posted_customer_id) && (int)$posted_customer_id > 0){
            $login_id = (int)$posted_customer_id;
        }else{
            $login_id = '';
        }

        $period_condition = '';
        $months = [];
        if($single_month_filter_active)
        {
            $month_start = sprintf('%04d-%02d-01', $selected_year, $selected_month);
            $period_condition = $this->dashboard_period_condition($selected_year, $selected_month);
            $months[] = date('M Y', strtotime($month_start));
        }
        elseif($year_filter_active)
        {
            $period_condition = $this->dashboard_year_condition($selected_year);

            for($month = 1; $month <= 12; $month++)
            {
                $months[] = date('M Y', mktime(0, 0, 0, $month, 1, $selected_year));
            }
        }

        $status_condition = $period_filter_active ? $period_condition : '1=1';
        if($login_id !== '')
        {
            $status_condition .= " AND login_id = " . $this->db->escape($login_id);
        }

        $shipment_count = [];
        $shipment_weight = [];
 
        $status_data = array(
            'Manifested'  => 0,
            'In Transit'  => 0,
            'Pending'     => 0,
            'Dispatched'  => 0,
            'Delivered'   => 0,
            'RTO'         => 0,
            'Not Picked'  => 0
        );

        $b2b_cod = 0;
        $b2b_prepaid = 0;
        
        // Zone Wise Arrays
        $delivered_zone = [
            'North'=>0,'South'=>0,'East'=>0,'West'=>0,'Central'=>0,'North East'=>0
        ];

        $manifested_zone = [
            'North'=>0,'South'=>0,'East'=>0,'West'=>0,'Central'=>0,'North East'=>0
        ];

        $transit_zone = [
            'North'=>0,'South'=>0,'East'=>0,'West'=>0,'Central'=>0,'North East'=>0
        ];

        $rto_zone = [
            'North'=>0,'South'=>0,'East'=>0,'West'=>0,'Central'=>0,'North East'=>0
        ];

        $status_rows = $this->dashboard_status_summary($status_condition);
        foreach($status_rows as $row)
        {
            if(isset($status_data[$row->awb_status]))
            {
                $status_data[$row->awb_status] = (int)$row->total;
            }
        }

        $payment_rows = $this->dashboard_payment_summary($status_condition);
        foreach($payment_rows as $row)
        {
            if(strtolower(trim((string)$row->payment_mode)) === 'cod')
            {
                $b2b_cod = (int)$row->total;
            }
            elseif(strtolower(trim((string)$row->payment_mode)) === 'prepaid')
            {
                $b2b_prepaid = (int)$row->total;
            }
        }

        $zone_rows = $this->dashboard_zone_summary($status_condition);
        foreach($zone_rows as $row)
        {
            $zone_name = $this->dashboard_zone_name($row->sale_zone);
            if($zone_name === null)
            {
                continue;
            }

            $zone_total = (int)$row->total;
            switch($row->awb_status)
            {
                case 'Delivered':
                    $delivered_zone[$zone_name] += $zone_total;
                    break;

                case 'Manifested':
                    $manifested_zone[$zone_name] += $zone_total;
                    break;

                case 'In Transit':
                    $transit_zone[$zone_name] += $zone_total;
                    break;

                case 'RTO':
                    $rto_zone[$zone_name] += $zone_total;
                    break;
            }
        }
   
   

        $chart_periods = [];
        if($single_month_filter_active)
        {
            $chart_condition = $period_condition;
            if($login_id !== '')
            {
                $chart_condition .= " AND login_id = " . $this->db->escape($login_id);
            }

            $chart_periods[] = [
                'label' => $months[0],
                'condition' => $chart_condition
            ];
        }
        elseif($year_filter_active)
        {
            for($month = 1; $month <= 12; $month++)
            {
                $condition = $this->dashboard_period_condition($selected_year, $month);
                if($login_id !== '')
                {
                    $condition .= " AND login_id = " . $this->db->escape($login_id);
                }

                $chart_periods[] = [
                    'label' => date('M Y', mktime(0, 0, 0, $month, 1, $selected_year)),
                    'condition' => $condition
                ];
            }
        }
        else
        {
            for($i = 2; $i >= 0; $i--)
            {
                $period_date = strtotime("-$i month");
                $month = date('m', $period_date);
                $year = date('Y', $period_date);

                $condition = $this->dashboard_period_condition($year, $month);
                if($login_id !== '')
                {
                    $condition .= " AND login_id = " . $this->db->escape($login_id);
                }

                $chart_periods[] = [
                    'label' => date('M', $period_date),
                    'condition' => $condition
                ];
            }
        }

        foreach($chart_periods as $chart_period)
        {
            if(!$period_filter_active)
            {
                $months[] = $chart_period['label'];
            }

            $summary = $this->dashboard_order_summary($chart_period['condition']);
            $total_shipments = (int)$summary->shipment_count;
            $shipment_count[] = $total_shipments;
            $shipment_weight[] = (float)$summary->total_weight;
            $actual_spend[] = round((float)$summary->actual_spend, 2);

            $delayed = (int)$summary->delayed_count;
            $delayed_percent = ($total_shipments > 0) ? round(($delayed / $total_shipments) * 100, 2) : 0;

            $ontime_percent = 100 - $delayed_percent;

            $ontime_count[]  = $ontime_percent;
            $delayed_count[] = $delayed_percent;
        }

        $data['months'] = $months;
        $data['shipment_count'] = $shipment_count;
        $data['shipment_weight'] = $shipment_weight;
        $data['actual_spend'] = $actual_spend; 
        $data['selected_customer'] = $login_id;
        $data['selected_month'] = $selected_month;
        $data['selected_year'] = $selected_year;
        $data['years'] = $this->dashboard_years($selected_year);
        $data['period_filter_active'] = $period_filter_active;
        $data['year_filter_active'] = $year_filter_active;
        $data['ontime_count']  = $ontime_count;
        $data['delayed_count'] = $delayed_count;
        $data['status_data'] = $status_data;
        $user_type = $this->supportModel->find('customer_type', 2);
        $data['active'] = (int)($user_type->active ?? 0);
        $data['count'] = fn ($table, $condition) => $this->supportModel->getRows($table, $condition);
        $data['customer'] = $this->supportModel->select_rows('registration', 'id, code, first, last', 'ASC', ['status' => 1]);
        $data['b2b_cod'] = $b2b_cod;
        $data['b2b_prepaid'] = $b2b_prepaid;
        
        $data['delivered_zone'] = $delivered_zone;
        $data['manifested_zone'] = $manifested_zone;
        $data['transit_zone'] = $transit_zone;
        $data['rto_zone'] = $rto_zone;
        
        $data['dashboard_count'] = $data['count'];
        $data['dashboard_customer_count'] = count($data['customer']);
        $data['notifications'] = ['support' => [], 'cod' => [], 'training' => []];
        $data['search_term'] = session()->getFlashdata('dashboard_search_term');
        $data['search_results'] = session()->getFlashdata('dashboard_search_results') ?? [];

        return $this->adminPage('Dashboard', 'admin/dashboard', $data);
    }

    public function search()
    {
        $input = $this->request->getPost('lrn');
        $term = is_string($input) ? trim($input) : '';
        $redirect = redirect()->to(site_url('admin/dashboard'))->withCookies();
        if ($term === '' || strlen($term) > 128) {
            return $redirect->with('dashboard_search_error', 'Enter an AWB or LR number of up to 128 characters.');
        }

        $permissions = session()->get('admin_permission') ?? [];
        $results = [];
        // The legacy order-list controllers are not CI4 controllers yet.
        if (in_array('B2B Order', $permissions, true)) {
            $results = $this->db->table('order_waybills')
                ->select("lrnum AS reference, 'B2B' AS service, awb_status AS status", false)
                ->groupStart()->where('lrnum', $term)->orLike('waybills', $term)->groupEnd()
                ->orderBy('id', 'DESC')->get(20)->getResultArray();
        }
        if (in_array('B2C Order', $permissions, true)) {
            $results = array_merge($results, $this->db->table('b2c_waybills')
                ->select("waybill AS reference, 'B2C' AS service, status", false)
                ->like('waybill', $term)->orderBy('id', 'DESC')->get(20)->getResultArray());
        }

        return $redirect->with('dashboard_search_term', $term)->with('dashboard_search_results', $results);
    }

    public function config()
    {
        if (! in_array('config', session()->get('admin_permission') ?? [], true)) {
            return $this->response->setStatusCode(403)->setBody('Configuration access denied.');
        }

        $config = $this->supportModel->find('config', 1);
        if (! $config) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->adminPage('Configuration', 'admin/config_setting', ['data' => $config]);
    }

    public function plans()
    {
        if (! in_array('config', session()->get('admin_permission') ?? [], true)) {
            return $this->response->setStatusCode(403)->setBody('Shipping plans access denied.');
        }

        $plans = $this->db->table('plan')->whereIn('id', [1, 2, 3])
            ->orderBy('id', 'ASC')->get()->getResult();
        if (count($plans) !== 3) {
            throw PageNotFoundException::forPageNotFound('Shipping plans are missing.');
        }

        return $this->adminPage('Shipping Plans', 'admin/plans', ['plans' => $plans]);
    }

    public function save_plans()
    {
        if (! in_array('config', session()->get('admin_permission') ?? [], true)) {
            return $this->response->setStatusCode(403)->setBody('Shipping plans access denied.');
        }

        $redirect = redirect()->to(site_url('admin/dashboard/plans'))->withCookies();
        $prefixes = ['monthly' => 'm', 'quarterly' => 'q', 'half' => 's', 'yearly' => 'y'];
        $updates = [];
        foreach ([1, 2, 3] as $id) {
            foreach ($prefixes as $column => $prefix) {
                $value = $this->request->getPost($prefix . $id);
                if (! is_string($value) || ! ctype_digit($value) || $value > 2147483647) {
                    return $redirect->with('plans_error', 'Enter a valid non-negative whole amount for every plan.');
                }
                $updates[$id][$column] = (int) $value;
            }
        }

        $this->db->transStart();
        if ($this->db->table('plan')->whereIn('id', [1, 2, 3])->countAllResults() !== 3) {
            $this->db->transRollback();
            return $redirect->with('plans_error', 'Shipping plans could not be found.');
        }
        foreach ($updates as $id => $prices) {
            $this->supportModel->update('plan', $prices, $id);
        }
        if (! $this->db->transComplete()) {
            return $redirect->with('plans_error', 'Shipping plans could not be updated.');
        }

        return $redirect->with('plans_success', 'Successfully Updated.');
    }

    public function summary()
    {
        $input = $this->request->getGet('lrn');
        $lrn = is_string($input) ? trim($input) : '';
        $order = null;
        if ($lrn !== '' && strlen($lrn) <= 128) {
            $order = $this->db->table('order_waybills')->groupStart()
                ->where('lrnum', $lrn)->orLike('waybills', $lrn)->groupEnd()
                ->orderBy('id', 'DESC')->get(1)->getRow();
        }

        $data = [
            'order' => $order, 'lrn' => $lrn, 'cus_service' => [],
            'find_user' => null, 'customer_info' => null, 'customer_details' => null,
            'sales_person' => null, 'cs_person' => null, 'billing_person' => null,
            'pick' => null, 'comment_list' => [], 'track_history' => [],
            'supportModel' => $this->supportModel,
        ];
        if ($order) {
            $data['cus_service'] = $this->db->table('customer_service_charge csc')
                ->select('csc.*, s.name AS service_name, s.code AS service_code')
                ->join('service s', 's.id = csc.service_id')
                ->where('csc.service_id', $order->service_id)->get()->getResult();
            $data['customer_details'] = $this->supportModel->find('address', $order->customer_id);
            $data['customer_info'] = $this->supportModel->find('registration', $order->login_id);
            $data['find_user'] = $data['customer_info'];
            $data['pick'] = $this->supportModel->find('pickup', $order->pickup);
            $data['comment_list'] = $this->supportModel->show_condition('comments', 'DESC', [
                'customer_id' => $order->customer_id, 'lrnum' => $order->lrnum,
            ]);
            foreach (['sales_man' => 'sales_person', 'cs_person' => 'cs_person', 'billing_person' => 'billing_person'] as $field => $key) {
                if (! empty($data['find_user']->$field)) {
                    $data[$key] = $this->supportModel->find_col('registration', 'id,username,email', $data['find_user']->$field);
                }
            }
            if (! empty($order->statusDate)) {
                $data['track_history'][] = [
                    'date' => $order->statusDate, 'status' => $order->awb_status,
                    'location' => $order->statusLocation ?? '', 'remark' => $order->remark ?? '',
                ];
            }
        }

        return $this->adminPage('Shipment Summary', 'admin/awb_tracking_summary', $data);
    }

    public function changepassword()
    {
        return $this->adminPage('Change Password', 'admin/password_view', []);
    }

    public function updatepass()
    {
        $password = $this->request->getPost('password');
        $confirmation = $this->request->getPost('cpassword');
        $redirect = redirect()->to(site_url('admin/dashboard/changepassword'))->withCookies();
        if (! is_string($password) || strlen($password) < 6 || $password !== $confirmation) {
            return $redirect->with('password_error', 'Enter matching passwords of at least 6 characters.');
        }
        $saved = $this->db->table('users')->where([
            'id' => session()->get('admin_login_id'),
            'login_token' => session()->get('admin_login_token'),
        ])->update(['password' => $password]);
        return $saved
            ? $redirect->with('password_success', 'Successfully Changed Password')
            : $redirect->with('password_error', 'Failed To Change Password');
    }

    public function save_config($id)
    {
        if (! in_array('config', session()->get('admin_permission') ?? [], true)) {
            return $this->response->setStatusCode(403)->setBody('Configuration access denied.');
        }
        if ((int) $id !== 1 || ! $this->supportModel->find('config', 1)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $fields = [
            'company', 'name', 'website', 'email', 'password', 'address', 'state', 'cin', 'pan', 'gst', 'tan',
            'holder_name', 'bank', 'ifsc', 'dense', 'cargo', 'lite', 'rivigo_code', 'rivigo_token',
            'refresh_token', 'client_id', 'client_secret', 'india', 'xrequest', 'borzo', 'kyc', 'sms_key',
            'sms_header', 'whatsapp', 'magento', 'woocommerce', 'easyecom', 'razar_token', 'razar_key',
            'paytm_mid', 'paytm_key', 'plan', 'inv', 'uprefix', 'gmap', 'gapp', 'oauth2_client_id',
            'oauth2_client_secret', 'oauth2_redirect_uri',
        ];
        $redirect = redirect()->to(site_url('admin/dashboard/config'))->withCookies();
        $values = [];
        foreach ($this->request->getPost($fields) as $field => $value) {
            if ($value === null) {
                continue;
            }
            if (! is_string($value)) {
                return $redirect->with('config_error', 'Invalid configuration field.');
            }
            $values[$field] = $value;
        }
        foreach (['company', 'name', 'website', 'email', 'password', 'address', 'state'] as $field) {
            if (isset($values[$field]) && trim($values[$field]) === '') {
                return $redirect->with('config_error', 'Please complete all required company fields.');
            }
        }
        $logo = $this->request->getFile('logo');
        $uploadPath = FCPATH . 'uploads/profile/';
        if ($logo && $logo->getError() !== UPLOAD_ERR_NO_FILE) {
            $extension = null;
            if ($logo->isValid() && $logo->getSize() <= 550 * 1024) {
                $imageType = @getimagesize($logo->getTempName())[2] ?? null;
                $extension = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png'][$imageType] ?? null;
            }
            if ($extension === null) {
                return $redirect->with('config_error', 'Upload a JPEG or PNG logo up to 550 KB.');
            }

            try {
                $logo->move($uploadPath, bin2hex(random_bytes(16)) . '.' . $extension);
            } catch (HTTPException $exception) {
                log_message('error', 'Configuration logo upload failed: {message}', ['message' => $exception->getMessage()]);
                return $redirect->with('config_error', 'The logo could not be saved.');
            }
            $values['logo'] = $logo->getName();
        }

        $saved = false;
        try {
            $saved = $values !== [] && $this->supportModel->update('config', $values, 1);
        } catch (DatabaseException) {
            log_message('error', 'Configuration update failed.');
        } finally {
            if (! $saved && isset($values['logo'])) {
                unlink($uploadPath . $values['logo']);
            }
        }

        return $saved
            ? $redirect->with('config_success', 'Configuration updated.')
            : $redirect->with('config_error', 'Configuration could not be updated.');
    }

    private function adminPage(string $title, string $template, array $data)
    {
        return $this->response
            ->setHeader('Cache-Control', 'no-store, private, max-age=0')
            ->setBody(view('admin/admin_layout', [
                'page_title' => $title,
                'permission' => session()->get('admin_permission') ?? [],
                'admin_user' => session()->get('admin_user'),
                'wconfig'    => $this->supportModel->find('config', 1),
                'content'    => view($template, $data),
            ]));
    }

    private function dashboard_period_condition($year, $month)
    {
        $month_start = sprintf('%04d-%02d-01', $year, $month);
        $next_month_start = date('Y-m-d', strtotime($month_start . ' +1 month'));

        return "date >= " . $this->db->escape($month_start) . " AND date < " . $this->db->escape($next_month_start);
    }

    private function dashboard_year_condition($year)
    {
        $year_start = sprintf('%04d-01-01', $year);
        $next_year_start = sprintf('%04d-01-01', $year + 1);

        return "date >= " . $this->db->escape($year_start) . " AND date < " . $this->db->escape($next_year_start);
    }

    private function dashboard_status_summary($condition)
    {
        return $this->db
            ->table('order_waybills')
            ->select('awb_status, COUNT(*) AS total', false)
            ->where($condition)
            ->groupBy('awb_status')
            ->get()
            ->getResult();
    }

    private function dashboard_payment_summary($condition)
    {
        return $this->db
            ->table('order_waybills')
            ->select('LOWER(TRIM(d_mode)) AS payment_mode, COUNT(*) AS total', false)
            ->where($condition)
            ->groupBy('payment_mode')
            ->get()
            ->getResult();
    }

    private function dashboard_zone_summary($condition)
    {
        $condition = preg_replace('/\bdate\b/i', 'ow.date', $condition);
        $condition = preg_replace('/\blogin_id\b/i', 'ow.login_id', $condition);

        // Count shipments by destination pincode before expanding service-zone rows.
        // This preserves the existing totals, including repeated pincode mappings,
        // without sorting the much larger shipment-by-zone join.
        $counts = $this->db
            ->table('order_waybills ow')
            ->select('ow.awb_status, a.pincode, COUNT(*) AS total', false)
            ->join('address AS a', 'a.id = ow.customer_id', 'inner')
            ->where($condition)
            ->groupBy(['ow.awb_status', 'a.pincode'])
            ->getCompiledSelect();

        return $this->db->query(
            'SELECT counts.awb_status, sp.sale_zone, SUM(counts.total) AS total '
            .'FROM ('.$counts.') AS counts '
            .'STRAIGHT_JOIN sales_pincode AS sp ON sp.pincode = counts.pincode '
            .'GROUP BY counts.awb_status, sp.sale_zone'
        )->getResult();
    }

    private function dashboard_order_summary($condition)
    {
        return $this->db
            ->table('order_waybills')
            ->select(
                'COUNT(*) AS shipment_count,
                COALESCE(SUM(weight), 0) AS total_weight,
                COALESCE(SUM(total), 0) AS actual_spend,
                COALESCE(SUM(
                    CASE
                        WHEN edd IS NOT NULL
                        AND edd != ""
                        AND edd < CURRENT_DATE()
                        AND awb_status != "Delivered"
                        THEN 1
                        ELSE 0
                    END
                ), 0) AS delayed_count',
                false
            )
            ->where($condition)
            ->get()
            ->getRow();
    }

    private function dashboard_zone_name($sale_zone)
    {
        $sale_zone = strtoupper(trim((string)$sale_zone));

        if(strpos($sale_zone, 'NE') === 0)
        {
            return 'North East';
        }
        if(strpos($sale_zone, 'N') === 0)
        {
            return 'North';
        }
        if(strpos($sale_zone, 'S') === 0)
        {
            return 'South';
        }
        if(strpos($sale_zone, 'E') === 0)
        {
            return 'East';
        }
        if(strpos($sale_zone, 'W') === 0)
        {
            return 'West';
        }
        if(strpos($sale_zone, 'C') === 0)
        {
            return 'Central';
        }

        return null;
    }

    private function dashboard_years($selected_year)
    {
        $current_year = (int)date('Y');
        $years = range($current_year, max(2000, $current_year - 10));

        if($selected_year !== '' && !in_array($selected_year, $years, true))
        {
            $years[] = $selected_year;
        }

        rsort($years, SORT_NUMERIC);
        return $years;
    }

}
