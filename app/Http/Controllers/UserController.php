<?php

namespace App\Http\Controllers;

use App\Models\GuestLogin;
use App\Models\Reservation;
use App\Models\User;
use Auth;
use Hash;
use Illuminate\Http\Request;
use Session;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Carbon;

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

    public function directUpdate() {
        return view('auth.guest_update');
    }

    public function otpLogin() {
        return view('auth.otp_login');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'ticket_no' => 'sometimes|required',
            'email' => 'required|email'
        ]);

        GuestLogin::where('email', $request->email)->delete();
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->with('error', 'User not found.');
        }

        if($request->ticket_no) {
            // Validate reservation exists and is active
            $reservation = Reservation::where('reservation_number', $request->ticket_no)
                ->where('user_id', $user->id)
                ->where('check_out', '>', now())
                ->first();

            if (!$reservation) {
                return back()->with('error', 'No active reservation found for this ticket number.');
            }
        }

        // Validate reservation exists and is active
        $isReservationActive = Reservation::where('user_id', $user->id)
        ->where('check_out', '>', now())
        ->first();

        if (!$isReservationActive) {
            return back()->with('error', 'No active reservation found for this users.');
        }

        // Rate limiting for OTP requests
        $key = 'otp_requests_' . $request->ip();
        if (Cache::get($key) >= 3) {
            return back()->with('error', 'Too many OTP requests. Please try again later.');
        }
        Cache::add($key, 1, 300); // 5 minutes window
        Cache::increment($key);

        // Generate and send OTP
        $otp = $this->generateOtp();
        $this->createGuestLogin($request->email, $otp, $request->ticket_no);
        $this->sendOtpEmail($request->email, $otp);

        return back()->with([
            'email' => $request->email,
            'ticket_no' => $request->ticket_no,
            'success' => 'OTP has been sent to your email.'
        ]);
    }

    private function generateOtp()
    {
        return rand(100000, 999999);
    }

    private function createGuestLogin($email, $otp, $ticketNo = null)
    {
        GuestLogin::create([
            'email' => $email,
            'otp' => $otp,
            'ticket_no' => $ticketNo,
            'expires_at' => Carbon::now()->addMinutes(5),
        ]);
    }

    private function sendOtpEmail($email, $otp)
    {
        Mail::raw("Your OTP is: $otp \nThis OTP is valid for only 5 minutes.", function ($message) use ($email) {
            $message->to($email)
                    ->subject('Your OTP Code for Update/Cancel the reservation');
        });
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric',
            'email' => 'required|email',
            'ticket_no' => 'sometimes|required',
        ]);

        $otpRecord = GuestLogin::where('email', $request->email)->first();

        if (!$otpRecord || $otpRecord->otp !== $request->otp) {
            return back()->with([
                'email' => $request->email,
                'ticket_no' => $request->ticket_no,
                'error' => 'Invalid OTP.'
            ]);
        }

        if ($otpRecord->isExpired()) {
            return back()->with('error', 'OTP has expired.');
        }

        $user = User::where('email', $request->email)->first();
        if($request->ticket_no) {
            $ticket = Reservation::where('reservation_number', $request->ticket_no)->first();
            if ($ticket && $user) {
                if ($ticket->user_id == $user->id) { 
                    if($ticket->api_data) {
                        return redirect()->route('reservation.manage',base64_encode($request->ticket_no));
                    }else {
                        return redirect()->route('reservation.manage-parking',base64_encode($request->ticket_no));
                    }
                } else {
                    return back()->with('error', 'Email and ticket number do not match');
                }
            }
        } else {
            if ($user) {
                Auth::login($user);
                return redirect()->intended('profile'); 
            } else {
                return back()->with('error', 'User not found.');
            }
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
