<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Menu;
use App\Models\BukaKasir;
use App\Models\TutupKasir;
use App\Models\StokLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class KasirController extends Controller
{
    public static function resolveActiveShift(): string
    {
        $role = Auth::user()?->role;
        if ($role === 'Shift Pagi' || $role === 'Shift Malam') {
            return $role;
        }
        return Carbon::now()->hour < 16 ? 'Shift Pagi' : 'Shift Malam';
    }

    /**
     * Membuka Kasir dengan input Jumlah Kas Awal
     */
    public function bukaKasir(Request $request)
    {
        if (Auth::user()?->role === 'Owner') {
            return response()->json([
                'status' => 'error',
                'message' => 'Akun Owner tidak menggunakan fitur kasir.',
            ], 403);
        }

        $request->validate([
            'kas_awal' => 'required|integer|min:0',
            'shift' => 'nullable|in:Shift Pagi,Shift Malam',
            'catatan' => 'nullable|string|max:500',
        ]);

        $shift = $request->shift ?: self::resolveActiveShift();
        $tanggal = Carbon::today()->toDateString();

        $sudahTutup = TutupKasir::whereDate('tanggal', $tanggal)
            ->where('shift', $shift)
            ->exists();

        if ($sudahTutup) {
            return response()->json([
                'status' => 'error',
                'message' => "{$shift} hari ini sudah ditutup.",
            ], 400);
        }

        $sudahBuka = BukaKasir::whereDate('tanggal', $tanggal)
            ->where('shift', $shift)
            ->first();

        if ($sudahBuka) {
            return response()->json([
                'status' => 'error',
                'message' => "Kasir {$shift} hari ini sudah dibuka sebelumnya.",
            ], 400);
        }

        $buka = BukaKasir::create([
            'user_id' => Auth::id() ?? 2,
            'tanggal' => $tanggal,
            'shift' => $shift,
            'kas_awal' => (int) $request->kas_awal,
            'catatan' => $request->catatan,
            'waktu_buka' => Carbon::now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => "Kasir {$shift} berhasil dibuka dengan kas awal Rp " . number_format($buka->kas_awal, 0, ',', '.') . '.',
            'data' => $buka,
        ], 201);
    }

    /**
     * Menyelesaikan Transaksi Jualan & Memotong Stok Bahan Baku
     */
    public function checkout(Request $request)
    {
        if (Auth::user()?->role === 'Owner') {
            return response()->json([
                'status' => 'error',
                'message' => 'Akun Owner tidak menggunakan fitur kasir.',
            ], 403);
        }

        $request->validate([
            'tipe_pesanan' => 'nullable|in:Dine In,Take Away',
            'metode_pembayaran' => 'required|in:Tunai,Debit,Transfer,Gofood,Grab,Shopee Food',
            'items' => 'required|array',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.qty' => 'required|integer|min:1',
            'total_bayar' => 'required|integer',
        ]);

        $tipePesanan = $request->input('tipe_pesanan')
            ?: (in_array($request->metode_pembayaran, ['Gofood', 'Grab', 'Shopee Food'], true) ? 'Take Away' : 'Dine In');

        $kasirId = Auth::id() ?? 2;
        $shift = self::resolveActiveShift();

        // Wajib buka kasir (input kas awal) terlebih dahulu sebelum transaksi
        $sudahBuka = BukaKasir::whereDate('tanggal', Carbon::today())
            ->where('shift', $shift)
            ->exists();

        if (!$sudahBuka) {
            return response()->json([
                'status' => 'error',
                'message' => "Kasir {$shift} belum dibuka. Masukkan jumlah kas awal terlebih dahulu.",
            ], 400);
        }

        // Cegah transaksi jika shift hari ini sudah ditutup
        $sudahTutup = TutupKasir::whereDate('tanggal', Carbon::today())
            ->where('shift', $shift)
            ->exists();

        if ($sudahTutup) {
            return response()->json([
                'status' => 'error',
                'message' => "{$shift} hari ini sudah ditutup (Tutup Kasir). Tidak dapat mencatat transaksi baru pada shift ini.",
            ], 400);
        }

        DB::beginTransaction();

        try {
            $transaksi = Transaksi::create([
                'kasir_id' => $kasirId,
                'shift' => $shift,
                'tipe_pesanan' => $tipePesanan,
                'metode_pembayaran' => $request->metode_pembayaran,
                'total_bayar' => $request->total_bayar,
            ]);

            foreach ($request->items as $item) {
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'menu_id' => $item['menu_id'],
                    'qty' => $item['qty'],
                ]);

                $menu = Menu::with('reseps.bahanBaku')->find($item['menu_id']);

                foreach ($menu->reseps as $resep) {
                    $bahan = $resep->bahanBaku;
                    if (!$bahan) {
                        continue;
                    }

                    // Integrasi Dine In vs Take Away:
                    // Dine In memakai gelas kedai sehingga stok cup kemasan (satuan pcs) tidak dipotong.
                    // Take Away memotong stok cup kemasan (Cup Hot / Cup Iced) beserta seluruh bahan baku gram.
                    if ($tipePesanan === 'Dine In' && strtolower((string) $bahan->satuan) === 'pcs') {
                        continue;
                    }

                    $totalDibutuhkan = $item['qty'] * $resep->jumlah_dibutuhkan;

                    if ($bahan->stok_sekarang < $totalDibutuhkan) {
                        throw new \Exception("Stok bahan '{$bahan->nama_bahan}' tidak cukup! Sisa stok: {$bahan->stok_sekarang} {$bahan->satuan}");
                    }

                    $stokSebelum = (float) $bahan->stok_sekarang;
                    $bahan->decrement('stok_sekarang', $totalDibutuhkan);
                    $stokSesudah = max(0, $stokSebelum - (float) $totalDibutuhkan);

                    $invCode = '#INV-' . str_pad($transaksi->id, 5, '0', STR_PAD_LEFT);
                    StokLog::create([
                        'bahan_baku_id' => $bahan->id,
                        'transaksi_id' => $transaksi->id,
                        'user_id' => $kasirId,
                        'tipe' => 'keluar',
                        'jumlah' => $totalDibutuhkan,
                        'stok_sebelum' => $stokSebelum,
                        'stok_sesudah' => $stokSesudah,
                        'keterangan' => "Penjualan {$menu->nama_menu} ({$item['qty']}x, {$tipePesanan}) {$invCode}",
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => "Transaksi {$shift} berhasil, stok otomatis diperbarui!",
                'transaksi_id' => $transaksi->id,
                'shift' => $shift,
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Memproses Tutup Kasir untuk Shift Pagi atau Shift Malam (Wajib Verifikasi PIN 6 Digit)
     */
    public function tutupKasir(Request $request)
    {
        $request->merge([
            'pin' => trim((string) $request->pin),
        ]);

        $request->validate([
            'shift' => 'required|in:Shift Pagi,Shift Malam',
            'tanggal' => 'nullable|date',
            'uang_fisik' => 'required|integer|min:0',
            'catatan' => 'nullable|string|max:500',
            'pin' => 'required|string|size:6',
        ]);

        $user = Auth::user() ?? User::where('role', $request->shift)->first() ?? User::first();

        // Kasir Shift Pagi / Shift Malam hanya boleh menutup shift miliknya sendiri (Owner & Headbar bebas semua shift)
        if ($user && in_array($user->role, ['Shift Pagi', 'Shift Malam'], true) && $user->role !== $request->shift) {
            return response()->json([
                'status' => 'error',
                'message' => "Akun {$user->role} hanya dapat menutup kasir untuk {$user->role}.",
            ], 403);
        }

        $inputPin = $request->pin;
        $pinValid = $user && (
            $user->pin === $inputPin ||
            (str_starts_with((string) $user->pin, '$2y$') && Hash::check($inputPin, $user->pin))
        );

        if (!$pinValid) {
            return response()->json([
                'status' => 'error',
                'message' => 'PIN tidak sesuai. Tutup kasir dibatalkan.',
            ], 401);
        }

        $isHeadbarOrOwner = $user && in_array($user->role, ['Owner', 'Headbar'], true);
        $tanggal = ($isHeadbarOrOwner && $request->tanggal)
            ? Carbon::parse($request->tanggal)->toDateString()
            : Carbon::today()->toDateString();
        $shift = $request->shift;

        $exists = TutupKasir::whereDate('tanggal', $tanggal)
            ->where('shift', $shift)
            ->exists();

        if ($exists) {
            return response()->json([
                'status' => 'error',
                'message' => "Tutup kasir untuk {$shift} tanggal {$tanggal} sudah pernah dilakukan.",
            ], 400);
        }

        $transaksis = Transaksi::aktif()
            ->whereDate('created_at', $tanggal)
            ->where('shift', $shift)
            ->get();

        $jumlahTransaksi = $transaksis->count();
        $bukaRecord = BukaKasir::whereDate('tanggal', $tanggal)->where('shift', $shift)->first();
        $kasAwal = (int) ($bukaRecord->kas_awal ?? 0);
        $totalTunai = (int) $transaksis->where('metode_pembayaran', 'Tunai')->sum('total_bayar');
        $totalNonTunai = (int) $transaksis->where('metode_pembayaran', '!=', 'Tunai')->sum('total_bayar');
        $totalSistem = $totalTunai + $totalNonTunai;
        $uangFisik = (int) $request->uang_fisik;
        $selisih = $uangFisik - ($kasAwal + $totalTunai);

        $tutup = TutupKasir::create([
            'user_id' => Auth::id() ?? 1,
            'tanggal' => $tanggal,
            'shift' => $shift,
            'jumlah_transaksi' => $jumlahTransaksi,
            'kas_awal' => $kasAwal,
            'total_tunai' => $totalTunai,
            'total_non_tunai' => $totalNonTunai,
            'total_sistem' => $totalSistem,
            'uang_fisik' => $uangFisik,
            'selisih' => $selisih,
            'catatan' => $request->catatan,
            'waktu_tutup' => Carbon::now(),
        ]);

        // Siapkan payload struk Tutup Kasir lengkap agar bisa langsung dicetak sebelum logout
        $metodeList = ['Tunai', 'Debit', 'Transfer', 'Gofood', 'Grab', 'Shopee Food'];
        $rekapMetode = collect($metodeList)->map(function ($m) use ($transaksis) {
            $f = $transaksis->where('metode_pembayaran', $m);
            return ['metode' => $m, 'jumlah' => $f->count(), 'total' => (int) $f->sum('total_bayar')];
        })->values();

        $menuTerjual = DetailTransaksi::with('menu')
            ->whereHas('transaksi', fn($q) => $q->aktif()->whereDate('created_at', $tanggal))
            ->get()
            ->groupBy('menu_id')
            ->map(function ($rows) {
                $menu = $rows->first()->menu;
                $qty = (int) $rows->sum('qty');
                return [
                    'nama_menu' => $menu->nama_menu ?? 'Menu Terhapus',
                    'qty' => $qty,
                    'subtotal' => $qty * (int) ($menu->harga_jual ?? 0),
                ];
            })
            ->sortByDesc('qty')
            ->values();

        $petugasNama = Auth::user()->name ?? ($user->name ?? 'Kasir Satu.rasi');

        // Otomatis logout setelah Tutup Kasir berhasil
        Auth::logout();
        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return response()->json([
            'status' => 'success',
            'message' => "Tutup kasir {$shift} berhasil dicatat.",
            'data' => $tutup,
            'receipt' => [
                'type' => 'tutup',
                'nomor' => '#CLS-' . str_pad($tutup->id, 5, '0', STR_PAD_LEFT),
                'tanggal' => Carbon::parse($tanggal)->format('d M Y'),
                'waktu' => $tutup->waktu_tutup->format('H:i') . ' WIB',
                'shift' => $shift,
                'petugas' => $petugasNama,
                'jumlah_transaksi' => $jumlahTransaksi,
                'kas_awal' => $kasAwal,
                'total_tunai' => $totalTunai,
                'total_non_tunai' => $totalNonTunai,
                'total_sistem' => $totalSistem,
                'ekspektasi_kas' => $kasAwal + $totalTunai,
                'uang_fisik' => $uangFisik,
                'selisih' => $selisih,
                'catatan' => $tutup->catatan,
                'rekap_metode' => $rekapMetode,
                'menu_terjual' => $menuTerjual,
            ],
            'redirect_to' => route('login'),
        ], 201);
    }

    /**
     * Membatalkan transaksi (Khusus Headbar & Owner) dan mengembalikan stok bahan baku
     */
    public function batalkanTransaksi(Request $request, Transaksi $transaksi)
    {
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['Owner', 'Headbar'], true)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Hanya akun Headbar atau Owner yang dapat membatalkan transaksi.',
            ], 403);
        }

        if ($transaksi->isDibatalkan()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaksi ini sudah dibatalkan sebelumnya.',
            ], 400);
        }

        $txTanggal = $transaksi->created_at->toDateString();
        $txShift = $transaksi->shift ?? 'Shift Pagi';
        $sudahTutup = TutupKasir::whereDate('tanggal', $txTanggal)
            ->where('shift', $txShift)
            ->exists();

        if ($sudahTutup) {
            return response()->json([
                'status' => 'error',
                'message' => "Transaksi tidak dapat dibatalkan karena {$txShift} tanggal " . Carbon::parse($txTanggal)->format('d M Y') . " sudah ditutup.",
            ], 400);
        }

        $request->validate([
            'alasan_batal' => 'nullable|string|max:255',
        ]);

        $alasan = trim((string) $request->input('alasan_batal')) ?: 'Salah input kasir';
        $invCode = '#INV-' . str_pad($transaksi->id, 5, '0', STR_PAD_LEFT);

        DB::beginTransaction();
        try {
            $transaksi->update([
                'status' => 'dibatalkan',
                'alasan_batal' => $alasan,
                'dibatalkan_oleh' => $user->id,
                'dibatalkan_pada' => Carbon::now(),
            ]);

            $keluarLogs = StokLog::with('bahanBaku')
                ->where('transaksi_id', $transaksi->id)
                ->where('tipe', 'keluar')
                ->get();

            if ($keluarLogs->isNotEmpty()) {
                foreach ($keluarLogs as $log) {
                    $bahan = $log->bahanBaku;
                    if (!$bahan) continue;

                    $stokSebelum = (float) $bahan->stok_sekarang;
                    $bahan->increment('stok_sekarang', (float) $log->jumlah);
                    $stokSesudah = $stokSebelum + (float) $log->jumlah;

                    StokLog::create([
                        'bahan_baku_id' => $bahan->id,
                        'transaksi_id' => $transaksi->id,
                        'user_id' => $user->id,
                        'tipe' => 'masuk',
                        'jumlah' => (float) $log->jumlah,
                        'stok_sebelum' => $stokSebelum,
                        'stok_sesudah' => $stokSesudah,
                        'keterangan' => "Batal transaksi {$invCode} ({$alasan})",
                    ]);
                }
            } else {
                $transaksi->load('details.menu.reseps.bahanBaku');
                foreach ($transaksi->details as $dt) {
                    if (!$dt->menu) continue;
                    foreach ($dt->menu->reseps as $resep) {
                        $bahan = $resep->bahanBaku;
                        if (!$bahan) continue;
                        if (($transaksi->tipe_pesanan ?? 'Dine In') === 'Dine In' && strtolower((string) $bahan->satuan) === 'pcs') {
                            continue;
                        }

                        $jumlahKembali = (float) ($dt->qty * $resep->jumlah_dibutuhkan);
                        $stokSebelum = (float) $bahan->stok_sekarang;
                        $bahan->increment('stok_sekarang', $jumlahKembali);
                        $stokSesudah = $stokSebelum + $jumlahKembali;

                        StokLog::create([
                            'bahan_baku_id' => $bahan->id,
                            'transaksi_id' => $transaksi->id,
                            'user_id' => $user->id,
                            'tipe' => 'masuk',
                            'jumlah' => $jumlahKembali,
                            'stok_sebelum' => $stokSebelum,
                            'stok_sesudah' => $stokSesudah,
                            'keterangan' => "Batal transaksi {$invCode} ({$alasan})",
                        ]);
                    }
                }
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => "Transaksi {$invCode} berhasil dibatalkan dan stok bahan baku telah dikembalikan.",
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal membatalkan transaksi: ' . $e->getMessage(),
            ], 500);
        }
    }
}
