@extends('layouts.mor')

@section('title', 'Manajemen Resep | Satu.rasi')

@php
    $activeNav = 'resep.index';
    $currentRole = Auth::user()?->role ?? 'Headbar';
    $isOwner = $currentRole === 'Owner';
    $canEdit = in_array($currentRole, ['Owner', 'Headbar'], true);
@endphp

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="pb-5 border-b border-mor-border">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-mor-ink">Manajemen Resep &amp; Menu</h1>
        <p class="text-sm text-mor-muted mt-1">Atur daftar menu dan takaran bahan baku per sajian.</p>
    </div>

    @if(!$isOwner)
        <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-xl px-4 py-3 text-sm flex items-center gap-2.5">
            <i class="bi bi-hourglass-split text-amber-700 text-base shrink-0" aria-hidden="true"></i>
            <span>Perubahan menu dan resep dari akun <strong>Headbar</strong> akan dikirim untuk persetujuan <strong>Owner</strong> terlebih dahulu.</span>
        </div>
    @endif

    <div id="resep-page-feedback" class="hidden rounded-xl p-3.5 text-sm font-medium" role="alert"></div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @if($canEdit)
        <!-- Create / Edit Recipe Form (Khusus Owner) -->
        <section class="lg:col-span-7 bg-white border border-mor-border rounded-2xl overflow-hidden" aria-label="Form tambah atau ubah menu dan resep">
            <div class="px-5 py-4 border-b border-mor-border bg-mor-mist flex items-center justify-between gap-2">
                <h2 id="recipe-form-title" class="text-base font-bold text-mor-ink">Buat Menu &amp; Racikan Baru</h2>
                <button type="button" id="cancel-edit-btn" class="hidden mor-btn mor-btn-secondary text-xs px-3.5">
                    Batal Edit
                </button>
            </div>

            <form id="recipe-form" class="p-5 space-y-5">
                <input type="hidden" id="edit-menu-id" value="">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nama_menu" class="block text-xs font-semibold text-mor-muted mb-1">Nama Menu</label>
                        <input id="nama_menu"
                               name="nama_menu"
                               type="text"
                               required
                               maxlength="100"
                               placeholder="Contoh: Kopi Susu Satu.rasi (R)"
                               class="w-full min-h-[44px] px-3.5 bg-mor-mist border border-mor-border rounded-xl text-sm text-mor-ink placeholder:text-mor-muted focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
                    </div>
                    <div>
                        <label for="harga_jual" class="block text-xs font-semibold text-mor-muted mb-1">Harga Jual (Rp)</label>
                        <input id="harga_jual"
                               name="harga_jual"
                               type="number"
                               required
                               min="0"
                               step="500"
                               placeholder="Contoh: 23000"
                               class="w-full min-h-[44px] px-3.5 bg-mor-mist border border-mor-border rounded-xl font-mono text-sm text-mor-ink tabular-nums placeholder:text-mor-muted focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
                    </div>
                    <div>
                        <label for="kategori" class="block text-xs font-semibold text-mor-muted mb-1">Kategori</label>
                        <select id="kategori"
                                name="kategori"
                                class="w-full min-h-[44px] px-3.5 bg-mor-mist border border-mor-border rounded-xl text-sm font-semibold text-mor-ink focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
                            <option value="Filter">Filter</option>
                            <option value="Classic" selected>Classic</option>
                            <option value="Coffee Milk">Coffee Milk</option>
                            <option value="Non Coffee">Non Coffee</option>
                            <option value="Choco Variations">Choco Variations</option>
                            <option value="Matcha Variations">Matcha Variations</option>
                            <option value="Refreshment Drinks">Refreshment Drinks</option>
                            <option value="Main Course">Main Course</option>
                            <option value="Snacks">Snacks</option>
                            <option value="Desserts">Desserts</option>
                        </select>
                    </div>
                    <div>
                        <label for="ukuran" class="block text-xs font-semibold text-mor-muted mb-1">Varian (Opsional)</label>
                        <select id="ukuran"
                                name="ukuran"
                                class="w-full min-h-[44px] px-3.5 bg-mor-mist border border-mor-border rounded-xl text-sm font-semibold text-mor-ink focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
                            <option value="">Tanpa Varian (Tunggal)</option>
                            <option value="Hot">Hot</option>
                            <option value="Iced">Iced</option>
                            <option value="Blend">Blend</option>
                        </select>
                    </div>
                </div>

                <!-- Gambar Menu (Upload File atau Link Gambar) -->
                <div class="pt-2 border-t border-mor-border space-y-2.5">
                    <span class="block text-xs font-semibold text-mor-muted">Gambar Menu</span>
                    <div class="flex flex-col sm:flex-row items-start gap-4">
                        <div class="w-20 h-20 rounded-xl bg-mor-mist border border-mor-border overflow-hidden flex items-center justify-center shrink-0">
                            <img id="gambar-preview" src="" alt="Preview gambar menu" class="hidden w-full h-full object-cover">
                            <i id="gambar-placeholder" class="bi bi-image text-2xl text-mor-muted/60" aria-hidden="true"></i>
                        </div>
                        <div class="flex-1 w-full space-y-2">
                            <div>
                                <label for="gambar_file" class="block text-[11px] font-semibold text-mor-muted mb-1">Upload Gambar (JPG, PNG, WEBP, maks. 2 MB)</label>
                                <input id="gambar_file"
                                       name="gambar_file"
                                       type="file"
                                       accept="image/jpeg,image/png,image/webp"
                                       class="block w-full text-xs text-mor-ink file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border file:border-mor-blue/20 file:text-xs file:font-bold file:bg-mor-tint file:text-mor-blue hover:file:bg-mor-blue hover:file:text-white file:transition-colors">
                            </div>
                            <div>
                                <label for="gambar" class="block text-[11px] font-semibold text-mor-muted mb-1">Atau Link Gambar (Opsional)</label>
                                <input id="gambar"
                                       name="gambar"
                                       type="text"
                                       maxlength="500"
                                       placeholder="https://..."
                                       class="w-full min-h-[40px] px-3 bg-mor-mist border border-mor-border rounded-xl text-xs text-mor-ink placeholder:text-mor-muted focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dynamic Ingredients -->
                <div class="space-y-3 pt-2 border-t border-mor-border">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-sm font-bold text-mor-ink">Komposisi Bahan Baku</h3>
                        <button type="button"
                                id="add-ingredient-btn"
                                class="mor-btn mor-btn-soft text-xs px-3.5">
                            <i class="bi bi-plus-lg text-sm" aria-hidden="true"></i>
                            <span>Tambah Bahan</span>
                        </button>
                    </div>

                    @if($bahanBakus->isEmpty())
                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm text-amber-900">
                            Belum ada data bahan baku. Minta Headbar menambahkan bahan baku terlebih dahulu.
                        </div>
                    @else
                        <div id="ingredient-rows" class="space-y-3"></div>
                    @endif
                </div>

                <!-- Cara Membuat -->
                <div class="pt-2 border-t border-mor-border">
                    <label for="cara_membuat" class="block text-xs font-semibold text-mor-muted mb-1">Cara Membuat (Opsional)</label>
                    <textarea id="cara_membuat"
                              name="cara_membuat"
                              rows="3"
                              maxlength="2000"
                              placeholder="Tuliskan langkah pembuatan dan catatan penyajian..."
                              class="w-full p-3 bg-mor-mist border border-mor-border rounded-xl text-sm text-mor-ink placeholder:text-mor-muted focus:border-mor-blue focus:ring-1 focus:ring-mor-blue"></textarea>
                </div>

                <div id="recipe-feedback" class="hidden rounded-xl p-3 text-sm font-medium" role="alert"></div>

                <div class="pt-3 border-t border-mor-border flex flex-wrap justify-end gap-3">
                    <button type="button"
                            id="reset-recipe-btn"
                            class="mor-btn mor-btn-secondary px-5">
                        Reset Form
                    </button>
                    <button type="submit"
                            id="save-recipe-btn"
                            @if($bahanBakus->isEmpty()) disabled @endif
                            class="mor-btn mor-btn-primary px-6">
                        {{ $isOwner ? 'Simpan Menu & Resep' : 'Ajukan Menu & Resep' }}
                    </button>
                </div>
            </form>
        </section>
        @endif

        <!-- Existing Menus & Recipes -->
        <section class="{{ $canEdit ? 'lg:col-span-5' : 'lg:col-span-12' }} bg-white border border-mor-border rounded-2xl overflow-hidden" aria-label="Daftar menu terdaftar">
            <div class="px-5 py-4 border-b border-mor-border bg-mor-mist space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-mor-ink">Menu Terdaftar ({{ $menus->count() }})</h2>
                    @if(!$isOwner)
                        <a href="{{ route('kasir.index') }}" class="min-h-[44px] inline-flex items-center text-xs font-semibold text-mor-blue hover:underline">Lihat di Kasir</a>
                    @endif
                </div>
                <div>
                    <label for="resep-menu-search" class="sr-only">Cari menu terdaftar</label>
                    <input id="resep-menu-search"
                           type="search"
                           placeholder="Cari menu terdaftar..."
                           class="w-full min-h-[44px] px-3 bg-white border border-mor-border rounded-xl text-sm text-mor-ink placeholder:text-mor-muted focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
                </div>
            </div>

            <div class="p-5">
                @if($menus->isEmpty())
                    <div class="bg-mor-mist border border-dashed border-mor-border rounded-xl p-6 text-center">
                        <p class="text-sm font-semibold text-mor-ink">Belum ada menu terdaftar</p>
                        <p class="text-xs text-mor-muted mt-1">Isi formulir untuk membuat menu pertama Satu.rasi.</p>
                    </div>
                @else
                    <div class="space-y-3 max-h-[640px] overflow-y-auto mor-scroll pr-1" id="registered-menu-list">
                        @foreach($menus as $menu)
                            @php
                                $resepPayload = $menu->reseps->map(fn($r) => [
                                    'id' => $r->bahan_baku_id,
                                    'jumlah' => (float) $r->jumlah_dibutuhkan,
                                ])->values();
                            @endphp
                            <article class="registered-menu-card border border-mor-border rounded-xl p-4"
                                     data-menu-search="{{ strtolower($menu->nama_menu . ' ' . ($menu->kategori ?? '')) }}">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        @if($menu->gambar)
                                            <img src="{{ $menu->gambar }}" alt="{{ $menu->nama_menu }}" width="44" height="44" loading="lazy" class="w-11 h-11 rounded-lg object-cover border border-mor-border shrink-0">
                                        @endif
                                        <div class="min-w-0">
                                            <span class="text-[11px] font-semibold text-mor-muted">{{ $menu->kategori ?? 'Coffee' }}</span>
                                            <h3 class="text-sm font-bold text-mor-ink truncate">{{ $menu->nama_menu }}</h3>
                                        </div>
                                    </div>
                                    <span class="font-mono text-sm font-bold text-mor-blue tabular-nums shrink-0">
                                        Rp {{ number_format($menu->harga_jual, 0, ',', '.') }}
                                    </span>
                                </div>

                                @if($menu->reseps->isEmpty())
                                    <p class="text-xs text-mor-muted mt-2">Belum ada takaran bahan terhubung.</p>
                                @else
                                    <ul class="mt-2.5 pt-2.5 border-t border-mor-border/70 space-y-1">
                                        @foreach($menu->reseps as $resep)
                                            <li class="flex justify-between text-xs">
                                                <span class="text-mor-muted">{{ $resep->bahanBaku->nama_bahan ?? 'Bahan dihapus' }}</span>
                                                <span class="font-mono font-medium text-mor-ink tabular-nums">
                                                    {{ $resep->jumlah_dibutuhkan }} {{ $resep->bahanBaku->satuan ?? '' }}
                                                </span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif

                                @if($menu->cara_membuat)
                                    <details class="mt-2.5 pt-2 border-t border-mor-border/70">
                                        <summary class="text-xs font-semibold text-mor-blue select-none">Cara Membuat</summary>
                                        <p class="text-xs text-mor-muted mt-1.5 leading-relaxed">{{ $menu->cara_membuat }}</p>
                                    </details>
                                @endif

                                @if($canEdit)
                                    <div class="mt-3 pt-2.5 border-t border-mor-border/70 flex justify-end gap-2">
                                        <button type="button"
                                                class="edit-menu-btn mor-btn mor-btn-soft text-xs px-3.5"
                                                data-id="{{ $menu->id }}"
                                                data-nama="{{ $menu->nama_menu }}"
                                                data-kategori="{{ $menu->kategori ?? 'Coffee' }}"
                                                data-ukuran="{{ $menu->ukuran ?? '' }}"
                                                data-harga="{{ (int) $menu->harga_jual }}"
                                                data-gambar="{{ $menu->gambar ?? '' }}"
                                                data-cara="{{ $menu->cara_membuat ?? '' }}"
                                                data-reseps='@json($resepPayload)'>
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                            <span>Edit Menu</span>
                                        </button>
                                        <button type="button"
                                                class="delete-menu-btn mor-btn mor-btn-danger text-xs px-3.5"
                                                data-id="{{ $menu->id }}"
                                                data-nama="{{ $menu->nama_menu }}">
                                            <i class="bi bi-trash3" aria-hidden="true"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>

