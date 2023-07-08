<?php

namespace App\Http\Controllers\Admin;

use Auth;
use Session;
use Carbon\Carbon;
use App\Models\Location;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LocationController extends Controller
{

    public function index(){
        $data=Location::orderBy('api_location')->paginate(20);
        return view('admin.locations.index', compact('data'));
    }

    public function create(){
        return view("admin.locations.create");
    }

    public function store(Request $request){

        try{
            
            Location::create($request->all());

            session()->put("success","Location created successfully.");

        } catch(\Exception $e){

            session()->put("error", $e->getMessage());

        }

        return redirect()->back();

    }

    public function updateSoldOut(Request $request, $id){
        $loc=Location::where('id', $id)->first();
        if($loc){
            $loc->sold_out = ($loc->sold_out==1 ? 0:1);
            $loc->save();
        }
        return back();
    }

}
