<?php
namespace App\Controllers\Admin;

use Config\Database;

abstract class AccountsReportsBase extends AccountsBase
{
    protected $wconfig;
    private array $reportFilters=[];
    private string $reportScope='';

    public function __construct()
    {
        parent::__construct();
        $this->supportmodel=new \App\Models\AccountsDataModel();
        $this->wconfig=$this->supportmodel->find('config',1);
    }

    protected function beginReport(string $scope,$offset): void
    {
        $this->reportScope=static::class.'_'.$scope;
        $this->reportFilters=$offset==='all'||$this->masterPost('apply')?[]:(session()->get($this->reportScope)??[]);
        session()->set($this->reportScope,$this->reportFilters);
    }

    protected function filterPost(string $key): string
    {
        $value=$this->masterPost($key);
        if (!is_string($value)) return (string)$this->getFilter($key);
        $value=trim($value);
        if (!preg_match('/^[^\x00-\x1f\x7f\x27\x22\\\\]*$/D',$value)) return '';
        if (in_array($key,['login_id','userid'],true)) return ctype_digit($value)||$value==='All'?$value:'';
        if (in_array($key,['date1','date2'],true)) return preg_match('/^\d{4}-\d{2}-\d{2}$/D',$value)?$value:'';
        if ($key==='month') return preg_match('/^(?:\d{4}-\d{2}|\d{2}|All)$/D',$value)?$value:'';
        if ($key==='year') return preg_match('~^[A-Za-z0-9 /_-]+$~D',$value)?$value:'';
        if ($key==='quater') return preg_match('/^(?:\d{1,2}-\d{1,2}|All)$/D',$value)?$value:'';
        $this->putFilter($key,$value);
        return $value;
    }

    protected function getFilter(string $key)
    {
        return $this->reportFilters[$key]??'';
    }

    protected function putFilter(string $key,$value): void
    {
        $this->reportFilters[$key]=$value;
        session()->set($this->reportScope,$this->reportFilters);
    }

    protected function clearFilter(string $key): void
    {
        unset($this->reportFilters[$key]);
        session()->set($this->reportScope,$this->reportFilters);
    }

    protected function reportDate($date,$column): string
    {
        return $this->dateCondition(['date'=>$date,'date1'=>$this->getFilter('date1'),'date2'=>$this->getFilter('date2')],trim($column));
    }

    protected function reportView(string $view,array $data=[])
    {
        $data['filters']=$data['filters']??$this->reportFilters;
        $data['wconfig']=$this->wconfig;
        $export=array_intersect_key($data,array_flip(['condition','condition1','con','cond2','table','gst']));
        if ($export && $this->reportScope) session()->set($this->reportScope.'_export',$export);
        return $this->masterView($view,$data);
    }

    protected function exportData(string $scope): array
    {
        return session()->get(static::class.'_'.$scope.'_export')??[];
    }

    protected function csvMarkup(string $filename)
    {
        $html=ob_get_clean();
        $document=new \DOMDocument();
        $document->loadHTML('<?xml encoding="UTF-8">'.$html,LIBXML_NOERROR|LIBXML_NOWARNING);
        $stream=fopen('php://temp','r+');
        foreach($document->getElementsByTagName('tr') as $row){
            $values=[];
            foreach($row->childNodes as $cell) if(in_array($cell->nodeName,['td','th'],true)) $values[]=trim($cell->textContent);
            $this->accountCsvRow($stream,$values);
        }
        return $this->masterCsvResponse($stream,$filename.'.csv');
    }

    protected function accountMail(string $to,string $subject,string $body,array $attachments=[]): bool
    {
        if (!filter_var($to,FILTER_VALIDATE_EMAIL)||empty($this->wconfig->email)||empty($this->wconfig->password)) return false;
        try{
            $email=service('email');$email->clear(true);
            $email->initialize(['protocol'=>'smtp','SMTPHost'=>'smtp.gmail.com','SMTPPort'=>465,'SMTPUser'=>$this->wconfig->email,'SMTPPass'=>$this->wconfig->password,'SMTPCrypto'=>'ssl','mailType'=>'html','charset'=>'UTF-8','CRLF'=>"\r\n",'newline'=>"\r\n"]);
            $email->setFrom($this->wconfig->email,$this->wconfig->company)->setTo($to)->setSubject($subject)->setMessage($body);
            foreach($attachments as $path) if(is_file($path)) $email->attach($path);
            return $email->send();
        }catch(\Throwable $e){log_message('error','Accounts email failed.');return false;}
    }

    protected function accountAjax(string $body,int $status=200)
    {
        return $this->response->setStatusCode($status)->setHeader('X-CSRF-Token',csrf_hash())->setBody($body);
    }
}