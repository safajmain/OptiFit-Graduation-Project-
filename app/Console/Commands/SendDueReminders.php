<?php

namespace App\Console\Commands;

use App\Models\Reminder;
use App\Notifications\ReminderPushNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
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
        $failed = 0;

        foreach ($reminders as $reminder) {
            foreach ($reminder->schedules as $schedule) {
                if (
                    ! $reminder->user ||
                    ! $reminder->user->pushSubscriptions()->exists()
                ) {
                    continue;
                }

                foreach ($this->dueOccurrences($reminder, $schedule, $now) as $scheduledAt) {
                    if (! $this->claimOccurrence((int) $schedule->schedule_id, $scheduledAt, $now)) {
                        continue;
                    }

                    try {
                        $reminder->user->notify(
                            new ReminderPushNotification(
                                $reminder->title,
                                $reminder->message
                            )
                        );

                        DB::table('reminder_deliveries')
                            ->where('schedule_id', $schedule->schedule_id)
                            ->whereDate('occurrence_date', $scheduledAt->toDateString())
                            ->update([
                                'status' => 'sent',
                                'sent_at' => $now,
                            ]);

                        $schedule->update([
                            'last_sent_at' => $scheduledAt,
                        ]);

                        $sent++;
                    } catch (\Throwable $e) {
                        DB::table('reminder_deliveries')
                            ->where('schedule_id', $schedule->schedule_id)
                            ->whereDate('occurrence_date', $scheduledAt->toDateString())
                            ->update(['status' => 'failed']);

                        Log::error('Reminder push failed', [
                            'reminder_id' => $reminder->notification_id,
                            'schedule_id' => $schedule->schedule_id,
                            'occurrence_date' => $scheduledAt->toDateString(),
                            'error' => $e->getMessage(),
                        ]);

                        $failed++;
                    }
                }
            }
        }

        $this->info("Successfully processed reminders: {$sent}");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function dueOccurrences(Reminder $reminder, $schedule, Carbon $now): array
    {
        $timezone = config('app.timezone');
        $startDate = Carbon::parse($reminder->start_date->toDateString(), $timezone)->startOfDay();
        $endDate = $reminder->end_date
            ? Carbon::parse($reminder->end_date->toDateString(), $timezone)->startOfDay()
            : $now->copy()->startOfDay();
        $endDate = $endDate->min($now->copy()->startOfDay());

        if ($reminder->repeat_type === 'once') {
            $endDate = $startDate->copy();
        }

        if ($startDate->gt($endDate)) {
            return [];
        }

        $occurrences = [];

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            if (
                $reminder->repeat_type === 'weekly' &&
                $schedule->day_of_week !== $date->format('l')
            ) {
                continue;
            }

            $scheduledAt = Carbon::parse(
                $date->toDateString().' '.$schedule->reminder_time,
                $timezone
            );

            if ($scheduledAt->lte($now)) {
                $occurrences[] = $scheduledAt;
            }
        }

        return $occurrences;
    }

    private function claimOccurrence(int $scheduleId, Carbon $scheduledAt, Carbon $now): bool
    {
        $values = [
            'schedule_id' => $scheduleId,
            'occurrence_date' => $scheduledAt->toDateString(),
            'status' => 'processing',
            'claimed_at' => $now,
        ];

        if (DB::table('reminder_deliveries')->insertOrIgnore($values) === 1) {
            return true;
        }

        return DB::table('reminder_deliveries')
            ->where('schedule_id', $scheduleId)
            ->whereDate('occurrence_date', $scheduledAt->toDateString())
            ->where('status', 'failed')
            ->update([
                'status' => 'processing',
                'claimed_at' => $now,
                'sent_at' => null,
            ]) === 1;
    }
}
