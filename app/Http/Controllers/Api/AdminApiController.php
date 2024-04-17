<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Airport;
use App\Models\Location;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Helpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminApiController extends Controller
{
    public function login(Request $request)
    {
        if (! Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Invalid login details',
            ], 401);
        }

        $user = User::where('email', $request->email)->where('role', 'admin')->first();
        if (empty($user)) {
            return response()->json([
                'status' => '401',
                'msg' => 'User is not authorize to perform this action',
            ]);
        }
        $token = $user->createToken('auth_token', ['ability:admin'])->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function dashboard()
    {
        $data['loc_count'] = Location::count();
        $data['res_count'] = Reservation::count();
        $data['today_count'] = Reservation::whereDate('created_at', Carbon::today())->get()->count();
        $data['reservations'] = Reservation::with('user')->orderByDesc('reservations.id')->take(10)->get();

        return Helpers::sendSuccess('Dashboard Data', $data);
    }

    public function airports()
    {
        $data['airports'] = Airport::paginate(20);

        return Helpers::sendSuccess('Airports', $data);
    }

    public function locations()
    {
        $data['locations'] = Location::paginate(20);

        return Helpers::sendSuccess('Locations', $data);
    }

    public function airportEdit($id)
    {
        $data['airport'] = Airport::where('id', $id)->first();

        return Helpers::sendSuccess('Airport Data', $data);
    }

    public function airportUpdate($id, Request $request)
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

        return Helpers::sendSuccess('Airport Updated', $data);
    }

    public function reservations()
    {
        $data['reservations'] = Reservation::with('user')->orderByDesc('reservations.id')->get();

        return Helpers::sendSuccess('Reservations Data', $data);
    }

    public function customers()
    {
        $data['customers'] = User::where('role', 'user')->get();

        return Helpers::sendSuccess('Customers Data', $data);
    }
}
// public function locationEdit($id){
//     $data=Location::where('id', $id)->first();
//     return view('admin.location_edit', compact('data'));
// }

// public function locationUpdate($id, Request $request){
//     $cruise=false;
//     if($request->has('cruise')){
//         $cruise=true;
//     }
//     $data=Location::where('id', $id)->update(['cruise'=>$cruise]);
//     Session::flash('msg', "Location updated successfully!");
//     return redirect('admin/locations');
// }
