<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

class ReminderCronController extends Controller
{
    private const LOCK_NAME = 'optifit:cron:reminders';

    public function run(Request $request): JsonResponse
    {
        $secret = config('services.cron.secret');

        if (
            ! is_string($secret) ||
            strlen($secret) < 32 ||
            trim($secret) !== $secret
        ) {
            return response()->json(['error' => 'service_unavailable'], 503);
        }

        $providedSecret = $request->header('X-Cron-Secret');

        if (
            ! is_string($providedSecret) ||
            $providedSecret === '' ||
            ! hash_equals($secret, $providedSecret)
        ) {
            return response()->json(['error' => 'unauthorized'], 401);
        }

        try {
            $lock = Cache::store('database')->lock(self::LOCK_NAME, 600);
            $acquired = $lock->get();
        } catch (Throwable $exception) {
            Log::error('Reminder cron lock could not be acquired', [
                'exception' => $exception::class,
            ]);

            return response()->json(['error' => 'service_unavailable'], 503);
        }

        if (! $acquired) {
            return response()->json(['error' => 'already_running'], 409);
        }

        $releaseFailed = false;

        try {
            $exitCode = Artisan::call('app:send-due-reminders');
            $result = $exitCode === 0
                ? response()->json(['status' => 'ok'])
                : response()->json(['error' => 'command_failed'], 500);
        } catch (Throwable $exception) {
            Log::error('Reminder cron command failed', [
                'exception' => $exception::class,
            ]);

            $result = response()->json(['error' => 'command_failed'], 500);
        } finally {
            try {
                $lock->release();
            } catch (Throwable $exception) {
                $releaseFailed = true;

                Log::error('Reminder cron lock could not be released', [
                    'exception' => $exception::class,
                ]);
            }
        }

        return $releaseFailed
            ? response()->json(['error' => 'service_unavailable'], 503)
            : $result;
    }
}
