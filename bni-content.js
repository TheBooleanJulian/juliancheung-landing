/*
 * BNI pages — content that changes over time.
 * Single source for figures, award wording, pricing, contact links and the
 * last-10-customers worksheet used by bni-bio.html and bni-121-discussion.html.
 *
 * How it works: elements with data-fact="key" get their text from `facts`,
 * links with data-contact="key" get their href from `contact` (and are hidden
 * when the value is empty), and the customers table is rendered from
 * `customers`. The HTML keeps the same text as a no-JS fallback, so when you
 * change a value here, also search the two .html files for the old text.
 *
 * VERIFY = still on the "confirm before publishing" list in
 * assets/accurova-bni-two-page-copy.md (editorial notes).
 */
window.BNI = {
  facts: {
    yearsInBusiness: '5+',                 // VERIFY: "5+ years in business" (photography experience figure deliberately not used)
    shoots: '900+',                        // VERIFY: still current?
    reviews: '60+',                        // VERIFY: Google review count
    rating: '5.0',                         // VERIFY: Google rating
    safra: 'SAFRA Creator of the Year 2024 — Top 10 of 70 entries', // confirmed 2026-12-09
    sme500: 'Singapore SME500 Award 2026',                    // VERIFY: official wording
    media: 'Client photographs featured in The Straits Times, Lianhe Zaobao and NUS social media', // matches BNI Connect
    showcase: 'The Asia Business Show 2024'
  },

  // Rates are being reworked (2026-12). Set publish: false to hide the block.
  pricing: {
    publish: true,
    from: 'S$400',
    unit: 'for a 2-hour session',
    note: 'Half-day, full-day and on-site studio packages are quoted to the brief. Rates are being updated, so ask for a current quote.'
  },

  // Leave a value empty ('') to keep that link off the pages.
  contact: {
    website: 'https://www.accurova.com/',
    portfolio: 'https://www.accurova.com/portfolio/',
    contactForm: 'https://www.accurova.com/contact/',
    linkedin: 'https://sg.linkedin.com/in/juliancheungjunyan',
    telegram: 'https://t.me/accurova',
    instagram: 'https://www.instagram.com/accurova/',
    email: '',      // TODO: business email (mailto:...)
    whatsapp: 'https://wa.me/6598566543' // Accurova business WhatsApp; links add a prefilled message saying where they were clicked
  },

  // Last 10 customers. Real, recent jobs only; industry + role is enough when
  // the client should stay anonymous. Example shape (do not publish made-up rows):
  //   { industry: 'Logistics SME', work: 'Staff headshots, on-site', role: 'HR manager' }
  customers: []
};
