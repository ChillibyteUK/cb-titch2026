<?php
/**
 * Nav walker: top-level links, with a split link + chevron toggle for items
 * that have a submenu, and a two-zone ("mega") dropdown panel.
 *
 * The dark "feature" card on the left of a dropdown is managed in Site-Wide
 * Settings > Navigation (one row per dropdown, matched on the parent's menu
 * label), so editing it never touches the menu. A dropdown with no row is a
 * plain list. A list item that links to the same place as either of the card's buttons
 * is hidden from the list.
 *
 * The pill button ("Talk to Titch") is the page whose slug is set in
 * cb_titch2026_nav_config(); the menu-item class `nav-cta` also works.
 *
 * A parent item set to a Custom Link of `#` is a toggle only; a parent with a
 * page of its own keeps its link and gets a separate chevron button.
 *
 * Submenus are one level deep. Anything nested deeper is flattened.
 *
 * @package cb-titch2026
 */

defined( 'ABSPATH' ) || exit;

/**
 * Nav configuration kept in code.
 *
 * @return array{cta: string}
 */
function cb_titch2026_nav_config() {
	return apply_filters(
		'cb_titch2026_nav_config',
		array(
			'cta' => 'contact', // Page slug rendered as the pill button.
		)
	);
}

/**
 * The decorative speech bubble on the "Talk to Titch" button (header and
 * footer share it).
 *
 * @return string SVG markup.
 */
function cb_titch2026_cta_bubble() {
	return '<svg class="nav-cta__bubble" width="34" height="28" viewBox="0 0 34 28" aria-hidden="true" focusable="false"><path d="M17 0C7.6 0 0 5.4 0 12.2c0 4.1 2.7 7.7 6.9 9.9-.4 2.3-1.5 4.2-3.1 5.9 3.6-.3 6.6-1.6 8.6-3.2 1.5.3 3 .4 4.6.4 9.4 0 17-5.4 17-12.2S26.4 0 17 0Z" fill="currentColor"/></svg>';
}

/**
 * Page slug a menu item points at, or an empty string for custom links.
 *
 * @param WP_Post $item Menu item.
 * @return string
 */
function cb_titch2026_nav_item_slug( $item ) {
	if ( 'post_type' !== $item->type || ! $item->object_id ) {
		return '';
	}

	return (string) get_post_field( 'post_name', (int) $item->object_id );
}

/**
 * Normalise a label for matching a settings row to a menu parent.
 *
 * @param string $label Menu label or settings value.
 * @return string
 */
function cb_titch2026_nav_label_key( $label ) {
	return strtolower( trim( html_entity_decode( wp_strip_all_tags( (string) $label ), ENT_QUOTES ) ) );
}

/**
 * The Site-Wide Settings feature row for a dropdown, matched on its label.
 *
 * @param string $label The top-level menu item's label.
 * @return array<string, string>|null Row with headline (one line per row), blurb, button, link, button_2, link_2; null if none.
 */
function cb_titch2026_nav_feature_for( $label ) {
	$key = cb_titch2026_nav_label_key( $label );
	if ( '' === $key ) {
		return null;
	}

	foreach ( cb_titch2026_get_repeater_setting( 'nav_features' ) as $row ) {
		if ( cb_titch2026_nav_label_key( $row['dropdown'] ?? '' ) === $key && ( ! empty( $row['headline'] ) || ! empty( $row['blurb'] ) ) ) {
			return $row;
		}
	}

	return null;
}

/**
 * Resolve a link typed into the settings page. A root-relative path such as
 * /services/marketing-management/ is looked up as a page and turned into its
 * real permalink (so it also works where permalinks include /index.php/);
 * anything else is used as typed.
 *
 * @param string $link Link from the settings page.
 * @return string
 */
function cb_titch2026_nav_resolve_link( $link ) {
	$link = trim( (string) $link );
	if ( '' === $link || 0 !== strpos( $link, '/' ) || 0 === strpos( $link, '//' ) ) {
		return $link;
	}

	$page = get_page_by_path( trim( (string) wp_parse_url( $link, PHP_URL_PATH ), '/' ) );

	return $page ? (string) get_permalink( $page ) : home_url( $link );
}

/**
 * Whether two URLs point at the same place (path compare, ignoring a leading
 * /index.php and trailing slashes).
 *
 * @param string $a First URL.
 * @param string $b Second URL.
 * @return bool
 */
function cb_titch2026_nav_same_url( $a, $b ) {
	$path = static function ( $url ) {
		$path = (string) wp_parse_url( trim( (string) $url ), PHP_URL_PATH );
		$path = preg_replace( '#^/index\.php#', '', $path );
		return untrailingslashit( $path );
	};

	$a_path = $path( $a );
	return '' !== $a_path && $a_path === $path( $b );
}

