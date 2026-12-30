<?php

namespace App\Controllers;

use Config\Database;

class CustomerOrders extends CustomerPortalBase
{
    private const STATUSES = [
        'manifested'=>['Manifested'], 'transit'=>['In Transit','Picked'],
        'dispatched'=>['Dispatched','Out For Delivery'], 'pending'=>['Pending','Undelivered'],
        'delivered'=>['Delivered'], 'returned'=>['RTO','Returned'],
        'notpicked'=>['Not Picked'], 'lost'=>['LOST'],
    ];

    private function orders(string $table,string $status,array $filters)
    {
        $b2b=$table==='order_waybills';
        $builder=Database::connect()->table($table)->where('login_id',$this->customerId());
        $builder->whereIn($b2b?'awb_status':'status',self::STATUSES[$status]);
        if($b2b) $builder->where('status','Complete');
        $payment=$filters['payment']??'All';
        if($payment==='To-Pay') $builder->where('topay','Yes');
        elseif($payment==='Franchise-ToPay') $builder->where('ftopay','Yes');
        elseif(in_array($payment,['COD','Prepaid'],true)) {
            $builder->like($b2b?'d_mode':'payment_mode',$payment)->where('topay','')->where('ftopay','');
        }
        if(ctype_digit((string)($filters['partner']??''))) {
            if($b2b) $builder->where('service_id',(int)$filters['partner']);
            else $builder->where('1=0',null,false);
        }
        if(!empty($filters['awb'])) {
            $builder->groupStart()->like('order_id',$filters['awb'])->orWhere($b2b?'lrnum':'waybill',$filters['awb'])->groupEnd();
        }
        return $builder;
    }

    public function index($status='manifested',$count=0)
    {
        if(!isset(self::STATUSES[$status])) $status='manifested';
        $sessionKey='customer_order_filters_'.$this->customerId();
        $filters=session()->get($sessionKey)??[];
        if(strtoupper($this->request->getMethod())==='POST'){
            $filters=[];
            if(!$this->masterPost('reset')){
                foreach(['awb','payment','partner'] as $field){
                    $value=$this->masterPost($field);
                    if(is_string($value)) $filters[$field]=trim($value);
                }
            }
            session()->set($sessionKey,$filters);
            return redirect()->to(site_url('all/index/'.$status));
        }
        if($status==='manifested') $this->refreshPendingManifest();
        $b2b=$this->orders('order_waybills',$status,$filters);
        $b2c=$this->orders('b2c_waybills',$status,$filters);
        $b2bTotal=$b2b->countAllResults(false);$b2cTotal=$b2c->countAllResults(false);
        $perPage=$b2bTotal&&$b2cTotal?10:20;
        $offset=max(0,(int)$count);
        $this->masterPagination(['base_url'=>site_url('all/index/'.$status),'total_rows'=>max($b2bTotal,$b2cTotal),'per_page'=>$perPage,'uri_segment'=>4]);
        $rowsB2B=$b2b->orderBy('id','DESC')->limit($perPage,$offset)->get()->getResult();
        $rowsB2C=$b2c->orderBy('id','DESC')->limit($perPage,$offset)->get()->getResult();
        $id=$this->customerId();
        $origin=fn($pickup)=>$this->addressText('pickup',(int)$pickup,'nickname');
        $customer=fn($address)=>$this->addressText('address',(int)$address,'name');
        return $this->portalPage('Your Orders','all_manifest',[
            'b2b'=>$rowsB2B,'b2c'=>$rowsB2C,'total'=>$b2bTotal+$b2cTotal,'status'=>$status,
            'count'=>$offset,'links'=>$this->masterLinks(),'filters'=>$filters,
            'services'=>$this->supportmodel->show_condition('service','ASC',['status'=>1]),
            'origin'=>$origin,'customer'=>$customer,
            'day'=>fn($partner,$zone)=>(int)($this->supportmodel->search_col('zone','day',['partner_id'=>$partner,'zone'=>$zone,'login_id'=>''])->day??0),
            'print'=>fn($lr)=>$this->labelLinks($lr,false),'bluedart_print'=>fn($lr)=>$this->labelLinks($lr,true),
        ]);
    }

