<?php
/**
 * The zoom test in "Zoomtestning" (inc/accessibility-zoom.php): the example
 * page in its window, then the sliders. Stacked, the window sticks above the
 * sliders (components/a11y-zoom.css). The button beside "Testa själv" moves
 * the whole test into the dialog after it, which fills the window
 * (components/a11y-zoom-full.css), and back.
 *
 * @package carolinelindstrom
 */

$clind_id     = $args['id'];
$clind_fields = $args['fields'];
?>
<div class="a11y-zoom" data-a11y-zoom>
	<div class="a11y-zoom__inner">
		<div class="a11y-zoom__stage">
			<div class="a11y-zoom__window" role="group" aria-label="<?php esc_attr_e( 'Exempel på en enkel webbsida', 'carolinelindstrom' ); ?>">
				<div class="a11y-zoom__bar" aria-hidden="true">
					<i></i><i></i><i></i>
					<span class="a11y-zoom__url">exempel.se</span>
				</div>
				<div class="a11y-zoom__page">
					<div class="a11y-zoom__head">
						<span class="a11y-zoom__logo">&lt;cl&gt;</span>
						<span class="a11y-zoom__menu">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
							<?php esc_html_e( 'Meny', 'carolinelindstrom' ); ?>
						</span>
					</div>
					<p class="a11y-zoom__heading"><?php esc_html_e( 'Hjälpmedel och verktyg för alla', 'carolinelindstrom' ); ?></p>
					<p class="a11y-zoom__text"><?php esc_html_e( 'En responsiv sida anpassar sig inte bara efter skärmstorleken, utan också efter zoom, textstorlek och andra textanpassningar – utan att något klipps av.', 'carolinelindstrom' ); ?></p>
					<span class="a11y-zoom__button"><?php esc_html_e( 'Till butiken', 'carolinelindstrom' ); ?></span>
				</div>
			</div>
			<p class="a11y-zoom__meta">
				<?php
				printf(
					/* translators: 1: the window's width, 2: the zoom it matches */
					esc_html__( 'Fönsterbredd %1$s · motsvarar ca %2$s zoom', 'carolinelindstrom' ),
					'<span data-zoom-out="vw">560 px</span>',
					'<span data-zoom-out="zoom">100 %</span>'
				);
				?>
			</p>
		</div>

		<div class="a11y-zoom__controls" role="group" aria-labelledby="<?php echo esc_attr( $clind_id . '-title' ); ?>">
			<div class="a11y-zoom__top">
				<p class="a11y-zoom__title" id="<?php echo esc_attr( $clind_id . '-title' ); ?>"><?php esc_html_e( 'Testa själv', 'carolinelindstrom' ); ?></p>

				<?php /* Its words are its tooltip and its name; the script swaps them when the dialog opens */ ?>
				<button
					class="a11y-zoom__full"
					type="button"
					data-zoom-full="<?php echo esc_attr( $clind_id . '-full' ); ?>"
					data-label-open="<?php esc_attr_e( 'Fullskärmsläge', 'carolinelindstrom' ); ?>"
					data-label-close="<?php esc_attr_e( 'Stäng fullskärmsläge', 'carolinelindstrom' ); ?>"
				>
					<svg class="a11y-zoom__full-icon a11y-zoom__full-icon--open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 9V4h5M15 4h5v5M20 15v5h-5M9 20H4v-5" /></svg>
					<svg class="a11y-zoom__full-icon a11y-zoom__full-icon--close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18" /></svg>
					<span class="a11y-zoom__tip" data-zoom-full-label><?php esc_html_e( 'Fullskärmsläge', 'carolinelindstrom' ); ?></span>
				</button>
			</div>

			<?php
			foreach ( $clind_fields as $clind_name => $clind_field ) :
				list( $clind_label, $clind_min, $clind_max, $clind_step, $clind_value, $clind_hint ) = $clind_field;
				$clind_input = $clind_id . '-' . $clind_name;
				$clind_shown = clind_zoom_format( $clind_name, $clind_value );
				?>
				<div class="a11y-zoom__field">
					<div class="a11y-zoom__label">
						<label for="<?php echo esc_attr( $clind_input ); ?>"><?php echo esc_html( $clind_label ); ?></label>
						<?php /* The same value reaches screen readers through aria-valuetext, so this one isn't read twice */ ?>
						<span class="a11y-zoom__value" data-zoom-out="<?php echo esc_attr( $clind_name ); ?>" aria-hidden="true"><?php echo esc_html( $clind_shown ); ?></span>
					</div>
					<input
						class="a11y-zoom__range"
						id="<?php echo esc_attr( $clind_input ); ?>"
						type="range"
						data-zoom="<?php echo esc_attr( $clind_name ); ?>"
						min="<?php echo esc_attr( $clind_min ); ?>"
						max="<?php echo esc_attr( $clind_max ); ?>"
						step="<?php echo esc_attr( $clind_step ); ?>"
						value="<?php echo esc_attr( $clind_value ); ?>"
						aria-valuetext="<?php echo esc_attr( $clind_shown ); ?>"
						<?php if ( $clind_hint ) : ?>
							aria-describedby="<?php echo esc_attr( $clind_input . '-hint' ); ?>"
						<?php endif; ?>
					>
					<?php if ( $clind_hint ) : ?>
						<span class="a11y-zoom__hint" id="<?php echo esc_attr( $clind_input . '-hint' ); ?>"><?php echo esc_html( $clind_hint ); ?></span>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>

			<button class="a11y-zoom__reset" type="button" data-zoom-reset><?php esc_html_e( 'Återställ', 'carolinelindstrom' ); ?></button>
		</div>
	</div>
</div>

<dialog class="a11y-zoom-full" id="<?php echo esc_attr( $clind_id . '-full' ); ?>" aria-labelledby="<?php echo esc_attr( $clind_id . '-title' ); ?>"></dialog>
