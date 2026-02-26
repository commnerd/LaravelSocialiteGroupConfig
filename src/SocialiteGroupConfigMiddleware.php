<?php

namespace Commnerd\LaravelSocialiteGroupConfig;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SocialiteGroupConfigMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (config('socialite_group.global_login')) {
            if (! Auth::check()) {
                return redirect()->route('socialite-group-config.oauth-login');
            }
        }

        return $next($request);
    }
}
