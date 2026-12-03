<x-simas.app-shell title="Notifikasi — SIMAS Sekolah" active-nav="notifikasi">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-[26px] md:text-[30px] font-semibold tracking-tight text-[#111827] leading-tight">Pusat Notifikasi</h1>
            <p class="text-[13.5px] text-gray-500 mt-1">Pembaruan tiket kerusakan, penugasan teknisi, status laporan, dan antrean persetujuan.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('notifikasi.index') }}" class="inline-flex items-center h-9 rounded-full px-4 text-[12.5px] font-medium transition {{ $filter !== 'unread' ? 'bg-[#1A1A1A] text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}">
                Semua
            </a>
            <a href="{{ route('notifikasi.index', ['filter' => 'unread']) }}" class="inline-flex items-center gap-1.5 h-9 rounded-full px-4 text-[12.5px] font-medium transition {{ $filter === 'unread' ? 'bg-[#1A1A1A] text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}">
                <span>Belum Dibaca</span>
                @if ($unreadCount > 0)
                    <span class="rounded-full px-1.5 py-0.5 text-[10px] font-bold {{ $filter === 'unread' ? 'bg-[#F05A28] text-white' : 'bg-rose-50 text-rose-600' }}">{{ $unreadCount }}</span>
                @endif
            </a>
            @if ($unreadCount > 0)
                <form action="{{ route('notifikasi.read-all') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center h-9 rounded-full border border-gray-200 bg-white px-4 text-[12.5px] font-medium text-gray-700 hover:bg-gray-50 transition">
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </div>
    </div>

    <section class="card-soft p-5">
        <div class="flex flex-col gap-3">
            @forelse ($notifications as $item)
                @php
                    $badgeClass = match($item['tone']) {
                        'rose' => 'bg-rose-50 text-rose-700',
                        'emerald' => 'bg-emerald-50 text-emerald-700',
                        default => 'bg-amber-50 text-amber-700',
                    };
                @endphp
                <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl p-4 border transition {{ $item['is_unread'] ? 'bg-white border-gray-200' : 'bg-[#F8F9FB] border-gray-100 opacity-85' }}">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            @if ($item['is_unread'])
                                <span class="h-2 w-2 rounded-full bg-[#F05A28] shrink-0"></span>
                            @endif
                            <span class="rounded-full px-2.5 py-0.5 text-[10.5px] font-semibold {{ $badgeClass }}">{{ $item['category'] }}</span>
                            <span class="text-[11px] text-gray-400 tabular-nums">{{ $item['time']?->diffForHumans() ?? '' }}</span>
                        </div>
                        <div class="text-[14px] font-semibold text-gray-900">{{ $item['title'] }}</div>
                        <p class="text-[12.5px] text-gray-500 mt-0.5">{{ $item['body'] }}</p>
                    </div>
                    <a href="{{ $item['url'] }}" class="shrink-0 inline-flex items-center h-8 rounded-full bg-[#1A1A1A] px-4 text-[12px] font-medium text-white hover:bg-black transition">
                        {{ $item['action_label'] }}
                    </a>
                </div>
            @empty
                <div class="rounded-2xl bg-[#F8F9FB] p-8 border border-gray-100 text-center text-[13px] text-gray-400">
                    Tidak ada notifikasi {{ $filter === 'unread' ? 'yang belum dibaca' : 'saat ini' }}.
                </div>
            @endforelse
        </div>
    </section>
</x-simas.app-shell>

