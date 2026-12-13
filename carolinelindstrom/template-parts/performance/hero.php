<?php
/*
The "Prestanda" hero: the page's h1 and two paragraphs, straight on the field
of stars that page-prestanda.php puts behind it (.perf-top__stars,
js/perf-hero.js). The stars are decoration (aria-hidden); the text is all
there is to read.
Words: Customize → "Prestanda" (inc/performance-page.php).
CSS: components/perf-hero.css. Decision: docs/decisions/0028-perf-hero.md.
*/

$clind_perf = clind_perf_content();
?>
<section class="perf-hero" aria-labelledby="perf-hero-title">
	<div class="perf-hero__inner container">
		<div class="perf-hero__text">
			<h1 id="perf-hero-title" class="perf-hero__title"><?php echo esc_html( $clind_perf['title'] ); ?></h1>
			<?php if ( $clind_perf['lead'] ) : ?>
				<p class="perf-hero__lead lead"><?php echo esc_html( $clind_perf['lead'] ); ?></p>
			<?php endif; ?>
			<?php if ( $clind_perf['text'] ) : ?>
				<p class="perf-hero__more muted"><?php echo esc_html( $clind_perf['text'] ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
