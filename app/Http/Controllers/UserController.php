<?php

namespace App\Http\Controllers;

use App\Models\User;
use Auth;
use Hash;
use Illuminate\Http\Request;
use Session;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;

class UserController extends Controller
{
    public function profile()
    {
        $data = User::with('reservation')
            ->where('id', Auth::user()->id)
            ->get();

        return view('user.profile', compact('data'));
    }

    public function updatePassword(Request $request)
    {

        $user = Auth::user();
        $this->validate($request, [
            'old_password' => 'required|between:8,255',
            'password' => 'required|between:8,255|confirmed',
            'password_confirmation' => 'required|different:old_password',
        ]);

        if (Hash::check($request->old_password, $user->password)) {
            $user->fill([
                'password' => Hash::make($request->password),
            ])->save();
            $request->session()->flash('msg', ['success', 'Password changed']);

            return back();
        } else {
            $request->session()->flash('msg', ['error', 'Password does not match']);

            return back();
        }
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $user->first_name = $request->fname;
        $user->last_name = $request->lname;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->city = $request->city;
        $user->state = $request->state;
        $user->zip_code = $request->zip_code;
        $user->country = $request->country;
        $user->save();
        Session::flash('msg', ['success', 'Info updated successfully!']);

        return back();
    }

    public function otpLogin() {
        return view('auth.otp_login');
    }

    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->with('error', 'User not found.');
        }

        $otp = rand(100000, 999999);
        Cache::put('otp_' . $request->email, $otp, 300); // OTP valid for 5 minutes
        Mail::raw("Your OTP is: $otp \nThis OTP is valid for only 5 minutes.", function ($message) use ($request) {
            $message->to($request->email)
                    ->subject('Your OTP Code for Update/Cancel the reservation');
        });

        return back()->with(['email' => $request->email, 'success' => 'OTP has been sent to your email.']);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric',
            'email' => 'required|email',
        ]);

        $cachedOtp = Cache::get('otp_' . $request->email);
        if ($cachedOtp == $request->otp) {
            $user = User::where('email', $request->email)->first();

            if ($user) {
                Auth::login($user);
                return redirect()->intended('profile'); 
            } else {
                return back()->with('error', 'User not found.');
            }
        } else {
            return back()->with('error', 'Invalid OTP.');
        }
    }

    public function join()
    {
        if (! Auth::check()) {
            return view('auth.join');
        } else {
            return redirect('/');
        }
    }
}
