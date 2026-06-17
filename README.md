# 8.2-Module-Portfolio

Persoonlijke portfolio-website voor een Software Development student. Donker, "cyber-minimalistisch" ontwerp met een monospace/sans-serif typografiecombinatie, gebouwd in PHP, HTML, CSS en vanilla JavaScript.

## Mappenstructuur

```
8.2-Module-Portfolio/
├── index.php              Hoofdpagina (hero, about, skills, projects, contact, footer)
├── css/
│   └── style.css          Alle styling (design tokens, layout, componenten, responsive)
├── js/
│   └── main.js             Mobiel menu + contactformulier-feedback
├── assets/
│   ├── icons/              Losse UI-iconen (svg) — tailwind, next.js, mail, linkedin, github
│   └── images/             Project-previews (svg illustraties)
└── README.md
```

## Secties

1. **Hero** — introductie met beschikbaarheidsbadge, titel, CTA-knoppen en een code-snippet venster.
2. **01/ Wie ben ik** — korte bio met ervaring-statistieken.
3. **02/ Mijn Skills** — vijf kaarten met de gebruikte technologieën.
4. **03/ Mijn Projecten** — drie projectkaarten met tags, beschrijving en case-study link.
5. **04/ Contact** — contactgegevens en een werkend (front-end) contactformulier met validatie-feedback.

## Gebruik

Open `index.php` via een lokale PHP-server (bijv. `php -S localhost:8000`) of upload de hele map naar een server met PHP-ondersteuning. Alle paden zijn relatief, dus de mapstructuur moet behouden blijven.

## Aanpassen

- Kleuren en typografie staan als CSS-variabelen boven in `css/style.css` (`:root`).
- Teksten en projectinhoud staan direct in `index.php`.
- Links (LinkedIn, GitHub, Resume) staan nu als placeholder `#` — vul de echte URL's in.
