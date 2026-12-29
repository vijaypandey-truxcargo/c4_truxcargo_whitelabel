<?php
namespace App\Controllers\Admin;

use Throwable;
use Config\Database;

class PickupWarehouse extends MasterController
{
    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request,$response,$logger);
        $response->setHeader('X-CSRF-Token',csrf_hash());
    }

    protected function hasMasterPermission(): bool
    {
        $method = service('router')->methodName();
        $permission = match ($method) {
            'add_pickup','insert_pickup','get_vendors','user_warehouse','penalty','import_penalty' => 'Add Pickup',
            'warehouse','show_warehouse','edit_warehouse','update_warehouse','report_warehouse','download_warehouse_import_result' => 'View Warehouse',
            'warehouse_submit','import_warehouse','export_sample_warehouse','warehouse_state' => 'Add Warehouse',
            default => 'B2B Pickup',
        };
        return in_array($permission, session()->get('admin_permission') ?? [], true);
    }

    public function pickup($count = 0) { return $this->listing('pickup', $count); }
    public function bluedart($count = 0) { return $this->listing('bluedart', $count); }
    public function warehouse($count = 0) { return $this->listing('warehouse', $count); }

    private function filters(string $kind, $count = 0): array
    {
        $key = 'pickup_warehouse_filters_' . $kind;
        $filters = session()->get($key) ?? [];
        if ($count === 'all') $filters = [];
        if ($count === 'today') $filters = ['date'=>'Today'];
        if ($this->request->getMethod() === 'POST' && $this->masterPost('apply')) {
            $filters = [];
            foreach (['login_id','pick','customer','date','date1','date2'] as $field) {
                $value = $this->masterPost($field);
                if (is_string($value)) $filters[$field] = trim($value);
            }
        }
        session()->set($key, $filters);
        return $filters;
    }

    private function conditionFor(string $kind, array $filters): string
    {
        $condition = match($kind) {
            'pickup' => "(panel REGEXP '[a-zA-Z]' OR panel='')",
            'bluedart' => "panel LIKE '%Bluedart%' AND remark=''",
            default => '1=1',
        };
        if (!empty($filters['login_id']) && ctype_digit($filters['login_id'])) {
            $condition .= ' AND login_id=' . (int)$filters['login_id'];
        }
        if ($kind === 'warehouse' && !empty($filters['customer'])) {
            $term = $this->db->escape('%'.$filters['customer'].'%');
            $condition .= " AND (name LIKE $term OR phone LIKE $term OR pincode LIKE $term OR nickname LIKE $term)";
        }
        if (!empty($filters['pick'])) {
            if ($kind === 'pickup') {
                $ids = preg_split('/\s+/', $filters['pick'], -1, PREG_SPLIT_NO_EMPTY);
                $condition .= ' AND pickup_id IN ('.implode(',', array_map(fn($id)=>$this->db->escape($id),$ids)).')';
            } elseif ($kind === 'bluedart') {
                $condition .= ' AND lrnum LIKE '.$this->db->escape('%'.$filters['pick'].'%');
            }
        }
        $range = match($filters['date'] ?? '') {
            'Today' => [date('Y-m-d'),date('Y-m-d')],
            'Yesterday' => [date('Y-m-d',strtotime('-1 day')),date('Y-m-d',strtotime('-1 day'))],
            '7 Days' => [date('Y-m-d',strtotime('-6 days')),date('Y-m-d')],
            '30 Days' => [date('Y-m-d',strtotime('-29 days')),date('Y-m-d')],
            'This Month' => [date('Y-m-01'),date('Y-m-t')],
            'Last Month' => [date('Y-m-01',strtotime('first day of last month')),date('Y-m-t',strtotime('first day of last month'))],
            'Custom Range' => [$filters['date1']??'', $filters['date2']??''],
            default => [],
        };
        if ($kind !== 'warehouse' && count($range) === 2 && preg_match('/^\d{4}-\d{2}-\d{2}$/D',$range[0]) && preg_match('/^\d{4}-\d{2}-\d{2}$/D',$range[1]) && strtotime($range[0]) && strtotime($range[1])) {
            $field = $kind === 'pickup' ? 'pickup_date' : 'date';
            $condition .= ' AND '.$field.' >= '.$this->db->escape($range[0]).' AND '.$field.' < '.$this->db->escape(date('Y-m-d',strtotime($range[1].' +1 day')));
        }
        return $condition;
    }

    private function listing(string $kind, $count)
    {
        [$table,$view,$title] = match($kind) {
            'pickup' => ['pickup_request','pickup_request','B2B Pickup Request'],
            'bluedart' => ['order_waybills','bluedart_pickup','All Bluedart Pickup'],
            default => ['pickup','all_warehouse','All Warehouse'],
        };
        $filters = $this->filters($kind,$count);
        $condition = $this->conditionFor($kind,$filters);
        $offset = is_numeric($count) && $this->request->getMethod() !== 'POST' ? max(0,(int)$count) : 0;
        $this->masterPagination(['base_url'=>site_url('admin/order/'.$kind),'total_rows'=>$this->supportmodel->getRows($table,$condition),'per_page'=>10,'uri_segment'=>4]);
        $customers = $this->supportmodel->select_rows('registration','id,first,last,username,code,email,phone','ASC');
        $map = array_column($customers,null,'id');
        $data = [
            'filters'=>$filters,'count'=>$offset,'links'=>$this->masterLinks(),
            'code'=>$this->supportmodel->show_limit($table,10,$offset,'DESC',$condition),
            'key'=>$customers,'customer'=>$customers,'state'=>$this->supportmodel->show('state','ASC'),
            'import_result_download'=>session()->get('warehouse_import_result_pending'),
            'detail'=>static function($id) use($map) {
                $c = $map[$id] ?? null;
                return $c ? esc($c->first.' '.$c->last).'<br><b>'.esc($c->code).'</b>' : 'NA';
            },
            'point'=>function($id) use($kind) {
                $p = $this->supportmodel->find('pickup',$id);
                if ($kind === 'bluedart') return $p ?: (object)['name'=>'','phone'=>'','address'=>'','pincode'=>''];
                return $p ? esc($p->address.', '.$p->city).'<br>ph. '.esc($p->phone) : 'NA';
            },
        ];
        return $this->screen($view,$title,$data);
    }

    private function screen(string $view, string $title, array $data = [])
    {
        $this->masterView('admin/header',['page_title'=>$title]);
        $this->masterView('admin/'.$view,$data);
        return $this->masterView('admin/footer');
    }

    private function curl_post($url,$token,$json): array
    {
        try {
            $headers = ['Content-Type'=>'application/json','Accept'=>'application/json'];
            if ($token) $headers['Authorization'] = $token;
            $response = service('curlrequest')->post($url,['headers'=>$headers,'body'=>$json,'timeout'=>25,'http_errors'=>false]);
            return json_decode($response->getBody(),true) ?: ['message'=>'Invalid API response'];
        } catch (Throwable $e) {
            return ['message'=>'API request failed','error'=>['API request failed']];
        }
    }

    
    public function add_pickup()
    {
        if (!in_array("Add Pickup", $GLOBALS['permission'])) {
            return $this->masterRedirect("admin/login/dashboard");
        }

        $this->masterView('admin/header', ['page_title' => 'Add Pickup Request']);

        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');

        // SERVICE LIST (example: Delhivery, Xpressbees etc.)
        $data['services'] = $this->supportmodel->select_rows('service', '*', 'ASC');

        $this->masterView('admin/add_pickup', $data);
        return $this->masterView('admin/footer');
    }


    public function get_vendors()
    {
        $service_id = $this->masterPost('service_id');
        $service = $this->supportmodel->search('service', [ 'id' => $service_id ]);
        $html = '<option value="">Select Vendor</option>';

        if (!empty($service)) {
            $vendor_ids = array_filter(array_map('intval', explode(',', (string) $service->vendor)));
            if (!empty($vendor_ids)) {
                $this->db->select('id, name');
                $this->db->from('vendor');
                $this->db->where_in('id', $vendor_ids);
                $vendors = $this->db->get()->getResult();
                foreach ($vendors as $v) {
                    $html .= '<option value="'.esc($v->name).'">'.esc($v->name).'</option>';
                }
            }
        }

        echo $html;
    }

    
    public function user_warehouse() {
        $login_id = $this->masterPost('login_id');
        $key = $this->supportmodel->select_rows('pickup','id,nickname,address','ASC',array('login_id'=> $login_id));
        echo '<option value=""> Select Any One</option>';
        foreach($key as $key){
            echo '<option value="'.$key->id.'">'.$key->nickname.' ('.$key->address.')</option>';
        }
    }

    
    public function insert_pickup()
    {
        if (empty($this->masterPost('login_id')) || empty($this->masterPost('service_id')) || trim((string) $this->masterPost('panel')) === '') {
            session()->setFlashdata('error', 'Select customer, service, and vendor.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect('admin/order/add_pickup');
        }

        $req = array(
            'userid'         => $this->masterPost('login_id'),
            'pickup_point'   => $this->masterPost('pickup_point'),
            'panel'          => $this->masterPost('panel'), 
            'pickup_date'    => $this->masterPost('pickup_date'),
            'pickup_time'    => $this->masterPost('pickup_time'),
            'package_count'  => $this->masterPost('package_count'),
            'weight'         => $this->masterPost('weight'),
            'service'        => $this->masterPost('service_id'),
            'vendor_source'  => 'admin_service',
            'vendor_signature' => hash_hmac(
                'sha256',
                $this->masterPost('login_id').'|'.$this->masterPost('service_id'),
                (string) config('Encryption')->key
            )
        );

        if (!ctype_digit((string)$req['userid']) || !ctype_digit((string)$req['pickup_point']) || !ctype_digit((string)$req['service']) || !ctype_digit((string)$req['package_count']) || (int)$req['package_count'] < 1 || !is_numeric($req['weight']) || (float)$req['weight'] <= 0 || !$this->supportmodel->search('pickup',['id'=>$req['pickup_point'],'login_id'=>$req['userid']])) {
            session()->setFlashdata(['error'=>'Invalid pickup details.','error_class'=>'alert-danger']);
            return $this->masterRedirect('admin/order/add_pickup');
        }
        $output = $this->createVendorPickup((object)$req);

        if (array_key_exists("status", $output) && $output['status'] == true) {
            session()->setFlashdata('error', 'Successfully Created Pickup Request.');
            session()->setFlashdata('error_class', 'alert-success');
        } else {
            $msg = isset($output['message']) ? $output['message'] : 'Something went wrong';
            session()->setFlashdata('error', $msg);
            session()->setFlashdata('error_class', 'alert-danger');
        }

        return $this->masterRedirect('admin/order/add_pickup');
    }


    
    public function show_warehouse(){
       $id = $this->masterPost('id');
        $data = $this->supportmodel->find('pickup',$id);
        if (!$data) return $this->response->setStatusCode(404)->setBody('Warehouse not found.');
        
        echo '<div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong id="show1"> PICKUP POINT DETAILS</strong></h4>
            </div>';
        echo ' <div class="modal-body"> 
                    <div class="row">                                        
                        <div class="col-md-4"><label class="control-label mb-1">Pickup Point Name</label><br>'.$data->nickname.'</div>
                        <div class="col-md-4"><label class="control-label mb-1">Contact Name</label><br>'.$data->name.'</div>
                        <div class="col-md-4"><label class="control-label mb-1">Phone Number</label><br>'.$data->phone.'</div>
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">Address</label><br>'.$data->address.'</div>
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">Pincode</label><br>'.$data->pincode.'</div>
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">City</label><br>'.$data->city.'</div> 
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">State</label><br>'.$data->state.'</div>
                     </div>                
            </div>';
        echo ' <div class="modal-footer">
            <a href="'. site_url("admin/order/edit_warehouse/{$id}").'" class="btn btn-primary">Edit</a>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>                
            </div>';
    }    

    public function warehouse_submit(){
        $post = $this->masterFields(['login_id','nickname','name','phone','pincode','city','state','address','email','type']);  
        unset($post['submit']);  
        $output = [];
        foreach (['login_id','nickname','name','phone','pincode','city','state','address','email'] as $field) {
            if (empty($post[$field]) || !is_scalar($post[$field])) return $this->response->setStatusCode(400)->setBody('Missing warehouse details.');
        }
        if (!preg_match('/^\d{10}$/D',(string)$post['phone']) || !preg_match('/^\d{6}$/D',(string)$post['pincode']) || !filter_var($post['email'],FILTER_VALIDATE_EMAIL) || !$this->supportmodel->find('registration',$post['login_id'])) return $this->response->setStatusCode(400)->setBody('Invalid warehouse details.');
        $cond = "title IN ('Delhivery Dense','Delhivery Cargo','Delhivery Lite')";
        $api = $this->supportmodel->select_rows('b2b-partner','jwt','ASC',$cond);   
        $url='https://ltl-clients-api.delhivery.com/client-warehouse/create/';
        $param = array(
            'pin_code'=> $post['pincode'],
            'city'=> $post['city'],
            'state'=> $post['state'],
            'country'=> 'India',
            'address_details'=>array(
                'address'=> $post['address'],
                'contact_person'=> $post['name'],
                'phone_number'=> $post['phone'],
            ),
            'name'=> $post['nickname'],
            'ret_address'=>array(
                'address'=> $post['address'],
                'pin'=> $post['pincode'],
            )
        );  
        $json = json_encode($param);
       
        foreach ($api as $api){
            $token = $api->jwt;
            $accesstoken = 'Bearer '.$token;
            $output = $this->curl_post($url,$accesstoken,$json);
        }
        
         ///--------------B2C--------------------//
          $apiurl = 'https://track.delhivery.com/api/backend/clientwarehouse/create/';
          $data = array(
                    'phone'=> $post['phone'],
                     'city'=> $post['city'],
                     'name'=> $post['nickname'],
                     'pin'=> $post['pincode'],
                     'address'=> $post['address'],
                     'country'=> 'India',
                     'email'=> $post['email'],
                     'registered_name'=> $post['nickname'],
                     'return_address'=> $post['address'],
                     'return_pin'=> $post['pincode'],
                     'return_city'=> $post['city'],
                     'return_state'=> $post['state'],
                     'return_country'=> 'India');  
        $data_json = json_encode($data);
        $condition = "api!='' and partner like '%DELHIVERY%'";
        $key = $this->supportmodel->select_rows('partner','api','ASC',$condition); 
        
        foreach ($key as $key){
          $k = $key->api;
          $accesstoken1 ='Token '.$k; 
           $output = $this->curl_post($apiurl,$accesstoken1,$data_json);  
        }        
        
        if(array_key_exists("success",$output) && $output['success']==true){
             
            unset($post['email']); 
            unset($post['type']); 
            return $this->response->setBody($this->supportmodel->insert('pickup',$post) ? '1' : 'Warehouse save failed.'); 
            }
        else{return $this->response->setBody('Warehouse registration failed.'); }
    }

    
    public function edit_warehouse($id){ 
        $this->masterView('admin/header',['page_title'=>'Edit Warehouse']);
        $data['data'] = $this->supportmodel->find('pickup',$id);
        if (!$data['data']) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
         $this->masterView('admin/edit_warehouse', $data);
        return $this->masterView('admin/footer');
    }

    
    public function update_warehouse($id){
        $post = $this->masterFields(['login_id','nickname','name','phone','pincode','city','state','address','email','type']);
        unset($post['submit']);
        if($this->supportmodel->update('pickup',$post,$id)){ 
            session()->setFlashdata('error','Successfully Updated.');
            session()->setFlashdata('error_class','alert-success');
            return $this->masterRedirect('admin/order/warehouse/all');  
        }
        else {
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect("admin/order/edit_warehouse/{$id}");            
        }
    }

    
    
   
    public function import_warehouse()
    {
        $redirect = 'admin/order/warehouse';
        if (!in_array('Add Warehouse', $GLOBALS['permission'])) {
            return $this->masterRedirect('admin/login/dashboard');
        }

        $setMessage = function ($message, $class = 'alert-danger') use ($redirect) {
            session()->setFlashdata('error', $message);
            session()->setFlashdata('error_class', $class);
            return $this->masterRedirect($redirect);
        };

        if (strtolower($this->request->getMethod()) !== 'post' || !$this->masterPost('importSubmit')) {
            return $this->masterRedirect($redirect);
        }

        if (!$this->masterCsvUpload()) {
            return $setMessage('Please choose a valid CSV file to import.');
        }

        $handle = fopen($this->request->getFile('file')->getTempName(), 'r');
        if (!$handle) {
            return $setMessage('Could not read the uploaded CSV file.');
        }

        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            return $setMessage('CSV file is empty.');
        }
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
        $header = array_map(function ($name) { return strtoupper(trim($name)); }, $header);
        $required = ['CUSTOMER_CODE', 'PICKUP_POINT_NAME', 'CONTACT_NAME', 'PHONE', 'PINCODE', 'CITY', 'ADDRESS', 'STATE'];
        $missing = array_diff($required, $header);
        if (!empty($missing)) {
            fclose($handle);
            return $setMessage('CSV is missing required columns: ' . esc(implode(', ', $missing)));
        }

        $csvRows = [];
        $lineNumber = 1;
        while (($values = fgetcsv($handle)) !== false) {
            $lineNumber++;
            if (count($values) !== count($header)) {
                $csvRows[] = ['_line' => $lineNumber, '_raw_values' => $values, '_error' => 'Column count does not match the header.'];
                continue;
            }
            $csvRows[] = array_merge(array_combine($header, $values), ['_line' => $lineNumber]);
        }
        fclose($handle);
        if (empty($csvRows)) {
            return $setMessage('CSV file has no warehouse rows.');
        }

        $b2bAccounts = $this->supportmodel->select_rows(
            'b2b-partner', 'title,jwt', 'ASC', "title LIKE '%Delhivery%'"
        );
        $b2bUrl = 'https://ltl-clients-api.delhivery.com/client-warehouse/create/';
        $callWarehouseApi = function ($url, $jwt, $payload) {
            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL => $url,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'Accept: application/json',
                    'Authorization: Bearer ' . $jwt
                ],
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $payload,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_SSL_VERIFYPEER => true
            ]);
            $body = curl_exec($curl);
            $curlError = curl_error($curl);
            $httpCode = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);

            return [
                'body' => $body,
                'response' => is_string($body) ? json_decode($body, true) : null,
                'curl_error' => $curlError,
                'http_code' => $httpCode
            ];
        };
        $apiErrorText = function ($result) {
            if (!empty($result['curl_error'])) {
                return 'cURL error: ' . $result['curl_error'];
            }

            $response = $result['response'];
            $details = '';
            if (is_array($response)) {
                foreach (['message', 'error', 'errors', 'detail', 'description'] as $key) {
                    if (isset($response[$key]) && $response[$key] !== '') {
                        $value = $response[$key];
                        $details = is_string($value) ? $value : json_encode($value);
                        break;
                    }
                }
                if ($details === '') {
                    $details = json_encode($response);
                }
            } elseif (is_string($result['body']) && trim($result['body']) !== '') {
                $details = trim($result['body']);
            }

            $details = preg_replace('/\\s+/', ' ', (string) $details);
            if (strlen($details) > 500) {
                $details = substr($details, 0, 500) . '...';
            }
            $httpCode = !empty($result['http_code']) ? 'HTTP ' . $result['http_code'] : 'No HTTP response';
            return $httpCode . ($details !== '' ? ': ' . $details : ': Empty or unreadable API response');
        };
        $rowResults = [];

        foreach ($csvRows as $row) {
            $line = (int) $row['_line'];
            if (isset($row['_error'])) {
                $rowResults[$line] = $row['_error'];
                continue;
            }

            $values = [];
            foreach ($required as $field) {
                $values[$field] = trim((string) $row[$field]);
            }
            $emptyFields = array_filter($required, function ($field) use ($values) { return $values[$field] === ''; });
            if (!empty($emptyFields)) {
                $rowResults[$line] = 'Missing required fields: ' . implode(', ', $emptyFields);
                continue;
            }

            $customer = $this->supportmodel->search('registration', ['code' => $values['CUSTOMER_CODE']]);
            if (!$customer) {
                $rowResults[$line] = 'Customer not found: ' . $values['CUSTOMER_CODE'];
                continue;
            }

            $registrationId = $customer->id;
            $duplicate = $this->supportmodel->search('pickup', [
                'pincode' => $values['PINCODE'],
                'login_id' => $registrationId
            ]);
            if ($duplicate) {
                $rowResults[$line] = 'Pincode already exists for this customer.';
                continue;
            }

            $b2bPayload = json_encode([
                'pin_code' => $values['PINCODE'],
                'city' => $values['CITY'],
                'state' => $values['STATE'],
                'country' => 'India',
                'address_details' => [
                    'address' => $values['ADDRESS'],
                    'contact_person' => $values['CONTACT_NAME'],
                    'phone_number' => $values['PHONE']
                ],
                'name' => $values['PICKUP_POINT_NAME'],
                'ret_address' => ['address' => $values['ADDRESS'], 'pin' => $values['PINCODE']]
            ]);

            $attempts = 0;
            $successfulApis = 0;
            $successfulApiAccounts = [];
            $apiErrors = [];
            foreach ($b2bAccounts as $account) {
                if (empty($account->jwt)) continue;
                $attempts++;
                $result = $callWarehouseApi($b2bUrl, $account->jwt, $b2bPayload);
                if (is_array($result['response']) && !empty($result['response']['success'])) {
                    $successfulApis++;
                    $successfulApiAccounts[] = trim($account->title);
                } else {
                    $apiErrors[] = trim($account->title) . ': ' . $apiErrorText($result);
                }
            }

            if ($attempts === 0) {
                $rowResults[$line] = 'No Delhivery B2B account has a JWT configured.';
                continue;
            }
            if ($successfulApis === 0) {
                $rowResults[$line] = implode(' | ', $apiErrors);
                continue;
            }

            $pickupId = $this->supportmodel->insert('pickup', [
                'login_id' => $registrationId,
                'nickname' => $values['PICKUP_POINT_NAME'],
                'name' => $values['CONTACT_NAME'],
                'phone' => $values['PHONE'],
                'address' => $values['ADDRESS'],
                'city' => $values['CITY'],
                'state' => $values['STATE'],
                'pincode' => $values['PINCODE']
            ]);
            if (!$pickupId) {
                $rowResults[$line] = 'Delhivery API succeeded, but saving the warehouse locally failed.';
            } elseif (!empty($apiErrors)) {
                $rowResults[$line] = 'SUCCESS: Warehouse saved locally; API succeeded for ' . implode(', ', $successfulApiAccounts) . '. Partial API failure: ' . implode(' | ', $apiErrors);
            } else {
                $rowResults[$line] = 'SUCCESS: Warehouse saved locally and API succeeded for ' . implode(', ', $successfulApiAccounts) . '.';
            }
        }

        $filename = 'warehouse-import-results-' . date('Ymd-His') . '.csv';
        $csvOutput = fopen('php://temp', 'w+');
        fputcsv($csvOutput, array_merge($header, ['IMPORT_RESULT']));
        foreach ($csvRows as $row) {
            if (isset($row['_raw_values'])) {
                $values = $row['_raw_values'];
            } else {
                $values = [];
                foreach ($header as $column) {
                    $values[] = $row[$column] ?? '';
                }
            }
            $values[] = $rowResults[$row['_line']] ?? 'Not processed.';
            fputcsv($csvOutput, $values);
        }
        rewind($csvOutput);
        $csvContent = stream_get_contents($csvOutput);
        fclose($csvOutput);

        $successCount = 0;
        $partialCount = 0;
        foreach ($rowResults as $resultMessage) {
            if (strpos($resultMessage, 'SUCCESS:') === 0) $successCount++;
            if (strpos($resultMessage, 'Partial API failure:') !== false) $partialCount++;
        }
        $failedCount = count($csvRows) - $successCount;
        if ($failedCount === 0 && $partialCount === 0) {
            $summaryMessage = 'SUCCESS: All ' . $successCount . ' warehouse row(s) imported successfully.';
            $summaryClass = 'alert-success';
        } else {
            $summaryMessage = 'Import result: ' . $successCount . ' successful, ' . $failedCount . ' failed or skipped, ' . $partialCount . ' partially successful.';
            $summaryClass = 'alert-warning';
        }

        $details = [];
        foreach ($csvRows as $row) {
            $line = (int) $row['_line'];
            $warehouseName = isset($row['PICKUP_POINT_NAME']) ? trim((string) $row['PICKUP_POINT_NAME']) : '';
            $label = 'CSV line ' . $line . ($warehouseName !== '' ? ' (' . $warehouseName . ')' : '');
            $details[] = esc($label) . ': ' . esc($rowResults[$line] ?? 'Not processed.');
        }
        $previousResultFile = session()->get('warehouse_import_result_path');
        if (is_string($previousResultFile) && is_file($previousResultFile)) {
            @unlink($previousResultFile);
        }
        $resultPath = tempnam(sys_get_temp_dir(), 'warehouse-import-');
        if ($resultPath === false || file_put_contents($resultPath, $csvContent) === false) {
            $summaryMessage .= ' Result CSV could not be prepared on the server.';
            $summaryClass = 'alert-danger';
        } else {
            session()->set([
                'warehouse_import_result_path' => $resultPath,
                'warehouse_import_result_filename' => $filename,
                'warehouse_import_result_pending' => true
            ]);
        }
        $message = esc($summaryMessage);
        if (!empty($details)) {
            $message .= '<br>' . implode('<br>', $details);
        }
        session()->setFlashdata('error', $message);
        session()->setFlashdata('error_class', $summaryClass);
        return $this->masterRedirect($redirect);
    }

    
      public function export_sample_warehouse(){
           
            $file_path = FCPATH . 'assets/sample-import-warehouse.csv';
            if (file_exists($file_path)) {
                return $this->masterDownload($file_path);
            } else {
                session()->setFlashdata('error', 'Some thing went wrong. Please try again.');
                session()->setFlashdata('error_class','alert-danger');
                return $this->masterRedirect('admin/order/warehouse');
            }
    }

    
   
    public function report_warehouse(){
         $condition = $this->conditionFor('warehouse', $this->filters('warehouse'));
         
        $order = $this->supportmodel->show_condition('pickup','Desc',$condition);
        $csvData[] =array("User Id","User Name","Customer Code", "Pickup Point", "Address","City", "State", "Pincode","Contact Person ", "Contact No","Status");

        foreach ($order as $order){
            $p = $this->supportmodel->find_col('registration','first,last,username,code',$order->login_id);
            $csvData[]=array($p->username,$p->first.' '.$p->last, str_replace(',', ' ',$p->code), str_replace(',', ' ',$order->nickname), str_replace(',', ' ',$order->address), str_replace(',', ' ',$order->city), $order->state,$order->pincode, $order->name, $order->phone,$order->status);
        }
       $stream = fopen('php://temp','w+');
        foreach ($csvData as $row) fputcsv($stream,$row);
        return $this->masterCsvResponse($stream,'warehouse.csv');       
   }

    
    public function show_pickup(){
       $id = $this->masterPost('id');
        $data = $this->supportmodel->find_col('order_waybills','id,lrnum,login_id,status,pickup,qty,date',$id);
        if (!$data) return $this->response->setStatusCode(404)->setBody('Pickup not found.');
        $pick = $this->supportmodel->find('pickup',$data->pickup);
        if (!$pick) return $this->response->setStatusCode(404)->setBody('Warehouse not found.');
          $se = '<option value="Open">Open</option> <option value="Not_Picked">Not_Picked</option> <option value="Picked">Picked</option> ';
        echo '<div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong id="show1"> Pickup Request Details</strong></h4>
            </div>';
        echo ' <div class="modal-body"> 
                    <div class="row"> 
                        <div class="col-md-4"><label class="control-label mb-1">LR No</label><br>'.$data->lrnum.'</div>
                        <div class="col-md-4"><label class="control-label mb-1">Pickup Date </label><br>'.date('d M, Y', strtotime($data->date)).'</div>
                        <div class="col-md-4"><label class="control-label mb-1">Package Count</label><br>'.$data->qty.'</div>
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">Pickup Point Name</label><br>'.$pick->nickname.'</div>
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">Contact Name</label><br>'.$pick->name.'</div>
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">Phone Number</label><br>'.$pick->phone.'</div>
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">Address</label><br>'.$pick->address.'</div>
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">Pincode</label><br>'.$pick->pincode.'</div>
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">City</label><br>'.$pick->city.'</div> 
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">State</label><br>'.$pick->state.'</div>'; 
                       
        
                 echo   '<div class="col-md-6">                          
                         <label class=" mt-20">Status</label>
                          <select class="form-control form-white" name="status" id="status" onclick="check_pick()"  required="required">'.$se.'</select>
                         </div>
                        <div class="col-md-6" id="reason" style="display:none">                          
                         <label class=" mt-20">Reason</label>
                           <input type="text" name="detail" id="detail" placeholder="Enter the reason of not picked" class="form-control form-white">
                           <span class="red" id="rerror"></span>
                         </div> 
                       <div class="col-md-6" id="show_info">  
                       <div id="addmore" style="display:none">  
                             <label class=" mt-20">Docket Nos</label>
                               <div id="pay-invoice">
                                 <div class="row" id="row0"> 
                                   <div class="col-lg-6"> <input type="text" name="lr" id="lr"  class="form-control form-white" onkeyup="checkInput(this)"></div>
                                 </div> 
                             </div> <span class="red" id="lerror"></span>
                         </div>
                        </div> 
                         
                    </div>                
            </div>';
                 $button ='<input type="button" onclick="submit('.$data->id.')" value="Submit" id="update" class="btn btn-primary">';
       
        echo '<div class="modal-footer col-md-12 mt-4">'.$button.' 
                <input type="button" onclick="lr('.$pick->id.')" value="Mark Picked UP" id="add" class="btn btn-primary" style="opacity:0">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>';
    }

    public function submit(){
        $status = $this->masterPost('status');
        if (!in_array($status,['Open','Picked','Not_Picked'],true)) return $this->response->setStatusCode(400)->setBody('Invalid status.');
        if($status!='Open'){
            if($status=='Picked'){ $post['remark']= $post['awb_status']  = $this->masterPost('status'); 
                if(!empty($this->masterPost('lr'))){ $post['lrnum']  = $this->masterPost('lr'); }
            }
            else {$post['remark'] = $this->masterPost('status').'-'.$this->masterPost('detail');}
            $post['statusDate'] = $post['pickupDate'] = date('d-m-Y');
            $id = $this->masterPost('id');
       $this->supportmodel->update('order_waybills',$post,$id);
       }
      echo 'Successfully Updated.';
    }

    public function penalty() {
        $this->masterView('admin/header',['page_title'=>'PUR Penalty']);
        $this->masterView('admin/pur_penalty');
        return $this->masterView('admin/footer');
    }

    public function report_pickup()
    {
        $condition = $this->conditionFor('pickup',$this->filters('pickup'));
        $stream = fopen('php://temp','w+');
        fputcsv($stream,['User Name','User ID','Request Date','Request ID','Pickup Point','Pickup Address','Contact No','Pickup Date','Pickup Time','Package','Center','Panel']);
        foreach ($this->supportmodel->show_condition('pickup_request','DESC',$condition) as $r) {
            $c = $this->supportmodel->find('registration',$r->login_id);
            $p = $this->supportmodel->find('pickup',$r->pickup_point);
            fputcsv($stream,[trim(($c->first??'').' '.($c->last??'')),$c->username??'',$r->date,$r->pickup_id,$r->pickup_location,$p->address??'',$p->phone??'',$r->pickup_date,$r->pickup_time,$r->package_count,$r->incoming_center_name,$r->panel]);
        }
        return $this->masterCsvResponse($stream,'pickup.csv');
    }

    public function download_warehouse_import_result()
    {
        $path = session()->get('warehouse_import_result_path');
        if (!is_string($path) || !is_file($path)) return $this->masterRedirect('admin/order/warehouse');
        $content = file_get_contents($path);
        $name = basename(session()->get('warehouse_import_result_filename') ?: 'warehouse-import-results.csv');
        unlink($path);
        session()->remove(['warehouse_import_result_path','warehouse_import_result_filename','warehouse_import_result_pending']);
        return $this->response->download($name,$content);
    }

    public function import_penalty()
    {
        $file = $this->masterCsvUpload();
        if (!$file) {
            session()->setFlashdata(['error'=>'Invalid CSV file.','error_class'=>'alert-danger']);
            return $this->masterRedirect('admin/activity/penalty');
        }
        $handle = fopen($file->getTempName(),'r');
        fgetcsv($handle);
        $total = $inserted = 0;
        while (($row = fgetcsv($handle)) !== false) {
            if ($row === [null]) continue;
            $total++;
            if (count($row)<3) continue;
            $user = $this->supportmodel->search_col('registration','id',['username'=>trim($row[0])]);
            if (!$user) continue;
            if ($this->supportmodel->insert('wallet',['login_id'=>$user->id,'reason'=>$row[1],'transaction'=>$row[2],'date'=>date('Y-m-d H:i:s'),'status'=>'Confirm','amount'=>-50,'add_by'=>session()->get('admin_user')->userName])) $inserted++;
        }
        fclose($handle);
        session()->setFlashdata(['error'=>"Imported $inserted of $total penalties.",'error_class'=>$inserted===$total?'alert-success':'alert-warning']);
        return $this->masterRedirect('admin/activity/penalty');
    }

