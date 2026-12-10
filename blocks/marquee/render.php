<?php
/**
 * Block template for Marquee.
 *
 * @package cb-titch2026
 */

defined( 'ABSPATH' ) || exit;

$title = $attributes['title'] ?? '';
$logos = array_values(
	array_filter(
		$attributes['logos'] ?? array(),
		static function ( $logo ) {
			return ! empty( $logo['logoUrl'] );
		}
	)
);

if ( ! $logos ) {
	return;
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'marquee' ) );

/**
 * Print one copy of the logo list.
 */
$render_logos = static function ( $logos ) {
	foreach ( $logos as $logo ) {
		$name = $logo['name'] ?? '';
		$img  = ! empty( $logo['logo'] )
			? wp_get_attachment_image( (int) $logo['logo'], 'medium', false, array( 'alt' => $name, 'loading' => 'lazy' ) )
			: '';
		if ( ! $img ) {
			$img = '<img src="' . esc_url( $logo['logoUrl'] ) . '" alt="' . esc_attr( $name ) . '" loading="lazy">';
		}
		echo '<li class="marquee__item">';
		if ( ! empty( $logo['link'] ) ) {
			echo '<a href="' . esc_url( $logo['link'] ) . '">' . $img . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup.
		} else {
			echo $img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup.
		}
		echo '</li>';
	}
};
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<?php if ( $title ) { ?>
		<h2 class="marquee__title container"><?php echo esc_html( $title ); ?></h2>
	<?php } ?>
	<button type="button" class="marquee__toggle" aria-pressed="false">
		<span class="screen-reader-text"><?php esc_html_e( 'Pause scrolling logos', 'cb-titch2026' ); ?></span>
		<svg class="marquee__icon marquee__icon--pause" viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path fill="currentColor" d="M6 4h4v16H6zM14 4h4v16h-4z"/></svg>
		<svg class="marquee__icon marquee__icon--play" viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path fill="currentColor" d="M7 4l13 8-13 8z"/></svg>
	</button>
	<div class="marquee__track">
		<ul class="marquee__list">
			<?php $render_logos( $logos ); ?>
		</ul>
		<ul class="marquee__list" aria-hidden="true" inert>
			<?php $render_logos( $logos ); ?>
		</ul>
	</div>
</section>
