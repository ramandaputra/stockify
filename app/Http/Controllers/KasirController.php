<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Menu;
use App\Models\BahanBaku;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class KasirController extends Controller
{
    /**
     * Menyelesaikan Transaksi Jualan & Memotong Stok Bahan Baku
     */
    public function checkout(Request $request)
    {
        // 1. Validasi Input dari Halaman Kasir
        $request->validate([
            'metode_pembayaran' => 'required|in:Tunai,Debit,Transfer,Gofood,Grab,Shopee Food',
            'items' => 'required|array', // Berisi daftar menu_id dan qty yang dibeli
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.qty' => 'required|integer|min:1',
            'total_bayar' => 'required|integer'
        ]);

        // Simulasikan ID Kasir yang sedang login (sementara hardcode jika belum setup Auth)
        $kasirId = Auth::id() ?? 2; // Default ke Siti (Kasir Pagi) dari seeder jika belum login

        // 2. Gunakan DB Transaction agar jika stok gagal dipotong, transaksi dibatalkan otomatis
        DB::beginTransaction();

        try {
            // A. Simpan Data Transaksi Utama (Nota)
            $transaksi = Transaksi::create([
                'kasir_id' => $kasirId,
                'metode_pembayaran' => $request->metode_pembayaran,
                'total_bayar' => $request->total_bayar
            ]);

            // B. Loop setiap item menu yang dibeli
            foreach ($request->items as $item) {
                
                // Simpan ke Detail Transaksi
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'menu_id' => $item['menu_id'],
                    'qty' => $item['qty']
                ]);

                // C. LOGIKA POTONG STOK: Cari resep dari menu ini
                $menu = Menu::with('reseps.bahanBaku')->find($item['menu_id']);
                
                foreach ($menu->reseps as $resep) {
                    $bahan = $resep->bahanBaku;
                    
                    // Hitung total bahan baku yang harus dikurangi
                    // Rumus: Jumlah Beli (Qty) x Kebutuhan Per Cup
                    $totalDibutuhkan = $item['qty'] * $resep->jumlah_dibutuhkan;

                    // Validasi: Cek apakah stok di gudang mencukupi
                    if ($bahan->stok_sekarang < $totalDibutuhkan) {
                        // Jika kurang, batalkan transaksi dan lempar error ke frontend
                        throw new \Exception("Stok bahan '{$bahan->nama_bahan}' tidak cukup! Sisa stok: {$bahan->stok_sekarang}{$bahan->satuan}");
                    }

                    // Kurangi stok bahan baku secara presisi
                    $bahan->decrement('stok_sekarang', $totalDibutuhkan);
                }
            }

            // Jika semua lancar, kunci data ke Database
            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Transaksi berhasil, stok otomatis diperbarui!',
                'transaksi_id' => $transaksi->id
            ], 200);

        } catch (\Exception $e) {
            // Jika ada error di tengah jalan (misal stok habis), batalkan semua perubahan database
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
