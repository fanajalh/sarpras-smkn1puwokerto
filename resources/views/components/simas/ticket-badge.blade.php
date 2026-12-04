@props([
    'kind' => 'status', // 'status' | 'urgency'
    'value' => '',
    'label' => null,
])

@php
    if ($kind === 'urgency') {
        $classes = match ($value) {
            'darurat' => 'bg-rose-50 text-rose-700',
            'tinggi' => 'bg-amber-50 text-amber-700',
            default => 'bg-gray-100 text-gray-700',
        };
        $text = $label ?? match ($value) {
            'darurat' => 'Darurat',
            'tinggi' => 'Tinggi',
            'sedang' => 'Sedang',
            default => 'Rendah',
        };
    } else {
        $classes = match ($value) {
            'selesai' => 'bg-emerald-50 text-emerald-700',
            'dalam_perbaikan', 'dikerjakan' => 'bg-amber-50 text-amber-700',
            'diverifikasi', 'ditugaskan' => 'bg-sky-50 text-sky-700',
            'ditolak', 'dibatalkan' => 'bg-gray-100 text-gray-600',
            default => 'bg-rose-50 text-rose-700',
        };
        $text = $label ?? match ($value) {
            'dilaporkan' => 'Dilaporkan',
            'diverifikasi' => 'Diverifikasi',
            'dalam_perbaikan' => 'Dalam Perbaikan',
            'selesai' => 'Sukses',
            'ditolak' => 'Ditolak',
            'ditugaskan' => 'Menunggu',
            'dikerjakan' => 'Dikerjakan',
            'dibatalkan' => 'Dibatalkan',
            default => ucfirst((string) $value),
        };
    }
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold whitespace-nowrap {$classes}"]) }}>
    {{ $text }}
</span>

