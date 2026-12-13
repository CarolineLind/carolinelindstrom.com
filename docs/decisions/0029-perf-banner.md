# 0029 – "Prestanda" keyword band: loading rings that only transform

- **Date:** 2026-12-13
- **Status:** Decided, built
- **Decided by:** Caroline Lindström; built by Claude Code

## In short

Under the "Prestanda" hero, the start page's keyword band glides past with a loading ring after each word instead of a doodle, as in the design's board `PrestandaFx.dc.html`. The band's markup is shared with the start page. How it's built: `carolinelindstrom/README.md`, "Prestanda" keyword band.

## Decisions

| Design | Theme | Why |
| --- | --- | --- |
| A ring drawn with a `conic-gradient` and an `@property` angle animated from 0 to 360° | Two clipped halves, each with a copy of the ring that turns into it, and the whole ring turning while it fills. **Only `transform` and `opacity` animate** | Caroline asked for the most performance-friendly way. An animated gradient angle repaints every ring on every frame on the main thread (24 rings: six words in four copies). So would an SVG arc with `stroke-dashoffset`. Browsers can animate `transform` and `opacity` on the compositor without painting ([web.dev: Why are some animations slow?](https://web.dev/articles/animations-overview), [How to create high-performance CSS animations](https://web.dev/articles/animations-guide)) |
| — | A small cover over the seam between the halves, shown with `opacity` once the first half is full | Two antialiased edges meeting on the same line leave a faint hairline while the ring turns |
| The keywords in the page | **Appearance → Customize → "Prestanda"**, one per line, like the start page's band (0008) | Same split as the hero (0028) |
| Web Vitals, LCP, **FID**, CLS, prestanda, laddningstid | Same. FID stays, though INP replaced it in March 2024 | Caroline's call: the page tells what was measured when the work was done |
| Loops forever | Same, only with motion on; with motion off the band stands still and the rings are full | WCAG 2.2.2, as for the start page's band (0008) |

## Not verified

That no ring is repainted while it turns has not been checked in DevTools (Rendering → Paint flashing); it rests on the rule above. A browser can still choose to run an animation on the main thread ([motion.dev](https://motion.dev/magazine/web-animation-performance-tier-list)).
