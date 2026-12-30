<?php
namespace App\Controllers\Admin;

use App\Libraries\ShipmentPurchaseQuote;
use App\Models\ShipmentSupportModel;
use App\Models\CustomerWeightRates;
use Config\Database;
use InvalidArgumentException;
use RuntimeException;
use Throwable;
use Exception;

class DtdcBookingRejected extends RuntimeException {}

class B2BShipmentBooking extends B2BAddOrder
{
    use ShipmentPurchaseQuote;
    private array $bookingInput=[];
    private object $user;
    private CustomerWeightRates $weight_rates;
    private array $dtdc_settings=[];
    private array $dtdc_availability=[];

    public function __construct()
    {
        parent::__construct();
        $this->supportmodel=new ShipmentSupportModel();
        $this->weight_rates=new CustomerWeightRates();
    }

    private function bookingPost($name=null,$unused=null)
    {
        return $name===null?$this->bookingInput:($this->bookingInput[$name]??null);
    }

    protected function getState($pin): array
    {
        $row=$this->supportmodel->search_col('pincodes','city,state',['pincode'=>$pin]);
        return ['city'=>$row->city??'','state'=>$row->state??''];
    }

    protected function curl_post($url,$token,$json,$header1='',$header2=''): array
    {
        $headers=['Content-Type: application/json','Accept: application/json'];
        if ($token) $headers[]='Authorization: '.$token;
        if ($header1) $headers[]=$header1;
        if ($header2) $headers[]=$header2;
        $ch=curl_init($url);
        curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>$json,CURLOPT_HTTPHEADER=>$headers,CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>10,CURLOPT_TIMEOUT=>40,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_SSL_VERIFYPEER=>true]);
        $raw=curl_exec($ch);
        curl_close($ch);
        return is_string($raw)?(json_decode($raw,true)?:[]):[];
    }

    protected function form_post($url,$token,$data): array
    {
        $ch=curl_init($url);
        curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>$data,CURLOPT_HTTPHEADER=>['Authorization: '.$token],CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>10,CURLOPT_TIMEOUT=>40,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_SSL_VERIFYPEER=>true]);
        $raw=curl_exec($ch);
        curl_close($ch);
        return is_string($raw)?(json_decode($raw,true)?:[]):[];
    }
    protected function sales_pincode_oda_applies($pincode, $serviceId, $customerId)
    {
        $record = $this->db
            ->select('oda, oda_allowed_customers, oda_blocked_customers')
            ->where('pincode', trim((string)$pincode))
            ->where('service_id', (int)$serviceId)
            ->get('sales_pincode')
            ->getRow();

        if (!$record || (int)$record->oda !== 1) return false;

        $allowed = json_decode((string)($record->oda_allowed_customers ?? ''), true);
        $blocked = json_decode((string)($record->oda_blocked_customers ?? ''), true);
        $allowed = is_array($allowed) ? array_map('strval', $allowed) : [];
        $blocked = is_array($blocked) ? array_map('strval', $blocked) : [];
        $customerId = (string)$customerId;

        if (in_array($customerId, $blocked, true)) return false;
        if (!empty($allowed) && !in_array($customerId, $allowed, true)) return false;

        return true;
    }

    private function load_dtdc_settings()
    {

                $this->dtdc_settings = [
            'environment'=>getenv('DTDC_ENVIRONMENT') ?: 'production',
            'customer_code'=>getenv('DTDC_CUSTOMER_CODE') ?: 'GL7894',
            'serviceability_url'=>'http://smarttrack.ctbsplus.dtdc.com/ratecalapi/PincodeApiCall',
            'demo_url'=>'https://demodashboardapi.shipsy.in/api/customer/integration/consignment/softdata',
            'production_url'=>'https://pxapi.dtdc.in/api/customer/integration/consignment/softdata',
            'timeout'=>40,
        ];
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

    protected static function retryableBookingError($message)
    {
        $credential = '(?:api[ -]?key|account|customer code|client code|credentials?|token|licen[cs]e|login)';
        $failure = '(?:invalid|inactive|blocked|expired|disabled|incorrect|suspended|missing|not configured)';
        $message = preg_replace('/^DTDC:\s*/i', '', trim($message));
        return preg_match("/\\b(?:$failure\\s+$credential|$credential\\s+(?:(?:is|are)\\s+)?$failure)\\b/i", $message)
            || preg_match('/^(?:unauthori[sz]ed|authentication failed)[.!]?$/i', $message)
            || strpos($message, 'DTDC request failed (HTTP 401)') === 0
            || strpos($message, 'DTDC request failed (HTTP 403)') === 0;
    }

    protected function blueDartWaybill(array $payload, $jwt)
    {
        $ch = curl_init('https://apigateway.bluedart.com/in/transportation/waybill/v1/GenerateWayBill');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_THROW_ON_ERROR),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json', 'JWTToken: '.$jwt],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 45
        ]);
        $raw = curl_exec($ch);
        curl_close($ch);
        return $raw === false ? null : json_decode($raw, true);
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
        $mapping = $this->db->get_where('dtdc_pincode', ['origin_city'=>strtoupper(trim($originCity)), 'pincode'=>(string)$destination])->getRow();
        if (!$mapping) throw new RuntimeException('DTDC origin-city/destination-pincode zone mapping is missing.');
        $surface = self::dtdc_service_type($mode) === 'GROUND EXPRESS';
        $rate = $this->db->get_where('dtdc_rate_card', ['service'=>$surface ? 'SFC' : 'DOX/Parcel', 'zone'=>$mapping->zone])->getRowArray();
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
            if (($row['success'] ?? null) === false && empty($row['reference_number'])) {
                throw new DtdcBookingRejected('DTDC: '.(is_scalar($reason) ? $reason : json_encode($reason)));
            }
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

    protected function dtdc_book(array $consignment, $vendorName, $mode)
    {
        $api = $this->db->get_where('b2b-partner', ['title'=>$vendorName])->getRow();
        if (!$api || empty($api->apikey)) throw new RuntimeException('DTDC API credentials are not configured.');
        $env = $this->dtdc_settings['environment'];
        if (!in_array($env, ['demo','production'], true)) throw new RuntimeException('Invalid DTDC environment.');
        $modeKey = strtoupper(trim($mode)) === 'AIR' ? 'air' : 'surface';
        $config = $this->db->get_where('vendor_config', ['vendor_name'=>$vendorName, 'mode'=>$modeKey])->getRow();
        $customerCode = $config->customer_code ?? $this->dtdc_settings['customer_code'];
        if ($env === 'production' && (!$customerCode || $customerCode === 'GL018')) throw new RuntimeException('Customer code missing for '.$vendorName);
        $consignment['customer_code'] = $customerCode;
        if (!empty($consignment['reference_number']) && $this->db->get_where('order_waybills', ['lrnum'=>$consignment['reference_number']])->getRow()) {
            throw new RuntimeException('DTDC: This manual LR already exists. Use Automatic for a new order.');
        }
        // The client order ID may be reused by a clone; DTDC needs a new booking reference.
        $consignment['customer_reference_number'] = substr($consignment['customer_reference_number'], 0, 80).'-'.bin2hex(random_bytes(8));
        $headers = ['api-key: '.$api->apikey];
        if (!empty($api->jwt)) $headers[] = 'x-access-token: '.$api->jwt;
        $response = $this->dtdc_request($this->dtdc_settings[$env.'_url'], ['consignments'=>[$consignment]], $headers);
        $booked = self::dtdc_parse_booking($response, $consignment['customer_reference_number']);
        if ($this->db->get_where('order_waybills', ['lrnum'=>$booked['lrnum']])->getRow()) {
            throw new RuntimeException('DTDC returned an LR that already exists. No new order was saved or wallet charged. Check the existing booking before retrying.');
        }
        return $booked;
    }

    protected function is_eway_bill_used($eway_no){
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



    protected function blueDartConfig($accountName, $serviceMode, $productCode, $columns = 'product_code,product_type,customer_code')
    {
        $mode = strtoupper(trim($serviceMode));
        $allowed = ['ROAD'=>['E'], 'SURFACE'=>['E'], 'AIR'=>['A','D'], 'DP'=>['D'], 'APEX'=>['A']];
        if (!isset($allowed[$mode])) return null;
        $codes = $allowed[$mode];
        if ($codes !== ['E'] && empty($productCode)) return null;
        if ($productCode !== null && $productCode !== '') {
            if (!in_array($productCode, $codes, true)) return null;
            $codes = [$productCode];
        }
        $rows = $this->db->select($columns)->where('vendor_name', trim($accountName))
            ->where('mode', $codes === ['E'] ? 'surface' : 'air')
            ->where_in('vendor_type', array_map(static function ($code) {
                return ['E'=>'SURFACE', 'D'=>'DP', 'A'=>'APEX'][$code];
            }, $codes))->limit(2)->get('vendor_config')->getResult();
        return count($rows) === 1 ? $rows[0] : null;
    }

    protected function bluedartAccountPrice($originZone, $destinationZone, $vendor, $pinTable, $customerId)
    {
        $products = ['E'=>'SURFACE', 'D'=>'DP', 'A'=>'APEX'];
        $code = $vendor->bluedart_product_code ?? '';
        if (!isset($products[$code])) return 0;
        $mode = $products[$code];
        $row = $this->db->from('bluedart_zone_price')
            ->where('mode', $mode)->where('zone', $originZone)->where('status', 1)
            ->group_start()->where('login_id', $customerId)->or_where('login_id', null)->group_end()
            ->group_start()
                ->where('vendor_id', $vendor->id)
                ->or_where('vendor_id', null)
            ->group_end()
            ->order_by('vendor_id IS NULL', 'ASC', false)
            ->order_by('login_id IS NULL', 'ASC', false)
            ->limit(1)->get()->getRow();
        return (float)($row->{$destinationZone} ?? 0);
    }

    public function price($zone1, $zone2, $panel, $table, $login)
    {
        $panel = trim(preg_replace('/\s+/', ' ', $panel));
        
        if ($panel == 'bluedart_air') {
            $panel = 'Bluedart Air';
        } elseif ($panel == 'bluedart_surface') {
            $panel = 'Bluedart Surface';
        } 
      
        $row = $this->supportmodel->search($table, [
            'zone'     => $zone1,
            'panel'    => $panel,
            'login_id' => $login
        ]);
    
         // fallback (default rate)
        // if (!$row) {
        //     $row = $this->supportmodel->search($table, [
        //         'zone'     => $zone1,
        //         'panel'    => $panel,
        //         'login_id' => ''
        //     ]);
        // }
        
        if (!$row) {
            $this->db->where('zone', $zone1);
            $this->db->where('panel', $panel);
            $this->db->where('login_id IS NULL', null, false);
            $row = $this->db->get($table)->getRow();
        }
    
        if (!$row) {
            return 0;
        }
    
        if (!isset($row->$zone2)) {
            return 0;
        }
    
        return (float)$row->$zone2;
    }
    

    public function getRateModifierByServiceCustomer($service_id, $customer_id)
    {
        $today = date('Y-m-d');
        $this->db->select('
            rm.*,
            c.id AS charge_id,
            c.name AS charge_name,
            c.rate_type,
            c.is_gst_applicable,
            c.is_fsc_applicable_sales,
            c.apply_on_order_creation
        ');
        $this->db->from('rate_modifier rm');
        $this->db->join('charge c', 'c.id = rm.charge_id', 'left');

        $this->db->where('rm.status', 1);
        $this->db->where('c.apply_on_order_creation', 1);
        $this->db->where_in('rm.billing_type', ['SALE', 'BOTH']);
        $this->db->where('rm.effective_from <=', $today);
        $this->db->where('FIND_IN_SET('.(int)$service_id.', rm.service_id) > 0',null,false);
        // customer specific OR default customer
        $this->db->group_start();
            $this->db->where('FIND_IN_SET('.(int)$customer_id.', rm.customer_id) > 0',null,false);
            $this->db->or_where('rm.customer_id', '');
            $this->db->or_where('rm.customer_id IS NULL', null, false);
        $this->db->group_end();
        $modifiers = $this->db->get()->getResult();

        // Override defaults per charge, retaining all slabs at the selected level.
        $customerCharges = [];
        foreach ($modifiers as $modifier) {
            $customers = array_map('trim', explode(',', (string) $modifier->customer_id));
            if (in_array((string) $customer_id, $customers, true)) {
                $customerCharges[(string) $modifier->charge_id] = true;
            }
        }

        $applicable = array_filter($modifiers, function ($modifier) use ($customerCharges, $customer_id) {
            $customers = array_map('trim', explode(',', (string) $modifier->customer_id));
            $assigned = in_array((string) $customer_id, $customers, true);
            $default = trim((string) $modifier->customer_id) === '';
            return $assigned || ($default && !isset($customerCharges[(string) $modifier->charge_id]));
        });

        $selected = [];
        $handlingSlabs = [];
        foreach ($applicable as $index => $modifier) {
            if (stripos($modifier->charge_name, 'HANDLING') !== false) {
                $handlingSlabs[$index] = $modifier;
                continue;
            }
            $chargeId = (int) $modifier->charge_id;
            $current = $selected[$chargeId] ?? null;
            if (!$current || [$modifier->effective_from, (int) $modifier->id]
                > [$current['rule']->effective_from, (int) $current['rule']->id]) {
                $selected[$chargeId] = ['index' => $index, 'rule' => $modifier];
            }
        }
        foreach ($selected as $entry) {
            $handlingSlabs[$entry['index']] = $entry['rule'];
        }
        ksort($handlingSlabs);
        return array_values($handlingSlabs);
    }

    /* ---------- Min Max HELPER ---------- */
    public function checkMinMaxValue($value, $min = 0.00, $max = 0.00)
    {
        if ($min > 0 && $value < $min) {
            return (float)$min;
        }

        if ($max > 0 && $value > $max) {
            return (float)$max;
        }

        return $value;
    }
    
    public function getVendorsByService($id)
    {
        $service = $this->db
            ->where('id', $id)
            ->where('status', 1)
            ->get('service')
            ->getRow();

        if (!$service || empty($service->vendor)) {
            return [];
        }

        $vendor_ids = array_map('intval', explode(',', $service->vendor));

        $vendors = $this->db
            ->where_in('id', $vendor_ids)
            ->where('status', 1)
            ->get('vendor')
            ->getResult();

  
        foreach ($vendors as $v) {
            $v->service_mode = $service->mode;
            if (stripos($v->name, 'Bluedart') !== false) {
                $productCode = null;
                if (in_array(strtoupper(trim($service->mode)), ['AIR','DP','APEX'], true)) {
                    $productCode = ['DP'=>'D','APEX'=>'A'][strtoupper(trim((string)($v->air_service ?? '')))] ?? null;
                }
                $config = $this->blueDartConfig($v->name, $service->mode, $productCode, 'product_code');
                $v->bluedart_product_code = $config->product_code ?? null;
                if ($config) {
                    $prefix = ['E'=>'surface','D'=>'dp','A'=>'apex'][$config->product_code];
                    $hasMinimum = isset($v->{$prefix.'_min_weight'}) || isset($v->{$prefix.'_min_freight'});
                    if ($hasMinimum) {
                        $v->min_weight = (float)($v->{$prefix.'_min_weight'} ?? 0);
                        $v->min_freight = (float)($v->{$prefix.'_min_freight'} ?? 0);
                    }
                }
            }
        }

        return $vendors;
    }
    
    

    private function get_xpress_mps($mode)
    {
        if (strtoupper(trim((string)$mode)) !== 'SURFACE') {
            throw new RuntimeException('XpressBees MPS numbers are configured for Surface only.');
        }

        $seriesStart = 53952360361001;
        $seriesEnd = 53952360399999;
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $row = $this->db->get('xpress_shipping_counter')->getRow();
            if (!$row) {
                throw new RuntimeException('XpressBees Surface MPS counter is not configured.');
            }

            $lastNo = (int)$row->last_no;
            $next = max($lastNo + 1, $seriesStart);
            if ($next > $seriesEnd) {
                throw new RuntimeException('XpressBees Surface MPS series is exhausted.');
            }

            // Compare-and-swap prevents two simultaneous bookings from reusing a number.
            $this->db->where('id', $row->id)->where('last_no', $lastNo)
                ->update('xpress_shipping_counter', ['last_no'=>$next]);
            if ($this->db->affected_rows() > 0) {
                return 'MPS' . $next;
            }
        }

        throw new RuntimeException('Could not reserve the next XpressBees Surface MPS number. Please retry booking.');
    }
    

    public function client_save_order()
    {
        try {
            $input=$this->masterPost();
            $login=(int)($input['client_id']??0);
            $user=$this->supportmodel->search('registration',['id'=>$login,'status'=>1]);
            $pickup=$this->supportmodel->search('pickup',['id'=>(int)($input['pickup']??0),'login_id'=>$login]);
            $consignee=$this->supportmodel->search('address',['id'=>(int)($input['customer_id']??0),'login_id'=>$login]);
            if (!$user||!$pickup||!$consignee) throw new InvalidArgumentException('Select customer, pickup point and consignee address.');
            foreach (['weight','count','length','width','height','qty','n_value','inv','ewaybill','order_id'] as $key) {
                if (!is_array($input[$key]??null)||!$input[$key]) throw new InvalidArgumentException('Complete package and invoice details.');
                foreach ($input[$key] as $value) if (!is_scalar($value)) throw new InvalidArgumentException('Invalid package details.');
                $input[$key]=array_values($input[$key]);
            }
            $groups=count($input['count']);
            foreach (['weight','length','width','height'] as $key) if (count($input[$key])!==$groups) throw new InvalidArgumentException('Package dimensions do not match.');
            foreach (['weight','count','length','width','height','qty','n_value'] as $key) foreach ($input[$key] as $value) if (!is_numeric($value)||(float)$value<=0||!is_finite((float)$value)) throw new InvalidArgumentException('Enter valid package and invoice values.');
            if (array_sum($input['count'])!=array_sum($input['qty']) || count($input['inv'])!==count($input['n_value']) || count($input['ewaybill'])!==count($input['inv'])) throw new InvalidArgumentException('Package or invoice quantities do not match.');
            foreach ($input['inv'] as $i=>$invoice) {
                if (!trim((string)$invoice)||((float)$input['n_value'][$i]>50000&&!trim((string)$input['ewaybill'][$i]))) throw new InvalidArgumentException('Invoice number and required e-waybill are missing.');
            }
            if (empty(trim((string)($input['description']??'')))) throw new InvalidArgumentException('Enter product description.');
            $input['pincode1']=(string)$pickup->pincode;$input['pincode2']=(string)$consignee->pincode;
            $input['name']=$consignee->name;$input['company']=$consignee->company;$input['phone']=$consignee->phone;$input['city']=$consignee->city;$input['state']=$consignee->state;$input['address']=$consignee->address;
            $input['weight_slab']=$input['weight'];$input['order_id']=implode(',',$input['order_id']);
            $input['mode']=$input['d_mode']??'Prepaid';$input['cod_amount']=$input['mode']==='COD'?(float)($input['amount']??0):0;
            if ($input['mode']==='COD'&&$input['cod_amount']<=0) throw new InvalidArgumentException('Enter valid COD amount.');
            $input['amount']=$input['cod_amount'];$input['invoice']=array_sum($input['n_value']);
            $input=$this->normalizeBookingContact($input,$user);
            $input['slab']='B2B';$input['coupan']='';$input['hsn']=$input['hsn']??'';
            $selectedService=(int)($input['service_id']??0);
            if (!$selectedService) throw new InvalidArgumentException('Select a shipping service.');
            $file=$this->request->getFile('inv_copy');
            if (!$file || !$file->isValid() || $file->getSize()>2048000 || !in_array($file->getMimeType(),['image/jpeg','image/png','application/pdf'],true)) {
                throw new InvalidArgumentException('Upload a valid invoice PDF, JPG or PNG up to 2 MB.');
            }
            $quotes=$this->quoteServices($input,$user);
            $quote=$quotes[$selectedService]??null;
            if (!$quote) throw new InvalidArgumentException('No serviceable vendor rate is available for the selected service.');
            $this->user=$user;
            $this->bookingInput=array_merge($input,$quote);
            $this->bookingInput['dtdc_commodity_id']=$input['dtdc_commodity_id']??'';
            if ($this->bookingInput['dtdc_commodity_id']) {
                $product=$this->supportmodel->search('dtdc_product_types',['commodity_id'=>$this->bookingInput['dtdc_commodity_id'],'status'=>1]);
                if ($product) $this->bookingInput['description']=$product->product_name;
            }
            if ($user->wallet==='Prepaid') {
                $balance=(float)$this->supportmodel->wallet(['login_id'=>$user->id,'status'=>'Confirm']);
                if ($balance+(float)($user->capping??0)<(float)$quote['total']) throw new InvalidArgumentException('Insufficient wallet balance.');
            }
            ob_start();
            try {
                $this->bookSelectedService();
                return $this->response->setBody(ob_get_clean());
            } catch(Throwable $error) {
                ob_end_clean();
                log_message('error','Admin shipment booking could not be completed.');
                return $this->response->setBody('<div class="modal-content"><div class="modal-body">Booking could not be completed. Check the carrier booking status before retrying.</div><div class="modal-footer"><button class="btn btn-default" data-dismiss="modal">Close</button></div></div>');
            }
        } catch (Throwable $e) {
            $message=$e instanceof InvalidArgumentException?$e->getMessage():'Unable to calculate shipment rates.';
            return $this->response->setBody('<div class="modal-content"><div class="modal-body">'.esc($message).'</div><div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Close</button></div></div>');
        }
    }

    protected function quoteServices(array $post,object $user,bool $includeUnavailable=false): array
    {
        $pincode1=$post['pincode1'];$pincode2=$post['pincode2'];
        $mode=$post['mode'];$shipment_mode=strtoupper($mode);$insurance=strtoupper($post['insurance']??'No');
        $invoice_value=(float)$post['invoice'];$cod_amount=(float)$post['cod_amount'];$appointment_base_delhivery=$post['abd']??'No';
        $width=$post['width'];$length=$post['length'];$height=$post['height'];$count=$post['count'];$actual_weight_arr=$post['weight'];
        $customerSlabs=$this->weight_rates->for_customer($user->id);
        $zones=$this->supportmodel->getSaleZonesByPincode($pincode1,$pincode2);
        $quotes=[];$purchaseCity=$this->getState($pincode1)['city'];
        foreach ($this->supportmodel->show_condition('service','ASC',['status'=>1,'id'=>(int)$post['service_id']]) as $service) {
            $zone1=$zone2='';$origin_edl=$destination_edl='N';$origin_state=$destination_state='';
            foreach ($zones as $z) {
                if ((int)$z->service_id!==(int)$service->id) continue;
                if ($z->pincode==$pincode1) {$zone1=$z->sale_zone;$origin_state=strtoupper(trim($z->state));$origin_edl=$this->sales_pincode_oda_applies($pincode1,$service->id,$user->id)?'Y':'N';}
                if ($z->pincode==$pincode2) {$zone2=$z->sale_zone;$destination_state=strtoupper(trim($z->state));$destination_edl=$this->sales_pincode_oda_applies($pincode2,$service->id,$user->id)?'Y':'N';}
            }
            if (!$zone1||!$zone2) continue;
            $cs=$this->supportmodel->customerServiceGet($service->id,$user->id);
            if (!$cs) continue;
            $rate=$this->price($zone1,$zone2,$service->name,'matrix',$user->id);
            if ($rate<=0) continue;
            $divisor=(float)$cs->divisor>0?(float)$cs->divisor:5000;
            $volumetric_weight_arr=[];
            foreach ($count as $i=>$qty) $volumetric_weight_arr[]=(float)$length[$i]*(float)$width[$i]*(float)$height[$i]*(float)$qty/$divisor;
            $actual_weight=max(array_sum($actual_weight_arr),array_sum($volumetric_weight_arr));
            $purchaseInput=$post;
            $purchaseInput['state']=$destination_state;
            $purchaseInput['volumetric_weight']=$volumetric_weight_arr;
            $serviceQuote=$this->serviceFreightQuote($service,$user->id,$actual_weight,$rate,$cs,$customerSlabs,$purchaseInput,$purchaseCity);
            $bookable=!empty($serviceQuote['rows']);
            if (!$bookable&&!$includeUnavailable) continue;
            $displayVendors=$bookable?array_column($serviceQuote['rows'],'vendor'):$this->getVendorsByService($service->id);
            if (!$bookable&&(!$displayVendors||!array_filter($displayVendors,static fn($vendor)=>!(stripos($vendor->name,'Xpressbees')!==false&&strtoupper(trim($service->mode))==='AIR')))) continue;
            $availabilityMessage=$bookable?'':'Purchase rate unavailable. Booking unavailable.';
            $dtdcOnly = $bookable&&count(array_filter($serviceQuote['rows'],static fn($entry)=>$entry['dtdc'])) === count($serviceQuote['rows']);
            $dtdcTat = null;
            if ($dtdcOnly) {
                try {
                    $this->load_dtdc_settings();
                    $availability=$this->dtdc_serviceability($pincode1,$pincode2,$service->mode,strtoupper($mode)==='COD');
                    $dtdcTat=$availability['tat']??null;
                } catch (Throwable $e) {
                    if (!$includeUnavailable) continue;
                    $bookable=false;
                    $availabilityMessage='DTDC serviceability could not be confirmed. Booking unavailable.';
                }
            }
            $charged_weight=$serviceQuote['weight'];$freight=$serviceQuote['freight'];$fuel_percent=(float)$cs->fuel_percent;
            $modifiers=$this->getRateModifierByServiceCustomer($service->id,$user->id);
            $addon_total=0;$gst_base=$freight;$fsc_base=$freight;$charges_list=[];$applied_modifier_charges=[];
            $green_charge=$oda=$rov=$docket=$handling_charge=$charge=$charge_amount=0;$handling_applied=false;
            $mode_based=['DIA','TDD','CRITICAL ( PASSPORT)','NFO','TBB(TOPAY)','COD','DOD'];
            $ras_states=array_map('strtoupper',['Bihar','Jharkhand','Orissa','Odisha','Kerala','J&K','Jammu & Kashmir','Leh','Ladakh']);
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
                elseif (in_array(strtoupper(trim($charge_name)), ['PSS', 'EFSS'], true) && $m->percentage_on_freight > 0) {
                    $charge = $freight * $m->percentage_on_freight / 100;
                } else {
                   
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

            $quotes[$service->id]=[
                'service_id'=>$service->id,'panel'=>$service->name,'service_mode'=>$service->mode,'total'=>$grand_total,
                'cweight'=>round($charged_weight,2),'freight'=>$freight,'fsc'=>$fuel_charge,'gst'=>$gst,'rov'=>$rov,
                'docket'=>$docket,'cod'=>$cod_amount,'rate'=>round($rate,2),'green'=>$green_charge,'oda'=>$oda,'handling'=>$handling_charge,'abc'=>0,'fm'=>0,
                'rate_modifier_charges'=>json_encode($applied_modifier_charges),'volumetric_weight'=>$volumetric_weight_arr,
                'vendors'=>array_map(static fn($vendor)=>$vendor->name,$displayVendors),
                'bookable'=>$bookable,
                'availability_message'=>$availabilityMessage,
                'charges'=>$charges_list,
                'origin_zone'=>$zone1,'destination_zone'=>$zone2,
                'min_charge'=>(float)($serviceQuote['slabs'][0]['rate']??($cs->min_charge>0?$cs->min_charge:300)),
                'delivery_tat'=>$dtdcTat,
            ];
        }
        return $quotes;
    }

private function bookSelectedService() {
        
        $slab = $this->bookingPost('slab');
        $mode = $this->bookingPost('mode');
        $post['login_id'] = $this->user->id;    
        $post['pickup'] = $this->bookingPost('pickup');
        $post['count'] = implode(',',$this->bookingPost('count'));
        $post['length'] = implode(',',$this->bookingPost('length'));
        $post['height'] = implode(',',$this->bookingPost('height'));
        $post['width'] = implode(',',$this->bookingPost('width'));        
        $post['order_id'] = $this->bookingPost('order_id');        
        $post['date'] = date('Y-m-d H:i:s');
        $rate_modifier_charges = $this->bookingPost('rate_modifier_charges', false);
        $decoded_modifier_charges = json_decode($rate_modifier_charges, true);
        $post['rate_modifier_charges'] = is_array($decoded_modifier_charges)
            ? json_encode($decoded_modifier_charges)
            : '[]';

        $service_name   = trim($this->bookingPost('panel'));
        $charged_weight = (float)$this->bookingPost('cweight');
        $freight        = (float)$this->bookingPost('freight');
        $fsc      = (float)$this->bookingPost('fsc');
        $docket   = (float)$this->bookingPost('docket');
        $handling = (float)$this->bookingPost('handling');
        $green    = (float)$this->bookingPost('green');
        $cod      = (float)$this->bookingPost('cod');
        $rov      = (float)$this->bookingPost('rov');

        $post['insurance'] = $this->bookingPost('insurance');
        if($post['insurance']=='Yes'){ $rov_insurance=false;}else{ $rov_insurance=true;}
        $msg ='';
        $pickway =$this->supportmodel->find('pickup',$post['pickup']);
        $discount=0;
        $coupan = $this->bookingPost('coupan');
        $onum1 = $this->supportmodel->getRows('coupan',array('login_id'=>$this->user->id,'code'=>$coupan));
        $offer = $this->supportmodel->search('payment_code',array('code'=>$coupan,'status'=>'Booking'));
        $total1 = round($this->bookingPost('total'),2);
        //$service = $this->db->where('name', $service_name)->where('status', 1)->get('service')->getRow();
       
        $service_id = $this->bookingPost('service_id'); 
        
        $customerOdaEligible = $this->sales_pincode_oda_applies(
            $this->bookingPost('pincode1'), $service_id, $post['login_id']
        ) || $this->sales_pincode_oda_applies(
            $this->bookingPost('pincode2'), $service_id, $post['login_id']
        );
        if (!$customerOdaEligible && (float)$this->bookingPost('oda') > 0) {
            echo '<div class="modal-content"><div class="modal-header"><h4 class="modal-title">ODA Eligibility Changed</h4>'
                . '<button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button></div>'
                . '<div class="modal-body">ODA is not applicable to this customer for the selected pincode. Please refresh the rates before booking.</div>'
                . '<div class="modal-footer"><button type="button" class="btn btn-primary" data-dismiss="modal">Close</button></div></div>';
            return;
        }
        
        $origin_edl = 'N';
        $destination_edl = 'N';  
        
        $get_service_mode =  $this->supportmodel->search_col('service','mode',['id' => $service_id, 'status'=>1]);
        $cs =  $this->supportmodel->customerServiceGet($service_id,$this->user->id);
        if (!$cs || !$get_service_mode) throw new InvalidArgumentException('Service charges changed. Recalculate the rate.');
   
        $divisor    = $cs->divisor ?: 5000;
        $min_weight = (float)$cs->min_weight;
        
        $min_charge = (float)$cs->min_charge;
        $fuel_percent = (float) $cs->fuel_percent;

         $min_charge =  ($cs->min_charge > 0) ? $cs->min_charge  : 300;
       
        $vendor_price = 0;
        $vendor_rate = 0;

        $rankedVendors = [];
        $vendors_list = $this->getVendorsByService($service_id);
     
        $dtdcFailure = '';
        $xpressBeesAirBlocked = false;
        
        if(count($vendors_list) > 0){
        /* ================= VENDOR SELECTION ================= */

        $count = $this->bookingPost('count');
        $actual_weight_arr     = $this->bookingPost('weight');
        $volumetric_weight_arr = $this->bookingPost('volumetric_weight');
        
        $width  = $this->bookingPost('width');
        $length = $this->bookingPost('length');
        $height = $this->bookingPost('height');

        $purchaseInput = (array)$this->bookingPost();
        $purchaseInput['weight'] = $purchaseInput['weight_slab'] ?? $purchaseInput['weight'] ?? [];
        foreach ($this->supportmodel->getSaleZonesByPincode($purchaseInput['pincode1'], $purchaseInput['pincode2']) ?: [] as $zone) {
            if ($zone->service_id == $service_id && $zone->pincode == $purchaseInput['pincode2']) {
                $purchaseInput['state'] = $zone->state;
                break;
            }
        }
        foreach ($vendors_list as $vendor) {
            if (stripos($vendor->name, 'Xpressbees') !== false
                && strtoupper(trim((string)$get_service_mode->mode)) === 'AIR') {
                $xpressBeesAirBlocked = true;
                continue;
            }

            if (stripos($vendor->name, 'DTDC') !== false) {
                try {
                    if ($slab !== 'B2B') throw new RuntimeException('DTDC is supported here for B2B only.');
                    $this->load_dtdc_settings();
                    $product = $this->db->get_where('dtdc_product_types', ['commodity_id'=>$this->bookingPost('dtdc_commodity_id'), 'status'=>1])->getRow();
                    if (!$product) throw new RuntimeException('Select an active DTDC product category.');
                    if ((string)$product->product_name !== (string)$this->bookingPost('description')) throw new RuntimeException('Please select the DTDC product again.');
                    if (!$pickway || (string)$pickway->login_id !== (string)$post['login_id']) throw new RuntimeException('Invalid DTDC pickup point.');
                    if ((string)$pickway->pincode !== (string)$this->bookingPost('pincode1')) throw new RuntimeException('Pickup pincode changed. Recalculate the shipment rate.');
                    $candidatePayload = self::dtdc_payload((array)$this->bookingPost(), $pickway, $product, $get_service_mode->mode);
                    $this->dtdc_serviceability($pickway->pincode, $this->bookingPost('pincode2'), $get_service_mode->mode, (float)$candidatePayload['cod_amount'] > 0);
                    $volume = 0;
                    $div = strtoupper($get_service_mode->mode) === 'AIR' ? (float)$vendor->air_divisor : (float)$vendor->sfc_divisor;
                    if ($div <= 0) $div = 5000;
                    foreach ($candidatePayload['pieces_detail'] as $piece) $volume += $piece['length']*$piece['width']*$piece['height']/$div;
                    $quote = $this->dtdc_quote($pickway->city, $this->bookingPost('pincode2'), $get_service_mode->mode, max((float)$candidatePayload['weight'], $volume, (float)$vendor->min_weight));
                    $dtdcFreight = max($quote['freight'], (float)$vendor->min_freight);
                    $dtdcTotal = round($dtdcFreight * (1 + $quote['fuel_percent']/100), 2);
                    $rankedVendors[] = ['vendor'=>$vendor, 'cost'=>$dtdcTotal, 'payload'=>$candidatePayload];
                } catch (Exception $e) {
                    $dtdcFailure = $e->getMessage();
                }
                continue;
            }
         
            $vendor_total = $this->vendorMatrixCost($vendor, $post['login_id'], $charged_weight, $purchaseInput);
            if ($vendor_total === null) continue;
            $rankedVendors[] = ['vendor'=>$vendor, 'cost'=>$vendor_total];
            }
        }

        usort($rankedVendors, static function ($a, $b) {
            return ($a['cost'] <=> $b['cost']) ?: ($a['vendor']->id <=> $b['vendor']->id);
        });
        $check['vendor_name'] = $rankedVendors[0]['vendor']->name ?? '';
        if (!$check['vendor_name']) {

            $msg = '<p class="text-danger fw-bold text-center">
                        No suitable vendor found for this shipment.<br>'.esc($xpressBeesAirBlocked ? 'XpressBees Air service is not available under the current contract.' : $dtdcFailure).'<br>
                        Please try another service or contact support.
                    </p>';

            $button = '<button type="button" class="btn btn-secondary" data-dismiss="modal">
                            Close
                    </button>';

            echo '
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><strong>Order Info</strong></h4>
                    <button type="button" class="btn-close" data-dismiss="modal"></button>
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
                 $cnum = $this->supportmodel->getRows('order_waybills',array('login_id'=> $this->user->id));
                 $bnum = $this->supportmodel->getRows('b2c_waybills',array('login_id'=> $this->user->id));
                 if($cnum>0 || $bnum>0){$discount = 0;}                  
                }
            }            
         }
        $width = $this->bookingPost('width');
        $length = $this->bookingPost('length'); 
        $height = $this->bookingPost('height');
        $count = $this->bookingPost('count');
        if($slab=='B2B'){
           
            $chk_wgt = $this->bookingPost('weight_slab');
            $post['weight_slab'] = implode(',', $this->bookingPost('weight_slab'));  
             $post['weight'] = array_sum($this->bookingPost('weight_slab'));   
            $lrtype = $this->bookingPost('ltype');
            $post['description'] = $this->bookingPost('description');    
            $post['ewaybill'] = implode(',',$this->bookingPost('ewaybill'));
            $post['n_value'] = implode(',',$this->bookingPost('n_value'));
            $post['inv'] = implode(',',$this->bookingPost('inv'));
            $post['seller_gst_tin'] = $this->bookingPost('seller_gst_tin');
            $post['consignee_gst_tin'] = $this->bookingPost('consignee_gst_tin');        
            $post['hsn'] = $this->bookingPost('hsn');

            $eway_numbers = array_values(array_filter(array_map(
                'trim',
                (array)$this->bookingPost('ewaybill')
            ), function($value){
                return $value !== '';
            }));

            if (count($eway_numbers) !== count(array_unique($eway_numbers))) {
                echo '<div class="ewaybill-order-error">Duplicate E-Way Bill numbers are not allowed in the same order.</div>';
                return;
            }

            foreach ($eway_numbers as $eway_number) {
                if ($this->is_eway_bill_used($eway_number)) {
                    echo '<div class="ewaybill-order-error">E-Way Bill '.esc($eway_number).' is already assigned to another order.</div>';
                    return;
                }
            }
            $post['awb_status']='Manifested';
            $post['panel'] = $check['vendor_name'];  
            $post['service_id'] = $service_id;
           
            $post['topay']=$post['ftopay']=$post['job_id']='';
            if(!empty($this->bookingPost('lr'))){  $post['lrnum'] = $this->bookingPost('lr');   }
           
            if($mode=='To-Pay'){ $post['d_mode']='CoD'; $post['topay']='Yes';}
            else if($mode=='Franchise-ToPay'){ $post['d_mode']='CoD'; $post['ftopay']='Yes';}
            else if($mode=='COD'){ $post['d_mode']='CoD';}
            else {$post['d_mode']=$mode;}      
           
            $new['name'] = $this->bookingPost('name');
            $new['company'] = $this->bookingPost('company');
            $new['pincode'] = $this->bookingPost('pincode2');
            $new['phone'] = $this->bookingPost('phone');
            $new['city'] = $this->bookingPost('city');
            $new['state'] = $this->bookingPost('state');
            $new['address'] = $this->bookingPost('address');
            $new['login_id'] = $post['login_id'];
            $num = $this->supportmodel->getRows('address',$new);
            if($num==0){ $post['customer_id'] = $this->supportmodel->insert('address',$new);  }
            else {$data = $this->supportmodel->search_col('address','id',$new); $post['customer_id']= $data->id;  }  
           
            if($post['d_mode']=='Prepaid'){$post['amount']=0; $post['topay']=$post['ftopay']='';}
            else{  $post['amount'] = $this->bookingPost('amount');}
           
            $post['total']  = $post['lastpay']  = round($this->bookingPost('total'),2);
            $post['gst'] = round($this->bookingPost('gst'),2);
            $post['cweight'] = $this->bookingPost('cweight');
            $post['fsc'] = round($this->bookingPost('fsc'),2);
            $post['freight'] = round($this->bookingPost('freight'),2);
            $post['cod'] = round($this->bookingPost('cod'),2);
            if(!empty($this->bookingPost('profit'))){$post['profit'] = round($this->bookingPost('profit'),2); } else{$post['profit']=0;}
            $post['handling'] = round($this->bookingPost('handling'),2);
            $post['rate'] = $this->bookingPost('rate');
            $post['rov'] = round($this->bookingPost('rov'),2);
            $post['docket'] =$this->bookingPost('docket');
            $post['oda'] = round($this->bookingPost('oda'),2);
            $post['fm'] = round($this->bookingPost('fm'),2);
            $post['abc'] = round($this->bookingPost('abc'),2);
            $post['green'] = round($this->bookingPost('green'),2);
        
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

            $upload1='';
            $upload=$this->request->getFile('inv_copy');
            if (!$upload || !$upload->isValid() || $upload->getSize()>2048000 || !in_array($upload->getMimeType(),['image/jpeg','image/png','application/pdf'],true)) {
                echo '<div class="modal-content"><div class="modal-body">Upload a valid invoice JPG, PNG or PDF up to 2 MB.</div><div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Close</button></div></div>';
                return;
            }
            $mime=$upload->getMimeType();
            $file=$upload->getRandomName();
            $upload->move(FCPATH.'uploads/lr_copy',$file);
            $post['inv_copy']=$file;
            $invoicePath=FCPATH.'uploads/lr_copy/'.$file;
            if(!empty($this->bookingPost('email'))){ $email = $this->bookingPost('email');} else{$email = $this->user->email;}
     
            $bookingError = 'No active vendor account is available.';
            foreach ($rankedVendors as $candidate) {
                $account = $candidate['vendor'];
                $rejected = false;
                if (!$this->db->where(['id'=>$account->id, 'status'=>1])->count_all_results('vendor')) continue;
                $post['panel'] = $check['vendor_name'] = $account->name;
                $dtdcPayload = $candidate['payload'] ?? null;

                try {
                    if (stripos($check['vendor_name'], 'DTDC') !== false) {
                        try {
                            $booked = $this->dtdc_book($dtdcPayload, $check['vendor_name'], $get_service_mode->mode);
                            $post['description'] = $dtdcPayload['description'];
                            $post['weight'] = $dtdcPayload['weight'];
                            $post['cweight'] = $booked['cweight'];
                            $post['lrnum'] = $post['job_id'] = $dlr = $booked['lrnum'];
                            $post['waybills'] = $booked['waybills'];
                            $post['status'] = 'Complete';
                            $msg = '<h6 class="text-center mb-3" style="color:green">Successfully Added DTDC Order</h6>';
                            $button = '<a href="'.site_url($this->bookingReturnPath()).'" class="btn btn-primary">OK</a>';
                        } catch (Exception $e) {
                            $post['job_id'] = '';
                            $rejected = $e instanceof DtdcBookingRejected;
                            $bookingError = $e->getMessage();
                        }
                    } elseif (stripos($check['vendor_name'], 'Bluedart') !== false) {

                        if(!empty($this->bookingPost('email'))){ $email = $this->bookingPost('email');} else{$email = $this->user->email;}

                        $dimensions=[];
                        for($i=0;$i<sizeof($width);$i++){
                            $dime=array('Breadth'=>(float)$width[$i],'Height'=>(float)$height[$i], 'Length'=>(float)$length[$i], 'Count'=> intval($count[$i])) ;
                            array_push($dimensions, $dime);
                        }
                        $post['insurance'] = $this->bookingPost('insurance');
                        if($post['insurance']=='Yes'){$insu='C';}else{$insu='O';}
                        $micro_date = microtime();
                        $date_array = explode(" ",$micro_date);
                        $picktime = $date_array[1]*1000;
                            $api = $this->supportmodel->search_col('b2b-partner', 'apikey,username,jwt', ['title' => $account->name]);
                            if (empty($api->apikey) || empty($api->username) || empty($api->jwt)) {
                                $bookingError = 'Blue Dart credentials missing for '.$account->name;
                                continue;
                            }
                            $config = $this->blueDartConfig($account->name, $get_service_mode->mode, $account->bluedart_product_code);
                            if (empty($config->product_code) || empty($config->customer_code)) {
                                $bookingError = 'Blue Dart product configuration missing for '.$account->name;
                                continue;
                            }
                            $ProductCode = $config->product_code;
                            $ProductType = $config->product_type;
                            $customerCode = $config->customer_code;
                            $apiType = $account->api_type ?: (strcasecmp(trim($account->name), 'Bluedart Surface') === 0 ? 'T' : 'S');
                            $originCode = $account->origin_code ?: 'BOM';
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
                                    'RegisterPickup'=>false, // Pickup is submitted separately after the order is saved.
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

                            $output = $this->blueDartWaybill($params, $api->jwt);
                            $result = $output['GenerateWayBillResult'] ?? [];
                            if (!empty($result['AWBNo'])) {
                                $post['status'] = 'Complete';
                                $dlr = $post['lrnum'] = $result['AWBNo'];
                                $post['job_id'] = ($result['DestinationArea'] ?? '').' / '.($result['DestinationLocation'] ?? '');
                                $post['waybills'] = implode(',', array_column($result['MPSDetails'] ?? [], 'MPSNumber'));
                                $msg = '<h6 class="text-center mb-3" style="color:green">Successfully Added Order</h6>';
                                $button = '<a href="'.site_url($this->bookingReturnPath()).'" class="btn btn-primary">OK</a>';
                            } else {
                            $error = $output['error-response'][0] ?? [];
                            $rejected = filter_var($result['IsError'] ?? false, FILTER_VALIDATE_BOOLEAN) || !empty($error['Status'][0]['StatusInformation']);
                            $bookingError = $result['Status'][0]['StatusInformation'] ?? $error['Status'][0]['StatusInformation']
                                ?? $error['msg'] ?? 'Blue Dart booking status is unknown. Verify the booking reference before retrying.';
                            }
                    }
                    else if(stripos($check['vendor_name'], 'Critical')!==false){

                        $dimensions=[];
                        for($i=0;$i<sizeof($width);$i++){
                            $w = $length[$i]*$width[$i]*$height[$i]/4500;
                            $dime=array(
                                    'ProductCode'=>$this->bookingPost('hsn'),
                                    'ProductDescription'=>$this->bookingPost('description'),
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
                        $api = $this->supportmodel->search_col('b2b-partner','apikey,username',array('title'=>$account->name));
                        if (empty($api->username)) {
                            $bookingError = 'Critical Log credentials missing for '.$account->name;
                            continue;
                        }
                        //$api_key  = "OTM4MzgzNjMwMzIz";
                        $params = array(
                            'ResponseHeader' => 'yes',
                            'Header' => array(
                                array(
                                    'ClientCode'        => $api->username,
                                    'OrderNo/InvoiceNo' => $this->bookingPost('order_id'),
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
                                    'Amount'            => ($mode == 'COD') ? $this->bookingPost('cod_amount') : ''
                                )
                            ),
                            'ItemsDetails' => $dimensions
                        );

                        $data_json = json_encode($params);
                        $url = 'https://www.ecritica.co/eFreightLive/api/con_generation.php';

                        $output = $this->curl_post($url, '', $data_json);


                        if (($output['status'] ?? 0) == 200 && !empty($output['data']['AWBNumber'])) {
                          $cData['login_id'] = $this->user->id;
                          $cData['order_id'] = $output['data']['AWBNumber'];
                          $cData['city_image'] = json_encode($output['data']['CitImage']);
                          $cData['date'] = date('Y-m-d H:i:s');
                          $this->supportmodel->insert('critical_log_city_image',$cData);

                       $post['status'] = 'Complete';
                       $post['job_id'] = $dlr = $post['lrnum']= $post['waybills'] = $output['data']['AWBNumber'];
                       if(empty($msg)){ $msg= '<h6 class="text-center mb-3" style="color:green">Successfully Added Order</h6>';}
                       $button = '<a href="'.site_url($this->bookingReturnPath()).'" class="btn btn-primary">OK</a>';
                       }else{
                            $status = (int)($output['status'] ?? 0);
                            $rejected = $status >= 400 && $status < 500 && $status !== 408 && empty($output['data']['AWBNumber']);
                            $bookingError = $output['data']['Exception'] ?? $output['data']['Message'] ?? 'Critical Log booking status is unknown. Check the booking reference before retrying.';
                        }
                    }else if(stripos($check['vendor_name'], 'Xpressbees')!==false){


                        $api = $this->supportmodel->search_col('b2b-partner','apikey,username',array('title'=>$account->name));
                        if (empty($api->apikey)) {
                            $bookingError = 'XpressBees credentials missing for '.$account->name;
                            continue;
                        }
                        $addresses = [
                                        [ "Type" => "Shipper address", "CompanyName" => $pickway->nickname, "SPOCPersonName" => $pickway->name, "Address" => $pickway->address, "State" => $pickway->state, "City" => $pickway->city, "Pincode" => (int)$pickway->pincode, "MobileNo" => $pickway->phone, "EmailID" => $this->user->email ],
                                        [ "Type" => "Consignee address", "CompanyName" => $new['name'], "SPOCPersonName" => $new['name'], "Address" => $new['address'], "State" => $new['state'], "City" => $new['city'], "Pincode" => (int)$new['pincode'], "MobileNo" => $new['phone'], "EmailID" => $email ],
                                        [ "Type" => "RTO address", "CompanyName" => $pickway->nickname, "SPOCPersonName" => $pickway->name, "Address" => $pickway->address, "State" => $pickway->state, "City" => $pickway->city, "Pincode" => (int)$pickway->pincode, "MobileNo" => $pickway->phone, "EmailID" => $this->user->email ]
                                    ];


                        $route = (strtoupper($get_service_mode->mode) == 'AIR') ? 'Air' : 'Surface';
                        if ($route !== 'Surface') {
                            throw new RuntimeException('XpressBees Air service is not available under the current contract.');
                        }

                        $surfaceAwbCounter = $this->db->get_where('xpress_parent_awb_counter', ['mode'=>'Surface'])->getRow();
                        if (!$surfaceAwbCounter) {
                            throw new RuntimeException('XpressBees Surface AWB counter is not configured.');
                        }

                        $surfaceAwbStart = 953952360550000;
                        $surfaceAwbEnd = 953952360599999;
                        $parent_awb = max((int)$surfaceAwbCounter->last_no + 1, $surfaceAwbStart);
                        if ($parent_awb > $surfaceAwbEnd) {
                            throw new RuntimeException('XpressBees Surface AWB series is exhausted.');
                        }
                                                $this->db->where('id',$surfaceAwbCounter->id)->where('last_no',$surfaceAwbCounter->last_no)
                            ->update('xpress_parent_awb_counter',['last_no'=>$parent_awb]);
                        if ($this->db->affected_rows()!==1) throw new RuntimeException('XpressBees AWB reservation changed. Recalculate before retrying.');
                        $parent_awb = (string)$parent_awb;

                        $risk_name = (strtolower($post['insurance']) == 'no') ?  "OR-Owner risk" : "CR-Carrier risk";
                        $pay_mode = (strtolower($post['d_mode']) == 'cod') ? "ToPay" : "Credit";

                        $ftc_mode = "";

                        if($pay_mode == "ToPay"){
                            $ftc_mode = "CASH";
                        }

                        $mps = [];

                        $total_qty = array_sum(array_map('intval', (array)$this->bookingPost('count')));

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
                                    "Category" => $this->bookingPost('description'),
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

                                    // $hsn = (array)$this->bookingPost('hsn');

                                    // for($h=0;$h<count($n_value);$h++){

                                    //     $hsn_details[] = [
                                    //         "HSNCode" => $hsn[$h],
                                    //         "ProductCategory" => $this->bookingPost('description'),
                                    //         "ProductDescription" => $this->bookingPost('description'),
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


                                    $hsn = (array)$this->bookingPost('hsn');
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
                                            "ProductCategory" => $this->bookingPost('description'),
                                            "ProductDescription" => $this->bookingPost('description'),
                                            "TaxableValue" => $lineTaxableValue,
                                            "SGSTAmount" => $sgstAmount,
                                            "CGSTAmount" => $cgstAmount,
                                            "IGSTAmount" => $igstAmount,
                                            "Discount" => 0,
                                            "GSTTaxRateCGSTN" => $isIntraStateSupply ? 9 : 0,
                                            "GSTTaxRateSGSTN" => $isIntraStateSupply ? 9 : 0,
                                            "GSTTAXRateIGSTN" => $isIntraStateSupply ? 0 : 18,
                                            "GSTTaxTotal" => $lineTax
                                        ];
                                    }

                                    $params["GSTMultiSellerInfo"] = [
                                        "InvoiceNo" => $inv[0] ?? "",
                                        "InvoiceDate" => date("d-m-Y"),
                                        "InvoiceValue" => (float)array_sum($n_value),
                                        "IsSellerRegUnderGST" => "Yes",
                                        "SellerGSTRegNumber" => $this->bookingPost('seller_gst_tin'),
                                        "BuyerGSTRegNumber" => $this->bookingPost('consignee_gst_tin'),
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


                        if (($output['ReturnCode'] ?? 0) == 100 && !empty($output['AWBNumber'])) {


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
                           $button = '<a href="'.site_url($this->bookingReturnPath()).'" class="btn btn-primary">OK</a>';


                        }else{

                            $rejected = isset($output['ReturnCode']) && is_numeric($output['ReturnCode']) && (int)$output['ReturnCode'] !== 100 && empty($output['AWBNumber']);
                            $error = $output['ReturnMessage'] ?? 'XpressBees booking status is unknown. Check the booking reference before retrying.';

                            if(!empty($output['GstErrorDetails'])){
                                foreach($output['GstErrorDetails'] as $g){
                                    $error .= "<br>".$g['ReturnMessage'];
                                }
                            }

                            $bookingError = $error;
                        }
                    } elseif (stripos($check['vendor_name'], 'Delhivery') !== false) {


                    $pickup_location=trim($pickway->nickname);
                    $api = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$check['vendor_name']));
                    if (empty($api->jwt)) {
                        $bookingError = 'Delhivery credentials missing for '.$account->name;
                        continue;
                    }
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

                    $consignee = array ('consignee_name' => $new['name'],'address' => $new['address'],'city' => $new['city'],'state' => $new['state'],'zip' => $new['pincode'], 'phone' => $new['phone'],'email' => $this->bookingPost('email'));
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
                        'doc_file'=> new \CURLFile($invoicePath,$mime,$file),
                        'fm_pickup' => $fm,
                        'freight_mode' => 'fop',
                        'billing_address' => json_encode($billing)
                        );


                    $output = $this->form_post($apiurl, $accesstoken, $pdata);

                    if(is_array($output) && !empty($output['job_id']) && !empty($output['success'])){
                        $job_id= $output['job_id'];
                        $post['status'] = 'Processing';
                        $post['job_id'] = $job_id;
                        $post['lrnum'] = rand();
                        $post['waybills'] = '';
                        $dlr='';
                       if(empty($msg)){ $msg= '<h6 class="text-center mb-3" style="color:green">Successfully Added Order</h6>';}
                      $button = '<a href="'.site_url($this->bookingReturnPath()).'" class="btn btn-primary">OK</a>';
                    }
                    else{
                      $rejected = isset($output['success']) && $output['success'] === false && empty($output['job_id']);
                      $bookingError = $output['error']['message'] ?? 'Delhivery booking status is unknown. Check the booking reference before retrying.';
                    }
                   }
                    else{
                      $bookingError = strip_tags($upload1);
                    }
                } else {
                        $bookingError = 'No shipment API is configured for the selected vendor.';
                        continue;
                    }
                } catch (RuntimeException $e) {
                    $bookingError = $e->getMessage();
                }
                if (!empty($post['job_id'])) {
                    $post['vendor_id'] = $account->id;
                    $post['purchase_cost'] = $candidate['cost'];
                    break;
                }
                if (!$rejected && !self::retryableBookingError($bookingError)) break;
                $msg = '';
            }
            if (empty($post['job_id'])) {
                $msg = '<h6 class="text-center mb-3" style="color:red">'.esc($bookingError).'</h6>';
                $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';

            }
        }

        if(!empty($post['job_id'])){
   
            $post['add_by']=$this->bookingActor();
            $db=Database::connect();
            $db->transBegin();
            try {
                if (!$db->table('order_waybills')->insert($post)) throw new RuntimeException('Order insert failed.');
                if ($this->user->wallet==='Prepaid') {
                    $debit=round((float)$post['total']-$discount,2);
                    if ($debit>0 && !$db->table('wallet')->insert([
                        'login_id'=>$post['login_id'],'amount'=>-$debit,'reason'=>'Debit For Order Creation LR No : '.($dlr??''),
                        'status'=>'Confirm','order_id'=>$post['job_id'],'add_by'=>$post['add_by'],'date'=>date('Y-m-d H:i:s')
                    ])) throw new RuntimeException('Wallet debit failed.');
                }
                if (!$db->transStatus()||!$db->transCommit()) throw new RuntimeException('Order save failed.');
            } catch(Throwable $e) {
                $db->transRollback();$db->resetTransStatus();
                echo '<div class="modal-content"><div class="modal-body">Carrier returned booking reference '.esc($post['lrnum']??$post['job_id']).', but local save failed. Check the carrier before retrying.</div><div class="modal-footer"><button type="button" class="btn btn-primary" data-dismiss="modal">OK</button></div></div>';
                return;
            }
            // Create a pickup request after a successful Blue Dart booking.
            // Use the selected origin pickup point, which must match the shipment origin pincode.
            if (
                stripos($check['vendor_name'], 'Bluedart') !== false
                && !empty($post['pickup'])
                && !empty($post['service_id'])
                && !empty($pickway)
                && (string)$pickway->login_id === (string)$post['login_id']
                && (string)$pickway->pincode === (string)$this->bookingPost('pincode1')
                && (float)$post['weight'] > 0
                && (int)$quantity > 0
            ) {
                $pickupDate = date('Y-m-d');
                $currentTime = date('Hi');
                if ($currentTime < '1300') {
                    $pickupTime = '13:00';
                } elseif ($currentTime < '1600') {
                    $pickupTime = '16:00';
                } else {
                    $pickupDate = date('Y-m-d', strtotime('+1 day'));
                    $pickupTime = '13:00';
                }

                $pickupRequest = [
                    'userid' => $post['login_id'],
                    'pickup_point' => $post['pickup'],
                    'panel' => $check['vendor_name'],
                    'pickup_date' => $pickupDate,
                    'pickup_time' => $pickupTime,
                    'package_count' => $quantity,
                    'weight' => (float)$post['weight'],
                    'service' => $post['service_id'],
                    'booking_vendor_id' => $post['vendor_id'] ?? null,
                    'vendor_source' => 'order_creation',
                    'vendor_signature' => hash_hmac(
                        'sha256',
                        'order_creation|'.$post['login_id'].'|'.$post['service_id'].'|'.$check['vendor_name'].'|'.$post['pickup'],
                        (string) config('Encryption')->key
                    )
                ];
                $pickupOutput = (new PickupWarehouse())->createForBookedOrder($pickupRequest);
                if (!is_array($pickupOutput) || empty($pickupOutput['status'])) {
                    $pickupError = is_array($pickupOutput)
                        ? ($pickupOutput['message'] ?? 'Unknown pickup API error')
                        : 'Invalid pickup API response';
                    log_message('error', 'Auto pickup request failed for LR '.$post['lrnum'].': '.$pickupError);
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
 
    
    protected function normalizeBookingContact(array $input,object $user): array
    {
        $input['email']=$user->email;
        $input['ltype']='Automatic';
        $input['lr']='';
        return $input;
    }
    protected function bookingReturnPath(): string { return 'admin/order/index'; }
    protected function bookingActor(): string { return session()->get('admin_user')->userName; }
}
