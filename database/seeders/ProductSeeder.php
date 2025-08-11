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
                'name' => 'Iphone',
                'description' => 'Smartphone',
                'price' => 11000000,
                'stock' => 10,
                'image' => 'https://th.bing.com/th/id/OIP.5aCqBkKWW9VStgCByzKNQwHaH3?r=0&rs=1&pid=ImgDetMain',
                'product_category_id' => 1        
            ],
            [
                'name' => 'T-Shirt',
                'description' => 'Pakaian',
                'price' => 500000,
                'stock' => 20,
                'image' => 'https://th.bing.com/th/id/OIP.1b2a4f3c5d8e6c7f0b9c4d8f0b9c4d8f?pid=ImgDet&rs=1',
                'product_category_id' => 2
            ],
            [
                'name' => 'Pizza',
                'description' => 'Makanan',
                'price' => 200000,
                'stock' => 30,
                'image' => 'https://th.bing.com/th/id/OIP.3a4f3c5d8e6c7f0b9c4d8f0b9c4d8f?pid=ImgDet&rs=1',
                'product_category_id' => 3
            ],
            [
                'name' => 'Buku Laravel',
                'description' => 'Buku Pemrograman',
                'price' => 150000,
                'stock' => 15,
                'image' => 'https://th.bing.com/th/id/OIP.4a5f3c5d8e6c7f0b9c4d8f0b9c4d8f?pid=ImgDet&rs=1',
                'product_category_id' => 4
            ],
            [
                'name' => 'Vacuum Cleaner',
                'description' => 'Peralatan Rumah Tangga',
                'price' => 800000,
                'stock' => 5,
                'image' => 'https://th.bing.com/th/id/OIP.5a6f3c5d8e6c7f0b9c4d8f0b9c4d8f?pid=ImgDet&rs=1',
                'product_category_id' => 5
            ],
            [
                'name' => 'Sepatu Olahraga',
                'description' => 'Perlengkapan Olahraga',
                'price' => 600000,
                'stock' => 12,
                'image' => 'https://th.bing.com/th/id/OIP.6a7f3c5d8e6c7f0b9c4d8f0b9c4d8f?pid=ImgDet&rs=1',
                'product_category_id' => 6
            ],
            [
                'name' => 'Lipstik',
                'description' => 'Produk Kecantikan',
                'price' => 250000,
                'stock' => 25,
                'image' => 'https://th.bing.com/th/id/OIP.7a8f3c5d8e6c7f0b9c4d8f0b9c4d8f?pid=ImgDet&rs=1',
                'product_category_id' => 7
            ],
            [
                'name' => 'Boneka',
                'description' => 'Mainan Anak-anak',
                'price' => 150000,
                'stock' => 18,
                'image' => 'https://th.bing.com/th/id/OIP.8a9f3c5d8e6c7f0b9c4d8f0b9c4d8f?pid=ImgDet&rs=1',
                'product_category_id' => 8
            ],
            [
                'name' => 'Popok Bayi',
                'description' => 'Perlengkapan Bayi',
                'price' => 100000,
                'stock' => 40,
                'image' => 'https://th.bing.com/th/id/OIP.9aa3c5d8e6c7f0b9c4d8f0b9c4d8f?pid=ImgDet&rs=1',
                'product_category_id' => 9
            ]
        ]);
    }
}
