<?php
namespace App\Controllers;

use Config\Database;

class CustomerProfile extends CustomerPortalBase
{
    public function profile()
    {
        return $this->portalPage('Profile','profile',['data'=>$this->supportmodel->search('automis',['login_id'=>$this->customerId()]),'state'=>$this->supportmodel->distinct_rows('state_code','state','ASC')]);
    }
    public function change_password(){return $this->portalPage('Change Password','change-password');}
    public function create_password(){return $this->portalPage('Create Password','create_password');}
    public function password_update()
    {
        $user=$this->customerData();$old=$this->masterPost('pass');$password=$this->masterPost('password');$confirm=$this->masterPost('cpass');
        if (session()->get('login_as_admin')||!is_string($old)||!is_string($password)||$password===''||$password!==$confirm) return $this->accountFeedback(false,'Enter matching passwords.','dashboard/change_password');
        $stored=(string)$user->password;$valid=password_get_info($stored)['algo']!==null?password_verify($old,$stored):hash_equals($stored,$old);
        if (!$valid) return $this->accountFeedback(false,'Current password does not match.','dashboard/change_password');
        return $this->accountFeedback($this->supportmodel->update('registration',['password'=>$password],$this->customerId()),'Password updated.','dashboard/change_password');
    }
    public function create_update()
    {
        $user=$this->customerData();$password=$this->masterPost('password');
        if (session()->get('login_as_admin')||$user->oauth_provider!=='google'||(int)$user->gpass!==0||!is_string($password)||$password===''||$password!==$this->masterPost('cpass')) return $this->portalAjax('0',400);
        return $this->portalAjax($this->supportmodel->update('registration',['password'=>$password,'gpass'=>1],$this->customerId())?'1':'0');
    }
    public function profile_update()
    {
        $user=$this->customerData();$post=$this->masterFields(['company','address','city','state','pincode','preference']);
        foreach(['address','city','state','pincode'] as $field) if (!empty($user->$field)) unset($post[$field]);
        if (isset($post['preference'])&&!in_array($post['preference'],['Bank','Wallet'],true)) unset($post['preference']);
        if ($this->masterPost('phone')&&$this->masterPost('phone')!==$user->phone) return $this->accountFeedback(false,'Mobile number update requires OTP verification.','dashboard/profile');
        foreach(['image'=>'profile','logo'=>'logo'] as $field=>$folder){
            $file=$this->request->getFile($field);
            if (!$file||$file->getError()===UPLOAD_ERR_NO_FILE) continue;
            if (!$file->isValid()||$file->getSize()>102400||!in_array($file->getMimeType(),['image/jpeg','image/png'],true)) return $this->accountFeedback(false,'Upload an image up to 100 KB.','dashboard/profile');
            $dir=FCPATH.'uploads/'.$folder;if (!is_dir($dir)) mkdir($dir,0755,true);
            $name=$file->getRandomName();$file->move($dir,$name);$post[$field]=$name;
        }
        $ok=$post?$this->supportmodel->update('registration',$post,$this->customerId()):false;
        return $this->accountFeedback($ok,$ok?'Profile updated.':'No profile changes saved.','dashboard/profile');
    }
    public function setting(){return $this->portalPage('Label Setting','label_setting');}
    public function update_setting(){return $this->accountFeedback($this->supportmodel->update('registration',['label'=>$this->masterPost('label')],$this->customerId()),'Setting updated.','dashboard/setting');}
    public function mis_email()
    {
        $email=$this->masterPost('email');if (!is_string($email))return $this->masterRedirect('dashboard/profile');
        foreach(explode(',',$email) as $entry) if(!filter_var(trim($entry),FILTER_VALIDATE_EMAIL)) return $this->accountFeedback(false,'Invalid email address.','dashboard/profile');
        $this->supportmodel->update_condition('automis',['email'=>$email],['login_id'=>$this->customerId()]);
        return $this->accountFeedback(true,'Successfully Updated.','dashboard/profile');
    }
    public function notification()
    {
        $row=Database::connect()->tableExists('notification')?$this->supportmodel->search('notification',['login_id'=>$this->customerId()]):null;
        return $this->response->setJSON($row?['title'=>$row->title,'body'=>$row->message,'icon'=>base_url('assets/images/favicon.png'),'image'=>base_url('uploads/notification/'.basename((string)$row->image)),'url'=>$row->link]:[]);
    }
    public function plans()
    {
        $active=$this->supportmodel->search_col('buy_plan','plan,date,edate',['login_id'=>$this->customerId(),'status'=>'Active']);
        return $this->portalPage('Shipping Plans','plans',['plan'=>$active->plan??'','expire'=>$active->edate??'','date'=>$active->date??'','charge'=>fn($plan)=>$this->supportmodel->search_col('matrix_charge','docket,abc,oda,fsc',['login_id'=>'','panel'=>'Delhivery Lite'.$plan]),'min'=>fn($plan)=>$this->supportmodel->search_col('mincharge','amount',['login_id'=>'','panel'=>'Delhivery Lite'.$plan]),'pplan'=>fn($plan)=>$this->supportmodel->search_col('plan','monthly',['title'=>$plan])->monthly??0]);
    }
    public function bank(){return $this->portalPage('Bank Info','bank',['bank'=>$this->supportmodel->find_col('registration','bank_account_number,bank_ifsc_code',$this->customerId())]);}
    public function add_bank(){return $this->portalPage('Bank Info','add_bank');}
    public function bank_verify()
    {
        if (session()->get('login_as_admin')) return $this->portalAjax('2',403);
        $account=$this->masterPost('account');$ifsc=$this->masterPost('ifsc');$config=$this->supportmodel->find('config',1);
        if (!is_string($account)||!preg_match('/^\d{6,20}$/D',$account)||!is_string($ifsc)||!preg_match('/^[A-Z]{4}0[A-Z0-9]{6}$/D',$ifsc)) return $this->portalAjax('3');
        try{$res=service('curlrequest')->post('https://kyc-api.surepass.io/api/v1/bank-verification/',['headers'=>['Authorization'=>'Bearer '.$config->kyc],'json'=>['id_number'=>$account,'ifsc'=>$ifsc,'ifsc_details'=>true],'timeout'=>15]);$data=json_decode($res->getBody(),true);if(!empty($data['success'])){$verified=['customer'=>$this->customerId(),'account'=>$account,'ifsc'=>$ifsc,'bank'=>$data['data']['ifsc_details']['bank_name'],'holder'=>$data['data']['full_name']];session()->set('customer_verified_bank',$verified);return $this->response->setHeader('X-CSRF-Token',csrf_hash())->setJSON(['bank'=>$verified['bank'],'holder'=>$verified['holder']]);}}catch(\Throwable $e){}
        return $this->portalAjax('2');
    }
    public function bank_update()
    {
        $verified=session()->get('customer_verified_bank');
        if (!$verified||($verified['customer']??null)!==$this->customerId()||session()->get('login_as_admin')) return $this->accountFeedback(false,'Verify bank details first.','dashboard/add_bank');
        $post=['login_id'=>$this->customerId(),'account'=>$verified['account'],'ifsc'=>$verified['ifsc'],'bname'=>$verified['bank'],'holder_name'=>$verified['holder']];
        $file=$this->request->getFile('cheque');
        if ($file&&$file->isValid()&&$file->getSize()<=102400&&in_array($file->getMimeType(),['image/jpeg','image/png'],true)){$dir=FCPATH.'uploads/bank';if(!is_dir($dir))mkdir($dir,0755,true);$name=$file->getRandomName();$file->move($dir,$name);$post['cheque']=$name;}
        $ok=$this->supportmodel->insert('bank',$post);if($ok)session()->remove('customer_verified_bank');
        return $this->accountFeedback((bool)$ok,$ok?'Bank details added.':'Bank details could not be saved.','dashboard/bank');
    }
    public function kyc(){return $this->portalPage('KYC','kyc');}
    public function training(){return $this->portalPage('Training','training');}

    public function agreement()
    {
        $user=$this->customerData();$db=Database::connect();$id=$this->customerId();
        $rows=$db->table('matrix')->where('login_id',$id)->where('panel !=','Spoton')->get()->getResult();
        if (!$rows) $rows=$db->table('matrix')->where(['panel'=>$user->panel,'login_id'=>''])->get()->getResult();
        $charge=$this->supportmodel->search('matrix_charge',['login_id'=>$id,'partner'=>'Delhivery'])??$this->supportmodel->search('matrix_charge',['login_id'=>'','panel'=>$user->panel]);
        return $this->portalPage('Agreement Document','agreement',['b2b'=>$rows,'charge'=>$charge]);
    }
    public function search()
    {
        $lr=trim((string)$this->masterPost('lrn'));$id=$this->customerId();$db=Database::connect();
        $b2b=$db->table('order_waybills')->where('login_id',$id)->where('lrnum',$lr)->get()->getResult();
        $b2c=$db->table('b2c_waybills')->where('login_id',$id)->where('waybill',$lr)->get()->getResult();
        return $this->portalPage('Shipment Search','customer_shipment_search',['b2b'=>$b2b,'b2c'=>$b2c,'lr'=>$lr]);
    }
}
