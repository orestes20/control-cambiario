<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Services\PricingService;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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
        $categories = Category::where('is_active', true)->get();
        $suppliers = Supplier::where('is_active', true)->get();

        return view('products.create', compact('categories', 'suppliers'));
    }

    public function store(Request $request)
    {
        
        \Log::info('Store method called', $request->all());

        $product = Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'base_cost_usd' => $request->base_cost_usd,
            'profit_margin' => $request->profit_margin,
            'category_id' => $request->category_id,
            'supplier_id' => $request->supplier_id,
            'min_stock' => $request->min_stock,
            'max_stock' => $request->max_stock,
            'is_active' => $request->has('is_active'),
        ]);

        // Crear presentaciones
        foreach ($request->presentations as $presentationData) {
            $product->presentations()->create([
                'presentation_name' => $presentationData['presentation_name'],
                'unit_weight_grams' => $presentationData['unit_weight_grams'] ?? null,
                'unit_volume_ml' => $presentationData['unit_volume_ml'] ?? null,
                'stock_quantity' => $presentationData['stock_quantity'],
            ]);
        }

        // Actualizar precios
        $this->pricingService->updateProductPrices($product);

        return redirect()->route('products.index')
            ->with('success', 'Producto creado exitosamente.');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'supplier', 'presentations.currentPrice']);

        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->get();
        $suppliers = Supplier::where('is_active', true)->get();

        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    public function update(Request $request, Product $product)
    {

        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'base_cost_usd' => $request->base_cost_usd,
            'profit_margin' => $request->profit_margin,
            'category_id' => $request->category_id,
            'supplier_id' => $request->supplier_id,
            'min_stock' => $request->min_stock,
            'max_stock' => $request->max_stock,
            'is_active' => $request->has('is_active'),
        ]);

        // Actualizar presentaciones - eliminar precios primero para evitar constraint violation
        foreach ($product->presentations as $presentation) {
            $presentation->prices()->delete(); // Eliminar precios asociados
        }
        $product->presentations()->delete(); // Eliminar presentaciones existentes

        foreach ($request->presentations as $presentationData) {
            $product->presentations()->create([
                'presentation_name' => $presentationData['presentation_name'],
                'unit_weight_grams' => $presentationData['unit_weight_grams'] ?? null,
                'unit_volume_ml' => $presentationData['unit_volume_ml'] ?? null,
                'stock_quantity' => $presentationData['stock_quantity'],
            ]);
        }

        // Recargar las presentaciones para asegurar que tengamos los IDs correctos
        $product->load('presentations');

        // Actualizar precios
        $this->pricingService->updateProductPrices($product);

        return redirect()->route('products.index')
            ->with('success', 'Producto actualizado exitosamente.');
    }

    public function destroy(Product $product)
    {
        // Eliminar precios asociados a las presentaciones antes de eliminar el producto
        foreach ($product->presentations as $presentation) {
            $presentation->prices()->delete();
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Producto eliminado exitosamente.');
    }
}
