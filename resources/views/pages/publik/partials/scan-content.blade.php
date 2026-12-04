<div class="max-w-[580px] mx-auto flex flex-col gap-3.5">
    <div class="card-soft border-t-4 border-t-[#F05A28] p-5">
        <h1 class="text-[22px] sm:text-[26px] font-bold tracking-tight text-[#111827] leading-tight">Scan QR Code</h1>
        <p class="text-[12.5px] text-gray-500 mt-1">Arahkan kamera ke stiker QR barang atau pintu ruangan.</p>
    </div>

    <!-- Pemindai Kamera -->
    <section class="card-soft p-4 sm:p-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-[14px] font-semibold text-[#111827]">Kamera</h2>
            <span id="scannerBadge" class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">Siap Scan</span>
        </div>

        <div id="qr-reader" class="w-full min-h-[240px] rounded-2xl bg-[#1A1A1A] flex flex-col items-center justify-center text-white p-6 text-center overflow-hidden">
            <svg class="w-11 h-11 text-[#F05A28] mb-2.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><rect width="10" height="10" x="7" y="7" rx="1"/></svg>
            <p class="text-[13px] font-medium">Kamera belum aktif</p>
            <p class="text-[11.5px] text-gray-400 mt-0.5">Tekan tombol di bawah untuk mulai scan.</p>
        </div>

        <div class="grid grid-cols-2 gap-2.5 mt-3.5">
            <button type="button" id="startScanBtn" class="rounded-full bg-[#1A1A1A] py-2.5 px-4 text-[13px] font-medium text-white hover:bg-black transition whitespace-nowrap">
                Aktifkan Kamera
            </button>
            <button type="button" id="demoScanBtn" class="rounded-full border border-gray-200 bg-white py-2.5 px-4 text-[13px] font-medium text-gray-800 hover:bg-gray-50 transition whitespace-nowrap">
                Simulasi Scan
            </button>
        </div>
    </section>

    <!-- Cari Kode Manual & Hasil -->
    <section class="card-soft p-4 sm:p-5 flex flex-col gap-3.5">
        <div>
            <label class="block text-[13px] font-semibold text-[#111827] mb-2">Atau Cari Kode Manual</label>
            <div class="flex gap-2">
                <input id="manualQrInput" type="text" value="{{ $initialCode ?: ($firstAsset?->inventory_code ?? 'AST-RPL-0042') }}" placeholder="Kode aset / ruang" class="flex-1 min-w-0 rounded-full border border-gray-200 bg-[#F8F9FB] px-4 py-2.5 text-[14px] focus:bg-white focus:outline-none focus:border-[#F05A28]" />
                <button type="button" id="lookupBtn" class="shrink-0 rounded-full bg-[#1A1A1A] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-black">Cari</button>
            </div>
            <p id="lookupMessage" class="text-[11.5px] text-rose-600 mt-1.5 hidden"></p>
        </div>

        <!-- Preview Hasil -->
        <div id="scanResultCard" class="rounded-2xl bg-[#F8F9FB] p-4 border border-gray-100">
            <span id="scanConditionBadge" class="inline-block rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">
                Kondisi: {{ $firstAsset?->conditionLabel() ?? 'Baik' }}
            </span>
            <h3 id="scanItemName" class="text-[16px] font-bold text-gray-900 mt-2">{{ $firstAsset?->name ?? 'Proyektor Epson EB-X500' }}</h3>
            <p id="scanItemMeta" class="text-[12px] text-gray-500 mt-0.5 tabular-nums">
                {{ $firstAsset ? $firstAsset->inventory_code.' • '.($firstAsset->room?->name ?? '-').' ('.($firstAsset->room?->building?->name ?? '-').')' : '-' }}
            </p>

            @php $canMonitor = auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras', 'teknisi']) ?? false; @endphp
            <div class="grid grid-cols-2 {{ $canMonitor ? 'sm:grid-cols-3' : '' }} gap-2.5 mt-4">
                <a id="scanDetailUrl" href="{{ $firstAsset ? route('aset.show', $firstAsset) : route('scan') }}" class="flex items-center justify-center rounded-full bg-[#1A1A1A] py-2.5 px-3 text-[12.5px] font-medium text-white hover:bg-black transition">
                    Lihat Detail
                </a>
                @if ($canMonitor)
                    <a id="scanMonitoringUrl" href="{{ route('monitoring.index') }}" class="flex items-center justify-center rounded-full border border-gray-200 bg-white py-2.5 px-3 text-[12.5px] font-medium text-gray-800 hover:bg-gray-50 transition">
                        Cek Kondisi
                    </a>
                @endif
                <a id="scanReportUrl" href="{{ route('pelaporan', $firstAsset ? ['room_id' => $firstAsset->room_id, 'asset_id' => $firstAsset->id] : []) }}" class="{{ $canMonitor ? 'col-span-2 sm:col-span-1' : '' }} flex items-center justify-center rounded-full bg-[#F05A28] py-2.5 px-3 text-[12.5px] font-medium text-white hover:bg-[#DF4819] transition">
                    Lapor Rusak
                </a>
            </div>
        </div>
    </section>

    <!-- Jalur Alternatif Tanpa QR -->
    <div class="card-soft px-4 py-3.5 flex items-center justify-between gap-3">
        <span class="text-[12.5px] font-medium text-gray-700">Tidak ada stiker QR?</span>
        <a href="{{ auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']) ? route('perbaikan.create') : route('pelaporan') }}" class="shrink-0 inline-flex items-center gap-1.5 rounded-full bg-[#1A1A1A] px-4 py-2 text-[12px] font-medium text-white hover:bg-black transition">
            <span>Lapor Manual</span>
            <x-simas.icon name="arrow-right" />
        </a>
    </div>
