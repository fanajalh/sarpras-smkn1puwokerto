@props([
    'name' => 'photos[]',
    'label' => 'Foto Bukti',
    'max' => 3,
    'maxMb' => 4,
    'compact' => false,
])

@php
    $isMultiple = ((int) $max) > 1;
    $errorKey = rtrim($name, '[]');
@endphp

<div data-simas-photo-uploader data-max="{{ (int) $max }}" data-max-mb="{{ (int) $maxMb }}" data-compact="{{ $compact ? '1' : '0' }}">
    <div class="flex items-center justify-between mb-1.5">
        <label class="block text-[12px] font-medium text-gray-600">
            {{ $label }} ({{ $isMultiple ? "Maks. {$max} Foto, " : '' }}maks. {{ $maxMb }}MB)
        </label>
        @if ($isMultiple)
            <span data-photo-counter class="text-[11px] font-medium text-gray-400 tabular-nums">0 / {{ (int) $max }} foto</span>
        @endif
    </div>

    <input data-photo-real type="file" name="{{ $name }}" @if($isMultiple) multiple @endif accept="image/jpeg,image/png,image/webp,image/gif,.jpg,.jpeg,.jfif,.png,.webp" class="hidden" />
    <input data-photo-add type="file" @if($isMultiple) multiple @endif accept="image/jpeg,image/png,image/webp,image/gif,.jpg,.jpeg,.jfif,.png,.webp" class="hidden" />
    <input data-photo-replace type="file" accept="image/jpeg,image/png,image/webp,image/gif,.jpg,.jpeg,.jfif,.png,.webp" class="hidden" />

    <div data-photo-grid class="grid {{ $isMultiple ? ($compact ? 'grid-cols-1 sm:grid-cols-2' : 'grid-cols-1 sm:grid-cols-3') : 'grid-cols-1' }} gap-3">
        <button type="button" onclick="this.closest('[data-simas-photo-uploader]').querySelector('[data-photo-real]').click()" class="{{ $compact ? 'min-h-[88px] py-3 px-2' : 'min-h-[160px] p-4' }} rounded-2xl border border-dashed border-gray-300 bg-[#F8F9FB] hover:border-[#1A1A1A] hover:bg-white transition flex flex-col items-center justify-center gap-1.5 text-center cursor-pointer">
            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white border border-gray-200 text-gray-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
            </span>
            <span class="text-[12px] font-semibold text-gray-800">{{ $isMultiple ? 'Tambah Foto' : 'Pilih Foto' }}</span>
            <span class="text-[10.5px] text-gray-400">{{ $compact ? "Maks. {$maxMb}MB • JPG/PNG/WebP" : "JPG, PNG, WebP (maks. {$maxMb}MB)" }}</span>
        </button>
    </div>
    <p data-photo-error class="hidden text-[11.5px] font-medium text-rose-600 mt-1.5"></p>

    @php
        $photoValidationMessages = collect($errors->get($errorKey))
            ->merge(collect($errors->get($errorKey.'.*'))->flatten())
            ->filter()
            ->unique()
            ->values();
    @endphp
    @foreach ($photoValidationMessages as $photoMsg)
        <p class="text-[11.5px] font-medium text-rose-600 mt-1">{{ $photoMsg }}</p>
    @endforeach
</div>
