<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# snippets extension

Reusable page-builder content — author a block once as a snippet and embed it anywhere, plus Global Sections/Columns that update every page that references them. **How you get it:** not in the core-only plugin zip; listed in the parent theme's `supported_extensions`, so it is offered on the *Install Compatible Extensions* screen when the plugin is activated with `unysonplus-theme` active (otherwise download it from **Unyson+ → Extensions**). Version: 1.0.13.

## Provides

- **Shortcodes:** `[snippet id="…"]` (inline embed of a saved snippet) and `[global_section]` (renders a referenced snippet **bare** — no wrapper — so a reused section lands at the builder root with zero nesting) → `../shortcodes/`.
- **Admin UI:** a `snippet` CPT admin that doubles as a **Template Library**: a "Template Kind" selector (Block / Section / Column) plus a Kind column + filter. Block snippets are inline embeds; Section/Column snippets appear in the page builder as Global Sections / Global Columns: Library → Templates → My Templates (or the native **Templates** menu without the Template Library extension).
- **Builder integration:** the page builder's Save Section / Save Column modal gains a **"Save as Global Template"** switch (shown only when this extension is active) → stores the tree as a published `snippet` and inserts it by **reference** (`fw_builder_global_template_save` AJAX; a live canvas skeleton preview via `fw_global_section_preview`). Editing the snippet updates every reference; references carry a GLOBAL badge + an "Edit Global Template" pencil.
- **Public hooks/filters:** — (mostly builder AJAX + the `_fw_global_kind` meta tag; no headline public filter).

## Notes / gotchas

- Snippet builder-tree JSON is stored in the snippet post's page-builder post-meta (same store as a page); rendering a column-kind snippet **bypasses the items-corrector** so it emits bare `[column]…[/column]` with no extra row/column nesting.
- `disable_root_correction` on `[snippet]` / `[global_section]` is what lets a root-level (section) reference render without an auto-generated section wrapper.
- The `[snippet]` element's value is `{ source: { snippet: "<id>" } }` (a multi-picker). The older flat `{ id: "<id>" }` still works: `id` is kept as a hidden option since 1.0.31. In 1.0.30 it was not a known option, so the builder dropped it on save and the embed came out empty.
- Requires the `shortcodes` extension.

## Components: properties and variants (roadmap 7a, Snippets 1.0.28)

A snippet becomes a **component** when its `component_props` / `component_variants` post options (the "Component:
properties and variants" box) are set. Code: `framework/extensions/snippets/includes/components.php`.

- `component_props`: list of `{ name, label, type: text|link|image|color|toggle, default, default_image: { attachment_id, url } }`.
  Inside the snippet: `{{prop|name=NAME}}` (a registered dynamic tag, resolved from the copy being rendered) in text /
  link fields; tokens left in non-dynamic fields (or URL-encoded) are replaced in the rendered HTML (`esc_url` for
  link/image, `esc_attr` otherwise); colour and image values are also `--prop-NAME` on the copy's `.upw-comp` wrapper;
  an image prop swaps every `<img>` of the default image (by `wp-image-ID`, URL or file name; drops srcset/sizes); a toggle
  hides `.prop-NAME` descendants when off (`.upw-comp--NAME-off`).
- `component_variants`: list of `{ name, custom_css }` (`selector` = the component). Emitted once per page per component,
  scoped to `.upw-comp-<id>.upw-comp--v-<slug>` AND `.upw-comp-<id>[data-upw-state~="<slug>"]`; the wrapper carries
  `data-upw-states` = the variant slugs, so Interactions can put a copy into a variant.
- **Component element** `[component]` (Content Elements): atts `{ component: { snippet: "<id>", "<id>": { variant: "<slug>", p_NAME: value } } }`
  (a multi-picker built from every snippet's definition; image values `{ attachment_id, url }`, colour a string, toggle `yes`/`no`).
- **AI:** `snippets-create` takes `properties` (`{ name, label, type, default, default_image }`) and `variants` (`{ name, css }`)
  and returns `component_use`, the element to place with empty `p_*` fields to fill.
- Public docs: `/extensions/snippets#components`.
