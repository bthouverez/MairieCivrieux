@props([
    'href' => null,
    'variant' => 'solid', // solid | light | ghost
])

@php
    $base = "inline-flex items-center gap-2 rounded-xl px-5 py-3.5 font-extrabold font-['Inter'] transition";
    $variants = [
        'solid' => 'bg-brand text-white hover:bg-brand-light',
        'light' => 'bg-white text-brand hover:bg-slate-50',
        'ghost' => 'border border-white/50 text-white hover:bg-white/10',
    ];
    $classes = $base.' '.($variants[$variant] ?? $variants['solid']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $attributes->get('type', 'button') }}" {{ $attributes->except('type')->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