@if($canEdit)
<template id="ingredient-row-template">
    <div class="ingredient-row grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-end p-3 bg-mor-mist border border-mor-border rounded-xl">
        <div class="sm:col-span-7">
            <label class="bahan-select-label block text-xs font-semibold text-mor-muted mb-1">Bahan Baku</label>
            <select class="bahan-select w-full min-h-[44px] px-3 bg-white border border-mor-border rounded-lg text-sm text-mor-ink focus:border-mor-blue focus:ring-1 focus:ring-mor-blue" required>
                <option value="">Pilih bahan baku...</option>
                @foreach($bahanBakus as $bb)
                    <option value="{{ $bb->id }}">{{ $bb->nama_bahan }} ({{ $bb->satuan }})</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-3">
            <label class="bahan-qty-label block text-xs font-semibold text-mor-muted mb-1">Takaran (gram / pcs)</label>
            <input type="number"
                   step="0.01"
                   min="0.01"
                   required
                   placeholder="18.00"
                   class="bahan-qty w-full min-h-[44px] px-3 bg-white border border-mor-border rounded-lg font-mono text-sm text-mor-ink tabular-nums focus:border-mor-blue focus:ring-1 focus:ring-mor-blue">
        </div>
        <div class="sm:col-span-2 flex justify-end">
            <button type="button"
                    aria-label="Hapus baris bahan"
                    class="remove-row-btn w-full sm:w-11 min-h-[44px] rounded-lg bg-white border border-mor-border text-red-700 hover:bg-red-50 hover:border-red-300 flex items-center justify-center transition-colors">
                <i class="bi bi-trash3 text-base" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</template>
