# 0016 – "Om mig": zoomed polaroids

- **Date:** 2026-11-29
- **Status:** Decided, built
- **Decided by:** Caroline Lindström; built by Claude Code

## In short

Every polaroid with a photo on "Om mig" (the hero's three and the `about-polaroid` groups in "Vägen hit" and "Utanför skärmen") has a small magnifier in its white frame's lower right corner. It moves the polaroid to the middle of the window, straightened, with the photo at its full size and uncropped, and dims the page a little behind it. Caroline's wish: it should feel as if the photo itself moves, not as if a separate overlay opens. Not in the design; added by Caroline. Reused for the images on "Tillgänglighet" (0026).

## Decisions

**A modal `<dialog>` underneath, a move on top.** It behaves like a modal (Escape closes, focus moves to the close button and stays in the dialog, the page behind is inert, focus goes back to the magnifier), so it is one: the browser's `<dialog>` gives all of that without extra code. What the visitor sees is the polaroid moving: the dialog itself is see-through and fills the window, and the polaroid on the page is hidden (`visibility: hidden`, so nothing shifts) while its copy is zoomed. A click beside the polaroid closes it too.

**The move is a view transition** (`document.startViewTransition`), only with `data-motion="on"`. The browser snapshots the polaroid on the page and the zoomed one and animates between them, tilt included. Same-document view transitions are Baseline 2025 ([web.dev](https://web.dev/blog/same-document-view-transitions-are-now-baseline-newly-available), [caniuse](https://caniuse.com/view-transitions)); without them, or with motion off, the polaroid is simply there. It's a move between two places on screen, so one curve both ways (`--ease-in-out`) and a large move's duration (`--dur-slide`), see 0004.

**The parts move separately, nested in the frame.** As one snapshot, a photo cropped to a square on the page and shown uncropped when zoomed fades from one shape to the other, which Caroline found jumpy. So the frame, photo, caption and button each have their own name, and the photo shows only its uncropped snapshot, cropped to the moving box: the crop widens as it grows. As separate flat layers, the tilt made the photo slide past the frame mid-move, so the parts are nested inside the frame (`view-transition-group: contain`) and clipped, the frame by its outside and the photo by its own box. Nested groups are only in Chrome and Edge 140 ([Chrome for Developers](https://developer.chrome.com/docs/css-ui/view-transitions/nested-view-transition-groups); Firefox and Safari not supported when checked on 2026-11-29). **Trade-off:** elsewhere the polaroid moves as one snapshot, the slightly jumpy version, rather than letting the photo poke out.

**The button: discreet, in the tape's colour.** A 24 px disc (inside a 44 × 44 px target, `--tap-min`) in the polaroid's tape colour, with a dark magnifier drawn in the theme's own line style (no plus, Caroline's choice). The pale disc has little contrast against the white frame, but the dark icon is what identifies the button, and it has well over 3:1 against both ([WCAG 2.2 SC 1.4.11 Non-text Contrast](https://www.w3.org/WAI/WCAG22/Understanding/non-text-contrast.html)). Captions keep the same room on both sides, so they stay centred and wrap before the button, balanced (`text-wrap: balance`).

**The large file loads on click,** never with the page: the largest file in the image's `srcset`. The move waits for it at most 400 ms, then starts with the file already shown and swaps when the large one arrives.

**The button needs JavaScript, so the script adds it.** Without JavaScript there is no button and the polaroids are as before. In the hero, a press on the button doesn't start a drag (`about-hero.js`), and the pile stays spread while a polaroid is zoomed, so nothing moves under it.
