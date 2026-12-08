<?php
/**
 * Register native blocks.
 *
 * @package cb-titch2026
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register every block under blocks/ automatically — each one is a
 * directory containing its own block.json, so nothing needs registering by
 * hand here when add_block.sh scaffolds a new one.
 *
 * @return void
 */
function cb_titch2026_register_blocks() {
	foreach ( glob( get_template_directory() . '/blocks/*/block.json' ) as $block_json ) {
		register_block_type( dirname( $block_json ) );
	}
}
add_action( 'init', 'cb_titch2026_register_blocks' );

/**
 * Tweak block registration for non-theme blocks.
 *
 * Plain-text core blocks get a render_callback that wraps their output in
 * .container. Most page width in this theme comes from blocks building
 * their own .container internally — a bare core/paragraph or core/heading
 * dropped into the_content() would otherwise render edge-to-edge with no
 * container padding.
 *
 * Any remaining non-theme blocks are regrouped into a single Gutenberg
 * inserter category so the editor does not keep WordPress's default bucket
 * names around.
 *
 * @param array  $args Block type args.
 * @param string $name Block type name.
 * @return array
 */
function cb_titch2026_core_block_type_args( $args, $name ) {
	$GLOBALS['cb_titch2026_original_block_categories'][ $name ] = isset( $args['category'] ) ? $args['category'] : '';

	$theme_namespace = 'cb/';
	$wrapped_blocks  = array( 'core/paragraph', 'core/heading', 'core/list', 'core/separator', 'core/buttons' );

	// Blocks editors expect in their natural categories — exempt from the
	// Gutenberg-bucket regrouping below so they stay findable. core/quote
	// lives under Text; burying it in the generic pile made editors conclude
	// it was unavailable.
	$keep_native_category = array( 'core/quote' );

	if ( 0 !== strpos( $name, $theme_namespace ) && ! in_array( $name, $keep_native_category, true ) ) {
		$args['category'] = 'gutenberg';
	}

	if ( in_array( $name, $wrapped_blocks, true ) ) {
		$args['render_callback'] = 'cb_titch2026_wrap_block_in_container';
	}

	return $args;
}
add_filter( 'register_block_type_args', 'cb_titch2026_core_block_type_args', 10, 2 );

/**
 * Register a single Gutenberg category for non-theme blocks.
 *
 * @param array $categories Existing block categories.
 * @return array
 */
function cb_titch2026_register_gutenberg_block_category( $categories ) {
	foreach ( $categories as $category ) {
		if ( isset( $category['slug'] ) && 'gutenberg' === $category['slug'] ) {
			return $categories;
		}
	}

	array_unshift(
		$categories,
		array(
			'slug'  => 'gutenberg',
			'title' => 'Gutenberg',
			'icon'  => null,
		)
	);

	return $categories;
}
add_filter( 'block_categories_all', 'cb_titch2026_register_gutenberg_block_category' );

/**
 * Register the category that this theme's own native blocks (blocks/*) are
 * registered into — see add_block.sh, which scaffolds new blocks with
 * "category": "{text domain}" so they land here rather than in a core
 * bucket like "layout".
 *
 * Named after the theme itself (text domain as slug, theme Name as title)
 * rather than a generic "theme" slug — WordPress core already registers a
 * category with that exact slug for legacy widget blocks, and this theme
 * disallows that whole category as noise (see
 * cb_titch2026_get_disallowed_gutenberg_blocks()), which silently hides
 * every block registered under a colliding "theme" slug too.
 *
 * @param array $categories Existing block categories.
 * @return array
 */
function cb_titch2026_register_theme_block_category( $categories ) {
	$theme = wp_get_theme();
	$slug  = $theme->get( 'TextDomain' );

	foreach ( $categories as $category ) {
		if ( isset( $category['slug'] ) && $slug === $category['slug'] ) {
			return $categories;
		}
	}

	array_unshift(
		$categories,
		array(
			'slug'  => $slug,
			'title' => $theme->get( 'Name' ),
			'icon'  => null,
		)
	);

	return $categories;
}
add_filter( 'block_categories_all', 'cb_titch2026_register_theme_block_category' );

/**
 * Return disallowed Gutenberg blocks for this theme.
 *
 * Keeping the removals under one heading makes future pruning easier than
 * mirroring WordPress's own category layout.
 *
 * @return array<string, array<string>>
 */
