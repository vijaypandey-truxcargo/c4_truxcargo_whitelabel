<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SupportModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\Exceptions\HTTPException;
use Config\Database;

class Users extends BaseController
{
    protected $helpers = ['url', 'form'];
    protected $db;
    protected $supportModel;

    public function __construct()
    {
        $this->db = Database::connect();
        $this->supportModel = new SupportModel();
    }

    public function index($count = 0)
    {
        if (! $this->can('View Admin User')) {
            return $this->denied();
        }

        $session = session();
        if ($count === 'all') {
            $session->remove('admin_user_filters');
            return redirect()->to(site_url('admin/users'));
        }

        if ($this->request->getMethod() === 'POST') {
            $filters = [];
            foreach (['role', 'hub', 'email', 'username', 'mobile'] as $field) {
                $value = $this->request->getPost($field);
                $filters[$field] = is_string($value) ? trim($value) : '';
            }
            $session->set('admin_user_filters', $filters);
            return redirect()->to(site_url('admin/users'))->withCookies();
        }

        $filters = $session->get('admin_user_filters') ?? [];
        $builder = $this->db->table('users')->select('id,userName,userEmail,userPhone,role,status');
        if (! empty($filters['role']) && ctype_digit($filters['role'])) {
            $builder->where('role', (int) $filters['role']);
        }
        if (! empty($filters['hub']) && ctype_digit($filters['hub'])) {
            $hub = $filters['hub'];
            $builder->groupStart()->where('user_assigned_hub', $hub)
                ->orLike('user_assigned_hub', $hub . ',', 'after')
                ->orLike('user_assigned_hub', ',' . $hub, 'before')
                ->orLike('user_assigned_hub', ',' . $hub . ',')->groupEnd();
        }
        foreach (['email' => 'userEmail', 'username' => 'userName', 'mobile' => 'userPhone'] as $filter => $column) {
            if (($filters[$filter] ?? '') !== '') {
                $builder->like($column, $filters[$filter]);
            }
        }

        $perPage = 10;
        $total = $builder->countAllResults(false);
        $requestedPage = $this->request->getGet('page');
        $page = is_string($requestedPage) && ctype_digit($requestedPage)
            ? max(1, (int) $requestedPage) : (int) floor((int) $count / $perPage) + 1;
        $page = min($page, max(1, (int) ceil($total / $perPage)));
        $offset = ($page - 1) * $perPage;
        $roles = $this->supportModel->show('role', 'ASC');
        $roleNames = array_column($roles, 'name', 'id');
        $rows = $builder->orderBy('id', 'DESC')->get($perPage, $offset)->getResult();

        return $this->page('Users', 'admin/user/list_user', [
            'data' => [
                'code' => $rows,
                'selected_role' => $filters['role'] ?? '',
                'selected_hub' => $filters['hub'] ?? '',
                'selected_email' => $filters['email'] ?? '',
                'selected_name' => $filters['username'] ?? '',
                'selected_mobile' => $filters['mobile'] ?? '',
                'links' => service('pager')->makeLinks($page, $perPage, $total),
            ],
            'count' => $offset,
            'roles' => $roleNames,
            'all_role' => $roles,
            'hub_list' => $this->supportModel->show('hub'),
            'manageableRoles' => array_column($this->assignableRoles(), 'id'),
        ]);
    }

    public function add()
    {
        if (! $this->can('Add Admin User')) {
            return $this->denied();
        }

        return $this->page('Add Admin User', 'admin/user/add_user', $this->formOptions());
    }

    public function insert()
    {
        if (! $this->can('Add Admin User')) {
            return $this->denied();
        }

        return $this->saveUser();
    }

    public function edit_user($id)
    {
        if (! $this->can('Edit Admin User')) {
            return $this->denied();
        }
        $user = $this->findUser($id);
        if (! $this->canManage($user)) {
            return $this->denied();
        }

        return $this->page('Edit Admin User', 'admin/user/edit_user', $this->formOptions($user) + ['data' => $user]);
    }

    public function update_user($id)
    {
        if (! $this->can('Edit Admin User')) {
            return $this->denied();
        }
        $user = $this->findUser($id);
        if (! $this->canManage($user)) {
            return $this->denied();
        }

        return $this->saveUser($user);
    }

