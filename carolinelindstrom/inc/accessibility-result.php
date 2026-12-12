<?php
/* --------------------------------------------------
 * ------------------ A11Y RESULT -------------------
 * -------------------------------------------------- */

/*
"Avslutningsvis" on "Tillgänglighet" (a group with the class a11y-result, see
components/a11y-result.css). The words are block editor content; when the
page is rendered the theme turns a paragraph that holds nothing but one link
("Besök funkamera.se") into the design's link with an arrow. It opens in a
new tab (Caroline's call), which the link says to screen readers.
Decision: docs/decisions/0023-a11y-result.md.
*/

/* The arrow up and to the right: the link leaves the site */
function clind_result_arrow_svg() {
	return '<svg class="a11y-result__arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7 17L17 7M8 7h9v9"/></svg>';
}

/*
One link alone in its paragraph: a class on the paragraph, target and rel on
the link (unless the editor already set them), the hidden "(öppnas i ny
flik)" and the arrow after the text
*/
function clind_result_link( $m ) {
	$attrs = $m[2];

	if ( ! preg_match( '/\btarget=/i', $attrs ) ) {
		$attrs .= ' target="_blank"';
	}
	if ( ! preg_match( '/\brel=/i', $attrs ) ) {
		$attrs .= ' rel="noopener"';
	}

	$label = '<span class="sr-only"> ' . esc_html__( '(öppnas i ny flik)', 'carolinelindstrom' ) . '</span>';

	return preg_replace( '/\bclass="/', 'class="a11y-result__more ', $m[1], 1 )
		. '<a' . $attrs . '><span class="a11y-result__label">' . $m[3] . '</span>' . $label . clind_result_arrow_svg() . '</a></p>';
}

function clind_result_render_group( $html, $block ) {
	if ( is_admin() || ! clind_case_has_class( $block, 'a11y-result' ) ) {
		return $html;
	}

	return preg_replace_callback(
		'#(<p\b[^>]*\bclass="[^"]*"[^>]*>)\s*<a\b([^>]*)>((?:(?!</?a\b).)*?)</a>\s*</p>#is',
		'clind_result_link',
		$html
	);
}
add_filter( 'render_block_core/group', 'clind_result_render_group', 10, 2 );
