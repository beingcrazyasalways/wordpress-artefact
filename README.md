# WordPress Artefact — Atlas Starter Theme + Atlas Projects Plugin

A small, working WordPress theme and companion plugin, written to WordPress
coding standards: escaped output, sanitised input, nonces, capability checks,
and internationalised strings throughout.

> **Honest scope.** This repo is a demo artefact built in **December 2026**
> to make my WordPress work public and reviewable. My client WordPress work
> (including an NGO site, as a self-employed WordPress/web developer since
> November 2025) lives in private client installs and can't be published —
> so this repo shows the same skills in the open: theme structure, the Loop,
> Customizer, custom post types, shortcodes, and the Settings API. It
> contains **no client data**; all content in the preview is placeholder.
> I hold a WordPress Certified Developer credential (October 2024) — this
> code is written to be defended line by line in an interview.
>
> — Suryansh Thakur, Delhi, India · [GitHub](https://github.com/beingcrazyasalways)

## Preview

A static, self-contained preview of the theme front page (same CSS values as
`style.css`, no external assets):

- Local: open [`preview/index.html`](preview/index.html) in a browser.
- Once published with GitHub Pages: `https://beingcrazyasalways.github.io/wordpress-artefact/preview/`

> The preview is labelled in-page as a static mock, not a live WordPress
> install.

## What's inside

### Theme — `theme/atlas-starter/`

**Atlas Starter** (v1.0.0, GPL-2.0-or-later): a clean starter theme for
portfolio and small-business sites.

- Proper theme header in `style.css` (name, author, version, license, text
  domain) plus responsive CSS: header/nav, hero, project grid, footer,
  visible focus states, `prefers-reduced-motion` support, mobile breakpoints.
- `functions.php`: theme setup (`title-tag`, `post-thumbnails`, menus,
  `custom-logo`, HTML5 support), enqueues with versioning via
  `wp_get_theme()->get( 'Version' )`, a Customizer **accent colour** setting
  sanitised with `sanitize_hex_color` and applied via `wp_add_inline_style`,
  a footer widget area, and excerpt filters.
- Templates: `header.php` / `footer.php` (`wp_head`/`wp_footer`, skip link,
  `wp_nav_menu` with a page-menu fallback), `index.php` (Loop + posts grid +
  `the_posts_pagination`), `single.php`, `page.php`, `404.php`, and a
  reusable `template-parts/content.php` card.
- `assets/js/navigation.js`: vanilla-JS mobile menu toggle with
  `aria-expanded`, Escape-to-close, and no jQuery dependency.

### Plugin — `plugin/atlas-projects/`

**Atlas Projects** (v1.0.0, GPL-2.0-or-later): portfolio functionality any
theme can use.

- Custom post type **`atlas_project`** (title, editor, excerpt, thumbnail,
  revisions; `show_in_rest` for the block editor/REST API) and hierarchical
  taxonomy **`project_type`**.
- Shortcode **`[atlas_projects count="6" type=""]`** — attributes sanitised
  (`absint`, `sanitize_text_field`, `sanitize_title`), queried with
  `WP_Query`, rendered as an escaped, responsive card grid.
- Settings page under **Settings → Atlas Projects** via the Settings API:
  `register_setting` with a sanitize callback, nonce handled by
  `settings_fields()`, screen gated by `current_user_can( 'manage_options' )`.
  Controls grid columns (1–4) and excerpt visibility.
- Stylesheet enqueued **only** on pages containing the shortcode
  (`has_shortcode` check); activation/deactivation hooks flush rewrite
  rules. WordPress.org-style `readme.txt` included.

## Install

Requirements: WordPress 6.0+, PHP 7.4+.

**Theme**

1. Copy `theme/atlas-starter/` to `wp-content/themes/atlas-starter/`
   (or zip the folder and use Appearance → Themes → Add New → Upload).
2. Activate **Atlas Starter**.
3. Optional: set a logo and accent colour under Appearance → Customize,
   and assign menus under Appearance → Menus.

**Plugin**

1. Copy `plugin/atlas-projects/` to `wp-content/plugins/atlas-projects/`
   (or zip and upload via Plugins → Add New).
2. Activate **Atlas Projects**. Permalinks for `/projects/` work
   immediately (activation flushes rewrite rules).
3. Add projects under **Projects → Add New**, group them with
   **Project Types**, then place `[atlas_projects count="6"]` on a page.
4. Adjust display under **Settings → Atlas Projects**.

## Code-quality notes

- **Escape late, escape everything:** `esc_html`, `esc_url`, `esc_attr`,
  `esc_html__`/`esc_html_e`, and `wp_kses_post` for the few places HTML is
  expected (category/tag lists). Post content itself goes through
  `the_content()`, which applies WordPress's own filtering.
- **Sanitise early:** shortcode attributes, the Customizer colour
  (`sanitize_hex_color`), and plugin options (clamped `absint`, boolean
  coercion) are all sanitised before use or storage. No raw `$_GET`/`$_POST`
  is ever output — the settings form posts to `options.php` and WordPress
  handles the nonce + capability check, with an explicit
  `current_user_can` gate on the settings screen as defence in depth.
- **i18n-ready:** every user-facing string uses the `atlas-starter` /
  `atlas-projects` text domains, with translator comments where a string
  contains a placeholder.
- **Accessibility:** skip link, `aria-expanded` menu toggle, visible focus
  rings, semantic landmarks, `prefers-reduced-motion` handling, and
  descriptive "Read more about %s" links instead of bare "Read more".
- **Performance touches:** versioned enqueues for cache-busting, plugin CSS
  loaded only where the shortcode appears, `no_found_rows` on
  non-paginated queries.

## Folder map

```
wordpress-artefact/
├── README.md                     ← you are here
├── BUILD-NOTES-WP.md             ← verification notes + interview talking points
├── preview/
│   └── index.html                ← static front-page preview (no WP needed)
├── theme/
│   └── atlas-starter/
│       ├── style.css             ← theme header + all theme CSS
│       ├── functions.php         ← setup, enqueues, Customizer, widgets
│       ├── header.php / footer.php
│       ├── index.php / single.php / page.php / 404.php / comments.php
│       ├── template-parts/content.php
│       ├── assets/js/navigation.js
│       └── LICENSE
└── plugin/
    └── atlas-projects/
        ├── atlas-projects.php    ← CPT, taxonomy, shortcode, settings
        ├── uninstall.php         ← removes plugin options on delete
        ├── assets/css/atlas-projects.css
        ├── readme.txt            ← WordPress.org-style readme
        └── LICENSE
```

## License

GPL-2.0-or-later, the same license as WordPress. See the `LICENSE` file in
each package (SPDX identifier + link to the full text at gnu.org).
