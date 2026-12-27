<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# Theme Settings → Header

Authoritative reference for every Header option (Theme Settings → Header). Sub-tabs: **Identity**, **Layout**, **Menu**, **Mega Menu** (only when the Mega Menu extension is active, spliced right after Menu), **Top Bar**, **Main Header**, **Bottom Bar**. Every choice value below is verbatim.

---

## Identity (`header-identity.php`, stored under `header_logo`)

`header_logo` is a `multi` wrapper containing two groups (`group_logo`, `group_favicon` — container ids only, not stored).

### Logo Type — `logo_type`
- **Type**: `multi-picker` (inline; picker sub-option `logo_type` = `image-picker`)
- **Default**: `simple` if the site already has a WP Custom Logo (`get_theme_mod('custom_logo')`), else `custom`
- **Choices**:

| value | label |
|---|---|
| `custom` | Custom Logo Layout (icon + text) |
| `simple` | Simple Logo (image) |

- **Saved value shape**: `[ 'logo_type' => 'simple'|'custom', 'simple' => {…}, 'custom' => {…} ]` — only the chosen branch's sub-options are populated.
- **Notes**: Simple = uploaded image (two-way synced with WP Custom Logo). Custom = text wordmark + optional icon lockup. Frontend reads via `unysonplus_header_logo_cfg()` (flattens nested + legacy flat).

#### Simple Logo sub-options (revealed when `logo_type = simple`)
- `image` — **Type** `upload` (images_only). Main logo; two-way synced with WP Custom Logo.
- `image_2x` — **Type** `upload` (images_only). Retina/2× version (srcset).
- `sticky_image` — **Type** `upload` (images_only). Alternate logo when header sticks.
- `mobile_image` — **Type** `upload` (images_only). Logo below 768px.
- `transparent_image` — **Type** `upload` (images_only). Logo while header transparent/overlaying hero.
- `alt` — **Type** `text`. **Default** `''`. Alt text; falls back to Site Title.
- `width` — **Type** `unit-input` (units `px`,`rem`,`em`). **Default** `{value:'',unit:'px'}`. Empty = auto to header height.
- `logo_tagline_show` — **Type** `switch`. **Default** `yes`. Image logo only: prints the tagline (Header → Identity tagline, else the WordPress Tagline) as a separate `.site-description` line under the logo. Set `no` when the logo artwork already carries its own tagline, or any site with a WordPress Tagline grows an extra line beneath the logo. Stored **inside the simple branch**: `header_logo.logo_type.simple.logo_tagline_show`. A value written anywhere else is read by the front end (the config is flattened) but is NOT the form's field, so the next Theme Settings save writes the form's own value (default `yes`) and the tagline reappears.

> **Logo images are portable (no cross-site 404s).** Every logo image — Simple `image`/`image_2x`/`sticky`/`mobile`/`transparent`, and the Footer Logo element — is **re-resolved from its `attachment_id` on the CURRENT site at render time** (`unysonplus_upload_option_src()`), never the URL stored at save time. If the attachment isn't present on this site (cloned/migrated/deployed), the logo falls back to the **text logo** instead of emitting a dead URL. **Implication for builders:** to ship a logo with a demo / cloned / starter site, **sideload the image into the target site's Media Library** (so a real `attachment_id` exists there) — do NOT rely on a hardcoded URL or an attachment id from another install. **SVG logos are fully supported**: uploads are sanitized + flattened (Illustrator `<style>`/class exports → presentation attributes), PostScript font names normalized, negative radii fixed, and SVG attachments get metadata/preview (shortcodes ext ≥ 1.12.7). Outline text in Illustrator (Type → Create Outlines) for font-independent fidelity.

#### Custom Logo Layout sub-options (revealed when `logo_type = custom`)
- `site_title` — **Type** `text`. **Default** `get_bloginfo('name')`. Synced with Settings → General → Site Title.
- `tagline_text` — **Type** `text`. **Default** `''`. Synced with Settings → General → Tagline.
- `logo_icon` — **Type** `icon-v2`. Optional brand mark (inline SVG).
- `logo_layout` — **Type** `image-picker`. **Default** `inline-left`. `blank:false`. **Choices**:

  | value | label |
  |---|---|
  | `icon-only` | Icon only (no text) |
  | `inline-left` | Inline — icon left |
  | `inline-right` | Inline — icon right |
  | `stacked-left` | Stacked — icon left |
  | `stacked-right` | Stacked — icon right |
  | `eyebrow-left` | Eyebrow — icon left |
  | `eyebrow-right` | Eyebrow — icon right |

  Icon only = just the Logo Icon, no visible text (the Site Title renders as a screen-reader-only accessible name; falls back to the text wordmark when no icon is picked); Inline = icon+title only (no tagline); Stacked = title with tagline under it; Eyebrow = small uppercase tagline above title.
- `logo_icon_frame` — **Type** `image-picker`. **Default** `none`. `blank:false`. **Choices**:

  | value | label |
  |---|---|
  | `none` | None (plain icon) |
  | `rounded` | Rounded box |
  | `squircle` | Squircle |
  | `circle` | Circle |
  | `square` | Square |
  | `hexagon` | Hexagon |

- `title_font` — **Type** `typography` (family only). **Default** `{family:''}`. The text wordmark's own
  face. Emits `--site-title-font`, which `.site-title` / `.navbar-brand` consume, falling back to
  `--font-heading`. A brand wordmark is very often set in a face of its own, which is why this sits here
  rather than with the site typography — and why the Site Converter always writes the measured face into
  it instead of the residual `logo_custom_css` (that path carried only serif/mono/quoted stacks, so a
  display sans was silently skipped).
- `title_size` — **Type** `unit-input` (`px`,`rem`,`em`). **Default** `{value:'',unit:'rem'}`.
- `title_weight` — **Type** `select`. **Default** `''`. **Choices**:

  | value | label |
  |---|---|
  | `` | Default |
  | `300` | Light (300) |
  | `400` | Regular (400) |
  | `500` | Medium (500) |
  | `600` | Semibold (600) |
  | `700` | Bold (700) |
  | `800` | Extrabold (800) |
  | `900` | Black (900) |

