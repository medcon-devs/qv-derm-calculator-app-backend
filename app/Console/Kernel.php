<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    public function __construct(...$args)
    {
        parent::__construct(...$args);
        date_default_timezone_set('Asia/Dubai'); // ← Fix CLI timezone
    }

    protected function schedule(Schedule $schedule)
    {
        $schedule->call(function () {
            file_put_contents(storage_path('logs/schedule-test.txt'), now() . "\n", FILE_APPEND);
        })->everyMinute();
    }
}

