# Timber 2 and Twig

This repo installs `timber/timber` `^2.5` (lock v2.5.x) with Twig 3; full API: [Timber v2 docs](https://timber.github.io/docs/v2/). Below are only Canopy's deltas.

## Contents

- Context
- Twig layout
- Objects in Twig
- Pagination
- Escaping
- Filters and functions
- Timber 1 bans

## Context

`Timber::context()` merges:

1. Global cache (`context_global()`), then `timber/context` (`Site::addToContext`)
2. Template keys from the main query (`post`, `posts`, `term`, `author`, …)
3. Optional `$extra` for this call only

Define `timber/context` before the first `Timber::context()` in the request
(the theme constructor does this).

Shipped templates never put `posts` in `addToContext()`. Archives use the
`posts` key Timber already set. Query strings are gone: pass an ID,
`WP_Post`, `WP_Query`, a query **array**, or `false` (current query).

## Twig layout

Templates extend `layouts/base.twig` and fill `{% block content %}`.
Includes are relative to `views/`:

```twig
{% include 'partials/pagination.twig' %}
{% embed 'components/reveal.twig' %}
  {% block reveal %}{{ post.content|raw }}{% endblock %}
{% endembed %}
```

Gettext is registered on Twig. Text domain is `canopy`
(`{{ __('Read more →', 'canopy') }}`). Use only functions that return a
string — never echoing variants. WordPress functions run via
`{{ function('wp_head') }}`.

## Objects in Twig

Shipped loops use `post.link`, `post.title`, `post.excerpt` only. Beyond that:

| Need | Use |
|---|---|
| Body | `post.content` (with `\|raw`; WP already sanitized) |
| Date | `post.date\|date('F j, Y')` or `'c'` |
| Featured image | `post.thumbnail` → `.src`, `.alt`; `src\|resize(w, h)` |
| Meta | `post.meta('key')` (not `post.get_field`) |
| Terms | `post.terms('category')` → `term.link`, `term.name` |
| Author | `post.author.name` |
| Site | `site.name`, `site.url` |
| Menu item | `item.url`, `item.title`, `item.current`, `item.children` |

## Pagination

Use the collection API, as `views/partials/pagination.twig` does:

- `posts.pagination.pages` — `page.link`, `page.class`, `page.title`
- `posts.pagination.prev.link` / `posts.pagination.next.link`
- Current page has no `page.link`; CSS expects Timber's `current` class

## Escaping

Timber's Twig environment defaults `autoescape` to `false`. Canopy does not
turn it on.

- `{{ post.content|raw }}` — WP already sanitized; required to keep markup
- `{{ search_query|e }}` — user input
- Titles, links, excerpts: output as-is in shipped templates

Never `|raw` unsanitized input.

## Filters and functions

Canopy adds:

- Filter `excerpt` → `wp_trim_words($text, $length = 55)`.
  Lists use `post.excerpt` (Post property); the filter is unused in shipped
  templates.
- Function `get_theme_mod`
- Gettext returning a string: `__`, `_x`, `_n`, `esc_html__`, `esc_attr__`

Timber also exposes `get_post` / `get_posts` as Twig functions. Do not use
them inside loops. Prefetch in PHP.

Useful Timber filters: `resize`, `retina`, `wpautop`, `time_ago`, `truncate`.

## Timber 1 bans

| Do not write | Write |
|---|---|
| `new Timber\Post($id)` | `Timber::get_post($id)` |
| `new Timber\Menu('primary')` | `Timber::get_menu('primary_navigation')` |
| `Timber::get_context()` | `Timber::context()` |
| `Timber::get_posts('post_type=x')` | `Timber::get_posts(['post_type' => 'x'])` |
| `Timber::get_pagination()` | `{{ posts.pagination }}` |
| `{{ post.get_field('x') }}` | `{{ post.meta('x') }}` |
| `{{ post.preview }}` | `{{ post.excerpt }}` |
| Filter `timber_context` | `timber/context` |
| Hook `timber/twig` to add filters | `timber/twig/filters` / `functions` |
