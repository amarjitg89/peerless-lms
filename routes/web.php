<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/* Route::get('/', function () {
    return view('welcome');
}); */

Route::get('/',[App\Http\Controllers\LoginController::class,'index']);
Route::post('/login',[App\Http\Controllers\LoginController::class,'auth'])->middleware('throttle:login');
Route::get('/logout',[App\Http\Controllers\LoginController::class,'logout']);
Route::get('/Pass',[App\Http\Controllers\LoginController::class,'Pass']);
Route::get('/docfetch',[App\Http\Controllers\ApiRequestController::class,'fetchDoctor']);

Route::middleware(['isLoggedin','disablebackbtn'])->group(function(){

    Route::get('/Home',[App\Http\Controllers\LoginController::class,'welcome']);

    Route::get('/Dashboard',[App\Http\Controllers\DashboardController::class,'index']);

    Route::get('/View-Contact',[App\Http\Controllers\LeadController::class,'contactform']);
    Route::post('/View-Contact',[App\Http\Controllers\LeadController::class,'contactform']);
    Route::get('/get_contact_data',[App\Http\Controllers\LeadController::class,'fetch_contact_data']);
    Route::post('/contact-call-log',[App\Http\Controllers\LeadController::class,'ins_contact_log']);
    Route::get('/prev-communication',[App\Http\Controllers\LeadController::class,'get_call_log']);
    Route::get('/get_contact_data_tieup',[App\Http\Controllers\LeadController::class,'fetch_contact_data_tieup']);


    Route::get('/View-Enquiry',[App\Http\Controllers\LeadController::class,'enquiryform']);
    Route::post('/View-Enquiry',[App\Http\Controllers\LeadController::class,'enquiryform']);

    Route::get('/View-International',[App\Http\Controllers\LeadController::class,'internationalform']);
    Route::post('/View-International',[App\Http\Controllers\LeadController::class,'internationalform']);

    Route::get('/View-Feedback',[App\Http\Controllers\LeadController::class,'feedbackform']);
    Route::post('/View-Feedback',[App\Http\Controllers\LeadController::class,'feedbackform']);

    Route::get('/View-Tieup',[App\Http\Controllers\LeadController::class,'tieupform']);
    Route::post('/View-Tieup',[App\Http\Controllers\LeadController::class,'tieupform']);


    Route::get('/View-Inpatient',[App\Http\Controllers\InpatientController::class,'index']);
    Route::post('/View-Inpatient',[App\Http\Controllers\InpatientController::class,'index']);
    Route::get('/get_bill_data',[App\Http\Controllers\InpatientController::class,'bill_data']);
    Route::get('/payment-history',[App\Http\Controllers\InpatientController::class,'payment_data']);


    Route::get('/View-Complete-Booking',[App\Http\Controllers\AppointmentController::class,'index']);
    Route::post('/View-Complete-Booking',[App\Http\Controllers\AppointmentController::class,'index']);
    Route::get('/View-Pending-Booking',[App\Http\Controllers\AppointmentController::class,'pending']);
    Route::post('/View-Pending-Booking',[App\Http\Controllers\AppointmentController::class,'pending']);
    Route::get('/get_incomplete_pay',[App\Http\Controllers\AppointmentController::class,'incomplete_pay']);
    Route::post('/update-payment',[App\Http\Controllers\AppointmentController::class,'incomplete_pay_status']);

    Route::get('/View-Appointment-Request',[App\Http\Controllers\AppointRequestController::class,'index']);
    Route::post('/View-Appointment-Request',[App\Http\Controllers\AppointRequestController::class,'index']);
    Route::post('/request-call-log',[App\Http\Controllers\AppointRequestController::class,'ins_contact_log']);
    Route::get('/prev-communication-request',[App\Http\Controllers\AppointRequestController::class,'get_call_log']);
    Route::get('/get_contact_data_request',[App\Http\Controllers\AppointRequestController::class,'fetch_contact_data_tieup']);

    Route::get('/View-Landing',[App\Http\Controllers\LandingController::class,'index']);
    Route::post('/View-Landing',[App\Http\Controllers\LandingController::class,'index']);
    Route::get('/get_landing_contact_data',[App\Http\Controllers\LandingController::class,'fetch_contact_data']);
    Route::get('/prev-communication_landing',[App\Http\Controllers\LandingController::class,'get_call_log']);
    Route::post('/contact-call-log',[App\Http\Controllers\LandingController::class,'ins_contact_log']);
    
});


