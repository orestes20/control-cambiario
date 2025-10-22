<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Granos y Cereales', 'slug' => 'granos-cereales'],
            ['name' => 'Lácteos', 'slug' => 'lacteos'],
            ['name' => 'Carnes y Embutidos', 'slug' => 'carnes-embutidos'],
            ['name' => 'Frutas y Verduras', 'slug' => 'frutas-verduras'],
            ['name' => 'Productos de Limpieza', 'slug' => 'productos-limpieza'],
            ['name' => 'Bebidas', 'slug' => 'bebidas'],
            ['name' => 'Snacks y Dulces', 'slug' => 'snacks-dulces'],
            ['name' => 'Condimentos y Especias', 'slug' => 'condimentos-especias']
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}