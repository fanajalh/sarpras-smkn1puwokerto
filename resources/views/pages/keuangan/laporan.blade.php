<x-simas.app-shell title="Laporan & Analisis — SIMAS Sekolah" active-nav="laporan">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Laporan &amp; Analisis</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Ekspor dokumen resmi KIB/DIR serta analisis nilai aset dan tren kerusakan sekolah.</p>
        </div>
    </div>

    <!-- Export Report Generator Card -->
    <section class="card-soft p-5 mb-4">
        <h2 class="text-[15px] font-semibold text-[#111827] mb-3.5">Ekspor Laporan Resmi Sekolah</h2>
        <form id="reportExportForm" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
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
                <label class="block text-[11.5px] font-medium text-gray-500 mb-1.5">Periode / Tahun</label>
                <select id="reportPeriodSelect" name="period_id" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[12.5px] font-medium">
                    @foreach ($periods as $period)
                        <option value="{{ $period->id }}">{{ $period->name }}</option>
                    @endforeach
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
            const periodEl = document.getElementById('reportPeriodSelect');
            const fundingEl = document.getElementById('reportFundingSelect');
            const pdfBtn = document.getElementById('downloadPdfBtn');
            const excelBtn = document.getElementById('downloadExcelBtn');
            const pdfBase = @json(route('laporan.pdf'));
            const excelBase = @json(route('laporan.excel'));

            const syncLinks = () => {
                const params = new URLSearchParams({
                    type: typeEl.value,
                    period_id: periodEl.value || '',
                    funding_source: fundingEl.value || '',
                });
                pdfBtn.href = `${pdfBase}?${params.toString()}`;
                excelBtn.href = `${excelBase}?${params.toString()}`;
            };

            [typeEl, periodEl, fundingEl].forEach(el => el?.addEventListener('change', syncLinks));
            syncLinks();
        })();
    </script>
</x-simas.app-shell>
