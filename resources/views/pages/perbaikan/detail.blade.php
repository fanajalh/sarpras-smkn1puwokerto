<x-simas.app-shell title="Detail Tiket Perbaikan — SIMAS Sekolah" active-nav="perbaikan">
    @php
        $urgBadge = match($ticket->urgency) {
            'darurat' => 'bg-rose-50 text-rose-700',
            'tinggi' => 'bg-amber-50 text-amber-700',
            default => 'bg-gray-100 text-gray-700',
        };
        $evidencePhotos = $ticket->photos->where('photo_type', 'evidence');
        $afterPhotos = $ticket->photos->where('photo_type', 'after_repair');
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <a href="{{ route('perbaikan.index') }}" class="inline-flex items-center gap-1.5 text-[12px] font-medium text-gray-500 hover:text-gray-900">
                <x-simas.icon name="arrow-left" class="w-3.5 h-3.5" />
                <span>Kembali ke Daftar Perbaikan</span>
            </a>
            <div class="flex items-center gap-3 mt-1">
                <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">{{ $ticket->ticket_number }} — {{ $ticket->title }}</h1>
                <span class="rounded-full px-3 py-1 text-[11.5px] font-semibold {{ $urgBadge }}">{{ $ticket->urgencyLabel() }}</span>
            </div>
        </div>
        <button type="button" data-modal-open="modalUpdateDetailTiket" class="rounded-full bg-[#1A1A1A] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-black transition">
            Tugaskan / Update
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <!-- Left: Foto Sebelum & Sesudah + Rincian Biaya -->
        <div class="lg:col-span-7 flex flex-col gap-4">
            <section class="card-soft p-5">
                <h2 class="text-[15px] font-semibold text-[#111827] mb-3.5">Dokumentasi Foto</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="rounded-2xl bg-[#F8F9FB] border border-gray-100 p-4 flex flex-col items-center justify-center min-h-44 text-center">
                        <span class="rounded-full bg-rose-50 px-2.5 py-0.5 text-[10.5px] font-semibold text-rose-700 mb-2">Foto Sebelum (Pelapor)</span>
                        @if ($evidencePhotos->isNotEmpty())
                            <img src="{{ asset('storage/'.$evidencePhotos->first()->file_path) }}" alt="Foto Sebelum" class="max-h-32 rounded-xl object-cover mb-2" />
                        @endif
                        <p class="text-[12px] text-gray-500">{{ $ticket->description }}</p>
                    </div>
                    <div class="rounded-2xl bg-[#F8F9FB] border border-dashed border-gray-300 p-4 flex flex-col items-center justify-center min-h-44 text-center">
                        <span class="rounded-full bg-gray-200 px-2.5 py-0.5 text-[10.5px] font-semibold text-gray-700 mb-2">Foto Sesudah (Teknisi)</span>
                        @if ($afterPhotos->isNotEmpty() || $ticket->maintenanceTask?->after_photo_path)
                            @php $afterPath = $afterPhotos->first()?->file_path ?? $ticket->maintenanceTask?->after_photo_path; @endphp
                            <img src="{{ asset('storage/'.$afterPath) }}" alt="Foto Sesudah" class="max-h-32 rounded-xl object-cover mb-2" />
                            <p class="text-[12px] text-gray-600">{{ $ticket->maintenanceTask?->action_notes }}</p>
                        @else
                            <p class="text-[12px] text-gray-400">Menunggu unggahan teknisi setelah perbaikan selesai.</p>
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
                            <option value="tech:{{ $tech->id }}">{{ $tech->name }} (Teknisi Internal)</option>
                        @endforeach
                        <option value="vendor:CV Mitra Servis">CV Mitra Servis (Vendor)</option>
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
                    <input type="number" name="total_cost" value="{{ (int) ($ticket->maintenanceTask?->total_cost ?? 0) }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px]" />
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
</x-simas.app-shell>
