# Timber 2 and Twig

Canopy delta-map for Timber 2.5 + Twig 3 ([full API](https://timber.github.io/docs/v2/)); theme code wins.

## Context

`Timber::context()` merges global cache, `timber/context`
(`Site::addToContext`), template keys, then `$extra`. Register the hook
before the first call; never put page queries or `posts` in
`addToContext()`. Outside the main render use
`Timber::context_global()`; view dir defaults to `views/`
([context](https://timber.github.io/docs/v2/guides/context) ·
[locations](https://timber.github.io/docs/v2/guides/template-locations)).

## Twig layout

Templates extend `layouts/base.twig`, fill `content`. Prefer `include()` with
explicit context ([upstream](https://timber.github.io/docs/v2/guides/twig)); slots via
`embed`+blocks (`reveal.twig`). Paths are relative to `views/`.

Gettext on Twig (`canopy` domain); prefer return-only fns (echoing `_e` is
yield-dependent). WP calls via `function()`; debug with `dump()` + `WP_DEBUG`
([guide](https://timber.github.io/docs/v2/guides/debugging)).

## Objects in Twig

Shipped loops use `post.link`, `post.title`, `post.excerpt` only. Beyond that:

| Need | Use |
|---|---|
| Body | `post.content` (with `\|raw`; WP already sanitized) |
| Date | `post.date\|date('F j, Y')` or `'c'` |
| Featured image | `post.thumbnail` → `.src`, `.alt`; `src\|resize(w, h)` |
| Meta | `post.meta('key')` (not `post.get_field`) |
| Terms / author | `post.terms('category')`, `post.author.name` |
| Site | `site.name`, `site.url` |
| Menu item | `item.url`, `item.title`, `item.current`, `item.children` |

## Pagination

Collection API (`partials/pagination.twig`): `.pages` (`link`/`.class`/`.title`),
`.prev`/`.next.link`. Current page has no link; CSS expects `.current`.

## Escaping

Timber's Twig defaults `autoescape` to `false`. Escape late:

| Need | Write |
|---|---|
| URL | `{{ post.link\|e('esc_url') }}` |
| Attribute | `{{ value\|e('esc_attr') }}` |
| HTML text | `{{ value\|e('esc_html') }}` |
| Inline script string | `{{ value\|e('esc_js') }}` |
| Post HTML | `{{ post.content\|raw }}` |

Never `|raw` unsanitized input ([guide](https://timber.github.io/docs/v2/guides/escaping)).

## Filters and functions

Canopy adds one filter, `excerpt` → `wp_trim_words($text, $length = 55)`.
Intentional override of Timber's built-in `excerpt` filter — do not
"fix" it back. Lists use `post.excerpt` (property); the filter is unused
in shipped templates. Canopy also adds `get_theme_mod` plus gettext
(`__`, `_x`, `_n`, `esc_html__`, `esc_attr__`); placeholders via `|format`
(`{{ __('Posted on %s')|format(date) }}`). Also useful: `resize`, `retina`,
`wpautop`, `time_ago`, `truncate`. No full-render caching
([performance](https://timber.github.io/docs/v2/guides/performance)); `render_twig_block()`
rejected for `embed`.

## Timber 1 bans

| Do not write | Write |
|---|---|
| `new Timber\Post($id)` / `Menu` / `Term` / `User` | `Timber::get_post($id)` / `get_menu()` / `get_term()` |
| Timber 1 names (`get_context`, hooks `timber_context`/`timber/twig`) | `Timber::context()`, `timber/context`, `timber/twig/filters|functions` |
| `Timber::get_posts('post_type=x')` | `Timber::get_posts(['post_type' => 'x'])` |
| `Timber::get_pagination()` / `$context['pagination']` | `posts.pagination` + partial |
| `Timber::get_menu()` with no argument | `Timber::get_menu('location_slug')` |
| `{{ post.get_field('x') }}` / `{{ post.preview }}` | `{{ post.meta('x') }}` / `{{ post.excerpt }}` |
| `{% if posts %}` / missing `{% if menu %}` guard | `{% if posts\|length %}`; empty locations return `null` |
| `\|function` filter / echoing `_e` in Twig | `function()` / `fn()`; return-only fns |
