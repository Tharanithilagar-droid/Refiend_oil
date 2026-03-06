<?php

use App\Http\Controllers\RetailController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

//Employees login
Route::post('/login', [ApiController::class, 'login']);

//Forgot...
Route::post('/forgot_otp', [ApiController::class, 'forgot_otp']);

//Change Password...
Route::post('/customer_password_change', [ApiController::class, 'customer_password_change']);

//show the single id...
Route::get('/employee/{id}/show',[ApiController::class,'employee_id']);

//update employee id... 
Route::post('/employee/{id}/update',[ApiController::class,'update']);

//Register distributor details...
Route::post('/register_distributor', [ApiController::class, 'register_distributor']);

//view distributor..
Route::post('/view_distibuterlist',[ApiController::class,'view_distibuterlist']);

//product list api 
Route::post('/product_list',[ApiController::class,'product_list']);

//save product order list api
Route::post('/distributor_order_taking',[ApiController::class,'distributor_order_taking']);
Route::post('/distributor_order_updating',[ApiController::class,'distributor_order_updating']);
Route::post('/distributor_order_updating_idget',[ApiController::class,'distributor_order_updating_idget']);
Route::post('/distributor_conform_order_idget',[ApiController::class,'distributor_conform_order_idget']);
Route::post('/distributor_order_signature_idget',[ApiController::class,'distributor_order_signature_idget']);
Route::post('/distributor_conform_pdf_idget',[ApiController::class,'distributor_conform_pdf_idget']);

Route::post('/distributor_order_taking_list',[ApiController::class,'distributor_order_taking_list']);
Route::post('/distributor_order_signature',[ApiController::class,'distributor_order_signature']);
Route::post('/distributor_conform_order',[ApiController::class,'distributor_conform_order']);
Route::post('/distributor_conform_pdf',[ApiController::class,'distributor_conform_pdf']);

Route::post('/distributor_stockorder_taking',[ApiController::class,'distributor_stockorder_taking']);
Route::post('/distributor_stockorder_taking_list',[ApiController::class,'distributor_stockorder_taking_list']);
Route::post('/distributor_stockconform_order',[ApiController::class,'distributor_stockconform_order']);
Route::post('/distributor_stockorder_image',[ApiController::class,'distributor_stockorder_image']);
Route::post('/distributor_stockorder_pdf',[ApiController::class,'distributor_stockorder_pdf']);
Route::post('/distributor_stockorder_signature',[ApiController::class,'distributor_stockorder_signature']);

Route::post('/outlet_order_taking',[ApiController::class,'outlet_order_taking']);
Route::post('/outlet_order_taking_list',[ApiController::class,'outlet_order_taking_list']);
Route::post('/outlet_order_taking_updating',[ApiController::class,'outlet_order_taking_updating']);
Route::post('/outlet_order_taking_signatures',[ApiController::class,'outlet_order_taking_signatures']);
Route::post('/outlet_conform_order',[ApiController::class,'outlet_conform_order']);
Route::post('/outlet_conform_pdf',[ApiController::class,'outlet_conform_pdf']);
//save product stock list api
Route::post('/distributor_stock_update',[ApiController::class,'distributor_stock_update']);


//assign sr beat list
Route::get('/beat_no_list',[ApiController::class,'beat_no_list']);

//assign sr distributor list
Route::get('/distributor_list',[ApiController::class,'distributor_list']);

//SR task assign
Route::post('/assign_sr_task',[ApiController::class,'assign_sr_task']);

//Edit SR task assign
Route::post('/sr_employees_idget',[ApiController::class,'sr_employees_idget']);

Route::post('/update_sr_employee_task',[ApiController::class,'update_sr_employee_task']);

//delete SR task assign
Route::post('/delete_sr_employee_task',[ApiController::class,'delete_sr_employee_task']);

//active distributor
Route::post('/active_distributor',[ApiController::class,'active_distributor']);

//distributor details..
Route::post('/distributor_detail', [ApiController::class, 'distributor_detail']);

//outlet-distributor api
Route::post('/register_outlet_distributor', [ApiController::class, 'register_outlet_distributor']);

//beat_list
Route::post('/beat_list',[ApiController::class,'beat_list']);

//punchin
Route::post('/punchin',[ApiController::class,'punchin']);

