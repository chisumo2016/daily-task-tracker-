<?php

declare(strict_types=1);

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function (): void {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('auth:clear-resets')->daily();
Schedule::command('app:generate-recurring-task')
    ->everyMinute()
    ->runInBackground()
    ->appendOutputTo(storage_path('logs/recurring-cron.log'));
Schedule::command('app:archive-expired-recurring-task')->daily();

// Schedule::command('app:generate-recurring-task')->everyMinute()->withoutOverlapping();
// Schedule::command('app:generate-recurring-task')->dailyAt('00:30')
//    ->runInBackground()->sendOutputTo(storage_path('logs/recurring-cron.log'));
