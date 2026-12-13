# 0027 – "Testa själv": the old and the new template

Date: 2026-12-13
Status: Accepted. Replaces the sliders' part of [0022](0022-a11y-zoom.md) and the full screen button's tooltip in [0026](0026-a11y-zoom-modes.md).

## Context

The zoom test on "Tillgänglighet" showed one example page that coped with every slider, so there was nothing to see. The design's new board "Testa själv – förslag" (`ZoomLabV2`, with `Mobile` and `Dark` variants) lets the visitor break an old template and then watch a new one cope with the same settings. It adds test modes, a status line, all four text spacings of WCAG 1.4.12, and a wider window in full screen.

## Decisions

**Two templates for the same product page.** The old one uses breakpoints in px and nothing wraps: the menu, the product name's long word, the buy button. The new one uses breakpoints in em, in container queries on the page. `em` in a container query counts the container's own font size, so larger text gets the narrow layout as well as a narrow window. It starts on the old template, so the first thing a visitor does breaks something.

**The status line measures; it doesn't guess.** After every change the script checks what reaches past the window's edge (the menu, the buy button) and whether the product name is wider than its box. It marks the parts with a dashed outline and writes the result in words. That way the point reaches someone who can't see the picture. The status is a `role="status"` live region ([Understanding 4.1.3](https://www.w3.org/WAI/WCAG22/Understanding/status-messages.html)). The outlines change at once, but the words wait until the visitor has paused for 0.5 s and only change when the result does, so dragging a slider doesn't make a screen reader speak at every step.

**Test modes are toggles.** "Mobil 320 px", "200 % text" and "Textavstånd" set the sliders to WCAG's own figures ([1.4.10 Reflow](https://www.w3.org/WAI/WCAG22/Understanding/reflow.html): 320 CSS px; [1.4.4 Resize Text](https://www.w3.org/WAI/WCAG22/Understanding/resize-text.html): 200 %; [1.4.12 Text Spacing](https://www.w3.org/WAI/WCAG22/Understanding/text-spacing.html): line height 1.5, paragraphs 2 em, letters 0.12 em, words 0.16 em). They use `aria-pressed`, which is true while the sliders hold their values, so moving a slider away releases the button. "Mobil 320 px" is hidden below 720 px, where the screen is already that narrow.

**Sliders 30 px high, test mode buttons 40 px** (Caroline's call). Both are well above WCAG 2.2's 24 × 24 px minimum ([Understanding 2.5.8](https://www.w3.org/WAI/WCAG22/Understanding/target-size-minimum.html)), though under the site's usual 44 px.

**The window's width changes at once, without a transition.** Caroline tried an animated width and didn't like it, so it was removed again.

**Full screen: a pill with a word instead of an icon and a tooltip.** "Helskärm" / "Stäng" is visible, and the accessible name starts with it ("Stäng helskärm"), as [2.5.3 Label in Name](https://www.w3.org/WAI/WCAG22/Understanding/label-in-name.html) asks. That removes the tooltip and its 1.4.13 handling. The dialog now fills the whole window, as in the design, and the heading row sticks at its top. Its content is at most as wide as the site's container (`--container-max`, Caroline's call: wider gains nothing); the background and the heading row's line still reach the edges. The window can be as wide as the room there (about 860 px), and goes back to at most 560 px when the dialog closes. The button is hidden below 720 px, where full screen gains nothing. In the move between the two (a view transition, motion on), every part with text moves on its own and keeps its size: the panel changes shape too much to be scaled as one picture, which made the text swell and show twice. Only the button cross-fades, since only it changes; the window is clipped by its moving box, like a window being resized.

## Where the theme differs from the design

- **No `zoom: .55` on phones.** The design shrinks the example on mobile. The theme keeps 0022's start: the widest width there is room for, shrinking only when made wider.
- **The window still sticks below the header** while the sliders scroll past (0022). It's the same idea as the design's phone board.
- **Values are `aria-hidden` text with `aria-valuetext`** on the slider, not `<output>` (0022). The width's value is read as "400 pixlar, ungefär 320 % zoom".
- **Without JavaScript** the new template shows alone, without controls, since none of them would work.
- **The status strings come from PHP** (`clind_zoom_texts()`, JSON in `data-zoom-text`), so they stay translatable.

## Limitations

- What counts as "outside the screen" is limited to three parts. A clipped description, for example, would not be reported.
- Not yet tested in Safari or Firefox, on a real phone, or with VoiceOver.
