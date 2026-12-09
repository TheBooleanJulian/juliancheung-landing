<?php
/**
 * Template Name: Full Page Landing
 *
 * ============================================================
 *  CONTENT — edit everything in this block freely.
 *  The HTML below mirrors index.html; styles live in landing-style.css.
 *
 *  Theme files this template expects (in the active theme's root):
 *    landing-style.css
 *    assets/hero-julian.png
 *    assets/juliancheung-logo-dark.png
 *    assets/juliancheung-logo-light.png
 *
 *  Icons: any 'icon' value is an id from the SVG sprite further down
 *  (camera, code, cap, chip, pad, net, brush, gear, star, moonc, music,
 *  cube, rocket, sparkle, layers, frame, gauge, train, cup, mic, book,
 *  school, target, box, alert, grid, check, arrow, sun, briefcase, insta,
 *  send, pen, trophy, chart, users, compass).
 * ============================================================
 */

// ── HERO ────────────────────────────────────────────────────
$hero_eyebrow  = 'Singapore · NUS Engineering · SME500 2026';
$hero_wordmark = 'Julian Cheung';
$hero_name     = 'Julian Cheung Jun Yan';
$hero_title    = 'The Systems-Oriented Creator';
$hero_roles    = ['Photographer', 'Developer', 'Educator', 'Systems builder', 'Astrophotographer', 'Game maker'];
$hero_cta_primary   = ['label' => 'Message Me',        'href' => '#contact'];
$hero_cta_secondary = ['label' => 'See What I Build',  'href' => '#projects'];
$bni_url = 'https://juliancheung.com/bni-bio.html';

// ── HERO PLANETS (clickable orbit satellites) ───────────────
// 'go' is the small hint shown on hover; 'external' opens a new tab;
// 'filter' pre-selects a portfolio filter (create|biz|auto|play);
// 'magenta' => true marks the one special planet (use for one only).
$planets = [
    ['icon' => 'camera', 'label' => 'Photography',     'go' => 'accurova.com ↗',         'href' => 'https://www.accurova.com', 'external' => true],
    ['icon' => 'code',   'label' => 'Software',        'go' => 'thebooleanjulian.dev ↗', 'href' => 'https://thebooleanjulian.dev', 'external' => true],
    ['icon' => 'cap',    'label' => 'Teaching',        'go' => 'tutoring ↓',             'href' => '#education'],
    ['icon' => 'chip',   'label' => 'AI & Automation', 'go' => 'projects ↓',             'href' => '#projects', 'filter' => 'auto', 'magenta' => true],
    ['icon' => 'pad',    'label' => 'Games',           'go' => 'projects ↓',             'href' => '#projects', 'filter' => 'play'],
    ['icon' => 'net',    'label' => 'Networking',      'go' => 'BNI profile →',          'href' => $bni_url],
];
$orbit_seconds = 32; // one full lap; planets are spaced evenly around it

// ── CRED STRIP ──────────────────────────────────────────────
$cred_items = [
    ['num' => '900+',          'label' => 'Shoots Delivered'],
    ['num' => '5.0 ★',         'label' => 'Google Rating'],
    ['num' => 'SME500',        'label' => 'Singapore Award 2026'],
    ['num' => 'NUS',           'label' => 'BEng Materials Science & Engineering'],
    ['num' => '9+',            'label' => 'Years in Photography'],
    ['num' => '11',            'label' => 'Projects in the Portfolio'],
    ['num' => 'BNI',           'label' => 'Crescendo Member'],
    ['num' => 'Straits Times', 'label' => 'Client Photos Featured'],
    ['num' => 'Lianhe Zaobao', 'label' => 'Client Photos Featured'],
];

// ── WHO I AM: two halves ────────────────────────────────────
$halves_title = 'An Artist and an Engineer';
$halves_sub   = 'Two instincts, one practice. Most of what I make uses both.';
$halves_fuse  = ['label' => "Systems\nThinking", 'note' => 'Turn a recurring problem into a reusable system'];
$halves = [
    'artist' => [
        'icon' => 'brush', 'title' => 'The Artist', 'desc' => 'Aesthetics, storytelling, the decisive moment.',
        'chips' => [['camera','Portraits'], ['users','Events'], ['sparkle','Cosplay'], ['moonc','Astrophotography'], ['music','Vocaloid & Miku'], ['pen','Visual identity']],
    ],
    'engineer' => [
        'icon' => 'gear', 'title' => 'The Engineer', 'desc' => 'Systems, automation, things that hold up in real conditions.',
        'chips' => [['code','Python'], ['chip','AI agents'], ['gear','Automation'], ['layers','Web apps'], ['pad','Godot games'], ['cube','Minecraft automation'], ['rocket','Spaceflight']],
    ],
];

// ── ECOSYSTEM (exactly four nodes) ──────────────────────────
$eco_title = 'One Direction, Four Worlds';
$eco_sub   = 'Separate ventures that share the same tools, skills and infrastructure.';
$eco_ring  = 'Shared infrastructure · automation · assets · marketing · ops';
$eco_hub   = "Creative\ndirection";
$eco_nodes = [
    ['icon' => 'camera', 'title' => 'Creative economy', 'tags' => ['Accurova', 'Photobooth', 'Graphene']],
    ['icon' => 'cap',    'title' => 'Education',        'tags' => ['Educare4u', 'Upteach']],
    ['icon' => 'chip',   'title' => 'Technology',       'tags' => ['Cyborg Juliana', 'Bots', 'Web apps']],
    ['icon' => 'pad',    'title' => 'Creative IP',      'tags' => ['Games', 'Music tools']],
];

