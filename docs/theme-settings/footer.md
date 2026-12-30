<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# Theme Settings → Footer

Authoritative reference for every Footer option (Theme Settings → Footer). Sub-tabs: **Footer Layout** (overall), **Pre-Footer**, **Main Footer**, **Post-Footer**, **Copyright**. (Footer Widgets is the legacy widgetized layout, documented last.) Every choice value below is verbatim.

---

## Mapping a design's footer to the four bars (do this FIRST)

The footer is **four stacked bars, top→bottom: Pre-Footer → Main Footer → Post-Footer → Copyright.** Before setting any option, break the source/design footer into its **bands** (full-width horizontal strips) and assign each to a bar.

**Two hard rules:**
1. **Order is sacred** — bars always render Pre→Main→Post→Copyright, so assign bands so the design's *top-to-bottom order is preserved*. Never reorder.
2. **Copyright = the LAST band** (© line / legal links) — always its own bar (`copyright_settings.enabled='yes'`). Copyright auto-aligns by column count: **1 col = centered · 2 cols = left + right · 3 cols = left + center + right** (e.g. legal `text` left + a policy `menu` right = 2 columns).

**Anchor on Main Footer, fill outward:** the primary content band (the biggest multi-column grid — logo + link columns / widgets) → **Main Footer**; a band *above* it → **Pre-Footer**; a band *below* it (above ©) → **Post-Footer**.

| Bands (incl. ©) | Pre | Main | Post | Copyright |
|---|---|---|---|---|
| **1** (just ©) | — | — | — | ✓ |
| **2** (grid + ©) | — | grid | — | ✓ |
| **3** | top band | grid | — | ✓ *(or Main + Post + © if the band is below the grid)* |
| **4+** | top band | grid | secondary rows | ✓ |

**More bands than bars?** First stack several **single-column** bands as **vertical elements inside one bar's single column** (elements stack). Only when you have **5+ structurally-distinct (multi-column) grids** above the copyright that can't stack — register **extra bars** (see *Extra footer bars* below); never cram a distinct band into the Copyright tab.

