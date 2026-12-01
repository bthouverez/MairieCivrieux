{{--
    Usage:
    <x-layout.site-header>
        <x-slot:nav>
            <x-layout.nav-link href="#ma-mairie">Ma mairie</x-layout.nav-link>
            ...
        </x-slot:nav>
        <x-slot:actions>
            <x-layout.theme-toggle />
            <x-ui.icon-pill href="#recherche" aria-label="Rechercher">⌕</x-ui.icon-pill>
            <x-ui.button href="#contact" variant="solid" class="hidden lg:inline-flex !px-3.5 !py-2.5 text-sm">Nous contacter ↗</x-ui.button>
        </x-slot:actions>
    </x-layout.site-header>
--}}
@props([
    'brandHref' => '/',
])

<header class="sticky top-0 z-20 bg-white/90 dark:bg-[#0D1D2A]/95 backdrop-blur border-b border-slate-100 dark:border-slate-700/50">
    <div class="w-[min(1160px,calc(100%-36px))] mx-auto h-20 flex items-center justify-between gap-5">
        <x-layout.brand :href="$brandHref" />

        @isset($nav)
            <nav aria-label="Menu principal" class="hidden md:flex gap-1">
                {{ $nav }}
            </nav>
        @endisset

        @isset($actions)
            <div class="flex gap-2 items-center">
                {{ $actions }}
            </div>
        @endisset
    </div>
</header>
