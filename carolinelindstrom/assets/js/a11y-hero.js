/* --------------------------------------------------
 * ------------------- A11Y HERO --------------------
 * -------------------------------------------------- */

/*
The stage in the "Tillgänglighet" hero tilts toward the mouse
(components/a11y-orbit.css). This only tells the CSS where the pointer is:
--nx and --ny on the stage's box, from -1 (left, top) to 1 (right, bottom).
With a mouse or trackpad it follows the pointer. On touch screens a finger
grabs the stage: a sideways drag inside the outer ring (.a11y-hero__grab;
an up or down drag scrolls the page instead) tilts it toward the finger until
it lets go (TOUCH). Only with motion on; pausing motion in the header lays the
stage flat. The mouse part is the same pattern as the start page's paper
(start-hero.js).
Loaded on "Tillgänglighet" only (inc/enqueue.php).
*/
(function () {
	'use strict';

	var root = document.documentElement;
	var art = document.querySelector('[data-a11y-tilt]');
	var grab = art && art.querySelector('.a11y-hero__grab');
	var mouse = window.matchMedia('(hover: hover) and (pointer: fine)');

	if (!art) {
		return;
	}

	var motionOn = function () {
		return root.getAttribute('data-motion') === 'on';
	};

	var on = false;
	var frame = 0;
	var pointer = null;

	/* At most once per frame, however often the mouse reports */
	var draw = function () {
		frame = 0;
		var box = art.getBoundingClientRect();
		var nx = ((pointer.clientX - box.left) / box.width) * 2 - 1;
		var ny = ((pointer.clientY - box.top) / box.height) * 2 - 1;
		art.style.setProperty('--nx', Math.max(-1, Math.min(1, nx)).toFixed(3));
		art.style.setProperty('--ny', Math.max(-1, Math.min(1, ny)).toFixed(3));
	};

	var onMove = function (event) {
		pointer = event;
		if (!frame) {
			frame = window.requestAnimationFrame(draw);
		}
	};

	/* Back to flat; the CSS transition settles it */
	var flatten = function () {
		window.cancelAnimationFrame(frame);
		frame = 0;
		art.style.removeProperty('--nx');
		art.style.removeProperty('--ny');
	};

	var update = function () {
		var should = motionOn() && mouse.matches;
		if (should === on) {
			return;
		}
		on = should;
		if (on) {
			art.addEventListener('mousemove', onMove, { passive: true });
			art.addEventListener('mouseleave', flatten);
		} else {
			art.removeEventListener('mousemove', onMove);
			art.removeEventListener('mouseleave', flatten);
			flatten();
		}
	};

	/* --------------------- TOUCH ---------------------- */

	/*
	The grab layer only takes touches on touch screens with motion on (the CSS
	sets its pointer-events), so this needs no checks of its own beyond the
	motion setting. The finger is captured, so the stage keeps following it
	outside the ring. pointercancel comes when the browser takes the gesture
	for a scroll
	*/
	var held = null;

	var release = function (event) {
		if (held === null || event.pointerId !== held) {
			return;
		}
		held = null;
		art.classList.remove('a11y-hero__art--held');
		flatten();
	};

	if (grab) {
		grab.addEventListener('pointerdown', function (event) {
			if (event.pointerType === 'mouse' || held !== null || !motionOn()) {
				return;
			}
			held = event.pointerId;
			grab.setPointerCapture(held);
			art.classList.add('a11y-hero__art--held');
			onMove(event);
		});

		grab.addEventListener('pointermove', function (event) {
			if (event.pointerId === held) {
				onMove(event);
			}
		});

		grab.addEventListener('pointerup', release);
		grab.addEventListener('pointercancel', release);
	}

	/* The visitor's choices change (clindPrefs.save()), or a mouse is plugged in or out */
	document.addEventListener('clind:prefs', update);
	mouse.addEventListener('change', update);
	update();
})();
