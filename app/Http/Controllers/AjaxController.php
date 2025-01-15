<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

class AjaxController extends Controller
{
public function verifyCoupon($coupon, Request $request)
{
    try {
        $couponData = Coupon::where('coupon', $coupon)
        ->where('status', false)
        ->first();
        
        if (!$couponData || ($couponData->location_id && $couponData->location_id != $request->location_id)) {
            return true; // not found
        }

        return $couponData;
    } catch (\Throwable $th) {
        return true; // not found
    }
}

}
