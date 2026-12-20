<?php

namespace Tests\Feature;

use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ReminderCronControllerTest extends TestCase
{
    use RefreshDatabase;

    private string $secret;

    protected function setUp(): void
    {
        parent::setUp();

        $this->secret = 'test-cron-secret-'.str_repeat('a', 32);

        config([
            'services.cron.secret' => $this->secret,
            'cache.default' => 'database',
            'cache.stores.database.connection' => null,
            'cache.stores.database.table' => 'cache',
            'cache.stores.database.lock_table' => 'cache_locks',
        ]);
    }

    public function test_missing_empty_and_incorrect_secrets_are_rejected(): void
    {
        Artisan::shouldReceive('call')->never();

        $this->postJson('/api/cron/reminders')->assertUnauthorized();
        $this->withHeader('X-Cron-Secret', '')->postJson('/api/cron/reminders')->assertUnauthorized();
        $this->withHeader('X-Cron-Secret', 'incorrect-secret')->postJson('/api/cron/reminders')->assertUnauthorized();
    }

    public function test_missing_empty_and_invalid_server_secrets_are_unavailable(): void
    {
        Artisan::shouldReceive('call')->never();

        foreach (['', 'too-short', " $this->secret"] as $invalidSecret) {
            config(['services.cron.secret' => $invalidSecret]);

            $this->withHeader('X-Cron-Secret', $this->secret)
                ->postJson('/api/cron/reminders')
                ->assertStatus(503);
        }
    }

    public function test_valid_request_runs_the_reminder_command_and_releases_the_lock(): void
    {
        Artisan::shouldReceive('call')
            ->once()
            ->with('app:send-due-reminders')
            ->andReturn(0);

        $this->withHeader('X-Cron-Secret', $this->secret)
            ->postJson('/api/cron/reminders')
            ->assertOk()
            ->assertExactJson(['status' => 'ok']);

        $lock = Cache::store('database')->lock('optifit:cron:reminders', 600);
        $this->assertTrue($lock->get());
        $lock->release();
    }

    public function test_command_failure_returns_server_error_and_releases_the_lock(): void
    {
        Artisan::shouldReceive('call')
            ->once()
            ->with('app:send-due-reminders')
            ->andReturn(1);

        $this->withHeader('X-Cron-Secret', $this->secret)
            ->postJson('/api/cron/reminders')
            ->assertInternalServerError()
            ->assertExactJson(['error' => 'command_failed']);

        $lock = Cache::store('database')->lock('optifit:cron:reminders', 600);
        $this->assertTrue($lock->get());
        $lock->release();
    }

    public function test_overlapping_request_is_rejected_without_running_the_command(): void
    {
        Artisan::shouldReceive('call')->never();
        $lock = Cache::store('database')->lock('optifit:cron:reminders', 600);
        $this->assertTrue($lock->get());

        try {
            $this->withHeader('X-Cron-Secret', $this->secret)
                ->postJson('/api/cron/reminders')
                ->assertStatus(409)
                ->assertExactJson(['error' => 'already_running']);
        } finally {
            $lock->release();
        }
    }

    public function test_cron_endpoint_uses_api_middleware_without_web_csrf(): void
    {
        $route = Route::getRoutes()->match(Request::create('/api/cron/reminders', 'POST'));

        $this->assertSame('api.cron.reminders', $route->getName());
        $this->assertNotContains(
            ValidateCsrfToken::class,
            $route->gatherMiddleware()
        );
    }
}
