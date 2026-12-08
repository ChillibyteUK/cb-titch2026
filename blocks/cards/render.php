<?php
/**
 * Block template for Cards.
 *
 * @package cb-titch2026
 */

defined( 'ABSPATH' ) || exit;

$title = $attributes['title'] ?? '';
$cards = array_filter(
	$attributes['cards'] ?? array(),
	static function ( $card ) {
		return ! empty( $card['title'] );
	}
);

if ( ! $cards ) {
	return;
}

// The cards are always white; only the section title adapts to the background.
$palette = cb_titch2026_palette();
$bg_hex  = $palette[ $attributes['backgroundColor'] ?? '' ] ?? ( $attributes['style']['color']['background'] ?? '' );
$tone    = ( is_string( $bg_hex ) && preg_match( '/^#[0-9a-f]{6}$/i', $bg_hex ) ) ? cb_titch2026_background_tone( $bg_hex ) : 'dark';

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'cards is-' . $tone ) );
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container">
		<?php if ( $title ) { ?>
			<h2 class="cards__title"><?php echo cb_titch2026_highlight( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></h2>
		<?php } ?>
		<ul class="grid cards__list" style="--grid-min: 15rem">
			<?php foreach ( array_values( $cards ) as $i => $card ) { ?>
				<li class="cards__card" style="--i: <?php echo (int) $i; ?>">
					<h3><?php echo esc_html( $card['title'] ); ?></h3>
					<?php if ( ! empty( $card['text'] ) ) { ?>
						<p><?php echo esc_html( $card['text'] ); ?></p>
					<?php } ?>
				</li>
			<?php } ?>
		</ul>
	</div>
</section>
