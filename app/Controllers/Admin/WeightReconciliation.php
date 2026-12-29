<?php
namespace App\Controllers\Admin;

use Config\Database;
use RuntimeException;
use Throwable;

class WeightReconciliation extends AccountsBase
{
    protected $helpers=['url','form','html','common'];

    protected function hasMasterPermission(): bool
    {
        $permissions=session()->get('admin_permission')??[];
        $method=service('router')->methodName();
        return in_array('View Weight',$permissions,true) &&
            (in_array($method,['index','raised','settled','reopen_dispute','reply','report'],true) || in_array('Add Weight',$permissions,true));
    }

    public function index($offset=0) { return $this->weightList('index',$offset,'Weight Reconciliation','weight_reconciliation'); }
    public function raised($offset=0) { return $this->weightList('raised',$offset,'Disputes Raised','disputes_raised'); }
    public function settled($offset=0) { return $this->weightList('settled',$offset,'Disputes Settled','disputes_settled'); }

    private function rows(string $scope,array $filters)
    {
        $db=Database::connect();
        $builder=$db->table('weight_recon')->select('weight_recon.*');
        if ($scope==='raised') {
            $status=$filters['status']??'All';
            $builder->whereIn('weight_recon.status',in_array($status,['Open','Pending'],true)?[$status]:['Open','Pending']);
        }
        if ($scope==='settled') $builder->where('weight_recon.status','Close');
        if (ctype_digit((string)($filters['login_id']??''))) $builder->where('weight_recon.login_id',(int)$filters['login_id']);
        if (!empty($filters['panel']) && $filters['panel']!=='All') {
            $builder->whereIn('weight_recon.awb',$db->table('order_waybills')->select('lrnum')->where('panel',$filters['panel']));
        }
        if (!empty($filters['lrn'])) $builder->whereIn('weight_recon.awb',preg_split('/[\s,]+/',trim($filters['lrn']),-1,PREG_SPLIT_NO_EMPTY));
        if ($scope==='settled' && !empty($filters['add_by']) && $filters['add_by']!=='All') $builder->where('weight_recon.add_by',$filters['add_by']);
        return $this->applyRange($builder,$filters,$scope==='settled'?'weight_recon.udate':'weight_recon.date');
    }

    private function weightList(string $scope,$offset,string $title,string $view)
    {
        $filters=$this->accountListFilters('weight_filters_'.$scope,$offset,['login_id','panel','lrn','date','date1','date2','status','add_by'],['date'=>'7 Days']);
        $offset=max(0,(int)$offset);
        $builder=$this->rows($scope,$filters);
        $total=$builder->countAllResults(false);
        $this->masterPagination(['base_url'=>site_url('admin/weight/'.$scope),'total_rows'=>$total,'per_page'=>10,'uri_segment'=>4]);
        return $this->accountPage($title,$view,[
            'code'=>$builder->orderBy('weight_recon.id','DESC')->limit(10,$offset)->get()->getResult(),
            'count'=>$offset,'links'=>$this->masterLinks(),'filters'=>$filters,'scope'=>$scope,
            'key'=>$this->supportmodel->select_rows('registration','id,first,last,username','ASC'),
            'panel'=>$this->supportmodel->select_rows('b2b-partner','title','ASC'),
            'detail'=>function($id){$user=$this->supportmodel->find_col('registration','first,last,username',$id); return $user?esc($user->first.' '.$user->last).'<br><b>'.esc($user->username).'</b>':'NA';},
            'order'=>fn($awb,$wallet)=>$this->orderInfo($awb,$wallet),
        ]);
    }

