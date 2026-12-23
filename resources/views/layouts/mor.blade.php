<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Satu.rasi')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/app-icon.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        mor: {
                            blue: '#0220F4',
                            dark: '#0118C7',
                            deep: '#011194',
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
        :root {
            --mor-blue: #0220F4;
            --mor-dark: #0118C7;
            --mor-tint: #E8EDFF;
            --mor-mist: #F4F6FB;
            --mor-border: #D8E0F0;
            --mor-ink: #0B132B;
            --mor-muted: #4A5568;
        }
        body {
            background-color: var(--mor-mist);
            color: var(--mor-ink);
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .bi {
            line-height: 1;
            vertical-align: -0.05em;
        }
        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }
        a[href],
        button:not(:disabled),
        summary,
        select:not(:disabled),
        label[for],
        input[type="checkbox"]:not(:disabled),
        input[type="radio"]:not(:disabled),
        [role="button"]:not([aria-disabled="true"]),
        [role="tab"]:not([aria-disabled="true"]) {
            cursor: pointer;
        }
        button:disabled,
        select:disabled,
        input:disabled,
        [aria-disabled="true"] {
            cursor: not-allowed;
        }
        :focus-visible {
            outline: 2px solid #0220F4;
            outline-offset: 2px;
        }
        /* Unified Satu.rasi Button System */
        .mor-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            min-height: 44px;
            padding: 0.5rem 1rem;
            border-radius: 0.75rem;
            font-size: 0.875rem;
            font-weight: 700;
            line-height: 1.25;
            white-space: nowrap;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, transform 0.1s ease, box-shadow 0.15s ease;
        }
        .mor-btn:active:not(:disabled) {
            transform: scale(0.98);
        }
        .mor-btn:disabled {
            opacity: 0.5;
        }
        .mor-btn-primary {
            background-color: #0220F4;
            color: #FFFFFF;
            border: 1px solid #0220F4;
            box-shadow: 0 1px 2px rgba(2, 32, 244, 0.18);
        }
        .mor-btn-primary:hover:not(:disabled) {
            background-color: #0118C7;
            border-color: #0118C7;
        }
        .mor-btn-secondary {
            background-color: #FFFFFF;
            color: #0B132B;
            border: 1px solid #D8E0F0;
        }
        .mor-btn-secondary:hover:not(:disabled) {
            border-color: #0220F4;
            color: #0220F4;
            background-color: #F4F6FB;
        }
        .mor-btn-soft {
            background-color: #E8EDFF;
            color: #0220F4;
            border: 1px solid rgba(2, 32, 244, 0.2);
        }
        .mor-btn-soft:hover:not(:disabled) {
            background-color: #0220F4;
            color: #FFFFFF;
            border-color: #0220F4;
        }
        .mor-btn-danger {
            background-color: #FFFFFF;
            color: #B91C1C;
            border: 1px solid #D8E0F0;
        }
        .mor-btn-danger:hover:not(:disabled) {
            background-color: #FEF2F2;
            border-color: #FCA5A5;
            color: #991B1B;
        }
        .mor-btn-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 0.75rem;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, transform 0.1s ease;
        }
        .mor-btn-icon:active:not(:disabled) {
            transform: scale(0.96);
        }
        /* Collapsible Desktop Sidebar */
        @media (min-width: 1024px) {
            #desktop-sidebar {
                width: 16rem;
                transition: width 0.2s ease;
            }
            #main-workspace {
                padding-left: 16rem;
                transition: padding-left 0.2s ease;
            }
            body.sidebar-collapsed #desktop-sidebar {
                width: 5rem;
            }
            body.sidebar-collapsed #main-workspace {
                padding-left: 5rem;
            }
            body.sidebar-collapsed .sidebar-label {
                display: none;
            }
            body.sidebar-collapsed .sidebar-brand-header {
                padding: 1rem 0.5rem;
            }
            body.sidebar-collapsed .sidebar-brand-row {
                flex-direction: column;
                justify-content: center;
                align-items: center;
                gap: 0.625rem;
            }
            body.sidebar-collapsed .sidebar-nav-link {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
            }
            body.sidebar-collapsed .sidebar-user-box {
                flex-direction: column;
                padding: 0.5rem;
                gap: 0.5rem;
            }
            body.sidebar-collapsed #sidebar-collapse-icon {
                transform: rotate(180deg);
            }
        }
        .mor-scroll::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .mor-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .mor-scroll::-webkit-scrollbar-thumb {
            background: #B9C6E4;
            border-radius: 9999px;
        }
        .mor-scroll::-webkit-scrollbar-thumb:hover {
            background: #0220F4;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
        @media print {
            body * {
                visibility: hidden !important;
            }
            #invoice-print-area,
            #invoice-print-area * {
                visibility: visible !important;
            }
            #invoice-print-area {
                position: fixed !important;
                inset: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                background: #FFFFFF !important;
                padding: 8mm !important;
                margin: 0 !important;
                border: none !important;
                box-shadow: none !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen bg-mor-mist text-mor-ink antialiased selection:bg-mor-tint selection:text-mor-blue">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[200] focus:bg-mor-blue focus:text-white focus:px-4 focus:py-2 focus:rounded-lg focus:font-semibold">
        Lewati ke konten utama
    </a>

    @php
        $currentRole = Auth::user()?->role ?? 'Shift Pagi';
        $isManagement = in_array($currentRole, ['Owner', 'Headbar'], true);
        $pendingApprovalCount = $isManagement
            ? \App\Models\PengajuanPerubahan::where('status', 'menunggu')->count()
            : 0;

        $allNavItems = [
            [
                'label' => 'Kasir POS',
                'short' => 'Kasir',
                'route' => 'kasir.index',
                'href' => route('kasir.index'),
                'icon' => 'bi-shop',
                'roles' => ['Headbar', 'Shift Pagi', 'Shift Malam'],
            ],
            [
                'label' => 'History Pembayaran',
                'short' => 'History',
                'route' => 'history.index',
                'href' => route('history.index'),
                'icon' => 'bi-receipt-cutoff',
                'roles' => ['Owner', 'Headbar', 'Shift Pagi', 'Shift Malam'],
            ],
            [
                'label' => 'Dashboard',
                'short' => 'Dashboard',
                'route' => 'owner.dashboard',
                'href' => route('owner.dashboard'),
                'icon' => 'bi-speedometer2',
                'roles' => ['Owner', 'Headbar'],
            ],
            [
                'label' => 'Stok & Transaksi',
                'short' => 'Stok',
                'route' => 'stok.index',
                'href' => route('stok.index'),
                'icon' => 'bi-box-seam',
                'roles' => ['Owner', 'Headbar'],
            ],
            [
                'label' => 'Resep Menu',
                'short' => 'Resep',
                'route' => 'resep.index',
                'href' => route('resep.index'),
                'icon' => 'bi-journal-text',
                'roles' => ['Owner', 'Headbar'],
            ],
            [
                'label' => 'Persetujuan',
                'short' => 'Setuju',
                'route' => 'persetujuan.index',
                'href' => route('persetujuan.index'),
                'icon' => 'bi-check2-square',
                'roles' => ['Owner', 'Headbar'],
                'badge' => $pendingApprovalCount,
            ],
        ];

        $navItems = array_values(array_filter(
            $allNavItems,
            fn ($item) => in_array($currentRole, $item['roles'], true)
        ));

        $homeHref = $isManagement ? route('owner.dashboard') : route('kasir.index');
        $activeRoute = $activeNav ?? (request()->route()?->getName() ?? '');
        $userName = Auth::user()->name ?? 'Tim Satu.rasi';
        $userRoleLabel = $currentRole;
        $userInitial = strtoupper(substr($userName, 0, 1));
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Desktop Sidebar (Collapsible) -->
        <aside id="desktop-sidebar" class="hidden lg:flex lg:flex-col lg:fixed lg:inset-y-0 bg-mor-blue text-white z-40">
            <div class="sidebar-brand-header px-4 py-5 border-b border-white/15">
                <div class="sidebar-brand-row flex items-center justify-between gap-2">
                    <a href="{{ $homeHref }}" class="flex items-center gap-3 group min-w-0" title="Satu.rasi">
                        <img src="{{ asset('images/app-icon.jpg') }}" alt="Logo Satu.rasi" width="44" height="44" class="w-11 h-11 rounded-lg object-cover border border-white/25 shrink-0">
                        <div class="sidebar-label min-w-0">
                            <span class="block text-base font-extrabold tracking-tight leading-none text-white truncate">Satu.rasi</span>
                            <span class="block text-xs text-white/80 mt-1 font-medium truncate">Sistem POS &amp; Stok</span>
                        </div>
                    </a>
                    <button type="button"
                            id="sidebar-collapse-btn"
                            aria-label="Minimize atau perluas sidebar"
                            title="Minimize / Perluas Sidebar"
                            class="w-9 h-9 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center shrink-0 transition-colors">
                        <i id="sidebar-collapse-icon" class="bi bi-chevron-double-left text-sm transition-transform" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <nav aria-label="Navigasi utama" class="flex-1 px-3 py-5 space-y-1.5 overflow-y-auto">
                @foreach($navItems as $item)
                    @php $isActive = $activeRoute === $item['route']; @endphp
                    <a href="{{ $item['href'] }}"
                       title="{{ $item['label'] }}"
                       aria-current="{{ $isActive ? 'page' : 'false' }}"
                       class="sidebar-nav-link flex items-center gap-3 px-3.5 min-h-[44px] rounded-lg text-sm font-semibold transition-colors {{ $isActive ? 'bg-white text-mor-blue shadow-sm' : 'text-white/90 hover:bg-white/12 hover:text-white' }}">
                        <i class="bi {{ $item['icon'] }} text-lg shrink-0" aria-hidden="true"></i>
                        <span class="sidebar-label truncate flex-1">{{ $item['label'] }}</span>
                        @if(!empty($item['badge']))
                            <span class="sidebar-label px-2 py-0.5 rounded-full text-[11px] font-extrabold {{ $isActive ? 'bg-mor-blue text-white' : 'bg-amber-400 text-mor-ink' }}">{{ $item['badge'] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="p-3 border-t border-white/15">
                <div class="sidebar-user-box flex items-center justify-between gap-2.5 bg-white/10 rounded-xl px-3 py-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-lg bg-white text-mor-blue font-bold text-sm flex items-center justify-center shrink-0" title="{{ $userName }}" aria-hidden="true">
                            {{ $userInitial }}
                        </div>
                        <div class="sidebar-label min-w-0">
                            <p class="text-sm font-semibold text-white truncate leading-tight">{{ $userName }}</p>
                            <p class="text-xs text-white/80 truncate">{{ $userRoleLabel }}</p>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                aria-label="Keluar dari akun"
                                title="Keluar"
                                class="w-10 h-10 rounded-lg flex items-center justify-center text-white/90 hover:bg-white/15 hover:text-white transition-colors">
                            <i class="bi bi-box-arrow-right text-lg" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Mobile Top Bar -->
        <header class="lg:hidden sticky top-0 z-40 bg-mor-blue text-white border-b border-white/15 px-4 h-16 flex items-center justify-between">
            <a href="{{ $homeHref }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/app-icon.jpg') }}" alt="Logo Satu.rasi" width="36" height="36" class="w-9 h-9 rounded-md object-cover border border-white/25">
                <span class="font-extrabold tracking-tight text-base">Satu.rasi</span>
            </a>
            <button type="button"
                    id="mobile-menu-open"
                    aria-expanded="false"
                    aria-controls="mobile-drawer"
                    class="inline-flex items-center gap-1.5 min-h-[44px] px-3 rounded-lg bg-white/12 hover:bg-white/20 text-white text-sm font-semibold transition-colors">
                <i class="bi bi-list text-lg" aria-hidden="true"></i>
                <span>Menu</span>
            </button>
        </header>

        <!-- Mobile Drawer -->
        <div id="mobile-drawer" class="hidden fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true" aria-label="Menu navigasi">
            <div id="mobile-drawer-backdrop" class="fixed inset-0 bg-mor-ink/50"></div>
            <div class="fixed inset-y-0 left-0 w-72 max-w-[85vw] bg-mor-blue text-white flex flex-col shadow-xl">
                <div class="px-4 h-16 flex items-center justify-between border-b border-white/15">
                    <div class="flex items-center gap-2.5">
                        <img src="{{ asset('images/app-icon.jpg') }}" alt="Logo Satu.rasi" width="36" height="36" class="w-9 h-9 rounded-md object-cover border border-white/25">
                        <span class="font-extrabold text-base">Satu.rasi</span>
                    </div>
                    <button type="button"
                            id="mobile-menu-close"
                            aria-label="Tutup menu"
                            class="w-11 h-11 rounded-lg flex items-center justify-center text-white hover:bg-white/15">
                        <i class="bi bi-x-lg text-base" aria-hidden="true"></i>
                    </button>
                </div>
                <nav aria-label="Navigasi seluler" class="flex-1 p-3 space-y-1.5 overflow-y-auto">
                    @foreach($navItems as $item)
                        @php $isActive = $activeRoute === $item['route']; @endphp
                        <a href="{{ $item['href'] }}"
                           aria-current="{{ $isActive ? 'page' : 'false' }}"
                           class="flex items-center gap-3 px-3.5 min-h-[44px] rounded-lg text-sm font-semibold transition-colors {{ $isActive ? 'bg-white text-mor-blue' : 'text-white/90 hover:bg-white/12' }}">
                            <i class="bi {{ $item['icon'] }} text-base" aria-hidden="true"></i>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
                <div class="p-4 border-t border-white/15">
                    <div class="flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold truncate">{{ $userName }}</p>
                            <p class="text-xs text-white/80">{{ $userRoleLabel }}</p>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="min-h-[44px] px-3 rounded-lg bg-white/12 hover:bg-white/20 text-white text-sm font-semibold flex items-center gap-1.5">
                                <i class="bi bi-box-arrow-right text-base" aria-hidden="true"></i>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Workspace -->
        <div id="main-workspace" class="flex-1 flex flex-col min-w-0 pb-20 lg:pb-0">
            <main id="main-content" class="flex-1 w-full @yield('main_class', 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8')">
                @if(session('access_denied'))
                    <div class="mb-5 bg-amber-50 border border-amber-200 text-amber-900 rounded-xl px-4 py-3 text-sm font-medium flex items-center gap-2" role="alert">
                        <i class="bi bi-shield-exclamation text-base shrink-0" aria-hidden="true"></i>
                        <span>{{ session('access_denied') }}</span>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>

        <!-- Mobile Bottom Quick Nav -->
        <nav aria-label="Navigasi cepat" class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-white border-t border-mor-border grid {{ count($navItems) === 2 ? 'grid-cols-2' : 'grid-cols-5' }} h-16 px-1">
            @foreach($navItems as $item)
                @php $isActive = $activeRoute === $item['route']; @endphp
                <a href="{{ $item['href'] }}"
                   aria-current="{{ $isActive ? 'page' : 'false' }}"
                   class="flex flex-col items-center justify-center gap-1 min-h-[44px] rounded-lg text-xs font-semibold {{ $isActive ? 'text-mor-blue bg-mor-tint/60' : 'text-mor-muted hover:text-mor-blue' }}">
                    <i class="bi {{ $item['icon'] }} text-base" aria-hidden="true"></i>
                    <span>{{ $item['short'] }}</span>
                </a>
            @endforeach
        </nav>
    </div>

    <!-- Global Popup Modal Cetak Invoice -->
    <div id="global-invoice-modal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="invoice-modal-title">
        <div id="global-invoice-backdrop" class="no-print fixed inset-0 bg-mor-ink/55"></div>
        <div class="relative bg-white border border-mor-border rounded-2xl w-full max-w-[420px] max-h-[90vh] overflow-y-auto mor-scroll shadow-2xl">
            <div class="no-print px-5 py-3.5 border-b border-mor-border bg-mor-mist flex items-center justify-between gap-2">
                <h2 id="invoice-modal-title" class="text-sm font-extrabold text-mor-ink flex items-center gap-2">
                    <i class="bi bi-receipt text-mor-blue" aria-hidden="true"></i>
                    <span>Preview Invoice</span>
                </h2>
                <button type="button" id="close-invoice-modal" aria-label="Tutup invoice" class="mor-btn-icon w-9 h-9 bg-white border border-mor-border text-mor-muted hover:border-mor-blue hover:text-mor-blue">
                    <i class="bi bi-x-lg text-sm" aria-hidden="true"></i>
                </button>
            </div>

            <div id="invoice-loading" class="no-print py-12 text-center text-sm font-medium text-mor-muted">
                Memuat data invoice...
            </div>

            <div id="invoice-error" class="no-print hidden p-6 text-center text-sm font-semibold text-red-700"></div>

            <!-- Printable Receipt Area -->
            <div id="invoice-print-area" class="hidden">
                <div class="px-6 pt-5 pb-4 text-center border-b border-dashed border-mor-border">
                    <img src="{{ asset('images/app-icon.jpg') }}" alt="Logo Satu.rasi" width="56" height="56" class="w-14 h-14 rounded-xl object-cover mx-auto border border-mor-border">
                    <p class="text-lg font-extrabold tracking-tight text-mor-blue mt-2.5">Satu.rasi</p>
                    <p id="inv-subtitle" class="text-xs font-semibold text-mor-muted">Struk Pembayaran</p>
                </div>

                <div id="inv-meta" class="px-6 py-3.5 border-b border-dashed border-mor-border space-y-1.5 text-xs"></div>

                <div id="inv-body" class="px-6 py-3.5 border-b border-dashed border-mor-border space-y-3"></div>

                <div id="inv-summary" class="px-6 py-3.5 bg-mor-mist/70 border-b border-dashed border-mor-border space-y-1.5"></div>

                <div class="px-6 py-4 text-center space-y-0.5">
                    <p id="inv-footer-main" class="text-xs font-bold text-mor-ink">Terima kasih telah berkunjung ke Satu.rasi</p>
                    <p id="inv-footer-sub" class="text-[11px] text-mor-muted">Simpan struk ini sebagai bukti pembayaran yang sah.</p>
                </div>
            </div>

            <!-- Modal Footer Actions -->
            <div class="no-print px-5 py-3.5 bg-mor-mist border-t border-mor-border grid grid-cols-2 gap-2.5">
                <button type="button" id="cancel-invoice-modal" class="mor-btn mor-btn-secondary">Tutup</button>
                <button type="button" id="print-invoice-btn" class="mor-btn mor-btn-primary">
                    <i class="bi bi-printer-fill" aria-hidden="true"></i>
                    <span>Cetak Struk</span>
                </button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const drawer = document.getElementById('mobile-drawer');
            const openBtn = document.getElementById('mobile-menu-open');
            const closeBtn = document.getElementById('mobile-menu-close');
            const backdrop = document.getElementById('mobile-drawer-backdrop');

            function setDrawer(open) {
                if (!drawer || !openBtn) return;
                drawer.classList.toggle('hidden', !open);
                openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (open && closeBtn) closeBtn.focus();
                if (!open) openBtn.focus();
            }

            if (openBtn) openBtn.addEventListener('click', () => setDrawer(true));
            if (closeBtn) closeBtn.addEventListener('click', () => setDrawer(false));
            if (backdrop) backdrop.addEventListener('click', () => setDrawer(false));

            // Desktop Sidebar Minimize Toggle (persisted in localStorage)
            const collapseBtn = document.getElementById('sidebar-collapse-btn');
            if (localStorage.getItem('mor_sidebar_collapsed') === '1') {
                document.body.classList.add('sidebar-collapsed');
            }
            collapseBtn?.addEventListener('click', () => {
                const collapsed = document.body.classList.toggle('sidebar-collapsed');
                localStorage.setItem('mor_sidebar_collapsed', collapsed ? '1' : '0');
            });

            // Global Invoice & Shift Receipt Popup Controller (Youtap POS Style)
            const invModal = document.getElementById('global-invoice-modal');
            const invTitle = document.getElementById('invoice-modal-title');
            const invLoading = document.getElementById('invoice-loading');
            const invError = document.getElementById('invoice-error');
            const invArea = document.getElementById('invoice-print-area');
            const invPrintBtn = document.getElementById('print-invoice-btn');
            const invCancelBtn = document.getElementById('cancel-invoice-modal');
            const invSubtitle = document.getElementById('inv-subtitle');
            const invMeta = document.getElementById('inv-meta');
            const invBody = document.getElementById('inv-body');
            const invSummary = document.getElementById('inv-summary');
            const invFooterMain = document.getElementById('inv-footer-main');
            const invFooterSub = document.getElementById('inv-footer-sub');

            let pendingRedirectUrl = null;

            function formatRp(n) {
                return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
            }

            function closeInvoiceModal() {
                invModal?.classList.add('hidden');
                if (pendingRedirectUrl) {
                    const target = pendingRedirectUrl;
                    pendingRedirectUrl = null;
                    window.location.href = target;
                }
            }

            function rowHtml(label, val, cls = 'font-semibold text-mor-ink') {
                return `<div class="flex justify-between gap-2"><span class="text-mor-muted">${label}</span><span class="${cls} text-right">${val}</span></div>`;
            }

            window.openInvoiceModal = async function (transaksiId, cashInfo = null) {
                if (!invModal) return;
                pendingRedirectUrl = null;
                invTitle.innerHTML = '<i class="bi bi-receipt text-mor-blue" aria-hidden="true"></i><span>Invoice Transaksi</span>';
                invCancelBtn.textContent = cashInfo ? 'Transaksi Baru' : 'Tutup';
                invModal.classList.remove('hidden');
                invLoading.classList.remove('hidden');
                invError.classList.add('hidden');
                invArea.classList.add('hidden');
                invPrintBtn.disabled = true;

                try {
                    const res = await fetch(`{{ url('/invoice') }}/${transaksiId}/json`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!res.ok) throw new Error('Gagal memuat invoice');
                    const data = await res.json();

                    invSubtitle.textContent = 'Struk Pembayaran';
                    invMeta.innerHTML = [
                        rowHtml('No. Invoice', data.nomor, 'font-mono font-bold text-mor-ink'),
                        rowHtml('Tanggal & Jam', data.tanggal, 'font-mono text-mor-ink tabular-nums'),
                        rowHtml('Shift', data.shift),
                        rowHtml('Tipe Pesanan', data.tipe_pesanan || 'Dine In', 'font-bold text-mor-ink'),
                        rowHtml('Kasir', data.kasir),
                        rowHtml('Pembayaran', 'Via ' + data.metode_pembayaran, 'font-bold text-mor-blue'),
                    ].join('');

                    invBody.classList.remove('hidden');
                    invBody.innerHTML = `
                        <p class="text-[11px] font-bold uppercase tracking-wider text-mor-muted">Rincian Pesanan</p>
                        <div class="space-y-2.5">
                            ${(data.items || []).map(it => `
                                <div class="flex items-start justify-between gap-3 text-sm">
                                    <div class="min-w-0">
                                        <p class="font-bold text-mor-ink leading-snug">${it.nama_menu}</p>
                                        <p class="font-mono text-xs text-mor-muted tabular-nums mt-0.5">${it.qty} &times; ${formatRp(it.harga)}</p>
                                    </div>
                                    <span class="font-mono font-semibold text-mor-ink tabular-nums shrink-0">${formatRp(it.subtotal)}</span>
                                </div>
                            `).join('')}
                        </div>
                    `;

                    let summaryHtml = `
                        <div class="flex justify-between text-xs text-mor-muted">
                            <span>Total Item</span>
                            <span class="font-mono font-semibold text-mor-ink tabular-nums">${data.total_item} item</span>
                        </div>
                        <div class="flex justify-between items-baseline pt-1">
                            <span class="text-sm font-extrabold text-mor-ink uppercase">Total Bayar</span>
                            <span class="font-mono text-xl font-extrabold text-mor-blue tabular-nums">${formatRp(data.total_bayar)}</span>
                        </div>
                    `;
                    if (cashInfo && cashInfo.received > 0) {
                        const change = Math.max(0, cashInfo.received - data.total_bayar);
                        summaryHtml += `
                            <div class="pt-1.5 mt-1.5 border-t border-dashed border-mor-border space-y-1 text-xs">
                                ${rowHtml('Tunai Diterima', formatRp(cashInfo.received), 'font-mono font-semibold text-mor-ink tabular-nums')}
                                ${rowHtml('Kembalian', formatRp(change), 'font-mono font-bold text-green-700 tabular-nums')}
                            </div>
                        `;
                    }
                    invSummary.innerHTML = summaryHtml;
                    invFooterMain.textContent = 'Terima kasih telah berkunjung ke Satu.rasi';
                    invFooterSub.textContent = 'Simpan struk ini sebagai bukti pembayaran yang sah.';

                    invLoading.classList.add('hidden');
                    invArea.classList.remove('hidden');
                    invPrintBtn.disabled = false;
                } catch {
                    invLoading.classList.add('hidden');
                    invError.textContent = 'Gagal memuat detail invoice. Silakan coba lagi.';
                    invError.classList.remove('hidden');
                }
            };

            window.showShiftReceiptData = function (data, redirectUrl = null) {
                if (!invModal || !data) return;
                pendingRedirectUrl = redirectUrl;
                const isBuka = data.type === 'buka';

                invTitle.innerHTML = isBuka
                    ? '<i class="bi bi-unlock-fill text-mor-blue" aria-hidden="true"></i><span>Struk Buka Kasir</span>'
                    : '<i class="bi bi-lock-fill text-mor-blue" aria-hidden="true"></i><span>Laporan Tutup Kasir</span>';
                invCancelBtn.textContent = redirectUrl ? 'Selesai & Keluar' : 'Tutup';
                invModal.classList.remove('hidden');
                invLoading.classList.add('hidden');
                invError.classList.add('hidden');

                invSubtitle.textContent = isBuka ? 'BUKTI BUKA KASIR' : 'LAPORAN TUTUP KASIR';
                invMeta.innerHTML = [
                    rowHtml('No. Dokumen', data.nomor, 'font-mono font-bold text-mor-ink'),
                    rowHtml('Tanggal', data.tanggal, 'font-mono text-mor-ink'),
                    rowHtml(isBuka ? 'Jam Buka' : 'Jam Tutup', data.waktu, 'font-mono text-mor-ink'),
                    rowHtml('Shift', data.shift, 'font-bold text-mor-blue'),
                    rowHtml('Petugas', data.petugas),
                ].join('');

                if (isBuka) {
                    invBody.classList.add('hidden');
                    invBody.innerHTML = '';
                    invSummary.innerHTML = `
                        <div class="flex justify-between items-baseline">
                            <span class="text-sm font-extrabold text-mor-ink uppercase">Kas Awal di Laci</span>
                            <span class="font-mono text-xl font-extrabold text-mor-blue tabular-nums">${formatRp(data.kas_awal)}</span>
                        </div>
                        ${data.catatan ? `<p class="text-xs text-mor-muted pt-1.5 border-t border-dashed border-mor-border">Catatan: ${data.catatan}</p>` : ''}
                    `;
                    invFooterMain.textContent = 'Kasir Satu.rasi siap melayani transaksi';
                    invFooterSub.textContent = 'Simpan bukti pembukaan kas awal ini untuk rekonsiliasi shift.';
                } else {
                    invBody.classList.remove('hidden');
                    const metodeRows = (data.rekap_metode || []).map(r => `
                        <div class="flex justify-between text-xs ${r.jumlah > 0 ? '' : 'opacity-55'}">
                            <span class="text-mor-ink font-medium">${r.metode} (${r.jumlah}x)</span>
                            <span class="font-mono tabular-nums text-mor-ink">${formatRp(r.total)}</span>
                        </div>
                    `).join('');

                    const menuRows = (data.menu_terjual || []).length > 0
                        ? (data.menu_terjual || []).map(m => `
                            <div class="flex justify-between gap-2 text-xs">
                                <span class="text-mor-ink truncate">${m.nama_menu} (${m.qty}x)</span>
                                <span class="font-mono tabular-nums text-mor-ink shrink-0">${formatRp(m.subtotal)}</span>
                            </div>
                        `).join('')
                        : '<p class="text-xs text-mor-muted">Belum ada menu terjual.</p>';

                    invBody.innerHTML = `
                        <div class="space-y-1.5">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-mor-muted">Pembayaran per Sumber</p>
                            ${metodeRows}
                        </div>
                        <div class="pt-2.5 border-t border-dashed border-mor-border space-y-1.5">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-mor-muted">Menu Terjual Hari Ini</p>
                            ${menuRows}
                        </div>
                    `;

                    const selisihPrefix = data.selisih > 0 ? '+' : (data.selisih < 0 ? '-' : '');
                    const selisihCls = data.selisih < 0 ? 'text-red-700' : (data.selisih > 0 ? 'text-mor-blue' : 'text-green-700');
                    invSummary.innerHTML = `
                        <div class="space-y-1 text-xs">
                            ${rowHtml('Jumlah Transaksi', `${data.jumlah_transaksi} nota`, 'font-mono font-semibold text-mor-ink')}
                            ${rowHtml('Kas Awal', formatRp(data.kas_awal), 'font-mono text-mor-ink tabular-nums')}
                            ${rowHtml('Tunai Penjualan', formatRp(data.total_tunai), 'font-mono text-mor-ink tabular-nums')}
                            ${rowHtml('Non-Tunai Penjualan', formatRp(data.total_non_tunai), 'font-mono text-mor-ink tabular-nums')}
                            ${rowHtml('Total Omzet Shift', formatRp(data.total_sistem), 'font-mono font-bold text-mor-blue tabular-nums')}
                        </div>
                        <div class="pt-2 mt-2 border-t border-dashed border-mor-border space-y-1 text-xs">
                            ${rowHtml('Kas Seharusnya di Laci', formatRp(data.ekspektasi_kas), 'font-mono font-semibold text-mor-ink tabular-nums')}
                            ${rowHtml('Uang Fisik di Laci', formatRp(data.uang_fisik), 'font-mono font-bold text-mor-ink tabular-nums')}
                            ${rowHtml('Selisih Tunai', `${selisihPrefix}${formatRp(Math.abs(data.selisih))}`, `font-mono font-extrabold tabular-nums ${selisihCls}`)}
                        </div>
                        ${data.catatan ? `<p class="text-xs text-mor-muted pt-1.5 border-t border-dashed border-mor-border">Catatan: ${data.catatan}</p>` : ''}
                    `;
                    invFooterMain.textContent = 'Laporan Tutup Kasir Satu.rasi';
                    invFooterSub.textContent = 'Serah terima shift telah tercatat di sistem.';
                }

                invArea.classList.remove('hidden');
                invPrintBtn.disabled = false;
            };

            window.openShiftReceiptModal = async function (type, id) {
                if (!invModal) return;
                pendingRedirectUrl = null;
                invModal.classList.remove('hidden');
                invLoading.classList.remove('hidden');
                invError.classList.add('hidden');
                invArea.classList.add('hidden');
                invPrintBtn.disabled = true;

                try {
                    const url = type === 'buka'
                        ? `{{ url('/kasir/buka') }}/${id}/json`
                        : `{{ url('/kasir/tutup') }}/${id}/json`;
                    const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) throw new Error('Gagal memuat struk shift');
                    const data = await res.json();
                    window.showShiftReceiptData(data, null);
                } catch {
                    invLoading.classList.add('hidden');
                    invError.textContent = 'Gagal memuat struk shift. Silakan coba lagi.';
                    invError.classList.remove('hidden');
                }
            };

            window.openDailyReceiptModal = async function (tanggal) {
                if (!invModal) return;
                pendingRedirectUrl = null;
                invTitle.innerHTML = '<i class="bi bi-file-earmark-text-fill text-mor-blue" aria-hidden="true"></i><span>Nota Harian Satu.rasi</span>';
                invCancelBtn.textContent = 'Tutup';
                invModal.classList.remove('hidden');
                invLoading.classList.remove('hidden');
                invError.classList.add('hidden');
                invArea.classList.add('hidden');
                invPrintBtn.disabled = true;

                try {
                    const res = await fetch(`{{ url('/history-pembayaran/nota-harian') }}/${tanggal}/json`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok) {
                        throw new Error(data.message || 'Gagal memuat nota harian.');
                    }

                    invSubtitle.textContent = 'NOTA HARIAN (SHIFT PAGI + MALAM)';
                    invMeta.innerHTML = [
                        rowHtml('No. Dokumen', data.nomor, 'font-mono font-bold text-mor-ink'),
                        rowHtml('Tanggal', data.tanggal, 'font-mono text-mor-ink'),
                        rowHtml('Tutup Shift Malam', data.jam_tutup_malam, 'font-mono text-mor-ink'),
                        rowHtml('Dicetak Oleh', data.dicetak_oleh),
                    ].join('');

                    const metodeRows = (data.rekap_metode || []).map(r => `
                        <div class="flex justify-between text-xs ${r.jumlah > 0 ? '' : 'opacity-55'}">
                            <span class="text-mor-ink font-medium">${r.metode} (${r.jumlah}x)</span>
                            <span class="font-mono tabular-nums text-mor-ink">${formatRp(r.total)}</span>
                        </div>
                    `).join('');

                    const menuRows = (data.menu_terjual || []).length > 0
                        ? (data.menu_terjual || []).map(m => `
                            <div class="flex justify-between gap-2 text-xs">
                                <span class="text-mor-ink truncate">${m.nama_menu} (${m.qty}x)</span>
                                <span class="font-mono tabular-nums text-mor-ink shrink-0">${formatRp(m.subtotal)}</span>
                            </div>
                        `).join('')
                        : '<p class="text-xs text-mor-muted">Belum ada menu terjual.</p>';

                    invBody.classList.remove('hidden');
                    invBody.innerHTML = `
                        <div class="space-y-1.5">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-mor-muted">Ringkasan per Shift</p>
                            <div class="flex justify-between text-xs">
                                <span class="text-mor-ink font-medium">Shift Pagi (${data.shift_pagi.jumlah} nota)</span>
                                <span class="font-mono font-semibold tabular-nums text-mor-ink">${formatRp(data.shift_pagi.omzet)}</span>
                            </div>
                            <div class="flex justify-between text-xs">
                                <span class="text-mor-ink font-medium">Shift Malam (${data.shift_malam.jumlah} nota)</span>
                                <span class="font-mono font-semibold tabular-nums text-mor-ink">${formatRp(data.shift_malam.omzet)}</span>
                            </div>
                        </div>
                        <div class="pt-2.5 border-t border-dashed border-mor-border space-y-1.5">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-mor-muted">Pembayaran per Sumber</p>
                            ${metodeRows}
                        </div>
                        <div class="pt-2.5 border-t border-dashed border-mor-border space-y-1.5">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-mor-muted">Total Menu Terjual</p>
                            ${menuRows}
                        </div>
                    `;

                    const selisihPrefix = data.total_selisih > 0 ? '+' : (data.total_selisih < 0 ? '-' : '');
                    const selisihCls = data.total_selisih < 0 ? 'text-red-700' : (data.total_selisih > 0 ? 'text-mor-blue' : 'text-green-700');
                    invSummary.innerHTML = `
                        <div class="space-y-1 text-xs">
                            ${rowHtml('Total Transaksi', `${data.total_transaksi} nota`, 'font-mono font-semibold text-mor-ink')}
                            ${rowHtml('Total Tunai', formatRp(data.total_tunai), 'font-mono text-mor-ink tabular-nums')}
                            ${rowHtml('Total Non-Tunai', formatRp(data.total_non_tunai), 'font-mono text-mor-ink tabular-nums')}
                            ${rowHtml('Total Kas Awal', formatRp(data.total_kas_awal), 'font-mono text-mor-ink tabular-nums')}
                            ${rowHtml('Total Uang Fisik', formatRp(data.total_uang_fisik), 'font-mono text-mor-ink tabular-nums')}
                            ${rowHtml('Total Selisih', `${selisihPrefix}${formatRp(Math.abs(data.total_selisih))}`, `font-mono font-bold tabular-nums ${selisihCls}`)}
                        </div>
                        <div class="flex justify-between items-baseline pt-2 mt-2 border-t border-dashed border-mor-border">
                            <span class="text-sm font-extrabold text-mor-ink uppercase">Total Omzet Harian</span>
                            <span class="font-mono text-xl font-extrabold text-mor-blue tabular-nums">${formatRp(data.total_omzet)}</span>
                        </div>
                    `;
                    invFooterMain.textContent = 'Rekap Nota Harian Satu.rasi';
                    invFooterSub.textContent = 'Dicetak setelah Tutup Kasir Shift Malam selesai.';

                    invLoading.classList.add('hidden');
                    invArea.classList.remove('hidden');
                    invPrintBtn.disabled = false;
                } catch (err) {
                    invLoading.classList.add('hidden');
                    invError.textContent = err.message || 'Gagal memuat nota harian.';
                    invError.classList.remove('hidden');
                }
            };

            document.getElementById('close-invoice-modal')?.addEventListener('click', closeInvoiceModal);
            document.getElementById('cancel-invoice-modal')?.addEventListener('click', closeInvoiceModal);
            document.getElementById('global-invoice-backdrop')?.addEventListener('click', closeInvoiceModal);
            invPrintBtn?.addEventListener('click', () => window.print());

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    if (invModal && !invModal.classList.contains('hidden')) {
                        closeInvoiceModal();
                        return;
                    }
                    if (drawer && !drawer.classList.contains('hidden')) {
                        setDrawer(false);
                    }
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
