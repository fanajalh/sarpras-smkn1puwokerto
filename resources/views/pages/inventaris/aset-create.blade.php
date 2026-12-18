<x-simas.app-shell title="Tambah Aset Baru | E-Sarpras" active-nav="aset">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <a href="{{ route('aset.index', ['room_id' => $selectedRoomId]) }}" class="inline-flex items-center gap-1.5 text-[12px] font-medium text-gray-500 hover:text-gray-900">
                <x-simas.icon name="arrow-left" class="w-3.5 h-3.5" />
                <span>Kembali ke Daftar Aset</span>
            </a>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight mt-1">Tambah Aset Tetap</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Pilih lokasi ruangan penempatan, tentukan mode input (1 unit atau set), lalu lengkapi detail barang.</p>
        </div>
    </div>

    <form action="{{ route('aset.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        @csrf
        <input type="hidden" name="quantity" id="createAssetQtyHidden" value="{{ old('quantity', 1) }}" />

        <!-- Left / Main Form Column -->
        <div class="lg:col-span-8 flex flex-col gap-4">
            <!-- Section 1: Lokasi & Mode Input -->
            <section class="card-soft p-5">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <div>
                        <h2 class="text-[15px] font-semibold text-[#111827]">1. Lokasi Ruangan &amp; Mode Input</h2>
                        <p class="text-[12px] text-gray-500 mt-0.5">Pilih ruangan terlebih dahulu sebelum mengisi rincian barang.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1.5">Lokasi Ruangan Penempatan</label>
                        <select name="room_id" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px]" data-searchable="true" data-search-placeholder="Cari ruangan atau gedung..." required>
                            <option value="">Pilih Ruangan Terlebih Dahulu</option>
                            @foreach ($rooms as $r)
                                <option value="{{ $r->id }}" @selected((string) old('room_id', $selectedRoomId) === (string) $r->id)>
                                    {{ $r->name }} ({{ $r->building?->name ?? '-' }} • Lt. {{ $r->floor }} • {{ $r->assets_count }} aset)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1.5">Mode Input Barang</label>
                        <div class="grid grid-cols-2 gap-1 rounded-xl bg-[#F3F4F6] p-1">
                            <button type="button" data-create-qty-mode="single" class="create-qty-mode-btn rounded-lg py-2 text-[12.5px] font-semibold bg-[#1A1A1A] text-white transition">
                                1 Unit (Satuan)
                            </button>
                            <button type="button" data-create-qty-mode="batch" class="create-qty-mode-btn rounded-lg py-2 text-[12.5px] font-medium text-gray-600 hover:text-gray-900 transition">
                                Banyak Unit (Set)
                            </button>
                        </div>
                    </div>
                </div>

                <div id="createBatchRow" class="hidden mt-4 rounded-2xl bg-[#FFF7F3] border border-[#F05A28]/20 p-4">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-3.5">
                        <div class="sm:w-40 shrink-0">
                            <label class="block text-[12px] font-medium text-gray-700 mb-1">Jumlah Unit Set</label>
                            <input type="number" id="createBatchInput" value="{{ max(2, (int) old('quantity', 10)) }}" min="2" max="200" class="w-full rounded-xl border border-gray-200 bg-white px-3.5 py-2 text-[13px] font-semibold tabular-nums focus:outline-none focus:border-[#1A1A1A]" />
                        </div>
                        <p class="text-[12px] text-gray-600 leading-relaxed sm:pt-4">
                            Kode inventaris &amp; stiker QR unik otomatis dibuat per unit (2–200 unit), lalu diarahkan ke cetak stiker QR.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Section 2: Detail Barang -->
            <section class="card-soft p-5 flex flex-col gap-4">
                <div>
                    <h2 class="text-[15px] font-semibold text-[#111827]">2. Informasi &amp; Nilai Barang</h2>
                    <p class="text-[12px] text-gray-500 mt-0.5">Kode QR inventaris akan dibuat otomatis setelah disimpan.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1.5">Nama Barang</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Proyektor Epson EB-X500" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[13px] focus:outline-none focus:border-[#1A1A1A]" required />
                    </div>
                    <div>
                        <label id="createCodeLabel" class="block text-[12px] font-medium text-gray-600 mb-1.5">Kode Inventaris (Opsional)</label>
                        <input type="text" name="inventory_code" value="{{ old('inventory_code') }}" placeholder="Kosongkan untuk generate otomatis" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[13px] focus:outline-none focus:border-[#1A1A1A]" />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label class="block text-[12px] font-medium text-gray-600">Kategori</label>
                            <button type="button" data-modal-open="modalQuickCategory" class="text-[11px] font-semibold text-[#F05A28] hover:underline">+ Tambah Kategori</button>
                        </div>
                        <select id="assetCategorySelect" name="category_id" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px]" required>
                            <option value="">{{ $categories->isEmpty() ? 'Belum ada kategori — klik + Tambah' : 'Pilih Kategori' }}</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" @selected((string) old('category_id') === (string) $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1.5">Kondisi Awal</label>
                        <select name="initial_condition" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px]" required>
                            <option value="baik" @selected(old('initial_condition', 'baik') === 'baik')>Baik</option>
                            <option value="rusak_ringan" @selected(old('initial_condition') === 'rusak_ringan')>Rusak Ringan</option>
                            <option value="rusak_berat" @selected(old('initial_condition') === 'rusak_berat')>Rusak Berat</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1.5">Sumber Dana</label>
                        <select name="funding_source" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px]" required>
                            <option value="bos" @selected(old('funding_source', 'bos') === 'bos')>BOS</option>
                            <option value="apbd" @selected(old('funding_source') === 'apbd')>APBD</option>
                            <option value="komite" @selected(old('funding_source') === 'komite')>Komite</option>
                            <option value="hibah" @selected(old('funding_source') === 'hibah')>Hibah</option>
                            <option value="lainnya" @selected(old('funding_source') === 'lainnya')>Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3.5">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1.5">Tahun Pengadaan</label>
                        <input type="number" name="procurement_year" value="{{ old('procurement_year', date('Y')) }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[13px] focus:outline-none focus:border-[#1A1A1A]" required />
                    </div>
                    <div>
                        <label id="createCostLabel" class="block text-[12px] font-medium text-gray-600 mb-1.5">Nilai Perolehan</label>
                        <input type="text" data-rupiah-input name="acquisition_cost" value="{{ old('acquisition_cost', 0) }}" placeholder="7.250.000" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[13px] focus:outline-none focus:border-[#1A1A1A]" required />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1.5">Merek</label>
                        <input type="text" name="brand" value="{{ old('brand') }}" placeholder="Epson / Dell" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[13px] focus:outline-none focus:border-[#1A1A1A]" />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1.5">Nomor Seri</label>
                        <input type="text" name="serial_number" value="{{ old('serial_number') }}" placeholder="SN-982341" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[13px] focus:outline-none focus:border-[#1A1A1A]" />
                    </div>
                </div>
            </section>
        </div>

        <!-- Right Column: Foto & Actions -->
        <aside class="lg:col-span-4 flex flex-col gap-4 sticky top-5">
            <section class="card-soft p-5">
                <h2 class="text-[15px] font-semibold text-[#111827] mb-1">3. Foto Barang</h2>
                <p class="text-[12px] text-gray-500 mb-3.5">Unggah foto fisik barang (bisa lebih dari satu).</p>

                <x-simas.photo-uploader name="photos[]" label="Foto Barang" :max="5" :max-mb="4" :compact="false" />
            </section>

            <section class="card-soft p-5 flex flex-col gap-2.5">
                <button type="submit" class="w-full rounded-full bg-[#1A1A1A] py-3 px-5 text-[13.5px] font-semibold text-white hover:bg-black transition">
                    Simpan Aset Baru
                </button>
                <a href="{{ route('aset.index', ['room_id' => $selectedRoomId]) }}" class="w-full text-center rounded-full border border-gray-200 bg-white py-2.5 px-5 text-[13px] font-medium text-gray-700 hover:bg-gray-50 transition">
                    Batal
                </a>
            </section>
        </aside>
    </form>

    <script>
        (function () {
            const qtyHidden = document.getElementById('createAssetQtyHidden');
            const batchRow = document.getElementById('createBatchRow');
            const batchInput = document.getElementById('createBatchInput');
            const codeLabel = document.getElementById('createCodeLabel');
            const costLabel = document.getElementById('createCostLabel');
            const modeBtns = document.querySelectorAll('.create-qty-mode-btn');

            const setMode = (mode) => {
                const isBatch = mode === 'batch';
                batchRow?.classList.toggle('hidden', !isBatch);
                if (qtyHidden) {
                    qtyHidden.value = isBatch ? Math.max(2, parseInt(batchInput?.value || '10', 10)) : '1';
                }
                if (codeLabel) {
                    codeLabel.textContent = isBatch ? 'Prefix Kode Set (Opsional)' : 'Kode Inventaris (Opsional)';
                }
                if (costLabel) {
                    costLabel.textContent = isBatch ? 'Nilai Per Unit (Rp)' : 'Nilai Perolehan (Rp)';
                }
                modeBtns.forEach((btn) => {
                    const active = btn.dataset.createQtyMode === mode;
                    btn.classList.toggle('bg-[#1A1A1A]', active);
                    btn.classList.toggle('text-white', active);
                    btn.classList.toggle('font-semibold', active);
                    btn.classList.toggle('text-gray-600', !active);
                    btn.classList.toggle('font-medium', !active);
                });
            };

            modeBtns.forEach((btn) => {
                btn.addEventListener('click', () => setMode(btn.dataset.createQtyMode));
            });

            batchInput?.addEventListener('input', () => {
                if (!batchRow?.classList.contains('hidden') && qtyHidden) {
                    qtyHidden.value = Math.max(2, parseInt(batchInput.value || '2', 10));
                }
            });

            const initialQty = parseInt(qtyHidden?.value || '1', 10);
            setMode(initialQty > 1 ? 'batch' : 'single');

            const quickCatForm = document.getElementById('quickCategoryForm');
            const quickCatErr = document.getElementById('quickCategoryError');
            const catSelect = document.getElementById('assetCategorySelect');
            quickCatForm?.addEventListener('submit', async (e) => {
                e.preventDefault();
                if (quickCatErr) {
                    quickCatErr.textContent = '';
                    quickCatErr.classList.add('hidden');
                }
                const submitBtn = quickCatForm.querySelector('button[type="submit"]');
                if (submitBtn) submitBtn.disabled = true;
                try {
                    const res = await fetch(quickCatForm.action, {
                        method: 'POST',
                        body: new FormData(quickCatForm),
                        credentials: 'same-origin',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                    });
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok) {
                        const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                        if (quickCatErr) {
                            quickCatErr.textContent = firstErr || data.message || 'Gagal menambah kategori.';
                            quickCatErr.classList.remove('hidden');
                        }
                        return;
                    }
                    if (catSelect && data.id) {
                        if (catSelect.options[0] && catSelect.options[0].value === '') {
                            catSelect.options[0].textContent = 'Pilih Kategori';
                        }
                        const opt = new Option(data.name, String(data.id), true, true);
                        catSelect.add(opt);
                        catSelect.value = String(data.id);
                        catSelect.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                    quickCatForm.reset();
                    window.simasModal?.closeAll?.();
                } catch {
                    if (quickCatErr) {
                        quickCatErr.textContent = 'Gagal terhubung ke server.';
                        quickCatErr.classList.remove('hidden');
                    }
                } finally {
                    if (submitBtn) submitBtn.disabled = false;
                }
            });
        })();
    </script>

    <x-simas.modal id="modalQuickCategory" title="Tambah Kategori Aset Baru" subtitle="Kategori baru langsung terpilih pada form aset ini">
        <form id="quickCategoryForm" action="{{ route('aset.kategori.store') }}" method="POST" data-no-spa="1" class="flex flex-col gap-3.5">
            @csrf
            <p id="quickCategoryError" class="hidden rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-[12px] text-rose-700"></p>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kode Kategori</label>
                    <input type="text" name="code" placeholder="ELEK / KOMP / MEB" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] uppercase focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Golongan KIB</label>
                    <select name="kib_type" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option value="KIB_B" selected>KIB B (Peralatan &amp; Mesin)</option>
                        <option value="KIB_A">KIB A (Tanah)</option>
                        <option value="KIB_C">KIB C (Gedung &amp; Bangunan)</option>
                        <option value="KIB_E">KIB E (Aset Tetap Lainnya)</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Kategori</label>
                <input type="text" name="name" placeholder="Contoh: Elektronik / Komputer &amp; IT" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan &amp; Pilih</button>
            </div>
        </form>
    </x-simas.modal>
</x-simas.app-shell>