    private function refreshPendingManifest(): void
    {
        $db=Database::connect();
        $orders=$db->table('order_waybills')->select('id,job_id,panel')->where(['login_id'=>$this->customerId(),'status'=>'Processing'])->orderBy('id','ASC')->get(3)->getResult();
        foreach($orders as $order){
            if(!$order->job_id) continue;
            $partner=$this->supportmodel->search_col('b2b-partner','jwt',['title'=>$order->panel]);
            if(empty($partner->jwt)) continue;
            try{
                $response=service('curlrequest')->get('https://ltl-clients-api.delhivery.com/manifest',['query'=>['job_id'=>trim($order->job_id)],'headers'=>['Authorization'=>'Bearer '.$partner->jwt,'Accept'=>'application/json'],'timeout'=>10,'http_errors'=>false]);
                $result=json_decode($response->getBody(),true);$data=$result['data']??[];
                if(empty($result['success'])||($data['status']??'')!=='Complete'||empty($data['lrnum'])||!is_array($data['waybills']??null)) continue;
                $db->transBegin();
                $db->table('order_waybills')->where(['id'=>$order->id,'login_id'=>$this->customerId(),'status'=>'Processing'])->update(['lrnum'=>$data['lrnum'],'status'=>'Complete','waybills'=>implode(',',$data['waybills'])]);
                if($db->affectedRows()>0) $db->table('wallet')->where(['login_id'=>$this->customerId(),'order_id'=>$order->job_id])->update(['reason'=>'Debit For Order Creation LR No : '.$data['lrnum']]);
                if(!$db->transStatus()||!$db->transCommit()) throw new \RuntimeException('Manifest update failed.');
            }catch(\Throwable $e){$db->transRollback();$db->resetTransStatus();log_message('error','Customer pending manifest refresh failed.');}
        }
    }

    private function addressText(string $table,int $id,string $name): string
    {
        $row=$this->customerRow($table,$id);
        return $row?esc($row->$name).'<br>'.esc($row->state.'-'.$row->pincode):'Unavailable';
    }

    private function labelLinks(string $lr,bool $bluedart): string
    {
        $html='';
        foreach(['a4'=>'A4 Size','sm'=>'4"X2"','md'=>'4"X2.5"','std'=>'3"X2"'] as $size=>$title){
            $route=$bluedart?'order/bluedart_label/'.rawurlencode($lr).'/'.$size:'order/label/'.$size.'/'.rawurlencode($lr);
            $html.='<a class="btn" target="_blank" href="'.esc(site_url($route),'attr').'"><i class="fa fa-barcode"></i> Shipping Label ('.esc($title).')</a>';
        }
        return $html;
    }

