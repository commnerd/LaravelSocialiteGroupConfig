<?php

return [
    /**
     * If set to true, when a user navigates to any route on this site, they will be forced to login.
     */
    'global_login' => env('SOCIALITE_GROUP_CONFIG_GLOBAL_LOGIN', false),

    /**
     * Default Socialite driver (e.g. google, github). Only used when global_login is true.
     */
    'default_client' => env('SOCIALITE_GROUP_CONFIG_DEFAULT_CLIENT', 'google'),

    /**
     * The set of domains/email addresses that are allowed to access this site
     * even if not registered (registration happens on successful oauth login).
     *
     * This value is intended to be modified, and should NOT be configurable in .env.
     */
    'allowed_targets' => config('socialite_config.allowed_domains', [
        'example.com',
        'test@example.com',
    ]),
];
