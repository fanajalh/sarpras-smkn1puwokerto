<x-simas.app-shell title="Kerusakan & Perbaikan — SIMAS Sekolah" active-nav="perbaikan">
    @php
        $tickets = [
            ['code' => 'TKT_000075', 'title' => 'AC Ruang Guru Bocor', 'reporter' => 'Dewi Lestari', 'urgency' => 'Darurat', 'tech' => 'Belum Ditugaskan', 'cost' => 'Rp 450.000', 'status' => 'Dilaporkan'],
            ['code' => 'TKT_000073', 'title' => 'Perbaikan Meja Bengkel Las', 'reporter' => 'Hendra Wijaya', 'urgency' => 'Tinggi', 'tech' => 'Teknisi Internal', 'cost' => 'Rp 850.000', 'status' => 'Dalam Perbaikan'],
            ['code' => 'TKT_000076', 'title' => 'Proyektor Epson Lab RPL 1', 'reporter' => 'Budi Santoso', 'urgency' => 'Sedang', 'tech' => 'CV Mitra Servis', 'cost' => 'Rp 650.000', 'status' => 'Selesai'],
            ['code' => 'TKT_000074', 'title' => 'Ganti MCB Panel Lab TKJ', 'reporter' => 'Siti Aminah', 'urgency' => 'Tinggi', 'tech' => 'Teknisi Internal', 'cost' => 'Rp 320.000', 'status' => 'Selesai'],
        ];
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Laporan Kerusakan &amp; Perbaikan</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Alur pengaduan kerusakan, penugasan teknisi, progres servis, dan pencatatan biaya.</p>
        </div>
        <button type="button" class="rounded-full bg-[#F05A28] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-[#DF4819] transition shadow-sm">
            + Lapor Kerusakan
        </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
        <x-simas.kpi-card title="Tiket Darurat" value="3" trend="Urgent" :trend-up="false" subtitle="Butuh penugasan" variant="orange" />
        <x-simas.kpi-card title="Menunggu Verifikasi" value="5" trend="Baru" :trend-up="true" subtitle="Hari ini" />
        <x-simas.kpi-card title="Dalam Perbaikan" value="7" trend="Aktif" :trend-up="true" subtitle="Dikerjakan teknisi" />
        <x-simas.kpi-card title="Total Biaya Bulan Ini" value="Rp 4,2 Jt" trend="12%" :trend-up="true" subtitle="Servis & sparepart" />
    </div>

    <section class="card-soft p-5">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <h2 class="text-[15px] font-semibold text-[#111827]">Antrean Tiket &amp; Penugasan</h2>
            <input type="text" placeholder="Cari kode tiket atau pelapor..." class="rounded-full border border-gray-200 bg-[#F8F9FB] px-4 py-1.5 text-[12px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:border-gray-400 w-60" />
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8F9FB] text-[11.5px] font-medium text-gray-500">
                        <th class="py-3 pl-4 pr-3 rounded-l-xl">Kode Tiket</th>
                        <th class="py-3 px-3">Keluhan / Aset</th>
                        <th class="py-3 px-3">Pelapor</th>
                        <th class="py-3 px-3">Urgensi</th>
                        <th class="py-3 px-3">Teknisi / Vendor</th>
                        <th class="py-3 px-3">Biaya</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 pr-4 rounded-r-xl text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-[12.5px]">
                    @foreach ($tickets as $t)
                        @php
                            $urg = match($t['urgency']) {
                                'Darurat' => 'bg-rose-50 text-rose-700',
                                'Tinggi' => 'bg-amber-50 text-amber-700',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3.5 pl-4 pr-3 font-semibold text-gray-900 tabular-nums">{{ $t['code'] }}</td>
                            <td class="py-3.5 px-3 font-medium text-gray-900">{{ $t['title'] }}</td>
                            <td class="py-3.5 px-3 text-gray-600">{{ $t['reporter'] }}</td>
                            <td class="py-3.5 px-3"><span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $urg }}">{{ $t['urgency'] }}</span></td>
                            <td class="py-3.5 px-3 text-gray-700">{{ $t['tech'] }}</td>
                            <td class="py-3.5 px-3 font-medium text-gray-800 tabular-nums">{{ $t['cost'] }}</td>
                            <td class="py-3.5 px-3 font-medium text-gray-800">{{ $t['status'] }}</td>
                            <td class="py-3.5 pr-4 text-right">
                                <button type="button" class="rounded-full bg-[#1A1A1A] px-3.5 py-1 text-[11px] font-medium text-white hover:bg-black">Kelola</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-simas.app-shell>

