<?php

namespace App\Controllers\Admin;

use Config\Database;

class ProductivityReports extends MasterController
{
    protected function hasMasterPermission(): bool
    {
        $permissions=session()->get('admin_permission') ?? [];
        $method=service('router')->methodName();
        $screen=in_array($method,['software_screen_time_report','export_software_screen_time_report'],true);
        return in_array('View Screen & Login',$permissions,true)
            && in_array($screen?'Screen Time Report':'User Login Activity',$permissions,true);
    }

    private function filters(bool $screen): array
    {
        if ($this->masterPost('reset')) return ['user_name'=>'','login_type'=>''];
        $name=$this->request->getGet('user_name') ?? $this->masterPost('user_name');
        $type=$this->request->getGet('login_type') ?? $this->masterPost('login_type');
        return [
            'user_name'=>is_string($name)?trim($name):'',
            'login_type'=>!$screen && is_string($type) && in_array($type,['Admin','Customer','Customer API'],true)?$type:'',
        ];
    }

    private function loginRows(array $filters)
    {
        $builder=Database::connect()->table('user_login_activity');
        if ($filters['user_name'] !== '') $builder->like('name',$filters['user_name']);
        if ($filters['login_type'] !== '') $builder->where('login_as',$filters['login_type']);
        return $builder;
    }

    private function screenRows(array $filters)
    {
        $builder=Database::connect()->table('user_screen_time st')
            ->join('users u','u.id=st.user_id','left');
        if ($filters['user_name'] !== '') $builder->like('u.userName',$filters['user_name']);
        return $builder;
    }

    public function user_login_activity($count=0)
    {
        $filters=$this->filters(false);
        $builder=$this->loginRows($filters);
        $offset=max(0,(int)$count);
        $this->masterPagination([
            'base_url'=>site_url('admin/activityLog/user_login_activity'),
            'total_rows'=>$builder->countAllResults(false),'per_page'=>10,'uri_segment'=>4,
            'query'=>array_filter($filters,static fn($value)=>$value!==''),
        ]);
        $this->masterView('admin/header',['page_title'=>'User Login Activity Report']);
        $this->masterView('admin/user_login_activity',[
            'count'=>$offset,'links'=>$this->masterLinks(),
            'code'=>$builder->orderBy('id','DESC')->limit(10,$offset)->get()->getResult(),
            'selected_user_name'=>$filters['user_name'],'selected_user_type'=>$filters['login_type'],
        ]);
        return $this->masterView('admin/footer');
    }

    public function software_screen_time_report($count=0)
    {
        $filters=$this->filters(true);
        $builder=$this->screenRows($filters);
        $offset=max(0,(int)$count);
        $this->masterPagination([
            'base_url'=>site_url('admin/activityLog/software_screen_time_report'),
            'total_rows'=>$builder->countAllResults(false),'per_page'=>10,'uri_segment'=>4,
            'query'=>array_filter($filters,static fn($value)=>$value!==''),
        ]);
        $rows=$builder->select('st.*,u.userName AS user_name')->orderBy('st.id','DESC')->limit(10,$offset)->get()->getResult();
        $this->masterView('admin/header',['page_title'=>'Software Screen Time Report']);
        $this->masterView('admin/software_screen_time_report',[
            'count'=>$offset,'links'=>$this->masterLinks(),
            'code'=>$rows,'selected_user_name'=>$filters['user_name'],
        ]);
        return $this->masterView('admin/footer');
    }

    public function export_user_login_activity()
    {
        $stream=fopen('php://temp','r+');
        fputcsv($stream,['#','User Name','Login As','Login Time','Logout Time','Status']);
        $rows=$this->loginRows(['user_name'=>'','login_type'=>''])->orderBy('id','DESC')->get();
        $i=1;
        while ($row=$rows->getUnbufferedRow()) {
            $this->writeCsv($stream,[$i++,$row->name,$row->login_as,$row->login_time,$row->logout_time,$row->status]);
        }
        return $this->masterCsvResponse($stream,'User_Login_Activity_'.date('Ymd_His').'.csv');
    }

    public function export_software_screen_time_report()
    {
        $stream=fopen('php://temp','r+');
        fputcsv($stream,['#','User','Module Name','Page Title','Page URL','Start Time','Last Active Time']);
        $rows=$this->screenRows(['user_name'=>'','login_type'=>''])->select('st.*,u.userName AS user_name')->orderBy('st.id','DESC')->get();
        $i=1;
        while ($row=$rows->getUnbufferedRow()) {
            $this->writeCsv($stream,[$i++,$row->user_name,$row->module_name,$row->page_title,$row->page_url,$row->start_time,$row->last_active_time]);
        }
        return $this->masterCsvResponse($stream,'Screen_report_'.date('Ymd_His').'.csv');
    }

    private function writeCsv($stream,array $values): void
    {
        $values=array_map(static function($value){
            $value=(string)($value??'');
            return preg_match('/^[=+@\-\t\r]/',$value)?"'".$value:$value;
        },$values);
        fputcsv($stream,$values,',','"','');
    }
}