@extends('layouts.mor')

@section('title', 'Manajemen Stok | MUR Coffee')

@php $activeNav = 'stok.index'; @endphp

@section('content')
@php $items = $bahanBakus ?? collect(); @endphp
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-5 border-b border-mor-border">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-mor-ink">Inventaris Bahan Baku</h1>
            <p class="text-sm text-mor-muted mt-1">Daftar bahan baku MUR Coffee beserta sisa stok terkini.</p>
        </div>
        <a href="{{ route('stok.index') }}" class="inline-flex items-center min-h-[44px] px-4 rounded-xl bg-mor-blue text-white text-sm font-semibold hover:bg-mor-dark transition-colors self-start sm:self-auto">
            Lihat Riwayat Transaksi
        </a>
    </div>

    <div class="bg-white border border-mor-border rounded-2xl overflow-hidden">
        @if($items->isEmpty())
            <div class="p-10 text-center">
                <p class="text-base font-bold text-mor-ink">Belum ada data bahan baku</p>
                <p class="text-sm text-mor-muted mt-1">Belum ada bahan baku yang dicatat.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-mor-mist border-b border-mor-border text-xs font-semibold text-mor-muted">
                            <th class="px-5 py-3.5">Nama Bahan</th>
                            <th class="px-5 py-3.5">Sisa Stok</th>
                            <th class="px-5 py-3.5">Satuan</th>
                            <th class="px-5 py-3.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-mor-border">
                        @foreach($items as $bb)
                            @php
                                $isCritical = $bb->stok_sekarang < 200;
                                $isLow = !$isCritical && $bb->stok_sekarang < 500;
                            @endphp
                            <tr class="hover:bg-mor-tint/25 transition-colors">
                                <td class="px-5 py-3.5 font-bold text-mor-ink">{{ $bb->nama_bahan }}</td>
                                <td class="px-5 py-3.5 font-mono font-semibold tabular-nums text-mor-ink">{{ number_format($bb->stok_sekarang, 2) }}</td>
                                <td class="px-5 py-3.5 text-mor-muted">{{ $bb->satuan }}</td>
                                <td class="px-5 py-3.5">
                                    @if($isCritical)
                                        <span class="inline-block px-2.5 py-1 rounded-md text-xs font-bold bg-red-50 text-red-800 border border-red-200">Kritis</span>
                                    @elseif($isLow)
                                        <span class="inline-block px-2.5 py-1 rounded-md text-xs font-bold bg-amber-50 text-amber-900 border border-amber-200">Tipis</span>
                                    @else
                                        <span class="inline-block px-2.5 py-1 rounded-md text-xs font-bold bg-green-50 text-green-800 border border-green-200">Aman</span>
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
@endsection
