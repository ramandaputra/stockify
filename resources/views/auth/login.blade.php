<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>Artisan POS | Secure Login</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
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
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .pin-dot {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 2px solid #817471;
            transition: all 0.2s ease;
        }
        .pin-dot.filled {
            background-color: #33231d;
            border-color: #33231d;
            transform: scale(1.1);
        }
        .keypad-button {
            transition: transform 0.1s ease, background-color 0.15s ease;
        }
        .keypad-button:active {
            transform: scale(0.95);
        }
        .login-card {
            box-shadow: 0px 10px 15px -3px rgba(75, 56, 50, 0.05);
        }
        @keyframes shake {
            10%, 90% { transform: translate3d(-1px, 0, 0); }
            20%, 80% { transform: translate3d(2px, 0, 0); }
            30%, 50%, 70% { transform: translate3d(-4px, 0, 0); }
            40%, 60% { transform: translate3d(4px, 0, 0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }
    </style>
</head>
<body class="bg-surface text-on-surface font-body-md selection:bg-primary-fixed selection:text-on-primary-fixed min-h-screen flex items-center justify-center p-lg">
<main class="w-full max-w-[440px]">
    <div class="login-card bg-surface-container-lowest border border-outline-variant rounded-xl p-xl flex flex-col items-center">
        <div class="mb-xl flex flex-col items-center text-center">
            <img alt="Artisan Café Logo" class="w-24 h-24 mb-md object-contain" src="https://lh3.googleusercontent.com/aida/AP1WRLsYs6Nuu42_DpvryF-ziWeUQa22mTtPgOr6bZiP-92wwmzHLx39FsiANxybxRjPj09ZijsfP2jMosB5tvVBOcuvSb7at4857mflZutMsmR2jXWomy7Z7I7h4bsj0YiPEvYtCE1o6Z7SKSZhFYYAt8uh59VnsqWJv2n4Iufctf6vYYsB4V7umIsL7N0fPjdsG-orObPOG3wcWrUTmPa6MHAP5a-xKkYm5Un2lLG-poNRgo7jc4h9r8O7rg"/>
            <h1 class="font-headline-md text-headline-md text-primary tracking-tight">Artisan Café</h1>
            <p class="font-label-md text-label-md text-on-surface-variant mt-xs">SECURE STAFF LOGIN</p>
        </div>
        <div class="w-full mb-xl">
            <div class="flex justify-center gap-md py-md mb-xs" id="pin-display">
                <div class="pin-dot"></div>
                <div class="pin-dot"></div>
                <div class="pin-dot"></div>
                <div class="pin-dot"></div>
                <div class="pin-dot"></div>
                <div class="pin-dot"></div>
            </div>
            <div class="text-center h-5">
                <p class="text-error font-label-sm hidden" id="error-message">Invalid PIN. Please try again.</p>
            </div>
        </div>
        <div class="grid grid-cols-3 gap-md w-full">
            <button class="keypad-button flex items-center justify-center h-16 bg-surface-container-low border border-outline-variant rounded-lg font-headline-md text-headline-md hover:bg-surface-container-high active:bg-secondary-container" onclick="appendPin('1')" type="button">1</button>
            <button class="keypad-button flex items-center justify-center h-16 bg-surface-container-low border border-outline-variant rounded-lg font-headline-md text-headline-md hover:bg-surface-container-high active:bg-secondary-container" onclick="appendPin('2')" type="button">2</button>
            <button class="keypad-button flex items-center justify-center h-16 bg-surface-container-low border border-outline-variant rounded-lg font-headline-md text-headline-md hover:bg-surface-container-high active:bg-secondary-container" onclick="appendPin('3')" type="button">3</button>
            <button class="keypad-button flex items-center justify-center h-16 bg-surface-container-low border border-outline-variant rounded-lg font-headline-md text-headline-md hover:bg-surface-container-high active:bg-secondary-container" onclick="appendPin('4')" type="button">4</button>
            <button class="keypad-button flex items-center justify-center h-16 bg-surface-container-low border border-outline-variant rounded-lg font-headline-md text-headline-md hover:bg-surface-container-high active:bg-secondary-container" onclick="appendPin('5')" type="button">5</button>
            <button class="keypad-button flex items-center justify-center h-16 bg-surface-container-low border border-outline-variant rounded-lg font-headline-md text-headline-md hover:bg-surface-container-high active:bg-secondary-container" onclick="appendPin('6')" type="button">6</button>
            <button class="keypad-button flex items-center justify-center h-16 bg-surface-container-low border border-outline-variant rounded-lg font-headline-md text-headline-md hover:bg-surface-container-high active:bg-secondary-container" onclick="appendPin('7')" type="button">7</button>
            <button class="keypad-button flex items-center justify-center h-16 bg-surface-container-low border border-outline-variant rounded-lg font-headline-md text-headline-md hover:bg-surface-container-high active:bg-secondary-container" onclick="appendPin('8')" type="button">8</button>
            <button class="keypad-button flex items-center justify-center h-16 bg-surface-container-low border border-outline-variant rounded-lg font-headline-md text-headline-md hover:bg-surface-container-high active:bg-secondary-container" onclick="appendPin('9')" type="button">9</button>
            <button class="keypad-button flex items-center justify-center h-16 bg-surface-container-low border border-outline-variant rounded-lg text-on-surface-variant hover:bg-error-container hover:text-on-error-container" onclick="clearPin()" type="button">
                <span class="material-symbols-outlined">backspace</span>
            </button>
            <button class="keypad-button flex items-center justify-center h-16 bg-surface-container-low border border-outline-variant rounded-lg font-headline-md text-headline-md hover:bg-surface-container-high active:bg-secondary-container" onclick="appendPin('0')" type="button">0</button>
            <button class="keypad-button flex items-center justify-center h-16 bg-primary-container text-on-primary-container rounded-lg hover:opacity-90 active:scale-95 shadow-md" onclick="submitPin()" type="button">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">login</span>
            </button>
        </div>
        <div class="mt-xl w-full flex justify-between items-center px-sm">
            <button class="font-label-sm text-on-surface-variant hover:text-primary transition-colors flex items-center gap-xs">
                <span class="material-symbols-outlined text-[18px]">help</span>
                Forgot PIN?
            </button>
            <div class="flex items-center gap-sm">
                <div class="w-2 h-2 rounded-full bg-green-500"></div>
                <span class="font-label-sm text-on-surface-variant">System Online</span>
            </div>
        </div>
    </div>
    <footer class="mt-lg text-center">
        <p class="font-label-sm text-on-surface-variant opacity-60">Terminal: REG-01 (Flagship Store)</p>
        <p class="font-label-sm text-on-surface-variant opacity-60 mt-xs">© 2026 Artisan POS. All Rights Reserved.</p>
    </footer>
</main>
<script>
        let currentPin = "";
        const MAX_PIN_LENGTH = 6; 
        const dots = document.querySelectorAll('.pin-dot');
        const errorMessage = document.getElementById('error-message');

        function updateDisplay() {
            dots.forEach((dot, index) => {
                if (index < currentPin.length) {
                    dot.classList.add('filled');
                } else {
                    dot.classList.remove('filled');
                }
            });
            
            if (currentPin.length > 0) {
                errorMessage.classList.add('hidden');
            }
        }

        function appendPin(num) {
            if (currentPin.length < MAX_PIN_LENGTH) {
                currentPin += num;
                updateDisplay();
                
                if (currentPin.length === MAX_PIN_LENGTH) {
                    setTimeout(() => {
                        const display = document.getElementById('pin-display');
                        display.classList.add('animate-pulse');
                        setTimeout(() => submitPin(), 300);
                    }, 150);
                }
            }
        }

        function clearPin() {
            currentPin = currentPin.slice(0, -1);
            updateDisplay();
        }

        function submitPin() {
            if (currentPin.length < MAX_PIN_LENGTH) {
                showError("Please enter a 6-digit PIN.");
                return;
            }

            fetch("{{ route('login.pin') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    pin: currentPin
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    const card = document.querySelector('.login-card');
                    card.innerHTML = `
                        <div class="py-2xl flex flex-col items-center animate-fade-in">
                            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-md">
                                <span class="material-symbols-outlined text-green-700 text-4xl">check_circle</span>
                            </div>
                            <h2 class="font-headline-md text-headline-md text-primary">Welcome, ${data.nama}</h2>
                            <p class="font-body-md text-on-surface-variant mt-sm">Opening register window...</p>
                        </div>
                    `;
                    setTimeout(() => {
                        window.location.href = data.redirect_to;
                    }, 1000);
                } else {
                    showError(data.message || "Invalid PIN. Access Denied.");
                    currentPin = "";
                    updateDisplay();
                    
                    const display = document.getElementById('pin-display');
                    display.classList.add('animate-shake');
                    display.style.animation = 'shake 0.4s cubic-bezier(.36,.07,.19,.97) both';
                    setTimeout(() => {
                        display.style.animation = '';
                        display.classList.remove('animate-pulse');
                    }, 400);
                }
            })
            .catch(err => {
                showError("System error. Please try again.");
                currentPin = "";
                updateDisplay();
                const display = document.getElementById('pin-display');
                display.classList.remove('animate-pulse');
            });
        }

        function showError(msg) {
            errorMessage.textContent = msg;
            errorMessage.classList.remove('hidden');
        }

        document.addEventListener('keydown', (e) => {
            if (e.key >= '0' && e.key <= '9') appendPin(e.key);
            if (e.key === 'Backspace') clearPin();
            if (e.key === 'Enter') submitPin();
        });
</script>
</body>
</html>