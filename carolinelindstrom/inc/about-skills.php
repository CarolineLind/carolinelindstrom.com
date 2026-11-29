<?php
/* --------------------------------------------------
 * ------------------ ABOUT SKILLS ------------------
 * -------------------------------------------------- */

/*
"Färdigheter" on "Om mig": a laptop in 3D with a sticker on its lid for each
language, framework and tool (assets/js/about-skills.js, three.js).
The words are block editor content, in a group with the class about-skills:
an h2, an intro paragraph, then one group per level (an h3, a paragraph and a
list of names), best first. The lists decide which level a sticker belongs to,
by name. The theme owns the stickers (images and places, below) and adds the
laptop to that group when the page is rendered.
Decision: docs/decisions/0014-about-skills.md.
*/

/*
The stickers on the lid, placed as in the design (Laptop3D.dc.html), seen from
behind: x and y are the sticker's centre in % of the lid, w its width in px on
an 860 px wide lid, r its tilt in degrees. name is matched against the names
in the editor's lists (case doesn't matter).
*/
function clind_skills_stickers() {
	return array(
		array( 'react', 'React', 42.6, 85.6, 117, 7 ),
		array( 'perl', 'Perl', 41, 62.6, 77, 8 ),
		array( 'gitlab', 'GitLab', 33.9, 17.8, 96, -7 ),
		array( 'claude', 'Claude', 41.6, 34.6, 72, 9 ),
		array( 'redis', 'Redis', 55.2, 35.2, 90, -6 ),
		array( 'html', 'HTML', 49.2, 16.4, 77, 4 ),
		array( 'figma', 'Figma', 63.1, 14.8, 47, 16 ),
		array( 'css', 'CSS', 61.7, 86.1, 87, -8 ),
		array( 'photoshop', 'Photoshop', 54, 66.3, 82, -8 ),
		array( 'vue', 'Vue', 27.6, 75.9, 126, -18 ),
		array( 'java', 'Java', 68.4, 31.4, 78, -11 ),
		array( 'sql', 'SQL', 69.3, 53.7, 125, -6 ),
		array( 'php', 'PHP', 83.9, 43.8, 104, 16 ),
		array( 'typescript', 'TypeScript', 75.6, 72.5, 102, -17 ),
		array( 'yaml', 'YAML', 19.3, 20, 72, 7 ),
		array( 'nextjs', 'Next.js', 13.6, 58.3, 75, -6 ),
		array( 'javascript', 'JavaScript', 26.4, 43.5, 132, -8 ),
		array( 'github', 'GitHub', 80.9, 23.3, 73, 11 ),
	);
}

/* The stickers as the script wants them: name, image URL and place */
function clind_skills_sticker_data() {
	$base = get_template_directory_uri() . '/assets/images/skills/';

	return array_map(
		function ( $sticker ) use ( $base ) {
			return array(
				'name' => $sticker[1],
				'src'  => $base . $sticker[0] . '.webp',
				'x'    => $sticker[2],
				'y'    => $sticker[3],
				'w'    => $sticker[4],
				'r'    => $sticker[5],
			);
		},
		clind_skills_stickers()
	);
}

/*
Adds the laptop to the about-skills group, after the levels (the CSS places
it beside them), and a decorative meter after each level's name: three stars,
filled for how good, best level first.
*/
function clind_skills_render_group( $html, $block ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';

	if ( is_admin() || ! preg_match( '/(^|\s)about-skills(\s|$)/', $class ) ) {
		return $html;
	}

	$levels = 0;
	$html   = preg_replace_callback(
		'#(<h3\b[^>]*>)(.*?)(</h3>)#is',
		function ( $m ) use ( &$levels ) {
			$filled = max( 0, 3 - $levels );
			++$levels;
			return $m[1] . '<span class="about-skills__level-name">' . $m[2] . '</span>' . clind_skills_meter( $filled ) . $m[3];
		},
		$html
	);

	ob_start();
	get_template_part( 'template-parts/about/skills-laptop' );
	$laptop = ob_get_clean();

	/*
	Before the first level (the first group inside this one), so the tab order
	is the laptop's joystick, then the levels, as they sit on the page.
	Without levels, at the end of the inner container
	*/
	if ( preg_match_all( '#<div class="wp-block-group[\s"]#', $html, $groups, PREG_OFFSET_CAPTURE ) > 1 ) {
		/* The first match is this group itself */
		$at = $groups[0][1][1];
	} else {
		$at = strrpos( $html, '</div>' );
		$at = false === $at ? false : strrpos( substr( $html, 0, $at ), '</div>' );
	}

	if ( false === $at ) {
		return $html . $laptop;
	}

	return substr( $html, 0, $at ) . $laptop . substr( $html, $at );
}
add_filter( 'render_block_core/group', 'clind_skills_render_group', 10, 2 );

/* Three stars, $filled of them filled. Decoration: the level's name says it */
function clind_skills_meter( $filled ) {
	$star = '<svg class="about-skills__star%s" viewBox="0 0 24 24" width="16" height="16" focusable="false"><path d="M12 2.8l2.75 5.57 6.15.9-4.45 4.33 1.05 6.12L12 16.83l-5.5 2.89 1.05-6.12L3.1 9.27l6.15-.9z" /></svg>';
	$out  = '';

	for ( $i = 1; $i <= 3; $i++ ) {
		$out .= sprintf( $star, $i <= $filled ? ' about-skills__star--on' : '' );
	}

	return '<span class="about-skills__meter" aria-hidden="true">' . $out . '</span>';
}
