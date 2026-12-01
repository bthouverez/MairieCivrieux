@props([
    'href' => '/',
    'name' => 'CIVRIEUX',
    'tagline' => "COMMUNE DE L'AIN",
    'size' => 'md', // sm (40px, for footer) | md (48px, for header)
    'light' => false, // force white text, e.g. in a dark header/footer
])

@php
    $seal = $size === 'sm' ? 'w-10 h-10 text-lg' : 'w-12 h-12 text-xl';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'flex items-center gap-3 font-black tracking-[.14em] '.($light ? 'text-white' : 'text-brand dark:text-slate-100')]) }}>
    <span class="{{ $seal }} rounded-full bg-gradient-to-br from-brand to-brand-light grid place-items-center text-white shadow-lg shadow-brand/30">
        {{ substr($name, 0, 1) }}
    </span>
    <span>{{ $name }}<small class="block text-[10px] tracking-[.12em] font-semibold {{ $light ? 'text-[#c1d2dc]' : 'text-muted dark:text-slate-400' }}">{{ $tagline }}</small></span>
</a>
