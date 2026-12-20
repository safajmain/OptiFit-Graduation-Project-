<?php

namespace App\Console\Commands;

use App\Models\NotificationSchedule;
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
        $failed = 0;
        $sent = 0;

        $staleClaims = DB::table('reminder_deliveries')
            ->where('status', 'processing')
            ->whereNotNull('claimed_at')
            ->where('claimed_at', '<=', $now->copy()->subMinutes(15))
            ->update(['status' => 'uncertain']);

        if ($staleClaims > 0) {
            Log::warning('Stale reminder deliveries marked uncertain', [
                'count' => $staleClaims,
            ]);
        }

        $reminders = Reminder::with(['user', 'schedules'])
            ->where('is_active', true)
            ->whereDate('start_date', '<=', $today)
            ->where(function ($query) use ($today) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', $today);
            })
            ->get();

        foreach ($reminders as $reminder) {
            foreach ($reminder->schedules as $schedule) {
                if (
                    ! $reminder->user ||
                    ! $reminder->user->pushSubscriptions()->exists()
                ) {
                    continue;
                }

                $scheduledAt = $this->dueOccurrence($reminder, $schedule, $now);

                if (! $scheduledAt) {
                    continue;
                }

                $failedOccurrence = $this->failedOccurrence(
                    $schedule,
                    $scheduledAt
                );

                if ($failedOccurrence) {
                    $scheduledAt = $failedOccurrence;
                } elseif ($this->alreadyHandled($schedule, $scheduledAt)) {
                    continue;
                }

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
                } catch (\Throwable $e) {
                    DB::table('reminder_deliveries')
                        ->where('schedule_id', $schedule->schedule_id)
                        ->whereDate('occurrence_date', $scheduledAt->toDateString())
                        ->where('status', 'processing')
                        ->update(['status' => 'failed']);

                    Log::error('Reminder push failed', [
                        'reminder_id' => $reminder->notification_id,
                        'schedule_id' => $schedule->schedule_id,
                        'occurrence_date' => $scheduledAt->toDateString(),
                        'error' => $e->getMessage(),
                    ]);

                    $failed++;

                    continue;
                }

                $markedSent = DB::table('reminder_deliveries')
                    ->where('schedule_id', $schedule->schedule_id)
                    ->whereDate('occurrence_date', $scheduledAt->toDateString())
                    ->where('status', 'processing')
                    ->update([
                        'status' => 'sent',
                        'sent_at' => $now,
                    ]);

                if ($markedSent !== 1) {
                    Log::critical('Sent reminder could not be recorded', [
                        'reminder_id' => $reminder->notification_id,
                        'schedule_id' => $schedule->schedule_id,
                        'occurrence_date' => $scheduledAt->toDateString(),
                    ]);

                    $failed++;

                    continue;
                }

                try {
                    $schedule->update([
                        'last_sent_at' => $scheduledAt,
                    ]);
                } catch (\Throwable $e) {
                    Log::error('Reminder last sent time update failed', [
                        'reminder_id' => $reminder->notification_id,
                        'schedule_id' => $schedule->schedule_id,
                        'occurrence_date' => $scheduledAt->toDateString(),
                        'error' => $e->getMessage(),
                    ]);

                    $failed++;
                }

                $sent++;
            }
        }

        $this->info("Successfully processed reminders: {$sent}");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function dueOccurrence(Reminder $reminder, NotificationSchedule $schedule, Carbon $now): ?Carbon
    {
        $timezone = config('app.timezone');
        $startDate = Carbon::parse($reminder->start_date->toDateString(), $timezone)->startOfDay();
        $endDate = $reminder->end_date
            ? Carbon::parse($reminder->end_date->toDateString(), $timezone)->startOfDay()
            : $now->copy()->startOfDay();
        $candidateDate = $endDate->min($now->copy()->startOfDay());

        if ($reminder->repeat_type === 'once') {
            $candidateDate = $startDate->copy();
        } elseif ($reminder->repeat_type === 'weekly') {
            $weekdays = [
                'Sunday' => 0,
                'Monday' => 1,
                'Tuesday' => 2,
                'Wednesday' => 3,
                'Thursday' => 4,
                'Friday' => 5,
                'Saturday' => 6,
            ];

            if (! isset($weekdays[$schedule->day_of_week])) {
                return null;
            }

            $daysBack = ($candidateDate->dayOfWeek - $weekdays[$schedule->day_of_week] + 7) % 7;
            $candidateDate->subDays($daysBack);
        }

        $scheduledAt = Carbon::parse(
            $candidateDate->toDateString().' '.$schedule->reminder_time,
            $timezone
        );

        if ($scheduledAt->gt($now)) {
            if ($reminder->repeat_type === 'daily') {
                $candidateDate->subDay();
            } elseif ($reminder->repeat_type === 'weekly') {
                $candidateDate->subWeek();
            } else {
                return null;
            }

            $scheduledAt = Carbon::parse(
                $candidateDate->toDateString().' '.$schedule->reminder_time,
                $timezone
            );
        }

        if (
            $candidateDate->lt($startDate) ||
            $candidateDate->gt($endDate) ||
            $scheduledAt->gt($now)
        ) {
            return null;
        }

        return $scheduledAt;
    }

    private function alreadyHandled(NotificationSchedule $schedule, Carbon $scheduledAt): bool
    {
        if (
            $schedule->last_sent_at &&
            $schedule->last_sent_at->toDateString() >= $scheduledAt->toDateString()
        ) {
            return true;
        }

        $lastHandledDate = DB::table('reminder_deliveries')
            ->where('schedule_id', $schedule->schedule_id)
            ->whereIn('status', ['sent', 'skipped', 'uncertain'])
            ->max('occurrence_date');

        return $lastHandledDate !== null && $lastHandledDate >= $scheduledAt->toDateString();
    }

    private function failedOccurrence(NotificationSchedule $schedule, Carbon $latestDue): ?Carbon
    {
        $occurrenceDate = DB::table('reminder_deliveries')
            ->where('schedule_id', $schedule->schedule_id)
            ->where('status', 'failed')
            ->whereDate('occurrence_date', '<=', $latestDue->toDateString())
            ->orderBy('occurrence_date')
            ->value('occurrence_date');

        if ($occurrenceDate === null) {
            return null;
        }

        return Carbon::parse(
            $occurrenceDate.' '.$schedule->reminder_time,
            config('app.timezone')
        );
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
