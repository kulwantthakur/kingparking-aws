<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airport;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AirportController extends Controller
{
    use ApiResponse;

    public function index()
    {
        try {
            $search = request()->get('search');
            $airport = Airport::query();

            if ($search) {
                $airport->where('name', 'like', '%'.$search.'%')
                    ->orWhere('title', 'like', '%'.$search.'%');
            }

            $airport = $airport->latest()->paginate(500);

            return $this->successResponse($airport);
        } catch (\Exception $e) {
            Log::error('Error in fetching airport listing. Exception: '.$e->getMessage());

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function store(Request $request)
    {
        try {

            $payload = $request->all();

            //            $validator = Validator::make($payload, AirportRequest::storeRules());
            //
            //            if ($validator->fails()) {
            //                return $this->badRequest($validator->errors()->first(), '');
            //            }

            DB::beginTransaction();

            Airport::create($payload);

            DB::commit();

            return response()->json(['code' => 1, 'message' => 'Airport Created Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function edit(Airport $airport)
    {
        try {
            $airportArray = $airport->toArray();
            $airportArray['cruise'] = $airportArray['cruise'] === 1 ? true : false;

            return $this->successResponse($airportArray);
        } catch (\Exception $e) {
            report($e);

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function update(Request $request, Airport $airport)
    {
        try {
            $payload = $request->all();

            //        $validator = Validator::make($payload, AirportRequest::updateRules($airport->id));
            //
            //        if ($validator->fails()) {
            //            return $this->badRequest($validator->errors()->first(), '');
            //        }
            DB::beginTransaction();

            $airport->update($payload);

            DB::commit();

            return $this->responseSuccess('Airport Updated Successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function destroy(Airport $airport)
    {
        try {
            $airport->delete();

            return $this->responseSuccess('Airport Deleted Successfully!');
        } catch (\Exception $e) {
            report($e);

            return $this->responseError($e->getMessage());
        }
    }
}
