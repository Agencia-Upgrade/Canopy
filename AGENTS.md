# AGENTS.md — Canopy

WordPress 7 boilerplate: Bedrock + Timber 2 + Twig 3 + PHP 8.2. Theme:
`web/app/themes/canopy`.

Agent files: `AGENTS.md` and `.agents/skills/` are canonical; any other
agent file is a pointer. `.claude/skills/` entries are symlinks into
`.agents/skills/`.

## Skills

Theme, Timber, Twig, PHP templates, islands, and `cnp-` CSS: read
`.agents/skills/canopy/SKILL.md` first, then only the reference its load
index names for your task. Normative MUST rules live in that skill.

CSS: the `modern-css` skill is required for any CSS task. Canopy tokens,
layers, and BEM `cnp-` names live in
`.agents/skills/canopy/references/css-js.md`.

Human docs: `docs/` (`TIMBER.md`, `CSS-PATTERNS.md`, `JAVASCRIPT.md`,
`DEPLOYMENT.md`, `LITESPEED.md`). Known issues: `docs/KNOWN-ISSUES.md`.
When a doc snippet disagrees with the theme, follow the theme.

## Do not break

- `web/index.php` only loads `web/wp/wp-blog-header.php`.
- `web/wp-config.php`: `WP_CACHE` guard → autoload → `config/application.php`
  → literal `wp-settings.php`.
- Do not edit `web/wp/` or `vendor/`.
- PSR-4: `Canopy\` → `web/app/themes/canopy/src/`.
- Theme setup lives in `src/Site.php`. PHP templates only call
  `Timber::context()` and `Timber::render()`.
- `style.css` is metadata. CSS is `assets/styles/main.css`. JS is
  `assets/scripts/site.js` plus islands. No build step.

## Commands

```bash
make setup          # first time (Docker): .env, salts, WP, theme
make up / make down
make composer install
composer lint
composer lint:fix
composer phpstan
npm install         # first time: CSS lint deps
npm run lint:css
```

WP-CLI with flags: `docker compose exec php wp --allow-root …` or
`make wp <cmd> ARGS="…"`. Default admin after `make setup`: `admin` / `admin`
at `http://localhost:8080/wp/wp-admin`.

## Conventions

- PHP 8.2, PER-CS via Laravel Pint, 4 spaces. Hook names snake_case.
- Twig/JS/CSS: tabs (match existing files).
- Text domain: `canopy`.
- CSS: token-first BEM `cnp-`, one file, no build.
  `npm run lint:css` must pass.
- JS: vanilla islands, `data-island`, Motion inside the island, no GSAP,
  no jQuery, no build.
- No new code comments unless asked.

## Quality

PHPStan level 5 covers theme `src/` and the hierarchy PHP files only
(`phpstan.neon`). Deploy: see `docs/DEPLOYMENT.md`. After deploy, flush
rewrites, object cache, and `Timber\Cache\Cleaner::clear_cache_timber()`.
