# 0015 – "Om mig": "Utanför skärmen"

- **Date:** 2026-11-29
- **Status:** Decided, built
- **Decided by:** Caroline Lindström; built by Claude Code

## In short

"Utanför skärmen" follows the design's `OmMigB.dc.html`: a taped polaroid beside the heading and text, then the hobbies in four columns, each with a hand-drawn doodle that draws itself in as it scrolls into view. From 720 px down it's two by two, centred, without the lines between them, and the polaroid sits above the heading (the design's mobile board, `OmMigBMobile`).

## Decisions

**The words stay in the block editor; the theme owns the doodles.** The group with the class `about-irl` holds an `about-polaroid` group, the h2, a paragraph and a list with one hobby per item. `inc/about-irl.php` adds a doodle before each item whose name it knows (Målar → palette, Syr → spool, Kreativa spel → die, Grafisk design → compass), the same way "Färdigheter" matches stickers by name (0014). A new hobby without a doodle is just text, and the colours follow the order (yellow, lilac, sky, round again), so items can be added or moved freely.

**A list, not headings.** The design makes each hobby an h3. Here they stay list items in the display font: a heading with nothing under it adds a stop to the heading list in VoiceOver without leading anywhere.

**The design's colours in both modes** (Caroline's call). The doodles are decorative (`aria-hidden`) and the name beside them says what they are, so they aren't graphics "required to understand the content" and need no 3:1 contrast ([WCAG 2.2 SC 1.4.11 Non-text Contrast](https://www.w3.org/WAI/WCAG22/Understanding/non-text-contrast.html)). Light mode uses the design's `#E5B800`, `#6A60D6` and `#2F7FC8`.

**Motion.** The strokes draw in, and the palette's paint pops up, tied to the scroll (`animation-timeline: view()`), only with `data-motion="on"` and only where `@supports` says the browser can. The design's fallback, a one-second draw on page load, would be over long before anyone scrolls down, so elsewhere the doodles are simply there. The hover turn is decoration on items that aren't links, so it has no focus equivalent, and it's only for pointers that can hover (`@media (hover: hover)`).

**The intro is ordinary body text,** like "Färdigheter"'s, not the design's 18 px muted grey, so the page's sections read the same.
