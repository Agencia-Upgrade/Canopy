---
name: canopy
description: >
  Implement and extend the Canopy WordPress theme (Bedrock + Timber 2.x + Twig 3).
  Use when editing web/app/themes/canopy, Site.php, Twig views, PHP templates,
  islands, theme CSS, Timber context or queries, CPTs, menus, or when the user
  mentions Canopy, Timber, Twig templates, or /canopy.
license: MIT
---

# Canopy

Theme code is the source of truth; theme beats skill, docs, and examples.
Project-wide rules live in `AGENTS.md`.

## Load index

Read only the matching file (paths relative to this skill).

| Task | Read |
|---|---|
| Timber 2 / Twig API, escaping, pagination, queries, Timber 1 bans | [references/timber-twig.md](references/timber-twig.md) |
| PHP templates, CPT/tax, filters, SMTP, PHPStan | [references/php.md](references/php.md) |
| `main.css` tokens/BEM/`@scope`, islands, Motion vs GSAP | [references/css-js.md](references/css-js.md) |
| Docs vs code, hierarchy traps | [references/gotchas.md](references/gotchas.md) |

## Boot

`web/index.php` loads only `wp/wp-blog-header.php`; `web/wp-config.php` ends
in literal `wp-settings.php`. Boot: `Timber::init()` then `new Canopy\Site()`;
view dir `views/`; `Canopy\` → `src/`. Register `timber/context` before the first call.

## Hard rules

- Never `new Timber\Post/Menu/Term/User`; use `Timber::get_post()`, `get_posts()`, `get_menu()`, `get_term()`.
- PHP stays thin: `Timber::context()` → extras → `Timber::render(...)`.
- Query in PHP. Never call `get_posts` / `Timber.get_posts` inside a Twig loop.
- Pagination is `posts.pagination` + `partials/pagination.twig`; never `Timber::get_pagination()`.
- `Canopy\Site` is the hook class. Twig `{{ site }}` is a different
  `Timber\Site` from `Timber::context()`. Put globals in `addToContext()`.
- Timber's Twig `autoescape` default is off. Use `|raw` only on WordPress-sanitized
  HTML (`post.content`). Escape user input (`{{ search_query|e }}`).
- CSS in `assets/styles/main.css` only: BEM `cnp-`, `@layer` order, `@scope`
  fence, `oklch`/`light-dark`, logical props, `clamp()` middle `rem + cqi`.
- JS is islands (`islands/<name>.js` + `data-island`); `site.js` is a host,
  no `<script>` in Twig, Motion only in `islands/reveal.js`. No GSAP/jQuery/build.
- Frontend block CSS is singular-only; never rely on it on home/archives/search.

## Recipes

### Page or view

1. Add a hierarchy PHP file (or `page-{slug}.php` / dedicated `Template Name:`
   file); never overload `index.php` / `404.php` as page templates.
2. Render `views/templates/<name>.twig`: extend `layouts/base.twig`, fill `content`
   (two-call shape: [php.md](references/php.md)).
3. `cnp-<block>` BEM + `@scope` in `@layer components`, in render-tree order.
   Extra data: `$context['x'] = …`, or `Timber::context(['x' => …])`.

### CPT

1. `register_post_type()` in `Site::registerPostTypes()` on `init` (priority ≤ 10);
   taxonomy in `registerTaxonomies()` if needed.
2. `single-{cpt}.php` + Twig (and `archive-{cpt}.php` pair) when the layout differs.
3. Extra queries on `$context` in those files; custom PHP classes via
   `timber/post/classmap`.

### Twig component

1. `views/components/<name>.twig`: WHY comment (what, where used) +
   typed props `{% types { post: 'Timber\\Post' } %}` + BEM `cnp-<name>`.
   Reads only declared props.
2. Callers isolate context: `{{ include('components/<name>.twig', { post: post }, with_context = false) }}`.
3. Slots: `{% embed %}` + `{% block %}` like `reveal.twig`; shared snippets in
   `_macros.twig`. No Symfony UX (needs the Symfony kernel). Listings reuse
   `feed.twig` + `teaser.twig`; do not copy markup.

### Twig filter or function

Register in `Site::addFiltersToTwig()` / `addFunctionsToTwig()`:

```php
$filters['excerpt'] = [
    'callable' => function ($text, $length = 55) {
        return wp_trim_words($text, $length);
    },
];
$functions['get_theme_mod'] = ['callable' => 'get_theme_mod'];
```

Hooks `timber/twig/filters|functions` (never Timber 1's `timber/twig` env
hook). Prefer return-only functions; echoing fns are yield-dependent.

### Island

1. `assets/scripts/islands/<name>.js` — `export default function (el) { … }`.
2. Twig `data-island="<name>"` (eager above the fold; same-origin `data-island-src`).
   Never register in `site.js`, never JS source in Twig.
3. Heavy deps stay inside the island, version-pinned ([details](references/css-js.md)).
   Animate only on `prefers-reduced-motion: no-preference`.

### Menu

1. Location in `register_nav_menus()` inside `themeSupports()`; fetch with
   `Timber::get_menu('location_slug')` in `addToContext()` (no-arg call is gone).
2. Twig: `{% if menu %}` (empty locations return `null`), loop `menu.items`
   (`item.children` / `item.current` are not in the shipped header).

### Extra query

Extra queries belong on `$context` in the template file (merge form and
assign form: [php.md](references/php.md)). Never in `addToContext()`.

## Verify

After PHP changes: `composer lint` + `composer phpstan` (scope: `phpstan.neon`).
