<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Artisan POS | Register</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&amp;family=JetBrains+Mono:wght@500&amp;display=swap" rel="stylesheet"/>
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
                    },
                    "fontSize": {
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
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #817471;
        }
    </style>
</head>
<body class="bg-background text-on-background font-body-md h-screen overflow-hidden flex flex-col">
<!-- TopNavBar (Shared Component JSON) -->
<header class="w-full h-16 bg-surface-container-low shadow-sm flex justify-between items-center px-lg z-50">
<div class="flex items-center gap-xl">
<span class="font-headline-md text-headline-md font-bold text-primary">Artisan POS</span>
<nav class="hidden md:flex gap-md">
<a class="font-body-md text-body-md cursor-pointer text-on-surface-variant hover:text-primary transition-colors" href="#">Dashboard</a>
<a class="font-body-md text-body-md cursor-pointer text-primary font-bold border-b-2 border-primary pb-1" href="#">Register</a>
<a class="font-body-md text-body-md cursor-pointer text-on-surface-variant hover:text-primary transition-colors" href="#">Reports</a>
</nav>
</div>
<div class="flex items-center gap-md">
<div class="relative bg-surface-variant rounded-full px-md py-xs flex items-center gap-xs">
<span class="material-symbols-outlined text-on-surface-variant">search</span>
<input class="bg-transparent border-none focus:ring-0 text-sm w-48 placeholder-on-surface-variant" placeholder="Search menu..." type="text"/>
</div>
<button class="material-symbols-outlined text-primary p-xs hover:bg-surface-container-high rounded-full transition-all">notifications</button>
<button class="material-symbols-outlined text-primary p-xs hover:bg-surface-container-high rounded-full transition-all">settings</button>
<div class="h-8 w-8 rounded-full bg-primary-fixed flex items-center justify-center overflow-hidden border border-outline-variant">
<img class="object-cover h-full w-full" data-alt="A professional headshot of a friendly café manager with a modern boutique aesthetic, wearing a clean linen apron in a brightly lit, high-end artisan coffee shop. The lighting is soft and natural, emphasizing a professional yet inviting atmosphere consistent with the warm cream and chocolate brown brand palette." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAJpJAIzQAYez0vjhokx6SmZBO7EWHsKILxiDRxEzXWYDLlmLb2qVQ-75CLBesiSo271xzFy_lkH10Nz55dbS8Da8loenjyvCKn238FMZczX0UPyCEugovKDdPWOaYc6afv_McDk9i-cmRKutJreAy3Fhu4cZe3l-A9edD2R0evon7OhmZYDcR9kQEV3eHSIv1dUPRNPwYjlRsPCrs2Ci4OwHVM8s67UZs61JuLUuG7UXyNrpi1dxcAbuMJJMOUePpOoV06aP-DE7E"/>
</div>
</div>
</header>
<div class="flex flex-1 overflow-hidden">
<!-- SideNavBar (Shared Component JSON) -->
<aside class="w-64 h-full bg-surface-container-lowest border-r border-outline-variant flex flex-col py-lg px-md gap-sm hidden lg:flex shrink-0">
<div class="mb-md">
<h1 class="font-headline-md text-headline-md font-bold text-primary">Artisan Café</h1>
<p class="text-on-surface-variant text-label-sm font-label-sm uppercase tracking-wider">Flagship Store</p>
</div>
<div class="flex flex-col gap-xs">
<button class="flex items-center gap-md px-md py-sm bg-primary-container text-on-primary-container rounded-lg font-bold duration-150 ease-in-out active:scale-95">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">point_of_sale</span>
<span class="font-label-md text-label-md uppercase tracking-wider">Cashier</span>
</button>
<button class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high rounded-lg duration-150 ease-in-out active:scale-95">
<span class="material-symbols-outlined">inventory_2</span>
<span class="font-label-md text-label-md uppercase tracking-wider">Inventory</span>
</button>
<button class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high rounded-lg duration-150 ease-in-out active:scale-95">
<span class="material-symbols-outlined">menu_book</span>
<span class="font-label-md text-label-md uppercase tracking-wider">Recipes</span>
</button>
<button class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high rounded-lg duration-150 ease-in-out active:scale-95">
<span class="material-symbols-outlined">badge</span>
<span class="font-label-md text-label-md uppercase tracking-wider">Staff</span>
</button>
<button class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high rounded-lg duration-150 ease-in-out active:scale-95">
<span class="material-symbols-outlined">receipt_long</span>
<span class="font-label-md text-label-md uppercase tracking-wider">Transactions</span>
</button>
<button class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high rounded-lg duration-150 ease-in-out active:scale-95">
<span class="material-symbols-outlined">leaderboard</span>
<span class="font-label-md text-label-md uppercase tracking-wider">Analytics</span>
</button>
</div>
<div class="mt-auto border-t border-outline-variant pt-lg flex flex-col gap-xs">
<button class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high rounded-lg">
<span class="material-symbols-outlined">lock</span>
<span class="font-label-md text-label-md uppercase tracking-wider">Lock Screen</span>
</button>
<button class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high rounded-lg">
<span class="material-symbols-outlined">help</span>
<span class="font-label-md text-label-md uppercase tracking-wider">Help</span>
</button>
</div>
</aside>
<!-- Main Content (Register View) -->
<main class="flex-1 flex overflow-hidden">
<!-- Product Grid (70%) -->
<section class="flex-[0.7] h-full flex flex-col bg-background">
<!-- Category Tabs -->
<div class="px-lg py-md flex gap-md overflow-x-auto no-scrollbar border-b border-outline-variant bg-surface">
<button class="px-md py-sm bg-primary text-white rounded-full font-bold whitespace-nowrap">All Items</button>
<button class="px-md py-sm bg-surface-container-high text-on-surface-variant rounded-full hover:bg-outline-variant transition-colors whitespace-nowrap">Coffee</button>
<button class="px-md py-sm bg-surface-container-high text-on-surface-variant rounded-full hover:bg-outline-variant transition-colors whitespace-nowrap">Pastries</button>
<button class="px-md py-sm bg-surface-container-high text-on-surface-variant rounded-full hover:bg-outline-variant transition-colors whitespace-nowrap">Tea</button>
<button class="px-md py-sm bg-surface-container-high text-on-surface-variant rounded-full hover:bg-outline-variant transition-colors whitespace-nowrap">Merchandise</button>
<button class="px-md py-sm bg-surface-container-high text-on-surface-variant rounded-full hover:bg-outline-variant transition-colors whitespace-nowrap">Bottled</button>
</div>
<!-- Products Grid -->
<div class="flex-1 overflow-y-auto p-lg grid grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-grid-gutter custom-scrollbar content-start">
<!-- Product Card 1 -->
<div class="bg-white border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all cursor-pointer group active:scale-95 duration-150">
<div class="h-32 bg-surface-container relative">
<img class="w-full h-full object-cover" data-alt="A close-up shot of a perfectly crafted latte with intricate latte art on top, served in a high-end ceramic cup. The background shows a warm, sunlit boutique café with natural wood textures and soft focus. The aesthetic is professional, inviting, and premium, using a warm cream and rich brown color palette." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDRZBSxBualVP0zImqdADmeIu86RSBHQ33OjLjOd38LJYHNbmaBd78p2m31J3RUHjR9eFODWgDomCIkL59Er0ISzMK76Obl97sylUNKh71FGEmm_CcAEcYVKZsVNMsgCo8YjgIMiEjtDwpLbe9JpN3TfTCiqzmWpR2bP5bJDqhFlugKPQSLM4suPbeOz9nVvHZLGraF8mNzOD7PhpVO8A1oBRsWlbPvLJgGjG1n3dK6wA7JSkemC0RyueIrpDcSafzb69YvlplNE-g"/>
<div class="absolute inset-0 bg-black/5 group-hover:bg-transparent transition-colors"></div>
</div>
<div class="p-md">
<h3 class="font-headline-md text-md text-primary truncate">Artisan Latte</h3>
<div class="flex justify-between items-center mt-xs">
<span class="font-label-md text-secondary font-bold">Rp 38.000</span>
<span class="text-xs px-xs py-[2px] bg-green-100 text-green-700 rounded font-bold uppercase">In Stock</span>
</div>
</div>
</div>
<!-- Product Card 2 -->
<div class="bg-white border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all cursor-pointer group active:scale-95 duration-150">
<div class="h-32 bg-surface-container relative">
<img class="w-full h-full object-cover" data-alt="A flaky, golden-brown butter croissant resting on a minimalist white plate. Soft morning light creates gentle shadows, highlighting the delicate layers of the pastry. The scene is set in a modern, clean café environment with a warm, professional vibe, adhering to the brand's sophisticated cream and earthy tone identity." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAqR5v69XKtapv5t_MHcSQT3cal6hzZTVzE_2tVEDeAh-1XMqDfhfAO0LUTgrQRzEV6NKfokvsN4_aIkyk3_D7ImczsnSKOrnbdxdF3-C4kcGHIlch4msIqDLWYurd3piKjjSD4ePXDsN1K7jWbHOdNRaVUlFuWsRM2jTUi32wKcO0H6pf-wXKfuWIngJcdUNSkur4hnswEpjRUj2f_PgoBZNQyw7KECNJvYyig4XLWOmU_qck3f6Os6iiYuvfh1Egy_BtDiU88hjE"/>
</div>
<div class="p-md">
<h3 class="font-headline-md text-md text-primary truncate">Butter Croissant</h3>
<div class="flex justify-between items-center mt-xs">
<span class="font-label-md text-secondary font-bold">Rp 25.000</span>
<span class="text-xs px-xs py-[2px] bg-amber-100 text-amber-700 rounded font-bold uppercase">Low Stock</span>
</div>
</div>
</div>
<!-- Product Card 3 -->
<div class="bg-white border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all cursor-pointer group active:scale-95 duration-150">
<div class="h-32 bg-surface-container relative">
<img class="w-full h-full object-cover" data-alt="A vibrant, iced matcha latte showing beautiful green and white swirls in a tall glass. The lighting is crisp and bright, conveying a refreshing and modern beverage presentation. The setting is a minimalist artisan café with clean lines and premium textures, reflecting a professional and inviting retail experience." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBqlGlBWi9k4MXnOc-57XKCk55yX_a30F8c9tKX_yPGVZtl5gQ56gx5P5Aoaf3fgOUGr44kyNv1GnVUJblDTedRLEmyIJGwkwJwl1bMnyuDgKlo7N4ZbHUo-RiZsWW8iDdYafIU0eZClmqrfDkTkB-TdMfhSDF7amD3vB7XeiqLpDQ5o-0gM58Ww-ZGMQ2Q-MdryiNXm1RFiYcpqNzvW_iDvAMmtTGLG3Z9xwfz0eyt62eU5SMXDEbu5m6TvfQq2JVBa5BE2nduNIk"/>
</div>
<div class="p-md">
<h3 class="font-headline-md text-md text-primary truncate">Matcha Latte</h3>
<div class="flex justify-between items-center mt-xs">
<span class="font-label-md text-secondary font-bold">Rp 42.000</span>
<span class="text-xs px-xs py-[2px] bg-green-100 text-green-700 rounded font-bold uppercase">In Stock</span>
</div>
</div>
</div>
<!-- Product Card 4 -->
<div class="bg-white border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all cursor-pointer group active:scale-95 duration-150">
<div class="h-32 bg-surface-container relative">
<img class="w-full h-full object-cover" data-alt="An assortment of dark chocolate brownies with sea salt sprinkles, presented on a rustic wooden board. The lighting is warm and directional, accentuating the rich texture of the chocolate. The atmosphere is cozy and artisanal, consistent with a high-end boutique café style using deep browns and creamy neutral tones." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCOMoooiQgSR-WAVuobdrhIHrTiTs3M-JBnP-8cWHIwJ4iEt_YcgkXlfkUKfangZMGkA5YBZJ_vz5_OVyJYZT8hW5XM_IfXSMIS63oLxDyyoVfFZ9MfuriCXVkR9zVoFPp1XhZj4f6u5j0yWuP-PmKHhUFdI1ufjONQQSVevVoUoZPnwaY8be3bdYTd9OTn0OBLuPMr5WBsmu4FCG1-_1HiD9I_qNrzrQRqWBurMx6KKnMltYmhNry9wvLy8-q7BUdcwqqExUdNhBs"/>
</div>
<div class="p-md">
<h3 class="font-headline-md text-md text-primary truncate">Sea Salt Brownie</h3>
<div class="flex justify-between items-center mt-xs">
<span class="font-label-md text-secondary font-bold">Rp 28.000</span>
<span class="text-xs px-xs py-[2px] bg-green-100 text-green-700 rounded font-bold uppercase">In Stock</span>
</div>
</div>
</div>
<!-- Product Card 5 -->
<div class="bg-white border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all cursor-pointer group active:scale-95 duration-150">
<div class="h-32 bg-surface-container relative">
<img class="w-full h-full object-cover" data-alt="A refreshing bottle of sparkling mineral water with a minimalist artisan label, condensation droplets on the glass indicating it is chilled. The background is a clean, bright marble countertop in a high-end hospitality setting. The visual style is professional and efficient, using cool whites and soft grey accents." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAWXnkGyF3RCc5KGpBuSJSnozpL-VUEQ4k8oIzNNBMILVahNmF-PNT1U3PCO9dAghWZNPanVGrqvENsbY-fZdeojHGyLdh3dBkkbGU1JMVLjNkvkulViyhiJTSvqg-gvmgxnSltZxOQ96egpQfhI6eC-WMbxfQTWONTk1x1tU2nUi5poNzZdjGpnhRZEHjAUmKs3nNyngl7XF1fabrUcegLqJ_Pslz1ra586ukn-tIKNqQgebvO1OMnisx2l6Ocns_-yI0sdOQzj_w"/>
</div>
<div class="p-md">
<h3 class="font-headline-md text-md text-primary truncate">Sparkling Water</h3>
<div class="flex justify-between items-center mt-xs">
<span class="font-label-md text-secondary font-bold">Rp 15.000</span>
<span class="text-xs px-xs py-[2px] bg-red-100 text-red-700 rounded font-bold uppercase">Out of Stock</span>
</div>
</div>
</div>
<!-- Additional Grid Fillers (Simplified) -->
<div class="bg-white border border-outline-variant rounded-xl overflow-hidden shadow-sm p-md flex flex-col justify-between opacity-80">
<div class="h-24 bg-surface-container-high rounded-lg mb-sm flex items-center justify-center">
<span class="material-symbols-outlined text-4xl text-outline">coffee_maker</span>
</div>
<h3 class="font-headline-md text-sm text-primary">Ethiopian Roast</h3>
<span class="font-label-md text-secondary font-bold">Rp 120.000</span>
</div>
<div class="bg-white border border-outline-variant rounded-xl overflow-hidden shadow-sm p-md flex flex-col justify-between opacity-80">
<div class="h-24 bg-surface-container-high rounded-lg mb-sm flex items-center justify-center">
<span class="material-symbols-outlined text-4xl text-outline">local_cafe</span>
</div>
<h3 class="font-headline-md text-sm text-primary">Double Espresso</h3>
<span class="font-label-md text-secondary font-bold">Rp 22.000</span>
</div>
<div class="bg-white border border-outline-variant rounded-xl overflow-hidden shadow-sm p-md flex flex-col justify-between opacity-80">
<div class="h-24 bg-surface-container-high rounded-lg mb-sm flex items-center justify-center">
<span class="material-symbols-outlined text-4xl text-outline">cake</span>
</div>
<h3 class="font-headline-md text-sm text-primary">Carrot Cake</h3>
<span class="font-label-md text-secondary font-bold">Rp 35.000</span>
</div>
</div>
</section>
<!-- Cart Sidebar (30%) -->
<section class="flex-[0.3] h-full bg-white border-l border-outline-variant flex flex-col shadow-2xl relative z-40">
<!-- Header -->
<div class="p-lg border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
<div>
<h2 class="font-headline-md text-primary">Current Order</h2>
<p class="text-sm text-on-surface-variant">Order #1284 • Staff: Sarah</p>
</div>
<button class="material-symbols-outlined text-error p-sm hover:bg-error-container rounded-full transition-colors">delete_sweep</button>
</div>
<!-- Order Items List -->
<div class="flex-1 overflow-y-auto custom-scrollbar">
<div class="divide-y divide-outline-variant">
<!-- Order Item 1 -->
<div class="p-md flex gap-md hover:bg-surface-container-lowest transition-colors">
<div class="h-16 w-16 bg-surface-container rounded-lg overflow-hidden shrink-0">
<img class="w-full h-full object-cover" data-alt="Latte detail" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA4MVAUNFfg7HF62N2-s7689GXtwPsKDw3N_m6wpbZb5APlxyZA0NS3_MOMsqJLP_XJ_zkRU0Y7tIR50CHKSNtGNPdy1cbOLt3SSi4_axIpw2YLOAiTJrhGOAsAt6m6ZgtKW4Nbq8p6oxyE17EDfU_YVr2ZyaTg7XKprCEzkiMuOCvT3_TZiEfXFjOWqRX1z9iB_XGG7CCsUQ0t_wMh1fNhlKxNBEvbYCVBbE_hJlXDGkQf6_s8oTBslt1dFBZS1WgD-z1TD8h9HGk"/>
</div>
<div class="flex-1">
<div class="flex justify-between">
<span class="font-bold text-primary">Artisan Latte</span>
<span class="font-label-md text-secondary">Rp 38.000</span>
</div>
<div class="text-sm text-on-surface-variant mb-sm italic">Large, Oat Milk (+5k)</div>
<div class="flex items-center gap-md">
<div class="flex items-center border border-outline-variant rounded-lg">
<button class="px-sm py-1 hover:bg-surface-container text-primary active:scale-95 transition-transform">-</button>
<span class="px-md font-label-md text-primary border-x border-outline-variant">1</span>
<button class="px-sm py-1 hover:bg-surface-container text-primary active:scale-95 transition-transform">+</button>
</div>
<button class="text-xs text-on-surface-variant hover:text-primary underline">Add Note</button>
</div>
</div>
</div>
<!-- Order Item 2 -->
<div class="p-md flex gap-md hover:bg-surface-container-lowest transition-colors">
<div class="h-16 w-16 bg-surface-container rounded-lg overflow-hidden shrink-0">
<img class="w-full h-full object-cover" data-alt="Croissant detail" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxQFnnjMZUrJF5l0CW0XGEp1_3Y1lz90SqWvSADOWUVTuOTWwNA32QeYeO30DHJRwydSxnZ-il1z0ug817122brqWDq6vwrTYAj68cZvcBiL_HILKf5XehR6Ls-OGB3nkCe8p2dJeqwrJx6PXUzZHcPDg8jTR2DIV7PTo5GWcelT0-0G4xVICb23QmrMfJNeOtiNYYhmt_JIlVXh-qVbOgrEKSNWlrcIKNgmJt3opI2x-PZTgbGt7VWM9mqwFeaf7c_wJgLB_H7f8"/>
</div>
<div class="flex-1">
<div class="flex justify-between">
<span class="font-bold text-primary">Butter Croissant</span>
<span class="font-label-md text-secondary">Rp 25.000</span>
</div>
<div class="text-sm text-on-surface-variant mb-sm italic">Warmed</div>
<div class="flex items-center gap-md">
<div class="flex items-center border border-outline-variant rounded-lg">
<button class="px-sm py-1 hover:bg-surface-container text-primary">-</button>
<span class="px-md font-label-md text-primary border-x border-outline-variant">2</span>
<button class="px-sm py-1 hover:bg-surface-container text-primary">+</button>
</div>
</div>
</div>
</div>
</div>
</div>
<!-- Footer / Summary / Payment -->
<div class="bg-surface-container p-lg border-t border-outline-variant">
<div class="flex flex-col gap-sm mb-lg">
<div class="flex justify-between text-on-surface-variant">
<span>Subtotal</span>
<span>Rp 88.000</span>
</div>
<div class="flex justify-between text-on-surface-variant">
<span>Tax (10%)</span>
<span>Rp 8.800</span>
</div>
<div class="flex justify-between items-center text-primary font-bold text-lg pt-sm border-t border-outline-variant mt-xs">
<span>Total</span>
<span class="text-display text-2xl">Rp 96.800</span>
</div>
</div>
<!-- Payment Methods Grid -->
<div class="grid grid-cols-3 gap-sm mb-lg">
<button class="flex flex-col items-center justify-center py-sm border-2 border-primary bg-primary-fixed text-primary rounded-lg font-bold transition-all active:scale-95">
<span class="material-symbols-outlined mb-xs" style="font-variation-settings: 'FILL' 1;">payments</span>
<span class="text-[10px] uppercase tracking-tighter">Tunai</span>
</button>
<button class="flex flex-col items-center justify-center py-sm border border-outline-variant bg-white text-on-surface-variant rounded-lg hover:bg-secondary-container transition-all active:scale-95">
<span class="material-symbols-outlined mb-xs">credit_card</span>
<span class="text-[10px] uppercase tracking-tighter">Debit/CC</span>
</button>
<button class="flex flex-col items-center justify-center py-sm border border-outline-variant bg-white text-on-surface-variant rounded-lg hover:bg-secondary-container transition-all active:scale-95">
<span class="material-symbols-outlined mb-xs">qr_code_2</span>
<span class="text-[10px] uppercase tracking-tighter">Transfer</span>
</button>
</div>
<!-- Checkout Button -->
<button class="w-full bg-primary-container text-white py-lg rounded-xl font-headline-md text-xl hover:bg-primary transition-all shadow-lg active:scale-[0.98] active:shadow-sm flex items-center justify-center gap-md">
<span>Confirm Payment</span>
<span class="material-symbols-outlined">arrow_forward</span>
</button>
</div>
</section>
</main>
</div>
<!-- Numerical Keypad (Floating Modal Hidden by Default, triggered on Tunai select) -->
<div class="hidden fixed inset-0 bg-primary/20 backdrop-blur-sm z-[100] flex items-center justify-center" id="keypad-overlay">
<div class="bg-white rounded-2xl shadow-2xl p-lg w-[400px] border border-outline-variant">
<div class="flex justify-between items-center mb-lg">
<h2 class="font-headline-md text-primary">Cash Amount</h2>
<button class="material-symbols-outlined text-outline" onclick="toggleKeypad()">close</button>
</div>
<div class="bg-surface-container-low p-md rounded-xl mb-lg text-right">
<div class="text-xs text-on-surface-variant uppercase font-label-sm">Received</div>
<div class="text-display text-4xl text-primary font-bold">Rp <span id="cash-input">0</span></div>
</div>
<div class="grid grid-cols-3 gap-md">
<!-- Row 1 -->
<button class="h-16 rounded-xl bg-surface-container-high hover:bg-secondary-container text-headline-md transition-colors" onclick="pressKey('1')">1</button>
<button class="h-16 rounded-xl bg-surface-container-high hover:bg-secondary-container text-headline-md transition-colors" onclick="pressKey('2')">2</button>
<button class="h-16 rounded-xl bg-surface-container-high hover:bg-secondary-container text-headline-md transition-colors" onclick="pressKey('3')">3</button>
<!-- Row 2 -->
<button class="h-16 rounded-xl bg-surface-container-high hover:bg-secondary-container text-headline-md transition-colors" onclick="pressKey('4')">4</button>
<button class="h-16 rounded-xl bg-surface-container-high hover:bg-secondary-container text-headline-md transition-colors" onclick="pressKey('5')">5</button>
<button class="h-16 rounded-xl bg-surface-container-high hover:bg-secondary-container text-headline-md transition-colors" onclick="pressKey('6')">6</button>
<!-- Row 3 -->
<button class="h-16 rounded-xl bg-surface-container-high hover:bg-secondary-container text-headline-md transition-colors" onclick="pressKey('7')">7</button>
<button class="h-16 rounded-xl bg-surface-container-high hover:bg-secondary-container text-headline-md transition-colors" onclick="pressKey('8')">8</button>
<button class="h-16 rounded-xl bg-surface-container-high hover:bg-secondary-container text-headline-md transition-colors" onclick="pressKey('9')">9</button>
<!-- Row 4 -->
<button class="h-16 rounded-xl bg-surface-container-high hover:bg-secondary-container text-headline-md transition-colors font-bold" onclick="pressKey('000')">.000</button>
<button class="h-16 rounded-xl bg-surface-container-high hover:bg-secondary-container text-headline-md transition-colors" onclick="pressKey('0')">0</button>
<button class="h-16 rounded-xl bg-error/10 text-error hover:bg-error/20 transition-colors material-symbols-outlined" onclick="clearKey()">backspace</button>
</div>
<button class="w-full mt-lg bg-primary text-white py-md rounded-xl font-bold" onclick="toggleKeypad()">Set Amount</button>
</div>
</div>
<script>
        function toggleKeypad() {
            const overlay = document.getElementById('keypad-overlay');
            overlay.classList.toggle('hidden');
        }

        let currentCash = "0";
        function pressKey(val) {
            const display = document.getElementById('cash-input');
            if (currentCash === "0") {
                currentCash = val;
            } else {
                currentCash += val;
            }
            display.innerText = Number(currentCash).toLocaleString('id-ID');
        }

        function clearKey() {
            const display = document.getElementById('cash-input');
            currentCash = currentCash.slice(0, -1);
            if (currentCash === "") currentCash = "0";
            display.innerText = Number(currentCash).toLocaleString('id-ID');
        }

        // Simulating some responsiveness/interaction
        document.querySelectorAll('.active\\:scale-95').forEach(el => {
            el.addEventListener('click', () => {
                // Tactical vibration if supported
                if (window.navigator.vibrate) window.navigator.vibrate(5);
            });
        });
    </script>
</body></html>