</div>

<script>
    (function () {
        const lookupUrl = @json(route('scan.lookup'));
        const inputEl = document.getElementById('manualQrInput');
        const msgEl = document.getElementById('lookupMessage');
        const badgeEl = document.getElementById('scanConditionBadge');
        const nameEl = document.getElementById('scanItemName');
        const metaEl = document.getElementById('scanItemMeta');
        const detailUrlEl = document.getElementById('scanDetailUrl');
        const monUrlEl = document.getElementById('scanMonitoringUrl');
        const repUrlEl = document.getElementById('scanReportUrl');
        const scannerBadge = document.getElementById('scannerBadge');

        const performLookup = async (code) => {
            if (!code) return;
            msgEl.classList.add('hidden');
            try {
                const res = await fetch(`${lookupUrl}?code=${encodeURIComponent(code)}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (!res.ok || !data.found) {
                    msgEl.textContent = data.message || 'Data tidak ditemukan.';
                    msgEl.classList.remove('hidden');
                    return;
                }
                badgeEl.textContent = (data.type === 'room' ? 'Kelayakan: ' : 'Kondisi: ') + data.condition;
                nameEl.textContent = data.name;
                metaEl.textContent = `${data.code} • ${data.location}`;
                if (detailUrlEl && data.detail_url) detailUrlEl.href = data.detail_url;
                if (monUrlEl && data.monitoring_url) monUrlEl.href = data.monitoring_url;
                if (repUrlEl && data.report_url) repUrlEl.href = data.report_url;
            } catch (err) {
                msgEl.textContent = 'Gagal menghubungi server pencarian QR.';
                msgEl.classList.remove('hidden');
            }
        };

        document.getElementById('lookupBtn')?.addEventListener('click', () => performLookup(inputEl.value.trim()));
        inputEl?.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                performLookup(inputEl.value.trim());
            }
        });

        document.getElementById('demoScanBtn')?.addEventListener('click', () => {
            const sample = @json($firstAsset?->inventory_code ?? 'AST-RPL-0042');
            inputEl.value = sample;
            performLookup(sample);
        });

        let qrScanner = null;
        document.getElementById('startScanBtn')?.addEventListener('click', async () => {
            if (!window.Html5Qrcode) {
                msgEl.textContent = 'Library kamera QR belum siap. Gunakan input manual.';
                msgEl.classList.remove('hidden');
                return;
            }
            try {
                if (!qrScanner) {
                    qrScanner = new window.Html5Qrcode('qr-reader');
                }
                scannerBadge.textContent = 'Kamera Aktif';
                await qrScanner.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 220, height: 220 } },
                    (decodedText) => {
                        inputEl.value = decodedText;
                        performLookup(decodedText);
                    }
                );
            } catch (e) {
                scannerBadge.textContent = 'Kamera Tidak Tersedia';
                msgEl.textContent = 'Tidak dapat mengakses kamera perangkat. Gunakan input kode manual.';
                msgEl.classList.remove('hidden');
            }
        });

        if (inputEl.value.trim()) {
            performLookup(inputEl.value.trim());
        }
    })();
</script>

