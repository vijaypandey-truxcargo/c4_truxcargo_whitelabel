<?php
namespace Config;

use CodeIgniter\Config\BaseConfig;

class DelhiveryAppointment extends BaseConfig
{
    public string $environment;
    public string $production_url='https://ltl-clients-api.delhivery.com/v2/appointments/lm';
    public string $test_url='https://ltl-clients-api-dev.delhivery.com/v2/appointments/lm';
    public int $timeout=30;

    public function __construct()
    {
        parent::__construct();
        $this->environment=getenv('DELHIVERY_APPOINTMENT_ENV') ?: 'production';

    }
}