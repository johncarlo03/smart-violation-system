<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('students:promote-year-level')
    ->yearlyOn(6, 1, '00:00');

Schedule::command('violations:send-reminders')
    ->dailyAt('08:00')
    ->timezone('Asia/Manila');