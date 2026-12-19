=== Atlas Projects ===
Contributors: suryanshthakur
Tags: portfolio, custom post type, shortcode, projects
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds a Projects custom post type with a project-type taxonomy and a
[atlas_projects] shortcode grid — a small, standards-compliant portfolio
plugin.

== Description ==

Atlas Projects gives any WordPress site a first-class place for portfolio
work:

* **Projects post type** (`atlas_project`) with title, editor, excerpt,
  featured image and revisions support, exposed to the block editor and
  REST API (`show_in_rest`).
* **Project Types taxonomy** (`project_type`) — hierarchical, like
  categories, so work can be grouped (e.g. Websites, Branding, Apps).
* **Shortcode** `[atlas_projects count="6" type=""]` renders an accessible,
  responsive grid of project cards. `count` is sanitised with `absint()`
  and capped; `type` filters by project-type slug.
* **Settings page** under Settings → Atlas Projects (administrators only):
  grid columns (1–4) and whether excerpts show. Saved through the Settings
  API with a sanitize callback; `settings_fields()` provides the nonce.
* **Performance-conscious**: the grid stylesheet is enqueued only on pages
  that actually contain the shortcode, and the shortcode query uses
  `no_found_rows` since it does not paginate.

All output is escaped (`esc_html`, `esc_url`, `esc_attr`, `wp_kses_post`
where appropriate), all input is sanitised, and every user-facing string is
internationalised under the `atlas-projects` text domain.

== Installation ==

1. Upload the `atlas-projects` folder to `/wp-content/plugins/`, or install
   via Plugins → Add New → Upload Plugin.
2. Activate the plugin through the Plugins menu in WordPress. Activation
   registers the post type and flushes rewrite rules, so `/projects/`
   works immediately.
3. Add projects under Projects → Add New, and group them with Project
   Types.
4. Place `[atlas_projects count="6"]` on any page or post to display the
   grid. Use `type="websites"` (a project-type slug) to filter.
5. Optionally adjust columns and excerpt visibility under
   Settings → Atlas Projects.

== Frequently Asked Questions ==

= How do I show only one category of projects? =

Use the `type` attribute with the project-type slug:
`[atlas_projects count="4" type="websites"]`. The slug is the URL-friendly
name shown under Projects → Project Types.

= Why is my grid showing fewer columns on mobile? =

By design. The stylesheet collapses 3–4 column grids to 2 columns under
900px and to a single column under 560px, regardless of the settings
value, so cards stay readable on phones.

= Does the plugin load its CSS on every page? =

No. The stylesheet is enqueued only when the current post content contains
the `[atlas_projects]` shortcode.

= What happens when I deactivate the plugin? =

Rewrite rules are flushed so `/projects/` routes are removed cleanly.
Your project posts remain in the database and reappear if you reactivate.

== Changelog ==

= 1.0.0 =
* Initial release: `atlas_project` post type, `project_type` taxonomy,
  `[atlas_projects]` shortcode, settings page, conditional stylesheet.
