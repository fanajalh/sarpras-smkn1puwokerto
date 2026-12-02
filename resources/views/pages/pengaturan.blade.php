<x-simas.app-shell title="Pengaturan Sistem — SIMAS Sekolah" active-nav="pengaturan">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Pengaturan Sistem &amp; Hak Akses</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Kelola pengguna, 5 role sistem, profil kop surat sekolah, dan audit log aktivitas.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('audit-log') }}" class="rounded-full border border-gray-200 bg-white px-4 py-2.5 text-[13px] font-medium text-gray-800 hover:bg-gray-50 transition">
                Lihat Audit Log
            </a>
            <button type="button" data-modal-open="modalTambahUser" class="rounded-full bg-[#1A1A1A] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-black transition">
                + Tambah Pengguna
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
                    <label class="block text-[11.5px] font-medium text-gray-500 mb-1">Periode Pemeriksaan Aktif</label>
                    <select name="active_period_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px] font-medium">
                        @foreach ($periods as $period)
                            <option value="{{ $period->id }}" @selected($period->status === 'aktif')>{{ $period->name }} ({{ ucfirst($period->status) }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="pt-1">
                    <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black transition">
                        Simpan Konfigurasi
                    </button>
                </div>
            </form>
        </section>

        <!-- Users & Role Table -->
        <section class="lg:col-span-7 card-soft p-5">
            <div class="flex items-center justify-between mb-3.5">
                <h2 class="text-[15px] font-semibold text-[#111827]">Daftar Pengguna &amp; Role (5 Role)</h2>
                <form method="GET" action="{{ route('pengaturan.index') }}">
                    <select name="role" onchange="this.form.submit()" class="simas-select rounded-full px-3.5 py-1.5 text-[12px] font-medium">
                        <option value="">Semua Role</option>
                        <option value="waka_sarpras" @selected($roleFilter === 'waka_sarpras')>Waka Sarpras</option>
                        <option value="operator_sarpras" @selected($roleFilter === 'operator_sarpras')>Operator Sarpras</option>
                        <option value="teknisi" @selected($roleFilter === 'teknisi')>Teknisi</option>
                        <option value="kepala_sekolah" @selected($roleFilter === 'kepala_sekolah')>Kepala Sekolah</option>
                        <option value="pelapor" @selected($roleFilter === 'pelapor')>Pelapor</option>
                    </select>
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8F9FB] text-[11.5px] font-medium text-gray-500">
                            <th class="py-2.5 pl-3 pr-2 rounded-l-xl">Nama</th>
                            <th class="py-2.5 px-3">Role</th>
                            <th class="py-2.5 px-3">Unit Kerja</th>
                            <th class="py-2.5 pr-3 rounded-r-xl">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-[12.5px]">
                        @foreach ($users as $u)
                            <tr class="hover:bg-gray-50/70 transition">
                                <td class="py-3 pl-3 pr-2">
                                    <div class="font-semibold text-gray-900">{{ $u->name }}</div>
                                    <div class="text-[11px] text-gray-400">{{ $u->email }}</div>
                                </td>
                                <td class="py-3 px-3"><span class="rounded-full bg-[#F3F4F6] px-2.5 py-1 text-[11px] font-medium text-gray-800">{{ $u->primaryRoleLabel() }}</span></td>
                                <td class="py-3 px-3 text-gray-600">{{ $u->department?->name ?? '-' }}</td>
                                <td class="py-3 pr-3">
                                    <span class="inline-flex items-center gap-1.5 font-medium {{ $u->is_active ? 'text-emerald-600' : 'text-gray-400' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $u->is_active ? 'bg-emerald-500' : 'bg-gray-400' }}"></span>{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <x-simas.modal id="modalTambahUser" title="Tambah Pengguna Baru" subtitle="Tetapkan role akses sesuai tugas di sekolah">
        <form action="{{ route('pengaturan.users.store') }}" method="POST" class="flex flex-col gap-3.5">
            @csrf
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Lengkap</label>
                <input type="text" name="name" placeholder="Nama Guru / Staf / Teknisi" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Email</label>
                    <input type="email" name="email" placeholder="nama@smk.sch.id" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Role Sistem</label>
                    <select name="role" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        <option value="waka_sarpras">Waka Sarpras</option>
                        <option value="operator_sarpras">Operator Sarpras</option>
                        <option value="teknisi">Teknisi</option>
                        <option value="kepala_sekolah">Kepala Sekolah</option>
                        <option value="pelapor" selected>Pelapor</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Unit Kerja / Jurusan</label>
                    <select name="department_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option value="">-- Pilih Unit Kerja --</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kata Sandi Awal</label>
                    <input type="password" name="password" autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Pengguna</button>
            </div>
        </form>
    </x-simas.modal>
</x-simas.app-shell>
