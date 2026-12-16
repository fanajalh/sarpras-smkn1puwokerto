<x-simas.public-shell title="Lapor Barang {{ $asset->inventory_code }} | E-Sarpras" active-nav="scan">
    <div class="max-w-[580px] mx-auto flex flex-col gap-3.5">
        <div class="flex items-center justify-between gap-2">
            <a href="{{ route('scan') }}" class="inline-flex items-center gap-1.5 text-[12.5px] font-medium text-gray-500 hover:text-gray-900">
                <x-simas.icon name="arrow-left" class="w-3.5 h-3.5" />
                <span>Scan QR</span>
            </a>
            <span class="rounded-full px-3 py-1 text-[12px] font-semibold {{ $asset->current_condition === 'baik' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($asset->current_condition === 'rusak_ringan' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-rose-50 text-rose-700 border border-rose-200') }}">
                {{ $asset->conditionLabel() }}
            </span>
        </div>

        <!-- Kartu Judul Form (Gaya Google Form) -->
        <div class="card-soft border-t-4 border-t-[#F05A28] p-5">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-[#F05A28]">Lapor Kerusakan Barang</div>
            <h1 class="text-[21px] sm:text-[24px] font-bold tracking-tight text-[#111827] leading-snug mt-1">
                {{ $asset->name }}
            </h1>
            <p class="text-[12.5px] text-gray-500 mt-1">
                <span class="font-semibold text-gray-800 tabular-nums">{{ $asset->inventory_code }}</span>
                • {{ $asset->room?->name ?? '-' }}
            </p>
            <p class="text-[11.5px] text-gray-400 mt-2"><span class="text-[#F05A28] font-semibold">*</span> Wajib diisi</p>
        </div>

        <form action="{{ route('pelaporan.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3.5">
            @csrf
            <input type="hidden" name="room_id" value="{{ $asset->room_id }}" />
            <input type="hidden" name="asset_id" value="{{ $asset->id }}" />

            <div class="card-soft p-4 sm:p-5 flex flex-col gap-3">
                <div class="text-[13.5px] font-semibold text-[#111827]">1. Pelapor</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama <span class="text-[#F05A28]">*</span></label>
                        <input type="text" name="reporter_name" value="{{ old('reporter_name') }}" placeholder="Nama lengkap" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[14px] focus:bg-white focus:outline-none focus:border-[#F05A28]" required />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Kelas / Jabatan</label>
                        <input type="text" name="reporter_unit" value="{{ old('reporter_unit') }}" placeholder="Contoh: XI RPL 1 / Guru" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[14px] focus:bg-white focus:outline-none focus:border-[#F05A28]" />
                    </div>
                </div>
            </div>

            <div class="card-soft p-4 sm:p-5">
                <div class="text-[13.5px] font-semibold text-[#111827] mb-2.5">2. Urgensi <span class="text-[#F05A28]">*</span></div>
                @php $selectedUrgency = old('urgency', 'sedang'); @endphp
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    @foreach ([
                        'rendah' => ['Rendah', 'Normal'],
                        'sedang' => ['Sedang', 'Perlu dicek'],
                        'tinggi' => ['Tinggi', 'Ganggu KBM'],
                        'darurat' => ['Darurat', 'Bahaya'],
                    ] as $val => [$label, $hint])
                        <label class="flex items-start gap-2 rounded-xl border border-gray-200 bg-[#F8F9FB] px-3 py-2.5 cursor-pointer transition hover:border-gray-300 has-[:checked]:border-[#F05A28] has-[:checked]:bg-orange-50/50">
                            <input type="radio" name="urgency" value="{{ $val }}" @checked($selectedUrgency === $val) class="mt-0.5 h-4 w-4 accent-[#F05A28]" required />
                            <span class="leading-tight">
                                <span class="block text-[13px] font-semibold text-gray-900">{{ $label }}</span>
                                <span class="block text-[11px] text-gray-500 mt-0.5">{{ $hint }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="card-soft p-4 sm:p-5 flex flex-col gap-3">
                <div class="text-[13.5px] font-semibold text-[#111827]">3. Keluhan &amp; Foto <span class="text-[#F05A28]">*</span></div>
                <input type="text" name="title" value="{{ old('title', $asset->name.' bermasalah') }}" placeholder="Judul singkat" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[14px] focus:bg-white focus:outline-none focus:border-[#F05A28]" required />
                <textarea rows="3" name="description" placeholder="Jelaskan kerusakannya..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[14px] focus:bg-white focus:outline-none focus:border-[#F05A28]" required>{{ old('description') }}</textarea>
                <x-simas.photo-uploader name="photos[]" label="Foto (Opsional, maks. 3)" :max="3" :max-mb="4" :compact="true" />
            </div>

            <button type="submit" class="w-full rounded-full bg-[#F05A28] py-3.5 text-[14.5px] font-semibold text-white shadow-sm hover:bg-[#DF4819] active:scale-[0.99] transition">
                Kirim Laporan
            </button>
        </form>

        <!-- Info Barang & Riwayat Ringkas -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 mt-2">
            <div class="card-soft p-4">
                <div class="text-[13px] font-semibold text-[#111827] mb-2.5">Info Barang</div>
                <div class="flex flex-col gap-1.5 text-[12px]">
                    <div class="flex justify-between py-1 border-b border-gray-100">
                        <span class="text-gray-500">Kode</span>
                        <span class="font-semibold text-gray-900 tabular-nums">{{ $asset->inventory_code }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-gray-100">
                        <span class="text-gray-500">Kategori</span>
                        <span class="font-semibold text-gray-900">{{ $asset->category?->name ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-gray-100">
                        <span class="text-gray-500">Merek</span>
                        <span class="font-semibold text-gray-900">{{ $asset->brand ?: '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-gray-500">Lokasi</span>
                        <span class="font-semibold text-gray-900">{{ $asset->room?->name ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <div class="card-soft p-4">
                <div class="text-[13px] font-semibold text-[#111827] mb-2.5">Riwayat Penanganan</div>
                <div class="flex flex-col gap-2">
                    @forelse ($publicTimeline as $item)
                        <div class="rounded-xl bg-[#F8F9FB] border border-gray-100 p-2.5">
                            <div class="flex items-center justify-between gap-2 text-[11.5px]">
                                <span class="font-semibold text-gray-900">{{ $item['title'] }}</span>
                                <span class="rounded-full bg-white border border-gray-200 px-2 py-0.5 text-[10px] font-semibold text-gray-700">{{ $item['status'] }}</span>
                            </div>
                            <div class="inline-flex items-center gap-1 text-[11px] text-gray-500 mt-1 tabular-nums">
                                <span>{{ $item['reported_label'] }}</span>
                                <x-simas.icon name="arrow-right" class="w-3 h-3 text-gray-400" />
                                <span>{{ $item['completed_label'] }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-[12px] text-gray-400">Belum ada riwayat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-simas.public-shell>
