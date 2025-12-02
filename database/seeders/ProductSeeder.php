<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'Soft Linen',
                'slug' => 'soft-linen',
                'image' => 'ranjang2.jpg',
                'price' => 49.9,
                'description' => 'A soft linen pillow for everyday comfort.',
            ],
            [
                'name' => 'Classic Wood Chair',
                'slug' => 'classic-wood-chair',
                'image' => 'kursi.jpg',
                'price' => 89.5,
                'description' => 'A sturdy wooden chair with a clean design.',
            ],
            [
                'name' => 'Minimalist Desk',
                'slug' => 'minimalist-desk',
                'image' => 'mejatv.jpg',
                'price' => 35.0,
                'description' => 'Warm light for a cozy workspace.',
            ],
            [
                'name' => 'storage cupboard',
                'slug' => 'storage-cupboard',
                'image' => 'lemaripenyimpanan.jpg',
                'price' => 55.2,
                'description' => 'A knit blanket for warm nights.',
            ],
            [
                'name' => 'Oak Coffee Table',
                'slug' => 'oak-coffee-table',
                'image' => 'mejasantai.jpg',
                'price' => 120.0,
                'description' => 'A simple oak table for living spaces.',
            ],
            [
                'name' => 'wardrobe',
                'slug' => 'wardrobe',
                'image' => 'lemaripakaian.jpg',
                'price' => 22.0,
                'description' => 'A handcrafted vase for your home.',
            ],
            [
                'name' => 'dish rack',
                'slug' => 'dish-rack',
                'image' => 'diningroomset.jpg',
                'price' => 78.5,
                'description' => 'A cotton rug with a clean pattern.',
            ],
            [
                'name' => 'mini table',
                'slug' => 'mini-table',
                'image' => 'minitekas.jpg',
                'price' => 29.9,
                'description' => 'A minimal table for any room.',
            ],
        ];


        foreach ($products as $p) {
            Product::create($p);
        }
    }
}
