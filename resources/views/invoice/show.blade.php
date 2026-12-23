<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #INV-{{ str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }} | Satu.rasi</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/app-icon.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        mor: {
                            blue: '#0220F4',
                            dark: '#0118C7',
                            tint: '#E8EDFF',
                            mist: '#F4F6FB',
                            border: '#D8E0F0',
                            ink: '#0B132B',
                            muted: '#4A5568',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        mono: ['"IBM Plex Mono"', 'ui-monospace', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #F4F6FB;
            color: #0B132B;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        button, a[href] { cursor: pointer; }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        @media print {
            @page {
                margin: 6mm;
            }
            body {
                background: #FFFFFF !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .invoice-sheet {
                box-shadow: none !important;
                border: none !important;
                max-width: 100% !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="min-h-screen py-6 px-4 flex flex-col items-center">
    <!-- Action Bar (Hidden on Print) -->
    <div class="no-print w-full max-w-[400px] mb-4 flex items-center justify-between gap-2.5">
        <a href="{{ route('history.index') }}"
           class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-4 rounded-xl bg-white border border-mor-border text-sm font-bold text-mor-ink hover:border-mor-blue hover:text-mor-blue transition-colors">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <span>Kembali</span>
        </a>
        <button type="button"
                onclick="window.print()"
                class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 rounded-xl bg-mor-blue text-white text-sm font-bold hover:bg-mor-dark active:scale-[0.98] transition-all shadow-sm">
            <i class="bi bi-printer-fill" aria-hidden="true"></i>
            <span>Cetak Invoice</span>
        </button>
    </div>

    <!-- Printable Invoice Sheet -->
    <main class="invoice-sheet w-full max-w-[400px] bg-white border border-mor-border rounded-2xl shadow-sm overflow-hidden">
        <!-- Brand Header -->
        <header class="px-6 pt-6 pb-5 text-center border-b border-dashed border-mor-border">
            <img src="{{ asset('images/app-icon.jpg') }}"
                 alt="Logo Satu.rasi"
                 width="64"
                 height="64"
                 class="w-16 h-16 rounded-xl object-cover mx-auto border border-mor-border">
            <h1 class="text-xl font-extrabold tracking-tight text-mor-blue mt-3">Satu.rasi</h1>
            <p class="text-xs text-mor-muted mt-0.5">Struk Pembayaran</p>
        </header>

        <!-- Invoice Metadata -->
        <section class="px-6 py-4 border-b border-dashed border-mor-border space-y-1.5 text-xs">
            <div class="flex justify-between gap-2">
                <span class="text-mor-muted">No. Invoice</span>
                <span class="font-mono font-bold text-mor-ink">#INV-{{ str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-mor-muted">Tanggal &amp; Jam</span>
                <span class="font-mono font-medium text-mor-ink tabular-nums">{{ $transaksi->created_at->format('d M Y, H:i') }} WIB</span>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-mor-muted">Shift</span>
                <span class="font-semibold text-mor-ink">{{ $transaksi->shift ?? 'Shift Pagi' }}</span>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-mor-muted">Kasir</span>
                <span class="font-semibold text-mor-ink">{{ $transaksi->kasir->name ?? 'Kasir Satu.rasi' }}</span>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-mor-muted">Pembayaran</span>
                <span class="font-bold text-mor-blue">Via {{ $transaksi->metode_pembayaran }}</span>
            </div>
        </section>

        <!-- Line Items -->
        <section class="px-6 py-4 border-b border-dashed border-mor-border">
            <p class="text-[11px] font-bold uppercase tracking-wider text-mor-muted mb-3">Rincian Pesanan</p>
            <div class="space-y-3">
                @foreach($transaksi->details as $dt)
                    @php
                        $harga = (int) ($dt->menu->harga_jual ?? 0);
                        $subtotal = $harga * (int) $dt->qty;
                    @endphp
                    <div class="flex items-start justify-between gap-3 text-sm">
                        <div class="min-w-0">
                            <p class="font-bold text-mor-ink leading-snug">{{ $dt->menu->nama_menu ?? 'Menu Terhapus' }}</p>
                            <p class="font-mono text-xs text-mor-muted tabular-nums mt-0.5">
                                {{ $dt->qty }} &times; Rp {{ number_format($harga, 0, ',', '.') }}
                            </p>
                        </div>
                        <span class="font-mono font-semibold text-mor-ink tabular-nums shrink-0">
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </span>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Total -->
        <section class="px-6 py-4 bg-mor-mist/70 border-b border-dashed border-mor-border space-y-1.5">
            <div class="flex justify-between text-xs text-mor-muted">
                <span>Total Item</span>
                <span class="font-mono font-semibold text-mor-ink tabular-nums">{{ $transaksi->details->sum('qty') }} item</span>
            </div>
            <div class="flex justify-between items-baseline pt-1">
                <span class="text-sm font-extrabold text-mor-ink uppercase">Total Bayar</span>
                <span class="font-mono text-xl font-extrabold text-mor-blue tabular-nums">
                    Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}
                </span>
            </div>
        </section>

        <!-- Footer -->
        <footer class="px-6 py-5 text-center space-y-1">
            <p class="text-xs font-bold text-mor-ink">Terima kasih telah berkunjung ke Satu.rasi</p>
            <p class="text-[11px] text-mor-muted">Simpan struk ini sebagai bukti pembayaran yang sah.</p>
        </footer>
    </main>

    @if(request()->boolean('autoprint'))
        <script>
            window.addEventListener('load', () => {
                setTimeout(() => window.print(), 250);
            });
        </script>
    @endif
</body>
</html>
