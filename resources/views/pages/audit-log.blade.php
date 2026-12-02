<x-simas.app-shell title="Audit Log Aktivitas — SIMAS Sekolah" active-nav="pengaturan">
    @php
        $logs = [
            ['time' => '02 Des 2026, 09:15', 'user' => 'Arfan Pratama (Waka Sarpras)', 'module' => 'Inventaris Aset', 'action' => 'Mutasi Aset AST-RPL-0042 dari Gudang ke Lab RPL 1', 'ip' => '192.168.1.14'],
            ['time' => '02 Des 2026, 08:42', 'user' => 'Rina Kusuma (Operator)', 'module' => 'Tiket Perbaikan', 'action' => 'Verifikasi tiket TKT_000075 (AC Ruang Guru Bocor)', 'ip' => '192.168.1.22'],
            ['time' => '01 Des 2026, 14:10', 'user' => 'Drs. Hanif Saeful (Kepsek)', 'module' => 'Usulan Anggaran', 'action' => 'Menyetujui usulan USL-2026-01 (Rp 32.000.000)', 'ip' => '192.168.1.5'],
            ['time' => '01 Des 2026, 10:05', 'user' => 'Hendra (Teknisi)', 'module' => 'Pemeliharaan', 'action' => 'Menyelesaikan perbaikan TKT_000076 & unggah biaya', 'ip' => '192.168.1.31'],
        ];
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <a href="{{ route('pengaturan.index') }}" class="text-[12px] font-medium text-gray-500 hover:text-gray-900">← Kembali ke Pengaturan</a>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight mt-1">Audit Log Aktivitas</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Rekam jejak seluruh perubahan data aset, tiket, dan persetujuan anggaran.</p>
        </div>
    </div>

    <section class="card-soft p-5">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div class="flex flex-wrap items-center gap-2">
                <select class="simas-select rounded-full px-4 py-1.5 text-[12px] font-medium">
                    <option>Semua Modul</option>
                    <option>Inventaris Aset</option>
                    <option>Monitoring Kondisi</option>
                    <option>Tiket Perbaikan</option>
                    <option>Usulan Anggaran</option>
                </select>
                <input type="date" class="rounded-full border border-gray-200 bg-[#F8F9FB] px-3.5 py-1.5 text-[12px] text-gray-700 focus:outline-none" />
            </div>
            <input type="text" placeholder="Cari nama user atau aktivitas..." class="rounded-full border border-gray-200 bg-[#F8F9FB] px-4 py-1.5 text-[12px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:border-gray-400 w-64" />
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8F9FB] text-[11.5px] font-medium text-gray-500">
                        <th class="py-3 pl-4 pr-3 rounded-l-xl">Waktu</th>
                        <th class="py-3 px-3">Pengguna</th>
                        <th class="py-3 px-3">Modul</th>
                        <th class="py-3 px-3">Aktivitas</th>
                        <th class="py-3 pr-4 rounded-r-xl text-right">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-[12.5px]">
                    @foreach ($logs as $l)
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3.5 pl-4 pr-3 text-gray-500 tabular-nums whitespace-nowrap">{{ $l['time'] }}</td>
                            <td class="py-3.5 px-3 font-semibold text-gray-900">{{ $l['user'] }}</td>
                            <td class="py-3.5 px-3"><span class="rounded-full bg-[#F3F4F6] px-2.5 py-0.5 text-[11px] font-medium text-gray-700">{{ $l['module'] }}</span></td>
                            <td class="py-3.5 px-3 text-gray-700">{{ $l['action'] }}</td>
                            <td class="py-3.5 pr-4 text-right text-gray-400 tabular-nums">{{ $l['ip'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-simas.app-shell>

