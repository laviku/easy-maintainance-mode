<?php
/**
 * Pattern: Footer.
 *
 * @package EasyMaintenanceMode
 */

defined( 'ABSPATH' ) || exit;

return array(
	'title'       => __( 'Footer — logo and links', 'easy-maintainance-mode' ),
	'description' => __( 'Two-column footer with a logo and copyright on the left, links on the right.', 'easy-maintainance-mode' ),
	'keywords'    => array( 'footer', 'logo', 'copyright' ),
	'content'     => EMM_Patterns::block(
		'emm/footer',
		array(
			'leftImageUrl' => EMM_Patterns::image( 'logo.svg' ),
			'leftImageAlt' => get_bloginfo( 'name' ),
			/* translators: 1: year, 2: site name. */
			'leftText'     => sprintf( __( '© %1$s %2$s. All rights reserved.', 'easy-maintainance-mode' ), gmdate( 'Y' ), get_bloginfo( 'name' ) ),
			'rightText'    => '<a href="mailto:hello@example.com">hello@example.com</a> · <a href="#">Instagram</a> · <a href="#">LinkedIn</a>',
			'logoWidth'    => 150,
			'background'   => 'primary',
		)
	),
);
