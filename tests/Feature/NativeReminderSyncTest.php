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

    public function test_native_sync_feed_tracks_reminder_create_edit_toggle_and_delete(): void
    {
        $user = User::factory()->create(['role_id' => 1]);
        $this->actingAs($user);

        $this->post('/reminders', [
            'title' => 'صباحي',
            'message' => 'تمرين اليوم',
            'start_date' => '2026-12-23',
            'end_date' => null,
            'repeat_type' => 'daily',
            'reminder_time' => '07:30',
        ])->assertRedirect();

        $this->getJson('/android/reminders')
            ->assertOk()
            ->assertJsonCount(1, 'reminders')
            ->assertJsonPath('reminders.0.title', 'صباحي')
            ->assertJsonPath('reminders.0.active', true);

        $reminder = $user->reminders()->firstOrFail();
        $this->put('/reminders/'.$reminder->notification_id, [
            'title' => 'مسائي',
            'message' => 'موعد التمرين',
            'start_date' => '2026-12-24',
            'end_date' => '2026-12-31',
            'repeat_type' => 'weekly',
            'day_of_week' => 'Friday',
            'reminder_time' => '18:45',
        ])->assertRedirect();

        $this->getJson('/android/reminders')
            ->assertJsonPath('reminders.0.title', 'مسائي')
            ->assertJsonPath('reminders.0.repeat_type', 'weekly')
            ->assertJsonPath('reminders.0.day_of_week', 'Friday')
            ->assertJsonPath('reminders.0.time', '18:45');

        $this->patch('/reminders/'.$reminder->notification_id.'/toggle')->assertRedirect();
        $this->getJson('/android/reminders')->assertJsonPath('reminders.0.active', false);

        $this->delete('/reminders/'.$reminder->notification_id)->assertRedirect();
        $this->getJson('/android/reminders')->assertJsonCount(0, 'reminders');
    }
}
