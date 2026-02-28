=== Easy Country Flags ===

Contributors: causelabs,mikegillihan
Tags: shortcode, flags, country, svg, internationalization
Requires at least: 5.9
Tested up to: 6.9
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A purpose-built and bloat free plugin to display country flags via the [ecf_flag] shortcode.

== Description ==

Easy Country Flags provides a single shortcode to display country flags (ISO 3166-1 alpha-2 codes) as SVG images. Flags are sourced from the flag-icons npm package (4x3 and 1x1) and shipped with the plugin for performance and offline use. Square icons use native 1:1 assets.

* No settings page
* No external SDKs or tracking
* Shortcode: [ecf_flag]

== Usage ==

[ecf_flag flag="US"]
[ecf_flag flag="GB" size="2em"]
[ecf_flag flag="DE" size="24" class="my-flag" title="Germany"]
[ecf_flag flag="FR" square="true"]

Attributes:
* flag (required) — Two-letter ISO country code (e.g. US, GB, DE).
* size (optional) — CSS dimension (default: 1em). Examples: 24, 24px, 2em, 1.5rem.
* class (optional) — Extra CSS class(es) for the img element.
* title (optional) — Title/tooltip and alt text.
* square (optional) — true/false. When true, the native 1x1 (square) flag asset is used.

== Frequently Asked Questions ==

= How do I add a custom flag (e.g. international or regional)? =

Use the `ecf_flag_url` filter to supply the image URL for any code. The plugin will use your URL in the same markup as built-in flags.

Example: add a custom "international" flag in your theme's functions.php or a plugin. Use the `$square` parameter to serve different assets for square vs 4x3 aspect:

 add_filter( 'ecf_flag_url', function ( $url, $code, $square ) {
 	if ( $code === 'international' ) {
 		$base = get_stylesheet_directory_uri() . '/assets/images/';
 		return $base . ( $square ? 'international-square.svg' : 'international.svg' );
 	}
 	return $url;
 }, 10, 3 );

Filter parameters: `$url` (default URL from plugin or empty for custom codes), `$code` (flag code in lowercase), `$square` (whether 1x1 was requested). Return the full image URL, or return the original `$url` to keep the default.

== Development ==

To update flags from flag-icons: run `npm install` then `npm run copy-flags` in the plugin directory.

== Changelog ==

= 1.0.0 =
* Initial release.
* Shortcode `[ecf_flag]` with attributes: flag, size, class, title, square.
* Flags from flag-icons (4x3 and 1x1 SVG); no settings page, no tracking.
