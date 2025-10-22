// app/Console/Kernel.php
<?php

namespace App\Console;

use App\Jobs\UpdatePricesJob;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Actualizar precios todos los días a las 4:30 PM
        $schedule->job(new UpdatePricesJob())
                 ->dailyAt('16:30')
                 ->timezone('America/Caracas')
                 ->withoutOverlapping()
                 ->onOneServer()
                 ->then(function () {
                     \Log::info('Job de actualización de precios completado');
                 });

        // Verificar stock bajo cada hora
        $schedule->call(function () {
            $inventoryService = app(\App\Services\InventoryService::class);
            $alerts = $inventoryService->getStockAlerts();
            
            if ($alerts['total_alerts'] > 0) {
                \Log::warning("Alertas de inventorio: {$alerts['total_alerts']} productos necesitan atención");
            }
        })->hourly();

        // Actualizar tasa de cambio cada 4 horas
        $schedule->call(function () {
            $exchangeRateService = app(\App\Services\ExchangeRateService::class);
            $exchangeRateService->fetchAndStoreRate();
        })->everyFourHours();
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