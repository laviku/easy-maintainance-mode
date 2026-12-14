<?php
/**
 * Pattern: Full page — Coming soon.
 *
 * @package EasyMaintenanceMode
 */

defined( 'ABSPATH' ) || exit;

$emm_hero      = include __DIR__ . '/hero-image.php';
$emm_subscribe = include __DIR__ . '/subscribe.php';
$emm_footer    = include __DIR__ . '/footer.php';

return array(
	'title'       => __( 'Coming soon page', 'easy-maintainance-mode' ),
	'description' => __( 'Hero with image, signup form and footer.', 'easy-maintainance-mode' ),
	'keywords'    => array( 'coming soon', 'launch', 'page' ),
	'content'     => $emm_hero['content']
		. str_replace( '"background":"secondary"', '"background":"none"', $emm_subscribe['content'] )
		. $emm_footer['content'],
);
