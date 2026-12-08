import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import RepeaterField from '../../_shared/RepeaterField';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { title, logos } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-titch2026-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Marquee" textDomain="cb-titch2026">
			<TextControl
				label={ __( 'Title (optional, also used as the list label)', 'cb-titch2026' ) }
				value={ title }
				onChange={ ( value ) => setAttributes( { title: value } ) }
			/>
			<RepeaterField
				label={ __( 'Logos', 'cb-titch2026' ) }
				value={ logos }
				onChange={ ( value ) => setAttributes( { logos: value } ) }
				emptyRow={ { logo: 0, logoUrl: '', name: '', link: '' } }
				fields={ [
					{ name: 'logo', label: __( 'Logo', 'cb-titch2026' ), type: 'image' },
					{ name: 'name', label: __( 'Name (alt text)', 'cb-titch2026' ), type: 'text' },
					{ name: 'link', label: __( 'Link (optional)', 'cb-titch2026' ), type: 'link' },
				] }
			/>
		</EditorBlockShell>
	);
}
