<?php include 'Secure.php';
class Master extends Secure{
    function __construct() {  parent::__construct(); }

    public function hub_masters($count = 0)
    {
        if (!in_array("Add Access Control", $GLOBALS['permission'])) {
            return redirect("admin/login/dashboard");
        }

        // FILTER
        $selected_code   = $this->input->post('code');
        $selected_status = $this->input->post('status');

        if (!empty($this->input->post('apply'))) {
            $this->session->set_userdata('filter_hub_code', $selected_code);
            $this->session->set_userdata('filter_hub_status', $selected_status);
        }

        $filter_code   = $this->session->userdata('filter_hub_code');
        $filter_status = $this->session->userdata('filter_hub_status');

        $condition = "1=1";

        if (!empty($filter_code) && $filter_code != "All") {
            $condition .= " AND code = '".$filter_code."'";
        }

        if ($filter_status !== "" && $filter_status !== null && $filter_status != "All") {
            $condition .= " AND status = '".$filter_status."'";
        }

        // PAGINATION
        $config["base_url"] = base_url() . "admin/master/hub_masters";
        $config["total_rows"] = $this->supportmodel->getRows('hub', $condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;

        $data["count"] = $page;
        $data["links"] = $this->pagination->create_links();

        $data['code'] = $this->supportmodel->show_limit(
            'hub',
            $config["per_page"],
            $page,
            'DESC',
            $condition
        );

        $data['hub_list'] = $this->supportmodel->show('hub');

        $data['selected_code']   = $filter_code;
        $data['selected_status'] = $filter_status;

        $this->load->view('admin/header', ['page_title' => 'Hub Master']);
        $this->load->view('admin/master/hub', $data);
        $this->load->view('admin/footer');
    }


    public function add_hub(){

    if(!in_array("Add Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $data = $this->supportmodel->show('hub',$order='ASC');
      $companies =   $this->supportmodel->show_condition('company','ASC',array('status'=> 1));

      $this->load->view('admin/header');
      $this->load->view('admin/master/add_hub',compact('data','companies'));
      $this->load->view('admin/footer');
    }

    public function insert_hub(){

        $user = $this->session->userdata('admin_user');
        $updated_by = $user->id;
        $date = date('Y-m-d H:i:s');

        $post = $this->input->post();
        unset($post['submit']);

        $data = [
            'code'       => $post['code'],
            'name'       => $post['name'],
            'type'       => $post['type'],
            'email_id'   => $post['email_id'],
            'company'    => $post['company'],
            'phone'      => $post['phone'],
            'address'    => $post['address'],
            'status'     => $post['status'],
            'created_at' => $date,
            'updated_by' => $updated_by,
        ];

        if ($this->supportmodel->insert('hub', $data)) {
        
        // ACTIVITY LOG DATA
        
            $activityData = [
                'user_id' => $this->session->userdata('user_id'),
                'user_name' => $this->session->userdata('admin_user')->userName,
                'module_name' => 'Hub',
                'action_type' => 'INSERT', 
                'old_data' => null,
                'new_data' => json_encode($data),
                'ip_address' => $this->input->ip_address(),
                'created_at' => date('Y-m-d H:i:s')
            ];
    
            // SAVE ACTIVITY LOG
            $this->supportmodel->save_activity_log($activityData);
        
            $this->session->set_flashdata('error','Successfully Added.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/master/hub_masters');
        } else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/master/add_hub');
        }

    }

    public function edit_hub($id){
        if(!in_array("Add Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $condition = "hub.id=$id";
        $data = $this->supportmodel->inner_join('hub','company','company.id as company_id,company.name as company_name,hub.id,hub.code,hub.code,hub.type,hub.name,hub.phone,hub.email_id,hub.address,hub.status','hub.company=company.id',$condition);
        $data = $data[0];
        $companies =   $this->supportmodel->show_condition('company','ASC',array('status'=> 1));
        $this->load->view('admin/master/edit_hub', compact('data','companies'));
        $this->load->view('admin/footer');
    }

    public function update_hub($id){
         $post= $this->input->post();
         $user = $this->session->userdata('admin_user');
         $updated_by = $user->id;
         $oldData = $this->supportmodel->find('hub', $id);
         unset($post['submit']);
         unset($post['Update']);
            $data = [
            'code'       => $post['code'],
            'name'       => $post['name'],
            'type'       => $post['type'],
            'email_id'   => $post['email_id'],
            'company'    => $post['company'],
            'phone'      => $post['phone'],
            'address'    => $post['address'],
            'status'     => $post['status'],
            'updated_by' => $updated_by,
        ];
         if($this->supportmodel->update('hub',$data,$id)){
                 $logOldData = (array) $oldData;
                $logNewData = $data;
                $activityData = [
    
                'user_id' => $this->session->userdata('user_id'),
                'user_name' => $this->session->userdata('admin_user')->userName,
                'module_name' => 'Hub',
                'action_type' => 'UPDATE',
                'old_data' => json_encode($logOldData),
                'new_data' => json_encode($logNewData),
                'ip_address' => $this->input->ip_address(),
                'created_at' => date('Y-m-d H:i:s')
            ];
    
            // SAVE ACTIVITY LOG
             $this->supportmodel->save_activity_log($activityData);
            
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/master/hub_masters');
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/master/edit_hub/{$id}");
        }
    }

     public function delete_hub()
    {

            $id = $this->input->post('id');
            $oldData = $this->supportmodel->find('hub', $id);

              if ($this->supportmodel->delete('hub', $id)) {

            // CONVERT OBJECT TO ARRAY
            $logOldData = (array) $oldData;

            // ACTIVITY LOG DATA
            $activityData = [

            'user_id' => $this->session->userdata('user_id'),
            'user_name' => $this->session->userdata('admin_user')->userName,
            'module_name' => 'Hub',
            'action_type' => 'DELETE',
            'old_data' => json_encode($logOldData),
            'new_data' => null,
            'ip_address' => $this->input->ip_address(),
            'created_at' => date('Y-m-d H:i:s')
        ];

        // SAVE ACTIVITY LOG
        $this->supportmodel->save_activity_log($activityData);

        // SUCCESS MESSAGE
        $this->session->set_flashdata('error','Successfully Delete.');

        $this->session->set_flashdata('error_class','alert-success');

    } else {

        // FAILED MESSAGE
        $this->session->set_flashdata('error','Failed To Delete.');

        $this->session->set_flashdata('error_class','alert-danger');
    }

        return redirect('admin/master/hub_masters');
    }


    public function export_ticket_hub()
    {
        $data = $this->supportmodel->show('hub',$order='DESC');
        $filename = 'Hub_Master_' . date('Ymd_His') . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        fputcsv($output, ['#','Code','Type','Name','Phone','Email id','Company','Addeess','Created At','Status']);
        $i = 1;
        foreach ($data as $row) {
              $company = $this->supportmodel->search('company', ['id' => $row->company]);
                $company = is_array($company) ? $company[0] : $company;
                $company_code = $company->code ?? $company->code ?? null;
                fputcsv($output, [
                   $i++,
                    $row->code ?? '',
                    $row->type ?? '',
                    $row->name ?? '',
                    $row->phone ?? '',
                    $row->email_id ?? '',
                    $company_code ?? '',
                    $row->address ?? '',
                    $row->created_at ?? '',
                    $row->status == 1 ? 'Active' : 'Inactive'
                ]);
        }

        fclose($output);
        exit;
    }

    public function import_hub()
    {
        if ($this->input->post('importSubmit')) {
    
            if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0) {
                $this->session->set_flashdata('error', 'No file uploaded.');
                $this->session->set_flashdata('error_class', 'alert-danger');
                redirect('admin/master/hub_masters');
            }
    
            $filePath = $_FILES['file']['tmp_name'];
            $raw = file_get_contents($filePath);
            $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
            file_put_contents($filePath, $raw);
    
            $csv = array_map('str_getcsv', file($filePath));
    
            if (empty($csv) || count($csv) < 2) {
                $this->session->set_flashdata('error', 'CSV file is empty.');
                $this->session->set_flashdata('error_class', 'alert-danger');
                redirect('admin/master/hub_masters');
            }
    
            $header = array_map('trim', $csv[0]);
            $csvData = [];
    
            for ($i = 1; $i < count($csv); $i++) {
                if (count($csv[$i]) == count($header)) {
                    $csvData[] = array_combine($header, $csv[$i]);
                }
            }
    
    
            $insertCount = 0;
            $updateCount = 0;
            $rowCount = 0;
            $companyNotFound = 0;
            $inactiveCompanyCount = 0;
    
            $missingCompanies = [];
            $inactiveCompanies = [];
    
            foreach ($csvData as $row) {
    
                $rowCount++;
    
                if (empty(trim($row['Code']))) {
                    continue;
                }
                
                $status = (trim($row['Status']) === 'Active') ? 1 : 0;
    
                $company = $this->supportmodel->search('company', ['code' => trim($row['Company Code'])]);
                
                if (empty($company)) {
                    $companyNotFound++;
                    $missingCompanies[] = $row['Company Code'];
                    continue;
                }
    
                $company = is_array($company) ? $company[0] : $company;
    
                if ($company->status == 0) {
                    $inactiveCompanyCount++;
                    $inactiveCompanies[] = $row['Company Code'];
                    continue;
                }
    
                $company_id = $company->id ?? $company->company_id ?? null;

                $memData = [
                    'code'       => trim($row['Code']),
                    'name'       => trim($row['Name']),
                    'type'       => trim($row['Type']),
                    'email_id'   => $row['Email'] ?? '',
                    'company'    => $company_id,
                    'address'    => $row['Address'] ?? '',
                    'phone'      => $row['Phone'] ?? '',
                    'status'     => $status,
                    'created_at' => date('Y-m-d H:i:s')
                ];
    
                $condition = ['code' => trim($row['Code'])];
                $prevCount = $this->supportmodel->getRows('hub', $condition);
                $prevHub = $this->db->where($condition)->get('hub')->row_array();
    
                if ($prevCount > 0) {
                    if ($this->supportmodel->update_condition('hub', $memData, $condition)) {
                        $updateCount++;
                        
                        $activityData = [

                        'user_id' => $this->session
                            ->userdata('user_id'),

                        'user_name' => $this->session->userdata('admin_user')->userName,

                        'module_name' => 'UPDATE WHILE IMPORT HUB',

                        'action_type' => 'UPDATE',

                        'old_data' => json_encode(
                            $prevHub
                        ),

                        'new_data' => json_encode(
                            $memData
                        ),

                        'ip_address' => $this->input
                            ->ip_address(),

                        'created_at' => date(
                            'Y-m-d H:i:s'
                        )
                    ];

                    $this->supportmodel->save_activity_log($activityData);
                        
                    }
                } else {
                    if ($this->supportmodel->insert('hub', $memData)) {
                        $insertCount++;
                        $activityData = [

                        'user_id' => $this->session->userdata('user_id'),
                        'user_name' => $this->session->userdata('admin_user')->userName,
                        'module_name' => 'Hub',
                        'action_type' => 'INSERT',
                        'old_data' => null,
                        'new_data' => json_encode(
                            $memData
                        ),
                        'ip_address' => $this->input->ip_address(),
                        'created_at' => date('Y-m-d H:i:s')
                    ];

                       $this->supportmodel->save_activity_log($activityData);
                    
                    }
                }
            } 
    
            $notAddCount = $rowCount - ($insertCount + $updateCount + $companyNotFound + $inactiveCompanyCount);
    
            $msg  = "Hub import done. Total ($rowCount) | Inserted ($insertCount) | Updated ($updateCount)";
            $msg .= " | Not Inserted ($notAddCount)";
            $msg .= " | Company Not Found ($companyNotFound)";
            $msg .= " | Inactive Companies ($inactiveCompanyCount)";
    
            if (!empty($missingCompanies)) {
                $msg .= "<br><b>Missing Companies:</b> " . implode(', ', array_unique($missingCompanies));
            }
    
            if (!empty($inactiveCompanies)) {
                $msg .= "<br><b>Inactive Companies:</b> " . implode(', ', array_unique($inactiveCompanies));
            }
    
            $this->session->set_flashdata('error', $msg);
            $this->session->set_flashdata('error_class', 'alert-success');
    
            redirect('admin/master/hub_masters');
        }
    
        redirect('admin/master/hub_masters');
    }

   public function export_sample_hub(){
        $this->load->helper('download');
        $file_path = FCPATH . 'assets/sample-import-hub.csv';
        if (file_exists($file_path)) {
            force_download($file_path, NULL);
        } else {
            $this->session->set_flashdata('error', 'Some thing went wrong. Please try again.');
            $this->session->set_flashdata('error_class','alert-danger');
            redirect('admin/kycType');
        }
    }


}