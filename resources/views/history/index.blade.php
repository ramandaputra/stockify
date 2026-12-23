@extends('layouts.mor')

@section('title', 'History Pembayaran | Satu.rasi')

@php
    $activeNav = 'history.index';

    $pagiAktif = $transaksiPagi->filter(fn($tx) => !$tx->isDibatalkan());
    $malamAktif = $transaksiMalam->filter(fn($tx) => !$tx->isDibatalkan());

    $pagiTunai = (int) $pagiAktif->where('metode_pembayaran', 'Tunai')->sum('total_bayar');
    $pagiNonTunai = (int) $pagiAktif->where('metode_pembayaran', '!=', 'Tunai')->sum('total_bayar');
    $pagiTotal = $pagiTunai + $pagiNonTunai;

    $malamTunai = (int) $malamAktif->where('metode_pembayaran', 'Tunai')->sum('total_bayar');
    $malamNonTunai = (int) $malamAktif->where('metode_pembayaran', '!=', 'Tunai')->sum('total_bayar');
    $malamTotal = $malamTunai + $malamNonTunai;

    $pagiKasAwal = (int) ($bukaPagi->kas_awal ?? 0);
    $malamKasAwal = (int) ($bukaMalam->kas_awal ?? 0);

    $grandTotal = $pagiTotal + $malamTotal;
    $grandCount = $pagiAktif->count() + $malamAktif->count();

    $currentRole = Auth::user()?->role ?? 'Owner';
    $isHeadbarOrOwner = $isHeadbarOrOwner ?? in_array($currentRole, ['Owner', 'Headbar'], true);
    $today = $today ?? \Carbon\Carbon::today()->toDateString();
    $urutan = $urutan ?? 'desc';
    $tanggalCarbon = \Carbon\Carbon::parse($tanggal);
    $prevDate = $tanggalCarbon->copy()->subDay()->toDateString();
    $nextDate = $tanggalCarbon->copy()->addDay()->toDateString();
    $yesterday = \Carbon\Carbon::parse($today)->subDay()->toDateString();
    $isToday = ($tanggal === $today);

    $canClosePagi = !$tutupPagi && in_array($currentRole, ['Owner', 'Headbar', 'Shift Pagi'], true);
    $canCloseMalam = !$tutupMalam && in_array($currentRole, ['Owner', 'Headbar', 'Shift Malam'], true);
    $bisaTutupKasir = $canClosePagi || $canCloseMalam;
    $semuaSudahTutup = !$bisaTutupKasir;

    $metodeIcon = function (string $m): string {
        return match ($m) {
            'Tunai' => 'bi-cash-coin',
            'Debit' => 'bi-credit-card-2-front',
            'Transfer' => 'bi-bank',
            'Gofood', 'Grab', 'Shopee Food' => 'bi-bag-check-fill',
            default => 'bi-wallet2',
        };
    };
@endphp

