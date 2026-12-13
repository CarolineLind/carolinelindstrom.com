# 0031 – "Prestanda": the Core Web Vitals cards

- **Date:** 2026-12-13
- **Status:** Decided, built (in two steps: the cards, then the pinning)
- **Decided by:** Caroline Lindström; built by Claude Code

## In short

The three cards (LCP, FID, CLS) follow the design's `PrestandaFx.dc.html`: a small animated picture of what the metric measures beside the text, the abbreviation large in the card's colour, and the update about INP in a dashed box. How it's built: `carolinelindstrom/README.md`, "Prestanda": Core Web Vitals cards.

## Decisions

| Design | Theme | Why |
| --- | --- | --- |
| A pinned section where the page's scroll moves the cards sideways, dots morphing behind them | Built in two steps (Caroline's call): first the cards one under the other, which is also what shows on phones, with motion off and when a pinned card wouldn't fit; then the pinning, like "Läs vidare" on the start page (0011) | The stacked cards are the fallback the pinned version needs anyway, and each step can be judged on its own |
| The card a little see-through with a blur | Same (Caroline's call) | For the dots that will move behind it in step 2 |
| The pictures drawn with a `conic-gradient` ring animated through `@property` | The keyword band's ring (0029), shared through `clind_loading_ring()`. Every picture animates only `transform` and `opacity` | No repaint per frame |
| The pictures loop | Only with motion on. With motion off they stand still at their last step: the picture loaded, the menu open, the card pushed down | Motion follows the visitor's choice (0002); the last step is the one that shows what the metric is about |
| "LCP" large above the heading, hidden from screen readers, and "LCP – " hidden in the heading | Same; the theme does it when the page is rendered (`inc/performance-vitals.php`), so the editor content stays plain | The heading list then reads "LCP – Largest Contentful Paint" |
| The abbreviation on a highlighter stroke in light mode, a gradient | An `::after` in the flow, pulled up behind the lower half of the capitals with a negative margin (`--perf-vital-stroke-top`, `-h`) | axe can't measure text on a gradient, and takes an absolutely placed pseudo-element that covers part of the text as "needs review"; one in the flow it ignores. A lifted underline (first try) depends on how each browser places a negative `text-underline-offset`, and sat wrong |
| The translation and labels in the card's colour | Pastel in dark mode; in light mode the translation is muted and the update's label is a pastel pill with dark text | No dark yellow in light mode (Caroline's call, as on the case sections, 0030) |
| Two card layouts: wide cards with a 380 px picture and the texts side by side (the stacked board), and the pinned card | The pinned card everywhere (`.pin-card`): at most 960 px wide, a 320 px picture beside one column of text from a card width of 640 px, the design's sizes | The design itself uses the pinned card when the cards stand one under the other (`.pin.flat`); the wide layout was an older board (Caroline: the first build didn't match) |
| "Meny" in the FID picture | The word is drawn by CSS from `data-label` | The tap lies on the word, and axe counted the word as covered. It's part of a picture hidden from screen readers |

## Pinned (step 2)

| Design | Theme | Why |
| --- | --- | --- |
| The section sticks at the top of the window, `min(100vh, 960px)` high | It fills the window under the header, however tall (Caroline: the whole screen, as "Läs vidare"), and sticks there | The header is sticky too; nothing may slide in under it (CLAUDE.md, 0003) |
| Pinned on every screen wider than a phone | Only wider than 1000 px, with motion on, and only when every card fits in the room; otherwise the cards stand one under the other with no head or dots. `perf-pin.js` tries the pinned layout and keeps it only if the tallest card fits, again on every resize and when motion or the theme changes | A pinned card that doesn't fit would be cut off at 200 % text or a short window ([WCAG 1.4.4](https://www.w3.org/WAI/WCAG22/Understanding/resize-text.html), [1.4.10](https://www.w3.org/WAI/WCAG22/Understanding/reflow.html)); motion off means no scroll-driven movement (0002) |
| Scrolling moves the cards; each rests, then glides | Same (the design's values: 1.2 window heights per card, resting the first and last 22 %). The page scrolls as usual; nothing listens to the wheel | The scrollbar, keys and trackpad all work, and the visitor can always scroll past, as with "Läs vidare" (0011) |
| Dots 12 px | The same dots in 44 × 44 px buttons, named "Visa LCP" and so on, the current one marked with `aria-current`. They scroll the page to their card. The counter and the words "Core Web Vitals" (the heading just above) are hidden from screen readers | Targets of at least 44 px (CLAUDE.md) |
| Dots behind the cards that morph: wave, landscape, grid | Same, in a canvas (`perf-pin.js`, the design's motifs and numbers), in the cards' colours from `tokens.css`. The loop only runs while the section is pinned, on screen and the tab visible | Decoration: `aria-hidden` |
| Cards that aren't current faded to 30 % | Same; the tests skip them (`.perf-vital--away` in `hideElements`) | As the "Läs vidare" slides (0008): a faded card is never fully in view until it's current |
| — | While pinned, the cards' text has the card's colour as a background clipped to its letters, and the heading and abbreviation have padding with a matching negative margin | axe can't see through the canvas behind the see-through cards (0028), and counted letters reaching past their short line boxes as covered |
