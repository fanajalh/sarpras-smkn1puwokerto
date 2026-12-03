<x-simas.app-shell title="Master Data Lokasi — SIMAS Sekolah" active-nav="lokasi">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Master Data Lokasi</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Kelola hierarki gedung, lantai, ruangan, penanggung jawab, dan QR Code pintu.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <button type="button" data-modal-open="modalTambahGedung" class="inline-flex items-center gap-1.5 rounded-full border border-gray-200 bg-white px-4 py-2.5 text-[13px] font-medium text-gray-800 hover:bg-gray-50 transition">
                <x-simas.icon name="plus" />
                <span>Tambah Gedung</span>
            </button>
            <button type="button" data-modal-open="modalTambahRuangan" class="inline-flex items-center gap-1.5 rounded-full bg-[#1A1A1A] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-black transition">
                <x-simas.icon name="plus" />
                <span>Tambah Ruangan</span>
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
        <x-simas.kpi-card title="Total Gedung" :value="(string) $totalBuildings" trend="100%" :trend-up="true" subtitle="Terpetakan" variant="orange" />
        <x-simas.kpi-card title="Total Ruangan" :value="(string) $totalRooms" trend="Aktif" :trend-up="true" subtitle="Ruang terdata" />
        <x-simas.kpi-card title="Ruang Layak" :value="(string) $layakRooms" :trend="($totalRooms > 0 ? round(($layakRooms / $totalRooms) * 100) : 0).'%'" :trend-up="true" subtitle="Siap pakai" />
        <x-simas.kpi-card title="Perlu Perhatian" :value="(string) $attentionRooms" :trend="($totalRooms > 0 ? round(($attentionRooms / $totalRooms) * 100) : 0).'%'" :trend-up="false" subtitle="Butuh cek/rehab" />
    </div>

    <!-- Rooms Table Card -->
    <section class="card-soft p-5">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('lokasi.index', ['search' => $search]) }}" class="rounded-full px-4 py-1.5 text-[12px] font-medium {{ empty($buildingId) ? 'bg-[#1A1A1A] text-white' : 'bg-[#F8F9FB] text-gray-600 hover:bg-gray-100' }}">Semua Gedung</a>
                @foreach ($buildings as $b)
                    <a href="{{ route('lokasi.index', ['building_id' => $b->id, 'search' => $search]) }}" class="rounded-full px-4 py-1.5 text-[12px] font-medium {{ (string) $buildingId === (string) $b->id ? 'bg-[#1A1A1A] text-white' : 'bg-[#F8F9FB] text-gray-600 hover:bg-gray-100' }}">{{ $b->name }}</a>
                @endforeach
            </div>
            <form method="GET" action="{{ route('lokasi.index') }}" class="flex items-center gap-2">
                @if (! empty($buildingId))
                    <input type="hidden" name="building_id" value="{{ $buildingId }}" />
                @endif
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari ruangan atau PJ..." class="rounded-full border border-gray-200 bg-[#F8F9FB] px-4 py-1.5 text-[12px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:border-gray-400 w-56" />
                <button type="submit" class="rounded-full border border-gray-200 bg-white px-3.5 py-1.5 text-[12px] font-medium text-gray-700 hover:bg-gray-50">Cari</button>
            </form>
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
                    @forelse ($rooms as $r)
                        @php
                            $badge = match($r->last_feasibility_status) {
                                'layak' => ['text-emerald-600', 'bg-emerald-500'],
                                'perlu_perhatian' => ['text-amber-600', 'bg-amber-500'],
                                default => ['text-rose-600', 'bg-rose-500'],
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3.5 pl-4 pr-3 font-semibold text-gray-900 tabular-nums">{{ $r->code }}</td>
                            <td class="py-3.5 px-3 font-medium text-gray-900">{{ $r->name }}</td>
                            <td class="py-3.5 px-3 text-gray-500">{{ $r->building?->name ?? '-' }} • Lt. {{ $r->floor }}</td>
                            <td class="py-3.5 px-3"><span class="rounded-full bg-[#F3F4F6] px-2.5 py-1 text-[11px] font-medium text-gray-700">{{ $r->typeLabel() }}</span></td>
                            <td class="py-3.5 px-3 text-gray-700">{{ $r->picUser?->name ?? '-' }}</td>
                            <td class="py-3.5 px-3 font-semibold text-gray-900 tabular-nums">{{ $r->assets_count }} Unit</td>
                            <td class="py-3.5 px-3">
                                <span class="inline-flex items-center gap-1.5 font-medium {{ $badge[0] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $badge[1] }}"></span>{{ $r->feasibilityLabel() }}
                                </span>
                            </td>
                            <td class="py-3.5 pr-4 text-right space-x-1">
                                <a href="{{ route('aset.index', ['room_id' => $r->id]) }}" class="inline-block rounded-full border border-gray-200 bg-white px-3 py-1 text-[11px] font-medium text-gray-700 hover:bg-gray-50">Aset</a>
                                <a href="{{ route('aset.cetak-qr', ['room_id' => $r->id]) }}" class="inline-block rounded-full border border-gray-200 bg-white px-3 py-1 text-[11px] font-medium text-gray-700 hover:bg-gray-50">Cetak QR</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-gray-400">Belum ada ruangan yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($rooms->hasPages())
            <div class="mt-4">{{ $rooms->links() }}</div>
        @endif
    </section>

    <x-simas.modal id="modalTambahGedung" title="Tambah Gedung Baru" subtitle="Master data gedung sekolah">
        <form action="{{ route('lokasi.gedung.store') }}" method="POST" class="flex flex-col gap-3.5">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kode Gedung</label>
                    <input type="text" name="code" placeholder="GD-F" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Jumlah Lantai</label>
                    <input type="number" name="floors_count" min="1" value="2" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Gedung</label>
                <input type="text" name="name" placeholder="Gedung F (Bengkel Otomotif)" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Keterangan</label>
                <textarea rows="2" name="description" placeholder="Catatan lokasi atau tahun pembangunan..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Gedung</button>
            </div>
        </form>
    </x-simas.modal>

    <x-simas.modal id="modalTambahRuangan" title="Tambah Ruangan Baru" subtitle="Hubungkan ruangan ke gedung dan penanggung jawab">
        <form action="{{ route('lokasi.ruangan.store') }}" method="POST" class="flex flex-col gap-3.5">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Gedung</label>
                    <select name="building_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        @foreach ($buildings as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Lantai</label>
                    <select name="floor" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        <option value="1">Lantai 1</option>
                        <option value="2">Lantai 2</option>
                        <option value="3">Lantai 3</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kode Ruang</label>
                    <input type="text" name="code" placeholder="GD-A-103" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Jenis Ruang</label>
                    <select name="type" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        <option value="kelas">Ruang Kelas</option>
                        <option value="lab">Laboratorium</option>
                        <option value="bengkel">Bengkel SMK</option>
                        <option value="kantor">Kantor / TU</option>
                        <option value="gudang">Gudang</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Ruangan</label>
                <input type="text" name="name" placeholder="Lab RPL 4" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Luas (m²)</label>
                    <input type="number" name="area_sqm" placeholder="72" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kapasitas</label>
                    <input type="number" name="capacity" placeholder="36" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Unit / Jurusan</label>
                    <select name="department_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option value="">-- Umum --</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->code }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Penanggung Jawab (PJ)</label>
                <select name="pic_user_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                    <option value="">-- Pilih Penanggung Jawab --</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Ruangan</button>
            </div>
        </form>
    </x-simas.modal>
</x-simas.app-shell>
