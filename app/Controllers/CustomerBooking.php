<?php
namespace App\Controllers;

use App\Controllers\Admin\B2BShipmentBooking;
use Config\Database;

class CustomerBooking extends B2BShipmentBooking
{
    protected function hasMasterPermission(): bool {return (int)session()->get('login_id')>0;}
    protected function bookingReturnPath(): string {return 'all';}
    protected function bookingActor(): string {return 'Self';}
    protected function masterPost($field=null)
    {
        $post=parent::masterPost();
        $id=(string)session()->get('login_id');
        foreach(['client_id','cus_id','login_id'] as $key) $post[$key]=$id;
        return $field===null?$post:($post[$field]??null);
    }
    private function page(string $title,string $view,array $data=[])
    {
        $id=(int)session()->get('login_id');$user=$this->supportmodel->find('registration',$id);
        $data=array_merge(['page_title'=>$title,'body'=>'','user'=>$user,'wallet'=>$this->supportmodel->wallet(['login_id'=>$id,'status !='=>'Cancelled']),'wconfig'=>$this->supportmodel->find('config',1),'bank'=>$this->supportmodel->getRows('bank',['login_id'=>$id]),'plan'=>$this->supportmodel->search_col('buy_plan','plan',['login_id'=>$id,'status'=>'Active'])->plan??'','current_url'=>current_url()],$data);
        $assets='<link rel="stylesheet" href="'.base_url('backend/css/select2.min.css').'"><script src="'.base_url('backend/js/select2.min.js').'"></script>';
        return $this->response->setBody(view('head',$data).view('menu',$data).view('header',$data).$assets.view($view,$data).view('footer',$data));
    }
    public function index($draft=0)
    {
        $id=(int)session()->get('login_id');$db=Database::connect();
        $services=$db->table('service')->where('status',1)->orderBy('name','ASC')->get()->getResult();
        $services=array_values(array_filter($services,fn($service)=>$this->supportmodel->customerServiceGet($service->id,$id)));
        session()->remove(['draft','shipment_quote']);
        if ((int)$draft>0) {
            $row=$this->supportmodel->search('draft',['id'=>(int)$draft,'login_id'=>$id]);
            if(!$row) return $this->response->setStatusCode(404)->setBody('Draft not found.');
            session()->set('draft',$row);
        }
        return $this->page('Create New Order','single_shipment',['userData'=>(array)$this->supportmodel->find('registration',$id)]);
    }
    public function warehouse_check()
    {
        $pin=strtoupper($this->request->getMethod())==='GET'?$this->request->getGet('pincode'):$this->masterPost('pincode');
        if (!is_string($pin)||!preg_match('/^\d{6}$/D',$pin)) return $this->response->setBody('0');
        return $this->response->setBody((string)$this->supportmodel->getRows('pickup',['login_id'=>(int)session()->get('login_id'),'pincode'=>$pin,'status'=>'On']));
    }
    public function csrf()
    {
        return $this->response->setHeader('Cache-Control','no-store, private')->setJSON(['name'=>csrf_token(),'hash'=>csrf_hash()]);
    }
    public function checkEwaybill()
    {
        return $this->response->setJSON(['fgst'=>'','num'=>$this->is_eway_bill_used($this->masterPost('eway'))?'1':'']);
    }
    public function search_address()
    {
        $search=strtoupper($this->request->getMethod())==='GET'?$this->request->getGet('search'):$this->masterPost('search');
        $pin=strtoupper($this->request->getMethod())==='GET'?$this->request->getGet('pincode'):$this->masterPost('pincode');
        $rows=Database::connect()->table('address')->where('login_id',(int)session()->get('login_id'))->where('pincode',(string)$pin)->groupStart()->like('name',(string)$search)->orLike('company',(string)$search)->orLike('phone',(string)$search)->groupEnd()->get()->getResult();
        $html='';
        foreach($rows as $row){
            $id=(int)$row->id;
            $html.='<div class="courier fshow p-2" id="add'.$id.'" onclick="add('.$id.')"><strong id="n'.$id.'">'.esc($row->name).'</strong><div id="c'.$id.'">'.esc($row->company).'</div><div id="p'.$id.'">'.esc($row->phone).'</div><div id="ct'.$id.'">'.esc($row->city).'</div><div id="a'.$id.'">'.esc($row->address).'</div></div>';
        }
        return $this->response->setBody($html?:'No saved address found.');
    }
    public function partner()
    {
        $post=$this->masterPost();
        $id=(int)session()->get('login_id');
        $user=$this->supportmodel->find('registration',$id);
        $post['cod_amount']=(float)($post['cod_amount']??0);
        if (!preg_match('/^\d{6}$/D',(string)($post['pincode1']??''))||!preg_match('/^\d{6}$/D',(string)($post['pincode2']??''))||!is_numeric($post['invoice']??null)||(float)$post['invoice']<=0||!$this->supportmodel->getRows('pickup',['login_id'=>$id,'pincode'=>$post['pincode1'],'status'=>'On'])) {
            return $this->response->setBody('<div class="alert alert-danger">Enter valid shipment details and pickup pincode. <a href="#" onclick="back()">Back</a></div>');
        }
        foreach(['weight','count','length','width','height'] as $key){
            if(!is_array($post[$key]??null)||!$post[$key]||count($post[$key])!==count($post['count']??[])) return $this->response->setBody('<div class="alert alert-danger">Complete package dimensions. <a href="#" onclick="back()">Back</a></div>');
            foreach($post[$key] as $value) if(!is_numeric($value)||(float)$value<=0) return $this->response->setBody('<div class="alert alert-danger">Invalid dimensions. <a href="#" onclick="back()">Back</a></div>');
        }
        $quotes=[];
        foreach($this->supportmodel->select_rows('service','id,name,mode','ASC',['status'=>1]) as $service){
            $post['service_id']=$service->id;
            try{$quote=$this->quoteServices($post,$user,true)[$service->id]??null;}catch(\Throwable $e){$quote=null;}
            if($quote) $quotes[$service->id]=$quote;
        }
        session()->set('shipment_quote',['customer'=>$id,'input'=>$post,'quotes'=>$quotes]);
        $origin=$this->getState($post['pincode1']);
        $destination=$this->getState($post['pincode2']);
        $pickupDay=(int)date('Hi')>1400?'Tomorrow':'Today';
        $deliveryDays=($origin['state']===$destination['state']?3:4)+($pickupDay==='Tomorrow'?1:0);
        return $this->response->setBody(view('customer_shipment_partners',[
            'quotes'=>$quotes,'input'=>$post,'origin'=>$origin,'destination'=>$destination,
            'pickupDay'=>$pickupDay,'deliveryDays'=>$deliveryDays,
        ]));
    }
    public function customer()
    {
        $stored=session()->get('shipment_quote');
        $id=(int)session()->get('login_id');
        $selected=(int)(strtoupper($this->request->getMethod())==='GET'?$this->request->getGet('panel'):$this->masterPost('panel'));
        if(!$stored||$stored['customer']!==$id||empty($stored['quotes'][$selected]['bookable'])) return $this->response->setStatusCode(409)->setBody('Search shipping partners again.');
        $input=$stored['input'];$quote=$stored['quotes'][$selected];
        return $this->response->setBody(view('customer_shipment_details',['input'=>$input,'quote'=>$quote,'pickup'=>$this->supportmodel->select_rows('pickup','id,nickname,address,city,state,pincode','ASC',['login_id'=>$id,'pincode'=>$input['pincode1'],'status'=>'On']),'destination'=>$this->getState($input['pincode2']),'products'=>$this->supportmodel->show_condition('dtdc_product_types','ASC',['status'=>1])]));
    }
    private function availableManualLr($lr): bool
    {
        return is_string($lr)&&preg_match('/^\d+$/D',$lr)
            &&$this->supportmodel->getRows('lrnumber',['lr'=>$lr,'status'=>1])===1
            &&!$this->supportmodel->getRows('order_waybills',['lrnum'=>$lr]);
    }
    public function manual_lr()
    {
        return $this->response->setBody($this->availableManualLr($this->request->getGet('lr'))?'1':'0');
    }
    protected function normalizeBookingContact(array $input,object $user): array
    {
        $email=trim((string)($input['email']??''));
        $input['email']=$email!==''&&filter_var($email,FILTER_VALIDATE_EMAIL)?$email:$user->email;
        $input['ltype']=($input['ltype']??'')==='Manual'?'Manual':'Automatic';
        if($input['ltype']==='Manual'&&!$this->availableManualLr($input['lr']??null)) throw new \InvalidArgumentException('Please enter a valid available LR number.');
        $input['lr']=$input['ltype']==='Manual'?$input['lr']:'';
        return $input;
    }
    public function add_order()
    {
        $post=$this->masterPost();$stored=session()->get('shipment_quote');$id=(int)session()->get('login_id');
        $selected=(int)($post['service_id']??0);
        if(!$stored||$stored['customer']!==$id||empty($stored['quotes'][$selected]['bookable'])) return $this->response->setBody('<div class="modal-content p-4">Search shipping partners again.</div>');
        $input=$stored['input'];
        foreach(($post['ewaybill']??[]) as $eway){
            if(trim((string)$eway)!==''&&(!preg_match('/^\d{12}$/D',(string)$eway)||$this->is_eway_bill_used($eway))) return $this->response->setBody('<div class="ewaybill-order-error">Invalid or already assigned E-Way Bill number.</div>');
        }
        $pickup=$this->supportmodel->search('pickup',['id'=>(int)($post['pickup']??0),'login_id'=>$id,'pincode'=>$input['pincode1'],'status'=>'On']);
        if(!$pickup||!preg_match('/^\d{10}$/D',(string)($post['phone']??''))||empty(trim((string)($post['name']??'')))||empty(trim((string)($post['address']??'')))) return $this->response->setBody('<div class="modal-content p-4">Complete pickup and consignee details.</div>');
        $destination=$this->getState($input['pincode2']);
        $address=['login_id'=>$id,'name'=>$post['name'],'company'=>$post['company']??'','phone'=>$post['phone'],'address'=>$post['address'],'pincode'=>$input['pincode2'],'city'=>$post['city']??$destination['city'],'state'=>$post['state']??$destination['state']];
        $existing=$this->supportmodel->search('address',$address);
        $addressId=$existing->id??$this->supportmodel->insert('address',$address);
        if(!$addressId) return $this->response->setBody('<div class="modal-content p-4">Unable to save consignee.</div>');
        foreach(['weight','count','length','width','height'] as $key) $post[$key]=$input[$key];
        $post['customer_id']=$addressId;$post['qty']=[array_sum($input['count'])];$post['order_id']=[(string)($post['order_id'][0]??'')];$post['d_mode']=$input['mode'];$post['amount']=$input['cod_amount'];$post['insurance']=$input['insurance']??'No';$post['abd']=$input['abd']??'No';
        $this->request->setGlobal('post',$post);
        return $this->client_save_order();
    }
    public function serach_pickup()
    {
        $html='<option value="">Pickup Point</option>';
        foreach ($this->supportmodel->select_rows('pickup','id,nickname,address','ASC',['login_id'=>(int)session()->get('login_id'),'status'=>'On']) as $pickup) {
            $html.='<option value="'.(int)$pickup->id.'">'.esc($pickup->nickname.' - '.$pickup->address).'</option>';
        }
        return $this->response->setBody($html);
    }
    public function client_save_order()
    {
        $pickup=$this->supportmodel->search('pickup',['id'=>(int)$this->masterPost('pickup'),'login_id'=>(int)session()->get('login_id'),'status'=>'On']);
        if (!$pickup) {
            return $this->response->setBody('<div class="modal-content"><div class="modal-body">Select an active pickup point.</div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button></div></div>');
        }
        return parent::client_save_order();
    }
    public function rate()
    {
        return $this->page('Rate Calculator','rate_b2b',['userData'=>(array)$this->supportmodel->find('registration',(int)session()->get('login_id'))]);
    }
    public function calculate()
    {
        $post=$this->masterPost();$id=(int)session()->get('login_id');$user=$this->supportmodel->find('registration',$id);
        $post['pincode1']=$post['origin']??'';$post['pincode2']=$post['destination']??'';$post['weight']=$post['actual_weight']??[];
        $post['cod_amount']=$post['cod_amount']??0;
        if (!preg_match('/^\d{6}$/D',(string)$post['pincode1'])||!preg_match('/^\d{6}$/D',(string)$post['pincode2'])||!is_numeric($post['invoice']??null)||(float)$post['invoice']<=0) return $this->response->setBody('<div class="alert alert-danger">Enter valid pincodes and invoice value.</div>');
        foreach(['weight','count','length','width','height'] as $field){
            if (!is_array($post[$field]??null)||count($post[$field])!==count($post['count']??[])||!$post[$field]) return $this->response->setBody('<div class="alert alert-danger">Complete package dimensions.</div>');
            foreach($post[$field] as $value) if(!is_numeric($value)||(float)$value<=0) return $this->response->setBody('<div class="alert alert-danger">Enter positive weights and dimensions.</div>');
        }
        $html='<div class="accordion" id="rateAccordion">';
        foreach($this->supportmodel->select_rows('service','id,name','ASC',['status'=>1]) as $service){
            $post['service_id']=$service->id;
            try{$quote=$this->quoteServices($post,$user)[$service->id]??null;}catch(\Throwable $e){$quote=null;}
            if (!$quote) continue;
            $html.='<div class="card mb-3"><div class="card-body"><h5>'.esc($service->name).'</h5><h4>₹ '.number_format($quote['total'],2).'</h4><table class="table"><tr><td>Charged Weight</td><td>'.esc($quote['cweight']).' kg</td></tr><tr><td>Freight</td><td>'.number_format($quote['freight'],2).'</td></tr><tr><td>Fuel Surcharge</td><td>'.number_format($quote['fsc'],2).'</td></tr><tr><td>Other Charges</td><td>'.number_format($quote['total']-$quote['freight']-$quote['fsc']-$quote['gst'],2).'</td></tr><tr><td>GST</td><td>'.number_format($quote['gst'],2).'</td></tr></table></div></div>';
        }
        return $this->response->setBody($html==='<div class="accordion" id="rateAccordion">'?'<div class="alert alert-danger">No available service for this route.</div>':$html.'</div>');
    }
    public function fetch_eway_bill(){
        $this->response->setContentType('application/json');
        
        $eway_no = trim((string)$this->masterPost('eway_no'));

        if (!preg_match('/^[0-9]{12}$/', $eway_no)) {
            return $this->response->setStatusCode(422)->setBody(json_encode(array(
                'success' => false,
                'message' => 'Please enter a valid 12 digit E-Way Bill number.'
            )));
        }

        if ($this->is_eway_bill_used($eway_no)) {
            return $this->response->setStatusCode(409)->setBody(json_encode(array(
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
            return $this->response->setStatusCode(500)->setBody(json_encode(array(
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
            return $this->response->setStatusCode(502)->setBody(json_encode(array(
                'success' => false,
                'message' => 'Unable to connect to the E-Way Bill service.'
            )));
        }

        $result = json_decode($response, true);
        if ($http_code < 200 || $http_code >= 300 || !is_array($result) || empty($result['success']) || empty($result['result'])) {
            $message = is_array($result) && !empty($result['message']) ? $result['message'] : 'E-Way Bill details could not be fetched.';
            return $this->response->setStatusCode(422)->setBody(json_encode(array(
                'success' => false,
                'message' => $message,
                'api_http_code' => $http_code
            )));
        }

        $eway_data = $result['result'];
        if (!isset($eway_data['ewbNo']) || (string)$eway_data['ewbNo'] !== $eway_no) {
            return $this->response->setStatusCode(422)->setBody(json_encode(array(
                'success' => false,
                'message' => 'Returned E-Way Bill number does not match.'
            )));
        }

        if (!empty($eway_data['validUpto'])) {
            $india_timezone = new \DateTimeZone('Asia/Kolkata');
            $valid_upto = \DateTime::createFromFormat(
                'd/m/Y h:i:s A',
                trim($eway_data['validUpto']),
                $india_timezone
            );
            $date_errors = \DateTime::getLastErrors();
            $valid_date = $valid_upto !== false
                && ($date_errors === false || ($date_errors['warning_count'] === 0 && $date_errors['error_count'] === 0));

            if ($valid_date && $valid_upto < new \DateTime('now', $india_timezone)) {
                return $this->response->setStatusCode(422)->setBody(json_encode(array(
                    'success' => false,
                    'message' => 'This E-Way Bill number is expired.'
                )));
            }
        }

        session()->set('eway_data', $eway_data);
        return $this->response->setBody(json_encode(array(
            'success' => true,
            'message' => !empty($result['message']) ? $result['message'] : 'E-Way Bill fetched successfully.',
            'result' => $eway_data
        )));
    }

}
