<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Resep;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ResepController extends Controller
{
    private function authorizeOwner()
    {
        if (Auth::user()?->role !== 'Owner') {
            return response()->json([
                'status' => 'error',
                'message' => 'Akses ditolak. Hanya akun Owner yang dapat mengelola resep dan menu.',
            ], 403);
        }
        return null;
    }

    private function normalizeBahanBaku(Request $request): void
    {
        if (is_string($request->input('bahan_baku'))) {
            $decoded = json_decode($request->input('bahan_baku'), true);
            if (is_array($decoded)) {
                $request->merge(['bahan_baku' => $decoded]);
            }
        }
    }

    private function resolveGambar(Request $request, ?string $currentGambar = null): ?string
    {
        if ($request->hasFile('gambar_file')) {
            $file = $request->file('gambar_file');
            $dir = public_path('images/menus');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = 'menu_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $file->move($dir, $filename);
            return '/images/menus/' . $filename;
        }

        if ($request->filled('gambar')) {
            return trim((string) $request->input('gambar'));
        }

        return $currentGambar;
    }

    public function simpanResep(Request $request)
    {
        if ($denied = $this->authorizeOwner()) {
            return $denied;
        }

        $this->normalizeBahanBaku($request);

        $request->validate([
            'nama_menu' => 'required|string|max:100',
            'kategori' => 'nullable|string|max:50',
            'ukuran' => 'nullable|in:R,L',
            'harga_jual' => 'required|integer|min:0',
            'gambar' => 'nullable|string|max:500',
            'gambar_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'cara_membuat' => 'nullable|string|max:2000',
            'bahan_baku' => 'required|array|min:1',
            'bahan_baku.*.id' => 'required|exists:bahan_bakus,id',
            'bahan_baku.*.jumlah' => 'required|numeric|min:0.01',
        ]);

        DB::beginTransaction();

        try {
            $gambarPath = $this->resolveGambar($request, null);

            $menu = Menu::create([
                'nama_menu' => $request->nama_menu,
                'kategori' => $request->kategori ?: 'Coffee',
                'ukuran' => $request->ukuran ?: null,
                'harga_jual' => $request->harga_jual,
                'gambar' => $gambarPath,
                'cara_membuat' => $request->cara_membuat ?: null,
            ]);

            foreach ($request->bahan_baku as $bahan) {
                Resep::create([
                    'menu_id' => $menu->id,
                    'bahan_baku_id' => $bahan['id'],
                    'jumlah_dibutuhkan' => $bahan['jumlah'],
                ]);
            }

            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'Menu dan racikan resep berhasil disimpan.',
                'data' => $menu->load('reseps.bahanBaku'),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan resep: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function updateResep(Request $request, Menu $menu)
    {
        if ($denied = $this->authorizeOwner()) {
            return $denied;
        }

        $this->normalizeBahanBaku($request);

        $request->validate([
            'nama_menu' => 'required|string|max:100',
            'kategori' => 'nullable|string|max:50',
            'ukuran' => 'nullable|in:R,L',
            'harga_jual' => 'required|integer|min:0',
            'gambar' => 'nullable|string|max:500',
            'gambar_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'cara_membuat' => 'nullable|string|max:2000',
            'bahan_baku' => 'nullable|array',
            'bahan_baku.*.id' => 'required_with:bahan_baku|exists:bahan_bakus,id',
            'bahan_baku.*.jumlah' => 'required_with:bahan_baku|numeric|min:0.01',
        ]);

        DB::beginTransaction();

        try {
            $gambarPath = $this->resolveGambar($request, $menu->gambar);

            $menu->update([
                'nama_menu' => $request->nama_menu,
                'kategori' => $request->kategori ?: 'Coffee',
                'ukuran' => $request->ukuran ?: null,
                'harga_jual' => $request->harga_jual,
                'gambar' => $gambarPath,
                'cara_membuat' => $request->cara_membuat,
            ]);

            if (is_array($request->bahan_baku) && count($request->bahan_baku) > 0) {
                $menu->reseps()->delete();
                foreach ($request->bahan_baku as $bahan) {
                    Resep::create([
                        'menu_id' => $menu->id,
                        'bahan_baku_id' => $bahan['id'],
                        'jumlah_dibutuhkan' => $bahan['jumlah'],
                    ]);
                }
            }

            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'Menu berhasil diperbarui.',
                'data' => $menu->load('reseps.bahanBaku'),
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memperbarui menu: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function hapusResep(Menu $menu)
    {
        if ($denied = $this->authorizeOwner()) {
            return $denied;
        }

        if ($menu->details()->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Menu sudah tercatat pada riwayat transaksi sehingga tidak dapat dihapus.',
            ], 400);
        }

        DB::beginTransaction();
        try {
            $menu->reseps()->delete();
            $menu->delete();
            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Menu dan resep berhasil dihapus.',
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus menu: ' . $e->getMessage(),
            ], 500);
        }
    }
}
