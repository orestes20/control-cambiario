<?php

namespace App\Http\Controllers;

use App\Models\ProductPresentation;
use App\Models\SaleTransaction;
use App\Services\SaleService;
use Illuminate\Http\Request;

class POSController extends Controller
{
    protected $saleService;

    public function __construct(SaleService $saleService)
    {
        $this->saleService = $saleService;
    }

    public function index()
    {
        return view('pos.index');
    }

    public function searchProducts(Request $request)
    {
        $query = $request->get('q');
        
        $presentations = ProductPresentation::with(['product', 'currentPrice'])
            ->whereHas('product', function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                ->where('is_active', true);
            })
            ->where('stock_quantity', '>', 0)
            ->limit(10)
            ->get();
        return response()->json($presentations);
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

    public function receipt($id)
    {
        $sale = SaleTransaction::with(['items.productPresentation.product', 'user'])
                              ->findOrFail($id);
        
        return view('pos.receipt', compact('sale'));
    }
}
