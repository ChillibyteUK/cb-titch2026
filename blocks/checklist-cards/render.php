<?php
/**
 * Block template for Checklist Cards: centred title and intro, then cards each
 * with a title and a check-marked list (one bullet per line of the textarea).
 *
 * @package cb-titch2026
 */

defined( 'ABSPATH' ) || exit;

$title = $attributes['title'] ?? '';
$intro = $attributes['intro'] ?? '';
$cards = array_filter(
	$attributes['cards'] ?? array(),
	static function ( $card ) {
		return ! empty( $card['title'] );
	}
);

if ( ! $cards ) {
	return;
}

$palette = cb_titch2026_palette();
$bg_hex  = $palette[ $attributes['backgroundColor'] ?? '' ] ?? ( $attributes['style']['color']['background'] ?? '' );
$tone    = ( is_string( $bg_hex ) && preg_match( '/^#[0-9a-f]{6}$/i', $bg_hex ) ) ? cb_titch2026_background_tone( $bg_hex ) : 'light';

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'checklist-cards is-' . $tone . cb_titch2026_padding_classes( $attributes, 'checklist-cards' ) ) );
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container">
		<?php if ( $title ) { ?>
			<h2 class="checklist-cards__title"><?php echo cb_titch2026_highlight( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></h2>
		<?php } ?>
		<?php if ( $intro ) { ?>
			<p class="checklist-cards__intro"><?php echo esc_html( $intro ); ?></p>
		<?php } ?>
		<ul class="checklist-cards__list">
			<?php foreach ( array_values( $cards ) as $i => $card ) { ?>
				<?php
				$lines = array_filter( array_map( 'trim', preg_split( '/\R/', (string) ( $card['list'] ?? '' ) ) ), 'strlen' );
				?>
				<li class="checklist-card" style="--i: <?php echo (int) $i; ?>">
					<h3 class="checklist-card__title"><?php echo esc_html( $card['title'] ); ?></h3>
					<?php if ( $lines ) { ?>
						<ul class="checklist-card__items">
							<?php foreach ( $lines as $line ) { ?>
								<li><?php echo esc_html( $line ); ?></li>
							<?php } ?>
						</ul>
					<?php } ?>
				</li>
			<?php } ?>
		</ul>
	</div>
</section>
