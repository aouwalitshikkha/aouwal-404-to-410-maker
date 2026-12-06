=== Aouwal 404 to 410 Maker ===
Contributors: aouwal
Tags: 404, 410, gone, seo, http status
Requires at least: 6.0
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 0.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Returns HTTP 410 Gone for WordPress 404 responses, including missing REST API resources.

== Description ==

Aouwal 404 to 410 Maker changes the HTTP status code of WordPress 404 responses from 404 Not Found to 410 Gone.

The normal 404 page still displays. Missing REST API resources also return 410. No redirects, logs, settings or database tables are added.

Features:

* Changes WordPress 404 responses to 410.
* Changes missing REST API resources from 404 to 410.
* Keeps the theme's default 404 page.
* Leaves all other pages and status codes unchanged.
* Unknown REST API routes remain 404.
* Works with page-cache plugins, including plugins that would otherwise serve a cached 404 page.
* No settings screen or database options.

== Installation ==

1. Upload the `aouwal-404-to-410-maker` folder to `/wp-content/plugins/`.
2. Activate the plugin through the **Plugins** screen.
3. No configuration is needed.

== Frequently Asked Questions ==

= Does this delete content or redirect URLs? =

No. It only changes the HTTP status code of 404 responses.

= Will the 404 page still appear? =

Yes. WordPress still uses the theme's normal 404 template. Only the HTTP status changes from 404 to 410.

= Are other pages affected? =

No. The change only runs when WordPress identifies the request as a 404.

= Does this affect the REST API? =

Missing REST API resources return 410 instead of 404. Unknown REST API routes remain 404.

= Can this hurt SEO? =

HTTP 410 means the URL is permanently gone. Use it when missing URLs are intentionally removed. If a URL may return later, a normal 404 or redirect may be more appropriate.

== Changelog ==

= 0.3.0 =
* Sets the 410 status earlier so page-cache plugins cannot replace it with a cached 404 response.
* Asks page-cache plugins not to cache 404 responses.

= 0.2.0 =
* Missing REST API resources now return 410 instead of 404.
* Unknown REST API routes remain 404.

= 0.1.0 =
* Initial release.
