<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `xray_hover` — X-ray Hover

A picture with a round or square window that follows the pointer and shows a second, lined-up picture underneath (the plan under a building, the inside of a machine, a sketch under the finished work, before/after). Needs Animation Engine 1.6.24+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/xray-hover/`). On a site without it, install it first: `describe_element` says so.

## Build rules
- The two pictures MUST be the same size and framing (make both from one photo: photo + plan, before + after from the same spot). A mismatched pair looks broken inside the window.
- Write both alt texts: `under_alt` is read when the reduced-motion view shows both pictures.
- One per section is plenty; `size` 20–35 reads well on desktop and phones (it is a % of the picture's width).

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `front` | upload | — | `{ "attachment_id":"12", "url":"…" }` | Required. What visitors see. |
| `front_alt` | text | `''` | | Empty = Media Library alt. |
| `under` | upload | — | `{ "attachment_id":"13", "url":"…" }` | Required. What the window shows. |
| `under_alt` | text | `''` | | Empty = Media Library alt. |
| `ratio` | select | `own` | `own` `16-9` `3-2` `4-3` `1-1` `4-5` | `own` = the front image's size; others crop both (cover). |
| `radius` | slider | `0` | 0–60 px | |
| `shape` | select | `round` | `round` `square` | |
| `size` | slider | `28` | 8–70 % of width | Window diameter / side. |
| `edge` | slider | `18` | 0–100 % | Soft edge; 0 = sharp. |
| `ring` | switch | `yes` | `yes` `no` | A thin ring round the window. |
| `ring_colour` | color (compact) | empty | `{ "predefined":"", "custom":"#fff" }` | Empty = white. |
| `follow` | slider | `70` | 10–100 % | 100 = right under the pointer; lower glides. |
| `start_x` / `start_y` | slider | `50` / `50` | 0–100 % | Where the window waits (before hover, after leave, and with JS off). |
| `drift` | switch | `yes` | `yes` `no` | Touch screens: drift by itself until touched. |
| `still` | select | `switch` | `switch` `side` | Reduced motion: one picture + a toggle button, or both side by side. |
| `switch_label` | text | `''` | | Button words. Empty = "Show what is underneath". |

## Ready-to-use example
```json
{ "type":"simple", "shortcode":"xray_hover", "_items":[], "atts":{
  "front":{"attachment_id":"655","url":""}, "front_alt":"A white two-storey villa",
  "under":{"attachment_id":"656","url":""}, "under_alt":"The same villa drawn as a blueprint",
  "shape":"round", "size":28, "radius":14 } }
```

## Notes
- Also takes the shared **Advanced** tab (`css_class`, `css_id`, `css_style`, position…) on its own outer tag (since its 1.0.1 / first release).
- Two `<img>` in one box; the top one is masked by a CSS gradient at `--xr-x` / `--xr-y` (set by the script). No canvas, no WebGL.
- Arrow keys move the window (stage is focusable); `touch-action: pan-y` keeps vertical scrolling on phones.
- Runs only while on screen. In the builder preview the window stands still where it waits.
