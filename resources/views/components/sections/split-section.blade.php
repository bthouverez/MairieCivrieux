{{--
    General "media + text" band used for "Ma mairie" (image left, text right) and
    the "lettre municipale" kiosk band (text left, media right).
    Usage:
    <x-sections.split-section kicker="Votre commune" title="Une mairie à votre écoute" reverse dark="false">
        <x-slot:media>...illustration markup...</x-slot:media>
        <p>Retrouvez les élus, le conseil municipal des enfants...</p>
        <x-slot:actions><x-ui.button href="#">Découvrir ma mairie →</x-ui.button></x-slot:actions>
    </x-sections.split-section>
--}}
@props([
    'kicker' => null,
    'title',
    'reverse' => false, // true = media on the right instead of the left
    'dark' => false,
])

<section {{ $attributes->merge(['class' => 'py-16'.($dark ? ' bg-[#123f62] text-white' : '')]) }}>
    <div class="w-[min(1160px,calc(100%-36px))] mx-auto grid md:grid-cols-2 gap-9 md:gap-10 items-center">
        @if ($reverse)
            <div class="order-2 md:order-2">@isset($media){{ $media }}@endisset</div>
            <div class="order-1 md:order-1">
                @if ($kicker)<span class="{{ $dark ? 'text-teal' : 'text-brand-light' }} text-xs uppercase tracking-[.15em] font-[850]">{{ $kicker }}</span>@endif
                <h2 class="text-[26px] tracking-[-.03em] mt-0.5 font-bold {{ $dark ? 'text-white' : 'text-brand dark:text-[#A9D8E4]' }}">{{ $title }}</h2>
                <div class="{{ $dark ? 'text-[#d9e8ef]' : 'text-muted dark:text-slate-400' }} mt-3 space-y-2">{{ $slot }}</div>
                @isset($actions)<div class="mt-4">{{ $actions }}</div>@endisset
            </div>
        @else
            <div>@isset($media){{ $media }}@endisset</div>
            <div>
                @if ($kicker)<span class="{{ $dark ? 'text-teal' : 'text-brand-light' }} text-xs uppercase tracking-[.15em] font-[850]">{{ $kicker }}</span>@endif
                <h2 class="text-[26px] tracking-[-.03em] mt-0.5 font-bold {{ $dark ? 'text-white' : 'text-brand dark:text-[#A9D8E4]' }}">{{ $title }}</h2>
                <div class="{{ $dark ? 'text-[#d9e8ef]' : 'text-muted dark:text-slate-400' }} mt-3 space-y-2">{{ $slot }}</div>
                @isset($actions)<div class="mt-4">{{ $actions }}</div>@endisset
            </div>
        @endif
    </div>
</section>
