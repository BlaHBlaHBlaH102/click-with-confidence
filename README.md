# Click With Confidence — website modernization

A visual and UX modernization of [clickwithconfidence.org](https://clickwithconfidence.org). The content, images, embeds, links, page addresses and file layout of the original site are kept. The redesign changes how the site looks and behaves.

`public_html/` mirrors the original cPanel `public_html/` folder, so it can be uploaded with the cPanel File Manager. There is no build step.

---

## Two display modes, one copy of the content

Every page is written once. A switch in the header changes how that same content is presented:

| | **Interactive** (default) | **Readable** |
|---|---|---|
| For | Partners, donors, judges, media, general visitors | Seniors, and anyone who wants calm, large text |
| Look | Conventional nonprofit layout: utility bar, white header with standard menu, deep-blue page banners, bordered cards | White page, larger high-contrast text, plain stacked blocks, like the original site |
| Motion | Faint particle network in the blue banners, gentle fade-in on scroll, a slight parallax on the home photo, impact numbers that count up, a reading-progress line on Founder's Story | None |
| Menu | Inline on wide screens; a drop-down menu below 1100px | Large buttons that are always visible, also on phones |
| Extras | — | Text size buttons (A / A+ / A++), thick focus outlines, underlined links |

- The visitor's choice is remembered on that device (`localStorage`).
- The display switch is in the blue bar at the top of every page (on phones, next to the logo).
- A link can open a page in a given mode: add `?mode=readable` or `?mode=interactive`. This is useful on printed flyers for seniors, for example `clickwithconfidence.org/?mode=readable`.
- If a visitor's device is set to reduce motion, Interactive mode shows no animation.
- Both modes are responsive from 320 px phones up to wide desktops.

## Fonts

The supplied fonts were converted to compact web fonts (WOFF2, Latin character set) in `public_html/sitepro/fonts/`:

- **Headings:** Helvetica Neue LT Pro. Condensed Black and Extra Black are used for display titles, Heavy Condensed for section headings, Thin for the large impact numbers, and Roman, Medium and Bold for the menu and buttons.
- **Subheadings:** Minion Pro Display (Regular and Italic).
- **Body:** Minion Pro.

> Helvetica Neue LT Pro and Minion Pro are commercial typefaces. Please confirm that CwC's license covers **web** embedding before going live.

## Brand

The palette is `#5CA3FF`, `#1F80FF` and `#004AAD`, with near-black `#0A1A33` and near-white `#F6F9FF`. The logo is the supplied vector version (`gallery/logo-wide.svg`, `gallery/logo-shield.svg`). It is the same artwork as the original `gallery/228645c9c76645c66dec4d938d02c4cf.jpg`, which is still in place.

---

## Deploying through cPanel File Manager

1. **Back up the live site first.** In File Manager, select everything in `public_html`, then choose **Compress** and download the zip.
2. Upload the **contents** of this repo's `public_html/` folder into the server's `public_html/`, and let it overwrite existing files.
   - Include the hidden file `public_html/.htaccess` (turn on *Settings → Show Hidden Files*). It now also compresses text files and caches videos and the PDF. `sitepro/.htaccess` is unchanged.
3. Open the site, then try `/impact`, `/App`, `/privacy-policy` and an address that doesn't exist, which should show the 404 page.

To roll back, restore the backup zip.

> If the site is ever published again from the **Site.pro builder**, the builder will overwrite these page files. From now on, edit content in the page files described below.

### What the upload changes

Everything else in `public_html/` is byte-for-byte identical to the original, including the original files in `gallery/` and `gallery_gen/`, the original CSS and JS bundles, `sitepro/.htaccess` and `web.config`.

| Status | Files |
|---|---|
| **Replaced, same names** | The 12 page files `sitepro/a19….php` and the router `sitepro/index.php` |
| **New** | `sitepro/cwc.inc.php` (shared header and footer), `sitepro/css/cwc.css`, `sitepro/js/cwc.js`, `sitepro/fonts/*.woff2`, `sitepro/gallery/logo-wide.svg`, `sitepro/gallery/logo-shield.svg` |

> **Not in this repo:** Site.pro's internal files `sitepro/data.json`, `sitepro/data.json.lock` and `sitepro/dat/`. They hold the builder's license token and project database, and `.htaccess` already blocks them from the web. The new router doesn't use them. They stay on the server untouched, because uploading doesn't delete files.

### Why the router was replaced

The original `sitepro/index.php` was Site.pro's obfuscated runtime. It contacts Site.pro's licensing service and shows "Website is temporary unavailable" if that license check fails. The new router is a short, readable file at the same path. It sends the same addresses to the same page files, so no URL changes:

| Address | Page file |
|---|---|
| `/` | `a19e61b70f0e00cc22082eb6eb01d897.php` (Home) |
| `/impact` | `a199bbdbb9df01a697e78bf56eba1508.php` |
| `/what-we-do` | `a199bbdbb9df02b8bc6069b318b34b50.php` |
| `/leadership` | `a199bbdbb9df035b666498f507ad85ce.php` |
| `/Founders-Story` | `a19a0e4884d200534b5bac2b002abb46.php` |
| `/presentations` | `a199bbdbb9df043f0f5ce4eb1ecf24f2.php` (Docs & Presentations) |
| `/video-content` | `a199bbdbb9df050f379b945a793a7ba4.php` |
| `/App` | `a199dfef8736007e965d9ae3b77376cf.php` (not in the menu) |
| `/Flyer-Brochure` | `a19bc280d2df009618adcfd21949f7a3.php` (Flyers & Media Kit) |
| `/Extension` | `a19f0c1e5b7a00e4c2d9b8a7f6e5d4c3.php` (Chrome Extension) |
| `/donate` | `a19f3d0a7e5b00c1d9e8f7a6b5c4d3e2.php` (Donate) |
| `/privacy-policy` | `a199bbdbb9df00c39633cbfcbc916828.php` (not in the menu) |
| anything else | `a199bbdbba5a00f7e3efcee9f99665a9.php` (Custom 404 page, with a 404 status) |

The site must sit at the root of `public_html`, as it does today. The original `.htaccess` files hard-code `RewriteBase /`, so a staging copy in a subfolder needs those lines adjusted.

It also serves `/sitemap.xml` from the original `sitepro/sitemap_template`. It redirects differences in letter case, such as `/app` or `/founders-story`, to the original address. It works with both `.htaccess` (Apache) and `web.config` (IIS), and runs on PHP 5.4 through 8.x.

## Editing content

Each page's text is plain HTML inside its page file (see the table above). The menu, the announcement bar, the footer and the cookie notice are in `sitepro/cwc.inc.php`. CSS and JS links carry a file-date version, so edits show up right away even though `.htaccess` tells browsers to cache those files for a year.

## Working locally

```bash
php -S 127.0.0.1:8080 -t public_html tools/dev-router.php
```

`tools/dev-router.php` reproduces the `.htaccess` rewrite rules for PHP's built-in server. It is not uploaded.

### Content check

`tools/verify_content.py` compares every original page with the new one. It checks that each piece of original text, each image, each embed and each link is still present. Run it with the dev server up, passing the path to the original `public_html` backup:

```bash
python3 tools/verify_content.py "/path/to/oldwebsite/public_html"
```

The check compares against the original wording, so it reports the later, deliberate edits: corrected typos in Founder's Story, the sourced statistic on What We Do, and the smaller WebP photos.

---

## Decisions to confirm with CwC

These are the only places where the new site differs from a literal copy of the old pages. Each is easy to reverse.

1. **Menu.** It shows Home, Impact, What We Do, Leadership, Founder's Story, Docs & Presentations, Video Content, Chrome Extension, Flyers & Media Kit and Donate. *App* is not in the menu, but still works at `/App`, like `/privacy-policy`. The footer repeats the menu. *Donate* is a button at the end. With ten items the inline menu needs about 1440 px, so the drop-down menu now starts below that width, and the header runs wider than the page text.
2. **Duplicate home-page blocks left over from the builder.** The old home page had three extra "Who We Are" headings with no text, plus a second copy of the "Our Vision" heading and paragraph. On desktop these sat off-screen. On phones they appeared as repeated headings. Each piece of home-page text now appears once.
3. **A broken slideshow on Docs & Presentations.** One embed's code was cut off on the old page, so visitors saw a stray `src="https://docs.google.com/…"` line instead of a slideshow. When repaired, it shows an "IRS scams" deck that looks the same as the deck right after it. It is kept in the page file, commented out, and is not shown. To show it, move the line out of the comment.
4. **"Video Content & Library" button.** On the old site this button has **no link**, and that is still true. Send the URL it should open.
5. **Two Instagram accounts.** The footer icon links to `instagram.com/clickwithconfidence1`. On the old site, an outer link around the same icon pointed to `instagram.com/clickwithconfidenceorg`, but the icon's own link always took the click. Only the reachable link is kept. Confirm which account is current.
6. **Leadership.** The old slideshow, which showed one person at a time, is now a grid with all six members visible, using the same photos, names and roles. The small thumbnail copies stay in `gallery_gen/` but are no longer used.
7. **Small additions.** The announcement bar now links to Docs & Presentations, since its text points there. Pages without an on-page title got their existing page name as a heading (for example, "Leadership"). Photos got descriptive alt text for screen readers. The supplied vector logo is used for sharper rendering.
8. **Impact spreadsheet.** The embedded "CWC Organization Tracker" Google Sheet was removed from the Impact page because it has contact name, phone and email columns. Removing it from the page does not unpublish it: in the sheet, use *File → Share → Publish to web → Stop publishing*.
9. **Cookie notice.** The text and the Reject and Got it buttons are kept as they were. The site currently loads no analytics (the Site.pro `ga_code` file is empty).
10. **Not included:** the server-managed empty folders `.well-known/` and `cgi-bin/`. Uploading does not delete them. The rest of the cPanel backup (mail, SSL keys, logs) is not part of the website and is not in this repo.

---

## Chrome Extension, Flyers & Media Kit, report reader

- **/Extension** (menu: Chrome Extension) describes the Chrome extension, links to its Chrome Web Store listing and shows its screenshots (`gallery/extension/`) in the same lightbox as the App page.
- **/Flyer-Brochure** (menu: Flyers & Media Kit) shows the Canva media kit, flyer and brochure embeds.
- **Docs & Presentations** has a flip-book reader for the Fraud & Scam Patterns Insights Report (`gallery/CWC Fraud  Scam Patterns Insights Report 2026.pdf`): page-turn animation, thumbnails, a page slider, a page box and a download link. It uses PDF.js (Apache-2.0) and StPageFlip (MIT), self-hosted in `js/vendor/`; the reader code is `js/pdf-viewer.js`. To publish a new report, replace the PDF (same filename, or change `$cwcReportFile` in the page file).
- **Favicon:** `gallery/favicon.svg` (the shield, transparent background).

## Images, search and sharing

- Pages show smaller WebP copies of the photos from `gallery/web/` (the home photo went from 1.1 MB to 64 KB). The originals stay in place. For a new photo, save a WebP about 640-1280 px wide there and point the page file at it.
- `gallery/web/share.jpg` (1200x630) is the picture shown when a page is shared. Each page's title and description are at the top of its page file.
- Canonical links, share cards and the sitemap always use `https://clickwithconfidence.org` on the live domain (`$cwcCanonicalUrl` in `sitepro/index.php`). `robots.txt` points to the sitemap.
- Page files opened directly (`/sitepro/a19....php`) answer 404; they only work through the router.

## "Think you have been scammed?" (home page, `#report-a-scam`)

Links to the National Elder Fraud Hotline (833-372-8311), ReportFraud.ftc.gov and ic3.gov. Check the number and hours once a year at ovc.ojp.gov.

## Donate page (`/donate`)

Every Donate button on the site leads to `/donate`; that page's buttons go to Givebutter. The Givebutter address is `CWC_GIVE_URL` at the top of `sitepro/cwc.inc.php`. The donation panels on Home, Impact, What We Do and Founder's Story come from `cwc_donate_panel()` in the same file. On phones, `js/donate.js` keeps a Donate button at the bottom of the screen while the page's own buttons are out of view.

## Dark mode

A sun/moon button (in the blue bar at the top, and next to the menu button on phones) switches the whole site between light and dark. The site is light by default (the device's dark setting is ignored); once a visitor picks dark, that choice is remembered (`localStorage`, key `cwc-theme`). It works in both Interactive and Readable mode. Colours are theme tokens at the top of `css/cwc.css`; the dark values are in the "Light / dark theme" block. The logo has a dark-page version (`gallery/logo-wide-dark.svg`, `gallery/logo-shield-dark.svg`), and the home intro's particles are the logo's exact shield outline, traced from `gallery/logo-shield.svg` (the `SHIELD` array in `js/cwc.js`).

## Contact form ("bring us to your organization")

The home page has a form (`#contact`) that posts to `/Contact` (`sitepro/a19f1c0e7d3b00a5e4f2c8b6d9a17e30.php`). It emails every request to `viraj.shah.president@clickwithconfidence.org` and `info@clickwithconfidence.org` with PHP `mail()`, From `info@clickwithconfidence.org` and Reply-To the visitor. It has a hidden spam field, a minimum fill time and a limit of 5 requests an hour per connection. The privacy policy's Section 9 describes what the form collects; update it if the fields or handling change. To change the recipients, edit `$cwcMailTo` at the top of that file. Check that mail from the site is delivered (and not filtered as spam) after deploying.

## Video Content carousel

The Video Content page (`/video-content`) shows a swipeable carousel of videos hosted on the site itself (no external links).

- Files live in `public_html/sitepro/gallery/videos/` as `clipN.mp4` (H.264, 9:16) plus a `clipN.jpg` poster.
- To add, remove or rename a video, edit the `$videos` array at the top of the page file `a199bbdbb9df050f379b945a793a7ba4.php`.
- Convert new phone videos (iPhone `.mov` is usually HEVC, which many browsers can't play) with:
  `ffmpeg -i in.mov -vf "scale='min(960,iw)':-2" -c:v libx264 -crf 26 -pix_fmt yuv420p -c:a aac -b:a 96k -movflags +faststart clipN.mp4`
- Videos load only when played (`preload="none"`), so the page stays light.

## Scam Stopper (daily game, home page)

A Minesweeper-style game on the home page (`#scam-stopper`). Each day shows a scam message split into 16 pieces (two columns, eight rows). The player taps a piece and presses **Safe** or **Red flag**. A safe piece shows how many red flags touch it (corners included). Three wrong calls end the game; marking everything wins. Red flags are explained on their tiles, and a "What to do" tip follows each game.

- One game per day per browser (progress and streak in `localStorage` key `cwc-game`); the day changes at local midnight. Game #1 is 2026-11-26 (`start` in `js/scam-stopper-data.js`).
- Games are generated from the content pools in `js/scam-stopper-data.js` with a seeded random generator, so everyone gets the same game on the same day and it never runs out. Games 1-365 (20 scam types, in email, text, voicemail, pop-up and chat form) were checked to be valid and different from each other.
- To add a scam type or a line, edit `TYPES` (or the shared pools `GS` and `GF`) in that file. Each flagged line needs a "why". After editing, check the first year in Node: `node -e "require('./public_html/sitepro/js/scam-stopper-data.js')"` then call `make(n)` for n = 0..364 and make sure every game has 16 tiles, 5-7 red flags and no leftover `{token}` text.
- Game logic and layout: `js/scam-stopper.js`; styles: the "Scam Stopper (daily game)" block in `css/cwc.css`.
