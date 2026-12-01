{{--
    The floating "accès rapides" panel that overlaps the hero's bottom edge.
    Usage:
    <x-sections.quick-links-panel kicker="En un clic" title="Vos accès rapides" moreHref="#demarches">
        <x-sections.quick-link href="#demarches" icon="▤" tone="brand">État civil & démarches</x-sections.quick-link>
        ...
    </x-sections.quick-links-panel>
--}}
@props([
    'kicker' => null,
    'title',
    'moreHref' => null,
    'moreLabel' => 'Tous les services →',
    'columns' => 6, // grid columns at md breakpoint and above
])

<div class="w-[min(1160px,calc(100%-36px))] mx-auto">
    <div class="relative -mt-10 z-10 bg-white dark:bg-[#142B3B] p-5 rounded-[21px] shadow-xl border border-slate-100 dark:border-slate-700">
        <x-ui.section-heading :kicker="$kicker" :title="$title" :more-href="$moreHref" :more-label="$moreLabel" class="mb-4" />
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-{{ $columns }} gap-3">
            {{ $slot }}
        </div>
    </div>
</div>
