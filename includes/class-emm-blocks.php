<?php
/**
 * Block category, block registration and shared block assets.
 *
 * @package EasyMaintenanceMode
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the plugin's blocks and their assets.
 */
final class EMM_Blocks {

	const CATEGORY = 'easy-maintenance-mode';

	/**
	 * Block folder names under /blocks.
	 *
	 * @var string[]
	 */
	const BLOCKS = array( 'hero', 'hero-media', 'content', 'subscribe', 'footer' );

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_filter( 'block_categories_all', array( __CLASS__, 'category' ), 10, 2 );
		add_action( 'enqueue_block_assets', array( __CLASS__, 'editor_typography' ) );
		add_action( 'enqueue_block_editor_assets', array( __CLASS__, 'editor_data_script' ) );
	}

	/**
	 * Register assets and blocks.
	 */
	public static function register() {
		$fonts_url = EMM_Plugin::google_fonts_url();
		$deps      = array();

		if ( $fonts_url ) {
			wp_register_style( 'emm-google-fonts', $fonts_url, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts URL is versioned by its query.
			$deps[] = 'emm-google-fonts';
		}

		wp_register_style( 'emm-blocks', EMM_URL . 'assets/css/blocks.css', $deps, EMM_VERSION );
		wp_add_inline_style( 'emm-blocks', EMM_Plugin::css_variables() );

		wp_register_style( 'emm-frontend', EMM_URL . 'assets/css/frontend.css', array( 'emm-blocks' ), EMM_VERSION );
		wp_register_style( 'emm-blocks-editor', EMM_URL . 'assets/css/editor.css', array(), EMM_VERSION );

		wp_register_script(
			'emm-blocks-editor',
			EMM_URL . 'assets/js/blocks.js',
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
			EMM_VERSION,
			true
		);

		wp_set_script_translations( 'emm-blocks-editor', 'easy-maintainance-mode', EMM_PATH . 'languages' );

		foreach ( self::BLOCKS as $block ) {
			register_block_type( EMM_PATH . 'blocks/' . $block );
		}
	}

	/**
	 * Add the plugin's block category at the top of the inserter.
	 *
	 * @param array $categories Block categories.
	 * @return array
	 */
	public static function category( $categories ) {
		array_unshift(
			$categories,
			array(
				'slug'  => self::CATEGORY,
				'title' => __( 'Easy Maintenance Mode', 'easy-maintainance-mode' ),
				'icon'  => 'hammer',
			)
		);

		return $categories;
	}

	/**
	 * Apply the chosen fonts to the whole editor canvas when editing a maintenance page.
	 */
	public static function editor_typography() {
		if ( ! is_admin() || ! function_exists( 'get_current_screen' ) ) {
			return;
		}

		$screen = get_current_screen();

		if ( ! $screen || EMM_Post_Type::POST_TYPE !== $screen->post_type ) {
			return;
		}

		wp_enqueue_style( 'emm-blocks' );
		wp_add_inline_style(
			'emm-blocks',
			'.editor-styles-wrapper{font-family:var(--emm-font-body);}'
			. '.editor-styles-wrapper h1,.editor-styles-wrapper h2,.editor-styles-wrapper h3,.editor-styles-wrapper h4,.editor-styles-wrapper .editor-post-title{font-family:var(--emm-font-heading);}'
		);
	}

	/**
	 * Whether Contact Form 7 is active.
	 *
	 * @return bool
	 */
	public static function cf7_active() {
		return class_exists( 'WPCF7_ContactForm' );
	}

	/**
	 * Whether the Brevo (Sendinblue) plugin is active.
	 *
	 * @return bool
	 */
	public static function brevo_active() {
		return class_exists( 'SIB_Manager' ) && shortcode_exists( 'sibwp_form' );
	}

	/**
	 * Contact Form 7 forms as id/title pairs.
	 *
	 * @return array
	 */
	public static function cf7_forms() {
		if ( ! self::cf7_active() ) {
			return array();
		}

		$posts = get_posts(
			array(
				'post_type'      => 'wpcf7_contact_form',
				'posts_per_page' => 100,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);

		return array_map(
			static function ( $post ) {
				return array(
					'id'    => $post->ID,
					'title' => $post->post_title,
				);
			},
			$posts
		);
	}

	/**
	 * Brevo forms as id/title pairs, read straight from Brevo's forms table.
	 *
	 * @return array
	 */
	public static function brevo_forms() {
		global $wpdb;

		if ( ! self::brevo_active() ) {
			return array();
		}

		$table = $wpdb->prefix . 'sib_model_forms';

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) !== $table ) {
			return array();
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$rows = $wpdb->get_results( "SELECT id, title FROM {$table} ORDER BY id ASC", ARRAY_A );

		return array_map(
			static function ( $row ) {
				return array(
					'id'    => (int) $row['id'],
					'title' => '' !== (string) $row['title'] ? $row['title'] : sprintf( '#%d', $row['id'] ),
				);
			},
			(array) $rows
		);
	}

	/**
	 * Pass form lists and URLs to the block editor script (editor screens only).
	 */
	public static function editor_data_script() {
		wp_add_inline_script( 'emm-blocks-editor', 'window.emmBlocks = ' . wp_json_encode( self::editor_data() ) . ';', 'before' );
	}

	/**
	 * Data passed to the block editor script.
	 *
	 * @return array
	 */
	private static function editor_data() {
		return array(
			'cf7Active'    => self::cf7_active(),
			'cf7Forms'     => self::cf7_forms(),
			'brevoActive'  => self::brevo_active(),
			'brevoForms'   => self::brevo_forms(),
			'pluginUrl'    => EMM_URL,
			'cf7AdminUrl'  => admin_url( 'admin.php?page=wpcf7' ),
			'brevoFormUrl' => admin_url( 'admin.php?page=sib_page_form' ),
		);
	}

	/**
	 * Background palette class for a block.
	 *
	 * @param string $value none|primary|secondary|accent.
	 * @return string
	 */
	public static function bg_class( $value ) {
		return in_array( $value, array( 'primary', 'secondary', 'accent' ), true ) ? 'has-emm-bg-' . $value : '';
	}
}
