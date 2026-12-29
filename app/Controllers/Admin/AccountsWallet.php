<?php
namespace App\Controllers\Admin;

use Config\Database;
use RuntimeException;
use Throwable;

class AccountsWallet extends AccountsBase
{
    protected function hasMasterPermission(): bool
    {
        $permissions=session()->get('admin_permission')??[];
        $method=service('router')->methodName();
        if ($method==='import_wallet') return in_array('Add Remittance',$permissions,true);
        if ($method==='all_delete') return in_array('Add Wallet',$permissions,true)&&in_array('Tech',$permissions,true);
        return in_array('View Wallet',$permissions,true)
            && (in_array($method,['index','report'],true)||in_array('Add Wallet',$permissions,true));
    }

    private function walletRows(array $filters)
    {
        $builder=Database::connect()->table('wallet');
        if ($filters) $builder->where('wallet.status','Confirm');
        if (ctype_digit((string)($filters['login_id']??''))) $builder->where('wallet.login_id',(int)$filters['login_id']);
        switch ($filters['type']??'') {
            case 'Deduction': $builder->where('wallet.amount <',0); break;
            case 'Recharge': $builder->like('wallet.reason','Wallet Recharge'); break;
            case 'Refund': $builder->notLike('wallet.reason','Wallet Recharge')->where('wallet.amount >',0); break;
            case 'COD': $builder->like('wallet.reason','COD'); break;
            case 'Paytm': $builder->where('LENGTH(wallet.transaction)>34',null,false)->like('wallet.reason','Wallet Recharge'); break;
            case 'Razorpay': $builder->like('wallet.transaction','pay_'); break;
            case 'ICICI': $builder->groupStart()->where('wallet.add_by','ICICI')->orWhere('wallet.order_id','ICICI')->groupEnd(); break;
        }
        if (!empty($filters['lrn'])) $builder->like('wallet.reason',$filters['lrn']);
        if (!empty($filters['transaction'])) $builder->like('wallet.transaction',$filters['transaction']);
        return $this->applyRange($builder,$filters,'wallet.date');
    }

    public function index($count=0)
    {
        $filters=$this->accountListFilters('accounts_wallet_filters',$count,['login_id','type','lrn','transaction','date','date1','date2']);
        if (in_array($count,['Recharge','Deduction'],true)) {
            $filters=['type'=>$count,'date'=>'Today'];
            session()->set('accounts_wallet_filters',$filters);
        }
        $offset=is_numeric($count)?max(0,(int)$count):0;
        $builder=$this->walletRows($filters);
        $total=$builder->countAllResults(false);
        $grand=$this->walletRows($filters)->selectSum('amount','amount')->get()->getRow()->amount??0;
        $this->masterPagination(['base_url'=>site_url('admin/wallet/index'),'total_rows'=>$total,'per_page'=>10,'uri_segment'=>4]);
        return $this->accountPage('Recharge History','wallet',[
            'filters'=>$filters,'count'=>$offset,'links'=>$this->masterLinks(),
            'code'=>$builder->orderBy('id','DESC')->limit(10,$offset)->get()->getResult(),
            'key'=>$this->supportmodel->select_rows('registration','id,first,last,username','ASC'),
            'detail'=>fn($id)=>$this->accountCustomer((int)$id),
            'grand'=>$grand,
        ]);
    }

    public function credit_wallet()
    {
        return $this->accountPage('Recharge Wallet','add_wallet',['data'=>$this->supportmodel->select_rows('registration','id,first,last,username','ASC')]);
    }

    private function validAmount($value,bool $signed=false): bool
    {
        return is_numeric($value) && is_finite((float)$value) && ($signed?(float)$value!=0:(float)$value>0);
    }

    public function insert_wallet()
    {
        $post=$this->masterFields(['login_id','status','transaction','order_id','reason']);
        $amount=$this->masterPost('amount');
        $type=$this->masterPost('type');
        if (!$this->supportmodel->find('registration',(int)($post['login_id']??0)) || !$this->validAmount($amount)
            || !in_array($type,['Credit','Debit'],true) || !in_array($post['status']??'',['Confirm','Cancelled'],true)
            || !is_string($post['reason']??null) || trim($post['reason'])==='') {
            return $this->accountFeedback(false,'Invalid wallet entry.','admin/wallet/credit_wallet');
        }
        $post['amount']=round((float)$amount*($type==='Debit'?-1:1),2);
        $post['add_by']=session()->get('admin_user')->userName;
        $post['date']=date('Y-m-d H:i:s');
        $saved=$this->supportmodel->insert('wallet',$post);
        return $this->accountFeedback((bool)$saved,$saved?'Successfully Added.':'Failed to add.',$saved?'admin/wallet/':'admin/wallet/credit_wallet');
    }

