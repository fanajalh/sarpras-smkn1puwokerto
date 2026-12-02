<x-simas.app-shell title="Cetak Stiker QR Massal — SIMAS Sekolah" active-nav="aset">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5 print:hidden">
        <div>
            <a href="{{ route('aset.index') }}" class="text-[12px] font-medium text-gray-500 hover:text-gray-900">← Kembali ke Inventaris Aset</a>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight mt-1">Preview Cetak Stiker QR Massal</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <form method="GET" action="{{ route('aset.cetak-qr') }}">
                <select name="room_id" onchange="this.form.submit()" class="simas-select rounded-full px-4 py-2 text-[12.5px] font-medium">
                    <option value="">Semua Ruangan</option>
                    @foreach ($rooms as $r)
                        <option value="{{ $r->id }}" @selected((string) $roomId === (string) $r->id)>{{ $r->name }}</option>
                    @endforeach
                </select>
            </form>
            <button type="button" onclick="window.print()" class="rounded-full bg-[#1A1A1A] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-black transition">
                Cetak Sekarang
            </button>
            <a href="{{ route('aset.cetak-qr', ['room_id' => $roomId, 'download' => 'pdf']) }}" class="rounded-full bg-[#F05A28] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-[#DF4819] transition">
                Download PDF
            </a>
        </div>
    </div>

    <!-- A4 Printable Sticker Grid -->
    <section class="card-soft p-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($assets as $st)
                <div class="flex items-center gap-3.5 rounded-2xl border border-gray-200 bg-white p-3.5">
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-xl bg-white border border-gray-100 p-1 text-gray-900">
                        {!! $st->qr_svg !!}
                    </div>
                    <div class="min-w-0">
                        <div class="text-[10px] font-semibold uppercase tracking-wider text-[#F05A28]">SIMAS • SMKN 1 PWT</div>
                        <div class="text-[13px] font-bold text-gray-900 tabular-nums mt-0.5">{{ $st->inventory_code }}</div>
                        <div class="text-[12px] font-medium text-gray-700 truncate">{{ $st->name }}</div>
                        <div class="text-[11px] text-gray-400 mt-0.5">{{ $st->room?->name ?? '-' }}</div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-8 text-center text-gray-400">Tidak ada aset pada ruangan yang dipilih.</div>
            @endforelse
        </div>
    </section>
</x-simas.app-shell>
