import { __ } from '@wordpress/i18n';
import { useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import { TextControl, SelectControl, ToggleControl } from '@wordpress/components';
import SiteUrlInput from '../../_shared/SiteUrlInput';
import SpacingControls from '../../_shared/SpacingControls';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { title, ctaText, ctaUrl, ctaStyle, stitch } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-titch2026-editor-block' } );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'cb-titch2026-editor-field__control cb-titch2026-inner-content' },
		{
			allowedBlocks: [ 'core/paragraph', 'core/list', 'core/heading', 'core/spacer' ],
			template: [ [ 'core/paragraph' ] ],
			templateLock: false,
		}
	);

	return (
		<>
		<SpacingControls attributes={ attributes } setAttributes={ setAttributes } />
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Title Text" textDomain="cb-titch2026">
			<TextControl
				label={ __( 'Title', 'cb-titch2026' ) }
				help={ __( 'Wrap words in *asterisks* to highlight them in pink.', 'cb-titch2026' ) }
				value={ title }
				onChange={ ( value ) => setAttributes( { title: value } ) }
			/>
			<div className="cb-titch2026-editor-field">
				<label className="cb-titch2026-editor-field__label">{ __( 'Content', 'cb-titch2026' ) }</label>
				<div { ...innerBlocksProps } />
			</div>
			<div className="cb-titch2026-editor-row">
				<TextControl
					label={ __( 'CTA Text', 'cb-titch2026' ) }
					help={ __( 'Wrap words in *asterisks* to highlight them.', 'cb-titch2026' ) }
					value={ ctaText }
					onChange={ ( value ) => setAttributes( { ctaText: value } ) }
				/>
				<div className="cb-titch2026-editor-field">
					<label className="cb-titch2026-editor-field__label">{ __( 'CTA URL', 'cb-titch2026' ) }</label>
					<SiteUrlInput
						value={ ctaUrl || '' }
						onChange={ ( value ) => setAttributes( { ctaUrl: value } ) }
					/>
				</div>
			</div>
			<SelectControl
				label={ __( 'CTA Style', 'cb-titch2026' ) }
				value={ ctaStyle }
				options={ [
					{ label: __( 'Lime', 'cb-titch2026' ), value: 'lime' },
					{ label: __( 'Pink', 'cb-titch2026' ), value: 'pink' },
					{ label: __( 'Outline', 'cb-titch2026' ), value: 'outline' },
					{ label: __( 'Contact', 'cb-titch2026' ), value: 'contact' },
				] }
				onChange={ ( value ) => setAttributes( { ctaStyle: value } ) }
			/>
			<ToggleControl
				label={ __( 'Stitch line', 'cb-titch2026' ) }
				help={ __( 'A dotted line that draws across the block when it scrolls into view.', 'cb-titch2026' ) }
				checked={ stitch }
				onChange={ ( value ) => setAttributes( { stitch: value } ) }
			/>
		</EditorBlockShell>
		</>
	);
}
