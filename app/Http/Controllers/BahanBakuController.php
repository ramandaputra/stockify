<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\PengajuanPerubahan;
use App\Models\Resep;
use App\Models\StokLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BahanBakuController extends Controller
{
    private function authorizeHeadbar()
    {
        if (!in_array(Auth::user()?->role, ['Owner', 'Headbar'], true)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akses ditolak. Hanya akun Owner atau Headbar yang dapat mengelola bahan baku.',
            ], 403);
        }
        return null;
    }

    private function isHeadbarOnly(): bool
    {
        return Auth::user()?->role === 'Headbar';
    }

    public function store(Request $request)
    {
        if ($denied = $this->authorizeHeadbar()) {
            return $denied;
        }

        $validated = $request->validate([
            'nama_bahan' => 'required|string|max:100',
            'stok_sekarang' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:30',
        ]);

        if ($this->isHeadbarOnly()) {
            $pengajuan = PengajuanPerubahan::create([
                'pengaju_id' => Auth::id(),
                'modul' => 'bahan_baku',
                'aksi' => 'tambah',
                'target_nama' => $validated['nama_bahan'],
                'ringkasan' => "Tambah bahan baku {$validated['nama_bahan']} ({$validated['stok_sekarang']} {$validated['satuan']})",
                'payload' => $validated,
            ]);

            return response()->json([
                'status' => 'success',
                'pending_approval' => true,
                'message' => "Pengajuan tambah bahan baku \"{$validated['nama_bahan']}\" telah dikirim dan menunggu persetujuan Owner.",
                'data' => $pengajuan,
            ], 202);
        }

        $bahan = BahanBaku::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Bahan baku berhasil ditambahkan.',
            'data' => $bahan,
        ], 201);
    }

    public function update(Request $request, BahanBaku $bahanBaku)
    {
        if ($denied = $this->authorizeHeadbar()) {
            return $denied;
        }

        $validated = $request->validate([
            'nama_bahan' => 'required|string|max:100',
            'stok_sekarang' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:30',
        ]);

        if ($this->isHeadbarOnly()) {
            $pengajuan = PengajuanPerubahan::create([
                'pengaju_id' => Auth::id(),
                'modul' => 'bahan_baku',
                'aksi' => 'ubah',
                'target_id' => $bahanBaku->id,
                'target_nama' => $bahanBaku->nama_bahan,
                'ringkasan' => "Ubah {$bahanBaku->nama_bahan} menjadi {$validated['nama_bahan']} ({$validated['stok_sekarang']} {$validated['satuan']})",
                'payload' => $validated,
            ]);

            return response()->json([
                'status' => 'success',
                'pending_approval' => true,
                'message' => "Pengajuan perubahan \"{$bahanBaku->nama_bahan}\" telah dikirim dan menunggu persetujuan Owner.",
                'data' => $pengajuan,
            ], 202);
        }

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
                'keterangan' => 'Penyesuaian stok oleh ' . (Auth::user()->name ?? 'Owner'),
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
        if ($denied = $this->authorizeHeadbar()) {
            return $denied;
        }

        $validated = $request->validate([
            'jumlah_tambah' => 'required|numeric|min:0.01',
            'catatan' => 'nullable|string|max:200',
        ]);

        if ($this->isHeadbarOnly()) {
            $tambah = (float) $validated['jumlah_tambah'];
            $pengajuan = PengajuanPerubahan::create([
                'pengaju_id' => Auth::id(),
                'modul' => 'bahan_baku',
                'aksi' => 'restock',
                'target_id' => $bahanBaku->id,
                'target_nama' => $bahanBaku->nama_bahan,
                'ringkasan' => "Restock {$bahanBaku->nama_bahan} (+{$tambah} {$bahanBaku->satuan})" . (!empty($validated['catatan']) ? " - {$validated['catatan']}" : ''),
                'payload' => $validated,
            ]);

            return response()->json([
                'status' => 'success',
                'pending_approval' => true,
                'message' => "Pengajuan restock {$bahanBaku->nama_bahan} (+{$tambah} {$bahanBaku->satuan}) telah dikirim dan menunggu persetujuan Owner.",
                'data' => $pengajuan,
            ], 202);
        }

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
            'keterangan' => $validated['catatan'] ?: ('Restock oleh ' . (Auth::user()->name ?? 'Owner')),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => "Restock {$bahanBaku->nama_bahan} (+{$tambah} {$bahanBaku->satuan}) berhasil dicatat.",
            'data' => $bahanBaku,
        ], 200);
    }

    public function destroy(BahanBaku $bahanBaku)
    {
        if ($denied = $this->authorizeHeadbar()) {
            return $denied;
        }

        if (Resep::where('bahan_baku_id', $bahanBaku->id)->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Bahan baku masih digunakan di resep menu. Hapus dari resep terlebih dahulu.',
            ], 400);
        }

        if ($this->isHeadbarOnly()) {
            $pengajuan = PengajuanPerubahan::create([
                'pengaju_id' => Auth::id(),
                'modul' => 'bahan_baku',
                'aksi' => 'hapus',
                'target_id' => $bahanBaku->id,
                'target_nama' => $bahanBaku->nama_bahan,
                'ringkasan' => "Hapus bahan baku {$bahanBaku->nama_bahan} (sisa {$bahanBaku->stok_sekarang} {$bahanBaku->satuan})",
                'payload' => [
                    'nama_bahan' => $bahanBaku->nama_bahan,
                    'satuan' => $bahanBaku->satuan,
                ],
            ]);

            return response()->json([
                'status' => 'success',
                'pending_approval' => true,
                'message' => "Pengajuan hapus bahan baku \"{$bahanBaku->nama_bahan}\" telah dikirim dan menunggu persetujuan Owner.",
                'data' => $pengajuan,
            ], 202);
        }

        $bahanBaku->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Bahan baku berhasil dihapus.',
        ], 200);
    }
}
