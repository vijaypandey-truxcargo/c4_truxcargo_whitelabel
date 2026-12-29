<?php

namespace App\Controllers\Admin;

use Config\Database;
use RuntimeException;
use Throwable;

class B2BPartner extends MasterController
{
    protected function hasMasterPermission(): bool
    {
        $permissions = session()->get('admin_permission') ?? [];
        $method = service('router')->methodName();
        if (!in_array('View Partner',$permissions,true)) {
            return false;
        }
        return $method === 'index' || in_array('Add Partner',$permissions,true)
            || in_array('Add Additional Section',$permissions,true);
    }

    public function index($count=0)
    {
        $offset = max(0,(int)$count);
        $this->masterPagination([
            'base_url'=>site_url('admin/partnerb2b/index'),
            'total_rows'=>$this->supportmodel->getRows('b2b-partner'),
            'per_page'=>10,'uri_segment'=>4,
        ]);
        $this->masterView('admin/header',['page_title'=>'B2B Partner']);
        $this->masterView('admin/view_partnerb2b',[
            'count'=>$offset,
            'links'=>$this->masterLinks(),
            'code'=>$this->supportmodel->show_limit('b2b-partner',10,$offset,'ASC'),
        ]);
        return $this->masterView('admin/footer');
    }

    public function add()
    {
        $this->masterView('admin/header',['page_title'=>'Add B2B Partner']);
        $this->masterView('admin/add_partnerb2b');
        return $this->masterView('admin/footer');
    }

    public function edit($id)
    {
        $data = $this->supportmodel->find('b2b-partner',(int)$id);
        if (!$data) {
            return $this->response->setStatusCode(404)->setBody('Partner not found.');
        }
        $this->masterView('admin/header',['page_title'=>'Edit B2B Partner']);
        $this->masterView('admin/edit_partnerb2b',['data'=>$data]);
        return $this->masterView('admin/footer');
    }

    public function insert()
    {
        return $this->savePartner();
    }

    public function update($id)
    {
        return $this->savePartner((int)$id);
    }

    private function savePartner(?int $id=null)
    {
        $post = $this->masterFields(['title','username','password','apikey','overall','jwt']);
        $failurePath = $id === null ? 'admin/partnerb2b/add' : 'admin/partnerb2b/edit/'.$id;
        foreach (['title','username','password','apikey','overall'] as $field) {
            if (!is_string($post[$field] ?? null) || trim($post[$field]) === '') {
                session()->setFlashdata(['error'=>'Please complete all required fields.','error_class'=>'alert-danger']);
                return $this->masterRedirect($failurePath);
            }
        }
        if (isset($post['jwt']) && !is_string($post['jwt'])) {
            session()->setFlashdata(['error'=>'Invalid JWT token.','error_class'=>'alert-danger']);
            return $this->masterRedirect($failurePath);
        }
        $db = Database::connect();
        $db->transBegin();
        try {
            if ($id === null) {
                if (!$this->supportmodel->insert('b2b-partner',$post)) {
                    throw new RuntimeException('Insert failed.');
                }
            } else {
                $old = $db->query('SELECT * FROM `b2b-partner` WHERE id = ? FOR UPDATE',[$id])->getRow();
                if (!$old || !$this->supportmodel->update('b2b-partner',$post,$id)) {
                    throw new RuntimeException('Update failed.');
                }
                if (!$this->activitylogger->log('B2B Partner','UPDATE',$id,$this->auditData($old),$this->auditData($post))) {
                    throw new RuntimeException('Activity log failed.');
                }
            }
            if (!$db->transStatus() || !$db->transCommit()) {
                throw new RuntimeException('Save failed.');
            }
        } catch (Throwable $exception) {
            $db->transRollback();
            $db->resetTransStatus();
            session()->setFlashdata(['error'=>'Failed to save partner.','error_class'=>'alert-danger']);
            return $this->masterRedirect($failurePath);
        }
        session()->setFlashdata(['error'=>$id === null ? 'Successfully Added.' : 'Successfully Updated.','error_class'=>'alert-success']);
        return $this->masterRedirect('admin/partnerb2b/');
    }

    public function delete()
    {
        $id = (int)$this->masterPost('id');
        $db = Database::connect();
        $db->transBegin();
        try {
            $old = $db->query('SELECT * FROM `b2b-partner` WHERE id = ? FOR UPDATE',[$id])->getRow();
            if (!$old || !$this->supportmodel->delete('b2b-partner',$id)
                || !$this->activitylogger->log('B2B Partner','DELETE',$id,$this->auditData($old),null)
                || !$db->transStatus() || !$db->transCommit()) {
                throw new RuntimeException('Delete failed.');
            }
            session()->setFlashdata(['error'=>'Successfully Deleted.','error_class'=>'alert-success']);
        } catch (Throwable $exception) {
            $db->transRollback();
            $db->resetTransStatus();
            session()->setFlashdata(['error'=>'Failed to delete partner.','error_class'=>'alert-danger']);
        }
        return $this->masterRedirect('admin/partnerb2b/');
    }

    private function auditData($data): array
    {
        $data = (array)$data;
        // Credentials stay in the partner record and are omitted from the audit history.
        unset($data['jwt'],$data['password'],$data['apikey']);
        return $data;
    }
}