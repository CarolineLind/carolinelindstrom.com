# 0018 – "Tillgänglighet": "Ta till exempel undertexter"

- **Date:** 2026-11-29
- **Status:** Decided, built
- **Decided by:** Caroline Lindström; built by Claude Code

## In short

The section after the hero follows the design's board (`Tillganglighet.dc.html`): a line above, the text beside an image (1 : 2 from 720 px, stacked below), the heading's last word highlighted, the second paragraph muted, and the image on a lilac plate that sticks out and is turned 2°. Styles: `carolinelindstrom/assets/css/components/a11y-subtitles.css`.

## Decisions

**Block editor content, styled by group classes,** as "Vägen hit" on "Om mig" (0013). There's no script and nothing the content can break, so the words stay where Caroline writes them. The structure: a group with the class `a11y-subtitles` holding a group (the heading and the paragraphs) and an image block. The inner group gives the grid two items; with the text as loose blocks, the image would have to span a guessed number of rows.

**The caption is a label on the image's edge, not a subtitle bar on the image** (Caroline's choice, like the Askås film on "Om mig"). The design draws a placeholder with a made-up subtitle line and hides it from screen readers. With a real image the caption is content: it stays readable by screen readers, and on the page's own colour its contrast doesn't depend on the photo. Text on a half-transparent bar over a photo is something axe can't measure either (CLAUDE.md, Gotchas).

**Bold words in the heading are the highlighted ones,** as on "Om mig": yellow in dark mode (the design's `--yi`), the text colour on the design's pastel marker stroke in light mode.

**No fetchpriority on content images on this page** (`inc/accessibility-page.php`). WordPress gives the first image in the content `fetchpriority="high"` and no lazy loading, since it guesses that image is the LCP. Here the hero (text and SVG) fills the first screen, so the image only took bandwidth from it. Content images on "Tillgänglighet" now load lazily.

**The plate moves like the Askås film's on "Om mig"** (Caroline's choice). With motion on, it slides out from behind the image as it scrolls in (a scroll-driven animation; browsers without it show the plate at rest), and on hover or focus in the caption it straightens up with a little spring. 10 px on phones, as there.

**The caption is at most 450 px wide** (Caroline's call). `text-wrap: balance` evened out its lines but left the label as wide as before, with empty space to the right; fitting it took a script, which wasn't worth it. A max width keeps a long caption a label rather than a band.

**No fade-in yet.** The design's `reveal` isn't in the theme. Caroline chose to start without it.

## The image's licence

The screenshot is from Wikimedia Commons, [File:YouTube video translation (youtube-video-translation1).jpg](https://commons.wikimedia.org/wiki/File:YouTube_video_translation_(youtube-video-translation1).jpg), made by ESO and licensed [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/). The licence requires a visible credit ("ESO") with a link to the source and the licence. The ESO logo in the picture isn't covered by the licence (Commons' file page). The image is content in WordPress, not in the repo, so it isn't listed in `LICENSE`; the credit belongs in the caption.
