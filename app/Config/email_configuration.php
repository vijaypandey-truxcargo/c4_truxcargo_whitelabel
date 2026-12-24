<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Central SMTP configuration migrated from Testing1::mail_send_request_test.
$config['email_configuration'] = array(
            'protocol'     => 'smtp',
            'smtp_host'    => 'ssl://smtp.gmail.com',
            'smtp_port'    => 465,
            'smtp_user'    => 'tejveer@pafex.in',
            'smtp_pass'    => 'wfss oibt yazn tnhk',
            'mailtype'     => 'html',
            'charset'      => 'utf-8',
            'wordwrap'     => TRUE,
            'newline'      => "\r\n",
            'crlf'         => "\r\n",
            'smtp_timeout' => 30
        );
$config['email_configuration']['validate'] = true;
$config['email_configuration']['smtp_keepalive'] = false;
$config['email_configuration']['smtp_crypto'] = ''; // SSL is selected by ssl:// host.
$config['email_configuration_from'] = 'tejveer@pafex.in';
$config['email_configuration_from_name'] = 'PAFEX';

// Optional server environment overrides; retain the migrated account by default.
foreach (['SMTP_HOST'=>'smtp_host', 'SMTP_USER'=>'smtp_user', 'SMTP_PASSWORD'=>'smtp_pass', 'SMTP_CRYPTO'=>'smtp_crypto'] as $env => $field) {
    $value = getenv($env);
    if ($value !== false && $value !== '') $config['email_configuration'][$field] = $value;
}
$port = getenv('SMTP_PORT');
if ($port !== false && ctype_digit($port)) $config['email_configuration']['smtp_port'] = (int) $port;
foreach (['SMTP_FROM_EMAIL'=>'email_configuration_from', 'SMTP_FROM_NAME'=>'email_configuration_from_name'] as $env => $field) {
    $value = getenv($env);
    if ($value !== false && $value !== '') $config[$field] = $value;
}

// Google displays App Passwords in four groups; the separating spaces are not part of the password.
if (preg_match('~^(?:ssl://|tls://)?smtp\.gmail\.com$~i', $config['email_configuration']['smtp_host'])
    && preg_match('/\A\S{4} \S{4} \S{4} \S{4}\z/', $config['email_configuration']['smtp_pass'])) {
    $config['email_configuration']['smtp_pass'] = str_replace(' ', '', $config['email_configuration']['smtp_pass']);
}
