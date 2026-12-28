<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# Theme Settings — Typography

Authoritative reference for the Typography-related Theme Settings options (General → Typography, General → Typography → Custom Fonts, and Components → Text Styles). Every option's full choice set is enumerated verbatim below.

---

## General → Typography

Location: `unysonplus-theme/framework-customizations/theme/options/general-typography.php`. Resolved by `inc/includes/css-tokens.php` (`unysonplus_typography_config`) → emits `--font-heading` / `--font-body` + the h1–h6 scale. Google fonts for the effective families load via `inc/hooks.php`.

### Typography Presets — `typography_presets`

- **Type**: `preset-loader` (meta: `preset_group => 'typography'`)
- **Default**: — (no stored value; a loader control)
- **Choices**: dynamic — lists the saved/curated Typography presets in the `typography` preset group (managed via `settings-presets.php`); also accepts an uploaded preset JSON. Not a fixed enum.
- **Saved value shape**: n/a (picking a preset writes the resolved values into the `typography` group below).
- **Notes**: Curated heading + body pairing + size scale applied to the whole `typography` group in one pick; mirrors Color Presets. Fine-tune the fields below afterward.

### `typography` (container)

- **Type**: `multi` (`label => false`) — a flat container; each inner option's value is stored under its own id.

The inner options:

### Heading Font — `heading_font`

- **Type**: `typography` (components: `family` only — `size`/`line-height`/`letter-spacing`/`color` all `false`)
- **Default**: `{ "family": "" }`
- **Choices**: `family` is a font-family picker — choices are dynamic: standard/websafe families + all Google Fonts + any Custom Fonts registered via `custom_fonts` (through `fw_option_type_typography*_standard_fonts`). Not a fixed enum.
- **Saved value shape**: `{ "family": "<Family Name>" }`
- **Notes**: Font family for all headings (H1–H6). Empty family inherits the body font. Emits `--font-heading`.

### Body Font & Text — `body`

- **Type**: `typography` (components: `family`, `size`, `line-height`, `letter-spacing`, `color` all `true`)
- **Default**: `{ "family": "Open Sans", "variation": "regular", "size": 16, "line-height": 1.6, "letter-spacing": 0, "color": "" }`
- **Choices**:
  - `family` — dynamic font-family list (see Heading Font).
  - `variation` — dynamic; the weight/style variations available for the chosen family (e.g. `regular`, `italic`, `700`, `700italic`, …). Default `regular`.
  - `size` / `line-height` / `letter-spacing` — numeric inputs (no fixed enum). `color` — color string.
- **Saved value shape**: `{ "family": "<Family>", "variation": "<variation>", "size": <px int>, "line-height": <number>, "letter-spacing": <number>, "color": "<hex|''>" }`
- **Notes**: Main content typography (paragraphs/lists). Emits `--font-body` + base body size/line-height/color.

### Body Link Color — `body_link`

- **Type**: `predefined-colors-color-picker-compact` (via `sc_color_field_compact({ kind: 'text' })`); falls back to `color-picker` (value `''`) if the shortcodes styling helper isn't loaded.
- **Default**: — (empty)
- **Choices** (compact preset dropdown, `kind => 'text'`): the `text-{slug}` palette presets from `unysonplus_color_preset_slug_map()` (live palette, not fixed here) plus an inline custom-color picker.
- **Saved value shape**: `{ "predefined": "text-<slug>", "custom": "#hex" }` (preset wins when both set; tolerates legacy plain-hex string).
- **Notes**: Link color inside post/page content. Empty = theme primary color. Resolve via `sc_normalize_color_value($v,'text')` or `var(--color-{slug})`.

### Body Link Hover Color — `body_link_hover`

- **Type**: `predefined-colors-color-picker-compact` (`sc_color_field_compact({ kind: 'text' })`); same fallback as above.
- **Default**: — (empty)
- **Choices**: same `text-{slug}` preset set as `body_link` + custom picker.
- **Saved value shape**: `{ "predefined": "text-<slug>", "custom": "#hex" }`
- **Notes**: Hover color for content links. Empty = reuse the link color.

### Body Link Underline — `body_link_underline`

- **Type**: `select`
- **Default**: `hover`

| value (stored key) | label |
|---|---|
| `hover` | On hover only (default) |
| `always` | Always underlined |
| `never` | Never underlined |

- **Saved value shape**: `"hover" | "always" | "never"`
- **Notes**: Underline style for links inside post/page content.

### Type Scale (fluid) — `type_fluid_enable`, `type_scale_enable`, `type_scale_ratio`, `type_scale_ratio_mobile`

A `group` (`grp_typo_scale`) inside the `typography` container.

