<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Support\GoogleMobileOAuthHandoff;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\RedirectResponse;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Mockery;
use Tests\TestCase;

class GoogleMobileOAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_mobile_start_keeps_oauth_in_the_browser_session_and_stores_pkce_binding(): void
    {
        $state = str_repeat('s', 43);
        $challenge = str_repeat('c', 43);
        $provider = Mockery::mock();
        $provider->shouldReceive('redirect')->once()->andReturn(
            new RedirectResponse('https://accounts.google.com/o/oauth2/auth?state=google-state')
        );
        Socialite::shouldReceive('driver')->once()->with('google')->andReturn($provider);

        $this->get(route('google.mobile.redirect', [
            'state' => $state,
            'code_challenge' => $challenge,
        ]))
            ->assertRedirect('https://accounts.google.com/o/oauth2/auth?state=google-state&prompt=select_account')
            ->assertSessionHas('google_mobile_oauth', [
                'state' => $state,
                'code_challenge' => $challenge,
            ]);
    }

    public function test_expired_google_state_returns_a_retry_redirect_instead_of_server_error(): void
    {
        $provider = Mockery::mock();
        $provider->shouldReceive('user')->once()->andThrow(new InvalidStateException());
        Socialite::shouldReceive('driver')->once()->with('google')->andReturn($provider);

        $this->withSession(['google_mobile_oauth' => [
            'state' => str_repeat('s', 43),
            'code_challenge' => str_repeat('c', 43),
        ]])->get(route('google.callback'))
            ->assertRedirect('optifit://oauth/callback?error=oauth_expired&state='.str_repeat('s', 43));
    }

    public function test_mobile_handoff_requires_pkce_and_redeems_only_once(): void
    {
        Role::create(['role_id' => 1, 'role_name' => 'user']);
        $user = User::factory()->create();
        $state = str_repeat('s', 43);
        $verifier = str_repeat('v', 64);
        $handoff = app(GoogleMobileOAuthHandoff::class);
        $code = $handoff->issue($user, $state, GoogleMobileOAuthHandoff::challengeFor($verifier));

        $this->post(route('google.mobile.redeem'), [
            'code' => $code,
            'state' => $state,
            'code_verifier' => str_repeat('x', 64),
        ])->assertRedirect(route('login'));

        $this->post(route('google.mobile.redeem'), [
            'code' => $code,
            'state' => $state,
            'code_verifier' => $verifier,
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'));
        $this->post(route('google.mobile.redeem'), [
            'code' => $code,
            'state' => $state,
            'code_verifier' => $verifier,
        ])->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_website_google_callback_still_logs_in_an_existing_google_user(): void
    {
        Role::create(['role_id' => 1, 'role_name' => 'user']);
        $user = User::factory()->create(['email' => 'google-user@example.test']);
        $user->forceFill(['google_id' => 'google-account-42'])->save();

        $googleUser = new class {
            public array $user = ['verified_email' => true];

            public function getEmail(): string
            {
                return 'google-user@example.test';
            }

            public function getId(): string
            {
                return 'google-account-42';
            }

            public function getName(): string
            {
                return 'Google User';
            }
        };

        $provider = Mockery::mock();
        $provider->shouldReceive('user')->once()->andReturn($googleUser);
        Socialite::shouldReceive('driver')->once()->with('google')->andReturn($provider);

        $this->get(route('google.callback'))->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }
}