    public function status()
    {
        $row=$this->supportmodel->find('wallet',(int)$this->masterPost('id'));
        if (!$row) return $this->response->setStatusCode(404)->setBody('Wallet entry not found.');
        $html='<div class="modal-header"><button class="close" data-dismiss="modal">&times;</button><h4>Update</h4></div>';
        $html.=form_open('admin/wallet/save').csrf_field().form_hidden('id',$row->id).'<div class="modal-body">';
        foreach (['amount'=>'Amount','reason'=>'Particulars','transaction'=>'Transaction'] as $key=>$label) {
            $html.='<label>'.esc($label).'</label>'.form_input(['name'=>$key,'value'=>$row->$key,'class'=>'form-control']);
        }
        $html.='<label>Status</label>'.form_dropdown('status',['Confirm'=>'Confirm','Cancelled'=>'Cancelled'],$row->status,['class'=>'form-control']);
        $html.='</div><div class="modal-footer"><button type="submit" class="btn btn-primary">Submit</button><button type="button" class="btn btn-default" data-dismiss="modal">Close</button></div>'.form_close();
        return $this->response->setHeader('X-CSRF-Token',csrf_hash())->setBody($html);
    }

    public function save()
    {
        $id=(int)$this->masterPost('id');
        $post=$this->masterFields(['status','amount','reason','transaction']);
        if (!$this->supportmodel->find('wallet',$id)||!$this->validAmount($post['amount']??null,true)||!in_array($post['status']??'',['Confirm','Cancelled'],true)||!is_string($post['reason']??null)) {
            return $this->accountFeedback(false,'Invalid wallet entry.','admin/wallet/');
        }
        $post['amount']=round((float)$post['amount'],2);
        $post['add_by']=session()->get('admin_user')->userName;
        $saved=$this->supportmodel->update('wallet',$post,$id);
        return $this->accountFeedback($saved,$saved?'Successfully Updated.':'Update failed.','admin/wallet/');
    }

    public function delete()
    {
        $id=(int)$this->masterPost('id');
        $saved=$id>0&&$this->supportmodel->find('wallet',$id)&&$this->supportmodel->delete('wallet',$id);
        return $this->accountFeedback($saved,$saved?'Successfully Deleted.':'Delete failed.','admin/wallet/');
    }

    public function all_delete()
    {
        $ids=array_values(array_unique(array_filter(array_map('intval',(array)$this->masterPost('id')),static fn($id)=>$id>0)));
        if (!$ids) return $this->response->setStatusCode(400)->setBody('Select entries.');
        $saved=Database::connect()->table('wallet')->whereIn('id',$ids)->delete();
        return $this->response->setHeader('X-CSRF-Token',csrf_hash())->setBody($saved?'Successfully Deleted. <button type="button" class="btn btn-warning" onclick="location.reload()">Done</button>':'Delete failed.');
    }

    public function report()
    {
        $stream=fopen('php://temp','r+');
        $this->accountCsvRow($stream,['#','Party Name','Customer Code','Date','Particulars','Transaction ID','Type','Amount','Add By']);
        $rows=$this->walletRows(session()->get('accounts_wallet_filters')??[])->select('wallet.*,registration.company AS customer_company,registration.code AS customer_code,registration.first AS customer_first,registration.last AS customer_last')
            ->join('registration','registration.id=wallet.login_id','left')->orderBy('wallet.id','DESC')->get();
        $i=1;
        while($row=$rows->getUnbufferedRow()){
            $partyName=trim((string)$row->customer_company);
            if ($partyName==='' || is_numeric($partyName)) {
                $partyName=trim($row->customer_first.' '.$row->customer_last);
            }
            $this->accountCsvRow($stream,[$i++,$partyName,$row->customer_code,$row->date,$row->reason,$row->transaction,$row->amount>0?'Credit':'Debit',abs((float)$row->amount),$row->add_by]);
        }
        return $this->masterCsvResponse($stream,'wallet-report.csv');
    }

    public function import_wallet()
    {
        $file=$this->masterCsvUpload();
        if (!$file) return $this->accountFeedback(false,'Upload a valid CSV file.','admin/remittance/remittance_update');
        $handle=fopen($file->getTempName(),'r');
        fgetcsv($handle,0,',','"','');
        $inserted=$skipped=0;
        while(($row=fgetcsv($handle,0,',','"',''))!==false){
            $user=$this->supportmodel->search_col('registration','id',['username'=>trim((string)($row[0]??''))]);
            if (!$user||!$this->validAmount($row[3]??null,true)||trim((string)($row[1]??''))===''){$skipped++;continue;}
            $ok=$this->supportmodel->insert('wallet',['login_id'=>$user->id,'status'=>'Confirm','transaction'=>$row[2]??'','order_id'=>'','amount'=>round((float)$row[3],2),'reason'=>$row[1],'add_by'=>session()->get('admin_user')->userName,'date'=>date('Y-m-d H:i:s')]);
            $ok?$inserted++:$skipped++;
        }
        fclose($handle);
        return $this->accountFeedback($inserted>0,"Inserted: $inserted | Skipped: $skipped",'admin/remittance/remittance_update');
    }