- `color` — **Type** `predefined-colors-color-picker-compact`. **Default** `{predefined:'',custom:''}`. **Saved shape** `{predefined:'text-{slug}',custom:'#hex}`. Choices = palette presets (`text-{slug}` from `unysonplus_option_color_palette()`, live).
- `tagline_color` — same as `color` (palette-preset compact). Header tagline color.
- `logo_icon_color` — same as `color`. Empty = inherit Site Title Color. Also sets the frame's border color (`currentColor`).
- `logo_icon_frame_bg` — **Type** `predefined-colors-color-picker-compact`. **Default** `{predefined:'',custom:''}`. Fill color of the **frame tile** (when `logo_icon_frame` ≠ `none`) — e.g. a **white "app-icon" tile** behind a colored mark. Emitted as `background-color` on `.site-logo__mark--framed`, so an image-based mark (set via `logo_custom_css` `background-image`) shows on top of the tile. Empty = the default subtle tint. (The frame itself uses `background-color` — not the `background` shorthand — so it never wipes a mark's `background-image`.)
- `logo_icon_size` — **Type** `unit-input` (`px`,`rem`,`em`). **Default** `{value:'',unit:'em'}`. Empty ≈ 1.4em. Drives the frame tile size (`2.2em` of this).
- `logo_custom_css` — **Type** `code-editor` (`mode:css`). **Default** `''`. Hooks: `.site-logo__mark`, `.site-logo__mark--framed`, `.site-logo__eyebrow`, `.site-logo__sub`, `.site-title-text`, `.site-title`.

### Favicon / Site Icon — `favicon`
- **Type**: `upload` (images_only)
- **Default**: empty
- **Notes**: Square 512×512 recommended. Two-way synced with WP Site Icon. Shared by both logo types.

---

## Layout (`header-layout.php`)

### Header Presets — `header_presets`
- **Type**: `preset-loader` (`preset_group: header_layout`). Loads a whole-header look, then fine-tune below.

`header_layout` is a `multi` wrapper with one group `group_header_layout`.

### Header Layout Mode — `header_mode`
- **Type**: `multi-picker` (inline; picker sub-option `mode` = `image-picker`)
- **Default**: `{ mode: 'top' }`
- **Choices**:

| value | label |
|---|---|
| `top` | Top |
| `vertical` | Vertical Menu |
| `off-canvas-only` | Off-Canvas |
| `overlay` | Overlay |

- **Saved value shape**: `[ 'mode' => 'top', '<mode>' => {…revealed sub-options…} ]`
- **Notes**: Top = standard horizontal. Vertical = fixed side rail. Off-Canvas Only = hamburger always visible, no top bar. Overlay = hamburger opens fullscreen menu. Read via `unysonplus_header_layout_get()`.

#### `top` reveal → `header_design` (nested multi-picker, inline)
- `header_design` — **Type** `multi-picker`. **Default** `{ design: 'classic' }`. Picker `design` = `image-picker`. **Choices**:

  | value | label |
  |---|---|
  | `classic` | Classic |
  | `pill` | Floating Pill |
  | `card` | Elevated Card |
  | `centered` | Centered |

  **Saved shape** `[ 'design' => 'pill', 'pill' => {…} ]`. Each non-classic design reveals its own selects:
  - `pill` → `pill_width` (`hug` / `fixed`; default `hug`), `pill_radius` (`full` Full (pill) / `large` Large / `medium` Medium; default `full`), `pill_inset` (`none` None / `small` Small / `large` Large; default `none`), `pill_shadow` (`soft` Soft / `medium` Medium / `strong` Strong; default `medium`), plus three NUMERIC overrides that win over the presets when filled — `pill_offset` (unit-input `px`,`rem`,`em`; Top Offset, empty = `.75rem`), `pill_radius_custom` (exact corner radius), `pill_inset_custom` (exact left/right inset, also accepts `%`).
  - `card` → `card_radius` (`small` Small / `medium` Medium / `large` Large; default `medium`), `card_shadow` (`soft`/`medium`/`strong`; default `medium`), plus `card_offset` (Top Offset, empty = `1rem`) and `card_radius_custom` (exact corner radius), both overriding the presets when filled.

  > These design vars (`--header-design-radius` / `-inset` / `-offset` / `-shadow`) are resolved in
  > `inc/includes/layout.php` (`unysonplus_header_design_css_vars()`) and written onto the header
  > ELEMENT. Do NOT emit them from `theme-vars.php` as `:root` values — a `:root` value loses the
  > cascade to the preset every time.
  - `centered` → `centered_gap` (`tight` Tight / `normal` Normal / `roomy` Roomy; default `normal`).

#### `vertical` reveal → `vertical_side` + `vertical_width`
- `vertical_side` — **Type** `multi-picker` (popover). **Default** `{ side: 'left' }`. Picker `side` = `image-picker`. **Choices**: `left` (Left), `right` (Right). Read via `unysonplus_header_vertical_side()`.
- `vertical_width` — **Type** `unit-input` (`rem`,`px`,`em`). **Default** `{value:'16.25',unit:'rem'}`. Width of the fixed side rail.

#### `overlay` reveal → 9 fields
- `overlay_style` — **Type** `multi-picker` (popover). **Default** `{ style: 'panel' }`. Picker `style` = `image-picker`. **Choices**:

  | value | label |
  |---|---|
  | `panel` | Panel |
  | `radial` | Radial |
  | `concentric` | Concentric |

  Panel = plain centered list; Radial = items wrap a circular disc (reveals `radial_disc_bg` = `background-pro`, video disabled — the disc fill); Concentric = nested filled rings from a corner (reveals `overlay_corner`).
  - `overlay_corner` (revealed by `concentric`) — **Type** `select`. **Default** `tr`. **Choices**: `tr` Top Right, `tl` Top Left, `br` Bottom Right, `bl` Bottom Left.
- `overlay_color_mode` — **Type** `select`. **Default** `shade`. **Choices**:

  | value | label |
  |---|---|
  | `shade` | Shade |
  | `tint` | Tint |
  | `aurora` | Aurora |
  | `rainbow` | Rainbow |
  | `mono` | Mono |
  | `duotone` | Duotone |
  | `alternating` | Alternating |
  | `glass` | Glass |

- `overlay_duotone_color` — **Type** `predefined-colors-color-picker-compact` (kind `bg`; fallback `color-picker` default `#ec4899`). Inner-ring color for Duotone mode.
- `overlay_bg_opacity` — **Type** `slider`. **Default** `100`. `min:20, max:100, step:5`. Ring opacity.
- `overlay_background` — **Type** `background-pro` (video disabled). Overlay menu background (color/gradient/image).
- `overlay_align` — **Type** `select`. **Default** `center`. **Choices**: `center` Center, `left` Left, `right` Right. Panel-style editorial option: shifts the whole menu list to an edge and indents it from the viewport. Router emits drawer class `primary-navigation-drawer--align-<left|right>` (center = no class).
- `overlay_numbered` — **Type** `switch`. **Default** `no`. Prefixes each **top-level** item with a two-digit CSS counter (`01`, `02` …) — no markup, submenus excluded. Router emits drawer class `primary-navigation-drawer--numbered`.
- `overlay_aside_content` — **Type** `textarea`. **Default** `''`. Optional free-form block shown in a corner of the overlay — any text or HTML (a strapline, contact details, links, a shortcode). Rendered through `wpautop( wp_kses_post() )` + `do_shortcode()`; line breaks become paragraphs. Empty = no aside.
- `overlay_aside_position` — **Type** `select`. **Default** `br`. **Choices**: `br` Bottom Right, `bl` Bottom Left, `tr` Top Right, `tl` Top Left. The aside keeps this corner whatever the menu alignment; emitted as class `overlay-aside--<pos>` on the `<aside>`.

> `overlay_align` / `overlay_numbered` / `overlay_aside_*` are **Panel-style editorial options** (they load with `overlay-panel.css` and the Panel/builder drawer markup; Radial & Concentric ignore them). Read in the header router via `fw_akg('header_mode/overlay/<key>', $chrome, …)`; the aside is rendered by `unysonplus_render_overlay_aside()`, shared by the slot (`overlay-default.php`) and builder-authored overlay. (The aside was two fixed `overlay_aside_tagline` / `overlay_aside_contact` text fields in its first cut; the helper still folds a legacy pair into the content.)

### Off-Canvas / drawer (always present in `group_header_layout`)
- `offcanvas_content` — **Type** `addable-popup` (a header column; see "Header column element popup" below). Drawer/mobile panel content. Empty = default Off-Canvas menu (falls back to Primary).
- `offcanvas_trigger_icon` — **Type** `multi-inline`. **Default** `{ open:'', close:'' }`. `fw_multi_options`: `open` (icon-v2, title "Open"), `close` (icon-v2, title "Close"). **Saved shape** `[ 'open' => <icon>, 'close' => <icon> ]`. Empty open = hamburger bars; empty close = `×`.

### Structure & dimensions
- `container` — **Type** `select`. **Default** `container`. **Choices**: `container` Fixed Width, `container-fluid` Full Width.
- `container_width` — **Type** `unit-input` (`px`,`rem`,`em`). **Default** `{value:'',unit:'px'}`. (2026-08-02) The header bar's **CONTENT** width in Fixed-Width mode, independent of the site-wide Container Width — so the masthead can be narrower than the body (a common source pattern) without touching the global. Like the global setting it's the content width (gutter outside); empty = align with the global. Emitted as a header-scoped `--header-container-max` consumed by the `.site-header .fw-container` rule in `style.css` (falls back to `--container-max-desktop` when empty).
- `min_height` — **Type** `unit-input` (`rem`,`px`,`em`). **Default** `{value:'5',unit:'rem'}`. Main header row min height.
- `mobile_min_height` — **Type** `unit-input` (`rem`,`px`,`em`). **Default** `{value:'',unit:'rem'}`. Below 768px; empty reuses desktop.
- `mobile_breakpoint` — **Type** `select`. **Default** `lg`. **Choices**: `lg` Below 992px (tablet & phone), `md` Below 768px (phone only).
- **Collapses early when the menu does not fit** (theme 2.6.47, no option): above the breakpoint, `assets/js/navigation.js` measures the main header row and adds `header-nav-overflow` to the header when the row overflows, two columns overlap, or the top-level menu wraps onto a second line. That class switches the header to its collapsed state (inline menu + CTA hidden, toggle shown), re-checked on resize, load and font load. So a long menu (8+ items, or a 1200px container that cannot hold logo + menu + CTA) shows the hamburger instead of spilling over or wrapping to two rows. To keep the full menu, shorten it (nest items under a parent; legal pages go in the footer).
  - **Fixed in theme 2.6.52 — it used to collapse permanently on any menu with dropdowns.** The horizontal-overflow test was `ul.scrollWidth > ul.clientWidth`, and a `.sub-menu` is absolutely positioned, so it *is meant* to stick out past the list — and absolutely positioned descendants count toward `scrollWidth`. Measured on a real menu with 25 dropdowns: `scrollWidth 1094` vs `clientWidth 1021` at 1920px with nothing actually overflowing, so the header showed the hamburger at **every** width, 2400px included, and could never recover. The test now compares each top-level `<li>`'s rect against the list's own content box, which ignores the dropdowns. Verified after the fix on the same menu: inline at 1920/2400, collapsed at 1280/1440/1700 — and at those widths the menu genuinely wraps to a second line, confirmed by forcing it inline and screenshotting it. **If you touch this check, never use `scrollWidth` on a list that contains absolutely positioned children.**

### Position & motion (`group_behavior`)
- `header_position` — **Type** `select`. **Default** `static`. **Choices**:

| value | label |
|---|---|
| `static` | Static (scrolls away with the page) |
| `sticky` | Sticky (pins to the top on scroll) |
| `overlay` | Transparent overlay (sits over the first section, then pins) |

- `header_hide_on_scroll` — **Type** `switch`. **Default** `no`. Slide the header up on scroll down, reveal on scroll up (Sticky / Overlay only).

> Position is **orthogonal** to appearance: shrink / hide / a different look on scroll are separate
> options, so any combination is possible (e.g. a transparent overlay that frosts and shrinks once
> stuck). A per-page "Transparent" setting still overrides this for that page.

### Appearance — At Top (`group_attop`)
The resting look. Composes with any position/design.

- `bg_color` — **Type** `predefined-colors-color-picker-compact` (kind `bg`, picker `rgba-color-picker`; fallback `rgba-color-picker` default `''`). Main Header Background. Empty = transparent. **Saved shape** `{predefined:'bg-{slug}',custom:'#hex'}`.
- `header_glass` — **Type** `switch`. **Default** `no`. Frosted / translucent backdrop blur.
- `header_glass_blur` — **Type** `unit-input` (`px`,`rem`). **Default** `{value:'',unit:'px'}`. Blur radius for **both** glass states. Empty = `10px`. Drives `--glass-blur`.
- `header_glass_saturate` — **Type** `slider` 100–200 step 5. **Default** `140`. Saturation boost behind the frost. Drives `--glass-saturate` (only when it differs from the 140 default).
- `header_border` — **Type** `switch`. **Default** `no`. Hairline rule under the header.
- `header_shadow` — **Type** `switch`. **Default** `no`. Soft drop shadow.
- `header_shadow_depth` — **Type** `select`. **Default** `medium`. **Choices** `soft` / `medium` (default) / `strong`. Scales what the shadow toggles emit, via `--header-shadow`. Applies to on-scroll shadow too.
- `header_uppercase_nav` — **Type** `switch`. **Default** `no`. Uppercase primary menu links.

*(Every toggle above shares the same switch shape: `right-choice {value:'yes',label:'On'}`, `left-choice {value:'no',label:'Off'}`.)*

### Appearance — On Scroll (`group_onscroll`)
Turn the master switch on to give the header a DIFFERENT look once it sticks; leave it off and the
scrolled header keeps the At-top look. Every field composes independently.

- `header_scroll_change` — **Type** `switch`. **Default** `no`. When on, the fields below REPLACE the At-top look once stuck.
- `scroll_bg_color` — same compact colour control as `bg_color`. Header fill once stuck. Empty = keep the At-top background. Drives `--header-scroll-bg`.
- `scroll_glass` — **Type** `switch`. **Default** `no`. Frost the header once stuck (uses `header_glass_blur` / `header_glass_saturate`).
- `scroll_border` — **Type** `switch`. **Default** `no`. Add the hairline rule once stuck.
- `scroll_shadow` — **Type** `switch`. **Default** `no`. Add the drop shadow once stuck (depth from `header_shadow_depth`).
- `scroll_shrink` — **Type** `switch`. **Default** `no`. Tighten header padding (a fixed `.25rem`) and shrink the logo once stuck.
- `scroll_height` — **Type** `unit-input` (`rem`,`px`,`em`). **Default** `{value:'',unit:'px'}`. **Scrolled Header Height** — the numeric counterpart to `scroll_shrink`. Sets the stuck row height exactly; empty resolves to the at-rest height (`min_height`), so nothing changes unless set. Drives `--header-height-stuck`.
- `scroll_link_color` — compact colour control (kind `text`; fallback `color-picker`). Colour of header links once stuck. Empty keeps the At-top link colour — set it when a light-on-hero header lands on a solid bar. Drives `--header-scroll-link`, scoped to `.site-header--scroll-change.is-stuck`.
- `scroll_toggle_color` — compact colour control (kind `text`; fallback `color-picker`). Colour of the phone menu button (bars, custom icon, label) once stuck. Empty keeps its Toggle Colour (`mobile_toggle_color`, Header → Mobile & Tablet). When set, the header template adds `.site-header--scroll-toggle` and theme-vars emits `--header-scroll-toggle`; the rules in `header-footer-builder.css` recolour the button parts directly under `.site-header--scroll-toggle.is-stuck`, because the Toggle Colour is set inline on the button and a header variable cannot outrank it. Pair it with `scroll_link_color` (theme 2.6.83+).
- `sticky_shrink_height` — **Type** `unit-input` (`px`,`rem`). **Default** `{value:'',unit:'px'}`. Shrunk **logo** height (default 40px). Drives `--header-shrink-logo`.

> **Preset contract.** `_unysonplus_preset_group_header_layout()`'s `allowed_keys` lists this whole
> two-state surface, including the numeric fields above. That list is also what a preset RESETS, so a
> new key omitted from it would strand a hand-set value after the user picks a different header preset.

### Row alignment / spacing
- `header_valign` — **Type** `select`. **Default** `center`. **Choices**: `top` Top, `center` Center, `bottom` Bottom.
- `header_element_gap` — **Type** `unit-input` (`rem`,`px`,`em`). **Default** `{value:'',unit:'rem'}`. Space between elements within a column.

### Mobile
> **Moved.** All mobile/drawer options (`mobile_drawer_side`, the `drawer_*` appearance set, `mobile_min_height`,
> `mobile_breakpoint`, `mobile_hide_topbar/bottombar`, `nav_scrollspy`, `offcanvas_content`, `offcanvas_trigger_icon`)
> were **consolidated into the Header → Mobile & Tablet tab** and are now **top-level keys** (no longer under the
> `header_layout` group). Started clean — no migration. See the **Mobile & Tablet** section below.

---

## Mobile & Tablet (`header-mobile.php`, TOP-LEVEL keys)

Options are organised into FW `group` **containers** (visual boxes only — `group` never nests storage, so
every key stays flat). Each group uses the container's native `title`/`desc` parameters (added to
`FW_Container_Type_Group::_render()` — rendered only when set), not a leading `html` heading. A `preset-loader` (`mobile_presets`, group `header_mobile`) offers ready-made looks:
**Classic Drawer / App Bar / Fullscreen Overlay**. Because the tab's keys are top-level (not one nested
option), `header_mobile` is a **FLAT** preset group (`'flat' => true` in `settings-presets.php`): the apply
handler + `unysonplus_settings_preset_current_json()` read/write each allowed key individually instead of
nesting under the group name (Phase 3).


