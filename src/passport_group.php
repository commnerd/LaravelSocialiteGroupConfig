<?php

return [
    /**
     * If set to true, when a user navigates to any route on this site, they will be forced to login.
     */
    'global_login' => env('PASSPORT_GROUP_CONFIG_GLOBAL_LOGIN', false),

    /**
     * Default passport client (only really necessary if global_login is set to true)
     */
    'default_client' => env(env('PASSPORT_GROUP_CONFIG_DEFAULT_CLIENT', 'google')),

    /**
     * The set of domains/email addresses that are allowed to access this site
     * even if not registered (registration happens on successful oauth login).
     * 
     * This value is intended to be modified, and should NOT be configurable in .env.
     */
    'allowed_targets' => config('passport_config.allowed_domains', [
        'example.com',
        'test@example.com',
    ]),
];