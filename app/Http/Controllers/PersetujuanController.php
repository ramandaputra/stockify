<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\PengajuanPerubahan;
use App\Models\Resep;
use App\Models\StokLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PersetujuanController extends Controller
{
    public function index()
    {
        $pengajuans = PengajuanPerubahan::with(['pengaju', 'penyetuju'])
            ->orderByRaw("CASE WHEN status = 'menunggu' THEN 0 ELSE 1 END")
            ->latest()
            ->limit(60)
            ->get();

        $pendingCount = $pengajuans->where('status', 'menunggu')->count();

        return view('persetujuan.index', compact('pengajuans', 'pendingCount'));
    }

    public function approve(Request $request, PengajuanPerubahan $pengajuan)
    {
        if (Auth::user()?->role !== 'Owner') {
            return response()->json([
                'status' => 'error',
                'message' => 'Hanya akun Owner yang dapat menyetujui pengajuan.',
            ], 403);
        }

        if ($pengajuan->status !== 'menunggu') {
            return response()->json([
                'status' => 'error',
                'message' => 'Pengajuan ini sudah diproses sebelumnya.',
            ], 400);
        }

        $request->validate([
            'catatan_owner' => 'nullable|string|max:255',
        ]);

        $payload = $pengajuan->payload ?? [];

        DB::beginTransaction();
        try {
            if ($pengajuan->modul === 'bahan_baku') {
                $this->applyBahanBaku($pengajuan, $payload);
            } elseif ($pengajuan->modul === 'menu_resep') {
                $this->applyMenuResep($pengajuan, $payload);
            } else {
                throw new \Exception('Jenis pengajuan tidak dikenali.');
            }

            $pengajuan->update([
                'status' => 'disetujui',
                'penyetuju_id' => Auth::id(),
                'catatan_owner' => trim((string) $request->input('catatan_owner')) ?: null,
                'diproses_pada' => Carbon::now(),
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Pengajuan berhasil disetujui dan perubahan telah diterapkan.',
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menerapkan perubahan: ' . $e->getMessage(),
            ], 400);
        }
    }

    public function reject(Request $request, PengajuanPerubahan $pengajuan)
    {
        if (Auth::user()?->role !== 'Owner') {
            return response()->json([
                'status' => 'error',
                'message' => 'Hanya akun Owner yang dapat menolak pengajuan.',
            ], 403);
        }

        if ($pengajuan->status !== 'menunggu') {
            return response()->json([
                'status' => 'error',
                'message' => 'Pengajuan ini sudah diproses sebelumnya.',
            ], 400);
        }

        $request->validate([
            'catatan_owner' => 'nullable|string|max:255',
        ]);

        $pengajuan->update([
            'status' => 'ditolak',
            'penyetuju_id' => Auth::id(),
            'catatan_owner' => trim((string) $request->input('catatan_owner')) ?: 'Ditolak oleh Owner',
            'diproses_pada' => Carbon::now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Pengajuan telah ditolak.',
        ], 200);
    }

    private function applyBahanBaku(PengajuanPerubahan $pengajuan, array $payload): void
    {
        $aksi = $pengajuan->aksi;

        if ($aksi === 'tambah') {
            BahanBaku::create([
                'nama_bahan' => $payload['nama_bahan'],
                'stok_sekarang' => (float) ($payload['stok_sekarang'] ?? 0),
                'satuan' => $payload['satuan'] ?? 'gram',
            ]);
            return;
        }

        $bahan = BahanBaku::find($pengajuan->target_id);
        if (!$bahan) {
            throw new \Exception('Data bahan baku sudah tidak ditemukan.');
        }

        if ($aksi === 'ubah') {
            $stokSebelum = (float) $bahan->stok_sekarang;
            $bahan->update([
                'nama_bahan' => $payload['nama_bahan'] ?? $bahan->nama_bahan,
                'stok_sekarang' => (float) ($payload['stok_sekarang'] ?? $bahan->stok_sekarang),
                'satuan' => $payload['satuan'] ?? $bahan->satuan,
            ]);
            $stokSesudah = (float) $bahan->stok_sekarang;
            if ($stokSebelum !== $stokSesudah) {
                StokLog::create([
                    'bahan_baku_id' => $bahan->id,
                    'user_id' => Auth::id(),
                    'tipe' => 'koreksi',
                    'jumlah' => abs($stokSesudah - $stokSebelum),
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                    'keterangan' => 'Penyesuaian stok (disetujui Owner dari pengajuan Headbar)',
                ]);
            }
            return;
        }

        if ($aksi === 'restock') {
            $tambah = (float) ($payload['jumlah_tambah'] ?? 0);
            if ($tambah <= 0) {
                throw new \Exception('Jumlah restock tidak valid.');
            }
            $stokSebelum = (float) $bahan->stok_sekarang;
            $bahan->increment('stok_sekarang', $tambah);
            $bahan->refresh();

            StokLog::create([
                'bahan_baku_id' => $bahan->id,
                'user_id' => Auth::id(),
                'tipe' => 'masuk',
                'jumlah' => $tambah,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => (float) $bahan->stok_sekarang,
                'keterangan' => ($payload['catatan'] ?? null) ?: 'Restock Headbar (disetujui Owner)',
            ]);
            return;
        }

        if ($aksi === 'hapus') {
            if (Resep::where('bahan_baku_id', $bahan->id)->exists()) {
                throw new \Exception('Bahan baku masih dipakai di resep menu.');
            }
            $bahan->delete();
        }
    }

    private function applyMenuResep(PengajuanPerubahan $pengajuan, array $payload): void
    {
        $aksi = $pengajuan->aksi;

        if ($aksi === 'tambah') {
            $menu = Menu::create([
                'nama_menu' => $payload['nama_menu'],
                'kategori' => $payload['kategori'] ?: 'Classic',
                'ukuran' => $payload['ukuran'] ?: null,
                'harga_jual' => (int) ($payload['harga_jual'] ?? 0),
                'gambar' => $payload['gambar'] ?? null,
                'cara_membuat' => $payload['cara_membuat'] ?? null,
            ]);

            foreach (($payload['bahan_baku'] ?? []) as $bahan) {
                Resep::create([
                    'menu_id' => $menu->id,
                    'bahan_baku_id' => $bahan['id'],
                    'jumlah_dibutuhkan' => $bahan['jumlah'],
                ]);
            }
            return;
        }

        $menu = Menu::find($pengajuan->target_id);
        if (!$menu) {
            throw new \Exception('Data menu sudah tidak ditemukan.');
        }

        if ($aksi === 'ubah') {
            $menu->update([
                'nama_menu' => $payload['nama_menu'] ?? $menu->nama_menu,
                'kategori' => ($payload['kategori'] ?? null) ?: $menu->kategori,
                'ukuran' => array_key_exists('ukuran', $payload) ? ($payload['ukuran'] ?: null) : $menu->ukuran,
                'harga_jual' => isset($payload['harga_jual']) ? (int) $payload['harga_jual'] : $menu->harga_jual,
                'gambar' => !empty($payload['gambar']) ? $payload['gambar'] : $menu->gambar,
                'cara_membuat' => array_key_exists('cara_membuat', $payload) ? $payload['cara_membuat'] : $menu->cara_membuat,
            ]);

            if (!empty($payload['bahan_baku']) && is_array($payload['bahan_baku'])) {
                $menu->reseps()->delete();
                foreach ($payload['bahan_baku'] as $bahan) {
                    Resep::create([
                        'menu_id' => $menu->id,
                        'bahan_baku_id' => $bahan['id'],
                        'jumlah_dibutuhkan' => $bahan['jumlah'],
                    ]);
                }
            }
            return;
        }

        if ($aksi === 'hapus') {
            $menu->reseps()->delete();
            if ($menu->details()->exists()) {
                $menu->delete();
            } else {
                $menu->forceDelete();
            }
        }
    }
}
