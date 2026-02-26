# Laravel Socialite Group Config

A Laravel package that adds optional global “require login” behavior using [Laravel Socialite](https://laravel.com/docs/socialite). When enabled, unauthenticated users are redirected to an OAuth login flow; on return, users are found or created by email and logged in, then sent to their intended URL.

## Requirements

- PHP 8.2+
- Laravel 10.x or 11.x
- [laravel/socialite](https://github.com/laravel/socialite) ^5.15

## Installation

1. **Install the package**

   ```bash
   composer require commnerd/laravel-socialite-group-config
   ```

2. **Publish the config** (optional; the package works with defaults)

   ```bash
   php artisan vendor:publish --tag=socialite-group-config --force
   ```

   This creates `config/socialite_group.php`. You can change `global_login`, `default_client`, and `allowed_targets` there.

3. **Configure your Socialite driver**

   In `config/services.php` (or `.env`), set the credentials for the driver you use (e.g. `google`, `github`) as per the [Socialite documentation](https://laravel.com/docs/socialite).

4. **Environment variables** (optional)

   | Variable | Description | Default |
   |----------|-------------|---------|
   | `SOCIALITE_GROUP_CONFIG_GLOBAL_LOGIN` | If `true`, all routes require login via OAuth. | `false` |
   | `SOCIALITE_GROUP_CONFIG_DEFAULT_CLIENT` | Socialite driver name (e.g. `google`, `github`). | `google` |

## Configuration

Published config file: `config/socialite_group.php`.

| Key | Description |
|-----|-------------|
| `global_login` | When `true`, unauthenticated users are redirected to the package’s OAuth login route. Login and callback routes are always allowed. |
| `default_client` | Socialite driver used for login (must be configured in `config/services.php`). |
| `allowed_targets` | List of allowed domains/emails for access (defaults to `config('socialite_config.allowed_domains', ['example.com', 'test@example.com'])`). Intended to be overridden in your app. |

The package automatically:

- Registers global middleware that redirects to login when `global_login` is true and the user is not authenticated.
- Registers routes and excludes the login and callback paths from that redirect so the OAuth flow can complete.

## Usage

### Enabling global login

Set in config or `.env`:

```env
SOCIALITE_GROUP_CONFIG_GLOBAL_LOGIN=true
SOCIALITE_GROUP_CONFIG_DEFAULT_CLIENT=google
```

With global login enabled, any request from an unauthenticated user (except the login and callback URLs) will:

1. Store the current URL in the session as the “intended” URL.
2. Redirect to the package’s OAuth login route, which then redirects to the provider (e.g. Google).

After the user returns from the provider:

1. The callback finds or creates a user by email and logs them in.
2. The user is redirected to the intended URL (or `/` if none was stored).

### Routes

The package registers these routes:

| Method | URL | Name |
|--------|-----|------|
| GET | `/socialite-group-config/oauth-login` | `socialite-group-config.oauth-login` |
| GET | `/socialite-group-config/oauth-callback` | `socialite-group-config.oauth-callback` |

Use the named routes in your app (e.g. for a “Log in” link):

```php
<a href="{{ route('socialite-group-config.oauth-login') }}">Log in</a>
```

Or with an intended URL:

```php
<a href="{{ route('socialite-group-config.oauth-login', ['intended' => '/dashboard']) }}">Log in</a>
```

The login action stores the intended URL from the `intended` query parameter (or from the session/referer) so the callback can redirect there after login.

### Intended URL behavior

- **Middleware**: Before redirecting to login, the package saves `url.intended` in the session with the current full URL (including query string).
- **Login route**: If the request has an `intended` query parameter, that value is stored as `url.intended`; otherwise, if the session has no `url.intended`, it is set from the `Referer` header or `/`.
- **Callback**: After login, the app redirects with `redirect()->intended('/')`, so the user is sent to the stored URL or `/`.

### User model

The package uses `config('auth.providers.users.model')` for find-or-create. Users created from OAuth get:

- `name`: from the OAuth user’s name, or email if name is missing
- `email`: from the OAuth user
- `password`: a hashed random string (OAuth users do not use this for login)

Ensure your User model supports these fields and that you have run migrations for the `users` table.

## Development setup

1. **Clone and install**

   ```bash
   git clone <repo-url> LaravelPassportGroupConfig
   cd LaravelPassportGroupConfig
   composer install
   ```

2. **Run tests**

   ```bash
   ./vendor/bin/phpunit
   ```

   Tests use Orchestra Testbench with the workbench app. The suite includes feature tests for global login redirect, OAuth callback (new user vs existing user), and intended-URL saving and forwarding. OAuth is faked via the `socialite_group.oauth_user_resolver` binding so Socialite is not called during tests.

3. **Workbench (optional)**

   The package uses Orchestra Testbench’s workbench. You can build and serve the workbench app:

   ```bash
   composer run build
   composer run serve
   ```

   Workbench routes (e.g. `/`, `/dashboard`, `/login`) are defined in `workbench/routes/web.php` for local testing.

4. **Code coverage**

   PHPUnit is configured with a `<source>` section for the `src/` directory; use your preferred coverage reporter (e.g. `--coverage-html`) if needed.

## License

Proprietary / MIT (adjust as needed).