| id | label | type | default | notes |
|---|---|---|---|---|
| `type_fluid_enable` | Fluid Sizes | switch (`no` / `yes`) | `yes` | Scales the Body and Heading sizes with the viewport (body ~+15 % on wide screens, headings shrink on phones). **`no` = every size renders exactly as authored** at every width — `css-tokens.php` skips the `clamp()` build (`$fluid_on`). The Site Converter sets it `no` on every conversion: a measured 16 px body must render 16 px, not 18.4 px (the inflation that read as "body size over-measured" on eleven conversions). |
| `type_scale_enable` | Fluid Heading Scale | switch (`no` / `yes`) | `no` | Drive H1–H6 from one modular scale (Body size × ratio) instead of the per-heading sizes. |
| `type_scale_ratio` | Scale Ratio (desktop) | select | `1.25` | Step multiplier on large screens. |
| `type_scale_ratio_mobile` | Scale Ratio (mobile) | select | `1.2` | Step multiplier on phones. |

- **Saved value shape**: `"type_fluid_enable": "yes"|"no"`, `"type_scale_enable": "yes"|"no"`, `"type_scale_ratio": "1.25"`, `"type_scale_ratio_mobile": "1.2"` (flat inside `typography`).

---

### Per-Heading Overrides (Advanced) — `h1` … `h6`

Six options (`h1`,`h2`,`h3`,`h4`,`h5`,`h6`), each built by the `$heading_override($label,$size,$lh,$ls)` helper. Kept flat inside the `multi` container so each h1–h6 value is stored individually.

- **Type**: `typography` (components: `family`, `size`, `line-height`, `letter-spacing`, `color` all `true`)
- **Default per heading** (`{ "family": "", "variation": "regular", "size": <size>, "line-height": <lh>, "letter-spacing": <ls>, "color": "" }`):

| id | label | size (px) | line-height | letter-spacing |
|---|---|---|---|---|
| `h1` | H1 Heading (override) | 36 | 1.15 | -0.7 |
| `h2` | H2 Heading (override) | 28 | 1.2 | -0.4 |
| `h3` | H3 Heading (override) | 24 | 1.3 | -0.2 |
| `h4` | H4 Heading (override) | 20 | 1.35 | 0 |
| `h5` | H5 Heading (override) | 18 | 1.4 | 0 |
| `h6` | H6 Heading (override) | 16 | 1.45 | 0 |

