<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Artisan POS | Inventory Management</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700;800&amp;family=JetBrains+Mono:wght@400;500&amp;display=swap" rel="stylesheet"/>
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
                    "headline-lg-mobile": ["Hanken Grotesk"],
                    "headline-lg": ["Hanken Grotesk"],
                    "body-md": ["Hanken Grotesk"],
                    "body-lg": ["Hanken Grotesk"],
                    "headline-md": ["Hanken Grotesk"],
                    "display": ["Hanken Grotesk"],
                    "label-md": ["JetBrains Mono"],
                    "label-sm": ["JetBrains Mono"]
            },
            "fontSize": {
                    "headline-lg-mobile": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                    "headline-lg": ["32px", {"lineHeight": "40px", "fontWeight": "600"}],
                    "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                    "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                    "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                    "display": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.05em", "fontWeight": "500"}],
                    "label-sm": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500"}]
            }
          },
        },
      }
    </script>
<style>
        body {
            background-color: #f8f9fa;
            color: #191c1d;
            font-family: 'Hanken Grotesk', sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #d3c3bf;
            border-radius: 10px;
        }
        .zebra-row:nth-child(even) {
            background-color: #f3f4f5;
        }
    </style>
</head>
<body class="flex min-h-screen overflow-hidden">
<!-- SideNavBar (Authority: JSON) -->
<aside class="w-64 h-screen fixed left-0 top-0 bg-surface-container-lowest border-r border-outline-variant flex flex-col py-lg px-md gap-sm z-50">
<div class="flex items-center gap-md px-md mb-xl">
<div class="w-10 h-10 bg-primary-container rounded-lg flex items-center justify-center text-white">
<span class="material-symbols-outlined">coffee</span>
</div>
<div>
<h1 class="font-headline-md text-headline-md font-bold text-primary">Artisan Café</h1>
<p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Flagship Store</p>
</div>
</div>
<nav class="flex-1 space-y-xs">
<!-- Navigation Items with Active State Logic (Inventory is active) -->
<a class="flex items-center gap-md p-md text-on-surface-variant hover:bg-surface-container-high rounded-lg font-label-md text-label-md uppercase tracking-wider transition-all active:scale-95 duration-150 ease-in-out" href="#">
<span class="material-symbols-outlined">point_of_sale</span>
<span>Cashier</span>
</a>
<a class="flex items-center gap-md p-md bg-primary-container text-on-primary-container rounded-lg font-bold font-label-md text-label-md uppercase tracking-wider transition-all active:scale-95 duration-150 ease-in-out" href="#">
<span class="material-symbols-outlined">inventory_2</span>
<span>Inventory</span>
</a>
<a class="flex items-center gap-md p-md text-on-surface-variant hover:bg-surface-container-high rounded-lg font-label-md text-label-md uppercase tracking-wider transition-all active:scale-95 duration-150 ease-in-out" href="#">
<span class="material-symbols-outlined">menu_book</span>
<span>Recipes</span>
</a>
<a class="flex items-center gap-md p-md text-on-surface-variant hover:bg-surface-container-high rounded-lg font-label-md text-label-md uppercase tracking-wider transition-all active:scale-95 duration-150 ease-in-out" href="#">
<span class="material-symbols-outlined">badge</span>
<span>Staff</span>
</a>
<a class="flex items-center gap-md p-md text-on-surface-variant hover:bg-surface-container-high rounded-lg font-label-md text-label-md uppercase tracking-wider transition-all active:scale-95 duration-150 ease-in-out" href="#">
<span class="material-symbols-outlined">receipt_long</span>
<span>Transactions</span>
</a>
<a class="flex items-center gap-md p-md text-on-surface-variant hover:bg-surface-container-high rounded-lg font-label-md text-label-md uppercase tracking-wider transition-all active:scale-95 duration-150 ease-in-out" href="#">
<span class="material-symbols-outlined">leaderboard</span>
<span>Analytics</span>
</a>
</nav>
<button class="w-full py-md bg-secondary text-on-secondary rounded-lg font-bold text-body-md shadow-sm active:scale-95 transition-transform mb-xl">
            New Sale
        </button>
