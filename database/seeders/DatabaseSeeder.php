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
        // 1. Input Data Karyawan Contoh (Owner & Staff)
        User::create(['name' => 'Budi (Owner)', 'pin' => '1111', 'role' => 'Owner']);
        User::create(['name' => 'Siti (Kasir Pagi)', 'pin' => '2222', 'role' => 'Shift Pagi']);
        User::create(['name' => 'Andi (Kasir Malam)', 'pin' => '3333', 'role' => 'Shift Malam']);

        // 2. Input Data Bahan Baku Awal (Sesuai Request Anda, masing-masing 1000g)
        $freshmilk = BahanBaku::create(['nama_bahan' => 'Freshmilk', 'stok_sekarang' => 1000.00, 'satuan' => 'gram']);
        $skm       = BahanBaku::create(['nama_bahan' => 'SKM', 'stok_sekarang' => 1000.00, 'satuan' => 'gram']);
        $beans     = BahanBaku::create(['nama_bahan' => 'Beans', 'stok_sekarang' => 1000.00, 'satuan' => 'gram']);
        $esBatu    = BahanBaku::create(['nama_bahan' => 'Es Batu', 'stok_sekarang' => 1000.00, 'satuan' => 'gram']);
        $krimer    = BahanBaku::create(['nama_bahan' => 'Krimer', 'stok_sekarang' => 1000.00, 'satuan' => 'gram']);
        $cup       = BahanBaku::create(['nama_bahan' => 'Cup', 'stok_sekarang' => 100.00, 'satuan' => 'pcs']);

        // 3. Input 1 Menu Contoh: "Es Kopi Susu Mantap"
        $menu = Menu::create(['nama_menu' => 'Es Kopi Susu Mantap', 'harga_jual' => 18000]);

        // 4. Input Resep untuk Menu tersebut (Otomatis memotong bahan saat terjual)
        Resep::create(['menu_id' => $menu->id, 'bahan_baku_id' => $skm->id, 'jumlah_dibutuhkan' => 32.00]);
        Resep::create(['menu_id' => $menu->id, 'bahan_baku_id' => $krimer->id, 'jumlah_dibutuhkan' => 40.00]); // Krimer Bubuk 40g
        Resep::create(['menu_id' => $menu->id, 'bahan_baku_id' => $freshmilk->id, 'jumlah_dibutuhkan' => 100.00]);
        Resep::create(['menu_id' => $menu->id, 'bahan_baku_id' => $esBatu->id, 'jumlah_dibutuhkan' => 120.00]);
        Resep::create(['menu_id' => $menu->id, 'bahan_baku_id' => $cup->id, 'jumlah_dibutuhkan' => 1.00]);
    }
}
