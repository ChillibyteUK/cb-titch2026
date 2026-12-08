<?php
/**
 * Block template for Image Accordion: an animation clipped to the left edge
 * and pinned to the bottom, title and accordion on the right, on a full-width
 * background.
 *
 * @package cb-titch2026
 */

defined( 'ABSPATH' ) || exit;

$title    = $attributes['title'] ?? '';
$anim     = $attributes['animation'] ?? '';
$items    = array_filter(
	$attributes['items'] ?? array(),
	static function ( $item ) {
		return ! empty( $item['title'] );
	}
);

if ( ! $items ) {
	return;
}

// Headings, chevrons and the button adapt to the background colour for contrast.
$palette = cb_titch2026_palette();
$bg_hex  = $palette[ $attributes['backgroundColor'] ?? '' ] ?? ( $attributes['style']['color']['background'] ?? '' );
$tone    = ( is_string( $bg_hex ) && preg_match( '/^#[0-9a-f]{6}$/i', $bg_hex ) ) ? cb_titch2026_background_tone( $bg_hex ) : 'dark';

$group              = wp_unique_id( 'image-accordion-' );
$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'accordion image-accordion is-' . $tone ) );
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container accordion__inner">
		<div class="accordion__intro">
			<?php if ( $title ) { ?>
				<h2 class="accordion__title"><?php echo cb_titch2026_highlight( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></h2>
			<?php } ?>
		</div>
		<div class="accordion__items">
			<?php foreach ( $items as $item ) { ?>
				<details class="accordion__item" name="<?php echo esc_attr( $group ); ?>">
					<summary><?php echo esc_html( $item['title'] ); ?></summary>
					<div class="accordion__content"><?php echo wp_kses_post( wpautop( $item['content'] ?? '' ) ); ?></div>
				</details>
			<?php } ?>
		</div>
	</div>
	<?php if ( $anim ) { ?>
		<div class="image-accordion__visual" aria-hidden="true"><?php echo cb_titch2026_animation( $anim ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme-owned SVG file. ?></div>
	<?php } ?>
</section>
