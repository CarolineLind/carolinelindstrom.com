/* --------------------------------------------------
 * ------------------- PHOTO ZOOM -------------------
 * -------------------------------------------------- */

/*
Zoomed photos (inc/photo-zoom.php, components/photo-zoom.css): polaroids on
"Om mig", images on "Tillgänglighet". The dialog names the photos to zoom
(data-zoom-targets); its class says how they look zoomed.
	Each photo gets the magnifier button from the template. It opens the
	modal dialog with a copy of the photo: its largest file, uncropped, and the
	same caption (links included), tape and button colour (--tape, --zoom-tint). The photo on
	the page is hidden meanwhile, so it looks as if it has moved.
	With motion on, a view transition moves it there and back: the frame,
	photo, caption and button each have a name ("photo-zoom-frame" and so on)
	on the photo before the change and on the copy after it.
	Without view transitions, or with motion off, it simply changes.
	Escape, the close button and a click beside the photo close it, and
	focus goes back to the magnifier (the dialog does that).
Decisions: docs/decisions/0016-photo-zoom.md, 0026-a11y-zoom-modes.md.
Loaded on Om mig and Tillgänglighet (inc/enqueue.php).
*/
(function () {
	'use strict';

	var root = document.documentElement;
	var dialog = document.getElementById('clind-photo-zoom');
	var template = document.getElementById('clind-zoom-button');

	if (!dialog || !template || typeof dialog.showModal !== 'function') {
		return;
	}

	var frame = dialog.querySelector('.photo-zoom__frame');
	var zoomImg = dialog.querySelector('.photo-zoom__img');
	var zoomCaption = dialog.querySelector('.photo-zoom__caption');
	var closeButton = dialog.querySelector('.photo-zoom__button--close');
	var NAME = 'photo-zoom';

	/* The photo on the page that is zoomed now, and whether a move is under way */
	var current = null;
	var opener = null;
	var busy = false;

	/* How long to wait for the large file before moving with the small one (ms) */
	var LOAD_WAIT = 400;

	/* --------------------- PHOTO ---------------------- */

	/* The largest file in the srcset, with its width; else the file shown now */
	var largest = function (img) {
		var best = { url: img.currentSrc || img.src, width: img.naturalWidth || 0 };

		(img.getAttribute('srcset') || '').split(',').forEach(function (candidate) {
			var parts = candidate.trim().split(/\s+/);
			var width = parseInt(parts[1], 10);

			if (parts[0] && /w$/.test(parts[1] || '') && width > best.width) {
				best = { url: parts[0], width: width };
			}
		});

		return best;
	};

	/* Resolves when the image can be painted, or after LOAD_WAIT, whichever comes first */
	var ready = function (img) {
		var decoded = img.decode ? img.decode().catch(function () {}) : Promise.resolve();
		var timeout = new Promise(function (resolve) {
			setTimeout(resolve, LOAD_WAIT);
		});

		return Promise.race([decoded, timeout]);
	};

	/* The caption: the figcaption, or the paragraph under the image in an about-polaroid group */
	var captionOf = function (photo) {
		var caption = photo.querySelector('figcaption, p:not(:empty)');

		return caption && caption.textContent.trim() ? caption : null;
	};

	var fill = function (photo) {
		var img = photo.querySelector('img');
		var file = largest(img);
		var ratio = img.naturalWidth && img.naturalHeight ? img.naturalWidth / img.naturalHeight : 1;
		var caption = captionOf(photo);
		var text = caption ? caption.textContent.trim() : '';
		var style = getComputedStyle(photo);

		/* The file shown now first (already loaded), then the large one when it is ready */
		zoomImg.src = img.currentSrc || img.src;
		zoomImg.alt = img.alt;
		zoomImg.style.setProperty('--zoom-ratio', ratio);
		zoomImg.style.setProperty('--zoom-w', file.width ? file.width + 'px' : '100vw');

		/*
		A copy of the caption's content, not only its text, so links stay
		links. Ids are dropped, so none is on the page twice
		*/
		zoomCaption.replaceChildren();

		if (caption) {
			caption.childNodes.forEach(function (node) {
				var copy = node.cloneNode(true);

				if (copy.nodeType === Node.ELEMENT_NODE) {
					copy.removeAttribute('id');
					copy.querySelectorAll('[id]').forEach(function (el) {
						el.removeAttribute('id');
					});
				}
				zoomCaption.appendChild(copy);
			});

			/* Spaces at the ends would show between the dot and the text */
			[zoomCaption.firstChild, zoomCaption.lastChild].forEach(function (node, end) {
				if (node && node.nodeType === Node.TEXT_NODE) {
					node.textContent = end ? node.textContent.trimEnd() : node.textContent.trimStart();
				}
			});
		}
		zoomCaption.hidden = !text;

		/* The tape's and the button's colour, as on the page */
		['--tape', '--zoom-tint'].forEach(function (prop) {
			var value = style.getPropertyValue(prop).trim();

			if (value) {
				frame.style.setProperty(prop, value);
			} else {
				frame.style.removeProperty(prop);
			}
		});

		if (file.url === zoomImg.src) {
			return Promise.resolve();
		}

		var large = new Image();
		large.src = file.url;

		return ready(large).then(function () {
			/* Swapped now if it loaded in time, or as soon as it does */
			if (large.complete && large.naturalWidth) {
				zoomImg.src = file.url;
			} else {
				large.addEventListener('load', function () {
					if (current === photo) {
						zoomImg.src = file.url;
					}
				});
			}
		});
	};

	/* --------------------- MOVE ----------------------- */

	/*
	The parts that move on their own, each under its own name: the frame,
	the photo, the caption and the button. Apart, the frame (a white box)
	can stretch to the new shape and the photo can widen its crop, which one
	snapshot of the whole polaroid can't do without looking stretched.
	The photo, caption and button are nested in the frame (see NESTED)
	*/
	var parts = function (photo, button) {
		return {
			frame: photo,
			img: photo.querySelector('img'),
			caption: captionOf(photo),
			button: button
		};
	};

	/*
	Nested view transition groups (Chrome and Edge 140) keep the parts inside
	the frame, which clips them. Without them each part would move on its own
	and, on a tilted polaroid, poke out past the frame mid-move, so there the
	polaroid moves as one snapshot instead
	*/
	var NESTED = !!(window.CSS && CSS.supports && CSS.supports('view-transition-group', 'contain'));

	var name = function (set, on) {
		Object.keys(set).forEach(function (key) {
			var el = set[key];

			if (!el || (!NESTED && key !== 'frame')) {
				return;
			}
			el.style.viewTransitionName = on ? NAME + '-' + key : '';

			if (key === 'frame' && NESTED) {
				el.style.setProperty('view-transition-group', on ? 'contain' : '');
			}
		});
	};

	/*
	Runs the change as a view transition when motion is on and the browser
	has them. from and to are the parts before and after; change() is the DOM
	change in between. direction ("opening" or "closing") goes on <html> while
	it runs: the photo shows only its larger snapshot (photo-zoom.css)
	*/
	/*
	The photo's corners before and after, for the CSS to animate between
	(photo-zoom.css, "THE MOVE"): without them the moving photo has the
	group's corners, and the real ones snap in at the end. A dialog that
	isn't open yet still has its computed corners
	*/
	var corners = function (from, to) {
		var before = getComputedStyle(from.img);
		var after = getComputedStyle(to.img);

		root.style.setProperty('--zoom-radius-from', before.borderTopLeftRadius);
		root.style.setProperty('--zoom-radius-to', after.borderTopLeftRadius);
		root.style.setProperty('--zoom-corner', after.getPropertyValue('corner-shape') || 'round');
	};

	var move = function (from, to, direction, change) {
		var animate = root.getAttribute('data-motion') === 'on' && typeof document.startViewTransition === 'function';

		if (!animate) {
			change();
			return Promise.resolve();
		}

		/* A caption on one side only would have no partner to move to */
		if (!from.caption || !to.caption) {
			from.caption = to.caption = null;
		}

		root.setAttribute('data-photo-zoom', direction);
		corners(from, to);
		name(from, true);

		var transition = document.startViewTransition(function () {
			name(from, false);
			name(to, true);
			change();
		});

		return transition.finished.catch(function () {}).then(function () {
			name(to, false);
			root.removeAttribute('data-photo-zoom');
			['--zoom-radius-from', '--zoom-radius-to', '--zoom-corner'].forEach(function (prop) {
				root.style.removeProperty(prop);
			});
		});
	};

	var open = function (photo, button) {
		if (busy || current) {
			return;
		}
		busy = true;
		current = photo;
		opener = button;

		fill(photo).then(function () {
			return move(parts(photo, button), parts(frame, closeButton), 'opening', function () {
				photo.setAttribute('data-zoomed', '');
				dialog.showModal();
				closeButton.focus();
			});
		}).then(function () {
			busy = false;
		});
	};

	var close = function () {
		if (busy || !current) {
			return;
		}
		busy = true;

		var photo = current;

		move(parts(frame, closeButton), parts(photo, opener), 'closing', function () {
			/* Shown first, so focus can go back to the magnifier inside it */
			photo.removeAttribute('data-zoomed');
			dialog.close();
			opener.focus({ preventScroll: true });
		}).then(function () {
			current = null;
			busy = false;
		});
	};

	/* -------------------- EVENTS ---------------------- */

	document.querySelectorAll(dialog.getAttribute('data-zoom-targets')).forEach(function (photo) {
		/* An image that is a link already does something when clicked */
		if (!photo.querySelector('img') || photo.querySelector('a img')) {
			return;
		}

		var button = template.content.firstElementChild.cloneNode(true);
		button.addEventListener('click', function () {
			open(photo, button);
		});
		photo.appendChild(button);
	});

	closeButton.addEventListener('click', close);

	/* Escape: the same move back instead of the dialog closing at once */
	dialog.addEventListener('cancel', function (event) {
		event.preventDefault();
		close();
	});

	/* A click beside the photo lands on the dialog itself */
	dialog.addEventListener('click', function (event) {
		if (event.target === dialog) {
			close();
		}
	});
})();
