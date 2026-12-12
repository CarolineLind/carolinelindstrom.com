# 0023 – "Tillgänglighet": "Avslutningsvis"

- **Date:** 2026-12-12
- **Status:** Decided, built
- **Decided by:** Caroline Lindström; built by Claude Code

## In short

"Avslutningsvis" follows the design's board (`Tillganglighet.dc.html`, `#resultat`): the text beside a screenshot of FunkaMera on a turned yellow plate, and a "Besök funkamera.se" link with an arrow at the end. Unlike the case sections before it (0020), the heading sits in the text column and doesn't stick, so the section has its own class, `a11y-result`, and borrows the plate from "Ta till exempel undertexter" (0018). How it's built: `carolinelindstrom/README.md`, "Avslutningsvis (Tillgänglighet)".

## Decisions

**Links in the text are underlined in the text colour** (Caroline's call), not in yellow or lilac. Caroline asked for black; in dark mode black wouldn't show on the dark page, so the line follows the text colour (black in light mode, light in dark). The link is told apart from the text by its underline, not by colour, so SC 1.4.1 Use of Color doesn't depend on a contrast between the two ([Understanding 1.4.1](https://www.w3.org/WAI/WCAG22/Understanding/use-of-color.html)).

**On hover and focus a text link turns lilac in light mode** (Caroline's call), yellow in dark, as the page's other links. The lilac is the design's light-mode lilac, #6A60D6, 4.9 : 1 on white (computed), above the 4.5 : 1 of SC 1.4.3 Contrast (Minimum) ([WCAG 2.2](https://www.w3.org/TR/WCAG22/#contrast-minimum)). The design's blue for light mode, #2F7FC8, is 4.2 : 1 and too faint for text.

**"Besök funkamera.se" keeps the design's yellow line** (Caroline's call), although it is faint on white. The line isn't what makes it a link: it stands alone, in bold, with an arrow. The line is `--color-ring-yellow`, a darker yellow in light mode.

**The link opens in a new tab** (Caroline's call), and says so to screen readers with a hidden "(öppnas i ny flik)", as the embeds' links do. W3C lists such a warning as an advisory technique ([G201](https://www.w3.org/WAI/WCAG22/Techniques/general/G201)), not a requirement. The arrow points up and to the right, a common sign of a link that leaves the site. The theme adds the target, the text and the arrow (`inc/accessibility-result.php`, with the helpers shared with 0024 in `inc/accessibility-links.php`), so Caroline only writes the link.

**The plate moves as the one in "Undertexter"** (Caroline's call): it slides out from behind the image as it scrolls in, with motion on, and straightens up on hover. Same keyframes, with this plate's sizes.

**Not verified:** VoiceOver (is "öppnas i ny flik" read after the link?), iPhone Safari, text zoom 200 % and page zoom 400 %, and keyboard use in a real browser (checked in headless Chrome: focus ring visible, the link 44 px high). All are on Caroline's device checklist.
