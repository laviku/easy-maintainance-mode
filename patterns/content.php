<?php
/**
 * Pattern: Content section.
 *
 * @package EasyMaintenanceMode
 */

defined( 'ABSPATH' ) || exit;

return array(
	'title'       => __( 'Content — heading and text', 'easy-maintainance-mode' ),
	'description' => __( 'A centered section with a heading and paragraphs. Add any block inside.', 'easy-maintainance-mode' ),
	'keywords'    => array( 'content', 'text', 'about' ),
	'content'     => EMM_Patterns::block(
		'emm/content',
		array(
			'heading' => __( 'What’s happening?', 'easy-maintainance-mode' ),
		),
		EMM_Patterns::paragraph( __( 'We’re upgrading our website to serve you better. During this time some pages may be unavailable.', 'easy-maintainance-mode' ) )
		. EMM_Patterns::paragraph( __( 'Need something urgently? Email us at <a href="mailto:hello@example.com">hello@example.com</a> and we’ll get back to you.', 'easy-maintainance-mode' ) )
	),
);
