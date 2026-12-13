<?php
/*
A band of keywords that glide past in an endless loop
(components/keyword-banner.css), each followed by a mark:
	'words' => the keywords (array of strings)
	'mark'  => 'doodle' (a hand-drawn doodle, inc/doodles.php; the start page),
		or 'ring' (a loading ring, components/keyword-ring.css; "Prestanda")
The track holds four identical copies and slides by half its width, so the
loop has no seam even on very wide screens. Only the first copy is a list for
screen readers; the other three are hidden from them.
Decisions: docs/decisions/0008-banner-and-read-more.md, 0029-perf-banner.md.
*/

$clind_words = isset( $args['words'] ) ? (array) $args['words'] : array();
if ( ! $clind_words ) {
	return;
}
$clind_mark         = isset( $args['mark'] ) && 'ring' === $args['mark'] ? 'ring' : 'doodle';
$clind_doodle_names = array( 'wave', 'loop', 'sparkle', 'spiral' );
$clind_colors       = array( 'yellow', 'lilac', 'sky' );
?>
<div class="keyword-banner">
	<div class="keyword-banner__track">
		<?php for ( $clind_copy = 0; $clind_copy < 4; $clind_copy++ ) : ?>
			<ul class="keyword-banner__list"
				<?php
				if ( $clind_copy ) {
					echo ' aria-hidden="true"';
				} else {
					echo ' aria-label="' . esc_attr__( 'Nyckelord', 'carolinelindstrom' ) . '"';
				}
				?>
			>
				<?php foreach ( $clind_words as $clind_i => $clind_word ) : ?>
					<li class="keyword-banner__item" style="--i: <?php echo absint( $clind_i ); ?>">
						<?php echo esc_html( $clind_word ); ?>
						<?php
						$clind_color = $clind_colors[ $clind_i % 3 ];
						if ( 'ring' === $clind_mark ) {
							echo clind_loading_ring( $clind_color ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup, the class escaped inside
						} else {
							clind_doodle( $clind_doodle_names[ $clind_i % 4 ], 'keyword-banner__doodle keyword-banner__doodle--' . $clind_color );
						}
						?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endfor; ?>
	</div>
</div>
