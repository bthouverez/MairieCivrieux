@props([
    'contactHref' => '#contact',
])

<div class="bg-[#103a5b] text-[#eaf3f8] text-[13px] py-1.5">
    <div class="w-[min(1160px,calc(100%-36px))] mx-auto flex justify-between flex-wrap gap-1">
        <span>{{ $slot->isEmpty() ? 'Commune de Civrieux · Ain (01390)' : $slot }}</span>
        <span class="hidden sm:inline">Une question ? <a href="{{ $contactHref }}" class="underline">Contacter la mairie</a></span>
    </div>
</div>
