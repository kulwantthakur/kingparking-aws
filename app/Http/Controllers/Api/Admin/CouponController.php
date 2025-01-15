<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CouponController extends Controller
{
    use ApiResponse;

    public function index()
    {
        try {
            $search = request()->get('search');
            $coupon = Coupon::query();

            $coupon->with('reservation:id,reservation_number');

            if ($search) {
                $coupon->where('coupon', 'like', '%'.$search.'%')
                ->orWhereHas('reservation', function ($q) use ($search) {
                    $q->where('reservation_number', 'like', '%'.$search.'%');
                });
            }

            $coupon = $coupon->latest()->paginate(5000);

            return $this->successResponse($coupon);
        } catch (\Exception $e) {
            Log::error('Error in fetching coupon listing. Exception: '.$e->getMessage());

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function edit(Coupon $coupon)
    {
        try {
            $dataArray = $coupon->toArray();
            return $this->successResponse($dataArray);
        } catch (\Exception $e) {
            report($e);

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function update(Request $request, Coupon $coupon)
    {
        try {
            $payload = $request->all();

            //        $validator = Validator::make($payload, CouponRequest::updateRules($coupon->id));
            //
            //        if ($validator->fails()) {
            //            return $this->badRequest($validator->errors()->first(), '');
            //        }
            DB::beginTransaction();

            $coupon->update($payload);

            DB::commit();

            return $this->responseSuccess('Coupon Updated Successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function destroy(Coupon $coupon)
    {
        try {
            $coupon->delete();

            return $this->responseSuccess('Coupon Deleted Successfully!');
        } catch (\Exception $e) {
            report($e);

            return $this->responseError($e->getMessage());
        }
    }
}
