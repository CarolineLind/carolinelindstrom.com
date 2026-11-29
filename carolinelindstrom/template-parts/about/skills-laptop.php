<?php
/*
The laptop in "Färdigheter" (inc/about-skills.php adds it to the about-skills
group; components/about-skills.css, js/about-skills.js). Hidden without
JavaScript: the levels' lists say the same in words.
The canvas is drawn by three.js once the section comes near the screen. The
tooltip only repeats what the lists say, for the pointer, so it's hidden
from screen readers. The joystick turns and tilts the laptop; its middle
button pauses the turning, and shows only with motion on. "Visa alla" is
moved under the levels by the script and shows while a level is chosen.
*/

$clind_arrow = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="%s" /></svg>';

$clind_joystick = array(
	'up'    => array( __( 'Luta uppåt', 'carolinelindstrom' ), 'M6 15l6-6 6 6' ),
	'left'  => array( __( 'Vrid åt vänster', 'carolinelindstrom' ), 'M15 6l-6 6 6 6' ),
	'down'  => array( __( 'Luta nedåt', 'carolinelindstrom' ), 'M6 9l6 6 6-6' ),
	'right' => array( __( 'Vrid åt höger', 'carolinelindstrom' ), 'M9 6l6 6-6 6' ),
);

$clind_svg = array(
	'svg'  => array(
		'viewbox'         => true,
		'width'           => true,
		'height'          => true,
		'fill'            => true,
		'stroke'          => true,
		'stroke-width'    => true,
		'stroke-linecap'  => true,
		'stroke-linejoin' => true,
		'aria-hidden'     => true,
		'focusable'       => true,
		'class'           => true,
	),
	'path' => array( 'd' => true ),
);

?>
<div class="skills-laptop" data-skills-laptop data-three="<?php echo esc_url( get_template_directory_uri() . '/assets/js/vendor/three.min.js' ); ?>" data-stickers="<?php echo esc_attr( wp_json_encode( clind_skills_sticker_data() ) ); ?>">
	<canvas class="skills-laptop__canvas" role="img" aria-label="<?php esc_attr_e( 'En laptop i 3D med en sticker för varje språk, ramverk och verktyg i listorna.', 'carolinelindstrom' ); ?>"></canvas>

	<div class="skills-laptop__tip" aria-hidden="true" hidden>
		<b class="skills-laptop__tip-name"></b>
		<span class="skills-laptop__tip-level"><span class="skills-laptop__tip-stars"></span><span class="skills-laptop__tip-text"></span></span>
	</div>

	<p class="skills-laptop__hint" aria-hidden="true">
		<span class="skills-laptop__hint-mouse"><?php esc_html_e( 'Dra för att snurra · hovra över en sticker', 'carolinelindstrom' ); ?></span>
		<span class="skills-laptop__hint-touch"><?php esc_html_e( 'Dra för att snurra · tryck på en sticker', 'carolinelindstrom' ); ?></span>
	</p>

	<div class="skills-joystick" role="group" aria-label="<?php esc_attr_e( 'Styr laptopen', 'carolinelindstrom' ); ?>">
		<?php foreach ( $clind_joystick as $clind_dir => $clind_button ) : ?>
			<button class="skills-joystick__button skills-joystick__button--<?php echo esc_attr( $clind_dir ); ?>" type="button" data-skills-turn="<?php echo esc_attr( $clind_dir ); ?>" aria-label="<?php echo esc_attr( $clind_button[0] ); ?>">
				<?php echo wp_kses( sprintf( $clind_arrow, $clind_button[1] ), $clind_svg ); ?>
			</button>
		<?php endforeach; ?>
		<button class="skills-joystick__button skills-joystick__button--pause" type="button" data-skills-pause aria-label="<?php esc_attr_e( 'Pausa rotationen', 'carolinelindstrom' ); ?>" data-label-paused="<?php esc_attr_e( 'Starta rotationen', 'carolinelindstrom' ); ?>" data-label-playing="<?php esc_attr_e( 'Pausa rotationen', 'carolinelindstrom' ); ?>">
			<?php echo wp_kses( sprintf( $clind_arrow, 'M9 6v12M15 6v12' ), $clind_svg ); ?>
			<?php echo wp_kses( str_replace( '<svg ', '<svg class="skills-joystick__play" ', sprintf( $clind_arrow, 'M9 6l10 6-10 6z' ) ), $clind_svg ); ?>
		</button>
	</div>
</div>
<p class="about-skills__filter-intro"><?php esc_html_e( 'Välj en nivå för att se vilka stickers som hör till den.', 'carolinelindstrom' ); ?></p>
<button class="about-skills__reset" type="button" data-skills-reset hidden><?php esc_html_e( 'Visa alla', 'carolinelindstrom' ); ?></button>
<p class="sr-only" aria-live="polite" data-skills-status></p>
