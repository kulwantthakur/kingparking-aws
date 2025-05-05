<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class HoneypotMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->has('extra_field') && !empty($request->input('extra_field'))) {
            return response()->json(['message' => 'Bot detected'], 429);
        }

        return $next($request);
    }
}
