<?php
/* --------------------------------------------------
 * ------------------- PRESTANDA --------------------
 * -------------------------------------------------- */

/*
"Prestanda" (slug prestanda; WordPress picks this file by the slug). The theme
draws the hero with the page's h1 on a field of stars
(template-parts/performance/hero.php, words in Customize → "Prestanda"), then
comes the page's block editor content. The reading time and the hero share a
dark band (.perf-top) that stays dark in light mode too (decision 0028).
*/

get_header();

while ( have_posts() ) {
	the_post();
	?>
	<div class="perf-top" data-perf-warp>
		<?php /* The field of stars, drawn by js/perf-hero.js behind the reading time and the hero */ ?>
		<canvas class="perf-top__stars" aria-hidden="true"></canvas>
		<?php
		get_template_part( 'template-parts/content/page-meta', null, array( 'part' => 'reading' ) );
		get_template_part( 'template-parts/performance/hero' );
		?>
	</div>
	<?php
	get_template_part( 'template-parts/content/content-page' );
	get_template_part( 'template-parts/content/page-meta', null, array( 'part' => 'dates' ) );
}

get_footer();
