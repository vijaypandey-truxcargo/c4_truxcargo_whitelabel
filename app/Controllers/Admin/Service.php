<?php include 'Secure.php';
class Service extends Secure{
    function __construct() {  parent::__construct(); }

    public function index($count = 0)
    {
        if (!in_array("Add Access Control", $GLOBALS['permission'])) {
            return redirect("admin/login/dashboard");
        }

        // FILTER
        $selected_name   = $this->input->post('name');
        $selected_code   = $this->input->post('code');
        $selected_status = $this->input->post('status');

        if (!empty($this->input->post('apply'))) {

            $this->session->set_userdata('filter_service_name', $selected_name);
            $this->session->set_userdata('filter_service_code', $selected_code);
            $this->session->set_userdata('filter_service_status', $selected_status);
        }

        $filter_name   = $this->session->userdata('filter_service_name');
        $filter_code   = $this->session->userdata('filter_service_code');
        $filter_status = $this->session->userdata('filter_service_status');

        $condition = "1=1";

        if (!empty($filter_name) && $filter_name != "All") {
            $condition .= " AND name = '".$filter_name."'";
        }

        if (!empty($filter_code) && $filter_code != "All") {
            $condition .= " AND code = '".$filter_code."'";
        }

        if ($filter_status !== "" && $filter_status !== null && $filter_status != "All") {
            $condition .= " AND status = '".$filter_status."'";
        }

        // PAGINATION
        $config = array();
        $config["base_url"] = base_url() . "admin/service";
        $config["total_rows"] = $this->supportmodel->getRows('service', $condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;

        $data["count"] = $page;
        $data["links"] = $this->pagination->create_links();

        $data['code'] = $this->supportmodel->show_limit(
            'service',
            $config["per_page"],
            $page,
            'DESC',
            $condition
        );

        $data['key'] = $this->supportmodel->show('service');

        $data['selected_name']   = $filter_name;
        $data['selected_code']   = $filter_code;
        $data['selected_status'] = $filter_status;

        $this->load->view('admin/header', ['page_title' => 'Service']);
        $this->load->view('admin/master/service', $data);
        $this->load->view('admin/footer');
    }

    public function add_service(){
        if(!in_array("Add Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $vendors =   $this->supportmodel->show_condition('vendor','ASC',array('status'=> 1));
        $companies =   $this->supportmodel->show_condition('company','ASC',array('status'=> 1));
        $mode =  $this->supportmodel->show_condition('mode','ASC',array('status'=> 1));
        $this->load->view('admin/header',['page_title' => 'Add Service']);
        $this->load->view('admin/master/add_service',compact('vendors','companies','mode')); 
        $this->load->view('admin/footer');
    }

    public function insert_service(){

        $user = $this->session->userdata('admin_user');

        $updated_by = $user->id;
        $date = date('Y-m-d H:i:s');

        $post = $this->input->post();
        $post['vendor'] = implode(',', $post['vendor']);
        $post['mode'] = trim($post['mode']);
        unset($post['submit']);

        if ($this->supportmodel->insert('service', $post)) {
            
            $activityData = [
                'user_id' => $this->session->userdata('user_id'),
                'user_name' => $this->session->userdata('admin_user')->userName,
                'module_name' => 'Service',
                'action_type' => 'INSERT',
                'old_data' => null,
                'new_data' => json_encode($post),
                'ip_address' => $this->input->ip_address(),
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $this->supportmodel->save_activity_log($activityData);
            $this->session->set_flashdata('error','Successfully Added.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/service');
        } else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/service/add_service');
        }

    }

    public function edit_service($id){
        if(!in_array("Add Access Control", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $service = $this->supportmodel->find('service',$id);
        $vendors = $this->supportmodel->show('vendor', 'ASC');
        $mode =   $this->supportmodel->show_condition('mode','ASC',array('status'=> 1));
        $companies =   $this->supportmodel->show_condition('company','ASC',array('status'=> 1));
        $this->load->view('admin/master/edit_service', compact('service','companies','vendors','mode'));
         $this->load->view('admin/footer');
    }

    public function update_service($id){
        
        $post= $this->input->post();
        $user = $this->session->userdata('admin_user');
        $oldData = $this->supportmodel->find('service', $id);

        $post['vendor'] = implode(',', $post['vendor']);
        $post['mode'] = trim($post['mode']);
         unset($post['submit']);
         unset($post['Update']);
        if($this->supportmodel->update('service',$post,$id)){
            $logOldData = (array) $oldData;
            $logNewData = $post;
            $activityData = [

                'user_id' => $this->session->userdata('user_id'),
                'user_name' => $this->session->userdata('admin_user')->userName,
                'module_name' => 'Service',
                'action_type' => 'UPDATE',
                'old_data' => json_encode($logOldData),
                'new_data' => json_encode($logNewData),
                'ip_address' => $this->input->ip_address(),
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $this->supportmodel->save_activity_log($activityData);
            $this->session->set_flashdata('error','Successfully Updated.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/service');
        }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/service/edit_service/{$id}");
        }
    }

    public function delete_service(){
        $id = $this->input->post('id');
        $oldData = $this->supportmodel->find('service', $id);
        if ($this->supportmodel->delete('service', $id)) {
            $logOldData = (array) $oldData;
            $activityData = [

                'user_id' => $this->session->userdata('user_id'),
                'user_name' => $this->session->userdata('admin_user')->userName,
                'module_name' => 'Service',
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
        return redirect('admin/service');
    }


    public function export_ticket_sample()
    {
        $data = $this->supportmodel->show('service',$order='DESC');
        $filename = 'Service_' . date('Ymd_His') . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

    //   fputcsv($output, ['#','Name','Code','Company Code','Vendor Code','Address','Type','Service Type','Mode','Divisor','Weight','Docket','Fuel','FOV','ROV','Freight','Status','Created At']);
       fputcsv($output, ['#','Name','Code','Company Code','Vendor Code','Address','Type','Service Type','Mode','Status','Created At']);
        $i = 1;
        foreach ($data as $row) {
                $company = $this->supportmodel->search('company', ['id' => $row->company]);
                $company = is_array($company) ? $company[0] : $company;
                $company_code = $company->name ?? $company->name ?? null;

                $vendor_codes = [];
                if (!empty($row->vendor)) {
                    $vendor_ids = explode(',', $row->vendor);
                    foreach ($vendor_ids as $vid) {
                        $vendor = $this->supportmodel->search('vendor', ['id' => trim($vid)]);
                        $vendor = is_array($vendor) ? $vendor[0] : $vendor;
                        if (!empty($vendor)) {
                            $vendor_codes[] = $vendor->code; // push vendor code
                        }
                    }
                }
                  $vendor_code_list = implode(',', $vendor_codes);

                 fputcsv($output, [
                   $i++,
                    $row->name ?? '',
                    $row->code ?? '',
                    $company_name ?? '',
                    $vendor_code_list ?? '',
                    $row->address ?? '',
                    $row->type ?? '',
                    $row->service_type ?? '',
                    $row->mode ?? '',
                    $row->status == 1 ? 'Active' : 'Inactive',
                    $row->created_at ?? ''
                ]);
        }

        fclose($output);
        exit;
    }

    public function export_sample_service(){
          $this->load->helper('download');
        $file_path = FCPATH . 'assets/sample-import-service.csv';
        if (file_exists($file_path)) {
            force_download($file_path, NULL);
        } else {
            $this->session->set_flashdata('error', 'Some thing went wrong. Please try again.');
            $this->session->set_flashdata('error_class','alert-danger');
            redirect('admin/service');
        }
    }
    
    public function import_service()
    {
        if ($this->input->post('importSubmit')) {

            if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0) {
                $this->session->set_flashdata('error', 'No file uploaded.');
                $this->session->set_flashdata('error_class', 'alert-danger');
                redirect('admin/service');
            }

            $filePath = $_FILES['file']['tmp_name'];
            $raw = file_get_contents($filePath);
            $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
            file_put_contents($filePath, $raw);

            $csv = array_map('str_getcsv', file($filePath));
            if (empty($csv) || count($csv) < 2) {
                $this->session->set_flashdata('error', 'CSV file is empty.');
                $this->session->set_flashdata('error_class', 'alert-danger');
                redirect('admin/service');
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
            $missingVendorCount = 0;

            $missingCompanies = [];
            $inactiveCompanies = [];
            $missingVendors = [];

            foreach ($csvData as $row) {

                $rowCount++;

                // ✅ Vendor Code Required Validation
                if (empty(trim($row['Vendor Code']))) {
                    $missingVendorCount++;
                    $missingVendors[] = $row['Service Code'];
                    continue;
                }

                $status = (trim($row['Status']) === 'Active') ? 1 : 0;

                // Check Company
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

                // Process Vendors
                $vendorNames = explode(",", $row['Vendor Code']);
                $vendorIDs = [];

                foreach ($vendorNames as $vname) {
                    $vname = trim($vname);
                    if ($vname === '') continue;

                    $v = $this->supportmodel->search('vendor', ['code' => $vname]);
                    if (!empty($v)) {
                        $v = is_array($v) ? $v[0] : $v;
                        $vendorIDs[] = $v->id;
                    }
                }

                $memData = [
                    'name'         => trim($row['Service Name']),
                    'code'         => trim($row['Service Code']),
                    'company'      => $company->id,
                    'vendor'       => implode(",", $vendorIDs),
                    'address'      => trim($row['Address']),
                    'type'         => trim($row['Type']),
                    'service_type' => trim($row['Service Type']),
                    'mode'         => trim($row['Mode']),
                    'status'       => $status
                ];

                $condition = ['code' => trim($row['Service Code'])];
                $prevCount = $this->supportmodel->getRows('service', $condition);
                $prevService = $this->db->where($condition)->get('service')->row_array();

                if ($prevCount > 0) {

                if ($this->supportmodel->update_condition('service', $memData, $condition)) {
                    $updateCount++;

                    $activityData = [
                        'user_id'     => $this->session->userdata('user_id'),
                        'user_name'   => $this->session->userdata('admin_user')->userName,
                        'module_name' => 'UPDATE WHILE IMPORT SERVICE',
                        'action_type' => 'UPDATE',
                        'old_data'    => json_encode($prevService),
                        'new_data'    => json_encode($memData),
                        'ip_address'  => $this->input->ip_address(),
                        'created_at'  => date('Y-m-d H:i:s')
                    ];

                     $this->supportmodel->save_activity_log($activityData);
                }

            } else {

                if ($this->supportmodel->insert('service', $memData)) {
                    $insertCount++;

                    $activityData = [
                        'user_id'     => $this->session->userdata('user_id'),
                        'user_name'   => $this->session->userdata('admin_user')->userName,
                        'module_name' => 'INSERT WHILE IMPORT SERVICE',
                        'action_type' => 'INSERT',
                        'old_data'    => null,
                        'new_data'    => json_encode($memData),
                        'ip_address'  => $this->input->ip_address(),
                        'created_at'  => date('Y-m-d H:i:s')
                    ];

                    $this->supportmodel->save_activity_log($activityData);
                }
            }
            }

            // ✅ Final Message
            $msg  = "Services imported. Total ($rowCount) | Inserted ($insertCount) | Updated ($updateCount)";
            $msg .= " | Company Not Found ($companyNotFound)";
            $msg .= " | Inactive Companies ($inactiveCompanyCount)";
            $msg .= " | Vendor Code Missing ($missingVendorCount)";

            if (!empty($missingCompanies)) {
                $msg .= "<br><b>Missing Companies:</b> " . implode(', ', array_unique($missingCompanies));
            }

            if (!empty($inactiveCompanies)) {
                $msg .= "<br><b>Inactive Companies:</b> " . implode(', ', array_unique($inactiveCompanies));
            }

            if (!empty($missingVendors)) {
                $msg .= "<br><b>Vendor Code Missing For Services:</b> " . implode(', ', array_unique($missingVendors));
            }

            $this->session->set_flashdata('error', $msg);
            $this->session->set_flashdata('error_class', 'alert-success');
            redirect('admin/service');
        }
         redirect('admin/service'); 
    } 

    // public function import_service()
    // {
    //     if ($this->input->post('importSubmit')) {

    //         if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0) {
    //             $this->session->set_flashdata('error', 'No file uploaded.');
    //             $this->session->set_flashdata('error_class', 'alert-danger');
    //             redirect('admin/service');
    //         }

    //         $filePath = $_FILES['file']['tmp_name'];
    //         $raw = file_get_contents($filePath);
    //         $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
    //         file_put_contents($filePath, $raw);

    //         $csv = array_map('str_getcsv', file($filePath));
    //         if (empty($csv) || count($csv) < 2) {
    //             $this->session->set_flashdata('error', 'CSV file is empty.');
    //             $this->session->set_flashdata('error_class', 'alert-danger');
    //             redirect('admin/service');
    //         }

    //         $header = array_map('trim', $csv[0]);
    //         $csvData = [];
    //         for ($i = 1; $i < count($csv); $i++) {
    //             if (count($csv[$i]) == count($header)) {
    //                 $csvData[] = array_combine($header, $csv[$i]);
    //             }
    //         }

    //         $insertCount = $updateCount = $rowCount = 0;
    //         $companyNotFound = $inactiveCompanyCount =  0;
    //         $missingCompanies = $inactiveCompanies = $invalidDivisors = [];

    //         foreach ($csvData as $row) {

    //             $rowCount++;

    //             $status = ($row['Status'] === 'Active') ? 1 : 0;

    //             $company = $this->supportmodel->search('company', ['code' => $row['Company Code']]);
    //             if (empty($company)) {
    //                 $companyNotFound++;
    //                 $missingCompanies[] = $row['Company Code'];
    //                 continue;
    //             }

    //             $company = is_array($company) ? $company[0] : $company;

    //             if ($company->status == 0) {
    //                 $inactiveCompanyCount++;
    //                 $inactiveCompanies[] = $row['Company Code'];
    //                 continue;
    //             }

    //             $vendorNames = explode(",", $row['Vendor Code']);
    //             $vendorIDs = [];

    //             foreach ($vendorNames as $vname) {
    //                 $vname = trim($vname);
    //                 if ($vname === '') continue;
    //                 $v = $this->supportmodel->search('vendor', ['code' => $vname]);
    //                 if (!empty($v)) {
    //                     $v = is_array($v) ? $v[0] : $v;
    //                     $vendorIDs[] = $v->id;
    //                 }
    //             }

    //             $memData = [
    //                 'name'         => $row['Service Name'],
    //                 'code'         => $row['Service Code'],
    //                 'company'      => $company->id,
    //                 'vendor'       => implode(",", $vendorIDs),
    //                 'address'      => $row['Address'],
    //                 'type'         => $row['Type'],
    //                 'service_type' => $row['Service Type'],
    //                 'mode'         => $row['Mode'],
    //                 'status'       => $status
    //             ];

    //             $condition = ['code' => $row['Service Code']];
    //             $prevCount = $this->supportmodel->getRows('service', $condition);

    //             if ($prevCount > 0) {
    //                 if ($this->supportmodel->update_condition('service', $memData, $condition)) {
    //                     $updateCount++;
    //                 }
    //             } else {
    //                 if ($this->supportmodel->insert('service', $memData)) {
    //                     $insertCount++;
    //                 }
    //             }
    //         }

    //         $msg  = "Services imported. Total ($rowCount) | Inserted ($insertCount) | Updated ($updateCount)";
    //         $msg .= " | Company Not Found ($companyNotFound)";
    //         $msg .= " | Inactive Companies ($inactiveCompanyCount)";


    //         if (!empty($missingCompanies)) {
    //             $msg .= "<br><b>Missing Companies:</b> " . implode(', ', $missingCompanies);
    //         }

    //         if (!empty($inactiveCompanies)) {
    //             $msg .= "<br><b>Inactive Companies:</b> " . implode(', ', $inactiveCompanies);
    //         }

    //         $this->session->set_flashdata('error', $msg);
    //         $this->session->set_flashdata('error_class', 'alert-success');
    //         redirect('admin/service');
    //     }

    //     redirect('admin/service');
    // }

}