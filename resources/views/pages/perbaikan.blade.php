<x-simas.app-shell title="Kerusakan & Perbaikan — SIMAS Sekolah" active-nav="perbaikan">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Laporan Kerusakan &amp; Perbaikan</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Alur pengaduan kerusakan, penugasan teknisi, progres servis, dan pencatatan biaya.</p>
        </div>
        <button type="button" data-modal-open="modalLaporRusak" class="rounded-full bg-[#F05A28] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-[#DF4819] transition shadow-sm">
            + Lapor Kerusakan
        </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
        <x-simas.kpi-card title="Tiket Darurat" :value="(string) $urgentOpenCount" trend="Urgent" :trend-up="false" subtitle="Butuh penugasan" variant="orange" />
        <x-simas.kpi-card title="Menunggu Verifikasi" :value="(string) $waitingVerifyCount" trend="Baru" :trend-up="true" subtitle="Belum diverifikasi" />
        <x-simas.kpi-card title="Dalam Perbaikan" :value="(string) $inProgressCount" trend="Aktif" :trend-up="true" subtitle="Dikerjakan teknisi" />
        <x-simas.kpi-card title="Total Biaya Bulan Ini" :value="$monthlyCostCompact" trend="Aktual" :trend-up="true" subtitle="Servis & sparepart" />
    </div>

    <section class="card-soft p-5">
        <form method="GET" action="{{ route('perbaikan.index') }}" class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div class="flex items-center gap-2">
                <h2 class="text-[15px] font-semibold text-[#111827] mr-2">Antrean Tiket &amp; Penugasan</h2>
                <select name="status" onchange="this.form.submit()" class="simas-select rounded-full px-3.5 py-1.5 text-[12px] font-medium">
                    <option value="">Semua Status</option>
                    <option value="dilaporkan" @selected($status === 'dilaporkan')>Dilaporkan</option>
                    <option value="diverifikasi" @selected($status === 'diverifikasi')>Diverifikasi</option>
                    <option value="dalam_perbaikan" @selected($status === 'dalam_perbaikan')>Dalam Perbaikan</option>
                    <option value="selesai" @selected($status === 'selesai')>Selesai</option>
                    <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode tiket atau pelapor..." class="rounded-full border border-gray-200 bg-[#F8F9FB] px-4 py-1.5 text-[12px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:border-gray-400 w-60" />
                <button type="submit" class="rounded-full border border-gray-200 bg-white px-3.5 py-1.5 text-[12px] font-medium text-gray-700 hover:bg-gray-50">Cari</button>
            </div>
        </form>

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
                        @php
                            $urg = match($t->urgency) {
                                'darurat' => 'bg-rose-50 text-rose-700',
                                'tinggi' => 'bg-amber-50 text-amber-700',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3.5 pl-4 pr-3 font-semibold text-gray-900 tabular-nums">{{ $t->ticket_number }}</td>
                            <td class="py-3.5 px-3 font-medium text-gray-900">{{ $t->title }}</td>
                            <td class="py-3.5 px-3 text-gray-600">{{ $t->reporter?->name ?? '-' }}</td>
                            <td class="py-3.5 px-3"><span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $urg }}">{{ $t->urgencyLabel() }}</span></td>
                            <td class="py-3.5 px-3 text-gray-700">{{ $t->maintenanceTask?->assigneeDisplayName() ?? 'Belum Ditugaskan' }}</td>
                            <td class="py-3.5 px-3 font-medium text-gray-800 tabular-nums">{{ \App\Support\SimasFormat::rupiah($t->maintenanceTask?->total_cost ?? 0) }}</td>
                            <td class="py-3.5 px-3 font-medium text-gray-800">{{ $t->statusLabel() }}</td>
                            <td class="py-3.5 pr-4 text-right space-x-1">
                                <a href="{{ route('perbaikan.show', $t) }}" class="inline-block rounded-full border border-gray-200 bg-white px-3 py-1 text-[11px] font-medium text-gray-700 hover:bg-gray-50">Detail</a>
                                <button
                                    type="button"
                                    data-modal-open="modalKelolaTiket"
                                    data-manage-url="{{ route('perbaikan.manage', $t) }}"
                                    data-ticket-title="{{ $t->ticket_number }} — {{ $t->title }}"
                                    data-ticket-status="{{ $t->status === 'dilaporkan' ? 'diverifikasi' : $t->status }}"
                                    data-ticket-cost="{{ (int) ($t->maintenanceTask?->total_cost ?? 0) }}"
                                    class="manage-ticket-btn rounded-full bg-[#1A1A1A] px-3.5 py-1 text-[11px] font-medium text-white hover:bg-black"
                                >
                                    Kelola
                                </button>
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

    <x-simas.modal id="modalLaporRusak" title="Buat Laporan Kerusakan" subtitle="Sertakan foto bukti dan tingkat urgensi agar segera ditindaklanjuti">
        <form action="{{ route('perbaikan.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3.5">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Aset / Ruangan</label>
                    <select name="target_selection" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        <optgroup label="Aset Inventaris">
                            @foreach ($assets as $a)
                                <option value="asset:{{ $a->id }}">{{ $a->inventory_code }} — {{ $a->name }}</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Kerusakan Fisik Ruangan">
                            @foreach ($rooms as $r)
                                <option value="room:{{ $r->id }}">Ruangan — {{ $r->name }}</option>
                            @endforeach
                        </optgroup>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Tingkat Urgensi</label>
                    <select name="urgency" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        <option value="rendah">Rendah</option>
                        <option value="sedang" selected>Sedang</option>
                        <option value="tinggi">Tinggi</option>
                        <option value="darurat">Darurat</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Judul Keluhan</label>
                <input type="text" name="title" placeholder="Contoh: AC meneteskan air di atas meja guru" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Deskripsi Kerusakan</label>
                <textarea rows="3" name="description" placeholder="Jelaskan kronologi atau gejala kerusakan..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required></textarea>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Foto Bukti (Maks. 3 Foto)</label>
                <input type="file" name="photos[]" multiple accept="image/*" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3 py-1.5 text-[12px] text-gray-600" />
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#F05A28] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-[#DF4819]">Kirim Laporan</button>
            </div>
        </form>
    </x-simas.modal>

    <x-simas.modal id="modalKelolaTiket" title="Penugasan &amp; Progres Perbaikan" subtitle="Tugaskan teknisi atau perbarui rincian biaya servis">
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
                    <input id="manageCost" type="number" name="total_cost" placeholder="450000" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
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
    </script>
</x-simas.app-shell>
