# Known issues

Tracked here so they stay out of the agent skill. Rechecked against the v2
theme (`style.css` 3.0.0). Fixed items are gone.

## Fixed (do not re-open)

- `filemtime()` in `enqueueAssets()` — guarded by `file_exists()` with a
  `null` fallback.
- `html lang` — `base.twig` now uses `{{ function('language_attributes') }}`.
- Listing classes — `.cnp-archive` / `.cnp-search` are gone; use `.cnp-feed`
  / `.cnp-teaser`.
- `html { font-size: 62.5% }` is gone; type is `clamp()` on a 16px rem root.
- `CLAUDE.md` no longer describes shipped buttons/cards.
- Sitemap — the theme disables `wp_sitemaps_enabled` globally
  (`Site.php`), so core omits the `Sitemap:` line from `robots.txt`.
  Re-enable sitemaps first if a project needs that line.
- Front page — “Your latest posts” renders `index.twig` (feed + pagination);
  a static front page keeps the hero template.
- SMTP example — `.env.example` ships Mailpit dev values; production values
  (`587` / `tls`) match the code defaults. `SMTP_ENCRYPTION=none` is handled.
- Local mail — php image installs msmtp; `sendmail_path` relays to
  `mailpit:1025`.
- `docs/TIMBER.md` — pagination, `addToContext()` and
  `post.content|raw` snippets match the theme. There is no related-posts
  snippet or helper; per-file queries belong in the hierarchy template.