    private function orderInfo($awb,$wallet): array
    {
        $result=['panel'=>'NA','part'=>'order','unit'=>'kg','name'=>'','qty'=>0,'order_total'=>0,'status'=>'NA','divisor'=>4500,'count'=>'','width'=>'','height'=>'','length'=>'','id'=>0,'weight'=>0,'date'=>'','order_id'=>'','mode'=>''];
        $order=$this->supportmodel->search('order_waybills',['lrnum'=>$awb]);
        if ($order) {
            $result=array_replace($result,['panel'=>$order->panel,'name'=>$order->description,'qty'=>$order->qty,'order_total'=>array_sum(array_map('floatval',explode(',',(string)$order->n_value))),'status'=>$order->awb_status,'divisor'=>max(1,(float)($this->matrix($order->panel,$order->login_id)->divisor??4500)),'mode'=>$order->d_mode]);
        } else {
            $order=$this->supportmodel->search('b2c_waybills',['waybill'=>$awb]);
            if (!$order) return $result;
            $partner=$this->supportmodel->find('partner',$order->ship_with);
            $result=array_replace($result,['panel'=>$partner->partner??'NA','part'=>'orderb2c','unit'=>'gms','name'=>$order->products_desc,'qty'=>$order->quantity,'order_total'=>$order->total_amount,'status'=>$order->status,'divisor'=>max(0.001,(float)($partner->divisor??4500)/1000),'mode'=>$order->payment_mode]);
        }
        foreach(['count','width','height','length','id','weight','date','order_id'] as $field) $result[$field]=$order->$field??'';
        if ($order->topay==='Yes') $result['mode']='To-Pay';
        elseif ($order->ftopay==='Yes') $result['mode']='Franchise ToPay';
        elseif ($result['mode']==='CoD') $result['mode']='COD';
        return $result;
    }

    public function report()
    {
        $scope=$this->masterPost('scope');
        if (!in_array($scope,['index','raised','settled'],true)) $scope='index';
        $builder=$this->rows($scope,session()->get('weight_filters_'.$scope)??['date'=>'7 Days']);
        $stream=fopen('php://temp','r+');
        $this->accountCsvRow($stream,['Date','Customer Code','User Name','AWB/LR Number','Product','Qty','Order Id','Payment Mode','Order Total','Shipping Details','Initial Weight','Dimensions','Vol. Weight','Dead Weight','Initial Amt','Charged Weight','Charged Amt','Shipment Status','Previous Info','Ticket Status','Updated Date','Updated By']);
        foreach($builder->orderBy('weight_recon.id','DESC')->get()->getResult() as $row){
            $user=$this->supportmodel->find_col('registration','code,first,last',$row->login_id);
            $info=$this->orderInfo($row->awb,$row->wallet);
            $count=explode(',',(string)$info['count']); $len=explode(',',(string)$info['length']); $wid=explode(',',(string)$info['width']); $hei=explode(',',(string)$info['height']);
            $qty=$vol=0; $dimensions=[];
            foreach($count as $i=>$n){
                if (!is_numeric($n)) continue;
                $l=(float)($len[$i]??0);$w=(float)($wid[$i]??0);$h=(float)($hei[$i]??0);
                $qty+=(float)$n;$vol+=(float)$n*$l*$w*$h/$info['divisor'];$dimensions[]="$n:$l x $w x $h";
            }
            $this->accountCsvRow($stream,[$row->date,$user->code??'',trim(($user->first??'').' '.($user->last??'')),$row->awb,$info['name'],$qty,$info['order_id'],$info['mode'],$info['order_total'],$info['panel'],$row->weight.' '.$info['unit'],implode(' - ',$dimensions),round($vol,2),$info['weight'],$row->pre_amt,$row->charged_weight.' '.$info['unit'],$row->amount,$info['status'],$row->previous,$row->status,$row->udate,$row->add_by]);
        }
        return $this->masterCsvResponse($stream,'weight-reconciliation.csv');
    }

    private function matrix($panel,$login)
    {
        return $this->supportmodel->search('matrix_charge',['login_id'=>$login,'panel'=>$panel])
            ??$this->supportmodel->search('matrix_charge',['login_id'=>'','panel'=>$panel]);
    }

    private function panelFor($order): string
    {
        $db=Database::connect();
        $day=date('Y-m-d',strtotime($order->date));
        $plan=$db->table('buy_plan')->select('plan')->where('login_id',$order->login_id)->where('date <=',$day)->where('edate >=',$day)->orderBy('id','DESC')->get()->getRow();
        $user=$this->supportmodel->find_col('registration','plan',$order->login_id);
        $suffix=!empty($user->plan)?$user->plan:($plan->plan??'');
        return $order->panel.($suffix?' '.$suffix:'');
    }

