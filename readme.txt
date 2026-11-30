=== EasyWeek Booking ===
Contributors: easyweekbusiness
Tags: booking, appointments, online booking, booking widget, scheduling
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Online appointment booking for your WordPress site: a floating Book now button, booking buttons and a booking form inside any page.

== Description ==

EasyWeek Booking adds the EasyWeek online booking form to your WordPress site. Clients pick a service, a specialist and a free time and book without leaving your site.

* A floating "Book now" button in the corner of every page
* A booking form inside any page or post: `[easyweek]`
* A full booking page: `[easyweek type="page"]`
* Your own booking link or button: `[easyweek type="button" text="Book now"]`
* A location or a service straight away: `[easyweek url="https://booking.easyweek.io/your-company/123/456"]`

EasyWeek is online booking and business management software for service businesses: beauty salons, barbershops, nail and lash studios, massage and spa, clinics, fitness and yoga studios, schools, rentals. Online booking is part of every plan, the free one included. Learn more at https://easyweek.io/business

== Installation ==

1. Install and activate the plugin.
2. Copy your booking link from your EasyWeek account: Integrations and Apps › Booking Widget (https://my.easyweek.io/apps/widget).
3. Paste it in Settings › EasyWeek Booking and save. The floating button appears on every page.
4. To show the booking form inside a page, add a Shortcode block with `[easyweek]`.

== Frequently Asked Questions ==

= Do I need an EasyWeek account? =

Yes. Sign up for free at https://easyweek.io/business/free and set up your services and working hours.

= Can I hide the floating button? =

Yes. Untick "Floating button" in the settings and use the `[easyweek]` or `[easyweek type="button"]` shortcode where you want booking.

= Can my own button or menu item open the booking form? =

Yes. Give it the class `easyweek-booking-button`: for a block under Advanced › Additional CSS class, for a menu item under Appearance › Menus › CSS Classes.

= Can clients pay online when they book? =

Yes, when online payments are connected in your EasyWeek account.

= Where are the widget options documented? =

https://support.easyweek.io/hc/en-us/articles/19318693889076

== Screenshots ==

1. The floating "Book now" button on a page of the site.
2. The booking form opened on top of the page.
3. The booking form inside a page with the `[easyweek]` shortcode.
4. Settings › EasyWeek Booking.

== External services ==

This plugin connects your site to EasyWeek (https://easyweek.io/business), the online booking service your booking form belongs to. Without it the floating button and the booking form cannot be shown.

Once your booking link is saved, the browser of every visitor loads the script `widget.js` from the host of that link (https://booking.easyweek.io for most companies). When a visitor opens the booking form, or a page with the `[easyweek]` shortcode, the form loads in a frame from the same host. With these requests the visitor's IP address, browser details and the address of your site reach EasyWeek. What the visitor enters in the booking form (name, contact details, the chosen service and time) is sent to EasyWeek to create the booking. When the address of a page carries campaign parameters (UTM tags, gclid), the script keeps them in the local storage of the visitor's browser under the key `ew_tracking` and passes them to the booking form, so that you see where a booking came from. The plugin sends nothing from your WordPress database.

Terms and policies: https://easyweek.io/business/terms-and-policies
Privacy policy: https://easyweek.io/business/privacy

== Changelog ==

= 1.0.2 =
* The booking link of `[easyweek type="button"]` stays in the text of the page. Before, it was pinned to the bottom of the screen.
* Any element with the class `easyweek-booking-button` opens the booking form.

= 1.0.1 =
* The embedded form lines up with the text column in block themes, the full booking page takes the full width.
* The button text cannot be saved empty.

= 1.0.0 =
* First release: settings page, floating button, `[easyweek]` shortcode for an embedded form, a full page and a booking button.
