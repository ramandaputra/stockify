<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Artisan POS | Owner Dashboard</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700;800&amp;family=JetBrains+Mono:wght@500&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "on-surface-variant": "#4f4441",
                    "surface-container-highest": "#e1e3e4",
                    "primary-container": "#4b3832",
                    "outline": "#817471",
                    "on-background": "#191c1d",
                    "tertiary-fixed-dim": "#c0c1ff",
                    "primary-fixed": "#fadcd3",
                    "on-tertiary-fixed": "#07006c",
                    "surface-container": "#edeeef",
                    "on-primary-fixed": "#271813",
                    "on-secondary": "#ffffff",
                    "secondary-container": "#ffca98",
                    "inverse-surface": "#2e3132",
                    "on-tertiary": "#ffffff",
                    "inverse-primary": "#ddc0b8",
                    "outline-variant": "#d3c3bf",
                    "on-primary": "#ffffff",
                    "error-container": "#ffdad6",
                    "error": "#ba1a1a",
                    "on-error-container": "#93000a",
                    "background": "#f8f9fa",
                    "surface-variant": "#e1e3e4",
                    "on-primary-fixed-variant": "#56423c",
                    "tertiary": "#0c008e",
                    "secondary-fixed-dim": "#f0bd8b",
                    "surface-container-high": "#e7e8e9",
                    "surface": "#f8f9fa",
                    "primary": "#33231d",
                    "on-error": "#ffffff",
                    "tertiary-container": "#221eb5",
                    "surface-tint": "#6f5a53",
                    "surface-bright": "#f8f9fa",
                    "on-surface": "#191c1d",
                    "on-secondary-fixed": "#2c1600",
                    "tertiary-fixed": "#e1e0ff",
                    "on-secondary-fixed-variant": "#623f18",
                    "primary-fixed-dim": "#ddc0b8",
                    "secondary-fixed": "#ffdcbd",
                    "surface-dim": "#d9dadb",
                    "secondary": "#7d562d",
                    "on-tertiary-container": "#9b9eff",
                    "on-secondary-container": "#7a532a",
                    "on-primary-container": "#bca199",
                    "surface-container-lowest": "#ffffff",
                    "on-tertiary-fixed-variant": "#2f2ebe",
                    "inverse-on-surface": "#f0f1f2",
                    "surface-container-low": "#f3f4f5"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "xs": "4px",
                    "touch-target": "44px",
                    "lg": "24px",
                    "grid-gutter": "16px",
                    "sm": "8px",
                    "2xl": "48px",
                    "xl": "32px",
                    "md": "16px",
                    "container-padding": "24px",
                    "unit": "4px"
            },
            "fontFamily": {
                    "headline-lg": ["Hanken Grotesk"],
                    "body-md": ["Hanken Grotesk"],
                    "body-lg": ["Hanken Grotesk"],
                    "headline-md": ["Hanken Grotesk"],
                    "display": ["Hanken Grotesk"],
                    "label-md": ["JetBrains Mono"],
                    "label-sm": ["JetBrains Mono"]
            }
          }
        }
      }
    </script>
<style>
        body { background-color: #f8f9fa; color: #191c1d; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            line-height: 1;
            text-transform: none;
            letter-spacing: normal;
            word-wrap: normal;
            white-space: nowrap;
            direction: ltr;
        }
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 24px;
        }
        .custom-shadow {
            box-shadow: 0px 10px 15px -3px rgba(75, 56, 50, 0.05);
        }
    </style>
