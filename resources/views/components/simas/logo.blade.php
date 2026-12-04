@props([
    'size' => 'w-9 h-9',
])

<svg {{ $attributes->merge(['class' => $size.' shrink-0']) }} viewBox="0 0 36 36" fill="none" aria-hidden="true">
    <rect x="2" y="2" width="14.5" height="14.5" rx="4.5" fill="#1A1A1A"/>
    <rect x="19.5" y="2" width="14.5" height="14.5" rx="4.5" fill="#F05A28"/>
    <path d="M24 12L29.5 6.5M29.5 6.5H25.2M29.5 6.5V10.8" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    <rect x="2" y="19.5" width="14.5" height="14.5" rx="4.5" fill="#1A1A1A"/>
    <rect x="19.5" y="19.5" width="14.5" height="14.5" rx="4.5" fill="#1A1A1A"/>
</svg>
