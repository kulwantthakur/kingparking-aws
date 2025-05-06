<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HoneypotMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->has('extra_field') && !empty($request->input('extra_field'))) {
            return back()->withErrors(['extra_field' => 'Bot detected.']);
        }
        

        if ($request->input('email')) {
            $key = 'form_submit_count' . md5($request->input('email'));
            $attempts = Cache::get($key, 0);

            if ($attempts >= 3) {
                return back()->withErrors('error', 'too many attempts');
            }

            Cache::put($key, $attempts + 1, now()->addMinutes(5));
        }

        return $next($request);
    }
}
