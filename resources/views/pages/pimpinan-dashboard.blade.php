<x-simas.app-shell title="Dashboard Pimpinan — SIMAS Sekolah" active-nav="overview" user-name="Drs. Hanif Saeful" user-email="kepsek@smk.sch.id">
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
        <x-simas.kpi-card title="Total Nilai Aset" value="Rp 2,48 M" trend="5%" :trend-up="true" subtitle="Semua sumber dana" variant="orange" />
        <x-simas.kpi-card title="Aset Kondisi Baik" value="94.8%" trend="2%" :trend-up="true" subtitle="1.248 dari 1.312 unit" />
        <x-simas.kpi-card title="Ruang Butuh Rehab" value="5" trend="21%" :trend-up="false" subtitle="Dari 24 ruangan" />
        <x-simas.kpi-card title="Usulan Menunggu ACC" value="2" trend="Rp 129,5 Jt" :trend-up="true" subtitle="Perlu keputusan" />
    </div>

    <section class="card-soft p-5">
        <h2 class="text-[15px] font-semibold text-[#111827] mb-4">Antrean Persetujuan Usulan Anggaran</h2>
        <div class="flex flex-col gap-3">
            @foreach ([
                ['code' => 'USL-2026-02', 'title' => 'Pengadaan 10 Unit PC Lab RPL', 'unit' => 'Jurusan RPL • P2', 'amount' => 'Rp 115.000.000'],
                ['code' => 'USL-2026-03', 'title' => 'Penggantian 2 Unit AC Ruang Guru', 'unit' => 'Kurikulum • P1 Mendesak', 'amount' => 'Rp 14.500.000'],
            ] as $item)
                <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-[#F8F9FB] p-4 border border-gray-100">
                    <div>
                        <div class="text-[11px] font-semibold text-[#F05A28] tabular-nums">{{ $item['code'] }} • {{ $item['unit'] }}</div>
                        <div class="text-[14px] font-semibold text-gray-900 mt-0.5">{{ $item['title'] }}</div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-[14px] font-bold text-gray-900 tabular-nums mr-2">{{ $item['amount'] }}</span>
                        <button type="button" data-modal-open="modalApprovalKepsek" class="rounded-full bg-[#1A1A1A] px-4 py-2 text-[12px] font-medium text-white hover:bg-black">
                            Tinjau &amp; Putuskan
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <x-simas.modal id="modalApprovalKepsek" title="Keputusan Persetujuan Anggaran" subtitle="Keputusan akan langsung diteruskan ke Waka Sarpras &amp; Bendahara">
        <form action="#" method="POST" class="flex flex-col gap-3.5">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Keputusan</label>
                    <select class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option>Disetujui</option>
                        <option>Perlu Revisi</option>
                        <option>Ditolak</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Nominal Disetujui (Rp)</label>
                    <input type="number" value="14500000" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Catatan Pimpinan</label>
                <textarea rows="2" placeholder="Setuju, segera proses pengadaan melalui dana BOS..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Keputusan</button>
            </div>
        </form>
    </x-simas.modal>
</x-simas.app-shell>

