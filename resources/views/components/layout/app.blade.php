{{--
    Layout global du site public.

    Usage :
    <x-layout.app title="Civrieux — Accueil">
        ... contenu de la page (inséré dans <main>) ...
    </x-layout.app>

    La police Inter (graisse 800 uniquement) est chargée ici : elle sert aux
    boutons d'appel à l'action (<x-ui.button>). Le reste du texte reste sur la
    pile système, conformément au choix typographique validé sur la maquette.
--}}
@props([
    'title' => 'Commune de Civrieux',
    'description' => "Le site officiel de la commune de Civrieux, au cœur de la Dombes (Ain).",
])

<!doctype html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@800&display=swap" rel="stylesheet">

    {{-- Applique le thème mémorisé avant le premier rendu, pour éviter le flash clair. --}}
    <script>
        try {
            if ((localStorage.getItem('civrieux-theme') ?? 'light') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        } catch (e) {}
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-ink bg-white dark:bg-[#0D1D2A] dark:text-[#E5EEF4]">

<x-layout.topbar />

<x-layout.site-header>
    <x-slot:nav>
        <x-layout.nav-link href="#ma-mairie">Ma mairie</x-layout.nav-link>
        <x-layout.nav-link href="#demarches">Mes démarches</x-layout.nav-link>
        <x-layout.nav-link href="#famille">Enfance et famille</x-layout.nav-link>
        <x-layout.nav-link href="#vie-locale">Vie locale</x-layout.nav-link>
    </x-slot:nav>
    <x-slot:actions>
        <x-layout.theme-toggle />
        <x-ui.icon-pill href="#recherche" aria-label="Rechercher">⌕</x-ui.icon-pill>
        <x-ui.button href="#contact" variant="solid" class="hidden lg:inline-flex !px-3.5 !py-2.5 text-sm">Nous contacter ↗</x-ui.button>
    </x-slot:actions>
</x-layout.site-header>

<main>
    {{ $slot }}
</main>

<x-layout.site-footer tagline="Le site officiel de la commune de Civrieux, au cœur de la Dombes.">
    <x-layout.footer-column title="Ma mairie">
        <x-layout.footer-link href="#ma-mairie">Les élus</x-layout.footer-link>
        <x-layout.footer-link href="#ma-mairie">Conseil municipal</x-layout.footer-link>
    </x-layout.footer-column>
    <x-layout.footer-column title="Mes démarches">
        <x-layout.footer-link href="#demarches">État civil</x-layout.footer-link>
        <x-layout.footer-link href="#contact">Contacter la mairie</x-layout.footer-link>
    </x-layout.footer-column>
    <x-layout.footer-column title="En ligne">
        <x-layout.footer-link href="#famille">Portail famille</x-layout.footer-link>
        <x-layout.footer-link href="#agenda">Agenda</x-layout.footer-link>
    </x-layout.footer-column>
</x-layout.site-footer>

</body>
</html>
