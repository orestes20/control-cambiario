<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductPresentation;
use App\Services\PricingService;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    protected $pricingService;

    public function __construct(PricingService $pricingService)
    {
        $this->pricingService = $pricingService;
    }

    public function run()
    {
        $products = [
            // Granos
            [
                'name' => 'Arroz Blanco',
                'description' => 'Arroz blanco de alta calidad',
                'base_cost_usd' => 0.80,
                'profit_margin' => 25,
                'category_id' => 1,
                'supplier_id' => 1,
                'presentations' => [
                    ['presentation_name' => '1kg', 'unit_weight_grams' => 1000, 'stock_quantity' => 50],
                    ['presentation_name' => '500gr', 'unit_weight_grams' => 500, 'stock_quantity' => 30],
                    ['presentation_name' => '5kg', 'unit_weight_grams' => 5000, 'stock_quantity' => 20]
                ]
            ],
            [
                'name' => 'Frijoles Negros',
                'description' => 'Frijoles negros seleccionados',
                'base_cost_usd' => 1.20,
                'profit_margin' => 30,
                'category_id' => 1,
                'supplier_id' => 1,
                'presentations' => [
                    ['presentation_name' => '500gr', 'unit_weight_grams' => 500, 'stock_quantity' => 40],
                    ['presentation_name' => '1kg', 'unit_weight_grams' => 1000, 'stock_quantity' => 25]
                ]
            ],
            // Lácteos
            [
                'name' => 'Leche Entera',
                'description' => 'Leche pasteurizada entera',
                'base_cost_usd' => 1.50,
                'profit_margin' => 20,
                'category_id' => 2,
                'supplier_id' => 2,
                'presentations' => [
                    ['presentation_name' => '1L', 'unit_volume_ml' => 1000, 'stock_quantity' => 100],
                    ['presentation_name' => '500ml', 'unit_volume_ml' => 500, 'stock_quantity' => 60]
                ]
            ],
            // Bebidas
            [
                'name' => 'Jugo de Naranja',
                'description' => 'Jugo natural de naranja',
                'base_cost_usd' => 2.00,
                'profit_margin' => 35,
                'category_id' => 6,
                'supplier_id' => 3,
                'presentations' => [
                    ['presentation_name' => '1L', 'unit_volume_ml' => 1000, 'stock_quantity' => 45],
                    ['presentation_name' => '250ml', 'unit_volume_ml' => 250, 'stock_quantity' => 80]
                ]
            ],
            // Productos de limpieza
            [
                'name' => 'Detergente Líquido',
                'description' => 'Detergente multiusos',
                'base_cost_usd' => 3.50,
                'profit_margin' => 40,
                'category_id' => 5,
                'supplier_id' => 2,
                'presentations' => [
                    ['presentation_name' => '1L', 'unit_volume_ml' => 1000, 'stock_quantity' => 35],
                    ['presentation_name' => '500ml', 'unit_volume_ml' => 500, 'stock_quantity' => 50]
                ]
            ]
        ];

        foreach ($products as $productData) {
            $presentations = $productData['presentations'];
            unset($productData['presentations']);

            $product = Product::create($productData);

            foreach ($presentations as $presentation) {
                ProductPresentation::create([
                    'product_id' => $product->id,
                    'presentation_name' => $presentation['presentation_name'],
                    'unit_weight_grams' => $presentation['unit_weight_grams'] ?? null,
                    'unit_volume_ml' => $presentation['unit_volume_ml'] ?? null,
                    'stock_quantity' => $presentation['stock_quantity']
                ]);
            }

            // Actualizar precios
            $this->pricingService->updateProductPrices($product);
        }
    }
}