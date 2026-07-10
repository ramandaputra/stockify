<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Artisan POS | Inventory & Transactions</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    "colors": {
                        "primary-container": "#4b3832",
                        "primary": "#33231d",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#f3f4f5",
                        "on-surface-variant": "#4f4441",
                    },
                    "fontFamily": { "body-md": ["Hanken Grotesk"] }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 font-body-md min-h-screen flex">

    <aside class="w-64 bg-primary text-white flex flex-col justify-between p-md hidden md:flex min-h-screen sticky top-0 shadow-xl shrink-0">
        <div>
            <div class="p-md flex items-center gap-sm border-b border-amber-900/40">
                <span class="material-symbols-outlined text-amber-400 text-3xl">storefront</span>
                <div>
                    <h1 class="font-bold text-lg leading-none tracking-tight">Stockify</h1>
                    <span class="text-xs text-amber-200/60">Owner Control Panel</span>
                </div>
            </div>

            <nav class="mt-lg space-y-2 px-sm">
                <a href="/owner/dashboard" class="flex items-center gap-md px-md py-sm text-amber-100/70 hover:bg-amber-900/20 hover:text-white rounded-lg transition-all">
                    <span class="material-symbols-outlined">dashboard</span> Dashboard
                </a>
                <a href="/kasir" class="flex items-center gap-md px-md py-sm text-amber-100/70 hover:bg-amber-900/20 hover:text-white rounded-lg transition-all">
                    <span class="material-symbols-outlined">point_of_sale</span> Buka Mesin Kasir
                </a>
                <a href="/stok" class="flex items-center gap-md px-md py-sm bg-amber-900/40 text-amber-300 rounded-lg border-l-4 border-amber-400 font-medium transition-all">
                    <span class="material-symbols-outlined">inventory_2</span> Manajemen Stok
                </a>
                <a href="/owner/resep" class="flex items-center gap-md px-md py-sm text-amber-100/70 hover:bg-amber-900/20 hover:text-white rounded-lg transition-all">
                    <span class="material-symbols-outlined">menu_book</span> Manajemen Resep
                </a>
                <a href="#" class="flex items-center gap-md px-md py-sm text-amber-100/70 hover:bg-amber-900/20 hover:text-white rounded-lg transition-all">
                    <span class="material-symbols-outlined">receipt_long</span> Laporan Penjualan
                </a>
            </nav>
        </div>

        <div class="p-md border-t border-amber-900/40 flex items-center justify-between">
            <div class="flex items-center gap-sm">
                <div class="w-9 h-9 rounded-full bg-amber-700 flex items-center justify-center font-bold text-sm text-white">{{ substr(Auth::user()->name ?? 'Budi Owner', 0, 1) }}</div>
                <div>
                    <p class="text-sm font-semibold leading-none">{{ Auth::user()->name ?? 'Budi Owner' }}</p>
                    <span class="text-xs text-amber-300/60">Administrator</span>
                </div>
            </div>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-amber-200/50 hover:text-red-400 transition-colors">
                <span class="material-symbols-outlined">logout</span>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
        </div>
    </aside>

    <main class="flex-1 p-lg max-w-7xl mx-auto w-full">
        <header class="flex flex-col sm:flex-row justify-between sm:items-center gap-md border-b border-slate-200 pb-md mb-lg">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Gudang & Riwayat POS</h2>
                <p class="text-sm text-slate-500">Lihat ketersediaan bahan baku kopi dan riwayat seluruh transaksi real-time.</p>
            </div>
            <div class="flex items-center gap-sm bg-white border border-slate-200 px-md py-sm rounded-lg shadow-sm">
                <span class="material-symbols-outlined text-slate-400">calendar_today</span>
                <span class="text-sm font-medium text-slate-600">Hari ini: {{ date('d M Y') }}</span>
            </div>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-lg">
            <!-- TAHAP 1: STOK BAHAN BAKU -->
            <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-lg lg:col-span-1">
                <h3 class="font-bold text-slate-800 text-lg mb-md flex items-center gap-sm border-b pb-sm">
                    <span class="material-symbols-outlined text-amber-600">inventory</span> Gudang Bahan Baku
                </h3>

                <div class="space-y-sm">
                    @forelse($bahanBakus as $bb)
                    <div class="flex items-center justify-between p-sm border border-slate-100 rounded-lg hover:bg-slate-50 transition-all">
                        <div>
                            <p class="font-bold text-slate-800 text-sm">{{ $bb->nama_bahan }}</p>
                            <span class="text-xs text-slate-400">Tipe: {{ $bb->satuan }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-md font-mono font-bold block @if($bb->stok_sekarang < 200) text-red-600 @elseif($bb->stok_sekarang < 500) text-amber-600 @else text-slate-700 @endif">
                                {{ number_format($bb->stok_sekarang, 2) }}
                            </span>
                            <span class="text-[10px] font-bold px-1.5 py-0.5 rounded @if($bb->stok_sekarang < 200) bg-red-100 text-red-700 @elseif($bb->stok_sekarang < 500) bg-amber-100 text-amber-700 @else bg-slate-100 text-slate-600 @endif uppercase">
                                @if($bb->stok_sekarang < 200) Kritis @elseif($bb->stok_sekarang < 500) Tipis @else Aman @endif
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-lg text-slate-400 font-semibold">
                        Belum ada bahan baku terdaftar.
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- TAHAP 2: RIWAYAT TRANSAKSI -->
            <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-lg lg:col-span-2">
                <h3 class="font-bold text-slate-800 text-lg mb-md flex items-center gap-sm border-b pb-sm">
                    <span class="material-symbols-outlined text-amber-600">receipt_long</span> Log Riwayat Transaksi (POS)
                </h3>

                <div class="space-y-md">
                    @forelse($transaksis as $tx)
                    <div class="border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                        <div class="bg-slate-50 px-md py-sm flex justify-between items-center border-b border-slate-150">
                            <div>
                                <span class="text-xs text-slate-400 font-bold">NOTA #TX-{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}</span>
                                <h4 class="font-bold text-slate-800 text-sm mt-xs">Kasir: {{ $tx->kasir->name ?? 'Kasir Default' }}</h4>
                            </div>
                            <div class="text-right">
                                <span class="text-xs text-slate-500 font-mono font-medium block">{{ $tx->created_at->format('d M, H:i') }}</span>
                                <span class="text-xs bg-amber-100 text-amber-800 px-2 py-0.5 rounded font-bold uppercase">{{ $tx->metode_pembayaran }}</span>
                            </div>
                        </div>
                        <div class="p-md">
                            <div class="space-y-xs">
                                @foreach($tx->details as $dt)
                                <div class="flex justify-between text-xs font-medium">
                                    <span class="text-slate-600">{{ $dt->menu->nama_menu ?? 'Menu Terhapus' }} (x{{ $dt->qty }})</span>
                                    <span class="text-slate-800 font-mono">Rp {{ number_format(($dt->menu->harga_jual ?? 0) * $dt->qty, 0, ',', '.') }}</span>
                                </div>
                                @endforeach
                            </div>
                            <div class="border-t border-dashed border-slate-150 mt-sm pt-xs flex justify-between items-center font-bold text-sm text-slate-800">
                                <span>TOTAL BAYAR</span>
                                <span class="text-secondary font-mono">Rp {{ number_format($tx->total_bayar, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="py-xl text-center text-slate-400 font-semibold border-2 border-dashed border-slate-200 rounded-xl">
                        Belum ada riwayat transaksi POS yang tercatat.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

</body>
</html>
