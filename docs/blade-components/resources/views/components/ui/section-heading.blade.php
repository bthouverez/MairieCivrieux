@props([
    'kicker' => null,
    'title',
    'description' => null,
    'moreHref' => null,
    'moreLabel' => null,
    'dark' => false, // use on dark-background sections (e.g. the kiosk band)
])

<div {{ $attributes->merge(['class' => 'flex justify-between items-end gap-5 flex-wrap']) }}>
    <div>
        @if ($kicker)
            <span class="{{ $dark ? 'text-teal' : 'text-brand-light' }} text-xs uppercase tracking-[.15em] font-[850]">{{ $kicker }}</span>
        @endif
        <h2 class="text-[26px] tracking-[-.03em] mt-0.5 font-bold {{ $dark ? 'text-white' : 'text-brand dark:text-[#A9D8E4]' }}">{{ $title }}</h2>
        @if ($description)
            <p class="text-muted dark:text-slate-400 mt-1.5">{{ $description }}</p>
        @endif
    </div>
    @if ($moreHref)
        <a href="{{ $moreHref }}" class="text-brand-light font-[850] whitespace-nowrap text-sm">{{ $moreLabel ?? 'Voir tout →' }}</a>
    @endif
</div>
