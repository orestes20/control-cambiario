<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\SaleService;
use Illuminate\Http\Request;

class POSController extends Controller
{
    protected $saleService;

    public function __construct(SaleService $saleService)
    {
        $this->saleService = $saleService;
    }

    public function processSale(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.presentation_id' => 'required|exists:product_presentations,id',
            'items.*.quantity' => 'required|integer|min:1'
        ]);

        try {
            $sale = $this->saleService->processSale($validated['items'], auth()->user());

            return response()->json([
                'success' => true,
                'sale_id' => $sale->id,
                'total' => $sale->total_amount_bs,
                'message' => 'Venta procesada exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
}