function cb_titch2026_get_disallowed_gutenberg_blocks() {
	return array(
		'categories'        => array(
			'theme',
			'embed',
		),
		'blocks'            => array(
			'core/embed',
			'core/details',
			'core/math',
			'core/preformatted',
			'core/verse',
			'core/audio',
			'core/cover',
			'core/file',
			'core/gallery',
			'core/icon',
			'core/media-text',
			'core/playlist',
			'core/video',
		),
		'prefixes'          => array(
			'core-embed/',
			'yoast/*',
			'yoast-seo/*',
		),
		'widget_exceptions' => array( 'core/html' ),
	);
}

/**
 * Hide unwanted core block groups from the inserter.
 *
 * Those blocks (site title/logo, navigation, query loop, template-part,
 * post-content, comments pieces, embeds, most widgets, Yoast blocks, etc.)
 * come from WordPress core or plugins, not this theme. This skeleton will
 * use its own project-specific theme blocks instead, so leave the generic
 * core theme/embed/widget blocks and Yoast blocks unavailable by default,
 * while still allowing Custom HTML.
 *
 * @param bool|array $allowed_block_types Current allowed block types.
 * @return bool|array
 */
function cb_titch2026_disallow_unwanted_core_blocks( $allowed_block_types ) {
	$registered_blocks       = WP_Block_Type_Registry::get_instance()->get_all_registered();
	$disallowed_gutenberg    = cb_titch2026_get_disallowed_gutenberg_blocks();
	$disallowed_blocks = array_keys(
		array_filter(
			$registered_blocks,
			static function ( $block_type, $block_name ) use ( $disallowed_gutenberg ) {
				$original_categories    = isset( $GLOBALS['cb_titch2026_original_block_categories'] ) ? $GLOBALS['cb_titch2026_original_block_categories'] : array();
				$original_category      = isset( $original_categories[ $block_name ] ) ? $original_categories[ $block_name ] : ( isset( $block_type->category ) ? $block_type->category : '' );
				$is_disallowed_category = in_array( $original_category, $disallowed_gutenberg['categories'], true );
				$is_widget_block        = 'widgets' === $original_category && ! in_array( $block_name, $disallowed_gutenberg['widget_exceptions'], true );
				$is_listed_block        = in_array( $block_name, $disallowed_gutenberg['blocks'], true );
				$has_disallowed_prefix  = false;

				foreach ( $disallowed_gutenberg['prefixes'] as $prefix ) {
					$normalized_prefix = rtrim( $prefix, '*' );

					if ( 0 === strpos( $block_name, $normalized_prefix ) ) {
						$has_disallowed_prefix = true;
						break;
					}
				}

				return $is_disallowed_category
					|| $is_widget_block
					|| $is_listed_block
					|| $has_disallowed_prefix;
			}
			,
			ARRAY_FILTER_USE_BOTH
		)
	);

	if ( true === $allowed_block_types ) {
		return array_values( array_diff( array_keys( $registered_blocks ), $disallowed_blocks ) );
	}

	if ( is_array( $allowed_block_types ) ) {
		return array_values( array_diff( $allowed_block_types, $disallowed_blocks ) );
	}

	return $allowed_block_types;
}
add_filter( 'allowed_block_types_all', 'cb_titch2026_disallow_unwanted_core_blocks' );

/**
 * Render callback that wraps a core block's content in .container.
 *
 * Skipped on single blog posts: single.php is expected to nest its content
 * inside its own .container, so per-block wrappers would double up there.
 *
 * @param array  $attributes Block attributes — unused, required by the render_callback signature.
 * @param string $content    Rendered block content.
 * @return string
 */
function cb_titch2026_wrap_block_in_container( $attributes, $content ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found
	if ( is_single() ) {
		return $content;
	}

	return '<div class="container">' . $content . '</div>';
}

/**
 * Is this block empty — nothing visible in it?
 *
 * Containers (columns, groups) are empty when everything inside them is.
 * Custom HTML counts as empty only if it holds no markup at all, so a lone
 * JSON-LD script or shortcode block is kept.
 *
 * @param array $block Parsed block.
 * @return bool
 */
