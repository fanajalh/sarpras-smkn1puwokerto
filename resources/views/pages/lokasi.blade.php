<x-simas.app-shell title="Master Data Lokasi — SIMAS Sekolah" active-nav="lokasi">
    @php
        $rooms = [
            ['code' => 'GD-A-101', 'name' => 'Lab RPL 1', 'building' => 'Gedung A • Lt. 1', 'type' => 'Laboratorium', 'pj' => 'Budi Santoso, S.Kom', 'assets' => 142, 'status' => 'Layak'],
            ['code' => 'GD-A-102', 'name' => 'Lab TKJ 2', 'building' => 'Gedung A • Lt. 1', 'type' => 'Laboratorium', 'pj' => 'Siti Aminah, S.T', 'assets' => 118, 'status' => 'Layak'],
            ['code' => 'GD-B-001', 'name' => 'Bengkel Pengelasan', 'building' => 'Gedung B • Lt. 1', 'type' => 'Bengkel SMK', 'pj' => 'Hendra Wijaya, S.Pd', 'assets' => 86, 'status' => 'Perhatian'],
            ['code' => 'GD-C-204', 'name' => 'Ruang Kelas XII RPL 2', 'building' => 'Gedung C • Lt. 2', 'type' => 'Ruang Kelas', 'pj' => 'Dewi Lestari, M.Pd', 'assets' => 44, 'status' => 'Layak'],
            ['code' => 'GD-B-003', 'name' => 'Gudang Sarpras Lama', 'building' => 'Gedung B • Lt. 1', 'type' => 'Gudang', 'pj' => 'Staf TU Sarpras', 'assets' => 29, 'status' => 'Rusak Berat'],
        ];
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Master Data Lokasi</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Kelola hierarki gedung, lantai, ruangan, penanggung jawab, dan QR Code pintu.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <button type="button" data-modal-open="modalTambahGedung" class="rounded-full border border-gray-200 bg-white px-4 py-2.5 text-[13px] font-medium text-gray-800 hover:bg-gray-50 transition">
                + Tambah Gedung
            </button>
            <button type="button" data-modal-open="modalTambahRuangan" class="rounded-full bg-[#1A1A1A] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-black transition">
                + Tambah Ruangan
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
        <x-simas.kpi-card title="Total Gedung" value="4" trend="100%" :trend-up="true" subtitle="Terpetakan" variant="orange" />
        <x-simas.kpi-card title="Total Ruangan" value="24" trend="2" :trend-up="true" subtitle="Ruang aktif" />
        <x-simas.kpi-card title="Ruang Layak" value="19" trend="79%" :trend-up="true" subtitle="Siap pakai" />
        <x-simas.kpi-card title="Perlu Perhatian" value="5" trend="21%" :trend-up="false" subtitle="Butuh cek/rehab" />
    </div>

    <!-- Rooms Table Card -->
    <section class="card-soft p-5">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div class="flex items-center gap-2">
                <button type="button" class="rounded-full bg-[#1A1A1A] px-4 py-1.5 text-[12px] font-medium text-white">Semua Gedung</button>
                <button type="button" class="rounded-full bg-[#F8F9FB] px-4 py-1.5 text-[12px] font-medium text-gray-600 hover:bg-gray-100">Gedung A</button>
                <button type="button" class="rounded-full bg-[#F8F9FB] px-4 py-1.5 text-[12px] font-medium text-gray-600 hover:bg-gray-100">Gedung B</button>
                <button type="button" class="rounded-full bg-[#F8F9FB] px-4 py-1.5 text-[12px] font-medium text-gray-600 hover:bg-gray-100">Gedung C</button>
            </div>
            <input type="text" placeholder="Cari ruangan atau PJ..." class="rounded-full border border-gray-200 bg-[#F8F9FB] px-4 py-1.5 text-[12px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:border-gray-400 w-56" />
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8F9FB] text-[11.5px] font-medium text-gray-500">
                        <th class="py-3 pl-4 pr-3 rounded-l-xl">Kode Ruang</th>
                        <th class="py-3 px-3">Nama Ruangan</th>
                        <th class="py-3 px-3">Gedung &amp; Lantai</th>
                        <th class="py-3 px-3">Jenis</th>
                        <th class="py-3 px-3">Penanggung Jawab</th>
                        <th class="py-3 px-3">Jumlah Aset</th>
                        <th class="py-3 px-3">Kelayakan</th>
                        <th class="py-3 pr-4 rounded-r-xl text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-[12.5px]">
                    @foreach ($rooms as $r)
                        @php
                            $badge = match($r['status']) {
                                'Layak' => ['text-emerald-600', 'bg-emerald-500'],
                                'Perhatian' => ['text-amber-600', 'bg-amber-500'],
                                default => ['text-rose-600', 'bg-rose-500'],
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3.5 pl-4 pr-3 font-semibold text-gray-900 tabular-nums">{{ $r['code'] }}</td>
                            <td class="py-3.5 px-3 font-medium text-gray-900">{{ $r['name'] }}</td>
                            <td class="py-3.5 px-3 text-gray-500">{{ $r['building'] }}</td>
                            <td class="py-3.5 px-3"><span class="rounded-full bg-[#F3F4F6] px-2.5 py-1 text-[11px] font-medium text-gray-700">{{ $r['type'] }}</span></td>
                            <td class="py-3.5 px-3 text-gray-700">{{ $r['pj'] }}</td>
                            <td class="py-3.5 px-3 font-semibold text-gray-900 tabular-nums">{{ $r['assets'] }} Unit</td>
                            <td class="py-3.5 px-3">
                                <span class="inline-flex items-center gap-1.5 font-medium {{ $badge[0] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $badge[1] }}"></span>{{ $r['status'] }}
                                </span>
                            </td>
                            <td class="py-3.5 pr-4 text-right">
                                <button type="button" class="rounded-full border border-gray-200 bg-white px-3 py-1 text-[11px] font-medium text-gray-700 hover:bg-gray-50">Cetak QR</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <x-simas.modal id="modalTambahGedung" title="Tambah Gedung Baru" subtitle="Master data gedung sekolah">
        <form action="#" method="POST" class="flex flex-col gap-3.5">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kode Gedung</label>
                    <input type="text" placeholder="GD-D" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Jumlah Lantai</label>
                    <input type="number" min="1" value="2" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Gedung</label>
                <input type="text" placeholder="Gedung D (Bengkel Otomotif)" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Keterangan</label>
                <textarea rows="2" placeholder="Catatan lokasi atau tahun pembangunan..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Gedung</button>
            </div>
        </form>
    </x-simas.modal>

    <x-simas.modal id="modalTambahRuangan" title="Tambah Ruangan Baru" subtitle="Hubungkan ruangan ke gedung dan penanggung jawab">
        <form action="#" method="POST" class="flex flex-col gap-3.5">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Gedung</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option>Gedung A</option>
                        <option>Gedung B</option>
                        <option>Gedung C</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Lantai</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option>Lantai 1</option>
                        <option>Lantai 2</option>
                        <option>Lantai 3</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kode Ruang</label>
                    <input type="text" placeholder="GD-A-103" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Jenis Ruang</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option>Ruang Kelas</option>
                        <option>Laboratorium</option>
                        <option>Bengkel SMK</option>
                        <option>Kantor / TU</option>
                        <option>Gudang</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Ruangan</label>
                <input type="text" placeholder="Lab RPL 2" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Luas (m²)</label>
                    <input type="number" placeholder="72" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kapasitas</label>
                    <input type="number" placeholder="36" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Unit / Jurusan</label>
                    <input type="text" placeholder="RPL" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Penanggung Jawab (PJ)</label>
                <input type="text" placeholder="Nama Guru / Kepala Lab" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Ruangan</button>
            </div>
        </form>
    </x-simas.modal>
</x-simas.app-shell>

