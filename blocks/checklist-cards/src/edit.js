import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl, TextareaControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import RepeaterField from '../../_shared/RepeaterField';
import SpacingControls from '../../_shared/SpacingControls';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { title, intro, cards } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-titch2026-editor-block' } );

	return (
		<>
			<SpacingControls attributes={ attributes } setAttributes={ setAttributes } />
			<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Checklist Cards" textDomain="cb-titch2026">
				<TextControl
					label={ __( 'Title', 'cb-titch2026' ) }
					help={ __( 'Wrap words in *asterisks* to highlight them.', 'cb-titch2026' ) }
					value={ title }
					onChange={ ( value ) => setAttributes( { title: value } ) }
				/>
				<TextareaControl
					label={ __( 'Intro', 'cb-titch2026' ) }
					value={ intro }
					onChange={ ( value ) => setAttributes( { intro: value } ) }
				/>
				<RepeaterField
					label={ __( 'Cards', 'cb-titch2026' ) }
					layout="column"
					value={ cards }
					onChange={ ( value ) => setAttributes( { cards: value } ) }
					emptyRow={ { title: '', list: '' } }
					fields={ [
						{ name: 'title', label: __( 'Title', 'cb-titch2026' ), type: 'text' },
						{
							name: 'list',
							label: __( 'Checklist', 'cb-titch2026' ),
							type: 'textarea',
							help: __( 'One item per line. Each line becomes a check-marked bullet.', 'cb-titch2026' ),
						},
					] }
				/>
			</EditorBlockShell>
		</>
	);
}
