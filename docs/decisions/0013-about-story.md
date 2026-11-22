# 0013 – "Om mig": "Vägen hit" with the timeline

- **Date:** 2026-11-20
- **Status:** Decided, built
- **Decided by:** Caroline Lindström; built by Claude Code

## In short

"Vägen hit" follows the design's story version (`OmMigB.dc.html`): a tinted band with the timeline ("I korthet") in a narrow column that stays in view beside the story, the opening line in the display font, highlighted words, a taped polaroid in the text, and the Askås film with a quote and a link.

## Decisions

**Block editor content, styled by group classes.** Unlike the hero (0012) there is no script and nothing the content can break, so the words stay in the editor where Caroline writes them. The theme styles the groups she names: `about-story` (around the two columns), `about-timeline`, `about-road-here`, `about-polaroid` and `about-askas`. The cost: the layout depends on those classes and the blocks' order, which the README lists.

**The timeline needs no extra markup.** Each list item is "when", a line break, "what". `::first-line` gives the first line the step's colour and the mono font, so the list stays a plain list in the editor.

**A lilac band in light mode** (Caroline's call). The design's light band is warm beige, which doesn't belong to the site's cool light palette. Dark mode uses the design's `#1A1827` (the existing `--color-bg-tint`), light mode `#F4F2FD`. In light mode the timeline's text is muted, `#4B4D6E`, 7.33:1 on the band (WCAG 2.2 SC 1.4.3, 4.5:1), and the colour lives in the dots, as in the design (changed 2026-11-22; before that the text had dark shades of each colour). In dark mode the design's yellow, lilac and sky text is 11:1 or more.

**Two yellows in light mode, as in the design** (2026-11-22). The film's plate and its label's dot are the pastel `#FFE486` in both modes (before, the plate took the site's darker line yellow in light mode, which looked wrong). The lines (the quote's, the link's underline, the timeline's yellow dots) use the design's `#E5B800` in light mode, a little brighter than the site's `#D9A900` (`--color-ring-yellow`, header and logo). All of these are decoration, not the only sign of anything, so they need no contrast ratio (the link is bold and has an arrow).

**The timeline ends in a dashed tail** (the design, 2026-11-22): the line runs from dot to dot, one piece per step, and goes on past the last step as a dashed line, the road onward.

**The band follows straight on from the hero** (2026-11-22). As the first block on the page it has no section padding or margin of its own above it, so the space between the two is the hero's own, as in the design (150 px on desktop, 96 on phones). Before, the page's section padding and the band's margin added 160 px (136 on phones).

**The marker stroke is full pastel in light mode** (the design, 2026-11-22), a little higher (.42 em, .38 in dark mode), and soft (30 %) in dark mode. The text on it is 11:1 or more. A word that wraps gets the stroke on both lines (`box-decoration-break: clone`; Safari only knows the `-webkit-` name, [WebKit bug 318129](https://bugs.webkit.org/show_bug.cgi?id=318129)).

**Bold words get the marker stroke, and the editor's highlight colours are overridden.** Bold is what's at hand while writing (Highlight hides in a menu), so `<strong>` and `<mark>` both get the stroke (Caroline used bold, 2026-11-22). The editor's Highlight writes a colour into each `<mark>`'s style attribute; the stroke replaces it (with `!important`, the only way past an inline style). One colour per paragraph that has any, yellow, lilac, sky (`:nth-child(… of p:has(mark, strong))`).

**The film may be an iframe in a Custom HTML block.** The site holds back third-party iframes until the visitor allows them (`inc/embeds.php`, `.embed-consent`), so the film's frame, plate and size apply to that wrapper too. A Custom HTML block has no caption, so the paragraph straight after it becomes the label. The card shown before consent keeps its own surface (`--color-surface`), not the film's dark background, so its text keeps its contrast in light mode.

**Smaller than the design in two places:**
- The film's yellow plate sticks out 12 px and turns 2°, not 16 px and 3°: at 800 to 1100 px the design's corner reached past the page's side margin and the page scrolled sideways.
- The polaroid doesn't lean out of the text column (the design pulls it 80 px right), for the same reason.

**No italic quote.** The design sets the Askås quote in italic; the site's fonts have no italic (0001), and a faked one reads poorly. It's muted, with a yellow line, instead.

**The film's plate slides out as the film scrolls in** (Caroline's call, 2026-11-22, like the portrait's plate on the start page, 0010). With motion on, it starts straight and hidden right behind the film and reaches its resting place when the film is halfway up the screen (`animation-range: entry 25% cover 50%`). Unlike the start page it stops there: carried on past its place as the film left, it covered the quote's first line. CSS scroll-driven animation only, behind `@supports`; browsers without it (and motion off) show the plate at rest. It moves only while the visitor scrolls, so nothing moves on its own (WCAG 2.2.2).

**The plate also straightens on hover** (Caroline's call, 2026-11-22, as in the design, which goes from 3° to 1°): from 2° to 0.5°, with a little spring (`--ease-spring`, `--dur-slide`), the same curve both ways since it's a state change (0004). It also happens while focus is in the film (the consent card's link or the player), so it works by keyboard. It turns the plate's `transform`, while the scroll moves its `translate` and `rotate`, so the two add up instead of fighting. Only with motion on.

**"Till Askås.se" grows on hover and focus** (Caroline's call, 2026-11-22, as in the design): the gap before the arrow grows from 8 to 16 px (the design says 14, which isn't on the spacing scale), so the arrow moves sideways and the underline grows with the link. Before, the arrow stepped diagonally on its own. The gap is a layout property, not a transform, since the underline must grow too; for one small inline box that's cheap. `--dur-base` with `--ease-in-out`, the same both ways.

**No scroll reveal.** The design slides each paragraph up as it scrolls in. Left out for now: it's motion on every paragraph of a long text, and the page reads fine without it. Easy to add later behind `@supports (animation-timeline: view())` and `data-motion="on"`.

**The polaroid's tape and the film's plate lie in the flow, not `position: absolute`.** axe treats an absolutely placed pseudo-element with a background, bigger than a quarter of the text's own box, as an unknown background behind it, and reported the small caption, and the consent card's text, as "needs review". It skips pseudo-elements that aren't absolutely placed, so the tape is a block pulled over the edge with negative margins, and the plate shares a grid cell with the film, stretched past it with negative margins. The plate turns around its left edge, so its top corner never peeks out above the film.