//punchin out
Route::post('/punch_out',[ApiController::class,'punch_out']);

///attendance
Route::post('/attendance', [ApiController::class, 'attendance']);

//leave apply..
Route::post('/leave_apply', [ApiController::class, 'leave_apply']);

//sr outlet onbord..
Route::post('/sr_outlet_onboard', [ApiController::class, 'sr_outlet_onboard']);
Route::post('/sr_outlet_onboard_idget', [ApiController::class, 'sr_outlet_onboard_idget']);
Route::post('/sr_outlet_onboard_edit', [ApiController::class, 'sr_outlet_onboard_edit']);




Route::get('/scheme', [ApiController::class, 'scheme']);
Route::get('/district', [ApiController::class, 'district']);
Route::post('/area', [ApiController::class, 'area']);
Route::post('/claime_search', [ApiController::class, 'claime_search']);
Route::post('/outlet_order_taking', [ApiController::class, 'outlet_order_taking']);
Route::post('/view_bills', [ApiController::class, 'view_bills']);
Route::post('/rsm_notification_list', [ApiController::class, 'rsm_notification_list']);
Route::post('/sr_employees_list', [ApiController::class, 'sr_employees_list']);

//Edit Rsm distributor...

Route::post('/owner_edit', [ApiController::class, 'owner_edit']);
Route::post('/partner_edit', [ApiController::class, 'partner_edit']);
Route::post('/goodown_edit', [ApiController::class, 'goodown_edit']);
Route::post('/bank_edit', [ApiController::class, 'bank_edit']);
Route::post('/infrastructure_edit', [ApiController::class, 'infrastructure_edit']);
Route::post('/documents_edit', [ApiController::class, 'documents_edit']);
Route::post('/current_dealing_edit', [ApiController::class, 'current_dealing_edit']);
Route::post('/e_signature_edit', [ApiController::class, 'e_signature_edit']);
Route::post('/photos_edit', [ApiController::class, 'photos_edit']);
Route::post('/meeting_notifications', [ApiController::class, 'meeting_notifications']);
Route::post('/login_history',[ApiController::class,'login_history']);
Route::post('/employees_attendance',[ApiController::class,'employees_attendance']);
Route::post('/attendanceSummary',[ApiController::class,'attendanceSummary']);
Route::post('/leave_history',[ApiController::class,'leave_history']);

//profile-edit
Route::post('/edit_profile_idget', [ApiController::class, 'edit_profile_idget']);
Route::post('/edit_profile', [ApiController::class, 'edit_profile']);
Route::post('/edit_bank_idget', [ApiController::class, 'edit_bank_idget']);
Route::post('/edit_bank', [ApiController::class, 'edit_bank']);
Route::post('/raise_issue', [ApiController::class, 'raise_issue']);
Route::post('/sr_meeting', [ApiController::class, 'sr_meeting']);
Route::get('/sr_meeting_list', [ApiController::class, 'sr_meeting_list']);
Route::post('/working_status', [ApiController::class, 'working_status']);
Route::post('/team_details', [ApiController::class, 'team_details']);
Route::get('/sr_leave_list', [ApiController::class, 'sr_leave_list']);
Route::get('/sr_leave_team', [ApiController::class, 'sr_leave_team']);
Route::post('/sr_team_leave_request', [ApiController::class, 'sr_team_leave_request']);
Route::post('/sr_team_leave_request_updated', [ApiController::class, 'sr_team_leave_request_updated']);
Route::post('/sales_team', [ApiController::class, 'sales_team']);
Route::post('/sales_team_reports', [ApiController::class, 'sales_team_reports']);
Route::post('/sr_member', [ApiController::class, 'sr_member']);
Route::post('/rsm_daily_reports', [ApiController::class, 'rsm_daily_reports']);
Route::post('/rsm_outlet_order_list', [ApiController::class, 'rsm_outlet_order_list']);
Route::post('/salary_slip', [ApiController::class, 'salary_slip']);
Route::post('/rsm_sales_order_list', [ApiController::class, 'rsm_sales_order_list']);
Route::post('/active_outlet', [ApiController::class, 'active_outlet']);
Route::post('/target_outlet_count', [ApiController::class, 'target_outlet_count']);

Route::post('/sr_list', [ApiController::class, 'sr_list']);



Route::post('/product', [ApiController::class, 'product']);