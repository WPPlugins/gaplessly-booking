<?php
/**
 * Plugin Name:       Gaplessly Booking
 * Plugin URI:        https://gaplessly.com/help/booking-form-on-your-website
 * Description:       Show your Gaplessly booking form on your WordPress site, on the page or behind a Book now button. Adds a block and a [gaplessly] shortcode.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Gaplessly
 * Author URI:        https://gaplessly.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       gaplessly-booking
 *
 * @package GaplesslyBooking
 */

// Prints exactly the tag the Gaplessly dashboard hands out
// (src/lib/booking/embed-snippets.ts in the app repo): one script tag that
// loads https://gaplessly.com/embed.js, which draws the booking form. The
// slug is the only value that goes into a URL, so it is checked against the
// same pattern embed.js and the app use before anything is printed.

defined( 'ABSPATH' ) || exit;

const GAPLESSLY_BOOKING_ORIGIN = 'https://gaplessly.com';
const GAPLESSLY_BOOKING_OPTION = 'gaplessly_booking_slug';
const GAPLESSLY_BOOKING_SLUG   = '/^[a-z0-9](?:[a-z0-9-]{0,46}[a-z0-9])?$/';

/**
 * Accepts a bare slug or a pasted booking page address
 * (https://gaplessly.com/book/your-venue). Returns '' when neither is valid.
 *
 * @param mixed $value Raw input.
 * @return string
 */
function gaplessly_booking_parse_slug( $value ) {
	$value = strtolower( trim( (string) $value ) );
	if ( preg_match( '#/book/([^/?\#]+)#', $value, $match ) ) {
		$value = $match[1];
	}
	return preg_match( GAPLESSLY_BOOKING_SLUG, $value ) ? $value : '';
}

/**
 * The script tag for one form. Shared by the block and the shortcode.
 *
 * @param array $atts slug, mode (inline|popup), label, color, position (right|left).
 * @return string
 */
function gaplessly_booking_markup( $atts ) {
	$atts = wp_parse_args(
		(array) $atts,
		array(
			'slug'     => '',
			'mode'     => 'inline',
			'label'    => '',
			'color'    => '',
			'position' => 'right',
		)
	);

	$slug = gaplessly_booking_parse_slug( '' !== $atts['slug'] ? $atts['slug'] : get_option( GAPLESSLY_BOOKING_OPTION, '' ) );
	if ( '' === $slug ) {
		// Visitors see nothing; whoever can fix it sees why.
		if ( ! current_user_can( 'edit_posts' ) ) {
			return '';
		}
		return '<p class="gaplessly-booking-notice">' . esc_html__( 'Gaplessly booking form: add your booking page name in Settings > Gaplessly, or in the block settings.', 'gaplessly-booking' ) . '</p>';
	}

	$tag = array(
		'src'            => GAPLESSLY_BOOKING_ORIGIN . '/embed.js',
		'data-gaplessly' => $slug,
		'async'          => true,
	);
	if ( 'popup' === $atts['mode'] ) {
		$color = sanitize_hex_color( $atts['color'] );
		$label = sanitize_text_field( $atts['label'] );

		$tag['data-mode']  = 'popup';
		$tag['data-label'] = '' !== $label ? $label : __( 'Book now', 'gaplessly-booking' );
		$tag['data-color'] = $color ? strtolower( $color ) : '#111111';
		if ( 'left' === $atts['position'] ) {
			$tag['data-position'] = 'left';
		}
	}

	// wp_get_script_tag() escapes every attribute and runs the
	// wp_script_attributes filter, so CSP nonce plugins can add theirs.
	return wp_get_script_tag( $tag );
}

/**
 * [gaplessly slug="your-venue" mode="popup" label="Book a table" color="#0f766e" position="left"]
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function gaplessly_booking_shortcode( $atts ) {
	return gaplessly_booking_markup(
		shortcode_atts(
			array(
				'slug'     => '',
				'mode'     => 'inline',
				'label'    => '',
				'color'    => '',
				'position' => 'right',
			),
			$atts,
			'gaplessly'
		)
	);
}

/**
 * Block render callback.
 *
 * @param array $attributes Block attributes from block.json.
 * @return string
 */
