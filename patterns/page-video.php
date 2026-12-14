<?php
/**
 * Pattern: Full page — Maintenance with background media.
 *
 * @package EasyMaintenanceMode
 */

defined( 'ABSPATH' ) || exit;

$emm_hero    = include __DIR__ . '/hero-background.php';
$emm_content = include __DIR__ . '/content.php';
$emm_footer  = include __DIR__ . '/footer.php';

return array(
	'title'       => __( 'Maintenance page with background media', 'easy-maintainance-mode' ),
	'description' => __( 'Full-screen background image or video, an info section and footer.', 'easy-maintainance-mode' ),
	'keywords'    => array( 'maintenance', 'video', 'page' ),
	'content'     => $emm_hero['content'] . $emm_content['content'] . $emm_footer['content'],
);
