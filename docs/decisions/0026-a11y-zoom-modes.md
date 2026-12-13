# 0026 – "Tillgänglighet": zoomed images and the zoom test in full screen mode

- **Date:** 2026-12-13
- **Status:** Decided, built
- **Decided by:** Caroline Lindström; built by Claude Code

## In short

Not in the design; added by Caroline. Two ways to see more on "Tillgänglighet":

- **The images** in "Ta till exempel undertexter", "HTML-semantik" (the braille display) and "Avslutningsvis" (FunkaMera) get a magnifier, as the polaroids on "Om mig" (0016). It moves the image to the middle of the window at its full size.
- **The zoom test** ("Testa själv", 0022) gets a button that moves the whole test into a dialog that fills the window, so there's room to see everything.

How it's built: `carolinelindstrom/README.md`, ""Om mig" and "Tillgänglighet": zoomed photos" and "Case sections (Tillgänglighet)".

## Decisions

**The polaroid zoom is reused, not copied.** `photo-zoom.js` was written for "Om mig". Now `inc/photo-zoom.php` says, page by page, which photos zoom (`data-zoom-targets` on the dialog) and how they look when zoomed: `polaroid` on "Om mig", `plain` on "Tillgänglighet". So the dialog, the focus handling, the large file and the view transition are the same code on both pages.

**Zoomed images have no frame.** The image gets the page's rounded corners. Its caption sits below it, styled like the label on the page: the page's colour, a thin edge, a dot in the button's colour and underlined links. On the page's colour, its contrast doesn't depend on the dimmed page behind it, and since it looks the same before and after, the move is calmer. The caption's content is copied with its elements, not as text, so the licence links in "Undertexter" stay links in the zoom (Caroline found them missing). Ids are dropped from the copy, and spaces at its ends are trimmed. Where squircles are supported, both have squircle corners, as the images on the page. **On phones (below 600 px) the image goes from edge to edge** (Caroline's call), with square corners: on the page it already fills the column, so zoomed with the gutter it barely grew. The caption keeps its margin. **The corners turn during the move:** from the image's on the page to the zoomed one's (38 px squircle to 38 px, or to square on phones). The script reads both and the CSS animates `border-radius` on `::view-transition-image-pair`, which clips the moving image. Not on the group: the group runs the browser's own move, and an animation of ours there would replace it. Before this, the moving image had square-ish corners and the real ones snapped in at the end. **On the page,** the braille photo and the code panels in "HTML-semantik" now have squircle corners too, as the other images and the start page's code editor (`--radius-code-squircle`).

**The braille photo is styled like the "Undertexter" image** (Caroline's call): a plate behind it, turned 2°, in sky, and its caption as the same label with a dot. The rules in `a11y-subtitles.css` cover both (`:is(.a11y-subtitles, .a11y-case) .wp-block-image`), with the plate's colour in `--a11y-sub-plate-color`.

**A colour of its own on each image** (Caroline's choice): the plates' lilac on "Undertexter", sky on the braille photo, the plate's yellow on FunkaMera (`--color-zoom-*`). The disc is larger than on the polaroids (36 px, inside the 44 px target), since the images are larger. As on the polaroids, it's the dark icon that has to stand out: the pastels are the same in both modes, and the icon (#15131F) has well over 3 : 1 against all of them ([WCAG 2.2 SC 1.4.11](https://www.w3.org/WAI/WCAG22/Understanding/non-text-contrast.html)).

**Images that are links don't zoom.** The video cards' images under "Föreläsningar" already open a page when clicked, so the script skips any image inside a link.

**The zoom test moves into a modal `<dialog>` instead of using the browser's real full screen** (the Fullscreen API). The Fullscreen API doesn't work on anything but video on iPhone: WebKit's own bug report says so ([WebKit bug 240312](https://bugs.webkit.org/show_bug.cgi?id=240312)), and developers still reported it missing in 2025 ([Apple Developer Forums](https://developer.apple.com/forums/thread/133248)). Not checked against MDN or caniuse. A dialog that fills the window works everywhere, and gives Escape, focus kept inside and an inert page for free, as with the photos.

**The test itself moves, not a copy.** The same elements go into the dialog and back, so the sliders keep their values and ids, and the test needs no second set of event listeners. An empty block as tall as the test holds its place, so the page doesn't shift. With motion on, a view transition moves the panel, the window, the sliders and the button. One curve both ways and a large move's duration, as in 0004.

**The button is in the "Testa själv" row, with an expand icon that turns into a cross** (Caroline's choice: an icon for full screen, not a magnifier, since it isn't a zoom). Wide, that row is the panel's top right corner, where Caroline wanted it. Stacked (phones), the window comes first, so the button ends up beside "Testa själv" under the window: in the top right corner it would cover the window's address bar. It's the same button before and after the move, so focus stays on it, and its words change from "Fullskärmsläge" to "Stäng fullskärmsläge". Since its words change with its state, it gets no `aria-pressed` (as the header toggles, CLAUDE.md).

> The button and its tooltip were replaced by a pill with a visible word in [0027](0027-a11y-zoom-templates.md).

**The tooltip is the button's name.** Its words are inside the button, hidden as `.sr-only` until the button is hovered or focused. Then they show as a small label to its left, so screen readers and sighted visitors get the same words. WCAG 2.2 SC 1.4.13 Content on Hover or Focus asks that such content can be dismissed, hovered and stays visible ([Understanding 1.4.13](https://www.w3.org/WAI/WCAG22/Understanding/content-on-hover-or-focus.html)). Escape hides it without moving the pointer or focus, a bridge covers the gap so the pointer can move onto it, and it stays until hover or focus leaves.

**The window doesn't get wider in full screen mode** (Caroline's call). The width slider still stops at 560 px. On a wide screen the dialog's panel is therefore at most 960 px wide (`--a11y-zoom-full-max`). The gain is the side-by-side layout where the case column is too narrow for it. On phones, the gain is a taller window: no header sits above it in the dialog, so the sticking window may take up to 60 % of the screen's height (`--a11y-zoom-full-window-max`) instead of 45 %.

**Tested:** keyboard (Enter opens, Escape closes, focus goes back to the button), axe on both open dialogs in light and dark mode at 1280 and 375 px, and pa11y on the page, all in headless Chrome. **Not verified:** VoiceOver, Safari and Firefox (one snapshot there, no nested view transition groups, see 0016), a real phone, text zoom.
