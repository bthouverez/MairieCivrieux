{{--
    Requires Alpine.js (shipped by default with Livewire/Filament apps) and
    Tailwind's `darkMode: 'class'`. Toggles a `dark` class on <html> and
    remembers the choice in localStorage.
--}}
<button
    type="button"
    x-data="{
        dark: (localStorage.getItem('civrieux-theme') ?? 'light') === 'dark',
        toggle() {
            this.dark = !this.dark;
            document.documentElement.classList.toggle('dark', this.dark);
            try { localStorage.setItem('civrieux-theme', this.dark ? 'dark' : 'light'); } catch (e) {}
        },
        init() { document.documentElement.classList.toggle('dark', this.dark); }
    }"
    x-init="init()"
    @click="toggle()"
    :aria-pressed="dark.toString()"
    {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-brand dark:text-slate-100 rounded-xl px-3 py-2.5 font-[750] text-[13px]"]) }}
>
    <span x-text="dark ? '☀' : '☾'"></span>
    <span x-text="dark ? 'Mode clair' : 'Mode sombre'"></span>
</button>
