<x-simas.app-shell title="Dashboard Teknisi — SIMAS Sekolah" active-nav="overview">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Workspace Teknisi</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Daftar tugas perbaikan yang ditugaskan kepada Anda beserta target waktu dan rincian biaya.</p>
        </div>
        <form method="GET" action="{{ route('teknisi.dashboard') }}">
            <select name="status" onchange="this.form.submit()" class="simas-select rounded-full px-4 py-2 text-[12.5px] font-medium">
                <option value="">Semua Status Tugas</option>
                <option value="ditugaskan" @selected($statusFilter === 'ditugaskan')>Menunggu</option>
                <option value="dikerjakan" @selected($statusFilter === 'dikerjakan')>Dalam Perbaikan</option>
                <option value="selesai" @selected($statusFilter === 'selesai')>Selesai</option>
            </select>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
        <x-simas.kpi-card title="Tugas Baru / Darurat" :value="(string) $urgentCount" trend="Prioritas" :trend-up="false" subtitle="Segera dikerjakan" variant="orange" />
        <x-simas.kpi-card title="Sedang Dikerjakan" :value="(string) $activeCount" trend="Aktif" :trend-up="true" subtitle="Berjalan" />
        <x-simas.kpi-card title="Selesai Bulan Ini" :value="(string) $completedMonthCount" trend="Tuntas" :trend-up="true" subtitle="Terselesaikan" />
    </div>

    <!-- Lokasi Spesifik Titik Kerusakan untuk Teknisi -->
    <section class="card-soft p-5 mb-5">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-3.5">
            <div>
                <h2 class="text-[15px] font-semibold text-[#111827]">Lokasi Kerusakan Aktif (Menunggu &amp; Dikerjakan)</h2>
                <p class="text-[12px] text-gray-500 mt-0.5">Klik lokasi untuk langsung membuka posisi ruangan spesifik pada Denah Sekolah.</p>
            </div>
            <a href="{{ route('denah.index') }}" class="inline-flex items-center gap-1.5 h-8 rounded-full border border-gray-200 bg-white px-3.5 text-[12px] font-medium text-gray-700 hover:bg-gray-50 transition">
                Buka Denah Penuh
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @forelse ($activeLocations as $loc)
                <a href="{{ route('denah.index', ['room_id' => $loc['room_id']]) }}" class="rounded-2xl bg-[#F8F9FB] p-3.5 border {{ $loc['has_urgent'] ? 'border-rose-200' : 'border-gray-100' }} hover:border-[#1A1A1A] transition flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full {{ $loc['has_urgent'] ? 'bg-rose-500' : 'bg-amber-500' }} shrink-0"></span>
                            <span class="text-[13.5px] font-semibold text-gray-900 truncate">{{ $loc['room_name'] }}</span>
                        </div>
                        <div class="text-[11.5px] text-gray-500 mt-0.5">{{ $loc['building_name'] }} • Lt. {{ $loc['floor'] }}</div>
                        <div class="text-[11px] text-gray-600 mt-1 truncate">{{ $loc['sample_issue'] }}</div>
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

    <section class="card-soft p-5">
        <h2 class="text-[15px] font-semibold text-[#111827] mb-4">Antrean Tugas Saya</h2>
        <div class="overflow-x-auto">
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
                        @php
                            $ticket = $task->damageTicket;
                            $urg = match($ticket->urgency) {
                                'darurat' => 'bg-rose-50 text-rose-700',
                                'tinggi' => 'bg-amber-50 text-amber-700',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3.5 pl-4 pr-3 font-semibold text-gray-900 tabular-nums">{{ $ticket->ticket_number }}</td>
                            <td class="py-3.5 px-3 font-medium text-gray-900">{{ $ticket->title }}</td>
                            <td class="py-3.5 px-3 text-gray-600">{{ $ticket->room?->name ?? '-' }} • {{ $ticket->room?->building?->code ?? '-' }}</td>
                            <td class="py-3.5 px-3"><span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $urg }}">{{ $ticket->urgencyLabel() }}</span></td>
                            <td class="py-3.5 px-3 text-gray-600 tabular-nums">{{ $task->due_date?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="py-3.5 px-3 font-medium text-gray-800">{{ $task->statusLabel() }}</td>
                            <td class="py-3.5 pr-4 text-right space-x-1 whitespace-nowrap">
                                @if ($ticket->room_id)
                                    <a href="{{ route('denah.index', ['room_id' => $ticket->room_id]) }}" class="inline-block rounded-full border border-gray-200 bg-white px-3 py-1.5 text-[11px] font-medium text-gray-700 hover:bg-gray-50">Lihat di Denah</a>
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
                                    class="update-task-btn rounded-full bg-[#1A1A1A] px-3.5 py-1.5 text-[11px] font-medium text-white hover:bg-black"
                                >
                                    Update Progres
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

    <x-simas.modal id="modalUpdateTeknisi" title="Update Progres & Biaya Perbaikan" subtitle="Unggah foto hasil servis dan rincian biaya sparepart/jasa">
        <form id="updateTaskForm" action="#" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3.5">
            @csrf
            <div id="updateTaskBadge" class="rounded-xl bg-[#F8F9FB] px-3.5 py-2 text-[12px] font-semibold text-gray-800 border border-gray-100"></div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Status Pengerjaan</label>
                    <select id="taskStatusSelect" name="status" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option value="ditugaskan">Menunggu</option>
                        <option value="dikerjakan">Dalam Perbaikan</option>
                        <option value="selesai">Selesai Diperbaiki</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Kondisi Akhir Aset</label>
                    <select name="final_condition" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option value="baik">Baik (Normal)</option>
                        <option value="rusak_ringan">Rusak Ringan</option>
                        <option value="rusak_berat">Rusak Berat (Perlu Ganti)</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Komponen / Jasa</label>
                    <input type="text" name="cost_item" placeholder="Contoh: Pipa drainase + Freon" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Total Biaya (Rp)</label>
                    <input id="taskCostInput" type="number" name="total_cost" placeholder="450000" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Catatan Tindakan</label>
                <textarea id="taskNotesInput" rows="2" name="action_notes" placeholder="Jelaskan perbaikan yang sudah dilakukan..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]"></textarea>
            </div>
            <x-simas.photo-uploader name="after_photo" label="Foto Sesudah Perbaikan" :max="1" :max-mb="4" :compact="true" />
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Update</button>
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
    </script>
</x-simas.app-shell>
