# Deployment

Push to `main` deploys via `.github/workflows/deploy-production.yml`.
Dependency bumps land through `.github/workflows/auto-update.yml` (weekly,
Monday 07:00 UTC; WordPress major bumps need manual review and never
auto-deploy).

## Prerequisites

- SSH key access to the server; the repo's Actions secrets set
  (`PROD_SSH_HOST`, `PROD_SSH_USER`, `PROD_SSH_KEY`, `PROD_SSH_PORT`,
  `PROD_WP_PATH`; optional `CF_ZONE_ID`, `CF_API_TOKEN` for Cloudflare
  purge).
- Server: PHP 8.2+ (curl, xml, openssl, gd, mysql), MySQL 8.0+ or
  MariaDB 11+, Composer, WP-CLI. Redis recommended.

## Push flow

On `push` to `main`, the runner SSHs in and runs:

```bash
git fetch origin main
git reset --hard origin/main
composer install --no-dev --optimize-autoloader
wp rewrite flush --allow-root
wp cache flush --allow-root
wp eval 'Timber\Cache\Cleaner::clear_cache_timber();' --allow-root
wp eval 'Timber\Cache\Cleaner::clear_cache_twig();' --allow-root
```

Cloudflare cache is purged when its secrets are set. Manual deploy is the
same sequence run over SSH.

## `.env`

`.env` is not versioned. Create it on the server once from `.env.example`
and fill in production values (`WP_ENV=production`, `WP_HOME`,
`WP_SITEURL`, database credentials, salts from https://roots.io/salts.html,
Redis, SMTP). Deployments never overwrite it.

## Verify

- Homepage and `/wp/wp-admin` load.
- `web/app/cache/twig/` is empty or absent (recreated on
  first render — the deploy step clears it).
- `wp cache flush` + `wp rewrite flush` ran without errors.

## Rollback

```bash
git log --oneline -10
git reset --hard <commit-hash>
composer install --no-dev --optimize-autoloader
wp rewrite flush --allow-root
wp cache flush --allow-root
wp eval 'Timber\Cache\Cleaner::clear_cache_timber();' --allow-root
wp eval 'Timber\Cache\Cleaner::clear_cache_twig();' --allow-root
```

Or push a revert commit to `main` and let the workflow redeploy it.

## Domain migration

Backup first, dry-run, then replace:

```bash
wp db export /backups/db-pre-migration.sql --allow-root
wp search-replace 'http://old.example.com' 'https://example.com' --dry-run --allow-root
wp search-replace 'http://old.example.com' 'https://example.com' --allow-root
wp cache flush --allow-root
wp rewrite flush --allow-root
wp eval 'Timber\Cache\Cleaner::clear_cache_timber();' --allow-root
wp eval 'Timber\Cache\Cleaner::clear_cache_twig();' --allow-root
```

## Caching

Object/cache behavior on LiteSpeed servers: [LITESPEED.md](./LITESPEED.md).
