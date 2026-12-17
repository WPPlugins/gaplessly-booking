=== Gaplessly Booking ===
Contributors: bmelani
Tags: booking, reservations, appointments, restaurant, salon
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show your Gaplessly booking form on your WordPress site, on the page or behind a Book now button. No code to paste.

== Description ==

Gaplessly is an online booking system for restaurants, bars, salons and other appointment businesses. This plugin puts your Gaplessly booking form on your own WordPress pages so guests book without leaving your site.

* **Gaplessly Booking block**: add it to any page or post. Choose the form on the page, or a Book now button that opens the form over the page.
* **Shortcode**: `[gaplessly]` anywhere shortcodes work, including classic editor pages and widgets.
* **Settings > Gaplessly**: set your booking page name once and every block and shortcode uses it.

The form on the page grows and shrinks with each booking step, so it never shows a scrollbar of its own. Availability is checked when the guest books, exactly as on your Gaplessly booking page.

You need a Gaplessly account to use this plugin. The plugin does nothing on its own: it shows the booking form that Gaplessly serves for your business.

= Shortcode options =

* `slug`: your booking page name, if it differs from Settings > Gaplessly. Example: `[gaplessly slug="your-venue"]`
* `mode`: `inline` (default) shows the form where the shortcode is; `popup` shows a floating Book now button instead.
* `label`: the button text, for `mode="popup"`. Default: Book now.
* `color`: the button colour as a hex code, for `mode="popup"`. Example: `#0f766e`
* `position`: `right` (default) or `left`, the corner the button sits in.

Example: `[gaplessly mode="popup" label="Book a table" color="#0f766e" position="left"]`

== External services ==

This plugin connects to Gaplessly (https://gaplessly.com), the booking service it is an interface to. It is needed to show the booking form.

* **What is loaded, and when:** on every front-end page that contains the Gaplessly Booking block or the `[gaplessly]` shortcode, the visitor's browser loads the script https://gaplessly.com/embed.js, which then shows the booking form from https://gaplessly.com/book/{your-booking-page-name}/embed in a frame. With the Book now button, the form is loaded when the visitor opens it. Nothing is loaded in the WordPress admin or on pages without the block or shortcode, and the plugin itself makes no server-side requests.
* **What is sent:** loading the script and the form sends the visitor's IP address, browser details and the address of the page they are on to Gaplessly, as with any web request. If the visitor makes a booking, the details they type into the form (such as name, email address, phone number and booking details) are sent to Gaplessly and to the business they are booking with. If the business takes a deposit or a card on file, card details are entered into a form provided by Stripe inside the booking form and go to Stripe, not to Gaplessly or to your WordPress site. If the business has added its own analytics tags to its Gaplessly booking page, those run inside the form too.
* **Why:** to show available times and take the booking.

Gaplessly terms of service: https://gaplessly.com/legal/terms
Gaplessly privacy policy: https://gaplessly.com/legal/privacy

Your WordPress site stores one setting, your booking page name. It stores nothing about visitors or bookings.

== Installation ==

1. Install and activate the plugin.
2. Go to Settings > Gaplessly and enter your booking page name: the last part of your booking page address. For https://gaplessly.com/book/your-venue it is `your-venue`. You can paste the whole address.
3. Add the Gaplessly Booking block to a page, or type `[gaplessly]`. Your form shows on any website by default, so there is nothing to allow first.
4. Optional: to keep the form to your own sites, open Settings, then Connect apps, Booking form in your Gaplessly dashboard, choose Only these websites and list your WordPress site's address (for example https://www.yourbusiness.com.au).

== Frequently Asked Questions ==

= The form does not appear, or I see a link to the booking page instead =

If you have narrowed your booking form to your own sites (step 4 of Installation), the address of your WordPress site must be listed in your Gaplessly dashboard under Settings, Connect apps, Booking form, exactly as visitors see it. https://yourbusiness.com.au and https://www.yourbusiness.com.au are different addresses, so list both. When the form cannot load, visitors get a link to your booking page instead of an empty box.

= Why does the block show a placeholder in the editor? =

The editor shows a placeholder rather than the live form, so your admin pages never load the booking form. Preview or view the published page to see the form.

= Does it work with a caching or security plugin? =

The plugin prints a standard script tag through WordPress's own wp_get_script_tag() function, so plugins that add a Content Security Policy nonce to scripts can add one to it. If a plugin blocks scripts from other sites, allow https://gaplessly.com.

= Can I use more than one form on a page? =

Yes. Each block or shortcode can point at a different booking page name.

== Screenshots ==

1. The booking form on a page, added with the Gaplessly Booking block.
2. The Book now button opens the booking form over the page.
3. The block's settings in the editor: booking page name and how to show the form.
4. Settings > Gaplessly, where you set your booking page name once.

== Changelog ==

= 1.0.0 =
* First release: Gaplessly Booking block, `[gaplessly]` shortcode and Settings > Gaplessly.
