<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Emas Batangan 1 Gram',
            'weight' => 1.00,
            'price' => 1350000.00,
        ]);

        Product::create([
            'name' => 'Emas Batangan 5 Gram',
            'weight' => 5.00,
            'price' => 6500000.00,
        ]);

        Product::create([
            'name' => 'Emas Batangan 10 Gram',
            'weight' => 10.00,
            'price' => 12900000.00,
        ]);
    }
}
