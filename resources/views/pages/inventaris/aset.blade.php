<x-simas.app-shell title="Inventarisasi Aset | E-Sarpras" active-nav="aset">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Inventarisasi Aset</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Pendataan barang per unit, kode QR unik, sumber dana, dan riwayat mutasi ruangan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" data-modal-open="modalKelolaKategori" class="rounded-full border border-gray-200 bg-white px-4 py-2.5 text-[13px] font-medium text-gray-800 hover:bg-gray-50 transition">
                Kategori ({{ $categories->count() }})
            </button>
            <a href="{{ route('aset.cetak-qr', ['room_id' => $roomId]) }}" class="rounded-full border border-gray-200 bg-white px-4 py-2.5 text-[13px] font-medium text-gray-800 hover:bg-gray-50 transition">
                Cetak QR Massal
            </a>
            <button type="button" data-modal-open="modalMutasiAset" class="rounded-full border border-gray-200 bg-white px-4 py-2.5 text-[13px] font-medium text-gray-800 hover:bg-gray-50 transition">
                Mutasi Aset
            </button>
            <a href="{{ $roomId ? route('aset.create', ['room_id' => $roomId]) : route('aset.create') }}" class="inline-flex items-center gap-1.5 rounded-full bg-[#1A1A1A] px-5 py-2.5 text-[13px] font-medium text-white hover:bg-black transition">
                <x-simas.icon name="plus" />
                <span>Tambah Aset</span>
            </a>
        </div>
    </div>

    <section class="card-soft p-5">
        <!-- Multi Filter Row -->
        <form method="GET" action="{{ route('aset.index') }}" class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div class="flex flex-wrap items-center gap-2">
                <select name="room_id" onchange="this.form.submit()" class="simas-select rounded-full px-4 py-1.5 text-[12px] font-medium">
                    <option value="">Semua Ruangan</option>
                    @foreach ($rooms as $r)
                        <option value="{{ $r->id }}" @selected((string) $roomId === (string) $r->id)>{{ $r->name }}</option>
                    @endforeach
                </select>
                <select name="funding_source" onchange="this.form.submit()" class="simas-select rounded-full px-4 py-1.5 text-[12px] font-medium">
                    <option value="">Semua Sumber Dana</option>
                    <option value="bos" @selected($fundingSource === 'bos')>BOS</option>
                    <option value="apbd" @selected($fundingSource === 'apbd')>APBD</option>
                    <option value="komite" @selected($fundingSource === 'komite')>Komite</option>
                    <option value="hibah" @selected($fundingSource === 'hibah')>Hibah</option>
                    <option value="lainnya" @selected($fundingSource === 'lainnya')>Lainnya</option>
                </select>
                <select name="condition" onchange="this.form.submit()" class="simas-select rounded-full px-4 py-1.5 text-[12px] font-medium">
                    <option value="">Semua Kondisi</option>
                    <option value="baik" @selected($condition === 'baik')>Baik</option>
                    <option value="rusak_ringan" @selected($condition === 'rusak_ringan')>Rusak Ringan</option>
                    <option value="rusak_berat" @selected($condition === 'rusak_berat')>Rusak Berat</option>
                    <option value="hilang" @selected($condition === 'hilang')>Hilang</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode inventaris / nama barang..." class="rounded-full border border-gray-200 bg-[#F8F9FB] px-4 py-1.5 text-[12px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:border-gray-400 w-64" />
                <button type="submit" class="rounded-full border border-gray-200 bg-white px-3.5 py-1.5 text-[12px] font-medium text-gray-700 hover:bg-gray-50">Cari</button>
            </div>
        </form>

        @if ($batch !== '' && $activeBatchInfo)
            <div class="mb-4 rounded-2xl border border-[#F05A28]/20 bg-[#FFF8F5] px-4 py-3.5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-[#F05A28] px-2.5 py-0.5 text-[10.5px] font-semibold text-white">Set {{ $activeBatchInfo['total'] }} Unit</span>
                        <span class="text-[14px] font-semibold text-[#111827]">{{ $activeBatchInfo['base_name'] }}</span>
                    </div>
                    <p class="text-[12px] text-gray-600 mt-1 tabular-nums">
                        Kode Unit: {{ $activeBatchInfo['first_code'] }} s.d. {{ $activeBatchInfo['last_code'] }} • {{ $activeBatchInfo['room_name'] }}
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('aset.index', array_filter(['room_id' => $roomId, 'funding_source' => $fundingSource, 'condition' => $condition])) }}" class="rounded-full border border-gray-200 bg-white px-3.5 py-1.5 text-[12px] font-medium text-gray-700 hover:bg-gray-50">
                        Kembali ke Ringkasan
                    </a>
                    <a href="{{ route('aset.cetak-qr', ['batch' => $batch]) }}" class="rounded-full bg-[#1A1A1A] px-4 py-1.5 text-[12px] font-medium text-white hover:bg-black">
                        Cetak Semua QR ({{ $activeBatchInfo['total'] }} Stiker)
                    </a>
                </div>
            </div>
        @endif

        <div class="w-full overflow-x-auto">
            <table class="w-full table-auto text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8F9FB] text-[11px] font-medium text-gray-500 whitespace-nowrap">
                        <th class="py-3 pl-3.5 pr-2 rounded-l-xl">Kode Aset</th>
                        <th class="py-3 px-2">Nama Barang</th>
                        <th class="hidden 2xl:table-cell py-3 px-2">Kategori</th>
                        <th class="py-3 px-2">Lokasi</th>
                        <th class="hidden xl:table-cell py-3 px-2">Sumber Dana</th>
                        <th class="hidden xl:table-cell py-3 px-2">Tahun</th>
                        <th class="py-3 px-2">Nilai Perolehan</th>
                        <th class="py-3 px-2">Kondisi</th>
                        <th class="py-3 pl-2 pr-3.5 rounded-r-xl text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-[12px]">
                    @forelse ($assets as $a)
                        @php
                            $summary = ! empty($a->batch_code) ? ($batchSummaries[$a->batch_code] ?? null) : null;
                            $isBatchRow = $isGroupedMode && $summary && ($summary['total'] ?? 0) > 1;
                            $dot = match($a->current_condition) {
                                'baik' => ['text-emerald-600', 'bg-emerald-500'],
                                'rusak_ringan' => ['text-amber-600', 'bg-amber-500'],
                                default => ['text-rose-600', 'bg-rose-500'],
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition align-middle">
                            @if ($isBatchRow)
                                <td class="py-3 pl-3.5 pr-2 font-semibold text-gray-900 tabular-nums whitespace-nowrap">
                                    <div>{{ $summary['first_code'] }}</div>
                                    <div class="text-[10.5px] font-normal text-gray-400">s.d. {{ $summary['last_code'] }}</div>
                                </td>
                                <td class="py-3 px-2 font-medium text-gray-900">
                                    <div class="leading-snug">{{ $summary['base_name'] }}</div>
                                    <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                        <span class="inline-flex items-center rounded-full bg-[#FFF3ED] px-2 py-0.5 text-[10.5px] font-semibold text-[#F05A28] whitespace-nowrap">
                                            Set {{ $summary['total'] }} Unit
                                        </span>
                                        <span class="2xl:hidden text-[10.5px] font-normal text-gray-400">{{ $a->category?->name ?? '-' }}</span>
                                    </div>
                                </td>
                                <td class="hidden 2xl:table-cell py-3 px-2 text-gray-500">{{ $a->category?->name ?? '-' }}</td>
                                <td class="py-3 px-2 text-gray-700 leading-snug">{{ $a->room?->name ?? '-' }}</td>
                                <td class="hidden xl:table-cell py-3 px-2 whitespace-nowrap"><span class="rounded-full bg-[#F3F4F6] px-2.5 py-0.5 text-[11px] font-medium text-gray-700">{{ $a->fundingSourceLabel() }}</span></td>
                                <td class="hidden xl:table-cell py-3 px-2 text-gray-500 tabular-nums whitespace-nowrap">{{ $a->procurement_year }}</td>
                                <td class="py-3 px-2 font-medium text-gray-800 tabular-nums whitespace-nowrap">
                                    <div>{{ \App\Support\SimasFormat::rupiah($summary['unit_cost']) }}<span class="text-[10.5px] font-normal text-gray-400"> / unit</span></div>
                                    <div class="text-[10.5px] font-normal text-gray-400">Total {{ \App\Support\SimasFormat::rupiah($summary['total_cost']) }}</div>
                                </td>
                                <td class="py-3 px-2 whitespace-nowrap">
                                    <div class="flex flex-col gap-0.5 text-[11px] font-medium tabular-nums">
                                        @if (($summary['conditions']['baik'] ?? 0) > 0)
                                            <span class="inline-flex items-center gap-1.5 text-emerald-600 whitespace-nowrap"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500 shrink-0"></span>{{ $summary['conditions']['baik'] }} Baik</span>
                                        @endif
                                        @if (($summary['conditions']['rusak_ringan'] ?? 0) > 0)
                                            <span class="inline-flex items-center gap-1.5 text-amber-600 whitespace-nowrap"><span class="h-1.5 w-1.5 rounded-full bg-amber-500 shrink-0"></span>{{ $summary['conditions']['rusak_ringan'] }} Rusak Ringan</span>
                                        @endif
                                        @if ((($summary['conditions']['rusak_berat'] ?? 0) + ($summary['conditions']['hilang'] ?? 0)) > 0)
                                            <span class="inline-flex items-center gap-1.5 text-rose-600 whitespace-nowrap"><span class="h-1.5 w-1.5 rounded-full bg-rose-500 shrink-0"></span>{{ ($summary['conditions']['rusak_berat'] ?? 0) + ($summary['conditions']['hilang'] ?? 0) }} Rusak Berat / Hilang</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3 pl-2 pr-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1">
                                        <a href="{{ route('aset.index', array_filter(['batch' => $a->batch_code, 'room_id' => $roomId, 'funding_source' => $fundingSource, 'condition' => $condition])) }}" class="inline-flex items-center rounded-full border border-gray-200 bg-white px-2.5 py-1 text-[11px] font-medium text-gray-700 hover:bg-gray-50">Detail ({{ $summary['total'] }} Unit)</a>
                                        <a href="{{ route('aset.cetak-qr', ['batch' => $a->batch_code]) }}" class="inline-flex items-center rounded-full bg-[#1A1A1A] px-2.5 py-1 text-[11px] font-medium text-white hover:bg-black">Cetak QR ({{ $summary['total'] }})</a>
                                    </div>
                                </td>
                            @else
                                <td class="py-3 pl-3.5 pr-2 font-semibold text-gray-900 tabular-nums whitespace-nowrap">{{ $a->inventory_code }}</td>
                                <td class="py-3 px-2 font-medium text-gray-900">
                                    <div class="leading-snug">{{ $a->name }}</div>
                                    <div class="mt-0.5 flex flex-wrap items-center gap-1.5">
                                        <span class="2xl:hidden text-[10.5px] font-normal text-gray-400">{{ $a->category?->name ?? '-' }}</span>
                                        @if (! empty($a->batch_code) && ($batchCounts[$a->batch_code] ?? 0) > 1 && $batch === '')
                                            <a href="{{ route('aset.index', ['batch' => $a->batch_code]) }}" class="inline-flex items-center gap-1 text-[10.5px] font-semibold text-[#F05A28] hover:underline whitespace-nowrap">
                                                <span>Lihat Set ({{ $batchCounts[$a->batch_code] }} Unit)</span>
                                                <x-simas.icon name="arrow-right" class="w-3 h-3" />
                                            </a>
                                        @endif
                                    </div>
                                </td>
                                <td class="hidden 2xl:table-cell py-3 px-2 text-gray-500">{{ $a->category?->name ?? '-' }}</td>
                                <td class="py-3 px-2 text-gray-700 leading-snug">{{ $a->room?->name ?? '-' }}</td>
                                <td class="hidden xl:table-cell py-3 px-2 whitespace-nowrap"><span class="rounded-full bg-[#F3F4F6] px-2.5 py-0.5 text-[11px] font-medium text-gray-700">{{ $a->fundingSourceLabel() }}</span></td>
                                <td class="hidden xl:table-cell py-3 px-2 text-gray-500 tabular-nums whitespace-nowrap">{{ $a->procurement_year }}</td>
                                <td class="py-3 px-2 font-medium text-gray-800 tabular-nums whitespace-nowrap">{{ \App\Support\SimasFormat::rupiah($a->acquisition_cost) }}</td>
                                <td class="py-3 px-2 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 font-medium {{ $dot[0] }} whitespace-nowrap">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $dot[1] }} shrink-0"></span>{{ $a->conditionLabel() }}
                                    </span>
                                </td>
                                <td class="py-3 pl-2 pr-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1">
                                        <a href="{{ route('aset.show', $a) }}" class="inline-flex items-center rounded-full border border-gray-200 bg-white px-2.5 py-1 text-[11px] font-medium text-gray-700 hover:bg-gray-50">Detail &amp; QR</a>
                                        <a href="{{ route('aset.edit', ['asset' => $a, 'from' => 'index']) }}" class="inline-flex items-center rounded-full bg-[#1A1A1A] px-2.5 py-1 text-[11px] font-medium text-white hover:bg-black">Edit</a>
                                        <button
                                            type="button"
                                            data-modal-open="modalHapusAset"
                                            data-delete-url="{{ route('aset.destroy', $a) }}"
                                            data-asset-label="{{ $a->inventory_code }} - {{ $a->name }}"
                                            class="delete-asset-btn inline-flex items-center rounded-full bg-rose-50 px-2.5 py-1 text-[11px] font-medium text-rose-600 hover:bg-rose-100"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-8 text-center text-gray-400">Belum ada data aset yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($assets->hasPages())
            <div class="mt-4">{{ $assets->links() }}</div>
        @endif
    </section>

    <x-simas.modal id="modalKelolaKategori" title="Kelola Kategori Aset" subtitle="Tambahkan atau hapus kategori barang langsung dari aplikasi" max-width="max-w-xl">
        <div class="flex flex-col gap-4">
            <form action="{{ route('aset.kategori.store') }}" method="POST" class="rounded-2xl bg-[#F8F9FB] border border-gray-200/80 p-3.5 flex flex-col gap-3">
                @csrf
                <div class="text-[12px] font-semibold text-gray-800">Tambah Kategori Baru</div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    <input type="text" name="code" placeholder="Kode (mis. ELEK, MEB)" class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-[12px] uppercase focus:outline-none focus:border-[#1A1A1A]" required />
                    <input type="text" name="name" placeholder="Nama Kategori (mis. Elektronik)" class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-[12px] focus:outline-none focus:border-[#1A1A1A]" required />
                    <select name="kib_type" class="simas-select w-full rounded-xl px-3 py-2 text-[12px]">
                        <option value="KIB_B" selected>KIB B (Peralatan)</option>
                        <option value="KIB_A">KIB A (Tanah)</option>
                        <option value="KIB_C">KIB C (Gedung)</option>
                        <option value="KIB_E">KIB E (Lainnya)</option>
                    </select>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="rounded-full bg-[#1A1A1A] px-4 py-1.5 text-[12px] font-medium text-white hover:bg-black">Simpan Kategori</button>
                </div>
            </form>

            <div class="max-h-64 overflow-y-auto divide-y divide-gray-100 border border-gray-100 rounded-2xl">
                @forelse ($categories as $cat)
                    <div class="flex items-center justify-between gap-2 px-3.5 py-2.5 text-[12px]">
                        <div class="min-w-0">
                            <span class="font-semibold text-gray-900 tabular-nums">{{ $cat->code }}</span>
                            <span class="text-gray-700 ml-1.5">{{ $cat->name }}</span>
                            <span class="ml-1.5 text-[10.5px] text-gray-400 tabular-nums">({{ $cat->assets_count ?? 0 }} aset)</span>
                        </div>
                        <form action="{{ route('aset.kategori.destroy', $cat) }}" method="POST" data-confirm-title="Hapus Kategori" data-confirm="Yakin ingin menghapus kategori {{ $cat->name }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-full bg-rose-50 px-2.5 py-1 text-[10.5px] font-medium text-rose-600 hover:bg-rose-100">Hapus</button>
                        </form>
                    </div>
                @empty
                    <div class="px-4 py-6 text-center text-[12px] text-gray-400">
                        Belum ada kategori aset. Tambahkan kategori pertama di atas.
                    </div>
                @endforelse
            </div>
        </div>
    </x-simas.modal>

    <x-simas.modal id="modalHapusAset" title="Hapus Data Aset" subtitle="Aset yang dihapus akan diarsipkan dari daftar aktif">
        <form id="deleteAssetForm" action="#" method="POST" class="flex flex-col gap-4">
            @csrf
            @method('DELETE')
            <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-[13px] text-rose-900">
                Yakin ingin menghapus aset <strong id="deleteAssetLabel">-</strong>?
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-rose-600 px-5 py-2 text-[12.5px] font-semibold text-white hover:bg-rose-700">Ya, Hapus Aset</button>
            </div>
        </form>
    </x-simas.modal>

    <x-simas.modal id="modalMutasiAset" title="Mutasi / Pindah Ruangan Aset" subtitle="Jejak perpindahan ruangan akan tercatat di riwayat aset">
        <form action="{{ route('aset.mutasi') }}" method="POST" class="flex flex-col gap-3.5">
            @csrf
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Pilih Aset</label>
                <select name="asset_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                    <option value="">{{ $allAssets->isEmpty() ? 'Belum ada aset terdaftar' : 'Pilih Aset' }}</option>
                    @foreach ($allAssets as $item)
                        <option value="{{ $item->id }}">{{ $item->inventory_code }} - {{ $item->name }} ({{ $item->room?->name ?? '-' }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Ruangan Tujuan</label>
                    <select name="to_room_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        <option value="">{{ $rooms->isEmpty() ? 'Belum ada ruangan' : 'Pilih Ruangan' }}</option>
                        @foreach ($rooms as $r)
                            <option value="{{ $r->id }}">{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Tanggal Mutasi</label>
                    <input type="date" name="mutation_date" value="{{ date('Y-m-d') }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Penerima di Ruangan Tujuan</label>
                <select name="received_by" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                    <option value="">Opsional</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Alasan Mutasi</label>
                <textarea rows="2" name="reason" placeholder="Dipindah untuk kebutuhan ujian praktik jurusan..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Proses Mutasi</button>
            </div>
        </form>
    </x-simas.modal>

    <script>
        (function () {
            // Delete Asset modal wiring
            document.querySelectorAll('.delete-asset-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    document.getElementById('deleteAssetForm').action = btn.dataset.deleteUrl;
                    document.getElementById('deleteAssetLabel').textContent = btn.dataset.assetLabel;
                });
            });
        })();
    </script>
</x-simas.app-shell>
