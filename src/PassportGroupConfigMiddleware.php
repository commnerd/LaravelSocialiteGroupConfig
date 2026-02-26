<?php

namespace Commnerd\LaravelPassportGroupConfig;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PassportGroupConfigMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (config('passport_group.global_login')) {
            if (! Auth::check()) {
                return redirect()->route('login');
            }
        }

        return $next($request);
    }
}
