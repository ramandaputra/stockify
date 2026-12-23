@extends('layouts.mor')

@section('title', 'Kasir POS | Satu.rasi')
@section('main_class', 'w-full px-4 sm:px-6 lg:px-8 py-6')

@php $activeNav = 'kasir.index'; @endphp

@section('content')
<div class="max-w-[1440px] mx-auto">
    <!-- Page Header -->
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 pb-5 mb-6 border-b border-mor-border">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-mor-ink">Kasir POS</h1>
                @if(isset($shiftSummary))
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold {{ $shiftSummary['shift'] === 'Shift Pagi' ? 'bg-mor-tint text-mor-blue' : 'bg-mor-deep text-white' }}">
                        <i class="bi {{ $shiftSummary['shift'] === 'Shift Pagi' ? 'bi-sun-fill' : 'bi-moon-stars-fill' }}" aria-hidden="true"></i>
                        <span>{{ $shiftSummary['shift'] }} ({{ $shiftSummary['shift'] === 'Shift Pagi' ? '08.00 - 16.00' : '16.00 - 23.00' }} WIB)</span>
                    </span>
                    @if($shiftSummary['buka_kasir'])
                        <button type="button"
                                onclick="window.openShiftReceiptModal('buka', {{ $shiftSummary['buka_kasir']->id }})"
                                title="Cetak Struk Buka Kasir"
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold bg-green-50 border border-green-200 text-green-800 hover:bg-green-100 font-mono tabular-nums transition-colors">
                            <i class="bi bi-cash-stack" aria-hidden="true"></i>
                            <span>Kas Awal: Rp {{ number_format($shiftSummary['kas_awal'], 0, ',', '.') }}</span>
                            <i class="bi bi-printer-fill text-[11px] ms-0.5" aria-hidden="true"></i>
                        </button>
                    @endif
                @endif
            </div>
            <p class="text-sm text-mor-muted mt-1">Pilih menu untuk ditambahkan ke pesanan. Stok bahan baku terpotong otomatis saat transaksi dikonfirmasi.</p>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-end gap-2.5">
            <div class="w-full sm:w-64">
                <label for="menu-search" class="block text-xs font-semibold text-mor-muted mb-1">Cari Menu</label>
                <div class="relative">
                    <i class="bi bi-search text-mor-muted text-base absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true"></i>
                    <input id="menu-search"
                           type="search"
                           placeholder="Ketik nama menu..."
                           class="w-full min-h-[44px] pl-10 pr-3 bg-white border border-mor-border rounded-xl text-sm text-mor-ink placeholder:text-mor-muted focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('history.index') }}" class="mor-btn mor-btn-secondary text-xs px-3.5">
                    <i class="bi bi-receipt-cutoff text-sm" aria-hidden="true"></i>
                    <span>History</span>
                </a>
                @if(isset($shiftSummary) && !$shiftSummary['buka_kasir'] && !$shiftSummary['sudah_tutup'])
                    <button type="button"
                            id="pos-buka-kasir-btn"
                            class="mor-btn mor-btn-primary text-xs px-4">
                        <i class="bi bi-unlock-fill text-sm" aria-hidden="true"></i>
                        <span>Buka Kasir</span>
                    </button>
                @elseif(isset($shiftSummary) && $shiftSummary['buka_kasir'] && !$shiftSummary['sudah_tutup'])
                    <button type="button"
                            id="pos-tutup-kasir-btn"
                            aria-label="Tutup Kasir"
                            title="Tutup Kasir"
                            class="mor-btn-icon bg-mor-blue text-white border border-mor-blue hover:bg-mor-dark shadow-sm">
                        <i class="bi bi-lock-fill text-base" aria-hidden="true"></i>
                    </button>
                @elseif(isset($shiftSummary) && $shiftSummary['sudah_tutup'])
                    <span class="min-h-[44px] px-3.5 rounded-xl bg-green-50 border border-green-200 text-green-800 text-xs font-bold inline-flex items-center gap-1.5 whitespace-nowrap">
                        <i class="bi bi-lock-fill text-sm" aria-hidden="true"></i>
                        <span>Shift Ditutup</span>
                    </span>
                @endif
            </div>
        </div>
    </div>

    @if(isset($shiftSummary) && !$shiftSummary['buka_kasir'] && !$shiftSummary['sudah_tutup'])
        <div class="mb-6 bg-mor-tint border border-mor-blue/30 text-mor-ink rounded-xl px-4 py-3 text-sm flex flex-wrap items-center justify-between gap-2">
            <span>
                <i class="bi bi-cash-stack text-mor-blue me-1.5" aria-hidden="true"></i>
                <strong>{{ $shiftSummary['shift'] }}</strong> belum dibuka. Masukkan jumlah <strong>Kas Awal</strong> terlebih dahulu sebelum mencatat transaksi.
            </span>
            <button type="button" id="banner-buka-kasir-btn" class="mor-btn mor-btn-primary text-xs px-4">
                Input Kas Awal
            </button>
        </div>
    @elseif(isset($shiftSummary) && $shiftSummary['sudah_tutup'])
        <div class="mb-6 bg-amber-50 border border-amber-200 text-amber-900 rounded-xl px-4 py-3 text-sm flex flex-wrap items-center justify-between gap-2">
            <span>
                <i class="bi bi-lock-fill me-1.5" aria-hidden="true"></i>
                <strong>{{ $shiftSummary['shift'] }}</strong> hari ini sudah dilakukan Tutup Kasir pada {{ $shiftSummary['sudah_tutup']->waktu_tutup->format('H:i') }} WIB.
            </span>
            <a href="{{ route('history.index') }}" class="font-bold underline">Lihat Rekap History</a>
        </div>
    @endif

    <!-- Main POS Grid: Menu (Left) + Order Cart (Right) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <!-- Menu Catalog -->
        <section class="lg:col-span-7 2xl:col-span-8 space-y-4" aria-label="Daftar menu">
            @if($menus->isEmpty())
                <div class="bg-white border border-mor-border rounded-2xl p-8 text-center">
                    <div class="w-12 h-12 rounded-xl bg-mor-tint text-mor-blue flex items-center justify-center mx-auto mb-3">
                        <i class="bi bi-cup-hot text-xl" aria-hidden="true"></i>
                    </div>
                    <h2 class="text-lg font-bold text-mor-ink">Belum ada menu tersedia</h2>
                    <p class="text-sm text-mor-muted mt-1 max-w-md mx-auto">Tambahkan menu beserta takaran resepnya terlebih dahulu agar kasir bisa mencatat transaksi.</p>
                    <a href="{{ route('resep.index') }}" class="mt-4 inline-flex items-center gap-2 min-h-[44px] px-5 rounded-xl bg-mor-blue text-white text-sm font-semibold hover:bg-mor-dark transition-colors">
                        <i class="bi bi-plus-lg text-sm" aria-hidden="true"></i>
                        <span>Buat Menu &amp; Resep</span>
                    </a>
                </div>
            @else
                @php
                    $categoryOrder = ['Filter', 'Classic', 'Coffee Milk', 'Non Coffee', 'Choco Variations', 'Matcha Variations', 'Refreshment Drinks', 'Main Course', 'Snacks', 'Desserts'];
                    $existingCategories = $menus->pluck('kategori')->filter()->unique()->values()->all();
                    $categories = array_values(array_unique(array_merge(
                        array_intersect($categoryOrder, $existingCategories),
                        array_diff($existingCategories, $categoryOrder)
                    )));
                @endphp

                <!-- Category Filter Tabs -->
                <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter kategori menu">
                    <button type="button"
                            role="tab"
                            aria-selected="true"
                            data-category="all"
                            class="category-tab min-h-[44px] px-4 rounded-xl text-xs font-bold border bg-mor-blue text-white border-mor-blue transition-colors">
                        Semua ({{ $menus->count() }})
                    </button>
                    @foreach($categories as $cat)
                        <button type="button"
                                role="tab"
                                aria-selected="false"
                                data-category="{{ $cat }}"
                                class="category-tab min-h-[44px] px-4 rounded-xl text-xs font-bold border bg-white text-mor-ink border-mor-border hover:border-mor-blue hover:text-mor-blue transition-colors">
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>

                <div id="menu-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($menus as $menu)
                        <button type="button"
                                data-menu-id="{{ $menu->id }}"
                                data-menu-name="{{ $menu->nama_menu }}"
                                data-menu-category="{{ $menu->kategori ?? 'Coffee' }}"
                                data-menu-price="{{ (int) $menu->harga_jual }}"
                                class="menu-item-btn group text-left bg-white border border-mor-border rounded-2xl overflow-hidden hover:border-mor-blue hover:shadow-sm active:bg-mor-tint/40 transition-all flex flex-col">
                            <div class="relative w-full aspect-[16/10] bg-mor-mist overflow-hidden border-b border-mor-border/70">
                                @if($menu->gambar)
                                    <img src="{{ $menu->gambar }}"
                                         alt="{{ $menu->nama_menu }}"
                                         width="480"
                                         height="320"
                                         loading="lazy"
                                         onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                                         class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-200">
                                    <div class="hidden w-full h-full flex items-center justify-center bg-mor-tint/60 text-mor-blue">
                                        <i class="bi bi-cup-hot text-3xl" aria-hidden="true"></i>
                                    </div>
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-mor-tint/60 text-mor-blue">
                                        <i class="bi bi-cup-hot text-3xl" aria-hidden="true"></i>
                                    </div>
                                @endif
                                @if($menu->is_recommended)
                                    <span class="absolute top-2.5 left-2.5 inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-mor-blue text-white text-[11px] font-bold shadow-sm">
                                        <i class="bi bi-hand-thumbs-up-fill text-[10px]" aria-hidden="true"></i>
                                        <span>Favorit</span>
                                    </span>
                                @endif
                                @if($menu->ukuran)
                                    <span class="absolute top-2.5 right-2.5 inline-flex items-center justify-center min-w-[26px] h-[26px] px-1.5 rounded-lg bg-white text-mor-blue border border-mor-border font-mono text-xs font-extrabold shadow-sm">
                                        {{ $menu->ukuran }}
                                    </span>
                                @endif
                            </div>
                            <div class="p-3.5 flex-1 flex flex-col justify-between">
                                <div>
                                    <span class="text-[11px] font-semibold text-mor-muted">{{ $menu->kategori ?? 'Coffee' }}</span>
                                    <h2 class="text-sm sm:text-base font-bold text-mor-ink leading-snug mt-0.5">{{ $menu->nama_menu }}</h2>
                                </div>
                                <div class="mt-3 pt-2.5 border-t border-mor-border/70 flex items-center justify-between">
                                    <span class="font-mono font-bold text-base text-mor-blue tabular-nums">
                                        Rp {{ number_format($menu->harga_jual, 0, ',', '.') }}
                                    </span>
                                    <div class="flex items-center gap-1.5">
                                        <span class="menu-qty-badge hidden px-2 py-1 rounded-lg bg-mor-blue text-white font-mono text-xs font-extrabold tabular-nums">0x</span>
                                        <span class="w-8 h-8 rounded-lg bg-mor-tint text-mor-blue group-hover:bg-mor-blue group-hover:text-white flex items-center justify-center shrink-0 transition-colors" aria-hidden="true">
                                            <i class="bi bi-plus-lg text-sm"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </button>
                    @endforeach
                </div>

                <div id="menu-search-empty" class="hidden bg-white border border-mor-border rounded-2xl p-8 text-center">
                    <h2 class="text-base font-bold text-mor-ink">Menu tidak ditemukan</h2>
                    <p class="text-sm text-mor-muted mt-1">Tidak ada menu yang cocok dengan filter atau pencarian tersebut.</p>
                </div>
            @endif
        </section>

        <!-- Order Summary / Cart (Fits viewport cleanly, never cuts off cash payment) -->
        <aside id="order-cart-panel" class="lg:col-span-5 2xl:col-span-4 bg-white border border-mor-border rounded-2xl overflow-hidden lg:sticky lg:top-4 lg:max-h-[calc(100vh-2rem)] flex flex-col shadow-sm" aria-label="Keranjang pesanan">
            <!-- Pinned Cart Header -->
            <div class="shrink-0 px-4 py-3.5 bg-mor-blue text-white flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold leading-tight">Pesanan Saat Ini</h2>
                    <p class="text-xs text-white/80 mt-0.5">Kasir: {{ Auth::user()->name ?? 'Tim Satu.rasi' }}</p>
                </div>
                <button type="button"
                        id="clear-cart-btn"
                        aria-label="Kosongkan keranjang"
                        class="min-h-[40px] px-3 rounded-lg bg-white/15 hover:bg-white/25 text-white text-xs font-bold transition-colors">
                    Reset
                </button>
            </div>

            <!-- Scrollable Cart Body (Items + Payment Options + Cash Calculator) -->
            <div class="flex-1 min-h-0 overflow-y-auto mor-scroll">
                <!-- Cart Items -->
                <div id="cart-items" class="px-4 py-2 divide-y divide-mor-border">
                    <div id="cart-empty" class="py-6 text-center">
                        <p class="text-sm font-semibold text-mor-ink">Keranjang masih kosong</p>
                        <p class="text-xs text-mor-muted mt-1">Klik salah satu menu di samping untuk mulai mencatat pesanan.</p>
                    </div>
                </div>

                <!-- Payment Methods & Cash Calculator -->
                <div class="p-4 bg-mor-mist/70 border-t border-mor-border space-y-3.5">
                    <!-- Tipe Pesanan (Dine In / Take Away) -->
                    <div>
                        <p class="text-xs font-bold text-mor-muted mb-2">Tipe Pesanan</p>
                        <div class="grid grid-cols-2 gap-1.5" role="radiogroup" aria-label="Tipe pesanan">
                            <button type="button"
                                    role="radio"
                                    aria-checked="true"
                                    data-order-type="Dine In"
                                    class="order-type-btn min-h-[42px] px-3 rounded-xl text-xs font-bold border inline-flex items-center justify-center gap-1.5 transition-all active:scale-[0.98] bg-mor-blue text-white border-mor-blue shadow-sm">
                                <i class="bi bi-cup-straw text-sm" aria-hidden="true"></i>
                                <span>Dine In</span>
                            </button>
                            <button type="button"
                                    role="radio"
                                    aria-checked="false"
                                    data-order-type="Take Away"
                                    class="order-type-btn min-h-[42px] px-3 rounded-xl text-xs font-bold border inline-flex items-center justify-center gap-1.5 transition-all active:scale-[0.98] bg-white text-mor-ink border-mor-border hover:border-mor-blue hover:text-mor-blue">
                                <i class="bi bi-bag-fill text-sm" aria-hidden="true"></i>
                                <span>Take Away</span>
                            </button>
                        </div>
                    </div>

                    <!-- Payment Methods -->
                    <div>
                        <p class="text-xs font-bold text-mor-muted mb-2">Metode Pembayaran</p>
                        <div class="grid grid-cols-3 gap-1.5" role="radiogroup" aria-label="Metode pembayaran">
                            @foreach(['Tunai', 'Debit', 'Transfer', 'Gofood', 'Grab', 'Shopee Food'] as $index => $method)
                                <button type="button"
                                        role="radio"
                                        aria-checked="{{ $index === 0 ? 'true' : 'false' }}"
                                        data-payment="{{ $method }}"
                                        class="payment-btn min-h-[42px] px-2 rounded-xl text-xs font-bold border whitespace-nowrap transition-all active:scale-[0.98] {{ $index === 0 ? 'bg-mor-blue text-white border-mor-blue shadow-sm' : 'bg-white text-mor-ink border-mor-border hover:border-mor-blue hover:text-mor-blue' }}">
                                    {{ $method }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Cash Calculator (Visible for Tunai) -->
                    <div id="cash-section" class="bg-white border border-mor-border rounded-xl p-3 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <label for="cash-received" class="text-xs font-bold text-mor-ink">Uang Diterima (Tunai)</label>
                            <button type="button" id="open-keypad-btn" class="inline-flex items-center gap-1.5 min-h-[34px] px-2.5 rounded-lg bg-mor-mist border border-mor-border text-xs font-bold text-mor-blue hover:border-mor-blue hover:bg-mor-tint/50 transition-colors">
                                <i class="bi bi-grid-3x3-gap-fill text-[11px]" aria-hidden="true"></i>
                                <span>Keypad</span>
                            </button>
                        </div>

                        <!-- Quick Cash Buttons (Clean 2x2 grid) -->
                        <div class="grid grid-cols-2 gap-1.5" role="group" aria-label="Pilihan cepat nominal tunai">
                            <button type="button" data-cash-quick="exact" class="cash-quick-btn min-h-[40px] px-2.5 rounded-xl bg-mor-tint border border-mor-blue/30 text-mor-blue text-xs font-bold whitespace-nowrap hover:bg-mor-blue hover:text-white active:scale-[0.98] transition-all inline-flex items-center justify-center gap-1">
                                <i class="bi bi-check2-circle text-sm" aria-hidden="true"></i>
                                <span>Uang Pas</span>
                            </button>
                            <button type="button" data-cash-quick="20000" class="cash-quick-btn min-h-[40px] px-2.5 rounded-xl bg-mor-mist border border-mor-border text-mor-ink font-mono text-xs font-bold whitespace-nowrap hover:border-mor-blue hover:text-mor-blue active:scale-[0.98] transition-all">
                                Rp 20.000
                            </button>
                            <button type="button" data-cash-quick="50000" class="cash-quick-btn min-h-[40px] px-2.5 rounded-xl bg-mor-mist border border-mor-border text-mor-ink font-mono text-xs font-bold whitespace-nowrap hover:border-mor-blue hover:text-mor-blue active:scale-[0.98] transition-all">
                                Rp 50.000
                            </button>
                            <button type="button" data-cash-quick="100000" class="cash-quick-btn min-h-[40px] px-2.5 rounded-xl bg-mor-mist border border-mor-border text-mor-ink font-mono text-xs font-bold whitespace-nowrap hover:border-mor-blue hover:text-mor-blue active:scale-[0.98] transition-all">
                                Rp 100.000
                            </button>
                        </div>

                        <div class="relative">
                            <input id="cash-received"
                                   type="number"
                                   min="0"
                                   step="1000"
                                   readonly
                                   placeholder="Klik untuk input manual (Keyboard Numerik)..."
                                   class="w-full min-h-[42px] pl-3 pr-10 bg-mor-mist border border-mor-border rounded-xl font-mono text-sm font-bold text-mor-ink tabular-nums cursor-pointer hover:border-mor-blue focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
                            <i class="bi bi-grid-3x3-gap-fill text-mor-blue text-sm absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true"></i>
                        </div>
                        <div class="flex justify-between items-center text-xs pt-1 border-t border-mor-border/70">
                            <span class="font-semibold text-mor-muted">Kembalian</span>
                            <span id="cash-change" class="font-mono text-sm font-bold text-mor-ink tabular-nums">Rp 0</span>
                        </div>
                    </div>

                    <!-- Feedback Banner -->
                    <div id="checkout-feedback" class="hidden rounded-xl p-3 text-sm font-medium" role="alert"></div>
                </div>
            </div>

            <!-- Pinned Cart Footer (Total + Confirm Button ALWAYS visible) -->
            <div class="shrink-0 p-4 bg-white border-t border-mor-border space-y-3">
                <div class="flex justify-between items-baseline">
                    <div>
                        <span class="block text-xs font-semibold text-mor-muted">Total Bayar (<span id="cart-count" class="font-mono tabular-nums">0 item</span>)</span>
                    </div>
                    <span id="cart-total" class="font-mono text-2xl font-extrabold text-mor-blue tabular-nums">Rp 0</span>
                </div>
                <button type="button"
                        id="checkout-btn"
                        disabled
                        class="mor-btn mor-btn-primary w-full min-h-[48px] text-sm">
                    <i class="bi bi-check-circle text-base" aria-hidden="true"></i>
                    <span id="checkout-btn-label">Konfirmasi Pembayaran</span>
                </button>
            </div>
        </aside>
    </div>
</div>

<!-- Sticky Mobile Cart Bar (Youtap POS Style) -->
<div id="mobile-cart-bar" class="hidden lg:hidden fixed bottom-16 inset-x-0 z-20 px-4 pb-2 pointer-events-none">
    <button type="button"
            onclick="document.getElementById('order-cart-panel').scrollIntoView({ behavior: 'smooth', block: 'start' })"
            class="pointer-events-auto w-full max-w-md mx-auto min-h-[52px] px-4 rounded-2xl bg-mor-blue text-white shadow-lg flex items-center justify-between gap-3 font-bold text-sm active:scale-[0.98] transition-transform">
        <span class="inline-flex items-center gap-2">
            <i class="bi bi-bag-check-fill text-base" aria-hidden="true"></i>
            <span id="mobile-cart-count">0 item</span>
        </span>
        <span class="inline-flex items-center gap-2 font-mono tabular-nums">
            <span id="mobile-cart-total">Rp 0</span>
            <i class="bi bi-arrow-down-circle-fill text-base" aria-hidden="true"></i>
        </span>
    </button>
</div>

<!-- Modal Konfirmasi Pembayaran -->
<div id="confirm-checkout-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="confirm-checkout-title">
    <div id="confirm-checkout-backdrop" class="fixed inset-0 bg-mor-ink/55"></div>
    <div class="relative bg-white border border-mor-border rounded-2xl p-6 w-full max-w-sm shadow-xl text-center">
        <div class="w-12 h-12 rounded-2xl bg-mor-tint text-mor-blue flex items-center justify-center mx-auto mb-3.5">
            <i class="bi bi-question-circle-fill text-2xl" aria-hidden="true"></i>
        </div>
        <h2 id="confirm-checkout-title" class="text-lg font-extrabold text-mor-ink">Yakin untuk konfirmasi pembayaran?</h2>
        <div class="mt-3.5 bg-mor-mist border border-mor-border rounded-xl p-3 space-y-1 text-xs text-left">
            <div class="flex justify-between"><span class="text-mor-muted">Metode</span><span id="confirm-checkout-method" class="font-bold text-mor-ink">Tunai</span></div>
            <div class="flex justify-between"><span class="text-mor-muted">Total Bayar</span><span id="confirm-checkout-total" class="font-mono font-bold text-mor-blue tabular-nums">Rp 0</span></div>
            <div id="confirm-checkout-cash-row" class="hidden flex justify-between pt-1 border-t border-mor-border"><span class="text-mor-muted">Kembalian</span><span id="confirm-checkout-change" class="font-mono font-bold text-green-700 tabular-nums">Rp 0</span></div>
        </div>
        <div class="mt-5 grid grid-cols-2 gap-2.5">
            <button type="button" id="cancel-checkout-confirm" class="mor-btn mor-btn-secondary">Tidak</button>
            <button type="button" id="confirm-checkout-yes" class="mor-btn mor-btn-primary">Iya</button>
        </div>
    </div>
</div>

<!-- Cash Keypad Modal -->
<div id="keypad-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="keypad-title">
    <div id="keypad-backdrop" class="fixed inset-0 bg-mor-ink/50"></div>
    <div class="relative bg-white border border-mor-border rounded-2xl p-6 w-full max-w-sm shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <h2 id="keypad-title" class="text-lg font-bold text-mor-ink">Nominal Tunai</h2>
            <button type="button" id="close-keypad-btn" aria-label="Tutup keypad" class="w-11 h-11 rounded-lg flex items-center justify-center text-mor-muted hover:bg-mor-mist">
                <i class="bi bi-x-lg text-base" aria-hidden="true"></i>
            </button>
        </div>
        <div class="bg-mor-mist border border-mor-border rounded-xl p-3.5 mb-4 space-y-1.5">
            <div class="flex justify-between text-xs text-mor-muted">
                <span>Total Bayar</span>
                <span id="keypad-total-bayar" class="font-mono font-semibold text-mor-ink tabular-nums">Rp 0</span>
            </div>
            <div class="text-right pt-1 border-t border-mor-border">
                <p class="text-[11px] font-semibold text-mor-muted">Uang Diterima</p>
                <p class="font-mono text-2xl font-extrabold text-mor-blue tabular-nums mt-0.5">Rp <span id="keypad-display">0</span></p>
            </div>
            <div class="flex justify-between text-xs pt-1 border-t border-mor-border">
                <span class="text-mor-muted">Kembalian</span>
                <span id="keypad-change-preview" class="font-mono font-bold text-mor-ink tabular-nums">Rp 0</span>
            </div>
        </div>
        <div class="grid grid-cols-3 gap-2.5">
            @foreach(['1','2','3','4','5','6','7','8','9','000','0'] as $k)
                <button type="button" data-key="{{ $k }}" class="keypad-key h-14 rounded-xl bg-mor-mist border border-mor-border font-mono font-bold text-lg text-mor-ink hover:bg-mor-tint hover:border-mor-blue active:scale-[0.97] transition-all">
                    {{ $k === '000' ? '.000' : $k }}
                </button>
            @endforeach
            <button type="button" id="keypad-backspace" aria-label="Hapus digit" class="h-14 rounded-xl bg-red-50 border border-red-200 text-red-700 hover:bg-red-100 active:scale-[0.97] flex items-center justify-center transition-all">
                <i class="bi bi-backspace text-lg" aria-hidden="true"></i>
            </button>
        </div>
        <div class="mt-4 grid grid-cols-3 gap-2.5">
            <button type="button" id="keypad-clear-btn" class="mor-btn mor-btn-secondary col-span-1">Reset</button>
            <button type="button" id="apply-keypad-btn" class="mor-btn mor-btn-primary col-span-2 min-h-[48px]">
                Terapkan Nominal
            </button>
        </div>
    </div>
</div>

@if(isset($shiftSummary) && !$shiftSummary['buka_kasir'] && !$shiftSummary['sudah_tutup'])
<!-- Modal Buka Kasir (Wajib Input Kas Awal) -->
<div id="pos-buka-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="pos-buka-title">
    <div id="pos-buka-backdrop" class="fixed inset-0 bg-mor-ink/55"></div>
    <div class="relative bg-white border border-mor-border rounded-2xl p-6 w-full max-w-md shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 id="pos-buka-title" class="text-lg font-extrabold text-mor-ink">Buka Kasir ({{ $shiftSummary['shift'] }})</h2>
                <p class="text-xs text-mor-muted mt-0.5">Masukkan jumlah uang tunai awal di laci sebelum mulai bertransaksi.</p>
            </div>
            <button type="button" id="close-pos-buka" aria-label="Tutup sementara" class="w-11 h-11 rounded-lg flex items-center justify-center text-mor-muted hover:bg-mor-mist">
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>
        </div>

        <form id="pos-buka-form" class="space-y-4">
            <div>
                <label for="pos-kas-awal" class="block text-xs font-semibold text-mor-muted mb-1">Jumlah Kas Awal (Rp)</label>
                <input id="pos-kas-awal"
                       type="number"
                       min="0"
                       step="1000"
                       required
                       placeholder="Contoh: 200000"
                       class="w-full min-h-[48px] px-3.5 bg-mor-mist border border-mor-border rounded-xl font-mono text-base font-bold text-mor-ink tabular-nums focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
                <div class="grid grid-cols-4 gap-2 mt-2">
                    @foreach([100000 => '100rb', 200000 => '200rb', 300000 => '300rb', 500000 => '500rb'] as $val => $lbl)
                        <button type="button" data-kas-preset="{{ $val }}" class="kas-preset-btn min-h-[36px] rounded-lg bg-mor-mist border border-mor-border text-xs font-mono font-bold text-mor-ink hover:border-mor-blue hover:text-mor-blue transition-colors">
                            {{ $lbl }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div>
                <label for="pos-catatan-buka" class="block text-xs font-semibold text-mor-muted mb-1">Catatan Pembukaan (Opsional)</label>
                <input id="pos-catatan-buka"
                       type="text"
                       maxlength="500"
                       placeholder="Contoh: Pecahan uang kecil siap"
                       class="w-full min-h-[44px] px-3.5 bg-mor-mist border border-mor-border rounded-xl text-sm text-mor-ink focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
            </div>

            <div id="pos-buka-feedback" class="hidden rounded-xl p-3 text-sm font-medium" role="alert"></div>

            <button type="submit" id="submit-pos-buka" class="w-full min-h-[48px] rounded-xl bg-mor-blue text-white font-bold text-sm hover:bg-mor-dark disabled:opacity-50 transition-colors">
                Buka Kasir &amp; Mulai Shift
            </button>
        </form>
    </div>
</div>
@endif

@if(isset($shiftSummary) && $shiftSummary['buka_kasir'] && !$shiftSummary['sudah_tutup'])
<!-- Modal Tutup Kasir langsung dari POS -->
<div id="pos-tutup-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="pos-tutup-title">
    <div id="pos-tutup-backdrop" class="fixed inset-0 bg-mor-ink/50"></div>
    <div class="relative bg-white border border-mor-border rounded-2xl p-6 w-full max-w-lg max-h-[90vh] overflow-y-auto mor-scroll shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <h2 id="pos-tutup-title" class="text-lg font-bold text-mor-ink">Tutup Kasir ({{ $shiftSummary['shift'] }})</h2>
            <button type="button" id="close-pos-tutup" aria-label="Tutup dialog" class="w-11 h-11 rounded-lg flex items-center justify-center text-mor-muted hover:bg-mor-mist">
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>
        </div>
        <form id="pos-tutup-form" class="space-y-4">
            @php $ekspektasiKasPos = (int) $shiftSummary['kas_awal'] + (int) $shiftSummary['tunai']; @endphp
            <div class="bg-mor-mist border border-mor-border rounded-xl p-3.5 space-y-1.5 text-sm">
                <div class="flex justify-between"><span class="text-mor-muted">Shift</span><span class="font-bold text-mor-ink">{{ $shiftSummary['shift'] }}</span></div>
                <div class="flex justify-between"><span class="text-mor-muted">Transaksi Hari Ini</span><span class="font-mono font-semibold text-mor-ink">{{ $shiftSummary['jumlah'] }} nota</span></div>
                <div class="flex justify-between"><span class="text-mor-muted">Kas Awal</span><span class="font-mono font-semibold text-mor-ink">Rp {{ number_format($shiftSummary['kas_awal'], 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span class="text-mor-muted">Tunai Penjualan</span><span class="font-mono font-semibold text-mor-ink">Rp {{ number_format($shiftSummary['tunai'], 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span class="text-mor-muted">Non-Tunai Penjualan</span><span class="font-mono font-semibold text-mor-ink">Rp {{ number_format($shiftSummary['non_tunai'], 0, ',', '.') }}</span></div>
                <div class="flex justify-between pt-1.5 border-t border-mor-border font-bold"><span class="text-mor-ink">Kas Seharusnya di Laci</span><span class="font-mono text-mor-blue">Rp {{ number_format($ekspektasiKasPos, 0, ',', '.') }}</span></div>
            </div>

            <!-- Riwayat Pembayaran per Sumber -->
            @php $posRekapMetode = $shiftSummary['rekap_metode'] ?? collect(); @endphp
            <div class="bg-white border border-mor-border rounded-xl overflow-hidden">
                <div class="px-3.5 py-2.5 bg-mor-mist border-b border-mor-border flex items-center justify-between">
                    <span class="text-xs font-bold text-mor-ink">
                        <i class="bi bi-wallet2 text-mor-blue me-1" aria-hidden="true"></i>Riwayat Pembayaran per Sumber
                    </span>
                    <span class="text-[11px] font-semibold text-mor-muted">{{ $shiftSummary['shift'] }}</span>
                </div>
                <div class="divide-y divide-mor-border/70">
                    @foreach($posRekapMetode as $rm)
                        <div class="px-3.5 py-2 flex items-center justify-between gap-2 text-xs {{ $rm['jumlah'] > 0 ? '' : 'opacity-60' }}">
                            <span class="font-semibold text-mor-ink">{{ $rm['metode'] }}</span>
                            <div class="flex items-center gap-3 shrink-0 font-mono tabular-nums">
                                <span class="px-2 py-0.5 rounded {{ $rm['jumlah'] > 0 ? 'bg-mor-tint text-mor-blue font-bold' : 'bg-mor-mist text-mor-muted' }}">{{ $rm['jumlah'] }}x</span>
                                <span class="{{ $rm['jumlah'] > 0 ? 'text-mor-ink font-semibold' : 'text-mor-muted' }} w-24 text-right">Rp {{ number_format($rm['total'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Menu Terjual Hari Ini -->
            @php $posMenuTerjual = $shiftSummary['menu_terjual'] ?? collect(); @endphp
            <div class="bg-white border border-mor-border rounded-xl overflow-hidden">
                <div class="px-3.5 py-2.5 bg-mor-mist border-b border-mor-border flex items-center justify-between">
                    <span class="text-xs font-bold text-mor-ink">
                        <i class="bi bi-cup-hot-fill text-mor-blue me-1" aria-hidden="true"></i>Menu Terjual Hari Ini
                    </span>
                    <span class="font-mono text-xs font-bold text-mor-blue tabular-nums">{{ $posMenuTerjual->sum('qty') }} item</span>
                </div>
                @if($posMenuTerjual->isEmpty())
                    <p class="p-3.5 text-xs text-mor-muted text-center">Belum ada menu terjual hari ini.</p>
                @else
                    <div class="max-h-40 overflow-y-auto mor-scroll divide-y divide-mor-border/70">
                        @foreach($posMenuTerjual as $item)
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
                <label for="pos-uang-fisik" class="block text-xs font-semibold text-mor-muted mb-1">Uang Tunai Fisik di Laci (Rp)</label>
                <input id="pos-uang-fisik" type="number" min="0" step="1000" required value="{{ $ekspektasiKasPos }}" class="w-full min-h-[44px] px-3.5 bg-mor-mist border border-mor-border rounded-xl font-mono text-sm text-mor-ink tabular-nums focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
            </div>
            <div>
                <label for="pos-catatan-tutup" class="block text-xs font-semibold text-mor-muted mb-1">Catatan Shift (Opsional)</label>
                <textarea id="pos-catatan-tutup" rows="2" maxlength="500" placeholder="Catatan serah terima shift..." class="w-full p-3 bg-mor-mist border border-mor-border rounded-xl text-sm text-mor-ink focus:border-mor-blue focus:ring-1 focus:ring-mor-blue"></textarea>
            </div>
            <div class="pt-2 flex justify-end gap-2.5">
                <button type="button" id="cancel-pos-tutup" class="min-h-[44px] px-4 rounded-xl bg-white border border-mor-border text-sm font-semibold text-mor-ink hover:bg-mor-mist">Batal</button>
                <button type="submit" id="next-pos-tutup-pin" class="min-h-[44px] px-5 rounded-xl bg-mor-blue text-white text-sm font-bold hover:bg-mor-dark inline-flex items-center gap-1.5">
                    <i class="bi bi-shield-lock-fill" aria-hidden="true"></i>
                    <span>Lanjut Input PIN</span>
                </button>
            </div>
        </form>

        <!-- Step 2: Keyboard Numerik PIN di POS -->
        <div id="pos-tutup-pin-step" class="hidden space-y-4">
            <div class="flex items-center justify-between gap-2 pb-3 border-b border-mor-border">
                <div>
                    <p class="text-xs font-semibold text-mor-muted">Konfirmasi Tutup Kasir &amp; Logout</p>
                    <p class="text-sm font-bold text-mor-ink">Masukkan 6 digit PIN akun Anda</p>
                </div>
                <button type="button" id="back-pos-tutup-rekap" class="min-h-[40px] px-3 rounded-lg bg-mor-mist border border-mor-border text-xs font-bold text-mor-ink hover:border-mor-blue">
                    Kembali
                </button>
            </div>

            <div class="flex justify-center gap-3 py-4 bg-mor-mist border border-mor-border rounded-xl" role="status" aria-live="polite">
                @for($i = 0; $i < 6; $i++)
                    <span class="pos-tutup-pin-dot w-4 h-4 rounded-full border-2 border-slate-400 transition-all"></span>
                @endfor
            </div>

            <div id="pos-tutup-feedback" class="hidden rounded-xl p-3 text-sm font-medium text-center" role="alert"></div>

            <div class="grid grid-cols-3 gap-2.5" role="group" aria-label="Keyboard numerik PIN tutup kasir">
                @foreach(['1','2','3','4','5','6','7','8','9'] as $d)
                    <button type="button" data-pos-tutup-digit="{{ $d }}" class="pos-tutup-num-key h-14 rounded-xl bg-mor-mist border border-mor-border font-mono font-bold text-xl text-mor-ink hover:bg-mor-tint hover:border-mor-blue active:bg-mor-blue active:text-white transition-colors">
                        {{ $d }}
                    </button>
                @endforeach
                <button type="button" id="pos-tutup-pin-back" aria-label="Hapus satu digit" class="h-14 rounded-xl bg-white border border-mor-border text-mor-muted hover:bg-red-50 hover:text-red-700 hover:border-red-300 flex items-center justify-center transition-colors">
                    <i class="bi bi-backspace text-xl" aria-hidden="true"></i>
                </button>
                <button type="button" data-pos-tutup-digit="0" class="pos-tutup-num-key h-14 rounded-xl bg-mor-mist border border-mor-border font-mono font-bold text-xl text-mor-ink hover:bg-mor-tint hover:border-mor-blue active:bg-mor-blue active:text-white transition-colors">
                    0
                </button>
                <button type="button" id="submit-pos-tutup" class="h-14 rounded-xl bg-mor-blue text-white font-bold text-sm hover:bg-mor-dark active:scale-[0.97] disabled:opacity-50 flex items-center justify-center gap-1.5 shadow-sm transition-all">
                    <i class="bi bi-lock-fill" aria-hidden="true"></i>
                    <span>Tutup</span>
                </button>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    (function () {
        const cart = new Map();
        let selectedPayment = 'Tunai';
        let keypadValue = '0';

        const cartItemsEl = document.getElementById('cart-items');
        const cartCountEl = document.getElementById('cart-count');
        const cartTotalEl = document.getElementById('cart-total');
        const checkoutBtn = document.getElementById('checkout-btn');
        const checkoutBtnLabel = document.getElementById('checkout-btn-label');
        const feedbackEl = document.getElementById('checkout-feedback');
        const cashSection = document.getElementById('cash-section');
        const cashInput = document.getElementById('cash-received');
        const cashChangeEl = document.getElementById('cash-change');
        const searchInput = document.getElementById('menu-search');
        const searchEmptyEl = document.getElementById('menu-search-empty');
        const menuButtons = document.querySelectorAll('.menu-item-btn');

        function formatRp(num) {
            return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
        }

        function getCartTotal() {
            let total = 0;
            cart.forEach(item => total += item.price * item.qty);
            return total;
        }

        function updateCashChange() {
            const total = getCartTotal();
            const received = Number(cashInput.value || 0);
            const diff = received - total;
            if (!cashInput.value) {
                cashChangeEl.textContent = 'Rp 0';
                cashChangeEl.className = 'font-mono font-semibold text-mor-ink tabular-nums';
            } else if (diff < 0) {
                cashChangeEl.textContent = 'Kurang ' + formatRp(Math.abs(diff));
                cashChangeEl.className = 'font-mono font-semibold text-red-700 tabular-nums';
            } else {
                cashChangeEl.textContent = formatRp(diff);
                cashChangeEl.className = 'font-mono font-semibold text-green-700 tabular-nums';
            }
        }

        function showFeedback(type, message, invoiceId = null) {
            feedbackEl.classList.remove('hidden', 'bg-green-50', 'text-green-800', 'border', 'border-green-200', 'bg-red-50', 'text-red-800', 'border-red-200');
            if (type === 'success') {
                feedbackEl.classList.add('bg-green-50', 'text-green-800', 'border', 'border-green-200');
                if (invoiceId) {
                    feedbackEl.innerHTML = `
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs">${message}</span>
                            <button type="button"
                                    onclick="window.openInvoiceModal(${invoiceId})"
                                    aria-label="Cetak Invoice #INV-${String(invoiceId).padStart(5, '0')}"
                                    title="Cetak Invoice"
                                    class="mor-btn-icon bg-mor-blue text-white hover:bg-mor-dark shrink-0">
                                <i class="bi bi-printer-fill text-base" aria-hidden="true"></i>
                            </button>
                        </div>
                    `;
                } else {
                    feedbackEl.textContent = message;
                }
            } else {
                feedbackEl.classList.add('bg-red-50', 'text-red-800', 'border', 'border-red-200');
                feedbackEl.textContent = message;
            }
        }

        function renderCart() {
            let totalQty = 0;
            let totalAmount = 0;
            cart.forEach(item => {
                totalQty += item.qty;
                totalAmount += item.price * item.qty;
            });

            cartCountEl.textContent = `${totalQty} item`;
            cartTotalEl.textContent = formatRp(totalAmount);
            checkoutBtn.disabled = cart.size === 0;
            updateCashChange();

            // Update Youtap-style live qty badges on menu cards
            menuButtons.forEach(btn => {
                const id = btn.getAttribute('data-menu-id');
                const item = cart.get(id);
                const badge = btn.querySelector('.menu-qty-badge');
                const inCart = Boolean(item && item.qty > 0);
                btn.classList.toggle('border-mor-blue', inCart);
                btn.classList.toggle('ring-1', inCart);
                btn.classList.toggle('ring-mor-blue/30', inCart);
                if (badge) {
                    badge.classList.toggle('hidden', !inCart);
                    if (inCart) badge.textContent = `${item.qty}x`;
                }
            });

            // Update sticky mobile cart bar
            const mobileBar = document.getElementById('mobile-cart-bar');
            if (mobileBar) {
                mobileBar.classList.toggle('hidden', totalQty === 0);
                document.getElementById('mobile-cart-count').textContent = `${totalQty} item`;
                document.getElementById('mobile-cart-total').textContent = formatRp(totalAmount);
            }

            if (cart.size === 0) {
                cartItemsEl.innerHTML = `
                    <div id="cart-empty" class="py-8 text-center">
                        <p class="text-sm font-semibold text-mor-ink">Keranjang masih kosong</p>
                        <p class="text-xs text-mor-muted mt-1">Klik salah satu menu di samping untuk mulai mencatat pesanan.</p>
                    </div>
                `;
                return;
            }

            let html = '';
            cart.forEach((item, id) => {
                html += `
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-mor-ink truncate">${item.name}</p>
                            <p class="text-xs font-mono text-mor-muted tabular-nums">${formatRp(item.price)} x ${item.qty}</p>
                        </div>
                        <div class="inline-flex items-center border border-mor-border rounded-xl overflow-hidden bg-mor-mist shrink-0">
                            <button type="button" data-dec="${id}" aria-label="Kurangi ${item.name}" class="w-10 h-10 hover:bg-mor-tint hover:text-mor-blue text-mor-ink font-bold transition-colors">-</button>
                            <span class="w-8 text-center font-mono text-sm font-bold tabular-nums bg-white h-10 leading-10 border-x border-mor-border">${item.qty}</span>
                            <button type="button" data-inc="${id}" aria-label="Tambah ${item.name}" class="w-10 h-10 hover:bg-mor-tint hover:text-mor-blue text-mor-ink font-bold transition-colors">+</button>
                        </div>
                    </div>
                `;
            });
            cartItemsEl.innerHTML = html;

            cartItemsEl.querySelectorAll('[data-inc]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = btn.getAttribute('data-inc');
                    const item = cart.get(id);
                    if (item) { item.qty += 1; renderCart(); }
                });
            });
            cartItemsEl.querySelectorAll('[data-dec]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = btn.getAttribute('data-dec');
                    const item = cart.get(id);
                    if (!item) return;
                    item.qty -= 1;
                    if (item.qty <= 0) cart.delete(id);
                    renderCart();
                });
            });
        }

        menuButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.getAttribute('data-menu-id');
                const name = btn.getAttribute('data-menu-name');
                const price = Number(btn.getAttribute('data-menu-price'));
                if (cart.has(id)) {
                    cart.get(id).qty += 1;
                } else {
                    cart.set(id, { menu_id: Number(id), name, price, qty: 1 });
                }
                feedbackEl.classList.add('hidden');
                renderCart();
            });
        });

        document.getElementById('clear-cart-btn').addEventListener('click', () => {
            cart.clear();
            cashInput.value = '';
            feedbackEl.classList.add('hidden');
            renderCart();
        });

        let selectedOrderType = 'Dine In';
        function setOrderType(type) {
            selectedOrderType = type;
            document.querySelectorAll('.order-type-btn').forEach(b => {
                const active = b.getAttribute('data-order-type') === type;
                b.setAttribute('aria-checked', active ? 'true' : 'false');
                b.classList.toggle('bg-mor-blue', active);
                b.classList.toggle('text-white', active);
                b.classList.toggle('border-mor-blue', active);
                b.classList.toggle('shadow-sm', active);
                b.classList.toggle('bg-white', !active);
                b.classList.toggle('text-mor-ink', !active);
                b.classList.toggle('border-mor-border', !active);
            });
        }

        document.querySelectorAll('.order-type-btn').forEach(btn => {
            btn.addEventListener('click', () => setOrderType(btn.getAttribute('data-order-type')));
        });

        document.querySelectorAll('.payment-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                selectedPayment = btn.getAttribute('data-payment');
                if (['Gofood', 'Grab', 'Shopee Food'].includes(selectedPayment)) {
                    setOrderType('Take Away');
                }
                document.querySelectorAll('.payment-btn').forEach(b => {
                    const active = b === btn;
                    b.setAttribute('aria-checked', active ? 'true' : 'false');
                    b.classList.toggle('bg-mor-blue', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('border-mor-blue', active);
                    b.classList.toggle('bg-white', !active);
                    b.classList.toggle('text-mor-ink', !active);
                    b.classList.toggle('border-mor-border', !active);
                });
                cashSection.classList.toggle('hidden', selectedPayment !== 'Tunai');
            });
        });

        const quickCashBtns = document.querySelectorAll('.cash-quick-btn');
        function setActiveQuickBtn(activeBtn) {
            quickCashBtns.forEach(b => {
                const isExact = b.getAttribute('data-cash-quick') === 'exact';
                const active = b === activeBtn;
                b.classList.toggle('bg-mor-blue', active);
                b.classList.toggle('text-white', active);
                b.classList.toggle('border-mor-blue', active);
                b.classList.toggle('bg-mor-tint', !active && isExact);
                b.classList.toggle('text-mor-blue', !active && isExact);
                b.classList.toggle('border-mor-blue/30', !active && isExact);
                b.classList.toggle('bg-mor-mist', !active && !isExact);
                b.classList.toggle('text-mor-ink', !active && !isExact);
                b.classList.toggle('border-mor-border', !active && !isExact);
            });
        }

        cashInput.addEventListener('input', () => {
            setActiveQuickBtn(null);
            updateCashChange();
        });

        quickCashBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const mode = btn.getAttribute('data-cash-quick');
                if (mode === 'exact') {
                    cashInput.value = getCartTotal();
                } else {
                    cashInput.value = Number(mode);
                }
                setActiveQuickBtn(btn);
                updateCashChange();
            });
        });

        let selectedCategory = 'all';
        const categoryTabs = document.querySelectorAll('.category-tab');

        function filterMenuGrid() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            let visible = 0;
            menuButtons.forEach(btn => {
                const matchName = btn.getAttribute('data-menu-name').toLowerCase().includes(q);
                const matchCat = selectedCategory === 'all' || btn.getAttribute('data-menu-category') === selectedCategory;
                const show = matchName && matchCat;
                btn.classList.toggle('hidden', !show);
                if (show) visible++;
            });
            if (searchEmptyEl) {
                searchEmptyEl.classList.toggle('hidden', visible > 0);
            }
        }

        categoryTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                selectedCategory = tab.getAttribute('data-category');
                categoryTabs.forEach(t => {
                    const active = t === tab;
                    t.setAttribute('aria-selected', active ? 'true' : 'false');
                    t.classList.toggle('bg-mor-blue', active);
                    t.classList.toggle('text-white', active);
                    t.classList.toggle('border-mor-blue', active);
                    t.classList.toggle('bg-white', !active);
                    t.classList.toggle('text-mor-ink', !active);
                    t.classList.toggle('border-mor-border', !active);
                });
                filterMenuGrid();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', filterMenuGrid);
        }

        // Modal Konfirmasi Pembayaran (Iya / Tidak) sebelum POST /kasir/checkout
        const confirmModal = document.getElementById('confirm-checkout-modal');
        const confirmMethodEl = document.getElementById('confirm-checkout-method');
        const confirmTotalEl = document.getElementById('confirm-checkout-total');
        const confirmCashRow = document.getElementById('confirm-checkout-cash-row');
        const confirmChangeEl = document.getElementById('confirm-checkout-change');
        const confirmYesBtn = document.getElementById('confirm-checkout-yes');

        function closeConfirmModal() {
            confirmModal.classList.add('hidden');
        }

        function processCheckout() {
            if (cart.size === 0) return;
            const totalBayar = getCartTotal();
            const items = Array.from(cart.values()).map(i => ({ menu_id: i.menu_id, qty: i.qty }));

            closeConfirmModal();
            checkoutBtn.disabled = true;
            checkoutBtnLabel.textContent = 'Memproses transaksi...';

            fetch("{{ route('kasir.checkout') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    tipe_pesanan: selectedOrderType,
                    metode_pembayaran: selectedPayment,
                    items: items,
                    total_bayar: totalBayar
                })
            })
            .then(async res => {
                const data = await res.json().catch(() => ({}));
                return { ok: res.ok, data };
            })
            .then(({ ok, data }) => {
                checkoutBtnLabel.textContent = 'Konfirmasi Pembayaran';
                if (ok && data.status === 'success') {
                    const cashReceivedVal = selectedPayment === 'Tunai' ? Number(cashInput.value || 0) : 0;
                    showFeedback('success', `${data.message} (Nota #INV-${String(data.transaksi_id).padStart(5, '0')})`, data.transaksi_id);
                    cart.clear();
                    cashInput.value = '';
                    setActiveQuickBtn(null);
                    renderCart();
                    if (window.openInvoiceModal && data.transaksi_id) {
                        window.openInvoiceModal(data.transaksi_id, selectedPayment === 'Tunai' ? { received: cashReceivedVal } : { received: 0 });
                    }
                } else {
                    checkoutBtn.disabled = false;
                    showFeedback('error', data.message || 'Transaksi gagal diproses. Periksa stok bahan baku.');
                }
            })
            .catch(() => {
                checkoutBtnLabel.textContent = 'Konfirmasi Pembayaran';
                checkoutBtn.disabled = false;
                showFeedback('error', 'Terjadi gangguan koneksi ke server. Silakan coba lagi.');
            });
        }

        checkoutBtn.addEventListener('click', () => {
            if (cart.size === 0) return;
            const totalBayar = getCartTotal();
            confirmMethodEl.textContent = `${selectedPayment} · ${selectedOrderType}`;
            confirmTotalEl.textContent = formatRp(totalBayar);

            const cashVal = Number(cashInput.value || 0);
            if (selectedPayment === 'Tunai' && cashVal > 0) {
                const diff = cashVal - totalBayar;
                confirmCashRow.classList.remove('hidden');
                if (diff < 0) {
                    confirmChangeEl.textContent = 'Kurang ' + formatRp(Math.abs(diff));
                    confirmChangeEl.className = 'font-mono font-bold text-red-700 tabular-nums';
                } else {
                    confirmChangeEl.textContent = formatRp(diff);
                    confirmChangeEl.className = 'font-mono font-bold text-green-700 tabular-nums';
                }
            } else {
                confirmCashRow.classList.add('hidden');
            }

            confirmModal.classList.remove('hidden');
            confirmYesBtn.focus();
        });

        confirmYesBtn.addEventListener('click', processCheckout);
        document.getElementById('cancel-checkout-confirm').addEventListener('click', closeConfirmModal);
        document.getElementById('confirm-checkout-backdrop').addEventListener('click', closeConfirmModal);

        // Keypad modal (langsung terbuka saat klik kolom input manual atau tombol Keypad)
        const keypadModal = document.getElementById('keypad-modal');
        const keypadDisplay = document.getElementById('keypad-display');
        const keypadTotalEl = document.getElementById('keypad-total-bayar');
        const keypadChangeEl = document.getElementById('keypad-change-preview');

        function renderKeypadState() {
            const val = Number(keypadValue || 0);
            const total = getCartTotal();
            keypadDisplay.textContent = val.toLocaleString('id-ID');
            if (keypadTotalEl) keypadTotalEl.textContent = formatRp(total);
            if (keypadChangeEl) {
                const diff = val - total;
                if (val === 0) {
                    keypadChangeEl.textContent = 'Rp 0';
                    keypadChangeEl.className = 'font-mono font-bold text-mor-ink tabular-nums';
                } else if (diff < 0) {
                    keypadChangeEl.textContent = 'Kurang ' + formatRp(Math.abs(diff));
                    keypadChangeEl.className = 'font-mono font-bold text-red-700 tabular-nums';
                } else {
                    keypadChangeEl.textContent = formatRp(diff);
                    keypadChangeEl.className = 'font-mono font-bold text-green-700 tabular-nums';
                }
            }
        }

        function setKeypadOpen(open) {
            keypadModal.classList.toggle('hidden', !open);
            if (open) {
                keypadValue = cashInput.value ? String(cashInput.value) : '0';
                renderKeypadState();
            }
        }

        function pushKeypadVal(val) {
            keypadValue = keypadValue === '0' ? (val === '000' ? '0' : val) : keypadValue + val;
            renderKeypadState();
        }

        function applyKeypadVal() {
            cashInput.value = Number(keypadValue) > 0 ? Number(keypadValue) : '';
            setActiveQuickBtn(null);
            updateCashChange();
            setKeypadOpen(false);
        }

        cashInput.addEventListener('click', () => setKeypadOpen(true));
        document.getElementById('open-keypad-btn').addEventListener('click', () => setKeypadOpen(true));
        document.getElementById('close-keypad-btn').addEventListener('click', () => setKeypadOpen(false));
        document.getElementById('keypad-backdrop').addEventListener('click', () => setKeypadOpen(false));

        document.querySelectorAll('.keypad-key').forEach(btn => {
            btn.addEventListener('click', () => pushKeypadVal(btn.getAttribute('data-key')));
        });

        document.getElementById('keypad-backspace').addEventListener('click', () => {
            keypadValue = keypadValue.slice(0, -1) || '0';
            renderKeypadState();
        });

        document.getElementById('keypad-clear-btn')?.addEventListener('click', () => {
            keypadValue = '0';
            renderKeypadState();
        });

        document.getElementById('apply-keypad-btn').addEventListener('click', applyKeypadVal);

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !confirmModal.classList.contains('hidden')) {
                closeConfirmModal();
                return;
            }
            if (!keypadModal.classList.contains('hidden')) {
                if (e.key === 'Escape') { setKeypadOpen(false); return; }
                if (e.key >= '0' && e.key <= '9') { e.preventDefault(); pushKeypadVal(e.key); return; }
                if (e.key === 'Backspace') { e.preventDefault(); keypadValue = keypadValue.slice(0, -1) || '0'; renderKeypadState(); return; }
                if (e.key === 'Enter') { e.preventDefault(); applyKeypadVal(); return; }
            }
            const posTutupModal = document.getElementById('pos-tutup-modal');
            if (e.key === 'Escape' && posTutupModal && !posTutupModal.classList.contains('hidden')) {
                posTutupModal.classList.add('hidden');
            }
        });

        // Modal Buka Kasir (Kas Awal)
        const posBukaModal = document.getElementById('pos-buka-modal');
        const posBukaForm = document.getElementById('pos-buka-form');
        const kasAwalInput = document.getElementById('pos-kas-awal');
        if (posBukaModal && posBukaForm) {
            const openBuka = () => {
                posBukaModal.classList.remove('hidden');
                kasAwalInput?.focus();
            };
            const closeBuka = () => posBukaModal.classList.add('hidden');

            document.getElementById('pos-buka-kasir-btn')?.addEventListener('click', openBuka);
            document.getElementById('banner-buka-kasir-btn')?.addEventListener('click', openBuka);
            document.getElementById('close-pos-buka')?.addEventListener('click', closeBuka);
            document.getElementById('pos-buka-backdrop')?.addEventListener('click', closeBuka);

            document.querySelectorAll('.kas-preset-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    kasAwalInput.value = btn.getAttribute('data-kas-preset');
                });
            });

            posBukaForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const submitBtn = document.getElementById('submit-pos-buka');
                const fb = document.getElementById('pos-buka-feedback');
                submitBtn.disabled = true;
                submitBtn.textContent = 'Membuka kasir...';
                fb.classList.add('hidden');

                try {
                    const res = await fetch("{{ route('kasir.buka') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            shift: "{{ $shiftSummary['shift'] ?? 'Shift Pagi' }}",
                            kas_awal: Number(kasAwalInput.value || 0),
                            catatan: document.getElementById('pos-catatan-buka').value.trim() || null
                        })
                    });
                    const data = await res.json().catch(() => ({}));
                    if (res.ok && data.status === 'success') {
                        window.location.reload();
                    } else {
                        fb.textContent = data.message || 'Gagal membuka kasir.';
                        fb.className = 'rounded-xl p-3 text-sm font-medium bg-red-50 text-red-800 border border-red-200';
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Buka Kasir & Mulai Shift';
                    }
                } catch {
                    fb.textContent = 'Gagal terhubung ke server.';
                    fb.className = 'rounded-xl p-3 text-sm font-medium bg-red-50 text-red-800 border border-red-200';
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Buka Kasir & Mulai Shift';
                }
            });
        }

        // Modal Tutup Kasir di POS (dengan Keyboard Numerik PIN + Auto Logout)
        const posTutupBtn = document.getElementById('pos-tutup-kasir-btn');
        const posTutupModal = document.getElementById('pos-tutup-modal');
        const posTutupForm = document.getElementById('pos-tutup-form');
        const posPinStep = document.getElementById('pos-tutup-pin-step');
        if (posTutupBtn && posTutupModal && posTutupForm && posPinStep) {
            const posPinDots = document.querySelectorAll('.pos-tutup-pin-dot');
            const submitPosBtn = document.getElementById('submit-pos-tutup');
            const posFb = document.getElementById('pos-tutup-feedback');
            let posPin = '';
            let posSubmitting = false;

            function renderPosDots() {
                posPinDots.forEach((dot, idx) => {
                    const filled = idx < posPin.length;
                    dot.classList.toggle('bg-mor-blue', filled);
                    dot.classList.toggle('border-mor-blue', filled);
                    dot.classList.toggle('border-slate-400', !filled);
                    dot.classList.toggle('scale-110', filled);
                });
            }

            function showPosRekap() {
                posPinStep.classList.add('hidden');
                posTutupForm.classList.remove('hidden');
                posPin = '';
                renderPosDots();
                posFb.classList.add('hidden');
            }

            const closePosTutup = () => {
                if (posSubmitting) return;
                posTutupModal.classList.add('hidden');
                showPosRekap();
            };

            posTutupBtn.addEventListener('click', () => {
                showPosRekap();
                posTutupModal.classList.remove('hidden');
            });
            document.getElementById('close-pos-tutup')?.addEventListener('click', closePosTutup);
            document.getElementById('cancel-pos-tutup')?.addEventListener('click', closePosTutup);
            document.getElementById('pos-tutup-backdrop')?.addEventListener('click', closePosTutup);
            document.getElementById('back-pos-tutup-rekap')?.addEventListener('click', showPosRekap);

            posTutupForm.addEventListener('submit', (e) => {
                e.preventDefault();
                posTutupForm.classList.add('hidden');
                posPinStep.classList.remove('hidden');
                posPin = '';
                renderPosDots();
                posFb.classList.add('hidden');
            });

            async function executePosTutup() {
                if (posSubmitting) return;
                if (posPin.length < 6) {
                    posFb.textContent = 'Masukkan 6 digit PIN terlebih dahulu.';
                    posFb.className = 'rounded-xl p-3 text-sm font-medium text-center bg-red-50 text-red-800 border border-red-200';
                    return;
                }

                posSubmitting = true;
                submitPosBtn.disabled = true;
                posFb.textContent = 'Memverifikasi PIN & menutup kasir...';
                posFb.className = 'rounded-xl p-3 text-sm font-medium text-center bg-mor-tint text-mor-blue border border-mor-blue/20';

                try {
                    const res = await fetch("{{ route('kasir.tutup') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            shift: "{{ $shiftSummary['shift'] ?? 'Shift Pagi' }}",
                            tanggal: "{{ $shiftSummary['tanggal'] ?? date('Y-m-d') }}",
                            uang_fisik: Number(document.getElementById('pos-uang-fisik').value || 0),
                            catatan: document.getElementById('pos-catatan-tutup').value.trim() || null,
                            pin: posPin
                        })
                    });
                    const data = await res.json().catch(() => ({}));
                    if (res.ok && data.status === 'success') {
                        posTutupModal.classList.add('hidden');
                        if (window.showShiftReceiptData && data.receipt) {
                            window.showShiftReceiptData(data.receipt, data.redirect_to || "{{ route('login') }}");
                        } else {
                            window.location.href = data.redirect_to || "{{ route('login') }}";
                        }
                    } else {
                        posSubmitting = false;
                        submitPosBtn.disabled = false;
                        posPin = '';
                        renderPosDots();
                        posFb.textContent = data.message || 'PIN tidak sesuai. Silakan coba lagi.';
                        posFb.className = 'rounded-xl p-3 text-sm font-semibold text-center bg-red-50 text-red-800 border border-red-200';
                    }
                } catch {
                    posSubmitting = false;
                    submitPosBtn.disabled = false;
                    posPin = '';
                    renderPosDots();
                    posFb.textContent = 'Gagal terhubung ke server.';
                    posFb.className = 'rounded-xl p-3 text-sm font-semibold text-center bg-red-50 text-red-800 border border-red-200';
                }
            }

            function pushPosDigit(d) {
                if (posSubmitting || posPin.length >= 6) return;
                posPin += d;
                renderPosDots();
                posFb.classList.add('hidden');
                if (posPin.length === 6) setTimeout(executePosTutup, 180);
            }

            function popPosDigit() {
                if (posSubmitting) return;
                posPin = posPin.slice(0, -1);
                renderPosDots();
            }

            document.querySelectorAll('.pos-tutup-num-key').forEach(btn => {
                btn.addEventListener('click', () => pushPosDigit(btn.getAttribute('data-pos-tutup-digit')));
            });
            document.getElementById('pos-tutup-pin-back')?.addEventListener('click', popPosDigit);
            submitPosBtn?.addEventListener('click', executePosTutup);

            document.addEventListener('keydown', (e) => {
                if (posTutupModal.classList.contains('hidden') || posPinStep.classList.contains('hidden')) return;
                if (e.key >= '0' && e.key <= '9') pushPosDigit(e.key);
                if (e.key === 'Backspace') popPosDigit();
                if (e.key === 'Enter') executePosTutup();
            });
        }
    })();
</script>
@endpush
