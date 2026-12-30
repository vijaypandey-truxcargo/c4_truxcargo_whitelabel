<?php

// $routes->get('/', 'Home::index');   
$routes->get('/', 'CustomerLogin::index');
$routes->get('login', 'CustomerLogin::index');
$routes->post('login/insert', 'CustomerLogin::insert', ['filter'=>'csrf']);

$routes->get('dashboard', 'CustomerLogin::dashboard');
$routes->get('plans', 'CustomerProfile::plans',['filter'=>'customerAuth']);
$routes->get('logout', 'CustomerLogin::logout');

$routes->get('jobstatus/checkNdr', 'Jobstatus::checkNdr');
$routes->get('jobstatus/status/(:segment)', 'Jobstatus::status/$1');
$routes->get('jobstatus/pod_details_get/(:segment)', 'Jobstatus::pod_details_get/$1');

$routes->post('logout', 'CustomerLogin::logout', ['filter'=>'csrf']);

$routes->get('ratecalculator','CustomerBooking::rate',['filter'=>'customerAuth']);
$routes->get('shipment','CustomerBooking::index',['filter'=>'customerAuth']);
$routes->get('wallet','CustomerWallet::index',['filter'=>'customerAuth']);
$routes->get('wallet/recharge','CustomerWallet::recharge',['filter'=>'customerAuth']);
$routes->get('wallet/success','CustomerWallet::success',['filter'=>'customerAuth']);
$routes->get('reconciliation','CustomerDisputes::index',['filter'=>'customerAuth']);
$routes->get('reconciliation/sop','CustomerDisputes::sop',['filter'=>'customerAuth']);
$routes->get('reconciliation/reply/(:num)','CustomerDisputes::reply/$1',['filter'=>'customerAuth']);
$routes->get('warehouse','CustomerPickup::index',['filter'=>'customerAuth']);
$routes->get('order/pickup_request','CustomerPickup::requests',['filter'=>'customerAuth']);
$routes->get('dashboard/profile','CustomerProfile::profile',['filter'=>'customerAuth']);
$routes->get('dashboard/change_password','CustomerProfile::change_password',['filter'=>'customerAuth']);
$routes->get('dashboard/create_password','CustomerProfile::create_password',['filter'=>'customerAuth']);
$routes->get('dashboard/setting','CustomerProfile::setting',['filter'=>'customerAuth']);
$routes->get('dashboard/bank','CustomerProfile::bank',['filter'=>'customerAuth']);
$routes->get('dashboard/add_bank','CustomerProfile::add_bank',['filter'=>'customerAuth']);
$routes->get('notification','CustomerProfile::notification',['filter'=>'customerAuth']);
$routes->get('kyc','CustomerProfile::kyc',['filter'=>'customerAuth']);
$routes->get('training','CustomerProfile::training',['filter'=>'customerAuth']);
$routes->get('wallet/index','CustomerWallet::index',['filter'=>'customerAuth']);
$routes->post('wallet/index','CustomerWallet::index',['filter'=>['customerAuth','csrf']]);
$routes->get('wallet/index/(:segment)','CustomerWallet::index/$1',['filter'=>'customerAuth']);
$routes->post('wallet/index/(:segment)','CustomerWallet::index/$1',['filter'=>['customerAuth','csrf']]);
$routes->get('wallet/index/(:segment)/(:segment)','CustomerWallet::index/$1/$2',['filter'=>'customerAuth']);
$routes->post('wallet/index/(:segment)/(:segment)','CustomerWallet::index/$1/$2',['filter'=>['customerAuth','csrf']]);
$routes->get('reconciliation/index','CustomerDisputes::index',['filter'=>'customerAuth']);
$routes->post('reconciliation/index','CustomerDisputes::index',['filter'=>['customerAuth','csrf']]);
$routes->get('reconciliation/index/(:segment)','CustomerDisputes::index/$1',['filter'=>'customerAuth']);
$routes->post('reconciliation/index/(:segment)','CustomerDisputes::index/$1',['filter'=>['customerAuth','csrf']]);
$routes->get('reconciliation/index/(:segment)/(:segment)','CustomerDisputes::index/$1/$2',['filter'=>'customerAuth']);
$routes->post('reconciliation/index/(:segment)/(:segment)','CustomerDisputes::index/$1/$2',['filter'=>['customerAuth','csrf']]);
$routes->get('warehouse/index','CustomerPickup::index',['filter'=>'customerAuth']);
$routes->post('warehouse/index','CustomerPickup::index',['filter'=>['customerAuth','csrf']]);
$routes->get('warehouse/index/(:segment)','CustomerPickup::index/$1',['filter'=>'customerAuth']);
$routes->post('warehouse/index/(:segment)','CustomerPickup::index/$1',['filter'=>['customerAuth','csrf']]);
$routes->get('order/pickup_request/(:segment)','CustomerPickup::requests/$1',['filter'=>'customerAuth']);
$routes->post('order/pickup_request/(:segment)','CustomerPickup::requests/$1',['filter'=>['customerAuth','csrf']]);
$routes->post('warehouse','CustomerPickup::index',['filter'=>['customerAuth','csrf']]);
$routes->post('order/pickup_request','CustomerPickup::requests',['filter'=>['customerAuth','csrf']]);
$routes->post('wallet/report','CustomerWallet::report',['filter'=>['customerAuth','csrf']]);
$routes->post('wallet/order_request','CustomerWallet::order_request',['filter'=>['customerAuth','csrf']]);
$routes->post('wallet/pay','CustomerWallet::pay',['filter'=>['customerAuth','csrf']]);
$routes->post('wallet/coupon_check','CustomerWallet::coupon_check',['filter'=>['customerAuth','csrf']]);
$routes->post('reconciliation/dispute','CustomerDisputes::dispute',['filter'=>['customerAuth','csrf']]);
$routes->post('reconciliation/create_dispute','CustomerDisputes::create_dispute',['filter'=>['customerAuth','csrf']]);
$routes->post('reconciliation/submit_reply','CustomerDisputes::submit_reply',['filter'=>['customerAuth','csrf']]);
$routes->post('warehouse/submit','CustomerPickup::submit',['filter'=>['customerAuth','csrf']]);
$routes->post('warehouse/show','CustomerPickup::show',['filter'=>['customerAuth','csrf']]);
$routes->post('warehouse/edit','CustomerPickup::edit',['filter'=>['customerAuth','csrf']]);
$routes->post('warehouse/remove','CustomerPickup::remove',['filter'=>['customerAuth','csrf']]);
$routes->post('warehouse/onoff','CustomerPickup::onoff',['filter'=>['customerAuth','csrf']]);
$routes->post('warehouse/vendor_check','CustomerPickup::vendor_check',['filter'=>['customerAuth','csrf']]);
$routes->post('dashboard/password_update','CustomerProfile::password_update',['filter'=>['customerAuth','csrf']]);
$routes->post('dashboard/create_update','CustomerProfile::create_update',['filter'=>['customerAuth','csrf']]);
$routes->post('dashboard/profile_update','CustomerProfile::profile_update',['filter'=>['customerAuth','csrf']]);
$routes->post('dashboard/update_setting','CustomerProfile::update_setting',['filter'=>['customerAuth','csrf']]);
$routes->post('dashboard/mis_email','CustomerProfile::mis_email',['filter'=>['customerAuth','csrf']]);
$routes->post('dashboard/bank_verify','CustomerProfile::bank_verify',['filter'=>['customerAuth','csrf']]);
$routes->post('dashboard/bank_update','CustomerProfile::bank_update',['filter'=>['customerAuth','csrf']]);
$routes->post('shipment/client_save_order','CustomerBooking::client_save_order',['filter'=>['customerAuth','csrf']]);
$routes->post('shipment/client_add_address','CustomerBooking::client_add_address',['filter'=>['customerAuth','csrf']]);
$routes->post('shipment/client_search_address','CustomerBooking::client_search_address',['filter'=>['customerAuth','csrf']]);
$routes->post('shipment/serach_pickup','CustomerBooking::serach_pickup',['filter'=>['customerAuth','csrf']]);
$routes->post('shipment/get_vendor_by_service','CustomerBooking::get_vendor_by_service',['filter'=>['customerAuth','csrf']]);
$routes->post('shipment/lrcheck','CustomerBooking::lrcheck',['filter'=>['customerAuth','csrf']]);
$routes->post('ratecalculator/submit','CustomerBooking::calculate',['filter'=>['customerAuth','csrf']]);
$routes->post('shipment/add_order_state','CustomerBooking::state',['filter'=>['customerAuth','csrf']]);
$routes->post('order/send_request_new','CustomerPickup::send_request_new',['filter'=>['customerAuth','csrf']]);
$routes->post('secure/state','CustomerPickup::state',['filter'=>['customerAuth','csrf']]);
$routes->post('warehouse/update/(:num)','CustomerPickup::update/$1',['filter'=>['customerAuth','csrf']]);
$routes->post('warehouse/delete/(:num)','CustomerPickup::delete/$1',['filter'=>['customerAuth','csrf']]);

