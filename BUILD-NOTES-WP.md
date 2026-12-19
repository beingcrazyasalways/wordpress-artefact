# Build Notes — WordPress Artefact

Internal notes for publishing and defending this repo. Not part of the
theme/plugin packages themselves.

## What was built

- **Theme `atlas-starter`** — `style.css` (theme header + responsive CSS),
  `functions.php`, `header.php`, `footer.php`, `index.php`, `single.php`,
  `page.php`, `404.php`, `comments.php`, `template-parts/content.php`,
  `assets/js/navigation.js`, `LICENSE`.
- **Plugin `atlas-projects`** — `atlas-projects.php` (CPT + taxonomy +
  shortcode + Settings API page), `uninstall.php`,
  `assets/css/atlas-projects.css`, `readme.txt`, `LICENSE`.
- **Preview** — `preview/index.html`, a static self-contained mock of the
  theme front page using the same CSS values as `style.css`, labelled
  in-page as "not a live WordPress install". Placeholder cards use inline
  SVG; zero external assets.

Two files go slightly beyond the original brief, both standard for
shippable packages: `comments.php` (so `comments_template()` uses a real
theme template instead of WordPress's deprecated theme-compat fallback)
and `uninstall.php` (removes the plugin option on delete, multisite-aware;
project posts are deliberately kept).

## Verification performed

**Environment constraint:** the build VM has no PHP binary, so `php -l`
could not be run. Verification was a careful manual syntax review plus
scripted structural checks. Nothing here was run against a live WordPress
install — that is the first thing to do before publishing (see below).

Checks run (Python 3.12 scripts + full read-through of every PHP file):

1. **Balance check** on all 11 PHP files: parentheses, braces and brackets
   balanced after stripping strings/comments — all pass.
2. **Function-name audit:** every function call extracted and checked
   against known WordPress core / PHP builtins. No invented WP functions.
   (`WP_Query`, `WP_Post`, `WP_Customize_Color_Control` class names and
   `selected()`/`checked()` echo-by-default behaviour verified from memory
   of core APIs.)
3. **Security scan:** no `$_GET`/`$_POST`/`$_REQUEST` anywhere in the
   codebase; `ABSPATH` guards present in every PHP file; settings form
   relies on `settings_fields()` nonce + `options.php` handling, with an
   explicit `current_user_can( 'manage_options' )` gate.
4. **Header checks:** theme header (Theme Name, Author, Version 1.0.0,
   License, Text Domain `atlas-starter`) and plugin header (Plugin Name,
   Version 1.0.0, License GPL-2.0-or-later, Text Domain `atlas-projects`)
   verified present.
5. **CSS checks:** brace/paren balance on both stylesheets — pass.
6. **JS checks:** brace/paren balance on `navigation.js` — pass; toggle
   logic read through (aria-expanded sync, Escape close + focus return,
   resize reset, `closest` guard).
7. **Preview checks:** HTML parsed with a tag-balance parser — no unclosed
   or stray tags; zero external URLs, zero `src=` references; the
   "not a live WordPress install" label is present; inline JS mirrors
   `navigation.js`.

Issues found during review and fixed before finalising:

- Hero was nested inside the page container (background would not stretch
  full width) — restructured `index.php` so the hero is full-bleed with
  its own inner container, matching the preview.
- `aria-controls` pointed at the menu `<ul>` id, which does not exist when
  the fallback page menu renders — retargeted to the always-present
  `#site-navigation`.
- `get_search_query()` would have been double-escaped — now
  `get_search_query( false )` + `esc_html()`.
- `bloginfo()` calls replaced with escaped `get_bloginfo()` output.
- Shortcode now normalises non-array `$atts` (WordPress passes `''` when
  no attributes are given); settings sanitizer guards non-array input.
- `instanceof` check parenthesised for clarity; integer outputs cast to
  string before `esc_attr`/`esc_html`.
- Added the standard `.screen-reader-text` utility (the skip link
  referenced it).
- Plugin CSS accent now uses `var(--atlas-accent, #1a56db)` so it follows
  the theme's Customizer colour when Atlas Starter is active and falls
  back cleanly with any other theme.

### Points of uncertainty to confirm on a live install

Flagged honestly rather than guessed:

- **`php -l` and a live run are still owed.** Install both packages on a
  local WordPress (e.g. LocalWP / wp-env), activate, create 3–4 projects,
  place the shortcode, save settings, and click through single/page/404.
  Then run PHPCS with the WordPress standard if available.
- **`readme.txt` says "Tested up to: 6.7"** as a placeholder — bump it to
  the version actually tested locally before publishing.
- **No `screenshot.png`** in the theme (WordPress shows a blank tile in
  Appearance → Themes without one). Add a 1200×900 screenshot of the
  preview/front page before publishing.
- **No translation files.** Text domains and `load_*_textdomain` calls are
  wired, and `/languages` paths are declared, but no `.pot`/`.mo` files
  ship. Generating a `.pot` (WP-CLI `wp i18n make-pot`) is a good
  follow-up commit.
- Template tags like `the_title()` / `the_permalink()` rely on core's own
  filtering rather than explicit `esc_*` calls — that is the standard
  WordPress convention (as in Underscores), but be ready to explain it.
- `has_shortcode` enqueue check inspects the main post content only; a
  shortcode placed in a widget or block template part would not trigger
  the stylesheet. Acceptable for v1; note it if asked.

## Suggested GitHub metadata

**Repo name:** `wordpress-artefact`

**About (description):**
> Atlas Starter theme + Atlas Projects plugin — a public WordPress proof
> artefact (Dec 2026): custom post types, shortcodes, Settings API,
> Customizer, escaped/sanitised/i18n-ready code. Static preview included.

**Topics:** `wordpress`, `wordpress-theme`, `wordpress-plugin`, `php`,
`custom-post-types`, `shortcode`, `portfolio`, `gpl`

**Website field:** the GitHub Pages preview URL once enabled
(`https://beingcrazyasalways.github.io/wordpress-artefact/preview/`).

## Interview talking points

1. **"Escape late, sanitise early — show me where."** Walk the shortcode:
   `count` → `absint` + clamp, `type` → `sanitize_text_field` then
   `sanitize_title` into the tax query; options → a `register_setting`
   sanitize callback that clamps columns to 1–4; Customizer colour →
   `sanitize_hex_color` so invalid CSS can never reach
   `wp_add_inline_style`. Output side: `esc_html`/`esc_url`/`esc_attr`
   everywhere, `wp_kses_post` only where HTML is expected (category/tag
   lists), and no superglobals read at all — the settings form posts to
   `options.php`, so the nonce and capability check are core-handled,
   plus an explicit `current_user_can` gate on the screen.
2. **"Why is the plugin CSS conditional, and what are the trade-offs?"**
   `has_shortcode` on the main post keeps the stylesheet off pages that
   don't use the grid, and `no_found_rows` skips the pagination count
   query. Trade-off: shortcodes in widgets/block parts won't trigger the
   enqueue — a known v1 limit, fixable by enqueuing in the shortcode
   callback itself (styles printed late) or always loading. Good place to
   show performance thinking without over-claiming.
3. **"Theme vs plugin — why is the project grid a plugin?"** Content types
   belong in plugins so switching themes never loses portfolio data; the
   theme only handles presentation. The CPT uses `show_in_rest` for the
   block editor/REST API, activation registers types before flushing
   rewrite rules (order matters), and `uninstall.php` cleans options but
   deliberately preserves project posts. The theme side shows the other
   half: Customizer setting → inline CSS custom property, versioned
   enqueues via `wp_get_theme()->get( 'Version' )`, template parts, and
   an accessible vanilla-JS nav toggle.

**Honest limits to state plainly:**

- Built Dec 2026 as a public demo artefact; client WordPress work
  (NGO site etc.) is private and not in this repo.
- Not yet run on a live WordPress install at build time (no PHP on the
  build VM) — manual syntax review only; live test + PHPCS is the next
  step. (Update this line once the live test is done.)
- Classic theme (not block/FSE): no `theme.json`, block patterns or
  block bindings yet. No WooCommerce integration, no custom blocks, no
  AJAX/REST endpoints of its own beyond the CPT's REST exposure.
- Single settings group, no meta boxes beyond core fields; excerpt and
  featured image carry the card design.

## CV wording this unlocks

Safe to claim once the repo is published (and the live test is done):

- "WordPress Certified Developer (Oct 2024); self-employed WordPress/web
  developer since Nov 2025 — client sites incl. an NGO website."
- "Public proof: Atlas Starter theme + Atlas Projects plugin on GitHub —
  custom post types & taxonomies, shortcodes, Settings API, Customizer,
  i18n-ready, accessibility-conscious (skip link, aria-expanded nav,
  reduced-motion), GPL-licensed."
- Skills line: "WordPress theme & plugin development (PHP, CPTs,
  shortcodes, Settings API, Customizer), HTML/CSS, vanilla JS, SEO-ready
  markup."

Do **not** claim: WordPress.org directory listing, block/FSE theme
development, WooCommerce, or client names/data from private work.
