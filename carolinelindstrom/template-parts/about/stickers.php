<?php
/*
The stickers in the "Om mig" hero (components/about-stickers.css): seven
die-cut stickers spread over the hero, as in the design (OmMigB.dc.html).
Decoration only, so aria-hidden; they can be dragged like the polaroids
(js/about-hero.js). The ones marked --on-pile are placed relative to the
pile of polaroids, the rest relative to the hero. On narrower screens only
three are shown, all around the pile.
Each sticker is an outer span (where it lies, its tilt and where it has been
dragged to) and an inner svg (its look and its slow bob). The colours are
classes (.sticker-*), set from tokens in about-stickers.css, since the
stickers look the same in dark and light mode, like printed paper.
The stamps' perforated edge is a dashed stroke with round caps in a mask:
a dot every 10 units, cut out of the white paper.
*/

?>
<div class="about-stickers" aria-hidden="true">
	<span class="about-sticker about-sticker--tape about-sticker--on-pile">
		<svg class="about-sticker__art about-sticker__art--cut" width="90" height="62" viewBox="0 0 64 44" focusable="false">
			<rect class="sticker-lilac" x="2" y="2" width="60" height="40" rx="5" />
			<rect class="sticker-white" x="8" y="6" width="48" height="13" rx="2" />
			<text class="sticker-ink sticker-serif" x="32" y="15.5" text-anchor="middle" font-size="9" font-style="italic">mixtape</text>
			<rect class="sticker-ink" x="14" y="21" width="36" height="11" rx="5.5" />
			<circle class="sticker-white" cx="22" cy="26.5" r="3.6" />
			<circle class="sticker-white" cx="42" cy="26.5" r="3.6" />
			<circle class="sticker-ink" cx="22" cy="26.5" r="1.3" />
			<circle class="sticker-ink" cx="42" cy="26.5" r="1.3" />
			<path class="sticker-lilac-shade" d="M18 42 L 21 35 L 43 35 L 46 42 Z" />
		</svg>
	</span>

	<span class="about-sticker about-sticker--smile">
		<svg class="about-sticker__art about-sticker__art--cut" width="78" height="78" viewBox="0 0 64 64" focusable="false">
			<circle class="sticker-yellow" cx="32" cy="32" r="28" />
			<path class="sticker-ink-line" d="M23 25 L 23 31 M41 25 L 41 31 M20 39 C 26 47, 38 47, 44 38" stroke-width="4" stroke-linecap="round" />
		</svg>
	</span>

	<span class="about-sticker about-sticker--heart">
		<svg class="about-sticker__art about-sticker__art--cut" width="70" height="65" viewBox="0 0 78 72" shape-rendering="crispEdges" focusable="false">
			<path class="sticker-ink" d="M12 0h18v6h-18zM48 0h18v6h-18zM6 6h6v6h-6zM30 6h6v6h-6zM42 6h6v6h-6zM66 6h6v6h-6zM0 12h6v6h-6zM36 12h6v6h-6zM72 12h6v6h-6zM0 18h6v6h-6zM72 18h6v6h-6zM0 24h6v6h-6zM72 24h6v6h-6zM0 30h6v6h-6zM72 30h6v6h-6zM6 36h6v6h-6zM66 36h6v6h-6zM12 42h6v6h-6zM60 42h6v6h-6zM18 48h6v6h-6zM54 48h6v6h-6zM24 54h6v6h-6zM48 54h6v6h-6zM30 60h6v6h-6zM42 60h6v6h-6zM36 66h6v6h-6z" />
			<path class="sticker-lilac" d="M12 6h18v6h-18zM48 6h18v6h-18zM6 12h6v6h-6zM24 12h12v6h-12zM42 12h30v6h-30zM6 18h6v6h-6zM18 18h48v6h-48zM6 24h54v6h-54zM6 30h48v6h-48zM12 36h36v6h-36zM18 42h24v6h-24z" />
			<path class="sticker-white" d="M12 12h12v6h-12zM12 18h6v6h-6z" />
			<path class="sticker-lilac-deep" d="M66 18h6v6h-6zM60 24h12v6h-12zM54 30h18v6h-18zM48 36h18v6h-18zM42 42h18v6h-18zM24 48h30v6h-30zM30 54h18v6h-18zM36 60h6v6h-6z" />
		</svg>
	</span>

	<span class="about-sticker about-sticker--home about-sticker--on-pile">
		<svg class="about-sticker__art" width="87" height="104" viewBox="0 0 100 120" focusable="false">
			<mask id="about-sticker-perf-home">
				<rect width="100" height="120" fill="#fff" />
				<rect width="100" height="120" fill="none" stroke="#000" stroke-width="7.2" stroke-linecap="round" stroke-dasharray="0 10" stroke-dashoffset="-5" />
			</mask>
			<rect class="sticker-white" width="100" height="120" mask="url(#about-sticker-perf-home)" />
			<rect class="sticker-sky" x="9" y="9" width="82" height="102" rx="2" />
			<?php /* Our own simple motif: a sun over Dalsland's hills and a lake */ ?>
			<circle class="sticker-yellow" cx="66" cy="30" r="9" />
			<path class="sticker-lilac-deep" d="M9 66 C 20 50, 32 46, 46 58 C 56 46, 72 42, 91 58 L 91 70 L 9 70 Z" />
			<path class="sticker-lilac" d="M9 70 H 91 V 74 H 9 Z" />
			<text class="sticker-ink sticker-serif" x="50" y="88" text-anchor="middle" font-size="15.5" font-weight="500">Färgelanda</text>
			<text class="sticker-ink sticker-mono" x="50" y="100" text-anchor="middle" font-size="6.5" letter-spacing="1.6">DALSLAND</text>
		</svg>
	</span>

	<span class="about-sticker about-sticker--pencil about-sticker--on-pile">
		<svg class="about-sticker__art about-sticker__art--cut" width="90" height="90" viewBox="0 0 100 100" focusable="false">
			<g transform="translate(50 50) rotate(-40) translate(-58 -13)">
				<path class="sticker-lilac" d="M6 4 L 16 4 L 16 22 L 6 22 C 3 22, 2 20, 2 18 L 2 8 C 2 6, 3 4, 6 4 Z" />
				<rect class="sticker-metal" x="16" y="3.5" width="9" height="19" />
				<path class="sticker-metal-line" d="M18 3.5 L 18 22.5 M22 3.5 L 22 22.5" stroke-width="1" />
				<rect class="sticker-yellow" x="25" y="4" width="70" height="18" />
				<path class="sticker-yellow-line" d="M25 10 L 95 10 M25 16 L 95 16" stroke-width="1.4" />
				<path class="sticker-wood" d="M95 4 L 113 13 L 95 22 Z" />
				<path class="sticker-ink" d="M107 10 L 116 13 L 107 16 Z" />
			</g>
		</svg>
	</span>

	<span class="about-sticker about-sticker--bulb">
		<svg class="about-sticker__art about-sticker__art--cut" width="60" height="80" viewBox="0 0 48 64" focusable="false">
			<path class="sticker-yellow" d="M24 4 C 36 4, 44 12, 44 23 C 44 32, 37 37, 35 44 L 13 44 C 11 37, 4 32, 4 23 C 4 12, 12 4, 24 4 Z" />
			<path class="sticker-white-line" d="M13 18 C 14 13, 18 10, 22 9.5" stroke-width="3" stroke-linecap="round" />
			<rect class="sticker-lilac" x="13" y="46" width="22" height="6" rx="3" />
			<rect class="sticker-violet" x="15" y="53" width="18" height="6" rx="3" />
		</svg>
	</span>

	<span class="about-sticker about-sticker--karlstad">
		<svg class="about-sticker__art" width="87" height="104" viewBox="0 0 100 120" focusable="false">
			<mask id="about-sticker-perf-karlstad">
				<rect width="100" height="120" fill="#fff" />
				<rect width="100" height="120" fill="none" stroke="#000" stroke-width="7.2" stroke-linecap="round" stroke-dasharray="0 10" stroke-dashoffset="-5" />
			</mask>
			<rect class="sticker-white" width="100" height="120" mask="url(#about-sticker-perf-karlstad)" />
			<rect class="sticker-lilac" x="9" y="9" width="82" height="102" rx="2" />
			<g transform="translate(50 46)" stroke-width="2.2" stroke-linejoin="round">
				<path class="sticker-gold sticker-ink-line" d="M-4.6 -12 L 0 -25 L 4.6 -12 Z" />
				<path class="sticker-gold sticker-ink-line" d="M-4.6 -12 L 0 -21 L 4.6 -12 Z" transform="rotate(45)" />
				<path class="sticker-gold sticker-ink-line" d="M-4.6 -12 L 0 -25 L 4.6 -12 Z" transform="rotate(90)" />
				<path class="sticker-gold sticker-ink-line" d="M-4.6 -12 L 0 -21 L 4.6 -12 Z" transform="rotate(135)" />
				<path class="sticker-gold sticker-ink-line" d="M-4.6 -12 L 0 -25 L 4.6 -12 Z" transform="rotate(180)" />
				<path class="sticker-gold sticker-ink-line" d="M-4.6 -12 L 0 -21 L 4.6 -12 Z" transform="rotate(225)" />
				<path class="sticker-gold sticker-ink-line" d="M-4.6 -12 L 0 -25 L 4.6 -12 Z" transform="rotate(270)" />
				<path class="sticker-gold sticker-ink-line" d="M-4.6 -12 L 0 -21 L 4.6 -12 Z" transform="rotate(315)" />
				<circle class="sticker-yellow sticker-ink-line" r="14" stroke-width="2.4" />
				<circle class="sticker-ink" cx="-5" cy="-3" r="1.7" />
				<circle class="sticker-ink" cx="5" cy="-3" r="1.7" />
				<circle class="sticker-pink" cx="-8.5" cy="3" r="2.2" />
				<circle class="sticker-pink" cx="8.5" cy="3" r="2.2" />
				<path class="sticker-ink-line" d="M-5 4 C -3 8, 3 8, 5 4" stroke-width="2" stroke-linecap="round" />
			</g>
			<text class="sticker-ink sticker-serif" x="50" y="88" text-anchor="middle" font-size="17" font-weight="500">Karlstad</text>
			<text class="sticker-ink sticker-mono" x="50" y="100" text-anchor="middle" font-size="6.5" letter-spacing="1.6">SOLSTADEN</text>
		</svg>
	</span>
</div>
