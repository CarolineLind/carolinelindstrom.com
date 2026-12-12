<?php
/* --------------------------------------------------
 * ------------------ A11Y RESULT -------------------
 * -------------------------------------------------- */

/*
"Avslutningsvis" on "Tillgänglighet" (a group with the class a11y-result, see
components/a11y-result.css). The words are block editor content; when the
page is rendered the theme turns a paragraph that holds nothing but one link
("Besök funkamera.se") into the design's link with an arrow
(inc/accessibility-links.php). It opens in a new tab (Caroline's call), which
the link says to screen readers.
Decision: docs/decisions/0023-a11y-result.md.
*/

function clind_result_render_group( $html, $block ) {
	if ( is_admin() || ! clind_case_has_class( $block, 'a11y-result' ) ) {
		return $html;
	}

	return clind_a11y_more_paragraphs( $html );
}
add_filter( 'render_block_core/group', 'clind_result_render_group', 10, 2 );
