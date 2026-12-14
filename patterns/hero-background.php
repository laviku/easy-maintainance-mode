<?php
/**
 * Pattern: Hero with background image or video.
 *
 * @package EasyMaintenanceMode
 */

defined( 'ABSPATH' ) || exit;

return array(
	'title'       => __( 'Hero — background image or video', 'easy-maintainance-mode' ),
	'description' => __( 'Full-screen heading over a background image or video with a color overlay.', 'easy-maintainance-mode' ),
	'keywords'    => array( 'hero', 'video', 'cover', 'background' ),
	'content'     => EMM_Patterns::block(
		'emm/hero-media',
		array(
			'heading'        => __( 'Something new is on the way', 'easy-maintainance-mode' ),
			'description'    => __( 'We’re working behind the scenes on a better experience. Check back soon.', 'easy-maintainance-mode' ),
			'mediaType'      => 'image',
			'mediaUrl'       => EMM_Patterns::image( 'background.svg' ),
			'overlay'        => 'primary',
			'overlayOpacity' => 40,
			'minHeight'      => 85,
		)
	),
);
