<?php

namespace App\Controllers\Admin;

use Config\Database;
use Throwable;

class B2BOrder extends MasterController
{
    protected function hasMasterPermission(): bool
    {
        return in_array('B2B Order', session()->get('admin_permission') ?? [], true);
    }

    private function filters($count): array
    {
        $filters = session()->get('b2b_order_filters') ?? [];
        if ($count === 'all') $filters = [];
        if ($count === 'today') $filters = ['date'=>'Today'];
        if ($this->request->getMethod() === 'POST' && $this->masterPost('apply')) {
            $filters = [];
            $fields = $this->masterPost('apply') === 'Search' ? ['lrn'] : ['login_id','lrn','payment','status','panel','date','date1','date2'];
            foreach ($fields as $field) {
                $value = $this->masterPost($field);
                if (is_string($value)) $filters[$field] = trim($value);
            }
        }
        session()->set('b2b_order_filters', $filters);
        return $filters;
    }

    protected function orders(array $filters, bool $mis = false)
    {
        $builder = Database::connect()->table('order_waybills')->where('status','Complete');
        if (!empty($filters['login_id']) && ctype_digit($filters['login_id'])) $builder->where('login_id',(int)$filters['login_id']);
        $payment = $filters['payment'] ?? '';
        if ($payment === 'To-Pay') $builder->where('topay','Yes');
        elseif ($payment === 'Franchise-ToPay') $builder->where('ftopay','Yes');
        elseif (in_array($payment,['CoD','Prepaid'],true)) {
            $builder->like('d_mode',$payment)->where('topay','');
            if (!$mis) $builder->where('ftopay','');
        }
        if ($mis && in_array($filters['cutoff']??'',['Before','After'],true)) {
            $builder->where($filters['cutoff']==='Before' ? "TIME(date) <= '14:00:00'" : "TIME(date) > '14:00:00'",null,false);
        }
        if (!empty($filters['lrn'])) {
            $numbers = preg_split('/\s+/', $filters['lrn'], -1, PREG_SPLIT_NO_EMPTY);
            $builder->groupStart()->whereIn('lrnum',$numbers);
            if ($mis) {
                $builder->orWhereIn('waybills',$numbers);
            } else {
                foreach ($numbers as $number) $builder->orLike('waybills',$number);
            }
            $builder->groupEnd();
        }
        foreach (['status'=>'awb_status','panel'=>'panel'] as $filter=>$column) {
            $values = $filters[$filter] ?? '';
            if ($mis) {
                if (is_array($values) && $values && !in_array('All',$values,true)) $builder->whereIn($column,$values);
            } elseif ($values !== '' && $values !== 'All') {
                $builder->where($column,$values);
            }
        }
        $range = match($filters['date'] ?? '') {
            'Today'=>[date('Y-m-d'),date('Y-m-d')],
            'Yesterday'=>[date('Y-m-d',strtotime('-1 day')),date('Y-m-d',strtotime('-1 day'))],
            '7 Days'=>[date('Y-m-d',strtotime('-6 days')),date('Y-m-d')],
            '30 Days'=>[date('Y-m-d',strtotime('-29 days')),date('Y-m-d')],
            'This Month'=>[date('Y-m-01'),date('Y-m-t')],
            'Last Month'=>[date('Y-m-01',strtotime('first day of last month')),date('Y-m-t',strtotime('first day of last month'))],
            'Custom Range'=>[$filters['date1']??'', $filters['date2']??''],
            default=>[],
        };
        if (count($range)===2 && preg_match('/^\d{4}-\d{2}-\d{2}$/D',$range[0]) && preg_match('/^\d{4}-\d{2}-\d{2}$/D',$range[1]) && strtotime($range[0]) && strtotime($range[1])) {
            $builder->where('date >=',$range[0])->where('date <',date('Y-m-d',strtotime($range[1].' +1 day')));
        }
        return $builder;
    }

