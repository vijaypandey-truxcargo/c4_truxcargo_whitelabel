<?php

namespace App\Controllers\Admin;

use Config\Database;
use RuntimeException;
use Throwable;

class AccessPermission extends MasterController
{
    private const PERMISSIONS = [
        'Access Permission',
        'Active Customer',
        'Activity Log',
        'Add Access Control',
        'Add Additional Section',
        'Add Admin User',
        'Add Billing',
        'Add Charge',
        'Add Company',
        'Add Customer',
        'Add Customer Service',
        'Add Exception Master',
        'Add Hierarchy',
        'Add Hub',
        'Add KYC',
        'Add LR Number',
        'Add Matrix',
        'Add Mode',
        'Add Order',
        'Add Partner',
        'Add Payment Code',
        'Add Pickup',
        'Add Pincode',
        'Add Rate Modifier',
        'Add Remittance',
        'Add Role',
        'Add Service',
        'Add State',
        'Add Support',
        'Add Vendor',
        'Add Wallet',
        'Add Warehouse',
        'Add Weight',
        'All Users',
        'B2B Activity',
        'B2B MIS',
        'B2B Order',
        'B2B Pickup',
        'B2C MIS',
        'B2C Order',
        'B2C Pickup',
        'Bank',
        'config',
        'Delete Admin User',
        'Delete Charge',
        'Delete Company',
        'Delete Customer',
        'Delete Customer Service',
        'Delete Exception Master',
        'Delete Hub',
        'Delete KYC',
        'Delete Mode',
        'Delete Rate Modifier',
        'Delete Role',
        'Delete Service',
        'Delete State',
        'Delete Vendor',
        'Edit Admin User',
        'Edit Charge',
        'Edit Company',
        'Edit Customer',
        'Edit Customer Service',
        'Edit Exception Master',
        'Edit Hub',
        'Edit KYC',
        'Edit Mode',
        'Edit Rate Modifier',
        'Edit Role',
        'Edit Service',
        'Edit State',
        'Edit Vendor',
        'Export Admin User',
        'Export Charge',
        'Export Company',
        'Export Customer Service',
        'Export Exception Master',
        'Export Hub',
        'Export KYC',
        'Export Mode',
        'Export Rate Modifier',
        'Export Role',
        'Export Service',
        'Export State',
        'Export Vendor',
        'Import Admin User',
        'Import Charge',
        'Import Company',
        'Import Customer',
        'Import Customer Service',
        'Import Exception Master',
        'Import Hub',
        'Import KYC',
        'Import Mode',
        'Import Rate Modifier',
        'Import Role',
        'Import Service',
        'Import State',
        'Import Vendor',
        'Login User Panel',
        'Non Listed LRs',
        'Payment Mode',
        'Plan Subscription',
        'Profit & Loss',
        'Sales Head',
        'Sales Mapping',
        'Sales Report',
        'Screen Time Report',
        'Tech',
        'Terms & Policy',
        'Top Users',
        'Training',
        'Update Training',
        'User Login Activity',
        'View Access Control',
        'View Additional Section',
        'View Admin User',
        'View Billing',
        'View Charge',
        'View Company',
        'View Customer',
        'View Customer Service',
        'View Exception Master',
        'View Hierarchy',
        'View Hub',
        'View KYC',
        'View LR Number',
        'View Matrix',
        'View Mode',
        'View Partner',
        'View Payment Code',
        'View Pincode',
        'View Rate Modifier',
        'View Remittance',
        'View Role',
        'View Screen & Login',
        'View Service',
        'View State',
        'View Support',
        'View Vendor',
        'View Wallet',
        'View Warehouse',
        'View Weight',
        'Wallet Info',
        'Weight Correction',
    ];

    protected function hasMasterPermission(): bool
    {
        $permissions = session()->get('admin_permission') ?? [];
        if (!in_array('View Access Control',$permissions,true) || !in_array('Access Permission',$permissions,true)) {
            return false;
        }
        return in_array(service('router')->methodName(),['index','ajax_search'],true)
            || in_array('Add Access Control',$permissions,true);
    }

    private function records(string $username, string $role)
    {
        $builder = Database::connect()->table('control')
            ->join('users','control.type = users.userName','left')
            ->join('role','users.role = role.id','left');
        if ($username !== '') {
            $builder->like('control.type',$username);
        }
        if ($role !== '' && $role !== 'All') {
            $builder->where('users.role',(int)$role);
        }
        return $builder;
    }

    private function listData(int $offset): array
    {
        $username = $this->request->getGet('username');
        $role = $this->request->getGet('role');
        $username = is_string($username) ? trim($username) : '';
        $role = is_string($role) ? trim($role) : '';
        $builder = $this->records($username,$role);
        $total = $builder->countAllResults(false);
        $this->masterPagination([
            'base_url'=>site_url('admin/control/index'),
            'total_rows'=>$total,'per_page'=>10,'uri_segment'=>4,
            'query'=>array_filter(['username'=>$username,'role'=>$role],static fn($value)=>$value !== ''),
        ]);
        return [
            'code'=>$builder->select('control.id,control.type,control.permission,users.userName,users.role,role.name AS role_name')
                ->orderBy('control.id','ASC')->limit(10,$offset)->get()->getResult(),
            'count'=>$offset,
            'links'=>$this->masterLinks(),
            'selected_username'=>$username,
            'selected_role'=>$role,
            'total_rows'=>$total,
        ];
    }

