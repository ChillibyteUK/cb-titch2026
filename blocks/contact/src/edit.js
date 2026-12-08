import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl, SelectControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { formId, formTitle } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-titch2026-editor-block' } );
	const forms = window.cbTitch2026Forms || [];

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Contact" textDomain="cb-titch2026">
			<SelectControl
				label={ __( 'Contact Form 7 form', 'cb-titch2026' ) }
				help={ __( 'The contact details and social icons come from Site-Wide Settings.', 'cb-titch2026' ) }
				value={ formId }
				options={ [
					{ label: __( 'None', 'cb-titch2026' ), value: 0 },
					...forms.map( ( form ) => ( { label: form.title, value: form.id } ) ),
				] }
				onChange={ ( value ) => setAttributes( { formId: Number( value ) } ) }
			/>
			<TextControl
				label={ __( 'Form title', 'cb-titch2026' ) }
				help={ __( 'Optional heading above the form.', 'cb-titch2026' ) }
				value={ formTitle }
				onChange={ ( value ) => setAttributes( { formTitle: value } ) }
			/>
		</EditorBlockShell>
	);
}
