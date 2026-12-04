<x-simas.app-shell title="{{ $status === 'dilaporkan' ? 'Laporan Masuk' : 'Tiket Kerusakan & Perbaikan' }} — E-Sarpras" active-nav="perbaikan">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">
                Tiket Kerusakan &amp; Perbaikan
            </h1>
            <p class="text-[13.5px] text-gray-500 mt-1">
                Pantau laporan masuk, barang yang sedang dikerjakan, dan perbaikan yang telah selesai.
            </p>
        </div>
        @if (! ($isPureTeknisi ?? false))
            <a href="{{ route('perbaikan.create') }}" class="inline-flex items-center gap-1.5 h-10 rounded-full bg-[#F05A28] px-5 text-[13px] font-medium text-white hover:bg-[#DF4819] transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                <span>Buat Laporan</span>
            </a>
        @endif
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
        <x-simas.kpi-card title="Tiket Darurat" :value="(string) $urgentOpenCount" trend="Urgent" :trend-up="false" subtitle="Butuh penugasan" variant="orange">
            <x-slot:icon>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
            </x-slot:icon>
        </x-simas.kpi-card>
        <x-simas.kpi-card title="Menunggu Verifikasi" :value="(string) $waitingVerifyCount" trend="Baru" :trend-up="true" subtitle="Belum diverifikasi">
            <x-slot:icon>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </x-slot:icon>
        </x-simas.kpi-card>
        <x-simas.kpi-card title="Dalam Perbaikan" :value="(string) $inProgressCount" trend="Aktif" :trend-up="true" subtitle="Dikerjakan teknisi">
            <x-slot:icon>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76Z"/></svg>
            </x-slot:icon>
        </x-simas.kpi-card>
        <x-simas.kpi-card title="Total Biaya Bulan Ini" :value="$monthlyCostCompact" trend="Aktual" :trend-up="true" subtitle="Servis & sparepart">
            <x-slot:icon>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
            </x-slot:icon>
        </x-simas.kpi-card>
    </div>

    <!-- Ringkasan Global Reusable Component -->
    <div class="mb-5">
        <x-simas.ticket-global-board
            :reported="$globalReported"
            :in-progress="$globalInProgress"
            :completed="$globalCompleted"
            :reported-count="$waitingVerifyCount"
            :in-progress-count="$activeTicketCount"
            :completed-count="$completedCount"
            route-name="perbaikan.index"
            :link-items-to-detail="true"
        />
    </div>

    <section class="card-soft p-5">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div class="flex flex-wrap items-center gap-1.5 rounded-full bg-[#F8F9FB] p-1 border border-gray-100">
                @if (! ($isPureTeknisi ?? false))
                    <a href="{{ route('laporan-masuk.index') }}" class="rounded-full px-3.5 py-1.5 text-[12px] font-medium transition {{ $status === 'dilaporkan' ? 'bg-[#1A1A1A] text-white' : 'text-gray-600 hover:text-gray-900' }}">
                        Dilaporkan ({{ $waitingVerifyCount }})
                    </a>
                @endif
                <a href="{{ route('perbaikan.index', ['status' => 'proses']) }}" class="rounded-full px-3.5 py-1.5 text-[12px] font-medium transition {{ $status === 'proses' ? 'bg-[#1A1A1A] text-white' : 'text-gray-600 hover:text-gray-900' }}">
                    Sedang Dikerjakan ({{ $activeTicketCount }})
                </a>
                <a href="{{ route('perbaikan.index', ['status' => 'selesai']) }}" class="rounded-full px-3.5 py-1.5 text-[12px] font-medium transition {{ $status === 'selesai' ? 'bg-[#1A1A1A] text-white' : 'text-gray-600 hover:text-gray-900' }}">
                    Sukses ({{ $completedCount }})
                </a>
                <a href="{{ route('perbaikan.index', ['status' => 'ditolak']) }}" class="rounded-full px-3.5 py-1.5 text-[12px] font-medium transition {{ $status === 'ditolak' ? 'bg-[#1A1A1A] text-white' : 'text-gray-600 hover:text-gray-900' }}">
                    Ditolak ({{ $rejectedCount }})
                </a>
                <a href="{{ route('perbaikan.index') }}" class="rounded-full px-3.5 py-1.5 text-[12px] font-medium transition {{ $status === '' ? 'bg-[#1A1A1A] text-white' : 'text-gray-600 hover:text-gray-900' }}">
                    Semua ({{ $allTicketsCount }})
                </a>
            </div>
            <form method="GET" action="{{ route('perbaikan.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="status" value="{{ $status }}" />
                <div class="relative">
                    <svg class="w-3.5 h-3.5 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode tiket atau pelapor..." class="h-9 rounded-full border border-gray-200 bg-[#F8F9FB] pl-9 pr-4 text-[12px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:border-[#1A1A1A] w-56 sm:w-64" />
                </div>
                <button type="submit" class="inline-flex items-center justify-center h-9 rounded-full bg-[#1A1A1A] px-4 text-[12px] font-medium text-white hover:bg-black transition">Cari</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8F9FB] text-[11.5px] font-medium text-gray-500">
                        <th class="py-3 pl-4 pr-3 rounded-l-xl">Kode Tiket</th>
                        <th class="py-3 px-3">Keluhan / Aset</th>
                        <th class="py-3 px-3">Pelapor</th>
                        <th class="py-3 px-3">Urgensi</th>
                        <th class="py-3 px-3">Teknisi / Vendor</th>
                        <th class="py-3 px-3">Biaya</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 pr-4 rounded-r-xl text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-[12.5px]">
                    @forelse ($tickets as $t)
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3.5 pl-4 pr-3 font-semibold text-gray-900 tabular-nums whitespace-nowrap">{{ $t->ticket_number }}</td>
                            <td class="py-3.5 px-3">
                                <div class="font-medium text-gray-900">{{ $t->title }}</div>
                                <div class="text-[11px] text-gray-500 mt-0.5">
                                    {{ $t->asset ? $t->asset->inventory_code.' • '.$t->asset->name : ($t->room?->name ?? 'Kerusakan Ruangan') }}
                                </div>
                            </td>
                            <td class="py-3.5 px-3 text-gray-600 whitespace-nowrap">{{ $t->reporterDisplayName() }}</td>
                            <td class="py-3.5 px-3"><x-simas.ticket-badge kind="urgency" :value="$t->urgency" /></td>
                            <td class="py-3.5 px-3 text-gray-700 whitespace-nowrap">{{ $t->maintenanceTask?->assigneeDisplayName() ?? 'Belum Ditugaskan' }}</td>
                            <td class="py-3.5 px-3 font-medium text-gray-800 tabular-nums whitespace-nowrap">{{ \App\Support\SimasFormat::rupiah($t->maintenanceTask?->total_cost ?? 0) }}</td>
                            <td class="py-3.5 px-3"><x-simas.ticket-badge kind="status" :value="$t->status" :label="$t->statusLabel()" /></td>
                            <td class="py-3.5 pr-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('perbaikan.show', $t) }}" class="inline-flex items-center justify-center h-7 rounded-full border border-gray-200 bg-white px-3 text-[11px] font-medium text-gray-700 hover:bg-gray-50">Detail</a>
                                    @if (! ($isPureTeknisi ?? false))
                                        <button
                                            type="button"
                                            data-modal-open="modalKelolaTiket"
                                            data-manage-url="{{ route('perbaikan.manage', $t) }}"
                                            data-ticket-title="{{ $t->ticket_number }} — {{ $t->title }}"
                                            data-ticket-status="{{ $t->status === 'dilaporkan' ? 'dalam_perbaikan' : $t->status }}"
                                            data-ticket-cost="{{ (int) ($t->maintenanceTask?->total_cost ?? 0) }}"
                                            class="manage-ticket-btn inline-flex items-center justify-center h-7 rounded-full {{ $t->status === 'dilaporkan' ? 'bg-[#F05A28] hover:bg-[#DF4819]' : 'bg-[#1A1A1A] hover:bg-black' }} px-3.5 text-[11px] font-medium text-white"
                                        >
                                            {{ $t->status === 'dilaporkan' ? 'Review & Buat Tiket' : 'Kelola' }}
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-gray-400">Belum ada tiket perbaikan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($tickets->hasPages())
            <div class="mt-4">{{ $tickets->links() }}</div>
        @endif
    </section>

    <x-simas.modal id="modalKelolaTiket" title="Penugasan & Progres Perbaikan" subtitle="Tugaskan teknisi atau perbarui rincian biaya servis">
        <form id="manageTicketForm" action="#" method="POST" class="flex flex-col gap-3.5">
            @csrf
            <div id="manageTicketBadge" class="rounded-xl bg-[#F8F9FB] px-3.5 py-2 text-[12px] font-semibold text-gray-800 border border-gray-100"></div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Status Tiket</label>
                    <select id="manageStatus" name="status" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option value="diverifikasi">Diverifikasi</option>
                        <option value="dalam_perbaikan">Dalam Perbaikan</option>
                        <option value="selesai">Selesai</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Teknisi / Vendor</label>
                    <select name="assignee" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        @foreach ($technicians as $tech)
                            <option value="tech:{{ $tech->id }}">{{ $tech->name }} (Teknisi Internal)</option>
                        @endforeach
                        <option value="vendor:CV Mitra Servis">CV Mitra Servis (Vendor)</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Target Selesai</label>
                    <input type="date" name="due_date" value="{{ now()->addDays(3)->format('Y-m-d') }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Total Biaya (Rp)</label>
                    <input id="manageCost" type="text" data-rupiah-input name="total_cost" placeholder="450.000" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Catatan Tindakan / Sparepart</label>
                <textarea rows="2" name="action_notes" placeholder="Ganti kapasitor &amp; bersihkan saluran pembuangan..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Progres</button>
            </div>
        </form>
    </x-simas.modal>

    <script>
        document.querySelectorAll('.manage-ticket-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('manageTicketForm').action = btn.dataset.manageUrl;
                document.getElementById('manageTicketBadge').textContent = btn.dataset.ticketTitle;
                document.getElementById('manageStatus').value = btn.dataset.ticketStatus;
                document.getElementById('manageCost').value = btn.dataset.ticketCost;
            });
        });

        (function () {
            const roomSelect = document.getElementById('reportRoomSelect');
            const assetSelect = document.getElementById('reportAssetSelect');
            if (!roomSelect || !assetSelect) return;

            const allAssetOptions = Array.from(assetSelect.querySelectorAll('option[data-room-id]'));

            const syncAssets = () => {
                const roomId = roomSelect.value;
                assetSelect.innerHTML = '';

                if (!roomId) {
                    assetSelect.disabled = true;
                    assetSelect.add(new Option('Pilih ruangan terlebih dahulu', ''));
                    return;
                }

                assetSelect.disabled = false;
                const matched = allAssetOptions.filter(opt => opt.dataset.roomId === roomId);
                const defaultLabel = matched.length > 0
                    ? `Pilih Aset (${matched.length} tersedia) / Fisik Ruang`
                    : 'Tidak ada aset (Lapor Fisik Ruangan)';
                assetSelect.add(new Option(defaultLabel, ''));
                matched.forEach(opt => assetSelect.add(opt.cloneNode(true)));
                assetSelect.selectedIndex = 0;
                assetSelect.dispatchEvent(new Event('change'));
            };

            roomSelect.addEventListener('change', syncAssets);
            syncAssets();
        })();
    </script>
</x-simas.app-shell>
