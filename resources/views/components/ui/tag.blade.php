@props([
    'color' => 'leaf', // leaf | brand
])

@php
    $colors = [
        'leaf' => 'text-leaf bg-[#edf3ee] dark:bg-[#294638] dark:text-[#B8D6BB]',
        'brand' => 'text-brand-light bg-[#e7f0f5] dark:bg-[#24465B] dark:text-slate-100',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'text-[11px] font-extrabold px-2.5 py-1.5 rounded-full '.($colors[$color] ?? $colors['leaf'])]) }}>
    {{ $slot }}
</span>
