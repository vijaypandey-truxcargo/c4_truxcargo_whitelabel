<?php
namespace App\Controllers;

use Config\Database;

class CustomerKyc extends CustomerPortalBase
{
    private function verify(string $path,array $payload): array
    {
        if (session()->get('login_as_admin')) return [];
        $config=$this->supportmodel->find('config',1);
        if (empty($config->kyc)) return [];
        try{
            $response=service('curlrequest')->post('https://kyc-api.surepass.io/api/v1/'.$path,['headers'=>['Authorization'=>'Bearer '.$config->kyc],'json'=>$payload,'timeout'=>20]);
            return json_decode($response->getBody(),true)??[];
        }catch(\Throwable $error){return [];}
    }
    private function exists(string $field,string $value): bool
    {
        return $this->supportmodel->getRows('registration',[$field=>$value,'id !='=>$this->customerId()])>0;
    }
    public function aadhar_check()
    {
        $value=$this->masterPost('aadhar');
        return $this->portalAjax(is_string($value)&&preg_match('/^\d{12}$/D',$value)&&$this->exists('aadhar',$value)?'1':'0');
    }
    public function aadhar()
    {
        $value=$this->masterPost('aadhar');
        if (!is_string($value)||!preg_match('/^\d{12}$/D',$value)||$this->exists('aadhar',$value)) return $this->portalAjax('0');
        $result=$this->verify('aadhaar-v2/generate-otp',['id_number'=>$value]);
        if (empty($result['success'])||empty($result['data']['client_id'])) return $this->portalAjax('2');
        session()->set('customer_aadhaar_otp',['client_id'=>$result['data']['client_id'],'number'=>$value,'customer'=>$this->customerId(),'expires'=>time()+600]);
        return $this->portalAjax('1');
    }
    public function aadhar_otp()
    {
        $pending=session()->get('customer_aadhaar_otp');$otp=$this->masterPost('otp');$response=['num'=>0];
        if ($pending&&$pending['customer']===$this->customerId()&&$pending['expires']>=time()&&is_string($otp)&&preg_match('/^\d{6}$/D',$otp)){
            $result=$this->verify('aadhaar-v2/submit-otp',['client_id'=>$pending['client_id'],'otp'=>$otp]);
            if (!empty($result['success'])){
                $data=$result['data'];$name=explode(' ',trim((string)$data['full_name']),2);$address=$data['address']??[];
                $post=['aadhar'=>$pending['number'],'first'=>$name[0],'last'=>$name[1]??'','state'=>$address['state']??'','city'=>$address['dist']??'','address'=>$address['loc']??'','pincode'=>$data['zip']??''];
                if ($this->supportmodel->update('registration',$post,$this->customerId())){$response=['num'=>1,'name'=>'<p>'.esc($data['full_name']).'</p><p>'.esc($post['address'].' '.$post['city'].' '.$post['state']).'</p>'];session()->remove('customer_aadhaar_otp');}
            }
        }
        return $this->response->setHeader('X-CSRF-Token',csrf_hash())->setJSON($response);
    }
    public function gst()
    {
        $value=strtoupper(trim((string)$this->masterPost('gst')));
        if (!preg_match('/^\d{2}[A-Z]{5}\d{4}[A-Z][A-Z0-9]Z[A-Z0-9]$/D',$value)||$this->exists('gst',$value)) return $this->portalAjax('0');
        $result=$this->verify('corporate/gstin',['id_number'=>$value,'filing_status_get'=>true]);if (empty($result['success'])) return $this->portalAjax('2');
        $data=$result['data'];if (($data['gstin_status']??'')!=='Active') return $this->portalAjax('3');
        $address=(string)($data['address']??'');$jurisdiction=explode(',',(string)($data['state_jurisdiction']??''));
        $state=trim(explode('-',$jurisdiction[0]??'',2)[1]??'');$city=trim(explode('-',$jurisdiction[1]??'',2)[1]??'');
        $post=['gst'=>$value,'company'=>$data['business_name']??'','address'=>$address,'kyc'=>1,'type'=>($data['nature_of_core_business_activity_code']??'')==='SPO'?'Transporter':'Customer'];
        if($state!=='')$post['state']=$state;if($city!==''&&!str_contains($city,'Zone'))$post['city']=$city;if(preg_match('/\b(\d{6})\s*$/',$address,$m))$post['pincode']=$m[1];
        return $this->portalAjax($this->supportmodel->update('registration',$post,$this->customerId())?'1':'2');
    }
    public function pan()
    {
        $value=strtoupper(trim((string)$this->masterPost('pan')));
        if (!preg_match('/^[A-Z]{5}\d{4}[A-Z]$/D',$value)||$this->exists('pan',$value)) return $this->portalAjax('0');
        $result=$this->verify('pan/pan',['id_number'=>$value]);if (empty($result['success'])) return $this->portalAjax('2');
        return $this->portalAjax($this->supportmodel->update('registration',['pan'=>$value,'kyc'=>1],$this->customerId())?'1':'2');
    }
}