    public function delete()
    {
        if (! $this->can('Delete Admin User')) {
            return $this->denied();
        }
        $id = $this->request->getPost('id');
        if (! is_string($id) || ! ctype_digit($id)) {
            throw PageNotFoundException::forPageNotFound();
        }
        $user = $this->findUser($id);
        if (! $this->canManage($user) || (int) $id === (int) session()->get('admin_login_id')) {
            return $this->denied();
        }

        $this->db->transStart();
        $this->supportModel->delete('users', $id);
        $this->audit('DELETE', (int) $id, (array) $user, null);
        $saved = $this->db->transComplete();

        return $this->feedback('admin/users', $saved ? 'Successfully Deleted.' : 'Failed To Delete.', $saved);
    }

    public function user_export()
    {
        if (! $this->can('View Admin User')) {
            return $this->denied();
        }

        $rows = $this->db->table('users u')
            ->select('u.userName,u.userEmail,u.userPhone,r.name AS roleName,u.dob,u.joining_date,u.date,u.status')
            ->join('role r', 'r.id = u.role', 'left')->orderBy('u.id', 'DESC')->get()->getResult();
        $output = fopen('php://temp', 'w+');
        fputcsv($output, ['#','User Name','Email','Phone','Role','Date of Birth','Joining Date','Created At','Status']);
        foreach ($rows as $index => $row) {
            $values = [$index + 1, $row->userName, $row->userEmail, $row->userPhone, $row->roleName ?? 'N/A',
                $row->dob, $row->joining_date, $row->date, $row->status == 1 ? 'Active' : 'Inactive'];
            $values = array_map(static function ($value) {
                $value = (string) $value;
                return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
            }, $values);
            fputcsv($output, $values);
        }
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $this->response->setHeader('Cache-Control', 'no-store')
            ->setContentType('text/csv')->setHeader('Content-Disposition', 'attachment; filename="UserList_' . date('Ymd_His') . '.csv"')
            ->setBody($csv);
    }

    private function saveUser(?object $existing = null)
    {
        $path = $existing ? 'admin/users/edit_user/' . $existing->id : 'admin/users/add';
        $fields = ['userName','userEmail','userPhone','userRole','birthDate','joinDate','kycType','kycNo','password','confirmPassword','status'];
        $post = $this->request->getPost($fields);
        foreach ($post as $value) {
            if ($value !== null && ! is_string($value)) {
                return $this->feedback($path, 'Invalid user details.');
            }
        }
        $name = trim($post['userName'] ?? '');
        $email = trim($post['userEmail'] ?? '');
        $phone = trim($post['userPhone'] ?? '');
        $role = $post['userRole'] ?? '';
        $password = $post['password'] ?? '';
        $status = $post['status'] ?? '1';

        if ($name === '' || mb_strlen($name) > 20 || strlen($email) > 32 || ! filter_var($email, FILTER_VALIDATE_EMAIL)
            || ! preg_match('/^[0-9]{10}$/D', $phone) || ! ctype_digit($role)
            || ! in_array($status, ['0', '1'], true)) {
            return $this->feedback($path, 'Enter valid name, email, 10-digit mobile number, role and status.');
        }
        if (! in_array((int) $role, array_map('intval', array_column($this->assignableRoles($existing), 'id')), true)) {
            return $this->feedback($path, 'The selected role is not available.');
        }
        if ($existing && (int) $existing->id === (int) session()->get('admin_login_id')
            && ($status !== '1' || (int) $role !== (int) $existing->role)) {
            return $this->feedback($path, 'Your own role and active status cannot be changed here.');
        }
        if (! $existing && ($password === '' || $password !== ($post['confirmPassword'] ?? ''))) {
            return $this->feedback($path, 'Passwords do not match.');
        }
        if (strlen($password) > 25 || ($existing && (int) $existing->id === 30 && $password !== '')) {
            return $this->feedback($path, 'Invalid password.');
        }
        if ((! $existing || $existing->userEmail !== $email) && $this->duplicate('userEmail', $email, $existing)) {
            return $this->feedback($path, 'Email already exists!');
        }
        if ((! $existing || $existing->userName !== $name) && $this->duplicate('userName', $name, $existing)) {
            return $this->feedback($path, 'User name already exists!');
        }

        $hubs = $this->request->getPost('userHubs');
        $departments = $this->request->getPost($existing ? 'default_user_hub' : 'user_assign_hub') ?? [];
        $activeHubs = array_map('strval', array_column($this->supportModel->show_condition('hub', 'ASC', ['status' => 1]), 'id'));
        if ($existing) {
            $activeHubs = array_unique(array_merge($activeHubs, explode(',', (string) $existing->user_assigned_hub)));
        }
        if (! is_array($hubs) || $hubs === [] || array_filter($hubs, 'is_string') !== $hubs
            || array_diff($hubs, $activeHubs) || ! is_array($departments) || array_filter($departments, 'is_string') !== $departments) {
            return $this->feedback($path, 'Please select valid hubs and departments.');
        }
        $departmentNames = ['BILLING', 'CUSTOMER SERVICE', 'OPERATIONS'];
        if (in_array('all', $departments, true)) {
            $departments = $departmentNames;
        }
        if (array_diff($departments, $departmentNames) || strlen(implode(',', array_unique($hubs))) > 50) {
            return $this->feedback($path, 'The selected hubs or departments are invalid.');
        }

        $kyc = $post['kycType'] ?? '';
        $kycId = null;
        if ($kyc !== '' && $kyc !== 'all' && $kyc !== '0') {
            if (! ctype_digit($kyc) || ! $this->supportModel->find('kyc_type', (int) $kyc)) {
                return $this->feedback($path, 'Select a valid KYC type.');
            }
            $kycId = (int) $kyc;
        }
        if (mb_strlen($post['kycNo'] ?? '') > 100) {
            return $this->feedback($path, 'KYC number is too long.');
        }
        foreach (['birthDate', 'joinDate'] as $field) {
            $date = $post[$field] ?? '';
            if ($date !== '' && (! preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date) || ! checkdate((int) substr($date, 5, 2), (int) substr($date, 8, 2), (int) substr($date, 0, 4)))) {
                return $this->feedback($path, 'Enter a valid birth or joining date.');
            }
        }

