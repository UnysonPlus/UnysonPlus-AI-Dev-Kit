<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# template-library extension

A browsable catalog of premade page-builder templates — sections, columns and whole pages — that install into the builder's Templates menu ready to drop in. **Active by default:** no (enable it under Extensions).

## Provides

- **In the builder:** the **Templates** tab of the page builder's Library window (since 1.1.13; its own **Template Library** button with a page builder before 1.7.31). **My Templates** is a filter there, with Import beside it. It also lists the site's Global Templates (since 1.1.14; `fw_tpl_lib_global_templates()`: published snippets with `_fw_global_kind` section / column), placed by reference: `{ type: 'global_section', atts: { snippet_id } }` at the root, or a column holding a `snippet` element. While active it hides the builder's native Templates menu.
- **Shortcodes:** none — it feeds premade layouts into the page builder's **Templates** menu (it does not register elements of its own).
- **Admin/UI:** a template catalog (browse + install). Installing a template makes it appear under the builder's Templates menu, ready to insert. Bundled template JSON lives in the extension's `templates/` folder.
- **Starter Sites:** import / export a whole site as one .zip (below).
- **Settings/options:** — (a catalog/install UI, no settings-options tab).
- **Public hooks/filters:** `fw_tpl_lib_catalog_url` (the catalog.json address; point it at a local copy to test a staged library).

## Starter pages and their pictures

- The catalog has **full starter pages** (`kind: "full"`: `starter-cafe`, `starter-business`, `starter-portfolio`) beside
  sections. A full template's `json` is an array of root items (sections); a section template's is one section.
