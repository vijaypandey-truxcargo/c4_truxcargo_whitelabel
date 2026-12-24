<?php include 'Secure.php';
class Users extends Secure{
    public function index($count=0){
        if(!in_array("Add Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $selected_role = $this->input->post('role');
        $selected_hub  = $this->input->post('hub');
        $selected_email = $this->input->post('email');
        $selected_name = $this->input->post('username');
        $selected_mobile = trim((string) $this->input->post('mobile'));
        $condition = "1=1";
        $config = array();
        if($count==='all'){
            $count=0;
            $this->session->unset_userdata(['apply', 'filter_role', 'filter_hub', 'filter_email', 'filter_name', 'filter_mobile']);
            return redirect('admin/users');
        }
        $config["base_url"] = base_url() . "admin/users/index";
        if(!empty($this->input->post('apply'))){
            $this->session->set_userdata('apply','apply');
            $this->session->set_userdata('filter_role', $selected_role);
            $this->session->set_userdata('filter_hub', $selected_hub);
            $this->session->set_userdata('filter_email', $selected_email);
            $this->session->set_userdata('filter_name', $selected_name);
            $this->session->set_userdata('filter_mobile', $selected_mobile);
        }
        $filter_role = $this->session->userdata('filter_role');
        $filter_hub  = $this->session->userdata('filter_hub');
        $filter_email = $this->session->userdata('filter_email');
        $filter_name  = $this->session->userdata('filter_name');
        $filter_mobile = (string) $this->session->userdata('filter_mobile');

        if (!empty($filter_role) && $filter_role != "All") {
            $condition .= " AND role = '".$filter_role."'";
        }
        if(!empty($filter_hub) && $filter_hub != "All") {
            $condition .= " AND user_assigned_hub IN (" . $filter_hub . ")";
        }
        if (!empty($filter_email)) {
             $filter_email = trim($filter_email);
            $condition .= " AND userEmail LIKE '%" . $filter_email . "%'";
        }
        if (!empty(trim($filter_name))) {
            $filter_name = trim($filter_name);
            $condition .= " AND userName LIKE '%".$filter_name."%'";
        }
        if ($filter_mobile !== '') {
            $condition .= " AND userPhone LIKE " . $this->db->escape('%' . $this->db->escape_like_str($filter_mobile) . '%') . " ESCAPE '!'";
        }
        $config["total_rows"] = $this->supportmodel->getRows('users',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('users',$config["per_page"], $page,'Desc',$condition);
        $data['selected_role'] = $selected_role ?? '';
        $data['selected_hub']  = $filter_hub;
        $data['selected_email'] = $filter_email;
        $data['selected_name']  = $filter_name;
        $data['selected_mobile'] = $filter_mobile;
        $data['key'] = $this->supportmodel->distinct_rows('users','id','ASC');
        $rolesList = $this->supportmodel->show('role');
        $hubList = $this->supportmodel->show('hub');
        $roles = [];
        foreach ($rolesList as $r) {
            $roles[$r->id] = $r->name;
        }
        $data['selected_role'] = $filter_role;
        $this->load->view('admin/header',['page_title'=>'Users']);
        $this->load->view('admin/user/list_user', ['data' => $data, 'roles' => $roles,'all_role' => $rolesList,'hub_list' =>$hubList]);
        $this->load->view('admin/footer');
    } 


    public function add()
    {

        if(!in_array("Add Access Control", $GLOBALS['permission'])){
            return redirect("admin/login/dashboard");
        }

        $hubs = $this->supportmodel->show_condition(
            'hub',
            'DESC',
            ['status'=>1]
        );

        $kyc = $this->supportmodel->show_condition(
            'kyc_type',
            'DESC',
            ['status'=>1]
        );

        $get_user = $this->session->userdata('admin_user');

        if($get_user->role == 1){

           $role = $this->supportmodel->show_condition( 'role', 'ASC', [ 'status'=> 1 ] );

        }else{
            
            $role = $this->supportmodel->show_condition( 'role', 'ASC', [ 'status'=>1, 'parent_id'=>$get_user->role ] );
        }

        $this->load->view('admin/header',['page_title' => 'Add Admin User']); 
        $this->load->view(
            'admin/user/add_user',
            compact('role','hubs','kyc')
        );
        $this->load->view('admin/footer');
    }

    public function getChildRoles($parent_id)
    {
        $roles = $this->db->where('parent_id', $parent_id)
                        ->where('status', 1)
                        ->get('role')
                        ->result();

        $all = [];

        foreach ($roles as $r) {
            $all[] = $r;
            $all = array_merge($all, $this->getChildRoles($r->id));
        }

        return $all;
    }

    public function insert()
    {
        $post = $this->input->post();
        $date = date('Y-m-d H:i:s');

        $email = $post['userEmail'];
        $exists_email = $this->supportmodel->getRows('users',array('userEmail'=> $post['userEmail']));

        if($exists_email > 0){
            $this->session->set_flashdata('error', 'Email Is already taken');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/users/add');
        }

        $config1 = [
            'upload_path'   => './uploads/users/profile_photo/',
            'max_size'      => '5000',
            'allowed_types' => 'jpg|jpeg|png'
        ];
        $this->load->library('upload', $config1);

        if(!empty($_FILES["profilePhoto"]["name"])){
            if($this->upload->do_upload('profilePhoto')){
                $file1 = $this->upload->data();
                $post['profile_photo'] = $file1["file_name"];
            } else {
                $upload_error = $this->upload->display_errors();
            }
        }
        $config2 = [
            'upload_path'   => './uploads/users/kyc/',
            'max_size'      => '5000',
            'allowed_types' => 'jpg|jpeg|png|pdf'
        ];
        $this->upload->initialize($config2);

        if(!empty($_FILES["kycDoc"]["name"])){
            if($this->upload->do_upload('kycDoc')){
                $file2 = $this->upload->data();
                $post['kyc_document'] = $file2["file_name"];
            } else {
                $upload_error = $this->upload->display_errors();
            }
        }

        $data = [
            'userName'           => $post['userName'],
            'userEmail'          => $post['userEmail'],
            'userPhone'          => $post['userPhone'],
            'password'           => $post['password'],
            'confirm_passowrd'   => $post['confirmPassword'],
            'role'               => $post['userRole'],
            'dob'                => $post['birthDate'] ?? '',
            'joining_date'       => $post['joinDate'],
            'default_user_hub'   => $post['user_assign_hub'] ? implode(',', $post['user_assign_hub']) : '',
            'kyc_type'           => $post['kycType'],
            'kyc_no'             => $post['kycNo'],
            'user_assigned_hub'  => implode(',', $post['userHubs']),
            'profile_photo'      => $post['profile_photo'] ?? '',
            'kyc_document'       => $post['kyc_document'] ?? '',
            'date'               => $date
        ];

        if ($this->supportmodel->insert('users', $data)) {
            
            $activityData = [

            'user_id' => $this->session->userdata('user_id'),

            'user_name' => $this->session->userdata('admin_user')->userName,

            'module_name' => 'Users',

            'action_type' => 'INSERT',

            'old_data' => null,

            'new_data' => json_encode($data),

            'ip_address' => $this->input->ip_address(),

            'created_at' => date('Y-m-d H:i:s')
        ];

            $this->supportmodel->save_activity_log($activityData);

            $this->session->set_flashdata('error', 'Successfully Added.');
            $this->session->set_flashdata('error_class', 'alert-success');
            return redirect('admin/users/');

        } else {

            $this->session->set_flashdata('error', 'Failed To Add.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/users/add');
        }
    }

    public function edit_user($id){
        if(!in_array("Add Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $data = $this->supportmodel->find('users',$id);
        $role = $this->supportmodel->show_condition('role', 'DESC', ['status' => 1]);
        $hubs = $this->supportmodel->show_condition('hub', 'DESC', ['status' => 1]);
        $kyc = $this->supportmodel->show_condition('kyc_type', 'DESC', ['status' => 1]);
        $this->load->view('admin/user/edit_user', compact('data','hubs','kyc','role'));
        $this->load->view('admin/footer');

    }

    public function update_user($id)
    {
        $post = $this->input->post();
        // echo '<pre>'; print_r($post); die();
        $date = date('Y-m-d H:i:s');
        $old_email = $this->supportmodel->find('users',$id);
        if($old_email->userEmail != $post['userEmail']){
            $exists_check_email = $this->supportmodel->getRows('users',array('userEmail'=>$post['userEmail']));
            if ($exists_check_email > 0) {
                $this->session->set_flashdata('error', 'Email already exists!');
                 $this->session->set_flashdata('error_class', 'alert-danger');
                redirect('admin/users/edit_user/'.$id);
            }
        }
        $config1 = [
            'upload_path'   => './uploads/users/profile_photo/',
            'max_size'      => '5000',
            'allowed_types' => 'jpg|jpeg|png'
        ];
        $this->load->library('upload', $config1);

        if(!empty($_FILES["profilePhoto"]["name"])){
            if($this->upload->do_upload('profilePhoto')){
                $file1 = $this->upload->data();
                $post['profile_photo'] = $file1["file_name"];
            }
        }
        $config2 = [
            'upload_path'   => './uploads/users/kyc/',
            'max_size'      => '5000',
            'allowed_types' => 'jpg|jpeg|png|pdf'
        ];
        $this->upload->initialize($config2);

        if(!empty($_FILES["kycDoc"]["name"])){
            if($this->upload->do_upload('kycDoc')){
                $file2 = $this->upload->data();
                $post['kyc_document'] = $file2["file_name"];
            }
        }
        $default_hub  = !empty($post['default_user_hub']) && is_array($post['default_user_hub']) ? implode(',', $post['default_user_hub']) : '';
        $user_hubs = !empty($post['userHubs']) && is_array($post['userHubs']) ? implode(',', $post['userHubs']) : '';
        $data = [
            'userName'           => $post['userName'],
            'userEmail'          => $post['userEmail'],
            'userPhone'          => $post['userPhone'],
            'role'               => $post['userRole'],
            'dob'                => $post['birthDate'] ?? '',
            'joining_date'       => $post['joinDate'],
            'kyc_type'           => $post['kycType'],
            'kyc_no'             => $post['kycNo'],
            'password'           => $post['password'],
            'default_user_hub'   => $default_hub,
            'user_assigned_hub'  => $user_hubs,
            'status'             => $post['status']
        ];

        if(isset($post['profile_photo'])){
            $data['profile_photo'] = $post['profile_photo'];
        }
        if(isset($post['kyc_document'])){
            $data['kyc_document'] = $post['kyc_document'];
        }
  
        if ($this->supportmodel->update('users',$data,$id)) {
            
            $logOldData = (array) $old_email;
            $logNewData = $data;
 
            $activityData = [

                'user_id' => $this->session->userdata('user_id'),

                'user_name' => $this->session->userdata('admin_user')->userName,

                'module_name' => 'Users',

                'action_type' => 'UPDATE',

                'old_data' => json_encode($logOldData),

                'new_data' => json_encode($logNewData),

                'ip_address' => $this->input->ip_address(),

                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->supportmodel->save_activity_log($activityData);
            
            $this->session->set_flashdata('error', 'Successfully Updated.');
            $this->session->set_flashdata('error_class', 'alert-success');
            return redirect('admin/users/index');

        } else {

            $this->session->set_flashdata('error', 'Failed To Update.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/users/edit_user/'.$id);
        }
    }

    public function delete()
    {
        $id = $this->input->post('id');

        // OLD DATA BEFORE DELETE
        $oldData = $this->supportmodel->find('users', $id);

        // DELETE USER
        if ($this->supportmodel->delete('users', $id)) {

            // CONVERT OBJECT TO ARRAY
            $logOldData = (array) $oldData;
            // SESSION USER
            $sessionUser = $this->session->userdata('admin_user'); 

            // ACTIVITY LOG DATA
            $activityData = [

                'user_id' => $this->session->userdata('user_id'),

                'user_name' => $sessionUser->userName,

                'module_name' => 'Users',

                'action_type' => 'DELETE',

                'old_data' => json_encode($logOldData),

                'new_data' => null,

                'ip_address' => $this->input->ip_address(),

                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->supportmodel->save_activity_log($activityData);

            // SUCCESS MESSAGE
            $this->session->set_flashdata( 'error', 'Successfully Delete.' );

            $this->session->set_flashdata('error_class','alert-success'); 
 
        } else {

            // FAILED MESSAGE
            $this->session->set_flashdata( 'error', 'Failed To Delete.' );

            $this->session->set_flashdata(
                'error_class',
                'alert-danger'
            );
        }

        return redirect('admin/users/index');
    }

    public function user_export()
    {
        $data = $this->supportmodel->show('users', 'DESC');

        $filename = 'UserList_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header("Pragma: no-cache");
        header("Expires: 0");

        $output = fopen('php://output', 'w');
        fputcsv($output, [
            '#','User Name','Email','Phone','Password','Role',
            'Date of Birth','Joining Date','Created At','Status'
        ]);

        $i = 1;

        foreach ($data as $row) {

            // fetch role name
            $roleData = $this->supportmodel->search('role', ['id' => $row->role]);
            $roleData = is_array($roleData) ? ($roleData[0] ?? null) : $roleData;
            $roleName = $roleData->name ?? 'N/A';

            // write row
            fputcsv($output, [
                $i++,
                $row->userName ?? '',
                $row->userEmail ?? '',
                $row->userPhone ?? '',
                $row->password ?? '',
                $roleName,
                $row->dob ?? '',
                $row->joining_date ?? '',
                $row->date ?? '',
                ($row->status == 1 ? 'Active' : 'Inactive')
            ]);
        }

    fclose($output);
    exit;
}


}