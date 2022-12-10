<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminApiController extends Controller
{
    public function showLogin(){
        if(Auth::check() && Auth::user()->role=="admin"){
            return redirect('admin/dashboard');
        }else if(Auth::check() && Auth::user()->role=="user"){
            return redirect('/');
        }
        return view('admin.login');
    }

    public function dashboard(){
        $data['loc_count']=Location::count();
        $data['res_count']=Reservation::count();
        $data['today_count']=Reservation::whereDate('created_at', Carbon::today())->get()->count();
        $data['reservations']=Reservation::with('user')->orderByDesc('reservations.id')->take(10)->get();
        return $data;
    }

    public function airports(){
        $data['airports']=Airport::paginate(20);
        return $data;
    }

    public function locations(){
        $data['locations']=Location::paginate(20);
        return $data;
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

    public function airportEdit($id){
        $data['airport']=Airport::where('id', $id)->first();
        return $data;
    }

    public function airportUpdate($id, Request $request){
        $cruise=false;
        if($request->has('cruise')){
            $cruise=true;
        }
        $update=Airport::where('id', $id)->update(['cruise'=>$cruise]);
        if($update){
            $data['msg']="Airport updated successfully!";
        }else{
            $data['msg']="Failed to update!";
        }
        return $data;
    }

    public function reservations(){
        $data['reservation']=Reservation::with('user')->orderByDesc('reservations.id')->get();
        return $data;
    }

    public function customers(){
        $data['customers']=User::where('role', 'user')->get();
        return $data;
    }
}
