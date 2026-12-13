# 0030 – "Prestanda" case sections: heading and logo beside the text

- **Date:** 2026-12-13
- **Status:** Decided, built
- **Decided by:** Caroline Lindström; built by Claude Code

## In short

"Proteinbolaget" and the "Core Web Vitals" intro on "Prestanda" follow the design's `PrestandaFx.dc.html`: the heading, with the client's logo under it, beside the text. How it's built: `carolinelindstrom/README.md`, "Prestanda" case sections.

## Decisions

| Design | Theme | Why |
| --- | --- | --- |
| Heading and logo in a column that sticks beside the text | The column doesn't stick | The text beside it is two paragraphs, shorter than the heading and logo, so there is nothing to scroll past. On "Tillgänglighet" (0020) the sections are long and the heading sticks |
| A flex row, the side column holding the heading and logo | The heading and the logo float in the first column, one under the other; the text runs beside them (a third and two thirds, as on "Tillgänglighet") | The editor's group has no inner column. In a grid, the logo's row would also be the second paragraph's, so a long lead would push the logo down; floats stack on their own |
| Its own CSS | `perf-case.css`, not shared with `a11y-case.css` | The two share about ten lines of layout; the Tillgänglighet case also has sticky headings, code panels, keys and ticked lists. A shared file would carry options neither page uses |
| A heading "Proteinbolaget" and the logo under it | The logo can be the heading itself: an inline image in the h2 with the alt text "Proteinbolaget" (Caroline's idea). An Image block under a worded heading still works | One name, not two. The h2 stays, so the page keeps its heading structure (WCAG [1.3.1](https://www.w3.org/WAI/WCAG22/Understanding/info-and-relationships.html), [2.4.6](https://www.w3.org/WAI/WCAG22/Understanding/headings-and-labels.html)); the image's alt text is the heading's name, so it must not be empty. A logo is exempt from the contrast requirement ([1.4.3](https://www.w3.org/WAI/WCAG22/Understanding/contrast-minimum.html)) |
| Blocks slide up as they scroll in | Same, with `reveal.css`, only with motion on | As on "Tillgänglighet" (0020) |
| Links with a yellow underline, opening in the same tab | Yellow in dark mode, the text's colour (near black) in light mode. A link the editor set to open a new tab gets a hidden "(öppnas i ny flik)" (`inc/performance-page.php`, the same function as on "Tillgänglighet") | Caroline's call: no dark yellow in light mode. The hidden text tells screen reader users before they lose their place; WCAG doesn't require it ([G201](https://www.w3.org/WAI/WCAG22/Techniques/general/G201) is advisory) |
