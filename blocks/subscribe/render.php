<?php
/**
 * Subscription Form block.
 *
 * @var array $attributes Block attributes.
 *
 * @package EasyMaintenanceMode
 */

defined( 'ABSPATH' ) || exit;

$emm_form = '';

switch ( $attributes['formType'] ) {
	case 'cf7':
		if ( EMM_Blocks::cf7_active() && $attributes['cf7Id'] ) {
			$emm_form = do_shortcode( sprintf( '[contact-form-7 id="%d"]', (int) $attributes['cf7Id'] ) );
		}
		break;

	case 'brevo':
		if ( EMM_Blocks::brevo_active() && $attributes['brevoId'] ) {
			$emm_form = do_shortcode( sprintf( '[sibwp_form id=%d]', (int) $attributes['brevoId'] ) );
		}
		break;

	default:
		// Block attributes pass through KSES on save for users without unfiltered_html.
		$emm_form = $attributes['html'];
}

$emm_wrapper = get_block_wrapper_attributes(
	array(
		'class' => implode(
			' ',
			array_filter(
				array(
					'emm-subscribe',
					'emm-subscribe--' . sanitize_html_class( $attributes['formType'] ),
					EMM_Blocks::bg_class( $attributes['background'] ),
				)
			)
		),
	)
);
?>
<section <?php echo $emm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="emm-subscribe__inner">
		<?php if ( '' !== $attributes['heading'] ) : ?>
			<h2 class="emm-subscribe__heading"><?php echo wp_kses_post( $attributes['heading'] ); ?></h2>
		<?php endif; ?>
		<?php if ( '' !== $attributes['description'] ) : ?>
			<p class="emm-subscribe__description"><?php echo wp_kses_post( $attributes['description'] ); ?></p>
		<?php endif; ?>
		<?php if ( '' !== trim( $emm_form ) ) : ?>
			<div class="emm-subscribe__form">
				<?php echo $emm_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Shortcode output or author HTML. ?>
			</div>
		<?php endif; ?>
	</div>
</section>
