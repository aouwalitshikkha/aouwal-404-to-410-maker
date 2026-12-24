# AGENTS.md

## Project

- Single-file WordPress plugin. Only these are publishable plugin files: `aouwal-404-to-410.php` and `readme.txt`.
- Plugin name: `Aouwal 404 to 410`. WordPress.org slug and text domain: `aouwal-404-to-410`. Version: `0.3.6`.
- The GitHub repo name is historical: `aouwal-404-to-410-maker`. The live WordPress.org slug is `aouwal-404-to-410`.
- No build, package manager, test framework, settings screen, database tables, redirects, or logs. Keep it that way.
- Keep the theme's normal 404 template. Only the HTTP status changes.

## Branches

- `main` is the GitHub development branch. It contains:
  - `aouwal-404-to-410.php`
  - `readme.txt`
  - `README.md`
  - `AGENTS.md`
  - `assets/blueprints/blueprint.json`
- `trunk` is the WordPress.org SVN branch. It must contain only:
  - `aouwal-404-to-410.php`
  - `readme.txt`
- Never add docs, secrets, ZIPs, test artifacts, or cache files to `trunk`.
- When plugin files change, update both branches. Commit on `main`, then on `trunk` run `git checkout main -- aouwal-404-to-410.php readme.txt` and commit/push.

## Secrets

- `secret/` contains local SVN credentials and is excluded via `.git/info/exclude`. Never read, print, commit, or push it.
- Those SVN credentials belong to `aouwal-static-site-export`, a different plugin. Do not commit this plugin to that repo.
- WordPress.org does not create new plugin repositories through SVN. New submissions use the web form.

## Local test site

- WordPress 7.2 at `C:\xampp\htdocs\a4t-wp-test`, URL `http://localhost/a4t-wp-test`.
- PHP: `C:\xampp\php\php.exe`. WP-CLI: `C:\Users\aouwa\AppData\Local\Temp\opencode\wp-cli.phar`.
- Plugin is installed and active as `aouwal-404-to-410`; Plugin Check 2.2.0 is active.
- After changing the plugin, copy or reinstall it on the test site, then run:

```powershell
& 'C:\xampp\php\php.exe' -l 'D:\aouwal-technical-audit\aouwal-404-to-410.php'
& 'C:\xampp\php\php.exe' 'C:\Users\aouwa\AppData\Local\Temp\opencode\wp-cli.phar' --path='C:\xampp\htdocs\a4t-wp-test' --url='http://localhost/a4t-wp-test' plugin check aouwal-404-to-410 --format=table
```

- Expected Plugin Check result: `Success: Checks complete. No errors found.`

## Verification matrix

- `/` -> `200`
- `/hello-world/` -> `200`
- `/sample-page/` -> `200`
- `/this-page-does-not-exist-a4t/` -> `410` with the default 404 page
- `/wp-json/wp/v2/posts/1` -> `200`
- `/wp-json/wp/v2/posts/999999` -> `410`
- `/wp-json/does-not-exist` -> `404`

