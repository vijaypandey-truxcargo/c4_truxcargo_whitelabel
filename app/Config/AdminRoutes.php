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
    $routes->match(['get','post'], 'order/pod', 'B2BPod::index', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'order/pod/(:segment)', 'B2BPod::index/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->get('export/pod_export','B2BPod::pod_export',['filter'=>'adminAuth']);
    $routes->get('order/pod_download/(:segment)','B2BPod::pod_download/$1',['filter'=>'adminAuth']);
    $routes->post('order/pod_epod','B2BPod::epod',['filter'=>['adminAuth','csrf']]);
    $routes->post('dashboard/epod','B2BPod::epod',['filter'=>['adminAuth','csrf']]);
    $routes->get('order/not_picked','B2BNotPicked::index',['filter'=>'adminAuth']);
    $routes->get('order/not_picked_lr_search','B2BNotPicked::lr_search',['filter'=>'adminAuth']);
    $routes->post('order/update_notpicked','B2BNotPicked::update_notpicked',['filter'=>['adminAuth','csrf']]);
    $routes->get('order/payment_mode','B2BPaymentMode::index',['filter'=>'adminAuth']);
    $routes->post('order/change_payment','B2BPaymentMode::change_payment',['filter'=>['adminAuth','csrf']]);
    $routes->post('order/import_mode','B2BPaymentMode::import_mode',['filter'=>['adminAuth','csrf']]);
    $routes->get('order/add_order_client','B2BShipmentBooking::index',['filter'=>'adminAuth']);
    $routes->get('order/add_order','B2BShipmentBooking::index',['filter'=>'adminAuth']);
    foreach (['get_vendor_by_service','serach_pickup','client_search_address','client_add_address','lrcheck'] as $action) {
        $routes->post('order/'.$action,'B2BAddOrder::'.$action,['filter'=>['adminAuth','csrf']]);
    }
    $routes->post('order/client_save_order','B2BShipmentBooking::client_save_order',['filter'=>['adminAuth','csrf']]);
    $routes->post('order/add_order_state','B2BAddOrder::state',['filter'=>['adminAuth','csrf']]);
    $routes->get('order/bulk_lr','B2BBulkOrder::index',['filter'=>'adminAuth']);
    $routes->post('order/save_upload_order','B2BBulkOrder::save_upload_order',['filter'=>['adminAuth','csrf']]);
    $routes->get('order/bulk_lr_result','B2BBulkOrder::download_result',['filter'=>'adminAuth']);
    $routes->match(['get','post'], 'order/bulk_mps','B2BOrder::bulk_mps',['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'],'matrix','SalesMatrix::index',['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'],'matrix/index','SalesMatrix::index',['filter'=>['adminAuth','csrf']]);
    $routes->get('matrix/index/(:num)','SalesMatrix::index/$1',['filter'=>'adminAuth']);
    $routes->get('matrix/zone_list','SalesMatrix::zone_list',['filter'=>'adminAuth']);
    $routes->get('matrix/zone_list/(:num)','SalesMatrix::zone_list/$1',['filter'=>'adminAuth']);
    $routes->get('zone_list','SalesMatrix::zone_list',['filter'=>'adminAuth']);
    $routes->get('zone_list/(:num)','SalesMatrix::zone_list/$1',['filter'=>'adminAuth']);
    foreach (['add','import','export_sample_matrix'] as $action) {
        $routes->get('matrix/'.$action,'SalesMatrix::'.$action,['filter'=>'adminAuth']);
    }
    $routes->get('matrix/edit/(:num)','SalesMatrix::edit/$1',['filter'=>'adminAuth']);
    $routes->post('matrix/update/(:num)','SalesMatrix::update/$1',['filter'=>['adminAuth','csrf']]);
    foreach (['insert','delete','import_matrix'] as $action) {
        $routes->post('matrix/'.$action,'SalesMatrix::'.$action,['filter'=>['adminAuth','csrf']]);
    }
    $routes->match(['get','post'],'ratecalculator','PurchaseRateCalculator::index',['filter'=>['adminAuth','csrf']]);
    foreach (['bluedart','criticalLog','delhivery','xpressbees'] as $action) {
        $routes->match(['get','post'],'price/'.$action,'PurchasePrice::'.$action,['filter'=>['adminAuth','csrf']]);
        $routes->get('price/'.$action.'/(:num)','PurchasePrice::'.$action.'/$1',['filter'=>'adminAuth']);
    }
    foreach (['bluedart_import','critical_log_import','export_sample_delhivery','export_sample_xpressbees','export_delhivery_price','export_xpressbees_price'] as $action) {
        $routes->get('price/'.$action,'PurchasePrice::'.$action,['filter'=>'adminAuth']);
    }
    $routes->match(['get','post'],'price/bluedart_edit/(:num)','PurchasePrice::bluedart_edit/$1',['filter'=>['adminAuth','csrf']]);
    foreach (['import_save','bluedart_delete','import_critical_log_save','critical_log_delete','import_delhivery_price','delhivery_price_delete','import_xpressbees_price','xpressbees_price_delete'] as $action) {
        $routes->post('price/'.$action,'PurchasePrice::'.$action,['filter'=>['adminAuth','csrf']]);
    }
    $routes->get('control/login_as','LoginUserPanel::index',['filter'=>'adminAuth']);
    $routes->post('control/login','LoginUserPanel::login',['filter'=>['adminAuth','csrf']]);
    $routes->post('control/end_login_as','LoginUserPanel::end',['filter'=>['adminAuth','csrf']]);
    $routes->get('control','AccessPermission::index',['filter'=>'adminAuth']);
    $routes->get('control/index','AccessPermission::index',['filter'=>'adminAuth']);
    $routes->get('control/index/(:num)','AccessPermission::index/$1',['filter'=>'adminAuth']);
    $routes->get('control/ajax_search','AccessPermission::ajax_search',['filter'=>'adminAuth']);
    $routes->get('control/add','AccessPermission::add',['filter'=>'adminAuth']);
    $routes->get('control/edit/(:num)','AccessPermission::edit/$1',['filter'=>'adminAuth']);
    $routes->post('control/insert','AccessPermission::insert',['filter'=>['adminAuth','csrf']]);
    $routes->post('control/update/(:num)','AccessPermission::update/$1',['filter'=>['adminAuth','csrf']]);
    $routes->post('control/delete','AccessPermission::delete',['filter'=>['adminAuth','csrf']]);
    $routes->get('DtdcPrice','DtdcPrice::index',['filter'=>'adminAuth']);
    $routes->get('DtdcPrice/index','DtdcPrice::index',['filter'=>'adminAuth']);
    $routes->get('weight_correction','Weight_correction::index',['filter'=>'adminAuth']);
    $routes->get('weight_correction/index','Weight_correction::index',['filter'=>'adminAuth']);
    $routes->get('weight_correction/index/(:num)','Weight_correction::index/$1',['filter'=>'adminAuth']);
    $routes->match(['get','post'],'weight_correction/edit/(:num)','Weight_correction::edit/$1',['filter'=>['adminAuth','csrf']]);
    $routes->post('weight_correction/import','Weight_correction::import',['filter'=>['adminAuth','csrf']]);
    $routes->get('weight_correction/export_sample','Weight_correction::export_sample',['filter'=>'adminAuth']);
    $routes->get('weight_correction/export_all','Weight_correction::export_all',['filter'=>'adminAuth']);
    $routes->get('weight_correction/download_result','Weight_correction::download_result',['filter'=>'adminAuth']);
    $routes->match(['get','post'],'info/appointment','DeliveryAppointment::index',['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'],'info/appointment/(:segment)','DeliveryAppointment::index/$1',['filter'=>['adminAuth','csrf']]);
    $routes->get('info/appointment_csv_sample','DeliveryAppointment::appointment_csv_sample',['filter'=>'adminAuth']);
    foreach (['appointment_status','appointment_update','appointment_csv_preview','appointment_csv_apply'] as $action) {
        $routes->post('info/'.$action,'DeliveryAppointment::'.$action,['filter'=>['adminAuth','csrf']]);
    }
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

    $routes->match(['get', 'post'], 'pincode/criticalLog', 'VendorSalesPincode::criticalLog', ['filter' => ['adminAuth','csrf']]);
    $routes->match(['get', 'post'], 'pincode/criticalLog/(:num)', 'VendorSalesPincode::criticalLog/$1', ['filter' => ['adminAuth','csrf']]);
    $routes->post('pincode/import_critical_log', 'VendorSalesPincode::import_critical_log', ['filter' => ['adminAuth','csrf']]);
    $routes->post('pincode/delete_critical_log', 'VendorSalesPincode::delete_critical_log', ['filter' => ['adminAuth','csrf']]);
    $routes->get('pincode/export_critical_log', 'VendorSalesPincode::export_critical_log', ['filter' => 'adminAuth']);

    $routes->match(['get', 'post'], 'pincode/bluedart_surface', 'VendorSalesPincode::bluedart_surface', ['filter' => ['adminAuth','csrf']]);
    $routes->match(['get', 'post'], 'pincode/bluedart_surface/(:num)', 'VendorSalesPincode::bluedart_surface/$1', ['filter' => ['adminAuth','csrf']]);
    $routes->post('pincode/import_bluedart_surface', 'VendorSalesPincode::import_bluedart_surface', ['filter' => ['adminAuth','csrf']]);
    $routes->post('pincode/delete_bluedart_surface', 'VendorSalesPincode::delete_bluedart_surface', ['filter' => ['adminAuth','csrf']]);
    $routes->get('pincode/export_bluedart_surface', 'VendorSalesPincode::export_bluedart_surface', ['filter' => 'adminAuth']);

    $routes->match(['get', 'post'], 'pincode/bluedart_air', 'VendorSalesPincode::bluedart_air', ['filter' => ['adminAuth','csrf']]);
    $routes->match(['get', 'post'], 'pincode/bluedart_air/(:num)', 'VendorSalesPincode::bluedart_air/$1', ['filter' => ['adminAuth','csrf']]);
    $routes->post('pincode/import_bluedart_air', 'VendorSalesPincode::import_bluedart_air', ['filter' => ['adminAuth','csrf']]);
    $routes->post('pincode/delete_bluedart_air', 'VendorSalesPincode::delete_bluedart_air', ['filter' => ['adminAuth','csrf']]);
    $routes->get('pincode/export_bluedart_air', 'VendorSalesPincode::export_bluedart_air', ['filter' => 'adminAuth']);

    $routes->match(['get', 'post'], 'pincode/bluedart_dp', 'VendorSalesPincode::bluedart_dp', ['filter' => ['adminAuth','csrf']]);
    $routes->match(['get', 'post'], 'pincode/bluedart_dp/(:num)', 'VendorSalesPincode::bluedart_dp/$1', ['filter' => ['adminAuth','csrf']]);
    $routes->match(['get', 'post'], 'pincode/bluedart_dP', 'VendorSalesPincode::bluedart_dp', ['filter' => ['adminAuth','csrf']]);
    $routes->match(['get', 'post'], 'pincode/bluedart_dP/(:num)', 'VendorSalesPincode::bluedart_dp/$1', ['filter' => ['adminAuth','csrf']]);
    $routes->post('pincode/import_bluedart_dp', 'VendorSalesPincode::import_bluedart_dp', ['filter' => ['adminAuth','csrf']]);
    $routes->post('pincode/delete_bluedart_dp', 'VendorSalesPincode::delete_bluedart_dp', ['filter' => ['adminAuth','csrf']]);
    $routes->get('pincode/export_bluedart_dp', 'VendorSalesPincode::export_bluedart_dp', ['filter' => 'adminAuth']);

    $routes->match(['get', 'post'], 'pincode/bluedart', 'Pincode::bluedart', ['filter' => 'adminAuth']);
    $routes->match(['get', 'post'], 'pincode/bluedart/(:num)', 'Pincode::bluedart/$1', ['filter' => 'adminAuth']);
    $routes->post('pincode/import_bluedart', 'Pincode::import_bluedart', ['filter' => 'adminAuth']);
    $routes->post('pincode/surface_bluedart', 'Pincode::surface_bluedart', ['filter' => 'adminAuth']);
    $routes->post('pincode/delete_bluedart', 'Pincode::delete_bluedart', ['filter' => 'adminAuth']);
    $routes->get('pincode/export_bluedart', 'Pincode::export_bluedart', ['filter' => 'adminAuth']);

    $routes->match(['get', 'post'], 'pincode/delhivery_pincode', 'VendorSalesPincode::delhivery_pincode', ['filter' => ['adminAuth','csrf']]);
    $routes->match(['get', 'post'], 'pincode/delhivery_pincode/(:num)', 'VendorSalesPincode::delhivery_pincode/$1', ['filter' => ['adminAuth','csrf']]);
    $routes->post('pincode/import_delhivery_pincode', 'VendorSalesPincode::import_delhivery_pincode', ['filter' => ['adminAuth','csrf']]);
    $routes->post('pincode/delete_delhivery_pincode', 'VendorSalesPincode::delete_delhivery_pincode', ['filter' => ['adminAuth','csrf']]);
    $routes->get('pincode/export_delhivery_pincode', 'VendorSalesPincode::export_delhivery_pincode', ['filter' => 'adminAuth']);

    $routes->match(['get', 'post'], 'pincode/xpressbees_pincode', 'VendorSalesPincode::xpressbees_pincode', ['filter' => ['adminAuth','csrf']]);
    $routes->match(['get', 'post'], 'pincode/xpressbees_pincode/(:num)', 'VendorSalesPincode::xpressbees_pincode/$1', ['filter' => ['adminAuth','csrf']]);
    $routes->post('pincode/import_xpressbees_pincode', 'VendorSalesPincode::import_xpressbees_pincode', ['filter' => ['adminAuth','csrf']]);
    $routes->post('pincode/delete_xpressbees_pincode', 'VendorSalesPincode::delete_xpressbees_pincode', ['filter' => ['adminAuth','csrf']]);
    $routes->get('pincode/export_xpressbees_pincode', 'VendorSalesPincode::export_xpressbees_pincode', ['filter' => 'adminAuth']);

    $routes->match(['get', 'post'], 'pincode/sales_pincode', 'VendorSalesPincode::sales_pincode', ['filter' => ['adminAuth','csrf']]);
    $routes->match(['get', 'post'], 'pincode/sales_pincode/(:num)', 'VendorSalesPincode::sales_pincode/$1', ['filter' => ['adminAuth','csrf']]);
    $routes->post('pincode/import_sales_pincode', 'VendorSalesPincode::import_sales_pincode', ['filter' => ['adminAuth','csrf']]);
    $routes->post('pincode/delete_sales_pincode', 'VendorSalesPincode::delete_sales_pincode', ['filter' => ['adminAuth','csrf']]);
    $routes->post('pincode/update_sales_pincode_oda','VendorSalesPincode::update_sales_pincode_oda',['filter'=>['adminAuth','csrf']]);
    $routes->get('pincode/sales_pincode_import_progress/(:segment)','VendorSalesPincode::sales_pincode_import_progress/$1',['filter'=>'adminAuth']);
    $routes->get('DtdcPincode','DtdcPincode::index',['filter'=>'adminAuth']);
    $routes->get('DtdcPincode/index','DtdcPincode::index',['filter'=>'adminAuth']);
    $routes->get('DtdcPincode/index/(:num)','DtdcPincode::index/$1',['filter'=>'adminAuth']);
    $routes->get('DtdcPincode/export','DtdcPincode::export',['filter'=>'adminAuth']);
    $routes->get('DtdcPincode/export/sample','DtdcPincode::export/sample',['filter'=>'adminAuth']);
    foreach (['save','delete','import'] as $action) {
        $routes->post('DtdcPincode/'.$action,'DtdcPincode::'.$action,['filter'=>['adminAuth','csrf']]);
    }
    foreach (['critical_log','bluedart_surface','bluedart_air','bluedart_dp','delhivery_pincode','sales_pincode','xpressbees_pincode'] as $action) {
        $routes->get('export/export_'.$action,'VendorSalesPincode::export_'.$action,['filter'=>'adminAuth']);
    }
    $routes->get('pincode/export_sales_pincode', 'VendorSalesPincode::export_sales_pincode', ['filter' => 'adminAuth']);
    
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

    $routes->match(['get','post'], 'support/category', 'SupportDesk::category', ['filter' => ['adminAuth','csrf']]);
    $routes->match(['get','post'], 'support/category/(:num)', 'SupportDesk::category/$1', ['filter' => ['adminAuth','csrf']]);
    $routes->get('support/add_category', 'SupportDesk::add_category', ['filter' => 'adminAuth']);
    $routes->post('support/insert_category', 'SupportDesk::insert_category', ['filter' => ['adminAuth','csrf']]);
    $routes->get('support/edit_category/(:num)', 'SupportDesk::edit_category/$1', ['filter' => 'adminAuth']);
    $routes->post('support/update_category/(:num)', 'SupportDesk::update_category/$1', ['filter' => ['adminAuth','csrf']]);
    $routes->post('support/delete_category', 'SupportDesk::delete_category', ['filter' => ['adminAuth','csrf']]);

    $routes->match(['get','post'], 'support/sub_category', 'SupportDesk::sub_category', ['filter' => ['adminAuth','csrf']]);
    $routes->match(['get','post'], 'support/sub_category/(:num)', 'SupportDesk::sub_category/$1', ['filter' => ['adminAuth','csrf']]);
    $routes->get('support/add_sub_category', 'SupportDesk::add_sub_category', ['filter' => 'adminAuth']);
    $routes->post('support/insert_sub_category', 'SupportDesk::insert_sub_category', ['filter' => ['adminAuth','csrf']]);
    $routes->get('support/edit_sub_category/(:num)', 'SupportDesk::edit_sub_category/$1', ['filter' => 'adminAuth']);
    $routes->post('support/update_sub_category/(:num)', 'SupportDesk::update_sub_category/$1', ['filter' => ['adminAuth','csrf']]);
    $routes->post('support/delete_sub_category', 'SupportDesk::delete_sub_category', ['filter' => ['adminAuth','csrf']]);

    $routes->get('support/terms', 'TermsPolicy::terms', ['filter' => 'adminAuth']);
    $routes->get('support/add_terms', 'TermsPolicy::add_terms', ['filter' => 'adminAuth']);
    $routes->post('support/insert_terms', 'TermsPolicy::insert_terms', ['filter' => ['adminAuth','csrf']]);
    $routes->get('support/edit_terms/(:num)', 'TermsPolicy::edit_terms/$1', ['filter' => 'adminAuth']);
    $routes->post('support/update_terms/(:num)', 'TermsPolicy::update_terms/$1', ['filter' => ['adminAuth','csrf']]);
    $routes->post('support/delete_terms', 'TermsPolicy::delete_terms', ['filter' => ['adminAuth','csrf']]);

    $routes->match(['get','post'], 'support/ticket', 'SupportDesk::ticket', ['filter' => ['adminAuth','csrf']]);
    $routes->match(['get','post'], 'support/ticket/(:num)', 'SupportDesk::ticket/$1', ['filter' => ['adminAuth','csrf']]);
    $routes->match(['get','post'], 'support/cancel', 'SupportDesk::cancel', ['filter' => ['adminAuth','csrf']]);
    $routes->match(['get','post'], 'support/cancel/(:num)', 'SupportDesk::cancel/$1', ['filter' => ['adminAuth','csrf']]);
    $routes->match(['get','post'], 'support/pending', 'SupportDesk::pending', ['filter' => ['adminAuth','csrf']]);
    $routes->match(['get','post'], 'support/pending/(:num)', 'SupportDesk::pending/$1', ['filter' => ['adminAuth','csrf']]);
    $routes->match(['get','post'], 'support/closed', 'SupportDesk::closed', ['filter' => ['adminAuth','csrf']]);
    $routes->match(['get','post'], 'support/closed/(:num)', 'SupportDesk::closed/$1', ['filter' => ['adminAuth','csrf']]);
    $routes->post('support/reply', 'SupportDesk::reply', ['filter' => ['adminAuth','csrf']]);
    $routes->post('support/submit', 'SupportDesk::submit', ['filter' => ['adminAuth','csrf']]);
    $routes->post('support/reopen', 'SupportDesk::reopen', ['filter' => ['adminAuth','csrf']]);
    $routes->post('support/submit_reply', 'SupportDesk::submit_reply', ['filter' => ['adminAuth','csrf']]);
    $routes->get('support/reply_ticket/(:num)', 'SupportDesk::reply_ticket/$1', ['filter' => 'adminAuth']);
    $routes->post('support/markall', 'SupportDesk::markall', ['filter' => ['adminAuth','csrf']]);

    $routes->match(['GET', 'POST'], 'partnerb2b', 'B2BPartner::index', ['filter' => ['adminAuth','csrf']]);
    $routes->match(['GET', 'POST'], 'partnerb2b/index', 'B2BPartner::index', ['filter' => ['adminAuth','csrf']]);
    $routes->get('partnerb2b/index/(:num)', 'B2BPartner::index/$1', ['filter' => 'adminAuth']);
    $routes->get('partnerb2b/add', 'B2BPartner::add', ['filter' => 'adminAuth']);
    $routes->post('partnerb2b/insert', 'B2BPartner::insert', ['filter' => ['adminAuth','csrf']]);
    $routes->get('partnerb2b/edit/(:num)', 'B2BPartner::edit/$1', ['filter' => 'adminAuth']);
    $routes->post('partnerb2b/update/(:num)', 'B2BPartner::update/$1', ['filter' => ['adminAuth','csrf']]);
    $routes->post('partnerb2b/delete', 'B2BPartner::delete', ['filter' => ['adminAuth','csrf']]);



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

    $routes->get('activityLog', 'ActivityLogReport::index', ['filter' => 'adminAuth']);
    $routes->get('activityLog/index', 'ActivityLogReport::index', ['filter' => 'adminAuth']);
    $routes->get('activityLog/index/(:num)', 'ActivityLogReport::index/$1', ['filter' => 'adminAuth']);
    $routes->get('activityLog/get_user_name', 'ActivityLogReport::get_user_name', ['filter' => 'adminAuth']);
    $routes->post('activityLog/get_user_name', 'ActivityLogReport::get_user_name', ['filter' => ['adminAuth','csrf']]);
    $routes->match(['get', 'post'], 'activityLog/user_login_activity', 'ProductivityReports::user_login_activity', ['filter' => ['adminAuth','csrf']]);
    $routes->match(['get', 'post'], 'activityLog/software_screen_time_report', 'ProductivityReports::software_screen_time_report', ['filter' => ['adminAuth','csrf']]);

    $routes->get('activityLog/user_login_activity/(:num)','ProductivityReports::user_login_activity/$1',['filter'=>'adminAuth']);
    $routes->get('activityLog/software_screen_time_report/(:num)','ProductivityReports::software_screen_time_report/$1',['filter'=>'adminAuth']);
    $routes->get('export/export_user_login_activity','ProductivityReports::export_user_login_activity',['filter'=>'adminAuth']);
    $routes->get('export/export_software_screen_time_report','ProductivityReports::export_software_screen_time_report',['filter'=>'adminAuth']);
    // Screen tracking uses a dedicated session-bound token so periodic heartbeats do not rotate form CSRF tokens.
    $routes->post('screenTime/heartbeat','ScreenTime::heartbeat',['filter'=>'adminAuth']);
    $routes->post('screenTime/close_screen','ScreenTime::close_screen',['filter'=>'adminAuth']);

    $routes->match(['get','post'], 'wallet', 'AccountsWallet::index', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'wallet/index', 'AccountsWallet::index', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'wallet/index/(:segment)', 'AccountsWallet::index/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'billing/ledger/(:num)', 'AccountsBilling::ledger/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->get('wallet/credit_wallet', 'AccountsWallet::credit_wallet', ['filter'=>'adminAuth']);
    $routes->get('wallet/b2b_charges', 'AccountsWallet::b2b_charges', ['filter'=>'adminAuth']);
    $routes->get('billing/outstanding', 'AccountsBilling::outstanding', ['filter'=>'adminAuth']);
    $routes->post('wallet/insert_wallet', 'AccountsWallet::insert_wallet', ['filter'=>['adminAuth','csrf']]);
    $routes->post('wallet/status', 'AccountsWallet::status', ['filter'=>['adminAuth','csrf']]);
    $routes->post('wallet/save', 'AccountsWallet::save', ['filter'=>['adminAuth','csrf']]);
    $routes->post('wallet/delete', 'AccountsWallet::delete', ['filter'=>['adminAuth','csrf']]);
    $routes->post('wallet/all_delete', 'AccountsWallet::all_delete', ['filter'=>['adminAuth','csrf']]);
    $routes->post('wallet/import_wallet', 'AccountsWallet::import_wallet', ['filter'=>['adminAuth','csrf']]);
    $routes->post('wallet/insert_charge', 'AccountsWallet::insert_charge', ['filter'=>['adminAuth','csrf']]);
    $routes->post('wallet/fm_charge', 'AccountsWallet::fm_charge', ['filter'=>['adminAuth','csrf']]);
    $routes->post('wallet/report', 'AccountsWallet::report', ['filter'=>['adminAuth','csrf']]);

    $routes->match(['get','post'], 'sales/target', 'SalesMapping::target', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'sales/target/(:segment)', 'SalesMapping::target/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'sales/client', 'SalesMapping::client', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'sales/client/(:segment)', 'SalesMapping::client/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'sales/summary', 'SalesMapping::summary', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'sales/summary/(:segment)', 'SalesMapping::summary/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'sales/performance', 'SalesMapping::performance', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'sales/performance/(:segment)', 'SalesMapping::performance/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'sales/report', 'SalesMapping::report', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'sales/report/(:segment)', 'SalesMapping::report/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'sales/datewise', 'SalesMapping::datewise', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'sales/datewise/(:segment)', 'SalesMapping::datewise/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'sales/daily_target', 'SalesMapping::daily_target', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'sales/daily_target/(:segment)', 'SalesMapping::daily_target/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->get('sales/add_target', 'SalesMapping::add_target', ['filter'=>'adminAuth']);
    $routes->get('sales/add_client', 'SalesMapping::add_client', ['filter'=>'adminAuth']);
    $routes->get('sales/add_daily_target', 'SalesMapping::add_daily_target', ['filter'=>'adminAuth']);
    $routes->get('sales/edit_target/(:num)', 'SalesMapping::edit_target/$1', ['filter'=>'adminAuth']);
    $routes->post('sales/insert_target', 'SalesMapping::insert_target', ['filter'=>['adminAuth','csrf']]);
    $routes->post('sales/delete_target', 'SalesMapping::delete_target', ['filter'=>['adminAuth','csrf']]);
    $routes->post('sales/insert_client', 'SalesMapping::insert_client', ['filter'=>['adminAuth','csrf']]);
    $routes->post('sales/delete_client', 'SalesMapping::delete_client', ['filter'=>['adminAuth','csrf']]);
    $routes->post('sales/client_approve', 'SalesMapping::client_approve', ['filter'=>['adminAuth','csrf']]);
    $routes->post('sales/insert_daily_target', 'SalesMapping::insert_daily_target', ['filter'=>['adminAuth','csrf']]);
    $routes->post('sales/report_client', 'SalesMapping::report_client', ['filter'=>['adminAuth','csrf']]);
    $routes->post('sales/report_download', 'SalesMapping::report_download', ['filter'=>['adminAuth','csrf']]);
    $routes->post('sales/datewise_download', 'SalesMapping::datewise_download', ['filter'=>['adminAuth','csrf']]);
    $routes->post('sales/update_target/(:num)', 'SalesMapping::update_target/$1', ['filter'=>['adminAuth','csrf']]);

    $routes->match(['get','post'], 'weight/index', 'WeightReconciliation::index', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'weight/index/(:segment)', 'WeightReconciliation::index/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'weight/raised', 'WeightReconciliation::raised', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'weight/raised/(:segment)', 'WeightReconciliation::raised/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'weight/settled', 'WeightReconciliation::settled', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'weight/settled/(:segment)', 'WeightReconciliation::settled/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'weight', 'WeightReconciliation::index', ['filter'=>['adminAuth','csrf']]);
    $routes->get('weight/reopen_dispute', 'WeightReconciliation::reopen_dispute', ['filter'=>'adminAuth']);
    $routes->get('weight/reply/(:num)', 'WeightReconciliation::reply/$1', ['filter'=>'adminAuth']);
    $routes->post('weight/report', 'WeightReconciliation::report', ['filter'=>['adminAuth','csrf']]);
    $routes->post('weight/import_daily', 'WeightReconciliation::import_daily', ['filter'=>['adminAuth','csrf']]);
    $routes->post('weight/second_weight', 'WeightReconciliation::second_weight', ['filter'=>['adminAuth','csrf']]);
    $routes->post('weight/import_dispute', 'WeightReconciliation::import_dispute', ['filter'=>['adminAuth','csrf']]);
    $routes->post('weight/delete', 'WeightReconciliation::delete', ['filter'=>['adminAuth','csrf']]);
    $routes->post('weight/reopen', 'WeightReconciliation::reopen', ['filter'=>['adminAuth','csrf']]);
    $routes->post('weight/submit_reply', 'WeightReconciliation::submit_reply', ['filter'=>['adminAuth','csrf']]);
    $routes->post('weight/reply_status', 'WeightReconciliation::reply_status', ['filter'=>['adminAuth','csrf']]);
    $routes->post('weight/submit_status', 'WeightReconciliation::submit_status', ['filter'=>['adminAuth','csrf']]);
    $routes->post('weight/settlement', 'WeightReconciliation::settlement', ['filter'=>['adminAuth','csrf']]);
    $routes->post('cn/weight_recon', 'WeightReconciliation::weight_recon', ['filter'=>['adminAuth','csrf']]);

    $routes->match(['get','post'], 'invoice/b2b', 'AccountsInvoice::b2b', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'invoice/b2b/(:segment)', 'AccountsInvoice::b2b/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'invoice/sale', 'AccountsInvoice::sale', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'invoice/sale/(:segment)', 'AccountsInvoice::sale/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->get('invoice/edit_b2b_invoice_new/(:num)', 'AccountsInvoice::edit_b2b_invoice_new/$1', ['filter'=>'adminAuth']);
    $routes->get('invoice/b2b_invoice_info/(:num)', 'AccountsInvoice::b2b_invoice_info/$1', ['filter'=>'adminAuth']);
    $routes->get('invoice/b2c_invoice_info/(:num)', 'AccountsInvoice::b2c_invoice_info/$1', ['filter'=>'adminAuth']);
    $routes->post('invoice/update_b2b_invoice_new', 'AccountsInvoice::update_b2b_invoice_new', ['filter'=>['adminAuth','csrf']]);
    $routes->post('invoice/delete_b2b_invoice_new', 'AccountsInvoice::delete_b2b_invoice_new', ['filter'=>['adminAuth','csrf']]);
    $routes->post('invoice/reminder', 'AccountsInvoice::reminder', ['filter'=>['adminAuth','csrf']]);
    $routes->post('invoice/send_reminder', 'AccountsInvoice::send_reminder', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'cn/index', 'AccountsCreditNote::index', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'cn/index/(:segment)', 'AccountsCreditNote::index/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'cn/debit_note', 'AccountsCreditNote::debit_note', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'cn/debit_note/(:segment)', 'AccountsCreditNote::debit_note/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->get('cn/dn_info/(:num)', 'AccountsCreditNote::dn_info/$1', ['filter'=>'adminAuth']);
    $routes->post('cn/report', 'AccountsCreditNote::report', ['filter'=>['adminAuth','csrf']]);
    $routes->post('cn/report_debit_note', 'AccountsCreditNote::report_debit_note', ['filter'=>['adminAuth','csrf']]);
    $routes->post('cn/loadinv', 'AccountsCreditNote::loadinv', ['filter'=>['adminAuth','csrf']]);
    $routes->post('cn/loadgst', 'AccountsCreditNote::loadgst', ['filter'=>['adminAuth','csrf']]);
    $routes->post('cn/save_cn', 'AccountsCreditNote::save_cn', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'remittance/index', 'AccountsRemittance::index', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'remittance/index/(:segment)', 'AccountsRemittance::index/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'remittance/cod_processing', 'AccountsRemittance::cod_processing', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'remittance/cod_processing/(:segment)', 'AccountsRemittance::cod_processing/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'remittance/upcoming_cod', 'AccountsRemittance::upcoming_cod', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'remittance/upcoming_cod/(:segment)', 'AccountsRemittance::upcoming_cod/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->get('remittance/info/(:num)', 'AccountsRemittance::info/$1', ['filter'=>'adminAuth']);
    $routes->post('remittance/switch', 'AccountsRemittance::switch', ['filter'=>['adminAuth','csrf']]);
    $routes->post('remittance/update', 'AccountsRemittance::update', ['filter'=>['adminAuth','csrf']]);
    $routes->post('remittance/save', 'AccountsRemittance::save', ['filter'=>['adminAuth','csrf']]);
    $routes->post('remittance/import_csv', 'AccountsRemittance::import_csv', ['filter'=>['adminAuth','csrf']]);
    $routes->post('remittance/import_b2b', 'AccountsRemittance::import_b2b', ['filter'=>['adminAuth','csrf']]);
    $routes->post('remittance/save_remit', 'AccountsRemittance::save_remit', ['filter'=>['adminAuth','csrf']]);
    $routes->post('remittance/update_cod', 'AccountsRemittance::update_cod', ['filter'=>['adminAuth','csrf']]);
    $routes->post('remittance/update_amount', 'AccountsRemittance::update_amount', ['filter'=>['adminAuth','csrf']]);
    $routes->post('remittance/report', 'AccountsRemittance::report', ['filter'=>['adminAuth','csrf']]);
    $routes->post('remittance/remit_report', 'AccountsRemittance::remit_report', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'profit/index', 'AccountsProfit::index', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'profit/index/(:segment)', 'AccountsProfit::index/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'profit/b2b', 'AccountsProfit::b2b', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'profit/b2b/(:segment)', 'AccountsProfit::b2b/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->post('profit/report_b2b', 'AccountsProfit::report_b2b', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'report/gstr1', 'AccountsGstr::gstr1', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'report/gstr1/(:segment)', 'AccountsGstr::gstr1/$1', ['filter'=>['adminAuth','csrf']]);
    $routes->post('report/report_gstr1', 'AccountsGstr::report_gstr1', ['filter'=>['adminAuth','csrf']]);
    $routes->post('report/report_gstr1_info', 'AccountsGstr::report_gstr1_info', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'cn', 'AccountsCreditNote::index', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'remittance', 'AccountsRemittance::index', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'profit', 'AccountsProfit::index', ['filter'=>['adminAuth','csrf']]);
    $routes->get('cn/create_cn', 'AccountsCreditNote::create_cn', ['filter'=>'adminAuth']);
    $routes->get('remittance/remittance_update', 'AccountsRemittance::remittance_update', ['filter'=>'adminAuth']);
    $routes->get('remittance/cod_calc', 'AccountsRemittance::cod_calc', ['filter'=>'adminAuth']);
    $routes->get('remittance/cod_lrs', 'AccountsRemittance::cod_lrs', ['filter'=>'adminAuth']);
    $routes->get('invoice_customer/generate_multiple_pdfs', 'AccountsInvoiceCustomer::generate_multiple_pdfs', ['filter'=>'adminAuth']);
    $routes->match(['get','post'], 'invoice_customer/customer_single', 'AccountsInvoiceCustomer::customer_single', ['filter'=>['adminAuth','csrf']]);
    $routes->match(['get','post'], 'invoice_customer/customer_multiple', 'AccountsInvoiceCustomer::customer_multiple', ['filter'=>['adminAuth','csrf']]);
    $routes->post('invoice_customer/create_single', 'AccountsInvoiceCustomer::create_single', ['filter'=>['adminAuth','csrf']]);
    $routes->post('invoice_customer/create_multiple', 'AccountsInvoiceCustomer::create_multiple', ['filter'=>['adminAuth','csrf']]);
    $routes->post('invoice_customer/save_invoice_pdf', 'AccountsInvoiceCustomer::save_invoice_pdf', ['filter'=>['adminAuth','csrf']]);
    $routes->get('invoice_customer/invoice_pdf/(:num)', 'AccountsInvoiceCustomer::invoice_pdf/$1', ['filter'=>'adminAuth']);
    $routes->get('cn/cn_info/(:num)/(:segment)', 'AccountsCreditNote::cn_info/$1/$2', ['filter'=>'adminAuth']);
    $routes->get('report/gstr1_info/(:segment)', 'AccountsGstr::gstr1_info/$1', ['filter'=>'adminAuth']);
    $routes->get('report/gstr1_info/(:segment)/(:num)', 'AccountsGstr::gstr1_info/$1/$2', ['filter'=>'adminAuth']);

    $routes->get('profit/add','AccountsProfit::add',['filter'=>'adminAuth']);
    $routes->post('profit/import_list','AccountsProfit::import_list',['filter'=>['adminAuth','csrf']]);
    $routes->post('profit/import_b2c','AccountsProfit::import_b2c',['filter'=>['adminAuth','csrf']]);
    $routes->post('remittance/remittance_notification/(:segment)','AccountsRemittance::remittance_notification/$1',['filter'=>['adminAuth','csrf']]);
    $routes->post('invoice/payment','AccountsInvoice::payment',['filter'=>['adminAuth','csrf']]);
    $routes->post('invoice/payment_record','AccountsInvoice::payment_record',['filter'=>['adminAuth','csrf']]);
    $routes->post('invoice/transfer','AccountsInvoice::transfer',['filter'=>['adminAuth','csrf']]);
    $routes->post('invoice/delete_memo','AccountsInvoice::delete_memo',['filter'=>['adminAuth','csrf']]);
    $routes->post('invoice/delete_memob2c','AccountsInvoice::delete_memob2c',['filter'=>['adminAuth','csrf']]);
    $routes->post('invoice/update_b2c_invoice','AccountsInvoice::update_b2c_invoice',['filter'=>['adminAuth','csrf']]);
    $routes->get('invoice/edit_b2c_invoice/(:num)','AccountsInvoice::edit_b2c_invoice/$1',['filter'=>'adminAuth']);
});
