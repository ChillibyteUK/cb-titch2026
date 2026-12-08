<?php
/**
 * Block template for Hero.
 *
 * @package cb-titch2026
 */

defined( 'ABSPATH' ) || exit;

$heading   = $attributes['heading'] ?? '';
$intro     = $attributes['intro'] ?? '';
$cta_text  = $attributes['ctaText'] ?? '';
$cta_url   = $attributes['ctaUrl'] ?? '';
$cta_style = $attributes['ctaStyle'] ?? 'solid';
$cta2_text  = $attributes['ctaText2'] ?? '';
$cta2_url   = $attributes['ctaUrl2'] ?? '';
$cta2_style = $attributes['ctaStyle2'] ?? 'outline';

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'hero' ) );
// Decorative outlines of the logo's TC; hero.js fills a few at random, forever.
// Row lengths are fixed (not random) so the pattern's left edge is jagged but
// identical on every load; rows are right-aligned and enough of them to fill
// the hero's full height.
$row_lengths = array( 6, 7, 5, 7, 4, 6, 7, 5, 6, 4, 7, 5, 6, 7, 4, 6, 5, 7 );
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<?php echo cb_titch2026_tc_symbol(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme-owned SVG markup. ?>
	<div class="hero__pattern" aria-hidden="true">
		<?php foreach ( $row_lengths as $length ) { ?>
			<div class="hero__row">
				<?php for ( $i = 0; $i < $length; $i++ ) { ?>
					<svg class="hero__tile" viewBox="0 0 127 67" focusable="false"><use href="#cb-tc"></use></svg>
				<?php } ?>
			</div>
		<?php } ?>
	</div>
	<div class="container hero__inner">
		<?php if ( $heading ) { ?>
			<h1 class="hero__title" data-typewriter><span class="hero__title-text"><?php echo esc_html( $heading ); ?></span></h1>
		<?php } ?>
		<?php if ( $intro ) { ?>
			<p class="hero__intro"><?php echo esc_html( $intro ); ?></p>
		<?php } ?>
		<?php $cta = cb_titch2026_button( $cta_text, $cta_url, $cta_style ) . cb_titch2026_button( $cta2_text, $cta2_url, $cta2_style ); ?>
		<?php if ( $cta ) { ?>
			<div class="hero__cta"><?php echo $cta; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></div>
		<?php } ?>
	</div>
</section>
