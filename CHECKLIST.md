# Checklist – new theme

Everything that needs doing before the new theme replaces `CarolineTheme` on the live site. Grouped by area so one area can be taken per work session.

- **Ticked** = done and committed.
- **"Discuss"** = needs a decision from Caroline before anything is built.
- Add new items as they come up. Move decisions into `CLAUDE.md` once they're made.

## 1. Foundation
- [x] Theme skeleton, `inc/` setup, enqueue list
- [x] CSS variables for dark and light mode (`tokens.css`)
- [x] Reset, typography, utilities
- [x] Header and footer shells, page/single/index/front-page/404 templates
- [x] Branch `new-theme`, symlink into Local, pushed to GitHub
- [x] README.md and CLAUDE.md
- [x] Raise `Requires PHP` in `style.css` from 7.4 to 8.2

## 2. Turn off what the site doesn't use
All of it lives in `inc/cleanup.php`.
- [x] Comments and pingbacks (all post types, admin menus, comment feeds)
- [x] Posts hidden in the admin; single posts, the blog page and archives return 404
- [x] Search: no database query; `/?s=` returns 404
- [x] Remove `comment-form`, `comment-list` and `search-form` from the `html5` support list
- [x] Feeds return 404, links removed from `<head>`
- [x] XML-RPC methods, emoji, oEmbed discovery and `wp-embed`, generator tag, shortlink, REST discovery link
- [x] User endpoints, author pages and the users sitemap closed to visitors (they revealed the login name)
- [x] Attachment pages redirect to the file
- [x] Block library CSS: WordPress 7.1 already loads only what the content uses. `global-styles` and `classic-theme-styles` are decided in 7. Content model
- [x] Check the admin while logged in: no Posts or Comments menus, Pages and the editor work as before

## 3. Fonts
Why the fonts look the way they do: `docs/decisions/0001-self-hosted-fonts.md`.
- [x] Download Bricolage Grotesque, DM Sans and JetBrains Mono as woff2, Latin subset only
- [x] Subset further to the characters the site uses (`tools/fonts/subset-fonts.sh`)
- [x] `@font-face` in its own file, `font-display: swap`, size-adjusted fallbacks to avoid layout shift
- [x] Preload the one or two fonts the first screen needs
- [x] Remove Google Fonts from `enqueue.php`, `setup.php` (editor) and the preconnect hints
- [x] Check the total stays under 100 KB (99.1 KB)
- [x] Block editor shows the site's fonts and sizes in light mode
- [x] Headings in EB Garamond 500 and the design's new light palette (white, cool blue-lilac greys), 2026-11-16
- [x] Look at the site and the editor: headings, body text, åäö, italics, light background in the editor

## 4. Tools (same setup in VS Code)
How to use them: "Quality checks" in `carolinelindstrom/README.md`.
- [x] Install PHP 8.5 and Composer with Homebrew
- [x] PHPCS with WordPress Coding Standards and PHP 8.2 compatibility (`composer.json`, `phpcs.xml.dist`)
- [x] Stylelint (`package.json`, `.stylelintrc.json`)
- [x] pa11y with axe and HTML_CodeSniffer, light and dark mode (`.pa11yci.json`, `.pa11yci.dark.json`)
- [x] `.vscode/extensions.json` and `.vscode/settings.json`; the four extensions installed in VS Code
- [x] `.editorconfig`, `.gitignore`
- [x] Fix whatever the tools find in the existing code (prefix renamed `cl_` → `clind_`, modern media queries, `clip` → `clip-path`)
- [x] Open the repo in VS Code and check that warnings show up in PHP and CSS files
- [x] All Stylelint rules switched back on; comment banners and token groups adjusted to follow them
- [x] Old `CarolineTheme/` excluded from all checks, also in VS Code

