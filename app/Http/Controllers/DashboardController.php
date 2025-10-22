<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductPresentation;
use App\Models\SaleTransaction;
use App\Services\ExchangeRateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Estadísticas generales
        $stats = [
            'total_products' => Product::where('is_active', true)->count(),
            'low_stock_products' => ProductPresentation::join('products', 'product_presentations.product_id', '=', 'products.id')
                ->where('products.is_active', true)
                ->whereColumn('product_presentations.stock_quantity', '<=', 'products.min_stock')
                ->count(),
            'today_sales' => SaleTransaction::whereDate('created_at', today())->sum('total_amount_bs'),
        ];

        // Tasa de cambio actual
        $exchangeRateService = new ExchangeRateService();
        $currentRate = $exchangeRateService->getCurrentRate();

        // Productos con stock bajo
        $lowStockProducts = ProductPresentation::with('product')
            ->join('products', 'product_presentations.product_id', '=', 'products.id')
            ->where('products.is_active', true)
            ->whereColumn('product_presentations.stock_quantity', '<=', 'products.min_stock')
            ->select('product_presentations.*')
            ->get();

        // Productos recientes
        $recentProducts = Product::with(['presentations' => function($query) {
            $query->with('currentPrice');
        }])
        ->where('is_active', true)
        ->latest()
        ->limit(10)
        ->get();

        return view('dashboard', compact('stats', 'currentRate', 'lowStockProducts', 'recentProducts'));
    }
}