if ( ! class_exists( 'CB_We_Are_Titch_2026_Nav_Walker' ) ) {

	/**
	 * Custom nav walker.
	 */
	class CB_We_Are_Titch_2026_Nav_Walker extends Walker_Nav_Menu {

		/**
		 * Id of the submenu being opened, shared between start_el() (the
		 * toggle's aria-controls) and start_lvl() (the panel's id).
		 *
		 * @var string
		 */
		protected $current_submenu_id = '';

		/**
		 * Label of the top-level item whose submenu is being written.
		 *
		 * @var string
		 */
		protected $current_parent_label = '';

		/**
		 * Settings row for the open panel's feature card, if it has one.
		 *
		 * @var array|null
		 */
		protected $feature = null;

		/**
		 * Whether the open panel's list <ul> has been opened yet.
		 *
		 * @var bool
		 */
		protected $list_open = false;

		/**
		 * Ids of items left out of the list (they duplicate the feature button).
		 *
		 * @var array<int, bool>
		 */
		protected $skipped = array();

		/**
		 * Opens a submenu panel and writes its feature card, if configured.
		 *
		 * @param string   $output Passed by reference.
		 * @param int      $depth  Depth of menu item.
		 * @param stdClass $args   Menu args.
		 * @return void
		 */
		public function start_lvl( &$output, $depth = 0, $args = null ) {
			$this->list_open = false;
			$this->feature   = cb_titch2026_nav_feature_for( $this->current_parent_label );
			if ( $this->feature ) {
				$this->feature['link']   = cb_titch2026_nav_resolve_link( $this->feature['link'] ?? '' );
				$this->feature['link_2'] = cb_titch2026_nav_resolve_link( $this->feature['link_2'] ?? '' );
			}
			$output         .= '<div class="dropdown-menu" id="' . esc_attr( $this->current_submenu_id ) . '">';

			if ( $this->feature ) {
				$row     = $this->feature;
				$output .= '<div class="mega__feature"><div class="mega__card">';
				// One headline line per line of text typed in the settings.
				$lines = array_filter( array_map( 'trim', preg_split( '/\R/', (string) ( $row['headline'] ?? '' ) ) ) );
				if ( $lines ) {
					$output .= '<p class="mega__headline">';
					foreach ( $lines as $line ) {
						$output .= '<span class="mega__headline-line">' . esc_html( $line ) . '</span>';
					}
					$output .= '</p>';
				}
				if ( ! empty( $row['blurb'] ) ) {
					$output .= '<p class="mega__blurb">' . esc_html( $row['blurb'] ) . '</p>';
				}

				// Style per button: solid, outline, or automatic (blank).
				$buttons = array();
				foreach ( array(
					array( 'button', 'link', 'button_style' ),
					array( 'button_2', 'link_2', 'button_2_style' ),
				) as $pair ) {
					if ( ! empty( $row[ $pair[1] ] ) ) {
						$buttons[] = array(
							'text'  => ! empty( $row[ $pair[0] ] ) ? $row[ $pair[0] ] : __( 'Find out more', 'cb-titch2026' ),
							'href'  => $row[ $pair[1] ],
							'style' => $row[ $pair[2] ] ?? '',
						);
					}
				}
				if ( $buttons ) {
					$output .= '<div class="mega__actions">';
					foreach ( $buttons as $i => $button ) {
						// Automatic: outline for the first of two buttons, solid otherwise.
						$outline = 'outline' === $button['style'] || ( '' === $button['style'] && count( $buttons ) > 1 && 0 === $i );
						$ghost   = $outline ? ' btn--ghost' : '';
						$output .= '<a class="btn btn--pill' . $ghost . '" href="' . esc_url( $button['href'] ) . '">' . esc_html( $button['text'] ) . '</a>';
					}
					$output .= '</div>';
				}
				$output .= '</div></div>';
			}
		}

		/**
		 * Closes the list (if opened) and the panel.
		 *
		 * @param string   $output Passed by reference.
		 * @param int      $depth  Depth of menu item.
		 * @param stdClass $args   Menu args.
		 * @return void
		 */
		public function end_lvl( &$output, $depth = 0, $args = null ) {
			if ( $this->list_open ) {
				$output .= '</ul>';
			}
			$this->list_open = false;
			$this->feature   = null;
			$output         .= '</div>';
		}

		/**
		 * Writes one menu item.
		 *
		 * @param string   $output Passed by reference.
		 * @param WP_Post  $item   Menu item.
		 * @param int      $depth  Depth of menu item.
		 * @param stdClass $args   Menu args.
		 * @param int      $id     Menu item ID.
		 * @return void
		 */
		public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
			$classes      = (array) $item->classes;
			$has_children = in_array( 'menu-item-has-children', $classes, true );
			$is_current   = in_array( 'current-menu-item', $classes, true );
			$in_trail     = $is_current || in_array( 'current-menu-ancestor', $classes, true ) || in_array( 'current-menu-parent', $classes, true );

			if ( $depth > 0 ) {
				$this->start_sub_item( $output, $item, $is_current );
				return;
			}

			$config = cb_titch2026_nav_config();
			$slug   = cb_titch2026_nav_item_slug( $item );
			if ( $slug && $slug === $config['cta'] ) {
				$classes[] = 'nav-cta';
			}
			$is_cta = in_array( 'nav-cta', $classes, true );

			$li_classes = array( 'nav-item' );
			if ( $has_children ) {
				$li_classes[] = 'dropdown';
			}
			if ( $is_cta ) {
				$li_classes[] = 'nav-item--cta';
			}

			$output .= '<li class="' . esc_attr( implode( ' ', $li_classes ) ) . '">';

			$link_classes = array( 'nav-link' );
			if ( $in_trail ) {
				$link_classes[] = 'active';
			}
			if ( $is_cta ) {
				$link_classes[] = 'nav-cta';
			}

			$this->current_parent_label = $item->title;
			$has_url                    = $item->url && '#' !== $item->url;

			if ( ! $has_url ) {
				// A parent with no page of its own: the label itself is the toggle.
				$link_classes[]           = 'nav-link--label';
				$this->current_submenu_id = 'dropdown-' . $item->ID;
				$output                  .= '<button type="button" class="' . esc_attr( implode( ' ', $link_classes ) ) . ' dropdown-toggle" aria-expanded="false" aria-controls="' . esc_attr( $this->current_submenu_id ) . '"><span class="nav-link__label" data-text="' . esc_attr( $item->title ) . '">' . esc_html( $item->title ) . '</span>' . $this->chevron() . '</button>';
				return;
			}

			$output .= '<a class="' . esc_attr( implode( ' ', $link_classes ) ) . '" href="' . esc_url( $item->url ) . '"';
			if ( $is_current ) {
				$output .= ' aria-current="page"';
			}
			$output .= '><span class="nav-link__label" data-text="' . esc_attr( $item->title ) . '">' . esc_html( $item->title ) . '</span>';
			if ( $is_cta ) {
				// Decorative speech bubble, as in the brand's "Talk to Titch" button.
				$output .= cb_titch2026_cta_bubble();
			}
			$output .= '</a>';

			if ( $has_children ) {
				$this->current_submenu_id = 'dropdown-' . $item->ID;
				$output                  .= '<button type="button" class="dropdown-toggle" aria-expanded="false" aria-controls="' . esc_attr( $this->current_submenu_id ) . '">';
				/* translators: %s: menu item label, e.g. "Services". */
				$output .= '<span class="screen-reader-text">' . esc_html( sprintf( __( '%s submenu', 'cb-titch2026' ), $item->title ) ) . '</span>';
				$output .= $this->chevron() . '</button>';
			}
		}

		/**
		 * Writes an item inside a submenu panel's list.
		 *
		 * @param string  $output     Passed by reference.
		 * @param WP_Post $item       Menu item.
		 * @param bool    $is_current Whether this is the current page.
		 * @return void
		 */
		protected function start_sub_item( &$output, $item, $is_current ) {
			// The feature card's buttons already go here; don't list them twice.
			if ( $this->feature && (
				( ! empty( $this->feature['link'] ) && cb_titch2026_nav_same_url( $this->feature['link'], $item->url ) )
				|| ( ! empty( $this->feature['link_2'] ) && cb_titch2026_nav_same_url( $this->feature['link_2'], $item->url ) )
			) ) {
				$this->skipped[ (int) $item->ID ] = true;
				return;
			}

			if ( ! $this->list_open ) {
				$output         .= '<ul class="mega__list">';
				$this->list_open = true;
			}

			$output .= '<li class="mega__item' . ( $is_current ? ' is-current' : '' ) . '"><a href="' . esc_url( $item->url ) . '"' . ( $is_current ? ' aria-current="page"' : '' ) . '>' . esc_html( $item->title ) . '</a>';
		}

		/**
		 * Ends the element output (nothing, for an item left out of the list).
		 *
		 * @param string   $output Passed by reference.
		 * @param WP_Post  $item   Menu item.
		 * @param int      $depth  Depth of menu item.
		 * @param stdClass $args   Menu args.
		 * @return void
		 */
		public function end_el( &$output, $item, $depth = 0, $args = null ) {
			if ( ! empty( $this->skipped[ (int) $item->ID ] ) ) {
				return;
			}
			$output .= '</li>';
		}

		/**
		 * Chevron icon for toggles.
		 *
		 * @return string SVG markup.
		 */
		protected function chevron() {
			return '<svg class="dropdown-toggle__icon" width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path d="M2.5 4.5 6 8l3.5-3.5" /></svg>';
		}
	}
}