// ── METHOD ──────────────────────────────────────────────────
$method_title = 'Reliable Beats Ideal';
$method_sub   = "The same five steps, whether it's a shoot, a codebase or a lesson plan.";
$method_steps = [
    ['icon' => 'target', 'title' => 'Define',       'desc' => 'What does success look like?'],
    ['icon' => 'box',    'title' => 'Inventory',    'desc' => 'Gear, skills, budget, infra.'],
    ['icon' => 'alert',  'title' => 'Constrain',    'desc' => 'What could stop it?'],
    ['icon' => 'grid',   'title' => 'Design',       'desc' => 'A system that works within limits.'],
    ['icon' => 'check',  'title' => 'Build & Test', 'desc' => 'Make it real. Make it hold.'],
];
// Case file: a title plus one cell per step, in the same order
$method_case = [
    'title' => 'ISS transit capture',
    'cells' => ['Catch the station crossing, sharp', 'Nikon D850 · 70–300mm', 'RAW buffer · card write speed', 'Settings the kit can sustain', 'Reliable capture, not theoretical best'],
];

// ── PROJECTS ────────────────────────────────────────────────
// 'cats': any of create | biz | auto | play. 'live' adds a Live badge.
// 'href' makes the tile a link (opens in a new tab).
$projects_title = "Things I'm Building";
$projects_sub   = 'Tools and systems that help people create, manage or experience something.';
$project_filters = ['all' => 'All', 'create' => 'Create', 'biz' => 'Business', 'auto' => 'Automate', 'play' => 'Play'];
$projects = [
    ['icon' => 'camera', 'name' => 'Accurova',       'desc' => 'Portrait, product and event photography.',  'tag' => 'Photography',     'cats' => 'create biz', 'live' => true, 'href' => 'https://www.accurova.com'],
    ['icon' => 'layers', 'name' => 'Graphene',       'desc' => 'Layer-based design editor in the browser.',  'tag' => 'Creative app',    'cats' => 'create biz', 'live' => true, 'href' => 'https://graphene.accurova.com'],
    ['icon' => 'frame',  'name' => 'Photobooth',     'desc' => 'Digital souvenirs for visitors and events.', 'tag' => 'Tourism tech',    'cats' => 'create biz'],
    ['icon' => 'gauge',  'name' => 'LumaMeter',      'desc' => 'Light measurement for photographers.',       'tag' => 'Photo · software','cats' => 'create auto'],
    ['icon' => 'chip',   'name' => 'Cyborg Juliana', 'desc' => 'AI-agent and automation infrastructure.',    'tag' => 'AI · infra',      'cats' => 'auto'],
    ['icon' => 'school', 'name' => 'Educare4u',      'desc' => 'Tutoring for international students.',       'tag' => 'Education',       'cats' => 'biz'],
    ['icon' => 'book',   'name' => 'Upteach',        'desc' => 'A platform for tutors.',                     'tag' => 'EdTech',          'cats' => 'biz auto'],
    ['icon' => 'rocket', 'name' => 'No Safe Orbit',  'desc' => 'Engineering-first hard sci-fi game.',        'tag' => 'Godot',           'cats' => 'play'],
    ['icon' => 'train',  'name' => 'StationMasta',   'desc' => 'Management simulation.',                     'tag' => 'Game',            'cats' => 'play'],
    ['icon' => 'cup',    'name' => 'Lim Kopi Lah',   'desc' => 'Idle F&B management game.',                  'tag' => 'Game',            'cats' => 'play'],
    ['icon' => 'mic',    'name' => 'SeeYourVoice',   'desc' => 'See your voice mapped onto a keyboard.',     'tag' => 'Music · voice',   'cats' => 'play auto', 'live' => true],
    ['icon' => 'code',   'name' => 'And more…',      'desc' => 'Bots, pipelines and tools at TheBooleanJulian.', 'tag' => 'thebooleanjulian.dev', 'cats' => 'auto create biz play', 'href' => 'https://thebooleanjulian.dev'],
];

