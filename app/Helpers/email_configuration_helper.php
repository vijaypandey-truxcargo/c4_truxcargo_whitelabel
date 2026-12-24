<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('send_configured_email')) {
    /**
     * Send through the central project SMTP account. Returns true on SMTP acceptance.
     * Options: cc, bcc, reply_to, reply_to_name, attachments (local file paths
     * or arrays with path, name and mime),
     * inline_attachments (placeholder => local image path, referenced as cid:placeholder).
     */
    function send_configured_email($to, $subject, $message, array $options = [])
    {
        $ci =& get_instance();
        $ci->config->load('email_configuration');
        $settings = $ci->config->item('email_configuration');
        $from = $ci->config->item('email_configuration_from');
        $name = $ci->config->item('email_configuration_from_name');

        if (!is_array($settings) || empty($settings['smtp_host'])
            || empty($settings['smtp_user']) || empty($settings['smtp_pass'])
            || !filter_var($from, FILTER_VALIDATE_EMAIL)) {
            log_message('error', 'Mail: SMTP settings or sender are missing/invalid.');
            return false;
        }
        if (empty($to) || (!is_string($to) && !is_array($to))
            || !is_string($subject) || !is_string($message)) {
            log_message('error', 'Mail: recipient, subject or message is invalid.');
            return false;
        }

        try {
            $ci->load->library('email');
            $ci->email->initialize($settings);
            // Prevent recipients, attachments and content leaking between messages.
            $ci->email->clear(true);
            $ci->email->from($from, $name);
            $ci->email->to($to);
            foreach (['cc', 'bcc'] as $field) {
                if (!empty($options[$field])) $ci->email->{$field}($options[$field]);
            }
            if (!empty($options['reply_to'])) {
                $ci->email->reply_to($options['reply_to'], $options['reply_to_name'] ?? '');
            }
            foreach ((array) ($options['attachments'] ?? []) as $attachment) {
                $path = is_array($attachment) ? ($attachment['path'] ?? null) : $attachment;
                if (!is_string($path) || !is_file($path) || !is_readable($path)) {
                    log_message('error', 'Mail: attachment file is missing/unreadable.');
                    return false;
                }
                if (is_array($attachment)) {
                    $ci->email->attach($path, 'attachment', $attachment['name'] ?? null, $attachment['mime'] ?? '');
                } else {
                    $ci->email->attach($path);
                }
            }
            foreach ((array) ($options['inline_attachments'] ?? []) as $placeholder => $path) {
                if (!is_string($placeholder) || !preg_match('/\A[A-Za-z0-9_-]+\z/', $placeholder)
                    || !is_string($path) || !is_file($path) || !is_readable($path)) {
                    log_message('error', 'Mail: inline image is missing/invalid.');
                    return false;
                }
                $ci->email->attach($path, 'inline');
                $cid = $ci->email->attachment_cid($path);
                if (!$cid) {
                    log_message('error', 'Mail: inline image could not be attached.');
                    return false;
                }
                $message = str_replace('cid:'.$placeholder, 'cid:'.$cid, $message);
            }
            $ci->email->subject($subject);
            $ci->email->message($message);
            $sent = (bool) $ci->email->send(false);
            if (!$sent) log_message('error', 'Mail: send failed; check SMTP authentication/connectivity.');
            return $sent;
        } catch (Throwable $error) {
            // Do not expose SMTP passwords or message content in application logs.
            log_message('error', 'Mail: email transport raised an exception.');
            return false;
        }
    }
}