        $data = [
            'userName' => $name, 'userEmail' => $email, 'userPhone' => $phone, 'role' => (int) $role,
            'dob' => $post['birthDate'] ?? '', 'joining_date' => $post['joinDate'] ?? '',
            'default_user_hub' => implode(',', array_unique($departments)),
            'user_assigned_hub' => implode(',', array_unique($hubs)),
            'kyc_type' => $kycId, 'kyc_no' => $post['kycNo'] ?? '', 'status' => (int) $status,
        ];
        if (! $existing) {
            $data += ['date' => date('Y-m-d H:i:s'), 'profile_photo' => '', 'kyc_document' => ''];
        }
        if ($password !== '') {
            $data['password'] = $password;
            $data['confirm_passowrd'] = $password;
        }
        if ($existing && ($status === '0' || $password !== '' || (int) $role !== (int) $existing->role || $name !== $existing->userName)) {
            $data['is_login'] = 0;
            $data['login_token'] = '';
        }

        $uploads = [];
        $saved = false;
        $transactionStarted = false;
        try {
            foreach ([
                'profilePhoto' => ['profile_photo', 'uploads/users/profile_photo/', ['image/jpeg'=>'jpg','image/png'=>'png']],
                'kycDoc' => ['kyc_document', 'uploads/users/kyc/', ['image/jpeg'=>'jpg','image/png'=>'png','application/pdf'=>'pdf']],
            ] as $field => [$column, $directory, $types]) {
                $file = $this->request->getFile($field);
                if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                if (! $file->isValid() || $file->getSize() > 5000 * 1024 || ! isset($types[$file->getMimeType()])) {
                    return $this->feedback($path, 'Invalid profile or KYC file. Maximum size is 5 MB.');
                }
                $file->move(FCPATH . $directory, bin2hex(random_bytes(16)) . '.' . $types[$file->getMimeType()]);
                $data[$column] = $file->getName();
                $uploads[] = FCPATH . $directory . $file->getName();
            }

            $this->db->transStart();
            $transactionStarted = true;
            if ($existing) {
                $id = (int) $existing->id;
                $this->supportModel->update('users', $data, $id);
                if ($name !== $existing->userName) {
                    $this->db->table('control')->where('type', $existing->userName)->update(['type' => $name]);
                }
                $this->audit('UPDATE', $id, (array) $existing, $data);
            } else {
                $id = $this->supportModel->insert('users', $data);
                $this->audit('INSERT', (int) $id, null, $data);
            }
            $saved = $this->db->transComplete();
            $transactionStarted = false;
        } catch (HTTPException | DatabaseException) {
            if ($transactionStarted) {
                $this->db->transRollback();
            }
            log_message('error', 'Admin user save failed.');
        } finally {
            if (! $saved) {
                foreach ($uploads as $file) {
                    if (is_file($file)) {
                        unlink($file);
                    }
                }
            }
        }