// ── VENTURES ────────────────────────────────────────────────
// 'id' is the anchor (the Teaching planet links to #education).
$ventures_title = 'Where the Work Ships';
$ventures = [
    [
        'id' => 'photography', 'icon' => 'camera', 'name' => 'Accurova', 'kicker' => 'Photography & media',
        'stats' => [['900+','Shoots'], ['5.0★','Google rating'], ['9+','Years'], ['678k','Maps views']],
        'media' => [['trophy','SME500 2026'], ['','Client photos: Straits Times'], ['','Client photos: Lianhe Zaobao'], ['','Asia Business Show']],
        'chips' => ['Portraits', 'Products', 'Events', 'Cosplay', 'Astro'],
        'cta'   => ['label' => 'Visit Accurova', 'href' => 'https://www.accurova.com', 'external' => true],
    ],
    [
        'id' => 'software', 'icon' => 'code', 'name' => 'TheBooleanJulian', 'kicker' => 'Software & automation',
        'stats' => [['Python','First, always'], ['AI','Agents & pipelines'], ['Bots','Telegram fleet'], ['Edge','Cloudflare Workers']],
        'media' => [],
        'chips' => ['Telegram bots', 'AI workflows', 'Web apps', 'Business automation'],
        'cta'   => ['label' => 'Visit TheBooleanJulian', 'href' => 'https://thebooleanjulian.dev', 'external' => true],
    ],
    [
        'id' => 'education', 'icon' => 'cap', 'name' => 'Tutoring', 'kicker' => 'Educare4u · Upteach',
        'stats' => [['Pri–Sec','Levels'], ['2023','Teaching since'], ['1:1','& centre classes'], ['AI','Lesson planning']],
        'media' => [],
        'chips' => ['Maths', 'Science', 'English', 'AEIS', 'CAT4', 'O-Level Physics & Chem'],
        'cta'   => ['label' => 'Ask About Lessons', 'href' => '#contact'],
    ],
];

// ── JOURNEY ─────────────────────────────────────────────────
$journey_title = 'From Hobby to Ecosystem';
$journey = [
    ['icon' => 'camera',    'year' => '2017', 'text' => 'Picks up a camera'],
    ['icon' => 'gear',      'year' => '2018', 'text' => 'NUS Materials Science & Engineering'],
    ['icon' => 'briefcase', 'year' => '2021', 'text' => 'First paying client'],
    ['icon' => 'chip',      'year' => '2022', 'text' => 'Engineer at Micron'],
    ['icon' => 'cap',       'year' => '2023', 'text' => 'Tutoring, then Educare4u'],
    ['icon' => 'star',      'year' => '2024', 'text' => 'Accurova registered'],
    ['icon' => 'code',      'year' => '2025', 'text' => 'A breakup, turned into TheBooleanJulian'],
    ['icon' => 'trophy',    'year' => '2026', 'text' => 'SME500 · BNI Crescendo'],
];

// ── ROAD AHEAD ──────────────────────────────────────────────
$road_title = 'Building Accurova to Last';
$road_sub   = 'From taking every photo myself to running a studio that runs well.';
$road = [
    ['icon' => 'chart',   'title' => 'Establish', 'items' => ['Consistent bookings', 'Stronger marketing', 'Standard delivery']],
    ['icon' => 'school',  'title' => 'Studio',    'items' => ['A dedicated space', 'Studio rental', 'Repeatable post-production']],
    ['icon' => 'users',   'title' => 'Team',      'items' => ['A small crew', 'Shared marketing & admin', 'Shared editing']],
    ['icon' => 'compass', 'title' => 'Direct',    'items' => ['Lead the vision', 'Build new products', 'More creative work']],
];

// ── TESTIMONIALS ────────────────────────────────────────────
$testimonials = [
    ['quote' => 'Even with his affordable rates, he constantly upgrades his equipment and researches advanced techniques. Highly recommended.', 'initials' => 'WQ', 'name' => 'Wah Qi Le', 'role' => 'Wahsoshiok'],
    ['quote' => 'Great communication, super easy to work with. Perhaps because he does tutoring — very good at explaining things too!', 'initials' => 'BB', 'name' => 'Babbit', 'role' => 'Cosplayer'],
    ['quote' => 'The photos turned out so beautiful we want to print and frame them.', 'initials' => 'N', 'name' => 'Nilima', 'role' => 'Maternity client'],
];

// ── CONTACT ─────────────────────────────────────────────────
$contact_title = "Let's Build Something\nThat Works";
$contact_sub   = 'Photos that communicate, systems that scale, or lessons that finally click.';
$contact_cta_primary   = ['label' => 'Book a Discovery Call', 'href' => 'https://www.accurova.com/contact/'];
$contact_cta_secondary = ['label' => 'View Portfolio',        'href' => 'https://www.accurova.com'];
$contact_links = [
    ['icon' => 'camera',    'label' => 'Accurova',         'hint' => 'accurova.com',          'href' => 'https://www.accurova.com'],
    ['icon' => 'code',      'label' => 'TheBooleanJulian', 'hint' => 'thebooleanjulian.dev',  'href' => 'https://thebooleanjulian.dev'],
    ['icon' => 'briefcase', 'label' => 'LinkedIn',         'hint' => 'juliancheungjunyan',    'href' => 'https://sg.linkedin.com/in/juliancheungjunyan'],
    ['icon' => 'net',       'label' => 'BNI Profile',      'hint' => 'Crescendo chapter',     'href' => $bni_url],
    ['icon' => 'insta',     'label' => 'Instagram',        'hint' => '@accurova',             'href' => 'https://www.instagram.com/accurova/'],
    ['icon' => 'insta',     'label' => 'Personal',         'hint' => '@cyan39miku',           'href' => 'https://www.instagram.com/cyan39miku'],
    ['icon' => 'send',      'label' => 'Telegram',         'hint' => 't.me/accurova',         'href' => 'https://t.me/accurova'],
    ['icon' => 'pen',       'label' => 'Medium',           'hint' => 'accurova.medium.com',   'href' => 'https://accurova.medium.com'],
];

