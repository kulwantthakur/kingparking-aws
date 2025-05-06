<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airport;
use App\Models\Location;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->role == 'admin') {
            return redirect('admin/dashboard');
        } elseif (Auth::check() && Auth::user()->role == 'user') {
            return redirect('/');
        }

        return view('admin.login');
    }

    public function dashboard()
    {
        $loc_count = Location::count();
        $res_count = Reservation::count();
        $today_count = Reservation::whereDate('created_at', Carbon::today())->get()->count();
        $reservations = Reservation::with('user')->orderByDesc('reservations.id')->take(50)->get();

        return view('admin.dashboard', compact('loc_count', 'res_count', 'today_count', 'reservations'));
    }

    public function airports()
    {
        $data = Airport::paginate(20);

        return view('admin.airports', compact('data'));
    }

    public function locations()
    {
        $data = Location::paginate(20);

        return view('admin.locations', compact('data'));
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

    public function airportEdit($id)
    {
        $data = Airport::where('id', $id)->first();

        return view('admin.airport_edit', compact('data'));
    }

    public function airportUpdate($id, Request $request)
    {
        $cruise = false;
        if ($request->has('cruise')) {
            $cruise = true;
        }

        $data = Airport::where('id', $id)->update([
            'cruise' => $cruise,
            'title' => $request->title,
            'description' => $request->description,
            'h2' => $request->h2,
            'blog' => $request->blog,
            'meta_title' => $request->meta_title,
        ]);
        Session::flash('msg', 'Airport updated successfully!');

        return redirect('admin/airports');
    }

    public function reservations(Request $request)
    {
        $reservations = Reservation::with('user')
            ->when($request->filled('airport_id'), function ($query) use ($request) {
                return $query->where('reservations.location.airport_id', $request->airport_id);
            })
            ->when($request->filled('location_id'), function ($query) use ($request) {
                return $query->where('reservations.location_id', $request->location_id);
            })
            ->when($request->filled('check_in'), function ($query) use ($request) {
                $checkInDate = Carbon::createFromFormat('Y-m-d', $request->check_in)->startOfDay();

                return $query->where('check_in', '>=', $checkInDate);
            })
            ->when($request->filled('check_out'), function ($query) use ($request) {
                $checkOutDate = Carbon::createFromFormat('Y-m-d', $request->check_out)->endOfDay();

                return $query->where('check_out', '<=', $checkOutDate);
            })
            ->when($request->filled('month'), function ($query) use ($request) {
                $query->whereMonth('check_out', $request->month)
                    ->whereYear('check_out', Carbon::now()->year)
                    ->orderBy('reservations.check_out');

                return $query;
            })
            ->where(function ($query) use ($request) {
                if ($request->filled('status')) {
                    $status = $request->status === 'confirmed' ? 1 : 0;
                    $query->when($status === 1, function ($inQuery) use ($status) {
                        return $inQuery->where('status', $status);
                    });

                    return $query->where('status', $status);
                }

                return $query->whereIn('status', [0, 1]);
            })
            ->where('transaction_id', '!=', '')
            ->orderByDesc('reservations.id')
            ->paginate(50);

        $data['airports'] = Airport::all();
        $data['reservations'] = $reservations;
        $data['locations'] = Location::where('api_location', 0)->orderBy('name')->get();

        return view('admin.reservations', $data);
    }

    public function customers()
    {
        $data = User::where('role', 'user')->get();

        return view('admin.customers', compact('data'));
    }
}
