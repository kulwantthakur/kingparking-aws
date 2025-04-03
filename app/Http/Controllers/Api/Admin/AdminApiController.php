<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airport;
use App\Models\Location;
use App\Models\Reservation;
use App\Models\User;
use App\Traits\ApiResponse;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminApiController extends Controller
{
    use ApiResponse;

    public function login(Request $request): object
    {
        // Attempt to authenticate the user
        if (! Auth::attempt($request->only('email', 'password'))) {
            return $this->errorResponse(null, 'Invalid login details', 401);
        }

        // Retrieve the authenticated user with admin role
        $user = User::where('email', $request->email)
        ->where(function ($query) {
            $query->where('role', 'admin')
                ->orWhere('role', 'location-manager');
        })
        ->first();

        // Check if the user is an admin
        if (empty($user)) {
            return $this->errorResponse(null, 'User is not authorized to perform this action', 401);
        }

        // Create a new token with admin abilities
        $token = $user->createToken('auth_token', ['ability:admin'])->plainTextToken;

        // Add token details to the user object
        $userData = $user->toArray();
        $userData['access_token'] = $token;
        $userData['token_type'] = 'Bearer';

        $user->load(['roles', 'permissions']);

        $userData['roles'] = $user->roles->pluck('name');
        $userData['permissions'] = $user->getAllPermissions()->pluck('name')->toArray();

        // Return a successful response with the token and user information
        return $this->successResponse($userData);
    }

    public function dashboard()
    {
        $user = auth()->user();

        $allReservations = Reservation::with('user')
            ->filterByUserLocation($user)
            ->orderByDesc('id')
            ->take(50)
            ->get();

        $allReservations->each(function ($reservation) {
            unset($reservation->reservation_data, $reservation->api_data);
        });

        $data = [
            'cards' => [
                'airports'              => Airport::count(),
                'locations'             => Location::count(),
                'reservations'          => Reservation::where('status', 1)->count(),
                'reservationLabLocation'=> Location::where('api_location', 1)->count(),
            ],
            'reservations' => $allReservations,
        ];

        return $this->successResponse($data);
    }

    public function airports(): object
    {
        $this->authorize('view', Airport::class);

        $data['airports'] = Airport::paginate(20);

        return $this->successResponse($data);
    }

    public function locations(): object
    {
        $this->authorize('view', Location::class);
        $data['locations'] = Location::paginate(20);

        return $this->successResponse($data);
    }

    public function airportEdit($id): object
    {
        $data['airport'] = Airport::where('id', $id)->first();

        return $this->successResponse($data);
    }

    public function airportUpdate($id, Request $request): object
    {
        $cruise = false;
        if ($request->has('cruise')) {
            $cruise = true;
        }
        $update = Airport::where('id', $id)->update(['cruise' => $cruise]);
        if ($update) {
            $data['msg'] = 'Airport updated successfully!';
        } else {
            $data['msg'] = 'Failed to update!';
        }

        return $this->successResponse($data);
    }

    public function reservations(): object
    {
        $this->authorize('view', Reservation::class);

        $data['reservations'] = Reservation::with('user')->orderByDesc('reservations.id')->get();

        return $this->successResponse($data);
    }

    public function customers(): object
    {
        $this->authorize('viewCustomer', User::class);

        $data['customers'] = User::where('role', 'user')->get();

        return $this->successResponse($data);
    }

    public function getCustomers(Request $request): object
    {
        try {
            $search = request()->get('search');
            $customers = User::query();

            $customers->where('role', 'user');

            if ($search) {
                $customers->where('first_name', 'like', '%'.$search.'%')
                    ->orWhere('last_name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%')
                    ->orWhere('address', 'like', '%'.$search.'%')
                    ->orWhere(DB::raw("CONCAT(first_name, ' ', last_name)"), 'like', '%'.$search.'%');
            }

            $customers = $customers->latest()->paginate(5000);

            return $this->successResponse($customers);
        } catch (\Exception $e) {

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }
}
