# Dust to Form (`dust_form`)

## What it is
A pinned 3D scroll scene on three.js (the Animation Engine's r149 copy, `webgl-object/static/js/vendor/three.min.js`, fetched when the scene is within ~1.2 screens; `webgl-gltf.min.js` too for a `.glb`). Pigment particles sampled by area from the model's triangles fly in from a cloud and turn to the landed colour; leftover particles settle as an ink ribbon on the floor; the solid model (hemisphere + sun with PCF soft shadows, ShadowMaterial floor, fog in the background colour) fades in; the camera moves in for the last stretch. Up to 3 captions with `<b>` accent words, a progress bar, a bottom mask fade. Built-in procedural Colonnade or your own `.glb`. Needs Animation Engine 1.6.24+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/dust-form/`). On a site without it, install it first: `describe_element` says so. Public doc: `/animation-engine/dust-form`.

## Notes / gotchas
- Place it alone in a **full-width** section. Track height = `length vh + 100svh - top`; the stage is `position: sticky` (`top` = fixed-header room). Captions / bar are inset `max(20px, (100% - var(--dust-wrap, 1280px)) / 2)`.
- Timeline (scroll progress p): particles land over p 0–.5 (each with a random delay), stone opacity `smoothstep(.42,.66)`, landed particles fade `smoothstep(.6,.8)`, ribbon fades `smoothstep(.75,1)`, camera start→middle eased over p 0–.62, middle→end over .62–1; look target start→end over .62–1. Captions switch at `at_2` / `at_3`.
- `.glb`: scaled so its bounding sphere radius is 6, base on y = 0, centred on x/z = 0. Camera presets for it are offsets from its middle; phones push them 1.2× out. `own_colours: yes` clones each material and fades its opacity; otherwise every mesh gets the stone material. Draco via the AE model-viewer decoder (`fw_shortcode_webgl_draco_location`). A failed load falls back to the no-JS layout.
- Phones (< 800px at load): `phone_particles`, ribbon at 45%, FOV 58 (vs 38), shadow map 1024, Colonnade presets have their own phone points.
- Reduced motion: no swirl (`uTime` 0); still scroll-driven. No JS / no WebGL / three.js fails → no `is-js`: captions stacked on the background, no tall track.
- Colours are used raw (r149, colour management off), like WebGL Object.
- `fw_shortcode_webgl_three_src` (WebGL Object's filter) also swaps this element's three.js.

## Options
| id | type | default | choices | notes |
| --- | --- | --- | --- | --- |
| `model` | select | `colonnade` | `colonnade` `glb` | No file → colonnade. |
| `glb` | upload | | `.glb` | |
| `own_colours` | switch | `no` | | |
| `length` | slider | `360` | 200–600 | Scroll length, vh. |
| `top` | slider | `0` | 0–200 | px for a fixed header. |
| `ribbon` | switch | `yes` | | |
| `particles` / `phone_particles` / `ink_particles` | slider | `26` / `11` / `11` | 6–60 / 3–30 / 2–30 | Thousands. |
| `camera` | select | `sweep` | `sweep` `push` `orbit` `custom` | |
| `cam_start` / `cam_middle` / `cam_end` | text | `9.5, 4.6, 14.5` / `6.6, 3.1, 10.2` / `0, 2.55, 7.6` | | `x, y, z`; `custom` only. |
| `look_start` / `look_end` | text | `-3.4, 1.45, -5.5` / `0, 2.3, -14` | | |
| `light` | select | `upper-left` | `upper-left` `upper-right` `above` `front-left` | Sun direction. |
| `ink` / `landed` / `stone` / `fog` / `shadow` / `bounce` | color-picker | `#2330e6` / `#858cb8` / `#eceff8` / `#e6e9f3` / `#2a3170` / `#5560b4` | | |
| `page` | color-picker | `''` | | Colour above: gradient into `fog` by 18%. |
| `caption_1` / `caption_2` / `caption_3` | text | the gallery lines | | `<b>`, `<strong>`, `<em>`, `<i>`, `<br>` kept; empty = skipped. |
| `at_2` / `at_3` | slider | `30` / `64` | 5–90 / 10–95 | %. |
| `caption_tag` | select | `p` | `p` `h2` `h3` | |
| `text_color` / `accent` | color-picker | `''` | | Accent empty = `ink`. |
| `bar` / `fade_bottom` | switch | `yes` / `yes` | | |

## Example
```json
{ "type": "simple", "shortcode": "dust_form", "atts": { "page": "#f4f4f1", "caption_1": "Every show begins <b>as pigment.</b>", "caption_2": "Then it <b>finds a form.</b>", "caption_3": "Then we give it <b>a room.</b>" } }
```
