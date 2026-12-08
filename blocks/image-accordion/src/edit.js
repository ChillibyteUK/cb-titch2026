import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl, SelectControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import RepeaterField from '../../_shared/RepeaterField';
import { animationOptions } from '../../_shared/svgOptions';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { title, animation, items } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-titch2026-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Image Accordion" textDomain="cb-titch2026">
			<div className="cb-titch2026-editor-row">
				<TextControl
					label={ __( 'Title', 'cb-titch2026' ) }
					help={ __( 'Wrap words in *asterisks* to highlight them.', 'cb-titch2026' ) }
					value={ title }
					onChange={ ( value ) => setAttributes( { title: value } ) }
				/>
				<SelectControl
					label={ __( 'Animation', 'cb-titch2026' ) }
					value={ animation }
					options={ animationOptions() }
					onChange={ ( value ) => setAttributes( { animation: value } ) }
				/>
			</div>
			<RepeaterField
				label={ __( 'Items', 'cb-titch2026' ) }
				layout="column"
				value={ items }
				onChange={ ( value ) => setAttributes( { items: value } ) }
				emptyRow={ { title: '', content: '' } }
				fields={ [
					{ name: 'title', label: __( 'Heading', 'cb-titch2026' ), type: 'text' },
					{ name: 'content', label: __( 'Content', 'cb-titch2026' ), type: 'richtext' },
				] }
			/>
		</EditorBlockShell>
	);
}
