<?php

namespace Database\Seeders;

use App\Models\Product;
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
            [
                'name' => 'Laptop Dell XPS 13',
                'description' => 'Laptop ultrabook dengan performa tinggi, perfect untuk development',
                'price' => 15000000,
                'stock' => 5,
            ],
            [
                'name' => 'Mouse Logitech MX Master 3',
                'description' => 'Mouse wireless ergonomis dengan presisi tinggi',
                'price' => 800000,
                'stock' => 20,
            ],
            [
                'name' => 'Keyboard Mechanical RGB',
                'description' => 'Keyboard gaming dengan switch mekanik yang responsif',
                'price' => 1200000,
                'stock' => 15,
            ],
            [
                'name' => 'Monitor LG 27 Inch 4K',
                'description' => 'Monitor 4K untuk production dan gaming',
                'price' => 4500000,
                'stock' => 8,
            ],
            [
                'name' => 'Webcam Logitech C920',
                'description' => 'Webcam HD untuk streaming dan video conference',
                'price' => 500000,
                'stock' => 12,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