// ── FOOTER ──────────────────────────────────────────────────
$footer_copy  = '© 2026 · The Systems-Oriented Creator';
$footer_links = [
    ['label' => 'Accurova',         'href' => 'https://www.accurova.com'],
    ['label' => 'TheBooleanJulian', 'href' => 'https://thebooleanjulian.dev'],
    ['label' => 'LinkedIn',         'href' => 'https://sg.linkedin.com/in/juliancheungjunyan'],
];

/* ============================================================
 *  END OF CONTENT — markup below.
 * ============================================================ */

/** Inline SVG icon from the sprite. */
function jc_icon($id, $class = 'i') {
    return '<svg class="' . esc_attr($class) . '"><use href="#i-' . esc_attr($id) . '"/></svg>';
}
/** Escaped text with \n turned into <br>. */
function jc_lines($text) {
    return implode('<br>', array_map('esc_html', explode("\n", $text)));
}
/** target/rel attributes for links that leave the page. */
function jc_ext($href) {
    return preg_match('#^https?://#', $href) ? ' target="_blank" rel="noopener"' : '';
}
$logo_dark  = get_theme_file_uri('assets/juliancheung-logo-dark.png');
$logo_light = get_theme_file_uri('assets/juliancheung-logo-light.png');
$hero_img = get_theme_file_uri('assets/hero-julian.png');
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo esc_html($hero_name); ?> — Photographer · Developer · Educator</title>
<script>
// Theme: follow prefers-color-scheme first, then remember the visitor's choice.
(function(){var t=null;try{t=localStorage.getItem('theme')}catch(e){}if(t==='dark'||t==='light')document.documentElement.dataset.theme=t;})();
</script>
<?php wp_head(); ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=IBM+Plex+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<?php // landing-style.css must sit in the active theme's root directory ?>
<link rel="stylesheet" href="<?php echo esc_url(get_theme_file_uri('landing-style.css')); ?>">
</head>
<body>

