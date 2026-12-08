import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import EditorBlockShell from '../../_shared/EditorBlockShell';
import RepeaterField from '../../_shared/RepeaterField';
import SpacingControls from '../../_shared/SpacingControls';
import { animationOptions } from '../../_shared/svgOptions';

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { services } = attributes;
	const blockProps = useBlockProps( { className: 'container cb-titch2026-editor-block' } );

	return (
		<>
			<SpacingControls attributes={ attributes } setAttributes={ setAttributes } />
			<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Service Index" textDomain="cb-titch2026">
				<RepeaterField
					label={ __( 'Services', 'cb-titch2026' ) }
					layout="column"
					value={ services }
					onChange={ ( value ) => setAttributes( { services: value } ) }
					emptyRow={ { animation: '', cta: '', ctaText: '' } }
					fields={ [
						{ name: 'animation', label: __( 'Icon', 'cb-titch2026' ), type: 'select', options: animationOptions() },
						{ name: 'cta', label: __( 'Service', 'cb-titch2026' ), type: 'link' },
					] }
				/>
			</EditorBlockShell>
		</>
	);
}
