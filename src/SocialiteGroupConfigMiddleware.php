<?php

namespace Commnerd\LaravelSocialiteGroupConfig;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SocialiteGroupConfigMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (! config('socialite_group.global_login')) {
            return $next($request);
        }

        if (Auth::check()) {
            return $next($request);
        }

        // Allow login and callback paths so OAuth flow can complete (path check: middleware may run before route is set)
        $path = $request->path();
        if (str_contains($path, 'socialite-group-config/oauth-login') ||
            str_contains($path, 'socialite-group-config/oauth-callback')) {
            return $next($request);
        }

        session()->put('url.intended', $request->fullUrl());

        return redirect()->route('socialite-group-config.oauth-login');
    }
}
