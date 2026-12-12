<?php
/* --------------------------------------------------
 * ------------------ A11Y CARDS --------------------
 * -------------------------------------------------- */

/*
"Föreläsningar & webbinarier" (a group with the class a11y-talks) and "Mina
favoriter" (a11y-favs) on "Tillgänglighet": cards of block editor content,
see components/a11y-talks.css and a11y-favs.css. When the page is rendered
the theme turns each card's button, or a paragraph with nothing but a link,
into the design's link with an arrow, hides image links that repeat it, and
lets every link that opens a new tab say so (inc/accessibility-links.php).
Decision: docs/decisions/0024-a11y-cards.md.
*/

function clind_cards_render_group( $html, $block ) {
	if ( is_admin() || ! ( clind_case_has_class( $block, 'a11y-talks' ) || clind_case_has_class( $block, 'a11y-favs' ) ) ) {
		return $html;
	}

	$html = clind_a11y_more_buttons( $html );
	$html = clind_a11y_more_paragraphs( $html );
	$html = clind_a11y_hide_repeated_image_links( $html );

	return clind_a11y_mark_new_tab_links( $html );
}
add_filter( 'render_block_core/group', 'clind_cards_render_group', 10, 2 );
