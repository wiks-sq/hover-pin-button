=== Hover Pin Button - Save Images on Hover ===
Contributors: wikssq
Tags: pinterest, pin button, image hover, share images, social sharing
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A lightweight "Save" button over your images on hover or tap, for sharing to Pinterest. No jQuery, no tracking.

== Description ==

Your readers hover over a photo, a "Save" button appears, and one click opens Pinterest's save dialog with the right image, link and description.

* One small script and stylesheet. No jQuery, no third-party scripts, no cookies, no tracking.
* Picks the largest version of a responsive image; works with WebP, AVIF and lazy-loaded images.
* On phones and tablets the button is shown on the images, since there is no hover (can be turned off).
* Choose style, label, color, corner, minimum image size and which pages show it.
* Skip any image with the `nopin` class, or hide the button on a single post.
* Honors the `data-pin-description`, `data-pin-media`, `data-pin-url` and `data-pin-nopin` attributes.
* Keyboard accessible: focusing a linked image shows the button.

= Coming from "jQuery Pin It Button for Images"? =

On first activation, position, minimum image size, skipped classes and the pages to show on are copied from that plugin's settings. Deactivate it first so you do not see two buttons. This is an independent plugin, written from scratch.

= Optional Pro add-on =

A separately sold add-on lets you set a different (for example tall) image and a separate description for each picture in the media library. The free plugin is complete on its own.

This plugin is not affiliated with or endorsed by Pinterest.

== External services ==

The plugin loads nothing from external servers. Only when a visitor clicks the button does their browser open `https://www.pinterest.com/pin/create/button/`, passing the page address, the image address and the description, so the image can be saved. The service is provided by Pinterest: [terms](https://policy.pinterest.com/terms-of-service), [privacy policy](https://policy.pinterest.com/privacy-policy).

== Installation ==

1. Install and activate the plugin.
2. Open Settings > Hover Pin Button to adjust the look.

== Frequently Asked Questions ==

= The button does not appear =

Check the "Image selector" setting. The default covers standard post content; some themes use other class names. Images smaller than the minimum size are skipped.

= Can I exclude one image? =

Add the CSS class `nopin` to the image block (Advanced panel).

== Changelog ==

= 1.0.0 =
* First release.
