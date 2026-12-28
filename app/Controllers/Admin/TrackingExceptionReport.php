<?php
namespace App\Controllers\Admin;

use App\Models\NdrCommentModel;
use App\Models\NdrCsModel;
use Config\Database;
use Throwable;

class TrackingExceptionReport extends TicketingNdr
{
    protected string $entryType = 'NDR';

    private function restrictedCs(): ?int
    {
        $admin = session()->get('admin_user');
        return in_array((int)($admin->role ?? 0),[1,2],true) ? null : (int)session()->get('user_id');
    }

    private function scopedQuery(bool $excludeDelivered)
    {
        $db = Database::connect();
        $builder = $db->table('tracking_exception_report')->where('entry_type','NDR');
        $restricted = $this->restrictedCs();
        if ($restricted !== null) {
            $builder->whereIn('login_id',$db->table('registration')->select('id')->where('cs_person',$restricted));
        }
        if ($excludeDelivered) {
            $builder->where("NOT EXISTS (SELECT 1 FROM order_waybills AS delivered_order WHERE delivered_order.lrnum = CONVERT(tracking_exception_report.awb_no USING utf8) COLLATE utf8_general_ci AND delivered_order.login_id = tracking_exception_report.login_id AND delivered_order.awb_status = 'Delivered')",null,false);
        }
        return $builder;
    }

    private function ndrFilters($count): array
    {
        $filters = session()->get('ndr_list_filters') ?? [];
        if ($count === 'all') $filters = [];
        if ($this->request->getMethod() === 'POST' && $this->masterPost('apply')) {
            $filters = [];
            foreach (['awb','event_code','event_desc','date','date1','date2'] as $field) {
                $value = $this->masterPost($field);
                if (is_string($value)) $filters[$field] = trim($value);
            }
        }
        session()->set('ndr_list_filters',$filters);
        return $filters;
    }

    private function filteredQuery(array $filters)
    {
        $builder = $this->scopedQuery(true);
        foreach (['awb'=>'awb_no','event_code'=>'event_code','event_desc'=>'event_desc'] as $field=>$column) {
            if (!empty($filters[$field])) $builder->like($column,$filters[$field]);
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
            $builder->where('created_date >=',$range[0])->where('created_date <',date('Y-m-d',strtotime($range[1].' +1 day')));
        }
        return $builder;
    }

    private function chronological($builder)
    {
        return $builder->orderBy("COALESCE(STR_TO_DATE(event_datetime, '%d/%m/%Y %h:%i %p'), STR_TO_DATE(created_date, '%Y-%m-%d %H:%i:%s'))",'ASC',false)->orderBy('id','ASC');
    }

    public function index($count = 0)
    {
        $filters = $this->ndrFilters($count);
        $offset = is_numeric($count) && $this->request->getMethod() !== 'POST' ? max(0,(int)$count) : 0;
        $total = $this->filteredQuery($filters)->countAllResults();
        $this->masterPagination(['base_url'=>site_url('admin/TrackingExceptionReport/index'),'total_rows'=>$total,'per_page'=>20,'uri_segment'=>4]);
        $rows = $this->chronological($this->filteredQuery($filters))->limit(20,$offset)->get()->getResult();
        $data = [
            'res'=>$rows,'filters'=>$filters,'count'=>$offset,'links'=>$this->masterLinks(),
            'unread_counts'=>(new NdrCommentModel())->unread_counts($rows,session()->get('user_id')),
        ];
        foreach (['awb','event_code','event_desc','date'] as $key) $data['filter_'.$key]=$filters[$key]??'';
        $data['date1']=$filters['date1']??'';
        $data['date2']=$filters['date2']??'';
        $this->masterView('admin/header',['page_title'=>'Tracking Exception Report']);
        $this->masterView('admin/tracking_exception_report',$data);
        return $this->masterView('admin/footer');
    }

