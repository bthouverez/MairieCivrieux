# Composants Blade — Mairie de Civrieux

Composants Blade anonymes extraits de la maquette Tailwind (`ChatGPT/tailwind.html`), prêts à être copiés dans un futur projet Laravel + Livewire + Filament.

## Installation

1. Copier le dossier `resources/views/components/` dans le projet Laravel (il s'intègre directement : Laravel détecte les composants anonymes sous `resources/views/components/`, utilisables en `<x-ui.button>`, `<x-sections.hero>`, etc., le nom de dossier devenant le préfixe).
2. Fusionner `tailwind.config.snippet.js` dans le `tailwind.config.js` du projet (couleurs `brand`, `teal`, `leaf`, `ink`, `muted`, `mist`, et `darkMode: 'class'`).
3. S'assurer qu'Alpine.js est chargé (fourni par défaut avec Livewire ≥ 3 et Filament) — nécessaire pour `<x-layout.theme-toggle>`.
4. Pour les 4 boutons d'appel à l'action (`<x-ui.button>`), charger la police Inter en graisse 800 uniquement (comme dans la maquette) :
   ```html
   <link href="https://fonts.googleapis.com/css2?family=Inter:wght@800&display=swap" rel="stylesheet">
   ```
   Le reste du texte reste sur la pile système (`system-ui`/Segoe UI), volontairement non remplacée par Inter partout — voir le choix typographique validé sur la maquette.
5. `examples/home.blade.php` montre l'assemblage complet d'une page proche de la maquette d'origine ; à copier/adapter, pas à utiliser tel quel.

## Organisation

- `ui/` — briques génériques sans logique de page : `button`, `icon-pill`, `icon-badge`, `tag`, `stat`, `note`, `section-heading`.
- `layout/` — ossature de page : `topbar`, `brand`, `nav-link`, `theme-toggle`, `site-header`, `footer-column`, `footer-link`, `site-footer`.
- `sections/` — blocs de contenu réutilisables : `hero`, `quick-link` + `quick-links-panel`, `news-card`, `event-item`, `split-section` (bloc texte + illustration, réversible), `simple-section` (section titrée générique).

## Points d'attention

- Tous les composants sont **anonymes** (pas de classe PHP) : props déclarées via `@props([...])` en tête de fichier.
- Les couleurs/graisses reprennent exactement les valeurs validées sur la maquette (ex. `font-[850]`, `tracking-[.15em]` pour les kickers) — éviter de les arrondir aux classes Tailwind standard (`font-extrabold`, etc.), l'écart visuel avait été explicitement signalé.
- `split-section` et `simple-section` couvrent à eux deux la plupart des sections de contenu (« Ma mairie », « Mes démarches », « Enfance et famille », « Vie locale », « La lettre municipale », « Contact ») : partir de ces deux-là avant d'écrire une nouvelle section from scratch.
- Rien ici n'est branché à des données réelles ou à Filament : ce sont des composants de présentation (front public), à nourrir ensuite avec de vrais modèles/contrôleurs Livewire.
