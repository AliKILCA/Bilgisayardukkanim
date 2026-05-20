<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product; // Model bağlantısı

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Fabrikaya 50 adet ürün üretme emri veriyoruz
        Product::factory(50)->create();
    }
}
