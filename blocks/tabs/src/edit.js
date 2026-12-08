import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { TextControl, ToggleControl, PanelBody } from '@wordpress/components';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import RepeaterField from '../../_shared/RepeaterField';
import { animationOptions, colourOptions } from '../../_shared/svgOptions';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { title, tabs, paddingTop, paddingBottom } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-titch2026-editor-block' } );

	return (
		<>
		<InspectorControls>
			<PanelBody title={ __( 'Spacing', 'cb-titch2026' ) }>
				<ToggleControl
					label={ __( 'Top padding', 'cb-titch2026' ) }
					checked={ paddingTop }
					onChange={ ( value ) => setAttributes( { paddingTop: value } ) }
				/>
				<ToggleControl
					label={ __( 'Bottom padding', 'cb-titch2026' ) }
					checked={ paddingBottom }
					onChange={ ( value ) => setAttributes( { paddingBottom: value } ) }
				/>
			</PanelBody>
		</InspectorControls>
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
