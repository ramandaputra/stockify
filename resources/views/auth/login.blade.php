<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Staf | Satu.rasi</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/app-icon.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
        body {
            background-color: #F4F6FB;
            color: #0B132B;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        button:not(:disabled), a[href], select:not(:disabled), label[for] { cursor: pointer; }
        button:disabled, select:disabled { cursor: not-allowed; }
        :focus-visible {
            outline: 2px solid #0220F4;
            outline-offset: 2px;
        }
        .pin-dot {
            width: 16px;
            height: 16px;
            border-radius: 9999px;
            border: 2px solid #94A3B8;
            background-color: transparent;
            transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.15s ease;
        }
        .pin-dot.filled {
            background-color: #0220F4;
            border-color: #0220F4;
            transform: scale(1.1);
        }
        @keyframes shake {
            20%, 60% { transform: translateX(-5px); }
            40%, 80% { transform: translateX(5px); }
        }
        .pin-shake {
            animation: shake 0.35s ease-in-out;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 sm:p-6">
    <main class="w-full max-w-4xl bg-white border border-mor-border rounded-2xl overflow-hidden grid grid-cols-1 md:grid-cols-12 shadow-sm">
        <!-- Brand Column -->
        <section class="md:col-span-5 bg-mor-blue text-white p-8 sm:p-10 flex flex-col justify-between">
            <div>
                <img src="{{ asset('images/app-icon-transparent.png') }}"
                     alt="Logo Satu.rasi"
                     width="128"
                     height="128"
                     fetchpriority="high"
                     class="w-28 h-28 sm:w-32 sm:h-32 object-contain mx-auto md:mx-0">
            </div>
            <div class="mt-8 text-center md:text-left">
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">Satu.rasi</h1>
                <p class="text-sm text-white/85 mt-2 leading-relaxed">
                    Pilih akun terlebih dahulu, lalu masukkan PIN 6 digit untuk membuka terminal kasir atau panel operasional.
                </p>
            </div>
            <footer class="mt-8 pt-4 border-t border-white/15 text-xs text-white/80 text-center md:text-left">
                <p>Terminal Kasir &amp; Operasional</p>
                <p class="mt-1">&copy; {{ date('Y') }} Satu.rasi</p>
            </footer>
        </section>

        <!-- Auth Column -->
        <section class="md:col-span-7 p-6 sm:p-10 flex flex-col justify-center" id="login-panel">
            <!-- STEP 1: Pilih Akun + PIN -->
            <div id="step-pin-auth" class="max-w-sm w-full mx-auto">
                <div class="mb-5">
                    <h2 class="text-xl font-bold text-mor-ink">Masuk Akun Staf</h2>
                    <p class="text-sm text-mor-muted mt-1">Pilih akun lalu masukkan PIN 6 digit.</p>
                </div>

                <!-- Account Dropdown -->
                <div class="mb-5">
                    <label for="account-select" class="block text-xs font-semibold text-mor-muted mb-1.5">
                        <i class="bi bi-person-badge me-1" aria-hidden="true"></i>Pilih Akun
                    </label>
                    <select id="account-select"
                            class="w-full min-h-[48px] px-3.5 bg-mor-mist border border-mor-border rounded-xl text-sm font-semibold text-mor-ink focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
                        <option value="Owner">Owner</option>
                        <option value="Headbar">Headbar</option>
                        <option value="Shift Pagi">Shift Pagi (08.00 - 16.00 WIB)</option>
                        <option value="Shift Malam">Shift Malam (16.00 - 23.00 WIB)</option>
                    </select>
                </div>

                <!-- PIN Indicator -->
                <div class="mb-5">
                    <div class="flex justify-center gap-3.5 py-4 px-3 bg-mor-mist border border-mor-border rounded-xl"
                         id="pin-display"
                         role="status"
                         aria-live="polite"
                         aria-label="0 dari 6 digit PIN dimasukkan">
                        <div class="pin-dot"></div>
                        <div class="pin-dot"></div>
                        <div class="pin-dot"></div>
                        <div class="pin-dot"></div>
                        <div class="pin-dot"></div>
                        <div class="pin-dot"></div>
                    </div>

                    <div class="min-h-[28px] mt-2.5 text-center" aria-live="assertive">
                        <p id="status-loading" class="hidden text-sm font-medium text-mor-blue">Memverifikasi PIN...</p>
                        <p id="error-message" class="hidden text-sm font-semibold text-red-700 bg-red-50 border border-red-200 rounded-lg px-3 py-1.5"></p>
                    </div>
                </div>

                <!-- Numeric Keypad -->
                <div class="grid grid-cols-3 gap-3" role="group" aria-label="Papan angka PIN">
                    @foreach(['1','2','3','4','5','6','7','8','9'] as $digit)
                        <button type="button"
                                onclick="appendPin('{{ $digit }}')"
                                class="h-14 rounded-xl bg-mor-mist border border-mor-border text-xl font-bold text-mor-ink font-mono hover:bg-mor-tint hover:border-mor-blue hover:text-mor-blue active:bg-mor-blue active:text-white active:scale-[0.97] transition-all">
                            {{ $digit }}
                        </button>
                    @endforeach

                    <button type="button"
                            onclick="clearPin()"
                            aria-label="Hapus satu digit"
                            class="h-14 rounded-xl bg-white border border-mor-border text-mor-muted hover:bg-red-50 hover:border-red-300 hover:text-red-700 active:bg-red-100 transition-colors flex items-center justify-center">
                        <i class="bi bi-backspace text-xl" aria-hidden="true"></i>
                    </button>

                    <button type="button"
                            onclick="appendPin('0')"
                            class="h-14 rounded-xl bg-mor-mist border border-mor-border text-xl font-bold text-mor-ink font-mono hover:bg-mor-tint hover:border-mor-blue hover:text-mor-blue active:bg-mor-blue active:text-white transition-colors">
                        0
                    </button>

                    <button type="button"
                            id="submit-pin-btn"
                            onclick="submitPin()"
                            aria-label="Masuk"
                            class="h-14 rounded-xl bg-mor-blue text-white font-semibold hover:bg-mor-dark active:bg-mor-deep disabled:opacity-50 transition-colors flex items-center justify-center gap-1.5">
                        <i class="bi bi-box-arrow-in-right text-lg" aria-hidden="true"></i>
                        <span class="text-sm">Masuk</span>
                    </button>
                </div>

                <p class="mt-5 text-xs text-mor-muted text-center">
                    Lupa PIN akses? Hubungi Owner Satu.rasi untuk bantuan reset.
                </p>
            </div>

            <!-- STEP 2: Wajib Input Kas Awal (Muncul setelah PIN benar untuk Shift Pagi / Malam yang belum buka kasir) -->
            <div id="step-kas-awal" class="hidden max-w-sm w-full mx-auto">
                <div class="mb-5 pb-4 border-b border-mor-border flex items-start justify-between gap-2">
                    <div>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md bg-mor-tint text-mor-blue text-xs font-bold mb-1.5">
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                            <span>PIN Terverifikasi</span>
                        </span>
                        <h2 class="text-xl font-bold text-mor-ink">Input Kas Awal</h2>
                        <p id="kas-awal-account-info" class="text-xs text-mor-muted mt-0.5"></p>
                    </div>
                    <button type="button" id="cancel-kas-awal-btn" class="min-h-[44px] px-3 rounded-xl bg-mor-mist border border-mor-border text-xs font-bold text-mor-ink hover:border-mor-blue">
                        Kembali
                    </button>
                </div>

                <form id="login-kas-awal-form" class="space-y-4">
                    <div>
                        <label for="login-kas-awal-input" class="block text-xs font-semibold text-mor-muted mb-1">
                            <i class="bi bi-cash-stack text-mor-blue me-1" aria-hidden="true"></i>Jumlah Kas Awal di Laci (Rp) *
                        </label>
                        <input id="login-kas-awal-input"
                               type="number"
                               min="0"
                               step="1000"
                               required
                               placeholder="Contoh: 200000"
                               class="w-full min-h-[48px] px-3.5 bg-mor-mist border border-mor-border rounded-xl font-mono text-base font-bold text-mor-ink tabular-nums focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 mt-2">
                            @foreach([100000 => '100rb', 200000 => '200rb', 300000 => '300rb', 500000 => '500rb'] as $val => $lbl)
                                <button type="button" data-login-kas-preset="{{ $val }}" class="login-kas-preset min-h-[44px] rounded-xl bg-mor-mist border border-mor-border text-xs font-mono font-bold text-mor-ink hover:border-mor-blue hover:text-mor-blue active:scale-[0.98] transition-all">
                                    {{ $lbl }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label for="login-kas-catatan" class="block text-xs font-semibold text-mor-muted mb-1">Catatan Pembukaan (Opsional)</label>
                        <input id="login-kas-catatan"
                               type="text"
                               maxlength="500"
                               placeholder="Contoh: Uang pecahan kecil siap"
                               class="w-full min-h-[44px] px-3.5 bg-mor-mist border border-mor-border rounded-xl text-sm text-mor-ink focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
                    </div>

                    <p id="kas-awal-error" class="hidden text-sm font-semibold text-red-700 bg-red-50 border border-red-200 rounded-lg px-3 py-2" role="alert"></p>

                    <button type="submit" id="submit-kas-awal-btn" class="w-full min-h-[48px] rounded-xl bg-mor-blue text-white font-bold text-sm hover:bg-mor-dark disabled:opacity-50 transition-colors flex items-center justify-center gap-2">
                        <i class="bi bi-unlock-fill" aria-hidden="true"></i>
                        <span>Buka Kasir &amp; Masuk</span>
                    </button>
                </form>
            </div>
        </section>
    </main>

    <script>
        let currentPin = "";
        let verifiedPin = "";
        let isSubmitting = false;
        let waitingKasAwal = false;
        const MAX_PIN_LENGTH = 6;

        const stepPinAuth = document.getElementById('step-pin-auth');
        const stepKasAwal = document.getElementById('step-kas-awal');
        const kasAwalAccountInfo = document.getElementById('kas-awal-account-info');
        const kasAwalInput = document.getElementById('login-kas-awal-input');
        const kasCatatanInput = document.getElementById('login-kas-catatan');
        const kasAwalError = document.getElementById('kas-awal-error');
        const submitKasAwalBtn = document.getElementById('submit-kas-awal-btn');
        const accountSelect = document.getElementById('account-select');
        const dots = document.querySelectorAll('.pin-dot');
        const pinDisplay = document.getElementById('pin-display');
        const errorMessage = document.getElementById('error-message');
        const statusLoading = document.getElementById('status-loading');
        const submitBtn = document.getElementById('submit-pin-btn');

        accountSelect.addEventListener('change', () => {
            currentPin = "";
            updateDisplay();
            errorMessage.classList.add('hidden');
        });

        function updateDisplay() {
            dots.forEach((dot, index) => {
                dot.classList.toggle('filled', index < currentPin.length);
            });
            pinDisplay.setAttribute('aria-label', `${currentPin.length} dari ${MAX_PIN_LENGTH} digit PIN dimasukkan`);
            if (currentPin.length > 0) {
                errorMessage.classList.add('hidden');
            }
        }

        function appendPin(num) {
            if (isSubmitting || currentPin.length >= MAX_PIN_LENGTH) return;
            currentPin += num;
            updateDisplay();
            if (currentPin.length === MAX_PIN_LENGTH) {
                setTimeout(() => submitPin(), 180);
            }
        }

        function clearPin() {
            if (isSubmitting) return;
            currentPin = currentPin.slice(0, -1);
            updateDisplay();
        }

        function setLoading(loading) {
            isSubmitting = loading;
            submitBtn.disabled = loading;
            accountSelect.disabled = loading;
            statusLoading.classList.toggle('hidden', !loading);
        }

        function showError(msg) {
            errorMessage.textContent = msg;
            errorMessage.classList.remove('hidden');
        }

        function submitPin() {
            if (isSubmitting) return;
            if (currentPin.length < MAX_PIN_LENGTH) {
                showError("Masukkan 6 digit PIN terlebih dahulu.");
                return;
            }

            setLoading(true);
            errorMessage.classList.add('hidden');

            fetch("{{ route('login.pin') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    account: accountSelect.value,
                    pin: currentPin
                })
            })
            .then(async res => {
                const data = await res.json().catch(() => ({}));
                return { ok: res.ok, data };
            })
            .then(({ ok, data }) => {
                setLoading(false);
                if (ok && data.status === 'require_kas_awal') {
                    verifiedPin = currentPin;
                    waitingKasAwal = true;
                    kasAwalAccountInfo.textContent = `${data.nama} wajib memasukkan kas awal sebelum masuk.`;
                    kasAwalInput.value = '';
                    kasCatatanInput.value = '';
                    kasAwalError.classList.add('hidden');
                    stepPinAuth.classList.add('hidden');
                    stepKasAwal.classList.remove('hidden');
                    kasAwalInput.focus();
                } else if (ok && data.status === 'success') {
                    showLoginSuccess(data.nama, data.redirect_to);
                } else {
                    showError(data.message || "PIN tidak sesuai. Silakan coba lagi.");
                    currentPin = "";
                    updateDisplay();
                    pinDisplay.classList.remove('pin-shake');
                    void pinDisplay.offsetWidth;
                    pinDisplay.classList.add('pin-shake');
                }
            })
            .catch(() => {
                setLoading(false);
                showError("Gagal terhubung ke server. Periksa koneksi lalu coba lagi.");
                currentPin = "";
                updateDisplay();
            });
        }

        function showLoginSuccess(nama, redirectTo) {
            const panel = document.getElementById('login-panel');
            panel.innerHTML = `
                <div class="max-w-sm w-full mx-auto text-center py-8">
                    <div class="w-16 h-16 rounded-2xl bg-green-50 border border-green-200 text-green-700 flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-check-circle-fill text-3xl" aria-hidden="true"></i>
                    </div>
                    <h2 class="text-xl font-bold text-mor-ink">Selamat datang, ${nama}</h2>
                    <p class="text-sm text-mor-muted mt-2">Membuka halaman operasional Satu.rasi...</p>
                </div>
            `;
            setTimeout(() => {
                window.location.href = redirectTo;
            }, 700);
        }

        document.querySelectorAll('.login-kas-preset').forEach(btn => {
            btn.addEventListener('click', () => {
                kasAwalInput.value = btn.getAttribute('data-login-kas-preset');
            });
        });

        document.getElementById('cancel-kas-awal-btn').addEventListener('click', () => {
            waitingKasAwal = false;
            verifiedPin = "";
            currentPin = "";
            updateDisplay();
            stepKasAwal.classList.add('hidden');
            stepPinAuth.classList.remove('hidden');
        });

        document.getElementById('login-kas-awal-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            kasAwalError.classList.add('hidden');

            if (kasAwalInput.value === '' || Number(kasAwalInput.value) < 0) {
                kasAwalError.textContent = 'Jumlah kas awal wajib diisi (minimal 0).';
                kasAwalError.classList.remove('hidden');
                kasAwalInput.focus();
                return;
            }

            submitKasAwalBtn.disabled = true;
            submitKasAwalBtn.textContent = 'Membuka kasir...';

            try {
                const res = await fetch("{{ route('login.pin') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        account: accountSelect.value,
                        pin: verifiedPin,
                        kas_awal: Number(kasAwalInput.value),
                        catatan: kasCatatanInput.value.trim() || null
                    })
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok && data.status === 'success') {
                    showLoginSuccess(data.nama, data.redirect_to);
                } else {
                    kasAwalError.textContent = data.message || 'Gagal membuka kasir. Silakan coba lagi.';
                    kasAwalError.classList.remove('hidden');
                    submitKasAwalBtn.disabled = false;
                    submitKasAwalBtn.innerHTML = '<i class="bi bi-unlock-fill" aria-hidden="true"></i><span>Buka Kasir &amp; Masuk</span>';
                }
            } catch {
                kasAwalError.textContent = 'Gagal terhubung ke server. Silakan coba lagi.';
                kasAwalError.classList.remove('hidden');
                submitKasAwalBtn.disabled = false;
                submitKasAwalBtn.innerHTML = '<i class="bi bi-unlock-fill" aria-hidden="true"></i><span>Buka Kasir &amp; Masuk</span>';
            }
        });

        document.addEventListener('keydown', (e) => {
            if (waitingKasAwal || document.activeElement === accountSelect) return;
            if (e.key >= '0' && e.key <= '9') appendPin(e.key);
            if (e.key === 'Backspace') clearPin();
            if (e.key === 'Enter') submitPin();
        });
    </script>
</body>
</html>
