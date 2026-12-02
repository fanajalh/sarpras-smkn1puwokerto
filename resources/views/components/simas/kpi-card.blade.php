@props([
    'title',
    'value',
    'trend' => '0%',
    'trendUp' => true,
    'subtitle' => 'Periode ini',
    'variant' => 'default',
])

@php
    $isOrange = $variant === 'orange';
@endphp

<div {{ $attributes->merge([
    'class' => $isOrange
        ? 'rounded-[22px] bg-gradient-to-br from-[#F46A38] to-[#E84D1A] p-4.5 text-white flex flex-col justify-between shadow-[0_4px_12px_rgba(240,90,40,0.10)] transition-transform duration-150 hover:-translate-y-0.5'
        : 'card-soft p-4.5 flex flex-col justify-between hover:-translate-y-0.5'
]) }}>
    <div class="flex items-start justify-between">
        <span class="text-[13px] font-medium {{ $isOrange ? 'text-white/90' : 'text-gray-600' }}">
            {{ $title }}
        </span>
        <span class="flex h-8 w-8 items-center justify-center rounded-full {{ $isOrange ? 'bg-white/15 text-white' : 'bg-[#F3F4F6] text-gray-700' }}">
            {{ $icon ?? '' }}
        </span>
    </div>

    <div class="mt-4">
        <div class="text-[32px] font-bold tracking-tight tabular-nums leading-none {{ $isOrange ? 'text-white' : 'text-[#111827]' }}">
            {{ $value }}
        </div>
        <div class="flex items-center gap-1.5 mt-2.5">
            <span class="rounded-full px-2 py-0.5 text-[10.5px] font-semibold {{ $isOrange ? 'bg-white/20 text-white' : ($trendUp ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600') }}">
                {{ $trendUp ? '↑' : '↓' }} {{ ltrim($trend, '+-') }}
            </span>
            <span class="text-[11px] {{ $isOrange ? 'text-white/80' : 'text-gray-400' }}">
                {{ $subtitle }}
            </span>
        </div>
    </div>
</div>

