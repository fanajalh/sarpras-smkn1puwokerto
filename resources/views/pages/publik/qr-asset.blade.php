<x-simas.public-shell title="Info Aset QR — {{ $asset->inventory_code }}" active-nav="scan">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <a href="{{ route('scan') }}" class="inline-flex items-center gap-1.5 text-[12px] font-medium text-gray-500 hover:text-gray-900">
                <x-simas.icon name="arrow-left" class="w-3.5 h-3.5" />
                <span>Kembali ke Scan QR</span>
            </a>
            <h1 class="text-[24px] md:text-[28px] font-semibold tracking-tight text-[#111827] leading-tight mt-1">{{ $asset->name }}</h1>
            <p class="text-[12.5px] text-gray-500 mt-0.5">Informasi publik hasil pemindaian stiker QR inventaris sekolah.</p>
        </div>
        <span class="rounded-full px-3.5 py-1.5 text-[12px] font-semibold {{ $asset->current_condition === 'baik' ? 'bg-emerald-50 text-emerald-700' : ($asset->current_condition === 'rusak_ringan' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">
            Kondisi: {{ $asset->conditionLabel() }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Left: Identitas Publik & Status Riwayat Singkat -->
        <section class="lg:col-span-5 flex flex-col gap-4">
            <div class="card-soft p-5">
                <div class="rounded-2xl bg-[#1A1A1A] p-4 text-white mb-4">
                    <div class="text-[11px] uppercase tracking-wider text-gray-400">Kode Inventaris Unit</div>
                    <div class="text-[20px] font-bold tracking-wide tabular-nums mt-0.5">{{ $asset->inventory_code }}</div>
                    <div class="text-[12px] text-gray-300 mt-1">{{ $asset->room?->name ?? '-' }} • {{ $asset->room?->building?->name ?? '-' }}</div>
                </div>

                <div class="flex flex-col gap-2.5 text-[12.5px]">
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">Kategori</span>
                        <span class="font-semibold text-gray-900">{{ $asset->category?->name ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">Merek</span>
                        <span class="font-semibold text-gray-900">{{ $asset->brand ?: '-' }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">Lokasi Ruangan</span>
                        <span class="font-semibold text-gray-900">{{ $asset->room?->name ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-gray-500">Status Operasional</span>
                        <span class="font-semibold text-gray-900">{{ ucfirst(str_replace('_', ' ', (string) $asset->status)) }}</span>
                    </div>
                </div>

                <div class="mt-4 rounded-xl bg-[#F8F9FB] border border-gray-100 px-3.5 py-2.5 text-[11.5px] text-gray-500">
                    Ingin melihat nilai harga perolehan, biaya servis, dan histori lengkap aset?
                    <a href="{{ route('login') }}" class="font-semibold text-[#F05A28] hover:underline">Masuk sebagai Petugas / Admin</a>.
                </div>
            </div>

            <div class="card-soft p-5">
                <h2 class="text-[14.5px] font-semibold text-[#111827] mb-3">Status &amp; Riwayat Penanganan</h2>
                <div class="flex flex-col gap-2.5">
                    @forelse ($publicTimeline as $item)
                        <div class="rounded-xl bg-[#F8F9FB] border border-gray-100 p-3">
                            <div class="flex items-center justify-between gap-2 text-[11.5px]">
                                <span class="font-semibold text-gray-900">{{ $item['title'] }}</span>
                                <span class="rounded-full bg-white border border-gray-200 px-2.5 py-0.5 text-[10.5px] font-semibold text-gray-700">{{ $item['status'] }}</span>
                            </div>
                            <div class="text-[11px] text-gray-500 mt-1 space-y-0.5 tabular-nums">
                                <div>Dilaporkan rusak: <span class="font-medium text-gray-700">{{ $item['reported_label'] }}</span></div>
                                <div>Selesai diperbaiki: <span class="font-medium text-gray-700">{{ $item['completed_label'] }}</span></div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-xl bg-[#F8F9FB] border border-gray-100 p-4 text-center text-[12px] text-gray-400">
                            Belum ada catatan kerusakan pada unit ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Right: Form Cepat Lapor Kerusakan Barang Ini -->
        <section class="lg:col-span-7 card-soft p-5">
            <h2 class="text-[16px] font-semibold text-[#111827]">Laporkan Kerusakan Barang Ini</h2>
            <p class="text-[12.5px] text-gray-500 mt-0.5 mb-4">Laporan langsung tertaut ke unit <strong>{{ $asset->inventory_code }}</strong> di <strong>{{ $asset->room?->name ?? '-' }}</strong>.</p>

            <form action="{{ route('pelaporan.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3.5">
                @csrf
                <input type="hidden" name="room_id" value="{{ $asset->room_id }}" />
                <input type="hidden" name="asset_id" value="{{ $asset->id }}" />

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Pelapor <span class="text-[#F05A28]">*</span></label>
                        <input type="text" name="reporter_name" value="{{ old('reporter_name') }}" placeholder="Nama siswa / guru / staf" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Kelas / Jurusan / Jabatan</label>
                        <input type="text" name="reporter_unit" value="{{ old('reporter_unit') }}" placeholder="Contoh: XI RPL 1 / Guru Produktif" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                    </div>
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
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Judul Keluhan</label>
                    <input type="text" name="title" value="{{ old('title', $asset->name.' bermasalah') }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>

                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Detail Kerusakan</label>
                    <textarea rows="3" name="description" placeholder="Jelaskan kondisi kerusakan yang ditemukan..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required>{{ old('description') }}</textarea>
                </div>

                <x-simas.photo-uploader name="photos[]" label="Foto Bukti Kerusakan" :max="3" :max-mb="4" :compact="true" />

                <button type="submit" class="mt-1 w-full rounded-full bg-[#F05A28] py-2.5 text-[13px] font-semibold text-white hover:bg-[#DF4819] transition">
                    Kirim Laporan Kerusakan
                </button>
            </form>
        </section>
    </div>
</x-simas.public-shell>

