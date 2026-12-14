<?php
/**
 * Front-end takeover: shows the maintenance page to visitors.
 *
 * @package EasyMaintenanceMode
 */

defined( 'ABSPATH' ) || exit;

/**
 * Serves the maintenance page with a 503 status while maintenance mode is on.
 */
final class EMM_Maintenance {

	/**
	 * Page being rendered, used by title and body class filters.
	 *
	 * @var WP_Post|null
	 */
	private static $page = null;

	/**
	 * Template slug being rendered.
	 *
	 * @var string
	 */
	private static $template = 'canvas';

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'template_redirect', array( __CLASS__, 'maybe_render' ), 1 );
		add_action( 'admin_bar_menu', array( __CLASS__, 'admin_bar' ), 100 );
		add_action( 'wp_head', array( __CLASS__, 'admin_bar_css' ) );
		add_action( 'admin_head', array( __CLASS__, 'admin_bar_css' ) );
	}

	/**
	 * Whether the current visitor may see the site while maintenance is on.
	 *
	 * @return bool
	 */
	public static function user_can_bypass() {
		/**
		 * Capability that lets a logged-in user browse the site during maintenance.
		 *
		 * @param string $capability Default 'edit_posts'.
		 */
		$capability = apply_filters( 'emm_bypass_capability', 'edit_posts' );

		return is_user_logged_in() && current_user_can( $capability );
	}

	/**
	 * Decide what to render on template_redirect.
	 */
	public static function maybe_render() {
		// Previewing a maintenance page directly (always allowed for editors, or published pages).
		if ( is_singular( EMM_Post_Type::POST_TYPE ) ) {
			self::render( get_queried_object(), 200 );
		}

		if ( ! EMM_Plugin::is_enabled() || self::user_can_bypass() ) {
			return;
		}

		if ( is_robots() || is_favicon() || ( defined( 'DOING_CRON' ) && DOING_CRON ) || wp_doing_ajax() ) {
			return;
		}

		/**
		 * Return true to let the current request through while maintenance is on.
		 *
		 * @param bool $skip Default false.
		 */
		if ( apply_filters( 'emm_skip_request', false ) ) {
			return;
		}

		$page = get_post( (int) EMM_Plugin::get_settings( 'page_id' ) );

		if ( ! $page || EMM_Post_Type::POST_TYPE !== $page->post_type || 'publish' !== $page->post_status ) {
			$page = null;
		}

		self::render( $page, 503 );
	}

	/**
	 * Output a maintenance page and stop.
	 *
	 * @param WP_Post|null $page   Page to show, null for the built-in fallback.
	 * @param int          $status HTTP status code.
	 */
	public static function render( $page, $status = 503 ) {
		status_header( $status );
		nocache_headers();

		if ( 503 === $status ) {
			header( 'Retry-After: ' . (int) apply_filters( 'emm_retry_after', HOUR_IN_SECONDS ) );
		}

		self::$page     = $page instanceof WP_Post ? $page : null;
		self::$template = 'canvas';
		$content        = '';

		if ( self::$page ) {
			$template       = get_post_meta( self::$page->ID, EMM_Post_Type::META_TEMPLATE, true );
			self::$template = EMM_Post_Type::sanitize_template( $template ? $template : 'canvas' );
			$source         = get_post_meta( self::$page->ID, EMM_Post_Type::META_SOURCE, true );

			if ( 'html' === $source ) {
				$html = (string) get_post_meta( self::$page->ID, EMM_Post_Type::META_HTML, true );

				// A complete HTML document is sent as-is, with no theme or plugin output.
				if ( preg_match( '/<html[\s>]/i', $html ) ) {
					echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Stored only by users with unfiltered_html.
					exit;
				}

				$content = $html;
			} else {
				// Render blocks before wp_head() so their styles get enqueued.
				$GLOBALS['post'] = self::$page; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
				setup_postdata( self::$page );
				$content = apply_filters( 'the_content', self::$page->post_content ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
			}
		}

		if ( '' === trim( $content ) ) {
			$content = self::fallback_content();
		}

		wp_enqueue_style( 'emm-frontend' );

		add_filter( 'body_class', array( __CLASS__, 'body_class' ) );
		add_filter( 'pre_get_document_title', array( __CLASS__, 'document_title' ), 99 );
		add_filter( 'show_admin_bar', array( __CLASS__, 'show_admin_bar' ) );

		$template_file = apply_filters( 'emm_template_file', EMM_PATH . 'templates/maintenance.php', self::$template, self::$page );
		$emm_template  = self::$template;
		$emm_content   = $content;

		include $template_file;
		exit;
	}

	/**
	 * Built-in message when no maintenance page is set.
	 *
	 * @return string
	 */
	private static function fallback_content() {
		return sprintf(
			'<div class="emm-fallback"><h1>%1$s</h1><p>%2$s</p></div>',
			esc_html__( 'We’ll be back soon', 'easy-maintainance-mode' ),
			esc_html__( 'We are doing some scheduled maintenance. Thanks for your patience.', 'easy-maintainance-mode' )
		);
	}

	/**
	 * Add template classes to <body>.
	 *
	 * @param array $classes Body classes.
	 * @return array
	 */
	public static function body_class( $classes ) {
		$classes[] = 'emm-body';
		$classes[] = 'emm-template-' . sanitize_html_class( self::$template );

		return $classes;
	}

	/**
	 * Document title for the maintenance page.
	 *
	 * @return string
	 */
	public static function document_title() {
		$name = get_bloginfo( 'name' );

		if ( self::$page && '' !== self::$page->post_title ) {
			return self::$page->post_title . ' – ' . $name;
		}

		return __( 'Maintenance', 'easy-maintainance-mode' ) . ' – ' . $name;
	}

	/**
	 * Only show the admin bar to people who can bypass maintenance.
	 *
	 * @param bool $show Current value.
	 * @return bool
	 */
	public static function show_admin_bar( $show ) {
		return $show && self::user_can_bypass();
	}

	/**
	 * "Maintenance mode is on" indicator in the admin bar.
	 *
	 * @param WP_Admin_Bar $bar Admin bar.
	 */
	public static function admin_bar( $bar ) {
		if ( ! EMM_Plugin::is_enabled() || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$bar->add_node(
			array(
				'id'    => 'emm-status',
				'title' => __( 'Maintenance mode is ON', 'easy-maintainance-mode' ),
				'href'  => admin_url( 'options-general.php?page=' . EMM_Settings::PAGE ),
				'meta'  => array( 'class' => 'emm-adminbar-on' ),
			)
		);
	}

	/**
	 * Admin bar indicator color.
	 */
	public static function admin_bar_css() {
		if ( ! EMM_Plugin::is_enabled() || ! is_admin_bar_showing() || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		echo '<style id="emm-adminbar">#wpadminbar .emm-adminbar-on>.ab-item{background:#d63638!important;color:#fff!important;font-weight:600}</style>';
	}
}
