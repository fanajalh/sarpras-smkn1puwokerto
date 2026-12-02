<x-simas.app-shell title="Pengaturan Sistem — SIMAS Sekolah" active-nav="pengaturan">
    @php
        $users = [
            ['name' => 'Arfan Pratama', 'email' => 'waka.sarpras@smk.sch.id', 'role' => 'Waka Sarpras', 'unit' => 'Manajemen', 'status' => 'Aktif'],
            ['name' => 'Rina Kusuma', 'email' => 'operator.tu@smk.sch.id', 'role' => 'Operator Sarpras', 'unit' => 'Tata Usaha', 'status' => 'Aktif'],
            ['name' => 'Hendra Teknisi', 'email' => 'teknisi@smk.sch.id', 'role' => 'Teknisi', 'unit' => 'Pemeliharaan', 'status' => 'Aktif'],
            ['name' => 'Drs. Hanif Saeful', 'email' => 'kepsek@smk.sch.id', 'role' => 'Kepala Sekolah', 'unit' => 'Pimpinan', 'status' => 'Aktif'],
            ['name' => 'Budi Santoso', 'email' => 'budi.rpl@smk.sch.id', 'role' => 'Pelapor (Kajur)', 'unit' => 'Jurusan RPL', 'status' => 'Aktif'],
        ];
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Pengaturan Sistem &amp; Hak Akses</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Kelola pengguna, 5 role sistem, profil kop surat sekolah, dan audit log aktivitas.</p>
        </div>
        <button type="button" data-modal-open="modalTambahUser" class="rounded-full bg-[#1A1A1A] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-black transition">
            + Tambah Pengguna
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 mb-4">
        <!-- Profil Sekolah Form -->
        <section class="lg:col-span-5 card-soft p-5">
            <h2 class="text-[15px] font-semibold text-[#111827] mb-3.5">Profil Sekolah &amp; Kop Laporan</h2>
            <div class="flex flex-col gap-3">
                <div>
                    <label class="block text-[11.5px] font-medium text-gray-500 mb-1">Nama Sekolah</label>
                    <input type="text" value="SMK Negeri 1 Purwokerto" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] text-gray-800 focus:outline-none focus:border-gray-900" />
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11.5px] font-medium text-gray-500 mb-1">NPSN</label>
                        <input type="text" value="20301928" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] text-gray-800 focus:outline-none focus:border-gray-900" />
                    </div>
                    <div>
                        <label class="block text-[11.5px] font-medium text-gray-500 mb-1">Prefix Kode Aset</label>
                        <input type="text" value="AST-SMK1-" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] text-gray-800 focus:outline-none focus:border-gray-900" />
                    </div>
                </div>
                <div>
                    <label class="block text-[11.5px] font-medium text-gray-500 mb-1">Periode Pemeriksaan Aktif</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px] font-medium">
                        <option>Semester Ganjil 2026/2027 (Aktif)</option>
                        <option>Semester Genap 2025/2026 (Ditutup)</option>
                    </select>
                </div>
                <div class="pt-1">
                    <button type="button" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black transition">
                        Simpan Konfigurasi
                    </button>
                </div>
            </div>
        </section>

        <!-- Users & Role Table -->
        <section class="lg:col-span-7 card-soft p-5">
            <div class="flex items-center justify-between mb-3.5">
                <h2 class="text-[15px] font-semibold text-[#111827]">Daftar Pengguna &amp; Role (5 Role)</h2>
                <select class="simas-select rounded-full px-3.5 py-1.5 text-[12px] font-medium">
                    <option>Semua Role</option>
                    <option>Waka Sarpras</option>
                    <option>Operator Sarpras</option>
                    <option>Teknisi</option>
                    <option>Kepala Sekolah</option>
                    <option>Pelapor</option>
                </select>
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
                                    <div class="font-semibold text-gray-900">{{ $u['name'] }}</div>
                                    <div class="text-[11px] text-gray-400">{{ $u['email'] }}</div>
                                </td>
                                <td class="py-3 px-3"><span class="rounded-full bg-[#F3F4F6] px-2.5 py-1 text-[11px] font-medium text-gray-800">{{ $u['role'] }}</span></td>
                                <td class="py-3 px-3 text-gray-600">{{ $u['unit'] }}</td>
                                <td class="py-3 pr-3"><span class="inline-flex items-center gap-1.5 text-emerald-600 font-medium"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>{{ $u['status'] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <x-simas.modal id="modalTambahUser" title="Tambah Pengguna Baru" subtitle="Tetapkan role akses sesuai tugas di sekolah">
        <form action="#" method="POST" class="flex flex-col gap-3.5">
            @csrf
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Lengkap</label>
                <input type="text" placeholder="Nama Guru / Staf / Teknisi" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Email / NIP</label>
                    <input type="email" placeholder="nama@smk.sch.id" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Role Sistem</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option>Waka Sarpras</option>
                        <option>Operator Sarpras</option>
                        <option>Teknisi</option>
                        <option>Kepala Sekolah</option>
                        <option>Pelapor</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Unit Kerja / Jurusan</label>
                    <input type="text" placeholder="Jurusan RPL / TU" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kata Sandi Awal</label>
                    <input type="password" placeholder="Minimal 8 karakter" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Pengguna</button>
            </div>
        </form>
    </x-simas.modal>
</x-simas.app-shell>

