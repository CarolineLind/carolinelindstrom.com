<?php
/* --------------------------------------------------
 * -------------------- ENQUEUE ---------------------
 * -------------------------------------------------- */

/* Version from the file's modified time so the browser never shows stale CSS while we build */
function clind_asset_version( $path ) {
	$file = get_template_directory() . '/' . $path;
	return file_exists( $file ) ? (string) filemtime( $file ) : wp_get_theme()->get( 'Version' );
}

function clind_enqueue_styles() {
	/* Load order matters: fonts and tokens first, then base, layout and components */
	$styles = array(
		'cl-fonts'       => 'assets/css/base/fonts.css',
		'cl-tokens'      => 'assets/css/base/tokens.css',
		'cl-reset'       => 'assets/css/base/reset.css',
		'cl-typography'  => 'assets/css/base/typography.css',
		'cl-utilities'   => 'assets/css/base/utilities.css',
		'cl-header'      => 'assets/css/layout/header.css',
		'cl-footer'      => 'assets/css/layout/footer.css',
		'cl-content'     => 'assets/css/layout/content.css',
		'cl-logo'        => 'assets/css/components/logo.css',
		'cl-toggles'     => 'assets/css/components/toggles.css',
		'cl-menu-btn'    => 'assets/css/components/menu-button.css',
		'cl-nav-ind'     => 'assets/css/components/nav-indicator.css',
		'cl-progress'    => 'assets/css/components/scroll-progress.css',
		'cl-prefs'       => 'assets/css/components/preferences.css',
		'cl-intro'       => 'assets/css/components/intro.css',
		'cl-embed'       => 'assets/css/components/embed.css',
		'cl-footer-nav'  => 'assets/css/components/footer-nav.css',
		'cl-contact'     => 'assets/css/components/contact.css',
		'cl-sky'         => 'assets/css/components/sky.css',
		'cl-socials'     => 'assets/css/components/contact-socials.css',
		'cl-start-hero'  => 'assets/css/components/start-hero.css',
		'cl-hero-shapes' => 'assets/css/components/hero-shapes.css',
		'cl-hero-scroll' => 'assets/css/components/start-hero-scroll.css',
		'cl-banner'      => 'assets/css/components/keyword-banner.css',
		'cl-banner-ring' => 'assets/css/components/keyword-ring.css',
		'cl-read-more'   => 'assets/css/components/read-more.css',
		'cl-read-pin'    => 'assets/css/components/read-more-pin.css',
		'cl-notebook'    => 'assets/css/components/notebook.css',
		'cl-code'        => 'assets/css/components/code-editor.css',
		'cl-code-tree'   => 'assets/css/components/code-editor-tree.css',
		'cl-code-type'   => 'assets/css/components/code-editor-typing.css',
		'cl-page-meta'   => 'assets/css/components/page-meta.css',
		'cl-about-hero'  => 'assets/css/components/about-hero.css',
		'cl-about-stk'   => 'assets/css/components/about-stickers.css',
		'cl-about-story' => 'assets/css/components/about-story.css',
		'cl-about-skill' => 'assets/css/components/about-skills.css',
		'cl-about-lapt'  => 'assets/css/components/about-skills-laptop.css',
		'cl-about-irl'   => 'assets/css/components/about-irl.css',
		'cl-photo-zoom'  => 'assets/css/components/photo-zoom.css',
		'cl-a11y-hero'   => 'assets/css/components/a11y-hero.css',
		'cl-a11y-orbit'  => 'assets/css/components/a11y-orbit.css',
		'cl-a11y-people' => 'assets/css/components/a11y-orbit-people.css',
		'cl-a11y-quote'  => 'assets/css/components/a11y-quote.css',
		'cl-a11y-subs'   => 'assets/css/components/a11y-subtitles.css',
		'cl-a11y-wcag'   => 'assets/css/components/a11y-wcag.css',
		'cl-a11y-case'   => 'assets/css/components/a11y-case.css',
		'cl-a11y-code'   => 'assets/css/components/a11y-code.css',
		'cl-a11y-keys'   => 'assets/css/components/a11y-keys.css',
		'cl-a11y-zoom'   => 'assets/css/components/a11y-zoom.css',
		'cl-a11y-zoom-b' => 'assets/css/components/a11y-zoom-bar.css',
		'cl-a11y-zoom-c' => 'assets/css/components/a11y-zoom-controls.css',
		'cl-a11y-zoom-w' => 'assets/css/components/a11y-zoom-window.css',
		'cl-a11y-zoom-f' => 'assets/css/components/a11y-zoom-full.css',
		'cl-a11y-result' => 'assets/css/components/a11y-result.css',
		'cl-a11y-more'   => 'assets/css/components/a11y-more.css',
		'cl-a11y-talks'  => 'assets/css/components/a11y-talks.css',
		'cl-a11y-favs'   => 'assets/css/components/a11y-favs.css',
		'cl-perf-hero'   => 'assets/css/components/perf-hero.css',
		'cl-perf-case'   => 'assets/css/components/perf-case.css',
		'cl-perf-vitals' => 'assets/css/components/perf-vitals.css',
		'cl-perf-demo'   => 'assets/css/components/perf-demo.css',
		'cl-perf-pin'    => 'assets/css/components/perf-pin.css',
		'cl-reveal'      => 'assets/css/components/reveal.css',
	);

	$previous = array();
	foreach ( $styles as $handle => $path ) {
		wp_enqueue_style( $handle, get_template_directory_uri() . '/' . $path, $previous, clind_asset_version( $path ) );
		$previous = array( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'clind_enqueue_styles' );

/*
The header (toggles, mobile menu) and the footer (animations on scroll): on every
page, since both are. The hero's tilt and scroll fallback, the "Läs vidare" carousel and the code
editor only on the start page; the polaroids' drag, shuffle and zoom and the laptop
(which loads three.js itself, when it comes near the screen) only on Om mig; the
orbit's tilt, the clickable keys and the image zoom only on Tillgänglighet; the
field of stars only on Prestanda.
*/
function clind_enqueue_scripts() {
	$scripts = array(
		'clind-header' => 'assets/js/header.js',
		'clind-footer' => 'assets/js/footer.js',
	);

	if ( is_front_page() ) {
		$scripts['clind-start-hero'] = 'assets/js/start-hero.js';
		$scripts['clind-read-more']  = 'assets/js/read-more.js';
		$scripts['clind-code']       = 'assets/js/code-editor.js';
	}

	if ( is_page( 'om-mig' ) ) {
		$scripts['clind-about-hero']   = 'assets/js/about-hero.js';
		$scripts['clind-about-skills'] = 'assets/js/about-skills.js';
		$scripts['clind-photo-zoom']   = 'assets/js/photo-zoom.js';
	}

	if ( is_page( 'tillganglighet' ) ) {
		$scripts['clind-a11y-hero']  = 'assets/js/a11y-hero.js';
		$scripts['clind-a11y-keys']  = 'assets/js/a11y-keys.js';
		$scripts['clind-photo-zoom'] = 'assets/js/photo-zoom.js';
	}

	if ( is_page( 'prestanda' ) ) {
		$scripts['clind-perf-hero'] = 'assets/js/perf-hero.js';
		$scripts['clind-perf-pin']  = 'assets/js/perf-pin.js';
	}

	foreach ( $scripts as $handle => $path ) {
		wp_enqueue_script(
			$handle,
			get_template_directory_uri() . '/' . $path,
			array(),
			clind_asset_version( $path ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'clind_enqueue_scripts' );

/**
 * Following a menu link: header.js leaves a "handoff" in sessionStorage, and this
 * applies it to <html> before the new page is painted (only with motion on).
 *
 *   .menu-closing        the mobile menu was open
 *   .progress-returning  the progress bar counts down from --progress-from
 *   data-nav-from        which menu link was current on the last page
 *   .header-expanding    the previous page had a compact header
 */
function clind_handoff_script() {
	?>
	<script>
	(function () {
		var root = document.documentElement;

		try {
			var handoff = JSON.parse(sessionStorage.getItem('clind-handoff'));
			sessionStorage.removeItem('clind-handoff');

			if (!handoff || root.getAttribute('data-motion') !== 'on') {
				return;
			}

			if (handoff.menu && window.matchMedia('(width <= 720px)').matches) {
				root.classList.add('menu-closing');
			}

			if (handoff.progress > .01) {
				root.style.setProperty('--progress-from', handoff.progress);
				root.classList.add('progress-returning');
			}

			if (handoff.from >= 0) {
				root.setAttribute('data-nav-from', handoff.from);
			}

			if (handoff.header) {
				root.classList.add('header-expanding');
			}

		} catch (e) {}
	})();
	</script>
	<?php
}
add_action( 'wp_head', 'clind_handoff_script', 1 );

/*
Start downloading the fonts used on the first screen right away, before the CSS
is parsed. JetBrains Mono is left out: it's only used for small labels.
crossorigin is required for fonts, even from the same domain.
*/
function clind_preload_fonts() {
	foreach ( array( 'eb-garamond', 'dm-sans' ) as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_template_directory_uri() . '/assets/fonts/' . $font . '.woff2' )
		);
	}
}
add_action( 'wp_head', 'clind_preload_fonts', 1 );
