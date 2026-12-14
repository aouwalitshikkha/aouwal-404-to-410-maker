# Aouwal 404 to 410

WordPress plugin that returns HTTP `410 Gone` for front-end WordPress 404 responses and missing REST API resources, while preserving the theme's normal 404 page.

**WordPress.org status:** approved 2026-12-14 and published to the plugin directory as `aouwal-404-to-410`.

**Version:** `0.3.3`

## Features

- Changes front-end WordPress 404 responses to `410`.
- Changes missing REST API resources from `404` to `410`.
- Keeps unknown REST API routes as `404`.
- Keeps the theme's default 404 page.
- Leaves all other pages and status codes unchanged.
- Sets the `410` status early so page-cache plugins cannot replace it with a cached 404 response.
- No settings, redirects, logs, or database tables.

## Installation

1. Upload the `aouwal-404-to-410` folder to `/wp-content/plugins/`.
2. Activate the plugin from **Plugins**.
3. No configuration is needed.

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
- `trunk` — WordPress.org SVN branch. It contains only:
  - `aouwal-404-to-410.php`
  - `readme.txt`

The files in `trunk` are the only files that should go into the WordPress.org SVN repository.

## Development

See [`AGENTS.md`](AGENTS.md) for local test-site commands, Plugin Check usage, cache-plugin testing notes, and WordPress.org submission constraints.

## License

GPL-2.0-or-later
