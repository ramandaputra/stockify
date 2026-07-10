<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Artisan POS | Recipe Management</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&amp;family=JetBrains+Mono:wght@400;500&amp;display=swap" rel="stylesheet"/>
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #d3c3bf;
            border-radius: 10px;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #4b3832 !important;
            box-shadow: 0 0 0 2px rgba(75, 56, 50, 0.1);
        }
    </style>
</head>
<body class="bg-background text-on-surface font-body-md min-h-screen">
<!-- SideNavBar (Shared Component) -->
<aside class="w-64 h-screen fixed left-0 top-0 bg-surface-container-lowest border-r border-outline-variant flex flex-col h-full py-lg px-md gap-sm z-50">
<div class="mb-lg px-sm">
<div class="flex items-center gap-sm">
<div class="w-10 h-10 bg-primary-container rounded-lg flex items-center justify-center">
<span class="material-symbols-outlined text-on-primary-fixed" style="font-variation-settings: 'FILL' 1;">restaurant_menu</span>
</div>
<div>
<h1 class="font-headline-md text-headline-md font-bold text-primary leading-none">Artisan Café</h1>
<p class="text-xs text-on-surface-variant uppercase tracking-widest font-label-sm">Flagship Store</p>
</div>
</div>
</div>
<nav class="flex-1 space-y-unit">
<a class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md uppercase tracking-wider" href="#">
<span class="material-symbols-outlined" data-icon="point_of_sale">point_of_sale</span>
<span>Cashier</span>
</a>
<a class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md uppercase tracking-wider" href="#">
<span class="material-symbols-outlined" data-icon="inventory_2">inventory_2</span>
<span>Inventory</span>
</a>
<a class="flex items-center gap-md px-md py-sm bg-primary-container text-on-primary-container rounded-lg font-bold font-label-md text-label-md uppercase tracking-wider" href="#">
<span class="material-symbols-outlined" data-icon="menu_book" style="font-variation-settings: 'FILL' 1;">menu_book</span>
<span>Recipes</span>
</a>
<a class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md uppercase tracking-wider" href="#">
<span class="material-symbols-outlined" data-icon="badge">badge</span>
<span>Staff</span>
</a>
<a class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md uppercase tracking-wider" href="#">
<span class="material-symbols-outlined" data-icon="receipt_long">receipt_long</span>
<span>Transactions</span>
</a>
<a class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md uppercase tracking-wider" href="#">
<span class="material-symbols-outlined" data-icon="leaderboard">leaderboard</span>
<span>Analytics</span>
</a>
</nav>
<div class="mt-auto space-y-unit pt-md border-t border-outline-variant">
<button class="w-full bg-primary text-white py-md px-lg rounded-lg font-bold flex items-center justify-center gap-sm active:scale-95 duration-150 ease-in-out">
<span class="material-symbols-outlined">add</span>
                New Sale
            </button>
