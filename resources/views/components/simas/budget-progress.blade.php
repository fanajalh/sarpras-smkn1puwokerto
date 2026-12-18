@props([
    'title' => 'Serapan Anggaran Pemeliharaan',
    'usedLabel',
    'totalLabel',
    'separatorLabel' => 'terpakai dari',
    'percent' => 0,
    'actionUrl' => null,
    'actionLabel' => null,
])

@php
    $clamped = max(0, min(100, (float) $percent));
@endphp

<section {{ $attributes->merge(['class' => 'card-soft p-5']) }}>
    <div class="flex items-center justify-between gap-2 mb-3.5">
        <h2 class="text-[14px] font-semibold text-[#111827]">{{ $title }}</h2>
        @if ($actionUrl && $actionLabel)
            <a href="{{ $actionUrl }}" class="shrink-0 rounded-full bg-[#F3F4F6] px-2.5 py-0.5 text-[11px] font-medium text-gray-700 hover:bg-gray-200 transition">
                {{ $actionLabel }}
            </a>
        @endif
    </div>

    <div class="h-3.5 w-full rounded-full stripe-track overflow-hidden p-0.5">
        <div class="h-full rounded-full bg-[#F05A28] transition-all duration-300" style="width: {{ $clamped }}%;"></div>
    </div>

    <div class="flex items-center justify-between mt-2.5 text-[11.5px] tabular-nums">
        <div>
            <span class="font-bold text-gray-900">{{ $usedLabel }}</span>
            <span class="text-gray-400"> {{ $separatorLabel }}</span>
        </div>
        <span class="font-semibold text-gray-800">{{ $totalLabel }}</span>
    </div>
</section>

