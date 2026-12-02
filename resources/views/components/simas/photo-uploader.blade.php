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

    <input data-photo-real type="file" name="{{ $name }}" @if($isMultiple) multiple @endif accept="image/*" class="hidden" />
    <input data-photo-add type="file" @if($isMultiple) multiple @endif accept="image/*" class="hidden" />
    <input data-photo-replace type="file" accept="image/*" class="hidden" />

    <div data-photo-grid class="grid {{ $isMultiple ? ($compact ? 'grid-cols-1 sm:grid-cols-2' : 'grid-cols-1 sm:grid-cols-3') : 'grid-cols-1' }} gap-3"></div>
    <p data-photo-error class="hidden text-[11.5px] text-rose-600 mt-1.5"></p>

    @error($errorKey)
        <p class="text-[11.5px] text-rose-600 mt-1">{{ $message }}</p>
    @enderror
    @error($errorKey.'.*')
        <p class="text-[11.5px] text-rose-600 mt-1">{{ $message }}</p>
    @enderror
</div>

