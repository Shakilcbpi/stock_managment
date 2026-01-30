<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;


class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('products')->insert([
            [
                'name' => "OPPO",
                'sku' => 'OPPO' . "1231",
                'purchase_price' => 1290,
                'sale_price' => 1490,
                'stock_qty' => 12,
                'status' => 'active',
            ],
            [
                'name' => "VIVO",
                'sku' => 'VIVO' . "1233",
                'purchase_price' => 1290,
                'sale_price' => 1590,
                'stock_qty' => 16,
                'status' => 'active',
            ]
        ]);
    }
}
