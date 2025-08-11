<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('product_categories')->insertOrIgnore([
            ['name' => 'Elektronik'],
            ['name' => 'Pakaian'],
            ['name' => 'Makanan'],
            ['name' => 'Buku'],
            ['name' => 'Peralatan Rumah Tangga'],
            ['name' => 'Olahraga'],
            ['name' => 'Kecantikan'],
            ['name' => 'Mainan'],
            ['name' => 'Perlengkapan Bayi'],
            ['name' => 'Aksesoris'],
    
        ]);
    }
}