    public function index($count=0)
    {
        $this->processPendingManifest();
        $filters = $this->filters($count);
        $offset = is_numeric($count) && $this->request->getMethod() !== 'POST' ? max(0,(int)$count) : 0;
        $total = $this->orders($filters)->countAllResults();
        $this->masterPagination(['base_url'=>site_url('admin/order/index'),'total_rows'=>$total,'per_page'=>20,'uri_segment'=>4]);
        $rows = $this->orders($filters)->select('id,login_id,lrnum,waybills,order_id,awb_status,date,d_mode,pickup,amount,topay,ftopay,panel,profit,service_id,add_by')->orderBy('id','DESC')->limit(20,$offset)->get()->getResult();
        $customers = $this->supportmodel->select_rows('registration','id,code,first,last','ASC');
        $map = array_column($customers,null,'id');
        $data = ['filters'=>$filters,'count'=>$offset,'links'=>$this->masterLinks(),'arr'=>[],'key'=>$customers];
        foreach ($rows as $row) {
            $pickup = $this->supportmodel->find_col('pickup','city,state',$row->pickup);
            $service = $this->supportmodel->find_col('service','name',$row->service_id);
            $mode = $row->topay === 'Yes' ? 'To-Pay' : ($row->ftopay === 'Yes' ? 'Franchise-ToPay' : ($row->d_mode === 'Prepaid' ? 'Prepaid' : 'COD'));
            $data['arr'][] = [
                'lrnum'=>$row->lrnum,'id'=>$row->id,'waybill'=>explode(',',(string)$row->waybills)[0],
                'order_id'=>explode(',',(string)$row->order_id)[0],'status'=>$row->awb_status,'date'=>$row->date,
                'manifested'=>$pickup->city??'','origin'=>$pickup->state??'','d_mode'=>$mode,
                'cod'=>$row->amount,'profit'=>$row->profit,'panel'=>$row->panel,'login_id'=>$row->login_id,
                'booking_by'=>$row->add_by==='Self'?'API':$row->add_by,'service_name'=>$service->name??'NA',
            ];
        }
        $data['user'] = static function($id) use ($map) {
            $customer = $map[$id] ?? null;
            if (!$customer) return 'NA';
            $code = esc(trim((string)$customer->code) ?: 'NA');
            $name = trim($customer->first.' '.$customer->last) ?: 'NA';
            return '<span class="mis-customer-code"><b>'.$code.'</b><br><span class="mis-customer-name" role="button" tabindex="0" title="'.esc($name,'attr').'">'.esc($name).'</span></span>';
        };
        $statusCounts = $this->orders($filters)->select('awb_status, COUNT(*) AS total',false)->groupBy('awb_status')->get()->getResult();
        $counts = array_column($statusCounts,'total','awb_status');
        foreach (['delivered'=>'Delivered','rto'=>'RTO','ofd'=>'Dispatched','pending'=>'Pending','transit'=>'In Transit','manifested'=>'Manifested','not_picked'=>'Not Picked','lost'=>'LOST'] as $key=>$status) {
            $data[$key] = (int)($counts[$status]??0);
        }
        $data['partner'] = $this->supportmodel->select_rows('b2b-partner','title','ASC','title NOT LIKE "%Startup%" AND title NOT LIKE "%Small%" AND title NOT LIKE "%Enterprise%"');
        $this->masterView('admin/header',['page_title'=>'All Order']);
        $this->masterView('admin/orders',$data);
        return $this->masterView('admin/footer');
    }

    private function processPendingManifest(): void
    {
        $db = Database::connect();
        $order = $db->table('order_waybills')->select('id,job_id,panel')->where('status','Processing')->orderBy('id','ASC')->get(1)->getRow();
        if (!$order || !$order->job_id) return;
        $partner = $this->supportmodel->search_col('b2b-partner','jwt',['title'=>$order->panel]);
        if (empty($partner->jwt)) return;
        try {
            $response = service('curlrequest')->get('https://ltl-clients-api.delhivery.com/manifest',[
                'query'=>['job_id'=>trim($order->job_id)],'headers'=>['Authorization'=>'Bearer '.$partner->jwt,'Accept'=>'application/json'],'timeout'=>10,'http_errors'=>false,
            ]);
            $result = json_decode($response->getBody(),true);
            $data = $result['data']??[];
            if (empty($result['success']) || ($data['status']??'') !== 'Complete' || empty($data['lrnum']) || !is_array($data['waybills']??null)) return;
            $db->transStart();
            $db->table('order_waybills')->where('id',$order->id)->where('status','Processing')->update(['lrnum'=>$data['lrnum'],'status'=>'Complete','waybills'=>implode(',',$data['waybills'])]);
            if ($db->affectedRows() > 0) {
                $db->table('wallet')->where('order_id',$order->job_id)->update(['reason'=>'Debit For Order Creation LR No : '.$data['lrnum']]);
            }
            $db->transComplete();
        } catch (Throwable $e) {
            if ($db->transStatus() === false) $db->transRollback();
            log_message('error','B2B pending manifest could not be refreshed.');
        }
    }

