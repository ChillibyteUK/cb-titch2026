import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl, TextareaControl, SelectControl } from '@wordpress/components';
import SiteUrlInput from '../../_shared/SiteUrlInput';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { title, ctaText, ctaUrl, ctaStyle, items } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-titch2026-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Spotlight" textDomain="cb-titch2026">
			<TextControl
				label={ __( 'Title', 'cb-titch2026' ) }
				value={ title }
				onChange={ ( value ) => setAttributes( { title: value } ) }
			/>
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
			<TextareaControl
				label={ __( 'List', 'cb-titch2026' ) }
				help={ __( 'One item per line. Shown large on the right and lit up by the cursor.', 'cb-titch2026' ) }
				rows={ 8 }
				value={ items }
				onChange={ ( value ) => setAttributes( { items: value } ) }
			/>
		</EditorBlockShell>
	);
}
