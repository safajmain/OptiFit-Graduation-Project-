<?php

namespace App\Console\Commands;

use App\Models\Reminder;
use App\Notifications\ReminderPushNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendDueReminders extends Command
{
    protected $signature = 'app:send-due-reminders';

    protected $description = 'Send due OptiFit reminders via Web Push';

    public function handle(): int
    {
        $now = now();
        $today = $now->toDateString();

        $reminders = Reminder::with(['user', 'schedules'])
            ->where('is_active', true)
            ->whereDate('start_date', '<=', $today)
            ->where(function ($query) use ($today) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', $today);
            })
            ->get();

        $sent = 0;

        foreach ($reminders as $reminder) {
            foreach ($reminder->schedules as $schedule) {

                $scheduledAt = $now->copy()->setTimeFromTimeString(
                    $schedule->reminder_time
                );

                // Send only after the scheduled time.
                if ($now->lt($scheduledAt)) {
                    continue;
                }

                // Prevent duplicate notifications on the same day.
                if (
                    $schedule->last_sent_at &&
                    $schedule->last_sent_at->isSameDay($now)
                ) {
                    continue;
                }

                // Weekly reminders.
                if (
                    $reminder->repeat_type === 'weekly' &&
                    $schedule->day_of_week !== $now->format('l')
                ) {
                    continue;
                }

                // One-time reminders.
                if (
                    $reminder->repeat_type === 'once' &&
                    $schedule->last_sent_at !== null
                ) {
                    continue;
                }

                if (
                    !$reminder->user ||
                    $reminder->user->pushSubscriptions()->count() === 0
                ) {
                    continue;
                }

                try {
                    $reminder->user->notify(
                        new ReminderPushNotification(
                            $reminder->title,
                            $reminder->message
                        )
                    );

                    $schedule->update([
                        'last_sent_at' => $now,
                    ]);

                    $sent++;

                } catch (\Throwable $e) {
                    Log::error('Reminder push failed', [
                        'reminder_id' => $reminder->notification_id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }

        $this->info("Successfully processed reminders: {$sent}");

        return self::SUCCESS;
    }
}