$routes->get('dashboard/agreement','CustomerProfile::agreement',['filter'=>'customerAuth']);
$routes->post('order/search','CustomerProfile::search',['filter'=>['customerAuth','csrf']]);

foreach (['aadhar_check','aadhar','aadhar_otp','gst','pan'] as $action) {
    $routes->post('kyc/'.$action,'CustomerKyc::'.$action,['filter'=>['customerAuth','csrf']]);
}
foreach (['warehouse_check','partner','customer','add_order','fetch_eway_bill','search_address'] as $action) {
    $routes->post('shipment/'.$action,'CustomerBooking::'.$action,['filter'=>['customerAuth','csrf']]);
}
$routes->get('shipment/warehouse_check','CustomerBooking::warehouse_check',['filter'=>'customerAuth']);
$routes->get('shipment/customer','CustomerBooking::customer',['filter'=>'customerAuth']);
$routes->get('shipment/search_address','CustomerBooking::search_address',['filter'=>'customerAuth']);
$routes->get('shipment/manual_lr','CustomerBooking::manual_lr',['filter'=>'customerAuth']);
$routes->get('shipment/csrf','CustomerBooking::csrf',['filter'=>'customerAuth']);
$routes->post('secure/getEwaybill','CustomerBooking::checkEwaybill',['filter'=>['customerAuth','csrf']]);

