<x-simas.app-shell title="Detail Aset — SIMAS Sekolah" active-nav="aset">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <a href="{{ route('aset.index') }}" class="text-[12px] font-medium text-gray-500 hover:text-gray-900">← Kembali ke Daftar Aset</a>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight mt-1">{{ $asset->name }}</h1>
        </div>
        <div class="flex items-center gap-2.5">
            @if (auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']))
                <button type="button" data-modal-open="modalMutasiDetail" class="rounded-full border border-gray-200 bg-white px-4 py-2 text-[12.5px] font-medium text-gray-800 hover:bg-gray-50">Mutasi Ruang</button>
                <a href="{{ route('aset.cetak-qr', ['room_id' => $asset->room_id]) }}" class="rounded-full bg-[#F05A28] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-[#DF4819]">Cetak Stiker QR</a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <!-- Left Profile + QR Card -->
        <section class="lg:col-span-4 card-soft p-5 flex flex-col gap-4">
            <div class="rounded-2xl bg-[#1A1A1A] p-5 text-white flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <span class="rounded-full bg-white/15 px-2.5 py-0.5 text-[10.5px] font-medium">Kondisi: {{ $asset->conditionLabel() }}</span>
                    <div class="text-[18px] font-bold tracking-wide mt-3 tabular-nums truncate">{{ $asset->inventory_code }}</div>
                    <div class="text-[11.5px] text-gray-400 mt-0.5">{{ $asset->room?->name ?? '-' }} • {{ $asset->room?->building?->name ?? '-' }}</div>
                </div>
                <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-xl bg-white p-1.5 text-gray-900">
                    {!! $qrSvg !!}
                </div>
            </div>

            <div class="flex flex-col gap-2.5 text-[12.5px]">
                <div class="flex justify-between py-2 border-b border-gray-100"><span class="text-gray-500">Kategori</span><span class="font-semibold text-gray-900">{{ $asset->category?->name ?? '-' }}</span></div>
                <div class="flex justify-between py-2 border-b border-gray-100"><span class="text-gray-500">Merek / SN</span><span class="font-semibold text-gray-900">{{ trim(($asset->brand ?? '-').' / '.($asset->serial_number ?? '-')) }}</span></div>
                <div class="flex justify-between py-2 border-b border-gray-100"><span class="text-gray-500">Sumber Dana</span><span class="font-semibold text-gray-900">{{ $asset->fundingSourceLabel() }} {{ $asset->procurement_year }}</span></div>
                <div class="flex justify-between py-2 border-b border-gray-100"><span class="text-gray-500">Nilai Perolehan</span><span class="font-semibold text-gray-900 tabular-nums">{{ \App\Support\SimasFormat::rupiah($asset->acquisition_cost) }}</span></div>
                <div class="flex justify-between py-2"><span class="text-gray-500">Unit Pemilik</span><span class="font-semibold text-gray-900">{{ $asset->department?->name ?? '-' }}</span></div>
            </div>
        </section>

        <!-- Right History Timeline -->
        <section class="lg:col-span-8 card-soft p-5">
            <h2 class="text-[15px] font-semibold text-[#111827] mb-4">Riwayat Mutasi, Monitoring, &amp; Perbaikan</h2>
            <div class="flex flex-col gap-3">
                @forelse ($timeline as $log)
                    <div class="flex gap-3.5 rounded-2xl bg-[#F8F9FB] p-4 border border-gray-100">
                        <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full {{ $log['dot'] }}"></span>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-[12.5px] font-semibold text-gray-900">{{ $log['tag'] }}</span>
                                <span class="text-[11px] text-gray-400 tabular-nums">• {{ $log['date_label'] }}</span>
                            </div>
                            <p class="text-[12px] text-gray-600 mt-1">{{ $log['desc'] }}</p>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl bg-[#F8F9FB] p-6 border border-gray-100 text-center text-[12.5px] text-gray-400">
                        Belum ada riwayat mutasi, pemeriksaan, atau tiket perbaikan untuk aset ini.
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    @if (auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']))
        <x-simas.modal id="modalMutasiDetail" title="Mutasi Ruangan Aset" subtitle="Pindahkan {{ $asset->inventory_code }} ke ruangan lain">
            <form action="{{ route('aset.mutasi') }}" method="POST" class="flex flex-col gap-3.5">
                @csrf
                <input type="hidden" name="asset_id" value="{{ $asset->id }}" />
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Ruangan Tujuan</label>
                        <select name="to_room_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                            @foreach ($rooms as $r)
                                <option value="{{ $r->id }}" @selected($r->id === $asset->room_id)>{{ $r->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Tanggal Mutasi</label>
                        <input type="date" name="mutation_date" value="{{ date('Y-m-d') }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px]" required />
                    </div>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Alasan Mutasi</label>
                    <textarea rows="2" name="reason" placeholder="Alasan perpindahan ruangan..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px]" required></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Proses Mutasi</button>
                </div>
            </form>
        </x-simas.modal>
    @endif
</x-simas.app-shell>
