<?php
/**
 * [social_icons] shortcode — one <a> + get_icon() per platform that has a
 * URL filled in on Site-Wide Settings' General tab (text="1" adds link text beside each icon) (inc/options.php's
 * options page). Add another platform by adding a matching
 * img/icons/{slug}.svg, a {slug}_url field there, and an entry in
 * $platforms below.
 *
 * @package cb-titch2026
 */

defined( 'ABSPATH' ) || exit;

add_shortcode(
	'social_icons',
	function ( $atts ) {
		$atts = shortcode_atts( array(
				'class' => '',
				'text'  => '',
			), $atts, 'social_icons' );

		$platforms = array(
			'whatsapp' => 'WhatsApp',
			'linkedin' => 'LinkedIn',
		);

		$links = '';
		foreach ( $platforms as $slug => $label ) {
			$url = cb_titch2026_get_setting( $slug . '_url' );
			if ( ! $url ) {
				continue;
			}
			if ( $atts['text'] ) {
				// text="1": the link text sits beside the icon. WhatsApp reads as a call to
				// action; the others show their address without the scheme.
				$text = 'whatsapp' === $slug
					? __( 'Contact us on WhatsApp', 'cb-titch2026' )
					: trim( (string) preg_replace( '#^https?://(www\.)?#i', '', $url ), '/' );

				$links .= '<li><a href="' . esc_url( $url ) . '" target="_blank" rel="nofollow noopener noreferrer">' . get_icon( $slug ) . '<span>' . esc_html( $text ) . '</span></a></li>';
				continue;
			}

			$links .= '<li><a href="' . esc_url( $url ) . '" target="_blank" rel="nofollow noopener noreferrer" aria-label="' . esc_attr( $label ) . '">' . get_icon( $slug ) . '</a></li>';
		}

		if ( ! $links ) {
			return '';
		}

		$classes = trim( 'social-icons ' . sanitize_html_class( $atts['class'] ) );

		return '<nav class="' . esc_attr( $classes ) . '" aria-label="' . esc_attr__( 'Social media', 'cb-titch2026' ) . '"><ul>' . $links . '</ul></nav>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $links built from esc_url()/esc_attr() above plus get_icon()'s already-sanitised theme SVGs.
	}
);
