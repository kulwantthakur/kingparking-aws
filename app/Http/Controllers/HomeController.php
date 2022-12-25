<?php
namespace App\Http\Controllers;

use DB;
use Cookie;
use Helpers;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Airport;
use App\Helper\ApiHelper;
use App\Models\Reservation;
use App\Traits\Payment;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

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
        if(Auth::check() && Auth::user()->role=="admin"){
            return redirect('admin/dashboard');
        }
        $airports=Airport::all();
        $data['airport']=$airports->where('cruise', false)->sortBy('name');
        $data['cruise_port']=$airports->where('cruise', true)->sortBy('name');
        $data['airports']=$airports;
        return view('home', $data);
    }
    public function airport($slug){
        try {
            Log::info('Slug Landing Url: '.url()->full());
            $airport=Airport::where('slug', $slug)->first();
            $cruise=0; $title=''; $description='';
            if($airport){
                $cruise=$airport->cruise;
                $title=$airport->title;
                $description=$airport->description;
            }
            $airports=Airport::where('cruise', $cruise)->orderBy('name')->get();

            //for date picker to select on load
            $min = (date('i') < 30) ? '30':'00';
            //api requirement
            $check_in_time = date('H').':'.$min;
            $check_out_time = date('H:i', strtotime( '+1 hour', strtotime($check_in_time)));

            $from=Carbon::now()->addDays(7)->format('Y-m-d').' '.$check_in_time.':00';
            $to=Carbon::now()->addDays(9)->format('Y-m-d').' '.$check_out_time.':00';

            $data=ApiHelper::availableLocations($airport->id, $from, $to, 'parking');
            
            
            if(isset($data->status_code)){
                Session::flash('msg', ['error', $data->message]);
                if(!empty($data->errors)){
                    return back()->withErrors($data->errors);
                }
                $data=[];
                return back();
            }
            return view('reservation.index', compact('airports', 'airport', 'data', 'title', 'description', 'check_in_time', 'check_out_time'));
        } catch (\Exception $e) {
            Log::info('slug Exception: '.$e->getMessage().' on Line: '.$e->getLine());
            Log::info('IP Address: '.request()->ip());
            return redirect('/');
        }
    }

    public function test(){
        $airport_lat=42.9402016;
        $airport_lon=-78.7307523;
        $location_lat=42.9325360;
        $location_lon=-78.7270205;
        $unit='M';
        return Helpers::calculate_distance($airport_lat, $airport_lon, $location_lat, $location_lon, $unit='N');

        // $place_details=Helpers::getPlaceDetails('Courtyard Atlanta Airport South');
        // $response=json_decode($place_details);
        // //$overall_rating=$response->result->rating;
        // $reviews=$response->result->reviews;
    }
}
