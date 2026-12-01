@props([
    'href',
    'icon', // glyph, emoji or inline svg
    'tone' => 'brand', // brand | leaf — alternate per item for visual rhythm
])

<a href="{{ $href }}" class="min-h-[110px] border border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-[#172F40] rounded-2xl flex flex-col items-center justify-center text-center gap-2 p-3 text-[13px] font-extrabold text-slate-700 dark:text-slate-100 hover:-translate-y-1 hover:shadow-lg transition">
    <x-ui.icon-badge :tone="$tone">{{ $icon }}</x-ui.icon-badge>
    {{ $slot }}
</a>
