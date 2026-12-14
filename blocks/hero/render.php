<?php
/**
 * Hero — Image block.
 *
 * @var array $attributes Block attributes.
 *
 * @package EasyMaintenanceMode
 */

defined( 'ABSPATH' ) || exit;

$emm_classes = array(
	'emm-hero',
	'emm-hero--image-' . ( 'left' === $attributes['imagePosition'] ? 'left' : 'right' ),
	EMM_Blocks::bg_class( $attributes['background'] ),
);

if ( empty( $attributes['imageUrl'] ) ) {
	$emm_classes[] = 'emm-hero--no-image';
}

$emm_wrapper = get_block_wrapper_attributes( array( 'class' => implode( ' ', array_filter( $emm_classes ) ) ) );
?>
<section <?php echo $emm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="emm-hero__inner">
		<div class="emm-hero__text">
			<?php if ( '' !== $attributes['heading'] ) : ?>
				<h1 class="emm-hero__heading"><?php echo wp_kses_post( $attributes['heading'] ); ?></h1>
			<?php endif; ?>
			<?php if ( '' !== $attributes['description'] ) : ?>
				<p class="emm-hero__description"><?php echo wp_kses_post( $attributes['description'] ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $attributes['buttonText'] && '' !== $attributes['buttonUrl'] ) : ?>
				<a class="emm-button" href="<?php echo esc_url( $attributes['buttonUrl'] ); ?>"><?php echo esc_html( $attributes['buttonText'] ); ?></a>
			<?php endif; ?>
		</div>
		<?php if ( ! empty( $attributes['imageUrl'] ) ) : ?>
			<figure class="emm-hero__media">
				<?php
				if ( $attributes['imageId'] && wp_attachment_is_image( $attributes['imageId'] ) ) {
					echo wp_get_attachment_image( $attributes['imageId'], 'large', false, array( 'class' => 'emm-hero__image' ) );
				} else {
					printf( '<img class="emm-hero__image" src="%1$s" alt="%2$s" />', esc_url( $attributes['imageUrl'] ), esc_attr( $attributes['imageAlt'] ) );
				}
				?>
			</figure>
		<?php endif; ?>
	</div>
</section>
