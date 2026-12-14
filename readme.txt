=== Aouwal 404 to 410 ===
Contributors: aouwal
Tags: 404, 410, gone, seo, rest api
Requires at least: 6.0
Tested up to: 7.2
Stable tag: 0.3.3
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Looking for a WordPress 404 to 410 plugin? It returns 410 Gone for front-end 404s and missing REST API resources, and keeps the normal 404 page.

== Description ==

Looking for a WordPress 404 to 410 plugin that turns missing pages into `410 Gone` without any setup? Aouwal 404 to 410 changes the HTTP status code of front-end WordPress 404 responses from `404 Not Found` to `410 Gone`.

The [HTTP specification](https://www.rfc-editor.org/rfc/rfc9110.html#name-410-gone) defines `410 Gone` for resources that have been permanently removed. Returning `410` instead of `404` can help search engines and crawlers understand that a URL is intentionally gone, which can improve crawl efficiency and SEO clarity.

Unlike plugins that require you to maintain a list of deleted URLs, this plugin works automatically. Front-end requests that WordPress identifies as a 404 are returned as `410`. Missing REST API resources are also returned as `410`. Unknown REST API routes remain `404`, because those are routing errors rather than permanently removed resources. There are no redirects, no URL lists, no settings screen, and no database tables.

The theme's normal 404 template is still used, so visitors see the same "page not found" page. Only the HTTP status code changes. Other pages, posts, archives, and status codes are left untouched.

Aouwal 404 to 410 is maintained by Abdul Aouwal - top SEO consultant, and is built to make permanent removals clearer for search engines and site owners.

**Features**

* Changes front-end WordPress 404 responses to `410`.
* Changes missing REST API resources from `404` to `410`.
* Keeps unknown REST API routes as `404`.
* Keeps the theme's default 404 page.
* Leaves all other pages and status codes unchanged.
* Sets the `410` status early so page-cache plugins cannot replace it with a cached 404 response.
* Defines `DONOTCACHEPAGE` for 404 requests.
* No settings, redirects, logs, or database tables.

**Caching compatibility**

The plugin has been tested with these page-cache plugins:

* WP Super Cache
* WP Fastest Cache
* Cache Enabler
* Comet Cache
* Hyper Cache

Results depend on each cache plugin's settings and server configuration. Hyper Cache caches the 404 template. The plugin sets the `410` status before Hyper Cache serves that cached page, so the response remains `410`.

== Installation ==

1. Upload the `aouwal-404-to-410` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. No configuration is needed.

== Frequently Asked Questions ==

= Does this plugin redirect missing URLs? =

No. It does not redirect visitors or change URLs. It only changes the HTTP status code of front-end WordPress 404 responses from `404` to `410`.

= Will visitors still see the 404 page? =

Yes. WordPress still uses the theme's normal 404 template. Visitors see the same "page not found" content; only the HTTP status code changes.

= Does it work with the REST API? =

Yes. Missing REST API resources return `410` instead of `404`, and the REST response body reports `410` as well. Unknown REST API routes remain `404`, because those are routing errors rather than permanently removed resources.

= Does it work with caching plugins? =

Yes. The plugin has been tested with WP Super Cache, WP Fastest Cache, Cache Enabler, Comet Cache, and Hyper Cache. It sets the `410` status early so cache plugins cannot replace it with a cached 404 response. It also defines `DONOTCACHEPAGE` for 404 requests.

= Does it have a settings screen? =

No. There are no options, settings pages, database tables, or redirects. Activate the plugin and it works.

= Will it affect other pages or status codes? =

No. The change only runs for front-end requests that WordPress identifies as a 404, or for missing REST API resources. Normal pages, posts, archives, feeds, and other HTTP status codes are left unchanged. Unknown REST API routes remain `404`.

= Can this hurt SEO? =

`410 Gone` means the URL is permanently gone. Use it when missing URLs are intentionally removed. If a URL may return later, a normal `404` or a redirect may be more appropriate.

= Does it work on WordPress 7.2? =

Yes. The plugin has been tested on WordPress 7.2 with PHP 7.4 and newer.

= How is this different from plugins that log deleted URLs? =

Plugins that log deleted URLs require you to maintain a list of obsolete URLs. This plugin is automatic: front-end WordPress 404s become `410`, and missing REST API resources also become `410`. Unknown REST API routes remain `404`. It adds no database tables or admin screens.

== Changelog ==

= 0.3.3 =
* Clarified the description for people looking for a WordPress 404 to 410 plugin.
* Added the plugin directory icon and banner.

= 0.3.2 =
* Tested up to WordPress 7.2.
* First release in the WordPress.org plugin directory.

= 0.3.1 =
* Clarified the description: front-end 404 responses and missing REST API resources return `410`, while unknown REST API routes remain `404`.

= 0.3.0 =
* Sets the `410` status earlier so page-cache plugins cannot replace it with a cached 404 response.
* Defines `DONOTCACHEPAGE` for 404 requests.
* Added cache-plugin compatibility notes.
* Tested up to WordPress 7.1.

= 0.2.0 =
* Missing REST API resources now return `410` instead of `404`.
* Unknown REST API routes remain `404`.

= 0.1.0 =
* Initial release.

== Upgrade Notice ==

= 0.3.3 =
Clarifies the description for people looking for a WordPress 404 to 410 plugin.

= 0.3.2 =
First release in the WordPress.org plugin directory. Tested up to WordPress 7.2.

= 0.3.1 =
Clarifies the plugin description and REST API behavior.

= 0.3.0 =
Improves compatibility with page-cache plugins that would otherwise serve a cached 404 response.
