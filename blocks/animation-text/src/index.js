import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks } from '@wordpress/block-editor';
import Edit from './edit';
import metadata from '../block.json';

registerBlockType( metadata.name, {
	edit: Edit,
	// The content field is inner blocks; everything else renders in render.php.
	save: () => <InnerBlocks.Content />,
} );
