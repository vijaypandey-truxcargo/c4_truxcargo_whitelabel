<?php

namespace App\Filters;

use App\Models\LoginModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class AdminAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $id = $session->get('admin_login_id');
        $token = $session->get('admin_login_token');
        if (! $id || ! $session->get('admin_user') || ! is_string($token) || $token === '') {
            $this->clearAdminSession();
            return redirect()->to(site_url('admin/login'))
                ->with('error', 'Please login to continue.');
        }

        $db = Database::connect();
        $user = $db->table('users')->select('userName, role, status, login_token, is_login, last_activity')
            ->where('id', $id)->get()->getRow();

        if (! $user || (int) $user->status !== 1 || (int) $user->is_login !== 1 || ! hash_equals((string) $user->login_token, $token)) {
            $this->clearAdminSession();
            return redirect()->to(site_url('admin/login'))
                ->with('error', 'Your admin session has ended. Please login again.');
        }

        $lastActivity = strtotime($user->last_activity ?? '');
        if ($lastActivity === false || time() - $lastActivity >= 60) {
            $db->table('users')->where(['id' => $id, 'login_token' => $token, 'is_login' => 1])
                ->update(['last_activity' => date('Y-m-d H:i:s')]);
        }
        $profile = $session->get('admin_user');
        $profile->userName = $user->userName;
        $profile->role = $user->role;
        $profile->status = $user->status;
        $session->set([
            'admin_user' => $profile,
            'admin_permission' => (new LoginModel())->permission($user->userName),
        ]);

        return null;
    }

    private function clearAdminSession(): void
    {
        if (session()->get('login_as_admin')) {
            session()->remove(['login_id','customer_id','customer_user','business','login_as_admin','login_as_admin_id']);
        }
        session()->remove([
            'admin_id', 'admin_login_id', 'admin_login_token',
            'admin_user', 'admin_permission', 'admin_login_activity_id',
        ]);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No response processing is required.
    }
}