function cb_titch2026_block_is_empty( $block ) {
	$name = $block['blockName'] ?? null;

	if ( null === $name ) {
		return '' === trim( preg_replace( '/(&nbsp;|\s|<br\s*\/?>)+/i', ' ', $block['innerHTML'] ?? '' ) );
	}

	if ( in_array( $name, array( 'core/columns', 'core/column', 'core/group' ), true ) ) {
		foreach ( $block['innerBlocks'] as $inner ) {
			if ( ! cb_titch2026_block_is_empty( $inner ) ) {
				return false;
			}
		}
		return true;
	}

	if ( in_array( $name, array( 'core/paragraph', 'core/heading', 'core/list', 'core/spacer' ), true ) ) {
		if ( 'core/list' === $name && ! empty( $block['innerBlocks'] ) ) {
			return false;
		}
		$text = wp_strip_all_tags( $block['innerHTML'] ?? '' );
		return '' === trim( str_replace( array( '&nbsp;', "\xC2\xA0" ), ' ', $text ) );
	}

	if ( 'core/html' === $name ) {
		return '' === trim( $block['innerHTML'] ?? '' );
	}

	return false;
}

/**
 * Drop empty blocks from the end of a page's content on the front end.
 *
 * Editors often leave an empty paragraph or Columns block after the last
 * real block, which renders as a blank stripe above the footer. Filtering at
 * render time means nothing saved is changed and it can't come back.
 *
 * @param string $content Post content before blocks are rendered.
 * @return string
 */
function cb_titch2026_trim_trailing_empty_blocks( $content ) {
	if ( is_admin() || ! has_blocks( $content ) ) {
		return $content;
	}

	$blocks = parse_blocks( $content );

	while ( $blocks ) {
		$last = end( $blocks );
		if ( ! cb_titch2026_block_is_empty( $last ) ) {
			break;
		}
		array_pop( $blocks );
	}

	return serialize_blocks( $blocks );
}
add_filter( 'the_content', 'cb_titch2026_trim_trailing_empty_blocks', 8 );

/**
 * Render a call-to-action link as a button.
 *
 * @param string $text  Link text (falls back to the URL).
 * @param string $url   Link URL; empty returns nothing.
 * @param string $class Extra classes after .btn.
 * @param bool   $blank Open in a new tab.
 * @return string Escaped HTML, or an empty string.
 */
function cb_titch2026_cta( $text, $url, $class = '', $blank = false ) {
	if ( ! $url ) {
		return '';
	}

	return sprintf(
		'<a class="btn %s" href="%s"%s>%s</a>',
		esc_attr( $class ),
		esc_url( $url ),
		$blank ? ' target="_blank" rel="noopener"' : '',
		$text ? cb_titch2026_highlight( $text ) : esc_html( $url )
	);
}

/**
 * Render a styled button: `contact` is the header's "Talk to Titch" button
 * (squared outline with a speech bubble); any other style becomes a
 * `btn--{style}` class on a .btn, styled by the calling block's CSS.
 *
 * @param string $text  Link text (falls back to the URL).
 * @param string $url   Link URL; empty returns nothing.
 * @param string $style contact, or a block-specific style slug (solid, outline, lime...).
 * @return string Escaped HTML, or an empty string.
 */
function cb_titch2026_button( $text, $url, $style = 'solid' ) {
	if ( ! $url ) {
		return '';
	}

	$label = $text ? $text : $url;

	if ( 'contact' === $style ) {
		return sprintf(
			'<a class="nav-cta" href="%s"><span>%s</span>%s</a>',
			esc_url( $url ),
			esc_html( $label ),
			cb_titch2026_cta_bubble()
		);
	}

	return cb_titch2026_cta( $label, $url, 'btn--' . sanitize_html_class( $style ) );
}

/**
 * The "TC" from the Titch logo, as an SVG symbol for the hero pattern.
 * Printed once per page; tiles reference it with <use href="#cb-tc">.
 *
 * @return string SVG markup (empty after the first call).
 */