- Cache compatibility was verified with WP Super Cache, WP Fastest Cache, Cache Enabler, Comet Cache, and Hyper Cache.
- Hyper Cache caches the 404 template and serves it on the `wp` action. Keep the `wp` priority `1` hook; `template_redirect` priority `20` alone is not enough.
- When switching cache plugins, clear `wp-content/cache` and `wp-content/advanced-cache.php`, and activate one cache plugin at a time.
- Redirection plugin (5.10.1) compatibility was verified on the WordPress 7.2 test site. Redirection matches URL rules on `init` (before the `wp` hook) and exits with `wp_redirect()`, so its redirects run first; "URL and WordPress page type" rules run on `template_redirect` priority 10 (before this plugin's priority 20) and `wp_redirect()` overrides the status. Result: redirected URLs return `301`, all other missing URLs still return `410`. No plugin code change is needed. In the subdirectory test site, Redirection sources must include the `/a4t-wp-test/` prefix to match, because it matches against the raw request URI. Test redirects left in the test site: `/hello-world/` and `/old-gone-post/` (URL rules) and `/page-type-test/` (404 page-type rule), all 301 to `/sample-page/`.

## Code constraints

- Keep the early `wp` priority `1` hook. It sets `410` before cache plugins can serve a cached 404.
- `DONOTCACHEPAGE` is intentional. Keep its `phpcs:ignore` comment.
- REST behavior: missing resources return `410`; unknown routes return `404`.
- Keep the `a4t_` function prefix and the `aouwal-404-to-410` text domain.
- Keep `Plugin URI` and `Author URI` different. WordPress.org rejects submissions where they are identical.

## WordPress.org

- Submitted 2026-12-06 as `aouwal-404-to-410`. The first review pended the plugin because the description contradicted the REST behavior. Version `0.3.1` was uploaded 2026-12-07 and the review email was answered.
- **Approved 2026-12-14** (review ID `APPROVED aouwal-404-to-410/aouwal/7Dec26/T2 14Dec26/4.5A2`). SVN repo: `https://plugins.svn.wordpress.org/aouwal-404-to-410`. Version `0.3.2` was committed to `trunk` (r3867594) and tagged as `tags/0.3.2` (r3867595) the same day, with `Tested up to: 7.2` after verifying the plugin on WordPress 7.2.
- The plugin is now released through SVN, not the review email thread. Do not create another submission.

## SVN releases

- Trunk working copy: `C:\Users\aouwa\AppData\Local\Temp\opencode\svn-a4t-035`. Assets working copy: `C:\Users\aouwa\AppData\Local\Temp\opencode\svn-a4t-assets`. SVN username: `aouwal`. Cached credentials already work with `--non-interactive`; never store the password in the repo.
- To ship a new version: copy `aouwal-404-to-410.php` and `readme.txt` into `trunk`, `svn add`/`svn commit`, then `svn copy trunk tags/<version>` and commit the tag. Bump `Version`, `Stable tag`, and add a changelog entry first.
- `trunk` and `tags/*` may contain only `aouwal-404-to-410.php` and `readme.txt`. Never put `assets` files there; banners, icons, and screenshots go in the separate `assets/` directory.
- Directory assets committed in r3867633: `icon-128x128.png`, `icon-256x256.png`, `icon-512x512.png`, `banner-772x250.png`, `banner-1544x500.png`. They were resized from the source images `404-icon.png` and `banner-new.png` on the Windows Desktop (banner replaced in r3867644).
- `assets/screenshot-1.png` (1200x746, r3870313) shows a Carbon image of `curl -I` output: a missing URL returning `HTTP/1.1 410 Gone` and a Redirection-handled URL returning `HTTP/1.1 301 Moved Permanently`. It is referenced by the `== Screenshots ==` section in `readme.txt`.
- If `svn commit` fails with `E720003 Unable to create pristine install stream`, recreate the missing `svn-a4t-035\.svn\tmp` directory and retry. Tagging with a remote `svn copy https://plugins.svn.wordpress.org/aouwal-404-to-410/trunk .../tags/<version> -m "Tag version <version>"` avoids the working copy temp issue.
- After committing, verify `https://downloads.wordpress.org/plugin/aouwal-404-to-410.<version>.zip` builds and contains only the two files. The public page can take several minutes to appear.
- `readme.txt` is the WordPress.org source of truth. Keep `Stable tag` equal to the plugin `Version` and keep `Tested up to: 7.2`.
- Keep the description precise: front-end 404s and missing REST API resources return `410`; unknown REST API routes remain `404`. Do not say “every 404 becomes 410.” This exact ambiguity caused the first review delay.
- When uploading an update, add a short note in “Additional Information” and reply briefly in the existing review email thread.
- Build the submission ZIP with `tar.exe`, not `Compress-Archive` (the latter creates backslash entry names):

```powershell
tar.exe -a -c -f 'C:\path\to\aouwal-404-to-410-0.3.6.zip' -C 'C:\path\to\temp' 'aouwal-404-to-410'
```

- The ZIP must contain only:

```text
aouwal-404-to-410/aouwal-404-to-410.php
aouwal-404-to-410/readme.txt
```

- Do not put `AGENTS.md`, `secret/`, `dist/`, test artifacts, or cache files in the plugin ZIP.

## Live Preview

- WordPress.org Live Preview requires `assets/blueprints/blueprint.json` in SVN assets and **Toggle Live Preview** set to public on the plugin Advanced page.
- Blueprint source is mirrored on GitHub `main` at `assets/blueprints/blueprint.json`; the SVN assets copy was committed in r3890100.
- The blueprint installs `aouwal-404-to-410`, logs in, and creates `/a4t-410-demo/` with links and expected statuses (410/410/404/200).
- The Advanced page validates the imported `assets_blueprints` post meta, not the raw SVN file. After an assets commit it can show “Missing or invalid blueprint.json file” until the WordPress.org SVN importer runs and the `ps.w.org` cache updates.
- Playground serves the site under a scoped path; build demo links with `home_url()`/`admin_url()`. Do not use root-relative links or client-side `fetch()` to test site URLs in the preview.
