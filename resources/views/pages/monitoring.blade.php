<x-simas.app-shell title="Monitoring & Pemetaan Ruang — SIMAS Sekolah" active-nav="monitoring">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Monitoring &amp; Pemetaan Ruangan</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Pemeriksaan kondisi aset berkala dan pemetaan kelayakan fisik ruangan per periode.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <span class="inline-flex items-center h-10 rounded-full bg-white border border-gray-200/80 px-4 text-[12.5px] text-gray-500">
                <span>Periode: <strong class="font-semibold text-gray-900">{{ $activePeriod?->name ?? 'Belum Ada Periode' }}</strong></span>
            </span>
            <button type="button" data-modal-open="modalInputPemeriksaan" class="inline-flex items-center gap-1.5 h-10 rounded-full bg-[#1A1A1A] px-5 text-[12.5px] font-medium text-white hover:bg-black transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                <span>Input Pemeriksaan</span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 mb-4">
        <div class="lg:col-span-5">
            <x-simas.budget-progress
                title="Progres Pemeriksaan Ruangan Periode Ini"
                :used-label="$checkedRoomsCount.' Ruangan'"
                :total-label="$totalRooms.' Ruangan ('.$progressPercent.'%)'"
                separator-label="sudah dicek dari"
                :percent="$progressPercent"
            />
        </div>
        <div class="lg:col-span-7 card-soft p-5 flex items-center justify-between gap-4">
            <div>
                <h2 class="text-[14px] font-semibold text-[#111827]">Ringkasan Perubahan Kondisi Aset</h2>
                <p class="text-[12px] text-gray-500 mt-1">Perbandingan hasil cek periode berjalan terhadap kondisi sebelumnya.</p>
            </div>
            <div class="flex items-center gap-4 tabular-nums">
                <div class="text-center">
                    <div class="text-[22px] font-bold text-emerald-600">{{ number_format($tetapBaikCount, 0, ',', '.') }}</div>
                    <div class="text-[11px] text-gray-400">Tetap Baik</div>
                </div>
                <div class="text-center">
                    <div class="text-[22px] font-bold text-amber-600">{{ number_format($turunKondisiCount, 0, ',', '.') }}</div>
                    <div class="text-[11px] text-gray-400">Turun Kondisi</div>
                </div>
                <div class="text-center">
                    <div class="text-[22px] font-bold text-rose-600">{{ number_format($hilangAfkirCount, 0, ',', '.') }}</div>
                    <div class="text-[11px] text-gray-400">Hilang / Afkir</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pemetaan Kondisi Ruangan Grid -->
    <section class="card-soft p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-[15px] font-semibold text-[#111827]">Peta Kelayakan Ruangan</h2>
            <div class="flex items-center gap-3 text-[11.5px] text-gray-600">
                <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-emerald-500"></span> Layak</span>
                <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-amber-500"></span> Perhatian</span>
                <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-rose-500"></span> Rusak Berat</span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
            @foreach ($rooms as $rm)
                @php
                    $latestCheck = $rm->roomChecks->first();
                    $score = (int) round((float) ($latestCheck?->feasibility_score ?? $rm->last_feasibility_score ?? 100));
                    $statusKey = $latestCheck?->feasibility_status ?? $rm->last_feasibility_status ?? 'layak';
                    $statusText = match ($statusKey) {
                        'layak' => 'Layak',
                        'perlu_perhatian' => 'Perhatian',
                        default => 'Rusak Berat',
                    };
                    $bar = match($statusKey) {
                        'layak' => 'bg-emerald-500',
                        'perlu_perhatian' => 'bg-amber-500',
                        default => 'bg-rose-500',
                    };
                    $pill = match($statusKey) {
                        'layak' => 'bg-emerald-50 text-emerald-700',
                        'perlu_perhatian' => 'bg-amber-50 text-amber-700',
                        default => 'bg-rose-50 text-rose-700',
                    };
                @endphp
                <div class="rounded-2xl bg-[#F8F9FB] p-4 border border-gray-100">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[14px] font-semibold text-gray-900">{{ $rm->name }}</span>
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $pill }}">{{ $statusText }}</span>
                    </div>
                    <div class="flex items-center justify-between text-[12px] text-gray-500 mb-2">
                        <span class="truncate pr-2">{{ $latestCheck?->notes ?: ($rm->building?->name ?? 'Siap dicek') }}</span>
                        <span class="font-bold text-gray-900 tabular-nums">{{ $score }}%</span>
                    </div>
                    <div class="h-2 w-full rounded-full bg-gray-200 overflow-hidden">
                        <div class="h-full rounded-full {{ $bar }}" style="width: {{ max(0, min(100, $score)) }}%;"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <x-simas.modal id="modalInputPemeriksaan" title="Input Pemeriksaan Kondisi Berkala" subtitle="Periode: {{ $activePeriod?->name ?? 'Aktif' }}">
        <form action="{{ route('monitoring.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3.5">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Ruangan</label>
                    <select name="room_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        @foreach ($rooms as $rm)
                            <option value="{{ $rm->id }}" @selected((string) request('room_id') === (string) $rm->id)>{{ $rm->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Objek Pemeriksaan</label>
                    <select id="checkTargetSelect" name="check_target" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option value="room">Kondisi Fisik Ruangan</option>
                        <option value="asset">Aset di Dalam Ruangan</option>
                    </select>
                </div>
            </div>
            <div id="assetSelectWrapper" class="hidden">
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Pilih Aset yang Diperiksa</label>
                <select name="asset_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                    <option value="">-- Pilih Aset --</option>
                    @foreach ($assets as $a)
                        <option value="{{ $a->id }}" @selected((string) request('asset_id') === (string) $a->id)>{{ $a->inventory_code }} — {{ $a->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Status Hasil Cek</label>
                    <select name="result_status" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option value="layak">Layak / Baik</option>
                        <option value="perhatian">Perhatian / Rusak Ringan</option>
                        <option value="rusak_berat">Rusak Berat</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Skor Kelayakan (%)</label>
                    <input type="number" name="feasibility_score" min="0" max="100" value="90" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Catatan Temuan</label>
                <textarea rows="2" name="notes" placeholder="Contoh: Lampu depan berkedip, plafon aman..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]"></textarea>
            </div>
            <x-simas.photo-uploader name="photo" label="Foto Dokumentasi (Opsional)" :max="1" :max-mb="4" :compact="true" />
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Hasil Cek</button>
            </div>
        </form>
    </x-simas.modal>

    <script>
        (function () {
            const targetSelect = document.getElementById('checkTargetSelect');
            const assetWrap = document.getElementById('assetSelectWrapper');
            if (!targetSelect || !assetWrap) return;

            const sync = () => {
                assetWrap.classList.toggle('hidden', targetSelect.value !== 'asset');
            };
            targetSelect.addEventListener('change', sync);
            sync();
        })();
    </script>
</x-simas.app-shell>
