<?php

namespace App\Http\Controllers\Admin;

use Auth;
use Session;
use Carbon\Carbon;
use App\Models\Airport;
use App\Models\Location;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LocationController extends Controller
{

    public function index(){
        $data=Location::with('airport')->orderBy('name')->get();
        $data=$data->sortBy('api_location');
        return view('admin.locations.index', compact('data'));
    }

    public function create(){
        return view("admin.locations.create");
    }

    public function store(Request $request){

        try{
            
            Location::create($request->all());

            session()->flash("success","Location created successfully.");

        } catch(\Exception $e){

            session()->put("error", $e->getMessage());

        }

        return redirect()->back();

    }

    public function edit(Location $location){
        $data['location'] = $location;
        $data['airports'] = Airport::orderBy('name')->get();
        return view('admin.locations.edit', $data);
    }

    public function update(Location $location, Request $request){
        $location->update($request->all());
        session()->flash("success","Location updated successfully.");
        return redirect()->route('admin.locations.index');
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
