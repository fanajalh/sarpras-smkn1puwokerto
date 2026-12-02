<x-simas.app-shell title="Detail Tiket Perbaikan — SIMAS Sekolah" active-nav="perbaikan">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <a href="{{ route('perbaikan.index') }}" class="text-[12px] font-medium text-gray-500 hover:text-gray-900">← Kembali ke Daftar Perbaikan</a>
            <div class="flex items-center gap-3 mt-1">
                <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">TKT_000075 — AC Ruang Guru Bocor</h1>
                <span class="rounded-full bg-rose-50 px-3 py-1 text-[11.5px] font-semibold text-rose-700">Darurat</span>
            </div>
        </div>
        <a href="{{ route('perbaikan.index') }}" class="rounded-full bg-[#1A1A1A] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-black transition">
            Tugaskan / Update
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <!-- Left: Foto Sebelum & Sesudah + Rincian Biaya -->
        <div class="lg:col-span-7 flex flex-col gap-4">
            <section class="card-soft p-5">
                <h2 class="text-[15px] font-semibold text-[#111827] mb-3.5">Dokumentasi Foto</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="rounded-2xl bg-[#F8F9FB] border border-gray-100 p-4 flex flex-col items-center justify-center h-44 text-center">
                        <span class="rounded-full bg-rose-50 px-2.5 py-0.5 text-[10.5px] font-semibold text-rose-700 mb-2">Foto Sebelum (Pelapor)</span>
                        <p class="text-[12px] text-gray-500">Air menetes dari unit indoor AC di sisi utara Ruang Guru.</p>
                    </div>
                    <div class="rounded-2xl bg-[#F8F9FB] border border-dashed border-gray-300 p-4 flex flex-col items-center justify-center h-44 text-center">
                        <span class="rounded-full bg-gray-200 px-2.5 py-0.5 text-[10.5px] font-semibold text-gray-700 mb-2">Foto Sesudah (Teknisi)</span>
                        <p class="text-[12px] text-gray-400">Menunggu unggahan teknisi setelah perbaikan selesai.</p>
                    </div>
                </div>
            </section>

            <section class="card-soft p-5">
                <div class="flex items-center justify-between mb-3.5">
                    <h2 class="text-[15px] font-semibold text-[#111827]">Rincian Biaya Perbaikan</h2>
                    <span class="text-[13px] font-bold text-[#111827] tabular-nums">Estimasi: Rp 450.000</span>
                </div>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8F9FB] text-[11.5px] font-medium text-gray-500">
                            <th class="py-2.5 pl-3 rounded-l-xl">Item Jasa / Sparepart</th>
                            <th class="py-2.5 px-3">Qty</th>
                            <th class="py-2.5 pr-3 rounded-r-xl text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-[12.5px]">
                        <tr>
                            <td class="py-3 pl-3 font-medium text-gray-900">Jasa Cuci &amp; Pembersihan Drainase</td>
                            <td class="py-3 px-3 text-gray-600 tabular-nums">1 Paket</td>
                            <td class="py-3 pr-3 text-right font-semibold text-gray-900 tabular-nums">Rp 250.000</td>
                        </tr>
                        <tr>
                            <td class="py-3 pl-3 font-medium text-gray-900">Penggantian Pipa Pembuangan + Isi Freon</td>
                            <td class="py-3 px-3 text-gray-600 tabular-nums">1 Unit</td>
                            <td class="py-3 pr-3 text-right font-semibold text-gray-900 tabular-nums">Rp 200.000</td>
                        </tr>
                    </tbody>
                </table>
            </section>
        </div>

        <!-- Right: Info & Timeline Log -->
        <section class="lg:col-span-5 card-soft p-5">
            <h2 class="text-[15px] font-semibold text-[#111827] mb-3.5">Informasi &amp; Timeline Tiket</h2>
            <div class="flex flex-col gap-2 text-[12.5px] mb-5">
                <div class="flex justify-between py-1.5 border-b border-gray-100"><span class="text-gray-500">Aset Terkait</span><span class="font-semibold text-gray-900">AST-GDG-0210 (AC Daikin 2 PK)</span></div>
                <div class="flex justify-between py-1.5 border-b border-gray-100"><span class="text-gray-500">Pelapor</span><span class="font-semibold text-gray-900">Dewi Lestari, M.Pd</span></div>
                <div class="flex justify-between py-1.5 border-b border-gray-100"><span class="text-gray-500">Teknisi</span><span class="font-semibold text-[#F05A28]">Belum Ditugaskan</span></div>
            </div>

            <div class="flex flex-col gap-3">
                <div class="flex gap-3 rounded-2xl bg-[#F8F9FB] p-3.5 border border-gray-100">
                    <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full bg-rose-500"></span>
                    <div>
                        <div class="text-[12.5px] font-semibold text-gray-900">Tiket Dilaporkan</div>
                        <div class="text-[11px] text-gray-400">15 Apr 2026, 11:30 WIB • Oleh Dewi Lestari</div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-simas.app-shell>

