<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Daftar command Artisan yang tersedia di aplikasi.
     */
    protected $commands = [
        \App\Console\Commands\ProsesEmailCommand::class, // daftarkan command email
    ];

    
    /**
     * Mendefinisikan jadwal command.
     */
    protected function schedule(Schedule $schedule)
    {
        // Menjalankan command email setiap 1 menit
        $schedule->command('app:proses-email-command')->everyMinute();
    }

    /**
     * Register command untuk aplikasi.
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
