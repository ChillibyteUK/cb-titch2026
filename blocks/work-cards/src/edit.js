import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl } from '@wordpress/components';
import SiteUrlInput from '../../_shared/SiteUrlInput';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { title, count, ctaText, ctaUrl } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-titch2026-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Work Cards" textDomain="cb-titch2026">
			<TextControl
				label={ __( 'Title', 'cb-titch2026' ) }
				value={ title }
				onChange={ ( value ) => setAttributes( { title: value } ) }
			/>
			<TextControl
				type="number"
				label={ __( 'Count', 'cb-titch2026' ) }
				value={ count }
				onChange={ ( value ) => setAttributes( { count: Number( value ) } ) }
			/>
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
		</EditorBlockShell>
	);
}
