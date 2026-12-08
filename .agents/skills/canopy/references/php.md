# PHP

## Template contract

Every hierarchy file is the same two calls. Only the Twig path changes.

```php
use Timber\Timber;

$context = Timber::context();
Timber::render('templates/page.twig', $context);
```

PHP files live in the theme root; Twig under `views/` — a new view is a
PHP + Twig pair, never Twig alone (`Canopy\` in `src/`, methods camelCase).
`Template Name:` makes a file a selectable page template; keep hierarchy
fallbacks header-free and use a dedicated file for custom page templates.

## Context extras

Global (every view): `Site::addToContext()`. This request only:

```php
$context = Timber::context();
$context['related'] = Timber::get_posts(['post_type' => 'post', 'posts_per_page' => 3]);
Timber::render('templates/single.twig', $context);
```

Or merge into the call (`Timber::context(['related' => $posts])`, see SKILL).
Do not add page-specific queries to `addToContext()`.

## CPT and taxonomies

Register on `init` in `Site::registerPostTypes()` / `registerTaxonomies()`,
priority 10 or lower. Then add `single-{cpt}.php` + Twig (and the archive
pair when the layout differs). Custom PHP classes for a type register via
the `timber/post/classmap` filter
([class maps](https://timber.github.io/docs/v2/guides/class-maps)).
After new rewrites: `wp rewrite flush`.

## Filters, functions, Customizer

```php
$filters['name'] = ['callable' => $callable];
$functions['name'] = ['callable' => $callable]; // e.g. `get_theme_mod`, read as `{{ get_theme_mod('key') }}`
```

## SMTP

`Site::configureSMTP()` uses `getenv()` so host-injected secrets work;
empty `SMTP_HOST` falls back to PHP `mail()`. Dev (Mailpit) vs production:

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
| `timber/context` | `addToContext` |
| `timber/twig/filters` + `/functions` | `excerpt`, `get_theme_mod`, gettext |
| `wp_sitemaps_enabled` | off (`__return_false`) |

Twig cache: `WP_DEBUG` → `auto_reload`, else `web/app/cache/twig`
(clear on deploy with `Timber\Cache\Cleaner::clear_cache_timber()`).

## Quality

Same verify as SKILL.md (`composer lint`, `composer phpstan`).
`filemtime()` versions sit behind a `file_exists` guard.