public function createForBookedOrder(array $request): array
    {
        return $this->createVendorPickup((object)$request);
    }

    private function createVendorPickup(object $response): array {
            
                if(!empty($response->userid) && !empty($response->pickup_point) && !empty($response->panel) && !empty($response->package_count) && !empty($response->pickup_date) && !empty($response->service) && !empty($response->pickup_time) && isset($response->weight) && is_numeric($response->weight) && (float)$response->weight > 0){
                    
                    
                    $skip_panels = ['critical log', 'xpressbees'];

                    $panel = strtolower(trim($response->panel));

                    if(in_array($panel, $skip_panels)){
                        return [
                            'status' => FALSE,
                            'message' => 'No need to generate pickup request for this panel'
                        ];
                    }

                     $isAdminPickup = true; $isAutoPickup = false;

                    // Automatic booking pickups use the shipment vendor directly.
                    // Admin pickup uses any vendor assigned to the service. The client
                    // pickup form uses its configured pickup_request_vendor_id when set.
                    if (!is_numeric($response->panel) && !$isAutoPickup) {
                        $serviceId = (int) $response->service;
                        $customerId = (int) $response->userid;
                        $serviceRow = $this->supportmodel->search_col('service', 'id,vendor', ['id' => $serviceId]);
                        $charge = null;
                        if ($serviceRow && !$isAdminPickup) {
                            $this->db->from('customer_service_charge');
                            $this->db->where('service_id', $serviceId);
                            $this->db->where('status', 1);
                            $this->db->where("FIND_IN_SET(".$customerId.", customer_id) !=", 0);
                            $this->db->order_by('id', 'DESC');
                            $charge = $this->db->get()->getRow();
                        }

                        $allowedVendorIds = [];
                        if ($isAdminPickup) {
                            if (!empty($serviceRow->vendor)) {
                                $allowedVendorIds = array_filter(array_map('intval', explode(',', $serviceRow->vendor)));
                            }
                        } elseif (!empty($charge->pickup_request_vendor_id) && !empty($serviceRow->vendor)) {
                            $configuredPickupVendorId = (int) $charge->pickup_request_vendor_id;
                            $serviceVendorIds = array_filter(array_map('intval', explode(',', $serviceRow->vendor)));
                            if (in_array($configuredPickupVendorId, $serviceVendorIds, true)) {
                                $allowedVendorIds[] = $configuredPickupVendorId;
                            }
                        }
                        $allowedVendorNames = [];
                        if (!empty($allowedVendorIds)) {
                            $this->db->select('name');
                            $this->db->from('vendor');
                            $this->db->where_in('id', $allowedVendorIds);
                            $allowedVendorNames = $this->db->get()->getResult();
                        }
                        $isAllowed = false;
                        foreach ($allowedVendorNames as $allowedVendor) {
                            if (strcasecmp(trim($allowedVendor->name), trim($response->panel)) === 0) {
                                $isAllowed = true;
                                break;
                            }
                        }
                        if (!$isAllowed) {
                            return [
                                'status' => FALSE,
                                'message' => 'Select the configured Pickup Request Vendor for this service.'
                            ];
                        }
                    }
              
                    $post = [
                        'login_id' => $response->userid,
                        'pickup_point' => $response->pickup_point,
                        'panel' => $response->panel,
                        'package_count' => $response->package_count,
                        'pickup_date' => $response->pickup_date, 
                        'pickup_time' => $response->pickup_time,
                        'date' => date('Y-m-d H:i:s'),
                    ];
                    if (Database::connect()->fieldExists('weight', 'pickup_request')) {
                        $post['weight'] = (float) $response->weight;
                    }
                      //echo '<pre>';print_r($post); die();
                    $panel = strtolower(trim($post['panel']));
              
                    $point = $response->pickup_point;
                    $dateime = date('YmdHi');
                    $picktime = date('Ymd', strtotime($post['pickup_date'])) . date('Hi', strtotime($post['pickup_time']));
            
                    $b2c = $this->supportmodel->getRows('b2c_waybills',[
                        'login_id'=> $response->userid,
                        'status'=>'Manifested',
                        'ship_with'=>$post['panel']
                    ]);
            
                    if(is_numeric($post['panel']) && $b2c==0){
                        return ['status'=>FALSE,'message'=>'First Manifest order to generate pickup request.'];}
                    else if($picktime > $dateime){
            
                        $pickupData = $this->supportmodel->search_col('pickup','*',['id'=>$point,'login_id'=>$response->userid]);
            
                        if(empty($pickupData)){
                            return [
                                'status'=>FALSE,
                                'message'=>'Invalid Pickup Point'
                            ];
                        }
            
                        $post['pickup_location'] = $pickupData->nickname;
            
                        if(is_numeric($post['panel'])){
                            
                            $data = [
                                'pickup_time'=> $post['pickup_time'],
                                'pickup_date'=> $post['pickup_date'],
                                'pickup_location'=> trim($post['pickup_location']),
                                'expected_package_count'=> $post['package_count']
                            ];
            
                            $create_url = 'https://track.delhivery.com/fm/request/new/';
                            $key = $this->supportmodel->find_col('partner','api',$post['panel'])->api ?? '';
                            if (!$key) return ['status'=>false,'message'=>'Vendor configuration missing.']; $accesstoken = 'Token '.$key;
            
                            $output = $this->curl_post($create_url, $accesstoken, json_encode($data));
                        }
                        // else if(in_array($panel, ['bluedart air','bluedart surface'])){
                           else if(strpos(strtolower($post['panel']), 'bluedart') !== false){
            
                            $ProductCode = ($panel == 'bluedart surface') ? 'E' : 'A';
                            
                            if($ProductCode == 'E'){
                                $chk_panel = 'Bluedart Surface';
                            }else{
                                $chk_panel = 'Bluedart Air';
                            }
                            
                            $jwtRow = $this->supportmodel->search_col('b2b-partner','*',['title'=>$chk_panel]);
            
                            if(empty($jwtRow)){
                                return [
                                    'status'=>FALSE,
                                    'message'=>'BlueDart config missing'
                                ];
                            }
            
                            $jwt = $jwtRow->jwt;
                            $api = $jwtRow;
            
                            $payload = [
                                "request" => [
                                    "AWBNo" => [""],
                                    "AreaCode" => "BOM",
                                    "CISDDN" => false,
                                    "ContactPersonName" => $pickupData->name,
                                    "CustomerAddress1" => $pickupData->address,
                                    "CustomerCode" => "438185",
                                    "CustomerName" => $pickupData->name,
                                    "CustomerPincode" => $pickupData->pincode,
                                    "CustomerTelephoneNumber" => $pickupData->phone,
                                    "DoxNDox" => "N",
                                    "EmailID" => "",
                                    "IsForcePickup" => false,
                                    "IsReversePickup" => false,
                                    "MobileTelNo" => $pickupData->phone,
                                    "NumberofPieces" => $post['package_count'],
                                    "OfficeCloseTime" => "1800",
                                    "PackType" => "",
                                    "ProductCode" => $ProductCode,
                                    "ReferenceNo" => $pickupData->nickname,
                                    "Remarks" => "",
                                    "RouteCode" => "",
                                    "ShipmentPickupDate" => "/Date(" . (strtotime($post['pickup_date']) * 1000) . ")/",
                                    "ShipmentPickupTime" => date('Hi', strtotime($post['pickup_time'])),
                                    "SubProducts" => ["E-Tailing"],
                                    "VolumeWeight" => 0.5,
                                    "WeightofShipment" => 0.5,
                                    "isToPayShipper" => true
                                ],
                                "profile" => [
                                    "Api_type" => "S",
                                    "LicenceKey" => $api->apikey,
                                    "LoginID" => $api->username
                                ]
                            ];
                            
            
                            $ch = curl_init("https://apigateway.bluedart.com/in/transportation/pickup/v1/RegisterPickup");
            
                            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); curl_setopt($ch, CURLOPT_TIMEOUT, 25);
                            curl_setopt($ch, CURLOPT_POST, true);
                            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            
                            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                                "Content-Type: application/json",
                                "accept: application/json",
                                "JWTToken: ".$jwt
                            ]);
            
                            $responseCurl = curl_exec($ch);
            
                            if(curl_errno($ch)){
                                return [
                                    'status' => FALSE,
                                    'message' => 'Curl Error: '.curl_error($ch)
                                ];
                            }
            
                            $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                            curl_close($ch);
            
                            $bd_response = json_decode($responseCurl, true);
            
                            if($httpcode != 200){

                                $errorCode = $bd_response['error-response'][0]['StatusInformation'] ?? 'Something went wrong';
                            
                                if($errorCode == 'InvalidAreaScNotInRegion'){
                                    $errorCode = 'Pickup location is not serviceable for selected BlueDart service.';
                                }
                            
                                return [
                                    'status' => FALSE,
                                    'message' => $errorCode
                                ];
                            }
            
                            if(
                                isset($bd_response['RegisterPickupResult']['IsError']) &&
                                $bd_response['RegisterPickupResult']['IsError'] == false &&
                                $bd_response['RegisterPickupResult']['Status'][0]['StatusCode'] == 'InsertSuccess'
                            ){
                                //  log_message('error', 'BlueDart pickup success response: '.(string) $responseCurl);
                                $output = [
                                    'pickup_id' => $bd_response['RegisterPickupResult']['TokenNumber'],
                                    'data' => ['message' => 'Pickup Created (BlueDart)']
                                ];
                            } else {
                                $output = [
                                    'data' => [
                                        'message' => $bd_response['RegisterPickupResult']['Status'][0]['StatusInformation'] ?? 'BlueDart Error'
                                    ]
                                ];
                            }
                        }
                        else {
            
                            $data = [
                                'start_time'=> $post['pickup_time'].":00",
                                'pickup_date'=> $post['pickup_date'],
                                'client_warehouse'=> trim($post['pickup_location']),
                                'expected_package_count'=> $post['package_count']
                            ];
            
                            $key = $this->supportmodel->search_col('b2b-partner','jwt',['title'=>$post['panel']])->jwt ?? '';
                            $create_url = 'https://ltl-clients-api.delhivery.com/pickup_requests/';
                            if (!$key) return ['status'=>false,'message'=>'Vendor configuration missing.']; $accesstoken = 'Bearer '.$key;
            
                            $output1 = $this->curl_post($create_url, $accesstoken, json_encode($data));
            
                            if(!empty($output1['success'])){
                                $output = $output1['data'];
                            } else {
                                $output['data']['message'] = $output1['error']['message'] ?? $output1['message'] ?? 'Vendor pickup failed.';
                            }
                        }
            
                        if(array_key_exists("pickup_id",$output)){
                            $post['pickup_id'] = $output['pickup_id'];
                            $post['incoming_center_name'] = $output['incoming_center_name'] ?? '';
                            $post['service_id'] = $response->service;
            
                            if (!$this->supportmodel->insert('pickup_request',$post)) return ['status'=>false,'message'=>'Vendor pickup created but local save failed. Check vendor before retrying.'];
                            // $this->send_pickup_mail($response->userid,$response->pickup_point,$response->panel,$response->package_count,$response->pickup_date,$response->pickup_time,$response->service, $post['pickup_id']);
                             if (!$this->send_pickup_mail($response->userid,$response->pickup_point,$response->panel,$response->package_count,$response->pickup_date,$response->pickup_time,$response->service, $post['pickup_id'], $response->weight ?? null)) {
                                log_message('error', 'Pickup notification email failed for pickup '.$post['pickup_id']);
                            }
            
                            return [
                                'status'=>TRUE,
                                'message'=>'Successfully Add Pickup Request'
                            ];}
                        else {
                            $msg = $output['data']['message'] ?? 'Failed, Try Later!';
                            return ['status'=>FALSE,'message'=>$msg];}
                    }
                    else {
                        return ['status'=>FALSE,'message'=>'Pickup time should be higher than current time'];}
                }
                else {
                     $field = '';
                    if(empty($response->userid)) $field='UserID';
                    else if(empty($response->pickup_point)) $field='Pickup Point Name';
                    else if(empty($response->panel)) $field='Panel';
                    else if(empty($response->package_count)) $field='Package_count';
                    else if(!isset($response->weight) || !is_numeric($response->weight) || (float)$response->weight <= 0) $field='Valid Weight';
                    else if(empty($response->pickup_date)) $field='Pickup_date';
                    else if(empty($response->pickup_time)) $field='Pickup_time';
            
                    return ['status'=>FALSE,'message'=>$field." is Mandatory."];}
            }
            

