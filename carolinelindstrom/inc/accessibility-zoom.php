<?php
/* --------------------------------------------------
 * ------------------- A11Y ZOOM --------------------
 * -------------------------------------------------- */

/*
The zoom test in "Zoomtestning" on "Tillgänglighet": a small browser window
with an example page, and sliders for the window's width, the text size,
the letter spacing and the line height. Caroline puts it in the content
with a Shortcode block: [a11y-zoomtest].
Markup: template-parts/accessibility/zoom.php. Styles:
components/a11y-zoom.css. The sliders work through assets/js/a11y-zoom.js,
which is loaded only where the shortcode is. Without JavaScript the example
page shows as it is, without sliders.
Decision: docs/decisions/0022-a11y-zoom.md.
*/

/*
The sliders: name => label, min, max, step, start value, and a hint below
(empty for none). The window's start width is the widest that fits, set by
the script; 560 px is the widest it can be made
*/
function clind_zoom_fields() {
	return array(
		'vw' => array( __( 'Fönsterbredd', 'carolinelindstrom' ), 240, 560, 10, 560, __( 'Smalare fönster = samma sak som att zooma in.', 'carolinelindstrom' ) ),
		'fs' => array( __( 'Textstorlek', 'carolinelindstrom' ), 12, 32, 1, 16, __( 'WCAG 1.4.4: texten ska kunna förstoras till 200 % utan att något försvinner.', 'carolinelindstrom' ) ),
		'ls' => array( __( 'Bokstavsavstånd', 'carolinelindstrom' ), 0, 0.2, 0.01, 0, __( 'WCAG 1.4.12: sidan ska klara minst 0,12 em.', 'carolinelindstrom' ) ),
		'lh' => array( __( 'Radavstånd', 'carolinelindstrom' ), 1, 2.4, 0.1, 1.4, __( 'WCAG 1.4.12: sidan ska klara minst 1,5.', 'carolinelindstrom' ) ),
	);
}

/* A slider's value as it is shown: "560 px", "100 %", "0,12 em", "1,4" (same as a11y-zoom.js) */
function clind_zoom_format( $name, $value ) {
	switch ( $name ) {
		case 'vw':
			return $value . ' px';
		case 'fs':
			return round( $value / 16 * 100 ) . ' %';
		case 'ls':
			return str_replace( '.', ',', (string) round( $value, 2 ) ) . ' em';
		default:
			return number_format( $value, 1, ',', '' );
	}
}

function clind_zoom_shortcode() {
	wp_enqueue_script(
		'clind-a11y-zoom',
		get_template_directory_uri() . '/assets/js/a11y-zoom.js',
		array(),
		clind_asset_version( 'assets/js/a11y-zoom.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	ob_start();
	get_template_part(
		'template-parts/accessibility/zoom',
		null,
		array(
			'id'     => wp_unique_id( 'a11y-zoom-' ),
			'fields' => clind_zoom_fields(),
		)
	);
	return ob_get_clean();
}
add_shortcode( 'a11y-zoomtest', 'clind_zoom_shortcode' );
