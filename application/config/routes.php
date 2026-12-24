<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'Admin_cntrl';

$route['dashboard'] = 'Admin_cntrl/dashboard/';
$route['setting'] = 'Admin_cntrl/setting';
$route['profile'] = 'Admin_cntrl/profile';
$route['all_driver_notification'] = 'Admin_cntrl/all_driver_notification';
$route['all_admin_notification'] = 'Admin_cntrl/all_admin_notification';
$route['user/index']='Admin_cntrl/admin_user_add';
$route['user/list']='Admin_cntrl/admin_user_list';
$route['user/view']='admin_cntrl/admin_view';
$route['user/update']='admin_cntrl/admin_update';
//Warehouse Master route
$route['warehouse/index'] = 'Warehouse_cntrl/warehouse';

//Products Master
$route['product/index'] = 'Product_cntrl/products';

$route['product/view'] = 'Product_cntrl/products_view';

$route['product/update'] = 'Product_cntrl/products_update';

$route['product/addmore'] = 'Product_cntrl/product_add_more';

$route['product/scalable'] = 'product_cntrl/add_product_scalable';
$route['product/sequence'] = 'product_cntrl/product_scalable_sequence';

$route['product/faultyscalable'] = 'product_cntrl/product_faultyscalable_index';
$route['product/faultysequence'] = 'product_cntrl/faulty_scalable_sequence';
$route['product/faultyproducts'] = 'Product_cntrl/faulty_products_load';

$route['product/faultyview'] = 'Product_cntrl/products_faulty_view';
//category Master
$route['primarycategory/index'] = 'Category_cntrl/primary_category';

$route['secondarycategory/index'] = 'Category_cntrl/secondary_category';

//---Start---------Hospital--------------------------------------------------------------
$route['hospital/index'] = 'Hospital_cntrl/Load_Hospital';
$route['hospital/view'] = 'Hospital_cntrl/Load_Hospital_View_Record_VR';
$route['hospital/update'] = 'Hospital_cntrl/Load_Hospital_Edit_Record_ER';

$route['hospitalward/index'] = 'Hospital_cntrl/Load_Hospital_Ward_HW';
$route['hospitalcategory/index'] = 'Hospital_cntrl/Load_Hospital_Category_HCAT';
$route['hospitaldiscount/index'] = 'Hospital_cntrl/Load_Hospital_Discount_HDM1';

$route['hospitaldiscount/onchange_p_category'] ='Hospital_cntrl/onchange_p_category';
$route['hospitaldiscount/onchange_s_category'] ='Hospital_cntrl/onchange_s_category';
$route['hospitaldiscount/view'] = 'Hospital_cntrl/Load_Hospital_Discount_Modal_HDM_ADD';

$route['hospitaldiscount/update'] = 'Hospital_cntrl/Load_Hospital_Discount_Modal_HDM_UPDATE';
$route['hospitaldiscount/onchange_p_category_edit'] ='Hospital_cntrl/onchange_p_category_edit';
$route['hospitaldiscount/onchange_s_category_edit'] ='Hospital_cntrl/onchange_s_category_edit';

$route['hospitals']='Hospital_cntrl/Load_Hospital_Admin_LogIn_HAL';
$route['hospitals/autologin']='Hospital_cntrl/Auto_Login_Check_Point_HAL';
$route['hospitals/all_admin_notification']='Hospital_cntrl/all_admin_notification';
$route['hospitals/orderview']='Hospital_cntrl/Load_Hospital_Order_View';
$route['hospitals/profile']='Hospital_cntrl/Load_Hospital_User_Profile_LHU';
$route['hospitals/manageward']='Hospital_cntrl/Load_Hospital_Manage_Ward_LHMW';

$route['hospitals/adduser']='Hospital_cntrl/Load_Hospital_Add_User_AU';
$route['hospitals/updateuser']='Hospital_cntrl/Load_Hospital_User_Update_Record';
$route['hospitals/viewuser']='Hospital_cntrl/View_Hospital_UserWise_Cntrl';

$route['hospitals/view'] = 'Hospital_cntrl/Load_Hospital_View_Record_AU';
$route['hospitals/update'] = 'Hospital_cntrl/Load_Hospital_Edit_Record_AU';
$route['hospitalswards/autologin']='Hospital_cntrl/Auto_Login_Check_Point_Hospital_UserWise';
//---End---------Hospital--------------------------------------------------------------

