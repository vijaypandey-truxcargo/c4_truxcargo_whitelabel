<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Security extends CI_Security
{
    public function csrf_show_error()
    {
        // Security runs before controllers: do not use sessions/get_instance here.
        $uri =& load_class('URI', 'core');
        if (strtoupper($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'
            && strtolower(trim($uri->uri_string(), '/')) === 'admin/login/admin_login') {
            $base = rtrim((string) config_item('base_url'), '/');
            $index = trim((string) config_item('index_page'), '/');
            $url = $base.'/'.($index !== '' ? $index.'/' : '').'admin/login?form_expired=1';
            header('Cache-Control: no-store, private');
            header('Location: '.$url, true, 303);
            exit;
        }
        parent::csrf_show_error();
    }
}
