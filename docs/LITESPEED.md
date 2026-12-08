# LiteSpeed Cache (optional)

LiteSpeed Cache is off by default. Canopy runs on any server
(nginx, Apache, LiteSpeed) without it.

## When to enable

Enable it only when the host runs LiteSpeed or OpenLiteSpeed.
On nginx/Apache the plugin does nothing useful: keep the blocks
commented out and let the web server and the CDN handle caching.

Local dev runs Docker/nginx, never LiteSpeed, so page cache is
a production-only concern. Do not enable it locally.

## Install

```bash
composer require wp-plugin/litespeed-cache
```

## Which blocks to uncomment

1. `config/environments/production.php` — the commented
   `SERVER_SOFTWARE` block (`LITESPEED_CONF` plus every
   `LITESPEED_CONF__*` key).
2. `config/environments/staging.php` — same block, only if the
   staging host also runs LiteSpeed.
3. Leave `web/wp-config.php` alone: the `WP_CACHE` guard is
   already active and the drop-in needs it.

The `SERVER_SOFTWARE` check keeps the constants server-agnostic:
on non-LiteSpeed servers they stay undefined even when
uncommented.

## Purge notes

- Content, plugin, and core updates auto-purge
  (`LITESPEED_CONF__PURGE__UPGRADE`).
- Deploys change the homepage: front-page TTL is 7 days, so
  purge it after each deploy (plugin UI or `wp litespeed-purge`).
- Logged-in pages cache separately with a 30-minute TTL.
- Browser cache TTL is 1 year for fonts and static assets.
  Enqueued files carry `filemtime()` versions; the deploy purge covers the rest.
