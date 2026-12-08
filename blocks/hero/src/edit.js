import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl, TextareaControl, SelectControl } from '@wordpress/components';
import SiteUrlInput from '../../_shared/SiteUrlInput';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { heading, intro, ctaText, ctaUrl, ctaStyle } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-titch2026-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Hero" textDomain="cb-titch2026">
			<TextareaControl
				label={ __( 'Heading', 'cb-titch2026' ) }
				rows={ 3 }
				value={ heading }
				onChange={ ( value ) => setAttributes( { heading: value } ) }
			/>
			<TextareaControl
				label={ __( 'Intro', 'cb-titch2026' ) }
				rows={ 4 }
				value={ intro }
				onChange={ ( value ) => setAttributes( { intro: value } ) }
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
					{ label: __( 'Solid', 'cb-titch2026' ), value: 'solid' },
					{ label: __( 'Outline', 'cb-titch2026' ), value: 'outline' },
					{ label: __( 'Contact', 'cb-titch2026' ), value: 'contact' },
				] }
				onChange={ ( value ) => setAttributes( { ctaStyle: value } ) }
			/>
		</EditorBlockShell>
	);
}
