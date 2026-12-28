<?php

namespace App\Controllers\Admin;

use Config\Database;

class B2BMis extends B2BOrder
{
    protected function hasMasterPermission(): bool
    {
        return in_array('B2B MIS', session()->get('admin_permission') ?? [], true);
    }

    private function misFilters($count=0): array
    {
        $filters = session()->get('b2b_mis_filters') ?? [];
        if ($count === 'all') $filters = [];
        if ($count === 'today') $filters = ['date'=>'Today'];
        if ($this->request->getMethod() === 'POST' && $this->masterPost('apply')) {
            $filters = [];
            foreach (['login_id','lrn','payment','cutoff','date','date1','date2'] as $field) {
                $value = $this->masterPost($field);
                if (is_string($value)) $filters[$field] = trim($value);
            }
            foreach (['status','panel'] as $field) {
                $values = $this->masterPost($field);
                if (is_array($values)) $filters[$field] = array_values(array_filter($values,'is_string'));
            }
        }
        $filters += ['status'=>['All'],'panel'=>['All'],'date'=>'All'];
        session()->set('b2b_mis_filters',$filters);
        return $filters;
    }

    public function index($count=0)
    {
        $filters = $this->misFilters($count);
        $offset = is_numeric($count) && $this->request->getMethod() !== 'POST' ? max(0,(int)$count) : 0;
        $total = $this->orders($filters,true)->countAllResults();
        $this->masterPagination(['base_url'=>site_url('admin/order/mis'),'total_rows'=>$total,'per_page'=>20,'uri_segment'=>4]);
        $rows = $this->orders($filters,true)->orderBy('id','DESC')->limit(20,$offset)->get()->getResult();
        foreach ($rows as $row) {
            $service = $this->supportmodel->find_col('service','name',$row->service_id);
            $row->service_name = $service->name ?? 'NA';
        }
        $customers = $this->supportmodel->select_rows('registration','id,code,first,last','ASC');
        $map = array_column($customers,null,'id');
        $emptyAddress = (object)['nickname'=>'','name'=>'','address'=>'','city'=>'','state'=>'','pincode'=>'','phone'=>''];
        $data = [
            'filters'=>$filters,'count'=>$offset,'links'=>$this->masterLinks(),'mis'=>$rows,'key'=>$customers,
            'partner'=>$this->supportmodel->select_rows('b2b-partner','title','ASC','title NOT LIKE "%Startup%" AND title NOT LIKE "%Small%" AND title NOT LIKE "%Enterprise%"'),
            'user'=>static function($id) use($map) {
                $r=$map[$id]??null;
                if (!$r) return 'NA';
                return '<span class="mis-customer-code"><b>'.esc(trim((string)$r->code)?:'NA').'</b><br><span class="mis-customer-name" role="button" tabindex="0" title="Click to view full customer name">'.esc(trim($r->first.' '.$r->last)?:'NA').'</span></span>';
            },
            'divisor'=>function($panel,$id){
                return $this->supportmodel->search('matrix_charge',['login_id'=>$id,'panel'=>$panel])
                    ?: $this->supportmodel->search('matrix_charge',['login_id'=>'','panel'=>$panel]);
            },
            'pickup'=>fn($id)=>$this->supportmodel->find('pickup',$id) ?: $emptyAddress,
            'consignee'=>fn($id)=>$this->supportmodel->find('address',$id) ?: $emptyAddress,
        ];
        $counts = array_column($this->orders($filters,true)->select('awb_status, COUNT(*) AS total',false)->groupBy('awb_status')->get()->getResult(),'total','awb_status');
        foreach (['delivered'=>'Delivered','rto'=>'RTO','ofd'=>'Dispatched','pending'=>'Pending','transit'=>'In Transit','manifested'=>'Manifested','not_picked'=>'Not Picked','lost'=>'LOST'] as $key=>$status) {
            $data[$key]=(int)($counts[$status]??0);
        }
        $this->masterView('admin/header',['page_title'=>'MIS Report']);
        $this->masterView('admin/mis',$data);
        return $this->masterView('admin/footer');
    }