<!-- Icon sprite -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="i-camera" viewBox="0 0 24 24"><path d="M3 8h4l2-3h6l2 3h4v11H3z"/><circle cx="12" cy="13.5" r="3.4"/></symbol>
  <symbol id="i-code" viewBox="0 0 24 24"><path d="M8 7l-5 5 5 5M16 7l5 5-5 5M14 4l-4 16"/></symbol>
  <symbol id="i-cap" viewBox="0 0 24 24"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c2.5 2 9.5 2 12 0v-5M22 9v5"/></symbol>
  <symbol id="i-chip" viewBox="0 0 24 24"><rect x="6" y="6" width="12" height="12" rx="2"/><circle cx="12" cy="12" r="2.2"/><path d="M9 2v4M15 2v4M9 18v4M15 18v4M2 9h4M2 15h4M18 9h4M18 15h4"/></symbol>
  <symbol id="i-pad" viewBox="0 0 24 24"><path d="M6.5 8h11a4 4 0 0 1 3.9 4.9l-.9 3.6a2.4 2.4 0 0 1-4.1 1L14 15h-4l-2.4 2.5a2.4 2.4 0 0 1-4.1-1l-.9-3.6A4 4 0 0 1 6.5 8z"/><path d="M8 10.5v3M6.5 12h3"/><circle cx="15.5" cy="11" r=".6"/><circle cx="17" cy="13" r=".6"/></symbol>
  <symbol id="i-net" viewBox="0 0 24 24"><circle cx="5" cy="12" r="2.5"/><circle cx="19" cy="5.5" r="2.5"/><circle cx="19" cy="18.5" r="2.5"/><path d="M7.3 11l9.4-4.3M7.3 13l9.4 4.3"/></symbol>
  <symbol id="i-brush" viewBox="0 0 24 24"><path d="M14 4l6 6-8.5 8.5a3 3 0 0 1-2 .9L5 19.6l.2-4.5a3 3 0 0 1 .9-2z"/><path d="M12 6l6 6"/></symbol>
  <symbol id="i-gear" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M2 12h3M19 12h3M4.9 19.1L7 17M17 7l2.1-2.1"/></symbol>
  <symbol id="i-star" viewBox="0 0 24 24"><path d="M12 3l2.6 5.6 6 .7-4.5 4.1 1.2 6L12 16.4 6.7 19.4l1.2-6L3.4 9.3l6-.7z"/></symbol>
  <symbol id="i-moonc" viewBox="0 0 24 24"><path d="M20 14.5A8 8 0 1 1 9.5 4a6.4 6.4 0 0 0 10.5 10.5z"/></symbol>
  <symbol id="i-music" viewBox="0 0 24 24"><path d="M9 18V5l11-2v13"/><circle cx="6.5" cy="18" r="2.5"/><circle cx="17.5" cy="16" r="2.5"/></symbol>
  <symbol id="i-cube" viewBox="0 0 24 24"><path d="M12 2l9 5v10l-9 5-9-5V7z"/><path d="M3 7l9 5 9-5M12 12v10"/></symbol>
  <symbol id="i-rocket" viewBox="0 0 24 24"><path d="M5 15c-1.5 1.5-2 5-2 5s3.5-.5 5-2"/><path d="M9 15l-3-3c2-6 7-9 14-9 0 7-3 12-9 14z"/><circle cx="14.5" cy="9.5" r="1.5"/></symbol>
  <symbol id="i-sparkle" viewBox="0 0 24 24"><path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5L18 18M6 18l2.5-2.5M15.5 8.5L18 6"/></symbol>
  <symbol id="i-layers" viewBox="0 0 24 24"><path d="M12 3l9 5-9 5-9-5z"/><path d="M3 13l9 5 9-5"/></symbol>
  <symbol id="i-frame" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 9"/></symbol>
  <symbol id="i-gauge" viewBox="0 0 24 24"><path d="M4 18a8 8 0 1 1 16 0"/><path d="M12 18l4-6"/></symbol>
  <symbol id="i-train" viewBox="0 0 24 24"><rect x="5" y="3" width="14" height="14" rx="3"/><path d="M5 11h14M8 21l2-4M16 21l-2-4"/><circle cx="9" cy="14" r=".7"/><circle cx="15" cy="14" r=".7"/></symbol>
  <symbol id="i-cup" viewBox="0 0 24 24"><path d="M4 9h13v5a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5z"/><path d="M17 11h2a2 2 0 0 1 0 4h-2M8 3c0 2 2 2 2 4M12 3c0 2 2 2 2 4"/></symbol>
  <symbol id="i-mic" viewBox="0 0 24 24"><rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0 0 14 0M12 18v3"/></symbol>
  <symbol id="i-book" viewBox="0 0 24 24"><path d="M4 5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2z"/><path d="M4 19V5M8 7h7"/></symbol>
  <symbol id="i-school" viewBox="0 0 24 24"><path d="M3 21h18M5 21V10l7-5 7 5v11"/><rect x="10" y="14" width="4" height="7"/></symbol>
  <symbol id="i-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5"/></symbol>
  <symbol id="i-box" viewBox="0 0 24 24"><path d="M3 7l9-4 9 4v10l-9 4-9-4z"/><path d="M3 7l9 4 9-4M12 11v10"/></symbol>
  <symbol id="i-alert" viewBox="0 0 24 24"><path d="M12 3l10 18H2z"/><path d="M12 10v5M12 18v.5"/></symbol>
  <symbol id="i-grid" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 17.5h7M17.5 14v7"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.7 2.7L16 9.5"/></symbol>
  <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M7 17L17 7M8 7h9v9"/></symbol>
  <symbol id="i-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></symbol>
  <symbol id="i-briefcase" viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M3 13h18"/></symbol>
  <symbol id="i-insta" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8"/></symbol>
  <symbol id="i-send" viewBox="0 0 24 24"><path d="M21 3L3 10.5l7 2.5 2.5 7z"/><path d="M10 13l11-10"/></symbol>
  <symbol id="i-pen" viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16z"/><path d="M13.5 6.5l4 4"/></symbol>
  <symbol id="i-trophy" viewBox="0 0 24 24"><path d="M8 4h8v5a4 4 0 0 1-8 0z"/><path d="M8 6H4a3 3 0 0 0 4 4M16 6h4a3 3 0 0 1-4 4M12 13v4M8 21h8M9 17h6v4H9z"/></symbol>
  <symbol id="i-chart" viewBox="0 0 24 24"><path d="M3 20h18M6 16v-4M11 16V8M16 16v-6M21 4l-5 4-5-2-5 4"/></symbol>
  <symbol id="i-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><circle cx="17" cy="9" r="2.5"/><path d="M16 14.5a5 5 0 0 1 6 5"/></symbol>
  <symbol id="i-compass" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M15.5 8.5l-2 5-5 2 2-5z"/></symbol>
</svg>

<!-- ═══════════ NAV ═══════════ -->
<nav>
  <a href="#hero" aria-label="Home"><img src="<?php echo esc_url($logo_dark); ?>" alt="<?php echo esc_attr($hero_wordmark); ?>" class="nwm-logo logo-dark"><img src="<?php echo esc_url($logo_light); ?>" alt="<?php echo esc_attr($hero_wordmark); ?>" class="nwm-logo logo-light"></a>
  <div class="nlinks">
    <a href="#ecosystem" class="nl">Ecosystem</a>
    <a href="#method" class="nl">Method</a>
    <a href="#projects" class="nl">Projects</a>
    <a href="#ventures" class="nl">Ventures</a>
    <a href="#journey" class="nl">Journey</a>
    <a href="<?php echo esc_url($bni_url); ?>" class="nl">BNI Profile</a>
  </div>
  <div class="nright">
    <button class="theme-btn" type="button" id="theme-btn" aria-label="Switch light or dark theme">
      <?php echo jc_icon('sun', 'i sun') . jc_icon('moonc', 'i moon'); ?>
    </button>
    <a href="#contact" class="btn btn--primary btn--sm">Message Me</a>
  </div>
</nav>