<a class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md uppercase tracking-wider" href="#">
<span class="material-symbols-outlined" data-icon="lock">lock</span>
<span>Lock Screen</span>
</a>
<a class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md uppercase tracking-wider" href="#">
<span class="material-symbols-outlined" data-icon="help">help</span>
<span>Help</span>
</a>
</div>
</aside>
<!-- Main Content Area -->
<main class="ml-64 min-h-screen">
<!-- TopAppBar (Shared Component) -->
<header class="w-full h-16 bg-surface dark:bg-surface-dim flex justify-between items-center px-lg shadow-sm sticky top-0 z-40">
<div class="flex items-center gap-xl">
<span class="font-headline-md text-headline-md font-bold text-primary">Artisan POS</span>
<nav class="hidden md:flex items-center gap-lg">
<a class="text-on-surface-variant font-body-md hover:text-primary transition-colors" href="#">Dashboard</a>
<a class="text-on-surface-variant font-body-md hover:text-primary transition-colors" href="#">Register</a>
<a class="text-primary font-bold border-b-2 border-primary pb-1 font-body-md" href="#">Reports</a>
</nav>
</div>
<div class="flex items-center gap-md">
<div class="relative group">
<span class="material-symbols-outlined p-sm text-on-surface-variant cursor-pointer hover:bg-surface-container-high rounded-full transition-all">notifications</span>
<span class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full"></span>
</div>
<span class="material-symbols-outlined p-sm text-on-surface-variant cursor-pointer hover:bg-surface-container-high rounded-full transition-all">settings</span>
<div class="flex items-center gap-sm pl-md ml-md border-l border-outline-variant">
<div class="text-right">
<p class="text-label-sm font-bold leading-none">James Miller</p>
<p class="text-[10px] text-on-surface-variant uppercase">Manager</p>
</div>
<img class="w-10 h-10 rounded-full border-2 border-outline-variant object-cover" data-alt="A professional headshot of a boutique café manager in his late 30s with a neat beard, wearing a charcoal grey apron over a crisp white shirt. The lighting is warm and natural, suggesting a high-end hospitality environment with blurred coffee equipment in the background. The aesthetic is clean, professional, and inviting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBY9CDVCgek6KRYD-qAH5Ni4h-11Kj5HVLu97Yhdg5kT845IsFHkaYiUDi7ze5IIkOKXyl4Ucn_cu-yFvWUU3A94tiCnLn591Xl8pg0dwygrO1tB-OU5Xoz0rtOH1RD3I-4ixIFQ97u0XcQNAavWnIgSqkMprV7A_vUu__fZjJjqF7lK_G4lsDH6VtTuiFKU9aaq5_zfu1ZpoxuAmNkr8Q-X94xWOyYBgubD42zq0ZNAdkgDCSQgxnwYuql2hRF4AIb2U0mCBHFHHM"/>
</div>
</div>
</header>
<!-- Page Content -->
<div class="p-lg max-w-7xl mx-auto">
<!-- Breadcrumbs & Header -->
<div class="mb-xl">
<div class="flex items-center gap-sm text-on-surface-variant mb-sm">
<span class="text-label-sm uppercase">Recipes</span>
<span class="material-symbols-outlined text-sm">chevron_right</span>
<span class="text-label-sm uppercase font-bold text-primary">Build New Recipe</span>
</div>
<div class="flex justify-between items-end">
<div>
<h2 class="font-headline-lg text-headline-lg text-primary tracking-tight">Recipe Definition</h2>
<p class="text-on-surface-variant">Configure raw ingredient ratios and preparation details.</p>
</div>
<div class="flex gap-md">
<button class="px-xl py-md text-on-surface-variant border border-outline-variant rounded-lg font-bold hover:bg-surface-container-high transition-all active:scale-95">Discard</button>
<button class="px-xl py-md bg-primary text-white rounded-lg font-bold shadow-md hover:bg-primary-container transition-all active:scale-95">Save Recipe</button>
</div>
</div>
</div>
<!-- Bento Grid Layout -->
<div class="grid grid-cols-12 gap-lg">
<!-- Main Recipe Form (Col 1-8) -->
<div class="col-span-12 lg:col-span-8 space-y-lg">
<!-- Recipe Info Card -->
<section class="bg-surface-container-lowest p-xl rounded-xl border border-outline-variant shadow-sm">
<div class="grid grid-cols-2 gap-xl">
<div class="space-y-sm">
<label class="font-label-md text-label-md text-on-surface-variant">ITEM NAME</label>
<input class="w-full h-12 px-md bg-surface border border-outline-variant rounded-lg font-body-md" placeholder="e.g. Signature Flat White" type="text"/>
</div>
<div class="space-y-sm">
<label class="font-label-md text-label-md text-on-surface-variant">CATEGORY</label>
<select class="w-full h-12 px-md bg-surface border border-outline-variant rounded-lg font-body-md appearance-none">
<option>Hot Coffee</option>
<option>Cold Brew</option>
<option>Pastries</option>
<option>Retail Beans</option>
</select>
</div>
</div>
</section>
<!-- Ingredients Dynamic Entry -->
<section class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
<div class="px-xl py-md bg-surface-container-low border-b border-outline-variant flex justify-between items-center">
<h3 class="font-bold text-primary flex items-center gap-sm">
<span class="material-symbols-outlined">inventory</span>
                                Ingredient Composition
                            </h3>
