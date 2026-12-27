# Canopy on cPanel (shared hosting)

Canopy is a Bedrock project: the web root is the project's `web/` folder,
and everything else (`.env`, `vendor/`, `config/`, `.git/`) is not site
content. cPanel fixes the domain's document root at `public_html`, which
does not match that layout. This guide is the setup that runs in
production on a cPanel account: the project lives in a folder inside
`public_html`, and four symlinks bridge the two layouts. `public_html`
itself is never repointed.

## Requirements

- SSH or terminal access in cPanel (needed for Composer, WP-CLI and
  creating symlinks; this does not work over FTP)
- PHP 8.2+ with the extensions listed in [DEPLOYMENT.md](./DEPLOYMENT.md)
- Composer and WP-CLI available in the terminal
- A MySQL/MariaDB database and user created in cPanel

## Layout

```text
~/public_html/
├── .htaccess               # real file (WordPress rules + cache plugin)
├── app -> bedrock/web/app
├── index.php -> bedrock/web/index.php
├── wp -> bedrock/web/wp
├── wp-config.php -> bedrock/web/wp-config.php
└── bedrock/                # the Canopy project (git checkout)
    ├── .env
    ├── composer.json
    ├── vendor/
    ├── config/
    └── web/
        ├── app/
        ├── index.php
        ├── wp/
        └── wp-config.php
```

One symlink points at the `app` directory itself, not at each item
inside it. The other three expose the entry point, the WordPress core
directory and Bedrock's `wp-config.php` stub (which only loads the
Composer autoloader and the config; credentials live in `.env`).

## Setup

1. Clone the project into `public_html/bedrock` and install
   dependencies:

   ```bash
   cd ~/public_html
   git clone <your-repo-url> bedrock
   cd bedrock
   composer install --no-dev --optimize-autoloader
   ```

2. Create `bedrock/.env` from `.env.example` with production values:
   `WP_ENV=production`, `WP_HOME=https://example.com`,
   `WP_SITEURL=${WP_HOME}/wp`, the database credentials from cPanel,
   and salts from https://roots.io/salts.html. See
   [DEPLOYMENT.md](./DEPLOYMENT.md); deploys never overwrite `.env`.

3. Create the symlinks in `public_html`. Remove any stock `index.php`
   or `wp-config.php` left there by a default WordPress install first:

   ```bash
   cd ~/public_html
   ln -s bedrock/web/app app
   ln -s bedrock/web/index.php index.php
   ln -s bedrock/web/wp wp
   ln -s bedrock/web/wp-config.php wp-config.php
   ```

4. Keep the standard WordPress rewrite block in `public_html/.htaccess`
   (WordPress generates it; cache plugins such as LiteSpeed Cache add
   their own blocks to the same file).

5. If WordPress is not installed yet, install it from the project
   folder:

   ```bash
   cd ~/public_html/bedrock
   wp core install --url="https://example.com" --title="Canopy" \
     --admin_user=admin --admin_email=you@example.com
   wp theme activate canopy
   ```

## Protect the project folder

The project folder sits under the document root, so deny direct web
access to it. Add this to `public_html/.htaccess`, before the WordPress
block:

```apache
# The project lives in public_html/bedrock; only the symlinks are public
RewriteRule ^bedrock(/|$) - [F,L]
```

The symlinks are filesystem-level, not URL-level (the site is served as
`/app/`, `/wp/`, `/index.php`), so this rule does not affect the site.

## Deploying

Same flow as [DEPLOYMENT.md](./DEPLOYMENT.md), run inside
`~/public_html/bedrock`:

```bash
git pull
composer install --no-dev --optimize-autoloader
wp rewrite flush
wp cache flush
wp eval 'Timber\Cache\Cleaner::clear_cache_timber();'
wp eval 'Timber\Cache\Cleaner::clear_cache_twig();'
```

The GitHub Actions workflow in `.github/workflows/deploy-production.yml`
works unchanged; point the `PROD_WP_PATH` secret at the `bedrock`
folder.

## Notes

- The host must follow symlinks owned by the account
  (`SymLinksIfOwnerMatch` is enough, since the same account owns the
  links and the target). If the symlinks do not resolve, check this
  with the host.
- On LiteSpeed servers, see [LITESPEED.md](./LITESPEED.md) for cache
  behavior.
