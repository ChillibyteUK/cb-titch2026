<?php
/**
 * Block editor tweaks. Standing per-theme convention for this user — not
 * covered by the lcp-blog-options plugin (which handles comments/tags/emoji
 * site-wide, but not this).
 *
 * @package cb-titch2026
 */

defined( 'ABSPATH' ) || exit;

/**
 * Load the theme's actual compiled stylesheet into the block editor iframe
 * (fonts, colours, every block's real CSS — full parity with the frontend,
 * not a hand-picked subset), plus a small editor-only stylesheet on top
 * that contains top-level blocks to a page-width column instead of
 * full-bleed. add_editor_style() accepts an array — order matters, since
 * css/editor.css references var(--container-max-width), which only
 * resolves because theme.min.css's :root block loads first in the same
 * iframe document. Relies on the 'editor-styles' support already added in
 * inc/setup.php.
 *
 * @return void
 */
function cb_titch2026_add_editor_styles() {
	add_editor_style( array( 'css/theme.min.css', 'css/editor.min.css' ) );
}
add_action( 'after_setup_theme', 'cb_titch2026_add_editor_styles' );

/**
 * Disable the block editor's fullscreen mode by default.
 *
 * @return void
 */
// phpcs:disable
function cb_titch2026_disable_editor_fullscreen_by_default() {
	$script = "jQuery( window ).load(function() { const isFullscreenMode = wp.data.select( 'core/edit-post' ).isFeatureActive( 'fullscreenMode' ); if ( isFullscreenMode ) { wp.data.dispatch( 'core/edit-post' ).toggleFeature( 'fullscreenMode' ); } });";
	wp_add_inline_script( 'wp-blocks', $script );
}
add_action( 'enqueue_block_editor_assets', 'cb_titch2026_disable_editor_fullscreen_by_default' );
// phpcs:enable

/**
 * Suppress the "Welcome to the editor" guide and the pre-publish checks
 * panel (the extra confirmation sidebar shown when you press Publish).
 *
 * Both are per-user preferences stored by core, so this sets them through
 * the preferences/editor stores on every editor load; the user can't
 * switch them back on while the theme is active.
 *
 * @return void
 */
function cb_titch2026_suppress_editor_nags() {
	$script = "wp.domReady( function () {
		wp.data.dispatch( 'core/preferences' ).set( 'core/edit-post', 'welcomeGuide', false );
		wp.data.dispatch( 'core/preferences' ).set( 'core/edit-post', 'welcomeGuideTemplate', false );
		wp.data.dispatch( 'core/editor' ).disablePublishSidebar();
	} );";
	wp_add_inline_script( 'wp-edit-post', $script );
}
add_action( 'enqueue_block_editor_assets', 'cb_titch2026_suppress_editor_nags' );

/**
 * Disable the block inserter's extra Media/Openverse panel.
 *
 * This theme keeps the editor pared back and does not use WordPress's stock
 * remote media suggestions.
 *
 * @param array $settings Block editor settings.
 * @return array
 */
function cb_titch2026_disable_openverse_media_category( $settings ) {
	$settings['enableOpenverseMediaCategory'] = false;

	return $settings;
}
add_filter( 'block_editor_settings_all', 'cb_titch2026_disable_openverse_media_category' );

/**
 * Remove the block directory upsell from the inserter.
 *
 * This keeps clients out of WordPress's install-more-blocks prompt.
 *
 * @return void
 */
function cb_titch2026_disable_block_directory_inserter() {
	remove_action( 'enqueue_block_editor_assets', 'wp_enqueue_editor_block_directory_assets' );
}
add_action( 'after_setup_theme', 'cb_titch2026_disable_block_directory_inserter' );

/**
 * Enqueue the "Lede" RichText format — a components-popover toolbar
 * button (same selection popover as Bold/Italic/Link), not a block
 * attribute. A block-level Font Size control can't give just the first
 * paragraph of a RichText field its own size, only the whole field.
 * Registered globally (not per-block) since it's a RichText-wide utility,
 * matching every other custom format WordPress ships (bold/italic/etc are
 * global too).
 *
 * Not auto-registered by inc/blocks.php's blocks/*\/block.json glob (this
 * folder has no block.json — it's a format, not a block), so it needs its
 * own explicit enqueue here.
 *
 * @return void
 */
function cb_titch2026_enqueue_lede_format() {
	$asset_file = CB_TITCH2026_DIR . '/blocks/_editor-formats/build/index.asset.php';

	if ( ! file_exists( $asset_file ) ) {
		return;
	}

	$asset = require $asset_file;

	wp_enqueue_script(
		'cb-titch2026-editor-formats',
		get_template_directory_uri() . '/blocks/_editor-formats/build/index.js',
		$asset['dependencies'],
		$asset['version'],
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'cb_titch2026_enqueue_lede_format' );

/**
 * Hand the SVG library (img/icons/*.svg) to the block editor as
 * window.cbTitch2026Svgs = { slug: 'Label' }, so blocks can offer an SVG picker.
 *
 * @return void
 */
function cb_titch2026_localize_svg_choices() {
	wp_add_inline_script(
		'wp-blocks',
		'window.cbTitch2026Svgs = ' . wp_json_encode( (object) get_icon_choices() ) . ';',
		'after'
	);
}
add_action( 'enqueue_block_editor_assets', 'cb_titch2026_localize_svg_choices' );

/**
 * Hand the SVG animations (img/animations/*.svg) and the theme.json palette
 * to the block editor, for select fields.
 *
 * @return void
 */
function cb_titch2026_localize_animation_and_colour_choices() {
	$colours = array();
	foreach ( (array) wp_get_global_settings( array( 'color', 'palette', 'theme' ) ) as $colour ) {
		$colours[ $colour['slug'] ] = $colour['name'];
	}

	wp_add_inline_script(
		'wp-blocks',
		'window.cbTitch2026Animations = ' . wp_json_encode( (object) cb_titch2026_animation_choices() ) . ';' .
		'window.cbTitch2026Colours = ' . wp_json_encode( (object) $colours ) . ';',
		'after'
	);
}
add_action( 'enqueue_block_editor_assets', 'cb_titch2026_localize_animation_and_colour_choices' );

/**
 * Hand the Contact Form 7 forms to the block editor as
 * window.cbTitch2026Forms = [ { id, title } ], so CB Contact can offer a
 * picker by form name rather than a bare ID.
 *
 * @return void
 */
function cb_titch2026_localize_forms() {
	$forms = array();

	if ( post_type_exists( 'wpcf7_contact_form' ) ) {
		foreach ( get_posts(
			array(
				'post_type'      => 'wpcf7_contact_form',
				'posts_per_page' => -1,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		) as $form ) {
			$forms[] = array(
				'id'    => $form->ID,
				'title' => $form->post_title,
			);
		}
	}

	wp_add_inline_script( 'wp-blocks', 'window.cbTitch2026Forms = ' . wp_json_encode( $forms ) . ';', 'after' );
}
add_action( 'enqueue_block_editor_assets', 'cb_titch2026_localize_forms' );
