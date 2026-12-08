import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl, TextareaControl } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import PostTypeMultiPicker from '../../_shared/PostTypeMultiPicker';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { title, intro, posts } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-titch2026-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Case Studies" textDomain="cb-titch2026">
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
			<PostTypeMultiPicker
				label={ __( 'Add a case study', 'cb-titch2026' ) }
				postType="work"
				value={ posts }
				onChange={ ( value ) => setAttributes( { posts: value } ) }
				help={ __( 'Shown in the order listed here.', 'cb-titch2026' ) }
			/>
		</EditorBlockShell>
	);
}
