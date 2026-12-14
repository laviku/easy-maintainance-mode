<?php
/**
 * Core plugin bootstrap, settings access and shared helpers.
 *
 * @package EasyMaintenanceMode
 */

defined( 'ABSPATH' ) || exit;

/**
 * Main plugin class.
 */
final class EMM_Plugin {

	/**
	 * Option name that stores all plugin settings.
	 */
	const OPTION = 'emm_settings';

	/**
	 * Boot every module.
	 */
	public static function init() {
		load_plugin_textdomain( 'easy-maintainance-mode', false, dirname( plugin_basename( EMM_FILE ) ) . '/languages' );

		EMM_Post_Type::init();
		EMM_Maintenance::init();
		EMM_Blocks::init();
		EMM_Patterns::init();
		EMM_Settings::init();
	}

	/**
	 * Default settings.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'enabled'      => 0,
			'page_id'      => 0,
			'heading_font' => 'Poppins',
			'body_font'    => 'Inter',
			'primary'      => '#1e1b4b',
			'secondary'    => '#f5f3ff',
			'accent'       => '#f97316',
		);
	}

	/**
	 * Get all settings merged with defaults, or a single setting.
	 *
	 * @param string|null $key Optional setting key.
	 * @return mixed
	 */
	public static function get_settings( $key = null ) {
		$settings = wp_parse_args( (array) get_option( self::OPTION, array() ), self::defaults() );

		if ( null === $key ) {
			return $settings;
		}

		return isset( $settings[ $key ] ) ? $settings[ $key ] : null;
	}

	/**
	 * Whether maintenance mode is switched on.
	 *
	 * @return bool
	 */
	public static function is_enabled() {
		return (bool) self::get_settings( 'enabled' );
	}

	/**
	 * Google Fonts offered in the settings page.
	 *
	 * Key = family name, value = [ CSS fallback stack, weights to load ].
	 *
	 * @return array
	 */
	public static function fonts() {
		$fonts = array(
			'Inter'              => array( 'sans-serif', '400;500;600;700' ),
			'Roboto'             => array( 'sans-serif', '400;500;700' ),
			'Open Sans'          => array( 'sans-serif', '400;600;700' ),
			'Lato'               => array( 'sans-serif', '400;700' ),
			'Montserrat'         => array( 'sans-serif', '400;500;600;700' ),
			'Poppins'            => array( 'sans-serif', '400;500;600;700' ),
			'Raleway'            => array( 'sans-serif', '400;500;600;700' ),
			'Nunito'             => array( 'sans-serif', '400;600;700' ),
			'DM Sans'            => array( 'sans-serif', '400;500;700' ),
			'Work Sans'          => array( 'sans-serif', '400;500;600;700' ),
			'Rubik'              => array( 'sans-serif', '400;500;600;700' ),
			'Space Grotesk'      => array( 'sans-serif', '400;500;600;700' ),
			'Source Sans 3'      => array( 'sans-serif', '400;600;700' ),
			'Oswald'             => array( 'sans-serif', '400;500;600;700' ),
			'Playfair Display'   => array( 'serif', '400;600;700' ),
			'Merriweather'       => array( 'serif', '400;700' ),
			'Lora'               => array( 'serif', '400;500;600;700' ),
			'Libre Baskerville'  => array( 'serif', '400;700' ),
			'Cormorant Garamond' => array( 'serif', '400;500;600;700' ),
			'Fraunces'           => array( 'serif', '400;600;700' ),
			'Space Mono'         => array( 'monospace', '400;700' ),
		);

		/**
		 * Filter the list of Google Fonts available in the settings page.
		 *
		 * @param array $fonts Family => [ fallback, weights ].
		 */
		return apply_filters( 'emm_google_fonts', $fonts );
	}