    public function report_all()
    {
        $stream = fopen('php://temp','w+');
        fputcsv($stream,["User Id","User Name","LRN","Master Waybill","Product","Order Id","No of Boxes","Actual Weight","Charged Weight","Courier Partner","Manifest Date","Pickup Date","Expected Date","Invoice Number","Invoice Value","Ewaybill","Insurance","Client Location/warehouse","Pickup Address","Pickup City","Pickup State","Pickup Pincode","Pickup Contact No","Consignee Name","Consignee Phone","Consignee Address","Destination City","Destination State","Destination Pincode","Last Scan Location","Last Scan Date","Current Status","Remarks","Delivered Date","Payment Type","Collectable COD","Profit Amount","Rates","Final Billable Weight","Freight Charges","FSC Charges","Forwards Frt Charges (Frt + FSC)","RTO Frt Charges (Frt + FSC)","Total FRT (FWD+RTO)","ROV","Insurance","COD","Waybill Charge","ODA","Handling Charge","FM Charge","Appointment Charge","Green Charge","GST","Charged Amount"]);
        $query = $this->orders($this->misFilters(),true)->orderBy('id','DESC')->get();
        while ($r = $query->getUnbufferedRow()) {
            $p = $this->supportmodel->find('registration',$r->login_id);
            $pick = $this->supportmodel->find('pickup',$r->pickup);
            $c = $this->supportmodel->find('address',$r->customer_id);
            $date = $r->pickupDate ?: $r->date;
            $days = $pick && $c && $pick->city === $c->city ? 1 : ($pick && $c && $pick->state === $c->state ? 3 : 7);
            $edd = date('d-m-Y',strtotime($date.' +'.$days.' days'));
            $invoice = array_sum(array_map('floatval',explode(',',(string)$r->n_value)));
            $mode = $r->topay==='Yes'?'To-Pay':($r->ftopay==='Yes'?'Franchise-ToPay':$r->d_mode);
            $forward = (float)$r->freight+(float)$r->fsc;
            $rto = $r->awb_status==='RTO'?$forward:0;
            $sum = (float)$r->lastpay*($r->awb_status==='RTO'?2:1);
            $gst = $sum-($sum*100/(100+(float)($p->gstpercentage??0)));
            $rov = $r->insurance==='Yes'?0:(float)$r->rov;
            $insurance = $r->insurance==='Yes'?(float)$r->rov:0;
            fputcsv($stream,[
                $p->username??'NA',trim(($p->first??'').' '.($p->last??''))?:'NA',$r->lrnum,explode(',',(string)$r->waybills)[0],$r->description,explode(',',(string)$r->order_id)[0],$r->qty,
                round((float)$r->weight,2),round((float)$r->cweight,2),$r->panel,date('d-m-Y h:i A',strtotime($r->date)),$r->pickupDate,$edd,explode(',',(string)$r->inv)[0],round($invoice,2),$r->ewaybill,$r->insurance,
                $pick->nickname??'',$pick->address??'',$pick->city??'',$pick->state??'',$pick->pincode??'',$pick->phone??'',$c->name??'',$c->phone??'',$c->address??'',$c->city??'',$c->state??'',$c->pincode??'',
                $r->statusLocation,$r->statusDate,$r->awb_status,$r->remark,$r->awb_status==='Delivered'?$r->statusDate:'',$mode,round((float)$r->amount,2),round((float)$r->profit,2),(float)$r->rate,(float)$r->cweight,
                round((float)$r->freight,2),round((float)$r->fsc,2),round($forward,2),round($rto,2),round($forward+$rto,2),round($rov,2),round($insurance,2),round((float)$r->cod,2),round((float)$r->docket,2),round((float)$r->oda,2),round((float)$r->handling,2),round((float)$r->fm,2),round((float)$r->abc,2),round((float)$r->green,2),round($gst,2),round($sum,2),
            ]);
        }
        return $this->masterCsvResponse($stream,'b2b_mis.csv');
    }

    public function customer_report_all()
    {
        $stream=fopen('php://temp','w+');
        fputcsv($stream,["AWB NUMBER","CONSIGNEE NAME","BOOKING DATE","EXPECTED DATE","VENDOR NAME","CONSIGNEE ADDRESS 1","DESTINATION PINCODE","ORIGIN NAME","ORIGIN ZONE","DESTINATION NAME","DESTINATION ZONE","CONSIGNEE CITY","MODE","EVENT DESCRIPTION","EVENT DATE","EVENT DELIVERY LOCATION","AWB STATE","CONSIGNEE PHONE","CUSTOMER NAME","CS PERSON NAME","INVOICE NUMBER"]);
        $query=$this->orders($this->misFilters(),true)->orderBy('id','DESC')->get();
        while ($r=$query->getUnbufferedRow()) {
            $p=$this->supportmodel->find('registration',$r->login_id);
            $pick=$this->supportmodel->find('pickup',$r->pickup);
            $c=$this->supportmodel->find('address',$r->customer_id);
            $service=$this->supportmodel->find_col('service','mode',$r->service_id);
            $cs=$this->supportmodel->find_col('users','userName',$p->cs_person??0);
            $origin=$this->supportmodel->search_col('sales_pincode','sale_zone',['pincode'=>$pick->pincode??'']);
            $destination=$this->supportmodel->search_col('sales_pincode','sale_zone',['pincode'=>$c->pincode??'']);
            $edd=date('d-m-Y',strtotime(($r->pickupDate?:$r->date).' +7 days'));
            fputcsv($stream,[$r->lrnum,$c->name??'',$r->date,$edd,$r->panel,$c->address??'',$c->pincode??'',$pick->state??'',$origin->sale_zone??'',$c->state??'',$destination->sale_zone??'',$c->city??'',$service->mode??'',$r->remark,$r->statusDate,$r->statusLocation,$r->awb_status,$c->phone??'',$pick->nickname??'',$cs->userName??'',explode(',',(string)$r->inv)[0]]);
        }
        return $this->masterCsvResponse($stream,'b2b_customer_mis.csv');
    }
}