    public function b2b_charges()
    {
        return $this->accountPage('Discount/LM Charges','b2b_charges');
    }

    public function insert_charge()
    {
        $lr=$this->masterPost('lrnum');
        $charge=$this->masterPost('charge');
        $amount=$this->masterPost('amount');
        $ok=is_string($lr)&&in_array($charge,['LM','Discount'],true)&&$this->validAmount($amount)&&$this->adjustShipment($lr,$charge,(float)$amount);
        return $this->accountFeedback($ok,$ok?'Successfully Added.':'Invalid LR, amount, or billed shipment.','admin/wallet/b2b_charges');
    }

    public function fm_charge()
    {
        $file=$this->masterCsvUpload();
        if (!$file) return $this->accountFeedback(false,'Upload a valid CSV file.','admin/wallet/b2b_charges');
        $handle=fopen($file->getTempName(),'r');
        fgetcsv($handle,0,',','"','');
        $updated=$skipped=0;
        while(($row=fgetcsv($handle,0,',','"',''))!==false){
            $this->adjustShipment(trim((string)($row[0]??'')),'FM',0)?$updated++:$skipped++;
        }
        fclose($handle);
        return $this->accountFeedback($updated>0,"Updated: $updated | Skipped: $skipped",'admin/wallet/b2b_charges');
    }

    private function adjustShipment(string $lr,string $charge,float $gross): bool
    {
        $db=Database::connect();
        $db->transBegin();
        try {
            $order=$db->query('SELECT * FROM order_waybills WHERE lrnum=? FOR UPDATE',[$lr])->getRow();
            if (!$order||$db->table('b2b_billing')->where('live',1)->where("FIND_IN_SET(".$db->escape($lr).",REPLACE(lr,' ','')) > 0",null,false)->countAllResults()) throw new RuntimeException('Shipment unavailable.');
            $user=$this->supportmodel->find('registration',$order->login_id);
            if (!$user) throw new RuntimeException('Customer unavailable.');
            $field=match($charge){'LM'=>'lm','Discount'=>'discount','FM'=>'fm'};
            $old=(float)$order->$field;
            $rate=(float)$user->gstpercentage;
            $value=$charge==='FM'?0:round($gross*100/(100+$rate),2);
            $day=date('Y-m-d',strtotime($order->date));
            $plan=$db->table('buy_plan')->select('plan')->where('login_id',$order->login_id)->where('date <=',$day)->where('edate >=',$day)->get()->getRow();
            $suffix=$user->plan ?: ($plan->plan??'');
            $panel=$order->panel.($suffix?' '.$suffix:'');
            $minimum=$db->table('mincharge')->select('amount')->where(['login_id'=>$order->login_id,'panel'=>$panel])->get()->getRow()??$db->table('mincharge')->select('amount')->where(['login_id'=>'','panel'=>$panel])->get()->getRow();
            $total=0;
            foreach(['freight','fsc','rov','oda','docket','handling','cod','green','fm','abc','lm'] as $key) $total+=$key===$field?$value:(float)$order->$key;
            $total-=$field==='discount'?$value:(float)$order->discount;
            $total=max($total,(float)($minimum->amount??400));
            $gst=(float)$order->gst>0?round($total*$rate/100,2):0;
            $newTotal=round($total+$gst);
            $walletDelta=round(match($charge){'LM'=>-$gross,'Discount'=>$gross,'FM'=>$old*(1+$rate/100)},2);
            if ($user->wallet==='Prepaid'&&$walletDelta!=0){
                $reason=match($charge){'LM'=>'Debit For LM Charges On LR No : ','Discount'=>'Discount On LR No : ','FM'=>'Refund FM Charges of LR No : '};
                if (!$this->supportmodel->insert('wallet',['login_id'=>$order->login_id,'status'=>'Confirm','transaction'=>$lr,'order_id'=>$charge,'amount'=>$walletDelta,'reason'=>$reason.$lr,'add_by'=>session()->get('admin_user')->userName,'date'=>date('Y-m-d H:i:s')])) throw new RuntimeException('Wallet update failed.');
            }
            if (!$this->supportmodel->update('order_waybills',[$field=>$value,'gst'=>$gst,'total'=>$newTotal,'lastpay'=>$newTotal],$order->id)||!$db->transStatus()||!$db->transCommit()) throw new RuntimeException('Shipment update failed.');
            return true;
        } catch(Throwable $e) {
            $db->transRollback();$db->resetTransStatus();return false;
        }
    }
}