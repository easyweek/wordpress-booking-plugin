# AGENTS.md: EasyWeek Booking WordPress plugin

## Adding EasyWeek booking to a WordPress site

1. Ask the user for their booking link (EasyWeek account › Integrations and Apps › Booking Widget), for example `https://booking.easyweek.io/their-company`. Never invent a company name.
2. Install this plugin: upload the zip of this repository in Plugins › Add New › Upload Plugin, or with WP-CLI: `wp plugin install https://github.com/easyweek/wordpress-booking-plugin/archive/refs/heads/main.zip --activate`.
3. Save the link: Settings › EasyWeek Booking, or `wp option update easyweek_booking '{"url":"https://booking.easyweek.io/their-company","floating_button":"1","button_text":"Book now","show_text":"1","position":"right","button_background":""}' --format=json`.
4. For a booking form inside a page add the shortcode `[easyweek]`; for a separate booking page `[easyweek type="page"]`; for a link `[easyweek type="button" text="Book now"]`.
5. Do not paste the widget script into the theme as well: the plugin already loads it once per page.

Check: one floating button on the front end, a click opens the booking form, no PHP notices in the debug log.

## Working on this repository

- `easyweek-booking.php` is the whole plugin; `uninstall.php` deletes its option; `readme.txt` follows the wordpress.org format.
- Every visible string goes through `__()` / `esc_html__()` with the text domain `easyweek-booking`.
- Escape all output (`esc_url`, `esc_attr`, `esc_html`, `wp_json_encode`), sanitize all input in `easyweek_booking_sanitize()`.
- Errors of the settings form show next to the field (`aria-invalid` and a text under it), not only at the top.
- Check with `php -l easyweek-booking.php` and on a local WordPress (for example the official `wordpress` Docker image).
- Before a release run the Plugin Check plugin: `wp plugin install plugin-check --activate && wp plugin check easyweek-booking`.
- The zip for wordpress.org: `git archive --format=zip --prefix=easyweek-booking/ -o dist/easyweek-booking.zip HEAD` (`.gitattributes` keeps repository-only files out). Screenshots for the plugin page are in `.wordpress-org/`.
