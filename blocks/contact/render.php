<?php
/**
 * Block template for Contact: contact details and social icons (from
 * Site-Wide Settings) on the left, a Contact Form 7 form on the right.
 *
 * @package cb-titch2026
 */

defined( 'ABSPATH' ) || exit;

$form_id    = (int) ( $attributes['formId'] ?? 0 );
$form_title = $attributes['formTitle'] ?? '';
$details    = cb_titch2026_contact_list();
$social     = do_shortcode( '[social_icons class="contact__social" text="1"]' );
$form       = $form_id ? do_shortcode( '[contact-form-7 id="' . $form_id . '"]' ) : '';

if ( ! $details && ! $social && ! $form ) {
	return;
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'contact' ) );
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container contact__inner">
		<div class="contact__details">
			<?php echo $details; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped shortcodes and theme-owned SVGs. ?>
			<?php echo $social; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode output is escaped at source. ?>
		</div>
		<?php if ( $form ) { ?>
			<div class="contact__form">
				<?php if ( $form_title ) { ?>
					<h2 class="contact__title"><?php echo cb_titch2026_highlight( $form_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></h2>
				<?php } ?>
				<?php echo $form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Contact Form 7 output. ?>
			</div>
		<?php } ?>
	</div>
</section>
