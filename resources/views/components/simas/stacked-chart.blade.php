@props([
    'title' => 'Tren Perbaikan',
    'subtitle' => 'Rekap laporan masuk vs selesai diperbaiki',
    'series' => [],
])

<section {{ $attributes->merge(['class' => 'card-soft p-5 flex flex-col justify-between']) }}>
    <div>
        <h2 class="text-[15px] font-semibold text-[#111827]">{{ $title }}</h2>
        <p class="text-[11.5px] text-gray-400 mt-0.5">{{ $subtitle }}</p>
    </div>

    <div class="rounded-2xl bg-[#F8F9FB] p-3.5 mt-3 border border-gray-100">
        <div class="flex items-center justify-between mb-3">
            <span class="text-[12px] font-semibold text-gray-800">Masuk &amp; Selesai</span>
            <div class="flex items-center gap-3 text-[11px] text-gray-600">
                <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-[#F05A28]"></span> Selesai</span>
                <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-[#1A1A1A]"></span> Masuk</span>
            </div>
        </div>

        <div class="relative flex items-end gap-2 h-[175px] pt-2">
            <div class="flex flex-col justify-between h-[150px] text-[10px] text-gray-400 pr-1 pb-5 tabular-nums">
                <span>50</span><span>40</span><span>30</span><span>20</span><span>10</span><span>00</span>
            </div>
            <div class="flex-1 grid grid-cols-8 gap-2 items-end h-[150px] border-b border-dashed border-gray-200 pb-1">
                @foreach ($series as $item)
                    <div class="flex flex-col items-center justify-end h-full gap-1">
                        <div class="w-full max-w-[20px] flex flex-col justify-end gap-[3px] h-[126px]">
                            <div class="w-full rounded-[6px] stripe-orange simas-bar-anim"
                                 style="height: {{ $item['selesai_height'] ?? min(50, (int) $item['selesai']) }}%;"
                                 title="Selesai: {{ $item['selesai'] }}"></div>
                            <div class="w-full rounded-[6px] bg-[#1A1A1A] simas-bar-anim"
                                 style="height: {{ $item['masuk_height'] ?? min(50, (int) $item['masuk']) }}%;"
                                 title="Masuk: {{ $item['masuk'] }}"></div>
                        </div>
                        <span class="text-[10px] text-gray-400 mt-1">{{ $item['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
