<x-simas.app-shell title="Buat Laporan Kerusakan — SIMAS Sekolah" active-nav="perbaikan">
    @php
        $assetCountByRoom = $assets->groupBy('room_id')->map->count();
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <a href="{{ route('perbaikan.index') }}" class="inline-flex items-center gap-1.5 text-[12.5px] font-medium text-gray-500 hover:text-gray-900">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg>
                <span>Kembali ke Daftar Perbaikan</span>
            </a>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight mt-1">Buat Laporan Kerusakan</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Pilih ruangan terlebih dahulu, lalu pilih aset yang bermasalah dan lampirkan foto bukti.</p>
        </div>
        <a href="{{ route('scan') }}" class="inline-flex items-center gap-2 h-10 rounded-full border border-gray-200 bg-white px-4 text-[12.5px] font-medium text-gray-800 hover:bg-gray-50 transition">
            <svg class="w-4 h-4 text-[#F05A28]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><rect width="10" height="10" x="7" y="7" rx="1"/></svg>
            <span>Isi Cepat via Scan QR</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <!-- Main Form (8 cols) -->
        <section class="lg:col-span-8 card-soft p-6">
            <form action="{{ route('perbaikan.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-5">
                @csrf
                <input type="hidden" name="redirect_to" value="perbaikan.index" />

                <!-- Step 1 & 2: Cascading Searchable Dropdowns -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[12.5px] font-medium text-gray-700 mb-1.5">1. Ruangan / Lokasi <span class="text-[#F05A28]">*</span></label>
                        <select id="createRoomSelect" name="room_id" data-searchable="true" data-search-placeholder="Cari nama ruangan..." class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[13px]" required>
                            <option value="">-- Pilih Ruangan --</option>
                            @foreach ($rooms as $r)
                                @php $cnt = $assetCountByRoom[$r->id] ?? 0; @endphp
                                <option value="{{ $r->id }}" @selected((string) old('room_id', $selectedRoomId) === (string) $r->id)>
                                    {{ $r->name }} — {{ $r->building?->name ?? '-' }}{{ $cnt > 0 ? " ({$cnt} aset)" : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('room_id')
                            <p class="text-[11.5px] text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-[12.5px] font-medium text-gray-700 mb-1.5">2. Aset di Ruangan (Opsional)</label>
                        <select id="createAssetSelect" name="asset_id" data-searchable="true" data-search-placeholder="Cari kode atau nama aset..." data-selected="{{ old('asset_id', $selectedAssetId) }}" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[13px]" disabled>
                            <option value="">-- Pilih ruangan terlebih dahulu --</option>
                            @foreach ($assets as $a)
                                <option value="{{ $a->id }}" data-room-id="{{ $a->room_id }}">
                                    {{ $a->inventory_code }} — {{ $a->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('asset_id')
                            <p class="text-[11.5px] text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Title & Urgency -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-[12.5px] font-medium text-gray-700 mb-1.5">Judul Keluhan <span class="text-[#F05A28]">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: AC meneteskan air di atas meja guru" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-4 py-2.5 text-[13px] text-gray-900 focus:outline-none focus:border-[#1A1A1A] focus:bg-white transition" required />
                        @error('title')
                            <p class="text-[11.5px] text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-[12.5px] font-medium text-gray-700 mb-1.5">Tingkat Urgensi <span class="text-[#F05A28]">*</span></label>
                        <select name="urgency" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[13px]" required>
                            <option value="rendah" @selected(old('urgency') === 'rendah')>Rendah</option>
                            <option value="sedang" @selected(old('urgency', 'sedang') === 'sedang')>Sedang</option>
                            <option value="tinggi" @selected(old('urgency') === 'tinggi')>Tinggi</option>
                            <option value="darurat" @selected(old('urgency') === 'darurat')>Darurat</option>
                        </select>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-[12.5px] font-medium text-gray-700 mb-1.5">Deskripsi Kerusakan <span class="text-[#F05A28]">*</span></label>
                    <textarea rows="4" name="description" placeholder="Jelaskan kronologi, gejala kerusakan, atau posisi detail barang di dalam ruangan..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-4 py-3 text-[13px] text-gray-900 focus:outline-none focus:border-[#1A1A1A] focus:bg-white transition" required>{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-[11.5px] text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Photo Upload: Multiple Image with Add, Replace & Delete -->
                <x-simas.photo-uploader name="photos[]" label="Foto Bukti Kerusakan" :max="3" :max-mb="4" />

                <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-gray-100">
                    <a href="{{ route('perbaikan.index') }}" class="inline-flex items-center justify-center h-10 rounded-full border border-gray-200 bg-white px-5 text-[13px] font-medium text-gray-700 hover:bg-gray-50 transition">
                        Batal
                    </a>
                    <button type="submit" class="inline-flex items-center justify-center h-10 rounded-full bg-[#F05A28] px-6 text-[13px] font-semibold text-white hover:bg-[#DF4819] transition">
                        Kirim Laporan Kerusakan
                    </button>
                </div>
            </form>
        </section>

        <!-- Right Guide Panel (4 cols) -->
        <aside class="lg:col-span-4 flex flex-col gap-4">
            <section class="card-soft p-5">
                <h2 class="text-[14.5px] font-semibold text-[#111827] mb-3">Panduan Tingkat Urgensi</h2>
                <div class="flex flex-col gap-2.5 text-[12px]">
                    <div class="rounded-xl bg-rose-50/70 p-3 border border-rose-100">
                        <div class="font-semibold text-rose-700">Darurat</div>
                        <p class="text-gray-600 mt-0.5">Berbahaya bagi keselamatan (korsleting listrik, atap hampir roboh, bocor deras).</p>
                    </div>
                    <div class="rounded-xl bg-amber-50/70 p-3 border border-amber-100">
                        <div class="font-semibold text-amber-700">Tinggi</div>
                        <p class="text-gray-600 mt-0.5">Menghentikan kegiatan belajar / praktik lab secara langsung.</p>
                    </div>
                    <div class="rounded-xl bg-[#F8F9FB] p-3 border border-gray-100">
                        <div class="font-semibold text-gray-800">Sedang &amp; Rendah</div>
                        <p class="text-gray-600 mt-0.5">Kerusakan ringan yang masih bisa ditangani pada jadwal pemeliharaan rutin.</p>
                    </div>
                </div>
            </section>
        </aside>
    </div>

    <script>
        (function () {
            const roomSelect = document.getElementById('createRoomSelect');
            const assetSelect = document.getElementById('createAssetSelect');
            if (roomSelect && assetSelect) {
                const allAssetOptions = Array.from(assetSelect.querySelectorAll('option[data-room-id]'));
                let initialAssetId = assetSelect.dataset.selected || '';

                const syncAssets = () => {
                    const roomId = roomSelect.value;
                    assetSelect.innerHTML = '';

                    if (!roomId) {
                        assetSelect.disabled = true;
                        assetSelect.add(new Option('-- Pilih ruangan terlebih dahulu --', ''));
                        assetSelect.dispatchEvent(new Event('change'));
                        return;
                    }

                    assetSelect.disabled = false;
                    const matched = allAssetOptions.filter(opt => opt.dataset.roomId === roomId);
                    const defaultLabel = matched.length > 0
                        ? `-- Barang Tanpa QR / Pilih dari ${matched.length} Aset --`
                        : '-- Barang Tanpa QR / Kerusakan Fisik Ruangan --';
                    assetSelect.add(new Option(defaultLabel, ''));

                    matched.forEach(opt => {
                        const cloned = opt.cloneNode(true);
                        if (initialAssetId && cloned.value === initialAssetId) {
                            cloned.selected = true;
                        }
                        assetSelect.add(cloned);
                    });

                    initialAssetId = '';
                    assetSelect.dispatchEvent(new Event('change'));
                };

                roomSelect.addEventListener('change', syncAssets);
                syncAssets();
            }
        })();
    </script>
</x-simas.app-shell>

