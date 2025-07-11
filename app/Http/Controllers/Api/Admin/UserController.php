<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\UserRequest;
use App\Models\Location;
use App\Models\UserLocation;

class UserController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        try {
            $search = request()->get('search');
            $user = User::query();

            if ($search) {
                $user->where('name', 'like', '%'.$search.'%')
                    ->orWhere('title', 'like', '%'.$search.'%');
            }
            if($request->has('type')){
                $type = $request->get('type');
                $user->role($type);
            }

            $locations = Location::where('api_location', 0)->get()->map(function($location) {
                return [
                    'id' => $location->id,
                    'name' => $location->name
                ];
            });
            

            $user = $user->with('roles')->latest()->paginate(500);

            $data = [
                'users' => $user,
                'locations' => $locations
            ];

            return $this->successResponse($data);
        } catch (\Exception $e) {
            Log::error('Error in fetching user listing. Exception: '.$e->getMessage());

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function store(UserRequest $request)
    {
        try {
            DB::beginTransaction();
            
            $payload = $request->validated();
            $payload['password'] = bcrypt($payload['password']);
            $payload['role'] = 'location-manager';

            $locations = collect($payload['locations'] ?? [])
            ->filter(function ($location) {
                return is_array($location) && !empty($location['id']);
            })->values();
            
            unset($payload['locations']);

            $user = User::create($payload);

            collect($locations)->each(function ($location) use ($user) {
                UserLocation::create([
                    'user_id'     => $user->id,
                    'location_id' => $location['id']
                ]);
            });            

            $user->assignRole('location-manager');

            DB::commit();

            return response()->json(['code' => 1, 'message' => 'User Created Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function show(User $user)
    {
        try {
            return $this->successResponse($user);
        } catch (\Exception $e) {
            report($e);
            return $this->badRequest(trans('views.generic.server_error'));    
        }
    }

    public function edit(User $user)
    {
        try {
            $locations = $user->locations()
            ->select('id', 'name')
            ->get()
            ->map(function ($location) {
                return [
                    'id'   => $location->id,
                    'name' => $location->name
                ];
            })->toArray();

            $userArray = $user->toArray();
            $userArray['locations'] = $locations;
    
            return $this->successResponse($userArray);
        } catch (\Exception $e) {
            report($e);
    
            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function update(UserRequest $request, User $user)
    {
        try {
            DB::beginTransaction();
    
            UserLocation::where('user_id', $user->id)->delete();
    
            $payload = $request->validated();
    
            if (!empty($payload['password'])) {
                $payload['password'] = bcrypt($payload['password']);
            } else {
                unset($payload['password']);
            }
    
            $locations = $payload['locations'] ?? [];
            unset($payload['locations']);
    
            $user->update($payload);
    
            collect($locations)->each(function ($location) use ($user) {
                UserLocation::create([
                    'user_id'     => $user->id,
                    'location_id' => $location['id']
                ]);
            });
    
            DB::commit();
    
            return $this->responseSuccess('User Updated Successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
    
            return $this->badRequest(trans('views.generic.server_error'));
        }
    }    

    public function destroy(User $user)
    {
        try {
            $user->delete();

            return $this->responseSuccess('User Deleted Successfully!');
        } catch (\Exception $e) {
            report($e);

            return $this->responseError($e->getMessage());
        }
    }
}
