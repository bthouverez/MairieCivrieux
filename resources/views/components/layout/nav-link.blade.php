@props([
    'href',
    'active' => false,
])

<a
    href="{{ $href }}"
    {{ $attributes->merge(['class' =>
        'px-3 py-3 rounded-lg font-bold text-sm hover:bg-mist hover:text-brand dark:hover:bg-slate-700 dark:hover:text-white '
        .($active ? 'text-brand dark:text-white bg-mist dark:bg-slate-700' : 'text-slate-700 dark:text-slate-200')
    ]) }}
>
    {{ $slot }}
</a>
