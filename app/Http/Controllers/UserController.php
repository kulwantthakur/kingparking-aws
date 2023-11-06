<?php

namespace App\Http\Controllers;

use Hash;
use Auth;
use Session;
use App\Models\User;
use App\Helper\ApiHelper;
use App\Helper\AppHelper;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function profile(){
        $data=User::with('reservation', 'reservation.location', 'reservation.ownLocation')->where('id', Auth::user()->id)->get();
        return view('user.profile', compact('data'));
    }

    public function updatePassword(Request $request){
        
        $user=Auth::user();
        $this->validate($request, [
           'old_password' => 'required|between:8,255',
           'password' => 'required|between:8,255|confirmed',
           'password_confirmation' => 'required|different:old_password'
        ]);
        
       if(Hash::check($request->old_password, $user->password)){
           $user->fill([
            'password' => Hash::make($request->password)
            ])->save();
           $request->session()->flash('msg', ['success', 'Password changed']);
           return back();
        } else {
            $request->session()->flash('msg', ['error', 'Password does not match']);
            return back();
        }
    }

    public function update(Request $request){
        $user=Auth::user();
        $user->first_name=$request->fname;
        $user->last_name=$request->lname;
        $user->email=$request->email;
        $user->phone=$request->phone;
        $user->address=$request->address;
        $user->city=$request->city;
        $user->state=$request->state;
        $user->zip_code=$request->zip_code;
        $user->country=$request->country;
        $user->save();
        Session::flash('msg', ['success', 'Info updated successfully!']);
        return back();
    }

    public function join(){
        if(!Auth::check()){
            return view('auth.join');
        }else{
            return redirect('/');
        }
    }
}
