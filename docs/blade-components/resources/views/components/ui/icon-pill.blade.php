@props([
    'href' => null,
    'label' => null, // visible text next to the icon, omit for icon-only
])

@php
    $classes = "inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2.5 font-[750] text-brand dark:text-slate-100 bg-mist dark:bg-slate-700 hover:bg-slate-100 dark:hover:bg-slate-600 transition";
@endphp

@if ($href)
    <a href="{{ $href }}" @unless($label) aria-label="{{ $attributes->get('aria-label') }}" @endunless {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
        @if ($label)<span>{{ $label }}</span>@endif
    </a>
@else
    <button type="button" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
        @if ($label)<span>{{ $label }}</span>@endif
    </button>
@endif
