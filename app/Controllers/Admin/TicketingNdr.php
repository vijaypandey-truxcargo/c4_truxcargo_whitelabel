<?php
namespace App\Controllers\Admin;

use Config\Database;
use Throwable;

class TicketingNdr extends MasterController
{
    protected string $entryType = 'EDD';

    protected function canAccessTicket($record): bool
    {
        if (!$record || $record->entry_type !== $this->entryType) return false;
        if ($this->entryType === 'EDD') return true;
        $admin = session()->get('admin_user');
        if (in_array((int)($admin->role ?? 0), [1,2], true)) return true;
        $customer = $this->supportmodel->find('registration',$record->login_id);
        return $customer && (int)$customer->cs_person === (int)session()->get('user_id');
    }

    protected function hasMasterPermission(): bool
    {
        return in_array('B2B Order',session()->get('admin_permission') ?? [],true);
    }

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request,$response,$logger);
        $response->setHeader('X-CSRF-Token',csrf_hash());
    }

    private function filters($count=0): array
    {
        $filters = session()->get('ticket_edd_filters') ?? [];
        if ($count==='all') $filters=[];
        if ($this->request->getMethod()==='POST' && $this->masterPost('apply')) {
            $filters=[];
            foreach (['login_id','lrn','status','date','date1','date2'] as $field) {
                $value=$this->masterPost($field);
                if (is_string($value)) $filters[$field]=trim($value);
            }
        }
        session()->set('ticket_edd_filters',$filters);
        return $filters;
    }

    private function ticketQuery(array $filters)
    {
        $builder=Database::connect()->table('tracking_exception_report AS ter')
            ->join('order_waybills AS ow','ter.awb_no = ow.lrnum')
            ->where('ter.entry_type','EDD')->where('ow.awb_status !=','Delivered');
        if (!empty($filters['login_id']) && ctype_digit($filters['login_id'])) $builder->where('ow.login_id',(int)$filters['login_id']);
        if (!empty($filters['lrn'])) $builder->whereIn('ter.awb_no',preg_split('/\s+/',trim($filters['lrn']),-1,PREG_SPLIT_NO_EMPTY));
        if (in_array($filters['status']??'',['Open','Pending','Close'],true)) $builder->where('ter.status',$filters['status']);
        $range=match($filters['date']??'') {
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
            $builder->where('ter.created_date >=',$range[0])->where('ter.created_date <',date('Y-m-d',strtotime($range[1].' +1 day')));
        }
        return $builder;
    }

    public function index($count=0)
    {
        $filters=$this->filters($count);
        $offset=is_numeric($count) && $this->request->getMethod()!=='POST'?max(0,(int)$count):0;
        $total=$this->ticketQuery($filters)->countAllResults();
        $this->masterPagination(['base_url'=>site_url('admin/ticketingNdr/index'),'total_rows'=>$total,'per_page'=>10,'uri_segment'=>4]);
        $customers=$this->supportmodel->select_rows('registration','id,first,last,code','ASC');
        $map=array_column($customers,null,'id');
        $data=[
            'filters'=>$filters,'count'=>$offset,'links'=>$this->masterLinks(),
            'res'=>$this->ticketQuery($filters)->select('ter.*, ow.panel, ow.d_mode AS mode, ow.awb_status')->orderBy('ter.id','DESC')->limit(10,$offset)->get()->getResult(),
            'key'=>$customers,
            'user'=>static function($id)use($map){$r=$map[$id]??null;return $r?esc($r->first.' '.$r->last).'<br><b>'.esc($r->code).'</b>':'NA';},
        ];
        $this->masterView('admin/header',['page_title'=>'All Ticketing']);
        $this->masterView('admin/ticketing_ndr',$data);
        return $this->masterView('admin/footer');
    }

    private function markRead($record,$customer): void
    {
        (new \App\Models\NdrCommentModel())->mark_read($record,$customer,session()->get('user_id') ?: session()->get('admin_login_id'));
    }

    public function reply()
    {
        $id = $this->masterPost('id');

        $data = $this->supportmodel->find('tracking_exception_report',$id);

        if (!$this->canAccessTicket($data)) {

            echo '<div class="modal-body text-center text-danger">
                    <strong>No record found!</strong>
                  </div>';

            return;
        }

        $currentStatus = in_array($data->status, ['Open', 'Pending', 'Close'], true) ? $data->status : 'Open';
        $recordDelay = $data->delay_reason ?? '';
        $selectedDelay = in_array($recordDelay, ['Consignor', 'Vendor', 'Consignee', 'Any approval'], true) ? $recordDelay : '';

        echo '
        <div class="modal-header">

            <button type="button" class="close" data-dismiss="modal">
                &times;
            </button>

            <h4 class="modal-title">
                <strong>
                    Tracking Number : '.esc($data->awb_no).'
                </strong>
            </h4>

        </div>

        <div class="modal-body">

            <div class="row">

                <div class="col-md-12">

                    <label>Status</label>

                    <select class="form-control" name="status" id="status">

                        <option value="Open"'.($currentStatus === 'Open' ? ' selected' : '').'>Open</option>

                        <option value="Pending"'.($currentStatus === 'Pending' ? ' selected' : '').'>Pending</option>

                        <option value="Close"'.($currentStatus === 'Close' ? ' selected' : '').'>Close</option>

                    </select>

                </div>

                <div class="col-md-12 mt-20" id="delay-wrapper" style="display:'.($currentStatus === 'Close' ? 'none' : 'block').';">
                    <label>Delay</label>
                    <select class="form-control" name="delay" id="delay">
                        <option value="">Select Delay</option>
                        <option value="Consignor"'.($selectedDelay === 'Consignor' ? ' selected' : '').'>Consignor</option>
                        <option value="Vendor"'.($selectedDelay === 'Vendor' ? ' selected' : '').'>Vendor</option>
                        <option value="Consignee"'.($selectedDelay === 'Consignee' ? ' selected' : '').'>Consignee</option>
                        <option value="Any approval"'.($selectedDelay === 'Any approval' ? ' selected' : '').'>Any approval</option>
                    </select>
                </div>

                <div class="col-md-12 mt-20">

                    <label>Comment</label>

                    <textarea class="form-control" id="comment"></textarea>

                </div>

            </div>

        </div>

        <div class="modal-footer">

            <input type="button"
                   onclick="submitComment('.(int)$id.')"
                   value="Submit"
                   class="btn btn-primary">

            <button type="button"
                    class="btn btn-danger"
                    data-dismiss="modal">
                    Close
            </button>

        </div>';
        echo "<script>
            $('#delay-wrapper').closest('.modal-content').find('#status').off('change.ndrDelay').on('change.ndrDelay', function(){
                $('#delay-wrapper').toggle(this.value !== 'Close');
            });
        </script>";
    }

    public function submit()
    { 
        $user = session()->get('admin_user');

        $id = $this->masterPost('id');

        $record = $this->supportmodel->find(
            'tracking_exception_report',
            $id
        );

        if (!$this->canAccessTicket($record)) {
            return $this->response->setStatusCode(404)->setBody('Record not found.');
            return;
        }

        if (!Database::connect()->fieldExists('delay_reason', 'tracking_exception_report')) {
            $this->response->setStatusCode(500);
            echo 'Database column "delay_reason" is missing. Please check the tracking_exception_report table.';
            return;
        }

        $old_comments = [];

        if (!empty($record->comments)) {

            $old_comments = json_decode($record->comments,true);

            if (!is_array($old_comments)) {
                $old_comments = [];
            }
        }

        $status = trim((string)$this->masterPost('status'));
        $allowedStatuses = ['Open', 'Pending', 'Close'];
        if (!in_array($status, $allowedStatuses, true)) {
            return $this->response->setStatusCode(400)->setBody('Invalid status.');
        }

        $delay = trim((string)$this->masterPost('delay'));
        $allowedDelays = ['Consignor', 'Vendor', 'Consignee', 'Any approval'];
        if ($status === 'Close' || !in_array($delay, $allowedDelays, true)) {
            $delay = '';
        }

        if (!is_string($this->masterPost('comment'))) return $this->response->setStatusCode(400)->setBody('Invalid comment.');
        $new_entry = [
            'time'=>date('Y-m-d H:i:s'),
            'updated_by'=>$user->userName,
             'author_type'=>'support',
            'comment'=>$this->masterPost('comment')
        ];

        array_unshift($old_comments,$new_entry);

        $final_json = json_encode($old_comments);

        $update = [
            'comments'=>$final_json,
            'updated_by'=>$user->userName,
            'status'=>$status,
            'delay_reason'=>$delay
        ];

        $res = $this->supportmodel->update(
            'tracking_exception_report',
            $update,
            $id
        );

        if($res){

            $previousComment = '';
            if (!empty($old_comments[1]['comment'])) {
                $previousComment = $old_comments[1]['comment'];
            }

            $this->activitylogger->log(
                'Tracking Exception Report',
                'ADD COMMENT',
                $id,
                array(
                    'status' => isset($record->status) ? $record->status : '',
                    'comment' => $previousComment,
                    'delay_reason' => isset($record->delay_reason) ? $record->delay_reason : ''
                ),
                array(
                    'status' => $update['status'],
                    'comment' => $new_entry['comment'],
                    'delay_reason' => $update['delay_reason']
                )
            );

            echo 'Successfully Updated.';

        } else {

            return $this->response->setStatusCode(500)->setBody('Unable to update ticket.');
        }
    }

    public function view_comment()
    {
        $id = $this->masterPost('id');

        $data = $this->supportmodel->find(
            'tracking_exception_report',
            $id
        );

        if (!$this->canAccessTicket($data)) {

            echo '<div class="modal-body text-center text-danger">
                    <strong>No record found!</strong>
                  </div>';

            return;
        }
        
        $admin = session()->get('admin_user');
        $customer = $this->supportmodel->find('registration', $data->login_id);
        if (!$admin || (!in_array((int)$admin->role, [1, 2], true)
            && (!$customer || (string)$customer->cs_person !== (string)session()->get('user_id')))) {
            return $this->response->setStatusCode(403)->setBody('You cannot access these comments.');
            return;
        }
        
        $this->markRead($data,$customer);
        $comments = json_decode($data->comments);

        echo '
        <div class="modal-header"
             style="background:#f8f9fa;border-bottom:1px solid #ddd;">

            <button type="button"
                    class="close"
                    data-dismiss="modal"
                    style="color:red;font-size:28px;">
                    ×
            </button>

            <h4 class="modal-title">
                Tracking : <strong>'.$data->awb_no.'</strong>
            </h4>

        </div>

        <div class="modal-body"
             style="max-height:400px;overflow-y:auto;">';

        if (!empty($comments)) {

            echo '
            <table class="table table-hover table-striped">

                <thead>

                    <tr>
                        <th>#</th>
                        <th>Updated By</th>
                        <th>Time</th>
                        <th>Comment</th>
                    </tr>

                </thead>

                <tbody>';

            $i = 1;

            foreach ($comments as $c) {

                if (!empty($c->comment)) {

                    echo '
                    <tr>

                        <td>'.$i++.'</td>

                        <td>'.$c->updated_by.'</td>

                        <td>'.date('d M Y h:i A',strtotime($c->time)).'</td>

                       
                        <td>'.$c->comment.
                            (!empty($c->attachment->file) ? '<br><a href="'.esc(site_url(($this->entryType === 'NDR' ? 'admin/TrackingExceptionReport' : 'admin/ticketingNdr').'/download_document/'.(int)$data->id.'/'.rawurlencode($c->attachment->file))).'">Download '.esc($c->attachment->name ?? 'document').'</a>' : '').'</td>


                    </tr>';
                }
            }

            echo '
                </tbody>

            </table>';

        } else {

            echo '<p>No comments available.</p>';
        }

        echo '
        </div>

        <div class="modal-footer">

            <button type="button"
                    class="btn btn-danger"
                    data-dismiss="modal">
                    Close
            </button>

        </div>';
    }

    
    public function export_ticket_ndr()
    {
        $stream=fopen('php://temp','w+');
        fputcsv($stream,['AWB','Customer Name','Vendor','Event Code','Event Desc','Expected Date','Delivery Date','Created Date','Status']);
        foreach ($this->supportmodel->show_condition('tracking_exception_report','DESC',['entry_type'=>'EDD']) as $row) {
            fputcsv($stream,[$row->awb_no,$row->customer_name,$row->vendor_name,$row->event_code,$row->event_desc,$row->expected_date,$row->delivery_date,$row->created_date,$row->status]);
        }
        return $this->masterCsvResponse($stream,'edd_report_'.date('Ymd_His').'.csv');
    }

    public function send_ticket_mail()
    {
        $record=$this->supportmodel->find('tracking_exception_report',(int)$this->masterPost('id'));
        if (!$this->canAccessTicket($record)) return $this->response->setJSON(['status'=>false,'message'=>'No record found.']);
        $customer=$this->supportmodel->find_col('registration','email',$record->login_id);
        $config=config('Email');
        if (!filter_var($customer->email??'',FILTER_VALIDATE_EMAIL) || !filter_var($config->fromEmail,FILTER_VALIDATE_EMAIL)) return $this->response->setJSON(['status'=>false,'message'=>'Customer email or SMTP sender is missing.']);
        $message='<p>Dear Customer,</p><p>Your shipment was undelivered due to the following reason: <strong>'.esc($record->event_desc).'</strong>, resulting in a delivery delay.</p><p>Please provide an alternate address and contact number for the delivery at the earliest.</p><p><strong>Delayed Delivery Notification</strong></p><p>Regards,<br>PRAKASH AIR FREIGHT INDIA PVT LTD</p>';
        try {
            $email=service('email');
            $email->clear(true);
            $sent=$email->setFrom($config->fromEmail,$config->fromName)->setTo($customer->email)->setSubject('Delayed Delivery Notification - '.$record->awb_no)->setMailType('html')->setMessage($message)->send();
        } catch(Throwable $e){$sent=false;}
        return $this->response->setJSON(['status'=>$sent,'message'=>$sent?'Mail sent successfully.':'Mail could not be sent.']);
    }

    public function download_document($id,$file)
    {
        $record=$this->supportmodel->find('tracking_exception_report',(int)$id);
        if (!$this->canAccessTicket($record) || !preg_match('/^[a-f0-9]{32}\.(pdf|png|jpg|jpeg|bmp)$/D',$file)) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $admin=session()->get('admin_user');
        $customer=$this->supportmodel->find('registration',$record->login_id);
        if (!in_array((int)($admin->role??0),[1,2],true) && (string)($customer->cs_person??'')!==(string)session()->get('user_id')) return $this->response->setStatusCode(403)->setBody('Access denied.');
        foreach (json_decode($record->comments??'',true)?:[] as $comment) {
            $attachment=$comment['attachment']??[];
            if (($attachment['file']??'')!==$file) continue;
            foreach ([WRITEPATH.'ndr_documents/',APPPATH.'cache/ndr_documents/'] as $dir) {
                if (is_file($dir.$file)) return $this->response->download(basename($attachment['name']??$file),file_get_contents($dir.$file));
            }
        }
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    public function view_awb()
    {
        $awb=$this->masterPost('awb');
        if (!is_string($awb) || !preg_match('/^[a-zA-Z0-9-]+$/D',$awb)) return $this->response->setStatusCode(400)->setBody('Invalid tracking number.');
        $order=$this->supportmodel->search('order_waybills',['lrnum'=>$awb]);
        if (!$order) return $this->response->setStatusCode(404)->setBody('Shipment not found.');
        $history=[];
        try {
            $result=service('curlrequest')->get(site_url('api/truxapi/tracking/'.rawurlencode($awb)),['timeout'=>15,'http_errors'=>false]);
            $data=json_decode($result->getBody(),true);
            $history=$data['data']['scaninfo']??[];
        } catch(Throwable $e){}
        if (!$history && !empty($order->statusDate)) {
            $history[]=['date'=>$order->statusDate,'status'=>$order->awb_status,'location'=>$order->statusLocation??'','remark'=>$order->remark??''];
        }
        $html='<h4>Tracking History - '.esc($awb).'</h4><table class="table table-bordered"><thead><tr><th>Date</th><th>Status</th><th>Location</th><th>Remark</th></tr></thead><tbody>';
        foreach ($history as $scan) $html.='<tr><td>'.esc($scan['date']??'').'</td><td>'.esc($scan['status']??'').'</td><td>'.esc($scan['location']??'').'</td><td>'.esc($scan['remark']??'').'</td></tr>';
        if (!$history) $html.='<tr><td colspan="4">No History Found</td></tr>';
        return $this->response->setBody($html.'</tbody></table>');
    }
}