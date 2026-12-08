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

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'title-text' . cb_titch2026_padding_classes( $attributes, 'title-text' ) ) );
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container title-text__inner">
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
