<x-simas.app-shell title="Dashboard — SIMAS Sekolah" active-nav="overview">
    @php
        $chartSeries = [
            ['label' => 'Jan', 'masuk' => 46, 'selesai' => 32],
            ['label' => 'Feb', 'masuk' => 34, 'selesai' => 50],
            ['label' => 'Mar', 'masuk' => 26, 'selesai' => 44],
            ['label' => 'Apr', 'masuk' => 42, 'selesai' => 38],
            ['label' => 'Mei', 'masuk' => 34, 'selesai' => 52],
            ['label' => 'Jun', 'masuk' => 56, 'selesai' => 42],
            ['label' => 'Jul', 'masuk' => 42, 'selesai' => 36],
            ['label' => 'Agu', 'masuk' => 28, 'selesai' => 36],
        ];

        $recentRows = [
            ['code' => 'TKT_000076', 'title' => 'Proyektor Epson Lab RPL 1', 'cost' => 'Rp 650.000', 'status' => 'Selesai', 'date' => '17 Apr 2026, 15:45'],
            ['code' => 'TKT_000075', 'title' => 'AC Ruang Guru Bocor', 'cost' => 'Rp 450.000', 'status' => 'Darurat', 'date' => '15 Apr 2026, 11:30'],
            ['code' => 'TKT_000074', 'title' => 'Ganti MCB Panel Lab TKJ', 'cost' => 'Rp 320.000', 'status' => 'Selesai', 'date' => '15 Apr 2026, 12:00'],
            ['code' => 'TKT_000073', 'title' => 'Perbaikan Meja Bengkel Las', 'cost' => 'Rp 850.000', 'status' => 'Proses', 'date' => '14 Apr 2026, 09:15', 'checked' => true],
            ['code' => 'TKT_000072', 'title' => 'Switch Hub 24-Port Lab 2', 'cost' => 'Rp 1.250.000', 'status' => 'Selesai', 'date' => '10 Apr 2026, 08:00'],
        ];
    @endphp

    <!-- Hero Greeting -->
    <div class="mb-5">
        <h1 class="text-[28px] md:text-[32px] font-semibold tracking-tight text-[#111827] leading-tight">
            Selamat pagi, {{ auth()->user()->name ?? 'Arfan' }}
        </h1>
        <p class="text-[13.5px] text-gray-500 mt-1">
            Pantau kondisi aset sekolah, progres perbaikan, dan kesiapan ruangan secara terukur.
        </p>
    </div>

    <!-- Row 1: 3-Column Bento Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 mb-4">
        <!-- Col 1: Total Nilai Aset -->
        <section class="lg:col-span-4 card-soft p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-1">
                    <span class="text-[13.5px] font-medium text-gray-600">Total Nilai Aset</span>
                    <button type="button" class="flex items-center gap-1.5 rounded-full border border-gray-200 bg-white px-2.5 py-1 text-[11.5px] font-medium text-gray-700 hover:bg-gray-50">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        2026
                    </button>
                </div>

                <div class="text-[30px] font-bold tracking-tight text-[#111827] tabular-nums leading-snug">
                    Rp 2.485.372.000
                </div>
                <div class="flex items-center gap-1.5 mt-1 mb-4">
                    <span class="inline-flex items-center gap-0.5 rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-600">↑ 5%</span>
                    <span class="text-[11.5px] text-gray-400">dari semester lalu</span>
                </div>

                <div class="grid grid-cols-2 gap-2.5 mb-5">
                    <a href="#" class="flex items-center justify-center gap-2 rounded-full bg-[#1A1A1A] py-2.5 px-4 text-[13px] font-medium text-white hover:bg-black transition">
                        + Input Aset
                    </a>
                    <a href="#" class="flex items-center justify-center gap-2 rounded-full border border-gray-200 bg-[#F8F9FB] py-2.5 px-4 text-[13px] font-medium text-gray-800 hover:bg-gray-100 transition">
                        Mutasi
                    </a>
                </div>
            </div>

            <div class="rounded-2xl bg-[#F8F9FB] p-3 border border-gray-100">
                <div class="text-[12px] font-semibold text-gray-800 mb-2.5 px-0.5">
                    Lokasi Utama <span class="text-gray-400 font-normal">| Total 24 ruang</span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div class="rounded-xl bg-white p-2.5 border border-gray-100">
                        <div class="text-[11px] font-semibold text-gray-700 mb-1.5">Lab RPL</div>
                        <div class="text-[14px] font-bold text-gray-900 tabular-nums">142 Unit</div>
                        <div class="text-[10px] text-gray-400 mt-0.5">Kapasitas 160</div>
                        <div class="text-[10.5px] font-semibold text-emerald-600 mt-1.5">Layak</div>
                    </div>
                    <div class="rounded-xl bg-white p-2.5 border border-gray-100">
                        <div class="text-[11px] font-semibold text-gray-700 mb-1.5">Lab TKJ</div>
                        <div class="text-[14px] font-bold text-gray-900 tabular-nums">118 Unit</div>
                        <div class="text-[10px] text-gray-400 mt-0.5">Kapasitas 120</div>
                        <div class="text-[10.5px] font-semibold text-emerald-600 mt-1.5">Layak</div>
                    </div>
                    <div class="rounded-xl bg-white p-2.5 border border-gray-100">
                        <div class="text-[11px] font-semibold text-gray-700 mb-1.5">Bengkel</div>
                        <div class="text-[14px] font-bold text-gray-900 tabular-nums">86 Unit</div>
                        <div class="text-[10px] text-gray-400 mt-0.5">3 unit rusak</div>
                        <div class="text-[10.5px] font-semibold text-[#F05A28] mt-1.5">Perhatian</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Col 2: 2x2 KPI Grid -->
        <section class="lg:col-span-4 grid grid-cols-2 gap-3.5">
            <x-simas.kpi-card title="Aset Kondisi Baik" value="1.248" trend="7%" :trend-up="true" variant="orange">
                <x-slot:icon>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                </x-slot:icon>
            </x-simas.kpi-card>

            <x-simas.kpi-card title="Rusak Ringan" value="48" trend="5%" :trend-up="false">
                <x-slot:icon>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76Z"/></svg>
                </x-slot:icon>
            </x-simas.kpi-card>

            <x-simas.kpi-card title="Rusak Berat" value="16" trend="8%" :trend-up="true">
                <x-slot:icon>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                </x-slot:icon>
            </x-simas.kpi-card>

            <x-simas.kpi-card title="Tiket Selesai" value="23" trend="4%" :trend-up="true" subtitle="Bulan ini">
                <x-slot:icon>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                </x-slot:icon>
            </x-simas.kpi-card>
        </section>

        <!-- Col 3: Stacked Chart -->
        <x-simas.stacked-chart class="lg:col-span-4" :series="$chartSeries" />
    </div>

    <!-- Row 2: Asymmetric Bento -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <div class="lg:col-span-4 flex flex-col gap-4">
            <x-simas.budget-progress used-label="Rp 14,5 Jt" total-label="Rp 55,0 Jt" :percent="32" />

            <x-simas.asset-cards-widget>
                <div class="rounded-2xl bg-gradient-to-br from-[#27272A] to-[#111113] p-3.5 text-white flex flex-col justify-between h-[126px]">
                    <div class="flex items-center justify-between">
                        <span class="rounded-full bg-white/15 px-2 py-0.5 text-[10px] font-medium">Aktif</span>
                        <div class="flex -space-x-1.5">
                            <span class="h-4 w-4 rounded-full bg-[#EB001B]/90"></span>
                            <span class="h-4 w-4 rounded-full bg-[#F79E1B]/90"></span>
                        </div>
                    </div>
                    <div>
                        <div class="text-[10px] text-gray-400">Kode Inventaris</div>
                        <div class="text-[11.5px] font-semibold tracking-wide mt-0.5">AST-RPL-0042</div>
                        <div class="flex justify-between text-[9.5px] text-gray-400 mt-1.5">
                            <span>Kondisi: Baik</span>
                            <span>2025</span>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl bg-gradient-to-br from-[#F46A38] to-[#E64A19] p-3.5 text-white flex flex-col justify-between h-[126px]">
                    <div class="flex items-center justify-between">
                        <span class="rounded-full bg-white/20 px-2 py-0.5 text-[10px] font-medium">Perlu Cek</span>
                        <svg class="w-4 h-4 text-white/80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83"/></svg>
                    </div>
                    <div>
                        <div class="text-[10px] text-white/80">Kode Inventaris</div>
                        <div class="text-[11.5px] font-semibold tracking-wide mt-0.5">AST-BKL-0118</div>
                        <div class="flex justify-between text-[9.5px] text-white/85 mt-1.5">
                            <span>Rusak Ringan</span>
                            <span>2023</span>
                        </div>
                    </div>
                </div>
            </x-simas.asset-cards-widget>
        </div>

        <x-simas.activity-table class="lg:col-span-8" :rows="$recentRows" />
    </div>
</x-simas.app-shell>