<span class="text-label-sm text-on-surface-variant">STEP 1 OF 2</span>
</div>
<div class="p-xl space-y-md" id="ingredient-rows">
<!-- Header -->
<div class="grid grid-cols-12 gap-md px-md mb-xs">
<div class="col-span-6 text-label-sm text-on-surface-variant">INGREDIENT NAME</div>
<div class="col-span-3 text-label-sm text-on-surface-variant">AMOUNT</div>
<div class="col-span-2 text-label-sm text-on-surface-variant">UNIT</div>
<div class="col-span-1"></div>
</div>
<!-- Row 1 -->
<div class="ingredient-row grid grid-cols-12 gap-md items-center p-sm rounded-lg hover:bg-surface-container transition-colors group">
<div class="col-span-6">
<div class="relative">
<input class="w-full h-12 pl-12 pr-md bg-white border border-outline-variant rounded-lg font-body-md" type="text" value="Single Origin Espresso (House)"/>
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
</div>
</div>
<div class="col-span-3">
<input class="w-full h-12 px-md bg-white border border-outline-variant rounded-lg font-label-md text-right" step="0.01" type="number" value="18.50"/>
</div>
<div class="col-span-2">
<select class="w-full h-12 px-md bg-white border border-outline-variant rounded-lg font-body-md">
<option>g</option>
<option>ml</option>
<option>pcs</option>
<option>oz</option>
</select>
</div>
<div class="col-span-1 flex justify-center">
<button class="w-10 h-10 flex items-center justify-center text-error opacity-0 group-hover:opacity-100 transition-opacity hover:bg-error-container rounded-full">
<span class="material-symbols-outlined">delete</span>
</button>
</div>
</div>
<!-- Row 2 -->
<div class="ingredient-row grid grid-cols-12 gap-md items-center p-sm rounded-lg hover:bg-surface-container transition-colors group">
<div class="col-span-6">
<div class="relative">
<input class="w-full h-12 pl-12 pr-md bg-white border border-outline-variant rounded-lg font-body-md" type="text" value="Whole Milk (Organic)"/>
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
</div>
</div>
<div class="col-span-3">
<input class="w-full h-12 px-md bg-white border border-outline-variant rounded-lg font-label-md text-right" step="0.01" type="number" value="160.00"/>
</div>
<div class="col-span-2">
<select class="w-full h-12 px-md bg-white border border-outline-variant rounded-lg font-body-md">
<option>ml</option>
<option>g</option>
<option>pcs</option>
</select>
</div>
<div class="col-span-1 flex justify-center">
<button class="w-10 h-10 flex items-center justify-center text-error opacity-0 group-hover:opacity-100 transition-opacity hover:bg-error-container rounded-full">
<span class="material-symbols-outlined">delete</span>
</button>
</div>
</div>
</div>
<div class="px-xl pb-xl">
<button class="w-full h-12 border-2 border-dashed border-outline-variant text-on-surface-variant font-bold rounded-lg flex items-center justify-center gap-sm hover:border-primary hover:text-primary transition-all group" id="add-ingredient">
<span class="material-symbols-outlined transition-transform group-hover:scale-125">add_circle</span>
                                Add Ingredient
                            </button>
</div>
</section>
<!-- Preparation Method -->
<section class="bg-surface-container-lowest p-xl rounded-xl border border-outline-variant shadow-sm space-y-md">
<h3 class="font-bold text-primary flex items-center gap-sm">
<span class="material-symbols-outlined">list_alt</span>
                            Preparation Notes
                        </h3>
