# Timber 2 and Twig

Canopy delta-map for `timber/timber` ^2.5 with Twig 3. Full API:
[Timber v2 docs](https://timber.github.io/docs/v2/). Theme code wins on conflict.

## Context

`Timber::context()` merges global cache, `timber/context`
(`Site::addToContext`), template keys, then `$extra`. Register the hook
before the first call; never put page queries or `posts` in
`addToContext()`. Outside the main render use
`Timber::context_global()`; view dir defaults to `views/`
([context](https://timber.github.io/docs/v2/guides/context) ·
[locations](https://timber.github.io/docs/v2/guides/template-locations)).

## Twig layout

Templates extend `layouts/base.twig` and fill `{% block content %}`.
Prefer the `include()` function (upstream
[recommendation](https://timber.github.io/docs/v2/guides/twig)) with an
explicit context; paths are relative to `views/`:

```twig
{{ include('partials/pagination.twig') }}
{% embed 'components/reveal.twig' %}
  {% block reveal %}{{ post.content|raw }}{% endblock %}
{% endembed %}
```

Gettext is registered on Twig. Text domain is `canopy`
(`{{ __('Read more →', 'canopy') }}`). Prefer return-only functions;
echoing variants (`_e`) are yield-dependent — wrap them instead.
WordPress calls run via `{{ function('wp_head') }}`. Debugging: `{{ dump(post) }}`
needs `WP_DEBUG` ([debugging](https://timber.github.io/docs/v2/guides/debugging)).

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

Collection API (`views/partials/pagination.twig`):
`posts.pagination.pages` (`page.link`, `.class`, `.title`),
`.prev.link` / `.next.link`. Current page has no `page.link`; CSS
expects Timber's `current` class.

## Escaping

Timber's Twig defaults `autoescape` to `false`. Escape late:

| Need | Write |
|---|---|
| URL | `{{ post.link\|e('esc_url') }}` |
| Attribute | `{{ value\|e('esc_attr') }}` |
| HTML text | `{{ value\|e('esc_html') }}` |
| Inline script string | `{{ value\|e('esc_js') }}` |
| Post HTML | `{{ post.content\|raw }}` |

Never `|raw` unsanitized input
([escaping guide](https://timber.github.io/docs/v2/guides/escaping)).

## Filters and functions

Canopy adds one filter, `excerpt` → `wp_trim_words($text, $length = 55)`.
Intentional override of Timber's built-in `excerpt` filter — do not
"fix" it back. Lists use `post.excerpt` (property); the filter is unused
in shipped templates. Canopy also adds `get_theme_mod` plus gettext
(`__`, `_x`, `_n`, `esc_html__`, `esc_attr__`); placeholders use `|format`:

```twig
{{ __('Posted on %s', 'canopy')|format(post.date|date('F j, Y')) }}
```

Timber's own `get_post` / `get_posts` Twig functions exist — never call
them inside loops; prefetch in PHP. Also useful: `resize`, `retina`,
`wpautop`, `time_ago`, `truncate`. Full-render caching stays off for this
dynamic starter ([performance](https://timber.github.io/docs/v2/guides/performance));
`render_twig_block()` was considered and rejected in favor of `embed`.

## Timber 1 bans

| Do not write | Write |
|---|---|
| `new Timber\Post($id)` / `Menu` / `Term` / `User` | `Timber::get_post($id)` / `get_menu()` / `get_term()` |
| `Timber::get_context()` | `Timber::context()` |
| `Timber::get_posts('post_type=x')` | `Timber::get_posts(['post_type' => 'x'])` |
| `Timber::get_pagination()` / `$context['pagination']` | `posts.pagination` + partial |
| `Timber::get_menu()` with no argument | `Timber::get_menu('location_slug')` |
| `{{ post.get_field('x') }}` / `{{ post.preview }}` | `{{ post.meta('x') }}` / `{{ post.excerpt }}` |
| `{% if posts %}` (collection object, always true) | `{% if posts\|length %}` |
| `{% if menu %}` missing (empty location is `null`) | guard with `{% if menu %}` |
| Timber 1 hook names (`timber_context`, `timber/twig`) | `timber/context`, `timber/twig/filters` / `functions` |
| `\|function` filter / echoing `_e` in Twig | `function()` / `fn()`; return-only fns |
