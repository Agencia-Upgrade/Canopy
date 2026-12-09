# Theme: components, CSS, islands

How Canopy's Twig components, CSS, and JavaScript fit together. Agent
rules live in `.agents/skills/canopy/`; this page is the human map.
`main.css` is the source of truth for token values.

## Components

One Twig fragment per reusable block in `views/components/<name>.twig`.
Every component file starts with a WHY comment (what it renders, where it
is used) and declares its props up front:

```twig
{# WHY: card for one post inside the feed; used by feed.twig. #}
{% types { post: 'Timber\\Post', field_id: 'string' } %}

<article class="cnp-teaser">
	{# markup reads only declared props #}
</article>
```

Callers pass props explicitly and isolate context:

```twig
{{ include('components/teaser.twig', { post: post }, with_context = false) }}
```

Components read only declared props. Slots use `embed` + blocks
(`reveal.twig` is the example); shared snippets are plain `include`s of
other files under `views/components/` — no `_macros.twig` ships. There
are no Symfony UX Twig Components (they need the Symfony kernel).

Listings share `components/feed.twig` + `components/teaser.twig`; do not
copy archive/search markup per template.

## CSS structure

All styles live in one file —
`web/app/themes/canopy/assets/styles/main.css` — served as-is with no
build step. Token-first, `@layer`, `@scope` per Twig block, BEM with the
`cnp-` prefix.

```css
@layer reset, tokens, base, components, utilities;
```

1. **Reset** — normalize, no classes. `html` is a size container (`cqi`).
2. **Tokens** — `--cnp-*` in `oklch()` + `light-dark()`, fluid `clamp()`.
3. **Base** — element defaults. Headings `text-wrap: balance`; `p` `pretty`.
4. **Components** — one `@scope (.cnp-…)` per Twig block, render-tree order.
5. **Utilities** — `.sr-only`, `.cnp-skip-link`.

`@scope` is the fence (rules apply only inside that block), BEM is the
name (`Block__Element--Modifier`, prefixed `cnp-`), `@layer` decides who
wins. Page and post use donut scope so chrome does not leak into
`post.content`:

```css
@scope (.cnp-post) to (.cnp-post__content) { }
```

Brand greens come from `--cnp-hue: 168deg`. Retheme by editing `:root`;
never hard-code hex. Type and space tokens are
`clamp(min rem, rem + cqi, max rem)` — the middle term must include `rem`.
Use logical properties (`padding-block`, `inline-size`), `:has()` for DOM
relationships, `@container` + `cqi` over media queries. Motion only inside
`@media (prefers-reduced-motion: no-preference)`.

Exception: Timber/WP injects `.current` on the active pagination link —
target `.cnp-pagination__link.current`. No `.cnp-button`, `.cnp-card`, or
`.cnp-grid` ship; no Atomic Design folders.

Adding a component: Twig under `views/components/<name>.twig`, BEM
`cnp-<name>`, new `@scope (.cnp-<name>)` in `@layer components` in
render-tree order, tokens only.

Render-tree order (Twig → `@scope`; mirrors `main.css`):

1. `layouts/base.twig` → `.cnp-main`
2. `partials/header.twig` → `.cnp-header`
3. `components/brand.twig` → `.cnp-brand`
4. `components/hero.twig` → `.cnp-hero`
5. `components/breadcrumbs.twig` → `.cnp-crumbs`
6. `components/faq.twig` → `.cnp-faq`
7. `components/search-form.twig` → `.cnp-search`
8. `templates/front-page.twig` → `.cnp-container`
9. `templates/page.twig` → `.cnp-page`
10. `templates/single.twig` → `.cnp-post`
11. `components/feed.twig` / `teaser.twig` → `.cnp-feed` / `.cnp-teaser`
12. `partials/pagination.twig` → `.cnp-pagination`
13. `templates/404.twig` → `.cnp-error-404`
14. `partials/footer.twig` → `.cnp-footer`

(`components/reveal.twig` has no `@scope` of its own — its only CSS is the hidden-until-hydrated gate in `main.css`, lifted by hydration or by the `cnp-host-fallback` timer.)

## Islands

JavaScript ships as islands: small per-component ES modules that load
only when their markup is on the page, and only once it nears the
viewport. `site.js` is a native ES module; islands load through dynamic
`import()`. There is no `site.js` registry — `data-island="reveal"`
loads `assets/scripts/islands/reveal.js` by convention.

1. Markup opts in with `data-island="<name>"`. `data-island-eager`
   hydrates immediately (above the fold); otherwise hydration waits for
   the element to near the viewport (`IntersectionObserver`, 100px
   `rootMargin`). A custom same-origin `data-island-src` under `/islands/`
   is allowed; the host rejects anything else.
2. The module default-exports one function receiving the element. Never
   put `<script>` logic in Twig — the only exceptions are the one-line
   `documentElement.classList` marker and the `cnp-host-fallback` timer in
   `partials/head.twig`, which keeps `reveal` content visible if the host
   module itself fails to load; never enqueue island files separately.
3. Heavy dependencies stay inside the island that needs them, imported
   from a version-pinned CDN URL (Motion) or a pinned file under
   `assets/vendor/<lib>-<version>.js`.
4. Respect reduced motion: skip animation unless the user opts in. The
   inline script in `head.twig` keeps content visible with no JS, so the
   host strips `data-island` after hydration even on import errors.

The shipped `reveal` island imports Motion
(`https://cdn.jsdelivr.net/npm/motion@12.40.0/+esm`) only on pages that
render it. Motion is the only animation library in the starter; a brief
that needs GSAP timelines adds a project-only `islands/gsap-<name>.js`
behind the same motion gate — never both libraries on one element.

## Related

- [TIMBER.md](./TIMBER.md) — templates, context, escaping
- [OPINIONS.md](./OPINIONS.md) — why no-build CSS and vanilla islands

## Resources

- [MDN — Dynamic import()](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Operators/import)
- [MDN — IntersectionObserver](https://developer.mozilla.org/en-US/docs/Web/API/Intersection_Observer_API)
- [Motion](https://motion.dev/)
- [CSS Layers](https://developer.mozilla.org/en-US/docs/Web/CSS/@layer)
- [`@scope`](https://developer.mozilla.org/en-US/docs/Web/CSS/Reference/At-rules/@scope)
- [`oklch()`](https://developer.mozilla.org/en-US/docs/Web/CSS/color_value/oklch)
- [Logical properties](https://developer.mozilla.org/en-US/docs/Web/CSS/Guides/Logical_properties_and_values)
- [BEM](http://getbem.com/naming/)
