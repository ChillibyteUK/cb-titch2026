import { __ } from '@wordpress/i18n';
import { useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import { TextControl, SelectControl, ToggleControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import { animationOptions } from '../../_shared/svgOptions';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { animation, title, reverse } = attributes;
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
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Animation Text" textDomain="cb-titch2026">
			<div className="cb-titch2026-editor-row">
				<SelectControl
					label={ __( 'Animation', 'cb-titch2026' ) }
					value={ animation }
					options={ animationOptions() }
					onChange={ ( value ) => setAttributes( { animation: value } ) }
				/>
				<TextControl
					label={ __( 'Title', 'cb-titch2026' ) }
					help={ __( 'Wrap words in *asterisks* to highlight them in pink.', 'cb-titch2026' ) }
					value={ title }
					onChange={ ( value ) => setAttributes( { title: value } ) }
				/>
			</div>
			<div className="cb-titch2026-editor-field">
				<label className="cb-titch2026-editor-field__label">{ __( 'Content', 'cb-titch2026' ) }</label>
				<div { ...innerBlocksProps } />
			</div>
			<ToggleControl
				label={ __( 'Animation on the right', 'cb-titch2026' ) }
				checked={ reverse }
				onChange={ ( value ) => setAttributes( { reverse: value } ) }
			/>
		</EditorBlockShell>
	);
}
