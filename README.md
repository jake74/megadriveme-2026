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


## Game pages (Mega Drive, Mega CD, 32X)

* `single-mega-drive.php`, `single-mega-cd.php` and `single-32x.php` are thin wrappers around `template-parts/partial-game-single.php`.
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

### Screenshot lightbox

No JavaScript: each thumbnail opens a native popover (`popovertarget`), and each popover is a CSS scroll-snap carousel starting at that screenshot. Swipe, scroll or use the arrow keys; `::scroll-button` arrows show in Chrome 135+. Images are lazy-loaded.

### Full-screen cover

Clicking the cover toggles `.full-screen` (`js/scripts.js`). Desktop animates with the existing CSS transition; on phones it morphs with the View Transitions API, falling back to an instant switch (and always instant with reduced motion).


## Search

* `search.php` groups results by platform (Mega Drive, Mega CD, Super 32X, Hardware), then News and Pages, with grey totals by each heading. The showcase banner sits alongside.
* `inc/template-functions.php` returns all results on one page (capped at 300) and also searches the `japanese_title`, `aka`, `euro`, `usa` and `publisher` fields.
* `searchform.php`: in the header the field stays collapsed to the icon until hovered or clicked, then fills its grid cell. No JavaScript.


## ACF

After pulling, sync the field groups under **Custom Fields → Field Groups → Sync available**:

* **Mega CD** – adds Japanese, EU and US titles, Screenshots and Videos repeaters (old `screenshot1`–`6` / `youtube` fields kept, relabelled "old").
* **32X** – adds Screenshots and Videos repeaters.
* **Hardware** – location changed from `post` to the `hardware` post type.
