import { __ } from '@wordpress/i18n';

/**
 * Options for an SVG picker, built from the theme's img/icons/ folder
 * (localised into window.cbTitch2026Svgs by inc/editor.php).
 *
 * @return {Object[]} [ { label, value } ], with a leading "None".
 */
export default function svgOptions() {
	const svgs = window.cbTitch2026Svgs || {};
	return [
		{ label: __( 'None', 'cb-titch2026' ), value: '' },
		...Object.entries( svgs ).map( ( [ value, label ] ) => ( { label, value } ) ),
	];
}

/**
 * Options for an SVG-animation picker (theme img/animations/*.svg).
 *
 * @return {Object[]} [ { label, value } ], with a leading "None".
 */
export function animationOptions() {
	const animations = window.cbTitch2026Animations || {};
	return [
		{ label: __( 'None', 'cb-titch2026' ), value: '' },
		...Object.entries( animations ).map( ( [ value, label ] ) => ( { label, value } ) ),
	];
}

/**
 * Options for a colour picker, from the theme.json palette.
 *
 * @return {Object[]} [ { label, value: slug } ]
 */
export function colourOptions() {
	const colours = window.cbTitch2026Colours || {};
	return Object.entries( colours ).map( ( [ value, label ] ) => ( { label, value } ) );
}
