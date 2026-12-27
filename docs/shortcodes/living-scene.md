<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `living_scene` — Living Scene

A photo that comes alive, drawn in one WebGL pass over the real `<img>`: water waves and pointer ripples bend the picture, caustic light moves on the floor, creatures swim (with shadows on the floor), things float on the surface. One engine, many designs; the first design is the **Koi pond** (5 koi: real koi pictures drawn in slices along bending 24-point spines; 7 lily pads, also pictures, some with a water lily; flee-the-pointer, pebble on click). Needs Animation Engine 1.6.24+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/living-scene/`). On a site without it, install it first: `describe_element` says so. Public page: `/animation-engine/living-scene`. Plan for the other designs: the AE roadmap, Phase 14.

## Build rules
- One per page, as the hero or one strong section: it draws every frame while on screen.
- As a hero: `placement.mode` `background` inside a full-width section with a Min Height, the heading and buttons in the same section (white text with a soft text-shadow reads on the pond); keep `priority` `yes` (the picture is the LCP image, loaded eagerly with fetchpriority high).
- Its own picture works out of the box. A custom `image` must be a floor seen from straight above (stones, sand, tiles); set `focus_x`/`focus_y` to what must stay in view on a phone.
- The lily pads sit round the edges, so the middle stays clear for words. Leave `floater_count` at 7 or fewer under a heading.
- It is decorative (`aria-hidden`): put the meaning in real text.

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `design` | select | `koi_pond` | `koi_pond` | The ready-made layer set. |
| `image` | upload | — | `{ "attachment_id":"12", "url":"…" }` | Empty = the design's own picture. |
| `focus_x` / `focus_y` | slider | `50` / `50` | 0–100 % | Focal point (object-position for the img and the scene). |
| `placement` | multi-picker | `{ "mode":"inline" }` | `{ "mode":"inline", "inline":{ "height":"560" } }` or `{ "mode":"background" }` | Inline block with a height (px), or fill the parent section behind its content. |
| `water` | switch | `yes` | | The wave layer. |
| `waves` | slider | `18` | 4–30 | Number of summed waves. |
| `wave_speed` / `wave_strength` / `refraction` | slider | `1` / `1` / `1` | 0.1–3 / 0–2 / 0–2 | |
| `caustics` | switch | `yes` | | Light lines on the floor. |
| `caustic_power` / `caustic_scale` | slider | `1` / `1` | 0–2 / 0.4–3 | |
| `tint` | color-picker | `''` | `#rrggbb` | Empty = the design's tint (koi pond `#1e5b57`). |
| `creatures` | select | `koi` | `koi` `none` | |
| `count` | slider | `5` | 1–12 | Phones show ~60%. |
| `size` / `speed` | slider | `1` / `1` | 0.4–2.5 / 0.2–3 | |
| `koi_colours` | select | `mixed` | `mixed` `red` `gold` `white` | |
| `koi_picture` | upload | — | `{ "attachment_id":"12", "url":"…" }` | Your own fish: top-down, head right, transparent. Replaces the koi pictures for every fish. Cross-site URLs need CORS (the layer goes to WebGL). |
| `depth` / `shadow` | slider | `0.4` / `0.6` | 0–1 | Deeper = paler, shadow further off. |
| `floaters` | select | `lily_pads` | `lily_pads` `none` | |
| `floater_count` / `floater_size` | slider | `7` / `1` | 1–16 / 0.4–2.5 | |
| `flowers` | switch | `yes` | | A water lily on some pads. |
| `flower_colour` | color-picker | `#f6b8cf` | `#rrggbb` | |
| `ripples` | switch | `yes` | | Pointer rings; they push the pads. |
| `reaction` | select | `flee` | `flee` `follow` `ignore` | What the creatures do with the pointer. |
| `pebble` | switch | `yes` | | Click / tap drops a big ring that scatters them. |
| `parallax` | slider | `0.3` | 0–1 | Floor shifts against the surface with the pointer (not on touch). |
| `quality` | select | `auto` | `auto` `high` `medium` `low` | Drawing-size cap (2 / 1.5 / 1 × pixel ratio); auto = low on phones and weak devices. Also drops by itself when frames are slow. |
| `priority` | switch | `yes` | | Eager + fetchpriority high on the picture. `no` below the fold. |

## Behaviour
- The `<img class="sc-living__img">` is the picture first (LCP, SEO, no-JS, no WebGL, reduced motion, context loss). The canvases fade in over it (`.is-living-live`); `.is-living-still` = staying on the picture.
- Layer modules load on demand from the element's `static/js/`: `ls-koi.js`, `ls-pads.js` (registered with `window.upwLiving.define(name, factory)`; a factory returns `{ update(dt), draw(ctx), shadow(ctx), resize() }`). A scene starts when it is within 300 px of the screen, pauses off screen and when the tab is hidden.
- `window.upwLivingScan(ctx)` starts scenes added later (AJAX, builder preview).

## Ready-to-use example
```json
{ "type":"simple", "shortcode":"living_scene", "_items":[], "atts":{
  "design":"koi_pond", "placement":{ "mode":"background" },
  "count":5, "koi_colours":"mixed", "floater_count":7, "reaction":"flee" } }
```
