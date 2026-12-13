/* --------------------------------------------------
 * ------------------- PERF HERO --------------------
 * -------------------------------------------------- */

/*
The field of stars behind the "Prestanda" hero (page-prestanda.php,
components/perf-hero.css), as in the design's PrestandaFx board: stars in the
three accents drift out of a point to the right, and three comets circle it
in tilted orbits. With a mouse over the band they go a little faster, and a
scroll sends them into warp speed, which slows back down (STARS, COMETS).
Motion only runs with data-motion="on" on <html> ("Pausa rörelse" in the
header, WCAG 2.2.2): otherwise one still frame is drawn. The loop also stops
while the band is off screen or the tab is hidden. Colours and the
point the stars stream from come from tokens.css (--color-perf-*, --perf-center-*). Decoration only: the canvas is aria-hidden.
Loaded on "Prestanda" only (inc/enqueue.php). Decision: docs/decisions/0028-perf-hero.md.
*/
(function () {
	'use strict';

	var root = document.documentElement;
	var band = document.querySelector('[data-perf-warp]');
	var canvas = band && band.querySelector('.perf-top__stars');

	if (!canvas || !canvas.getContext) {
		return;
	}

	var ctx = canvas.getContext('2d');

	/* The design's values: drift speed at rest, extra speed with the mouse over, most extra from a scroll */
	var BASE = 0.14;
	var HOVER = 0.22;
	var BOOST_MAX = 2.6;

	/* The design has 700 stars on a 1440 × 760 hero; smaller bands get fewer */
	var STARS_PER_PX = 700 / (1440 * 760);

	var w = 0;
	var h = 0;
	var colors = [];
	var head = '#fff';
	var centerX = 0.7;
	var centerY = 0.5;
	var stars = [];
	var speed = BASE;
	var boost = 0;
	var hover = 0;
	var mx = 0;
	var my = 0;
	var smx = 0;
	var smy = 0;
	var visible = false;
	var running = false;
	var raf = 0;
	var last = 0;
	var lastY = window.scrollY;
	var lastScroll = 0;

	/* Radius (share of the size), flattening, turn, angular speed (sign = direction), start angle */
	var comets = [
		{ k: 0, r: 0.30, tilt: 0.36, rot: -0.22, w: 0.55, a: 0.4 },
		{ k: 1, r: 0.40, tilt: 0.44, rot: 0.16, w: -0.42, a: 2.5 },
		{ k: 2, r: 0.46, tilt: 0.30, rot: 0.34, w: 0.33, a: 4.4 }
	];

	var motionOn = function () {
		return root.getAttribute('data-motion') === 'on';
	};

	/* Colours and the point the stars stream from, from tokens.css (the point moves on phones) */
	var readStyle = function () {
		var style = getComputedStyle(canvas);
		centerX = parseFloat(style.getPropertyValue('--perf-center-x')) || 0.7;
		centerY = parseFloat(style.getPropertyValue('--perf-center-y')) || 0.5;
		colors = [1, 2, 3].map(function (n) {
			return style.getPropertyValue('--color-perf-star-' + n).trim() || '#fff';
		});
		head = style.getPropertyValue('--color-perf-comet-head').trim() || '#fff';
	};

	/* --- STARS --- */

	/* A star somewhere in front of the viewer; far: at the back, where new ones come from */
	var spawn = function (s, far) {
		s.x = (Math.random() - 0.5) * 2.6;
		s.y = (Math.random() - 0.5) * 2.6;
		s.z = far ? 1 : 0.05 + Math.random() * 0.95;
		s.pz = s.z;
		s.k = Math.floor(Math.random() * 3);
		return s;
	};

	var fill = function () {
		var count = Math.round(Math.max(220, Math.min(900, w * h * STARS_PER_PX)));
		while (stars.length < count) {
			stars.push(spawn({}, false));
		}
		stars.length = count;
	};

	var drawStars = function (dt, cx, cy, warp) {
		var k = Math.min(w, 1000) * 0.34;

		stars.forEach(function (s) {
			s.pz = s.z;
			s.z -= dt * speed * 0.22;
			if (s.z <= 0.03) {
				spawn(s, true);
				return;
			}

			var x = cx + (s.x / s.z) * k;
			var y = cy + (s.y / s.z) * k;
			if (x < -40 || x > w + 40 || y < -40 || y > h + 40) {
				spawn(s, true);
				return;
			}

			/* Where it was last frame: a fast star is drawn as a streak from there */
			var px = cx + (s.x / s.pz) * k;
			var py = cy + (s.y / s.pz) * k;
			var near = 1 - s.z;

			ctx.globalAlpha = Math.min(1, 0.45 + near * 0.8);
			if (Math.hypot(x - px, y - py) < 1.5) {
				var r = 1 + near * 2.2;
				ctx.fillStyle = colors[s.k];
				ctx.fillRect(x - r / 2, y - r / 2, r, r);
			} else {
				ctx.strokeStyle = colors[s.k];
				ctx.lineWidth = 0.6 + near * (1.6 + warp * 1.2);
				ctx.beginPath();
				ctx.moveTo(px, py);
				ctx.lineTo(x, y);
				ctx.stroke();
			}
		});
	};

	/* --- COMETS --- */

	/* Each comet: a tail that thins out behind it, a glow and a white head, lit by adding light */
	var drawComets = function (dt, cx, cy, warp) {
		var size = Math.min(w, h * 1.6, 1100);
		var spin = 0.55 + speed * 2.1;
		var tail = Math.min(2.6, 0.55 + speed * 0.75);

		var at = function (c, angle) {
			var ex = Math.cos(angle) * c.r * size;
			var ey = Math.sin(angle) * c.r * size * c.tilt;
			var cos = Math.cos(c.rot);
			var sin = Math.sin(c.rot);
			return { x: cx + ex * cos - ey * sin, y: cy + ex * sin + ey * cos };
		};

		/* The ones behind the centre first, so the nearer ones are drawn over them */
		var order = comets.map(function (c) {
			c.a += dt * c.w * spin;
			return { c: c, z: Math.sin(c.a) * Math.sign(c.w) };
		}).sort(function (a, b) {
			return a.z - b.z;
		});

		ctx.lineCap = 'round';
		order.forEach(function (o) {
			var c = o.c;
			var color = colors[c.k];
			var depth = 0.55 + (0.45 * (o.z + 1)) / 2;
			var dir = Math.sign(c.w);
			var prev = at(c, c.a);
			var tip = prev;

			ctx.globalCompositeOperation = 'lighter';
			ctx.strokeStyle = color;
			for (var j = 1; j <= 36; j++) {
				var q = j / 36;
				var p = at(c, c.a - dir * tail * q);
				var fade = Math.pow(1 - q, 1.6);
				ctx.globalAlpha = fade * 0.85 * depth;
				ctx.lineWidth = (1 + 6 * fade) * depth;
				ctx.beginPath();
				ctx.moveTo(prev.x, prev.y);
				ctx.lineTo(p.x, p.y);
				ctx.stroke();
				prev = p;
			}

			var glow = 26 * depth * (1 + warp * 0.5);
			var gradient = ctx.createRadialGradient(tip.x, tip.y, 0, tip.x, tip.y, glow);
			gradient.addColorStop(0, color);
			gradient.addColorStop(1, 'transparent');
			ctx.globalAlpha = 0.75 * depth;
			ctx.fillStyle = gradient;
			ctx.beginPath();
			ctx.arc(tip.x, tip.y, glow, 0, Math.PI * 2);
			ctx.fill();

			ctx.globalCompositeOperation = 'source-over';
			ctx.globalAlpha = depth;
			ctx.fillStyle = head;
			ctx.beginPath();
			ctx.arc(tip.x, tip.y, 4.5 * depth, 0, Math.PI * 2);
			ctx.fill();
		});
	};

	/* One frame, dt seconds after the last; dt 0 draws the field as it stands */
	var frame = function (dt) {
		var ease = Math.min(1, dt * 3);

		boost *= Math.pow(0.12, dt);
		speed += (BASE + hover * HOVER + boost - speed) * ease;
		smx += (mx - smx) * ease;
		smy += (my - smy) * ease;

		var cx = w * centerX - smx * 60;
		var cy = h * centerY - smy * 50;
		var warp = Math.min(1, (speed - BASE) / 2);

		ctx.clearRect(0, 0, w, h);
		drawStars(dt, cx, cy, warp);
		ctx.globalAlpha = 1;
		drawComets(dt, cx, cy, warp);
		ctx.globalAlpha = 1;
		ctx.globalCompositeOperation = 'source-over';
	};

	/* --- LOOP --- */

	var tick = function (now) {
		if (!running) {
			return;
		}
		var dt = last ? Math.min(0.05, (now - last) / 1000) : 0;
		last = now;
		frame(dt);
		raf = window.requestAnimationFrame(tick);
	};

	/* A scroll sends the stars into warp: the faster the scroll, the faster they go */
	var onScroll = function () {
		var now = performance.now();
		var y = window.scrollY;
		var v = Math.abs(y - lastY) / Math.max(8, now - lastScroll);
		lastY = y;
		lastScroll = now;
		boost = Math.min(BOOST_MAX, Math.max(boost, v * 1.6));
	};

	/* With a mouse over the band the field leans away from it and speeds up a little */
	var onMove = function (event) {
		if (event.pointerType !== 'mouse') {
			return;
		}
		var box = band.getBoundingClientRect();
		mx = (event.clientX - box.left) / box.width - 0.5;
		my = (event.clientY - box.top) / box.height - 0.5;
		hover = 1;
	};

	var onLeave = function () {
		hover = 0;
	};

	var start = function () {
		running = true;
		last = 0;
		lastY = window.scrollY;
		lastScroll = performance.now();
		window.addEventListener('scroll', onScroll, { passive: true });
		band.addEventListener('pointermove', onMove, { passive: true });
		band.addEventListener('pointerleave', onLeave);
		raf = window.requestAnimationFrame(tick);
	};

	var stop = function () {
		running = false;
		window.cancelAnimationFrame(raf);
		window.removeEventListener('scroll', onScroll);
		band.removeEventListener('pointermove', onMove);
		band.removeEventListener('pointerleave', onLeave);
	};

	/* With motion off the field stands still at its calm speed: no streaks, no lean */
	var still = function () {
		speed = BASE;
		boost = 0;
		hover = 0;
		mx = my = smx = smy = 0;
		frame(0);
	};

	var update = function () {
		var should = motionOn() && visible && !document.hidden;
		if (should === running) {
			return;
		}
		if (should) {
			start();
		} else {
			stop();
			if (!motionOn()) {
				still();
			}
		}
	};

	/* Sharp on high-density screens, but never more than twice the pixels */
	var resize = function () {
		var box = canvas.getBoundingClientRect();
		var dpr = Math.min(2, window.devicePixelRatio || 1);
		w = box.width;
		h = box.height;
		canvas.width = Math.max(1, Math.round(w * dpr));
		canvas.height = Math.max(1, Math.round(h * dpr));
		ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
		readStyle();
		fill();
		frame(0);
	};

	new ResizeObserver(resize).observe(canvas);

	new IntersectionObserver(function (entries) {
		visible = entries[entries.length - 1].isIntersecting;
		update();
	}).observe(band);

	new MutationObserver(update).observe(root, { attributes: true, attributeFilter: ['data-motion'] });
	document.addEventListener('visibilitychange', update);
})();
