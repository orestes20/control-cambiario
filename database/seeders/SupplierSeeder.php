<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run()
    {
        $suppliers = [
            [
                'name' => 'Distribuidora Central',
                'contact_person' => 'Juan Pérez',
                'phone' => '0212-555-1234',
                'email' => 'contacto@distribuidoracentral.com',
                'address' => 'Av. Principal, Edificio Comercial'
            ],
            [
                'name' => 'Abarrotes del Valle',
                'contact_person' => 'María González',
                'phone' => '0212-555-5678',
                'email' => 'info@abarrotesvalle.com',
                'address' => 'Calle 5, Local 10, Valle'
            ],
            [
                'name' => 'Comercializadora XYZ',
                'contact_person' => 'Carlos Rodríguez',
                'phone' => '0212-555-9012',
                'email' => 'ventas@comercializadoraxyz.com',
                'address' => 'Zona Industrial Norte'
            ]
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}