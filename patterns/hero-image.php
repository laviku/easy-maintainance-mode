<?php
/**
 * Pattern: Hero with image.
 *
 * @package EasyMaintenanceMode
 */

defined( 'ABSPATH' ) || exit;

return array(
	'title'       => __( 'Hero — heading, text and image', 'easy-maintainance-mode' ),
	'description' => __( 'Large heading and description next to an image.', 'easy-maintainance-mode' ),
	'keywords'    => array( 'hero', 'coming soon', 'maintenance' ),
	'content'     => EMM_Patterns::block(
		'emm/hero',
		array(
			'heading'     => __( 'We’re getting things ready', 'easy-maintainance-mode' ),
			'description' => __( 'Our site is getting a fresh coat of paint. We’ll be back online shortly with something worth the wait.', 'easy-maintainance-mode' ),
			'imageUrl'    => EMM_Patterns::image( 'hero-illustration.svg' ),
			'imageAlt'    => '',
			'background'  => 'secondary',
		)
	),
);
