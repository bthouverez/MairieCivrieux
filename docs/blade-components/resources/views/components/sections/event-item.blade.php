@props([
    'day',
    'month',
    'title',
    'place',
    'tagLabel' => null,
    'tagColor' => 'leaf',
    'href' => null,
])

@php
    $tag = $tagLabel ? '<x-ui.tag :color="$tagColor">'.$tagLabel.'</x-ui.tag>' : null;
@endphp

@php($Element = $href ? 'a' : 'div')

<{{ $Element }} @if($href) href="{{ $href }}" @endif class="grid grid-cols-[68px_1fr_auto] items-center gap-4 bg-white dark:bg-[#172F40] border border-slate-100 dark:border-slate-700 rounded-2xl p-4">
    <div class="bg-[#e8f0f5] dark:bg-[#24465B] rounded-xl text-center p-2 text-brand dark:text-slate-100">
        <b class="block text-2xl">{{ $day }}</b>
        <small class="font-[850] uppercase text-[10px]">{{ $month }}</small>
    </div>
    <div>
        <h3 class="text-[15px] font-bold mb-0.5 dark:text-slate-100">{{ $title }}</h3>
        <p class="text-[13px] text-muted dark:text-slate-400">{{ $place }}</p>
    </div>
    @if ($tagLabel)
        <x-ui.tag :color="$tagColor">{{ $tagLabel }}</x-ui.tag>
    @endif
</{{ $Element }}>
