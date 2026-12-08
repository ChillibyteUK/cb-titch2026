<?php
/**
 * Block template for Case Studies: title and intro, then the chosen posts as
 * cards (featured image, title, excerpt, "Read more"). Three or fewer sit in a
 * row on desktop; more become a slider. Narrow screens always slide.
 *
 * @package cb-titch2026
 */

defined( 'ABSPATH' ) || exit;

$title = $attributes['title'] ?? '';
$intro = $attributes['intro'] ?? '';
$ids   = array_values(
	array_filter(
		array_map(
			static function ( $row ) {
				return (int) ( $row['post'] ?? 0 );
			},
			$attributes['posts'] ?? array()
		)
	)
);

$studies = $ids
	? get_posts(
		array(
			'post_type'           => 'work',
			'post__in'            => $ids,
			'orderby'             => 'post__in',
			'posts_per_page'      => count( $ids ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	)
	: array();

if ( ! $studies ) {
	return;
}

$palette = cb_titch2026_palette();
$bg_hex  = $palette[ $attributes['backgroundColor'] ?? '' ] ?? ( $attributes['style']['color']['background'] ?? '' );
$tone    = ( is_string( $bg_hex ) && preg_match( '/^#[0-9a-f]{6}$/i', $bg_hex ) ) ? cb_titch2026_background_tone( $bg_hex ) : 'light';

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class' => 'case-studies is-' . $tone . ( count( $studies ) > 3 ? ' case-studies--slides' : '' ),
	)
);
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container">
		<?php if ( $title ) { ?>
			<h2 class="case-studies__title"><?php echo cb_titch2026_highlight( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></h2>
		<?php } ?>
		<?php if ( $intro ) { ?>
			<p class="case-studies__intro"><?php echo esc_html( $intro ); ?></p>
		<?php } ?>
		<ul class="case-studies__track">
			<?php foreach ( $studies as $study ) { ?>
				<li class="case-card">
					<a class="case-card__link" href="<?php echo esc_url( get_permalink( $study ) ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: case study title */ __( 'Read more: %s', 'cb-titch2026' ), get_the_title( $study ) ) ); ?>">
						<?php if ( has_post_thumbnail( $study ) ) { ?>
							<?php echo get_the_post_thumbnail( $study, 'large', array( 'alt' => '', 'class' => 'case-card__image' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php } ?>
						<span class="case-card__body">
							<span class="case-card__title"><?php echo esc_html( get_the_title( $study ) ); ?></span>
							<?php $excerpt = get_the_excerpt( $study ); ?>
							<?php if ( $excerpt ) { ?>
								<span class="case-card__text"><?php echo esc_html( $excerpt ); ?></span>
							<?php } ?>
							<span class="case-card__more"><?php esc_html_e( 'Read more', 'cb-titch2026' ); ?></span>
						</span>
					</a>
				</li>
			<?php } ?>
		</ul>
	</div>
</section>
