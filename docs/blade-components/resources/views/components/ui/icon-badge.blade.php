@props([
    'tone' => 'brand', // brand | leaf
    'size' => 'md', // sm (36px) | md (44px)
])

@php
    $tones = [
        'brand' => 'bg-[#e7f0f5] dark:bg-[#24465B] text-brand-light',
        'leaf' => 'bg-[#eaf1eb] dark:bg-[#294638] text-leaf',
    ];
    $sizes = [
        'sm' => 'w-9 h-9 text-lg',
        'md' => 'w-11 h-11 text-xl',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'rounded-full grid place-items-center '.($sizes[$size] ?? $sizes['md']).' '.($tones[$tone] ?? $tones['brand'])]) }}>
    {{ $slot }}
</span>
