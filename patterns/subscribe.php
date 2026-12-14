<?php
/**
 * Pattern: Subscription form.
 *
 * @package EasyMaintenanceMode
 */

defined( 'ABSPATH' ) || exit;

return array(
	'title'       => __( 'Subscription form', 'easy-maintainance-mode' ),
	'description' => __( 'Heading, short text and an email signup form.', 'easy-maintainance-mode' ),
	'keywords'    => array( 'form', 'newsletter', 'subscribe', 'email' ),
	'content'     => EMM_Patterns::block(
		'emm/subscribe',
		array(
			'heading'     => __( 'Be the first to know', 'easy-maintainance-mode' ),
			'description' => __( 'Leave your email and we’ll let you know as soon as we’re back.', 'easy-maintainance-mode' ),
			'formType'    => 'html',
			'background'  => 'secondary',
		)
	),
);
