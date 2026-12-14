<?php
/**
 * Hero — Background Media block.
 *
 * @var array $attributes Block attributes.
 *
 * @package EasyMaintenanceMode
 */

defined( 'ABSPATH' ) || exit;

$emm_overlay = in_array( $attributes['overlay'], array( 'primary', 'secondary', 'accent', 'black' ), true ) ? $attributes['overlay'] : 'primary';
$emm_opacity = max( 0, min( 100, (int) $attributes['overlayOpacity'] ) ) / 100;
$emm_height  = max( 20, min( 100, (int) $attributes['minHeight'] ) );

$emm_wrapper = get_block_wrapper_attributes(
	array(
		'class' => implode(
			' ',
			array(
				'emm-hero-media',
				'emm-hero-media--align-' . ( 'left' === $attributes['contentAlign'] ? 'left' : 'center' ),
				'emm-hero-media--text-' . ( 'dark' === $attributes['textColor'] ? 'dark' : 'light' ),
			)
		),
		'style' => 'min-height:' . $emm_height . 'vh;',
	)
);
?>
<section <?php echo $emm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( ! empty( $attributes['mediaUrl'] ) ) : ?>
		<?php if ( 'video' === $attributes['mediaType'] ) : ?>
			<video class="emm-hero-media__bg" src="<?php echo esc_url( $attributes['mediaUrl'] ); ?>" <?php echo $attributes['posterUrl'] ? 'poster="' . esc_url( $attributes['posterUrl'] ) . '"' : ''; ?> autoplay muted loop playsinline aria-hidden="true"></video>
		<?php else : ?>
			<img class="emm-hero-media__bg" src="<?php echo esc_url( $attributes['mediaUrl'] ); ?>" alt="" aria-hidden="true" />
		<?php endif; ?>
	<?php endif; ?>
	<span class="emm-hero-media__overlay emm-overlay-<?php echo esc_attr( $emm_overlay ); ?>" style="opacity:<?php echo esc_attr( $emm_opacity ); ?>" aria-hidden="true"></span>
	<div class="emm-hero-media__inner">
		<?php if ( '' !== $attributes['heading'] ) : ?>
			<h1 class="emm-hero-media__heading"><?php echo wp_kses_post( $attributes['heading'] ); ?></h1>
		<?php endif; ?>
		<?php if ( '' !== $attributes['description'] ) : ?>
			<p class="emm-hero-media__description"><?php echo wp_kses_post( $attributes['description'] ); ?></p>
		<?php endif; ?>
		<?php if ( '' !== $attributes['buttonText'] && '' !== $attributes['buttonUrl'] ) : ?>
			<a class="emm-button" href="<?php echo esc_url( $attributes['buttonUrl'] ); ?>"><?php echo esc_html( $attributes['buttonText'] ); ?></a>
		<?php endif; ?>
	</div>
</section>
