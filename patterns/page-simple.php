<?php
/**
 * Pattern: Full page — Simple message.
 *
 * Works best with the "Centered" or "Boxed" page template.
 *
 * @package EasyMaintenanceMode
 */

defined( 'ABSPATH' ) || exit;

return array(
	'title'       => __( 'Simple maintenance message', 'easy-maintainance-mode' ),
	'description' => __( 'A short message and a signup form. Pair it with the Centered or Boxed page template.', 'easy-maintainance-mode' ),
	'keywords'    => array( 'simple', 'minimal', 'maintenance', 'page' ),
	'content'     => EMM_Patterns::block(
		'emm/content',
		array(
			'heading' => __( 'We’ll be back soon', 'easy-maintainance-mode' ),
		),
		EMM_Patterns::paragraph( __( 'We’re doing some scheduled maintenance and will be back online shortly. Thanks for your patience.', 'easy-maintainance-mode' ) )
	)
	. EMM_Patterns::block(
		'emm/subscribe',
		array(
			'heading'     => __( 'Get notified', 'easy-maintainance-mode' ),
			'description' => __( 'We’ll send you one email when we’re back. No spam.', 'easy-maintainance-mode' ),
			'background'  => 'none',
		)
	),
);