- **Template pictures ship with the template**: in its builder JSON a picture is the relative path `assets/<file>`
  (an image option's `url`, or any string). On install, `fw_tpl_lib__import_assets()` (includes/installer.php) downloads
  each from `<base_url><slug>/assets/<file>`, adds it to the Media Library with `media_handle_sideload()` (titled
  "<Template> template", meta `_fw_tpl_lib_source` = its source URL, so a second install reuses it), and rewrites the
  template to the attachment (url + `attachment_id`) before saving it under uploads. A failed download aborts the
  install with an error naming the file.
- Starter pages use only theme-driven styling (section `variant` alt/dark, button styles, the default Box Presets), so
  they follow Theme Settings colours and fonts.
- Library repo layout: `templates/catalog.json`, `templates/<slug>/<slug>.json` (the `_fw_template_export` envelope),
  `templates/<slug>/thumb.jpg`, `templates/<slug>/assets/*.webp`. Photos are CC0.
- Building a template programmatically: make the items with the AI Assistant's schema (`FW_AI_Schema::validate_items`)
  and wrap them in `{ _fw_template_export: { format_version: 2, kind, builder_type: "page-builder" }, title, json }`.
- Test a staged library locally with the `fw_tpl_lib_catalog_url` filter (point it at a local `catalog.json` whose
  `base_url` is the local folder) and delete the `fw_tpl_lib_catalog` transient.

## Starter Sites (a whole site as one .zip: import / export / undo)

Template Library → **Starter Sites: Import / Export** (`admin.php?page=fw-template-library&tab=starter-sites`,
`manage_options`). Public guide: docs.unysonplus.com `/extensions/template-library/starter-sites`.

| File (`includes/`) | What |
|---|---|
| `class-fw-template-library-package.php` | The format: open + check a .zip, tokens, which Theme Settings travel |
| `class-fw-template-library-export.php` | `new FW_Template_Library_Export( [ title, description, pages: ids, parts: look, header, menus, posts ] )->build()` → `{ id, file, size, counts, warnings }` |
| `class-fw-template-library-import.php` | `::inspect( $id )` (changes nothing), `::run( $id, $choices )` (call until `done`), `::undo( $id )`, `::records()` |
| `class-fw-template-library-starter-page.php` | The screen + AJAX (`fw_starter_export/upload/run/cancel/undo`) |
| `ai-abilities.php` | `starter_site_export`, `starter_site_import` (url → look → job + confirm), `starter_site_undo` |

- **Package = data only.** `manifest.json` (`_unysonplus_package: 1`, `format`, title, version, `requires.extensions`) +
  `pages / posts / look / theme-builder / menus / forms / snippets / records / media .json` (any may be missing) + a flat `media/`.
  Any other entry (a .php, a sub-folder, `..`) refuses the whole file. Read entry by entry, never unpacked.
- **Frame zips travel (1.1.15+):** the Image Sequence's `frames_source/zip/file` and `phone_frames` go into `media/` as
  they are, when `FW_Template_Library_Package::frames_error()` finds only pictures inside (webp / jpg / png / avif, by name and
  first bytes; 600 frames, 8 MB each, 250 MB in all). Checked on export and again on import, where a bad one is left out
  with a warning. A Template Library before 1.1.15 refuses a package that holds one, so state that version with it.
- **Left-out files are reported:** the export result's `warnings` names every file that stays behind because of its type
  (a PDF, any other .zip), is missing or is too large. Read them before publishing a package.
- **Tokens** stand in for whatever differs per site: `{{upk:media:photo.jpg}}`, `{{upk:att:photo.jpg}}` (its id),
  `{{upk:page:about}}`, `{{upk:home}}`, `{{upk:form:x}}`, `{{upk:snippet:x}}`, `{{upk:menu:x}}`, `{{upk:rec:<post type>.<key>}}`
  (a record, below; also used as an array KEY, which `walk()` resolves). A digit (`{{upk1:…}}`) =
  the slashes around it were JSON-escaped. Writing a package by hand: use the same tokens.
- **Elements that are downloads (1.1.16+):** `inspect()` reads every part of the package for tags the site lacks (`missing_elements()`, so older packages work) and returns `elements`; the import step `elements` installs them before any page is added, and only warns when one fails. The exporter notes the extension such an element needs in `requires.extensions`.
- **Import only adds.** Pages / posts / forms / snippets / menus / photos are new posts (meta `_fw_starter_site` = import
  id); only Theme Settings are replaced, key by key, and only when `look` / `header` is chosen. `fresh` also publishes,
  sets the front page, menu places and Theme Builder layouts.
- **Logo / site icon:** settings are written with `fw_set_db_settings_option`, which skips the theme's identity sync
  (it loads only in wp-admin), so `refresh_look()` → `sync_identity()` copies `header_logo` favicon / simple image into
  `site_icon` / `custom_logo` itself, on import and on undo (an id that no longer exists is cleared).
- **Undo** = the record in option `fw_starter_site_imports` (last 10). A page unchanged since is deleted, an edited one
  trashed; a setting changed since is left; a photo used elsewhere is left. Saved after every item, so a half-done import
  undoes too.
- **Not in a package:** `unysonplus_settings_io_exclude_keys` (analytics, scripts, performance, 404, maintenance), form
  recipients and `action_*` integrations, a child theme's CSS/files, uploaded fonts, Kinetic Scene / Lottie / Rive files.
  So a kit's styling belongs in Theme Settings and presets, not in a child theme.
- **Records (1.1.17+):** posts of another extension's type that pages or forms point at by id travel in `records.json`
  (`{ type, key, title, slug, content?, excerpt?, order?, meta }`) and are created first on import (step `create`), so
  the forms and pages resolve to the new ids; undo removes them. An extension registers its type with the filter
  `fw_starter_site_records`: `$types['fw_bookable'] = [ 'extension' => 'bookings', 'meta' => [ '_fw_bookable' ],
  'private' => [ 'notify_email', 'ical_import' ], 'ids' => [ 'bookable' ], 'keyed' => [ 'choose' ], 'sanitize' => callable ]`.
  `ids` = settings holding one id; `keyed` = settings keyed by ids (`{ "17": true }`); `private` = keys inside the meta
  array that stay home; `extension` goes into `requires.extensions` (so the screen offers to turn it on). Only records
  something exported points at are exported. A form built on a page stores its fields as JSON text (`atts.form.json`):
  the exporter decodes it when it names one of those settings. `FW_Template_Library_Package::record_types()` lists them.
- **Data parts (1.1.18+):** an extension's own data that is not one post per id (a whole shop) travels in `data.json` as
  `{ "<part>": <data> }`, registered with the filter `fw_starter_site_parts`: `$parts['shop'] = [ 'extension' => 'shop',
  'label' => …, 'export' => callable( $ctx ), 'import' => callable( $data, $ctx ), 'describe' => callable( $data ),
  'terms' => [ '<shortcode>' => [ '<att>' => '<taxonomy>' ] ] ]`. Export runs only when pages are exported; `$ctx['page']( $id )`
  gives a page's key (or ''), `$ctx['need']( $slug )` adds an extension to `requires.extensions`; media URLs in the data
  are bundled and tokenised like the pages'. `terms` turns those element attributes' term ids into
  `{{upk:term:<taxonomy>.<slug>}}` tokens (resolved by slug on import; a slug not on the site → `''`). `posts` (1.1.19+,
  `[ '<shortcode>' => [ '<att>' => '<post type>' ] ]`) does the same for post ids: `{{upk:post:<type>.<slug>}}`,
  resolved through the `map` the part's import returns (`[ '<type>.<slug in the file>' => new id ]`, so a renamed post
  still matches), else by slug on the site. Import is step
  `data` (after `create`, before `content`); it gets the resolved data and `$ctx['page_id']( $key )`, `$ctx['status']`,
  and returns `[ 'posts' => ids, 'terms' => ids, 'options' => [ name => value before ], 'warnings' => [], 'map' => [] ]`; undo deletes
  the posts and terms and restores each option only if it still holds what the import left. A part whose extension is
  off (or unregistered) is skipped with a note. `FW_Template_Library_Package::data_parts()` lists them. Parts so far: the
  Shop's (`FW_Shop_Starter_Site`, see `shop.md`) and Forms' `forms` part (`FW_Forms_Starter_Site`, Forms 2.1.3+: the form
  currency, see `forms.md`).
- **Hooks:** filter `fw_starter_site_post_types` (post types exported as sample posts; default `post`, `fw-portfolio`);
  action `fw_starter_site_imported` ( $record ).
- **Adding an option that stores an id** (a page, form, menu, snippet) on an element? Teach `clean()` / `element()` in the
  exporter about it, or it will point at the wrong thing on the new site. An id of your extension's own post type:
  register it with `fw_starter_site_records` instead.

## Notes / gotchas

- **Downloaded templates are stored in the uploads folder**, not inside the plugin, so the plugin stays lean.
- Requires the `shortcodes` + `page-builder` extensions (its output is builder trees, so it only makes sense alongside them — both are pulled in when it's activated).
- Related but distinct: the **snippets** extension provides *reusable/global* content by reference; template-library provides *starter* layouts you insert and then own.
