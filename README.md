# Canopy — WordPress Boilerplate

Bedrock + Timber 2 + Twig 3 on WordPress 7. One CSS file, JS islands, no build step.

## Stack

- Bedrock — WordPress as a Composer dependency (`config/` + `web/app/`)
- Timber 2.x (`timber/timber ^2.5`) — Twig views in `web/app/themes/canopy/views/`
- Laravel Pint — PER-CS (repo choice, not WPCS)
- Stylelint on `assets/styles/main.css` (`npm run lint:css`)
- JS islands (`data-island="…"`, Motion loaded only inside the island that needs it)
- LiteSpeed Cache configuration (optional — applies only on LiteSpeed servers)

Requires PHP 8.2+, Composer 2, and Docker for local development.

## Quick start

```bash
git clone https://github.com/Agencia-Upgrade/canopy.git my-site
cd my-site
make setup
# Site: http://localhost:8080 — Admin: http://localhost:8080/wp/wp-admin (admin/admin)
```

`make setup` creates `.env`, generates salts, builds containers, installs
WordPress, and activates the theme. Without Docker, see `docs/DEPLOYMENT.md`.

Useful commands:

```bash
make up / make down          # start / stop containers
make wp plugin list          # simple WP-CLI commands
docker compose exec php wp --allow-root <cmd> --flags  # WP-CLI with flags
composer lint                # check PHP style (Pint)
composer lint:fix            # fix PHP style
composer phpstan             # static analysis
npm run lint:css             # check CSS (needs `npm install` first)
```

## Structure

```text
config/                 # WordPress config (application.php + environments)
web/
├── index.php           # entry point (loads wp-blog-header.php)
├── wp-config.php       # autoload + config + wp-settings.php
└── app/themes/canopy/  # the theme
    ├── src/            # PHP classes (PSR-4: Canopy\)
    ├── views/          # Twig (layouts/, partials/, components/, templates/)
    └── assets/         # styles/main.css, scripts/site.js + islands/
Makefile                # Docker shortcuts
composer.json           # PHP deps (no build step)
package.json            # CSS lint deps only
```

Boot: `web/index.php` → `web/wp/wp-blog-header.php` → `web/wp-config.php`
(autoload → `config/application.php` → `wp-settings.php`).

## Theme notes

PHP queries, Twig renders. Templates use `Timber::context()` +
`Timber::render()`; globals live in `Site::addToContext()`. Pagination is
`posts.pagination` + `partials/pagination.twig`. See `docs/TIMBER.md`.

CSS is token-first BEM (`cnp-*`) with `@layer`/`@scope` in one file.
See `docs/CSS-PATTERNS.md`. JS islands load on demand via dynamic
`import()` when their `data-island` markup scrolls into view.
See `docs/JAVASCRIPT.md`.

## Standards

- PHP 8.2+, PER-CS via Pint, PSR-4 namespacing
- CSS: tokens, `oklch()`, logical properties, `clamp()` type, motion opt-in
- JS: ES module islands, no jQuery, no build
- Accessibility: WCAG 2.2 AA, `prefers-reduced-motion` respected

## Deploy

Push to `main` triggers the GitHub Actions deploy. Full guide, secrets, and
rollback: `docs/DEPLOYMENT.md`. After deploy, flush rewrites and caches:

```bash
wp rewrite flush
wp cache flush
wp eval 'Timber\Cache\Cleaner::clear_cache_timber();'
```

## Resources

- [Timber v2 docs](https://timber.github.io/docs/v2/)
- [Bedrock docs](https://roots.io/bedrock/docs/)
- [AGENTS.md](./AGENTS.md) — agent project rules
- [docs/KNOWN-ISSUES.md](./docs/KNOWN-ISSUES.md) — known issues

## License

MIT
