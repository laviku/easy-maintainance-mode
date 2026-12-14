<?php
/**
 * Maintenance page document.
 *
 * Available variables:
 *
 * @var string $emm_template Template slug: canvas, centered or boxed.
 * @var string $emm_content  Rendered page content.
 *
 * @package EasyMaintenanceMode
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<main id="emm-main" class="emm-main emm-main--<?php echo esc_attr( $emm_template ); ?>">
	<div class="emm-main__inner">
		<?php echo $emm_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered post content. ?>
	</div>
</main>
<?php wp_footer(); ?>
</body>
</html>
