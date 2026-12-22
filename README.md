<div align="center">

<img src="assets/juliancheung-logo.png" alt="Julian Cheung logo" width="160">

# Julian Cheung — Landing Page

**Personal landing page for Julian Cheung Jun Yan, linking his three ventures in one place.**

![HTML](https://img.shields.io/badge/-HTML-E34F26?logo=html5&logoColor=white)
![CSS](https://img.shields.io/badge/-CSS-1572B6?logo=css3&logoColor=white)
![PHP](https://img.shields.io/badge/-PHP-777BB4?logo=php&logoColor=white)
![License](https://img.shields.io/badge/license-AGPLv3%20%2F%20Commercial-00D4C8.svg)

</div>

---

## What it does

A polished personal landing page for Julian Cheung Jun Yan that brings together his photography, software, education, and BNI networking presence in one place. The site is designed to feel modern and editorial while remaining simple to host and maintain.

## Features

- Modern single-page experience with a cinematic hero section and animated visual treatment
- Hero centerpiece with a tilted, Saturn-ring-style orbit around a portrait photo. Each satellite is a glowing, clickable planet (photography, software, teaching, AI & automation, games, networking) that links to the matching site or section; hovering one pauses the orbit and makes the planet grow and pulse
- Visual, low-text sections: artist/engineer split, ecosystem constellation, five-step method with a case file, filterable project portfolio, venture stat cards, journey timeline, Accurova roadmap, testimonials and contact tiles
- Julian Unified UI design system (cyan/magenta tokens, Chakra Petch / IBM Plex Sans / JetBrains Mono) with dark default and a remembered light-mode toggle
- Clear top navigation with button-style CTAs, including a dedicated BNI profile link
- Two BNI 1-to-1 pages in a shared red/white BNI theme: a **Business Profile** (`/bni-bio`, sent before the meeting: background, career timeline, GAINS, contact spheres, last-10-customers worksheet) and a **Business Discussion** guide (`/bni-121-discussion`, used during it: services with Accurova photos, USPs, customers and partners, referral cues, copyable intro scripts, priorities, objections). Both have a sticky section nav, back-to-top and a print layout
- Branded logo mark used consistently across the main nav, favicon, and BNI subpage header
- WordPress-compatible PHP template for drop-in use as a page template
- Standalone static HTML version for zero-dependency hosting

## Tech Stack

| Layer | Choice |
|---|---|
| Frontend | Single-file HTML + CSS |
| WordPress variant | PHP page template |

## Screenshots

![Landing page with the interactive orbit of ventures around the portrait](docs/screenshots/landing.png)

![Hero photo used on the landing page](assets/hero-julian.png)

## Project Structure

```
juliancheung-landing/
|-- index.html              # Main landing page (single-page site)
|-- landing-style.css       # Stylesheet for template-landing.php (mirrors index.html's inline styles)
|-- bni-bio.html            # BNI Business Profile (/bni-bio)
|-- bni-121-discussion.html # BNI 1-to-1 Business Discussion (/bni-121-discussion)
|-- bni-content.js          # BNI facts, pricing, contact links, last-10-customers rows (edit here)
|-- bni.css / bni.js        # Shared BNI styles and behaviour
|-- template-landing.php    # WordPress page template
`-- assets/                 # Logo, hero photo, and other static images
    |-- juliancheung-logo.png        # original on black (favicon, README)
    |-- juliancheung-logo-dark.png   # transparent, white lettering (dark mode)
    |-- juliancheung-logo-light.png  # transparent, ink lettering (light mode, BNI pages)
    |-- hero-julian.png
    `-- bni/                         # Accurova photos (from accurova.com) used on the BNI pages
```

## Status / Roadmap

- [x] Static landing page ready for publishing
- [x] BNI biography subpage included
- [x] BNI pages split into Business Profile + 1-to-1 Business Discussion
- [ ] BNI pages: fill the last-10-customers worksheet, add business email/WhatsApp, F&B and behind-the-scenes studio photos
- [x] Header CTAs and BNI profile button refined for clearer action
- [x] WordPress PHP template included

## Future Roadmap

- [ ] Open Graph / Twitter card meta tags so links preview properly when shared (LinkedIn, WhatsApp, etc.)
- [ ] `sitemap.xml` and `robots.txt` for search indexing
- [ ] Lighthouse pass for performance/accessibility (contrast, alt text, reduced-motion support for the animated hero)
- [ ] Structured data (`schema.org/Person`) so search engines can surface the ventures directly
- [ ] Lightweight, privacy-respecting analytics (e.g. Plausible/Fathom) to see which venture links get clicked
- [ ] Automated visual regression check (e.g. Percy or a simple Playwright screenshot diff) before publishing changes
- [ ] Basic HTML/CSS lint + link-checker in CI
- [ ] Sync content between `index.html` and `template-landing.php` via a shared data source instead of hand-editing both

## Changelog

Versioned loosely as `major.minor` — major for structural/licensing changes, minor for content or feature additions.

- **v2.7 — 2026-12-09** — Fixed sideways scrolling on narrow phones (360px and below) on the main page and the WordPress stylesheet; BNI pages now show the business email
- **v2.6 — 2026-12-09** — BNI pages: "Make an introduction" now opens WhatsApp instead of Telegram, and every WhatsApp link prefills a message saying which page and button it came from
- **v2.5 — 2026-12-09** — Main page and WordPress template now say *client photos* were featured in The Straits Times and Lianhe Zaobao, matching the BNI pages
- **v2.4 — 2026-12-09** — BNI pages synced with Julian's BNI Connect profile: GAINS, burning desire, key to success, something no one knows, favourite BNI story, previous jobs, top product, top problem solved, ideal referral and trigger, ideal referral partners and the two weekly commercials. SAFRA corrected to Top 10 of 70 entries; media wording now says client photographs were featured
- **v2.3 — 2026-12-09** — Rebuilt `/bni-bio` as the BNI Business Profile and added `/bni-121-discussion` (BNI 1-to-1 Business Discussion) from the two-page content pack. Shared `bni.css`/`bni.js`, changeable facts in `bni-content.js`, real Accurova photos with marked placeholders where photos are missing. The $150/hour rate was replaced with a from-S$400 2-hour starting point. `bni-bio-style.css` removed
- **v2.2 — 2026-12-09** — Transparent logo variants: the nav and ecosystem hub swap between white-lettered (dark) and ink-lettered (light) versions, and the BNI page uses the light one, so the black square is gone
- **v2.1 — 2026-12-09** — Synced the WordPress template (`template-landing.php` + `landing-style.css`) with the v2.0 page; all content is editable in the PHP content block at the top, and the theme needs `assets/hero-julian.png` and `assets/juliancheung-logo.png`
- **v2.0 — 2026-12-09** — Rebuilt the page around Julian's personal profile: a more visual, less wordy layout (ecosystem, method, filterable portfolio, journey, roadmap), clickable glowing hero planets that pulse on hover, and a move to the Julian Unified UI design system with light mode. The PIXEL/FRAME/LOGIC/SPARK framework sections and the FAQ were removed
- **v1.5 — 2026-08-09** — Corrected the origin story timeline with verified career dates (Micron, Educare4u, Accurova's ACRA registration, TheBooleanJulian's ramp-up, BNI Crescendo), and added the branded logo mark to the nav, favicon, and BNI subpage header
- **v1.4 — 2026-07-31** — Added an animated Saturn-ring-style photo orbit to the hero with per-focus icon/label satellites, moved the name to a single-line heading with an oversized faded wordmark behind the orbit, and fixed centering/spacing issues that came with it
- **v1.3 — 2026-07-31** — Switched to a dual AGPLv3 / commercial license
- **v1.2 — 2026-07-31** — Refined header with button-style CTAs and a dedicated BNI profile action
- **v1.1 — 2026-07-30** — Added abstract SVG graphics to hero/photo grid/testimonials, corrected the origin story timeline, linked the BNI bio page, and rebranded the tutoring venture
- **v1.0 — 2026-07-18** — Revamped README with badges and structure; refreshed `index.html`
- **v0.2 — 2026-06-27** — Added the BNI biography sheet as a subpage (`bni-bio.html`)
- **v0.1 — 2026-06-27** — Extracted shared styles into `landing-style.css`, standardized the entry file as `index.html`, initial landing page commit

## Run locally

No build step. Open `index.html` in a browser, or serve the folder:

```bash
python -m http.server 8000    # http://localhost:8000
```

Deploys to Cloudflare Workers static assets with `npx wrangler deploy` (see `wrangler.jsonc`; `.assetsignore` keeps repo files off the site).

<!-- tbj:license:start · managed by tbj-brand — edits inside are overwritten -->
## License

This project is dual licensed.

- **Community Edition** — [GNU Affero General Public License v3 (AGPLv3)](LICENSE). Free to use, modify, and self-host. If you distribute a modified version or run it as a network service, you must make the corresponding source available.
- **Commercial License** — for organisations that want to embed, modify, or distribute this software without AGPLv3's obligations. See [COMMERCIAL-LICENSE.md](COMMERCIAL-LICENSE.md).
<!-- tbj:license:end -->

---

<div align="center">
<sub>Built by <a href="https://github.com/TheBooleanJulian">@TheBooleanJulian</a></sub>
</div>
