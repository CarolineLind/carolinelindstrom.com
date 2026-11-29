<?php
/*
The "Tillgänglighet" hero: the page's h1 and two paragraphs beside a quote in
a lilac circle, with eight people orbiting it, rings, twinkling sparks and
doodles. The stage tilts in layers toward the mouse, a grabbing finger, or
the scroll on touch screens. Everything but the quote is decoration
(aria-hidden). Places and sizes are the design's px on a 480 px stage,
scaled by --u.
Words: Customize → "Tillgänglighet" (inc/accessibility-page.php).
CSS: components/a11y-hero.css, a11y-orbit.css, a11y-orbit-people.css,
a11y-quote.css. JS: js/a11y-hero.js.
Decision: docs/decisions/0017-a11y-hero.md.
*/

$clind_a11y = clind_a11y_content();

/* The people, clockwise from the top, and their colour round */
$clind_people = array( 'elderly', 'accessibility-new', 'sprint', 'assist-walker', 'skateboarding', 'pregnant-woman', 'accessible', 'emoji-people' );

/* Sparks, as in the design: size, left, top, colour (1 yellow, 2 lilac, 3 sky) and how far into its twinkle it starts */
$clind_sparks = array(
	'far'  => array(
		array( 6, 141, 44, 1, .22 ),
		array( 6, -8, 244, 2, .26 ),
		array( 10, 194, 95, 3, 1.27 ),
		array( 7, 423, 29, 1, 1.89 ),
		array( 10, 286, -5, 2, 1.19 ),
		array( 7, 507, -14, 3, .87 ),
		array( 8, 41, 26, 1, 1.68 ),
		array( 10, 342, 18, 2, 1.92 ),
		array( 7, -5, -7, 3, 1.49 ),
	),
	'near' => array(
		array( 15, 258, 395, 1, 1.76 ),
		array( 13, 405, 351, 2, .25 ),
		array( 16, 301, 1, 3, 1.25 ),
		array( 15, 384, 45, 1, 1.27 ),
		array( 16, 499, 3, 2, 1.72 ),
		array( 17, 450, 136, 3, 1.05 ),
		array( 12, 238, 406, 1, 2.52 ),
	),
);

