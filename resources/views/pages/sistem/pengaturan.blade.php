<x-simas.app-shell title="Pengaturan Sistem | E-Sarpras" active-nav="pengaturan">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Pengaturan Sistem &amp; Hak Akses</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Kelola pengguna, 4 role sistem, profil kop surat sekolah, dan audit log aktivitas.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('audit-log') }}" class="rounded-full border border-gray-200 bg-white px-4 py-2.5 text-[13px] font-medium text-gray-800 hover:bg-gray-50 transition">
                Lihat Audit Log
            </a>
            <button type="button" data-modal-open="modalTambahUser" class="inline-flex items-center gap-1.5 rounded-full bg-[#1A1A1A] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-black transition">
                <x-simas.icon name="plus" />
                <span>Tambah Pengguna</span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 mb-4">
        <!-- Profil Sekolah Form -->
        <section class="lg:col-span-5 card-soft p-5">
            <h2 class="text-[15px] font-semibold text-[#111827] mb-3.5">Profil Sekolah &amp; Kop Laporan</h2>
            <form action="{{ route('pengaturan.update') }}" method="POST" class="flex flex-col gap-3">
                @csrf
                <div>
                    <label class="block text-[11.5px] font-medium text-gray-500 mb-1">Nama Sekolah</label>
                    <input type="text" name="school_name" value="{{ old('school_name', $settings['school_name']) }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] text-gray-800 focus:outline-none focus:border-gray-900" required />
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11.5px] font-medium text-gray-500 mb-1">NPSN</label>
                        <input type="text" name="school_npsn" value="{{ old('school_npsn', $settings['school_npsn']) }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] text-gray-800 focus:outline-none focus:border-gray-900" required />
                    </div>
                    <div>
                        <label class="block text-[11.5px] font-medium text-gray-500 mb-1">Prefix Kode Aset</label>
                        <input type="text" name="asset_code_prefix" value="{{ old('asset_code_prefix', $settings['asset_code_prefix']) }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] text-gray-800 focus:outline-none focus:border-gray-900" required />
                    </div>
                </div>
                <div>
                    <label class="block text-[11.5px] font-medium text-gray-500 mb-1">Plafon Anggaran Pemeliharaan (Rp)</label>
                    <input type="text" data-rupiah-input name="maintenance_budget_total" value="{{ old('maintenance_budget_total', (int) round((float) $settings['maintenance_budget_total'])) }}" placeholder="0" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] text-gray-800 focus:outline-none focus:border-gray-900" />
                    <p class="text-[11px] text-gray-400 mt-1">Isi 0 jika plafon anggaran pemeliharaan tahun berjalan belum ditetapkan.</p>
                </div>
                <div>
                    <label class="block text-[11.5px] font-medium text-gray-500 mb-1">Periode Pemeriksaan Aktif</label>
                    <div class="flex items-center gap-2">
                        <div class="flex-1 min-w-0">
                            <select name="active_period_id" class="simas-select h-10 w-full rounded-xl px-3.5 text-[12.5px] font-medium">
                                @foreach ($periods as $period)
                                    <option value="{{ $period->id }}" @selected($period->status === 'aktif')>{{ $period->name }} ({{ ucfirst($period->status) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="button" data-modal-open="modalTambahPeriode" class="inline-flex h-10 shrink-0 items-center gap-1.5 rounded-xl bg-[#F05A28] px-4 text-[12.5px] font-semibold text-white hover:bg-[#DF4819] transition whitespace-nowrap">
                            <x-simas.icon name="plus" class="w-3.5 h-3.5" />
                            <span>Periode Baru</span>
                        </button>
                    </div>
                </div>
                <div class="pt-3 flex justify-end">
                    <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black transition">
                        Simpan Konfigurasi
                    </button>
                </div>
            </form>
        </section>

        <!-- Users & Role Table -->
        <section class="lg:col-span-7 card-soft p-5">
            <div class="flex items-center justify-between mb-3.5">
                <h2 class="text-[15px] font-semibold text-[#111827]">Daftar Pengguna &amp; Role (4 Role)</h2>
                <form method="GET" action="{{ route('pengaturan.index') }}">
                    <select name="role" onchange="this.form.submit()" class="simas-select rounded-full px-3.5 py-1.5 text-[12px] font-medium">
                        <option value="">Semua Role</option>
                        <option value="waka_sarpras" @selected($roleFilter === 'waka_sarpras')>Waka Sarpras</option>
                        <option value="operator_sarpras" @selected($roleFilter === 'operator_sarpras')>Operator Sarpras</option>
                        <option value="teknisi" @selected($roleFilter === 'teknisi')>Teknisi</option>
                        <option value="kepala_sekolah" @selected($roleFilter === 'kepala_sekolah')>Kepala Sekolah</option>
                    </select>
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8F9FB] text-[11.5px] font-medium text-gray-500">
                            <th class="py-2.5 pl-3 pr-2 rounded-l-xl">Nama</th>
                            <th class="py-2.5 px-3">Role</th>
                            <th class="py-2.5 px-3">Status</th>
                            <th class="py-2.5 pr-3 rounded-r-xl text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-[12.5px]">
                        @foreach ($users as $u)
                            @php $roleKey = $u->getRoleNames()->first() ?? 'operator_sarpras'; @endphp
                            <tr class="hover:bg-gray-50/70 transition">
                                <td class="py-3 pl-3 pr-2">
                                    <div class="font-semibold text-gray-900">{{ $u->name }}</div>
                                    <div class="text-[11px] text-gray-400">{{ $u->email }}</div>
                                </td>
                                <td class="py-3 px-3"><span class="rounded-full bg-[#F3F4F6] px-2.5 py-1 text-[11px] font-medium text-gray-800">{{ $u->primaryRoleLabel() }}</span></td>
                                <td class="py-3 px-3">
                                    <span class="inline-flex items-center gap-1.5 font-medium {{ $u->is_active ? 'text-emerald-600' : 'text-gray-400' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $u->is_active ? 'bg-emerald-500' : 'bg-gray-400' }}"></span>{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-3 pr-3 text-right whitespace-nowrap space-x-1">
                                    <button
                                        type="button"
                                        data-modal-open="modalEditUser"
                                        data-update-url="{{ route('pengaturan.users.update', $u) }}"
                                        data-user-name="{{ $u->name }}"
                                        data-user-email="{{ $u->email }}"
                                        data-user-role="{{ $roleKey }}"
                                        data-user-active="{{ $u->is_active ? '1' : '0' }}"
                                        class="edit-user-btn rounded-full bg-[#1A1A1A] px-3 py-1 text-[11px] font-medium text-white hover:bg-black"
                                    >
                                        Edit
                                    </button>
                                    @if ($u->id !== auth()->id())
                                        <button
                                            type="button"
                                            data-modal-open="modalHapusUser"
                                            data-delete-url="{{ route('pengaturan.users.destroy', $u) }}"
                                            data-user-label="{{ $u->name }} ({{ $u->email }})"
                                            class="delete-user-btn rounded-full bg-rose-50 px-3 py-1 text-[11px] font-medium text-rose-600 hover:bg-rose-100"
                                        >
                                            Hapus
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Master Data Referensi: Unit Kerja/Jurusan & Kategori Aset -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 mb-4">
        <section class="lg:col-span-6 card-soft p-5">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3.5">
                <div>
                    <h2 class="text-[15px] font-semibold text-[#111827]">Master Unit Kerja &amp; Jurusan</h2>
                    <p class="text-[11.5px] text-gray-400 mt-0.5">Dipakai pada ruangan, profil akun, dan unit pengusul anggaran.</p>
                </div>
                <button type="button" data-modal-open="modalTambahDepartment" class="inline-flex items-center gap-1 rounded-full bg-[#1A1A1A] px-3.5 py-1.5 text-[11.5px] font-medium text-white hover:bg-black transition">
                    <x-simas.icon name="plus" class="w-3.5 h-3.5" />
                    <span>Tambah Unit</span>
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8F9FB] text-[11px] font-medium text-gray-500">
                            <th class="py-2.5 pl-3 pr-2 rounded-l-xl">Kode</th>
                            <th class="py-2.5 px-2">Nama Unit / Jurusan</th>
                            <th class="py-2.5 px-2">Tipe</th>
                            <th class="py-2.5 pr-3 rounded-r-xl text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-[12px]">
                        @forelse ($departments as $dept)
                            <tr class="hover:bg-gray-50/70 transition">
                                <td class="py-2.5 pl-3 pr-2 font-semibold text-gray-900 tabular-nums">{{ $dept->code }}</td>
                                <td class="py-2.5 px-2 font-medium text-gray-800">{{ $dept->name }}</td>
                                <td class="py-2.5 px-2">
                                    <span class="rounded-full bg-[#F3F4F6] px-2 py-0.5 text-[10.5px] font-medium text-gray-700">
                                        {{ $dept->type === 'jurusan' ? 'Jurusan' : 'Unit Kerja' }}
                                    </span>
                                </td>
                                <td class="py-2.5 pr-3 text-right whitespace-nowrap space-x-1">
                                    <button
                                        type="button"
                                        data-modal-open="modalEditDepartment"
                                        data-dept-edit="{{ json_encode([
                                            'action' => route('lokasi.department.update', $dept),
                                            'code' => $dept->code,
                                            'name' => $dept->name,
                                            'type' => $dept->type,
                                        ]) }}"
                                        class="rounded-full border border-gray-200 bg-white px-2.5 py-1 text-[10.5px] font-medium text-gray-700 hover:bg-gray-50"
                                    >Edit</button>
                                    <form action="{{ route('lokasi.department.destroy', $dept) }}" method="POST" class="inline" data-confirm-title="Hapus Unit / Jurusan" data-confirm="Yakin ingin menghapus {{ $dept->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full bg-rose-50 px-2.5 py-1 text-[10.5px] font-medium text-rose-600 hover:bg-rose-100">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-gray-400">Belum ada unit kerja / jurusan. Klik <strong>Tambah Unit</strong> untuk menambahkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="lg:col-span-6 card-soft p-5">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3.5">
                <div>
                    <h2 class="text-[15px] font-semibold text-[#111827]">Master Kategori Aset</h2>
                    <p class="text-[11.5px] text-gray-400 mt-0.5">Kelompok barang untuk inventarisasi aset &amp; pelaporan KIB.</p>
                </div>
                <button type="button" data-modal-open="modalTambahKategoriPengaturan" class="inline-flex items-center gap-1 rounded-full bg-[#1A1A1A] px-3.5 py-1.5 text-[11.5px] font-medium text-white hover:bg-black transition">
                    <x-simas.icon name="plus" class="w-3.5 h-3.5" />
                    <span>Tambah Kategori</span>
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8F9FB] text-[11px] font-medium text-gray-500">
                            <th class="py-2.5 pl-3 pr-2 rounded-l-xl">Kode</th>
                            <th class="py-2.5 px-2">Nama Kategori</th>
                            <th class="py-2.5 px-2">KIB / Aset</th>
                            <th class="py-2.5 pr-3 rounded-r-xl text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-[12px]">
                        @forelse ($categories as $cat)
                            <tr class="hover:bg-gray-50/70 transition">
                                <td class="py-2.5 pl-3 pr-2 font-semibold text-gray-900 tabular-nums">{{ $cat->code }}</td>
                                <td class="py-2.5 px-2 font-medium text-gray-800">{{ $cat->name }}</td>
                                <td class="py-2.5 px-2 text-gray-500 tabular-nums">
                                    {{ str_replace('_', ' ', $cat->kib_type ?? 'KIB B') }} • {{ $cat->assets_count }} unit
                                </td>
                                <td class="py-2.5 pr-3 text-right whitespace-nowrap space-x-1">
                                    <button
                                        type="button"
                                        data-modal-open="modalEditKategoriPengaturan"
                                        data-cat-edit="{{ json_encode([
                                            'action' => route('aset.kategori.update', $cat),
                                            'code' => $cat->code,
                                            'name' => $cat->name,
                                            'kib_type' => $cat->kib_type ?? 'KIB_B',
                                        ]) }}"
                                        class="rounded-full border border-gray-200 bg-white px-2.5 py-1 text-[10.5px] font-medium text-gray-700 hover:bg-gray-50"
                                    >Edit</button>
                                    <form action="{{ route('aset.kategori.destroy', $cat) }}" method="POST" class="inline" data-confirm-title="Hapus Kategori Aset" data-confirm="Yakin ingin menghapus kategori {{ $cat->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full bg-rose-50 px-2.5 py-1 text-[10.5px] font-medium text-rose-600 hover:bg-rose-100">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-gray-400">Belum ada kategori aset. Klik <strong>Tambah Kategori</strong> untuk menambahkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <x-simas.modal id="modalTambahDepartment" title="Tambah Unit Kerja / Jurusan" subtitle="Digunakan pada ruangan, profil pengguna, dan pengajuan anggaran">
        <form action="{{ route('lokasi.department.store') }}" method="POST" class="flex flex-col gap-3.5">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kode</label>
                    <input type="text" name="code" placeholder="RPL / TU / SARPRAS" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] uppercase focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Tipe</label>
                    <select name="type" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        <option value="jurusan">Jurusan / Kompetensi</option>
                        <option value="unit_kerja">Unit Kerja</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Unit Kerja / Jurusan</label>
                <input type="text" name="name" placeholder="Contoh: Jurusan RPL / Tata Usaha" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Unit</button>
            </div>
        </form>
    </x-simas.modal>

    <x-simas.modal id="modalEditDepartment" title="Edit Unit Kerja / Jurusan" subtitle="Perbarui kode, nama, atau tipe unit">
        <form id="formEditDepartment" action="#" method="POST" class="flex flex-col gap-3.5">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kode</label>
                    <input type="text" name="code" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] uppercase focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Tipe</label>
                    <select name="type" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        <option value="jurusan">Jurusan / Kompetensi</option>
                        <option value="unit_kerja">Unit Kerja</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Unit Kerja / Jurusan</label>
                <input type="text" name="name" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Perubahan</button>
            </div>
        </form>
    </x-simas.modal>

    <x-simas.modal id="modalTambahKategoriPengaturan" title="Tambah Kategori Aset" subtitle="Kategori baru langsung tersedia di form tambah &amp; edit aset">
        <form action="{{ route('aset.kategori.store') }}" method="POST" class="flex flex-col gap-3.5">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kode Kategori</label>
                    <input type="text" name="code" placeholder="KOMP / MEB / ELEK" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] uppercase focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Golongan KIB</label>
                    <select name="kib_type" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option value="KIB_B" selected>KIB B (Peralatan &amp; Mesin)</option>
                        <option value="KIB_A">KIB A (Tanah)</option>
                        <option value="KIB_C">KIB C (Gedung &amp; Bangunan)</option>
                        <option value="KIB_E">KIB E (Aset Tetap Lainnya)</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Kategori</label>
                <input type="text" name="name" placeholder="Contoh: Komputer &amp; IT / Mebeler" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Kategori</button>
            </div>
        </form>
    </x-simas.modal>

    <x-simas.modal id="modalEditKategoriPengaturan" title="Edit Kategori Aset" subtitle="Perbarui kode, nama, atau golongan KIB kategori">
        <form id="formEditKategoriPengaturan" action="#" method="POST" class="flex flex-col gap-3.5">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kode Kategori</label>
                    <input type="text" name="code" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] uppercase focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Golongan KIB</label>
                    <select name="kib_type" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option value="KIB_B">KIB B (Peralatan &amp; Mesin)</option>
                        <option value="KIB_A">KIB A (Tanah)</option>
                        <option value="KIB_C">KIB C (Gedung &amp; Bangunan)</option>
                        <option value="KIB_E">KIB E (Aset Tetap Lainnya)</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Kategori</label>
                <input type="text" name="name" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Perubahan</button>
            </div>
        </form>
    </x-simas.modal>

    <x-simas.modal id="modalTambahPeriode" title="Buat Periode Pemeriksaan Baru" subtitle="Tambahkan periode semester, triwulan, tahunan, atau audit khusus">
        <form action="{{ route('pengaturan.periods.store') }}" method="POST" class="flex flex-col gap-3.5">
            @csrf
            @if ($errors->createPeriod->any())
                <div class="rounded-2xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-[12px] text-rose-800">
                    <div class="font-semibold mb-0.5">Periksa kembali input Anda:</div>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach ($errors->createPeriod->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Periode</label>
                <input type="text" name="name" value="{{ $errors->createPeriod->any() ? old('name') : '' }}" placeholder="Contoh: Semester Genap 2026/2027 atau Triwulan I 2027" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Jenis Periode</label>
                    @php $periodTypeOld = $errors->createPeriod->any() ? old('period_type', 'semester') : 'semester'; @endphp
                    <select name="period_type" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        <option value="semester" @selected($periodTypeOld === 'semester')>Semester</option>
                        <option value="triwulan" @selected($periodTypeOld === 'triwulan')>Triwulan</option>
                        <option value="tahunan" @selected($periodTypeOld === 'tahunan')>Tahunan</option>
                        <option value="khusus" @selected($periodTypeOld === 'khusus')>Audit Khusus</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Tahun Ajaran (Opsional)</label>
                    <input type="text" name="academic_year" value="{{ $errors->createPeriod->any() ? old('academic_year') : date('Y').'/'.((int) date('Y') + 1) }}" placeholder="Contoh: 2026/2027" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ $errors->createPeriod->any() ? old('start_date') : date('Y-m-d') }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Tanggal Selesai</label>
                    <input type="date" name="end_date" value="{{ $errors->createPeriod->any() ? old('end_date') : now()->addMonths(6)->toDateString() }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
            </div>

            <label class="inline-flex items-center gap-2 text-[12px] text-gray-700 cursor-pointer">
                <input type="checkbox" name="activate_now" value="1" checked class="rounded border-gray-300 text-[#1A1A1A] focus:ring-0" />
                <span>Langsung jadikan sebagai periode pemeriksaan aktif</span>
            </label>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Periode</button>
            </div>
        </form>
    </x-simas.modal>

    <x-simas.modal id="modalTambahUser" title="Tambah Pengguna Baru" subtitle="Tetapkan role akses sesuai tugas di sekolah">
        <form id="createUserForm" action="{{ route('pengaturan.users.store') }}" method="POST" class="flex flex-col gap-3.5" novalidate>
            @csrf
            <div id="createUserClientError" class="{{ $errors->createUser->any() ? '' : 'hidden ' }}rounded-2xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-[12px] text-rose-800">
                <div class="font-semibold mb-0.5">Periksa kembali input Anda:</div>
                <ul id="createUserErrorList" class="list-disc pl-4 space-y-0.5">
                    @foreach ($errors->createUser->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Lengkap</label>
                <input id="createUserName" type="text" name="name" value="{{ $errors->createUser->any() ? old('name') : '' }}" placeholder="Nama Guru / Staf / Teknisi" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Email</label>
                    <input id="createUserEmail" type="email" name="email" value="{{ $errors->createUser->any() ? old('email') : '' }}" placeholder="nama@smk.sch.id" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Role Sistem</label>
                    @php $createRoleOld = $errors->createUser->any() ? old('role', 'operator_sarpras') : 'operator_sarpras'; @endphp
                    <select name="role" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        <option value="waka_sarpras" @selected($createRoleOld === 'waka_sarpras')>Waka Sarpras</option>
                        <option value="operator_sarpras" @selected($createRoleOld === 'operator_sarpras')>Operator Sarpras</option>
                        <option value="teknisi" @selected($createRoleOld === 'teknisi')>Teknisi</option>
                        <option value="kepala_sekolah" @selected($createRoleOld === 'kepala_sekolah')>Kepala Sekolah</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Kata Sandi Awal</label>
                <input id="createUserPassword" type="password" name="password" autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full rounded-xl border {{ $errors->createUser->has('password') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-[#F8F9FB]' }} px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                <p id="createUserPasswordError" class="{{ $errors->createUser->has('password') ? '' : 'hidden ' }}text-[11px] font-medium text-rose-600 mt-1">
                    {{ $errors->createUser->first('password') }}
                </p>
                <p class="text-[11px] text-gray-400 mt-1">Password wajib diisi minimal 8 karakter.</p>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Pengguna</button>
            </div>
        </form>
    </x-simas.modal>

    <x-simas.modal id="modalEditUser" title="Edit Data Pengguna" subtitle="Perbarui nama, email, role, status akun, atau reset kata sandi">
        <form id="editUserForm" action="{{ $errors->editUser->any() ? old('_edit_action', '#') : '#' }}" method="POST" class="flex flex-col gap-3.5" novalidate>
            @csrf
            @method('PUT')
            <input type="hidden" id="editUserActionHidden" name="_edit_action" value="{{ $errors->editUser->any() ? old('_edit_action', '') : '' }}" />
            <div id="editUserClientError" class="{{ $errors->editUser->any() ? '' : 'hidden ' }}rounded-2xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-[12px] text-rose-800">
                <div class="font-semibold mb-0.5">Periksa kembali input Anda:</div>
                <ul id="editUserErrorList" class="list-disc pl-4 space-y-0.5">
                    @foreach ($errors->editUser->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Lengkap</label>
                <input id="editUserName" type="text" name="name" value="{{ $errors->editUser->any() ? old('name') : '' }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Email</label>
                    <input id="editUserEmail" type="email" name="email" value="{{ $errors->editUser->any() ? old('email') : '' }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Role Sistem</label>
                    @php $editRoleOld = $errors->editUser->any() ? old('role', 'operator_sarpras') : 'operator_sarpras'; @endphp
                    <select id="editUserRole" name="role" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        <option value="waka_sarpras" @selected($editRoleOld === 'waka_sarpras')>Waka Sarpras</option>
                        <option value="operator_sarpras" @selected($editRoleOld === 'operator_sarpras')>Operator Sarpras</option>
                        <option value="teknisi" @selected($editRoleOld === 'teknisi')>Teknisi</option>
                        <option value="kepala_sekolah" @selected($editRoleOld === 'kepala_sekolah')>Kepala Sekolah</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Status Akun</label>
                    @php $editActiveOld = $errors->editUser->any() ? old('is_active', '1') : '1'; @endphp
                    <select id="editUserActive" name="is_active" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        <option value="1" @selected((string) $editActiveOld === '1')>Aktif</option>
                        <option value="0" @selected((string) $editActiveOld === '0')>Nonaktif</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kata Sandi Baru (Opsional)</label>
                    <input id="editUserPassword" type="password" name="password" autocomplete="new-password" placeholder="Kosongkan jika tetap (min. 8 karakter)" class="w-full rounded-xl border {{ $errors->editUser->has('password') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-[#F8F9FB]' }} px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                    <p id="editUserPasswordError" class="{{ $errors->editUser->has('password') ? '' : 'hidden ' }}text-[11px] font-medium text-rose-600 mt-1">
                        {{ $errors->editUser->first('password') }}
                    </p>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Perubahan</button>
            </div>
        </form>
    </x-simas.modal>

    <x-simas.modal id="modalHapusUser" title="Hapus Pengguna" subtitle="Pengguna tidak akan bisa masuk ke sistem setelah dihapus">
        <form id="deleteUserForm" action="#" method="POST" class="flex flex-col gap-4">
            @csrf
            @method('DELETE')
            <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-[13px] text-rose-900">
                Yakin ingin menghapus akun <strong id="deleteUserLabel">-</strong>?
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-rose-600 px-5 py-2 text-[12.5px] font-semibold text-white hover:bg-rose-700">Ya, Hapus Pengguna</button>
            </div>
        </form>
    </x-simas.modal>

    <script>
        (function () {
            document.querySelectorAll('.edit-user-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const url = btn.dataset.updateUrl || '';
                    document.getElementById('editUserForm').action = url;
                    document.getElementById('editUserActionHidden').value = url;
                    document.getElementById('editUserName').value = btn.dataset.userName || '';
                    document.getElementById('editUserEmail').value = btn.dataset.userEmail || '';
                    document.getElementById('editUserRole').value = btn.dataset.userRole || 'operator_sarpras';
                    document.getElementById('editUserActive').value = btn.dataset.userActive || '1';
                    document.getElementById('editUserPassword').value = '';
                    document.getElementById('editUserClientError')?.classList.add('hidden');
                    document.getElementById('editUserPasswordError')?.classList.add('hidden');
                });
            });

            document.querySelectorAll('.delete-user-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    document.getElementById('deleteUserForm').action = btn.dataset.deleteUrl;
                    document.getElementById('deleteUserLabel').textContent = btn.dataset.userLabel || '';
                });
            });

            document.querySelectorAll('[data-dept-edit]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const data = JSON.parse(btn.dataset.deptEdit || '{}');
                    const form = document.getElementById('formEditDepartment');
                    if (!form) return;
                    form.action = data.action || '#';
                    form.querySelector('[name="code"]').value = data.code || '';
                    form.querySelector('[name="name"]').value = data.name || '';
                    form.querySelector('[name="type"]').value = data.type || 'jurusan';
                });
            });

            document.querySelectorAll('[data-cat-edit]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const data = JSON.parse(btn.dataset.catEdit || '{}');
                    const form = document.getElementById('formEditKategoriPengaturan');
                    if (!form) return;
                    form.action = data.action || '#';
                    form.querySelector('[name="code"]').value = data.code || '';
                    form.querySelector('[name="name"]').value = data.name || '';
                    form.querySelector('[name="kib_type"]').value = data.kib_type || 'KIB_B';
                });
            });

            const renderErrors = (box, list, errors) => {
                if (!box || !list) return;
                list.innerHTML = '';
                errors.forEach((msg) => {
                    const li = document.createElement('li');
                    li.textContent = msg;
                    list.appendChild(li);
                });
                box.classList.toggle('hidden', errors.length === 0);
            };

            const createForm = document.getElementById('createUserForm');
            createForm?.addEventListener('submit', (e) => {
                const nameVal = (document.getElementById('createUserName')?.value || '').trim();
                const emailVal = (document.getElementById('createUserEmail')?.value || '').trim();
                const passEl = document.getElementById('createUserPassword');
                const passVal = passEl?.value || '';
                const passErrEl = document.getElementById('createUserPasswordError');
                const errs = [];

                if (!nameVal) errs.push('Nama lengkap wajib diisi.');
                if (!emailVal || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) errs.push('Format email tidak valid.');
                if (passVal.length < 8) {
                    const msg = 'Password minimal harus diisi 8 karakter.';
                    errs.push(msg);
                    if (passErrEl) {
                        passErrEl.textContent = msg;
                        passErrEl.classList.remove('hidden');
                    }
                    passEl?.classList.add('border-rose-400', 'bg-rose-50/40');
                } else {
                    passErrEl?.classList.add('hidden');
                    passEl?.classList.remove('border-rose-400', 'bg-rose-50/40');
                }

                if (errs.length > 0) {
                    e.preventDefault();
                    renderErrors(document.getElementById('createUserClientError'), document.getElementById('createUserErrorList'), errs);
                }
            });

            const editForm = document.getElementById('editUserForm');
            editForm?.addEventListener('submit', (e) => {
                const nameVal = (document.getElementById('editUserName')?.value || '').trim();
                const emailVal = (document.getElementById('editUserEmail')?.value || '').trim();
                const passEl = document.getElementById('editUserPassword');
                const passVal = passEl?.value || '';
                const passErrEl = document.getElementById('editUserPasswordError');
                const errs = [];

                if (!nameVal) errs.push('Nama lengkap wajib diisi.');
                if (!emailVal || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) errs.push('Format email tidak valid.');
                if (passVal.length > 0 && passVal.length < 8) {
                    const msg = 'Password baru minimal harus diisi 8 karakter.';
                    errs.push(msg);
                    if (passErrEl) {
                        passErrEl.textContent = msg;
                        passErrEl.classList.remove('hidden');
                    }
                    passEl?.classList.add('border-rose-400', 'bg-rose-50/40');
                } else {
                    passErrEl?.classList.add('hidden');
                    passEl?.classList.remove('border-rose-400', 'bg-rose-50/40');
                }

                if (errs.length > 0) {
                    e.preventDefault();
                    renderErrors(document.getElementById('editUserClientError'), document.getElementById('editUserErrorList'), errs);
                }
            });

            @if ($errors->createUser->any())
                document.addEventListener('DOMContentLoaded', () => {
                    window.simasModal?.open('modalTambahUser');
                });
            @elseif ($errors->editUser->any())
                document.addEventListener('DOMContentLoaded', () => {
                    window.simasModal?.open('modalEditUser');
                });
            @elseif ($errors->createPeriod->any())
                document.addEventListener('DOMContentLoaded', () => {
                    window.simasModal?.open('modalTambahPeriode');
                });
            @endif
        })();
    </script>
</x-simas.app-shell>
