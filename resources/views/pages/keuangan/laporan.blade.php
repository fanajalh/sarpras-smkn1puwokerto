<x-simas.app-shell title="Laporan & Analisis — E-Sarpras" active-nav="laporan">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Laporan &amp; Analisis</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Ekspor dokumen resmi KIB/DIR serta analisis nilai aset dan tren kerusakan sekolah.</p>
        </div>
    </div>

    <!-- Export Report Generator Card -->
    <section class="card-soft p-5 mb-4">
        <h2 class="text-[15px] font-semibold text-[#111827] mb-3.5">Ekspor Laporan Resmi Sekolah</h2>
        <form id="reportExportForm" class="flex flex-col gap-3">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                <div>
                    <label class="block text-[11.5px] font-medium text-gray-500 mb-1.5">Jenis Laporan</label>
                    <select id="reportTypeSelect" name="type" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px] font-medium">
                        <option value="kib">KIB — Kartu Inventaris Barang</option>
                        <option value="dir">DIR — Daftar Inventaris Ruangan</option>
                        <option value="kondisi">Rekap Kondisi Aset &amp; Ruang</option>
                        <option value="biaya">Rekap Biaya Pemeliharaan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11.5px] font-medium text-gray-500 mb-1.5">Tahun Laporan</label>
                    <select id="reportYearMode" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px] font-medium">
                        <option value="all">Semua Tahun</option>
                        @foreach ($availableYears as $yr)
                            <option value="{{ $yr }}">Tahun {{ $yr }}</option>
                        @endforeach
                        <option value="custom">Custom Tahun / Rentang...</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11.5px] font-medium text-gray-500 mb-1.5">Sumber Dana</label>
                    <select id="reportFundingSelect" name="funding_source" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px] font-medium">
                        <option value="">Semua Sumber Dana</option>
                        <option value="bos">BOS</option>
                        <option value="apbd">APBD</option>
                        <option value="komite">Komite</option>
                        <option value="hibah">Hibah</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <a id="downloadPdfBtn" href="{{ route('laporan.pdf') }}" class="flex-1 text-center rounded-full bg-[#F05A28] py-2.5 px-4 text-[12.5px] font-medium text-white hover:bg-[#DF4819] transition">
                        Download PDF
                    </a>
                    <a id="downloadExcelBtn" href="{{ route('laporan.excel') }}" class="flex-1 text-center rounded-full border border-gray-200 bg-white py-2.5 px-4 text-[12.5px] font-medium text-gray-800 hover:bg-gray-50 transition">
                        Excel (.xlsx)
                    </a>
                </div>
            </div>

            <div id="customYearRow" class="hidden grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 pt-3 border-t border-gray-100 items-end">
                <div>
                    <label class="block text-[11.5px] font-medium text-gray-500 mb-1.5">Dari Tahun (Custom)</label>
                    <input id="reportYearFrom" type="number" min="1990" max="2100" step="1" value="{{ date('Y') }}" placeholder="Contoh: 2024" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] font-medium text-gray-800 focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div>
                    <label class="block text-[11.5px] font-medium text-gray-500 mb-1.5">Sampai Tahun (Opsional)</label>
                    <input id="reportYearTo" type="number" min="1990" max="2100" step="1" placeholder="Kosongkan jika 1 tahun" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] font-medium text-gray-800 focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <p class="md:col-span-2 text-[11.5px] text-gray-500 pb-2">
                    Isi <strong>Dari Tahun</strong> saja untuk ekspor 1 tahun tertentu, atau lengkapi <strong>Sampai Tahun</strong> untuk rentang beberapa tahun sekaligus.
                </p>
            </div>
        </form>
    </section>

    <!-- Analysis Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <section class="lg:col-span-6 card-soft p-5">
            <h2 class="text-[15px] font-semibold text-[#111827] mb-1">Nilai Aset Berdasarkan Sumber Dana</h2>
            <p class="text-[11.5px] text-gray-400 mb-4">Distribusi total nilai perolehan inventaris aktif.</p>
            <div class="flex flex-col gap-3.5">
                @foreach ($fundingBreakdown as $item)
                    <div>
                        <div class="flex justify-between text-[12.5px] mb-1.5">
                            <span class="font-medium text-gray-800">{{ $item['label'] }}</span>
                            <span class="font-semibold text-gray-900 tabular-nums">{{ $item['val'] }} ({{ $item['pct'] }}%)</span>
                        </div>
                        <div class="h-2.5 w-full rounded-full bg-gray-100 overflow-hidden">
                            <div class="h-full rounded-full {{ $item['color'] }}" style="width: {{ $item['pct'] }}%;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="lg:col-span-6 card-soft p-5">
            <h2 class="text-[15px] font-semibold text-[#111827] mb-1">Top 4 Ruangan Frekuensi Kerusakan Tertinggi</h2>
            <p class="text-[11.5px] text-gray-400 mb-4">Berdasarkan total tiket perbaikan yang tercatat.</p>
            <div class="flex flex-col gap-3">
                @forelse ($topDamagedRooms as $top)
                    <div class="flex items-center justify-between rounded-2xl bg-[#F8F9FB] px-4 py-3 border border-gray-100">
                        <div>
                            <div class="text-[13px] font-semibold text-gray-900">{{ $top['room'] }}</div>
                            <div class="text-[11px] text-gray-500">Akumulasi biaya: {{ $top['cost'] }}</div>
                        </div>
                        <span class="rounded-full bg-white px-3 py-1 text-[11.5px] font-semibold text-[#F05A28] border border-gray-200 tabular-nums">{{ $top['tickets'] }}</span>
                    </div>
                @empty
                    <div class="rounded-2xl bg-[#F8F9FB] p-6 border border-gray-100 text-center text-[12.5px] text-gray-400">
                        Belum ada data kerusakan ruangan.
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    <script>
        (function () {
            const typeEl = document.getElementById('reportTypeSelect');
            const yearModeEl = document.getElementById('reportYearMode');
            const customRow = document.getElementById('customYearRow');
            const yearFromEl = document.getElementById('reportYearFrom');
            const yearToEl = document.getElementById('reportYearTo');
            const fundingEl = document.getElementById('reportFundingSelect');
            const pdfBtn = document.getElementById('downloadPdfBtn');
            const excelBtn = document.getElementById('downloadExcelBtn');
            const pdfBase = @json(route('laporan.pdf'));
            const excelBase = @json(route('laporan.excel'));

            const syncLinks = () => {
                const mode = yearModeEl?.value || 'all';
                const isCustom = mode === 'custom';
                if (customRow) {
                    customRow.classList.toggle('hidden', !isCustom);
                    customRow.classList.toggle('grid', isCustom);
                }

                const params = new URLSearchParams({
                    type: typeEl.value,
                    funding_source: fundingEl.value || '',
                });

                if (isCustom) {
                    const yFrom = (yearFromEl?.value || '').trim();
                    const yTo = (yearToEl?.value || '').trim();
                    if (/^\d{4}$/.test(yFrom)) {
                        params.set('year_from', yFrom);
                    }
                    if (/^\d{4}$/.test(yTo)) {
                        params.set('year_to', yTo);
                    }
                } else if (/^\d{4}$/.test(mode)) {
                    params.set('year', mode);
                }

                pdfBtn.href = `${pdfBase}?${params.toString()}`;
                excelBtn.href = `${excelBase}?${params.toString()}`;
            };

            [typeEl, yearModeEl, fundingEl].forEach(el => el?.addEventListener('change', syncLinks));
            [yearFromEl, yearToEl].forEach(el => el?.addEventListener('input', syncLinks));
            syncLinks();
        })();
    </script>
</x-simas.app-shell>
