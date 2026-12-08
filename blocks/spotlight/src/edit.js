import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl, TextareaControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { title, body, items } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-titch2026-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Spotlight" textDomain="cb-titch2026">
			<TextControl
				label={ __( 'Title', 'cb-titch2026' ) }
				value={ title }
				onChange={ ( value ) => setAttributes( { title: value } ) }
			/>
			<TextareaControl
				label={ __( 'Body', 'cb-titch2026' ) }
				value={ body }
				onChange={ ( value ) => setAttributes( { body: value } ) }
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
