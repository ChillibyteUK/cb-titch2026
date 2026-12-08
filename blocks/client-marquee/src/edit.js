import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import EditorBlockShell from '../../_shared/EditorBlockShell';

export default function Edit( { clientId } ) {
	const blockProps = useBlockProps( { className: 'container cb-titch2026-editor-block' } );

	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title="CB Client Marquee" textDomain="cb-titch2026">
			<p>
				{ __( 'Scrolls the client logos from Site-Wide Settings > Clients. There is nothing to edit here.', 'cb-titch2026' ) }
			</p>
		</EditorBlockShell>
	);
}
