<?php
/**
 * Footer block.
 *
 * @var array $attributes Block attributes.
 *
 * @package EasyMaintenanceMode
 */

defined( 'ABSPATH' ) || exit;

$emm_logo_width = max( 24, min( 400, (int) $attributes['logoWidth'] ) );

$emm_wrapper = get_block_wrapper_attributes(
	array(
		'class' => implode( ' ', array_filter( array( 'emm-footer', EMM_Blocks::bg_class( $attributes['background'] ) ) ) ),
		'style' => '--emm-logo-width:' . $emm_logo_width . 'px;',
	)
);
?>
<footer <?php echo $emm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="emm-footer__inner">
		<?php foreach ( array( 'left', 'right' ) as $emm_side ) : ?>
			<div class="emm-footer__col emm-footer__col--<?php echo esc_attr( $emm_side ); ?>">
				<?php
				$emm_image_id  = (int) $attributes[ $emm_side . 'ImageId' ];
				$emm_image_url = $attributes[ $emm_side . 'ImageUrl' ];

				if ( $emm_image_id && wp_attachment_is_image( $emm_image_id ) ) {
					echo wp_get_attachment_image( $emm_image_id, 'medium', false, array( 'class' => 'emm-footer__logo' ) );
				} elseif ( $emm_image_url ) {
					printf( '<img class="emm-footer__logo" src="%1$s" alt="%2$s" />', esc_url( $emm_image_url ), esc_attr( $attributes[ $emm_side . 'ImageAlt' ] ) );
				}
				?>
				<?php if ( '' !== $attributes[ $emm_side . 'Text' ] ) : ?>
					<p class="emm-footer__text"><?php echo wp_kses_post( $attributes[ $emm_side . 'Text' ] ); ?></p>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
</footer>
