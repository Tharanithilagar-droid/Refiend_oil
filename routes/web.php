<?php
date_default_timezone_set('Asia/Kolkata');
$today = \Carbon\Carbon::today()->format('Y-m-d');

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;


Route::post('/get_sub_category', [AdminController::class, 'get_sub_category']);

//Dams Project routes...
Route::get('/', 'AuthController@index');
Route::get('/login', 'AuthController@index');
Route::post('/chkuser', 'AuthController@chkuser');
Route::get('/index', 'AuthController@dashboard');
Route::get('/Dashboard', 'AuthController@Dashboard');

Route::get('/contect', 'AuthController@contect');

Route::get('/logout', 'AuthController@logout');
Route::get('/register', 'AuthController@register');
Route::get('/profile_edit{id}', 'AuthController@profile_edit');

Route::get('/edit_profile', 'AuthController@edit_profile');
Route::post('/profile_update', 'AuthController@profile_update');

///owner_details......
Route::get('/owner_details','AdminController@owner_details1');
// Route::get('/owner_add','AdminController@owner_add1');
// Route::post('/save_owner','AdminController@save_owner1');
///owner_next page-details
Route::get('/details{id}','AdminController@details');

///owner_next page
Route::get('/owners{id}','AdminController@owners1');

///partner_details......
Route::get('/partners{id}','AdminController@partners1');
///goodown_details......
Route::get('/goodowns{id}','AdminController@goodowns1');
///banks-details......
Route::get('/banks{id}','AdminController@banks1');
///Infrastructure-details......
Route::get('/infrastructures{id}','AdminController@infrastructures1');
///documents-details......
Route::get('/documents{id}','AdminController@documents1');
///currents-details......
Route::get('/currents_dealing{id}','AdminController@currents_dealing1');
///esignatures-details......
Route::get('/esignatures{id}','AdminController@esignatures1');
///photos-details......
Route::get('/photos{id}','AdminController@photos1');

///d-stock-disributor-details......
Route::get('/stock_distributor','AdminController@stock_distributor1');
Route::get('/edit_stock_distributor{id}','AdminController@edit_stock_distributor1');
Route::post('/update_stock_distributor', 'AdminController@update_stock_distributor1');
Route::get('/delete_stock_distributor{id}', 'AdminController@delete_stock_distributor1');
///d-stock-details......
Route::get('/stock_details{id}','AdminController@stock_details1');

///product
Route::get('/product','AdminController@product1');
Route::get('/add_product','AdminController@add_product1');
Route::post('/save_product','AdminController@save_product1');
Route::get('/edit_product{id}','AdminController@edit_product1');
Route::post('/updated_product', 'AdminController@updated_product');
Route::get('/delete_product{id}', 'AdminController@delete_product');

//login details
Route::get('/login_details','AdminController@login_details');

///RSM employee
Route::get('/filter_employee', 'AdminController@filter_employee');
Route::get('/employee','AdminController@employee1');
Route::get('/add_employee','AdminController@add_employee1');
Route::post('/save_employee','AdminController@save_employee1');
Route::get('/edit_employee{id}','AdminController@edit_employee1');
Route::post('/updated_employee', 'AdminController@updated_employee1');
Route::get('/delete_employee{id}', 'AdminController@delete_employee1');

//employee proof
Route::get('/employee_proof{id}','AdminController@employee_proof');
//employee proof
Route::get('/so_employee_proof{id}','SoController@so_employee_proof');
///SO employee
Route::get('/filter_sremployee', 'SoController@filter_sremployee');
Route::get('/so_login','SoController@so_login');
Route::get('/add_so_login','SoController@add_so_login');
Route::post('/save_so_login','SoController@save_so_login');
Route::get('/edit_so_login{id}','SoController@edit_so_login');
Route::post('/updated_soemployee', 'SoController@updated_soemployee');
Route::get('/delete_so_login{id}', 'SoController@delete_so_login');

//distributor..
Route::get('/distributor','AdminController@distributor1');

//d stock-claims....
Route::get('/claimes','AdminController@claimes1');
Route::get('/add_claims','AdminController@add_claims1');
Route::post('/save_claimes','AdminController@save_claimes');
Route::get('/edit_claims{id}', 'AdminController@edit_claims');
Route::post('/update_claims', 'AdminController@update_claims');
Route::get('/claim_delete{bid}', 'AdminController@claim_delete');
Route::get('/outlet_claim_delete{bid}', 'AdminController@outlet_claim_delete');
//d stock-scheme...
Route::get('/scheme','AdminController@scheme1');
Route::get('/add_scheme','AdminController@add_scheme1');
Route::post('/save_scheme','AdminController@save_scheme1');
Route::get('/edit_scheme{id}', 'AdminController@edit_scheme');
Route::post('/update_scheme', 'AdminController@update_scheme');
Route::get('/scheme_delete{id}', 'AdminController@scheme_delete1');