    private function priceFor($order,$user,float $weight,bool $matrixFuel,bool $adjustExtras): array
    {
        $panel=$this->panelFor($order);
        $matrix=$this->matrix($panel,$order->login_id);
        if ($matrixFuel && !$matrix) throw new RuntimeException('Rate matrix missing.');
        $freight=(float)$order->rate*$weight;
        $rate=$matrixFuel?(float)($matrix->fsc??0):((float)$order->freight!=0?(float)$order->fsc*100/(float)$order->freight:(float)($matrix->fsc??0));
        $fuel=$freight*$rate/100;
        $extras=[];
        foreach(['fm','abc'] as $field){
            $extras[$field]=(float)$order->$field;
            if ($adjustExtras && $extras[$field]!=0 && !empty($matrix->$field)) {
                $slabs=explode(',',$matrix->$field);
                if (!empty($slabs[0])) $extras[$field]=max($weight*(float)$slabs[0],(float)($slabs[1]??0));
            }
        }
        $subtotal=$freight+$fuel+$extras['fm']+$extras['abc'];
        foreach(['rov','oda','docket','handling','cod','green','lm'] as $field) $subtotal+=(float)$order->$field;
        $subtotal-=(float)$order->discount;
        $minimum=$this->supportmodel->search_col('mincharge','amount',['login_id'=>$order->login_id,'panel'=>$panel])??$this->supportmodel->search_col('mincharge','amount',['login_id'=>'','panel'=>$panel]);
        $subtotal=max($subtotal,(float)($minimum->amount??400));
        $gst=(float)$order->gst!=0?$subtotal*(float)$user->gstpercentage/100:0;
        return ['rate'=>$order->rate,'cweight'=>$weight,'freight'=>$freight,'fsc'=>$fuel,'fm'=>$extras['fm'],'abc'=>$extras['abc'],'gst'=>$gst,'total'=>round($subtotal+$gst),'lastpay'=>round($subtotal+$gst)];
    }

    private function atomic(callable $callback)
    {
        $db=Database::connect();
        $db->transBegin();
        try {
            $result=$callback($db);
            if (!$db->transStatus() || !$db->transCommit()) throw new RuntimeException('Database update failed.');
            return $result;
        } catch(Throwable $e) {
            $db->transRollback();$db->resetTransStatus();
            log_message('error','Weight reconciliation: '.$e->getMessage());
            throw $e;
        }
    }

    private function walletEntry($order,float $amount,string $reason,string $by='Auto')
    {
        return $this->supportmodel->insert('wallet',['login_id'=>$order->login_id,'amount'=>$amount,'reason'=>$reason.$order->lrnum,'date'=>date('Y-m-d H:i:s'),'status'=>'Confirm','transaction'=>$order->lrnum,'add_by'=>$by]);
    }

    private function invoiceFor($order,bool $liveOnly=false)
    {
        $db=Database::connect();
        $builder=$db->table('b2b_billing')->like('lr',$order->lrnum);
        if ($liveOnly) $builder->where('live',1);
        return $builder->orderBy('id','DESC')->get()->getRow();
    }

    private function debitNote($order,$invoice,$user,float $amount): void
    {
        $year=(int)date('Y'); if ((int)date('m')<=3) $year--;
        $title='DN/'.$year.'-'.substr((string)($year+1),2).'/';
        $db=Database::connect();
        $last=$db->query('SELECT debit_no FROM debit_note WHERE title=? ORDER BY debit_no DESC LIMIT 1 FOR UPDATE',[$title])->getRow();
        $this->supportmodel->insert('debit_note',['login_id'=>$order->login_id,'invoice_no'=>$invoice->id,'debit_no'=>(int)($last->debit_no??0)+1,'title'=>$title,'particular'=>'Weight Settlement For LR No :'.$order->lrnum,'amount'=>$amount,'unpaid'=>$user->wallet==='Prepaid'?0:$amount,'status'=>$user->wallet==='Prepaid'?'Paid':'Unaid','date'=>date('Y-m-d'),'slab'=>'B2B']);
    }

    public function import_daily() { return $this->importWeights(false); }
    public function second_weight() { return $this->importWeights(true); }

