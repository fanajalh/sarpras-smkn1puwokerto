<x-simas.app-shell title="Profil Saya — SIMAS Sekolah" active-nav="pengaturan">
    <div class="mb-5">
        <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Profil &amp; Keamanan Akun</h1>
        <p class="text-[13.5px] text-gray-500 mt-1">Perbarui informasi akun dan kata sandi Anda.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <section class="lg:col-span-6 card-soft p-5">
            <h2 class="text-[15px] font-semibold text-[#111827] mb-4">Informasi Pribadi</h2>
            <form action="#" method="POST" class="flex flex-col gap-3.5">
                @csrf
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Lengkap</label>
                    <input type="text" value="Arfan Pratama" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[13px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Email</label>
                        <input type="email" value="waka.sarpras@smk.sch.id" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[13px] focus:outline-none focus:border-[#1A1A1A]" />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Role Aktif</label>
                        <input type="text" value="Waka Sarpras" disabled class="w-full rounded-xl border border-gray-200 bg-gray-100 px-3.5 py-2 text-[13px] text-gray-500" />
                    </div>
                </div>
                <div class="pt-1">
                    <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2.5 text-[12.5px] font-medium text-white hover:bg-black">Simpan Profil</button>
                </div>
            </form>
        </section>

        <section class="lg:col-span-6 card-soft p-5">
            <h2 class="text-[15px] font-semibold text-[#111827] mb-4">Ubah Kata Sandi</h2>
            <form action="#" method="POST" class="flex flex-col gap-3.5">
                @csrf
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kata Sandi Saat Ini</label>
                    <input type="password" placeholder="••••••••" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[13px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kata Sandi Baru</label>
                    <input type="password" placeholder="Minimal 8 karakter" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[13px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" placeholder="Ulangi kata sandi baru" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[13px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div class="pt-1">
                    <button type="submit" class="rounded-full bg-[#F05A28] px-5 py-2.5 text-[12.5px] font-medium text-white hover:bg-[#DF4819]">Perbarui Sandi</button>
                </div>
            </form>
        </section>
    </div>
</x-simas.app-shell>

