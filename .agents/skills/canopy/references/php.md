# PHP

## Template contract

Every hierarchy file is the same two calls. Only the Twig path changes.

```php
use Timber\Timber;

$context = Timber::context();
Timber::render('templates/page.twig', $context);
```

PHP + Twig pair in theme root / `views/` (`Canopy\` in `src/`). `Template Name:`
makes a selectable page template; keep hierarchy fallbacks header-free.

## Context extras

Global (every view): `Site::addToContext()`. This request only:

```php
$context = Timber::context();
$context['related'] = Timber::get_posts(['post_type' => 'post', 'posts_per_page' => 3]);
Timber::render('templates/single.twig', $context);
```

Or merge: `Timber::context(['related' => $posts])`. Never page queries in `addToContext()`.

## CPT and taxonomies

Register on `init` in `Site::registerPostTypes()` / `registerTaxonomies()`,
priority ≤ 10. Add `single-{cpt}.php` + Twig (and archive pair when the layout
differs). Custom classes via `timber/post/classmap`
([guide](https://timber.github.io/docs/v2/guides/class-maps)).

## Filters, functions, Customizer

```php
$filters['name'] = ['callable' => $callable];
$functions['name'] = ['callable' => $callable]; // e.g. `get_theme_mod`, read as `{{ get_theme_mod('key') }}`
```

## SMTP

SMTP uses `getenv()`; empty host falls back to PHP `mail()`. Dev vs production:

| Env | Dev | Production (code default) |
|---|---|---|
| `SMTP_HOST` | `mailpit` | required to enable |
| `SMTP_PORT` | `1025` | `587` |
| `SMTP_ENCRYPTION` | `none` | `tls` |

Auth only when both `SMTP_USER` and `SMTP_PASS` are set.

## Hooks (selection)

| Hook | Role |
|---|---|
| `after_setup_theme` | `themeSupports`, `cleanFrontend` |
| `init` | `registerPostTypes`, `registerTaxonomies` |
| `wp_enqueue_scripts` | `enqueueAssets`, `dequeueBlockStyles` |
| `wp_head` | meta description, noindex, JSON-LD schema |
| `timber/*` (`context`, `twig/filters|functions`) | `addToContext`, `excerpt`, `get_theme_mod` |
| `wp_sitemaps_enabled` | off (`__return_false`) |

Twig cache: `WP_DEBUG` → `auto_reload`, else `web/app/cache/twig`
(clear on deploy with `Timber\Cache\Cleaner::clear_cache_timber()`).

## Quality

Same verify as SKILL.md; `filemtime()` versions sit behind a `file_exists` guard.
