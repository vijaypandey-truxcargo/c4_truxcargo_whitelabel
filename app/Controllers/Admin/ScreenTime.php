<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\Database;
use Throwable;

class ScreenTime extends BaseController
{
    public static function requestToken(string $adminToken): string
    {
        return hash_hmac('sha256','admin-screen-time',$adminToken);
    }

    private function authorized(): bool
    {
        $adminToken=session()->get('admin_login_token');
        $received=$this->request->getPost('screen_token');
        return is_string($adminToken) && $adminToken !== '' && is_string($received)
            && hash_equals(self::requestToken($adminToken),$received)
            && (int)session()->get('admin_login_id')>0 && (int)session()->get('admin_login_activity_id')>0;
    }

    public function heartbeat()
    {
        return $this->record(false);
    }

    public function close_screen()
    {
        return $this->record(true);
    }

    private function record(bool $close)
    {
        if (!$this->authorized()) {
            return $this->response->setStatusCode(403)->setJSON(['status'=>false]);
        }
        $db=Database::connect();
        $userId=(int)session()->get('admin_login_id');
        $activityId=(int)session()->get('admin_login_activity_id');
        $screenId=(int)$this->request->getPost('screen_id');
        $now=date('Y-m-d H:i:s');
        if ($screenId<1) {
            if ($close) return $this->response->setJSON(['status'=>true]);
            $data=[];
            foreach (['module_name'=>100,'page_title'=>255,'page_url'=>1000] as $field=>$limit) {
                $value=$this->request->getPost($field);
                if (!is_string($value)) return $this->response->setStatusCode(400)->setJSON(['status'=>false]);
                $data[$field]=mb_substr(trim($value),0,$limit);
            }
            if ($data['module_name']==='') $data['module_name']='Other';
            $data['page_url']=explode('?',$data['page_url'],2)[0];
            $saved=$db->table('user_screen_time')->insert($data+[
                'user_id'=>$userId,'login_activity_id'=>$activityId,
                'start_time'=>$now,'last_active_time'=>$now,'duration_seconds'=>0,'status'=>'ACTIVE',
            ]);
            return $this->response->setJSON(['status'=>(bool)$saved,'screen_id'=>$saved?$db->insertID():0]);
        }
        $db->transBegin();
        try {
            $screen=$db->query("SELECT id,last_active_time,duration_seconds FROM user_screen_time WHERE id=? AND user_id=? AND login_activity_id=? AND status='ACTIVE' FOR UPDATE",[$screenId,$userId,$activityId])->getRow();
            if (!$screen) {
                $db->transRollback();
                return $this->response->setJSON(['status'=>$close,'screen_id'=>0]);
            }
            $previous=strtotime((string)$screen->last_active_time);
            $elapsed=$previous===false?0:max(0,time()-$previous);
            $data=['last_active_time'=>$now,'duration_seconds'=>(int)$screen->duration_seconds+min($elapsed,10)];
            if ($close) {
                $data['end_time']=$now;
                $data['status']='CLOSED';
            }
            $saved=$db->table('user_screen_time')->where('id',$screenId)->update($data);
            if (!$saved || !$db->transStatus() || !$db->transCommit()) {
                throw new \RuntimeException('Screen time update failed.');
            }
            return $this->response->setJSON(['status'=>true,'screen_id'=>$screenId]);
        } catch (Throwable $e) {
            $db->transRollback();
            $db->resetTransStatus();
            log_message('error','Screen time update failed.');
            return $this->response->setStatusCode(500)->setJSON(['status'=>false]);
        }
    }
}