<textarea class="w-full p-md bg-surface border border-outline-variant rounded-lg font-body-md" placeholder="Describe the barista process, temperature controls, and plating instructions..." rows="4"></textarea>
</section>
</div>
<!-- Sidebar Metadata (Col 9-12) -->
<div class="col-span-12 lg:col-span-4 space-y-lg">
<!-- Cost Analysis Card -->
<section class="bg-primary-container text-on-primary-container p-xl rounded-xl shadow-lg relative overflow-hidden">
<div class="relative z-10">
<h3 class="font-label-md text-label-md uppercase tracking-widest opacity-80 mb-md">Estimated Unit Cost</h3>
<div class="flex items-baseline gap-xs mb-sm">
<span class="text-display font-display leading-none">$1.42</span>
<span class="text-label-md">per unit</span>
</div>
<div class="space-y-sm pt-md border-t border-white/10">
<div class="flex justify-between text-sm">
<span>Target Margin</span>
<span class="font-bold">75%</span>
</div>
<div class="flex justify-between text-sm">
<span>Recommended Price</span>
<span class="font-bold">$5.75</span>
</div>
</div>
</div>
<!-- Abstract overlay -->
<div class="absolute -bottom-10 -right-10 w-40 h-40 bg-white/5 rounded-full blur-2xl"></div>
</section>
<!-- Image Upload -->
<section class="bg-surface-container-lowest p-xl rounded-xl border border-outline-variant shadow-sm text-center">
<h3 class="font-label-md text-label-md text-on-surface-variant mb-md text-left">RECIPE VISUAL</h3>
<div class="group relative rounded-xl overflow-hidden aspect-square bg-surface border-2 border-dashed border-outline-variant flex flex-col items-center justify-center cursor-pointer hover:border-primary transition-colors">
<img class="absolute inset-0 w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity" data-alt="A professional top-down culinary photograph of a beautifully crafted flat white in a ceramic cup, featuring intricate latte art with a tulip pattern. The setting is a minimalist wooden table with soft side lighting from a nearby window, capturing the creamy texture of the foam and the rich brown espresso crema. The overall tone is warm, sophisticated, and appetizing." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAB0IbNu2G-K46nZpnx4Xw3qnMxtOVjGqTlBzlwQb9JZkRJ2TIa4NldWaEk2DFSwv2plE-64puITi1RZ_fgurlAOuUEh4TR7VPdw8_CgpaUqiFQzKP7NaKQxyj6LBBm_M8y2kW4C6m3vdQo8RQKTnzHlIk9zPNvGpncCNyrYwGO80wWWTTLPFOSLD8kCGDpJnNlC2-_QY1U1kCQxtmgoSIJFbL2fZxFlU10vu650H3fb-S6prgweItgxOFsWetZoHF3RSvpN1wsmtY"/>
<div class="relative z-10 bg-white/90 p-md rounded-full shadow-lg group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-primary">photo_camera</span>
</div>
</div>
<p class="mt-sm text-xs text-on-surface-variant">Recommended: 1080x1080px (Square)</p>
</section>
<!-- Nutritional/Compliance -->
<section class="bg-surface-container-lowest p-xl rounded-xl border border-outline-variant shadow-sm space-y-md">
<h3 class="font-label-md text-label-md text-on-surface-variant">DIETARY &amp; ALLERGENS</h3>
<div class="flex flex-wrap gap-sm">
<span class="px-md py-xs bg-error-container text-on-error-container text-xs font-bold rounded-full border border-error/20">Dairy</span>
<span class="px-md py-xs bg-surface-container-high text-on-surface-variant text-xs font-bold rounded-full border border-outline-variant">Vegan Friendly</span>
<span class="px-md py-xs bg-surface-container-high text-on-surface-variant text-xs font-bold rounded-full border border-outline-variant">Gluten Free</span>
<span class="px-md py-xs bg-surface-container-high text-on-surface-variant text-xs font-bold rounded-full border border-outline-variant">Organic</span>
</div>
</section>
</div>
</div>
</div>
</main>
<!-- Floating Toast Notification (Hidden by default) -->
<div class="fixed bottom-lg right-lg bg-inverse-surface text-inverse-on-surface px-xl py-md rounded-lg shadow-2xl flex items-center gap-md translate-y-24 transition-transform duration-300 z-50" id="toast">
<span class="material-symbols-outlined text-success">check_circle</span>
<p class="font-body-md">Recipe drafted successfully.</p>
</div>
<script>
        // Simple Interaction Logic
        document.getElementById('add-ingredient').addEventListener('click', function() {
            const container = document.getElementById('ingredient-rows');
            const newRow = document.createElement('div');
            newRow.className = 'ingredient-row grid grid-cols-12 gap-md items-center p-sm rounded-lg hover:bg-surface-container transition-colors group animate-in slide-in-from-top-2 duration-200';
            newRow.innerHTML = `
                <div class="col-span-6">
                    <div class="relative">
                        <input type="text" placeholder="Search ingredients..." class="w-full h-12 pl-12 pr-md bg-white border border-outline-variant rounded-lg font-body-md">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                    </div>
                </div>
                <div class="col-span-3">
                    <input type="number" step="0.01" value="0.00" class="w-full h-12 px-md bg-white border border-outline-variant rounded-lg font-label-md text-right">
                </div>
                <div class="col-span-2">
                    <select class="w-full h-12 px-md bg-white border border-outline-variant rounded-lg font-body-md">
                        <option>g</option>
                        <option>ml</option>
                        <option>pcs</option>
                    </select>
                </div>
                <div class="col-span-1 flex justify-center">
                    <button class="delete-row w-10 h-10 flex items-center justify-center text-error opacity-0 group-hover:opacity-100 transition-opacity hover:bg-error-container rounded-full">
                        <span class="material-symbols-outlined">delete</span>
                    </button>
                </div>
            `;
            container.appendChild(newRow);
            
            // Add delete listener to new row
            newRow.querySelector('.delete-row').addEventListener('click', function() {
                newRow.remove();
            });
        });

        // Initialize delete buttons for existing rows
        document.querySelectorAll('.delete-row').forEach(btn => {
            btn.addEventListener('click', function() {
                this.closest('.ingredient-row').remove();
            });
        });

        // Save logic mockup
        const saveBtn = document.querySelector('button.bg-primary');
        saveBtn.addEventListener('click', () => {
            const toast = document.getElementById('toast');
            toast.classList.remove('translate-y-24');
            setTimeout(() => {
                toast.classList.add('translate-y-24');
            }, 3000);
        });
    </script>
</body></html>