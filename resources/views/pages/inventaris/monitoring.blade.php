<x-simas.app-shell title="Monitoring & Pemetaan Ruang — SIMAS Sekolah" active-nav="monitoring">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Monitoring &amp; Pemetaan Ruangan</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Pemeriksaan kondisi aset berkala dan pemetaan kelayakan fisik ruangan per periode.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <span class="inline-flex items-center h-10 rounded-full bg-white border border-gray-200/80 px-4 text-[12.5px] text-gray-500">
                <span>Periode: <strong class="font-semibold text-gray-900">{{ $activePeriod?->name ?? 'Belum Ada Periode' }}</strong></span>
            </span>
            <button type="button" data-modal-open="modalInputPemeriksaan" class="inline-flex items-center gap-1.5 h-10 rounded-full bg-[#1A1A1A] px-5 text-[12.5px] font-medium text-white hover:bg-black transition">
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
        <div class="lg:col-span-7 card-soft p-5 flex items-center justify-between gap-4">
            <div>
                <h2 class="text-[14px] font-semibold text-[#111827]">Ringkasan Perubahan Kondisi Aset</h2>
                <p class="text-[12px] text-gray-500 mt-1">Perbandingan hasil cek periode berjalan terhadap kondisi sebelumnya.</p>
            </div>
            <div class="flex items-center gap-4 tabular-nums">
                <div class="text-center">
                    <div class="text-[22px] font-bold text-emerald-600">{{ number_format($tetapBaikCount, 0, ',', '.') }}</div>
                    <div class="text-[11px] text-gray-400">Tetap Baik</div>
                </div>
                <div class="text-center">
                    <div class="text-[22px] font-bold text-amber-600">{{ number_format($turunKondisiCount, 0, ',', '.') }}</div>
                    <div class="text-[11px] text-gray-400">Turun Kondisi</div>
                </div>
                <div class="text-center">
                    <div class="text-[22px] font-bold text-rose-600">{{ number_format($hilangAfkirCount, 0, ',', '.') }}</div>
                    <div class="text-[11px] text-gray-400">Hilang / Afkir</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pemetaan Kondisi Ruangan Grid -->
    <section class="card-soft p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-[15px] font-semibold text-[#111827]">Peta Kelayakan Ruangan</h2>
            <div class="flex items-center gap-3 text-[11.5px] text-gray-600">
                <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-emerald-500"></span> Layak</span>
                <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-amber-500"></span> Perhatian</span>
                <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-rose-500"></span> Rusak Berat</span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
            @foreach ($rooms as $rm)
                @php
                    $latestCheck = $rm->roomChecks->first();
                    $score = (int) round((float) ($latestCheck?->feasibility_score ?? $rm->last_feasibility_score ?? 100));
                    $statusKey = $latestCheck?->feasibility_status ?? $rm->last_feasibility_status ?? 'layak';
                    $statusText = match ($statusKey) {
                        'layak' => 'Layak',
                        'perlu_perhatian' => 'Perhatian',
                        default => 'Rusak Berat',
                    };
                    $bar = match($statusKey) {
                        'layak' => 'bg-emerald-500',
                        'perlu_perhatian' => 'bg-amber-500',
                        default => 'bg-rose-500',
                    };
                    $pill = match($statusKey) {
                        'layak' => 'bg-emerald-50 text-emerald-700',
                        'perlu_perhatian' => 'bg-amber-50 text-amber-700',
                        default => 'bg-rose-50 text-rose-700',
                    };

                    $componentLabels = [
                        'roof_condition' => 'Atap',
                        'wall_condition' => 'Dinding',
                        'floor_condition' => 'Lantai',
                        'door_window_condition' => 'Pintu/Jendela',
                        'electrical_condition' => 'Kelistrikan',
                        'ventilation_condition' => 'Ventilasi/AC',
                        'furniture_condition' => 'Mebeler',
                    ];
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
                    }
                @endphp
                <div class="rounded-2xl bg-[#F8F9FB] p-4 border border-gray-100 flex flex-col justify-between gap-2.5">
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-[14px] font-semibold text-gray-900">{{ $rm->name }}</span>
                            <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $pill }}">{{ $statusText }}</span>
                        </div>
                        <div class="flex items-center justify-between text-[12px] text-gray-500 mb-2">
                            <span class="truncate pr-2">{{ $latestCheck?->notes ?: ($rm->building?->name ?? 'Belum diperiksa periode ini') }}</span>
                            <span class="font-bold text-gray-900 tabular-nums">{{ $score }}%</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-gray-200 overflow-hidden mb-2.5">
                            <div class="h-full rounded-full {{ $bar }}" style="width: {{ max(0, min(100, $score)) }}%;"></div>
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
                            <div class="text-[11px] text-emerald-700 font-medium">Semua 7 komponen fisik kondisi baik</div>
                        @else
                            <div class="text-[11px] text-gray-400">Belum ada pemeriksaan pada periode ini</div>
                        @endif
                    </div>

                    <div class="flex items-center justify-between pt-2 border-t border-gray-200/60 text-[11px]">
                        <a href="{{ route('denah.index', ['room_id' => $rm->id]) }}" class="font-medium text-gray-500 hover:text-gray-900">Lihat di Denah</a>
                        <button type="button" data-modal-open="modalInputPemeriksaan" data-prefill-room="{{ $rm->id }}" class="prefill-monitoring-btn inline-flex items-center gap-1 font-semibold text-[#111827] hover:text-[#F05A28]">
                            <span>{{ $latestCheck ? 'Perbarui Cek' : 'Cek Sekarang' }}</span>
                            <x-simas.icon name="arrow-right" class="w-3 h-3" />
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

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
                    <option value="">-- Pilih Aset --</option>
                    @foreach ($assets as $a)
                        <option value="{{ $a->id }}" @selected((string) request('asset_id') === (string) $a->id)>{{ $a->inventory_code }} — {{ $a->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- 7 Komponen Fisik Ruangan -->
            <div id="roomComponentsWrapper" class="rounded-2xl bg-[#F8F9FB] p-3.5 border border-gray-200/80">
                <div class="text-[12px] font-semibold text-gray-800 mb-2.5">Detail Kondisi Komponen Ruangan</div>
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
            <x-simas.photo-uploader name="photo" label="Foto Dokumentasi (Opsional)" :max="1" :max-mb="4" :compact="true" />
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
            const compSelects = document.querySelectorAll('.room-comp-select');
            const scoreInput = document.getElementById('monitoringScoreInput');
            const statusSelect = document.getElementById('monitoringResultStatus');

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
                if (!compSelects.length || !scoreInput || !statusSelect) return;
                let total = 0;
                let hasBerat = false;
                let hasRingan = false;
                compSelects.forEach(s => {
                    if (s.value === 'baik') total += 100;
                    else if (s.value === 'rusak_ringan') { total += 65; hasRingan = true; }
                    else { total += 25; hasBerat = true; }
                });
                const avg = Math.round(total / compSelects.length);
                scoreInput.value = avg;
                statusSelect.value = hasBerat || avg < 60 ? 'rusak_berat' : (hasRingan || avg < 85 ? 'perhatian' : 'layak');
            };

            compSelects.forEach(s => s.addEventListener('change', recalcScore));

            document.querySelectorAll('.prefill-monitoring-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    if (roomSelect && btn.dataset.prefillRoom) {
                        roomSelect.value = btn.dataset.prefillRoom;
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
        })();
    </script>
</x-simas.app-shell>