	/**
	 * Build the Google Fonts stylesheet URL for the selected fonts.
	 *
	 * @return string Empty string when only system fonts are used.
	 */
	public static function google_fonts_url() {
		$fonts    = self::fonts();
		$families = array();

		foreach ( array_unique( array( self::get_settings( 'heading_font' ), self::get_settings( 'body_font' ) ) ) as $family ) {
			if ( isset( $fonts[ $family ] ) ) {
				$families[] = 'family=' . str_replace( ' ', '+', $family ) . ':wght@' . $fonts[ $family ][1];
			}
		}

		if ( empty( $families ) ) {
			return '';
		}

		return 'https://fonts.googleapis.com/css2?' . implode( '&', $families ) . '&display=swap';
	}

	/**
	 * CSS font-family value for a font setting.
	 *
	 * @param string $family Font family name.
	 * @return string
	 */
	public static function font_stack( $family ) {
		$fonts  = self::fonts();
		$system = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif';

		if ( ! isset( $fonts[ $family ] ) ) {
			return $system;
		}

		return '"' . $family . '", ' . $fonts[ $family ][0];
	}

	/**
	 * CSS custom properties built from the settings.
	 *
	 * @param string $selector Selector that receives the variables.
	 * @return string
	 */
	public static function css_variables( $selector = ':root' ) {
		$s      = self::get_settings();
		$colors = array(
			'primary'   => sanitize_hex_color( $s['primary'] ) ? $s['primary'] : '#1e1b4b',
			'secondary' => sanitize_hex_color( $s['secondary'] ) ? $s['secondary'] : '#f5f3ff',
			'accent'    => sanitize_hex_color( $s['accent'] ) ? $s['accent'] : '#f97316',
		);

		$vars = '';
		foreach ( $colors as $name => $hex ) {
			// "--emm-on-*" is a readable text color (black or white) for that background.
			$vars .= sprintf( '--emm-%1$s:%2$s;--emm-on-%1$s:%3$s;', $name, $hex, self::contrast_color( $hex ) );
		}

		$vars .= '--emm-font-heading:' . self::font_stack( $s['heading_font'] ) . ';';
		$vars .= '--emm-font-body:' . self::font_stack( $s['body_font'] ) . ';';

		return $selector . '{' . $vars . '}';
	}

	/**
	 * Black or white, whichever reads better on the given background.
	 *
	 * @param string $hex Background color (#rgb or #rrggbb).
	 * @return string
	 */
	public static function contrast_color( $hex ) {
		$hex = ltrim( $hex, '#' );

		if ( 3 === strlen( $hex ) ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}

		$channels = array_map(
			static function ( $c ) {
				$c = hexdec( $c ) / 255;
				return $c <= 0.03928 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 );
			},
			str_split( $hex, 2 )
		);

		$luminance = 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];

		// Compare contrast against white (1.0) and near-black (#111 ≈ 0.0056).
		return ( 1.05 / ( $luminance + 0.05 ) ) >= ( ( $luminance + 0.05 ) / 0.0556 ) ? '#ffffff' : '#111111';
	}

	/**
	 * Activation: register the post type, flush rewrites and create a starter page.
	 */
	public static function activate() {
		EMM_Post_Type::register();
		flush_rewrite_rules();

		if ( ! get_option( self::OPTION ) ) {
			add_option( self::OPTION, self::defaults() );
		}

		$existing = get_posts(
			array(
				'post_type'      => EMM_Post_Type::POST_TYPE,
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);

		if ( empty( $existing ) ) {
			$pattern = include EMM_PATH . 'patterns/page-coming-soon.php';
			// wp_insert_post() unslashes its input; slash first so the "<" escapes
			// in serialized block attributes survive.
			$page_id = wp_insert_post(
				wp_slash(
					array(
						'post_type'    => EMM_Post_Type::POST_TYPE,
						'post_status'  => 'publish',
						'post_title'   => __( 'Coming Soon', 'easy-maintainance-mode' ),
						'post_content' => $pattern['content'],
					)
				)
			);

			if ( $page_id && ! is_wp_error( $page_id ) ) {
				$settings            = self::get_settings();
				$settings['page_id'] = $page_id;
				update_option( self::OPTION, $settings );
			}
		}
	}

	/**
	 * Deactivation: flush rewrites.
	 */
	public static function deactivate() {
		flush_rewrite_rules();
	}
}
