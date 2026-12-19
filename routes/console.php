<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::registerCommand(new \App\Console\Commands\ImportUsadosFromConsur());

Schedule::command('instagram:sync')->everySixHours()->withoutOverlapping();
Schedule::command('instagram:sync --refresh-token')->twiceMonthly(1, 15, '03:00')->withoutOverlapping();