**Column setup per bar:**
- **Multi-column grid** → set Number of Columns + ratio. If the columns are *content-sized with `space-between`* (a brand block beside content-hugging link lists — the 12-grid can't express it), turn **Auto Width On** (`<prefix>_auto='yes'`) + set **Distribution** (`<prefix>_justify`, usually `between`).
- **Single content row** (badge strip, centered link cloud, disclaimer box) → **1 column** (auto-centers), one element per band, stacked.

**Common footer shapes:** *Minimal* (© only) → Copyright. *Classic corporate* (column grid + ©) → Main + Copyright. *CTA/brand on top* → Pre + Main + Copyright. *Secondary bottom row* (social/lang/app-badges) → Main + Post + Copyright. *Compliance-heavy* (columns + badges + disclaimer + ©) → Main + Post (stacked) + Copyright.

---

## Footer Layout (`footer-layout.php`) — overall footer chrome

Top-level leaves plus grouped sections (`group_footer_mode`, `group_footer_entrance`, `group_footer_colors`, `group_footer_border`, `group_footer_spacing`; group ids are containers only, not stored).

### Footer Effect — `footer_effect` (`group_footer_mode`, theme 2.6.84)
- **Type**: `select` — `''` (Normal) · `overlay` · `reveal` · `lift` · `slide`
- **Default**: `''`
- **Back-compat**: when `footer_effect` is empty, the old switch `footer_overlay_last_section = yes` still reads as `overlay` (`unysonplus_footer_effect()` in `inc/includes/footer-builder.php`). The Site Converter still writes the old switch; both work.
- **overlay**: pinned to the bottom of the page's LAST full-height section and overlaid on it (`footer--overlay`; the runtime sets `--footer-overlay-h` and adds `footer--overlay-on` only when that section is ≥ 70vh). Positioning only: set a `footer_background` scrim + text/link colours, and make the last section hold at its end.
- **reveal**: `footer--fx-reveal`; the footer is `position: sticky; bottom: 0` under the page, so the page scrolls away to uncover it.
- **lift**: `footer--fx-reveal footer--fx-lift`; Reveal plus the page scales to 0.94 and rounds its bottom corners (40px) with the scroll progress.
- **slide**: `footer--fx-slide`; the last section sticks (its `top` is set to `100vh − its height`) and dims (`.footer-fx-dim`, up to 45%) while the footer slides over it with 28px top corners and a shadow. Give the footer a Background colour (it falls back to the site background).
- **Runtime** (`unysonplus_footer_effect_script()`, printed only for reveal / lift / slide): marks the element before `#colophon` (the page content, normally `main.site-content`) as `.footer-fx-stage` + `.footer-fx-stage--{fx}`, adds `footer--fx-on` only when it can work, and writes the progress (0..1) as `--ffx-p` on the stage (lift, slide). **Falls back to Normal** under `prefers-reduced-motion`, and for reveal / lift when the footer is taller than 95% of the window. Reveal / lift paint `--site-bg-color` on a `::before` inset 1px behind the page (a background on the stage itself bled through the rounded, scaled edge as a hairline).
- Applies to page-builder footers too (it moves `#colophon`, whatever is inside).

### Entrance Animation — `footer_animation` + `footer_animation_settings` (theme 2.6.84)
- **Type**: the page builder's Entrance card, copied from `sc_get_animation_fields()` (`animation` multi-picker + the `animation_settings` multi) and saved under these footer-only keys, so they never collide with a page's own `animation` keys. On the front end the options file returns light `hidden` stand-ins with the same defaults (the full field set is big and is only built for the settings screen, ajax and REST).
- **Default**: `{effect:'none'}` / `{}`
- **Value shape**: exactly an element's: `footer_animation = {effect:'animate__fadeInUp'}`, `footer_animation_settings = {trigger, speed_preset, delay, custom_duration, repeat_count, loop_forever, replay_on_scroll, easing, sequence, sequence_stagger}`.
- **Renders**: each `.footer-col` of the slot footer goes through `sc_build_wrapper_attr` (`unysonplus_footer_entrance_attr( $index )`), getting `sc-anim-pending` + `data-sc-anim`; column *n* (counted across the whole footer) gets `delay + n × sequence_stagger` as `--animate-delay` / `animation-delay` (stagger 90 ms by default; `sequence:'no'` = all together). Animate.css loads only the chosen effect. A page-builder footer is not touched: its elements carry their own Entrance cards.

### Background — `footer_background`
- **Type**: `background-pro` (`disable: ['video']`)
- **Default**: empty
- **Notes**: Color + gradient + image (position/size/repeat/scroll). For an image overlay, layer a semi-transparent color/gradient on top. Consumed as `--footer-bg-*`; legacy `footer_bg_color`/`image`/`overlay` still honored as fallback.

### Text Color — `footer_text_color` (`group_footer_colors`)
- **Type**: `predefined-colors-color-picker-compact` (kind `text`; fallback `color-picker`)
- **Default**: `{predefined:'',custom:''}`
- **Saved value shape**: `{predefined:'text-{slug}',custom:'#hex'}` (legacy hex string tolerated)
- **Notes**: Default text color for the whole footer. Choices = live palette presets.

### Heading Color — `footer_heading_color` (`group_footer_colors`, theme 2.6.47)
- **Type**: same compact color (kind `text`)
- **Default**: `{predefined:'',custom:''}` (automatic)
- **Notes**: Colour of the footer's column titles, widget titles and text headings, via `--footer-heading-color`. **Empty = automatic:** when the footer background (a colour set in Theme Settings) is dark, headings turn white; otherwise they keep the global heading colour. Before this option, footer headings inherited the global heading colour and vanished on a dark footer. `footer.php` adds `footer--tone-dark` / `footer--tone-light` (the detected background tone) and `footer--heading-color` (when a colour is chosen or the tone is dark). Builder sections placed in the footer keep their own heading colours; child-theme CSS still wins. Widget titles use the heading colour, falling back to the link colour.

### Link Color — `footer_link_color` (`group_footer_colors`)
- **Type**: same compact color (kind `text`)
- **Default**: `{predefined:'',custom:''}`
- **Notes**: Default link color for the whole footer. Empty = automatic: white on a dark footer background, the body text colour (`var(--color-text)`) on a light one (the same fallback applies to an empty Text Color on a light background).

### Link Hover Color — `footer_link_hover_color` (`group_footer_colors`)
- **Type**: same compact color (kind `text`)
- **Default**: `{predefined:'',custom:''}`
- **Notes**: Link colour on hover / focus, driving `--footer-link-hover`. Empty keeps the historic behaviour (the rest colour at `opacity: .85`). When a colour IS chosen, `theme-vars.php` also emits `--footer-link-hover-opacity: 1` so the new colour is not dimmed by that legacy fade. Measured need: **90% of 30 sampled real footers change their link colour on hover**, which the theme previously could not express.

### Border — `footer_border_top` (`group_footer_border`)
- **Type**: `multi-inline` (via `unysonplus_hf_border_row_field`; fallback plain `unit-input`)
- **Default**: `{ width:{value:'',unit:'px'}, style:'solid', color:{predefined:'',custom:''} }`
- **Choices** (the `style` child, `select`):

| value | label |
|---|---|
| `solid` | Solid |
| `dashed` | Dashed |
| `dotted` | Dotted |
| `double` | Double |

- **Saved value shape**: `{ width:{value,unit}, style, color:{predefined,custom} }`. `fw_multi_options`: `width` (unit-input `px`,`em`,`rem`), `style` (above), `color` (compact color-preset).
- **Notes**: One shared border (CSS-shorthand style). Shows only when both a width and a color are set. Stored under legacy `footer_border_top` key; consumed as `--footer-border-top-*`.

### Border Sides — `footer_border_sides` (`group_footer_border`)
- **Type**: `image-picker` `multiple:true` (via `unysonplus_hf_border_sides_field`)
- **Default**: `['top']`
- **Choices**:

| value | label |
|---|---|
| `top` | Top |
| `right` | Right |
| `bottom` | Bottom |
| `left` | Left |

- **Saved value shape**: array of checked side keys, e.g. `['top','bottom']`. Legacy single-select strings (`top`/`bottom`/`both`) tolerated (`both` → `['top','bottom']`).
- **Notes**: Which edges the border applies to. Mapped to `.footer--b{t,r,b,l}`.

### Border Extent — `footer_border_top_extent` (`group_footer_border`)
- **Type**: `multi-picker` (inline; picker sub-option `mode` = `select`)
- **Default**: `{ mode: 'full' }`
- **Choices** (picker `mode`):

| value | label |
|---|---|
| `full` | Full Width |
| `container` | Container Width |
| `custom` | Custom Width |

- **Saved value shape**: `[ 'mode' => 'full', 'custom' => { footer_border_top_extent_width:{value,unit} } ]`
- **Notes**: How far the border runs horizontally. `custom` reveals `footer_border_top_extent_width` (`unit-input`, units `px`,`rem`,`em`,`%`, default `{value:'',unit:'px'}`).

### Padding Top — `footer_padding_top` (`group_footer_spacing`)
- **Type**: `select` (Spacing-Scale steps via `unysonplus_footer_spacing`; falls back to `unit-input` [`rem`,`px`,`em`] when no scale)
- **Default**: `''` (Default (theme))
- **Choices**: `''` = "Default (theme)", then one entry per live Spacing Scale step (value = the step's size string e.g. `1.5rem`; a `0` step is labeled "None"). Choices depend on Theme Settings → General → Spacing.
- **Notes**: Space above the footer content (above Pre-Footer). Consumed as `--footer-pad-*`.

### Padding Bottom — `footer_padding_bottom` (`group_footer_spacing`)
- **Type**: same spacing-scale select
- **Default**: `''`
- **Notes**: Space below Post-Footer, above the Copyright bar.

### Custom Padding Top / Bottom — `footer_padding_top_custom`, `footer_padding_bottom_custom` (`group_footer_spacing`)
- **Type**: `unit-input` (`px`,`rem`,`em`). **Default** `{value:'',unit:'px'}`
- **Notes**: Exact overrides that win over the two spacing-scale selects above when filled, writing the same `--footer-pad-top` / `--footer-pad-bottom`. The selects are constrained to the site Spacing Scale, which tops out at 8rem — measured across 279 real footer padding values, 95% land on a scale step but the remainder are large (160–240px) and were **clamped to the ceiling, losing up to 112px**. Same preset-plus-numeric-override pattern the header's Floating Pill / Elevated Card designs use.

### Column Gap — `footer_col_gap` (`group_footer_spacing`)
- **Type**: `unit-input` (`px`,`rem`,`em`). **Default** `{value:'',unit:'px'}`
- **Notes**: Gap between footer columns, read by all three row modes (`--footer-col-gap`; defaults 40px grid / 32px equal / 28px auto). Measured across 153 real footers, **80% use a gap other than the theme's fixed value** — 48px is the single most common at 43%.

### Columns on Mobile — `footer_mobile_columns` (`group_footer_spacing`)
- **Type**: `select`. **Default** `'1'`. **Choices**: `1` — stacked (default) / `2` — 2 columns
- **Notes**: How many columns footer rows keep below 768px, via `--footer-mobile-cols` (the media query is `grid-template-columns: repeat(var(--footer-mobile-cols, 1), minmax(0, 1fr))`). The footer previously stacked unconditionally; 11% of measured footers deliberately keep a two-column pair on a phone. `1` reproduces the old behaviour exactly.

### Boxed Body — `footer_body_box` (`group_footer_box`, theme 2.5.97)
- **Type**: `multi-picker` (picker `enabled` = switch `no`/`yes`, default `no`). When `yes`:
  - `footer_box_max_width` — `unit-input` (px/rem/%), empty = the site Container Width.
  - `footer_box_gutter` — `unit-input`, default 16px: the panel is `width: min(Max Width, 100% - 2 × gutter)`.
  - `footer_box_padding_y` / `footer_box_padding_x` — `unit-input`, default 32px each (the panel's inner inset).
  - `footer_box_background` — `background-pro` (video disabled): the panel's own fill (colour / gradient / image) over the footer background.
  - `footer_box_border` — the shared border row (`{ width:{value,unit}, style, color:{predefined,custom} }`) on all four edges.
  - `footer_box_radius` — `unit-input`. `footer_box_shadow` — `box-shadow` (`{x,y,blur,spread,color,inset}`).
  - `footer_box_copyright_inside` — switch, default `no`: `yes` renders the Copyright bar INSIDE the panel after the Post-Footer.
- **What it does**: wraps the footer's content bars (Pre / Main / Post, optionally the © bar) in ONE inset panel — the "card footer" pattern (a bordered / tinted panel floating on the footer background). `footer.php` adds `footer--boxed` (+ `footer--boxed-copyright`); `theme-vars.php` emits `--footer-box-max/-gutter/-pad-y/-pad-x/-bg-*/-border/-radius/-shadow`; `style.css` styles `.footer--boxed .footer__body` (centred, capped, padded, `position:relative; overflow:hidden`). While boxed, the footer's Padding Top / Bottom moves onto the footer itself (the space AROUND the panel) and every bar inside drops its container gutter (a Full Width bar spans the panel exactly; a Fixed Width bar loses its max-width) — the panel padding is the gutter.
- **Converter**: the Site Converter sets it when a footer's rows sit on a single-child chain inside a skinned, padded wrapper (PHP `detect_footer_shell` / `footer_box_values`, JS `footer.shell`): max width from the WIDE pass (a margin that grows with the viewport = a capped `width:min(…)`), the gutter from the base margin, one linear gradient natively (a multi-layer stack verbatim in `misc_custom_css`), translucent hairlines keep their rgba(), the first shadow layer, and an empty absolutely-positioned decor child (a gradient "roofline" strip) as `.footer--boxed .footer__body::before`.

### Custom CSS Class — `footer_css_class`
- **Type**: `text`. **Default** `''`. Class(es) on the footer wrapper.

---

## The columns control (`unysonplus_footer_columns_field`)

Pre-/Main/Post-Footer and Copyright each use one `multi-picker` columns control. Signature per section: `(prefix, max, default_count[, col1_default])`.

### Number of Columns — picker `count`
- **Type**: `select`
- **Default**: the section's `default_count` (see each section)
- **Choices**: `1` … `max` — labeled "1 Column", "2 Columns", … "N Columns". `max` = 6 for footer rows, 3 for Copyright.
- **Saved value shape**: `{ count:'N', 'N':{ <prefix>_split OR <prefix>_layout, <prefix>_col_1..N:[items] } }`

Each count `N` reveals:
- **Ratio control**:
  - `N = 1` → none (full width).
  - `N = 2,3,4,6` → `<prefix>_split` — **Type** `split-slider` (twelfths, `denominator:12`, `locked`, `min=max=N`). **Default** N equal segments summing to 100. Value = list of `{w:int,name:''}`. Names optional (`allow_names`).
  - `N = 5` → `<prefix>_layout` — **Type** `image-picker` (fifths grid, `unysonplus_footer_fifth_ratio_field`). **Default** `5-equal`. **Choices** (label = the `u/5` composition):

    | value | composition |
    |---|---|
    | `5-equal` | 1/5 + 1/5 + 1/5 + 1/5 + 1/5 |
    | `f5-2-1-1-1` | 2/5 + 1/5 + 1/5 + 1/5 |
    | `f5-1-2-1-1` | 1/5 + 2/5 + 1/5 + 1/5 |
    | `f5-1-1-2-1` | 1/5 + 1/5 + 2/5 + 1/5 |
    | `f5-1-1-1-2` | 1/5 + 1/5 + 1/5 + 2/5 |
    | `f5-3-1-1` | 3/5 + 1/5 + 1/5 |
    | `f5-1-3-1` | 1/5 + 3/5 + 1/5 |
    | `f5-1-1-3` | 1/5 + 1/5 + 3/5 |
    | `f5-2-2-1` | 2/5 + 2/5 + 1/5 |
    | `f5-2-1-2` | 2/5 + 1/5 + 2/5 |
    | `f5-1-2-2` | 1/5 + 2/5 + 2/5 |
    | `f5-4-1` | 4/5 + 1/5 |
    | `f5-1-4` | 1/5 + 4/5 |
    | `f5-3-2` | 3/5 + 2/5 |
    | `f5-2-3` | 2/5 + 3/5 |

    A composition with fewer parts renders fewer physical columns.
- **Auto Width (fit to content)** — `<prefix>_auto` (**Type** `switch`, default `no`) + `<prefix>_justify` (**Type** `image-picker`, default `between`). When `<prefix>_auto = 'yes'` the Column Ratio above is **ignored**: columns become content-sized flex (`footer-col--auto`) and the row (`footer-row--auto`) distributes them by `<prefix>_justify`. Use this when the source columns **hug their content with `space-between`** (a brand block beside content-sized link lists) — the twelfths split-slider and fifths picker can only express *fixed fractions*, so they can't reproduce "one wider column beside content-hugging ones".
  - `<prefix>_justify` choices: `between` (space-between — default) · `around` (space-around) · `center` · `start` (flex-start) · `end` (flex-end). Thumbnails diagram each.
  - **Saved value** adds `<prefix>_auto` + `<prefix>_justify` under the count `N`, alongside `<prefix>_split`. Setting it: `main_footer_columns['4']['main_footer_auto']='yes'`, `['main_footer_justify']='between'`.
- **Content columns**: `<prefix>_col_1` … `<prefix>_col_N` — each an `addable-popup` (footer column; element popup below). Column 1 may carry a default (Copyright uses it for the copyright line).

*(Legacy helper `unysonplus_footer_ratio_picker` provides an alternate curated twelfths image-picker for 2–5 columns; the split-slider/fifths pickers above are what the sections actually use.)*

---

## Extra footer bars — the `unysonplus_footer_extra_bars` filter

The four fixed bars (Pre / Main / Post / Copyright) cover almost every footer, and overflow **single-column** bands just stack as elements in one bar's column. But a design with **5+ structurally-distinct (multi-column) bands** above the copyright runs out of bars — do **not** cram one into the Copyright tab. Instead register **extra bars**: they appear as sub-tabs **between Post-Footer and Copyright** (Copyright stays pinned last) and render in that same order, each with the **full columns control** (count + ratio + Auto Width + elements — full parity with the built-ins).

**Register via the filter** — return `id => { label, max }` (`max` 1–6, default 6; ids are `sanitize_key`'d and the reserved `pre/main/post/copyright/layout` are dropped):

```php
add_filter( 'unysonplus_footer_extra_bars', function ( $bars ) {
    $bars['row4'] = array( 'label' => 'Footer Row 4', 'max' => 6 );
    $bars['row5'] = array( 'label' => 'Footer Row 5', 'max' => 6 );
    return $bars;
} );
```

**WHERE to put that filter (REQUIRED — this is site config, not framework code):**
- **Site has a child theme** → the **child theme's `functions.php`** (the canonical home). Check `get_option('stylesheet') !== get_option('template')` — if they differ, a child theme is active.
- **No child theme** (`stylesheet === template`) → a small **mu-plugin** at `wp-content/mu-plugins/<name>.php` (`<?php` + the `add_filter`). It auto-loads and is theme-independent.
- **Never** in the **parent theme** (`unysonplus-theme`) `functions.php` — that ships the bars to *every* site — and **never** in the shipped **`unysonplus-theme-child`** template child theme (same reason). Per-site bars belong to that site's child theme (or mu-plugin), not the products.

**Storage & keys:** each bar stores under **`footer_x_<id>_columns`** in `fw_theme_settings_options:unysonplus`, the same shape as `main_footer_columns` (`{count,'N':{…}}`). Its prefix is `footer_x_<id>`, so `<prefix>_split` / `<prefix>_auto` / `<prefix>_justify` / `<prefix>_col_i` all apply exactly as documented above.

**How it wires (parent theme — already built; you only register the filter):** `unysonplus_footer_extra_bars()` (`inc/includes/footer-builder.php`) normalizes the filter list → `id => {label,max,prefix}`; `footer-settings.php` splices one sub-tab per bar (built from `unysonplus_footer_columns_field(prefix,max,1)`) before Copyright; `template-parts/footer-builder.php` loops the **same** list, rendering each `unysonplus_render_footer_section()` between Post-Footer and Copyright. One list drives tabs + render (never desync), and Copyright is appended **after** the loop in both, so it's structurally always last.

---

## Pre-Footer (`footer-pre.php`, stored under `pre_footer_columns`)

Renders only when a column has content.
- `pre_footer_presets` — **Type** `preset-loader` (`preset_group: pre_footer_columns`).
- `pre_footer_columns` — columns control, `max=6`, `default_count=1`. Sub-keys: `pre_footer_split`/`pre_footer_layout`, `pre_footer_col_1..6`.
- `pre_footer_custom_styling` — shared Custom Styling block (prefix `pre_footer`; see below).

## Main Footer (`footer-main.php`, stored under `main_footer_columns`)

Always-on footer body. Renders when a column has content.
- `main_footer_presets` — **Type** `preset-loader` (`preset_group: main_footer_columns`).
- `main_footer_columns` — columns control, `max=6`, `default_count=3`. Sub-keys: `main_footer_split`/`main_footer_layout`, `main_footer_col_1..6`.
- `main_footer_custom_styling` — shared Custom Styling block (prefix `main_footer`).

## Post-Footer (`footer-post.php`, stored under `post_footer_columns`)

Renders only when a column has content.
- `post_footer_presets` — **Type** `preset-loader` (`preset_group: post_footer_columns`).
- `post_footer_columns` — columns control, `max=6`, `default_count=1`. Sub-keys: `post_footer_split`/`post_footer_layout`, `post_footer_col_1..6`.
- `post_footer_custom_styling` — shared Custom Styling block (prefix `post_footer`).

## Copyright (`footer-copyright.php`, stored under `copyright_settings`)

Bottom-most strip. Enabled by default. `multi-picker` gated by an enable switch.

### Enable Copyright Section — picker `enabled`
- **Type**: `switch`. **Default** `yes`. right `{value:'yes',label:'Yes'}`, left `{value:'no',label:'No'}`.
- **Saved value shape**: `[ 'enabled' => 'yes', 'yes' => { copyright_columns:{…}, copyright_custom_styling:{…} } ]`

When `yes`:
- `copyright_columns` — columns control, `max=3`, `default_count=1`, with a Column 1 default: one `text` element `&copy; {{current_year}} <site name>. All rights reserved.` Sub-keys: `copyright_split` (2–3 cols), `copyright_col_1..3`.
- `copyright_custom_styling` — shared Custom Styling block (prefix `copyright`).
- `copyright_presets` — **Type** `preset-loader` (`preset_group: copyright_settings`) — sits above `copyright_settings`.

---

## Footer column element popup (`unysonplus_footer_column` → `addable-popup`)

Each footer column is an `addable-popup`. Per added item:

### Picking the element type — do NOT default to Custom HTML (REQUIRED)

The **Element** picker defaults to **`custom_html`**, so it's tempting to paste everything as raw HTML. **Don't.** Classify each piece of column content and pick the semantic element; **Custom HTML is the last resort**, only for bespoke markup no element covers.

| Column content | Correct element |
|---|---|
| A list of links / a nav | **Menu** — a registered WP menu (Appearance → Menus), picked via `menu_id` — best when the same menu is reused/managed centrally. Or a **Heading** element (the column title) + a stack of **Link** elements — atomic, inline links (`link_label` + `link_url` + `link_target`) stored on each element, so a link can never vanish from a missing menu object, and each is reordered / restyled independently. The Site Converter maps footer link columns to a **Heading + Link stack** for exactly that reason. Never custom HTML for links. |
| A logo image | **Footer Logo** (or Logo) |
| A heading, paragraph, brand blurb, rich text, the © line | **Text** (`wp-editor`; `wpautop` preserves block tags like `<h5>`) |
| A row of social icons | **Social Icons** |
| An email signup form ("Stay Connected" + email field + button) | **Newsletter** — the working AJAX signup (`newsletter` shortcode); set Heading / Email Placeholder / Button Label. Never Custom HTML for a signup. |
| Phone / email / address with an icon | **Icon Text** (or Phone) |
| A search box | **Search** · a registered widget area → **Widget Area** · a whole builder section → **Builder Section** · a reusable snippet → **Snippet** |
| Bespoke markup no element covers (e.g. an image/badge strip) | **Custom HTML** — only here |

Rule of thumb: **links → Menu, words → Text, logo → Footer Logo; Custom HTML only when nothing else fits.** Tag any element needing CSS with its **CSS Class** field (`element_css_class`) — it lands on the `.footer-element` wrapper (`.footer-element.<class>`) — rather than wrapping the content in a classed `<div>`. Menu elements render `.builder-menu-list`; Text elements render `.builder-text-element`, so target those (scoped by your element class) in Custom CSS.

*Worked example — a link column* = a **Heading** element (`Bingo`, level `h3`) **+ several Link** elements (each Label + URL), stacked. (A registered **Menu** works too when the links are centrally managed.) A compliance-badge strip stays **Custom HTML** (an image row has no element). The © bar = **Text** (© line) + **Menu** (a "Footer Legal" menu).

### Element — `element_type` (multi-picker, picker `element` = select)
- **Default**: `custom_html`
- **Choices**:

| value | label |
|---|---|
| `logo` | Logo |
| `footer_logo` | Footer Logo |
| `menu` | Menu |
| `menu_area` | Menu Area |
| `heading` | Heading (a single heading; text via `heading_text`, level `h2`–`h6` via `heading_level`, default `h3`) |
| `link` | Link (a single inline link; `link_label`, `link_url`, `link_target` = `_self`/`_blank`) |
| `cta_button` | CTA Button |
| `icon_text` | Icon Text |
| `search` | Search |
| `social_icons` | Social Icons |
| `newsletter` | Newsletter |
| `custom_html` | Custom HTML |
| `text` | Text |
| `widget_area` | Widget Area |
| `back_to_top` | Back to Top |
| `builder_section` | Builder Section |
| `snippet` | Snippet |

**Addon-registered elements** also appear here when their extension is active — e.g. the WooCommerce extension adds a **Mini Cart** (`mini_cart`, context `both`). Extensions register via the `unysonplus_hf_elements` filter (`{label, context:'header'|'footer'|'both', options}`) and render via `add_action('unysonplus_render_hf_element_<slug>', …)`. See [extensions/woocommerce.md](../extensions/woocommerce.md) for the reference implementation.

- **Saved value shape**: `[ 'element' => 'text', '<element>' => {…sub-options…} ]`
- **Per-element sub-options**:
  - `heading` → `heading_text` (text), `heading_level` (select `h2`/`h3`/`h4`/`h5`/`h6`, default `h3`),
    `heading_icon` (`icon-v2`, default `{type:none}`) — an optional mark before the text (a pin over an
    address column, a clock over opening hours). Renders `<{level} class="footer-links-title hf-heading">`,
    gaining `hf-heading--has-icon` plus a `<span class="hf-heading__icon-wrap" aria-hidden="true">` when an
    icon is set; gap `--hf-heading-icon-gap` (default `.5rem`). Use it above a stack of `link` elements to
    title a column. See [header.md](header.md) for the full note.
  - `link` → `link_label` (text), `link_url` (text — full URL or in-page anchor), `link_target` (select `_self` Same tab / `_blank` New tab, default `_self`). Renders one `<a class="footer-link hf-link">` (New tab adds `rel="noopener noreferrer"`); stack several under a `heading` to build a link column. Replaces the old compound `links` element.
  - `cta_button` → `cta_text` (text, default `Get Started`), `cta_link` (text, default `#`), `cta_style` (`button-style-picker` from Theme Settings → Buttons; fallback select `filled` Filled/`outline` Outline/`pill` Pill (Rounded)), `cta_size` (`button-style-picker` sizes).
  - `icon_text` → `icontext_icon` (icon-v2), `icontext_text` (text), `icontext_link_type` (select: `none` No link, `url` Website URL, `email` Email (mailto:), `phone` Phone (tel:); default `none`), `icontext_link` (text).
  - `custom_html` → `custom_html_content` (textarea).
  - `menu` → `menu_id` (select; existing WP nav menus).
  - `menu_area` → `menu_location` (select; default `primary`; `primary` Primary menu, `secondary` Secondary menu, `footer` Footer menu, + registered locations).
  - `text` → `text_content` (`wp-editor`; supports `{{current_year}}`).
  - `widget_area` → `sidebar_id` (select; default `sidebar-right`; registered sidebars incl. `footer-1..5`).
  - `footer_logo` → `footer_logo_image` (upload), `footer_logo_width` (unit-input `rem`,`px`,`em`, default `{value:'12.5',unit:'rem'}`), **`footer_logo_show_title`** (switch, default `no` — show the site title as a wordmark beside the image, an image+text **lockup** like the header logo), **`footer_logo_title`** (text, default `''` — optional wordmark text; empty = the Site Title). Re-resolved from `attachment_id` on the current site at render (portable, no cross-site 404 — see the logo-portability note in `theme-settings/header.md`); falls back to the text logo when the attachment isn't present here. SVG supported. **Renders**: `.footer-logo-link` (+ `.footer-logo-link--lockup` when the title is on) wrapping `img.footer-logo-img` + `span.footer-logo-title`. Use this for a brand mark **+ wordmark** footer column — do NOT hand-build it as a `text` element with an inline `<img>` (that's a hack; this is the editable native element).
  - `back_to_top` → `back_to_top_text` (text, default `Back to Top`; empty = arrow only).
  - `builder_section` → `builder_post_id` (select; saved layouts).
  - `snippet` → `snippet_id` (select; published Snippets).
  - `logo`, `search`, `social_icons` → no extra options.

- **Saved value shapes for programmatic construction** (what a build script must write, not just the type name):
  - `icon_text` → `icontext_icon` is an **icon-v2** whose stored value is `{ 'type' => 'icon-font', 'icon-class' => '<class>' }`; the renderer reads `icontext_icon['icon-class']`. The theme ships **Font Awesome**, so use FA classes: `fas fa-location-dot` (address), `fas fa-phone`, `fas fa-clock`, `fas fa-moon`, `fas fa-envelope`. `icontext_link_type`+`icontext_link` make it a real `mailto:`/`tel:`/URL link.
    Example item: `['element_type' => ['element' => 'icon_text', 'icon_text' => ['icontext_icon' => ['type'=>'icon-font','icon-class'=>'fas fa-phone'], 'icontext_text' => '+1 (555) …', 'icontext_link_type' => 'phone', 'icontext_link' => '']]]`.
  - `social_icons` → no per-element options; it renders the profiles from **Theme Settings → Social** (`general_social` — each item `{ 'icon' => ['type'=>'icon-font','icon-class'=>'fab fa-instagram'], 'url' => '…' }`). Set the profiles there first, or no icons render.
  - `menu` → `menu_id` is the WP menu **term id** (or the menu **name/slug** `wp_get_nav_menu_object()` accepts). Create the menu with `wp_create_nav_menu()` + `wp_update_nav_menu_item()` first, then reference it.
  - `cta_button` → `cta_style`/`cta_size` are a **button-style-picker** storing the chosen preset slug (e.g. `'filled'`/`'outline'`/`'pill'`); the picker's choices come from Theme Settings → Buttons.
  - `text` → `text_content` is raw WYSIWYG HTML; runs through `wpautop`+`do_shortcode`. A footer column **title** belongs in a **Heading** element (not typed as a heading here), and links belong in **Link** elements or a **Menu**, not typed as a `<ul>` in Text.
  - `custom_html` → `custom_html_content` runs `do_shortcode()` (so `[wc_mini_cart …]` etc. work). Reserve it for markup with no native element (e.g. a newsletter `<form>`).

- **Rendered output / CSS hook per element** (every element is wrapped in `.footer-element.footer-element--<type>` + your `element_css_class`; target the inner node):
  | element | renders | inner hook |
  |---|---|---|
  | `logo` / `footer_logo` | the site logo lockup / footer image | `.site-logo` / `.footer-logo img` |
  | `menu` | the chosen WP menu as a `<ul>` | `.builder-menu-list` |
  | `menu_area` | the theme menu at a location (primary → inline nav) | `.builder-menu-list` / theme nav |
  | `heading` | a single `<h2>`–`<h6>` (the chosen level) with the heading text | `.footer-links-title.hf-heading` |
  | `link` | a single `<a>` (Label → URL; New tab adds `rel="noopener noreferrer"`) | `.footer-link.hf-link` |
  | `text` | WYSIWYG HTML (`wpautop`+`do_shortcode`) | `.builder-text-element` |
  | `icon_text` | `<i class="icon-class">` + text, optionally linked (`mailto:`/`tel:`/URL; external → new tab) | `.icon-text` (icon `<i>` + `<span>`) |
  | `social_icons` | Theme Settings → Social profiles as icon links | `.social-icons a` |
  | `cta_button` | a themed button | `.btn` (+ chosen style/size classes) |
  | `search` | a WP search form | `.search-form` |
  | `custom_html` | raw HTML, `do_shortcode`'d | `.footer-custom-html` |
  | `widget_area` | a registered sidebar's widgets | `.widget` |
  | `back_to_top` | a scroll-to-top link (arrow + optional text) | `.footer-back-to-top` |
  | `builder_section` | a saved page-builder layout, `do_shortcode`'d | `.up-builder-section` |
  | `snippet` | a published Snippet's output | (snippet markup) |
  - **Shared per item:** `visibility` (device hide checkboxes) and `element_css_class` (lands on the `.footer-element` wrapper). The header uses the SAME element set + shapes (see [header.md](header.md)); differences are only the extra header-only types (`phone`, `spacer`, `divider`).

### visibility — `visibility`
- **Type**: `checkboxes`. **Default** `[]`. **Choices**: `hide-xs` Mobile (< 768px), `hide-sm` Tablet (768–991px), `hide-md` Desktop (≥ 992px).

### CSS Class — `element_css_class`
- **Type**: `text`. **Default** `''`. Lands on the element's `.footer-element` wrapper.
- **Use it for per-element spacing AND alignment via utility classes** instead of child CSS:
  - **Spacing** — spacing-scale classes (`mt-3`=1rem, `mt-4`=1.5rem, `mt-5`=3rem; `mt-`/`mb-`/`pt-`/`pb-`,
    names `0`–`12`), e.g. `mt-4` on a `social_icons` element for a gap above it.
  - **Alignment** — the **copyright bar auto-aligns by column count** (1 col = centered, 2 = left|right,
    3+ = left|center|right) via `unysonplus_copyright_auto_align_class()`, so a `© …` line needs no
    class. Override one column with a text-align utility on its `element_css_class` (`text-start` /
    `text-center` / `text-end`, Bootstrap, theme-shipped) — deeper in the DOM, so it wins. Widget
    columns keep their natural left alignment (no count-based auto-align).
  - Every header/footer element has this field — reach for it + a utility to space/align/tweak an
    element, rather than a `.footer .builder-… {…}` rule in the child theme.

---

## Shared "Custom Styling" block (`{prefix}_custom_styling`)

Footer sections call `unysonplus_footer_custom_styling($prefix)` (alias of `unysonplus_hf_custom_styling`). A `multi-picker` gated by an enable switch.

### Enabled — picker `enabled`
- **Type**: `switch`. **Default** `no`. right `{value:'yes',label:'Yes'}`, left `{value:'no',label:'No'}`.
- **Saved value shape**: `[ 'enabled' => 'yes'|'no', 'yes' => { …4 groups… } ]`

When `yes`, reveals 4 container-only groups:
- `{prefix}_grp_layout`:
  - `{prefix}_container` — `image-picker`, default `container`. **Choices**: `container` Fixed Width, `container-fluid` Full Width.
  - `{prefix}_padding` — `spacing` (mode `padding`, responsive utility classes).
  - `{prefix}_valign` — `select` (footer bars only; hidden for header bars), default `''` Top. **Choices**: `''` Top (default) / `center` Middle / `end` Bottom — the row's `align-items` (`footer-row--valign-center|end`, theme 2.5.97). A lead heading beside a link row usually sits on a shared BASELINE in a source (`align-items:end`); the converter reads it from the main row (PHP `footer_row_valign`).
- `{prefix}_grp_appearance`:
  - `{prefix}_background` — `background-pro` (video disabled).
  - `{prefix}_typography` — `typography` (family/size/weight/line-height/letter-spacing/color).
  - `{prefix}_link_color` — compact color (kind `text`).
- `{prefix}_grp_borders`:
  - `{prefix}_border` — `multi-inline` border row: `{ width:{value,unit}, style, color:{predefined,custom} }`; `style` select **Choices** `solid` Solid, `dashed` Dashed, `dotted` Dotted, `double` Double. Shows only when width+color set.
  - `{prefix}_border_sides` — `image-picker` multiple, default `['top']`. **Choices**: `top` Top, `right` Right, `bottom` Bottom, `left` Left.
  - `{prefix}_border_extent` — `multi-picker` (inline), default `{mode:'full'}`. Picker `mode` **Choices**: `full` Full Width, `container` Container Width, `custom` Custom Width. `custom` reveals `{prefix}_border_extent_width` (unit-input `px`,`rem`,`em`,`%`). **Gotcha:** `container`/`custom` render the top/bottom line as a **centered `::before`/`::after` pseudo-element** capped at the max width (the section's own `border-top` stays `0` — verify the *pseudo*). Use this to reproduce a source's container-width `border-t` divider (e.g. a copyright hairline).
- `{prefix}_grp_advanced`:
  - `{prefix}_css_class` — `text`, default `''`.

### The 7 blocks — prefix → option key (header + footer share the same builder)

| Section | `$prefix` | Option key | Builder |
|---|---|---|---|
| Header main bar | `main` | `main_custom_styling` (in `header_main`) | `unysonplus_hf_custom_styling('main')` |
| Header topbar | `topbar` | `topbar_custom_styling` (in `header_topbar`) | `unysonplus_hf_custom_styling('topbar')` |
| Header bottombar | `bottombar` | `bottombar_custom_styling` (in `header_bottombar`) | `unysonplus_hf_custom_styling('bottombar')` |
| Footer — pre | `pre_footer` | `pre_footer_custom_styling` | `unysonplus_footer_custom_styling('pre_footer')` |
| Footer — main | `main_footer` | `main_footer_custom_styling` | `unysonplus_footer_custom_styling('main_footer')` |
| Footer — post | `post_footer` | `post_footer_custom_styling` | `unysonplus_footer_custom_styling('post_footer')` |
| Footer — copyright | `copyright` | `copyright_custom_styling` | `unysonplus_footer_custom_styling('copyright')` |

### Programmatic value shapes (build-script — the `yes` group leaves flatten, groups are NOT stored)

`fw_set_db_settings_option('<option key>', [...])` with:
```php
[ 'enabled' => 'yes',
  'yes' => [
    '<prefix>_container'  => 'container',            // or 'container-fluid'
    '<prefix>_padding'    => [ /* spacing: 'top'/'right'/'bottom'/'left' => e.g. 'pt-9' (scale slug) */ ],
    '<prefix>_valign'     => '',                     // footer bars: '' top | 'center' | 'end'
    '<prefix>_background'  => [ 'color' => [ 'value' => [ 'predefined' => '', 'custom' => '#fdf2f8' ] ],
                               'gradient' => [ 'data' => [ 'type'=>'linear','angle'=>90,'stops'=>[] ] ],
                               'image' => [ 'src'=>[], 'position'=>'center center', 'size'=>['selected'=>'cover','custom'=>''], 'repeat'=>'no-repeat', 'attachment'=>'scroll' ],
                               'advanced' => [] ],
    '<prefix>_typography'  => [ 'family'=>'Quicksand', 'variation'=>'regular', 'size'=>14,
                               'line-height'=>1.6, 'letter-spacing'=>0, 'color'=>'rgba(157,23,77,.8)' ],
    '<prefix>_link_color'  => [ 'predefined' => 'text-primary', 'custom' => '' ],   // compact color (or a hex in custom)
    '<prefix>_border'      => [ 'width'=>['value'=>'','unit'=>'px'], 'style'=>'solid', 'color'=>['predefined'=>'','custom'=>''] ],
    '<prefix>_border_sides'=> [ 'top' ],
    '<prefix>_border_extent' => [ 'mode' => 'full' ],   // full | container | custom(+ _border_extent_width)
    '<prefix>_css_class'   => '',
  ],
]
```
- **This is where a header/footer bar's TEXT size/color, LINK color, BACKGROUND, PADDING and BORDERS belong** — not a `.footer .builder-text-element{…}` child rule. Resolved to CSS by `inc/includes/hf-custom-css.php` (scoped to that section), so it's editable + rebrandable.
- Set `<prefix>_typography` to the source's *measured* footer text spec (size/weight/color) — e.g. the fixture-01 source footer is `14px / rgba(157,23,77,.8)` body, so that goes in `main_footer_custom_styling.yes.main_footer_typography`, not child CSS.

---

## Footer Widgets (`footer-widgets.php`, stored under `footer_widgets`) — legacy widgetized layout

A `multi-picker` gated by an enable switch. (Separate legacy control; not one of the five sub-tabs above.)

### Footer Widgets — picker `enabled`
- **Type**: `switch`. **Default** `yes`. right `{value:'yes',label:'Yes'}`, left `{value:'no',label:'No'}`.
- **Saved value shape**: `[ 'enabled' => 'yes'|'no', 'yes' => { widget_group:{ style:{…}, container:'…' } } ]`

When `yes` → group `widget_group`:

### Style — `style` (nested multi-picker, picker `selected` = select)
- **Type**: `select`. **Default** `col-md-4`
- **Choices**:

| value | label |
|---|---|
| `col-md-12` | 1 column |
| `col-md-6` | 2 equal columns |
| `col-md-6-a` | 2 columns (2/3 + 1/3) |
| `col-md-6-b` | 2 columns (1/3 + 2/3) |
| `col-md-4` | 3 equal columns |
| `col-md-4-a` | 3 columns (1/4 + 1/2 + 1/4) |
| `col-md-4-b` | 3 columns (1/4 + 1/4 + 1/2) |
| `col-md-4-c` | 3 columns (1/3 + 1/6 + 1/2) |
| `col-md-3` | 4 equal columns |
| `col-md-5` | 5 equal columns |

### Container — `container`
- **Type**: `image-picker`. **Default** `container`
- **Choices**:

| value | label |
|---|---|
| `container` | (Fixed-width container thumbnail) |
| `container-fluid` | (Full-width container thumbnail) |

- **Notes**: Container layout for the widget rows. Column content is filled from WordPress footer widget areas (`footer-1..5`).

---

## Auditing real-world footers against these options

Before rebuilding a source site's footer, measure it rather than eyeballing it:

```bash
cd tools/chrome-survey
node survey.mjs --urls ../converter-trainer/sites/a second AI-page generator.txt --out out/a second AI-page generator.json
node digest.mjs out/a second AI-page generator.json --section anatomy
```

The measurement that matters most here is the **column ratio**. The rows on this page are each driven
by a split-slider (count + widths + names, up to 6 columns, *any* ratio), so a wide brand column beside
narrow link columns is reproducible exactly — but only once you know the ratio. `survey.mjs` records the
normalised widths plus an `equal` flag; `digest.mjs` reports the distribution, and scores every footer
construct it finds against
[`tools/chrome-survey/capability-map.json`](../../tools/chrome-survey/capability-map.json), which maps
each one to the option on this page that reproduces it. Keep that map in sync when an option here
changes. See [`tools/chrome-survey/README.md`](../../tools/chrome-survey/README.md).

## Watermark Text — `footer_wordmark` (theme 2.6.53+, full option set 2.6.55, own tab 2.6.56)

**Where:** Theme Settings → Footer → **Watermark** tab (after Copyright); options file
`framework-customizations/theme/options/footer-watermark.php`. Before 2.6.56 it sat under Footer Layout — the
option ids never changed, so saved values carry over.

An oversized wordmark (usually the site name, or the logo) set edge to edge across the footer — the "giant
footer text" style. Decorative only: rendered `aria-hidden`, never a heading. Code:
`inc/includes/footer-wordmark.php` (`unysonplus_footer_wordmark_cfg()`, `unysonplus_footer_wordmark_html( $slot )`);
slots are printed by `template-parts/footer-builder.php` (before / behind-body / before-copyright) and
`footer.php` (after / behind-all). The footer gets `footer--has-wordmark` and clips it.

- **Type**: `multi-picker`, picker `enabled` (`yes`/`no`, default `no`); the `yes` branch holds:

| key | type | default | choices / notes |
|---|---|---|---|
| `footer_wordmark_source` | multi-picker (2.6.57) | `{source:'text'}` | picker `source` = `text` · `image`; reveals `text.footer_wordmark_text` (text; empty = the Site Title, entities decoded, one line) or `image.footer_wordmark_image` (upload, images only; the text styles do not apply). Shape: `{ source:'text', text:{ footer_wordmark_text:'…' }, image:{ footer_wordmark_image:{…} } }`. The flat 2.6.55 keys are still read |
| `footer_wordmark_placement` | select | `after` | `before` · `behind-body` (behind Pre/Main/Post-Footer) · `before-copyright` · `after` · `behind-all`. Legacy `below` → `after`, `behind` → `behind-all` |
| `footer_wordmark_valign` | select | `bottom` | `top` · `center` · `bottom` (the two Behind placements) |
| `footer_wordmark_crop` | slider 0–60 | `22` | % of the letter height cut off — at the top for `before`, else the bottom / aligned edge |
| `footer_wordmark_width` | select | `full` | `full` · `container` · `custom` (+ `footer_wordmark_max_width`, px) |
| `footer_wordmark_style` | select | `fade` | `fade` · `fill` · `gradient` · `outline` · `outline-fade` |
| `footer_wordmark_color` / `_color_2` | compact colour | empty | start colour (empty = footer TEXT colour, `currentColor`) / gradient end (empty = transparent) |
| `footer_wordmark_angle` | slider 0–360 | `90` | gradient angle |
| `footer_wordmark_opacity` | slider 2–100 | `10` | strength % |
| `footer_wordmark_stroke` | slider 0.5–6 | `1` | outline thickness px |
| `footer_wordmark_font` / `_weight` | select | `heading` / `800` | `heading`·`body` / 300–900 |
| `footer_wordmark_tracking` | slider −10–30 | `-2` | letter spacing in hundredths of an em |
| `footer_wordmark_uppercase` / `_italic` | switch | `yes` / `no` | |
| `footer_wordmark_effect` | multi-picker | `{effect:'none'}` | picker `effect` = `none` · `reveal` (+ the Animation Engine's `image_fill` · `marquee` · `parallax` · `sheen` · `ripple` · `split` · `write_on`); each choice reveals its own settings |
| `footer_wordmark_accent` | multi-picker (2.6.84) | `{motion:'none'}` | picker `motion` = `none` · `peek` · `drop` · `spin`; each reveals `footer_wordmark_accent_image` (upload, images only), `footer_wordmark_accent_x` (slider 0–100, `50`: % across the wordmark), `footer_wordmark_accent_size` (slider 40–400 px, `140`; capped at `22cqi` of the wordmark). Renders `span.footer-wordmark__accent.footer-wordmark__accent--{motion}` > `img` inside the wordmark, on its top edge; the wordmark gets `footer-wordmark--has-accent` and the script adds `.is-in` at 35% in view. Peek clips at the edge so the picture rises from behind the letters. Reduced motion: shown in place |
| `footer_wordmark_hide` | checkboxes | `[]` | `hide-xs` · `hide-sm` · `hide-md` (own media rules) |
| `footer_wordmark_link` | text | `''` | optional URL; the link stays `aria-hidden` / `tabindex=-1` |

- **Animation Engine effects** (AE 1.6.46, `includes/footer-wordmark-effects.php`, runtime `static/footer-wordmark/footer-wordmark-fx.{css,js}`, loaded only when the chosen effect is one of them). Settings: `image_fill` → `fwm_fill_image` (upload), `fwm_fill_pan` (switch), `fwm_fill_pan_speed` (5–100), `fwm_fill_pan_dir` (`horizontal`·`vertical`·`diagonal`); `marquee` → `fwm_mq_speed` (5–100), `fwm_mq_dir` (`left`·`right`); `parallax` → `fwm_plx_strength` (0–100; the letters trail the scroll and land in place at the page end); `sheen` → `fwm_sheen_color`, `fwm_sheen_size` (40–500 px); `ripple` → `fwm_rip_stagger` (10–200 ms), `fwm_rip_from` (`start`·`center`·`end`); `split` → `fwm_split_dur` (0.4–4 s); `write_on` → `fwm_write_dur` (0.6–8 s; an `.svg` image wordmark is inlined and its shapes stroke-drawn, then filled; text is written as an outline that fills). Before 1.6.46 the include was never loaded and the runtime files did not exist, so the first four effects never appeared.
- **Extension seam** (the Animation Engine adds its effects through it):
  `unysonplus_footer_wordmark_effects` (effect id → label, added to the picker), `unysonplus_footer_wordmark_effect_options`
  (effect id → its option array, revealed under that choice; saved as `footer_wordmark_effect.<id>`),
  `unysonplus_footer_wordmark_fit` (`( true, $effect, $cfg )` → return false to keep the natural width; prints
  `data-fwm-fit="no"`), and the action `unysonplus_footer_wordmark_rendered( $cfg )` after the markup (load assets
  there; `$cfg['effect_settings']` holds the chosen effect's settings). The wrapper carries
  `footer-wordmark--fx-{id}` and `data-fwm-fx`.
- **Sizing**: CSS guesses the size from container units and the character count (`--fwm-chars`), then a script fits the
  real glyphs to the box (minus padding) after the web font loads, and again on resize.
- **Gotcha**: hide the letter fill with `-webkit-text-fill-color: transparent`, never `color: transparent` —
  `--fwm-color` defaults to `currentColor`, so a transparent `color` made the Fade style invisible (fixed 2.6.54).
