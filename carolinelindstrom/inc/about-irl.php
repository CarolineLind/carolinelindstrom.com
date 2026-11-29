<?php
/* --------------------------------------------------
 * -------------------- ABOUT IRL -------------------
 * -------------------------------------------------- */

/*
"Utanför skärmen" on "Om mig": a polaroid beside the heading and text, then
the hobbies in four columns, each with a hand-drawn doodle.
The words are block editor content, in a group with the class about-irl: an
about-polaroid group, an h2, a paragraph and a list with one hobby per item.
The theme adds the doodles, matched to the items by name, when the page is
rendered. A name with no doodle is just text.
Styles: components/about-irl.css. Decision: docs/decisions/0015-about-irl.md.
*/

/* Hobby name (as written in the list, case doesn't matter) => doodle in inc/doodles.php */
function clind_irl_doodles() {
	return array(
		'målar'          => 'palette',
		'syr'            => 'spool',
		'kreativa spel'  => 'die',
		'grafisk design' => 'compass',
	);
}

/* Adds each list item's doodle to the about-irl group, before its name */
function clind_irl_render_group( $html, $block ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';

	if ( is_admin() || ! preg_match( '/(^|\s)about-irl(\s|$)/', $class ) ) {
		return $html;
	}

	$doodles = clind_irl_doodles();

	return preg_replace_callback(
		'#(<li\b[^>]*>)(.*?)(</li>)#is',
		function ( $m ) use ( $doodles ) {
			$name = mb_strtolower( trim( html_entity_decode( wp_strip_all_tags( $m[2] ), ENT_QUOTES, 'UTF-8' ) ) );

			if ( ! isset( $doodles[ $name ] ) ) {
				return $m[0];
			}

			ob_start();
			clind_doodle( $doodles[ $name ], 'about-irl__doodle' );
			return $m[1] . ob_get_clean() . '<span class="about-irl__name">' . $m[2] . '</span>' . $m[3];
		},
		$html
	);
}
add_filter( 'render_block_core/group', 'clind_irl_render_group', 10, 2 );
