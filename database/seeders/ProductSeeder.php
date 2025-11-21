<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'IPA Clásica',
                'style' => 'IPA',
                'size_ml' => 500,
                'price' => 2500,
                'stock' => 40,
                'active' => true,
                'image_path' => 'https://images.unsplash.com/photo-1527169248293-3e4f1b210d70?q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'name' => 'Stout Nitro',
                'style' => 'Stout',
                'size_ml' => 473,
                'price' => 2800,
                'stock' => 30,
                'active' => true,
                'image_path' => 'https://images.unsplash.com/photo-1508057198894-247b23fe5ade?q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'name' => 'Honey',
                'style' => 'Honey',
                'size_ml' => 1000,
                'price' => 4200,
                'stock' => 20,
                'active' => true,
                'image_path' => 'https://images.unsplash.com/photo-1518176258769-f227c798150e?q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'name' => 'Lager',
                'style' => 'Lager',
                'size_ml' => 330,
                'price' => 1800,
                'stock' => 80,
                'active' => true,
                'image_path' => 'https://images.unsplash.com/photo-1604908554027-0c75c4339d31?q=80&w=1200&auto=format&fit=crop'
            ],
        ];

        foreach ($items as $i) {
            Product::create($i);
        }
    }
}
