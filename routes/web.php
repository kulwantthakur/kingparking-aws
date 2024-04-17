<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

//temp route
Route::get('migrate', function () {
    Artisan::call('migrate');
    echo 'migrated...';
});
Route::get('clear', function () {
    Artisan::call('optimize:clear');

    return 'cleared';
});

Route::get('/test', 'HomeController@test');
//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
//temp route end

Auth::routes();
//Route::get('login', 'UserController@join')->name('login');
//Route::get('register', 'UserController@join')->name('register');

Route::get('/', 'HomeController@index')->name('home');
Route::get('about', 'FrontendController@about');
Route::get('privacy', 'FrontendController@privacy');
Route::get('terms-conditions', 'FrontendController@termsConditions');

Route::get('low-price', 'FrontendController@lowestPrice');
Route::get('dedicated-support', 'FrontendController@dedicatedSupport');
Route::get('reservation-policy', 'FrontendController@reservationPolicy');

Route::get('guest', 'ReservationController@guest');
Route::get('remove_guest_mode', 'ReservationController@removeGuestMode');
Route::post('cancel/{id}', 'ReservationController@cancel');
Route::get('thankyou', 'ReservationController@thankyou')->name('thank_you');
Route::get('get-reviews', 'cronJobController@getReviews');
Route::get('generate-airport-slug', 'cronJobController@generateAirportSlug');
Route::get('generate-location-slug', 'cronJobController@generateLocationSlug');

Route::get('update-airport-slug', 'cronJobController@updateAirportSlug');
Route::get('get-latest-locations', 'cronJobController@getLatestLocations');

Route::post('cancel-parking/{id}', 'ParkingController@cancel');

Route::get('test', 'HomeController@test');

//admin route
//Route::group(['middleware' => ['auth', 'admin'], 'prefix' => 'admin'], function () {});
Route::name('admin.')->prefix('admin')->group(function () {
    Route::get('getlocations', function () {
        Artisan::call('get:locations');
        Session::flash('msg', 'Locations synced successfully with reservation lab');

        return back();
    });

    Route::get('/', 'Admin\AdminController@showLogin');
    Route::get('login', 'Admin\AdminController@showLogin');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('dashboard', 'Admin\AdminController@dashboard');
        Route::resource('locations', 'Admin\LocationController');
        Route::get('updateSoldOut/{id}', 'Admin\LocationController@updateSoldOut')->name('updateSoldOut');
        Route::get('airports', 'Admin\AdminController@airports');
        Route::get('airport/{id}', 'Admin\AdminController@airportEdit');
        Route::post('airport/{id}', 'Admin\AdminController@airportUpdate');
        Route::get('reservations', 'Admin\AdminController@reservations');
        Route::get('customers', 'Admin\AdminController@customers');
    });

    //blog
    Route::resource('blogs', BlogController::class);
});

Route::get('blogs', 'BlogController@all')->name('blogs.all');
Route::get('blogs/{blog}', 'BlogController@show')->name('blogs.show');

//user route
Route::middleware(['auth'])->group(function () {
    //Route::get('edit/{id}', 'ReservationController@cancel');
    Route::get('profile', 'UserController@profile');
    Route::post('profile/update', 'UserController@update');
    Route::post('update-password', 'UserController@updatePassword');
});

//parking route
Route::name('reservation.')->prefix('reservation')->group(function () {
    Route::get('/', 'ReservationController@reservation')->name('index');
    Route::get('detail', 'ReservationController@reservationDetails');
    Route::get('summary', 'ReservationController@reservationSummary');

    Route::get('cancel/{id}', 'ReservationController@cancelReservation');
    Route::get('manage/{id}', 'ReservationController@manageReservation')->name('manage');
    Route::get('manage-parking/{id}', 'ParkingController@manageReservation')->name('manage-parking');
    Route::post('availability', 'ReservationController@availability')->name('availability');
    Route::post('update', 'ReservationController@update')->name('update');
    Route::get('update-time', 'ReservationController@updateDateTime');

    //own location routes
    Route::get('parking-detail', 'ParkingController@parkingDetail')->name('parking-detail');
    Route::get('parking', 'ParkingController@parkingSummary');
    Route::get('update-datetime', 'ParkingController@updateDateTime');
    Route::get('cancel-parking/{id}', 'ParkingController@cancelReservation')->name('cancel-parking');
    Route::post('parking-availability', 'ParkingController@availability')->name('parking.availability');
    Route::post('parking-update', 'ParkingController@update')->name('parking.update');

    //common route
    Route::middleware('throttle:20,1')->group(function () {
        Route::post('confirm', 'ReservationController@confirmReservation');
        Route::post('confirm-booking', 'ParkingController@confirmReservation');
    });
});

//bundle reservation route
Route::name('bundle.')->prefix('bundle')->group(function () {
    Route::get('/', 'BundleController@reservation')->name('index');
    Route::get('detail', 'BundleController@reservationDetails');
    Route::get('summary', 'BundleController@reservationSummary');
    Route::post('confirm', 'BundleController@confirmReservation');
});

//review routes
Route::resource('reviews', ReviewController::class);
Route::get('location-reviews/{id}', 'ReviewController@reviewByLocationID');

//generate coupon codes
Route::get('generate-coupon/{limit}', 'cronJobController@coupon');
Route::get('verify-coupon/{coupon}', 'AjaxController@verifyCoupon');

Route::get('{slug}', 'HomeController@openLink');
