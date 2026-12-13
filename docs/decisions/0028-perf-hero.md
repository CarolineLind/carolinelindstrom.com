# 0028 – "Prestanda" hero: the field of stars in warp

- **Date:** 2026-12-13
- **Status:** Decided, built
- **Decided by:** Caroline Lindström; built by Claude Code

## In short

The top of "Prestanda" follows the design's board `PrestandaFx.dc.html`. The h1 and two paragraphs lie straight on a field of stars drawn in a canvas. The stars drift out of a point to the right, three comets circle it, and a scroll sends everything into warp speed. How it's built: `carolinelindstrom/README.md`, "Prestanda" hero.

## Decisions

**Built in the theme, words in Customize.** This is the same model as "Om mig" (0012) and "Tillgänglighet" (0017).

**The band is dark in light mode too** (Caroline's call, as in the design). The stars need the dark. The band covers the reading time and the hero (`.perf-top`). In light mode it takes back the dark mode's colours (`tokens.css`, DARK BAND), so the text keeps the dark mode's contrast.

**The letters' outlines do the work** (Caroline's call). Each letter has an outline of the band's colour, 3 px on the title and 2 px on the text, with a soft shadow under it. The stars run around and behind the text. WCAG names a thin outline as a way to keep contrast over a background that varies ([G18](https://www.w3.org/WAI/WCAG22/Techniques/general/G18)). [Understanding 1.4.3](https://www.w3.org/WAI/WCAG22/Understanding/contrast-minimum.html) counts a wide border around the letters as background. So the text is measured against the band's colour, which is the dark mode's own 4.5:1 and more.
- **First tried:** plates of the band's colour with soft edges behind the text. Caroline found them too heavy: the stars vanished in a box around the words.

**The contrast tests are given the band's colour as the text's background, clipped to the letters.** axe treats a `<canvas>` as an image and can't measure text over it. It also orders a canvas with `z-index: -1` above the text. The text therefore lies on a layer of its own above the canvas. It gets `background-color` in the band's colour with `background-clip: text`. Under the text colour that background never shows, but axe reads it (axe ignores `background-clip`) and measures the colour the outlines give. This is a way to make the tool measure the right thing, not a way to hide an error. The outlines guarantee that colour at every letter's edge, and the contrast was checked by hand. Padding with a matching negative margin makes the box axe measures fit the title's letters, which reach past its short line.

**Motion only with motion on.** The field loops for longer than 5 seconds, so WCAG 2.2.2 requires a way to stop it ([Understanding 2.2.2](https://www.w3.org/WAI/WCAG22/Understanding/pause-stop-hide)). That way is "Pausa rörelse", as on the rest of the site (0004). With motion off, one still frame is drawn. The loop also stops while the band is off screen or the tab is hidden. The mouse and scroll speed-ups are decoration and have no keyboard version, as with the people in 0017.

**90 % of the screen, up to the start page's maximum** (Caroline's call). From 721 px the band is `min(90svh, --hero-screen-max)` tall, minus the header, so the next section peeks up below it. On phones the height follows the text, and the stars get a room of their own under it (`--perf-phone-room`). There they stream from the middle of that room, without the fade toward the left.

**Performance.** The heading is the LCP, so content images on the page are lazy and lose WordPress's `fetchpriority="high"`, as on "Tillgänglighet". The canvas is absolutely placed (no layout shift) and drawn at most at 2× pixels. The script, about 5 KB unminified, loads on this page only.

**Not verified:** the motion live (checked as screenshots in headless Chrome only), Safari and Firefox, touch scrolling, VoiceOver, and 200 % text zoom. They are on Caroline's device checklist.
