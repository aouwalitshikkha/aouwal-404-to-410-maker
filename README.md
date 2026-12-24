# Aouwal 404 to 410

<img src="https://ps.w.org/aouwal-404-to-410/assets/icon-256x256.png" alt="Aouwal 404 to 410 icon" width="96" align="right">

WordPress plugin that returns HTTP `410 Gone` for front-end WordPress 404 responses and missing REST API resources, while preserving the theme's normal 404 page.

[![WordPress.org plugin page](https://img.shields.io/badge/WordPress.org-Aouwal%20404%20to%20410-21759b?logo=wordpress&logoColor=white)](https://wordpress.org/plugins/aouwal-404-to-410/)

**WordPress.org status:** approved 2026-12-14 and published to the plugin directory as `aouwal-404-to-410`.

**Version:** `0.3.6` · **Tested up to:** WordPress `7.2` · **Requires PHP:** `7.4`

## Links

- **Project page:** https://abdulaouwal.com/project/aouwal-404-to-410/
- **WordPress.org plugin page:** https://wordpress.org/plugins/aouwal-404-to-410/
- **Download ZIP:** https://downloads.wordpress.org/plugin/aouwal-404-to-410.0.3.6.zip
- **Support forum:** https://wordpress.org/support/plugin/aouwal-404-to-410/
- **Reviews:** https://wordpress.org/support/plugin/aouwal-404-to-410/reviews/
- **SVN repository:** https://plugins.svn.wordpress.org/aouwal-404-to-410/
- **SVN trunk:** https://plugins.svn.wordpress.org/aouwal-404-to-410/trunk/
- **GitHub repository:** https://github.com/aouwalitshikkha/aouwal-404-to-410-maker

![Aouwal 404 to 410 banner](https://ps.w.org/aouwal-404-to-410/assets/banner-1544x500.png)

## Features

- Changes front-end WordPress 404 responses to `410`.
- Changes missing REST API resources from `404` to `410`.
- Keeps unknown REST API routes as `404`.
- Keeps the theme's default 404 page.
- Leaves all other pages and status codes unchanged.
- Sets the `410` status early so page-cache plugins cannot replace it with a cached 404 response.
- Defines `DONOTCACHEPAGE` for 404 requests.
- Works with the Redirection plugin: its redirects run first, and URLs it does not redirect still return `410`.
- No settings, redirects, logs, or database tables.

## Screenshot

![Checking the 410 Gone response with curl -I](https://ps.w.org/aouwal-404-to-410/assets/screenshot-1.png)

Checking the `410 Gone` response with `curl -I`. A URL matched by a `301` rule in the Redirection plugin keeps its redirect status instead of returning `410`.

## Installation

1. Upload the `aouwal-404-to-410` folder to `/wp-content/plugins/`, or install **Aouwal 404 to 410** from **Plugins → Add New** in WordPress.
2. Activate the plugin from **Plugins**.
3. No configuration is needed.

## Redirection plugin compatibility

Tested with the [Redirection plugin](https://wordpress.org/plugins/redirection/) (version 5.10.1) on WordPress 7.2. Redirection handles its rules first:

- If a URL matches a Redirection rule, the request returns that redirect (for example `301 Moved Permanently`).
- URLs that Redirection does not redirect return `410 Gone`.
- Missing REST API resources still return `410`, and unknown REST API routes remain `404`.

## How to check with curl

Replace `https://example.com` with your own site URL.

```bash
# Missing front-end URL -> HTTP/1.1 410 Gone
curl -I https://example.com/this-page-does-not-exist/

# Missing REST API resource -> HTTP/1.1 410 Gone
curl -I https://example.com/wp-json/wp/v2/posts/999999

# Unknown REST API route -> HTTP/1.1 404 Not Found
curl -I https://example.com/wp-json/does-not-exist

# URL handled by the Redirection plugin -> its redirect status, e.g. HTTP/1.1 301 Moved Permanently
curl -I https://example.com/old-page/
```

On Windows Command Prompt use `curl.exe` if `curl` is not recognized. In Windows PowerShell, `curl` is an alias for `Invoke-WebRequest`, so use `curl.exe` there as well.

## Tested cache plugins

- WP Super Cache
- WP Fastest Cache
- Cache Enabler
- Comet Cache
- Hyper Cache

## Repository branches

- `main` — GitHub development branch:
  - `aouwal-404-to-410.php`
  - `readme.txt`
  - `README.md`
  - `AGENTS.md`
  - `assets/blueprints/blueprint.json`
- `trunk` — WordPress.org SVN branch. It contains only:
  - `aouwal-404-to-410.php`
  - `readme.txt`

The files in `trunk` are the only files that should go into the WordPress.org SVN repository.

## Development

See [`AGENTS.md`](AGENTS.md) for local test-site commands, Plugin Check usage, cache-plugin testing notes, and WordPress.org submission constraints.

## License

GPL-2.0-or-later
