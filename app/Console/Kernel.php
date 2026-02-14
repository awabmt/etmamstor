<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->call(function () {
            \App\Models\StoreDomain::where('status', 'pending_verification')->each(function ($d) {
                \App\Jobs\VerifyDomainDnsJob::dispatch($d);
            });
        })->hourly();

        $schedule->call(function () {
            \App\Models\Store::pluck('id')->each(function ($storeId) {
                \App\Jobs\InventoryLowStockAlertJob::dispatch($storeId);
            });
        })->daily();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
