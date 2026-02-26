<?php

namespace Commnerd\LaravelSocialiteGroupConfig\Controllers;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Routing\Controller;
use Laravel\Socialite\Facades\Socialite;

class LoginController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        if ($request->has('intended')) {
            session()->put('url.intended', $request->query('intended'));
        } elseif (! session()->has('url.intended')) {
            session()->put('url.intended', $request->headers->get('referer', '/'));
        }

        return Socialite::driver(config('socialite_group.default_client'))->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        $resolver = app('socialite_group.oauth_user_resolver');
        $oauthUser = $resolver();

        $user = $this->resolveUserModel()::where('email', $oauthUser->getEmail())->first();

        if (! $user) {
            $user = $this->registerUserFromOAuth($oauthUser);
        }

        Auth::login($user);

        return redirect()->intended('/');
    }

    /**
     * @return class-string<Authenticatable>
     */
    protected function resolveUserModel(): string
    {
        return config('auth.providers.users.model');
    }

    protected function registerUserFromOAuth(object $oauthUser): Authenticatable
    {
        $modelClass = $this->resolveUserModel();

        return $modelClass::create([
            'name' => $oauthUser->getName() ?? $oauthUser->getEmail(),
            'email' => $oauthUser->getEmail(),
            'password' => Hash::make(Str::random(40)),
        ]);
    }
}
