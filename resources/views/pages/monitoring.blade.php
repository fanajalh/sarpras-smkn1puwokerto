<x-simas.app-shell title="Monitoring & Pemetaan Ruang — SIMAS Sekolah" active-nav="monitoring">
    @php
        $roomMap = [
            ['name' => 'Lab RPL 1', 'score' => 94, 'status' => 'Layak', 'note' => 'Semua komponen baik'],
            ['name' => 'Lab TKJ 2', 'score' => 91, 'status' => 'Layak', 'note' => 'Kelistrikan & AC normal'],
            ['name' => 'Bengkel Las', 'score' => 68, 'status' => 'Perhatian', 'note' => 'Exhaust fan & meja butuh cek'],
            ['name' => 'Kelas XII RPL 2', 'score' => 88, 'status' => 'Layak', 'note' => 'Pencahayaan baik'],
            ['name' => 'Gudang Sarpras', 'score' => 42, 'status' => 'Rusak Berat', 'note' => 'Atap bocor & plafon rusak'],
            ['name' => 'Ruang Guru', 'score' => 72, 'status' => 'Perhatian', 'note' => '1 unit AC bocor'],
        ];
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Monitoring &amp; Pemetaan Ruangan</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Pemeriksaan kondisi aset berkala dan pemetaan kelayakan fisik ruangan per periode.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <span class="rounded-full bg-emerald-50 border border-emerald-200 px-3.5 py-2 text-[12px] font-semibold text-emerald-700">
                Periode Aktif: Semester Ganjil 2026/2027
            </span>
            <button type="button" data-modal-open="modalInputPemeriksaan" class="rounded-full bg-[#1A1A1A] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-black transition">
                + Input Pemeriksaan
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 mb-4">
        <div class="lg:col-span-5">
            <x-simas.budget-progress
                title="Progres Pemeriksaan Ruangan Periode Ini"
                used-label="18 Ruangan"
                total-label="24 Ruangan (75%)"
                :percent="75"
            />
        </div>
        <div class="lg:col-span-7 card-soft p-5 flex items-center justify-between gap-4">
            <div>
                <h2 class="text-[14px] font-semibold text-[#111827]">Ringkasan Perubahan Kondisi Aset</h2>
                <p class="text-[12px] text-gray-500 mt-1">Perbandingan hasil cek periode berjalan terhadap periode sebelumnya.</p>
            </div>
            <div class="flex items-center gap-4 tabular-nums">
                <div class="text-center">
                    <div class="text-[22px] font-bold text-emerald-600">1.210</div>
                    <div class="text-[11px] text-gray-400">Tetap Baik</div>
                </div>
                <div class="text-center">
                    <div class="text-[22px] font-bold text-amber-600">14</div>
                    <div class="text-[11px] text-gray-400">Turun Kondisi</div>
                </div>
                <div class="text-center">
                    <div class="text-[22px] font-bold text-rose-600">3</div>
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
            @foreach ($roomMap as $rm)
                @php
                    $bar = match($rm['status']) {
                        'Layak' => 'bg-emerald-500',
                        'Perhatian' => 'bg-amber-500',
                        default => 'bg-rose-500',
                    };
                    $pill = match($rm['status']) {
                        'Layak' => 'bg-emerald-50 text-emerald-700',
                        'Perhatian' => 'bg-amber-50 text-amber-700',
                        default => 'bg-rose-50 text-rose-700',
                    };
                @endphp
                <div class="rounded-2xl bg-[#F8F9FB] p-4 border border-gray-100">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[14px] font-semibold text-gray-900">{{ $rm['name'] }}</span>
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $pill }}">{{ $rm['status'] }}</span>
                    </div>
                    <div class="flex items-center justify-between text-[12px] text-gray-500 mb-2">
                        <span>{{ $rm['note'] }}</span>
                        <span class="font-bold text-gray-900 tabular-nums">{{ $rm['score'] }}%</span>
                    </div>
                    <div class="h-2 w-full rounded-full bg-gray-200 overflow-hidden">
                        <div class="h-full rounded-full {{ $bar }}" style="width: {{ $rm['score'] }}%;"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <x-simas.modal id="modalInputPemeriksaan" title="Input Pemeriksaan Kondisi Berkala" subtitle="Periode: Semester Ganjil 2026/2027">
        <form action="#" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3.5">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Ruangan</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option>Lab RPL 1</option>
                        <option>Lab TKJ 2</option>
                        <option>Bengkel Pengelasan</option>
                        <option>Gudang Sarpras</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Objek Pemeriksaan</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option>Kondisi Fisik Ruangan</option>
                        <option>Aset di Dalam Ruangan</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Status Hasil Cek</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option>Layak / Baik</option>
                        <option>Perhatian / Rusak Ringan</option>
                        <option>Rusak Berat</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Skor Kelayakan (%)</label>
                    <input type="number" min="0" max="100" value="90" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Catatan Temuan</label>
                <textarea rows="2" placeholder="Contoh: Lampu depan berkedip, plafon aman..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]"></textarea>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Foto Dokumentasi (Opsional)</label>
                <input type="file" accept="image/*" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3 py-1.5 text-[12px] text-gray-600" />
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Hasil Cek</button>
            </div>
        </form>
    </x-simas.modal>
</x-simas.app-shell>