<div class="mt-auto space-y-xs pt-md border-t border-outline-variant">
<a class="flex items-center gap-md p-md text-on-surface-variant hover:bg-surface-container-high rounded-lg font-label-md text-label-md uppercase tracking-wider transition-all" href="#">
<span class="material-symbols-outlined">lock</span>
<span>Lock Screen</span>
</a>
<a class="flex items-center gap-md p-md text-on-surface-variant hover:bg-surface-container-high rounded-lg font-label-md text-label-md uppercase tracking-wider transition-all" href="#">
<span class="material-symbols-outlined">help</span>
<span>Help</span>
</a>
</div>
</aside>
<!-- Main Content Canvas -->
<main class="flex-1 ml-64 flex flex-col h-screen bg-surface">
<!-- TopNavBar (Authority: JSON) -->
<header class="w-full h-16 bg-surface-container-low shadow-sm flex justify-between items-center px-lg shrink-0 z-40">
<div class="flex items-center gap-xl">
<span class="font-headline-md text-headline-md font-bold text-primary">Artisan POS</span>
<nav class="hidden md:flex items-center gap-lg">
<a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors cursor-pointer active:opacity-80" href="#">Dashboard</a>
<a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors cursor-pointer active:opacity-80" href="#">Register</a>
<a class="font-body-md text-body-md text-primary font-bold border-b-2 border-primary pb-1 cursor-pointer active:opacity-80" href="#">Reports</a>
</nav>
</div>
<div class="flex items-center gap-md">
<div class="relative hidden lg:block">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
<input class="bg-surface border-none rounded-full pl-10 pr-4 py-2 text-body-md w-64 focus:ring-2 focus:ring-primary-container" placeholder="Search inventory..." type="text"/>
</div>
<button class="p-2 rounded-full hover:bg-surface-container-high text-on-surface-variant transition-colors">
<span class="material-symbols-outlined">notifications</span>
</button>
<button class="p-2 rounded-full hover:bg-surface-container-high text-on-surface-variant transition-colors">
<span class="material-symbols-outlined">settings</span>
</button>
<div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center border border-outline-variant overflow-hidden">
<img class="w-full h-full object-cover" data-alt="A professional portrait of a boutique café manager in a clean, modern apron, smiling warmly against a bright, airy coffee shop background with soft natural lighting and warm wood accents. The overall atmosphere is professional, inviting, and high-end light mode aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuB7AnCkmFO1W4N7ctKnDmg2tANk0H0DJcaHwD-W3lDmhQWvvBHeL_xYDuQNptGY4yHR5A2snvqlQCAzwFNJLWzPtdxBDPcFPlc1kWKQuylWjXAnZFxqu13zx1QFu7M39fjVEF08hIVHqcBg1DhVAjbUHUZQTQLLaf8diDeYo7WtiIlDCKO3JvMhpCtCJwZafPx5mNT5i0JdjtwQWedR5uG0B6a_YBEz1OHgJWAflvPLmQbjlwnPRbkpNDK073FCNrb4zaRyBUSJQfg"/>
</div>
</div>
</header>
<!-- Content Area -->
<div class="flex-1 overflow-y-auto p-lg custom-scrollbar">
<!-- Dashboard Stats Bento Grid -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-grid-gutter mb-xl">
<!-- Low Stock Alert -->
<div class="md:col-span-2 bg-error-container p-xl rounded-xl border border-error/10 flex flex-col justify-between relative overflow-hidden group">
<div class="relative z-10">
<div class="flex items-center gap-sm text-on-error-container mb-md">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">warning</span>
<span class="font-label-md text-label-md uppercase tracking-wider">Low Stock Alerts</span>
</div>
<div class="text-display font-display text-on-error-container">12</div>
<p class="text-body-md text-on-error-container/80 mt-xs">Ingredients require immediate attention to prevent service interruption.</p>
</div>
<div class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-110 transition-transform duration-500">
<span class="material-symbols-outlined text-[120px]">inventory</span>
</div>
</div>
<!-- Active POs -->
<div class="bg-surface-container-lowest p-xl rounded-xl border border-outline-variant flex flex-col justify-between">
<div>
<div class="flex items-center gap-sm text-on-surface-variant mb-md">
<span class="material-symbols-outlined">local_shipping</span>
<span class="font-label-md text-label-md uppercase tracking-wider">In Transit</span>
</div>
<div class="text-headline-lg font-headline-lg text-primary">05</div>
</div>
<div class="text-label-sm text-on-surface-variant mt-xl">Expected delivery today</div>
</div>
<!-- Inventory Value -->
<div class="bg-surface-container-lowest p-xl rounded-xl border border-outline-variant flex flex-col justify-between">
<div>
<div class="flex items-center gap-sm text-on-surface-variant mb-md">
<span class="material-symbols-outlined">payments</span>
<span class="font-label-md text-label-md uppercase tracking-wider">Total Value</span>
</div>
<div class="text-headline-lg font-headline-lg text-primary">$14.2k</div>
</div>
<div class="text-label-sm text-on-surface-variant mt-xl">+2.4% from last month</div>
</div>
</div>
<!-- Table Controls -->
<div class="flex flex-wrap items-center justify-between gap-md mb-md">
<div>
<h2 class="text-headline-md font-headline-md text-primary">Ingredients &amp; Supplies</h2>
<p class="text-body-md text-on-surface-variant">Manage your raw materials and monitor real-time stock levels.</p>
</div>
<div class="flex items-center gap-sm">
<button class="flex items-center gap-sm px-lg py-md border border-outline-variant rounded-lg font-body-md text-on-surface-variant hover:bg-surface-container-high transition-colors">
<span class="material-symbols-outlined">filter_list</span>
                        Filter
                    </button>
