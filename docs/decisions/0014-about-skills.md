# 0014 – "Om mig": "Färdigheter" with a 3D laptop

- **Date:** 2026-11-28
- **Status:** Decided, built
- **Decided by:** Caroline Lindström; built by Claude Code

## In short

"Färdigheter" follows the design's `Laptop3D.dc.html` (used in `OmMigB`): a laptop in 3D with a sticker on its lid for each language, framework and tool, beside the three levels (Expert, Skicklig, Kunnig). The laptop turns slowly, can be dragged and steered with a joystick, and choosing a level turns it to its lid, lifts that level's stickers and greys out the rest.

## Decisions

**three.js, over the JavaScript budget** (Caroline's call). The page budget is 30 KB of JavaScript (CLAUDE.md); three.js is far more. A CSS 3D laptop (5–8 KB, like the "Läs vidare" notebooks) was offered and turned down: the design's metal, glass and reflections need WebGL. To keep the cost down:
- **Only the parts used.** `tools/three/` bundles the classes the laptop uses (`three-parts.mjs`) into one minified file, `assets/js/vendor/three.min.js`: 567 KB, 147 KB gzipped (three.js 0.187.0; the npm package has no minified build). Most of that is `WebGLRenderer` and its shaders, which any three.js scene needs. It's a one-off vendoring step like the font subsetting (0001), not a build step for the theme: run `npm run build:three` after changing the list or the version, and commit the result.
- **Loaded late.** `about-skills.js` (26 KB with its comments, 9 KB gzipped) loads three.js with `import()` only when the section is a screen away. Pages other than Om mig never load either.
- **Self-hosted,** so it's not third-party and needs no consent (0002). MIT License, `MIT-three.txt` beside it.
- **Drawn only when needed:** frames run only while the stage is on screen and the tab is visible, and stop when nothing moves.

**The words stay in the block editor; the theme owns the stickers.** The group with the class `about-skills` holds the h2, the intro, and one group per level (h3, paragraph, list of names), best first. The lists decide which level a sticker belongs to, matched by name, so moving a name between lists in the editor moves the sticker between levels. The stickers' images and places are in `inc/about-skills.php` (Caroline's call, over Customize: 18 stickers × 6 fields would be clumsy to edit there). A name with no sticker is just text; a sticker with no name in a list has no level.

**Without JavaScript or WebGL, the lists are the content.** The laptop, the "Välj en nivå" line and the buttons only appear with JavaScript, and the laptop hides itself if WebGL or three.js fails. The canvas has a short `aria-label`; screen readers get the levels and their lists, which say the same as the stickers.

**The levels are buttons inside their headings.** The script moves each h3's text into a `<button aria-pressed>`, so the heading stays a heading (a button can't hold one). The button's `::after` covers the whole level, so a click anywhere on it works, as in the design. The focus ring goes round the whole level with `:has()`, and round the button where `:has()` is missing. The change is announced in a polite live region ("Markerar Expert: HTML, CSS …").

**The tooltip is for the pointer only.** It repeats the sticker's name and level, which the lists already give, so it's `aria-hidden` and the stickers aren't tab stops. It follows WCAG 2.2 SC [1.4.13 Content on Hover or Focus](https://www.w3.org/WAI/WCAG22/Understanding/content-on-hover-or-focus.html): Escape hides it, and it stays while the pointer is on the sticker.

**Motion.** The laptop turns on its own only with `data-motion="on"` (and not with `prefers-reduced-motion`). It turns for longer than five seconds, so the joystick's middle button pauses it (SC [2.2.2 Pause, Stop, Hide](https://www.w3.org/WAI/WCAG22/Understanding/pause-stop-hide.html)); the button shows only when there's something to pause. Using the joystick or choosing a level pauses it too, as in the design. With motion off, the joystick and the levels turn the laptop at once instead of easing there, and the chosen stickers neither bob nor shine.

**A finger can scroll past it.** The design's stage had `touch-action: none`, which made a 440 px tall area of the phone impossible to scroll. Here it's `pan-y`: a finger drags the laptop round sideways and scrolls the page up and down. Tilting with a finger is left to the joystick.

**Colours: the design's, with a ringed diamond** (Caroline's call, 2026-11-28). The diamond that shows the chosen level is a state, so it needs 3:1 against what's around it (SC [1.4.11 Non-text Contrast](https://www.w3.org/WAI/WCAG22/Understanding/non-text-contrast.html)). The design's light colours don't have it in light mode (#E5B800 is 1.9:1 on white). Darker shades were tried first and didn't look right, and so did a dark core inside the diamond; so the levels keep the design's colours, and the chosen diamond is filled with a ring around it in the text colour: 16.5:1 on the page in dark mode (#F4F2FB on #15131F), 17:1 in light (#181A33 on white). The ring is a diamond of its own (`::after`), not an `outline`: an outline's corners grow rounder with its offset, and looked cut off. The design faded the levels not chosen to 55 % opacity, which took their text below 4.5:1; here their stars and dots turn the paragraphs' muted text colour (`--color-muted`, which reads clearly on the page in both modes) and the text keeps its contrast.

**An accordion below 1000 px** (Caroline's call, not in the design). Stacked under the laptop, the three levels' texts and lists made a long column; there only the names show, and choosing a level opens it (and filters the laptop, as beside it). One is open at a time, since one level is chosen at a time. The button's state follows what it does: `aria-expanded` in the accordion, `aria-pressed` beside the laptop, switched when the width crosses 1000 px. It slides open and shut (Caroline's call): the text and list sit in a panel the script adds, a one-row grid whose row grows from `0fr` to `1fr`, like the mobile menu (0003). That animates the height rather than only `transform` and `opacity` (CLAUDE.md), because the levels below have to move down with it. Opening is something entering, closing something leaving (0004): `--ease-out` over `--dur-slow`, `--ease-in` over `--dur-base`. With motion off it opens at once. Without JavaScript everything shows.

**"Visa alla" under the levels** (Caroline's call, not in the design). A plain text button that shows only while a level is chosen, the way back to all stickers besides clicking the chosen level again. It disappears when clicked, so focus moves to the level that was chosen rather than being lost (SC [2.4.3 Focus Order](https://www.w3.org/WAI/WCAG22/Understanding/focus-order.html)).

**Current three.js.** The design ran an older three.js. Two things changed: texture colour space (`colorSpace` instead of `encoding`) and lighting, which since r155 no longer multiplies lights by π ([three.js forum: Updates to lighting in r155](https://discourse.threejs.org/t/updates-to-lighting-in-three-js-r155/53733)). The design's light strengths are multiplied by π here to look the same, and the sticker shader reads `vMapUv` instead of `vUv`.

**The hint has its own background.** "Dra för att snurra" sits on the stage's glow, a gradient, which axe can't measure text on (CLAUDE.md, Gotchas); a solid background behind the text gives it a contrast axe can check.
