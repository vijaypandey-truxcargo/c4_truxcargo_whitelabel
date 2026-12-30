<?php
namespace App\Controllers;

use Config\Database;

class CustomerPickup extends CustomerPortalBase
{
    private function services(): array
    {
        $db=Database::connect();$id=$this->customerId();
        $rows=$db->table('customer_service_charge c')->select('s.*,c.pickup_request_vendor_id,v.name AS pickup_vendor_name')
            ->join('service s','s.id=c.service_id')->join('vendor v','v.id=c.pickup_request_vendor_id','left')
            ->where(['c.status'=>1,'s.status'=>1,'v.status'=>1])->where('FIND_IN_SET('.$id.',c.customer_id)>0',null,false)->orderBy('c.id','DESC')->get()->getResult();
        $result=[];
        foreach($rows as $row){
            if (isset($result[$row->id])||!in_array((int)$row->pickup_request_vendor_id,array_map('intval',explode(',',(string)$row->vendor)),true)) continue;
            $row->vendor_array=[$row->pickup_vendor_name];$result[$row->id]=$row;
        }
        return $result;
    }
    public function requests($offset=0)
    {
        $id=$this->customerId();$db=Database::connect();
        $filters=$this->accountListFilters('customer_pickup_requests',$offset,['pur','date']);
        if ($this->masterPost('clear')){$filters=[];session()->remove('customer_pickup_requests');}
        $builder=$db->table('pickup_request')->where('login_id',$id);
        if (!empty($filters['pur'])) $builder->like('pickup_id',$filters['pur']);
        if (!empty($filters['date'])){$date=strtotime($filters['date']);if ($date!==false) $builder->where('pickup_date',date('Y-m-d',$date));}
        $page=$this->customerPageRows($builder,'order/pickup_request',3,$offset);$data=[];
        foreach($page['rows'] as $row){
            $pickup=$this->customerRow('pickup',(int)$row->pickup_point);
            $data[]=['pickup_id'=>$row->pickup_id,'date'=>date('d M Y',strtotime($row->date)),'location'=>$row->pickup_location,'address'=>$pickup->address??'','pickup_date'=>date('d M Y',strtotime($row->pickup_date)),'pickup_time'=>$row->pickup_time,'package_count'=>$row->package_count,'center'=>$row->center??'','partner'=>$row->panel];
        }
        return $this->portalPage('Pickup Request','pickup_request',['data'=>$data,'links'=>$page['links'],'pickup'=>$this->supportmodel->select_rows('pickup','id,nickname,address,pincode','ASC',['login_id'=>$id,'status'=>'On']),'services'=>array_values($this->services()),'waybill'=>['data'=>[]],'slot'=>['data'=>[['value'=>'13:00','title'=>'01:00 pm - 03:00 pm'],['value'=>'16:00','title'=>'03:00 pm - 06:00 pm']]],'filters'=>$filters]);
    }
    public function send_request_new()
    {
        $post=$this->masterPost();$id=$this->customerId();$services=$this->services();$service=$services[(int)($post['service']??0)]??null;
        $pickup=$this->customerRow('pickup',(int)($post['pickup_point']??0));
        if (!$service||!$pickup||$pickup->status!=='On'||!in_array($post['panel']??'', $service->vendor_array,true)||!ctype_digit((string)($post['package_count']??''))||(int)$post['package_count']<1||!is_numeric($post['weight']??null)||(float)$post['weight']<=0) return $this->portalAjax('<span class="text-danger">Invalid pickup details.</span>');
        $date=strtotime((string)($post['pickup_date']??''));$time=$post['pickup_time']??'';
        if ($date===false||!preg_match('/^\d{2}:\d{2}$/D',(string)$time)||strtotime(date('Y-m-d',$date).' '.$time)<=time()) return $this->portalAjax('<span class="text-danger">Select a future pickup slot.</span>');
        $user=$this->customerData();$balance=$this->supportmodel->wallet(['login_id'=>$id,'status'=>'Confirm']);
        if ($user->wallet==='Prepaid'&&(float)$balance+(float)$user->capping<=0) return $this->portalAjax('<span class="text-danger">Insufficient wallet balance.</span>');
        try{
            $result=(new \App\Controllers\Admin\PickupWarehouse())->createForBookedOrder(['userid'=>$id,'pickup_point'=>$pickup->id,'panel'=>$service->pickup_vendor_name,'pickup_date'=>date('Y-m-d',$date),'pickup_time'=>$time,'package_count'=>(int)$post['package_count'],'weight'=>(float)$post['weight'],'service'=>$service->id]);
            return $this->portalAjax(!empty($result['status'])?'<span class="text-success">Successfully Created Pickup Request.</span>':'<span class="text-danger">'.esc($result['message']??'Pickup request failed.').'</span>');
        }catch(\Throwable $e){return $this->portalAjax('<span class="text-danger">Pickup request could not be completed.</span>');}
    }
    public function index($offset=0)
    {
        $filters=$this->accountListFilters('customer_warehouse',$offset,['nickname']);
        $builder=Database::connect()->table('pickup')->where('login_id',$this->customerId())->where('status !=','Delete');
        if (!empty($filters['nickname'])) $builder->groupStart()->like('nickname',$filters['nickname'])->orLike('pincode',$filters['nickname'])->groupEnd();
        $page=$this->customerPageRows($builder,'warehouse/index',3,$offset);
        return $this->portalPage('Pickup Points','pickup',['data'=>$page['rows'],'links'=>$page['links'],'count'=>$offset,'state'=>$this->supportmodel->show('state','ASC'),'gati'=>0,'filters'=>$filters]);
    }
    public function submit()
    {
        $post=$this->masterFields(['nickname','name','phone','pincode','city','state','address','email','type']);
        foreach(['nickname','name','phone','pincode','city','state','address'] as $field) if (!is_string($post[$field]??null)||trim($post[$field])==='') return $this->portalAjax('Complete pickup point details.',400);
        if (!preg_match('/^\d{10}$/D',$post['phone'])||!preg_match('/^\d{6}$/D',$post['pincode'])) return $this->portalAjax('Invalid mobile or pincode.',400);
        if ($this->supportmodel->getRows('pickup',['login_id'=>$this->customerId(),'nickname'=>$post['nickname'],'status !='=>'Delete'])) return $this->portalAjax('Pickup name already exists.',400);
        $payload=['pin_code'=>$post['pincode'],'city'=>$post['city'],'state'=>$post['state'],'country'=>'India','address_details'=>['address'=>$post['address'],'contact_person'=>$post['name'],'phone_number'=>$post['phone']],'name'=>$post['nickname'],'ret_address'=>['address'=>$post['address'],'pin'=>$post['pincode']]];
        $confirmed=false;
        foreach($this->supportmodel->select_rows('b2b-partner','jwt','ASC',"title LIKE '%Delhivery%'") as $partner){
            if (empty($partner->jwt)) continue;
            try{$resp=service('curlrequest')->post('https://ltl-clients-api.delhivery.com/client-warehouse/create/',['headers'=>['Authorization'=>'Bearer '.$partner->jwt],'json'=>$payload,'timeout'=>15]);$confirmed=$confirmed||!empty(json_decode($resp->getBody(),true)['success']);}catch(\Throwable $e){}
        }
        if (!$confirmed) return $this->portalAjax('Warehouse registration was not confirmed by the carrier.');
        unset($post['email'],$post['type']);$post['login_id']=$this->customerId();$post['status']='On';
        return $this->portalAjax($this->supportmodel->insert('pickup',$post)?'1':'Warehouse save failed.');
    }
    public function show()
    {
        $row=$this->customerRow('pickup',(int)$this->masterPost('id'));if (!$row) return $this->portalAjax('Pickup point not found.',404);
        return $this->portalAjax('<div class="modal-content"><div class="modal-header"><h5>'.esc($row->nickname).'</h5></div><div class="modal-body"><p>'.esc($row->name.' '.$row->phone).'</p><p>'.esc($row->address.' '.$row->city.' '.$row->state.' '.$row->pincode).'</p></div><div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Close</button></div></div>');
    }
    public function edit()
    {
        $row=$this->customerRow('pickup',(int)$this->masterPost('id'));if (!$row) return $this->portalAjax('Pickup point not found.',404);
        return $this->portalAjax('<div class="modal-content"><div class="modal-header"><h5>Update mobile number</h5></div>'.form_open('warehouse/update/'.$row->id).csrf_field().'<div class="modal-body"><input name="phone" class="form-control" required value="'.esc($row->phone,'attr').'"></div><div class="modal-footer"><button class="btn btn-primary">Update</button></div>'.form_close().'</div>');
    }
    public function update($id)
    {
        $row=$this->customerRow('pickup',(int)$id);$phone=$this->masterPost('phone');
        if (!$row||!is_string($phone)||!preg_match('/^\d{10}$/D',$phone)) return $this->accountFeedback(false,'Invalid mobile number.','warehouse');
        $payload=['phone'=>$phone,'city'=>$row->city,'name'=>$row->nickname,'pin'=>$row->pincode,'address'=>$row->address,'country'=>'India','registered_name'=>$row->nickname,'return_address'=>$row->address,'return_pin'=>$row->pincode,'return_city'=>$row->city,'return_state'=>$row->state,'return_country'=>'India'];
        foreach($this->supportmodel->select_rows('b2b-partner','jwt','ASC',"title LIKE '%Delhivery%'") as $partner){
            try{$response=service('curlrequest')->post('https://track.delhivery.com/api/backend/clientwarehouse/edit/',['headers'=>['Authorization'=>'Bearer '.$partner->jwt],'json'=>$payload,'timeout'=>15]);if(!empty(json_decode($response->getBody(),true)['success'])){$this->supportmodel->update('pickup',['phone'=>$phone],$row->id);return $this->accountFeedback(true,'Mobile number updated.','warehouse');}}catch(\Throwable $e){}
        }
        return $this->accountFeedback(false,'Carrier did not confirm the mobile update.','warehouse');
    }
    public function remove()
    {
        $row=$this->customerRow('pickup',(int)$this->masterPost('id'));if (!$row) return $this->portalAjax('Pickup point not found.',404);
        return $this->portalAjax('<div class="modal-content"><div class="modal-header"><h5>Remove Pickup Point</h5></div>'.form_open('warehouse/delete/'.$row->id).csrf_field().'<div class="modal-body">Remove '.esc($row->nickname).'?</div><div class="modal-footer"><button class="btn btn-danger">Remove</button><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button></div>'.form_close().'</div>');
    }
    public function delete($id){$row=$this->customerRow('pickup',(int)$id);return $this->accountFeedback($row&&$this->supportmodel->update('pickup',['status'=>'Delete'],$row->id),'Pickup point updated.','warehouse');}
    public function onoff()
    {
        $row=$this->customerRow('pickup',(int)$this->masterPost('id'));
        if (!$row||$row->status==='Delete') return $this->accountFeedback(false,'Pickup point unavailable.','warehouse');
        $this->supportmodel->update('pickup',['status'=>$row->status==='On'?'Off':'On'],$row->id);return $this->masterRedirect('warehouse');
    }
    public function vendor_check(){
        $name=$this->masterPost('nickname');
        return $this->portalAjax(is_string($name)&&trim($name)!==''&&!$this->supportmodel->getRows('pickup',['nickname'=>trim($name)])?'1':'0');
    }
    public function state()
    {
        $pin=$this->masterPost('pincode');$row=$this->supportmodel->search_col('pincodes','city,state',['pincode'=>$pin]);return $this->response->setHeader('X-CSRF-Token',csrf_hash())->setJSON(['city'=>$row->city??'','state'=>$row->state??'']);
    }
}