    public function report_b2b()
    {
        $stream=fopen('php://temp','w+');
        fputcsv($stream,['LRN','Master Waybill','Product','Order Id','No of Boxes','Actual Weight','Dimension Weight','Charged Weight','Dimension(cms)','Courier Partner','Manifest Date','Pickup Date','Expected Date','Invoice Number','Invoice Value','Ewaybill','Insurance','Client Location/warehouse','Pickup Address','Pickup City','Pickup Pincode','Consignee Name','Consignee Phone','Consignee Address','Destination City','Destination Pincode','Last Scan Location','Last Scan Date','Current Status','Remarks','Delivered Date','Payment Type','Collectable COD','Profit Amount','Charged Amount']);
        $db=Database::connect();
        $rows=$db->table('order_waybills')->where('login_id',$this->customerId())->orderBy('id','DESC')->get();
        while($row=$rows->getUnbufferedRow()){
            $pickup=$this->customerRow('pickup',(int)$row->pickup);
            $address=$this->customerRow('address',(int)$row->customer_id);
            $count=explode(',',(string)$row->count);$length=explode(',',(string)$row->length);$width=explode(',',(string)$row->width);$height=explode(',',(string)$row->height);
            $dimensions=[];$volume=0;
            $matrix=$this->supportmodel->search('matrix_charge',['login_id'=>$this->customerId(),'panel'=>$row->panel]);
            $divisor=max(1,(float)($matrix->divisor??4500));
            foreach($count as $i=>$qty){$dimensions[]=$qty.':'.($length[$i]??0).'x'.($width[$i]??0).'x'.($height[$i]??0);$volume+=(float)$qty*(float)($length[$i]??0)*(float)($width[$i]??0)*(float)($height[$i]??0)/$divisor;}
            $date=$row->pickupDate?:$row->date;
            $days=($pickup&&$address&&$pickup->city===$address->city)?1:(($pickup&&$address&&$pickup->state===$address->state)?3:7);
            $payment=$row->topay==='Yes'?'To-Pay':($row->ftopay==='Yes'?'Franchise ToPay':$row->d_mode);
            $this->accountCsvRow($stream,[$row->lrnum,$row->waybills,$row->description,$row->order_id,array_sum($count),$row->weight,round($volume,2),$row->cweight,implode('-',$dimensions),$row->panel,$row->date,$row->pickupDate,$date?date('d-m-Y',strtotime($date.' +'.$days.' days')):'',$row->inv,array_sum(explode(',',(string)$row->n_value)),$row->ewaybill,$row->insurance,$pickup->nickname??'',$pickup->address??'',$pickup->city??'',$pickup->pincode??'',$address->name??'',$address->phone??'',$address->address??'',$address->city??'',$address->pincode??'',$row->statusLocation,$row->statusDate,$row->awb_status,$row->remark,$row->delivered,$payment,$row->amount,$row->profit,$row->total]);
        }
        return $this->masterCsvResponse($stream,'All_LRs_Report_'.date('Ymd').'.csv');
    }

    public function track($id,$type='b2b')
    {
        $table=$type==='b2c'?'b2c_waybills':'order_waybills';
        $order=$this->customerRow($table,(int)$id);
        if(!$order) return $this->response->setStatusCode(404)->setBody('Order not found.');
        return $this->portalPage('Order Track','customer_order_track',['order'=>$order,'type'=>$type,'pickup'=>$this->customerRow('pickup',(int)$order->pickup),'address'=>$type==='b2c'?$order:$this->customerRow('address',(int)$order->customer_id)]);
    }
    public function track_b2c($id){return $this->track($id,'b2c');}

    public function b2c_pod($id)
    {
        $order=$this->customerRow('b2c_waybills',(int)$id);
        if(!$order) return $this->response->setStatusCode(404)->setBody('Order not found.');
        $partner=$this->supportmodel->find_col('partner','partner',$order->ship_with)??(object)['partner'=>''];
        return $this->portalPage('EPOD','b2c_epod',['res'=>$order,'partner'=>$partner,'epod'=>'']);
    }

    public function b2c_slip($waybill)
    {
        $order=$this->supportmodel->search('b2c_waybills',['waybill'=>$waybill,'login_id'=>$this->customerId()]);
        if(!$order) return $this->response->setStatusCode(404)->setBody('Order not found.');
        $pickup=$this->customerRow('pickup',(int)$order->pickup);
        $config=$this->supportmodel->find('config',1);
        $output=['data'=>[
            'mode'=>$order->payment_mode,'cod'=>$order->cod_amount,'mps'=>'','logo'=>base_url('uploads/profile/'.basename((string)$config->logo)),
            'pimg'=>'','pincode'=>$order->pin,'order_id'=>$order->order_id,'consignee_name'=>$order->name,
            'address'=>$order->address,'city'=>$order->city,'payment_mode'=>$order->payment_mode,
            'seller_name'=>$order->seller_name,'seller_address'=>$order->seller_add,'invoice_no'=>$order->seller_inv,
            'product'=>$order->products_desc,'total_amount'=>$order->total_amount,'return_add'=>$pickup->address??'',
        ]];
        return $this->printPage('Packaging Slip','b2c_label',compact('output','waybill'));
    }

