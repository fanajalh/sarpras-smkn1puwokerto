<x-simas.app-shell title="Laporan & Analisis — SIMAS Sekolah" active-nav="laporan">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Laporan &amp; Analisis</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Ekspor dokumen resmi KIB/DIR serta analisis nilai aset dan tren kerusakan sekolah.</p>
        </div>
    </div>

    <!-- Export Report Generator Card -->
    <section class="card-soft p-5 mb-4">
        <h2 class="text-[15px] font-semibold text-[#111827] mb-3.5">Ekspor Laporan Resmi Sekolah</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
            <div>
                <label class="block text-[11.5px] font-medium text-gray-500 mb-1.5">Jenis Laporan</label>
                <select class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px] font-medium">
                    <option>KIB — Kartu Inventaris Barang</option>
                    <option>DIR — Daftar Inventaris Ruangan</option>
                    <option>Rekap Kondisi Aset &amp; Ruang</option>
                    <option>Rekap Biaya Pemeliharaan</option>
                </select>
            </div>
            <div>
                <label class="block text-[11.5px] font-medium text-gray-500 mb-1.5">Periode / Tahun</label>
                <select class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px] font-medium">
                    <option>Semester Ganjil 2026/2027</option>
                    <option>Tahun Anggaran 2026</option>
                    <option>Tahun Anggaran 2025</option>
                </select>
            </div>
            <div>
                <label class="block text-[11.5px] font-medium text-gray-500 mb-1.5">Sumber Dana</label>
                <select class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px] font-medium">
                    <option>Semua Sumber Dana</option>
                    <option>BOS</option>
                    <option>APBD</option>
                    <option>Komite</option>
                    <option>Hibah</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="button" class="flex-1 rounded-full bg-[#F05A28] py-2.5 px-4 text-[12.5px] font-medium text-white hover:bg-[#DF4819] transition">
                    Download PDF
                </button>
                <button type="button" class="flex-1 rounded-full border border-gray-200 bg-white py-2.5 px-4 text-[12.5px] font-medium text-gray-800 hover:bg-gray-50 transition">
                    Excel (.xlsx)
                </button>
            </div>
        </div>
    </section>

    <!-- Analysis Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <section class="lg:col-span-6 card-soft p-5">
            <h2 class="text-[15px] font-semibold text-[#111827] mb-1">Nilai Aset Berdasarkan Sumber Dana</h2>
            <p class="text-[11.5px] text-gray-400 mb-4">Distribusi total nilai perolehan inventaris aktif.</p>
            <div class="flex flex-col gap-3.5">
                @foreach ([
                    ['label' => 'Dana BOS', 'val' => 'Rp 1.120.000.000', 'pct' => 45, 'color' => 'bg-[#F05A28]'],
                    ['label' => 'APBD / Dinas', 'val' => 'Rp 845.000.000', 'pct' => 34, 'color' => 'bg-[#1A1A1A]'],
                    ['label' => 'Komite Sekolah', 'val' => 'Rp 340.372.000', 'pct' => 14, 'color' => 'bg-emerald-500'],
                    ['label' => 'Hibah / Mitra Industri', 'val' => 'Rp 180.000.000', 'pct' => 7, 'color' => 'bg-amber-500'],
                ] as $item)
                    <div>
                        <div class="flex justify-between text-[12.5px] mb-1.5">
                            <span class="font-medium text-gray-800">{{ $item['label'] }}</span>
                            <span class="font-semibold text-gray-900 tabular-nums">{{ $item['val'] }} ({{ $item['pct'] }}%)</span>
                        </div>
                        <div class="h-2.5 w-full rounded-full bg-gray-100 overflow-hidden">
                            <div class="h-full rounded-full {{ $item['color'] }}" style="width: {{ $item['pct'] }}%;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="lg:col-span-6 card-soft p-5">
            <h2 class="text-[15px] font-semibold text-[#111827] mb-1">Top 4 Ruangan Frekuensi Kerusakan Tertinggi</h2>
            <p class="text-[11.5px] text-gray-400 mb-4">Berdasarkan total tiket perbaikan tahun berjalan.</p>
            <div class="flex flex-col gap-3">
                @foreach ([
                    ['room' => 'Bengkel Pengelasan', 'tickets' => '11 Tiket', 'cost' => 'Rp 4.850.000'],
                    ['room' => 'Lab RPL 1', 'tickets' => '8 Tiket', 'cost' => 'Rp 3.100.000'],
                    ['room' => 'Ruang Guru', 'tickets' => '6 Tiket', 'cost' => 'Rp 2.400.000'],
                    ['room' => 'Lab TKJ 2', 'tickets' => '5 Tiket', 'cost' => 'Rp 1.950.000'],
                ] as $top)
                    <div class="flex items-center justify-between rounded-2xl bg-[#F8F9FB] px-4 py-3 border border-gray-100">
                        <div>
                            <div class="text-[13px] font-semibold text-gray-900">{{ $top['room'] }}</div>
                            <div class="text-[11px] text-gray-500">Akumulasi biaya: {{ $top['cost'] }}</div>
                        </div>
                        <span class="rounded-full bg-white px-3 py-1 text-[11.5px] font-semibold text-[#F05A28] border border-gray-200 tabular-nums">{{ $top['tickets'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</x-simas.app-shell>
