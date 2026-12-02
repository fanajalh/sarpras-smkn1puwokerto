<x-simas.app-shell title="Inventarisasi Aset — SIMAS Sekolah" active-nav="aset">
    @php
        $assets = [
            ['code' => 'AST-RPL-0042', 'name' => 'Proyektor Epson EB-X500', 'cat' => 'Elektronik', 'room' => 'Lab RPL 1', 'fund' => 'BOS', 'year' => '2025', 'price' => 'Rp 7.250.000', 'cond' => 'Baik'],
            ['code' => 'AST-RPL-0043', 'name' => 'PC Workstation Core i7', 'cat' => 'Komputer', 'room' => 'Lab RPL 1', 'fund' => 'APBD', 'year' => '2024', 'price' => 'Rp 14.500.000', 'cond' => 'Baik'],
            ['code' => 'AST-BKL-0118', 'name' => 'Mesin Las Inverter 900W', 'cat' => 'Alat Praktik', 'room' => 'Bengkel Pengelasan', 'fund' => 'BOS', 'year' => '2023', 'price' => 'Rp 3.800.000', 'cond' => 'Rusak Ringan'],
            ['code' => 'AST-TKJ-0089', 'name' => 'Mikrotik CCR1009-7G', 'cat' => 'Jaringan', 'room' => 'Lab TKJ 2', 'fund' => 'Komite', 'year' => '2024', 'price' => 'Rp 6.900.000', 'cond' => 'Baik'],
            ['code' => 'AST-GDG-0210', 'name' => 'AC Split 2 PK Daikin', 'cat' => 'Pendingin', 'room' => 'Ruang Guru', 'fund' => 'Hibah', 'year' => '2021', 'price' => 'Rp 8.100.000', 'cond' => 'Rusak Berat'],
        ];
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Inventarisasi Aset</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Pendataan barang per unit, kode QR unik, sumber dana, dan riwayat mutasi ruangan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('aset.cetak-qr') }}" class="rounded-full border border-gray-200 bg-white px-4 py-2.5 text-[13px] font-medium text-gray-800 hover:bg-gray-50 transition">
                Cetak QR Massal
            </a>
            <button type="button" data-modal-open="modalMutasiAset" class="rounded-full border border-gray-200 bg-white px-4 py-2.5 text-[13px] font-medium text-gray-800 hover:bg-gray-50 transition">
                Mutasi Aset
            </button>
            <button type="button" data-modal-open="modalTambahAset" class="rounded-full bg-[#1A1A1A] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-black transition">
                + Tambah Aset
            </button>
        </div>
    </div>

    <section class="card-soft p-5">
        <!-- Multi Filter Row -->
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div class="flex flex-wrap items-center gap-2">
                <select class="simas-select rounded-full px-4 py-1.5 text-[12px] font-medium">
                    <option>Semua Ruangan</option>
                    <option>Lab RPL 1</option>
                    <option>Lab TKJ 2</option>
                    <option>Bengkel Pengelasan</option>
                </select>
                <select class="simas-select rounded-full px-4 py-1.5 text-[12px] font-medium">
                    <option>Semua Sumber Dana</option>
                    <option>BOS</option>
                    <option>APBD</option>
                    <option>Komite</option>
                    <option>Hibah</option>
                </select>
                <select class="simas-select rounded-full px-4 py-1.5 text-[12px] font-medium">
                    <option>Semua Kondisi</option>
                    <option>Baik</option>
                    <option>Rusak Ringan</option>
                    <option>Rusak Berat</option>
                </select>
            </div>

            <input type="text" placeholder="Cari kode inventaris / nama barang..." class="rounded-full border border-gray-200 bg-[#F8F9FB] px-4 py-1.5 text-[12px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:border-gray-400 w-64" />
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8F9FB] text-[11.5px] font-medium text-gray-500">
                        <th class="py-3 pl-4 pr-3 rounded-l-xl">Kode Aset</th>
                        <th class="py-3 px-3">Nama Barang</th>
                        <th class="py-3 px-3">Kategori</th>
                        <th class="py-3 px-3">Lokasi</th>
                        <th class="py-3 px-3">Sumber Dana</th>
                        <th class="py-3 px-3">Tahun</th>
                        <th class="py-3 px-3">Nilai Perolehan</th>
                        <th class="py-3 px-3">Kondisi</th>
                        <th class="py-3 pr-4 rounded-r-xl text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-[12.5px]">
                    @foreach ($assets as $a)
                        @php
                            $dot = match($a['cond']) {
                                'Baik' => ['text-emerald-600', 'bg-emerald-500'],
                                'Rusak Ringan' => ['text-amber-600', 'bg-amber-500'],
                                default => ['text-rose-600', 'bg-rose-500'],
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3.5 pl-4 pr-3 font-semibold text-gray-900 tabular-nums">{{ $a['code'] }}</td>
                            <td class="py-3.5 px-3 font-medium text-gray-900">{{ $a['name'] }}</td>
                            <td class="py-3.5 px-3 text-gray-500">{{ $a['cat'] }}</td>
                            <td class="py-3.5 px-3 text-gray-700">{{ $a['room'] }}</td>
                            <td class="py-3.5 px-3"><span class="rounded-full bg-[#F3F4F6] px-2.5 py-0.5 text-[11px] font-medium text-gray-700">{{ $a['fund'] }}</span></td>
                            <td class="py-3.5 px-3 text-gray-500 tabular-nums">{{ $a['year'] }}</td>
                            <td class="py-3.5 px-3 font-medium text-gray-800 tabular-nums">{{ $a['price'] }}</td>
                            <td class="py-3.5 px-3">
                                <span class="inline-flex items-center gap-1.5 font-medium {{ $dot[0] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $dot[1] }}"></span>{{ $a['cond'] }}
                                </span>
                            </td>
                            <td class="py-3.5 pr-4 text-right">
                                <a href="{{ route('aset.detail') }}" class="inline-block rounded-full border border-gray-200 bg-white px-3 py-1 text-[11px] font-medium text-gray-700 hover:bg-gray-50">Detail &amp; QR</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <x-simas.modal id="modalTambahAset" title="Tambah Aset Tetap" subtitle="Kode QR inventaris akan dibuat otomatis setelah disimpan" max-width="max-w-2xl">
        <form action="#" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3.5">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kode Inventaris</label>
                    <input type="text" placeholder="AST-RPL-0044 (Auto)" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Barang</label>
                    <input type="text" placeholder="Proyektor Epson EB-X500" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kategori</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option>Elektronik</option>
                        <option>Komputer &amp; IT</option>
                        <option>Alat Praktik</option>
                        <option>Mebeler</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Lokasi Ruangan</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option>Lab RPL 1</option>
                        <option>Lab TKJ 2</option>
                        <option>Bengkel Pengelasan</option>
                        <option>Ruang Guru</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kondisi Awal</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option>Baik</option>
                        <option>Rusak Ringan</option>
                        <option>Rusak Berat</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Sumber Dana</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option>BOS</option>
                        <option>APBD</option>
                        <option>Komite</option>
                        <option>Hibah</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Tahun Pengadaan</label>
                    <input type="number" value="2026" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Nilai Perolehan (Rp)</label>
                    <input type="number" placeholder="7250000" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Merek / Nomor Seri</label>
                    <input type="text" placeholder="Epson / SN-982341" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Foto Barang</label>
                    <input type="file" accept="image/*" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3 py-1.5 text-[12px] text-gray-600" />
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Aset</button>
            </div>
        </form>
    </x-simas.modal>

    <x-simas.modal id="modalMutasiAset" title="Mutasi / Pindah Ruangan Aset" subtitle="Jejak perpindahan ruangan akan tercatat di riwayat aset">
        <form action="#" method="POST" class="flex flex-col gap-3.5">
            @csrf
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Pilih Aset</label>
                <select class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                    <option>AST-RPL-0042 — Proyektor Epson (Lab RPL 1)</option>
                    <option>AST-TKJ-0089 — Mikrotik CCR1009 (Lab TKJ 2)</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Ruangan Tujuan</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option>Lab TKJ 2</option>
                        <option>Lab RPL 1</option>
                        <option>Ruang Guru</option>
                        <option>Gudang Sarpras</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Tanggal Mutasi</label>
                    <input type="date" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Alasan Mutasi &amp; Penerima</label>
                <textarea rows="2" placeholder="Dipindah untuk kebutuhan ujian praktik jurusan..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Proses Mutasi</button>
            </div>
        </form>
    </x-simas.modal>
</x-simas.app-shell>

