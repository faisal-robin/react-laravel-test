<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'img'        => '/products/nike-air-max.png',
                'brand'      => 'Nike',
                'title'      => 'Nike Air Max 270',
                'rating'     => 4.5,
                'reviews'    => 120,
                'sellPrice'  => 129.99,
                'orders'     => '250',
                'mrp'        => '159.99',
                'discount'   => 19,
                'category'   => 'men',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'img'        => '/products/adidas-ultraboost.png',
                'brand'      => 'Adidas',
                'title'      => 'Adidas Ultraboost 22',
                'rating'     => 4.7,
                'reviews'    => 95,
                'sellPrice'  => 149.99,
                'orders'     => '180',
                'mrp'        => '189.99',
                'discount'   => 21,
                'category'   => 'women',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
