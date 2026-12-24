<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['delhivery_appointment'] = [
    'environment' => getenv('DELHIVERY_APPOINTMENT_ENV') ?: 'production',
    'production_url' => 'https://ltl-clients-api.delhivery.com/v2/appointments/lm',
    'test_url' => 'https://ltl-clients-api-dev.delhivery.com/v2/appointments/lm',
    'timeout' => 30,
];
