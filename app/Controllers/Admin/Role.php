<?php include 'Secure.php';
class Role extends Secure{
    function __construct() {  parent::__construct(); }

    public function index($count=0){
          if(!in_array("Add Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $condition='1=1';
        $config = array();
        $config["base_url"] = base_url() . "admin/role/index";
        $config["total_rows"] = $this->supportmodel->getRows('role',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('role',$config["per_page"], $page,'Desc',$condition);

        $data['key'] = $this->supportmodel->distinct_rows('role','id','ASC');

        $this->load->view('admin/header',['page_title'=>'Role']);
        $this->load->view('admin/master/role', $data);
        $this->load->view('admin/footer');
    }

    public function add_role()
    {
        if(!in_array("Add Access Control", $GLOBALS['permission'])){
            return redirect("admin/login/dashboard");
        }

        $login_role_id = $this->session->userdata('role');

        if($login_role_id == 1){

            $data['role'] = $this->supportmodel ->show_condition( 'role', 'ASC', ['status'=>1] );

        }else{

            $data['role'] =  $this->getChildRoles($login_role_id);
        }

        $this->load->view('admin/header');

        $this->load->view(
            'admin/master/add_role',
            $data
        );

        $this->load->view('admin/footer');
    }

    public function getChildRoles($parent_id)
    {
        $roles = $this->db ->where('parent_id',$parent_id) ->where('status',1) ->get('role') ->result();

        $all = [];

        foreach($roles as $r){

            $all[] = $r;

            $children =  $this->getChildRoles($r->id);

            if(!empty($children)){

                $all = array_merge(
                    $all,
                    $children
                );
            }
        }

        return $all;
    }
    public function insert_role(){

        $user = $this->session->userdata('admin_user');
        $updated_by = $user->id;
        $date = date('Y-m-d H:i:s');

        $post = $this->input->post();
        unset($post['submit']);

        $data = [
            'name'       => trim(strtoupper($post['name'])),
            'parent_id'  => !empty($post['parent_id']) ? $post['parent_id'] : NULL,
            'status'     => $post['status'],
            'created_at' => $date
        ];

        if ($this->supportmodel->insert('role', $data)) {
            $activityData = [
                'user_id' => $this->session->userdata('user_id'),
                'user_name' => $this->session->userdata('admin_user')->userName,
                'module_name' => 'Role',
                'action_type' => 'INSERT',
                'old_data' => null,
                'new_data' => json_encode($post),
                'ip_address' => $this->input->ip_address(),
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->supportmodel->save_activity_log($activityData);
            $this->session->set_flashdata('error','Successfully Added.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/role');
        } else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/role/add_role');
        }

    }

    public function edit_role($id)
    {
        if(!in_array("Add Access Control", $GLOBALS['permission'])){
            return redirect("admin/login/dashboard");
        }

        $login_role_id = $this->session->userdata('role_id');

        $data = $this->supportmodel->find('role',$id);

        if($login_role_id == 1){
            
            $role = $this->supportmodel ->show_condition( 'role', 'ASC', ['status'=>1] );

        }else{

            $role = $this->getChildRoles($login_role_id);
        }

        $this->load->view('admin/header');

        $this->load->view(
            'admin/master/edit_role',
            compact('data','role')
        );

        $this->load->view('admin/footer');
    }

    public function update_role($id)
    {
        $post = $this->input->post();

        $user = $this->session->userdata('admin_user');
        
        $oldData = $this->supportmodel->find('role', $id);

        $updated_by = $user->id;

        $data = [

            'name'       => $post['name'],

            'parent_id'  =>
                !empty($post['parent_id'])
                    ? $post['parent_id']
                    : NULL,

            'status'     => $post['status'],

            'updated_by' => $updated_by,
        ];

        if(
            $this->supportmodel->update('role',$data,$id)
        ){
            
            $logOldData = (array) $oldData;
            $logNewData = $post;
            $activityData = [

            'user_id' => $this->session->userdata('user_id'),
            'user_name' => $this->session->userdata('admin_user')->userName,
            'module_name' => 'Role',
            'action_type' => 'UPDATE',
            'old_data' => json_encode($logOldData),
            'new_data' => json_encode($logNewData),
            'ip_address' => $this->input->ip_address(),
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->supportmodel->save_activity_log($activityData);

            $this->session->set_flashdata(
                'error',
                'Successfully Updated.'
            );

            $this->session->set_flashdata(
                'error_class',
                'alert-success'
            );

            return redirect('admin/role');

        }else{

            $this->session->set_flashdata(
                'error',
                'Failed To Update.'
            );

            $this->session->set_flashdata(
                'error_class',
                'alert-danger' 
            );

            return redirect(
                "admin/role/edit_role/{$id}"
            );
        }
    } 

    public function delete_role(){  

        $id = $this->input->post('id'); 
        $oldData = $this->supportmodel->find('role', $id);
        
        if ($this->supportmodel->delete('role', $id)) {
            $logOldData = (array) $oldData;
            $activityData = [ 
                'user_id' => $this->session->userdata('user_id'), 
                'user_name' => $this->session->userdata('admin_user')->userName,
                'module_name' => 'Role',
                'action_type' => 'DELETE',  
                'old_data' => json_encode($logOldData),
                'new_data' => null,
                'ip_address' => $this->input->ip_address(),
                'created_at' => date('Y-m-d H:i:s')
            ];
 
            $this->supportmodel->save_activity_log($activityData);
            $this->session->set_flashdata('error','Successfully Delete.');
            $this->session->set_flashdata('error_class','alert-success');
        

        }else{
 
            $this->session->set_flashdata('error','Failed To Delete.');
            $this->session->set_flashdata('error_class','alert-danger');
        
        }
         return redirect('admin/role');
    }


    public function export_ticket_role()
    {
        $data = $this->supportmodel->show('role',$order='DESC');
        $filename = 'Role_list_' . date('Ymd_His') . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        fputcsv($output, ['#','Name','Created At','Status']);
        $i = 1;
        foreach ($data as $row) {
            $comments = $row->comment ?? '';
            $fixed = preg_replace('/}\s*{/', '},{', trim($comments));
            $decoded = json_decode($fixed);
            $firstComment = '';
            if (is_array($decoded) && isset($decoded[0]->comment)) {
                $firstComment = $decoded[0]->comment;
            }
                fputcsv($output, [
                   $i++,
                    $row->name ?? '',
                    $row->created_at ?? '',
                    $row->status == 1 ? 'Active' : 'Inactive'
                ]);
        }

        fclose($output);
        exit;
    }

    public function export_sample_role(){
          $this->load->helper('download');
        $file_path = FCPATH . 'assets/sample-import-role.csv';
        if (file_exists($file_path)) {
            force_download($file_path, NULL);
        } else {
            $this->session->set_flashdata('error', 'Some thing went wrong. Please try again.');
            $this->session->set_flashdata('error_class','alert-danger');
            redirect('admin/role');
        }
    }

    public function import_role(){
        $memData = array();
        if($this->input->post('importSubmit')){
             $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
             if($this->form_validation->run() == true){
                $insertCount = $updateCount = $rowCount = $notAddCount = 0;
                 if(is_uploaded_file($_FILES['file']['tmp_name'])){
                     $this->load->library('CSVReader');
                     $csvData = $this->csvreader->parse_csv($_FILES['file']['tmp_name']);
                    // / print_r($csvData); die();
                     if(!empty($csvData)){
                         $date = date('Y-m-d H:i:s');
                        foreach($csvData as $row){ $rowCount++;
                            $status =  $row['Status'] == 'Active' ? 1 : 0;
                            $memData = array( 

                                'name' => $row['Name'],
                                'status'=> $status,
                                'created_at' => $date
                            );
                             $condition = array('name' => $row['Name']);
                             $prevCount = $this->supportmodel->getRows('role',$condition);
                             if($prevCount > 0){
                                  $update = $this->supportmodel->update_condition('role',$memData, $condition);
                                  if($update){  $updateCount++; }
                            }else{
                                 $insert = $this->supportmodel->insert('role',$memData);
                                 if($insert){ $insertCount++;}
                            }
                        }
                        $notAddCount = ($rowCount - ($insertCount + $updateCount));
                        $successMsg = 'Role imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Updated ('.$updateCount.') | Not Inserted ('.$notAddCount.')';
                         $this->session->set_flashdata('error', $successMsg);
                         $this->session->set_flashdata('error_class','alert-success');
                    }
                }else{
                    $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                    $this->session->set_flashdata('error_class','alert-danger');
                }
            }else{
                $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
                $this->session->set_flashdata('error_class','alert-danger');
            }

        }
        redirect('admin/role');
    }
}