<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\PersetujuanController;

/*
|--------------------------------------------------------------------------
| 1. PUBLIC AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::post('/login-pin', [AuthController::class, 'login'])->name('login.pin');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| 2. PROTECTED APP ROUTES (Semua Role yang Login)
|    Catatan: Role 'Owner' setara Superadmin (lolos semua cek role).
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // A. AKSES KASIR (Headbar, Shift Pagi, Shift Malam — Owner tidak menggunakan fitur kasir)
    Route::get('/kasir', function () {
        if (\Illuminate\Support\Facades\Auth::user()?->role === 'Owner') {
            return redirect()->route('owner.dashboard');
        }

        $menus = \App\Models\Menu::all();
        $activeShift = \App\Http\Controllers\KasirController::resolveActiveShift();
        $today = \Carbon\Carbon::today()->toDateString();

        $shiftTransaksis = \App\Models\Transaksi::aktif()->with('details.menu')
            ->whereDate('created_at', $today)
            ->where('shift', $activeShift)
            ->get();

        $menuTerjualHariIni = \App\Models\DetailTransaksi::with('menu')
            ->whereHas('transaksi', fn($q) => $q->aktif()->whereDate('created_at', $today))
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

        $metodeList = ['Tunai', 'Debit', 'Transfer', 'Gofood', 'Grab', 'Shopee Food'];
        $rekapMetodeShift = collect($metodeList)->map(function ($m) use ($shiftTransaksis) {
            $filtered = $shiftTransaksis->where('metode_pembayaran', $m);
            return [
                'metode' => $m,
                'jumlah' => $filtered->count(),
                'total' => (int) $filtered->sum('total_bayar'),
            ];
        })->values();

        $bukaKasirAktif = \App\Models\BukaKasir::whereDate('tanggal', $today)->where('shift', $activeShift)->first();

        $shiftSummary = [
            'shift' => $activeShift,
            'tanggal' => $today,
            'jumlah' => $shiftTransaksis->count(),
            'kas_awal' => (int) ($bukaKasirAktif->kas_awal ?? 0),
            'buka_kasir' => $bukaKasirAktif,
            'tunai' => (int) $shiftTransaksis->where('metode_pembayaran', 'Tunai')->sum('total_bayar'),
            'non_tunai' => (int) $shiftTransaksis->where('metode_pembayaran', '!=', 'Tunai')->sum('total_bayar'),
            'total' => (int) $shiftTransaksis->sum('total_bayar'),
            'sudah_tutup' => \App\Models\TutupKasir::whereDate('tanggal', $today)->where('shift', $activeShift)->first(),
            'menu_terjual' => $menuTerjualHariIni,
            'rekap_metode' => $rekapMetodeShift,
        ];
        return view('kasir.index', compact('menus', 'shiftSummary'));
    })->name('kasir.index');

    Route::get('/history-pembayaran', function (\Illuminate\Http\Request $request) {
        $role = \Illuminate\Support\Facades\Auth::user()?->role ?? 'Shift Pagi';
        $isHeadbarOrOwner = in_array($role, ['Owner', 'Headbar'], true);
        $today = \Carbon\Carbon::today()->toDateString();

        // Kasir (Shift Pagi / Shift Malam) selalu reset ke hari ini.
        // Owner & Headbar dapat melihat dan menyortir riwayat kasir per tanggal.
        if ($isHeadbarOrOwner && $request->filled('tanggal')) {
            try {
                $tanggal = \Carbon\Carbon::parse($request->query('tanggal'))->toDateString();
            } catch (\Exception $e) {
                $tanggal = $today;
            }
        } else {
            $tanggal = $today;
        }

        $urutan = ($isHeadbarOrOwner && $request->query('urutan') === 'asc') ? 'asc' : 'desc';

        $transaksiPagi = \App\Models\Transaksi::with(['kasir', 'dibatalkanOleh', 'details.menu'])
            ->whereDate('created_at', $tanggal)
            ->where('shift', 'Shift Pagi')
            ->orderBy('created_at', $urutan)
            ->get();

        $transaksiMalam = \App\Models\Transaksi::with(['kasir', 'dibatalkanOleh', 'details.menu'])
            ->whereDate('created_at', $tanggal)
            ->where('shift', 'Shift Malam')
            ->orderBy('created_at', $urutan)
            ->get();

        $bukaPagi = \App\Models\BukaKasir::with('user')
            ->whereDate('tanggal', $tanggal)
            ->where('shift', 'Shift Pagi')
            ->first();

        $bukaMalam = \App\Models\BukaKasir::with('user')
            ->whereDate('tanggal', $tanggal)
            ->where('shift', 'Shift Malam')
            ->first();

        $tutupPagi = \App\Models\TutupKasir::with('user')
            ->whereDate('tanggal', $tanggal)
            ->where('shift', 'Shift Pagi')
            ->first();

        $tutupMalam = \App\Models\TutupKasir::with('user')
            ->whereDate('tanggal', $tanggal)
            ->where('shift', 'Shift Malam')
            ->first();

        if ($isHeadbarOrOwner) {
            $riwayatTutup = \App\Models\TutupKasir::with('user')
                ->orderBy('tanggal', $urutan)
                ->orderBy('waktu_tutup', $urutan)
                ->limit(30)
                ->get();

            $txPerHari = \App\Models\Transaksi::aktif()
                ->selectRaw('DATE(created_at) as tgl, COUNT(*) as jumlah, COALESCE(SUM(total_bayar), 0) as omzet')
                ->groupBy('tgl')
                ->get()
                ->keyBy('tgl');

            $bukaDates = \App\Models\BukaKasir::selectRaw('DATE(tanggal) as tgl')->distinct()->pluck('tgl');
            $tutupDates = \App\Models\TutupKasir::selectRaw('DATE(tanggal) as tgl')->distinct()->pluck('tgl');

            $allDates = collect([$today])
                ->merge($txPerHari->keys())
                ->merge($bukaDates)
                ->merge($tutupDates)
                ->filter()
                ->unique()
                ->values();

            $riwayatHarian = $allDates->map(function ($tgl) use ($txPerHari) {
                $row = $txPerHari->get($tgl);
                return [
                    'tanggal' => $tgl,
                    'jumlah' => (int) ($row->jumlah ?? 0),
                    'omzet' => (int) ($row->omzet ?? 0),
                ];
            });

            $riwayatHarian = ($urutan === 'asc'
                ? $riwayatHarian->sortBy('tanggal')
                : $riwayatHarian->sortByDesc('tanggal')
            )->take(30)->values();
        } else {
            $riwayatTutup = \App\Models\TutupKasir::with('user')
                ->whereDate('tanggal', $today)
                ->latest('waktu_tutup')
                ->get();
            $riwayatHarian = collect();
        }

        $menuTerjualHariIni = \App\Models\DetailTransaksi::with('menu')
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

        $metodeList = ['Tunai', 'Debit', 'Transfer', 'Gofood', 'Grab', 'Shopee Food'];
        $buildRekapMetode = fn ($collection) => collect($metodeList)->map(function ($m) use ($collection) {
            $filtered = $collection->filter(fn($tx) => !$tx->isDibatalkan() && $tx->metode_pembayaran === $m);
            return [
                'metode' => $m,
                'jumlah' => $filtered->count(),
                'total' => (int) $filtered->sum('total_bayar'),
            ];
        })->values();

        $rekapMetodePagi = $buildRekapMetode($transaksiPagi);
        $rekapMetodeMalam = $buildRekapMetode($transaksiMalam);
        $rekapMetodeHarian = $buildRekapMetode($transaksiPagi->concat($transaksiMalam));

        return view('history.index', compact(
            'tanggal',
            'today',
            'urutan',
            'isHeadbarOrOwner',
            'riwayatHarian',
            'transaksiPagi',
            'transaksiMalam',
            'bukaPagi',
            'bukaMalam',
            'tutupPagi',
            'tutupMalam',
            'riwayatTutup',
            'menuTerjualHariIni',
            'rekapMetodePagi',
            'rekapMetodeMalam',
            'rekapMetodeHarian'
        ));
    })->name('history.index');

    Route::get('/invoice/{transaksi}/json', function (\App\Models\Transaksi $transaksi) {
        $transaksi->load(['kasir', 'details.menu']);
        return response()->json([
            'id' => $transaksi->id,
            'nomor' => '#INV-' . str_pad($transaksi->id, 5, '0', STR_PAD_LEFT),
            'tanggal' => $transaksi->created_at->format('d M Y, H:i') . ' WIB',
            'shift' => $transaksi->shift ?? 'Shift Pagi',
            'tipe_pesanan' => $transaksi->tipe_pesanan ?? 'Dine In',
            'kasir' => $transaksi->kasir->name ?? 'Kasir Satu.rasi',
            'metode_pembayaran' => $transaksi->metode_pembayaran,
            'total_bayar' => (int) $transaksi->total_bayar,
            'total_item' => (int) $transaksi->details->sum('qty'),
            'items' => $transaksi->details->map(function ($dt) {
                $harga = (int) ($dt->menu->harga_jual ?? 0);
                $qty = (int) $dt->qty;
                return [
                    'nama_menu' => $dt->menu->nama_menu ?? 'Menu Terhapus',
                    'qty' => $qty,
                    'harga' => $harga,
                    'subtotal' => $harga * $qty,
                ];
            })->values(),
        ]);
    })->name('invoice.json');

    Route::get('/invoice/{transaksi}', function (\App\Models\Transaksi $transaksi) {
        $transaksi->load(['kasir', 'details.menu']);
        return view('invoice.show', compact('transaksi'));
    })->name('invoice.show');

    Route::get('/kasir/buka/{bukaKasir}/json', function (\App\Models\BukaKasir $bukaKasir) {
        $bukaKasir->load('user');
        return response()->json([
            'type' => 'buka',
            'nomor' => '#OPN-' . str_pad($bukaKasir->id, 5, '0', STR_PAD_LEFT),
            'tanggal' => $bukaKasir->tanggal->format('d M Y'),
            'waktu' => $bukaKasir->waktu_buka->format('H:i') . ' WIB',
            'shift' => $bukaKasir->shift,
            'petugas' => $bukaKasir->user->name ?? 'Kasir Satu.rasi',
            'kas_awal' => (int) $bukaKasir->kas_awal,
            'catatan' => $bukaKasir->catatan,
        ]);
    })->name('kasir.buka.json');

    Route::get('/kasir/tutup/{tutupKasir}/json', function (\App\Models\TutupKasir $tutupKasir) {
        $tutupKasir->load('user');
        $tgl = $tutupKasir->tanggal->toDateString();
        $transaksis = \App\Models\Transaksi::aktif()
            ->whereDate('created_at', $tgl)
            ->where('shift', $tutupKasir->shift)
            ->get();

        $metodeList = ['Tunai', 'Debit', 'Transfer', 'Gofood', 'Grab', 'Shopee Food'];
        $rekapMetode = collect($metodeList)->map(function ($m) use ($transaksis) {
            $f = $transaksis->where('metode_pembayaran', $m);
            return ['metode' => $m, 'jumlah' => $f->count(), 'total' => (int) $f->sum('total_bayar')];
        })->values();

        $menuTerjual = \App\Models\DetailTransaksi::with('menu')
            ->whereHas('transaksi', fn($q) => $q->aktif()->whereDate('created_at', $tgl))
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

        return response()->json([
            'type' => 'tutup',
            'nomor' => '#CLS-' . str_pad($tutupKasir->id, 5, '0', STR_PAD_LEFT),
            'tanggal' => $tutupKasir->tanggal->format('d M Y'),
            'waktu' => $tutupKasir->waktu_tutup->format('H:i') . ' WIB',
            'shift' => $tutupKasir->shift,
            'petugas' => $tutupKasir->user->name ?? 'Kasir Satu.rasi',
            'jumlah_transaksi' => (int) $tutupKasir->jumlah_transaksi,
            'kas_awal' => (int) ($tutupKasir->kas_awal ?? 0),
            'total_tunai' => (int) $tutupKasir->total_tunai,
            'total_non_tunai' => (int) $tutupKasir->total_non_tunai,
            'total_sistem' => (int) $tutupKasir->total_sistem,
            'ekspektasi_kas' => (int) ($tutupKasir->kas_awal ?? 0) + (int) $tutupKasir->total_tunai,
            'uang_fisik' => (int) $tutupKasir->uang_fisik,
            'selisih' => (int) $tutupKasir->selisih,
            'catatan' => $tutupKasir->catatan,
            'rekap_metode' => $rekapMetode,
            'menu_terjual' => $menuTerjual,
        ]);
    })->name('kasir.tutup.json');

    Route::post('/kasir/buka', [KasirController::class, 'bukaKasir'])->name('kasir.buka');
    Route::post('/kasir/checkout', [KasirController::class, 'checkout'])->name('kasir.checkout');
    Route::post('/kasir/tutup', [KasirController::class, 'tutupKasir'])->name('kasir.tutup');

    // B. AKSES OWNER (SUPERADMIN) & MANAGER
    Route::middleware(['role:Headbar'])->group(function () {
        Route::get('/owner/dashboard', function () {
            $bahanBakus = \App\Models\BahanBaku::all();
            $totalPendapatan = \App\Models\Transaksi::aktif()->whereDate('created_at', \Carbon\Carbon::today())->sum('total_bayar');
            $totalCup = \App\Models\DetailTransaksi::whereHas('transaksi', function ($query) {
                $query->aktif()->whereDate('created_at', \Carbon\Carbon::today());
            })->sum('qty');

            $bahanMenipisCount = \App\Models\BahanBaku::where('stok_sekarang', '<', 200)->count();
            $bahanKritis = \App\Models\BahanBaku::where('stok_sekarang', '<', 500)->get();

            return view('owner.dashboard', compact(
                'bahanBakus',
                'totalPendapatan',
                'totalCup',
                'bahanMenipisCount',
                'bahanKritis'
            ));
        })->name('owner.dashboard');

        Route::get('/stok', function () {
            $today = \Carbon\Carbon::today();

            // Pemakaian hari ini per bahan baku (dari penjualan POS)
            $pemakaianHariIni = \App\Models\StokLog::whereDate('created_at', $today)
                ->where('tipe', 'keluar')
                ->selectRaw('bahan_baku_id, SUM(jumlah) as total_keluar')
                ->groupBy('bahan_baku_id')
                ->pluck('total_keluar', 'bahan_baku_id');

            // Urutkan bahan baku: Kritis -> Tipis -> Aman, lalu stok terkecil dulu
            $bahanBakus = \App\Models\BahanBaku::all()->sortBy(function ($bb) {
                $isPcs = strtolower($bb->satuan) === 'pcs';
                $priority = $isPcs
                    ? ($bb->stok_sekarang < 30 ? 0 : ($bb->stok_sekarang < 75 ? 1 : 2))
                    : ($bb->stok_sekarang < 200 ? 0 : ($bb->stok_sekarang < 500 ? 1 : 2));
                return [$priority, (float) $bb->stok_sekarang];
            })->values();

            $stokLogs = \App\Models\StokLog::with(['bahanBaku', 'user'])
                ->latest()
                ->limit(40)
                ->get();

            $transaksis = \App\Models\Transaksi::aktif()->with(['kasir', 'details.menu'])->latest()->limit(30)->get();

            return view('stok.index', compact('bahanBakus', 'pemakaianHariIni', 'stokLogs', 'transaksis'));
        })->name('stok.index');

        Route::get('/owner/resep', function () {
            $bahanBakus = \App\Models\BahanBaku::all();
            $menus = \App\Models\Menu::with('reseps.bahanBaku')->get();
            return view('owner.resep', compact('bahanBakus', 'menus'));
        })->name('resep.index');

        // Bahan Baku & Restock (Owner langsung, Headbar menunggu persetujuan Owner)
        Route::post('/stok/bahan', [BahanBakuController::class, 'store'])->name('bahan.store');
        Route::put('/stok/bahan/{bahanBaku}', [BahanBakuController::class, 'update'])->name('bahan.update');
        Route::post('/stok/bahan/{bahanBaku}/restock', [BahanBakuController::class, 'restock'])->name('bahan.restock');
        Route::delete('/stok/bahan/{bahanBaku}', [BahanBakuController::class, 'destroy'])->name('bahan.destroy');

        // Menu & Resep (Owner langsung, Headbar menunggu persetujuan Owner)
        Route::post('/owner/resep/simpan', [ResepController::class, 'simpanResep'])->name('resep.simpan');
        Route::put('/owner/resep/{menu}', [ResepController::class, 'updateResep'])->name('resep.update');
        Route::delete('/owner/resep/{menu}', [ResepController::class, 'hapusResep'])->name('resep.destroy');

        // Daftar Pengajuan & Persetujuan (Owner & Headbar)
        Route::get('/persetujuan', [PersetujuanController::class, 'index'])->name('persetujuan.index');

        // Batalkan Transaksi (Khusus Headbar & Owner)
        Route::post('/transaksi/{transaksi}/batal', [KasirController::class, 'batalkanTransaksi'])->name('transaksi.batal');

        // Nota Harian (Hanya Owner & Headbar, tersedia setelah Tutup Kasir Shift Malam)
        Route::get('/history-pembayaran/nota-harian/{tanggal}/json', function (string $tanggal) {
            try {
                $tgl = \Carbon\Carbon::parse($tanggal)->toDateString();
            } catch (\Exception $e) {
                return response()->json(['status' => 'error', 'message' => 'Format tanggal tidak valid.'], 422);
            }

            $tutupMalam = \App\Models\TutupKasir::with('user')
                ->whereDate('tanggal', $tgl)
                ->where('shift', 'Shift Malam')
                ->first();

            if (!$tutupMalam) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Nota harian baru dapat dicetak setelah Tutup Kasir Shift Malam selesai.',
                ], 400);
            }

            $tutupPagi = \App\Models\TutupKasir::with('user')
                ->whereDate('tanggal', $tgl)
                ->where('shift', 'Shift Pagi')
                ->first();

            $bukaPagi = \App\Models\BukaKasir::whereDate('tanggal', $tgl)->where('shift', 'Shift Pagi')->first();
            $bukaMalam = \App\Models\BukaKasir::whereDate('tanggal', $tgl)->where('shift', 'Shift Malam')->first();

            $transaksis = \App\Models\Transaksi::aktif()->whereDate('created_at', $tgl)->get();
            $txPagi = $transaksis->where('shift', 'Shift Pagi');
            $txMalam = $transaksis->where('shift', 'Shift Malam');

            $metodeList = ['Tunai', 'Debit', 'Transfer', 'Gofood', 'Grab', 'Shopee Food'];
            $rekapMetode = collect($metodeList)->map(function ($m) use ($transaksis) {
                $f = $transaksis->where('metode_pembayaran', $m);
                return [
                    'metode' => $m,
                    'jumlah' => $f->count(),
                    'total' => (int) $f->sum('total_bayar'),
                ];
            })->values();

            $menuTerjual = \App\Models\DetailTransaksi::with('menu')
                ->whereHas('transaksi', fn($q) => $q->aktif()->whereDate('created_at', $tgl))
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

            $pagiTunai = (int) $txPagi->where('metode_pembayaran', 'Tunai')->sum('total_bayar');
            $pagiNonTunai = (int) $txPagi->where('metode_pembayaran', '!=', 'Tunai')->sum('total_bayar');
            $malamTunai = (int) $txMalam->where('metode_pembayaran', 'Tunai')->sum('total_bayar');
            $malamNonTunai = (int) $txMalam->where('metode_pembayaran', '!=', 'Tunai')->sum('total_bayar');

            $kasAwalPagi = (int) ($tutupPagi->kas_awal ?? ($bukaPagi->kas_awal ?? 0));
            $kasAwalMalam = (int) ($tutupMalam->kas_awal ?? ($bukaMalam->kas_awal ?? 0));
            $uangFisikPagi = (int) ($tutupPagi->uang_fisik ?? 0);
            $uangFisikMalam = (int) ($tutupMalam->uang_fisik ?? 0);
            $selisihPagi = (int) ($tutupPagi->selisih ?? 0);
            $selisihMalam = (int) ($tutupMalam->selisih ?? 0);

            return response()->json([
                'type' => 'harian',
                'nomor' => '#DAY-' . str_replace('-', '', $tgl),
                'tanggal' => \Carbon\Carbon::parse($tgl)->format('d M Y'),
                'jam_tutup_malam' => $tutupMalam->waktu_tutup->format('H:i') . ' WIB',
                'dicetak_oleh' => \Illuminate\Support\Facades\Auth::user()->name ?? 'Owner / Headbar',
                'shift_pagi' => [
                    'jumlah' => $txPagi->count(),
                    'tunai' => $pagiTunai,
                    'non_tunai' => $pagiNonTunai,
                    'omzet' => $pagiTunai + $pagiNonTunai,
                    'kas_awal' => $kasAwalPagi,
                    'uang_fisik' => $uangFisikPagi,
                    'selisih' => $selisihPagi,
                    'status' => $tutupPagi ? 'Tutup ' . $tutupPagi->waktu_tutup->format('H:i') . ' WIB' : 'Belum Tutup',
                ],
                'shift_malam' => [
                    'jumlah' => $txMalam->count(),
                    'tunai' => $malamTunai,
                    'non_tunai' => $malamNonTunai,
                    'omzet' => $malamTunai + $malamNonTunai,
                    'kas_awal' => $kasAwalMalam,
                    'uang_fisik' => $uangFisikMalam,
                    'selisih' => $selisihMalam,
                    'status' => 'Tutup ' . $tutupMalam->waktu_tutup->format('H:i') . ' WIB',
                ],
                'total_transaksi' => $transaksis->count(),
                'total_tunai' => $pagiTunai + $malamTunai,
                'total_non_tunai' => $pagiNonTunai + $malamNonTunai,
                'total_omzet' => (int) $transaksis->sum('total_bayar'),
                'total_kas_awal' => $kasAwalPagi + $kasAwalMalam,
                'total_uang_fisik' => $uangFisikPagi + $uangFisikMalam,
                'total_selisih' => $selisihPagi + $selisihMalam,
                'rekap_metode' => $rekapMetode,
                'menu_terjual' => $menuTerjual,
            ]);
        })->name('history.nota_harian.json');
    });

    // C. AKSES KHUSUS OWNER (Persetujuan Pengajuan Headbar)
    Route::middleware(['role:Owner'])->group(function () {
        Route::post('/persetujuan/{pengajuan}/setujui', [PersetujuanController::class, 'approve'])->name('persetujuan.approve');
        Route::post('/persetujuan/{pengajuan}/tolak', [PersetujuanController::class, 'reject'])->name('persetujuan.reject');
    });
});
