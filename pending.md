# Pending — juliancheung-landing

## BNI pages (PR #12, `feature/bni-two-pages` → `dev`)

Pages: [bni-bio.html](bni-bio.html) (`/bni-bio`) and [bni-121-discussion.html](bni-121-discussion.html) (`/bni-121-discussion`).
Most of the items below are edits to [bni-content.js](bni-content.js) only.

### Needs Julian's input
- [ ] Fill in the last 10 customers: `customers` in [bni-content.js](bni-content.js). Industry + type of work + role is enough. The "being compiled" note hides itself once there are rows.
- [ ] Business email and WhatsApp link: `contact.email` / `contact.whatsapp` in [bni-content.js](bni-content.js). They stay hidden until set.
- [ ] Settle the rate card. The pages currently show "from S$400 for a 2-hour session" (`pricing` in [bni-content.js](bni-content.js); set `publish: false` to hide it).
- [ ] Add missing photos to [assets/bni/](assets/bni/) and swap them in for the dashed placeholders in [bni-121-discussion.html](bni-121-discussion.html):
  - [ ] Food & beverage / menu shot (landscape, 1200×800)
  - [ ] Behind the scenes: portable studio set up in a client's office (1200×800)
  - [ ] Event portrait station in use (1200×800)

### Claims to verify (all from the content pack's editorial notes)
- [ ] 5+ years in business, 900+ shoots, 60+ Google reviews at 5.0 (`facts` in [bni-content.js](bni-content.js))
- [ ] Official wording: SAFRA Creator of the Year 2024 (Top 10 of 200) and Singapore SME500 Award 2026. SAFRA is no longer in your BNI Connect accomplishments but still appears in the hero and on the discussion page: keep or remove?
- [ ] Media wording: BNI Connect says *photographs of clients* were featured in The Straits Times, Lianhe Zaobao and NUS social media, but the hero and discussion page say "Featured in The Straits Times and Lianhe Zaobao" (`facts.media` in [bni-content.js](bni-content.js)), which reads as if you were featured
- [ ] Educare4u: current role or career history only? (career timeline in [bni-bio.html](bni-bio.html))

### After merge to `main`
- [ ] Open https://juliancheung.com/bni-121-discussion and https://juliancheung.com/bni-bio and check both load at the clean URLs
- [ ] Share one link in WhatsApp/LinkedIn to check the preview card (`assets/bni/og-bni.jpg`)
