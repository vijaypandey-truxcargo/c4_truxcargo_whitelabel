<?php include 'Secure.php';
class Control extends Secure{
    function __construct() { parent::__construct();}

    private function apply_control_filters($username, $role)
    {
        $this->db->from('control');
        $this->db->join('users', 'control.type = users.userName', 'left');
        $this->db->join('role', 'users.role = role.id', 'left');

        if ($username !== '') {
            $this->db->like('control.type', $username);
        }

        if ($role !== '' && $role !== 'All') {
            $this->db->where('users.role', (int) $role);
        }
    }

    private function get_control_rows($username, $role, $limit = null, $offset = 0)
    {
        $this->db->select(
            'control.id,
             control.type,
             control.permission,
             users.userName,
             users.role,
             role.name as role_name'
        );

        $this->apply_control_filters($username, $role);
        $this->db->order_by('control.id', 'ASC');

        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }

        return $this->db->get()->result();
    }

    private function get_control_total($username, $role)
    {
        $this->apply_control_filters($username, $role);
        return $this->db->count_all_results();
    }

    private function get_control_pagination($username, $role, $total_rows)
    {
        $config = array(
            'base_url' => base_url().'admin/control/index',
            'total_rows' => $total_rows,
            'per_page' => 10,
            'uri_segment' => 4
        );

        $query_string = http_build_query(array_filter([
            'username' => $username,
            'role' => $role
        ], function($value) {
            return $value !== '';
        }));

        if ($query_string !== '') {
            $config['suffix'] = '?'.$query_string;
            $config['first_url'] = $config['base_url'].'?'.$query_string;
        }

        $this->pagination->initialize($config);
        return $config;
    }

     public function index($count = 0)
    {
        if(!in_array("View Access Control", $GLOBALS['permission'])){
            return redirect("admin/login/dashboard");
        }

        $username = trim((string) $this->input->get('username', TRUE));
        $role = trim((string) $this->input->get('role', TRUE));

        $config = $this->get_control_pagination(
            $username,
            $role,
            $this->get_control_total($username, $role)
        );
    
        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
    
        $data["count"] = $count;
    
        $data["links"] =  $this->pagination->create_links();
    
        $data['code'] = $this->get_control_rows(
            $username,
            $role,
            $config['per_page'],
            $page
        );
        $data['roles'] = $this->supportmodel->select_rows('role', 'id,name', 'ASC');
        $data['selected_username'] = $username;
        $data['selected_role'] = $role;
    
        $this->load->view(
            'admin/header',
            ['page_title'=>'Access Control']
        );
    
        $this->load->view(
            'admin/view_control',
            $data
        );
    
        $this->load->view(
            'admin/footer'
        );
    } 

    public function ajax_search()
    {
        if(!in_array("View Access Control", $GLOBALS['permission'])){
            return $this->output
                ->set_status_header(403)
                ->set_content_type('application/json')
                ->set_output(json_encode(['message' => 'Permission denied.']));
        }

        $username = trim((string) $this->input->get('username', TRUE));
        $role = trim((string) $this->input->get('role', TRUE));
        $total_rows = $this->get_control_total($username, $role);
        $config = $this->get_control_pagination($username, $role, $total_rows);

        $data = [
            'code' => $this->get_control_rows($username, $role, $config['per_page'], 0),
            'count' => 0
        ];

        $rows = $this->load->view('admin/control_rows', $data, TRUE);

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'rows' => $rows,
                'links' => $this->pagination->create_links(),
                'total_rows' => $total_rows
            ]));
    }
    
    public function add(){   
        if(!in_array("Add Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $data['user'] = $this->supportmodel->select_rows('users','id,userName','ASC');  
        $data['role'] = $this->supportmodel->select_rows('role','id,name','ASC');  
        
        $this->load->view('admin/add_control',$data);
        $this->load->view('admin/footer');
    }
    public function insert(){
       
        $condition = ['type' => $this->input->post('type')];
        $check_exist = $this->supportmodel->getRows('control', $condition);
        if(!$check_exist){
            $post['type'] = $this->input->post('type');
             $post['permission'] = implode(',', $this->input->post('permission'));
            $controlId = $this->supportmodel->insert('control', $post);
            if($controlId){
                $this->activitylogger->log('Access Control', 'INSERT', $controlId, null, $post);
                $this->session->set_flashdata('error','Successfully Added.');
                $this->session->set_flashdata('error_class','alert-success');
                return redirect('admin/control/');  
            }else{
                $this->session->set_flashdata('error','Failed to Add.');
                $this->session->set_flashdata('error_class','alert-danger');
                return redirect('admin/control/add');   
            }

       }else{
            $this->session->set_flashdata('error','Already Added.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/control/add');   
       }
       
    }
    public function delete(){
        $id = (int)$this->input->post('id');
        $oldData = $this->supportmodel->find('control', $id);
        $deleted = $this->supportmodel->delete('control', $id);
        if ($deleted) {
            $this->activitylogger->log('Access Control', 'DELETE', $id, $oldData, null);
        }
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/control/');  
    }
     public function edit($id){ 
          if(!in_array("Add Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
          $this->load->view('admin/header');
          $data['data'] = $this->supportmodel->find('control',$id);
          $data['user'] = $this->supportmodel->select_rows('users','userName','ASC');  
         $this->load->view('admin/edit_control', $data);
         $this->load->view('admin/footer');
    }
    
    public function update($id){
         $post['type']= $this->input->post('type');
         $post['permission'] = implode(',', $this->input->post('permission'));
         $oldData = $this->supportmodel->find('control', $id);
         if($this->supportmodel->update('control',$post,$id)){ 
             $this->activitylogger->log('Access Control', 'UPDATE', $id, $oldData, $post);
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/control/');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger'); 
            return redirect("admin/control/edit/{$id}");            
        }
    } 
     public function login_as(){ 
         if(!in_array("View Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
         $this->load->view('admin/header');
         if(!in_array("Sales Head", $GLOBALS['permission']) && in_array("Sales Mapping", $GLOBALS['permission'])){
             $key['data'] = $this->supportmodel->select_rows('sales_client','login_id','ASC',array('userid'=>$this->session->userdata('user_id'))); 
             $key['table']='sales_client';
             $key['user'] = function($id){
               $u =  $this->supportmodel->find_col('registration','first,last,username',$id); 
               return $u->first.' '.$u->last.' ('.$u->username.')';
             };
         } 
         else { $key['data'] = $this->supportmodel->select_rows('registration','id,code,first,last,username','ASC');  $key['table']='registration';}
         $this->load->view('admin/login_as', $key);
         $this->load->view('admin/footer');
    }
    // public function login() {
    //     $login_id = $this->input->post('login_id');
    //     $this->session->set_userdata('login_id',$login_id); 
    //     $this->session->set_userdata('business','B2B');
    //     return redirect('dashboard'); 
    // }
    public function login()
    {
        $login_id = $this->input->post('login_id');

        $this->session->set_userdata('login_id', $login_id);
        $this->session->set_userdata('business', 'B2B');
 
        // Admin Login As Flag
        $this->session->set_userdata('login_as_admin', 1);

        return redirect('dashboard');
    }
 }
