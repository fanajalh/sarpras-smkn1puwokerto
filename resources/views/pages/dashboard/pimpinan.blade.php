<x-simas.app-shell title="Dashboard Pimpinan — E-Sarpras" active-nav="overview">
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
        <x-simas.kpi-card title="Total Nilai Aset" :value="$totalAssetValueCompact" trend="Aktif" :trend-up="true" subtitle="Semua sumber dana" variant="orange" />
        <x-simas.kpi-card title="Aset Kondisi Baik" :value="$baikPercent.'%'" trend="Terjaga" :trend-up="true" :subtitle="$baikAssets.' dari '.$totalAssets.' unit'" />
        <x-simas.kpi-card title="Ruang Butuh Rehab" :value="(string) $rehabRoomsCount" :trend="$rehabPercent.'%'" :trend-up="false" :subtitle="'Dari '.$totalRooms.' ruangan'" />
        <x-simas.kpi-card title="Usulan Menunggu ACC" :value="(string) $pendingCount" :trend="$pendingAmountCompact" :trend-up="true" subtitle="Perlu keputusan" />
    </div>

    <!-- 3 Fokus Tugas Kepala Sekolah -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
        <a href="{{ route('denah.index') }}" class="card-soft p-4 hover:border-gray-300 transition flex items-start justify-between gap-3">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">1. Pengawasan Aset &amp; Ruang</div>
                <div class="text-[14px] font-semibold text-gray-900 mt-1">Lihat Denah Kondisi Sekolah</div>
                <p class="text-[12px] text-gray-500 mt-0.5">Pantau ruangan layak, perlu perhatian, dan rusak berat tanpa input harian.</p>
            </div>
            <span class="text-gray-400 pt-0.5"><x-simas.icon name="arrow-right" class="w-4 h-4" /></span>
        </a>
        <a href="{{ route('anggaran.index') }}" class="card-soft p-4 hover:border-gray-300 transition flex items-start justify-between gap-3">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#F05A28]">2. Keputusan Anggaran</div>
                <div class="text-[14px] font-semibold text-gray-900 mt-1">ACC / Revisi Usulan Pengadaan</div>
                <p class="text-[12px] text-gray-500 mt-0.5">Setujui atau tolak usulan pengadaan barang dan rehabilitasi gedung dari jurusan.</p>
            </div>
            <span class="text-gray-400 pt-0.5"><x-simas.icon name="arrow-right" class="w-4 h-4" /></span>
        </a>
        <a href="{{ route('laporan.index') }}" class="card-soft p-4 hover:border-gray-300 transition flex items-start justify-between gap-3">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">3. Pertanggungjawaban</div>
                <div class="text-[14px] font-semibold text-gray-900 mt-1">Unduh Laporan KIB &amp; DIR</div>
                <p class="text-[12px] text-gray-500 mt-0.5">Ekspor laporan resmi PDF/Excel untuk audit BOS, Komite, atau Dinas.</p>
            </div>
            <span class="text-gray-400 pt-0.5"><x-simas.icon name="arrow-right" class="w-4 h-4" /></span>
        </a>
    </div>

    <section class="card-soft p-5">
        <h2 class="text-[15px] font-semibold text-[#111827] mb-4">Antrean Persetujuan Usulan Anggaran</h2>
        <div class="flex flex-col gap-3">
            @forelse ($pendingProposals as $item)
                <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-[#F8F9FB] p-4 border border-gray-100">
                    <div>
                        <div class="text-[11px] font-semibold text-[#F05A28] tabular-nums">{{ $item->proposal_number }} • {{ $item->department?->name ?? '-' }} • {{ $item->priorityLabel() }}</div>
                        <div class="text-[14px] font-semibold text-gray-900 mt-0.5">{{ $item->title }}</div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-[14px] font-bold text-gray-900 tabular-nums mr-2">{{ \App\Support\SimasFormat::rupiah($item->estimated_total_cost) }}</span>
                        @if (auth()->user()?->hasRole('kepala_sekolah'))
                            <button
                                type="button"
                                data-modal-open="modalApprovalKepsek"
                                data-decide-url="{{ route('anggaran.decide', $item) }}"
                                data-proposal-title="{{ $item->proposal_number }} — {{ $item->title }}"
                                data-proposal-amount="{{ (int) $item->estimated_total_cost }}"
                                class="approve-kepsek-btn rounded-full bg-[#1A1A1A] px-4 py-2 text-[12px] font-medium text-white hover:bg-black"
                            >
                                Tinjau &amp; Putuskan
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="rounded-2xl bg-[#F8F9FB] p-6 border border-gray-100 text-center text-[12.5px] text-gray-400">
                    Seluruh usulan anggaran sudah ditinjau.
                </div>
            @endforelse
        </div>
    </section>

    @if (auth()->user()?->hasRole('kepala_sekolah'))
        <x-simas.modal id="modalApprovalKepsek" title="Keputusan Persetujuan Anggaran" subtitle="Keputusan akan langsung diteruskan ke Waka Sarpras & Bendahara">
            <form id="kepsekDecisionForm" action="#" method="POST" class="flex flex-col gap-3.5">
                @csrf
                <div id="kepsekProposalBadge" class="rounded-xl bg-[#F8F9FB] px-3.5 py-2 text-[12px] font-semibold text-gray-800 border border-gray-100"></div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Keputusan</label>
                        <select name="status" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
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
                });
            });
        </script>
    @endif
</x-simas.app-shell>
