<?php
/**
 * Block template for Icon Cards: three columns of icon (a Media Library image), title and intro.
 *
 * @package cb-titch2026
 */

defined( 'ABSPATH' ) || exit;

$items = array_filter(
	$attributes['items'] ?? array(),
	static function ( $item ) {
		return ! empty( $item['title'] );
	}
);

if ( ! $items ) {
	return;
}

$palette = cb_titch2026_palette();
$bg_hex  = $palette[ $attributes['backgroundColor'] ?? '' ] ?? ( $attributes['style']['color']['background'] ?? '' );
$tone    = ( is_string( $bg_hex ) && preg_match( '/^#[0-9a-f]{6}$/i', $bg_hex ) ) ? cb_titch2026_background_tone( $bg_hex ) : 'light';

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'icon-cards is-' . $tone . cb_titch2026_padding_classes( $attributes, 'icon-cards' ) ) );
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container">
		<ul class="icon-cards__list">
			<?php foreach ( array_values( $items ) as $i => $item ) { ?>
				<li class="icon-card" style="--i: <?php echo (int) $i; ?>">
					<?php
					$icon = '';
					if ( ! empty( $item['icon'] ) ) {
						$icon = wp_get_attachment_image( (int) $item['icon'], 'medium', false, array( 'alt' => '', 'loading' => 'lazy' ) );
					}
					if ( ! $icon && ! empty( $item['iconUrl'] ) ) {
						$icon = '<img src="' . esc_url( $item['iconUrl'] ) . '" alt="" loading="lazy">';
					}
					?>
					<?php if ( $icon ) { ?>
						<span class="icon-card__icon" aria-hidden="true"><?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup. ?></span>
					<?php } ?>
					<h3 class="icon-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
					<?php if ( ! empty( $item['intro'] ) ) { ?>
						<p class="icon-card__intro"><?php echo esc_html( $item['intro'] ); ?></p>
					<?php } ?>
				</li>
			<?php } ?>
		</ul>
	</div>
</section>
