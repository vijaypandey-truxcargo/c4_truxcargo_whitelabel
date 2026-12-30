<?php
namespace App\Controllers;

class CustomerOrderPod extends \App\Controllers\Admin\B2BPod
{
    protected function hasMasterPermission(): bool {return (int)session()->get('login_id')>0;}
    protected function podOrder(string $lrnum)
    {
        return $this->supportmodel->search('order_waybills',['lrnum'=>$lrnum,'login_id'=>(int)session()->get('login_id'),'awb_status'=>'Delivered']);
    }
    public function epod()
    {
        $lrnum=$this->request->getGet('lrnum')??$this->masterPost('lrnum');
        if(!is_string($lrnum)||!$this->podOrder($lrnum)) return $this->response->setStatusCode(404)->setBody('Proof of delivery is not available.');
        $this->request->setGlobal('post',['lrnum'=>$lrnum]);
        $response=parent::epod();
        return $response->setBody(str_replace('data-dismiss="modal"','data-bs-dismiss="modal"',$response->getBody()));
    }
}
