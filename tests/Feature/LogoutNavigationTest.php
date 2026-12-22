<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Http\Request;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Tests\TestCase;

class LogoutNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_logout_invalidates_sessions_for_each_application_role_and_marks_response_uncacheable(): void
    {
        foreach ([1, 2, 3] as $roleId) {
            Role::create(['role_id' => $roleId, 'role_name' => "role-{$roleId}"]);
            $user = User::factory()->create(['role_id' => $roleId]);

            $response = $this->actingAs($user)->post(route('logout'));

            $response->assertRedirect(route('login', ['logout' => 'success']))
                ->assertHeader('Cache-Control', 'max-age=0, must-revalidate, no-cache, no-store, private');

            $this->assertGuest();
            $this->get('/profile')->assertRedirect(route('login'));
        }
    }

    public function test_login_and_authenticated_pages_use_private_no_store_headers(): void
    {
        Role::create(['role_id' => 1, 'role_name' => 'user']);
        $user = User::factory()->create(['role_id' => 1]);

        $this->get(route('login'))
            ->assertOk()
            ->assertHeader('Cache-Control', 'max-age=0, must-revalidate, no-cache, no-store, private');

        $this->actingAs($user)->get('/profile')
            ->assertOk()
            ->assertHeader('Cache-Control', 'max-age=0, must-revalidate, no-cache, no-store, private');
    }

    public function test_remember_me_login_still_authenticates_until_explicit_logout(): void
    {
        Role::create(['role_id' => 1, 'role_name' => 'user']);
        $user = User::factory()->create([
            'role_id' => 1,
            'email' => 'remember@example.test',
            'password' => bcrypt('correct-password'),
        ]);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'correct-password',
            'remember' => '1',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->remember_token);

        $this->post(route('logout'))->assertRedirect(route('login', ['logout' => 'success']));
        $this->assertGuest();
    }

    public function test_repeated_logout_is_redirected_to_login_and_expired_csrf_is_handled_only_for_logout(): void
    {
        $this->post(route('logout'))->assertRedirect(route('login'));

        $handler = $this->app->make(ExceptionHandler::class);
        $expiredLogout = $handler->render(
            Request::create('/logout', 'POST'),
            new TokenMismatchException()
        );
        $this->assertSame(302, $expiredLogout->getStatusCode());
        $this->assertSame(route('login', ['logout' => 'expired']), $expiredLogout->headers->get('Location'));

        $unrelated = $handler->render(
            Request::create('/profile', 'POST'),
            new TokenMismatchException()
        );
        $this->assertSame(419, $unrelated->getStatusCode());
    }
}