@endif
@endsection

@push('scripts')
<script>
    (function () {
        // Search registered menus
        const menuSearchEl = document.getElementById('resep-menu-search');
        const menuCards = document.querySelectorAll('.registered-menu-card');
        if (menuSearchEl) {
            menuSearchEl.addEventListener('input', () => {
                const q = menuSearchEl.value.trim().toLowerCase();
                menuCards.forEach(card => {
                    card.classList.toggle('hidden', !card.getAttribute('data-menu-search').includes(q));
                });
            });
        }

        // Owner CRUD logic
        const form = document.getElementById('recipe-form');
        if (!form) return;

        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const rowsContainer = document.getElementById('ingredient-rows');
        const template = document.getElementById('ingredient-row-template');
        const addBtn = document.getElementById('add-ingredient-btn');
        const saveBtn = document.getElementById('save-recipe-btn');
        const resetBtn = document.getElementById('reset-recipe-btn');
        const cancelEditBtn = document.getElementById('cancel-edit-btn');
        const formTitle = document.getElementById('recipe-form-title');
        const editIdInput = document.getElementById('edit-menu-id');
        const feedbackEl = document.getElementById('recipe-feedback');
        const pageFeedbackEl = document.getElementById('resep-page-feedback');
        const gambarInput = document.getElementById('gambar');
        const gambarFileInput = document.getElementById('gambar_file');
        const gambarPreview = document.getElementById('gambar-preview');
        const gambarPlaceholder = document.getElementById('gambar-placeholder');
        let rowSeq = 0;

        function setImagePreview(src) {
            if (!gambarPreview || !gambarPlaceholder) return;
            if (src) {
                gambarPreview.src = src;
                gambarPreview.classList.remove('hidden');
                gambarPlaceholder.classList.add('hidden');
            } else {
                gambarPreview.src = '';
                gambarPreview.classList.add('hidden');
                gambarPlaceholder.classList.remove('hidden');
            }
        }

        if (gambarFileInput) {
            gambarFileInput.addEventListener('change', () => {
                const file = gambarFileInput.files && gambarFileInput.files[0];
                if (file) {
                    setImagePreview(URL.createObjectURL(file));
                } else {
                    setImagePreview(gambarInput ? gambarInput.value.trim() : '');
                }
            });
        }

        if (gambarInput) {
            gambarInput.addEventListener('input', () => {
                if (!gambarFileInput || !gambarFileInput.files || !gambarFileInput.files.length) {
                    setImagePreview(gambarInput.value.trim());
                }
            });
        }

        function showBanner(el, type, msg) {
            el.textContent = msg;
            el.classList.remove('hidden', 'bg-green-50', 'text-green-800', 'border', 'border-green-200', 'bg-red-50', 'text-red-800', 'border-red-200');
            if (type === 'success') {
                el.classList.add('bg-green-50', 'text-green-800', 'border', 'border-green-200');
            } else {
                el.classList.add('bg-red-50', 'text-red-800', 'border', 'border-red-200');
            }
        }

        function addRow(selectedId = '', qty = '') {
            if (!rowsContainer || !template) return;
            rowSeq++;
            const clone = template.content.cloneNode(true);
            const rowEl = clone.querySelector('.ingredient-row');
            const selectEl = rowEl.querySelector('.bahan-select');
            const qtyEl = rowEl.querySelector('.bahan-qty');
            const selectLabel = rowEl.querySelector('.bahan-select-label');
            const qtyLabel = rowEl.querySelector('.bahan-qty-label');

            selectEl.id = `bahan-select-${rowSeq}`;
            selectLabel.setAttribute('for', selectEl.id);
            qtyEl.id = `bahan-qty-${rowSeq}`;
            qtyLabel.setAttribute('for', qtyEl.id);

            if (selectedId) selectEl.value = String(selectedId);
            if (qty !== '') qtyEl.value = String(qty);

            rowEl.querySelector('.remove-row-btn').addEventListener('click', () => {
                if (rowsContainer.querySelectorAll('.ingredient-row').length > 1) {
                    rowEl.remove();
                } else {
                    showBanner(feedbackEl, 'error', 'Resep wajib memiliki minimal 1 bahan baku.');
                }
            });
            rowsContainer.appendChild(clone);
        }

        function resetToCreateMode() {
            editIdInput.value = '';
            form.reset();
            setImagePreview('');
            formTitle.textContent = 'Buat Menu & Racikan Baru';
            saveBtn.textContent = 'Simpan Menu & Resep';
            cancelEditBtn.classList.add('hidden');
            feedbackEl.classList.add('hidden');
            if (rowsContainer) {
                rowsContainer.innerHTML = '';
                addRow();
            }
        }

        if (rowsContainer) addRow();
        if (addBtn) addBtn.addEventListener('click', () => addRow());
        if (resetBtn) resetBtn.addEventListener('click', resetToCreateMode);
        if (cancelEditBtn) cancelEditBtn.addEventListener('click', resetToCreateMode);

        document.querySelectorAll('.edit-menu-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                editIdInput.value = btn.getAttribute('data-id');
                document.getElementById('nama_menu').value = btn.getAttribute('data-nama');
                document.getElementById('kategori').value = btn.getAttribute('data-kategori');
                document.getElementById('ukuran').value = btn.getAttribute('data-ukuran');
                document.getElementById('harga_jual').value = btn.getAttribute('data-harga');
                document.getElementById('cara_membuat').value = btn.getAttribute('data-cara') || '';
                const currentGambar = btn.getAttribute('data-gambar') || '';
                if (gambarInput) gambarInput.value = currentGambar;
                if (gambarFileInput) gambarFileInput.value = '';
                setImagePreview(currentGambar);

                const reseps = JSON.parse(btn.getAttribute('data-reseps') || '[]');
                if (rowsContainer) {
                    rowsContainer.innerHTML = '';
                    if (reseps.length > 0) {
                        reseps.forEach(r => addRow(r.id, r.jumlah));
                    } else {
                        addRow();
                    }
                }

                formTitle.textContent = `Edit Menu: ${btn.getAttribute('data-nama')}`;
                saveBtn.textContent = 'Simpan Perubahan';
                cancelEditBtn.classList.remove('hidden');
                feedbackEl.classList.add('hidden');
                form.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        document.querySelectorAll('.delete-menu-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                const id = btn.getAttribute('data-id');
                const nama = btn.getAttribute('data-nama');
                if (!confirm(`Hapus menu "${nama}" beserta resepnya?`)) return;

                btn.disabled = true;
                try {
                    const res = await fetch(`{{ url('/owner/resep') }}/${id}`, {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
                    });
                    const data = await res.json().catch(() => ({}));
                    if (res.ok && data.status === 'success') {
                        showBanner(pageFeedbackEl, 'success', data.message || 'Menu berhasil dihapus.');
                        setTimeout(() => window.location.reload(), 600);
                    } else {
                        showBanner(pageFeedbackEl, 'error', data.message || 'Gagal menghapus menu.');
                        btn.disabled = false;
                    }
                } catch {
                    showBanner(pageFeedbackEl, 'error', 'Gagal terhubung ke server.');
                    btn.disabled = false;
                }
            });
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            feedbackEl.classList.add('hidden');

            const editId = editIdInput.value;
            const namaMenu = document.getElementById('nama_menu').value.trim();
            const kategori = document.getElementById('kategori').value;
            const ukuran = document.getElementById('ukuran').value || null;
            const hargaJual = Number(document.getElementById('harga_jual').value);
            const caraMembuat = document.getElementById('cara_membuat').value.trim() || null;
            const bahanBaku = [];

            rowsContainer.querySelectorAll('.ingredient-row').forEach(row => {
                const id = row.querySelector('.bahan-select').value;
                const jumlah = Number(row.querySelector('.bahan-qty').value);
                if (id && jumlah > 0) {
                    bahanBaku.push({ id: Number(id), jumlah });
                }
            });

            if (!editId && bahanBaku.length === 0) {
                showBanner(feedbackEl, 'error', 'Lengkapi minimal 1 bahan baku dan takarannya.');
                return;
            }

            const url = editId ? `{{ url('/owner/resep') }}/${editId}` : "{{ route('resep.simpan') }}";
            const formData = new FormData();
            if (editId) {
                formData.append('_method', 'PUT');
            }
            formData.append('nama_menu', namaMenu);
            formData.append('kategori', kategori);
            if (ukuran) formData.append('ukuran', ukuran);
            formData.append('harga_jual', String(hargaJual));
            if (caraMembuat !== null) formData.append('cara_membuat', caraMembuat);
            if (gambarInput && gambarInput.value.trim()) {
                formData.append('gambar', gambarInput.value.trim());
            }
            if (gambarFileInput && gambarFileInput.files && gambarFileInput.files[0]) {
                formData.append('gambar_file', gambarFileInput.files[0]);
            }
            if (bahanBaku.length > 0) {
                formData.append('bahan_baku', JSON.stringify(bahanBaku));
            }

            saveBtn.disabled = true;
            saveBtn.textContent = 'Menyimpan...';

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: formData
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok && data.status === 'success') {
                    showBanner(feedbackEl, 'success', data.message || 'Menu dan resep berhasil disimpan.');
                    setTimeout(() => window.location.reload(), 700);
                } else {
                    showBanner(feedbackEl, 'error', data.message || 'Gagal menyimpan resep. Periksa input Anda.');
                    saveBtn.disabled = false;
                    saveBtn.textContent = editId ? 'Simpan Perubahan' : 'Simpan Menu & Resep';
                }
            } catch {
                showBanner(feedbackEl, 'error', 'Gagal terhubung ke server. Silakan coba lagi.');
                saveBtn.disabled = false;
                saveBtn.textContent = editId ? 'Simpan Perubahan' : 'Simpan Menu & Resep';
            }
        });
    })();
</script>
@endpush
