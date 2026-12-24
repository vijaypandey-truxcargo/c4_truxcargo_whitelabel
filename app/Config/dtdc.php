<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Production account; credentials are stored in b2b-partner.
$config['dtdc'] = [
    'environment' => getenv('DTDC_ENVIRONMENT') ?: 'production',
    'customer_code' => getenv('DTDC_CUSTOMER_CODE') ?: 'GL7894',
    // DTDC's supplied HTTP endpoint accepts pincodes only; booking stays on HTTPS.
    'serviceability_url' => 'http://smarttrack.ctbsplus.dtdc.com/ratecalapi/PincodeApiCall',
    'demo_url' => 'https://demodashboardapi.shipsy.in/api/customer/integration/consignment/softdata',
    'production_url' => 'https://pxapi.dtdc.in/api/customer/integration/consignment/softdata',
    'tracking_url' => getenv('DTDC_TRACKING_URL') ?: 'https://blktracksvc.dtdc.com/dtdc-api/rest/JSONCnTrk/getTrackDetails',
    'label_url' => getenv('DTDC_LABEL_URL') ?: 'https://pxapi.dtdc.in/api/customer/integration/consignment/shippinglabel/stream',
    'timeout' => 40,
    'epod_url' => 'https://pxapi.dtdc.in/api/customer/integration/consignment/ePodLabel',
    'cancel_url' => getenv('DTDC_CANCEL_URL') ?: 'https://pxapi.dtdc.in/api/customer/integration/consignment/cancel',
];
