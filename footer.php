</main>

<?php
/**
 * Footer: two menu columns (Services, About; headings are fixed per location),
 * then a Contact column from Site-Wide Settings (email, phone, the same
 * "Talk to Titch" button as the header, social icons).
 *
 * Menu locations: 'footer' (column 1) and 'footer-2' (column 2). A location
 * with no menu assigned renders nothing.
 */

$cb_locations = get_nav_menu_locations();
$cb_columns   = array(
	'footer'   => array(
		'class'   => 'footer-col--services',
		'heading' => __( 'Services', 'cb-titch2026' ),
	),
	'footer-2' => array(
		'class'   => 'footer-col--about',
		'heading' => __( 'About', 'cb-titch2026' ),
	),
);

$cb_cta_slug = cb_titch2026_nav_config()['cta'];
$cb_cta_page = get_page_by_path( $cb_cta_slug );
$cb_cta_url  = $cb_cta_page ? get_permalink( $cb_cta_page ) : home_url( '/' . $cb_cta_slug . '/' );
?>
<footer id="footer">
	<div class="container footer-grid">
		<?php
		foreach ( $cb_columns as $cb_location => $cb_column ) {
			if ( empty( $cb_locations[ $cb_location ] ) ) {
				continue;
			}
			$cb_heading_id = 'footer-heading-' . $cb_location;
			?>
		<nav class="footer-col <?php echo esc_attr( $cb_column['class'] ); ?>" aria-labelledby="<?php echo esc_attr( $cb_heading_id ); ?>">
			<h2 class="footer-heading" id="<?php echo esc_attr( $cb_heading_id ); ?>"><?php echo esc_html( $cb_column['heading'] ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => $cb_location,
					'menu_class'     => 'footer-menu',
					'container'      => false,
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		</nav>
			<?php
		}
		?>

		<div class="footer-col footer-col--contact">
			<h2 class="footer-heading"><?php esc_html_e( 'Contact', 'cb-titch2026' ); ?></h2>
			<?php
			$cb_email = do_shortcode( '[contact_email]' );
			$cb_phone = do_shortcode( '[contact_phone]' );
			if ( $cb_email || $cb_phone ) {
				echo '<ul class="footer-contact">';
				echo $cb_email ? '<li>' . $cb_email . '</li>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode output is escaped at source.
				echo $cb_phone ? '<li>' . $cb_phone . '</li>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode output is escaped at source.
				echo '</ul>';
			}
			?>
			<a class="nav-cta footer-cta" href="<?php echo esc_url( $cb_cta_url ); ?>">
				<span><?php esc_html_e( 'Talk to Titch', 'cb-titch2026' ); ?></span>
				<?php echo cb_titch2026_cta_bubble(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme-owned SVG markup. ?>
			</a>
			<?php echo do_shortcode( '[social_icons class="footer-social"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode output is escaped at source. ?>
		</div>
	</div>

	<div id="colophon">
		<div class="container footer-colophon">
			<a class="footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/img/titch-logo.svg' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="268" height="66">
			</a>
			<p>
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>
				<a class="cb" href="https://www.chillibyte.co.uk/" rel="nofollow noopener" target="_blank" title="Website by Chillibyte">
					<img src="<?php echo esc_url( get_theme_file_uri( 'img/cb.png' ) ); ?>" alt="Website by Chillibyte" width="33" height="16" loading="lazy">
				</a>
			</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