    public function b2c_dtdc_slip($waybill,$shipWith)
    {
        $order=$this->supportmodel->search('b2c_waybills',['waybill'=>$waybill,'login_id'=>$this->customerId(),'ship_with'=>(int)$shipWith]);
        if(!$order||stripos((string)$order->img_link,'DTDC')===false) return $this->response->setStatusCode(404)->setBody('Order not found.');
        $partner=$this->supportmodel->find_col('partner','api',$order->ship_with);
        if(empty($partner->api)) return $this->response->setStatusCode(503)->setBody('DTDC label unavailable.');
        try{
            $response=service('curlrequest')->post('https://dtdcapi.shipsy.io/api/customer/integration/consignment/label/multipiece',['headers'=>['api-key'=>$partner->api],'json'=>['reference_number'=>$waybill],'timeout'=>40,'http_errors'=>false]);
            $result=json_decode($response->getBody(),true);$html='';
            foreach(($result['data']??[]) as $label){
                $pdf=base64_decode((string)($label['label']??''),true);
                if($pdf&&str_starts_with($pdf,'%PDF-')) $html.='<embed src="data:application/pdf;base64,'.base64_encode($pdf).'" style="width:100%;height:750px">';
            }
            if($html) return $this->response->setBody($html);
        }catch(\Throwable $e){}
        return $this->response->setStatusCode(502)->setBody('DTDC label unavailable.');
    }

    private function shippingData(string $lr): ?array
    {
        $order=$this->supportmodel->search('order_waybills',['lrnum'=>$lr,'login_id'=>$this->customerId()]);
        if(!$order) return null;
        $pickup=$this->customerRow('pickup',(int)$order->pickup);
        $address=$this->customerRow('address',(int)$order->customer_id);
        return $pickup&&$address?compact('order','pickup','address'):null;
    }

    private function printPage(string $title,string $view,array $data)
    {
        $data+=['page_title'=>$title,'body'=>'','user'=>$this->customerData(),'wconfig'=>$this->supportmodel->find('config',1)];
        return $this->response->setHeader('Cache-Control','no-store, private')->setBody(view('head',$data).view($view,$data).view('footer1',$data));
    }

    public function waybill($lr)
    {
        $data=$this->shippingData($lr);
        if(!$data) return $this->response->setStatusCode(404)->setBody('Order not found.');
        $order=$data['order'];$ship=$data['pickup'];$address=$data['address'];
        $output=['date'=>$order->date,'sgst'=>$order->seller_gst_tin,'cgst'=>$order->consignee_gst_tin,'lrnum'=>$order->lrnum,'waybill'=>explode(',',(string)$order->waybills)[0],
            'sname'=>$ship->name,'scompany'=>$ship->nickname,'sphone'=>$ship->phone,'saddress'=>$ship->address,'scity'=>$ship->city,'sstate'=>$ship->state,'spincode'=>$ship->pincode,
            'inv'=>$order->inv,'ivalue'=>array_sum(explode(',',(string)$order->n_value)),'ewaybill'=>$order->ewaybill,'description'=>$order->description,'order_id'=>$order->order_id,'weight'=>$order->weight,'cweight'=>$order->cweight,
            'cname'=>$address->name,'ccompany'=>$address->company,'cphone'=>$address->phone,'caddress'=>$address->address,'ccity'=>$address->city,'cstate'=>$address->state,'cpincode'=>$address->pincode,'cstore'=>'','topay'=>$order->topay,'ftopay'=>$order->ftopay,'cod'=>$order->amount];
        foreach(['length','width','height','count'] as $field) $output[$field]=explode(',',(string)$order->$field);
        $output['qty']=array_sum($output['count']);
        return $this->printPage('Waybill Copy','waybill',['output'=>$output]);
    }

