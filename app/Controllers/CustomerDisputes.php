<?php
namespace App\Controllers;

use Config\Database;

class CustomerDisputes extends CustomerPortalBase
{
    public function index($mode='Open',$offset=0)
    {
        if ($mode==='all') $mode='Open';
        if (!in_array($mode,['Open','Pending','Close'],true)) $mode='Open';
        $scope='customer_weight_'.$mode;
        if ($offset==='all'||$this->masterPost('clear')) session()->remove($scope);
        $filters=session()->get($scope)??['date'=>'30 Days'];
        if ($this->masterPost('submit')){$filters=$this->masterFields(['awb','date','date1','date2']);session()->set($scope,$filters);}
        $db=Database::connect();$builder=$db->table('weight_recon')->where('login_id',$this->customerId());
        if ($mode==='Pending') $builder->whereIn('status',['Open','Pending']);else $builder->where('status',$mode==='Open'?'':'Close');
        if (!empty($filters['awb'])) $builder->where('awb',$filters['awb']);
        $this->applyRange($builder,$filters);
        $sum=(clone $builder)->select('SUM(charged_weight-weight) AS difference',false)->get()->getRow()->difference??0;
        $page=$this->customerPageRows($builder,'reconciliation/index/'.$mode,4,$offset);
        return $this->portalPage('Weight Reconciliation','weight_reconciliation',['key'=>$page['rows'],'links'=>$page['links'],'total'=>$page['total'],'mode'=>$mode,'filters'=>$filters,'top'=>['total'=>$sum,'acc'=>0,'reject'=>$sum],'order'=>fn($awb,$wallet)=>$this->orderInfo($awb)]);
    }
    private function orderInfo($awb): array
    {
        $id=$this->customerId();$order=$this->supportmodel->search('order_waybills',['lrnum'=>$awb,'login_id'=>$id]);
        if ($order){
            $matrix=$this->supportmodel->search('matrix_charge',['login_id'=>$id,'panel'=>$order->panel])??$this->supportmodel->search('matrix_charge',['login_id'=>'','panel'=>$order->panel]);
            $data=['part'=>'order','unit'=>'kg','name'=>$order->description,'qty'=>$order->qty,'order_total'=>array_sum(array_map('floatval',explode(',',(string)$order->n_value))),'panel'=>$order->panel,'status'=>$order->awb_status,'divisor'=>max(1,(float)($matrix->divisor??4500))];
        }else{
            $order=$this->supportmodel->search('b2c_waybills',['waybill'=>$awb,'login_id'=>$id]);
            $partner=$order?$this->supportmodel->find('partner',$order->ship_with):null;
            $data=['part'=>'orderb2c','unit'=>'gms','name'=>$order->products_desc??'','qty'=>$order->quantity??0,'order_total'=>$order->total_amount??0,'panel'=>$partner->partner??'NA','status'=>$order->status??'NA','divisor'=>max(0.001,(float)($partner->divisor??4500)/1000)];
        }
        foreach(['id','order_id','count','width','height','length','weight','date'] as $key) $data[$key]=$order->$key??'';
        return $data;
    }
    public function dispute()
    {
        $row=$this->customerRow('weight_recon',(int)$this->masterPost('id'));
        if (!$row||$row->status!==''||time()-strtotime($row->date)>8*86400) return $this->portalAjax('Dispute unavailable.',400);
        return $this->portalAjax('<div class="modal-content"><div class="modal-header"><h5>Create Dispute</h5></div>'.form_open_multipart('reconciliation/create_dispute').csrf_field().form_hidden('id',$row->id).'<div class="modal-body"><p>Weight exception against '.esc($row->awb).'</p><label>Description</label><textarea name="detail" class="form-control" required></textarea><label>Attachment (100 KB)</label><input type="file" name="image" class="form-control" accept="image/png,image/jpeg,image/gif"></div><div class="modal-footer"><button class="btn btn-primary">Submit</button><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button></div>'.form_close().'</div>');
    }
    private function attachment(): ?string
    {
        $file=$this->request->getFile('image');
        if (!$file||$file->getError()===UPLOAD_ERR_NO_FILE) return null;
        if (!$file->isValid()||$file->getSize()>102400||!in_array($file->getMimeType(),['image/jpeg','image/png','image/gif'],true)) throw new \RuntimeException('Upload a valid image up to 100 KB.');
        $dir=FCPATH.'uploads/weight';if (!is_dir($dir)) mkdir($dir,0755,true);
        $name=$file->getRandomName();$file->move($dir,$name);return $name;
    }
    public function create_dispute()
    {
        $row=$this->customerRow('weight_recon',(int)$this->masterPost('id'));$detail=$this->masterPost('detail');
        if (!$row||$row->status!==''||time()-strtotime($row->date)>8*86400||!is_string($detail)||trim($detail)==='') return $this->accountFeedback(false,'Dispute unavailable.','reconciliation/index/all');
        try{
            $post=['detail'=>trim($detail),'status'=>'Open'];$image=$this->attachment();if ($image) $post['uimage']=$image;
            $ok=Database::connect()->table('weight_recon')->where(['id'=>$row->id,'login_id'=>$this->customerId(),'status'=>''])->update($post);
            return $this->accountFeedback($ok,$ok?'Dispute created.':'Could not create dispute.','reconciliation/index/Pending');
        }catch(\Throwable $e){return $this->accountFeedback(false,$e->getMessage(),'reconciliation/index/all');}
    }
    public function reply($id)
    {
        $row=$this->customerRow('weight_recon',(int)$id);if (!$row) return $this->masterRedirect('reconciliation/index/all');
        return $this->portalPage('Dispute Reply','weight_reply',['data'=>$row,'reply'=>$this->supportmodel->show_condition('wreply','ASC',['ticket_id'=>$row->id])]);
    }
    public function submit_reply()
    {
        $row=$this->customerRow('weight_recon',(int)$this->masterPost('ticket_id'));$answer=$this->masterPost('answer');
        if (!$row||!in_array($row->status,['Open','Pending'],true)||!is_string($answer)||trim($answer)==='') return $this->portalAjax('Dispute unavailable.',400);
        try{
            $post=['ticket_id'=>$row->id,'user'=>'User','answer'=>trim($answer),'date'=>date('Y-m-d H:i:s')];$image=$this->attachment();if ($image) $post['image']=$image;
            $this->supportmodel->insert('wreply',$post);$this->supportmodel->update('weight_recon',['status'=>'Open'],$row->id);
            return $this->portalAjax('<div class="modal-content"><div class="modal-body">Reply submitted.</div><div class="modal-footer"><a class="btn btn-primary" href="'.site_url('reconciliation/reply/'.$row->id).'">Close</a></div></div>');
        }catch(\Throwable $e){return $this->portalAjax('Reply could not be submitted.',400);}
    }
    public function sop(){return $this->portalPage('SOP Of Weight Reconciliation','weight_sop');}
}