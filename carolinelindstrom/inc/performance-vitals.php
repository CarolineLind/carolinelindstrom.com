<?php
/* --------------------------------------------------
 * ----------------- PERF VITALS --------------------
 * -------------------------------------------------- */

/*
The Core Web Vitals cards on "Prestanda" (a group with the class perf-vitals
holding one group per card, components/perf-vitals.css). The words are block
editor content: a paragraph with the abbreviation ("LCP"), the h3, the
translation, the text, and an optional group with the class perf-update.
When the page is rendered the theme recognises a card by its abbreviation
and adds a small animated picture of what the metric measures (decoration,
hidden from screen readers), hides the big abbreviation from screen readers
and puts it before the heading instead ("LCP – Largest Contentful Paint"),
so it's heard in the list of headings too.
Around the cards it adds what the pinned mode needs (components/perf-pin.css,
js/perf-pin.js): a frame that sticks, the canvas for the dots behind the
cards, and a head with a button per card. Without JavaScript, and when the
cards aren't pinned, the head and the canvas are hidden and the cards stand
one under the other.
Decision: docs/decisions/0031-perf-vitals.md.
*/

/* The metrics the theme has a picture for: abbreviation → kind */
function clind_vital_kinds() {
	return array(
		'LCP' => 'lcp',
		'FID' => 'fid',
		'INP' => 'fid',
		'CLS' => 'cls',
	);
}

/* The animated picture of a metric (components/perf-vitals.css, DEMOS) */
function clind_vital_demo( $kind ) {
	$ring = array(
		'lcp' => clind_loading_ring( 'yellow', 'perf-demo__ring' ),
		'fid' => clind_loading_ring( 'lilac', 'perf-demo__ring' ),
	);
	$line = '<span class="perf-demo__line"></span>';

	switch ( $kind ) {
		case 'lcp':
			/* The largest block loads last: a ring, then its picture */
			$inside = '<span class="perf-demo__bar"></span>'
				. '<span class="perf-demo__big"><span class="perf-demo__fill"></span>' . $ring['lcp'] . '</span>'
				. '<span class="perf-demo__lines">' . $line . '<span class="perf-demo__line perf-demo__line--short"></span></span>';
			break;
		case 'fid':
			/* A tap on "Meny", a wait, then the menu */
			/*
			The button's word is drawn by CSS from data-label: the tap lies on
			top of it, and axe would count the word as overlapped. It's part of
			the picture, hidden from screen readers with it
			*/
			$inside = '<span class="perf-demo__btn" data-label="' . esc_attr__( 'Meny', 'carolinelindstrom' ) . '"></span>'
				. '<span class="perf-demo__tap"></span>'
				. $ring['fid']
				. '<span class="perf-demo__menu">' . $line . $line . $line . '</span>';
			break;
		default:
			/* A picture loads above a card and pushes it down, just where the tap lands */
			$inside = '<span class="perf-demo__img"></span>'
				. '<span class="perf-demo__card">' . $line . '<span class="perf-demo__line perf-demo__line--short"></span></span>'
				. '<span class="perf-demo__card perf-demo__card--next">' . $line . $line . '<span class="perf-demo__line perf-demo__line--short"></span></span>'
				. '<span class="perf-demo__tap"></span>';
	}

	return '<span class="perf-demo perf-demo--' . esc_attr( $kind ) . '" aria-hidden="true">' . $inside . '</span>';
}

function clind_vitals_render_card( $html ) {
	if ( is_admin() || ! is_page( 'prestanda' ) ) {
		return $html;
	}

	/* A group that starts with a paragraph holding only a known abbreviation, then an h3 */
	$card = '#^(\s*<div\b[^>]*\bclass="wp-block-group\b)([^"]*"[^>]*>\s*<div\b[^>]*>)\s*<p\b([^>]*)>\s*([A-Z]{2,5})\s*</p>(\s*<h3\b[^>]*>)#';
	if ( ! preg_match( $card, $html, $m ) ) {
		return $html;
	}

	$kinds = clind_vital_kinds();
	if ( ! isset( $kinds[ $m[4] ] ) ) {
		return $html;
	}
	$kind = $kinds[ $m[4] ];

	$abbr_attrs = preg_match( '/\bclass="/', $m[3] )
		? preg_replace( '/\bclass="/', 'class="perf-vital__abbr ', $m[3], 1 )
		: $m[3] . ' class="perf-vital__abbr"';

	$start = $m[1] . ' perf-vital perf-vital--' . $kind . $m[2]
		. clind_vital_demo( $kind )
		. '<p' . $abbr_attrs . ' aria-hidden="true">' . $m[4] . '</p>'
		. $m[5] . '<span class="sr-only">' . $m[4] . ' – </span>';

	return $start . substr( $html, strlen( $m[0] ) );
}
add_filter( 'render_block_core/group', 'clind_vitals_render_card' );

/*
The frame around the cards, for the pinned mode: the canvas, the head (the
words "Core Web Vitals", already the heading above, so hidden from screen
readers; a button per card; the counter, which the buttons' aria-current
already says) and the cards, in the order the cards came in
*/
function clind_vitals_render_section( $html, $block ) {
	if ( is_admin() || ! clind_case_has_class( $block, 'perf-vitals' ) ) {
		return $html;
	}

	preg_match_all( '#class="perf-vital__abbr[^"]*"[^>]*>([A-Z]{2,5})</p>#', $html, $abbrs );
	$count = count( $abbrs[1] );
	if ( ! $count ) {
		return $html;
	}

	$buttons = '';
	foreach ( $abbrs[1] as $i => $abbr ) {
		$buttons .= sprintf(
			'<button class="perf-pin__dot" type="button" data-index="%1$d" aria-current="%2$s"><span class="sr-only">%3$s</span></button>',
			$i,
			0 === $i ? 'true' : 'false',
			/* translators: %s: a metric's abbreviation, for example LCP */
			esc_html( sprintf( __( 'Visa %s', 'carolinelindstrom' ), $abbr ) )
		);
	}

	$head = '<div class="perf-pin__head">'
		. '<p class="perf-pin__eyebrow" aria-hidden="true">' . esc_html__( 'Core Web Vitals', 'carolinelindstrom' ) . '</p>'
		. '<div class="perf-pin__nav">' . $buttons
		. '<span class="perf-pin__count" aria-hidden="true" data-total="' . esc_attr( sprintf( '%02d', $count ) ) . '">' . esc_html( sprintf( '01 / %02d', $count ) ) . '</span>'
		. '</div></div>';

	/* Open the frame right inside the group, close it before the group's own end */
	$html = preg_replace(
		'#^(\s*<div\b[^>]*\bclass="[^"]*\bperf-vitals\b[^"]*"[^>]*)>#',
		'$1 data-perf-pin><div class="perf-pin__stick"><canvas class="perf-pin__dots" aria-hidden="true"></canvas>' . $head,
		$html,
		1
	);

	return preg_replace( '#</div>\s*$#', '</div></div>', $html, 1 );
}
add_filter( 'render_block_core/group', 'clind_vitals_render_section', 10, 2 );
