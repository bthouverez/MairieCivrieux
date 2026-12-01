{{-- Soft warning/disclaimer banner, e.g. for placeholder content in a mockup --}}
<div {{ $attributes->merge(['class' => "bg-[#fff7e8] dark:bg-[#3A3020] border border-[#f0dfbd] dark:border-[#665332] text-[#7c6b4c] dark:text-[#EAD9B5] rounded-lg px-4 py-2.5 text-xs"]) }}>
    {{ $slot }}
</div>
