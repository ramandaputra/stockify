@extends('layouts.mor')

@section('title', 'Monitoring Bahan Baku & Restock | Satu.rasi')

@php
    $activeNav = 'stok.index';
    $isHeadbar = in_array(Auth::user()?->role, ['Owner', 'Headbar'], true);

    $kritisCount = $bahanBakus->filter(fn($b) => strtolower($b->satuan) === 'pcs' ? $b->stok_sekarang < 30 : $b->stok_sekarang < 200)->count();
    $tipisCount = $bahanBakus->filter(fn($b) => strtolower($b->satuan) === 'pcs' ? ($b->stok_sekarang >= 30 && $b->stok_sekarang < 75) : ($b->stok_sekarang >= 200 && $b->stok_sekarang < 500))->count();
    $terpakaiHariIniCount = $pemakaianHariIni->count();
@endphp

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-5 border-b border-mor-border">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-mor-ink">Monitoring Bahan Baku &amp; Restock</h1>
            <p class="text-sm text-mor-muted mt-1">Pantau sisa stok, pemakaian harian, dan tambah stok bahan baku.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            @if($isHeadbar)
                <button type="button"
                        id="open-add-bahan-btn"
                        class="mor-btn mor-btn-primary">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    <span>Tambah Bahan Baku</span>
                </button>
            @endif
            <div class="h-[44px] px-4 rounded-xl bg-white border border-mor-border text-sm font-semibold text-mor-ink inline-flex items-center gap-1.5">
                <i class="bi bi-calendar3 text-mor-blue" aria-hidden="true"></i>
                <span>{{ date('d M Y') }}</span>
            </div>
        </div>
    </div>

    @if(Auth::user()?->role === 'Headbar')
        <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-xl px-4 py-3 text-sm flex items-center gap-2.5">
            <i class="bi bi-hourglass-split text-amber-700 text-base shrink-0" aria-hidden="true"></i>
            <span>Penambahan, perubahan, restock, atau penghapusan bahan baku dari akun <strong>Headbar</strong> akan dikirim untuk persetujuan <strong>Owner</strong> terlebih dahulu.</span>
        </div>
    @endif

    <!-- Monitoring KPI Cards -->
    <section aria-label="Ringkasan status stok" class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
        <button type="button" data-quick-status="kritis" class="kpi-filter-btn text-left rounded-2xl p-4 border transition-all active:scale-[0.99] {{ $kritisCount > 0 ? 'bg-red-50 border-red-200 hover:border-red-400' : 'bg-white border-mor-border hover:border-mor-blue' }}">
            <div class="flex items-center justify-between text-xs font-bold {{ $kritisCount > 0 ? 'text-red-800' : 'text-mor-muted' }}">
                <span>Perlu Restock Segera</span>
                <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
            </div>
            <p class="font-mono text-2xl sm:text-3xl font-extrabold tabular-nums mt-2 {{ $kritisCount > 0 ? 'text-red-700' : 'text-mor-ink' }}">{{ $kritisCount }}</p>
            <p class="text-[11px] {{ $kritisCount > 0 ? 'text-red-800/80' : 'text-mor-muted' }} mt-1">Status Kritis (&lt;200g / &lt;30 pcs)</p>
        </button>

        <button type="button" data-quick-status="tipis" class="kpi-filter-btn text-left rounded-2xl p-4 border transition-all active:scale-[0.99] {{ $tipisCount > 0 ? 'bg-amber-50 border-amber-200 hover:border-amber-400' : 'bg-white border-mor-border hover:border-mor-blue' }}">
            <div class="flex items-center justify-between text-xs font-bold {{ $tipisCount > 0 ? 'text-amber-900' : 'text-mor-muted' }}">
                <span>Stok Menipis</span>
                <i class="bi bi-clock-history" aria-hidden="true"></i>
            </div>
            <p class="font-mono text-2xl sm:text-3xl font-extrabold tabular-nums mt-2 {{ $tipisCount > 0 ? 'text-amber-800' : 'text-mor-ink' }}">{{ $tipisCount }}</p>
            <p class="text-[11px] {{ $tipisCount > 0 ? 'text-amber-900/80' : 'text-mor-muted' }} mt-1">Siapkan restock (&lt;500g / &lt;75 pcs)</p>
        </button>

        <div class="bg-white border border-mor-border rounded-2xl p-4">
            <div class="flex items-center justify-between text-xs font-bold text-mor-muted">
                <span>Terpakai Hari Ini</span>
                <i class="bi bi-graph-down-arrow text-mor-blue" aria-hidden="true"></i>
            </div>
            <p class="font-mono text-2xl sm:text-3xl font-extrabold text-mor-blue tabular-nums mt-2">{{ $terpakaiHariIniCount }}</p>
            <p class="text-[11px] text-mor-muted mt-1">Jenis bahan terpotong dari POS</p>
        </div>

        <button type="button" data-quick-status="all" class="kpi-filter-btn text-left bg-mor-blue text-white rounded-2xl p-4 hover:bg-mor-dark transition-colors active:scale-[0.99]">
            <div class="flex items-center justify-between text-xs font-bold text-white/80">
                <span>Total Bahan Baku</span>
                <i class="bi bi-box-seam-fill" aria-hidden="true"></i>
            </div>
            <p class="font-mono text-2xl sm:text-3xl font-extrabold tabular-nums mt-2">{{ $bahanBakus->count() }}</p>
            <p class="text-[11px] text-white/80 mt-1">Klik untuk tampilkan semua</p>
        </button>
    </section>

    <div id="bahan-page-feedback" class="hidden rounded-xl p-3.5 text-sm font-medium" role="alert"></div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Column: Raw Material Stock Monitoring (7 cols) -->
        <section class="lg:col-span-7 bg-white border border-mor-border rounded-2xl overflow-hidden" aria-label="Daftar monitoring stok bahan baku">
            <div class="px-5 py-4 border-b border-mor-border bg-mor-mist space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-mor-ink">Daftar Sisa Stok Bahan Baku</h2>
                </div>
                <div class="flex flex-col sm:flex-row gap-2">
                    <div class="flex-1">
                        <label for="stok-search" class="sr-only">Cari bahan baku</label>
                        <input id="stok-search"
                               type="search"
                               placeholder="Cari nama bahan baku..."
                               class="w-full min-h-[44px] px-3 bg-white border border-mor-border rounded-xl text-sm text-mor-ink placeholder:text-mor-muted focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
                    </div>
                    <div>
                        <label for="stok-filter" class="sr-only">Filter status stok</label>
                        <select id="stok-filter" class="w-full sm:w-auto min-h-[44px] px-3 bg-white border border-mor-border rounded-xl text-sm font-semibold text-mor-ink focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
                            <option value="all">Semua Status</option>
                            <option value="kritis">Kritis</option>
                            <option value="tipis">Tipis</option>
                            <option value="aman">Aman</option>
                            <option value="used">Terpakai Hari Ini</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="p-4 space-y-2.5 max-h-[680px] overflow-y-auto mor-scroll" id="stok-list">
                @forelse($bahanBakus as $bb)
                    @php
                        $isPcs = strtolower($bb->satuan) === 'pcs';
                        $terpakai = (float) ($pemakaianHariIni[$bb->id] ?? 0);
                        $statusKey = $isPcs
                            ? ($bb->stok_sekarang < 30 ? 'kritis' : ($bb->stok_sekarang < 75 ? 'tipis' : 'aman'))
                            : ($bb->stok_sekarang < 200 ? 'kritis' : ($bb->stok_sekarang < 500 ? 'tipis' : 'aman'));
                        $statusLabel = $statusKey === 'kritis' ? 'Kritis' : ($statusKey === 'tipis' ? 'Tipis' : 'Aman');
                        $badgeClass = $statusKey === 'kritis'
                            ? 'bg-red-100 text-red-800 border border-red-200'
                            : ($statusKey === 'tipis'
                                ? 'bg-amber-100 text-amber-900 border border-amber-200'
                                : 'bg-green-50 text-green-800 border border-green-200');
                        $barColor = $statusKey === 'kritis' ? 'bg-red-600' : ($statusKey === 'tipis' ? 'bg-amber-500' : 'bg-green-600');
                        $safeTarget = $isPcs ? 200 : 1000;
                        $pct = min(100, max(4, round(($bb->stok_sekarang / $safeTarget) * 100)));
                    @endphp
                    <div class="stok-item p-3.5 rounded-xl border transition-colors {{ $statusKey === 'kritis' ? 'border-red-200 bg-red-50/30' : ($statusKey === 'tipis' ? 'border-amber-200 bg-amber-50/25' : 'border-mor-border bg-white hover:border-mor-blue/50') }}"
                         data-name="{{ strtolower($bb->nama_bahan) }}"
                         data-status="{{ $statusKey }}"
                         data-used="{{ $terpakai > 0 ? '1' : '0' }}">
                        <div class="flex flex-wrap items-center justify-between gap-2.5">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="text-sm font-bold text-mor-ink truncate">{{ $bb->nama_bahan }}</p>
                                    <span class="px-2 py-0.5 rounded text-[11px] font-bold {{ $badgeClass }}">{{ $statusLabel }}</span>
                                    @if($terpakai > 0)
                                        <span class="px-2 py-0.5 rounded bg-red-50 text-red-700 border border-red-200 font-mono text-[11px] font-bold tabular-nums">
                                            -{{ number_format($terpakai, $isPcs ? 0 : 1) }} {{ $bb->satuan }} hari ini
                                        </span>
                                    @endif
                                </div>
                                <div class="mt-1.5 flex items-center gap-3">
                                    <span class="font-mono text-sm font-extrabold text-mor-ink tabular-nums">
                                        {{ number_format($bb->stok_sekarang, $isPcs ? 0 : 1) }} <span class="font-sans text-xs font-medium text-mor-muted">{{ $bb->satuan }}</span>
                                    </span>
                                    <div class="flex-1 max-w-[160px] h-2 rounded-full bg-mor-mist overflow-hidden border border-mor-border/60" aria-hidden="true">
                                        <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $pct }}%"></div>
                                    </div>
                                </div>
                            </div>

                            @if($isHeadbar)
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button"
                                            class="restock-bahan-btn mor-btn mor-btn-soft text-xs px-3 min-h-[40px]"
                                            data-id="{{ $bb->id }}"
                                            data-nama="{{ $bb->nama_bahan }}"
                                            data-stok="{{ $bb->stok_sekarang }}"
                                            data-satuan="{{ $bb->satuan }}">
                                        <i class="bi bi-plus-circle-fill" aria-hidden="true"></i>
                                        <span>Restock</span>
                                    </button>
                                    <button type="button"
                                            class="edit-bahan-btn mor-btn-icon w-10 h-10 border border-mor-border bg-mor-mist text-mor-blue hover:bg-mor-tint hover:border-mor-blue"
                                            aria-label="Edit {{ $bb->nama_bahan }}"
                                            title="Edit Bahan"
                                            data-id="{{ $bb->id }}"
                                            data-nama="{{ $bb->nama_bahan }}"
                                            data-stok="{{ $bb->stok_sekarang }}"
                                            data-satuan="{{ $bb->satuan }}">
                                        <i class="bi bi-pencil-square text-sm" aria-hidden="true"></i>
                                    </button>
                                    <button type="button"
                                            class="delete-bahan-btn mor-btn-icon w-10 h-10 border border-mor-border bg-white text-red-700 hover:bg-red-50 hover:border-red-300"
                                            aria-label="Hapus {{ $bb->nama_bahan }}"
                                            title="Hapus Bahan"
                                            data-id="{{ $bb->id }}"
                                            data-nama="{{ $bb->nama_bahan }}">
                                        <i class="bi bi-trash3 text-sm" aria-hidden="true"></i>
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center">
                        <p class="text-sm font-semibold text-mor-ink">Belum ada bahan baku terdaftar</p>
                    </div>
                @endforelse
                <div id="stok-filter-empty" class="hidden py-8 text-center">
                    <p class="text-sm font-semibold text-mor-ink">Tidak ada bahan yang cocok</p>
                    <p class="text-xs text-mor-muted mt-1">Ubah kata kunci pencarian atau pilih filter status lain.</p>
                </div>
            </div>
        </section>

        <!-- Right Column: Tabbed Mutasi Bahan Baku & Log Transaksi POS (5 cols) -->
        <section class="lg:col-span-5 bg-white border border-mor-border rounded-2xl overflow-hidden" aria-label="Mutasi bahan baku dan transaksi">
            <div class="p-3 bg-mor-mist border-b border-mor-border grid grid-cols-2 gap-2" role="tablist">
                <button type="button"
                        role="tab"
                        aria-selected="true"
                        data-right-tab="mutasi"
                        class="right-tab-btn min-h-[42px] px-3 rounded-xl text-xs font-bold bg-mor-blue text-white transition-colors">
                    <i class="bi bi-arrow-left-right me-1" aria-hidden="true"></i>Mutasi Stok ({{ $stokLogs->count() }})
                </button>
                <button type="button"
                        role="tab"
                        aria-selected="false"
                        data-right-tab="transaksi"
                        class="right-tab-btn min-h-[42px] px-3 rounded-xl text-xs font-bold bg-white border border-mor-border text-mor-ink hover:border-mor-blue transition-colors">
                    <i class="bi bi-receipt me-1" aria-hidden="true"></i>Log POS ({{ $transaksis->count() }})
                </button>
            </div>

            <!-- Panel 1: Mutasi & Pengurangan Bahan Baku Real-Time -->
            <div id="panel-mutasi" class="p-4 space-y-2.5 max-h-[680px] overflow-y-auto mor-scroll">
                @forelse($stokLogs as $log)
                    @php
                        $isOut = $log->tipe === 'keluar';
                        $isIn = $log->tipe === 'masuk';
                        $sat = $log->bahanBaku->satuan ?? 'gram';
                        $dec = strtolower($sat) === 'pcs' ? 0 : 1;
                    @endphp
                    <article class="border border-mor-border rounded-xl p-3.5 text-xs space-y-1.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="font-bold text-mor-ink text-sm truncate">{{ $log->bahanBaku->nama_bahan ?? 'Bahan' }}</p>
                                <p class="text-mor-muted mt-0.5">{{ $log->keterangan }}</p>
                            </div>
                            <span class="shrink-0 font-mono font-extrabold px-2 py-0.5 rounded-md tabular-nums {{ $isOut ? 'bg-red-50 text-red-700 border border-red-200' : ($isIn ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-mor-tint text-mor-blue') }}">
                                {{ $isOut ? '-' : ($isIn ? '+' : '~') }}{{ number_format($log->jumlah, $dec) }} {{ $sat }}
                            </span>
                        </div>
                        <div class="pt-1.5 border-t border-mor-border/60 flex items-center justify-between text-[11px] text-mor-muted font-mono tabular-nums">
                            <span>Sisa: {{ number_format($log->stok_sebelum, $dec) }} &rarr; <strong class="text-mor-ink">{{ number_format($log->stok_sesudah, $dec) }} {{ $sat }}</strong></span>
                            <span>{{ $log->created_at->format('d M, H:i') }}</span>
                        </div>
                    </article>
                @empty
                    <div class="py-12 px-4 text-center border border-dashed border-mor-border rounded-xl bg-mor-mist">
                        <p class="text-sm font-semibold text-mor-ink">Belum ada mutasi stok tercatat</p>
                        <p class="text-xs text-mor-muted mt-1">Setiap penjualan di Kasir POS atau Restock oleh Headbar akan tercatat otomatis di sini.</p>
                    </div>
                @endforelse
            </div>

            <!-- Panel 2: Log Transaksi POS -->
            <div id="panel-transaksi" class="hidden p-4 space-y-3 max-h-[680px] overflow-y-auto mor-scroll">
                @forelse($transaksis as $tx)
                    <article class="border border-mor-border rounded-xl overflow-hidden">
                        <div class="px-4 py-2.5 bg-mor-mist border-b border-mor-border flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="font-mono text-xs font-bold text-mor-blue">#INV-{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}</p>
                                <p class="text-xs font-bold text-mor-ink">{{ $tx->kasir->name ?? 'Kasir' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-mono text-[11px] text-mor-muted tabular-nums">{{ $tx->created_at->format('d M, H:i') }} WIB</p>
                                <span class="inline-block px-2 py-0.5 rounded bg-mor-tint text-mor-blue text-[11px] font-bold">{{ $tx->metode_pembayaran }}</span>
                            </div>
                        </div>
                        <div class="p-3.5 space-y-1.5">
                            @foreach($tx->details as $dt)
                                <div class="flex justify-between gap-2 text-xs">
                                    <span class="text-mor-muted">{{ $dt->menu->nama_menu ?? 'Menu' }} &times; {{ $dt->qty }}</span>
                                    <span class="font-mono text-mor-ink tabular-nums">Rp {{ number_format(($dt->menu->harga_jual ?? 0) * $dt->qty, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                            <div class="pt-2 mt-1.5 border-t border-dashed border-mor-border flex justify-between items-center font-bold">
                                <span class="font-mono text-sm text-mor-blue tabular-nums">Rp {{ number_format($tx->total_bayar, 0, ',', '.') }}</span>
                                <button type="button"
                                        onclick="window.openInvoiceModal({{ $tx->id }})"
                                        aria-label="Cetak Invoice #INV-{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}"
                                        title="Cetak Invoice"
                                        class="mor-btn-icon w-9 h-9 bg-mor-tint text-mor-blue border border-mor-blue/20 hover:bg-mor-blue hover:text-white">
                                    <i class="bi bi-printer-fill text-sm" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="py-10 text-center text-sm text-mor-muted">Belum ada transaksi POS tercatat.</div>
                @endforelse
            </div>
        </section>
    </div>
</div>

@if($isHeadbar)
<!-- Modal Restock Cepat -->
<div id="restock-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="restock-modal-title">
    <div id="restock-modal-backdrop" class="fixed inset-0 bg-mor-ink/50"></div>
    <div class="relative bg-white border border-mor-border rounded-2xl p-6 w-full max-w-md shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 id="restock-modal-title" class="text-lg font-bold text-mor-ink">Restock Bahan Baku</h2>
                <p id="restock-bahan-name" class="text-xs font-semibold text-mor-blue mt-0.5"></p>
            </div>
            <button type="button" id="close-restock-modal" aria-label="Tutup form restock" class="mor-btn-icon bg-mor-mist border border-mor-border text-mor-muted hover:border-mor-blue">
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>
        </div>

        <form id="restock-form" class="space-y-4">
            <input type="hidden" id="restock-id" value="">
            <div class="bg-mor-mist border border-mor-border rounded-xl p-3 flex justify-between text-xs">
                <span class="text-mor-muted">Stok Saat Ini</span>
                <span id="restock-current" class="font-mono font-bold text-mor-ink tabular-nums">0</span>
            </div>

            <div>
                <label for="restock-qty" class="block text-xs font-semibold text-mor-muted mb-1">Jumlah Tambah (<span id="restock-satuan-label">gram</span>)</label>
                <input id="restock-qty"
                       type="number"
                       step="0.01"
                       min="0.01"
                       required
                       placeholder="Masukkan jumlah restock"
                       class="w-full min-h-[44px] px-3.5 bg-mor-mist border border-mor-border rounded-xl font-mono text-sm font-bold text-mor-ink tabular-nums focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
                <div id="restock-presets" class="grid grid-cols-4 gap-2 mt-2"></div>
            </div>

            <div>
                <label for="restock-catatan" class="block text-xs font-semibold text-mor-muted mb-1">Catatan Restock (Opsional)</label>
                <input id="restock-catatan"
                       type="text"
                       maxlength="200"
                       placeholder="Contoh: Belanja supplier pagi"
                       class="w-full min-h-[44px] px-3.5 bg-mor-mist border border-mor-border rounded-xl text-sm text-mor-ink focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
            </div>

            <div class="bg-green-50 border border-green-200 rounded-xl p-3 flex justify-between text-xs text-green-900">
                <span>Estimasi Stok Setelah Restock</span>
                <span id="restock-after-preview" class="font-mono font-extrabold tabular-nums">0</span>
            </div>

            <div id="restock-modal-feedback" class="hidden rounded-xl p-3 text-sm font-medium" role="alert"></div>

            <div class="pt-2 grid grid-cols-2 gap-2.5">
                <button type="button" id="cancel-restock-modal" class="mor-btn mor-btn-secondary">Batal</button>
                <button type="submit" id="submit-restock-btn" class="mor-btn mor-btn-primary">Simpan Restock</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal CRUD Bahan Baku (Tambah / Edit) -->
<div id="bahan-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="bahan-modal-title">
    <div id="bahan-modal-backdrop" class="fixed inset-0 bg-mor-ink/50"></div>
    <div class="relative bg-white border border-mor-border rounded-2xl p-6 w-full max-w-md shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <h2 id="bahan-modal-title" class="text-lg font-bold text-mor-ink">Tambah Bahan Baku</h2>
            <button type="button" id="close-bahan-modal" aria-label="Tutup form" class="mor-btn-icon bg-mor-mist border border-mor-border text-mor-muted hover:border-mor-blue">
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>
        </div>

        <form id="bahan-form" class="space-y-4">
            <input type="hidden" id="bahan-id" value="">
            <div>
                <label for="bahan-nama" class="block text-xs font-semibold text-mor-muted mb-1">Nama Bahan Baku</label>
                <input id="bahan-nama"
                       type="text"
                       required
                       maxlength="100"
                       placeholder="Contoh: Oat Milk"
                       class="w-full min-h-[44px] px-3.5 bg-mor-mist border border-mor-border rounded-xl text-sm text-mor-ink focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="bahan-stok" class="block text-xs font-semibold text-mor-muted mb-1">Jumlah Stok</label>
                    <input id="bahan-stok"
                           type="number"
                           step="0.01"
                           min="0"
                           required
                           placeholder="1000"
                           class="w-full min-h-[44px] px-3.5 bg-mor-mist border border-mor-border rounded-xl font-mono text-sm text-mor-ink tabular-nums focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
                </div>
                <div>
                    <label for="bahan-satuan" class="block text-xs font-semibold text-mor-muted mb-1">Satuan</label>
                    <select id="bahan-satuan"
                            required
                            class="w-full min-h-[44px] px-3.5 bg-mor-mist border border-mor-border rounded-xl text-sm font-semibold text-mor-ink focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
                        <option value="gram" selected>gram (Bahan Baku)</option>
                        <option value="pcs">pcs (Khusus Cup)</option>
                    </select>
                </div>
            </div>

            <div id="bahan-modal-feedback" class="hidden rounded-xl p-3 text-sm font-medium" role="alert"></div>

            <div class="pt-2 grid grid-cols-2 gap-2.5">
                <button type="button" id="cancel-bahan-modal" class="mor-btn mor-btn-secondary">Batal</button>
                <button type="submit" id="save-bahan-btn" class="mor-btn mor-btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    (function () {
        const searchEl = document.getElementById('stok-search');
        const filterEl = document.getElementById('stok-filter');
        const items = document.querySelectorAll('.stok-item');
        const emptyEl = document.getElementById('stok-filter-empty');

        function applyFilter() {
            const q = (searchEl?.value || '').trim().toLowerCase();
            const status = filterEl?.value || 'all';
            let shown = 0;
            items.forEach(el => {
                const matchName = el.getAttribute('data-name').includes(q);
                const matchStatus = status === 'all'
                    || (status === 'used' && el.getAttribute('data-used') === '1')
                    || el.getAttribute('data-status') === status;
                const visible = matchName && matchStatus;
                el.classList.toggle('hidden', !visible);
                if (visible) shown++;
            });
            if (emptyEl && items.length > 0) {
                emptyEl.classList.toggle('hidden', shown > 0);
            }
        }

        if (searchEl) searchEl.addEventListener('input', applyFilter);
        if (filterEl) filterEl.addEventListener('change', applyFilter);

        document.querySelectorAll('.kpi-filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                if (filterEl) {
                    filterEl.value = btn.getAttribute('data-quick-status');
                    applyFilter();
                }
            });
        });

        // Right panel tabs (Mutasi Stok vs Log POS)
        const rightTabs = document.querySelectorAll('.right-tab-btn');
        const panelMutasi = document.getElementById('panel-mutasi');
        const panelTransaksi = document.getElementById('panel-transaksi');
        rightTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const target = tab.getAttribute('data-right-tab');
                rightTabs.forEach(t => {
                    const active = t === tab;
                    t.setAttribute('aria-selected', active ? 'true' : 'false');
                    t.classList.toggle('bg-mor-blue', active);
                    t.classList.toggle('text-white', active);
                    t.classList.toggle('bg-white', !active);
                    t.classList.toggle('text-mor-ink', !active);
                    t.classList.toggle('border', !active);
                    t.classList.toggle('border-mor-border', !active);
                });
                panelMutasi.classList.toggle('hidden', target !== 'mutasi');
                panelTransaksi.classList.toggle('hidden', target !== 'transaksi');
            });
        });

        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const pageFeedback = document.getElementById('bahan-page-feedback');

        function showBanner(el, type, msg) {
            el.textContent = msg;
            el.classList.remove('hidden', 'bg-green-50', 'text-green-800', 'border', 'border-green-200', 'bg-red-50', 'text-red-800', 'border-red-200');
            if (type === 'success') {
                el.classList.add('bg-green-50', 'text-green-800', 'border', 'border-green-200');
            } else {
                el.classList.add('bg-red-50', 'text-red-800', 'border', 'border-red-200');
            }
        }

        // Restock Modal Logic
        const restockModal = document.getElementById('restock-modal');
        const restockForm = document.getElementById('restock-form');
        const restockIdInput = document.getElementById('restock-id');
        const restockQtyInput = document.getElementById('restock-qty');
        const restockCatatanInput = document.getElementById('restock-catatan');
        const restockPresets = document.getElementById('restock-presets');
        const restockAfterPreview = document.getElementById('restock-after-preview');
        const restockFeedback = document.getElementById('restock-modal-feedback');
        const submitRestockBtn = document.getElementById('submit-restock-btn');
        let restockBaseStok = 0;
        let restockSatuan = 'gram';

        function updateRestockPreview() {
            const tambah = Number(restockQtyInput?.value || 0);
            const after = restockBaseStok + tambah;
            if (restockAfterPreview) {
                restockAfterPreview.textContent = `${after.toLocaleString('id-ID')} ${restockSatuan}`;
            }
        }

        function closeRestockModal() {
            restockModal?.classList.add('hidden');
        }

        document.querySelectorAll('.restock-bahan-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                restockIdInput.value = btn.getAttribute('data-id');
                const nama = btn.getAttribute('data-nama');
                restockBaseStok = Number(btn.getAttribute('data-stok') || 0);
                restockSatuan = btn.getAttribute('data-satuan') || 'gram';

                document.getElementById('restock-bahan-name').textContent = nama;
                document.getElementById('restock-current').textContent = `${restockBaseStok.toLocaleString('id-ID')} ${restockSatuan}`;
                document.getElementById('restock-satuan-label').textContent = restockSatuan;
                restockQtyInput.value = '';
                restockCatatanInput.value = '';
                restockFeedback.classList.add('hidden');

                const presets = restockSatuan === 'pcs' ? [50, 100, 200, 500] : [500, 1000, 2000, 5000];
                restockPresets.innerHTML = presets.map(v => `
                    <button type="button" data-rpreset="${v}" class="rpreset-btn min-h-[38px] rounded-lg bg-mor-mist border border-mor-border font-mono text-xs font-bold text-mor-ink hover:border-mor-blue hover:text-mor-blue transition-colors">
                        +${v}
                    </button>
                `).join('');
                restockPresets.querySelectorAll('.rpreset-btn').forEach(pb => {
                    pb.addEventListener('click', () => {
                        restockQtyInput.value = pb.getAttribute('data-rpreset');
                        updateRestockPreview();
                    });
                });

                updateRestockPreview();
                restockModal.classList.remove('hidden');
                restockQtyInput.focus();
            });
        });

        restockQtyInput?.addEventListener('input', updateRestockPreview);
        document.getElementById('close-restock-modal')?.addEventListener('click', closeRestockModal);
        document.getElementById('cancel-restock-modal')?.addEventListener('click', closeRestockModal);
        document.getElementById('restock-modal-backdrop')?.addEventListener('click', closeRestockModal);

        restockForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            submitRestockBtn.disabled = true;
            submitRestockBtn.textContent = 'Menyimpan...';
            restockFeedback.classList.add('hidden');

            try {
                const res = await fetch(`{{ url('/stok/bahan') }}/${restockIdInput.value}/restock`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({
                        jumlah_tambah: Number(restockQtyInput.value),
                        catatan: restockCatatanInput.value.trim() || null
                    })
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok && data.status === 'success') {
                    closeRestockModal();
                    showBanner(pageFeedback, 'success', data.message || 'Restock berhasil dicatat.');
                    setTimeout(() => window.location.reload(), 600);
                } else {
                    showBanner(restockFeedback, 'error', data.message || 'Gagal mencatat restock.');
                    submitRestockBtn.disabled = false;
                    submitRestockBtn.textContent = 'Simpan Restock';
                }
            } catch {
                showBanner(restockFeedback, 'error', 'Gagal terhubung ke server.');
                submitRestockBtn.disabled = false;
                submitRestockBtn.textContent = 'Simpan Restock';
            }
        });

        // CRUD Bahan Baku Modal Logic
        const modal = document.getElementById('bahan-modal');
        if (!modal) return;

        const titleEl = document.getElementById('bahan-modal-title');
        const form = document.getElementById('bahan-form');
        const idInput = document.getElementById('bahan-id');
        const namaInput = document.getElementById('bahan-nama');
        const stokInput = document.getElementById('bahan-stok');
        const satuanInput = document.getElementById('bahan-satuan');
        const saveBtn = document.getElementById('save-bahan-btn');
        const modalFeedback = document.getElementById('bahan-modal-feedback');

        function openModal(mode, data = null) {
            modalFeedback.classList.add('hidden');
            if (mode === 'edit' && data) {
                titleEl.textContent = 'Edit Bahan Baku';
                idInput.value = data.id;
                namaInput.value = data.nama;
                stokInput.value = data.stok;
                satuanInput.value = data.satuan;
                saveBtn.textContent = 'Simpan Perubahan';
            } else {
                titleEl.textContent = 'Tambah Bahan Baku';
                idInput.value = '';
                form.reset();
                satuanInput.value = 'gram';
                saveBtn.textContent = 'Simpan';
            }
            modal.classList.remove('hidden');
            namaInput.focus();
        }

        function closeModal() {
            modal.classList.add('hidden');
        }

        document.getElementById('open-add-bahan-btn')?.addEventListener('click', () => openModal('create'));
        document.getElementById('close-bahan-modal')?.addEventListener('click', closeModal);
        document.getElementById('cancel-bahan-modal')?.addEventListener('click', closeModal);
        document.getElementById('bahan-modal-backdrop')?.addEventListener('click', closeModal);

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                if (restockModal && !restockModal.classList.contains('hidden')) closeRestockModal();
                if (!modal.classList.contains('hidden')) closeModal();
            }
        });

        document.querySelectorAll('.edit-bahan-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                openModal('edit', {
                    id: btn.getAttribute('data-id'),
                    nama: btn.getAttribute('data-nama'),
                    stok: btn.getAttribute('data-stok'),
                    satuan: btn.getAttribute('data-satuan'),
                });
            });
        });

        document.querySelectorAll('.delete-bahan-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                const id = btn.getAttribute('data-id');
                const nama = btn.getAttribute('data-nama');
                if (!confirm(`Hapus bahan baku "${nama}"?`)) return;

                btn.disabled = true;
                try {
                    const res = await fetch(`{{ url('/stok/bahan') }}/${id}`, {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
                    });
                    const data = await res.json().catch(() => ({}));
                    if (res.ok && data.status === 'success') {
                        showBanner(pageFeedback, 'success', data.message || 'Bahan baku berhasil dihapus.');
                        setTimeout(() => window.location.reload(), 600);
                    } else {
                        showBanner(pageFeedback, 'error', data.message || 'Gagal menghapus bahan baku.');
                        btn.disabled = false;
                    }
                } catch {
                    showBanner(pageFeedback, 'error', 'Gagal terhubung ke server.');
                    btn.disabled = false;
                }
            });
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const editId = idInput.value;
            const url = editId ? `{{ url('/stok/bahan') }}/${editId}` : "{{ route('bahan.store') }}";
            const method = editId ? 'PUT' : 'POST';

            saveBtn.disabled = true;
            saveBtn.textContent = 'Menyimpan...';

            try {
                const res = await fetch(url, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({
                        nama_bahan: namaInput.value.trim(),
                        stok_sekarang: Number(stokInput.value),
                        satuan: satuanInput.value.trim()
                    })
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok && data.status === 'success') {
                    closeModal();
                    showBanner(pageFeedback, 'success', data.message || 'Data bahan baku tersimpan.');
                    setTimeout(() => window.location.reload(), 600);
                } else {
                    showBanner(modalFeedback, 'error', data.message || 'Periksa kembali input Anda.');
                    saveBtn.disabled = false;
                    saveBtn.textContent = editId ? 'Simpan Perubahan' : 'Simpan';
                }
            } catch {
                showBanner(modalFeedback, 'error', 'Gagal terhubung ke server.');
                saveBtn.disabled = false;
                saveBtn.textContent = editId ? 'Simpan Perubahan' : 'Simpan';
            }
        });
    })();
</script>
@endpush