A dedicated Header sub-tab (registered in `header-settings.php` as `tab_mobile`, sits between Layout and
Menu). Its options are **top-level** Theme Settings keys (read directly via `fw_get_db_settings_option`),
**not** part of the `header_layout` group — so the tab needed no data migration. Phase 1 (v2.4.99):

- `mobile_header_layout` — **Type** `select`. **Default** `default`. **Choices**: `default`
  (Logo left · Toggle right) · `toggle-left` (Toggle left · Logo center) · `center-below` (Logo center ·
  Toggle **below** — a two-row mobile header) · `logo-right` (Logo right · Toggle left). Emits
  `header-mlayout--<key>` on `<header>` (template-parts/header-builder.php); the arrangement is pure CSS on
  the existing columns (logo in `.header-col--start`, toggle in `.header-col--end`), gated per collapse
  width in `header-footer-builder.css`. `default` emits no class.
- **Collapsed-header safety net** (CSS, not an option): below the collapse width the row's columns may shrink, the
  logo column (`.header-col--start`) and the toggle never do, and any other inline element left in the row (a status
  chip, a one-line text list) truncates with an ellipsis — so nothing can push the hamburger off-screen.
- `mobile_bar_bg` — **Type** `color-picker`. Mobile collapsed-bar background, distinct from the desktop
  header and the drawer panel. Emitted as `--mobile-bar-bg`; the CSS applies it only below the collapse
  width (unset ⇒ the `var()` is invalid ⇒ declaration ignored ⇒ desktop background kept). **Convert
  mapping** (stitch + `to-theme-settings.mjs`): when the desktop header is transparent/overlay, set a solid
  fill (scrolled bg → site bg → white) so the collapsed mobile bar stays legible over content.
