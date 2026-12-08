# Timber in Canopy

Canopy uses Timber v2. This page covers only Canopy's deltas. For the full
API, read the [Timber v2 docs](https://timber.github.io/docs/v2/) and the
[Twig reference](https://twig.symfony.com/doc/3.x/).

## PHP templates

Hierarchy files only build context and render. No logic beyond that:

```php
use Timber\Timber;

$context = Timber::context();
$context['posts'] = Timber::get_posts([
	'posts_per_page' => 10,
	'paged' => get_query_var('paged') ?: 1,
]);
Timber::render('templates/archive.twig', $context);
```

## Context keys

`timber/context` (`Site::addToContext()`) adds these globals:

| Key | Value |
|---|---|
| `menu` | `Timber::get_menu('primary_navigation')` |
| `footer_menu` | `Timber::get_menu('footer_navigation')` |
| `body_class` | `get_body_class()` joined with spaces |
| `archive_title` | archive title, tags stripped and entities decoded (safe under `\|e`) |
| `search_query` | `get_search_query(false)` |
| `crumbs` | Breadcrumb list (`title`, `url`) |

`posts` and single `post` come from the main query in the template file —
never assign them in `addToContext()`.

## Pagination

Use the collection API and the shipped partial. Never
`Timber::get_pagination()`:

```twig
{% for post in posts %}
	{# markup #}
{% endfor %}

{% include 'partials/pagination.twig' %}
```

See `views/partials/pagination.twig` (`posts.pagination.pages`,
`posts.pagination.prev` / `.next`).

## Filters and functions Canopy registers

One filter in `Site::addFiltersToTwig()`:

```twig
{{ post.content|excerpt(30) }}
```

Functions in `Site::addFunctionsToTwig()`: `get_theme_mod` plus the gettext
family (`__`, `_x`, `_n`, `esc_html__`, `esc_attr__`) for
translatable strings.

## Escaping

Twig does not autoescape (Timber default is off). Escape everything
explicitly; raw HTML only for sanitized post content:

```twig
<a href="{{ post.link|e('esc_url') }}">{{ post.title }}</a>
{{ post.content|raw }}
```

## Timber v1 → v2 bans

- `Timber::get_context()` is gone. Use `Timber::context()`.
- `Timber::get_pagination()` is gone. Use `posts.pagination` + the partial.
- Global `TimberPost`, `TimberMenu`, `TimberImage` classes are gone. Use
  `Timber\Post`, `Timber::get_menu()`, `Timber\Image`.

## Related

- [JAVASCRIPT.md](./JAVASCRIPT.md) — islands
- [CSS-PATTERNS.md](./CSS-PATTERNS.md) — tokens, `@layer`, BEM
