<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['name' => 'Laptop Gamer', 'price' => 1200.00, 'stock' => 10],
            ['name' => 'Mouse Inalámbrico', 'price' => 25.50, 'stock' => 50],
            ['name' => 'Teclado Mecánico', 'price' => 85.00, 'stock' => 30],
            ['name' => 'Monitor 24"', 'price' => 150.00, 'stock' => 20],
            ['name' => 'Auriculares Bluetooth', 'price' => 45.00, 'stock' => 40],
        ];

        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }
    }
}
