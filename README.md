# EasyWeek Booking for WordPress

WordPress plugin that adds [EasyWeek](https://easyweek.io/business) online appointment booking to your site: a floating "Book now" button on every page, booking buttons and links, a booking form inside any page, and a full booking page. Clients book a service, a specialist and a free time without leaving your site.

![The EasyWeek booking form opened on top of a website page](https://userstatic.com/f/34655d89-8c98-4e88-a628-434a0ff1e104.png)

- **Download:** [latest version as a zip](https://github.com/easyweek/wordpress-booking-plugin/archive/refs/heads/main.zip), then Plugins › Add New › Upload Plugin
- **Widget reference:** [Booking widget for developers](https://support.easyweek.io/hc/en-us/articles/19318693889076)
- **Other ways to add the widget:** [easyweek/widget-example-integration](https://github.com/easyweek/widget-example-integration)

## Install

1. Download the zip above and upload it in Plugins › Add New › Upload Plugin, then activate **EasyWeek Booking**.
2. Copy your booking link from your EasyWeek account: [Integrations and Apps › Booking Widget](https://my.easyweek.io/apps/widget). It looks like `https://booking.easyweek.io/your-company`.
3. Paste it in **Settings › EasyWeek Booking** and save.

The floating "Book now" button now shows in the corner of every page. A click opens the booking form on top of the page.

## Settings

| Setting | What it does |
| --- | --- |
| Booking link | Your EasyWeek booking link, required |
| Floating button | Show the booking button in the corner of every page |
| Button text | The label of the button, and whether it shows next to the icon |
| Button position | Bottom right or bottom left |
| Button colour | A hex colour; empty keeps the EasyWeek green |

## Shortcodes

Add a Shortcode block to any page or post.

| Shortcode | Shows |
| --- | --- |
| `[easyweek]` | The booking form inside the page |
| `[easyweek type="page"]` | The booking form over the full height of the screen, for a separate booking page |
| `[easyweek type="button" text="Book now"]` | A link that opens the booking form on top of the page. With a `url` of its own the link leads to that booking page |
| `[easyweek url="https://booking.easyweek.io/your-company/123/456"]` | A location or a service straight away |
| `[easyweek width="400" height="700"]` | The embedded form in another size |

`url` works in every shortcode and takes any [booking link format](https://support.easyweek.io/hc/en-us/articles/19318693889076): a location, a service, a specialist, a gift card, a membership.

Any element of your theme with the class `easyweek-booking-button` opens the booking form too, for example a menu item: Appearance › Menus › CSS Classes.

## Requirements

WordPress 6.0 or newer, PHP 7.4 or newer, an [EasyWeek account](https://easyweek.io/business/free) (online booking is part of every plan, the free one included). Tested on WordPress 7.1.

## Privacy

The plugin stores only its settings. The booking form and `widget.js` load from EasyWeek, the host of your booking link. Terms and policies: [easyweek.io/business/terms-and-policies](https://easyweek.io/business/terms-and-policies), privacy: [easyweek.io/business/privacy](https://easyweek.io/business/privacy).

## About EasyWeek

EasyWeek is online booking and business management software for service businesses: beauty salons, barbershops, nail and lash studios, massage and spa, clinics, fitness and yoga studios, schools and rentals. More than 50,000 users run their bookings, clients, payments and reminders in it. All features: [github.com/easyweek](https://github.com/easyweek) and [easyweek.io/business/features](https://easyweek.io/business/features).

## More from EasyWeek on GitHub

- [easyweek/widget-example-integration](https://github.com/easyweek/widget-example-integration): every way to install the widget, with a live demo
- [easyweek/booking-widget-react](https://github.com/easyweek/booking-widget-react): React and Next.js
- [easyweek/easyweek-mcp](https://github.com/easyweek/easyweek-mcp): connect EasyWeek to Claude, ChatGPT and Cursor
- [easyweek/agent-skills](https://github.com/easyweek/agent-skills): skills for Claude Code, Cursor and Codex

## License

[GPL-2.0-or-later](LICENSE), like WordPress itself. EasyWeek is a registered trademark of EasyWeek GmbH.
