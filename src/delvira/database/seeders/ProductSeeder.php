<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'The Ordinary Niacinamide 10% + Zinc 1%',
                'price' => 150000,
                'stock' => 20,
                'image' => 'the-ordinary-niacinamide.jpg',
            ],
            [
                'name' => 'COSRX Low pH Good Morning Gel Cleanser',
                'price' => 120000,
                'stock' => 30,
                'image' => 'cosrx-cleanser.jpg',
            ],
            [
                'name' => 'Hada Labo Gokujyun Hyaluronic Acid Lotion',
                'price' => 180000,
                'stock' => 25,
                'image' => 'hada-labo-lotion.jpg',
            ],
            [
                'name' => 'Biore UV Aqua Rich Watery Essence SPF 50+',
                'price' => 100000,
                'stock' => 40,
                'image' => 'biore-uv-aqua-rich.jpg',
            ],
            [
                'name' => 'SK-II Facial Treatment Essence',
                'price' => 750000,
                'stock' => 10,
                'image' => 'sk-ii-essence.jpg',
            ],
        ];

        foreach ($products as $p) {
            Product::create($p);
        }
    }
}
