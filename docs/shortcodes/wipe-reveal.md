<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `wipe_reveal` — Wipe to Reveal

A picture under a layer of dirt that visitors wipe away (mouse: by passing over; touch / pen: while pressed). Past a set amount the rest clears by itself (squeegee, fade or at once). Built-in dirt: dust, light dust, grease, steam; or the site's own see-through picture. Needs Animation Engine 1.6.24+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/wipe-reveal/`). On a site without it, install it first: `describe_element` says so.

## Build rules
- Pick the dirt that fits the story: `dust` for windows, `grease` for a kitchen, `steam` for a bathroom / mirror, `film` for a light touch. A custom `dirt_own` must be a PNG/WebP with transparency.
- Keep the button (`button: yes`) unless the page has another way to see the clean picture: it is the keyboard and screen-reader route.
- In a hero, `meter: yes` and the demo stroke help people see what to do; on a row of cards set `demo: no`, `button: no` and a `hint` ("Wipe").
- The picture is a normal `<img>`, so a hero Wipe to Reveal can be the LCP. Don't lazy-load it with other tricks.
- To react to the finish, target `.sc-wipe.is-wipe-done` in CSS or listen for the `upw:wipe-done` event (bubbles).

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `picture` | upload | — | `{ "attachment_id":"12", "url":"…" }` | Required. The clean picture. |
| `picture_phone` | upload | — | same | Optional, ≤ 767 px wide (`<picture><source>`). |
| `alt` | text | `''` | | Empty = Media Library alt. |
| `ratio` | select | `own` | `own` `16-9` `3-2` `4-3` `1-1` `4-5` `3-4` `fill` | `fill` = the height of its column (min 320 px). |
| `ratio_phone` | select | `same` | `same` + the above | Phones (≤ 767 px). |
| `radius` | slider | `0` | 0–60 px | |
| `dirt` | select | `dust` | `dust` `film` `grease` `steam` `own` | |
| `dirt_own` | upload | — | see-through PNG / WebP | Used when `dirt` = `own`. |
| `brush` | slider | `9` | 3–25 % of the shorter side | Cloth size. |
| `softness` | slider | `45` | 0–100 % | Soft edge of each stroke. |
| `cursor` | select | `cloth` | `cloth` `none` `own` | Follows the mouse only. |
| `cursor_own` | upload | — | small see-through picture | Shown ~64 px wide. |
| `hint` | text | `''` | e.g. `Wipe` | Label top-left; fades when done. |
| `done` | slider | `55` | 20–95 % | How much must be wiped before the rest clears (counted on a 24-column grid). |
| `finish` | select | `squeegee` | `squeegee` `fade` `none` | How the rest clears. |
| `glint` | switch | `yes` | `yes` `no` | A light sweep when done. |
| `meter` | switch | `no` | `yes` `no` | "73% clean" under the picture (live region; % of the `done` mark). |
| `meter_words` | text | `''` | | Empty = "clean". |
| `button` | switch | `yes` | `yes` `no` | "Clean it for me": finishes at once. |
| `button_label` | text | `''` | | Empty = "Clean it for me". |
| `demo` | switch | `yes` | `yes` `no` | One stroke by itself unless the visitor already wiped. |
| `demo_delay` | slider | `1.8` | 0–8 s | After the element comes into view. |

## Ready-to-use example
```json
{ "type":"simple", "shortcode":"wipe_reveal", "_items":[], "atts":{
  "picture":{"attachment_id":"729","url":""}, "alt":"A bright living room with a cream sofa",
  "ratio":"16-9", "ratio_phone":"1-1", "radius":6,
  "dirt":"dust", "done":55, "finish":"squeegee", "meter":"yes", "button":"yes", "demo":"yes" } }
```

## Notes
- Also takes the shared **Advanced** tab (`css_class`, `css_id`, `css_style`, position…) on its own outer tag (since its 1.0.1 / first release).
- Markup: `.sc-wipe > .sc-wipe__pane > img.sc-wipe__pic + canvas.sc-wipe__dirt (+ .sc-wipe__glint, .sc-wipe__hint)`, then `.sc-wipe__bar > .sc-wipe__meter (.sc-wipe__number, .sc-wipe__words) + button.sc-wipe__button`.
- States (set by the script): `is-wipe-live` (script running), `is-wipe-ready` (dirt painted), `is-wipe-done`, `is-wipe-fading`, `is-wipe-still` (reduced motion), `is-wipe-cursor`.
- The dirt is drawn on a 2D canvas with the picture's cover fit; strokes are stored as fractions, so a resize repaints with the wiped parts still clean. `touch-action: pan-y`.
- Reduced motion: dirt and wiping stay, no demo, no glint, instant finish. No JS / builder / Live Editor: the clean picture, no bar.
- The dirt loads after the picture, once the element is within 200 px of the screen. No loop runs except during a finish or the demo stroke.
