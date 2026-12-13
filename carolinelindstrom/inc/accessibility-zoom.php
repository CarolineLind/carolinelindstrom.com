<?php
/* --------------------------------------------------
 * ------------------- A11Y ZOOM --------------------
 * -------------------------------------------------- */

/*
The zoom test in "Zoomtestning" on "Tillgänglighet": a small browser window
with a product page in the old or the new template, test modes, sliders for
the window's width and the reading settings, and a status line that says
what ends up outside the screen. Caroline puts it in the content with a
Shortcode block: [a11y-zoomtest].
Markup: template-parts/accessibility/zoom.php. Styles: components/a11y-zoom.css,
a11y-zoom-window.css and a11y-zoom-full.css. The controls work through
assets/js/a11y-zoom.js, which is loaded only where the shortcode is. Without
JavaScript the example page shows in the new template, without controls.
Decisions: docs/decisions/0022-a11y-zoom.md, 0026-a11y-zoom-modes.md,
0027-a11y-zoom-templates.md.
*/

/*
The sliders, in two groups: group => legend, and its sliders as
name => label, min, max, step, start value. The window's start width is the
widest that fits, set by the script; 560 px is the widest it can be made
(in full screen mode as wide as the room there, also the script)
*/
function clind_zoom_groups() {
	return array(
		'screen'  => array(
			'legend' => __( 'Skärm', 'carolinelindstrom' ),
			'fields' => array(
				'vw' => array( __( 'Fönsterbredd', 'carolinelindstrom' ), 240, 560, 10, 560 ),
			),
		),
		'reading' => array(
			'legend' => __( 'Läsinställningar', 'carolinelindstrom' ),
			'fields' => array(
				'fs' => array( __( 'Textstorlek', 'carolinelindstrom' ), 1, 2, 0.1, 1 ),
				'lh' => array( __( 'Radavstånd', 'carolinelindstrom' ), 1, 2.4, 0.1, 1.4 ),
				'ps' => array( __( 'Styckeavstånd', 'carolinelindstrom' ), 0.5, 2.5, 0.1, 0.6 ),
				'ls' => array( __( 'Bokstavsavstånd', 'carolinelindstrom' ), 0, 0.2, 0.01, 0 ),
				'ws' => array( __( 'Ordavstånd', 'carolinelindstrom' ), 0, 0.3, 0.01, 0 ),
			),
		),
	);
}

/* The hint under each slider, or under the whole group for the spacing sliders (key "group") */
function clind_zoom_hints() {
	return array(
		'vw'    => __( 'Ett smalt fönster är samma sak som att zooma in. Vid 320 px ska allt fortfarande gå att läsa utan att scrolla i sidled.', 'carolinelindstrom' ) . ' <span class="a11y-zoom__wcag">WCAG 1.4.10</span>',
		'fs'    => __( 'Den som ser dåligt förstorar texten. Upp till dubbel storlek får inget försvinna.', 'carolinelindstrom' ) . ' <span class="a11y-zoom__wcag">WCAG 1.4.4</span>',
		'group' => __( 'Många med dyslexi läser lättare med mer luft. Sidan ska klara radavstånd 1,5, styckeavstånd 2 em, bokstavsavstånd 0,12 em och ordavstånd 0,16 em – samtidigt.', 'carolinelindstrom' ) . ' <span class="a11y-zoom__wcag">WCAG 1.4.12</span>',
	);
}

/* A slider's value as it is shown: "560 px", "100 %", "1,4", "0,6 em", "0,12 em" (same as a11y-zoom.js) */
function clind_zoom_format( $name, $value ) {
	$comma = function ( $number ) {
		return str_replace( '.', ',', (string) $number );
	};

	switch ( $name ) {
		case 'vw':
			return $value . ' px';
		case 'fs':
			return round( $value * 100 ) . ' %';
		case 'lh':
			return $comma( round( $value, 1 ) );
		default:
			return $comma( round( $value, 2 ) ) . ' em';
	}
}

/* "≈ 229 % zoom": how far a 1 280 px wide screen is zoomed to show the window's width */
function clind_zoom_percent( $width ) {
	return round( 1280 / $width * 100 ) . ' %';
}

/*
The status line's words, for the script (data-zoom-text on the test): what
it says when nothing ends up outside, and when something does, with the
parts' names, and the width slider's spoken value. The script fills in the
placeholders (%d, %s, %1$d and %2$s)
*/
function clind_zoom_texts() {
	return array(
		'okHead'     => __( 'Inget hamnar utanför skärmen.', 'carolinelindstrom' ),
		'okOld'      => __( 'Slå på ett testläge – till exempel 200 % text – och se vad som händer med den gamla mallen.', 'carolinelindstrom' ),
		'okNew'      => __( 'Layouten anpassar sig efter både bredd och textinställningar.', 'carolinelindstrom' ),
		'okNarrow'   => __( 'Menyn har fällts ihop och allt går att läsa även vid 320 px.', 'carolinelindstrom' ),
		/* translators: %d: how many parts end up outside the screen */
		'badHead'    => __( '%d problem:', 'carolinelindstrom' ),
		/* translators: %s: the parts that end up outside, such as "Menyn och köpknappen" */
		'badText'    => __( '%s hamnar utanför skärmen.', 'carolinelindstrom' ),
		'badOld'     => __( 'Byt till nya mallen och se skillnaden.', 'carolinelindstrom' ),
		'and'        => __( 'och', 'carolinelindstrom' ),
		'nav'        => __( 'menyn', 'carolinelindstrom' ),
		'title'      => __( 'produktnamnet', 'carolinelindstrom' ),
		'buy'        => __( 'köpknappen', 'carolinelindstrom' ),
		/* translators: 1: the window's width in pixels, 2: the zoom it matches, such as "229 %" */
		'vwText'     => __( '%1$d pixlar, ungefär %2$s zoom', 'carolinelindstrom' ),
		'previewOld' => __( 'Förhandsvisning av en produktsida i den gamla mallen', 'carolinelindstrom' ),
		'previewNew' => __( 'Förhandsvisning av en produktsida i den nya mallen', 'carolinelindstrom' ),
	);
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
			'groups' => clind_zoom_groups(),
			'hints'  => clind_zoom_hints(),
			'texts'  => clind_zoom_texts(),
		)
	);
	return ob_get_clean();
}
add_shortcode( 'a11y-zoomtest', 'clind_zoom_shortcode' );
