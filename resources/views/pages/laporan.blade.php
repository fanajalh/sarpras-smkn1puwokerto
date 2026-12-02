<x-simas.app-shell title="Laporan & Perencanaan Anggaran — SIMAS Sekolah" active-nav="laporan">
    @php
        $proposals = [
            ['code' => 'USL-2026-01', 'title' => 'Rehabilitasi Atap Gudang Sarpras', 'unit' => 'Sarpras Pusat', 'type' => 'Rehabilitasi', 'priority' => 'P1 - Mendesak', 'amount' => 'Rp 32.000.000', 'status' => 'Disetujui'],
            ['code' => 'USL-2026-02', 'title' => 'Pengadaan 10 Unit PC Lab RPL', 'unit' => 'Jurusan RPL', 'type' => 'Pengadaan Baru', 'priority' => 'P2 - Penting', 'amount' => 'Rp 115.000.000', 'status' => 'Direview'],
            ['code' => 'USL-2026-03', 'title' => 'Penggantian 2 Unit AC Ruang Guru', 'unit' => 'Kurikulum', 'type' => 'Penggantian Aset', 'priority' => 'P1 - Mendesak', 'amount' => 'Rp 14.500.000', 'status' => 'Diajukan'],
        ];
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Laporan &amp; Perencanaan Anggaran</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Ekspor laporan resmi KIB/DIR dan kelola usulan pengadaan serta rehabilitasi sekolah.</p>
        </div>
        <button type="button" class="rounded-full bg-[#1A1A1A] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-black transition">
            + Ajukan Usulan Anggaran
        </button>
    </div>

    <!-- Export Report Generator Card -->
    <section class="card-soft p-5 mb-4">
        <h2 class="text-[15px] font-semibold text-[#111827] mb-3.5">Ekspor Laporan Resmi Sekolah</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
            <div>
                <label class="block text-[11.5px] font-medium text-gray-500 mb-1">Jenis Laporan</label>
                <select class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] text-gray-800 focus:outline-none">
                    <option>KIB — Kartu Inventaris Barang</option>
                    <option>DIR — Daftar Inventaris Ruangan</option>
                    <option>Rekap Kondisi Aset &amp; Ruang</option>
                    <option>Rekap Biaya Pemeliharaan</option>
                </select>
            </div>
            <div>
                <label class="block text-[11.5px] font-medium text-gray-500 mb-1">Periode / Tahun</label>
                <select class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] text-gray-800 focus:outline-none">
                    <option>Semester Ganjil 2026/2027</option>
                    <option>Tahun Anggaran 2026</option>
                </select>
            </div>
            <div>
                <label class="block text-[11.5px] font-medium text-gray-500 mb-1">Sumber Dana</label>
                <select class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] text-gray-800 focus:outline-none">
                    <option>Semua Sumber Dana</option>
                    <option>BOS</option>
                    <option>APBD</option>
                    <option>Komite</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="button" class="flex-1 rounded-full bg-[#F05A28] py-2 px-4 text-[12.5px] font-medium text-white hover:bg-[#DF4819] transition">
                    Download PDF
                </button>
                <button type="button" class="flex-1 rounded-full border border-gray-200 bg-white py-2 px-4 text-[12.5px] font-medium text-gray-800 hover:bg-gray-50 transition">
                    Excel (.xlsx)
                </button>
            </div>
        </div>
    </section>

    <!-- Budget Proposals Table -->
    <section class="card-soft p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-[15px] font-semibold text-[#111827]">Usulan Kebutuhan &amp; Rehabilitasi (2026)</h2>
            <span class="text-[12.5px] font-semibold text-gray-700 tabular-nums">Total Diajukan: Rp 161.500.000</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8F9FB] text-[11.5px] font-medium text-gray-500">
                        <th class="py-3 pl-4 pr-3 rounded-l-xl">Kode Usulan</th>
                        <th class="py-3 px-3">Judul Kebutuhan</th>
                        <th class="py-3 px-3">Unit Pengusul</th>
                        <th class="py-3 px-3">Jenis</th>
                        <th class="py-3 px-3">Prioritas</th>
                        <th class="py-3 px-3">Estimasi Anggaran</th>
                        <th class="py-3 pr-4 rounded-r-xl">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-[12.5px]">
                    @foreach ($proposals as $p)
                        @php
                            $st = match($p['status']) {
                                'Disetujui' => ['text-emerald-600', 'bg-emerald-500'],
                                'Direview' => ['text-amber-600', 'bg-amber-500'],
                                default => ['text-gray-600', 'bg-gray-400'],
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3.5 pl-4 pr-3 font-semibold text-gray-900 tabular-nums">{{ $p['code'] }}</td>
                            <td class="py-3.5 px-3 font-medium text-gray-900">{{ $p['title'] }}</td>
                            <td class="py-3.5 px-3 text-gray-600">{{ $p['unit'] }}</td>
                            <td class="py-3.5 px-3 text-gray-600">{{ $p['type'] }}</td>
                            <td class="py-3.5 px-3 font-medium text-[#F05A28]">{{ $p['priority'] }}</td>
                            <td class="py-3.5 px-3 font-semibold text-gray-900 tabular-nums">{{ $p['amount'] }}</td>
                            <td class="py-3.5 pr-4">
                                <span class="inline-flex items-center gap-1.5 font-medium {{ $st[0] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $st[1] }}"></span>{{ $p['status'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-simas.app-shell>
