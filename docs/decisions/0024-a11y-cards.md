# 0024 – "Tillgänglighet": "Föreläsningar & webbinarier" and "Mina favoriter"

- **Date:** 2026-12-12
- **Status:** Decided, built
- **Decided by:** Caroline Lindström; built by Claude Code

## In short

The two last sections of the page follow the design's board (`Tillganglighet.dc.html`, `#pratat` and `#favoriter`, with the light-mode update of 2026-12-12) as cards of block editor content. The talks are three cards on a tinted band, each with an image or video, the organiser, a heading, text and a link with an arrow. The favourites are cards two by two, each with a screenshot or a Spotify player across its top, a tag, a title, the source and a link with an arrow. The link with an arrow is now shared with "Avslutningsvis" (0023). How it's built: `carolinelindstrom/README.md`, "Föreläsningar & webbinarier and Mina favoriter (Tillgänglighet)".

## Decisions

**The organiser and the tag come after the heading in the markup and are shown above it** (Caroline's call). In the design they come first, and someone moving between headings with a screen reader would skip them. Only the visual order changes (flex `order`), and neither is focusable, so the focus order is untouched.

**An image link that repeats the card's own link is hidden from the keyboard and screen readers** (Caroline's call: the images stay clickable). The theme adds `tabindex="-1"` and `aria-hidden="true"` when another link in the section goes to the same address, ignoring `www.`, a trailing slash and tracking parameters (`si`, `utm_*`). Stanford recommends the pattern for a redundant image link ([Functional images](https://uit.stanford.edu/accessibility/learn-about/images/image-functional)), as does [Sara Soueidan](https://sarasoueidan.com/blog/keyboard-friendlier-article-listings/); Patrick Lauke calls it "dirty, but viable" when the image adds nothing to the text ([WAI-IG, 2022](https://lists.w3.org/Archives/Public/w3c-wai-ig/2022JanMar/0044.html)). The image keeps its alt text.

**Every link in the two sections that opens a new tab says so** with a hidden "(öppnas i ny flik)" (Caroline's call), added by the theme. W3C lists such a warning as advisory ([G201](https://www.w3.org/WAI/WCAG22/Techniques/general/G201)).

**The buttons become the link with an arrow,** as in the design. The arrow is kept together with the last word, so it follows the text when the link wraps on a phone.

**Light mode follows the design's update:** the organiser and the tag are filled with the card's pastel, with dark letters (11.8 : 1 or more, computed), and the arrow links' lines are clear colours: a bright yellow, the lilac and the blue. The cards' colours go by order (yellow, lilac, sky), so the two podcasts differ, unlike the design.

**Links in the talks' text are underlined in the text colour in light mode** (Caroline's call, as in "Avslutningsvis"), and turn lilac on hover and focus. The design's bright yellow line is 1.4 : 1 on the band (computed). The underline is what tells the link from the text, as SC 1.4.1 requires ([F73](https://www.w3.org/WAI/WCAG21/Techniques/failures/F73)); whether the line itself must reach 3 : 1 couldn't be confirmed from W3C's documents, so the darker line is the safe choice. Dark mode keeps the card's pastel.

**No line above "Mina favoriter"** (Caroline's call). The design has one, but the section follows the talks' band, whose edge already sets it apart.

**The favourites' media fills the top of the card** (Caroline's call), instead of the design's pastel panel. Two things were needed for the Spotify players:
- Chrome doesn't clip an iframe to its parent's squircle corners, so the player rounds its own top corners, overriding the embed code's inline `border-radius` with `!important`.
- Spotify paints its own 12 px rounded corners inside the player, which showed as notches at the bottom. Spotify draws the player as high as it is set, not as high as the iframe, so a taller iframe doesn't help. The frame shows the player's top 340 of 352 px instead; the last 12 px are empty space below the controls (checked at 375 and 1440 px). If Spotify changes its layout, those 12 px could cut something.

**The Spotify players stay 352 px high,** Spotify's full player, closest to the design's media; 152 px is Spotify's compact size for single episodes ([Creating an Embed](https://developer.spotify.com/partner/documentation/embeds/tutorials/creating-an-embed)). It's the `height` in the embed code, so Caroline can change it in WordPress.

**Tested:** in headless Chrome (both modes at 375 and 1440 px, with and without consent, hover and focus, and the tab order), and by Caroline on 2026-12-12 with her device checklist: iPhone Safari, VoiceOver on macOS and iOS (the hidden image links are skipped, "öppnas i ny flik" is read), text zoom 200 % and page zoom 400 %, the block editor and the copy.
