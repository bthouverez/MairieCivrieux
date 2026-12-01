{{--
    Usage:
    <x-sections.hero eyebrow="Au cœur de la Dombes" title="Bienvenue à<br>Civrieux."
        description="Un village vivant, entre nature, étangs et convivialité.">
        <x-slot:actions>
            <x-ui.button href="#vie-locale" variant="light">Découvrir la commune →</x-ui.button>
            <x-ui.button href="#demarches" variant="ghost">Mes démarches</x-ui.button>
        </x-slot:actions>
        <x-slot:art>{{ - - optional illustration/image markup - - }}</x-slot:art>
    </x-sections.hero>
--}}
@props([
    'eyebrow' => null,
    'title', // may contain inline HTML, e.g. a <br>
    'description' => null,
])

<div class="relative overflow-hidden text-white bg-[radial-gradient(ellipse_at_82%_10%,#70b8c555,transparent_28%),linear-gradient(112deg,#123f62,#174A72_52%,#287DA5)]">
    <div class="w-[min(1160px,calc(100%-36px))] mx-auto grid md:grid-cols-[1.2fr_.8fr] items-center gap-9 py-14 md:py-20 relative z-10">
        <div>
            @if ($eyebrow)
                <span class="text-[12px] uppercase tracking-[.15em] font-[850] text-[#a9dce4] before:content-[''] before:inline-block before:w-6 before:h-0.5 before:bg-teal before:align-middle before:mr-2">{{ $eyebrow }}</span>
            @endif
            <h1 class="text-[42px] md:text-[64px] leading-[1.02] tracking-[-.045em] my-4 font-bold">{!! $title !!}</h1>
            @if ($description)
                <p class="max-w-[530px] text-[#e0edf3] text-lg">{{ $description }}</p>
            @endif
            @isset($actions)
                <div class="mt-2">{{ $actions }}</div>
            @endisset
        </div>

        @isset($art)
            {{ $art }}
        @else
            <div class="relative h-[245px] rounded-[27px] overflow-hidden rotate-2 border border-white/35 shadow-2xl bg-[linear-gradient(#c5dfe1_0_45%,#8aa98b_46%_66%,#367c94_67%)]">
                <i class="absolute right-[50px] top-[30px] w-12 h-12 rounded-full bg-[#f1e3bd]"></i>
                <i class="absolute -left-[10%] bottom-[45px] w-[120%] h-[105px] rounded-t-full bg-[#78977a] -rotate-6"></i>
                <i class="absolute -bottom-6 -left-[5%] w-[110%] h-[75px] rounded-t-full bg-brand-light"></i>
            </div>
        @endisset
    </div>
</div>
