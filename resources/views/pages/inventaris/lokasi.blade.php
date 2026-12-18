<x-simas.app-shell title="Master Data Lokasi | E-Sarpras" active-nav="lokasi">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Master Data Lokasi</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Kelola hierarki gedung, lantai, ruangan, penanggung jawab, dan QR Code pintu.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <form action="{{ route('lokasi.sinkron-denah') }}" method="POST" data-confirm-title="Muat Ruang Standar Denah" data-confirm="Muat gedung (A–E) dan ruangan standar sesuai denah SMKN 1 Purwokerto ke database? Ruangan yang sudah ada tidak akan ditimpa, status awal Belum Dicek (0 aset), dan tetap bisa diedit/dihapus kapan saja." data-confirm-ok="Ya, Muat Ruang">
                @csrf
                <button type="submit" class="inline-flex items-center gap-1.5 rounded-full border border-gray-200 bg-white px-4 py-2.5 text-[13px] font-medium text-gray-800 hover:bg-gray-50 transition">
                    <x-simas.icon name="map" class="w-4 h-4 text-[#F05A28]" />
                    <span>Muat Ruang Denah</span>
                </button>
            </form>
            <button type="button" data-modal-open="modalKelolaUnit" class="inline-flex items-center gap-1.5 rounded-full border border-gray-200 bg-white px-4 py-2.5 text-[13px] font-medium text-gray-800 hover:bg-gray-50 transition">
                <x-simas.icon name="layers" class="w-4 h-4 text-gray-600" />
                <span>Unit / Jurusan ({{ $departments->count() }})</span>
            </button>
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
        <x-simas.kpi-card
            title="Total Gedung"
            :value="(string) $totalBuildings"
            :trend="$totalBuildings > 0 ? $mappedPercent.'%' : '0%'"
            :trend-up="$totalBuildings > 0 && $mappedBuildings > 0"
            :subtitle="$totalBuildings > 0 ? $mappedBuildings.' dari '.$totalBuildings.' gedung punya ruang' : 'Belum ada gedung'"
            variant="orange"
        />
        <x-simas.kpi-card
            title="Total Ruangan"
            :value="(string) $totalRooms"
            :trend="$totalRooms > 0 ? 'Aktif' : 'Kosong'"
            :trend-up="$totalRooms > 0"
            :subtitle="$totalRooms > 0 ? 'Ruang terdata' : 'Belum ada ruangan'"
        />
        <x-simas.kpi-card
            title="Ruang Layak"
            :value="(string) $layakRooms"
            :trend="($totalRooms > 0 ? round(($layakRooms / $totalRooms) * 100) : 0).'%'"
            :trend-up="$totalRooms > 0 && $layakRooms > 0"
            :subtitle="$totalRooms > 0 ? 'Siap pakai' : 'Belum ada data'"
        />
        <x-simas.kpi-card
            title="Perlu Perhatian"
            :value="(string) $attentionRooms"
            :trend="($totalRooms > 0 ? round(($attentionRooms / $totalRooms) * 100) : 0).'%'"
            :trend-up="false"
            :subtitle="$totalRooms > 0 ? 'Butuh cek/rehab' : 'Belum ada data'"
        />
    </div>

    <!-- Buildings List Card -->
    <section class="card-soft p-5 mb-5">
        <div class="flex items-center justify-between gap-3 mb-3">
            <h2 class="text-[15px] font-semibold text-[#111827]">Daftar Gedung</h2>
            <span class="text-[12px] text-gray-400">{{ $buildings->count() }} gedung aktif</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @forelse ($buildings as $b)
                <div class="rounded-2xl border border-gray-100 bg-[#F8F9FB] p-3.5 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="rounded-full bg-white border border-gray-200 px-2 py-0.5 text-[10.5px] font-semibold text-gray-700 tabular-nums">{{ $b->code }}</span>
                            <span class="text-[11px] text-gray-500">{{ $b->floors_count }} Lt • {{ $b->rooms_count }} Ruang</span>
                        </div>
                        <div class="text-[13.5px] font-semibold text-gray-900 mt-1 truncate">{{ $b->name }}</div>
                    </div>
                    <div class="flex shrink-0 items-center gap-1">
                        <button
                            type="button"
                            data-modal-open="modalEditGedung"
                            data-edit-building="{{ json_encode([
                                'action' => route('lokasi.gedung.update', $b),
                                'code' => $b->code,
                                'name' => $b->name,
                                'floors_count' => $b->floors_count,
                                'description' => $b->description ?? '',
                            ]) }}"
                            class="rounded-full border border-gray-200 bg-white px-2.5 py-1 text-[11px] font-medium text-gray-700 hover:bg-gray-50"
                        >Edit</button>
                        <form action="{{ route('lokasi.gedung.destroy', $b) }}" method="POST" data-confirm-title="Hapus Gedung" data-confirm="Yakin ingin menghapus gedung {{ $b->name }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-full border border-rose-200 bg-rose-50 px-2.5 py-1 text-[11px] font-medium text-rose-700 hover:bg-rose-100">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-[12.5px] text-gray-400">Belum ada gedung terdaftar.</p>
            @endforelse
        </div>
    </section>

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
                                'rusak_berat' => ['text-rose-600', 'bg-rose-500'],
                                default => ['text-gray-500', 'bg-gray-400'],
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
                            <td class="py-3.5 pr-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('aset.index', ['room_id' => $r->id]) }}" class="rounded-full border border-gray-200 bg-white px-2.5 py-1 text-[11px] font-medium text-gray-700 hover:bg-gray-50">Aset</a>
                                    <a href="{{ route('aset.cetak-qr', ['room_id' => $r->id]) }}" class="rounded-full border border-gray-200 bg-white px-2.5 py-1 text-[11px] font-medium text-gray-700 hover:bg-gray-50">QR</a>
                                    <button
                                        type="button"
                                        data-modal-open="modalEditRuangan"
                                        data-edit-room="{{ json_encode([
                                            'action' => route('lokasi.ruangan.update', $r),
                                            'building_id' => $r->building_id,
                                            'floor' => $r->floor,
                                            'code' => $r->code,
                                            'type' => $r->type,
                                            'name' => $r->name,
                                            'area_sqm' => $r->area_sqm,
                                            'capacity' => $r->capacity,
                                            'department_id' => $r->department_id,
                                            'pic_user_id' => $r->pic_user_id,
                                        ]) }}"
                                        class="rounded-full bg-[#1A1A1A] px-2.5 py-1 text-[11px] font-medium text-white hover:bg-black"
                                    >Edit</button>
                                    <form action="{{ route('lokasi.ruangan.destroy', $r) }}" method="POST" data-confirm-title="Hapus Ruangan" data-confirm="Yakin ingin menghapus ruangan {{ $r->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full bg-rose-50 px-2.5 py-1 text-[11px] font-medium text-rose-700 hover:bg-rose-100">Hapus</button>
                                    </form>
                                </div>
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

    <x-simas.modal id="modalKelolaUnit" title="Kelola Unit Kerja &amp; Jurusan" subtitle="Tambahkan atau hapus daftar jurusan/unit kerja tanpa perlu seeder" max-width="max-w-xl">
        <div class="flex flex-col gap-4">
            <form action="{{ route('lokasi.department.store') }}" method="POST" class="rounded-2xl bg-[#F8F9FB] border border-gray-200/80 p-3.5 flex flex-col gap-3">
                @csrf
                <div class="text-[12px] font-semibold text-gray-800">Tambah Unit / Jurusan Baru</div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    <input type="text" name="code" placeholder="Kode (mis. RPL, TU)" class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-[12px] uppercase focus:outline-none focus:border-[#1A1A1A]" required />
                    <input type="text" name="name" placeholder="Nama (mis. Jurusan RPL)" class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-[12px] focus:outline-none focus:border-[#1A1A1A]" required />
                    <select name="type" class="simas-select w-full rounded-xl px-3 py-2 text-[12px]" required>
                        <option value="jurusan">Jurusan</option>
                        <option value="unit_kerja">Unit Kerja</option>
                    </select>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="rounded-full bg-[#1A1A1A] px-4 py-1.5 text-[12px] font-medium text-white hover:bg-black">Simpan Unit</button>
                </div>
            </form>

            <div class="max-h-64 overflow-y-auto divide-y divide-gray-100 border border-gray-100 rounded-2xl">
                @forelse ($departments as $dept)
                    <div class="flex items-center justify-between gap-2 px-3.5 py-2.5 text-[12px]">
                        <div class="min-w-0">
                            <span class="font-semibold text-gray-900 tabular-nums">{{ $dept->code }}</span>
                            <span class="text-gray-600 ml-1.5">{{ $dept->name }}</span>
                            <span class="ml-1.5 rounded-full bg-[#F3F4F6] px-2 py-0.5 text-[10px] font-medium text-gray-600">{{ $dept->type === 'jurusan' ? 'Jurusan' : 'Unit Kerja' }}</span>
                        </div>
                        <form action="{{ route('lokasi.department.destroy', $dept) }}" method="POST" data-confirm-title="Hapus Unit / Jurusan" data-confirm="Yakin ingin menghapus {{ $dept->name }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-full bg-rose-50 px-2.5 py-1 text-[10.5px] font-medium text-rose-600 hover:bg-rose-100">Hapus</button>
                        </form>
                    </div>
                @empty
                    <div class="px-4 py-6 text-center text-[12px] text-gray-400">
                        Belum ada unit kerja / jurusan terdaftar. Tambahkan melalui form di atas.
                    </div>
                @endforelse
            </div>
        </div>
    </x-simas.modal>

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
                    <input type="number" name="floors_count" min="1" max="20" value="2" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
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
        <form id="formTambahRuangan" action="{{ route('lokasi.ruangan.store') }}" method="POST" class="flex flex-col gap-3.5">
            @csrf
            @if ($buildings->isEmpty())
                <div class="rounded-2xl border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-[12px] text-amber-800">
                    Belum ada gedung terdaftar. Tambahkan gedung terlebih dahulu (atau klik <strong>Muat Ruang Denah</strong>) sebelum menambah ruangan.
                </div>
            @endif
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Gedung</label>
                    <select name="building_id" data-floor-source class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        @if ($buildings->isEmpty())
                            <option value="">Belum ada gedung</option>
                        @else
                            @foreach ($buildings as $b)
                                <option value="{{ $b->id }}" data-floors="{{ $b->floors_count }}" @selected((string) ($prefillRoom['building_id'] ?? '') === (string) $b->id)>{{ $b->name }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Lantai</label>
                    <select name="floor" data-floor-target data-preferred-floor="{{ $prefillRoom['floor'] ?? 1 }}" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        <option value="1">Lantai 1</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kode Ruang</label>
                    <input type="text" name="code" value="{{ $prefillRoom['code'] ?? '' }}" placeholder="GD-A-103" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Jenis Ruang</label>
                    @php $prefillType = $prefillRoom['type'] ?? 'kelas'; @endphp
                    <select name="type" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        <option value="kelas" @selected($prefillType === 'kelas')>Ruang Kelas</option>
                        <option value="lab" @selected($prefillType === 'lab')>Laboratorium</option>
                        <option value="bengkel" @selected($prefillType === 'bengkel')>Bengkel SMK</option>
                        <option value="kantor" @selected($prefillType === 'kantor')>Kantor / TU</option>
                        <option value="gudang" @selected($prefillType === 'gudang')>Gudang</option>
                        <option value="lainnya" @selected($prefillType === 'lainnya')>Lainnya</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Ruangan</label>
                <input type="text" name="name" value="{{ $prefillRoom['name'] ?? '' }}" placeholder="Lab RPL 4" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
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
                    <div class="flex items-center justify-between gap-1 mb-1">
                        <label class="block text-[12px] font-medium text-gray-600">Unit / Jurusan</label>
                        <button type="button" data-modal-open="modalKelolaUnit" class="text-[11px] font-semibold text-[#F05A28] hover:underline">+ Kelola</button>
                    </div>
                    <select name="department_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option value="">Umum</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->code }} - {{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Penanggung Jawab (PJ)</label>
                <select name="pic_user_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                    <option value="">Pilih Penanggung Jawab</option>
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

    <x-simas.modal id="modalEditGedung" title="Edit Data Gedung" subtitle="Perbarui informasi gedung sekolah">
        <form id="formEditGedung" method="POST" class="flex flex-col gap-3.5">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kode Gedung</label>
                    <input type="text" name="code" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Jumlah Lantai</label>
                    <input type="number" name="floors_count" min="1" max="20" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Gedung</label>
                <input type="text" name="name" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Keterangan</label>
                <textarea rows="2" name="description" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Perubahan</button>
            </div>
        </form>
    </x-simas.modal>

    <x-simas.modal id="modalEditRuangan" title="Edit Data Ruangan" subtitle="Perbarui lokasi, kapasitas, dan penanggung jawab ruangan">
        <form id="formEditRuangan" method="POST" class="flex flex-col gap-3.5">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Gedung</label>
                    <select name="building_id" data-floor-source class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        @foreach ($buildings as $b)
                            <option value="{{ $b->id }}" data-floors="{{ $b->floors_count }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Lantai</label>
                    <select name="floor" data-floor-target class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        <option value="1">Lantai 1</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kode Ruang</label>
                    <input type="text" name="code" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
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
                <input type="text" name="name" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Luas (m²)</label>
                    <input type="number" step="0.01" name="area_sqm" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kapasitas</label>
                    <input type="number" name="capacity" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div>
                    <div class="flex items-center justify-between gap-1 mb-1">
                        <label class="block text-[12px] font-medium text-gray-600">Unit / Jurusan</label>
                        <button type="button" data-modal-open="modalKelolaUnit" class="text-[11px] font-semibold text-[#F05A28] hover:underline">+ Kelola</button>
                    </div>
                    <select name="department_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option value="">Umum</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->code }} - {{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Penanggung Jawab (PJ)</label>
                <select name="pic_user_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                    <option value="">Pilih Penanggung Jawab</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Perubahan</button>
            </div>
        </form>
    </x-simas.modal>

    <script>
        (function () {
            const syncFloorOptions = (buildingSelect, floorSelect, preferredFloor = null) => {
                if (!buildingSelect || !floorSelect) return;
                const selectedOpt = buildingSelect.options[buildingSelect.selectedIndex];
                const maxFloors = Math.max(1, parseInt(selectedOpt?.dataset.floors || '1', 10));
                const currentVal = parseInt(preferredFloor ?? (floorSelect.value || '1'), 10);

                floorSelect.innerHTML = '';
                for (let i = 1; i <= maxFloors; i++) {
                    floorSelect.add(new Option(`Lantai ${i}`, String(i)));
                }
                const targetFloor = currentVal >= 1 && currentVal <= maxFloors ? currentVal : 1;
                floorSelect.value = String(targetFloor);
            };

            document.querySelectorAll('form').forEach((form) => {
                const buildingSel = form.querySelector('[data-floor-source]');
                const floorSel = form.querySelector('[data-floor-target]');
                if (!buildingSel || !floorSel) return;
                buildingSel.addEventListener('change', () => syncFloorOptions(buildingSel, floorSel));
                syncFloorOptions(buildingSel, floorSel, floorSel.dataset.preferredFloor || null);
            });

            @if (! empty($prefillRoom))
                const openPrefillModal = () => window.simasModal?.open('modalTambahRuangan');
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', openPrefillModal);
                } else {
                    setTimeout(openPrefillModal, 30);
                }
            @endif

            document.querySelectorAll('[data-edit-building]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const data = JSON.parse(btn.dataset.editBuilding || '{}');
                    const form = document.getElementById('formEditGedung');
                    if (!form) return;
                    form.action = data.action || '';
                    form.querySelector('[name="code"]').value = data.code ?? '';
                    form.querySelector('[name="name"]').value = data.name ?? '';
                    form.querySelector('[name="floors_count"]').value = data.floors_count ?? 1;
                    form.querySelector('[name="description"]').value = data.description ?? '';
                });
            });

            document.querySelectorAll('[data-edit-room]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const data = JSON.parse(btn.dataset.editRoom || '{}');
                    const form = document.getElementById('formEditRuangan');
                    if (!form) return;
                    form.action = data.action || '';
                    const buildingSel = form.querySelector('[name="building_id"]');
                    const floorSel = form.querySelector('[name="floor"]');
                    buildingSel.value = data.building_id ?? '';
                    syncFloorOptions(buildingSel, floorSel, data.floor ?? '1');
                    form.querySelector('[name="code"]').value = data.code ?? '';
                    form.querySelector('[name="type"]').value = data.type ?? 'kelas';
                    form.querySelector('[name="name"]').value = data.name ?? '';
                    form.querySelector('[name="area_sqm"]').value = data.area_sqm ?? '';
                    form.querySelector('[name="capacity"]').value = data.capacity ?? '';
                    form.querySelector('[name="department_id"]').value = data.department_id ?? '';
                    form.querySelector('[name="pic_user_id"]').value = data.pic_user_id ?? '';
                });
            });
        })();
    </script>
</x-simas.app-shell>
