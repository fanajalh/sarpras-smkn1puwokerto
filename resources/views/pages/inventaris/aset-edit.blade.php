<x-simas.app-shell title="Edit Aset {{ $asset->inventory_code }} | E-Sarpras" active-nav="aset">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <a href="{{ $backUrl }}" class="inline-flex items-center gap-1.5 text-[12px] font-medium text-gray-500 hover:text-gray-900">
                <x-simas.icon name="arrow-left" class="w-3.5 h-3.5" />
                <span>{{ $from === 'detail' ? 'Kembali ke Detail Aset' : 'Kembali ke Daftar Aset' }}</span>
            </a>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight mt-1">Edit Data Aset</h1>
            <p class="text-[13.5px] text-gray-500 mt-1 tabular-nums">{{ $asset->inventory_code }} - {{ $asset->name }}</p>
        </div>

        <a href="{{ route('aset.show', $asset) }}" class="rounded-full border border-gray-200 bg-white px-4 py-2 text-[12.5px] font-medium text-gray-800 hover:bg-gray-50 transition">
            Lihat Detail &amp; QR
        </a>
    </div>

    <form action="{{ route('aset.update', $asset) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        @csrf
        @method('PUT')
        <input type="hidden" name="from" value="{{ $from }}" />

        <!-- Left / Main Form Column -->
        <div class="lg:col-span-8 flex flex-col gap-4">
            <section class="card-soft p-5 flex flex-col gap-4">
                <div>
                    <h2 class="text-[15px] font-semibold text-[#111827]">1. Informasi &amp; Penempatan Barang</h2>
                    <p class="text-[12px] text-gray-500 mt-0.5">Perbarui identitas inventaris, lokasi ruangan, kondisi, status, dan nilai barang.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1.5">Kode Inventaris</label>
                        <input type="text" name="inventory_code" value="{{ old('inventory_code', $asset->inventory_code) }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[13px] tabular-nums focus:outline-none focus:border-[#1A1A1A]" required />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1.5">Nama Barang</label>
                        <input type="text" name="name" value="{{ old('name', $asset->name) }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[13px] focus:outline-none focus:border-[#1A1A1A]" required />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1.5">Lokasi Ruangan</label>
                        <select name="room_id" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px]" data-searchable="true" data-search-placeholder="Cari ruangan atau gedung..." required>
                            @foreach ($rooms as $r)
                                <option value="{{ $r->id }}" @selected((string) old('room_id', $asset->room_id) === (string) $r->id)>
                                    {{ $r->name }} ({{ $r->building?->name ?? '-' }} • Lt. {{ $r->floor }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label class="block text-[12px] font-medium text-gray-600">Kategori</label>
                            <button type="button" data-modal-open="modalQuickCategoryEdit" class="text-[11px] font-semibold text-[#F05A28] hover:underline">+ Tambah Kategori</button>
                        </div>
                        <select id="editAssetCategorySelect" name="category_id" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px]" required>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" @selected((string) old('category_id', $asset->category_id) === (string) $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1.5">Kondisi Saat Ini</label>
                        <select name="current_condition" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px]" required>
                            <option value="baik" @selected(old('current_condition', $asset->current_condition) === 'baik')>Baik</option>
                            <option value="rusak_ringan" @selected(old('current_condition', $asset->current_condition) === 'rusak_ringan')>Rusak Ringan</option>
                            <option value="rusak_berat" @selected(old('current_condition', $asset->current_condition) === 'rusak_berat')>Rusak Berat</option>
                            <option value="hilang" @selected(old('current_condition', $asset->current_condition) === 'hilang')>Hilang</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1.5">Status Aset</label>
                        <select name="status" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px]" required>
                            <option value="aktif" @selected(old('status', $asset->status) === 'aktif')>Aktif</option>
                            <option value="dalam_perbaikan" @selected(old('status', $asset->status) === 'dalam_perbaikan')>Dalam Perbaikan</option>
                            <option value="afkir" @selected(old('status', $asset->status) === 'afkir')>Afkir</option>
                            <option value="hilang" @selected(old('status', $asset->status) === 'hilang')>Hilang</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1.5">Sumber Dana</label>
                        <select name="funding_source" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px]" required>
                            <option value="bos" @selected(old('funding_source', $asset->funding_source) === 'bos')>BOS</option>
                            <option value="apbd" @selected(old('funding_source', $asset->funding_source) === 'apbd')>APBD</option>
                            <option value="komite" @selected(old('funding_source', $asset->funding_source) === 'komite')>Komite</option>
                            <option value="hibah" @selected(old('funding_source', $asset->funding_source) === 'hibah')>Hibah</option>
                            <option value="lainnya" @selected(old('funding_source', $asset->funding_source) === 'lainnya')>Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3.5">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1.5">Tahun Pengadaan</label>
                        <input type="number" name="procurement_year" value="{{ old('procurement_year', $asset->procurement_year) }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[13px] tabular-nums focus:outline-none focus:border-[#1A1A1A]" required />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1.5">Nilai Perolehan</label>
                        <input type="text" data-rupiah-input name="acquisition_cost" value="{{ old('acquisition_cost', (int) round((float) $asset->acquisition_cost)) }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[13px] focus:outline-none focus:border-[#1A1A1A]" required />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1.5">Merek</label>
                        <input type="text" name="brand" value="{{ old('brand', $asset->brand) }}" placeholder="Epson / Dell" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[13px] focus:outline-none focus:border-[#1A1A1A]" />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1.5">Nomor Seri</label>
                        <input type="text" name="serial_number" value="{{ old('serial_number', $asset->serial_number) }}" placeholder="SN-982341" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[13px] focus:outline-none focus:border-[#1A1A1A]" />
                    </div>
                </div>

                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1.5">Catatan</label>
                    <textarea name="notes" rows="3" placeholder="Catatan kondisi atau kelengkapan barang..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[13px] focus:outline-none focus:border-[#1A1A1A]">{{ old('notes', $asset->notes) }}</textarea>
                </div>
            </section>
        </div>

        <!-- Right Column: Foto & Actions -->
        <aside class="lg:col-span-4 flex flex-col gap-4 sticky top-5">
            <section class="card-soft p-5">
                <h2 class="text-[15px] font-semibold text-[#111827] mb-1">2. Foto Barang</h2>
                <p class="text-[12px] text-gray-500 mb-3.5">Kelola atau tambah foto dokumentasi barang.</p>

                @php $existingPhotos = $asset->allPhotoPaths(); @endphp
                @if (count($existingPhotos) > 0)
                    <div class="mb-3.5 rounded-2xl border border-gray-200 bg-[#F8F9FB] p-3">
                        <div class="text-[11px] font-medium text-gray-500 mb-2">Foto Saat Ini ({{ count($existingPhotos) }})</div>
                        <div class="grid grid-cols-2 gap-2.5">
                            @foreach ($existingPhotos as $pPath)
                                <div class="rounded-xl bg-white p-1.5 border border-gray-100">
                                    <img src="{{ asset('storage/'.$pPath) }}" alt="{{ $asset->name }}" class="w-full h-24 rounded-lg object-cover" />
                                    <label class="mt-1.5 inline-flex items-center gap-1.5 text-[11px] text-rose-600 font-medium cursor-pointer">
                                        <input type="checkbox" name="remove_photos[]" value="{{ $pPath }}" class="rounded border-gray-300 text-rose-600 focus:ring-0" />
                                        <span>Hapus</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <x-simas.photo-uploader name="photos[]" label="Tambah Foto Barang" :max="5" :max-mb="4" :compact="false" />
            </section>

            <section class="card-soft p-5 flex flex-col gap-2.5">
                <button type="submit" class="w-full rounded-full bg-[#1A1A1A] py-3 px-5 text-[13.5px] font-semibold text-white hover:bg-black transition">
                    Simpan Perubahan
                </button>
                <a href="{{ $backUrl }}" class="w-full text-center rounded-full border border-gray-200 bg-white py-2.5 px-5 text-[13px] font-medium text-gray-700 hover:bg-gray-50 transition">
                    Batal
                </a>
            </section>
        </aside>
    </form>

    <x-simas.modal id="modalQuickCategoryEdit" title="Tambah Kategori Aset Baru" subtitle="Kategori baru langsung terpilih pada form edit ini">
        <form id="quickCategoryEditForm" action="{{ route('aset.kategori.store') }}" method="POST" data-no-spa="1" class="flex flex-col gap-3.5">
            @csrf
            <p id="quickCategoryEditError" class="hidden rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-[12px] text-rose-700"></p>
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

    <script>
        (function () {
            const form = document.getElementById('quickCategoryEditForm');
            const errEl = document.getElementById('quickCategoryEditError');
            const sel = document.getElementById('editAssetCategorySelect');
            form?.addEventListener('submit', async (e) => {
                e.preventDefault();
                if (errEl) { errEl.textContent = ''; errEl.classList.add('hidden'); }
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) submitBtn.disabled = true;
                try {
                    const res = await fetch(form.action, {
                        method: 'POST',
                        body: new FormData(form),
                        credentials: 'same-origin',
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    });
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok) {
                        const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                        if (errEl) { errEl.textContent = firstErr || data.message || 'Gagal menambah kategori.'; errEl.classList.remove('hidden'); }
                        return;
                    }
                    if (sel && data.id) {
                        sel.add(new Option(data.name, String(data.id), true, true));
                        sel.value = String(data.id);
                        sel.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                    form.reset();
                    window.simasModal?.closeAll?.();
                } catch {
                    if (errEl) { errEl.textContent = 'Gagal terhubung ke server.'; errEl.classList.remove('hidden'); }
                } finally {
                    if (submitBtn) submitBtn.disabled = false;
                }
            });
        })();
    </script>
</x-simas.app-shell>

