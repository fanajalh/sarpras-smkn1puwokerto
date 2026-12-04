<x-simas.public-shell title="Papan Tiket Perbaikan — E-Sarpras" active-nav="tiket">
    <div class="flex flex-col gap-4">
        <div class="card-soft border-t-4 border-t-[#F05A28] p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3.5">
            <div class="min-w-0">
                <h1 class="text-[20px] sm:text-[26px] font-bold tracking-tight text-[#111827] leading-tight">Papan Tiket Sarpras</h1>
                <p class="text-[12.5px] text-gray-500 mt-1">Pantau laporan masuk, barang yang sedang dikerjakan, dan perbaikan selesai.</p>
            </div>
            <a href="{{ route('pelaporan') }}" class="inline-flex items-center justify-center gap-1.5 shrink-0 w-full sm:w-auto rounded-full bg-[#F05A28] px-4 py-2.5 text-[12.5px] font-semibold text-white hover:bg-[#DF4819] transition">
                <x-simas.icon name="plus" class="w-3.5 h-3.5" />
                <span>Lapor Lagi</span>
            </a>
        </div>

        @if ($newTicketNumber !== '')
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <div class="text-[12px] font-semibold text-emerald-700">Kode Tiket Anda</div>
                    <div class="text-[18px] font-bold text-emerald-900 tabular-nums">{{ $newTicketNumber }}</div>
                </div>
                <span class="rounded-full bg-white px-3 py-1 text-[11.5px] font-semibold text-emerald-700 border border-emerald-200">Status: Dilaporkan</span>
            </div>
        @endif

        <!-- Papan Global Reusable (Dilaporkan / Sedang Dikerjakan / Sukses) -->
        <x-simas.ticket-global-board
            :reported="$globalReported"
            :in-progress="$globalInProgress"
            :completed="$globalCompleted"
            :reported-count="$reportedCount"
            :in-progress-count="$inProgressCount"
            :completed-count="$completedCount"
            route-name="tiket.index"
            :link-items-to-detail="false"
            cols-class="grid-cols-1"
        />

        <!-- Filter & Daftar Tiket Global -->
        <section class="card-soft p-4 sm:p-5 flex flex-col gap-3.5">
            <div class="flex flex-col gap-2.5">
                <div class="flex items-center gap-1 overflow-x-auto max-w-full rounded-full bg-[#F8F9FB] p-1 border border-gray-100">
                    <a href="{{ route('tiket.index', ['status' => 'dilaporkan']) }}" class="shrink-0 whitespace-nowrap rounded-full px-3 py-1.5 text-[11.5px] font-medium transition {{ $status === 'dilaporkan' ? 'bg-[#1A1A1A] text-white' : 'text-gray-600' }}">Dilaporkan ({{ $reportedCount }})</a>
                    <a href="{{ route('tiket.index', ['status' => 'proses']) }}" class="shrink-0 whitespace-nowrap rounded-full px-3 py-1.5 text-[11.5px] font-medium transition {{ $status === 'proses' ? 'bg-[#1A1A1A] text-white' : 'text-gray-600' }}">Dikerjakan ({{ $inProgressCount }})</a>
                    <a href="{{ route('tiket.index', ['status' => 'selesai']) }}" class="shrink-0 whitespace-nowrap rounded-full px-3 py-1.5 text-[11.5px] font-medium transition {{ $status === 'selesai' ? 'bg-[#1A1A1A] text-white' : 'text-gray-600' }}">Sukses ({{ $completedCount }})</a>
                    <a href="{{ route('tiket.index') }}" class="shrink-0 whitespace-nowrap rounded-full px-3 py-1.5 text-[11.5px] font-medium transition {{ $status === '' ? 'bg-[#1A1A1A] text-white' : 'text-gray-600' }}">Semua ({{ $totalAllCount }})</a>
                </div>
                <form method="GET" action="{{ route('tiket.index') }}" class="flex w-full gap-1.5">
                    <input type="hidden" name="status" value="{{ $status }}" />
                    <input type="text" name="kode" value="{{ $lookupCode }}" placeholder="Cari kode / masalah..." class="flex-1 min-w-0 rounded-full border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:bg-white focus:outline-none focus:border-[#1A1A1A]" />
                    <button type="submit" class="shrink-0 rounded-full bg-[#1A1A1A] px-4 py-2 text-[12px] font-medium text-white">Cari</button>
                </form>
            </div>

            <div class="flex flex-col gap-2.5">
                @forelse ($tickets as $t)
                    <div class="rounded-2xl bg-[#F8F9FB] border border-gray-100 p-3.5 flex flex-col gap-1.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-[12px] font-bold text-gray-800 tabular-nums">{{ $t->ticket_number }} • {{ $t->reported_at?->translatedFormat('d M Y') ?? '-' }}</span>
                            <div class="flex items-center gap-1.5">
                                <x-simas.ticket-badge kind="urgency" :value="$t->urgency" />
                                <x-simas.ticket-badge kind="status" :value="$t->status" :label="$t->statusLabel()" />
                            </div>
                        </div>
                        <div class="text-[14px] font-semibold text-[#111827]">{{ $t->title }}</div>
                        <div class="text-[12px] text-gray-500">
                            {{ $t->asset ? $t->asset->inventory_code.' — '.$t->asset->name : 'Kerusakan Ruangan' }}
                            • {{ $t->room?->name ?? '-' }}
                            @if ($t->maintenanceTask)
                                • Ditangani: <span class="font-medium text-gray-700">{{ $t->maintenanceTask->assigneeDisplayName() }}</span>
                            @endif
                        </div>
                        @if ($t->maintenanceTask?->action_notes)
                            <p class="text-[12px] text-gray-600 mt-0.5">{{ $t->maintenanceTask->action_notes }}</p>
                        @endif
                    </div>
                @empty
                    <div class="rounded-2xl bg-[#F8F9FB] p-6 border border-gray-100 text-center text-[12.5px] text-gray-400">
                        Belum ada tiket yang sesuai filter.
                    </div>
                @endforelse
            </div>

            @if ($tickets->hasPages())
                <div class="pt-1">{{ $tickets->links() }}</div>
            @endif
        </section>

        @if ($myTickets->isNotEmpty())
            <section class="card-soft p-4 sm:p-5">
                <div class="text-[13.5px] font-semibold text-[#111827] mb-2.5">Laporan dari Perangkat Ini</div>
                <div class="flex flex-col gap-2">
                    @foreach ($myTickets as $my)
                        <div class="flex items-center justify-between gap-2 rounded-xl bg-[#F8F9FB] px-3.5 py-2.5 border border-gray-100 text-[12.5px]">
                            <div class="min-w-0">
                                <span class="font-bold text-gray-800 tabular-nums">{{ $my->ticket_number }}</span>
                                <span class="text-gray-600 ml-1.5 truncate">{{ $my->title }}</span>
                            </div>
                            <x-simas.ticket-badge kind="status" :value="$my->status" :label="$my->statusLabel()" />
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-simas.public-shell>
