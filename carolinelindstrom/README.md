# carolinelindstrom – WordPress theme

Classic WordPress theme for [carolinelindstrom.com](https://carolinelindstrom.com/), the personal site of Caroline Lindström, frontend developer.

The site is two things at once:

- **A portfolio**: pages about me and my work.
- **A playground**: a place to try out ideas in HTML, CSS and JavaScript without limits.

The site is information only. Visitors read and follow links; there are no comments, forms, search or user accounts. The content is in Swedish.

## Pages

| Page | Slug |
| --- | --- |
| Välkommen (start page) | `valkommen` |
| Om mig | `om-mig` |
| Tillgänglighet | `tillganglighet` |
| Prestanda | `prestanda` |
| Frontend lead | `frontend-lead` |
| Integritetspolicy | `integritetspolicy` |

## Quality goals

Every change is measured against these. Accessibility is a hard requirement; the rest are targets we aim high for and adjust only if they turn out to be impossible.

| Area | Goal |
| --- | --- |
| Accessibility | **WCAG 2.2 level AA** (acceptance criterion). Keyboard, screen reader, zoom to 400 %, reduced motion. |
| Performance | Core Web Vitals "good" on mobile: LCP < 2.5 s, CLS < 0.1, INP < 200 ms. Lighthouse 95+ in all four categories. Under 30 KB JavaScript (transferred, compressed) and under 100 KB fonts per page. |
| SEO | Built into the theme, no plugin: titles, meta description, canonical, Open Graph, `Person` structured data, sitemap. |
| Security | All output escaped, nothing unused enabled (comments, XML-RPC, search), self-hosted assets, security headers on the server. |
| Privacy | No third-party requests before consent. Fonts are self-hosted. |
| Responsiveness | Works from 320 px wide and up. Breakpoints at 600, 720 and 1000 px. |
| Browsers | Current Chrome, Firefox, Safari and Edge, and iOS Safari from the last two years. Newer CSS features are progressive enhancements with working fallbacks. |

## Requirements

- WordPress 6.4 or later
- PHP 8.2 or later (local and live run PHP 8.2.35)
- No build step: plain PHP, CSS and vanilla JavaScript

## Local development

The site runs locally in [Local](https://localwp.com/) at `http://carolinelindstromcom.local/`. The theme folder in this repository is symlinked into the Local site, so edits show up straight away:

```bash
ln -s /Users/caroline.lindstrom/GIT-privat/carolinelindstrom.com/carolinelindstrom "/Users/caroline.lindstrom/Local Sites/carolinelindstromcom/app/public/wp-content/themes/carolinelindstrom"
```

Then activate **Caroline Lindström** under Appearance → Themes and assign a menu to **Huvudmeny** under Appearance → Menus.

The theme only exists on the `new-theme` branch until it's merged. On `main` the folder disappears and WordPress falls back to a default theme.

## File structure

```
carolinelindstrom/
├── style.css                 Theme header only
├── functions.php             Loads the files in inc/
├── inc/
│   ├── setup.php             Theme supports, menus, editor styles
│   ├── enqueue.php           CSS/JS loading, fonts, light/dark script in <head>
│   ├── icons.php             Favicon, home screen icon and theme-color
│   ├── contact.php           Footer contact: Customizer fields, Spotify player, brand icons, social profiles
│   ├── start-page.php        Start page: Customizer fields, hero content, banner words, Läs vidare cards
│   ├── about-page.php        Om mig: Customizer fields for the hero
│   ├── about-skills.php      Om mig: the stickers and the laptop in "Färdigheter"
│   ├── photo-zoom.php        Om mig: the zoom button and dialog for the polaroids
│   ├── accessibility-page.php Tillgänglighet: Customizer fields for the hero, the orbit's people
│   ├── accessibility-wcag.php Tillgänglighet: the rings and level dots in "WCAG"
│   ├── accessibility-links.php Tillgänglighet: the link with an arrow, "(öppnas i ny flik)", hidden repeated image links
│   ├── accessibility-result.php Tillgänglighet: the link with an arrow in "Avslutningsvis"
│   ├── accessibility-cards.php Tillgänglighet: the cards in "Föreläsningar & webbinarier" and "Mina favoriter"
│   ├── performance-page.php  Prestanda: Customizer fields for the hero, lazy content images
│   ├── performance-vitals.php Prestanda: the Core Web Vitals cards' pictures
│   ├── page-meta.php         Word count and reading time for the row above a page
│   ├── doodles.php           Hand-drawn SVG doodles for the banner, the cards and the hero
│   ├── code-editor.php       The code editor's lines and file tree
│   ├── structured-data.php   Schema.org JSON-LD: WebSite, Person, ProfilePage, Article
│   └── template-tags.php     Small template helpers (logo, menu classes)
├── header.php · footer.php
├── front-page.php · page.php · page-om-mig.php · page-tillganglighet.php · page-prestanda.php · single.php · index.php · 404.php
├── template-parts/
│   ├── header/               Menu, menu button and toggles
│   ├── footer/               Contact block and footer links
│   ├── front/                Start page sections (hero, Läs vidare, code editor)
│   ├── about/                The Om mig hero, its stickers, and the Färdigheter laptop
│   ├── accessibility/        The Tillgänglighet hero
│   ├── performance/          The Prestanda hero
│   ├── sky.php               Dots and twinkling stars behind a section
│   └── content/              Page content, reading time and the keyword band (start page, Prestanda)
└── assets/
    ├── css/
    │   ├── base/             tokens, reset, typography, utilities
    │   ├── layout/           header, footer, content
    │   └── components/       One file per component
    ├── js/                   preferences.js (dialog), header.js (toggles, mobile menu), footer.js (reveal, animations on scroll), start-hero.js, read-more.js and code-editor.js (start page only), about-hero.js, about-skills.js and photo-zoom.js (Om mig only), a11y-hero.js (Tillgänglighet only), perf-hero.js and perf-pin.js (Prestanda only); vendor/three.min.js (trimmed three.js, MIT)
    ├── images/skills/        The Färdigheter stickers (WebP)
    ├── fonts/                Self-hosted woff2 files and their licenses
    └── icons/                favicon.svg (light/dark) and its PNG versions; social/ brand icons (MIT); people/ the Tillgänglighet orbit's people (Material Symbols, Apache 2.0)
```

Outside the theme folder, at the repo root:

```
docs/decisions/               Why things are the way they are, one file per decision
tools/fonts/                  Source fonts and the scripts that trim them
tools/a11y-summary.mjs        Sorts pa11y results into theme and content errors
tools/icons/                  Renders the favicon PNGs from favicon.svg
tools/three/                  Trims three.js to the parts the Om mig laptop uses
.claude/skills/component/     The routine for building a component (/component in Claude Code)
```

## CSS

- **All design values are CSS variables** in `assets/css/base/tokens.css`: colors, fonts, sizes, spacing, corners and motion. Use the variables; don't hard-code values in other files.
- **Dark mode is the default.** Light mode overrides the variables under `[data-theme="light"]`. A small script in `<head>` sets `data-theme` before the page draws: the visitor's saved choice first, otherwise their system setting.
- **The block editor** uses the same fonts, sizes and spacing as the site, always in light mode. It loads `fonts.css`, `tokens.css` and `typography.css` (see `inc/setup.php`).
- **Motion only runs when allowed:** `data-motion="on"` on `<html>`, set from the visitor's choice in the preferences dialog. Before a choice, and without JavaScript, nothing moves.

## Preferences dialog

On the first visit a dialog asks for appearance (light, dark or follow the device), motion (on, off or follow the device) and content from other sites (show or don't show). Content from other sites, like the Spotify player, is held back on the server until allowed. The "Inställningar" button in the footer reopens the dialog. Why and how: [docs/decisions/0002-preferences-dialog.md](../docs/decisions/0002-preferences-dialog.md).
- **Files load in a fixed order** from the list in `inc/enqueue.php`: tokens → base → layout → components. A new component gets its own file in `assets/css/components/` and a line in that list.

## Footer

"Här hittar du mig" (email, social links and the latest favourite on Spotify) sits on top of a bottom bar with the logo, ©, Integritetspolicy, Inställningar and Till toppen. As you reach the end of a page, the contact block slides up and uncovers the bar, which stands still underneath. On touch screens the hover effects play on their own as the footer scrolls into view.

- **Change the email or the Spotify favourite** under **Appearance → Customize → "Kontakt i sidfoten"**. Paste the Spotify link from Share → Copy link (an album, playlist or track). An empty field hides that part.
- **The Integritetspolicy link** comes from Settings → Privacy, or the page with the slug `integritetspolicy`.
- **The social links** are in `template-parts/footer/contact.php`, with their icons in `assets/icons/social/`.

Why it's built this way, and where it differs from the design: [docs/decisions/0006-footer.md](../docs/decisions/0006-footer.md).

## Start page hero

A sheet of lined paper with the page's h1, a short text and a link, next to the portrait with a lilac block and a yellow dot behind it, over twinkling stars and twelve hand-drawn doodles. With motion on and a mouse, the paper tilts toward the pointer; with the link focused by keyboard it leans a little. As the page scrolls, the doodles rise and turn at different speeds and the portrait, its plate and its dot drift apart.

- **Change the heading, text or link** under **Appearance → Customize → "Startsidan"**. The link goes to "Om mig" until another page is chosen.
- **Change the portrait** by setting the start page's **featured image** in the editor. It's cropped to 4:5.
- **How the tilt works:** `assets/js/start-hero.js` only writes where the pointer is, as `--nx` and `--ny` (−1 to 1) on `.start-hero`. `start-hero.css` turns them into the tilt, the shadow (its own layer, moved with `transform`) and the glare. Without the script, or with motion off, the paper lies flat.

- **How the scroll works:** `start-hero-scroll.css` animates three numbers on `.start-hero` with scroll-driven animations: `--p` (0 to 1 over the first screen of scrolling), `--pp` (the portrait passing through the window) and `--pb` (the hero's bottom edge leaving). The doodles (`hero-shapes.css`) and the portrait multiply their moves by these and by `--hero-shapes-amount`. Browsers without scroll-driven animations get the same numbers from `start-hero.js`. With motion off nothing reads them.
- **The doodles:** one row each in `template-parts/front/hero-shapes.php`: start point and size in % of the hero (with `-m` and `-t` versions for phones and tablets), how far it rises, drifts and turns. The SVG paths are in `inc/doodles.php`.

Why it's built in the theme and not in the editor, and where it differs from the design: [docs/decisions/0007-start-hero.md](../docs/decisions/0007-start-hero.md). The scrolling doodles: [0010](../docs/decisions/0010-hero-shapes.md).

## "Om mig" hero

The h1 and a short text beside a pile of three taped polaroids, with a sparkle, a flower and a smiling face rocking around them. The pile spreads on hover and when its button has focus; each polaroid can be dragged with a mouse or a finger; "Blanda bilderna" scatters them.

- **Change the heading, text, pictures or captions** under **Appearance → Customize → "Om mig"**. A picture's alt text is written in the media library; without one it counts as decoration. Without a picture the polaroid shows an empty photo area.
- **How it's built:** `page-om-mig.php` (WordPress picks it by the slug `om-mig`) prints the hero from `template-parts/about/hero.php`, then the page's editor content. `about-hero.css` places everything in the design's px times `--u`, so the pile scales with its width. `about-hero.js` only drags and shuffles: where a polaroid or sticker has moved to is `--dx`/`--dy` (the CSS `translate`), kept inside the hero.
- **The stickers:** `template-parts/about/stickers.php` (the SVGs, coloured with `.sticker-*` classes from tokens) and `about-stickers.css`. Each sticker's centre is either `--x`/`--y` across the design's 1280 px hero, or `--xs`/`--ys` on the pile (`--on-pile`, and all of them below 1080 px), so it stays on the same spot of the pile as that scales. To move one, change its numbers there.

Why it's built this way, and where it differs from the design: [docs/decisions/0012-about-hero.md](../docs/decisions/0012-about-hero.md).

## "Om mig": "Vägen hit"

The story under the hero: a tinted band with the timeline beside the text. It's all block editor content; the theme styles it by the classes the groups get (Block → Advanced → Additional CSS class), in `components/about-story.css`:

- **`about-story`**: a group around the two below. It gives the band and puts them side by side from 1000 px.
- **`about-timeline`**: a paragraph ("// i korthet") and a list. Each item is when, a line break (Shift+Enter), then what: "8 år" ↵ "Advokat?". The dots and colours go yellow, lilac, sky and round again.
- **`about-road-here`**: the h2, then the opening line (the first paragraph, larger), then the story. Make a word **bold** (Ctrl/Cmd+B), or use Highlight (the toolbar's ⌄ menu, any colour), for the marker stroke. An `about-polaroid` group (an image and its caption) floats right beside the paragraphs after it, so place it where the text should wrap around it. Last, an `about-askas` group: the film, a quote block, and a paragraph with the link. The film can be a video block or an embed block (its caption becomes the label), or an iframe in a Custom HTML block followed by a paragraph, which becomes the label.

Why it's built this way: [docs/decisions/0013-about-story.md](../docs/decisions/0013-about-story.md).

## "Om mig": "Färdigheter"

A laptop in 3D with a sticker for each language, framework and tool, beside the levels. The words are block editor content, in a group with the class **`about-skills`**:

- an h2 and an intro paragraph,
- then one group per level, best first: an h3 (the level's name), a paragraph (what it means) and a list of names. The first level gets three stars, the next two, the last one.

Choosing a level (its name is a button) turns the laptop to its lid and greys out the other stickers; "Visa alla" under the levels, or the chosen level again, shows all. Below 1000 px the levels are an accordion: only the names show, and the chosen level opens.

**Which level a sticker belongs to comes from the lists:** a sticker named "React" belongs to the level whose list has "react" (case doesn't matter). Move a name to another list to move the sticker.

**The stickers themselves** (image, place on the lid, size, tilt) are in `inc/about-skills.php`, `clind_skills_stickers()`; the images are WebP files in `assets/images/skills/`. To add one: add the image and a line there, then the name to a list in the editor.

**How it's built:** `inc/about-skills.php` adds the stars to each h3 and the laptop (`template-parts/about/skills-laptop.php`) before the first level. `assets/js/about-skills.js` makes the levels buttons and loads three.js (`assets/js/vendor/three.min.js`) when the section comes near the screen. CSS: `about-skills.css` (layout and levels) and `about-skills-laptop.css` (stage, tooltip, joystick). three.js is trimmed to the parts used by `tools/three/` (`npm run build:three`).

Why it's built this way: [docs/decisions/0014-about-skills.md](../docs/decisions/0014-about-skills.md).

## "Om mig" and "Tillgänglighet": zoomed photos

Every polaroid with a photo on "Om mig" (the hero's three and any `about-polaroid` group) gets a magnifier in its frame's lower right corner. So do the images in "Undertexter", the case sections (the braille photo) and "Avslutningsvis" on "Tillgänglighet", in a colour of their own. The magnifier moves the photo to the middle of the window at its full size, uncropped; Escape, the close button or a click beside it moves it back.

- **Nothing to do in the editor:** a polaroid or image in those sections gets the button as soon as it has an image. Images that are links get none. The caption is the figcaption, or the paragraph under the image in an `about-polaroid` group.
- **How it's built:** `inc/photo-zoom.php` prints the button (a `<template>`) and a modal `<dialog>`; `clind_photo_zoom_setup()` says which photos zoom on which page (`data-zoom-targets`) and how they look zoomed (`polaroid` or `plain`). `assets/js/photo-zoom.js` adds the button to each photo, fills the dialog with a copy (the largest file from the `srcset`, the caption, the tape and button colour) and runs the move as a view transition with motion on. `components/photo-zoom.css` styles the buttons, both variants and the transition; sizes and colours are `--zoom-*` tokens. To zoom photos on another page, add it to `clind_photo_zoom_setup()` and enqueue the script there (`inc/enqueue.php`).

Why it's built this way: [docs/decisions/0016-photo-zoom.md](../docs/decisions/0016-photo-zoom.md), [0026-a11y-zoom-modes.md](../docs/decisions/0026-a11y-zoom-modes.md), [0027-a11y-zoom-templates.md](../docs/decisions/0027-a11y-zoom-templates.md).

## "Tillgänglighet" hero

The h1 and two paragraphs beside a quote in a lilac circle, with eight people orbiting it, rings, twinkling sparks and doodles. The stage tilts in layers toward the mouse, or toward a finger that drags sideways on it on touch screens (where it also tilts from facing up to facing down as the page scrolls), and the highlighted words in the quote get a yellow marker stroke: drawn on hover with a mouse, and as they scroll up into view on touch screens (whole about a third of the way up).

- **Change the heading, the two paragraphs, the quote, its highlighted words or who said it** under **Appearance → Customize → "Tillgänglighet"**. The highlighted words must be written exactly as in the quote; if they aren't found, there's no stroke.
- **How it's built:** `page-tillganglighet.php` (WordPress picks it by the slug `tillganglighet`) prints the hero from `template-parts/accessibility/hero.php`, then the page's editor content. The CSS is four files: `a11y-hero.css` (layout, text, entrance), `a11y-orbit.css` (the stage in the design's px times `--u`, one px on a 480 px stage; its depth, tilt and rings), `a11y-orbit-people.css` (sparks, people, doodles) and `a11y-quote.css` (the circle and the marker stroke, an inset `box-shadow` whose cover, `--mark-cover`, shrinks on hover or with `animation-timeline: view()` on touch). `a11y-hero.js` only reports where the mouse or the grabbing finger is (`--nx`, `--ny`); on touch screens a round, empty `.a11y-hero__grab` layer with `touch-action: pan-y` takes the finger. The people are Material Symbols SVGs in `assets/icons/people/`, inlined by `clind_a11y_person()`.

Why it's built this way: [docs/decisions/0017-a11y-hero.md](../docs/decisions/0017-a11y-hero.md).

## "Prestanda" hero

The h1 and two paragraphs straight on a field of stars: stars in yellow, lilac and sky drift out of a point to the right and three comets circle it. With a mouse over the hero they speed up a little, and a scroll sends them into warp speed, which slows back down. With motion off a still frame is drawn. The band (reading time and hero) is dark in light mode too, and fills 90 % of the screen under the header from tablet width, up to the start page's maximum.

- **Change the heading or the two paragraphs** under **Appearance → Customize → "Prestanda"**.
- **How it's built:** `page-prestanda.php` (picked by the slug `prestanda`) wraps the reading time and the hero (`template-parts/performance/hero.php`) in `.perf-top`, with a `<canvas>` behind them. `perf-hero.js` draws the stars and comets (2D canvas, at most 2× pixels), only runs its loop with `data-motion="on"` while the band is on screen and the tab visible, and reads its colours and the point the stars stream from (`--perf-center-x/y`, lower on phones) from `tokens.css`. `perf-hero.css` lays out the text; the dark band's colours and the letters' outlines (`--perf-title-shadow`, `--perf-text-shadow`) are under DARK BAND in `tokens.css`. The text has the band's colour as a background clipped to its letters (`background-clip: text`): invisible, but it is what the contrast tests measure, since axe can't see through a canvas.
- **Tune it in `tokens.css`:** `--perf-screen-share` (how much of the screen), `--perf-phone-room` (the stars' room under the text on phones), `--perf-shadow-soft` (the soft shadow), `--perf-stars-mask` (how the stars fade toward the text).

Why it's built this way: [docs/decisions/0028-perf-hero.md](../docs/decisions/0028-perf-hero.md).

## "Prestanda" keyword band

Under the hero, the start page's keyword band with a loading ring after each word: it fills while it turns, each ring a little out of step.

- **Change the keywords** under **Appearance → Customize → "Prestanda"**, one per line.
- **How it's built:** both pages use `template-parts/content/keyword-banner.php`, with `'mark' => 'doodle'` (start page) or `'ring'` (Prestanda). The loop is `keyword-banner.css`; the ring is `keyword-ring.css`. Only `transform` and `opacity` move: each half of the ring is clipped, and a copy of the ring turns into it from the other side, first the right half, then the left; a small cover hides the seam once the right half is full. With motion off the rings are full.
- **Tune it in `tokens.css`:** `--keyword-ring-size`, `--keyword-ring-width`, `--keyword-ring-track` (how faint the track is), `--dur-keyword-ring`, `--keyword-ring-stagger`.

Why it's built this way: [docs/decisions/0029-perf-banner.md](../docs/decisions/0029-perf-banner.md).

## "Prestanda" case sections

"Proteinbolaget" and the "Core Web Vitals" intro: the heading, with the client's logo under it, beside the text.

- **Structure in the editor:** a Group with the class `perf-case` holding the h2, an optional Image block, then the paragraphs. **A logo as the heading:** in the Heading block, Insert inline image, and give it the company's name as alt text (it's the heading's name, so never empty); it keeps the width set in the toolbar, up to 280 px. The first paragraph is the lead, the rest are muted; links get a thick underline, yellow in dark mode and the text's colour in light mode. A link set to open in a new tab says so to screen readers (`clind_perf_render_case()` in `inc/performance-page.php`).
- **How it's built:** `components/perf-case.css`. From 720 px the heading and the logo float in the first column (`--perf-case-side`, a third), and the text runs beside them. The logo is at most `--perf-case-logo-max` (280 px) wide, with square corners. With motion on the blocks slide up as they scroll in (`reveal.css`).

Why it's built this way: [docs/decisions/0030-perf-case.md](../docs/decisions/0030-perf-case.md).

## "Prestanda": Core Web Vitals cards

Three cards, one per metric: a small animated picture of what it measures beside the text, the abbreviation large in the card's colour, an update in a dashed box.

- **Structure in the editor:** a Group with the class `perf-vitals` holding one Group per card: a paragraph with only the abbreviation (`LCP`, `FID`, `INP` or `CLS`), the h3, the translation, the text, and optionally a Group with the class `perf-update` (its first paragraph, in bold, becomes the label).
- **What the theme adds** (`inc/performance-vitals.php`, a `render_block` filter): it recognises a card by its abbreviation and adds the picture (`clind_vital_demo()`, hidden from screen readers), hides the big abbreviation from screen readers and puts it hidden before the heading ("LCP – Largest Contentful Paint"). The colour follows the metric: LCP yellow, FID lilac, CLS sky.
- **How it's built:** `components/perf-vitals.css` (cards at most 960 px wide, the picture beside one column of text from a card width of 640 px, a container query) and `components/perf-demo.css` (the pictures). The pictures loop with motion on and animate only `transform` and `opacity`; their resting styles are the last step, which is what shows with motion off. The rings are the keyword band's (`clind_loading_ring()` in `inc/template-tags.php`).

- **Pinned** (`components/perf-pin.css`, `assets/js/perf-pin.js`): wider than 1000 px, with motion on, and when every card fits, the section fills the window under the header and stays while the page scrolls on; the scroll moves the cards sideways one at a time, and dots behind them morph from a wave (LCP) to a landscape (FID) to a grid (CLS). The theme wraps the cards in a frame with the canvas and a head (the buttons "Visa LCP" … and a counter; `clind_vitals_render_section()`). `perf-pin.js` tries the pinned layout and keeps it only if the tallest card fits; otherwise, without JavaScript and with motion off, the cards stand one under the other. Tune it in `perf-pin.js` (`LENGTH`, `HOLD`) and `tokens.css` (`--perf-pin-gap`, the buttons' dot).

Why it's built this way: [docs/decisions/0031-perf-vitals.md](../docs/decisions/0031-perf-vitals.md).

## "Ta till exempel undertexter" (Tillgänglighet)

The text beside an image on a turned lilac plate, with the image's caption as a label on its lower edge. Block editor content, styled by a class:

- **Structure in the editor:** a Group with the class `a11y-subtitles` (Block → Advanced → Additional CSS class) holding a Group with the heading and the paragraphs, then an Image block with a caption. Bold words in the heading are highlighted; the second paragraph and those after it are muted. Without the inner group, everything stays stacked.
- **How it's built:** `components/a11y-subtitles.css`. From 720 px a grid puts the text and the image side by side (1 : 2). The plate is the figure's `::before` in the same grid cell as the image (not absolutely placed, for axe); with motion on it slides out from behind the image with `animation-timeline: view()` and straightens up on hover or focus in the caption, like the Askås film on "Om mig". The caption is running text on the page's own colour, at most `--a11y-sub-caption-max` (450 px) wide. `inc/accessibility-page.php` takes `fetchpriority="high"` off content images on this page and lazy-loads them, since the hero is the LCP.
- **The image's credit** (ESO, CC BY 4.0) goes in the caption, with links.

Why it's built this way: [docs/decisions/0018-a11y-subtitles.md](../docs/decisions/0018-a11y-subtitles.md).

## "WCAG" (Tillgänglighet)

A tinted band with the heading beside the text, then the three WCAG levels as rings beside a numbered list of them. Block editor content; the theme adds the graphics:

- **Structure in the editor:** a Group with the class `a11y-wcag` holding the h2, the paragraphs, a numbered list with one level per item (the name, a line break with Shift+Enter, then what it means) and a short note after the list. The second paragraph is muted; the note is small and mono.
- **What the theme adds** (`inc/accessibility-wcag.php`, a `render_block` filter): the rings (`aria-hidden`) before the first numbered list, and to its first three items a dot with "A", "AA" or "AAA" (`aria-hidden`) and a hidden "Nivå A: " for screen readers. The levels follow the items' order.
- **How it's built:** `components/a11y-wcag.css`. From 720 px a grid puts the heading in the first column and everything else in the second, with the rings beside the list (1 : 2). The rings share one grid cell, and their labels are sized in `cqi`, so they scale with the rings. The item's name is its `::first-line`. Hover (mouse only) fades the rings outside a level and lights up the level of a hovered ring; with motion on, AAA gets a shine that sweeps over once, kept in the same grid cell as the letters so axe can measure them.

Why it's built this way: [docs/decisions/0019-a11y-wcag.md](../docs/decisions/0019-a11y-wcag.md).

## Case sections (Tillgänglighet)

"Askås standardmall" and the sections after it: the heading beside the text, the heading staying in view while the text scrolls past. Block editor content, styled by one shared class:

- **Structure in the editor:** a Group with the class `a11y-case` holding the h2, then the text. The first paragraph is the lead (larger). Links get a thick lilac underline.
- **How it's built:** `components/a11y-case.css`. From 720 px a grid puts the heading in the first column and everything else in the second (1 : 2). The heading spans every row and is `position: sticky` below the header; the empty rows are 0 high because `row-gap` is 0 and the blocks are spaced with margins. A line above the section, hidden right after the "WCAG" band. With motion on, each block slides up 32 px as it scrolls in (`components/reveal.css`, also on "Undertexter" and "WCAG"; `animation-timeline: view()`, an experiment). The container's bottom padding, cancelled by a negative margin, keeps the last block inside it while it slides, for axe.

- **Code** ("HTML-semantik"): every code block in a case section is a dark panel, and `inc/accessibility-case.php` colours the HTML in it (tags, attributes, values). Mark new code with the editor's **Highlight** format. For a code example with a head and a screen reader bubble, make a Group with the class `a11y-code` holding three blocks: a paragraph `formulär.html **Före**` (the bold word becomes the pill), the code block, and a paragraph `**Skärmläsare innan:**` followed by the words read out, a line break (Shift+Enter) between each. The first example is lilac, the ones after it yellow. Styles: `components/a11y-code.css`.
- **Keys** ("Navigera med tangenterna"): a list whose items are `<kbd>` keys, a line break, then what they do (write the keys with the editor's Keyboard input format, or as HTML). The theme splits each item into a key column and a text column, and draws each key as in the design: a symbol on the cap for Tab, Shift and Enter, "esc" for Esc, a wide empty cap for the space bar (write `␣` or `Mellanslag`), and the key's name small below it. Add more symbols in `clind_case_key_looks()`. `assets/js/a11y-keys.js` (Tillgänglighet only) turns the keys into buttons that press down and say "Klick!". Every other list in a case section gets lilac ticks; give a list of problems the class `a11y-crosses` for crosses instead. Styles: `components/a11y-keys.css`.
- **Muted text:** every paragraph after the lead is muted, except one that leads into a list.
- **Ticks and inline code:** the theme puts each item of a ticked list in one span (`a11y-case__item`), so the tick and the text stay two grid cells even when the text holds inline code or a link.
- **Zoom test** ("Zoomtestning"): a Shortcode block with `[a11y-zoomtest]` (`inc/accessibility-zoom.php`, markup in `template-parts/accessibility/zoom.php`). A small browser window shows a product page in an **old template** (breakpoints in px, nothing wraps) or a **new one** (breakpoints in `em` in container queries, so larger text also gets the narrow layout); a switch picks which, starting on the old one; the plate behind the chosen one slides between them with CSS anchor positioning, as the line under the menu does (`nav-indicator.css`). **Test modes** ("Mobil 320 px", "200 % text", "Textavstånd") are toggle buttons that set the sliders to WCAG's figures, and show as pressed while the sliders hold them. The **sliders** (window width 240–560 px, text size and the four spacings of WCAG 1.4.12) set custom properties (`assets/js/a11y-zoom.js`, loaded only where the shortcode is); change their ranges in `clind_zoom_groups()`. After every change the script measures whether the menu, the product name or the buy button reaches outside the window, outlines them, and says so in a **status line** (`role="status"`, updated when the visitor pauses); its words are in `clind_zoom_texts()`. The window starts as wide as there is room for; wider than its room it shrinks as a whole with the CSS `zoom` property (`--a11y-zoom-scale`). The sliders sit beside the window when the panel is at least 700 px wide (a container query). Below that the window comes first and sticks below the header while the sliders scroll past, in windows at least 600 px tall, with `scroll-margin-top` keeping focus clear of it; on phones the sliders open with "Justera själv". Without JavaScript only the example page shows, in the new template. Styles: `components/a11y-zoom.css` (panel, status, sticking), `a11y-zoom-bar.css` (template switch and test modes), `a11y-zoom-controls.css` (sliders) and `a11y-zoom-window.css` (the window and both templates). **Full screen mode:** the "Helskärm" button (from 720 px) moves the whole test into a `<dialog>` that fills the window, printed after the test in the same template, and back; its content is at most `--container-max` wide, and the window can be as wide as the room there. Styles: `components/a11y-zoom-full.css`.

Why it's built this way: [docs/decisions/0020-a11y-case.md](../docs/decisions/0020-a11y-case.md), [0021-a11y-code-and-keys.md](../docs/decisions/0021-a11y-code-and-keys.md), [0022-a11y-zoom.md](../docs/decisions/0022-a11y-zoom.md), [0026-a11y-zoom-modes.md](../docs/decisions/0026-a11y-zoom-modes.md), [0027-a11y-zoom-templates.md](../docs/decisions/0027-a11y-zoom-templates.md).

## "Avslutningsvis" (Tillgänglighet)

The text beside a screenshot on a turned yellow plate, and a link with an arrow at the end. Block editor content, styled by a class:

- **Structure in the editor:** a Group with the class `a11y-result` (Block → Advanced → Additional CSS class, not the HTML anchor) holding a Group with the heading and the paragraphs, then an Image block. The first paragraph is the lead; the rest are muted. Without the inner group, everything stays stacked.
- **The link with an arrow:** a paragraph that holds nothing but one link. `inc/accessibility-result.php` (a `render_block` filter) makes it the shared link with an arrow (see below). Other links in the text are underlined in the text colour and turn lilac on hover in light mode (yellow in dark).
- **How it's built:** `components/a11y-result.css`. From 720 px a grid puts the text and the image side by side (1 : 1.3), centred on each other. The plate is built and moves as the one in "Undertexter" (the figure's `::before` in the image's grid cell, the same keyframes). The blocks slide in with `components/reveal.css`.

Why it's built this way: [docs/decisions/0023-a11y-result.md](../docs/decisions/0023-a11y-result.md).

## "Föreläsningar & webbinarier" and "Mina favoriter" (Tillgänglighet)

Cards of block editor content: the talks three side by side on a tinted band, the favourites two by two with their media across the top.

- **Structure in the editor, talks:** a Group with the class `a11y-talks` holding the h2, then one Group with the class `a11y-videocard` per talk: the media (an Image block or an embed), the h3, the organiser, the text, and a Buttons block with one button (or a paragraph with one link).
- **Structure in the editor, favourites:** a Group with the class `a11y-favs` holding the h2, the intro, then one Group per favourite: the media (a screenshot, or a Custom HTML block with nothing but the `<iframe>`), the h3, the tag ("Podd"), the source, and a button or a paragraph with one link. A stray `</div>` in a Custom HTML block breaks the card, and the block editor doesn't show it: look in the Code editor (Cmd + Shift + Option + M).
- **The order:** write the organiser and the tag after the heading; CSS shows them above it (flex `order`), so heading navigation reads them.
- **What the theme adds** (`inc/accessibility-cards.php`, a `render_block` filter, using `inc/accessibility-links.php`): the buttons become the link with an arrow; an image link to the same address as another link in the section gets `tabindex="-1"` and `aria-hidden="true"` (the address compared without `www.`, a trailing slash, `si` and `utm_*`); every other link that opens a new tab gets a hidden "(öppnas i ny flik)".
- **How it's built:** `components/a11y-talks.css` and `components/a11y-favs.css`. The cards' colours go by order (yellow, lilac, sky, with `:nth-child(… of …)`), set as custom properties on each card from the tokens. Light mode fills the labels with the pastel; dark mode writes them in the card's colour. On hover, and while the card's link has focus (`:has(:focus-visible)`), the talk's media or the whole favourite card lifts and turns a little, with motion on. The favourites' media is square and the card clips it; a Spotify player rounds its own top corners, and its frame cuts off the player's last 12 px, where Spotify paints its own rounded corners. Both sections slide in with `components/reveal.css`.

**The link with an arrow** (`components/a11y-more.css`, shared by the sections above): a paragraph with the class `a11y-more`, made by `clind_a11y_more_paragraphs()` or `clind_a11y_more_buttons()`. The link opens a new tab and says so; the last word and the arrow are kept together, so the arrow follows the text when it wraps. Its line is `--color-a11y-more-line`, yellow unless a card sets its own. On hover and focus the arrow steps up and out and the line grows with it (a clipped `::after`, so nothing is laid out again).

Why it's built this way: [docs/decisions/0024-a11y-cards.md](../docs/decisions/0024-a11y-cards.md).

## Reading time and dates

Every page (not the start page) shows reading time and word count above its content ("6–9 minuter · 1 438 ord") and the publish and update dates below it, from `template-parts/content/page-meta.php`. Use it in a new page template with `get_template_part( 'template-parts/content/page-meta', null, array( 'part' => 'reading' ) )`, or `'dates'`. The reading speeds are in `inc/page-meta.php`.

**To show an older publish date** (a page that replaces an earlier version at the same address): change the date under "Publicera" in the editor's sidebar and update. The page stays published. "Uppdaterad" follows every save by itself.

## Structured data

`inc/structured-data.php` puts one schema.org JSON-LD `@graph` in `<head>` of every page. No plugin is needed, and nothing has to be typed into the content:

- **Every page:** `WebSite` and `Person` (name from Settings → General, profiles from `clind_social_profiles()` in `inc/contact.php`, the same list as the footer's links).
- **Om mig:** `ProfilePage`, with the Person as `mainEntity` and the page's featured image as the Person's `image`.
- **Tillgänglighet, Prestanda, Frontend lead** (`clind_article_slugs()`): `Article`, with the title as `headline`, the featured image as `image`, and the Person as `author` and `publisher`.

The dates are the page's own, the same as under "Publicerad" and "Uppdaterad". Pages are found by slug, so a new version that takes over the address gets the markup. Test the live pages with Google's [Rich Results Test](https://search.google.com/test/rich-results); it can't reach Local.

Why it's built this way: [docs/decisions/0025-structured-data.md](../docs/decisions/0025-structured-data.md).

## Start page banner and "Läs vidare"

Under the hero, a band of keywords glides past with a hand-drawn doodle after each word; it pauses while the pointer is over it. Then "Läs vidare": a carousel of 3D notebooks, one per page. On hover or keyboard focus a notebook opens and a doodle is drawn on its first page; on touch screens the current one opens by itself.

- **Change the keywords** under **Appearance → Customize → "Startsidan"**, one per line.
- **Change a notebook's text** by writing the page's **excerpt** (Utdrag) in the editor, and the **words on its cover** in the box **"Ord på bokomslaget"** in the editor's sidebar (up to three, with commas).
- **Choose and order the notebooks** with a menu at the location **"Läs vidare på startsidan"** (Appearance → Menus). The notebook's title is the menu label. Without that menu: Om mig, Tillgänglighet, Prestanda and Frontend lead.
- **How it's built:** the carousel is a row that scrolls and snaps by itself (`read-more.css`); `read-more.js` only keeps the dots, counter and arrows in step and opens the book on touch screens. The notebook is spans in 3D (`notebook.css`). The doodles are in `inc/doodles.php`, shared with the banner.
- **On desktop the carousel is part of the page's scroll:** with motion on, and when it fits in the window, the section sticks under the header and scrolling down moves the notebooks sideways, with a soft start and stop at each end. The movement is CSS scroll-driven animations (`read-more-pin.css`); `read-more.js` measures and writes where each stretch starts and ends, and moves things itself in browsers without scroll-driven animations. Tune the feel with `CATCH` and `RAMP` in `read-more.js`. Why it's built this way: [0011](../docs/decisions/0011-read-more-pinned-scroll.md).
- **A click on a faded notebook** moves the carousel to it; the pointer shows which way.

Where it differs from the design: [docs/decisions/0008-banner-and-read-more.md](../docs/decisions/0008-banner-and-read-more.md).

## Start page code editor

Before the footer, an editor window introduces Caroline as a JavaScript object (`caroline.js`), with a file tree and a terminal. Pressing `'light'` in the code switches to light mode, and the terminal answers. With motion on, the code types itself out when it scrolls into view.

- **Change the code** in `clind_code_editor_lines()` in `inc/code-editor.php`: one string per line, `{k:…}` keyword, `{s:…}` string, `{p:…}` property, `{c:…}` comment, `{light}` the button. Spaces at the start are the indentation.
- **How it's built:** `template-parts/front/code-editor.php` prints the code as real text in a `<pre>`. `code-editor.js` lays an `aria-hidden` copy on top and types it, closing quotes and brackets ahead of the caret like a real editor, so screen readers and visitors without JavaScript always get the whole code. The button and the plain `'light'` are both in the page; CSS shows one of them from `<html>`'s `data-theme`.

Where it differs from the design: [docs/decisions/0009-code-editor.md](../docs/decisions/0009-code-editor.md).

## Fonts

EB Garamond (headings), DM Sans (body text) and JetBrains Mono (labels and code) are self-hosted in `assets/fonts/` and trimmed to 84 KB in total. The trimming means they differ slightly from the design in a few places (headings in one weight, 500, no italics, a limited set of characters). The reasons, the full list of differences and how to rebuild the files are in [docs/decisions/0001-self-hosted-fonts.md](../docs/decisions/0001-self-hosted-fonts.md). The build tools are in `tools/fonts/` at the repo root.

## Design

The design lives in a Claude Design canvas: "carolinelindstrom.com – dark mode". It has dark, light and mobile versions of every page, plus experiments for banners, buttons, icons and effects. The design isn't final; we build the basics first and add components one at a time.

## Quality checks

The tools live at the repo root (`package.json`, `composer.json`). They check code; nothing is compiled.

**First time on a new computer:**

```bash
brew install php composer
composer install
npm install
```

**Commands** (run from the repo root):

| Command | What it does |
| --- | --- |
| `npm run lint` | PHP and CSS checks together. Run before every commit. |
| `npm run lint:php` | PHP_CodeSniffer with WordPress Coding Standards (`phpcs.xml.dist`) |
| `npm run lint:css` | Stylelint (`.stylelintrc.json`) |
| `npm run fix:php` / `npm run fix:css` | Fix what can be fixed automatically |
| `npm run test:a11y:summary` | pa11y in light and dark mode, with every error sorted into **theme** (must be fixed) or **content** (written in WordPress). Fails only on theme errors. Local must be running. |
| `npm run test:a11y` | The same tests with pa11y's full output, for digging into a specific error |

**VS Code** shows the same warnings as you type. Open the repo root folder and accept the recommended extensions (`.vscode/extensions.json`). The settings in `.vscode/settings.json` point them at the same rule files.

**Rules worth knowing:**

- PHP functions, hooks and globals are prefixed `clind_`. WordPress Coding Standards require prefixes of at least three characters.
- PHP must stay compatible with PHP 8.2 and WordPress 6.4.
- Stylelint uses its standard rules, all switched on. The only addition is that class names must follow `block__element--modifier`.
- The old `CarolineTheme/` is excluded from every check (`phpcs.xml.dist`, `.stylelintignore`), also in VS Code. It is being replaced, not maintained.

**Limits of the accessibility test:**

- Automated tests find roughly a third of WCAG problems. Keyboard, VoiceOver, zoom and reduced motion still need testing by hand (checklist section 13).
- The test pages are listed in `.pa11yci.json` (light) and `.pa11yci.dark.json` (dark). The first entry tests the preferences dialog on its own. For every page, pa11y first clicks "Spara och gå vidare", so the page is tested as a returning visitor sees it.
- The configs map `carolinelindstromcom.local` to `127.0.0.1`, because the test browser otherwise tries IPv6 first and Local doesn't answer there.

## Branches and commits

- `main` matches the live site (the old `CarolineTheme`).
- The new theme is built on `new-theme`.
- One commit per component, with commit messages in Swedish.

## License

All rights reserved. The code is public to show my work, not for reuse. See [LICENSE](../LICENSE) for the details and the third-party licenses.