function gaplessly_booking_render_block( $attributes ) {
	return gaplessly_booking_markup( $attributes );
}

add_action(
	'init',
	function () {
		add_shortcode( 'gaplessly', 'gaplessly_booking_shortcode' );
		register_block_type( __DIR__ . '/block', array( 'render_callback' => 'gaplessly_booking_render_block' ) );
		wp_set_script_translations( 'gaplessly-booking-editor-script', 'gaplessly-booking' );
	}
);

/**
 * Keeps the old value and says why when the input is not a usable slug.
 *
 * @param mixed $value Submitted value.
 * @return string
 */
function gaplessly_booking_sanitize_slug( $value ) {
	if ( '' === trim( (string) $value ) ) {
		return '';
	}
	$slug = gaplessly_booking_parse_slug( $value );
	if ( '' === $slug ) {
		add_settings_error(
			GAPLESSLY_BOOKING_OPTION,
			'gaplessly_booking_invalid_slug',
			esc_html__( 'That is not a Gaplessly booking page name. Use lowercase letters, numbers and dashes, for example your-venue, or paste your booking page address.', 'gaplessly-booking' )
		);
		return (string) get_option( GAPLESSLY_BOOKING_OPTION, '' );
	}
	return $slug;
}

add_action(
	'admin_init',
	function () {
		register_setting(
			'gaplessly_booking',
			GAPLESSLY_BOOKING_OPTION,
			array(
				'type'              => 'string',
				'default'           => '',
				'sanitize_callback' => 'gaplessly_booking_sanitize_slug',
			)
		);
		add_settings_section( 'gaplessly_booking_main', '', '__return_false', 'gaplessly-booking' );
		add_settings_field(
			GAPLESSLY_BOOKING_OPTION,
			__( 'Booking page name', 'gaplessly-booking' ),
			'gaplessly_booking_field',
			'gaplessly-booking',
			'gaplessly_booking_main',
			array( 'label_for' => GAPLESSLY_BOOKING_OPTION )
		);
	}
);

/**
 * The slug input.
 */
function gaplessly_booking_field() {
	printf(
		'<input type="text" class="regular-text code" id="%1$s" name="%1$s" value="%2$s" placeholder="your-venue" autocomplete="off" spellcheck="false" />',
		esc_attr( GAPLESSLY_BOOKING_OPTION ),
		esc_attr( get_option( GAPLESSLY_BOOKING_OPTION, '' ) )
	);
	echo '<p class="description">' . esc_html__( 'The last part of your booking page address: for gaplessly.com/book/your-venue it is your-venue. You can paste the whole address.', 'gaplessly-booking' ) . '</p>';
}

add_action(
	'admin_menu',
	function () {
		add_options_page(
			__( 'Gaplessly Booking', 'gaplessly-booking' ),
			__( 'Gaplessly', 'gaplessly-booking' ),
			'manage_options',
			'gaplessly-booking',
			'gaplessly_booking_settings_page'
		);
	}
);

/**
 * Settings > Gaplessly.
 */
function gaplessly_booking_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'gaplessly_booking' );
			do_settings_sections( 'gaplessly-booking' );
			submit_button();
			?>
		</form>
		<h2><?php esc_html_e( 'Before it shows on your site', 'gaplessly-booking' ); ?></h2>
		<p><?php esc_html_e( 'Your booking form shows on any website by default. If you have narrowed it to your own sites in your Gaplessly dashboard (Settings, then Connect apps, Booking form), add this site\'s address there, or browsers will refuse to show the form here and visitors get a link to your booking page instead.', 'gaplessly-booking' ); ?></p>
		<p><?php esc_html_e( 'Then add the Gaplessly Booking block to any page, or use the shortcode:', 'gaplessly-booking' ); ?></p>
		<p><code>[gaplessly]</code> <code>[gaplessly mode="popup" label="Book a table" color="#0f766e"]</code></p>
	</div>
	<?php
}

add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	function ( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=gaplessly-booking' ) ) . '">' . esc_html__( 'Settings', 'gaplessly-booking' ) . '</a>' );
		return $links;
	}
);
