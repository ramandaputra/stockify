<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Resep;
use App\Models\StokLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BahanBakuController extends Controller
{
    private function authorizeManager()
    {
        if (!in_array(Auth::user()?->role, ['Owner', 'Manager'], true)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akses ditolak. Hanya akun Owner atau Manager yang dapat mengelola bahan baku.',
            ], 403);
        }
        return null;
    }

    public function store(Request $request)
    {
        if ($denied = $this->authorizeManager()) {
            return $denied;
        }

        $validated = $request->validate([
            'nama_bahan' => 'required|string|max:100',
            'stok_sekarang' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:30',
        ]);

        $bahan = BahanBaku::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Bahan baku berhasil ditambahkan.',
            'data' => $bahan,
        ], 201);
    }

    public function update(Request $request, BahanBaku $bahanBaku)
    {
        if ($denied = $this->authorizeManager()) {
            return $denied;
        }

        $validated = $request->validate([
            'nama_bahan' => 'required|string|max:100',
            'stok_sekarang' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:30',
        ]);

        $stokSebelum = (float) $bahanBaku->stok_sekarang;
        $bahanBaku->update($validated);
        $stokSesudah = (float) $bahanBaku->stok_sekarang;

        if ($stokSebelum !== $stokSesudah) {
            StokLog::create([
                'bahan_baku_id' => $bahanBaku->id,
                'user_id' => Auth::id(),
                'tipe' => 'koreksi',
                'jumlah' => abs($stokSesudah - $stokSebelum),
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSesudah,
                'keterangan' => 'Penyesuaian stok oleh ' . (Auth::user()->name ?? 'Manager'),
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data bahan baku berhasil diperbarui.',
            'data' => $bahanBaku,
        ], 200);
    }

    public function restock(Request $request, BahanBaku $bahanBaku)
    {
        if ($denied = $this->authorizeManager()) {
            return $denied;
        }

        $validated = $request->validate([
            'jumlah_tambah' => 'required|numeric|min:0.01',
            'catatan' => 'nullable|string|max:200',
        ]);

        $stokSebelum = (float) $bahanBaku->stok_sekarang;
        $tambah = (float) $validated['jumlah_tambah'];
        $bahanBaku->increment('stok_sekarang', $tambah);
        $bahanBaku->refresh();

        StokLog::create([
            'bahan_baku_id' => $bahanBaku->id,
            'user_id' => Auth::id(),
            'tipe' => 'masuk',
            'jumlah' => $tambah,
            'stok_sebelum' => $stokSebelum,
            'stok_sesudah' => (float) $bahanBaku->stok_sekarang,
            'keterangan' => $validated['catatan'] ?: ('Restock oleh ' . (Auth::user()->name ?? 'Manager')),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => "Restock {$bahanBaku->nama_bahan} (+{$tambah} {$bahanBaku->satuan}) berhasil dicatat.",
            'data' => $bahanBaku,
        ], 200);
    }

    public function destroy(BahanBaku $bahanBaku)
    {
        if ($denied = $this->authorizeManager()) {
            return $denied;
        }

        if (Resep::where('bahan_baku_id', $bahanBaku->id)->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Bahan baku masih digunakan di resep menu. Hapus dari resep terlebih dahulu.',
            ], 400);
        }

        $bahanBaku->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Bahan baku berhasil dihapus.',
        ], 200);
    }
}