<!-- ═══════════ HERO ═══════════ -->
<section id="hero">
  <div class="hgrid"></div>
  <div class="hname" aria-hidden="true"><?php echo esc_html($hero_wordmark); ?></div>
  <div class="hc">
    <div class="hey"><?php echo esc_html($hero_eyebrow); ?></div>
    <div class="horbit">
      <div class="orbit-ellipse"></div>
      <div class="horbit-photo"><img src="<?php echo esc_url($hero_img); ?>" alt="<?php echo esc_attr($hero_name); ?>" loading="eager" onerror="this.remove()"></div>
      <?php $n = max(1, count($planets)); foreach ($planets as $i => $p):
        $delay = $i === 0 ? '0s' : '-' . round($orbit_seconds * $i / $n, 3) . 's';
        $cls = 'horbit-sat' . (!empty($p['magenta']) ? ' mag' : '');
        $ext = !empty($p['external']) ? ' target="_blank" rel="noopener"' : '';
        $flt = !empty($p['filter']) ? ' data-filter="' . esc_attr($p['filter']) . '"' : ''; ?>
      <a class="<?php echo esc_attr($cls); ?>" style="--d:<?php echo esc_attr($delay); ?>;animation-duration:<?php echo (int) $orbit_seconds; ?>s" href="<?php echo esc_url($p['href']); ?>"<?php echo $ext . $flt; ?>>
        <span class="orb"><?php echo jc_icon($p['icon']); ?></span>
        <span><span class="hs-label"><?php echo esc_html($p['label']); ?></span><span class="hs-go"><?php echo esc_html($p['go']); ?></span></span>
      </a>
      <?php endforeach; ?>
    </div>
    <div class="hhint">Hover a planet · click to jump in</div>
    <div class="hline signal"></div>
    <h1 class="htitle"><?php echo esc_html($hero_title); ?></h1>
    <div class="hroles"><span><?php echo esc_html($hero_name); ?> ·</span> <span id="role-text"><?php echo esc_html($hero_roles[0]); ?></span></div>
    <div class="hbtns">
      <a href="<?php echo esc_url($hero_cta_primary['href']); ?>" class="btn btn--primary"><?php echo esc_html($hero_cta_primary['label']); ?></a>
      <a href="<?php echo esc_url($hero_cta_secondary['href']); ?>" class="btn"><?php echo esc_html($hero_cta_secondary['label']); ?></a>
    </div>
  </div>
</section>

<!-- ═══════════ CRED STRIP ═══════════ -->
<div id="cred" aria-label="Highlights">
  <div class="mtrack">
    <?php for ($loop = 0; $loop < 2; $loop++): foreach ($cred_items as $c): ?>
    <div class="ci"<?php echo $loop ? ' aria-hidden="true"' : ''; ?>><span class="n"><?php echo esc_html($c['num']); ?></span> <?php echo esc_html($c['label']); ?></div>
    <?php endforeach; endfor; ?>
  </div>
</div>

<!-- ═══════════ TWO HALVES ═══════════ -->
<section id="halves">
  <div class="sec">
    <div class="center fi">
      <div class="slbl">Who I Am</div>
      <h2 class="stit"><?php echo esc_html($halves_title); ?></h2>
      <p class="ssub"><?php echo esc_html($halves_sub); ?></p>
    </div>
    <div class="halves">
      <?php foreach (['artist', 'fuse', 'engineer'] as $slot):
        if ($slot === 'fuse'): ?>
      <div class="fuse fi">
        <div class="fuse-ring"><span><?php echo jc_lines($halves_fuse['label']); ?></span></div>
        <small><?php echo esc_html($halves_fuse['note']); ?></small>
      </div>
      <?php else: $h = $halves[$slot]; ?>
      <div class="half fi">
        <h3><?php echo jc_icon($h['icon']) . esc_html($h['title']); ?></h3>
        <p><?php echo esc_html($h['desc']); ?></p>
        <div class="chips">
          <?php foreach ($h['chips'] as $chip): ?><span class="chip"><?php echo jc_icon($chip[0]) . esc_html($chip[1]); ?></span><?php endforeach; ?>
        </div>
      </div>
      <?php endif; endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════ ECOSYSTEM ═══════════ -->
<section id="ecosystem" class="band">
  <div class="sec">
    <div class="center fi">
      <div class="slbl">The Ecosystem</div>
      <h2 class="stit"><?php echo esc_html($eco_title); ?></h2>
      <p class="ssub"><?php echo esc_html($eco_sub); ?></p>
    </div>
    <div class="eco fi">
      <div class="eco-ring"><span class="eco-ring-label"><?php echo esc_html($eco_ring); ?></span></div>
      <svg class="lines" viewBox="0 0 900 520" preserveAspectRatio="none" aria-hidden="true">
        <g stroke="var(--line-strong)" stroke-width="1" stroke-dasharray="3 6">
          <line x1="450" y1="260" x2="140" y2="90"/><line x1="450" y1="260" x2="760" y2="90"/>
          <line x1="450" y1="260" x2="140" y2="400"/><line x1="450" y1="260" x2="760" y2="400"/>
        </g>
      </svg>
      <div class="hub"><img class="logo-dark" src="<?php echo esc_url($logo_dark); ?>" alt=""><img class="logo-light" src="<?php echo esc_url($logo_light); ?>" alt=""><span><?php echo jc_lines($eco_hub); ?></span></div>
      <?php foreach (array_slice($eco_nodes, 0, 4) as $i => $node): ?>
      <div class="node n<?php echo $i + 1; ?>">
        <div class="node-h"><span class="ic"><?php echo jc_icon($node['icon']); ?></span><?php echo esc_html($node['title']); ?></div>
        <div class="chips"><?php foreach ($node['tags'] as $t): ?><span class="tag"><?php echo esc_html($t); ?></span><?php endforeach; ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════ METHOD ═══════════ -->