//d-orderlist
// Route::post('/datefillter','AdminController@datefillter');
Route::get('/orderlist','AdminController@orderlist1');
Route::get('/edit_orderlist{id}','AdminController@edit_orderlist1');
Route::post('/update_orderlist','AdminController@update_orderlist1');
Route::get('/delete_orderlist{id}', 'AdminController@delete_orderlist1');

///d-signature
Route::get('/signature','AdminController@signature1');

//d-stock detail
Route::get('/stock_detail','AdminController@stock_detail1');

//////....Outlet
//d-stock outlet
Route::get('/outlet','AdminController@outlet1');

//outlet order list
Route::get('/outlet_orderlist','AdminController@outlet_orderlist1');

Route::get('/rsm_leave_details','AdminController@rsm_leave_details');
Route::get('/approve_status','AdminController@approve_status');
Route::get('/not_approve_status','AdminController@not_approve_status');
//outlet claime
Route::get('/outlet_claime','AdminController@outlet_claime1');
Route::get('/outlet_claime_add','AdminController@outlet_claime_add');
Route::post('/save_outlet_claimes','AdminController@save_outlet_claimes');
//outlet scheme
Route::get('/outlet_scheme','AdminController@outlet_scheme1');

///outlet signature
Route::get('/outlet_signature','AdminController@outlet_signature1');

//team meeting
Route::get('/team','AdminController@team');
Route::get('/add_team','AdminController@add_team');
Route::post('/save_team','AdminController@save_team');
Route::get('/edit_team{id}','AdminController@edit_team');
Route::post('/updated_team','AdminController@updated_team');
Route::get('/delete_team{id}', 'AdminController@delete_team');
Route::get('/team_manage','AdminController@team_manage');

//punch
Route::get('/filter_punchin', 'AdminController@filter_punchin');
Route::get('/punchin','AdminController@punchin');
Route::get('/filter_sr_punchs', 'AdminController@filter_sr_punchs');
Route::get('/sr_punch','AdminController@sr_punch');
//Attandance
Route::get('/attandance','AdminController@attandance');
Route::get('/add_attandance','AdminController@add_attandance');
Route::post('/save_attendace','AdminController@save_attendace');
Route::get('/delete_Attendace{id}', 'AdminController@delete_Attendace');
//attandance_leave
Route::get('/attandance_leave','AdminController@attandance_leave');
Route::get('/add_leave','AdminController@add_leave');
Route::post('/save_leave','AdminController@save_leave');
Route::post('/approved', 'AdminController@approved');

//Reports Routes...
Route::get('/distributor_order_report','AdminController@distributor_order_report');
Route::get('/rsm_order_report','AdminController@rsm_order_report');

//(outlet)-distributor
Route::get('/outlet_detail','OutletController@outlet_detail');
Route::get('/outlet_distributor{id}','OutletController@outlet_distributor');
Route::get('/outlet_owner{id}','OutletController@outlet_owner');
Route::get('/outlet_image{id}','OutletController@outlet_image');
Route::get('/outlet_details{id}','OutletController@outlet_details');

//sr task assign
Route::get('/assign_srtask','AdminController@assign_srtask');

Route::post('/datefillter','AdminController@datefillter');
//district
Route::get('/district','AdminController@district');
Route::get('/add_district','AdminController@add_district');
Route::post('/save_district','AdminController@save_district');
Route::get('/delete_district{id}', 'AdminController@delete_district');

Route::post('/get_area', 'AdminController@get_area');
Route::post('/get_beat', 'AdminController@get_beat');

Route::post('/outlet_get_area', 'AdminController@outlet_get_area');
Route::post('/outlet_get_beat', 'AdminController@outlet_get_beat');
//area
Route::get('/area','AdminController@area');
Route::get('/add_area','AdminController@add_area');
Route::post('/save_area','AdminController@save_area');
Route::get('/area_delete{id}', 'AdminController@area_delete');
//rsm target assign
Route::get('/rsm_target_assign','AdminController@rsm_target_assign');
Route::get('/add_rsm_target','AdminController@add_rsm_target');
Route::post('/save_rsm_target','AdminController@save_rsm_target');
Route::get('/salary_slip','AdminController@salary_slip');
Route::get('/add_salary_slip','AdminController@add_salary_slip');
Route::post('/save_salary_slip','AdminController@save_salary_slip');
Route::get('/delete_salaryslip{id}', 'AdminController@delete_salaryslip');
Route::get('/rsm_target_deleted{id}', 'AdminController@rsm_target_deleted');
Route::get('/disributor_order_taking_list{id}', 'AdminController@disributor_order_taking_list');
Route::get('/outlete_order_taking_list{id}', 'AdminController@outlete_order_taking_list');
Route::get('/issue','AdminController@issue');





