<?php
namespace App\Controllers;

use Config\Database;

class CustomerWallet extends CustomerPortalBase
{
    private function rows(string $mode,array $filters)
    {
        $builder=Database::connect()->table('wallet')->where('login_id',$this->customerId())->where('status !=','Cancelled');
        switch($mode){
            case 'deduction':$builder->where('amount <',0)->notLike('reason','Weight');break;
            case 'recharge':$builder->like('reason','Wallet Recharge');break;
            case 'refund':$builder->where('amount >',0)->like('reason','Refund')->notLike('reason','Weight');break;
            case 'reconciliation':$builder->like('reason','Weight');break;
            case 'cod':$builder->like('reason','COD')->where('amount >',0);break;
            case 'cashback':$builder->like('reason','Cashback')->where('amount >',0);break;
        }
        if (!empty($filters['search'])) $builder->like('reason',$filters['search']);
        return $this->applyRange($builder,$filters);
    }
    public function index($mode='deduction',$offset=0)
    {
        if (!in_array($mode,['deduction','recharge','refund','reconciliation','cod','cashback','passbook','all'],true)) $mode='deduction';
        $key='customer_wallet_'.$mode;
        if ($offset==='all'||$this->masterPost('clear')) session()->remove($key);
        $filters=session()->get($key)??[];
        if ($this->masterPost('submit')) {
            $filters=$this->masterFields(['search','date','date1','date2']);session()->set($key,$filters);
        }
        session()->set('customer_wallet_mode',$mode);
        $result=$this->customerPageRows($this->rows($mode,$filters),'wallet/index/'.$mode,4,$offset);
        $total=$this->rows($mode,$filters)->selectSum('amount','amount')->get()->getRow()->amount??0;
        return $this->portalPage('Wallet Recharge',$mode==='passbook'?'passbook':'wallet',['code'=>$result['rows'],'links'=>$result['links'],'mode'=>$mode,'total'=>$total,'filters'=>$filters,'balance'=>fn($id)=>$this->supportmodel->wallet(['login_id'=>$this->customerId(),'status !='=>'Cancelled','id <='=>$id])]);
    }
    public function recharge(){return $this->portalPage('Recharge Wallet','recharge');}
    public function report()
    {
        $mode=session()->get('customer_wallet_mode')??'all';$filters=session()->get('customer_wallet_'.$mode)??[];
        $stream=fopen('php://temp','r+');$this->accountCsvRow($stream,['Date','Particulars','Transaction ID','Amount']);
        foreach($this->rows($mode,$filters)->orderBy('id','DESC')->get()->getResult() as $row) $this->accountCsvRow($stream,[$row->date,$row->reason,$row->transaction,$row->amount]);
        return $this->masterCsvResponse($stream,'wallet.csv');
    }
    private function gateway(string $method,string $path,array $body=[]): array
    {
        $config=$this->supportmodel->find('config',1);
        if (empty($config->razar_token)) throw new \RuntimeException('Payment gateway is unavailable.');
        $options=['headers'=>['Authorization'=>'Basic '.$config->razar_token,'Accept'=>'application/json'],'timeout'=>20];
        if ($body) $options['json']=$body;
        $response=service('curlrequest')->request($method,'https://api.razorpay.com/v1/'.$path,$options);
        return json_decode($response->getBody(),true)??[];
    }
    public function order_request()
    {
        if (session()->get('login_as_admin')) return $this->portalAjax('Payment requires customer login.',403);
        $amount=$this->masterPost('amount');
        if (!is_numeric($amount)||(float)$amount<100||!is_finite((float)$amount)) return $this->portalAjax('Minimum recharge is ₹100.',400);
        try{
            $paise=(int)round((float)$amount*100);
            $order=$this->gateway('POST','orders',['amount'=>$paise,'currency'=>'INR','receipt'=>'wallet_'.bin2hex(random_bytes(8)),'payment_capture'=>1,'notes'=>['customer_id'=>(string)$this->customerId()]]);
            if (empty($order['id'])) throw new \RuntimeException('Payment order failed.');
            $orders=session()->get('wallet_payment_orders')??[];$orders[$order['id']]=['customer'=>$this->customerId(),'amount'=>$paise];session()->set('wallet_payment_orders',$orders);
            return $this->portalAjax($order['id']);
        }catch(\Throwable $error){return $this->portalAjax('Unable to initiate payment.',502);}
    }
    public function pay()
    {
        $payment=$this->masterPost('razorpay_payment_id');$order=$this->masterPost('razorpay_order_id');$signature=$this->masterPost('razorpay_signature');
        $orders=session()->get('wallet_payment_orders')??[];$expected=is_string($order)?($orders[$order]??null):null;
        if (session()->get('login_as_admin')||!$expected||$expected['customer']!==$this->customerId()||!is_string($payment)||!preg_match('/^pay_[A-Za-z0-9]+$/D',$payment)||!is_string($signature)) return $this->response->setStatusCode(400)->setHeader('X-CSRF-Token',csrf_hash())->setJSON(['success'=>false]);
        try{
            $config=$this->supportmodel->find('config',1);$credentials=explode(':',(string)base64_decode((string)$config->razar_token,true),2);
            if (count($credentials)!==2||!hash_equals(hash_hmac('sha256',$order.'|'.$payment,$credentials[1]),$signature)) throw new \RuntimeException('Payment signature invalid.');
            $actual=$this->gateway('GET','payments/'.rawurlencode($payment));
            if (($actual['status']??'')!=='captured'||($actual['order_id']??'')!==$order||(int)($actual['amount']??0)!==$expected['amount']||($actual['currency']??'')!=='INR') throw new \RuntimeException('Payment not captured.');
            $db=Database::connect();$db->transBegin();
            try{
                $db->query('SELECT id FROM registration WHERE id=? FOR UPDATE',[$this->customerId()]);
                $already=$db->table('wallet')->where('transaction',$payment)->countAllResults();
                if (!$already) {
                    $this->supportmodel->insert('wallet',['login_id'=>$this->customerId(),'transaction'=>$payment,'order_id'=>$order,'amount'=>$expected['amount']/100,'reason'=>'Wallet Recharge','status'=>'Confirm','add_by'=>'Self','date'=>date('Y-m-d H:i:s')]);
                    $coupon=$this->masterPost('coupan');
                    if (is_string($coupon)&&$coupon!=='') {
                        $offer=$this->supportmodel->search('payment_code',['code'=>$coupon,'status'=>'Wallet','recharge <='=>$expected['amount']/100]);
                        if ($offer&&$offer->date>=date('Ymd')&&!$this->supportmodel->getRows('coupan',['login_id'=>$this->customerId(),'code'=>$coupon])) {
                            $cashback=min((float)$offer->amt,($expected['amount']/100)*(float)$offer->percent/100);
                            if ($cashback>0){$this->supportmodel->insert('coupan',['login_id'=>$this->customerId(),'code'=>$coupon]);$this->supportmodel->insert('wallet',['login_id'=>$this->customerId(),'transaction'=>$coupon,'order_id'=>$payment,'amount'=>$cashback,'reason'=>'Credit For Cashback','status'=>'Confirm','add_by'=>'Auto','date'=>date('Y-m-d H:i:s')]);}
                        }
                    }
                }
                if (!$db->transStatus()||!$db->transCommit()) throw new \RuntimeException('Wallet update failed.');
            }catch(\Throwable $error){$db->transRollback();$db->resetTransStatus();throw $error;}
            unset($orders[$order]);session()->set('wallet_payment_orders',$orders);session()->setFlashdata('wallet_payment_verified',$this->customerId());
            return $this->response->setHeader('X-CSRF-Token',csrf_hash())->setJSON(['success'=>true]);
        }catch(\Throwable $error){return $this->response->setStatusCode(400)->setHeader('X-CSRF-Token',csrf_hash())->setJSON(['success'=>false,'message'=>'Payment could not be verified.']);}
    }
    public function coupon_check()
    {
        $amount=$this->masterPost('amount');$code=$this->masterPost('coupan');
        if (!is_numeric($amount)||!is_string($code)) return $this->portalAjax('0');
        $discount=$this->supportmodel->search('payment_code',['code'=>$code,'status'=>'Wallet','recharge <='=>$amount]);
        return $this->portalAjax($discount&&$discount->date>=date('Ymd')&&!$this->supportmodel->getRows('coupan',['login_id'=>$this->customerId(),'code'=>$code])?'1':'0');
    }
    public function success(){return session()->getFlashdata('wallet_payment_verified')===$this->customerId()?$this->accountFeedback(true,'Wallet recharged successfully.','wallet/index/recharge/all'):$this->masterRedirect('wallet/index/recharge/all');}
}