<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // Envoi automatique des rappels hebdomadaires chaque lundi à 9h00
        $schedule->command('clients:send-reminders')
                ->weekly()
                ->mondays()
                ->at('09:00')
                ->withoutOverlapping()
                ->runInBackground();
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}
