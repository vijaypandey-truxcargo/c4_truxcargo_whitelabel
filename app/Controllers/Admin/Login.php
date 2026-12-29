<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LoginModel;
use App\Models\SupportModel;
use Config\Database;

class Login extends BaseController
{
    public function index()
    {
        if (session()->get('admin_login_id') && session()->get('admin_user')) {
            return redirect()->to(site_url('admin/dashboard'));
        }

        return $this->loginForm();
    }

    public function auth()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if (! is_string($username) || ! is_string($password)
            || ! $this->validateData(compact('username', 'password'), [
                'username' => 'required',
                'password' => 'required',
            ])) {
            return $this->loginForm(
                ['error' => 'Username and password are required.'],
                is_string($username) ? $username : ''
            );
        }

        $loginModel = new LoginModel();
        $id = $loginModel->login_valid($username, $password);
        $user = $id ? $loginModel->profile($id) : null;

        if (! $user) {
            return $this->loginForm(['error' => 'Invalid Username/Password'], $username);
        }

        $now = time();
        $lastActivity = strtotime($user->last_activity ?? '');
        $active = (int) $user->is_login === 1
            && ($lastActivity === false || $now - $lastActivity <= 1800);

        if ($active && $this->request->getPost('continue_login') !== '1') {
            return $this->loginForm([
                'warning' => 'Your account is currently open on another device. Continue logging in here?',
            ], $username);
        }

        $db = Database::connect();
        $session = session();
        $session->regenerate(true);
        $token = bin2hex(random_bytes(16));
        $loginTime = date('Y-m-d H:i:s', $now);

        $db->transStart();
        // Close previous admin login activity when this login replaces an older session.
        $db->table('user_login_activity')->where('user_id',$id)->where('login_as','Admin')->where('status','LOGIN')
            ->update(['status'=>'AUTO_LOGOUT','logout_time'=>$loginTime]);
        $db->table('user_screen_time')->where('user_id',$id)->where('status','ACTIVE')
            ->set('end_time','last_active_time',false)->set('status','CLOSED')->update();
        $db->table('users')->where('id', $id)->update([
            'is_login'      => 1,
            'login_token'   => $token,
            'last_activity' => $loginTime,
        ]);
        $db->table('user_login_activity')->insert([
            'user_id'    => $id,
            'name'       => $user->userName,
            'login_as'   => 'Admin',
            'login_time' => $loginTime,
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => $this->request->getUserAgent()->getAgentString(),
            'session_id' => session_id(),
            'status'     => 'LOGIN',
        ]);
        $activityId = $db->insertID();
        $permissions = $loginModel->permission($user->userName);

        if (! $db->transComplete()) {
            return $this->loginForm(['error' => 'Login could not be completed. Please try again.'], $username);
        }

        if ($session->get('login_as_admin')) {
            $session->remove(['login_id','customer_id','customer_user','business','login_as_admin','login_as_admin_id']);
        }

        unset($user->password, $user->confirm_passowrd, $user->login_token);
        $session->set([
            'admin_id'                => $id,
            'admin_login_id'          => $id,
            'admin_login_token'       => $token,
            'admin_user'              => $user,
            'admin_permission'        => $permissions,
            'admin_login_activity_id' => $activityId,
        ]);

        return redirect()->to(site_url('admin/dashboard'))->withCookies();
    }

    public function logout()
    {
        $session = session();
        $id = $session->get('admin_login_id');
        $token = $session->get('admin_login_token');
        $activityId = $session->get('admin_login_activity_id');

        if ($id && $token) {
            $db = Database::connect();
            $db->transStart();
            $db->table('users')
                ->where(['id' => $id, 'login_token' => $token])
                ->update(['is_login' => 0, 'login_token' => '']);

            if ($activityId) {
                $db->table('user_screen_time')->where('user_id',$id)->where('login_activity_id',$activityId)->where('status','ACTIVE')
                    ->set('end_time','last_active_time',false)->set('status','CLOSED')->update();
                $db->table('user_login_activity')
                    ->where(['id' => $activityId, 'user_id' => $id])
                    ->update(['logout_time' => date('Y-m-d H:i:s'), 'status' => 'LOGOUT']);
            }

            $db->transComplete();
        }

        if ($session->get('login_as_admin')) {
            $session->remove(['login_id','customer_id','customer_user','business','login_as_admin','login_as_admin_id']);
        }
        $session->remove([
            'admin_id', 'admin_login_id', 'admin_login_token',
            'admin_user', 'admin_permission', 'admin_login_activity_id',
        ]);

        return redirect()->to(site_url('admin/login'));
    }

    private function loginForm(array $messages = [], string $username = '')
    {
        $config = (new SupportModel())->find_col('config', 'logo', 1);

        return $this->response
            ->setHeader('Cache-Control', 'no-store, private, max-age=0')
            ->setBody(view('admin/login', [
                'logo'     => $config->logo ?? '',
                'username' => $username,
                'error'    => $messages['error'] ?? session()->getFlashdata('error'),
                'warning'  => $messages['warning'] ?? null,
                'expired'  => $this->request->getGet('form_expired') === '1',
            ]));
    }
}
