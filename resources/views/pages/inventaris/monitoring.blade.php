<x-simas.app-shell title="Monitoring & Pemetaan Ruang | E-Sarpras" active-nav="monitoring">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3.5 mb-5">
        <div>
            <h1 class="text-[21px] sm:text-[28px] font-semibold tracking-tight text-[#111827] leading-tight">Monitoring &amp; Pemetaan Ruangan</h1>
            <p class="text-[12.5px] sm:text-[13.5px] text-gray-500 mt-0.5">Pemeriksaan kondisi aset berkala dan kelayakan fisik ruangan.</p>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full lg:w-auto">
            <span class="inline-flex items-center justify-center sm:justify-start h-10 rounded-full bg-white border border-gray-200/80 px-4 text-[12px] sm:text-[12.5px] text-gray-500">
                <span>Periode: <strong class="font-semibold text-gray-900">{{ $activePeriod?->name ?? 'Belum Ada Periode' }}</strong></span>
            </span>
            <button type="button" data-modal-open="modalInputPemeriksaan" class="inline-flex items-center justify-center gap-1.5 h-10 w-full sm:w-auto rounded-full bg-[#1A1A1A] px-5 text-[12.5px] font-medium text-white hover:bg-black transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                <span>Input Pemeriksaan</span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 mb-4">
        <div class="lg:col-span-5">
            <x-simas.budget-progress
                title="Progres Pemeriksaan Ruangan Periode Ini"
                :used-label="$checkedRoomsCount.' Ruangan'"
                :total-label="$totalRooms.' Ruangan ('.$progressPercent.'%)'"
                separator-label="sudah dicek dari"
                :percent="$progressPercent"
            />
        </div>
        <div class="lg:col-span-7 card-soft p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3.5">
            <div>
                <h2 class="text-[14px] font-semibold text-[#111827]">Ringkasan Kondisi Aset</h2>
                <p class="text-[12px] text-gray-500 mt-0.5">Rekap cek periode berjalan.</p>
            </div>
            <div class="grid grid-cols-3 sm:flex sm:items-center gap-3 sm:gap-5 tabular-nums">
                <div class="text-center rounded-xl bg-[#F8F9FB] sm:bg-transparent py-2 sm:py-0">
                    <div class="text-[20px] sm:text-[22px] font-bold text-emerald-600">{{ number_format($tetapBaikCount, 0, ',', '.') }}</div>
                    <div class="text-[11px] text-gray-400">Tetap Baik</div>
                </div>
                <div class="text-center rounded-xl bg-[#F8F9FB] sm:bg-transparent py-2 sm:py-0">
                    <div class="text-[20px] sm:text-[22px] font-bold text-amber-600">{{ number_format($turunKondisiCount, 0, ',', '.') }}</div>
                    <div class="text-[11px] text-gray-400">Turun</div>
                </div>
                <div class="text-center rounded-xl bg-[#F8F9FB] sm:bg-transparent py-2 sm:py-0">
                    <div class="text-[20px] sm:text-[22px] font-bold text-rose-600">{{ number_format($hilangAfkirCount, 0, ',', '.') }}</div>
                    <div class="text-[11px] text-gray-400">Hilang/Afkir</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pemetaan Kondisi Ruangan Grid -->
    <section class="card-soft p-4 sm:p-5">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3.5">
            <div>
                <h2 class="text-[15px] font-semibold text-[#111827]">Peta Kelayakan Ruangan</h2>
                <p id="monitoringResultCount" class="text-[11.5px] text-gray-400 mt-0.5">Menampilkan {{ $rooms->count() }} ruangan</p>
            </div>
            <div class="flex items-center gap-3 text-[11.5px] text-gray-600">
                <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-gray-400"></span> Belum Dicek</span>
                <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-emerald-500"></span> Layak</span>
                <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-amber-500"></span> Perhatian</span>
                <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-rose-500"></span> Rusak Berat</span>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 mb-4">
            <div class="relative flex-1">
                <x-simas.icon name="search" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input
                    id="monitoringRoomSearch"
                    type="search"
                    placeholder="Cari ruangan, gedung, atau catatan kondisi..."
                    class="h-10 w-full rounded-full border border-gray-200 bg-[#F8F9FB] pl-10 pr-4 text-[13px] text-gray-900 placeholder:text-gray-400 focus:border-[#1A1A1A] focus:bg-white focus:outline-none transition"
                >
            </div>
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0" id="monitoringStatusFilters">
                <button type="button" data-status-filter="all" class="shrink-0 rounded-full px-3.5 py-2 text-[12px] font-medium bg-[#1A1A1A] text-white transition">Semua</button>
                <button type="button" data-status-filter="belum_dicek" class="shrink-0 rounded-full px-3.5 py-2 text-[12px] font-medium bg-[#F8F9FB] text-gray-600 border border-gray-200 hover:bg-gray-100 transition">Belum Dicek</button>
                <button type="button" data-status-filter="layak" class="shrink-0 rounded-full px-3.5 py-2 text-[12px] font-medium bg-[#F8F9FB] text-gray-600 border border-gray-200 hover:bg-gray-100 transition">Layak</button>
                <button type="button" data-status-filter="perlu_perhatian" class="shrink-0 rounded-full px-3.5 py-2 text-[12px] font-medium bg-[#F8F9FB] text-gray-600 border border-gray-200 hover:bg-gray-100 transition">Perhatian</button>
                <button type="button" data-status-filter="rusak_berat" class="shrink-0 rounded-full px-3.5 py-2 text-[12px] font-medium bg-[#F8F9FB] text-gray-600 border border-gray-200 hover:bg-gray-100 transition">Rusak Berat</button>
            </div>
        </div>

        <div id="monitoringRoomGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
            @foreach ($rooms as $rm)
                @php
                    $latestCheck = $activePeriod
                        ? $rm->roomChecks->firstWhere('monitoring_period_id', $activePeriod->id)
                        : $rm->roomChecks->first();
                    $prevCheck = $latestCheck
                        ? $rm->roomChecks->first(fn ($c) => $c->id !== $latestCheck->id)
                        : $rm->roomChecks->first();
                    $roomAssetChecks = ($assetChecksByRoom[$rm->id] ?? collect());
                    $latestPhotos = is_array($latestCheck?->photo_paths) ? $latestCheck->photo_paths : ($latestCheck?->photo_path ? [$latestCheck->photo_path] : []);
                    $componentLabels = [
                        'roof_condition' => 'Atap',
                        'wall_condition' => 'Dinding',
                        'floor_condition' => 'Lantai',
                        'door_window_condition' => 'Pintu/Jendela',
                        'electrical_condition' => 'Kelistrikan',
                        'ventilation_condition' => 'Ventilasi/AC',
                        'furniture_condition' => 'Mebeler',
                    ];
                    $detailPayload = [
                        'room_name' => $rm->name,
                        'building' => $rm->building?->name ?? '-',
                        'current' => $latestCheck ? [
                            'score' => (int) round((float) $latestCheck->feasibility_score),
                            'status' => $latestCheck->feasibility_status,
                            'checked_at' => $latestCheck->checked_at?->translatedFormat('d M Y, H:i') ?? '-',
                            'checker' => $latestCheck->checker?->name ?? '-',
                            'notes' => $latestCheck->notes ?? '',
                            'components' => array_merge(
                                collect($componentLabels)->map(fn ($lbl, $fld) => [
                                    'name' => $lbl,
                                    'condition' => $latestCheck->{$fld} ?? 'baik',
                                ])->values()->all(),
                                (array) ($latestCheck->extra_components ?? []),
                            ),
                            'photos' => array_map(fn ($p) => asset('storage/'.$p), $latestPhotos),
                        ] : null,
                        'previous' => $prevCheck ? [
                            'score' => (int) round((float) $prevCheck->feasibility_score),
                            'status' => $prevCheck->feasibility_status,
                            'checked_at' => $prevCheck->checked_at?->translatedFormat('d M Y, H:i') ?? '-',
                            'checker' => $prevCheck->checker?->name ?? '-',
                            'notes' => $prevCheck->notes ?? '',
                        ] : null,
                        'asset_checks' => $roomAssetChecks->map(fn ($ac) => [
                            'code' => $ac->asset?->inventory_code ?? '-',
                            'name' => $ac->asset?->name ?? '-',
                            'prev' => $ac->previous_condition,
                            'curr' => $ac->condition,
                            'degraded' => (bool) $ac->is_degraded,
                            'notes' => $ac->notes ?? '',
                        ])->values()->all(),
                    ];
                    $rawScore = $latestCheck?->feasibility_score ?? $rm->last_feasibility_score;
                    $score = $rawScore !== null ? (int) round((float) $rawScore) : null;
                    $statusKey = $latestCheck?->feasibility_status ?? $rm->last_feasibility_status ?? 'belum_dicek';
                    $statusText = match ($statusKey) {
                        'layak' => 'Layak',
                        'perlu_perhatian' => 'Perhatian',
                        'rusak_berat' => 'Rusak Berat',
                        default => 'Belum Dicek',
                    };
                    $bar = match($statusKey) {
                        'layak' => 'bg-emerald-500',
                        'perlu_perhatian' => 'bg-amber-500',
                        'rusak_berat' => 'bg-rose-500',
                        default => 'bg-gray-300',
                    };
                    $pill = match($statusKey) {
                        'layak' => 'bg-emerald-50 text-emerald-700',
                        'perlu_perhatian' => 'bg-amber-50 text-amber-700',
                        'rusak_berat' => 'bg-rose-50 text-rose-700',
                        default => 'bg-gray-100 text-gray-600',
                    };

                    $issues = [];
                    if ($latestCheck) {
                        foreach ($componentLabels as $field => $label) {
                            $cond = $latestCheck->{$field} ?? 'baik';
                            if ($cond !== 'baik') {
                                $issues[] = [
                                    'label' => $label,
                                    'cond' => $cond === 'rusak_berat' ? 'Rusak Berat' : 'Rusak Ringan',
                                    'severe' => $cond === 'rusak_berat',
                                ];
                            }
                        }
                        foreach ((array) ($latestCheck->extra_components ?? []) as $extra) {
                            $cond = $extra['condition'] ?? 'baik';
                            if ($cond !== 'baik' && ! empty($extra['name'])) {
                                $issues[] = [
                                    'label' => $extra['name'],
                                    'cond' => $cond === 'rusak_berat' ? 'Rusak Berat' : 'Rusak Ringan',
                                    'severe' => $cond === 'rusak_berat',
                                ];
                            }
                        }
                    }
                    $extraCompCount = count((array) ($latestCheck?->extra_components ?? []));
                    $searchHaystack = strtolower(trim($rm->name.' '.($rm->code ?? '').' '.($rm->building?->name ?? '').' '.($latestCheck?->notes ?? '').' '.$statusText));
                @endphp
                <div data-room-card data-search="{{ $searchHaystack }}" data-status="{{ $statusKey }}" class="rounded-2xl bg-[#F8F9FB] p-4 border border-gray-100 flex flex-col justify-between gap-2.5">
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-[14px] font-semibold text-gray-900">{{ $rm->name }}</span>
                            <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $pill }}">{{ $statusText }}</span>
                        </div>
                        <div class="flex items-center justify-between text-[12px] text-gray-500 mb-2">
                            <span class="truncate pr-2">{{ $latestCheck?->notes ?: ($rm->building?->name ?? 'Belum diperiksa periode ini') }}</span>
                            <span class="font-bold text-gray-900 tabular-nums">{{ $score !== null ? $score.'%' : '-' }}</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-gray-200 overflow-hidden mb-2.5">
                            <div class="h-full rounded-full {{ $bar }}" style="width: {{ $score !== null ? max(0, min(100, $score)) : 0 }}%;"></div>
                        </div>

                        @if (count($issues) > 0)
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($issues as $iss)
                                    <span class="rounded-full px-2 py-0.5 text-[10.5px] font-medium {{ $iss['severe'] ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                        {{ $iss['label'] }}: {{ $iss['cond'] }}
                                    </span>
                                @endforeach
                            </div>
                        @elseif ($latestCheck)
                            <div class="text-[11px] text-emerald-700 font-medium">Semua {{ 7 + $extraCompCount }} komponen kondisi baik</div>
                        @else
                            <div class="text-[11px] text-gray-400">Belum ada pemeriksaan pada periode ini</div>
                        @endif
                    </div>

                    <div class="flex items-center justify-between gap-2 pt-2 border-t border-gray-200/60 text-[11px]">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('denah.index', ['room_id' => $rm->id]) }}" class="font-medium text-gray-500 hover:text-gray-900">Denah</a>
                            <button type="button" data-modal-open="modalDetailCekRuangan" data-check-detail="{{ json_encode($detailPayload) }}" class="detail-monitoring-btn font-medium text-gray-600 hover:text-[#F05A28]">
                                Detail Cek
                            </button>
                        </div>
                        <button
                            type="button"
                            data-modal-open="modalInputPemeriksaan"
                            data-prefill-room="{{ $rm->id }}"
                            data-extra-components="{{ json_encode($latestCheck?->extra_components ?? []) }}"
                            class="prefill-monitoring-btn inline-flex items-center gap-1 font-semibold text-[#111827] hover:text-[#F05A28]"
                        >
                            <span>{{ $latestCheck ? 'Perbarui Cek' : 'Cek Sekarang' }}</span>
                            <x-simas.icon name="arrow-right" class="w-3 h-3" />
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
        <div id="monitoringEmptyState" class="{{ $rooms->isEmpty() ? '' : 'hidden' }} py-10 text-center text-[13px] text-gray-400">
            {{ $rooms->isEmpty() ? 'Belum ada ruangan terdaftar untuk dimonitoring. Tambahkan ruangan melalui menu Master Lokasi.' : 'Tidak ada ruangan yang cocok dengan pencarian atau filter status.' }}
        </div>
    </section>

    <x-simas.modal id="modalDetailCekRuangan" title="Detail Pemeriksaan Kondisi" subtitle="Perbandingan kondisi sebelum & sesudah pemeriksaan" max-width="max-w-2xl">
        <div id="detailMonitoringBody" class="flex flex-col gap-4 text-[12.5px]"></div>
    </x-simas.modal>

    <x-simas.modal id="modalInputPemeriksaan" title="Input Pemeriksaan Kondisi Berkala" subtitle="Periode: {{ $activePeriod?->name ?? 'Aktif' }}" max-width="max-w-2xl">
        <form action="{{ route('monitoring.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3.5">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Ruangan</label>
                    <select id="monitoringRoomSelect" name="room_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]" required>
                        @foreach ($rooms as $rm)
                            <option value="{{ $rm->id }}" @selected((string) request('room_id') === (string) $rm->id)>{{ $rm->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Objek Pemeriksaan</label>
                    <select id="checkTargetSelect" name="check_target" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option value="room" @selected(empty(request('asset_id')))>Kondisi Fisik Ruangan (7 Komponen)</option>
                        <option value="asset" @selected(! empty(request('asset_id')))>Aset di Dalam Ruangan</option>
                    </select>
                </div>
            </div>
            <div id="assetSelectWrapper" class="hidden">
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Pilih Aset yang Diperiksa</label>
                <select name="asset_id" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                    <option value="">Pilih Aset</option>
                    @foreach ($assets as $a)
                        <option value="{{ $a->id }}" @selected((string) request('asset_id') === (string) $a->id)>{{ $a->inventory_code }} - {{ $a->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- 7 Komponen Fisik Ruangan + Komponen Custom -->
            <div id="roomComponentsWrapper" class="rounded-2xl bg-[#F8F9FB] p-3.5 border border-gray-200/80">
                <div class="flex items-center justify-between gap-2 mb-2.5">
                    <div class="text-[12px] font-semibold text-gray-800">Detail Kondisi Komponen Ruangan</div>
                    <button type="button" id="addCustomCompBtn" class="inline-flex items-center gap-1 rounded-full border border-gray-200 bg-white px-2.5 py-1 text-[11px] font-medium text-gray-700 hover:bg-gray-50 transition">
                        <x-simas.icon name="plus" class="w-3 h-3" />
                        <span>Tambah Komponen</span>
                    </button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach ([
                        'roof_condition' => 'Atap & Plafon',
                        'wall_condition' => 'Dinding',
                        'floor_condition' => 'Lantai',
                        'door_window_condition' => 'Pintu & Jendela',
                        'electrical_condition' => 'Kelistrikan & Lampu',
                        'ventilation_condition' => 'Ventilasi & AC',
                        'furniture_condition' => 'Mebeler (Meja/Kursi)',
                    ] as $field => $label)
                        <div class="flex items-center justify-between gap-2 bg-white rounded-xl px-3 py-1.5 border border-gray-100">
                            <span class="text-[11.5px] font-medium text-gray-700">{{ $label }}</span>
                            <select name="{{ $field }}" class="room-comp-select simas-select rounded-lg px-2.5 py-1 text-[11.5px]">
                                <option value="baik">Baik</option>
                                <option value="rusak_ringan">Rusak Ringan</option>
                                <option value="rusak_berat">Rusak Berat</option>
                            </select>
                        </div>
                    @endforeach
                </div>
                <div id="extraComponentsList" class="mt-2.5 flex flex-col gap-2 empty:hidden"></div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Status Hasil Cek</label>
                    <select id="monitoringResultStatus" name="result_status" class="simas-select w-full rounded-xl px-3.5 py-2 text-[12.5px]">
                        <option value="layak">Layak / Baik</option>
                        <option value="perhatian">Perhatian / Rusak Ringan</option>
                        <option value="rusak_berat">Rusak Berat</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-gray-600 mb-1">Skor Kelayakan (%)</label>
                    <input id="monitoringScoreInput" type="number" name="feasibility_score" min="0" max="100" value="100" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]" required />
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Catatan Temuan Spesifik</label>
                <textarea rows="2" name="notes" placeholder="Contoh: Atap sudut barat bocor saat hujan, 2 lampu mati..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2 text-[12.5px] focus:outline-none focus:border-[#1A1A1A]"></textarea>
            </div>
            <x-simas.photo-uploader name="photos[]" label="Foto Dokumentasi (Opsional)" :max="5" :max-mb="4" :compact="true" />
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-full border border-gray-200 px-4 py-2 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="rounded-full bg-[#1A1A1A] px-5 py-2 text-[12.5px] font-medium text-white hover:bg-black">Simpan Hasil Cek</button>
            </div>
        </form>
    </x-simas.modal>

    <script>
        (function () {
            const targetSelect = document.getElementById('checkTargetSelect');
            const assetWrap = document.getElementById('assetSelectWrapper');
            const compWrap = document.getElementById('roomComponentsWrapper');
            const roomSelect = document.getElementById('monitoringRoomSelect');
            const compSelects = () => document.querySelectorAll('.room-comp-select');
            const extraList = document.getElementById('extraComponentsList');
            const addCompBtn = document.getElementById('addCustomCompBtn');
            const scoreInput = document.getElementById('monitoringScoreInput');
            const statusSelect = document.getElementById('monitoringResultStatus');
            let extraIdx = 0;

            if (targetSelect && assetWrap && compWrap) {
                const syncTarget = () => {
                    const isAsset = targetSelect.value === 'asset';
                    assetWrap.classList.toggle('hidden', !isAsset);
                    compWrap.classList.toggle('hidden', isAsset);
                };
                targetSelect.addEventListener('change', syncTarget);
                syncTarget();
            }

            const recalcScore = () => {
                const selects = compSelects();
                if (!selects.length || !scoreInput || !statusSelect) return;
                let total = 0;
                let hasBerat = false;
                let hasRingan = false;
                selects.forEach(s => {
                    if (s.value === 'baik') total += 100;
                    else if (s.value === 'rusak_ringan') { total += 65; hasRingan = true; }
                    else { total += 25; hasBerat = true; }
                });
                const avg = Math.round(total / selects.length);
                scoreInput.value = avg;
                statusSelect.value = hasBerat || avg < 60 ? 'rusak_berat' : (hasRingan || avg < 85 ? 'perhatian' : 'layak');
            };

            const appendCustomComponent = (name = '', condition = 'baik') => {
                if (!extraList) return;
                const idx = extraIdx++;
                const row = document.createElement('div');
                row.className = 'flex items-center gap-2 bg-white rounded-xl px-3 py-1.5 border border-gray-200/80';
                row.innerHTML = `
                    <input type="text" name="extra_components[${idx}][name]" placeholder="Nama komponen (mis. Proyektor / Papan Tulis)" class="flex-1 min-w-0 text-[12px] text-gray-800 bg-transparent focus:outline-none" required />
                    <select name="extra_components[${idx}][condition]" class="room-comp-select rounded-lg border border-gray-200 bg-[#F8F9FB] px-2.5 py-1 text-[11.5px] text-gray-800 focus:outline-none">
                        <option value="baik">Baik</option>
                        <option value="rusak_ringan">Rusak Ringan</option>
                        <option value="rusak_berat">Rusak Berat</option>
                    </select>
                    <button type="button" class="remove-extra-comp text-gray-400 hover:text-rose-600 px-1 text-[14px] leading-none" title="Hapus">&times;</button>
                `;
                row.querySelector('input').value = name;
                const sel = row.querySelector('select');
                sel.value = condition;
                sel.addEventListener('change', recalcScore);
                row.querySelector('.remove-extra-comp').addEventListener('click', () => {
                    row.remove();
                    recalcScore();
                });
                extraList.appendChild(row);
                recalcScore();
            };

            addCompBtn?.addEventListener('click', () => appendCustomComponent());
            compSelects().forEach(s => s.addEventListener('change', recalcScore));

            document.querySelectorAll('.detail-monitoring-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const data = JSON.parse(btn.dataset.checkDetail || '{}');
                    const titleEl = document.getElementById('modalDetailCekRuangan-title');
                    const bodyEl = document.getElementById('detailMonitoringBody');
                    if (titleEl) titleEl.textContent = `Detail Pemeriksaan - ${data.room_name || ''}`;
                    if (!bodyEl) return;

                    const escHtml = (val) => String(val ?? '').replace(/[&<>"']/g, (ch) => ({
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#39;',
                    }[ch]));
                    const fmtCond = (c) => ({ baik: 'Baik', rusak_ringan: 'Rusak Ringan', rusak_berat: 'Rusak Berat', hilang: 'Hilang', layak: 'Layak', perlu_perhatian: 'Perhatian' }[c] || escHtml(c) || '-');
                    const pillCls = (c) => c === 'baik' || c === 'layak' ? 'bg-emerald-50 text-emerald-700' : (c === 'rusak_ringan' || c === 'perlu_perhatian' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700');

                    let html = '<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">';
                    html += `<div class="rounded-2xl bg-[#F8F9FB] border border-gray-100 p-3.5">
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-gray-400 mb-1">Pemeriksaan Sebelumnya</div>
                        ${data.previous ? `<div class="flex items-center justify-between"><span class="text-[18px] font-bold text-gray-900">${escHtml(data.previous.score)}%</span><span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold ${pillCls(data.previous.status)}">${fmtCond(data.previous.status)}</span></div><div class="text-[11px] text-gray-500 mt-1">${escHtml(data.previous.checked_at)} • ${escHtml(data.previous.checker)}</div>` : '<p class="text-[12px] text-gray-400">Belum ada data sebelumnya.</p>'}
                    </div>`;
                    html += `<div class="rounded-2xl bg-[#F8F9FB] border border-gray-200 p-3.5">
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-[#F05A28] mb-1">Pemeriksaan Saat Ini</div>
                        ${data.current ? `<div class="flex items-center justify-between"><span class="text-[18px] font-bold text-gray-900">${escHtml(data.current.score)}%</span><span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold ${pillCls(data.current.status)}">${fmtCond(data.current.status)}</span></div><div class="text-[11px] text-gray-500 mt-1">${escHtml(data.current.checked_at)} • ${escHtml(data.current.checker)}</div>${data.current.notes ? `<p class="text-[11.5px] text-gray-600 mt-1.5">${escHtml(data.current.notes)}</p>` : ''}` : '<p class="text-[12px] text-gray-400">Belum diperiksa pada periode aktif.</p>'}
                    </div></div>`;

                    if (data.current?.components?.length) {
                        html += `<div><div class="text-[12px] font-semibold text-gray-800 mb-2">Rincian Komponen Ruangan</div><div class="grid grid-cols-1 sm:grid-cols-2 gap-2">`;
                        data.current.components.forEach(c => {
                            html += `<div class="flex items-center justify-between rounded-xl bg-[#F8F9FB] px-3 py-2 border border-gray-100"><span class="text-gray-700">${escHtml(c.name)}</span><span class="rounded-full px-2 py-0.5 text-[10.5px] font-semibold ${pillCls(c.condition)}">${fmtCond(c.condition)}</span></div>`;
                        });
                        html += '</div></div>';
                    }

                    if (data.current?.photos?.length) {
                        html += `<div><div class="text-[12px] font-semibold text-gray-800 mb-2">Foto Dokumentasi (${data.current.photos.length})</div><div class="grid grid-cols-2 sm:grid-cols-3 gap-2">`;
                        data.current.photos.forEach((src, i) => {
                            if (typeof src !== 'string' || !/^(\/|https?:\/\/)/.test(src)) return;
                            const safeSrc = escHtml(src);
                            html += `<button type="button" data-lightbox-src="${safeSrc}" data-lightbox-caption="${escHtml(data.room_name)} - Foto ${i + 1}" class="block rounded-xl overflow-hidden border border-gray-200 cursor-zoom-in"><img src="${safeSrc}" class="w-full h-24 object-cover hover:opacity-95" /></button>`;
                        });
                        html += '</div></div>';
                    }

                    if (data.asset_checks?.length) {
                        html += `<div><div class="text-[12px] font-semibold text-gray-800 mb-2">Pemeriksaan Aset di Ruangan (${data.asset_checks.length})</div><div class="flex flex-col gap-1.5">`;
                        data.asset_checks.forEach(ac => {
                            html += `<div class="flex items-center justify-between gap-2 rounded-xl bg-[#F8F9FB] px-3 py-2 border border-gray-100"><div class="min-w-0"><span class="font-semibold text-gray-900">${escHtml(ac.code)}</span> <span class="text-gray-600">${escHtml(ac.name)}</span></div><span class="shrink-0 inline-flex items-center gap-1 text-[11px] font-medium text-gray-700">${fmtCond(ac.prev)} <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg> <strong class="${ac.degraded ? 'text-rose-600' : 'text-emerald-700'}">${fmtCond(ac.curr)}</strong></span></div>`;
                        });
                        html += '</div></div>';
                    }

                    bodyEl.innerHTML = html;
                });
            });

            document.querySelectorAll('.prefill-monitoring-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    if (roomSelect && btn.dataset.prefillRoom) {
                        roomSelect.value = btn.dataset.prefillRoom;
                    }
                    if (extraList) {
                        extraList.innerHTML = '';
                        const extras = JSON.parse(btn.dataset.extraComponents || '[]');
                        extras.forEach(item => appendCustomComponent(item.name || '', item.condition || 'baik'));
                    }
                });
            });

            @if (! empty(request('asset_id')) || ! empty(request('room_id')))
                const preAssetRoom = @json(! empty(request('asset_id')) ? $assets->firstWhere('id', (int) request('asset_id'))?->room_id : null);
                if (roomSelect && preAssetRoom) {
                    roomSelect.value = String(preAssetRoom);
                }
                const monModal = document.getElementById('modalInputPemeriksaan');
                if (monModal) {
                    if (monModal.parentElement !== document.body) document.body.appendChild(monModal);
                    monModal.classList.remove('hidden');
                    monModal.classList.add('flex');
                    document.body.classList.add('overflow-hidden');
                }
            @endif

            const searchInput = document.getElementById('monitoringRoomSearch');
            const filterWrap = document.getElementById('monitoringStatusFilters');
            const roomCards = Array.from(document.querySelectorAll('[data-room-card]'));
            const emptyState = document.getElementById('monitoringEmptyState');
            const resultCount = document.getElementById('monitoringResultCount');
            let activeStatus = 'all';

            const applyMonitoringFilter = () => {
                const q = (searchInput?.value || '').trim().toLowerCase();
                let visible = 0;

                roomCards.forEach(card => {
                    const matchText = !q || (card.dataset.search || '').includes(q);
                    const matchStatus = activeStatus === 'all' || card.dataset.status === activeStatus;
                    const show = matchText && matchStatus;
                    card.classList.toggle('hidden', !show);
                    if (show) visible++;
                });

                if (emptyState) emptyState.classList.toggle('hidden', visible > 0);
                if (resultCount) resultCount.textContent = `Menampilkan ${visible} dari ${roomCards.length} ruangan`;
            };

            searchInput?.addEventListener('input', applyMonitoringFilter);

            filterWrap?.querySelectorAll('[data-status-filter]').forEach(btn => {
                btn.addEventListener('click', () => {
                    activeStatus = btn.dataset.statusFilter || 'all';
                    filterWrap.querySelectorAll('[data-status-filter]').forEach(el => {
                        const isActive = el === btn;
                        el.classList.toggle('bg-[#1A1A1A]', isActive);
                        el.classList.toggle('text-white', isActive);
                        el.classList.toggle('bg-[#F8F9FB]', !isActive);
                        el.classList.toggle('text-gray-600', !isActive);
                        el.classList.toggle('border', !isActive);
                        el.classList.toggle('border-gray-200', !isActive);
                    });
                    applyMonitoringFilter();
                });
            });
        })();
    </script>
</x-simas.app-shell>
