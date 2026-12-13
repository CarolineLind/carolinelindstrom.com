<?php
/**
 * The zoom test in "Zoomtestning" (inc/accessibility-zoom.php): a heading
 * with the full screen button, the template switch and the test modes, then
 * the window with a product page and the status line beside the sliders.
 * Stacked, the window sticks above the sliders (components/a11y-zoom.css).
 * The full screen button moves the whole test into the dialog after it
 * (components/a11y-zoom-full.css), and back.
 *
 * @package carolinelindstrom
 */

$clind_id      = $args['id'];
$clind_hints   = $args['hints'];
$clind_texts   = $args['texts'];
$clind_check   = '<svg class="a11y-zoom__check" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12l5 5 9-10" /></svg>';
$clind_allow   = array(
	'svg'  => array(
		'class'           => true,
		'width'           => true,
		'height'          => true,
		'viewbox'         => true,
		'fill'            => true,
		'stroke'          => true,
		'stroke-width'    => true,
		'stroke-linecap'  => true,
		'stroke-linejoin' => true,
		'aria-hidden'     => true,
		'focusable'       => true,
	),
	'path' => array( 'd' => true ),
);
$clind_presets = array(
	'mobile'  => __( 'Mobil 320 px', 'carolinelindstrom' ),
	'text'    => __( '200 % text', 'carolinelindstrom' ),
	'spacing' => __( 'Textavstånd', 'carolinelindstrom' ),
);
?>
<section class="a11y-zoom" data-a11y-zoom aria-labelledby="<?php echo esc_attr( $clind_id . '-title' ); ?>" data-zoom-text="<?php echo esc_attr( wp_json_encode( $clind_texts ) ); ?>">
	<div class="a11y-zoom__top">
		<div class="a11y-zoom__heading">
			<h3 class="a11y-zoom__title" id="<?php echo esc_attr( $clind_id . '-title' ); ?>"><?php esc_html_e( 'Testa själv', 'carolinelindstrom' ); ?></h3>
			<p class="a11y-zoom__sub"><?php esc_html_e( 'Få den gamla mallen att spricka – och se hur den nya klarar samma sak', 'carolinelindstrom' ); ?></p>
		</div>

		<?php /* Its visible word is the start of its name (WCAG 2.5.3); the script swaps both when the dialog opens */ ?>
		<button
			class="a11y-zoom__full"
			type="button"
			data-zoom-full="<?php echo esc_attr( $clind_id . '-full' ); ?>"
			aria-label="<?php esc_attr_e( 'Helskärm', 'carolinelindstrom' ); ?>"
			data-text-open="<?php esc_attr_e( 'Helskärm', 'carolinelindstrom' ); ?>"
			data-text-close="<?php esc_attr_e( 'Stäng', 'carolinelindstrom' ); ?>"
			data-name-close="<?php esc_attr_e( 'Stäng helskärm', 'carolinelindstrom' ); ?>"
		>
			<svg class="a11y-zoom__full-icon a11y-zoom__full-icon--open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5" /></svg>
			<svg class="a11y-zoom__full-icon a11y-zoom__full-icon--close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18" /></svg>
			<span data-zoom-full-text aria-hidden="true"><?php esc_html_e( 'Helskärm', 'carolinelindstrom' ); ?></span>
		</button>
	</div>

	<div class="a11y-zoom__bar">
		<fieldset class="a11y-zoom__seg">
			<legend class="sr-only"><?php esc_html_e( 'Vilken mall visas', 'carolinelindstrom' ); ?></legend>
			<label class="a11y-zoom__seg-option">
				<input type="radio" name="<?php echo esc_attr( $clind_id . '-tpl' ); ?>" value="old" data-zoom-tpl checked>
				<span><?php esc_html_e( 'Gamla mallen', 'carolinelindstrom' ); ?></span>
			</label>
			<label class="a11y-zoom__seg-option">
				<input type="radio" name="<?php echo esc_attr( $clind_id . '-tpl' ); ?>" value="new" data-zoom-tpl>
				<span><?php esc_html_e( 'Nya mallen', 'carolinelindstrom' ); ?></span>
			</label>
			<?php /* The plate behind the chosen template, which slides between them (a11y-zoom.css) */ ?>
			<span class="a11y-zoom__seg-plate" aria-hidden="true"></span>
		</fieldset>

		<div class="a11y-zoom__presets" role="group" aria-labelledby="<?php echo esc_attr( $clind_id . '-presets' ); ?>">
			<span class="a11y-zoom__presets-label" id="<?php echo esc_attr( $clind_id . '-presets' ); ?>"><?php esc_html_e( 'Testa ett läge:', 'carolinelindstrom' ); ?></span>
			<?php foreach ( $clind_presets as $clind_key => $clind_label ) : ?>
				<button class="a11y-zoom__chip a11y-zoom__chip--<?php echo esc_attr( $clind_key ); ?>" type="button" data-zoom-preset="<?php echo esc_attr( $clind_key ); ?>" aria-pressed="false">
					<?php echo wp_kses( $clind_check, $clind_allow ); ?>
					<?php echo esc_html( $clind_label ); ?>
				</button>
			<?php endforeach; ?>
		</div>
	</div>

	<div class="a11y-zoom__inner">
		<div class="a11y-zoom__stage">
			<div class="a11y-zoom__window" role="img" aria-label="<?php echo esc_attr( $clind_texts['previewNew'] ); ?>">
				<div class="a11y-zoom__chrome" aria-hidden="true">
					<i></i><i></i><i></i>
					<span class="a11y-zoom__url">exempel.se/vassle</span>
				</div>
				<?php /* The new template without JavaScript; the script switches to the old one, the switch's start */ ?>
				<div class="a11y-zoom__page" data-zoom-page aria-hidden="true">
					<div class="a11y-zoom__head">
						<span class="a11y-zoom__logo">&lt;cl&gt;</span>
						<span class="a11y-zoom__nav" data-zoom-part="nav">
							<span><?php esc_html_e( 'Nyheter', 'carolinelindstrom' ); ?></span>
							<span><?php esc_html_e( 'Träning', 'carolinelindstrom' ); ?></span>
							<span><?php esc_html_e( 'Kosttillskott', 'carolinelindstrom' ); ?></span>
							<span><?php esc_html_e( 'Rea', 'carolinelindstrom' ); ?></span>
						</span>
						<span class="a11y-zoom__menu">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M4 7h16M4 12h16M4 17h16" /></svg>
							<?php esc_html_e( 'Meny', 'carolinelindstrom' ); ?>
						</span>
					</div>
					<div class="a11y-zoom__card">
						<div class="a11y-zoom__image">
							<svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10 14 C 22 11, 44 12, 55 13 C 56 24, 55 40, 54 51 C 40 53, 22 52, 9 50 C 8 38, 9 25, 10 14 Z" /><path d="M24 22 C 27 21, 28 25, 25 26 C 21 27, 20 22, 24 22 Z" /><path d="M11 43 C 17 36, 21 32, 25 37 C 28 40, 31 41, 35 36 C 39 31, 44 33, 53 42" /></svg>
						</div>
						<div class="a11y-zoom__info">
							<p class="a11y-zoom__product" data-zoom-part="title"><?php esc_html_e( 'Vassleproteinisolat Choklad 1 kg', 'carolinelindstrom' ); ?></p>
							<p class="a11y-zoom__price"><?php esc_html_e( '349 kr', 'carolinelindstrom' ); ?></p>
							<p class="a11y-zoom__desc"><?php esc_html_e( 'Krämigt proteinpulver med riktig kakao. Blandas enkelt i mjölk eller vatten – perfekt efter passet.', 'carolinelindstrom' ); ?></p>
							<span class="a11y-zoom__buy" data-zoom-part="buy"><?php esc_html_e( 'Lägg i varukorg', 'carolinelindstrom' ); ?></span>
						</div>
					</div>
				</div>
			</div>

			<p class="a11y-zoom__meta">
				<?php
				printf(
					/* translators: 1: the window's width, 2: the zoom it matches on a 1 280 px screen */
					esc_html__( 'Fönsterbredd %1$s · ≈ %2$s zoom på en 1 280 px skärm', 'carolinelindstrom' ),
					'<span data-zoom-out="vw">560 px</span>',
					'<span data-zoom-out="zoom">' . esc_html( clind_zoom_percent( 560 ) ) . '</span>'
				);
				?>
			</p>

			<p class="a11y-zoom__status" data-zoom-status role="status">
				<span class="a11y-zoom__status-icon" aria-hidden="true"></span>
				<span><b data-zoom-status-head><?php echo esc_html( $clind_texts['okHead'] ); ?></b> <span data-zoom-status-text><?php echo esc_html( $clind_texts['okOld'] ); ?></span></span>
			</p>
		</div>

		<div class="a11y-zoom__controls">
			<button class="a11y-zoom__adv-toggle" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( $clind_id . '-adv' ); ?>">
				<?php esc_html_e( 'Justera själv', 'carolinelindstrom' ); ?>
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 9l6 6 6-6" /></svg>
			</button>

			<div class="a11y-zoom__adv" id="<?php echo esc_attr( $clind_id . '-adv' ); ?>">
				<?php foreach ( $args['groups'] as $clind_group_key => $clind_group ) : ?>
					<fieldset class="a11y-zoom__group">
						<legend class="a11y-zoom__group-title"><?php echo esc_html( $clind_group['legend'] ); ?></legend>

						<?php
						foreach ( $clind_group['fields'] as $clind_name => $clind_field ) :
							list( $clind_label, $clind_min, $clind_max, $clind_step, $clind_value ) = $clind_field;
							$clind_input = $clind_id . '-' . $clind_name;
							$clind_shown = clind_zoom_format( $clind_name, $clind_value );
							$clind_hint  = isset( $clind_hints[ $clind_name ] ) ? $clind_input . '-hint' : ( 'reading' === $clind_group_key ? $clind_id . '-reading-hint' : '' );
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
										aria-describedby="<?php echo esc_attr( $clind_hint ); ?>"
									<?php endif; ?>
								>
								<?php if ( 'vw' === $clind_name ) : ?>
									<?php /* The 320 px mark (WCAG 1.4.10); the script moves it when the slider's range changes */ ?>
									<div class="a11y-zoom__ticks" aria-hidden="true">
										<span class="a11y-zoom__tick" data-zoom-tick="320" style="--a11y-zoom-tick: <?php echo esc_attr( round( ( 320 - $clind_min ) / ( $clind_max - $clind_min ) * 100, 2 ) ); ?>%">320 px</span>
									</div>
								<?php endif; ?>
								<?php if ( isset( $clind_hints[ $clind_name ] ) ) : ?>
									<span class="a11y-zoom__hint" id="<?php echo esc_attr( $clind_input . '-hint' ); ?>"><?php echo wp_kses_post( $clind_hints[ $clind_name ] ); ?></span>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>

						<?php if ( 'reading' === $clind_group_key ) : ?>
							<span class="a11y-zoom__hint" id="<?php echo esc_attr( $clind_id . '-reading-hint' ); ?>"><?php echo wp_kses_post( $clind_hints['group'] ); ?></span>
						<?php endif; ?>
					</fieldset>
				<?php endforeach; ?>

				<button class="a11y-zoom__reset" type="button" data-zoom-reset>
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 12a8 8 0 1 0 2.4-5.7" /><path d="M4 4v4.5h4.5" /></svg>
					<?php esc_html_e( 'Återställ allt', 'carolinelindstrom' ); ?>
				</button>
			</div>
		</div>
	</div>
</section>

<dialog class="a11y-zoom-full" id="<?php echo esc_attr( $clind_id . '-full' ); ?>" aria-labelledby="<?php echo esc_attr( $clind_id . '-title' ); ?>"></dialog>
