<x-simas.app-shell title="Usulan Kebutuhan & Anggaran — SIMAS Sekolah" active-nav="anggaran">
    @php
        $proposals = [
            ['code' => 'USL-2026-01', 'title' => 'Rehabilitasi Atap Gudang Sarpras', 'unit' => 'Sarpras Pusat', 'type' => 'Rehabilitasi', 'priority' => 'P1 - Mendesak', 'amount' => 'Rp 32.000.000', 'status' => 'Disetujui'],
            ['code' => 'USL-2026-02', 'title' => 'Pengadaan 10 Unit PC Lab RPL', 'unit' => 'Jurusan RPL', 'type' => 'Pengadaan Baru', 'priority' => 'P2 - Penting', 'amount' => 'Rp 115.000.000', 'status' => 'Direview'],
            ['code' => 'USL-2026-03', 'title' => 'Penggantian 2 Unit AC Ruang Guru', 'unit' => 'Kurikulum', 'type' => 'Penggantian Aset', 'priority' => 'P1 - Mendesak', 'amount' => 'Rp 14.500.000', 'status' => 'Diajukan'],
        ];
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Perencanaan Kebutuhan &amp; Anggaran</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Usulan pengadaan baru, rehabilitasi ruangan, dan persetujuan anggaran pimpinan.</p>
        </div>
        <button type="button" data-modal-open="modalUsulanAnggaran" class="rounded-full bg-[#1A1A1A] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-black transition">
            + Ajukan Usulan Baru
        </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
        <x-simas.kpi-card title="Total Diajukan (2026)" value="Rp 161,5 Jt" trend="3 Usulan" :trend-up="true" subtitle="Tahun anggaran" variant="orange" />
        <x-simas.kpi-card title="Anggaran Disetujui" value="Rp 32,0 Jt" trend="20%" :trend-up="true" subtitle="Siap realisasi" />
        <x-simas.kpi-card title="Menunggu Review" value="2" trend="Pending" :trend-up="false" subtitle="Waka & Kepsek" />
        <x-simas.kpi-card title="Prioritas P1 (Mendesak)" value="2" trend="Urgent" :trend-up="false" subtitle="Terkait aset rusak" />
    </div>

    <section class="card-soft p-5">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div class="flex flex-wrap items-center gap-2">
                <select class="simas-select rounded-full px-4 py-1.5 text-[12px] font-medium">
                    <option>Semua Status</option>
                    <option>Diajukan</option>
                    <option>Direview</option>
                    <option>Disetujui</option>
                </select>
                <select class="simas-select rounded-full px-4 py-1.5 text-[12px] font-medium">
                    <option>Semua Prioritas</option>
                    <option>P1 - Mendesak</option>
                    <option>P2 - Penting</option>
                    <option>P3 - Penunjang</option>
                </select>
            </div>
            <input type="text" placeholder="Cari usulan atau jurusan..." class="rounded-full border border-gray-200 bg-[#F8F9FB] px-4 py-1.5 text-[12px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:border-gray-400 w-60" />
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
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 pr-4 rounded-r-xl text-right">Aksi</th>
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
                            <td class="py-3.5 px-3">
                                <span class="inline-flex items-center gap-1.5 font-medium {{ $st[0] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $st[1] }}"></span>{{ $p['status'] }}
                                </span>
                            </td>
                            <td class="py-3.5 pr-4 text-right">
                                <button type="button" class="rounded-full bg-[#1A1A1A] px-3.5 py-1 text-[11px] font-medium text-white hover:bg-black">Review</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <x-simas.modal id="modalUsulanAnggaran" title="Ajukan Usulan Kebutuhan &amp; Anggaran" subtitle="Usulan dapat ditautkan ke aset rusak berat sebagai dasar prioritas">
        <form action="#" method="POST" class="flex flex-col gap-3.5">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Jenis Usulan</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option>Pengadaan Barang Baru</option>
                        <option>Rehabilitasi Ruangan</option>
                        <option>Penggantian Aset Rusak</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Skala Prioritas</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option>P1 - Mendesak</option>
                        <option>P2 - Penting</option>
                        <option>P3 - Penunjang</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Judul Kebutuhan / Item</label>
                <input type="text" placeholder="Contoh: Pengadaan 10 Unit PC Lab RPL" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Volume / Qty</label>
                    <input type="number" value="1" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Estimasi Total (Rp)</label>
                    <input type="number" placeholder="15000000" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Sumber Dana</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option>BOS</option>
                        <option>APBD</option>
                        <option>Komite</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Alasan / Justifikasi Kebutuhan</label>
                <textarea rows="2" placeholder="Unit lama sudah rusak berat dan mengganggu praktik siswa..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Kirim Usulan</button>
            </div>
        </form>
    </x-simas.modal>
</x-simas.app-shell>

