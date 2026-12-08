# Opinions

Recommendations, not rules. Each is the author's default; diverge with
reason.

## Timber v2 over Sage/Blade

Timber v2 keeps templating in Twig with no Node deploy step, which matters
on shared hosts where you cannot run a build. Sage/Blade is fine when a
full build pipeline is available.

## PER-CS, not WPCS

Canopy follows PER-CS (PSR-12 successor) via Pint. WordPress' WPCS targets
a different codebase style; consistency with the wider PHP ecosystem wins
here.

## No-build CSS

One `main.css`, no Tailwind required. Tokens, `@layer`, and `@scope` cover
what a utility framework would, without adding a build to deploys.

## Vanilla islands by default

Small ES modules behind `data-island`, loaded on demand. No framework is
needed for mostly-static WordPress pages.

Alpine.js is a reasonable opt-in for interactive UIs: add it without a
build via an ESM CDN import inside the island that needs it, or pin a local
copy under `assets/vendor/` (see [JAVASCRIPT.md](./JAVASCRIPT.md)).

## Motion is optional

Animation ships only inside islands that import it (the `reveal` example
uses Motion). Pages without animated islands download no animation code.
