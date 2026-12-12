<?php
/* --------------------------------------------------
 * ------------------ A11Y LINKS --------------------
 * -------------------------------------------------- */

/*
Links on "Tillgänglighet" that leave the site, shared by "Avslutningsvis"
(inc/accessibility-result.php) and the cards in "Föreläsningar & webbinarier"
and "Mina favoriter" (inc/accessibility-cards.php): the design's link with an
arrow (components/a11y-more.css), the hidden "(öppnas i ny flik)", and image
links that repeat the card's own link.
Decisions: docs/decisions/0023-a11y-result.md, 0024-a11y-cards.md.
*/

/* The arrow up and to the right: the link leaves the site */
function clind_a11y_arrow_svg() {
	return '<svg class="a11y-more__arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7 17L17 7M8 7h9v9"/></svg>';
}

/* Read after the link's text by screen readers, as the embeds' links */
function clind_a11y_new_tab_text() {
	return '<span class="sr-only"> ' . esc_html__( '(öppnas i ny flik)', 'carolinelindstrom' ) . '</span>';
}

/*
The design's link with an arrow, from a link's attributes and text: opens in
a new tab (unless the editor set its own target) and says so
*/
function clind_a11y_more_link( $attrs, $label ) {
	if ( ! preg_match( '/\btarget=/i', $attrs ) ) {
		$attrs .= ' target="_blank"';
	}
	if ( ! preg_match( '/\brel=/i', $attrs ) ) {
		$attrs .= ' rel="noopener"';
	}

	/*
	The last word and the arrow are kept together, so the arrow follows the
	text when it wraps and never ends up alone on a line. A label with tags
	in it is left whole
	*/
	$label = trim( $label );
	$start = '';
	$last  = $label;
	if ( false === strpos( $label, '<' ) && preg_match( '/^(.*\s)(\S+)$/s', $label, $m ) ) {
		$start = $m[1];
		$last  = $m[2];
	}

	return '<a' . $attrs . '><span class="a11y-more__label">' . $start . '<span class="a11y-more__end">' . $last . clind_a11y_new_tab_text() . clind_a11y_arrow_svg() . '</span></span></a>';
}

/* A paragraph that holds nothing but one link becomes the link with an arrow */
function clind_a11y_more_paragraphs( $html ) {
	return preg_replace_callback(
		'#(<p\b[^>]*\bclass="[^"]*"[^>]*>)\s*<a\b([^>]*)>((?:(?!</?a\b).)*?)</a>\s*</p>#is',
		function ( $m ) {
			/* Already made, from a button (clind_a11y_more_buttons) */
			if ( preg_match( '/\bclass="[^"]*\ba11y-more\b/', $m[1] ) ) {
				return $m[0];
			}
			return preg_replace( '/\bclass="/', 'class="a11y-more ', $m[1], 1 ) . clind_a11y_more_link( $m[2], $m[3] ) . '</p>';
		},
		$html
	);
}

/*
A Buttons block with one button becomes a paragraph with the link with an
arrow: the design has no buttons here. The button's classes are dropped
*/
function clind_a11y_more_buttons( $html ) {
	return preg_replace_callback(
		'#<div\b[^>]*\bclass="wp-block-buttons\b[^"]*"[^>]*>\s*<div\b[^>]*\bclass="wp-block-button\b[^"]*"[^>]*>\s*<a\b([^>]*)>((?:(?!</?a\b).)*?)</a>\s*</div>\s*</div>#is',
		function ( $m ) {
			$attrs = preg_replace( '/\s*\bclass="[^"]*"/i', '', $m[1] );
			return '<p class="a11y-more">' . clind_a11y_more_link( $attrs, $m[2] ) . '</p>';
		},
		$html
	);
}

/*
An address as written in the markup, the same however it was typed or
shared: without "www.", a trailing slash, or tracking parameters (si, from
the share buttons of YouTube and Spotify, and utm_*)
*/
function clind_a11y_normalise_href( $href ) {
	$href  = trim( html_entity_decode( $href, ENT_QUOTES ) );
	$parts = wp_parse_url( $href );
	if ( empty( $parts['host'] ) ) {
		return untrailingslashit( $href );
	}

	$query = array();
	if ( ! empty( $parts['query'] ) ) {
		wp_parse_str( $parts['query'], $query );
		foreach ( array_keys( $query ) as $key ) {
			if ( 'si' === $key || 0 === strpos( $key, 'utm_' ) ) {
				unset( $query[ $key ] );
			}
		}
		ksort( $query );
	}

	return preg_replace( '/^www\./', '', strtolower( $parts['host'] ) )
		. untrailingslashit( $parts['path'] ?? '' )
		. ( $query ? '?' . http_build_query( $query ) : '' );
}

/*
An image link to the same address as another link in the section stays
clickable for the mouse, but is taken out of the tab order and hidden from
screen readers, so they meet the address once (Caroline's call; the pattern
in decision 0024). The image's alt text stays in the markup
*/
function clind_a11y_hide_repeated_image_links( $html ) {
	preg_match_all( '#<a\b[^>]*\bhref="([^"]*)"#i', $html, $all );
	$counts = array_count_values( array_map( 'clind_a11y_normalise_href', $all[1] ) );

	return preg_replace_callback(
		'#(<figure\b[^>]*>\s*)<a\b([^>]*\bhref="([^"]*)"[^>]*)>#i',
		function ( $m ) use ( $counts ) {
			if ( ( $counts[ clind_a11y_normalise_href( $m[3] ) ] ?? 0 ) < 2 || preg_match( '/\baria-hidden=/i', $m[2] ) ) {
				return $m[0];
			}
			return $m[1] . '<a' . $m[2] . ' tabindex="-1" aria-hidden="true">';
		},
		$html
	);
}

/*
Every other link that opens a new tab says so, unless it already does or is
hidden from screen readers
*/
function clind_a11y_mark_new_tab_links( $html ) {
	return preg_replace_callback(
		'#<a\b([^>]*\btarget="_blank"[^>]*)>((?:(?!</?a\b).)*?)</a>#is',
		function ( $m ) {
			if ( preg_match( '/\baria-hidden="true"/i', $m[1] ) || false !== strpos( $m[2], 'sr-only' ) ) {
				return $m[0];
			}
			return '<a' . $m[1] . '>' . $m[2] . clind_a11y_new_tab_text() . '</a>';
		},
		$html
	);
}
