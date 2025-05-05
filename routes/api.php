<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AdminApiController;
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

Route::post('/login', [AdminApiController::class, 'login']);
//['middleware' => ['auth:sanctum','ability:admin']
Route::group(['middleware' => ['auth:sanctum']], function() {
    Route::get('dashboard', [AdminApiController::class, 'dashboard']);
    Route::get('airorts', [AdminApiController::class, 'airports']);
    Route::get('locations', [AdminApiController::class, 'locations']);
    Route::get('airport/{id}', [AdminApiController::class, 'airportEdit']);
    Route::get('reservations', [AdminApiController::class, 'reservations']);
    Route::get('customers', [AdminApiController::class, 'customers']);
    Route::post('airport/{id}', [AdminApiController::class, 'airportUpdate']);
});

Route::middleware(['throttle:3,10', 'honeypot'])->post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('forgot-password');