</head>
<body class="font-body-md overflow-x-hidden">
<!-- TopNavBar (Shared Component Identity) -->
<header class="bg-surface-container-low shadow-sm w-full h-16 flex justify-between items-center px-lg fixed top-0 z-50">
<div class="flex items-center gap-xl">
<span class="font-headline-md text-headline-md font-bold text-primary">Artisan POS</span>
<nav class="hidden md:flex gap-md items-center">
<a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors cursor-pointer" href="#">Dashboard</a>
<a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors cursor-pointer" href="#">Register</a>
<a class="font-body-md text-body-md text-primary font-bold border-b-2 border-primary pb-1 cursor-pointer" href="#">Reports</a>
</nav>
</div>
<div class="flex items-center gap-md">
<div class="relative">
<span class="material-symbols-outlined text-on-surface-variant cursor-pointer p-sm hover:bg-surface-container-high rounded-full transition-all">notifications</span>
<span class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full"></span>
</div>
<span class="material-symbols-outlined text-on-surface-variant cursor-pointer p-sm hover:bg-surface-container-high rounded-full transition-all">settings</span>
<div class="w-8 h-8 rounded-full bg-primary-fixed overflow-hidden border border-outline-variant">
<img class="w-full h-full object-cover" data-alt="A professional headshot of a boutique cafe manager, warm lighting, high-end photography style, soft neutral background, wearing a clean linen apron." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBV24zzxakUnE4UkRDhN4yWXb7Hk9kHN_HjgWKnEQnMtu2f2t-v9ywziRBatPih-RJ3vVg5yDIYqB2ADSJvGWMoV5kQw7984XSrAjEQYBMkcv1204KDhtyBl_cqeUf1KC3X4rLcNmj530l6gqe1qfwpq2k3sG4eZOUVuiMVfRWOs_QI0HVXqkRryS2zBpkaliEmk9z7cq0GGQCSqDLHzi1aUVUYt7cDwy_zkcpid-UzO-UhjSDW__z-qH0n02Xxa8zox4g5APbAy5E"/>
</div>
</div>
</header>
<!-- SideNavBar (Shared Component Identity) -->
<aside class="w-64 h-screen fixed left-0 top-0 bg-white border-r border-outline-variant pt-16 hidden lg:flex flex-col py-lg px-md gap-sm">
<div class="px-md py-lg mb-md">
<div class="flex items-center gap-md">
<div class="w-10 h-10 bg-primary-container rounded-lg flex items-center justify-center text-white">
<span class="material-symbols-outlined">coffee</span>
</div>
<div>
<h2 class="font-headline-md text-headline-md font-bold text-primary leading-tight">Artisan Café</h2>
<p class="text-on-surface-variant text-xs opacity-70">Flagship Store</p>
</div>
</div>
</div>
<nav class="flex-1 flex flex-col gap-xs">
<div class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high rounded-lg cursor-pointer transition-all group active:scale-95 duration-150">
<span class="material-symbols-outlined group-hover:text-primary">point_of_sale</span>
<span class="font-label-md text-label-md uppercase tracking-wider">Cashier</span>
</div>
<div class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high rounded-lg cursor-pointer transition-all group active:scale-95 duration-150">
<span class="material-symbols-outlined group-hover:text-primary">inventory_2</span>
<span class="font-label-md text-label-md uppercase tracking-wider">Inventory</span>
</div>
<div class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high rounded-lg cursor-pointer transition-all group active:scale-95 duration-150">
<span class="material-symbols-outlined group-hover:text-primary">menu_book</span>
<span class="font-label-md text-label-md uppercase tracking-wider">Recipes</span>
</div>
<div class="flex items-center gap-md px-md py-sm bg-primary-container text-on-primary-container rounded-lg font-bold cursor-pointer transition-all group active:scale-95 duration-150">
<span class="material-symbols-outlined">badge</span>
<span class="font-label-md text-label-md uppercase tracking-wider">Staff</span>
</div>
<div class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high rounded-lg cursor-pointer transition-all group active:scale-95 duration-150">
<span class="material-symbols-outlined group-hover:text-primary">receipt_long</span>
<span class="font-label-md text-label-md uppercase tracking-wider">Transactions</span>
</div>
<div class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high rounded-lg cursor-pointer transition-all group active:scale-95 duration-150">
<span class="material-symbols-outlined group-hover:text-primary">leaderboard</span>
<span class="font-label-md text-label-md uppercase tracking-wider">Analytics</span>
</div>
</nav>
<div class="mt-auto pt-lg border-t border-outline-variant">
<button class="w-full bg-primary text-white py-md rounded-lg font-bold flex items-center justify-center gap-md hover:opacity-90 active:scale-95 transition-all mb-lg">
<span class="material-symbols-outlined">add</span>
<span>New Sale</span>
</button>
<div class="flex flex-col gap-xs">
<div class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high rounded-lg cursor-pointer transition-all">
<span class="material-symbols-outlined">lock</span>
<span class="font-label-md text-label-md uppercase tracking-wider">Lock Screen</span>
</div>
<div class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high rounded-lg cursor-pointer transition-all">
<span class="material-symbols-outlined">help</span>
<span class="font-label-md text-label-md uppercase tracking-wider">Help</span>
</div>
</div>
</div>
</aside>
<!-- Main Content Canvas -->
<main class="lg:ml-64 pt-16 min-h-screen">
<div class="p-lg max-w-[1400px] mx-auto">
<!-- Page Header with Digital Clock -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-xl gap-md">
<div>
<h1 class="font-display text-display text-primary leading-none">Owner Dashboard</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant mt-sm">Manage your team and track operational efficiency.</p>
</div>
<div class="bg-surface-container-lowest border border-outline-variant p-md rounded-xl custom-shadow flex items-center gap-md min-w-[240px]">
<div class="w-12 h-12 rounded-lg bg-secondary-container flex items-center justify-center text-on-secondary-container">
<span class="material-symbols-outlined">schedule</span>
</div>
<div>
<p class="font-label-sm text-label-sm uppercase text-on-surface-variant">Real-Time Clock</p>
<div class="font-display text-headline-lg text-primary tracking-tight" id="digital-clock">00:00:00</div>
</div>
</div>
</div>
<div class="bento-grid">
<!-- Section 3: Staffing Overview Widgets (Top Row) -->
<div class="col-span-12 md:col-span-4 bg-surface-container-lowest border border-outline-variant p-xl rounded-xl custom-shadow flex flex-col justify-between overflow-hidden relative group">
<div class="relative z-10">
<p class="font-label-md text-label-md text-on-surface-variant uppercase mb-sm">Total Staff</p>
<h3 class="font-display text-display text-primary">24</h3>
<p class="text-on-surface-variant mt-md flex items-center gap-xs">
<span class="text-green-600 font-bold">+2</span> from last month
                        </p>
