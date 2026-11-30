<?php
/**
 * Plugin Name:       EasyWeek Booking
 * Plugin URI:        https://github.com/easyweek/wordpress-booking-plugin
 * Description:       Online booking for your WordPress site with EasyWeek: a floating Book now button, your own booking buttons and a booking form inside any page.
 * Version:           1.0.2
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            EasyWeek
 * Author URI:        https://easyweek.io/business
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       easyweek-booking
 *
 * @package EasyWeek_Booking
 */

defined( 'ABSPATH' ) || exit;

const EASYWEEK_BOOKING_OPTION = 'easyweek_booking';
const EASYWEEK_BOOKING_SCRIPT = 'easyweek-booking-loader';
// Our own class: the widget styles its internal trigger class as the floating button.
const EASYWEEK_BOOKING_TRIGGER = 'easyweek-booking-button';

/**
 * Saved settings merged over the documented defaults of the plugin.
 *
 * @return array{url: string, floating_button: string, button_text: string, show_text: string, position: string, button_background: string}
 */
function easyweek_booking_settings() {
	$saved = get_option( EASYWEEK_BOOKING_OPTION, array() );

	return wp_parse_args(
		is_array( $saved ) ? $saved : array(),
		array(
			'url'               => '',
			'floating_button'   => '1',
			'button_text'       => __( 'Book now', 'easyweek-booking' ),
			'show_text'         => '1',
			'position'          => 'right',
			'button_background' => '',
		)
	);
}

/**
 * The loader lives on the same host as the booking link.
 *
 * @param string $booking_url Booking link, for example https://booking.easyweek.io/your-company.
 * @return string
 */
function easyweek_booking_loader_url( $booking_url ) {
	$parts = wp_parse_url( $booking_url );

	return $parts['scheme'] . '://' . $parts['host'] . '/widget.js';
}

/**
 * Checks that a value is an https booking link.
 *
 * @param string $url Value to check.
 * @return bool
 */
function easyweek_booking_is_valid_url( $url ) {
	$parts = wp_parse_url( $url );

	return is_array( $parts ) && isset( $parts['scheme'], $parts['host'] ) && 'https' === $parts['scheme'];
}

/**
 * Loads the widget on every page once the booking link is set.
 */
