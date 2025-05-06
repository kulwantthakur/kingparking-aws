<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Admin\AdminApiController;
use App\Http\Controllers\Api\Admin\AirportController;
use App\Http\Controllers\Api\Admin\BlogController;
use App\Http\Controllers\Api\Admin\LocationController;
use App\Http\Controllers\Api\Admin\ReservationController;
use App\Http\Controllers\Api\Admin\CouponController;
use App\Http\Controllers\Api\LookupController;
use App\Http\Controllers\Api\Admin\UserController;
use App\Http\Controllers\Auth\ForgotPasswordController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::post('admin/login', [AdminApiController::class, 'login']);
//['middleware' => ['auth:sanctum','ability:admin']
Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::group(['prefix' => 'admin'], function () {
        Route::get('dashboard', [AdminApiController::class, 'dashboard']);
        Route::resource('airports', AirportController::class);
        Route::resource('locations', LocationController::class);
        Route::resource('reservations', ReservationController::class);
        Route::resource('blogs', BlogController::class);
        Route::resource('coupons', CouponController::class);
        Route::resource('users', UserController::class);

        Route::get('get-customers', [AdminApiController::class, 'getCustomers']);

        Route::get('airport/{id}', [AdminApiController::class, 'airportEdit']);
        Route::get('customers', [AdminApiController::class, 'customers']);
        Route::post('airport/{id}', [AdminApiController::class, 'airportUpdate']);
    });
    Route::get('get-lookups/{lookup}', [LookupController::class, 'index'])->name('get-lookups');
});

Route::middleware([
    'throttle:3,10', // Rate limit: 3 requests per 10 minutes
    'honeypot', // Honeypot protection
    'throttle:ip,60,1', // IP-based rate limiting: 60 requests per minute
    'validate.forgot.password', // Custom validation middleware
    'csrf' // CSRF protection
])->post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('forgot-password');