## 5. Preferences banner (cookies, motion, light/dark)
Proof of concept built and working. Decisions: `docs/decisions/0002-preferences-dialog.md`.
- [x] Discuss: choices (appearance and motion: on/off/"Som min enhet"; third-party content: show/don't show)
- [x] Discuss: Spotify when declined: a card "Du har valt att inte visa Spotify-spelaren." plus a link to Spotify
- [x] Discuss: Escape on the first visit saves the pre-selected defaults; later it just closes
- [x] Motion and third-party content stay off until a choice is made (also without JavaScript)
- [x] System settings pre-selected ("Som min enhet") and followed live when they change
- [x] Native `<dialog>`, real heading, labelled controls, focus returned to the "Inställningar" button, 44 px targets, works at phone width
- [x] Declining is never harder than accepting (third-party defaults to "Visa inte", one button)
- [x] Choices saved in the browser with a date; asked again after 12 months or when the version changes
- [x] "Inställningar" button in the footer reopens the dialog
- [x] No effect on load time or layout: markup in the page, opened before first paint, about 3 KB JavaScript, no library
- [x] Third-party iframes held back on the server; missing iframe titles added automatically
- [x] pa11y: dialog tested on its own, pages tested with the dialog closed (0 errors in the theme, both modes)
- [ ] Discuss: final copy (Caroline will revisit)
- [ ] Design the dialog and the embed card
- [ ] Test with VoiceOver (macOS and iOS) and at 400 % zoom by hand
- [x] Header toggles for motion and light/dark (section 6) use the same saved choices
- [ ] Integritetspolicy updated to describe what's stored and why
- [ ] Add "Statistik" as a fourth choice if analytics stays (section 11); raise the version so everyone is asked again

## 6. Header components
Where the header differs from the design: `docs/decisions/0003-header.md`.
- [x] Toggles "Pausa rörelse" and "Ljust läge" (icon only below 1000 px)
- [x] Mobile menu button (hamburger that becomes an X, Escape closes)
- [x] Sliding menu indicator (anchor positioning, with a fallback); the sparkles were removed
- [x] Scroll progress bar (scroll-driven, hidden when motion is off)
- [x] Hand-drawn `<cl>` logo, written in once after the first-visit dialog (`docs/decisions/0005-logo-and-favicon.md`)
- [x] Sticky header (from 600 px window height) with `scroll-padding` from `--header-height`; mobile menu as a panel over the content
- [ ] The menu in WordPress still has 7 items (the `v3` drafts). With 5 it fits on one row from about 800 px; check again when the menu is final
- [ ] Test the header with VoiceOver (macOS and iOS)
- [x] The 28 header commits merged into one (detailed history in the local tag `header-detaljerad-historik`)
- [ ] Tidy up: move the mobile menu out of `header.css` into `components/mobile-menu.css`
- [ ] Tidy up: gather the page-to-page handoff (head script in `inc/enqueue.php`, inline script in `site-nav.php`) in one file in `inc/`
- [ ] Discuss: the compact header carries over to the next page (`.header-expanding`, built by Caroline 2026-11-01) for menu links; should following the logo do the same?
- [ ] Tidy up: rewrite 0003 into a few real decisions, and move "how the header works" into the theme README
- [ ] Device check by Caroline: iPhone Safari, VoiceOver, 200 % text zoom

## 7. Content model
- [ ] Discuss: how sections are built in the editor (theme-provided block patterns, locked to content-only editing, or something else)
- [ ] Decide which parts are editor content and which are built into templates
- [ ] Block styles for the editor: make the editor look like the site
- [ ] Discuss: which colors the editor offers. Old content uses the editor's "black" text color, which is unreadable in dark mode (found by pa11y on Om mig, Prestanda, Tillgänglighet)

## 8. Start page (Välkommen)
- [x] Hero: the tilting paper, the portrait with the color shapes (decision 0007)
- [x] Hero: doodles that rise with the scroll, the portrait follows, strength 2.5 (decision 0010)
- [x] Hero: fills the first screen on desktop, more doodles on wide and tall screens, portrait over the paper on phones (decision 0010)
- [x] Hero: more work wanted (Caroline, 2026-11-01): the scrolling doodles (decision 0010)
- [ ] Start page content in WordPress (Caroline): remove the old hero blocks, the keyword list and the "Läs vidare" draft from Välkommen's content (the theme draws them now; until then they show twice and the page has two h1s); check Customize → "Startsidan"
- [ ] Background effects: the stars are in the hero (shared `sky.css`); dots and spotlight from the design still open
- [x] Keyword banner (endless scroll, paused on hover, hidden duplicate) (decision 0008)
- [x] "Läs vidare" as a carousel of notebooks (the design of 2026-11-01, decision 0008)
- [x] "Läs vidare" pinned on desktop: scrolling down moves the carousel sideways, click on a faded notebook moves to it (decision 0011)
- [ ] Review (Caroline): the pinned "Läs vidare" in Safari and Firefox on macOS, with VoiceOver, and at 200 % text zoom and 400 % page zoom (ordinary carousel)
- [ ] "Läs vidare" content (Caroline): for Om mig, Tillgänglighet, Prestanda and Frontend lead, write the excerpt (the text beside the notebook) and the "Ord på bokomslaget" box; optionally build the menu "Läs vidare på startsidan" to choose and order them
- [ ] Review (Caroline): the book's springy curve on a real device
- [x] Code editor section with the light-mode button (decision 0009)
- [x] Start page content in WordPress (Caroline): remove the old code editor draft ("carolinelindstrom.com — caroline.js", Utforskare and the file list) from Välkommen's content; the theme draws it now
- [ ] Review (Caroline): the code editor's typing and the light button on a real device
- [x] Contact section "Här hittar du mig": in the footer on every page; email and Spotify link set in Customize → "Kontakt i sidfoten"
- [x] Remove the "Här hittar du mig" block from the start page in WordPress (it's in the footer now)
- [x] Footer: Integritetspolicy, Inställningar and Till toppen with icon rings (plain rings, no scroll progress: Caroline's choice)
- [x] Footer bottom bar revealed under the contact block; footer animations play on scroll on touch screens (decision 0006)
- [ ] Fill in "Kontakt i sidfoten" (email and Spotify link) in Customize on the live site when the theme goes live

## 9. Other pages
pa11y findings in today's draft content (2026-10-23), all in the content, none in the theme: text colors with too little contrast, iframes without `title`, image links without alt text, an inline SVG with its own colors. Run `npm run test:a11y` again as each page is rebuilt.
- [ ] Om mig: the story version (OmMigB) chosen, built section by section
  - [x] Hero: polaroids that spread, drag and shuffle; words and images in Customize → "Om mig" (decision 0012)
  - [x] Hero: stickers instead of doodles, under the text and draggable (decision 0012)
  - [ ] Review (Caroline): dragging the polaroids and stickers on a real phone; does a thumb on one get in the way of scrolling?
  - [ ] Discuss: the "Färgelanda" stamp's motif. The design's red bull is Dalsland's provincial arms, drawn by someone else with no known license; it has our own sun-over-hills drawing for now (decision 0012)
  - [ ] Om mig content in WordPress (Caroline): remove the old hero (cover block with the h1 "Vem är jag då?" and the text); until then the page has two h1s. Add the three pictures and their alt text in Customize → "Om mig"
  - [x] "Vägen hit": the timeline beside the story, a lilac band in light mode (decision 0013)
  - [ ] "Vägen hit" content in WordPress (Caroline): remove the "Mer nyfiken på Askås?" paragraph before the `about-askas` group (it's also the film's label inside the group) and the empty paragraph in the polaroid group
  - [ ] Discuss: the design's scroll reveal on the story's paragraphs (left out, decision 0013)
  - [x] "Färdigheter": a 3D laptop with stickers beside the levels, three.js (decision 0014)
  - [x] "Färdigheter" content in WordPress (Caroline): rename the group's class `about-programming` to `about-skills`, the heading to "Färdigheter", the intro and level texts as in the design ("verktyg"), and add the missing names to the lists: Expert React, GitLab, Claude; Skicklig Redis; Kunnig Figma, Photoshop, GitHub
  - [x] Review (Caroline): the laptop on a real phone (dragging vs. scrolling, speed, battery), and its size at 320 px, where the joystick covers part of it
  - [x] "Utanför skärmen": the polaroid beside the text, the hobbies in four columns with doodles drawn in on scroll (decision 0015)
  - [x] Zoomed polaroids: a magnifier on every polaroid with a photo moves it to the middle at full size (decision 0016)
  - [ ] Review (Caroline): the zoom in Safari and Firefox (one snapshot there, no nested groups), on a real phone, and with VoiceOver
  - [x] "Utanför skärmen" content in WordPress (Caroline): remove "SVG placeholder" and the line break from the four list items, so only the name is left (the doodles are matched by name); replace the polaroid's image (the logo today) and its caption "[Liten caroline]", and give the image alt text
- [x] Reading time and word count above every page, publish and update dates below (decision 0012)
- [ ] Tillgänglighet
  - [x] Hero: the quote in a circle that people orbit, tilt and marker stroke (decision 0017)
  - [ ] Hero content in WordPress (Caroline): remove the h1 and the two first paragraphs (and the empty paragraph after them) from Tillgänglighet's content; the theme draws them now, and until then the page has two h1s. Check Customize → "Tillgänglighet"
  - [x] Hero: the stage tilts toward a grabbing finger on touch screens (decision 0017)
  - [ ] Review (Caroline): the scroll tilt on a phone (an experiment: keep, change the amount, or remove)
  - [ ] Review (Caroline): grabbing the stage on a real phone (a sideways drag tilts, an up or down drag scrolls), and that VoiceOver still reads the quote
  - [ ] Review (Caroline): the marker stroke on a phone (drawn by the scroll, whole about a third of the way up the screen)
  - [x] "Ta till exempel undertexter": the text beside the image on a lilac plate, the caption as a label on its edge (decision 0018)
  - [ ] "Ta till exempel undertexter" content in WordPress (Caroline): link all of "CC BY 4.0" in the image's caption to the licence (only "4.0" is linked now)
  - [x] "WCAG": the levels as rings beside a numbered list, in a tinted band (decision 0019)
  - [ ] "WCAG" content in WordPress (Caroline): remove the empty paragraph at the end of the `a11y-wcag` group
  - [x] "Askås standardmall": the heading beside the text and sticking, a shared `a11y-case` class for the case sections (decision 0020)
  - [ ] Review (Caroline): the reveal on "Undertexter", "WCAG" and "Askås standardmall" (blocks slide up as they scroll in, `reveal.css`): keep, change, or remove, then decide the "Discuss" item below
  - [x] "HTML-semantik": code panels with syntax colours, before/after examples with a screen reader bubble (decision 0021)
  - [ ] "HTML-semantik" content in WordPress (Caroline): each code example in a Group with the class `a11y-code` (head paragraph `formulär.html **Före**`, code block, `**Skärmläsare innan:**` with a line break between the words); the missing spaces in the code (`<inputtype`, `"Fornamn"size`); mark the new attributes with Highlight; the image caption says "punktskriftsskrivare" but it's a braille display ("punktskriftsdisplay" or "punktskriftsskärm", as the alt text)
  - [x] "Navigera med tangenterna": keys as clickable keys that say "Klick!", ticks on the list (decision 0021)
  - [ ] "Navigera med tangenterna" content in WordPress (Caroline): the class `a11y-crosses` on the list after "I Askås butiker …" (crosses instead of ticks, as in the design)
  - [ ] Review (Caroline): the "Klick!" keys with VoiceOver (is "Klick!" read out?) and on a phone
  - [x] "Zoomtestning": the zoom test with sliders, a shortcode `[a11y-zoomtest]` (decision 0022)
  - [x] Ticked lists in a case keep their layout when an item holds inline code or a link
  - [x] Review (Caroline): the zoom test on a phone (the window sticking above the sliders; on a small phone the start's example page scrolls a little), in Safari and Firefox, and with VoiceOver (are the values read as "113 %"?)
  - [x] A transition on the window's width when the slider moves (tried, removed: Caroline didn't like it, decision 0027)
  - [x] Zoom on "Undertexter", the braille photo and FunkaMera, and the zoom test in full screen mode (decision 0026)
  - [ ] "HTML-semantik" content in WordPress (Caroline): the braille photo's caption starts with a space (shows as a gap after the dot)
  - [x] Review (Caroline): the image zoom and the full screen mode on a real phone, in Safari and Firefox, and with VoiceOver (does focus stay on the button when the dialog opens?)
  - [x] New "Testa själv" from the design's "Testa själv – förslag": the old and the new template, test modes, a status line, all four text spacings, a wider window in full screen (decision 0027)
  - [x] Review (Caroline): the new "Testa själv" with VoiceOver (is the status read once when you stop dragging? are the test modes read as pressed?), on a phone ("Justera själv"), and in Safari and Firefox (container queries in em, `zoom`)
  - [x] Copy (Caroline): the example page's text (the protein powder, "exempel.se/vassle") and the status lines are taken from the design; change them in `inc/accessibility-zoom.php` and `template-parts/accessibility/zoom.php` if you want
  - [x] "Avslutningsvis": the text beside a screenshot on a yellow plate, a link with an arrow that opens in a new tab (decision 0023)
  - [x] Review (Caroline): "Avslutningsvis" with VoiceOver (is "öppnas i ny flik" read after "Besök funkamera.se"?) and on a phone
  - [x] "Föreläsningar & webbinarier" and "Mina favoriter": cards with a shared link with an arrow, hidden repeated image links, "(öppnas i ny flik)" on new-tab links (decision 0024)
  - [x] "Mina favoriter" content in WordPress (Caroline): "Accessiblity" → "Accessibility" in the second podcast's title
  - [x] "Föreläsningar & webbinarier" content in WordPress (Caroline): the link "Askås " has a space inside it (the underline runs past the word)
  - [x] Review (Caroline): the cards with VoiceOver (are the hidden image links skipped, and is "öppnas i ny flik" read?) and on a phone
  - [ ] Discuss: a fade-in for sections as they scroll in (the design's `reveal`)
- [ ] Prestanda
  - [x] Hero: the h1 and two paragraphs on a field of stars in warp, on a band that stays dark in light mode, 90 % of the screen (decision 0028)
  - [x] Review (Caroline): the hero on a real phone (scroll warp with touch), in Safari and Firefox, with VoiceOver, and with 200 % text zoom (do the outlines hold?)
  - [x] The keyword band under the hero, with loading rings that only transform (decision 0029)
  - [x] "Proteinbolaget" and the "Core Web Vitals" intro: heading and logo beside the text (decision 0030)
  - [x] Content (Caroline): the logo as the heading (an inline image in the h2, alt text "Proteinbolaget"), then remove the Image block
  - [x] Core Web Vitals cards, step 1: the cards with their animated pictures (decision 0031)
  - [x] Core Web Vitals cards, step 2: pinned, the page's scroll moves them sideways, dots morphing behind (decision 0031)
- [ ] Frontend lead
- [ ] Integritetspolicy
- [ ] 404

## 10. SEO
- [ ] Meta description per page: the page's excerpt (Caroline's choice, 2026-11-01; page excerpts are already on for "Läs vidare"), with a fallback
- [ ] Canonical URLs
- [ ] Open Graph and share image
- [x] `Person` structured data (JSON-LD), plus `WebSite`; `ProfilePage` on Om mig, `Article` on the article pages (0025)
- [ ] Remove the hand-written JSON-LD scripts from the pages' content when the theme goes live
- [ ] Test the live pages in Google's Rich Results Test once the theme is live
- [ ] Core sitemap: only the pages that should be in it
- [ ] `robots.txt`
- [x] Favicon and app icons, `theme-color` for both modes (0005)
- [ ] Check `/favicon.ico` on SiteGround once the theme is live (Local answers it before WordPress does)
- [ ] Redirects from old URLs (e.g. `valkommen-v3`, `om-mig-v3`, `prestanda-v1`)

## 11. Analytics and Jetpack
- [ ] Discuss: what Jetpack is used for today
- [ ] Discuss: keep Jetpack Stats, switch to something cookieless and EU-hosted, or drop analytics
- [ ] Remove Jetpack's carousel, likes and slider assets if they aren't used
- [ ] If Jetpack stays: it talks to WordPress.com over XML-RPC, which `inc/cleanup.php` now empties. Check that Jetpack still connects, or allow its methods
- [ ] Discuss: Akismet (only filters comment and form spam) and Jetpack Boost (overlaps with SiteGround's Speed Optimizer)

## 12. Security and SiteGround
- [x] Live site on a PHP version patched for CVE-2026-109618/109619 (8.2.35; SiteGround updates PHP automatically)
- [x] Local's PHP updated to 8.2.35, matching live
- [ ] Force HTTPS
- [ ] Block `xmlrpc.php` on the server (the theme empties its methods, but the file still answers), unless Jetpack needs it
- [ ] Security headers: HSTS, Content-Security-Policy, X-Content-Type-Options, Referrer-Policy, Permissions-Policy
- [ ] Review Speed Optimizer settings so they don't clash with the theme
- [ ] Check whether the plan has SSH and Git, for deploying from GitHub
- [ ] Remove the old theme's Font Awesome kit and any unused plugins after launch

## 13. Quality check before merge
- [ ] Manual WCAG 2.2 AA review: keyboard, VoiceOver (macOS and iOS), zoom, contrast in both modes, reduced motion
- [ ] Lighthouse and Core Web Vitals on mobile for every page
- [ ] Every browser in the support list, plus 320 px wide
- [ ] HTML validation
- [ ] Linting clean

## 14. Launch
- [ ] Pull request from `new-theme` to `main`, with a summary
- [ ] Deploy to SiteGround and activate the theme
- [ ] Menus, front page setting and redirects in place on live
- [ ] Clear SiteGround's cache, check the live site, run Lighthouse again

## 15. Public repository and portfolio
Rules for agents: "Public repository" in `CLAUDE.md`.
- [x] Audit 2026-10-24: no secrets, databases, logs or transcripts tracked
- [x] Private email removed from the whole history (rewritten to the GitHub noreply address); backup in `GIT-privat/carolinelindstrom.com-backup-2026-10-24/`
- [ ] Caroline: force-push the rewritten `main`, `new-theme` and tag `v1.0-pre-redesign` (the command is in the conversation of 2026-10-24)
- [ ] Caroline: in GitHub → Settings → Emails, tick "Keep my email addresses private" and "Block command line pushes that expose my email"
- [ ] Caroline: delete the backup folder once the push is done and checked
- [x] `LICENSE` (all rights reserved, with the third-party licenses)
- [x] "How it's built" note about Claude Code in the README
- [x] `.gitignore` covers secrets, databases, logs and local Claude settings
- [ ] Remove `CarolineTheme.zip` and `CarolineTheme.rar` (24 MB each, copies of the old theme folder)
- [ ] README: screenshots (desktop and mobile, both modes) and a link to the live site, once the new theme is live
- [ ] Decide: English commit titles from now on? (Swedish is fine for Swedish employers)

## 16. Workflow
From the header agent's feedback (2026-10-24). Points 1–3 first: they make every later component faster to check.
- [x] Commits: small commits while building, merged into one when the component is done (no extra branches). See "Working agreements" in `CLAUDE.md`
- [x] Facts are looked up and sourced, not written from memory (`CLAUDE.md`)
- [x] `/component` skill: iterate, tidy-up and device-checklist steps added
- [ ] 1. Browser test helpers in `tools/browser/`: set theme and motion, phone/desktop width, open the menu, scroll, screenshots of the visible area, frame traces. An npm script per component, starting with `npm run check:header`
- [ ] 2. Extend pa11y: phone width, mobile menu open, page scrolled (glass header)
- [ ] 3. Stable test content: Caroline creates a test page in WordPress with every block type the site uses, and CLAUDE.md lists which URLs to test against
- [ ] 4. Screenshot comparison against approved images (both modes, phone/desktop, menu open, scrolled), with motion off. After 1 and 3
