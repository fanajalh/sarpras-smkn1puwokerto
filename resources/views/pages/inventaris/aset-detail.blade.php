<x-simas.app-shell title="Detail Aset — SIMAS Sekolah" active-nav="aset">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <a href="{{ route('aset.index') }}" class="inline-flex items-center gap-1.5 text-[12px] font-medium text-gray-500 hover:text-gray-900">
                <x-simas.icon name="arrow-left" class="w-3.5 h-3.5" />
                <span>Kembali ke Daftar Aset</span>
            </a>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight mt-1">{{ $asset->name }}</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('pelaporan', ['room_id' => $asset->room_id, 'asset_id' => $asset->id]) }}" class="rounded-full border border-gray-200 bg-white px-4 py-2 text-[12.5px] font-medium text-gray-800 hover:bg-gray-50">Lapor Rusak</a>
            @if (auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']))
                <button type="button" data-modal-open="modalEditDetailAset" class="rounded-full border border-gray-200 bg-white px-4 py-2 text-[12.5px] font-medium text-gray-800 hover:bg-gray-50">Edit</button>
                <button type="button" data-modal-open="modalHapusDetailAset" class="rounded-full bg-rose-50 px-4 py-2 text-[12.5px] font-medium text-rose-600 hover:bg-rose-100">Hapus</button>
                <button type="button" data-modal-open="modalMutasiDetail" class="rounded-full border border-gray-200 bg-white px-4 py-2 text-[12.5px] font-medium text-gray-800 hover:bg-gray-50">Mutasi Ruang</button>
                @if (! empty($asset->batch_code) && ($batchCount ?? 1) > 1)
                    <a href="{{ route('aset.cetak-qr', ['batch' => $asset->batch_code]) }}" class="rounded-full bg-[#1A1A1A] px-4 py-2 text-[12.5px] font-medium text-white hover:bg-black">Cetak QR Set ({{ $batchCount }} Unit)</a>
                @else
                    <button type="button" data-modal-open="modalPecahSet" class="rounded-full border border-gray-200 bg-white px-4 py-2 text-[12.5px] font-medium text-gray-800 hover:bg-gray-50">Pecah Jadi Set</button>
                @endif
                <a href="{{ route('aset.cetak-qr', ['asset_id' => $asset->id]) }}" class="rounded-full bg-[#F05A28] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-[#DF4819]">Cetak QR Unit Ini</a>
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

            @if ($asset->photo_path)
                <div class="rounded-2xl overflow-hidden border border-gray-100 bg-[#F8F9FB]">
                    <img src="{{ asset('storage/'.$asset->photo_path) }}" alt="{{ $asset->name }}" class="w-full h-44 object-cover" />
                </div>
            @endif

            <div class="flex flex-col gap-2.5 text-[12.5px]">
                <div class="flex justify-between py-2 border-b border-gray-100"><span class="text-gray-500">Kategori</span><span class="font-semibold text-gray-900">{{ $asset->category?->name ?? '-' }}</span></div>
                <div class="flex justify-between py-2 border-b border-gray-100"><span class="text-gray-500">Merek / SN</span><span class="font-semibold text-gray-900">{{ trim(($asset->brand ?? '-').' / '.($asset->serial_number ?? '-')) }}</span></div>
                <div class="flex justify-between py-2 border-b border-gray-100"><span class="text-gray-500">Sumber Dana</span><span class="font-semibold text-gray-900">{{ $asset->fundingSourceLabel() }} {{ $asset->procurement_year }}</span></div>
                <div class="flex justify-between py-2 border-b border-gray-100"><span class="text-gray-500">Nilai Perolehan</span><span class="font-semibold text-gray-900 tabular-nums">{{ \App\Support\SimasFormat::rupiah($asset->acquisition_cost) }}</span></div>
                <div class="flex justify-between py-2"><span class="text-gray-500">Unit Pemilik</span><span class="font-semibold text-gray-900">{{ $asset->department?->name ?? '-' }}</span></div>
            </div>
        </section>

        <!-- Right History Timeline & Repair Log -->
        <section class="lg:col-span-8 flex flex-col gap-4">
            <div class="card-soft p-5">
                <h2 class="text-[15px] font-semibold text-[#111827] mb-3.5">Riwayat Laporan Kerusakan &amp; Perbaikan Unit</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#F8F9FB] text-[11px] font-medium text-gray-500">
                                <th class="py-2.5 pl-3 pr-2 rounded-l-xl">Tiket &amp; Masalah</th>
                                <th class="py-2.5 px-2">Pelapor</th>
                                <th class="py-2.5 px-2">Tgl Rusak</th>
                                <th class="py-2.5 px-2">Tgl Diperbaiki</th>
                                <th class="py-2.5 px-2">Biaya Servis</th>
                                <th class="py-2.5 pr-3 rounded-r-xl text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-[12px]">
                            @forelse ($asset->damageTickets as $ticket)
                                <tr>
                                    <td class="py-2.5 pl-3 pr-2">
                                        <a href="{{ route('perbaikan.show', $ticket) }}" class="font-semibold text-gray-900 hover:text-[#F05A28]">{{ $ticket->ticket_number }}</a>
                                        <div class="text-[11.5px] text-gray-600">{{ $ticket->title }}</div>
                                    </td>
                                    <td class="py-2.5 px-2 text-gray-700">{{ $ticket->reporterDisplayName() }}</td>
                                    <td class="py-2.5 px-2 text-gray-600 tabular-nums whitespace-nowrap">{{ $ticket->reported_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                                    <td class="py-2.5 px-2 text-gray-600 tabular-nums whitespace-nowrap">{{ $ticket->completed_at?->translatedFormat('d M Y H:i') ?? 'Belum selesai' }}</td>
                                    <td class="py-2.5 px-2 font-semibold text-gray-900 tabular-nums whitespace-nowrap">{{ \App\Support\SimasFormat::rupiah($ticket->maintenanceTask?->total_cost ?? 0) }}</td>
                                    <td class="py-2.5 pr-3 text-right">
                                        <span class="rounded-full bg-[#F3F4F6] px-2.5 py-0.5 text-[11px] font-medium text-gray-800">{{ $ticket->statusLabel() }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-5 text-center text-gray-400">Belum ada laporan kerusakan untuk unit ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-soft p-5">
                <h2 class="text-[15px] font-semibold text-[#111827] mb-4">Timeline Mutasi, Monitoring, &amp; Perbaikan</h2>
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

        @if (($batchCount ?? 1) <= 1)
            <x-simas.modal id="modalPecahSet" title="Pecah Jadi Banyak Unit (Set)" subtitle="Setiap unit akan mendapat Kode Inventaris &amp; Stiker QR unik masing-masing">
                <form action="{{ route('aset.split', $asset) }}" method="POST" class="flex flex-col gap-3.5">
                    @csrf
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Jumlah Unit Pecahan (misal: 26 atau 36)</label>
                        <input type="number" name="quantity" value="26" min="2" max="200" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                        <p class="text-[11px] text-gray-400 mt-1">Kode menjadi {{ $asset->inventory_code }}-01 s.d. {{ $asset->inventory_code }}-N dengan QR berbeda tiap unit.</p>
                    </div>
                    <label class="flex items-center gap-2 text-[12.5px] text-gray-700 cursor-pointer">
                        <input type="checkbox" name="split_cost" value="1" checked class="rounded border-gray-300 accent-[#1A1A1A]" />
                        <span>Bagi rata nilai perolehan ({{ \App\Support\SimasFormat::rupiah($asset->acquisition_cost) }}) per unit</span>
                    </label>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                        <button type="submit" class="rounded-full bg-[#F05A28] px-5 py-2 text-[12.5px] font-semibold text-white hover:bg-[#DF4819]">Pecah &amp; Cetak QR</button>
                    </div>
                </form>
            </x-simas.modal>
        @endif

        <x-simas.modal id="modalEditDetailAset" title="Edit Aset {{ $asset->inventory_code }}" subtitle="Perbarui informasi atau foto barang" max-width="max-w-2xl">
            <form action="{{ route('aset.update', $asset) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3.5">
                @csrf
                @method('PUT')
                <input type="hidden" name="category_id" value="{{ $asset->category_id }}" />
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Kode Inventaris</label>
                        <input type="text" name="inventory_code" value="{{ $asset->inventory_code }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px]" required />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Barang</label>
                        <input type="text" name="name" value="{{ $asset->name }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px]" required />
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Ruangan</label>
                        <select name="room_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                            @foreach ($rooms as $r)
                                <option value="{{ $r->id }}" @selected($r->id === $asset->room_id)>{{ $r->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Kondisi</label>
                        <select name="current_condition" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                            <option value="baik" @selected($asset->current_condition === 'baik')>Baik</option>
                            <option value="rusak_ringan" @selected($asset->current_condition === 'rusak_ringan')>Rusak Ringan</option>
                            <option value="rusak_berat" @selected($asset->current_condition === 'rusak_berat')>Rusak Berat</option>
                            <option value="hilang" @selected($asset->current_condition === 'hilang')>Hilang</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Status</label>
                        <select name="status" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                            <option value="aktif" @selected($asset->status === 'aktif')>Aktif</option>
                            <option value="dalam_perbaikan" @selected($asset->status === 'dalam_perbaikan')>Dalam Perbaikan</option>
                            <option value="afkir" @selected($asset->status === 'afkir')>Afkir</option>
                            <option value="hilang" @selected($asset->status === 'hilang')>Hilang</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Sumber Dana</label>
                        <select name="funding_source" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                            <option value="bos" @selected($asset->funding_source === 'bos')>BOS</option>
                            <option value="apbd" @selected($asset->funding_source === 'apbd')>APBD</option>
                            <option value="komite" @selected($asset->funding_source === 'komite')>Komite</option>
                            <option value="hibah" @selected($asset->funding_source === 'hibah')>Hibah</option>
                            <option value="lainnya" @selected($asset->funding_source === 'lainnya')>Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Tahun</label>
                        <input type="number" name="procurement_year" value="{{ $asset->procurement_year }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px]" required />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Nilai Perolehan (Rp)</label>
                        <input type="number" name="acquisition_cost" value="{{ (float) $asset->acquisition_cost }}" min="0" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px]" required />
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Merek</label>
                        <input type="text" name="brand" value="{{ $asset->brand }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px]" />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Nomor Seri</label>
                        <input type="text" name="serial_number" value="{{ $asset->serial_number }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px]" />
                    </div>
                </div>
                <div>
                    <x-simas.photo-uploader name="photo" label="Upload / Ganti Foto Barang" :max="1" :max-mb="4" :compact="true" />
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Perubahan</button>
                </div>
            </form>
        </x-simas.modal>

        <x-simas.modal id="modalHapusDetailAset" title="Hapus Aset" subtitle="Aset yang dihapus akan diarsipkan dari daftar aktif">
            <form action="{{ route('aset.destroy', $asset) }}" method="POST" class="flex flex-col gap-4">
                @csrf
                @method('DELETE')
                <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-[13px] text-rose-900">
                    Yakin ingin menghapus aset <strong>{{ $asset->inventory_code }} — {{ $asset->name }}</strong>?
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="rounded-full bg-rose-600 px-5 py-2 text-[12.5px] font-semibold text-white hover:bg-rose-700">Ya, Hapus Aset</button>
                </div>
            </form>
        </x-simas.modal>
    @endif
</x-simas.app-shell>