@section('content')
<div class="space-y-6">
    <!-- Header, Date Filter & Unified Tutup Kasir Button -->
    <div class="flex flex-col xl:flex-row xl:items-end justify-between gap-4 pb-5 border-b border-mor-border">
        <div class="min-w-0 flex-1">
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-mor-ink">History Pembayaran &amp; Tutup Kasir</h1>
            <p class="text-sm text-mor-muted mt-1">
                @if($isHeadbarOrOwner)
                    Pilih atau sortir tanggal untuk melihat riwayat transaksi Shift Pagi (08.00 - 16.00 WIB) dan Shift Malam (16.00 - 23.00 WIB).
                @else
                    Riwayat pembayaran hari ini ({{ $tanggalCarbon->format('d M Y') }}). Tampilan kasir otomatis dimulai baru setiap hari.
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            @if($isHeadbarOrOwner)
                <!-- Quick Preset Hari Ini / Kemarin -->
                <div class="inline-flex items-center bg-mor-mist border border-mor-border rounded-xl p-1 gap-1">
                    <a href="{{ route('history.index', ['tanggal' => $today, 'urutan' => $urutan]) }}"
                       class="h-9 px-3 rounded-lg text-xs font-bold inline-flex items-center transition-colors {{ $tanggal === $today ? 'bg-mor-blue text-white' : 'text-mor-ink hover:bg-white' }}">
                        Hari Ini
                    </a>
                    <a href="{{ route('history.index', ['tanggal' => $yesterday, 'urutan' => $urutan]) }}"
                       class="h-9 px-3 rounded-lg text-xs font-bold inline-flex items-center transition-colors {{ $tanggal === $yesterday ? 'bg-mor-blue text-white' : 'text-mor-ink hover:bg-white' }}">
                        Kemarin
                    </a>
                </div>

                <!-- Stepper Prev / Date Picker / Next -->
                <form method="GET" action="{{ route('history.index') }}" class="inline-flex items-stretch h-[44px] bg-white border border-mor-border rounded-xl overflow-hidden focus-within:border-mor-blue focus-within:ring-1 focus-within:ring-mor-blue">
                    <input type="hidden" name="urutan" value="{{ $urutan }}">
                    <a href="{{ route('history.index', ['tanggal' => $prevDate, 'urutan' => $urutan]) }}"
                       aria-label="Hari sebelumnya"
                       title="Hari sebelumnya"
                       class="w-10 h-full inline-flex items-center justify-center text-mor-ink hover:bg-mor-mist border-r border-mor-border transition-colors">
                        <i class="bi bi-chevron-left text-sm" aria-hidden="true"></i>
                    </a>
                    <input id="filter-tanggal"
                           name="tanggal"
                           type="date"
                           max="{{ $today }}"
                           value="{{ $tanggal }}"
                           onchange="this.form.submit()"
                           aria-label="Pilih tanggal"
                           class="h-full px-3 bg-transparent border-0 text-sm font-semibold text-mor-ink focus:ring-0">
                    @if(!$isToday)
                        <a href="{{ route('history.index', ['tanggal' => $nextDate, 'urutan' => $urutan]) }}"
                           aria-label="Hari berikutnya"
                           title="Hari berikutnya"
                           class="w-10 h-full inline-flex items-center justify-center text-mor-ink hover:bg-mor-mist border-l border-mor-border transition-colors">
                            <i class="bi bi-chevron-right text-sm" aria-hidden="true"></i>
                        </a>
                    @else
                        <span class="w-10 h-full inline-flex items-center justify-center text-mor-muted/40 border-l border-mor-border cursor-not-allowed" aria-disabled="true">
                            <i class="bi bi-chevron-right text-sm" aria-hidden="true"></i>
                        </span>
                    @endif
                </form>

                <!-- Tombol Sortir Urutan Tanggal / Transaksi -->
                <a href="{{ route('history.index', ['tanggal' => $tanggal, 'urutan' => $urutan === 'desc' ? 'asc' : 'desc']) }}"
                   title="Ubah urutan tanggal dan transaksi"
                   class="h-[44px] px-3.5 rounded-xl bg-white border border-mor-border text-xs font-bold text-mor-ink hover:border-mor-blue hover:text-mor-blue inline-flex items-center gap-1.5 transition-colors whitespace-nowrap">
                    <i class="bi {{ $urutan === 'desc' ? 'bi-sort-down' : 'bi-sort-up' }} text-sm text-mor-blue" aria-hidden="true"></i>
                    <span>{{ $urutan === 'desc' ? 'Terbaru' : 'Terlama' }}</span>
                </a>
            @else
                <span class="h-[44px] px-4 rounded-xl bg-mor-mist border border-mor-border text-xs font-bold text-mor-ink inline-flex items-center gap-2 whitespace-nowrap">
                    <i class="bi bi-calendar-event text-mor-blue" aria-hidden="true"></i>
                    <span>Hari Ini &middot; {{ $tanggalCarbon->format('d M Y') }}</span>
                </span>
            @endif

            @if($isHeadbarOrOwner && $tutupMalam)
                <button type="button"
                        id="print-daily-receipt-btn"
                        onclick="window.openDailyReceiptModal('{{ $tanggal }}')"
                        aria-label="Cetak Nota Harian ({{ $tanggalCarbon->format('d M Y') }})"
                        title="Cetak Nota Harian ({{ $tanggalCarbon->format('d M Y') }})"
                        class="mor-btn-icon bg-mor-tint text-mor-blue border border-mor-blue/25 hover:bg-mor-blue hover:text-white shadow-sm shrink-0">
                    <i class="bi bi-printer-fill text-base" aria-hidden="true"></i>
                </button>
            @endif

            @if(!$semuaSudahTutup)
                <button type="button"
                        id="open-tutup-kasir-btn"
                        aria-label="Tutup Kasir"
                        title="Tutup Kasir"
                        class="mor-btn-icon bg-mor-blue text-white border border-mor-blue hover:bg-mor-dark shadow-sm shrink-0">
                    <i class="bi bi-lock-fill text-base" aria-hidden="true"></i>
                </button>
            @else
                <span class="h-[44px] px-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-xs font-bold inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                    <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                    <span>Semua Shift Ditutup</span>
                </span>
            @endif
        </div>
    </div>

    @if($isHeadbarOrOwner && isset($riwayatHarian) && $riwayatHarian->isNotEmpty())
        <!-- Daftar Tanggal Tersedia (Klik langsung untuk berpindah hari) -->
        <section aria-label="Pilih tanggal riwayat kasir" class="bg-white border border-mor-border rounded-2xl p-3.5">
            <div class="flex items-center justify-between gap-2 mb-2.5 px-1">
                <span class="text-xs font-bold text-mor-ink">Riwayat Kasir per Tanggal</span>
                <span class="text-[11px] text-mor-muted">Klik tanggal untuk melihat detail shift</span>
            </div>
            <div class="flex items-center gap-2 overflow-x-auto pb-1 mor-scroll">
                @foreach($riwayatHarian as $hari)
                    @php
                        $isSelected = ($hari['tanggal'] === $tanggal);
                        $hariCarbon = \Carbon\Carbon::parse($hari['tanggal']);
                    @endphp
                    <a href="{{ route('history.index', ['tanggal' => $hari['tanggal'], 'urutan' => $urutan]) }}"
                       class="shrink-0 px-3.5 py-2 rounded-xl border transition-colors {{ $isSelected ? 'bg-mor-blue border-mor-blue text-white shadow-sm' : 'bg-mor-mist/70 border-mor-border text-mor-ink hover:border-mor-blue/50 hover:bg-mor-tint/40' }}">
                        <div class="flex items-center gap-1.5 text-xs font-bold whitespace-nowrap">
                            <span>{{ $hari['tanggal'] === $today ? 'Hari Ini' : $hariCarbon->format('d M Y') }}</span>
                            <span class="font-mono text-[11px] {{ $isSelected ? 'text-white/80' : 'text-mor-muted' }}">&middot; {{ $hari['jumlah'] }} nota</span>
                        </div>
                        <div class="font-mono text-xs font-bold tabular-nums mt-0.5 {{ $isSelected ? 'text-white' : 'text-mor-blue' }}">
                            Rp {{ number_format($hari['omzet'], 0, ',', '.') }}
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <div id="history-feedback" class="hidden rounded-xl p-3.5 text-sm font-medium" role="alert"></div>

    <!-- Summary Strip -->
    <section aria-label="Ringkasan harian" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-mor-blue text-white rounded-2xl p-5">
            <p class="text-xs font-semibold text-white/80">Total Omzet ({{ \Carbon\Carbon::parse($tanggal)->format('d M Y') }})</p>
            <p class="font-mono text-2xl sm:text-3xl font-bold tabular-nums mt-2">Rp {{ number_format($grandTotal, 0, ',', '.') }}</p>
            <p class="text-xs text-white/80 mt-1">{{ $grandCount }} nota tercatat</p>
        </div>
        <div class="bg-white border border-mor-border rounded-2xl p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-mor-muted">Shift Pagi (08.00 - 16.00 WIB)</p>
                <i class="bi bi-sun-fill text-amber-600" aria-hidden="true"></i>
            </div>
            <p class="font-mono text-2xl font-bold text-mor-ink tabular-nums mt-2">Rp {{ number_format($pagiTotal, 0, ',', '.') }}</p>
            <p class="text-xs text-mor-muted mt-1">{{ $pagiAktif->count() }} nota &middot; {{ $tutupPagi ? 'Ditutup ' . $tutupPagi->waktu_tutup->format('H:i') : 'Belum Tutup Kasir' }}</p>
        </div>
        <div class="bg-white border border-mor-border rounded-2xl p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-mor-muted">Shift Malam (16.00 - 23.00 WIB)</p>
                <i class="bi bi-moon-stars-fill text-mor-blue" aria-hidden="true"></i>
            </div>
            <p class="font-mono text-2xl font-bold text-mor-ink tabular-nums mt-2">Rp {{ number_format($malamTotal, 0, ',', '.') }}</p>
            <p class="text-xs text-mor-muted mt-1">{{ $malamAktif->count() }} nota &middot; {{ $tutupMalam ? 'Ditutup ' . $tutupMalam->waktu_tutup->format('H:i') : 'Belum Tutup Kasir' }}</p>
        </div>
    </section>

    <!-- Rekap Sumber Pembayaran -->
    <section aria-label="Rekap sumber pembayaran" class="bg-white border border-mor-border rounded-2xl p-4 sm:p-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-bold text-mor-ink">Rekap Sumber Pembayaran</h2>
            <span class="text-xs text-mor-muted">Jumlah transaksi &amp; nominal per saluran</span>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5">
            @foreach($rekapMetodeHarian as $rm)
                <div class="rounded-xl border {{ $rm['jumlah'] > 0 ? 'border-mor-blue/30 bg-mor-tint/35' : 'border-mor-border bg-mor-mist/60' }} p-3">
                    <div class="flex items-center justify-between gap-1 text-xs font-bold {{ $rm['jumlah'] > 0 ? 'text-mor-blue' : 'text-mor-muted' }}">
                        <span class="truncate"><i class="bi {{ $metodeIcon($rm['metode']) }} me-1" aria-hidden="true"></i>{{ $rm['metode'] }}</span>
                        <span class="font-mono shrink-0">{{ $rm['jumlah'] }}x</span>
                    </div>
                    <p class="font-mono text-sm font-bold text-mor-ink tabular-nums mt-1.5">Rp {{ number_format($rm['total'], 0, ',', '.') }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- UNIFIED HISTORY PEMBAYARAN DENGAN PENANDA BATAS SHIFT -->
    <section class="bg-white border border-mor-border rounded-2xl overflow-hidden" aria-label="Daftar gabungan history pembayaran">
        <div class="px-5 py-4 bg-mor-mist border-b border-mor-border flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-mor-ink">Daftar Pembayaran Harian (Gabungan Shift)</h2>
                <p class="text-xs text-mor-muted mt-0.5">Menampilkan seluruh nota Shift Pagi dan Shift Malam dalam satu alur dengan penanda batas shift.</p>
            </div>
            <span class="font-mono text-xs font-bold text-mor-blue bg-mor-tint px-3 py-1.5 rounded-lg">
                {{ $grandCount }} Total Transaksi
            </span>
        </div>

        <div class="p-4 sm:p-5 space-y-4">
            <!-- PENANDA SHIFT PAGI -->
            <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-2.5 rounded-xl bg-mor-tint border border-mor-blue/25">
                <div class="flex items-center gap-2 text-mor-blue font-extrabold text-xs sm:text-sm">
                    <i class="bi bi-sun-fill" aria-hidden="true"></i>
                    <span>SHIFT PAGI (08.00 - 16.00 WIB)</span>
                </div>
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="font-mono font-bold text-mor-ink">Rp {{ number_format($pagiTotal, 0, ',', '.') }}</span>
                    @if($bukaPagi)
                        <button type="button"
                                onclick="window.openShiftReceiptModal('buka', {{ $bukaPagi->id }})"
                                aria-label="Cetak Struk Buka Shift Pagi"
                                title="Cetak Struk Buka Shift Pagi"
                                class="w-9 h-9 rounded-lg bg-white border border-mor-blue/30 text-mor-blue hover:bg-mor-blue hover:text-white inline-flex items-center justify-center transition-colors">
                            <i class="bi bi-printer-fill text-sm" aria-hidden="true"></i>
                        </button>
                    @endif
                    @if($tutupPagi)
                        <button type="button"
                                onclick="window.openShiftReceiptModal('tutup', {{ $tutupPagi->id }})"
                                aria-label="Cetak Laporan Tutup Shift Pagi ({{ $tutupPagi->waktu_tutup->format('H:i') }})"
                                title="Cetak Laporan Tutup Shift Pagi ({{ $tutupPagi->waktu_tutup->format('H:i') }})"
                                class="w-9 h-9 rounded-lg bg-green-100 text-green-800 hover:bg-green-200 inline-flex items-center justify-center transition-colors">
                            <i class="bi bi-lock-fill text-sm" aria-hidden="true"></i>
                        </button>
                    @else
                        <span class="px-2 py-0.5 rounded-md bg-white text-mor-blue border border-mor-blue/30 font-bold">Aktif</span>
                    @endif
                </div>
            </div>

            @if($transaksiPagi->isEmpty())
                <div class="py-6 px-4 text-center bg-mor-mist/70 border border-dashed border-mor-border rounded-xl">
                    <p class="text-sm font-semibold text-mor-ink">Belum ada pembayaran pada Shift Pagi</p>
                </div>
            @else
                <div class="space-y-2.5">
                    @foreach($transaksiPagi as $tx)
                        @php $isBatal = $tx->isDibatalkan(); @endphp
                        <article class="border {{ $isBatal ? 'border-red-200 bg-red-50/40' : 'border-mor-border hover:border-mor-blue/50' }} rounded-xl p-4 transition-colors">
                            <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-mor-border/70">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded bg-mor-tint text-mor-blue text-[11px] font-bold">Shift Pagi</span>
                                    <span class="px-2 py-0.5 rounded bg-mor-mist border border-mor-border text-mor-ink text-[11px] font-semibold">{{ $tx->tipe_pesanan ?? 'Dine In' }}</span>
                                    <span class="font-mono text-xs font-bold text-mor-ink">#TX-{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}</span>
                                    <span class="text-xs text-mor-muted">&middot; {{ $tx->kasir->name ?? 'Kasir' }}</span>
                                    @if($isBatal)
                                        <span class="px-2 py-0.5 rounded bg-red-100 text-red-800 text-[11px] font-bold">Dibatalkan</span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-xs text-mor-muted tabular-nums">{{ $tx->created_at->format('H:i') }} WIB</span>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md bg-mor-tint text-mor-blue text-xs font-bold">
                                        <i class="bi {{ $metodeIcon($tx->metode_pembayaran) }}" aria-hidden="true"></i>
                                        <span>Via {{ $tx->metode_pembayaran }}</span>
                                    </span>
                                </div>
                            </div>
                            <div class="mt-2 space-y-1 {{ $isBatal ? 'opacity-60' : '' }}">
                                @foreach($tx->details as $dt)
                                    <div class="flex justify-between text-xs sm:text-sm">
                                        <span class="text-mor-muted">{{ $dt->menu->nama_menu ?? 'Menu' }} &times; {{ $dt->qty }}</span>
                                        <span class="font-mono text-mor-ink tabular-nums">Rp {{ number_format(($dt->menu->harga_jual ?? 0) * $dt->qty, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>
                            @if($isBatal)
                                <div class="mt-2 pt-2 border-t border-dashed border-red-200 flex flex-wrap justify-between items-center gap-2 text-xs text-red-800">
                                    <span>
                                        <i class="bi bi-x-circle-fill me-1" aria-hidden="true"></i>
                                        Dibatalkan oleh <strong>{{ $tx->dibatalkanOleh->name ?? 'Headbar' }}</strong>
                                        @if($tx->alasan_batal) &middot; {{ $tx->alasan_batal }} @endif
                                    </span>
                                    <span class="font-mono line-through text-red-700/70 tabular-nums">Rp {{ number_format($tx->total_bayar, 0, ',', '.') }}</span>
                                </div>
                            @else
                                <div class="mt-2 pt-2.5 border-t border-dashed border-mor-border flex flex-wrap justify-between items-center gap-2 text-sm font-bold">
                                    <div class="flex items-center gap-2">
                                        <span class="text-mor-muted text-xs uppercase">Total</span>
                                        <span class="font-mono text-mor-blue tabular-nums">Rp {{ number_format($tx->total_bayar, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        @if($isHeadbarOrOwner && !$tutupPagi)
                                            <button type="button"
                                                    class="open-cancel-tx-btn mor-btn mor-btn-danger text-xs px-3 h-10 min-h-0"
                                                    data-tx-id="{{ $tx->id }}"
                                                    data-tx-code="#TX-{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}"
                                                    data-tx-total="Rp {{ number_format($tx->total_bayar, 0, ',', '.') }}">
                                                <i class="bi bi-x-circle" aria-hidden="true"></i>
                                                <span>Batalkan</span>
                                            </button>
                                        @endif
                                        <button type="button"
                                                onclick="window.openInvoiceModal({{ $tx->id }})"
                                                aria-label="Cetak Invoice #INV-{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}"
                                                title="Cetak Invoice"
                                                class="mor-btn-icon w-10 h-10 bg-mor-tint text-mor-blue border border-mor-blue/20 hover:bg-mor-blue hover:text-white">
                                            <i class="bi bi-printer-fill text-base" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif

            @if($tutupPagi)
                <div class="px-4 py-2.5 rounded-xl bg-green-50 border border-green-200 text-xs text-green-900 flex flex-wrap items-center justify-between gap-2">
                    <span>
                        <i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i>
                        <strong>Tutup Kasir Shift Pagi</strong> ({{ $tutupPagi->user->name ?? 'Staf' }}, {{ $tutupPagi->waktu_tutup->format('H:i') }} WIB):
                        Tunai Sistem <strong class="font-mono">Rp {{ number_format($tutupPagi->total_tunai, 0, ',', '.') }}</strong> &middot;
                        Uang Fisik <strong class="font-mono">Rp {{ number_format($tutupPagi->uang_fisik, 0, ',', '.') }}</strong> &middot;
                        Selisih <strong class="font-mono">{{ $tutupPagi->selisih >= 0 ? '+' : '' }}Rp {{ number_format($tutupPagi->selisih, 0, ',', '.') }}</strong>
                    </span>
                    @if($tutupPagi->catatan)
                        <span class="italic">Catatan: {{ $tutupPagi->catatan }}</span>
                    @endif
                </div>
            @endif

            <!-- GARIS PENANDA BATAS SHIFT -->
            <div class="flex items-center gap-3 py-2" role="separator" aria-label="Batas Shift Pagi dan Shift Malam">
                <div class="flex-1 border-t-2 border-dashed border-mor-blue/40"></div>
                <div class="px-4 py-1.5 rounded-full bg-mor-blue text-white text-[11px] font-extrabold tracking-wide inline-flex items-center gap-1.5">
                    <i class="bi bi-arrow-down-up" aria-hidden="true"></i>
                    <span>BATAS SHIFT &middot; 16.00 WIB</span>
                </div>
                <div class="flex-1 border-t-2 border-dashed border-mor-blue/40"></div>
            </div>

            <!-- PENANDA SHIFT MALAM -->
            <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-2.5 rounded-xl bg-mor-deep text-white">
                <div class="flex items-center gap-2 font-extrabold text-xs sm:text-sm">
                    <i class="bi bi-moon-stars-fill" aria-hidden="true"></i>
                    <span>SHIFT MALAM (16.00 - 23.00 WIB)</span>
                </div>
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="font-mono font-bold">Rp {{ number_format($malamTotal, 0, ',', '.') }}</span>
                    @if($bukaMalam)
                        <button type="button"
                                onclick="window.openShiftReceiptModal('buka', {{ $bukaMalam->id }})"
                                aria-label="Cetak Struk Buka Shift Malam"
                                title="Cetak Struk Buka Shift Malam"
                                class="w-9 h-9 rounded-lg bg-white/15 text-white hover:bg-white hover:text-mor-blue inline-flex items-center justify-center transition-colors">
                            <i class="bi bi-printer-fill text-sm" aria-hidden="true"></i>
                        </button>
                    @endif
                    @if($tutupMalam)
                        <button type="button"
                                onclick="window.openShiftReceiptModal('tutup', {{ $tutupMalam->id }})"
                                aria-label="Cetak Laporan Tutup Shift Malam ({{ $tutupMalam->waktu_tutup->format('H:i') }})"
                                title="Cetak Laporan Tutup Shift Malam ({{ $tutupMalam->waktu_tutup->format('H:i') }})"
                                class="w-9 h-9 rounded-lg bg-green-100 text-green-800 hover:bg-green-200 inline-flex items-center justify-center transition-colors">
                            <i class="bi bi-lock-fill text-sm" aria-hidden="true"></i>
                        </button>
                    @else
                        <span class="px-2 py-0.5 rounded-md bg-white/15 text-white font-bold">Aktif</span>
                    @endif
                </div>
            </div>

            @if($transaksiMalam->isEmpty())
                <div class="py-6 px-4 text-center bg-mor-mist/70 border border-dashed border-mor-border rounded-xl">
                    <p class="text-sm font-semibold text-mor-ink">Belum ada pembayaran pada Shift Malam</p>
                </div>
            @else
                <div class="space-y-2.5">
                    @foreach($transaksiMalam as $tx)
                        @php $isBatal = $tx->isDibatalkan(); @endphp
                        <article class="border {{ $isBatal ? 'border-red-200 bg-red-50/40' : 'border-mor-border hover:border-mor-blue/50' }} rounded-xl p-4 transition-colors">
                            <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-mor-border/70">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded bg-mor-deep text-white text-[11px] font-bold">Shift Malam</span>
                                    <span class="px-2 py-0.5 rounded bg-mor-mist border border-mor-border text-mor-ink text-[11px] font-semibold">{{ $tx->tipe_pesanan ?? 'Dine In' }}</span>
                                    <span class="font-mono text-xs font-bold text-mor-ink">#TX-{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}</span>
                                    <span class="text-xs text-mor-muted">&middot; {{ $tx->kasir->name ?? 'Kasir' }}</span>
                                    @if($isBatal)
                                        <span class="px-2 py-0.5 rounded bg-red-100 text-red-800 text-[11px] font-bold">Dibatalkan</span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-xs text-mor-muted tabular-nums">{{ $tx->created_at->format('H:i') }} WIB</span>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md bg-mor-tint text-mor-blue text-xs font-bold">
                                        <i class="bi {{ $metodeIcon($tx->metode_pembayaran) }}" aria-hidden="true"></i>
                                        <span>Via {{ $tx->metode_pembayaran }}</span>
                                    </span>
                                </div>
                            </div>
                            <div class="mt-2 space-y-1 {{ $isBatal ? 'opacity-60' : '' }}">
                                @foreach($tx->details as $dt)
                                    <div class="flex justify-between text-xs sm:text-sm">
                                        <span class="text-mor-muted">{{ $dt->menu->nama_menu ?? 'Menu' }} &times; {{ $dt->qty }}</span>
                                        <span class="font-mono text-mor-ink tabular-nums">Rp {{ number_format(($dt->menu->harga_jual ?? 0) * $dt->qty, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>
                            @if($isBatal)
                                <div class="mt-2 pt-2 border-t border-dashed border-red-200 flex flex-wrap justify-between items-center gap-2 text-xs text-red-800">
                                    <span>
                                        <i class="bi bi-x-circle-fill me-1" aria-hidden="true"></i>
                                        Dibatalkan oleh <strong>{{ $tx->dibatalkanOleh->name ?? 'Headbar' }}</strong>
                                        @if($tx->alasan_batal) &middot; {{ $tx->alasan_batal }} @endif
                                    </span>
                                    <span class="font-mono line-through text-red-700/70 tabular-nums">Rp {{ number_format($tx->total_bayar, 0, ',', '.') }}</span>
                                </div>
                            @else
                                <div class="mt-2 pt-2.5 border-t border-dashed border-mor-border flex flex-wrap justify-between items-center gap-2 text-sm font-bold">
                                    <div class="flex items-center gap-2">
                                        <span class="text-mor-muted text-xs uppercase">Total</span>
                                        <span class="font-mono text-mor-blue tabular-nums">Rp {{ number_format($tx->total_bayar, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        @if($isHeadbarOrOwner && !$tutupMalam)
                                            <button type="button"
                                                    class="open-cancel-tx-btn mor-btn mor-btn-danger text-xs px-3 h-10 min-h-0"
                                                    data-tx-id="{{ $tx->id }}"
                                                    data-tx-code="#TX-{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}"
                                                    data-tx-total="Rp {{ number_format($tx->total_bayar, 0, ',', '.') }}">
                                                <i class="bi bi-x-circle" aria-hidden="true"></i>
                                                <span>Batalkan</span>
                                            </button>
                                        @endif
                                        <button type="button"
                                                onclick="window.openInvoiceModal({{ $tx->id }})"
                                                aria-label="Cetak Invoice #INV-{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}"
                                                title="Cetak Invoice"
                                                class="mor-btn-icon w-10 h-10 bg-mor-tint text-mor-blue border border-mor-blue/20 hover:bg-mor-blue hover:text-white">
                                            <i class="bi bi-printer-fill text-base" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif

            @if($tutupMalam)
                <div class="px-4 py-2.5 rounded-xl bg-green-50 border border-green-200 text-xs text-green-900 flex flex-wrap items-center justify-between gap-2">
                    <span>
                        <i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i>
                        <strong>Tutup Kasir Shift Malam</strong> ({{ $tutupMalam->user->name ?? 'Staf' }}, {{ $tutupMalam->waktu_tutup->format('H:i') }} WIB):
                        Tunai Sistem <strong class="font-mono">Rp {{ number_format($tutupMalam->total_tunai, 0, ',', '.') }}</strong> &middot;
                        Uang Fisik <strong class="font-mono">Rp {{ number_format($tutupMalam->uang_fisik, 0, ',', '.') }}</strong> &middot;
                        Selisih <strong class="font-mono">{{ $tutupMalam->selisih >= 0 ? '+' : '' }}Rp {{ number_format($tutupMalam->selisih, 0, ',', '.') }}</strong>
                    </span>
                    @if($tutupMalam->catatan)
                        <span class="italic">Catatan: {{ $tutupMalam->catatan }}</span>
                    @endif
                </div>
            @endif
        </div>
    </section>

    <!-- RIWAYAT TUTUP KASIR -->
    <section class="bg-white border border-mor-border rounded-2xl overflow-hidden" aria-label="Riwayat tutup kasir">
        <div class="px-5 py-4 border-b border-mor-border bg-mor-mist flex items-center justify-between gap-2">
            <h2 class="text-base font-bold text-mor-ink">{{ $isHeadbarOrOwner ? 'Riwayat Tutup Kasir' : 'Tutup Kasir Hari Ini' }}</h2>
            @if($isHeadbarOrOwner)
                <span class="text-xs text-mor-muted">Klik tanggal untuk membuka detail hari tersebut</span>
            @endif
        </div>
        @if($riwayatTutup->isEmpty())
            <div class="p-8 text-center">
                <p class="text-sm font-semibold text-mor-ink">Belum ada laporan Tutup Kasir</p>
                <p class="text-xs text-mor-muted mt-1">Tekan tombol Tutup Kasir di atas untuk mencatat rekonsiliasi laci kasir pada akhir shift.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-mor-mist border-b border-mor-border text-xs font-semibold text-mor-muted">
                            <th class="px-4 py-3">Tanggal &amp; Jam</th>
                            <th class="px-4 py-3">Shift</th>
                            <th class="px-4 py-3">Petugas</th>
                            <th class="px-4 py-3">Kas Awal</th>
                            <th class="px-4 py-3">Tunai Sistem</th>
                            <th class="px-4 py-3">Total Omzet</th>
                            <th class="px-4 py-3">Uang Fisik</th>
                            <th class="px-4 py-3">Selisih</th>
                            <th class="px-4 py-3 text-right">Cetak</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-mor-border">
                        @foreach($riwayatTutup as $tk)
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs tabular-nums text-mor-ink">
                                    @if($isHeadbarOrOwner)
                                        <a href="{{ route('history.index', ['tanggal' => $tk->tanggal->toDateString(), 'urutan' => $urutan]) }}"
                                           class="text-mor-blue hover:underline font-bold">
                                            {{ $tk->tanggal->format('d M Y') }}
                                        </a>
                                        <span class="text-mor-muted">&middot; {{ $tk->waktu_tutup->format('H:i') }}</span>
                                    @else
                                        {{ $tk->tanggal->format('d M Y') }} &middot; {{ $tk->waktu_tutup->format('H:i') }}
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-block px-2 py-0.5 rounded text-xs font-bold {{ $tk->shift === 'Shift Pagi' ? 'bg-mor-tint text-mor-blue' : 'bg-mor-deep text-white' }}">
                                        {{ $tk->shift }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 font-semibold text-mor-ink">{{ $tk->user->name ?? 'Staf' }}</td>
                                <td class="px-4 py-3 font-mono tabular-nums text-mor-muted">Rp {{ number_format($tk->kas_awal ?? 0, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 font-mono tabular-nums text-mor-muted">Rp {{ number_format($tk->total_tunai, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 font-mono tabular-nums text-mor-ink">Rp {{ number_format($tk->total_sistem, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 font-mono tabular-nums text-mor-ink">Rp {{ number_format($tk->uang_fisik, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 font-mono font-bold tabular-nums {{ $tk->selisih < 0 ? 'text-red-700' : ($tk->selisih > 0 ? 'text-mor-blue' : 'text-green-700') }}">
                                    {{ $tk->selisih >= 0 ? '+' : '' }}Rp {{ number_format($tk->selisih, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button"
                                            onclick="window.openShiftReceiptModal('tutup', {{ $tk->id }})"
                                            aria-label="Cetak Laporan Tutup Kasir"
                                            title="Cetak Laporan Tutup Kasir"
                                            class="mor-btn-icon w-10 h-10 bg-mor-tint text-mor-blue border border-mor-blue/20 hover:bg-mor-blue hover:text-white">
                                        <i class="bi bi-printer-fill text-base" aria-hidden="true"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>

<!-- Modal Tutup Kasir (Pilih Shift + Rekap Menu Terjual + Verifikasi PIN 6 Digit) -->
<div id="tutup-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="tutup-modal-title">
    <div id="tutup-backdrop" class="fixed inset-0 bg-mor-ink/50"></div>
    <div class="relative bg-white border border-mor-border rounded-2xl p-6 w-full max-w-lg max-h-[90vh] overflow-y-auto mor-scroll shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <h2 id="tutup-modal-title" class="text-lg font-bold text-mor-ink">Tutup Kasir</h2>
            <button type="button" id="close-tutup-modal" aria-label="Tutup dialog" class="mor-btn-icon bg-mor-mist border border-mor-border text-mor-muted hover:border-mor-blue hover:text-mor-blue">
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>
        </div>

        <form id="tutup-form" class="space-y-4">
            <div>
                <label for="tutup-shift-select" class="block text-xs font-semibold text-mor-muted mb-1">Pilih Shift yang Ditutup</label>
                <select id="tutup-shift-select" class="w-full min-h-[44px] px-3.5 bg-mor-mist border border-mor-border rounded-xl text-sm font-semibold text-mor-ink focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
                    @if($canClosePagi)
                        <option value="Shift Pagi">Shift Pagi (08.00 - 16.00 WIB)</option>
                    @endif
                    @if($canCloseMalam)
                        <option value="Shift Malam">Shift Malam (16.00 - 23.00 WIB)</option>
                    @endif
                </select>
            </div>

            <div class="bg-mor-mist border border-mor-border rounded-xl p-3.5 space-y-1.5 text-sm">
                <div class="flex justify-between"><span class="text-mor-muted">Tanggal</span><span class="font-mono font-semibold text-mor-ink">{{ $tanggal }}</span></div>
                <div class="flex justify-between"><span class="text-mor-muted">Jumlah Transaksi</span><span id="tutup-jumlah" class="font-mono font-semibold text-mor-ink">0 nota</span></div>
                <div class="flex justify-between"><span class="text-mor-muted">Kas Awal</span><span id="tutup-kas-awal" class="font-mono font-semibold text-mor-ink">Rp 0</span></div>
                <div class="flex justify-between"><span class="text-mor-muted">Tunai Penjualan</span><span id="tutup-tunai" class="font-mono font-semibold text-mor-ink">Rp 0</span></div>
                <div class="flex justify-between"><span class="text-mor-muted">Non-Tunai Penjualan</span><span id="tutup-nontunai" class="font-mono font-semibold text-mor-ink">Rp 0</span></div>
                <div class="flex justify-between pt-1.5 border-t border-mor-border font-bold"><span class="text-mor-ink">Kas Seharusnya di Laci</span><span id="tutup-total" class="font-mono text-mor-blue">Rp 0</span></div>
            </div>

            <!-- Riwayat Pembayaran per Sumber (berapa kali & jumlahnya) -->
            <div class="bg-white border border-mor-border rounded-xl overflow-hidden">
                <div class="px-3.5 py-2.5 bg-mor-mist border-b border-mor-border flex items-center justify-between">
                    <span class="text-xs font-bold text-mor-ink">
                        <i class="bi bi-wallet2 text-mor-blue me-1" aria-hidden="true"></i>Riwayat Pembayaran per Sumber
                    </span>
                    <span id="tutup-sumber-shift-label" class="text-[11px] font-semibold text-mor-muted">Shift Pagi</span>
                </div>
                <div id="tutup-rekap-sumber" class="divide-y divide-mor-border/70"></div>
            </div>

            <!-- Menu Terjual Hari Ini -->
            <div class="bg-white border border-mor-border rounded-xl overflow-hidden">
                <div class="px-3.5 py-2.5 bg-mor-mist border-b border-mor-border flex items-center justify-between">
                    <span class="text-xs font-bold text-mor-ink">
                        <i class="bi bi-cup-hot-fill text-mor-blue me-1" aria-hidden="true"></i>Menu Terjual ({{ \Carbon\Carbon::parse($tanggal)->format('d M Y') }})
                    </span>
                    <span class="font-mono text-xs font-bold text-mor-blue tabular-nums">{{ $menuTerjualHariIni->sum('qty') }} item</span>
                </div>
                @if($menuTerjualHariIni->isEmpty())
                    <p class="p-3.5 text-xs text-mor-muted text-center">Belum ada menu terjual pada tanggal ini.</p>
                @else
                    <div class="max-h-40 overflow-y-auto mor-scroll divide-y divide-mor-border/70">
                        @foreach($menuTerjualHariIni as $item)
                            <div class="px-3.5 py-2 flex items-center justify-between gap-2 text-xs">
                                <span class="font-semibold text-mor-ink truncate">{{ $item['nama_menu'] }}</span>
                                <div class="flex items-center gap-3 shrink-0 font-mono tabular-nums">
                                    <span class="px-2 py-0.5 rounded bg-mor-tint text-mor-blue font-bold">{{ $item['qty'] }}x</span>
                                    <span class="text-mor-muted w-24 text-right">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <label for="tutup-uang-fisik" class="block text-xs font-semibold text-mor-muted mb-1">Uang Tunai Fisik di Laci (Rp)</label>
                <input id="tutup-uang-fisik"
                       type="number"
                       min="0"
                       step="1000"
                       required
                       placeholder="Masukkan total uang tunai yang dihitung"
                       class="w-full min-h-[44px] px-3.5 bg-mor-mist border border-mor-border rounded-xl font-mono text-sm text-mor-ink tabular-nums focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
                <p id="tutup-selisih-preview" class="text-xs font-mono font-semibold text-mor-muted mt-1.5">Selisih tunai: Rp 0</p>
            </div>

            <div>
                <label for="tutup-catatan" class="block text-xs font-semibold text-mor-muted mb-1">Catatan Shift (Opsional)</label>
                <textarea id="tutup-catatan"
                          rows="2"
                          maxlength="500"
                          placeholder="Contoh: Uang laci sesuai, serah terima ke shift berikutnya."
                          class="w-full p-3 bg-mor-mist border border-mor-border rounded-xl text-sm text-mor-ink focus:border-mor-blue focus:ring-1 focus:ring-mor-blue"></textarea>
            </div>

            <div class="pt-3 border-t border-mor-border grid grid-cols-2 sm:flex sm:justify-end gap-2.5">
                <button type="button" id="cancel-tutup-modal" class="mor-btn mor-btn-secondary">Batal</button>
                <button type="submit" id="next-tutup-pin-btn" class="mor-btn mor-btn-primary px-5">
                    <i class="bi bi-shield-lock-fill" aria-hidden="true"></i>
                    <span>Lanjut Input PIN</span>
                </button>
            </div>
        </form>

        <!-- Step 2: Keyboard Numerik PIN -->
        <div id="tutup-pin-step" class="hidden space-y-4">
            <div class="flex items-center justify-between gap-2 pb-3 border-b border-mor-border">
                <div>
                    <p class="text-xs font-semibold text-mor-muted">Konfirmasi Tutup Kasir &amp; Logout</p>
                    <p class="text-sm font-bold text-mor-ink">Masukkan 6 digit PIN akun Anda</p>
                </div>
                <button type="button" id="back-tutup-rekap" class="mor-btn mor-btn-secondary text-xs px-3.5">
                    Kembali
                </button>
            </div>

            <div id="tutup-pin-dots" class="flex justify-center gap-3 py-4 bg-mor-mist border border-mor-border rounded-xl" role="status" aria-live="polite">
                @for($i = 0; $i < 6; $i++)
                    <span class="tutup-pin-dot w-4 h-4 rounded-full border-2 border-slate-400 transition-all"></span>
                @endfor
            </div>

            <div id="tutup-modal-feedback" class="hidden rounded-xl p-3 text-sm font-medium text-center" role="alert"></div>

            <div class="grid grid-cols-3 gap-2.5" role="group" aria-label="Keyboard numerik PIN tutup kasir">
                @foreach(['1','2','3','4','5','6','7','8','9'] as $d)
                    <button type="button" data-tutup-digit="{{ $d }}" class="tutup-num-key h-14 rounded-xl bg-mor-mist border border-mor-border font-mono font-bold text-xl text-mor-ink hover:bg-mor-tint hover:border-mor-blue active:bg-mor-blue active:text-white active:scale-[0.97] transition-all">
                        {{ $d }}
                    </button>
                @endforeach
                <button type="button" id="tutup-pin-back" aria-label="Hapus satu digit" class="h-14 rounded-xl bg-white border border-mor-border text-mor-muted hover:bg-red-50 hover:text-red-700 hover:border-red-300 active:scale-[0.97] flex items-center justify-center transition-all">
                    <i class="bi bi-backspace text-xl" aria-hidden="true"></i>
                </button>
                <button type="button" data-tutup-digit="0" class="tutup-num-key h-14 rounded-xl bg-mor-mist border border-mor-border font-mono font-bold text-xl text-mor-ink hover:bg-mor-tint hover:border-mor-blue active:bg-mor-blue active:text-white active:scale-[0.97] transition-all">
                    0
                </button>
                <button type="button" id="submit-tutup-btn" class="h-14 rounded-xl bg-mor-blue text-white font-bold text-sm hover:bg-mor-dark active:scale-[0.97] disabled:opacity-50 flex items-center justify-center gap-1.5 shadow-sm transition-all">
                    <i class="bi bi-lock-fill" aria-hidden="true"></i>
                    <span>Tutup</span>
                </button>
            </div>
        </div>
    </div>
</div>
@if($isHeadbarOrOwner)
<!-- Modal Konfirmasi Batalkan Transaksi (Khusus Headbar & Owner) -->
<div id="cancel-tx-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="cancel-tx-title">
    <div id="cancel-tx-backdrop" class="fixed inset-0 bg-mor-ink/55"></div>
    <div class="relative bg-white border border-mor-border rounded-2xl p-6 w-full max-w-md shadow-xl space-y-4">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2 id="cancel-tx-title" class="text-lg font-extrabold text-mor-ink">Batalkan Transaksi?</h2>
                <p id="cancel-tx-summary" class="text-xs text-mor-muted mt-1"></p>
            </div>
            <button type="button" id="close-cancel-tx-modal" aria-label="Tutup dialog" class="mor-btn-icon w-9 h-9 bg-mor-mist border border-mor-border text-mor-muted hover:text-mor-ink">
                <i class="bi bi-x-lg text-sm" aria-hidden="true"></i>
            </button>
        </div>

        <div class="rounded-xl bg-amber-50 border border-amber-200 px-3.5 py-2.5 text-xs text-amber-900">
            Stok bahan baku yang terpotong dari transaksi ini akan otomatis dikembalikan, dan nominalnya tidak dihitung dalam omzet shift.
        </div>

        <div>
            <label for="cancel-tx-reason" class="block text-xs font-semibold text-mor-muted mb-1">Alasan Pembatalan</label>
            <input id="cancel-tx-reason"
                   type="text"
                   maxlength="255"
                   placeholder="Contoh: Salah input menu / metode bayar"
                   class="w-full min-h-[44px] px-3.5 bg-mor-mist border border-mor-border rounded-xl text-sm text-mor-ink placeholder:text-mor-muted focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
        </div>

        <div id="cancel-tx-feedback" class="hidden rounded-xl p-3 text-xs font-semibold" role="alert"></div>

        <div class="grid grid-cols-2 gap-2.5 pt-2 border-t border-mor-border">
            <button type="button" id="abort-cancel-tx-btn" class="mor-btn mor-btn-secondary">Tidak</button>
            <button type="button" id="confirm-cancel-tx-btn" class="mor-btn bg-red-600 text-white border border-red-600 hover:bg-red-700">
                <i class="bi bi-x-circle-fill" aria-hidden="true"></i>
                <span>Ya, Batalkan</span>
            </button>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    (function () {
        const shiftData = {
            'Shift Pagi': {
                jumlah: {{ $pagiAktif->count() }},
                kasAwal: {{ $pagiKasAwal }},
                tunai: {{ $pagiTunai }},
                nontunai: {{ $pagiNonTunai }},
                total: {{ $pagiTotal }},
                rekapMetode: @json($rekapMetodePagi)
            },
            'Shift Malam': {
                jumlah: {{ $malamAktif->count() }},
                kasAwal: {{ $malamKasAwal }},
                tunai: {{ $malamTunai }},
                nontunai: {{ $malamNonTunai }},
                total: {{ $malamTotal }},
                rekapMetode: @json($rekapMetodeMalam)
            }
        };

        const openBtn = document.getElementById('open-tutup-kasir-btn');
        const modal = document.getElementById('tutup-modal');
        const form = document.getElementById('tutup-form');
        const pinStep = document.getElementById('tutup-pin-step');
        const shiftSelect = document.getElementById('tutup-shift-select');
        const uangFisikInput = document.getElementById('tutup-uang-fisik');
        const selisihPreview = document.getElementById('tutup-selisih-preview');
        const catatanInput = document.getElementById('tutup-catatan');
        const submitBtn = document.getElementById('submit-tutup-btn');
        const modalFeedback = document.getElementById('tutup-modal-feedback');
        const pinDots = document.querySelectorAll('.tutup-pin-dot');

        let currentTunaiSistem = 0;
        let tutupPin = '';
        let tutupSubmitting = false;

        function formatRp(n) {
            return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
        }

        function renderPinDots() {
            pinDots.forEach((dot, idx) => {
                const filled = idx < tutupPin.length;
                dot.classList.toggle('bg-mor-blue', filled);
                dot.classList.toggle('border-mor-blue', filled);
                dot.classList.toggle('border-slate-400', !filled);
                dot.classList.toggle('scale-110', filled);
            });
        }

        function updateSelisih() {
            const fisik = Number(uangFisikInput.value || 0);
            const diff = fisik - currentTunaiSistem;
            const prefix = diff > 0 ? '+' : (diff < 0 ? '-' : '');
            selisihPreview.textContent = `Selisih tunai: ${prefix}${formatRp(Math.abs(diff))}`;
            selisihPreview.className = 'text-xs font-mono font-semibold mt-1.5 ' + (diff < 0 ? 'text-red-700' : (diff > 0 ? 'text-mor-blue' : 'text-green-700'));
        }

        function syncShiftSummary() {
            const selected = shiftSelect?.value;
            const info = shiftData[selected] || { jumlah: 0, kasAwal: 0, tunai: 0, nontunai: 0, total: 0, rekapMetode: [] };
            const ekspektasiKas = info.kasAwal + info.tunai;
            currentTunaiSistem = ekspektasiKas;
            document.getElementById('tutup-jumlah').textContent = `${info.jumlah} nota`;
            document.getElementById('tutup-kas-awal').textContent = formatRp(info.kasAwal);
            document.getElementById('tutup-tunai').textContent = formatRp(info.tunai);
            document.getElementById('tutup-nontunai').textContent = formatRp(info.nontunai);
            document.getElementById('tutup-total').textContent = formatRp(ekspektasiKas);

            const sumberLabel = document.getElementById('tutup-sumber-shift-label');
            const sumberList = document.getElementById('tutup-rekap-sumber');
            if (sumberLabel) sumberLabel.textContent = selected || '';
            if (sumberList) {
                const rows = info.rekapMetode || [];
                sumberList.innerHTML = rows.map(r => `
                    <div class="px-3.5 py-2 flex items-center justify-between gap-2 text-xs ${r.jumlah > 0 ? '' : 'opacity-60'}">
                        <span class="font-semibold text-mor-ink">${r.metode}</span>
                        <div class="flex items-center gap-3 shrink-0 font-mono tabular-nums">
                            <span class="px-2 py-0.5 rounded ${r.jumlah > 0 ? 'bg-mor-tint text-mor-blue font-bold' : 'bg-mor-mist text-mor-muted'}">${r.jumlah}x</span>
                            <span class="${r.jumlah > 0 ? 'text-mor-ink font-semibold' : 'text-mor-muted'} w-24 text-right">${formatRp(r.total)}</span>
                        </div>
                    </div>
                `).join('');
            }

            uangFisikInput.value = ekspektasiKas;
            updateSelisih();
        }

        function showRekapStep() {
            pinStep.classList.add('hidden');
            form.classList.remove('hidden');
            tutupPin = '';
            renderPinDots();
            modalFeedback.classList.add('hidden');
        }

        function closeModal() {
            if (tutupSubmitting) return;
            modal.classList.add('hidden');
            showRekapStep();
        }

        if (openBtn) {
            openBtn.addEventListener('click', () => {
                catatanInput.value = '';
                showRekapStep();
                syncShiftSummary();
                modal.classList.remove('hidden');
            });
        }

        shiftSelect?.addEventListener('change', syncShiftSummary);
        uangFisikInput?.addEventListener('input', updateSelisih);
        document.getElementById('close-tutup-modal')?.addEventListener('click', closeModal);
        document.getElementById('cancel-tutup-modal')?.addEventListener('click', closeModal);
        document.getElementById('tutup-backdrop')?.addEventListener('click', closeModal);
        document.getElementById('back-tutup-rekap')?.addEventListener('click', showRekapStep);

        form?.addEventListener('submit', (e) => {
            e.preventDefault();
            form.classList.add('hidden');
            pinStep.classList.remove('hidden');
            tutupPin = '';
            renderPinDots();
            modalFeedback.classList.add('hidden');
        });

        async function executeTutupKasir() {
            if (tutupSubmitting) return;
            if (tutupPin.length < 6) {
                modalFeedback.textContent = 'Masukkan 6 digit PIN terlebih dahulu.';
                modalFeedback.className = 'rounded-xl p-3 text-sm font-medium text-center bg-red-50 text-red-800 border border-red-200';
                return;
            }

            tutupSubmitting = true;
            submitBtn.disabled = true;
            modalFeedback.textContent = 'Memverifikasi PIN & menutup kasir...';
            modalFeedback.className = 'rounded-xl p-3 text-sm font-medium text-center bg-mor-tint text-mor-blue border border-mor-blue/20';

            try {
                const res = await fetch("{{ route('kasir.tutup') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        shift: shiftSelect.value,
                        tanggal: "{{ $tanggal }}",
                        uang_fisik: Number(uangFisikInput.value || 0),
                        catatan: catatanInput.value.trim() || null,
                        pin: tutupPin
                    })
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok && data.status === 'success') {
                    modal.classList.add('hidden');
                    if (window.showShiftReceiptData && data.receipt) {
                        window.showShiftReceiptData(data.receipt, data.redirect_to || "{{ route('login') }}");
                    } else {
                        window.location.href = data.redirect_to || "{{ route('login') }}";
                    }
                } else {
                    tutupSubmitting = false;
                    submitBtn.disabled = false;
                    tutupPin = '';
                    renderPinDots();
                    modalFeedback.textContent = data.message || 'PIN tidak sesuai. Silakan coba lagi.';
                    modalFeedback.className = 'rounded-xl p-3 text-sm font-semibold text-center bg-red-50 text-red-800 border border-red-200';
                }
            } catch {
                tutupSubmitting = false;
                submitBtn.disabled = false;
                tutupPin = '';
                renderPinDots();
                modalFeedback.textContent = 'Gagal terhubung ke server.';
                modalFeedback.className = 'rounded-xl p-3 text-sm font-semibold text-center bg-red-50 text-red-800 border border-red-200';
            }
        }

        function pushDigit(d) {
            if (tutupSubmitting || tutupPin.length >= 6) return;
            tutupPin += d;
            renderPinDots();
            modalFeedback.classList.add('hidden');
            if (tutupPin.length === 6) {
                setTimeout(executeTutupKasir, 180);
            }
        }

        function popDigit() {
            if (tutupSubmitting) return;
            tutupPin = tutupPin.slice(0, -1);
            renderPinDots();
        }

        document.querySelectorAll('.tutup-num-key').forEach(btn => {
            btn.addEventListener('click', () => pushDigit(btn.getAttribute('data-tutup-digit')));
        });
        document.getElementById('tutup-pin-back')?.addEventListener('click', popDigit);
        submitBtn?.addEventListener('click', executeTutupKasir);

        document.addEventListener('keydown', (e) => {
            if (!modal || modal.classList.contains('hidden')) return;
            if (e.key === 'Escape') { closeModal(); return; }
            if (pinStep.classList.contains('hidden')) return;
            if (e.key >= '0' && e.key <= '9') pushDigit(e.key);
            if (e.key === 'Backspace') popDigit();
            if (e.key === 'Enter') executeTutupKasir();
        });

        // Batalkan Transaksi Modal Logic (Headbar & Owner)
        const cancelModal = document.getElementById('cancel-tx-modal');
        const cancelSummary = document.getElementById('cancel-tx-summary');
        const cancelReason = document.getElementById('cancel-tx-reason');
        const cancelFeedback = document.getElementById('cancel-tx-feedback');
        const confirmCancelBtn = document.getElementById('confirm-cancel-tx-btn');
        const historyFeedback = document.getElementById('history-feedback');
        let pendingCancelTxId = null;

        function closeCancelModal() {
            cancelModal?.classList.add('hidden');
            pendingCancelTxId = null;
        }

        document.querySelectorAll('.open-cancel-tx-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                pendingCancelTxId = btn.getAttribute('data-tx-id');
                const code = btn.getAttribute('data-tx-code');
                const total = btn.getAttribute('data-tx-total');
                if (cancelSummary) {
                    cancelSummary.textContent = `${code} (${total})`;
                }
                if (cancelReason) cancelReason.value = '';
                cancelFeedback?.classList.add('hidden');
                if (confirmCancelBtn) {
                    confirmCancelBtn.disabled = false;
                    confirmCancelBtn.innerHTML = '<i class="bi bi-x-circle-fill" aria-hidden="true"></i><span>Ya, Batalkan</span>';
                }
                cancelModal?.classList.remove('hidden');
                cancelReason?.focus();
            });
        });

        document.getElementById('close-cancel-tx-modal')?.addEventListener('click', closeCancelModal);
        document.getElementById('abort-cancel-tx-btn')?.addEventListener('click', closeCancelModal);
        document.getElementById('cancel-tx-backdrop')?.addEventListener('click', closeCancelModal);

        confirmCancelBtn?.addEventListener('click', async () => {
            if (!pendingCancelTxId) return;
            confirmCancelBtn.disabled = true;
            confirmCancelBtn.textContent = 'Membatalkan...';
            cancelFeedback?.classList.add('hidden');

            try {
                const res = await fetch(`{{ url('/transaksi') }}/${pendingCancelTxId}/batal`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        alasan_batal: cancelReason ? cancelReason.value.trim() : ''
                    })
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok && data.status === 'success') {
                    closeCancelModal();
                    if (historyFeedback) {
                        historyFeedback.textContent = data.message || 'Transaksi berhasil dibatalkan.';
                        historyFeedback.className = 'rounded-xl p-3.5 text-sm font-medium bg-green-50 text-green-800 border border-green-200';
                    }
                    setTimeout(() => window.location.reload(), 650);
                } else {
                    if (cancelFeedback) {
                        cancelFeedback.textContent = data.message || 'Gagal membatalkan transaksi.';
                        cancelFeedback.className = 'rounded-xl p-3 text-xs font-semibold bg-red-50 text-red-800 border border-red-200';
                    }
                    confirmCancelBtn.disabled = false;
                    confirmCancelBtn.innerHTML = '<i class="bi bi-x-circle-fill" aria-hidden="true"></i><span>Ya, Batalkan</span>';
                }
            } catch {
                if (cancelFeedback) {
                    cancelFeedback.textContent = 'Gagal terhubung ke server.';
                    cancelFeedback.className = 'rounded-xl p-3 text-xs font-semibold bg-red-50 text-red-800 border border-red-200';
                }
                confirmCancelBtn.disabled = false;
                confirmCancelBtn.innerHTML = '<i class="bi bi-x-circle-fill" aria-hidden="true"></i><span>Ya, Batalkan</span>';
            }
        });
    })();
</script>
@endpush
