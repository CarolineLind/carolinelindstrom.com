# 0025 – Structured data: WebSite, Person, ProfilePage and Article

- **Date:** 2026-12-13
- **Status:** Decided, built
- **Decided by:** Caroline Lindström; built by Claude Code

## In short

The theme writes schema.org JSON-LD for every page, so nothing has to be typed into the content by hand, as it was on the old site. Every page gets `WebSite` and `Person`; Om mig gets `ProfilePage`, and Tillgänglighet, Prestanda and Frontend lead get `Article`. How it's built: `carolinelindstrom/README.md`, "Structured data".

## Decisions

**`Article`, not `NewsArticle`.** The old site's hand-written scripts used `NewsArticle`, but the pages aren't news. Google treats `Article`, `NewsArticle` and `BlogPosting` alike, with no required properties and `author`, `datePublished`, `dateModified`, `headline` and `image` recommended ([Article](https://developers.google.com/search/docs/appearance/structured-data/article)).

**Om mig is a `ProfilePage`.** Google names "About Me" pages as a fit for it; `mainEntity` (the person) is required, and `dateCreated` and `dateModified` are recommended ([ProfilePage](https://developers.google.com/search/docs/appearance/structured-data/profile-page)). So Om mig uses `dateCreated` where the articles use `datePublished`.

**One `Person` with a fixed `@id`** (`https://carolinelindstrom.com/#person`), which the articles' `author`, the profile page's `mainEntity` and the site's `publisher` point to, as in the ProfilePage guide's technical example. Its `sameAs` comes from the same list as the footer's social links, so they can't drift apart. Google reads both `url` and `sameAs` to tell authors apart ([Article, author best practices](https://developers.google.com/search/docs/appearance/structured-data/article)).

**The dates are the page's own** (`get_the_date()` and `get_the_modified_date()`, with WordPress's time zone), the same ones the page shows. Google asks that structured data complement a visible date, not replace it ([Publication dates](https://developers.google.com/search/docs/appearance/publication-dates)). To show the date a page was first published when a new version takes over its address, Caroline changes the page's publish date in WordPress (Caroline's call). The old scripts had `+08:00`; the theme gives Swedish time.

**The image is the page's featured image** (Caroline's call). A page without one leaves `image` out; it is recommended, not required. On Om mig the image belongs to the Person, since the page is about her.

**Pages are found by slug,** like the rest of the theme, so a new version that takes over the address gets the right type.

## Limitations

- Google's Rich Results Test can't reach Local; the output has only been checked as valid JSON with the expected properties. The live pages need a test once the theme is live (in `CHECKLIST.md`).
- `dateModified` changes with every save, also for a typo. Google's ProfilePage guide would prefer it to follow real changes only.
- The pages' hand-written scripts must be removed from the content when the theme goes live, or each page describes itself twice (in `CHECKLIST.md`).
