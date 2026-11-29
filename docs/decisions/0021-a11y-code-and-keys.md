# 0021 – "Tillgänglighet": "HTML-semantik" and "Navigera med tangenterna"

- **Date:** 2026-11-29
- **Status:** Decided, built
- **Decided by:** Caroline Lindström; built by Claude Code

## In short

Two case sections (`a11y-case`, decision 0020) get their own parts from the design's board (`Tillganglighet.dc.html`, `#semantik` and `#tangenter`). "HTML-semantik" shows code before and after, each with what a screen reader says. "Navigera med tangenterna" draws the keys as keys and puts ticks on the list of problems. The words stay block editor content; the theme adds the colours, icons and structure when the page is rendered (`inc/accessibility-case.php`). How it's built: `carolinelindstrom/README.md`, "Case sections (Tillgänglighet)".

## Decisions

**Syntax colours are added automatically** (Caroline's call). A small tokenizer in PHP reads the escaped HTML in each code block in a case section and wraps tags, attribute names and values in spans. Caroline writes plain code. New code is marked by hand with the editor's highlight format (`<mark>`). The theme drops the editor's inline style from it and gives it the design's yellow tint. Only HTML is understood. That's enough for this page, and the colouring is limited to case sections so code elsewhere isn't misread.

**The code panel is dark in both modes,** as in the design. The syntax colours (lilac, sky, yellow on #0E0D16) then keep well above 4.5 : 1 whatever the mode.

**The code wraps instead of scrolling sideways.** The design scrolls (`overflow-x: auto`) on desktop and wraps on phones. A scrolling region must be reachable by keyboard ([axe, scrollable-region-focusable](https://dequeuniversity.com/rules/axe/4.13/scrollable-region-focusable)). Content must also reflow at 320 CSS px, except parts that "require two-dimensional layout" ([Understanding 1.4.10 Reflow](https://www.w3.org/WAI/WCAG22/Understanding/reflow)). Short HTML doesn't need that, so it wraps everywhere.

**A code example is a group in the editor** with the class `a11y-code`: head paragraph, code block, screen reader paragraph. The theme can't reliably guess which paragraphs belong to which code block, so the grouping is explicit. The first example is lilac, later ones yellow (`.a11y-code ~ .a11y-code`), as the design's "Före" and "Efter".

**The keys are buttons that say "Klick!"** (Caroline's call). In the design they press down on hover, but a `<kbd>` can't be focused, so the effect would be mouse-only. This conflicts with the rule that every hover works on `:focus-visible` too. Now each key is a real `<button>` that presses down on hover, focus and click, and shows "Klick!" in a bubble for 0.9 s. Screen readers hear "Klick!" from a polite live region. The trade-off: the list adds six tab stops that do nothing useful. On a page about keyboard navigation, trying Tab on the Tab key is part of the point. **Without JavaScript the keys stay plain `<kbd>`,** never a button that doesn't work (`assets/js/a11y-keys.js` makes the buttons).

**The bubble's motion follows 0004:** in with `--ease-out` over `--dur-base`, out with `--ease-in` over the shorter `--dur-fast`. With motion off it shows and hides at once.

**The keys are a solid colour, not the design's gradient.** axe can't measure text on a CSS gradient and reports it as an error (CLAUDE.md, Gotchas). The depth comes from inset shadows instead, which look the same.

**Each key shows a symbol and its name below it** (the design's update, 2026-11-29). Tab, Shift and Enter get ⇥, ⇧ and ↵, Esc gets "esc", and the space bar is a wide empty cap. The symbols are SVGs, since the trimmed fonts (0001) don't have those glyphs and a fallback font varies between systems. The theme picks the look from the key's name in the content (`clind_case_key_looks()`), so Caroline only writes `<kbd>Tab</kbd>`. A cap with only "␣" is the space bar. The cap carries the key's name for screen readers. The name written below it is hidden from them, so it isn't read twice. The button's name is then the same word as its visible label, as WCAG 2.5.3 Label in Name asks ([Understanding 2.5.3](https://www.w3.org/WAI/WCAG22/Understanding/label-in-name)).

**Muted text follows the design more closely.** In 0020 every paragraph after a paragraph was muted. Now every paragraph after the lead is muted, except one that leads into a list ("I Askås butiker …"), as on the board. "Askås standardmall" looks the same as before.

**Contrast** (computed): on the panel, tags are 12.5 : 1, attributes 13.5 : 1, values 15.3 : 1 and the file name 8.6 : 1. Bubbles and pills have #15131F on #CDCCF9 (11.9 : 1) or #FFE486 (14.6 : 1), and so does "Klick!". Key text is #F4F2FB on #262338 (13.7 : 1). The ticks are decoration.

**Not verified:** VoiceOver (does "Klick!" get read out, and how does the list sound with buttons in it), Safari and Firefox, a real phone, and text zoom. They are on Caroline's device checklist. The code examples were tested with a DOM built the way the theme renders them (screenshots and axe in both modes, 0 issues). They weren't tested with the real content, since the `a11y-code` groups don't exist in WordPress yet.
