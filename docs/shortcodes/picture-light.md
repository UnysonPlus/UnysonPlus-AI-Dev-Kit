<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `picture_light` — Light on a Picture

A photo with moving light drawn over it: water light (pool caustics) or sun rays with dust, on the whole picture, one side of a line, a drawn shape or a mask picture. Needs Animation Engine 1.6.24+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/picture-light/`). On a site without it, install it first: `describe_element` says so.

## Build rules
- Pick mid-tone or dark photos: the light is a screen blend over the `<img>`, so it barely shows on white walls or bright skies.
- A beam through a window: `area` `shape`, `kind` `rays`, `direction` pointing from the window (0 = from above, 90 = from the right), and a `shape` SVG covering window-to-floor (viewBox stretched over the whole picture, `preserveAspectRatio` none). `soft` 6–10.
- A pool or the sea seen from the side: `kind` `water`, `area` `below`, `line` at the waterline.
- Alt text from `alt`, else the attachment's.

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `picture` | upload | — | `{ "attachment_id":"12", "url":"…" }` | Required. |
| `alt` | text | `''` | | Empty = Media Library alt. |
| `ratio` | select | `own` | `own` `16-9` `3-2` `4-3` `1-1` `4-5` `9-16` `screen` | `own` = the image's size; others crop (cover). |
| `focus` | select | `center` | `center` `top` `bottom` `left` `right` | object-position when cropped. |
| `radius` | slider | `0` | 0–60 px | |
| `kind` | select | `water` | `water` `rays` | |
| `colour` | color (compact) | empty | `{ "predefined":"", "custom":"#ffd7a0" }` | Empty = cool white (water) / warm white (rays). |
| `strength` | slider | `60` | 5–100 | |
| `scale` | slider | `100` | 30–300 % | Ripple / beam size. |
| `direction` | slider | `20` | 0–359 ° | Rays: where they come from. Water: drift. |
| `speed` | slider | `100` | 0–300 % | 0 = still. |
| `area` | select | `all` | `all` `below` `above` `left` `right` `shape` `mask` | |
| `line` | slider | `45` | 0–100 % | For below/above (from top) and left/right (from left). |
| `soft` | slider | `8` | 0–40 % | Edge softness; also blurs shape and mask. |
| `fade` | switch | `yes` | `yes` `no` | Water below a line: dimmer deeper. Rays: dimmer across the picture. |
| `shape` | vector-svg | `''` | SVG markup | For `shape`: filled parts get the light. |
| `mask` | upload | — | `{ "attachment_id":"…", "url":"…" }` | For `mask`: white = light. Same-site only. |

## Ready-to-use example
```json
{ "type":"simple", "shortcode":"picture_light", "_items":[], "atts":{
  "picture":{"attachment_id":"650","url":""}, "kind":"rays", "direction":0, "strength":75,
  "area":"shape", "soft":8, "colour":{"predefined":"","custom":"#ffd7a0"},
  "shape":"<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 100 100\"><path d=\"M46 8 L56 8 L56 98 L46 98 Z\"/></svg>" } }
```

## Notes
- Also takes the shared **Advanced** tab (`css_class`, `css_id`, `css_style`, position…) on its own outer tag (since its 1.0.1 / first release).
- One small WebGL canvas per element, drawn only on screen (set up within 400 px of it). Reduced motion or `speed` 0: one still frame. No WebGL / JS: the plain picture.
- The picture itself is never read (no CORS issue with a CDN); only a `mask` picture is, so it must be on the same site.