    private function importWeights(bool $second)
    {
        $target=$second?'admin/weight/reopen_dispute':'admin/weight/index/all';
        $file=$this->masterCsvUpload();
        if (!$file) return $this->accountFeedback(false,'Invalid file, please select only CSV file.',$target);
        $handle=fopen($file->getTempName(),'r');
        fgetcsv($handle,0,',','"','');
        $total=$inserted=$skipped=0;
        while(($row=fgetcsv($handle,0,',','"',''))!==false){
            $total++;
            $lr=trim((string)($row[0]??''));$weight=str_replace(',','',(string)($row[1]??''));
            if ($lr===''||!is_numeric($weight)||(float)$weight<=0){$skipped++;continue;}
            try {
                $saved=$this->atomic(function($db) use($lr,$weight,$second){
                    $order=$db->query('SELECT * FROM order_waybills WHERE lrnum=? FOR UPDATE',[$lr])->getRow();
                    if (!$order || (!$second && $order->awb_status==='Not Picked') || (float)$order->rate<=0) return false;
                    $recon=$this->supportmodel->search('weight_recon',['awb'=>$lr]);
                    if ($second!==($recon!==null)) return false;
                    $previousWeight=$second?$recon->charged_weight:$order->cweight;
                    if (round((float)$weight,2)<=round((float)$previousWeight,2)) return false;
                    $user=$this->supportmodel->find('registration',$order->login_id);
                    if (!$user) return false;
                    $price=$this->priceFor($order,$user,(float)$weight,true,true);
                    $wallet=abs((float)$this->supportmodel->wallet("reason like ".$db->escape('%'.$lr.'%')));
                    $debit=$price['total']-round($wallet);
                    if ($order->topay==='Yes'||$order->ftopay==='Yes') $debit-=(float)$order->total;
                    if (!$second && round($debit)<=0) return false;
                    $this->supportmodel->insert('weight_recon',['awb'=>$lr,'charged_weight'=>$weight,'date'=>date('Y-m-d H:i:s'),'amount'=>$price['total'],'login_id'=>$order->login_id,'wallet'=>$user->wallet,'weight'=>$previousWeight,'pre_amt'=>$second?($debit>1?$recon->amount:$wallet):$order->total,'topay'=>$order->topay,'ftopay'=>$order->ftopay]);
                    $invoice=$this->invoiceFor($order);
                    if (!$second && $invoice) {
                        $this->debitNote($order,$invoice,$user,$debit);
                        $this->supportmodel->update('order_waybills',['cweight'=>$weight],$order->id);
                    } elseif ($user->wallet==='Postpaid') {
                        if (!$second||$debit<=1) unset($price['fm'],$price['abc']);
                        $this->supportmodel->update('order_waybills',$price,$order->id);
                    }
                    if ($user->wallet==='Prepaid') {
                        $refund=$second&&$debit<=1;
                        $this->walletEntry($order,$refund?abs($debit):-$debit,$refund?'Refund For Weight Reconciliation of LR No : ':'Debit For Weight Reconciliation of LR No : ');
                    }
                    return true;
                });
                $saved?$inserted++:$skipped++;
            } catch(Throwable $e){$skipped++;}
        }
        fclose($handle);
        return $this->accountFeedback($inserted>0,"Total Rows ($total) | Inserted ($inserted) | Not Inserted ($skipped)",$target);
    }

    public function reopen_dispute() { return $this->accountPage('Find Reopen Dispute LRs','reopen_dispute'); }

    public function import_dispute()
    {
        $file=$this->masterCsvUpload();
        if (!$file) return $this->accountFeedback(false,'Invalid CSV file.','admin/weight/reopen_dispute');
        $data=[];$handle=fopen($file->getTempName(),'r');fgetcsv($handle,0,',','"','');
        while(($row=fgetcsv($handle,0,',','"',''))!==false){
            $lr=trim((string)($row[0]??''));$weight=$row[1]??null;
            if ($lr===''||!is_numeric($weight)) continue;
            $recon=$this->supportmodel->search('weight_recon',['awb'=>$lr]);
            $order=$this->supportmodel->search('order_waybills',['lrnum'=>$lr]);
            if (!$recon||!$order||(float)$weight===(float)$recon->charged_weight) continue;
            $user=$this->supportmodel->find('registration',$order->login_id);
            $partner=$this->supportmodel->search('b2b-partner',['title'=>$order->panel]);
            $amount='';
            if (!empty($partner->jwt)){
                try {
                    $response=service('curlrequest')->get('https://ltl-clients-api.delhivery.com/lrn/freight-breakup',['query'=>['lrns'=>$lr],'headers'=>['Authorization'=>'Bearer '.$partner->jwt,'Accept'=>'application/json'],'timeout'=>20]);
                    $output=json_decode($response->getBody(),true);$amount=$output['data'][$lr]['total']??'';
                } catch(Throwable $e){log_message('error','Weight freight breakup unavailable.');}
            }
            $data[]=['user'=>$user->username??'','lr'=>$lr,'new_wt'=>$weight,'old_wt'=>$recon->charged_weight,'old_total'=>$recon->amount,'delhivery'=>$amount,'status'=>$recon->status];
        }
        fclose($handle);
        return $this->accountPage('Find Reopen Dispute LRs','reopen_dispute',['data'=>$data]);
    }