<button class="flex items-center gap-sm px-lg py-md bg-primary-container text-on-primary-container rounded-lg font-bold text-body-md shadow-sm hover:opacity-90 active:scale-95 transition-all">
<span class="material-symbols-outlined">add_circle</span>
                        Add Stock
                    </button>
</div>
</div>
<!-- Main Data Table Container -->
<div class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-high text-on-surface-variant font-label-md text-label-md uppercase tracking-widest border-b border-outline-variant">
<th class="px-lg py-md">Ingredient</th>
<th class="px-lg py-md">Category</th>
<th class="px-lg py-md">Stock Level</th>
<th class="px-lg py-md">Unit</th>
<th class="px-lg py-md">Last Updated</th>
<th class="px-lg py-md">Status</th>
<th class="px-lg py-md text-right">Actions</th>
</tr>
</thead>
<tbody class="text-body-md">
<!-- Row 1 -->
<tr class="zebra-row hover:bg-primary-fixed/30 transition-colors border-b border-outline-variant/30">
<td class="px-lg py-md font-bold text-primary">Freshmilk Full Cream</td>
<td class="px-lg py-md text-on-surface-variant">Dairy</td>
<td class="px-lg py-md">42.0</td>
<td class="px-lg py-md font-label-sm text-label-sm">Liters</td>
<td class="px-lg py-md text-on-surface-variant">2h ago</td>
<td class="px-lg py-md">
<span class="inline-flex items-center px-sm py-xs rounded bg-green-100 text-green-800 text-[11px] font-bold uppercase tracking-tighter">In Stock</span>
</td>
<td class="px-lg py-md text-right">
<button class="p-2 hover:bg-surface-container-highest rounded-lg transition-colors">
<span class="material-symbols-outlined text-outline">edit</span>
</button>
</td>
</tr>
<!-- Row 2 -->
<tr class="zebra-row hover:bg-primary-fixed/30 transition-colors border-b border-outline-variant/30">
<td class="px-lg py-md font-bold text-primary">Ethiopian Arabica Beans</td>
<td class="px-lg py-md text-on-surface-variant">Coffee</td>
<td class="px-lg py-md">4.5</td>
<td class="px-lg py-md font-label-sm text-label-sm">KG</td>
<td class="px-lg py-md text-on-surface-variant">5h ago</td>
<td class="px-lg py-md">
<span class="inline-flex items-center px-sm py-xs rounded bg-amber-100 text-[#4B3832] text-[11px] font-bold uppercase tracking-tighter">Low Stock</span>
</td>
<td class="px-lg py-md text-right">
<button class="p-2 hover:bg-surface-container-highest rounded-lg transition-colors">
<span class="material-symbols-outlined text-outline">edit</span>
</button>
</td>
</tr>
<!-- Row 3 -->
<tr class="zebra-row hover:bg-primary-fixed/30 transition-colors border-b border-outline-variant/30">
<td class="px-lg py-md font-bold text-primary">Sweetened Condensed Milk</td>
<td class="px-lg py-md text-on-surface-variant">Dairy</td>
<td class="px-lg py-md">12.0</td>
<td class="px-lg py-md font-label-sm text-label-sm">Cans</td>
<td class="px-lg py-md text-on-surface-variant">Yesterday</td>
<td class="px-lg py-md">
<span class="inline-flex items-center px-sm py-xs rounded bg-green-100 text-green-800 text-[11px] font-bold uppercase tracking-tighter">In Stock</span>
</td>
<td class="px-lg py-md text-right">
<button class="p-2 hover:bg-surface-container-highest rounded-lg transition-colors">
<span class="material-symbols-outlined text-outline">edit</span>
</button>
</td>
</tr>
<!-- Row 4 -->
<tr class="zebra-row hover:bg-primary-fixed/30 transition-colors border-b border-outline-variant/30">
<td class="px-lg py-md font-bold text-primary">Artisan Vanilla Syrup</td>
<td class="px-lg py-md text-on-surface-variant">Syrups</td>
<td class="px-lg py-md">0.2</td>
<td class="px-lg py-md font-label-sm text-label-sm">Liters</td>
<td class="px-lg py-md text-on-surface-variant">Just now</td>
<td class="px-lg py-md">
<span class="inline-flex items-center px-sm py-xs rounded bg-red-100 text-red-800 text-[11px] font-bold uppercase tracking-tighter">Out of Stock</span>
</td>
<td class="px-lg py-md text-right">
<button class="p-2 hover:bg-surface-container-highest rounded-lg transition-colors">
<span class="material-symbols-outlined text-outline">edit</span>
</button>
</td>
</tr>
<!-- Row 5 -->
<tr class="zebra-row hover:bg-primary-fixed/30 transition-colors border-b border-outline-variant/30">
<td class="px-lg py-md font-bold text-primary">Paper Cups 12oz</td>
<td class="px-lg py-md text-on-surface-variant">Packaging</td>
<td class="px-lg py-md">1,200</td>
<td class="px-lg py-md font-label-sm text-label-sm">Units</td>
<td class="px-lg py-md text-on-surface-variant">3d ago</td>
<td class="px-lg py-md">
<span class="inline-flex items-center px-sm py-xs rounded bg-green-100 text-green-800 text-[11px] font-bold uppercase tracking-tighter">In Stock</span>
</td>
<td class="px-lg py-md text-right">
<button class="p-2 hover:bg-surface-container-highest rounded-lg transition-colors">
<span class="material-symbols-outlined text-outline">edit</span>
</button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination -->
<div class="px-lg py-md flex items-center justify-between bg-surface-container-low border-t border-outline-variant">
<span class="text-label-sm text-on-surface-variant">Showing 1 to 5 of 48 ingredients</span>
<div class="flex items-center gap-xs">
<button class="p-2 hover:bg-surface-container-highest rounded-lg transition-colors text-on-surface-variant disabled:opacity-30" disabled="">
<span class="material-symbols-outlined">chevron_left</span>
</button>
<button class="w-8 h-8 flex items-center justify-center bg-primary-container text-on-primary-container rounded font-bold text-label-sm">1</button>
<button class="w-8 h-8 flex items-center justify-center hover:bg-surface-container-highest text-on-surface-variant rounded text-label-sm">2</button>
<button class="w-8 h-8 flex items-center justify-center hover:bg-surface-container-highest text-on-surface-variant rounded text-label-sm">3</button>
<button class="p-2 hover:bg-surface-container-highest rounded-lg transition-colors text-on-surface-variant">
<span class="material-symbols-outlined">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- Footer Task Bar or Contextual Info -->
<div class="mt-xl grid grid-cols-1 md:grid-cols-2 gap-grid-gutter">
<div class="bg-primary-fixed/20 p-xl rounded-xl border border-primary-fixed flex items-center gap-xl">
<div class="w-16 h-16 bg-white rounded-lg flex items-center justify-center text-primary-container shadow-sm shrink-0">
<span class="material-symbols-outlined text-display" style="font-variation-settings: 'FILL' 1;">inventory_2</span>
</div>
<div>
<h4 class="font-headline-md text-headline-md text-primary">Optimize Your Orders</h4>
<p class="text-body-md text-on-primary-fixed-variant">Our AI suggested that increasing bean orders by 15% will reduce shipping costs by 8%.</p>
</div>
</div>
<div class="bg-secondary-fixed/20 p-xl rounded-xl border border-secondary-fixed flex items-center gap-xl">
<div class="w-16 h-16 bg-white rounded-lg flex items-center justify-center text-secondary shadow-sm shrink-0">
<span class="material-symbols-outlined text-display" style="font-variation-settings: 'FILL' 1;">assignment_turned_in</span>
</div>
<div>
<h4 class="font-headline-md text-headline-md text-secondary">Inventory Audit</h4>
<p class="text-body-md text-on-secondary-fixed-variant">Next scheduled audit is in 2 days. Ensure all counts are updated by Friday 5 PM.</p>
</div>
</div>
</div>
</div>
</main>
<!-- Micro-interaction Scripts -->
<script>
        // Simple ripple effect simulator for buttons
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('click', function(e) {
                const x = e.clientX - e.target.offsetLeft;
                const y = e.clientY - e.target.offsetTop;
                
                let ripple = document.createElement('span');
                ripple.style.position = 'absolute';
                ripple.style.left = `${x}px`;
                ripple.style.top = `${y}px`;
                ripple.style.width = '0';
                ripple.style.height = '0';
                ripple.style.background = 'rgba(255,255,255,0.3)';
                ripple.style.borderRadius = '50%';
                ripple.style.transform = 'translate(-50%, -50%)';
                ripple.style.transition = 'width 0.5s ease-out, height 0.5s ease-out, opacity 0.5s ease-out';
                
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.style.width = '300px';
                    ripple.style.height = '300px';
                    ripple.style.opacity = '0';
                }, 10);
                
                setTimeout(() => {
                    ripple.remove();
                }, 500);
            });
        });
    </script>
</body></html>