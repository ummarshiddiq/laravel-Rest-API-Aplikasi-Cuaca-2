<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Product::firstOrCreate(
            ['sku' => 'PRD-001'],
            [
                'name' => 'Laptop ASUS',
                'description' => 'Laptop untuk kebutuhan perkuliahan.',
                'price' => 7500000,
                'stock' => 10,
            ]
        );

        Product::firstOrCreate(
            ['sku' => 'PRD-002'],
            [
                'name' => 'Mouse Wireless',
                'description' => 'Mouse wireless untuk komputer.',
                'price' => 150000,
                'stock' => 25,
            ]
        );

        Product::firstOrCreate(
            ['sku' => 'PRD-003'],
            [
                'name' => 'Keyboard Mechanical',
                'description' => 'Keyboard untuk kebutuhan komputer.',
                'price' => 450000,
                'stock' => 15,
            ]
        );
    }
}