<section id="method">
  <div class="sec">
    <div class="center fi">
      <div class="slbl">How I Solve Problems</div>
      <h2 class="stit"><?php echo esc_html($method_title); ?></h2>
      <p class="ssub"><?php echo esc_html($method_sub); ?></p>
    </div>
    <div class="pipe">
      <?php foreach ($method_steps as $i => $s): ?>
      <div class="step fi"><div class="step-ic"><?php echo jc_icon($s['icon']); ?></div><div><div class="step-n"><?php echo sprintf('%02d', $i + 1); ?></div><div class="step-t"><?php echo esc_html($s['title']); ?></div><div class="step-d"><?php echo esc_html($s['desc']); ?></div></div></div>
      <?php endforeach; ?>
    </div>
    <div class="case fi">
      <div><small>Case file</small><?php echo esc_html($method_case['title']); ?></div>
      <?php foreach ($method_case['cells'] as $cell): ?><div><?php echo esc_html($cell); ?></div><?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════ PROJECTS ═══════════ -->
<section id="projects" class="band">
  <div class="sec">
    <div class="center fi">
      <div class="slbl">The Portfolio</div>
      <h2 class="stit"><?php echo esc_html($projects_title); ?></h2>
      <p class="ssub"><?php echo esc_html($projects_sub); ?></p>
    </div>
    <div class="filters fi" role="group" aria-label="Filter projects">
      <?php foreach ($project_filters as $key => $label): ?>
      <button class="fbtn" type="button" data-f="<?php echo esc_attr($key); ?>" aria-pressed="<?php echo $key === 'all' ? 'true' : 'false'; ?>"><?php echo esc_html($label); ?></button>
      <?php endforeach; ?>
    </div>
    <div class="pgrid fi">
      <?php foreach ($projects as $pr):
        $tag = !empty($pr['href']) ? 'a' : 'div';
        $attrs = !empty($pr['href']) ? ' href="' . esc_url($pr['href']) . '" target="_blank" rel="noopener"' : ''; ?>
      <<?php echo $tag; ?> class="proj" data-cat="<?php echo esc_attr($pr['cats']); ?>"<?php echo $attrs; ?>>
        <?php if (!empty($pr['href'])) echo jc_icon('arrow', 'i arr'); ?>
        <div class="proj-ic"><?php echo jc_icon($pr['icon']); ?></div>
        <div class="proj-n"><?php echo esc_html($pr['name']); ?></div><div class="proj-d"><?php echo esc_html($pr['desc']); ?></div>
        <div class="proj-f"><?php if (!empty($pr['live'])): ?><span class="tag live">Live</span><?php endif; ?><span class="tag"><?php echo esc_html($pr['tag']); ?></span></div>
      </<?php echo $tag; ?>>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════ VENTURES ═══════════ -->
<section id="ventures">
  <div class="sec">
    <div class="center fi">
      <div class="slbl">Three Ventures</div>
      <h2 class="stit"><?php echo esc_html($ventures_title); ?></h2>
    </div>
    <div class="vgrid">
      <?php foreach ($ventures as $v): ?>
      <div class="vc fi" id="<?php echo esc_attr($v['id']); ?>">
        <div class="vc-h"><div class="vc-ic"><?php echo jc_icon($v['icon']); ?></div><div><div class="vc-n"><?php echo esc_html($v['name']); ?></div><div class="vc-k"><?php echo esc_html($v['kicker']); ?></div></div></div>
        <div class="stats">
          <?php foreach ($v['stats'] as $st): ?><div class="stat"><b><?php echo esc_html($st[0]); ?></b><span><?php echo esc_html($st[1]); ?></span></div><?php endforeach; ?>
        </div>
        <?php if (!empty($v['media'])): ?>
        <div class="media"><?php foreach ($v['media'] as $m): ?><span class="tag"><?php echo ($m[0] ? jc_icon($m[0]) : '') . esc_html($m[1]); ?></span><?php endforeach; ?></div>
        <?php endif; ?>
        <div class="chips"><?php foreach ($v['chips'] as $c): ?><span class="chip"><?php echo esc_html($c); ?></span><?php endforeach; ?></div>
        <a href="<?php echo esc_url($v['cta']['href']); ?>" class="btn"<?php echo !empty($v['cta']['external']) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html($v['cta']['label']) . ' ' . jc_icon('arrow'); ?></a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════ JOURNEY ═══════════ -->
<section id="journey" class="band">
  <div class="sec">
    <div class="center fi">
      <div class="slbl">The Journey</div>
      <h2 class="stit"><?php echo esc_html($journey_title); ?></h2>
    </div>
    <div class="tl fi">
      <?php foreach ($journey as $j): ?>
      <div class="tn"><div class="tn-dot"><?php echo jc_icon($j['icon']); ?></div><div class="tn-y"><?php echo esc_html($j['year']); ?></div><div class="tn-t"><?php echo esc_html($j['text']); ?></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════ ROAD AHEAD ═══════════ -->