//---Start---------Ward User-----------------------------------------------------------
$route['wards']='Warduser_cntrl/Load_Ward_LogIn';
$route['wards/autologin']='Warduser_cntrl/Auto_Login_Check_Point';
$route['wards/all_driver_notification']='Warduser_cntrl/all_driver_notification';
$route['wards/all_admin_notification']='Warduser_cntrl/all_admin_notification';

$route['wards/profile']='Warduser_cntrl/Load_Ward_User_Profile';
//------------------------------------------------------------------------
$route['wards/addorder']='Warduser_cntrl/Load_Ward_User_Add_Order';
$route['wards/orderlist']='Warduser_cntrl/Load_Ward_User_Order_List';
$route['wards/pendingorder']='Warduser_cntrl/Load_Ward_User_Order_Pending';
$route['wards/onrouteorder']='Warduser_cntrl/Load_Ward_User_Order_OnRoute';
$route['wards/onrentorder']='Warduser_cntrl/Load_Ward_User_Order_OnRent';

$route['wards/faultyorder']='Warduser_cntrl/Load_Ward_User_Order_Faulty';
$route['wards/onfaultyorder']='Warduser_cntrl/Load_Ward_User_Order_OnFaulty';
$route['wards/pickuporder']='Warduser_cntrl/Load_Ward_User_Order_Pickup';
$route['wards/onpickuporder']='Warduser_cntrl/Load_Ward_User_Order_OnPickup';

$route['wards/cancelorder']='Warduser_cntrl/Load_Ward_User_Order_Cancel';
$route['wards/draftorder']='Warduser_cntrl/Load_Ward_User_Order_Draft';
$route['wards/completeorder']='Warduser_cntrl/Load_Ward_User_Order_Completed';
$route['wards/falutyrequest']='Warduser_cntrl/Load_Ward_Faulty_Order_Request';

$route['wards/transferrequest']='Warduser_cntrl/Load_WardUser_Transfer_Request';
$route['wards/transferrequestview']='Warduser_cntrl/Ward_User_transfer_Request_View';

$route['wards/requestaccept']='Warduser_cntrl/Load_WardUser_Request_Accept';
$route['wards/myrequest']='Warduser_cntrl/Load_WardUser_MyRequest';

//------------------------------------------------------------------------
$route['wards/orderupdate']='Warduser_cntrl/Ward_User_Order_Update';
$route['wards/orderview']='Warduser_cntrl/Ward_User_Order_View';
$route['wards/orderviewfaulty']='Warduser_cntrl/Ward_User_Order_View_Faulty';

$route['wards/faultyupdate']='Warduser_cntrl/Ward_User_Order_Update_Faulty';

$route['warduser/index'] = 'Warduser_cntrl/Load_Ward_User_Index';
$route['warduser/view'] = 'Warduser_cntrl/Load_Ward_User_View';
$route['warduser/update'] = 'Warduser_cntrl/Load_Ward_User_Update';
$route['warduser/list'] = 'Warduser_cntrl/Load_Ward_User_List';

$route['warduser/onchange_hospital_dd'] = 'Warduser_cntrl/onchange_hospital_dd';
$route['warduser/onchange_hospital_dd_edit'] = 'Warduser_cntrl/onchange_hospital_dd_edit';
$route['warduser/orderpickup']='Warduser_cntrl/Ward_User_PickUp_Order';
//---End---------Ward User----------------------------------------------------------------

//---Start---------WareHouse Stock-----------------------------------------------------------
$route['warehousestock/index'] = 'Warehousestock_cntrl/Load_Warehouse_Stock_Index';
//$route['warehousestock/index'] = 'Serverside_cntrl/fetch_warehouse_stock_search_admin';
$route['warehousestock/view'] = 'Warehousestock_cntrl/View_Warehouse_Stock';
$route['warehousestock/stocktransfer'] = 'Warehousestock_cntrl/Load_Warehouse_Stock_Transfer';
//---End-----------WareHouse Stock-----------------------------------------------------------

//start driver
$route['driver/add']='Driver_cntrl/driver_user_add';
$route['driver/index'] ='Driver_cntrl/driver_view';
$route['driver/view'] ='Driver_cntrl/driver_single_view';
$route['driver/update'] ='Driver_cntrl/driver_edit_view';
$route['driver/location']='Driver_cntrl/driver_location';

//login after driver view

$route['driver_user']='Driver_cntrl/Load_Driver_LogIn';
$route['driver_user/autologin']='Driver_cntrl/Auto_Login_Check_Point';

$route['driver_user/profile']='Driver_cntrl/Load_Driver_User_Profile';
$route['driver_user/all_admin_notification']='Driver_cntrl/all_admin_notification';
$route['driver_user/all_driver_notification']='Driver_cntrl/all_driver_notification';

