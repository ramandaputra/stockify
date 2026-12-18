@extends('layouts.mor')

@section('title', 'Dashboard Owner | MUR Coffee')

@php $activeNav = 'owner.dashboard'; @endphp

@section('content')
<div class="space-y-6">
    <!-- Header & Live Clock -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-5 border-b border-mor-border">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-mor-ink">Dashboard Owner</h1>
            <p class="text-sm text-mor-muted mt-1">Ringkasan operasional hari ini ({{ now()->format('d M Y') }}), pencatatan absensi shift, dan pantauan stok kritis.</p>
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
    <section aria-label="Ringkasan hari ini" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-mor-blue text-white rounded-2xl p-5 flex flex-col justify-between">
            <p class="text-xs font-semibold text-white/80">Pendapatan Hari Ini</p>
            <p class="font-mono text-2xl sm:text-3xl font-bold tabular-nums mt-3">
                Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}
            </p>
            <p class="text-xs text-white/80 mt-2">Total transaksi tercatat hari ini</p>
        </div>

        <div class="bg-white border border-mor-border rounded-2xl p-5 flex flex-col justify-between">
            <p class="text-xs font-semibold text-mor-muted">Cup Terjual Hari Ini</p>
            <p class="font-mono text-2xl sm:text-3xl font-bold text-mor-ink tabular-nums mt-3">
                {{ number_format($totalCup ?? 0, 0, ',', '.') }}
            </p>
            <p class="text-xs text-mor-muted mt-2">Akumulasi kuantitas dari POS</p>
        </div>

        <div class="bg-white border border-mor-border rounded-2xl p-5 flex flex-col justify-between">
            <p class="text-xs font-semibold text-mor-muted">Staf Sedang Bertugas</p>
            <p class="font-mono text-2xl sm:text-3xl font-bold text-mor-ink tabular-nums mt-3">
                {{ $karyawanAktifCount ?? 0 }}
            </p>
            <p class="text-xs text-mor-muted mt-2">Sudah absen masuk &amp; belum pulang</p>
        </div>

        <div class="bg-white border {{ ($bahanMenipisCount ?? 0) > 0 ? 'border-red-300 bg-red-50/40' : 'border-mor-border' }} rounded-2xl p-5 flex flex-col justify-between">
            <p class="text-xs font-semibold {{ ($bahanMenipisCount ?? 0) > 0 ? 'text-red-800' : 'text-mor-muted' }}">Bahan Stok Kritis (&lt; 200)</p>
            <p class="font-mono text-2xl sm:text-3xl font-bold {{ ($bahanMenipisCount ?? 0) > 0 ? 'text-red-700' : 'text-mor-ink' }} tabular-nums mt-3">
                {{ $bahanMenipisCount ?? 0 }}
            </p>
            <a href="{{ route('stok.index') }}" class="text-xs font-semibold text-mor-blue hover:underline mt-2 inline-flex items-center gap-1">
                <span>Lihat detail gudang</span>
            </a>
        </div>
    </section>

    <!-- Main Operational Split: Attendance (Left 7) + Critical Stock (Right 5) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Attendance Terminal & Log -->
        <section class="lg:col-span-7 bg-white border border-mor-border rounded-2xl overflow-hidden" aria-label="Terminal absensi">
            <div class="px-5 py-4 border-b border-mor-border flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-mor-ink">Absensi Shift Staf</h2>
                    <p class="text-xs text-mor-muted mt-0.5">Catat jam masuk dan pulang untuk akun aktif: {{ Auth::user()->name ?? 'Tim MUR Coffee' }}</p>
                </div>
                <i class="bi bi-fingerprint text-xl text-mor-blue" aria-hidden="true"></i>
            </div>

            <div class="p-5 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                    <div>
                        <label for="shift-select" class="block text-xs font-semibold text-mor-muted mb-1">Pilih Shift</label>
                        <select id="shift-select" class="w-full min-h-[44px] px-3 bg-mor-mist border border-mor-border rounded-xl text-sm font-semibold text-mor-ink focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
                            <option value="Pagi">Shift Pagi</option>
                            <option value="Malam">Shift Malam</option>
                        </select>
                    </div>
                    <button type="button"
                            id="btn-absen-masuk"
                            class="mor-btn mor-btn-primary">
                        <i class="bi bi-box-arrow-in-right text-base" aria-hidden="true"></i>
                        <span>Absen Masuk</span>
                    </button>
                    <button type="button"
                            id="btn-absen-pulang"
                            class="mor-btn mor-btn-danger">
                        <i class="bi bi-box-arrow-right text-base" aria-hidden="true"></i>
                        <span>Absen Pulang</span>
                    </button>
                </div>

                <div id="absensi-feedback" class="hidden rounded-xl p-3 text-sm font-medium" role="alert"></div>

                <!-- Attendance List Today -->
                <div class="pt-2 border-t border-mor-border">
                    <h3 class="text-sm font-bold text-mor-ink mb-3">Riwayat Kehadiran Hari Ini</h3>
                    @if($absensis->isEmpty())
                        <div class="bg-mor-mist border border-dashed border-mor-border rounded-xl p-6 text-center">
                            <p class="text-sm font-semibold text-mor-ink">Belum ada data absensi hari ini</p>
                            <p class="text-xs text-mor-muted mt-1">Pilih shift lalu tekan Absen Masuk untuk mulai mencatat kehadiran.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm border-collapse">
                                <thead>
                                    <tr class="border-b border-mor-border text-xs font-semibold text-mor-muted">
                                        <th class="py-2.5 pr-3">Nama Staf</th>
                                        <th class="py-2.5 px-3">Shift</th>
                                        <th class="py-2.5 px-3">Masuk</th>
                                        <th class="py-2.5 pl-3 text-right">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-mor-border/70">
                                    @foreach($absensis as $absen)
                                        <tr>
                                            <td class="py-3 pr-3 font-semibold text-mor-ink">{{ $absen->user->name ?? 'Staf' }}</td>
                                            <td class="py-3 px-3 text-mor-muted">{{ $absen->shift }}</td>
                                            <td class="py-3 px-3 font-mono text-xs tabular-nums text-mor-ink">
                                                {{ \Carbon\Carbon::parse($absen->waktu_masuk)->format('H:i') }}
                                                @if($absen->waktu_keluar)
                                                    - {{ \Carbon\Carbon::parse($absen->waktu_keluar)->format('H:i') }}
                                                @endif
                                            </td>
                                            <td class="py-3 pl-3 text-right">
                                                @if($absen->waktu_keluar)
                                                    <span class="inline-block px-2.5 py-1 rounded-md text-xs font-semibold bg-mor-mist text-mor-muted">Selesai</span>
                                                @else
                                                    <span class="inline-block px-2.5 py-1 rounded-md text-xs font-semibold bg-green-50 text-green-800 border border-green-200">Aktif</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <!-- Critical Materials Watchlist -->
        <section class="lg:col-span-5 bg-white border border-mor-border rounded-2xl overflow-hidden" aria-label="Pantauan bahan baku menipis">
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
                    <div class="space-y-2.5">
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

                <div class="mt-5 pt-4 border-t border-mor-border grid grid-cols-2 gap-3">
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

        const feedbackEl = document.getElementById('absensi-feedback');
        const shiftSelect = document.getElementById('shift-select');
        const btnMasuk = document.getElementById('btn-absen-masuk');
        const btnPulang = document.getElementById('btn-absen-pulang');

        function showFeedback(type, msg) {
            feedbackEl.textContent = msg;
            feedbackEl.classList.remove('hidden', 'bg-green-50', 'text-green-800', 'border', 'border-green-200', 'bg-red-50', 'text-red-800', 'border-red-200');
            if (type === 'success') {
                feedbackEl.classList.add('bg-green-50', 'text-green-800', 'border', 'border-green-200');
            } else {
                feedbackEl.classList.add('bg-red-50', 'text-red-800', 'border', 'border-red-200');
            }
        }

        async function postAbsensi(url, payload, button, label) {
            button.disabled = true;
            const original = button.innerHTML;
            button.textContent = 'Memproses...';
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(payload)
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok && data.status === 'success') {
                    showFeedback('success', data.message || `${label} berhasil dicatat.`);
                    setTimeout(() => window.location.reload(), 900);
                } else {
                    showFeedback('error', data.message || `${label} gagal diproses.`);
                    button.disabled = false;
                    button.innerHTML = original;
                }
            } catch (err) {
                showFeedback('error', 'Gagal terhubung ke server. Silakan coba lagi.');
                button.disabled = false;
                button.innerHTML = original;
            }
        }

        btnMasuk.addEventListener('click', () => {
            postAbsensi("{{ route('absensi.masuk') }}", { shift: shiftSelect.value }, btnMasuk, 'Absen Masuk');
        });

        btnPulang.addEventListener('click', () => {
            postAbsensi("{{ route('absensi.pulang') }}", {}, btnPulang, 'Absen Pulang');
        });
    })();
</script>
@endpush
