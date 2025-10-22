// app/Jobs/UpdatePricesJob.php
<?php

namespace App\Jobs;

use App\Services\PricingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class UpdatePricesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(PricingService $pricingService)
    {
        Log::info('Iniciando actualización automática de precios');
        
        try {
            $updatedCount = $pricingService->updateAllPrices();
            Log::info("Precios actualizados exitosamente. Productos actualizados: {$updatedCount}");
        } catch (\Exception $e) {
            Log::error('Error al actualizar precios: ' . $e->getMessage());
            throw $e;
        }
    }
}