- `mobile_breakpoint_px` — **Type** `unit-input` (px). Custom collapse width overriding the md/lg preset
  (Layout → Mobile). When set (>0), the header carries `header-collapse-custom` and
  `unysonplus_custom_breakpoint_css()` prints a per-request `<style id="unysonplus-header-breakpoint">` in
  `wp_head` reproducing the collapse + mobile bar + mobile layouts at that exact width, so every mobile
  control engages together. Empty ⇒ preset.
- **Mobile logo swap** is NOT here — it already exists under **Identity** (`mobile_image` → `.site-logo--mobile`,
  swapped by CSS below the breakpoint). The tab shows a pointer note (`mobile_logo_note`) instead of duplicating it.

**Hamburger / toggle design** (applies to the built-in bars; a custom Open icon under Header → Layout
overrides all of it). Rendered by `unysonplus_render_menu_toggle()`, styled in `style.css`:
- `mobile_toggle_style` — **Type** `select`. **Default** `bars`. **Choices**: `bars` / `thin` / `dots`.
  Emits `menu-toggle--style-<style>`. Dots do not morph to an X.
- `mobile_toggle_animate` — **Type** `switch`. **Default** `yes`. Off adds `menu-toggle--no-animate`
  (static bars — the bars→X morph is otherwise the default).
- `mobile_toggle_size` — **Type** `unit-input`. Emitted inline as `--toggle-size` (default 44px).
- `mobile_toggle_color` — **Type** `color-picker`. Emitted inline as `--toggle-color` (bars + label).
- `mobile_toggle_label` — **Type** `text`. Optional text beside the icon (e.g. “Menu”); wraps the bars in
  `.menu-toggle__bars` and adds `menu-toggle--has-label` (row layout).

**Drawer submenus.** Surfaced as `primary-navigation-drawer--submenu-<mode>` on the drawer (built in
`template-parts/header-builder.php`); the branch logic is in `navigation.js` (`bindDropdowns` → drawer
path), styling in `style.css`:
- `mobile_submenu_mode` — **Type** `select`. **Default** `accordion`. **Choices**: `accordion` (expand in
  place via the `+`/`−` toggle) · `flyout` (child list slides in as a panel with a `‹ Back` row —
  `.sub-menu` goes `position:absolute` inside the panel, `translateX(100%)` → `0` on `.is-flyout-open`) ·
  `expand-all` (every level shown statically; toggle hidden, `max-height:none`).
