<?php
namespace App\Controllers\Admin;

use Config\Database;

abstract class AccountsBase extends MasterController
{
    protected function accountListFilters(string $key, $offset, array $fields, array $defaults=[]): array
    {
        $filters=$offset==='all' ? $defaults : (session()->get($key) ?? $defaults);
        if ($this->masterPost('apply')) {
            $filters=$defaults;
            foreach ($fields as $field) {
                $value=$this->masterPost($field);
                if (is_string($value)) $filters[$field]=trim($value);
            }
        }
        session()->set($key,$filters);
        return $filters;
    }

    protected function dateRange(array $filters): array
    {
        $date=$filters['date']??'';
        $now=date('Y-m-d');
        $range=match($date){
            'Today'=>[$now,$now],
            'Yesterday'=>[$day=date('Y-m-d',strtotime('-1 day')),$day],
            '7 Days'=>[date('Y-m-d',strtotime('-6 days')),$now],
            '30 Days'=>[date('Y-m-d',strtotime('-29 days')),$now],
            'This Month'=>[date('Y-m-01'),date('Y-m-t')],
            'Last Month'=>[date('Y-m-01',strtotime('first day of last month')),date('Y-m-t',strtotime('first day of last month'))],
            'Custom Range'=>[$filters['date1']??'', $filters['date2']??''],
            default=>[],
        };
        if (!$range || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$range[0]) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$range[1]) || $range[0]>$range[1]) return [];
        return [$range[0],date('Y-m-d',strtotime($range[1].' +1 day'))];
    }

    protected function applyRange($builder,array $filters,string $column='date')
    {
        $range=$this->dateRange($filters);
        if ($range) $builder->where($column.' >=',$range[0])->where($column.' <',$range[1]);
        return $builder;
    }

    protected function accountPage(string $title,string $view,array $data=[])
    {
        $this->masterView('admin/header',['page_title'=>$title]);
        $this->masterView('admin/'.$view,$data);
        return $this->masterView('admin/footer');
    }

    protected function accountFeedback(bool $success,string $message,string $target)
    {
        session()->setFlashdata(['error'=>$message,'error_class'=>$success?'alert-success':'alert-danger']);
        return $this->masterRedirect($target);
    }

    protected function accountCsvRow($stream,array $row): void
    {
        fputcsv($stream,array_map(static function($value){
            $value=(string)($value??'');
            return preg_match('/^[=+@\t\r]/',$value)?"'".$value:$value;
        },$row),',','"','');
    }

    protected function accountCustomer(int $id): string
    {
        $customer=$this->supportmodel->find_col('registration','company,username',$id);
        return $customer?esc($customer->company).'<br><b>'.esc($customer->username).'</b>':'NA';
    }

    protected function dateCondition(array $filters,string $column): string
    {
        $range=$this->dateRange($filters);
        if (!$range) return '';
        $db=Database::connect();
        return ' AND '.$column.' >= '.$db->escape($range[0]).' AND '.$column.' < '.$db->escape($range[1]);
    }
}