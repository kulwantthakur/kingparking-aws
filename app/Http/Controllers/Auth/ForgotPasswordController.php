<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;

    /**
     * Send a reset link to the given user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Check if user exists
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->with('error', 'We cannot find a user with that email address.');
        }

        // Rate limiting for password reset requests
        $key = 'password_reset_' . $request->ip();
        if (Cache::get($key) >= 3) {
            return back()->with('error', 'Too many password reset requests. Please try again later.');
        }
        Cache::add($key, 1, 300); // 5 minutes window
        Cache::increment($key);

        // Check if user has any active reservations
        // $hasActiveReservation = $user->reservation()
        //     ->where('check_out', '>', now())
        //     ->exists();

        // if (!$hasActiveReservation) {
        //     return back()->with('error', 'Password reset is only available for users with active reservations.');
        // }

        // Send password reset link
        $response = $this->broker()->sendResetLink(
            $request->only('email')
        );
        return $response == \Password::RESET_LINK_SENT
            ? back()->with('status', trans($response))
            : back()->withErrors(['email' => trans($response)]);
    }
}
