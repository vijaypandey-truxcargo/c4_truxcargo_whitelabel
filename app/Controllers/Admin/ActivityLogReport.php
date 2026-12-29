<?php
namespace App\Controllers\Admin;

use Config\Database;

class ActivityLogReport extends MasterController
{
    protected function hasMasterPermission(): bool
    {
        $permissions=session()->get('admin_permission') ?? [];
        return in_array('View Access Control',$permissions,true) && in_array('Activity Log',$permissions,true);
    }

    private function filteredLogs(array $filters)
    {
        $builder=Database::connect()->table('activity_logs');
        if ($filters['user_name'] !== '') {
            $builder->like('user_name',$filters['user_name']);
        }
        foreach (['module_name','action_type'] as $field) {
            if ($filters[$field] !== '') {
                $builder->where($field,$filters[$field]);
            }
        }
        return $builder;
    }

    public function index($count=0)
    {
        $filters=[];
        foreach (['user_name','module_name','action_type'] as $field) {
            $value=$this->request->getGet($field);
            $filters[$field]=is_string($value)?trim($value):'';
        }
        $db=Database::connect();
        $builder=$this->filteredLogs($filters);
        $offset=max(0,(int)$count);
        $total=$builder->countAllResults(false);
        $this->masterPagination([
            'base_url'=>site_url('admin/activityLog/index'),
            'total_rows'=>$total,'per_page'=>10,'uri_segment'=>4,
            'query'=>array_filter($filters,static fn($value)=>$value!==''),
        ]);
        $logs=$builder->orderBy('id','DESC')->limit(10,$offset)->get()->getResult();
        foreach ($logs as $log) {
            $log->old_data=$this->safeLogData($log->old_data);
            $log->new_data=$this->safeLogData($log->new_data);
            $log->display_date=$this->displayDate($log);
        }
        $data=[
            'filters'=>$filters,'count'=>$offset,'links'=>$this->masterLinks(),'logs'=>$logs,
            'modules'=>$db->table('activity_logs')->distinct()->select('module_name')->where('module_name !=','')->orderBy('module_name')->get()->getResult(),
            'actions'=>$db->table('activity_logs')->distinct()->select('action_type')->where('action_type !=','')->orderBy('action_type')->get()->getResult(),
            'activity_customer_map'=>$this->customerMap($logs),
        ];
        $this->masterView('admin/header',['page_title'=>'Activity Logs']);
        $this->masterView('admin/master/activity_logs',$data);
        return $this->masterView('admin/footer');
    }

    private function safeLogData($value): string
    {
        $data=json_decode((string)$value,true);
        if (!is_array($data)) return '{}';
        $redact=static function(array $fields) use (&$redact): array {
            foreach ($fields as $key=>$value) {
                $normalized=strtolower(preg_replace('/[^a-z0-9]/i','',(string)$key));
                if (in_array($normalized,['password','confirmpassowrd','confirmpassword','logintoken','customerlogintoken','adminlogintoken','apikey','secret','clientsecret','jwt','token','accesstoken','refreshtoken','authorization','oauth2clientsecret'],true)) {
                    unset($fields[$key]);
                } elseif (is_array($value)) {
                    $fields[$key]=$redact($value);
                }
            }
            return $fields;
        };
        return json_encode($redact($data),JSON_INVALID_UTF8_SUBSTITUTE) ?: '{}';
    }

    private function displayDate($log): string
    {
        if (empty($log->created_at)) return '';
        $zone=new \DateTimeZone(config('App')->appTimezone);
        // The original CI4 Login As event stored UTC and only the customer ID.
        $data=json_decode((string)$log->new_data,true);
        $source=$zone;
        if (strcasecmp((string)$log->module_name,'Login User Panel')===0 && strcasecmp((string)$log->action_type,'LOGIN AS')===0) {
            if (empty($data['event_timezone'])) {
                $source=new \DateTimeZone('UTC');
            } elseif (in_array($data['event_timezone'],['UTC','Asia/Kolkata'],true)) {
                $source=new \DateTimeZone($data['event_timezone']);
            }
        }
        try {
            return (new \DateTimeImmutable((string)$log->created_at,$source))->setTimezone($zone)->format('d M Y h:i:s A');
        } catch (\Exception $e) {
            return (string)$log->created_at;
        }
    }
    private function customerMap(array $logs): array
    {
        $ids=[];
        foreach ($logs as $log) {
            if (!in_array(strtolower(trim((string)$log->module_name)),['customer service charge','login user panel'],true)) continue;
            foreach ([$log->old_data,$log->new_data] as $value) {
                $data=json_decode((string)$value,true);
                if (empty($data['customer_id'])) continue;
                $customers=is_array($data['customer_id'])?$data['customer_id']:explode(',',(string)$data['customer_id']);
                foreach ($customers as $id) {
                    if (is_scalar($id) && ctype_digit(trim((string)$id)) && (int)$id>0) $ids[(int)$id]=(int)$id;
                }
            }
        }
        $map=[];
        if ($ids) {
            $customers=Database::connect()->table('registration')->select('id,code,username,first,last')->whereIn('id',array_values($ids))->get()->getResult();
            foreach ($customers as $customer) {
                $name=trim($customer->first.' '.$customer->last) ?: trim((string)$customer->username);
                $label=trim((string)$customer->code);
                if ($name !== '') $label.=($label !== ''?' - ':'').$name;
                $map[(int)$customer->id]=$label ?: (string)$customer->id;
            }
        }
        return $map;
    }

    public function get_user_name()
    {
        $id=$this->request->getGet('user_id') ?? $this->masterPost('user_id');
        $user=is_scalar($id) && ctype_digit((string)$id) && (int)$id>0
            ? $this->supportmodel->find_col('users','userName',(int)$id) : null;
        return $this->response->setHeader('Cache-Control','no-store, private')->setJSON([
            'status'=>$user !== null,'user_name'=>$user->userName ?? '',
        ]);
    }
}