<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;

class AjaxController extends Controller
{
    public function verifyCoupon($coupon){
        $coupon_data=Coupon::where('coupon', $coupon)->first();
        //default --> 0  not used
        //1 used;
        if($coupon_data && $coupon_data->status==0)
            return $coupon_data->status;
        else
            return $coupon_data->status;
    }
}
