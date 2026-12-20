<?php

namespace Tests\Feature;

use App\Models\Reminder;
use App\Models\User;
use App\Notifications\ReminderPushNotification;
use Carbon\Carbon;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ReminderSchedulerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_old_daily_reminder_sends_only_the_latest_overdue_occurrence(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-19 12:00:00', 'Asia/Amman'));
        Notification::fake();
        $user = $this->subscribedUser();
        $reminder = $this->reminder($user, 'daily', '2020-01-01', null);
        $reminder->schedules()->create([
            'reminder_time' => '09:00:00',
        ]);

        Artisan::call('app:send-due-reminders');
        Artisan::call('app:send-due-reminders');

        $this->assertSame(1, Notification::sent($user, ReminderPushNotification::class)->count());
        $this->assertDatabaseCount('reminder_deliveries', 1);
        $this->assertSame('2026-12-19 09:00:00', $reminder->schedules()->first()->fresh()->last_sent_at->toDateTimeString());
    }

    public function test_overdue_weekly_occurrence_is_sent_after_its_weekday(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-19 12:00:00', 'Asia/Amman'));
        Notification::fake();
        $user = $this->subscribedUser();
        $reminder = $this->reminder($user, 'weekly', '2026-12-16', null);
        $reminder->schedules()->create([
            'day_of_week' => 'Wednesday',
            'reminder_time' => '09:00:00',
        ]);

        Artisan::call('app:send-due-reminders');

        $this->assertSame(1, Notification::sent($user, ReminderPushNotification::class)->count());
        $this->assertDatabaseHas('reminder_deliveries', [
            'occurrence_date' => '2026-12-16',
            'status' => 'sent',
        ]);
    }

    public function test_previously_sent_occurrence_is_not_sent_again(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-19 12:00:00', 'Asia/Amman'));
        Notification::fake();
        $user = $this->subscribedUser();
        $reminder = $this->reminder($user, 'daily', '2020-01-01', null);
        $schedule = $reminder->schedules()->create([
            'reminder_time' => '09:00:00',
            'last_sent_at' => '2026-12-19 09:00:00',
        ]);

        DB::table('reminder_deliveries')->insert([
            'schedule_id' => $schedule->schedule_id,
            'occurrence_date' => '2026-12-19',
            'status' => 'sent',
            'claimed_at' => '2026-12-19 09:00:00',
            'sent_at' => '2026-12-19 09:00:00',
        ]);

        Artisan::call('app:send-due-reminders');

        Notification::assertNothingSent();
        $this->assertDatabaseCount('reminder_deliveries', 1);
    }

    public function test_overdue_one_time_reminder_is_sent_once(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-19 12:00:00', 'Asia/Amman'));
        Notification::fake();
        $user = $this->subscribedUser();
        $reminder = $this->reminder($user, 'once', '2026-12-17', null);
        $reminder->schedules()->create([
            'reminder_time' => '09:00:00',
        ]);

        Artisan::call('app:send-due-reminders');
        Artisan::call('app:send-due-reminders');

        $this->assertSame(1, Notification::sent($user, ReminderPushNotification::class)->count());
        $this->assertDatabaseHas('reminder_deliveries', [
            'occurrence_date' => '2026-12-17',
            'status' => 'sent',
        ]);
    }

    public function test_future_reminder_occurrence_is_not_sent_early(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-19 08:59:00', 'Asia/Amman'));
        Notification::fake();
        $user = $this->subscribedUser();
        $reminder = $this->reminder($user, 'daily', '2026-12-19', null);
        $reminder->schedules()->create([
            'reminder_time' => '09:00:00',
        ]);

        Artisan::call('app:send-due-reminders');

        Notification::assertNothingSent();
        $this->assertDatabaseCount('reminder_deliveries', 0);
    }

    public function test_successful_notification_is_not_repeated_when_last_sent_at_update_fails(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-19 12:00:00', 'Asia/Amman'));
        Notification::fake();
        $user = $this->subscribedUser();
        $reminder = $this->reminder($user, 'daily', '2026-12-19', null);
        $reminder->schedules()->create([
            'reminder_time' => '09:00:00',
        ]);

        DB::statement("CREATE TRIGGER fail_last_sent_at BEFORE UPDATE OF last_sent_at ON notification_schedules BEGIN SELECT RAISE(ABORT, 'test failure'); END");

        $this->assertSame(1, Artisan::call('app:send-due-reminders'));
        $this->assertSame(0, Artisan::call('app:send-due-reminders'));

        $this->assertSame(1, Notification::sent($user, ReminderPushNotification::class)->count());
        $this->assertDatabaseHas('reminder_deliveries', [
            'occurrence_date' => '2026-12-19',
            'status' => 'sent',
        ]);
    }

    public function test_stale_processing_delivery_is_marked_uncertain_and_not_retried(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-19 12:00:00', 'Asia/Amman'));
        Notification::fake();
        $user = $this->subscribedUser();
        $reminder = $this->reminder($user, 'daily', '2026-12-19', null);
        $schedule = $reminder->schedules()->create([
            'reminder_time' => '09:00:00',
        ]);

        DB::table('reminder_deliveries')->insert([
            'schedule_id' => $schedule->schedule_id,
            'occurrence_date' => '2026-12-19',
            'status' => 'processing',
            'claimed_at' => now()->subMinutes(20),
        ]);

        Artisan::call('app:send-due-reminders');

        Notification::assertNothingSent();
        $this->assertDatabaseHas('reminder_deliveries', [
            'schedule_id' => $schedule->schedule_id,
            'occurrence_date' => '2026-12-19',
            'status' => 'uncertain',
        ]);
    }

    private function subscribedUser(): User
    {
        $user = User::factory()->create();

        DB::table('push_subscriptions')->insert([
            'subscribable_type' => $user->getMorphClass(),
            'subscribable_id' => $user->getKey(),
            'endpoint' => 'https://push.example.test/'.$user->getKey(),
            'public_key' => 'test-public-key',
            'auth_token' => 'test-auth-token',
            'content_encoding' => 'aes128gcm',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $user;
    }

    private function reminder(User $user, string $repeatType, string $startDate, ?string $endDate): Reminder
    {
        return Reminder::create([
            'user_id' => $user->getKey(),
            'title' => 'Test reminder',
            'message' => 'Test message',
            'start_date' => $startDate,
            'end_date' => $endDate,
            'repeat_type' => $repeatType,
            'is_active' => true,
        ]);
    }
}
