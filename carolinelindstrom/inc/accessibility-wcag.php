<?php
/* --------------------------------------------------
 * ------------------- A11Y WCAG --------------------
 * -------------------------------------------------- */

/*
"WCAG" on "Tillgänglighet": the three conformance levels as rings, AAA
around AA around A, beside a numbered list with one level per item.
The words are block editor content, in a group with the class a11y-wcag: an
h2, the paragraphs, an ordered list (each item: the level's name, a line
break, then what it means) and a short note after the list.
The theme adds the decoration when the page is rendered: the rings before the
list, and to each of the first three items a dot with its level's letters and
a hidden "Nivå A: " for screen readers. The levels go by position (A, AA,
AAA), since that is their order in WCAG.
Styles: components/a11y-wcag.css. Decision: docs/decisions/0019-a11y-wcag.md.
*/

/* The levels, in the list's order */
function clind_wcag_levels() {
	return array( 'A', 'AA', 'AAA' );
}

/* The rings, outermost first: later ones lie on top */
function clind_wcag_rings_html() {
	$html = '<div class="a11y-wcag__rings" aria-hidden="true">';

	foreach ( array_reverse( clind_wcag_levels(), true ) as $index => $level ) {
		$html .= sprintf(
			'<span class="a11y-wcag__ring a11y-wcag__ring--%1$d"><span class="a11y-wcag__ring-label">%2$s</span></span>',
			(int) $index + 1,
			esc_html( $level )
		);
	}

	return $html . '</div>';
}

/* Adds the rings and the dots to the a11y-wcag group's first ordered list */
function clind_wcag_render_group( $html, $block ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';

	if ( is_admin() || ! preg_match( '/(^|\s)a11y-wcag(\s|$)/', $class ) ) {
		return $html;
	}

	return preg_replace_callback(
		'#<ol\b[^>]*>.*?</ol>#is',
		function ( $ol ) {
			$levels = clind_wcag_levels();
			$item   = 0;

			$items = preg_replace_callback(
				'#(<li\b[^>]*>)(.*?)(</li>)#is',
				function ( $m ) use ( $levels, &$item ) {
					if ( ! isset( $levels[ $item ] ) ) {
						return $m[0];
					}
					$level = $levels[ $item++ ];

					return $m[1]
						. '<span class="a11y-wcag__dot" aria-hidden="true"><span class="a11y-wcag__dot-label">' . esc_html( $level ) . '</span></span>'
						. '<span class="a11y-wcag__text">'
						/* translators: %s: a WCAG conformance level, "A", "AA" or "AAA" */
						. '<span class="sr-only">' . esc_html( sprintf( __( 'Nivå %s: ', 'carolinelindstrom' ), $level ) ) . '</span>'
						. $m[2] . '</span>' . $m[3];
				},
				$ol[0]
			);

			return clind_wcag_rings_html() . $items;
		},
		$html,
		1
	);
}
add_filter( 'render_block_core/group', 'clind_wcag_render_group', 10, 2 );
