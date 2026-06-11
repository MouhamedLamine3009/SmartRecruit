<?php

namespace App\Console;

use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Console\Commands\AnalysePendingCandidatures;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        AnalysePendingCandidatures::class,
    ];

    protected function schedule(\Illuminate\Console\Scheduling\Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
    }

    protected function commands()
    {
        // Load commands from routes/console.php if present
        if (file_exists($path = base_path('routes/console.php'))) {
            require $path;
        }
    }
}
