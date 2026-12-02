<x-simas.app-shell title="Usulan Kebutuhan & Anggaran — SIMAS Sekolah" active-nav="anggaran">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Perencanaan Kebutuhan &amp; Anggaran</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Usulan pengadaan baru, rehabilitasi ruangan, dan persetujuan anggaran pimpinan.</p>
        </div>
        @if (auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']))
            <button type="button" data-modal-open="modalUsulanAnggaran" class="rounded-full bg-[#1A1A1A] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-black transition">
                + Ajukan Usulan Baru
            </button>
        @endif
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
        <x-simas.kpi-card :title="'Total Diajukan ('.$fiscalYear.')'" :value="$totalProposedCompact" :trend="$totalProposedCount.' Usulan'" :trend-up="true" subtitle="Tahun anggaran" variant="orange" />
        <x-simas.kpi-card title="Anggaran Disetujui" :value="$totalApprovedCompact" :trend="$approvedPercent.'%'" :trend-up="true" subtitle="Siap realisasi" />
        <x-simas.kpi-card title="Menunggu Review" :value="(string) $pendingReviewCount" trend="Pending" :trend-up="false" subtitle="Waka & Kepsek" />
        <x-simas.kpi-card title="Prioritas P1 (Mendesak)" :value="(string) $p1Count" trend="Urgent" :trend-up="false" subtitle="Terkait aset rusak" />
    </div>

    <section class="card-soft p-5">
        <form method="GET" action="{{ route('anggaran.index') }}" class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div class="flex flex-wrap items-center gap-2">
                <select name="status" onchange="this.form.submit()" class="simas-select rounded-full px-4 py-1.5 text-[12px] font-medium">
                    <option value="">Semua Status</option>
                    <option value="diajukan" @selected($status === 'diajukan')>Diajukan</option>
                    <option value="direview" @selected($status === 'direview')>Direview</option>
                    <option value="disetujui" @selected($status === 'disetujui')>Disetujui</option>
                    <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
                    <option value="direalisasikan" @selected($status === 'direalisasikan')>Direalisasikan</option>
                </select>
                <select name="priority" onchange="this.form.submit()" class="simas-select rounded-full px-4 py-1.5 text-[12px] font-medium">
                    <option value="">Semua Prioritas</option>
                    <option value="P1" @selected($priority === 'P1')>P1 - Mendesak</option>
                    <option value="P2" @selected($priority === 'P2')>P2 - Penting</option>
                    <option value="P3" @selected($priority === 'P3')>P3 - Penunjang</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari usulan atau jurusan..." class="rounded-full border border-gray-200 bg-[#F8F9FB] px-4 py-1.5 text-[12px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:border-gray-400 w-60" />
                <button type="submit" class="rounded-full border border-gray-200 bg-white px-3.5 py-1.5 text-[12px] font-medium text-gray-700 hover:bg-gray-50">Cari</button>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8F9FB] text-[11.5px] font-medium text-gray-500">
                        <th class="py-3 pl-4 pr-3 rounded-l-xl">Kode Usulan</th>
                        <th class="py-3 px-3">Judul Kebutuhan</th>
                        <th class="py-3 px-3">Unit Pengusul</th>
                        <th class="py-3 px-3">Jenis</th>
                        <th class="py-3 px-3">Prioritas</th>
                        <th class="py-3 px-3">Estimasi Anggaran</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 pr-4 rounded-r-xl text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-[12.5px]">
                    @forelse ($proposals as $p)
                        @php
                            $st = match($p->status) {
                                'disetujui', 'direalisasikan' => ['text-emerald-600', 'bg-emerald-500'],
                                'direview' => ['text-amber-600', 'bg-amber-500'],
                                'ditolak' => ['text-rose-600', 'bg-rose-500'],
                                default => ['text-gray-600', 'bg-gray-400'],
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3.5 pl-4 pr-3 font-semibold text-gray-900 tabular-nums">{{ $p->proposal_number }}</td>
                            <td class="py-3.5 px-3 font-medium text-gray-900">{{ $p->title }}</td>
                            <td class="py-3.5 px-3 text-gray-600">{{ $p->department?->name ?? '-' }}</td>
                            <td class="py-3.5 px-3 text-gray-600">{{ $p->typeLabel() }}</td>
                            <td class="py-3.5 px-3 font-medium text-[#F05A28]">{{ $p->priorityLabel() }}</td>
                            <td class="py-3.5 px-3 font-semibold text-gray-900 tabular-nums">{{ \App\Support\SimasFormat::rupiah($p->estimated_total_cost) }}</td>
                            <td class="py-3.5 px-3">
                                <span class="inline-flex items-center gap-1.5 font-medium {{ $st[0] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $st[1] }}"></span>{{ $p->statusLabel() }}
                                </span>
                            </td>
                            <td class="py-3.5 pr-4 text-right">
                                @if (auth()->user()?->hasAnyRole(['kepala_sekolah', 'waka_sarpras']))
                                    <button
                                        type="button"
                                        data-modal-open="modalDecideAnggaran"
                                        data-decide-url="{{ route('anggaran.decide', $p) }}"
                                        data-proposal-title="{{ $p->proposal_number }} — {{ $p->title }}"
                                        data-proposal-amount="{{ (int) ($p->approved_amount ?? $p->estimated_total_cost) }}"
                                        data-proposal-status="{{ $p->status === 'diajukan' ? 'disetujui' : $p->status }}"
                                        class="decide-proposal-btn rounded-full bg-[#1A1A1A] px-3.5 py-1 text-[11px] font-medium text-white hover:bg-black"
                                    >
                                        Review
                                    </button>
                                @else
                                    <span class="text-[11px] text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-gray-400">Belum ada usulan anggaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($proposals->hasPages())
            <div class="mt-4">{{ $proposals->links() }}</div>
        @endif
    </section>

    <x-simas.modal id="modalUsulanAnggaran" title="Ajukan Usulan Kebutuhan &amp; Anggaran" subtitle="Usulan dapat ditautkan ke aset rusak berat sebagai dasar prioritas">
        <form action="{{ route('anggaran.store') }}" method="POST" class="flex flex-col gap-3.5">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Jenis Usulan</label>
                    <select name="proposal_type" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        <option value="pengadaan_baru">Pengadaan Barang Baru</option>
                        <option value="rehabilitasi_ruang">Rehabilitasi Ruangan</option>
                        <option value="penggantian_aset">Penggantian Aset Rusak</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Skala Prioritas</label>
                    <select name="priority" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        <option value="P1">P1 - Mendesak</option>
                        <option value="P2" selected>P2 - Penting</option>
                        <option value="P3">P3 - Penunjang</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Unit Pengusul</label>
                    <select name="department_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}" @selected(auth()->user()?->department_id === $dept->id)>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Ruangan Terkait (Opsional)</label>
                    <select name="room_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option value="">-- Umum --</option>
                        @foreach ($rooms as $r)
                            <option value="{{ $r->id }}">{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Judul Kebutuhan / Item</label>
                <input type="text" name="title" placeholder="Contoh: Pengadaan 10 Unit PC Lab RPL" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Volume / Qty</label>
                    <input type="number" name="volume" value="1" min="1" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Estimasi Total (Rp)</label>
                    <input type="number" name="estimated_total_cost" placeholder="15000000" min="0" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Sumber Dana</label>
                    <select name="planned_funding_source" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        <option value="bos">BOS</option>
                        <option value="apbd">APBD</option>
                        <option value="komite">Komite</option>
                        <option value="hibah">Hibah</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Alasan / Justifikasi Kebutuhan</label>
                <textarea rows="2" name="description" placeholder="Unit lama sudah rusak berat dan mengganggu praktik siswa..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Kirim Usulan</button>
            </div>
        </form>
    </x-simas.modal>

    <x-simas.modal id="modalDecideAnggaran" title="Review &amp; Keputusan Usulan" subtitle="Tetapkan status persetujuan dan nominal anggaran">
        <form id="decideProposalForm" action="#" method="POST" class="flex flex-col gap-3.5">
            @csrf
            <div id="decideProposalBadge" class="rounded-xl bg-[#F8F9FB] px-3.5 py-2 text-[12px] font-semibold text-gray-800 border border-gray-100"></div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Keputusan</label>
                    <select id="decideProposalStatus" name="status" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option value="direview">Direview</option>
                        <option value="disetujui">Disetujui</option>
                        <option value="direalisasikan">Direalisasikan</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Nominal Disetujui (Rp)</label>
                    <input id="decideProposalAmount" type="number" name="approved_amount" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px]" />
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Catatan Pimpinan / Sarpras</label>
                <textarea rows="2" name="revision_notes" placeholder="Catatan persetujuan atau revisi..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px]"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Keputusan</button>
            </div>
        </form>
    </x-simas.modal>

    <script>
        document.querySelectorAll('.decide-proposal-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('decideProposalForm').action = btn.dataset.decideUrl;
                document.getElementById('decideProposalBadge').textContent = btn.dataset.proposalTitle;
                document.getElementById('decideProposalAmount').value = btn.dataset.proposalAmount;
                document.getElementById('decideProposalStatus').value = btn.dataset.proposalStatus;
            });
        });
    </script>
</x-simas.app-shell>
