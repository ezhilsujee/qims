<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        \App\Console\Commands\AutoMarkAttendance::class,
    ];

    protected function schedule(Schedule $schedule)
    {
        // Run daily at 12:01 AM
        $schedule->command('attendance:auto-mark')->dailyAt('00:01');
    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