- `mobile_submenu_parent_link` — **Type** `switch`. **Default** `yes` (Links). Off adds
  `primary-navigation-drawer--parent-toggle` → tapping a parent row opens its submenu instead of
  navigating. Ignored in expand-all.

**Drawer motion & scrim (Phase 2).** All CSS-var driven (`theme-vars.php` → consumed by
`.primary-navigation-drawer` in `style.css`):
- `drawer_animation` — **Type** `select`. **Default** `slide`. `slide` / `fade` / `fullscreen`. Emits
  `primary-navigation-drawer--anim-<x>` (slide = no class). Fade cross-fades in place; fullscreen = full-width panel + fade.
- `drawer_width` — **Type** `unit-input`. Slide panel width (`--drawer-width`, default `min(360px,85vw)`). Ignored for fullscreen.
- `drawer_radius` — **Type** `unit-input`. Inner-corner radius (`--drawer-radius`; side-aware).
- `drawer_scrim_color` — **Type** `color-picker`. Overlay colour (`--drawer-scrim-color`, default `--scrim-bg` black).
- `drawer_scrim_opacity` — **Type** `slider` 0–100 (default 50). Open-state overlay opacity (`--drawer-scrim-opacity`, /100).
- `drawer_scrim_blur` — **Type** `unit-input` (px). Backdrop blur on the scrim (`--drawer-scrim-blur`).
- `drawer_close_on_click` — **Type** `switch`. **Default** `yes`. Off adds `--no-close-on-click`; `navigation.js`
  otherwise closes the drawer when a real menu link is tapped (submenu openers / `#` / Back excluded).
- `drawer_swipe_close` — **Type** `switch`. **Default** `yes`. Off adds `--no-swipe`; `navigation.js` otherwise
  dismisses on a horizontal swipe of the panel toward its edge (side-aware, 60px threshold). (Tapping the scrim
  already closes — the scrim carries `data-drawer-close`.)

**Close button + touch targets + search (Phase 2).** Close rendered by `unysonplus_render_drawer_close()`; a
custom Close icon (Off-Canvas → Trigger & Close Icons) overrides the style.
- `drawer_close_style` — **Type** `select`. `default` (×) / `arrow` (‹) / `text` (“Close”, adds `--text`).
- `drawer_close_position` — **Type** `select`. `in-panel` / `floating` (`--floating`: `position:fixed`, pinned to
  the scrim-side viewport corner — side-aware).
- `drawer_close_size` — **Type** `unit-input`. Inline `--close-size` (glyph font-size).
- `drawer_close_color` — **Type** `color-picker`. Inline `--close-color`.
- `drawer_item_min_height` — **Type** `unit-input`. Min tap-target height on drawer menu links (`--drawer-item-minh`,
  via `theme-vars.php` → generated CSS; aim ≥ 44–48px).
- `drawer_search` — **Type** `switch`. **Default** `no`. Renders `get_search_form()` inside `.drawer-search` at the
  top of the drawer (`unysonplus_render_drawer_content()`).

**Bottom navigation + per-device (Phase 3).** Rendered/hooked in `inc/includes/header-builder.php`
(`unysonplus_render_mobile_bottom_nav()` at `wp_footer`; `unysonplus_mobile_body_classes()` on `body_class`),
styled in `header-footer-builder.css`.
- `mobile_bottom_nav` — **Type** `switch`. **Default** `no`. Fixed bottom tab bar on phones (`.mobile-bottom-nav`,
  body `has-bottom-nav`) built from the first N top-level **Primary** menu items. Shown only below 768px.
- `mobile_bottom_nav_max` — **Type** `select` `3`/`4`/`5`. How many items.
- `mobile_bottom_nav_labels` — **Type** `switch`. Show item text under each tab (off → `--no-labels`, icon-only).
- `mobile_safe_area` — **Type** `switch`. Body `mobile-safe-area` → `env(safe-area-inset-*)` padding on the sticky
  header, drawer panel and bottom bar (notch / home indicator).
- `mobile_disable_sticky` — **Type** `switch`. Body `mobile-no-sticky` → header stays `position:static` below 768px
  even when Sticky on desktop.

**Consolidated from Layout (now top-level keys).** Repointed readers: `theme-vars.php` (drawer `--drawer-*`,
`--header-min-height-mobile`), `template-parts/header-builder.php` (`mobile_breakpoint`→collapse class,
`mobile_hide_*`, `mobile_drawer_side`, `drawer_dividers`), `inc/includes/layout.php` (`nav_scrollspy`→
`body.nav-scrollspy`), `inc/includes/header-builder.php` (`offcanvas_content`, `offcanvas_trigger_icon`), plus
the Site Converter (`stitch` + `to-theme-settings.mjs` now emit these top-level).
- `mobile_breakpoint` — `select` `lg`/`md`. Collapse width preset (Custom Collapse Width overrides it).
- `mobile_min_height` — `unit-input`. Mobile header height (`--header-min-height-mobile`).
- `mobile_drawer_side` — `select` `right`/`left`. Drawer slide side (`primary-navigation-drawer--left`).
- `drawer_bg` / `drawer_link_color` / `drawer_link_active_color` / `drawer_link_size` / `drawer_align` /
  `drawer_item_spacing` / `drawer_dividers` — drawer panel appearance (`--drawer-*`). **Convert mapping**: panel
  bg = resting solid header fill; `drawer_link_color` = source nav colour if it contrasts, else legible ink;
  `drawer_link_active_color` = accent when it reads. PHP↔JS in sync.
- `offcanvas_content` — `addable-popup` (header column). Drawer/off-canvas panel content. Empty ⇒ Primary menu.
- `offcanvas_trigger_icon` — `multi-inline` `{open,close}` icons.
- `mobile_hide_topbar` / `mobile_hide_bottombar` — `switch`. Hide Top/Bottom bar below 768px.

`nav_scrollspy` is a top-level key but is **NOT** in this tab — it's not mobile-specific (one-page nav works in
every header mode), so it lives under **Header → Layout → Navigation** (`grp_nav` in `header-layout.php`, still a
flat top-level key). `switch`; read in `inc/includes/layout.php` (`body.nav-scrollspy`), emitted by the converter.
**Convention**: when *every* source nav `href` is a same-page `#fragment` resolving to a section id (a one-page
site), set `nav_scrollspy='yes'`, give each Section a matching CSS ID, point menu items at `#that-id`; the active
item colours via `var(--menu-link-hover)` (Header → Menu). Leave off for multi-page sites.

> Roadmap (not yet built): hamburger/toggle design, submenu modes (Accordion/Flyout/Expand-all), two-tier
> tablet breakpoint, mobile logo swap, search — and consolidating the existing Layout → Mobile options here.
> See `D:\claude-backup\reports\Tablet-Mobile-Header-Proposal.docx`.

---

## Menu (`header-menu.php`, stored under `header_menu`)

### Menu Presets — `menu_presets`
- **Type**: `preset-loader` (`preset_group: header_menu`).

`header_menu` is a `multi` wrapper with groups `group_menu` and `group_submenu`.

### Menu Item Style — `menu_item_style`
- **Type**: `image-picker`
- **Default**: `none`
- **Choices**:

