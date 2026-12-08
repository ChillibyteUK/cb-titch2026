<?php
/**
 * Block template for Client Marquee: the site-wide client logos (Site-Wide
 * Settings > Clients) in a looping strip. Styled by src/blocks/marquee.css.
 *
 * @package cb-titch2026
 */

defined( 'ABSPATH' ) || exit;

$ids = cb_titch2026_get_gallery_setting( 'client_logos' );

/**
 * Print one copy of the logo list.
 *
 * @param int[] $ids Attachment IDs.
 */
$render_logos = static function ( $ids ) {
	foreach ( $ids as $id ) {
		$alt = get_post_meta( $id, '_wp_attachment_image_alt', true );
		$img = wp_get_attachment_image( $id, 'medium', false, array( 'alt' => $alt ? $alt : get_the_title( $id ), 'loading' => 'lazy' ) );
		if ( $img ) {
			echo '<li class="marquee__item">' . $img . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup.
		}
	}
};

ob_start();
$render_logos( $ids );
$items = ob_get_clean();

if ( '' === $items ) {
	return;
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'marquee marquee--clients' ) );
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?> aria-label="<?php esc_attr_e( 'Our clients', 'cb-titch2026' ); ?>">
	<div class="marquee__track">
		<ul class="marquee__list">
			<?php echo $items; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above from core image markup. ?>
		</ul>
		<ul class="marquee__list" aria-hidden="true" inert>
			<?php echo $items; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above from core image markup. ?>
		</ul>
	</div>
</section>
