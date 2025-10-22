<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductPresentation;
use App\Models\Price;
use App\Models\ExchangeRate;

class PricingService
{
    protected $exchangeRateService;

    public function __construct(ExchangeRateService $exchangeRateService)
    {
        $this->exchangeRateService = $exchangeRateService;
    }

    public function calculateSalePrice($costUsd, $profitMargin, $exchangeRate = null)
    {
        if (!$exchangeRate) {
            $exchangeRate = $this->exchangeRateService->getCurrentRate()->rate_bs;
        }

        // Fórmula: precio_venta = (costo_usd × tasa_cambio) × (1 + margen_ganancia)
        $priceBs = ($costUsd * $exchangeRate) * (1 + ($profitMargin / 100));

        return round($priceBs, 2);
    }

    public function updateProductPrices(Product $product)
    {
        $currentRate = $this->exchangeRateService->getCurrentRate();

        foreach ($product->presentations as $presentation) {
            $salePrice = $this->calculateSalePrice(
                $product->base_cost_usd,
                $product->profit_margin,
                $currentRate->rate_bs
            );

            Price::create([
                'product_presentation_id' => $presentation->id,
                'sale_price_bs' => $salePrice,
                'exchange_rate_id' => $currentRate->id,
                'effective_date' => now()
            ]);
        }
    }

    public function updateAllPrices()
    {
        $products = Product::where('is_active', true)->get();
        $updatedCount = 0;

        foreach ($products as $product) {
            try {
                $this->updateProductPrices($product);
                $updatedCount++;
            } catch (\Exception $e) {
                \Log::error("Error updating prices for product {$product->id}: " . $e->getMessage());
            }
        }

        return $updatedCount;
    }

    public function getProductPrice(ProductPresentation $presentation)
    {
        $currentPrice = $presentation->currentPrice;

        if (!$currentPrice) {
            // Calcular precio si no existe
            $product = $presentation->product;
            $rate = $this->exchangeRateService->getCurrentRate();
            
            $salePrice = $this->calculateSalePrice(
                $product->base_cost_usd,
                $product->profit_margin,
                $rate->rate_bs
            );

            $currentPrice = Price::create([
                'product_presentation_id' => $presentation->id,
                'sale_price_bs' => $salePrice,
                'exchange_rate_id' => $rate->id,
                'effective_date' => now()
            ]);
        }

        return $currentPrice;
    }
}