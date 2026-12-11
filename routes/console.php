<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('sims:keep-alive')
    ->hourly()
    ->withoutOverlapping();

Schedule::command('sims:poll-network')
    ->everySixHours()
    ->withoutOverlapping();