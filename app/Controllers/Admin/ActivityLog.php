<?php include 'Secure.php';
class ActivityLog extends Secure{
    function __construct() {
        parent::__construct();
    }

     public function index($count = 0)
    {
        if(!in_array("Add Access Control", $GLOBALS['permission'])){
            return redirect("admin/login/dashboard");
        }

        $filters = [];
        foreach (['user_name', 'module_name', 'action_type'] as $field) {
            $value = $this->input->get($field);
            $filters[$field] = is_string($value) ? trim($value) : '';
        }
        $applyFilters = function () use ($filters) {
            if ($filters['user_name'] !== '') $this->db->like('user_name', $filters['user_name']);
            foreach (['module_name', 'action_type'] as $field) {
                if ($filters[$field] !== '') $this->db->where($field, $filters[$field]);
            }
        };
        $data['filters'] = $filters;
        $data['modules'] = $this->db->distinct()->select('module_name')
            ->where('module_name !=', '')->order_by('module_name')->get('activity_logs')->result();
        $data['actions'] = $this->db->distinct()->select('action_type')
            ->where('action_type !=', '')->order_by('action_type')->get('activity_logs')->result();

        $config = array();

        $config["base_url"] = base_url() . "admin/activityLog/index";

        $applyFilters();
        $config["total_rows"] = $this->db->count_all_results('activity_logs');
        $config['reuse_query_string'] = TRUE;

        $config["per_page"] = 10;

        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;

        $data["count"] = $count;

        $data["links"] = $this->pagination->create_links();

        $applyFilters();
        $data['logs'] = $this->db->order_by('id', 'DESC')->limit($config['per_page'], (int) $page)
            ->get('activity_logs')->result();

        $customerIds = [];
        foreach ($data['logs'] as $log) {
            if (strcasecmp(trim((string)$log->module_name), 'Customer Service Charge') !== 0) {
                continue;
            }

            foreach ([$log->old_data, $log->new_data] as $jsonData) {
                $activityData = json_decode($jsonData, true);
                if (!is_array($activityData) || empty($activityData['customer_id'])) {
                    continue;
                }

                foreach (explode(',', (string)$activityData['customer_id']) as $customerId) {
                    $customerId = (int)trim($customerId);
                    if ($customerId > 0) {
                        $customerIds[$customerId] = $customerId;
                    }
                }
            }
        }

        $data['activity_customer_map'] = [];
        if (!empty($customerIds)) {
            $customers = $this->db
                ->select('id, code, username, first, last')
                ->where_in('id', array_values($customerIds))
                ->get('registration')
                ->result();

            foreach ($customers as $customer) {
                $name = trim($customer->first . ' ' . $customer->last);
                if ($name === '') {
                    $name = trim((string)$customer->username);
                }

                $label = trim((string)$customer->code);
                if ($name !== '') {
                    $label .= ($label !== '' ? ' - ' : '') . $name;
                }

                $data['activity_customer_map'][(int)$customer->id] = $label !== '' ? $label : (string)$customer->id;
            }
        }

        $this->load->view( 'admin/header', ['page_title' => 'Activity Logs'] );

        $this->load->view('admin/master/activity_logs',$data);

        $this->load->view('admin/footer');
    }

    public function user_login_activity($count = 0)
    {

        if (!in_array("User Login Activity", $GLOBALS['permission'])) {
                return redirect("admin/login/dashboard");
            }

        $selected_user_name = trim($this->input->post('user_name'));
        $selected_user_type = trim($this->input->post('login_type'));

        // Reset
        if ($this->input->post('reset')) {

            $this->session->unset_userdata('filter_user_name');
            $this->session->unset_userdata('filter_user_type');

            redirect('admin/activityLog/user_login_activity');
        }

        // Apply
        if ($this->input->post('apply')) {

            $this->session->set_userdata('filter_user_name', $selected_user_name);
            $this->session->set_userdata('filter_user_type', $selected_user_type);
        }

        $filter_user_name = $this->session->userdata('filter_user_name');
        $filter_user_type = $this->session->userdata('filter_user_type');

        $condition = "1=1";

        if (!empty($filter_user_name)) {
            $condition .= " AND name LIKE '%".$filter_user_name."%'";
        }

        if (!empty($filter_user_type)) {
            $condition .= " AND login_as = '".$filter_user_type."'";
        }

        $config = array();
        $config["base_url"] = base_url("admin/activityLog/user_login_activity");
        $config["total_rows"] = $this->supportmodel->getRows('user_login_activity', $condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;

        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();

        $data['code'] = $this->supportmodel->show_limit(
            'user_login_activity',
            $config["per_page"],
            $page,
            'DESC',
            $condition
        );

        $data['selected_user_name'] = $filter_user_name;
        $data['selected_user_type'] = $filter_user_type;

        $this->load->view('admin/header', ['page_title' => 'User Login Activity Report']);
        $this->load->view('admin/user_login_activity', $data);
        $this->load->view('admin/footer');
    } 

    public function software_screen_time_report($count = 0)
    { 
        if (!in_array("Screen Time Report", $GLOBALS['permission'])) {
            return redirect("admin/login/dashboard");
        } 

        if ($this->input->post('reset')) {

            $this->session->unset_userdata('filter_user_name');
        }
        $selected_user = trim($this->input->post('user_name'));

        if (!empty($this->input->post('apply'))) {
            $this->session->set_userdata('filter_user_name', $selected_user);
        }
        if ($this->input->post('reset')) {

            $this->session->unset_userdata('filter_user_name');
        }

        $filter_user_name = $this->session->userdata('filter_user_name');

        $condition = "1=1";

        if (!empty($filter_user_name)) {

            $user = $this->db
                        ->like('userName', $filter_user_name)
                        ->get('users')
                        ->result();

            if (!empty($user)) {

                $ids = array_column($user, 'id');
                $condition .= " AND user_id IN (" . implode(',', $ids) . ")";

            } else {

                $condition .= " AND 1=2";
            }
        }

        $config = array();
        $config["base_url"] = base_url("admin/activityLog/software_screen_time_report");
        $config["total_rows"] = $this->supportmodel->getRows('user_screen_time', $condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;

        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();

        $data['code'] = $this->supportmodel->show_limit(
            'user_screen_time',
            $config["per_page"],
            $page,
            'DESC',
            $condition
        );

        $data['selected_user_name'] = $filter_user_name;

        // User Map
        $users = $this->supportmodel->show('users');
        // echo '<pre>';
        // print_r($users); die();
        $user_map = [];
        foreach ($users as $u) {
            $user_map[$u->id] = $u->userName;
        }
        $data['user_map'] = $user_map;

        $this->load->view('admin/header', ['page_title' => 'Software Screen Time Report']);
        $this->load->view('admin/software_screen_time_report', $data);
        $this->load->view('admin/footer');
    }
    public function get_user_name()
    {
        $userId = (int)$this->input->post('user_id');
        $user = $userId > 0 ? $this->supportmodel->find('users', $userId) : null;

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status' => !empty($user),
                'user_name' => !empty($user) ? $user->userName : ''
            ]));
    }
}
