<?php

namespace App\Controllers\Admin;
class Role extends MasterController
{
    public function index($count=0){
          if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
        $condition='1=1';
        $config = array();
        $config["base_url"] = site_url("admin/role/index");
        $config["total_rows"] = $this->supportmodel->getRows('role',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->masterPagination($config);
        $page = ($this->masterSegment(4))? $this->masterSegment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->masterLinks();
        $data['code'] = $this->supportmodel->show_limit('role',$config["per_page"], $page,'Desc',$condition);

        $data['key'] = $this->supportmodel->distinct_rows('role','id','ASC');

        $this->masterView('admin/header',['page_title'=>'Role']);
        $this->masterView('admin/master/role', $data);
        return $this->masterView('admin/footer');
    }

    public function add_role()
    {
        if(! $this->hasMasterPermission()){
            return $this->masterRedirect("admin/login/dashboard");
        }

        $login_role_id = (session()->get('admin_user')->role ?? 0);

        if($login_role_id == 1){

            $data['role'] = $this->supportmodel ->show_condition( 'role', 'ASC', ['status'=>1] );

        }else{

            $data['role'] =  $this->getChildRoles($login_role_id);
        }

        $this->masterView('admin/header');

        $this->masterView(
            'admin/master/add_role',
            $data
        );

        return $this->masterView('admin/footer');
    }

    protected function getChildRoles($parent_id, array $visited = [])
    {
        if (in_array((int) $parent_id, $visited, true)) {
            return [];
        }
        $visited[] = (int) $parent_id;
        $roles = $this->db ->where('parent_id',$parent_id) ->where('status',1) ->get('role') ->getResult();

        $all = [];

        foreach($roles as $r){

            $all[] = $r;

            $children =  $this->getChildRoles($r->id, $visited);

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

        $user = session()->get('admin_user');
        $updated_by = $user->id;
        $date = date('Y-m-d H:i:s');

        $post = $this->masterPost();
        unset($post['submit']);

        $data = [
            'name'       => trim(strtoupper($post['name'])),
            'parent_id'  => !empty($post['parent_id']) ? $post['parent_id'] : NULL,
            'status'     => $post['status'],
            'created_at' => $date
        ];

        if ($this->supportmodel->insert('role', $data)) {
            $activityData = [
                'user_id' => session()->get('admin_login_id'),
                'user_name' => session()->get('admin_user')->userName,
                'module_name' => 'Role',
                'action_type' => 'INSERT',
                'old_data' => null,
                'new_data' => json_encode($post),
                'ip_address' => $this->request->getIPAddress(),
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->supportmodel->save_activity_log($activityData);
            session()->setFlashdata('error','Successfully Added.');
            session()->setFlashdata('error_class','alert-success');
            return $this->masterRedirect('admin/role');
        } else {
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/role/add_role');
        }

    }

    public function edit_role($id)
    {
        if(! $this->hasMasterPermission()){
            return $this->masterRedirect("admin/login/dashboard");
        }

        $login_role_id = session()->get('admin_user')->role ?? 0;

        $data = $this->supportmodel->find('role',$id);

        if($login_role_id == 1){
            
            $role = $this->supportmodel ->show_condition( 'role', 'ASC', ['status'=>1] );

        }else{

            $role = $this->getChildRoles($login_role_id);
        }

        $this->masterView('admin/header');

        $this->masterView(
            'admin/master/edit_role',
            compact('data','role')
        );

        return $this->masterView('admin/footer');
    }

    public function update_role($id)
    {
        $post = $this->masterPost();
        $parentId = (int) ($post['parent_id'] ?? 0);
        $descendants = array_map('intval', array_column($this->getChildRoles($id), 'id'));
        if ($parentId === (int) $id || in_array($parentId, $descendants, true)) {
            session()->setFlashdata('error', 'A role cannot be its own parent or have a descendant as its parent.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect('admin/role/edit_role/' . $id);
        }

        $user = session()->get('admin_user');
        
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

            'user_id' => session()->get('admin_login_id'),
            'user_name' => session()->get('admin_user')->userName,
            'module_name' => 'Role',
            'action_type' => 'UPDATE',
            'old_data' => json_encode($logOldData),
            'new_data' => json_encode($logNewData),
            'ip_address' => $this->request->getIPAddress(),
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->supportmodel->save_activity_log($activityData);

            session()->setFlashdata(
                'error',
                'Successfully Updated.'
            );

            session()->setFlashdata(
                'error_class',
                'alert-success'
            );

            return $this->masterRedirect('admin/role');

        }else{

            session()->setFlashdata(
                'error',
                'Failed To Update.'
            );

            session()->setFlashdata(
                'error_class',
                'alert-danger' 
            );

            return $this->masterRedirect(
                "admin/role/edit_role/{$id}"
            );
        }
    } 

    public function delete_role(){  

        $id = $this->masterPost('id');
        $oldData = $this->supportmodel->find('role', $id);
        
        if ($this->supportmodel->delete('role', $id)) {
            $logOldData = (array) $oldData;
            $activityData = [ 
                'user_id' => session()->get('admin_login_id'),
                'user_name' => session()->get('admin_user')->userName,
                'module_name' => 'Role',
                'action_type' => 'DELETE',  
                'old_data' => json_encode($logOldData),
                'new_data' => null,
                'ip_address' => $this->request->getIPAddress(),
                'created_at' => date('Y-m-d H:i:s')
            ];
 
            $this->supportmodel->save_activity_log($activityData);
            session()->setFlashdata('error','Successfully Delete.');
            session()->setFlashdata('error_class','alert-success');
        

        }else{
 
            session()->setFlashdata('error','Failed To Delete.');
            session()->setFlashdata('error_class','alert-danger');
        
        }
         return $this->masterRedirect('admin/role');
    }


    public function export_ticket_role()
    {
        $data = $this->supportmodel->show('role',$order='DESC');
        $filename = 'Role_list_' . date('Ymd_His') . '.csv';

        $output = fopen('php://temp', 'w+');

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

        return $this->masterCsvResponse($output, $filename);
    }

    public function export_sample_role(){

        $file_path = FCPATH . 'assets/sample-import-role.csv';
        if (file_exists($file_path)) {
            return $this->masterDownload($file_path, NULL);
        } else {
            session()->setFlashdata('error', 'Some thing went wrong. Please try again.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/role');
        }
    }

    public function import_role(){
        $memData = array();
        if($this->masterPost('importSubmit')){
             $this->form_validation->setRule('file', 'CSV file', 'uploaded[file]|ext_in[file,csv]');
             if($this->form_validation->run($this->masterPost()) == true){
                $insertCount = $updateCount = $rowCount = $notAddCount = 0;
                 if($this->masterCsvUpload() !== null){
                     $this->masterLibrary('CSVReader');
                     $csvData = $this->csvreader->parse_csv($this->masterCsvUpload()->getTempName());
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
                         session()->setFlashdata('error', $successMsg);
                         session()->setFlashdata('error_class','alert-success');
                    }
                }else{
                    session()->setFlashdata('error', 'Error on file upload, please try again.');
                    session()->setFlashdata('error_class','alert-danger');
                }
            }else{
                session()->setFlashdata('error', 'Invalid file, please select only CSV file.');
                session()->setFlashdata('error_class','alert-danger');
            }

        }
        return $this->masterRedirect('admin/role');
    }
}
