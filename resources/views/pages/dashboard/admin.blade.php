<x-simas.app-shell title="Dashboard | E-Sarpras" active-nav="overview">
    <!-- Hero Greeting -->
    <div class="mb-5">
        <h1 class="text-[28px] md:text-[32px] font-semibold tracking-tight text-[#111827] leading-tight">
            Selamat datang, {{ auth()->user()->name ?? 'Pengguna' }}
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
                    <form method="GET" action="{{ route('dashboard') }}">
                        <select name="year" onchange="this.form.submit()" class="simas-select rounded-full px-3 py-1 text-[11.5px] font-medium">
                            @foreach ($years as $yr)
                                <option value="{{ $yr }}" @selected($selectedYear === (int) $yr)>{{ $yr }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="text-[28px] md:text-[30px] font-bold tracking-tight text-[#111827] tabular-nums leading-snug">
                    {{ $totalAssetValueFormatted }}
                </div>
                <div class="flex items-center gap-1.5 mt-1 mb-4">
                    <span class="inline-flex items-center gap-0.5 rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-600">Aktif</span>
                    <span class="text-[11.5px] text-gray-400">perolehan s.d. {{ $selectedYear }}</span>
                </div>

                @if (auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']))
                    <div class="grid grid-cols-2 gap-2.5 mb-5">
                        <a href="{{ route('aset.create') }}" class="flex items-center justify-center gap-1.5 rounded-full bg-[#1A1A1A] py-2.5 px-4 text-[13px] font-medium text-white hover:bg-black transition">
                            <x-simas.icon name="plus" />
                            <span>Input Aset</span>
                        </a>
                        <button type="button" data-modal-open="modalMutasiBeranda" class="flex items-center justify-center gap-2 rounded-full border border-gray-200 bg-[#F8F9FB] py-2.5 px-4 text-[13px] font-medium text-gray-800 hover:bg-gray-100 transition">
                            Mutasi
                        </button>
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-2.5 mb-5">
                        <a href="{{ route('laporan.index') }}" class="flex items-center justify-center gap-2 rounded-full bg-[#1A1A1A] py-2.5 px-4 text-[13px] font-medium text-white hover:bg-black transition">
                            Laporan KIB
                        </a>
                        <a href="{{ route('anggaran.index') }}" class="flex items-center justify-center gap-2 rounded-full border border-gray-200 bg-[#F8F9FB] py-2.5 px-4 text-[13px] font-medium text-gray-800 hover:bg-gray-100 transition">
                            Anggaran
                        </a>
                    </div>
                @endif
            </div>

            <div class="rounded-2xl bg-[#F8F9FB] p-3.5 border border-gray-100">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[12px] font-semibold text-gray-800">Alur Laporan &amp; Tiket Teknisi</span>
                    <a href="{{ route('laporan-masuk.index') }}" class="rounded-full bg-white border border-gray-200 px-2.5 py-0.5 text-[11px] font-medium text-gray-700 hover:bg-gray-50 transition">
                        Laporan Masuk
                    </a>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <a href="{{ route('perbaikan.index', ['status' => 'dilaporkan']) }}" class="rounded-xl bg-white p-2.5 border border-gray-100 hover:border-gray-300 transition">
                        <div class="text-[10.5px] font-medium text-gray-500">Tiket</div>
                        <div class="text-[18px] font-bold text-[#F05A28] tabular-nums mt-0.5">{{ $waitingReviewCount }}</div>
                    </a>
                    <a href="{{ route('perbaikan.index', ['status' => 'proses']) }}" class="rounded-xl bg-white p-2.5 border border-gray-100 hover:border-gray-300 transition">
                        <div class="text-[10.5px] font-medium text-gray-500">Dikerjakan</div>
                        <div class="text-[18px] font-bold text-gray-900 tabular-nums mt-0.5">{{ $inProgressFlowCount }}</div>
                    </a>
                    <a href="{{ route('perbaikan.index', ['status' => 'selesai']) }}" class="rounded-xl bg-white p-2.5 border border-gray-100 hover:border-gray-300 transition">
                        <div class="text-[10.5px] font-medium text-gray-500">Sukses</div>
                        <div class="text-[18px] font-bold text-emerald-600 tabular-nums mt-0.5">{{ $completedTotalCount }}</div>
                    </a>
                </div>
            </div>
        </section>

        <!-- Col 2: 2x2 KPI Grid -->
        <section class="lg:col-span-4 grid grid-cols-2 gap-3.5">
            <x-simas.kpi-card
                title="Aset Kondisi Baik"
                :value="$baikCount"
                :trend="$totalActiveAssets > 0 ? $baikPercent.'%' : '0%'"
                :trend-up="$totalActiveAssets > 0"
                :subtitle="$totalActiveAssets > 0 ? 'Dari '.$totalActiveAssetsFormatted.' aset aktif' : 'Belum ada aset diinput'"
                variant="orange"
            >
                <x-slot:icon>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                </x-slot:icon>
            </x-simas.kpi-card>

            <x-simas.kpi-card title="Rusak Ringan" :value="$rusakRinganCount" trend="Cek" :trend-up="false" subtitle="Perlu servis">
                <x-slot:icon>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76Z"/></svg>
                </x-slot:icon>
            </x-simas.kpi-card>

            <x-simas.kpi-card title="Rusak Berat" :value="$rusakBeratCount" trend="Prioritas" :trend-up="false" subtitle="Butuh penggantian">
                <x-slot:icon>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                </x-slot:icon>
            </x-simas.kpi-card>

            <x-simas.kpi-card
                title="Ruangan Layak"
                :value="$layakRoomsCount"
                :trend="$totalActiveRoomsCount > 0 ? $layakRoomPercent.'%' : '0%'"
                :trend-up="$totalActiveRoomsCount > 0"
                :subtitle="$totalActiveRoomsCount > 0 ? 'Dari '.$totalActiveRooms.' ruang aktif' : 'Belum ada ruang aktif'"
            >
                <x-slot:icon>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                </x-slot:icon>
            </x-simas.kpi-card>
        </section>

        <!-- Col 3: Stacked Chart -->
        <x-simas.stacked-chart class="lg:col-span-4" :series="$chartSeries" :max-value="$chartMax" />
    </div>

    <!-- Row 2: Asymmetric Bento -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <div class="lg:col-span-4 flex flex-col gap-4">
            <x-simas.budget-progress
                :used-label="$budgetUsedLabel"
                :total-label="$budgetTotalLabel"
                :percent="$budgetPercent"
            />

            <section class="card-soft p-5 flex-1">
                <div class="flex items-center justify-between gap-2 mb-3.5">
                    <div>
                        <h2 class="text-[14px] font-semibold text-[#111827]">Laporan Masuk Warga Sekolah</h2>
                        <p class="text-[11px] text-gray-400 mt-0.5">Review laporan siswa/guru lalu buat tiket teknisi</p>
                    </div>
                    <a href="{{ route('laporan-masuk.index') }}" class="shrink-0 rounded-full bg-[#F3F4F6] px-3 py-1 text-[11.5px] font-medium text-gray-700 hover:bg-gray-200 transition">
                        Lihat Semua
                    </a>
                </div>

                <div class="flex flex-col gap-2.5">
                    @forelse ($pendingReports as $rep)
                        <div class="rounded-2xl bg-[#F8F9FB] border border-gray-100 p-3.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-semibold text-gray-500 tabular-nums truncate">{{ $rep->ticket_number }} • {{ $rep->room?->name ?? '-' }}</span>
                                <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $rep->status === 'dilaporkan' ? 'bg-rose-50 text-rose-700' : 'bg-sky-50 text-sky-700' }}">
                                    {{ $rep->status === 'dilaporkan' ? 'Perlu Review' : 'Siap Tiket' }}
                                </span>
                            </div>
                            <div class="text-[12.5px] font-semibold text-gray-900 mt-1 truncate">{{ $rep->title }}</div>
                            <div class="flex items-center justify-between gap-2 mt-2">
                                <span class="text-[11px] text-gray-500 truncate">{{ $rep->reporterDisplayName() }}</span>
                                @if (auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']))
                                    <button
                                        type="button"
                                        data-modal-open="modalReviewLaporan"
                                        data-manage-url="{{ route('perbaikan.manage', $rep) }}"
                                        data-ticket-title="{{ $rep->ticket_number }} - {{ $rep->title }}"
                                        data-ticket-reporter="{{ $rep->reporterDisplayName() }} • {{ $rep->room?->name ?? '-' }}"
                                        data-ticket-desc="{{ $rep->description }}"
                                        class="shrink-0 rounded-full bg-[#1A1A1A] px-3 py-1 text-[11px] font-medium text-white hover:bg-black transition"
                                    >
                                        Tinjau
                                    </button>
                                @else
                                    <a href="{{ route('perbaikan.show', $rep) }}" class="shrink-0 rounded-full border border-gray-200 bg-white px-3 py-1 text-[11px] font-medium text-gray-700 hover:bg-gray-50">Detail</a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl bg-[#F8F9FB] border border-gray-100 p-4 text-center text-[12px] text-gray-400">
                            Semua laporan masuk sudah ditinjau &amp; ditugaskan ke teknisi.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        <x-simas.activity-table class="lg:col-span-8" :rows="$recentRows" :search="$search" />
    </div>

    @if (auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']))
        <!-- Modal Mutasi Aset dari Beranda -->
        <x-simas.modal id="modalMutasiBeranda" title="Mutasi / Pindah Ruangan Aset" subtitle="Jejak perpindahan ruangan akan tercatat di riwayat aset">
            <form action="{{ route('aset.mutasi') }}" method="POST" class="flex flex-col gap-3.5">
                @csrf
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Pilih Aset</label>
                    <select name="asset_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        <option value="">{{ $allAssets->isEmpty() ? 'Belum ada aset terdaftar' : 'Pilih Aset' }}</option>
                        @foreach ($allAssets as $item)
                            <option value="{{ $item->id }}">{{ $item->inventory_code }} - {{ $item->name }} ({{ $item->room?->name ?? '-' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Ruangan Tujuan</label>
                        <select name="to_room_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                            <option value="">{{ $rooms->isEmpty() ? 'Belum ada ruangan' : 'Pilih Ruangan' }}</option>
                            @foreach ($rooms as $r)
                                <option value="{{ $r->id }}">{{ $r->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Tanggal Mutasi</label>
                        <input type="date" name="mutation_date" value="{{ date('Y-m-d') }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                    </div>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Penerima di Ruangan Tujuan</label>
                    <select name="received_by" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option value="">Opsional</option>
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Alasan Mutasi</label>
                    <textarea rows="2" name="reason" placeholder="Dipindah untuk kebutuhan ujian praktik jurusan..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Proses Mutasi</button>
                </div>
            </form>
        </x-simas.modal>

        <!-- Modal Review Laporan & Buat Tiket ke Teknisi -->
        <x-simas.modal id="modalReviewLaporan" title="Review Laporan &amp; Buat Tiket Teknisi" subtitle="Tinjau aduan masuk lalu tugaskan ke teknisi untuk ditangani">
            <form id="reviewLaporanForm" action="#" method="POST" class="flex flex-col gap-3.5">
                @csrf
                <div class="rounded-2xl bg-[#F8F9FB] border border-gray-100 p-3.5">
                    <div id="reviewTicketTitle" class="text-[13px] font-semibold text-gray-900">-</div>
                    <div id="reviewTicketReporter" class="text-[11.5px] text-gray-500 mt-0.5">-</div>
                    <p id="reviewTicketDesc" class="text-[12px] text-gray-600 mt-2"></p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Keputusan Admin</label>
                        <select name="status" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                            <option value="dalam_perbaikan" selected>Terbitkan Tiket ke Teknisi</option>
                            <option value="diverifikasi">Verifikasi Saja (Antre)</option>
                            <option value="ditolak">Tolak Laporan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Tugaskan Teknisi / Vendor</label>
                        <select name="assignee" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                            @foreach ($technicians as $tech)
                                <option value="tech:{{ $tech->id }}">{{ $tech->name }} (Teknisi Internal)</option>
                            @endforeach
                            <option value="vendor:CV Mitra Servis">CV Mitra Servis (Vendor Luar)</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Target Selesai</label>
                        <input type="date" name="due_date" value="{{ now()->addDays(2)->format('Y-m-d') }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px]" />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Estimasi Biaya (Rp)</label>
                        <input type="text" data-rupiah-input name="total_cost" value="0" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px]" />
                    </div>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Instruksi Kerja / Catatan Review</label>
                    <textarea rows="2" name="action_notes" placeholder="Catatan instruksi untuk teknisi atau alasan penolakan..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="rounded-full bg-[#F05A28] px-5 py-2 text-[12.5px] font-semibold text-white hover:bg-[#DF4819]">Simpan &amp; Buat Tiket</button>
                </div>
            </form>
        </x-simas.modal>

        <script>
            (function () {
                document.querySelectorAll('[data-modal-open="modalReviewLaporan"]').forEach(btn => {
                    btn.addEventListener('click', () => {
                        document.getElementById('reviewLaporanForm').action = btn.dataset.manageUrl;
                        document.getElementById('reviewTicketTitle').textContent = btn.dataset.ticketTitle;
                        document.getElementById('reviewTicketReporter').textContent = btn.dataset.ticketReporter;
                        document.getElementById('reviewTicketDesc').textContent = btn.dataset.ticketDesc;
                    });
                });
            })();
        </script>
    @endif
</x-simas.app-shell>
