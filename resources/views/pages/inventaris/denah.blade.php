<x-simas.app-shell title="Denah Ruang Interaktif | E-Sarpras" active-nav="denah">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3.5 mb-4">
        <div>
            <h1 class="text-[21px] sm:text-[28px] font-semibold tracking-tight text-[#111827] leading-tight">Denah Ruang SMKN 1 Purwokerto</h1>
            <p class="text-[12.5px] sm:text-[13.5px] text-gray-500 mt-0.5">Tata letak Gedung A–E. Status warna &amp; detail ruangan ditampilkan dari data asli database ruangan dan aset.</p>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center gap-2 w-full lg:w-auto">
            <div class="relative flex-1 sm:w-56">
                <x-simas.icon name="search" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input id="mapSearch" type="text" placeholder="Cari ruang (RPL1, BI01, UKS)..." class="h-10 w-full rounded-full border border-gray-200 bg-white pl-9 pr-4 text-[12.5px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:border-[#1A1A1A]" />
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <select id="floorFilter" class="simas-select h-10 flex-1 sm:flex-initial rounded-full px-4 text-[12.5px] font-medium">
                    <option value="all">Semua Lantai</option>
                    <option value="1">Lantai 1 (Kode I / Umum)</option>
                    <option value="2">Lantai 2 (Kode II / L.2)</option>
                </select>
                @if ($canManageRooms ?? false)
                    <form action="{{ route('lokasi.sinkron-denah') }}" method="POST" data-confirm-title="Muat Ruang Standar Denah" data-confirm="Muat seluruh gedung (A–E) dan ruangan standar sesuai denah SMKN 1 Purwokerto ke database? Status awal Belum Dicek (0 aset) dan setiap ruangan tetap dapat diedit atau dihapus." data-confirm-ok="Ya, Muat Ruang">
                        @csrf
                        <button type="submit" class="inline-flex h-10 shrink-0 items-center gap-1.5 rounded-full border border-gray-200 bg-white px-4 text-[12.5px] font-medium text-gray-800 hover:bg-gray-50 transition">
                            <x-simas.icon name="map" class="w-3.5 h-3.5 text-[#F05A28]" />
                            <span>Muat Ruang Denah</span>
                        </button>
                    </form>
                    <a href="{{ route('lokasi.index') }}" class="inline-flex h-10 shrink-0 items-center gap-1.5 rounded-full bg-[#1A1A1A] px-4 text-[12.5px] font-medium text-white hover:bg-black transition">
                        <x-simas.icon name="plus" class="w-3.5 h-3.5" />
                        <span>Kelola Ruang</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    @if ($rooms->isEmpty())
        <div class="mb-4 rounded-2xl border border-amber-200 bg-amber-50/80 px-4 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="text-[12.5px] text-amber-900">
                <strong>Belum ada data ruangan terdaftar di database.</strong>
                Semua kotak di denah saat ini berstatus <em>Belum Terdaftar</em> (bukan Layak/Rusak).
                @if ($canManageRooms ?? false)
                    Klik <strong>Muat Ruang Denah</strong> untuk mengisi struktur ruangan SMKN 1 Purwokerto secara otomatis, atau klik kotak ruangan mana pun untuk mendaftarkannya satu per satu.
                @endif
            </div>
        </div>
    @endif

    <!-- Legend Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4 px-0.5">
        <div class="flex items-center gap-3 overflow-x-auto pb-1 sm:pb-0 sm:flex-wrap text-[11px] sm:text-[11.5px] text-gray-600">
            <span class="shrink-0 flex items-center gap-1.5"><span class="h-3 w-3 rounded-sm bg-gray-50 border border-dashed border-gray-400"></span> Belum Terdaftar</span>
            <span class="shrink-0 flex items-center gap-1.5"><span class="h-3 w-3 rounded-sm bg-slate-100 border border-slate-400"></span> Belum Dicek</span>
            <span class="shrink-0 flex items-center gap-1.5"><span class="h-3 w-3 rounded-sm bg-emerald-100 border border-emerald-500"></span> Layak</span>
            <span class="shrink-0 flex items-center gap-1.5"><span class="h-3 w-3 rounded-sm bg-amber-200 border border-amber-500"></span> Perhatian</span>
            <span class="shrink-0 flex items-center gap-1.5"><span class="h-3 w-3 rounded-sm bg-rose-100 border border-rose-500"></span> Rusak Berat</span>
            <span class="shrink-0 flex items-center gap-1.5"><span class="text-[10px] font-bold text-rose-600">Tangga</span> Akses Tangga</span>
        </div>
        <span class="inline-flex items-center gap-1 text-[11px] text-gray-400 shrink-0">Utara <x-simas.icon name="arrow-up" class="w-3 h-3" /> • Jl. Dr. Soeparno No. 29 Purwokerto</span>
    </div>

    @if ($isPureTeknisi ?? false)
        <section class="card-soft p-4 mb-4">
            <div class="flex items-center justify-between gap-2 mb-2.5">
                <div class="text-[13px] font-semibold text-[#111827]">Tugas Perbaikan Saya di Lokasi</div>
                <span class="rounded-full bg-[#FFF0EB] px-2.5 py-0.5 text-[11px] font-semibold text-[#F05A28] tabular-nums">{{ ($teknisiTasks ?? collect())->count() }} tugas</span>
            </div>
            @if (($teknisiTasks ?? collect())->isNotEmpty())
                <div class="flex gap-2.5 overflow-x-auto pb-1">
                    @foreach ($teknisiTasks as $tt)
                        <div class="shrink-0 w-64 rounded-2xl bg-[#F8F9FB] border border-gray-200/80 p-3 flex flex-col justify-between gap-2">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-[10.5px] font-semibold text-[#F05A28] tabular-nums">
                                    <span>{{ $tt['ticket_code'] }}</span>
                                    <span class="text-gray-500">Lt. {{ $tt['floor'] }}</span>
                                </div>
                                <div class="text-[13px] font-semibold text-gray-900 mt-0.5 truncate">{{ $tt['room_name'] }}</div>
                                <div class="text-[11.5px] text-gray-600 truncate">{{ $tt['title'] }}</div>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <button type="button" data-focus-room="{{ $tt['room_id'] }}" class="focus-denah-room-btn flex-1 rounded-full bg-[#1A1A1A] px-3 py-1.5 text-[11px] font-medium text-white hover:bg-black transition">
                                    Tunjuk di Denah
                                </button>
                                <a href="{{ $tt['url'] }}" class="rounded-full border border-gray-200 bg-white px-3 py-1.5 text-[11px] font-medium text-gray-700 hover:bg-gray-50 transition">
                                    Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-[12px] text-gray-400">Belum ada tugas perbaikan aktif yang ditugaskan kepada Anda.</p>
            @endif
        </section>
    @endif

    @php
        $baseCell = 'map-room border text-[9.5px] leading-tight font-semibold flex items-center justify-center text-center transition cursor-pointer hover:brightness-95 rounded-[4px] px-0.5';
        $lt1 = $baseCell.' bg-gray-50/90 border-dashed border-gray-400 text-gray-600';
        $lt2 = $baseCell.' bg-gray-100/90 border-dashed border-gray-500 text-gray-700 font-bold';
        $staff = $baseCell.' bg-stone-50 border-dashed border-stone-400 text-gray-600';
        $stairCls = 'border border-gray-300 bg-gray-50 text-[8px] font-bold text-rose-600 flex items-center justify-center text-center rounded-[3px] select-none';
        $utilCls = 'border border-gray-400 bg-gray-100 text-[8.5px] font-semibold text-gray-600 flex items-center justify-center text-center rounded-[3px] select-none';
    @endphp

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
        <!-- INTERACTIVE FLOOR PLAN CANVAS (9 cols) matching official PDF layout with live DB sync -->
        <section class="xl:col-span-9 card-soft p-3 md:p-4 overflow-x-auto">
            <div id="schoolMap" class="min-w-[820px] xl:min-w-0 w-full rounded-xl border-2 border-gray-800 bg-white p-2 select-none flex flex-col gap-2">

                <!-- BAND 1: TOP LEFT (Gedung E + Lapangan Bola) & TOP RIGHT (Official Header) -->
                <div class="grid grid-cols-12 gap-1.5 items-stretch">
                    <!-- Gedung E Left Vertical Strip (cols 1-2) -->
                    <div class="col-span-2 grid grid-cols-4 gap-0.5 border border-gray-700 p-1 bg-gray-50/70">
                        <div class="col-span-2 flex flex-col gap-0.5">
                            <div class="grid grid-cols-2 gap-0.5 flex-1">
                                <button type="button" data-room="EII06" data-code="EII06" data-building="GD-E" data-type="kelas" title="EII06" data-floor="2" class="{{ $lt2 }} py-3"><span class="-rotate-90 whitespace-nowrap">EII06</span></button>
                                <button type="button" data-room="EI06" data-code="EI06" data-building="GD-E" data-type="kelas" title="EI06" data-floor="1" class="{{ $lt1 }} py-3"><span class="-rotate-90 whitespace-nowrap">EI06</span></button>
                            </div>
                            <div class="grid grid-cols-2 gap-0.5 flex-1">
                                <button type="button" data-room="EII05" data-code="EII05" data-building="GD-E" data-type="kelas" title="EII05" data-floor="2" class="{{ $lt2 }} py-3"><span class="-rotate-90 whitespace-nowrap">EII05</span></button>
                                <button type="button" data-room="EI05" data-code="EI05" data-building="GD-E" data-type="kelas" title="EI05" data-floor="1" class="{{ $lt1 }} py-3"><span class="-rotate-90 whitespace-nowrap">EI05</span></button>
                            </div>
                            <div class="{{ $stairCls }} py-0.5">Tangga</div>
                            <div class="grid grid-cols-2 gap-0.5 flex-1">
                                <button type="button" data-room="LAB PBS 2" data-code="LAB-PBS-2" data-db-key="LAB-PBS" data-building="GD-E" data-type="lab" title="LAB PBS 2" data-floor="1" class="{{ $lt1 }} py-3"><span class="-rotate-90 whitespace-nowrap text-[8px]">PBS 2</span></button>
                                <button type="button" data-room="LAB AKL 1" data-code="LAB-AKL-1" data-db-key="LAB-AKL" data-building="GD-E" data-type="lab" title="LAB AKL 1" data-floor="1" class="{{ $lt1 }} py-3"><span class="-rotate-90 whitespace-nowrap text-[8px]">AKL 1</span></button>
                            </div>
                            <div class="grid grid-cols-2 gap-0.5 flex-1">
                                <button type="button" data-room="LAB PBS 1" data-code="LAB-PBS-1" data-db-key="LAB-PBS" data-building="GD-E" data-type="lab" title="LAB PBS 1" data-floor="1" class="{{ $lt1 }} py-3"><span class="-rotate-90 whitespace-nowrap text-[8px]">PBS 1</span></button>
                                <button type="button" data-room="LAB AKL 2" data-code="LAB-AKL-2" data-db-key="LAB-AKL" data-building="GD-E" data-type="lab" title="LAB AKL 2" data-floor="1" class="{{ $lt1 }} py-3"><span class="-rotate-90 whitespace-nowrap text-[8px]">AKL 2</span></button>
                            </div>
                        </div>

                        <div class="col-span-2 grid grid-cols-2 gap-0.5">
                            <button type="button" data-room="EI04" data-code="EI04" data-building="GD-E" data-type="kelas" title="EI04" data-floor="2" class="{{ $lt2 }} py-2"><span class="-rotate-90 whitespace-nowrap">EI04</span></button>
                            <button type="button" data-room="EII4" data-code="EII4" data-building="GD-E" data-type="kelas" title="EII4" data-floor="2" class="{{ $lt2 }} py-2"><span class="-rotate-90 whitespace-nowrap">EII4</span></button>
                            <button type="button" data-room="EI03" data-code="EI03" data-building="GD-E" data-type="kelas" title="EI03" data-floor="2" class="{{ $lt2 }} py-2"><span class="-rotate-90 whitespace-nowrap">EI03</span></button>
                            <button type="button" data-room="LAB AP3" data-code="LAB-AP3" data-building="GD-E" data-type="lab" title="LAB AP3" data-floor="1" class="{{ $lt1 }} py-2"><span class="-rotate-90 whitespace-nowrap text-[8px]">AP3</span></button>
                            <button type="button" data-room="LAB AP1" data-code="LAB-AP1" data-building="GD-E" data-type="lab" title="LAB AP1" data-floor="1" class="{{ $lt1 }} py-3"><span class="-rotate-90 whitespace-nowrap text-[8px]">AP1</span></button>
                            <button type="button" data-room="LAB AP2" data-code="LAB-AP2" data-building="GD-E" data-type="lab" title="LAB AP2" data-floor="1" class="{{ $lt1 }} py-3"><span class="-rotate-90 whitespace-nowrap text-[8px]">AP2</span></button>
                        </div>
                    </div>

                    <!-- Lapangan Sepak Bola (cols 3-5) -->
                    <button type="button" data-room="Lapangan Sepak Bola" data-code="LAP-BOLA" data-building="GD-E" data-type="lainnya" data-keep-color="1" title="Lapangan Sepak Bola" data-floor="1" class="map-room col-span-3 rounded-lg border border-emerald-700 bg-emerald-600 text-white font-bold text-[12px] leading-snug flex items-center justify-center text-center p-2 hover:bg-emerald-700 transition cursor-pointer">
                        LAPANGAN<br>SEPAK BOLA
                    </button>

                    <!-- Official PDF Title Header (cols 6-12) -->
                    <div class="col-span-7 border border-gray-300 rounded-lg bg-[#FAFAFB] px-3 py-2 flex flex-col items-center justify-center text-center">
                        <div class="text-[11.5px] font-bold tracking-wide text-[#111827]">DENAH RUANG</div>
                        <div class="text-[13.5px] font-bold text-[#111827]">SMK NEGERI 1 PURWOKERTO</div>
                        <div class="text-[10px] font-semibold text-gray-600">{{ $rooms->count() }} Ruangan Terdaftar di Sistem</div>
                        <div class="text-[9.5px] text-gray-500 mt-1">Jl. Dr. Soeparno No. 29 • Telp. (0281) 637132 • Purwokerto 53111</div>
                    </div>
                </div>

                <!-- BAND 2: CONTINUOUS HORIZONTAL UPPER WING -->
                <div class="grid grid-cols-12 gap-1 border border-gray-800 p-1 bg-gray-50/60 rounded">
                    <!-- Left Extension: R. OTKP / Tangga + L2. FKK (2 cols) -->
                    <div class="col-span-2 grid grid-cols-2 gap-0.5">
                        <div class="flex flex-col gap-0.5">
                            <button type="button" data-room="R. Guru OTKP" data-code="R-GURU-OTKP" data-building="GD-E" data-type="kantor" title="R. Guru OTKP" data-floor="1" class="{{ $staff }} flex-1 py-1.5 text-[8.5px]">R. OTKP</button>
                            <div class="{{ $stairCls }} py-0.5">Tangga</div>
                        </div>
                        <button type="button" data-room="L2. Guru FKK" data-code="L2-GURU-FKK" data-building="GD-E" data-type="kantor" title="L2. Guru FKK" data-floor="2" class="{{ $lt2 }} py-2 text-[8.5px]">L2. FKK</button>
                    </div>

                    <!-- Gedung B Core Horizontal Strip (8 cols) -->
                    <div class="col-span-8 flex flex-col gap-0.5">
                        <div class="grid grid-cols-12 gap-0.5 items-stretch">
                            <!-- FM2/FM1 + BII09/BI08 (2 cols) -->
                            <div class="col-span-2 grid grid-cols-2 gap-0.5">
                                <button type="button" data-room="FM2" data-code="FM2" data-building="GD-B" data-type="kelas" title="FM2" data-floor="2" class="{{ $lt2 }} py-1.5">FM2</button>
                                <button type="button" data-room="BII09" data-code="BII09" data-building="GD-B" data-type="kelas" title="BII09" data-floor="2" class="{{ $lt2 }} py-1.5">BII09</button>
                                <button type="button" data-room="FM1" data-code="FM1" data-building="GD-B" data-type="kelas" title="FM1" data-floor="1" class="{{ $lt1 }} py-1.5">FM1</button>
                                <button type="button" data-room="BI08" data-code="BI08" data-building="GD-B" data-type="kelas" title="BI08" data-floor="1" class="{{ $lt1 }} py-1.5">BI08</button>
                            </div>

                            <!-- Tangga + TJ3/BII07/TJ2/R. TKJ/TJ3 over KeWilNas/BFS/R. AKL&PBS (5 cols) -->
                            <div class="col-span-5 flex gap-0.5">
                                <div class="{{ $stairCls }} w-4 shrink-0"><span class="-rotate-90 whitespace-nowrap">Tangga</span></div>
                                <div class="flex-1 flex flex-col gap-0.5">
                                    <div class="grid grid-cols-6 gap-0.5 flex-1">
                                        <button type="button" data-room="TJ3" data-code="TJ3" data-building="GD-B" data-type="lab" title="TJ3" data-floor="1" class="{{ $lt1 }} py-1.5">TJ3</button>
                                        <button type="button" data-room="BII07" data-code="BII07" data-building="GD-B" data-type="kelas" title="BII07" data-floor="2" class="{{ $lt2 }} py-1.5">BII07</button>
                                        <button type="button" data-room="TJ2" data-code="TJ2" data-building="GD-B" data-type="lab" title="TJ2" data-floor="1" class="{{ $lt1 }} py-1.5">TJ2</button>
                                        <button type="button" data-room="R. Guru TKJ" data-code="R-GURU-TKJ" data-building="GD-B" data-type="kantor" title="R. Guru TKJ" data-floor="1" class="{{ $staff }} py-1 text-[8px]">R. TKJ</button>
                                        <button type="button" data-room="TJ3 (Utama)" data-code="TJ3" data-db-key="TJ3" data-building="GD-B" data-type="lab" title="TJ3 (Utama)" data-floor="1" class="{{ $lt1 }} col-span-2 py-1.5">TJ3</button>
                                    </div>
                                    <div class="grid grid-cols-6 gap-0.5 flex-1">
                                        <button type="button" data-room="R. Guru KeWilNas" data-code="R-KEWILNAS" data-building="GD-B" data-type="kantor" title="R. Guru KeWilNas" data-floor="1" class="{{ $staff }} col-span-3 py-1 text-[8px]">KeWilNas</button>
                                        <button type="button" data-room="BFS" data-code="BFS" data-building="GD-B" data-type="kantor" title="BFS" data-floor="1" class="{{ $staff }} col-span-1 py-1 text-[8.5px]">BFS</button>
                                        <button type="button" data-room="R. Guru AKL&PBS" data-code="R-AKL-PBS" data-building="GD-B" data-type="kantor" title="R. Guru AKL & PBS" data-floor="1" class="{{ $staff }} col-span-2 py-1 text-[8px]">R. AKL/PBS</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Toilet + Tangga + PM3/INF/PM2/PM1 & BI04..BI01 (5 cols) -->
                            <div class="col-span-5 flex gap-0.5">
                                <div class="{{ $utilCls }} w-4 shrink-0"><span class="-rotate-90 whitespace-nowrap">Toilet</span></div>
                                <div class="{{ $stairCls }} w-4 shrink-0"><span class="-rotate-90 whitespace-nowrap">Tangga</span></div>
                                <div class="flex-1 grid grid-cols-4 gap-0.5">
                                    <button type="button" data-room="LAB PM3" data-code="LAB-PM3" data-building="GD-B" data-type="lab" title="LAB PM3" data-floor="1" class="{{ $lt1 }} py-1.5 text-[8.5px]">PM3</button>
                                    <button type="button" data-room="INF" data-code="INF" data-building="GD-B" data-type="lab" title="INF" data-floor="1" class="{{ $lt1 }} py-1.5">INF</button>
                                    <button type="button" data-room="LAB PM2" data-code="LAB-PM2" data-building="GD-B" data-type="lab" title="LAB PM2" data-floor="1" class="{{ $lt1 }} py-1.5 text-[8.5px]">PM2</button>
                                    <button type="button" data-room="PM1" data-code="PM1" data-building="GD-B" data-type="lab" title="PM1" data-floor="1" class="{{ $lt1 }} py-1.5">PM1</button>
                                    <button type="button" data-room="BI04" data-code="BI04" data-building="GD-B" data-type="kelas" title="BI04" data-floor="1" class="{{ $lt1 }} py-1.5">BI04</button>
                                    <button type="button" data-room="BI03" data-code="BI03" data-building="GD-B" data-type="kelas" title="BI03" data-floor="1" class="{{ $lt1 }} py-1.5">BI03</button>
                                    <button type="button" data-room="BI02" data-code="BI02" data-building="GD-B" data-type="kelas" title="BI02" data-floor="1" class="{{ $lt1 }} py-1.5">BI02</button>
                                    <button type="button" data-room="BI01" data-code="BI01" data-building="GD-B" data-type="kelas" title="BI01" data-floor="1" class="{{ $lt1 }} py-1.5">BI01</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Top-Right Corner: Tangga + Kantin / R. BDP + AII01 / AII02 (2 cols) -->
                    <div class="col-span-2 flex gap-0.5">
                        <div class="{{ $stairCls }} w-4 shrink-0"><span class="-rotate-90 whitespace-nowrap">Tangga</span></div>
                        <div class="flex-1 flex flex-col gap-0.5">
                            <button type="button" data-room="KANTIN" data-code="KANTIN" data-building="GD-A" data-type="lainnya" title="Kantin Sekolah" data-floor="1" class="{{ $lt1 }} flex-1 py-1 text-[8.5px]">Kantin</button>
                            <button type="button" data-room="R. Guru BDP" data-code="R-GURU-BDP" data-building="GD-A" data-type="kantor" title="R. Guru BDP" data-floor="1" class="{{ $staff }} flex-1 py-1 text-[8.5px]">R. BDP</button>
                        </div>
                        <div class="grid grid-cols-2 gap-0.5 w-14 shrink-0">
                            <button type="button" data-room="AII01" data-code="AII01" data-building="GD-A" data-type="kelas" title="AII01" data-floor="2" class="{{ $lt2 }} py-2"><span class="-rotate-90 whitespace-nowrap">AII01</span></button>
                            <button type="button" data-room="AII02" data-code="AII02" data-building="GD-A" data-type="kelas" title="AII02" data-floor="2" class="{{ $lt2 }} py-2"><span class="-rotate-90 whitespace-nowrap">AII02</span></button>
                        </div>
                    </div>
                </div>

                <!-- BAND 3: MIDDLE COURTYARD -->
                <div class="grid grid-cols-12 gap-1.5 items-stretch">
                    <!-- Left: DII07..DI04 + PERPUS (cols 1-2) -->
                    <div class="col-span-2 border border-gray-700 p-1 bg-gray-50/70 rounded flex gap-0.5">
                        <div class="w-1/2 flex flex-col gap-0.5">
                            <button type="button" data-room="DII07" data-code="DII07" data-building="GD-D" data-type="kelas" title="DII07" data-floor="2" class="{{ $lt2 }} py-2.5"><span class="-rotate-90 whitespace-nowrap">DII07</span></button>
                            <button type="button" data-room="DII06" data-code="DII06" data-building="GD-D" data-type="kelas" title="DII06" data-floor="2" class="{{ $lt2 }} py-2.5"><span class="-rotate-90 whitespace-nowrap">DII06</span></button>
                            <button type="button" data-room="DII05" data-code="DII05" data-building="GD-D" data-type="kelas" title="DII05" data-floor="2" class="{{ $lt2 }} py-2.5"><span class="-rotate-90 whitespace-nowrap">DII05</span></button>
                            <div class="{{ $stairCls }} py-0.5">Tangga</div>
                            <div class="grid grid-cols-2 gap-0.5 flex-1">
                                <button type="button" data-room="DII04" data-code="DII04" data-db-key="D04" data-building="GD-D" data-type="kelas" title="DII04" data-floor="2" class="{{ $lt2 }} py-2"><span class="-rotate-90 whitespace-nowrap text-[8px]">DII04</span></button>
                                <button type="button" data-room="DI04" data-code="DI04" data-db-key="D04" data-building="GD-D" data-type="kelas" title="DI04" data-floor="1" class="{{ $lt1 }} py-2"><span class="-rotate-90 whitespace-nowrap text-[8px]">DI04</span></button>
                            </div>
                        </div>
                        <button type="button" data-room="Perpustakaan" data-code="PERPUS" data-db-key="PERPUS" data-building="GD-D" data-type="lainnya" title="Perpustakaan" data-floor="1" class="{{ $lt1 }} w-1/2 mb-12 overflow-hidden">
                            <span class="-rotate-90 whitespace-nowrap tracking-wide text-[9.5px] font-bold">PERPUS</span>
                        </button>
                    </div>

                    <!-- Compass U + Musik / IPA / CII13 / RPL3 / CII12 / RPL2 (cols 3-4) -->
                    <div class="col-span-2 flex gap-1.5 items-center">
                        <div class="flex flex-col items-center justify-center px-1 text-[#2B6CB0]">
                            <span class="text-[13px] font-bold leading-none mb-1">U</span>
                            <svg class="w-8 h-12" viewBox="0 0 36 52" fill="#4A89DC" stroke="#1E3A8A" stroke-width="1.5">
                                <path d="M18 2 L34 20 H24 V50 H12 V20 H2 Z"/>
                            </svg>
                        </div>

                        <div class="flex-1 h-full border border-gray-700 p-1 bg-gray-50/70 rounded grid grid-cols-2 gap-0.5">
                            <button type="button" data-room="Studio Musik" data-code="STUDIO-MUSIK" data-building="GD-C" data-type="lab" title="Studio Musik" data-floor="1" class="{{ $lt1 }} py-3"><span class="-rotate-90 whitespace-nowrap">Musik</span></button>
                            <button type="button" data-room="IPA" data-code="IPA" data-building="GD-C" data-type="lab" title="Lab IPA" data-floor="1" class="{{ $lt1 }} py-3"><span class="-rotate-90 whitespace-nowrap text-[10.5px]">IPA</span></button>
                            <button type="button" data-room="CII13" data-code="CII13" data-building="GD-C" data-type="kelas" title="CII13" data-floor="2" class="{{ $lt2 }} py-3"><span class="-rotate-90 whitespace-nowrap">CII13</span></button>
                            <button type="button" data-room="RPL3" data-code="RPL3" data-building="GD-C" data-type="lab" title="Lab RPL 3" data-floor="1" class="{{ $lt1 }} py-3"><span class="-rotate-90 whitespace-nowrap">RPL3</span></button>
                            <button type="button" data-room="CII12" data-code="CII12" data-building="GD-C" data-type="kelas" title="CII12" data-floor="2" class="{{ $lt2 }} py-3"><span class="-rotate-90 whitespace-nowrap">CII12</span></button>
                            <button type="button" data-room="RPL2" data-code="RPL2" data-building="GD-C" data-type="lab" title="Lab RPL 2" data-floor="1" class="{{ $lt1 }} py-3"><span class="-rotate-90 whitespace-nowrap">RPL2</span></button>
                        </div>
                    </div>

                    <!-- Center: TAMAN SEKOLAH + MASJID RAYA SMK (cols 5-8) -->
                    <div class="col-span-4 flex flex-col gap-2 py-1">
                        <button type="button" data-room="Taman SMKN 1 Purwokerto" data-code="TAMAN-SMK" data-building="GD-C" data-type="lainnya" data-keep-color="1" title="Taman SMK Negeri 1 Purwokerto" data-floor="1" class="map-room flex-1 rounded-lg border border-emerald-700 bg-emerald-600 text-white font-bold text-[12px] leading-snug flex items-center justify-center text-center p-3 hover:bg-emerald-700 transition cursor-pointer">
                            TAMAN SEKOLAH
                        </button>
                        <button type="button" data-room="Masjid Raya SMK" data-code="MASJID-SMK" data-building="GD-C" data-type="lainnya" data-keep-color="1" title="Masjid Raya SMK" data-floor="1" class="map-room rounded-lg border-2 border-gray-800 bg-gradient-to-r from-emerald-50 to-sky-50 text-gray-900 font-bold text-[11px] py-3 px-3 flex items-center justify-center gap-3 hover:brightness-95 transition cursor-pointer">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-600 text-white">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M4 20h16M6 20V11l6-5 6 5v9M10 20v-4a2 2 0 1 1 4 0v4M12 3v3"/></svg>
                            </span>
                            <span class="text-left leading-tight">MASJID<br>RAYA SMK</span>
                        </button>
                    </div>

                    <!-- Lapangan Basket (cols 9-10) -->
                    <button type="button" data-room="Lapangan Basket" data-code="LAP-BASKET" data-building="GD-A" data-type="lainnya" data-keep-color="1" title="Lapangan Basket" data-floor="1" class="map-room col-span-2 rounded-lg border border-sky-700 bg-sky-500 text-white font-bold text-[11.5px] leading-snug flex items-center justify-center text-center p-2 my-1 hover:bg-sky-600 transition cursor-pointer">
                        LAPANGAN<br>BASKET
                    </button>

                    <!-- Gedung A East Vertical Wing (cols 11-12) -->
                    <div class="col-span-2 flex gap-0.5 border border-gray-700 p-1 bg-gray-50/70 rounded">
                        <div class="flex-1 flex flex-col gap-0.5">
                            <div class="grid grid-cols-3 gap-0.5">
                                <div class="{{ $utilCls }} row-span-2 py-2"><span class="-rotate-90 whitespace-nowrap text-[7.5px]">Dapur</span></div>
                                <div class="{{ $utilCls }} col-span-2 py-0.5 text-[8px]">G</div>
                                <div class="{{ $utilCls }} col-span-2 py-1 text-[7.5px]">TOILET</div>
                            </div>
                            <div class="grid grid-cols-2 gap-0.5">
                                <button type="button" data-room="Lab Bahasa" data-code="LAB-BHS" data-db-key="LAB-BHS" data-building="GD-A" data-type="lab" title="Lab Bahasa" data-floor="1" class="{{ $lt1 }} py-3"><span class="-rotate-90 whitespace-nowrap text-[8.5px]">BHS</span></button>
                                <button type="button" data-room="Ruang POKJA" data-code="R-POKJA" data-building="GD-A" data-type="kantor" title="Ruang POKJA" data-floor="1" class="{{ $staff }} py-3 text-[8.5px]">POKJA</button>
                            </div>
                            <div class="grid grid-cols-2 gap-0.5">
                                <div class="flex flex-col gap-0.5">
                                    <div class="{{ $stairCls }} py-0.5">Tangga</div>
                                    <button type="button" data-room="L.2 R. ICT" data-code="L2-ICT" data-building="GD-A" data-type="lab" title="L.2 R. ICT" data-floor="2" class="{{ $lt2 }} py-1.5 text-[8px]">L2. ICT</button>
                                    <button type="button" data-room="R. Prod TKJ" data-code="R-PROD-TKJ" data-building="GD-A" data-type="bengkel" title="R. Prod TKJ" data-floor="1" class="{{ $lt1 }} py-1.5 text-[8px]">Prod TKJ</button>
                                    <button type="button" data-room="AII10" data-code="AII10" data-building="GD-A" data-type="kelas" title="AII10" data-floor="2" class="{{ $lt2 }} py-1.5">AII10</button>
                                </div>
                                <div class="flex flex-col gap-0.5">
                                    <button type="button" data-room="Lobi & R. Transit" data-code="LOBI-TRANSIT" data-building="GD-A" data-type="lainnya" title="Lobi & R. Transit" data-floor="1" class="{{ $lt1 }} flex-1 py-2 text-[8.5px]">Lobi</button>
                                    <button type="button" data-room="R. KS & R. TU" data-code="R-KS-TU" data-db-key="R-KS-TU" data-building="GD-A" data-type="kantor" title="R. KS & R. TU" data-floor="1" class="{{ $staff }} flex-1 py-2 text-[8.5px]">KS &amp; TU</button>
                                </div>
                            </div>
                        </div>

                        <div class="w-6 shrink-0 flex flex-col gap-0.5">
                            <button type="button" data-room="L2. Technopark" data-code="L2-TECHNOPARK" data-building="GD-A" data-type="lab" title="L2. Technopark" data-floor="2" class="{{ $lt2 }} h-14 overflow-hidden"><span class="-rotate-90 whitespace-nowrap text-[8px]">Techno</span></button>
                            <div class="flex-1 rounded-[3px] border border-gray-400 bg-gray-200 text-gray-800 font-bold flex items-center justify-center overflow-hidden">
                                <span class="-rotate-90 whitespace-nowrap text-[8px] tracking-wide">GERBANG</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BAND 4: BOTTOM WING -->
                <div class="grid grid-cols-12 gap-1 border border-gray-800 p-1 bg-gray-50/60 rounded">
                    <!-- Gedung D Bottom (3 cols) -->
                    <div class="col-span-3 grid grid-cols-3 gap-0.5">
                        <button type="button" data-room="DI03" data-code="DI03" data-building="GD-D" data-type="kelas" title="DI03" data-floor="1" class="{{ $lt1 }} py-1.5">DI03</button>
                        <button type="button" data-room="DI02" data-code="DI02" data-building="GD-D" data-type="kelas" title="DI02" data-floor="1" class="{{ $lt1 }} py-1.5">DI02</button>
                        <button type="button" data-room="DI01" data-code="DI01" data-building="GD-D" data-type="kelas" title="DI01" data-floor="1" class="{{ $lt1 }} py-1.5">DI01</button>
                        <button type="button" data-room="DII03" data-code="DII03" data-building="GD-D" data-type="kelas" title="DII03" data-floor="2" class="{{ $lt2 }} py-1.5">DII03</button>
                        <button type="button" data-room="DII02" data-code="DII02" data-building="GD-D" data-type="kelas" title="DII02" data-floor="2" class="{{ $lt2 }} py-1.5">DII02</button>
                        <button type="button" data-room="DII01" data-code="DII01" data-building="GD-D" data-type="kelas" title="DII01" data-floor="2" class="{{ $lt2 }} py-1.5">DII01</button>
                    </div>

                    <!-- Gedung C Bottom (7 cols) -->
                    <div class="col-span-7 flex gap-0.5">
                        <div class="w-[41%] flex flex-col gap-0.5">
                            <div class="grid grid-cols-4 gap-0.5 flex-1">
                                <button type="button" data-room="RPL1" data-code="RPL1" data-building="GD-C" data-type="lab" title="Lab RPL 1" data-floor="1" class="{{ $lt1 }} py-1.5">RPL1</button>
                                <button type="button" data-room="Ruang OSIS" data-code="R-OSIS" data-building="GD-C" data-type="kantor" title="Ruang OSIS" data-floor="1" class="{{ $staff }} col-span-2 py-1.5 text-[8.5px]">OSIS</button>
                                <button type="button" data-room="R. WKS 2" data-code="R-WKS-2" data-building="GD-C" data-type="kantor" title="R. WKS 2" data-floor="1" class="{{ $staff }} py-1.5 text-[8.5px]">WKS 2</button>
                            </div>
                            <div class="grid grid-cols-4 gap-0.5 flex-1">
                                <button type="button" data-room="MM3" data-code="MM3" data-building="GD-C" data-type="lab" title="MM3" data-floor="1" class="{{ $lt1 }} py-1.5">MM3</button>
                                <button type="button" data-room="R. Guru MM" data-code="R-GURU-MM" data-building="GD-C" data-type="kantor" title="R. Guru MM" data-floor="1" class="{{ $staff }} py-1.5 text-[8.5px]">R. MM</button>
                                <button type="button" data-room="MM2" data-code="MM2" data-building="GD-C" data-type="lab" title="MM2" data-floor="1" class="{{ $lt1 }} py-1.5">MM2</button>
                                <button type="button" data-room="MM1" data-code="MM1" data-building="GD-C" data-type="lab" title="MM1" data-floor="1" class="{{ $lt1 }} py-1.5">MM1</button>
                            </div>
                        </div>

                        <div class="{{ $utilCls }} w-4 shrink-0"><span class="-rotate-90 whitespace-nowrap">Toilet</span></div>

                        <div class="flex-1 flex flex-col gap-0.5">
                            <div class="flex gap-0.5 flex-1">
                                <button type="button" data-room="UKS" data-code="UKS" data-building="GD-C" data-type="lainnya" title="UKS" data-floor="1" class="{{ $lt1 }} px-1.5 py-1.5 text-[8.5px] shrink-0">UKS</button>
                                <button type="button" data-room="CI08" data-code="CI08" data-building="GD-C" data-type="kelas" title="CI08" data-floor="1" class="{{ $lt1 }} flex-1 py-1.5">CI08</button>
                                <button type="button" data-room="CI07" data-code="CI07" data-building="GD-C" data-type="kelas" title="CI07" data-floor="1" class="{{ $lt1 }} flex-1 py-1.5">CI07</button>
                                <button type="button" data-room="R. WKS 1 / Sekretariat" data-code="R-WKS-1" data-building="GD-C" data-type="kantor" title="R. WKS 1 / Sekretariat" data-floor="1" class="{{ $staff }} flex-[1.6] py-1.5 text-[8.5px]">WKS 1</button>
                                <button type="button" data-room="CI04" data-code="CI04" data-building="GD-C" data-type="kelas" title="CI04" data-floor="1" class="{{ $lt1 }} flex-1 py-1.5">CI04</button>
                            </div>
                            <div class="grid grid-cols-7 gap-0.5 flex-1">
                                <button type="button" data-room="CII08" data-code="CII08" data-building="GD-C" data-type="kelas" title="CII08" data-floor="2" class="{{ $lt2 }} py-1.5">CII08</button>
                                <button type="button" data-room="CII07" data-code="CII07" data-building="GD-C" data-type="kelas" title="CII07" data-floor="2" class="{{ $lt2 }} py-1.5">CII07</button>
                                <button type="button" data-room="CII06" data-code="CII06" data-building="GD-C" data-type="kelas" title="CII06" data-floor="2" class="{{ $lt2 }} py-1.5">CII06</button>
                                <button type="button" data-room="CII05" data-code="CII05" data-db-key="GD-C-204" data-building="GD-C" data-type="kelas" title="CII05" data-floor="2" class="{{ $lt2 }} py-1.5">CII05</button>
                                <button type="button" data-room="R. Rohani" data-code="R-ROHANI" data-building="GD-C" data-type="lainnya" title="R. Rohani" data-floor="2" class="{{ $lt2 }} py-1.5 text-[8px]">Rohani</button>
                                <button type="button" data-room="CII03" data-code="CII03" data-building="GD-C" data-type="kelas" title="CII03" data-floor="2" class="{{ $lt2 }} py-1.5">CII03</button>
                                <button type="button" data-room="CII02" data-code="CII02" data-building="GD-C" data-type="kelas" title="CII02" data-floor="2" class="{{ $lt2 }} py-1.5">CII02</button>
                            </div>
                        </div>
                    </div>

                    <!-- Gedung A Bottom (2 cols) -->
                    <div class="col-span-2 flex gap-0.5">
                        <div class="{{ $stairCls }} w-4 shrink-0"><span class="-rotate-90 whitespace-nowrap">Tangga</span></div>
                        <div class="flex-1 flex flex-col gap-0.5">
                            <div class="grid grid-cols-3 gap-0.5 flex-1">
                                <button type="button" data-room="R. BK" data-code="R-BK" data-building="GD-A" data-type="kantor" title="Ruang BK" data-floor="1" class="{{ $staff }} py-1 text-[8.5px]">BK</button>
                                <button type="button" data-room="R. LSP" data-code="R-LSP" data-building="GD-A" data-type="kantor" title="Ruang LSP" data-floor="1" class="{{ $staff }} py-1 text-[8.5px]">LSP</button>
                                <button type="button" data-room="R. BKK" data-code="R-BKK" data-building="GD-A" data-type="kantor" title="Ruang BKK" data-floor="1" class="{{ $staff }} py-1 text-[8.5px]">BKK</button>
                            </div>
                            <button type="button" data-room="L.2 R. Workshop" data-code="L2-WORKSHOP" data-building="GD-A" data-type="bengkel" title="L.2 R. Workshop" data-floor="2" class="{{ $lt2 }} py-1.5 text-[8px]">L2. Workshop</button>
                        </div>
                    </div>
                </div>

                <!-- BAND 5: RUANGAN TAMBAHAN OTOMATIS DARI MASTER RUANGAN (/lokasi) -->
                <div id="extraRoomsSection" class="hidden border border-dashed border-gray-300 rounded-lg bg-[#F8F9FB] p-2.5">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <span class="text-[11px] font-semibold text-gray-700">Ruangan Tambahan (Di Luar Denah Utama PDF)</span>
                        <span class="text-[10.5px] text-gray-400">Otomatis muncul saat menambah kelas/ruang baru dari menu Ruangan</span>
                    </div>
                    <div id="extraRoomsGrid" class="flex flex-wrap gap-1.5"></div>
                </div>
            </div>
        </section>

        <!-- RIGHT DETAIL INSPECTOR PANEL (3 cols) -->
        <aside class="xl:col-span-3 card-soft p-5 sticky top-4">
            <div class="text-[11.5px] font-medium text-gray-400 mb-1">Detail Ruangan Terpilih</div>
            <h2 id="detailRoomName" class="text-[20px] font-bold text-[#111827] leading-snug">Pilih Ruangan</h2>
            <div class="mt-2 mb-1.5">
                <span id="detailRoomStatus" class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-3 py-1 text-[11.5px] font-semibold text-gray-600">
                    Belum Terdaftar
                </span>
            </div>
            <p id="detailRoomStatusSource" class="text-[11px] text-gray-400 mb-4">Klik salah satu ruangan pada denah.</p>

            <div class="flex flex-col gap-2.5 text-[12.5px] border-t border-gray-100 pt-3.5 mb-4">
                <div class="flex justify-between"><span class="text-gray-500">Gedung / Lantai</span><span id="detailRoomFloor" class="font-semibold text-gray-900">-</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Penanggung Jawab</span><span id="detailRoomPj" class="font-semibold text-gray-900">-</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Status Cek Ruang</span><span id="detailRoomPhysical" class="font-semibold text-gray-900">-</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Total Aset</span><span id="detailRoomAssets" class="font-semibold text-gray-900 tabular-nums">-</span></div>
                <div id="detailRoomAssetBreakdown" class="hidden text-[11px] text-gray-500 bg-[#F8F9FB] rounded-xl px-3 py-2 border border-gray-100"></div>
                <div class="flex justify-between"><span class="text-gray-500">Tiket Aktif</span><span id="detailRoomTickets" class="font-semibold text-gray-500 tabular-nums">-</span></div>
            </div>

            <div id="detailRoomTicketList" class="hidden flex-col gap-2 mb-4"></div>

            <!-- Actions when room IS registered in DB -->
            <div id="detailRegisteredActions" class="hidden flex-col gap-2">
                @if ($canManageRooms ?? false)
                    <a id="detailRoomAsetLink" href="{{ route('aset.index') }}" class="w-full text-center rounded-full bg-[#1A1A1A] py-2.5 px-4 text-[12.5px] font-medium text-white hover:bg-black transition">
                        Lihat Aset Ruangan
                    </a>
                @endif
                @if (auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras', 'teknisi']))
                    <a id="detailRoomMonitoringLink" href="{{ route('monitoring.index') }}" class="w-full text-center rounded-full border border-gray-200 bg-white py-2.5 px-4 text-[12.5px] font-medium text-gray-800 hover:bg-gray-50 transition">
                        Input Cek Kondisi
                    </a>
                @endif
                @if (! ($isPureTeknisi ?? false))
                    <a id="detailRoomReportLink" href="{{ route('pelaporan') }}" class="w-full text-center rounded-full bg-[#F05A28] py-2.5 px-4 text-[12.5px] font-medium text-white hover:bg-[#DF4819] transition">
                        Lapor Kerusakan
                    </a>
                @endif
                @if ($canManageRooms ?? false)
                    <form id="detailRoomDeleteForm" action="#" method="POST" data-confirm-title="Hapus Ruangan dari Denah" data-confirm="Yakin ingin menghapus ruangan ini?" data-confirm-ok="Ya, Hapus">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="redirect_to" value="denah.index" />
                        <button type="submit" class="w-full text-center rounded-full border border-rose-200 bg-rose-50 py-2 px-4 text-[12px] font-medium text-rose-700 hover:bg-rose-100 transition">
                            Hapus Ruangan Ini
                        </button>
                    </form>
                @endif
            </div>

            <!-- Actions when blueprint slot is NOT YET registered in DB -->
            <div id="detailUnregisteredActions" class="hidden flex-col gap-2">
                <div class="rounded-2xl bg-[#F8F9FB] border border-gray-200/80 p-3 text-[11.5px] text-gray-600 leading-relaxed">
                    Ruangan ini belum terdaftar di Master Data Lokasi sehingga belum memiliki status kelayakan maupun data aset.
                </div>
                @if ($canManageRooms ?? false)
                    <a id="detailRoomRegisterLink" href="{{ route('lokasi.index') }}" class="w-full text-center rounded-full bg-[#1A1A1A] py-2.5 px-4 text-[12.5px] font-medium text-white hover:bg-black transition">
                        Daftarkan Ruang Ini
                    </a>
                @endif
            </div>
        </aside>
    </div>

    <script>
        (function () {
            const roomMapData = @json($roomMapData);
            const nameEl = document.getElementById('detailRoomName');
            const statusEl = document.getElementById('detailRoomStatus');
            const statusSourceEl = document.getElementById('detailRoomStatusSource');
            const floorEl = document.getElementById('detailRoomFloor');
            const pjEl = document.getElementById('detailRoomPj');
            const physicalEl = document.getElementById('detailRoomPhysical');
            const assetsEl = document.getElementById('detailRoomAssets');
            const assetBreakdownEl = document.getElementById('detailRoomAssetBreakdown');
            const ticketsEl = document.getElementById('detailRoomTickets');
            const ticketListEl = document.getElementById('detailRoomTicketList');
            const registeredActions = document.getElementById('detailRegisteredActions');
            const unregisteredActions = document.getElementById('detailUnregisteredActions');
            const asetLink = document.getElementById('detailRoomAsetLink');
            const monitoringLink = document.getElementById('detailRoomMonitoringLink');
            const reportLink = document.getElementById('detailRoomReportLink');
            const deleteForm = document.getElementById('detailRoomDeleteForm');
            const registerLink = document.getElementById('detailRoomRegisterLink');

            const asetBaseUrl = @json(($canManageRooms ?? false) ? route('aset.index') : route('denah.index'));
            const monitoringBaseUrl = @json(auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras', 'teknisi']) ? route('monitoring.index') : route('denah.index'));
            const reportBaseUrl = @json(route('pelaporan'));
            const lokasiBaseUrl = @json(($canManageRooms ?? false) ? route('lokasi.index') : route('denah.index'));

            const applyDbStatusStyle = (btn, statusKey) => {
                if (btn.dataset.keepColor === '1') return;
                btn.classList.remove(
                    'bg-gray-50/90', 'bg-gray-100/90', 'bg-stone-50',
                    'border-dashed', 'border-gray-400', 'border-gray-500', 'border-stone-400',
                    'text-gray-600', 'text-gray-700',
                    'bg-slate-100', 'border-slate-400', 'text-slate-800',
                    'bg-emerald-100', 'border-emerald-500', 'text-emerald-950',
                    'bg-amber-200', 'border-amber-500', 'text-amber-950',
                    'bg-rose-100', 'border-rose-500', 'text-rose-950'
                );
                if (statusKey === 'layak') {
                    btn.classList.add('bg-emerald-100', 'border-emerald-500', 'text-emerald-950');
                } else if (statusKey === 'perlu_perhatian') {
                    btn.classList.add('bg-amber-200', 'border-amber-500', 'text-amber-950');
                } else if (statusKey === 'rusak_berat') {
                    btn.classList.add('bg-rose-100', 'border-rose-500', 'text-rose-950');
                } else {
                    btn.classList.add('bg-slate-100', 'border-slate-400', 'text-slate-800');
                }
            };

            const matchedRoomIds = new Set();

            // 1. Hydrate static blueprint room buttons strictly with live DB data (no fake fallback)
            document.querySelectorAll('.map-room').forEach(btn => {
                const codeKey = (btn.dataset.code || '').trim().toUpperCase();
                const dbKey = (btn.dataset.dbKey || '').trim().toUpperCase();
                const roomKey = (btn.dataset.room || '').trim().toUpperCase();
                const dbRoom = (codeKey && roomMapData[codeKey])
                    || (dbKey && roomMapData[dbKey])
                    || roomMapData[roomKey];

                if (dbRoom) {
                    matchedRoomIds.add(dbRoom.id);
                    btn.dataset.registered = '1';
                    btn.dataset.roomId = dbRoom.id;
                    btn.dataset.roomDisplay = dbRoom.name;
                    btn.dataset.buildingName = dbRoom.building;
                    btn.dataset.statusKey = dbRoom.status_key;
                    btn.dataset.status = dbRoom.status;
                    btn.dataset.statusSource = dbRoom.status_source;
                    btn.dataset.physicalStatus = dbRoom.physical_status;
                    btn.dataset.assets = String(dbRoom.assets);
                    btn.dataset.assetSummary = JSON.stringify(dbRoom.asset_summary || {});
                    btn.dataset.openTickets = String(dbRoom.open_tickets || 0);
                    btn.dataset.roomTickets = JSON.stringify(dbRoom.tickets || []);
                    btn.dataset.pj = dbRoom.pj;
                    btn.dataset.floor = String(dbRoom.floor);
                    btn.dataset.deleteUrl = dbRoom.delete_url || '';
                    applyDbStatusStyle(btn, dbRoom.status_key);
                } else {
                    btn.dataset.registered = '0';
                    btn.dataset.statusKey = 'unregistered';
                    btn.dataset.status = 'Belum Terdaftar';
                    btn.dataset.statusSource = 'Ruangan belum ada di Master Data Lokasi';
                }
            });

            // 2. Render any newly added DB rooms outside the PDF blueprint
            const extraSection = document.getElementById('extraRoomsSection');
            const extraGrid = document.getElementById('extraRoomsGrid');
            if (extraSection && extraGrid) {
                const uniqueExtras = new Map();
                Object.values(roomMapData).forEach(r => {
                    if (r && r.id && !matchedRoomIds.has(r.id) && !uniqueExtras.has(r.id)) {
                        uniqueExtras.set(r.id, r);
                    }
                });

                if (uniqueExtras.size > 0) {
                    extraSection.classList.remove('hidden');
                    uniqueExtras.forEach(r => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.dataset.registered = '1';
                        btn.dataset.room = `${r.code} - ${r.name}`;
                        btn.dataset.roomDisplay = r.name;
                        btn.dataset.code = r.code;
                        btn.dataset.roomId = r.id;
                        btn.dataset.floor = String(r.floor);
                        btn.dataset.buildingName = r.building;
                        btn.dataset.statusKey = r.status_key;
                        btn.dataset.status = r.status;
                        btn.dataset.statusSource = r.status_source;
                        btn.dataset.physicalStatus = r.physical_status;
                        btn.dataset.assets = String(r.assets);
                        btn.dataset.assetSummary = JSON.stringify(r.asset_summary || {});
                        btn.dataset.openTickets = String(r.open_tickets || 0);
                        btn.dataset.roomTickets = JSON.stringify(r.tickets || []);
                        btn.dataset.pj = r.pj;
                        btn.dataset.deleteUrl = r.delete_url || '';
                        btn.title = `${r.building} • Lt. ${r.floor} (${r.name})`;
                        btn.className = 'map-room border text-[10px] leading-tight font-semibold rounded-md px-2.5 py-1.5 transition cursor-pointer hover:brightness-95 bg-slate-100 border-slate-400 text-slate-800';
                        btn.textContent = `${r.code} • ${r.name} (Lt. ${r.floor})`;
                        applyDbStatusStyle(btn, r.status_key);
                        extraGrid.appendChild(btn);
                    });
                }
            }

            const rooms = document.querySelectorAll('.map-room');

            const selectRoom = (btn) => {
                rooms.forEach(r => r.classList.remove('ring-2', 'ring-[#1A1A1A]', 'ring-offset-1'));
                btn.classList.add('ring-2', 'ring-[#1A1A1A]', 'ring-offset-1');

                const isRegistered = btn.dataset.registered === '1';
                const statusKey = btn.dataset.statusKey || 'unregistered';
                const status = btn.dataset.status || 'Belum Terdaftar';

                nameEl.textContent = btn.dataset.roomDisplay || btn.dataset.room;
                statusEl.textContent = status;
                statusEl.className = 'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11.5px] font-semibold ' + (
                    statusKey === 'layak' ? 'bg-emerald-50 text-emerald-700' :
                    statusKey === 'perlu_perhatian' ? 'bg-amber-50 text-amber-700' :
                    statusKey === 'rusak_berat' ? 'bg-rose-50 text-rose-700' :
                    statusKey === 'belum_dicek' ? 'bg-slate-100 text-slate-700' :
                    'bg-gray-100 text-gray-600'
                );
                if (statusSourceEl) {
                    statusSourceEl.textContent = btn.dataset.statusSource || '';
                }

                if (!isRegistered) {
                    const bCode = btn.dataset.building || '';
                    floorEl.textContent = (bCode ? bCode + ' • ' : '') + 'Lantai ' + (btn.dataset.floor || '1');
                    pjEl.textContent = 'Belum terdaftar';
                    if (physicalEl) physicalEl.textContent = 'Ruangan belum ada';
                    assetsEl.textContent = '-';
                    if (assetBreakdownEl) assetBreakdownEl.classList.add('hidden');
                    if (ticketsEl) {
                        ticketsEl.textContent = '-';
                        ticketsEl.className = 'font-semibold text-gray-400 tabular-nums';
                    }
                    if (ticketListEl) {
                        ticketListEl.innerHTML = '';
                        ticketListEl.classList.add('hidden');
                        ticketListEl.classList.remove('flex');
                    }
                    if (registeredActions) {
                        registeredActions.classList.add('hidden');
                        registeredActions.classList.remove('flex');
                    }
                    if (unregisteredActions) {
                        unregisteredActions.classList.remove('hidden');
                        unregisteredActions.classList.add('flex');
                    }
                    if (registerLink) {
                        const params = new URLSearchParams({
                            add_room: '1',
                            code: btn.dataset.code || btn.dataset.room || '',
                            name: btn.dataset.room || '',
                            floor: btn.dataset.floor || '1',
                            type: btn.dataset.type || 'kelas',
                            building_code: btn.dataset.building || '',
                        });
                        registerLink.href = `${lokasiBaseUrl}?${params.toString()}`;
                    }
                    return;
                }

                floorEl.textContent = `${btn.dataset.buildingName || '-'} • Lt. ${btn.dataset.floor || '1'}`;
                pjEl.textContent = btn.dataset.pj || 'Belum Ditentukan';
                if (physicalEl) physicalEl.textContent = btn.dataset.physicalStatus || 'Belum Dicek';

                const assetCount = parseInt(btn.dataset.assets || '0', 10);
                assetsEl.textContent = assetCount + ' Unit';

                if (assetBreakdownEl) {
                    if (assetCount > 0) {
                        const sum = JSON.parse(btn.dataset.assetSummary || '{}');
                        assetBreakdownEl.textContent = `Aset: ${sum.baik || 0} Baik • ${sum.rusak_ringan || 0} Rusak Ringan • ${sum.rusak_berat || 0} Rusak Berat`;
                        assetBreakdownEl.classList.remove('hidden');
                    } else {
                        assetBreakdownEl.classList.add('hidden');
                    }
                }

                if (ticketsEl) {
                    const openCnt = parseInt(btn.dataset.openTickets || '0', 10);
                    ticketsEl.textContent = openCnt > 0 ? `${openCnt} Tiket Aktif` : 'Tidak ada';
                    ticketsEl.className = 'font-semibold tabular-nums ' + (openCnt > 0 ? 'text-[#F05A28]' : 'text-emerald-600');
                }

                if (ticketListEl) {
                    const tickets = JSON.parse(btn.dataset.roomTickets || '[]');
                    ticketListEl.innerHTML = '';
                    if (tickets.length > 0) {
                        ticketListEl.classList.remove('hidden');
                        ticketListEl.classList.add('flex');
                        tickets.forEach(t => {
                            const hasLink = typeof t.url === 'string' && (t.url.startsWith('/') || t.url.startsWith('http://') || t.url.startsWith('https://'));
                            const card = document.createElement(hasLink ? 'a' : 'div');
                            if (hasLink) {
                                card.href = t.url;
                            }
                            card.className = 'block rounded-xl bg-[#F8F9FB] border border-gray-200/80 p-3' + (hasLink ? ' hover:border-[#F05A28] transition' : '');
                            card.innerHTML = hasLink
                                ? `<div class="flex items-center justify-between gap-2 text-[10.5px] font-semibold"><span class="text-[#F05A28] tabular-nums"></span><span class="text-gray-500"></span></div><div class="text-[12.5px] font-semibold text-gray-900 mt-0.5 truncate"></div><div class="flex items-center justify-between gap-2 mt-1 text-[11px] text-gray-500"><span class="truncate"></span><span class="inline-flex items-center gap-1 font-semibold text-[#111827] shrink-0"><span>Lihat Detail</span><svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></span></div>`
                                : `<div class="flex items-center justify-between gap-2 text-[10.5px] font-semibold"><span class="text-[#F05A28] tabular-nums"></span><span class="text-gray-500"></span></div><div class="text-[12.5px] font-semibold text-gray-900 mt-0.5 truncate"></div><div class="flex items-center justify-between gap-2 mt-1 text-[11px] text-gray-500"><span class="truncate"></span></div>`;
                            const spans = card.querySelectorAll('span');
                            spans[0].textContent = t.code;
                            spans[1].textContent = t.status;
                            card.querySelectorAll('div')[1].textContent = t.title;
                            spans[2].textContent = t.asset;
                            ticketListEl.appendChild(card);
                        });
                    } else {
                        ticketListEl.classList.add('hidden');
                        ticketListEl.classList.remove('flex');
                    }
                }

                if (unregisteredActions) {
                    unregisteredActions.classList.add('hidden');
                    unregisteredActions.classList.remove('flex');
                }
                if (registeredActions) {
                    registeredActions.classList.remove('hidden');
                    registeredActions.classList.add('flex');
                }

                const roomId = btn.dataset.roomId;
                if (asetLink) asetLink.href = roomId ? `${asetBaseUrl}?room_id=${roomId}` : asetBaseUrl;
                if (monitoringLink) monitoringLink.href = roomId ? `${monitoringBaseUrl}?room_id=${roomId}` : monitoringBaseUrl;
                if (reportLink) reportLink.href = roomId ? `${reportBaseUrl}?room_id=${roomId}` : reportBaseUrl;
                if (deleteForm && btn.dataset.deleteUrl) {
                    deleteForm.action = btn.dataset.deleteUrl;
                    deleteForm.dataset.confirm = `Yakin ingin menghapus ruangan ${btn.dataset.roomDisplay || btn.dataset.room} dari master data & denah?`;
                    delete deleteForm.dataset.confirmed;
                }
            };

            rooms.forEach(btn => btn.addEventListener('click', () => selectRoom(btn)));

            document.querySelectorAll('.focus-denah-room-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const focusRoom = (btn.dataset.focusRoom || '').trim();
                    const target = /^\d+$/.test(focusRoom)
                        ? document.querySelector(`.map-room[data-room-id="${focusRoom}"]`)
                        : null;
                    if (target) {
                        selectRoom(target);
                        target.scrollIntoView({ behavior: 'smooth', block: 'center', inline: 'center' });
                    }
                });
            });

            const requestedRoomId = (new URLSearchParams(window.location.search).get('room_id') || '').trim();
            const targetBtn = /^\d+$/.test(requestedRoomId)
                ? document.querySelector(`.map-room[data-room-id="${requestedRoomId}"]`)
                : null;
            const firstRegisteredBtn = document.querySelector('.map-room[data-registered="1"]');
            const defaultBtn = targetBtn || firstRegisteredBtn || document.querySelector('.map-room[data-room="RPL1"]');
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
                    const haystack = `${btn.dataset.room} ${btn.dataset.code || ''} ${btn.dataset.roomDisplay || ''} ${btn.textContent}`.toLowerCase();
                    btn.style.opacity = haystack.includes(q) ? '1' : '0.25';
                });
            });
        })();
    </script>
</x-simas.app-shell>
