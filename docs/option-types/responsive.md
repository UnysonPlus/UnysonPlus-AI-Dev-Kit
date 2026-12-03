<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# responsive

A generic per-device WRAPPER around a single inner control (image-picker, select, unit-input, …). It renders that inner control once per device layer — Phone (base) / Tablet (md ≥768) / Desktop (lg ≥992) / Large Desktop (xl ≥1200) — and stores one value per layer. Mobile-first / Bootstrap-native. Used for content alignment, container width per device, position/overflow, and any option that varies by breakpoint.

## Stored value shape
```json
{ "base": "<val>", "md": "<val|''>", "lg": "<val|''>", "xl": "<val|''>" }
```
Concrete (inner = image-picker of alignments):
```json
{ "base": "center", "md": "start", "lg": "", "xl": "end" }
```
Concrete (inner = unit-input, so each layer is itself a hash):
```json
{ "base": { "value": "100", "unit": "%" },
  "md":   { "value": "720", "unit": "px" },
  "lg":   { "value": "1170", "unit": "px" },
  "xl":   { "value": "1320", "unit": "px" } }
```

## Fields
| key | type | notes |
|---|---|---|
| `base` | inner-value | applies at ALL widths (mobile-first). Required layer. |
| `md` | inner-value or `''` | Tablet+ (≥768) override; `''` = inherit the smaller (base). |
| `lg` | inner-value or `''` | Desktop+ (≥992) override; `''` = inherit the smaller (md→base). |
| `xl` | inner-value or `''` | Large-desktop+ (≥1200) override; `''` = inherit the smaller (lg→md→base). |

## Notes / gotchas
- **Each layer holds the INNER control's own value shape** — a scalar for select/image-picker, or a hash (`{value,unit}`) for a unit-input inner. Match the inner type.
- **Empty `md`/`lg`/`xl` = inherit** the smaller layer; nothing is emitted for a blank layer.
- The type is token-agnostic — it stores raw values, and the consuming shortcode maps each layer to whatever breakpoint-infixed class fits (`*-md-*`, `*-xl-*`, etc.).
- The tier list lives in one place per consumer: `const DEVICES` (this type + spacing), `fw_device_tabs_definition()` (the device tabs + their builder slugs), `fw_sc_bp_layers()` / `fw_sc_resp_value()` (the shortcode-view readers), and the `@media` emitters. The `xl` (≥1200px) layer was added across all of them; a view's own per-element `@media` emitter must carry an explicit `-xl → 1200` branch or the computed xl value is silently dropped.
- **The shared breakpoint map (8e, 2026-11-27):** `framework/includes/breakpoints.php` holds every tier's width: `fw_breakpoints()` (key => min, label, short, icon), `fw_breakpoint_keys()` (`base sm md lg xl xxl xxxl`), `fw_breakpoint_min($k)`, `fw_breakpoint_media($k)` (`@media (min-width:Npx)`), `fw_breakpoint_upper($k)` (top of a tier, e.g. lg → 1199.98), `fw_breakpoints_js()`. Filter `fw:breakpoints` to move a width. New code reads widths from it, never a literal 768/992/1200. Seven tiers: Phone 0, Phone landscape `sm` 576, Tablet `md` 768, Desktop `lg` 992, Large `xl` 1200, Wide `xxl` 1400, Full HD `xxxl` 1920. The option still edits base/md/lg/xl; the others arrive in stages (roadmap 8e). Exact-pixel spacing (`pt-xxxl-[90px]`) works at every tier. Places that dropped `xl` before 8e and now keep it: the spacing option's per-device classes, responsive Section/Container spacing atts, the Container's column alignment / reverse / gap, the AI spacing checker, and Theme Settings → Container Width (emits `--container-max-large`, used from 1200px; blank = the Desktop width).
- **More screen sizes (8e stage 2):** Theme Settings `general_layout.layout_more_breakpoints` (`'yes'`/`'no'`, default no) adds `sm` (576), `xxl` (1400), `xxxl` (1920) tabs to every responsive + spacing option (`fw_breakpoints_active()` / `fw_breakpoints_more_enabled()`; filter `fw:breakpoints:more`). Stored only when set; off = hidden + ignored but KEPT (a hidden "kept" panel re-posts them). Views loop `fw_sc_bp_layers()` / `fw_breakpoint_layers()` (active tiers + infix) and wrap per-element rules with `fw_breakpoint_wrap( $tier, $rules )`; never write a literal 768/992/1200 or a fixed md/lg/xl list. CSS for the extra tiers: spacing + gap utilities in css-tokens (only when on); grid/flex/section layout classes GENERATED from the `-xl` rules in `@media (min-width:1200px)` blocks (`framework/includes/breakpoints-css.php`, sources via `fw:breakpoints:css_sources`, cached `uploads/unysonplus/css/breakpoints-more-<hash>.css`, enqueued at priority 9999), with md/lg/xl repeated after the sm rules and a 576–767 override so a Phone landscape width beats a flex Div's Responsive Collapse. Container Width gets `xxl`/`xxxl` (`--container-max-wide` / `--container-max-fullhd`). For an AI writing values: set `sm`/`xxl`/`xxxl` only when the site has the switch on.
- **`xl` is additive — no migration.** A value saved before `xl` existed simply has no `xl` key, which inherits `lg`. (The builder's device-preview toolbar gained a matching 4th "Large Desktop" button so the xl tab drives the canvas.)
- Legacy tolerance: a bare saved SCALAR — or a legacy COMPOSITE array with none of the device keys (e.g. a pre-responsive multi-picker `{position,…}` or unit-input `{value,unit}`) — folds into `base`, so converting an option to responsive never loses the existing pick.

## Device subset (`devices`, `off_note`)

`'devices' => array( 'md', 'base' )` makes the option edit only those layers; the other device tabs stay (the switcher keeps syncing with the builder) but show `off_note` instead of a control and always save `''`. The stored shape is unchanged (`{ base, md, lg, xl }`). First user: the per-device image fields (`sc_responsive_image_fields()`), where the main Image owns desktop. Those fields read the value **desktop-first** (empty phone inherits tablet, which inherits the desktop picture) — the opposite of the mobile-first CSS output above; the consumer decides the cascade.