function cb_titch2026_tc_symbol() {
	static $printed = false;

	if ( $printed ) {
		return '';
	}
	$printed = true;

	return '<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false"><symbol id="cb-tc" viewBox="79 0 127 67"><path d="M204.8673,31.3988c-.1484-.1356-.3463-.2062-.5658-.209l-20.6717.2288c-.2134,0-.4174.0819-.5597.2204-.1484.1412-.2287.3277-.2256.5226.1082,5.7182-1.7253,9.1564-6.128,11.4928-2.8351,1.5087-5.9424,1.777-8.9754.7854-3.0362-.9916-5.7941-3.2433-7.7635-6.3425l-.0959-.1469c-3.9173-6.1673-2.6094-12.8489,3.1073-15.8888,4.3285-2.2996,8.4622-2.0482,13.3936.8137.1824.1074.405.1413.6184.0932s.3957-.1751.5008-.3475l10.271-16.5922c.2133-.3418.0865-.7797-.2845-.986-7.7665-4.2575-20.1275-7.6929-34.9001.1526-4.3934,2.3308-8.119,5.348-11.0346,8.8541V2.9861c0-.4012-.3586-.7261-.7946-.7261h-60.2497c-.4421,0-.7946.3278-.7946.7261v16.8747c0,.4012.3587.7261.7946.7261h18.4147v42.0527c0,.4011.3587.726.7946.726h21.825c.4421,0,.7946-.3277.7946-.726V20.5869h15.0137c-.6246,1.3081-1.1594,2.6528-1.5799,4.04-2.4858,8.1421-1.1996,16.8069,3.6205,24.3925l.0958.1469c4.9067,7.7212,12.5743,13.0693,21.5838,15.061,2.6342.582,5.3117.8673,7.9892.8673,6.1341,0,12.2589-1.5114,17.7932-4.4496,12.2435-6.4979,18.3776-16.1685,18.2385-28.7348,0-.195-.0897-.3814-.2412-.5114H204.8673Z"/></symbol></svg>';
}

/**
 * Escape a title and turn *asterisked* words into pink highlight spans.
 *
 * @param string $text Raw title text.
 * @return string Escaped HTML.
 */
function cb_titch2026_highlight( $text ) {
	return preg_replace( '/\*(.+?)\*/', '<span class="hl">$1</span>', esc_html( $text ) );
}


/**
 * Theme palette from theme.json, slug => hex.
 *
 * @return array
 */
function cb_titch2026_palette() {
	$palette = array();

	foreach ( (array) wp_get_global_settings( array( 'color', 'palette', 'theme' ) ) as $colour ) {
		$palette[ $colour['slug'] ] = $colour['color'];
	}

	return $palette;
}

/**
 * Relative luminance of a #rrggbb colour (WCAG 2).
 *
 * @param string $hex Colour.
 * @return float
 */
function cb_titch2026_luminance( $hex ) {
	$hex = ltrim( $hex, '#' );
	$rgb = array_map(
		static function ( $c ) {
			$c = hexdec( $c ) / 255;
			return $c <= 0.03928 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 );
		},
		str_split( substr( $hex, 0, 6 ), 2 )
	);

	return 0.2126 * $rgb[0] + 0.7152 * $rgb[1] + 0.0722 * $rgb[2];
}

/**
 * Which text colour reads best on a palette colour: 'dark' backgrounds take
 * cream text, 'light' backgrounds take navy-dark text (whichever has the
 * higher WCAG contrast).
 *
 * @param string $hex Background colour.
 * @return string 'dark' or 'light'.
 */
function cb_titch2026_background_tone( $hex ) {
	$bg    = cb_titch2026_luminance( $hex ) + 0.05;
	$cream = cb_titch2026_luminance( '#f4f6cc' ) + 0.05;
	$ink   = cb_titch2026_luminance( '#001d34' ) + 0.05;

	return ( $cream / $bg ) > ( $bg / $ink ) ? 'dark' : 'light';
}


/**
 * Modifier classes for a block's top/bottom padding toggles (the `paddingTop`
 * and `paddingBottom` attributes, both on by default).
 *
 * @param array  $attributes Block attributes.
 * @param string $base       Block base class, e.g. 'tabs'.
 * @return string Space-led class string, e.g. ' tabs--no-pt tabs--no-pb'.
 */
function cb_titch2026_padding_classes( $attributes, $base ) {
	return ( ( $attributes['paddingTop'] ?? true ) ? '' : " {$base}--no-pt" )
		. ( ( $attributes['paddingBottom'] ?? true ) ? '' : " {$base}--no-pb" );
}
