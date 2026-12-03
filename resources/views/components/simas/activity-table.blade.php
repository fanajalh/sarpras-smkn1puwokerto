@props([
    'title' => 'Aktivitas & Tiket Terbaru',
    'rows' => [],
    'search' => '',
])

<section {{ $attributes->merge(['class' => 'card-soft p-5 flex flex-col justify-between']) }}>
    <div>
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <h2 class="text-[15px] font-semibold text-[#111827]">{{ $title }}</h2>
            <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                <div class="relative">
                    <svg class="w-3.5 h-3.5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari tiket atau aset..." class="rounded-full border border-gray-200 bg-[#F8F9FB] pl-8 pr-3.5 py-1.5 text-[12px] text-gray-700 placeholder:text-gray-400 focus:outline-none focus:border-gray-400 w-44 sm:w-56" />
                </div>
                <button type="submit" class="flex items-center gap-1.5 rounded-full border border-gray-200 bg-white px-3.5 py-1.5 text-[12px] font-medium text-gray-700 hover:bg-gray-50">
                    Cari
                    <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 6h18M7 12h10M10 18h4"/></svg>
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8F9FB] text-[11.5px] font-medium text-gray-500">
                        <th class="py-2.5 pl-4 pr-3 rounded-l-xl">Kode Tiket</th>
                        <th class="py-2.5 px-3">Aktivitas / Aset</th>
                        <th class="py-2.5 px-3">Est. Biaya</th>
                        <th class="py-2.5 px-3">Status</th>
                        <th class="py-2.5 px-3">Tanggal</th>
                        <th class="py-2.5 pr-4 rounded-r-xl w-10 text-right"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-[12.5px]">
                    @forelse ($rows as $row)
                        @php
                            $dot = match($row['status']) {
                                'Selesai' => ['text-emerald-600', 'bg-emerald-500'],
                                'Darurat', 'Ditolak' => ['text-rose-600', 'bg-rose-500'],
                                default => ['text-amber-600', 'bg-amber-500'],
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3 pl-4 pr-3 font-medium text-gray-800 tabular-nums">{{ $row['code'] }}</td>
                            <td class="py-3 px-3 text-gray-800">{{ $row['title'] }}</td>
                            <td class="py-3 px-3 font-medium text-gray-800 tabular-nums">{{ $row['cost'] }}</td>
                            <td class="py-3 px-3">
                                <span class="inline-flex items-center gap-1.5 font-medium {{ $dot[0] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $dot[1] }}"></span>{{ $row['status'] }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-gray-500 tabular-nums">{{ $row['date'] }}</td>
                            <td class="py-3 pr-4 text-right text-gray-400">
                                @if (!empty($row['id']) && auth()->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras', 'teknisi']))
                                    <a href="{{ route('perbaikan.show', $row['id']) }}" class="inline-flex items-center justify-center rounded-full p-1 hover:bg-gray-100 hover:text-gray-800 transition" title="Detail Tiket">
                                        <x-simas.icon name="more" />
                                    </a>
                                @else
                                    <span class="inline-flex items-center justify-center p-1"><x-simas.icon name="more" /></span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-gray-400">Belum ada tiket aktivitas terbaru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
