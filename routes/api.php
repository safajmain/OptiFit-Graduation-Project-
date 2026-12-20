<?php

use App\Http\Controllers\ReminderCronController;
use Illuminate\Support\Facades\Route;

Route::post('/cron/reminders', [ReminderCronController::class, 'run'])
    ->name('api.cron.reminders');