| value | label |
|---|---|
| `none` | None |
| `underline-grow` | Underline |
| `underline` | Underline (static) |
| `pill` | Pill |
| `box` | Box |
| `outline` | Outline |
| `bottom-bar` | Bottom Bar |
| `top-bar` | Top Bar |
| `highlight` | Highlight |
| `fade` | Fade |

- **Notes**: Value → `body.menu-style-{slug}` class. Fills (Pill/Box/Highlight) use Item Hover/Active Background; Underline & bars use Hover/Active Color. **Each variant's CSS is a separate file** — `assets/css/header/menu-styles/<slug>.css`, enqueued by `inc/static.php` only for the active style (handle `unysonplus-menu-style-<slug>`, after `parent-style`). All 14 used to live in `style.css` and shipped on every page while exactly one can apply; splitting them took 15.2 KB out of `style.css`, of which only the active variant (~2 KB) comes back. The purger cannot do this job: these are `:hover` rules and the safelist protects every hover/focus rule by design, because a static DOM scan cannot judge them — so the source split is the only thing that removes them. `static.php` repeats layout.php's back-compat mapping (`highlight`→`marker`, `fade`→`none`); if you change that mapping, change it in both or the stylesheet and the body class will disagree. A rule listing several variants is copied into each of their files, so a shared selector list still appears intact for whichever one loads.

> **The same on-demand split applies to three page-conditional parts** (theme 2.6.51), in `assets/css/parts/`, enqueued from `inc/static.php`:
> `error-404.css` on `is_404()`, `comments.css` on `is_singular() && ( comments_open() || get_comments_number() )`, and `dark-mode.css` on `unysonplus_dark_mode_is_enabled()`.
> Each gate is deliberately the **same condition the markup uses**, so the CSS can never be missing where it is needed — the dark palette keys off the helper both toggle renderers check, and the comment gate covers comments being *closed* on a post that still has a comment list to render.
> **Extraction rule:** a rule moves only when **every** selector in its list belongs to the group. `.entry-content::after, .comment-content::after` is a shared clearfix and correctly stayed in `style.css`; moving it would have broken `.entry-content` on every page.
> Measured across both splits: `style.css` went **152,498 → 127,597 bytes (-24.3 KB, -16%)**, with only the parts a page can actually use loading beside it. `fade` rests the links at `--menu-fade-rest` (`.7`) and brings them to full opacity on hover / for the current item — the one common source treatment the other presets cannot express.

