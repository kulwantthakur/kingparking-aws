<?php

use App\Http\Controllers\Api\AdminApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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
Route::group(['middleware' => ['auth:sanctum'], 'prefix' => 'admin'], function () {
    Route::get('dashboard', [AdminApiController::class, 'dashboard']);
    Route::get('airorts', [AdminApiController::class, 'airports']);
    Route::get('locations', [AdminApiController::class, 'locations']);
    Route::get('airport/{id}', [AdminApiController::class, 'airportEdit']);
    Route::get('reservations', [AdminApiController::class, 'reservations']);
    Route::get('customers', [AdminApiController::class, 'customers']);
    Route::post('airport/{id}', [AdminApiController::class, 'airportUpdate']);
});
