<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\Resep;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Default MUR Coffee (Semua PIN default: 112233)
        User::updateOrCreate(
            ['role' => 'Owner'],
            ['name' => 'Owner MUR Coffee', 'pin' => '112233']
        );
        User::updateOrCreate(
            ['role' => 'Manager'],
            ['name' => 'Manager MUR Coffee', 'pin' => '112233']
        );
        User::updateOrCreate(
            ['role' => 'Shift Pagi'],
            ['name' => 'Shift Pagi (08.00 - 16.00 WIB)', 'pin' => '112233']
        );
        User::updateOrCreate(
            ['role' => 'Shift Malam'],
            ['name' => 'Shift Malam (16.00 - 23.00 WIB)', 'pin' => '112233']
        );

        // 2. Data Bahan Baku Awal
        $freshmilk = BahanBaku::firstOrCreate(['nama_bahan' => 'Freshmilk'], ['stok_sekarang' => 1000.00, 'satuan' => 'gram']);
        $skm       = BahanBaku::firstOrCreate(['nama_bahan' => 'SKM'], ['stok_sekarang' => 1000.00, 'satuan' => 'gram']);
        $beans     = BahanBaku::firstOrCreate(['nama_bahan' => 'Beans'], ['stok_sekarang' => 1000.00, 'satuan' => 'gram']);
        $esBatu    = BahanBaku::firstOrCreate(['nama_bahan' => 'Es Batu'], ['stok_sekarang' => 1000.00, 'satuan' => 'gram']);
        $krimer    = BahanBaku::firstOrCreate(['nama_bahan' => 'Krimer'], ['stok_sekarang' => 1000.00, 'satuan' => 'gram']);
        $cup       = BahanBaku::firstOrCreate(['nama_bahan' => 'Cup'], ['stok_sekarang' => 100.00, 'satuan' => 'pcs']);

        // 3. Seed Daftar Menu & Resep Resmi MUR Coffee
        $this->call([
            MenuSeeder::class,
            ResepSeeder::class,
        ]);
    }
}
