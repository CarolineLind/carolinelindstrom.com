/* --------------------------------------------------
 * ------------------- A11Y ZOOM --------------------
 * -------------------------------------------------- */

/*
The zoom test in "Zoomtestning" (template-parts/accessibility/zoom.php,
components/a11y-zoom.css, a11y-zoom-window.css, a11y-zoom-full.css):
	Sliders and test modes set custom properties on the example page: the
	window's width (on the test), the text size and the four spacings of
	WCAG 1.4.12. A test mode is a toggle that sets some sliders at once; it
	shows as pressed while the sliders have its values.
	The template switch puts the page in the old template (breakpoints in
	px, nothing wraps) or the new one (breakpoints in em). After each change
	the script measures what ends up outside the window, marks it and says
	so in the status line.
	The window starts as wide as there is room for. Made wider than that,
	it shrinks as a whole (--a11y-zoom-scale, the CSS zoom property).
	While the window sticks above the sliders (stacked), the script keeps its
	height up to date for the CSS, and makes the window a tab stop while it
	has to scroll. On phones the sliders open with "Justera själv".
	The full screen button moves the whole test into a dialog that fills the
	window, and back: the same elements, so nothing is lost. There the
	window can be made as wide as the room it has.
Loaded only where the shortcode is (inc/accessibility-zoom.php).
Decisions: docs/decisions/0022-a11y-zoom.md, 0026-a11y-zoom-modes.md,
0027-a11y-zoom-templates.md.
*/
(function () {
	'use strict';

	var root = document.documentElement;

	/* The screen width the zoom line counts from, and the window's widest on the page (in full screen: the room there is) */
	var SCREEN = 1280;
	var MAX = 560;

	/* How long the status line waits for the visitor to stop dragging before it changes (ms) */
	var SETTLE = 500;

	var comma = function (number) {
		return String(number).replace('.', ',');
	};

	var round = function (number, digits) {
		var f = Math.pow(10, digits);
		return Math.round(number * f) / f;
	};

	/* Fills in a translated string's placeholders: %d or %s, or numbered ones (%1$d, %2$s) */
	var format = function (template) {
		var values = Array.prototype.slice.call(arguments, 1);

		return template.replace(/%(?:(\d)\$)?[ds]/g, function (match, n) {
			return values[n ? n - 1 : 0];
		});
	};

	/* How each value is shown and read out (same as clind_zoom_format()), and the property it sets */
	var props = {
		vw: { prop: '--a11y-zoom-vw', unit: 'px', text: function (v) { return v + ' px'; } },
		fs: { prop: '--a11y-zoom-fs', unit: '', text: function (v) { return Math.round(v * 100) + ' %'; } },
		lh: { prop: '--a11y-zoom-lh', unit: '', text: function (v) { return comma(round(v, 1)); } },
		ps: { prop: '--a11y-zoom-ps', unit: '', text: function (v) { return comma(round(v, 2)) + ' em'; } },
		ls: { prop: '--a11y-zoom-ls', unit: 'em', text: function (v) { return comma(round(v, 2)) + ' em'; } },
		ws: { prop: '--a11y-zoom-ws', unit: 'em', text: function (v) { return comma(round(v, 2)) + ' em'; } }
	};

	/* The test modes: the values they set; pressed again, the sliders go back to their start */
	var presets = {
		mobile: { vw: 320 },
		text: { fs: 2 },
		spacing: { lh: 1.5, ps: 2, ls: 0.12, ws: 0.16 }
	};

	var zoomText = function (width) {
		return Math.round(SCREEN / width * 100) + ' %';
	};

	/* ------------------ FULL SCREEN ------------------ */

	/*
	The test moves into its dialog and back. A modal <dialog> gives Escape,
	focus kept inside and the page behind made inert; the test itself moves,
	not a copy. An empty block as tall as the test keeps its place, so the
	page doesn't shift. With motion on, a view transition moves the panel,
	the window, the sliders and the button from one place to the other.
	onChange tells the test, so it can change the window's widest
	*/
	var full = function (test, onChange) {
		var button = test.querySelector('[data-zoom-full]');
		var dialog = button && document.getElementById(button.getAttribute('data-zoom-full'));

		if (!dialog || typeof dialog.showModal !== 'function') {
			return;
		}

		var text = button.querySelector('[data-zoom-full-text]');
		var spot = document.createElement('div');
		var busy = false;
		/*
		Every part with text moves on its own, so none is stretched with the
		panel, whose shape changes a lot (a11y-zoom-full.css)
		*/
		var parts = {
			panel: test,
			heading: test.querySelector('.a11y-zoom__heading'),
			button: button,
			seg: test.querySelector('.a11y-zoom__seg'),
			presets: test.querySelector('.a11y-zoom__presets'),
			window: test.querySelector('.a11y-zoom__window'),
			meta: test.querySelector('.a11y-zoom__meta'),
			status: test.querySelector('[data-zoom-status]'),
			controls: test.querySelector('.a11y-zoom__controls')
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

		/* The visible word, and the name that starts with it (WCAG 2.5.3) */
		var setOpen = function (open) {
			test.toggleAttribute('data-full', open);
			text.textContent = button.getAttribute(open ? 'data-text-close' : 'data-text-open');
			button.setAttribute('aria-label', button.getAttribute(open ? 'data-name-close' : 'data-text-open'));
			onChange(open);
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
	};

	/* --------------------- TEST ---------------------- */

	document.querySelectorAll('[data-a11y-zoom]').forEach(function (test) {
		var texts = JSON.parse(test.getAttribute('data-zoom-text') || '{}');
		var top = test.querySelector('.a11y-zoom__top');
		var stage = test.querySelector('.a11y-zoom__stage');
		var win = test.querySelector('.a11y-zoom__window');
		var page = test.querySelector('[data-zoom-page]');
		var status = test.querySelector('[data-zoom-status]');
		var statusHead = test.querySelector('[data-zoom-status-head]');
		var statusText = test.querySelector('[data-zoom-status-text]');
		var tick = test.querySelector('[data-zoom-tick]');
		var advToggle = test.querySelector('.a11y-zoom__adv-toggle');
		var adv = test.querySelector('.a11y-zoom__adv');
		var inputs = {};
		var starts = {};
		var widthTouched = false;
		var lastWidth = 0;
		var settle = 0;
		var lastStatus = '';

		var show = function (key, value) {
			test.querySelectorAll('[data-zoom-out="' + key + '"]').forEach(function (out) {
				out.textContent = value;
			});
		};

		var value = function (key) {
			return parseFloat(inputs[key].value);
		};

		var isOld = function () {
			return page.classList.contains('is-old');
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
			var scale = Math.min(1, room() / value('vw'));
			test.style.setProperty('--a11y-zoom-scale', String(round(scale, 3)));
		};

		/* ------------------ MEASURE ------------------ */

		/*
		What ends up outside the window: the menu or the buy button reaching
		past its right edge, or the product name wider than its own box (a
		long word that doesn't wrap). Marked at once; the status line follows
		when the visitor has stopped for a moment, so a screen reader isn't
		told about every step of a drag (it's a live region, role="status")
		*/
		var measure = function () {
			var edge = page.getBoundingClientRect().right + 0.5;
			var out = [];

			page.querySelectorAll('[data-zoom-part]').forEach(function (part) {
				var key = part.getAttribute('data-zoom-part');
				var outside = part.offsetParent !== null && (
					'title' === key ? part.scrollWidth > part.clientWidth + 1 : part.getBoundingClientRect().right > edge
				);

				part.classList.toggle('is-out', outside);

				if (outside) {
					out.push(key);
				}
			});

			return out;
		};

		var report = function () {
			var out = measure();
			var head;
			var line;

			if (!out.length) {
				head = texts.okHead;

				if (isOld()) {
					line = texts.okOld;
				} else {
					line = value('vw') <= 320 ? texts.okNarrow : texts.okNew;
				}
			} else {
				var names = out.map(function (key) {
					return texts[key];
				});
				var list = names.length > 1 ? names.slice(0, -1).join(', ') + ' ' + texts.and + ' ' + names[names.length - 1] : names[0];

				head = format(texts.badHead, out.length);
				line = format(texts.badText, list.charAt(0).toUpperCase() + list.slice(1)) + (isOld() ? ' ' + texts.badOld : '');
			}

			/* Only a real change is written, so the live region speaks only then */
			if (head + line === lastStatus) {
				return;
			}
			lastStatus = head + line;
			status.classList.toggle('is-bad', out.length > 0);
			statusHead.textContent = head;
			statusText.textContent = line;
		};

		var changed = function () {
			requestAnimationFrame(measure);
			clearTimeout(settle);
			settle = setTimeout(report, SETTLE);
		};

		/* ------------------- VALUES ------------------ */

		/* A test mode is pressed while every slider it sets has its value */
		var pressed = function () {
			test.querySelectorAll('[data-zoom-preset]').forEach(function (button) {
				var set = presets[button.getAttribute('data-zoom-preset')];
				var on = Object.keys(set).every(function (key) {
					return Math.abs(value(key) - set[key]) < 0.001;
				});

				button.setAttribute('aria-pressed', on ? 'true' : 'false');
			});
		};

		var apply = function (key) {
			var input = inputs[key];
			var v = parseFloat(input.value);
			var shown = props[key].text(v);

			(key === 'vw' ? test : page).style.setProperty(props[key].prop, v + props[key].unit);
			show(key, shown);

			if ('vw' === key) {
				show('zoom', zoomText(v));
				input.setAttribute('aria-valuetext', format(texts.vwText, v, zoomText(v)));
				rescale();
			} else {
				input.setAttribute('aria-valuetext', shown);
			}
		};

		var set = function (key, v) {
			inputs[key].value = v;
			apply(key);
		};

		test.querySelectorAll('[data-zoom]').forEach(function (input) {
			var key = input.getAttribute('data-zoom');

			inputs[key] = input;
			starts[key] = parseFloat(input.value);
			input.addEventListener('input', function () {
				widthTouched = widthTouched || 'vw' === key;
				apply(key);
				pressed();
				changed();
			});
		});

		test.querySelectorAll('[data-zoom-preset]').forEach(function (button) {
			button.addEventListener('click', function () {
				var values = presets[button.getAttribute('data-zoom-preset')];
				var on = button.getAttribute('aria-pressed') === 'true';

				Object.keys(values).forEach(function (key) {
					if ('vw' === key) {
						widthTouched = !on;
						set(key, on ? fitWidth() : values[key]);
					} else {
						set(key, on ? starts[key] : values[key]);
					}
				});
				pressed();
				changed();
			});
		});

		var reset = function () {
			Object.keys(inputs).forEach(function (key) {
				set(key, 'vw' === key ? fitWidth() : starts[key]);
			});
			widthTouched = false;
			pressed();
			changed();
		};

		test.querySelector('[data-zoom-reset]').addEventListener('click', reset);

		/* ------------------ TEMPLATE ----------------- */

		var setTemplate = function (old) {
			page.classList.toggle('is-old', old);
			win.setAttribute('aria-label', old ? texts.previewOld : texts.previewNew);
			changed();
		};

		test.querySelectorAll('[data-zoom-tpl]').forEach(function (radio) {
			radio.addEventListener('change', function () {
				setTemplate(radio.value === 'old');
			});
		});

		/* ---------------- JUSTERA SJÄLV --------------- */

		/* On phones the sliders are folded away (a11y-zoom.css); the button opens them */
		advToggle.addEventListener('click', function () {
			var open = advToggle.getAttribute('aria-expanded') !== 'true';

			advToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			adv.classList.toggle('is-open', open);
		});

		/* ------------------ WINDOW ------------------- */

		/*
		The window's height, which focus is scrolled clear of while it sticks
		(a11y-zoom.css), the heading row's, which it sticks below in full
		screen (a11y-zoom-full.css), and a tab stop on the window while its page is too
		high for it, so its own scroll works by keyboard too
		*/
		var size = function () {
			test.style.setProperty('--a11y-zoom-stage-height', stage.offsetHeight + 'px');
			test.style.setProperty('--a11y-zoom-top-height', top.offsetHeight + 'px');

			if (win.scrollHeight > win.clientHeight + 1) {
				win.setAttribute('tabindex', '0');
			} else {
				win.removeAttribute('tabindex');
			}
		};

		/* The page inside grows with the text even when the window, at its highest, doesn't */
		new ResizeObserver(function () {
			size();
			changed();
		}).observe(page);

		/*
		The width slider's widest: 560 px on the page; in full screen as wide
		as the room there, since a wider window would only shrink (the
		content is at most the site's container wide, a11y-zoom-full.css).
		The 320 px mark moves with it, and a wider value comes down to it
		*/
		var setMax = function () {
			var input = inputs.vw;
			var step = parseFloat(input.step);
			var min = parseFloat(input.min);
			var max = test.hasAttribute('data-full') ? Math.max(MAX, Math.floor(room() / step) * step) : MAX;

			input.max = max;
			tick.style.setProperty('--a11y-zoom-tick', round((320 - min) / (max - min) * 100, 2) + '%');

			if (value('vw') > max) {
				set('vw', max);
			}
		};

		/* Until the visitor moves the width, the window follows the room it has (a turned phone, a resized window) */
		new ResizeObserver(function () {
			size();

			if (room() === lastWidth) {
				return;
			}
			lastWidth = room();
			setMax();

			if (widthTouched) {
				rescale();
			} else {
				set('vw', fitWidth());
				pressed();
			}
			changed();
		}).observe(stage);

		/* In and out of full screen the room changes: the observer above sets the widest again */
		full(test, function () {
			setMax();
			lastWidth = 0;
			changed();
		});

		setTemplate(true);
		reset();
	});
})();
