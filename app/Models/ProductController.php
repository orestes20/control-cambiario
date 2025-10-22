<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Services\PricingService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $pricingService;

    public function __construct(PricingService $pricingService)
    {
        $this->pricingService = $pricingService;
    }

    public function index()
    {
        $products = Product::with(['category', 'supplier', 'presentations.currentPrice'])
                          ->paginate(15);
        
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        $suppliers = Supplier::all();
        
        return view('products.create', compact('categories', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'base_cost_usd' => 'required|numeric|min:0',
            'profit_margin' => 'required|numeric|between:5,50',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'min_stock' => 'required|integer|min:0',
            'max_stock' => 'required|integer|gt:min_stock'
        ]);

        $product = Product::create($validated);

        // Crear presentaciones por defecto
        $product->presentations()->create([
            'presentation_name' => 'Unidad',
            'stock_quantity' => 0
        ]);

        // Actualizar precios
        $this->pricingService->updateProductPrices($product);

        return redirect()->route('products.index')
                         ->with('success', 'Producto creado exitosamente');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $suppliers = Supplier::all();
        
        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'base_cost_usd' => 'required|numeric|min:0',
            'profit_margin' => 'required|numeric|between:5,50',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'min_stock' => 'required|integer|min:0',
            'max_stock' => 'required|integer|gt:min_stock'
        ]);

        $product->update($validated);

        // Actualizar precios si cambió el costo o margen
        if ($product->wasChanged(['base_cost_usd', 'profit_margin'])) {
            $this->pricingService->updateProductPrices($product);
        }

        return redirect()->route('products.index')
                         ->with('success', 'Producto actualizado exitosamente');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        
        return redirect()->route('products.index')
                         ->with('success', 'Producto eliminado exitosamente');
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        
        $products = Product::with(['presentations.currentPrice'])
                          ->where('name', 'LIKE', "%{$query}%")
                          ->orWhereHas('category', function($q) use ($query) {
                              $q->where('name', 'LIKE', "%{$query}%");
                          })
                          ->limit(10)
                          ->get();

        return response()->json($products);
    }
}
