<x-simas.app-shell title="Detail Aset — SIMAS Sekolah" active-nav="aset">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <a href="{{ route('aset.index') }}" class="text-[12px] font-medium text-gray-500 hover:text-gray-900">← Kembali ke Daftar Aset</a>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight mt-1">Proyektor Epson EB-X500</h1>
        </div>
        <div class="flex items-center gap-2.5">
            <button type="button" class="rounded-full border border-gray-200 bg-white px-4 py-2 text-[12.5px] font-medium text-gray-800 hover:bg-gray-50">Mutasi Ruang</button>
            <button type="button" class="rounded-full bg-[#F05A28] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-[#DF4819]">Cetak Stiker QR</button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <!-- Left Profile + QR Card -->
        <section class="lg:col-span-4 card-soft p-5 flex flex-col gap-4">
            <div class="rounded-2xl bg-[#1A1A1A] p-5 text-white flex items-center justify-between">
                <div>
                    <span class="rounded-full bg-white/15 px-2.5 py-0.5 text-[10.5px] font-medium">Kondisi: Baik</span>
                    <div class="text-[18px] font-bold tracking-wide mt-3 tabular-nums">AST-RPL-0042</div>
                    <div class="text-[11.5px] text-gray-400 mt-0.5">Lab RPL 1 • Gedung A</div>
                </div>
                <div class="flex h-20 w-20 items-center justify-center rounded-xl bg-white p-2 text-gray-900">
                    <svg class="w-14 h-14" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3M21 21v.01M12 7v3a2 2 0 0 1-2 2H7M3 12h.01M12 3h.01M12 16v.01M16 12h1M21 12v.01M12 21v-1"/></svg>
                </div>
            </div>

            <div class="flex flex-col gap-2.5 text-[12.5px]">
                <div class="flex justify-between py-2 border-b border-gray-100"><span class="text-gray-500">Kategori</span><span class="font-semibold text-gray-900">Elektronik</span></div>
                <div class="flex justify-between py-2 border-b border-gray-100"><span class="text-gray-500">Sumber Dana</span><span class="font-semibold text-gray-900">BOS Reguler 2025</span></div>
                <div class="flex justify-between py-2 border-b border-gray-100"><span class="text-gray-500">Nilai Perolehan</span><span class="font-semibold text-gray-900 tabular-nums">Rp 7.250.000</span></div>
                <div class="flex justify-between py-2"><span class="text-gray-500">Unit Pemilik</span><span class="font-semibold text-gray-900">Jurusan RPL</span></div>
            </div>
        </section>

        <!-- Right History Timeline -->
        <section class="lg:col-span-8 card-soft p-5">
            <h2 class="text-[15px] font-semibold text-[#111827] mb-4">Riwayat Mutasi, Monitoring, &amp; Perbaikan</h2>
            <div class="flex flex-col gap-3">
                @foreach ([
                    ['date' => '17 Apr 2026', 'tag' => 'Perbaikan Selesai', 'desc' => 'Pembersihan lensa & ganti kabel HDMI oleh CV Mitra Servis (Rp 650.000).', 'dot' => 'bg-emerald-500'],
                    ['date' => '10 Jan 2026', 'tag' => 'Monitoring Kondisi', 'desc' => 'Dicek pada Periode Ganjil 2025/2026 — Kondisi dinyatakan Baik.', 'dot' => 'bg-[#1A1A1A]'],
                    ['date' => '04 Agu 2025', 'tag' => 'Mutasi Ruangan', 'desc' => 'Dipindahkan dari Gudang Sarpras ke Lab RPL 1 (PJ: Budi Santoso).', 'dot' => 'bg-[#F05A28]'],
                ] as $log)
                    <div class="flex gap-3.5 rounded-2xl bg-[#F8F9FB] p-4 border border-gray-100">
                        <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full {{ $log['dot'] }}"></span>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-[12.5px] font-semibold text-gray-900">{{ $log['tag'] }}</span>
                                <span class="text-[11px] text-gray-400 tabular-nums">• {{ $log['date'] }}</span>
                            </div>
                            <p class="text-[12px] text-gray-600 mt-1">{{ $log['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</x-simas.app-shell>

