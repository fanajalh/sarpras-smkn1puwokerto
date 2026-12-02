<x-simas.app-shell title="Dashboard — SIMAS Sekolah" active-nav="overview">
    <!-- Hero Greeting -->
    <div class="mb-5">
        <h1 class="text-[28px] md:text-[32px] font-semibold tracking-tight text-[#111827] leading-tight">
            Selamat datang, {{ auth()->user()->name ?? 'Arfan Pratama' }}
        </h1>
        <p class="text-[13.5px] text-gray-500 mt-1">
            Pantau kondisi aset sekolah, progres perbaikan, dan kesiapan ruangan secara terukur.
        </p>
    </div>

    <!-- Row 1: 3-Column Bento Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 mb-4">
        <!-- Col 1: Total Nilai Aset -->
        <section class="lg:col-span-4 card-soft p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-1">
                    <span class="text-[13.5px] font-medium text-gray-600">Total Nilai Aset</span>
                    <form method="GET" action="{{ route('dashboard') }}">
                        <select name="year" onchange="this.form.submit()" class="simas-select rounded-full px-3 py-1 text-[11.5px] font-medium">
                            @foreach ($years as $yr)
                                <option value="{{ $yr }}" @selected($selectedYear === (int) $yr)>{{ $yr }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="text-[28px] md:text-[30px] font-bold tracking-tight text-[#111827] tabular-nums leading-snug">
                    {{ $totalAssetValueFormatted }}
                </div>
                <div class="flex items-center gap-1.5 mt-1 mb-4">
                    <span class="inline-flex items-center gap-0.5 rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-600">Aktif</span>
                    <span class="text-[11.5px] text-gray-400">perolehan s.d. {{ $selectedYear }}</span>
                </div>

                @if (auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']))
                    <div class="grid grid-cols-2 gap-2.5 mb-5">
                        <button type="button" data-modal-open="modalInputAsetBeranda" class="flex items-center justify-center gap-2 rounded-full bg-[#1A1A1A] py-2.5 px-4 text-[13px] font-medium text-white hover:bg-black transition">
                            + Input Aset
                        </button>
                        <button type="button" data-modal-open="modalMutasiBeranda" class="flex items-center justify-center gap-2 rounded-full border border-gray-200 bg-[#F8F9FB] py-2.5 px-4 text-[13px] font-medium text-gray-800 hover:bg-gray-100 transition">
                            Mutasi
                        </button>
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-2.5 mb-5">
                        <a href="{{ route('laporan.index') }}" class="flex items-center justify-center gap-2 rounded-full bg-[#1A1A1A] py-2.5 px-4 text-[13px] font-medium text-white hover:bg-black transition">
                            Laporan KIB
                        </a>
                        <a href="{{ route('anggaran.index') }}" class="flex items-center justify-center gap-2 rounded-full border border-gray-200 bg-[#F8F9FB] py-2.5 px-4 text-[13px] font-medium text-gray-800 hover:bg-gray-100 transition">
                            Anggaran
                        </a>
                    </div>
                @endif
            </div>

            <div class="rounded-2xl bg-[#F8F9FB] p-3 border border-gray-100">
                <div class="text-[12px] font-semibold text-gray-800 mb-2.5 px-0.5">
                    Lokasi Utama <span class="text-gray-400 font-normal">| Total {{ $totalRooms }} ruang</span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    @foreach ($topRooms as $rm)
                        @php
                            $stColor = match ($rm->last_feasibility_status) {
                                'layak' => 'text-emerald-600',
                                'perlu_perhatian' => 'text-[#F05A28]',
                                default => 'text-rose-600',
                            };
                        @endphp
                        <div class="rounded-xl bg-white p-2.5 border border-gray-100">
                            <div class="text-[11px] font-semibold text-gray-700 mb-1.5 truncate" title="{{ $rm->name }}">{{ $rm->name }}</div>
                            <div class="text-[14px] font-bold text-gray-900 tabular-nums">{{ $rm->assets_count }} Unit</div>
                            <div class="text-[10px] text-gray-400 mt-0.5">Kap. {{ $rm->capacity ?? '-' }}</div>
                            <div class="text-[10.5px] font-semibold {{ $stColor }} mt-1.5">{{ $rm->feasibilityLabel() }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Col 2: 2x2 KPI Grid -->
        <section class="lg:col-span-4 grid grid-cols-2 gap-3.5">
            <x-simas.kpi-card title="Aset Kondisi Baik" :value="$baikCount" trend="Baik" :trend-up="true" subtitle="Terdata aktif" variant="orange">
                <x-slot:icon>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                </x-slot:icon>
            </x-simas.kpi-card>

            <x-simas.kpi-card title="Rusak Ringan" :value="$rusakRinganCount" trend="Cek" :trend-up="false" subtitle="Perlu servis">
                <x-slot:icon>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76Z"/></svg>
                </x-slot:icon>
            </x-simas.kpi-card>

            <x-simas.kpi-card title="Rusak Berat" :value="$rusakBeratCount" trend="Prioritas" :trend-up="false" subtitle="Butuh penggantian">
                <x-slot:icon>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                </x-slot:icon>
            </x-simas.kpi-card>

            <x-simas.kpi-card title="Tiket Selesai" :value="$ticketsDoneMonthCount" trend="Bulan ini" :trend-up="true" subtitle="Terselesaikan">
                <x-slot:icon>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                </x-slot:icon>
            </x-simas.kpi-card>
        </section>

        <!-- Col 3: Stacked Chart -->
        <x-simas.stacked-chart class="lg:col-span-4" :series="$chartSeries" />
    </div>

    <!-- Row 2: Asymmetric Bento -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <div class="lg:col-span-4 flex flex-col gap-4">
            <x-simas.budget-progress :used-label="$budgetUsedLabel" :total-label="$budgetTotalLabel" :percent="$budgetPercent" />

            <x-simas.asset-cards-widget :add-url="route('aset.index')">
                @foreach ($featuredAssets as $idx => $fa)
                    @if ($idx === 0)
                        <a href="{{ route('aset.show', $fa) }}" class="rounded-2xl bg-gradient-to-br from-[#27272A] to-[#111113] p-3.5 text-white flex flex-col justify-between h-[126px] hover:opacity-95 transition">
                            <div class="flex items-center justify-between">
                                <span class="rounded-full bg-white/15 px-2 py-0.5 text-[10px] font-medium">{{ ucfirst($fa->status) }}</span>
                                <div class="flex -space-x-1.5">
                                    <span class="h-4 w-4 rounded-full bg-[#EB001B]/90"></span>
                                    <span class="h-4 w-4 rounded-full bg-[#F79E1B]/90"></span>
                                </div>
                            </div>
                            <div>
                                <div class="text-[10px] text-gray-400">Kode Inventaris</div>
                                <div class="text-[11.5px] font-semibold tracking-wide mt-0.5 truncate">{{ $fa->inventory_code }}</div>
                                <div class="flex justify-between text-[9.5px] text-gray-400 mt-1.5">
                                    <span>{{ $fa->conditionLabel() }}</span>
                                    <span>{{ $fa->procurement_year }}</span>
                                </div>
                            </div>
                        </a>
                    @else
                        <a href="{{ route('aset.show', $fa) }}" class="rounded-2xl bg-gradient-to-br from-[#F46A38] to-[#E64A19] p-3.5 text-white flex flex-col justify-between h-[126px] hover:opacity-95 transition">
                            <div class="flex items-center justify-between">
                                <span class="rounded-full bg-white/20 px-2 py-0.5 text-[10px] font-medium">{{ $fa->current_condition === 'baik' ? 'Aktif' : 'Perlu Cek' }}</span>
                                <svg class="w-4 h-4 text-white/80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83"/></svg>
                            </div>
                            <div>
                                <div class="text-[10px] text-white/80">Kode Inventaris</div>
                                <div class="text-[11.5px] font-semibold tracking-wide mt-0.5 truncate">{{ $fa->inventory_code }}</div>
                                <div class="flex justify-between text-[9.5px] text-white/85 mt-1.5">
                                    <span>{{ $fa->conditionLabel() }}</span>
                                    <span>{{ $fa->procurement_year }}</span>
                                </div>
                            </div>
                        </a>
                    @endif
                @endforeach
            </x-simas.asset-cards-widget>
        </div>

        <x-simas.activity-table class="lg:col-span-8" :rows="$recentRows" :search="$search" />
    </div>

    @if (auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']))
        <!-- Modal Input Aset 2-Langkah: Pilih Ruangan Dulu Baru Input Aset -->
        <x-simas.modal id="modalInputAsetBeranda" title="Input Aset Baru" subtitle="Pilih ruangan penempatan terlebih dahulu, lalu lengkapi data barang" max-width="max-w-2xl">
            <div id="stepPilihRuangan">
                <div class="flex items-center justify-between gap-3 mb-3">
                    <span class="text-[12.5px] font-semibold text-gray-800">Langkah 1 dari 2 — Pilih Ruangan</span>
                    <input id="searchRoomPick" type="text" placeholder="Cari ruangan atau gedung..." class="rounded-full border border-gray-200 bg-[#F8F9FB] px-3.5 py-1.5 text-[12px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:border-[#1A1A1A] w-56" />
                </div>

                <div id="roomPickGrid" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 max-h-[52vh] overflow-y-auto pr-1">
                    @foreach ($rooms as $rm)
                        <button
                            type="button"
                            class="pick-room-card text-left rounded-2xl border border-gray-200 bg-[#F8F9FB] p-3.5 hover:border-[#1A1A1A] hover:bg-white transition flex items-center justify-between gap-3"
                            data-room-id="{{ $rm->id }}"
                            data-room-name="{{ $rm->name }}"
                            data-room-meta="{{ $rm->building?->name ?? '-' }} • Lt. {{ $rm->floor }} • {{ $rm->assets_count }} unit terdata"
                            data-search="{{ strtolower($rm->name.' '.$rm->code.' '.($rm->building?->name ?? '')) }}"
                        >
                            <div class="min-w-0">
                                <div class="text-[13px] font-semibold text-gray-900 truncate">{{ $rm->name }}</div>
                                <div class="text-[11px] text-gray-500 mt-0.5">{{ $rm->building?->name ?? '-' }} • Lt. {{ $rm->floor }}</div>
                            </div>
                            <span class="shrink-0 rounded-full bg-white border border-gray-200 px-2.5 py-1 text-[11px] font-semibold text-gray-700 tabular-nums">
                                {{ $rm->assets_count }} Aset
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>

            <form id="stepFormAset" action="{{ route('aset.store') }}" method="POST" enctype="multipart/form-data" class="hidden flex-col gap-3.5">
                @csrf
                <input type="hidden" id="selectedRoomIdInput" name="room_id" value="" required />

                <div class="flex items-center justify-between gap-3 rounded-2xl bg-[#F8F9FB] border border-gray-200 px-4 py-3">
                    <div>
                        <div class="text-[11px] font-medium text-gray-500">Langkah 2 dari 2 • Ruangan Terpilih</div>
                        <div id="selectedRoomTitle" class="text-[14px] font-bold text-gray-900">-</div>
                        <div id="selectedRoomMeta" class="text-[11.5px] text-gray-500">-</div>
                    </div>
                    <button type="button" id="backToRoomStepBtn" class="shrink-0 rounded-full border border-gray-200 bg-white px-3.5 py-1.5 text-[12px] font-medium text-gray-700 hover:bg-gray-50">
                        ← Ganti Ruangan
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama Barang</label>
                        <input type="text" name="name" placeholder="Proyektor Epson EB-X500" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Kode Inventaris (Opsional / Auto)</label>
                        <input type="text" name="inventory_code" placeholder="Kosongkan untuk otomatis" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Kategori</label>
                        <select name="category_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Kondisi Awal</label>
                        <select name="initial_condition" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                            <option value="baik">Baik</option>
                            <option value="rusak_ringan">Rusak Ringan</option>
                            <option value="rusak_berat">Rusak Berat</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Sumber Dana</label>
                        <select name="funding_source" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                            <option value="bos">BOS</option>
                            <option value="apbd">APBD</option>
                            <option value="komite">Komite</option>
                            <option value="hibah">Hibah</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Tahun Pengadaan</label>
                        <input type="number" name="procurement_year" value="{{ date('Y') }}" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Nilai Perolehan (Rp)</label>
                        <input type="number" name="acquisition_cost" value="0" min="0" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Merek</label>
                        <input type="text" name="brand" placeholder="Epson / Dell" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Nomor Seri (Opsional)</label>
                        <input type="text" name="serial_number" placeholder="SN-982341" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Foto Barang (Opsional)</label>
                        <input type="file" name="photo" accept="image/*" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3 py-1.5 text-[12px] text-gray-600" />
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Aset</button>
                </div>
            </form>
        </x-simas.modal>

        <!-- Modal Mutasi Aset dari Beranda -->
        <x-simas.modal id="modalMutasiBeranda" title="Mutasi / Pindah Ruangan Aset" subtitle="Jejak perpindahan ruangan akan tercatat di riwayat aset">
            <form action="{{ route('aset.mutasi') }}" method="POST" class="flex flex-col gap-3.5">
                @csrf
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Pilih Aset</label>
                    <select name="asset_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        @foreach ($allAssets as $item)
                            <option value="{{ $item->id }}">{{ $item->inventory_code }} — {{ $item->name }} ({{ $item->room?->name ?? '-' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Ruangan Tujuan</label>
                        <select name="to_room_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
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
                        <option value="">-- Opsional --</option>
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
                const stepRoom = document.getElementById('stepPilihRuangan');
                const stepForm = document.getElementById('stepFormAset');
                const roomIdInput = document.getElementById('selectedRoomIdInput');
                const roomTitleEl = document.getElementById('selectedRoomTitle');
                const roomMetaEl = document.getElementById('selectedRoomMeta');
                const searchInput = document.getElementById('searchRoomPick');
                const roomCards = document.querySelectorAll('.pick-room-card');

                const showRoomStep = () => {
                    stepRoom.classList.remove('hidden');
                    stepForm.classList.add('hidden');
                    stepForm.classList.remove('flex');
                };

                const showFormStep = (card) => {
                    roomIdInput.value = card.dataset.roomId;
                    roomTitleEl.textContent = card.dataset.roomName;
                    roomMetaEl.textContent = card.dataset.roomMeta;
                    stepRoom.classList.add('hidden');
                    stepForm.classList.remove('hidden');
                    stepForm.classList.add('flex');
                };

                roomCards.forEach(card => {
                    card.addEventListener('click', () => showFormStep(card));
                });

                document.getElementById('backToRoomStepBtn')?.addEventListener('click', showRoomStep);

                document.querySelector('[data-modal-open="modalInputAsetBeranda"]')?.addEventListener('click', () => {
                    showRoomStep();
                    if (searchInput) {
                        searchInput.value = '';
                        roomCards.forEach(c => c.classList.remove('hidden'));
                    }
                });

                searchInput?.addEventListener('input', (e) => {
                    const q = e.target.value.trim().toLowerCase();
                    roomCards.forEach(card => {
                        const match = !q || (card.dataset.search || '').includes(q);
                        card.classList.toggle('hidden', !match);
                    });
                });
            })();
        </script>
    @endif
</x-simas.app-shell>
