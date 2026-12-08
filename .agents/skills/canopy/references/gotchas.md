# Gotchas

Theme beats docs; product issues live in `docs/KNOWN-ISSUES.md`.

## Docs that lie

| Snippet | What the theme actually does |
|---|---|
| "Buttons, cards, CTA blocks" as shipped components | Only structural `cnp-` blocks exist |
| Atomic Design / `@atoms` / PHP Twig Components | Flat `views/{layouts,partials,components,templates}` |
| `.cnp-archive` / `.cnp-search` | `.cnp-feed` + `.cnp-teaser` |
| Register each island in a `site.js` map | Convention: `data-island="name"` → `islands/name.js` |
| "GSAP is always global" / ship both libs | Motion only; GSAP is a project island if needed |
| `<script>` / `<style>` inside Twig like Astro | Twig declares; CSS is `@scope` in `main.css`, JS an island file |

## Hierarchy

- `front-page.php` always wins the site front. It unsets `post` when
  Reading shows latest posts, so the first loop post never dumps under
  the hero. No `home.php`: the posts page uses `index.twig`.
- `single.php` / `archive.php` catch CPTs until type-specific files exist. No
  `Template Name:` header ships — hierarchy files are never page templates.

## Data and APIs

- Twig `{{ site }}` is `Timber\Site`, not `Canopy\Site`; PHP props stay invisible.
- `Timber::get_menu()` returns `null` on empty locations: `{% if menu %}`.
- `posts` is a collection: `{% if posts %}` is always true, use `{% if posts|length %}`.
  Header walks one `item.children` level (`aria-current` on `item.current`).
- `archive_title` and `search_query` are global, even on singular views.
- Lists read the `post.excerpt` property; the `excerpt` filter is unused in templates.
- Native sitemaps are off, so `robots.txt` omits the `Sitemap:` line.

## Assets

- Frontend block CSS is `is_singular()`-only; emojis, generator, RSD,
  `global-styles` stay off everywhere.
- `filemtime()` versions sit behind a `file_exists` guard; deleting
  `main.css` / `site.js` still breaks the frontend.
- Twig cache is production-only; dev uses `auto_reload`. Hydration strips
  `data-island` — style the BEM class, never the attribute.
