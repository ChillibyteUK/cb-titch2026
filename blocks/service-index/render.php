<?php
/**
 * Block template for Service Index: one white card per service (animated icon
 * and name, the whole card a link) inside a navy band.
 *
 * @package cb-titch2026
 */

defined( 'ABSPATH' ) || exit;

$services = array_values(
	array_filter(
		$attributes['services'] ?? array(),
		static function ( $service ) {
			return ! empty( $service['ctaText'] );
		}
	)
);

if ( ! $services ) {
	return;
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'service-index' . cb_titch2026_padding_classes( $attributes, 'service-index' ) ) );
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="service-index__band">
	<div class="container">
		<ul class="service-index__list">
			<?php foreach ( $services as $i => $service ) { ?>
				<li class="service-card" style="--i: <?php echo (int) $i; ?>">
					<?php if ( ! empty( $service['cta'] ) ) { ?>
						<a class="service-card__link" href="<?php echo esc_url( $service['cta'] ); ?>">
					<?php } ?>
					<?php if ( ! empty( $service['animation'] ) ) { ?>
						<span class="service-card__icon" aria-hidden="true"><?php echo cb_titch2026_animation( $service['animation'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme-owned SVG file. ?></span>
					<?php } ?>
					<span class="service-card__title"><?php echo esc_html( $service['ctaText'] ); ?></span>
					<?php if ( ! empty( $service['cta'] ) ) { ?>
						</a>
					<?php } ?>
				</li>
			<?php } ?>
		</ul>
	</div>
	</div>
</section>