    public function index($count=0)
    {
        $data=$this->listData(max(0,(int)$count));
        $data['roles']=$this->supportmodel->select_rows('role','id,name','ASC');
        $this->masterView('admin/header',['page_title'=>'Access Control']);
        $this->masterView('admin/view_control',$data);
        return $this->masterView('admin/footer');
    }

    public function ajax_search()
    {
        $data=$this->listData(0);
        return $this->response->setHeader('Cache-Control','no-store, private')->setJSON([
            'rows'=>$this->masterView('admin/control_rows',$data,true),
            'links'=>$data['links'],'total_rows'=>$data['total_rows'],
        ]);
    }

    public function add()
    {
        $this->masterView('admin/header',['page_title'=>'Add Access Control']);
        $this->masterView('admin/add_control',[
            'user'=>$this->supportmodel->select_rows('users','id,userName','ASC'),
        ]);
        return $this->masterView('admin/footer');
    }

    public function edit($id)
    {
        $record=$this->supportmodel->find('control',(int)$id);
        if (!$record) {
            return $this->response->setStatusCode(404)->setBody('Access permission record not found.');
        }
        $this->masterView('admin/header',['page_title'=>'Edit Access Control']);
        $this->masterView('admin/edit_control',[
            'data'=>$record,
            'user'=>$this->supportmodel->select_rows('users','userName','ASC'),
            'legacy_permissions'=>array_values(array_diff($this->storedPermissions($record),self::PERMISSIONS)),
        ]);
        return $this->masterView('admin/footer');
    }

    private function storedPermissions($record): array
    {
        $permissions=explode(',',(string)($record->permission ?? ''));
        return array_values(array_unique(array_filter(array_map('trim',$permissions),'strlen')));
    }

    private function submittedPermissions(array $existing=[]): ?string
    {
        $values=$this->masterPost('permission');
        if (!is_array($values) || !$values) {
            return null;
        }
        $allowed=array_merge(self::PERMISSIONS,$existing);
        foreach ($values as $value) {
            if (!is_string($value) || !in_array($value,$allowed,true)) {
                return null;
            }
        }
        return implode(',',array_unique($values));
    }

    public function insert()
    {
        return $this->saveRecord();
    }

    public function update($id)
    {
        return $this->saveRecord((int)$id);
    }

    private function saveRecord(?int $id=null)
    {
        $db=Database::connect();
        $failurePath=$id === null ? 'admin/control/add' : 'admin/control/edit/'.$id;
        $db->transBegin();
        try {
            $old=$id === null ? null : $db->query('SELECT * FROM control WHERE id = ? FOR UPDATE',[$id])->getRow();
            if ($id !== null && !$old) {
                throw new RuntimeException('Access permission record not found.');
            }
            $type=$id === null ? $this->masterPost('type') : $old->type;
            if (!is_string($type) || trim($type)==='') {
                throw new RuntimeException('Select an admin user.');
            }
            $user=$db->query('SELECT userName FROM users WHERE userName = ? FOR UPDATE',[$type])->getRow();
            if (!$user) {
                throw new RuntimeException('Admin user not found.');
            }
            if ($id === null && $db->table('control')->where('type',$user->userName)->countAllResults()) {
                throw new RuntimeException('Already Added.');
            }
            $permissions=$this->submittedPermissions($old ? $this->storedPermissions($old) : []);
            if ($permissions === null) {
                throw new RuntimeException('Please select at least one valid permission.');
            }
            $post=['type'=>$user->userName,'permission'=>$permissions];
            $saved=$id === null ? $this->supportmodel->insert('control',$post) : $this->supportmodel->update('control',$post,$id);
            if (!$saved || !$this->activitylogger->log('Access Control',$id === null ? 'INSERT' : 'UPDATE',$id ?? $saved,$old,$post)
                || !$db->transStatus() || !$db->transCommit()) {
                throw new RuntimeException('Could not save access permissions.');
            }
        } catch (Throwable $e) {
            $db->transRollback();
            $db->resetTransStatus();
            session()->setFlashdata(['error'=>$e instanceof RuntimeException ? $e->getMessage() : 'Could not save access permissions.','error_class'=>'alert-danger']);
            return $this->masterRedirect($failurePath);
        }
        session()->setFlashdata(['error'=>$id === null ? 'Successfully Added.' : 'Successfully Updated.','error_class'=>'alert-success']);
        return $this->masterRedirect('admin/control/');
    }

    public function delete()
    {
        $id=(int)$this->masterPost('id');
        $db=Database::connect();
        $db->transBegin();
        try {
            $old=$db->query('SELECT * FROM control WHERE id = ? FOR UPDATE',[$id])->getRow();
            if (!$old || !$this->supportmodel->delete('control',$id)
                || !$this->activitylogger->log('Access Control','DELETE',$id,$old,null)
                || !$db->transStatus() || !$db->transCommit()) {
                throw new RuntimeException('Could not delete access permissions.');
            }
            session()->setFlashdata(['error'=>'Successfully Deleted.','error_class'=>'alert-success']);
        } catch (Throwable $e) {
            $db->transRollback();
            $db->resetTransStatus();
            session()->setFlashdata(['error'=>'Could not delete access permissions.','error_class'=>'alert-danger']);
        }
        return $this->masterRedirect('admin/control/');
    }
}