</div>
<span class="material-symbols-outlined absolute -right-4 -bottom-4 text-9xl opacity-5 text-primary pointer-events-none transition-transform group-hover:scale-110">groups</span>
</div>
<div class="col-span-12 md:col-span-4 bg-surface-container-lowest border border-outline-variant p-xl rounded-xl custom-shadow flex flex-col justify-between overflow-hidden relative group">
<div class="relative z-10">
<p class="font-label-md text-label-md text-on-surface-variant uppercase mb-sm">On Shift Today</p>
<h3 class="font-display text-display text-secondary">08</h3>
<p class="text-on-surface-variant mt-md flex items-center gap-xs">
<span class="font-bold">Next shift:</span> 14:00 PM
                        </p>
</div>
<span class="material-symbols-outlined absolute -right-4 -bottom-4 text-9xl opacity-5 text-secondary pointer-events-none transition-transform group-hover:scale-110">work_history</span>
</div>
<div class="col-span-12 md:col-span-4 bg-surface-container-lowest border border-outline-variant p-xl rounded-xl custom-shadow flex flex-col justify-between overflow-hidden relative group">
<div class="relative z-10">
<p class="font-label-md text-label-md text-on-surface-variant uppercase mb-sm">Staff Attendance Rate</p>
<h3 class="font-display text-display text-primary">98.2%</h3>
<div class="w-full bg-surface-container-high h-2 rounded-full mt-md overflow-hidden">
<div class="bg-secondary h-full" style="width: 98.2%"></div>
</div>
</div>
<span class="material-symbols-outlined absolute -right-4 -bottom-4 text-9xl opacity-5 text-primary pointer-events-none">analytics</span>
</div>
<!-- Section 1: Employee Registration Form (Left Panel) -->
<div class="col-span-12 lg:col-span-7 bg-surface-container-lowest border border-outline-variant p-xl rounded-xl custom-shadow">
<div class="flex items-center gap-md mb-xl border-b border-outline-variant pb-md">
<span class="material-symbols-outlined text-primary">person_add</span>
<h2 class="font-headline-md text-headline-md text-primary">Register New Employee</h2>
</div>
<form class="space-y-lg">
<div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
<div class="space-y-xs">
<label class="font-label-md text-label-md text-on-surface-variant">FULL NAME</label>
<input class="w-full h-12 bg-surface-container-low border border-outline-variant rounded-lg px-md focus:ring-2 focus:ring-primary-container outline-none transition-all placeholder:opacity-50" placeholder="e.g. Johnathan Doe" type="text"/>
</div>
<div class="space-y-xs">
<label class="font-label-md text-label-md text-on-surface-variant">EMPLOYEE ID</label>
<input class="w-full h-12 bg-surface-container-low border border-outline-variant rounded-lg px-md focus:ring-2 focus:ring-primary-container outline-none transition-all placeholder:opacity-50" placeholder="EMP-0000" type="text"/>
</div>
<div class="space-y-xs">
<label class="font-label-md text-label-md text-on-surface-variant">POSITION</label>
<select class="w-full h-12 bg-surface-container-low border border-outline-variant rounded-lg px-md focus:ring-2 focus:ring-primary-container outline-none transition-all">
<option>Barista</option>
<option>Head Chef</option>
<option>Server</option>
<option>Manager</option>
</select>
</div>
<div class="space-y-xs">
<label class="font-label-md text-label-md text-on-surface-variant">EMAIL ADDRESS</label>
<input class="w-full h-12 bg-surface-container-low border border-outline-variant rounded-lg px-md focus:ring-2 focus:ring-primary-container outline-none transition-all placeholder:opacity-50" placeholder="name@artisancafe.com" type="email"/>
</div>
</div>
<div class="p-lg bg-surface-container-low rounded-lg border border-dashed border-outline flex flex-col items-center justify-center gap-md hover:bg-surface-container transition-colors cursor-pointer group">
<span class="material-symbols-outlined text-outline group-hover:scale-110 transition-transform">cloud_upload</span>
<p class="font-body-md text-body-md text-on-surface-variant">Drag and drop employee photo or <span class="text-primary font-bold underline">browse files</span></p>
<p class="text-xs text-outline italic">Supports JPG, PNG up to 5MB</p>
</div>
<div class="flex justify-end pt-md">
<button class="bg-primary text-white px-2xl h-touch-target rounded-lg font-bold hover:opacity-90 active:scale-95 transition-all custom-shadow" type="submit">
                                Save Employee Profile
                            </button>
