import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import SpacingControls from '../../_shared/SpacingControls';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import RepeaterField from '../../_shared/RepeaterField';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { items } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-titch2026-editor-block' } );

	return (
		<>
		<SpacingControls attributes={ attributes } setAttributes={ setAttributes } />
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Icon Cards" textDomain="cb-titch2026">
			<RepeaterField
				label={ __( 'Cards', 'cb-titch2026' ) }
				layout="column"
				value={ items }
				onChange={ ( value ) => setAttributes( { items: value } ) }
				emptyRow={ { icon: 0, iconUrl: '', title: '', intro: '' } }
				fields={ [
					{ name: 'icon', label: __( 'Icon', 'cb-titch2026' ), type: 'image' },
					{ name: 'title', label: __( 'Title', 'cb-titch2026' ), type: 'text' },
					{ name: 'intro', label: __( 'Intro', 'cb-titch2026' ), type: 'text' },
				] }
			/>
		</EditorBlockShell>
		</>
	);
}
