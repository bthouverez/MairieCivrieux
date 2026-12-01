@props([
    'value',
    'label',
])

<div>
    <b class="block text-brand dark:text-[#A9D8E4] text-2xl font-bold">{{ $value }}</b>
    <small class="text-muted dark:text-slate-400">{{ $label }}</small>
</div>