<section id="ahead">
  <div class="sec">
    <div class="center fi">
      <div class="slbl">The Road Ahead</div>
      <h2 class="stit"><?php echo esc_html($road_title); ?></h2>
      <p class="ssub"><?php echo esc_html($road_sub); ?></p>
    </div>
    <div class="road">
      <?php $rn = max(1, count($road)); foreach ($road as $i => $r): ?>
      <div class="stage fi" style="--p:<?php echo (int) round(100 * ($i + 1) / $rn); ?>"><div class="stage-n">STAGE <?php echo sprintf('%02d', $i + 1); ?></div><div class="stage-ic"><?php echo jc_icon($r['icon']); ?></div><div class="stage-t"><?php echo esc_html($r['title']); ?></div><ul><?php foreach ($r['items'] as $it): ?><li><?php echo esc_html($it); ?></li><?php endforeach; ?></ul></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════ TESTIMONIALS ═══════════ -->
<section id="testimonials" class="band">
  <div class="sec">
    <div class="center fi">
      <div class="slbl">What Clients Say</div>
      <h2 class="stit">Trusted by Many</h2>
    </div>
    <div class="tgrid">
      <?php foreach ($testimonials as $t): ?>
      <div class="tc fi"><div class="tst" aria-label="5 stars">★★★★★</div><div class="tq">“<?php echo esc_html($t['quote']); ?>”</div><div class="tfoot"><div class="tav"><?php echo esc_html($t['initials']); ?></div><div><div class="tp2"><?php echo esc_html($t['name']); ?></div><div class="tr"><?php echo esc_html($t['role']); ?></div></div></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════ CONTACT ═══════════ -->
<section id="contact">
  <div class="sec center">
    <div class="fi">
      <div class="slbl">Say Hello</div>
      <h2 class="stit"><?php echo jc_lines($contact_title); ?></h2>
      <p class="ssub"><?php echo esc_html($contact_sub); ?></p>
      <div class="hbtns">
        <a href="<?php echo esc_url($contact_cta_primary['href']); ?>" class="btn btn--primary"<?php echo jc_ext($contact_cta_primary['href']); ?>><?php echo esc_html($contact_cta_primary['label']); ?></a>
        <a href="<?php echo esc_url($contact_cta_secondary['href']); ?>" class="btn"<?php echo jc_ext($contact_cta_secondary['href']); ?>><?php echo esc_html($contact_cta_secondary['label']); ?></a>
      </div>
    </div>
    <div class="cgrid fi">
      <?php foreach ($contact_links as $l): ?>
      <a class="cl" href="<?php echo esc_url($l['href']); ?>"<?php echo jc_ext($l['href']); ?>><?php echo jc_icon($l['icon']); ?><b><?php echo esc_html($l['label']); ?></b><small><?php echo esc_html($l['hint']); ?></small></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<footer>
  <div class="f-name"><?php echo esc_html($hero_name); ?></div>
  <div class="f-copy"><?php echo esc_html($footer_copy); ?></div>
  <div class="f-links">
    <?php foreach ($footer_links as $l): ?><a href="<?php echo esc_url($l['href']); ?>"<?php echo jc_ext($l['href']); ?>><?php echo esc_html($l['label']); ?></a><?php endforeach; ?>
  </div>
</footer>

<script>
const roles = <?php echo wp_json_encode(array_values($hero_roles)); ?>;
</script>
<script>
// Theme toggle (dark default; remembers the visitor's choice)
const root = document.documentElement;
document.getElementById('theme-btn').addEventListener('click', () => {
  const current = root.dataset.theme || (matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark');
  const next = current === 'light' ? 'dark' : 'light';
  root.dataset.theme = next;
  try { localStorage.setItem('theme', next); } catch (e) {}
});

// Role cycler
const roleEl = document.getElementById('role-text');
let ri = 0;
if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
  setInterval(() => {
    roleEl.style.opacity = '0';
    setTimeout(() => { ri = (ri + 1) % roles.length; roleEl.textContent = roles[ri]; roleEl.style.opacity = '1'; }, 250);
  }, 2600);
}

// Project filter
const fbtns = document.querySelectorAll('.fbtn');
const projs = document.querySelectorAll('.proj');
function applyFilter(f) {
  fbtns.forEach(b => b.setAttribute('aria-pressed', String(b.dataset.f === f)));
  projs.forEach(p => { p.hidden = f !== 'all' && !p.dataset.cat.split(' ').includes(f); });
}
fbtns.forEach(b => b.addEventListener('click', () => applyFilter(b.dataset.f)));
// Hero planets that point at the portfolio pre-select a filter
document.querySelectorAll('.horbit-sat[data-filter]').forEach(a => a.addEventListener('click', () => applyFilter(a.dataset.filter)));

// Scroll fade-in
const obs = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (!entry.isIntersecting) return;
    const sibs = Array.from(entry.target.parentElement.querySelectorAll(':scope > .fi'));
    setTimeout(() => entry.target.classList.add('vis'), Math.max(0, sibs.indexOf(entry.target)) * 80);
    obs.unobserve(entry.target);
  });
}, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });
document.querySelectorAll('.fi').forEach(el => obs.observe(el));
</script>
<?php wp_footer(); ?>
</body>
</html>