function easyweek_booking_enqueue() {
	$settings = easyweek_booking_settings();

	// Not configured yet: the settings page asks for the booking link and validates it on save.
	if ( ! easyweek_booking_is_valid_url( $settings['url'] ) ) {
		return;
	}

	$options = array(
		'url'     => $settings['url'],
		'trigger' => '.' . EASYWEEK_BOOKING_TRIGGER,
	);

	if ( '1' === $settings['floating_button'] ) {
		$options['button'] = array(
			'text'     => $settings['button_text'],
			'showText' => '1' === $settings['show_text'],
			'position' => $settings['position'],
		);

		if ( '' !== $settings['button_background'] ) {
			$options['button']['background'] = $settings['button_background'];
		}
	}

	wp_enqueue_script( EASYWEEK_BOOKING_SCRIPT, easyweek_booking_loader_url( $settings['url'] ), array(), null, true ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- the loader is versioned by EasyWeek.
	wp_add_inline_script( EASYWEEK_BOOKING_SCRIPT, 'window.easyweekBooking = new EasyWeekWidget(' . wp_json_encode( $options ) . ');' );
}
add_action( 'wp_enqueue_scripts', 'easyweek_booking_enqueue' );

/**
 * Shortcode [easyweek]: the booking form inside a page, a full booking page or a booking button.
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function easyweek_booking_shortcode( $atts ) {
	$settings = easyweek_booking_settings();
	$atts     = shortcode_atts(
		array(
			'type'   => 'embed',
			'url'    => $settings['url'],
			'width'  => '550',
			'height' => '600',
			'text'   => __( 'Book now', 'easyweek-booking' ),
			'title'  => __( 'Online booking', 'easyweek-booking' ),
		),
		$atts,
		'easyweek'
	);

	if ( ! easyweek_booking_is_valid_url( $atts['url'] ) ) {
		// Visitors see nothing; the site owner sees what to fix.
		if ( current_user_can( 'manage_options' ) ) {
			return '<p class="easyweek-booking-notice">' . esc_html__( 'EasyWeek Booking: set your booking link in Settings › EasyWeek Booking or in the url attribute of the shortcode.', 'easyweek-booking' ) . '</p>';
		}
		return '';
	}

	wp_enqueue_script( EASYWEEK_BOOKING_SCRIPT, easyweek_booking_loader_url( $atts['url'] ), array(), null, true ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- the loader is versioned by EasyWeek.

	if ( 'button' === $atts['type'] ) {
		// The widget opens the saved link only, so a link of its own stays a plain link.
		return sprintf(
			'<a href="%1$s" class="%3$s">%2$s</a>',
			esc_url( $atts['url'] ),
			esc_html( $atts['text'] ),
			$atts['url'] === $settings['url'] ? EASYWEEK_BOOKING_TRIGGER : 'easyweek-booking-link'
		);
	}

	// A block wrapper: themes line up block children with the content column, a bare iframe is inline.
	if ( 'page' === $atts['type'] ) {
		return sprintf(
			'<div class="easyweek-booking-page alignfull"><iframe src="%1$s" title="%2$s" style="border: 0; display: block; width: 100%%; height: 100vh; height: -webkit-fill-available; height: 100dvh;" frameborder="0" referrerpolicy="origin"></iframe></div>',
			esc_url( $atts['url'] ),
			esc_attr( $atts['title'] )
		);
	}

	return sprintf(
		'<div class="easyweek-booking-embed"><iframe src="%1$s" title="%2$s" style="border: 0; max-width: 100%%;" frameborder="0" referrerpolicy="origin" width="%3$d" height="%4$d"></iframe></div>',
		esc_url( $atts['url'] ),
		esc_attr( $atts['title'] ),
		absint( $atts['width'] ),
		absint( $atts['height'] )
	);
}
add_shortcode( 'easyweek', 'easyweek_booking_shortcode' );

/**
 * Cleans the settings form before it is saved.
 *
 * @param mixed $input Submitted values.
 * @return array
 */
function easyweek_booking_sanitize( $input ) {
	$previous = easyweek_booking_settings();
	$input    = is_array( $input ) ? $input : array();
	$url      = isset( $input['url'] ) ? trim( esc_url_raw( wp_unslash( $input['url'] ) ) ) : '';

	if ( '' !== $url && ! easyweek_booking_is_valid_url( $url ) ) {
		add_settings_error(
			EASYWEEK_BOOKING_OPTION,
			'easyweek_booking_url',
			__( 'The booking link must start with https://, for example https://booking.easyweek.io/your-company.', 'easyweek-booking' )
		);
		$url = $previous['url'];
	}

	$color = isset( $input['button_background'] ) ? sanitize_hex_color( wp_unslash( $input['button_background'] ) ) : '';
	$text  = isset( $input['button_text'] ) ? sanitize_text_field( wp_unslash( $input['button_text'] ) ) : '';

	// Screen readers read the text even when it is hidden, so it cannot be empty.
	if ( '' === $text ) {
		add_settings_error(
			EASYWEEK_BOOKING_OPTION,
			'easyweek_booking_text',
			__( 'Enter the button text, for example Book now.', 'easyweek-booking' )
		);
		$text = $previous['button_text'];
	}

	return array(
		'url'               => $url,
		'floating_button'   => empty( $input['floating_button'] ) ? '0' : '1',
		'button_text'       => $text,
		'show_text'         => empty( $input['show_text'] ) ? '0' : '1',
		'position'          => ( isset( $input['position'] ) && 'left' === $input['position'] ) ? 'left' : 'right',
		'button_background' => null === $color ? '' : $color,
	);
}

/**
 * Settings › EasyWeek Booking.
 */
function easyweek_booking_admin_init() {
	register_setting(
		'easyweek_booking',
		EASYWEEK_BOOKING_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'easyweek_booking_sanitize',
		)
	);
}
add_action( 'admin_init', 'easyweek_booking_admin_init' );

/**
 * Adds the settings page to the menu.
 */
function easyweek_booking_admin_menu() {
	add_options_page(
		__( 'EasyWeek Booking', 'easyweek-booking' ),
		__( 'EasyWeek Booking', 'easyweek-booking' ),
		'manage_options',
		'easyweek-booking',
		'easyweek_booking_render_settings'
	);
}
add_action( 'admin_menu', 'easyweek_booking_admin_menu' );

/**
 * Link to the settings from the plugins list.
 *
 * @param array $links Action links.
 * @return array
 */
function easyweek_booking_action_links( $links ) {
	array_unshift(
		$links,
		sprintf(
			'<a href="%1$s">%2$s</a>',
			esc_url( admin_url( 'options-general.php?page=easyweek-booking' ) ),
			esc_html__( 'Settings', 'easyweek-booking' )
		)
	);

	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'easyweek_booking_action_links' );

/**
 * Renders the settings page.
 */
