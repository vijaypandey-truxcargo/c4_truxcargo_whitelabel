<?php

$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function ($routes) {

    $routes->get('/', 'Login::index');

    $routes->get('login', 'Login::index');
    $routes->get('login/dashboard', 'Dashboard::index', ['filter' => 'adminAuth']);

    $routes->post('login', 'Login::auth', ['filter' => 'csrf']);
    $routes->post('login/admin_login', 'Login::auth', ['filter' => 'csrf']);
    $routes->get('login/logout', 'Login::logout');

    foreach (['pickup','bluedart','warehouse'] as $action) {
        $routes->match(['get','post'], 'order/'.$action, 'PickupWarehouse::'.$action, ['filter'=>['adminAuth','csrf']]);
        $routes->match(['get','post'], 'order/'.$action.'/(:segment)', 'PickupWarehouse::'.$action.'/$1', ['filter'=>['adminAuth','csrf']]);
    }
    foreach (['add_pickup','export_sample_warehouse','download_warehouse_import_result'] as $action) {
        $routes->get('order/'.$action, 'PickupWarehouse::'.$action, ['filter'=>'adminAuth']);
    }
    foreach (['get_vendors','user_warehouse','insert_pickup','show_warehouse','warehouse_state','warehouse_submit','import_warehouse','report_warehouse','report_pickup','show_pickup','submit','send_branch_pickup_mail'] as $action) {
        $routes->post('order/'.$action, 'PickupWarehouse::'.$action, ['filter'=>['adminAuth','csrf']]);
    }
    $routes->get('order/edit_warehouse/(:num)', 'PickupWarehouse::edit_warehouse/$1', ['filter'=>'adminAuth']);
    $routes->post('order/update_warehouse/(:num)', 'PickupWarehouse::update_warehouse/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->get('order/branch_pickup_mail_preview/(:num)', 'PickupWarehouse::branch_pickup_mail_preview/$1', ['filter'=>'adminAuth']);
    $routes->get('activity/penalty', 'PickupWarehouse::penalty', ['filter'=>'adminAuth']);
    $routes->post('activity/import_penalty', 'PickupWarehouse::import_penalty', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'ticketingNdr', 'TicketingNdr::index', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'ticketingNdr/index', 'TicketingNdr::index', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'ticketingNdr/index/(:segment)', 'TicketingNdr::index/$1', ['filter'=>['adminAuth','csrf']]);
    foreach (['reply','submit','view_comment','view_awb','send_ticket_mail'] as $action) {
        $routes->post('ticketingNdr/'.$action, 'TicketingNdr::'.$action, ['filter'=>['adminAuth','csrf']]);
    }
    $routes->get('ticketingNdr/export_ticket_ndr','TicketingNdr::export_ticket_ndr',['filter'=>'adminAuth']);
    $routes->get('ticketingNdr/download_document/(:num)/(:segment)','TicketingNdr::download_document/$1/$2',['filter'=>'adminAuth']);
    $routes->match(['get','post'], 'TrackingExceptionReport', 'TrackingExceptionReport::index', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'TrackingExceptionReport/index', 'TrackingExceptionReport::index', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'TrackingExceptionReport/index/(:segment)', 'TrackingExceptionReport::index/$1', ['filter'=>['adminAuth','csrf']]);
    foreach (['reply','submit','view_comment','view_awb','send_mail'] as $action) {
        $routes->post('TrackingExceptionReport/'.$action, 'TrackingExceptionReport::'.$action, ['filter'=>['adminAuth','csrf']]);
    }
    $routes->get('TrackingExceptionReport/cs_overview','TrackingExceptionReport::cs_overview',['filter'=>'adminAuth']);
    $routes->get('TrackingExceptionReport/export','TrackingExceptionReport::export',['filter'=>'adminAuth']);
    $routes->get('TrackingExceptionReport/download_document/(:num)/(:segment)','TrackingExceptionReport::download_document/$1/$2',['filter'=>'adminAuth']);
    $routes->match(['get','post'], 'order', 'B2BOrder::index', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'order/index', 'B2BOrder::index', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'order/index/(:segment)', 'B2BOrder::index/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'order/mis', 'B2BMis::index', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'order/mis/(:segment)', 'B2BMis::index/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->get('order/report_all','B2BMis::report_all',['filter'=>'adminAuth']);
    $routes->get('order/customer_report_all','B2BMis::customer_report_all',['filter'=>'adminAuth']);
    $routes->post('order/report','B2BOrder::report',['filter'=>['adminAuth','csrf']]);
    $routes->get('orderb2c', 'Orderb2c::index', ['filter' => 'adminAuth']);

    $routes->get('dashboard', 'Dashboard::index', ['filter' => 'adminAuth']);
    $routes->post('dashboard', 'Dashboard::index', ['filter' => ['adminAuth', 'csrf']]);

    $routes->post('dashboard/search', 'Dashboard::search', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('dashboard/summary', 'Dashboard::summary', ['filter' => 'adminAuth']);
    $routes->get('dashboard/changepassword', 'Dashboard::changepassword', ['filter' => 'adminAuth']);
    $routes->post('dashboard/updatepass', 'Dashboard::updatepass', ['filter' => ['adminAuth', 'csrf']]);

    $routes->get('dashboard/config', 'Dashboard::config', ['filter' => 'adminAuth']);

    $routes->post('dashboard/save_config/(:num)', 'Dashboard::save_config/$1', ['filter' => ['adminAuth', 'csrf']]);

    $routes->get('dashboard/active_user', 'Customer::active_user', ['filter' => 'adminAuth']);

    $routes->get('dashboard/active_user/(:segment)', 'Customer::active_user/$1', ['filter' => 'adminAuth']);
    $routes->get('dashboard/active_user/(:segment)/(:num)', 'Customer::active_user/$1/$2', ['filter' => 'adminAuth']);

    $routes->get('users', 'Users::index', ['filter' => 'adminAuth']);
    $routes->post('users', 'Users::index', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('users/index', 'Users::index', ['filter' => 'adminAuth']);
    $routes->post('users/index', 'Users::index', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('users/index/all', 'Users::index/all', ['filter' => 'adminAuth']);
    $routes->get('users/index/(:num)', 'Users::index/$1', ['filter' => 'adminAuth']);
    $routes->get('users/add', 'Users::add', ['filter' => 'adminAuth']);
    $routes->post('users/insert', 'Users::insert', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('users/edit_user/(:num)', 'Users::edit_user/$1', ['filter' => 'adminAuth']);
    $routes->post('users/update_user/(:num)', 'Users::update_user/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('users/delete', 'Users::delete', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('users/user_export', 'Users::user_export', ['filter' => 'adminAuth']);

    $routes->get('company', 'Company::index', ['filter' => 'adminAuth']);
    $routes->get('company/index/(:num)', 'Company::index/$1', ['filter' => 'adminAuth']);
    $routes->get('company/add_company', 'Company::add_company', ['filter' => 'adminAuth']);
    $routes->post('company/insert_company', 'Company::insert_company', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('company/edit_company/(:num)', 'Company::edit_company/$1', ['filter' => 'adminAuth']);
    $routes->post('company/update_company/(:num)', 'Company::update_company/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('company/delete_company', 'Company::delete_company', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('company/export_ticket_company', 'Company::export_ticket_company', ['filter' => 'adminAuth']);
    $routes->get('company/export_sample_company', 'Company::export_sample_company', ['filter' => 'adminAuth']);
    $routes->post('company/import_company', 'Company::import_company', ['filter' => ['adminAuth', 'csrf']]);

    $routes->match(['get', 'post'], 'master/hub_masters', 'Master::hub_masters', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('master/hub_masters/(:num)', 'Master::hub_masters/$1', ['filter' => 'adminAuth']);
    $routes->get('master/add_hub', 'Master::add_hub', ['filter' => 'adminAuth']);
    $routes->post('master/insert_hub', 'Master::insert_hub', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('master/edit_hub/(:num)', 'Master::edit_hub/$1', ['filter' => 'adminAuth']);
    $routes->post('master/update_hub/(:num)', 'Master::update_hub/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('master/delete_hub', 'Master::delete_hub', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('master/export_ticket_hub', 'Master::export_ticket_hub', ['filter' => 'adminAuth']);
    $routes->get('master/export_sample_hub', 'Master::export_sample_hub', ['filter' => 'adminAuth']);
    $routes->post('master/import_hub', 'Master::import_hub', ['filter' => ['adminAuth', 'csrf']]);

    $routes->match(['get', 'post'], 'pincode/criticalLog', 'Pincode::criticalLog', ['filter' => 'adminAuth']);
    $routes->match(['get', 'post'], 'pincode/criticalLog/(:num)', 'Pincode::criticalLog/$1', ['filter' => 'adminAuth']);
    $routes->post('pincode/import_critical_log', 'Pincode::import_critical_log', ['filter' => 'adminAuth']);
    $routes->post('pincode/delete_critical_log', 'Pincode::delete_critical_log', ['filter' => 'adminAuth']);
    $routes->get('pincode/export_critical_log', 'Pincode::export_critical_log', ['filter' => 'adminAuth']);

    $routes->match(['get', 'post'], 'pincode/bluedart_surface', 'Pincode::bluedart_surface', ['filter' => 'adminAuth']);
    $routes->match(['get', 'post'], 'pincode/bluedart_surface/(:num)', 'Pincode::bluedart_surface/$1', ['filter' => 'adminAuth']);
    $routes->post('pincode/import_bluedart_surface', 'Pincode::import_bluedart_surface', ['filter' => 'adminAuth']);
    $routes->post('pincode/delete_bluedart_surface', 'Pincode::delete_bluedart_surface', ['filter' => 'adminAuth']);
    $routes->get('pincode/export_bluedart_surface', 'Pincode::export_bluedart_surface', ['filter' => 'adminAuth']);

    $routes->match(['get', 'post'], 'pincode/bluedart_air', 'Pincode::bluedart_air', ['filter' => 'adminAuth']);
    $routes->match(['get', 'post'], 'pincode/bluedart_air/(:num)', 'Pincode::bluedart_air/$1', ['filter' => 'adminAuth']);
    $routes->post('pincode/import_bluedart_air', 'Pincode::import_bluedart_air', ['filter' => 'adminAuth']);
    $routes->post('pincode/delete_bluedart_air', 'Pincode::delete_bluedart_air', ['filter' => 'adminAuth']);
    $routes->get('pincode/export_bluedart_air', 'Pincode::export_bluedart_air', ['filter' => 'adminAuth']);

    $routes->match(['get', 'post'], 'pincode/bluedart_dp', 'Pincode::bluedart_dp', ['filter' => 'adminAuth']);
    $routes->match(['get', 'post'], 'pincode/bluedart_dp/(:num)', 'Pincode::bluedart_dp/$1', ['filter' => 'adminAuth']);
    $routes->match(['get', 'post'], 'pincode/bluedart_dP', 'Pincode::bluedart_dp', ['filter' => 'adminAuth']);
    $routes->post('pincode/import_bluedart_dp', 'Pincode::import_bluedart_dp', ['filter' => 'adminAuth']);
    $routes->post('pincode/delete_bluedart_dp', 'Pincode::delete_bluedart_dp', ['filter' => 'adminAuth']);
    $routes->get('pincode/export_bluedart_dp', 'Pincode::export_bluedart_dp', ['filter' => 'adminAuth']);

    $routes->match(['get', 'post'], 'pincode/bluedart', 'Pincode::bluedart', ['filter' => 'adminAuth']);
    $routes->match(['get', 'post'], 'pincode/bluedart/(:num)', 'Pincode::bluedart/$1', ['filter' => 'adminAuth']);
    $routes->post('pincode/import_bluedart', 'Pincode::import_bluedart', ['filter' => 'adminAuth']);
    $routes->post('pincode/surface_bluedart', 'Pincode::surface_bluedart', ['filter' => 'adminAuth']);
    $routes->post('pincode/delete_bluedart', 'Pincode::delete_bluedart', ['filter' => 'adminAuth']);
    $routes->get('pincode/export_bluedart', 'Pincode::export_bluedart', ['filter' => 'adminAuth']);

    $routes->match(['get', 'post'], 'pincode/delhivery_pincode', 'Pincode::delhivery_pincode', ['filter' => 'adminAuth']);
    $routes->match(['get', 'post'], 'pincode/delhivery_pincode/(:num)', 'Pincode::delhivery_pincode/$1', ['filter' => 'adminAuth']);
    $routes->post('pincode/import_delhivery_pincode', 'Pincode::import_delhivery_pincode', ['filter' => 'adminAuth']);
    $routes->post('pincode/delete_delhivery_pincode', 'Pincode::delete_delhivery_pincode', ['filter' => 'adminAuth']);
    $routes->get('pincode/export_delhivery_pincode', 'Pincode::export_delhivery_pincode', ['filter' => 'adminAuth']);

    $routes->match(['get', 'post'], 'pincode/xpressbees_pincode', 'Pincode::xpressbees_pincode', ['filter' => 'adminAuth']);
    $routes->match(['get', 'post'], 'pincode/xpressbees_pincode/(:num)', 'Pincode::xpressbees_pincode/$1', ['filter' => 'adminAuth']);
    $routes->post('pincode/import_xpressbees_pincode', 'Pincode::import_xpressbees_pincode', ['filter' => 'adminAuth']);
    $routes->post('pincode/delete_xpressbees_pincode', 'Pincode::delete_xpressbees_pincode', ['filter' => 'adminAuth']);
    $routes->get('pincode/export_xpressbees_pincode', 'Pincode::export_xpressbees_pincode', ['filter' => 'adminAuth']);

    $routes->match(['get', 'post'], 'pincode/sales_pincode', 'Pincode::sales_pincode', ['filter' => 'adminAuth']);
    $routes->match(['get', 'post'], 'pincode/sales_pincode/(:num)', 'Pincode::sales_pincode/$1', ['filter' => 'adminAuth']);
    $routes->post('pincode/import_sales_pincode', 'Pincode::import_sales_pincode', ['filter' => 'adminAuth']);
    $routes->post('pincode/delete_sales_pincode', 'Pincode::delete_sales_pincode', ['filter' => 'adminAuth']);
    $routes->get('pincode/export_sales_pincode', 'Pincode::export_sales_pincode', ['filter' => 'adminAuth']);
    
    $routes->get('role', 'Role::index', ['filter' => 'adminAuth']);
    $routes->get('role/index/(:num)', 'Role::index/$1', ['filter' => 'adminAuth']);
    $routes->get('role/add_role', 'Role::add_role', ['filter' => 'adminAuth']);
    $routes->post('role/insert_role', 'Role::insert_role', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('role/edit_role/(:num)', 'Role::edit_role/$1', ['filter' => 'adminAuth']);
    $routes->post('role/update_role/(:num)', 'Role::update_role/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('role/delete_role', 'Role::delete_role', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('role/export_ticket_role', 'Role::export_ticket_role', ['filter' => 'adminAuth']);
    $routes->get('role/export_sample_role', 'Role::export_sample_role', ['filter' => 'adminAuth']);
    $routes->post('role/import_role', 'Role::import_role', ['filter' => ['adminAuth', 'csrf']]);

    $routes->get('kycType', 'KycType::index', ['filter' => 'adminAuth']);
    $routes->get('kycType/index/(:num)', 'KycType::index/$1', ['filter' => 'adminAuth']);
    $routes->get('kycType/add_kyc', 'KycType::add_kyc', ['filter' => 'adminAuth']);
    $routes->post('kycType/insert_kyc', 'KycType::insert_kyc', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('kycType/edit_kyc/(:num)', 'KycType::edit_kyc/$1', ['filter' => 'adminAuth']);
    $routes->post('kycType/update_kyc/(:num)', 'KycType::update_kyc/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('kycType/delete_kyc', 'KycType::delete_kyc', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('kycType/export_ticket_kyc', 'KycType::export_ticket_kyc', ['filter' => 'adminAuth']);
    $routes->get('kycType/export_sample_kyc', 'KycType::export_sample_kyc', ['filter' => 'adminAuth']);
    $routes->post('kycType/import_kyc', 'KycType::import_kyc', ['filter' => ['adminAuth', 'csrf']]);

    $routes->get('state', 'State::index', ['filter' => 'adminAuth']);
    $routes->get('state/index/(:num)', 'State::index/$1', ['filter' => 'adminAuth']);
    $routes->get('state/add_state', 'State::add_state', ['filter' => 'adminAuth']);
    $routes->post('state/insert_state', 'State::insert_state', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('state/edit_state/(:num)', 'State::edit_state/$1', ['filter' => 'adminAuth']);
    $routes->post('state/update_state/(:num)', 'State::update_state/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('state/delete_state', 'State::delete_state', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('state/export_ticket_state', 'State::export_ticket_state', ['filter' => 'adminAuth']);
    $routes->get('state/export_sample_state', 'State::export_sample_state', ['filter' => 'adminAuth']);
    $routes->post('state/import_state', 'State::import_state', ['filter' => ['adminAuth', 'csrf']]);

    $routes->match(['get', 'post'], 'vendor', 'Vendor::index', ['filter' => ['adminAuth', 'csrf']]);
    $routes->match(['get', 'post'], 'vendor/index', 'Vendor::index', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('vendor/index/(:num)', 'Vendor::index/$1', ['filter' => 'adminAuth']);
    $routes->get('vendor/add_vendor', 'Vendor::add_vendor', ['filter' => 'adminAuth']);
    $routes->post('vendor/insert_vendor', 'Vendor::insert_vendor', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('vendor/edit_vendor/(:num)', 'Vendor::edit_vendor/$1', ['filter' => 'adminAuth']);
    $routes->post('vendor/update_vendor/(:num)', 'Vendor::update_vendor/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('vendor/delete_vendor', 'Vendor::delete_vendor', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('vendor/export_all', 'Vendor::export_all', ['filter' => 'adminAuth']);
    $routes->get('vendor/export_sample_vendor', 'Vendor::export_sample_vendor', ['filter' => 'adminAuth']);
    $routes->post('vendor/import_vendor', 'Vendor::import_vendor', ['filter' => ['adminAuth', 'csrf']]);

    $routes->get('mode', 'Mode::index', ['filter' => 'adminAuth']);
    $routes->get('mode/index/(:num)', 'Mode::index/$1', ['filter' => 'adminAuth']);
    $routes->get('mode/add_mode', 'Mode::add_mode', ['filter' => 'adminAuth']);
    $routes->post('mode/insert_mode', 'Mode::insert_mode', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('mode/edit_mode/(:num)', 'Mode::edit_mode/$1', ['filter' => 'adminAuth']);
    $routes->post('mode/update_mode/(:num)', 'Mode::update_mode/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('mode/delete_mode', 'Mode::delete_mode', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('mode/export_ticket_mode', 'Mode::export_ticket_mode', ['filter' => 'adminAuth']);
    $routes->get('mode/export_sample_mode', 'Mode::export_sample_mode', ['filter' => 'adminAuth']);
    $routes->post('mode/import_mode', 'Mode::import_mode', ['filter' => ['adminAuth', 'csrf']]);

    $routes->match(['get', 'post'], 'service', 'Service::index', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('service/index/(:num)', 'Service::index/$1', ['filter' => 'adminAuth']);
    $routes->get('service/add_service', 'Service::add_service', ['filter' => 'adminAuth']);
    $routes->post('service/insert_service', 'Service::insert_service', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('service/edit_service/(:num)', 'Service::edit_service/$1', ['filter' => 'adminAuth']);
    $routes->post('service/update_service/(:num)', 'Service::update_service/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('service/delete_service', 'Service::delete_service', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('service/export_ticket_sample', 'Service::export_ticket_sample', ['filter' => 'adminAuth']);
    $routes->get('service/export_sample_service', 'Service::export_sample_service', ['filter' => 'adminAuth']);
    $routes->post('service/import_service', 'Service::import_service', ['filter' => ['adminAuth', 'csrf']]);

    $routes->match(['get', 'post'], 'RateModifier', 'RateModifier::index', ['filter' => ['adminAuth', 'csrf']]);
    $routes->match(['get', 'post'], 'RateModifier/index', 'RateModifier::index', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('RateModifier/index/(:num)', 'RateModifier::index/$1', ['filter' => 'adminAuth']);
    $routes->get('RateModifier/add', 'RateModifier::add', ['filter' => 'adminAuth']);
    $routes->post('RateModifier/insert', 'RateModifier::insert', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('RateModifier/edit/(:num)', 'RateModifier::edit/$1', ['filter' => 'adminAuth']);
    $routes->post('RateModifier/update/(:num)', 'RateModifier::update/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('RateModifier/delete', 'RateModifier::delete', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('RateModifier/view_ajax/(:num)', 'RateModifier::view_ajax/$1', ['filter' => 'adminAuth']);
    $routes->post('RateModifier/import', 'RateModifier::import', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('RateModifier/export_sample_rate', 'RateModifier::export_sample_rate', ['filter' => 'adminAuth']);
    $routes->get('RateModifier/export_all', 'RateModifier::export_all', ['filter' => 'adminAuth']);
    $routes->match(['get', 'post'], 'rateModifier', 'RateModifier::index', ['filter' => ['adminAuth', 'csrf']]);
    $routes->match(['get', 'post'], 'rateModifier/index', 'RateModifier::index', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('rateModifier/index/(:num)', 'RateModifier::index/$1', ['filter' => 'adminAuth']);
    $routes->get('rateModifier/add', 'RateModifier::add', ['filter' => 'adminAuth']);
    $routes->post('rateModifier/insert', 'RateModifier::insert', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('rateModifier/edit/(:num)', 'RateModifier::edit/$1', ['filter' => 'adminAuth']);
    $routes->post('rateModifier/update/(:num)', 'RateModifier::update/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('rateModifier/delete', 'RateModifier::delete', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('rateModifier/view_ajax/(:num)', 'RateModifier::view_ajax/$1', ['filter' => 'adminAuth']);
    $routes->post('rateModifier/import', 'RateModifier::import', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('rateModifier/export_sample_rate', 'RateModifier::export_sample_rate', ['filter' => 'adminAuth']);
    $routes->get('rateModifier/export_all', 'RateModifier::export_all', ['filter' => 'adminAuth']);

    $routes->match(['get', 'post'], 'CustomerServiceCharge', 'CustomerServiceCharge::index', ['filter' => ['adminAuth', 'csrf']]);
    $routes->match(['get', 'post'], 'CustomerServiceCharge/index', 'CustomerServiceCharge::index', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('CustomerServiceCharge/index/(:num)', 'CustomerServiceCharge::index/$1', ['filter' => 'adminAuth']);
    $routes->get('CustomerServiceCharge/add', 'CustomerServiceCharge::add', ['filter' => 'adminAuth']);
    $routes->post('CustomerServiceCharge/insert', 'CustomerServiceCharge::insert', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('CustomerServiceCharge/edit/(:num)', 'CustomerServiceCharge::edit/$1', ['filter' => 'adminAuth']);
    $routes->post('CustomerServiceCharge/update/(:num)', 'CustomerServiceCharge::update/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('CustomerServiceCharge/delete', 'CustomerServiceCharge::delete', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('CustomerServiceCharge/import', 'CustomerServiceCharge::import', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('CustomerServiceCharge/export_sample', 'CustomerServiceCharge::export_sample', ['filter' => 'adminAuth']);
    $routes->get('CustomerServiceCharge/export_all', 'CustomerServiceCharge::export_all', ['filter' => 'adminAuth']);

    $routes->match(['get', 'post'], 'exceptionMaster', 'ExceptionMaster::index', ['filter' => ['adminAuth', 'csrf']]);
    $routes->match(['get', 'post'], 'exceptionMaster/index', 'ExceptionMaster::index', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('exceptionMaster/index/(:num)', 'ExceptionMaster::index/$1', ['filter' => 'adminAuth']);
    $routes->get('exceptionMaster/add', 'ExceptionMaster::add', ['filter' => 'adminAuth']);
    $routes->post('exceptionMaster/insert', 'ExceptionMaster::insert', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('exceptionMaster/edit/(:num)', 'ExceptionMaster::edit/$1', ['filter' => 'adminAuth']);
    $routes->post('exceptionMaster/update/(:num)', 'ExceptionMaster::update/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('exceptionMaster/delete', 'ExceptionMaster::delete', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('exceptionMaster/import', 'ExceptionMaster::import', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('exceptionMaster/export_sample_exception_master', 'ExceptionMaster::export_sample_exception_master', ['filter' => 'adminAuth']);
    $routes->get('exceptionMaster/export_all', 'ExceptionMaster::export_all', ['filter' => 'adminAuth']);

    $routes->match(['get', 'post'], 'charge', 'Charge::index', ['filter' => ['adminAuth', 'csrf']]);
    $routes->match(['get', 'post'], 'charge/index', 'Charge::index', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('charge/index/(:num)', 'Charge::index/$1', ['filter' => 'adminAuth']);
    $routes->get('charge/add', 'Charge::add', ['filter' => 'adminAuth']);
    $routes->post('charge/insert_charge', 'Charge::insert_charge', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('charge/edit_charge/(:num)', 'Charge::edit_charge/$1', ['filter' => 'adminAuth']);
    $routes->post('charge/update_charge/(:num)', 'Charge::update_charge/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('charge/delete_charge', 'Charge::delete_charge', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('charge/import', 'Charge::import', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('charge/export_sample_charge', 'Charge::export_sample_charge', ['filter' => 'adminAuth']);
    $routes->get('charge/export_all', 'Charge::export_all', ['filter' => 'adminAuth']);
    $routes->match(['get', 'post'], 'service/index', 'Service::index', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('RateModifier/download_import_report/(:segment)', 'RateModifier::download_import_report/$1', ['filter' => 'adminAuth']);
    $routes->get('rateModifier/download_import_report/(:segment)', 'RateModifier::download_import_report/$1', ['filter' => 'adminAuth']);
    $routes->match(['get', 'post'], 'RateModifierMaster', 'RateModifierMaster::index', ['filter' => ['adminAuth', 'csrf']]);
    $routes->match(['get', 'post'], 'RateModifierMaster/index', 'RateModifierMaster::index', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('RateModifierMaster/index/(:num)', 'RateModifierMaster::index/$1', ['filter' => 'adminAuth']);
    $routes->get('RateModifierMaster/add', 'RateModifierMaster::add', ['filter' => 'adminAuth']);
    $routes->post('RateModifierMaster/insert', 'RateModifierMaster::insert', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('RateModifierMaster/edit/(:num)', 'RateModifierMaster::edit/$1', ['filter' => 'adminAuth']);
    $routes->post('RateModifierMaster/update/(:num)', 'RateModifierMaster::update/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('RateModifierMaster/delete', 'RateModifierMaster::delete', ['filter' => ['adminAuth', 'csrf']]);
    $routes->match(['get', 'post'], 'RateModifierMaster/assign/(:num)', 'RateModifierMaster::assign/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('RateModifierMaster/view_ajax/(:num)', 'RateModifierMaster::view_ajax/$1', ['filter' => 'adminAuth']);
    $routes->post('RateModifierMaster/import', 'RateModifierMaster::import', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('RateModifierMaster/export_sample_rate', 'RateModifierMaster::export_sample_rate', ['filter' => 'adminAuth']);
    $routes->get('RateModifierMaster/export_all', 'RateModifierMaster::export_all', ['filter' => 'adminAuth']);
    $routes->get('RateModifierMaster/download_import_report/(:segment)', 'RateModifierMaster::download_import_report/$1', ['filter' => 'adminAuth']);
    $routes->match(['get', 'post'], 'CustomerServiceCharge/vendors_by_service', 'CustomerServiceCharge::vendors_by_service', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('exceptionMaster/reset_filter', 'ExceptionMaster::reset_filter', ['filter' => 'adminAuth']);
    $routes->get('CustomerRateExport', 'CustomerRateExport::index', ['filter' => 'adminAuth']);
    $routes->post('CustomerRateExport/export', 'CustomerRateExport::export', ['filter' => ['adminAuth', 'csrf']]);

    $routes->get('support/category', 'Support::category', ['filter' => 'adminAuth']);
    $routes->get('support/add_category', 'Support::add_category', ['filter' => 'adminAuth']);
    $routes->post('support/insert_category', 'Support::insert_category', ['filter' => 'adminAuth']);
    $routes->get('support/edit_category/(:num)', 'Support::edit_category/$1', ['filter' => 'adminAuth']);
    $routes->post('support/update_category/(:num)', 'Support::update_category/$1', ['filter' => 'adminAuth']);
    $routes->post('support/delete_category', 'Support::delete_category', ['filter' => 'adminAuth']);

    $routes->get('support/sub_category', 'Support::sub_category', ['filter' => 'adminAuth']);
    $routes->get('support/add_sub_category', 'Support::add_sub_category', ['filter' => 'adminAuth']);
    $routes->post('support/insert_sub_category', 'Support::insert_sub_category', ['filter' => 'adminAuth']);
    $routes->get('support/edit_sub_category/(:num)', 'Support::edit_sub_category/$1', ['filter' => 'adminAuth']);
    $routes->post('support/update_sub_category/(:num)', 'Support::update_sub_category/$1', ['filter' => 'adminAuth']);
    $routes->post('support/delete_sub_category', 'Support::delete_sub_category', ['filter' => 'adminAuth']);

    $routes->get('support/terms', 'Support::terms', ['filter' => 'adminAuth']);
    $routes->get('support/add_terms', 'Support::add_terms', ['filter' => 'adminAuth']);
    $routes->post('support/insert_terms', 'Support::insert_terms', ['filter' => 'adminAuth']);
    $routes->get('support/edit_terms/(:num)', 'Support::edit_terms/$1', ['filter' => 'adminAuth']);
    $routes->post('support/update_terms/(:num)', 'Support::update_terms/$1', ['filter' => 'adminAuth']);
    $routes->post('support/delete_terms', 'Support::delete_terms', ['filter' => 'adminAuth']);

    $routes->get('support/ticket', 'Support::ticket', ['filter' => 'adminAuth']);
    $routes->get('support/cancel', 'Support::cancel', ['filter' => 'adminAuth']);
    $routes->get('support/pending', 'Support::pending', ['filter' => 'adminAuth']);
    $routes->get('support/closed', 'Support::closed', ['filter' => 'adminAuth']);
    $routes->post('support/reply', 'Support::reply', ['filter' => 'adminAuth']);
    $routes->post('support/submit', 'Support::submit', ['filter' => 'adminAuth']);
    $routes->post('support/reopen', 'Support::reopen', ['filter' => 'adminAuth']);
    $routes->post('support/submit_reply', 'Support::submit_reply', ['filter' => 'adminAuth']);
    $routes->get('support/reply_ticket/(:num)', 'Support::reply_ticket/$1', ['filter' => 'adminAuth']);
    $routes->post('support/markall', 'Support::markall', ['filter' => 'adminAuth']);

    $routes->match(['GET', 'POST'], 'partnerb2b', 'Partnerb2b::index', ['filter' => 'adminAuth']);
    $routes->match(['GET', 'POST'], 'partnerb2b/index', 'Partnerb2b::index', ['filter' => 'adminAuth']);
    $routes->get('partnerb2b/index/(:num)', 'Partnerb2b::index/$1', ['filter' => 'adminAuth']);
    $routes->get('partnerb2b/add', 'Partnerb2b::add', ['filter' => 'adminAuth']);
    $routes->post('partnerb2b/insert', 'Partnerb2b::insert', ['filter' => 'adminAuth']);
    $routes->get('partnerb2b/edit/(:num)', 'Partnerb2b::edit/$1', ['filter' => 'adminAuth']);
    $routes->post('partnerb2b/update/(:num)', 'Partnerb2b::update/$1', ['filter' => 'adminAuth']);
    $routes->post('partnerb2b/delete', 'Partnerb2b::delete', ['filter' => 'adminAuth']);



    $routes->get('logout', 'Login::logout');

    $routes->get('dashboard/plans', 'Dashboard::plans', ['filter' => 'adminAuth']);

    $routes->post('dashboard/save_plans', 'Dashboard::save_plans', ['filter' => ['adminAuth', 'csrf']]);

    $routes->match(['get', 'post'], 'customer/all', 'Customer::all', ['filter' => ['adminAuth', 'csrf']]);
    $routes->match(['get', 'post'], 'customer/all/(:segment)', 'Customer::all/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('customer/active_user', 'Customer::active_user', ['filter' => 'adminAuth']);
    $routes->get('customer/active_user/(:segment)', 'Customer::active_user/$1', ['filter' => 'adminAuth']);
    $routes->get('customer/active_user/(:segment)/(:num)', 'Customer::active_user/$1/$2', ['filter' => 'adminAuth']);
    $routes->get('customer/edit_customer/(:num)', 'Customer::edit_customer/$1', ['filter' => 'adminAuth']);
    $routes->post('customer/update_customer/(:num)', 'Customer::update_customer/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('customer/delete', 'Customer::delete', ['filter' => ['adminAuth', 'csrf']]);
    $routes->match(['get', 'post'], 'customer/bank', 'Customer::bank', ['filter' => ['adminAuth', 'csrf']]);
    $routes->match(['get', 'post'], 'customer/bank/(:segment)', 'Customer::bank/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('customer/edit_bank/(:num)', 'Customer::edit_bank/$1', ['filter' => 'adminAuth']);
    $routes->post('customer/update_bank/(:num)', 'Customer::update_bank/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('customer/bank_verify', 'Customer::bank_verify', ['filter' => ['adminAuth', 'csrf']]);
    $routes->match(['get', 'post'], 'customer/wallet', 'Customer::wallet', ['filter' => ['adminAuth', 'csrf']]);
    $routes->match(['get', 'post'], 'customer/wallet/(:segment)', 'Customer::wallet/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->match(['get', 'post'], 'customer/subscription', 'Customer::subscription', ['filter' => ['adminAuth', 'csrf']]);
    $routes->match(['get', 'post'], 'customer/subscription/(:segment)', 'Customer::subscription/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('customer/report', 'Customer::report', ['filter' => 'adminAuth']);
    $routes->post('customer/report', 'Customer::report', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('customer/report_wallet', 'Customer::report_wallet', ['filter' => 'adminAuth']);
    $routes->post('customer/wallet_detail', 'Customer::wallet_detail', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('customer/wallet_detail/(:num)/(:num)', 'Customer::wallet_detail/$1/$2', ['filter' => 'adminAuth']);
    $routes->get('customer/wallet_detail/(:num)', 'Customer::wallet_detail/$1', ['filter' => 'adminAuth']);

    $routes->post('customer/report_wallet', 'Customer::report_wallet', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('customer/bank_report', 'Customer::bank_report', ['filter' => 'adminAuth']);
    $routes->post('customer/subscription_report', 'Customer::subscription_report', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('customer/bulk_client', 'Customer::bulk_client', ['filter' => 'adminAuth']);
    $routes->post('customer/upload_client', 'Customer::upload_client', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('customer/create', 'Customer::create', ['filter' => 'adminAuth']);
    $routes->post('customer/insert', 'Customer::insert', ['filter' => ['adminAuth', 'csrf']]);

    $routes->match(['get', 'post'], 'CustomerServiceCharge', 'CustomerServiceCharge::index', ['filter' => ['adminAuth', 'csrf']]);
    $routes->match(['get', 'post'], 'CustomerServiceCharge/index', 'CustomerServiceCharge::index', ['filter' => ['adminAuth', 'csrf']]);
    $routes->match(['get', 'post'], 'CustomerServiceCharge/index/(:num)', 'CustomerServiceCharge::index/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('CustomerServiceCharge/add', 'CustomerServiceCharge::add', ['filter' => 'adminAuth']);
    $routes->post('CustomerServiceCharge/insert', 'CustomerServiceCharge::insert', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('CustomerServiceCharge/edit/(:num)', 'CustomerServiceCharge::edit/$1', ['filter' => 'adminAuth']);
    $routes->post('CustomerServiceCharge/update/(:num)', 'CustomerServiceCharge::update/$1', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('CustomerServiceCharge/delete', 'CustomerServiceCharge::delete', ['filter' => ['adminAuth', 'csrf']]);
    $routes->post('CustomerServiceCharge/import', 'CustomerServiceCharge::import', ['filter' => ['adminAuth', 'csrf']]);
    $routes->get('CustomerServiceCharge/export_sample', 'CustomerServiceCharge::export_sample', ['filter' => 'adminAuth']);
    $routes->get('CustomerServiceCharge/export_all', 'CustomerServiceCharge::export_all', ['filter' => 'adminAuth']);

    $routes->get('activityLog', 'ActivityLog::index', ['filter' => 'adminAuth']);
    $routes->get('activityLog/index', 'ActivityLog::index', ['filter' => 'adminAuth']);
    $routes->match(['get', 'post'], 'activityLog/user_login_activity', 'ActivityLog::user_login_activity', ['filter' => 'adminAuth']);
    $routes->match(['get', 'post'], 'activityLog/software_screen_time_report', 'ActivityLog::software_screen_time_report', ['filter' => 'adminAuth']);

});
