import { __ } from '@wordpress/i18n';
import { InspectorControls } from '@wordpress/block-editor';
import { ToggleControl, PanelBody } from '@wordpress/components';

/**
 * Sidebar "Spacing" panel: top and bottom padding on/off. Pairs with the
 * `paddingTop` / `paddingBottom` boolean attributes (default true) and the
 * `cb_titch2026_padding_classes()` helper in the block's render.php.
 *
 * @param {Object}   props
 * @param {Object}   props.attributes    Block attributes.
 * @param {Function} props.setAttributes Block setAttributes.
 */
export default function SpacingControls( { attributes, setAttributes } ) {
	return (
		<InspectorControls>
			<PanelBody title={ __( 'Spacing', 'cb-titch2026' ) }>
				<ToggleControl
					label={ __( 'Top padding', 'cb-titch2026' ) }
					checked={ attributes.paddingTop }
					onChange={ ( value ) => setAttributes( { paddingTop: value } ) }
				/>
				<ToggleControl
					label={ __( 'Bottom padding', 'cb-titch2026' ) }
					checked={ attributes.paddingBottom }
					onChange={ ( value ) => setAttributes( { paddingBottom: value } ) }
				/>
			</PanelBody>
		</InspectorControls>
	);
}
