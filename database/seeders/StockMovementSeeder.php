<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StockMovementSeeder extends Seeder
{
    public function run(): void
    {
        $movements = [];

        for ($i = 1; $i <= 40; $i++) {
            $type = rand(0, 1) ? 'in' : 'out';

            $movements[] = [
                'id_stock_movement' => 'STM' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'id_product'        => 'PRD' . str_pad(rand(1, 20), 4, '0', STR_PAD_LEFT),
                'id_user'           => 'USER0001',
                'type_movement'     => $type,
                'qty_movement'      => rand(1, 20),
                'ref_movement'      => $type === 'in' ? 'Stok awal' : 'Penjualan dummy',
                'date_movement'     => now()->subDays(rand(0, 10))->toDateString(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ];
        }

        DB::table('stock_movements')->insert($movements);
    }
}
