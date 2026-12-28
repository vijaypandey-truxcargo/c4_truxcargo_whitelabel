<?php

namespace App\Controllers\Admin;

use App\Models\CustomerWeightRates;
use Config\Database;
use InvalidArgumentException;
use RuntimeException;
use Throwable;
class Customer extends MasterController
{
    private CustomerWeightRates $weight_rates;
    private ?object $wconfig;
    private array $savedUploads = [];

    public function __construct()
    {
        parent::__construct();
        $this->weight_rates = new CustomerWeightRates();
        $this->wconfig = $this->supportmodel->find('config', 1);
        $this->masterVars(['weightRateModel' => $this->weight_rates]);
        helper('file');
    }

    protected function hasMasterPermission(): bool
    {
        $method = strtolower(service('router')->methodName() ?? 'all');
        $permission = match ($method) {
            'create', 'insert' => 'Add Customer',
            'edit_customer', 'update_customer' => 'Edit Customer',
            'delete' => 'Delete Customer',
            'bulk_client', 'upload_client' => 'Import Customer',
            'active_user' => 'Active Customer',
            'wallet', 'wallet_detail', 'report_wallet' => 'Wallet Info',
            'subscription', 'subscription_report' => 'Plan Subscription',
            'bank', 'edit_bank', 'update_bank', 'bank_verify', 'bank_report' => 'Bank',
            default => 'View Customer',
        };
        return in_array($permission, session()->get('admin_permission') ?? [], true);
    }