    public function reply($id)
    {
        $data=$this->supportmodel->find('weight_recon',(int)$id);
        if (!$data) return $this->masterRedirect('admin/weight/raised');
        return $this->accountPage('Weight Dispute','weight_reply',[
            'data'=>$data,'reply'=>$this->supportmodel->show_condition('wreply','ASC',['ticket_id'=>$id]),
            'wconfig'=>$this->supportmodel->find('config',1),
            'user'=>function($id){$user=$this->supportmodel->find_col('registration','username',$id);return '<b>'.esc($user->username??'NA').'</b>';},
            'status'=>function($lr){
                $order=$this->supportmodel->search('order_waybills',['lrnum'=>$lr]);
                if (!$order) {
                    $b2c=$this->supportmodel->search('b2c_waybills',['waybill'=>$lr]);
                    return ['st'=>$b2c->status??'NA','num'=>1,'cn'=>1,'cnpro'=>1];
                }
                $db=Database::connect();
                $cn=$db->table('b2b_memo_billing')->like('notes',$lr)->where('method','Credit Note')->countAllResults();
                $cnpro=$db->table('cn_pro')->where('lr',$lr)->countAllResults();
                $dn=$db->table('debit_note')->like('particular',$lr)->countAllResults();
                return ['st'=>$order->awb_status,'num'=>$this->invoiceFor($order,true)?1:0,'cn'=>$cn+$dn,'cnpro'=>$cnpro+$dn];
            },
        ]);
    }

    public function delete()
    {
        $id=(int)$this->masterPost('id');
        $ok=$id>0&&$this->supportmodel->delete('weight_recon',$id);
        return $this->accountFeedback($ok,$ok?'Successfully Deleted.':'Delete failed.','admin/weight/index/all');
    }

    public function reopen()
    {
        $id=(int)$this->masterPost('id');
        $row=$this->supportmodel->find('weight_recon',$id);
        $ok=$row&&$row->reply==='Settle'&&$this->supportmodel->update('weight_recon',['reply'=>''],$id);
        return $this->accountFeedback($ok,$ok?'Successfully Reopened.':'Unable to reopen.','admin/weight/reply/'.$id);
    }

    private function weightAjax(string $body,int $code=200)
    {
        return $this->response->setStatusCode($code)->setHeader('X-CSRF-Token',csrf_hash())->setBody($body);
    }

    private function mailWeight($user,string $subject,string $body): bool
    {
        $config=$this->supportmodel->find('config',1);
        if (!$config || empty($config->email)||empty($config->password)||empty($user->email)) return false;
        try {
            $email=service('email');
            $email->clear(true);
            $email->initialize(['protocol'=>'smtp','SMTPHost'=>'smtp.gmail.com','SMTPPort'=>465,'SMTPUser'=>$config->email,'SMTPPass'=>$config->password,'SMTPCrypto'=>'ssl','mailType'=>'html','charset'=>'UTF-8','CRLF'=>"\r\n",'newline'=>"\r\n"]);
            $email->setFrom($config->email,$config->company)->setTo($user->email)->setSubject($subject)->setMessage($body);
            return $email->send();
        } catch(Throwable $e){log_message('error','Weight dispute email failed.');return false;}
    }

