@props([
    'category',
    'title',
    'href' => '#',
    'label' => 'Lire la suite →',
    'gradient' => 'from-[#cfe1e3] via-[#8ba9a3] to-brand-light', // Tailwind gradient stop classes
    'imageHeight' => 'h-[175px]',
])

<article {{ $attributes->merge(['class' => 'border border-slate-100 dark:border-slate-700 rounded-2xl overflow-hidden shadow-sm bg-white dark:bg-[#142B3B]']) }}>
    <div class="{{ $imageHeight }} bg-gradient-to-br {{ $gradient }}"></div>
    <div class="p-5">
        <div class="text-[11px] uppercase tracking-[.1em] text-brand-light font-[850]">{{ $category }}</div>
        <h3 class="text-lg leading-snug my-2 font-bold dark:text-slate-100">{{ $title }}</h3>
        <p class="text-sm text-muted dark:text-slate-400 mb-3">{{ $slot }}</p>
        <a href="{{ $href }}" class="text-sm font-extrabold text-brand-light">{{ $label }}</a>
    </div>
</article>