        return $this->feedback($saved && $this->can('View Admin User') ? 'admin/users' : $path,
            $saved ? ($existing ? 'Successfully Updated.' : 'Successfully Added.') : 'User could not be saved.', $saved);
    }

    private function duplicate(string $field, string $value, ?object $existing): bool
    {
        $builder = $this->db->table('users')->where($field, $value);
        if ($existing) {
            $builder->where('id !=', $existing->id);
        }
        return $builder->countAllResults() > 0;
    }

    private function formOptions(?object $existing = null): array
    {
        $hubs = $this->supportModel->show_condition('hub', 'DESC', ['status' => 1]);
        $kyc = $this->supportModel->show_condition('kyc_type', 'DESC', ['status' => 1]);
        if ($existing) {
            foreach (explode(',', (string) $existing->user_assigned_hub) as $hubId) {
                if (ctype_digit($hubId) && ! in_array((int) $hubId, array_map('intval', array_column($hubs, 'id')), true)) {
                    $hub = $this->supportModel->find('hub', (int) $hubId);
                    if ($hub) {
                        $hubs[] = $hub;
                    }
                }
            }
            if ($existing->kyc_type && ! in_array((int) $existing->kyc_type, array_map('intval', array_column($kyc, 'id')), true)) {
                $type = $this->supportModel->find('kyc_type', $existing->kyc_type);
                if ($type) {
                    $kyc[] = $type;
                }
            }
        }
        return ['role' => $this->assignableRoles($existing), 'hubs' => $hubs, 'kyc' => $kyc];
    }

    private function assignableRoles(?object $existing = null): array
    {
        $roleId = (int) (session()->get('admin_user')->role ?? 0);
        $conditions = ['status' => 1];
        if ($roleId !== 1) {
            $conditions['parent_id'] = $roleId;
        }
        $roles = $this->supportModel->show_condition('role', 'ASC', $conditions);
        if ($existing && ! in_array((int) $existing->role, array_map('intval', array_column($roles, 'id')), true)) {
            $role = $this->supportModel->find('role', $existing->role);
            if ($role) {
                $roles[] = $role;
            }
        }
        return $roles;
    }

    private function canManage(object $user): bool
    {
        $role = (int) (session()->get('admin_user')->role ?? 0);
        return $role === 1 || in_array((int) $user->role, array_map('intval', array_column($this->assignableRoles(), 'id')), true);
    }

    private function findUser($id): object
    {
        $user = $this->supportModel->find('users', $id);
        if (! $user) {
            throw PageNotFoundException::forPageNotFound('Admin user not found.');
        }
        return $user;
    }

    private function can(string $permission): bool
    {
        $permissions = session()->get('admin_permission') ?? [];
        return in_array($permission, $permissions, true) || in_array('Add Access Control', $permissions, true);
    }

    private function denied()
    {
        return $this->response->setStatusCode(403)->setBody('Admin user access denied.');
    }

    private function feedback(string $path, string $message, bool $success = false)
    {
        return redirect()->to(site_url($path))->withCookies()->with('user_message', $message)
            ->with('user_message_success', $success);
    }

    private function audit(string $action, int $id, ?array $old, ?array $new): void
    {
        $sensitive = array_flip(['password', 'confirm_passowrd', 'login_token']);
        $old = $old === null ? null : array_diff_key($old, $sensitive);
        $new = $new === null ? null : array_diff_key($new, $sensitive);
        $this->db->table('activity_logs')->insert([
            'user_id' => session()->get('admin_login_id'),
            'user_name' => session()->get('admin_user')->userName,
            'module_name' => 'Users',
            'old_table_id' => $id,
            'action_type' => $action,
            'old_data' => $old === null ? null : json_encode($old),
            'new_data' => $new === null ? null : json_encode($new),
            'ip_address' => $this->request->getIPAddress(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    private function page(string $title, string $template, array $data)
    {
        $data += [
            'canAdd' => $this->can('Add Admin User'), 'canView' => $this->can('View Admin User'),
            'canEdit' => $this->can('Edit Admin User'), 'canDelete' => $this->can('Delete Admin User'),
            'adminRole' => (int) (session()->get('admin_user')->role ?? 0),
            'adminId' => (int) session()->get('admin_login_id'),
        ];

        return $this->response->setHeader('Cache-Control', 'no-store, private, max-age=0')
            ->setBody(view('admin/admin_layout', [
                'page_title' => $title,
                'admin_user' => session()->get('admin_user'),
                'permission' => session()->get('admin_permission') ?? [],
                'wconfig' => $this->supportModel->find('config', 1),
                'content' => view($template, $data),
            ]));
    }
}
