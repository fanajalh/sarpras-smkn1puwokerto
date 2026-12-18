@php
    $assetCountByRoom = $assets->groupBy('room_id')->map->count();
    $isLoggedIn = auth()->check();
    $canUseAdminStore = auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']) ?? false;
    $formAction = $canUseAdminStore ? route('perbaikan.store') : route('pelaporan.store');
@endphp

<div class="max-w-[580px] mx-auto flex flex-col gap-3.5">
    <!-- Kartu Judul Form (Gaya Google Form) -->
    <div class="card-soft border-t-4 border-t-[#F05A28] p-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h1 class="text-[22px] sm:text-[26px] font-bold tracking-tight text-[#111827] leading-tight">Lapor Kerusakan</h1>
                <p class="text-[12.5px] text-gray-500 mt-1">
                    {{ $isLoggedIn ? 'Laporkan barang atau ruangan rusak.' : 'Laporkan kerusakan fasilitas tanpa perlu login.' }}
                </p>
            </div>
            <a href="{{ route('scan') }}" class="shrink-0 rounded-full bg-[#F3F4F6] px-3.5 py-1.5 text-[12px] font-medium text-gray-700 hover:bg-gray-200">
                Scan QR
            </a>
        </div>
        <p class="text-[11.5px] text-gray-400 mt-2"><span class="text-[#F05A28] font-semibold">*</span> Wajib diisi</p>
    </div>

    <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3.5">
        @csrf

        @if (! $isLoggedIn)
            <div class="card-soft p-4 sm:p-5 flex flex-col gap-3">
                <div class="text-[13.5px] font-semibold text-[#111827]">1. Pelapor</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Nama <span class="text-[#F05A28]">*</span></label>
                        <input type="text" name="reporter_name" value="{{ old('reporter_name') }}" placeholder="Nama lengkap" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[14px] focus:bg-white focus:outline-none focus:border-[#F05A28]" required />
                    </div>
                    <div>
                        <label class="block text-[12px] font-medium text-gray-600 mb-1">Kelas / Unit</label>
                        <input type="text" name="reporter_unit" value="{{ old('reporter_unit') }}" placeholder="Contoh: XI RPL 1 / Guru" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[14px] focus:bg-white focus:outline-none focus:border-[#F05A28]" />
                    </div>
                </div>
            </div>
        @endif

        <div class="card-soft p-4 sm:p-5 flex flex-col gap-3">
            <div class="text-[13.5px] font-semibold text-[#111827]">{{ $isLoggedIn ? '1.' : '2.' }} Lokasi &amp; Barang</div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Ruangan <span class="text-[#F05A28]">*</span></label>
                <select id="pelaporanRoomSelect" name="room_id" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[14px]" required>
                    <option value="">{{ $rooms->isEmpty() ? 'Belum ada ruangan terdaftar di sistem' : 'Pilih ruangan' }}</option>
                    @foreach ($rooms as $r)
                        @php $cnt = $assetCountByRoom[$r->id] ?? 0; @endphp
                        <option value="{{ $r->id }}" @selected((string) old('room_id', $selectedRoomId) === (string) $r->id)>{{ $r->name }} - {{ $r->building?->name ?? '-' }}{{ $cnt > 0 ? " ({$cnt})" : '' }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[12px] font-medium text-gray-600 mb-1">Barang (Opsional)</label>
                <select id="pelaporanAssetSelect" name="asset_id" class="simas-select w-full rounded-xl px-3.5 py-2.5 text-[14px]" data-selected="{{ old('asset_id', $selectedAssetId) }}">
                    <option value="">Kerusakan ruangan / tanpa stiker QR</option>
                    @foreach ($assets as $a)
                        <option value="{{ $a->id }}" data-room-id="{{ $a->room_id }}" @selected((string) old('asset_id', $selectedAssetId) === (string) $a->id)>{{ $a->inventory_code }} - {{ $a->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="card-soft p-4 sm:p-5">
            <div class="text-[13.5px] font-semibold text-[#111827] mb-2.5">{{ $isLoggedIn ? '2.' : '3.' }} Urgensi <span class="text-[#F05A28]">*</span></div>
            @php $selectedUrgency = old('urgency', 'sedang'); @endphp
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                @foreach ([
                    'rendah' => ['Rendah', 'Normal'],
                    'sedang' => ['Sedang', 'Perlu dicek'],
                    'tinggi' => ['Tinggi', 'Ganggu KBM'],
                    'darurat' => ['Darurat', 'Bahaya'],
                ] as $val => [$label, $hint])
                    <label class="flex flex-col items-center justify-center text-center rounded-xl border border-gray-200 bg-[#F8F9FB] px-3 py-2.5 cursor-pointer transition hover:border-gray-300 has-[:checked]:border-[#F05A28] has-[:checked]:bg-orange-50/70 has-[:checked]:ring-1 has-[:checked]:ring-[#F05A28]">
                        <input type="radio" name="urgency" value="{{ $val }}" @checked($selectedUrgency === $val) class="sr-only" required />
                        <span class="block text-[13px] font-semibold text-gray-900">{{ $label }}</span>
                        <span class="block text-[11px] text-gray-500 mt-0.5">{{ $hint }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="card-soft p-4 sm:p-5 flex flex-col gap-3">
            <div class="text-[13.5px] font-semibold text-[#111827]">{{ $isLoggedIn ? '3.' : '4.' }} Keluhan &amp; Foto <span class="text-[#F05A28]">*</span></div>
            <input type="text" name="title" value="{{ old('title') }}" placeholder="Judul singkat (contoh: Proyektor mati)" class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[14px] focus:bg-white focus:outline-none focus:border-[#F05A28]" required />
            <textarea rows="3" name="description" placeholder="Jelaskan kerusakannya..." class="w-full rounded-xl border border-gray-200 bg-[#F8F9FB] px-3.5 py-2.5 text-[14px] focus:bg-white focus:outline-none focus:border-[#F05A28]" required>{{ old('description') }}</textarea>
            <x-simas.photo-uploader name="photos[]" label="Foto (Opsional, maks. 3)" :max="3" :max-mb="4" :compact="true" />
        </div>

        <button type="submit" class="w-full rounded-full bg-[#F05A28] py-3.5 text-[14.5px] font-semibold text-white shadow-sm hover:bg-[#DF4819] active:scale-[0.99] transition">
            Kirim Laporan
        </button>
    </form>

    <!-- Lacak Status & Riwayat -->
    <div class="card-soft p-4 sm:p-5 mt-2">
        <div class="text-[13.5px] font-semibold text-[#111827] mb-2.5">Lacak Tiket</div>
        <form method="GET" action="{{ url()->current() }}" class="flex gap-2">
            <input type="text" name="kode" value="{{ $lookupCode }}" placeholder="Kode tiket (contoh: TKT_000075)" class="flex-1 min-w-0 rounded-full border border-gray-200 bg-[#F8F9FB] px-4 py-2 text-[13.5px] focus:bg-white focus:outline-none focus:border-[#1A1A1A]" />
            <button type="submit" class="shrink-0 rounded-full bg-[#1A1A1A] px-5 py-2 text-[13px] font-medium text-white hover:bg-black">Cek</button>
        </form>

        @if ($lookupCode !== '')
            @if ($trackedTicket)
                <div class="mt-3 rounded-2xl bg-[#F8F9FB] p-3.5 border border-gray-100">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                        <span class="text-[12px] font-semibold text-gray-600 tabular-nums">{{ $trackedTicket->ticket_number }} • {{ $trackedTicket->room?->name ?? '-' }}</span>
                        <span class="rounded-full bg-white border border-gray-200 px-2.5 py-0.5 text-[11px] font-semibold text-gray-800">{{ $trackedTicket->statusLabel() }}</span>
                    </div>
                    <div class="text-[13.5px] font-semibold text-gray-900">{{ $trackedTicket->title }}</div>
                    <div class="text-[11.5px] text-gray-500 mt-1 tabular-nums">
                        Dilaporkan: {{ $trackedTicket->reported_at?->translatedFormat('d M Y H:i') ?? '-' }}
                        @if ($trackedTicket->completed_at)
                            • Selesai: {{ $trackedTicket->completed_at->translatedFormat('d M Y H:i') }}
                        @endif
                    </div>
                    @if ($trackedTicket->maintenanceTask?->action_notes)
                        <p class="text-[12px] text-gray-600 mt-1.5">{{ $trackedTicket->maintenanceTask->action_notes }}</p>
                    @endif
                </div>
            @else
                <p class="mt-2.5 text-[12px] text-rose-600">Tiket "{{ $lookupCode }}" tidak ditemukan.</p>
            @endif
        @endif
    </div>

    <div class="card-soft p-4 sm:p-5">
        <div class="text-[13.5px] font-semibold text-[#111827] mb-3">
            {{ $isLoggedIn ? 'Riwayat Laporan Saya' : 'Riwayat di Sesi Ini' }}
        </div>
        <div class="flex flex-col gap-2.5">
            @forelse ($myTickets as $my)
                @php
                    $dot = match($my->status) {
                        'selesai' => 'bg-emerald-500',
                        'dalam_perbaikan' => 'bg-amber-500',
                        'ditolak' => 'bg-rose-500',
                        default => 'bg-gray-500',
                    };
                    $text = match($my->status) {
                        'selesai' => 'text-emerald-600',
                        'dalam_perbaikan' => 'text-amber-600',
                        'ditolak' => 'text-rose-600',
                        default => 'text-gray-700',
                    };
                @endphp
                <div class="rounded-2xl bg-[#F8F9FB] p-3.5 border border-gray-100">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                        <span class="text-[11.5px] font-semibold text-gray-500 tabular-nums">{{ $my->ticket_number }} • {{ $my->reported_at?->translatedFormat('d M Y') ?? '-' }}</span>
                        <span class="inline-flex items-center gap-1.5 text-[11.5px] font-semibold {{ $text }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>{{ $my->statusLabel() }}
                        </span>
                    </div>
                    <div class="text-[13.5px] font-semibold text-gray-900">{{ $my->title }}</div>
                    <p class="text-[12px] text-gray-600 mt-0.5">
                        {{ $my->maintenanceTask?->action_notes ?: ($my->rejection_reason ?: $my->description) }}
                    </p>
                </div>
            @empty
                <div class="rounded-2xl bg-[#F8F9FB] p-4 border border-gray-100 text-center text-[12.5px] text-gray-400">
                    Belum ada laporan.
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    (function () {
        const roomSelect = document.getElementById('pelaporanRoomSelect');
        const assetSelect = document.getElementById('pelaporanAssetSelect');
        if (!roomSelect || !assetSelect) return;

        const allAssetOptions = Array.from(assetSelect.querySelectorAll('option[data-room-id]'));
        let initialAssetId = assetSelect.dataset.selected || '';

        const syncAssets = () => {
            const roomId = roomSelect.value;
            assetSelect.innerHTML = '';

            if (!roomId) {
                assetSelect.disabled = true;
                assetSelect.add(new Option('Pilih ruangan terlebih dahulu', ''));
                return;
            }

            assetSelect.disabled = false;
            const matched = allAssetOptions.filter(opt => opt.dataset.roomId === roomId);
            const defaultLabel = matched.length > 0
                ? `Barang Tanpa QR / Pilih dari ${matched.length} Aset`
                : 'Barang Tanpa QR / Kerusakan Fisik Ruangan';
            assetSelect.add(new Option(defaultLabel, ''));

            matched.forEach(opt => {
                const cloned = opt.cloneNode(true);
                if (initialAssetId && cloned.value === initialAssetId) {
                    cloned.selected = true;
                }
                assetSelect.add(cloned);
            });
            initialAssetId = '';
            assetSelect.dispatchEvent(new Event('change'));
        };

        roomSelect.addEventListener('change', syncAssets);
        syncAssets();
    })();
</script>

