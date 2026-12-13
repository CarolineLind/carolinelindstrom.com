<?php
/* --------------------------------------------------
 * ------------------- PHOTO ZOOM -------------------
 * -------------------------------------------------- */

/*
Zoomed photos: a magnifier button on each photo moves it to the middle of
the window at the photo's full size, in a modal <dialog> (js/photo-zoom.js).
On "Om mig" the photos are polaroids (the hero's three and the
about-polaroid groups in the content) and stay polaroids when zoomed. On
"Tillgänglighet" the images in "Undertexter", the case sections and
"Avslutningsvis" zoom as they are, without a frame.
This prints the markup the script fills in, so its words can be translated:
the button (a <template>, copied into each photo) and the dialog, which
names the photos to zoom (data-zoom-targets).
Styles: components/photo-zoom.css. Decisions: docs/decisions/0016-photo-zoom.md
and 0026-a11y-zoom-modes.md.
*/

/*
Which photos zoom on the page, and how they look zoomed: "polaroid" (white
frame, tape) or "plain". Null on pages without zoom
*/
function clind_photo_zoom_setup() {
	if ( is_page( 'om-mig' ) ) {
		return array(
			'variant' => 'polaroid',
			'targets' => '[data-about-photo], .about-polaroid',
		);
	}

	if ( is_page( 'tillganglighet' ) ) {
		return array(
			'variant' => 'plain',
			'targets' => '.a11y-subtitles .wp-block-image, .a11y-case .wp-block-image, .a11y-result .wp-block-image',
		);
	}

	return null;
}

function clind_photo_zoom_markup() {
	$setup = clind_photo_zoom_setup();

	if ( ! $setup ) {
		return;
	}
	?>
	<template id="clind-zoom-button">
		<button class="photo-zoom__button photo-zoom__button--open" type="button">
			<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true" focusable="false"><circle cx="10.5" cy="10.5" r="6.5" /><path d="M15.5 15.5L20.5 20.5" /></svg>
			<span class="sr-only"><?php esc_html_e( 'Förstora bilden', 'carolinelindstrom' ); ?></span>
		</button>
	</template>

	<dialog class="photo-zoom photo-zoom--<?php echo esc_attr( $setup['variant'] ); ?>" id="clind-photo-zoom" data-zoom-targets="<?php echo esc_attr( $setup['targets'] ); ?>" aria-label="<?php esc_attr_e( 'Förstorad bild', 'carolinelindstrom' ); ?>">
		<figure class="photo-zoom__frame">
			<img class="photo-zoom__img" src="data:," alt="">
			<figcaption class="photo-zoom__caption" hidden></figcaption>
			<button class="photo-zoom__button photo-zoom__button--close" type="button" autofocus>
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18" /></svg>
				<span class="sr-only"><?php esc_html_e( 'Stäng den förstorade bilden', 'carolinelindstrom' ); ?></span>
			</button>
		</figure>
	</dialog>
	<?php
}
add_action( 'wp_footer', 'clind_photo_zoom_markup' );