    public function challan($lr)
    {
        $data=$this->shippingData($lr);
        return $data?$this->portalPage('Delivery Challan','delivery_challan',$data):$this->response->setStatusCode(404)->setBody('Order not found.');
    }

    public function mps_label($lr)
    {
        $data=$this->shippingData($lr);
        if(!$data) return $this->response->setStatusCode(404)->setBody('Order not found.');
        helper('mps');$data['pieces']=mps_pieces($data['order']);$data['page']='md3';
        return $this->printPage('MPS Label','bluedart_mps',$data);
    }

    public function bluedart_label($lr,$size='a4')
    {
        $data=$this->shippingData($lr);
        if(!$data||stripos($data['order']->panel,'bluedart')===false) return $this->response->setStatusCode(404)->setBody('Order not found.');
        $sizes=['a4'=>[8.27,11.69,'A4'],'sm'=>[4,2,'4x2'],'md'=>[4,2.5,'4x2.5'],'std'=>[3,2,'3x2']];
        if(!isset($sizes[$size])) $size='a4';
        $table=match($data['order']->panel){'Bluedart Surface'=>'bluedart_surface','Bluedart DP'=>'bluedart_dp',default=>'bluedart_air'};
        $data['code']=$this->supportmodel->search_col($table,'code,code1',['pincode'=>$data['pickup']->pincode])??(object)['code'=>'','code1'=>''];
        $data['code1']=$this->supportmodel->search_col($table,'code,code1',['pincode'=>$data['address']->pincode])??(object)['code'=>'','code1'=>''];
        [$data['label_width'],$data['label_height'],$data['label_size_title']]=$sizes[$size];$data['label_size']=$size;
        return $this->printPage('Shipping Label','bluedart_label',$data);
    }

    public function xpressbees_label($lr)
    {
        $data=$this->shippingData($lr);
        if(!$data||stripos($data['order']->panel,'xpressbees')===false) return $this->response->setStatusCode(404)->setBody('Order not found.');
        $data['code']=$this->supportmodel->search_col('xpressbees_pincode','sale_zone',['pincode'=>$data['pickup']->pincode])??(object)['sale_zone'=>''];
        return $this->printPage('Shipping Label','xpressbees_label',$data);
    }

    public function critical_log_label($lr)
    {
        $data=$this->shippingData($lr);
        if(!$data||stripos($data['order']->panel,'critical')===false) return $this->response->setStatusCode(404)->setBody('Order not found.');
        $city=$this->supportmodel->search_col('critical_log_city_image','city_image',['order_id'=>$lr]);
        $pdf=$city?base64_decode((string)$city->city_image,true):false;
        $data['city_pdf']=$pdf&&str_starts_with($pdf,'%PDF-')?'data:application/pdf;base64,'.base64_encode($pdf):'';
        return $this->printPage('Shipping Label','critical_log_label',$data);
    }

    public function dtdc_label($lr,$size='4x6')
    {
        $data=$this->shippingData($lr);
        if(!$data||stripos($data['order']->panel,'DTDC')===false) return $this->response->setStatusCode(404)->setBody('Order not found.');
        $codes=['4x6'=>'SHIP_LABEL_4X6','a4'=>'SHIP_LABEL_A4','a6'=>'SHIP_LABEL_A6','pod'=>'SHIP_LABEL_POD','route_a4'=>'ROUTE_LABEL_A4','route_4x4'=>'ROUTE_LABEL_4X4'];
        if(!isset($codes[$size])) return $this->response->setStatusCode(400)->setBody('Unsupported label size.');
        $api=$this->supportmodel->search_col('b2b-partner','apikey',['title'=>$data['order']->panel]);
        if(!$api||empty($api->apikey)) return $this->response->setStatusCode(503)->setBody('DTDC label API is unavailable.');
        $url=getenv('DTDC_LABEL_URL')?:'https://pxapi.dtdc.in/api/customer/integration/consignment/shippinglabel/stream';
        try{
            $result=service('curlrequest')->get($url,['headers'=>['api-key'=>$api->apikey,'Accept'=>'application/pdf'],'query'=>['reference_number'=>$lr,'label_code'=>$codes[$size],'label_format'=>'pdf'],'timeout'=>40,'http_errors'=>false]);
            if($result->getStatusCode()===200&&str_starts_with($result->getBody(),'%PDF-')) return $this->response->setContentType('application/pdf')->setHeader('Cache-Control','no-store, private')->setHeader('Content-Disposition','inline; filename="'.preg_replace('/[^A-Za-z0-9_-]/','',$lr).'-'.$size.'.pdf"')->setBody($result->getBody());
        }catch(\Throwable $e){}
        return $this->response->setStatusCode(502)->setBody(view('dtdc_label_unavailable',['lrnum'=>$lr]));
    }

