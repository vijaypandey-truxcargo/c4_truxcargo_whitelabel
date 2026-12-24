<?php include 'Secure.php';
class Customer extends Secure{
    function __construct() { 
        parent::__construct();
        $this->load->model('admin/supportmodel');
        $this->load->model('admin/Customer_weight_rates', 'weight_rates');
          $this->load->model('usermodel');
        $this->load->helper('file');
        $this->accesstoken= $this->wconfig->kyc;
   }
   public function all($count=0){
        if(!in_array("View Customer", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'All Customer']);
        $config = array();
        
        if($count==='all'){
            $count=0;
            $this->session->unset_userdata(['apply', 'customer_vendor_panel']);
            $this->session->unset_userdata([
                'apply', 'customer_vendor_panel', 'wallet', 'cod_plan', 'btype',
                'morder', 'type', 'gstpre', 'hub', 'status', 'date', 'date1', 'date2'
            ]);
        }
        
        $config["base_url"] = base_url()."admin/customer/all";
        $condition='1=1';

        if(!empty($this->input->post('apply')) || $this->input->post('wallet') !== null || !empty($this->session->userdata('apply'))){
            $this->session->set_userdata('apply','apply');

            ///-------- search ---------///
            if(!empty($this->input->post('search'))){
                $search = trim($this->input->post('search'));
                $searchArr = explode(' ', $search);

                if(is_numeric($search)) {
                    $condition .= " AND (
                        phone LIKE '%".$search."%'
                        OR aadhar = '".$search."'
                        OR code = '".$search."'
                    )";
                } else {
                     if(count($searchArr) >= 2){
                        $firstName = trim($searchArr[0]);
                        $lastName  = trim($searchArr[1]);

                        $condition .= " AND (
                            (first LIKE '%".$firstName."%' AND last LIKE '%".$lastName."%')
                            OR username LIKE '%".$search."%'
                            OR code = '".$search."'
                            OR gst = '".$search."'
                        )";
                    } else {
                        $condition .= " AND (
                            first LIKE '%".$search."%'
                            OR last LIKE '%".$search."%'
                            OR username LIKE '%".$search."%'
                            OR code = '".$search."'
                            OR gst = '".$search."'
                        )";
                    }
                }
            }
            ///-------- wallet ---------///
            $wallet = $this->input->post('wallet');
            if ($wallet === null) {
                $wallet = $this->session->userdata('wallet');
            }
            if (!in_array($wallet, ['Prepaid', 'Postpaid'], true)) {
                $wallet = 'All';
            }
            $this->session->set_userdata('wallet', $wallet);
            if ($wallet !== 'All') {
                $condition .= ' AND wallet = ' . $this->db->escape($wallet);
            }
             ///-------- COD Plan ---------///
            if(!empty($this->input->post('cod_plan'))){ $cod_plan = $this->input->post('cod_plan'); $this->session->set_userdata('cod_plan',$cod_plan);}
            else { $cod_plan = $this->session->userdata('cod_plan');}
            if(!empty($cod_plan) && $cod_plan!='All'){
              $condition.= " and cod_plan like '%".$cod_plan."%' ";
            }

             ///-------- Business Type ---------///
            if(!empty($this->input->post('btype'))){ $btype = $this->input->post('btype'); $this->session->set_userdata('btype',$btype);}
            else { $btype = $this->session->userdata('btype');}
            if(!empty($btype) && $btype!='All'){
              $condition.= " and btype like '%".$btype."%' ";
            }

             ///-------- montly order ---------///
            if(!empty($this->input->post('morder'))){ $morder = $this->input->post('morder'); $this->session->set_userdata('morder',$morder);}
            else { $morder = $this->session->userdata('morder');}
            if(!empty($morder) && $morder!='All'){
              $condition.= " and morder like '%".$morder."%' ";
            }


            ///-------- Vendor used in orders ---------///
            if ($this->input->post('vendor_panel') !== null) {
                $vendor_panel = (string) $this->input->post('vendor_panel');
                $this->session->set_userdata('customer_vendor_panel', $vendor_panel);
            } else {
                $vendor_panel = (string) $this->session->userdata('customer_vendor_panel');
            }
            if ($vendor_panel !== '') {
                $vendor_customers = $this->supportmodel->distinct_rows(
                    'order_waybills', 'login_id', 'ASC', ['panel' => $vendor_panel]
                );
                $customer_ids = array_map('intval', array_column($vendor_customers, 'login_id'));
                $condition .= empty($customer_ids)
                    ? ' AND 1=0'
                    : ' AND id IN (' . implode(',', $customer_ids) . ')';
            }
            ///-------- user type ---------///
            if(!empty($this->input->post('type'))){ $type = $this->input->post('type'); $this->session->set_userdata('type',$type);}
            else { $type = $this->session->userdata('type');}
            if(!empty($type) && $type!='All'){
              $condition.= " and type='".$type."' ";
            }
            ///-------- GST ---------///
            if(!empty($this->input->post('gstpre'))){ $gstpre = $this->input->post('gstpre'); $this->session->set_userdata('gstpre',$gstpre);}
            else { $gstpre = $this->session->userdata('gstpre');}
            if(!empty($gstpre) && $gstpre!='All'){
              $condition.= " and gstpre='".$gstpre."' ";
            }

            ///---------- HUB -----------///
            if(!empty($this->input->post('hub'))){
                $hub = $this->input->post('hub');
                $this->session->set_userdata('hub',$hub);
            }else {
                $hub = $this->session->userdata('hub');}
            if(!empty($hub) && $hub!='All'){
              $condition.= " and hub like '%".$hub."%' ";
            }

            ///---------- Status -----------///
           if ($this->input->post('status') !== null) {
                $status = $this->input->post('status');
                $this->session->set_userdata('status', $status);
            } else {
                $status = $this->session->userdata('status');
            }

            if ($status !== null && $status != 'All') {
                $condition .= " AND status = '$status' ";
            }

             //--------- Date----------//
             if(!empty($this->input->post('date'))){$date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
             else { $date = $this->session->userdata('date');  }

             if(!empty($date)){
                if($date=='Custom Range'){
                     if(!empty($this->input->post('date1'))){
                         $order_date1 = $this->input->post('date1');
                         $order_date2 = $this->input->post('date2');
                         $this->session->set_userdata('date1',$order_date1);
                         $this->session->set_userdata('date2',$order_date2);
                         }
                     else {
                         $order_date1 = $this->session->userdata('date1');
                         $order_date2 = $this->session->userdata('date2');
                     }
                    if(!empty($this->input->post('date1'))){  $condition.= " and date between  '".$order_date1."' and '".$order_date2."'";   }
                }
                else { $condition.= $this->condition($date,'date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }
        }
        else {
            $this->session->unset_userdata('customer_vendor_panel');
            $this->session->unset_userdata('date');
            $this->session->unset_userdata('type');
            $this->session->unset_userdata('gstpre');
            $this->session->unset_userdata('wallet');
        }
       $data['condition']= $condition;
        $config["total_rows"] = $this->supportmodel->getRows('registration',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = is_numeric($count) ? max(0, (int) $count) : 0;
        if ($this->input->post('wallet') !== null) {
            $page = 0;
            $count = 0;
        }
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit_col('registration','id,username,code,first,last,wallet,gst,date,company,panel,phone,gstpre,cod_plan,status,type,cs_person',$config["per_page"], $page,'ASC',$condition);
        $data['cs_person_names'] = array();
        $csUsers = $this->supportmodel->show('users');
        if (is_array($csUsers) || $csUsers instanceof Traversable) {
            foreach ($csUsers as $csUser) {
                if (isset($csUser->id, $csUser->userName)) {
                    $data['cs_person_names'][$csUser->id] = $csUser->userName;
                }
            }
        }        

        $data['plan'] = $this->supportmodel->select_rows('cod_plan','plan','ASC');
        $data['poc'] = function ($id){
           $k= $this->supportmodel->search_col('sales_client','userid',array('login_id'=>$id));
           if($k){ $p = $this->supportmodel->find_col('users','userName',$k->userid); if($p){$poc= $p->userName;}else { $poc='NA';}   }
           else { $poc='NA';}
           return $poc;
        };
        $data['hubList'] = $this->supportmodel->show('hub');
        $data['vendor_list'] = $this->supportmodel->distinct_rows('vendor', 'name', 'ASC');
        $data['selected_vendor_panel'] = (string) $this->session->userdata('customer_vendor_panel');
        $data['company'] = $this->supportmodel->show('company');
        $this->load->view('admin/customers', $data);
        $this->load->view('admin/footer');
    }

    public function edit_customer($id){
        if (!in_array('Edit Customer', $GLOBALS['permission'], true)) return show_error('Access denied.', 403);
        $this->load->view('admin/header');
        $res['key']= $this->supportmodel->show('b2b-partner','ASC');
        $res['data'] = $this->supportmodel->find('registration',$id);
        if (!$res['data']) return show_404();
        $res['weight_rates'] = $this->weight_rates->for_customer($id);
        $res['users'] = $this->supportmodel->show('users');
        $res['state'] = $this->supportmodel->distinct_rows('state_code','state' , 'Asc');
        $res['hub']     = $this->supportmodel->show_condition('hub','ASC',array('status'=> 1));
        $res['company'] = $this->supportmodel->show_condition('company','ASC',array('status'=> 1));
        $res['escalation'] = $this->supportmodel->show_condition('escalation_matrix','DESC',array('customer_id'=>$id));
        $this->load->view('admin/edit_customer', $res);
        $this->load->view('admin/footer');
    }
 

    public function update_customer($id)
    {
        if (!in_array('Edit Customer', $GLOBALS['permission'], true)) return show_error('Access denied.', 403);
        $post = $this->input->post();
        // echo '<pre>'; print_r($post); die();
        unset($post['submit']);
        $upload_error = "";

        if (!empty($post['phone']) && !preg_match("/^[0-9]{10}$/", $post['phone'])) {
            $this->session->set_flashdata("error", "Invalid Phone Number, must be 10 digits.");
            $this->session->set_flashdata("error_class", "alert-danger");
            return redirect("admin/customer/edit_customer/$id");
        }

        if (!empty($post['email']) && !filter_var($post['email'], FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata("error", "Invalid Email Format");
            $this->session->set_flashdata("error_class", "alert-danger");
            return redirect("admin/customer/edit_customer/$id");
        }
        $oldData = $this->supportmodel->find('registration', $id);
        if (!$oldData) return show_404();

        // PHONE CHECK
        if ($post['phone'] != $oldData->phone) {
            $exists = $this->db->where('phone', $post['phone'])->where('id !=', $id)->count_all_results('registration');
            if (!empty($exists)) {
                $this->session->set_flashdata("error", "Phone Number already exists!");
                $this->session->set_flashdata("error_class", "alert-danger");
                return redirect("admin/customer/edit_customer/$id");
            }
        }

        // EMAIL CHECK
        if ($post['email'] != $oldData->email) {
            $exists = $this->db->where('email', $post['email'])->where('id !=', $id)->count_all_results('registration');
            if (!empty($exists)) {
                $this->session->set_flashdata("error", "Email already exists!");
                $this->session->set_flashdata("error_class", "alert-danger");
                return redirect("admin/customer/edit_customer/$id");
            }
        }

        // USERNAME CHECK
        if ($post['username'] != $oldData->username) {
            $exists = $this->db->where('username', $post['username'])->where('id !=', $id)->count_all_results('registration');
            if (!empty($exists)) {
                $this->session->set_flashdata("error", "Username already exists!");
                $this->session->set_flashdata("error_class", "alert-danger");
                return redirect("admin/customer/edit_customer/$id");
            }
        }
        if (!empty($post['c_name'])) {
            $total = count($post['c_name']);
            for ($i = 0; $i < $total; $i++) {
                if (
                    empty($post['c_name'][$i]) &&
                    empty($post['c_phone'][$i]) &&
                    empty($post['c_email'][$i]) &&
                    empty($post['c_designation'][$i]) &&
                    empty($post['c_department'][$i]) &&
                    empty($post['c_escalation'][$i])
                ) {
                    continue;
                }
                if (
                    empty($post['c_name'][$i]) || empty($post['c_phone'][$i]) || empty($post['c_email'][$i]) ||
                    empty($post['c_designation'][$i]) || empty($post['c_department'][$i]) ||
                    empty($post['c_escalation'][$i])
                ) {
                    $this->session->set_flashdata("error", "All fields are mandatory in Escalation Row #" . ($i + 1));
                    $this->session->set_flashdata("error_class", "alert-danger");
                    return redirect("admin/customer/edit_customer/$id");
                }

                if (!preg_match("/^[0-9]{10}$/", $post['c_phone'][$i])) {
                    $this->session->set_flashdata("error", "Invalid Phone in Escalation Row #" . ($i + 1));
                    $this->session->set_flashdata("error_class", "alert-danger");
                    return redirect("admin/customer/edit_customer/$id");
                }

                if (!filter_var($post['c_email'][$i], FILTER_VALIDATE_EMAIL)) {
                    $this->session->set_flashdata("error", "Invalid Email in Escalation Row #" . ($i + 1));
                    $this->session->set_flashdata("error_class", "alert-danger");
                    return redirect("admin/customer/edit_customer/$id");
                }
            }
        }

        $config = ['upload_path' => './uploads/profile', 'max_size' => '5450', 'allowed_types' => 'jpg|jpeg|png|pdf'];
        $this->load->library('upload', $config);

        if (!empty($_FILES["image"]["name"]) && $this->upload->do_upload('image')) {
            $post['image'] = $this->upload->data("file_name");
        }

        if (!empty($_FILES["agreement"]["name"])) {
            if ($this->upload->do_upload('agreement')) {
                $post['agreement'] = $this->upload->data("file_name");
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                $this->session->set_flashdata('error_class', 'alert-danger');
                return redirect("admin/customer/edit_customer/$id");
            }
        }

        try {
            $slabs = $this->submittedWeightRates($post);
        } catch (InvalidArgumentException $e) {
            $this->session->set_flashdata('error', $e->getMessage());
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect("admin/customer/edit_customer/$id");
        }
        unset($post['weight_rates_complete'], $post['weight_rates'], $post['id']);

        foreach ($post as $key => $value) {
            if (!is_array($value)) {
                $data[$key] = !empty($value) ? $value : "";
            }
        }

        if (!$this->saveCustomerData($data, $post, $slabs, $oldData)) {
            $this->session->set_flashdata('error', 'Customer update failed. Changes were rolled back.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect("admin/customer/edit_customer/$id");
        }

        $this->session->set_flashdata('error','Customer updated successfully.');
        $this->session->set_flashdata("error_class", "alert-success");
        return redirect('admin/customer/all');
    }


    public function delete(){
        $id = (int)$this->input->post('id');
        $oldData = $this->supportmodel->find('registration', $id);
        $deleted = $this->supportmodel->delete('registration', $id);
        if ($deleted) {
            $this->activitylogger->log('Customer', 'DELETE', $id, $oldData, null);
        }
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/customer/all/');
    }

    public function bank($count=0){
        if(!in_array("View Customer", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'All Customer Bank Info']);
        $config = array();
       if($count==='all'){$count=0;}
        $config["base_url"] = base_url()."admin/customer/bank";

        if(!empty($this->input->post('login_id')) && $this->input->post('login_id')!='All'){
            $login_id=$this->input->post('login_id');
            $condition = array('login_id'=>$login_id);
        }
        else {$condition='1=1'; }

        $config["total_rows"] = $this->supportmodel->getRows('bank',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('bank',$config["per_page"], $page,'ASC',$condition);
        $data['customer'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
        $data['user'] = function($id){
           $regis = $this->supportmodel->select_rows('registration','first,last,username','ASC',array('id'=> $id))[0];
           return  $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last;
        };
        $this->load->view('admin/bank', $data);
        $this->load->view('admin/footer');
    }

    public function edit_bank($id){
         $this->load->view('admin/header');
         $data = $this->supportmodel->find('bank',$id);
         $data->username =  $this->supportmodel->find_col('registration','username',$data->login_id)->username;
        $this->load->view('admin/edit_bank', compact('data'));
        $this->load->view('admin/footer');
    }

    public function update_bank($id){
        $post = $this->input->post();
        unset($post['submit']); unset($post['username']);
        $config =['upload_path' => './uploads/bank','max_size'=>'100', 'allowed_types' => 'jpg|jpeg|png'];
        $this->load->library('upload',$config);
        $upload1='';
        if(!empty($_FILES["image"]["name"])) {
             if($this->upload->do_upload('image')){ $data = $this->upload->data();  $post['cheque']=$data["file_name"]; }
             else {  $upload1= $this->upload->display_errors();}
        }
        if(empty($upload1)){
            $this->supportmodel->update('bank',$post,$id);
            $this->session->set_flashdata('error','Successfully Updated.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/customer/bank/all');
        }
        else {
            $this->session->set_flashdata('error',$upload1);
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/customer/edit_bank/{$id}");
        }
    }

    public function bank_verify() {
        $acc = $this->input->post('account');
        $ifsc = $this->input->post('ifsc');
         if(!empty($acc) && !empty($ifsc)){
            $url ='https://kyc-api.surepass.io/api/v1/bank-verification/';
            $data = array('id_number' => $acc,'ifsc'=>$ifsc,'ifsc_details'=>true );
            $data_json= json_encode($data);
            $output= $this->curl_post($url,$this->accesstoken,$data_json);
          //  print_r($output);
            if($output['success']){
              $a = array('bank'=>$output['data']['ifsc_details']['bank_name'],'holder'=>$output['data']['full_name']);
                echo json_encode($a);
            }
            else { echo 2;}
        }
        else { echo 3;}
    }

    public function wallet($count=0){
        if(!in_array("View Customer", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'All Customer Wallet']);
        if($count==='all'){ $count=0; $this->session->unset_userdata('apply');}
        $config = array();
        $config["base_url"] = base_url()."admin/customer/wallet";

        if(!empty($this->input->post('login_id')) && $this->input->post('login_id')!='All'){
            $search=$this->input->post('login_id');
            $condition= "id='".$search."'";
        }
        else {$condition='1=1';}
         $config["total_rows"] = $this->supportmodel->getRows('registration',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit_col('registration','first,last,company,username,panel,id',$config["per_page"], $page,'ASC',$condition);
        $data['company_map'] = array();
        foreach($this->supportmodel->show('company') as $company){
            $data['company_map'][$company->id] = $company->name;
        }

        $data['recharge'] = function($id){
            $condition ="login_id= '".$id."' and reason like '%Wallet Recharge%'  and status!='Cancelled'";
          return $this->supportmodel->wallet($condition);
        };
        $data['deduction'] = function($id){ 
            $condition ="login_id= '".$id."' and amount<0 and status!='Cancelled'";
           return $this->supportmodel->wallet($condition);
        };
        $data['negative'] = function($id){
            $date1 = date('Y-m-d',strtotime("+1 days"));  $date2 = date('Y-m-d',strtotime("-10 days"));
            $condition= "login_id= '".$id."' and amount<0 and status!='Cancelled' and date between '".$date2."' and '".$date1."'";
            return $this->supportmodel->wallet($condition);
        };
        $data['refund'] = function($id){
            $condition ="login_id= '".$id."' and  amount>0 and reason not like '%Wallet Recharge%'  and status!='Cancelled'";
          return $this->supportmodel->wallet($condition);
        };
        $data['total'] = function($id){
            $condition ="login_id= '".$id."' and status!='Cancelled'";
          return $this->supportmodel->wallet($condition);
        };
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');

        $this->load->view('admin/customers_wallet', $data);
        $this->load->view('admin/footer');
    }
     public function subscription($count=0){
        $this->load->view('admin/header',['page_title'=>'Plan subscription']);
        $config = array();
        if($count==='all'){$count=0; $this->session->unset_userdata('apply');}
        $config["base_url"] = base_url()."admin/customer/subscription";
        $condition='1=1';$cond='1=1'; $con='1=1';
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
            $this->session->set_userdata('apply','apply');
             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');}
             if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'"; $cond.= " and id='".$login_id."'";}

             ///--------  Plan ---------///
            if(!empty($this->input->post('plan'))){ $cod_plan = $this->input->post('plan'); $this->session->set_userdata('plan',$cod_plan);}
            else { $cod_plan = $this->session->userdata('plan');}
            if(!empty($cod_plan) && $cod_plan!='All'){
              $condition.= " and plan like '%".$cod_plan."%' ";
              $cond.= " and plan like '%".$cod_plan."%' ";
            }
             ///----------- status-------///
             if(!empty($this->input->post('status'))){ $status = $this->input->post('status'); $this->session->set_userdata('status',$status);}
             else { $status = $this->session->userdata('status');}
             if(!empty($status) && $status != 'All'){$condition.= " and status='".$status."'";}

             //--------- Date----------//
             if(!empty($this->input->post('date'))){$date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
             else { $date = $this->session->userdata('date');  }

             if(!empty($date)){
                if($date=='Custom Range'){
                     if(!empty($this->input->post('date1'))){
                         $order_date1 = $this->input->post('date1');
                         $order_date2 = $this->input->post('date2');
                         $this->session->set_userdata('date1',$order_date1);
                         $this->session->set_userdata('date2',$order_date2);
                         }
                     else {
                         $order_date1 = $this->session->userdata('date1');
                         $order_date2 = $this->session->userdata('date2');
                     }
                    if(!empty($this->input->post('date1'))){  $condition.= " and date between  '".$order_date1."' and '".$order_date2."'"; $con.= " and date between  '".$order_date1."' and '".$order_date2."'";   }
                }
                else { $condition.= $this->condition($date,'date'); $con.= $this->condition($date,'date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }
        }
        else {
            $this->session->unset_userdata('date');
            $this->session->unset_userdata('plan');
            $this->session->unset_userdata('login_id');
            $this->session->unset_userdata('status');
            $date1 =date('Y-m-d',strtotime("+1 days"));
            $date2 = date('Y-m-d',strtotime("-29 days"));
            $cond= "date between '".$date2."' and '".$date1."'";
        }
        $data['condition']= $condition;
        $config["total_rows"] = $this->supportmodel->getRows('buy_plan',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('buy_plan',$config["per_page"], $page,'DESC',$condition);
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','first,last,username',$id);
           if($regis){ return  $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last; }
           else{ return 'NA';}
        };
         $data['poc'] = function ($id){
           $k= $this->supportmodel->search_col('sales_client','userid',array('login_id'=>$id));
           if($k){ $p = $this->supportmodel->find_col('users','userName',$k->userid); if($p){$poc= $p->userName;}else { $poc='NA';}   }
           else { $poc='NA';}
           return $poc;
        };
        $data['price'] = function($plan,$day,$coupon,$id,$date){
           $regis = $this->supportmodel->find_col('registration','gstpercentage',$id);
           $dd= date('Ymd',strtotime($date));
           if($dd<20250317){$table='plan1';}else{$table='plan';}
           $plan = $this->supportmodel->search_col($table,$day,array('title'=>$plan));
           $amt = $plan->$day;
           $amt = $amt + $amt*$regis->gstpercentage/100;
           $per = (int) filter_var($coupon, FILTER_SANITIZE_NUMBER_INT);
           if(!empty($coupon) && str_contains($coupon, 'TRUX') && str_contains($coupon, '%') && is_numeric($per)) {
              $total = $amt - $amt*$per/100; }
           else{ $total = $amt;}
           return round($total,2);
        };
        $code = $this->supportmodel->show_condition('buy_plan','DESC',$condition);
        $amt=0; $s1=$s2=$s3=$sa1=$sa2=$sa3=$rst=$rsme=$rent=0;
        foreach($code as $code){
            $ts1 = strtotime($code->date);
            $ts2 = strtotime($code->edate);
            $year1 = date('Y', $ts1);
            $year2 = date('Y', $ts2);
            $month1 = date('m', $ts1);
            $month2 = date('m', $ts2);

            $months = (($year2 - $year1) * 12) + ($month2 - $month1);
            $m= $months;
            if($m==1){$day='monthly';} else if($m>=2 && $m<=4 ){$day='quarterly';}
            else if($m>=4 && $m<=6 ){$day='half';} else {$day='yearly';}
            $plan_amt = $data['price']($code->plan,$day,$code->coupon,$code->login_id,$code->date);
            $amt = $amt +$plan_amt;
            if($code->status=='Active'){
               $revenue= $this->supportmodel->invoice('order_waybills','lastpay',"login_id='".$code->login_id."' and status='Complete' and awb_status!='Not Picked' and  date between  '".$code->date."' and '".$code->edate."'");
            }
            if($code->plan=='Startup'){ $s1 = $s1 +$plan_amt; if($code->status=='Active'){$sa1 = $sa1 +$plan_amt;   $rst= $rst + $revenue;}}
            else if($code->plan=='Enterprise'){ $s3 = $s3 +$plan_amt; if($code->status=='Active'){$sa3 = $sa3 +$plan_amt; $rent= $rent + $revenue;}}
            else {$s2 = $s2 +$plan_amt; if($code->status=='Active'){$sa2 = $sa2 +$plan_amt; $rsme = $rsme + $revenue;}}
        }

        $code1 = $this->supportmodel->select_rows('registration','id,plan','DESC',$cond." and plan!=''");
        foreach($code1 as $code1){
              $revenue= $this->supportmodel->invoice('order_waybills','lastpay', $con." and login_id='".$code1->id."' and status='Complete' and awb_status!='Not Picked'");

              if($code1->plan=='Startup'){ $rst= $rst + $revenue;}
              else if($code1->plan=='Enterprise'){ $rent= $rent + $revenue;}
              else { $rsme = $rsme + $revenue;}
        }
        $data['total_user'] = $this->supportmodel->getRows('registration',$cond);
        $data['order_user'] = $this->supportmodel->distinct_getRows('order_waybills','login_id',$con);
        $data['startup'] = $this->supportmodel->getRows('buy_plan',$condition." and plan='Startup'");
        $data['sme'] = $this->supportmodel->getRows('buy_plan',$condition." and plan='Small Business'");
        $data['enterprise'] = $this->supportmodel->getRows('buy_plan',$condition." and plan='Enterprise'");
         $data['revenue']= $this->supportmodel->invoice('order_waybills','lastpay', $con."  and status='Complete' and awb_status!='Not Picked'");


        $data['startup_rev'] = $rst;
        $data['sme_rev'] = $rsme;
         $data['enterprise_rev'] = $rent;

        $data['startup_active'] = $this->supportmodel->getRows('buy_plan',$condition." and plan='Startup' and status='Active'") +  $this->supportmodel->getRows('registration',$cond." and plan='Startup'");
        $data['sme_active'] = $this->supportmodel->getRows('buy_plan',$condition." and plan='Small Business' and status='Active'") +  $this->supportmodel->getRows('registration',$cond." and plan='Small Business'");
        $data['enterprise_active'] = $this->supportmodel->getRows('buy_plan',$condition." and plan='Enterprise' and status='Active'") +  $this->supportmodel->getRows('registration',$cond." and plan='Enterprise'");

        $data['total']=$amt;
        $data['s1']=$s1;
        $data['s2']=$s2;
        $data['s3']=$s3;
        $data['sa1']=$sa1;
        $data['sa2']=$sa2;
        $data['sa3']=$sa3;
        $this->load->view('admin/subscription', $data);
        $this->load->view('admin/footer');
    }

//     public function report(){
//         $condition = $this->input->post('con');
//         $table = 'registration';
//         $key = $this->supportmodel->show_condition($table,'ASC',$condition);
//         $csvData[] =array("Joining Date","Username", "Name"," Contact No","Email Id"," Company Name","Customer Type","B2B Wallet Mode","B2C Wallet Mode","GST Preference", "GSTIN","Aadhar No","PAN","Billing Address","City","State","Pincode","Base Panel","Panel Active","COD Plan","KYC","Capping","Capping Activation Date","Capping Expire Date","Plan","POC","User Status", "Business Type", "Monthly Orders");

//         foreach ($key as $key){
//             if($key->status==1){$status='Active';} else {$status='Inactive';}
//             if($key->kyc==1){$kyc='Verified';} else {$kyc='Pending';}

//             if($key->panel_count==1){$pc='Single Panel';}
//             else if($key->panel_count==2){$pc='B2B & Cargo';}
//             else if($key->panel_count==3){$pc='3 Panels';}
//             else if($key->panel_count==4){$pc='B2B & Dense';}
//             else {$pc='Dense & Cargo';}

//             $k= $this->supportmodel->search_col('sales_client','userid',array('login_id'=>$key->id));
//             if($k){  $p = $this->supportmodel->find_col('users','userName',$k->userid); if($p){$poc= $p->userName;}  else { $poc='NA';}   }
//             else { $poc='NA';}

//             $pp= $this->supportmodel->search_col('buy_plan','plan',array('login_id'=>$key->id,'status'=>'Active'));
//             if($pp){  $plan=$pp->plan; }
//             else { $plan='';}
//             $csvData[]=array(date('d M Y', strtotime($key->date)), $key->username,str_replace(',',' ',$key->first).' '.str_replace(',',' ',$key->last),$key->phone,$key->email,str_replace(',',' ',$key->company),$key->type,$key->wallet,$key->b2c_wallet,$key->gstpre,$key->gst,$key->aadhar,$key->pan,str_replace(',',' ',$key->address),str_replace(',',' ',$key->city),str_replace(',',' ',$key->state),$key->pincode,$key->panel,$pc,$key->cod_plan,$kyc,$key->capping,$key->capping_date,$key->capping_expire,$plan,$poc,$status.$key->btype,$key->morder);

//         }
//          $this->csv_new($csvData,"customers");
//   }

    public function report()
    {
        $data = $this->supportmodel->show('registration',$order='DESC');
        $filename = 'Customers_'.date('d-m-y').'.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        fputcsv($output, ["#","Joining Date","Username", "Name","Email","Phone","Customer Code","City","State","Address","Pincode","User Status"]);
        $i = 1;
        foreach ($data as $row) {
                fputcsv($output, [
                $i++,
                    $row->date ?? '',
                    $row->username ?? '',
                    str_replace(',',' ',$row->first).' '.str_replace(',',' ',$row->last),
                    $row->email  ?? '',
                    $row->phone ?? '',
                    $row->code ?? '',
                    $row->city ?? '',
                    $row->state ?? '',
                    $row->address ?? '',
                    $row->pincode ?? '',
                    ($row->status == 1 ? 'Active' : 'Inactive')
                ]);
        }

        fclose($output);
        exit;
    
    }

    public function report_wallet(){
        $condition = '1=1';
        $table = $this->input->post('table');
        $key = $this->supportmodel->show_condition($table,'ASC',$condition);
        echo '<table class="table table-bordered" id="report">
             <tr>
                <th> Username</th>
                <th> Name</th>
                <th> Company Name</th>
                <th>Recharge</th>
                <th> Deduction</th>
                <th> Refund</th>
                <th>Balance</th>  </tr>';
        foreach ($key as $key){
           $condition1 ="login_id= '".$key->id."' and reason like '%Wallet Recharge%'  and status!='Cancelled'";
           $recharge = $this->supportmodel->wallet($condition1);
           $condition2 = "login_id= '".$key->id."' and amount<0 and status!='Cancelled'";
           $deduction = $this->supportmodel->wallet($condition2);
           $condition3 ="login_id= '".$key->id."' and  amount>0 and reason not like '%Wallet Recharge%'  and status!='Cancelled'";
           $refund = $this->supportmodel->wallet($condition3);
           $condition ="login_id= '".$key->id."' and status!='Cancelled'";
           $balance= $this->supportmodel->wallet($condition);
          echo '<tr>
                    <td>'.$key->username.'</td>
                    <td>'.$key->first.' '.$key->last.'</td>
                    <td>'.$key->company.'</td>
                    <td>'.round($recharge,2).'</td>
                    <td>'.round($deduction,2).'</td>
                    <td>'.round($refund,2).'</td>
                    <td>'.round($balance,2).'</td>
                </tr>  ';
        }
        echo '</table>';
         $this->csv('customer_wallet');
    }

    public function bank_report(){
        $condition = '1=1';
        $key = $this->supportmodel->show_condition('bank','ASC',$condition);
         echo '<table class="table table-bordered" id="report"> <tr>
                  <th> UserID</th>
                  <th> Company</th>
                  <th>Bank Holder Name</th>
                  <th> Bank Name</th>
                  <th> Account No</th>
                  <th>IFSC</th>
                </tr>';
        foreach ($key as $key){
             $user = $this->supportmodel->find_col('registration','username,company',$key->login_id);
             if($user){
         echo '<tr>
                  <td>'.$user->username.'</td>
                  <td>'.str_replace(',',' ',$user->company).'</td>
                  <td>'.str_replace(',',' ',$key->holder_name).'</td>
                  <td>'.str_replace(',',' ',$key->bname).'</td>
                  <td> Acc/ '.$key->account.'</td>
                  <td>'.$key->ifsc.'</td>
                </tr>  ';
        }}
        echo '</table>';
        $this->csv('bank');
   }
    public function subscription_report(){
        $condition = $this->input->post('condition');
        $table = 'buy_plan';
        $key = $this->supportmodel->show_condition($table,'ASC',$condition);
        echo '<table class="table table-bordered" id="report">
               <tr>
                  <th>USERID</th>
                  <th>Plan </th>
                  <th>Plan Duration
                  <th>Plan Amt </th>
                  <th>Purchase Date</th>
                  <th>Expire Date</th>
                  <th>Coupon</th>
                  <th>Status</th>
                  <th>POC</th>
            </tr>';
        foreach ($key as $key){
            $regis = $this->supportmodel->find_col('registration','username,gstpercentage',$key->login_id);

            $ts1 = strtotime($key->date);
            $ts2 = strtotime($key->edate);
            $year1 = date('Y', $ts1);
            $year2 = date('Y', $ts2);
            $month1 = date('m', $ts1);
            $month2 = date('m', $ts2);

             $months = (($year2 - $year1) * 12) + ($month2 - $month1);
             $m= $months;
            if($m==1){$duration= 'Monthly'; $day='monthly';} else if($m>=2 && $m<=4 ){$duration= 'Quarterly'; $day='quarterly';}
            else if($m==6){$duration= 'Semi-Yearly'; $day='half';} else {$duration= 'Yearly'; $day='yearly';}

             $dd= date('Ymd',strtotime($key->date));
            if($dd<20250317){$table='plan1';}else{$table='plan';}

            $plan = $this->supportmodel->search_col($table,$day,array('title'=>$key->plan));
            $amt = $plan->$day;
            $amt = $amt + $amt*$regis->gstpercentage/100;
            $coupon= $key->coupon;
            $per = (int) filter_var($coupon, FILTER_SANITIZE_NUMBER_INT);
            if(!empty($coupon) && str_contains($coupon, 'TRUX') && str_contains($coupon, '%') && is_numeric($per)) { $total = $amt - $amt*$per/100; }
            else{ $total = $amt;}

            $k= $this->supportmodel->search_col('sales_client','userid',array('login_id'=>$key->login_id));
            if($k){ $p = $this->supportmodel->find_col('users','userName',$k->userid); if($p){$poc= $p->userName;}else { $poc='NA';}   }
            else { $poc='NA';}
            echo '<tr>
                    <td>'.$regis->username.'</td>
                    <td>'.$key->plan.'</td>
                    <td>'.$duration.'</td>
                    <td>'.$total.'</td>
                    <td>'.date('d-M-Y',strtotime($key->date)).'</td>
                    <td>'.date('d-M-Y',strtotime($key->edate)).'</td>
                    <td>'.$key->coupon.'</td>
                    <td>'.$key->status.'</td>
                    <td>'.$poc.'</td>
                </tr>  ';
        }
        echo '</table>';
        $this->csv('subscription');
   }


    ///----------------- bulk client ------------------//

    public function bulk_client(){
        $this->load->view('admin/header',['page_title'=>'bulk_client']);
        $this->load->view('admin/bulk_client');
        $this->load->view('admin/footer');
    }

    public function upload_client()
    {
       $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount = $updateCount = $rowCount = $notAddCount = 0;
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
              $file = $_FILES['file']['tmp_name'];
	          $handle = fopen($file, "r");
	          $msg=$msg1='';
              $missingUser = [];
               $UserNotFound = 0;
 	          while(($row = fgetcsv($handle, 1000, ",")) !== false){
		        if($rowCount<>0 && !empty($row)){
                    $cs_person_id = '';
                    $cs_person = $this->supportmodel->search('users', array('userEmail' => trim($row[11])));
                        if (!empty($cs_person)) {

                            $cs_person = is_array($cs_person) ? $cs_person[0] : $cs_person;

                            $cs_person_id = $cs_person->id;

                        } else {

                            $UserNotFound++;
                            $missingUser[] = trim($row[11]);
                            continue;
                        }

		            if(empty($row[6])){
		                $num = $this->supportmodel->getRows('registration',"phone like '%".$row[2]."%' or email='".$row[3]."' or company='".$row[4]."'");
		            }
		            else{
		                $num = $this->supportmodel->getRows('registration',"phone like '%".$row[2]."%' or email='".$row[3]."' or company='".$row[4]."' or gst='".$row[6]."'");
		            }
		         
		           if($num==0){
                          $post['first']= $row[0];
                          $post['last'] = $row[1];
                          $post['phone'] = $row[2];
                          $post['email'] = $row[3];
                          $post['company'] = $row[4];
                          $post['kyc'] = $row[5];
                          $post['gst'] = $row[6];
                          $post['address'] = $row[7];
                          $post['city'] = $row[8];
                          $post['state'] = $row[9];
                          $post['pincode'] = $row[10];
    
                          $post['password']=    $this->rand_string(8);
                          $post['date'] = date('Y-m-d H:i:s');
                          $post['status']=1;
                          $u = $this->usermodel->username()+1;
                          $username = $this->wconfig->uprefix.$u;
                          $post['username']= $username;
                          $post['cs_person'] = $cs_person_id;
                    
                        // Generate Customer Code
    
                        $this->db->select_max('code');
                        $query = $this->db->get('registration');
                        $row_code = $query->row();
    
                        if(!empty($row_code->code)){
                            $new_code = $row_code->code + 1;
                        }
                        else{
                            $new_code = 32987001;
                        }

                        $post['code'] = $new_code;
                      //print_r($post);
                       $login_id= $this->usermodel->insert($post);
                        if($login_id){
                            $this->activitylogger->log('Customer', 'INSERT WHILE IMPORT', $login_id, null, $post);
                            $insertCount++;
                            if (!empty($missingUser)) {
                                $msg .= "<br><b>Missing Companies:</b> " . implode(', ', array_unique($missingUser));
                            } 
                        }
                        else{$msg.= '<h6 class="text-center mb-3" style="color:red">'.$row[0].' - <b>Failed to Add</b></h6>';}
                    }
                     else{$msg.= '<h6 class="text-center mb-3" style="color:red">'.$row[0].' - <b>Duplicate Entry Check phone/email/company/gst</b></h6>';}

                    $notAddCount = ($rowCount - $insertCount);
                    $msg1 = 'Imported successfully. Total Orders ('.$rowCount.') | Inserted ('.$insertCount.') |  Not Inserted ('.$notAddCount.')';
                }
                else{ $msg1= '<p class="red">Error on file upload, please try again.</p>'; }
		        $rowCount = $rowCount + 1;
		      }
               if (!empty($missingUser)) {
                $msg .= '<br><b>CS Person Email Not Found:</b> '  . implode(', ', array_unique($missingUser));
            }
           }
           else{ $msg1 = '<p class="red">Error on file upload, please try again.</p>';}
        }
        else{ $msg1 = '<p class="red">Invalid file, please select only CSV file.</p>';}
        $this->session->set_flashdata('error', $msg.'<br>'.$msg1);
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/customer/bulk_client');
    }
    public function rand_string( $length ) {
        $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
        return substr(str_shuffle($chars),0,$length);
    }
    public function create(){
        if (!in_array('Add Customer', $GLOBALS['permission'], true)) return show_error('Access denied.', 403);
        $this->load->view('admin/header');
        $res['key']= $this->supportmodel->show('b2b-partner','ASC');
        $res['state'] = $this->supportmodel->distinct_rows('state_code','state' , 'Asc');
        $res['hub'] = $this->supportmodel->show('hub');
        $res['users'] = $this->supportmodel->show('users');
        $res['company'] = $this->supportmodel->show_condition('company','ASC',array('status'=> 1));
        $this->load->view('admin/add_customer', $res);
        $this->load->view('admin/footer');
    }


    public function insert()
    {
        if (!in_array('Add Customer', $GLOBALS['permission'], true)) return show_error('Access denied.', 403);
        $post = $this->input->post();
        unset($post['submit']);

        if (!empty($post['phone']) && !preg_match("/^[0-9]{10}$/", $post['phone'])) {
            $this->session->set_flashdata("error", "Invalid Phone Number, it must be 10 digits.");
            $this->session->set_flashdata("error_class", "alert-danger");
            return redirect("admin/customer/create");
        }

        if (!empty($post['email']) && !filter_var($post['email'], FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata("error", "Invalid Email Format");
            $this->session->set_flashdata("error_class", "alert-danger");
            return redirect("admin/customer/create");
        }

        $check_exist = $this->db->where('phone', $post['phone'])->or_where('email', $post['email'])
            ->or_where('username', $post['username'])->or_where('code', $post['code'] ?? '')
            ->count_all_results('registration');
        
        if (!empty($check_exist)) {
            $this->session->set_flashdata("error","User Name, Phone Number, Customer Code or Email already exists!"
            );
            $this->session->set_flashdata("error_class", "alert-danger");
            return redirect("admin/customer/create");
        }

        if (!empty($post['c_name'])) {
            $total = count($post['c_name']);
            for ($i = 0; $i < $total; $i++) {
                if ( empty($post['c_name'][$i]) && empty($post['c_phone'][$i]) && empty($post['c_email'][$i]) && empty($post['c_designation'][$i]) && empty($post['c_department'][$i]) && empty($post['c_escalation'][$i]))
                {
                    continue;
                }

                if (!empty($post['c_phone'][$i]) && !preg_match("/^[0-9]{10}$/", $post['c_phone'][$i])) {
                    $this->session->set_flashdata("error", "Invalid Phone in Escalation Row #" . ($i + 1));
                    $this->session->set_flashdata("error_class", "alert-danger");
                    return redirect("admin/customer/create");
                }

                if (!empty($post['c_email'][$i]) && !filter_var($post['c_email'][$i], FILTER_VALIDATE_EMAIL)) {
                    $this->session->set_flashdata("error", "Invalid Email Format in Escalation Row #" . ($i + 1));
                    $this->session->set_flashdata("error_class", "alert-danger");
                    return redirect("admin/customer/create");
                }
            }
        }

        $config = ['upload_path' => './uploads/profile', 'max_size' => '5450', 'allowed_types' => 'jpg|jpeg|png|pdf'];
        $this->load->library('upload', $config);

        if (!empty($_FILES["image"]["name"])) {
            if ($this->upload->do_upload('image')) {
                $dataFile = $this->upload->data();
                $post['image'] = $dataFile["file_name"];
            }
        }

        if (!empty($_FILES["agreement"]["name"])) {
            if ($this->upload->do_upload('agreement')) {
                $dataFile = $this->upload->data();
                $post['agreement'] = $dataFile["file_name"];
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                $this->session->set_flashdata('error_class', 'alert-danger');
                return redirect("admin/customer/create");
            }
        }

        try {
            $slabs = $this->submittedWeightRates($post);
        } catch (InvalidArgumentException $e) {
            $this->session->set_flashdata('error', $e->getMessage());
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/customer/create');
        }
        unset($post['weight_rates_complete'], $post['weight_rates'], $post['id']);

        foreach ($post as $key => $value) {
            if (!is_array($value)) {
                $data[$key] = !empty($value) ? $value : "";
            }
        }
        $data['add_by'] = $this->session->userdata('admin_user')->userName;  
        $data['date'] = date('Y-m-d H:i:s');
        
        if ($data['divisor'] == '' || strlen($data['divisor']) != 4) {
            $data['divisor'] = '5000';
        }
        
         // Generate Customer Code

        $this->db->select_max('code');
        $query = $this->db->get('registration');
        $row = $query->row();

        if (!empty($row->code)) {
            $new_code = $row->code + 1;
        } else {
            $new_code = 32987001;
        }
  
        $data['code'] = $new_code;

        if (!$this->saveCustomerData($data, $post, $slabs)) {
            $this->session->set_flashdata('error', 'Customer registration failed. Changes were rolled back.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/customer/create');
        }

        $this->session->set_flashdata("error", "Customer Added Successfully");
        $this->session->set_flashdata("error_class", "alert-success");
        redirect("admin/customer/all/all");
    }


    private function submittedWeightRates($post)
    {
        if (!isset($post['weight_rates_complete']) && !isset($post['weight_rates'])) return null;
        if (($post['weight_rates_complete'] ?? null) !== '2') {
            throw new InvalidArgumentException('Incomplete weight addition table. Please submit the form again.');
        }
        return $this->weight_rates->validate_groups($post['weight_rates'] ?? []);
    }

    private function saveCustomerData($data, $post, $slabs, $oldData = null)
    {
        $debug = $this->db->db_debug;
        $this->db->db_debug = false;
        try {
            if (!$this->db->trans_begin()) return false;
            if ($oldData) {
                $id = $oldData->id;
                $beforeDetails = $this->customerAuditDetails($id);
                if (!$this->supportmodel->update('registration', $data, $id)
                    || !$this->db->delete('escalation_matrix', ['customer_id' => $id])) {
                    throw new RuntimeException('Customer update failed.');
                }
            } else {
                $id = $this->usermodel->insert($data);
                if (!$id) throw new RuntimeException('Customer insert failed.');
            }

            foreach (($post['c_name'] ?? []) as $i => $name) {
                $row = [];
                foreach (['name', 'phone', 'email', 'designation', 'department', 'escalation_level'] as $key) {
                    $field = $key === 'escalation_level' ? 'c_escalation' : 'c_' . $key;
                    $row[$key] = $post[$field][$i] ?? '';
                }
                if (!array_filter($row)) continue;
                $row['customer_id'] = $id;
                $row['created_at'] = date('Y-m-d H:i:s');
                if (!$this->db->insert('escalation_matrix', $row)) {
                    throw new RuntimeException('Escalation insert failed.');
                }
            }

            if ($slabs !== null && !$this->weight_rates->replace_rows($id, $slabs)) {
                throw new RuntimeException('Slab save failed.');
            }
            $before = $oldData ? (array) $oldData + $beforeDetails : null;
            $after = $data + $this->customerAuditDetails($id);
            $this->activitylogger->log('Customer', $oldData ? 'UPDATE' : 'INSERT', $id, $before, $after);
            if (!$this->db->trans_status() || !$this->db->trans_commit()) {
                throw new RuntimeException('Customer transaction failed.');
            }
            return true;
        } catch (Throwable $e) {
            $this->db->trans_rollback();
            log_message('error', 'Customer registration/edit transaction failed: ' . get_class($e));
            return false;
        } finally {
            $this->db->db_debug = $debug;
        }
    }

    private function customerAuditDetails($id)
    {
        return [
            'weight_slabs' => $this->db->select('rate_mode, on_addition, lower_wt_box, upper_wt_box, rate')
                ->where('customer_id', $id)
                ->order_by('rate_mode, lower_wt_box, upper_wt_box, on_addition, rate')
                ->get('customer_weight_addition_rates')->result_array(),
            'escalation_contacts' => $this->db->select('name, phone, email, designation, department, escalation_level')
                ->where('customer_id', $id)
                ->order_by('escalation_level, name, phone, email, designation, department')
                ->get('escalation_matrix')->result_array(),
        ];
    }
}