/* Doodles: viewBox, path, left, top, width, height, colour, turn */
$clind_doodles = array(
	array( '0 0 52 24', 'M3 16 C 12 4, 24 4, 31 12 S 44 20, 49 6', -30, 40, 83, 38, 1, -12 ),
	array( '0 0 54 30', 'M3 22 C 10 22, 16 18, 19 12 C 22 5, 14 2, 12 8 C 10 15, 22 22, 30 18 C 38 14, 40 6, 36 5 C 32 4, 32 14, 40 19 C 45 22, 49 20, 51 18', 410, 10, 81, 45, 2, 8 ),
	array( '0 0 32 32', 'M16 16 C 16 13, 20 13, 20 16 C 20 20, 13 21, 12 16 C 11 10, 21 8, 24 15 C 27 22, 18 28, 11 25 C 4 22, 4 10, 11 6 C 18 2, 28 5, 30 12', 430, 420, 58, 58, 3, 0 ),
	array( '0 0 52 24', 'M3 16 C 12 4, 24 4, 31 12 S 44 20, 49 6', -20, 430, 73, 34, 2, 20 ),
);
?>
<section class="a11y-hero" aria-labelledby="a11y-hero-title">
	<div class="a11y-hero__inner container">
		<div class="a11y-hero__text">
			<h1 id="a11y-hero-title" class="a11y-hero__title"><?php echo esc_html( $clind_a11y['title'] ); ?></h1>
			<?php if ( $clind_a11y['lead'] ) : ?>
				<p class="a11y-hero__lead lead"><?php echo esc_html( $clind_a11y['lead'] ); ?></p>
			<?php endif; ?>
			<?php if ( $clind_a11y['text'] ) : ?>
				<p class="a11y-hero__more muted"><?php echo esc_html( $clind_a11y['text'] ); ?></p>
			<?php endif; ?>
		</div>

		<div class="a11y-hero__art" data-a11y-tilt>
			<?php /* One sparkle shape for every spark on the stage */ ?>
			<svg class="a11y-hero__defs" aria-hidden="true" focusable="false">
				<symbol id="a11y-spark" viewBox="0 0 24 24"><path fill="currentColor" d="M12 2 C 12.6 8, 16 11.4, 22 12 C 16 12.6, 12.6 16, 12 22 C 11.4 16, 8 12.6, 2 12 C 8 11.4, 11.4 8, 12 2 Z" /></symbol>
			</svg>

			<div class="a11y-orbit">
				<div class="a11y-orbit__layer a11y-orbit__rings" aria-hidden="true"><i></i><i></i><i></i></div>

				<?php foreach ( $clind_sparks as $clind_layer => $clind_list ) : ?>
					<div class="a11y-orbit__layer a11y-orbit__layer--<?php echo esc_attr( $clind_layer ); ?>" aria-hidden="true">
						<?php foreach ( $clind_list as $clind_s ) : ?>
							<svg class="a11y-orbit__star a11y-c<?php echo absint( $clind_s[3] ); ?>" style="<?php echo esc_attr( sprintf( '--sz:%d;--x:%d;--y:%d;--d:%ss', $clind_s[0], $clind_s[1], $clind_s[2], $clind_s[4] ) ); ?>" focusable="false"><use href="#a11y-spark" /></svg>
						<?php endforeach; ?>
					</div>
				<?php endforeach; ?>

				<div class="a11y-orbit__ring" aria-hidden="true">
					<?php foreach ( $clind_people as $clind_i => $clind_person ) : ?>
						<span class="a11y-orbit__person" style="<?php echo esc_attr( '--a:' . ( 45 * $clind_i ) . 'deg' ); ?>">
							<span class="a11y-orbit__upright">
								<?php clind_a11y_person( $clind_person ); ?>
								<?php foreach ( array( 1, 3, 2 ) as $clind_n => $clind_c ) : ?>
									<svg class="a11y-orbit__burst a11y-orbit__burst--<?php echo absint( $clind_n + 1 ); ?> a11y-c<?php echo absint( $clind_c ); ?>" focusable="false"><use href="#a11y-spark" /></svg>
								<?php endforeach; ?>
							</span>
						</span>
					<?php endforeach; ?>
				</div>

				<div class="a11y-orbit__layer a11y-orbit__layer--doodles" aria-hidden="true">
					<?php foreach ( $clind_doodles as $clind_i => $clind_d ) : ?>
						<svg class="a11y-orbit__doodle a11y-c<?php echo absint( $clind_d[6] ); ?>" viewBox="<?php echo esc_attr( $clind_d[0] ); ?>" style="<?php echo esc_attr( sprintf( '--x:%d;--y:%d;--w:%d;--h:%d;--turn:%ddeg;--i:%d', $clind_d[2], $clind_d[3], $clind_d[4], $clind_d[5], $clind_d[7], $clind_i ) ); ?>" focusable="false"><path pathLength="1" d="<?php echo esc_attr( $clind_d[1] ); ?>" /></svg>
					<?php endforeach; ?>
				</div>

				<?php if ( $clind_a11y['quote'] ) : ?>
					<figure class="a11y-orbit__core">
						<blockquote class="a11y-orbit__quote">
							<p><?php echo clind_a11y_quote_html( $clind_a11y['quote'], $clind_a11y['highlight'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped piece by piece in clind_a11y_quote_html() ?></p>
						</blockquote>
						<?php if ( $clind_a11y['quote_by'] ) : ?>
							<figcaption class="a11y-orbit__by">– <?php echo esc_html( $clind_a11y['quote_by'] ); ?></figcaption>
						<?php endif; ?>
					</figure>
				<?php endif; ?>
			</div>

			<?php /* Where a finger grabs the stage on touch screens, over the outer ring (js/a11y-hero.js) */ ?>
			<span class="a11y-hero__grab" aria-hidden="true"></span>
		</div>
	</div>
</section>
