<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create([
            'name' => 'Product A',
            'price' => 100
        ]);

        Product::create([
            'name' => 'Product B',
            'price' => 200
        ]);

        Product::create([
            'name' => 'Product C',
            'price' => 150
        ]);
    }
}
