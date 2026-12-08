<?php
/**
 * Block template for Animation Text: an SVG animation beside a title and
 * content. The animation runs off the page edge on desktop; the "reverse"
 * toggle puts it on the right.
 *
 * @package cb-titch2026
 */

defined( 'ABSPATH' ) || exit;

$title   = $attributes['title'] ?? '';
$anim    = $attributes['animation'] ?? '';
$reverse = ! empty( $attributes['reverse'] );

if ( ! $anim && ! $title && ! trim( $content ) ) {
	return;
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'animation-text' . ( $reverse ? ' animation-text--reverse' : '' ) ) );
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container animation-text__inner">
		<?php if ( $anim ) { ?>
			<div class="animation-text__visual" aria-hidden="true"><?php echo cb_titch2026_animation( $anim ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme-owned SVG file. ?></div>
		<?php } ?>
		<div class="animation-text__copy">
			<?php if ( $title ) { ?>
				<h2 class="animation-text__title"><?php echo cb_titch2026_highlight( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></h2>
			<?php } ?>
			<?php if ( trim( $content ) ) { ?>
				<div class="animation-text__content"><?php echo wp_kses_post( $content ); ?></div>
			<?php } ?>
		</div>
	</div>
</section>
