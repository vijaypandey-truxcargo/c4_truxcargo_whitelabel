<?php include("Secure.php");
class Shipment extends Secure{
    function __construct() {  parent::__construct(); }

    private $dtdc_settings;
    private $dtdc_availability = [];

    private function load_dtdc_settings()
    {
        $this->config->load('dtdc');
        $this->dtdc_settings = $this->config->item('dtdc');
    }

    protected static function dtdc_service_type($mode)
    {
        $mode = strtoupper(trim((string)$mode));
        if ($mode === 'AIR') return 'PRIORITY';
        if ($mode === 'ROAD' || $mode === 'SURFACE') return 'GROUND EXPRESS';
        throw new RuntimeException('Unsupported DTDC service mode.');
    }

    protected function dtdc_request($url, array $body, array $headers = [])
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST=>true, CURLOPT_POSTFIELDS=>json_encode($body, JSON_THROW_ON_ERROR),
            CURLOPT_HTTPHEADER=>array_merge(['Content-Type: application/json', 'Accept: application/json'], $headers),
            CURLOPT_RETURNTRANSFER=>true, CURLOPT_CONNECTTIMEOUT=>10,
            CURLOPT_TIMEOUT=>(int)$this->dtdc_settings['timeout'],
            CURLOPT_SSL_VERIFYPEER=>true, CURLOPT_SSL_VERIFYHOST=>2
        ]);
        $raw = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $failed = $raw === false;
        $curlError = curl_error($ch);
        $curlNumber = curl_errno($ch);
        curl_close($ch);
        if ($failed) {
            $isServiceability = $url === $this->dtdc_settings['serviceability_url'];
            log_message('error', 'DTDC '.($isServiceability ? 'serviceability' : 'booking').' cURL '.$curlNumber.': '.$curlError);
            throw new RuntimeException($isServiceability
                ? 'DTDC pincode serviceability check failed. Please try again shortly.'
                : 'DTDC booking response could not be received. Check the booking status before retrying.');
        }
        $data = json_decode($raw, true);
        if ($status < 200 || $status >= 300 || !is_array($data)) {
            throw new RuntimeException('DTDC request failed (HTTP '.$status.'). Check credentials or contact support.');
        }
        return $data;
    }

    protected static function dtdc_validate_serviceability(array $data, $origin, $destination, $type, $cod)
    {
        $zip = $data['ZIPCODE_RESP'][0] ?? [];
        if (strtoupper(trim($zip['MESSAGE'] ?? '')) !== 'SUCCESS' || ($zip['SERVFLAG'] ?? '') !== 'Y') {
            throw new RuntimeException('DTDC: '.($zip['MESSAGE'] ?? 'Route is not serviceable.'));
        }
        if ((string)($zip['ORGPIN'] ?? '') !== (string)$origin || (string)($zip['DESTPIN'] ?? '') !== (string)$destination) {
            throw new RuntimeException('DTDC returned a different pincode route.');
        }
        $flags = $data['SERV_LIST'][0] ?? [];
        if (strtoupper($flags['b2B_SERVICEABLE'] ?? '') !== 'YES') throw new RuntimeException('DTDC B2B is not available on this route.');
        if ($cod && strtoupper($flags['b2B_COD_Serviceable'] ?? '') !== 'YES') throw new RuntimeException('DTDC B2B COD is not available on this route.');
        foreach (($data['SERV_LIST_DTLS'] ?? []) as $service) {
            $name = str_replace('_', ' ', strtoupper(trim($service['NAME'] ?? '')));
            if ($name === $type) return ['service_type_id'=>$type, 'code'=>$service['CODE'] ?? '', 'tat'=>$service['TAT'] ?? null];
        }
        throw new RuntimeException('DTDC '.$type.' is not available on this route.');
    }

    protected function dtdc_serviceability($origin, $destination, $mode, $cod = false)
    {
        foreach ([$origin, $destination] as $pin) {
            if (!preg_match('/^[0-9]{6}$/D', (string)$pin)) throw new RuntimeException('DTDC requires valid six-digit pincodes.');
        }
        $key = $origin.':'.$destination;
        if (!isset($this->dtdc_availability[$key])) {
            $this->dtdc_availability[$key] = $this->dtdc_request($this->dtdc_settings['serviceability_url'], ['orgPincode'=>(string)$origin, 'desPincode'=>(string)$destination]);
        }
        return self::dtdc_validate_serviceability($this->dtdc_availability[$key], $origin, $destination, self::dtdc_service_type($mode), $cod);
    }

    protected static function dtdc_freight(array $rate, $weight, $surface)
    {
        if (!is_numeric($weight) || $weight <= 0) throw new RuntimeException('DTDC shipment weight must be positive.');
        if ($surface || $weight > 5) return round($weight * (float)$rate['above_5kg'], 2);
        if ($weight <= .25) return (float)$rate['rate_250gm'];
        return round((float)$rate['rate_500gm'] + max(0, ceil(($weight - .5) / .5)) * (float)$rate['additional_500gm'], 2);
    }

    protected function dtdc_quote($originCity, $destination, $mode, $weight)
    {
        $mapping = $this->db->get_where('dtdc_pincode', ['origin_city'=>strtoupper(trim($originCity)), 'pincode'=>(string)$destination])->row();
        if (!$mapping) throw new RuntimeException('DTDC origin-city/destination-pincode zone mapping is missing.');
        $surface = self::dtdc_service_type($mode) === 'GROUND EXPRESS';
        $rate = $this->db->get_where('dtdc_rate_card', ['service'=>$surface ? 'SFC' : 'DOX/Parcel', 'zone'=>$mapping->zone])->row_array();
        if (!$rate) throw new RuntimeException('DTDC purchase rate is missing for '.$mapping->zone.'.');
        // Vendor minimum weight is applied by the caller before calculating freight.
        $freight = self::dtdc_freight($rate, $weight, $surface);
        return ['freight'=>$freight, 'fuel_percent'=>(float)$rate['fuel_percent'], 'gst_percent'=>(float)$rate['gst_percent'], 'weight'=>$weight, 'zone'=>$mapping->zone];
    }

    protected static function dtdc_payload(array $input, $pickup, $product, $mode)
    {
        $type = self::dtdc_service_type($mode);
        $weight = 0;
        $pieces = [];
        $groups = (array)($input['count'] ?? []);
        $declared = array_sum(array_map('floatval', (array)($input['n_value'] ?? [])));
        $total = array_sum(array_map('intval', $groups));
        if ($total < 1 || $total > 1000 || $declared <= 0) throw new RuntimeException('DTDC requires valid box count and declared value.');
        foreach ($groups as $i=>$quantity) {
            if (!ctype_digit((string)$quantity) || $quantity < 1) throw new RuntimeException('Invalid DTDC box count.');
            $aw = $input['weight_slab'][$i] ?? null;
            $dimensions = [];
            foreach (['length','width','height'] as $field) {
                $value = $input[$field][$i] ?? null;
                if (!is_numeric($value) || $value <= 0) throw new RuntimeException('DTDC requires positive dimensions for every box group.');
                $dimensions[$field] = (string)$value;
            }
            if (!is_numeric($aw) || $aw <= 0) throw new RuntimeException('DTDC requires positive actual weight.');
            $weight += (float)$aw;
            for ($n=0; $n<(int)$quantity; $n++) {
                $pieces[] = array_merge($dimensions, ['description'=>$product->product_name, 'declared_value'=>(string)round($declared/$total, 2), 'weight'=>(string)((float)$aw/(int)$quantity)]);
            }
        }
        $payment = strtoupper($input['mode'] ?? '');
        if (in_array($payment, ['TO-PAY','FRANCHISE-TOPAY'], true)) throw new RuntimeException('DTDC To-Pay mapping is not configured. Select Prepaid or COD.');
        $cod = in_array($payment, ['COD'], true);
        if ($cod && (!is_numeric($input['amount'] ?? null) || $input['amount'] <= 0)) throw new RuntimeException('Enter a valid DTDC COD amount.');
        $origin = ['name'=>$pickup->name,'phone'=>$pickup->phone,'address_line_1'=>$pickup->address,'address_line_2'=>'','pincode'=>(string)$pickup->pincode,'city'=>$pickup->city,'state'=>$pickup->state];
        $destination = ['name'=>$input['name'] ?? '', 'phone'=>$input['phone'] ?? '', 'address_line_1'=>$input['address'] ?? '', 'address_line_2'=>'', 'pincode'=>(string)($input['pincode2'] ?? ''), 'city'=>$input['city'] ?? '', 'state'=>$input['state'] ?? ''];
        foreach ([$origin,$destination] as $address) {
            foreach (['name','phone','address_line_1','pincode','city','state'] as $field) {
                if (trim((string)$address[$field]) === '') throw new RuntimeException('DTDC requires complete pickup and delivery addresses.');
            }
        }
        $reference = trim((string)($input['order_id'] ?? ''));
        if ($reference === '' || strlen($reference)>255) throw new RuntimeException('Enter a valid DTDC order reference.');
        return [
            'service_type_id'=>$type, 'load_type'=>'NON-DOCUMENT', 'consignment_type'=>'Forward',
            'description'=>$product->product_name, 'commodity_id'=>(string)$product->commodity_id,
            'dimension_unit'=>'CM', 'length'=>$pieces[0]['length'], 'width'=>$pieces[0]['width'], 'height'=>$pieces[0]['height'],
            'weight_unit'=>'KG', 'weight'=>(string)$weight, 'declared_value'=>(string)$declared, 'num_pieces'=>(string)$total,
            'origin_details'=>$origin, 'destination_details'=>$destination,
            'customer_reference_number'=>$reference, 'cod_collection_mode'=>$cod ? 'CASH' : '', 'cod_amount'=>$cod ? (string)$input['amount'] : '0',
            'is_risk_surcharge_applicable'=>($input['insurance'] ?? '') === 'Yes',
            'invoice_number'=>(string)($input['inv'][0] ?? ''),
            'eway_bill'=>(string)($input['ewaybill'][0] ?? ''),
            'reference_number'=>($input['ltype'] ?? '') === 'Manual' ? trim((string)($input['lr'] ?? '')) : '',
            'pieces_detail'=>$pieces
        ];
    }

    protected static function dtdc_parse_booking(array $response, $reference)
    {
        $row = $response['data'][0] ?? [];
        if (($response['status'] ?? '') !== 'OK' || ($row['success'] ?? false) !== true || empty($row['reference_number'])) {
            $reason = $row['message'] ?? $row['error'] ?? $response['message'] ?? 'Consignment was not accepted.';
            throw new RuntimeException('DTDC: '.(is_scalar($reason) ? $reason : json_encode($reason)));
        }
        if ((string)($row['customer_reference_number'] ?? '') !== (string)$reference) throw new RuntimeException('DTDC booking reference mismatch. Contact support before retrying.');
        if (!isset($row['chargeable_weight']) || !is_numeric($row['chargeable_weight']) || $row['chargeable_weight'] <= 0) throw new RuntimeException('DTDC chargeable weight is missing. Contact support before retrying.');
        $pieces = [];
        foreach (($row['pieces'] ?? []) as $piece) {
            if (!empty($piece['reference_number'])) $pieces[] = (string)$piece['reference_number'];
        }
        return ['lrnum'=>(string)$row['reference_number'], 'waybills'=>implode(',', $pieces), 'cweight'=>(float)$row['chargeable_weight']];
    }

    protected function dtdc_book(array $consignment, $vendorName)
    {
        $api = $this->db->get_where('b2b-partner', ['title'=>$vendorName])->row();
        if (!$api || empty($api->apikey)) throw new RuntimeException('DTDC API credentials are not configured.');
        $env = $this->dtdc_settings['environment'];
        if (!in_array($env, ['demo','production'], true)) throw new RuntimeException('Invalid DTDC environment.');
        if ($env === 'production' && (empty($this->dtdc_settings['customer_code']) || $this->dtdc_settings['customer_code'] === 'GL018')) throw new RuntimeException('Configure the live DTDC customer code before production booking.');
        $consignment['customer_code'] = $this->dtdc_settings['customer_code'];
        if (!empty($consignment['reference_number']) && $this->db->get_where('order_waybills', ['lrnum'=>$consignment['reference_number']])->row()) {
            throw new RuntimeException('DTDC: This manual LR already exists. Use Automatic for a new order.');
        }
        // The client order ID may be reused by a clone; DTDC needs a new booking reference.
        $consignment['customer_reference_number'] = substr($consignment['customer_reference_number'], 0, 80).'-'.bin2hex(random_bytes(8));
        $headers = ['api-key: '.$api->apikey];
        if (!empty($api->jwt)) $headers[] = 'x-access-token: '.$api->jwt;
        $response = $this->dtdc_request($this->dtdc_settings[$env.'_url'], ['consignments'=>[$consignment]], $headers);
        $booked = self::dtdc_parse_booking($response, $consignment['customer_reference_number']);
        if ($this->db->get_where('order_waybills', ['lrnum'=>$booked['lrnum']])->row()) {
            throw new RuntimeException('DTDC returned an LR that already exists. No new order was saved or wallet charged. Check the existing booking before retrying.');
        }
        return $booked;
    }

    private function is_eway_bill_used($eway_no){
        $eway_no = trim((string)$eway_no);
        if ($eway_no === '') {
            return false;
        }

        return $this->db
            ->from('order_waybills')
            ->where(
                "FIND_IN_SET(".$this->db->escape($eway_no).", REPLACE(ewaybill, ' ', '')) >",
                0,
                false
            )
            ->count_all_results() > 0;
    }


    public function index($draft=0){        
        if($draft>0){ $drafted= $this->supportmodel->find('draft',$draft); $this->session->set_userdata('draft',$drafted);}
        else { $this->session->unset_userdata('draft');   }
        if($this->user->status==0){ return redirect('dashboard/');}
        $data = $this->db->get_where('registration', ['id' => $this->session->userdata('login_id')])->row_array();
        $data['userData'] = $data;
        $this->session->unset_userdata('lr_user');        
        $this->session->unset_userdata('eway_data');
        $this->upper('Create New Order');            
        $this->load->view('single_shipment',$data);   
        $this->load->view('footer');
        //$this->load->library('session');      
    }

    public function fetch_eway_bill(){
        $this->output->set_content_type('application/json');
        $eway_no = trim((string)$this->input->post('eway_no', true));

        if (!preg_match('/^[0-9]{12}$/', $eway_no)) {
            return $this->output->set_status_header(422)->set_output(json_encode(array(
                'success' => false,
                'message' => 'Please enter a valid 12 digit E-Way Bill number.'
            )));
        }

        if ($this->is_eway_bill_used($eway_no)) {
            return $this->output->set_status_header(409)->set_output(json_encode(array(
                'success' => false,
                'message' => 'This E-Way Bill number is already assigned to another order.'
            )));
        }

        $auth = $this->supportmodel->find_col(
            'eway_authentication',
            'username,password,gstin,authorization',
            1
        );

        if (!$auth || empty($auth->username) || empty($auth->password) || empty($auth->gstin) || empty($auth->authorization)) {
            return $this->output->set_status_header(500)->set_output(json_encode(array(
                'success' => false,
                'message' => 'E-Way authentication details are not configured.'
            )));
        }

        $authorization = trim($auth->authorization);
        if (stripos($authorization, 'Bearer ') !== 0) {
            $authorization = 'Bearer '.$authorization;
        }

        $curl = curl_init();
        curl_setopt_array($curl, array( 
            CURLOPT_URL => 'https://gsp.adaequare.com/enriched/ewb/ewayapi/GetEwayBill?ewbNo='.rawurlencode($eway_no), 
            CURLOPT_RETURNTRANSFER => true, 
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'username: '.$auth->username,
                'password: '.$auth->password,
                'gstin: '.$auth->gstin,
                'requestid: '.date('YmdHis').mt_rand(10, 99),
                'Authorization: '.$authorization
            )
        ));
 
        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        $http_code = (int)curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($response === false || !empty($curl_error)) {
            return $this->output->set_status_header(502)->set_output(json_encode(array(
                'success' => false,
                'message' => 'Unable to connect to the E-Way Bill service.'
            )));
        }

        $result = json_decode($response, true);
        if ($http_code < 200 || $http_code >= 300 || !is_array($result) || empty($result['success']) || empty($result['result'])) {
            $message = is_array($result) && !empty($result['message']) ? $result['message'] : 'E-Way Bill details could not be fetched.';
            return $this->output->set_status_header(422)->set_output(json_encode(array(
                'success' => false,
                'message' => $message,
                'api_http_code' => $http_code
            )));
        }

        $eway_data = $result['result'];
        if (!isset($eway_data['ewbNo']) || (string)$eway_data['ewbNo'] !== $eway_no) {
            return $this->output->set_status_header(422)->set_output(json_encode(array(
                'success' => false,
                'message' => 'Returned E-Way Bill number does not match.'
            )));
        }

        if (!empty($eway_data['validUpto'])) {
            $india_timezone = new DateTimeZone('Asia/Kolkata');
            $valid_upto = DateTime::createFromFormat(
                'd/m/Y h:i:s A',
                trim($eway_data['validUpto']),
                $india_timezone
            );
            $date_errors = DateTime::getLastErrors();
            $valid_date = $valid_upto !== false
                && ($date_errors === false || ($date_errors['warning_count'] === 0 && $date_errors['error_count'] === 0));

            if ($valid_date && $valid_upto < new DateTime('now', $india_timezone)) {
                return $this->output->set_status_header(422)->set_output(json_encode(array(
                    'success' => false,
                    'message' => 'This E-Way Bill number is expired.'
                )));
            }
        }

        $this->session->set_userdata('eway_data', $eway_data);
        return $this->output->set_output(json_encode(array(
            'success' => true,
            'message' => !empty($result['message']) ? $result['message'] : 'E-Way Bill fetched successfully.',
            'result' => $eway_data
        )));
    }

    public function partner()
    {
        $post = $this->input->post();  
        //$actual_weight = $this->input->post('weight');
        $pincode1   = $this->input->post('pincode1');
        $pincode2   = $this->input->post('pincode2');
        $mode       = $this->input->post('mode');
        $invoice_value  = (float)$this->input->post('invoice');
        $insurance     = strtoupper(trim($this->input->post('insurance')));
        $cod_amount = (float)$this->input->post('cod_amount');

        $width  = $this->input->post('width');
        $length = $this->input->post('length');
        $height = $this->input->post('height');
        $count  = $this->input->post('count');
        $appointment_base_delhivery  = $this->input->post('abd');
        $actual_weight_arr     = $this->input->post('weight');
        $volumetric_weight_arr = $this->input->post('volumetric_weight');

        $total_actual_weight   = 0;
        $total_charged_weight = 0;
        for ($i = 0; $i < count($count); $i++) {
            $aw = isset($actual_weight_arr[$i]) ? (float)$actual_weight_arr[$i] : 0;
             $cw = isset($volumetric_weight_arr[$i]) ? (float)$volumetric_weight_arr[$i] : 0;
            if ($aw <= 0 && $cw <= 0) continue;
            $total_actual_weight  += $aw;
            $total_charged_weight += $cw;
        }
       // $actual_weight = $total_actual_weight;
         $actual_weight = max($total_actual_weight, $total_charged_weight);
        /* ================= ZONE ================= */
        $zones = $this->supportmodel->getSaleZonesByPincode($pincode1,$pincode2);
     
        if(!$zones){
            echo '<div class="alert alert-danger">Pincode not serviceable</div>';
            return;
        }
        /* ================= STATE ================= */

        $cs1 = $this->getState($pincode1);        
        $city1 = $post['city1'] = $cs1['city'];
        $state1 = $post['state1'] = $cs1['state'];
       
        $cs2 =  $this->getState($pincode2);
        $city2 = $post['city2'] = $cs2['city'];
        $state2 = $post['state2'] = $cs2['state'];

        $eday = ($state1 == $state2) ? 3 : 4;

        if(date('Hi') > 1400){
            $pday = 'Tomorrow';
            $ddate = date("d M, Y", strtotime("+".($eday+1)." day"));
        } else {
            $pday = 'Today';
            $ddate = date("d M, Y", strtotime("+$eday day"));
        }
        $this->session->set_userdata('basic',$post);
     
            echo '<div class="row align-items-center mb-2">
                <div class="col mt-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb bg-soft-light mb-0">
                            <li class="breadcrumb-item">Create New Order</li>
                            <li class="breadcrumb-item active" aria-current="page">Choose Shipping Partners</li>
                            <li class="breadcrumb-item" aria-current="page">Create Order Details</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <a href="#" class="btn btn-primary rounded-pill mb-3" onclick="back()"
                ><i class="fa fa-reply"></i> Back To Create Shipment</a
            >
            <div class="overview_shipment mb-4">
                <div class="transparent_shipment">
                    <div class="d-flex justify-content-between flex-wrap">
                        <div>
                            <p>Pickup From</p>
                            <h5>'.$this->session->userdata('basic')['pincode1'].','.$state1.'</h5>
                        </div>
                        <div>
                            <p>Deliver To</p>
                            <h5>'.$this->session->userdata('basic')['pincode2'].','.$state2.'</h5>
                        </div>
                        <div>
                            <p>Order Value</p>
                            <h5><i class="fa fa-inr"></i> '.$this->session->userdata('basic')['invoice'].'</h5>
                        </div>
                        <div>
                            <p>Payment Mode</p>
                        <h5>'.$this->session->userdata('basic')['mode'].'</h5>
                        </div>
                        <div>
                            <p>Dead Weight</p>
                            <h6 class="actual_weight">'.$actual_weight.' Kg</h6>
                        </div>
                    </div>
                </div>
            </div>';

            // $servstrtoupper(str_replace(' ', '_', trim($service->service_name)));

            echo '<div class="row mb-3">
                    <div class="col-md-3">
                        <select id="fmode" class="form-control choose" onchange="filtermode()">
                            <option value="">All Mode</option>
                            <option value="AIR">Air</option>
                            <option value="ROAD">Surface</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select id="fpartner" class="form-control choose" onchange="filtermode()">
                            <option value="">All Service List</option>
                            '; $services = $this->supportmodel->show_condition('service','ASC',['status'=>1]); foreach($services as $s){
                            echo '
                            <option value="'.strtoupper(str_replace(' ', '_', trim($s->name))).'">'.$s->name.'</option>
                            '; } echo '
                        </select>
                    </div>
                    <div class="col-md-3 offset-md-3">
                        <button class="btn btn-primary w-100" onclick="clearfilter()">Clear Filter</button>
                    </div>
                </div>';

   
          $final_weight = max($total_actual_weight, $total_charged_weight);      

        /* ================= SERVICES ================= */
        $services = $this->supportmodel->show_condition('service','ASC',['status'=>1]);
        $active_vendors = $this->supportmodel->show_condition('vendor','ASC',['status'=>1]);
        $vendor_name_by_id = array();
        foreach($active_vendors as $active_vendor){
            $vendor_name_by_id[(int)$active_vendor->id] = trim($active_vendor->name);
        }

        $vendor_logo_map = array(
            'delhivery'    => 'deliverey.png',
            'critical'     => 'criticalog.png',
            'bluedart'     => 'Bluedart.png',
            'xpressbees'   => 'xpessbees.png',
            'dtdc'        => 'dtdc.png'
        );
        $bi = 0;
        $mode_based = ['DIA','TDD','CRITICAL ( PASSPORT)','NFO','TBB(TOPAY)','COD','DOD'];
        $shipment_mode = strtoupper(trim($mode));    
        $origin_edl = 'N';
        $destination_edl = 'N';    
        foreach($services as $service){
            $dtdcTat = null;
            $vendor_logo_html = '';
            $assigned_vendor_ids = array_filter(array_map('intval', explode(',', (string)$service->vendor)));
            foreach($assigned_vendor_ids as $assigned_vendor_id){
                if(empty($vendor_name_by_id[$assigned_vendor_id])) continue;

                $assigned_vendor_name = $vendor_name_by_id[$assigned_vendor_id];
                $assigned_vendor_key = strtolower($assigned_vendor_name);
                $assigned_logo = '';
                foreach($vendor_logo_map as $vendor_keyword=>$logo_file){
                    if(strpos($assigned_vendor_key, $vendor_keyword) !== false){
                        $assigned_logo = $logo_file;
                        break;
                    }
                }

                if($assigned_logo !== ''){
                    $vendor_logo_html .= '<img src="'.base_url('assets/images/partner_logo/'.$assigned_logo).'" alt="'.html_escape($assigned_vendor_name).'" title="'.html_escape($assigned_vendor_name).'" style="max-width:130px;max-height:55px;object-fit:contain;margin:6px;">';
                }
            }
                
           // DTDC-only services must pass live B2B availability before showing a rate.
           if (count($assigned_vendor_ids) === 1) {
               $onlyVendorId = reset($assigned_vendor_ids);
               if (stripos($vendor_name_by_id[$onlyVendorId] ?? '', 'DTDC') !== false) {
                   try {
                       $this->load_dtdc_settings();
                       $dtdcAvailability = $this->dtdc_serviceability($pincode1, $pincode2, $service->mode, strtoupper($mode) === 'COD');
                       $dtdcTat = $dtdcAvailability['tat'];
                   } catch (Exception $e) {
                    //   echo '<div class="alert alert-warning">'.html_escape($service->name.': '.$e->getMessage()).'</div>';
                       continue;
                   }
               }
           }
           $serviceDeliveryDate = $dtdcTat !== null && ctype_digit((string)$dtdcTat)
               ? date('d M, Y', strtotime('+'.(int)$dtdcTat.' days')) : $ddate;
           $service_id = $service->id;
             foreach ($zones as $z) {

                // ORIGIN
                if ($z->pincode == $pincode1 && $z->service_id == $service->id) {
                    $zone1 = $z->sale_zone;
                    $origin_state = strtoupper(trim($z->state));

                    if ($z->oda == 1) {
                        $origin_edl = 'Y';
                    }
                }

                // DESTINATION
                if ($z->pincode == $pincode2 && $z->service_id == $service->id) {
                    $zone2 = $z->sale_zone;
                    $destination_state = strtoupper(trim($z->state));

                    if ($z->oda == 1) {
                        $destination_edl = 'Y';
                    }
                }
            }

            if (empty($zone1) || empty($zone2)) {
                continue; // skip service
            }
           
             $clss = $service->name;
         
            $cs =  $this->supportmodel->customerServiceGet($service->id);
         
            if (!$cs) continue;
       
            $divisor    = $cs->divisor ?: 5000;
            $min_weight = (float)$cs->min_weight;
           
            $min_charge = (float)$cs->min_charge;
            $fuel_percent = (float) $cs->fuel_percent;

            $min_charge =  ($cs->min_charge > 0) ? $cs->min_charge  : 300;
            $dim_wt = 0;
            $max_dimension = 0;
   
            $base_weight = $final_weight;
            $rate = $this->price($zone1, $zone2, $service->name, 'matrix', $this->session->userdata('login_id'));
            $charged_weight = ($min_weight > 0 && $base_weight < $min_weight) ? $min_weight : $base_weight;

            if ($rate <= 0) continue;
           
            if($service->mode=="AIR"){
                $surface='AIR';
            }else{
                $surface='ROAD';
            }


            $selected_total  = null;
         
            $min_amount_display = $min_charge;
            /* ============ RATE MODIFIERS ============ */
            $modifiers = $this->getRateModifierByServiceCustomer($service->id, $this->session->userdata('login_id'));
            $freight = round($charged_weight * $rate, 2);
            $addon_total    = 0;
            $gst_base       = $freight;
            $fsc_base       = $freight;
            $charges_list = [];
            $applied_modifier_charges = [];

            $charges_html = '';
            $green_charge = 0;
            $oda = 0;
            $rov = 0;
            $docket = 0;
            $handling_charge = 0;
            $charge = 0;
            $charge_amount = 0;
            $handling_applied = false;
            $ras_states = array_map('strtoupper', ['Bihar','Jharkhand','Orissa','Odisha', 'Kerala', 'J&K', 'Jammu & Kashmir', 'Leh', 'Ladakh' ]);
            foreach ($modifiers as $m) {
                $oda_applied = false;                    
                if ($m->status != 1) continue;
                if ($m->apply_on_order_creation != 1) continue;
                $charge_name = $m->charge_name;
                $allowed_pincodes = ['110020'];
                if (strtoupper(trim($m->charge_name)) == 'REVERSE PICKUP CHARGES' && !in_array(trim($pincode1), $allowed_pincodes)) {
                    continue;
                }

                if($charge_name == 'APPOINTMENT DELIVERY'){
                    if($appointment_base_delhivery != 'Yes'){
                        continue; // skip if not Yes
                    }
                }

                if (in_array($m->charge_name, $mode_based)) {
                    if ($m->charge_name != $shipment_mode) {
                        continue;
                    }
                }

                if ($m->charge_name === 'ODA') {
                 
                    if ($origin_edl !== 'Y' && $destination_edl !== 'Y') {
                        continue;
                    }
                }
               
                $mode_based = ['DIA','TDD','CRITICAL ( PASSPORT)','NFO','TBB(TOPAY)','COD','DOD'];

                if (in_array($charge_name, $mode_based)) {

                    if ($charge_name != $shipment_mode) {
                        continue;
                    }
                }
               
                if ($m->charge_name === 'FOV - OWNERS RISK' && $insurance === 'YES') {
                    continue;
                }
                if ($m->charge_name === 'FOV - CARRIERS RISK' && $insurance === 'NO') {
                    continue;
                }

               
                if ($charge_name === 'REMOTE AREA SURCHARGE (RAS)') {
                        if (!in_array(strtoupper($destination_state), $ras_states)) {
                            continue; // skip RAS if destination not allowed
                        }
                    }
                if ($charge_name === 'GREEN TAX' && strtoupper($destination_state) !== 'DELHI') {
                    continue; // skip Green Tax if destination not Delhi
                }

                if ($charge_name === "FOV - CARRIERS RISK" || $charge_name === "FOV - OWNERS RISK") {
               
                    // ---------- APPLY CONDITION ----------
                   
                    // Carrier Risk only when insurance = YES
                    if ($charge_name === "FOV - CARRIERS RISK" && $insurance === 'NO') {
                        continue;
                    }
               
                    // Owner Risk  only when insurance = NO
                    if ($charge_name === "FOV - OWNERS RISK" && $insurance === 'YES') {
                        continue;
                    }
               
                    /* ---------- CALCULATION ---------- */
               
                    if ($m->percentage_on_freight > 0) {
               
                        // ALWAYS invoice pe %
                        $percent_charge = ($invoice_value * $m->percentage_on_freight) / 100;
               
                        if ($percent_charge > $m->min_amount) {
                            $charge = $percent_charge;
                        } else {
                            $charge = $m->min_amount;
                        }
               
                    } else {
               
                        // FIXED / MIN CASE
                        $charge = $m->min_amount;
                    }
               
                    $charge = round($charge, 2);
               
                    if ($charge <= 0) continue;
               
                    /* ---------- ADD ---------- */
               
                   $addon_total += $charge;
                   
               
                    if ($m->is_fsc_applicable_sales == 1) {
                        $fsc_base += $charge;
                    }
               
                    if ($m->is_gst_applicable == 1) {
                        $gst_base += $charge;
                    }
                    $charges_list[$m->charge_name] = $charge;
                    $applied_modifier_charges[] = [
                        'rate_modifier_id' => (int)$m->id,
                        'charge_id' => (int)$m->charge_id,
                        'charge_name' => $m->charge_name,
                        'amount' => (float)$charge,
                        'is_fsc_applicable_sales' => (int)$m->is_fsc_applicable_sales,
                        'is_gst_applicable' => (int)$m->is_gst_applicable
                    ];
               
                    continue;
                }
               
                if (strpos($m->charge_name, 'HANDLING') !== false) {

                    if ($handling_applied) continue;
                 
                    $charge = 0;
                    $apply_handling = false;

                    foreach ($count as $i => $qty) {

                        // echo $m->charge_name;
                        // echo '<b>';

                        if ($qty <= 0) continue;

                        $aw = isset($actual_weight_arr[$i]) ? (float)$actual_weight_arr[$i] : 0;
                        $vw = isset($volumetric_weight_arr[$i]) ? (float)$volumetric_weight_arr[$i] : 0;

                        if ($aw <= 0 && $vw <= 0) continue;

                        /* ================= PER BOX ================= */
                         $per_box_actual = $aw / $qty;
                   
                         $per_box_vol    = $vw / $qty;
                       
                        $per_box_weight = max($per_box_actual, $per_box_vol);

                        /* ================= DIMENSION CHECK ================= */
                        $min_dim = (float)$m->min_dimension;
                        $max_dim = (float)$m->max_dimension;
                        $min_vol = (float)$m->min_volume_weight;
                        $max_vol = (float)$m->max_volume_weight;

                         $min_per = (float)$m->min_per_box_actual_weight;
                         $max_per = (float)$m->max_per_box_actual_weight;

                         $w = isset($width[$i]) ? (float)$width[$i] : 0;
                       
                         $l = isset($length[$i]) ? (float)$length[$i] : 0;
                       
                        $h = isset($height[$i]) ? (float)$height[$i] : 0;
                       

                        $dimension_match = true;

                        if (!($min_dim == 0 && $max_dim == 0)) {

                          $max_dimension_value = max($w, $l, $h);

                         $dimension_match = ($max_dimension_value >= $min_dim && $max_dimension_value <= $max_dim);
                       
                        }

                       $matched = false;

                        $use_weight = 0;
                       
                        $matched = false;

                        /* ===== PRIORITY 1: PER BOX ACTUAL ===== */
                        if (!($min_per == 0 && $max_per == 0)) {

                            if ($per_box_weight >= $min_per && $per_box_weight <= $max_per) {
                                $matched = true;
                            }
                        }

                        /* ===== PRIORITY 2: VOLUME ===== */
                        if (!$matched && !($min_vol == 0 && $max_vol == 0)) {

                            if ($per_box_weight >= $min_vol && $per_box_weight <= $max_vol) {
                                $matched = true;
                            }
                        }

                        /* ===== PRIORITY 3: DIMENSION ONLY (NEW) ===== */
                        if (!$matched && !($min_dim == 0 && $max_dim == 0)) {

                            if ($dimension_match) {
                                $matched = true;
                            }
                        }
                 
                        if (!$matched) continue;

                        /* ================= MATCH ================= */
                        $apply_handling = true;

                            switch ((int)$m->rate_mod) {

                                case 1:
                                    $charge = $m->fixed_amount * $qty;
                                    break;

                                case 2:
                                    $charge = $use_weight * $m->fixed_amount;
                                    break;

                                case 3:
                                    $charge = ceil($use_weight * 2) * $m->fixed_amount;
                                    break;

                                case 6:
                                    $charge = $m->fixed_amount;
                                    break;

                                default:
                                    $charge = $m->fixed_amount * $qty;
                            }

                    }

                    if (!$apply_handling) continue;

                    $charge = round($charge, 2);
                    if ($charge <= 0) continue;

                    $handling_applied = true;
                    $handling_charge += $charge;
                }


                /* ---------- NORMAL CHARGES ---------- */
                else {
                   
                        switch ((int)$m->rate_mod) {

                            case 1: // PER PCS
                                $charge = $m->fixed_amount * array_sum($count);
                                break;

                            case 2: // PER KG
                                $charge = $charged_weight * $m->fixed_amount;
                                break;

                            case 3: // PER HALF KG
                                $charge = ceil($charged_weight * 2) * $m->fixed_amount;
                                break;

                            case 6: // PER AWB
                                $charge = $m->fixed_amount;
                                break;

                            default:
                                $charge = $m->fixed_amount;
                        }
                }

           
 /* ================= DISTANCE BASED ODA ================= */

                if ($m->min_amount > 0 && $charge < $m->min_amount) {
                    $charge = $m->min_amount;
                }

                $charge = round($charge, 2);
                if ($charge <= 0) continue;
               

              //  $addon_total += $charge;
          
                if ($charge_name === 'ODA') {
                    $oda_applied = true;
                }


            if (in_array($m->charge_name, ['FOV-OWNER RISK', 'FOV-CARRIER RISK'])) {
                 $rov += $charge;
            }else if ($m->charge_name === 'GREEN TAX') {
                $green_charge += $charge;
             
            } elseif ($m->charge_name === 'AWB FEE (DOCKET CHARGE)') {
                $docket += $charge;
            }else if ($m->charge_name === 'ODA') {
                $oda += $charge;
            }
            
            $addon_total += $charge;

            if ($m->is_fsc_applicable_sales == 1){
                $fsc_base += $charge;
            }
            if ($m->is_gst_applicable == 1){
                $gst_base += $charge;
            }

            if (!isset($charges_list[$m->charge_name])) {
                $charges_list[$m->charge_name] = 0;
            }
            $charges_list[$m->charge_name] += $charge;
            $applied_modifier_charges[] = [
                'rate_modifier_id' => (int)$m->id,
                'charge_id' => (int)$m->charge_id,
                'charge_name' => $m->charge_name,
                'amount' => (float)$charge,
                'is_fsc_applicable_sales' => (int)$m->is_fsc_applicable_sales,
                'is_gst_applicable' => (int)$m->is_gst_applicable
            ];
        }

        if($mode==='COD' && $cod_amount>0){
            //$cod_charge=round(($cod_amount*2)/100,2);
            $cod_charge= $cod_amount;
            $charges_list['COD Charges'] = $cod_charge;
            $addon_total+=$cod_charge;
            $gst_base+=$cod_charge;
        }
        
       // echo '<pre>'; print_r($charges_list); die();

        /* ============ FUEL ============ */

        $fuel_charge = 0;
        if ($fuel_percent > 0) {
            $fuel_charge = round(($fsc_base * $fuel_percent) / 100, 2);
            $gst_base += $fuel_charge;
        }

        /* ============ GST ============ */
        $gst = round(($gst_base * 18) / 100, 2);

        /* ============ GRAND TOTAL ============ */
        $grand_total = round($freight + $addon_total + $fuel_charge + $gst,2);

        $charges_html='';
        foreach($charges_list as $name=>$amount){
            $charges_html .= '<p>'.$name.' <span>₹ '.number_format($amount,2).'</span></p>';
        }
        $mode_class    = strtoupper($surface);
        $partner_class = strtoupper(str_replace(' ', '_', trim($clss)));
       //echo $charged_weight;
        echo '
                <div class="card-body mb-5" style="display:flex; flex-direction:column">
                    <div class="courier fshow rates_shipment '.$mode_class.' '.$partner_class.'" id="courier'.$bi.'" onclick="courier('.$bi.');">
                        <div class="service-card service-item mb-4" data-mode="'.$service->mode.'" data-partner="'.$service->name.'">
                        <span id="slab'.$bi.'" style="display:none">B2B</span>
                        <span id="total'.$bi.'" style="display:none">'.$grand_total.'</span>
                        <span id="cweight'.$bi.'" style="display:none">'.round($charged_weight,2).'</span>
                        <span id="freight'.$bi.'" style="display:none">'.$freight.'</span>
                        <span id="zone'.$bi.'" style="display:none"> </span>
                        <span id="smode'.$bi.'" style="display:none"> </span>
                        <span id="rto'.$bi.'" style="display:none"> </span>
                        <span id="gst'.$bi.'" style="display:none">'.$gst.'</span>
                        <span id="fsc'.$bi.'" style="display:none">'.$fuel_charge.'</span>
                        <span id="rov'.$bi.'" style="display:none">'.$rov.'</span>
                        <span id="docket'.$bi.'" style="display:none">'.$docket.'</span>  
                        <span id="abc'.$bi.'" style="display:none">0</span>
                        <span id="cod'.$bi.'" style="display:none">'.round($cod_amount,2).'</span>
                        <span id="rate'.$bi.'" style="display:none">'.round($rate,2).'</span>
                        <span id="green'.$bi.'" style="display:none">'.round($green_charge,2).'</span>
                        <span id="amount'.$bi.'" style="display:none">'.round($cod_amount,2).'</span>  
                        <span id="fm'.$bi.'" style="display:none">0</span>                  
                        <span id="oda'.$bi.'" style="display:none">'.round($oda,2).'</span>
                        <span id="handling'.$bi.'" style="display:none">'.$handling_charge.'</span>
                        <span id="service_id'.$bi.'" style="display:none">'.$service->id.'</span>
                        <span id="rate_modifier_charges'.$bi.'" style="display:none">'.htmlspecialchars(json_encode($applied_modifier_charges), ENT_QUOTES, 'UTF-8').'</span>
   
                            <div class="row align-items-center">
                                <input type="radio" name="panel" id="panel'.$bi.'"  value="'.$service->name.'" onclick="border1('.$bi.');" class="pull-left mt-5">
                               
                                <!-- LEFT -->
                                <div class="col-md-3 text-center">
                                    <h6 class="fw-bold"><span id="with'.$bi.'">  '. ucwords(strtolower($service->name)).' </span><span> '.($service->mode=="AIR"
                                        ? '<i class="fa fa-plane"></i>'
                                        : '<i class="fa fa-truck"></i>').'</span>  </h4>    
                                         <h4><b>B2B</b></h6>
                                        <div class="assigned-vendor-logo">'.$vendor_logo_html.'</div>

                                 </div>
                                <!-- Left -->
                                <div class="col-lg-6 di-none">
                                    <div class="overview_head_additional">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div style="position: relative;">
                                                    <strong>Overheads</strong>
                                                    <p>Freight <span>₹ '.$freight.'</span></p>
                                                      <p>Fuel <span>₹ '.$fuel_charge.'</span></p>
                                                   
                                                    <p>Gst <span>₹ '.$gst.'</span></p>
                                                   
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div style="position: relative;">
                                                    <h4 class="mb-3">Additional</h4>
                                                        '.$charges_html.'
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- RIGHT -->
                                <div class="col-lg-3">
                                    <div class="money_overview">
                                        <div>
                                            <p>
                                                <i class="fa-solid fa-indian-rupee-sign"></i>
                                                <span>'.number_format($grand_total, 2).'</span>
                                            </p>

                                            <p>
                                                Min Charge:
                                                <i class="fa-solid fa-indian-rupee-sign"></i>
                                            '. number_format($min_amount_display,2).' + GST
                                            </p>

                                            <p>
                                                Zone:
                                                <i class="fa-solid fa-location-dot"></i>
                                                '.$zone1.'
                                                <i class="fa fa-arrow-right mx-1"></i>
                                                '.$zone2.'
                                            </p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <hr>
                            <div class="bottom_tracking d-flex gap-5 justify-content-between flex-wrap flex-lg-nowrap">
                                <div class="d-flex justify-content-between gap-2">
                                    <button class="btn btn-outline-dark  di-none">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="33" viewBox="0 0 32 33"
                                            fill="none">
                                            <path
                                                d="M23.5 16.5C23.5 15.0166 23.0601 13.5666 22.236 12.3332C21.4119 11.0999 20.2406 10.1386 18.8701 9.57091C17.4997 9.00325 15.9917 8.85472 14.5368 9.14411C13.082 9.4335 11.7456 10.1478 10.6967 11.1967C9.64781 12.2456 8.9335 13.582 8.64411 15.0368C8.35472 16.4917 8.50325 17.9997 9.07091 19.3701C9.63856 20.7406 10.5999 21.9119 11.8332 22.736C13.0666 23.5601 14.5166 24 16 24C17.9884 23.9976 19.8947 23.2067 21.3007 21.8007C22.7067 20.3947 23.4976 18.4884 23.5 16.5ZM16 23C14.7144 23 13.4577 22.6188 12.3888 21.9046C11.3199 21.1903 10.4868 20.1752 9.99479 18.9874C9.50282 17.7997 9.3741 16.4928 9.6249 15.2319C9.8757 13.971 10.4948 12.8129 11.4038 11.9038C12.3129 10.9948 13.471 10.3757 14.7319 10.1249C15.9928 9.8741 17.2997 10.0028 18.4874 10.4948C19.6752 10.9868 20.6903 11.8199 21.4046 12.8888C22.1188 13.9577 22.5 15.2144 22.5 16.5C22.498 18.2233 21.8126 19.8754 20.594 21.094C19.3754 22.3126 17.7233 22.998 16 23Z"
                                                fill="url(#paint0_linear_827_2582)" />
                                            <path
                                                d="M16 11C14.9122 11 13.8488 11.3226 12.9444 11.9269C12.0399 12.5313 11.3349 13.3902 10.9187 14.3952C10.5024 15.4002 10.3935 16.5061 10.6057 17.573C10.8179 18.6399 11.3417 19.6199 12.1109 20.3891C12.8801 21.1583 13.8601 21.6821 14.927 21.8943C15.9939 22.1065 17.0998 21.9976 18.1048 21.5813C19.1098 21.1651 19.9687 20.4601 20.5731 19.5556C21.1774 18.6512 21.5 17.5878 21.5 16.5C21.4983 15.0418 20.9183 13.6439 19.8872 12.6128C18.8561 11.5817 17.4582 11.0017 16 11ZM19 17H17.408C17.3241 17.2387 17.1811 17.4523 16.9922 17.6207C16.8034 17.7891 16.5749 17.9069 16.3282 17.9631C16.0814 18.0192 15.8245 18.0119 15.5814 17.9417C15.3383 17.8716 15.1169 17.741 14.938 17.562C14.759 17.3831 14.6284 17.1618 14.5583 16.9186C14.4881 16.6755 14.4808 16.4186 14.5369 16.1718C14.5931 15.9251 14.7109 15.6966 14.8793 15.5078C15.0477 15.3189 15.2613 15.1759 15.5 15.092V12H16.5V15.092C16.7091 15.1667 16.8991 15.2869 17.0561 15.4439C17.2131 15.6009 17.3333 15.7909 17.408 16H19V17Z"
                                                fill="url(#paint1_linear_827_2582)" />
                                            <path d="M13.1886 3.5L13.6886 2.5H5.30859L5.80859 3.5H13.1886Z"
                                                fill="url(#paint2_linear_827_2582)" />
                                            <path
                                                d="M7.5 16.5C7.50317 14.2466 8.39973 12.0865 9.9931 10.4931C11.5865 8.89973 13.7466 8.00317 16 8C16.3343 8.00141 16.6683 8.02311 17 8.065V3C17 2.86739 16.9473 2.74021 16.8536 2.64645C16.7598 2.55268 16.6326 2.5 16.5 2.5H14.81L13.945 4.225C13.904 4.3079 13.8406 4.37762 13.7619 4.42624C13.6832 4.47485 13.5925 4.50041 13.5 4.5H5.5C5.40752 4.50041 5.31678 4.47485 5.23811 4.42624C5.15944 4.37762 5.096 4.3079 5.055 4.225L4.19 2.5H2.5C2.36739 2.5 2.24021 2.55268 2.14645 2.64645C2.05268 2.74021 2 2.86739 2 3V30C2 30.1326 2.05268 30.2598 2.14645 30.3536C2.24021 30.4473 2.36739 30.5 2.5 30.5H16.5C16.6326 30.5 16.7598 30.4473 16.8536 30.3536C16.9473 30.2598 17 30.1326 17 30V24.935C16.6683 24.9769 16.3343 24.9986 16 25C13.7466 24.9968 11.5865 24.1003 9.9931 22.5069C8.39973 20.9135 7.50317 18.7534 7.5 16.5Z"
                                                fill="url(#paint3_linear_827_2582)" />
                                            <path
                                                d="M25.4042 23.0742L22.5742 25.9042L26.8192 30.1442C27.0011 30.345 27.2219 30.5067 27.4683 30.6196C27.7146 30.7324 27.9812 30.794 28.2521 30.8007C28.5229 30.8074 28.7923 30.7589 29.0439 30.6584C29.2954 30.5578 29.524 30.4071 29.7155 30.2155C29.9071 30.024 30.0578 29.7954 30.1584 29.5439C30.2589 29.2923 30.3074 29.0229 30.3007 28.7521C30.294 28.4812 30.2324 28.2146 30.1196 27.9683C30.0067 27.7219 29.845 27.5011 29.6442 27.3192L25.4042 23.0742ZM28.5852 29.7922L24.3427 25.5492L25.0492 24.8427L29.2917 29.0852L28.5852 29.7922Z"
                                                fill="url(#paint4_linear_827_2582)" />
                                            <path
                                                d="M16 17C16.2761 17 16.5 16.7761 16.5 16.5C16.5 16.2239 16.2761 16 16 16C15.7239 16 15.5 16.2239 15.5 16.5C15.5 16.7761 15.7239 17 16 17Z"
                                                fill="url(#paint5_linear_827_2582)" />
                                            <path
                                                d="M23.9889 23.0739L22.6689 21.7539C22.2538 22.279 21.779 22.7538 21.2539 23.1689L22.5739 24.4889L23.9889 23.0739Z"
                                                fill="url(#paint6_linear_827_2582)" />
                                            <defs>
                                                <linearGradient id="paint0_linear_827_2582" x1="16" y1="9" x2="16" y2="24"
                                                    gradientUnits="userSpaceOnUse">
                                                    <stop stop-color="#7939CC" />
                                                    <stop offset="1" stop-color="#3D1D66" />
                                                </linearGradient>
                                                <linearGradient id="paint1_linear_827_2582" x1="16" y1="11" x2="16" y2="22"
                                                    gradientUnits="userSpaceOnUse">
                                                    <stop stop-color="#7939CC" />
                                                    <stop offset="1" stop-color="#3D1D66" />
                                                </linearGradient>
                                                <linearGradient id="paint2_linear_827_2582" x1="9.49859" y1="2.5" x2="9.49859"
                                                    y2="3.5" gradientUnits="userSpaceOnUse">
                                                    <stop stop-color="#7939CC" />
                                                    <stop offset="1" stop-color="#3D1D66" />
                                                </linearGradient>
                                                <linearGradient id="paint3_linear_827_2582" x1="9.5" y1="2.5" x2="9.5" y2="30.5"
                                                    gradientUnits="userSpaceOnUse">
                                                    <stop stop-color="#7939CC" />
                                                    <stop offset="1" stop-color="#3D1D66" />
                                                </linearGradient>
                                                <linearGradient id="paint4_linear_827_2582" x1="26.4378" y1="23.0742"
                                                    x2="26.4378" y2="30.8013" gradientUnits="userSpaceOnUse">
                                                    <stop stop-color="#7939CC" />
                                                    <stop offset="1" stop-color="#3D1D66" />
                                                </linearGradient>
                                                <linearGradient id="paint5_linear_827_2582" x1="16" y1="16" x2="16" y2="17"
                                                    gradientUnits="userSpaceOnUse">
                                                    <stop stop-color="#7939CC" />
                                                    <stop offset="1" stop-color="#3D1D66" />
                                                </linearGradient>
                                                <linearGradient id="paint6_linear_827_2582" x1="22.6214" y1="21.7539"
                                                    x2="22.6214" y2="24.4889" gradientUnits="userSpaceOnUse">
                                                    <stop stop-color="#7939CC" />
                                                    <stop offset="1" stop-color="#3D1D66" />
                                                </linearGradient>
                                            </defs>
                                        </svg>Real Time Tracking</button>
                                    <button class="  di-none btn btn-outline-dark">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="33" viewBox="0 0 32 33"
                                            fill="none">
                                            <path
                                                d="M16 1.5C13.0333 1.5 10.1332 2.37973 7.66645 4.02796C5.19972 5.67618 3.27713 8.01886 2.14181 10.7597C1.0065 13.5006 0.709449 16.5166 1.28823 19.4264C1.86701 22.3361 3.29562 25.0088 5.3934 27.1066C7.49119 29.2044 10.1639 30.633 13.0737 31.2118C15.9834 31.7906 18.9994 31.4935 21.7403 30.3582C24.4812 29.2229 26.8238 27.3003 28.4721 24.8336C30.1203 22.3668 31 19.4667 31 16.5C31 12.5218 29.4197 8.70644 26.6066 5.8934C23.7936 3.08035 19.9783 1.5 16 1.5ZM16.643 10.714C18.0065 10.7156 19.3137 11.2579 20.2779 12.2221C21.2421 13.1863 21.7844 14.4935 21.786 15.857H20.5C20.4989 14.8344 20.0922 13.854 19.3691 13.1309C18.646 12.4078 17.6656 12.0011 16.643 12V10.714ZM20.808 25.5C20.769 25.5 16.908 25.434 11.943 20.557C7.06601 15.594 7.00001 11.731 7.00001 11.692C7.00001 11.211 10 7.5 10.663 7.5C10.893 7.5 11.072 7.656 11.268 7.89C11.74 8.452 13.827 11.746 13.731 12.295C13.685 12.553 13.466 12.749 12.838 13.276C12.5286 13.5193 12.239 13.7868 11.972 14.076C12.0999 14.6052 12.2898 15.1174 12.538 15.602C13.4625 17.5029 14.9986 19.0383 16.9 19.962C17.3846 20.2102 17.8968 20.4001 18.426 20.528C18.7152 20.261 18.9827 19.9714 19.226 19.662C19.753 19.034 19.949 18.815 20.207 18.769C20.756 18.669 24.05 20.76 24.612 21.232C24.846 21.432 25.002 21.607 25.002 21.837C25 22.5 21.289 25.5 20.808 25.5ZM23.714 15.857C23.7119 13.9823 22.9662 12.185 21.6406 10.8594C20.315 9.53378 18.5177 8.78812 16.643 8.786V7.5C18.8586 7.50265 20.9827 8.38396 22.5494 9.95063C24.116 11.5173 24.9974 13.6414 25 15.857H23.714Z"
                                                fill="url(#paint0_linear_827_2577)" />
                                            <defs>
                                                <linearGradient id="paint0_linear_827_2577" x1="16" y1="1.5" x2="16" y2="31.5"
                                                    gradientUnits="userSpaceOnUse">
                                                    <stop stop-color="#7939CC" />
                                                    <stop offset="1" stop-color="#3D1D66" />
                                                </linearGradient>
                                            </defs>
                                        </svg>Call Before Delivery : Available</button>
                                    <button class=" di-none btn btn-outline-dark"><svg xmlns="http://www.w3.org/2000/svg" width="32"
                                            height="33" viewBox="0 0 32 33" fill="none">
                                            <path
                                                d="M26.9818 5.5918H5.01818C2.25455 5.5918 0 7.84634 0 10.61V22.4282C0 25.1554 2.25455 27.41 5.01818 27.41H27.0182C29.7455 27.41 32 25.1554 32 22.3918V10.61C32 7.84634 29.7455 5.5918 26.9818 5.5918ZM19.1636 12.9009H24.6182C25.1636 12.9009 25.6364 13.3373 25.6364 13.9191C25.6364 14.5009 25.2 14.9373 24.6182 14.9373H19.1636C18.6182 14.9373 18.1455 14.5009 18.1455 13.9191C18.1455 13.3373 18.6182 12.9009 19.1636 12.9009ZM14.9455 16.5009C14.9455 19.3736 12.6545 21.7009 9.78182 21.7009C6.90909 21.7373 4.54545 19.41 4.54545 16.5373C4.50909 13.6645 6.83636 11.3009 9.70909 11.3009C12.5818 11.2645 14.9091 13.5918 14.9455 16.4645V16.5009ZM25.0182 20.1009H19.1636C18.6182 20.1009 18.1455 19.6645 18.1455 19.0827C18.1455 18.5009 18.5818 18.0645 19.1636 18.0645H25.0182C25.5636 18.0645 26.0364 18.5009 26.0364 19.0827C26.0364 19.6645 25.5636 20.1009 25.0182 20.1009Z"
                                                fill="url(#paint0_linear_827_2571)" />
                                            <defs>
                                                <linearGradient id="paint0_linear_827_2571" x1="16" y1="5.5918" x2="16"
                                                    y2="27.41" gradientUnits="userSpaceOnUse">
                                                    <stop stop-color="#7939CC" />
                                                    <stop offset="1" stop-color="#3D1D66" />
                                                </linearGradient>
                                            </defs>
                                        </svg>POD: Instant</button>

                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <p>Estimated Delivery : <span style="color:#7016d0">'.$serviceDeliveryDate.'</span></p>
                                                <p> &nbsp; | &nbsp;</p>
                                                <p>Pickup : <span style="color:green">'.$pday.'</span></p>
                                            </div>
                                        </div>

                                </div>
                            </div>
                    </div>
                </div>';  
                $bi++;      
        }

        if($bi==0){
            echo '<div class="col-md-12 card">
                    <div class="card-body">
                        <h3 class="mb-3" style="color:red">Destination Pincode :'.$this->session->userdata('basic')['pincode2'].' is not serviceable</h3>                                      
                    </div>
                </div> ';
            }
            echo '</div>
            <div class="col-lg-12 fix-bottom row">
                <input type="hidden" name="coupan" id="coupan"  class="form-control"/>
                <div class="col-lg-12">
                    <input class="btn btn-success btn-green-gradient mt-1" type="button" id="with" value="Ship With" onclick="partner()">
                    <p id="error_ship" class="text-danger"></p></div></div></div>
                </div>
            </div>
        </div>';
    }

    public function customer(){  
    
        $slab = $this->input->post('slab');
        $panel = $this->input->post('panel');
        $total1 = $this->input->post('total');
        $pincode1= $this->session->userdata('basic')['pincode1'];
        $pincode2= $this->session->userdata('basic')['pincode2'];
        $invoice_value= $this->session->userdata('basic')['invoice'];
        $city2 = $this->session->userdata('basic')['city2'];
        $state2 = $this->session->userdata('basic')['state2'];
        $mode = $this->session->userdata('basic')['mode'];
        
       $find_vendor = $this->supportmodel->get_vendor_details($panel);
       $vendor_names = array_column($find_vendor, 'vendor_name');
       $is_xpress = in_array('Xpressbees', $vendor_names); 
       $is_dtdc = false;
       foreach ($vendor_names as $vendor_name) {
           if (stripos($vendor_name, 'DTDC') !== false) {
               $is_dtdc = true;
               break;
           }
       }
       $is_bluedart = false;
       foreach ($vendor_names as $vendor_name) {
           if (stripos($vendor_name, 'Bluedart') !== false) {
               $is_bluedart = true;
               break;
           }
       }
   
        if($panel=='Gati'){
            $pickup = $this->supportmodel->show_condition('pickup','ASC',array('login_id'=> $this->session->userdata('login_id'),'pincode'=>$pincode1,'status'=>'On','gati'=>'Yes'));
            $gcode = $this->supportmodel->show_condition('goods_code','ASC');
        }
        else { $pickup = $this->supportmodel->show_condition('pickup','ASC',"login_id='".$this->session->userdata('login_id')."' and pincode='".$pincode1."' and status='On' and gati is NUll");}
        $discount=0;
        $coupan = $this->input->post('coupan');
        $onum1 = $this->supportmodel->getRows('coupan',array('login_id'=>$this->session->userdata('login_id'),'code'=>$coupan));
        $offer = $this->supportmodel->search('payment_code',array('code'=>$coupan,'status'=>'Booking'));
       
        if($offer && $onum1==0){
            if($offer->date>=date('Ymd')){
                $amt = $total1*$offer->percent/100;
                if($amt>$offer->amt){$amt = $offer->amt;}
                $discount = $amt;
                if($coupan=='FIRST'){
                 $cnum = $this->supportmodel->getRows('order_waybills',array('login_id'=> $this->session->userdata('login_id')));
                 $bnum = $this->supportmodel->getRows('b2c_waybills',array('login_id'=> $this->session->userdata('login_id')));
                 if($cnum>0 || $bnum>0){$discount = 0;}
                }
            }            
         }  
        $total = $total1 - $discount;      
        echo '<input type="hidden" id="is_bluedart_vendor" value="'.($is_bluedart ? '1' : '0').'">
            <div class="row align-items-center mb-2">
                <div class="col mt-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item " aria-current="page">Create New Order</li>
                            <li class="breadcrumb-item">Choose Shipping Partners</li>
                            <li class="breadcrumb-item active">Create Order Details for '.$slab.'</li>
                        </ol>
                    </nav>
                     <h6 class="mb-4"><a href="#" class="btn btn-primary rounded-pill" onclick="back1()"><i class="fa fa-reply"></i> Back To Shipping Partners</a></h6>  
                </div>
            </div>
            <div class="row mb-5">
              <div class="col-lg-12 rate_form"> ';
                if($discount>0){ echo '<h6 class="text-left mb-3" style="color:green"><b>GIFT CODE : '.$coupan.'</b> is applied.</h6>'; }
                $wal_bal = round($this->wallet-$total);
                if($this->user->capping>0){$wal_bal= $wal_bal+$this->user->capping;  }
               
                if($this->user->b2c_wallet=='Prepaid' && $wal_bal<0 && $slab=='B2C' && $mode!='Franchise-ToPay' && $mode!='To-Pay'){ echo '<h6 class="text-center mb-3" style="color:red"><b>Insufficient Balance</b></h6><br><a href="'.base_url().'wallet/" target="_blank" class="btn btn-success btn-green-gradient rounded-pill">Recharge Now</a>'; }
                else if($this->user->wallet=='Prepaid' && $wal_bal<0 && $slab=='B2B' && $mode!='Franchise-ToPay' && $mode!='To-Pay'){echo '<h6 class="text-center mb-3" style="color:red"><b>Insufficient Balance</b></h6><br><a href="'.base_url().'wallet/" target="_blank" class="btn btn-success btn-green-gradient rounded-pill">Recharge Now</a>';}
                else {
                    if($slab=='B2B'){
            if($this->session->userdata('draft')){
             $eway = explode(',',$this->session->userdata('draft')->ewaybill);
             $inv = explode(',',$this->session->userdata('draft')->inv);
             $n_value = explode(',',$this->session->userdata('draft')->n_value);
            }
          echo '<div class="card  mb-3">                
                  <div class="card-body row">
                   <div class="col-lg-12"><h4 class="mb-4">Order Details</h4></div>
                    <div class="col-lg-3">    
                        <div class="form-group">
                            <label> <input type="radio" name="ltype" value="Manual" onchange="lrcheck()"> Manual</label> &nbsp; &nbsp;&nbsp;
                            <label><input type="radio" name="ltype" value="Automatic" checked="checked" onchange="lrcheck()"> Automatic</label>
                            <input type="text" name="lr" id="lr" class="form-control" onkeyup="checkInput(this)" placeholder=" LR No. *" readonly="readonly">
                            <span id="lrerror" class="red"></span>
                        </div>
                    </div>';
                    // <div class="col-lg-3">    
                    //     <div class="form-group">
                    //         <label class="control-label mb-1">Product Description <span class="red">*</span></label>';
                    //             echo '<input  name="description" id="description"'; if($this->session->userdata('draft')){ echo 'value="'.$this->session->userdata('draft')->description.'"';} echo 'type="text" placeholder="Enter Your Product Name" class="form-control" >';
                    //         echo '<span class="red" id="deserror"></span>
                    //     </div>
                    // </div>
                   
                   echo '<div class="col-lg-3">    
                        <div class="form-group">
                            <label class="control-label mb-1">Product Description <span class="red">*</span></label>';
    
                        $selected_desc = '';
                        if($this->session->userdata('draft')){
                            $selected_desc = $this->session->userdata('draft')->description;
                        }
                        
                        if($is_dtdc){
                            $products = $this->supportmodel->show_condition('dtdc_product_types', 'ASC', ['status'=>1]);
                            echo $this->load->view('dtdc_product_dropdown', ['products'=>$products, 'selected_desc'=>$selected_desc], true);
                        } elseif($is_xpress){
                        
                            $categories = [
                                "Document",
                                "Electronic",
                                "Goods",
                                "Liquid",
                                "Metal",
                                "Furniture",
                                "Pharmaceuticals",
                                "Auto Parts",
                                "Food Stuff",
                                "Garments",
                                "Baby Product"
                            ];
                        
                            echo '<select name="description" id="description" class="form-control">
                                    <option value="">Select Category</option>';
                        
                            foreach($categories as $cat){
                                $selected = (strtolower($selected_desc) == strtolower($cat)) ? 'selected' : '';
                                echo '<option value="'.$cat.'" '.$selected.'>'.$cat.'</option>';
                            }
                        
                            echo '</select>';
                        
                        } else {
                        
                            echo '<input name="description" id="description" type="text" 
                                    placeholder="Enter Your Product Name" class="form-control" 
                                    value="'.$selected_desc.'">';
                        }
                        
                        echo '<span class="red" id="deserror"></span>
                            </div>
                        </div>';
                   
                   echo ' <div class="col-lg-3">    
                        <div class="form-group">
                            <label class="control-label mb-1">Client Reference ID/ Order ID <span class="red">*</span></label>
                            <input  name="order_id" id="order_id0" type="text" '; if($this->session->userdata('draft')){ echo 'value="'.$this->session->userdata('draft')->order_id.'"';} echo ' placeholder="Client Reference ID/ Order ID " onkeyup="removeSpace(this)" class="form-control" >
                            <span id="oerror" class="red"></span>
                        </div>
                    </div>                    
                    <div class="col-lg-3">    
                        <div class="form-group">
                            <label class="control-label mb-1">Pickup Point<span class="red">*</span></label>
                            <select name="pickup" id="pickup"  class="select2 form-control form-select" tabindex="1">';
                            foreach($pickup as $pick){
                                echo '<option value="'.$pick->id.'"'; if($this->session->userdata('draft') && $this->session->userdata('draft')->pickup==$pick->id){ echo 'selected="selected"'; } echo'>'.$pick->nickname.' ('.$pick->address.','.$pick->city.','.$pick->state.'-'.$pick->pincode.')</option>';
                            }                           
                            echo '</select>
                            <span id="perror" class="red"></span>';
                            if($panel=='Gati' && empty($pickup)){
                              echo '<button class="btn btn-primary ml-2 rounded-pill mt-2" id="gbutton" type="button" data-toggle="modal" data-target="#gati"><i class="fa fa-plus"></i> Add Gati Warehouse</button>';  
                            }
                        echo '</div>
   </div>
                  </div>                  
                </div>                
           <div class="card mb-3">
            <div class="card-body">
            <div class="row">
            <div class="col-lg-12"><h4 class="mb-4">Invoice Details</h4></div>
            <div class="col-lg-12">
            <div id="pay-invoice">
              <div class="row" id="row0">
                  <div class="col-lg-3">    
                    <div class="form-group">
                      <label class="control-label mb-1">Ewaybill</label>
                      <input  name="ewaybill[]" id="ewaybill0" type="text" '; if($this->session->userdata('draft')){ echo 'value="'.$eway[0].'"';} echo ' placeholder="ewaybill" class="form-control" onkeyup="checkInput(this);getSubtotal(0);getEway(0)">
                      <span id="eerror0" class="red"></span>
                    </div>
                  </div>
                  <div class="col-lg-3">    
                    <div class="form-group">
                        <label class="control-label mb-1">Amount <span class="red">*</span></label>
                      <input  name="n_value[]" id="n_value0" '; if($this->session->userdata('draft')){ echo 'value="'.$n_value[0].'"';} else {  echo 'value="'.$invoice_value.'"';} echo ' type="text" placeholder="Amount"  class="amt form-control" onkeyup="checkInput(this);getSubtotal(0)">
                    <span id="nerror0" class="red"></span>
                    </div>
                  </div><div class="col-lg-3">    
                    <div class="form-group">
                      <label class="control-label mb-1">Invoice No. <span class="red">*</span></label>
                              <input type="text" id="inv0" name="inv[]" '; if($this->session->userdata('draft')){ echo 'value="'.$inv[0].'"';} echo '  placeholder="Invoice No." class="form-control" onkeyup="getSubtotal(0)">
                      <span id="ierror0" class="red"></span>    
                      </div>
                       </div>
                       <div class="col-lg-3">
                        <div class="form-group">
                            <label class="control-label mb-1">HSN Code <span class="red">*</span></label>
                            <input name="hsn" id="hsn"'; if($this->session->userdata('draft')){ echo 'value="'.$this->session->userdata('draft')->hsn.'"';} echo ' placeholder="HSN Code " class="form-control">
                            <span id="hserror" class="red"></span>
                        </div>
                    </div>
              </div>';
              if($this->session->userdata('draft') && sizeof($n_value)>1){
                  for($z=1;$z<sizeof($n_value);$z++){ if(sizeof($eway)==1){$eyb='';} else {$eyb=$eway[$z];}
                echo '<div class="row" id="row'.$z.'">
                  <div class="col-lg-3">    
                    <div class="form-group">
                      <label class="control-label mb-1">Ewaybill</label>
                      <input  name="ewaybill[]" id="ewaybill'.$z.'" type="text" value="'.$eyb.'" class="form-control" onkeyup="checkInput(this);getSubtotal('.$z.');getEway('.$z.')">
                      <span id="eerror'.$z.'" class="red"></span>
                    </div>
                  </div>
                  <div class="col-lg-3">    
                    <div class="form-group">
                        <label class="control-label mb-1">Amount <span class="red">*</span></label>
                      <input  name="n_value[]" id="n_value'.$z.'" value="'.$n_value[$z].'" type="text" class="amt form-control" onkeyup="checkInput(this);getSubtotal('.$z.')">
                    <span id="nerror'.$z.'" class="red"></span>
                    </div>
                  </div>
                  <div class="col-lg-3">    
                    <div class="form-group">
                      <label class="control-label mb-1">Invoice No. <span class="red">*</span></label>
                              <input type="text" id="inv'.$z.'" name="inv[]" value="'.$inv[$z].'" class="form-control" onkeyup="getSubtotal('.$z.')">
                      <span id="ierror'.$z.'" class="red"></span>    
                      </div>
                  </div>
                  <div class="col-lg-2">
                     <div class="form-group">
                       <button class="btn btn-light btn_remove" id="'.$z.'"><i class="fa fa-remove"></i></button>
                     </div>
                  </div>
              </div>';  
              } }
              echo '</div><div class="text-center mt-2">
               <button  id="add" type="button" class=" btn btn-danger" onclick="addbutton()" style="opacity:0">+ Add More</button>
           </div></div></div></div></div>
           <div class="card mb-3">
            <div class="card-body">
            <div class="row">
            <div class="col-lg-12"><h4 class="mb-4">GST Details</h4></div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label class="control-label mb-1">Shipper GSTIN </label>
                     <input name="seller_gst_tin" id="seller_gst_tin" '; if($this->session->userdata('draft')){ echo 'value="'.$this->session->userdata('draft')->seller_gst_tin.'"';} echo ' placeholder="Shipper GSTIN" class="form-control">
                     <input name="evalid" id="evalid" type="hidden"  class="form-control">
                <span id="serror" class="red"></span>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group">
                    <label class="control-label mb-1">Consignee GSTIN </label>
                    <input name="consignee_gst_tin" id="consignee_gst_tin" '; if($this->session->userdata('draft')){ echo 'value="'.$this->session->userdata('draft')->consignee_gst_tin.'"';}  echo ' placeholder="Consignee GSTIN" class="form-control">
                    <span id="gerror" class="red"></span>
                </div>
            </div>';
             //if(strpos($panel, 'Delhivery')!==false){        
            echo '<div class="col-lg-4">
                <div class="form-group">
                    <label class="control-label mb-1">Invoice Document <span class="red">*</span></label>
                     <input name="inv_copy" type="file" id="inv_copy" class="form-control" required>
                </div>
             </div>';//}
            echo '</div> </div></div> ';  
        }
                    else {
             echo '<div class="card mb-3">
                   <div class="card-body row">  
                   <div class="col-lg-12"><h4 class="mb-4">Order Details</h4></div>
                    <div class="col-lg-4">    
                     <div class="form-group">
                        <label class="control-label mb-1">Order ID Number<span class="red">*</span></label>
                        <input  name="order_id" id="order_id0" type="text" placeholder="Order ID" '; if($this->session->userdata('draft')){ echo 'value="'.$this->session->userdata('draft')->order_id.'"';} echo ' onkeyup="removeSpace(this)" class="form-control" >
                        <span id="oerror" class="red"></span>
                     </div>
                    </div>
                    <div class="col-lg-4">    
                       <div class="form-group">
                        <label class="control-label mb-1">Pickup Point<span class="red">*</span></label>
                        <select name="pickup" id="pickup" class="choose form-control" tabindex="1">';
                            foreach($pickup as $pick){
                                echo '<option value="'.$pick->id.'"';if($this->session->userdata('draft') && $this->session->userdata('draft')->pickup==$pick->id){ echo 'selected="selected"'; } echo'>'.$pick->nickname.' ('.$pick->address.','.$pick->city.','.$pick->state.'-'.$pick->pincode.')</option>';
                            }                            
                        echo '</select>
                        <span id="perror" class="red"></span>
                       </div>
           </div>
                    <div class="col-lg-4">    
                       <div class="form-group">
                        <label class="control-label mb-1">Product Type<span class="red">*</span></label>
                        <select name="load_type" id="load_type" class="choose form-control" tabindex="1">';                      
                           echo '<option value="NON-DOCUMENT">NON-DOCUMENT</option>
                        </select>
                       </div>
           </div>
                      </div>                  
               </div>
                <div class="card  mb-3">
                  <div class="card-body row">
                    <div class="col-lg-12"><h4 class="mb-4">Seller Details</h4></div>
                     <div class="col-lg-4">    
                    <div class="form-group">
                     <label>Seller Name <span class="red">*</span></label>
                <input type="text" name="seller_name" id="seller_name" '; if($this->session->userdata('draft')){ echo 'value="'.$this->session->userdata('draft')->seller_name.'"';} echo 'placeholder="Enter Seller Name" class="form-control"/>
                <span id="sellererror" class="red"></span>
                    </div>
                  </div>
                     <div class="col-lg-4">    
                    <div class="form-group">
                       <label>Seller Address <span class="red">*</span></label>
                      <input type="text" name="seller_add" id="seller_add"'; if($this->session->userdata('draft')){ echo 'value="'.$this->session->userdata('draft')->seller_add.'"';} echo 'placeholder="Enter Seller Address" class="form-control">
                      <span id="sadderror" class="red"></span>
                    </div>
                  </div>
                   <div class="col-lg-4">    
                      <div class="form-group">
                        <label>Seller GSTIN </label>
                        <input type="text" name="seller_tin"'; if($this->session->userdata('draft')){ echo 'value="'.$this->session->userdata('draft')->seller_gst_tin.'"';} echo 'placeholder="Enter Seller GST No" id="seller_gst_tin" class="form-control"/>
                        <span id="serror" class="red"></span>
                      </div>
            </div>
                 </div>                  
               </div>
             <div class="card  mb-3">
                  <div class="card-body row">
                  <div class="col-lg-12"><h4 class="mb-4">Other Details</h4></div>
                  <div class="col-lg-3">    
                        <div class="form-group">
                            <label class="control-label mb-1">Product Description <span class="red">*</span></label>
                            <input  name="description" id="description" type="text" '; if($this->session->userdata('draft')){ echo 'value="'.$this->session->userdata('draft')->description.'"';} echo 'placeholder="Enter Product Name" class="form-control" >
                            <span class="red" id="deserror"></span>
                        </div>
                    </div>
                    <div class="col-lg-3">    
                     <div class="form-group">
                       <label>HSN Code  </label>
                       <input type="text" name="hsn_code" id="hsn_code"'; if($this->session->userdata('draft')){ echo 'value="'.$this->session->userdata('draft')->hsn.'"';} echo 'placeholder="Enter HSN CODE" class="form-control" onkeyup="checkInput(this);" maxlength="8"/>
                      </div>
                    </div>                    
                    <div class="col-lg-3">    
                      <div class="form-group">
                        <label>Ewaybill Number </label>
                        <input type="text" name="ewbn" id="ewaybill0"'; if($this->session->userdata('draft')){ echo 'value="'.$this->session->userdata('draft')->ewaybill.'"';} echo ' placeholder="Enter Ewaybill No" class="form-control" onkeyup="checkInput(this);" minlength="12" maxlength="12"/>
                      <span id="eerror0" class="red"></span>
                    </div>
                  </div>
                   <div class="col-lg-3">    
                      <div class="form-group">
                        <label>Invoice Number <span class="red">*</span></label>
                        <input type="text" name="seller_inv" id="inv0"'; if($this->session->userdata('draft')){ echo 'value="'.$this->session->userdata('draft')->inv.'"';} echo 'placeholder="Enter Invoice No" class="form-control"/>
                        <span id="ierror0" class="red"></span>
                      </div>
         </div></div> </div>';
       }
                   echo '<div class="card ">                    
                      <div class="card-body row">
                      <div class="col-lg-12"><h4 class="mb-4">Destination Details</h4></div>';
              if($slab=='B2B'){
                    echo '
                         <div class="col-lg-9">
                              <div class="form-group">
                                <p class="input-group">                                
                                 <span class="input-group">
                                  <input type="text" class="form-control" id="search" placeholder="Search Your Consignee/Company Name">
                                  <input type="hidden" class="form-control" id="search1" value="'.$pincode2.'">
                                 <button type="button" class="input-group-addon" onclick="searchAddress()"><em class="fa fa-search"></em> </button>
                                 </span>
                               </p>
                              </div>
                          </div>
                          <div id="store_result" class="col-lg-12"></div>
                          <div class="col-lg-4">    
                           <div class="form-group">
                             <label class="control-label mb-1">Company Name</label>
                             <input  name="company" id="company" type="text"'; if($this->session->userdata('draft')){ echo 'value="'.$this->session->userdata('draft')->company.'"';} echo ' placeholder="Enter Company Name " class="form-control" >
                             </div>
                         </div>';
                 }
                 else {
                     echo '<div class="col-lg-4">
                <div class="form-group">
                    <label class="control-label mb-1">Consignee GSTIN </label>
                     <input name="consignee_gst_tin" id="consignee_gst_tin" '; if($this->session->userdata('draft')){ echo 'value="'.$this->session->userdata('draft')->consignee_gst_tin.'"';}  echo ' placeholder="Consignee GSTIN" class="form-control">
                <span id="gerror" class="red"></span>
                </div>
            </div>';
                 }
                   echo '<div class="col-lg-4">    
                           <div class="form-group">
                             <label class="control-label mb-1">Customer Name<span class="red">*</span></label>
                             <input  name="name" id="name" type="text" placeholder="Enter Customer Name"'; if($this->session->userdata('draft')){ echo 'value="'.$this->session->userdata('draft')->name.'"';} echo ' class="form-control" >
                             <span id="nameerror" class="red"></span>
                            </div>
                         </div>
                         
                         <div class="col-lg-4">    
                           <div class="form-group">
                             <label class="control-label mb-1">Phone Number  <span class="red">*</span></label>
                             <input  name="phone" id="phone" type="text" placeholder="Enter Phone Number"'; if($this->session->userdata('draft')){ echo 'value="'.$this->session->userdata('draft')->phone.'"';} echo ' class="form-control" onkeyup="checkInput(this);">
                             <span id="phoneerror" class="red"></span>
                            </div>
                         </div>
                         <div class="col-lg-4">    
                           <div class="form-group">
                             <label class="control-label mb-1">Email Address</label>
                             <input  name="email" id="email" type="text" placeholder="Enter Email"'; if($this->session->userdata('draft')){ echo 'value="'.$this->session->userdata('draft')->email.'"';} echo ' class="form-control">
 
                           </div>
                         </div>
                         <div class="col-lg-4">    
                           <div class="form-group">
                             <label class="control-label mb-1">Address<span class="red">*</span></label>
                             <input  name="address" id="address" type="text"  placeholder="Enter Address" class="form-control"'; if($this->session->userdata('draft')){ echo 'value="'.$this->session->userdata('draft')->address.'"';} echo ' >
                             <span id="addresserror" class="red"></span>
                            </div>
                         </div>
                         <div class="col-lg-4">    
                           <div class="form-group">
                             <label class="control-label mb-1">City<span class="red">*</span></label>
                             <input  name="city" id="city" type="text" value="'.$city2.'" placeholder="Enter City" class="form-control" >
                                 <span id="cityerror" class="red"></span>
                            </div>
                         </div>
                         <div class="col-lg-4">    
                           <div class="form-group">
                             <label class="control-label mb-1">State<span class="red">*</span></label>
                             <input  name="state" id="state" type="text" value="'.$state2.'" placeholder="Enter State" class="form-control" readonly="readonly">
                                 <span id="stateerror" class="red"></span>
                            </div>
                         </div>
                         <div class="col-lg-12">    
                           <div class="form-group text-center">
                         <button type="submit" id="mainor" class="btn btn-success rounded-pill w-50 btn-green-gradient mt-2">Add Order</button>
                       </div>                  
                   </div></div>                  
        </div>';}
        echo '</div></div><script language="JavaScript"> $(function() {  $(".choose").chosen();});</script>';        
    }
   
     public function add_order() {
        
        $slab = $this->input->post('slab');
        $mode = $this->input->post('mode');
        $post['login_id'] = $this->session->userdata('login_id');    
        $post['pickup'] = $this->input->post('pickup');
        $post['count'] = implode(',',$this->input->post('count'));
        $post['length'] = implode(',',$this->input->post('length'));
        $post['height'] = implode(',',$this->input->post('height'));
        $post['width'] = implode(',',$this->input->post('width'));        
        $post['order_id'] = $this->input->post('order_id');        
        $post['date'] = date('Y-m-d H:i:s');
        $rate_modifier_charges = $this->input->post('rate_modifier_charges', false);
        $decoded_modifier_charges = json_decode($rate_modifier_charges, true);
        $post['rate_modifier_charges'] = is_array($decoded_modifier_charges)
            ? json_encode($decoded_modifier_charges)
            : '[]';

        $service_name   = trim($this->input->post('panel'));
        $charged_weight = (float)$this->input->post('cweight');
        $freight        = (float)$this->input->post('freight');
        $fsc      = (float)$this->input->post('fsc');
        $docket   = (float)$this->input->post('docket');
        $handling = (float)$this->input->post('handling');
        $green    = (float)$this->input->post('green');
        $cod      = (float)$this->input->post('cod');
        $rov      = (float)$this->input->post('rov');

        $post['insurance'] = $this->input->post('insurance');
        if($post['insurance']=='Yes'){ $rov_insurance=false;}else{ $rov_insurance=true;}
        $msg ='';
        $pickway =$this->supportmodel->find('pickup',$post['pickup']);
        $discount=0;
        $coupan = $this->input->post('coupan');
        $onum1 = $this->supportmodel->getRows('coupan',array('login_id'=>$this->session->userdata('login_id'),'code'=>$coupan));
        $offer = $this->supportmodel->search('payment_code',array('code'=>$coupan,'status'=>'Booking'));
        $total1 = round($this->input->post('total'),2);
        //$service = $this->db->where('name', $service_name)->where('status', 1)->get('service')->row();
       
        $service_id = $this->input->post('service_id');  
        
        $origin_edl = 'N';
        $destination_edl = 'N';  
        
        $get_service_mode =  $this->supportmodel->search_col('service','mode',['id' => $service_id]);
        $cs =  $this->supportmodel->customerServiceGet($service_id);
   
        $divisor    = $cs->divisor ?: 5000;
        $min_weight = (float)$cs->min_weight;
        
        $min_charge = (float)$cs->min_charge;
        $fuel_percent = (float) $cs->fuel_percent;

         $min_charge =  ($cs->min_charge > 0) ? $cs->min_charge  : 300;
       
        $selected_vendor  = null;
        $selected_freight = 0;
        $vendor_price = 0;
        $vendor_rate = 0;

        $selected_total  = null;
        $vendors_list = $this->getVendorsByService($service_id);
     
        $dtdcFailure = '';
        $dtdcPayload = null;
        
        if(count($vendors_list) > 0){
        /* ================= VENDOR SELECTION ================= */

        $selected_vendor  = null;
        $selected_total   = null;
        $selected_freight = 0;
        $count = $this->input->post('count');
        $actual_weight_arr     = $this->input->post('weight');
        $volumetric_weight_arr = $this->input->post('volumetric_weight');
        
        $width  = $this->input->post('width');
        $length = $this->input->post('length');
        $height = $this->input->post('height');
        $all_vendors = [];

        foreach ($vendors_list as $vendor) {
            if (stripos($vendor->name, 'DTDC') !== false) {
                try {
                    if ($slab !== 'B2B') throw new RuntimeException('DTDC is supported here for B2B only.');
                    $this->load_dtdc_settings();
                    $product = $this->db->get_where('dtdc_product_types', ['commodity_id'=>$this->input->post('dtdc_commodity_id'), 'status'=>1])->row();
                    if (!$product) throw new RuntimeException('Select an active DTDC product category.');
                    if ((string)$product->product_name !== (string)$this->input->post('description')) throw new RuntimeException('Please select the DTDC product again.');
                    if (!$pickway || (string)$pickway->login_id !== (string)$post['login_id']) throw new RuntimeException('Invalid DTDC pickup point.');
                    if ((string)$pickway->pincode !== (string)$this->input->post('pincode1')) throw new RuntimeException('Pickup pincode changed. Recalculate the shipment rate.');
                    $candidatePayload = self::dtdc_payload((array)$this->input->post(), $pickway, $product, $get_service_mode->mode);
                    $this->dtdc_serviceability($pickway->pincode, $this->input->post('pincode2'), $get_service_mode->mode, (float)$candidatePayload['cod_amount'] > 0);
                    $volume = 0;
                    $div = strtoupper($get_service_mode->mode) === 'AIR' ? (float)$vendor->air_divisor : (float)$vendor->sfc_divisor;
                    if ($div <= 0) $div = 5000;
                    foreach ($candidatePayload['pieces_detail'] as $piece) $volume += $piece['length']*$piece['width']*$piece['height']/$div;
                    $quote = $this->dtdc_quote($pickway->city, $this->input->post('pincode2'), $get_service_mode->mode, max((float)$candidatePayload['weight'], $volume, (float)$vendor->min_weight));
                    $dtdcFreight = max($quote['freight'], (float)$vendor->min_freight);
                    $dtdcTotal = round($dtdcFreight * (1 + $quote['fuel_percent']/100), 2);
                    if ($selected_vendor === null || $dtdcTotal < $selected_total) {
                        $selected_vendor = $vendor;
                        $selected_total = $dtdcTotal;
                        $selected_freight = $dtdcFreight;
                        $dtdcPayload = $candidatePayload;
                    }
                } catch (Exception $e) {
                    $dtdcFailure = $e->getMessage();
                }
                continue;
            }
         
            $vendor_rate = 0;

            /* -------- BLUEDART RATE -------- */
            $edl_distance = 0;

            if (strpos(strtoupper($vendor->name), 'BLUEDART') !== false) {
                
                $vendor_rate = 0;
               
                if (in_array(strtoupper(trim($vendor->service_mode)), ['ROAD','SURFACE'], true)) {
                    $panel = 'bluedart_surface';         
                }else{
                    $panel = 'bluedart_air';
                }

                $check_origin = $this->supportmodel->search($panel, ['pincode' => $this->input->post('pincode1')]);
                $check_dest   = $this->supportmodel->search($panel, ['pincode' =>  $this->input->post('pincode2')]);

                if (!$check_origin || !$check_dest) {
                    continue; 
                }

                if (in_array(strtoupper(trim($vendor->service_mode)), ['ROAD','SURFACE'], true)) {
                    $origin_edl      = ($check_origin->eld_sfc == 1) ? 'Y' : 'N';
                    $destination_edl = ($check_dest->eld_sfc == 1) ? 'Y' : 'N';
                } else {
                    $origin_edl      = ($check_origin->edl_apex == 'EDL') ? 'Y' : 'N';
                    $destination_edl = ($check_dest->edl_apex == 'EDL') ? 'Y' : 'N';
                }
                
                $bd_zone1 = $check_origin->purchase_zone;
                $bd_zone2 = $check_dest->purchase_zone; 
              
                 $vendor_rate = $this->bluedartAccountPrice($bd_zone1, $bd_zone2, $vendor, $panel, $this->session->userdata('login_id'));
                
            }

            /* -------- DELHIVERY RATE -------- */

            if (stripos($vendor->name, 'DELHIVERY') !== false) {
                   $vendor_rate = 0;
                    $check_origin = $this->supportmodel->search('delhivery_pincode', ['pincode' => $this->input->post('pincode1')]);
                    $check_dest = $this->supportmodel->search('delhivery_pincode', ['pincode' => $this->input->post('pincode2')]);

                    if (!$check_origin || !$check_dest) {
                        continue; 
                    }
                        $bd_zone1 = $check_origin->zone;
                        $bd_zone2 = $check_dest->zone;
                     
                $vendor_rate = $this->price($bd_zone1, $bd_zone2,'Delhivery','delhivery_price',$this->session->userdata('login_id'));   
            }
            /* -------- Critical RATE -------- */
            if (stripos($vendor->name, 'CRITICAL') !== false) {
                $vendor_rate = 0;

                $check_origin = $this->supportmodel->search('criticalog_pins', ['pincode' => $this->input->post('pincode1')]);
                $check_dest = $this->supportmodel->search('criticalog_pins', ['pincode' => $this->input->post('pincode2')]);

                if (!$check_origin || !$check_dest) {
                    continue; 
                }
                
                $bd_zone1 = $check_origin->sale_zone;
                $bd_zone2 = $check_dest->sale_zone;

                $vendor_rate = $this->price($bd_zone1, $bd_zone2,'Critical Log','critical_log_price',$this->session->userdata('login_id'));
            }
            
            if (stripos($vendor->name, 'Xpressbees') !== false) {
               
                $vendor_rate = 0;

                $check_origin = $this->supportmodel->search('xpressbees_pincode', ['pincode' => $this->input->post('pincode1')]);
                $check_dest = $this->supportmodel->search('xpressbees_pincode', ['pincode' => $this->input->post('pincode2')]);
            
                if (!$check_origin || !$check_dest) {
                    continue; 
                }
                
                $bd_zone1 = $check_origin->sale_zone;
                $bd_zone2 = $check_dest->sale_zone;
                
                $vendor_rate = $this->price($bd_zone1, $bd_zone2,'Xpressbees','xpressbees_price',$this->session->userdata('login_id')); 
            }

            if ($vendor_rate <= 0) {
                continue; // skip vendor
            }

            $vendor_weight = $charged_weight;

            if ($vendor->min_weight > 0 && $vendor_weight < $vendor->min_weight) {
                $vendor_weight = $vendor->min_weight;
            }

            /* ================= FREIGHT ================= */

             $vendor_freight = round($vendor_weight * $vendor_rate, 2);

            if ($vendor->min_freight > 0 && $vendor_freight < $vendor->min_freight) {
                $vendor_freight = $vendor->min_freight;
            }

            /* ================= VENDOR MODIFIER ================= */

            $vendor_modifiers = $this->supportmodel->getVendorRateModifier($vendor->id);   
 
            $vendor_addon     = 0;
            $handling_applied = false;
     
            foreach ($vendor_modifiers as $vm) {

                if ($vm->status != 1) continue;            
                if ($vm->apply_on_order_creation != 1) continue;

                $charge_name = $vm->charge_name;

                if (in_array($vm->charge_name, $mode_based)) {

                    if ($vm->charge_name != $shipment_mode) {
                        continue;
                    }
                }
                if($vm->charge_name == 'APPOINTMENT DELIVERY'){
                    if($appointment_base_delhivery != 'Yes'){
                        continue; // skip if not Yes
                    }
                }
                if ($vm->charge_name === 'FOV - OWNERS RISK' && $insurance === 'YES') {
                    continue;
                }
                if ($vm->charge_name === 'FOV - CARRIERS RISK' && $insurance === 'NO') {
                    continue;
                }
                $allowed_pincodes = ['110020'];
                
                if (strtoupper(trim($vm->charge_name)) == 'REVERSE PICKUP CHARGES' && !in_array(trim($pincode1), $allowed_pincodes)) {
                    continue;
                }


                $charge = 0;

                /* ================= ODA ================= */

                if (strtoupper($vm->charge_name) === 'ODA') {

                    $apply_oda = false;

                    if ($vm->is_origin_oda == 1 && $origin_edl === 'Y') {
                        $apply_oda = true;
                    }

                    if ($vm->is_destination_oda == 1 && $destination_edl === 'Y') {
                        $apply_oda = true;
                    }

                    if ($apply_oda) {

                        if (strtoupper($vendor->name) === 'BLUEDART') {

                            $charge = $this->supportmodel->getBlueDartOdaCharge($edl_distance,$vendor_weight,$destination_state);

                        } else {
                                    switch ((int)$vm->rate_mod) {
                                    case 1:
                                        $charge = $vm->fixed_amount * $total_boxes;
                                        break;

                                    case 2:
                                        $charge = $charged_weight * $vm->fixed_amount;
                                        break;

                                    case 3:
                                        $charge = ceil($charged_weight * 2) * $vm->fixed_amount;
                                        break;

                                    case 6:
                                        $charge = $vm->fixed_amount;
                                        break;

                                    default:
                                        $charge = $vm->fixed_amount;
                                }
                        }

                        if ($vm->min_amount > 0 && $charge < $vm->min_amount) {
                            $charge = $vm->min_amount;
                        }

                        $charge = round($charge, 2);

                        if ($charge > 0) {
                            $vendor_addon += $charge;
                        }
                    }

                    continue;
                }


                
                if (strpos($vm->charge_name, 'HANDLING') !== false) {
                    if ($handling_applied) continue;
                 
                    $charge = 0;
                    $apply_handling = false;

                    foreach ($count as $i => $qty) {

                        if ($qty <= 0) continue;

                        $aw = isset($actual_weight_arr[$i]) ? (float)$actual_weight_arr[$i] : 0;
                        $vw = isset($volumetric_weight_arr[$i]) ? (float)$volumetric_weight_arr[$i] : 0;

                        if ($aw <= 0 && $vw <= 0) continue;

                        /* ================= PER BOX ================= */
                         $per_box_actual = $aw / $qty;
                   
                         $per_box_vol    = $vw / $qty;
                       
                        $per_box_weight = max($per_box_actual, $per_box_vol);

                        /* ================= DIMENSION CHECK ================= */
                        $min_dim = (float)$vm->min_dimension;
                        $max_dim = (float)$vm->max_dimension;
                        $min_vol = (float)$vm->min_volume_weight;
                        $max_vol = (float)$vm->max_volume_weight;

                         $min_per = (float)$vm->min_per_box_actual_weight;
                         $max_per = (float)$vm->max_per_box_actual_weight;

                         $w = isset($width[$i]) ? (float)$width[$i] : 0;
                       
                         $l = isset($length[$i]) ? (float)$length[$i] : 0;
                       
                        $h = isset($height[$i]) ? (float)$height[$i] : 0;
                       

                        $dimension_match = true;

                        if (!($min_dim == 0 && $max_dim == 0)) {

                          $max_dimension_value = max($w, $l, $h);

                         $dimension_match = ($max_dimension_value >= $min_dim && $max_dimension_value <= $max_dim);
                       
                        }

                       $matched = false;

                        $use_weight = 0;
                       
                        $matched = false;

                        /* ===== PRIORITY 1: PER BOX ACTUAL ===== */
                        if (!($min_per == 0 && $max_per == 0)) {

                            if ($per_box_weight >= $min_per && $per_box_weight <= $max_per) {
                                $matched = true;
                            }
                        }

                        /* ===== PRIORITY 2: VOLUME ===== */
                        if (!$matched && !($min_vol == 0 && $max_vol == 0)) {

                            if ($per_box_weight >= $min_vol && $per_box_weight <= $max_vol) {
                                $matched = true;
                            }
                        }

                        /* ===== PRIORITY 3: DIMENSION ONLY (NEW) ===== */
                        if (!$matched && !($min_dim == 0 && $max_dim == 0)) {

                            if ($dimension_match) {
                                $matched = true;
                            }
                        }
                 
                        if (!$matched) continue;

                        /* ================= MATCH ================= */
                        $apply_handling = true;

                            switch ((int)$vm->rate_mod) {

                                case 1:
                                    $charge = $vm->fixed_amount * $qty;
                                    break;

                                case 2:
                                    $charge = $use_weight * $vm->fixed_amount;
                                    break;

                                case 3:
                                    $charge = ceil($use_weight * 2) * $vm->fixed_amount;
                                    break;

                                case 6:
                                    $charge = $vm->fixed_amount;
                                    break;

                                default:
                                    $charge = $vm->fixed_amount * $qty;
                            }

                    }

                    if (!$apply_handling) continue;

                    $charge = round($charge, 2);
                    if ($charge <= 0) continue;

                    $handling_applied = true;
                    $handling_charge += $charge;
                }

                /* ================= NORMAL CHARGES ================= */

                else {

                    switch ((int)$vm->rate_mod) {

                        case 1:
                        $charge = $vm->fixed_amount * array_sum($count);
                        break;

                        case 2:
                        $charge = $vendor_weight * $vm->fixed_amount;
                        break;

                        case 3:
                        $charge = ceil($vendor_weight * 2) * $vm->fixed_amount;
                        break;

                        case 6:
                        $charge = $vm->fixed_amount;
                        break;

                        default:
                        $charge = $vm->fixed_amount;
                    }

                    if ($vm->percentage_on_freight > 0) {
                        $charge += ($vendor_freight * $vm->percentage_on_freight) / 100;
                    }
                }

                if ($vm->min_amount > 0 && $charge < $vm->min_amount) {
                    $charge = $vm->min_amount;
                }

                $charge = round($charge, 2);

                if ($charge <= 0) continue;

                $vendor_addon += $charge;
            }

            /* ================= TOTAL ================= */

            $vendor_total = round($vendor_freight + $vendor_addon, 2);

            /* ================= LOWEST VENDOR ================= */

                if ($selected_vendor === null || $vendor_total < $selected_total) {
                    $selected_vendor  = $vendor;
                    $selected_total   = $vendor_total; 
                    $selected_freight = $vendor_freight;
                }
            }
        }         

     
        $check['vendor_name']  = $selected_vendor->name ?? '';  
   
        if (!$check['vendor_name']) {

            $msg = '<p class="text-danger fw-bold text-center">
                        No suitable vendor found for this shipment.<br>'.html_escape($dtdcFailure).'<br>
                        Please try another service or contact support.
                    </p>';

            $button = '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Close
                    </button>';

            echo '
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Order Info</strong></h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">'.$msg.'</div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    '.$button.' 
                </div> 
            </div>'; 

            return; 
        }  

        if($offer && $onum1==0){
            if($offer->date>=date('Ymd')){
                $amt = $total1*$offer->percent/100;
                if($amt>$offer->amt){$amt = $offer->amt;}
                $discount = $amt;
                if($coupan=='WELCOME'){
                 $cnum = $this->supportmodel->getRows('order_waybills',array('login_id'=> $this->session->userdata('login_id')));
                 $bnum = $this->supportmodel->getRows('b2c_waybills',array('login_id'=> $this->session->userdata('login_id')));
                 if($cnum>0 || $bnum>0){$discount = 0;}                  
                }
            }            
         }
        $width = $this->input->post('width');
        $length = $this->input->post('length'); 
        $height = $this->input->post('height');
        $count = $this->input->post('count');
        if($slab=='B2B'){
           
            $chk_wgt = $this->input->post('weight_slab');
            $post['weight_slab'] = implode(',', $this->input->post('weight_slab'));  
             $post['weight'] = array_sum($this->input->post('weight_slab'));   
            $lrtype = $this->input->post('ltype');
            $post['description'] = $this->input->post('description');    
            $post['ewaybill'] = implode(',',$this->input->post('ewaybill'));
            $post['n_value'] = implode(',',$this->input->post('n_value'));
            $post['inv'] = implode(',',$this->input->post('inv'));
            $post['seller_gst_tin'] = $this->input->post('seller_gst_tin');
            $post['consignee_gst_tin'] = $this->input->post('consignee_gst_tin');        
            $post['hsn'] = $this->input->post('hsn');

            $eway_numbers = array_values(array_filter(array_map(
                'trim',
                (array)$this->input->post('ewaybill')
            ), function($value){
                return $value !== '';
            }));

            if (count($eway_numbers) !== count(array_unique($eway_numbers))) {
                echo '<div class="ewaybill-order-error">Duplicate E-Way Bill numbers are not allowed in the same order.</div>';
                return;
            }

            foreach ($eway_numbers as $eway_number) {
                if ($this->is_eway_bill_used($eway_number)) {
                    echo '<div class="ewaybill-order-error">E-Way Bill '.html_escape($eway_number).' is already assigned to another order.</div>';
                    return;
                }
            }
            $post['awb_status']='Manifested';
            $post['panel'] = $check['vendor_name'];  
            $post['service_id'] = $service_id;
           
            $post['topay']=$post['ftopay']=$post['job_id']='';
            if(!empty($this->input->post('lr'))){  $post['lrnum'] = $this->input->post('lr');   }
           
            if($mode=='To-Pay'){ $post['d_mode']='CoD'; $post['topay']='Yes';}
            else if($mode=='Franchise-ToPay'){ $post['d_mode']='CoD'; $post['ftopay']='Yes';}
            else if($mode=='COD'){ $post['d_mode']='CoD';}
            else {$post['d_mode']=$mode;}      
           
            $new['name'] = $this->input->post('name');
            $new['company'] = $this->input->post('company');
            $new['pincode'] = $this->input->post('pincode2');
            $new['phone'] = $this->input->post('phone');
            $new['city'] = $this->input->post('city');
            $new['state'] = $this->input->post('state');
            $new['address'] = $this->input->post('address');
            $new['login_id'] = $post['login_id'];
            $num = $this->supportmodel->getRows('address',$new);
            if($num==0){ $post['customer_id'] = $this->supportmodel->insert('address',$new);  }
            else {$data = $this->supportmodel->search_col('address','id',$new); $post['customer_id']= $data->id;  }  
           
            if($post['d_mode']=='Prepaid'){$post['amount']=0; $post['topay']=$post['ftopay']='';}
            else{  $post['amount'] = $this->input->post('amount');}
           
            $post['total']  = $post['lastpay']  = round($this->input->post('total'),2);
            $post['gst'] = round($this->input->post('gst'),2);
            $post['cweight'] = $this->input->post('cweight');
            $post['fsc'] = round($this->input->post('fsc'),2);
            $post['freight'] = round($this->input->post('freight'),2);
            $post['cod'] = round($this->input->post('cod'),2);
            if(!empty($this->input->post('profit'))){$post['profit'] = round($this->input->post('profit'),2); } else{$post['profit']=0;}
            $post['handling'] = round($this->input->post('handling'),2);
            $post['rate'] = $this->input->post('rate');
            $post['rov'] = round($this->input->post('rov'),2);
            $post['docket'] =$this->input->post('docket');
            $post['oda'] = round($this->input->post('oda'),2);
            $post['fm'] = round($this->input->post('fm'),2);
            $post['abc'] = round($this->input->post('abc'),2);
            $post['green'] = round($this->input->post('green'),2);
        
            $quantity= 0; 
            for($i=0;$i<sizeof($count);$i++){ $quantity =  $quantity +$count[$i]; }
            $post['qty'] = $quantity;  
            $output = array('message'=>'','err'=>'');
           
            $invoice_value = 0;
            $invoice_values = explode(',', $post['n_value']);
            foreach ($invoice_values as $invoice_amount) {
                $invoice_value += (float)$invoice_amount;
            }
       
            $inv = explode(',', $post['inv']);
           
            $n_value = explode(',', $post['n_value']);
            $ewaybill = explode(',', $post['ewaybill']);

            $config =['upload_path' => './uploads/lr_copy', 'max_size'=>'2000', 'allowed_types' => 'jpg|jpeg|png|pdf'];
            $this->load->library('upload',$config);

            $upload1=''; 
           
            if(!empty($_FILES["inv_copy"]["name"])){            
              if($this->upload->do_upload('inv_copy')){
                  $data = $this->upload->data();
                  $post['inv_copy']=$data["file_name"];  
                  $file = $data["file_name"];
                }else{
                  $upload1= $this->upload->display_errors();
                }
           }else{
                $upload1='Empty Invoice Documents';
            }
       
            if(!empty($this->input->post('email'))){ $email = $this->input->post('email');} else{$email = $this->user->email;}
     
            if (stripos($check['vendor_name'], 'DTDC') !== false) {
                try {
                    $booked = $this->dtdc_book($dtdcPayload, $check['vendor_name']);
                    $post['description'] = $dtdcPayload['description'];
                    $post['weight'] = $dtdcPayload['weight'];
                    $post['cweight'] = $booked['cweight'];
                    $post['lrnum'] = $post['job_id'] = $dlr = $booked['lrnum'];
                    $post['waybills'] = $booked['waybills'];
                    $post['status'] = 'Complete';
                    $msg = '<h6 class="text-center mb-3" style="color:green">Successfully Added DTDC Order</h6>';
                    $button = '<a href="'.base_url('all/').'" class="btn btn-primary">OK</a>';
                } catch (Exception $e) {
                    $post['job_id'] = '';
                    $msg = '<h6 class="text-center mb-3" style="color:red">'.html_escape($e->getMessage()).'</h6>';
                    $button = '<button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>';
                }
            } elseif (stripos($check['vendor_name'], 'Bluedart') !== false) {
                        
                $api = $this->supportmodel->search_col('b2b-partner','apikey,username,jwt',array('title'=> $check['vendor_name']));  
                
                if(!empty($this->input->post('email'))){ $email = $this->input->post('email');} else{$email = $this->user->email;}
               
                $dimensions=[]; 
                for($i=0;$i<sizeof($width);$i++){
                    $dime=array('Breadth'=>(float)$width[$i],'Height'=>(float)$height[$i], 'Length'=>(float)$length[$i], 'Count'=> intval($count[$i])) ;
                    array_push($dimensions, $dime);
                }  
                $post['insurance'] = $this->input->post('insurance'); 
                if($post['insurance']=='Yes'){$insu='C';}else{$insu='O';}  
                $micro_date = microtime();
                $date_array = explode(" ",$micro_date);
                $picktime = $date_array[1]*1000;
                // if($check['vendor_name']=='Bluedart Surface'){$ProductCode='E';$ProductType=1; $customerCode='438185';}
                // else if($check['vendor_name']=='Bluedart Air'){$ProductCode='A';$ProductType=1; $customerCode='438185';}
                // else {$ProductCode='D';$ProductType=0; $customerCode='396314';}  
                  
                $config = $this->blueDartConfig($selected_vendor->name, $get_service_mode->mode, $selected_vendor->bluedart_product_code);
                if (!$config || empty($config->customer_code)) {
                    echo '<p class="text-danger">Blue Dart product configuration missing. Recalculate the shipment rate.</p>';
                    return;
                }
                $ProductCode = $config->product_code;
                $ProductType = $config->product_type;
                $customerCode = $config->customer_code;

                  $apiType = !empty($selected_vendor->api_type)
                    ? strtoupper(trim($selected_vendor->api_type))
                    : (strcasecmp(trim($check['vendor_name']), 'Bluedart Surface') === 0 ? 'T' : 'S');
                $originCode = !empty($selected_vendor->origin_code)
                    ? trim($selected_vendor->origin_code)
                    : 'BOM';
              
                $params = array(
                    'Request'=>array( 
                    'Consignee'=>array(
                        'ConsigneeAddress1'=>$new['address'],
                        'ConsigneeEmailID'=>$email,
                        'ConsigneeFullAddress'=>$new['address'],
                        'ConsigneeGSTNumber' => $post['consignee_gst_tin'],
                        'ConsigneeMobile' => $new['phone'],
                        'ConsigneeName' => $new['name'],
                        'ConsigneePincode' => $new['pincode']
                    ),
                    'Returnadds'=>array(
                        'ReturnAddress1'=>$pickway->address,
                        'ReturnContact'=> $pickway->name,
                        'ReturnEmailID'=> $this->user->email,
                        'ReturnMobile' => $pickway->phone,
                        'ReturnPincode' => $pickway->pincode
                    ),  
                    'Services'=>array(
                        'ActualWeight' => $post['weight'],
                        'CollectableAmount'=> 0,
                        'CreditReferenceNo'=> $post['order_id'],
                        'DeclaredValue'=>(float)($invoice_value),
                        'Dimensions'=>$dimensions,
                        'InsurancePaidBy'=>$insu,
                        'InvoiceNo'=>$inv[0],
                        'IsDedicatedDeliveryNetwork'=>false,
                        'IsForcePickup'=>false,
                        'IsPartialPickup'=>false,
                        'IsReversePickup'=>false,                      
                        'ItemCount'=>$quantity,
                        'OTPBasedDelivery'=>'0',
                        'OTPCode'=>'',
                        'PDFOutputNotRequired'=>false, 
                        'PickupDate'=> '/Date('.$picktime.')/',
                        'PickupMode'=> '',
                        'PickupTime'=> '0800',                
                        'PickupType'=> '',
                        'PieceCount'=> $quantity,
                        'PreferredPickupTimeSlot'=>'',                   
                        'ProductCode'=>$ProductCode,
                        'ProductType'=> $ProductType,
                        'RegisterPickup'=>true, // true in production
                        'SubProductCode'=>'',
                        'TotalCashPaytoCustomer'=>0,
                        'itemdtl'=>array(
                            array(
                                'CGSTAmount'=> 0,
                                'HSCode'=>$post['hsn'],
                                'IGSTAmount'=> 0,
                                'IGSTRate'=> 0,
                                'Instruction'=> "",
                                'InvoiceDate'=>'/Date('.$picktime.')/',
                                'InvoiceNumber'=>$inv[0],
                                'ItemID'=> $post['description'],
                                'ItemName'=>$post['description'],
                                'ItemValue'=>(float)($invoice_value),
                                'Itemquantity'=>$quantity,
                                'PlaceofSupply' =>$pickway->state,
                                'ProductDesc1'=> $post['description'],
                                'ReturnReason'=> "",
                                'SGSTAmount'=> 0,
                                'SKUNumber'=> "",
                                'SellerGSTNNumber'=> $post['seller_gst_tin'],
                                'SellerName'=> $pickway->name,
                                'TaxableAmount'=> 0,
                                'TotalValue'=>(float)($invoice_value),
                                'cessAmount'=> "0.0",
                                'countryOfOrigin'=> "IN",
                                'docType'=> "INV",
                                'subSupplyType'=> 1,
                                'supplyType'=> "0"
                            )
                        ),
                        'noOfDCGiven'=>0
                    ),
                    'Shipper'=>array(                    
                        'CustomerAddress1'=>$pickway->address,
                        'CustomerCode'=>$customerCode,
                        'CustomerGSTNumber'=> $this->user->gst,
                        'CustomerMobile'=>$pickway->phone,
                        'CustomerName'=>$pickway->name,
                        'CustomerPincode'=>$pickway->pincode, 
                        'CustomerTelephone'=>$pickway->phone,
                        'IsToPayCustomer'=> true,
                        'OriginArea' => $originCode,
                        'Sender'=>$pickway->name,
                        'VendorCode'=>'123456'
                    )
                    ),
                   'Profile'=>array(
                        'LoginID' => $api->username,
                        'LicenceKey' => $api->apikey,
                        'Api_type' => $apiType
                    )
                );
               
                $data_json = json_encode($params);
                // print_r($data_json);
                // die();
            
                $url= 'https://apigateway.bluedart.com/in/transportation/waybill/v1/GenerateWayBill';
           
                $htoken = "JWTToken: ".$api->jwt;
                $output = $this->curl_post($url, '', $data_json,$htoken);
              
             
                if(array_key_exists("GenerateWayBillResult",$output)){
                $post['status'] = 'Complete';
                    $post['job_id'] = $output['GenerateWayBillResult']['DestinationArea'].' / '.$output['GenerateWayBillResult']['DestinationLocation'];
                $dlr = $post['lrnum']= $output['GenerateWayBillResult']['AWBNo'];  
                $way=[];
                    foreach($output['GenerateWayBillResult']['MPSDetails'] as $key){
                        array_push($way, $key['MPSNumber']);
                    }
                $post['waybills'] = implode(',',$way);  
                if(empty($msg)){ $msg= '<h6 class="text-center mb-3" style="color:green">Successfully Added Order</h6>';}
                $button = '<a href="'.base_url("all/").'" class="btn btn-primary">OK</a>';
                }
                else{
                    $t='';
                    if(array_key_exists("error-response",$output) && array_key_exists("Status",$output['error-response'][0])){
                        $t = $output['error-response'][0]['Status'][0]['StatusInformation'];
                    }
                    else if(array_key_exists("error-response",$output) && array_key_exists("msg",$output['error-response'][0])){
                        $t =$output['error-response'][0]['msg'];
                    }
                       
                $msg = $msg.'<h6 class="text-center mb-3" style="color:red">'.$t.'</h6>';  
                $button = '<button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>';
                if(!$this->session->userdata('draft')){  $button.= '<button type="button" class="btn btn-success" onClick="draft()" >Draft</button>';}
                }
            }
            else if(stripos($check['vendor_name'], 'Critical Log')!==false){
                
                $dimensions=[];
                for($i=0;$i<sizeof($width);$i++){
                    $w = $length[$i]*$width[$i]*$height[$i]/4500;
                    $dime=array(
                            'ProductCode'=>$this->input->post('hsn'),
                            'ProductDescription'=>$this->input->post('description'),
                            'SplitPcs'=>$count[$i], 
                            'Length'=>(float)round(($length[$i]),2),
                            'Breadth'=>(float)round(($width[$i]),2),
                            'Height'=>(float)round(($height[$i]),2),
                            'InvoiceNumber'=> $inv[0]
                        ) ;
                    
                    array_push($dimensions, $dime);
                }
                
                if($get_service_mode->mode === 'ROAD'){
                    $service_mode_get = 'Surface';
                }else{
                    $service_mode_get = 'Air';                   
                }
                $api = $this->supportmodel->search_col('b2b-partner','apikey,username',array('title'=>'Critical Log'));
                //$api_key  = "OTM4MzgzNjMwMzIz"; 
                $params = array(
                    'ResponseHeader' => 'yes', 
                    'Header' => array(
                        array(
                            'ClientCode'        => $api->username,
                            'OrderNo/InvoiceNo' => $this->input->post('order_id'),
                            'Order/InvoiceDate' => date("Y-m-d"),
                            'SenderName'        => $pickway->name,
                            'SenderAdd1'        => $pickway->address,
                            'SenderAdd2'        => $pickway->city,
                            'SenderPin'         => $pickway->pincode,
                            'SenderMobile'      => $pickway->phone,
                            'SenderEmail'       => $this->user->email,
                            'NoQuantity'        => $quantity,
                            'ConsignmentValue'  => $invoice_value,
                            'Weight'            => $post['weight'],
                            'ReceiverName'      => $new['name'],
                            'ReceiverAdd1'      => $new['address'],
                            'ReceiverAdd2'      => $new['city'],
                            'ReceiverPin'       => $new['pincode'],
                            'ReceiverEmail'     => $email,
                            'ReceiverMobile'    => $new['phone'],
                            'TransitMode'       => $service_mode_get,
                            'PaymentType'       => ($mode == 'COD') ? 'cod' : 'prepaid',
                            'EwayBillNo'        => $post['ewaybill'],
                            'Need_CitImage'     => '1',
                            'ProductMode'       => 'Normal',
                            'Amount'            => ($mode == 'COD') ? $this->input->post('cod_amount') : ''
                        )
                    ),
                    'ItemsDetails' => $dimensions
                );
            
                $data_json = json_encode($params);
                $url = 'https://www.ecritica.co/eFreightLive/api/con_generation.php';
                
                $output = $this->curl_post($url, '', $data_json);
              
                
                if ($output['status'] == 200) {
                  $cData['login_id'] = $this->session->userdata('login_id');
                  $cData['order_id'] = $output['data']['AWBNumber'];
                  $cData['city_image'] = json_encode($output['data']['CitImage']);
                  $cData['date'] = date('Y-m-d H:i:s');
                  $this->supportmodel->insert('critical_log_city_image',$cData);

               $post['status'] = 'Complete';
               $post['job_id'] = $dlr = $post['lrnum']= $post['waybills'] = $output['data']['AWBNumber'];
               if(empty($msg)){ $msg= '<h6 class="text-center mb-3" style="color:green">Successfully Added Order</h6>';}
               $button = '<a href="'.base_url("all/").'" class="btn btn-primary">OK</a>';
               }else{
                //   $msg = $msg.'<h6 class="text-center mb-3" style="color:red">'.isset($output['data']['Exception']) ? $output['data']['Exception'] : $output['data']['Message'] .'</h6>';
                //   $button = '<button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>';
                   
                    $error_message = isset($output['data']['Exception'])  ? $output['data']['Exception'] : $output['data']['Message'];
                
                    $msg .= '<h6 class="text-center mb-3" style="color:red">'
                            .$error_message.
                            '</h6>';
                
                    $button = '<button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>';
                
                    if(!$this->session->userdata('draft')){
                        $button .= '<button type="button" class="btn btn-success" onClick="draft()">Draft</button>';
                    }
                   
                    if(!$this->session->userdata('draft')){  $button.= '<button type="button" class="btn btn-success" onClick="draft()" >Draft</button>';}
                }
                
            }else if(stripos($check['vendor_name'], 'Xpressbees')!==false){
               
            
                $addresses = [
                                [ "Type" => "Shipper address", "CompanyName" => $pickway->nickname, "SPOCPersonName" => $pickway->name, "Address" => $pickway->address, "State" => $pickway->state, "City" => $pickway->city, "Pincode" => (int)$pickway->pincode, "MobileNo" => $pickway->phone, "EmailID" => $this->user->email ],
                                [ "Type" => "Consignee address", "CompanyName" => $new['name'], "SPOCPersonName" => $new['name'], "Address" => $new['address'], "State" => $new['state'], "City" => $new['city'], "Pincode" => (int)$new['pincode'], "MobileNo" => $new['phone'], "EmailID" => $email ],
                                [ "Type" => "RTO address", "CompanyName" => $pickway->nickname, "SPOCPersonName" => $pickway->name, "Address" => $pickway->address, "State" => $pickway->state, "City" => $pickway->city, "Pincode" => (int)$pickway->pincode, "MobileNo" => $pickway->phone, "EmailID" => $this->user->email ]
                            ];
                            
                
                $route = (strtoupper($get_service_mode->mode) == 'AIR') ? 'Air' : 'Surface';
                $parent_awb = $this->get_xpress_parent_awb($route); 
                $risk_name = (strtolower($post['insurance']) == 'no') ?  "OR-Owner risk" : "CR-Carrier risk";
                $pay_mode = (strtolower($post['d_mode']) == 'cod') ? "ToPay" : "Credit";
                
                $ftc_mode = "";

                if($pay_mode == "ToPay"){
                    $ftc_mode = "CASH";  
                }
    
                $mps = [];
                
                $total_qty = array_sum(array_map('intval', (array)$this->input->post('count')));
                $api = $this->supportmodel->search_col('b2b-partner','apikey,username',array('title'=>'XpressBees'));
                for($i=0;$i<count($length);$i++){
                    $row_qty = isset($count[$i]) ? (int)$count[$i] : 0;
                    if ($row_qty <= 0) {
                        continue;
                    }

                    // A dimension row may represent multiple boxes. XpressBees
                    // requires one unique child ShippingId for every box/MPS.
                    $mps_value = ($total_qty > 0) ? ($invoice_value / $total_qty) : 0;
                    $physical_weight = isset($chk_wgt[$i])
                        ? ((float)$chk_wgt[$i] / $row_qty)
                        : 0;

                    for ($box = 0; $box < $row_qty; $box++) {
                        $mps[] = [
                            "ShippingId" => $this->get_xpress_mps($route),
                            "Length" => (float)$length[$i],
                            "Breadth" => (float)$width[$i],
                            "Height" => (float)$height[$i],
                            "LBHUnit" => "CM",
                            "MPSValue" => round($mps_value, 2),
                            "PhysicalWeight" => round($physical_weight, 3),
                            "PhysicalWeightUnit" => "KG"
                        ];
                    }
                }
                 

                
                $params = [
                            "ParentAWB" => $parent_awb,
                            "BookingMode" => $pay_mode,
                            "RouteMode" => $route,
                            "Addresses" => $addresses,
                            "PickUpDateTime" => date("d-m-Y H:i:s"),
                            "InvoiceValue" => (float)$invoice_value,
                            "AWBPhysicalWeight" => (float)$post['weight'],
                            "AWBPhysicalWeightUnit" => "KG",
                            "Category" => $this->input->post('description'),
                            "MPSCount" => count($mps),
                            "MPSNO" => $mps,
                            "FTCPaymentMode" => $ftc_mode,
                            "VTC" => 0,
                            "VTCPaymentMode" => "",
                            "VTCAmount" => 0,
                            "RoadPermit" => 1,
                            "DCCopy" => 1,
                            "RiskSurcharge" => $risk_name,
                            "GSTMultiSellerInfo" => []
                        ];
                        
                        $n_value = explode(',', $post['n_value']);
                        $inv     = explode(',', $post['inv']);
                        $eway    = explode(',', $post['ewaybill']);
                        
                        if(max($n_value) >= 50000){

                            $hsn_details = [];
                        
                            // $hsn = (array)$this->input->post('hsn');
                           
                            // for($h=0;$h<count($n_value);$h++){
                        
                            //     $hsn_details[] = [
                            //         "HSNCode" => $hsn[$h],
                            //         "ProductCategory" => $this->input->post('description'),
                            //         "ProductDescription" => $this->input->post('description'),
                            //         "TaxableValue" => 0,
                            //         "SGSTAmount" => 0,
                            //         "CGSTAmount" => 0,
                            //         "IGSTAmount" => 0,
                            //         "Discount" => 0,
                            //         "GSTTaxRateCGSTN" => 0,
                            //         "GSTTaxRateSGSTN" => 0,
                            //         "GSTTAXRateIGSTN" => 0,
                            //         "GSTTaxTotal" => 0
                            //     ];
                            // }
                            
                            
                            $hsn = (array)$this->input->post('hsn');
                            $isIntraStateSupply = strcasecmp(trim((string)$pickway->state), trim((string)$new['state'])) === 0;
                           
                            for($h=0;$h<count($n_value);$h++){
                                $lineInvoiceValue = (float)($n_value[$h] ?? 0);
                                $lineTaxableValue = round($lineInvoiceValue / 1.18, 2);
                                $lineTax = round($lineInvoiceValue - $lineTaxableValue, 2);
                                $cgstAmount = $isIntraStateSupply ? round($lineTax / 2, 2) : 0;
                                $sgstAmount = $isIntraStateSupply ? round($lineTax - $cgstAmount, 2) : 0;
                                $igstAmount = $isIntraStateSupply ? 0 : $lineTax;

                                $hsn_details[] = [
                                    "HSNCode" => $hsn[$h],
                                    "ProductCategory" => $this->input->post('description'),
                                    "ProductDescription" => $this->input->post('description'),
                                    "TaxableValue" => $lineTaxableValue,
                                    "SGSTAmount" => $sgstAmount,
                                    "CGSTAmount" => $cgstAmount,
                                    "IGSTAmount" => $igstAmount,
                                    "Discount" => 0,
                                    "GSTTaxRateCGSTN" => $isIntraStateeSupply ? 9 : 0,
                                    "GSTTaxRateSGSTN" => $isIntraStatSupply ? 9 : 0,
                                    "GSTTAXRateIGSTN" => $isIntraStateSupply ? 0 : 18,
                                    "GSTTaxTotal" => $lineTax
                                ];
                            }
                        
                            $params["GSTMultiSellerInfo"] = [
                                "InvoiceNo" => $inv[0] ?? "",
                                "InvoiceDate" => date("d-m-Y"),
                                "InvoiceValue" => (float)array_sum($n_value),
                                "IsSellerRegUnderGST" => "Yes",
                                "SellerGSTRegNumber" => $this->input->post('seller_gst_tin'),
                                "BuyerGSTRegNumber" => $this->input->post('consignee_gst_tin'),
                                "SupplyStatePlace" => $pickway->state,
                                "EBN" => $eway[0] ?? "",
                                "EBNExpiryDate" => date("d-m-Y H:i:s"),
                                "SellerName" => $pickway->name,
                                "SellerAddress" => $pickway->address,
                                "SellerPincode" => $pickway->pincode,
                                "SupplySellerStatePlace" => $pickway->city,
                                "Unit" => "KG",
                                "HSNDetails" => $hsn_details
                            ];
                        }
                        

                $data_json = json_encode($params);
    
                $url= 'https://xbclientapi.xbees.in/POSTShipmentService.svc/AddCargoManifestDetails';
                //$url= 'https://stage-globalapi-cargo-service.xbees.in/POSTShipmentService.svc/AddCargoManifestDetails';
                
                $output = $this->curl_post( $url, '', $data_json, 'XBKey: '.$api->apikey, 'version: v1' );
            
              
                if ($output['ReturnCode'] == 100) {
                    
                    
                $shipping_ids = [];
    
                if(!empty($output['MPSAWBNumberReturnMessage'])){
                    foreach($output['MPSAWBNumberReturnMessage'] as $row){
                        $shipping_ids[] = $row['ShippingId'];
                    }
                }
                
                $post['waybills'] = implode(',', $shipping_ids);
                    
    
                   $post['status'] = 'Complete';
                    $post['job_id'] = $dlr = $post['lrnum'] = $output['AWBNumber'];
                    $post['waybills'] = implode(',', $shipping_ids);
                   if(empty($msg)){ $msg= '<h6 class="text-center mb-3" style="color:green">Successfully Added Order</h6>';}
                   $button = '<a href="'.base_url("all/").'" class="btn btn-primary">OK</a>';
              
                    
                }else{
                    
                    $error = $output['ReturnMessage'] ?? 'API Error';
    
                    if(!empty($output['GstErrorDetails'])){
                        foreach($output['GstErrorDetails'] as $g){
                            $error .= "<br>".$g['ReturnMessage'];
                        }
                    }
                
                    $msg = $msg.'<h6 class="text-center mb-3" style="color:red">'.$error.'</h6>';
                
                    $button = '<button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>';
                
                    if(!$this->session->userdata('draft')){
                        $button .= '<button type="button" class="btn btn-success" onClick="draft()">Draft</button>';
                    }
                }
                
                                         
            }else {    
               

            $pickup_location=trim($pickway->nickname);            
            $api = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$check['vendor_name']));
            //print_r($api); die();
            $apiurl='https://ltl-clients-api.delhivery.com/manifest';
            $accesstoken = 'Bearer '. $api->jwt;
            if($post['fm']>0){$fm='TRUE';}else {$fm='False';}
           
            if($lrtype=='Manual'){ $ident =$post['lrnum']; } else {$ident='';}
            if($post['d_mode']=='Prepaid'){$pmode='prepaid';}else{$pmode='cod';}
           
            $invoice= array();
            for($i=0;$i<sizeof($n_value);$i++){
              $item =   array ('inv_num' => $inv[$i], 'inv_amt' => (float)$n_value[$i], 'ewaybill' => $ewaybill[$i],'inv_qr_code'=>"");
              array_push($invoice, $item);
            }  
            $dimensions= array();
             for($i=0;$i<sizeof($width);$i++){
              $item2 =   array ('width' => (float)$width[$i],'length' => (float)$length[$i], 'height' => (float)$height[$i], 'box_count' => (int)$count[$i],);
             array_push($dimensions, $item2);
            }
            $suborders= array();
            $item1 =   array ('order_id' => $post['order_id'],'box_count' => $quantity, 'description' => $post['description']);
            array_push($suborders, $item1);

           if(empty($upload1)){
           
            $consignee = array ('consignee_name' => $new['name'],'address' => $new['address'],'city' => $new['city'],'state' => $new['state'],'zip' => $new['pincode'], 'phone' => $new['phone'],'email' => $this->input->post('email'));
            $billing = array ('name' => 'ARVIND','company' => 'ARVIND ENTERPRISES','consignor' => 'ARVIND','address' => 'FLOOR, PLOT NO-817,HOUSE NO-58 KH NO- 1251,, NEAR OLD SHIV MANDIR, NEW DELHI, South Delhi, 110037','city' =>'Delhi','state' => 'Delhi','pin' => '110037', 'phone' => '9015265401','gst_number'=>'07DIQPS5445L1ZD');
           
            $pdata = array(
                'lrn' => $ident,
                'pickup_location_name' => $pickup_location,
                'payment_mode' => $pmode,
                'cod_amount' => (float)round($post['amount']),
                'weight' => (float)$post['weight']*1000,
                'dropoff_location' =>  json_encode($consignee),
                'rov_insurance' => $rov_insurance,
                'invoices' => json_encode($invoice),
                'shipment_details' => json_encode($suborders),
                'dimensions' => json_encode($dimensions),
                'doc_data' => '[ { "doc_type": "INVOICE_COPY", "doc_meta": { "invoice_num": ["'.$inv[0].'"] } } ]',
                'doc_file'=> new CurlFile($_FILES['inv_copy']['tmp_name'],$data['file_type'],$_FILES['inv_copy']['name']),
                'fm_pickup' => $fm,
                'freight_mode' => 'fop',
                'billing_address' => json_encode($billing)
                );
 
                   
            $output = $this->form_post($apiurl, $accesstoken, $pdata);
           
            if(is_array($output) && array_key_exists("job_id",$output) && array_key_exists("success",$output) && $output['success']){
                $job_id= $output['job_id'];
                $post['status'] = 'Processing';
                $post['job_id'] = $job_id;  
                $post['lrnum'] = rand();
                $post['waybills'] = '';  
                $dlr='';
               if(empty($msg)){ $msg= '<h6 class="text-center mb-3" style="color:green">Successfully Added Order</h6>';}
              $button = '<a href="'.base_url("all/").'" class="btn btn-primary">OK</a>';
            }
            else{
              $msg = $msg.'<h6 class="text-center mb-3" style="color:red">'.$output['error']['message'].'</h6>';  
              $button = '<button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>';
              if(!$this->session->userdata('draft')){  $button.= '<button type="button" class="btn btn-success" onClick="draft()" >Draft</button>';}
            }
           }
            else{
              $msg = $msg.'<h6 class="text-center mb-3" style="color:red">'.$upload1.'k</h6>';  
              $button = '<button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>';
              if(!$this->session->userdata('draft')){  $button.= '<button type="button" class="btn btn-success" onClick="draft()" >Draft</button>';}
            }
        }
        }
    
        if(!empty($post['job_id'])){
   
            if (stripos($check['vendor_name'], 'DTDC') !== false) {
                $saved = false;
                $dbDebug = $this->db->db_debug;
                $this->db->db_debug = false;
                try {
                    $saved = $this->db->insert('order_waybills', $post);
                } catch (mysqli_sql_exception $e) {
                    log_message('error', 'DTDC order insert failed; database error code '.(int)$e->getCode());
                } finally {
                    $this->db->db_debug = $dbDebug;
                }
                if (!$saved) {
                    echo '<div class="modal-content"><div class="modal-body">DTDC returned LR '.html_escape($post['lrnum']).', but the order could not be saved (it may already exist). No wallet debit was made. Check this LR before retrying.</div><div class="modal-footer"><button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button></div></div>';
                    return;
                }
            } else {
                $this->supportmodel->insert('order_waybills',$post);
            }
            if($this->session->userdata('draft')){
                $this->supportmodel->delete('draft',$this->session->userdata('draft')->id);
                 $this->session->unset_userdata('draft');
            }                
               
            if($this->user->wallet=='Prepaid'){

                if($discount>0){ $this->supportmodel->insert('coupan', array('login_id'=>$this->session->userdata('login_id'),'code'=>$coupan));
                    $bdebit = $post['total']-$discount; $wid = $coupan;}
                else {$bdebit=$post['total']; $wid = $post['job_id'];}
                if($bdebit>0){
                  
                    $wdata['login_id'] = $this->session->userdata('login_id');
                    $wdata['amount'] = '-'.$bdebit;
                    $wdata['reason'] = "Debit For Order Creation LR No : ".$dlr;
                    $wdata['status'] = 'Confirm';
                    $wdata['order_id'] = $wid;
                    $wdata['add_by'] = 'Self';
                    $wdata['date'] = date('Y-m-d H:i:s');
                    $this->supportmodel->insert('wallet',$wdata);
                } 
                
            }
        }
    
     echo '<div class="modal-content">
              <div class="modal-header"><h4 class="modal-title"><strong> Order Info</strong></h4> </div>            
               <div class="modal-body">
                 <div class="row">
                    <div class="col-lg-12">    
                        <div class="form-group">'.$msg.'</div>
                    </div>                      
                  </div>    
               </div>
               <div class="modal-footer">'.$button.'</div>            
              </div>';
}
 
    public function label($lrnum) {
        $this->load->view('head', ['page_title'=>'Shipping Label','body'=> '']);
        $data['order'] = $this->supportmodel->search('order_waybills',array('lrnum'=>$lrnum));
        $data['address'] = $this->supportmodel->find('address',$data['order']->customer_id);
        $data['pickup'] = $this->supportmodel->find('pickup',$data['order']->pickup);
        $this->load->view('shipping_label',$data);          
$this->load->view('footer1');  
    }  
   
    public function search_address(){
        $search = $this->input->post('search');
        $pin = $this->input->post('pincode');
        $login_id = $this->input->post('login_id');
        $condition ="pincode='".$pin."' and (name like '%".$search."%' or company like '%".$search."%' ) and login_id='".$login_id."'";
        $data = $this->supportmodel->distinct_rows('address','address','Desc',$condition);
        if($data){
          $u=0;
          echo '<div class="row">';
         foreach ($data as $data){
             $detail = $this->supportmodel->search('address',array('address'=>$data->address,'login_id'=>$login_id,'pincode'=>$pin));
           
             $u++;
           echo '<div class="courier col-lg-5 m-3" style="display:block" id="add'.$u.'" onclick="add('.$u.');">
                    <span id="c'.$u.'" style="display:none">'.$detail->company.'</span>
                    <span id="a'.$u.'" style="display:none">'.$detail->address.'</span>
                    <span id="n'.$u.'" style="display:none">'.$detail->name.'</span>    
                    <span id="p'.$u.'" style="display:none">'.$detail->phone.'</span>
                    <span id="ct'.$u.'" style="display:none">'.$detail->city.'</span>
                     <p> <b>Company :</b> '.$detail->company.'</p>
                    <p> <b>Contact Person :</b> '.$detail->name.'</p>
                    <p> <b>Contact No :</b> '.$detail->phone.'</p>
                    <p> <b>Address :</b> '.$detail->address.' '.$detail->city.', '.$detail->state.'- '.$detail->pincode.'</p>  
                  </div>';
        }  
        echo '</div> ';} else{ echo '<h4><span class="red">Not Found!</span></h4>';}        
    }
     public function draft() {        
        $post = $this->input->post();
        $post['login_id'] = $this->session->userdata('login_id');
        $post['count'] = implode(',',$post['count']);
        $post['width'] = implode(',',$post['width']);
        $post['length'] = implode(',',$post['length']);
        $post['height'] = implode(',',$post['height']);
        if($post['slab']=='B2B'){
           $post['inv'] = implode(',',$post['inv']);
            $post['n_value'] = implode(',',$post['n_value']);
        }      
        $post['date'] = date('Y-m-d');
        if($this->session->userdata('draft')){
          $this->supportmodel->update('draft',$post,$this->session->userdata('draft')->id);  
        }
        else { $this->supportmodel->insert('draft',$post); }
        $button = '<a href="'.base_url("all/draft").'" class="btn btn-primary">Done</a>';
         echo '<div class="modal-content">
              <div class="modal-header"><h4 class="modal-title"><strong> Order Info</strong></h4> </div>            
               <div class="modal-body">
                 <div class="row">
                    <div class="col-lg-12">    
                        <div class="form-group"><h6 class="text-center mb-3" style="color:green">Successfully Drafted</h6></div>
                    </div>                      
                  </div>    
               </div>
               <div class="modal-footer">'.$button.'</div>            
              </div>';
     }  
       
    private function get_xpress_mps($mode)
    {
        $row = $this->db->get('xpress_shipping_counter')->row();
    
        $next = $row->last_no + 1;
    
        $this->db->update('xpress_shipping_counter', ['last_no'=>$next]);
    
        if($mode == 'Air'){
            $prefix = 'MPA';
        }else{
            $prefix = 'MPS';
        }
    
        return $prefix . str_pad($next, 10, "0", STR_PAD_LEFT);
    }
    
    private function get_xpress_parent_awb($mode)
    {
        $row = $this->db->get('xpress_parent_awb_counter')->row();
    
        $next = $row->last_no + 1;
    
        $this->db->update('xpress_parent_awb_counter', ['last_no'=>$next]);
    
        if($mode == 'Air'){
            $prefix = '7167';
        }else{
            $prefix = '9169';
        }
    
        return $prefix . str_pad($next, 6, "0", STR_PAD_LEFT);
    }
}
