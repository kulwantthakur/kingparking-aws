<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

Route::name('admin.')->prefix('admin')->group(function () {
    Route::get('getlocations', function () {
        Artisan::call('get:locations');
        Session::flash('msg', 'Locations synced successfully with reservation lab');

        return back();
    });

    Route::get('/', function (){
        return redirect()->away('https://admin.kingparking.us');
    });

    Route::get('/login', function (){
        return redirect()->away('https://admin.kingparking.us');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('dashboard', 'Admin\AdminController@dashboard');
        Route::resource('locations', 'Admin\LocationController');
        Route::get('updateSoldOut/{id}', 'Admin\LocationController@updateSoldOut')->name('updateSoldOut');
        Route::get('airports', 'Admin\AdminController@airports');
        Route::get('airport/{id}', 'Admin\AdminController@airportEdit');
        Route::post('airport/{id}', 'Admin\AdminController@airportUpdate');
        Route::get('reservations', 'Admin\AdminController@reservations');
        Route::get('customers', 'Admin\AdminController@customers');

        Route::prefix('reports')->group(function () {
            Route::get('reservations', 'Admin\ReportsController@reservations')->name('reports.reservations');
            Route::get('revenue', 'Admin\ReportsController@revenue')->name('reports.revenue');
            Route::post('generate-report', 'Admin\ReportsController@generateReport')->name('generate.report');
        });
        
    });

    //blog
    Route::resource('blogs', BlogController::class);
});
