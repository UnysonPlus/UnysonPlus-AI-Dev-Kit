<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# Theme Settings — Colors (Color Presets)

The Colors tab defines the site's **Color Presets** palette — the swatches every shortcode's Styling tab (Text Color / Background Color) and the Button / Border / Table preset color fields choose from. Each preset emits a `.text-{slug}` class, a `.bg-{slug}` class, and a `--color-{slug}` CSS variable (slug = lowercased name, non-alphanumerics collapsed to `-`, trimmed).

## Color Presets

### Color Presets — `theme_colors`

- **Type**: `addable-box` — `sortable: true`, `box-duplicate: true`, `width: full`, add-button text "Add another colour", wrapper class `fw-preset-2col`, row template `<span style="background-color:{{- color}};…"></span> {{- name }}`.
- **Default**: the seeded 25-preset palette from `unysonplus_default_color_presets()` (enumerated below).
- **Choices**: not a fixed-choice control — a repeatable list of preset rows. Each row's sub-fields:

  | sub-field id | label | type | default |
  |---|---|---|---|
  | `name` | Color | `text` (`dynamic_content: false`) | `''` |
  | `color` | (none) | `color-picker` | `''` |

  Note: there is no explicit `slug`/`id` sub-field — the slug is **derived at render time** from `name` (`strtolower` → `preg_replace('/[^a-z0-9]+/','-')` → trim `-`). Rows with empty `name` or `color` are skipped.
- **Saved value shape**: array of row objects —
  ```json
  [
    { "name": "Primary", "color": "#0d6efd" },
    { "name": "Secondary", "color": "#6c757d" }
  ]
  ```
- **Notes**: Each row becomes `.text-{slug}` / `.bg-{slug}` utility classes plus a `--color-{slug}` CSS var (via css-tokens.php). Elements CONSUME these through the compact color-preset picker (`sc_color_field_compact()`), whose saved value is `{ predefined: 'text-{slug}'|'bg-{slug}', custom: '#hex' }`. The custom Bootstrap-derived semantics (`text-primary`/`bg-primary`, etc.) override Bootstrap via `:root` specificity + `!important`. Runtime lookup of slug → hex is `unysonplus_color_preset_slug_map()`; the live saved palette is read via `unysonplus_get_color_presets()` (falls back to defaults when unset).

#### Seeded default presets

Every default preset, in order (name → hex → derived slug):

| name | hex | slug |
|---|---|---|
| Primary | `#0d6efd` | `primary` |
| Secondary | `#6c757d` | `secondary` |
| Accent | `#fd7e14` | `accent` |
| Muted | `#adb5bd` | `muted` |
| Black | `#000` | `black` |
| White | `#fff` | `white` |
| Gray | `#636c72` | `gray` |
| Light Gray | `#bdbdbd` | `light-gray` |
| Red | `#dc3545` | `red` |
| Pink | `#e91e63` | `pink` |
| Purple | `#9c27b0` | `purple` |
| Deep Purple | `#673ab7` | `deep-purple` |
| Indigo | `#3f51b5` | `indigo` |
| Blue | `#286090` | `blue` |
| Light Blue | `#03a9f4` | `light-blue` |
| Cyan | `#00bcd4` | `cyan` |
| Teal | `#009688` | `teal` |
| Green | `#5cb85c` | `green` |
| Light Green | `#8bc34a` | `light-green` |
| Lime | `#cddc39` | `lime` |
| Yellow | `#ffeb3b` | `yellow` |
| Amber | `#ffc107` | `amber` |
| Orange | `#ff9800` | `orange` |
| Deep Orange | `#ff5722` | `deep-orange` |
| Brown | `#795548` | `brown` |
| Blue Gray | `#607d8b` | `blue-gray` |

Defaults are filterable via `unysonplus_default_color_presets`; the live palette via `unysonplus_color_presets`.

**Wide-gamut colour (roadmap 7d).** Two optional keys per row: `wide_gamut` (`''` off / `subtle` / `vivid` / `custom`)
and `p3` (for `custom`: `color(display-p3 r g b)` or `oklch(L C H)`, validated). `unysonplus_p3_color( $hex, $mode,
$custom )` (`framework/includes/css-tokens.php`) keeps the colour's OKLCH lightness + hue and raises chroma to the P3
gamut edge (`vivid`) or half way (`subtle`); chroma < 0.02 (greys) returns ''. Emitted as a second `--color-{slug}` in
`@media (color-gamut:p3){@supports (color:color(display-p3 1 1 1)){:root{…}}}`, so every `var(--color-*)` consumer
follows and sRGB screens keep the hex. Public docs: `/theme/components/color-presets#wide-gamut`.

## Colour Modes — `color_modes` + `color_mode_site` (roadmap 8d)

More than one set of values for the palette: a Dark mode, a second brand, a high-contrast set. Same tab (Components → Color Presets), after `theme_colors`.

- **`color_modes`** — addable-box, one box per mode. Each box: `name` (text; slug = name lowercased, non-alnum → `-`), `colors` (multi: one color-picker per Color Preset slug, `''` = unchanged), the surfaces `bg`, `text`, `muted`, `border`, `surface` (menus/panels/drawer), `header_bg`, `footer_bg`, `footer_text` (rgba-color-picker each; the `grp_surfaces` group flattens them onto the box), `vars` (textarea, one `--name: value` a line, for sizes), `dark` (switch yes/no: the visitor's Dark Mode toggle uses this mode), `auto_dark` (switch yes/no: with `dark` and no toggle, follow `prefers-color-scheme`).
- **`color_mode_site`** — select: `''` (the palette) or a mode slug; printed as `data-fw-mode` on `<html>`.
- **Page:** post option `color_mode` (page settings, theme `posts/page.php`); wins over the site's. **Section / Div / Container:** att `color_mode` (Styling tab) → class `fw-mode-{slug}` (added in `sc_build_wrapper_attr`).
- Output (`presets/color-modes.php` → appended to the generated preset CSS): `:root[data-fw-mode="{slug}"], .fw-mode-{slug} { --color-{preset}…; --color-bg; --site-bg-color; --bs-body-bg; --color-text; … }`, plus `.fw-mode-{slug}{color;background-color}` when the mode sets text/bg; the dark mode also under `:root:root[data-bs-theme="dark"]` and (auto_dark) `@media (prefers-color-scheme:dark){:root:root:not([data-bs-theme])}`. Precedence: section > visitor dark > page > site.
- Preset CSS (buttons, boxes, tables, section styles) writes palette colours as `var(--color-{slug}, #hex)` (`unysonplus_resolve_preset_color_css()`), so presets follow a mode. A custom (non-palette) colour stays literal.
- **AI tools:** `save_preset` type `color_modes` (name + the fields above); `update_theme_settings` `{ color_mode_site: "dark" }`; an element's `color_mode` att. Check text contrast on a re-coloured button: a mode changes the fill, not the button's text colour.
- Public doc: `/theme/components/colour-modes`.