    public function label($size,$lr)
    {
        $data=$this->shippingData($lr);
        if(!$data||!in_array($size,['a4','sm','md','std'],true)) return $this->response->setStatusCode(404)->setBody('Order not found.');
        if(stripos($data['order']->panel,'Delhivery')===false) return $this->mps_label($lr);
        $api=$this->supportmodel->search_col('b2b-partner','jwt',['title'=>$data['order']->panel]);
        if(!$api||empty($api->jwt)) return $this->response->setStatusCode(503)->setBody('Shipping label API is unavailable.');
        try{
            $result=service('curlrequest')->get('https://btob.api.delhivery.com/v2/get-label-urls/'.rawurlencode($size).'/'.rawurlencode($lr),['headers'=>['Authorization'=>'Bearer '.$api->jwt],'query'=>['document'=>'true'],'timeout'=>40,'http_errors'=>false]);
            $body=json_decode($result->getBody(),true);$links=[];
            foreach(($body['data']??[]) as $link) if(is_string($link)&&filter_var($link,FILTER_VALIDATE_URL)&&parse_url($link,PHP_URL_SCHEME)==='https') $links[]=$link;
            if($links) return $this->portalPage('Shipping Label','customer_order_label_links',['links'=>$links,'lr'=>$lr]);
        }catch(\Throwable $e){}
        return $this->response->setStatusCode(502)->setBody('Shipping label is currently unavailable.');
    }

    public function clone_order($lr)
    {
        $order=$this->supportmodel->search('order_waybills',['lrnum'=>$lr,'login_id'=>$this->customerId()]);
        if(!$order) return $this->accountFeedback(false,'Order unavailable for B2B cloning.','all');
        $pickup=$this->customerRow('pickup',(int)$order->pickup);$address=$this->customerRow('address',(int)$order->customer_id);
        if(!$pickup||!$address) return $this->accountFeedback(false,'Pickup or consignee unavailable.','all');
        $draft=[];
        foreach(['description','weight','amount','n_value','inv','seller_gst_tin','consignee_gst_tin','hsn','count','width','length','height','pickup','order_id','insurance','profit','weight_slab'] as $field) $draft[$field]=$order->$field??'';
        foreach(['company','name','phone','city','state','address'] as $field) $draft[$field]=$address->$field??'';
        $draft['login_id']=$this->customerId();$draft['pincode1']=$pickup->pincode;$draft['pincode2']=$address->pincode;
        $draft['invoice']=array_sum(explode(',',(string)$order->n_value));$draft['cod_amount']=$order->amount;
        $draft['mode']=$order->topay==='Yes'?'To-Pay':($order->ftopay==='Yes'?'Franchise-ToPay':($order->d_mode==='CoD'?'COD':$order->d_mode));
        $draft['slab']='B2B';$draft['date']=date('Y-m-d');$draft['ewaybill']='';$draft['email']='';unset($draft['amount']);
        $draftId=$this->supportmodel->insert('draft',$draft);
        return $draftId?redirect()->to(site_url('shipment/index/'.$draftId)):$this->accountFeedback(false,'Unable to clone order.','all');
    }
}
