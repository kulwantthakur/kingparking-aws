<?php

use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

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

Auth::routes();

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
        Route::post('confirm', 'ReservationController@confirmReservation')->name('confirm');
        Route::post('confirm-booking', 'ParkingController@confirmReservation')->name('confirm-booking');

        //        Route::get('confirm', 'ReservationController@thankyou');
        //        Route::get('confirm-booking', 'ReservationController@thankyou');
    });
});

// Rate limit OTP and password reset routes
Route::middleware('throttle:10,10')->group(function () {
    Route::get('otp-login',  [UserController::class, 'otpLogin'])->name('otp.login');
    Route::post('otp-send', [UserController::class, 'sendOtp'])->name('otp.send');
    Route::post('otp-verify', [UserController::class, 'verifyOtp'])->name('otp.verify');
    
    // Password reset routes
    Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// Route::get('direct-update',  [UserController::class, 'directUpdate'])->name('direct.update');

//bundle reservation route
//Route::name('bundle.')->prefix('bundle')->group(function () {
//    Route::get('/', 'BundleController@reservation')->name('index');
//    Route::get('detail', 'BundleController@reservationDetails');
//    Route::get('summary', 'BundleController@reservationSummary');
//    Route::post('confirm', 'BundleController@confirmReservation');
//});

//review routes
Route::resource('reviews', ReviewController::class);
Route::get('location-reviews/{id}', 'ReviewController@reviewByLocationID');

//generate coupon routes
Route::get('generate-coupon/{limit}', 'cronJobController@coupon');
Route::get('verify-coupon/{coupon}', 'AjaxController@verifyCoupon');

//admin routes
require_once __DIR__.'/admin.php';

Route::get('{slug}', 'HomeController@openLink');
