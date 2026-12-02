<x-simas.app-shell title="Dashboard Teknisi — SIMAS Sekolah" active-nav="perbaikan" user-name="Hendra Teknisi" user-email="teknisi@smk.sch.id">
    @php
        $tasks = [
            ['code' => 'TKT_000075', 'item' => 'AC Ruang Guru Bocor', 'location' => 'Ruang Guru • Gd. A', 'urgency' => 'Darurat', 'deadline' => '03 Des 2026', 'status' => 'Menunggu'],
            ['code' => 'TKT_000073', 'item' => 'Perbaikan Meja Bengkel Las', 'location' => 'Bengkel Las • Gd. B', 'urgency' => 'Tinggi', 'deadline' => '05 Des 2026', 'status' => 'Dalam Perbaikan'],
            ['code' => 'TKT_000071', 'item' => 'Stop Kontak Lab RPL 1 Mati', 'location' => 'Lab RPL 1 • Gd. A', 'urgency' => 'Sedang', 'deadline' => '06 Des 2026', 'status' => 'Dalam Perbaikan'],
            ['code' => 'TKT_000068', 'item' => 'Ganti Engsel Pintu Kelas XII', 'location' => 'XII RPL 2 • Gd. C', 'urgency' => 'Rendah', 'deadline' => '30 Nov 2026', 'status' => 'Selesai'],
        ];
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Workspace Teknisi</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Daftar tugas perbaikan yang ditugaskan kepada Anda beserta target waktu dan rincian biaya.</p>
        </div>
        <select class="simas-select rounded-full px-4 py-2 text-[12.5px] font-medium">
            <option>Semua Status Tugas</option>
            <option>Menunggu</option>
            <option>Dalam Perbaikan</option>
            <option>Selesai</option>
        </select>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
        <x-simas.kpi-card title="Tugas Baru / Darurat" value="1" trend="Prioritas" :trend-up="false" subtitle="Segera dikerjakan" variant="orange" />
        <x-simas.kpi-card title="Sedang Dikerjakan" value="2" trend="Aktif" :trend-up="true" subtitle="Minggu ini" />
        <x-simas.kpi-card title="Selesai Bulan Ini" value="14" trend="100%" :trend-up="true" subtitle="Tepat waktu" />
    </div>

    <section class="card-soft p-5">
        <h2 class="text-[15px] font-semibold text-[#111827] mb-4">Antrean Tugas Saya</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8F9FB] text-[11.5px] font-medium text-gray-500">
                        <th class="py-3 pl-4 pr-3 rounded-l-xl">Kode Tiket</th>
                        <th class="py-3 px-3">Masalah / Aset</th>
                        <th class="py-3 px-3">Lokasi</th>
                        <th class="py-3 px-3">Urgensi</th>
                        <th class="py-3 px-3">Target Selesai</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 pr-4 rounded-r-xl text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-[12.5px]">
                    @foreach ($tasks as $t)
                        @php
                            $urg = match($t['urgency']) {
                                'Darurat' => 'bg-rose-50 text-rose-700',
                                'Tinggi' => 'bg-amber-50 text-amber-700',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3.5 pl-4 pr-3 font-semibold text-gray-900 tabular-nums">{{ $t['code'] }}</td>
                            <td class="py-3.5 px-3 font-medium text-gray-900">{{ $t['item'] }}</td>
                            <td class="py-3.5 px-3 text-gray-600">{{ $t['location'] }}</td>
                            <td class="py-3.5 px-3"><span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $urg }}">{{ $t['urgency'] }}</span></td>
                            <td class="py-3.5 px-3 text-gray-600 tabular-nums">{{ $t['deadline'] }}</td>
                            <td class="py-3.5 px-3 font-medium text-gray-800">{{ $t['status'] }}</td>
                            <td class="py-3.5 pr-4 text-right">
                                <button type="button" data-modal-open="modalUpdateTeknisi" class="rounded-full bg-[#1A1A1A] px-3.5 py-1.5 text-[11px] font-medium text-white hover:bg-black">
                                    Update Progres
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <x-simas.modal id="modalUpdateTeknisi" title="Update Progres &amp; Biaya Perbaikan" subtitle="Unggah foto hasil servis dan rincian biaya sparepart/jasa">
        <form action="#" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3.5">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Status Pengerjaan</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option>Dalam Perbaikan</option>
                        <option>Menunggu Sparepart</option>
                        <option>Selesai Diperbaiki</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kondisi Akhir Aset</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option>Baik (Normal)</option>
                        <option>Rusak Ringan</option>
                        <option>Rusak Berat (Perlu Ganti)</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Komponen / Jasa</label>
                    <input type="text" placeholder="Contoh: Pipa drainase + Freon" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Total Biaya (Rp)</label>
                    <input type="number" placeholder="450000" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Catatan Tindakan</label>
                <textarea rows="2" placeholder="Jelaskan perbaikan yang sudah dilakukan..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]"></textarea>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Foto Sesudah Perbaikan</label>
                <input type="file" accept="image/*" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3 py-1.5 text-[12px] text-gray-600" />
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Update</button>
            </div>
        </form>
    </x-simas.modal>
</x-simas.app-shell>

