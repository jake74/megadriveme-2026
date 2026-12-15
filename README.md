# MegaDrive.me 2026 theme

Built on the DEKIRU WP Theme 2025 starter.\
Updated to use @use instead of @import\
Last tested with Node v25

Install packages\
`pnpm install` 

Dev\
`pnpm start`

Production (if not using autoptimize)\
`pnpm build`

One-off rebuilds without the watcher\
`npx gulp css` / `npx gulp js`

`style.css` and `js/min/scripts.min.js` are enqueued with their file modified time as the version, so browsers pick up each rebuild without a hard refresh. Sourcemaps are written to separate `.map` files.


__Required plugins__
* ACF Pro/SCF
* Classic Editor +
* Safe SVG

__Recommended plugins__
* ACF Autosoze
* Crop Thumbnails
* Disable Comments
* PNG to JPG
* Regenerate Thumbnails


## Fonts and showcase

* Japanese text (`[lang="ja"]`, and the fallback after Helvetica Neue) uses **M PLUS 1**: self-hosted WOFF2 in `assets/fonts/MPLUS1-*.woff2` (300, 400, 700, 800), cut from Google Fonts' variable font, SIL Open Font License (details embedded in each file). The older LINE Seed JP files are still in `assets/fonts` but no longer used.
* Showcase carousel (`template-parts/showcase.php`, Swiper fade): `_showcase.scss` clips the container and shows only the first slide until Swiper adds `swiper-initialized`, so the slides don't flash across the page while the script loads.


## Game pages (Mega Drive, Mega CD, 32X)

* `single-mega-drive.php`, `single-mega-cd.php`, `single-32x.php` and `single-hardware.php` are thin wrappers around `template-parts/partial-game-single.php`. Hardware pages use the post content as the overview and hide Comment and Verdict unless set.
* `template-parts/partial-game-adjacent.php` prints the previous / next covers in the title row (empty dashed slot for the first or last game).
* Layout sits on the theme's 12-column grid: details cols 1–8, media cols 10–12.
* Styles: `sass/layout/_game-page.scss`, `_game-cover.scss` (cover panel, untouched cart/jewel case styles), `_icons.scss`, `_lightbox.scss`.

### Field fallbacks – `inc/game-fields.php`

The three field groups grew up separately, so the template reads the current field name first and falls back to older ones. Nothing needs migrating.

| Use | Field names tried, in order |
|---|---|
| Notes | `note`, `notes` |
| 6-button pad | `6btn`, `btn6` |
| Catalogue no. | `catalog_no`, `catalog_no.` |
| Battery back-up | `battery`, `back_up_ram` |
| Multi-tap | `multi_tap`, `multi-tap` |
| Screenshots | `screenshots` repeater, then `screenshot1`–`6` |
| Video | `videos` repeater, then `youtube` (URL or video ID) |

* Genre is reduced to a three-letter code for the icon (32X's `SHT` maps to `stg`).
* The verdict badge comes from the review category (Must have, Worth a play, Fans of genre, Language barrier, Do not touch); no category shows "Not yet reviewed".
* Older Mega CD values saved as the string `"null"` are treated as empty.
* When the Overview Source field (`source`) is filled, the overview ends with a credit – `mdme_game_source()`. For Wikipedia: "Text from the Wikipedia article “…”, licensed under CC BY-SA 4.0", linking the article and the licence, as the licence asks. Other sources show "Source:" and the site’s name.
* Screenshots were restored from the live site's attachments in December 2026 (233 games), so the old `screenshot1`–`6` fallback is rarely needed.
* Empty overviews were filled from English Wikipedia in December 2026 (Plot section, else the opening summary; only articles in the platform's Wikipedia category), with the article in `source`. Games without a confident match were left empty.

### Lightbox – `inc/lightbox.php`

No JavaScript: each thumbnail opens a native popover (`popovertarget`), and each popover is a CSS scroll-snap carousel starting at that image. Swipe, scroll or use the arrow keys; `::scroll-button` arrows show in Chrome 135+. Images are lazy-loaded.

* `mdme_lightbox()` prints the popovers for a set of images; the game screenshots use it.
* `[gallery]` shortcodes in posts are rendered through it too (`post_gallery` filter), so thumbnails open the lightbox rather than the bare image file. Photos use the `large` size with smooth scaling; screenshots scale with crisp pixels. Galleries set to `link="none"` are left to WordPress.

### Video – `template-parts/partial-game-single.php`, `js/scripts.js`

YouTube videos show as a thumbnail (`i.ytimg.com/vi/<id>/hqdefault.jpg`, cropped to 16:9) with a play arrow. It opens a popover; the player (youtube-nocookie.com, autoplay) is only added when the popover opens and removed when it closes, so nothing loads from YouTube until a video is played and closing stops it. A click anywhere off the player closes it, as do the close button and Esc. Without the script the popover shows a "Watch on YouTube" link. Videos that aren't YouTube keep WordPress's embed. `mdme_youtube_video()` pulls the ID and title from the oEmbed HTML or URL.

### Full-screen cover

Clicking the cover toggles `.full-screen` (`js/scripts.js`). Desktop animates with the existing CSS transition; on phones it morphs with the View Transitions API, falling back to an instant switch (and always instant with reduced motion).


## Search

* `search.php` groups results by platform (Mega Drive, Mega CD, Super 32X, Hardware), then News and Pages, with grey totals by each heading. The showcase banner sits alongside.
* `inc/template-functions.php` returns all results on one page (capped at 300) and also searches the `japanese_title`, `aka`, `euro`, `usa` and `publisher` fields.
* `searchform.php`: in the header the field stays collapsed to the icon until hovered or clicked, then fills its grid cell. No JavaScript.


## Archives, news and pages

* `archive.php` (categories, tags, dates, authors, hardware) uses the same grouped results as search – `template-parts/partial-results.php`.
* `index.php` (Updates) is a list of image, date, title and excerpt; posts (`single.php`, `template-parts/content.php`) and pages use `sass/layout/_article.scss`.
* `poster_landing.php` – the MD001 poster page (photos from the `photos` repeater, then the featured image).
* `404.php` – three random shelves of covers (`js/home-random.js`).
* Birthdays: covers without an image show the platform placeholder at cover proportions, as on the library pages.
* The library's arrow pagination is scoped to `.posts-navigation`, so post navigation and Older / Newer links stay plain text.


## ACF

After pulling, sync the field groups under **Custom Fields → Field Groups → Sync available**:

* **Mega CD** – adds Japanese, EU and US titles, Screenshots and Videos repeaters (old `screenshot1`–`6` / `youtube` fields kept, relabelled "old").
* **32X** – adds Screenshots and Videos repeaters.
* **Hardware** – location changed from `post` to the `hardware` post type.
* **MD001 poster** (new) – `photos` repeater and `buy_link`, on the MD001 poster page template.