### Typography & spacing
- `menu_font` — **Type** `typography`. **Default** `{family:''}`. `components`: family only (size/line-height/letter-spacing/color off). Empty inherits Body Font.
- `menu_link_font_size` — **Type** `unit-input` (`rem`,`px`,`em`). **Default** `{value:'',unit:'rem'}`.
- `menu_link_font_weight` — **Type** `select`. **Default** `''` (Default = theme's 500). **Choices**: `''` Default, `300`,`400`,`500`,`600`,`700`,`800`. Emitted as `--menu-link-font-weight` (base rule falls back to 500).
- `menu_link_color` — **Type** `predefined-colors-color-picker-compact` (kind `text`). Menu link color; empty = body text.
- `menu_link_hover_color` — same compact (kind `text`). Hover/active color + Underline/Bar accent; empty = primary.
- `menu_item_bg` — same compact (kind `bg`). Item background (normal state); empty = transparent.
- `menu_item_hover_bg` — same compact (kind `bg`). Fill for Pill/Box/Highlight on hover/active.
- `menu_link_padding_x` — **Type** `unit-input` (`rem`,`px`,`em`). **Default** `{value:'',unit:'rem'}`.
- `menu_link_padding_y` — **Type** `unit-input` (`rem`,`px`,`em`). **Default** `{value:'',unit:'rem'}`.

*(All compact color fields save `{predefined,custom}`; a legacy hex string is tolerated.)*

### Dropdown / submenu (`group_submenu`)
- `menu_dropdown_style` — **Type** `image-picker`. **Default** `classic`. **Choices**:

| value | label |
|---|---|
| `classic` | Classic |
| `elevated` | Elevated |
| `bordered` | Bordered |
| `minimal` | Minimal |
| `top-accent` | Top Accent |

- `menu_dropdown_bg` — compact (kind `bg`). Dropdown panel background.
- `menu_dropdown_link` — compact (kind `text`). Dropdown link color.
- `menu_dropdown_link_hover` — compact (kind `text`). Dropdown link hover/active.
- `menu_dropdown_item_hover_bg` — compact (kind `bg`). Dropdown item hover background.
- `menu_dropdown_width` — **Type** `unit-input` (`px`,`rem`,`em`). **Default** `{value:'',unit:'px'}`. Min width (default 220px).
- `menu_dropdown_radius` — **Type** `unit-input` (`px`,`rem`,`em`). **Default** `{value:'',unit:'px'}`. Corner radius.

---

## Mega Menu (`header-mega-menu.php`, stored under `mega_menu`) — only when Mega Menu extension active

### Mega Menu Presets — `mega_menu_presets`
- **Type**: `preset-loader` (`preset_group: mega_menu`).

`mega_menu` is a `multi` wrapper with groups: `group_mm_panel`, `group_mm_heading`, `group_mm_items`, `group_mm_behavior`, `group_mm_responsive`. Values fold into `--mm-*` CSS vars.

### Panel (`group_mm_panel`)
- `mm_panel_design` — **Type** `image-picker`. **Default** `classic`. **Choices**: `classic` Classic, `elevated` Elevated, `bordered` Bordered, `minimal` Minimal, `top-accent` Top Accent.
- `mm_panel_bg` — compact color (kind `bg`). Empty = white.
- `mm_panel_radius` — **Type** `unit-input` (`px`,`rem`,`em`). **Default** `{value:'',unit:'px'}`. Empty = square.
- `mm_panel_padding` — **Type** `unit-input` (`px`,`rem`,`em`). **Default** `{value:'',unit:'px'}`. Default 16px.
- `mm_panel_font_size` — **Type** `unit-input` (`rem`,`px`,`em`). **Default** `{value:'',unit:'rem'}`. Base ≈15px.
- `mm_full_style` — **Type** `select`. **Default** `fullbleed`. **Choices**: `fullbleed` Edge to edge, `boxed` Boxed (centered card).
- `mm_panel_max_width` — **Type** `unit-input` (`px`,`rem`,`%`). **Default** `{value:'',unit:'px'}`. Default 1400px.
- `mm_col_gap` — **Type** `unit-input` (`px`,`rem`,`em`). **Default** `{value:'',unit:'px'}`. Default 24px.
- `mm_col_dividers` — **Type** `switch`. **Default** `false`. Vertical line between columns.

### Headings (`group_mm_heading`)
- `mm_heading_style` — **Type** `select`. **Default** `none`. **Choices**: `none` None (plain bold), `underline` Underline, `accent` Accent Underline, `uppercase` Uppercase.
- `mm_heading_color` — compact color (kind `text`).
- `mm_heading_size` — **Type** `unit-input` (`rem`,`px`,`em`). **Default** `{value:'',unit:'rem'}`.
- `mm_heading_weight` — **Type** `select`. **Default** `''`. **Choices**: `` Default, `400` Normal (400), `500` Medium (500), `600` Semibold (600), `700` Bold (700), `800` Extrabold (800).

### Items (`group_mm_items`)
- `mm_item_color` — compact color (kind `text`).
- `mm_item_hover_color` — compact color (kind `text`).
- `mm_item_size` — **Type** `unit-input` (`rem`,`px`,`em`). **Default** `{value:'',unit:'rem'}`.
- `mm_item_gap` — **Type** `unit-input` (`px`,`rem`,`em`). **Default** `{value:'',unit:'px'}`.
- `mm_desc_color` — compact color (kind `text`).
- `mm_desc_size` — **Type** `unit-input` (`em`,`rem`,`px`). **Default** `{value:'',unit:'em'}`. Default 0.85em.
- `mm_icon_size` — **Type** `unit-input` (`em`,`rem`,`px`). **Default** `{value:'',unit:'em'}`.
- `mm_icon_color` — compact color (kind `text`).

### Behavior (`group_mm_behavior`)
- `mm_animation` — **Type** `select`. **Default** `slide-up`. **Choices**: `fade` Fade, `slide-down` Slide Down, `slide-up` Slide Up, `zoom` Zoom, `none` None (instant).
- `mm_anim_speed` — **Type** `unit-input` (`ms`,`s`). **Default** `{value:'',unit:'ms'}`. Default 180ms.
- `mm_open_on` — **Type** `select`. **Default** `hover`. **Choices**: `hover` Hover, `click` Click.
- `mm_hover_delay` — **Type** `unit-input` (`ms`,`s`). **Default** `{value:'',unit:'ms'}`. `show_if: mm_open_on=hover`.

### Responsive (`group_mm_responsive`)
- `mm_mobile_columns` — **Type** `select`. **Default** `1`. **Choices**: `1` One (stacked), `2` Two (grid).
- `mm_mobile_gap` — **Type** `unit-input` (`px`,`rem`,`em`). **Default** `{value:'',unit:'px'}`. Default 8px.
- `mm_mobile_hide_desc` — **Type** `switch`. **Default** `false`.
- `mm_mobile_hide_icons` — **Type** `switch`. **Default** `false`.

---

## Top Bar (`header-topbar.php`, stored under `header_topbar`)

No Enable switch — renders when any column has an element. `multi` wrapper, group `group_topbar`.

- `topbar_presets` — **Type** `preset-loader` (`preset_group: header_topbar`).
- `topbar_columns_note` — **Type** `html-full` (info note on zone alignment).
- `topbar_unstick` — **Type** `switch`. **Default** `false`. **Label** "Scrolls Away". Lets the Top Bar scroll
  out of view while the main header stays pinned. Only applies when Header Position is Sticky or Transparent
  overlay; no effect on a Static header, and none when the Top Bar has no elements.
  **Why it exists**: Position lives on the main header, and its Sticky setting pins `.site-header`, which
  *contains* this bar — so by default a utility bar pins with the nav. That is right for a phone number or a
  language switcher, but it is not the commoner shape: a bar carrying an address, opening hours or a contact
  line is usually written to scroll away, so the viewport is not spending 30-odd pixels on an address the
  visitor has already read. Measured across 114 captured sites: 91 have a header, 68 pin it, and **47 pair a
  non-sticky utility bar with a sticky header** — about half of every site with a header at all.
  **How**: a child of a `position:sticky` box cannot scroll out from under it (the whole box is what pins), so
  the sticky moves down one level — `.site-header` goes static and `.header-main` becomes the pinned box, with
  the painted fill carried onto it for both states. No JS. The Site Converter sets this automatically when it
  finds the source's bar OUTSIDE a pinned header, and deliberately does not when the source pins it inside.
- `topbar_left` / `topbar_center` / `topbar_right` — **Type** `addable-popup` (header column; see element popup below).
- `topbar_custom_styling` — the shared Custom Styling block (prefix `topbar`; see below).

---

## Main Header (`header-main.php`, stored under `header_main`)

Always-on row, three inline slots. `multi` wrapper, group `group_main`.

- `main_presets` — **Type** `preset-loader` (`preset_group: header_main`).
- `main_left` — **Type** `addable-popup`. **Default** one `logo` element.
- `main_center` — **Type** `addable-popup`. **Default** empty.
- `main_right` — **Type** `addable-popup`. **Default** one `menu_area` element with `menu_location: primary`.
- `main_custom_styling` — shared Custom Styling block (prefix `main`).

---

## Bottom Bar (`header-bottombar.php`, stored under `header_bottombar`)

No Enable switch — renders when any column has content. `multi` wrapper, group `group_bottombar`.

- `bottombar_presets` — **Type** `preset-loader` (`preset_group: header_bottombar`).
- `bottombar_left` / `bottombar_center` / `bottombar_right` — **Type** `addable-popup` (header column).
- `bottombar_custom_styling` — shared Custom Styling block (prefix `bottombar`).

---

## Header column element popup (`unysonplus_header_column` → `addable-popup`)

Each header column is an `addable-popup` whose `popup-options` add elements. Per added item:

### Element — `element_type` (multi-picker, picker `element` = select)
- **Default**: `logo`
- **Choices**:

| value | label |
|---|---|
| `logo` | Logo |
| `menu` | Menu |
| `menu_area` | Menu Area |
| `heading` | Heading (a single heading; text via `heading_text`, level `h2`–`h6` via `heading_level`, default `h3`) |
| `link` | Link (a single inline link; `link_label`, `link_url`, `link_target` = `_self`/`_blank`) |
| `cta_button` | CTA Button |
| `icon_text` | Icon Text |
| `search` | Search |
| `social_icons` | Social Icons |
| `theme_toggle` | Light / Dark Toggle |
| `custom_html` | Custom HTML |
| `text` | Text |
| `widget_area` | Widget Area |
| `builder_section` | Builder Section |
| `snippet` | Snippet |
| `spacer` | Spacer |
| `divider` | Divider |

- **Saved value shape**: `[ 'element' => 'menu_area', '<element>' => {…sub-options…} ]`
- **Per-element sub-options**:
  - `cta_button` → `cta_text` (text, default `Get Started`), `cta_link` (text, default `#`), `cta_style` (`button-style-picker`, choices from Theme Settings → Buttons; fallback select `filled`/`outline`/`pill`), `cta_size` (`button-style-picker`, sizes from Theme Settings → Buttons). **`cta_style` is the full preset CLASS with the `btn-` prefix** — `btn-primary`, `btn-secondary`, `btn-primary-outline`, `btn-gradient`, `btn-link` (`btn-` + the preset name slugged: lower-case, non-alphanumerics → `-`). The renderer adds the value as a class only when it starts with `btn-`, so a bare `primary` / `accent` / `outline` is silently dropped and the CTA renders as the plain `.btn` base. A colour role like accent has no button class unless a Button preset is named for it (a preset named "Accent" → `btn-accent`). Default is `''` (the bare `.btn`). Same rule for `cta_size` (`btn-sm`, `btn-lg`, …).
  - `icon_text` → `icontext_icon` (icon-v2), `icontext_text` (text), `icontext_link_type` (select: `none` No link, `url` Website URL, `email` Email (mailto:), `phone` Phone (tel:); default `none`), `icontext_link` (text).
  - `custom_html` → `custom_html_content` (textarea).
  - `menu` → `menu_id` (select; choices = existing WP nav menus by term_id).
  - `menu_area` → `menu_location` (select; default `primary`; choices `primary` Primary menu, `secondary` Secondary menu, `footer` Footer menu, plus any registered theme locations).
  - `heading` → `heading_text` (text), `heading_level` (select `h2`/`h3`/`h4`/`h5`/`h6`, default `h3`),
    `heading_icon` (`icon-v2`, default `{type:none}`) — an optional small mark shown BEFORE the heading text,
    e.g. a pin over an address column or a clock over opening hours. Renders
    `<{level} class="footer-links-title hf-heading hf-heading--has-icon"><span class="hf-heading__icon-wrap" aria-hidden="true">…</span>Text</{level}>`;
    without an icon the markup and classes are unchanged. The mark is decorative — it is hidden from
    assistive tech and the heading keeps its own text as the accessible name. Gap is
    `--hf-heading-icon-gap` (default `.5rem`). (Shared with the footer builder; see [footer.md](footer.md).)
    **Why it exists**: the element carried text and level only, so a source that marks its column titles had
    nowhere to put the glyph and it was dropped — three missing images on a real four-column footer. The Site
    Converter now carries the title mark here, and a ROW mark onto the list item (`li_icon`), which had
    always existed.
  - `link` → `link_label` (text), `link_url` (text — full URL or in-page anchor), `link_target` (select `_self` Same tab / `_blank` New tab, default `_self`). Renders one `<a class="footer-link hf-link">` (New tab adds `rel="noopener noreferrer"`). Stack several under a `heading` to build a link column — the atomic replacement for the removed compound `links` element.
  - `text` → `text_content` (`wp-editor`, tinymce/shortcodes; supports `{{current_year}}`).
  - `widget_area` → `sidebar_id` (select; default `sidebar-right`; choices = registered sidebars incl. `sidebar-right`,`sidebar-left`,`header-1..3`,`footer-1..5`).
  - `builder_section` → `builder_post_id` (select; saved page-builder layouts).
  - `snippet` → `snippet_id` (select; published Snippets, from Snippets extension).
  - `logo`, `search`, `social_icons`, `spacer`, `divider`, `theme_toggle` → no extra options.
  - `theme_toggle` renders the light/dark control INLINE in the column (class `theme-toggle theme-toggle--inline`,
    `position: static`). It renders nothing unless Dark Mode is on (Site-wide UX → Dark Mode), and it
    **suppresses the floating corner button** so a page never shows two toggles.

### visibility — `visibility`
- **Type**: `checkboxes`. **Default** `[]`. **Choices**: `hide-xs` Mobile (< 768px), `hide-sm` Tablet (768–991px), `hide-md` Desktop (≥ 992px).

### CSS Class — `element_css_class`
- **Type**: `text`. **Default** `''`.

---

## Shared "Custom Styling" block (`{prefix}_custom_styling`)

Used by `topbar`, `main`, `bottombar` (header) via `unysonplus_hf_custom_styling($prefix)`. A `multi-picker` gated by an enable switch.

### Enabled — picker `enabled`
- **Type**: `switch`. **Default** `no`. right `{value:'yes',label:'Yes'}`, left `{value:'no',label:'No'}`.
- **Saved value shape**: `[ 'enabled' => 'yes'|'no', 'yes' => { …groups… } ]`

When `yes`, reveals 4 groups (container-only ids):
- `{prefix}_grp_layout`:
  - `{prefix}_container` — `image-picker`, default `container`. **Choices**: `container` Fixed Width, `container-fluid` Full Width.
  - `{prefix}_padding` — `spacing` (mode `padding`, responsive utility classes).
- `{prefix}_grp_appearance`:
  - `{prefix}_background` — `background-pro` (video disabled).
  - `{prefix}_typography` — `typography` (family/size/weight/line-height/letter-spacing/color).
  - `{prefix}_link_color` — compact color (kind `text`).
- `{prefix}_grp_borders`:
  - `{prefix}_border` — `multi-inline` border row (see below).
  - `{prefix}_border_sides` — `image-picker` multiple, default `['top']`. **Choices**: `top` Top, `right` Right, `bottom` Bottom, `left` Left.
  - `{prefix}_border_extent` — `multi-picker` (inline), default `{mode:'full'}`. Picker `mode` select **Choices**: `full` Full Width, `container` Container Width, `custom` Custom Width. `custom` reveals `{prefix}_border_extent_width` (unit-input `px`,`rem`,`em`,`%`).
- `{prefix}_grp_advanced`:
  - `{prefix}_css_class` — `text`, default `''`.

### Border row (`unysonplus_hf_border_row_field`)
- **Type**: `multi-inline`
- **Saved value shape**: `{ width:{value,unit}, style:'solid', color:{predefined,custom} }`
- `fw_multi_options`: `width` (unit-input `px`,`em`,`rem`), `style` (select: `solid` Solid, `dashed` Dashed, `dotted` Dotted, `double` Double), `color` (compact color-preset). Renders only when both width and color set.

---

## Auditing real-world headers against these options

Before rebuilding a source site's header, measure it rather than eyeballing it — and check what these
options can actually express:

```bash
cd tools/chrome-survey
node survey.mjs --urls ../converter-trainer/sites/a second AI-page generator.txt --out out/a second AI-page generator.json
node digest.mjs out/a second AI-page generator.json
```

`digest.mjs` scores every construct it finds against
[`tools/chrome-survey/capability-map.json`](../../tools/chrome-survey/capability-map.json) — which maps
each construct to the option on this page that reproduces it, and flags the ones where the option exists
but its value is fixed or quantised. That map is the fast answer to "can Theme Settings do this?"; keep
it in sync when an option here changes. See [`tools/chrome-survey/README.md`](../../tools/chrome-survey/README.md).

**Granularity gaps — `G1`–`G7` are CLOSED as of theme 2.5.90.** The header can now express, from
settings alone: a numeric **Scrolled Header Height** (`scroll_height`), a **Scrolled Link Color**
(`scroll_link_color`), **Glass Blur** + **Glass Saturation** (`header_glass_blur` /
`header_glass_saturate`), a **Shadow Depth** select (`header_shadow_depth`), a **Top Offset** and
numeric **radius / side-inset overrides** on the Floating Pill and Elevated Card designs
(`pill_offset` / `*_radius_custom` / `pill_inset_custom`), a **Fade** hover preset, and an inline
**Light / Dark Toggle** header element. Measured effect across the 180-site corpus: sites needing any
custom CSS went **21 to 0**, and construct-level fidelity from 88.5% to **100%** (a second AI-page generator) and 90.5% to
**99.8%** (the AI-generated corpus). Only `G8` (a bottom-anchored dock chrome mode) is still open, and it needs no
action — one site in 180, reachable with a Snippet element plus `position: fixed`.
