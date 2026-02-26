<?php

namespace Tests\Features;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\PublishedTestCase;

class WorkflowTest extends PublishedTestCase
{
    use RefreshDatabase;

    public function test_normal_workflow_with_default_config()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_forwarded_workflow_with_global_login_config()
    {
        config(['socialite_group.global_login' => true]);
        $response = $this->get('/');
        $response->assertStatus(302);
        $response->assertRedirect(route('socialite-group-config.oauth-login'));
    }

    public function test_callback_registers_new_user_when_user_does_not_exist(): void
    {
        $email = 'new-oauth-user@example.com';
        $name = 'OAuth New User';
        $this->bindFakeOAuthUser($email, $name);

        $response = $this->get(route('socialite-group-config.oauth-callback'));

        $response->assertRedirect('/');
        $userClass = config('auth.providers.users.model');
        $this->assertDatabaseHas('users', ['email' => $email]);
        $user = $userClass::where('email', $email)->first();
        $this->assertSame($name, $user->name);
        $this->assertTrue(auth()->check());
        $this->assertSame($user->id, auth()->id());
    }

    public function test_callback_logs_in_existing_user_without_registering(): void
    {
        $userClass = config('auth.providers.users.model');
        $existing = $userClass::factory()->create([
            'email' => 'existing@example.com',
            'name' => 'Existing User',
        ]);
        $this->bindFakeOAuthUser('existing@example.com', 'OAuth Name');

        $response = $this->get(route('socialite-group-config.oauth-callback'));

        $response->assertRedirect('/');
        $this->assertSame(1, $userClass::where('email', 'existing@example.com')->count());
        $this->assertTrue(auth()->check());
        $this->assertSame($existing->id, auth()->id());
        $this->assertSame('Existing User', $existing->fresh()->name);
    }

    public function test_callback_redirects_to_intended_url_when_set(): void
    {
        $this->bindFakeOAuthUser('intended@example.com', 'Intended User');
        session()->put('url.intended', '/dashboard');

        $response = $this->get(route('socialite-group-config.oauth-callback'));

        $response->assertRedirect('/dashboard');
    }

    public function test_callback_uses_oauth_email_as_name_when_name_missing(): void
    {
        $email = 'noname@example.com';
        $this->bindFakeOAuthUser($email, null);

        $response = $this->get(route('socialite-group-config.oauth-callback'));
        $response->assertRedirect();

        $userClass = config('auth.providers.users.model');
        $user = $userClass::where('email', $email)->first();
        $this->assertNotNull($user, 'User should have been created by callback.');
        $this->assertSame($email, $user->name);
    }

    public function test_middleware_saves_intended_url_before_redirecting_to_login(): void
    {
        config(['socialite_group.global_login' => true]);

        $response = $this->get('/dashboard');

        $response->assertRedirect(route('socialite-group-config.oauth-login'));
        $this->assertSame('http://localhost/dashboard', session('url.intended'));
    }

    public function test_middleware_saves_intended_url_with_query_string(): void
    {
        config(['socialite_group.global_login' => true]);

        $response = $this->get('/dashboard?tab=settings');

        $response->assertRedirect(route('socialite-group-config.oauth-login'));
        $this->assertSame('http://localhost/dashboard?tab=settings', session('url.intended'));
    }

    public function test_full_flow_forwards_to_intended_route_after_callback(): void
    {
        config(['socialite_group.global_login' => true]);
        $this->bindFakeOAuthUser('flow@example.com', 'Flow User');

        $response = $this->get('/dashboard');
        $response->assertRedirect(route('socialite-group-config.oauth-login'));

        session()->put('url.intended', 'http://localhost/dashboard');

        $response = $this->get(route('socialite-group-config.oauth-callback'));

        $response->assertRedirect('/dashboard');
    }

    public function test_login_saves_intended_from_query_param_then_callback_forwards(): void
    {
        $this->bindFakeOAuthUser('query@example.com', 'Query User');

        $this->get(route('socialite-group-config.oauth-login', ['intended' => '/profile']));
        $this->assertSame('/profile', session('url.intended'), 'Login should save intended from query param.');

        $response = $this->get(route('socialite-group-config.oauth-callback'));

        $response->assertRedirect('/profile');
    }

    protected function bindFakeOAuthUser(string $email, ?string $name): void
    {
        $this->app->bind('socialite_group.oauth_user_resolver', function () use ($email, $name) {
            $user = new class($email, $name) {
                public function __construct(
                    private readonly string $email,
                    private readonly ?string $name,
                ) {}

                public function getEmail(): string
                {
                    return $this->email;
                }

                public function getName(): ?string
                {
                    return $this->name;
                }
            };

            return fn () => $user;
        });
    }
}