function easyweek_booking_render_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$settings   = easyweek_booking_settings();
	$name       = EASYWEEK_BOOKING_OPTION;
	$url_error  = '';
	$text_error = '';

	foreach ( get_settings_errors( EASYWEEK_BOOKING_OPTION ) as $error ) {
		if ( 'easyweek_booking_url' === $error['code'] ) {
			$url_error = $error['message'];
		}
		if ( 'easyweek_booking_text' === $error['code'] ) {
			$text_error = $error['message'];
		}
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'EasyWeek Booking', 'easyweek-booking' ); ?></h1>
		<p>
			<?php esc_html_e( 'Copy your booking link from your EasyWeek account: Integrations and Apps › Booking Widget.', 'easyweek-booking' ); ?>
			<a href="https://my.easyweek.io/apps/widget" target="_blank" rel="noopener"><?php esc_html_e( 'Open my EasyWeek account', 'easyweek-booking' ); ?></a>
		</p>
		<form action="options.php" method="post">
			<?php settings_fields( 'easyweek_booking' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="easyweek-booking-url"><?php esc_html_e( 'Booking link', 'easyweek-booking' ); ?></label></th>
					<td>
						<?php if ( '' !== $url_error ) : ?>
							<input type="url" class="regular-text" id="easyweek-booking-url" name="<?php echo esc_attr( $name ); ?>[url]" value="<?php echo esc_attr( $settings['url'] ); ?>" placeholder="https://booking.easyweek.io/your-company" aria-invalid="true" aria-describedby="easyweek-booking-url-error" style="border-color: #d63638;">
							<p id="easyweek-booking-url-error" class="description" style="color: #d63638;"><?php echo esc_html( $url_error ); ?></p>
						<?php else : ?>
							<input type="url" class="regular-text" id="easyweek-booking-url" name="<?php echo esc_attr( $name ); ?>[url]" value="<?php echo esc_attr( $settings['url'] ); ?>" placeholder="https://booking.easyweek.io/your-company">
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Floating button', 'easyweek-booking' ); ?></th>
					<td>
						<label><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[floating_button]" value="1" <?php checked( '1', $settings['floating_button'] ); ?>> <?php esc_html_e( 'Show the booking button in the corner of every page', 'easyweek-booking' ); ?></label>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="easyweek-booking-text"><?php esc_html_e( 'Button text', 'easyweek-booking' ); ?></label></th>
					<td>
						<?php if ( '' !== $text_error ) : ?>
							<input type="text" class="regular-text" id="easyweek-booking-text" name="<?php echo esc_attr( $name ); ?>[button_text]" value="<?php echo esc_attr( $settings['button_text'] ); ?>" aria-invalid="true" aria-describedby="easyweek-booking-text-error" style="border-color: #d63638;">
							<p id="easyweek-booking-text-error" class="description" style="color: #d63638;"><?php echo esc_html( $text_error ); ?></p>
						<?php else : ?>
							<input type="text" class="regular-text" id="easyweek-booking-text" name="<?php echo esc_attr( $name ); ?>[button_text]" value="<?php echo esc_attr( $settings['button_text'] ); ?>">
						<?php endif; ?>
						<p><label><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[show_text]" value="1" <?php checked( '1', $settings['show_text'] ); ?>> <?php esc_html_e( 'Show the text next to the icon', 'easyweek-booking' ); ?></label></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="easyweek-booking-position"><?php esc_html_e( 'Button position', 'easyweek-booking' ); ?></label></th>
					<td>
						<select id="easyweek-booking-position" name="<?php echo esc_attr( $name ); ?>[position]">
							<option value="right" <?php selected( 'right', $settings['position'] ); ?>><?php esc_html_e( 'Bottom right', 'easyweek-booking' ); ?></option>
							<option value="left" <?php selected( 'left', $settings['position'] ); ?>><?php esc_html_e( 'Bottom left', 'easyweek-booking' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="easyweek-booking-color"><?php esc_html_e( 'Button colour', 'easyweek-booking' ); ?></label></th>
					<td>
						<input type="text" id="easyweek-booking-color" name="<?php echo esc_attr( $name ); ?>[button_background]" value="<?php echo esc_attr( $settings['button_background'] ); ?>" placeholder="#58B44B">
						<p class="description"><?php esc_html_e( 'A hex colour such as #58B44B. Leave it empty for the EasyWeek green.', 'easyweek-booking' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<h2><?php esc_html_e( 'Booking form inside a page', 'easyweek-booking' ); ?></h2>
		<p><?php esc_html_e( 'Add a Shortcode block to any page or post:', 'easyweek-booking' ); ?></p>
		<p><code>[easyweek]</code> <?php esc_html_e( 'the booking form inside the page', 'easyweek-booking' ); ?></p>
		<p><code>[easyweek type="page"]</code> <?php esc_html_e( 'the booking form over the full height of the screen', 'easyweek-booking' ); ?></p>
		<p><code>[easyweek type="button" text="Book now"]</code> <?php esc_html_e( 'a link that opens the booking form', 'easyweek-booking' ); ?></p>
		<p><code>[easyweek url="https://booking.easyweek.io/your-company/123/456"]</code> <?php esc_html_e( 'a location or a service straight away', 'easyweek-booking' ); ?></p>
	</div>
	<?php
}
