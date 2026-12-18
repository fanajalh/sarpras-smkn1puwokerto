<x-simas.app-shell title="Usulan Kebutuhan & Anggaran | E-Sarpras" active-nav="anggaran">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Perencanaan Kebutuhan &amp; Anggaran</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Usulan pengadaan baru, rehabilitasi ruangan, dan persetujuan anggaran pimpinan.</p>
        </div>
        @if (auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']))
            <button type="button" data-modal-open="modalUsulanAnggaran" class="inline-flex items-center gap-1.5 h-10 rounded-full bg-[#1A1A1A] px-5 text-[13px] font-medium text-white hover:bg-black transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                <span>Ajukan Usulan Baru</span>
            </button>
        @endif
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
        <x-simas.kpi-card :title="'Total Diajukan ('.$fiscalYear.')'" :value="$totalProposedCompact" :trend="$totalProposedCount.' Usulan'" :trend-up="true" subtitle="Tahun anggaran" variant="orange">
            <x-slot:icon>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
            </x-slot:icon>
        </x-simas.kpi-card>
        <x-simas.kpi-card title="Anggaran Disetujui" :value="$totalApprovedCompact" :trend="$approvedPercent.'%'" :trend-up="true" subtitle="Siap realisasi">
            <x-slot:icon>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
            </x-slot:icon>
        </x-simas.kpi-card>
        <x-simas.kpi-card title="Menunggu Review" :value="(string) $pendingReviewCount" trend="Pending" :trend-up="false" subtitle="Menunggu Kepsek">
            <x-slot:icon>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </x-slot:icon>
        </x-simas.kpi-card>
        <x-simas.kpi-card title="Prioritas P1 (Mendesak)" :value="(string) $p1Count" trend="Urgent" :trend-up="false" subtitle="Terkait aset rusak">
            <x-slot:icon>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
            </x-slot:icon>
        </x-simas.kpi-card>
    </div>

    <section class="card-soft p-5">
        <form method="GET" action="{{ route('anggaran.index') }}" class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <h2 class="text-[15px] font-semibold text-[#111827]">Daftar Usulan Anggaran</h2>
            <div class="flex flex-wrap items-center gap-2">
                <select name="status" onchange="this.form.submit()" class="simas-select h-9 rounded-full px-3.5 text-[12px] font-medium">
                    <option value="">Semua Status</option>
                    <option value="diajukan" @selected($status === 'diajukan')>Diajukan</option>
                    <option value="direview" @selected($status === 'direview')>Direview</option>
                    <option value="disetujui" @selected($status === 'disetujui')>Disetujui</option>
                    <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
                    <option value="direalisasikan" @selected($status === 'direalisasikan')>Direalisasikan</option>
                </select>
                <select name="priority" onchange="this.form.submit()" class="simas-select h-9 rounded-full px-3.5 text-[12px] font-medium">
                    <option value="">Semua Prioritas</option>
                    <option value="P1" @selected($priority === 'P1')>P1 - Mendesak</option>
                    <option value="P2" @selected($priority === 'P2')>P2 - Penting</option>
                    <option value="P3" @selected($priority === 'P3')>P3 - Penunjang</option>
                </select>
                <div class="relative">
                    <svg class="w-3.5 h-3.5 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari usulan atau jurusan..." class="h-9 rounded-full border border-gray-200 bg-[#F8F9FB] pl-9 pr-4 text-[12px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:border-[#1A1A1A] w-56" />
                </div>
                <button type="submit" class="inline-flex items-center justify-center h-9 rounded-full bg-[#1A1A1A] px-4 text-[12px] font-medium text-white hover:bg-black transition">Cari</button>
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
                            $stBadge = match($p->status) {
                                'disetujui', 'direalisasikan' => 'bg-emerald-50 text-emerald-700',
                                'direview' => 'bg-amber-50 text-amber-700',
                                'ditolak' => 'bg-rose-50 text-rose-700',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3.5 pl-4 pr-3 font-semibold text-gray-900 tabular-nums whitespace-nowrap">{{ $p->proposal_number }}</td>
                            <td class="py-3.5 px-3 font-medium text-gray-900">{{ $p->title }}</td>
                            <td class="py-3.5 px-3 text-gray-600 whitespace-nowrap">{{ $p->department?->name ?? '-' }}</td>
                            <td class="py-3.5 px-3 text-gray-600 whitespace-nowrap">{{ $p->typeLabel() }}</td>
                            <td class="py-3.5 px-3 font-medium text-[#F05A28] whitespace-nowrap">{{ $p->priorityLabel() }}</td>
                            <td class="py-3.5 px-3 font-semibold text-gray-900 tabular-nums whitespace-nowrap">{{ \App\Support\SimasFormat::rupiah($p->estimated_total_cost) }}</td>
                            <td class="py-3.5 px-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold whitespace-nowrap {{ $stBadge }}">
                                    {{ $p->statusLabel() }}
                                </span>
                            </td>
                            <td class="py-3.5 pr-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    @if (auth()->user()?->hasRole('kepala_sekolah') && $p->status !== 'direalisasikan')
                                        <button
                                            type="button"
                                            data-modal-open="modalDecideAnggaran"
                                            data-decide-url="{{ route('anggaran.decide', $p) }}"
                                            data-proposal-title="{{ $p->proposal_number }} - {{ $p->title }}"
                                            data-proposal-amount="{{ (int) ($p->approved_amount ?? $p->estimated_total_cost) }}"
                                            data-proposal-status="{{ $p->status === 'diajukan' ? 'disetujui' : $p->status }}"
                                            class="decide-proposal-btn inline-flex items-center justify-center h-7 rounded-full bg-[#1A1A1A] px-3.5 text-[11px] font-medium text-white hover:bg-black"
                                        >
                                            Review
                                        </button>
                                    @endif

                                    @if (auth()->user()?->hasRole('waka_sarpras') && $p->status === 'disetujui')
                                        <form action="{{ route('anggaran.realize', $p) }}" method="POST" class="inline" data-confirm="Tandai usulan {{ $p->proposal_number }} ({{ $p->title }}) sudah direalisasikan?" data-confirm-title="Konfirmasi Realisasi" data-confirm-ok="Ya, Realisasikan">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center justify-center h-7 rounded-full bg-[#F05A28] px-3.5 text-[11px] font-semibold text-white hover:bg-[#DF4819] transition">
                                                Realisasikan
                                            </button>
                                        </form>
                                    @endif

                                    @if (auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']) && ! in_array($p->status, ['disetujui', 'direalisasikan'], true))
                                        <button
                                            type="button"
                                            data-modal-open="modalEditAnggaran"
                                            data-update-url="{{ route('anggaran.update', $p) }}"
                                            data-proposal-number="{{ $p->proposal_number }}"
                                            data-proposal-type="{{ $p->proposal_type }}"
                                            data-priority="{{ $p->priority }}"
                                            data-department-id="{{ $p->department_id }}"
                                            data-room-id="{{ $p->room_id ?? '' }}"
                                            data-title="{{ $p->title }}"
                                            data-volume="{{ (int) $p->volume }}"
                                            data-cost="{{ (int) $p->estimated_total_cost }}"
                                            data-funding="{{ $p->planned_funding_source }}"
                                            data-description="{{ $p->description ?? '' }}"
                                            class="edit-proposal-btn inline-flex items-center justify-center h-7 rounded-full border border-gray-200 bg-white px-3 text-[11px] font-medium text-gray-700 hover:bg-gray-50"
                                        >
                                            Edit
                                        </button>
                                        <form action="{{ route('anggaran.destroy', $p) }}" method="POST" class="inline" data-confirm="Hapus usulan {{ $p->proposal_number }} ({{ $p->title }})?" data-confirm-title="Hapus Usulan Anggaran" data-confirm-ok="Ya, Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center h-7 rounded-full bg-rose-50 px-3 text-[11px] font-medium text-rose-600 hover:bg-rose-100 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @elseif ($p->status === 'direalisasikan')
                                        <span class="text-[11px] font-medium text-emerald-700">Sudah Direalisasikan</span>
                                    @elseif (! auth()->user()?->hasRole('kepala_sekolah') && ! auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']))
                                        <span class="text-[11px] text-gray-400">-</span>
                                    @endif
                                </div>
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

    <x-simas.modal id="modalUsulanAnggaran" title="Ajukan Usulan Kebutuhan & Anggaran" subtitle="Usulan dapat ditautkan ke aset rusak berat sebagai dasar prioritas">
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
                        @if ($departments->isEmpty())
                            <option value="">Belum ada unit kerja (tambah di Pengaturan / Ruangan)</option>
                        @else
                            @foreach ($departments as $dept)
                                <option value="{{ $dept->id }}" @selected(auth()->user()?->department_id === $dept->id)>{{ $dept->name }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Ruangan Terkait (Opsional)</label>
                    <select name="room_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option value="">Umum</option>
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
                    <input type="text" data-rupiah-input name="estimated_total_cost" placeholder="15.000.000" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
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

    @if (auth()->user()?->hasRole('kepala_sekolah'))
        <x-simas.modal id="modalDecideAnggaran" title="Review & Keputusan Usulan" subtitle="Tetapkan status persetujuan dan nominal anggaran">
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
                        <input id="decideProposalAmount" type="text" data-rupiah-input name="approved_amount" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px]" />
                    </div>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Catatan Kepala Sekolah</label>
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
    @endif

    @if (auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']))
        <x-simas.modal id="modalEditAnggaran" title="Edit Usulan Anggaran" subtitle="Perbarui rincian usulan sebelum direalisasikan">
            <form id="editProposalForm" action="#" method="POST" class="flex flex-col gap-3.5">
                @csrf
                @method('PUT')
                <div id="editProposalBadge" class="rounded-xl bg-[#F8F9FB] px-3.5 py-2 text-[12px] font-semibold text-gray-800 border border-gray-100"></div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Jenis Usulan</label>
                        <select id="editProposalType" name="proposal_type" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                            <option value="pengadaan_baru">Pengadaan Barang Baru</option>
                            <option value="rehabilitasi_ruang">Rehabilitasi Ruangan</option>
                            <option value="penggantian_aset">Penggantian Aset Rusak</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Skala Prioritas</label>
                        <select id="editProposalPriority" name="priority" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                            <option value="P1">P1 - Mendesak</option>
                            <option value="P2">P2 - Penting</option>
                            <option value="P3">P3 - Penunjang</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Unit Pengusul</label>
                        <select id="editProposalDept" name="department_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                            @foreach ($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Ruangan Terkait (Opsional)</label>
                        <select id="editProposalRoom" name="room_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                            <option value="">Umum</option>
                            @foreach ($rooms as $r)
                                <option value="{{ $r->id }}">{{ $r->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Judul Kebutuhan / Item</label>
                    <input id="editProposalTitle" type="text" name="title" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Volume / Qty</label>
                        <input id="editProposalVolume" type="number" name="volume" min="1" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Estimasi Total (Rp)</label>
                        <input id="editProposalCost" type="text" data-rupiah-input name="estimated_total_cost" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Sumber Dana</label>
                        <select id="editProposalFunding" name="planned_funding_source" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                            <option value="bos">BOS</option>
                            <option value="apbd">APBD</option>
                            <option value="komite">Komite</option>
                            <option value="hibah">Hibah</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Keterangan / Justifikasi</label>
                    <textarea id="editProposalDesc" rows="2" name="description" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Perubahan</button>
                </div>
            </form>
        </x-simas.modal>

        <script>
            document.querySelectorAll('.edit-proposal-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.getElementById('editProposalForm').action = btn.dataset.updateUrl;
                    document.getElementById('editProposalBadge').textContent = btn.dataset.proposalNumber;
                    document.getElementById('editProposalType').value = btn.dataset.proposalType;
                    document.getElementById('editProposalPriority').value = btn.dataset.priority;
                    document.getElementById('editProposalDept').value = btn.dataset.departmentId || '';
                    document.getElementById('editProposalRoom').value = btn.dataset.roomId || '';
                    document.getElementById('editProposalTitle').value = btn.dataset.title || '';
                    document.getElementById('editProposalVolume').value = btn.dataset.volume || '1';
                    document.getElementById('editProposalCost').value = btn.dataset.cost || '0';
                    document.getElementById('editProposalFunding').value = btn.dataset.funding || 'bos';
                    document.getElementById('editProposalDesc').value = btn.dataset.description || '';
                });
            });
        </script>
    @endif
</x-simas.app-shell>
