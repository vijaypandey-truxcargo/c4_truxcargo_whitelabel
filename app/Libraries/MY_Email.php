<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Email extends CI_Email
{
    public function send($auto_clear = TRUE)
    {
        $ci =& get_instance();
        $ci->config->load('mail_delivery');
        if ($ci->config->item('website_mail_enabled') !== TRUE) {
            log_message('error', 'Mail delivery is temporarily disabled by the website mail switch.');
            return FALSE;
        }
        return parent::send($auto_clear);
    }
}
