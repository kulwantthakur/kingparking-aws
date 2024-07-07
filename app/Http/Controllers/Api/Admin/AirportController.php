<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airport;
use App\Traits\ApiResponse;
use Exception;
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
                $airport->where('name', 'like', '%' . $search . '%')
                    ->orWhere('title', 'like', '%' . $search . '%');
            }

            $airport = $airport->latest()->paginate(500);

            return $this->successResponse($airport);
        } catch (\Exception $e) {
            Log::error('Error in fetching airport listing. Exception: ' . $e->getMessage());

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function formatPayload($payload) {
        return $payload;
    }

    public function store()
    {
        try {
            DB::beginTransaction();

            $payload = $this->formatPayload(request()->all());

//            $validator = Validator::make($payload, RequiredDocumentRequest::storeRules());
//
//            if ($validator->fails()) {
//                return $this->badRequestResponse($validator->errors()->first(), '');
//            }

            Airport::create($payload);

            DB::commit();
            return response()->json(['code' => 1, 'message' => 'Airport Created Successfully!']);
        } catch (\Exception $e) {

            DB::rollBack();
            report($e);
            Log::error('Error in saving airport. Exception: ' . $e->getMessage());

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function edit(Airport $airport)
    {
        try {
            $airport = $airport->toArray();

            return $this->successResponse($airport);
        } catch (\Exception $e) {
            Log::error('Error in editing airport. Exception: ' . $e->getMessage());

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function update(Request $request, Airport $airport)
    {
        try {
            $payload = $this->formatPayload(request()->all());

//            $validator = Validator::make($payload, AirportRequest::updateRules($airport['id']));
//
//            if ($validator->fails()) {
//                return $this->badRequest($validator->errors()->first(), '');
//            }

            $airport->update($payload);

            return response()->json(['code' => 1, 'message' => 'Airport Updated Successfully!']);
        } catch (\Exception $e) {
            Log::error('Error in saving airport. Exception: ' . $e->getMessage());

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function destroy(Airport $airport)
    {
        try {
            $airport->delete();
        } catch (Exception $e) {
            report($e);
            Log::error('Error in delete airport: ' . $e->getMessage());
            return $this->errorResponse('Error in Airport Delete');
        }

        return $this->badRequest(trans('views.generic.server_error'));
    }
}
