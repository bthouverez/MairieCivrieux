{{--
    Usage:
    <x-layout.site-footer tagline="Le site officiel de la commune de Civrieux, au cœur de la Dombes.">
        <x-layout.footer-column title="Ma mairie">
            <x-layout.footer-link href="#ma-mairie">Les élus</x-layout.footer-link>
            ...
        </x-layout.footer-column>
    </x-layout.site-footer>
--}}
@props([
    'tagline' => null,
    'bottomText' => '© Commune de Civrieux · Maquette de travail',
])

<footer class="bg-[#102f47] text-[#d8e5ec] py-12">
    <div class="w-[min(1160px,calc(100%-36px))] mx-auto">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div>
                <x-layout.brand light size="sm" />
                @if ($tagline)
                    <p class="text-[13px] text-[#c1d2dc] mt-3">{{ $tagline }}</p>
                @endif
            </div>

            {{ $slot }}
        </div>

        <div class="border-t border-white/20 mt-7 pt-4 text-xs text-[#a9bfcc] flex justify-between flex-wrap gap-2">
            <span>{{ $bottomText }}</span>
            @isset($bottom)
                {{ $bottom }}
            @else
                <span>Mentions légales · Confidentialité · Accessibilité</span>
            @endisset
        </div>
    </div>
</footer>
