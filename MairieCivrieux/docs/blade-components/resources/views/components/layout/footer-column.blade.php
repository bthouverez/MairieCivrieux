@props([
    'title',
])

<div>
    <h3 class="text-white text-[15px] font-bold mb-2">{{ $title }}</h3>
    <div class="flex flex-col">
        {{ $slot }}
    </div>
</div>
