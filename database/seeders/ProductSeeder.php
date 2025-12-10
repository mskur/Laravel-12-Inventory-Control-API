<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [];

        for ($i = 1; $i <= 20; $i++) {
            $products[] = [
                'id_product'    => 'PRD' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'id_user'       => 'USER0001', // pemilik (superadmin)
                'id_category'   => 'CAT000' . rand(1, 5), // random 5 kategori
                'name_product'  => 'Produk ' . $i,
                // boleh dikosongin atau isi kira-kira
                'purchase_price'=> rand(3000, 20000),
                'selling_price' => rand(5000, 50000),
                'stock_product' => rand(10, 100),
                'unit_product'  => 'pcs',
                'photo_product' => null,
                'desc_product'  => 'Deskripsi produk ' . $i,
                'is_active'     => true,
                'created_at'    => now(),
                'updated_at'    => now(),
            ];
        }

        DB::table('products')->insert($products);
    }
}
