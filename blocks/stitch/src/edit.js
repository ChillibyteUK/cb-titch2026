import { __ } from '@wordpress/i18n';
import { useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import { TextControl } from '@wordpress/components';
import SiteUrlInput from '../../_shared/SiteUrlInput';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { circle1, circle2, circle3, title, ctaText, ctaUrl } = attributes;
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
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Stitch" textDomain="cb-titch2026">
			<div className="cb-titch2026-editor-row cb-titch2026-editor-row--thirds">
				<TextControl
					label={ __( 'Circle 1 (lime outline)', 'cb-titch2026' ) }
					value={ circle1 }
					onChange={ ( value ) => setAttributes( { circle1: value } ) }
				/>
				<TextControl
					label={ __( 'Circle 2 (pink)', 'cb-titch2026' ) }
					value={ circle2 }
					onChange={ ( value ) => setAttributes( { circle2: value } ) }
				/>
				<TextControl
					label={ __( 'Circle 3 (navy)', 'cb-titch2026' ) }
					value={ circle3 }
					onChange={ ( value ) => setAttributes( { circle3: value } ) }
				/>
			</div>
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
					label={ __( 'Button Text', 'cb-titch2026' ) }
					help={ __( 'Wrap words in *asterisks* to highlight them.', 'cb-titch2026' ) }
					value={ ctaText }
					onChange={ ( value ) => setAttributes( { ctaText: value } ) }
				/>
				<div className="cb-titch2026-editor-field">
					<label className="cb-titch2026-editor-field__label">{ __( 'Button URL', 'cb-titch2026' ) }</label>
					<SiteUrlInput value={ ctaUrl || '' } onChange={ ( value ) => setAttributes( { ctaUrl: value } ) } />
				</div>
			</div>
		</EditorBlockShell>
	);
}
