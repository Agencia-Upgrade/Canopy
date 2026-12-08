# JavaScript: Islands

Canopy ships JavaScript as **islands**: small per-component ES modules that
load only when their markup is on the page, and only once it nears the
viewport. There is no build step. `site.js` is a native ES module enqueued
with `wp_enqueue_script_module()`; islands load through dynamic `import()`.

```
assets/scripts/
├── site.js              ← island host (scans data-island, lazy-imports modules)
└── islands/
    └── reveal.js        ← example island: Motion fade-up on view
```

## Contract

1. Markup opts in with `data-island="<name>"`. Add `data-island-eager` to
   hydrate immediately (above the fold); otherwise hydration waits for the
   element to near the viewport (`IntersectionObserver`, 100px `rootMargin`).
2. The module lives at `assets/scripts/islands/<name>.js` and **default-exports
   one function** receiving the element. Do not edit `site.js` to add an
   island — it resolves `./islands/<name>.js` by convention.
3. A page Twig may instead set `data-island-src` to a same-origin file under
   `assets/scripts/islands/`.
4. Never import heavy dependencies at the top of `site.js`. Import them inside
   the island that needs them.
5. Respect reduced motion: skip animation unless the user opts in.

## Example (shipped `reveal.js`)

```js
import { animate, stagger } from 'https://cdn.jsdelivr.net/npm/motion@12.40.0/+esm';

export default function reveal(el) {
	if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		return;
	}

	const items = el.hasAttribute('data-reveal-stagger')
		? [...el.children]
		: [el];

	if (!items.length) {
		return;
	}

	animate(
		items,
		{ opacity: [0, 1], transform: ['translateY(0.75rem)', 'none'] },
		{
			duration: 0.55,
			easing: 'ease-out',
			delay: items.length > 1 ? stagger(0.08) : 0,
		},
	);
}
```

A page that never renders `data-island="reveal"` never downloads Motion.

## Adding a library without package.json

Two options, both inside the island that needs the library:

1. **ESM CDN import** — pin the version in the URL, as above
   (`motion@12.40.0`). Works with no local files.
2. **Pinned local file** — drop the vendored `.js` into
   `assets/vendor/<lib>-<version>.js` and import it relatively from the
   island (`import … from '../../vendor/<lib>-<version>.js'`), or enqueue
   it with `wp_enqueue_script_module()` and a `filemtime()` version. Keep
   the version in the filename so updates are explicit.

## Caching

Only `site.js` carries a `filemtime()` version. Islands resolve to
unversioned URLs, so browsers cache them by URL — changing an island alone
does not change any URL. The deploy flow's cache purge covers this; while
developing locally, hard-refresh.

## Resources

- [MDN — Dynamic import()](https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Operators/import)
- [MDN — IntersectionObserver](https://developer.mozilla.org/en-US/docs/Web/API/Intersection_Observer_API)
- [Motion](https://motion.dev/) — used only by the `reveal` example island
