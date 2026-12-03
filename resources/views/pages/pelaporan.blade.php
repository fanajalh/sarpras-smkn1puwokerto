<x-simas.app-shell title="Portal Pelaporan Kerusakan — SIMAS Sekolah" active-nav="perbaikan">
    <div class="mb-5">
        <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Pelaporan Kerusakan Fasilitas</h1>
        <p class="text-[13.5px] text-gray-500 mt-1">Laporkan barang atau ruangan rusak secara langsung dan pantau status penanganannya.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Form Pelaporan Langsung -->
        <section class="lg:col-span-5 card-soft p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-[15px] font-semibold text-[#111827]">Kirim Laporan Baru</h2>
                <a href="{{ route('scan') }}" class="rounded-full bg-[#F3F4F6] px-3 py-1 text-[11.5px] font-medium text-gray-700 hover:bg-gray-200">
                    Scan QR
                </a>
            </div>
            <form action="{{ route('perbaikan.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3.5">
                @csrf
                @php
                    $assetCountByRoom = $assets->groupBy('room_id')->map->count();
                @endphp
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">1. Ruangan / Lokasi</label>
                    <select id="pelaporanRoomSelect" name="room_id" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px]" required>
                        <option value="">-- Pilih Ruangan --</option>
                        @foreach ($rooms as $r)
                            @php $cnt = $assetCountByRoom[$r->id] ?? 0; @endphp
                            <option value="{{ $r->id }}" @selected((string) old('room_id', $selectedRoomId) === (string) $r->id)>{{ $r->name }} — {{ $r->building?->name ?? '-' }}{{ $cnt > 0 ? " ({$cnt} aset)" : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">2. Aset Spesifik di Ruangan (Opsional)</label>
                    <select id="pelaporanAssetSelect" name="asset_id" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px]" data-selected="{{ old('asset_id', $selectedAssetId) }}">
                        <option value="">-- Barang Tanpa Stiker QR / Kerusakan Fisik Ruangan --</option>
                        @foreach ($assets as $a)
                            <option value="{{ $a->id }}" data-room-id="{{ $a->room_id }}" @selected((string) old('asset_id', $selectedAssetId) === (string) $a->id)>{{ $a->inventory_code }} — {{ $a->name }}</option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-gray-400 mt-1">Jika barang belum ada stiker QR (atau rusak fisik bangunan seperti atap/lampu), biarkan opsi di atas dan tulis nama barangnya di judul keluhan.</p>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Tingkat Urgensi</label>
                    <select name="urgency" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px]" required>
                        <option value="rendah">Rendah (Tidak mengganggu KBM)</option>
                        <option value="sedang" selected>Sedang (Perlu segera ditangani)</option>
                        <option value="tinggi">Tinggi (Mengganggu praktik/KBM)</option>
                        <option value="darurat">Darurat (Berbahaya / Korsleting / Bocor parah)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Judul &amp; Deskripsi Kerusakan</label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="Judul singkat masalah..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] mb-2 focus:outline-none focus:border-[#1A1A1A]" required />
                    <textarea rows="3" name="description" placeholder="Jelaskan kondisi kerusakan saat ini..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required>{{ old('description') }}</textarea>
                </div>
                <x-simas.photo-uploader name="photos[]" label="Foto Bukti Kerusakan" :max="3" :max-mb="4" :compact="true" />
                <button type="submit" class="mt-1 w-full rounded-full bg-[#F05A28] py-2.5 text-[13px] font-semibold text-white hover:bg-[#DF4819] transition">
                    Kirim Laporan Kerusakan
                </button>
            </form>
        </section>

        <!-- Riwayat Laporan Saya -->
        <section class="lg:col-span-7 card-soft p-5">
            <h2 class="text-[15px] font-semibold text-[#111827] mb-4">Riwayat Laporan Saya</h2>
            <div class="flex flex-col gap-3">
                @forelse ($myTickets as $my)
                    @php
                        $dot = match($my->status) {
                            'selesai' => 'bg-emerald-500',
                            'dalam_perbaikan' => 'bg-amber-500',
                            'ditolak' => 'bg-rose-500',
                            default => 'bg-gray-500',
                        };
                        $text = match($my->status) {
                            'selesai' => 'text-emerald-600',
                            'dalam_perbaikan' => 'text-amber-600',
                            'ditolak' => 'text-rose-600',
                            default => 'text-gray-700',
                        };
                    @endphp
                    <div class="rounded-2xl bg-[#F8F9FB] p-4 border border-gray-100">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                            <span class="text-[12px] font-semibold text-gray-500 tabular-nums">{{ $my->ticket_number }} • {{ $my->reported_at?->translatedFormat('d M Y') ?? '-' }}</span>
                            <span class="inline-flex items-center gap-1.5 text-[12px] font-semibold {{ $text }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>{{ $my->statusLabel() }}
                            </span>
                        </div>
                        <div class="text-[14px] font-semibold text-gray-900">{{ $my->title }}</div>
                        <p class="text-[12px] text-gray-600 mt-1">
                            {{ $my->maintenanceTask?->action_notes ?: ($my->rejection_reason ?: $my->description) }}
                        </p>
                    </div>
                @empty
                    <div class="rounded-2xl bg-[#F8F9FB] p-6 border border-gray-100 text-center text-[12.5px] text-gray-400">
                        Anda belum pernah mengirimkan laporan kerusakan.
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    <script>
        (function () {
            const roomSelect = document.getElementById('pelaporanRoomSelect');
            const assetSelect = document.getElementById('pelaporanAssetSelect');
            if (!roomSelect || !assetSelect) return;

            const allAssetOptions = Array.from(assetSelect.querySelectorAll('option[data-room-id]'));
            let initialAssetId = assetSelect.dataset.selected || '';

            const syncAssets = () => {
                const roomId = roomSelect.value;
                assetSelect.innerHTML = '';

                if (!roomId) {
                    assetSelect.disabled = true;
                    assetSelect.add(new Option('-- Pilih ruangan terlebih dahulu --', ''));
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
        })();
    </script>
</x-simas.app-shell>
