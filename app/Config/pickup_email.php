<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['pickup_email'] = [
    'protocol' => 'smtp',
    'smtp_host' => 'smtp.gmail.com',
    'smtp_port' => 587,
    'smtp_user' => 'delcs@pafex.in',
    'smtp_pass' => 'xdiylkqrmztvkcwv',
    'smtp_crypto' => 'tls',
    'smtp_timeout' => 30,
    'mailtype' => 'html',
    'charset' => 'utf-8',
    'wordwrap' => TRUE,
    'newline' => "\r\n",
    'crlf' => "\r\n",
    'validate' => TRUE,
];
$config['pickup_email_from'] = 'delcs@pafex.in';
$config['pickup_email_from_name'] = 'PAFEX';
