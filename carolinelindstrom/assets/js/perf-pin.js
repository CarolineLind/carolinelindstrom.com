/* --------------------------------------------------
 * -------------------- PERF PIN --------------------
 * -------------------------------------------------- */

/*
The Core Web Vitals cards on "Prestanda" pinned (components/perf-pin.css,
decision 0031), as in the design's PrestandaFx board: on wide screens with
motion on, if every card fits in the window under the header, the section
sticks and the page's scroll moves the cards sideways, one at a time, each
resting a while before the next glides in. Behind them the same dots form a
wave (LCP), a landscape flying past (FID) and a breathing grid (CLS), and
morph from one to the next with the cards (DOTS).
The buttons in the head scroll the page to their card. Nothing listens to
the wheel: the page scrolls as usual. Narrow screens, motion off and windows
too short for a card get the cards one under the other, with no head or dots.
The loop only runs while the section is on screen and the tab visible.
Loaded on "Prestanda" only (inc/enqueue.php).
*/
(function () {
	'use strict';

	var root = document.documentElement;
	var section = document.querySelector('[data-perf-pin]');
	var stick = section && section.querySelector('.perf-pin__stick');
	var canvas = section && section.querySelector('.perf-pin__dots');

	if (!stick || !canvas || !canvas.getContext) {
		return;
	}

	var row = stick.querySelector('.wp-block-group__inner-container');
	var cards = Array.prototype.slice.call(row.querySelectorAll(':scope > .perf-vital'));
	var dots = Array.prototype.slice.call(stick.querySelectorAll('.perf-pin__dot'));
	var count = stick.querySelector('.perf-pin__count');
	var ctx = canvas.getContext('2d');
	var wide = window.matchMedia('(width > 1000px)');
	var last = cards.length - 1;

	if (last < 1) {
		return;
	}

	/* --- PINNED --- */

	/*
	The section is LENGTH times the frame's height: the frame's own height
	plus (LENGTH - 1) frames of scrolling to move through the cards. Over each
	card's share of it the card rests for the first and last HOLD and glides
	between, on a smoothstep (the design's values)
	*/
	var LENGTH = 1 + 1.2 * last;
	var HOLD = 0.22;
	var GAP_TOKEN = '--perf-pin-gap';

	var pinned = false;
	var visible = false;
	var target = 0;
	var at = 0;
	var current = -1;
	var raf = 0;
	var lastTime = 0;

	var motionOn = function () {
		return root.getAttribute('data-motion') === 'on';
	};

	/* Where the frame sticks: under the header */
	var stickTop = function () {
		return parseFloat(getComputedStyle(stick).top) || 0;
	};

	var span = function () {
		return section.offsetHeight - stick.offsetHeight;
	};

	/* The page's scroll → where the row should be: 0 is the first card, last the last */
	var place = function () {
		var length = span();
		var p = length > 0 ? Math.max(0, Math.min(1, (stickTop() - section.getBoundingClientRect().top) / length)) : 0;
		var raw = p * last;
		var k = Math.min(last - 1, Math.floor(raw));
		var e = Math.max(0, Math.min(1, (raw - k - HOLD) / (1 - 2 * HOLD)));
		return k + e * e * (3 - 2 * e);
	};

	var step = function () {
		return row.clientWidth + (parseFloat(getComputedStyle(section).getPropertyValue(GAP_TOKEN)) || 0);
	};

	/* Move the row, fade the cards that aren't current, keep the buttons and counter in step */
	var show = function (s) {
		row.style.transform = 'translate3d(' + (-s * step()).toFixed(1) + 'px, 0, 0)';
		cards.forEach(function (card, i) {
			var away = Math.min(1, Math.abs(s - i));
			card.style.opacity = (1 - away * 0.7).toFixed(3);
			/* A faded card is skipped by the contrast tests (.pa11yci*.json, hideElements) */
			card.classList.toggle('perf-vital--away', away > 0.5);
		});
		var index = Math.round(s);
		if (index !== current) {
			current = index;
			dots.forEach(function (dot, i) {
				dot.setAttribute('aria-current', i === index ? 'true' : 'false');
			});
			if (count) {
				count.textContent = ('0' + (index + 1)).slice(-2) + ' / ' + count.getAttribute('data-total');
			}
		}
	};

	var reset = function () {
		row.style.removeProperty('transform');
		cards.forEach(function (card) {
			card.style.removeProperty('opacity');
			card.classList.remove('perf-vital--away');
		});
		section.style.removeProperty('--perf-pin-height');
	};

	/* Try the pinned mode and keep it only if every card fits in the row's room */
	var layout = function () {
		var want = wide.matches && motionOn();
		section.classList.toggle('perf-vitals--pinned', want);
		reset();
		if (want) {
			var room = row.clientHeight - (parseFloat(getComputedStyle(row).paddingTop) || 0) - (parseFloat(getComputedStyle(row).paddingBottom) || 0);
			want = cards.every(function (card) {
				return card.offsetHeight <= room;
			});
			if (!want) {
				section.classList.remove('perf-vitals--pinned');
			}
		}
		pinned = want;
		if (pinned) {
			section.style.setProperty('--perf-pin-height', (stick.offsetHeight * LENGTH) + 'px');
			target = place();
			at = target;
			show(at);
			sizeCanvas();
		}
		update();
	};

	/* The buttons: scroll the page to where that card rests */
	dots.forEach(function (dot) {
		dot.addEventListener('click', function () {
			var index = parseInt(dot.getAttribute('data-index'), 10) || 0;
			if (!pinned) {
				cards[index].scrollIntoView({ block: 'start' });
				return;
			}
			var top = window.scrollY + section.getBoundingClientRect().top - stickTop() + span() * (index / last);
			window.scrollTo({ top: top, behavior: 'smooth' });
		});
	});

	/* --- DOTS --- */

	/*
	The design's dots: COLS × ROWS of them, each with a place in a grid (u, v)
	and a random swing (j) for the arc it takes when it morphs. A motif gives
	each dot a place, size and opacity; between two cards every dot moves from
	one motif to the next, the left ones first.
	*/
	var COLS = 64;
	var ROWS = 40;
	var N = COLS * ROWS;
	var U = new Float32Array(N);
	var V = new Float32Array(N);
	var J = new Float32Array(N);
	var ax = new Float32Array(N);
	var ay = new Float32Array(N);
	var ar = new Float32Array(N);
	var aa = new Float32Array(N);
	var bx = new Float32Array(N);
	var by = new Float32Array(N);
	var br = new Float32Array(N);
	var ba = new Float32Array(N);
	var w = 0;
	var h = 0;
	var colors = [];
	var mouse = { x: -1e4, y: -1e4 };
	var time = 0;

	for (var n = 0; n < N; n++) {
		U[n] = (n % COLS) / (COLS - 1);
		V[n] = Math.floor(n / COLS) / (ROWS - 1);
		J[n] = Math.random() * 2 - 1;
	}

	/* "#RRGGBB", "#RGB" or "rgb(…)" → [r, g, b] */
	var rgb = function (value) {
		var c = String(value || '').trim();
		var m = c.match(/^#([0-9a-f]{3})$/i);
		if (m) {
			return m[1].split('').map(function (x) {
				return parseInt(x + x, 16);
			});
		}
		m = c.match(/^#([0-9a-f]{6})/i);
		if (m) {
			return [0, 2, 4].map(function (i) {
				return parseInt(m[1].slice(i, i + 2), 16);
			});
		}
		m = c.match(/rgba?\(([^)]+)\)/);
		return m ? m[1].split(/[\s,]+/).slice(0, 3).map(parseFloat) : [180, 180, 200];
	};

	/* The cards' colours from tokens.css (they change with the theme) */
	var readColors = function () {
		var style = getComputedStyle(canvas);
		colors = ['--color-ring-yellow', '--color-ring-lilac', '--color-ring-sky'].map(function (name) {
			return rgb(style.getPropertyValue(name));
		});
	};

	function sizeCanvas() {
		var rect = canvas.getBoundingClientRect();
		var ratio = Math.min(2, window.devicePixelRatio || 1);
		w = rect.width;
		h = rect.height;
		canvas.width = Math.max(1, Math.round(w * ratio));
		canvas.height = Math.max(1, Math.round(h * ratio));
		ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
		readColors();
	}

	/* Motif m at time t → each dot's x, y, radius and opacity */
	var motif = function (m, t, X, Y, R, A) {
		var i;
		if (m === 0) {
			/* LCP: a wave rolling across */
			for (i = 0; i < N; i++) {
				var crest = Math.sin(U[i] * 7.5 - t * 1.1 + V[i] * 1.4);
				X[i] = -0.02 * w + U[i] * w * 1.04;
				Y[i] = h * 0.56 + (V[i] - 0.5) * h * 0.5 + crest * h * 0.07 + Math.sin(U[i] * 3.1 + t * 0.5) * h * 0.05;
				R[i] = 0.9 + (crest + 1) * 0.9;
				A[i] = 0.25 + V[i] * 0.45 + (crest + 1) * 0.15;
			}
		} else if (m === 1) {
			/* FID: hills flying towards the viewer */
			var DEPTH = 15;
			var CAM = 2.7;
			var f = Math.min(w, h) * 0.95;
			var horizon = h * 0.3;
			var off = t * 1.4;
			for (i = 0; i < N; i++) {
				var xw = (U[i] - 0.5) * 20;
				var z = (((V[i] * DEPTH - off) % DEPTH) + DEPTH) % DEPTH + 1.3;
				var wz = z + off;
				var y = Math.sin(xw * 0.55 + wz * 0.3) * 0.55 + Math.sin(wz * 0.45 - t) * 0.35 + Math.cos(xw * 0.23 - wz * 0.18 + t * 0.4) * 0.6;
				X[i] = w * 0.5 + xw / z * f;
				Y[i] = horizon + (CAM - y) / z * f;
				R[i] = Math.min(3.4, 3.6 / z + 0.6);
				A[i] = Math.min(1, (DEPTH + 1.3 - z) / (DEPTH * 0.3)) * Math.min(1, (z - 1.3) / 0.8) * (0.55 + (y + 1.5) / 3 * 0.45);
			}
		} else {
			/* CLS: a calm grid on the right that breathes; now and then a row slides out of place and back */
			var GC = 25;
			var GR = 46;
			var GN = GC * GR;
			var x0 = w * 0.66;
			var y0 = h * 0.012;
			var sx = (w * 0.97 - x0) / (GC - 1);
			var sy = (h * 0.988 - y0) / (GR - 1);
			var front = (t % 6) / 4.4 * (GR + 8) - 4;
			for (i = 0; i < N; i++) {
				var g = i % GN;
				var c = g % GC;
				var r = Math.floor(g / GC);
				var dr = r - front;
				var pulse = Math.exp(-dr * dr / 7);
				var gx = x0 + c * sx + pulse * sx * 0.9;
				var gy = y0 + r * sy;
				var glow = (0.5 + 0.5 * Math.sin(t * 0.9 - (c * 0.35 + r * 0.22))) * 0.8 + pulse * 0.45;
				var md = Math.hypot(gx - mouse.x, gy - mouse.y);
				if (md < 120) {
					glow += (1 - md / 120) * 0.5;
				}
				var edge = Math.min(1, Math.min(c + 1, GC - c, r + 1, GR - r) / 3);
				X[i] = gx;
				Y[i] = gy;
				R[i] = 0.9 + glow * 1.1;
				A[i] = i < GN ? (0.25 + glow * 0.55) * (0.35 + edge * 0.65) : 0;
			}
		}
	};

	/* Draw the dots for the row at s (between card k and k + 1) */
	var draw = function (s) {
		var k = Math.min(last - 1, Math.floor(s));
		var f = s - k;
		var c0 = colors[Math.min(2, k)];
		var c1 = colors[Math.min(2, k + 1)];
		var morph = f > 0.0005;
		motif(Math.min(2, k), time, ax, ay, ar, aa);
		if (morph) {
			motif(Math.min(2, k + 1), time, bx, by, br, ba);
		}
		ctx.clearRect(0, 0, w, h);
		for (var i = 0; i < N; i++) {
			var x = ax[i];
			var y = ay[i];
			var r = ar[i];
			var a = aa[i];
			var col = c0;
			if (morph) {
				var q = Math.max(0, Math.min(1, f * 1.6 - (U[i] * 0.4 + V[i] * 0.2)));
				q = q * q * (3 - 2 * q);
				var arc = Math.sin(q * Math.PI) * 60 * J[i];
				x += (bx[i] - x) * q + arc;
				y += (by[i] - y) * q - Math.abs(arc) * 0.4;
				r += (br[i] - r) * q;
				a += (ba[i] - a) * q;
				col = [c0[0] + (c1[0] - c0[0]) * q, c0[1] + (c1[1] - c0[1]) * q, c0[2] + (c1[2] - c0[2]) * q];
			}
			if (a > 0.02) {
				ctx.globalAlpha = Math.min(1, a);
				ctx.fillStyle = 'rgb(' + (col[0] | 0) + ',' + (col[1] | 0) + ',' + (col[2] | 0) + ')';
				ctx.fillRect(x - r, y - r, r * 2, r * 2);
			}
		}
		ctx.globalAlpha = 1;
	};

	stick.addEventListener('pointermove', function (event) {
		var rect = canvas.getBoundingClientRect();
		mouse.x = event.clientX - rect.left;
		mouse.y = event.clientY - rect.top;
	});
	stick.addEventListener('pointerleave', function () {
		mouse.x = -1e4;
		mouse.y = -1e4;
	});

	/* --- LOOP --- */

	/* The row eases towards where the scroll puts it; the dots keep moving */
	var frame = function (now) {
		raf = 0;
		var dt = lastTime ? Math.min(0.05, (now - lastTime) / 1000) : 0;
		lastTime = now;
		time += dt;
		target = place();
		at += (target - at) * Math.min(1, dt * 7);
		if (Math.abs(target - at) < 0.0005) {
			at = target;
		}
		show(at);
		draw(at);
		update();
	};

	/* Run only while pinned, on screen and the tab visible */
	function update() {
		var run = pinned && visible && !document.hidden;
		if (run && !raf) {
			raf = window.requestAnimationFrame(frame);
		} else if (!run) {
			if (raf) {
				window.cancelAnimationFrame(raf);
				raf = 0;
			}
			lastTime = 0;
		}
	}

	new IntersectionObserver(function (entries) {
		visible = entries[entries.length - 1].isIntersecting;
		update();
	}, { rootMargin: '120px' }).observe(section);

	document.addEventListener('visibilitychange', update);

	/* Motion and theme follow the visitor's choices (inc/preferences.php) */
	new MutationObserver(function () {
		if (pinned === (wide.matches && motionOn())) {
			readColors();
			return;
		}
		layout();
	}).observe(root, { attributes: true, attributeFilter: ['data-motion', 'data-theme'] });

	var resizeFrame = 0;
	window.addEventListener('resize', function () {
		if (!resizeFrame) {
			resizeFrame = window.requestAnimationFrame(function () {
				resizeFrame = 0;
				layout();
			});
		}
	});
	wide.addEventListener('change', layout);

	/* The cards' heights depend on the fonts */
	if (document.fonts && document.fonts.ready) {
		document.fonts.ready.then(layout);
	}
	layout();
})();