    public function report()
    {
        $ids = $this->masterPost('id');
        if (!is_array($ids)) return $this->response->setStatusCode(400)->setBody('Select at least one LR.');
        $ids = array_values(array_unique(array_filter($ids,static fn($id)=>is_scalar($id)&&ctype_digit((string)$id)&&(int)$id>0)));
        if (!$ids) return $this->response->setStatusCode(400)->setBody('Select at least one LR.');
        $rows = Database::connect()->table('order_waybills')->where('status','Complete')->whereIn('id',$ids)->get()->getResult();
        $stream = fopen('php://temp','w+');
        fputcsv($stream,['Waybill','Order Id','No of Boxes','Actual Weight','Charged Weight','Service','Manifest Date','Pickup Date','Expected Date','Consignee name','Destination City','Client Location/warehouse','Pick up Address','Pin code','Last Scan Location','Last Scan Date','Current Status','Status Type','Remarks','Payment Type']);
        foreach ($rows as $row) {
            $pick = $this->supportmodel->find('pickup',$row->pickup);
            $service = $this->supportmodel->find('service',$row->service_id);
            $destination = $this->supportmodel->find('address',$row->customer_id);
            $delivered = $row->awb_status === 'Delivered';
            fputcsv($stream,[
                $row->waybills??$row->waybill??'',$row->order_id,$row->qty,$row->weight,$row->cweight,$service->name??'',
                date('d-m-Y',strtotime($row->date)),$row->pickupDate,$row->edd,$destination->name??'',$destination->city??'',
                $pick->nickname??'',$pick->address??'',$pick->pincode??'',$row->statusLocation,$row->statusDate,$row->awb_status,
                $delivered?'Delivered':'Undelivered',$delivered?'Delivered To Consignee':$row->remark,$row->d_mode,
            ]);
        }
        return $this->masterCsvResponse($stream,'b2b-orders-'.date('Y-m-d').'.csv')->setHeader('X-CSRF-Token',csrf_hash());
    }

    public function bulk_mps()
    {
        $data=['lrnums'=>'','error'=>''];
        if ($this->request->getMethod()==='POST') {
            $input=$this->masterPost('lrnums');
            $data['lrnums']=is_string($input)?trim($input):'';
            $numbers=array_values(array_unique(array_filter(array_map('trim',explode(',',$data['lrnums'])),'strlen')));
            if (!$numbers) {
                $data['error']='Enter at least one LR number.';
            } else {
                helper('mps');
                $shipments=[];
                $missing=[];
                $invalid=[];
                foreach ($numbers as $number) {
                    $order=$this->supportmodel->search_col('order_waybills','customer_id,pickup,order_id,waybills,lrnum,panel,count',['lrnum'=>$number]);
                    if (!$order) {
                        $missing[]=$number;
                        continue;
                    }
                    $pieces=mps_pieces($order);
                    if (!$pieces || array_filter($pieces,static fn($piece)=>preg_match('/[^\x20-\x7E]/',(string)$piece))) {
                        $invalid[]=$number;
                        continue;
                    }
                    $shipments[]=[
                        'order'=>$order,'pieces'=>$pieces,
                        'address'=>$this->supportmodel->find_col('address','city',$order->customer_id),
                        'pickup'=>$this->supportmodel->find_col('pickup','city',$order->pickup),
                    ];
                }
                if ($missing||$invalid) {
                    $errors=[];
                    if ($missing) $errors[]='LR numbers not found: '.implode(', ',$missing).'.';
                    if ($invalid) $errors[]='Invalid MPS numbers for LR: '.implode(', ',$invalid).'.';
                    $data['error']=implode(' ',$errors).' Please correct these and generate again.';
                } else {
                    return $this->response->setHeader('Cache-Control','no-store')->setBody(view('admin/bulk_mps_labels',['shipments'=>$shipments]));
                }
            }
        }
        $this->masterView('admin/header',['page_title'=>'Bulk MPS Generate']);
        $this->masterView('admin/bulk_mps',$data);
        return $this->masterView('admin/footer');
    }}