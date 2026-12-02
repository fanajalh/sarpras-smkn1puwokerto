<x-simas.app-shell title="Cetak Stiker QR Massal — SIMAS Sekolah" active-nav="aset">
    @php
        $stickers = [
            ['code' => 'AST-RPL-0042', 'name' => 'Proyektor Epson EB-X500', 'room' => 'Lab RPL 1'],
            ['code' => 'AST-RPL-0043', 'name' => 'PC Workstation Core i7', 'room' => 'Lab RPL 1'],
            ['code' => 'AST-RPL-0044', 'name' => 'PC Workstation Core i7', 'room' => 'Lab RPL 1'],
            ['code' => 'AST-TKJ-0089', 'name' => 'Mikrotik CCR1009-7G', 'room' => 'Lab TKJ 2'],
            ['code' => 'AST-BKL-0118', 'name' => 'Mesin Las Inverter 900W', 'room' => 'Bengkel Las'],
            ['code' => 'AST-GDG-0210', 'name' => 'AC Split 2 PK Daikin', 'room' => 'Ruang Guru'],
        ];
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4 mb-5 print:hidden">
        <div>
            <a href="{{ route('aset.index') }}" class="text-[12px] font-medium text-gray-500 hover:text-gray-900">← Kembali ke Inventaris Aset</a>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight mt-1">Preview Cetak Stiker QR Massal</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <select class="simas-select rounded-full px-4 py-2 text-[12.5px] font-medium">
                <option>Semua Ruangan</option>
                <option>Lab RPL 1</option>
                <option>Lab TKJ 2</option>
                <option>Bengkel Pengelasan</option>
            </select>
            <button type="button" onclick="window.print()" class="rounded-full bg-[#1A1A1A] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-black transition">
                Cetak Sekarang
            </button>
            <button type="button" class="rounded-full bg-[#F05A28] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-[#DF4819] transition">
                Download PDF
            </button>
        </div>
    </div>

    <!-- A4 Printable Sticker Grid -->
    <section class="card-soft p-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($stickers as $st)
                <div class="flex items-center gap-3.5 rounded-2xl border border-gray-200 bg-white p-3.5">
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-xl bg-[#F8F9FB] border border-gray-100 text-gray-900">
                        <svg class="w-14 h-14" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3M21 21v.01M12 7v3a2 2 0 0 1-2 2H7M3 12h.01M12 3h.01M12 16v.01M16 12h1M21 12v.01M12 21v-1"/></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="text-[10px] font-semibold uppercase tracking-wider text-[#F05A28]">SIMAS • SMKN 1 PWT</div>
                        <div class="text-[13px] font-bold text-gray-900 tabular-nums mt-0.5">{{ $st['code'] }}</div>
                        <div class="text-[12px] font-medium text-gray-700 truncate">{{ $st['name'] }}</div>
                        <div class="text-[11px] text-gray-400 mt-0.5">{{ $st['room'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</x-simas.app-shell>

