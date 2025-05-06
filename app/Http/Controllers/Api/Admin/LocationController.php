<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LocationController extends Controller
{
    use ApiResponse;

    public function index()
    {
        try {
            $search = request()->get('search');
            $location = Location::query();

            $location = $location->with('airport');

            if ($search) {
                $location->where('name', 'like', '%'.$search.'%')
                    ->orWhere('city', 'like', '%'.$search.'%')
                    ->orWhere('address', 'like', '%'.$search.'%')
                    ->orWhereHas('airport', function ($query) use ($search) {
                        $query->where('name', 'like', '%'.$search.'%')
                            ->orWhere('city', 'like', '%'.$search.'%');
                    });
            }

            $location->filterByUserLocation(auth()->user(), 'id');

            $location->orderBy('api_location');

            $location = $location->latest()->paginate(1000);

            return $this->successResponse($location);
        } catch (\Exception $e) {
            Log::error('Error in fetching Location listing. Exception: '.$e->getMessage());

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function store()
    {
        try {
            DB::beginTransaction();

            $payload = request()->all();

            //            $validator = Validator::make($payload, RequiredDocumentRequest::storeRules());
            //
            //            if ($validator->fails()) {
            //                return $this->badRequestResponse($validator->errors()->first(), '');
            //            }

            Location::create($payload);

            DB::commit();

            return response()->json(['code' => 1, 'message' => 'Location Created Successfully!']);
        } catch (\Exception $e) {

            DB::rollBack();
            report($e);
            Log::error('Error in saving Location. Exception: '.$e->getMessage());

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function edit(Location $location)
    {
        try {
            $location = $location->toArray();
            $location['sold_out'] = $location['sold_out'] == 1;
            $location['airport_id'] = $location['airport_id'] == 0 ? 'Select Airport' : $location['airport_id'];
            return $this->successResponse($location);
        } catch (\Exception $e) {
            Log::error('Error in editing Location. Exception: '.$e->getMessage());

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function update(Request $request, Location $location)
    {
        try {
            $payload = request()->all();

            //            $validator = Validator::make($payload, LocationRequest::updateRules($location['id']));
            //
            //            if ($validator->fails()) {
            //                return $this->badRequest($validator->errors()->first(), '');
            //            }

            $location->update($payload);

            return response()->json(['code' => 1, 'message' => 'Location Updated Successfully!']);
        } catch (\Exception $e) {
            Log::error('Error in saving Location. Exception: '.$e->getMessage());

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function destroy(Location $location)
    {
        try {
            $location->delete();
        } catch (Exception $e) {
            report($e);
            Log::error('Error in delete Location: '.$e->getMessage());

            return $this->errorResponse('Error in Location Delete');
        }

        return $this->badRequest(trans('views.generic.server_error'));
    }
}
