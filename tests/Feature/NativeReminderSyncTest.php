<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class NativeReminderSyncTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        DB::table('roles')->insert(['role_id' => 1, 'role_name' => 'user']);
    }

    public function test_authenticated_user_receives_only_own_reminders_and_schedules(): void
    {
        $owner = User::factory()->create(['role_id' => 1]);
        $other = User::factory()->create(['role_id' => 1]);
        $reminderId = DB::table('notifications')->insertGetId([
            'user_id' => $owner->id,
            'title' => 'تمرين',
            'message' => 'ابدأ التمرين',
            'start_date' => '2026-12-22',
            'end_date' => null,
            'repeat_type' => 'daily',
            'is_active' => true,
            'created_at' => now(),
        ], 'notification_id');
        DB::table('notification_schedules')->insert([
            'notification_id' => $reminderId,
            'day_of_week' => null,
            'reminder_time' => '18:30:00',
        ]);
        DB::table('notifications')->insert([
            'user_id' => $other->id,
            'title' => 'Private reminder',
            'message' => 'Other user',
            'start_date' => '2026-12-22',
            'end_date' => null,
            'repeat_type' => 'once',
            'is_active' => true,
            'created_at' => now(),
        ]);

        $this->actingAs($owner)->getJson('/android/reminders')
            ->assertOk()
            ->assertJsonPath('user_id', (string) $owner->id)
            ->assertJsonPath('timezone', config('app.timezone'))
            ->assertJsonCount(1, 'reminders')
            ->assertJsonPath('reminders.0.title', 'تمرين')
            ->assertJsonPath('reminders.0.time', '18:30:00');
    }

    public function test_native_reminder_sync_requires_an_authenticated_user(): void
    {
        $this->getJson('/android/reminders')->assertUnauthorized();
    }
}
