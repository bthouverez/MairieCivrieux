{{--
    Example assembly showing how the components compose into a page close to
    the original "ChatGPT" Tailwind mockup. Not meant to be used as-is — copy
    into resources/views/ and wire real routes/content once the Laravel app
    exists.
--}}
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
    <x-sections.hero eyebrow="Au cœur de la Dombes" title="Bienvenue à<br>Civrieux."
        description="Un village vivant, entre nature, étangs et convivialité. Retrouvez ici les informations utiles à votre quotidien.">
        <x-slot:actions>
            <x-ui.button href="#vie-locale" variant="light">Découvrir la commune →</x-ui.button>
            <x-ui.button href="#demarches" variant="ghost">Mes démarches</x-ui.button>
        </x-slot:actions>
    </x-sections.hero>

    <x-sections.quick-links-panel kicker="En un clic" title="Vos accès rapides" moreHref="#demarches">
        <x-sections.quick-link href="#demarches" icon="▤" tone="brand">État civil &amp; démarches</x-sections.quick-link>
        <x-sections.quick-link href="#famille" icon="⌂" tone="leaf">Portail famille</x-sections.quick-link>
        <x-sections.quick-link href="#agenda" icon="▦" tone="brand">Agenda communal</x-sections.quick-link>
        <x-sections.quick-link href="#ma-mairie" icon="♜" tone="leaf">Conseil municipal</x-sections.quick-link>
        <x-sections.quick-link href="#vie-locale" icon="♧" tone="brand">Associations</x-sections.quick-link>
        <x-sections.quick-link href="#contact" icon="✉" tone="leaf">Contacter la mairie</x-sections.quick-link>
    </x-sections.quick-links-panel>

    <section class="py-16">
        <div class="w-[min(1160px,calc(100%-36px))] mx-auto">
            <x-ui.section-heading kicker="À la une" title="Les actualités de Civrieux"
                description="Les dernières informations et nouvelles de la commune."
                more-href="#" more-label="Toutes les actualités →" class="mb-6" />

            <div class="grid md:grid-cols-[1.3fr_1fr_1fr] gap-4">
                <x-sections.news-card category="Vie municipale · Exemple" title="Bienvenue sur le futur site de Civrieux"
                    image-height="h-[205px]" href="#">
                    Un nouvel espace pour retrouver les informations municipales, vos démarches et les rendez-vous de la commune.
                </x-sections.news-card>
                <x-sections.news-card category="Enfance &amp; famille · Exemple" title="Informations aux familles"
                    gradient="from-[#dbe9ed] via-[#b7cdbd] to-leaf" href="#" label="En savoir plus →">
                    Retrouvez les informations concernant l'école et les services périscolaires.
                </x-sections.news-card>
                <x-sections.news-card category="Vie locale · Exemple" title="La vie associative à Civrieux"
                    gradient="from-[#e9dfc7] via-[#a8c3b7] to-brand-light" href="#" label="Découvrir →">
                    Les associations font vivre le village tout au long de l'année.
                </x-sections.news-card>
            </div>

            <x-ui.note class="mt-5">
                Maquette de démonstration : actualités, événements et textes fictifs à remplacer par des contenus validés.
            </x-ui.note>
        </div>
    </section>

    <section id="agenda" class="bg-mist dark:bg-[#102536] py-16">
        <div class="w-[min(1160px,calc(100%-36px))] mx-auto grid md:grid-cols-[.8fr_1.2fr] gap-9">
            <x-ui.section-heading kicker="À noter dans vos agendas" title="Les prochains rendez-vous"
                description="Les événements municipaux, associatifs et les temps forts de la vie du village."
                more-href="#" more-label="Voir tout l'agenda →" />
            <div class="flex flex-col gap-3">
                <x-sections.event-item day="--" month="Date" title="Prochain événement communal"
                    place="Lieu à préciser · Informations à venir" tag-label="Commune" />
                <x-sections.event-item day="--" month="Date" title="Rendez-vous associatif"
                    place="Lieu à préciser · Informations à venir" tag-label="Association" />
                <x-sections.event-item day="--" month="Date" title="Conseil municipal"
                    place="Mairie de Civrieux · Date à confirmer" tag-label="Municipal" />
            </div>
        </div>
    </section>

    <x-sections.split-section kicker="Votre commune" title="Une mairie à votre écoute">
        <x-slot:media>
            <div class="h-[300px] rounded-[23px] bg-[linear-gradient(#c5dfe1_0_43%,#8aa98b_44%_65%,#287da5_66%)]"></div>
        </x-slot:media>
        <p>Retrouvez les élus, le conseil municipal des enfants, les commissions, les services municipaux et les décisions qui concernent la vie de Civrieux.</p>
        <p>Procès-verbaux, marchés publics, budgets, arrêtés et documents d'urbanisme seront accessibles depuis votre espace municipal.</p>
        <x-slot:actions>
            <x-ui.button href="#">Découvrir ma mairie →</x-ui.button>
            <div class="flex gap-6 mt-6">
                <x-ui.stat value="01390" label="Code postal" />
                <x-ui.stat value="Ain" label="Département" />
                <x-ui.stat value="Dombes" label="Territoire" />
            </div>
        </x-slot:actions>
    </x-sections.split-section>

    <x-sections.simple-section kicker="Services en ligne" title="Mes démarches"
        description="Préparer vos démarches et accéder aux services officiels." background="white">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- one <article> per démarche, e.g. reusing a small card partial --}}
        </div>
    </x-sections.simple-section>

    <x-sections.simple-section kicker="Grandir à Civrieux" title="Enfance et famille"
        description="Les services et informations utiles aux enfants, aux parents et aux familles.">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            <x-sections.quick-link href="#" icon="⌂" tone="brand">École</x-sections.quick-link>
            <x-sections.quick-link href="#" icon="◷" tone="leaf">Périscolaire &amp; inscriptions</x-sections.quick-link>
            <x-sections.quick-link href="#" icon="♡" tone="brand">CCAS</x-sections.quick-link>
            <x-sections.quick-link href="#" icon="✿" tone="leaf">Cimetière</x-sections.quick-link>
        </div>
    </x-sections.simple-section>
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
