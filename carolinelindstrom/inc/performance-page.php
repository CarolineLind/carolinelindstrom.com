<?php
/* --------------------------------------------------
 * ---------------- PERFORMANCE PAGE ----------------
 * -------------------------------------------------- */

/*
The hero at the top of "Prestanda" (page-prestanda.php,
template-parts/performance/hero.php): the markup is the theme's, the words
are Caroline's, set in Appearance → Customize → "Prestanda". Same model as
"Om mig" and "Tillgänglighet" (docs/decisions/0012-about-hero.md, 0017);
the rest of the page is block editor content.
Decision: docs/decisions/0028-perf-hero.md.
*/

/* The words as they were written for the design; used until something else is saved */
function clind_perf_defaults() {
	return array(
		'title' => __( 'Prestanda', 'carolinelindstrom' ),
		'lead'  => __( 'I maj 2020 gick Google ut med något de kallade Web Vitals. Detta var deras nya sätt att mäta olika aspekter av en webbsida för att avgöra vilka sidor som hade bäst inladdning och gav användarna den bästa upplevelsen.', 'carolinelindstrom' ),
		'text'  => __( '2021 blev detta en rankingfaktor i deras sökresultat, och därav kunde en supersnabb sida hamna högre upp på Google än sina konkurrenter.', 'carolinelindstrom' ),
	);
}

function clind_perf_customize( $wp_customize ) {
	$defaults = clind_perf_defaults();

	$wp_customize->add_section(
		'clind_perf',
		array(
			'title'       => __( 'Prestanda', 'carolinelindstrom' ),
			'description' => __( 'Överst på sidan Prestanda: rubriken och de två styckena ovanpå stjärnfältet, och orden i bandet under.', 'carolinelindstrom' ),
			'priority'    => 153,
		)
	);

	$fields = array(
		'clind_perf_title' => array( __( 'Rubrik (sidans h1)', 'carolinelindstrom' ), 'text', 'sanitize_text_field' ),
		'clind_perf_lead'  => array( __( 'Ingress', 'carolinelindstrom' ), 'textarea', 'sanitize_textarea_field' ),
		'clind_perf_text'  => array( __( 'Text under ingressen', 'carolinelindstrom' ), 'textarea', 'sanitize_textarea_field' ),
	);

	foreach ( $fields as $id => $field ) {
		$key = substr( $id, strlen( 'clind_perf_' ) );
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
				'section' => 'clind_perf',
				'type'    => $field[1],
			)
		);
	}

	$wp_customize->add_setting(
		'clind_perf_words',
		array(
			'default'           => clind_perf_default_words(),
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'clind_perf_words',
		array(
			'label'   => __( 'Nyckelord i bandet, ett per rad', 'carolinelindstrom' ),
			'section' => 'clind_perf',
			'type'    => 'textarea',
		)
	);
}
add_action( 'customize_register', 'clind_perf_customize' );

/*
The keywords in the band under the hero, as in the design. FID stays,
though INP has replaced it: the page tells what was measured then (Caroline's call)
*/
function clind_perf_default_words() {
	return implode( "\n", array( 'Web Vitals', 'LCP', 'FID', 'CLS', __( 'prestanda', 'carolinelindstrom' ), __( 'laddningstid', 'carolinelindstrom' ) ) );
}

/* The band's keywords: one per line in Customize, empty lines skipped */
function clind_perf_words() {
	$words = preg_split( '/\R/', (string) get_theme_mod( 'clind_perf_words', clind_perf_default_words() ) );
	return array_values( array_filter( array_map( 'trim', $words ), 'strlen' ) );
}

/* Everything the hero shows, ready to escape and print */
function clind_perf_content() {
	$defaults = clind_perf_defaults();
	$content  = array();

	foreach ( $defaults as $key => $default ) {
		$content[ $key ] = (string) get_theme_mod( 'clind_perf_' . $key, $default );
	}

	return $content;
}

/*
On "Prestanda" the hero's heading is the largest thing on first paint, so no
content image is the LCP (the logo far below got fetchpriority="high" from
WordPress). As on "Tillgänglighet", every content image waits until it comes
near the screen instead
*/
function clind_perf_image_loading( $loading_attrs, $tag_name, $attr, $context ) {
	if ( 'img' !== $tag_name || 'the_content' !== $context || ! is_page( 'prestanda' ) ) {
		return $loading_attrs;
	}

	unset( $loading_attrs['fetchpriority'] );
	$loading_attrs['loading'] = 'lazy';

	return $loading_attrs;
}
add_filter( 'wp_get_loading_optimization_attributes', 'clind_perf_image_loading', 10, 4 );

/*
The case sections on "Prestanda" (groups with the class perf-case,
components/perf-case.css): a link that opens a new tab says so to screen
readers, as on "Tillgänglighet" (inc/accessibility-links.php)
*/
function clind_perf_render_case( $html, $block ) {
	if ( is_admin() || ! clind_case_has_class( $block, 'perf-case' ) ) {
		return $html;
	}

	return clind_a11y_mark_new_tab_links( $html );
}
add_filter( 'render_block_core/group', 'clind_perf_render_case', 10, 2 );
