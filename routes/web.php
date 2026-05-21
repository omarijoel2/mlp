<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Payments;
use App\Http\Controllers\Datatables;
use App\Http\Controllers\Callbacks;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', [Payments::class, 'index'])->name('home');
Route::get('/register/{shortcode}', [Payments::class, 'register']);
Route::get('/dashboard', [Payments::class, 'index']);
Route::post('/dashboard', [Payments::class, 'index2']);
Route::get('/shortcode', [Payments::class, 'shortcode']);
Route::get('/services', [Payments::class, 'services']);
Route::post('/signin', [LoginController::class, 'login']);
Route::get('/transaction', [Payments::class, 'transaction']);
Route::get('/grouptrans/{shortcode}', [Payments::class, 'checktrans']);
Route::get('/grouptrans/{shortcode}/{service}', [Payments::class, 'checktrans']);
Route::post('/alltrans', [Datatables::class, 'alltrans']);
Route::post('/shortcodetrans', [Datatables::class, 'get_trans_by_shortcode']);
Route::post('/servicetrans', [Datatables::class, 'get_trans_by_service']);
Auth::routes();
Route::get('/home', [Payments::class, 'index'])->name('home');
Route::post('/saveshortcode', [Payments::class, 'saveshortcode']);
Route::post('/editshortcode', [Payments::class, 'editshortcode']);
Route::post('/notify', [Payments::class, 'startnotification']);
Route::post('/addservice', [Payments::class, 'addservice']);
Route::post('/editservice', [Payments::class, 'editservice']);
Route::get('/users', function () {
    $data['user']    = \App\Models\Role::where('user_id', \Auth::User()->id)->where('access_name', 'users')->first();
    $data['userimg'] = \App\Models\Role::where('user_id', \Auth::User()->id)->where('access_name', 'thumbnail')->first();
    return view('admin.modules.users', $data);
})->middleware('auth');
Route::post('/get_users', [Datatables::class, 'get_users']);
Route::post('/adduser', [Payments::class, 'add_user']);
Route::post('/edituser', [Payments::class, 'edit_user']);
Route::post('/updaterecord', [Payments::class, 'updaterecord']);
Route::get('/c2btest', [Payments::class, 'c2btest']);
Route::middleware(['checkIp'])->group(function () {
    Route::post('/app/c2bvalidation', [Callbacks::class, 'C2BRequestValidation']);
    Route::post('/app/c2bconfirmation', [Callbacks::class, 'processC2BRequestConfirmation']);
});
Route::get('/email/send', [Callbacks::class, 'sendEmail']);