- **Choices**: `family` empty = inherit the Heading Font / preset; otherwise dynamic family list. `variation` dynamic (default `regular`).
- **Saved value shape**: `{ "family": "<Family|''>", "variation": "<variation>", "size": <px>, "line-height": <number>, "letter-spacing": <number>, "color": "<hex|''>"[, "text-transform": "<uppercase|lowercase|capitalize|none>"] }`
- **Notes**: Fine-tune individual headings on top of the Preset / Heading Font. Any empty field keeps the preset scale / theme default; empty family inherits the Heading Font. These defaults are the no-preset baseline (progressive taper, negative tracking on the three largest headings).
- **`text-transform` (casing) — emitted token, not yet a UI component (2026-08-20).** `css-tokens.php` emits `--h{N}-text-transform` when the per-heading value carries a `text-transform`, and the theme's `h1`…`h6` rules consume it (`text-transform: var(--h{N}-text-transform, revert)`). The **Site Converter sets this** (`detect_typography()` captures each level's computed `text-transform`), so a source whose headings are uppercased purely by CSS (a display face like Syncopate — no `uppercase` class) reproduces its casing after conversion. The typography-v2 control does **not** yet render a casing component, so this field is currently write-by-converter / read-by-CSS only; adding a `text-transform` component to the typography-v2 UI would make it user-editable (see the Site Converter doc's heading-mapping note).
- **Weight 400 (regular) is never emitted, so it cannot be set here.** `unysonplus_typography_to_vars()` (`css-tokens.php`) writes `--h{N}-font-weight` only for a weight other than 400, and a `regular` variation counts as no weight. A heading set to 400 or "regular" therefore keeps its fallback: **500** for a plain `h1`…`h6` (the theme's `font-weight: var(--h{N}-font-weight, 500)`) and the browser's **bold (700)** for a Special Heading title (`var(--hN-font-weight, revert)`). This is deliberate for now: an untouched install stores the same `400` as a site that chose 400, so emitting it would thin every untouched site's headings on update (measured on the 30 Library templates, 2026-12-28). **When a design needs 400 headings, set it in the child theme's CSS** (`h1, h2, … { font-weight: 400 }`, plus `.heading-title` for Special Heading), as the Library's Pulpwright template does; pick any other weight (300, 600, 700…) here and it is emitted normally.

---

## General → Typography → Custom Fonts — `custom_fonts`

Location: `general-fonts.php`. Self-hosted web fonts. `inc/includes/custom-fonts.php` emits `@font-face` into the generated stylesheet AND registers each family name into the typography pickers so it becomes selectable for headings/body/per-section typography.

Every family listed here is also added to the `unysonplus_self_hosted_font_families` filter (theme 2.6.62+), so the theme does NOT also request it from Google Fonts. That matters when you self-host a Google family under its own name (e.g. an OFL font uploaded as `.woff2` to keep fonts off the CDN): before 2.6.62 the theme matched the name against the Google list and loaded the same family a second time from Google, after first paint. To self-host a Google font: subset it to Latin, save one `.woff2` per weight you use, upload them here under the font's exact name, then pick that name in Typography.

- **Type**: `addable-box` (`label => false`, template `{{- family }}`)
- **Default**: `[]` (empty list)
- **Saved value shape**: array of rows — `[ { "family": "<Name>", "woff2": <upload>, "woff": <upload>, "weight": "<100..900>", "style": "normal|italic" }, … ]`

Per-row sub-fields (`box-options`):

| id | type | default | choices |
|---|---|---|---|
| `family` | text | `''` | — (free text; the name shown in the font selectors, e.g. "Brand Sans") |
| `woff2` | upload | — | — (.woff2 file; recommended modern format) |
| `woff` | upload | — | — (optional .woff fallback) |
| `weight` | select | `400` | see table below |
| `style` | select | `normal` | see table below |

`weight` choices:

| value (stored key) | label |
|---|---|
| `100` | 100 |
| `200` | 200 |
| `300` | 300 |
| `400` | 400 (normal) |
| `500` | 500 |
| `600` | 600 |
| `700` | 700 (bold) |
| `800` | 800 |
| `900` | 900 |

`style` choices:

| value (stored key) | label |
|---|---|
| `normal` | Normal |
| `italic` | Italic |

- **Notes**: After saving, each `family` becomes selectable in all Typography font pickers via `fw_option_type_typography*_standard_fonts`.

---

## Components → Text Styles — `font_sizes`

Location: `unysonplus/framework/extensions/shortcodes/includes/theme-settings/components-typography.php`. A Text Style is a named, reusable typographic token: a size PLUS optional weight / line-height / letter-spacing / transform / **color** / **custom CSS**. Every property is opt-in — a blank field INHERITS from the element's tag token. Stored under the legacy `font_sizes` key. Populates the "Text Style" dropdown in shortcode Styling tabs.

- **Type**: `addable-box` (meta: `sortable => true`, `box-duplicate => true`, `width => full`, `size => medium`, `add-button-text => "Add another text style"`)
- **Default value**: `unysonplus_default_font_size_presets()` (6 rows):

| name | size | class |
|---|---|---|
| Display 1 | 96px | `.font-display-1` |
| Display 2 | 88px | `.font-display-2` |
| Display 3 | 72px | `.font-display-3` |
| Display 4 | 56px | `.font-display-4` |
| Display 5 | 48px | `.font-display-5` |
| Lead | 22px | `.font-lead` |

(Default `size` values ship as unit-input `{ value, unit }`, e.g. `{ "value": "96", "unit": "px" }`. The
class is always `.font-{slug}` derived from the name — the class chip beside the Name field shows it.)

- **Saved value shape**: array of rows — `[ { "name": "<str>", "size": "<{value,unit}|legacy-bare-number|''>", "weight": "<''|300..900>", "line_height": "<''|number|len>", "letter_spacing": "<{value,unit}|legacy-bare-number|''>", "transform": "<''|none|uppercase|lowercase|capitalize>", "color": "<compact-preset {predefined,custom}|''>", "custom_css": "<str|''>" }, … ]`. **Back-compat:** the consumer (core `css-tokens.php`) still reads a legacy bare-number `size` (→ px) and a legacy bare-number `letter_spacing` (→ em); the `unit-input` control also coerces a legacy scalar for display so promoted rows never show blank. A legacy `class` key from before the literal-class override was removed (core 3.0.81 / CSS schema 30) is ignored — the class is always `.font-{slug}`.

Per-row sub-fields (`box-options`):

### Name — `name`
- **Type**: text · **Default**: `''` · Free text. The dropdown label.

### Size — `size`
- **Type**: `unit-input` (units `px` / `rem` / `em`) · **Default**: `{ value: '', unit: 'px' }` · Optional. Blank keeps the element's own size (a style-only preset — e.g. an eyebrow that only sets weight + tracking). A legacy bare number (no unit) is still read as px.

### Weight — `weight`
- **Type**: `select` · **Default**: `''`

| value (stored key) | label |
|---|---|
| `` (empty) | Inherit (tag default) |
| `300` | 300 · Light |
| `400` | 400 · Regular |
| `500` | 500 · Medium |
| `600` | 600 · Semibold |
| `700` | 700 · Bold |
| `800` | 800 · Extrabold |
| `900` | 900 · Black |

Blank keeps the heading/tag weight.

### Line height — `line_height`
- **Type**: text · **Default**: `''` · Optional unitless (e.g. 1.1) or a length. Blank inherits.

### Letter spacing — `letter_spacing`
- **Type**: `unit-input` (units `em` / `px` / `rem`) · **Default**: `{ value: '', unit: 'em' }` · Optional tracking — em is relative to the font size (e.g. 0.15em), px is absolute. Blank inherits. A legacy bare number (no unit) is still read as em.

### Transform — `transform`
- **Type**: `select` · **Default**: `''`

| value (stored key) | label |
|---|---|
| `` (empty) | Inherit |
| `none` | None |
| `uppercase` | UPPERCASE |
| `lowercase` | lowercase |
| `capitalize` | Capitalize |

### Color — `color`
- **Type**: compact color field (`sc_color_field_compact`; a Color Preset or a custom value) · **Default**: `''` · Optional text colour for this style. Blank inherits. Stored as `{ predefined, custom }`; emitted as `color: … !important` (resolved via `unysonplus_preset_color_to_css`). The Site Converter fills this on the Text Styles it derives when the source part is a distinctive mid-tone (a muted subtitle → its muted colour); near-white / near-black parts stay blank (they're the body ink).

### Custom CSS — `custom_css`
- **Type**: `textarea` · **Default**: `''` · Optional freeform CSS for anything the fields above don't cover (text-shadow, gradient text, pseudo-states). Use `selector` (or the button-style `{{SELECTOR}}`) to target the style — e.g. `selector{ text-shadow:0 1px 2px rgba(0,0,0,.3) }`. A bare declaration block (no braces) is wrapped in the style's own rule; a block with braces is emitted verbatim with `selector` replaced by the style's `:root .font-{slug}` selector, into the raw CSS sink so full rules / pseudo-states work.

- **Notes**: Each style becomes a `.font-{slug}` utility, named after the style (the class chip beside the Name field shows it; there is no separate "Class" field — removed in core 3.0.81 / CSS schema 30, and a legacy `class` key in saved data is ignored). Only filled properties are emitted, scoped to that class; blank properties inherit from the element's tag token. Mobile sizes are auto-reduced by `unysonplus_mobile_font_size_scale()` (tiered: ≥60px → ×0.60, ≥32px → ×0.75, ≥20px → ×0.85, else ×1.00; floor 14px; body-size text stays desktop-size). Live presets are read via `unysonplus_get_font_size_presets()` (saved rows override the defaults).

### Text Style typography controls (roadmap 7b)

Extra optional keys on each `font_sizes` row (all blank by default; blank emits nothing). Written by
`unysonplus_text_style_type_decls( $entry )` in `framework/includes/css-tokens.php` into the same `:root .font-{slug}`
rule; `unysonplus_text_style_is_set( $entry )` decides whether a style is offered in the Text Style dropdown (any field,
new ones included). `weight` choices now run 100-900.

| Key | Type | Values → CSS |
| --- | --- | --- |
| `weight_exact` | short-text | 1-1000 → `font-weight` (beats `weight`) |
| `font_width` | short-text | 50-200 → `font-stretch: N%` |
| `font_style` | short-select | `''` / `normal` / `italic` → `font-style` |
| `slant` | short-text | -90..90 → `font-style: oblique Ndeg` (beats `font_style`; 0 = ignored) |
| `optical_size` | short-select | `''` / `auto` / `none` → `font-optical-sizing` |
| `opentype` | checkboxes | keys `tnum pnum onum lnum zero frac ordn` → `font-variant-numeric`; `smcp` / `c2sc` → `font-variant-caps` (c2sc wins); `noliga` / `dlig` → `font-variant-ligatures`; `ss01`-`ss05` `swsh` `salt` → `font-feature-settings` |
| `decoration_line` | short-select | `none` / `underline` / `overline` / `line-through` |
| `decoration_style` | short-select | `solid` / `double` / `dotted` / `dashed` / `wavy` |
| `decoration_color` | compact colour | `{ predefined, custom }` → `text-decoration-color` |
| `decoration_thickness` | unit-input px/em | → `text-decoration-thickness` |
| `underline_offset` | unit-input px/em | → `text-underline-offset` |
| `truncate` | short-select | `''`; `1` = one line + ellipsis (`white-space:nowrap; text-overflow:ellipsis`); `2`-`6` = line clamp (`-webkit-line-clamp` + `line-clamp`, `display:-webkit-box`) |

Example: `{ "name": "Price", "weight_exact": "450", "opentype": { "tnum": true, "zero": true }, "truncate": "2" }`.
Public docs: `/theme/components/text-styles#typography-controls`.
