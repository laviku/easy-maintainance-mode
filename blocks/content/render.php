<?php
/**
 * Content block.
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Rendered inner blocks.
 *
 * @package EasyMaintenanceMode
 */

defined( 'ABSPATH' ) || exit;

$emm_wrapper = get_block_wrapper_attributes(
	array(
		'class' => implode(
			' ',
			array_filter(
				array(
					'emm-content',
					'emm-content--' . ( 'wide' === $attributes['width'] ? 'wide' : 'narrow' ),
					'emm-content--text-' . ( 'left' === $attributes['textAlign'] ? 'left' : 'center' ),
					EMM_Blocks::bg_class( $attributes['background'] ),
				)
			)
		),
	)
);
?>
<section <?php echo $emm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="emm-content__inner">
		<?php if ( '' !== $attributes['heading'] ) : ?>
			<h2 class="emm-content__heading"><?php echo wp_kses_post( $attributes['heading'] ); ?></h2>
		<?php endif; ?>
		<div class="emm-content__body">
			<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
		</div>
	</div>
</section>