$route['driver_user/orderpending']='Driver_cntrl/Load_Driver_User_Order_Pending';
$route['driver_user/orderonroute']='Driver_cntrl/Load_Driver_User_Order_OnRoute';
$route['driver_user/completedelivery']='Driver_cntrl/Load_Driver_Completed_Delivery_Cntrl';

$route['driver_user/pendingview']='Driver_cntrl/Driver_User_Pending_Order_View';
$route['driver_user/detailview']='Driver_cntrl/Driver_User_OnRoute_Order_View';
$route['driver_user/detailviewwithsign']='Driver_cntrl/Driver_User_OnRoute_Order_View_Sign';
$route['driver_user/acceptorder']='Driver_cntrl/Driver_User_Accept_Order';

$route['driver_user/warehousestock']='Driver_cntrl/Load_Driver_Stock_Index';
$route['driver_user/warehousestockview'] = 'Driver_cntrl/Driver_Stock_Detail_View';

$route['driver_user/pendingpickup'] = 'Driver_cntrl/Load_Driver_Pending_Pickup_View';
$route['driver_user/mypickup'] = 'Driver_cntrl/Driver_My_PickUP_View';
$route['driver_user/mypickupview']='Driver_cntrl/Driver_User_MyPickup_Order_View';
$route['driver_user/completedpickup'] = 'Driver_cntrl/Load_Driver_Completed_Pickup_Cntrl';
$route['driver_user/pickuporder'] = 'Driver_cntrl/Driver_User_Pickup_Order';
//$route['driver_user/pickuaccept'] = 'Driver_cntrl/Pickup_Accept_by_Driver_Cntrl';

$route['driver_user/pendingfaulty'] = 'Driver_cntrl/Load_Driver_Pending_Faulty';
$route['driver_user/myfaulty'] = 'Driver_cntrl/Load_Driver_My_Faulty';
$route['driver_user/completedfaulty'] = 'Driver_cntrl/Load_Driver_Completed_Faulty';


$route['driver_user/faultyview']='Driver_cntrl/view_faulty_order';
$route['driver_user/orderview']='Driver_cntrl/driver_user_view_order';

$route['driver_user/checkfaulty']='Driver_cntrl/check_faulty_order';
$route['driver_user/completefaultyview']='Driver_cntrl/view_completed_faulty_order';
$route['driver_user/completedorderview']='Driver_cntrl/driver_user_completed_view_order';
$route['driver_user/onrentorder']='Driver_cntrl/Load_Driver_User_Order_onrent_all_order';

//end driver

//order start
$route['order/add']='Order_cntrl/add_order';
$route['order/index']='Order_cntrl/all_order';
$route['order/pendinglist']='Order_cntrl/pending_order';
$route['order/onroutelist']='Order_cntrl/onroute_order';
$route['order/onrentlist']='Order_cntrl/onrent_order';
$route['order/faultlist']='Order_cntrl/fault_order';
$route['order/onfaultlist']='Order_cntrl/onfault_order';
$route['order/pickuplist']='Order_cntrl/pickup_order';
$route['order/onpickuplist']='Order_cntrl/onpickup_order';
$route['order/cancellist']='Order_cntrl/cancel_order_data';
$route['order/draftlist']='Order_cntrl/draft_order_data';
$route['order/completedlist']='Order_cntrl/completed_order';
$route['order/view']='Order_cntrl/view_order';
$route['order/update']='Order_cntrl/edit_order';
$route['order/faultyview']='Order_cntrl/view_faulty_order';
$route['order/faultyupdate']='Order_cntrl/edit_faulty_order';
$route['order/invoice']='Order_cntrl/invoice_order';
$route['hospital/view_invoice']='Hospital_cntrl/view_invoice';

//xero sync url 
$route['xero/index']='Xero_Sync_cntrl/xero_index';


//report url
$route['report/delivery_or_pickup']='Report_cntrl/delivery_or_pickup_report';

$route['report/average_delivery_or_pickup_driver']='Report_cntrl/average_deliver_or_pickup_driver';
$route['report/faulty_report']='Report_cntrl/faulty_report';

$route['xero'] = 'Xero_Connect_cntrl/connect/';
$route['xero_connect_start'] = 'Xero_Connect_cntrl/xero_connect_start/';
$route['xero_connect_end'] = 'Xero_Connect_cntrl/xero_connect_end/';

$route['translate_uri_dashes'] = FALSE;


