/* --------------------------------------------------
 * ------------------- A11Y KEYS --------------------
 * -------------------------------------------------- */

/*
The keys in "Navigera med tangenterna" (components/a11y-keys.css), each a
cap and its name, become buttons: a click (mouse, Enter or Space) presses
the key and shows "Klick!" in a bubble above it for --dur-a11y-click. Screen
readers hear the same word from a live region. Only a toy: the button does
nothing else, and without JavaScript the keys stay plain <kbd>s with their
names, never a button that doesn't work.
Loaded on "Tillgänglighet" only (inc/enqueue.php).
Decision: docs/decisions/0021-a11y-code-and-keys.md.
*/
(function () {
	'use strict';

	var lists = document.querySelectorAll('.a11y-keys');
	var word = 'Klick!';

	if (!lists.length) {
		return;
	}

	var showFor = parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--dur-a11y-click')) || 900;

	/* One polite live region for all the keys */
	var live = document.createElement('span');
	live.className = 'sr-only';
	live.setAttribute('aria-live', 'polite');
	lists[0].after(live);

	var click = function (button) {
		clearTimeout(button.clindTimer);
		button.classList.add('is-clicked');
		button.clindTimer = setTimeout(function () {
			button.classList.remove('is-clicked');
		}, showFor);

		/* Emptied first, so the same word is read out again on the next click */
		live.textContent = '';
		setTimeout(function () {
			live.textContent = word;
		}, 50);
	};

	/* Each key (cap and name, inc/accessibility-case.php) becomes a button with the same content */
	lists.forEach(function (list) {
		list.querySelectorAll('.a11y-keys__key').forEach(function (key) {
			var button = document.createElement('button');
			var bubble = document.createElement('span');

			button.type = 'button';
			button.className = key.className;
			bubble.className = 'a11y-keys__click';
			bubble.setAttribute('aria-hidden', 'true');
			bubble.textContent = word;

			button.append.apply(button, Array.prototype.slice.call(key.childNodes));
			button.append(bubble);
			key.replaceWith(button);
			button.addEventListener('click', function () {
				click(button);
			});
		});
	});
})();
