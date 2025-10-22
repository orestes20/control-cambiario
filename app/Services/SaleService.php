<?php

namespace App\Services;

use App\Models\SaleTransaction;
use App\Models\SaleItem;
use App\Models\ProductPresentation;
use Illuminate\Support\Facades\DB;

class SaleService
{
    protected $pricingService;

    public function __construct(PricingService $pricingService)
    {
        $this->pricingService = $pricingService;
    }

    public function processSale(array $items, $user)
    {
        return DB::transaction(function () use ($items, $user) {
            $totalAmount = 0;
            $itemsCount = 0;

            // Crear la transacción
            $sale = SaleTransaction::create([
                'total_amount_bs' => 0, // Se actualizará después
                'items_count' => 0,
                'user_id' => $user->id,
                'sale_date' => now()
            ]);

            // Procesar cada item
            foreach ($items as $itemData) {
                $presentation = ProductPresentation::findOrFail($itemData['presentation_id']);
                $quantity = $itemData['quantity'];

                // Verificar stock
                if ($presentation->stock_quantity < $quantity) {
                    throw new \Exception("Stock insuficiente para {$presentation->product->name} - {$presentation->presentation_name}");
                }

                // Obtener precio actual
                $price = $this->pricingService->getProductPrice($presentation);
                $unitPrice = $price->sale_price_bs;
                $subtotal = $unitPrice * $quantity;

                // Crear item de venta
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_presentation_id' => $presentation->id,
                    'quantity' => $quantity,
                    'unit_price_bs' => $unitPrice,
                    'subtotal_bs' => $subtotal
                ]);

                // Actualizar stock
                $presentation->decrement('stock_quantity', $quantity);

                $totalAmount += $subtotal;
                $itemsCount += $quantity;
            }

            // Actualizar totales de la venta
            $sale->update([
                'total_amount_bs' => $totalAmount,
                'items_count' => $itemsCount
            ]);

            return $sale;
        });
    }

    public function getSaleHistory($dateFrom = null, $dateTo = null)
    {
        $query = SaleTransaction::with(['user', 'items.productPresentation.product']);

        if ($dateFrom) {
            $query->whereDate('sale_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('sale_date', '<=', $dateTo);
        }

        return $query->orderBy('sale_date', 'desc')
                    ->paginate(20);
    }

    public function getDailySales($date = null)
    {
        if (!$date) {
            $date = now()->format('Y-m-d');
        }

        return SaleTransaction::whereDate('sale_date', $date)
                             ->sum('total_amount_bs') ?? 0;
    }

    public function getTopSellingProducts($limit = 10)
    {
        return SaleItem::select('product_presentation_id')
                      ->selectRaw('SUM(quantity) as total_quantity')
                      ->selectRaw('SUM(subtotal_bs) as total_sales')
                      ->with('productPresentation.product')
                      ->groupBy('product_presentation_id')
                      ->orderByDesc('total_quantity')
                      ->limit($limit)
                      ->get();
    }
}