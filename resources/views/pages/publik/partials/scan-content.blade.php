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
            <button type="button" id="startScanBtn" class="col-span-2 rounded-full bg-[#1A1A1A] py-2.5 px-4 text-[13px] font-medium text-white hover:bg-black transition whitespace-nowrap">
                Aktifkan Kamera
            </button>
        </div>
    </section>

    <!-- Cari Kode Manual & Hasil -->
    <section class="card-soft p-4 sm:p-5 flex flex-col gap-3.5">
        <div>
            <h2 class="text-[15px] font-semibold text-[#111827] mb-3">Hasil Pemindaian &amp; Aksi Cepat</h2>

            <div class="mb-2">
                <label class="block text-[12px] font-medium text-gray-500 mb-1.5">Atau Masukkan Kode Inventaris / Kode Ruang</label>
                <div class="flex gap-2">
                    <input id="manualQrInput" type="text" value="{{ $initialCode }}" placeholder="Masukkan kode inventaris atau kode ruang..." class="flex-1 min-w-0 rounded-full border border-gray-200 bg-[#F8F9FB] px-4 py-2 text-[13px] focus:bg-white focus:outline-none focus:border-[#1A1A1A]" />
                    <button type="button" id="lookupBtn" class="shrink-0 rounded-full bg-[#1A1A1A] px-4 py-2 text-[12.5px] font-medium text-white hover:bg-black">Cari</button>
                </div>
                <p id="lookupMessage" class="text-[11.5px] text-rose-600 mt-1.5 hidden"></p>
            </div>
        </div>

        <!-- Empty State Sebelum Scan -->
        <div id="scanEmptyState" class="rounded-2xl bg-[#F8F9FB] p-5 border border-dashed border-gray-200 text-center">
            <p class="text-[13px] font-medium text-gray-700">Belum ada QR atau kode yang dipindai</p>
            <p class="text-[11.5px] text-gray-400 mt-1">Aktifkan kamera untuk memindai stiker QR aset/ruangan, atau masukkan kode inventaris pada kolom di atas.</p>
        </div>

        <!-- Detected Item Preview -->
        <div id="scanResultCard" class="hidden rounded-2xl bg-[#F8F9FB] p-4 border border-gray-100">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span id="scanConditionBadge" class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">-</span>
                    <h3 id="scanItemName" class="text-[16px] font-bold text-gray-900 mt-2">-</h3>
                    <p id="scanItemMeta" class="text-[12px] text-gray-500 mt-0.5 tabular-nums">-</p>
                </div>
            </div>

            @php $canMonitor = auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras', 'teknisi']) ?? false; @endphp
            <div class="grid grid-cols-1 {{ $canMonitor ? 'sm:grid-cols-3' : 'sm:grid-cols-2' }} gap-2.5 mt-4">
                <a id="scanDetailUrl" href="#" class="flex items-center justify-center rounded-full bg-[#1A1A1A] py-2 px-3 text-[12px] font-medium text-white hover:bg-black transition">
                    Lihat Detail
                </a>
                @if ($canMonitor)
                    <a id="scanMonitoringUrl" href="{{ route('monitoring.index') }}" class="flex items-center justify-center rounded-full border border-gray-200 bg-white py-2 px-3 text-[12px] font-medium text-gray-800 hover:bg-gray-50 transition">
                        Cek Kondisi
                    </a>
                @endif
                @php $isStaffAdmin = auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']) ?? false; @endphp
                <a id="scanReportUrl" href="{{ $isStaffAdmin ? route('perbaikan.create') : route('pelaporan') }}" class="flex items-center justify-center rounded-full bg-[#F05A28] py-2 px-3 text-[12px] font-medium text-white hover:bg-[#DF4819] transition">
                    {{ $isStaffAdmin ? 'Buat Tiket' : 'Lapor Rusak' }}
                </a>
            </div>
        </div>

        <!-- Jalur Alternatif Tanpa QR -->
        <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="text-[12.5px] font-semibold text-gray-900">Barang belum punya stiker QR atau stiker rusak?</div>
                <p class="text-[11.5px] text-gray-500 mt-0.5">Tetap bisa melapor secara manual dengan memilih ruangan &amp; nama barang/fasilitasnya.</p>
            </div>
            <a href="{{ auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']) ? route('perbaikan.create') : route('pelaporan') }}" class="shrink-0 inline-flex items-center gap-1.5 rounded-full bg-[#1A1A1A] px-4 py-2 text-[12px] font-medium text-white hover:bg-black transition">
                <span>Lapor Tanpa QR</span>
                <x-simas.icon name="arrow-right" />
            </a>
        </div>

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
        const initialCode = @json($initialCode);
        const inputEl = document.getElementById('manualQrInput');
        const msgEl = document.getElementById('lookupMessage');
        const emptyStateEl = document.getElementById('scanEmptyState');
        const resultCardEl = document.getElementById('scanResultCard');
        const badgeEl = document.getElementById('scanConditionBadge');
        const nameEl = document.getElementById('scanItemName');
        const metaEl = document.getElementById('scanItemMeta');
        const detailUrlEl = document.getElementById('scanDetailUrl');
        const monUrlEl = document.getElementById('scanMonitoringUrl');
        const repUrlEl = document.getElementById('scanReportUrl');
        const scannerBadge = document.getElementById('scannerBadge');
        const startScanBtn = document.getElementById('startScanBtn');

        const SCAN_COOLDOWN_MS = 3000;
        const SAME_CODE_LOCK_MS = 5000;

        let qrScanner = null;
        let isCameraActive = false;
        let isLookingUp = false;
        let cooldownUntil = 0;
        let lastDecodedText = '';
        let lastDecodedAt = 0;
        let cooldownInterval = null;

        const setScannerStatus = (text, tone = 'emerald') => {
            if (!scannerBadge) return;
            scannerBadge.textContent = text;
            scannerBadge.className = 'rounded-full px-2.5 py-0.5 text-[11px] font-semibold ' + (
                tone === 'amber'
                    ? 'bg-amber-50 text-amber-700'
                    : tone === 'rose'
                        ? 'bg-rose-50 text-rose-700'
                        : 'bg-emerald-50 text-emerald-700'
            );
        };

        const startCooldownBadge = () => {
            if (cooldownInterval) {
                clearInterval(cooldownInterval);
            }
            const updateCountdown = () => {
                if (!isCameraActive) {
                    clearInterval(cooldownInterval);
                    cooldownInterval = null;
                    return;
                }
                const remainingMs = cooldownUntil - Date.now();
                if (remainingMs <= 0) {
                    clearInterval(cooldownInterval);
                    cooldownInterval = null;
                    setScannerStatus('Kamera Aktif • Siap Scan', 'emerald');
                    return;
                }
                const sec = Math.ceil(remainingMs / 1000);
                setScannerStatus(`Jeda ${sec}d sebelum scan berikutnya`, 'amber');
            };
            updateCountdown();
            cooldownInterval = setInterval(updateCountdown, 250);
        };

        const performLookup = async (rawCode) => {
            const code = (rawCode || '').trim();
            if (!code || isLookingUp) return false;

            isLookingUp = true;
            msgEl.classList.add('hidden');
            try {
                const res = await fetch(`${lookupUrl}?code=${encodeURIComponent(code)}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json().catch(() => ({}));

                if (res.status === 429) {
                    msgEl.textContent = data.message || 'Terlalu sering memindai QR. Tunggu sebentar sebelum mencoba lagi.';
                    msgEl.classList.remove('hidden');
                    return false;
                }

                if (!res.ok || !data.found) {
                    msgEl.textContent = data.message || 'Data tidak ditemukan.';
                    msgEl.classList.remove('hidden');
                    return false;
                }

                badgeEl.textContent = (data.type === 'room' ? 'Kelayakan: ' : 'Kondisi: ') + data.condition;
                nameEl.textContent = data.name;
                metaEl.textContent = `${data.code} • ${data.location}`;
                if (detailUrlEl && data.detail_url) detailUrlEl.href = data.detail_url;
                if (monUrlEl && data.monitoring_url) monUrlEl.href = data.monitoring_url;
                if (repUrlEl && data.report_url) repUrlEl.href = data.report_url;

                emptyStateEl?.classList.add('hidden');
                resultCardEl?.classList.remove('hidden');
                return true;
            } catch (err) {
                msgEl.textContent = 'Gagal menghubungi server pencarian QR.';
                msgEl.classList.remove('hidden');
                return false;
            } finally {
                isLookingUp = false;
            }
        };

        document.getElementById('lookupBtn')?.addEventListener('click', () => performLookup(inputEl.value));
        inputEl?.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                performLookup(inputEl.value);
            }
        });

        const handleCameraDecoded = async (decodedText) => {
            const cleanText = (decodedText || '').trim();
            const now = Date.now();
            if (!cleanText || isLookingUp || now < cooldownUntil) {
                return;
            }
            if (cleanText === lastDecodedText && (now - lastDecodedAt) < SAME_CODE_LOCK_MS) {
                return;
            }

            lastDecodedText = cleanText;
            lastDecodedAt = now;
            cooldownUntil = now + SCAN_COOLDOWN_MS;
            inputEl.value = cleanText;
            startCooldownBadge();

            await performLookup(cleanText);
        };

        const stopCamera = async () => {
            if (cooldownInterval) {
                clearInterval(cooldownInterval);
                cooldownInterval = null;
            }
            if (qrScanner && isCameraActive) {
                try {
                    await qrScanner.stop();
                } catch (e) {}
            }
            isCameraActive = false;
            if (startScanBtn) startScanBtn.textContent = 'Aktifkan Kamera';
            setScannerStatus('Siap Scan', 'emerald');
        };

        startScanBtn?.addEventListener('click', async () => {
            if (isCameraActive) {
                await stopCamera();
                return;
            }

            msgEl.classList.add('hidden');
            try {
                let Html5QrcodeCtor = window.Html5Qrcode;
                if (!Html5QrcodeCtor && typeof window.loadHtml5Qrcode === 'function') {
                    setScannerStatus('Memuat kamera...', 'amber');
                    Html5QrcodeCtor = await window.loadHtml5Qrcode();
                }

                if (!Html5QrcodeCtor) {
                    setScannerStatus('Kamera Tidak Tersedia', 'rose');
                    msgEl.textContent = 'Library kamera QR belum siap. Gunakan input manual.';
                    msgEl.classList.remove('hidden');
                    return;
                }

                if (!qrScanner) {
                    qrScanner = new Html5QrcodeCtor('qr-reader');
                }

                const scanConfig = { fps: 5, qrbox: { width: 220, height: 220 } };
                try {
                    await qrScanner.start({ facingMode: 'environment' }, scanConfig, handleCameraDecoded);
                } catch (envErr) {
                    const cameras = await Html5QrcodeCtor.getCameras();
                    if (!cameras || cameras.length === 0) {
                        throw envErr;
                    }
                    await qrScanner.start(cameras[0].id, scanConfig, handleCameraDecoded);
                }

                isCameraActive = true;
                startScanBtn.textContent = 'Hentikan Kamera';
                setScannerStatus('Kamera Aktif • Siap Scan', 'emerald');
            } catch (e) {
                isCameraActive = false;
                if (startScanBtn) startScanBtn.textContent = 'Aktifkan Kamera';
                setScannerStatus('Kamera Tidak Tersedia', 'rose');
                msgEl.textContent = 'Tidak dapat mengakses kamera perangkat. Gunakan input kode manual.';
                msgEl.classList.remove('hidden');
            }
        });

        window.addEventListener('beforeunload', () => {
            if (qrScanner && isCameraActive) {
                qrScanner.stop().catch(() => {});
            }
        });

        if (initialCode) {
            performLookup(initialCode);
        }
    })();
</script>

