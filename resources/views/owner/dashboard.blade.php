@extends('layouts.mor')

@section('title', 'Dashboard Owner | Satu.rasi')

@php $activeNav = 'owner.dashboard'; @endphp

@section('content')
<div class="space-y-6">
    <!-- Header & Live Clock -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-5 border-b border-mor-border">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-mor-ink">Dashboard {{ Auth::user()?->role ?? 'Owner' }}</h1>
            <p class="text-sm text-mor-muted mt-1">Ringkasan operasional hari ini ({{ now()->format('d M Y') }}) dan pantauan stok kritis.</p>
        </div>
        <div class="bg-white border border-mor-border rounded-xl px-4 py-3 flex items-center gap-3 self-start md:self-auto">
            <div class="w-10 h-10 rounded-lg bg-mor-tint text-mor-blue flex items-center justify-center shrink-0">
                <i class="bi bi-clock text-lg" aria-hidden="true"></i>
            </div>
            <div>
                <p class="text-xs font-semibold text-mor-muted">Jam Operasional</p>
                <p id="digital-clock" class="font-mono text-xl font-bold text-mor-blue tabular-nums leading-tight">--:--:--</p>
            </div>
        </div>
    </div>

    <!-- Real Metrics Row (from routes/web.php) -->
    <section aria-label="Ringkasan hari ini" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-mor-blue text-white rounded-2xl p-5 flex flex-col justify-between">
            <p class="text-xs font-semibold text-white/80">Pendapatan Hari Ini</p>
            <p class="font-mono text-2xl sm:text-3xl font-bold tabular-nums mt-3">
                Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}
            </p>
            <p class="text-xs text-white/80 mt-2">Total transaksi tercatat hari ini</p>
        </div>

        <div class="bg-white border border-mor-border rounded-2xl p-5 flex flex-col justify-between">
            <p class="text-xs font-semibold text-mor-muted">Item Terjual Hari Ini</p>
            <p class="font-mono text-2xl sm:text-3xl font-bold text-mor-ink tabular-nums mt-3">
                {{ number_format($totalCup ?? 0, 0, ',', '.') }}
            </p>
            <p class="text-xs text-mor-muted mt-2">Total porsi &amp; minuman terjual</p>
        </div>

        <div class="bg-white border {{ ($bahanMenipisCount ?? 0) > 0 ? 'border-red-300 bg-red-50/40' : 'border-mor-border' }} rounded-2xl p-5 flex flex-col justify-between">
            <p class="text-xs font-semibold {{ ($bahanMenipisCount ?? 0) > 0 ? 'text-red-800' : 'text-mor-muted' }}">Bahan Stok Kritis (&lt; 200)</p>
            <p class="font-mono text-2xl sm:text-3xl font-bold {{ ($bahanMenipisCount ?? 0) > 0 ? 'text-red-700' : 'text-mor-ink' }} tabular-nums mt-3">
                {{ $bahanMenipisCount ?? 0 }}
            </p>
            <a href="{{ route('stok.index') }}" class="text-xs font-semibold text-mor-blue hover:underline mt-2 inline-flex items-center gap-1">
                <span>Lihat detail stok</span>
            </a>
        </div>
    </section>

    <!-- Critical Materials Watchlist -->
    <section class="bg-white border border-mor-border rounded-2xl overflow-hidden" aria-label="Pantauan bahan baku menipis">
        <div class="px-5 py-4 border-b border-mor-border flex items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-mor-ink">Pantauan Stok Menipis</h2>
                <p class="text-xs text-mor-muted mt-0.5">Bahan baku dengan sisa di bawah 500 unit</p>
            </div>
            <a href="{{ route('stok.index') }}" class="mor-btn mor-btn-soft text-xs px-3">
                Semua Stok
            </a>
        </div>

        <div class="p-5">
            @if($bahanKritis->isEmpty())
                <div class="bg-green-50 border border-green-200 rounded-xl p-6 text-center">
                    <p class="text-sm font-bold text-green-800">Semua stok bahan baku dalam kondisi aman</p>
                    <p class="text-xs text-green-800/80 mt-1">Tidak ada bahan baku di bawah batas 500 unit saat ini.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
                    @foreach($bahanKritis as $bahan)
                        @php $isCritical = $bahan->stok_sekarang < 200; @endphp
                        <div class="flex items-center justify-between gap-3 p-3.5 rounded-xl border {{ $isCritical ? 'bg-red-50/70 border-red-200' : 'bg-amber-50/60 border-amber-200' }}">
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-mor-ink truncate">{{ $bahan->nama_bahan }}</p>
                                <p class="text-xs text-mor-muted">Satuan: {{ $bahan->satuan }}</p>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="font-mono text-sm font-bold tabular-nums {{ $isCritical ? 'text-red-700' : 'text-amber-800' }}">
                                    {{ number_format($bahan->stok_sekarang, 2) }} {{ $bahan->satuan }}
                                </p>
                                <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[11px] font-bold {{ $isCritical ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-900' }}">
                                    {{ $isCritical ? 'Kritis' : 'Tipis' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="mt-5 pt-4 border-t border-mor-border grid grid-cols-1 sm:grid-cols-2 gap-3">
                @if(Auth::user()?->role === 'Owner')
                    <a href="{{ route('history.index') }}" class="mor-btn mor-btn-primary text-xs">
                        <i class="bi bi-receipt-cutoff text-base" aria-hidden="true"></i>
                        <span>History Kasir</span>
                    </a>
                    <a href="{{ route('resep.index') }}" class="mor-btn mor-btn-secondary text-xs">
                        <i class="bi bi-journal-text text-base" aria-hidden="true"></i>
                        <span>Kelola Menu</span>
                    </a>
                @else
                    <a href="{{ route('kasir.index') }}" class="mor-btn mor-btn-primary text-xs">
                        <i class="bi bi-shop text-base" aria-hidden="true"></i>
                        <span>Buka Kasir</span>
                    </a>
                    <a href="{{ route('resep.index') }}" class="mor-btn mor-btn-secondary text-xs">
                        <i class="bi bi-journal-text text-base" aria-hidden="true"></i>
                        <span>Resep Menu</span>
                    </a>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const clockEl = document.getElementById('digital-clock');
        function updateClock() {
            const now = new Date();
            clockEl.textContent = now.toLocaleTimeString('id-ID', { hour12: false });
        }
        updateClock();
        setInterval(updateClock, 1000);
    })();
</script>
@endpush
