<x-simas.app-shell title="Profil Saya | E-Sarpras" active-nav="overview">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Profil &amp; Keamanan Akun</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Perbarui informasi akun dan kata sandi Anda.</p>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="w-full sm:w-auto">
            @csrf
            <button type="submit" class="inline-flex w-full sm:w-auto items-center justify-center gap-2 rounded-full border border-rose-200 bg-rose-50 px-5 py-2.5 text-[12.5px] font-semibold text-rose-600 hover:bg-rose-100 transition">
                <x-simas.icon name="logout" class="w-4 h-4" />
                <span>Keluar dari Akun</span>
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <section class="lg:col-span-6 card-soft p-5">
            <h2 class="text-[15px] font-semibold text-[#111827] mb-4">Informasi Pribadi</h2>
            <form action="{{ route('profil.update') }}" method="POST" class="flex flex-col gap-3.5">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[13px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[13px] focus:outline-none focus:border-[#1A1A1A]" required />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Role Aktif</label>
                        <input type="text" value="{{ $user->primaryRoleLabel() }}" disabled class="w-full rounded-xl border border-gray-200 bg-gray-100 px-3.5 py-2 text-[13px] text-gray-500" />
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Nomor Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="0812..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[13px] focus:outline-none focus:border-[#1A1A1A]" />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Unit Kerja / Jurusan</label>
                        <select name="department_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[13px]">
                            <option value="">{{ $departments->isEmpty() ? 'Belum ada data unit kerja' : 'Pilih Unit Kerja (Opsional)' }}</option>
                            @foreach ($departments as $dept)
                                <option value="{{ $dept->id }}" @selected(old('department_id', $user->department_id) == $dept->id)>{{ $dept->code }} - {{ $dept->name }}</option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-gray-400 mt-1 leading-relaxed">
                            Menandai asal jurusan/unit saat membuat usulan anggaran dan laporan kerusakan.
                            @if ($departments->isEmpty() && auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']))
                                <a href="{{ auth()->user()->hasRole('waka_sarpras') ? route('pengaturan.index') : route('lokasi.index') }}" class="font-semibold text-[#F05A28] hover:underline">Tambah unit kerja</a>
                            @endif
                        </p>
                    </div>
                </div>
                <div class="pt-1">
                    <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2.5 text-[12.5px] font-medium text-white hover:bg-black">Simpan Profil</button>
                </div>
            </form>
        </section>

        <section class="lg:col-span-6 card-soft p-5">
            <h2 class="text-[15px] font-semibold text-[#111827] mb-4">Ubah Kata Sandi</h2>
            <form action="{{ route('profil.password') }}" method="POST" class="flex flex-col gap-3.5">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kata Sandi Saat Ini</label>
                    <input type="password" name="current_password" autocomplete="current-password" placeholder="••••••••" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[13px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kata Sandi Baru</label>
                    <input type="password" name="password" autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[13px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" autocomplete="new-password" placeholder="Ulangi kata sandi baru" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[13px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div class="pt-1">
                    <button type="submit" class="rounded-full bg-[#F05A28] px-5 py-2.5 text-[12.5px] font-medium text-white hover:bg-[#DF4819]">Perbarui Sandi</button>
                </div>
            </form>
        </section>
    </div>
</x-simas.app-shell>
