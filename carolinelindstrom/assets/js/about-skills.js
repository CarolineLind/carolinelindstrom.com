/* --------------------------------------------------
 * ------------------ ABOUT SKILLS ------------------
 * -------------------------------------------------- */

/*
"Färdigheter" on "Om mig" (inc/about-skills.php, components/about-skills.css):
	Levels: each level's name becomes a button. Choosing one turns the laptop
	to its lid, lifts that level's stickers and greys out the rest; choosing it
	again, or "Visa alla" under the levels, shows all.
	Below 1000 px (stacked) the levels are also an accordion: only their names
	show, and the chosen one opens its text and list. The button then says
	aria-expanded instead of aria-pressed, since that's what it does there. Which level a sticker belongs to comes from the lists in
	the block editor, matched by name.
	The laptop: three.js (assets/js/vendor/three.min.js, tools/three/), loaded
	only when the section comes near the screen, and drawn only while it's on
	screen. It turns slowly on its own with motion on (paused while the pointer
	is over it, and by the joystick's middle button). Drag to turn it (and to
	tilt it, with a mouse); a finger only turns it, so the page still scrolls.
	Hover or tap a sticker for its name and level (Escape hides it).
	Without WebGL, or if three.js fails, the laptop is hidden: the lists say
	the same.
Ported from the design's Laptop3D.dc.html. Decision: docs/decisions/0014-about-skills.md.
Loaded on Om mig only (inc/enqueue.php).
*/
(function () {
	'use strict';

	var section = document.querySelector('.about-skills');
	var stage = section && section.querySelector('[data-skills-laptop]');

	if (!stage) {
		return;
	}

	var root = document.documentElement;
	var canvas = stage.querySelector('canvas');
	var tip = stage.querySelector('.skills-laptop__tip');
	var status = section.querySelector('[data-skills-status]');
	var pauseButton = stage.querySelector('[data-skills-pause]');
	var stickerData = JSON.parse(stage.getAttribute('data-stickers') || '[]');
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)');

	var motionOn = function () {
		return root.getAttribute('data-motion') === 'on' && !reduce.matches;
	};

	var state = {
		level: -1,
		paused: false
	};

	/* --------------------- LEVELS --------------------- */

	/*
	The groups inside the section, best first. Each knows its names (lower
	case, from its list) and how many stars it has
	*/
	var levels = Array.prototype.slice.call(section.querySelectorAll('.wp-block-group'))
		.filter(function (group) {
			return group.querySelector('h3');
		})
		.map(function (group) {
			var heading = group.querySelector('h3');
			var name = heading.querySelector('.about-skills__level-name');

			return {
				group: group,
				heading: heading,
				title: (name || heading).textContent.trim(),
				names: Array.prototype.map.call(group.querySelectorAll('li'), function (item) {
					return item.textContent.trim().toLowerCase();
				})
			};
		});

	var levelOf = function (name) {
		var key = name.toLowerCase();

		for (var i = 0; i < levels.length; i++) {
			if (levels[i].names.indexOf(key) !== -1) {
				return i;
			}
		}
		return -1;
	};

	/* The heading's content moves into a button, so the heading stays a heading */
	levels.forEach(function (level, i) {
		var button = document.createElement('button');

		button.type = 'button';
		button.className = 'about-skills__level-button';

		while (level.heading.firstChild) {
			button.appendChild(level.heading.firstChild);
		}
		level.heading.appendChild(button);
		level.group.classList.add('about-skills__level');

		/*
		Everything after the name goes into a panel, which slides open and
		shut in the accordion (about-skills.css)
		*/
		var panel = document.createElement('div');
		var inner = document.createElement('div');

		panel.className = 'about-skills__panel';
		inner.className = 'about-skills__panel-inner';
		while (level.heading.nextSibling) {
			inner.appendChild(level.heading.nextSibling);
		}
		panel.appendChild(inner);
		level.heading.after(panel);
		level.button = button;

		button.addEventListener('click', function () {
			chooseLevel(state.level === i ? -1 : i);
		});
	});

	/* "Visa alla": under the last level, shown while a level is chosen */
	var reset = section.querySelector('[data-skills-reset]');

	if (reset && levels.length) {
		levels[levels.length - 1].group.after(reset);
	}

	/*
	The chosen level: is-chosen (the filled diamond, and open in the
	accordion), the others is-dimmed. The button's state is aria-pressed
	beside the laptop, aria-expanded in the accordion
	*/
	var accordion = window.matchMedia('(width < 1000px)');

	var showChosen = function () {
		var index = state.level;

		levels.forEach(function (level, i) {
			var chosen = i === index ? 'true' : 'false';

			level.button.removeAttribute(accordion.matches ? 'aria-pressed' : 'aria-expanded');
			level.button.setAttribute(accordion.matches ? 'aria-expanded' : 'aria-pressed', chosen);
			level.group.classList.toggle('is-chosen', i === index);
			level.group.classList.toggle('is-dimmed', index !== -1 && i !== index);
		});
	};

	accordion.addEventListener('change', showChosen);
	showChosen();

	var chooseLevel = function (index) {
		state.level = index;

		if (reset) {
			reset.hidden = index === -1;
		}

		showChosen();

		if (status) {
			status.textContent = index === -1
				? 'Visar alla stickers'
				: 'Markerar ' + levels[index].title + ': ' + stickerData.filter(function (sticker) {
					return sticker.level === index;
				}).map(function (sticker) {
					return sticker.name;
				}).join(', ');
		}

		if (index !== -1) {
			setPaused(true);
			if (scene) {
				scene.showBack();
			}
		}
		if (scene) {
			scene.wake();
		}
	};

	stickerData.forEach(function (sticker) {
		sticker.level = levelOf(sticker.name);
	});

	/*
	The button disappears when clicked, so focus goes to the level that was
	chosen instead of being lost
	*/
	if (reset) {
		reset.addEventListener('click', function () {
			var was = levels[state.level];

			chooseLevel(-1);
			if (was) {
				was.button.focus();
			}
		});
	}

	/* -------------------- JOYSTICK -------------------- */

	var setPaused = function (paused) {
		state.paused = paused;
		pauseButton.setAttribute('aria-label', pauseButton.getAttribute(paused ? 'data-label-paused' : 'data-label-playing'));
		pauseButton.classList.toggle('is-paused', paused);
	};

	pauseButton.addEventListener('click', function () {
		setPaused(!state.paused);
		if (scene) {
			scene.wake();
		}
	});

	var TURNS = {
		up: [0, -.18],
		down: [0, .18],
		left: [-Math.PI / 4, 0],
		right: [Math.PI / 4, 0]
	};

	Array.prototype.forEach.call(stage.querySelectorAll('[data-skills-turn]'), function (button) {
		button.addEventListener('click', function () {
			var turn = TURNS[button.getAttribute('data-skills-turn')];

			setPaused(true);
			if (scene) {
				scene.turn(turn[0], turn[1]);
			}
		});
	});

	/* --------------------- TOOLTIP -------------------- */

	var tipName = tip.querySelector('.skills-laptop__tip-name');
	var tipStars = tip.querySelector('.skills-laptop__tip-stars');
	var tipText = tip.querySelector('.skills-laptop__tip-text');
	var tipFor = null;

	var showTip = function (hit) {
		if (!hit) {
			tip.hidden = true;
			tipFor = null;
			return;
		}

		var sticker = hit.sticker;
		var level = levels[sticker.level];

		if (tipFor !== sticker) {
			tipFor = sticker;
			tipName.textContent = sticker.name;
			tipText.textContent = level ? level.title : '';
			tipStars.innerHTML = '';
			if (level) {
				tipStars.appendChild(level.heading.querySelector('.about-skills__meter').cloneNode(true));
			}
			tip.setAttribute('data-level', sticker.level);
		}

		tip.style.left = Math.round(hit.x) + 'px';
		tip.style.top = Math.round(hit.y) + 'px';
		tip.hidden = false;
	};

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && !tip.hidden) {
			showTip(null);
		}
	});

	/* ---------------------- SCENE --------------------- */

	var scene = null;

	var fail = function () {
		stage.classList.add('is-failed');
	};

	/* A three.js scene needs WebGL; without it, the lists are enough */
	var hasWebGL = function () {
		try {
			var test = document.createElement('canvas');
			return !!(window.WebGLRenderingContext && (test.getContext('webgl2') || test.getContext('webgl')));
		} catch (e) {
			return false;
		}
	};

	if (!hasWebGL()) {
		fail();
		return;
	}

	var load = function () {
		import(stage.getAttribute('data-three')).then(function (THREE) {
			scene = buildScene(THREE);
			stage.classList.add('is-ready');
		}).catch(fail);
	};

	/* Load three.js when the section is a screen away, not before */
	if ('IntersectionObserver' in window) {
		var near = new IntersectionObserver(function (entries) {
			if (entries[0].isIntersecting) {
				near.disconnect();
				load();
			}
		}, { rootMargin: '100% 0px' });
		near.observe(stage);
	} else {
		load();
	}

	/* A rounded rectangle, for the lid, the base, the screen and the trackpad */
	var roundedRect = function (THREE, w, h, r) {
		var shape = new THREE.Shape();
		var x = -w / 2;
		var y = -h / 2;

		shape.moveTo(x + r, y);
		shape.lineTo(x + w - r, y);
		shape.quadraticCurveTo(x + w, y, x + w, y + r);
		shape.lineTo(x + w, y + h - r);
		shape.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
		shape.lineTo(x + r, y + h);
		shape.quadraticCurveTo(x, y + h, x, y + h - r);
		shape.lineTo(x, y + r);
		shape.quadraticCurveTo(x, y, x + r, y);
		return shape;
	};

	/* A colour token from the CSS, so both modes come from tokens.css */
	var token = function (name) {
		return getComputedStyle(stage).getPropertyValue(name).trim();
	};

	var buildScene = function (THREE) {
		var renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: true, alpha: true });
		renderer.setPixelRatio(Math.min(2, window.devicePixelRatio || 1));
		renderer.toneMapping = THREE.ACESFilmicToneMapping;
		renderer.toneMappingExposure = 1.05;

		var world = new THREE.Scene();

		/* A small studio around the laptop, only for the metal's and glass's reflections */
		var studio = new THREE.Scene();
		studio.background = new THREE.Color(0x0c0b12);

		var panel = function (w, h, x, y, z, ry, rx, color) {
			var mesh = new THREE.Mesh(new THREE.PlaneGeometry(w, h), new THREE.MeshBasicMaterial({ color: color, side: THREE.DoubleSide }));
			mesh.position.set(x, y, z);
			mesh.rotation.set(rx || 0, ry || 0, 0);
			studio.add(mesh);
		};

		panel(40, 14, 0, 30, 0, 0, Math.PI / 2, 0xffffff);
		panel(16, 30, 34, 8, 8, -Math.PI / 2, 0, 0xf4f2fb);
		panel(16, 30, -34, 8, -6, Math.PI / 2, 0, 0xcdccf9);
		panel(50, 6, 0, 4, -34, 0, 0, 0x8e86e8);
		panel(30, 10, 0, 10, 34, Math.PI, 0, 0xb7dcff);

		var pmrem = new THREE.PMREMGenerator(renderer);
		world.environment = pmrem.fromScene(studio, .04).texture;
		pmrem.dispose();

		var camera = new THREE.PerspectiveCamera(30, 1, .1, 300);

		/*
		The design's light strengths were set for older three.js, which
		multiplied lights by π; current three.js doesn't, so they're π times
		stronger here to look the same
		*/
		var key = new THREE.DirectionalLight(0xffffff, 1.1 * Math.PI);
		key.position.set(18, 30, 22);
		world.add(key);

		var rim = new THREE.DirectionalLight(0xcdccf9, .7 * Math.PI);
		rim.position.set(-22, 14, -30);
		world.add(rim);
		world.add(new THREE.AmbientLight(0x8e86e8, .15 * Math.PI));

		var laptop = new THREE.Group();
		laptop.position.y = -2;
		world.add(laptop);

		var aluminium = new THREE.MeshPhysicalMaterial({ color: new THREE.Color(token('--skills-aluminium') || '#6a6782'), metalness: .9, roughness: .34, clearcoat: .25, clearcoatRoughness: .4, envMapIntensity: 1.1 });
		var dark = new THREE.MeshStandardMaterial({ color: 0x15131f, metalness: .3, roughness: .6 });

		/* Sizes: width, depth, base thickness, lid height, lid thickness, corner radius */
		var W = 30.4;
		var D = 21;
		var BT = .62;
		var LH = 19.6;
		var LT = .36;
		var R = 1.25;

		var extruded = function (w, h, r, depth, bevel) {
			return new THREE.ExtrudeGeometry(roundedRect(THREE, w, h, r), { depth: depth, bevelEnabled: true, bevelThickness: bevel, bevelSize: bevel, bevelSegments: 4, curveSegments: 16 });
		};

		/* The base, the keyboard and the trackpad */
		var base = new THREE.Mesh(extruded(W, D, R, BT, .14), aluminium);
		base.rotation.x = -Math.PI / 2;
		laptop.add(base);

		var top = BT + .14;

		var well = new THREE.Mesh(new THREE.ShapeGeometry(roundedRect(THREE, 26.4, 10.6, .5)), new THREE.MeshStandardMaterial({ color: 0x1b1926, roughness: .8 }));
		well.rotation.x = -Math.PI / 2;
		well.position.set(0, top + .005, -3.7);
		laptop.add(well);

		var keySpots = [];
		var rows = [[14, .55], [14, 1], [14, 1], [13, 1], [12, 1], [10, 1]];
		var spaceBar = [1.4, 1.4, 1.4, 1.6, 7.6, 1.6, 1.4, 1.4, 1.4, 1.4];
		var z = -8.6;

		rows.forEach(function (row, r) {
			var count = row[0];
			var h = row[1] * 1.45;
			var kw = (25.4 - (count - 1) * .36) / count;

			for (var c = 0; c < count; c++) {
				var w = kw;
				var x = -12.7 + c * (kw + .36) + kw / 2;

				if (r === 5) {
					var acc = -12.7;
					for (var q = 0; q < c; q++) {
						acc += spaceBar[q] + .36;
					}
					w = spaceBar[c];
					x = acc + w / 2;
				}
				keySpots.push([x, z + h / 2, w, h]);
			}
			z += h + .34;
		});

		var keys = new THREE.InstancedMesh(new THREE.BoxGeometry(1, .16, 1), new THREE.MeshStandardMaterial({ color: 0x14121c, roughness: .55, metalness: .05 }), keySpots.length);
		var matrix = new THREE.Matrix4();
		var still = new THREE.Quaternion();

		keySpots.forEach(function (spot, i) {
			matrix.compose(new THREE.Vector3(spot[0], top + .09, spot[1]), still, new THREE.Vector3(spot[2], 1, spot[3]));
			keys.setMatrixAt(i, matrix);
		});
		laptop.add(keys);

		var pad = new THREE.Mesh(new THREE.ShapeGeometry(roundedRect(THREE, 11.5, 6.6, .7)), new THREE.MeshPhysicalMaterial({ color: 0x5f5c76, metalness: .4, roughness: .18, clearcoat: 1, clearcoatRoughness: .15 }));
		pad.rotation.x = -Math.PI / 2;
		pad.position.set(0, top + .006, 5.9);
		laptop.add(pad);

		var notch = new THREE.Mesh(new THREE.BoxGeometry(4.2, .12, .5), dark);
		notch.position.set(0, top - .02, D / 2 + .05);
		laptop.add(notch);

		[[-12.5, -8.5], [12.5, -8.5], [-12.5, 8.5], [12.5, 8.5]].forEach(function (spot) {
			var foot = new THREE.Mesh(new THREE.CylinderGeometry(.7, .7, .14, 24), dark);
			foot.position.set(spot[0], -.2, spot[1]);
			laptop.add(foot);
		});

		/* The hinge and the lid, with the screen on its front */
		var hingeBar = new THREE.Mesh(new THREE.CylinderGeometry(.42, .42, 24, 32), dark);
		hingeBar.rotation.z = Math.PI / 2;
		hingeBar.position.set(0, top + .1, -D / 2 + .45);
		laptop.add(hingeBar);

		var hinge = new THREE.Group();
		hinge.position.set(0, top + .1, -D / 2 + .45);
		hinge.rotation.x = -.24;
		laptop.add(hinge);

		var lid = new THREE.Mesh(extruded(W, LH, R, LT, .1), aluminium);
		lid.position.set(0, LH / 2 + .25, -LT - .1);
		hinge.add(lid);

		var bezel = new THREE.Mesh(new THREE.ShapeGeometry(roundedRect(THREE, W - .4, LH - .4, R * .85)), new THREE.MeshStandardMaterial({ color: 0x07070b, roughness: .4 }));
		bezel.position.set(0, LH / 2 + .25, .08);
		hinge.add(bezel);

		var glass = new THREE.Mesh(new THREE.ShapeGeometry(roundedRect(THREE, W - 1.8, LH - 2.4, .35)), new THREE.MeshPhysicalMaterial({ color: 0x000000, metalness: 0, roughness: .04, clearcoat: 1, clearcoatRoughness: .02, envMapIntensity: .6 }));
		glass.position.set(0, LH / 2 + .25 - .35, .1);
		hinge.add(glass);

		var webcam = new THREE.Mesh(new THREE.CircleGeometry(.12, 20), new THREE.MeshStandardMaterial({ color: 0x1c1a28, roughness: .3 }));
		webcam.position.set(0, LH + .25 - .55, .1);
		hinge.add(webcam);

		/* The <cl> logo on the back of the lid, drawn in the site's mono font */
		var logoCanvas = document.createElement('canvas');
		logoCanvas.width = 512;
		logoCanvas.height = 256;

		var logoInk = logoCanvas.getContext('2d');
		var logoTexture = new THREE.CanvasTexture(logoCanvas);
		var drawLogo = function () {
			logoInk.clearRect(0, 0, 512, 256);
			logoInk.fillStyle = '#ffffff';
			logoInk.font = '600 150px "JetBrains Mono", ui-monospace, monospace';
			logoInk.textAlign = 'center';
			logoInk.textBaseline = 'middle';
			logoInk.fillText('<cl>', 256, 132);
			logoTexture.needsUpdate = true;
		};

		drawLogo();
		if (document.fonts && document.fonts.load) {
			document.fonts.load('600 150px "JetBrains Mono"').then(drawLogo, function () {});
		}

		var logo = new THREE.Mesh(new THREE.PlaneGeometry(4.4, 2.2), new THREE.MeshPhysicalMaterial({ color: 0xe9e7f6, alphaMap: logoTexture, transparent: true, metalness: 1, roughness: .08, clearcoat: 1 }));
		logo.rotation.y = Math.PI;
		logo.position.set(0, LH / 2 + .25, -LT - .21);
		hinge.add(logo);

		/* A soft shadow under the laptop */
		var shadowCanvas = document.createElement('canvas');
		shadowCanvas.width = 256;
		shadowCanvas.height = 256;

		var shadowInk = shadowCanvas.getContext('2d');
		var fade = shadowInk.createRadialGradient(128, 128, 10, 128, 128, 128);
		fade.addColorStop(0, 'rgba(0, 0, 0, .55)');
		fade.addColorStop(1, 'rgba(0, 0, 0, 0)');
		shadowInk.fillStyle = fade;
		shadowInk.fillRect(0, 0, 256, 256);

		var shadow = new THREE.Mesh(new THREE.PlaneGeometry(44, 32), new THREE.MeshBasicMaterial({ map: new THREE.CanvasTexture(shadowCanvas), transparent: true, depthWrite: false }));
		shadow.rotation.x = -Math.PI / 2;
		shadow.position.y = -.3;
		laptop.add(shadow);

		/* ------------------- STICKERS ------------------- */

		/*
		Each sticker is a plane on the back of the lid. Its shader can grey it
		out (uGray, for the levels not chosen) and run a band of light across it
		(uShine at uTime, when its level is chosen)
		*/
		var stickers = [];
		var visible = false;
		var frame = 0;
		var settle = 0;
		var lidW = W - 1.2;
		var lidH = LH - 1.2;
		var loader = new THREE.TextureLoader();

		stickerData.forEach(function (sticker, i) {
			loader.load(sticker.src, function (texture) {
				texture.colorSpace = THREE.SRGBColorSpace;
				texture.anisotropy = renderer.capabilities.getMaxAnisotropy();

				var sw = sticker.w / 860 * lidW * 1.05;
				var sh = sw * texture.image.height / texture.image.width;
				var uniforms = { uGray: { value: 0 }, uShine: { value: 0 }, uTime: { value: -1 } };
				var material = new THREE.MeshPhysicalMaterial({ map: texture, emissive: 0xffffff, emissiveMap: texture, emissiveIntensity: 0, transparent: true, alphaTest: .15, roughness: .45, clearcoat: .6, clearcoatRoughness: .35, polygonOffset: true, polygonOffsetFactor: -1 - i * .05 });

				material.onBeforeCompile = function (shader) {
					Object.assign(shader.uniforms, uniforms);
					shader.fragmentShader = 'uniform float uGray;\nuniform float uShine;\nuniform float uTime;\n' + shader.fragmentShader.replace(
						'#include <map_fragment>',
						'#include <map_fragment>\n' +
						'float lum = dot(diffuseColor.rgb, vec3(.299, .587, .114));\n' +
						'diffuseColor.rgb = mix(diffuseColor.rgb, vec3(lum), uGray);\n' +
						'float sd = abs((vMapUv.x * .8 + vMapUv.y * .6) / 1.4 - uTime);\n' +
						'float band = smoothstep(.08, 0., sd) * .75 + smoothstep(.2, 0., sd) * .25;\n' +
						'diffuseColor.rgb += band * uShine * .65;'
					);
				};

				var mesh = new THREE.Mesh(new THREE.PlaneGeometry(sw, sh), material);
				mesh.rotation.y = Math.PI;
				mesh.rotation.z = -sticker.r * Math.PI / 180;
				mesh.position.set(-(sticker.x / 100 - .5) * lidW, LH / 2 + .25 + (.5 - sticker.y / 100) * lidH, -LT - .24 - i * .002);
				mesh.userData = { sticker: sticker, uniforms: uniforms, baseY: mesh.position.y, baseZ: mesh.position.z, phase: i * .7, scale: 1, gray: 0, sweepFrom: null };

				hinge.add(mesh);
				stickers.push(mesh);
				wake();
			}, undefined, function () {});
		});

		/* -------------------- CAMERA -------------------- */

		/* The camera backs off on narrow stages, so the whole laptop fits */
		var fit = function () {
			var w = stage.clientWidth;
			var h = stage.clientHeight;
			var distance;

			renderer.setSize(w, h, false);
			camera.aspect = w / h;
			distance = Math.max(60, 22 / (Math.tan(15 * Math.PI / 180) * camera.aspect));
			camera.position.set(0, 18 * distance / 60, distance);
			camera.lookAt(0, 4.5, 0);
			camera.updateProjectionMatrix();
			wake();
		};

		fit();
		new ResizeObserver(fit).observe(stage);

		/* ----------------- TURN AND TILT ---------------- */

		var TILT_MIN = -.5;
		var TILT_MAX = .7;
		var pointer = { over: false, drag: null, spin: 0 };
		var target = null;

		laptop.rotation.y = Math.PI * .82;
		laptop.rotation.x = .04;

		var clampTilt = function (value) {
			return Math.max(TILT_MIN, Math.min(TILT_MAX, value));
		};

		/* Turn to a target: eased with motion on, at once without */
		var turnTo = function (y, x) {
			pointer.spin = 0;
			if (motionOn()) {
				target = { y: y, x: x };
			} else {
				target = null;
				laptop.rotation.y = y;
				laptop.rotation.x = x;
			}
			wake();
		};

		/* ------------------ RAYCASTING ------------------ */

		var ray = new THREE.Raycaster();
		var aim = new THREE.Vector2();
		var solids = [base, lid, glass, bezel, logo];

		/* The sticker under a point on the screen, if the lid isn't in the way */
		var pick = function (event) {
			var box = stage.getBoundingClientRect();
			var px = event.clientX - box.left;
			var py = event.clientY - box.top;
			var hits;

			aim.set(px / box.width * 2 - 1, -(py / box.height) * 2 + 1);
			ray.setFromCamera(aim, camera);
			hits = ray.intersectObjects(stickers.concat(solids), false);

			if (hits.length && hits[0].object.userData.sticker) {
				return { sticker: hits[0].object.userData.sticker, x: px, y: py };
			}
			return null;
		};

		var onJoystick = function (event) {
			return event.target.closest && event.target.closest('.skills-joystick');
		};

		stage.addEventListener('pointerenter', function (event) {
			if (event.pointerType === 'mouse') {
				pointer.over = true;
			}
		});

		stage.addEventListener('pointerleave', function (event) {
			pointer.over = false;
			pointer.drag = null;
			if (event.pointerType === 'mouse') {
				showTip(null);
			}
			wake();
		});

		stage.addEventListener('pointerdown', function (event) {
			if (onJoystick(event) || event.button > 0) {
				return;
			}

			pointer.drag = { x0: event.clientX, y0: event.clientY, x: event.clientX, y: event.clientY, mouse: event.pointerType === 'mouse' };
			pointer.spin = 0;
			target = null;
			showTip(null);

			try {
				stage.setPointerCapture(event.pointerId);
			} catch (e) {}
		});

		stage.addEventListener('pointermove', function (event) {
			var drag = pointer.drag;

			if (drag) {
				var dx = event.clientX - drag.x;

				laptop.rotation.y += dx * .01;
				pointer.spin = motionOn() ? dx * .01 : 0;

				/* A finger only turns; up and down scroll the page (touch-action: pan-y) */
				if (drag.mouse) {
					laptop.rotation.x = clampTilt(laptop.rotation.x + (event.clientY - drag.y) * .004);
				}
				drag.x = event.clientX;
				drag.y = event.clientY;
				wake();
				return;
			}

			if (event.pointerType === 'mouse' && !onJoystick(event)) {
				showTip(pick(event));
			}
		});

		var release = function (event) {
			var drag = pointer.drag;

			pointer.drag = null;

			/* A tap (hardly moved): show what's under it */
			if (drag && event.type === 'pointerup' && Math.abs(event.clientX - drag.x0) < 6 && Math.abs(event.clientY - drag.y0) < 6) {
				showTip(pick(event));
			}
			wake();
		};

		stage.addEventListener('pointerup', release);
		stage.addEventListener('pointercancel', release);

		/* ------------------ THE THEME ------------------- */

		/* The aluminium follows light and dark mode (--skills-aluminium) */
		new MutationObserver(function () {
			aluminium.color.set(token('--skills-aluminium') || '#6a6782');
			wake();
		}).observe(root, { attributes: true, attributeFilter: ['data-theme', 'data-motion'] });

		/* ------------------- DRAWING -------------------- */

		/*
		Frames are drawn only while the stage is on screen and the tab is
		visible. Without motion, a frame is drawn only when something changed
		*/

		function tick() {
			frame = 0;

			var moving = motionOn();
			var now = performance.now() / 1000;
			var busy = false;

			if (target) {
				laptop.rotation.y += (target.y - laptop.rotation.y) * .12;
				laptop.rotation.x += (target.x - laptop.rotation.x) * .12;
				if (Math.abs(target.y - laptop.rotation.y) < .002 && Math.abs(target.x - laptop.rotation.x) < .002) {
					target = null;
				}
				busy = true;
			} else if (moving && !pointer.over && !pointer.drag && !state.paused) {
				laptop.rotation.y += .0045;
				busy = true;
			}

			if (!pointer.drag && Math.abs(pointer.spin) > .0001) {
				laptop.rotation.y += pointer.spin;
				pointer.spin *= .92;
				busy = true;
			}

			/* Tilted back, the laptop sinks a little, so its lid stays in view */
			var tilt = Math.max(0, Math.min(1, -laptop.rotation.x / .46));
			var sinkTo = -2 - tilt * 6.5;

			laptop.position.y = moving ? laptop.position.y + (sinkTo - laptop.position.y) * .12 : sinkTo;
			if (Math.abs(sinkTo - laptop.position.y) > .001) {
				busy = true;
			}

			stickers.forEach(function (mesh) {
				var data = mesh.userData;
				var chosen = state.level !== -1 && data.sticker.level === state.level;
				var other = state.level !== -1 && !chosen;
				var scaleTo = chosen ? 1.08 : 1;
				var grayTo = other ? 1 : 0;

				data.scale = moving ? data.scale + (scaleTo - data.scale) * .12 : scaleTo;
				data.gray = moving ? data.gray + (grayTo - data.gray) * .12 : grayTo;
				if (Math.abs(scaleTo - data.scale) > .0005 || Math.abs(grayTo - data.gray) > .002) {
					busy = true;
				}

				var lift = (data.scale - 1) / .08;

				mesh.scale.setScalar(data.scale);
				mesh.position.z = data.baseZ - lift * .25;
				mesh.position.y = data.baseY + (chosen && moving ? Math.sin(now * 1.5 + data.phase) * .07 * lift : 0);

				/* The chosen stickers bob, and a band of light runs across them once */
				if (chosen && data.sweepFrom === null) {
					data.sweepFrom = now;
				}
				if (!chosen) {
					data.sweepFrom = null;
				}

				var sweep = data.sweepFrom === null ? -1 : (now - data.sweepFrom) / .9 * 1.6 - .3;
				var shining = moving && sweep >= -.5 && sweep <= 1.4;

				data.uniforms.uShine.value = shining ? 1 : 0;
				data.uniforms.uTime.value = sweep;
				data.uniforms.uGray.value = data.gray;
				mesh.material.color.setScalar(1 - data.gray * .55);
				mesh.material.emissiveIntensity = lift * .12;

				if (chosen && moving) {
					busy = true;
				}
			});

			renderer.render(world, camera);

			/* A few more frames after the last change, so easing ends cleanly */
			settle = busy ? 3 : settle - 1;
			if (settle > 0 && visible && !document.hidden) {
				frame = requestAnimationFrame(tick);
			}
		}

		/* Function declarations, since the stickers and fit() call it before this line */
		function wake() {
			settle = 3;
			if (!frame && visible && !document.hidden) {
				frame = requestAnimationFrame(tick);
			}
		}

		new IntersectionObserver(function (entries) {
			visible = entries[0].isIntersecting;
			wake();
		}).observe(stage);

		document.addEventListener('visibilitychange', wake);
		document.addEventListener('clind:prefs', wake);
		reduce.addEventListener('change', wake);

		/* What the levels and the joystick ask of the scene */
		return {
			/* Turn the lid with the stickers towards the visitor, the shortest way round */
			showBack: function () {
				var y = laptop.rotation.y;
				turnTo(Math.PI + Math.round((y - Math.PI) / (2 * Math.PI)) * 2 * Math.PI, -.46);
			},
			turn: function (dy, dx) {
				var from = target || { y: laptop.rotation.y, x: laptop.rotation.x };
				turnTo(from.y + dy, clampTilt(from.x + dx));
			},
			wake: wake
		};
	};
})();
