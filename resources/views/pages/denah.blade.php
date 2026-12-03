<x-simas.app-shell title="Denah Ruang Interaktif — SIMAS Sekolah" active-nav="denah">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Denah Ruang SMKN 1 Purwokerto</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Klik ruangan mana saja pada denah untuk melihat jumlah aset, kelayakan fisik, dan laporan kerusakan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <input id="mapSearch" type="text" placeholder="Cari ruang (mis. RPL1, BI01, Masjid)..." class="rounded-full border border-gray-200 bg-white px-4 py-2 text-[12.5px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:border-[#1A1A1A] w-60" />
            <select id="floorFilter" class="simas-select rounded-full px-4 py-2 text-[12.5px] font-medium">
                <option value="all">Semua Lantai</option>
                <option value="1">Lantai 1 (Kode I)</option>
                <option value="2">Lantai 2 (Kode II / L2)</option>
            </select>
        </div>
    </div>

    <!-- Legend Bar -->
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4 px-1">
        <div class="flex flex-wrap items-center gap-4 text-[12px] text-gray-600">
            <span class="flex items-center gap-1.5"><span class="h-3 w-3 rounded-sm bg-emerald-100 border border-emerald-400"></span> Layak</span>
            <span class="flex items-center gap-1.5"><span class="h-3 w-3 rounded-sm bg-amber-100 border border-amber-400"></span> Perlu Perhatian</span>
            <span class="flex items-center gap-1.5"><span class="h-3 w-3 rounded-sm bg-rose-100 border border-rose-400"></span> Rusak Berat</span>
            <span class="flex items-center gap-1.5"><span class="h-3 w-3 rounded-sm bg-sky-100 border border-sky-300"></span> Area Umum / Lapangan</span>
        </div>
        <span class="text-[11.5px] text-gray-400">Arah Utara ↑ • Jalan Dr. Soeparno No. 29 Purwokerto</span>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
        <!-- INTERACTIVE FLOOR PLAN CANVAS (9 cols) -->
        <section class="xl:col-span-9 card-soft p-4 md:p-5 overflow-x-auto">
            <div id="schoolMap" class="min-w-[780px] xl:min-w-0 w-full rounded-2xl border-2 border-gray-800 bg-white p-2.5 select-none">

                <!-- TOP ROW: Gedung E (Left) + Lapangan Bola + Gedung B (Center-Right) + Gedung A Top (Right) -->
                <div class="grid grid-cols-12 gap-2 mb-3">
                    <!-- Gedung E (2 cols) -->
                    <div class="col-span-2 grid grid-cols-2 gap-1 border border-gray-300 p-1 rounded-lg bg-gray-50">
                        <button type="button" data-room="EII05/06" data-floor="2" data-status="Layak" data-assets="38" data-pj="Kajur AKL" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">EII05-06</button>
                        <button type="button" data-room="EI05/06" data-floor="1" data-status="Layak" data-assets="42" data-pj="Kajur PBS" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">EI05-06</button>
                        <button type="button" data-room="LAB PBS 1-2" data-floor="1" data-status="Layak" data-assets="64" data-pj="Lab PBS" class="map-room bg-emerald-100 border border-emerald-400 text-[9.5px] font-semibold py-2 rounded">LAB PBS</button>
                        <button type="button" data-room="LAB AKL 1-2" data-floor="1" data-status="Layak" data-assets="70" data-pj="Lab AKL" class="map-room bg-emerald-100 border border-emerald-400 text-[9.5px] font-semibold py-2 rounded">LAB AKL</button>
                        <button type="button" data-room="R. Guru OTKP" data-floor="1" data-status="Layak" data-assets="24" data-pj="Kajur OTKP" class="map-room bg-emerald-100 border border-emerald-400 text-[9px] font-semibold py-1.5 rounded">R. OTKP</button>
                        <button type="button" data-room="L2. Guru FKK" data-floor="2" data-status="Perhatian" data-assets="22" data-pj="Kajur FKK" class="map-room bg-amber-100 border border-amber-400 text-[9px] font-semibold py-1.5 rounded">L2. FKK</button>
                        <button type="button" data-room="LAB AP 1-3" data-floor="1" data-status="Layak" data-assets="58" data-pj="Lab AP" class="map-room col-span-2 bg-emerald-100 border border-emerald-400 text-[9.5px] font-semibold py-1.5 rounded">LAB AP 1-3 • EI03 / EI04 / EII4</button>
                    </div>

                    <!-- Lapangan Sepak Bola (2 cols) -->
                    <button type="button" data-room="Lapangan Sepak Bola" data-floor="1" data-status="Layak" data-assets="6" data-pj="Koord. Olahraga" class="map-room col-span-2 rounded-xl bg-emerald-500 text-white font-bold text-[12px] flex items-center justify-center text-center p-2 hover:bg-emerald-600 transition">
                        LAPANGAN<br>SEPAK BOLA
                    </button>

                    <!-- Gedung B (6 cols) -->
                    <div class="col-span-6 flex flex-col gap-1 border border-gray-300 p-1.5 rounded-lg bg-gray-50">
                        <div class="grid grid-cols-9 gap-1">
                            <button type="button" data-room="FM2" data-floor="2" data-status="Layak" data-assets="36" data-pj="Wali FM2" class="map-room bg-emerald-100 border border-emerald-400 text-[10px] font-bold py-2 rounded">FM2</button>
                            <button type="button" data-room="BII09" data-floor="2" data-status="Perhatian" data-assets="38" data-pj="Wali BII09" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">BII09</button>
                            <button type="button" data-room="TJ3" data-floor="1" data-status="Layak" data-assets="40" data-pj="Kajur TKJ" class="map-room bg-emerald-100 border border-emerald-400 text-[10px] font-bold py-2 rounded">TJ3</button>
                            <button type="button" data-room="BII07" data-floor="2" data-status="Perhatian" data-assets="34" data-pj="Wali BII07" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">BII07</button>
                            <button type="button" data-room="TJ2" data-floor="1" data-status="Layak" data-assets="40" data-pj="Kajur TKJ" class="map-room bg-emerald-100 border border-emerald-400 text-[10px] font-bold py-2 rounded">TJ2</button>
                            <button type="button" data-room="R. Guru TKJ" data-floor="1" data-status="Layak" data-assets="28" data-pj="Kajur TKJ" class="map-room bg-emerald-100 border border-emerald-400 text-[9px] font-semibold py-2 rounded">R. TKJ</button>
                            <button type="button" data-room="LAB PM3" data-floor="1" data-status="Layak" data-assets="48" data-pj="Lab PM" class="map-room bg-emerald-100 border border-emerald-400 text-[9.5px] font-semibold py-2 rounded">LAB PM3</button>
                            <button type="button" data-room="INF" data-floor="1" data-status="Layak" data-assets="44" data-pj="Lab INF" class="map-room bg-emerald-100 border border-emerald-400 text-[10px] font-bold py-2 rounded">INF</button>
                            <button type="button" data-room="LAB PM2 & PM1" data-floor="1" data-status="Layak" data-assets="52" data-pj="Lab PM" class="map-room bg-emerald-100 border border-emerald-400 text-[9px] font-semibold py-2 rounded">PM1-2</button>
                        </div>
                        <div class="grid grid-cols-9 gap-1">
                            <button type="button" data-room="FM1" data-floor="1" data-status="Layak" data-assets="36" data-pj="Wali FM1" class="map-room bg-emerald-100 border border-emerald-400 text-[10px] font-bold py-2 rounded">FM1</button>
                            <button type="button" data-room="BI08" data-floor="1" data-status="Perhatian" data-assets="34" data-pj="Wali BI08" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">BI08</button>
                            <button type="button" data-room="R. Guru KeWilNas" data-floor="1" data-status="Layak" data-assets="20" data-pj="Koord. Normatif" class="map-room col-span-2 bg-emerald-100 border border-emerald-400 text-[9px] font-semibold py-2 rounded">R. Guru KeWilNas</button>
                            <button type="button" data-room="BFS & R. AKL" data-floor="1" data-status="Layak" data-assets="26" data-pj="Kajur AKL" class="map-room bg-emerald-100 border border-emerald-400 text-[9px] font-semibold py-2 rounded">BFS / AKL</button>
                            <button type="button" data-room="BI04" data-floor="1" data-status="Perhatian" data-assets="36" data-pj="Wali BI04" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">BI04</button>
                            <button type="button" data-room="BI03" data-floor="1" data-status="Layak" data-assets="36" data-pj="Wali BI03" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">BI03</button>
                            <button type="button" data-room="BI02" data-floor="1" data-status="Layak" data-assets="36" data-pj="Wali BI02" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">BI02</button>
                            <button type="button" data-room="BI01" data-floor="1" data-status="Layak" data-assets="36" data-pj="Wali BI01" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">BI01</button>
                        </div>
                    </div>

                    <!-- Gedung A Top (2 cols) -->
                    <div class="col-span-2 grid grid-cols-2 gap-1 border border-gray-300 p-1.5 rounded-lg bg-gray-50">
                        <button type="button" data-room="Kantin Sekolah" data-floor="1" data-status="Layak" data-assets="18" data-pj="Pengelola Kantin" class="map-room bg-emerald-100 border border-emerald-400 text-[10px] font-semibold py-2 rounded">KANTIN</button>
                        <button type="button" data-room="AII01 & AII02" data-floor="2" data-status="Perhatian" data-assets="44" data-pj="Wali AII" class="map-room bg-amber-100 border border-amber-400 text-[9.5px] font-bold py-2 rounded">AII01-02</button>
                        <button type="button" data-room="R. Guru BDP" data-floor="1" data-status="Layak" data-assets="22" data-pj="Kajur BDP" class="map-room bg-emerald-100 border border-emerald-400 text-[9px] font-semibold py-2 rounded">R. Guru BDP</button>
                        <button type="button" data-room="L2. Technopark" data-floor="2" data-status="Layak" data-assets="54" data-pj="Tim Technopark" class="map-room bg-amber-100 border border-amber-400 text-[9px] font-semibold py-2 rounded">L2. Techno</button>
                    </div>
                </div>

                <!-- MIDDLE ROW: Gedung D + Perpus | Studio & CII | Taman & Masjid | Lap. Basket | Gedung A & Gerbang -->
                <div class="grid grid-cols-12 gap-2 mb-3">
                    <!-- Gedung D & Perpustakaan (2 cols) -->
                    <div class="col-span-2 grid grid-cols-2 gap-1 border border-gray-300 p-1.5 rounded-lg bg-gray-50">
                        <div class="flex flex-col gap-1">
                            <button type="button" data-room="DII07" data-floor="2" data-status="Perhatian" data-assets="36" data-pj="Wali DII07" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">DII07</button>
                            <button type="button" data-room="DII06" data-floor="2" data-status="Layak" data-assets="36" data-pj="Wali DII06" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">DII06</button>
                            <button type="button" data-room="DII05" data-floor="2" data-status="Layak" data-assets="36" data-pj="Wali DII05" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">DII05</button>
                            <button type="button" data-room="DII04 & DI04" data-floor="1" data-status="Rusak Berat" data-assets="30" data-pj="Wali D04" class="map-room bg-rose-100 border border-rose-400 text-[9.5px] font-bold py-2 rounded">D04</button>
                        </div>
                        <button type="button" data-room="Perpustakaan" data-floor="1" data-status="Layak" data-assets="95" data-pj="Kepala Perpus" class="map-room bg-emerald-100 border border-emerald-400 text-[9.5px] font-bold rounded flex items-center justify-center overflow-hidden p-1">
                            <span class="-rotate-90 whitespace-nowrap tracking-wide">PERPUSTAKAAN</span>
                        </button>
                    </div>

                    <!-- Studio Musik, IPA, CII12-13, RPL2-3 (2 cols) -->
                    <div class="col-span-2 grid grid-cols-2 gap-1 border border-gray-300 p-1.5 rounded-lg bg-gray-50">
                        <button type="button" data-room="Studio Musik" data-floor="1" data-status="Layak" data-assets="28" data-pj="Guru Seni" class="map-room bg-emerald-100 border border-emerald-400 text-[10px] font-semibold py-3 rounded">Studio Musik</button>
                        <button type="button" data-room="Lab IPA" data-floor="1" data-status="Layak" data-assets="46" data-pj="Guru IPA" class="map-room bg-emerald-100 border border-emerald-400 text-[10px] font-bold py-3 rounded">Lab IPA</button>
                        <button type="button" data-room="CII13" data-floor="2" data-status="Perhatian" data-assets="38" data-pj="Wali CII13" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-3 rounded">CII13</button>
                        <button type="button" data-room="RPL3" data-floor="1" data-status="Layak" data-assets="78" data-pj="Kajur RPL" class="map-room bg-emerald-100 border border-emerald-400 text-[10px] font-bold py-3 rounded">RPL3</button>
                        <button type="button" data-room="CII12" data-floor="2" data-status="Layak" data-assets="38" data-pj="Wali CII12" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-3 rounded">CII12</button>
                        <button type="button" data-room="RPL2" data-floor="1" data-status="Layak" data-assets="82" data-pj="Kajur RPL" class="map-room bg-emerald-100 border border-emerald-400 text-[10px] font-bold py-3 rounded">RPL2</button>
                    </div>

                    <!-- Taman & Masjid Raya SMK (4 cols) -->
                    <div class="col-span-4 flex flex-col gap-2">
                        <button type="button" data-room="Taman SMKN 1 Purwokerto" data-floor="1" data-status="Layak" data-assets="12" data-pj="Tim Adiwiyata" class="map-room flex-1 rounded-xl bg-emerald-500 text-white font-bold text-[12px] flex items-center justify-center text-center p-3 hover:bg-emerald-600 transition">
                            TAMAN SMK NEGERI 1 PURWOKERTO
                        </button>
                        <button type="button" data-room="Masjid Raya SMK" data-floor="1" data-status="Layak" data-assets="34" data-pj="Rohis / Takmir" class="map-room rounded-xl bg-sky-100 border border-sky-300 text-sky-900 font-bold text-[12px] py-4 text-center hover:bg-sky-200 transition">
                            MASJID RAYA SMK
                        </button>
                    </div>

                    <!-- Lapangan Basket (2 cols) -->
                    <button type="button" data-room="Lapangan Basket" data-floor="1" data-status="Layak" data-assets="8" data-pj="Koord. Olahraga" class="map-room col-span-2 rounded-xl bg-sky-500 text-white font-bold text-[12px] flex items-center justify-center text-center p-2 hover:bg-sky-600 transition">
                        LAPANGAN<br>BASKET
                    </button>

                    <!-- Gedung A Middle + Gerbang (2 cols) -->
                    <div class="col-span-2 grid grid-cols-2 gap-1 border border-gray-300 p-1.5 rounded-lg bg-gray-50">
                        <div class="flex flex-col gap-1">
                            <button type="button" data-room="Lab Bahasa" data-floor="1" data-status="Layak" data-assets="42" data-pj="Guru Bahasa" class="map-room bg-emerald-100 border border-emerald-400 text-[9.5px] font-semibold py-2 rounded">LAB BHS</button>
                            <button type="button" data-room="L.2 R. ICT" data-floor="2" data-status="Layak" data-assets="60" data-pj="Tim ICT" class="map-room bg-emerald-100 border border-emerald-400 text-[9.5px] font-semibold py-2 rounded">L.2 ICT</button>
                            <button type="button" data-room="R. Prod TKJ" data-floor="1" data-status="Layak" data-assets="52" data-pj="Kajur TKJ" class="map-room bg-emerald-100 border border-emerald-400 text-[9.5px] font-semibold py-2 rounded">Prod TKJ</button>
                            <button type="button" data-room="AII10" data-floor="2" data-status="Perhatian" data-assets="36" data-pj="Wali AII10" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-1.5 rounded">AII10</button>
                        </div>
                        <div class="flex flex-col gap-1">
                            <button type="button" data-room="Ruang POKJA" data-floor="1" data-status="Layak" data-assets="18" data-pj="Tim POKJA" class="map-room bg-emerald-100 border border-emerald-400 text-[9.5px] font-semibold py-2 rounded">POKJA</button>
                            <button type="button" data-room="Lobi & R. Transit" data-floor="1" data-status="Layak" data-assets="24" data-pj="Resepsionis" class="map-room bg-emerald-100 border border-emerald-400 text-[9px] font-semibold py-2 rounded">Lobi</button>
                            <button type="button" data-room="R. KS & R. TU" data-floor="1" data-status="Layak" data-assets="48" data-pj="Kepala TU" class="map-room bg-amber-100 border border-amber-400 text-[9.5px] font-bold py-2 rounded">R. KS &amp; TU</button>
                            <div class="rounded bg-gray-200 text-gray-700 text-[8.5px] font-bold flex items-center justify-center text-center py-1.5">GERBANG</div>
                        </div>
                    </div>
                </div>

                <!-- BOTTOM ROW: Gedung D Bottom + Gedung C + Gedung A Bottom -->
                <div class="grid grid-cols-12 gap-2">
                    <!-- Gedung D Bottom (3 cols) -->
                    <div class="col-span-3 grid grid-cols-3 gap-1 border border-gray-300 p-1.5 rounded-lg bg-gray-50">
                        <button type="button" data-room="DI03" data-floor="1" data-status="Layak" data-assets="36" data-pj="Wali DI03" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">DI03</button>
                        <button type="button" data-room="DI02" data-floor="1" data-status="Layak" data-assets="36" data-pj="Wali DI02" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">DI02</button>
                        <button type="button" data-room="DI01" data-floor="1" data-status="Layak" data-assets="36" data-pj="Wali DI01" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">DI01</button>
                        <button type="button" data-room="DII03" data-floor="2" data-status="Layak" data-assets="36" data-pj="Wali DII03" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">DII03</button>
                        <button type="button" data-room="DII02" data-floor="2" data-status="Layak" data-assets="36" data-pj="Wali DII02" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">DII02</button>
                        <button type="button" data-room="DII01" data-floor="2" data-status="Layak" data-assets="36" data-pj="Wali DII01" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">DII01</button>
                    </div>

                    <!-- Gedung C Bottom (7 cols) -->
                    <div class="col-span-7 flex flex-col gap-1 border border-gray-300 p-1.5 rounded-lg bg-gray-50">
                        <div class="grid grid-cols-8 gap-1">
                            <button type="button" data-room="RPL1" data-floor="1" data-status="Layak" data-assets="142" data-pj="Budi Santoso, S.Kom" class="map-room bg-emerald-100 border border-emerald-400 text-[10px] font-bold py-2 rounded">RPL1</button>
                            <button type="button" data-room="Ruang OSIS" data-floor="1" data-status="Layak" data-assets="16" data-pj="Pembina OSIS" class="map-room bg-emerald-100 border border-emerald-400 text-[9.5px] font-semibold py-2 rounded">OSIS</button>
                            <button type="button" data-room="R. WKS 2" data-floor="1" data-status="Layak" data-assets="22" data-pj="Waka 2" class="map-room bg-emerald-100 border border-emerald-400 text-[9.5px] font-semibold py-2 rounded">R. WKS 2</button>
                            <button type="button" data-room="UKS" data-floor="1" data-status="Layak" data-assets="19" data-pj="Pembina UKS" class="map-room bg-emerald-100 border border-emerald-400 text-[10px] font-bold py-2 rounded">UKS</button>
                            <button type="button" data-room="CI08" data-floor="1" data-status="Perhatian" data-assets="36" data-pj="Wali CI08" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">CI08</button>
                            <button type="button" data-room="CI07" data-floor="1" data-status="Layak" data-assets="36" data-pj="Wali CI07" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">CI07</button>
                            <button type="button" data-room="R. WKS 1 / Sekretariat" data-floor="1" data-status="Layak" data-assets="30" data-pj="Waka 1" class="map-room bg-emerald-100 border border-emerald-400 text-[9px] font-semibold py-2 rounded">R. WKS 1</button>
                            <button type="button" data-room="CI04" data-floor="1" data-status="Layak" data-assets="36" data-pj="Wali CI04" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">CI04</button>
                        </div>
                        <div class="grid grid-cols-8 gap-1">
                            <button type="button" data-room="MM3 & R. Guru MM" data-floor="1" data-status="Layak" data-assets="64" data-pj="Kajur MM" class="map-room bg-emerald-100 border border-emerald-400 text-[9px] font-semibold py-2 rounded">MM3 / Guru</button>
                            <button type="button" data-room="MM2 & MM1" data-floor="1" data-status="Layak" data-assets="72" data-pj="Kajur MM" class="map-room bg-emerald-100 border border-emerald-400 text-[9.5px] font-semibold py-2 rounded">MM1-MM2</button>
                            <button type="button" data-room="CII08" data-floor="2" data-status="Layak" data-assets="36" data-pj="Wali CII08" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">CII08</button>
                            <button type="button" data-room="CII07" data-floor="2" data-status="Layak" data-assets="36" data-pj="Wali CII07" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">CII07</button>
                            <button type="button" data-room="CII06" data-floor="2" data-status="Rusak Berat" data-assets="32" data-pj="Wali CII06" class="map-room bg-rose-100 border border-rose-400 text-[10px] font-bold py-2 rounded">CII06</button>
                            <button type="button" data-room="CII05" data-floor="2" data-status="Layak" data-assets="36" data-pj="Wali CII05" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">CII05</button>
                            <button type="button" data-room="R. Rohani & CII03" data-floor="2" data-status="Layak" data-assets="28" data-pj="Guru Agama" class="map-room bg-amber-100 border border-amber-400 text-[9px] font-semibold py-2 rounded">Rohani/CII03</button>
                            <button type="button" data-room="CII02" data-floor="2" data-status="Layak" data-assets="36" data-pj="Wali CII02" class="map-room bg-amber-100 border border-amber-400 text-[10px] font-bold py-2 rounded">CII02</button>
                        </div>
                    </div>

                    <!-- Gedung A Bottom (2 cols) -->
                    <div class="col-span-2 flex flex-col gap-1 border border-gray-300 p-1.5 rounded-lg bg-gray-50">
                        <div class="grid grid-cols-3 gap-1">
                            <button type="button" data-room="R. BK" data-floor="1" data-status="Layak" data-assets="18" data-pj="Koord. BK" class="map-room bg-emerald-100 border border-emerald-400 text-[9.5px] font-semibold py-2 rounded">R. BK</button>
                            <button type="button" data-room="R. LSP" data-floor="1" data-status="Layak" data-assets="26" data-pj="Ketua LSP" class="map-room bg-emerald-100 border border-emerald-400 text-[9.5px] font-semibold py-2 rounded">R. LSP</button>
                            <button type="button" data-room="R. BKK" data-floor="1" data-status="Layak" data-assets="16" data-pj="Ketua BKK" class="map-room bg-emerald-100 border border-emerald-400 text-[9.5px] font-semibold py-2 rounded">R. BKK</button>
                        </div>
                        <button type="button" data-room="L.2 R. Workshop" data-floor="2" data-status="Perhatian" data-assets="48" data-pj="Tim Workshop" class="map-room bg-amber-100 border border-amber-400 text-[9.5px] font-semibold py-2 rounded">L.2 R. Workshop</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- RIGHT DETAIL INSPECTOR PANEL (3 cols) -->
        <aside class="xl:col-span-3 card-soft p-5 sticky top-4">
            <div class="text-[11.5px] font-medium text-gray-400 mb-1">Detail Ruangan Terpilih</div>
            <h2 id="detailRoomName" class="text-[20px] font-bold text-[#111827] leading-snug">RPL1</h2>
            <div class="mt-2 mb-4">
                <span id="detailRoomStatus" class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-[11.5px] font-semibold text-emerald-700">
                    Layak
                </span>
            </div>

            <div class="flex flex-col gap-2.5 text-[12.5px] border-t border-gray-100 pt-3.5 mb-5">
                <div class="flex justify-between"><span class="text-gray-500">Lantai</span><span id="detailRoomFloor" class="font-semibold text-gray-900">Lantai 1</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Penanggung Jawab</span><span id="detailRoomPj" class="font-semibold text-gray-900">Budi Santoso, S.Kom</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Total Aset</span><span id="detailRoomAssets" class="font-semibold text-gray-900 tabular-nums">142 Unit</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Tiket Aktif</span><span id="detailRoomTickets" class="font-semibold text-[#F05A28] tabular-nums">0 Tiket</span></div>
            </div>

            <div class="flex flex-col gap-2">
                @if (auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']))
                    <a id="detailRoomAsetLink" href="{{ route('aset.index') }}" class="w-full text-center rounded-full bg-[#1A1A1A] py-2.5 px-4 text-[12.5px] font-medium text-white hover:bg-black transition">
                        Lihat Aset Ruangan
                    </a>
                @endif
                @if (auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras', 'teknisi']))
                    <a id="detailRoomMonitoringLink" href="{{ route('monitoring.index') }}" class="w-full text-center rounded-full border border-gray-200 bg-white py-2.5 px-4 text-[12.5px] font-medium text-gray-800 hover:bg-gray-50 transition">
                        Input Cek Kondisi
                    </a>
                @endif
                <a id="detailRoomReportLink" href="{{ route('pelaporan') }}" class="w-full text-center rounded-full bg-[#F05A28] py-2.5 px-4 text-[12.5px] font-medium text-white hover:bg-[#DF4819] transition">
                    Lapor Kerusakan
                </a>
            </div>
        </aside>
    </div>

    <script>
        (function () {
            const roomMapData = @json($roomMapData);
            const rooms = document.querySelectorAll('.map-room');
            const nameEl = document.getElementById('detailRoomName');
            const statusEl = document.getElementById('detailRoomStatus');
            const floorEl = document.getElementById('detailRoomFloor');
            const pjEl = document.getElementById('detailRoomPj');
            const assetsEl = document.getElementById('detailRoomAssets');
            const ticketsEl = document.getElementById('detailRoomTickets');
            const asetLink = document.getElementById('detailRoomAsetLink');
            const monitoringLink = document.getElementById('detailRoomMonitoringLink');
            const reportLink = document.getElementById('detailRoomReportLink');

            const asetBaseUrl = @json(auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']) ? route('aset.index') : route('denah.index'));
            const monitoringBaseUrl = @json(auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras', 'teknisi']) ? route('monitoring.index') : route('denah.index'));
            const reportBaseUrl = @json(route('pelaporan'));

            // Hydrate live DB data onto matching room buttons
            rooms.forEach(btn => {
                const key = (btn.dataset.room || '').trim().toUpperCase();
                const dbRoom = roomMapData[key];
                if (dbRoom) {
                    btn.dataset.roomId = dbRoom.id;
                    btn.dataset.status = dbRoom.status;
                    btn.dataset.assets = dbRoom.assets;
                    btn.dataset.openTickets = dbRoom.open_tickets || 0;
                    btn.dataset.pj = dbRoom.pj;
                    btn.dataset.floor = dbRoom.floor;

                    if (!btn.classList.contains('bg-emerald-500') && !btn.classList.contains('bg-sky-500') && !btn.classList.contains('bg-sky-100')) {
                        btn.classList.remove('bg-emerald-100', 'border-emerald-400', 'bg-amber-100', 'border-amber-400', 'bg-rose-100', 'border-rose-400');
                        if (dbRoom.status_key === 'layak') {
                            btn.classList.add('bg-emerald-100', 'border-emerald-400');
                        } else if (dbRoom.status_key === 'perlu_perhatian') {
                            btn.classList.add('bg-amber-100', 'border-amber-400');
                        } else {
                            btn.classList.add('bg-rose-100', 'border-rose-400');
                        }
                    }
                }
            });

            const selectRoom = (btn) => {
                rooms.forEach(r => r.classList.remove('ring-2', 'ring-[#1A1A1A]', 'ring-offset-1'));
                btn.classList.add('ring-2', 'ring-[#1A1A1A]', 'ring-offset-1');

                const status = btn.dataset.status;
                nameEl.textContent = btn.dataset.room;
                floorEl.textContent = 'Lantai ' + btn.dataset.floor;
                pjEl.textContent = btn.dataset.pj;
                assetsEl.textContent = btn.dataset.assets + ' Unit';
                if (ticketsEl) {
                    const openCnt = parseInt(btn.dataset.openTickets || '0', 10);
                    ticketsEl.textContent = openCnt > 0 ? `${openCnt} Tiket Aktif` : 'Tidak ada';
                    ticketsEl.className = 'font-semibold tabular-nums ' + (openCnt > 0 ? 'text-[#F05A28]' : 'text-emerald-600');
                }

                statusEl.textContent = status;
                statusEl.className = 'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11.5px] font-semibold ' + (
                    status === 'Layak' ? 'bg-emerald-50 text-emerald-700' :
                    status === 'Perhatian' ? 'bg-amber-50 text-amber-700' :
                    'bg-rose-50 text-rose-700'
                );

                const roomId = btn.dataset.roomId;
                if (asetLink) asetLink.href = roomId ? `${asetBaseUrl}?room_id=${roomId}` : asetBaseUrl;
                if (monitoringLink) monitoringLink.href = roomId ? `${monitoringBaseUrl}?room_id=${roomId}` : monitoringBaseUrl;
                if (reportLink) reportLink.href = roomId ? `${reportBaseUrl}?room_id=${roomId}` : reportBaseUrl;
            };

            rooms.forEach(btn => btn.addEventListener('click', () => selectRoom(btn)));

            const requestedRoomId = new URLSearchParams(window.location.search).get('room_id');
            const targetBtn = requestedRoomId
                ? document.querySelector(`.map-room[data-room-id="${requestedRoomId}"]`)
                : null;
            const defaultBtn = targetBtn || document.querySelector('.map-room[data-room="RPL1"]');
            if (defaultBtn) {
                selectRoom(defaultBtn);
                if (targetBtn) {
                    defaultBtn.scrollIntoView({ behavior: 'smooth', block: 'center', inline: 'center' });
                }
            }

            document.getElementById('floorFilter').addEventListener('change', (e) => {
                const val = e.target.value;
                rooms.forEach(btn => {
                    const match = val === 'all' || btn.dataset.floor === val;
                    btn.style.opacity = match ? '1' : '0.25';
                });
            });

            document.getElementById('mapSearch').addEventListener('input', (e) => {
                const q = e.target.value.trim().toLowerCase();
                rooms.forEach(btn => {
                    if (!q) {
                        btn.style.opacity = '1';
                        return;
                    }
                    const match = btn.dataset.room.toLowerCase().includes(q);
                    btn.style.opacity = match ? '1' : '0.25';
                });
            });
        })();
    </script>
</x-simas.app-shell>
