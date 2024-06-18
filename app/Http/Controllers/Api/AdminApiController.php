<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Airport;
use App\Models\Location;
use App\Models\Reservation;
use App\Models\User;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Helpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminApiController extends Controller
{
    use ApiResponse;
    public function login(Request $request): object
    {
        // Attempt to authenticate the user
        if (!Auth::attempt($request->only('email', 'password'))) {
            return $this->errorResponse('Invalid login details', null, 401);
        }

        // Retrieve the authenticated user with admin role
        $user = User::where('email', $request->email)->where('role', 'admin')->first();

        // Check if the user is an admin
        if (empty($user)) {
            return $this->errorResponse('User is not authorized to perform this action', null, 401);
        }

        // Create a new token with admin abilities
        $token = $user->createToken('auth_token', ['ability:admin'])->plainTextToken;

        // Add token details to the user object
        $userData = $user->toArray();
        $userData['access_token'] = $token;
        $userData['token_type'] = 'Bearer';

        // Return a successful response with the token and user information
        return $this->successResponse('Login successful', ['user' => $userData]);
    }


    public function dashboard(): object
    {
        $allReservations = Reservation::with('user')
            ->orderByDesc('reservations.id')
            ->take(50)
            ->get();
        $allReservations = $allReservations->each(function ($reservation) {
            unset($reservation->reservation_data);
            unset($reservation->api_data);
        });

        $data = [
            'cards' => [
                'airports' => Airport::count(),
                'locations' =>Location::count(),
                'reservations' => Reservation::where('status', 1)->count(),
                'reservationLabLocation' => Location::where('api_location', 1)->get()->count()
            ],
            'reservations' => $allReservations
        ];

        return $this->successResponse('Dashboard Data', $data);
    }

    public function airports(): object
    {
        $data['airports'] = Airport::paginate(20);

        return $this->successResponse('Airports Data', $data);
    }

    public function locations(): object
    {
        $data['locations'] = Location::paginate(20);

        return $this->successResponse('Locations Data', $data);
    }

    public function airportEdit($id): object
    {
        $data['airport'] = Airport::where('id', $id)->first();

        return $this->successResponse('Airport Data', $data);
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

        return $this->successResponse('Airport Data', $data);
    }

    public function reservations(): object
    {
        $data['reservations'] = Reservation::with('user')->orderByDesc('reservations.id')->get();

        return $this->successResponse('Reservations Data', $data);
    }

    public function customers(): object
    {
        $data['customers'] = User::where('role', 'user')->get();

        return $this->successResponse('Customers Data', $data);
    }
}
