<x-simas.app-shell title="Dashboard Pimpinan | E-Sarpras" active-nav="overview">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Ringkasan Eksekutif Pimpinan</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Pemantauan aset sekolah, kelayakan ruang, dan persetujuan usulan anggaran.</p>
        </div>
        <a href="{{ route('laporan.index') }}" class="rounded-full bg-[#1A1A1A] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-black transition">
            Unduh Laporan KIB / DIR
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
        <x-simas.kpi-card
            title="Total Nilai Aset"
            :value="$totalAssetValueCompact"
            :trend="$totalAssets > 0 ? 'Aktif' : 'Kosong'"
            :trend-up="$totalAssets > 0"
            :subtitle="$totalAssets > 0 ? 'Semua sumber dana' : 'Belum ada aset diinput'"
            variant="orange"
        />
        <x-simas.kpi-card
            title="Aset Kondisi Baik"
            :value="$totalAssets > 0 ? $baikPercent.'%' : 'Belum Ada'"
            :trend="$totalAssets > 0 ? ($baikPercent >= 80 ? 'Terjaga' : 'Perlu Cek') : '0%'"
            :trend-up="$totalAssets > 0 && $baikPercent >= 80"
            :subtitle="$totalAssets > 0 ? $baikAssets.' dari '.$totalAssets.' unit' : 'Aset belum diinputkan'"
        />
        <x-simas.kpi-card
            title="Ruang Butuh Rehab"
            :value="(string) $rehabRoomsCount"
            :trend="$totalRooms > 0 ? $rehabPercent.'%' : '0%'"
            :trend-up="false"
            :subtitle="$totalRooms > 0 ? 'Dari '.$totalRooms.' ruangan' : 'Belum ada ruangan'"
        />
        <x-simas.kpi-card
            title="Usulan Menunggu ACC"
            :value="(string) $pendingCount"
            :trend="$pendingCount > 0 ? $pendingAmountCompact : '0 Usulan'"
            :trend-up="$pendingCount > 0"
            :subtitle="$pendingCount > 0 ? 'Perlu keputusan' : 'Tidak ada antrean'"
        />
    </div>

    <!-- 3 Fokus Tugas Kepala Sekolah -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5 mb-5">
        <a href="{{ route('denah.index') }}" class="card-soft px-4 py-3.5 hover:border-gray-300 transition flex items-center justify-between gap-3">
            <div class="min-w-0">
                <div class="text-[10.5px] font-bold uppercase tracking-[0.02em] text-gray-400">1. Pengawasan Ruang</div>
                <div class="text-[13.5px] font-semibold text-gray-900 mt-0.5 truncate">Denah Kondisi Sekolah</div>
                <p class="text-[11.5px] text-gray-500 mt-0.5 truncate">Pantau status kelayakan tiap ruangan.</p>
            </div>
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#F8F9FB] text-gray-500"><x-simas.icon name="arrow-right" class="w-4 h-4" /></span>
        </a>
        <a href="{{ route('anggaran.index') }}" class="card-soft px-4 py-3.5 hover:border-gray-300 transition flex items-center justify-between gap-3">
            <div class="min-w-0">
                <div class="text-[10.5px] font-bold uppercase tracking-[0.02em] text-[#F05A28]">2. Keputusan Anggaran</div>
                <div class="text-[13.5px] font-semibold text-gray-900 mt-0.5 truncate">ACC / Revisi Usulan</div>
                <p class="text-[11.5px] text-gray-500 mt-0.5 truncate">Tinjau pengadaan &amp; rehab jurusan.</p>
            </div>
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#FFF0EB] text-[#F05A28]"><x-simas.icon name="arrow-right" class="w-4 h-4" /></span>
        </a>
        <a href="{{ route('laporan.index') }}" class="card-soft px-4 py-3.5 hover:border-gray-300 transition flex items-center justify-between gap-3">
            <div class="min-w-0">
                <div class="text-[10.5px] font-bold uppercase tracking-[0.02em] text-gray-400">3. Pertanggungjawaban</div>
                <div class="text-[13.5px] font-semibold text-gray-900 mt-0.5 truncate">Laporan KIB &amp; DIR</div>
                <p class="text-[11.5px] text-gray-500 mt-0.5 truncate">Ekspor resmi PDF/Excel untuk audit.</p>
            </div>
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#F8F9FB] text-gray-500"><x-simas.icon name="arrow-right" class="w-4 h-4" /></span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <section class="lg:col-span-6 card-soft p-5">
            <div class="flex items-center justify-between gap-2 mb-3.5">
                <h2 class="text-[15px] font-semibold text-[#111827]">Antrean Menunggu ACC</h2>
                <span class="rounded-full bg-[#FFF0EB] px-2.5 py-0.5 text-[11px] font-semibold text-[#F05A28] tabular-nums">{{ $pendingCount }} usulan</span>
            </div>
            <div class="flex flex-col gap-2.5">
                @forelse ($pendingProposals as $item)
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-[#F8F9FB] p-3.5 border border-gray-100">
                        <div class="min-w-0">
                            <div class="text-[11px] font-semibold text-[#F05A28] tabular-nums">{{ $item->proposal_number }} • {{ $item->department?->name ?? '-' }} • {{ $item->priorityLabel() }}</div>
                            <div class="text-[13.5px] font-semibold text-gray-900 mt-0.5 truncate">{{ $item->title }}</div>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="text-[13px] font-bold text-gray-900 tabular-nums">{{ \App\Support\SimasFormat::rupiah($item->estimated_total_cost) }}</span>
                            @if (auth()->user()?->hasRole('kepala_sekolah'))
                                <button
                                    type="button"
                                    data-modal-open="modalApprovalKepsek"
                                    data-decide-url="{{ route('anggaran.decide', $item) }}"
                                    data-proposal-title="{{ $item->proposal_number }} - {{ $item->title }}"
                                    data-proposal-amount="{{ (int) $item->estimated_total_cost }}"
                                    class="approve-kepsek-btn rounded-full bg-[#1A1A1A] px-3.5 py-1.5 text-[11.5px] font-medium text-white hover:bg-black"
                                >
                                    Tinjau
                                </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl bg-[#F8F9FB] p-6 border border-gray-100 text-center text-[12.5px] text-gray-400">
                        Tidak ada antrean usulan yang menunggu ACC.
                    </div>
                @endforelse
            </div>
        </section>

        <section class="lg:col-span-6 card-soft p-5">
            <div class="flex items-center justify-between gap-2 mb-3.5">
                <h2 class="text-[15px] font-semibold text-[#111827]">Daftar Usulan Terbaru</h2>
                <a href="{{ route('anggaran.index') }}" class="inline-flex items-center gap-1 rounded-full bg-[#F8F9FB] border border-gray-200 px-3 py-1 text-[11.5px] font-medium text-gray-700 hover:bg-gray-100 transition">
                    <span>Semua Usulan</span>
                    <x-simas.icon name="arrow-right" class="w-3 h-3" />
                </a>
            </div>
            <div class="flex flex-col gap-2.5">
                @forelse ($recentProposals as $prop)
                    @php
                        $propBadge = match ($prop->status) {
                            'disetujui', 'direalisasikan' => 'bg-emerald-50 text-emerald-700',
                            'ditolak' => 'bg-rose-50 text-rose-700',
                            'direview' => 'bg-amber-50 text-amber-700',
                            default => 'bg-sky-50 text-sky-700',
                        };
                        $canKepsekClick = auth()->user()?->hasRole('kepala_sekolah') && $prop->status !== 'direalisasikan';
                    @endphp
                    @if ($canKepsekClick)
                        <button
                            type="button"
                            data-modal-open="modalApprovalKepsek"
                            data-decide-url="{{ route('anggaran.decide', $prop) }}"
                            data-proposal-title="{{ $prop->proposal_number }} - {{ $prop->title }}"
                            data-proposal-amount="{{ (int) ($prop->approved_amount ?? $prop->estimated_total_cost) }}"
                            data-proposal-status="{{ $prop->status === 'diajukan' ? 'disetujui' : $prop->status }}"
                            class="approve-kepsek-btn w-full text-left flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-[#F8F9FB] p-3.5 border border-gray-100 hover:border-[#F05A28]/50 hover:bg-white transition cursor-pointer"
                        >
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 text-[11px] text-gray-500 tabular-nums">
                                    <span class="font-semibold text-gray-700">{{ $prop->proposal_number }}</span>
                                    <span>•</span>
                                    <span class="truncate">{{ $prop->department?->name ?? '-' }}</span>
                                </div>
                                <div class="text-[13.5px] font-semibold text-gray-900 mt-0.5 truncate">{{ $prop->title }}</div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="text-[12.5px] font-bold text-gray-900 tabular-nums">{{ \App\Support\SimasFormat::rupiah((float) $prop->approved_amount > 0 ? $prop->approved_amount : $prop->estimated_total_cost) }}</span>
                                <span class="rounded-full px-2.5 py-0.5 text-[10.5px] font-semibold {{ $propBadge }}">{{ $prop->statusLabel() }}</span>
                            </div>
                        </button>
                    @else
                        <a href="{{ route('anggaran.index', ['search' => $prop->proposal_number]) }}" class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-[#F8F9FB] p-3.5 border border-gray-100 hover:border-gray-300 transition">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 text-[11px] text-gray-500 tabular-nums">
                                    <span class="font-semibold text-gray-700">{{ $prop->proposal_number }}</span>
                                    <span>•</span>
                                    <span class="truncate">{{ $prop->department?->name ?? '-' }}</span>
                                </div>
                                <div class="text-[13.5px] font-semibold text-gray-900 mt-0.5 truncate">{{ $prop->title }}</div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="text-[12.5px] font-bold text-gray-900 tabular-nums">{{ \App\Support\SimasFormat::rupiah((float) $prop->approved_amount > 0 ? $prop->approved_amount : $prop->estimated_total_cost) }}</span>
                                <span class="rounded-full px-2.5 py-0.5 text-[10.5px] font-semibold {{ $propBadge }}">{{ $prop->statusLabel() }}</span>
                            </div>
                        </a>
                    @endif
                @empty
                    <div class="rounded-2xl bg-[#F8F9FB] p-6 border border-gray-100 text-center text-[12.5px] text-gray-400">
                        Belum ada usulan anggaran yang tercatat.
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    @if (auth()->user()?->hasRole('kepala_sekolah'))
        <x-simas.modal id="modalApprovalKepsek" title="Keputusan Persetujuan Anggaran" subtitle="Keputusan akan langsung diteruskan ke Waka Sarpras & Bendahara">
            <form id="kepsekDecisionForm" action="#" method="POST" class="flex flex-col gap-3.5">
                @csrf
                <div id="kepsekProposalBadge" class="rounded-xl bg-[#F8F9FB] px-3.5 py-2 text-[12px] font-semibold text-gray-800 border border-gray-100"></div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Keputusan</label>
                        <select id="kepsekStatusSelect" name="status" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                            <option value="disetujui">Disetujui</option>
                            <option value="direview">Perlu Revisi</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Nominal Disetujui (Rp)</label>
                        <input id="kepsekAmountInput" type="text" data-rupiah-input name="approved_amount" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                    </div>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Catatan Pimpinan</label>
                    <textarea rows="2" name="revision_notes" placeholder="Setuju, segera proses pengadaan melalui dana BOS..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Keputusan</button>
                </div>
            </form>
        </x-simas.modal>

        <script>
            document.querySelectorAll('.approve-kepsek-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.getElementById('kepsekDecisionForm').action = btn.dataset.decideUrl;
                    document.getElementById('kepsekProposalBadge').textContent = btn.dataset.proposalTitle;
                    document.getElementById('kepsekAmountInput').value = btn.dataset.proposalAmount;
                    const statusSel = document.getElementById('kepsekStatusSelect');
                    if (statusSel && btn.dataset.proposalStatus) {
                        statusSel.value = btn.dataset.proposalStatus;
                    }
                });
            });
        </script>
    @endif
</x-simas.app-shell>
