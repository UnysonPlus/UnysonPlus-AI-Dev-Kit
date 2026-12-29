<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `cover_reveal` — Cover Reveal

A product under a cover with a pulsing ring button ("Click to lift the cover"). One click: the cover lifts up and away (translate up + squash + skew + blur + fade, ~1.5 s), slides off left, or fades, while the product brightens from 60% and settles from 1.06; then a caption appears (a live region). Two photos, covered and uncovered, from the same camera. Needs Animation Engine 1.6.24+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/cover-reveal/`). On a site without it, install it first: `describe_element` says so. Public doc: `/animation-engine/cover-reveal`.

## Build rules
- Both photos must line up (same place, light); only the cover changes.
- The button is a real `<button aria-pressed>`; after the lift it hides and focus moves to the caption (`tabindex=-1`, `aria-live="polite"`, filled on open so it is announced). It lifts once (no re-cover).
- No JS: no cover, the product and the caption show. Reduced motion: a crossfade, no ring pulse.
- `ratio: fill` = `height: 100%` of the column (the column needs a height, e.g. text beside it); otherwise `aspect-ratio`, `photo` = the uncovered photo's own.
- First screen that swaps products in a room = `showroom_stage`; drag to uncover = `wipe_reveal`.

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `covered` / `uncovered` | upload | | `{ attachment_id, url }` | Both required (an editor sees a note without them). |
| `cover_alt` / `alt` | text | `''` | | Empty = the image's saved alt. |
| `focus_x` / `focus_y` | slider | `50` / `62` | 0–100 | `object-position`. |
| `label` | text | `Click to lift the cover` | | Button label. |
| `caption` | text | `Edition One <em>· 99 made</em>` | `em` `strong` `br` | Empty = none. |
| `caption_at` | select | `left` | `left` `center` `right` | Bottom. |
| `caption_color` / `em_color` / `button_color` | color | `#141416` / `#7a1f24` / `#ffffff` | | |
| `lift` | select | `up` | `up` `left` `fade` | How the cover goes. |
| `ratio` | select | `photo` | `photo` `16/9` `3/2` `4/3` `1/1` `4/5` `fill` | Box shape. |
| `min_height` | slider | `300` | 160–800 px | Not used up to 600 px wide (the ratio wins there), 1.0.1. |
| `radius` | slider | `0` | 0–40 px | |
| `bg` | color | `#cfcfcd` | | While loading. |

## Example
```json
{ "type": "simple", "shortcode": "cover_reveal", "atts": {
  "covered": { "attachment_id": "479", "url": "…/cover.webp" }, "uncovered": { "attachment_id": "478", "url": "…/car-white.webp" },
  "cover_alt": "A car under an oxblood silk cover", "alt": "The pearl white grand tourer, Edition One",
  "caption": "Lumen GT <em>Edition One</em> · 99 cars", "focus_x": 58 } }
```
