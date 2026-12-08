<?php
/**
 * Block template for Tabs.
 *
 * @package cb-titch2026
 */

defined( 'ABSPATH' ) || exit;

$title = $attributes['title'] ?? '';
$tabs  = array_values(
	array_filter(
		$attributes['tabs'] ?? array(),
		static function ( $tab ) {
			return ! empty( $tab['label'] );
		}
	)
);

if ( ! $tabs ) {
	return;
}

$palette = cb_titch2026_palette();

// Each tab carries its panel's colours: the selected tab takes the panel's fill.
foreach ( $tabs as $i => $tab ) {
	$bg                = isset( $palette[ $tab['bg'] ?? '' ] ) ? $tab['bg'] : 'navy';
	$tabs[ $i ]['bg']  = $bg;
	$tabs[ $i ]['tone'] = cb_titch2026_background_tone( $palette[ $bg ] );
	$tabs[ $i ]['vars'] = sprintf(
		'--panel-bg:var(--col-%s);--panel-fg:var(--col-%s);',
		$bg,
		'dark' === $tabs[ $i ]['tone'] ? 'cream' : 'navy-dark'
	);
}

$uid                = wp_unique_id( 'tabs-' );
$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class' => trim(
			'tabs'
			. ( ( $attributes['paddingTop'] ?? true ) ? '' : ' tabs--no-pt' )
			. ( ( $attributes['paddingBottom'] ?? true ) ? '' : ' tabs--no-pb' )
		),
	)
);
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container">
		<?php if ( $title ) { ?>
			<h2 class="tabs__title"><?php echo esc_html( $title ); ?></h2>
		<?php } ?>
		<?php
		$tab_ids = array();
		foreach ( $tabs as $i => $tab ) {
			$tab_ids[] = "{$uid}-tab-{$i}";
		}
		?>
		<?php // Empty on purpose: it owns the tab buttons (aria-owns) so the tab pattern is valid while the buttons sit beside their panels. Hidden on narrow screens, where the block is an accordion. ?>
		<div class="tabs__list" role="tablist" aria-label="<?php echo esc_attr( $title ? $title : __( 'Tabs', 'cb-titch2026' ) ); ?>" aria-owns="<?php echo esc_attr( implode( ' ', $tab_ids ) ); ?>"></div>
		<div class="tabs__items" style="--n: <?php echo count( $tabs ); ?>">
			<?php foreach ( $tabs as $i => $tab ) { ?>
				<button type="button" role="tab" class="tabs__tab" id="<?php echo esc_attr( "{$uid}-tab-{$i}" ); ?>" aria-controls="<?php echo esc_attr( "{$uid}-panel-{$i}" ); ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" style="<?php echo esc_attr( $tab['vars'] . '--r:' . ( $i + 1 ) . ';' ); ?>"<?php echo 0 === $i ? '' : ' tabindex="-1"'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php echo esc_html( $tab['label'] ); ?>
				</button>
				<div class="tabs__panel is-<?php echo esc_attr( $tab['tone'] ); ?>" style="<?php echo esc_attr( $tab['vars'] ); ?>" role="tabpanel" id="<?php echo esc_attr( "{$uid}-panel-{$i}" ); ?>" aria-labelledby="<?php echo esc_attr( "{$uid}-tab-{$i}" ); ?>" tabindex="0"<?php echo 0 === $i ? '' : ' hidden'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<div class="tabs__text">
						<?php if ( ! empty( $tab['content'] ) ) { ?>
							<?php echo wp_kses_post( wpautop( $tab['content'] ) ); ?>
						<?php } ?>
						<?php echo cb_titch2026_cta( $tab['ctaText'] ?? '', $tab['cta'] ?? '', 'tabs__link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
					</div>
					<?php if ( ! empty( $tab['animation'] ) ) { ?>
						<div class="tabs__visual" aria-hidden="true"><?php echo cb_titch2026_animation( $tab['animation'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme-owned SVG file. ?></div>
					<?php } ?>
				</div>
			<?php } ?>
		</div>
	</div>
</section>
