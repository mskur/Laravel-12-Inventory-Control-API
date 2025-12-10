<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['id_category' => 'CAT0001', 'name_category' => 'Elektronik', 'desc_category' => 'Produk elektronik'],
            ['id_category' => 'CAT0002', 'name_category' => 'ATK',        'desc_category' => 'Alat tulis kantor'],
            ['id_category' => 'CAT0003', 'name_category' => 'Makanan',    'desc_category' => 'Produk makanan'],
            ['id_category' => 'CAT0004', 'name_category' => 'Minuman',    'desc_category' => 'Produk minuman'],
            ['id_category' => 'CAT0005', 'name_category' => 'Lainnya',    'desc_category' => 'Kategori lain'],
        ];

        DB::table('categories')->insert($categories);
    }
}
