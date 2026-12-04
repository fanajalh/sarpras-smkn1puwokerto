<x-simas.app-shell title="Dashboard Teknisi — E-Sarpras" active-nav="overview">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-[21px] sm:text-[28px] font-semibold tracking-tight text-[#111827] leading-tight">Tugas Teknisi</h1>
            <p class="text-[12.5px] sm:text-[13.5px] text-gray-500 mt-0.5">Daftar perbaikan aktif &amp; update progres cepat.</p>
        </div>
        <div class="flex items-center gap-2 w-full sm:w-auto">
            <div class="relative flex-1 sm:w-56">
                <x-simas.icon name="search" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input id="teknisiTaskSearch" type="search" placeholder="Cari tiket, aset, ruang..." class="h-10 w-full rounded-full border border-gray-200 bg-white pl-9 pr-3.5 text-[12.5px] text-gray-900 placeholder:text-gray-400 focus:border-[#1A1A1A] focus:outline-none" />
            </div>
            <form method="GET" action="{{ route('teknisi.dashboard') }}" class="shrink-0">
                <select name="status" onchange="this.form.submit()" class="simas-select h-10 rounded-full px-3.5 text-[12.5px] font-medium">
                    <option value="">Semua Status</option>
                    <option value="ditugaskan" @selected($statusFilter === 'ditugaskan')>Menunggu</option>
                    <option value="dikerjakan" @selected($statusFilter === 'dikerjakan')>Dikerjakan</option>
                    <option value="selesai" @selected($statusFilter === 'selesai')>Selesai</option>
                </select>
            </form>
        </div>
    </div>

    <!-- Compact Mobile-First KPI Bar -->
    <div class="grid grid-cols-3 gap-2.5 sm:gap-4 mb-4">
        <div class="rounded-2xl bg-[#F05A28] text-white px-3.5 py-3 sm:p-4 shadow-sm flex flex-col justify-between">
            <div class="text-[11px] sm:text-[12px] font-medium text-white/85 truncate">Prioritas</div>
            <div class="text-[20px] sm:text-[26px] font-bold tabular-nums leading-tight mt-0.5">{{ $urgentCount }}</div>
            <div class="hidden sm:block text-[11px] text-white/80 mt-0.5">Tugas baru / darurat</div>
        </div>
        <div class="card-soft px-3.5 py-3 sm:p-4 flex flex-col justify-between">
            <div class="text-[11px] sm:text-[12px] font-medium text-gray-500 truncate">Dikerjakan</div>
            <div class="text-[20px] sm:text-[26px] font-bold text-[#111827] tabular-nums leading-tight mt-0.5">{{ $activeCount }}</div>
            <div class="hidden sm:block text-[11px] text-gray-400 mt-0.5">Sedang berjalan</div>
        </div>
        <div class="card-soft px-3.5 py-3 sm:p-4 flex flex-col justify-between">
            <div class="text-[11px] sm:text-[12px] font-medium text-gray-500 truncate">Selesai</div>
            <div class="text-[20px] sm:text-[26px] font-bold text-emerald-600 tabular-nums leading-tight mt-0.5">{{ $completedMonthCount }}</div>
            <div class="hidden sm:block text-[11px] text-gray-400 mt-0.5">Bulan ini</div>
        </div>
    </div>

    <!-- Antrean Tugas Saya (Mobile Card Stack + Desktop Table) -->
    <section class="card-soft p-4 sm:p-5 mb-4">
        <div class="flex items-center justify-between gap-2 mb-3.5">
            <h2 class="text-[15px] font-semibold text-[#111827]">Antrean Tugas Saya</h2>
            <span class="text-[12px] text-gray-400 tabular-nums">{{ $tasks->count() }} tugas</span>
        </div>

        <!-- Mobile-First Card Stack -->
        <div class="flex flex-col gap-3 lg:hidden">
            @forelse ($tasks as $task)
                @php
                    $ticket = $task->damageTicket;
                    $taskHaystack = strtolower(trim($ticket->ticket_number.' '.$ticket->title.' '.($ticket->asset?->inventory_code ?? '').' '.($ticket->asset?->name ?? '').' '.($ticket->room?->name ?? '')));
                @endphp
                <div data-teknisi-task data-search="{{ $taskHaystack }}" class="rounded-2xl border border-gray-200/80 bg-[#F8F9FB] p-4 flex flex-col gap-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[12px] font-bold text-gray-900 tabular-nums">{{ $ticket->ticket_number }}</span>
                        <div class="flex items-center gap-1.5">
                            <x-simas.ticket-badge kind="urgency" :value="$ticket->urgency" />
                            <x-simas.ticket-badge kind="status" :value="$task->status" :label="$task->statusLabel()" />
                        </div>
                    </div>

                    <div>
                        <div class="text-[14.5px] font-semibold text-[#111827] leading-snug">{{ $ticket->title }}</div>
                        @if ($ticket->asset)
                            <div class="text-[12px] text-gray-600 mt-0.5">{{ $ticket->asset->inventory_code }} • {{ $ticket->asset->name }}</div>
                        @endif
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[11.5px] text-gray-500 mt-1.5">
                            <span>{{ $ticket->room?->name ?? '-' }} ({{ $ticket->room?->building?->code ?? '-' }})</span>
                            <span>Target: {{ $task->due_date?->translatedFormat('d M Y') ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <a href="{{ route('perbaikan.show', $ticket) }}" class="flex items-center justify-center rounded-full border border-gray-200 bg-white py-2.5 text-[12.5px] font-medium text-gray-800 hover:bg-gray-50">
                            Lihat Detail
                        </a>
                        <button
                            type="button"
                            data-modal-open="modalUpdateTeknisi"
                            data-update-url="{{ route('teknisi.tasks.update', $task) }}"
                            data-task-title="{{ $ticket->ticket_number }} — {{ $ticket->title }}"
                            data-task-status="{{ $task->status }}"
                            data-task-cost="{{ (int) $task->total_cost }}"
                            data-task-notes="{{ $task->action_notes }}"
                            class="update-task-btn flex items-center justify-center rounded-full {{ $task->status === 'selesai' ? 'bg-[#1A1A1A] text-white' : 'bg-[#F05A28] text-white' }} py-2.5 text-[12.5px] font-semibold shadow-sm"
                        >
                            {{ $task->status === 'selesai' ? 'Edit Progres' : 'Update / Selesai' }}
                        </button>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl bg-[#F8F9FB] p-6 border border-gray-100 text-center text-[12.5px] text-gray-400">
                    Belum ada tugas perbaikan yang ditugaskan.
                </div>
            @endforelse
        </div>

        <!-- Desktop Table -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8F9FB] text-[11.5px] font-medium text-gray-500">
                        <th class="py-3 pl-4 pr-3 rounded-l-xl">Kode Tiket</th>
                        <th class="py-3 px-3">Masalah / Aset</th>
                        <th class="py-3 px-3">Lokasi</th>
                        <th class="py-3 px-3">Urgensi</th>
                        <th class="py-3 px-3">Target Selesai</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 pr-4 rounded-r-xl text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-[12.5px]">
                    @forelse ($tasks as $task)
                        @php $ticket = $task->damageTicket; @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3.5 pl-4 pr-3 font-semibold text-gray-900 tabular-nums">{{ $ticket->ticket_number }}</td>
                            <td class="py-3.5 px-3">
                                <div class="font-medium text-gray-900">{{ $ticket->title }}</div>
                                @if ($ticket->asset)
                                    <div class="text-[11px] text-gray-500">{{ $ticket->asset->inventory_code }} • {{ $ticket->asset->name }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 text-gray-600">{{ $ticket->room?->name ?? '-' }} • {{ $ticket->room?->building?->code ?? '-' }}</td>
                            <td class="py-3.5 px-3"><x-simas.ticket-badge kind="urgency" :value="$ticket->urgency" /></td>
                            <td class="py-3.5 px-3 text-gray-600 tabular-nums">{{ $task->due_date?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="py-3.5 px-3"><x-simas.ticket-badge kind="status" :value="$task->status" :label="$task->statusLabel()" /></td>
                            <td class="py-3.5 pr-4 text-right space-x-1 whitespace-nowrap">
                                @if ($ticket->room_id)
                                    <a href="{{ route('denah.index', ['room_id' => $ticket->room_id]) }}" class="inline-block rounded-full border border-gray-200 bg-white px-3 py-1.5 text-[11px] font-medium text-gray-700 hover:bg-gray-50">Denah</a>
                                @endif
                                <a href="{{ route('perbaikan.show', $ticket) }}" class="inline-block rounded-full border border-gray-200 bg-white px-3 py-1.5 text-[11px] font-medium text-gray-700 hover:bg-gray-50">Detail</a>
                                <button
                                    type="button"
                                    data-modal-open="modalUpdateTeknisi"
                                    data-update-url="{{ route('teknisi.tasks.update', $task) }}"
                                    data-task-title="{{ $ticket->ticket_number }} — {{ $ticket->title }}"
                                    data-task-status="{{ $task->status }}"
                                    data-task-cost="{{ (int) $task->total_cost }}"
                                    data-task-notes="{{ $task->action_notes }}"
                                    class="update-task-btn rounded-full {{ $task->status === 'selesai' ? 'border border-gray-200 bg-white text-gray-700 hover:bg-gray-50' : 'bg-[#F05A28] text-white hover:bg-[#DF4819]' }} px-3.5 py-1.5 text-[11px] font-medium"
                                >
                                    {{ $task->status === 'selesai' ? 'Edit Progres' : 'Update / Selesai' }}
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-gray-400">Belum ada tugas perbaikan yang ditugaskan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Lokasi Kerusakan Aktif -->
    <section class="card-soft p-4 sm:p-5">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
            <h2 class="text-[14.5px] font-semibold text-[#111827]">Lokasi Kerusakan Aktif</h2>
            <a href="{{ route('denah.index') }}" class="rounded-full border border-gray-200 bg-white px-3.5 py-1.5 text-[11.5px] font-medium text-gray-700 hover:bg-gray-50">
                Buka Denah
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
            @forelse ($activeLocations as $loc)
                <a href="{{ route('denah.index', ['room_id' => $loc['room_id']]) }}" class="rounded-2xl bg-[#F8F9FB] p-3 border {{ $loc['has_urgent'] ? 'border-rose-200' : 'border-gray-100' }} hover:border-[#1A1A1A] transition flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full {{ $loc['has_urgent'] ? 'bg-rose-500' : 'bg-amber-500' }} shrink-0"></span>
                            <span class="text-[13px] font-semibold text-gray-900 truncate">{{ $loc['room_name'] }}</span>
                        </div>
                        <div class="text-[11.5px] text-gray-500 mt-0.5">{{ $loc['building_name'] }} • Lt. {{ $loc['floor'] }}</div>
                        <div class="text-[11px] text-gray-600 mt-0.5 truncate">{{ $loc['sample_issue'] }}</div>
                    </div>
                    <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10.5px] font-semibold {{ $loc['has_urgent'] ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700' }}">
                        {{ $loc['tasks_count'] }} Tugas
                    </span>
                </a>
            @empty
                <div class="col-span-full rounded-2xl bg-[#F8F9FB] p-4 border border-gray-100 text-center text-[12.5px] text-gray-400">
                    Tidak ada titik kerusakan aktif saat ini.
                </div>
            @endforelse
        </div>
    </section>

    <x-simas.modal id="modalUpdateTeknisi" title="Update Progres & Biaya Perbaikan" subtitle="Unggah foto hasil servis dan rincian biaya sparepart/jasa">
        <form id="updateTaskForm" action="#" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3.5">
            @csrf
            <div id="updateTaskBadge" class="rounded-xl bg-[#F8F9FB] px-3.5 py-2 text-[12px] font-semibold text-gray-800 border border-gray-100"></div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Status Pengerjaan</label>
                    <select id="taskStatusSelect" name="status" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[13px]">
                        <option value="ditugaskan">Menunggu</option>
                        <option value="dikerjakan">Dalam Perbaikan</option>
                        <option value="selesai">Selesai Diperbaiki</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kondisi Akhir Aset</label>
                    <select name="final_condition" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[13px]">
                        <option value="baik">Baik (Normal)</option>
                        <option value="rusak_ringan">Rusak Ringan</option>
                        <option value="rusak_berat">Rusak Berat (Perlu Ganti)</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Komponen / Jasa</label>
                    <input type="text" name="cost_item" placeholder="Contoh: Pipa drainase + Freon" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[13px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Total Biaya</label>
                    <input id="taskCostInput" type="text" data-rupiah-input name="total_cost" placeholder="450.000" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[13px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Catatan Tindakan</label>
                <textarea id="taskNotesInput" rows="2" name="action_notes" placeholder="Jelaskan perbaikan yang sudah dilakukan..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[13px] focus:outline-none focus:border-[#1A1A1A]"></textarea>
            </div>
            <x-simas.photo-uploader name="after_photos[]" label="Foto Sesudah Perbaikan" :max="5" :max-mb="4" :compact="true" />
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#F05A28] px-5 py-2 text-[12.5px] font-semibold text-white hover:bg-[#DF4819]">Simpan Progres</button>
            </div>
        </form>
    </x-simas.modal>

    <script>
        document.querySelectorAll('.update-task-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('updateTaskForm').action = btn.dataset.updateUrl;
                document.getElementById('updateTaskBadge').textContent = btn.dataset.taskTitle;
                document.getElementById('taskStatusSelect').value = btn.dataset.taskStatus;
                document.getElementById('taskCostInput').value = btn.dataset.taskCost;
                document.getElementById('taskNotesInput').value = btn.dataset.taskNotes || '';
            });
        });

        const taskSearchInput = document.getElementById('teknisiTaskSearch');
        taskSearchInput?.addEventListener('input', () => {
            const q = taskSearchInput.value.trim().toLowerCase();
            document.querySelectorAll('[data-teknisi-task]').forEach(el => {
                el.classList.toggle('hidden', q !== '' && !(el.dataset.search || '').includes(q));
            });
        });
    </script>
</x-simas.app-shell>
