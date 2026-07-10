<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Resep;
use Illuminate\Support\Facades\DB;

class ResepController extends Controller
{
    public function simpanResep(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:100',
            'harga_jual' => 'required|integer|min:0',
            'bahan_baku' => 'required|array|min:1', // Harus ada minimal 1 bahan baku
            'bahan_baku.*.id' => 'required|exists:bahan_bakus,id',
            'bahan_baku.*.jumlah' => 'required|numeric|min:0.01' // Mendukung desimal (gram)
        ]);

        DB::beginTransaction();

        try {
            // 1. Buat Menu Baru
            $menu = Menu::create([
                'nama_menu' => $request->nama_menu,
                'harga_jual' => $request->harga_jual
            ]);

            // 2. Petakan Bahan Baku ke Menu Tersebut (Simpan Ke Tabel Resep)
            foreach ($request->bahan_baku as $bahan) {
                Resep::create([
                    'menu_id' => $menu->id,
                    'bahan_baku_id' => $bahan['id'],
                    'jumlah_dibutuhkan' => $bahan['jumlah']
                ]);
            }

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Menu dan racikan resep berhasil disimpan!'], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Gagal menyimpan resep: ' . $e->getMessage()], 500);
        }
    }
}
