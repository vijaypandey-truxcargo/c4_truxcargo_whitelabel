<?php

namespace App\Controllers\Admin;

use Config\Database;

class B2BAddOrder extends MasterController
{
    protected function hasMasterPermission(): bool
    {
        return in_array('Add Order',session()->get('admin_permission')??[],true);
    }

    public function initController(\CodeIgniter\HTTP\RequestInterface $request,\CodeIgniter\HTTP\ResponseInterface $response,\Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request,$response,$logger);
        $response->setHeader('X-CSRF-Token',csrf_hash());
    }

    public function index()
    {
        $data=[
            'state'=>$this->supportmodel->show('state','ASC'),
            'customer_list'=>$this->supportmodel->select_rows('registration','id,first,last,code','ASC',['status'=>1]),
            'service'=>$this->supportmodel->select_rows('service','id,name,vendor','ASC',['status'=>1]),
            'dtdc_products'=>$this->supportmodel->show_condition('dtdc_product_types','ASC',['status'=>1]),
            'vendors'=>array_column($this->supportmodel->select_rows('vendor','id,name','ASC',['status'=>1]),'name','id'),
        ];
        $this->masterView('admin/header',['page_title'=>'Add Order']);
        $this->masterView('admin/add_order_client',$data);
        return $this->masterView('admin/footer');
    }

    private function vendors($serviceId): array
    {
        $service=$this->supportmodel->search('service',['id'=>$serviceId,'status'=>1]);
        if (!$service || empty($service->vendor)) return [];
        $ids=array_values(array_filter(array_map('intval',explode(',',(string)$service->vendor))));
        return $ids?Database::connect()->table('vendor')->whereIn('id',$ids)->where('status',1)->orderBy('name','ASC')->get()->getResult():[];
    }

    public function get_vendor_by_service()
    {
        $html='<option value="">Select Vendor</option>';
        foreach ($this->vendors((int)$this->masterPost('service_id')) as $vendor) $html.='<option value="'.(int)$vendor->id.'">'.esc($vendor->name).'</option>';
        return $this->response->setBody($html);
    }

    public function serach_pickup()
    {
        $html='<option value="">Pickup Point</option>';
        foreach ($this->supportmodel->select_rows('pickup','id,nickname,address','ASC',['login_id'=>(int)$this->masterPost('cus_id')]) as $pick) {
            $html.='<option value="'.(int)$pick->id.'">'.esc($pick->nickname.' - '.$pick->address).'</option>';
        }
        return $this->response->setBody($html);
    }

    private function addressCard($row,bool $checked=false): string
    {
        return '<div class="courier"><div class="row"><div style="padding:15px;width:5%"><input type="radio" name="customer_id" value="'.(int)$row->id.'" '.($checked?'checked':'').' class="pull-left"></div><div class="col-lg-11"><p><b>Contact Person :</b> '.esc($row->name).'</p><p><b>Company :</b> '.esc($row->company).'</p><p><b>Address :</b> '.esc($row->address.' '.$row->city.', '.$row->state.' - '.$row->pincode).'</p></div></div></div>';
    }

    public function client_search_address()
    {
        $search=$this->masterPost('search');
        if (!is_string($search)) $search='';
        $rows=Database::connect()->table('address')->where('login_id',(int)$this->masterPost('login_id'))->like('pincode',trim($search))->orderBy('id','DESC')->get()->getResult();
        $html='';
        foreach ($rows as $row) $html.=$this->addressCard($row);
        return $this->response->setBody($html?:'<span class="red">Not Found!</span>');
    }

    public function client_add_address()
    {
        $post=$this->masterFields(['login_id','company','name','phone','address','pincode','city','state']);
        foreach (['login_id','name','phone','address','pincode','city','state'] as $key) {
            if (!isset($post[$key]) || !is_string($post[$key]) || trim($post[$key])==='') return $this->response->setStatusCode(400)->setBody('Complete consignee address details.');
        }
        if (!preg_match('/^\d{10}$/D',$post['phone']) || !preg_match('/^\d{6}$/D',$post['pincode']) || !$this->supportmodel->search('registration',['id'=>$post['login_id'],'status'=>1])) return $this->response->setStatusCode(400)->setBody('Invalid consignee details.');
        $post['company']=$post['company']??'';
        $row=$this->supportmodel->search('address',$post);
        if (!$row) {
            $id=$this->supportmodel->insert('address',$post);
            $row=$id?$this->supportmodel->find('address',$id):null;
        }
        return $row?$this->response->setBody($this->addressCard($row,true)):$this->response->setStatusCode(500)->setBody('Unable to save consignee.');
    }

    public function state()
    {
        $pin=$this->masterPost('pincode');
        $row=is_string($pin)&&preg_match('/^\d{6}$/D',$pin)?$this->supportmodel->search_col('pincodes','city,state',['pincode'=>$pin]):null;
        return $this->response->setJSON(['city'=>$row->city??'','state'=>$row->state??'']);
    }

    public function lrcheck()
    {
        $lr=$this->masterPost('lrnum');
        return $this->response->setJSON(is_string($lr)&&trim($lr)!==''?(int)$this->supportmodel->getRows('order_waybills',['lrnum'=>trim($lr)]):0);
    }

}
