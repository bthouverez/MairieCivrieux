{{--
    A plain content section with the kicker/title/description header, used for
    "démarches", "enfance et famille", "vie locale", "contact", etc.
    Usage:
    <x-sections.simple-section kicker="Services en ligne" title="Mes démarches"
        description="Préparer vos démarches et accéder aux services officiels." background="mist">
        ...cards or quick-links grid...
    </x-sections.simple-section>
--}}
@props([
    'kicker' => null,
    'title',
    'description' => null,
    'background' => 'plain', // plain | mist | white
])

@php
    $bg = match ($background) {
        'mist' => 'bg-mist dark:bg-[#102536]',
        'white' => 'bg-[#f8fafb] dark:bg-[#102536]',
        default => '',
    };
@endphp

<section {{ $attributes->merge(['class' => trim('py-16 '.$bg)]) }}>
    <div class="w-[min(1160px,calc(100%-36px))] mx-auto">
        <x-ui.section-heading :kicker="$kicker" :title="$title" :description="$description" class="mb-6" />
        {{ $slot }}
    </div>
</section>
