@extends('layouts.mor')

@section('title', 'Persetujuan Perubahan | Satu.rasi')

@php
    $activeNav = 'persetujuan.index';
    $isOwner = Auth::user()?->role === 'Owner';
    $pendingList = $pengajuans->where('status', 'menunggu');
    $processedList = $pengajuans->where('status', '!=', 'menunggu');

    $aksiBadge = function (string $aksi): array {
        return match ($aksi) {
            'tambah' => ['Tambah', 'bg-mor-tint text-mor-blue'],
            'ubah' => ['Ubah', 'bg-amber-100 text-amber-900'],
            'restock' => ['Restock', 'bg-green-100 text-green-800'],
            'hapus' => ['Hapus', 'bg-red-100 text-red-800'],
            default => [ucfirst($aksi), 'bg-mor-mist text-mor-ink'],
        };
    };
@endphp

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 pb-5 border-b border-mor-border">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-mor-ink">Persetujuan Perubahan</h1>
            <p class="text-sm text-mor-muted mt-1">
                @if($isOwner)
                    Tinjau dan setujui pengajuan perubahan menu, resep, atau bahan baku dari Headbar.
                @else
                    Pantau status pengajuan perubahan menu, resep, dan bahan baku yang menunggu persetujuan Owner.
                @endif
            </p>
        </div>
        @if($pendingCount > 0)
            <span class="h-10 px-4 rounded-xl bg-amber-100 border border-amber-300 text-amber-900 text-xs font-bold inline-flex items-center gap-2 self-start sm:self-auto">
                <i class="bi bi-hourglass-split" aria-hidden="true"></i>
                <span>{{ $pendingCount }} Menunggu Persetujuan</span>
            </span>
        @endif
    </div>

    <div id="approval-feedback" class="hidden rounded-xl p-3.5 text-sm font-medium" role="alert"></div>

    <!-- Daftar Menunggu Persetujuan -->
    <section class="bg-white border border-mor-border rounded-2xl overflow-hidden" aria-label="Menunggu persetujuan">
        <div class="px-5 py-4 border-b border-mor-border bg-mor-mist flex items-center justify-between gap-2">
            <h2 class="text-base font-bold text-mor-ink">Menunggu Persetujuan ({{ $pendingList->count() }})</h2>
        </div>

        @if($pendingList->isEmpty())
            <div class="p-8 text-center">
                <p class="text-sm font-semibold text-mor-ink">Tidak ada pengajuan yang menunggu persetujuan</p>
                <p class="text-xs text-mor-muted mt-1">Semua pengajuan perubahan dari Headbar sudah diproses.</p>
            </div>
        @else
            <div class="divide-y divide-mor-border">
                @foreach($pendingList as $item)
                    @php [$aksiLabel, $aksiCls] = $aksiBadge($item->aksi); @endphp
                    <article class="p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="min-w-0 space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-bold {{ $aksiCls }}">{{ $aksiLabel }}</span>
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-mor-mist border border-mor-border text-mor-ink">
                                    {{ $item->modul === 'menu_resep' ? 'Menu & Resep' : 'Bahan Baku' }}
                                </span>
                                <span class="font-mono text-xs text-mor-muted tabular-nums">{{ $item->created_at->format('d M Y, H:i') }} WIB</span>
                            </div>
                            <h3 class="text-sm sm:text-base font-bold text-mor-ink">{{ $item->ringkasan }}</h3>
                            <p class="text-xs text-mor-muted">
                                Diajukan oleh <strong class="text-mor-ink">{{ $item->pengaju->name ?? 'Headbar' }}</strong>
                            </p>
                        </div>

                        @if($isOwner)
                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                <button type="button"
                                        class="reject-btn mor-btn mor-btn-danger text-xs px-4"
                                        data-id="{{ $item->id }}"
                                        data-summary="{{ $item->ringkasan }}">
                                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                                    <span>Tolak</span>
                                </button>
                                <button type="button"
                                        class="approve-btn mor-btn mor-btn-primary text-xs px-4"
                                        data-id="{{ $item->id }}"
                                        data-summary="{{ $item->ringkasan }}">
                                    <i class="bi bi-check-lg" aria-hidden="true"></i>
                                    <span>Setujui</span>
                                </button>
                            </div>
                        @else
                            <span class="px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-900 text-xs font-bold shrink-0 self-start lg:self-center">
                                Menunggu Owner
                            </span>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <!-- Riwayat Persetujuan -->
    <section class="bg-white border border-mor-border rounded-2xl overflow-hidden" aria-label="Riwayat persetujuan">
        <div class="px-5 py-4 border-b border-mor-border bg-mor-mist">
            <h2 class="text-base font-bold text-mor-ink">Riwayat Pengajuan ({{ $processedList->count() }})</h2>
        </div>

        @if($processedList->isEmpty())
            <div class="p-8 text-center">
                <p class="text-sm text-mor-muted">Belum ada riwayat pengajuan yang diproses.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-mor-mist border-b border-mor-border text-xs font-semibold text-mor-muted">
                            <th class="px-4 py-3">Waktu</th>
                            <th class="px-4 py-3">Bagian</th>
                            <th class="px-4 py-3">Pengajuan</th>
                            <th class="px-4 py-3">Pengaju</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Catatan Owner</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-mor-border">
                        @foreach($processedList as $item)
                            @php [$aksiLabel, $aksiCls] = $aksiBadge($item->aksi); @endphp
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs text-mor-muted tabular-nums whitespace-nowrap">
                                    {{ $item->diproses_pada ? $item->diproses_pada->format('d M Y, H:i') : $item->updated_at->format('d M Y, H:i') }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded text-xs font-bold {{ $aksiCls }}">{{ $aksiLabel }}</span>
                                    <span class="text-xs text-mor-muted ms-1">{{ $item->modul === 'menu_resep' ? 'Menu' : 'Bahan' }}</span>
                                </td>
                                <td class="px-4 py-3 font-semibold text-mor-ink">{{ $item->ringkasan }}</td>
                                <td class="px-4 py-3 text-xs text-mor-muted">{{ $item->pengaju->name ?? 'Headbar' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if($item->status === 'disetujui')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md bg-green-100 text-green-800 text-xs font-bold">
                                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                                            <span>Disetujui</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md bg-red-100 text-red-800 text-xs font-bold">
                                            <i class="bi bi-x-circle-fill" aria-hidden="true"></i>
                                            <span>Ditolak</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs text-mor-muted">{{ $item->catatan_owner ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>

@if($isOwner)
<!-- Modal Tolak Pengajuan -->
<div id="reject-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="reject-modal-title">
    <div id="reject-backdrop" class="fixed inset-0 bg-mor-ink/55"></div>
    <div class="relative bg-white border border-mor-border rounded-2xl p-6 w-full max-w-md shadow-xl space-y-4">
        <div class="flex items-start justify-between gap-2">
            <div>
                <h2 id="reject-modal-title" class="text-lg font-extrabold text-mor-ink">Tolak Pengajuan?</h2>
                <p id="reject-summary" class="text-xs text-mor-muted mt-1"></p>
            </div>
            <button type="button" id="close-reject-modal" aria-label="Tutup dialog" class="mor-btn-icon w-9 h-9 bg-mor-mist border border-mor-border text-mor-muted">
                <i class="bi bi-x-lg text-sm" aria-hidden="true"></i>
            </button>
        </div>
        <div>
            <label for="reject-note" class="block text-xs font-semibold text-mor-muted mb-1">Alasan Penolakan (Opsional)</label>
            <input id="reject-note" type="text" maxlength="255" placeholder="Contoh: Harga belum sesuai, stok dicek ulang" class="w-full min-h-[44px] px-3.5 bg-mor-mist border border-mor-border rounded-xl text-sm text-mor-ink">
        </div>
        <div class="grid grid-cols-2 gap-2.5 pt-2 border-t border-mor-border">
            <button type="button" id="cancel-reject-btn" class="mor-btn mor-btn-secondary">Batal</button>
            <button type="button" id="confirm-reject-btn" class="mor-btn bg-red-600 text-white border border-red-600 hover:bg-red-700">Tolak Pengajuan</button>
        </div>
    </div>
</div>
@endif
@endsection

@if($isOwner)
@push('scripts')
<script>
    (function () {
        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const feedbackEl = document.getElementById('approval-feedback');
        const rejectModal = document.getElementById('reject-modal');
        const rejectSummary = document.getElementById('reject-summary');
        const rejectNote = document.getElementById('reject-note');
        const confirmRejectBtn = document.getElementById('confirm-reject-btn');
        let pendingRejectId = null;

        function showFeedback(type, msg) {
            if (!feedbackEl) return;
            feedbackEl.textContent = msg;
            feedbackEl.className = type === 'success'
                ? 'rounded-xl p-3.5 text-sm font-medium bg-green-50 text-green-800 border border-green-200'
                : 'rounded-xl p-3.5 text-sm font-medium bg-red-50 text-red-800 border border-red-200';
        }

        document.querySelectorAll('.approve-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                const id = btn.getAttribute('data-id');
                btn.disabled = true;
                btn.textContent = 'Memproses...';

                try {
                    const res = await fetch(`{{ url('/persetujuan') }}/${id}/setujui`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf
                        },
                        body: JSON.stringify({})
                    });
                    const data = await res.json().catch(() => ({}));
                    if (res.ok && data.status === 'success') {
                        showFeedback('success', data.message || 'Pengajuan disetujui.');
                        setTimeout(() => window.location.reload(), 600);
                    } else {
                        showFeedback('error', data.message || 'Gagal menyetujui pengajuan.');
                        btn.disabled = false;
                        btn.innerHTML = '<i class="bi bi-check-lg" aria-hidden="true"></i><span>Setujui</span>';
                    }
                } catch {
                    showFeedback('error', 'Gagal terhubung ke server.');
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-check-lg" aria-hidden="true"></i><span>Setujui</span>';
                }
            });
        });

        function closeReject() {
            rejectModal?.classList.add('hidden');
            pendingRejectId = null;
        }

        document.querySelectorAll('.reject-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                pendingRejectId = btn.getAttribute('data-id');
                if (rejectSummary) rejectSummary.textContent = btn.getAttribute('data-summary') || '';
                if (rejectNote) rejectNote.value = '';
                rejectModal?.classList.remove('hidden');
                rejectNote?.focus();
            });
        });

        document.getElementById('close-reject-modal')?.addEventListener('click', closeReject);
        document.getElementById('cancel-reject-btn')?.addEventListener('click', closeReject);
        document.getElementById('reject-backdrop')?.addEventListener('click', closeReject);

        confirmRejectBtn?.addEventListener('click', async () => {
            if (!pendingRejectId) return;
            confirmRejectBtn.disabled = true;
            confirmRejectBtn.textContent = 'Menolak...';

            try {
                const res = await fetch(`{{ url('/persetujuan') }}/${pendingRejectId}/tolak`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({ catatan_owner: rejectNote ? rejectNote.value.trim() : '' })
                });
                const data = await res.json().catch(() => ({}));
                closeReject();
                if (res.ok && data.status === 'success') {
                    showFeedback('success', data.message || 'Pengajuan ditolak.');
                    setTimeout(() => window.location.reload(), 600);
                } else {
                    showFeedback('error', data.message || 'Gagal menolak pengajuan.');
                    confirmRejectBtn.disabled = false;
                    confirmRejectBtn.textContent = 'Tolak Pengajuan';
                }
            } catch {
                closeReject();
                showFeedback('error', 'Gagal terhubung ke server.');
                confirmRejectBtn.disabled = false;
                confirmRejectBtn.textContent = 'Tolak Pengajuan';
            }
        });
    })();
</script>
@endpush
@endif
