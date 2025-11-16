<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Keyboard Mechanical',
            'code' => 'KBM001',
            'barcode' => '123456789012',
            'description' => 'Keyboard gaming mekanik',
            'stock' => 8,
            'price' => 750000,
        ]);
        Product::create([
            'name' => 'Printer Laser',
            'code' => 'PRL002',
            'barcode' => '123456789013',
            'description' => 'Printer laser hitam putih',
            'stock' => 5,
            'price' => 2200000,
        ]);
        Product::create([
            'name' => 'Mouse Wireless',
            'code' => 'MSW003',
            'barcode' => '123456789014',
            'description' => 'Mouse wireless office',
            'stock' => 25,
            'price' => 150000,
        ]);
        Product::create([
            'name' => 'Monitor LED',
            'code' => 'MON004',
            'barcode' => '123456789015',
            'description' => 'Monitor LED 24 inch',
            'stock' => 12,
            'price' => 1850000,
        ]);
        Product::create([
            'name' => 'Scanner',
            'code' => 'SCN005',
            'barcode' => '123456789016',
            'description' => 'Scanner dokumen',
            'stock' => 3,
            'price' => 950000,
        ]);
    }
}
