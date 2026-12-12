<?php
/* --------------------------------------------------
 * ------------------- A11Y CASE --------------------
 * -------------------------------------------------- */

/*
The case sections on "Tillgänglighet" (groups with the class a11y-case, see
components/a11y-case.css). The words are block editor content; when the page
is rendered the theme adds:
- syntax colours to every code block in the section (CODE),
- a speaker icon to the screen reader line of a code example, a group with
the class a11y-code (SCREEN READER),
- the parts of a key list: a list whose items start with <kbd> keys, a line
break, then what the keys do. Each key gets the design's look: a symbol on
the cap and its name below (KEYS),
- a span around the content of every item in other lists, so the item's
tick and text stay two grid cells whatever the text holds (RENDER).
Styles: components/a11y-code.css, components/a11y-keys.css. The keys become
buttons in assets/js/a11y-keys.js. Decision: docs/decisions/0021-a11y-code-and-keys.md.
*/

/* --- CODE --- */

/*
Colours HTML in a code block: tags (with < and >), attribute names and
values each get a span. The block's text is already escaped, so the code's
own < is &lt;. Real tags inside it (a <mark> from the editor's highlight
format, a <br>) are kept and never split a span: the open span is closed
before them and opened again after. A <mark> loses the editor's inline
style, so the theme decides how new code looks
*/
function clind_case_highlight( $code ) {
	$parts = preg_split( '/(<[^>]*>)/', $code, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY );
	$out   = '';
	$open  = '';
	$state = 'text';
	$quote = '';

	foreach ( $parts as $part ) {
		/* A real tag: close the span, keep the tag */
		if ( '<' === $part[0] ) {
			if ( '' !== $open ) {
				$out .= '</span>';
				$open = '';
			}
			$out .= preg_match( '#^<mark\b#i', $part ) ? '<mark class="a11y-code__new">' : $part;
			continue;
		}

		/* One unit is a character or an entity (&lt;), compared decoded */
		$units = preg_split( '/(&#?[a-zA-Z0-9]+;)/', $part, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY );

		foreach ( $units as $chunk ) {
			$chars = '&' === $chunk[0] ? array( $chunk ) : mb_str_split( $chunk );

			foreach ( $chars as $unit ) {
				$char  = html_entity_decode( $unit, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
				$space = '' === trim( $char );
				$class = '';

				switch ( $state ) {
					case 'text':
						if ( '<' === $char ) {
							$class = 't';
							$state = 'name';
						}
						break;
					case 'name':
						if ( $space ) {
							$state = 'tag';
						} else {
							$class = 't';
							$state = '>' === $char ? 'text' : 'name';
						}
						break;
					case 'tag':
					case 'attr':
						if ( $space ) {
							$state = 'tag';
						} elseif ( '>' === $char || '/' === $char ) {
							$class = 't';
							$state = '>' === $char ? 'text' : 'tag';
						} elseif ( '=' === $char ) {
							$state = 'value';
						} else {
							$class = 'a';
							$state = 'attr';
						}
						break;
					case 'value':
						if ( $space ) {
							$state = 'tag';
						} elseif ( '>' === $char ) {
							$class = 't';
							$state = 'text';
						} else {
							$class = 'v';
							$quote = ( '"' === $char || "'" === $char ) ? $char : '';
							$state = '' === $quote ? 'bare' : 'quoted';
						}
						break;
					case 'quoted':
						$class = 'v';
						$state = $char === $quote ? 'tag' : 'quoted';
						break;
					case 'bare':
						if ( $space ) {
							$state = 'tag';
						} elseif ( '>' === $char ) {
							$class = 't';
							$state = 'text';
						} else {
							$class = 'v';
						}
						break;
				}

				if ( $class !== $open ) {
					$out .= ( '' !== $open ? '</span>' : '' ) . ( '' !== $class ? '<span class="a11y-code__' . $class . '">' : '' );
					$open = $class;
				}
				$out .= $unit;
			}
		}
	}

	return $out . ( '' !== $open ? '</span>' : '' );
}

/* --- SCREEN READER --- */

/* The speaker before "Skärmläsare innan:", decoration */
function clind_case_speaker_svg() {
	return '<svg class="a11y-code__speaker" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 9v6h4l5 4V5L8 9H4z"/><path d="M16.5 8.5a5 5 0 0 1 0 7"/></svg>';
}

/* --- KEYS --- */

/*
How each known key is drawn, by its name in lower case: a symbol (an SVG,
since the trimmed fonts have no ⇥ ⇧ ↵), a short text, or nothing (the space
bar, a wide empty key), as in the design. Other keys show their own text
*/
function clind_case_key_looks() {
	$svg = '<svg class="a11y-keys__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="%s"/></svg>';

	return array(
		'tab'        => array( 'sym', sprintf( $svg, 'M3 12h13M11 7l5 5-5 5M21 5v14' ) ),
		'shift'      => array( 'sym', sprintf( $svg, 'M12 3.5l8 8.5h-4.5v8h-7v-8H4z' ) ),
		'enter'      => array( 'sym', sprintf( $svg, 'M20 5v6a3 3 0 0 1-3 3H5M9 10l-4 4 4 4' ) ),
		'esc'        => array( 'txt', 'esc' ),
		'mellanslag' => array( 'space', '' ),
	);
}

/*
One key: the cap (<kbd>) with its symbol and its name for screen readers,
and the name written small below it, hidden from screen readers so it isn't
read twice. A cap with only "␣" is the space bar. a11y-keys.js turns the
whole key into a button; its name is then the key's name, the same word as
the visible label (WCAG 2.5.3)
*/
function clind_case_key( $kbd ) {
	$name  = trim( wp_strip_all_tags( str_replace( '␣', '', $kbd[2] ) ) );
	$name  = '' === $name ? __( 'Mellanslag', 'carolinelindstrom' ) : $name;
	$looks = clind_case_key_looks();
	$look  = isset( $looks[ mb_strtolower( $name ) ] ) ? $looks[ mb_strtolower( $name ) ] : null;

	if ( $look ) {
		$cap = '<kbd class="a11y-keys__cap a11y-keys__cap--' . $look[0] . '">'
			. ( 'txt' === $look[0] ? '<span aria-hidden="true">' . esc_html( $look[1] ) . '</span>' : $look[1] )
			. '<span class="sr-only">' . esc_html( $name ) . '</span></kbd>';
	} else {
		$cap = '<kbd class="a11y-keys__cap">' . esc_html( $name ) . '</kbd>';
	}

	return '<span class="a11y-keys__key">' . $cap
		. '<span class="a11y-keys__name" aria-hidden="true">' . esc_html( $name ) . '</span></span>';
}

/*
One key list item: the keys before the first <br>, what they do after it.
A "+" between two keys lines up with the caps
*/
function clind_case_key_item( $m ) {
	$parts = preg_split( '#<br\s*/?>#i', $m[2], 2 );

	if ( 2 !== count( $parts ) ) {
		return $m[0];
	}

	$keys = preg_replace_callback( '#(<kbd\b[^>]*>)(.*?)(</kbd>)#is', 'clind_case_key', trim( $parts[0] ) );
	$keys = preg_replace( '#(</span></span>)\s*\+\s*(<span class="a11y-keys__key">)#', '$1<span class="a11y-keys__plus">+</span>$2', $keys );

	return $m[1]
		. '<span class="a11y-keys__keys">' . $keys . '</span>'
		. '<span class="a11y-keys__text">' . trim( $parts[1] ) . '</span>'
		. $m[3];
}

/* --- RENDER --- */

function clind_case_has_class( $block, $name ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	return (bool) preg_match( '/(^|\s)' . preg_quote( $name, '/' ) . '(\s|$)/', $class );
}

function clind_case_render_group( $html, $block ) {
	if ( is_admin() ) {
		return $html;
	}

	/*
	A code example: the first paragraph is the head, the one after the code the
	screen reader line, with the speaker before its bold label
	*/
	if ( clind_case_has_class( $block, 'a11y-code' ) ) {
		$html = preg_replace( '#(wp-block-group__inner-container[^>]*>\s*<p\b)#i', '$1 data-a11y-code="head"', $html, 1 );
		$html = preg_replace( '#(</pre>\s*<p\b)#i', '$1 data-a11y-code="reader"', $html, 1 );

		return preg_replace(
			'#(data-a11y-code="reader"[^>]*>\s*<strong\b[^>]*>)#i',
			'$1' . clind_case_speaker_svg(),
			$html,
			1
		);
	}

	if ( ! clind_case_has_class( $block, 'a11y-case' ) ) {
		return $html;
	}

	$html = preg_replace_callback(
		'#(<pre\b[^>]*\bwp-block-code\b[^>]*>\s*<code\b[^>]*>)(.*?)(</code>\s*</pre>)#is',
		function ( $m ) {
			return $m[1] . clind_case_highlight( $m[2] ) . $m[3];
		},
		$html
	);

	/*
	Every other list: each item's content in one span, so the item's grid
	(the tick, then the text, a11y-keys.css) has two cells even when the
	text holds inline code or a link
	*/
	$html = preg_replace_callback(
		'#<ul\b(?![^>]*\ba11y-keys\b)[^>]*>(?!\s*<li\b[^>]*>\s*<kbd\b).*?</ul>#is',
		function ( $ul ) {
			return preg_replace( '#(<li\b[^>]*>)(.*?)(</li>)#is', '$1<span class="a11y-case__item">$2</span>$3', $ul[0] );
		},
		$html
	);

	return preg_replace_callback(
		'#<ul\b([^>]*)>(\s*<li\b[^>]*>\s*<kbd\b.*?)</ul>#is',
		function ( $ul ) {
			$items = preg_replace_callback( '#(<li\b[^>]*>)(.*?)(</li>)#is', 'clind_case_key_item', $ul[2] );
			$attrs = preg_match( '/\bclass="/', $ul[1] )
				? preg_replace( '/\bclass="/', 'class="a11y-keys ', $ul[1], 1 )
				: $ul[1] . ' class="a11y-keys"';

			return '<ul' . $attrs . '>' . $items . '</ul>';
		},
		$html
	);
}
add_filter( 'render_block_core/group', 'clind_case_render_group', 10, 2 );
