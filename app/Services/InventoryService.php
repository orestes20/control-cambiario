// app/Services/InventoryService.php
<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductPresentation;

class InventoryService
{
    public function getLowStockProducts()
    {
        return ProductPresentation::with('product')
                                 ->whereHas('product', function($query) {
                                     $query->where('is_active', true);
                                 })
                                 ->whereRaw('stock_quantity <= (SELECT min_stock FROM products WHERE products.id = product_presentations.product_id)')
                                 ->get();
    }

    public function getOutOfStockProducts()
    {
        return ProductPresentation::with('product')
                                 ->whereHas('product', function($query) {
                                     $query->where('is_active', true);
                                 })
                                 ->where('stock_quantity', 0)
                                 ->get();
    }

    public function getStockAlerts()
    {
        $lowStock = $this->getLowStockProducts();
        $outOfStock = $this->getOutOfStockProducts();

        return [
            'low_stock' => $lowStock,
            'out_of_stock' => $outOfStock,
            'total_alerts' => $lowStock->count() + $outOfStock->count()
        ];
    }

    public function updateStock(ProductPresentation $presentation, $quantity, $type = 'add')
    {
        if ($type === 'add') {
            $presentation->increment('stock_quantity', $quantity);
        } else {
            $presentation->decrement('stock_quantity', $quantity);
        }

        return $presentation->fresh();
    }

    public function checkStockAvailability(ProductPresentation $presentation, $requiredQuantity)
    {
        return $presentation->stock_quantity >= $requiredQuantity;
    }

    public function getInventoryValue()
    {
        return ProductPresentation::with(['product', 'currentPrice'])->whereHas('product', function($query){$query->where('is_active', true);})->get()->sum(function ($presentation){$price = $presentation->currentPrice->sale_price_bs ?? 0;return $presentation->stock_quantity * $price;});
    }
}