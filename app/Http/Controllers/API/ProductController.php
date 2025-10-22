<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\ProductPresentation;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function search(Request $request)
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

    public function available(Request $request)
    {
        $presentations = ProductPresentation::with(['product', 'currentPrice'])
            ->where('stock_quantity', '>', 0)
            ->whereHas('product', function($q) {
                $q->where('is_active', true);
            })
            ->get();

        return response()->json($presentations);
    }
}