    public function cs_overview()
    {
        $model = new NdrCsModel();
        $restricted = $this->restrictedCs();
        $data = ['summary'=>$model->summary($restricted),'selected_cs'=>null];
        if ($this->request->getGet('cs') !== null) {
            $csId = (int)$this->request->getGet('cs');
            if ($restricted !== null && $csId !== $restricted) return $this->response->setStatusCode(403)->setBody('You cannot access this CS assignment.');
            foreach ($data['summary'] as $row) if ((int)$row->cs_id === $csId) $data['selected_cs']=$row;
            if (!$data['selected_cs']) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            $state = (string)$this->request->getGet('state');
            $data['selected_state'] = in_array($state,['Open','Pending','Closed'],true) ? $state : 'All';
            $data['offset'] = max(0,(int)$this->request->getGet('offset'));
            $data['filters'] = [];
            foreach (['customer','service','lr'] as $field) {
                $value = $this->request->getGet($field);
                $data['filters'][$field] = is_string($value) ? trim($value) : '';
            }
            $list = $model->lr_list($csId,$data['selected_state'],$data['offset'],20,$data['filters']);
            $data['res']=$list['rows'];
            $data['total']=$list['total'];
            $data['unread_counts']=(new NdrCommentModel())->unread_counts($data['res'],session()->get('user_id'));
        }
        $this->masterView('admin/header',['page_title'=>'CS NDR Overview']);
        $this->masterView('admin/ndr_cs_overview',$data);
        return $this->masterView('admin/footer');
    }

    public function export()
    {
        $stream = fopen('php://temp','w+');
        fwrite($stream,"\xEF\xBB\xBF");
        fputcsv($stream,['AWB','Customer','Vendor','Event Code','Event Description','Event Date','Expected Date','Delivery Date','Comments','Status','Created Date']);
        $fields=['awb_no','customer_name','vendor_name','event_code','event_desc','event_datetime','expected_date','delivery_date','comments','status','created_date'];
        foreach ($this->chronological($this->scopedQuery(false))->get()->getResult() as $row) {
            $values=[];
            foreach ($fields as $field) {
                $value=(string)($row->$field??'');
                $values[]=preg_match('/^[\s]*[=+@-]/u',$value) ? "'".$value : $value;
            }
            fputcsv($stream,$values);
        }
        return $this->masterCsvResponse($stream,'all-ndr-'.date('Y-m-d').'.csv');
    }

    public function send_mail()
    {
        $id=(int)$this->masterPost('login_id');
        $customer=$this->supportmodel->find('registration',$id);
        $restricted=$this->restrictedCs();
        if (!$customer || ($restricted!==null && (int)$customer->cs_person!==$restricted)) return $this->response->setStatusCode(403)->setJSON(['status'=>false,'message'=>'Customer not found or access denied.']);
        $config=config('Email');
        if (!filter_var($customer->email??'',FILTER_VALIDATE_EMAIL) || !filter_var($config->fromEmail,FILTER_VALIDATE_EMAIL)) return $this->response->setJSON(['status'=>false,'message'=>'Customer email or SMTP sender is missing.']);
        $message='<p>Dear Customer,</p><p>Your shipment or shipments booked with us has an exception. We request you to please refer to the exception remarks and provide us with the details requested.</p><p>Please reach out to your Customer Service representative for further help and support so that our Customer Service team can assist you in coordinating this delivery.</p><p>Regards,<br><strong>PRAKASH AIR FREIGHT INDIA PVT LTD</strong></p>';
        try {
            $mail=service('email');
            $mail->clear(true);
            $sent=$mail->setFrom($config->fromEmail,$config->fromName)->setTo($customer->email)->setSubject('Shipment Exception Notification')->setMailType('html')->setMessage($message)->send();
        } catch(Throwable $e) {$sent=false;}
        return $this->response->setJSON(['status'=>$sent,'message'=>$sent?'Mail sent successfully.':'Mail could not be sent.']);
    }
}