<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reminder_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')
                ->constrained('notification_schedules', 'schedule_id')
                ->cascadeOnDelete();
            $table->date('occurrence_date');
            $table->string('status', 20)->default('processing');
            $table->timestamp('claimed_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->unique(['schedule_id', 'occurrence_date']);
        });

        DB::table('notification_schedules as schedules')
            ->join('notifications', 'notifications.notification_id', '=', 'schedules.notification_id')
            ->whereNotNull('schedules.last_sent_at')
            ->select(
                'schedules.schedule_id',
                'schedules.last_sent_at',
                'notifications.start_date',
                'notifications.repeat_type'
            )
            ->orderBy('schedules.schedule_id')
            ->each(function (object $schedule): void {
                $sentAt = Carbon::parse($schedule->last_sent_at, config('app.timezone'));
                $occurrenceDate = $schedule->repeat_type === 'once'
                    ? Carbon::parse($schedule->start_date, config('app.timezone'))->toDateString()
                    : $sentAt->toDateString();

                DB::table('reminder_deliveries')->insertOrIgnore([
                    'schedule_id' => $schedule->schedule_id,
                    'occurrence_date' => $occurrenceDate,
                    'status' => 'sent',
                    'claimed_at' => $sentAt,
                    'sent_at' => $sentAt,
                ]);
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminder_deliveries');
    }
};
