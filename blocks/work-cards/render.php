<?php
/**
 * Block template for Work Cards.
 *
 * @package cb-titch2026
 */

defined( 'ABSPATH' ) || exit;

$title    = $attributes['title'] ?? '';
$count    = (int) ( $attributes['count'] ?? 0 );
$count    = $count > 0 ? $count : 3;
$cta_text = $attributes['ctaText'] ?? '';
$cta_url  = $attributes['ctaUrl'] ?? '';

$work = new WP_Query(
	array(
		'post_type'           => 'work',
		'posts_per_page'      => $count,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $work->have_posts() ) {
	return;
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'work-cards' ) );
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container">
		<?php if ( $title ) { ?>
			<h2 class="work-cards__title"><?php echo esc_html( $title ); ?></h2>
		<?php } ?>
		<ul class="grid work-cards__list" style="--grid-min: 18rem">
			<?php while ( $work->have_posts() ) { ?>
				<?php $work->the_post(); ?>
				<li class="work-card">
					<a class="work-card__link" href="<?php the_permalink(); ?>">
						<?php if ( has_post_thumbnail() ) { ?>
							<?php the_post_thumbnail( 'large', array( 'alt' => '', 'class' => 'work-card__image' ) ); ?>
						<?php } ?>
						<span class="work-card__panel">
							<span class="work-card__title"><?php the_title(); ?></span>
							<span class="work-card__desc"><?php echo esc_html( get_the_excerpt() ); ?></span>
						</span>
					</a>
				</li>
			<?php } ?>
		</ul>
		<?php wp_reset_postdata(); ?>
		<?php echo cb_titch2026_cta( $cta_text, $cta_url ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
	</div>
</section>