$routes->get('all','CustomerOrders::index',['filter'=>'customerAuth']);
$routes->get('all/index','CustomerOrders::index',['filter'=>'customerAuth']);
$routes->post('all/index','CustomerOrders::index',['filter'=>['customerAuth','csrf']]);
$routes->get('all/index/(:segment)','CustomerOrders::index/$1',['filter'=>'customerAuth']);
$routes->post('all/index/(:segment)','CustomerOrders::index/$1',['filter'=>['customerAuth','csrf']]);
$routes->get('all/index/(:segment)/(:num)','CustomerOrders::index/$1/$2',['filter'=>'customerAuth']);
$routes->get('dashboard/report_b2b','CustomerOrders::report_b2b',['filter'=>'customerAuth']);
$routes->get('order/track/(:num)','CustomerOrders::track/$1',['filter'=>'customerAuth']);
$routes->get('orderb2c/track/(:num)','CustomerOrders::track_b2c/$1',['filter'=>'customerAuth']);
$routes->get('all/clone/(:segment)','CustomerOrders::clone_order/$1',['filter'=>'customerAuth']);
$routes->get('shipment/index/(:num)','CustomerBooking::index/$1',['filter'=>'customerAuth']);

$routes->get('order/epod','CustomerOrderPod::epod',['filter'=>'customerAuth']);
$routes->post('order/epod','CustomerOrderPod::epod',['filter'=>['customerAuth','csrf']]);

foreach (['waybill','challan','mps_label','critical_log_label','xpressbees_label'] as $action) {
    $routes->get('order/'.$action.'/(:segment)','CustomerOrders::'.$action.'/$1',['filter'=>'customerAuth']);
}
$routes->get('order/bluedart_label/(:segment)/(:segment)','CustomerOrders::bluedart_label/$1/$2',['filter'=>'customerAuth']);
$routes->get('order/dtdc_label/(:segment)/(:segment)','CustomerOrders::dtdc_label/$1/$2',['filter'=>'customerAuth']);
$routes->get('order/label/(:segment)/(:segment)','CustomerOrders::label/$1/$2',['filter'=>'customerAuth']);

$routes->get('orderb2c/epod/(:num)','CustomerOrders::b2c_pod/$1',['filter'=>'customerAuth']);
foreach (['slip','b2cslip','ekart_mps','swfit_slip'] as $action) {
    $routes->get('orderb2c/'.$action.'/(:segment)','CustomerOrders::b2c_slip/$1',['filter'=>'customerAuth']);
}
$routes->get('orderb2c/dtdc_slip/(:segment)/(:num)','CustomerOrders::b2c_dtdc_slip/$1/$2',['filter'=>'customerAuth']);
