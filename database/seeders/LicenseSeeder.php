<?php

namespace Database\Seeders;

use App\Models\License;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LicenseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::all();
        $users = User::all();

        foreach ($products as $product) {
            // her ürün için 10 tane lisans oluştur
            for ($i = 0; $i < 10; $i++) {
                License::create([
                    'product_id' => $product->id,
                    'license_key' => Str::random(16),
                    'user_id' => User::inRandomOrder()->first()->id
                ]);
            }
        }
    }
}
