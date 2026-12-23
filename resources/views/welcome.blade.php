<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Satu.rasi | Sistem POS &amp; Operasional</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/app-icon.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #F4F6FB; color: #0B132B; font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        a[href], button:not(:disabled) { cursor: pointer; }
        :focus-visible { outline: 2px solid #0220F4; outline-offset: 2px; }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <header class="bg-mor-blue text-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/app-icon.jpg') }}" alt="Logo Satu.rasi" width="36" height="36" class="w-9 h-9 rounded-md object-cover border border-white/25">
                <span class="font-extrabold tracking-tight text-lg">Satu.rasi</span>
            </div>
            <nav aria-label="Navigasi utama">
                <a href="{{ route('login') }}" class="inline-flex items-center min-h-[44px] px-4 rounded-lg bg-white text-mor-blue text-sm font-bold hover:bg-mor-tint transition-colors">
                    Masuk PIN Staf
                </a>
            </nav>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center p-4 sm:p-6">
        <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 bg-white border border-mor-border rounded-2xl overflow-hidden shadow-sm">
            <div class="lg:col-span-5 bg-mor-blue text-white p-8 sm:p-12 flex flex-col items-center justify-center text-center">
                <img src="{{ asset('images/app-icon.jpg') }}" alt="Logo Satu.rasi" width="220" height="220" fetchpriority="high" class="w-48 h-48 sm:w-56 sm:h-56 rounded-2xl object-cover border border-white/20">
            </div>
            <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-center">
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-mor-ink">Portal Operasional Satu.rasi</h1>
                <p class="text-base text-mor-muted mt-3 leading-relaxed">
                    Kelola transaksi kasir harian, pemotongan stok bahan baku otomatis berdasarkan resep, serta laporan shift dalam satu sistem.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-xl bg-mor-blue text-white font-bold text-sm hover:bg-mor-dark transition-colors">
                        Masuk Terminal PIN
                    </a>
                    <a href="{{ route('kasir.index') }}" class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-xl bg-white border border-mor-border text-mor-ink font-semibold text-sm hover:border-mor-blue hover:text-mor-blue transition-colors">
                        Buka Kasir POS
                    </a>
                    <a href="{{ route('owner.dashboard') }}" class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-xl bg-white border border-mor-border text-mor-ink font-semibold text-sm hover:border-mor-blue hover:text-mor-blue transition-colors">
                        Dashboard Owner
                    </a>
                </div>
            </div>
        </div>
    </main>

    <footer class="py-5 text-center text-xs text-mor-muted">
        &copy; {{ date('Y') }} Satu.rasi. Sistem POS &amp; Manajemen Stok.
    </footer>
</body>
</html>