</div>
</form>
</div>
<!-- Section 2: Attendance Tracking (Right Panel) -->
<div class="col-span-12 lg:col-span-5 flex flex-col gap-lg">
<!-- Main Attendance Widget -->
<div class="bg-surface-container-lowest border border-outline-variant p-xl rounded-xl custom-shadow flex-1">
<div class="flex items-center gap-md mb-xl border-b border-outline-variant pb-md">
<span class="material-symbols-outlined text-secondary">fingerprint</span>
<h2 class="font-headline-md text-headline-md text-primary">Attendance Terminal</h2>
</div>
<div class="space-y-xl">
<div class="space-y-xs">
<label class="font-label-md text-label-md text-on-surface-variant">SELECT EMPLOYEE</label>
<div class="relative">
<select class="w-full h-12 bg-surface-container-low border border-outline-variant rounded-lg pl-md pr-12 focus:ring-2 focus:ring-secondary appearance-none outline-none">
<option>Select Active Staff Member</option>
<option>Sarah Johnson (Barista)</option>
<option>Michael Chen (Kitchen)</option>
<option>Amara Okafor (Server)</option>
<option>David Wright (Manager)</option>
</select>
<span class="material-symbols-outlined absolute right-4 top-3 text-outline pointer-events-none">expand_more</span>
</div>
</div>
<div class="grid grid-cols-2 gap-md">
<button class="flex flex-col items-center justify-center gap-sm bg-green-50 border border-green-200 text-green-700 py-xl rounded-xl hover:bg-green-100 transition-all active:scale-95 group">
<span class="material-symbols-outlined text-4xl group-hover:translate-y-[-4px] transition-transform" style="font-variation-settings: 'FILL' 1;">login</span>
<span class="font-bold text-lg">Absen Masuk</span>
<span class="text-xs opacity-60">Record Clock-In</span>
</button>
<button class="flex flex-col items-center justify-center gap-sm bg-red-50 border border-red-200 text-red-700 py-xl rounded-xl hover:bg-red-100 transition-all active:scale-95 group">
<span class="material-symbols-outlined text-4xl group-hover:translate-y-[-4px] transition-transform" style="font-variation-settings: 'FILL' 1;">logout</span>
<span class="font-bold text-lg">Absen Pulang</span>
<span class="text-xs opacity-60">Record Clock-Out</span>
</button>
</div>
<div class="p-md bg-secondary-container bg-opacity-30 rounded-lg flex items-center gap-md">
<span class="material-symbols-outlined text-on-secondary-container">info</span>
<p class="text-xs text-on-secondary-container leading-snug">Attendance is geo-fenced and timestamped to the Flagship Store location automatically.</p>
</div>
</div>
</div>
<!-- Small Recent Activity Card -->
<div class="bg-surface-container-lowest border border-outline-variant p-md rounded-xl custom-shadow">
<div class="flex justify-between items-center mb-md">
<h4 class="font-label-md text-label-md text-primary font-bold">LATEST ACTIVITY</h4>
<span class="text-[10px] text-outline font-bold tracking-widest uppercase">Live Log</span>
</div>
<div class="space-y-sm">
<div class="flex items-center justify-between py-xs border-b border-surface-container-high last:border-0">
<div class="flex items-center gap-sm">
<div class="w-8 h-8 rounded-full bg-surface-container-high flex items-center justify-center">
<span class="material-symbols-outlined text-sm text-green-600">login</span>
</div>
<div>
<p class="text-sm font-bold">Sarah J.</p>
<p class="text-[10px] text-on-surface-variant">Clocked In</p>
</div>
</div>
<p class="text-[10px] font-label-md">08:02 AM</p>
</div>
<div class="flex items-center justify-between py-xs border-b border-surface-container-high last:border-0">
<div class="flex items-center gap-sm">
<div class="w-8 h-8 rounded-full bg-surface-container-high flex items-center justify-center">
<span class="material-symbols-outlined text-sm text-red-600">logout</span>
</div>
<div>
<p class="text-sm font-bold">Michael C.</p>
<p class="text-[10px] text-on-surface-variant">Clocked Out</p>
</div>
</div>
<p class="text-[10px] font-label-md">07:45 AM</p>
</div>
</div>
</div>
</div>
<!-- Section 3 Extension: Performance Chart or Visual Element -->
<div class="col-span-12 bg-surface-container-lowest border border-outline-variant p-xl rounded-xl custom-shadow overflow-hidden relative min-h-[300px]">
<div class="absolute top-0 right-0 p-xl z-10 text-right">
<h4 class="font-headline-md text-headline-md text-primary">Weekly Service Efficiency</h4>
<p class="text-on-surface-variant">Staff density vs Customer flow</p>
</div>
<!-- Decorative Background element to mimic a high-end dashboard visualization -->
<div class="absolute inset-0 pt-32 px-md pointer-events-none opacity-40">
<div class="w-full h-full flex items-end gap-md">
<div class="flex-1 bg-primary-fixed-dim rounded-t-lg transition-all hover:bg-primary-fixed" style="height: 40%"></div>
<div class="flex-1 bg-secondary-fixed-dim rounded-t-lg" style="height: 65%"></div>
<div class="flex-1 bg-primary-fixed-dim rounded-t-lg" style="height: 85%"></div>
<div class="flex-1 bg-secondary-fixed-dim rounded-t-lg" style="height: 50%"></div>
<div class="flex-1 bg-primary-fixed-dim rounded-t-lg" style="height: 95%"></div>
<div class="flex-1 bg-secondary-fixed-dim rounded-t-lg" style="height: 70%"></div>
<div class="flex-1 bg-primary-fixed-dim rounded-t-lg" style="height: 60%"></div>
</div>
</div>
<div class="relative z-10 mt-32 max-w-md">
<div class="flex items-center gap-md mb-md">
<div class="flex items-center gap-xs">
<span class="w-3 h-3 bg-primary-container rounded-full"></span>
<span class="text-xs font-label-md">FOH Staff</span>
</div>
<div class="flex items-center gap-xs">
<span class="w-3 h-3 bg-secondary rounded-full"></span>
<span class="text-xs font-label-md">Kitchen Staff</span>
</div>
</div>
<p class="text-sm text-on-surface-variant italic">Data updated as of last service cycle. Use the Reports tab for granular historical exports.</p>
</div>
</div>
</div>
</div>
</main>
<!-- Floating Action Button (FAB) - Only shown on Home/Dashboard screens as per mandate -->
<button class="fixed bottom-lg right-lg w-16 h-16 bg-primary text-white rounded-full custom-shadow flex items-center justify-center hover:scale-110 active:scale-95 transition-all group z-[100]">
<span class="material-symbols-outlined text-3xl group-hover:rotate-90 transition-transform">add</span>
</button>
<script>
        // Real-time digital clock update logic
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('digital-clock').textContent = `${hours}:${minutes}:${seconds}`;
        }
        
        setInterval(updateClock, 1000);
        updateClock();

        // Simple form interaction
        document.querySelector('form').addEventListener('submit', (e) => {
            e.preventDefault();
            const btn = e.target.querySelector('button');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin">refresh</span>';
            btn.disabled = true;
            
            setTimeout(() => {
                btn.innerHTML = 'Success!';
                btn.classList.replace('bg-primary', 'bg-green-600');
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.classList.replace('bg-green-600', 'bg-primary');
                    btn.disabled = false;
                    e.target.reset();
                }, 2000);
            }, 1000);
        });

        // Attendance button micro-interactions
        document.querySelectorAll('button[class*="Absen"]').forEach(button => {
            button.addEventListener('click', function() {
                const type = this.innerText.includes('Masuk') ? 'IN' : 'OUT';
                const originalContent = this.innerHTML;
                this.innerHTML = `<span class="material-symbols-outlined text-4xl animate-bounce">check_circle</span><span class="font-bold">Recorded!</span>`;
                
                setTimeout(() => {
                    this.innerHTML = originalContent;
                }, 2000);
            });
        });
    </script>
</body></html>