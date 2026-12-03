@props([
    'title' => 'QR Aset Prioritas',
    'addUrl' => '#',
])

<section {{ $attributes->merge(['class' => 'card-soft p-5 flex-1']) }}>
    <div class="flex items-center justify-between mb-3.5">
        <div class="flex items-center gap-2">
            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#F3F4F6] text-gray-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M7 7h.01M17 7h.01M7 17h.01M17 17h.01"/></svg>
            </span>
            <h2 class="text-[14px] font-semibold text-[#111827]">{{ $title }}</h2>
        </div>
        <a href="{{ $addUrl }}" class="inline-flex items-center gap-1 rounded-full bg-[#F3F4F6] px-3 py-1 text-[11.5px] font-medium text-gray-700 hover:bg-gray-200 transition">
            <x-simas.icon name="plus" class="w-3 h-3" />
            <span>Tambah</span>
        </a>
    </div>

    <div class="grid grid-cols-2 gap-3">
        {{ $slot }}
    </div>
</section>