    public function all($count=0){
        if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header',['page_title'=>'All Customer']);
        $config = ['base_url' => site_url('admin/customer/all')];
        $filters = $this->customerFilters('customer_list_filters', [
            'search','wallet','cod_plan','btype','morder','vendor_panel','type','gstpre','hub','status','date','date1','date2'
        ], $count === 'all');
        if ($count === 'all' || $this->request->getMethod() === 'POST') {
            $count = 0;
        }
        $parts = ['1=1'];
        $search = $filters['search'] ?? '';
        if ($search !== '') {
            $like = $this->db->escape('%' . $search . '%');
            $exact = $this->db->escape($search);
            $parts[] = '(first LIKE '.$like.' OR last LIKE '.$like.' OR username LIKE '.$like
                .' OR CONCAT_WS(" ", first, last) LIKE '.$like.' OR phone LIKE '.$like
                .' OR code = '.$exact.' OR gst = '.$exact.' OR aadhar = '.$exact.')';
        }
        foreach (['wallet','type','gstpre','status'] as $field) {
            $value = $filters[$field] ?? '';
            if ($value !== '' && $value !== 'All') {
                $parts[] = $field . ' = ' . $this->db->escape($value);
            }
        }
        foreach (['cod_plan','btype','morder'] as $field) {
            $value = $filters[$field] ?? '';
            if ($value !== '' && $value !== 'All') {
                $parts[] = $field . ' LIKE ' . $this->db->escape('%' . $value . '%');
            }
        }
        if (!empty($filters['hub']) && $filters['hub'] !== 'All') {
            $parts[] = 'hub LIKE ' . $this->db->escape('%' . $filters['hub'] . '%');
        }
        if (!empty($filters['vendor_panel'])) {
            $parts[] = 'id IN (SELECT DISTINCT login_id FROM order_waybills WHERE panel = '
                . $this->db->escape($filters['vendor_panel']) . ')';
        }
        $condition = implode(' AND ', $parts) . $this->customerDateCondition($filters);
        $data['filters'] = $filters;
       $data['condition']= $condition;
        $config["total_rows"] = $this->supportmodel->getRows('registration',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->masterPagination($config);
        $page = is_numeric($count) ? max(0, (int) $count) : 0;
        if ($this->request->getMethod() === 'POST') {
            $page = 0;
            $count = 0;
        }
        $data["count"] = $count;
        $data["links"] = $this->masterLinks();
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
        $data['selected_vendor_panel'] = (string) ($filters['vendor_panel'] ?? '');
        $data['company'] = $this->supportmodel->show('company');
        $this->masterView('admin/customers', $data);
        return $this->masterView('admin/footer');
    }

    public function active_user($type = 'active', $offset = 0)
    {
        if (!in_array($type, ['active','rare','dead'], true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $db = Database::connect();
        $customers = $db->table('registration')->where('status',1)->orderBy('id','ASC')->get()->getResult();
        $counts = [];
        foreach (['order_waybills'=>'awb_status','b2c_waybills'=>'status'] as $table => $status) {
            $rows = $db->table($table)->select('login_id, COUNT(*) AS total',false)->where($status.' !=','Not Picked')
                ->groupBy('login_id')->get()->getResult();
            $counts[$table] = array_column($rows,'total','login_id');
        }
        $users = [];
        $customerMap = [];
        foreach ($customers as $customer) {
            $customerMap[$customer->id] = $customer;
            $b2b = (int)($counts['order_waybills'][$customer->id] ?? 0);
            $b2c = (int)($counts['b2c_waybills'][$customer->id] ?? 0);
            $category = $b2b > 100 || $b2c > 100 ? 'active'
                : (($b2b < 10 && $b2c < 10) ? ((strtotime(date('Y-m-d'))-strtotime($customer->date))/86400 > 15 ? 'dead' : '') : 'rare');
            if ($category === $type) {
                $users[] = ['login_id'=>$customer->id,'b2b'=>$b2b,'b2c'=>$b2c];
            }
        }
        $companies = array_column($this->supportmodel->show('company'),'name','id');
        $currentCounts = [];
        foreach (['order_waybills'=>'awb_status','b2c_waybills'=>'status'] as $table => $status) {
            $rows = $db->table($table)->select('login_id, COUNT(*) AS total',false)->where($status.' !=','Not Picked')
                ->where('date >=',date('Y-m-01'))->where('date <',date('Y-m-01',strtotime('first day of next month')))
                ->groupBy('login_id')->get()->getResult();
            $currentCounts[$table] = array_column($rows,'total','login_id');
        }
        $perPage = 10;
        $offset = max(0, (int) $offset);
        $this->masterPagination([
            'base_url' => site_url('admin/dashboard/active_user/' . $type),
            'total_rows' => count($users),
            'per_page' => $perPage,
            'uri_segment' => 5,
        ]);
        $data = [
            'user'=>array_slice($users, $offset, $perPage),'count'=>$offset,'links'=>$this->masterLinks(),'type'=>$type,'info'=>static fn($id)=>$customerMap[$id] ?? null,
            'company_name'=>static fn($id)=>$companies[$id] ?? ($id ?: 'NA'),
            'cb2b'=>static fn($id)=>(int)($currentCounts['order_waybills'][$id] ?? 0),
            'cb2c'=>static fn($id)=>(int)($currentCounts['b2c_waybills'][$id] ?? 0),
        ];
        $this->masterView('admin/header',['page_title'=>ucfirst($type).' Customers']);
        $this->masterView('admin/active_user',$data);
        return $this->masterView('admin/footer');
    }

    public function edit_customer($id){
        if (!in_array('Edit Customer', $GLOBALS['permission'], true)) return $this->response->setStatusCode(403)->setBody('Access denied.');
        $this->masterView('admin/header');
        $res['key']= $this->supportmodel->show('b2b-partner','ASC');
        $res['data'] = $this->supportmodel->find('registration',$id);
        if (!$res['data']) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $res['weight_rates'] = $this->weight_rates->for_customer($id);
        $res['users'] = $this->supportmodel->show('users');
        $res['state'] = $this->supportmodel->distinct_rows('state_code','state' , 'Asc');
        $res['hub']     = $this->supportmodel->show_condition('hub','ASC',array('status'=> 1));
        $res['company'] = $this->supportmodel->show_condition('company','ASC',array('status'=> 1));
        $res['escalation'] = $this->supportmodel->show_condition('escalation_matrix','DESC',array('customer_id'=>$id));
        $this->masterView('admin/edit_customer', $res);
        return $this->masterView('admin/footer');
    }
 

    public function update_customer($id)
    {
        if (!in_array('Edit Customer', $GLOBALS['permission'], true)) return $this->response->setStatusCode(403)->setBody('Access denied.');
        $post = $this->masterPost();
        // echo '<pre>'; print_r($post); die();
        unset($post['submit']);
        foreach (['username', 'first', 'last', 'phone', 'email'] as $field) {
            if (!isset($post[$field]) || !is_string($post[$field]) || trim($post[$field]) === '') {
                session()->setFlashdata('error', 'Please complete all required customer fields.');
                session()->setFlashdata('error_class', 'alert-danger');
                return $this->masterRedirect("admin/customer/edit_customer/$id");
            }
        }
        $upload_error = "";

        if (!empty($post['phone']) && !preg_match("/^[0-9]{10}$/", $post['phone'])) {
            session()->setFlashdata("error", "Invalid Phone Number, must be 10 digits.");
            session()->setFlashdata("error_class", "alert-danger");
            return $this->masterRedirect("admin/customer/edit_customer/$id");
        }

        if (!empty($post['email']) && !filter_var($post['email'], FILTER_VALIDATE_EMAIL)) {
            session()->setFlashdata("error", "Invalid Email Format");
            session()->setFlashdata("error_class", "alert-danger");
            return $this->masterRedirect("admin/customer/edit_customer/$id");
        }
        $oldData = $this->supportmodel->find('registration', $id);
        if (!$oldData) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        // PHONE CHECK
        if ($post['phone'] != $oldData->phone) {
            $exists = $this->db->where('phone', $post['phone'])->where('id !=', $id)->count_all_results('registration');
            if (!empty($exists)) {
                session()->setFlashdata("error", "Phone Number already exists!");
                session()->setFlashdata("error_class", "alert-danger");
                return $this->masterRedirect("admin/customer/edit_customer/$id");
            }
        }

        // EMAIL CHECK
        if ($post['email'] != $oldData->email) {
            $exists = $this->db->where('email', $post['email'])->where('id !=', $id)->count_all_results('registration');
            if (!empty($exists)) {
                session()->setFlashdata("error", "Email already exists!");
                session()->setFlashdata("error_class", "alert-danger");
                return $this->masterRedirect("admin/customer/edit_customer/$id");
            }
        }

        // USERNAME CHECK
        if ($post['username'] != $oldData->username) {
            $exists = $this->db->where('username', $post['username'])->where('id !=', $id)->count_all_results('registration');
            if (!empty($exists)) {
                session()->setFlashdata("error", "Username already exists!");
                session()->setFlashdata("error_class", "alert-danger");
                return $this->masterRedirect("admin/customer/edit_customer/$id");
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
                    session()->setFlashdata("error", "All fields are mandatory in Escalation Row #" . ($i + 1));
                    session()->setFlashdata("error_class", "alert-danger");
                    return $this->masterRedirect("admin/customer/edit_customer/$id");
                }

                if (!preg_match("/^[0-9]{10}$/", $post['c_phone'][$i])) {
                    session()->setFlashdata("error", "Invalid Phone in Escalation Row #" . ($i + 1));
                    session()->setFlashdata("error_class", "alert-danger");
                    return $this->masterRedirect("admin/customer/edit_customer/$id");
                }

                if (!filter_var($post['c_email'][$i], FILTER_VALIDATE_EMAIL)) {
                    session()->setFlashdata("error", "Invalid Email in Escalation Row #" . ($i + 1));
                    session()->setFlashdata("error_class", "alert-danger");
                    return $this->masterRedirect("admin/customer/edit_customer/$id");
                }
            }
        }

        try {
            $slabs = $this->submittedWeightRates($post);
        } catch (InvalidArgumentException $e) {
            session()->setFlashdata('error', $e->getMessage());
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect("admin/customer/edit_customer/$id");
        }
        if (! $this->attachCustomerUploads($post)) {
            return $this->masterRedirect("admin/customer/edit_customer/$id");
        }
        unset($post['weight_rates_complete'], $post['weight_rates'], $post['id']);

        $data = $this->customerFields($post);

        if (!$this->saveCustomerData($data, $post, $slabs, $oldData)) {
            $this->cleanUploads();
            session()->setFlashdata('error', 'Customer update failed. Changes were rolled back.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect("admin/customer/edit_customer/$id");
        }

        session()->setFlashdata('error','Customer updated successfully.');
        session()->setFlashdata("error_class", "alert-success");
        return $this->masterRedirect('admin/customer/all');
    }


    public function delete(){
        $id = (int)$this->masterPost('id');
        $oldData = $this->supportmodel->find('registration', $id);
        if (!$oldData) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $deleted = $this->supportmodel->delete('registration', $id);
        if ($deleted) {
            $this->activitylogger->log('Customer', 'DELETE', $id, $oldData, null);
        }
        session()->setFlashdata('error',$deleted ? 'Successfully Deleted.' : 'Failed To Delete.');
        session()->setFlashdata('error_class',$deleted ? 'alert-success' : 'alert-danger');
        return $this->masterRedirect('admin/customer/all/');
    }

    public function bank($count=0){
        if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header',['page_title'=>'All Customer Bank Info']);
        $config = ['base_url'=>site_url('admin/customer/bank')];
        $filters = $this->customerFilters('customer_bank_filters',['login_id'],$count==='all');
        if ($count==='all' || $this->request->getMethod()==='POST') $count=0;
        $condition = isset($filters['login_id']) && ctype_digit($filters['login_id'])
            ? ['login_id'=>(int)$filters['login_id']] : [];
        $data['filters'] = $filters;
        $config["total_rows"] = $this->supportmodel->getRows('bank',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;
        $this->masterPagination($config);
        $page = is_numeric($count) ? max(0,(int)$count) : 0;
        $data["count"] = $count;
        $data["links"] = $this->masterLinks();
        $data['code'] = $this->supportmodel->show_limit('bank',$config["per_page"], $page,'ASC',$condition);
        $data['customer'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','first,last,username',$id);
           return $regis ? '<b>'.esc($regis->username).'</b><br>'.esc($regis->first.' '.$regis->last) : 'NA';
        };
        $this->masterView('admin/bank', $data);
        return $this->masterView('admin/footer');
    }

    public function edit_bank($id){
         $this->masterView('admin/header');
         $data = $this->supportmodel->find('bank',$id);
         $data->username =  $this->supportmodel->find_col('registration','username',$data->login_id)->username;
        $this->masterView('admin/edit_bank', compact('data'));
        return $this->masterView('admin/footer');
    }

    public function update_bank($id)
    {
        $bank = $this->supportmodel->find('bank', $id);
        if (! $bank) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $post = $this->masterFields(['bname','holder_name','account','ifsc','verify']);
        try {
            $name = $this->saveCustomerUpload('image', 'uploads/bank/', 100);
            if ($name !== null) {
                $post['cheque'] = $name;
            }
            if ($post && $this->supportmodel->update('bank', $post, $id)) {
                session()->setFlashdata('error','Successfully Updated.');
                session()->setFlashdata('error_class','alert-success');
                return $this->masterRedirect('admin/customer/bank/all');
            }
        } catch (Throwable $e) {
            log_message('error', 'Customer bank update failed.');
        }
        $this->cleanUploads();
        session()->setFlashdata('error','Unable to update bank details. Upload JPEG or PNG up to 100 KB.');
        session()->setFlashdata('error_class','alert-danger');
        return $this->masterRedirect('admin/customer/edit_bank/'.$id);
    }

    public function bank_verify()
    {
        $this->response->setHeader('X-CSRF-Token', csrf_hash());
        $account = $this->masterPost('account');
        $ifsc = $this->masterPost('ifsc');
        if (!is_string($account) || !preg_match('/^[0-9]{6,20}$/D', $account)
            || !is_string($ifsc) || !preg_match('/^[A-Z]{4}0[A-Z0-9]{6}$/D', strtoupper($ifsc))) {
            return $this->response->setJSON(3);
        }
        if (empty($this->wconfig->kyc)) {
            return $this->response->setJSON(2);
        }
        try {
            $response = service('curlrequest')->post('https://kyc-api.surepass.io/api/v1/bank-verification/', [
                'headers' => ['Authorization' => $this->wconfig->kyc, 'Accept' => 'application/json'],
                'json' => ['id_number' => $account, 'ifsc' => strtoupper($ifsc), 'ifsc_details' => true],
                'timeout' => 15,
                'http_errors' => false,
            ]);
            $result = json_decode($response->getBody(), true);
            if (!empty($result['success'])) {
                return $this->response->setJSON([
                    'bank' => $result['data']['ifsc_details']['bank_name'] ?? '',
                    'holder' => $result['data']['full_name'] ?? '',
                ]);
            }
        } catch (Throwable $e) {
            log_message('error', 'Customer bank verification request failed.');
        }
        return $this->response->setJSON(2);
    }

    public function wallet($count=0){
        if(! $this->hasMasterPermission()){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header',['page_title'=>'All Customer Wallet']);
        $config = ['base_url'=>site_url('admin/customer/wallet')];
        $filters = $this->customerFilters('customer_wallet_filters',['login_id'],$count==='all');
        if ($count==='all' || $this->request->getMethod()==='POST') $count=0;
        $condition = isset($filters['login_id']) && ctype_digit($filters['login_id'])
            ? ['id'=>(int)$filters['login_id']] : [];
        $data['filters'] = $filters;
         $config["total_rows"] = $this->supportmodel->getRows('registration',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->masterPagination($config);
        $page = is_numeric($count) ? max(0,(int)$count) : 0;
        $data["count"] = $count;
        $data["links"] = $this->masterLinks();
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

        $this->masterView('admin/customers_wallet', $data);
        return $this->masterView('admin/footer');
    }

    public function wallet_detail($id = null, $offset = 0)
    {
        if ($this->request->getMethod() === 'POST') {
            $id = $this->masterPost('login_id');
            if (!is_string($id) || !ctype_digit($id)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }
            return $this->masterRedirect('admin/customer/wallet_detail/'.$id);
        }
        $customer = $this->supportmodel->find_col('registration','id,first,last,username',$id);
        if (! $customer) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $condition = ['login_id'=>(int)$id,'status !='=>'Cancelled'];
        $offset = max(0,(int)$offset);
        $total = $this->supportmodel->getRows('wallet',$condition);
        $this->masterPagination(['base_url'=>site_url('admin/customer/wallet_detail/'.$id),'total_rows'=>$total,'per_page'=>10,'uri_segment'=>5]);
        $data = [
            'customer'=>$customer,'rows'=>$this->supportmodel->show_limit('wallet',10,$offset,'DESC',$condition),
            'balance'=>$this->supportmodel->wallet($condition),'count'=>$offset,'links'=>$this->masterLinks(),
        ];
        $this->masterView('admin/header',['page_title'=>'Customer Wallet Details']);
        $this->masterView('admin/customer_wallet_detail',$data);
        return $this->masterView('admin/footer');
    }
     public function subscription($count=0){
        $this->masterView('admin/header',['page_title'=>'Plan subscription']);
        $config = ['base_url' => site_url('admin/customer/subscription')];
        $filters = $this->customerFilters('customer_subscription_filters', ['login_id','plan','status','date','date1','date2'], $count === 'all');
        if ($count === 'all' || $this->request->getMethod() === 'POST') {
            $count = 0;
        }
        $condition = '1=1';
        $cond = '1=1';
        $con = '1=1';
        if (!empty($filters['login_id']) && ctype_digit($filters['login_id'])) {
            $condition .= ' AND login_id = ' . (int) $filters['login_id'];
            $cond .= ' AND id = ' . (int) $filters['login_id'];
        }
        if (!empty($filters['plan']) && $filters['plan'] !== 'All') {
            $planCondition = ' AND plan LIKE ' . $this->db->escape('%'.$filters['plan'].'%');
            $condition .= $planCondition;
            $cond .= $planCondition;
        }
        if (!empty($filters['status']) && $filters['status'] !== 'All') {
            $condition .= ' AND status = ' . $this->db->escape($filters['status']);
        }
        $dateCondition = $this->customerDateCondition($filters);
        $condition .= $dateCondition;
        $con .= $dateCondition;
        if ($filters === []) {
            $cond .= $this->customerDateCondition(['date' => '30 Days']);
        }
        session()->set('customer_subscription_report_condition', $condition);
        $data['filters'] = $filters;
        $data['condition']= $condition;
        $config["total_rows"] = $this->supportmodel->getRows('buy_plan',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->masterPagination($config);
        $page = is_numeric($count) ? max(0,(int)$count) : 0;
        $data["count"] = $count;
        $data["links"] = $this->masterLinks();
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
           $amt = (float) ($plan->$day ?? 0);
           $amt = $amt + $amt*(float)($regis->gstpercentage ?? 0)/100;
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
        $this->masterView('admin/subscription', $data);
        return $this->masterView('admin/footer');
    }

//     public function report(){
//         $condition = $this->masterPost('con');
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



        $output = fopen('php://temp', 'w+');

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

        return $this->masterCsvResponse($output, $filename);
    
    }

    public function report_wallet()
    {
        $output = fopen('php://temp', 'w+');
        fputcsv($output, ['Username','Name','Company Name','Recharge','Deduction','Refund','Balance']);
        $db = Database::connect();
        $rows = $db->table('registration r')
            ->select("r.username, r.first, r.last, r.company,
                COALESCE(SUM(CASE WHEN w.reason LIKE '%Wallet Recharge%' THEN w.amount ELSE 0 END),0) AS recharge,
                COALESCE(SUM(CASE WHEN w.amount < 0 THEN w.amount ELSE 0 END),0) AS deduction,
                COALESCE(SUM(CASE WHEN w.amount > 0 AND w.reason NOT LIKE '%Wallet Recharge%' THEN w.amount ELSE 0 END),0) AS refund,
                COALESCE(SUM(w.amount),0) AS balance", false)
            ->join('wallet w', "w.login_id = r.id AND w.status != 'Cancelled'", 'left')
            ->groupBy(['r.id','r.username','r.first','r.last','r.company'])->orderBy('r.id','ASC')->get()->getResult();
        foreach ($rows as $row) {
            fputcsv($output, [$row->username, trim($row->first.' '.$row->last), $row->company,
                round((float)$row->recharge,2), round((float)$row->deduction,2), round((float)$row->refund,2), round((float)$row->balance,2)]);
        }
        return $this->masterCsvResponse($output, 'customer_wallet.csv');
    }

    public function bank_report()
    {
        $output = fopen('php://temp', 'w+');
        fputcsv($output, ['UserID','Company','Bank Holder Name','Bank Name','Account No','IFSC']);
        $rows = Database::connect()->table('bank b')->select('r.username,r.company,b.holder_name,b.bname,b.account,b.ifsc')
            ->join('registration r', 'r.id=b.login_id')->orderBy('b.id','ASC')->get()->getResult();
        foreach ($rows as $row) {
            fputcsv($output, [$row->username,$row->company,$row->holder_name,$row->bname,'Acc/ '.$row->account,$row->ifsc]);
        }
        return $this->masterCsvResponse($output, 'bank.csv');
    }

    public function subscription_report()
    {
        $condition = session()->get('customer_subscription_report_condition') ?? '1=1';
        $output = fopen('php://temp', 'w+');
        fputcsv($output, ['USERID','Plan','Plan Duration','Plan Amt','Purchase Date','Expire Date','Coupon','Status','POC']);
        foreach ($this->supportmodel->show_condition('buy_plan','ASC',$condition) as $row) {
            $customer = $this->supportmodel->find_col('registration','username,gstpercentage',$row->login_id);
            $start = strtotime($row->date);
            $end = strtotime($row->edate);
            $months = ((int)date('Y',$end)-(int)date('Y',$start))*12 + (int)date('m',$end)-(int)date('m',$start);
            [$duration,$day] = match(true) {
                $months === 1 => ['Monthly','monthly'],
                $months >= 2 && $months <= 4 => ['Quarterly','quarterly'],
                $months >= 5 && $months <= 6 => ['Semi-Yearly','half'],
                default => ['Yearly','yearly'],
            };
            $plan = $this->supportmodel->search_col(date('Ymd',$start)<20250317?'plan1':'plan',$day,['title'=>$row->plan]);
            $amount = (float)($plan->$day ?? 0);
            $amount += $amount * (float)($customer->gstpercentage ?? 0) / 100;
            $coupon = (string)($row->coupon ?? '');
            if (str_contains($coupon,'TRUX') && str_contains($coupon,'%')) {
                $amount -= $amount * (int)filter_var($coupon,FILTER_SANITIZE_NUMBER_INT)/100;
            }
            $sales = $this->supportmodel->search_col('sales_client','userid',['login_id'=>$row->login_id]);
            $poc = $sales ? $this->supportmodel->find_col('users','userName',$sales->userid) : null;
            fputcsv($output, [$customer->username ?? 'NA',$row->plan,$duration,round($amount,2),date('d-M-Y',$start),
                date('d-M-Y',$end),$coupon,$row->status,$poc->userName ?? 'NA']);
        }
        return $this->masterCsvResponse($output, 'subscription.csv');
    }

    public function bulk_client(){
        $this->masterView('admin/header',['page_title'=>'bulk_client']);
        $this->masterView('admin/bulk_client');
        return $this->masterView('admin/footer');
    }

    public function upload_client()
    {
        $file = $this->masterCsvUpload();
        if (! $file) {
            session()->setFlashdata('error','Invalid file, please select only CSV file.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/customer/bulk_client');
        }

        $handle = fopen($file->getTempName(), 'r');
        fgetcsv($handle, 0, ',', '"', '');
        $total = $inserted = 0;
        $errors = [];
        $db = Database::connect();
        while (($row = fgetcsv($handle, 0, ',', '"', '')) !== false) {
            if ($row === [null]) {
                continue;
            }
            $total++;
            if (count($row) < 12) {
                $errors[] = 'Row ' . ($total + 1) . ': Missing columns.';
                continue;
            }
            $row = array_map('trim', $row);
            if ($row[0] === '' || !preg_match('/^[0-9]{10}$/D', $row[2]) || !filter_var($row[3], FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Row ' . ($total + 1) . ': Invalid name, phone or email.';
                continue;
            }
            $cs = $this->supportmodel->search('users',['userEmail'=>$row[11]]);
            if (! $cs) {
                $errors[] = 'Row ' . ($total + 1) . ': CS person email not found.';
                continue;
            }
            $duplicate = $db->table('registration')->groupStart()->where('phone',$row[2])->orWhere('email',$row[3]);
            if ($row[4] !== '') {
                $duplicate->orWhere('company',$row[4]);
            }
            if ($row[6] !== '') {
                $duplicate->orWhere('gst',$row[6]);
            }
            if ($duplicate->groupEnd()->countAllResults()) {
                $errors[] = 'Row ' . ($total + 1) . ': Duplicate phone, email, company or GST.';
                continue;
            }
            $last = $db->table('registration')->selectMax('id')->selectMax('code')->get()->getRow();
            $post = [
                'first'=>$row[0],'last'=>$row[1],'phone'=>$row[2],'email'=>$row[3],'company'=>$row[4],
                'kyc'=>$row[5],'gst'=>$row[6],'address'=>$row[7],'city'=>$row[8],'state'=>$row[9],'pincode'=>$row[10],
                'password'=>bin2hex(random_bytes(4)),'date'=>date('Y-m-d H:i:s'),'status'=>1,
                'username'=>(string)($this->wconfig->uprefix ?? '') . ((int)($last->id ?? 0)+1),
                'code'=>!empty($last->code)?(int)$last->code+1:32987001,'cs_person'=>$cs->id,
                'add_by'=>session()->get('admin_user')->userName ?? '',
            ];
            $db->transStart();
            $id = $this->supportmodel->insert('registration',$post);
            if ($id) {
                $this->activitylogger->log('Customer','INSERT WHILE IMPORT',$id,null,$post);
            }
            if ($db->transComplete() && $id) {
                $inserted++;
            } else {
                $errors[] = 'Row ' . ($total + 1) . ': Could not save customer.';
                $db->resetTransStatus();
            }
        }
        fclose($handle);
        session()->setFlashdata('error', 'Imported ' . $inserted . ' of ' . $total . ' customers.<br>' . implode('<br>', $errors));
        session()->setFlashdata('error_class', $errors ? 'alert-warning' : 'alert-success');
        return $this->masterRedirect('admin/customer/bulk_client');
    }

    public function create(){
        if (!in_array('Add Customer', $GLOBALS['permission'], true)) return $this->response->setStatusCode(403)->setBody('Access denied.');
        $this->masterView('admin/header');
        $res['key']= $this->supportmodel->show('b2b-partner','ASC');
        $res['state'] = $this->supportmodel->distinct_rows('state_code','state' , 'Asc');
        $res['hub'] = $this->supportmodel->show('hub');
        $res['users'] = $this->supportmodel->show('users');
        $res['company'] = $this->supportmodel->show_condition('company','ASC',array('status'=> 1));
        $this->masterView('admin/add_customer', $res);
        return $this->masterView('admin/footer');
    }


    public function insert()
    {
        if (!in_array('Add Customer', $GLOBALS['permission'], true)) return $this->response->setStatusCode(403)->setBody('Access denied.');
        $post = $this->masterPost();
        unset($post['submit']);
        foreach (['username', 'first', 'last', 'phone', 'email', 'password'] as $field) {
            if (!isset($post[$field]) || !is_string($post[$field]) || trim($post[$field]) === '') {
                session()->setFlashdata('error', 'Please complete all required customer fields.');
                session()->setFlashdata('error_class', 'alert-danger');
                return $this->masterRedirect("admin/customer/create");
            }
        }

        if (!empty($post['phone']) && !preg_match("/^[0-9]{10}$/", $post['phone'])) {
            session()->setFlashdata("error", "Invalid Phone Number, it must be 10 digits.");
            session()->setFlashdata("error_class", "alert-danger");
            return $this->masterRedirect("admin/customer/create");
        }

        if (!empty($post['email']) && !filter_var($post['email'], FILTER_VALIDATE_EMAIL)) {
            session()->setFlashdata("error", "Invalid Email Format");
            session()->setFlashdata("error_class", "alert-danger");
            return $this->masterRedirect("admin/customer/create");
        }

        $check_exist = $this->db->where('phone', $post['phone'])->or_where('email', $post['email'])
            ->or_where('username', $post['username'])
            ->count_all_results('registration');
        
        if (!empty($check_exist)) {
            session()->setFlashdata("error","User Name, Phone Number, Customer Code or Email already exists!"
            );
            session()->setFlashdata("error_class", "alert-danger");
            return $this->masterRedirect("admin/customer/create");
        }

        if (!empty($post['c_name'])) {
            $total = count($post['c_name']);
            for ($i = 0; $i < $total; $i++) {
                if ( empty($post['c_name'][$i]) && empty($post['c_phone'][$i]) && empty($post['c_email'][$i]) && empty($post['c_designation'][$i]) && empty($post['c_department'][$i]) && empty($post['c_escalation'][$i]))
                {
                    continue;
                }

                if (!empty($post['c_phone'][$i]) && !preg_match("/^[0-9]{10}$/", $post['c_phone'][$i])) {
                    session()->setFlashdata("error", "Invalid Phone in Escalation Row #" . ($i + 1));
                    session()->setFlashdata("error_class", "alert-danger");
                    return $this->masterRedirect("admin/customer/create");
                }

                if (!empty($post['c_email'][$i]) && !filter_var($post['c_email'][$i], FILTER_VALIDATE_EMAIL)) {
                    session()->setFlashdata("error", "Invalid Email Format in Escalation Row #" . ($i + 1));
                    session()->setFlashdata("error_class", "alert-danger");
                    return $this->masterRedirect("admin/customer/create");
                }
            }
        }

        try {
            $slabs = $this->submittedWeightRates($post);
        } catch (InvalidArgumentException $e) {
            session()->setFlashdata('error', $e->getMessage());
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect('admin/customer/create');
        }
        if (! $this->attachCustomerUploads($post)) {
            return $this->masterRedirect("admin/customer/create");
        }
        unset($post['weight_rates_complete'], $post['weight_rates'], $post['id']);

        $data = $this->customerFields($post);
        $data['add_by'] = session()->get('admin_user')->userName;  
        $data['date'] = date('Y-m-d H:i:s');
        
        if (empty($data['divisor']) || strlen($data['divisor']) != 4) {
            $data['divisor'] = '5000';
        }
        
         // Generate Customer Code

        $this->db->select_max('code');
        $query = $this->db->get('registration');
        $row = $query->getRow();

        if (!empty($row->code)) {
            $new_code = $row->code + 1;
        } else {
            $new_code = 32987001;
        }
  
        $data['code'] = $new_code;

        if (!$this->saveCustomerData($data, $post, $slabs)) {
            $this->cleanUploads();
            session()->setFlashdata('error', 'Customer registration failed. Changes were rolled back.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect('admin/customer/create');
        }

        session()->setFlashdata("error", "Customer Added Successfully");
        session()->setFlashdata("error_class", "alert-success");
        return $this->masterRedirect("admin/customer/all/all");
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
        $connection = Database::connect();
        try {
            if (!$connection->transBegin()) return false;
            if ($oldData) {
                $id = $oldData->id;
                $beforeDetails = $this->customerAuditDetails($id);
                if (!$this->supportmodel->update('registration', $data, $id)
                    || !$connection->table('escalation_matrix')->where('customer_id', $id)->delete()) {
                    throw new RuntimeException('Customer update failed.');
                }
            } else {
                $id = $this->supportmodel->insert('registration', $data);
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
            if (!$connection->transStatus() || !$connection->transCommit()) {
                throw new RuntimeException('Customer transaction failed.');
            }
            return true;
        } catch (Throwable $e) {
            $connection->transRollback();
            log_message('error', 'Customer registration/edit transaction failed: ' . get_class($e));
            return false;
        }
    }

    private function customerAuditDetails($id)
    {
        return [
            'weight_slabs' => $this->db->select('rate_mode, on_addition, lower_wt_box, upper_wt_box, rate')
                ->where('customer_id', $id)
                ->order_by('rate_mode, lower_wt_box, upper_wt_box, on_addition, rate')
                ->get('customer_weight_addition_rates')->getResultArray(),
            'escalation_contacts' => $this->db->select('name, phone, email, designation, department, escalation_level')
                ->where('customer_id', $id)
                ->order_by('escalation_level, name, phone, email, designation, department')
                ->get('escalation_matrix')->getResultArray(),
        ];
    }

    private function customerFields(array $post): array
    {
        $allowed = ['username','first','last','phone','email','company','password','code','aadhar','pan','gst','gstpercentage','gstpre','address','city','state','pincode','wallet','b2c_wallet','bank_account_number','bank_ifsc_code','tds_percentage','type','status','kyc','panel','panel_count','matrix','preference','payment_type','invoice_cycle','invoice_head','plan','cod_plan','btype','morder','hub','child_code','context_id','capping','capping_date','capping_expire','aging_limit','embargo','expire','sales_man','cs_person','billing_person','fedex','delhivery','dtdc','xpress','bihar','commission','remark','divisor','image','agreement'];
        $data = array_filter(array_intersect_key($post, array_flip($allowed)), 'is_string');
        if (($data['password'] ?? null) === '') {
            unset($data['password']);
        }
        return $data;
    }

    private function attachCustomerUploads(array &$post): bool
    {
        unset($post['image'], $post['agreement']);
        try {
            foreach (['image', 'agreement'] as $field) {
                $name = $this->saveCustomerUpload($field, 'uploads/profile/', 5450, true);
                if ($name !== null) {
                    $post[$field] = $name;
                }
            }
            return true;
        } catch (\Throwable $e) {
            $this->cleanUploads();
            session()->setFlashdata('error', 'Upload a valid JPEG, PNG or PDF file up to 5450 KB.');
            session()->setFlashdata('error_class', 'alert-danger');
            return false;
        }
    }

    private function saveCustomerUpload(string $field, string $directory, int $maxKb, bool $pdf = false): ?string
    {
        $file = $this->request->getFile($field);
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $types = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
        if ($pdf) {
            $types['application/pdf'] = 'pdf';
        }
        if (! $file->isValid() || $file->getSize() > $maxKb * 1024 || ! isset($types[$file->getMimeType()])) {
            throw new RuntimeException('Invalid customer upload.');
        }
        $file->move(FCPATH . $directory, bin2hex(random_bytes(16)) . '.' . $types[$file->getMimeType()]);
        $this->savedUploads[] = FCPATH . $directory . $file->getName();
        return $file->getName();
    }

    private function cleanUploads(): void
    {
        foreach ($this->savedUploads as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
        $this->savedUploads = [];
    }

    private function customerFilters(string $key, array $fields, bool $reset): array
    {
        if ($reset) {
            session()->remove($key);
            return [];
        }
        if ($this->request->getMethod() === 'POST') {
            $filters = [];
            foreach ($fields as $field) {
                $value = $this->masterPost($field);
                if (is_string($value)) {
                    $filters[$field] = trim($value);
                }
            }
            session()->set($key, $filters);
            return $filters;
        }
        return session()->get($key) ?? [];
    }

    private function customerDateCondition(array $filters): string
    {
        $today = new \DateTimeImmutable('today');
        $period = $filters['date'] ?? '';
        $start = null;
        $end = null;
        if ($period === 'Custom Range') {
            $start = \DateTimeImmutable::createFromFormat('!Y-m-d', $filters['date1'] ?? '');
            $end = \DateTimeImmutable::createFromFormat('!Y-m-d', $filters['date2'] ?? '');
            if (! $start || ! $end || $start->format('Y-m-d') !== ($filters['date1'] ?? '') || $end->format('Y-m-d') !== ($filters['date2'] ?? '') || $start > $end) {
                return '';
            }
            $end = $end->modify('+1 day');
        } else {
            [$start, $end] = match ($period) {
                'Today' => [$today, $today->modify('+1 day')],
                'Yesterday' => [$today->modify('-1 day'), $today],
                '7 Days' => [$today->modify('-6 days'), $today->modify('+1 day')],
                '30 Days' => [$today->modify('-29 days'), $today->modify('+1 day')],
                'This Month' => [$today->modify('first day of this month'), $today->modify('first day of next month')],
                'Last Month' => [$today->modify('first day of last month'), $today->modify('first day of this month')],
                default => [null, null],
            };
        }
        return $start && $end ? ' AND date >= ' . $this->db->escape($start->format('Y-m-d'))
            . ' AND date < ' . $this->db->escape($end->format('Y-m-d')) : '';
    }
}
