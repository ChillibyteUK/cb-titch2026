<?php
/**
 * Block template for Stitch: three circles on the left, title, content and a
 * button on the right, with a dotted line that draws down the block on scroll.
 *
 * @package cb-titch2026
 */

defined( 'ABSPATH' ) || exit;

$title    = $attributes['title'] ?? '';
$cta_text = $attributes['ctaText'] ?? '';
$cta_url  = $attributes['ctaUrl'] ?? '';
$circles  = array(
	'lime' => $attributes['circle1'] ?? '',
	'pink' => $attributes['circle2'] ?? '',
	'navy' => $attributes['circle3'] ?? '',
);

// The client's stitch path (stitch.svg), bottom-left to top-right.
$stitch_d = 'M78.0349,1454.1487C34.5161,1209.525,14.2407,1003.6725,4.3772,846.4933c-4.0852-65.0991-11.7886-215.7319,64.6843-362.9028,59.7583-115.0037,117.1799-124.4763,130.3067-126.0451,36.2998-4.3382,84.3205,10.943,105.748,47.2329,11.3062,19.1483,21.1865,56.2505-5.9858,76.5498-15.9309,11.9014-40.3848,14.8791-59.8575,9.5763-33.5808-9.1446-46.1731-41.1795-47.8857-60.0666-4.2163-46.4948,46.3997-85.7041,87.7908-102.6094,85.5407-34.9371,174.5412,7.8824,184.8584,13.0298,11.7656,5.87,53.7475,27.4097,77.5473,68.4062,49.753,85.7021-5.6006,212.249-103.5705,278.9802-85.5105,58.2445-143.3325,29.9469-223.2176,96.1216-16.3459,13.5406-99.0961,82.0888-81.6228,167.262,16.8999,82.3776,121.941,152.9553,197.8816,139.9489,28.5369-4.8875,59.8684-22.7603,68.8186-48.7406,10.906-31.6577-11.7607-74.3653-44.8757-78.1786-21.9998-2.5333-43.54,12.6836-53.8716,26.0596-18.7822,24.3165-7.9035,52.1061-5.9858,57.0052,22.896,58.4881,132.1418,74.3344,149.01,76.5498,50.1877,6.5914,161.8245,8.4232,206.1438-43.9333,26.5063-31.3133,9.8386-75.5205.2327-117.8864-15.1548-66.8387-76.8719-372.1447,40.3911-479.2623,35.2837-32.231,79.2708-39.6669,133.5649-48.8451,86.1505-14.5635,143.4113,5.1141,212.5343,18.4812,165.4533,31.9957,359.0424,14.4763,471.2717-41.5828,175.2345-87.5304,242.9326-289.457,268.0324-391.7225';

$uid                = wp_unique_id( 'stitch-' );
$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'stitch' ) );
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container stitch__inner">
		<svg class="stitch__line" viewBox="0 0 1782.8388 1481.6056" preserveAspectRatio="none" aria-hidden="true" focusable="false">
			<defs>
				<mask id="<?php echo esc_attr( $uid ); ?>" maskUnits="userSpaceOnUse" x="-100" y="-100" width="2000" height="1700">
					<path class="stitch__reveal" d="<?php echo esc_attr( $stitch_d ); ?>" />
				</mask>
			</defs>
			<path class="stitch__stroke" d="<?php echo esc_attr( $stitch_d ); ?>" mask="url(#<?php echo esc_attr( $uid ); ?>)" />
		</svg>
		<div class="stitch__circles">
			<?php foreach ( $circles as $colour => $label ) { ?>
				<?php if ( $label ) { ?>
					<p class="stitch__circle stitch__circle--<?php echo esc_attr( $colour ); ?>"><span><?php echo esc_html( $label ); ?></span></p>
				<?php } ?>
			<?php } ?>
		</div>
		<div class="stitch__text">
			<?php if ( $title ) { ?>
				<h2 class="stitch__title"><?php echo cb_titch2026_highlight( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></h2>
			<?php } ?>
			<?php if ( trim( $content ) ) { ?>
				<div class="stitch__content"><?php echo wp_kses_post( $content ); ?></div>
			<?php } ?>
			<?php echo cb_titch2026_button( $cta_text, $cta_url, 'outline' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
		</div>
	</div>
</section>