private function renderPickupMail($user_id,$pickup_point,$panel,$package_count,$pickup_date,$pickup_time,$service_id,$pickup_id,$weight = null)
{
    
    $pickway = $this->supportmodel->find_col('pickup', 'name,address,pincode,city,state,phone', $pickup_point);
    // Customer Details
    $cus_details = $this->supportmodel->find_col('registration', 'email,company', $user_id);
     // service Details
     $ser_details = $this->supportmodel->find_col('service', 'name,mode', $service_id);
    if (!$pickway || !$cus_details || !$ser_details || empty($cus_details->email)) {
        log_message('error', 'Pickup notification: pickup, customer, service or recipient details are missing.');
        return false;
    }
    // Company Name
    $company_name = 'NA';
    if (!empty($cus_details->company) && ctype_digit((string) $cus_details->company)) {
        $company = $this->supportmodel->find_col(
            'company',
            'name',
            $cus_details->company
        );
        if (!empty($company)) {
            $company_name = $company->name;
        }
    }
    if ($company_name === 'NA' && !empty($cus_details->company)) {
        $company_name = (string) $cus_details->company;
    }

    // Email Table Message
    $message = '
        <p>
            Dear Sir/Madam,
        </p>
        <p>
            Kindly arrange a Pick up for the below details urgently.
            Please make sure the pickups are done as per the confirmed scheduled date,
            also request you to share the AWB details for the same.
        </p>
        <p>
            In case of any query, you may please write back to us or alternatively can
            contact our customer support team.
        </p>
        <br>
        <p>Pick-up Token# '.esc((string) $pickup_id).'</p><table align="right" border="1" cellspacing="0" cellpadding="2" width="405" style="width:405px; max-width:100%; border-collapse:collapse; font-family:Arial; font-size:10px;">
            <tr>
                <td colspan="4" style="background:#f2f2f2;">
                    PICK UP REQUEST:-
                </td>
            </tr>
            <tr>
                <td colspan="2">CONSIGNOR</td>
                <td colspan="2">CONSIGNEE</td>
            </tr>
            <tr>
                <td>PERSON NAME</td>
                <td>'.esc((string) $pickway->name).'</td>
                <td>PERSON NAME</td>
                <td></td>
            </tr>
            <tr>
                <td>COMPANY NAME</td>
                <td>'.esc((string) $company_name).'</td>
                <td>COMPANY NAME</td>
                <td></td>
            </tr>
            <tr>
                <td>ADDRESS 1</td>
                <td>'.esc((string) $pickway->address).'</td>
                <td>ADDRESS 1</td>
                <td></td>
            </tr><tr><td>ADDRESS 2</td><td></td><td>ADDRESS 2</td><td></td></tr><tr><td>ADDRESS 3</td><td></td><td>ADDRESS 3</td><td></td></tr>
            <tr>
                <td>ZIP / PIN CODE</td>
                <td>'.esc((string) $pickway->pincode).'</td>
                <td>ZIP / PIN CODE</td>
                <td></td>
            </tr>
            <tr>
                <td>CITY</td>
                <td>'.esc((string) $pickway->city).'</td>
                <td>CITY</td>
                <td></td>
            </tr>
            <tr>
                <td>STATE</td>
                <td>'.esc((string) $pickway->state).'</td>
                <td>STATE</td>
                <td></td>
            </tr><tr><td>COUNTRY</td><td></td><td>COUNTRY</td><td></td></tr>
            <tr>
                <td>PHONE NUMBER</td>
                <td>'.esc((string) $pickway->phone).'</td>
                <td>PHONE NUMBER</td>
                <td></td>
            </tr>
            <tr>
                <td>EMAIL ADDRESS</td>
                <td>'.esc((string) $cus_details->email).'</td>
                <td>EMAIL ADDRESS</td>
                <td></td>
            </tr>
            <tr>
                <td>PICK UP DATE</td>
                <td>'.date('d/m/Y', strtotime($pickup_date)).'</td>
                <td>BOOKING NUMBER</td>
                <td></td>
            </tr>
            <tr>
                <td>NO OF BOXES</td>
                <td>'.esc((string) $package_count).'</td>
                <td>SERVICE TYPE</td>
                <td>'.esc((string) $ser_details->name).'</td>
            </tr>
            <tr>
                <td>MODE</td>
                <td>'.esc((string) $ser_details->mode).'</td>
                <td>REFERENCE #</td>
                <td>'.esc((string) $pickup_id).'</td>
            </tr><tr><td>COMODITY</td><td></td><td>SPECIAL INSTRUCTION</td><td></td></tr>
            <tr>
                <td>PICK UP TIME</td>
                <td>'.date('h:i A', strtotime($pickup_time)).'</td>
                <td>E WAY BILL NUMBER</td>
                <td></td>
            </tr>
        <tr><td>WEIGHT</td><td>'.($weight !== null ? esc((string) $weight).' KG' : '').'</td><td>PROJECT NAME</td><td></td></tr>
        <tr><td colspan="4">SPECIAL HANDLING:-</td></tr>
        </table>
        <div style="clear:both;"></div>
        <p style="padding-top:28px; font-family:Arial; font-size:10px;">Note: Please ensure the shipment is picked up by the scheduled pick up date &amp; time along with the Shipment invoice and Eway bill documents.</p>
                            ';
    return $message;
    }

    private function send_pickup_mail($user_id,$pickup_point,$panel,$package_count,$pickup_date,$pickup_time,$service_id,$pickup_id,$weight=null,$recipient=null): bool
    {
        $html = $this->renderPickupMail($user_id,$pickup_point,$panel,$package_count,$pickup_date,$pickup_time,$service_id,$pickup_id,$weight);
        $recipient = $recipient ?: ($this->supportmodel->find_col('registration','email',$user_id)->email ?? '');
        $config = config('Email');
        if (!$html || !filter_var($recipient,FILTER_VALIDATE_EMAIL) || !filter_var($config->fromEmail,FILTER_VALIDATE_EMAIL)) return false;
        try {
            $email = service('email');
            $email->clear(true);
            return $email->setFrom($config->fromEmail,$config->fromName)->setTo($recipient)->setSubject('Pickup Request Mail')->setMailType('html')->setMessage($html)->send();
        } catch (Throwable $e) {
            log_message('error','Pickup mail transport failed.');
            return false;
        }
    }

    public function branch_pickup_mail_preview($id)
    {
        $p = $this->supportmodel->find('pickup_request',$id);
        if (!$p) return $this->response->setStatusCode(404)->setBody('Pickup not found.');
        $html = $this->renderPickupMail($p->login_id,$p->pickup_point,$p->panel,$p->package_count,$p->pickup_date,$p->pickup_time,$p->service_id,$p->pickup_id,$p->weight??null);
        return $this->response->setHeader('Cache-Control','no-store')->setBody($html ?: 'Pickup details missing.');
    }

    public function send_branch_pickup_mail()
    {
        $p = $this->supportmodel->find('pickup_request',(int)$this->masterPost('pickup_request_id'));
        $email = $this->masterPost('branch_email');
        $sent = $p && filter_var($email,FILTER_VALIDATE_EMAIL) && $this->send_pickup_mail($p->login_id,$p->pickup_point,$p->panel,$p->package_count,$p->pickup_date,$p->pickup_time,$p->service_id,$p->pickup_id,$p->weight??null,$email);
        $message = $sent ? 'Pickup information sent to branch email.' : 'Mail could not be sent. Check pickup details, email address and SMTP settings.';
        return $this->response->setJSON(['sent'=>$sent,'message'=>$message,'csrf_name'=>csrf_token(),'csrf_hash'=>csrf_hash()]);
    }

    public function warehouse_state()
    {
        $pin = $this->masterPost('pincode');
        $row = is_string($pin) && preg_match('/^\d{6}$/D',$pin) ? $this->supportmodel->search_col('pincodes','city,state',['pincode'=>$pin]) : null;
        return $this->response->setJSON(['city'=>$row->city??'','state'=>$row->state??'']);
    }
}