import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import RepeaterField from '../../_shared/RepeaterField';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { title, cards } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-titch2026-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Cards" textDomain="cb-titch2026">
			<TextControl
				label={ __( 'Title (optional)', 'cb-titch2026' ) }
				help={ __( 'Wrap words in *asterisks* to highlight them.', 'cb-titch2026' ) }
				value={ title }
				onChange={ ( value ) => setAttributes( { title: value } ) }
			/>
			<RepeaterField
				label={ __( 'Cards', 'cb-titch2026' ) }
				value={ cards }
				onChange={ ( value ) => setAttributes( { cards: value } ) }
				emptyRow={ { title: '', text: '' } }
				fields={ [
					{ name: 'title', label: __( 'Title', 'cb-titch2026' ), type: 'text' },
					{ name: 'text', label: __( 'Text', 'cb-titch2026' ), type: 'textarea' },
				] }
			/>
		</EditorBlockShell>
	);
}
