<?php
/* --------------------------------------------------
 * ---------------- STRUCTURED DATA -----------------
 * -------------------------------------------------- */

/*
Schema.org JSON-LD in <head>, one @graph per page (docs/decisions/0025-structured-data.md):
- every page: WebSite and Person (Caroline), with fixed @ids the other parts point to
- Om mig: ProfilePage, with Caroline as mainEntity
- the article pages: Article, with Caroline as author
Dates are the page's own dates, the same ones the page shows under "Publicerad"
and "Uppdaterad" (template-parts/content/page-meta.php), so they always match.
Pages are found by slug, like the rest of the theme: the slug stays when a new
version of a page takes over the address.
*/

/* Pages marked up as an Article */
function clind_article_slugs() {
	return array( 'tillganglighet', 'prestanda', 'frontend-lead' );
}

/* The page's title as plain text, without the typographic entities get_the_title() adds */
function clind_plain_title( $post_id ) {
	return wp_strip_all_tags( (string) get_post_field( 'post_title', $post_id ) );
}

/* The featured image's full-size address, or an empty string */
function clind_featured_image_url( $post_id ) {
	if ( ! has_post_thumbnail( $post_id ) ) {
		return '';
	}
	return (string) wp_get_attachment_image_url( get_post_thumbnail_id( $post_id ), 'full' );
}

/* The graph for the current page */
function clind_structured_data_graph() {
	$home      = home_url( '/' );
	$person_id = $home . '#person';
	$site_id   = $home . '#website';

	$person = array(
		'@type'  => 'Person',
		'@id'    => $person_id,
		'name'   => get_bloginfo( 'name' ),
		'url'    => $home,
		'sameAs' => array_column( clind_social_profiles(), 1 ),
	);

	$graph = array(
		array(
			'@type'      => 'WebSite',
			'@id'        => $site_id,
			'url'        => $home,
			'name'       => get_bloginfo( 'name' ),
			'inLanguage' => 'sv-SE',
			'publisher'  => array( '@id' => $person_id ),
		),
	);

	if ( ! is_page() ) {
		$graph[] = $person;
		return $graph;
	}

	$post_id = get_queried_object_id();
	$url     = get_permalink( $post_id );
	$image   = clind_featured_image_url( $post_id );

	if ( is_page( 'om-mig' ) ) {
		/* Google's ProfilePage uses dateCreated, not datePublished; the photo belongs to the person */
		if ( $image ) {
			$person['image'] = $image;
		}
		$graph[] = array(
			'@type'        => 'ProfilePage',
			'@id'          => $url . '#webpage',
			'url'          => $url,
			'name'         => clind_plain_title( $post_id ),
			'inLanguage'   => 'sv-SE',
			'isPartOf'     => array( '@id' => $site_id ),
			'dateCreated'  => get_the_date( 'c', $post_id ),
			'dateModified' => get_the_modified_date( 'c', $post_id ),
			'mainEntity'   => array( '@id' => $person_id ),
		);
	} elseif ( is_page( clind_article_slugs() ) ) {
		$article = array(
			'@type'            => 'Article',
			'@id'              => $url . '#article',
			'mainEntityOfPage' => $url,
			'headline'         => clind_plain_title( $post_id ),
			'inLanguage'       => 'sv-SE',
			'isPartOf'         => array( '@id' => $site_id ),
			'datePublished'    => get_the_date( 'c', $post_id ),
			'dateModified'     => get_the_modified_date( 'c', $post_id ),
			'author'           => array( '@id' => $person_id ),
			'publisher'        => array( '@id' => $person_id ),
		);
		if ( $image ) {
			$article['image'] = array( $image );
		}
		$graph[] = $article;
	}

	$graph[] = $person;
	return $graph;
}

/* Print the graph. JSON_HEX_TAG writes < and > as < and >, so a title can never close the script tag */
function clind_print_structured_data() {
	if ( is_404() ) {
		return;
	}
	$json = wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => clind_structured_data_graph(),
		),
		JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
	);
	if ( ! $json ) {
		return;
	}
	echo '<script type="application/ld+json">' . $json . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON from wp_json_encode() with JSON_HEX_TAG; HTML escaping would break the JSON
}
add_action( 'wp_head', 'clind_print_structured_data' );
