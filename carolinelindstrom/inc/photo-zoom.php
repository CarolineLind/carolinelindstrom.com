<?php
/* --------------------------------------------------
 * ------------------- PHOTO ZOOM -------------------
 * -------------------------------------------------- */

/*
Zoomed polaroids on "Om mig": every polaroid with a photo (the hero's three
and the about-polaroid groups in the content) gets a magnifier button in its
lower right corner. It moves the polaroid to the middle of the window at the
photo's full size, in a modal <dialog> (js/photo-zoom.js).
This prints the markup the script fills in, so its words can be translated:
the button (a <template>, copied into each polaroid) and the dialog.
Styles: components/photo-zoom.css. Decision: docs/decisions/0016-photo-zoom.md.
*/

function clind_photo_zoom_markup() {
	if ( ! is_page( 'om-mig' ) ) {
		return;
	}
	?>
	<template id="clind-zoom-button">
		<button class="photo-zoom__button photo-zoom__button--open" type="button">
			<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true" focusable="false"><circle cx="10.5" cy="10.5" r="6.5" /><path d="M15.5 15.5L20.5 20.5" /></svg>
			<span class="sr-only"><?php esc_html_e( 'Förstora bilden', 'carolinelindstrom' ); ?></span>
		</button>
	</template>

	<dialog class="photo-zoom" id="clind-photo-zoom" aria-label="<?php esc_attr_e( 'Förstorad bild', 'carolinelindstrom' ); ?>">
		<figure class="photo-zoom__polaroid">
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
