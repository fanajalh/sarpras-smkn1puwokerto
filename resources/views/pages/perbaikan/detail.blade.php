@php
    $isPureTeknisiView = $isPureTeknisi ?? false;
@endphp
<x-simas.app-shell title="Detail Tiket Perbaikan — E-Sarpras" :active-nav="$isPureTeknisiView ? 'overview' : 'perbaikan'">
    @php
        $urgBadge = match($ticket->urgency) {
            'darurat' => 'bg-rose-50 text-rose-700',
            'tinggi' => 'bg-amber-50 text-amber-700',
            default => 'bg-gray-100 text-gray-700',
        };
        $evidencePhotos = $ticket->photos->where('photo_type', 'evidence');
        $afterPhotos = $ticket->photos->where('photo_type', 'after_repair');
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
        <div class="min-w-0">
            <a href="{{ $isPureTeknisiView ? route('teknisi.dashboard') : route('perbaikan.index') }}" class="inline-flex items-center gap-1.5 text-[12px] font-medium text-gray-500 hover:text-gray-900">
                <x-simas.icon name="arrow-left" class="w-3.5 h-3.5" />
                <span>{{ $isPureTeknisiView ? 'Kembali ke Tugas Saya' : 'Kembali ke Daftar Perbaikan' }}</span>
            </a>
            <div class="flex flex-wrap items-center gap-2 mt-1.5">
                <span class="text-[12px] font-bold text-gray-500 tabular-nums">{{ $ticket->ticket_number }}</span>
                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $urgBadge }}">{{ $ticket->urgencyLabel() }}</span>
                <x-simas.ticket-badge kind="status" :value="$ticket->status" :label="$ticket->statusLabel()" />
            </div>
            <h1 class="text-[20px] sm:text-[26px] font-semibold tracking-tight text-[#111827] leading-snug mt-1 break-words">{{ $ticket->title }}</h1>
        </div>
        @if (! $isPureTeknisiView)
            <button type="button" data-modal-open="modalUpdateDetailTiket" class="w-full sm:w-auto shrink-0 rounded-full bg-[#1A1A1A] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-black transition">
                Tugaskan / Kelola
            </button>
        @elseif ($ticket->maintenanceTask)
            <button type="button" data-modal-open="modalTeknisiDetailUpdate" class="w-full sm:w-auto shrink-0 rounded-full bg-[#F05A28] px-5 py-2.5 text-[13px] font-semibold text-white hover:bg-[#DF4819] transition">
                Update Progres / Selesai
            </button>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <!-- Left: Foto Sebelum & Sesudah + Rincian Biaya -->
        <div class="lg:col-span-7 flex flex-col gap-4">
            <section class="card-soft p-5">
                <h2 class="text-[15px] font-semibold text-[#111827] mb-3.5">Dokumentasi Foto</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="rounded-2xl bg-[#F8F9FB] border border-gray-100 p-4 flex flex-col justify-between min-h-44">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <span class="rounded-full bg-rose-50 px-2.5 py-0.5 text-[10.5px] font-semibold text-rose-700">Foto Sebelum (Pelapor)</span>
                                @if ($evidencePhotos->isNotEmpty())
                                    <span class="text-[11px] text-gray-400 tabular-nums">{{ $evidencePhotos->count() }} foto</span>
                                @endif
                            </div>
                            @if ($evidencePhotos->isNotEmpty())
                                <div class="grid {{ $evidencePhotos->count() === 1 ? 'grid-cols-1' : 'grid-cols-2 sm:grid-cols-3' }} gap-2 mb-2.5">
                                    @foreach ($evidencePhotos as $idx => $evPhoto)
                                        <button type="button" data-lightbox-src="{{ asset('storage/'.$evPhoto->file_path) }}" data-lightbox-caption="Foto Sebelum {{ $idx + 1 }} — {{ $ticket->ticket_number }}" class="block w-full rounded-xl overflow-hidden border border-gray-200 bg-white cursor-zoom-in">
                                            <img src="{{ asset('storage/'.$evPhoto->file_path) }}" alt="Foto Sebelum {{ $idx + 1 }}" class="w-full {{ $evidencePhotos->count() === 1 ? 'h-36' : 'h-24' }} object-cover hover:opacity-95 transition" />
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <p class="text-[12px] text-gray-500">{{ $ticket->description }}</p>
                    </div>

                    @php
                        $allAfterPaths = $afterPhotos->pluck('file_path')->all();
                        if ($ticket->maintenanceTask?->after_photo_path && ! in_array($ticket->maintenanceTask->after_photo_path, $allAfterPaths, true)) {
                            array_unshift($allAfterPaths, $ticket->maintenanceTask->after_photo_path);
                        }
                    @endphp
                    <div class="rounded-2xl bg-[#F8F9FB] border {{ count($allAfterPaths) > 0 ? 'border-gray-100' : 'border-dashed border-gray-300' }} p-4 flex flex-col justify-between min-h-44">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <span class="rounded-full {{ count($allAfterPaths) > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-200 text-gray-700' }} px-2.5 py-0.5 text-[10.5px] font-semibold">Foto Sesudah (Teknisi)</span>
                                @if (count($allAfterPaths) > 0)
                                    <span class="text-[11px] text-gray-400 tabular-nums">{{ count($allAfterPaths) }} foto</span>
                                @endif
                            </div>
                            @if (count($allAfterPaths) > 0)
                                <div class="grid {{ count($allAfterPaths) === 1 ? 'grid-cols-1' : 'grid-cols-2 sm:grid-cols-3' }} gap-2 mb-2.5">
                                    @foreach ($allAfterPaths as $idx => $aPath)
                                        <button type="button" data-lightbox-src="{{ asset('storage/'.$aPath) }}" data-lightbox-caption="Foto Sesudah {{ $idx + 1 }} — {{ $ticket->ticket_number }}" class="block w-full rounded-xl overflow-hidden border border-gray-200 bg-white cursor-zoom-in">
                                            <img src="{{ asset('storage/'.$aPath) }}" alt="Foto Sesudah {{ $idx + 1 }}" class="w-full {{ count($allAfterPaths) === 1 ? 'h-36' : 'h-24' }} object-cover hover:opacity-95 transition" />
                                        </button>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-[12px] text-gray-400 text-center py-8">Menunggu unggahan teknisi setelah perbaikan selesai.</p>
                            @endif
                        </div>
                        @if ($ticket->maintenanceTask?->action_notes)
                            <p class="text-[12px] text-gray-600">{{ $ticket->maintenanceTask->action_notes }}</p>
                        @endif
                    </div>
                </div>
            </section>

            <section class="card-soft p-5">
                <div class="flex items-center justify-between mb-3.5">
                    <h2 class="text-[15px] font-semibold text-[#111827]">Rincian Biaya Perbaikan</h2>
                    <span class="text-[13px] font-bold text-[#111827] tabular-nums">Total: {{ \App\Support\SimasFormat::rupiah($ticket->maintenanceTask?->total_cost ?? 0) }}</span>
                </div>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8F9FB] text-[11.5px] font-medium text-gray-500">
                            <th class="py-2.5 pl-3 rounded-l-xl">Item Jasa / Sparepart</th>
                            <th class="py-2.5 px-3">Qty</th>
                            <th class="py-2.5 pr-3 rounded-r-xl text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-[12.5px]">
                        @forelse ($ticket->maintenanceTask?->costs ?? [] as $cost)
                            <tr>
                                <td class="py-3 pl-3 font-medium text-gray-900">{{ $cost->item_name }}</td>
                                <td class="py-3 px-3 text-gray-600 tabular-nums">{{ (float) $cost->quantity }} {{ $cost->unit }}</td>
                                <td class="py-3 pr-3 text-right font-semibold text-gray-900 tabular-nums">{{ \App\Support\SimasFormat::rupiah($cost->subtotal) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-4 text-center text-gray-400">Belum ada rincian biaya yang dicatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </div>

        <!-- Right: Info & Timeline Log -->
        <section class="lg:col-span-5 card-soft p-5">
            <h2 class="text-[15px] font-semibold text-[#111827] mb-3.5">Informasi &amp; Timeline Tiket</h2>
            <div class="flex flex-col gap-2 text-[12.5px] mb-5">
                <div class="flex justify-between py-1.5 border-b border-gray-100"><span class="text-gray-500">Ruangan</span><span class="font-semibold text-gray-900">{{ $ticket->room?->name ?? '-' }}</span></div>
                <div class="flex justify-between py-1.5 border-b border-gray-100"><span class="text-gray-500">Aset Terkait</span><span class="font-semibold text-gray-900">{{ $ticket->asset ? $ticket->asset->inventory_code.' ('.$ticket->asset->name.')' : 'Kerusakan Ruangan' }}</span></div>
                <div class="flex justify-between py-1.5 border-b border-gray-100"><span class="text-gray-500">Pelapor</span><span class="font-semibold text-gray-900">{{ $ticket->reporterDisplayName() }}</span></div>
                <div class="flex justify-between py-1.5 border-b border-gray-100"><span class="text-gray-500">Teknisi</span><span class="font-semibold text-[#F05A28]">{{ $ticket->maintenanceTask?->assigneeDisplayName() ?? 'Belum Ditugaskan' }}</span></div>
                <div class="flex justify-between py-1.5 border-b border-gray-100"><span class="text-gray-500">Status</span><span class="font-semibold text-gray-900">{{ $ticket->statusLabel() }}</span></div>
            </div>

            <div class="flex flex-col gap-3">
                @foreach ($ticket->logs as $log)
                    <div class="flex gap-3 rounded-2xl bg-[#F8F9FB] p-3.5 border border-gray-100">
                        <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full {{ $log->status_to === 'selesai' ? 'bg-emerald-500' : 'bg-[#F05A28]' }}"></span>
                        <div>
                            <div class="text-[12.5px] font-semibold text-gray-900">{{ $log->description }}</div>
                            <div class="text-[11px] text-gray-400">{{ $log->logged_at?->translatedFormat('d M Y, H:i') ?? '-' }} WIB • Oleh {{ $log->user?->name ?? 'Sistem' }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    @if (! ($isPureTeknisi ?? false))
        <x-simas.modal id="modalUpdateDetailTiket" title="Kelola Tiket {{ $ticket->ticket_number }}" subtitle="Perbarui penugasan atau status tiket">
            <form action="{{ route('perbaikan.manage', $ticket) }}" method="POST" class="flex flex-col gap-3.5">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Status Tiket</label>
                        <select name="status" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                            <option value="diverifikasi" @selected($ticket->status === 'diverifikasi')>Diverifikasi</option>
                            <option value="dalam_perbaikan" @selected($ticket->status === 'dalam_perbaikan')>Dalam Perbaikan</option>
                            <option value="selesai" @selected($ticket->status === 'selesai')>Selesai</option>
                            <option value="ditolak" @selected($ticket->status === 'ditolak')>Ditolak</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Teknisi / Vendor</label>
                        <select name="assignee" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                            @foreach ($technicians as $tech)
                                <option value="tech:{{ $tech->id }}" @selected($ticket->maintenanceTask?->technician_id === $tech->id)>{{ $tech->name }} (Teknisi Internal)</option>
                            @endforeach
                            <option value="vendor:CV Mitra Servis" @selected($ticket->maintenanceTask?->assignee_type === 'vendor')>CV Mitra Servis (Vendor)</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Target Selesai</label>
                        <input type="date" name="due_date" value="{{ $ticket->maintenanceTask?->due_date?->format('Y-m-d') ?? now()->addDays(3)->format('Y-m-d') }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px]" />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Total Biaya (Rp)</label>
                        <input type="text" data-rupiah-input name="total_cost" value="{{ (int) ($ticket->maintenanceTask?->total_cost ?? 0) }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px]" />
                    </div>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Catatan Tindakan</label>
                    <textarea rows="2" name="action_notes" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px]">{{ $ticket->maintenanceTask?->action_notes }}</textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Perubahan</button>
                </div>
            </form>
        </x-simas.modal>
    @elseif ($ticket->maintenanceTask)
        <x-simas.modal id="modalTeknisiDetailUpdate" title="Update Progres {{ $ticket->ticket_number }}" subtitle="Perbarui status pengerjaan, biaya, dan foto sesudah perbaikan">
            <form action="{{ route('teknisi.tasks.update', $ticket->maintenanceTask) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3.5">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Status Pengerjaan</label>
                        <select name="status" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                            <option value="ditugaskan" @selected($ticket->maintenanceTask->status === 'ditugaskan')>Menunggu</option>
                            <option value="dikerjakan" @selected($ticket->maintenanceTask->status === 'dikerjakan')>Dalam Perbaikan</option>
                            <option value="selesai" @selected($ticket->maintenanceTask->status === 'selesai')>Selesai Diperbaiki</option>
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
                        <input type="text" name="cost_item" placeholder="Contoh: Ganti kabel &amp; servis" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px]" />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Total Biaya (Rp)</label>
                        <input type="text" data-rupiah-input name="total_cost" value="{{ (int) $ticket->maintenanceTask->total_cost }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px]" />
                    </div>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Catatan Tindakan</label>
                    <textarea rows="2" name="action_notes" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px]">{{ $ticket->maintenanceTask->action_notes }}</textarea>
                </div>
                <x-simas.photo-uploader name="after_photos[]" label="Foto Sesudah Perbaikan" :max="5" :max-mb="4" :compact="true" />
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="rounded-full bg-[#F05A28] px-5 py-2 text-[12.5px] font-semibold text-white hover:bg-[#DF4819]">Simpan Progres</button>
                </div>
            </form>
        </x-simas.modal>
    @endif
</x-simas.app-shell>
