<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function about(){
        return view('frontend.about');
    }

    public function termsConditions(){
        return view('frontend.terms_conditions');
    }

    public function privacy(){
        return view('frontend.privacy');
    }

    public function lowestPrice(){
        return view('frontend.lowest_price');
    }

    public function dedicatedSupport(){
        return view('frontend.dedicated_support');
    }

    public function reservationPolicy(){
        return view('frontend.reservation_policy');
    }

}
