<x-simas.app-shell title="Scan QR Aset &amp; Ruangan — SIMAS Sekolah" active-nav="aset">
    <div class="mb-5">
        <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Scan QR Code</h1>
        <p class="text-[13.5px] text-gray-500 mt-1">Arahkan kamera ke stiker QR pada barang atau pintu ruangan untuk akses cepat.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Camera Scanner Area -->
        <section class="lg:col-span-6 card-soft p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-[15px] font-semibold text-[#111827]">Pemindai Kamera</h2>
                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">Siap Scan</span>
                </div>

                <div id="qr-reader" class="w-full min-h-[280px] rounded-2xl bg-[#1A1A1A] flex flex-col items-center justify-center text-white p-6 text-center">
                    <svg class="w-12 h-12 text-[#F05A28] mb-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><rect width="10" height="10" x="7" y="7" rx="1"/></svg>
                    <p class="text-[13px] font-medium">Area Kamera Pemindai QR</p>
                    <p class="text-[11.5px] text-gray-400 mt-1">Klik tombol di bawah untuk mengaktifkan kamera perangkat.</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2.5 mt-4">
                <button type="button" id="startScanBtn" class="flex-1 rounded-full bg-[#1A1A1A] py-2.5 px-4 text-[13px] font-medium text-white hover:bg-black transition">
                    Aktifkan Kamera
                </button>
                <button type="button" id="demoScanBtn" class="rounded-full border border-gray-200 bg-white py-2.5 px-4 text-[13px] font-medium text-gray-800 hover:bg-gray-50 transition">
                    Simulasi Scan
                </button>
            </div>
        </section>

        <!-- Scan Result & Quick Actions -->
        <section class="lg:col-span-6 card-soft p-5 flex flex-col justify-between">
            <div>
                <h2 class="text-[15px] font-semibold text-[#111827] mb-3">Hasil Pemindaian &amp; Aksi Cepat</h2>

                <div class="mb-4">
                    <label class="block text-[12px] font-medium text-gray-500 mb-1.5">Atau Masukkan Kode Inventaris Manual</label>
                    <div class="flex gap-2">
                        <input id="manualQrInput" type="text" value="AST-RPL-0042" placeholder="Contoh: AST-RPL-0042" class="flex-1 rounded-full border border-gray-200 bg-[#F8F9FB] px-4 py-2 text-[13px] focus:outline-none focus:border-[#1A1A1A]" />
                        <button type="button" class="rounded-full bg-[#1A1A1A] px-4 py-2 text-[12.5px] font-medium text-white hover:bg-black">Cari</button>
                    </div>
                </div>

                <!-- Detected Item Preview -->
                <div class="rounded-2xl bg-[#F8F9FB] p-4 border border-gray-100">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">Kondisi: Baik</span>
                            <h3 class="text-[16px] font-bold text-gray-900 mt-2">Proyektor Epson EB-X500</h3>
                            <p class="text-[12px] text-gray-500 mt-0.5 tabular-nums">AST-RPL-0042 • Lab RPL 1 (Gedung A)</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 mt-4">
                        <a href="{{ route('aset.detail') }}" class="flex items-center justify-center rounded-full bg-[#1A1A1A] py-2 px-3 text-[12px] font-medium text-white hover:bg-black transition">
                            Lihat Detail
                        </a>
                        <a href="{{ route('monitoring.index') }}" class="flex items-center justify-center rounded-full border border-gray-200 bg-white py-2 px-3 text-[12px] font-medium text-gray-800 hover:bg-gray-50 transition">
                            Cek Kondisi
                        </a>
                        <a href="{{ route('pelaporan') }}" class="flex items-center justify-center rounded-full bg-[#F05A28] py-2 px-3 text-[12px] font-medium text-white hover:bg-[#DF4819] transition">
                            Lapor Rusak
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.getElementById('demoScanBtn')?.addEventListener('click', () => {
            document.getElementById('manualQrInput').value = 'AST-RPL-0042';
        });
    </script>
</x-simas.app-shell>

