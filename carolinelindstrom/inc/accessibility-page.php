<?php
/* --------------------------------------------------
 * --------------- ACCESSIBILITY PAGE ---------------
 * -------------------------------------------------- */

/*
The hero at the top of "Tillgänglighet" (page-tillganglighet.php,
template-parts/accessibility/hero.php): the markup is the theme's, the words
are Caroline's, set in Appearance → Customize → "Tillgänglighet". Same model as
"Om mig" (docs/decisions/0012-about-hero.md); the rest of the page is block
editor content. Decision: docs/decisions/0017-a11y-hero.md.
*/

/* The words as they were written for the design; used until something else is saved */
function clind_a11y_defaults() {
	return array(
		'title'     => __( 'Tillgänglighet', 'carolinelindstrom' ),
		'lead'      => __( 'För mig är tillgänglighet ett av de mest spännande ämnena att gräva ner sig i. Varför? Jo, för att världen är full av många olika människor, alla unika på sitt sätt. Ändå har vi så mycket gemensamt.', 'carolinelindstrom' ),
		'text'      => __( 'Detta blir väldigt tydligt när man jobbar med tillgänglighet, då de verktyg som egentligen var tänkta för att hjälpa några få helt plötsligt blir något som alla använder och gillar.', 'carolinelindstrom' ),
		'quote'     => __( '”Tillgänglighet hjälper oss att ta vara på allas potential.”', 'carolinelindstrom' ),
		'highlight' => __( 'allas potential.”', 'carolinelindstrom' ),
		'quote_by'  => __( 'Debra Ruh', 'carolinelindstrom' ),
	);
}

function clind_a11y_customize( $wp_customize ) {
	$defaults = clind_a11y_defaults();

	$wp_customize->add_section(
		'clind_a11y',
		array(
			'title'       => __( 'Tillgänglighet', 'carolinelindstrom' ),
			'description' => __( 'Överst på sidan Tillgänglighet: rubriken, de två styckena och citatet i cirkeln. De markerade orden får en gul överstrykning; skriv dem exakt som i citatet.', 'carolinelindstrom' ),
			'priority'    => 152,
		)
	);

	$fields = array(
		'clind_a11y_title'     => array( __( 'Rubrik (sidans h1)', 'carolinelindstrom' ), 'text', 'sanitize_text_field' ),
		'clind_a11y_lead'      => array( __( 'Ingress', 'carolinelindstrom' ), 'textarea', 'sanitize_textarea_field' ),
		'clind_a11y_text'      => array( __( 'Text under ingressen', 'carolinelindstrom' ), 'textarea', 'sanitize_textarea_field' ),
		'clind_a11y_quote'     => array( __( 'Citat', 'carolinelindstrom' ), 'textarea', 'sanitize_textarea_field' ),
		'clind_a11y_highlight' => array( __( 'Markerade ord i citatet', 'carolinelindstrom' ), 'text', 'sanitize_text_field' ),
		'clind_a11y_quote_by'  => array( __( 'Vem sa det', 'carolinelindstrom' ), 'text', 'sanitize_text_field' ),
	);

	foreach ( $fields as $id => $field ) {
		$key = substr( $id, strlen( 'clind_a11y_' ) );
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $field[2],
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $field[0],
				'section' => 'clind_a11y',
				'type'    => $field[1],
			)
		);
	}
}
add_action( 'customize_register', 'clind_a11y_customize' );

/* Everything the hero shows, ready to escape and print */
function clind_a11y_content() {
	$defaults = clind_a11y_defaults();
	$content  = array();

	foreach ( $defaults as $key => $default ) {
		$content[ $key ] = (string) get_theme_mod( 'clind_a11y_' . $key, $default );
	}

	return $content;
}

/*
The quote, escaped, with the highlighted words (their first match) wrapped in
a span. Words that aren't in the quote are left out: no highlight
*/
function clind_a11y_quote_html( $quote, $highlight ) {
	$at = '' === $highlight ? false : mb_strpos( $quote, $highlight );

	if ( false === $at ) {
		return esc_html( $quote );
	}

	return esc_html( mb_substr( $quote, 0, $at ) )
		. '<span class="a11y-hero__mark">' . esc_html( $highlight ) . '</span>'
		. esc_html( mb_substr( $quote, $at + mb_strlen( $highlight ) ) );
}

/*
A person for the orbit, inline so it takes the ring's colour. The shapes come
from Material Symbols (Apache 2.0, assets/icons/people/Apache-2.0-material-symbols.txt),
filled, weight 500; the files there are the single source, and only their path is used
*/
function clind_a11y_person( $name ) {
	$file = get_template_directory() . '/assets/icons/people/' . sanitize_file_name( $name ) . '.svg';
	if ( ! is_readable( $file ) ) {
		return;
	}
	$tags = new WP_HTML_Tag_Processor( (string) file_get_contents( $file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local theme file, not a URL
	if ( ! $tags->next_tag( 'path' ) ) {
		return;
	}
	printf(
		'<svg class="a11y-orbit__icon" viewBox="0 -960 960 960" fill="currentColor" aria-hidden="true" focusable="false"><path d="%s"/></svg>',
		esc_attr( (string) $tags->get_attribute( 'd' ) )
	);
}

/*
On "Tillgänglighet" the hero (text and SVG) is the largest thing on first
paint, so no content image is the LCP. WordPress doesn't know that and gives
the first image in the content fetchpriority="high" and no lazy loading,
which takes bandwidth from the hero. Here, every content image waits until
it comes near the screen instead
*/
function clind_a11y_image_loading( $loading_attrs, $tag_name, $attr, $context ) {
	if ( 'img' !== $tag_name || 'the_content' !== $context || ! is_page( 'tillganglighet' ) ) {
		return $loading_attrs;
	}

	unset( $loading_attrs['fetchpriority'] );
	$loading_attrs['loading'] = 'lazy';

	return $loading_attrs;
}
add_filter( 'wp_get_loading_optimization_attributes', 'clind_a11y_image_loading', 10, 4 );
