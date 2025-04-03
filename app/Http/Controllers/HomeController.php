<?php

namespace App\Http\Controllers;

use App\Helper\ApiHelper;
use App\Models\Airport;
use App\Models\Location;
use App\Models\Reservation;
use App\Traits\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
    use Payment;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        Log::info('Home Landing Url: '.url()->full());
        if (Auth::check() && Auth::user()->role == 'admin') {
            return redirect('admin/dashboard');
        }
        $airports = $this->getAirports();
        $data['airport'] = $airports->where('cruise', false);
        $data['cruise_port'] = $airports->where('cruise', true);
        $data['airports'] = $airports;

        return view('home', $data);
    }

    public function getAirports()
    {
        return \Cache::remember('airports', now()->addDays(15), function () {
            return Airport::orderBy('name')->get();
        });
    }

    public function openLink($slug)
    {
        try {
            Log::info('Slug Landing Url: '.url()->full());
            $airport = Airport::where('slug', $slug)->first();

            if (is_null($airport)) {
                $location = Location::where('slug', $slug)->firstOrFail();
                if ($location && $location->api_location == 0) {
                    $data['location'] = $location;

                    return view('reservation.parking-detail', $data);
                }
            }

            $cruise = 0;
            $title = '';
            $description = '';
            $metaTitle = '';
            if ($airport) {
                $cruise = $airport->cruise;
                $title = $airport->title;
                $description = $airport->description;
                $metaTitle = $airport->meta_title;
            }
            $airports = Airport::where('cruise', $cruise)->orderBy('name')->get();

            //for date picker to select on load
            $min = (date('i') < 30) ? '30' : '00';
            //api requirement
            $check_in_time = date('H').':'.$min;
            $check_out_time = date('H:i', strtotime('+2 hour', strtotime($check_in_time)));

            $from = Carbon::now()->addDays(7)->format('Y-m-d').' '.$check_in_time.':00';
            $to = Carbon::now()->addDays(12)->format('Y-m-d').' '.$check_out_time.':00';

            $api_locations = [];
            if ($airport->hide_locations == null) {
                $api_locations = ApiHelper::availableLocations($airport->id, $from, $to, 'parking');
            }
            //$data = Location::where('airport_id', $airport->id)->get();
            if (isset($api_locations->status_code)) {
                Session::flash('msg', ['error', $api_locations->message]);
                if (! empty($api_locations->errors)) {
                    return back()->withErrors($api_locations->errors);
                }
                $api_locations = [];

                return back();
            }

            $data['title'] = $title;
            $data['description'] = $description;
            $data['meta_title'] = $metaTitle;
            $data['api_locations'] = $api_locations;
            $data['locations'] = Location::where('airport_id', $airport->id)
//                ->where('sold_out', 0)
                ->where('api_location', 0)
                ->get();

            $data['check_in_time'] = $check_in_time;
            $data['check_out_time'] = $check_out_time;
            $data['airports'] = $airports;
            $data['airport'] = $airport;

            return view('reservation.index', $data);
        } catch (\Exception $e) {
            Log::info('slug Exception: '.$e->getMessage().' on Line: '.$e->getLine());
            Log::info('IP Address: '.request()->ip());

            return redirect('/');
        }
    }

    public function test()
    {
        //        \DB::table('statuses')->truncate();
        //        \App\Models\Reservation::select('id', 'transaction_id', 'status as reservation_status')
        //            ->orderByDesc('id')->get()->each(function($r){
        //            try {
        //                \DB::beginTransaction();
        //                // Truncate the status table
        //
        //                if(empty($r->transaction_id)){
        //                    $status="failed";
        //                }
        //                elseif((int)$r->reservation_status === 1 && !is_null($r->transaction_id)) {
        //                    $status="confirmed";
        //                }
        //                else if((int)$r->reservation_status === 0){
        //                    $status="cancelled";
        //                }
        //
        //                $r->setStatus($status);
        //                \DB::commit();
        //
        //            } catch (\Exception $e) {
        //                \DB::rollBack();
        //                // Handle the exception as needed
        //                throw $e;
        //            }
        //        });
        //        dd('done');
    }

}
