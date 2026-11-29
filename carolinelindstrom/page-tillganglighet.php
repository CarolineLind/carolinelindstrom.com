<?php
/* --------------------------------------------------
 * ----------------- TILLGÄNGLIGHET -----------------
 * -------------------------------------------------- */

/*
"Tillgänglighet" (slug tillganglighet; WordPress picks this file by the slug).
The theme draws the hero with the page's h1 (template-parts/accessibility/hero.php,
words in Customize → "Tillgänglighet"), then comes the page's block editor content.
*/

get_header();

while ( have_posts() ) {
	the_post();
	get_template_part( 'template-parts/content/page-meta', null, array( 'part' => 'reading' ) );
	get_template_part( 'template-parts/accessibility/hero' );
	get_template_part( 'template-parts/content/content-page' );
	get_template_part( 'template-parts/content/page-meta', null, array( 'part' => 'dates' ) );
}

get_footer();
