<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule untuk otomatis menjalankan proses email
Schedule::command('email:proses')
    ->everyMinute()
    ->withoutOverlapping()
    ->runInBackground();
