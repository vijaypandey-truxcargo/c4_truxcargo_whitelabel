<?php

namespace App\Controllers\Admin;

use Config\Database;
use Throwable;

class B2BPod extends MasterController
{
    protected function hasMasterPermission(): bool
    {
        $permissions = session()->get('admin_permission') ?? [];
        return in_array('B2B MIS',$permissions,true)
            || (service('router')->methodName()==='epod' && in_array('B2B Order',$permissions,true));
    }

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request,$response,$logger);
        $response->setHeader('X-CSRF-Token',csrf_hash());
    }

    private function filters($count): array
    {
        $filters = session()->get('b2b_pod_filters') ?? [];
        if ($count === 'all') $filters=[];
        if ($this->request->getMethod()==='POST' && $this->masterPost('apply')) {
            $filters=[];
            foreach (['login_id','awb','service_id','date_type','from_date','to_date'] as $field) {
                $value=$this->masterPost($field);
                if (is_string($value)) $filters[$field]=trim($value);
            }
        }
        session()->set('b2b_pod_filters',$filters);
        return $filters;
    }

    private function deliveredOrders(array $filters)
    {
        $builder=Database::connect()->table('order_waybills')->where('awb_status','Delivered');
        foreach (['login_id','service_id'] as $field) {
            if (!empty($filters[$field]) && ctype_digit($filters[$field])) $builder->where($field,(int)$filters[$field]);
        }
        if (!empty($filters['awb'])) $builder->like('lrnum',$filters['awb']);
        $range=match($filters['date_type']??''){
            'Today'=>[date('Y-m-d'),date('Y-m-d')],
            'Yesterday'=>[date('Y-m-d',strtotime('-1 day')),date('Y-m-d',strtotime('-1 day'))],
            'Custom'=>[$filters['from_date']??'', $filters['to_date']??''],
            default=>[],
        };
        if (count($range)===2 && preg_match('/^\d{4}-\d{2}-\d{2}$/D',$range[0]) && preg_match('/^\d{4}-\d{2}-\d{2}$/D',$range[1]) && strtotime($range[0]) && strtotime($range[1])) {
            $builder->where('delivered >=',$range[0])->where('delivered <',date('Y-m-d',strtotime($range[1].' +1 day')));
        }
        return $builder;
    }

    public function index($count=0)
    {
        $filters=$this->filters($count);
        $offset=is_numeric($count) && $this->request->getMethod()!=='POST'?max(0,(int)$count):0;
        $total=$this->deliveredOrders($filters)->countAllResults();
        $this->masterPagination(['base_url'=>site_url('admin/order/pod'),'total_rows'=>$total,'per_page'=>10,'uri_segment'=>4]);
        $rows=$this->deliveredOrders($filters)->select('id,login_id,pickup,customer_id,lrnum,service_id,panel,delivered')->orderBy('id','DESC')->limit(10,$offset)->get()->getResult();
        $customers=$this->supportmodel->select_rows('registration','id,company,first,last,code','ASC');
        $services=$this->supportmodel->select_rows('service','id,name','ASC');
        $db=Database::connect();
        $pickupIds=array_unique(array_column($rows,'pickup'));
        $addressIds=array_unique(array_column($rows,'customer_id'));
        $data=[
            'code'=>$rows,'count'=>$offset,'links'=>$this->masterLinks(),
            'registration_list'=>$customers,'registration_map'=>array_column($customers,null,'id'),
            'service_list'=>$services,'service_map'=>array_column($services,null,'id'),
            'pickup_map'=>$pickupIds?array_column($db->table('pickup')->select('id,nickname')->whereIn('id',$pickupIds)->get()->getResult(),null,'id'):[],
            'address_map'=>$addressIds?array_column($db->table('address')->select('id,name')->whereIn('id',$addressIds)->get()->getResult(),null,'id'):[],
        ];
        foreach (['login_id','awb','service_id','date_type','from_date','to_date'] as $field) $data['selected_'.$field]=$filters[$field]??'';
        $this->masterView('admin/header',['page_title'=>'POD Report']);
        $this->masterView('admin/pod_report',$data);
        return $this->masterView('admin/footer');
    }

    public function pod_export()
    {
        $stream=fopen('php://temp','w+');
        fputcsv($stream,['#','Customer Name','Shipper','Consignee','AWB','Service','Delivery Date','POD Link']);
        $rows=Database::connect()->table('order_waybills AS o')
            ->select('o.lrnum,o.delivered,r.company,p.nickname,a.name AS consignee,s.name AS service')
            ->join('registration r','r.id=o.login_id','left')
            ->join('pickup p','p.id=o.pickup','left')
            ->join('address a','a.id=o.customer_id','left')
            ->join('service s','s.id=o.service_id','left')
            ->where('o.awb_status','Delivered')->orderBy('o.id','ASC')->get();
        $index=0;
        while ($row=$rows->getUnbufferedRow()) {
            $link=site_url('admin/order/pod_download/'.rawurlencode($row->lrnum));
            fputcsv($stream,[++$index,$row->company??'N/A',$row->nickname??'N/A',$row->consignee??'N/A',$row->lrnum,$row->service??'N/A',$row->delivered,'=HYPERLINK("'.$link.'","View")']);
        }
        return $this->masterCsvResponse($stream,'POD_Report_'.date('Ymd_His').'.csv');
    }

    protected function podOrder(string $lrnum)
    {
        return $this->supportmodel->search('order_waybills',['lrnum'=>$lrnum,'awb_status'=>'Delivered']);
    }

    private function partnerDocument(string $lrnum): ?array
    {
        if (!preg_match('/^[A-Za-z0-9_-]{1,100}$/D',$lrnum)) return null;
        $order=$this->podOrder($lrnum);
        if (!$order) return null;
        $panel=(string)$order->panel;
        $api=$this->supportmodel->search_col('b2b-partner','jwt,apikey',['title'=>$panel]);
        if (!$api) return null;
        $http=service('curlrequest');
        $options=['timeout'=>40,'connect_timeout'=>10,'http_errors'=>false];
        try {
            if (stripos($panel,'DTDC')!==false) {
                if (empty($api->apikey)) return null;
                $response=$http->post('https://pxapi.dtdc.in/api/customer/integration/consignment/ePodLabel',$options+['headers'=>['api-key'=>$api->apikey],'json'=>['reference_number_list'=>[$lrnum]]]);
                $body=$response->getBody();
                return $response->getStatusCode()===200 && str_starts_with($body,'%PDF-') ? ['contents'=>$body,'mime'=>'application/pdf','ext'=>'pdf'] : null;
            }
            if ($panel==='Smartr') {
                $response=$http->get('https://api.smartr.in/api/v1/downloadEpod/',$options+['headers'=>['Authorization'=>'Bearer '.$api->jwt],'query'=>['awbs'=>$lrnum]]);
                $result=json_decode($response->getBody(),true);
                return !empty($result['success']) ? $this->urlDocument($result['data'][0]['epod']??'') : null;
            }
            if ($panel==='Vxpress') {
                $response=$http->post('https://vxpress.vijayant.in/integration/pods/list.json',$options+['headers'=>['X-ShipX-API-Key'=>$api->apikey],'json'=>['lr'=>['service_provider_code'=>'VX','number'=>$lrnum]]]);
                $result=json_decode($response->getBody(),true);
                $url=$result['lrs'][0]['pod_image_url']??null;
                return is_array($url) ? $this->urlDocument(($url['scheme']??'').'://'.($url['host']??'').($url['path']??'')) : null;
            }
            if (stripos($panel,'Critical Log')!==false) {
                $response=$http->post('https://www.ecritica.co/eFreightLive/api/tracking.php',$options+['json'=>['Auth'=>$api->apikey,'DocketNo'=>$lrnum]]);
                $result=json_decode($response->getBody(),true);
                $body=base64_decode($result['data']['docketDetails']['pod_base64_encoded']??'',true);
                if (!$body) return null;
                $info=@getimagesizefromstring($body);
                $mime=$info['mime']??'';
                return in_array($mime,['image/jpeg','image/png'],true) ? ['contents'=>$body,'mime'=>$mime,'ext'=>$mime==='image/png'?'png':'jpg'] : null;
            }
            if (in_array($panel,['Ekart B2B','Gati','Oxyzen'],true) || stripos($panel,'Bluedart')!==false || empty($api->jwt)) return null;
            $response=$http->get('https://ltl-clients-api.delhivery.com/document/download',$options+['headers'=>['Authorization'=>'Bearer '.$api->jwt],'query'=>['lrn'=>$lrnum,'doc_type'=>'LM_POD','audo_download'=>'false','version'=>'latest']]);
            $result=json_decode($response->getBody(),true);
            return !empty($result['success'])?$this->urlDocument($result['data']['files'][0]['url']??''):null;
        } catch(Throwable $e) {
            log_message('error','B2B POD request failed.');
            return null;
        }
    }

    private function urlDocument($url): ?array
    {
        if (!is_string($url) || !filter_var($url,FILTER_VALIDATE_URL) || !in_array(strtolower((string)parse_url($url,PHP_URL_SCHEME)),['https','http'],true)) return null;
        $ext=strtolower(pathinfo((string)parse_url($url,PHP_URL_PATH),PATHINFO_EXTENSION));
        return ['url'=>$url,'ext'=>in_array($ext,['jpg','jpeg','png','pdf'],true)?$ext:'pdf'];
    }

    public function epod()
    {
        $lrnum=$this->masterPost('lrnum');
        $document=is_string($lrnum)?$this->partnerDocument($lrnum):null;
        $html='<div class="modal-header"><h4 class="modal-title"><strong>Proof of delivery'.($document?'':' is not available.').'</strong></h4></div>';
        if ($document) {
            $url=$document['url']??('data:'.$document['mime'].';base64,'.base64_encode($document['contents']));
            $safe=esc($url,'attr');
            $html.='<div class="modal-body">';
            if ($document['ext']==='pdf') $html.='<a href="'.$safe.'" class="btn btn-primary" download="POD_'.esc($lrnum,'attr').'.pdf" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i> Download ePOD</a>';
            else $html.='<a href="'.$safe.'" download="POD_'.esc($lrnum,'attr').'.'.$document['ext'].'" target="_blank" rel="noopener noreferrer"><img src="'.$safe.'" alt="Proof of delivery" style="max-width:100%"></a>';
            $html.='</div>';
        }
        return $this->response->setBody($html.'<div class="modal-footer"><button type="button" class="btn btn-danger" data-dismiss="modal">Ok</button></div>');
    }

    public function pod_download($lrnum)
    {
        $document=$this->partnerDocument($lrnum);
        if (!$document) {
            $fallback=FCPATH.'uploads/epod/pod_not_available.pdf';
            if (is_file($fallback)) return $this->masterDownload($fallback);
            return $this->response->setStatusCode(404)->setBody('Proof of delivery is not available.');
        }
        if (isset($document['url'])) return redirect()->to($document['url']);
        return $this->response->download('POD_'.$lrnum.'.'.$document['ext'],$document['contents']);
    }
}
