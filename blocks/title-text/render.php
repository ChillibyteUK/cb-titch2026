<?php
/**
 * Block template for Title Text.
 *
 * @package cb-titch2026
 */

defined( 'ABSPATH' ) || exit;

$title     = $attributes['title'] ?? '';
$cta_text  = $attributes['ctaText'] ?? '';
$cta_url   = $attributes['ctaUrl'] ?? '';
$cta_style = $attributes['ctaStyle'] ?? 'lime';

$stitch    = ! empty( $attributes['stitch'] );

// The stitch line (stitch-2.svg), bottom left to top right. It spans the block
// edge to edge (the viewBox is stretched).
$stitch_d = 'M3.5,1093.9198C3.5,682.6228 598.39,962.90 650.68,620.27C669.23,498.72 589.27,376.74 589.27,294.15C589.27,136.03 870.47,14.62 1285.57,99.71C1460.22,135.50 1625.97,114.04 1625.97,0';

// The line and the veil behind the text take their colours from the background.
$palette = cb_titch2026_palette();
$bg_hex  = $palette[ $attributes['backgroundColor'] ?? '' ] ?? ( $attributes['style']['color']['background'] ?? '' );
$bg_hex  = ( is_string( $bg_hex ) && preg_match( '/^#[0-9a-f]{6}$/i', $bg_hex ) ) ? $bg_hex : '#ffffff';
$dark    = 'dark' === cb_titch2026_background_tone( $bg_hex );
$uid     = wp_unique_id( 'title-text-' );

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class' => 'title-text' . ( $stitch ? ' title-text--stitch' : '' ) . cb_titch2026_padding_classes( $attributes, 'title-text' ),
		'style' => $stitch ? sprintf( '--tt-veil:%s;--tt-line:var(--col-%s);', $bg_hex, $dark ? 'cream' : 'navy' ) : null,
	)
);
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container title-text__inner">
		<?php if ( $stitch ) { ?>
			<svg class="title-text__line" viewBox="0 0 1629.458 1093.9198" preserveAspectRatio="none" aria-hidden="true" focusable="false">
				<defs>
					<mask id="<?php echo esc_attr( $uid ); ?>" maskUnits="userSpaceOnUse" x="-100" y="-100" width="1830" height="1300">
						<path class="stitch__reveal" d="<?php echo esc_attr( $stitch_d ); ?>" />
					</mask>
				</defs>
				<path class="title-text__stroke" d="<?php echo esc_attr( $stitch_d ); ?>" mask="url(#<?php echo esc_attr( $uid ); ?>)" />
			</svg>
		<?php } ?>
		<?php if ( $title ) { ?>
			<h2 class="title-text__title"><?php echo cb_titch2026_highlight( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></h2>
		<?php } ?>
		<div class="title-text__body">
			<?php if ( trim( $content ) ) { ?>
				<div class="title-text__content"><?php echo wp_kses_post( $content ); ?></div>
			<?php } ?>
			<?php echo cb_titch2026_button( $cta_text, $cta_url, $cta_style ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
		</div>
	</div>
</section>
