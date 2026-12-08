<?php
/**
 * Block template for Spotlight: title on the left, a large, slowly scrolling
 * list on the right (one item per line of a textarea) that a cursor-following
 * spotlight lights up (src/js/spotlight.js).
 *
 * @package cb-titch2026
 */

defined( 'ABSPATH' ) || exit;

$title     = $attributes['title'] ?? '';
$cta_text  = $attributes['ctaText'] ?? '';
$cta_url   = $attributes['ctaUrl'] ?? '';
$cta_style = $attributes['ctaStyle'] ?? 'lime';
$items = array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) ( $attributes['items'] ?? '' ) ) ), 'strlen' ) );

if ( ! $title && ! $items ) {
	return;
}

// The list scrolls slowly and endlessly: one "set" (the items repeated until it
// is long enough to fill the panel) is output twice and the track slides by half
// its length. Only the first run of real items is exposed to assistive tech.
$count = count( $items );
$set   = $items;

while ( $count && count( $set ) < 8 ) {
	$set = array_merge( $set, $items );
}

$track_style = '--spotlight-lines:' . count( $set );

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'spotlight' ) );
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container spotlight__inner">
		<div class="spotlight__copy">
			<?php if ( $title ) { ?>
				<h2 class="spotlight__title"><?php echo esc_html( $title ); ?></h2>
			<?php } ?>
			<?php echo cb_titch2026_button( $cta_text, $cta_url, $cta_style ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
		</div>
		<?php if ( $items ) { ?>
			<div class="spotlight__panel">
				<?php // Both layers have identical markup so the highlight stays aligned to the base text. ?>
				<div class="spotlight__layer spotlight__base">
					<ul style="<?php echo esc_attr( $track_style ); ?>">
						<?php foreach ( array_merge( $set, $set ) as $i => $item ) { ?>
							<li<?php echo $i >= $count ? ' aria-hidden="true"' : ''; ?>><?php echo esc_html( $item ); ?></li>
						<?php } ?>
					</ul>
				</div>
				<div class="spotlight__layer spotlight__lit" aria-hidden="true">
					<ul style="<?php echo esc_attr( $track_style ); ?>">
						<?php foreach ( array_merge( $set, $set ) as $item ) { ?>
							<li><?php echo esc_html( $item ); ?></li>
						<?php } ?>
					</ul>
				</div>
			</div>
		<?php } ?>
	</div>
</section>
