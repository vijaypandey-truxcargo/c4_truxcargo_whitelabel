<?php
namespace App\Controllers;

use Config\Database;

abstract class CustomerPortalBase extends \App\Controllers\Admin\AccountsBase
{
    protected function hasMasterPermission(): bool { return (int)session()->get('login_id')>0; }
    protected function customerId(): int { return (int)session()->get('login_id'); }
    protected function customerData(): object { return $this->supportmodel->find('registration',$this->customerId()); }
    protected function portalPage(string $title,string $view,array $data=[])
    {
        $id=$this->customerId();$user=$this->customerData();
        if (!$user) return redirect()->to(site_url('login'));
        $layout=['page_title'=>$title,'body'=>'','user'=>$user,'wallet'=>$this->supportmodel->wallet(['login_id'=>$id,'status !='=>'Cancelled']),'wconfig'=>$this->supportmodel->find('config',1),'bank'=>$this->supportmodel->getRows('bank',['login_id'=>$id]),'plan'=>$this->supportmodel->search_col('buy_plan','plan',['login_id'=>$id,'status'=>'Active'])->plan??'','current_url'=>current_url()];
        $data=array_merge($layout,$data);
        return $this->response->setHeader('Cache-Control','no-store, private')->setBody(view('head',$layout).view('menu',$layout).view('header',$layout).view($view,$data).view('footer',$data));
    }
    protected function portalAjax(string $body,int $code=200){return $this->response->setStatusCode($code)->setHeader('X-CSRF-Token',csrf_hash())->setBody($body);}
    protected function customerRow(string $table,int $id){return $this->supportmodel->search($table,['id'=>$id,'login_id'=>$this->customerId()]);}
    protected function customerPageRows($builder,string $path,int $segment,$offset=0): array
    {
        $total=$builder->countAllResults(false);$this->masterPagination(['base_url'=>site_url($path),'total_rows'=>$total,'per_page'=>10,'uri_segment'=>$segment]);
        return ['rows'=>$builder->orderBy('id','DESC')->limit(10,max(0,(int)$offset))->get()->getResult(),'links'=>$this->masterLinks(),'total'=>$total];
    }
}