    public function submit_reply()
    {
        $id=(int)$this->masterPost('ticket_id');
        $row=$this->supportmodel->find('weight_recon',$id);
        $answer=$this->masterPost('reply')?:$this->masterPost('answer');
        if (!$row||$row->status==='Close'||!is_string($answer)||trim($answer)==='') return $this->weightAjax('Enter a reply for an open dispute.',400);
        $post=['ticket_id'=>$id,'user'=>'Admin','answer'=>trim($answer),'date'=>date('Y-m-d H:i:s')];
        $file=$this->request->getFile('image');
        if ($file && $file->getError()!==UPLOAD_ERR_NO_FILE) {
            if (!$file->isValid()||$file->getSize()>102400||!in_array($file->getMimeType(),['image/jpeg','image/png'],true)) return $this->weightAjax('Upload a JPG or PNG image up to 100KB.',400);
            $name=$file->getRandomName();$directory=FCPATH.'uploads/weight';
            if (!is_dir($directory)&&!mkdir($directory,0755,true)) return $this->weightAjax('Attachment directory unavailable.',500);
            $file->move($directory,$name);$post['image']=$name;
        }
        if (!$this->supportmodel->insert('wreply',$post)) return $this->weightAjax('Reply could not be saved.',500);
        $user=$this->supportmodel->find('registration',$row->login_id);
        $body='<p>Dear '.esc($user->first??'').',</p><p>Weight dispute against LR No '.esc($row->awb).'</p><p>Team Reply: '.esc($answer).'</p><p>Dispute Status: In Progress</p>';
        $sent=$this->mailWeight($user,'Weight Dispute Against LR NO :'.$row->awb,$body);
        return $this->weightAjax($sent?'Successfully Submit Reply and mail too !':'Successfully Submit Reply !');
    }

    public function reply_status()
    {
        $row=$this->supportmodel->find('weight_recon',(int)$this->masterPost('id'));
        if (!$row||$row->status==='Close') return $this->weightAjax('Dispute unavailable.',404);
        $options=$row->status==='Open'?['Open'=>'Open','Pending'=>'Pending','Close'=>'Close']:['Pending'=>'Pending','Close'=>'Close'];
        return $this->weightAjax('<div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4>LR Number : #'.esc($row->awb).'</h4></div><div class="modal-body"><label>Status</label>'.form_dropdown('status',$options,$row->status,['class'=>'form-control','id'=>'status']).'</div><div class="modal-footer"><button type="button" class="btn btn-primary" onclick="submit('.(int)$row->id.')">Submit</button><button type="button" class="btn btn-default" data-dismiss="modal">Close</button></div>');
    }

    public function submit_status()
    {
        $id=(int)$this->masterPost('id');$status=$this->masterPost('status');
        if (!in_array($status,['Open','Pending','Close'],true)) return $this->weightAjax('Invalid status.',400);
        try {
            $this->atomic(function($db) use($id,$status){
                $row=$db->query('SELECT * FROM weight_recon WHERE id=? FOR UPDATE',[$id])->getRow();
                if (!$row||$row->status==='Close') throw new RuntimeException('Dispute unavailable.');
                $by=session()->get('admin_user')->userName;
                $this->supportmodel->update('weight_recon',['status'=>$status,'add_by'=>$by,'udate'=>date('Y-m-d H:i:s')],$id);
                if ($status!=='Close') return;
                $order=$db->query('SELECT * FROM order_waybills WHERE lrnum=? FOR UPDATE',[$row->awb])->getRow();
                if (!$order||$this->invoiceFor($order,true)) return;
                $user=$this->supportmodel->find('registration',$order->login_id);
                $price=$this->priceFor($order,$user,(float)$row->charged_weight,false,false);
                unset($price['rate'],$price['fm'],$price['abc']);
                $price['instruction']=$order->instruction.' Settle By'.$by;
                $this->supportmodel->update('order_waybills',$price,$order->id);
            });
            return $this->weightAjax('Successfully Updated.');
        } catch(Throwable $e){return $this->weightAjax('Unable to update dispute.',400);}
    }

    public function settlement() { return $this->settleWeight(false); }
    public function weight_recon() { return $this->settleWeight(true); }

