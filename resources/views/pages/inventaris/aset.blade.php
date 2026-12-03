<x-simas.app-shell title="Inventarisasi Aset — SIMAS Sekolah" active-nav="aset">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Inventarisasi Aset</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Pendataan barang per unit, kode QR unik, sumber dana, dan riwayat mutasi ruangan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('aset.cetak-qr', ['room_id' => $roomId]) }}" class="rounded-full border border-gray-200 bg-white px-4 py-2.5 text-[13px] font-medium text-gray-800 hover:bg-gray-50 transition">
                Cetak QR Massal
            </a>
            <button type="button" data-modal-open="modalMutasiAset" class="rounded-full border border-gray-200 bg-white px-4 py-2.5 text-[13px] font-medium text-gray-800 hover:bg-gray-50 transition">
                Mutasi Aset
            </button>
            <button type="button" data-modal-open="modalTambahAset" class="inline-flex items-center gap-1.5 rounded-full bg-[#1A1A1A] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-black transition">
                <x-simas.icon name="plus" />
                <span>Tambah Aset</span>
            </button>
        </div>
    </div>

    <section class="card-soft p-5">
        <!-- Multi Filter Row -->
        <form method="GET" action="{{ route('aset.index') }}" class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div class="flex flex-wrap items-center gap-2">
                <select name="room_id" onchange="this.form.submit()" class="simas-select rounded-full px-4 py-1.5 text-[12px] font-medium">
                    <option value="">Semua Ruangan</option>
                    @foreach ($rooms as $r)
                        <option value="{{ $r->id }}" @selected((string) $roomId === (string) $r->id)>{{ $r->name }}</option>
                    @endforeach
                </select>
                <select name="funding_source" onchange="this.form.submit()" class="simas-select rounded-full px-4 py-1.5 text-[12px] font-medium">
                    <option value="">Semua Sumber Dana</option>
                    <option value="bos" @selected($fundingSource === 'bos')>BOS</option>
                    <option value="apbd" @selected($fundingSource === 'apbd')>APBD</option>
                    <option value="komite" @selected($fundingSource === 'komite')>Komite</option>
                    <option value="hibah" @selected($fundingSource === 'hibah')>Hibah</option>
                    <option value="lainnya" @selected($fundingSource === 'lainnya')>Lainnya</option>
                </select>
                <select name="condition" onchange="this.form.submit()" class="simas-select rounded-full px-4 py-1.5 text-[12px] font-medium">
                    <option value="">Semua Kondisi</option>
                    <option value="baik" @selected($condition === 'baik')>Baik</option>
                    <option value="rusak_ringan" @selected($condition === 'rusak_ringan')>Rusak Ringan</option>
                    <option value="rusak_berat" @selected($condition === 'rusak_berat')>Rusak Berat</option>
                    <option value="hilang" @selected($condition === 'hilang')>Hilang</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode inventaris / nama barang..." class="rounded-full border border-gray-200 bg-[#F8F9FB] px-4 py-1.5 text-[12px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:border-gray-400 w-64" />
                <button type="submit" class="rounded-full border border-gray-200 bg-white px-3.5 py-1.5 text-[12px] font-medium text-gray-700 hover:bg-gray-50">Cari</button>
            </div>
        </form>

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
                    @forelse ($assets as $a)
                        @php
                            $dot = match($a->current_condition) {
                                'baik' => ['text-emerald-600', 'bg-emerald-500'],
                                'rusak_ringan' => ['text-amber-600', 'bg-amber-500'],
                                default => ['text-rose-600', 'bg-rose-500'],
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3.5 pl-4 pr-3 font-semibold text-gray-900 tabular-nums">{{ $a->inventory_code }}</td>
                            <td class="py-3.5 px-3 font-medium text-gray-900">
                                <div>{{ $a->name }}</div>
                                @if (! empty($a->batch_code) && ($batchCounts[$a->batch_code] ?? 0) > 1)
                                    <a href="{{ route('aset.cetak-qr', ['batch' => $a->batch_code]) }}" class="inline-flex items-center gap-1 mt-0.5 text-[10.5px] font-semibold text-[#F05A28] hover:underline">
                                        <span>Set {{ $batchCounts[$a->batch_code] }} Unit • Cetak Semua QR</span>
                                        <x-simas.icon name="arrow-right" class="w-3 h-3" />
                                    </a>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 text-gray-500">{{ $a->category?->name ?? '-' }}</td>
                            <td class="py-3.5 px-3 text-gray-700">{{ $a->room?->name ?? '-' }}</td>
                            <td class="py-3.5 px-3"><span class="rounded-full bg-[#F3F4F6] px-2.5 py-0.5 text-[11px] font-medium text-gray-700">{{ $a->fundingSourceLabel() }}</span></td>
                            <td class="py-3.5 px-3 text-gray-500 tabular-nums">{{ $a->procurement_year }}</td>
                            <td class="py-3.5 px-3 font-medium text-gray-800 tabular-nums">{{ \App\Support\SimasFormat::rupiah($a->acquisition_cost) }}</td>
                            <td class="py-3.5 px-3">
                                <span class="inline-flex items-center gap-1.5 font-medium {{ $dot[0] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $dot[1] }}"></span>{{ $a->conditionLabel() }}
                                </span>
                            </td>
                            <td class="py-3.5 pr-4 text-right">
                                <a href="{{ route('aset.show', $a) }}" class="inline-block rounded-full border border-gray-200 bg-white px-3 py-1 text-[11px] font-medium text-gray-700 hover:bg-gray-50">Detail &amp; QR</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-8 text-center text-gray-400">Belum ada data aset yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($assets->hasPages())
            <div class="mt-4">{{ $assets->links() }}</div>
        @endif
    </section>

    <x-simas.modal id="modalTambahAset" title="Tambah Aset Tetap" subtitle="Pilih lokasi ruangan terlebih dahulu, lalu lengkapi detail barang" max-width="max-w-2xl">
        <form action="{{ route('aset.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3.5">
            @csrf
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">1. Lokasi Ruangan Penempatan</label>
                <select name="room_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                    <option value="">-- Pilih Ruangan Terlebih Dahulu --</option>
                    @foreach ($rooms as $r)
                        <option value="{{ $r->id }}" @selected((string) $roomId === (string) $r->id)>{{ $r->name }} ({{ $r->building?->name ?? '-' }} • Lt. {{ $r->floor }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">2. Nama Barang</label>
                    <input type="text" name="name" placeholder="Kursi Siswa / Proyektor" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Jumlah Unit / Set</label>
                    <input type="number" name="quantity" value="1" min="1" max="200" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                    <p class="text-[10.5px] text-gray-400 mt-0.5">Isi 36 jika 1 set isi 36 unit (QR unik tiap unit).</p>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kode Inventaris (Opsional / Prefix Set)</label>
                    <input type="text" name="inventory_code" placeholder="Kosongkan untuk otomatis" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kategori</label>
                    <select name="category_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kondisi Awal</label>
                    <select name="initial_condition" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        <option value="baik">Baik</option>
                        <option value="rusak_ringan">Rusak Ringan</option>
                        <option value="rusak_berat">Rusak Berat</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Sumber Dana</label>
                    <select name="funding_source" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        <option value="bos">BOS</option>
                        <option value="apbd">APBD</option>
                        <option value="komite">Komite</option>
                        <option value="hibah">Hibah</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Tahun Pengadaan</label>
                    <input type="number" name="procurement_year" value="{{ date('Y') }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Nilai Perolehan (Rp)</label>
                    <input type="number" name="acquisition_cost" placeholder="7250000" value="0" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Merek</label>
                    <input type="text" name="brand" placeholder="Epson" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Nomor Seri</label>
                    <input type="text" name="serial_number" placeholder="SN-982341" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div>
                    <x-simas.photo-uploader name="photo" label="Foto Barang" :max="1" :max-mb="4" :compact="true" />
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Aset</button>
            </div>
        </form>
    </x-simas.modal>

    <x-simas.modal id="modalMutasiAset" title="Mutasi / Pindah Ruangan Aset" subtitle="Jejak perpindahan ruangan akan tercatat di riwayat aset">
        <form action="{{ route('aset.mutasi') }}" method="POST" class="flex flex-col gap-3.5">
            @csrf
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Pilih Aset</label>
                <select name="asset_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                    @foreach ($allAssets as $item)
                        <option value="{{ $item->id }}">{{ $item->inventory_code }} — {{ $item->name }} ({{ $item->room?->name ?? '-' }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Ruangan Tujuan</label>
                    <select name="to_room_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        @foreach ($rooms as $r)
                            <option value="{{ $r->id }}">{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Tanggal Mutasi</label>
                    <input type="date" name="mutation_date" value="{{ date('Y-m-d') }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Penerima di Ruangan Tujuan</label>
                <select name="received_by" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                    <option value="">-- Opsional --</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Alasan Mutasi</label>
                <textarea rows="2" name="reason" placeholder="Dipindah untuk kebutuhan ujian praktik jurusan..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Proses Mutasi</button>
            </div>
        </form>
    </x-simas.modal>
</x-simas.app-shell>
