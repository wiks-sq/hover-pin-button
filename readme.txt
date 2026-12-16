=== Hover Pin Button - Save Images on Hover ===
Contributors: wikssq
Tags: pinterest, pin it button, image hover, save button, pinterest button
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Pin It button for Pinterest on image hover or tap, so readers can save your images. Lightweight, no jQuery, no tracking.

== Description ==

Add a Pin It button to your images. Your reader hovers over a photo, a "Save" button appears, and one click opens Pinterest's save dialog with the right image, page link and description. On phones, where there is no hover, the button sits on the image.

Made for food, travel, craft, interior and photo blogs: anywhere visitors save pictures to their boards.

* Lightweight: one script and one stylesheet, about 3 KB together when gzipped. No jQuery, no third-party scripts, no cookies, no tracking.
* Picks the largest version of a responsive image; works with WebP, AVIF and lazy-loaded images.
* On phones and tablets the button is shown on the images, since there is no hover (can be turned off).
* Choose style, label, color, corner, minimum image size and which pages show it.
* Skip any image with the `nopin` class, or hide the button on a single post.
* Honors the `data-pin-description`, `data-pin-media`, `data-pin-url` and `data-pin-nopin` attributes.
* Keyboard accessible: focusing a linked image shows the button.

= Coming from "jQuery Pin It Button for Images"? =

On first activation, position, minimum image size, skipped classes and the pages to show on are copied from that plugin's saved settings. Deactivate it first so you do not see two buttons. This is an independent plugin, written from scratch.

= Optional Pro add-on =

A separately sold add-on lets you set a different (for example tall) image and a separate description for each picture in the media library. The free plugin is complete on its own.

This plugin is not affiliated with or endorsed by Pinterest.

== External services ==

The plugin loads nothing from external servers. Only when a visitor clicks the button does their browser open `https://www.pinterest.com/pin/create/button/`, passing the page address, the image address and the description, so the image can be saved. The service is provided by Pinterest: [terms](https://policy.pinterest.com/terms-of-service), [privacy policy](https://policy.pinterest.com/privacy-policy).

== Installation ==

1. Install and activate the plugin.
2. Open Settings > Hover Pin Button to adjust the look.

== Screenshots ==

1. The Save button appears when a visitor hovers over an image.
2. On phones and tablets the button is shown on the images.
3. Settings: style, label, color, position, image selector, minimum size and where to show the button.

== Frequently Asked Questions ==

= Does it work on mobile? =

Yes. Touch screens have no hover, so the button is shown on each matching image. If you prefer not to have it on phones, set "Touch screens" to "Hide on touch screens".

= The button does not appear =

Check the "Image selector" setting. The default covers standard post content; some themes and page builders use other class names. Images smaller than the minimum size (200 x 200 px by default) are skipped.

= Can I show it on featured images too? =

Add `img.wp-post-image` to the "Image selector" setting, separated by a comma.

= Can I exclude one image or one post? =

For one image, add the CSS class `nopin` to the image block (Advanced panel). For a whole post or page, use the Hover Pin Button checkbox in the editor.

= Can I set what gets saved? =

The description comes from the image alt text, title or post title, as chosen in settings. Developers can override it per image with `data-pin-description`, `data-pin-media` and `data-pin-url`. The optional Pro add-on adds these choices to the media library.

= Does it load anything from Pinterest? =

No. Nothing is requested from Pinterest until a visitor clicks the button.

= I used "jQuery Pin It Button for Images". How do I switch? =

Deactivate that plugin, then install and activate this one. On first activation, if Hover Pin Button has no settings yet, it copies the button position, top margin, minimum image size, skipped classes and the page types to show on. Other options, such as custom button images, are not carried over.

== Changelog ==

= 1.0.0 =
* First release.
