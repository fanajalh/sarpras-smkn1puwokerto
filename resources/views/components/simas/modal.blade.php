@props([
    'id',
    'title',
    'subtitle' => null,
    'maxWidth' => 'max-w-xl',
])

<div id="{{ $id }}" class="simas-modal fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/35 backdrop-blur-[2px]" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title">
    <div class="w-full {{ $maxWidth }} rounded-[24px] bg-white shadow-[0_12px_32px_rgba(15,23,42,0.09)] border border-gray-100 overflow-hidden">
        <div class="flex items-start justify-between gap-4 px-6 pt-5 pb-4 border-b border-gray-100">
            <div>
                <h3 id="{{ $id }}-title" class="text-[17px] font-semibold text-[#111827]">{{ $title }}</h3>
                @if ($subtitle)
                    <p class="text-[12px] text-gray-500 mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
            <button type="button" data-modal-close class="flex h-8 w-8 items-center justify-center rounded-full bg-[#F3F4F6] text-gray-500 hover:bg-gray-200 hover:text-gray-900 transition" aria-label="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="p-6 max-h-[78vh] overflow-y-auto">
            {{ $slot }}
        </div>
    </div>
</div>

