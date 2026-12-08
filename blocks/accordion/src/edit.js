import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl } from '@wordpress/components';
import SiteUrlInput from '../../_shared/SiteUrlInput';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import RepeaterField from '../../_shared/RepeaterField';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { title, ctaText, ctaUrl, items } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-titch2026-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Accordion" textDomain="cb-titch2026">
			<TextControl
				label={ __( 'Title', 'cb-titch2026' ) }
				help={ __( 'Wrap words in *asterisks* to highlight them in pink.', 'cb-titch2026' ) }
				value={ title }
				onChange={ ( value ) => setAttributes( { title: value } ) }
			/>
			<div className="cb-titch2026-editor-row">
				<TextControl
					label={ __( 'Button Text', 'cb-titch2026' ) }
					help={ __( 'Wrap words in *asterisks* to highlight them.', 'cb-titch2026' ) }
					value={ ctaText }
					onChange={ ( value ) => setAttributes( { ctaText: value } ) }
				/>
				<div className="cb-titch2026-editor-field">
					<label className="cb-titch2026-editor-field__label">{ __( 'Button URL', 'cb-titch2026' ) }</label>
					<SiteUrlInput
						value={ ctaUrl || '' }
						onChange={ ( value ) => setAttributes( { ctaUrl: value } ) }
					/>
				</div>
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
