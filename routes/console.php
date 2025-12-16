<?php

use App\Jobs\SendExpertiseDeadlineReminders;
use App\Jobs\SendTeoDeadlineReminders;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Schedule::job(new SendTeoDeadlineReminders)->daily();
Schedule::job(new SendExpertiseDeadlineReminders)->daily();