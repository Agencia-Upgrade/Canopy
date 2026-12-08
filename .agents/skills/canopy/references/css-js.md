# CSS and JavaScript

Canopy CSS rule set (tokens live in `assets/styles/main.css`; human map:
`docs/THEME.md`). One file, no build, served as-is (`filemtime()` busts).

```css
@layer reset, tokens, base, components, utilities;
```

- Tokens: `--cnp-*` in `oklch()` + `light-dark()` (`--cnp-hue: 168deg`,
  logo `assets/images/logo.svg`); fluid `clamp(min rem, rem + cqi, max)`.
- Fence: `@scope (.cnp-block)` per component (donut where chrome meets post
  HTML); BEM `cnp-` on the markup. Order `@scope` blocks per the render-tree
  list ([THEME.md](../../../../docs/THEME.md)). Exception: `.cnp-pagination__link.current`.
- Write: nest with `&`; `:has()` over `.has-*`; logical properties
  (`padding-block`, `inline-size`); `@container` + `cqi` over breakpoints;
  `text-wrap: balance`/`pretty`. Footguns: middle `clamp()` term must
  include `rem` (never bare `cqi`); ranged queries must not overlap.
- Motion only inside `@media (prefers-reduced-motion: no-preference)`.

Flat `views/` only: no Atomic Design folders, no `@atoms`, no Symfony UX
components, no macros-for-a-design-system (`include` / `embed` / macros
in `_macros.twig` instead). New block: Twig in `components/`, BEM
`cnp-<name>`, `@scope` in `@layer components`, tokens only, no hex.

Islands: `site.js` is a host — `data-island="reveal"` loads `islands/reveal.js`
(default export, `rootMargin 100px`, eager above the fold, same-origin src,
strip-then-reveal with no-JS fallback, pinned Motion CDN inside, no inline
scripts). Motion only in the starter; GSAP timelines get one project-only
island, never both libs on one element. [MDN import](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Operators/import) ·
[IntersectionObserver](https://developer.mozilla.org/en-US/docs/Web/API/Intersection_Observer_API) · [Motion](https://motion.dev/).
