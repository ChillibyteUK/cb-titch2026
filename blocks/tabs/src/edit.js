import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl } from '@wordpress/components';
import SpacingControls from '../../_shared/SpacingControls';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import RepeaterField from '../../_shared/RepeaterField';
import { animationOptions, colourOptions } from '../../_shared/svgOptions';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { title, tabs } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-titch2026-editor-block' } );

	return (
		<>
		<SpacingControls attributes={ attributes } setAttributes={ setAttributes } />
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Tabs" textDomain="cb-titch2026">
			<TextControl
				label={ __( 'Title (optional)', 'cb-titch2026' ) }
				value={ title }
				onChange={ ( value ) => setAttributes( { title: value } ) }
			/>
			<RepeaterField
				label={ __( 'Tabs', 'cb-titch2026' ) }
				layout="column"
				value={ tabs }
				onChange={ ( value ) => setAttributes( { tabs: value } ) }
				emptyRow={ { label: '', content: '', cta: '', ctaText: '', animation: '', bg: 'navy' } }
				fields={ [
					{ name: 'label', label: __( 'Tab title', 'cb-titch2026' ), type: 'text' },
					{ name: 'content', label: __( 'Content', 'cb-titch2026' ), type: 'textarea' },
					{ name: 'cta', label: __( 'Link', 'cb-titch2026' ), type: 'link' },
					{ name: 'animation', label: __( 'Animation', 'cb-titch2026' ), type: 'select', options: animationOptions() },
					{ name: 'bg', label: __( 'Background colour', 'cb-titch2026' ), type: 'select', inline: true, options: colourOptions() },
				] }
			/>
		</EditorBlockShell>
		</>
	);
}
