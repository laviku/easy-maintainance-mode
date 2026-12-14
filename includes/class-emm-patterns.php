<?php
/**
 * Block patterns: one per block plus full-page starter layouts.
 *
 * @package EasyMaintenanceMode
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the plugin's pattern category and patterns.
 */
final class EMM_Patterns {

	const CATEGORY = 'easy-maintenance-mode';

	/**
	 * Pattern files in /patterns (without .php).
	 *
	 * Files starting with "page-" are full-page layouts offered when a new
	 * maintenance page is created.
	 *
	 * @var string[]
	 */
	const PATTERNS = array(
		'page-coming-soon',
		'page-video',
		'page-simple',
		'hero-image',
		'hero-background',
		'content',
		'subscribe',
		'footer',
	);

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ), 20 );
	}

	/**
	 * Register the category and every pattern.
	 */
	public static function register() {
		register_block_pattern_category(
			self::CATEGORY,
			array(
				'label'       => __( 'Easy Maintenance Mode', 'easy-maintainance-mode' ),
				'description' => __( 'Maintenance and coming-soon sections and full pages.', 'easy-maintainance-mode' ),
			)
		);

		foreach ( self::PATTERNS as $slug ) {
			$pattern = include EMM_PATH . 'patterns/' . $slug . '.php';

			if ( ! is_array( $pattern ) ) {
				continue;
			}

			$pattern['categories'] = array( self::CATEGORY );

			if ( 0 === strpos( $slug, 'page-' ) ) {
				// Offer full-page layouts in the "Choose a pattern" modal for new maintenance pages.
				$pattern['blockTypes'] = array( 'core/post-content' );
				$pattern['postTypes']  = array( EMM_Post_Type::POST_TYPE );
			}

			register_block_pattern( 'easy-maintenance-mode/' . $slug, $pattern );
		}
	}

	/**
	 * Serialize a block for pattern content.
	 *
	 * @param string $name       Block name.
	 * @param array  $attributes Block attributes.
	 * @param string $inner      Inner block markup (for blocks with InnerBlocks).
	 * @return string
	 */
	public static function block( $name, $attributes = array(), $inner = '' ) {
		return get_comment_delimited_block_content( $name, $attributes, $inner ) . "\n\n";
	}

	/**
	 * URL of a bundled placeholder image.
	 *
	 * @param string $file File name in assets/images.
	 * @return string
	 */
	public static function image( $file ) {
		return EMM_URL . 'assets/images/' . $file;
	}

	/**
	 * Core paragraph markup.
	 *
	 * @param string $text  Paragraph HTML.
	 * @return string
	 */
	public static function paragraph( $text ) {
		return "\n<!-- wp:paragraph -->\n<p>" . $text . "</p>\n<!-- /wp:paragraph -->\n";
	}
}
