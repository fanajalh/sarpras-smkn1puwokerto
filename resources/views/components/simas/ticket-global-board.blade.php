@props([
    'reported' => collect(),
    'inProgress' => collect(),
    'completed' => collect(),
    'reportedCount' => 0,
    'inProgressCount' => 0,
    'completedCount' => 0,
    'routeName' => 'perbaikan.index',
    'linkItemsToDetail' => true,
    'colsClass' => 'grid-cols-1 md:grid-cols-3',
])

@php
    $columns = [
        [
            'title' => 'Baru Dilaporkan',
            'count' => $reportedCount,
            'items' => $reported,
            'url' => route($routeName, ['status' => 'dilaporkan']),
            'pill' => 'bg-rose-50 text-rose-700',
            'empty' => 'Belum ada laporan baru.',
        ],
        [
            'title' => 'Sedang Dikerjakan',
            'count' => $inProgressCount,
            'items' => $inProgress,
            'url' => route($routeName, ['status' => 'proses']),
            'pill' => 'bg-amber-50 text-amber-700',
            'empty' => 'Tidak ada barang dalam perbaikan.',
        ],
        [
            'title' => 'Sukses Diperbaiki',
            'count' => $completedCount,
            'items' => $completed,
            'url' => route($routeName, ['status' => 'selesai']),
            'pill' => 'bg-emerald-50 text-emerald-700',
            'empty' => 'Belum ada perbaikan selesai.',
        ],
    ];
@endphp

<div class="grid {{ $colsClass }} gap-3.5">
    @foreach ($columns as $col)
        <div class="card-soft p-4">
            <div class="flex items-center justify-between gap-2 mb-2.5">
                <span class="text-[13px] font-semibold text-[#111827]">{{ $col['title'] }}</span>
                <a href="{{ $col['url'] }}" class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $col['pill'] }} hover:opacity-80 tabular-nums">
                    <span>{{ $col['count'] }} Tiket</span>
                    <x-simas.icon name="arrow-right" class="w-3 h-3" />
                </a>
            </div>
            <div class="flex flex-col gap-1.5">
                @forelse ($col['items'] as $item)
                    @php
                        $itemLabel = $item->asset ? $item->asset->name : $item->title;
                        $locLabel = $item->room?->name ?? $item->ticket_number;
                        $href = $linkItemsToDetail
                            ? route('perbaikan.show', $item)
                            : route($routeName, ['kode' => $item->ticket_number]);
                    @endphp
                    <a href="{{ $href }}" class="flex items-center justify-between gap-2 rounded-xl bg-[#F8F9FB] px-3 py-2 text-[12px] hover:bg-gray-100 transition">
                        <span class="font-medium text-gray-800 truncate">{{ $itemLabel }}</span>
                        <span class="shrink-0 text-[11px] text-gray-500 tabular-nums">{{ $locLabel }}</span>
                    </a>
                @empty
                    <p class="text-[12px] text-gray-400 py-2">{{ $col['empty'] }}</p>
                @endforelse
            </div>
        </div>
    @endforeach
</div>
