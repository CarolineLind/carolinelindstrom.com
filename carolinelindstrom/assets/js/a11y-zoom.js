/* --------------------------------------------------
 * ------------------- A11Y ZOOM --------------------
 * -------------------------------------------------- */

/*
The sliders of the zoom test in "Zoomtestning" (template-parts/accessibility/zoom.php,
components/a11y-zoom.css). Each slider sets a custom property on the test:
the window's width (--a11y-zoom-vw), the example page's text size, letter
spacing and line height. The window starts as wide as there is room for, so
the start is easy to read on every screen. Made wider than that, the window
shrinks as a whole (--a11y-zoom-scale, the CSS zoom property), like a
miniature of a wider screen. While the window sticks above the sliders
(stacked), the script keeps its height up to date for the CSS, and makes
the window a tab stop while it has to scroll.
The button beside "Testa själv" moves the whole test into a dialog that
fills the window (full screen mode), and back: the same elements, so the
sliders keep their values. Its icon and words turn into "close"
(components/a11y-zoom-full.css).
Loaded only where the shortcode is (inc/accessibility-zoom.php).
Decisions: docs/decisions/0022-a11y-zoom.md, 0026-a11y-zoom-modes.md.
*/
(function () {
	'use strict';

	var root = document.documentElement;

	/* The window's width that counts as 100 % zoom: the slider's widest */
	var fullWidth = 560;

	var comma = function (text) {
		return String(text).replace('.', ',');
	};

	/* How each value is shown and read out (same as clind_zoom_format()), and the property it sets */
	var props = {
		vw: { prop: '--a11y-zoom-vw', unit: 'px', text: function (v) { return v + ' px'; } },
		fs: { prop: '--a11y-zoom-fs', unit: 'px', text: function (v) { return Math.round(v / 16 * 100) + ' %'; } },
		ls: { prop: '--a11y-zoom-ls', unit: 'em', text: function (v) { return comma(Math.round(v * 100) / 100) + ' em'; } },
		lh: { prop: '--a11y-zoom-lh', unit: '', text: function (v) { return comma(v.toFixed(1)); } }
	};

	/* ------------------ FULL SCREEN ------------------ */

	/*
	The test moves into its dialog and back. A modal <dialog> gives Escape,
	focus kept inside and the page behind made inert; the test itself moves,
	not a copy. An empty block as tall as the test keeps its place, so the
	page doesn't shift. With motion on, a view transition moves the panel,
	the window, the sliders and the button from one place to the other
	*/
	var full = function (test) {
		var button = test.querySelector('[data-zoom-full]');
		var dialog = button && document.getElementById(button.getAttribute('data-zoom-full'));

		if (!dialog || typeof dialog.showModal !== 'function') {
			return;
		}

		var label = button.querySelector('[data-zoom-full-label]');
		var spot = document.createElement('div');
		var busy = false;
		var parts = {
			panel: test,
			window: test.querySelector('.a11y-zoom__window'),
			controls: test.querySelector('.a11y-zoom__controls'),
			button: button
		};

		spot.className = 'a11y-zoom-spot';

		var name = function (on) {
			Object.keys(parts).forEach(function (key) {
				parts[key].style.viewTransitionName = on ? 'a11y-zoom-' + key : '';
			});
		};

		/* The change, as a view transition with motion on, where the browser has them */
		var move = function (direction, change) {
			if (root.getAttribute('data-motion') !== 'on' || typeof document.startViewTransition !== 'function') {
				change();
				return Promise.resolve();
			}

			root.setAttribute('data-a11y-zoom-full', direction);
			name(true);

			return document.startViewTransition(change).finished.catch(function () {}).then(function () {
				name(false);
				root.removeAttribute('data-a11y-zoom-full');
			});
		};

		var setOpen = function (open) {
			var text = button.getAttribute(open ? 'data-label-close' : 'data-label-open');

			test.toggleAttribute('data-full', open);
			label.textContent = text;
		};

		var open = function () {
			busy = true;
			spot.style.height = test.offsetHeight + 'px';

			move('opening', function () {
				test.before(spot);
				dialog.appendChild(test);
				setOpen(true);
				dialog.showModal();
				button.focus();
			}).then(function () {
				busy = false;
			});
		};

		var close = function () {
			busy = true;

			move('closing', function () {
				spot.replaceWith(test);
				setOpen(false);
				dialog.close();
				button.focus({ preventScroll: true });
			}).then(function () {
				busy = false;
			});
		};

		button.addEventListener('click', function () {
			if (!busy) {
				(dialog.open ? close : open)();
			}
		});

		/* Escape: the same move back instead of the dialog closing at once */
		dialog.addEventListener('cancel', function (event) {
			event.preventDefault();

			if (!busy) {
				close();
			}
		});

		/* A click beside the panel lands on the dialog itself, as with the zoomed photos */
		dialog.addEventListener('click', function (event) {
			if (event.target === dialog && !busy) {
				close();
			}
		});

		/*
		The tooltip can be put away with Escape without moving the pointer or
		focus (WCAG 1.4.13); it comes back on the next hover or focus
		*/
		button.addEventListener('keydown', function (event) {
			if ('Escape' === event.key && !dialog.open) {
				button.setAttribute('data-tip-off', '');
			}
		});
		['blur', 'pointerleave'].forEach(function (type) {
			button.addEventListener(type, function () {
				button.removeAttribute('data-tip-off');
			});
		});
	};

	document.querySelectorAll('[data-a11y-zoom]').forEach(function (test) {
		var stage = test.querySelector('.a11y-zoom__stage');
		var win = test.querySelector('.a11y-zoom__window');
		var inputs = {};
		var starts = {};
		var widthTouched = false;
		var lastWidth = 0;

		var show = function (key, text) {
			test.querySelectorAll('[data-zoom-out="' + key + '"]').forEach(function (out) {
				out.textContent = text;
			});
		};

		/* The room the window has: the stage's width inside its padding (it has some while it sticks) */
		var room = function () {
			var style = getComputedStyle(stage);
			return stage.clientWidth - parseFloat(style.paddingLeft) - parseFloat(style.paddingRight);
		};

		/* The widest the window can be without shrinking, on the slider's steps */
		var fitWidth = function () {
			var input = inputs.vw;
			var step = parseFloat(input.step);
			var fit = Math.floor(room() / step) * step;

			return Math.min(parseFloat(input.max), Math.max(parseFloat(input.min), fit));
		};

		/* Smaller than 1 only when the window is wider than the room it has */
		var rescale = function () {
			var scale = Math.min(1, room() / parseFloat(inputs.vw.value));
			test.style.setProperty('--a11y-zoom-scale', String(Math.round(scale * 1000) / 1000));
		};

		var apply = function (key) {
			var input = inputs[key];
			var value = parseFloat(input.value);
			var text = props[key].text(value);

			test.style.setProperty(props[key].prop, value + props[key].unit);
			input.setAttribute('aria-valuetext', text);
			show(key, text);

			if ('vw' === key) {
				show('zoom', Math.round(fullWidth / value * 100) + ' %');
				rescale();
			}
		};

		test.querySelectorAll('[data-zoom]').forEach(function (input) {
			var key = input.getAttribute('data-zoom');

			inputs[key] = input;
			starts[key] = input.value;
			input.addEventListener('input', function () {
				widthTouched = widthTouched || 'vw' === key;
				apply(key);
			});
		});

		var reset = function () {
			Object.keys(inputs).forEach(function (key) {
				inputs[key].value = 'vw' === key ? fitWidth() : starts[key];
				apply(key);
			});
			widthTouched = false;
		};

		test.querySelector('[data-zoom-reset]').addEventListener('click', reset);

		/* Until the visitor moves the width, the window follows the room it has (a turned phone, a resized window) */
		/*
		The window's height, which focus is scrolled clear of while it sticks
		(a11y-zoom.css), and a tab stop on the window while its page is too
		high for it, so its own scroll works by keyboard too
		*/
		var measure = function () {
			test.style.setProperty('--a11y-zoom-stage-height', stage.offsetHeight + 'px');

			if (win.scrollHeight > win.clientHeight + 1) {
				win.setAttribute('tabindex', '0');
			} else {
				win.removeAttribute('tabindex');
			}
		};

		/* The page inside grows with the text even when the window, at its highest, doesn't */
		new ResizeObserver(measure).observe(win.querySelector('.a11y-zoom__page'));

		new ResizeObserver(function () {
			measure();

			if (room() === lastWidth) {
				return;
			}
			lastWidth = room();

			if (widthTouched) {
				rescale();
			} else {
				inputs.vw.value = fitWidth();
				apply('vw');
			}
		}).observe(stage);

		reset();
		full(test);
	});
})();