    private function settleWeight(bool $billed)
    {
        $id=(int)$this->masterPost('id');$weight=$this->masterPost('weight');
        $target='admin/weight/reply/'.$id;
        if (!is_numeric($weight)||(float)$weight<=0) return $this->accountFeedback(false,'Invalid charged weight.',$target);
        try {
            $result=$this->atomic(function($db) use($id,$weight,$billed){
                $row=$db->query('SELECT * FROM weight_recon WHERE id=? FOR UPDATE',[$id])->getRow();
                if (!$row||$row->status!=='Close'||$row->reply==='Settle') throw new RuntimeException('Dispute unavailable.');
                $order=$db->query('SELECT * FROM order_waybills WHERE lrnum=? FOR UPDATE',[$row->awb])->getRow();
                if (!$order) throw new RuntimeException('LR unavailable.');
                $invoice=$this->invoiceFor($order,true);
                if ($billed!==($invoice!==null)) throw new RuntimeException('Invoice status changed.');
                $user=$this->supportmodel->find('registration',$order->login_id);
                if (!$user) throw new RuntimeException('Customer unavailable.');
                $by=session()->get('admin_user')->userName;
                $price=$this->priceFor($order,$user,(float)$weight,false,!$billed);
                $total=$price['total'];
                $message='Successfully Updated Settlement !';
                if ($billed) {
                    if ($db->table('cn_pro')->where('lr',$row->awb)->countAllResults()||$db->table('b2b_memo_billing')->where('method','Credit Note')->like('notes',$row->awb)->countAllResults()||$db->table('debit_note')->like('particular',$row->awb)->countAllResults()) throw new RuntimeException('A CN or DN already exists.');
                    $difference=round((float)$order->lastpay-$total);
                    if ($order->awb_status==='RTO') $difference*=2;
                    if ($difference>0){
                        $walletId=$user->wallet==='Prepaid'?$this->walletEntry($order,$difference,'Refund For CN of LR No : ',$by):'';
                        $this->supportmodel->insert('cn_pro',['invoice_no'=>$invoice->id,'date'=>date('Y-m-d'),'amount'=>$difference,'tinv'=>$walletId,'lr'=>$row->awb]);
                        $message='Successfully Created CN !';
                    } elseif ($difference<0){
                        $this->debitNote($order,$invoice,$user,abs($difference));
                        if ($user->wallet==='Prepaid') $this->walletEntry($order,$difference,'Debit For Debit Note of LR No : ',$by);
                        $message='Successfully Created Debit Note !';
                    } else {throw new RuntimeException('No amount difference.');}
                    $this->supportmodel->update('order_waybills',['cweight'=>$weight],$order->id);
                } else {
                    if ($order->awb_status==='RTO') $total*=4; // Existing settlement applies both RTO multipliers.
                    $wallet=abs((float)$this->supportmodel->wallet('reason like '.$db->escape('%'.$row->awb.'%')));
                    if (($order->topay==='Yes'||$order->ftopay==='Yes')&&$order->awb_status!=='RTO') $wallet+=(float)$order->lastpay;
                    $difference=round($wallet-$total);
                    $debitReason='Debit For Weight Reconciliation of LR No : '.$row->awb;
                    $maxRefund=abs((float)$this->supportmodel->wallet('reason like '.$db->escape('%'.$debitReason.'%')));
                    $difference=min($difference,$maxRefund);
                    if ($user->wallet==='Prepaid'&&$wallet>0&&$difference!=0&&$db->table('wallet')->where('login_id',$order->login_id)->like('reason',$debitReason)->countAllResults()){
                        $this->walletEntry($order,$difference,$difference>0?'Refund For Weight Dispute Settlement of LR No : ':'Debit For Weight Dispute Settlement of LR No : ',$by);
                    }
                    $price['total']=$price['lastpay']=$total;
                    unset($price['fm'],$price['abc']);
                    $price['instruction']=$order->instruction.' Settle By'.$by;
                    $this->supportmodel->update('order_waybills',$price,$order->id);
                }
                $this->supportmodel->update('weight_recon',['charged_weight'=>$weight,'amount'=>$total,'reply'=>'Settle','previous'=>$row->previous.'(Amt : '.$row->amount.' Weight : '.$row->charged_weight.')','add_by'=>$by],$id);
                return ['message'=>$message,'user'=>$user,'row'=>$row];
            });
            if (!$billed) $this->mailWeight($result['user'],'Weight Dispute Settlement For LR NO :'.$result['row']->awb,'<p>Dear '.esc($result['user']->first).',</p><p>We settled this case with new charged weight: '.esc($weight).'</p><p>Dispute Status: Closed</p>');
            return $this->accountFeedback(true,$result['message'],$target);
        } catch(Throwable $e){return $this->accountFeedback(false,'Unable to settle this LR.',$target);}
    }
}